<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Resep;
use App\Services\WhatsAppService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $sort = in_array($request->query('sort'), ['kode_pesanan', 'tanggal_acara', 'total', 'status', 'created_at'], true)
            ? $request->query('sort') : 'created_at';
        $dir = $request->query('dir');
        $dir = in_array($dir, ['asc', 'desc'], true) ? $dir : 'desc';

        $pesanan = Pesanan::with('pelanggan')
            ->withSum('detail as total_porsi', 'qty')
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($w) use ($request) {
                    $w->where('kode_pesanan', 'like', '%' . $request->q . '%')
                        ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', '%' . $request->q . '%'));
                });
            })
            ->when(array_key_exists((string) $request->status, Pesanan::STATUS), fn ($q) => $q->where('status', $request->status))
            ->when(array_key_exists((string) $request->status_bayar, Pesanan::STATUS_BAYAR), fn ($q) => $q->where('status_bayar', $request->status_bayar))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal_acara', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal_acara', '<=', $request->sampai))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan.user', 'detail', 'riwayatStatus.user']);

        // Estimasi kebutuhan bahan = qty menu x takaran resep, dijumlah per bahan
        $kebutuhan = Resep::with('bahan')
            ->whereIn('menu_id', $pesanan->detail->pluck('menu_id'))
            ->get()
            ->groupBy('bahan_baku_id')
            ->map(function ($baris) use ($pesanan) {
                $perlu = 0;
                foreach ($baris as $r) {
                    $qty = $pesanan->detail->where('menu_id', $r->menu_id)->sum('qty');
                    $perlu += (float) $r->takaran_per_porsi * $qty;
                }
                $bahan = $baris->first()->bahan;

                return [
                    'nama' => $bahan->nama,
                    'satuan' => $bahan->satuan,
                    'perlu' => $perlu,
                    'stok' => (float) $bahan->stok,
                ];
            })
            ->sortBy('nama')
            ->values();

        return view('admin.pesanan.show', compact('pesanan', 'kebutuhan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan, WhatsAppService $whatsapp)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pesanan::STATUS))],
        ]);

        try {
            $pesanan->ubahStatus($data['status'], $request->user()->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $whatsapp->kirimUpdateStatus($pesanan->fresh(['pelanggan', 'detail']));

        $pesan = 'Status pesanan diubah menjadi "' . $pesanan->status_label . '".';
        if ($data['status'] === 'dibatalkan') {
            $pesan .= ' Stok porsi menu sudah dikembalikan dan status verifikasi pembayaran diperbarui.';
        } elseif ($data['status'] === 'selesai') {
            $pesan .= ' Status pembayaran otomatis diubah menjadi Lunas.';
        }

        return back()->with('success', $pesan);
    }

    public function updateBayar(Request $request, Pesanan $pesanan, WhatsAppService $whatsapp)
    {
        $data = $request->validate([
            'status_bayar' => ['required', Rule::in(array_keys(Pesanan::STATUS_BAYAR))],
        ]);

        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak bisa diubah status pembayarannya.');
        }

        if (! $pesanan->bisaPindahBayarKe($data['status_bayar'])) {
            return back()->with('error', 'Status pembayaran tidak boleh dikembalikan ke tahap sebelumnya.');
        }

        $pesanan->update($data);

        $whatsapp->kirimUpdateBayar($pesanan->fresh(['pelanggan', 'detail']));

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    public function verifikasiBayar(Request $request, Pesanan $pesanan, WhatsAppService $whatsapp)
    {
        $data = $request->validate([
            'aksi' => ['required', Rule::in(['terima', 'tolak'])],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak bisa diverifikasi pembayarannya.');
        }

        if (! $pesanan->bukti_bayar) {
            return back()->with('error', 'Pelanggan belum mengupload bukti pembayaran.');
        }

        if ($pesanan->status_verifikasi === 'terverifikasi') {
            return back()->with('error', 'Bukti pembayaran sudah diverifikasi dan tidak dapat diubah lagi.');
        }

        if ($data['aksi'] === 'terima') {
            $statusBayarBaru = $pesanan->jenis_bayar === 'dp' ? 'dp' : 'lunas';

            $pesanan->update([
                'status_verifikasi' => 'terverifikasi',
                'status_bayar' => $statusBayarBaru,
                'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
                'diverifikasi_oleh' => $request->user()->id,
                'diverifikasi_pada' => now(),
            ]);

            $whatsapp->kirimVerifikasiBayar($pesanan->fresh(['pelanggan', 'detail']), true);

            return back()->with('success', 'Bukti pembayaran diverifikasi. Status pembayaran otomatis diubah menjadi ' . $pesanan->status_bayar_label . '.');
        }

        $pesanan->update([
            'status_verifikasi' => 'ditolak',
            'status_bayar' => 'belum_bayar',
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? 'Bukti pembayaran belum valid. Silakan upload ulang.',
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_pada' => now(),
        ]);

        $whatsapp->kirimVerifikasiBayar($pesanan->fresh(['pelanggan', 'detail']), false);

        return back()->with('success', 'Bukti pembayaran ditolak. Pelanggan dapat mengupload ulang bukti pembayaran.');
    }
}
