<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class PublicMenuController extends Controller
{
    /** Halaman katalog. Data menu dimuat oleh public/js/cbs/katalog.js dari endpoint api() di bawah. */
    public function index()
    {
        return view('menu.index');
    }

    /**
     * REST API (GET /api/menu): kategori + menu yang tersedia, dipakai katalog & kalkulator pax.
     * Aturan bisnis (min porsi, H-n) ikut dikirim agar frontend tidak menulis angka sendiri.
     */
    public function api(): JsonResponse
    {
        $kategori = KategoriMenu::orderBy('id')->get()->map(fn (KategoriMenu $k) => [
            'id' => Str::slug($k->nama),
            'nama' => $k->nama,
            'deskripsi' => $k->deskripsi,
        ])->values();

        $menu = Menu::with('kategori')
            ->where('tersedia', true)
            ->orderBy('kategori_menu_id')
            ->orderBy('nama')
            ->get()
            ->map(function (Menu $m) {
                $slug = Str::slug($m->kategori->nama);

                return [
                    'id' => $m->id,
                    'kategori' => $slug,
                    'nama' => $m->nama,
                    'deskripsi' => $m->deskripsi,
                    'harga' => (int) round((float) $m->harga),
                    'stok' => $m->stok_porsi,
                    // Tabel menu belum punya kolom satuan: tumpeng dijual per paket, lainnya per porsi
                    'satuan' => $slug === 'tumpeng' ? 'paket' : 'porsi',
                    'foto_url' => $m->foto_url,
                    'tersedia' => $m->tersedia,
                ];
            })->values();

        return response()->json([
            'min_porsi' => (int) config('catering.min_porsi'),
            'min_hari_kirim' => (int) config('catering.min_hari_kirim'),
            'kategori' => $kategori,
            'menu' => $menu,
        ]);
    }
}
