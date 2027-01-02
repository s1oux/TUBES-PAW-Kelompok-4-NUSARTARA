<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['id', 'nama', 'pesanan_count', 'total_belanja', 'created_at'], true)
            ? $request->query('sort')
            : 'id';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $pelanggan = Pelanggan::with('user')
            ->withCount('pesanan')
            ->withSum(['pesanan as total_belanja' => fn ($q) => $q->where('status', '!=', 'dibatalkan')], 'total')
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = trim((string) $request->q);
                $q->where(function ($w) use ($keyword) {
                    $w->where('nama', 'like', '%' . $keyword . '%')
                        ->orWhere('no_hp', 'like', '%' . $keyword . '%')
                        ->orWhere('alamat', 'like', '%' . $keyword . '%')
                        ->orWhereHas('user', fn ($u) => $u->where('email', 'like', '%' . $keyword . '%'));
                });
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $totalPelanggan = Pelanggan::count();
        $pelangganBertransaksi = Pelanggan::whereHas('pesanan', fn ($q) => $q->where('status', '!=', 'dibatalkan'))->count();

        return view('admin.pelanggan.index', compact('pelanggan', 'totalPelanggan', 'pelangganBertransaksi'));
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('user');

        $pesanan = $pelanggan->pesanan()
            ->withCount('detail')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPesanan = $pelanggan->pesanan()->count();
        $pesananSelesai = $pelanggan->pesanan()->where('status', 'selesai')->count();
        $totalBelanja = (float) $pelanggan->pesanan()
            ->where('status', '!=', 'dibatalkan')
            ->sum('total');

        return view('admin.pelanggan.show', compact('pelanggan', 'pesanan', 'totalPesanan', 'pesananSelesai', 'totalBelanja'));
    }
}
