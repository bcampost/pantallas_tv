<button {{ $attributes->merge(['type' => 'submit', 'class' => 'ui-btn-primary w-full']) }}>
    {{ $slot }}
</button>
