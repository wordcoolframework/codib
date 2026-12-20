@if ($paginator->hasPages())
    <nav class="admin-pagination" role="navigation" aria-label="صفحه‌بندی">
        <span class="pagination-info">
            نمایش {{ $paginator->firstItem() }} تا {{ $paginator->lastItem() }} از {{ $paginator->total() }}
        </span>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn disabled">قبلی &rsaquo;</span>
            @else
                <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">قبلی &rsaquo;</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-btn disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-btn" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">&lsaquo; بعدی</a>
            @else
                <span class="page-btn disabled">&lsaquo; بعدی</span>
            @endif
        </div>
    </nav>
@endif
