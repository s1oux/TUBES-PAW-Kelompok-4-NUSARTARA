<x-app-layout>
    <div class="relative overflow-hidden bg-[#292B27] text-white">
        <div class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <p class="mb-3 text-xs font-bold uppercase tracking-[.22em] text-[#D99A55]">Rasa yang menyatukan</p>
            <h1 class="max-w-2xl text-4xl font-semibold leading-tight">Hidangan hangat untuk setiap momen.</h1>
            <p class="mt-4 max-w-xl leading-7 text-stone-300">Nasi box, prasmanan, snack box, dan tumpeng untuk acara Anda. Minimal pemesanan {{ config('catering.min_porsi') }} porsi.</p>
            @guest
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-[#A64B2A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#873B21]">Daftar untuk Memesan</a>
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg border border-white/30 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Masuk</a>
                </div>
            @endguest
        </div>
        <div class="absolute -bottom-24 -right-16 h-72 w-72 rounded-full border-[32px] border-[#66765B]/40"></div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-alert />

            <form method="GET" class="grid gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500">Cari menu</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama menu..." class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500">Kategori</label>
                    <select name="kategori" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500">Urutkan</label>
                    <select name="urut" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="nama" @selected($urut === 'nama')>Nama (A-Z)</option>
                        <option value="termurah" @selected($urut === 'termurah')>Harga termurah</option>
                        <option value="termahal" @selected($urut === 'termahal')>Harga termahal</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <x-primary-button>Terapkan</x-primary-button>
                    <x-btn-link :href="route('home')" variant="secondary">Reset</x-btn-link>
                </div>
            </form>

            @if ($menu->isEmpty())
                <div class="rounded-lg bg-white p-10 text-center text-gray-500 shadow-sm">Menu tidak ditemukan.</div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($menu as $m)
                        <div class="flex flex-col overflow-hidden rounded-lg bg-white shadow-sm">
                            @if ($m->foto_url)
                                <img src="{{ $m->foto_url }}" alt="{{ $m->nama }}" class="h-44 w-full object-cover">
                            @else
                                <div class="flex h-44 w-full items-center justify-center bg-gray-100 text-sm text-gray-400">Tidak ada foto</div>
                            @endif
                            <div class="flex flex-1 flex-col p-4">
                                <span class="text-xs font-medium text-indigo-600">{{ $m->kategori->nama }}</span>
                                <h3 class="mt-1 font-semibold text-gray-900">{{ $m->nama }}</h3>
                                <p class="mt-1 flex-1 text-sm text-gray-500">{{ $m->deskripsi }}</p>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="font-semibold text-gray-900">@rupiah($m->harga)</span>
                                    @if ($m->stok_porsi > 0)
                                        <span class="text-xs text-gray-400">Stok {{ $m->stok_porsi }}</span>
                                    @else
                                        <span class="text-xs font-medium text-red-600">Habis</span>
                                    @endif
                                </div>
                                @if ($m->stok_porsi > 0 && (! auth()->check() || auth()->user()->isPelanggan()))
                                    <x-btn-link :href="route('pesanan.create', ['menu' => $m->id])" class="mt-3 justify-center">Pesan</x-btn-link>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
