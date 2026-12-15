<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isPelanggan()) {
            return $this->pelanggan($user);
        }

        return $this->admin($user);
    }

    private function pelanggan(User $user)
    {
        $pelanggan = $user->pelanggan;
        $base = Pesanan::where('pelanggan_id', $pelanggan?->id ?? 0);

        return view('dashboard.pelanggan', [
            'total' => (clone $base)->count(),
            'aktif' => (clone $base)->whereIn('status', ['menunggu_konfirmasi', 'diproses', 'siap_dikirim'])->count(),
            'selesai' => (clone $base)->where('status', 'selesai')->count(),
            'terbaru' => (clone $base)->latest()->limit(5)->get(),
        ]);
    }

    private function admin(User $user)
    {
        $awalBulan = now()->startOfMonth();
        $tidakBatal = fn () => Pesanan::where('status', '!=', 'dibatalkan');

        $hitungStatus = Pesanan::select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')->pluck('jumlah', 'status');

        $perStatus = collect(Pesanan::STATUS)->map(fn ($label, $key) => [
            'label' => $label,
            'jumlah' => (int) ($hitungStatus[$key] ?? 0),
        ]);

        $terlaris = PesananDetail::select(
            'nama_menu',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(subtotal) as total_omzet')
        )
            ->whereHas('pesanan', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('nama_menu')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard.admin', [
            'adalahPemilik' => $user->isPemilik(),
            'stat' => [
                'total_pesanan' => Pesanan::count(),
                'menunggu' => (int) ($hitungStatus['menunggu_konfirmasi'] ?? 0),
                'diproses' => (int) ($hitungStatus['diproses'] ?? 0),
                'siap_dikirim' => (int) ($hitungStatus['siap_dikirim'] ?? 0),
                'acara_hari_ini' => Pesanan::whereDate('tanggal_acara', today())->where('status', '!=', 'dibatalkan')->count(),
                'omzet_bulan' => $tidakBatal()->where('created_at', '>=', $awalBulan)->sum('total'),
                'omzet_total' => $tidakBatal()->sum('total'),
                'lunas_bulan' => $tidakBatal()->where('status_bayar', 'lunas')->where('created_at', '>=', $awalBulan)->sum('total'),
                'jumlah_pelanggan' => Pelanggan::count(),
                'menu_aktif' => Menu::where('tersedia', true)->count(),
            ],
            'perStatus' => $perStatus,
            'terlaris' => $terlaris,
            'bahanMenipis' => BahanBaku::menipis()->orderBy('nama')->get(),
            'menuStokRendah' => Menu::where('tersedia', true)->where('stok_porsi', '<=', 20)->orderBy('stok_porsi')->limit(8)->get(),
            'pesananTerbaru' => Pesanan::with('pelanggan')->latest()->limit(6)->get(),
        ]);
    }
}
