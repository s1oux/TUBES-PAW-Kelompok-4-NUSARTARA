@props(['align' => 'right'])
@php
    $posisi = $align === 'left' ? 'origin-top-left left-0' : 'origin-top-right right-0';
@endphp
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    <div @click="open = ! open">{{ $trigger }}</div>

    <div x-show="open" x-cloak x-transition
         class="absolute z-50 mt-2 w-48 rounded-md shadow-lg {{ $posisi }}"
         @click="open = false">
        <div class="rounded-md bg-white py-1 ring-1 ring-black ring-opacity-5">{{ $content }}</div>
    </div>
</div>
