@if ($paginator->hasPages())
    <nav class="d-flex justify-content-center align-items-center py-4">
        <ul class="pagination pagination-premium m-0 gap-2">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link shadow-premium rounded-circle">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link shadow-premium rounded-circle transition-all" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link border-0 bg-transparent text-muted">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link shadow-blue rounded-circle bg-primary-gradient text-white border-0">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link shadow-premium rounded-circle text-dark transition-all" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link shadow-premium rounded-circle transition-all" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link shadow-premium rounded-circle">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
    .pagination-premium .page-item .page-link {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #f1f5f9 !important;
        background: white !important;
        color: #64748b !important;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin: 0;
    }

    .pagination-premium .page-item.active .page-link {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%) !important;
        border: none !important;
        color: white !important;
        z-index: 2;
        box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4) !important;
    }

    .pagination-premium .page-item:not(.active):not(.disabled) .page-link:hover {
        background-color: #f8fafc !important;
        border-color: #3b82f6 !important;
        color: #3b82f6 !important;
        transform: translateY(-3px);
    }

    .pagination-premium .page-item.disabled .page-link {
        background-color: #f8fafc !important;
        color: #cbd5e1 !important;
        opacity: 0.6;
    }

    .shadow-premium {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    }
</style>
