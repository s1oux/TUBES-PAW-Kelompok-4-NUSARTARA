<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$base, $filter] = $this->basis($request);

        $idPesanan = (clone $base)->select('id');

        $ringkasan = [
            'jumlah_pesanan' => (clone $base)->count(),
            'total_porsi' => (int) PesananDetail::whereIn('pesanan_id', $idPesanan)->sum('qty'),
            'omzet' => (clone $base)->sum('total'),
            'lunas' => (clone $base)->where('status_bayar', 'lunas')->sum('total'),
        ];

        $rekapMenu = PesananDetail::whereIn('pesanan_id', $idPesanan)
            ->selectRaw('nama_menu, SUM(qty) as qty, SUM(subtotal) as omzet')
            ->groupBy('nama_menu')
            ->orderByDesc('qty')
            ->get();

        $pesanan = (clone $base)->with('pelanggan')
            ->withSum('detail as total_porsi', 'qty')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.laporan.index', compact('ringkasan', 'rekapMenu', 'pesanan', 'filter'));
    }

    public function export(Request $request)
    {
        [$base, $filter] = $this->basis($request);

        $namaFile = 'laporan-penjualan-' . $filter['dari'] . '-sd-' . $filter['sampai'] . '.csv';

        // Cegah CSV/formula injection di Excel
        $aman = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($base, $aman) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8

            fputcsv($out, [
                'Kode Pesanan', 'Tanggal Pesan', 'Tanggal Acara', 'Jam Acara', 'Pelanggan',
                'No HP', 'Total Porsi', 'Total (Rp)', 'Status', 'Status Bayar',
            ], ';');

            (clone $base)->with('pelanggan')
                ->withSum('detail as total_porsi', 'qty')
                ->chunkById(200, function ($rows) use ($out, $aman) {
                    foreach ($rows as $p) {
                        fputcsv($out, [
                            $p->kode_pesanan,
                            $p->created_at->format('d/m/Y H:i'),
                            $p->tanggal_acara->format('d/m/Y'),
                            $p->jam_label,
                            $aman($p->pelanggan?->nama ?? '-'),
                            $aman($p->pelanggan?->no_hp ?? '-'),
                            (int) $p->total_porsi,
                            (int) $p->total,
                            $p->status_label,
                            $p->status_bayar_label,
                        ], ';');
                    }
                });

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        [$base, $filter] = $this->basis($request);

        $idPesanan = (clone $base)->select('id');

        $ringkasan = [
            'jumlah_pesanan' => (clone $base)->count(),
            'total_porsi' => (int) PesananDetail::whereIn('pesanan_id', $idPesanan)->sum('qty'),
            'omzet' => (clone $base)->sum('total'),
            'lunas' => (clone $base)->where('status_bayar', 'lunas')->sum('total'),
        ];

        $rekapMenu = PesananDetail::whereIn('pesanan_id', $idPesanan)
            ->selectRaw('nama_menu, SUM(qty) as qty, SUM(subtotal) as omzet')
            ->groupBy('nama_menu')
            ->orderByDesc('qty')
            ->get();

        $pesanan = (clone $base)->with('pelanggan')
            ->withSum('detail as total_porsi', 'qty')
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('ringkasan', 'rekapMenu', 'pesanan', 'filter'))
            ->setPaper('a4', 'landscape');

        $namaFile = 'laporan-penjualan-' . $filter['dari'] . '-sd-' . $filter['sampai'] . '.pdf';

        return $pdf->download($namaFile);
    }

    /** Query dasar + nilai filter yang dipakai di tampilan dan export */
    private function basis(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable'],
        ]);

        $dari = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: today()->toDateString();
        $status = array_key_exists((string) $request->input('status'), Pesanan::STATUS) ? $request->input('status') : '';

        $base = Pesanan::query()
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai);

        // Default: semua pesanan kecuali yang dibatalkan
        $status !== '' ? $base->where('status', $status) : $base->where('status', '!=', 'dibatalkan');

        return [$base, compact('dari', 'sampai', 'status')];
    }
}
