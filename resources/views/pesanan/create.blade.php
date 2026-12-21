<x-page title="Buat Pesanan" width="max-w-4xl">
    @php
        $qtyAwal = [];
        $harga = [];
        $stok = [];
        foreach ($menu as $m) {
            $default = $m->id === $pilihan ? min($minPorsi, $m->stok_porsi) : 0;
            $qtyAwal[$m->id] = (int) old('items.' . $m->id, $default);
            $harga[$m->id] = (int) $m->harga;
            $stok[$m->id] = (int) $m->stok_porsi;
        }
    @endphp

    <div class="rounded-md border border-[#E9D8C4] bg-[#F8F1E7] p-4 text-sm text-[#873B21]">
        Minimal pemesanan <strong>{{ $minPorsi }} porsi</strong> (total semua menu), dan pesanan dibuat paling lambat <strong>H-{{ config('catering.min_hari_kirim') }}</strong> sebelum acara.
    </div>

    @if ($menu->isEmpty())
        <div class="rounded-lg bg-white p-8 text-center text-gray-500 shadow-sm">Saat ini belum ada menu yang bisa dipesan.</div>
    @else
        <form method="POST" action="{{ route('pesanan.store') }}"
              x-data="{
                  qty: @js($qtyAwal),
                  harga: @js($harga),
                  min: {{ $minPorsi }},
                  stok: @js($stok),
                  init() {
                      // Isi dari keranjang yang dipilih di halaman katalog (localStorage), hanya jika form masih kosong
                      if (this.porsi > 0) return;
                      try {
                          const cart = JSON.parse(localStorage.getItem('cbs.cart.v1') || '{}');
                          for (const id in cart) {
                              if (id in this.qty) this.qty[id] = Math.min(parseInt(cart[id]) || 0, this.stok[id]);
                          }
                      } catch (e) { /* abaikan data rusak */ }
                  },
                  get porsi() { return Object.values(this.qty).reduce((a, b) => a + (parseInt(b) || 0), 0); },
                  get total() { return Object.keys(this.qty).reduce((a, id) => a + (parseInt(this.qty[id]) || 0) * this.harga[id], 0); },
                  rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); }
              }"
              class="space-y-6">
            @csrf

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">1. Pilih menu</h3>
                <x-input-error :messages="$errors->get('items')" class="mt-2" />

                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-500">
                            <tr><th class="py-2 pr-4">Menu</th><th class="py-2 pr-4">Harga</th><th class="py-2 pr-4">Stok</th><th class="py-2 text-right">Jumlah porsi</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($menu as $m)
                                <tr>
                                    <td class="py-2 pr-4">
                                        <div class="font-medium">{{ $m->nama }}</div>
                                        <div class="text-xs text-gray-400">{{ $m->kategori->nama }}</div>
                                    </td>
                                    <td class="py-2 pr-4 whitespace-nowrap">@rupiah($m->harga)</td>
                                    <td class="py-2 pr-4">{{ $m->stok_porsi }}</td>
                                    <td class="py-2 text-right">
                                        <input type="number" min="0" max="{{ $m->stok_porsi }}" name="items[{{ $m->id }}]"
                                               x-model.number="qty[{{ $m->id }}]"
                                               class="w-24 rounded-md border-gray-300 text-right text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-md bg-gray-50 p-4 text-sm">
                    <div>
                        Total porsi: <strong x-text="porsi"></strong>
                        <span x-show="porsi < min" class="ms-2 text-red-600">(kurang <span x-text="min - porsi"></span> porsi dari minimum)</span>
                    </div>
                    <div>Total harga: <strong x-text="rupiah(total)"></strong></div>
                </div>
            </div>

            <div class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">2. Detail acara &amp; pengantaran</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="tanggal_acara" label="Tanggal acara" type="date" :min="$tanggalMin->toDateString()" />
                    <x-field name="jam_acara" label="Jam acara / pengantaran" type="time" />
                </div>
                <x-textarea-field name="alamat_antar" label="Alamat pengantaran" :value="$pelanggan->alamat !== '-' ? $pelanggan->alamat : ''" />
                <x-textarea-field name="catatan" label="Catatan (opsional)" rows="2" />
                <p class="text-xs text-gray-500">Tidak ada ongkos kirim. Pembayaran diurus bersama tim catering setelah pesanan dikonfirmasi.</p>
            </div>

            <div class="flex gap-2">
                <x-primary-button>Kirim Pesanan</x-primary-button>
                <x-btn-link :href="route('home')" variant="secondary">Batal</x-btn-link>
            </div>
        </form>
    @endif
</x-page>
