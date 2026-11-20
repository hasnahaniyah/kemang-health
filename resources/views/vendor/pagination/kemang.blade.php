@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
    @endphp

    <nav class="kemang-pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="pagination-button is-disabled" aria-disabled="true">&laquo; Previous</span>
        @else
            <a class="pagination-button" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
        @endif

        @for ($page = $start; $page <= $end; $page++)
            @if ($page === $current)
                <span class="pagination-button is-active" aria-current="page">{{ $page }}</span>
            @else
                <a class="pagination-button" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a class="pagination-button" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &raquo;</a>
        @else
            <span class="pagination-button is-disabled" aria-disabled="true">Next &raquo;</span>
        @endif
    </nav>

    <style>
        .kemang-pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }

        .kemang-pagination .pagination-button {
            min-width: 34px;
            height: 34px;
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 9px;
            border: 1px solid #dce6ef;
            border-radius: 7px;
            background: #fff;
            color: #52677d;
            font-size: 12px;
            line-height: 1;
            text-decoration: none;
        }

        .kemang-pagination a.pagination-button:hover {
            border-color: #168eaa;
            color: #168eaa;
            background: #f3fbfd;
        }

        .kemang-pagination .is-active {
            border-color: #168eaa;
            background: #168eaa;
            color: #fff;
            font-weight: 700;
        }

        .kemang-pagination .is-disabled {
            background: #f4f6f8;
            color: #adb6c0;
            cursor: not-allowed;
        }

        @media (max-width: 650px) {
            .kemang-pagination { justify-content: flex-start; }
        }
    </style>
@endif
