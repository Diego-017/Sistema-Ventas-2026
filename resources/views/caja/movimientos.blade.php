@extends('layouts.main')
@section('title', 'Movimientos de Caja')

@section('content')
@include('caja._styles')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $authU = request()->attributes->get('authUser') ?: \App\Models\Usuario::find(session('user_id'));
  $puedeRegistrar = $authU ? $authU->tieneAlgunPermiso(['caja_movimientos']) : false;
  $baseParams = array_filter([
      'sucursal' => $sucursalSeleccionada ?? null,
      'caja_id'  => $cajaActual->id ?? ($caja->id ?? null),
  ], fn ($v) => $v !== null && $v !== '');
  $totalEntradas = 0; $totalSalidas = 0;
@endphp

<div class="ca-wrap">
  @include('caja._header', [
      'crumbLabel' => 'Movimientos de Caja',
      'backHref'   => route('caja.administrar_corte', $baseParams),
      'backText'   => 'Volver a Administrar Corte',
      'title'      => 'Movimientos de Caja',
      'titleIcon'  => 'fa-solid fa-arrow-right-arrow-left',
      'subtitle'   => 'Entradas de sencillo, egresos y retiros parciales registrados durante las aperturas de caja.',
  ])

  @if(!$caja)
    <div class="ca-alert ca-alert-amber">
      <i class="fa-solid fa-triangle-exclamation"></i>
      <div>No hay ninguna caja abierta en este momento. Puedes consultar el historial, pero para registrar nuevos movimientos primero debes <a href="{{ route('caja.administrar_corte') }}">abrir una caja</a>.</div>
    </div>
  @endif

  <div class="ca-card">
    <div class="ca-card-head ca-table-head" style="padding:15px 18px 12px;margin-bottom:0;flex-wrap:wrap">
      <div>
        <h3><i class="fa-solid fa-list-ul ca-muted"></i> Movimientos Registrados</h3>
        <p>Total: {{ $movimientos->total() }} movimiento(s)</p>
      </div>
      @if($caja && $puedeRegistrar)
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button type="button" class="ca-btn ca-btn-green ca-btn-sm" onclick="abrirModalMovimiento('ingreso')"><i class="fa-solid fa-plus"></i> Ingreso a caja</button>
          <button type="button" class="ca-btn ca-btn-red ca-btn-sm" onclick="abrirModalMovimiento('egreso')"><i class="fa-solid fa-minus"></i> Salida de caja</button>
        </div>
      @endif
    </div>

    <form method="GET" action="{{ route('caja.movimientos') }}" class="ca-toolbar-filters">
      @if(!empty($baseParams['sucursal']))
        <input type="hidden" name="sucursal" value="{{ $baseParams['sucursal'] }}">
      @endif
      @if(!empty($baseParams['caja_id']))
        <input type="hidden" name="caja_id" value="{{ $baseParams['caja_id'] }}">
      @endif
      <div class="ca-field">
        <label>Buscar concepto</label>
        <input type="search" name="buscar" value="{{ request('buscar') }}" class="ca-input" placeholder="Buscar por concepto..." style="min-width:220px">
      </div>
      <div class="ca-field">
        <label>Desde</label>
        <input type="date" name="desde" value="{{ request('desde') }}" class="ca-input">
      </div>
      <div class="ca-field">
        <label>Hasta</label>
        <input type="date" name="hasta" value="{{ request('hasta') }}" class="ca-input">
      </div>
      <button type="submit" class="ca-btn ca-btn-primary ca-btn-sm"><i class="fa-solid fa-filter"></i> Filtrar</button>
      @if(request()->filled('buscar') || request()->filled('desde') || request()->filled('hasta'))
        <a href="{{ route('caja.movimientos', $baseParams) }}" class="ca-btn ca-btn-ghost ca-btn-sm">Limpiar</a>
      @endif
    </form>

    <div class="ca-table-wrap">
      <table class="ca-table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Caja</th>
            <th>Tipo</th>
            <th>Concepto</th>
            <th>Usuario</th>
            <th class="ca-right">Monto</th>
            <th class="ca-center">Acción</th>
          </tr>
        </thead>
        <tbody>
          @forelse($movimientos as $mv)
            @php
              $esEntrada = $mv->tipo === 'ingreso';
              $tipoLbl = ['ingreso' => 'Ingreso', 'egreso' => 'Egreso', 'retiro' => 'Retiro'][$mv->tipo] ?? ucfirst($mv->tipo);
              if ($esEntrada) { $totalEntradas += (float) $mv->monto; } else { $totalSalidas += (float) $mv->monto; }
            @endphp
            <tr>
              <td>
                <div class="ca-strong">{{ $mv->created_at ? $mv->created_at->format('d/m/Y H:i') : '—' }}</div>
              </td>
              <td>{{ $mv->caja->codigo ?? ('Caja #' . $mv->caja_id) }}</td>
              <td><span class="ca-badge {{ $esEntrada ? 'ca-badge-green' : 'ca-badge-red' }}">{{ $tipoLbl }}</span></td>
              <td>{{ $mv->concepto }}</td>
              <td>{{ $mv->usuario->nombre ?? '—' }}</td>
              <td class="ca-right ca-strong {{ $esEntrada ? 'ca-green' : 'ca-red' }}">{{ $esEntrada ? '+' : '-' }}${{ $fmt($mv->monto) }}</td>
              <td class="ca-center">
                <form method="POST" action="{{ route('caja.movimientos.eliminar', $mv->id) }}" onsubmit="return confirm('¿Eliminar este movimiento?')" style="margin:0">
                  @csrf @method('DELETE')
                  <button type="submit" class="ca-btn ca-btn-ghost ca-btn-xs" title="Eliminar movimiento"><i class="fa-regular fa-trash-can"></i> Eliminar</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="ca-center ca-muted" style="padding:26px 14px">No se encontraron movimientos registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($movimientos->hasPages())
      <div class="ca-pager">
        <span>Mostrando {{ $movimientos->firstItem() }}–{{ $movimientos->lastItem() }} de {{ $movimientos->total() }}</span>
        <div class="ca-pager-links">
          @if($movimientos->onFirstPage())
            <span class="is-disabled">← Anterior</span>
          @else
            <a href="{{ $movimientos->previousPageUrl() }}">← Anterior</a>
          @endif
          @if($movimientos->hasMorePages())
            <a href="{{ $movimientos->nextPageUrl() }}">Siguiente →</a>
          @else
            <span class="is-disabled">Siguiente →</span>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>

