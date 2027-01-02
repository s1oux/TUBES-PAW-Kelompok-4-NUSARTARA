<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key', '');
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    private function statusApiUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        return "{$base}/{$orderId}/status";
    }

    /**
     * Membuat Snap Token untuk pembayaran QRIS Midtrans Sandbox.
     *
     * @return array{token: string, order_id: string, gross_amount: int}
     */
    public function createSnapToken(Pesanan $pesanan, string $jenisBayar): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans Sandbox belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env.');
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $dpPersen = (int) config('catering.dp_persen', 50);
        $grossAmount = (int) round(
            $jenisBayar === 'dp'
                ? ((float) $pesanan->total * $dpPersen / 100)
                : (float) $pesanan->total
        );

        // Tambahkan timestamp agar percobaan ulang pembayaran tidak bentrok order_id di Midtrans
        $orderId = $pesanan->kode_pesanan . '-' . now()->format('His');
        $namaPelanggan = $pesanan->pelanggan?->nama ?? 'Pelanggan NUSARTARA';
        $emailPelanggan = $pesanan->pelanggan?->user?->email ?? 'pelanggan@example.com';
        $noHp = $pesanan->pelanggan?->no_hp ?? '';

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'enabled_payments' => ['other_qris', 'gopay', 'shopeepay'],
            'item_details' => [
                [
                    'id' => $pesanan->kode_pesanan,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => mb_substr(
                        ($jenisBayar === 'dp' ? "DP {$dpPersen}% " : 'Pelunasan ') . $pesanan->kode_pesanan,
                        0,
                        50
                    ),
                ],
            ],
            'customer_details' => [
                'first_name' => $namaPelanggan,
                'email' => $emailPelanggan,
                'phone' => $noHp !== '-' ? $noHp : '',
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->post($this->snapApiUrl(), $payload);

        if (! $response->successful() || ! $response->json('token')) {
            $pesan = $response->json('error_messages.0') ?? 'Gagal membuat transaksi Midtrans Sandbox.';
            throw new RuntimeException($pesan);
        }

        return [
            'token' => (string) $response->json('token'),
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
        ];
    }

    /**
     * Cek status transaksi langsung ke server Midtrans.
     */
    public function getTransactionStatus(string $orderId): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get($this->statusApiUrl($orderId));

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }
}
