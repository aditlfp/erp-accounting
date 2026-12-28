@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between']) }}>
    <div>
        @if ($eyebrow)
            <p class="text-sm font-medium text-slate-400">{{ __($eyebrow) }}</p>
        @endif
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">{{ __($title) }}</h1>
        @if ($description)
            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-500">{{ __($description) }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
