@if($paginator->hasPages())
    <nav class="report-pagination" aria-label="{{ $paginationLabel }}">
        <p>
            @if($paginator->count())
                Showing {{ number_format($paginator->firstItem()) }}–{{ number_format($paginator->lastItem()) }} of {{ number_format($paginator->total()) }}
            @else
                {{ number_format($paginator->total()) }} matching orders
            @endif
        </p>
        <div class="report-pagination-links">
            @if($paginator->currentPage() > $paginator->lastPage())
                <a class="report-button" href="{{ $paginator->url(1) }}" @click="markLoading($event)">First page</a>
            @else
                @if($paginator->onFirstPage())
                    <span class="report-button" aria-disabled="true">Previous</span>
                @else
                    <a class="report-button" href="{{ $paginator->previousPageUrl() }}" @click="markLoading($event)">Previous</a>
                @endif
                <p>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</p>
                @if($paginator->hasMorePages())
                    <a class="report-button" href="{{ $paginator->nextPageUrl() }}" @click="markLoading($event)">Next</a>
                @else
                    <span class="report-button" aria-disabled="true">Next</span>
                @endif
            @endif
        </div>
    </nav>
@endif
