@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-2 text-sm text-red-700 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex gap-2">
                <span class="mt-1 inline-block h-1.5 w-1.5 rounded-full bg-red-600"></span>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
