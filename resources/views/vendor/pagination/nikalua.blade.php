@if ($paginator->hasPages())
<nav class="nk-pagination" aria-label="Pagination">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="nk-page-btn"><i class="bi bi-chevron-left"></i></a>
    @endif

    {{-- Page numbers --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="nk-page-btn dots">…</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="nk-page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="nk-page-btn">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="nk-page-btn"><i class="bi bi-chevron-right"></i></a>
    @else
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
    @endif
</nav>

<style>
.nk-pagination{display:flex;align-items:center;gap:4px;flex-wrap:wrap;justify-content:center}
.nk-page-btn{
    width:36px;height:36px;border-radius:var(--radius-sm,8px);
    display:inline-flex;align-items:center;justify-content:center;
    font-size:.82rem;font-weight:600;text-decoration:none;
    border:1.5px solid var(--border,rgba(107,53,34,.12));
    background:#fff;color:var(--text-muted,#8B6355);
    transition:.22s cubic-bezier(.4,0,.2,1);
}
.nk-page-btn:hover:not(.disabled):not(.dots){
    border-color:var(--caramel,#C4813A);
    color:var(--caramel,#C4813A);
}
.nk-page-btn.active{
    background:var(--brown-rich,#6B3522);
    border-color:var(--brown-rich,#6B3522);
    color:#fff;
}
.nk-page-btn.disabled,.nk-page-btn.dots{opacity:.4;cursor:not-allowed}
</style>
@endif