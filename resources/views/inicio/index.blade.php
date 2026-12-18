@extends('layouts.main')
@section('title', (session('user.rol') ?? (is_array(session('user')) ? (session('user')['rol'] ?? '') : (session('user')->rol ?? ''))) === 'admin' ? 'Panel de Administración' : 'Panel de Ventas')

@section('content')
@php
  $esAdmin = (session('user.rol') ?? (is_array(session('user')) ? (session('user')['rol'] ?? '') : (session('user')->rol ?? ''))) === 'admin';
  $maxMetodo = max(1, collect($metodosPago)->max('total'));
@endphp

<style>
.dash-banner-caja {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  padding: 12px 18px;
  border-radius: 10px;
  border: 1px solid #f59e0b;
  background: #fffbeb;
  color: #92400e;
  margin-bottom: 18px;
}
html.dark-mode .dash-banner-caja, body.dark-mode .dash-banner-caja {
  background: rgba(245, 158, 11, 0.12);
  border-color: rgba(245, 158, 11, 0.45);
  color: #fcd34d;
}
.dash-period-group {
  display: inline-flex;
  background: #f1f5f9;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  padding: 3px;
  gap: 2px;
}
html.dark-mode .dash-period-group, body.dark-mode .dash-period-group {
  background: #151822;
  border-color: #2c3244;
}
.dash-period-btn {
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 0.82rem;
  font-weight: 700;
  color: #475569;
  text-decoration: none !important;
  transition: .15s;
}
html.dark-mode .dash-period-btn, body.dark-mode .dash-period-btn {
  color: #94a3b8;
}
.dash-period-btn.active {
  background: #0f172a;
  color: #ffffff !important;
}
html.dark-mode .dash-period-btn.active, body.dark-mode .dash-period-btn.active {
  background: #2563eb;
  color: #ffffff !important;
}

.dash-kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 20px;
}
@media (max-width: 1100px) { .dash-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .dash-kpi-grid { grid-template-columns: 1fr; } }

.dash-kpi-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 16px 18px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
html.dark-mode .dash-kpi-card, body.dark-mode .dash-kpi-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.dash-kpi-card.alert-card {
  border-color: #fecaca;
  background: #fffafa;
}
html.dark-mode .dash-kpi-card.alert-card, body.dark-mode .dash-kpi-card.alert-card {
  border-color: rgba(239, 68, 68, 0.4);
  background: rgba(239, 68, 68, 0.06);
}
.dash-kpi-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.82rem;
  color: #64748b;
  font-weight: 700;
  margin-bottom: 8px;
}
.dash-kpi-val {
  font-size: 1.75rem;
  font-weight: 900;
  color: #0f172a;
  line-height: 1.15;
  margin-bottom: 8px;
}
html.dark-mode .dash-kpi-val, body.dark-mode .dash-kpi-val {
  color: #f8fafc;
}
.dash-kpi-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.78rem;
  color: #64748b;
}

.dash-main-grid {
  display: grid;
  grid-template-columns: 1.65fr 1fr;
  gap: 18px;
  margin-bottom: 20px;
}
.dash-second-grid {
  display: grid;
  grid-template-columns: 1.35fr 1fr;
  gap: 18px;
  margin-bottom: 20px;
}
@media (max-width: 1024px) {
  .dash-main-grid, .dash-second-grid { grid-template-columns: 1fr; }
}

.dash-panel {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 18px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
html.dark-mode .dash-panel, body.dark-mode .dash-panel {
  background: #1a1e29;
  border-color: #2c3244;
}
.dash-panel-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 14px;
}
.dash-panel-title {
  font-size: 1rem;
  font-weight: 800;
  color: #0f172a;
  margin: 0;
}
html.dark-mode .dash-panel-title, body.dark-mode .dash-panel-title {
  color: #f1f5f9;
}
.dash-panel-sub {
  font-size: 0.78rem;
  color: #64748b;
  margin-top: 2px;
}

