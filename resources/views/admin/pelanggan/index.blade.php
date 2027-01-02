<x-page title="Data Pelanggan">
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-lg bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total Pelanggan Terdaftar</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $totalPelanggan }}</p>
        </div>
        <div class="rounded-lg bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Pelanggan Pernah Bertransaksi</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $pelangganBertransaksi }}</p>
        </div>
    </div>

    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
        <div>
            <label class="block text-xs font-medium text-gray-500">Cari nama / email / no. HP</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Dewi, 0812..., email..." class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div class="flex gap-2 lg:col-span-2">
            <x-primary-button>Terapkan</x-primary-button>
            <x-btn-link :href="route('admin.pelanggan.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="nama" label="Nama Pelanggan" /></th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">No. HP</th>
                    <th class="px-4 py-3"><x-sort-link field="pesanan_count" label="Pesanan" /></th>
                    <th class="px-4 py-3"><x-sort-link field="total_belanja" label="Total Belanja" /></th>
                    <th class="px-4 py-3"><x-sort-link field="created_at" label="Terdaftar" /></th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pelanggan as $p)
                    <tr>
                        <td class="px-4 py-3 font-medium">
                            {{ $p->nama }}
                            <span class="block text-xs font-normal text-gray-400">ID #{{ $p->id }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $p->user?->email ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->no_hp ?: '-' }}</td>
                        <td class="px-4 py-3">{{ $p->pesanan_count }} pesanan</td>
                        <td class="px-4 py-3 font-medium">@rupiah($p->total_belanja ?? 0)</td>
                        <td class="px-4 py-3 text-gray-500">{{ $p->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.pelanggan.show', $p) }}" class="text-indigo-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data pelanggan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pelanggan->links() }}
</x-page>
