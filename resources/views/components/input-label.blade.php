@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-black']) }}>
    {{ $value ?? $slot }}
</label>
