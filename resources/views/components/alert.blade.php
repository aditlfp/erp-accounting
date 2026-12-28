@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $classes = match ($variant) {
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'danger' => 'border-transparent border-l-4 border-l-red-600 bg-red-50 text-red-600',
        default => 'border-blue-200 bg-blue-50 text-blue-800',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg border p-4 '.$classes]) }}>
    @if ($title)
        <p class="text-sm font-bold">{{ __($title) }}</p>
    @endif
    <div class="{{ $title ? 'mt-1 text-sm' : 'text-sm font-medium' }}">
        {{ $slot }}
    </div>
</div>
