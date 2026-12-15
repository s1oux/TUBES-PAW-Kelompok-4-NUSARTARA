<x-page :title="$kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori'" width="max-w-2xl">
    <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif

        <x-field name="nama" label="Nama Kategori" :value="$kategori->nama" autofocus />
        <x-textarea-field name="deskripsi" label="Deskripsi" :value="$kategori->deskripsi" />

        <div class="flex gap-2">
            <x-primary-button>Simpan</x-primary-button>
            <x-btn-link :href="route('admin.kategori.index')" variant="secondary">Batal</x-btn-link>
        </div>
    </form>
</x-page>
