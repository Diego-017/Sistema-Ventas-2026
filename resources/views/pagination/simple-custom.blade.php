@if ($paginator->hasPages())
  <div class="dt-pagination-wrap">
    <div class="dt-pagination-info">
      Página <strong>{{ $paginator->currentPage() }}</strong>
    </div>
    <nav class="dt-pagination-nav" aria-label="Navegación de páginas">
      <ul class="dt-pagination">
        @if ($paginator->onFirstPage())
          <li class="dt-page-item disabled" aria-disabled="true">
            <span class="dt-page-link">Anterior</span>
          </li>
        @else
          <li class="dt-page-item">
            <a class="dt-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
          </li>
        @endif

        @if ($paginator->hasMorePages())
          <li class="dt-page-item">
            <a class="dt-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
          </li>
        @else
          <li class="dt-page-item disabled" aria-disabled="true">
            <span class="dt-page-link">Siguiente</span>
          </li>
        @endif
      </ul>
    </nav>
  </div>
@endif
