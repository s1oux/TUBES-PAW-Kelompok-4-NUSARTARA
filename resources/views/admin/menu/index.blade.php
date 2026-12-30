<x-page title="Menu Catering">
    <x-slot name="actions"><x-btn-link :href="route('admin.menu.create')">Tambah Menu</x-btn-link></x-slot>

    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="block text-xs font-medium text-gray-500">Cari menu</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama menu..." class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Kategori</label>
            <select name="kategori" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Ketersediaan</label>
            <select name="tersedia" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="1" @selected(request('tersedia') === '1')>Tersedia</option>
                <option value="0" @selected(request('tersedia') === '0')>Tidak tersedia</option>
            </select>
        </div>
        <div class="flex gap-2 lg:col-span-2">
            <x-primary-button>Terapkan</x-primary-button>
            <x-btn-link :href="route('admin.menu.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3"><x-sort-link field="nama" label="Nama" /></th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3"><x-sort-link field="harga" label="Harga" /></th>
                    <th class="px-4 py-3"><x-sort-link field="stok_porsi" label="Stok Porsi" /></th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($menu as $m)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($m->foto_url)
                                <img src="{{ $m->foto_url }}" alt="" class="h-10 w-10 rounded object-cover">
                            @else
                                <div class="h-10 w-10 rounded bg-gray-100"></div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $m->nama }}</td>
                        <td class="px-4 py-3">{{ $m->kategori->nama }}</td>
                        <td class="px-4 py-3">@rupiah($m->harga)</td>
                        <td class="px-4 py-3">{{ $m->stok_porsi }}</td>
                        <td class="px-4 py-3">
                            @if ($m->tersedia)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-800">Tersedia</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.menu.edit', $m) }}" class="text-indigo-600 hover:underline">Ubah</a>

                            <form method="POST" action="{{ route('admin.menu.toggle-tersedia', $m) }}" class="ms-3 inline">
                                @csrf @method('PATCH')
                                @if ($m->tersedia)
                                    <button type="submit" class="text-amber-600 hover:underline">Nonaktifkan</button>
                                @else
                                    <button type="submit" class="text-green-600 hover:underline">Aktifkan</button>
                                @endif
                            </form>

                            @if ($m->detail_pesanan_count === 0)
                                <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" onsubmit="return confirm('Hapus menu ini?')" class="ms-3 inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @else
                                <span class="ms-3 text-xs text-gray-400" title="Menu sudah memiliki {{ $m->detail_pesanan_count }} riwayat pesanan">Pernah dipesan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $menu->links() }}
</x-page>
