<x-guest-layout>
    <h1 class="mb-2 text-lg font-semibold text-gray-800">Atur Ulang Kata Sandi</h1>
    <p class="mb-4 text-sm text-gray-600">
        Silakan masukkan kata sandi baru untuk akun Anda.
    </p>

    <x-alert />

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <x-field name="email" label="Email" type="email" :value="old('email', $email)" autocomplete="username" required />
        <x-field name="password" label="Kata Sandi Baru" type="password" autocomplete="new-password" hint="Minimal 8 karakter, kombinasi huruf dan angka." required />
        <x-field name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password" autocomplete="new-password" required />

        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('login') }}">Kembali ke Masuk</a>
            <x-primary-button>Simpan Kata Sandi Baru</x-primary-button>
        </div>
    </form>
</x-guest-layout>
