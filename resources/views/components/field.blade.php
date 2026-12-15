@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<div>
    <x-input-label :for="$name" :value="$label" />
    <x-text-input :id="$name" :name="$name" :type="$type" :value="old($name, $value)" class="mt-1 block w-full" {{ $attributes }} />
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
