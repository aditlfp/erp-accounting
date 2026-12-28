@props([
    'paginator' => null,
])

@if ($paginator && method_exists($paginator, 'links'))
    <div {{ $attributes->merge(['class' => 'erp-panel px-4 py-4']) }}>
        {{ $paginator->links() }}
    </div>
@endif
