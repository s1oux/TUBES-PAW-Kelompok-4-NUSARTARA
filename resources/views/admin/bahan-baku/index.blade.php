<x-page title="Bahan Baku">
    <x-slot name="actions"><x-btn-link :href="route('admin.bahan-baku.create')">Tambah Bahan</x-btn-link></x-slot>

    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="block text-xs font-medium text-gray-500">Cari bahan</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama bahan..." class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Tipe bahan</label>
            <select name="tipe" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="primer" @selected(request('tipe') === 'primer')>Primer (Resep)</option>
                <option value="sekunder" @selected(request('tipe') === 'sekunder')>Sekunder (Harian)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Status stok</label>
            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="menipis" @selected(request('status') === 'menipis')>Menipis</option>
                <option value="aman" @selected(request('status') === 'aman')>Aman</option>
            </select>
        </div>
        <div class="flex gap-2 lg:col-span-2">
            <x-primary-button>Terapkan</x-primary-button>
            <x-btn-link :href="route('admin.bahan-baku.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
        <strong>Catatan:</strong> Bahan <strong>Primer</strong> (seperti beras, ayam, daging, telur) terhubung ke resep menu dan otomatis terpotong saat pesanan berstatus <em>Diproses</em>. Bahan <strong>Sekunder</strong> (seperti minyak goreng, gula, bumbu harian) dicatat manual dan tidak dipotong otomatis per porsi.
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="nama" label="Nama" /></th>
                    <th class="px-4 py-3"><x-sort-link field="tipe" label="Tipe" /></th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3"><x-sort-link field="stok" label="Stok" /></th>
                    <th class="px-4 py-3"><x-sort-link field="stok_minimum" label="Stok Minimum" /></th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($bahan as $b)
                    @php $menipis = (float) $b->stok <= (float) $b->stok_minimum; @endphp
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $b->nama }}</td>
                        <td class="px-4 py-3">
                            @if ($b->isPrimer())
                                <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-800">Primer</span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Sekunder</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $b->satuan }}</td>
                        <td class="px-4 py-3">{{ (float) $b->stok }}</td>
                        <td class="px-4 py-3">{{ (float) $b->stok_minimum }}</td>
                        <td class="px-4 py-3">
                            @if ($menipis)
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs text-red-800">Menipis</span>
                            @else
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-800">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.bahan-baku.edit', $b) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.bahan-baku.destroy', $b) }}" onsubmit="return confirm('Hapus bahan baku ini?')" class="ms-3 inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data bahan baku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bahan->links() }}
</x-page>
