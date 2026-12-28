@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl bg-blue-50 px-4 py-3 text-sm font-medium text-slate-900']) }}>
        {{ $status }}
    </div>
@endif
