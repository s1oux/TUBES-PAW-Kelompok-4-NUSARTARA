<x-page title="Kategori Menu">
    <x-slot name="actions"><x-btn-link :href="route('admin.kategori.create')">Tambah Kategori</x-btn-link></x-slot>

    <form method="GET" class="flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow-sm">
        <div class="w-full sm:w-72">
            <label class="block text-xs font-medium text-gray-500">Cari kategori</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama kategori..." class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <x-primary-button>Cari</x-primary-button>
        <x-btn-link :href="route('admin.kategori.index')" variant="secondary">Reset</x-btn-link>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="nama" label="Nama" /></th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">Jumlah Menu</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($kategori as $k)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $k->nama }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $k->deskripsi }}</td>
                        <td class="px-4 py-3">{{ $k->menu_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.kategori.edit', $k) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')" class="ms-3 inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $kategori->links() }}
</x-page>
