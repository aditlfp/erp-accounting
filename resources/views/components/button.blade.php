@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $baseClass = match ($variant) {
        'secondary' => 'erp-button-secondary',
        'ghost' => 'erp-button-ghost',
        'danger' => 'erp-button-danger',
        default => 'erp-button-primary',
    };

    $sizeClass = match ($size) {
        'sm' => 'px-3 py-2 text-xs',
        'lg' => 'px-5 py-3 text-base',
        default => '',
    };
@endphp

@if ($href)
    <a {{ $attributes->merge(['href' => $href, 'class' => trim($baseClass.' '.$sizeClass)]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => $type, 'class' => trim($baseClass.' '.$sizeClass)]) }}>
        {{ $slot }}
    </button>
@endif
