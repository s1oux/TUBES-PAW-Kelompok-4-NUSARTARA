<x-page title="Profil Akun" width="max-w-2xl">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @method('PATCH')

        <h3 class="font-semibold text-gray-800">Data akun</h3>
        <x-field name="name" label="Nama" :value="$user->name" />
        <x-field name="email" label="Email" type="email" :value="$user->email" />

        @if ($user->isPelanggan())
            <x-field name="no_hp" label="Nomor HP" type="tel" :value="$pelanggan?->no_hp" />
            <x-textarea-field name="alamat" label="Alamat" :value="$pelanggan?->alamat" />
        @endif

        <hr class="my-2">

        <h3 class="font-semibold text-gray-800">Ubah kata sandi <span class="text-xs font-normal text-gray-400">(opsional)</span></h3>
        <x-field name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" />
        <x-field name="password" label="Kata sandi baru" type="password" hint="Minimal 8 karakter, kombinasi huruf dan angka." autocomplete="new-password" />
        <x-field name="password_confirmation" label="Ulangi kata sandi baru" type="password" autocomplete="new-password" />

        <x-primary-button>Simpan</x-primary-button>
    </form>
</x-page>
