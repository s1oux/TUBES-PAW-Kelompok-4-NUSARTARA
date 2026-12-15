@props(['active' => false])
@php
    $kelas = $active
        ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none transition'
        : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition';
@endphp
<a {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
