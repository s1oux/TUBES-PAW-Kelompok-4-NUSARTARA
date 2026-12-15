<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['nama', 'no_hp', 'pesanan_count'], true) ? $request->query('sort') : 'nama';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $pelanggan = Pelanggan::with('user')->withCount('pesanan')
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(fn ($w) => $w->where('nama', 'like', '%' . $request->q . '%')
                    ->orWhere('no_hp', 'like', '%' . $request->q . '%'));
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('admin.pelanggan.form', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validated($request));

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validated($request));

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pesanan()->exists()) {
            return back()->with('error', 'Pelanggan tidak bisa dihapus karena sudah memiliki pesanan.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -, minimal 8 digit.',
        ]);
    }
}
