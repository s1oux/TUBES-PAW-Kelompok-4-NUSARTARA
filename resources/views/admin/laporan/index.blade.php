<x-page title="Laporan Penjualan">
    <x-slot name="actions">
        <x-btn-link :href="route('admin.laporan.export-pdf', $filter)">Export PDF</x-btn-link>
        <x-btn-link :href="route('admin.laporan.export', $filter)" variant="secondary">Export CSV</x-btn-link>
    </x-slot>

    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="block text-xs font-medium text-gray-500">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $filter['dari'] }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error :messages="$errors->get('dari')" class="mt-1" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $filter['sampai'] }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error :messages="$errors->get('sampai')" class="mt-1" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Status</label>
            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua (kecuali dibatalkan)</option>
                @foreach (\App\Models\Pesanan::STATUS as $k => $label)
                    <option value="{{ $k }}" @selected($filter['status'] === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 lg:col-span-2">
            <x-primary-button>Tampilkan</x-primary-button>
            <x-btn-link :href="route('admin.laporan.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <p class="text-sm text-gray-500">Periode berdasarkan tanggal pesanan dibuat: {{ \Carbon\Carbon::parse($filter['dari'])->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($filter['sampai'])->translatedFormat('d F Y') }}.</p>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Jumlah pesanan" :value="$ringkasan['jumlah_pesanan']" />
        <x-stat-card label="Total porsi" :value="$ringkasan['total_porsi']" />
        <x-stat-card label="Total penjualan" :value="'Rp ' . number_format($ringkasan['omzet'], 0, ',', '.')" />
        <x-stat-card label="Sudah lunas" :value="'Rp ' . number_format($ringkasan['lunas'], 0, ',', '.')" />
    </div>

    <div class="rounded-lg bg-white p-5 shadow-sm">
        <h3 class="font-semibold text-gray-800">Rekap per menu</h3>
        <div class="mt-3 overflow-x-auto rounded-lg border border-[#EFEAE2]">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase text-gray-500">
                    <tr><th class="px-4 py-3">Menu</th><th class="px-4 py-3 text-right">Porsi</th><th class="px-4 py-3 text-right">Penjualan</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($rekapMenu as $r)
                        <tr><td class="px-4 py-3">{{ $r->nama_menu }}</td><td class="px-4 py-3 text-right">{{ $r->qty }}</td><td class="px-4 py-3 text-right whitespace-nowrap">@rupiah($r->omzet)</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Tgl Pesan</th><th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Porsi</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pesanan as $p)
                    <tr>
                        <td class="px-4 py-3"><a href="{{ route('admin.pesanan.show', $p) }}" class="text-indigo-600 hover:underline">{{ $p->kode_pesanan }}</a></td>
                        <td class="px-4 py-3">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $p->pelanggan?->nama }}</td>
                        <td class="px-4 py-3">{{ (int) $p->total_porsi }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">@rupiah($p->total)</td>
                        <td class="px-4 py-3"><x-status-badge :status="$p->status" /></td>
                        <td class="px-4 py-3"><x-status-badge :status="$p->status_bayar" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Tidak ada pesanan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links() }}
</x-page>
