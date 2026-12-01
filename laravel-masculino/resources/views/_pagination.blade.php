@if ($pag->hasPages())
<div class="pgw">
    <div class="pgi">{{ $pag->firstItem() }}–{{ $pag->lastItem() }} of {{ $pag->total() }}</div>
    <div class="pgl">
        @if ($pag->onFirstPage())
            <span class="off">← Prev</span>
        @else
            <a href="{{ $pag->previousPageUrl() }}#{{ $anchor }}">← Prev</a>
        @endif

        <span style="font-size:9px;color:var(--mut);padding:0 4px">{{ $pag->currentPage() }} / {{ $pag->lastPage() }}</span>

        @if ($pag->hasMorePages())
            <a href="{{ $pag->nextPageUrl() }}#{{ $anchor }}">Next →</a>
        @else
            <span class="off">Next →</span>
        @endif
    </div>
</div>
@endif
