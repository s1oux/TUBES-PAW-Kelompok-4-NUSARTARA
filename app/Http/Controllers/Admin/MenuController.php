<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['nama', 'harga', 'stok_porsi'], true) ? $request->query('sort') : 'nama';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $menu = Menu::with('kategori')
            ->withCount('detailPesanan')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_menu_id', $request->kategori))
            ->when($request->query('tersedia') === '1', fn ($q) => $q->where('tersedia', true))
            ->when($request->query('tersedia') === '0', fn ($q) => $q->where('tersedia', false))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $kategori = KategoriMenu::orderBy('nama')->get();

        return view('admin.menu.index', compact('menu', 'kategori'));
    }

    public function create()
    {
        return view('admin.menu.form', [
            'menu' => new Menu(['tersedia' => true, 'stok_porsi' => 0]),
            'kategori' => KategoriMenu::orderBy('nama')->get(),
            'bahan' => BahanBaku::primer()->orderBy('nama')->get(),
            'resepMap' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['tersedia'] = $request->boolean('tersedia');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $resep = $data['resep'] ?? [];
        unset($data['hapus_foto'], $data['resep']);
        $menu = Menu::create($data);
        $this->simpanResep($menu, $resep);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.form', [
            'menu' => $menu,
            'kategori' => KategoriMenu::orderBy('nama')->get(),
            'bahan' => BahanBaku::primer()->orderBy('nama')->get(),
            'resepMap' => $menu->resep->pluck('takaran_per_porsi', 'bahan_baku_id')->map(fn ($v) => (float) $v)->all(),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);
        $data['tersedia'] = $request->boolean('tersedia');

        if ($request->hasFile('foto')) {
            if ($menu->foto && ! str_starts_with($menu->foto, 'images/')) {
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        } elseif ($request->boolean('hapus_foto') && $menu->foto) {
            if (! str_starts_with($menu->foto, 'images/')) {
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = null;
        } else {
            unset($data['foto']);
        }

        $resep = $data['resep'] ?? [];
        unset($data['hapus_foto'], $data['resep']);
        $menu->update($data);
        $this->simpanResep($menu, $resep);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function toggleTersedia(Menu $menu)
    {
        $menu->update([
            'tersedia' => ! $menu->tersedia,
        ]);

        $pesan = $menu->tersedia
            ? "Menu \"{$menu->nama}\" berhasil diaktifkan."
            : "Menu \"{$menu->nama}\" berhasil dinonaktifkan.";

        return back()->with('success', $pesan);
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanan()->exists()) {
            return back()->with('error', 'Menu tidak bisa dihapus karena sudah pernah dipesan. Nonaktifkan saja dengan mengubah status menjadi tidak tersedia.');
        }

        if ($menu->foto && ! str_starts_with($menu->foto, 'images/')) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    /** Simpan resep: hanya bahan yang takarannya diisi (> 0) */
    private function simpanResep(Menu $menu, array $resep): void
    {
        $baris = collect($resep)
            ->filter(fn ($v) => $v !== null && $v !== '' && (float) $v > 0)
            ->only(BahanBaku::pluck('id')->all());

        DB::transaction(function () use ($menu, $baris) {
            $menu->resep()->delete();

            foreach ($baris as $bahanId => $takaran) {
                $menu->resep()->create([
                    'bahan_baku_id' => (int) $bahanId,
                    'takaran_per_porsi' => (float) $takaran,
                ]);
            }
        });
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kategori_menu_id' => ['required', 'exists:kategori_menu,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stok_porsi' => ['required', 'integer', 'min:0', 'max:1000000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'resep' => ['nullable', 'array'],
            'resep.*' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ]);
    }
}
