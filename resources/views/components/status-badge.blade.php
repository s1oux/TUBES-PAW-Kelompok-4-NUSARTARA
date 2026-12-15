@props(['status'])
@php
    $kelas = match ($status) {
        'menunggu_konfirmasi' => 'bg-yellow-100 text-yellow-800',
        'diproses' => 'bg-blue-100 text-blue-800',
        'siap_dikirim' => 'bg-indigo-100 text-indigo-800',
        'selesai' => 'bg-green-100 text-green-800',
        'dibatalkan' => 'bg-red-100 text-red-800',
        'belum_bayar' => 'bg-gray-100 text-gray-700',
        'dp' => 'bg-orange-100 text-orange-800',
        'lunas' => 'bg-green-100 text-green-800',
        default => 'bg-gray-100 text-gray-700',
    };
    $label = \App\Models\Pesanan::STATUS[$status] ?? \App\Models\Pesanan::STATUS_BAYAR[$status] ?? $status;
@endphp
<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium {{ $kelas }}">{{ $label }}</span>
