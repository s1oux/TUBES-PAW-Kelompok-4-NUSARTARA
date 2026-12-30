<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isPelanggan()) {
            return redirect()->route('pesanan.index');
        }

        return $this->admin($request, $user);
    }

    private function admin(Request $request, User $user)
    {
        $periode = $request->query('periode', 'semua');
        if (! in_array($periode, ['semua', 'hari_ini', 'bulan_ini', 'tahun_ini', 'kustom'], true)) {
            $periode = 'semua';
        }

        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $tglMulai = null;
        $tglSelesai = null;

        if ($periode === 'kustom' || $dari || $sampai) {
            $periode = 'kustom';
            try {
                $tglMulai = $dari ? Carbon::parse($dari)->startOfDay() : null;
            } catch (\Throwable) {
                $tglMulai = null;
                $dari = null;
            }
            try {
                $tglSelesai = $sampai ? Carbon::parse($sampai)->endOfDay() : null;
            } catch (\Throwable) {
                $tglSelesai = null;
                $sampai = null;
            }

            if ($tglMulai && $tglSelesai && $tglMulai->gt($tglSelesai)) {
                [$tglMulai, $tglSelesai] = [$tglSelesai->copy()->startOfDay(), $tglMulai->copy()->endOfDay()];
                [$dari, $sampai] = [$tglMulai->format('Y-m-d'), $tglSelesai->format('Y-m-d')];
            }

            if (! $tglMulai && ! $tglSelesai) {
                $periode = 'semua';
            }
        } elseif ($periode === 'hari_ini') {
            $tglMulai = today()->startOfDay();
            $tglSelesai = today()->endOfDay();
        } elseif ($periode === 'bulan_ini') {
            $tglMulai = now()->startOfMonth();
            $tglSelesai = now()->endOfMonth();
        } elseif ($periode === 'tahun_ini') {
            $tglMulai = now()->startOfYear();
            $tglSelesai = now()->endOfYear();
        }

        $labelPeriode = match ($periode) {
            'hari_ini' => 'Hari Ini (' . today()->format('d/m/Y') . ')',
            'bulan_ini' => 'Bulan Ini (' . now()->translatedFormat('F Y') . ')',
            'tahun_ini' => 'Tahun Ini (' . now()->year . ')',
            'kustom' => trim(($tglMulai ? $tglMulai->format('d/m/Y') : 'Awal') . ' – ' . ($tglSelesai ? $tglSelesai->format('d/m/Y') : 'Sekarang')),
            default => 'Semua Waktu',
        };

        $terapkanPeriode = function ($query) use ($tglMulai, $tglSelesai) {
            if ($tglMulai) {
                $query->where('created_at', '>=', $tglMulai);
            }
            if ($tglSelesai) {
                $query->where('created_at', '<=', $tglSelesai);
            }

            return $query;
        };

        $pesananPeriode = fn () => $terapkanPeriode(Pesanan::query());
        $tidakBatal = fn () => $pesananPeriode()->where('status', '!=', 'dibatalkan');

        $hitungStatus = $pesananPeriode()
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $perStatus = collect(Pesanan::STATUS)->map(fn ($label, $key) => [
            'label' => $label,
            'jumlah' => (int) ($hitungStatus[$key] ?? 0),
        ]);

        $terlaris = PesananDetail::select(
            'nama_menu',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(subtotal) as total_omzet')
        )
            ->whereHas('pesanan', fn ($q) => $terapkanPeriode($q->where('status', '!=', 'dibatalkan')))
            ->groupBy('nama_menu')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $pesananTerbaru = $pesananPeriode()
            ->with('pelanggan')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.admin', [
            'adalahPemilik' => $user->isPemilik(),
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai,
            'labelPeriode' => $labelPeriode,
            'stat' => [
                'total_pesanan' => $pesananPeriode()->count(),
                'menunggu' => (int) ($hitungStatus['menunggu_konfirmasi'] ?? 0),
                'diproses' => (int) ($hitungStatus['diproses'] ?? 0),
                'siap_dikirim' => (int) ($hitungStatus['siap_dikirim'] ?? 0),
                'acara_hari_ini' => Pesanan::whereDate('tanggal_acara', today())->where('status', '!=', 'dibatalkan')->count(),
                'omzet_periode' => $tidakBatal()->sum('total'),
                'lunas_periode' => $tidakBatal()->where('status_bayar', 'lunas')->sum('total'),
                'omzet_total' => Pesanan::where('status', '!=', 'dibatalkan')->sum('total'),
                'jumlah_pelanggan' => Pelanggan::count(),
                'menu_aktif' => Menu::where('tersedia', true)->count(),
            ],
            'perStatus' => $perStatus,
            'terlaris' => $terlaris,
            'bahanMenipis' => BahanBaku::menipis()->orderBy('nama')->get(),
            'menuStokRendah' => Menu::where('tersedia', true)->where('stok_porsi', '<=', 20)->orderBy('stok_porsi')->limit(8)->get(),
            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }
}
