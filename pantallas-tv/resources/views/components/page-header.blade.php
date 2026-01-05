@props(['title' => ''])

<div class="sticky top-0 z-30 -mx-6 mb-6 border-b border-gray-200 bg-white/90 px-6 py-4 backdrop-blur">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">{{ $title }}</h1>
            @isset($subtitle)
                <p class="mt-1 text-sm text-gray-500">{{ $subtitle }}</p>
            @endisset
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    </div>
</div>
