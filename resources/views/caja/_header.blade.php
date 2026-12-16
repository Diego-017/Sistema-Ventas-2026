@php
  $empresa = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technnology');
  $authU = request()->attributes->get('authUser') ?: \App\Models\Usuario::find(session('user_id'));
  $esAdminH = $authU ? $authU->rol === 'admin' : (session('user.rol') === 'admin');
  $puedeMovH = $authU ? $authU->tieneAlgunPermiso(['caja_movimientos', 'caja_historial']) : false;
  $puedeHistH = $authU ? ($authU->tieneAlgunPermiso(['caja_historial', 'caja_cortes']) || $esAdminH) : false;
  $puedeExportH = $authU ? ($authU->tieneAlgunPermiso(['caja_cortes', 'caja_historial']) || $esAdminH) : false;
  $baseParams = array_filter([
      'sucursal' => $sucursalSeleccionada ?? null,
      'caja_id'  => $cajaActual->id ?? null,
  ], fn ($v) => $v !== null && $v !== '');
  $exportParams = array_filter(['caja_id' => $cajaActual->id ?? null]);
  $toolbarRoute = $toolbarAction ?? match ($tab ?? 'administrar') {
      'movimientos' => route('caja.movimientos'),
      'historial'   => route('caja.historial'),
      'realizar'    => route('caja.realizar_corte_form'),
      default       => route('caja.administrar_corte'),
  };
  $backHref = $backUrl ?? route('caja.administrar_corte', $baseParams);
@endphp
<div class="ca-topline">
  <span>{{ $empresa }}</span><span class="ca-sep">/</span><span>Cajas y Finanzas</span><span class="ca-sep">/</span><strong>{{ $crumbLabel ?? 'Administrar Corte' }}</strong>
</div>
<div class="ca-head">
  <div class="ca-head-left">
    <a href="{{ $backHref }}" class="ca-back"><i class="fa-solid fa-arrow-left"></i> {{ $backText ?? 'Volver al Panel' }}</a>
    <div class="ca-title-row">
      <span class="ca-title-icon"><i class="fa-solid {{ $titleIcon ?? 'fa-cash-register' }}"></i></span>
      <div>
        <h1 class="ca-title">{{ $title ?? 'Corte de Caja y Control de Turno' }}</h1>
        <p class="ca-subtitle">{{ $subtitle ?? 'Consulta tu apertura vigente, realiza cortes de caja (Caja, X, Z), movimientos y consulta el historial.' }}</p>
      </div>
    </div>
  </div>
  <div class="ca-head-actions">
    @if(!empty($showVistaApertura))
      <a href="{{ route('caja.administrar_corte', $baseParams) }}" class="ca-btn ca-btn-ghost"><i class="fa-solid fa-arrow-left"></i> Vista Apertura</a>
    @endif
    @if($puedeExportH)
      <a href="{{ route('caja.exportar_cortes', $exportParams) }}" class="ca-btn ca-btn-ghost"><i class="fa-solid fa-download"></i> Exportar Cortes CSV</a>
    @endif
  </div>
</div>

<form method="GET" action="{{ $toolbarRoute }}" id="caToolbarForm" class="ca-toolbar">
  @if(($tab ?? '') === 'historial' && request('tipo'))
    <input type="hidden" name="tipo" value="{{ request('tipo') }}">
  @endif
  <select name="sucursal" class="ca-select ca-select-suc" aria-label="Sucursal" onchange="caCambiarSucursal(this.form)">
    @foreach(($sucursales ?? []) as $s)
      <option value="{{ $s }}" @selected($s === ($sucursalSeleccionada ?? ''))>{{ $s }}</option>
    @endforeach
  </select>
  <select name="caja_id" class="ca-select ca-select-caja" aria-label="Caja" onchange="this.form.submit()">
    @foreach(($cajas ?? []) as $c)
      <option value="{{ $c->id }}" @selected($cajaActual && $c->id == $cajaActual->id)>{{ $c->codigo }} — {{ ucfirst($c->estado) }}</option>
    @endforeach
  </select>
  @if($cajaActual && $cajaActual->estado === 'abierta')
    <span class="ca-status is-open"><i class="fa-solid fa-circle-check"></i> Apertura Vigente · {{ $cajaActual->usuario->nombre ?? session('user.nombre', '') }}</span>
  @else
    <span class="ca-status is-closed"><i class="fa-solid fa-lock"></i> Caja cerrada · Sin apertura vigente</span>
  @endif
  <div class="ca-tabs">
    <a href="{{ route('caja.administrar_corte', $baseParams) }}" class="ca-tab {{ ($tab ?? '') === 'administrar' ? 'active' : '' }}">Administrar Corte</a>
    @if($puedeMovH)
      <a href="{{ route('caja.movimientos', $baseParams) }}" class="ca-tab {{ ($tab ?? '') === 'movimientos' ? 'active' : '' }}">Movimientos ({{ $movimientosCount ?? 0 }})</a>
    @endif
    @if($puedeHistH)
      <a href="{{ route('caja.historial', $baseParams) }}" class="ca-tab {{ ($tab ?? '') === 'historial' ? 'active' : '' }}">Historial de Cortes ({{ $cortesCount ?? 0 }})</a>
    @endif
  </div>
</form>
