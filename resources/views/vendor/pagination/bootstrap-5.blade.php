@if ($paginator->hasPages())
    <div class="datatable-footer d-flex justify-content-between align-items-center">
        {{-- Info --}}
        <div>
            <small class="text-muted">
                Showing
                <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
                to
                <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
                of
                <span class="fw-semibold">{{ $paginator->total() }}</span>
                entries
            </small>
        </div>

        {{-- Pagination --}}
        <nav>
            <ul class="pagination pagination-sm mb-0">

                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bx bx-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                            <i class="bx bx-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Pages --}}
                @foreach ($elements as $element)
                    {{-- Dots --}}
                    @if (is_string($element))
                        <li class="page-item disabled">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                            <i class="bx bx-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bx bx-chevron-right"></i>
                        </span>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
@endif

@push('styles')
    <style>
        .datatable-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem 0 0 0;
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            border: none;
            color: #566a7f;
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 0.125rem;
            border-radius: 0.375rem;
        }

        .pagination .page-item.active .page-link {
            background-color: #696cff;
            color: white;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
            color: #566a7f;
        }

        @media (max-width: 768px) {
            .datatable-footer {
                flex-direction: column;
                align-items: center;
            }

            .table-responsive {
                font-size: 0.875rem;
            }

            .pagination .page-link {
                width: 1.5rem;
                height: 1.5rem;
            }
        }
    </style>
@endpush
