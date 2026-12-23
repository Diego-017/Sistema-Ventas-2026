@extends('layouts.main')
@section('title','Reportes y Estadísticas')

@section('content')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $num = fn ($v) => number_format((int) $v);
  $pct = fn ($v) => number_format((float) $v, 1);

  $rsUrl = function (array $overrides = []) {
      $params = array_merge(request()->query(), $overrides);
      foreach ($params as $k => $v) {
          if ($v === null || $v === '') unset($params[$k]);
      }
      return route('reportes.index', $params);
  };

  $presets = [7 => '7 Días', 15 => '15 Días', 30 => '30 Días', 90 => '3 Meses', 365 => '1 Año'];
  $totalUnidades = (int) $productos->sum('unidades');
  $varPositivo   = $variacionIngresos >= 0;
  $plural        = fn ($n, $one, $many) => ((int) $n === 1 ? $one : $many);
@endphp

<style>
  /* ── Base ───────────────────────────────────────────── */
  .rs-page {
    --rs-card:#ffffff; --rs-border:#e6ebf2; --rs-track:#eef2f7; --rs-chip:#f1f5f9;
    --rs-text:#0f172a; --rs-muted:#64748b; --rs-soft:#94a3b8; --rs-blue:#0284c7;
  }
  html.dark-mode .rs-page, body.dark-mode .rs-page {
    --rs-card:#1a1e29; --rs-border:#2c3244; --rs-track:#242a3a; --rs-chip:#202534;
    --rs-text:#f1f5f9; --rs-muted:#cbd5e1; --rs-soft:#94a3b8;
  }

  /* ── Encabezado ─────────────────────────────────────── */
  .rs-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:15px; }
  .rs-head-main { display:flex; align-items:flex-start; gap:13px; min-width:0; }
  .rs-head-icon {
    width:44px; height:44px; border-radius:11px; background:#e0f2fe; color:#0369a1;
    display:inline-flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0;
  }
  html.dark-mode .rs-head-icon, body.dark-mode .rs-head-icon { background:#0c4a6e; color:#7dd3fc; }
  .rs-title { font-size:1.8rem; font-weight:800; letter-spacing:-.45px; line-height:1.15; margin:0; color:var(--rs-text); }
  .rs-sub { margin:5px 0 0; font-size:.84rem; color:var(--rs-muted); font-weight:600; }
  .rs-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .rs-btn {
    display:inline-flex; align-items:center; gap:7px; padding:8px 13px; border-radius:7px;
    border:1px solid var(--rs-border); background:var(--rs-card); color:var(--rs-muted);
    font-weight:800; font-size:.78rem; cursor:pointer; text-decoration:none; white-space:nowrap;
    transition:.15s; line-height:1.2;
  }
  .rs-btn:hover { color:var(--rs-text); border-color:var(--rs-soft); }
  .rs-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .rs-btn-primary:hover { background:#0369a1; border-color:#0369a1; color:#fff; }
  .rs-btn-sm { padding:6px 11px; font-size:.73rem; }

  /* ── Filtros ────────────────────────────────────────── */
  .rs-filters {
    display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
    background:var(--rs-card); border:1px solid var(--rs-border); border-radius:10px;
    padding:9px 11px; margin-bottom:14px; box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .rs-pills { display:inline-flex; gap:2px; background:var(--rs-track); border-radius:8px; padding:3px; }
  @media (max-width: 480px) {
    .rs-pills { display:flex; flex-wrap:wrap; max-width:100%; }
    .rs-pill { flex:1 1 auto; text-align:center; }
  }
  .rs-pill {
    padding:6px 12px; border-radius:6px; font-size:.74rem; font-weight:800;
    color:var(--rs-muted); text-decoration:none; white-space:nowrap; transition:.15s;
  }
  .rs-pill:hover { color:var(--rs-text); }
  .rs-pill.active { background:#0f172a; color:#fff; box-shadow:0 1px 3px rgba(15,23,42,.25); }
  html.dark-mode .rs-pill.active, body.dark-mode .rs-pill.active { background:#0284c7; }
  .rs-range { display:flex; align-items:center; gap:7px; flex-wrap:wrap; }
  .rs-date {
    display:flex; align-items:center; gap:6px; height:34px; padding:0 8px;
    border:1px solid var(--rs-border); border-radius:7px; background:transparent;
  }
  .rs-date i { color:var(--rs-soft); font-size:.7rem; }
  .rs-date input {
    border:none; outline:none; background:transparent; color:var(--rs-text);
    font-size:.76rem; font-weight:700; width:110px; padding:0;
  }
  html.dark-mode .rs-date input, body.dark-mode .rs-date input { color-scheme:dark; }
  .rs-select {
    height:34px; border:1px solid var(--rs-border); border-radius:7px; background:var(--rs-card);
    color:var(--rs-text); font-size:.76rem; font-weight:700; padding:0 9px; outline:none; cursor:pointer;
  }
  .rs-select:focus, .rs-date:focus-within { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(125,211,252,.18); }

  /* ── KPI ────────────────────────────────────────────── */
  .rs-kpis { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-bottom:14px; }
  @media (max-width:1200px) { .rs-kpis { grid-template-columns:repeat(3,minmax(0,1fr)); } }
  @media (max-width:760px)  { .rs-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:470px)  { .rs-kpis { grid-template-columns:1fr; } }
  .rs-kpi {
    background:var(--rs-card); border:1px solid var(--rs-border); border-radius:10px;
    padding:13px 14px; min-height:112px; display:flex; flex-direction:column;
    box-shadow:0 1px 2px rgba(15,23,42,.04); min-width:0;
  }
  .rs-kpi-head { display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:.71rem; font-weight:800; color:var(--rs-muted); }
  .rs-kpi-head span { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .rs-kpi-head i { color:var(--rs-soft); font-size:.85rem; }
  .rs-kpi-value { display:flex; align-items:baseline; gap:7px; flex-wrap:wrap; margin-top:8px; }
  .rs-kpi-value strong { font-size:1.42rem; font-weight:800; color:var(--rs-text); line-height:1.1; letter-spacing:-.4px; }
  .rs-kpi-sub { margin-top:auto; padding-top:9px; font-size:.69rem; color:var(--rs-soft); font-weight:700; line-height:1.45; }
  .rs-kpi-sub b { color:var(--rs-muted); }
  .rs-chip {
    display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:99px;
    font-size:.62rem; font-weight:900; background:var(--rs-chip); color:var(--rs-muted); white-space:nowrap;
  }
  .rs-chip i { font-size:.55rem; }
  .rs-chip-up { background:#ecfdf5; color:#15803d; }
  .rs-chip-down { background:#fef2f2; color:#b91c1c; }
  html.dark-mode .rs-chip-up, body.dark-mode .rs-chip-up { background:#10241a; color:#86efac; }
  html.dark-mode .rs-chip-down, body.dark-mode .rs-chip-down { background:#2a1717; color:#fca5a5; }
  .rs-pos { color:#15803d !important; }
  .rs-neg { color:#b91c1c !important; }
  html.dark-mode .rs-pos, body.dark-mode .rs-pos { color:#4ade80 !important; }
  html.dark-mode .rs-neg, body.dark-mode .rs-neg { color:#f87171 !important; }

  /* ── Tarjetas ───────────────────────────────────────── */
  .rs-grid { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(295px,1fr); gap:14px; margin-bottom:14px; align-items:stretch; }
  @media (max-width:1080px) { .rs-grid { grid-template-columns:1fr; } }
  .rs-card {
    background:var(--rs-card); border:1px solid var(--rs-border); border-radius:10px;
    box-shadow:0 1px 2px rgba(15,23,42,.04); overflow:hidden; min-width:0;
    display:flex; flex-direction:column;
  }
  .rs-card-head { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap; padding:14px 16px 0; }
  .rs-card-title { margin:0; font-size:.93rem; font-weight:800; color:var(--rs-text); display:flex; align-items:center; gap:7px; }
  .rs-card-title i { color:#0284c7; font-size:.8rem; }
  .rs-card-sub { margin:3px 0 0; font-size:.7rem; color:var(--rs-soft); font-weight:600; }
  .rs-card-body { padding:12px 16px 16px; display:flex; flex-direction:column; flex:1; min-width:0; }
  .rs-chart { position:relative; height:232px; min-width:0; }
  .rs-chart-sm { height:188px; }
  .rs-legend {
    display:flex; gap:14px; flex-wrap:wrap; align-items:center; margin-top:10px; padding-top:9px;
    border-top:1px solid var(--rs-track); font-size:.69rem; font-weight:700; color:var(--rs-soft);
  }
  .rs-legend .dot { display:inline-block; width:8px; height:8px; border-radius:99px; margin-right:5px; }
  .rs-legend > span:last-child { margin-left:auto; }
  .rs-hint { margin-top:8px; font-size:.65rem; color:var(--rs-soft); font-weight:700; text-align:center; }

  .rs-seg { display:inline-flex; gap:2px; background:var(--rs-track); border-radius:7px; padding:2px; flex-shrink:0; }
  .rs-seg-btn {
    border:none; background:transparent; color:var(--rs-muted); font-size:.67rem; font-weight:800;
    padding:4px 9px; border-radius:5px; cursor:pointer; display:inline-flex; align-items:center; gap:4px; transition:.15s;
  }
  .rs-seg-btn.active { background:var(--rs-card); color:var(--rs-text); box-shadow:0 1px 2px rgba(15,23,42,.14); }
  html.dark-mode .rs-seg-btn.active, body.dark-mode .rs-seg-btn.active { background:#2c3244; }

  /* ── Métodos de pago ────────────────────────────────── */
  .rs-pagos { display:flex; flex-direction:column; gap:9px; margin-top:12px; }
  .rs-pago { display:grid; grid-template-columns:10px minmax(0,1fr) auto; align-items:center; gap:8px; font-size:.73rem; }
  .rs-pago-dot { width:8px; height:8px; border-radius:99px; }
  .rs-pago-name { color:var(--rs-muted); font-weight:700; min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .rs-pago-name small { color:var(--rs-soft); font-weight:700; }
  .rs-pago-amount { text-align:right; white-space:nowrap; }
  .rs-pago-amount strong { display:block; font-size:.75rem; font-weight:800; color:var(--rs-text); }
  .rs-pago-amount small { display:block; font-size:.62rem; font-weight:700; color:var(--rs-soft); }

  /* ── Tablas ─────────────────────────────────────────── */
  .rs-table-wrap { overflow-x:auto; min-width:0; }
  .rs-table { width:100%; border-collapse:collapse; }
  .rs-table thead th {
    font-size:.61rem; font-weight:900; text-transform:uppercase; letter-spacing:.35px;
    color:var(--rs-soft); text-align:left; padding:8px 10px; border-bottom:1px solid var(--rs-track); white-space:nowrap;
  }
  .rs-table tbody td { padding:9px 10px; border-bottom:1px solid var(--rs-track); font-size:.74rem; color:var(--rs-text); vertical-align:middle; }
  .rs-table tbody tr:last-child td { border-bottom:none; }
  .rs-table tbody tr:hover td { background:rgba(2,132,199,.045); }
  .rs-right { text-align:right !important; }
  .rs-center { text-align:center !important; }
  .rs-month { font-weight:800; white-space:nowrap; }
  .rs-balance { font-weight:900; color:#15803d; white-space:nowrap; }
  .rs-balance.neg { color:#b91c1c; }
  html.dark-mode .rs-balance, body.dark-mode .rs-balance { color:#4ade80; }
  html.dark-mode .rs-balance.neg, body.dark-mode .rs-balance.neg { color:#f87171; }
  .rs-resumen-table { min-width:300px; }
  .rs-resumen-table thead th, .rs-resumen-table tbody td { padding-left:4px; padding-right:4px; font-size:.7rem; }
  .rs-resumen-table thead th { font-size:.57rem; }
  .rs-resumen-table tfoot td {
    padding:9px 4px; font-size:.7rem; font-weight:900; color:var(--rs-text);
    border-top:1px solid var(--rs-border); background:rgba(2,132,199,.045); white-space:nowrap;
  }
  .rs-resumen-table tfoot td:first-child { border-radius:0 0 0 8px; }
  .rs-empty { text-align:center; padding:2rem 1rem !important; color:var(--rs-soft); font-size:.76rem; font-weight:700; }
  .rs-empty i { display:block; font-size:1.6rem; opacity:.4; margin-bottom:7px; }

  /* ── Desglose ───────────────────────────────────────── */
  .rs-tabs { display:inline-flex; gap:2px; background:var(--rs-track); border-radius:8px; padding:3px; flex-wrap:wrap; }
  .rs-tab {
    border:none; background:transparent; color:var(--rs-muted); font-size:.71rem; font-weight:800;
    padding:5px 11px; border-radius:6px; cursor:pointer; transition:.15s; white-space:nowrap;
  }
  .rs-tab.active { background:var(--rs-card); color:var(--rs-text); box-shadow:0 1px 2px rgba(15,23,42,.12); }
  html.dark-mode .rs-tab.active, body.dark-mode .rs-tab.active { background:#2c3244; }
  .rs-panel[hidden] { display:none; }
  .rs-detail-table { min-width:880px; }
  .rs-rank { font-family:monospace; font-size:.72rem; font-weight:800; color:var(--rs-soft); white-space:nowrap; }
  .rs-name { min-width:200px; }
  .rs-name strong { display:block; color:var(--rs-text); font-weight:800; line-height:1.25; max-width:330px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  .rs-name span { display:block; color:var(--rs-soft); font-size:.65rem; font-weight:700; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .rs-units { display:inline-flex; align-items:center; gap:4px; font-weight:800; white-space:nowrap; }
  .rs-margin { color:#15803d; font-weight:800; white-space:nowrap; }
  .rs-margin small { color:var(--rs-soft); font-weight:700; margin-left:2px; }
  html.dark-mode .rs-margin, body.dark-mode .rs-margin { color:#4ade80; }
  .rs-progress { display:flex; align-items:center; gap:8px; min-width:120px; }
  .rs-progress-track { flex:1; height:7px; border-radius:99px; background:var(--rs-track); overflow:hidden; min-width:52px; }
  .rs-progress-fill { height:100%; border-radius:99px; background:linear-gradient(90deg,#38bdf8,#0284c7); }
  .rs-progress span { width:44px; text-align:right; font-size:.68rem; font-weight:800; color:var(--rs-muted); }
  .rs-link { display:inline-flex; align-items:center; gap:4px; font-size:.69rem; font-weight:800; color:#0284c7; text-decoration:none; white-space:nowrap; }
  .rs-link:hover { text-decoration:underline; }
  .rs-link i { font-size:.6rem; }

  /* ── Impresión ──────────────────────────────────────── */
  @media print {
    @page { size: A4 landscape; margin: 9mm; }
    body { background:#fff !important; }
    .sidebar, .top-bar, .rs-actions, .rs-filters, .rs-seg, .rs-tabs, .rs-hint { display:none !important; }
    .main-content { margin-left:0 !important; }
    .content-area { padding:0 !important; }
    .rs-page { max-width:none !important; }
    .rs-grid { grid-template-columns:1fr 1fr !important; }
    .rs-kpis { grid-template-columns:repeat(5,1fr) !important; }
    .rs-card, .rs-kpi { box-shadow:none !important; break-inside:avoid; }
    .rs-table-wrap { overflow:visible !important; }
    .rs-panel[hidden] { display:none !important; }
    body, .rs-page { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  }
</style>

<div class="rs-page">

  <div class="page-header" style="margin-bottom:16px">
    <div>
      <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
        <i class="fa-solid fa-chart-column"></i> Reportes y Estadísticas
      </h1>
    </div>
    <div class="rs-actions">
      <a href="{{ route('dashboard') }}" class="rs-btn"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('reportes.imprimir', array_merge(request()->query(), ['auto' => 1])) }}" target="_blank" rel="noopener" class="rs-btn">
        <i class="fa-solid fa-print"></i> Imprimir
      </a>
      <a href="{{ route('reportes.exportar', request()->query()) }}" class="rs-btn rs-btn-primary">
        <i class="fa-solid fa-file-csv"></i> Exportar CSV
      </a>
    </div>
  </div>

  {{-- Filtros --}}
  <div class="rs-filters">
    <div class="rs-pills">
      @foreach($presets as $d => $lbl)
        <a href="{{ $rsUrl(['dias' => $d, 'desde' => null, 'hasta' => null]) }}"
           class="rs-pill {{ !$rangoPersonalizado && $dias === $d ? 'active' : '' }}">{{ $lbl }}</a>
      @endforeach
    </div>

    <form method="GET" action="{{ route('reportes.index') }}" class="rs-range">
      <input type="hidden" name="dias" id="rsDias" value="{{ $rangoPersonalizado ? '' : $dias }}">
      <label class="rs-date">
        <i class="fa-solid fa-calendar"></i>
        <input type="date" name="desde" value="{{ $desdeStr }}" aria-label="Desde"
               onchange="document.getElementById('rsDias').value=''; this.form.submit()">
      </label>
      <span style="color:var(--rs-soft);font-size:.7rem">a</span>
      <label class="rs-date">
        <i class="fa-solid fa-calendar"></i>
        <input type="date" name="hasta" value="{{ $hastaStr }}" aria-label="Hasta"
               onchange="document.getElementById('rsDias').value=''; this.form.submit()">
      </label>

      <select name="bodega" class="rs-select" aria-label="Bodega" onchange="this.form.submit()">
        <option value="todas" {{ $bodega === 'todas' ? 'selected' : '' }}>Todas las bodegas</option>
        @foreach($bodegas as $b)
          <option value="{{ $b }}" {{ $bodega === $b ? 'selected' : '' }}>{{ $b }}</option>
        @endforeach
      </select>

      <button type="submit" class="rs-btn rs-btn-sm rs-btn-primary"><i class="fa-solid fa-filter"></i> Aplicar</button>
    </form>
  </div>

  {{-- KPIs --}}
  <div class="rs-kpis">
    <div class="rs-kpi">
      <div class="rs-kpi-head"><span>Ingresos del Periodo</span><i class="fa-solid fa-sack-dollar"></i></div>
      <div class="rs-kpi-value">
        <strong>${{ $fmt($totalIngresos) }}</strong>
        <span class="rs-chip {{ $varPositivo ? 'rs-chip-up' : 'rs-chip-down' }}">
          <i class="fa-solid fa-arrow-{{ $varPositivo ? 'up' : 'down' }}"></i> {{ $pct(abs($variacionIngresos)) }}%
        </span>
      </div>
      <div class="rs-kpi-sub">Facturación completada en el rango</div>
    </div>

    <div class="rs-kpi">
      <div class="rs-kpi-head"><span>Utilidad Estimada</span><i class="fa-solid fa-chart-line"></i></div>
      <div class="rs-kpi-value">
        <strong>${{ $fmt($utilidadTotal) }}</strong>
        <span class="rs-chip rs-chip-up">{{ $pct($margen) }}%</span>
      </div>
      <div class="rs-kpi-sub">Margen bruto sobre costo promedio</div>
    </div>

    <div class="rs-kpi">
      <div class="rs-kpi-head"><span>Transacciones</span><i class="fa-solid fa-receipt"></i></div>
      <div class="rs-kpi-value">
        <strong>{{ $num($totalTransacciones) }}</strong>
        <span class="rs-chip">{{ $num($totalUnidades) }} uds</span>
      </div>
      <div class="rs-kpi-sub">Ticket prom: <b>${{ $fmt($ticketPromedio) }}</b></div>
    </div>

    <div class="rs-kpi">
      <div class="rs-kpi-head"><span>Inversión Compras</span><i class="fa-solid fa-cart-flatbed"></i></div>
      <div class="rs-kpi-value"><strong>${{ $fmt($totalCompras) }}</strong></div>
      <div class="rs-kpi-sub">
        <i class="fa-solid fa-arrow-trend-{{ $flujoNeto >= 0 ? 'up' : 'down' }} {{ $flujoNeto >= 0 ? 'rs-pos' : 'rs-neg' }}"></i>
        Flujo neto: <b class="{{ $flujoNeto >= 0 ? 'rs-pos' : 'rs-neg' }}">{{ $flujoNeto < 0 ? '-' : '' }}${{ $fmt(abs($flujoNeto)) }}</b>
      </div>
    </div>

    <div class="rs-kpi">
      <div class="rs-kpi-head"><span>Créditos Pendientes</span><i class="fa-solid fa-credit-card"></i></div>
      <div class="rs-kpi-value"><strong>${{ $fmt($creditosPendientes) }}</strong></div>
      <div class="rs-kpi-sub">
        <a href="{{ route('creditos.index') }}" class="rs-link">{{ $num($cuentasActivas) }} {{ $plural($cuentasActivas, 'cuenta activa', 'cuentas activas') }} <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  {{-- Tendencia + métodos de pago --}}
  <div class="rs-grid">
    <div class="rs-card">
      <div class="rs-card-head">
        <div>
          <h2 class="rs-card-title"><i class="fa-solid fa-chart-area"></i> Tendencia de Ventas y Utilidad</h2>
          <p class="rs-card-sub">{{ $desde->format('d/m') }} al {{ $hasta->format('d/m') }} · Comparativa diaria de ingresos vs margen</p>
        </div>
        <div class="rs-seg" role="group" aria-label="Tipo de gráfica">
          <button type="button" class="rs-seg-btn active" data-trend="line"><i class="fa-solid fa-chart-line"></i> Líneas</button>
          <button type="button" class="rs-seg-btn" data-trend="bar"><i class="fa-solid fa-chart-simple"></i> Barras</button>
        </div>
      </div>
      <div class="rs-card-body">
        <div class="rs-chart"><canvas id="rsTrendChart"></canvas></div>
        <div class="rs-legend">
          <span><span class="dot" style="background:#0284c7"></span>Ingresos ($)</span>
          <span><span class="dot" style="background:#10b981"></span>Utilidad estimada ($)</span>
          <span>{{ $num($diasActivos) }} {{ $plural($diasActivos, 'punto con actividad', 'puntos con actividad') }}</span>
        </div>
      </div>
    </div>

    <div class="rs-card">
      <div class="rs-card-head">
        <div>
          <h2 class="rs-card-title"><i class="fa-solid fa-credit-card"></i> Métodos de Pago</h2>
          <p class="rs-card-sub">Distribución porcentual y monto recaudado</p>
        </div>
      </div>
      <div class="rs-card-body">
        @if($metodos->count())
          <div class="rs-chart rs-chart-sm" style="margin-top:2px"><canvas id="rsPagosChart"></canvas></div>
          <div class="rs-pagos">
            @foreach($metodos as $m)
              <div class="rs-pago">
                <span class="rs-pago-dot" style="background:{{ $m['color'] }}"></span>
                <span class="rs-pago-name">{{ $m['label'] }} <small>({{ $m['cantidad'] }})</small></span>
                <span class="rs-pago-amount">
                  <strong>${{ $fmt($m['total']) }}</strong>
                  <small>{{ number_format($m['pct'], 1) }}%</small>
                </span>
              </div>
            @endforeach
          </div>
        @else
          <div class="rs-empty">
            <i class="fa-solid fa-wallet"></i>
            Sin pagos registrados en el período
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Comparativa mensual + resumen auditado --}}
  <div class="rs-grid">
    <div class="rs-card">
      <div class="rs-card-head">
        <div>
          <h2 class="rs-card-title"><i class="fa-solid fa-calendar-days"></i> Comparativa Mensual: Ventas vs Compras</h2>
          <p class="rs-card-sub">Ventas y compras agrupadas por mes</p>
        </div>
        <div class="rs-seg" role="group" aria-label="Rango mensual">
          <button type="button" class="rs-seg-btn active" data-meses="6">Últimos 6 meses</button>
          <button type="button" class="rs-seg-btn" data-meses="12">Año {{ now()->year }} (12M)</button>
        </div>
      </div>
      <div class="rs-card-body">
        <div class="rs-chart"><canvas id="rsMensualChart"></canvas></div>
        <p class="rs-hint">Pasa el cursor sobre cada mes para ver el balance exacto.</p>
      </div>
    </div>

    <div class="rs-card">
      <div class="rs-card-head">
        <div>
          <h2 class="rs-card-title"><i class="fa-solid fa-clipboard-check"></i> Resumen Mensual Auditado</h2>
          <p class="rs-card-sub">Consolidado de ventas, compras y flujo neto</p>
        </div>
        <a href="{{ route('reportes.resumen.csv') }}" class="rs-btn rs-btn-sm" title="Descargar resumen mensual (CSV)">
          <i class="fa-solid fa-download"></i>
        </a>
      </div>
      <div class="rs-card-body" style="padding-bottom:6px">
        <div class="rs-table-wrap">
          <table class="rs-table rs-resumen-table">
            <thead>
              <tr>
                <th>Mes</th>
                <th class="rs-right">Ventas</th>
                <th class="rs-right">Ingresos</th>
                <th class="rs-right">Compras</th>
                <th class="rs-right">Balance</th>
              </tr>
            </thead>
            <tbody>
              @forelse($resumenMensual as $m)
                <tr>
                  <td class="rs-month">{{ $m['label_largo'] }}</td>
                  <td class="rs-right">{{ $num($m['ventas']) }}</td>
                  <td class="rs-right">${{ $fmt($m['ingresos']) }}</td>
                  <td class="rs-right">${{ $fmt($m['compras']) }}</td>
                  <td class="rs-right"><span class="rs-balance {{ $m['balance'] < 0 ? 'neg' : '' }}">{{ $m['balance'] < 0 ? '-' : '+' }}${{ $fmt(abs($m['balance'])) }}</span></td>
                </tr>
              @empty
                <tr><td colspan="5" class="rs-empty"><i class="fa-solid fa-calendar"></i>Sin historial mensual</td></tr>
              @endforelse
            </tbody>
            @if($resumenMensual->count())
              <tfoot>
                @php
                  $totResumen = [
                    'ventas'   => $resumenMensual->sum('ventas'),
                    'ingresos' => $resumenMensual->sum('ingresos'),
                    'compras'  => $resumenMensual->sum('compras'),
                    'balance'  => $resumenMensual->sum('balance'),
                  ];
                @endphp
                <tr>
                  <td>Total {{ $resumenMensual->count() }} meses</td>
                  <td class="rs-right">{{ $num($totResumen['ventas']) }}</td>
                  <td class="rs-right">${{ $fmt($totResumen['ingresos']) }}</td>
                  <td class="rs-right">${{ $fmt($totResumen['compras']) }}</td>
                  <td class="rs-right"><span class="rs-balance {{ $totResumen['balance'] < 0 ? 'neg' : '' }}">{{ $totResumen['balance'] < 0 ? '-' : '+' }}${{ $fmt(abs($totResumen['balance'])) }}</span></td>
                </tr>
              </tfoot>
            @endif
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Desglose comercial --}}
  <div class="rs-card">
    <div class="rs-card-head" style="padding-bottom:12px">
      <div>
        <h2 class="rs-card-title"><i class="fa-solid fa-layer-group"></i> Desglose Comercial del Periodo</h2>
        <p class="rs-card-sub">Productos estrella con enlace directo a su Kardex, rentabilidad por categoría y desempeño de vendedores</p>
      </div>
      <div class="rs-tabs" role="tablist" aria-label="Desglose comercial">
        <button type="button" class="rs-tab active" data-panel="productos" aria-selected="true">Top Productos ({{ $topProductos->count() }})</button>
        <button type="button" class="rs-tab" data-panel="categorias" aria-selected="false">Por Categoría</button>
        <button type="button" class="rs-tab" data-panel="vendedores" aria-selected="false">Por Vendedor</button>
      </div>
    </div>

    <div class="rs-card-body" style="padding-top:0">
      <div id="panel-productos" class="rs-panel">
      <div class="rs-table-wrap">
        <table class="rs-table rs-detail-table">
          <thead>
            <tr>
              <th style="width:44px">#</th>
              <th>Producto</th>
              <th style="width:96px">Unidades</th>
              <th class="rs-right" style="width:110px">Ingresos</th>
              <th class="rs-right" style="width:140px">Margen Est.</th>
              <th style="width:190px">% del Periodo</th>
              <th class="rs-right" style="width:120px">Trazabilidad</th>
            </tr>
          </thead>
          <tbody>
            @forelse($topProductos as $i => $p)
              <tr>
                <td class="rs-rank">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td class="rs-name">
                  <strong title="{{ $p['nombre'] }}">{{ $p['nombre'] }}</strong>
                  <span>{{ $p['codigo_barras'] ?: 'Sin código' }} · {{ $p['categoria'] }}</span>
                </td>
                <td><span class="rs-units">{{ $num($p['unidades']) }} uds</span></td>
                <td class="rs-right"><strong>${{ $fmt($p['ingresos']) }}</strong></td>
                <td class="rs-right"><span class="rs-margin">${{ $fmt($p['utilidad']) }} <small>({{ round($p['margen']) }}%)</small></span></td>
                <td>
                  <div class="rs-progress">
                    <div class="rs-progress-track"><div class="rs-progress-fill" style="width:{{ min(100, max(2, $p['pct'])) }}%"></div></div>
                    <span>{{ number_format($p['pct'], 1) }}%</span>
                  </div>
                </td>
                <td class="rs-right">
                  @if($p['id'])
                    <a href="{{ route('reportes.kardex', $p['id']) }}" class="rs-link">Ver Kardex <i class="fa-solid fa-arrow-right"></i></a>
                  @else
                    <span style="color:var(--rs-soft);font-size:.7rem">—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="rs-empty"><i class="fa-solid fa-inbox"></i>Sin ventas registradas en el período</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      </div>

      <div id="panel-categorias" class="rs-panel" hidden>
        <div class="rs-table-wrap">
          <table class="rs-table rs-detail-table">
            <thead>
              <tr>
                <th style="width:44px">#</th>
                <th>Categoría</th>
                <th style="width:96px">Unidades</th>
                <th class="rs-right" style="width:110px">Ingresos</th>
                <th class="rs-right" style="width:140px">Margen Est.</th>
                <th style="width:190px">% del Periodo</th>
                <th class="rs-right" style="width:120px">Trazabilidad</th>
              </tr>
            </thead>
            <tbody>
              @forelse($categorias as $i => $c)
                <tr>
                  <td class="rs-rank">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                  <td class="rs-name">
                    <strong>{{ $c['nombre'] }}</strong>
                    <span>{{ $num($c['total_productos']) }} {{ $plural($c['total_productos'], 'producto vendido', 'productos vendidos') }}</span>
                  </td>
                  <td><span class="rs-units">{{ $num($c['unidades']) }} uds</span></td>
                  <td class="rs-right"><strong>${{ $fmt($c['ingresos']) }}</strong></td>
                  <td class="rs-right"><span class="rs-margin">${{ $fmt($c['utilidad']) }} <small>({{ round($c['margen']) }}%)</small></span></td>
                  <td>
                    <div class="rs-progress">
                      <div class="rs-progress-track"><div class="rs-progress-fill" style="width:{{ min(100, max(2, $c['pct'])) }}%"></div></div>
                      <span>{{ number_format($c['pct'], 1) }}%</span>
                    </div>
                  </td>
                  <td class="rs-right">
                    @if($c['id'])
                      <a href="{{ route('productos.index', ['categoria_id' => $c['id']]) }}" class="rs-link">Ver productos <i class="fa-solid fa-arrow-right"></i></a>
                    @else
                      <span style="color:var(--rs-soft);font-size:.7rem">—</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="rs-empty"><i class="fa-solid fa-inbox"></i>Sin categorías con ventas en el período</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div id="panel-vendedores" class="rs-panel" hidden>
        <div class="rs-table-wrap">
          <table class="rs-table rs-detail-table">
            <thead>
              <tr>
                <th style="width:44px">#</th>
                <th>Vendedor</th>
                <th style="width:96px">Unidades</th>
                <th class="rs-right" style="width:110px">Ingresos</th>
                <th class="rs-right" style="width:140px">Margen Est.</th>
                <th style="width:190px">% del Periodo</th>
                <th class="rs-right" style="width:120px">Trazabilidad</th>
              </tr>
            </thead>
            <tbody>
              @forelse($vendedores as $i => $v)
                <tr>
                  <td class="rs-rank">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                  <td class="rs-name">
                    <strong>{{ $v['nombre'] }}</strong>
                    <span>{{ $num($v['total_ventas']) }} {{ $plural($v['total_ventas'], 'venta realizada', 'ventas realizadas') }}</span>
                  </td>
                  <td><span class="rs-units">{{ $num($v['unidades']) }} uds</span></td>
                  <td class="rs-right"><strong>${{ $fmt($v['ingresos']) }}</strong></td>
                  <td class="rs-right"><span class="rs-margin">${{ $fmt($v['utilidad']) }} <small>({{ round($v['margen']) }}%)</small></span></td>
                  <td>
                    <div class="rs-progress">
                      <div class="rs-progress-track"><div class="rs-progress-fill" style="width:{{ min(100, max(2, $v['pct'])) }}%"></div></div>
                      <span>{{ number_format($v['pct'], 1) }}%</span>
                    </div>
                  </td>
                  <td class="rs-right">
                    <a href="{{ route('ventas.vendedor') }}" class="rs-link">Ver vendedores <i class="fa-solid fa-arrow-right"></i></a>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="rs-empty"><i class="fa-solid fa-inbox"></i>Sin ventas de vendedores en el período</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}?v={{ @filemtime(public_path('vendor/chartjs/chart.umd.min.js')) ?: time() }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Chart === 'undefined') return;

  const isDark = document.documentElement.classList.contains('dark-mode') || document.body.classList.contains('dark-mode');
  const axisColor = isDark ? '#94a3b8' : '#94a3b8';
  const gridColor = isDark ? 'rgba(148,163,184,.13)' : 'rgba(15,23,42,.055)';
  const money = v => '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const compact = v => {
    const n = Number(v) || 0;
    if (Math.abs(n) >= 1000) return '$' + (n / 1000).toFixed(Math.abs(n) >= 10000 ? 0 : 1) + 'k';
    return '$' + Math.round(n);
  };

  Chart.defaults.font.family = "'Helvetica Neue', Helvetica, Arial, sans-serif";

  // ── Tendencia: ingresos vs utilidad ──────────────────────
  const trendData = @json(['labels' => $chartLabels, 'ingresos' => $chartIngresos, 'utilidad' => $chartUtilidad]);
  const areaGradient = (context) => {
    const { ctx, chartArea } = context.chart;
    if (!chartArea) return 'rgba(2,132,199,.16)';
    const g = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
    g.addColorStop(0, 'rgba(2,132,199,.30)');
    g.addColorStop(1, 'rgba(2,132,199,.02)');
    return g;
  };

  const trendChart = new Chart(document.getElementById('rsTrendChart'), {
    type: 'line',
    data: {
      labels: trendData.labels,
      datasets: [
        {
          label: 'Ingresos ($)',
          data: trendData.ingresos,
          borderColor: '#0284c7',
          backgroundColor: areaGradient,
          borderWidth: 2.2,
          tension: .35,
          fill: true,
          pointRadius: 0,
          pointHoverRadius: 5,
          pointHoverBackgroundColor: '#0284c7',
          pointHoverBorderColor: '#ffffff',
          pointHitRadius: 14
        },
        {
          label: 'Utilidad estimada ($)',
          data: trendData.utilidad,
          borderColor: '#10b981',
          backgroundColor: 'transparent',
          borderWidth: 2,
          borderDash: [6, 4],
          tension: .35,
          fill: false,
          pointRadius: 0,
          pointHoverRadius: 5,
          pointHoverBackgroundColor: '#10b981',
          pointHoverBorderColor: '#ffffff',
          pointHitRadius: 14
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: isDark ? '#0f1420' : '#0f172a',
          padding: 10,
          cornerRadius: 7,
          titleFont: { size: 11, weight: '700' },
          bodyFont: { size: 11 },
          callbacks: {
            label: (ctx) => ' ' + ctx.dataset.label.replace(' ($)', '') + ': ' + money(ctx.raw)
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: axisColor, maxTicksLimit: 9, font: { size: 9.5, weight: '600' } }
        },
        y: {
          beginAtZero: true,
          grid: { color: gridColor },
          border: { display: false },
          ticks: { color: axisColor, maxTicksLimit: 5, font: { size: 9.5, weight: '600' }, callback: compact }
        }
      }
    }
  });

  document.querySelectorAll('[data-trend]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('[data-trend]').forEach(b => b.classList.toggle('active', b === btn));
    const type = btn.dataset.trend;
    trendChart.config.type = type;
    trendChart.data.datasets.forEach((ds, i) => {
      if (type === 'bar') {
        ds.backgroundColor = i === 0 ? 'rgba(2,132,199,.85)' : 'rgba(16,185,129,.85)';
        ds.borderColor = i === 0 ? '#0284c7' : '#10b981';
        ds.borderWidth = 0;
        ds.borderDash = [];
        ds.fill = false;
        ds.borderRadius = 4;
        ds.barPercentage = .75;
        ds.categoryPercentage = .68;
      } else {
        ds.backgroundColor = i === 0 ? areaGradient : 'transparent';
        ds.borderColor = i === 0 ? '#0284c7' : '#10b981';
        ds.borderWidth = i === 0 ? 2.2 : 2;
        ds.borderDash = i === 0 ? [] : [6, 4];
        ds.fill = i === 0;
      }
    });
    trendChart.update();
  }));

  // ── Métodos de pago ──────────────────────────────────────
  const pagosData = @json($metodos);
  const pagosTotal = pagosData.reduce((acc, m) => acc + Number(m.total || 0), 0);
  const centerText = {
    id: 'rsCenter',
    afterDraw(chart) {
      const meta = chart.getDatasetMeta(0);
      if (!meta.data.length) return;
      const { x, y } = meta.data[0];
      const ctx = chart.ctx;
      ctx.save();
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillStyle = '#94a3b8';
      ctx.font = "800 9px 'Helvetica Neue', Arial";
      ctx.fillText('TOTAL', x, y - 9);
      ctx.fillStyle = isDark ? '#f1f5f9' : '#0f172a';
      ctx.font = "800 15px 'Helvetica Neue', Arial";
      ctx.fillText(money(pagosTotal), x, y + 10);
      ctx.restore();
    }
  };

  const pagosCanvas = document.getElementById('rsPagosChart');
  if (pagosCanvas) {
    new Chart(pagosCanvas, {
      type: 'doughnut',
      data: {
        labels: pagosData.map(m => m.label),
        datasets: [{
          data: pagosData.map(m => m.total),
          backgroundColor: pagosData.map(m => m.color),
          borderWidth: 0,
          hoverOffset: 6,
          spacing: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: { label: (ctx) => ' ' + ctx.label + ': ' + money(ctx.raw) }
          }
        }
      },
      plugins: [centerText]
    });
  }

  // ── Comparativa mensual ──────────────────────────────────
  const mesesData = @json($meses);
  const mensualChart = new Chart(document.getElementById('rsMensualChart'), {
    type: 'bar',
    data: {
      labels: [],
      datasets: [
        { label: 'Ventas ($)', data: [], backgroundColor: '#10b981', borderRadius: 4, maxBarThickness: 18 },
        { label: 'Compras ($)', data: [], backgroundColor: '#fb7185', borderRadius: 4, maxBarThickness: 18 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: { boxWidth: 9, boxHeight: 9, usePointStyle: true, pointStyle: 'rectRounded', color: axisColor, font: { size: 10, weight: '700' }, padding: 14 }
        },
        tooltip: {
          callbacks: { label: (ctx) => ' ' + ctx.dataset.label + ': ' + money(ctx.raw) }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: axisColor, font: { size: 10, weight: '700' } } },
        y: {
          beginAtZero: true,
          grid: { color: gridColor },
          border: { display: false },
          ticks: { color: axisColor, maxTicksLimit: 5, font: { size: 9.5, weight: '600' }, callback: compact }
        }
      }
    }
  });

  const renderMeses = (n) => {
    const slice = mesesData.slice(-n);
    mensualChart.data.labels = slice.map(m => m.label);
    mensualChart.data.datasets[0].data = slice.map(m => m.ingresos);
    mensualChart.data.datasets[1].data = slice.map(m => m.compras);
    mensualChart.update();
  };
  renderMeses(6);

  document.querySelectorAll('[data-meses]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('[data-meses]').forEach(b => b.classList.toggle('active', b === btn));
    renderMeses(parseInt(btn.dataset.meses, 10) || 6);
  }));

  // ── Pestañas del desglose ────────────────────────────────
  document.querySelectorAll('.rs-tab').forEach(tab => tab.addEventListener('click', () => {
    document.querySelectorAll('.rs-tab').forEach(t => {
      const activo = t === tab;
      t.classList.toggle('active', activo);
      t.setAttribute('aria-selected', activo ? 'true' : 'false');
    });
    document.querySelectorAll('.rs-panel').forEach(panel => {
      panel.hidden = panel.id !== 'panel-' + tab.dataset.panel;
    });
  }));
});
</script>
@endpush
@endsection