.dash-tab-group {
  display: inline-flex;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  border-radius: 7px;
  padding: 2px;
  gap: 2px;
}
html.dark-mode .dash-tab-group, body.dark-mode .dash-tab-group {
  background: #12141c;
  border-color: #2c3244;
}
.dash-tab-btn {
  border: none;
  background: transparent;
  padding: 4px 10px;
  border-radius: 5px;
  font-size: 0.78rem;
  font-weight: 700;
  color: #64748b;
  cursor: pointer;
}
.dash-tab-btn.active {
  background: #ffffff;
  color: #0f172a;
  box-shadow: 0 1px 2px rgba(0,0,0,0.08);
}
html.dark-mode .dash-tab-btn.active, body.dark-mode .dash-tab-btn.active {
  background: #2563eb;
  color: #ffffff;
}

.pay-bar-row { margin-bottom: 11px; }
.pay-bar-row:last-child { margin-bottom: 0; }
.pay-bar-head {
  display: flex;
  justify-content: space-between;
  font-size: 0.82rem;
  margin-bottom: 4px;
}
.pay-bar-track {
  height: 7px;
  border-radius: 99px;
  background: #e2e8f0;
  overflow: hidden;
}
html.dark-mode .pay-bar-track, body.dark-mode .pay-bar-track {
  background: #282d3c;
}
.pay-bar-fill {
  height: 100%;
  border-radius: 99px;
  background: #2563eb;
}

.caja-live-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid #f1f5f9;
}
html.dark-mode .caja-live-item, body.dark-mode .caja-live-item {
  border-color: #282d3c;
}
.caja-live-item:last-child { border-bottom: none; padding-bottom: 0; }
</style>

{{-- Banner de alerta si no hay caja abierta (Imagen 3) --}}
@if(!$caja)
  <div class="dash-banner-caja">
    <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem">
      <i class="fa-solid fa-triangle-exclamation" style="font-size:1.1rem"></i>
      <div>
        <strong>No hay caja abierta en este turno.</strong> Realiza la apertura para habilitar cobros en el POS.
      </div>
    </div>
    <a href="{{ route('caja.form_apertura') }}" class="btn btn-sm" style="background:#d97706; color:#ffffff; font-weight:800; border:none; padding:7px 16px; border-radius:7px">
      Realizar Apertura
    </a>
  </div>
@endif

{{-- Encabezado Principal --}}
<div class="page-header" style="margin-bottom: 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
  <div>
    <h1 style="color: #38bdf8; font-size: 1.75rem; font-weight: 800; margin:0">
      {{ $esAdmin ? 'Panel de Administración' : 'Panel de Ventas' }}
    </h1>
    <p class="page-sub" style="color: #94a3b8; margin-top:4px">
      Bienvenido, {{ session('user.nombre') }} — {{ now()->translatedFormat('l, d \\de F Y') }}
    </p>
  </div>

  <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap">
    @if($esAdmin)
      <div class="dash-period-group">
        <a href="{{ route('dashboard', ['periodo' => 'hoy']) }}" class="dash-period-btn {{ $periodo === 'hoy' ? 'active' : '' }}">Hoy</a>
        <a href="{{ route('dashboard', ['periodo' => '7d']) }}" class="dash-period-btn {{ $periodo === '7d' ? 'active' : '' }}">7 días</a>
        <a href="{{ route('dashboard', ['periodo' => 'mes']) }}" class="dash-period-btn {{ $periodo === 'mes' ? 'active' : '' }}">Este mes</a>
      </div>

      <a href="{{ route('dashboard.contenido') }}" class="btn btn-secondary" style="display:flex; align-items:center; gap:6px; font-weight:700">
        <i class="fa-solid fa-folder-open" style="color:#eab308"></i> Contenido del Sistema
      </a>

      <a href="{{ route('reportes.index') }}" class="btn btn-primary" style="display:flex; align-items:center; gap:6px; font-weight:700">
        <i class="fa-solid fa-chart-pie"></i> Ver Reportes y Estadísticas
      </a>
    @endif

    <a href="{{ route('ventas.nueva') }}" class="btn btn-success" style="display:flex; align-items:center; gap:6px; font-weight:800; background:#2563eb; border:none">
      <i class="fa-solid fa-cart-plus"></i> Nueva Venta <span style="opacity:0.8; font-size:0.75rem">F2</span>
    </a>

    <span class="date-badge" style="background:#282d3c; color:#38bdf8; border:1px solid #363d50; padding:6px 12px; border-radius:6px; font-weight:700">
      <i class="fa-regular fa-clock" style="margin-right:4px"></i> {{ now()->format('H:i:s') }}
    </span>
  </div>
