<x-page :title="$user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna'" width="max-w-2xl">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <x-field name="name" label="Nama" :value="$user->name" autofocus />
        <x-field name="email" label="Email" type="email" :value="$user->email" />

        @if ($roleTerkunci)
            <div>
                <x-input-label value="Peran" />
                <p class="mt-1 text-sm text-gray-700">{{ $user->role_label }} <span class="text-xs text-gray-400">(tidak bisa diubah)</span></p>
            </div>
        @else
            <x-select-field name="role" label="Peran">
                @foreach ($roleOptions as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $label }}</option>
                @endforeach
            </x-select-field>
        @endif

        <x-field name="password" label="Kata Sandi" type="password" :hint="$user->exists ? 'Kosongkan jika tidak ingin mengubah.' : 'Minimal 8 karakter.'" autocomplete="new-password" />
        <x-field name="password_confirmation" label="Ulangi Kata Sandi" type="password" autocomplete="new-password" />

        <div class="flex gap-2">
            <x-primary-button>Simpan</x-primary-button>
            <x-btn-link :href="route('admin.users.index')" variant="secondary">Batal</x-btn-link>
        </div>
    </form>
</x-page>
