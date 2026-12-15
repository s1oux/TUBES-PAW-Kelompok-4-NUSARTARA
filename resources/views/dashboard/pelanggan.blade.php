<x-page title="Dashboard" width="max-w-5xl">
    <div class="rounded-lg bg-white p-6 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-800">Halo, {{ auth()->user()->name }}!</h3>
        <p class="mt-1 text-sm text-gray-500">Pesan catering untuk acara Anda. Minimal {{ config('catering.min_porsi') }} porsi.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <x-btn-link :href="route('pesanan.create')">Buat Pesanan</x-btn-link>
            <x-btn-link :href="route('home')" variant="secondary">Lihat Katalog Menu</x-btn-link>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total pesanan saya" :value="$total" />
        <x-stat-card label="Pesanan aktif" :value="$aktif" />
        <x-stat-card label="Pesanan selesai" :value="$selesai" />
    </div>

    <div class="rounded-lg bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Pesanan terbaru</h3>
            <a href="{{ route('pesanan.index') }}" class="text-xs text-indigo-600 hover:underline">Lihat semua</a>
        </div>
        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase text-gray-500">
                    <tr><th class="py-2 pr-4">Kode</th><th class="py-2 pr-4">Tgl Acara</th><th class="py-2 pr-4">Total</th><th class="py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($terbaru as $p)
                        <tr>
                            <td class="py-2 pr-4"><a href="{{ route('pesanan.show', $p) }}" class="text-indigo-600 hover:underline">{{ $p->kode_pesanan }}</a></td>
                            <td class="py-2 pr-4">{{ $p->tanggal_acara->format('d/m/Y') }}</td>
                            <td class="py-2 pr-4">@rupiah($p->total)</td>
                            <td class="py-2"><x-status-badge :status="$p->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-500">Anda belum punya pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-page>
