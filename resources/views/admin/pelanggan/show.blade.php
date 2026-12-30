<x-page :title="'Detail Pelanggan: ' . $pelanggan->nama">
    <x-slot name="actions">
        <x-btn-link :href="route('admin.pelanggan.index')" variant="secondary">Kembali ke Data Pelanggan</x-btn-link>
    </x-slot>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-lg bg-white p-5 shadow-sm lg:col-span-2">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Informasi Pelanggan</h2>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-gray-500">Nama Lengkap</dt>
                    <dd class="font-medium text-gray-900">{{ $pelanggan->nama }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Email Akun</dt>
                    <dd class="font-medium text-gray-900">{{ $pelanggan->user?->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Nomor HP / WhatsApp</dt>
                    <dd class="font-medium text-gray-900">{{ $pelanggan->no_hp ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Tanggal Terdaftar</dt>
                    <dd class="font-medium text-gray-900">{{ $pelanggan->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-gray-500">Alamat Default</dt>
                    <dd class="font-medium text-gray-900">{{ $pelanggan->alamat ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="grid gap-4">
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total Pesanan</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ $totalPesanan }}</p>
                <p class="text-xs text-gray-500">{{ $pesananSelesai }} pesanan selesai</p>
            </div>
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total Belanja (Non-Batal)</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">@rupiah($totalBelanja)</p>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <div class="border-b px-4 py-3">
            <h2 class="text-sm font-semibold text-gray-800">Riwayat Pesanan</h2>
        </div>
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Tanggal Acara</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pesanan as $p)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $p->kode_pesanan }}</td>
                        <td class="px-4 py-3">{{ $p->tanggal_acara?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $p->detail_count }} menu</td>
                        <td class="px-4 py-3 font-medium">@rupiah($p->total)</td>
                        <td class="px-4 py-3">{{ $p->status_label }}</td>
                        <td class="px-4 py-3">{{ $p->status_bayar_label }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="text-indigo-600 hover:underline">Lihat Pesanan</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Pelanggan ini belum memiliki pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links() }}
</x-page>
