<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['nama', 'tipe', 'stok', 'stok_minimum'], true) ? $request->query('sort') : 'nama';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $bahan = BahanBaku::query()
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->when(in_array($request->query('tipe'), ['primer', 'sekunder'], true), fn ($q) => $q->where('tipe', $request->query('tipe')))
            ->when($request->query('status') === 'menipis', fn ($q) => $q->menipis())
            ->when($request->query('status') === 'aman', fn ($q) => $q->whereColumn('stok', '>', 'stok_minimum'))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.bahan-baku.index', compact('bahan'));
    }

    public function create()
    {
        return view('admin.bahan-baku.form', ['bahan' => new BahanBaku(['tipe' => BahanBaku::TIPE_PRIMER, 'stok' => 0, 'stok_minimum' => 0])]);
    }

    public function store(Request $request)
    {
        BahanBaku::create($this->validated($request));

        return redirect()->route('admin.bahan-baku.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('admin.bahan-baku.form', ['bahan' => $bahanBaku]);
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $bahanBaku->update($this->validated($request));

        return redirect()->route('admin.bahan-baku.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($bahanBaku->resep()->exists()) {
            return back()->with('error', 'Bahan baku tidak bisa dihapus karena dipakai di resep menu.');
        }

        $bahanBaku->delete();

        return redirect()->route('admin.bahan-baku.index')->with('success', 'Bahan baku berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'satuan' => ['required', 'string', 'max:20'],
            'tipe' => ['required', 'in:primer,sekunder'],
            'stok' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stok_minimum' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);
    }
}
