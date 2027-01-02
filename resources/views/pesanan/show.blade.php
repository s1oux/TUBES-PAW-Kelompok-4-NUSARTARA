<x-page title="Detail Pesanan" width="max-w-4xl">
    <x-slot name="actions"><x-btn-link :href="route('pesanan.index')" variant="secondary">Kembali</x-btn-link></x-slot>

    @include('partials.pesanan-detail')

    @php
        $dpPersen = (int) config('catering.dp_persen', 50);
        $infoBayar = config('catering.pembayaran');
        $bisaBayar = $pesanan->status !== 'dibatalkan' && $pesanan->status_verifikasi !== 'terverifikasi';
    @endphp

    @if ($bisaBayar)
        <div class="cbs-card rounded-lg bg-white p-6"
             x-data="{
                 total: {{ (float) $pesanan->total }},
                 dpPersen: {{ $dpPersen }},
                 jenisBayar: @js(old('jenis_bayar', $pesanan->jenis_bayar ?: 'dp')),
                 metodeBayar: @js(old('metode_bayar', $pesanan->metode_bayar ?: 'transfer_bank')),
                 loadingMidtrans: false,
                 errorMidtrans: '',
                 successMidtrans: '',
                 get nominal() { return this.jenisBayar === 'dp' ? Math.round(this.total * this.dpPersen / 100) : this.total; },
                 rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); },
                 async bayarMidtrans() {
                     this.errorMidtrans = '';
                     this.successMidtrans = '';
                     this.loadingMidtrans = true;
                     try {
                         const res = await fetch(@js(route('pesanan.midtrans.snap', $pesanan)), {
                             method: 'POST',
                             headers: {
                                 'Content-Type': 'application/json',
                                 'Accept': 'application/json',
                                 'X-CSRF-TOKEN': @js(csrf_token()),
                             },
                             body: JSON.stringify({ jenis_bayar: this.jenisBayar }),
                         });
                         const data = await res.json();
                         if (!res.ok || !data.token) {
                             this.errorMidtrans = data.message || 'Gagal membuka Midtrans Snap.';
                             this.loadingMidtrans = false;
                             return;
                         }
                         const orderId = data.order_id;
                         window.snap.pay(data.token, {
                             onSuccess: async () => {
                                 const conf = await fetch(@js(route('pesanan.midtrans.confirm', $pesanan)), {
                                     method: 'POST',
                                     headers: {
                                         'Content-Type': 'application/json',
                                         'Accept': 'application/json',
                                         'X-CSRF-TOKEN': @js(csrf_token()),
                                     },
                                     body: JSON.stringify({ order_id: orderId }),
                                 });
                                 const confData = await conf.json();
                                 if (conf.ok) {
                                     this.successMidtrans = confData.message || 'Pembayaran berhasil!';
                                     setTimeout(() => window.location.reload(), 900);
                                 } else {
                                     this.errorMidtrans = confData.message || 'Gagal memverifikasi status pembayaran.';
                                 }
                                 this.loadingMidtrans = false;
                             },
                             onPending: () => {
                                 this.errorMidtrans = 'Pembayaran masih menunggu diselesaikan di Midtrans Sandbox.';
                                 this.loadingMidtrans = false;
                             },
                             onError: () => {
                                 this.errorMidtrans = 'Terjadi kesalahan saat memproses pembayaran di Midtrans.';
                                 this.loadingMidtrans = false;
                             },
                             onClose: () => {
                                 this.loadingMidtrans = false;
                             },
                         });
                     } catch (e) {
                         this.errorMidtrans = 'Koneksi ke server gagal. Silakan coba lagi.';
                         this.loadingMidtrans = false;
                     }
                 }
             }">
            <h3 class="font-semibold text-gray-800">{{ $pesanan->bukti_bayar ? 'Upload Ulang Bukti / Ubah Pembayaran' : 'Pembayaran Pesanan' }}</h3>
            @if ($pesanan->status_verifikasi === 'ditolak' && $pesanan->catatan_verifikasi)
                <div class="mt-2 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <strong>Catatan pemilik:</strong> {{ $pesanan->catatan_verifikasi }}
                </div>
            @endif

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilihan pembayaran</label>
                    <select x-model="jenisBayar" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        @foreach (\App\Models\Pesanan::JENIS_BAYAR as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Metode pembayaran</label>
                    <select x-model="metodeBayar" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="transfer_bank">Transfer Bank (Upload Bukti Manual)</option>
                        <option value="qris">QRIS (Midtrans Sandbox)</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-[#E9D8C4] bg-[#FBF8F2] p-4 text-sm">
                Nominal pembayaran: <strong class="text-lg text-[#A64B2A]" x-text="rupiah(nominal)"></strong>
                <span x-show="metodeBayar === 'transfer_bank'" class="ml-2 text-gray-600">· {{ $infoBayar['bank_nama'] }} {{ $infoBayar['bank_rekening'] }} a.n. {{ $infoBayar['bank_atas_nama'] }}</span>
                <span x-show="metodeBayar === 'qris'" x-cloak class="ml-2 text-gray-600">· Otomatis via Midtrans Sandbox</span>
            </div>

            {{-- Opsi QRIS: Midtrans Sandbox --}}
            <div x-show="metodeBayar === 'qris'" x-cloak class="mt-4 space-y-3">
                @if ($midtransConfigured)
                    <p class="text-xs text-gray-600">
                        Klik tombol di bawah untuk membuka popup <strong>Midtrans Snap Sandbox</strong> dan membayar dengan <strong>QRIS dinamis</strong> (tanpa perlu upload screenshot bukti manual).
                    </p>
                    <div x-show="errorMidtrans" class="rounded-md border border-red-200 bg-red-50 p-3 text-xs text-red-700" x-text="errorMidtrans"></div>
                    <div x-show="successMidtrans" class="rounded-md border border-green-200 bg-green-50 p-3 text-xs text-green-700" x-text="successMidtrans"></div>
                    <button type="button" @click="bayarMidtrans()" :disabled="loadingMidtrans"
                            class="inline-flex items-center rounded-lg bg-[#A64B2A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#873B21] disabled:opacity-60">
                        <span x-show="!loadingMidtrans">Bayar dengan QRIS (Midtrans Sandbox)</span>
                        <span x-show="loadingMidtrans" x-cloak>Membuka Midtrans...</span>
                    </button>
                @else
                    <div class="rounded-md border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                        <p class="font-semibold">Kunci Midtrans Sandbox belum diisi di <code>.env</code>.</p>
                        <p class="mt-1">Tambahkan <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> dari dashboard Midtrans Sandbox ke file <code>.env</code>, lalu jalankan <code>php artisan config:clear</code> untuk mengaktifkan popup QRIS dinamis.</p>
                    </div>
                @endif
            </div>

            {{-- Opsi Transfer Bank: Upload Bukti Manual --}}
            <form x-show="metodeBayar === 'transfer_bank'" method="POST" action="{{ route('pesanan.bukti', $pesanan) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="jenis_bayar" :value="jenisBayar">
                <input type="hidden" name="metode_bayar" value="transfer_bank">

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

@if ($midtransConfigured)
    <script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endif

@if (session('success'))
    <script>try { localStorage.removeItem('cbs.cart.v1'); } catch (e) {}</script>
@endif
