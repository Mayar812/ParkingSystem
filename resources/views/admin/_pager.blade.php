{{-- Simple pager: "Showing 1–20 of 240" + Previous / Next --}}
@if ($paginator->total() > 0)
    <div class="pager">
        <span>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
        @if ($paginator->hasPages())
            <div class="links">
                @if ($paginator->onFirstPage())
                    <span class="btn btn-white btn-sm" aria-disabled="true" style="opacity:.45">Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-white btn-sm" rel="prev">Previous</a>
                @endif
                <span class="btn btn-sm" style="cursor:default">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-white btn-sm" rel="next">Next</a>
                @else
                    <span class="btn btn-white btn-sm" aria-disabled="true" style="opacity:.45">Next</span>
                @endif
            </div>
        @endif
    </div>
@endif
