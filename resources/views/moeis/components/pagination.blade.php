<div class="toolbar pagination">
@if($paginator->previousPageUrl())<a class="secondary" href="{{ $paginator->previousPageUrl() }}">← Sebelum</a>@endif
<span class="muted">Halaman {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
@if($paginator->nextPageUrl())<a class="secondary" href="{{ $paginator->nextPageUrl() }}">Seterusnya →</a>@endif
</div>
