<x-page title="Detail Pesanan" width="max-w-5xl">
    <x-slot name="actions"><x-btn-link :href="route('admin.pesanan.index')" variant="secondary">Kembali</x-btn-link></x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @include('partials.pesanan-detail')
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
                                <button class="w-full rounded-md border px-4 py-2 text-sm font-medium {{ $next === 'dibatalkan' ? 'border-red-300 text-red-700 hover:bg-red-50' : 'border-indigo-300 text-indigo-700 hover:bg-indigo-50' }}">
                                    {{ $next === 'dibatalkan' ? 'Batalkan pesanan' : 'Ubah ke: ' . \App\Models\Pesanan::STATUS[$next] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 text-sm text-gray-500">Pesanan sudah berstatus final.</p>
                @endif
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-800">Status pembayaran</h3>
                @if ($pesanan->status === 'dibatalkan')
                    <p class="mt-2 text-sm text-gray-500">Pesanan dibatalkan.</p>
                @else
                    <form method="POST" action="{{ route('admin.pesanan.bayar', $pesanan) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <select name="status_bayar" class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach (\App\Models\Pesanan::STATUS_BAYAR as $k => $label)
                                <option value="{{ $k }}" @selected($pesanan->status_bayar === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-primary-button>Simpan</x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-page>
