<x-guest-layout>
    <h1 class="mb-4 text-lg font-semibold text-gray-800">Daftar Akun Pelanggan</h1>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <x-field name="name" label="Nama Lengkap" autofocus autocomplete="name" required />
        <x-field name="email" label="Email" type="email" placeholder="nama@gmail.com" hint="Gunakan email dengan domain valid (contoh: @gmail.com, @yahoo.com, atau email kantor)." autocomplete="username" required />
        <x-field name="no_hp" label="Nomor HP / WhatsApp" type="tel" placeholder="08xxxxxxxxxx" hint="Diawali 08, 62, atau +62 (10–15 digit angka)." required />
        <x-textarea-field name="alamat" label="Alamat" rows="2" required />
        <x-field name="password" label="Kata Sandi" type="password" hint="Minimal 8 karakter, kombinasi huruf dan angka." autocomplete="new-password" required />
        <x-field name="password_confirmation" label="Ulangi Kata Sandi" type="password" autocomplete="new-password" required />

        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('login') }}">Sudah punya akun?</a>
            <x-primary-button>Daftar</x-primary-button>
        </div>
    </form>
</x-guest-layout>
