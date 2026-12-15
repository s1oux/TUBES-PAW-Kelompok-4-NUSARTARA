<x-page title="Manajemen Pengguna">
    <x-slot name="actions"><x-btn-link :href="route('admin.users.create')">Tambah Pengguna</x-btn-link></x-slot>

    <form method="GET" class="grid items-end gap-3 rounded-lg bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label class="block text-xs font-medium text-gray-500">Cari nama / email</label>
            <input type="text" name="q" value="{{ request('q') }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500">Peran</label>
            <select name="role" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="pemilik" @selected(request('role') === 'pemilik')>Pemilik</option>
                <option value="tim_catering" @selected(request('role') === 'tim_catering')>Tim Catering</option>
                <option value="pelanggan" @selected(request('role') === 'pelanggan')>Pelanggan</option>
            </select>
        </div>
        <div class="flex gap-2 lg:col-span-2">
            <x-primary-button>Terapkan</x-primary-button>
            <x-btn-link :href="route('admin.users.index')" variant="secondary">Reset</x-btn-link>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3"><x-sort-link field="name" label="Nama" /></th>
                    <th class="px-4 py-3"><x-sort-link field="email" label="Email" /></th>
                    <th class="px-4 py-3"><x-sort-link field="role" label="Peran" /></th>
                    <th class="px-4 py-3"><x-sort-link field="created_at" label="Dibuat" /></th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($users as $u)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $u->name }} @if ($u->id === auth()->id()) <span class="text-xs text-gray-400">(Anda)</span> @endif</td>
                        <td class="px-4 py-3">{{ $u->email }}</td>
                        <td class="px-4 py-3">{{ $u->role_label }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $u->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')" class="ms-3 inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</x-page>
