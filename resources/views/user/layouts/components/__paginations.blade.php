@isset($paginator)
    @if ($paginator->hasPages())
        <nav aria-label="Page navigation" class="mt-3">
            {{ $paginator->withQueryString()->links('pagination::bootstrap-5') }}
        </nav>
    @endif
@endisset
