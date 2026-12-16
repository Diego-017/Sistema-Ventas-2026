@extends('layouts.main')
@section('title', 'Historial de Cortes')

@section('content')
@include('caja._styles')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $empresa = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technnology');
  $baseParams = array_filter([
      'sucursal' => $sucursalSeleccionada ?? null,
      'caja_id'  => $cajaActual->id ?? null,
  ], fn ($v) => $v !== null && $v !== '');
  $todasCajas = $cajasTodas ?? collect();
@endphp

<div class="ca-wrap">
  @include('caja._header', [
      'crumbLabel' => 'Historial de Cortes',
      'backHref'   => route('caja.administrar_corte', $baseParams),
      'backText'   => 'Volver a Administrar Corte',
      'title'      => 'Historial de Cortes',
      'titleIcon'  => 'fa-solid fa-clock-rotate-left',
      'subtitle'   => 'Consulta todos los cortes de caja (Caja, X y Z) registrados, filtra por tipo o caja y descarga el reporte en CSV.',
  ])

  <div class="ca-card">
    <div class="ca-card-head ca-table-head" style="padding:15px 18px 12px;margin-bottom:0">
      <div>
        <h3><i class="fa-solid fa-clipboard-list ca-muted"></i> Cortes Registrados</h3>
        <p>Total: {{ $cortes->total() }} corte(s)</p>
      </div>
      <a href="{{ route('caja.exportar_cortes', array_filter(['tipo' => request('tipo'), 'caja_id' => request('caja_filtro')])) }}" class="ca-btn ca-btn-ghost ca-btn-sm"><i class="fa-solid fa-download"></i> Exportar CSV</a>
    </div>

    <form method="GET" action="{{ route('caja.historial') }}" class="ca-toolbar-filters">
      @if(!empty($baseParams['sucursal']))
        <input type="hidden" name="sucursal" value="{{ $baseParams['sucursal'] }}">
      @endif
      @if(!empty($baseParams['caja_id']))
        <input type="hidden" name="caja_id" value="{{ $baseParams['caja_id'] }}">
      @endif
      <div class="ca-field">
        <label>Tipo de corte</label>
        <select name="tipo" class="ca-input">
          <option value="">Todos los tipos</option>
          <option value="caja" @selected(request('tipo') === 'caja')>Corte Caja</option>
          <option value="x" @selected(request('tipo') === 'x')>Corte X</option>
          <option value="z" @selected(request('tipo') === 'z')>Corte Z</option>
        </select>
      </div>
      <div class="ca-field">
        <label>Caja</label>
        <select name="caja_filtro" class="ca-input">
          <option value="">Todas las cajas</option>
          @foreach($todasCajas as $c)
            <option value="{{ $c->id }}" @selected((int) request('caja_filtro') === (int) $c->id)>{{ $c->codigo }} — {{ $c->sucursal }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="ca-btn ca-btn-primary ca-btn-sm"><i class="fa-solid fa-filter"></i> Filtrar</button>
      @if(request()->filled('tipo') || request()->filled('caja_filtro'))
        <a href="{{ route('caja.historial', $baseParams) }}" class="ca-btn ca-btn-ghost ca-btn-sm">Limpiar</a>
      @endif
    </form>

    <div class="ca-table-wrap">
      <table class="ca-table">
        <thead>
          <tr>
            <th>Fecha / Folio</th>
            <th>Sucursal / Caja / Turno</th>
            <th>Cajero</th>
            <th class="ca-right">Total Ventas</th>
            <th class="ca-right">Esperado</th>
            <th class="ca-right">Efectivo Caja</th>
            <th class="ca-right">Diferencia</th>
            <th class="ca-right">Docs</th>
            <th class="ca-center">Comprobante</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cortes as $c)
            @php
              $cTotal = (float) $c->total_ventas;
              if ($cTotal <= 0) {
                  $cTotal = (float) $c->ventas_efectivo + (float) $c->ventas_tarjeta + (float) $c->ventas_transferencia + (float) $c->ventas_credito;
              }
              $cDiff = (float) $c->diferencia;
            @endphp
            <tr>
              <td>
                <div class="ca-strong">{{ $c->folio_formateado }} · {{ $c->tipo_label }}</div>
                <div class="ca-sub">{{ $c->created_at ? $c->created_at->format('Y-m-d H:i') : '—' }}</div>
              </td>
              <td>
                <div class="ca-strong">{{ $empresa }} · Matriz ({{ $c->sucursal ?: '—' }})</div>
                <div class="ca-sub">{{ $c->caja->codigo ?? ('Caja #' . $c->caja_id) }} · {{ $c->turno ?: '—' }}</div>
              </td>
              <td>{{ $c->usuario->nombre ?? '—' }}</td>
              <td class="ca-right ca-strong">${{ $fmt($cTotal) }}</td>
              <td class="ca-right">${{ $fmt($c->efectivo_esperado) }}</td>
              <td class="ca-right ca-strong">${{ $fmt($c->efectivo_contado) }}</td>
              <td class="ca-right ca-strong {{ $cDiff < 0 ? 'ca-red' : 'ca-green' }}">${{ $fmt($cDiff) }}</td>
              <td class="ca-right">{{ (int) ($c->total_documentos ?: 0) }}</td>
              <td class="ca-center">
                <a href="{{ route('caja.administrar_corte', array_filter(['sucursal' => $c->sucursal ?: null, 'caja_id' => $c->caja_id, 'ticket' => $c->id])) }}" class="ca-btn ca-btn-ghost ca-btn-xs"><i class="fa-regular fa-file-lines"></i> Ver Ticket</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="ca-center ca-muted" style="padding:26px 14px">No se encontraron cortes registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($cortes->hasPages())
      <div class="ca-pager">
        <span>Mostrando {{ $cortes->firstItem() }}–{{ $cortes->lastItem() }} de {{ $cortes->total() }}</span>
        <div class="ca-pager-links">
          @if($cortes->onFirstPage())
            <span class="is-disabled">← Anterior</span>
          @else
            <a href="{{ $cortes->previousPageUrl() }}">← Anterior</a>
          @endif
          @if($cortes->hasMorePages())
            <a href="{{ $cortes->nextPageUrl() }}">Siguiente →</a>
          @else
            <span class="is-disabled">Siguiente →</span>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>

@include('caja._ticket', ['ticket' => $ticket ?? null, 'ticketCloseUrl' => route('caja.historial', $baseParams)])

<script>
  function caCambiarSucursal(form) {
    if (!form) return;
    var cajaSel = form.querySelector('select[name="caja_id"]');
    if (cajaSel) cajaSel.disabled = true;
    form.submit();
  }
</script>
@endsection
