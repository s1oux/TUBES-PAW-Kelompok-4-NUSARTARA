@props(['href','variant'=>'primary'])
@php $kelas=$variant==='primary'?'bg-[#A64B2A] text-white hover:bg-[#873B21] border-transparent':'bg-white text-gray-700 hover:bg-[#F4EFE7] border-[#E9E2D8]'; @endphp
<a href="{{ $href }}" {{ $attributes->merge(['class'=>'inline-flex items-center justify-center rounded-lg border px-4 py-2.5 text-sm font-semibold shadow-sm transition '.$kelas]) }}>{{ $slot }}</a>
