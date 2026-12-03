<div class="dt-pagination-wrap">
  <div class="dt-pagination-info">
    @if ($paginator->total() > 0)
      Mostrando registros del <strong>{{ number_format($paginator->firstItem() ?? 0) }}</strong> al <strong>{{ number_format($paginator->lastItem() ?? 0) }}</strong> de un total de <strong>{{ number_format($paginator->total()) }}</strong> registros
    @else
      Mostrando 0 registros
    @endif
  </div>

  @if ($paginator->hasPages())
    <nav class="dt-pagination-nav" aria-label="Navegación de páginas">
      <ul class="dt-pagination">
        {{-- Botón Anterior --}}
        @if ($paginator->onFirstPage())
          <li class="dt-page-item disabled" aria-disabled="true">
            <span class="dt-page-link">Anterior</span>
          </li>
        @else
          <li class="dt-page-item">
            <a class="dt-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
          </li>
        @endif

        {{-- Números de Página --}}
        @foreach ($elements as $element)
          {{-- Separador "..." --}}
          @if (is_string($element))
            <li class="dt-page-item disabled" aria-disabled="true">
              <span class="dt-page-link">{{ $element }}</span>
            </li>
          @endif

          {{-- Array de enlaces --}}
          @if (is_array($element))
            @foreach ($element as $page => $url)
              @if ($page == $paginator->currentPage())
                <li class="dt-page-item active" aria-current="page">
                  <span class="dt-page-link">{{ $page }}</span>
                </li>
              @else
                <li class="dt-page-item">
                  <a class="dt-page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
              @endif
            @endforeach
          @endif
        @endforeach

        {{-- Botón Siguiente --}}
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
  @endif
</div>
