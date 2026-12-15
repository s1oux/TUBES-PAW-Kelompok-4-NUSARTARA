<x-page :title="$pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan'" width="max-w-2xl">
    <form method="POST" action="{{ $pelanggan->exists ? route('admin.pelanggan.update', $pelanggan) : route('admin.pelanggan.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @if ($pelanggan->exists) @method('PUT') @endif

        <x-field name="nama" label="Nama" :value="$pelanggan->nama" autofocus />
        <x-field name="no_hp" label="Nomor HP" type="tel" :value="$pelanggan->no_hp" />
        <x-textarea-field name="alamat" label="Alamat" :value="$pelanggan->alamat" />

        <div class="flex gap-2">
            <x-primary-button>Simpan</x-primary-button>
            <x-btn-link :href="route('admin.pelanggan.index')" variant="secondary">Batal</x-btn-link>
        </div>
    </form>
</x-page>
