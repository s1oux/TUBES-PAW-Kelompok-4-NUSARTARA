<x-page title="Dashboard">
    @php
        $maxStatus = max(1, $perStatus->max('jumlah'));
        $maxTerlaris = max(1, (int) $terlaris->max('total_qty'));
    @endphp

    @if ($adalahPemilik)
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Omzet bulan ini" :value="'Rp ' . number_format($stat['omzet_bulan'], 0, ',', '.')" hint="Pesanan tidak dibatalkan" />
            <x-stat-card label="Pembayaran lunas bulan ini" :value="'Rp ' . number_format($stat['lunas_bulan'], 0, ',', '.')" />
            <x-stat-card label="Total omzet" :value="'Rp ' . number_format($stat['omzet_total'], 0, ',', '.')" />
            <x-stat-card label="Pelanggan terdaftar" :value="$stat['jumlah_pelanggan']" />
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total pesanan" :value="$stat['total_pesanan']" />
        <x-stat-card label="Menunggu konfirmasi" :value="$stat['menunggu']" />
        <x-stat-card label="Sedang diproses" :value="$stat['diproses']" />
        <x-stat-card label="Acara hari ini" :value="$stat['acara_hari_ini']" :hint="$stat['siap_dikirim'] . ' pesanan siap dikirim'" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800">Pesanan per status</h3>
            <div class="mt-4 space-y-3">
                @foreach ($perStatus as $s)
                    <div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">{{ $s['label'] }}</span><span class="font-medium">{{ $s['jumlah'] }}</span></div>
                        <div class="mt-1 h-2 rounded bg-gray-100"><div class="h-2 rounded bg-indigo-500" style="width: {{ round($s['jumlah'] / $maxStatus * 100) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-lg bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800">Menu terlaris</h3>
            <div class="mt-4 space-y-3">
                @forelse ($terlaris as $t)
                    <div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">{{ $t->nama_menu }}</span><span class="font-medium">{{ $t->total_qty }} porsi</span></div>
                        <div class="mt-1 h-2 rounded bg-gray-100"><div class="h-2 rounded bg-emerald-500" style="width: {{ round($t->total_qty / $maxTerlaris * 100) }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">Bahan baku menipis</h3>
                <a href="{{ route('admin.bahan-baku.index', ['status' => 'menipis']) }}" class="text-xs text-indigo-600 hover:underline">Lihat semua</a>
            </div>
            <ul class="mt-3 divide-y text-sm">
                @forelse ($bahanMenipis as $b)
                    <li class="flex justify-between py-2">
                        <span>{{ $b->nama }}</span>
                        <span class="text-red-600">{{ (float) $b->stok }} {{ $b->satuan }} <span class="text-gray-400">(min {{ (float) $b->stok_minimum }})</span></span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Semua stok bahan aman.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-lg bg-white p-5 shadow-sm">
            <h3 class="font-semibold text-gray-800">Stok menu hampir habis</h3>
            <ul class="mt-3 divide-y text-sm">
                @forelse ($menuStokRendah as $m)
                    <li class="flex justify-between py-2"><span>{{ $m->nama }}</span><span class="text-orange-600">{{ $m->stok_porsi }} porsi</span></li>
                @empty
                    <li class="py-2 text-gray-500">Semua stok menu aman.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="rounded-lg bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Pesanan terbaru</h3>
            <a href="{{ route('admin.pesanan.index') }}" class="text-xs text-indigo-600 hover:underline">Lihat semua</a>
        </div>
        <div class="mt-3 overflow-x-auto rounded-lg border border-[#EFEAE2]">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase text-gray-500">
                    <tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Pelanggan</th><th class="px-4 py-3">Tgl Acara</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($pesananTerbaru as $p)
                        <tr>
                            <td class="px-4 py-3"><a href="{{ route('admin.pesanan.show', $p) }}" class="text-indigo-600 hover:underline">{{ $p->kode_pesanan }}</a></td>
                            <td class="px-4 py-3">{{ $p->pelanggan?->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_acara->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">@rupiah($p->total)</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-page>
