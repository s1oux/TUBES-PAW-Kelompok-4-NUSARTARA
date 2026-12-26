<x-page title="Detail Pesanan" width="max-w-4xl">
    <x-slot name="actions"><x-btn-link :href="route('pesanan.index')" variant="secondary">Kembali</x-btn-link></x-slot>

    @include('partials.pesanan-detail')

    @php
        $dpPersen = (int) config('catering.dp_persen', 50);
        $infoBayar = config('catering.pembayaran');
        $bisaUpload = $pesanan->status !== 'dibatalkan' && (! $pesanan->bukti_bayar || $pesanan->status_verifikasi === 'ditolak');
    @endphp

    @if ($bisaUpload)
        <div class="cbs-card rounded-lg bg-white p-6"
             x-data="{
                 total: {{ (float) $pesanan->total }},
                 dpPersen: {{ $dpPersen }},
                 jenisBayar: @js(old('jenis_bayar', $pesanan->jenis_bayar ?: 'dp')),
                 metodeBayar: @js(old('metode_bayar', $pesanan->metode_bayar ?: 'transfer_bank')),
                 get nominal() { return this.jenisBayar === 'dp' ? Math.round(this.total * this.dpPersen / 100) : this.total; },
                 rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); }
             }">
            <h3 class="font-semibold text-gray-800">{{ $pesanan->bukti_bayar ? 'Upload Ulang Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}</h3>
            @if ($pesanan->status_verifikasi === 'ditolak' && $pesanan->catatan_verifikasi)
                <div class="mt-2 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <strong>Catatan pemilik:</strong> {{ $pesanan->catatan_verifikasi }}
                </div>
            @endif

            <form method="POST" action="{{ route('pesanan.bukti', $pesanan) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilihan pembayaran</label>
                        <select name="jenis_bayar" x-model="jenisBayar" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                            @foreach (\App\Models\Pesanan::JENIS_BAYAR as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('jenis_bayar')" class="mt-1" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Metode pembayaran</label>
                        <select name="metode_bayar" x-model="metodeBayar" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                            @foreach (\App\Models\Pesanan::METODE_BAYAR as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('metode_bayar')" class="mt-1" />
                    </div>
                </div>

                <div class="rounded-xl border border-[#E9D8C4] bg-[#FBF8F2] p-3 text-sm">
                    <div>
                        Nominal: <strong class="text-[#A64B2A]" x-text="rupiah(nominal)"></strong>
                        <span x-show="metodeBayar === 'transfer_bank'" class="ml-2 text-gray-600">· {{ $infoBayar['bank_nama'] }} {{ $infoBayar['bank_rekening'] }} a.n. {{ $infoBayar['bank_atas_nama'] }}</span>
                        <span x-show="metodeBayar === 'qris'" x-cloak class="ml-2 text-gray-600">· QRIS {{ $infoBayar['qris_nama'] }}</span>
                    </div>
                    <div x-show="metodeBayar === 'qris'" x-cloak class="mt-3 flex flex-col items-start gap-3 sm:flex-row sm:items-center">
                        <a href="{{ asset('images/qris.png') }}" target="_blank" rel="noopener" class="shrink-0">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS {{ $infoBayar['qris_nama'] }}" class="h-40 w-40 rounded-lg border border-[#E9E2D8] bg-white object-contain p-1">
                        </a>
                        <p class="text-xs text-gray-600">Scan QRIS di samping sesuai nominal pembayaran, lalu unggah bukti pembayaran di bawah. Klik gambar untuk memperbesar.</p>
                    </div>
                </div>

                <div>
                    <label for="bukti_bayar" class="block text-sm font-medium text-gray-700">File bukti pembayaran</label>
                    <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg,image/png,image/webp" required
                           class="mt-1 block w-full rounded-lg border border-[#DDD4C8] bg-[#FFFEFC] p-2 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-[#F1E5D8] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#A64B2A]">
                    <x-input-error :messages="$errors->get('bukti_bayar')" class="mt-1" />
                </div>

                <x-primary-button>Kirim Bukti Pembayaran</x-primary-button>
            </form>
        </div>
    @endif

    @if ($pesanan->status === 'menunggu_konfirmasi')
        <form method="POST" action="{{ route('pesanan.batal', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf @method('PATCH')
            <button class="rounded-md border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Batalkan Pesanan</button>
        </form>
    @endif
</x-page>

@if (session('success'))
    <script>try { localStorage.removeItem('cbs.cart.v1'); } catch (e) {}</script>
@endif
