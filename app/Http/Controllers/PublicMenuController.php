<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;

class PublicMenuController extends Controller
{
    public function index(Request $request)
    {
        $urut = $request->query('urut', 'nama');

        $menu = Menu::with('kategori')
            ->where('tersedia', true)
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_menu_id', $request->kategori))
            ->when($urut === 'termurah', fn ($q) => $q->orderBy('harga'))
            ->when($urut === 'termahal', fn ($q) => $q->orderByDesc('harga'))
            ->when(! in_array($urut, ['termurah', 'termahal'], true), fn ($q) => $q->orderBy('nama'))
            ->get();

        $kategori = KategoriMenu::orderBy('nama')->get();

        return view('menu.index', compact('menu', 'kategori', 'urut'));
    }
}
