<x-page title="Buat Pesanan" width="max-w-4xl">
    @php
        $menuList = [];
        $qtyAwal = [];
        $harga = [];
        $stok = [];
        foreach ($menu as $m) {
            $slug = \Illuminate\Support\Str::slug($m->kategori->nama);
            $minKat = (int) ($minPerKategori[$slug] ?? $minPorsi);
            $default = $m->id === $pilihan ? min($minKat, $m->stok_porsi) : 0;
            $qtyVal = (int) old('items.' . $m->id, $default);
            $qtyAwal[$m->id] = $qtyVal;
            $harga[$m->id] = (int) $m->harga;
            $stok[$m->id] = (int) $m->stok_porsi;
            $menuList[$m->id] = [
                'id' => $m->id,
                'nama' => $m->nama,
                'kategori' => $m->kategori->nama,
                'slug' => $slug,
                'satuan' => $slug === 'tumpeng' ? 'paket' : 'porsi',
                'harga' => (int) $m->harga,
                'stok' => (int) $m->stok_porsi,
            ];
        }
        $selectedAwal = array_values(array_keys(array_filter($qtyAwal, fn ($q) => $q > 0)));
        $dpPersen = (int) config('catering.dp_persen', 50);
        $infoBayar = config('catering.pembayaran');
    @endphp

    <div class="rounded-md border border-[#E9D8C4] bg-[#F8F1E7] p-4 text-sm text-[#873B21]">
        Minimal pesanan: <strong>Nasi Box &amp; Snack Box 20 porsi</strong>, <strong>Prasmanan 50 porsi</strong>, <strong>Tumpeng 1 paket</strong>. Pesanan dibuat paling lambat <strong>H-{{ config('catering.min_hari_kirim') }}</strong> sebelum acara.
    </div>

    @if ($menu->isEmpty())
        <div class="cbs-card rounded-lg bg-white p-8 text-center text-gray-500">Saat ini belum ada menu yang bisa dipesan.</div>
    @else
        <form method="POST" action="{{ route('pesanan.store') }}" enctype="multipart/form-data"
              x-data="{
                  menus: @js($menuList),
                  qty: @js($qtyAwal),
                  harga: @js($harga),
                  stok: @js($stok),
                  selectedIds: @js($selectedAwal),
                  minDefault: {{ $minPorsi }},
                  minPerKategori: @js($minPerKategori),
                  dpPersen: {{ $dpPersen }},
                  jenisBayar: @js(old('jenis_bayar', 'dp')),
                  metodeBayar: @js(old('metode_bayar', 'transfer_bank')),
                  init() {
                      if (this.selectedIds.length > 0) return;
                      try {
                          const cart = JSON.parse(localStorage.getItem('cbs.cart.v1') || '{}');
                          const ids = [];
                          for (const id in cart) {
                              const numericId = parseInt(id);
                              const q = parseInt(cart[id]) || 0;
                              if (numericId in this.qty && q > 0) {
                                  this.qty[numericId] = Math.min(q, this.stok[numericId]);
                                  ids.push(numericId);
                              }
                          }
                          this.selectedIds = ids;
                      } catch (e) {}
                  },
                  get porsi() {
                      return this.selectedIds.reduce((sum, id) => sum + (parseInt(this.qty[id]) || 0), 0);
                  },
                  get kurangKategori() {
                      const grup = {};
                      for (const id of this.selectedIds) {
                          const q = parseInt(this.qty[id]) || 0;
                          if (q <= 0) continue;
                          const m = this.menus[id];
                          if (!grup[m.slug]) grup[m.slug] = { nama: m.kategori, satuan: m.satuan, qty: 0, min: this.minPerKategori[m.slug] ?? this.minDefault };
                          grup[m.slug].qty += q;
                      }
                      return Object.values(grup).filter(g => g.qty < g.min).map(g => `${g.nama} kurang ${g.min - g.qty} ${g.satuan} (min. ${g.min})`);
                  },
                  get total() {
                      return this.selectedIds.reduce((sum, id) => sum + (parseInt(this.qty[id]) || 0) * this.harga[id], 0);
                  },
                  get nominalBayar() { return this.jenisBayar === 'dp' ? Math.round(this.total * this.dpPersen / 100) : this.total; },
                  rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); }
              }"
              class="space-y-6">
            @csrf

            <div class="cbs-card rounded-lg bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="font-semibold text-gray-800">1. Detail pesanan</h3>
                        <p class="mt-0.5 text-xs text-gray-500">Hanya menampilkan menu yang dipilih dari katalog. Anda dapat menyesuaikan jumlah porsi di bawah ini.</p>
                    </div>
                    <a href="{{ route('home') }}" class="text-xs font-semibold text-[#A64B2A] hover:underline">Ubah menu di katalog</a>
                </div>
                <x-input-error :messages="$errors->get('items')" class="mt-2" />

                <template x-if="selectedIds.length === 0">
                    <div class="mt-4 rounded-xl border border-dashed border-[#D9CBB8] bg-[#FBF8F2] p-6 text-center">
                        <p class="text-sm font-medium text-gray-700">Belum ada menu yang dipilih.</p>
                        <p class="mt-1 text-xs text-gray-500">Silakan pilih menu terlebih dahulu melalui halaman Katalog Menu.</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-flex items-center rounded-lg bg-[#A64B2A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#873B21]">
                            Ke Katalog Menu
                        </a>
                    </div>
                </template>

                <template x-if="selectedIds.length > 0">
                    <div>
                        <div class="mt-4 overflow-x-auto rounded-lg border border-[#EFEAE2]">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-xs uppercase text-gray-500">
                                    <tr>
                                        <th class="px-4 py-3">Menu</th>
                                        <th class="px-4 py-3 text-right">Harga</th>
                                        <th class="px-4 py-3 text-center">Stok</th>
                                        <th class="px-4 py-3 text-right">Jumlah Porsi</th>
                                        <th class="px-4 py-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    <template x-for="id in selectedIds" :key="id">
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-900" x-text="menus[id].nama"></div>
                                                <div class="text-xs text-gray-400" x-text="menus[id].kategori"></div>
                                            </td>
                                            <td class="px-4 py-3 text-right whitespace-nowrap text-gray-700" x-text="rupiah(menus[id].harga)"></td>
                                            <td class="px-4 py-3 text-center text-gray-500" x-text="menus[id].stok"></td>
                                            <td class="px-4 py-3 text-right">
                                                <input type="number" min="0" :max="menus[id].stok" :name="`items[${id}]`"
                                                       x-model.number="qty[id]"
                                                       class="w-24 rounded-md border-gray-300 text-right text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </td>
                                            <td class="px-4 py-3 text-right font-semibold whitespace-nowrap text-gray-900" x-text="rupiah((parseInt(qty[id]) || 0) * menus[id].harga)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-lg bg-[#F8F3EA] p-4 text-sm">
                            <div>
                                Total item: <strong x-text="porsi"></strong>
                                <span x-show="kurangKategori.length > 0" class="ms-2 text-red-600" x-text="'(' + kurangKategori.join(', ') + ')'"></span>
                            </div>
                            <div>Total harga: <strong class="text-base text-[#A64B2A]" x-text="rupiah(total)"></strong></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="cbs-card space-y-4 rounded-lg bg-white p-6">
                <h3 class="font-semibold text-gray-800">2. Detail acara &amp; pengantaran</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="tanggal_acara" label="Tanggal acara" type="date" :min="$tanggalMin->toDateString()" />
                    <x-field name="jam_acara" label="Jam acara / pengantaran" type="time" />
                </div>
                <x-textarea-field name="alamat_antar" label="Alamat pengantaran" :value="$pelanggan->alamat !== '-' ? $pelanggan->alamat : ''" />
                <x-textarea-field name="catatan" label="Catatan (opsional)" rows="2" />
                <p class="text-xs text-gray-500">Tidak ada ongkos kirim.</p>
            </div>

            <div class="cbs-card space-y-5 rounded-lg bg-white p-6">
                <div>
                    <h3 class="font-semibold text-gray-800">3. Pembayaran &amp; Upload Bukti</h3>
                    <p class="mt-1 text-xs text-gray-500">Pilih skema dan metode pembayaran, lalu upload bukti pembayaran untuk diverifikasi oleh pemilik.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilihan pembayaran</label>
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                               :class="jenisBayar === 'dp' ? 'border-[#A64B2A] bg-[#F8F1E7]' : 'border-[#E9E2D8] bg-white hover:bg-[#FBF8F2]'">
                            <input type="radio" name="jenis_bayar" value="dp" x-model="jenisBayar" class="mt-0.5 text-[#A64B2A] focus:ring-[#A64B2A]">
                            <span>
                                <strong class="block text-sm text-gray-900">DP ({{ $dpPersen }}%)</strong>
                                <span class="text-xs text-gray-500">Bayar uang muka sebesar <span x-text="rupiah(Math.round(total * dpPersen / 100))"></span></span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                               :class="jenisBayar === 'lunas' ? 'border-[#A64B2A] bg-[#F8F1E7]' : 'border-[#E9E2D8] bg-white hover:bg-[#FBF8F2]'">
                            <input type="radio" name="jenis_bayar" value="lunas" x-model="jenisBayar" class="mt-0.5 text-[#A64B2A] focus:ring-[#A64B2A]">
                            <span>
                                <strong class="block text-sm text-gray-900">Lunas (100%)</strong>
                                <span class="text-xs text-gray-500">Bayar penuh sebesar <span x-text="rupiah(total)"></span></span>
                            </span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('jenis_bayar')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Metode pembayaran</label>
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                               :class="metodeBayar === 'transfer_bank' ? 'border-[#A64B2A] bg-[#F8F1E7]' : 'border-[#E9E2D8] bg-white hover:bg-[#FBF8F2]'">
                            <input type="radio" name="metode_bayar" value="transfer_bank" x-model="metodeBayar" class="mt-0.5 text-[#A64B2A] focus:ring-[#A64B2A]">
                            <span>
                                <strong class="block text-sm text-gray-900">Transfer Bank</strong>
                                <span class="text-xs text-gray-500">Transfer ke rekening {{ $infoBayar['bank_nama'] }}</span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                               :class="metodeBayar === 'qris' ? 'border-[#A64B2A] bg-[#F8F1E7]' : 'border-[#E9E2D8] bg-white hover:bg-[#FBF8F2]'">
                            <input type="radio" name="metode_bayar" value="qris" x-model="metodeBayar" class="mt-0.5 text-[#A64B2A] focus:ring-[#A64B2A]">
                            <span>
                                <strong class="block text-sm text-gray-900">QRIS</strong>
                                <span class="text-xs text-gray-500">Scan QRIS {{ $infoBayar['qris_nama'] }}</span>
                            </span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('metode_bayar')" class="mt-1" />
                </div>

                <div class="rounded-xl border border-[#E9D8C4] bg-[#FBF8F2] p-4 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E9E2D8] pb-3">
                        <span class="text-gray-600">Nominal yang harus dibayar</span>
                        <strong class="text-lg text-[#A64B2A]" x-text="rupiah(nominalBayar)"></strong>
                    </div>
                    <div x-show="metodeBayar === 'transfer_bank'" class="mt-3 space-y-1 text-gray-700">
                        <p><strong>{{ $infoBayar['bank_nama'] }}</strong></p>
                        <p>No. Rekening: <strong class="font-mono">{{ $infoBayar['bank_rekening'] }}</strong></p>
                        <p>Atas Nama: <strong>{{ $infoBayar['bank_atas_nama'] }}</strong></p>
                    </div>
                    <div x-show="metodeBayar === 'qris'" x-cloak class="mt-3 flex flex-col items-start gap-3 text-gray-700 sm:flex-row sm:items-center sm:gap-4">
                        <a href="{{ asset('images/qris.png') }}" target="_blank" rel="noopener" class="shrink-0">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS {{ $infoBayar['qris_nama'] }}" class="h-44 w-44 rounded-lg border border-[#E9E2D8] bg-white object-contain p-1">
                        </a>
                        <p class="text-xs leading-relaxed text-gray-600">Silakan lakukan scan QRIS melalui aplikasi e-wallet atau mobile banking Anda sesuai nominal yang tertera, kemudian unggah tangkapan layar bukti pembayaran di bawah ini. Klik gambar QRIS untuk memperbesar.</p>
                    </div>
                </div>

                <div>
                    <label for="bukti_bayar" class="block text-sm font-medium text-gray-700">Upload bukti pembayaran</label>
                    <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg,image/png,image/webp" required
                           class="mt-2 block w-full rounded-lg border border-[#DDD4C8] bg-[#FFFEFC] p-2 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-[#F1E5D8] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#A64B2A] hover:file:bg-[#E7D4BF]">
                    <p class="mt-1 text-xs text-gray-500">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    <x-input-error :messages="$errors->get('bukti_bayar')" class="mt-1" />
                </div>
            </div>

            <div class="flex gap-2">
                <x-primary-button>Kirim Pesanan</x-primary-button>
                <x-btn-link :href="route('home')" variant="secondary">Batal</x-btn-link>
            </div>
        </form>
    @endif
</x-page>
