<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class MidtransController extends Controller
{
    public function createSnapToken(Request $request, Pesanan $pesanan, MidtransService $midtrans): JsonResponse
    {
        abort_unless($pesanan->pelanggan?->user_id === $request->user()->id, 404);

        if ($pesanan->status === 'dibatalkan') {
            return response()->json(['message' => 'Pesanan sudah dibatalkan.'], 422);
        }

        if ($pesanan->status_verifikasi === 'terverifikasi') {
            return response()->json(['message' => 'Pembayaran pesanan ini sudah terverifikasi.'], 422);
        }

        $data = $request->validate([
            'jenis_bayar' => ['required', Rule::in(array_keys(Pesanan::JENIS_BAYAR))],
        ]);

        try {
            $pesanan->loadMissing('pelanggan.user');
            $hasil = $midtrans->createSnapToken($pesanan, $data['jenis_bayar']);

            $pesanan->update([
                'jenis_bayar' => $data['jenis_bayar'],
                'metode_bayar' => 'qris',
                'nominal_bayar' => $hasil['gross_amount'],
            ]);

            return response()->json($hasil);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function confirmPayment(Request $request, Pesanan $pesanan, MidtransService $midtrans, WhatsAppService $whatsapp): JsonResponse
    {
        abort_unless($pesanan->pelanggan?->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
        ]);

        $statusData = $midtrans->getTransactionStatus($data['order_id']);
        $trxStatus = $statusData['transaction_status'] ?? null;

        if (! in_array($trxStatus, ['settlement', 'capture'], true)) {
            return response()->json([
                'message' => 'Pembayaran belum tercatat selesai di Midtrans (status: ' . ($trxStatus ?? 'tidak diketahui') . ').',
            ], 422);
        }

        $statusBayarBaru = $pesanan->jenis_bayar === 'dp' ? 'dp' : 'lunas';

        $pesanan->update([
            'metode_bayar' => 'qris',
            'status_bayar' => $statusBayarBaru,
            'status_verifikasi' => 'terverifikasi',
            'catatan_verifikasi' => 'Terverifikasi otomatis via Midtrans Sandbox (' . $data['order_id'] . ').',
            'diverifikasi_pada' => now(),
        ]);

        try {
            $whatsapp->kirimUpdateBayar($pesanan->fresh(['pelanggan', 'detail']));
        } catch (Throwable) {
            // Abaikan error WA agar konfirmasi pembayaran tetap sukses
        }

        return response()->json([
            'ok' => true,
            'message' => 'Pembayaran QRIS berhasil diverifikasi otomatis melalui Midtrans Sandbox.',
        ]);
    }
}
