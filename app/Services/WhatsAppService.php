<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    /**
     * Kirim notifikasi WhatsApp menggunakan Fonnte API.
     * Jika FONNTE_TOKEN belum diisi, pesan hanya dicatat di log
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

    /** Pesan konfirmasi saat pelanggan selesai checkout pesanan baru */
    public function kirimPesananBaru(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->formatPesanNusartara(
            $pesanan,
            'PESANAN DITERIMA',
            'Pesanan hidangan Anda sudah masuk ke dapur *NUSARTARA* dan saat ini menunggu verifikasi pembayaran oleh tim kami.',
            'Kami akan mengabari Anda kembali begitu pembayaran terverifikasi dan hidangan mulai disiapkan.'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Pesan saat pelanggan mengunggah ulang bukti pembayaran */
    public function kirimUploadBukti(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->formatPesanNusartara(
            $pesanan,
            'BUKTI PEMBAYARAN DITERIMA',
            'Bukti pembayaran terbaru Anda telah kami terima dan sedang dicek oleh pemilik *NUSARTARA*.',
            'Mohon ditunggu sebentar ya, kami akan segera mengonfirmasi status pembayaran Anda.'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Pesan saat status pesanan bergerak (Diproses, Siap Dikirim, Selesai, Dibatalkan) */
    public function kirimUpdateStatus(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        [$judul, $pengantar, $penutup] = match ($pesanan->status) {
            'diproses' => [
                'SEDANG DIMASAK DI DAPUR',
                'Kabar hangat dari dapur *NUSARTARA*! Pesanan Anda sedang diracik dan dimasak dengan bahan segar pilihan.',
                'Kami akan memberi kabar lagi ketika hidangan sudah selesai dikemas dan siap berangkat ke lokasi acara.',
            ],
            'siap_dikirim' => [
                'SIAP DIANTAR KE LOKASI',
                'Hidangan pesanan Anda sudah tertata rapi dan *siap dikirim* sesuai jadwal acara yang Anda pilih.',
                'Mohon pastikan lokasi pengantaran dan nomor yang bisa dihubungi sudah siap menerima pesanan.',
            ],
            'selesai' => [
                'PESANAN SELESAI',
                'Pesanan catering *NUSARTARA* Anda telah selesai. Semoga kehangatan masakan kami berkesan untuk seluruh tamu di acara Anda.',
                'Sampai jumpa di momen kebersamaan berikutnya!',
            ],
            'dibatalkan' => [
                'PESANAN DIBATALKAN',
                'Pesanan Anda di *NUSARTARA* telah dibatalkan. Stok menu yang sebelumnya dipesan sudah dikembalikan ke katalog.',
                'Jika Anda ingin menjadwalkan pesanan baru, silakan kunjungi katalog kami kapan saja.',
            ],
            default => [
                'PEMBARUAN PESANAN',
                'Ada pembaruan terbaru untuk pesanan catering *NUSARTARA* Anda.',
                'Terima kasih sudah memilih hidangan rumahan dari NUSARTARA.',
            ],
        };

        return $this->kirim($pesanan->pelanggan?->no_hp, $this->formatPesanNusartara($pesanan, $judul, $pengantar, $penutup));
    }

    /** Pesan saat pemilik memverifikasi (menerima / menolak) bukti pembayaran */
    public function kirimVerifikasiBayar(Pesanan $pesanan, bool $diterima): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        if ($diterima) {
            $judul = 'PEMBAYARAN TERVERIFIKASI';
            $pengantar = 'Pembayaran Anda untuk pesanan *NUSARTARA* sudah kami terima dan *terverifikasi*.';
            $penutup = 'Pesanan Anda aman terjadwal dan akan disiapkan sesuai tanggal acara.';
        } else {
            $judul = 'BUKTI PEMBAYARAN PERLU DIULANG';
            $alasan = $pesanan->catatan_verifikasi ? "\nCatatan tim: {$pesanan->catatan_verifikasi}" : '';
            $pengantar = 'Mohon maaf, bukti pembayaran Anda belum dapat kami verifikasi saat ini.' . $alasan;
            $penutup = 'Silakan masuk ke menu *Riwayat Pesanan* di website NUSARTARA untuk mengunggah ulang bukti pembayaran yang jelas dan valid.';
        }

        return $this->kirim($pesanan->pelanggan?->no_hp, $this->formatPesanNusartara($pesanan, $judul, $pengantar, $penutup));
    }

    /** Pesan saat admin memperbarui status pembayaran secara manual */
    public function kirimUpdateBayar(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing(['pelanggan', 'detail']);

        $pesan = $this->formatPesanNusartara(
            $pesanan,
            'STATUS PEMBAYARAN DIPERBARUI',
            'Informasi pembayaran pada pesanan *NUSARTARA* Anda telah kami perbarui.',
            'Jika ada pertanyaan mengenai tagihan atau pelunasan, silakan balas pesan ini.'
        );

        return $this->kirim($pesanan->pelanggan?->no_hp, $pesan);
    }

    /** Format pesan independen khas NUSARTARA (katering rumahan Nusantara) */
    private function formatPesanNusartara(Pesanan $pesanan, string $judul, string $pengantar, string $penutup): string
    {
        $nama = $pesanan->pelanggan?->nama ?? 'Sahabat NUSARTARA';
        $daftarMenu = $pesanan->detail
            ->map(fn ($d) => "- {$d->nama_menu} × {$d->qty}")
            ->implode("\n");

        $totalTagihan = 'Rp' . number_format((float) $pesanan->total, 0, ',', '.');
        $nominalBayar = $pesanan->nominal_bayar
            ? 'Rp' . number_format((float) $pesanan->nominal_bayar, 0, ',', '.')
            : '-';
        $tanggalAcara = $pesanan->tanggal_acara
            ? $pesanan->tanggal_acara->translatedFormat('l, d F Y')
            : '-';

        $baris = [
            "*NUSARTARA · {$judul}*",
            '',
            "Halo {$nama},",
            $pengantar,
            '',
            "No. Pesanan: *#{$pesanan->kode_pesanan}*",
            "Jadwal Acara: {$tanggalAcara}, pukul {$pesanan->jam_label} WIB",
            "Lokasi Antar: {$pesanan->alamat_antar}",
            '',
            '*Rincian Hidangan*',
            $daftarMenu,
            "Total Pesanan: *{$totalTagihan}*",
            "Pembayaran: {$pesanan->jenis_bayar_label} via {$pesanan->metode_bayar_label} ({$nominalBayar})",
            "Status Pembayaran: {$pesanan->status_bayar_label}",
            "Status Dapur: {$pesanan->status_label}",
        ];

        if (filled($pesanan->catatan)) {
            $baris[] = "Catatan Acara: {$pesanan->catatan}";
        }

        $baris[] = '';
        $baris[] = $penutup;
        $baris[] = '';
        $baris[] = '_Salam hangat dari dapur NUSARTARA._';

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
