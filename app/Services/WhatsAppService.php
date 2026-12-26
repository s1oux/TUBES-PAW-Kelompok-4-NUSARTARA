<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    /**
     * Kirim pesan teks ke nomor WhatsApp menggunakan Fonnte API.
     * Jika FONNTE_TOKEN belum diisi, pesan hanya dicatat di storage/logs/laravel.log
     * agar alur pemesanan tetap berjalan normal saat development.
     */
    public function kirim(?string $nomor, string $pesan): bool
    {
        if (! config('services.fonnte.enabled', true)) {
            return false;
        }

        $target = $this->normalisasiNomor($nomor);
        if (! $target) {
            Log::info('WhatsApp dilewati: nomor HP pelanggan kosong atau tidak valid.', [
                'nomor_asli' => $nomor,
            ]);

            return false;
        }

        $token = (string) config('services.fonnte.token');
        if ($token === '') {
            Log::info('WhatsApp (simulasi - FONNTE_TOKEN belum diisi)', [
                'target' => $target,
                'pesan' => $pesan,
            ]);

            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->asForm()
                ->post(config('services.fonnte.url', 'https://api.fonnte.com/send'), [
                    'target' => $target,
                    'message' => $pesan,
                    'countryCode' => (string) config('services.fonnte.country_code', '62'),
                ]);

            if (! $response->successful() || ($response->json('status') === false)) {
                Log::warning('Gagal mengirim WhatsApp via Fonnte.', [
                    'target' => $target,
                    'http_status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::error('Exception saat mengirim WhatsApp via Fonnte.', [
                'target' => $target,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /** Notifikasi saat pelanggan berhasil membuat pesanan baru */
    public function kirimPesananBaru(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->bangunStruk(
            $pesanan,
            'Terima kasih! Pesanan catering Anda di *NUSARTARA* telah kami terima dan sedang menunggu konfirmasi pembayaran.',
            'Kami akan segera mengirimkan notifikasi berikutnya setelah pembayaran Anda diverifikasi.'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Notifikasi saat pelanggan mengupload ulang bukti pembayaran */
    public function kirimUploadBukti(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->bangunStruk(
            $pesanan,
            'Bukti pembayaran Anda untuk pesanan *NUSARTARA* telah kami terima dan sedang menunggu verifikasi.',
            'Terima kasih telah mempercayakan kebutuhan catering Anda kepada kami!'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Notifikasi saat status pesanan berubah (Diproses, Siap Dikirim, Selesai, Dibatalkan) */
    public function kirimUpdateStatus(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pembuka = match ($pesanan->status) {
            'diproses' => 'Kabar baik! Pesanan catering Anda di *NUSARTARA* sekarang sedang *DIPROSES* oleh tim dapur kami.',
            'siap_dikirim' => 'Pesanan catering Anda di *NUSARTARA* sudah *SIAP DIKIRIM*. Mohon pastikan lokasi pengantaran siap menerima pesanan.',
            'selesai' => 'Pesanan catering Anda di *NUSARTARA* telah *SELESAI*. Semoga hidangan kami berkesan untuk acara Anda!',
            'dibatalkan' => 'Pesanan catering Anda di *NUSARTARA* telah *DIBATALKAN*.',
            default => 'Ada pembaruan status untuk pesanan catering Anda di *NUSARTARA*:',
        };

        $penutup = $pesanan->status === 'dibatalkan'
            ? 'Jika ada pertanyaan atau ingin memesan kembali, silakan hubungi tim NUSARTARA.'
            : 'Terima kasih telah mempercayakan catering Anda kepada kami!';

        return $this->kirim($pesanan->pelanggan?->no_hp, $this->bangunStruk($pesanan, $pembuka, $penutup));
    }

    /** Notifikasi saat pemilik menerima atau menolak bukti pembayaran */
    public function kirimVerifikasiBayar(Pesanan $pesanan, bool $diterima): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        if ($diterima) {
            $pembuka = 'Pembayaran Anda untuk pesanan *NUSARTARA* telah *DIVERIFIKASI*.';
            $penutup = 'Terima kasih! Tim kami akan segera memproses pesanan Anda sesuai jadwal acara.';
        } else {
            $pembuka = 'Mohon maaf, bukti pembayaran Anda untuk pesanan *NUSARTARA* *DITOLAK* dan perlu diupload ulang.';
            $catatan = $pesanan->catatan_verifikasi ? "\n*Alasan:* {$pesanan->catatan_verifikasi}" : '';
            $penutup = 'Silakan login ke website NUSARTARA untuk mengupload ulang bukti pembayaran yang valid.' . $catatan;
        }

        return $this->kirim($pesanan->pelanggan?->no_hp, $this->bangunStruk($pesanan, $pembuka, $penutup));
    }

    /** Notifikasi saat admin memperbarui status pembayaran secara manual */
    public function kirimUpdateBayar(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->bangunStruk(
            $pesanan,
            'Status pembayaran pesanan Anda di *NUSARTARA* telah diperbarui.',
            'Terima kasih telah mempercayakan catering Anda kepada kami!'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Format pesan struk WhatsApp ala referensi Laundry App */
    private function bangunStruk(Pesanan $pesanan, string $pembuka, string $penutup): string
    {
        $nama = $pesanan->pelanggan?->nama ?? 'Pelanggan';
        $daftarMenu = $pesanan->detail
            ->map(fn ($d) => "• {$d->nama_menu} ({$d->qty} porsi)")
            ->implode("\n");

        $totalPorsi = (int) $pesanan->detail->sum('qty');
        $totalTagihan = 'Rp' . number_format((float) $pesanan->total, 0, ',', '.');
        $nominalBayar = $pesanan->nominal_bayar
            ? 'Rp' . number_format((float) $pesanan->nominal_bayar, 0, ',', '.')
            : '-';
        $tanggalAcara = $pesanan->tanggal_acara
            ? $pesanan->tanggal_acara->translatedFormat('d M Y')
            : '-';
        $catatan = filled($pesanan->catatan) ? $pesanan->catatan : '-';

        $baris = [
            "Halo *{$nama}*,",
            '',
            $pembuka,
            '',
            "*Kode Pesanan:* #{$pesanan->kode_pesanan}",
            "*Menu:*\n{$daftarMenu}",
            "*Total Porsi:* {$totalPorsi} porsi",
            "*Total Tagihan:* {$totalTagihan}",
            "*Pembayaran:* {$pesanan->jenis_bayar_label} ({$pesanan->metode_bayar_label}) - {$nominalBayar}",
            "*Status Pembayaran:* " . strtoupper($pesanan->status_bayar_label),
            "*Status Pesanan:* " . strtoupper($pesanan->status_label),
            "*Jadwal Acara:* {$tanggalAcara}, {$pesanan->jam_label} WIB",
            "*Alamat Antar:* {$pesanan->alamat_antar}",
            "*Catatan:* {$catatan}",
            '',
            $penutup,
        ];

        return implode("\n", $baris);
    }

    /** Ubah format nomor HP Indonesia (08xx / +628xx / 8xx) menjadi 628xx */
    private function normalisasiNomor(?string $nomor): ?string
    {
        if (! $nomor) {
            return null;
        }

        $bersih = preg_replace('/\D+/', '', $nomor);
        if (! $bersih || strlen($bersih) < 8) {
            return null;
        }

        $kodeNegara = (string) config('services.fonnte.country_code', '62');

        if (str_starts_with($bersih, '0')) {
            return $kodeNegara . substr($bersih, 1);
        }

        if (str_starts_with($bersih, $kodeNegara)) {
            return $bersih;
        }

        return $kodeNegara . $bersih;
    }
}
