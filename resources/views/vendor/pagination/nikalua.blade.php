@if ($paginator->hasPages())
<nav class="nk-pagination" aria-label="Pagination">
    <div class="nk-pagination__summary">
        Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
    </div>

    <div class="nk-pagination__controls">
        @if ($paginator->onFirstPage())
            <span class="nk-page-btn nk-page-btn--nav disabled" aria-disabled="true">
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M12.5 4.5L7 10l5.5 5.5"></path>
                </svg>
                <span>Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="nk-page-btn nk-page-btn--nav" rel="prev">
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M12.5 4.5L7 10l5.5 5.5"></path>
                </svg>
                <span>Sebelumnya</span>
            </a>
        @endif

        <div class="nk-pagination__pages">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="nk-page-btn dots">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="nk-page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="nk-page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="nk-page-btn nk-page-btn--nav" rel="next">
                <span>Berikutnya</span>
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M7.5 4.5L13 10l-5.5 5.5"></path>
                </svg>
            </a>
        @else
            <span class="nk-page-btn nk-page-btn--nav disabled" aria-disabled="true">
                <span>Berikutnya</span>
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M7.5 4.5L13 10l-5.5 5.5"></path>
                </svg>
            </span>
        @endif
    </div>
</nav>

<style>
.nk-pagination {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    width: 100%;
}
.nk-pagination__summary {
    font-size: 0.84rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--text-muted, #8B6355);
}
.nk-pagination__controls,
.nk-pagination__pages {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nk-page-btn {
    min-width: 44px;
    height: 44px;
    padding: 0 14px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 0.86rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid var(--border, rgba(107,53,34,.12));
    background: #fff;
    color: var(--text-muted, #8B6355);
    box-shadow: 0 12px 24px rgba(64, 35, 22, 0.04);
    transition: .22s cubic-bezier(.4,0,.2,1);
}
.nk-page-btn svg {
    width: 16px;
    height: 16px;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.2;
    flex-shrink: 0;
}
.nk-page-btn--nav {
    min-width: 132px;
}
.nk-page-btn:hover:not(.disabled):not(.dots) {
    transform: translateY(-1px);
    border-color: var(--caramel, #C4813A);
    color: var(--caramel, #C4813A);
}
.nk-page-btn.active {
    background: var(--brown-rich, #6B3522);
    border-color: var(--brown-rich, #6B3522);
    color: #fff;
    box-shadow: 0 16px 28px rgba(107, 53, 34, 0.16);
}
.nk-page-btn.disabled {
    opacity: .42;
    cursor: not-allowed;
    pointer-events: none;
}
.nk-page-btn.dots {
    min-width: 44px;
    background: transparent;
    border-style: dashed;
    box-shadow: none;
}

@media (max-width: 575.98px) {
    .nk-pagination__controls {
        gap: 10px;
    }
    .nk-pagination__pages {
        order: 2;
        width: 100%;
    }
    .nk-page-btn--nav {
        min-width: 0;
        flex: 1 1 calc(50% - 5px);
    }
    .nk-page-btn--nav span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
@endif
