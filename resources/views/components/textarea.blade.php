@props([
    'label' => null,
    'name' => null,
    'rows' => 4,
    'error' => null,
    'value' => null,
])

@if ($label)
    <label @if($name) for="{{ $name }}" @endif class="erp-label">{{ __($label) }}</label>
@endif

<textarea {{ $attributes->merge(['name' => $name, 'rows' => $rows, 'class' => 'erp-input min-h-[120px] resize-y']) }}>{{ $value ?? $slot }}</textarea>

@if ($error)
    <p class="mt-2 text-sm font-medium text-red-600">{{ $error }}</p>
@endif
