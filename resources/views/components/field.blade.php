@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<div>
    <x-input-label :for="$name" :value="$label" />
    @if ($type === 'password')
        <div class="relative mt-1" x-data="{ show: false }">
            <input :type="show ? 'text' : 'password'"
                   id="{{ $name }}"
                   name="{{ $name }}"
                   value="{{ old($name, $value) }}"
                   {{ $attributes->merge(['class' => 'block w-full rounded-md border-gray-300 pr-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500']) }}>
            <button type="button"
                    @click="show = !show"
                    tabindex="-1"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 transition hover:text-[#A64B2A]"
                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'">
                <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58A3 3 0 0 0 13.42 13.42M9.88 5.09A9.77 9.77 0 0 1 12 4.88c6 0 9.75 7.12 9.75 7.12a16.84 16.84 0 0 1-3.36 4.2M6.23 6.23A16.75 16.75 0 0 0 2.25 12s3.75 6.75 9.75 6.75a9.9 9.9 0 0 0 4.02-.83" />
                </svg>
            </button>
        </div>
    @else
        <x-text-input :id="$name" :name="$name" :type="$type" :value="old($name, $value)" class="mt-1 block w-full" {{ $attributes }} />
    @endif
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