</div>

{{-- ── 6 GRANDES BLOQUES DE ACCESO RÁPIDO (Imagen 2 — Se mantiene dentro del inicio) ── --}}
<div class="enterprise-tiles-grid" style="margin-bottom: 22px">
  <a href="{{ route('ventas.nueva') }}" class="ent-tile tile-orange">
    <div class="ent-tile-title">Venta</div>
    <div class="ent-tile-sub">POS</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-cart-shopping"></i></span>
  </a>

  <a href="{{ route('clientes.index') }}" class="ent-tile tile-green">
    <div class="ent-tile-title">Clientes</div>
    <div class="ent-tile-sub">Administración</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-users"></i></span>
  </a>

  <a href="{{ route('productos.index') }}" class="ent-tile tile-cyan">
    <div class="ent-tile-title">Productos</div>
    <div class="ent-tile-sub">Administración</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-box-open"></i></span>
  </a>

  <a href="{{ route('creditos.index') }}" class="ent-tile tile-dark">
    <div class="ent-tile-title">Creditos</div>
    <div class="ent-tile-sub">Administración</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-credit-card"></i></span>
  </a>

  <a href="{{ route('inventario.stock') }}" class="ent-tile tile-slate">
    <div class="ent-tile-title">Stock</div>
    <div class="ent-tile-sub">Consultar</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
  </a>

  <a href="{{ route('caja.administrar_corte') }}" class="ent-tile tile-red">
    <div class="ent-tile-title">Corte Caja</div>
    <div class="ent-tile-sub">Administración</div>
    <span class="ent-tile-icon"><i class="fa-solid fa-cash-register"></i></span>
  </a>
</div>

{{-- EXCLUSIVO PARA ADMINISTRADOR: Panel optimizado estilo Imágenes 3 y 4 con datos reales --}}
@if($esAdmin)

{{-- 1. FILA DE 4 KPIs REALES --}}
<div class="dash-kpi-grid">
  {{-- Ventas --}}
  <div class="dash-kpi-card">
    <div class="dash-kpi-top">
      <span>Ventas ({{ $periodoLabel }})</span>
      <span style="font-weight:800; color:{{ $variacionVentas >= 0 ? '#10b981' : '#ef4444' }}">
        {{ $variacionVentas >= 0 ? '↗ +' : '↘ ' }}{{ $variacionVentas }}%
      </span>
    </div>
    <div class="dash-kpi-val">${{ number_format($ventasPeriodo, 2) }}</div>
    <div class="dash-kpi-foot">
      <span>{{ $cantVentasPeriodo }} ventas</span>
      <span>Ticket prom: ${{ number_format($ticketPromedio, 2) }}</span>
    </div>
  </div>

  {{-- Margen Estimado --}}
  <div class="dash-kpi-card">
    <div class="dash-kpi-top">
      <span>Margen Estimado</span>
      <span style="font-weight:800; color:#10b981">{{ $rentabilidadPct }}% rentab.</span>
    </div>
    <div class="dash-kpi-val">${{ number_format($margenPeriodo, 2) }}</div>
    <div class="dash-kpi-foot">
      <span>Utilidad bruta estimada del período</span>
    </div>
  </div>

  {{-- Compras del Período y Por Cobrar --}}
  <div class="dash-kpi-card">
    <div class="dash-kpi-top">
      <span>Compras del Período</span>
      <span style="font-weight:800; color:#2563eb">Por cobrar: ${{ number_format($saldoPorCobrar, 2) }}</span>
    </div>
    <div class="dash-kpi-val">${{ number_format($comprasPeriodo, 2) }}</div>
    <div class="dash-kpi-foot">
      <span>{{ $cantComprasPeriodo }} {{ $cantComprasPeriodo === 1 ? 'orden' : 'órdenes' }}</span>
      <span>{{ $creditosActivos }} créditos activos</span>
    </div>
  </div>

  {{-- Atención Requerida --}}
  <div class="dash-kpi-card {{ $atencionTotal > 0 ? 'alert-card' : '' }}">
    <div class="dash-kpi-top">
      <span>Atención Requerida</span>
      <a href="{{ route('inventario.stock') }}" style="font-size:0.76rem; color:#2563eb; text-decoration:none; font-weight:700">Revisar →</a>
    </div>
    <div class="dash-kpi-val" style="color:{{ $atencionTotal > 0 ? '#ef4444' : '#10b981' }}">{{ $atencionTotal }}</div>
    <div class="dash-kpi-foot">
      <span>{{ $stockBajo->count() }} stock bajo · {{ $descuadresRecientes->count() }} descuadres · {{ $cotizacionesVigentes }} cotiz.</span>
    </div>
  </div>
