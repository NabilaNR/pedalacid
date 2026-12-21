@if ($paginator->hasPages())
<div class="pg">
  <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
  <nav aria-label="Pagination">
    @if ($paginator->onFirstPage())<span class="dis">←</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">←</a>@endif
    @foreach ($elements as $element)
      @if (is_string($element))<span class="dis">{{ $element }}</span>@endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())<span class="cur" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
        @endforeach
      @endif
    @endforeach
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">→</a>@else<span class="dis">→</span>@endif
  </nav>
</div>
@endif
