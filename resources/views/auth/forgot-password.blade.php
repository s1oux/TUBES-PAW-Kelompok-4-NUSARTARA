<x-guest-layout>
    <h1 class="mb-2 text-lg font-semibold text-gray-800">Lupa Kata Sandi</h1>
    <p class="mb-4 text-sm text-gray-600">
        Masukkan alamat email akun Anda. Kami akan menyiapkan tautan untuk membuat kata sandi baru.
    </p>

    <x-alert />

    @if (session('reset_link_demo'))
        <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
            <p class="font-medium">Tautan Reset (Mode Lokal):</p>
            <a href="{{ session('reset_link_demo') }}" class="mt-1 inline-block break-all font-semibold text-[#A64B2A] underline">
                Klik di sini untuk atur ulang kata sandi
            </a>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <x-field name="email" label="Email" type="email" :value="old('email')" autofocus autocomplete="username" required />

        <div class="flex items-center justify-between pt-2">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('login') }}">Kembali ke halaman Masuk</a>
            <x-primary-button>Kirim Tautan Reset</x-primary-button>
        </div>
    </form>
</x-guest-layout>