</div>

{{-- 2. GRÁFICA RENDIMIENTO FINANCIERO + MÉTODOS DE PAGO + CAJAS EN VIVO --}}
<div class="dash-main-grid">
  {{-- Izquierda: Rendimiento Financiero --}}
  <div class="dash-panel" style="display:flex; flex-direction:column; justify-content:space-between">
    <div class="dash-panel-head">
      <div>
        <h3 class="dash-panel-title">Rendimiento Financiero</h3>
        <div class="dash-panel-sub">
          {{ $periodo === 'hoy' ? 'Flujo horario de hoy' : 'Flujo diario (' . $periodoLabel . ')' }}
        </div>
      </div>
      <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap">
        <div class="dash-tab-group">
          <button type="button" class="dash-tab-btn active" onclick="switchChartMode('comparativa', this)">Ventas vs. Compras</button>
          <button type="button" class="dash-tab-btn" onclick="switchChartMode('margen', this)">Margen Neto</button>
        </div>
        <a href="{{ route('reportes.index') }}" style="font-size:0.8rem; font-weight:700; color:#2563eb; text-decoration:none">
          Analítica <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:0.7rem"></i>
        </a>
      </div>
    </div>

    <div style="position:relative; height:270px; width:100%">
      <canvas id="chartRendimiento"></canvas>
    </div>
  </div>

  {{-- Derecha: Métodos de Pago + Cajas y Turnos en Vivo --}}
  <div style="display:flex; flex-direction:column; gap:18px">
    {{-- Ingresos por Método de Pago --}}
    <div class="dash-panel">
      <div class="dash-panel-head" style="margin-bottom:12px">
        <h3 class="dash-panel-title">Ingresos por Método de Pago</h3>
        <i class="fa-regular fa-credit-card" style="color:#94a3b8"></i>
      </div>
      @foreach($metodosPago as $m)
        @php $pct = $m['total'] > 0 ? round(($m['total'] / $maxMetodo) * 100) : 0; @endphp
        <div class="pay-bar-row">
          <div class="pay-bar-head">
            <span><strong>{{ $m['label'] }}</strong> <span style="color:#94a3b8">({{ $m['cantidad'] }})</span></span>
            <strong>${{ number_format($m['total'], 2) }}</strong>
          </div>
          <div class="pay-bar-track">
            <div class="pay-bar-fill" style="width:{{ $pct }}%"></div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Cajas y Turnos en Vivo --}}
    <div class="dash-panel" style="flex:1">
      <div class="dash-panel-head" style="margin-bottom:10px">
        <h3 class="dash-panel-title">Cajas y Turnos en Vivo</h3>
        <a href="{{ route('caja.administrar_corte') }}" style="font-size:0.78rem; font-weight:700; color:#2563eb; text-decoration:none">Ver todas</a>
      </div>
      @forelse($cajasVivo as $cj)
        @php
          $ultimoCorte = $cj->cortes->first();
          $tieneDescuadre = $ultimoCorte && abs($ultimoCorte->diferencia) > 0.01 && $cj->estado === 'cerrada';
        @endphp
        <div class="caja-live-item">
          <div>
            <div style="font-weight:800; font-size:0.88rem">{{ $cj->nombre }}</div>
            <div style="font-size:0.75rem; color:#64748b">
              {{ $cj->usuario->nombre ?? 'Sin asignar' }}
              @if($cj->estado === 'abierta' && $cj->abierta_at)
                · Abierta {{ \Carbon\Carbon::parse($cj->abierta_at)->format('d/m H:i') }}
              @elseif($cj->cerrada_at)
                · Cierre {{ \Carbon\Carbon::parse($cj->cerrada_at)->format('d/m H:i') }}
              @endif
            </div>
          </div>
          <div style="text-align:right">
            @if($cj->estado === 'abierta')
              <span class="badge badge-success" style="font-size:0.72rem">Abierta</span>
              <div><a href="{{ route('caja.administrar_corte', ['caja_id' => $cj->id]) }}" style="font-size:0.76rem; font-weight:700; color:#2563eb; text-decoration:none">Ver Corte →</a></div>
            @elseif($tieneDescuadre)
              <span style="font-size:0.82rem; font-weight:800; color:#ef4444">${{ number_format($ultimoCorte->diferencia, 2) }}</span>
              <div><a href="{{ route('caja.administrar_corte', ['caja_id' => $cj->id]) }}" style="font-size:0.76rem; font-weight:700; color:#ef4444; text-decoration:none">Conciliar →</a></div>
            @else
              <span style="font-size:0.76rem; color:#64748b"><i class="fa-regular fa-clock"></i> Cerrada</span>
              <div><a href="{{ route('caja.form_apertura', ['caja_id' => $cj->id]) }}" style="font-size:0.76rem; font-weight:700; color:#2563eb; text-decoration:none">Abrir →</a></div>
            @endif
          </div>
        </div>
      @empty
        <div style="color:#94a3b8; font-size:0.85rem; padding:1rem 0; text-align:center">No hay cajas registradas.</div>
      @endforelse
    </div>
  </div>
