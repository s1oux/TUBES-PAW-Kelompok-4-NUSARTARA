@props(['field', 'label'])
@php
    $aktif = request('sort') === $field;
    $dir = request('dir', 'asc');
    $berikut = ($aktif && $dir === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $field, 'dir' => $berikut, 'page' => null]);
@endphp
<a href="{{ $url }}" class="inline-flex items-center gap-1 hover:text-gray-900">
    {{ $label }}
    @if ($aktif)
        <span class="text-[10px]">{{ $dir === 'asc' ? '▲' : '▼' }}</span>
    @endif
</a>
