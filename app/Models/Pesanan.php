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
        'belum_bayar' => 'Belum Bayar',
        'dp' => 'DP',
        'lunas' => 'Lunas',
    ];

    /** Alur perpindahan status yang diizinkan */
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
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'total' => 'decimal:2',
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

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusBayarLabelAttribute(): string
    {
        return self::STATUS_BAYAR[$this->status_bayar] ?? $this->status_bayar;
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

    /**
     * Ubah status pesanan + catat riwayat.
     * Kalau dibatalkan, stok porsi menu dikembalikan otomatis.
     */
    public function ubahStatus(string $statusBaru, ?int $userId): void
    {
        DB::transaction(function () use ($statusBaru, $userId) {
            $pesanan = static::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if (! $pesanan->bisaPindahKe($statusBaru)) {
                throw new DomainException('Perubahan status tidak diizinkan dari status saat ini.');
            }

            if ($statusBaru === 'dibatalkan') {
                foreach ($pesanan->detail as $d) {
                    Menu::whereKey($d->menu_id)->increment('stok_porsi', $d->qty);
                }
            }

            $pesanan->update(['status' => $statusBaru]);
            $pesanan->riwayatStatus()->create(['user_id' => $userId, 'status' => $statusBaru]);
        });

        $this->refresh();
    }

    /** Contoh hasil: CBS-20261129-0001 */
    public static function buatKode(): string
    {
        $awalan = config('catering.prefix_kode') . '-' . now()->format('Ymd') . '-';
        $urut = static::whereDate('created_at', today())->count() + 1;

        return $awalan . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