</div>

{{-- 3. ÚLTIMAS VENTAS + MÁS VENDIDOS / STOCK BAJO --}}
<div class="dash-second-grid">
  {{-- Últimas Ventas --}}
  <div class="dash-panel">
    <div class="dash-panel-head">
      <div>
        <h3 class="dash-panel-title">Últimas Ventas</h3>
        <div class="dash-panel-sub">Transacciones completadas recientes</div>
      </div>
      <div style="display:flex; align-items:center; gap:8px">
        <input type="search" id="filtroUltimasVentas" placeholder="Filtrar folio o cliente..." class="form-control" style="height:32px; font-size:0.8rem; width:180px">
        <a href="{{ route('ventas.index') }}" class="btn btn-sm btn-secondary" style="font-weight:700">Ver todas</a>
      </div>
    </div>
    <div style="overflow-x:auto">
      <table class="table" id="tablaUltimasVentas" style="margin:0; font-size:0.84rem">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Fecha y hora</th>
            <th>Cliente</th>
            <th>Pago</th>
            <th style="text-align:right">Total</th>
          </tr>
        </thead>
        <tbody>
          @forelse($ultimasVentas as $v)
          <tr>
            <td>
              <a href="{{ route('ventas.pdf', $v->id) }}" target="_blank" style="font-family:monospace; font-weight:700; color:#2563eb; text-decoration:none" title="Abrir PDF DTE">
                {{ $v->codigo }}
              </a>
            </td>
            <td style="color:#64748b">{{ $v->created_at->format('d/m · H:i') }}</td>
            <td><strong>{{ $v->cliente->nombre ?? 'Público General' }}</strong></td>
            <td>{{ ucfirst($v->metodo_pago) }}</td>
            <td style="text-align:right; font-weight:800; color:#10b981">${{ number_format($v->total, 2) }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted" style="padding:1.5rem">Sin ventas registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Más Vendidos / Stock Bajo --}}
  <div class="dash-panel">
    <div class="dash-panel-head">
      <div class="dash-tab-group">
        <button type="button" class="dash-tab-btn active" onclick="switchProdTab('vendidos', this)">Más Vendidos</button>
        <button type="button" class="dash-tab-btn" onclick="switchProdTab('stock', this)">Stock Bajo ({{ $stockBajo->count() }})</button>
      </div>
      <a href="{{ route('compras.crear') }}" class="btn btn-sm btn-primary" style="font-weight:800; background:#0f172a; border:none">
        <i class="fa-solid fa-plus"></i> Compra
      </a>
    </div>

    {{-- Tab Más Vendidos --}}
    <div id="tabProdVendidos">
      @forelse($topProductos as $idx => $tp)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px solid rgba(148,163,184,0.15)">
          <div style="display:flex; align-items:center; gap:10px">
            <span style="font-family:monospace; font-size:0.78rem; color:#94a3b8; font-weight:700">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <div>
              <div style="font-weight:700; font-size:0.86rem">{{ $tp->nombre_producto }}</div>
              <div style="font-size:0.74rem; color:#64748b">{{ $tp->categoria }} · {{ $tp->total_vendido }} uds · Stock: {{ $tp->stock_actual }}</div>
            </div>
          </div>
          <strong style="font-size:0.88rem">${{ number_format($tp->ingresos, 2) }}</strong>
        </div>
      @empty
        <div style="text-align:center; color:#94a3b8; padding:2rem 1rem; font-size:0.85rem">Sin ventas de productos en este período.</div>
      @endforelse
    </div>

    {{-- Tab Stock Bajo --}}
    <div id="tabProdStock" style="display:none">
      @forelse($stockBajo->take(5) as $sb)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px solid rgba(148,163,184,0.15)">
          <div>
            <div style="font-weight:700; font-size:0.86rem">{{ $sb->nombre }}</div>
            <div style="font-size:0.74rem; color:#64748b">{{ $sb->categoria->nombre ?? 'General' }} · Mínimo: {{ $sb->stock_minimo }}</div>
          </div>
          <span class="badge badge-danger" style="font-weight:800">Stock: {{ $sb->stock }}</span>
        </div>
      @empty
        <div style="text-align:center; color:#10b981; padding:2rem 1rem; font-size:0.85rem">
          <i class="fa-solid fa-circle-check" style="margin-right:4px"></i> Todo el inventario tiene stock óptimo.
        </div>
      @endforelse
    </div>
  </div>
</div>

{{-- 4. SUPERVISIÓN DE ACTIVIDAD RECIENTE (Imagen 4) --}}
<div class="dash-panel">
  <div class="dash-panel-head">
    <div>
      <h3 class="dash-panel-title">Supervisión de Actividad Reciente</h3>
      <div class="dash-panel-sub">Auditoría cronológica de cajas, ventas y movimientos administrativos</div>
    </div>
    <div class="dash-tab-group">
      <button type="button" class="dash-tab-btn active" onclick="filtrarActividad('todos', this)">Todos</button>
      <button type="button" class="dash-tab-btn" onclick="filtrarActividad('cortes', this)">Cortes Caja</button>
      <button type="button" class="dash-tab-btn" onclick="filtrarActividad('movimientos', this)">Movimientos</button>
      <button type="button" class="dash-tab-btn" onclick="filtrarActividad('ventas', this)">Ventas</button>
    </div>
  </div>

  <div style="overflow-x:auto">
    <table class="table" id="tablaSupervision" style="margin:0; font-size:0.84rem">
      <thead>
        <tr>
          <th>Fecha y hora</th>
          <th>Usuario</th>
          <th>Módulo</th>
          <th>Acción</th>
          <th>Detalle</th>
          <th style="text-align:right">Monto</th>
        </tr>
      </thead>
      <tbody>
        @forelse($actividadesSupervision as $act)
        <tr data-filtro="{{ $act['filtro'] }}">
          <td style="color:#64748b; white-space:nowrap">{{ $act['fecha'] ? \Carbon\Carbon::parse($act['fecha'])->format('d/m · H:i:s') : '—' }}</td>
          <td><strong>{{ $act['usuario'] }}</strong></td>
          <td><span class="badge badge-secondary">{{ $act['modulo'] }}</span></td>
          <td>{{ $act['accion'] }}</td>
          <td style="color:{{ $act['tipo'] === 'negativo' ? '#ef4444' : '#64748b' }}">{{ $act['detalle'] }}</td>
          <td style="text-align:right; font-weight:800; color:{{ $act['tipo'] === 'positivo' ? '#10b981' : ($act['tipo'] === 'negativo' ? '#ef4444' : '#94a3b8') }}">
            {{ $act['monto'] < 0 ? '-$' . number_format(abs($act['monto']), 2) : '$' . number_format($act['monto'], 2) }}
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted" style="padding:1.5rem">Sin actividad reciente registrada.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($descuadresRecientes->count() > 0)
    <div style="margin-top:12px; padding-top:10px; border-top:1px solid rgba(239,68,68,0.2); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; font-size:0.82rem; color:#ef4444">
      <span>Hay {{ $descuadresRecientes->count() }} corte(s) con descuadre reciente pendiente de conciliación.</span>
      <a href="{{ route('caja.historial') }}" style="font-weight:800; color:#ef4444; text-decoration:none">Auditar y conciliar →</a>
    </div>
  @endif
</div>

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}?v={{ @filemtime(public_path('vendor/chartjs/chart.umd.min.js')) ?: time() }}"></script>
<script>
const labelsChart  = @json($chartLabels);
const ventasChart  = @json($chartVentas);
const comprasChart = @json($chartCompras);
const margenChart  = @json($chartMargen);

