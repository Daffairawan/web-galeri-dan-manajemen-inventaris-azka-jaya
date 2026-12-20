@if ($paginator->hasPages())
    <nav aria-label="Navigasi Halaman" style="display: flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: wrap;">
        @if ($paginator->onFirstPage())
            <span class="aj-btn aj-btn-light-outline aj-btn-sm" style="opacity: 0.45; cursor: default;">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="aj-btn aj-btn-light-outline aj-btn-sm">&larr; Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding: 6px 8px; color: var(--aj-muted);">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="aj-btn aj-btn-primary aj-btn-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="aj-btn aj-btn-light-outline aj-btn-sm">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="aj-btn aj-btn-light-outline aj-btn-sm">Berikutnya &rarr;</a>
        @else
            <span class="aj-btn aj-btn-light-outline aj-btn-sm" style="opacity: 0.45; cursor: default;">Berikutnya &rarr;</span>
        @endif
    </nav>
@endif
