@props(['paginator'])

@if($paginator->hasPages())
    <div class="mt-6 flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-xs text-slate-500 dark:text-slate-400">
            Showing <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->firstItem() }}</span>
            to <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->total() }}</span> results
        </p>

        <nav class="flex items-center gap-1.5" aria-label="Pagination">
            @if($paginator->onFirstPage())
                <span class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-400 dark:border-white/10 dark:text-slate-600">Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-violet-400 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200">Prev</a>
            @endif

            @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if($page === $paginator->currentPage())
                    <span class="rounded-xl tareeqak-gradient-bg px-3 py-1.5 text-xs font-bold text-white shadow-sm">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-violet-400 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200">{{ $page }}</a>
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-violet-400 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-200">Next</a>
            @else
                <span class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-400 dark:border-white/10 dark:text-slate-600">Next</span>
            @endif
        </nav>
    </div>
@endif
