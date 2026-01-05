@props([
  'variant' => 'primary', // primary|secondary|ghost|danger|warn
])

@php
  $map = [
    'primary' => 'ui-btn-primary',
    'secondary' => 'ui-btn-secondary',
    'ghost' => 'ui-btn-ghost',
    'danger' => 'ui-btn-danger',
    'warn' => 'ui-btn-warn',
  ];
  $cls = $map[$variant] ?? $map['primary'];
@endphp

<a {{ $attributes->merge(['class' => $cls]) }}>
    {{ $slot }}
</a>
