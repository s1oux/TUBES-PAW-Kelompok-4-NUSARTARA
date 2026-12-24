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
        <svg class="h-3.5 w-3.5 text-[#A64B2A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            @if ($dir === 'asc')
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
            @else
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            @endif
        </svg>
    @endif
</a>
