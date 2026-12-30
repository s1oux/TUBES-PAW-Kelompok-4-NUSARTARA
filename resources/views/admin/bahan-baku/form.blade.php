<x-page :title="$bahan->exists ? 'Ubah Bahan Baku' : 'Tambah Bahan Baku'" width="max-w-2xl">
    <form method="POST" action="{{ $bahan->exists ? route('admin.bahan-baku.update', $bahan) : route('admin.bahan-baku.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @if ($bahan->exists) @method('PUT') @endif

        <x-field name="nama" label="Nama Bahan" :value="$bahan->nama" autofocus />

        <div>
            <label for="tipe" class="block text-sm font-medium text-gray-700">Tipe Bahan</label>
            <select id="tipe" name="tipe" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                <option value="primer" @selected(old('tipe', $bahan->tipe ?? 'primer') === 'primer')>Primer — terukur per porsi (otomatis terpotong dari resep)</option>
                <option value="sekunder" @selected(old('tipe', $bahan->tipe ?? 'primer') === 'sekunder')>Sekunder — pemakaian harian (tidak dipotong otomatis per pesanan)</option>
            </select>
            @error('tipe')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <x-field name="satuan" label="Satuan" :value="$bahan->satuan" placeholder="kg, liter, butir, ..." />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="stok" label="Stok saat ini" type="number" min="0" step="0.01" :value="$bahan->stok !== null ? (float) $bahan->stok : 0" />
            <x-field name="stok_minimum" label="Stok minimum" type="number" min="0" step="0.01" :value="$bahan->stok_minimum !== null ? (float) $bahan->stok_minimum : 0" hint="Di bawah atau sama dengan angka ini dianggap menipis." />
        </div>

        <div class="flex gap-2">
            <x-primary-button>Simpan</x-primary-button>
            <x-btn-link :href="route('admin.bahan-baku.index')" variant="secondary">Batal</x-btn-link>
        </div>
    </form>
</x-page>
