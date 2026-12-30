<x-page title="Dashboard">
    @php
        $maxStatus = max(1, $perStatus->max('jumlah'));
        $maxTerlaris = max(1, (int) $terlaris->max('total_qty'));
    @endphp

    <form method="GET" action="{{ route('dashboard') }}" class="rounded-lg bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500">Periode</label>
                <select name="periode" class="mt-1 block rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="semua" @selected($periode === 'semua')>Semua Waktu</option>
                    <option value="hari_ini" @selected($periode === 'hari_ini')>Hari Ini</option>
                    <option value="bulan_ini" @selected($periode === 'bulan_ini')>Bulan Ini</option>
                    <option value="tahun_ini" @selected($periode === 'tahun_ini')>Tahun Ini</option>
                    <option value="kustom" @selected($periode === 'kustom')>Rentang Tanggal</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="mt-1 block rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="mt-1 block rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="flex gap-2">
                <x-primary-button>Terapkan</x-primary-button>
                <x-btn-link :href="route('dashboard')" variant="secondary">Reset</x-btn-link>
            </div>
            <div class="ms-auto text-xs text-gray-500">
                Menampilkan: <span class="font-semibold text-gray-800">{{ $labelPeriode }}</span>
            </div>
        </div>
    </form>

    @if ($adalahPemilik)
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Omzet periode aktif" :value="'Rp ' . number_format($stat['omzet_periode'], 0, ',', '.')" :hint="$labelPeriode . ' (non-batal)'" />
            <x-stat-card label="Pembayaran lunas" :value="'Rp ' . number_format($stat['lunas_periode'], 0, ',', '.')" :hint="$labelPeriode" />
            <x-stat-card label="Total omzet keseluruhan" :value="'Rp ' . number_format($stat['omzet_total'], 0, ',', '.')" hint="Sepanjang waktu (non-batal)" />
            <x-stat-card label="Pelanggan terdaftar" :value="$stat['jumlah_pelanggan']" hint="Total akun pelanggan" />
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total pesanan" :value="$stat['total_pesanan']" :hint="$labelPeriode" />
        <x-stat-card label="Menunggu konfirmasi" :value="$stat['menunggu']" :hint="$labelPeriode" />
        <x-stat-card label="Sedang diproses" :value="$stat['diproses']" :hint="$labelPeriode" />
        <x-stat-card label="Acara hari ini" :value="$stat['acara_hari_ini']" :hint="$stat['siap_dikirim'] . ' pesanan siap dikirim'" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">Pesanan per status</h3>
                <span class="text-xs text-gray-400">{{ $labelPeriode }}</span>
            </div>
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
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">Menu terlaris</h3>
                <span class="text-xs text-gray-400">{{ $labelPeriode }}</span>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($terlaris as $t)
                    <div>
                        <div class="flex justify-between text-sm"><span class="text-gray-600">{{ $t->nama_menu }}</span><span class="font-medium">{{ $t->total_qty }} porsi</span></div>
                        <div class="mt-1 h-2 rounded bg-gray-100"><div class="h-2 rounded bg-emerald-500" style="width: {{ round($t->total_qty / $maxTerlaris * 100) }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada data penjualan pada periode ini.</p>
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
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pesanan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $pesananTerbaru->links() }}
        </div>
    </div>
</x-page>
