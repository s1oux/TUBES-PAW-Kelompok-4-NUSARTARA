<x-page title="Detail Pesanan" width="max-w-4xl">
    <x-slot name="actions"><x-btn-link :href="route('pesanan.index')" variant="secondary">Kembali</x-btn-link></x-slot>

    @include('partials.pesanan-detail')

    @if ($pesanan->status === 'menunggu_konfirmasi')
        <form method="POST" action="{{ route('pesanan.batal', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf @method('PATCH')
            <button class="rounded-md border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Batalkan Pesanan</button>
        </form>
    @endif
</x-page>

@if (session('success'))
    <script>try { localStorage.removeItem('cbs.cart.v1'); } catch (e) {}</script>
@endif
