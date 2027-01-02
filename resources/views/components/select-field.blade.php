@props(['name', 'label'])
<div>
    <x-input-label :for="$name" :value="$label" />
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500']) }}>
        {{ $slot }}
    </select>
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
