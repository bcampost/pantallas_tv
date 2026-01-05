@props([
  'title' => '',
  'subtitle' => null,
])

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="ui-section">
        <div class="ui-title">{{ $title }}</div>
        @if($subtitle)
            <div class="ui-subtitle">{{ $subtitle }}</div>
        @endif
    </div>

    @if(trim($slot))
        <div class="flex flex-wrap items-center justify-end gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
