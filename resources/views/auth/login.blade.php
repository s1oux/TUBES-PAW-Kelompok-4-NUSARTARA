<x-guest-layout>
    <h1 class="mb-4 text-lg font-semibold text-gray-800">Masuk</h1>

    <x-alert />

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <x-field name="email" label="Email" type="email" autofocus autocomplete="username" required />
        <x-field name="password" label="Kata Sandi" type="password" autocomplete="current-password" required />

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
            <a class="text-sm text-[#A64B2A] hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('register') }}">Belum punya akun? Daftar</a>
            <x-primary-button>Masuk</x-primary-button>
        </div>
    </form>
</x-guest-layout>
