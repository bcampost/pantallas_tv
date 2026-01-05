@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="ui-btn-secondary opacity-50 cursor-not-allowed">Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="ui-btn-secondary">Anterior</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="ui-btn-secondary">Siguiente</a>
            @else
                <span class="ui-btn-secondary opacity-50 cursor-not-allowed">Siguiente</span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div class="text-sm text-mist-600">
                Mostrando
                <span class="font-semibold text-oxford-950">{{ $paginator->firstItem() }}</span>
                a
                <span class="font-semibold text-oxford-950">{{ $paginator->lastItem() }}</span>
                de
                <span class="font-semibold text-oxford-950">{{ $paginator->total() }}</span>
                resultados
            </div>

            <div>
                <span class="inline-flex items-center gap-2">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="ui-btn-secondary opacity-50 cursor-not-allowed">←</span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="ui-btn-secondary">←</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="px-3 py-2 text-sm text-mist-500">…</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="ui-btn-primary px-3 py-2">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="ui-btn-secondary px-3 py-2">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="ui-btn-secondary">→</a>
                    @else
                        <span class="ui-btn-secondary opacity-50 cursor-not-allowed">→</span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
