{{-- Dipakai di halaman detail pesanan (admin dan pelanggan). Butuh variabel $pesanan --}}
<div class="rounded-lg bg-white p-6 shadow-sm">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs uppercase text-gray-500">Kode pesanan</p>
            <p class="text-lg font-semibold text-gray-900">{{ $pesanan->kode_pesanan }}</p>
            <p class="text-xs text-gray-400">Dibuat {{ $pesanan->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <div class="flex gap-2">
            <x-status-badge :status="$pesanan->status" />
            <x-status-badge :status="$pesanan->status_bayar" />
        </div>
    </div>

    <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
        <div><dt class="text-gray-500">Pelanggan</dt><dd class="font-medium">{{ $pesanan->pelanggan?->nama }} ({{ $pesanan->pelanggan?->no_hp }})</dd></div>
        <div><dt class="text-gray-500">Tanggal &amp; jam acara</dt><dd class="font-medium">{{ $pesanan->tanggal_acara->translatedFormat('l, d F Y') }}, {{ $pesanan->jam_label }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-gray-500">Alamat antar</dt><dd class="font-medium">{{ $pesanan->alamat_antar }}</dd></div>
        @if ($pesanan->catatan)
            <div class="sm:col-span-2"><dt class="text-gray-500">Catatan</dt><dd class="font-medium">{{ $pesanan->catatan }}</dd></div>
        @endif
    </dl>
</div>

<div class="rounded-lg bg-white p-6 shadow-sm">
    <h3 class="font-semibold text-gray-800">Rincian pesanan</h3>
    <div class="mt-3 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="text-left text-xs uppercase text-gray-500">
                <tr><th class="py-2 pr-4">Menu</th><th class="py-2 pr-4 text-right">Harga</th><th class="py-2 pr-4 text-right">Qty</th><th class="py-2 text-right">Subtotal</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($pesanan->detail as $d)
                    <tr>
                        <td class="py-2 pr-4">{{ $d->nama_menu }}</td>
                        <td class="py-2 pr-4 text-right">@rupiah($d->harga)</td>
                        <td class="py-2 pr-4 text-right">{{ $d->qty }}</td>
                        <td class="py-2 text-right">@rupiah($d->subtotal)</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2">
                    <td class="py-3 font-semibold" colspan="2">Total</td>
                    <td class="py-3 pr-4 text-right font-semibold">{{ $pesanan->detail->sum('qty') }}</td>
                    <td class="py-3 text-right font-semibold">@rupiah($pesanan->total)</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="rounded-lg bg-white p-6 shadow-sm">
    <h3 class="font-semibold text-gray-800">Riwayat status</h3>
    <ol class="mt-3 space-y-2 text-sm">
        @foreach ($pesanan->riwayatStatus as $r)
            <li class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$r->status" />
                <span class="text-gray-500">{{ $r->created_at->translatedFormat('d F Y, H:i') }}</span>
                @if ($r->user)
                    <span class="text-gray-400">oleh {{ $r->user->name }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</div>
