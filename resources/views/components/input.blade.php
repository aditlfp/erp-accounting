@props([
    'disabled' => false,
    'label' => null,
    'name' => null,
    'error' => null,
])

@if ($label)
    <label @if($name) for="{{ $name }}" @endif class="erp-label">{{ __($label) }}</label>
@endif

<input @disabled($disabled) {{ $attributes->merge(['name' => $name, 'placeholder' => $attributes->get('placeholder') ? __($attributes->get('placeholder')) : null, 'class' => 'erp-input']) }}>

@if ($error)
    <p class="mt-2 text-sm font-medium text-red-600">{{ $error }}</p>
@endif