@if($caja && $puedeRegistrar)
<div id="movModal" class="ca-modal-backdrop" style="display:none" role="dialog" aria-modal="true">
  <div class="ca-dialog ca-dialog-sm">
    <div class="ca-dialog-head">
      <h3>Registrar Movimiento de Caja</h3>
      <button type="button" class="ca-dialog-close" onclick="cerrarModalMovimiento()">&times;</button>
    </div>
    <form method="POST" action="{{ route('caja.gasto') }}" id="movForm" novalidate>
      @csrf
      <div class="ca-dialog-body">
        <div class="ca-field">
          <label for="movTipo">Tipo de Movimiento *</label>
          <select name="tipo" id="movTipo" class="ca-input">
            <option value="ingreso">Ingreso a caja</option>
            <option value="egreso">Egreso / Gasto</option>
            <option value="retiro">Retiro parcial</option>
          </select>
        </div>
        <div class="ca-field">
          <label for="movConcepto">Concepto *</label>
          <input type="text" name="concepto" id="movConcepto" class="ca-input" maxlength="200" placeholder="Ej: Pago de proveedor" autocomplete="off">
        </div>
        <div class="ca-field" style="margin-bottom:0">
          <label for="movMonto">Monto ($) *</label>
          <input type="number" name="monto" id="movMonto" class="ca-input" step="0.01" min="0.01" placeholder="0.00" inputmode="decimal" autocomplete="off">
        </div>
      </div>
      <div class="ca-dialog-foot">
        <button type="button" class="ca-btn ca-btn-ghost" onclick="cerrarModalMovimiento()">Cancelar</button>
        <button type="submit" class="ca-btn ca-btn-primary"><i class="fa-solid fa-check"></i> Guardar Movimiento</button>
      </div>
    </form>
  </div>
</div>
@endif

<script>
  function caCambiarSucursal(form) {
    if (!form) return;
    var cajaSel = form.querySelector('select[name="caja_id"]');
    if (cajaSel) cajaSel.disabled = true;
    form.submit();
  }
  function abrirModalMovimiento(tipo) {
    var m = document.getElementById('movModal');
    if (!m) return;
    m.style.display = 'flex';
    var sel = document.getElementById('movTipo');
    if (sel && tipo) sel.value = tipo;
    var c = document.getElementById('movConcepto');
    if (c) setTimeout(function () { c.focus(); }, 60);
  }
  function cerrarModalMovimiento() {
    var m = document.getElementById('movModal');
    if (m) m.style.display = 'none';
  }
  (function () {
    var m = document.getElementById('movModal');
    if (!m) return;
    m.addEventListener('click', function (e) { if (e.target === m) cerrarModalMovimiento(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && m.style.display !== 'none') cerrarModalMovimiento(); });
    var f = document.getElementById('movForm');
    if (f) f.addEventListener('submit', function (e) {
      var concepto = document.getElementById('movConcepto').value.trim();
      var monto = parseFloat(document.getElementById('movMonto').value);
      if (!concepto || isNaN(monto) || monto <= 0) {
        e.preventDefault();
        if (window.caToast) window.caToast('Completa concepto y un monto mayor a 0.', 'error');
        else alert('Completa concepto y un monto mayor a 0.');
      }
    });
  })();
</script>
@endsection
