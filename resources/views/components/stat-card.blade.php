@props([
    'label',
    'value',
    'meta' => null,
    'trend' => null,
])

<div {{ $attributes->merge(['class' => 'erp-panel p-5']) }}>
    <div class="min-w-0">
        <p class="text-sm font-semibold text-slate-500">{{ __((string) $label) }}</p>
        <p class="erp-metric mt-2">{{ $value }}</p>
    </div>

    @if ($meta || $trend)
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-sm">
            <p class="text-slate-500">{{ is_string($meta) ? __($meta) : $meta }}</p>
            @if ($trend)
                <span class="font-semibold text-blue-700">{{ __((string) $trend) }}</span>
            @endif
        </div>
    @endif
</div>
