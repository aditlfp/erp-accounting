@props([
    'title',
    'description' => null,
])

<section {{ $attributes->merge(['class' => 'erp-panel p-5']) }}>
    <div class="mb-6 flex flex-col gap-2 border-b border-slate-200/80 pb-5">
        <h3 class="text-lg font-bold text-slate-900">{{ __($title) }}</h3>
        @if ($description)
            <p class="text-sm text-slate-500">{{ __($description) }}</p>
        @endif
    </div>

    {{ $slot }}
</section>
