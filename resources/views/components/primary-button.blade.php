<button {{ $attributes->merge(['type' => 'submit', 'class' => 'erp-button-primary']) }}>
    {{ $slot }}
</button>
