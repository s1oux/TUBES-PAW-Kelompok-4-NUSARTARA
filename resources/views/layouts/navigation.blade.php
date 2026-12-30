@php
    $user = auth()->user();
    $isBackoffice = $user && ($user->isPemilik() || $user->isTimCatering());

    $iconSvg = function (string $name): string {
        return match ($name) {
            'dashboard' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>',
            'orders' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path stroke-linecap="round" d="M9 12h6M9 16h4"/></svg>',
            'reports' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20h16M7 16v-5M12 16V7M17 16v-8"/></svg>',
            'users' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1"/><circle cx="9" cy="7" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 19v-1a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74"/></svg>',
            'menu' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16M5 11a7 7 0 0 1 14 0M3 15h18M6 19h12"/></svg>',
            'category' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 0 1 2-2h5l9 9a2 2 0 0 1 0 2.83l-3.17 3.17a2 2 0 0 1-2.83 0l-9-9V7Z"/><circle cx="8.5" cy="9.5" r="1"/></svg>',
            'inventory' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
            'customers' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 20a8 8 0 0 1 16 0"/></svg>',
            'profile' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0 1 14 0"/></svg>',
            'logout' => '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>',
            'catalog' => '<svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16M5 11a7 7 0 0 1 14 0M3 15h18M6 19h12"/></svg>',
            default => '',
        };
    };

    $links = [];
    $master = [];

    if ($isBackoffice) {
        $links = [
            ['Dashboard', 'dashboard', route('dashboard'), request()->routeIs('dashboard')],
            ['Pesanan Masuk', 'orders', route('admin.pesanan.index'), request()->routeIs('admin.pesanan.*')],
        ];
        $master = [
            ['Menu Catering', 'menu', route('admin.menu.index'), request()->routeIs('admin.menu.*')],
            ['Kategori Menu', 'category', route('admin.kategori.index'), request()->routeIs('admin.kategori.*')],
            ['Bahan Baku', 'inventory', route('admin.bahan-baku.index'), request()->routeIs('admin.bahan-baku.*')],
        ];
        if ($user->isPemilik()) {
            $links[] = ['Laporan', 'reports', route('admin.laporan.index'), request()->routeIs('admin.laporan.*')];
            $links[] = ['Data Pelanggan', 'customers', route('admin.pelanggan.index'), request()->routeIs('admin.pelanggan.*')];
            $links[] = ['Pengguna', 'users', route('admin.users.index'), request()->routeIs('admin.users.*')];
        }
    } else {
        $links[] = ['Katalog Menu', 'catalog', route('home'), request()->routeIs('home', 'pesanan.create')];
        if ($user) {
            $links[] = ['Riwayat Pesanan', 'orders', route('pesanan.index'), request()->routeIs('pesanan.index', 'pesanan.show')];
        }
    }
@endphp

@if ($isBackoffice)
<aside class="cbs-sidebar">
    <a href="{{ route('dashboard') }}" class="mb-8 flex items-center gap-3 px-2">
        <img src="{{ asset('images/logo-nusartara.png') }}" alt="Logo NUSARTARA" class="h-11 w-11 rounded-2xl object-cover">
        <span>
            <strong class="block text-base text-white">NUSARTARA</strong>
            <small class="text-[11px] tracking-wide text-stone-400">MANAGEMENT SYSTEM</small>
        </span>
    </a>

    <div class="cbs-sidebar-menu space-y-1">
        <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-[.18em] text-stone-500">Menu utama</p>
        @foreach ($links as [$label, $icon, $url, $active])
            <a href="{{ $url }}" class="cbs-sidebar-link {{ $active ? 'active' : '' }}">
                {!! $iconSvg($icon) !!}
                <span>{{ $label }}</span>
            </a>
        @endforeach

        <p class="px-3 pb-2 pt-6 text-[10px] font-bold uppercase tracking-[.18em] text-stone-500">Data operasional</p>
        @foreach ($master as [$label, $icon, $url, $active])
            <a href="{{ $url }}" class="cbs-sidebar-link {{ $active ? 'active' : '' }}">
                {!! $iconSvg($icon) !!}
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-auto border-t border-white/10 pt-4">
        <div class="px-3 pb-3">
            <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
            <p class="text-xs text-stone-400">{{ $user->role_label }}</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="cbs-sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            {!! $iconSvg('profile') !!}
            <span>Profil Akun</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="cbs-sidebar-link w-full text-left">
                {!! $iconSvg('logout') !!}
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
@else
<nav class="cbs-topbar sticky top-0 z-30" x-data="{open:false}">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo-nusartara.png') }}" alt="Logo NUSARTARA" class="h-10 w-10 rounded-xl object-cover">
            <span>
                <strong class="block text-sm">NUSARTARA</strong>
                <small class="block text-[10px] tracking-wider text-gray-500">HIDANGAN UNTUK SETIAP MOMEN</small>
            </span>
        </a>

        <button class="rounded-lg border border-gray-200 p-2 text-gray-700 md:hidden" @click="open=!open" aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="hidden items-center gap-2 md:flex">
            @foreach ($links as [$label, $icon, $url, $active])
                <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-[#F1E5D8] text-[#A64B2A]' : 'text-gray-600 hover:bg-[#F4EFE7]' }}">{{ $label }}</a>
            @endforeach

            @auth
                <div class="ml-2 flex items-center gap-3 border-l border-gray-200 pl-4">
                    <div class="text-right">
                        <p class="text-xs font-semibold">{{ $user->name }}</p>
                        <p class="text-[11px] text-gray-500">{{ $user->role_label }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="text-sm text-[#A64B2A]">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-[#292B27] px-3 py-2 text-xs font-semibold text-white">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-[#A64B2A] px-4 py-2 text-sm font-semibold text-white">Daftar</a>
            @endauth
        </div>
    </div>

    <div x-cloak x-show="open" class="border-t border-gray-200 bg-white px-4 py-3 md:hidden">
        @foreach ($links as [$label, $icon, $url, $active])
            <a href="{{ $url }}" class="block rounded-lg px-3 py-2 text-sm {{ $active ? 'bg-[#F1E5D8] text-[#A64B2A]' : 'text-gray-700' }}">{{ $label }}</a>
        @endforeach
        @auth
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm">Profil Akun</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-2 text-sm">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 text-sm">Masuk</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 text-sm">Daftar</a>
        @endauth
    </div>
</nav>
@endif
