@props(['title', 'width' => 'max-w-7xl'])
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title }}</h2>
            @isset($actions)
                <div class="flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    </x-slot>

    <div class="py-8">
        <div class="{{ $width }} mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-alert />
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
