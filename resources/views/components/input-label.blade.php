@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block text-xs font-bold text-slate-400']) }}>
    {{ $value ?? $slot }}
</label>
