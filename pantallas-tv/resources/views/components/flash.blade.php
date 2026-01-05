@props([
  'type' => 'success', // success|warn|error|info
  'message' => null,
])

@php
  $styles = [
    'success' => 'bg-green-50 text-green-800 border-green-200/70',
    'warn'    => 'bg-amber-50 text-amber-800 border-amber-200/70',
    'error'   => 'bg-red-50 text-red-800 border-red-200/70',
    'info'    => 'bg-oxford-50 text-oxford-900 border-oxford-200/70',
  ];
  $cls = $styles[$type] ?? $styles['info'];
@endphp

@if($message)
  <div class="mb-4 rounded-xl border p-4 {{ $cls }}">
      {{ $message }}
  </div>
@endif
