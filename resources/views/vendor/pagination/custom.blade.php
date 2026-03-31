@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Pagination">
    <div class="pager-slot pager-prev">
        @if ($paginator->onFirstPage())
            <span class="pager-btn is-disabled" aria-disabled="true">&laquo; Previous</span>
        @else
            <a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
        @endif
    </div>

    <div class="pager-slot pager-pages">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pager-ellipsis">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pager-page is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pager-page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    <div class="pager-slot pager-next">
        @if ($paginator->hasMorePages())
            <a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &raquo;</a>
        @else
            <span class="pager-btn is-disabled" aria-disabled="true">Next &raquo;</span>
        @endif
    </div>
</nav>
@endif
