<x-app-layout>
    @php
        $canOrder = ! auth()->check() || auth()->user()->isPelanggan();
        $minPorsi = (int) config('catering.min_porsi');
        $minHari = (int) config('catering.min_hari_kirim');
    @endphp

    {{-- Gaya khusus katalog (di-scope ke .cbs-katalog). Token desain dimuat global di layouts/head.blade.php --}}
    <link rel="stylesheet" href="{{ asset('css/cbs/katalog.css') }}">

    <div class="cbs-katalog" id="cbsKatalog"
         data-api="{{ route('api.menu') }}"
         data-checkout-url="{{ route('pesanan.create') }}"
         data-can-order="{{ $canOrder ? '1' : '0' }}">

        {{-- ===== Hero: storytelling ===== --}}
        <section class="hero" aria-labelledby="heroTitle">
            <div class="cbs-wrap hero__inner">
                <div class="hero__text reveal">
                    <p class="eyebrow">Masakan rumahan Nusantara</p>
                    <h1 id="heroTitle">Hidangan hangat untuk setiap momen berharga</h1>
                    <p class="hero__lead">Dari nasi box kantor sampai tumpeng syukuran: bumbu diracik sendiri, bahan dipilih setiap pagi, diantar tepat waktu.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:var(--space-3)">
                        <a class="btn btn--primary" href="#katalog">Pilih Paket</a>
                        @guest
                            <a class="btn btn--ghost" href="{{ route('register') }}">Daftar</a>
                            <a class="btn btn--ghost" href="{{ route('login') }}">Masuk</a>
                        @endguest
                    </div>
                </div>
                <ul class="hero__facts reveal" aria-label="Keunggulan layanan">
                    <li><strong>Bahan Segar</strong><span>Belanja pasar tiap pagi</span></li>
                    <li><strong>Min. {{ $minPorsi }} Porsi</strong><span>Cocok untuk acara kecil sampai besar</span></li>
                    <li><strong>Antar Terjadwal</strong><span>Pesan minimal H-{{ $minHari }}</span></li>
                </ul>
            </div>
        </section>

        {{-- ===== Katalog + Ringkasan (kalkulator pax) ===== --}}
        <div class="cbs-wrap layout" id="katalog">
            <section class="catalog" aria-labelledby="katalogTitle">
                <x-alert />

                <div class="catalog__head">
                    <h2 id="katalogTitle">Katalog Menu</h2>
                    <p class="muted" id="resultCount" aria-live="polite"></p>
                </div>

                @unless ($canOrder)
                    <p class="note">Anda masuk sebagai {{ auth()->user()->role_label }}. Pemesanan hanya tersedia untuk akun pelanggan; katalog ini hanya untuk dilihat.</p>
                @endunless

                <div class="toolbar">
                    <div class="chips" id="filterKategori" role="group" aria-label="Filter kategori"></div>
                    <label class="search">
                        <span class="visually-hidden">Cari menu</span>
                        <input type="search" id="searchInput" placeholder="Cari menu, mis. rendang..." autocomplete="off">
                    </label>
                </div>

                <div class="grid" id="menuGrid" aria-busy="true"></div>

                <div class="empty" id="emptyState" hidden>
                    <div class="empty__glyph" aria-hidden="true" style="display:flex;justify-content:center;color:var(--color-text-muted);margin-bottom:var(--space-2)">
                        <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </div>
                    <h3>Menu tidak ditemukan</h3>
                    <p class="muted">Coba kata kunci lain atau tampilkan semua kategori.</p>
                    <button class="btn btn--ghost" type="button" id="resetFilter">Reset filter</button>
                </div>

                <div class="empty" id="errorState" hidden>
                    <div class="empty__glyph" aria-hidden="true" style="display:flex;justify-content:center;color:var(--color-danger);margin-bottom:var(--space-2)">
                        <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                        </svg>
                    </div>
                    <h3>Menu gagal dimuat</h3>
                    <p class="muted">Periksa koneksi Anda, lalu coba lagi.</p>
                    <button class="btn btn--ghost" type="button" id="retryBtn">Coba lagi</button>
                </div>
            </section>

            {{-- Panel ringkasan: sidebar sticky di desktop, bottom-sheet di mobile --}}
            <aside class="summary" id="summary" aria-labelledby="summaryTitle">
                <div class="summary__head">
                    <h2 id="summaryTitle">Ringkasan Pesanan</h2>
                    <button class="icon-btn summary__close" type="button" id="summaryClose" aria-label="Tutup ringkasan">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true" style="margin:auto">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="progress" aria-live="polite">
                    <div class="progress__label">
                        <span id="paxText">0 / {{ $minPorsi }} porsi</span>
                        <span id="paxHint" class="muted">Minimal {{ $minPorsi }} porsi</span>
                    </div>
                    <div class="progress__track"><div class="progress__bar" id="paxBar"></div></div>
                </div>

                <ul class="summary__list" id="summaryList"></ul>
                <p class="muted summary__empty" id="summaryEmpty">Belum ada menu dipilih. Tambahkan paket dari katalog.</p>

                <dl class="totals">
                    <div><dt>Total porsi</dt><dd id="totalPorsi">0</dd></div>
                    <div class="totals__grand"><dt>Total</dt><dd id="totalHarga">Rp0</dd></div>
                </dl>

                <p class="form-error" id="orderError" role="alert" hidden></p>
                <button class="btn btn--primary btn--block" type="button" id="checkoutBtn" disabled>
                    {{ $canOrder ? 'Lanjut ke Pemesanan' : 'Hanya untuk akun pelanggan' }}
                </button>
                <button class="btn btn--text btn--block" type="button" id="clearBtn" hidden>Kosongkan pilihan</button>
            </aside>
        </div>

        {{-- ===== Kualitas & layanan ===== --}}
        <section class="story" aria-labelledby="storyTitle">
            <div class="cbs-wrap">
                <h2 id="storyTitle" class="reveal">Dimasak seperti untuk keluarga sendiri</h2>
                <div class="story__grid">
                    <article class="story__card reveal"><h3>Rempah Pilihan</h3><p>Bumbu dasar diulek dan ditumis setiap hari, bukan bumbu instan.</p></article>
                    <article class="story__card reveal"><h3>Kemasan Rapi</h3><p>Nasi box dan snack box dikemas higienis, tetap hangat sampai tujuan.</p></article>
                    <article class="story__card reveal"><h3>Tepat Waktu</h3><p>Pengiriman terjadwal sesuai jam acara yang Anda tentukan.</p></article>
                </div>
            </div>
        </section>

        {{-- Bar & lapisan mobile (position: fixed) --}}
        <button class="mobile-bar" type="button" id="mobileBar" aria-controls="summary" aria-expanded="false">
            <span><strong id="mobilePax">0</strong> porsi</span>
            <span id="mobileTotal">Rp0</span>
            <span class="mobile-bar__cta">Lihat ringkasan</span>
        </button>
        <div class="scrim" id="scrim" hidden></div>
        <div class="toast" id="toast" role="status" aria-live="polite"></div>
    </div>

    <script type="module" src="{{ asset('js/cbs/katalog.js') }}"></script>
</x-app-layout>
