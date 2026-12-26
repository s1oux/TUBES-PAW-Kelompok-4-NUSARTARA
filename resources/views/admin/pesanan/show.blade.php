<x-page title="Detail Pesanan" width="max-w-5xl">
    <x-slot name="actions"><x-btn-link :href="route('admin.pesanan.index')" variant="secondary">Kembali</x-btn-link></x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @include('partials.pesanan-detail')

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">Estimasi kebutuhan bahan baku</h3>
                @if ($kebutuhan->isEmpty())
                    <p class="mt-2 text-sm text-gray-500">Resep menu pada pesanan ini belum diisi.</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-[#EFEAE2]">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-xs uppercase text-gray-500">
                                <tr><th class="px-4 py-3">Bahan</th><th class="px-4 py-3 text-right">Dibutuhkan</th><th class="px-4 py-3 text-right">Stok saat ini</th><th class="px-4 py-3">Status</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($kebutuhan as $k)
                                    <tr>
                                        <td class="px-4 py-3">{{ $k['nama'] }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ round($k['perlu'], 2) }} {{ $k['satuan'] }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ round($k['stok'], 2) }} {{ $k['satuan'] }}</td>
                                        <td class="px-4 py-3">
                                            @if ($k['stok'] >= $k['perlu'])
                                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-800">Cukup</span>
                                            @else
                                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs text-red-800">Kurang</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">Ubah status pesanan</h3>
                @if (count($pesanan->statusBerikutnya()))
                    <div class="mt-3 flex flex-col gap-2">
                        @foreach ($pesanan->statusBerikutnya() as $next)
                            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}"
                                  @if ($next === 'dibatalkan') onsubmit="return confirm('Batalkan pesanan ini? Stok porsi akan dikembalikan.')" @endif>
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button class="w-full rounded-md border px-4 py-2 text-sm font-medium {{ $next === 'dibatalkan' ? 'border-red-300 text-red-700 hover:bg-red-50' : 'border-[#A64B2A]/40 text-[#A64B2A] hover:bg-[#F1E5D8]' }}">
                                    {{ $next === 'dibatalkan' ? 'Batalkan pesanan' : 'Ubah ke: ' . \App\Models\Pesanan::STATUS[$next] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 text-sm text-gray-500">Pesanan sudah berstatus final.</p>
                @endif
            </div>

            <div class="cbs-card rounded-lg bg-white p-6">
                <h3 class="font-semibold text-gray-800">Status pembayaran</h3>
                @if ($pesanan->status === 'dibatalkan')
                    <p class="mt-2 text-sm text-gray-500">Pesanan dibatalkan.</p>
                @elseif ($pesanan->status_bayar === 'lunas')
                    <div class="mt-3 flex items-center gap-2">
                        <x-status-badge status="lunas" />
                        <span class="text-xs text-gray-500">Pembayaran sudah selesai.</span>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.pesanan.bayar', $pesanan) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <select name="status_bayar" class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ($pesanan->statusBayarBerikutnya() as $k => $label)
                                <option value="{{ $k }}" @selected($pesanan->status_bayar === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-primary-button>Simpan</x-primary-button>
                    </form>
                @endif
            </div>

            @if (auth()->user()->isPemilik() && $pesanan->bukti_bayar && $pesanan->status !== 'dibatalkan' && $pesanan->status_verifikasi !== 'terverifikasi')
                <div class="cbs-card rounded-lg bg-white p-6">
                    <h3 class="font-semibold text-gray-800">Verifikasi bukti pembayaran</h3>
                    <p class="mt-1 text-xs text-gray-500">Periksa bukti pembayaran pelanggan sebelum memverifikasi.</p>
                    <form method="POST" action="{{ route('admin.pesanan.verifikasi', $pesanan) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <textarea name="catatan_verifikasi" rows="2" placeholder="Catatan (opsional, mis. alasan penolakan)"
                                  class="block w-full resize-none rounded-md border-gray-300 text-sm shadow-sm">{{ old('catatan_verifikasi', $pesanan->catatan_verifikasi) }}</textarea>
                        <div class="flex flex-col gap-2">
                            <button type="submit" name="aksi" value="terima"
                                    class="w-full rounded-lg bg-[#66765B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#55634B]">
                                Verifikasi &amp; Terima ({{ $pesanan->jenis_bayar === 'dp' ? 'Set DP' : 'Set Lunas' }})
                            </button>
                            <button type="submit" name="aksi" value="tolak"
                                    onclick="return confirm('Tolak bukti pembayaran ini?')"
                                    class="w-full rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
                                Tolak Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-page>
