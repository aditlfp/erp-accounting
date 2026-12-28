@props([
    'title' => null,
    'description' => null,
    'padding' => 'md',
])

@php
    $paddingClass = match ($padding) {
        'sm' => 'p-4',
        'lg' => 'p-8',
        default => 'p-5',
    };
@endphp

<section {{ $attributes->merge(['class' => 'erp-panel '.$paddingClass]) }}>
    @if ($title || $description || isset($actions))
        <div class="mb-6 flex flex-col gap-4 border-b border-slate-200/80 pb-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                @if ($title)
                    <h3 class="text-lg font-bold text-slate-900">{{ __($title) }}</h3>
                @endif
                @if ($description)
                    <p class="mt-1 text-sm text-slate-500">{{ __($description) }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="shrink-0">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</section>