let chartInst = null;
function renderChart(mode) {
  const ctx = document.getElementById('chartRendimiento').getContext('2d');
  if (chartInst) chartInst.destroy();

  const isDark = document.documentElement.classList.contains('dark-mode');
  const gridColor = isDark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.06)';
  const tickColor = isDark ? '#94a3b8' : '#64748b';

  const datasets = mode === 'comparativa'
    ? [
        { label: 'Ventas ($)', data: ventasChart, backgroundColor: '#2563eb', borderRadius: 5, barPercentage: 0.55 },
        { label: 'Compras ($)', data: comprasChart, backgroundColor: '#cbd5e1', borderRadius: 5, barPercentage: 0.55 }
      ]
    : [
        { label: 'Margen Neto ($)', data: margenChart, backgroundColor: '#10b981', borderRadius: 5, barPercentage: 0.45 }
      ];

  chartInst = new Chart(ctx, {
    type: 'bar',
    data: { labels: labelsChart, datasets: datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { labels: { color: tickColor, font: { weight: 'bold', size: 11 } } }
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: tickColor, font: { size: 11 } } },
        y: {
          beginAtZero: true,
          grid: { color: gridColor },
          ticks: {
            color: tickColor,
            font: { size: 11 },
            callback: v => '$' + v
          }
        }
      }
    }
  });
}

function switchChartMode(mode, btn) {
  btn.closest('.dash-tab-group').querySelectorAll('.dash-tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderChart(mode);
}

function switchProdTab(tab, btn) {
  btn.closest('.dash-tab-group').querySelectorAll('.dash-tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tabProdVendidos').style.display = tab === 'vendidos' ? 'block' : 'none';
  document.getElementById('tabProdStock').style.display = tab === 'stock' ? 'block' : 'none';
}

function filtrarActividad(filtro, btn) {
  btn.closest('.dash-tab-group').querySelectorAll('.dash-tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('#tablaSupervision tbody tr').forEach(tr => {
    if (!tr.dataset.filtro) return;
    tr.style.display = (filtro === 'todos' || tr.dataset.filtro === filtro) ? '' : 'none';
  });
}

document.getElementById('filtroUltimasVentas')?.addEventListener('input', function() {
  const q = this.value.toLowerCase().trim();
  document.querySelectorAll('#tablaUltimasVentas tbody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});

document.addEventListener('DOMContentLoaded', () => renderChart('comparativa'));
</script>
@endpush
@endif
@endsection
