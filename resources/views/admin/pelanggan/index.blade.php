<x-page title="Data Pelanggan">
    <x-slot name="actions"><x-btn-link :href="route('admin.pelanggan.create')">Tambah Pelanggan</x-btn-link></x-slot>

    <form method="GET" class="flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow-sm">
        <div class="w-full sm:w-72">
            <label class="block text-xs font-medium text-gray-500">Cari nama / nomor HP</label>
            <input type="text" name="q" value="{{ request('q') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <x-primary-button>Cari</x-primary-button>
        <x-btn-link :href="route('admin.pelanggan.index')" variant="secondary">Reset</x-btn-link>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="nama" label="Nama" /></th>
                    <th class="px-4 py-3"><x-sort-link field="no_hp" label="No. HP" /></th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Akun</th>
                    <th class="px-4 py-3"><x-sort-link field="pesanan_count" label="Pesanan" /></th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pelanggan as $p)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $p->nama }}</td>
                        <td class="px-4 py-3">{{ $p->no_hp }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ \Illuminate\Support\Str::limit($p->alamat, 50) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $p->user?->email ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->pesanan_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.pelanggan.edit', $p) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus pelanggan ini?')" class="ms-3 inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pelanggan->links() }}
</x-page>
