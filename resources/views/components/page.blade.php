@props(['title','width'=>'max-w-7xl'])
<x-app-layout><x-slot name="header"><div class="flex flex-wrap items-center justify-between gap-3"><div><p class="mb-1 text-[11px] font-semibold uppercase tracking-[.16em] text-[#A64B2A]">Catering Bu Sar</p><h2 class="text-2xl font-semibold tracking-tight text-gray-900">{{ $title }}</h2></div>@isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset</div></x-slot>
<div class="py-7"><div class="{{ $width }} mx-auto space-y-6 px-4 sm:px-6 lg:px-8"><x-alert />{{ $slot }}</div></div></x-app-layout>
