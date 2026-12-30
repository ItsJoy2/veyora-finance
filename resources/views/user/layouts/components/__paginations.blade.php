
@props([
    'paginator',
])

@if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)

    @php
        $paginator->appends(request()->except('page'));
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 w-100 py-3 px-3">

        {{-- LEFT: RESULTS INFO --}}
        <div class="text-secondary small">
            Showing {{ $paginator->firstItem() ?? 0 }}
            to {{ $paginator->lastItem() ?? 0 }}
            of {{ $paginator->total() }} results
        </div>

        {{-- RIGHT: PAGINATION --}}
        @if ($paginator->hasPages())

            <nav aria-label="Pagination">
                <ul class="pagination custom-pagination mb-0">

                    {{-- PREVIOUS --}}
                    <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ $paginator->previousPageUrl() ?? '#' }}"
                           aria-label="Previous">
                            &lsaquo;
                        </a>
                    </li>

                    {{-- PAGE NUMBERS --}}
                    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)

                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                            <a class="page-link"
                               href="{{ $url }}">
                                {{ $page }}
                            </a>
                        </li>

                    @endforeach

                    {{-- NEXT --}}
                    <li class="page-item {{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ $paginator->nextPageUrl() ?? '#' }}"
                           aria-label="Next">
                            &rsaquo;
                        </a>
                    </li>

                </ul>
            </nav>

        @endif

    </div>

@endif

<style>
    .custom-pagination {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .custom-pagination .page-link {
        min-width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;

        padding: 0 12px;
        border: 1px solid #e2e5eb;
        border-radius: 11px !important;

        background: #fff;
        color: #475569;

        font-size: 14px;
        font-weight: 400 !important;

        box-shadow: none;
        transition: all .2s ease;
    }

    .custom-pagination .page-link:hover {
        background: #f8f9fc;
        border-color: #c9a646;
        color: #c9a646;
    }

    .custom-pagination .page-item.active .page-link {
        background: #c9a646;
        border-color: #c9a646;
        color: #fff;
        font-weight: 400 !important;
    }

    .custom-pagination .page-item.disabled .page-link {
        background: #f1f3f5;
        border-color: #e5e7eb;
        color: #94a3b8;
        pointer-events: none;
    }

    @media (max-width: 576px) {
        .custom-pagination {
            gap: 4px;
        }

        .custom-pagination .page-link {
            min-width: 34px;
            height: 36px;
            padding: 0 8px;
        }
    }
</style>
