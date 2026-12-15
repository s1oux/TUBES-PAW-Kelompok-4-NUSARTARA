@props(['href', 'variant' => 'primary'])
@php
    $kelas = $variant === 'primary'
        ? 'bg-gray-800 text-white hover:bg-gray-700 border-transparent'
        : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300';
@endphp
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 border rounded-md font-semibold text-xs uppercase tracking-widest transition ' . $kelas]) }}>{{ $slot }}</a>
