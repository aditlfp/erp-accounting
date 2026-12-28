@props([
    'label' => null,
    'name' => null,
    'error' => null,
    'placeholder' => null,
    'options' => [],
    'selected' => null,
])

@if ($label)
    <label @if($name) for="{{ $name }}" @endif class="erp-label">{{ __($label) }}</label>
@endif

<select {{ $attributes->merge(['name' => $name, 'class' => 'erp-input']) }}>
    @if ($placeholder)
        <option value="">{{ __($placeholder) }}</option>
    @endif

    @foreach ($options as $value => $optionLabel)
        <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ __($optionLabel) }}</option>
    @endforeach

    {{ $slot }}
</select>

@if ($error)
    <p class="mt-2 text-sm font-medium text-red-600">{{ $error }}</p>
@endif
