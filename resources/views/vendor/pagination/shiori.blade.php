@if ($paginator->hasPages())
    @php
        $accent = $accent ?? 'indigo';
        $activeClass = $accent === 'emerald'
            ? 'bg-emerald-600 border-emerald-500 text-white shadow-sm shadow-emerald-500/30'
            : 'bg-indigo-600 border-indigo-500 text-white shadow-sm shadow-indigo-500/30';
    @endphp
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4">
        <p class="text-xs text-slate-400">
            Showing <span class="font-semibold text-slate-200">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-slate-200">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-slate-200">{{ $paginator->total() }}</span>
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            <span class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-semibold text-slate-400 select-none">
                Pages
            </span>

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 rounded-lg bg-slate-900/50 border border-slate-800/60 text-xs font-medium text-slate-600 cursor-not-allowed select-none">
                    &laquo; Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    &laquo; Prev
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-3 py-2 rounded-lg bg-slate-900/60 border border-slate-800/60 text-xs font-medium text-slate-500 select-none">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="px-3.5 py-2 rounded-lg border text-xs font-bold {{ $activeClass }}">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3.5 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-800 text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Next &raquo;
                </a>
            @else
                <span class="px-3 py-2 rounded-lg bg-slate-900/50 border border-slate-800/60 text-xs font-medium text-slate-600 cursor-not-allowed select-none">
                    Next &raquo;
                </span>
            @endif
        </div>
    </nav>
@endif
