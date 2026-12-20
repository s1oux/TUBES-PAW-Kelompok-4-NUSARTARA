<x-page :title="$menu->exists ? 'Ubah Menu' : 'Tambah Menu'" width="max-w-2xl">
    <form method="POST" enctype="multipart/form-data" action="{{ $menu->exists ? route('admin.menu.update', $menu) : route('admin.menu.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @if ($menu->exists) @method('PUT') @endif

        <x-select-field name="kategori_menu_id" label="Kategori">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_menu_id', $menu->kategori_menu_id) == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </x-select-field>

        <x-field name="nama" label="Nama Menu" :value="$menu->nama" />
        <x-textarea-field name="deskripsi" label="Deskripsi" :value="$menu->deskripsi" />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="harga" label="Harga per porsi (Rp)" type="number" min="0" step="500" :value="$menu->harga !== null ? (int) $menu->harga : null" />
            <x-field name="stok_porsi" label="Stok porsi" type="number" min="0" :value="$menu->stok_porsi" />
        </div>

        <div>
            <x-input-label for="foto" value="Foto (opsional, maks 2 MB)" />
            @if ($menu->foto_url)
                <img src="{{ $menu->foto_url }}" alt="" class="mt-2 h-24 rounded object-cover">
                <label class="mt-2 inline-flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="hapus_foto" value="1" class="rounded border-gray-300"> <span class="ms-2">Hapus foto saat ini</span>
                </label>
            @endif
            <input id="foto" type="file" name="foto" accept="image/*" class="mt-2 block w-full text-sm text-gray-600">
            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-800">Resep: bahan baku per 1 porsi <span class="font-normal text-gray-400">(opsional)</span></h3>
            <p class="text-xs text-gray-500">Isi takaran untuk bahan yang dipakai menu ini, kosongkan jika tidak dipakai.</p>
            <div class="mt-2 divide-y rounded-md border">
                @forelse ($bahan as $b)
                    <div class="flex items-center justify-between gap-3 px-3 py-2">
                        <span class="text-sm">{{ $b->nama }} <span class="text-gray-400">({{ $b->satuan }})</span></span>
                        <input type="number" min="0" step="0.001" name="resep[{{ $b->id }}]"
                               value="{{ old('resep.' . $b->id, $resepMap[$b->id] ?? '') }}"
                               class="w-28 rounded-md border-gray-300 text-right text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                @empty
                    <p class="px-3 py-2 text-sm text-gray-500">Belum ada data bahan baku.</p>
                @endforelse
            </div>
            <x-input-error :messages="$errors->get('resep.*')" class="mt-2" />
        </div>

        <label class="inline-flex items-center">
            <input type="hidden" name="tersedia" value="0">
            <input type="checkbox" name="tersedia" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" @checked(old('tersedia', $menu->tersedia))>
            <span class="ms-2 text-sm text-gray-700">Tersedia untuk dipesan</span>
        </label>

        <div class="flex gap-2">
            <x-primary-button>Simpan</x-primary-button>
            <x-btn-link :href="route('admin.menu.index')" variant="secondary">Batal</x-btn-link>
        </div>
    </form>
</x-page>
