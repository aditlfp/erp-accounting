@props([
    'title',
    'description',
])

<div {{ $attributes->merge(['class' => 'erp-panel-muted px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-14 w-14 items-center justify-center ">
        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4.5 6.75h15m-15 5.25h15m-15 5.25h9" />
        </svg>
    </div>
    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ __($title) }}</h3>
    <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-500">{{ __($description) }}</p>
    @if (trim($slot) !== '')
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</div>
