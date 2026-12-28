<div {{ $attributes->merge(['class' => 'erp-panel flex flex-col gap-4 p-4 lg:flex-row lg:items-end lg:justify-between']) }}>
    <div class="grid flex-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        {{ $slot }}
    </div>

    @isset($actions)
        <div class="flex shrink-0 items-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>
