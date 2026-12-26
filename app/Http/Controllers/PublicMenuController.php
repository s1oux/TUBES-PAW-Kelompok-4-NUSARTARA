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
     * Aturan bisnis (min porsi per kategori, H-n) ikut dikirim agar frontend tidak menulis angka sendiri.
     */
    public function api(): JsonResponse
    {
        $minDefault = (int) config('catering.min_porsi', 20);
        $minPerKategori = config('catering.min_porsi_per_kategori', []);

        $kategori = KategoriMenu::orderBy('id')->get()->map(function (KategoriMenu $k) use ($minPerKategori, $minDefault) {
            $slug = Str::slug($k->nama);

            return [
                'id' => $slug,
                'nama' => $k->nama,
                'deskripsi' => $k->deskripsi,
                'satuan' => $slug === 'tumpeng' ? 'paket' : 'porsi',
                'min_order' => (int) ($minPerKategori[$slug] ?? $minDefault),
            ];
        })->values();

        $menu = Menu::with('kategori')
            ->where('tersedia', true)
            ->orderBy('kategori_menu_id')
            ->orderBy('nama')
            ->get()
            ->map(function (Menu $m) use ($minPerKategori, $minDefault) {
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
                    'min_order' => (int) ($minPerKategori[$slug] ?? $minDefault),
                    'foto_url' => $m->foto_url,
                    'tersedia' => $m->tersedia,
                ];
            })->values();

        return response()->json([
            'min_porsi' => $minDefault,
            'min_porsi_per_kategori' => $minPerKategori,
            'min_hari_kirim' => (int) config('catering.min_hari_kirim'),
            'kategori' => $kategori,
            'menu' => $menu,
        ]);
    }
}
