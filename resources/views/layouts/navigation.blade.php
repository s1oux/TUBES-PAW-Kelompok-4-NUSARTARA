@php
    $user = auth()->user();
    $links = [];
    $master = [];

    if ($user && ($user->isPemilik() || $user->isTimCatering())) {
        $links[] = ['Dashboard', route('dashboard'), request()->routeIs('dashboard')];
        $links[] = ['Pesanan', route('admin.pesanan.index'), request()->routeIs('admin.pesanan.*')];
        $master = [
            ['Menu', route('admin.menu.index')],
            ['Kategori Menu', route('admin.kategori.index')],
            ['Bahan Baku', route('admin.bahan-baku.index')],
        ];
        if ($user->isPemilik()) {
            $master[] = ['Pelanggan', route('admin.pelanggan.index')];
            $links[] = ['Laporan', route('admin.laporan.index'), request()->routeIs('admin.laporan.*')];
            $links[] = ['Pengguna', route('admin.users.index'), request()->routeIs('admin.users.*')];
        }
    } else {
        $links[] = ['Katalog Menu', route('home'), request()->routeIs('home')];
        if ($user) {
            $links[] = ['Dashboard', route('dashboard'), request()->routeIs('dashboard')];
            $links[] = ['Pesanan Saya', route('pesanan.index'), request()->routeIs('pesanan.*')];
        }
    }

    $masterAktif = request()->routeIs('admin.menu.*', 'admin.kategori.*', 'admin.bahan-baku.*', 'admin.pelanggan.*');
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ $user ? route('dashboard') : route('home') }}" class="font-bold text-lg text-gray-800">
                        {{ config('app.name') }}
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($links as [$label, $url, $aktif])
                        <x-nav-link :href="$url" :active="$aktif">{{ $label }}</x-nav-link>
                    @endforeach

                    @if ($master)
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center h-16 px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none {{ $masterAktif ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                    Data Master
                                    <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                @foreach ($master as [$label, $url])
                                    <x-dropdown-link :href="$url">{{ $label }}</x-dropdown-link>
                                @endforeach
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div class="text-left">
                                    <div>{{ $user->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $user->role_label }}</div>
                                </div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Masuk</a>
                    <a href="{{ route('register') }}" class="ms-4 inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Daftar</a>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($links as [$label, $url, $aktif])
                <x-responsive-nav-link :href="$url" :active="$aktif">{{ $label }}</x-responsive-nav-link>
            @endforeach
            @foreach ($master as [$label, $url])
                <x-responsive-nav-link :href="$url">{{ $label }}</x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ $user->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ $user->role_label }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profil Akun</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')">Masuk</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">Daftar</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>
