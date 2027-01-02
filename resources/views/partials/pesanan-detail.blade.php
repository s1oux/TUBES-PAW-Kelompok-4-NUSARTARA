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
    <div class="mt-3 overflow-x-auto rounded-lg border border-[#EFEAE2]">
        <table class="min-w-full text-sm">
            <thead class="text-left text-xs uppercase text-gray-500">
                <tr><th class="px-4 py-3">Menu</th><th class="px-4 py-3 text-right">Harga</th><th class="px-4 py-3 text-right">Qty</th><th class="px-4 py-3 text-right">Subtotal</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($pesanan->detail as $d)
                    <tr>
                        <td class="px-4 py-3">{{ $d->nama_menu }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">@rupiah($d->harga)</td>
                        <td class="px-4 py-3 text-right">{{ $d->qty }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">@rupiah($d->subtotal)</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2">
                    <td class="px-4 py-3 font-semibold" colspan="2">Total</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $pesanan->detail->sum('qty') }}</td>
                    <td class="px-4 py-3 text-right font-semibold whitespace-nowrap">@rupiah($pesanan->total)</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="cbs-card rounded-lg bg-white p-6">
    <h3 class="font-semibold text-gray-800">Informasi pembayaran</h3>
    <dl class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-gray-500">Jenis pembayaran</dt>
            <dd class="font-medium">{{ $pesanan->jenis_bayar_label }}</dd>
        </div>
        <div>
            <dt class="text-gray-500">Metode pembayaran</dt>
            <dd class="font-medium">{{ $pesanan->metode_bayar_label }}</dd>
        </div>
        <div>
            <dt class="text-gray-500">Nominal pembayaran</dt>
            <dd class="font-medium">
                @if ($pesanan->nominal_bayar)
                    @rupiah($pesanan->nominal_bayar)
                @else
                    -
                @endif
            </dd>
        </div>
        <div>
            <dt class="text-gray-500">Status verifikasi</dt>
            <dd class="font-medium">
                @php
                    if ($pesanan->status === 'dibatalkan') {
                        $verifClass = 'bg-red-100 text-red-800';
                        $verifLabel = 'Dibatalkan';
                    } else {
                        $verifClass = match ($pesanan->status_verifikasi) {
                            'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
                            'terverifikasi' => 'bg-green-100 text-green-800',
                            'ditolak' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-700',
                        };
                        $verifLabel = $pesanan->status_verifikasi_label;
                    }
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $verifClass }}">
                    {{ $verifLabel }}
                </span>
            </dd>
        </div>
        @if ($pesanan->catatan_verifikasi)
            <div class="sm:col-span-2">
                <dt class="text-gray-500">Catatan verifikasi</dt>
                <dd class="font-medium text-gray-700">{{ $pesanan->catatan_verifikasi }}</dd>
            </div>
        @endif
        @if ($pesanan->diverifikasi_pada)
            <div class="sm:col-span-2 text-xs text-gray-400">
                Diverifikasi {{ $pesanan->diverifikasi_pada->translatedFormat('d F Y, H:i') }}
                @if ($pesanan->verifikator) oleh {{ $pesanan->verifikator->name }} @endif
            </div>
        @endif
    </dl>

    @if ($pesanan->bukti_bayar_url)
        <div class="mt-4">
            <p class="mb-2 text-xs font-medium uppercase text-gray-500">Bukti pembayaran</p>
            <a href="{{ $pesanan->bukti_bayar_url }}" target="_blank" rel="noopener" class="inline-block overflow-hidden rounded-xl border border-[#E9E2D8]">
                <img src="{{ $pesanan->bukti_bayar_url }}" alt="Bukti pembayaran {{ $pesanan->kode_pesanan }}" class="max-h-64 w-auto object-contain bg-[#F8F5EF]">
            </a>
        </div>
    @endif
</div>

<div class="cbs-card rounded-lg bg-white p-6">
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
