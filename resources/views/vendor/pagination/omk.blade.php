@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex items-center justify-between gap-4 border-t border-line pt-6 text-sm">
        @if ($paginator->onFirstPage())
            <span class="text-ink-soft/40">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="font-semibold text-forest hover:underline">&larr; Sebelumnya</a>
        @endif

        <span class="text-xs uppercase tracking-[0.16em] text-sage">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="font-semibold text-forest hover:underline">Berikutnya &rarr;</a>
        @else
            <span class="text-ink-soft/40">Berikutnya &rarr;</span>
        @endif
    </nav>
@endif
