<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriMenuController extends Controller
{
    public function index(Request $request)
    {
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $kategori = KategoriMenu::withCount('menu')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->orderBy('nama', $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new KategoriMenu()]);
    }

    public function store(Request $request)
    {
        KategoriMenu::create($this->validated($request));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori)
    {
        $kategori->update($this->validated($request, $kategori));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori)
    {
        if ($kategori->menu()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh menu.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?KategoriMenu $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_menu', 'nama')->ignore($kategori?->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
