<x-page title="Pesanan Masuk">
    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="block text-xs font-medium text-gray-500">Cari kode / nama pelanggan</label>
            <input type="text" name="q" value="{{ request('q') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Status</label>
            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                @foreach (\App\Models\Pesanan::STATUS as $k => $label)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Pembayaran</label>
            <select name="status_bayar" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                @foreach (\App\Models\Pesanan::STATUS_BAYAR as $k => $label)
                    <option value="{{ $k }}" @selected(request('status_bayar') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Acara dari</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error :messages="$errors->get('dari')" class="mt-1" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Acara sampai</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error :messages="$errors->get('sampai')" class="mt-1" />
        </div>
        <div class="flex gap-2 sm:col-span-2 lg:col-span-6">
            <x-primary-button>Terapkan</x-primary-button>
            <x-btn-link :href="route('admin.pesanan.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="kode_pesanan" label="Kode" /></th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3"><x-sort-link field="tanggal_acara" label="Tgl Acara" /></th>
                    <th class="px-4 py-3">Porsi</th>
                    <th class="px-4 py-3"><x-sort-link field="total" label="Total" /></th>
                    <th class="px-4 py-3"><x-sort-link field="status" label="Status" /></th>
                    <th class="px-4 py-3">Bayar</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pesanan as $p)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $p->kode_pesanan }}</td>
                        <td class="px-4 py-3">{{ $p->pelanggan?->nama }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_acara->format('d/m/Y') }} {{ $p->jam_label }}</td>
                        <td class="px-4 py-3">{{ (int) $p->total_porsi }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">@rupiah($p->total)</td>
                        <td class="px-4 py-3"><x-status-badge :status="$p->status" /></td>
                        <td class="px-4 py-3"><x-status-badge :status="$p->status_bayar" /></td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.pesanan.show', $p) }}" class="text-indigo-600 hover:underline">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Tidak ada pesanan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links() }}
</x-page>
