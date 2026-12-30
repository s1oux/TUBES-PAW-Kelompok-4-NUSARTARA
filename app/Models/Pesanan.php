<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    public const STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'diproses' => 'Diproses',
        'siap_dikirim' => 'Siap Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_BAYAR = [
        'belum_bayar' => 'Menunggu Konfirmasi',
        'dp' => 'DP',
        'lunas' => 'Lunas',
    ];

    /** Urutan progres status pembayaran */
    public const URUTAN_BAYAR = [
        'belum_bayar' => 0,
        'dp' => 1,
        'lunas' => 2,
    ];

    public const JENIS_BAYAR = [
        'dp' => 'DP (50%)',
        'lunas' => 'Lunas (100%)',
    ];

    public const METODE_BAYAR = [
        'qris' => 'QRIS',
        'transfer_bank' => 'Transfer Bank',
    ];

    public const STATUS_VERIFIKASI = [
        'belum_upload' => 'Belum Upload Bukti',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];

    /** Alur perpindahan status */
    public const TRANSISI = [
        'menunggu_konfirmasi' => ['diproses', 'dibatalkan'],
        'diproses' => ['siap_dikirim', 'dibatalkan'],
        'siap_dikirim' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    protected $fillable = [
        'kode_pesanan',
        'pelanggan_id',
        'tanggal_acara',
        'jam_acara',
        'alamat_antar',
        'catatan',
        'total',
        'status',
        'status_bayar',
        'jenis_bayar',
        'metode_bayar',
        'nominal_bayar',
        'bukti_bayar',
        'status_verifikasi',
        'catatan_verifikasi',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'total' => 'decimal:2',
            'nominal_bayar' => 'decimal:2',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PesananDetail::class);
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('created_at')->orderBy('id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusBayarLabelAttribute(): string
    {
        return self::STATUS_BAYAR[$this->status_bayar] ?? $this->status_bayar;
    }

    public function getJenisBayarLabelAttribute(): string
    {
        return $this->jenis_bayar ? (self::JENIS_BAYAR[$this->jenis_bayar] ?? $this->jenis_bayar) : '-';
    }

    public function getMetodeBayarLabelAttribute(): string
    {
        return $this->metode_bayar ? (self::METODE_BAYAR[$this->metode_bayar] ?? $this->metode_bayar) : '-';
    }

    public function getStatusVerifikasiLabelAttribute(): string
    {
        return self::STATUS_VERIFIKASI[$this->status_verifikasi] ?? ($this->status_verifikasi ?? '-');
    }

    public function getBuktiBayarUrlAttribute(): ?string
    {
        return $this->bukti_bayar ? asset('storage/' . $this->bukti_bayar) : null;
    }

    public function getJamLabelAttribute(): string
    {
        return substr((string) $this->jam_acara, 0, 5);
    }

    public function statusBerikutnya(): array
    {
        return self::TRANSISI[$this->status] ?? [];
    }

    public function bisaPindahKe(string $statusBaru): bool
    {
        return in_array($statusBaru, $this->statusBerikutnya(), true);
    }

    /** Daftar status pembayaran yang diizinkan dari status saat ini */
    public function statusBayarBerikutnya(): array
    {
        $urutanSaatIni = self::URUTAN_BAYAR[$this->status_bayar] ?? 0;

        return collect(self::STATUS_BAYAR)
            ->filter(fn ($label, $key) => (self::URUTAN_BAYAR[$key] ?? 0) >= $urutanSaatIni)
            ->all();
    }

    public function bisaPindahBayarKe(string $statusBayarBaru): bool
    {
        return array_key_exists($statusBayarBaru, $this->statusBayarBerikutnya());
    }

    /**
     * Ubah status pesanan + catat riwayat.
     * Kalau dibatalkan, stok porsi menu dikembalikan otomatis dan status verifikasi pembayaran disesuaikan.
     * Kalau selesai, status pembayaran otomatis menjadi lunas.
     */
    public function ubahStatus(string $statusBaru, ?int $userId): void
    {
        DB::transaction(function () use ($statusBaru, $userId) {
            $pesanan = static::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if (! $pesanan->bisaPindahKe($statusBaru)) {
                throw new DomainException('Perubahan status tidak diizinkan dari status saat ini.');
            }

            $statusSebelumnya = $pesanan->status;
            $update = ['status' => $statusBaru];

            // Potong otomatis stok bahan baku PRIMER berdasarkan resep saat pesanan mulai diproses
            if ($statusBaru === 'diproses' && $statusSebelumnya === 'menunggu_konfirmasi') {
                $this->sesuaikanStokBahanPrimer($pesanan, 'kurang');
            }

            if ($statusBaru === 'dibatalkan') {
                foreach ($pesanan->detail as $d) {
                    Menu::whereKey($d->menu_id)->increment('stok_porsi', $d->qty);
                }

                // Kembalikan stok bahan baku PRIMER hanya jika sebelumnya sudah pernah diproses (sudah terpotong)
                if ($statusSebelumnya === 'diproses') {
                    $this->sesuaikanStokBahanPrimer($pesanan, 'tambah');
                }

                $update['status_verifikasi'] = 'ditolak';
                $update['catatan_verifikasi'] = $pesanan->catatan_verifikasi ?: 'Pesanan dibatalkan.';
                $update['diverifikasi_oleh'] = $userId;
                $update['diverifikasi_pada'] = now();
            }

            if ($statusBaru === 'selesai') {
                $update['status_bayar'] = 'lunas';
                if ($pesanan->status_verifikasi !== 'terverifikasi') {
                    $update['status_verifikasi'] = 'terverifikasi';
                    $update['catatan_verifikasi'] = $pesanan->catatan_verifikasi ?: 'Otomatis lunas saat pesanan selesai.';
                    $update['diverifikasi_oleh'] = $userId;
                    $update['diverifikasi_pada'] = now();
                }
            }

            $pesanan->update($update);
            $pesanan->riwayatStatus()->create(['user_id' => $userId, 'status' => $statusBaru]);
        });

        $this->refresh();
    }

    /**
     * Potong atau kembalikan stok bahan baku bertipe PRIMER berdasarkan resep menu.
     */
    private function sesuaikanStokBahanPrimer(self $pesanan, string $arah): void
    {
        $details = $pesanan->detail()->with('menu.resep.bahan')->get();
        $totalPerBahan = [];

        foreach ($details as $d) {
            $resepList = $d->menu?->resep ?? collect();
            foreach ($resepList as $r) {
                $bahan = $r->bahan;
                if (! $bahan || ! $bahan->isPrimer()) {
                    continue;
                }

                $jumlah = (float) $r->takaran_per_porsi * (int) $d->qty;
                if ($jumlah <= 0) {
                    continue;
                }

                $totalPerBahan[$bahan->id] = ($totalPerBahan[$bahan->id] ?? 0) + $jumlah;
            }
        }

        foreach ($totalPerBahan as $bahanId => $jumlah) {
            $bahan = BahanBaku::whereKey($bahanId)->lockForUpdate()->first();
            if (! $bahan) {
                continue;
            }

            $stokBaru = $arah === 'kurang'
                ? max(0, (float) $bahan->stok - $jumlah)
                : (float) $bahan->stok + $jumlah;

            $bahan->update(['stok' => round($stokBaru, 2)]);
        }
    }

    /** Contoh hasil: CBS-20261129-0001 */
    public static function buatKode(): string
    {
        $awalan = config('catering.prefix_kode') . '-' . now()->format('Ymd') . '-';
        $urut = static::whereDate('created_at', today())->count() + 1;

        return $awalan . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
