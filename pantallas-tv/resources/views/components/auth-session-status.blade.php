@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-xl border border-oxford-200/70 bg-oxford-50 p-4 text-oxford-950']) }}>
        <div class="text-sm font-semibold">Info</div>
        <div class="mt-1 text-sm text-oxford-900">{{ $status }}</div>
    </div>
@endif
