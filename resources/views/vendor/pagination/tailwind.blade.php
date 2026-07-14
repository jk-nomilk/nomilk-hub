@if ($paginator->hasPages())
    <nav class="flex items-center justify-between text-sm" role="navigation" aria-label="{{ __('Pagination Navigation') }}">

        <p class="text-zinc-400">
            Showing <span class="font-medium text-zinc-600">{{ $paginator->firstItem() }}</span>
            to <span class="font-medium text-zinc-600">{{ $paginator->lastItem() }}</span>
            of <span class="font-medium text-zinc-600">{{ $paginator->total() }}</span> results
        </p>

        <div class="flex items-center gap-1">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle border border-border border-b-border-strong bg-surface-raised shadow-xs shadow-zinc-950/5 text-content/30 cursor-not-allowed">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle border border-border border-b-border-strong bg-surface-raised hover:bg-surface-tint shadow-xs shadow-zinc-950/5 text-content transition-colors" aria-label="{{ __('pagination.previous') }}">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle text-content/40">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle bg-content-strong text-surface shadow-xs shadow-zinc-950/5" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle border border-border border-b-border-strong bg-surface-raised hover:bg-surface-tint shadow-xs shadow-zinc-950/5 text-content transition-colors" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle border border-border border-b-border-strong bg-surface-raised hover:bg-surface-tint shadow-xs shadow-zinc-950/5 text-content transition-colors" aria-label="{{ __('pagination.next') }}">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                </a>
            @else
                <span class="inline-flex items-center justify-center h-8 px-3 font-medium rounded-xl corner-squircle border border-border border-b-border-strong bg-surface-raised shadow-xs shadow-zinc-950/5 text-content/30 cursor-not-allowed">
                    <svg class="size-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                </span>
            @endif

        </div>
    </nav>
@endif
