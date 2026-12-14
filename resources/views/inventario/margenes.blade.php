@extends('layouts.main')
@section('title', 'Tabla de Márgenes')

@section('content')
@php
  $qs = array_filter([
    'q'            => $filtros['q'] !== '' ? $filtros['q'] : null,
    'categoria_id' => $filtros['categoriaId'],
    'meta'         => $filtros['meta'] !== 25 ? $filtros['meta'] : null,
    'estado'       => $filtros['estado'] !== 'todos' ? $filtros['estado'] : null,
    'orden'        => $filtros['orden'] !== 'menor_margen' ? $filtros['orden'] : null,
    'iva'          => $filtros['neto'] ? null : 0,
  ], fn ($v) => $v !== null && $v !== '');

  $mgUrl = fn (array $overrides = []) => route('inventario.margenes', array_merge($qs, $overrides));

  $ivaLabel = rtrim(rtrim(number_format($ivaPorc, 2, '.', ''), '0'), '.');
@endphp

<style>
  /* ── Encabezado ─────────────────────────────────────── */
  .mg-back { display:inline-flex; align-items:center; gap:7px; color:#0284c7; font-size:.84rem; font-weight:700; text-decoration:none; margin-bottom:10px; }
  .mg-back:hover { text-decoration:underline; }
  .mg-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
  .mg-title { font-size:1.85rem; font-weight:800; color:#0f172a; margin:0; letter-spacing:-.4px; }
  .mg-sub { margin-top:6px; color:#64748b; font-size:.86rem; font-weight:600; max-width:760px; line-height:1.45; }
  .mg-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .mg-btn {
    display:inline-flex; align-items:center; gap:7px; padding:9px 14px; border-radius:7px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-weight:700; font-size:.82rem;
    cursor:pointer; text-decoration:none; white-space:nowrap; transition:.15s; line-height:1.2;
  }
  .mg-btn:hover { background:#f1f5f9; border-color:#94a3b8; }
  .mg-btn-net.active { background:#f0f9ff; border-color:#7dd3fc; color:#0369a1; }
  .mg-btn-net:not(.active) { color:#64748b; }

  /* ── KPI ────────────────────────────────────────────── */
  .mg-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:16px; }
  @media (max-width:1100px) { .mg-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:560px)  { .mg-kpis { grid-template-columns:1fr; } }

  .mg-kpi {
    background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:15px 16px;
    box-shadow:0 1px 2px rgba(15,23,42,.04); min-height:112px; display:flex; flex-direction:column;
  }
  .mg-kpi-highlight { background:#f7fbff; border-color:#bfdbfe; box-shadow:0 0 0 1px rgba(191,219,254,.35); }
  .mg-kpi-alert { background:#fffdf3; border-color:#fde68a; }
  .mg-kpi-head { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; font-size:.78rem; font-weight:800; color:#475569; }
  .mg-kpi-head i { font-size:.95rem; }
  .mg-kpi-value { font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.15; margin-top:8px; }
  .mg-kpi-sub { margin-top:auto; font-size:.75rem; color:#64748b; font-weight:600; padding-top:8px; }
  .mg-kpi-sub b { color:#475569; }

  .mg-ic-blue  { color:#0284c7; }
  .mg-ic-gray  { color:#94a3b8; }
  .mg-ic-green { color:#16a34a; }
  .mg-ic-red   { color:#dc2626; }

  /* ── Toolbar ────────────────────────────────────────── */
  .mg-toolbar {
    background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px;
    margin-bottom:14px; box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .mg-filter-row { display:grid; grid-template-columns:minmax(220px,1.4fr) minmax(170px,.9fr) auto minmax(190px,1fr); gap:10px; align-items:center; }
  @media (max-width:1250px) { .mg-filter-row { grid-template-columns:1fr 1fr; } }
  @media (max-width:680px)  { .mg-filter-row { grid-template-columns:1fr; } }

  .mg-search { display:flex; align-items:center; gap:8px; height:42px; border:1px solid #cbd5e1; border-radius:7px; padding:0 6px 0 12px; background:#fff; }
  .mg-search > i { color:#94a3b8; font-size:.82rem; }
  .mg-search input { flex:1; min-width:0; border:none; outline:none; background:transparent; font-size:.85rem; color:#0f172a; }
  .mg-search input::placeholder { color:#94a3b8; }
  .mg-search button { border:none; background:#0284c7; color:#fff; font-weight:800; font-size:.78rem; border-radius:5px; padding:8px 11px; cursor:pointer; }
  .mg-search button:hover { background:#0369a1; }

  .mg-select {
    width:100%; height:42px; border:1px solid #cbd5e1; border-radius:7px; background:#fff;
    color:#334155; font-size:.84rem; font-weight:600; padding:0 10px; outline:none;
  }
  .mg-select:focus, .mg-search:focus-within { border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.13); }

  .mg-meta-ctrl { display:flex; align-items:center; gap:8px; white-space:nowrap; }
  .mg-meta-label { font-size:.78rem; font-weight:800; color:#64748b; }
  .mg-seg { display:inline-flex; align-items:center; border:1px solid #cbd5e1; border-radius:7px; overflow:hidden; background:#fff; height:42px; }
  .mg-seg a { padding:0 10px; height:100%; display:inline-flex; align-items:center; font-size:.78rem; font-weight:800; color:#475569; text-decoration:none; }
  .mg-seg a + a { border-left:1px solid #e2e8f0; }
  .mg-seg a:hover { background:#f1f5f9; }
  .mg-seg a.active { background:#1e293b; color:#fff; }

  .mg-btn-select {
    display:inline-flex; align-items:center; gap:7px; height:42px; padding:0 13px; border-radius:7px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-size:.8rem; font-weight:700;
    cursor:pointer; white-space:nowrap;
  }
  .mg-btn-select i { color:#0284c7; }
  .mg-btn-select:hover { background:#f0f9ff; border-color:#7dd3fc; color:#0369a1; }

  .mg-under-row { display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap; margin-top:13px; }
  .mg-under-actions { display:flex; align-items:center; gap:10px; margin-left:auto; }
  .mg-pills { display:flex; gap:7px; flex-wrap:wrap; }
  .mg-pill {
    display:inline-flex; align-items:center; gap:5px; border:1px solid #e2e8f0; background:#fff; color:#64748b;
    border-radius:99px; padding:6px 12px; font-size:.75rem; font-weight:800; cursor:pointer;
    text-decoration:none; transition:.15s; white-space:nowrap;
  }
  .mg-pill:hover { background:#f8fafc; color:#334155; }
  .mg-pill.active { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .mg-hint { font-size:.72rem; color:#94a3b8; font-style:italic; font-weight:600; text-align:right; max-width:520px; line-height:1.4; }

  /* ── Barra de selección ─────────────────────────────── */
  .mg-bulk {
    display:none; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;
    background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:10px 14px;
    font-size:.82rem; font-weight:700; color:#1e40af;
  }
  .mg-bulk.show { display:flex; }
  .mg-bulk .spacer { margin-left:auto; }
  .mg-bulk-btn {
    display:inline-flex; align-items:center; gap:6px; border:none; border-radius:6px;
    background:#0284c7; color:#fff; font-size:.78rem; font-weight:800; padding:7px 12px; cursor:pointer;
  }
  .mg-bulk-btn:hover { background:#0369a1; }
  .mg-bulk-clear { background:none; border:none; color:#64748b; font-size:.78rem; font-weight:700; cursor:pointer; padding:4px; }
  .mg-bulk-clear:hover { color:#dc2626; }

  /* ── Tabla ──────────────────────────────────────────── */
  .mg-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.05); }
  .mg-table-wrap { overflow-x:auto; }
  .mg-table { width:100%; min-width:1130px; border-collapse:collapse; }
  .mg-table thead th {
    background:#f8fafc; color:#475569; font-size:.71rem; font-weight:800; text-transform:uppercase;
    letter-spacing:.2px; text-align:left; padding:11px 10px; border-bottom:1px solid #e2e8f0; white-space:nowrap;
  }
  .mg-table thead th.mg-center { text-align:center; }
  .mg-table thead th.mg-right { text-align:right; }
  .mg-table tbody td { padding:11px 10px; border-bottom:1px solid #eef2f7; font-size:.84rem; vertical-align:middle; color:#0f172a; }
  .mg-table tbody tr:last-child td { border-bottom:none; }
  .mg-table tbody tr:hover td { background:#f8fafc; }
  .mg-table tbody tr.mg-row-selected td { background:#f0f9ff; }

  .mg-check { width:15px; height:15px; accent-color:#0284c7; cursor:pointer; }
  .mg-prod-name { font-weight:800; color:#0f172a; line-height:1.25; }
  .mg-prod-meta { font-size:.71rem; color:#94a3b8; margin-top:3px; font-weight:600; }
  .mg-exento { color:#b45309; }
  .mg-gravado { color:#0284c7; }
  .mg-center { text-align:center; }
  .mg-right { text-align:right; }
  .mg-stock { font-weight:800; color:#0f172a; white-space:nowrap; }
  .mg-stock small { font-weight:600; color:#94a3b8; font-size:.72rem; }
  .mg-muted { color:#64748b; white-space:nowrap; font-weight:600; }

  .mg-price-form { margin:0; }
  .mg-price {
    display:inline-flex; align-items:center; gap:3px; border:1px solid #cbd5e1; border-radius:6px;
    background:#fff; padding:0 4px 0 7px; height:34px; min-width:96px;
    transition:.15s;
  }
  .mg-price > span { color:#94a3b8; font-size:.78rem; font-weight:700; }
  .mg-price input {
    width:64px; border:none; outline:none; background:transparent; color:#0f172a;
    font-size:.83rem; font-weight:700; text-align:right; -moz-appearance:textfield;
  }
  .mg-price input::-webkit-outer-spin-button, .mg-price input::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
  .mg-price:focus-within { border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.12); }
  .mg-price-invalid { border-color:#ef4444; background:#fff7f7; box-shadow:0 0 0 3px rgba(239,68,68,.08); }
  .mg-save {
    width:24px; height:24px; border:none; border-radius:4px; background:#0284c7; color:#fff;
    cursor:pointer; font-size:.65rem; opacity:0; visibility:hidden; transition:.15s;
    display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .mg-price-form.mg-dirty .mg-save { opacity:1; visibility:visible; }
  .mg-price-form.mg-dirty .mg-price { border-color:#7dd3fc; background:#f0f9ff; }

  .mg-pos { color:#15803d; }
  .mg-neg { color:#b91c1c; }
  .mg-money { white-space:nowrap; font-weight:700; }
  .mg-strong { white-space:nowrap; font-weight:800; }
  .mg-pct-line { display:flex; align-items:center; gap:5px; font-weight:800; white-space:nowrap; }
  .mg-pct-line i { font-size:.72rem; }
  .mg-pct-line .mg-pct { font-size:.82rem; }
  .mg-meta-line { font-size:.7rem; color:#94a3b8; margin-top:3px; font-weight:700; white-space:nowrap; }
  .mg-utility { font-weight:800; white-space:nowrap; }
  .mg-inv { font-size:.7rem; color:#94a3b8; margin-top:3px; font-weight:700; white-space:nowrap; }

  .mg-suggest {
    display:inline-flex; align-items:center; gap:5px; border:1px solid #bae6fd; background:#f0f9ff;
    color:#0284c7; border-radius:5px; padding:5px 9px; font-size:.72rem; font-weight:800;
    cursor:pointer; white-space:nowrap; transition:.15s;
  }
  .mg-suggest:hover { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .mg-ok { display:inline-flex; align-items:center; gap:5px; color:#16a34a; font-size:.73rem; font-weight:800; white-space:nowrap; }

  .mg-empty { text-align:center; padding:2.6rem 1rem !important; color:#94a3b8; }
  .mg-empty i { font-size:2rem; opacity:.35; display:block; margin-bottom:9px; }
  .mg-empty strong { display:block; color:#475569; font-size:.92rem; margin-bottom:4px; }

  .mg-pagination { padding:12px 16px; border-top:1px solid #eef2f7; }
  .mg-pagination .pagination { margin:0; }

  /* ── Modo oscuro ────────────────────────────────────── */
  body.dark-mode .mg-title, html.dark-mode .mg-title { color:#f1f5f9; }
  body.dark-mode .mg-kpi, html.dark-mode .mg-kpi,
  body.dark-mode .mg-toolbar, html.dark-mode .mg-toolbar,
  body.dark-mode .mg-table-card, html.dark-mode .mg-table-card { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .mg-kpi-highlight, html.dark-mode .mg-kpi-highlight { background:#10202f; border-color:#1e4e6e; }
  body.dark-mode .mg-kpi-alert, html.dark-mode .mg-kpi-alert { background:#2a2413; border-color:#5c4a14; }
  body.dark-mode .mg-kpi-value, html.dark-mode .mg-kpi-value { color:#f1f5f9; }
  body.dark-mode .mg-kpi-sub, html.dark-mode .mg-kpi-sub { color:#94a3b8; }
  body.dark-mode .mg-kpi-head, html.dark-mode .mg-kpi-head { color:#cbd5e1; }
  body.dark-mode .mg-search, html.dark-mode .mg-search,
  body.dark-mode .mg-select, html.dark-mode .mg-select,
  body.dark-mode .mg-seg, html.dark-mode .mg-seg,
  body.dark-mode .mg-btn-select, html.dark-mode .mg-btn-select,
  body.dark-mode .mg-price, html.dark-mode .mg-price { background:#0f1420; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .mg-search input, html.dark-mode .mg-search input,
  body.dark-mode .mg-price input, html.dark-mode .mg-price input { color:#f1f5f9; }
  body.dark-mode .mg-seg a, html.dark-mode .mg-seg a { color:#cbd5e1; }
  body.dark-mode .mg-seg a + a, html.dark-mode .mg-seg a + a { border-color:#334155; }
  body.dark-mode .mg-seg a.active, html.dark-mode .mg-seg a.active { background:#0284c7; color:#fff; }
  body.dark-mode .mg-pill, html.dark-mode .mg-pill { background:#1a1e29; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .mg-pill.active, html.dark-mode .mg-pill.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .mg-btn, html.dark-mode .mg-btn { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .mg-btn-net.active, html.dark-mode .mg-btn-net.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .mg-table thead th, html.dark-mode .mg-table thead th { background:#202534; color:#cbd5e1; border-color:#2c3244; }
  body.dark-mode .mg-table tbody td, html.dark-mode .mg-table tbody td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .mg-table tbody tr:hover td, html.dark-mode .mg-table tbody tr:hover td { background:#202534; }
  body.dark-mode .mg-table tbody tr.mg-row-selected td, html.dark-mode .mg-table tbody tr.mg-row-selected td { background:#102534; }
  body.dark-mode .mg-prod-name, html.dark-mode .mg-prod-name,
  body.dark-mode .mg-stock, html.dark-mode .mg-stock { color:#f1f5f9; }
  body.dark-mode .mg-price-invalid, html.dark-mode .mg-price-invalid { border-color:#ef4444; background:#2a1215; }
  body.dark-mode .mg-price-form.mg-dirty .mg-price, html.dark-mode .mg-price-form.mg-dirty .mg-price { background:#0c2433; border-color:#0284c7; }
  body.dark-mode .mg-suggest, html.dark-mode .mg-suggest { background:#0c2433; border-color:#1e4e6e; color:#7dd3fc; }
  body.dark-mode .mg-bulk, html.dark-mode .mg-bulk { background:#0c1e33; border-color:#1e3a5f; color:#bfdbfe; }
  body.dark-mode .mg-pagination, html.dark-mode .mg-pagination { border-color:#2c3244; }
  body.dark-mode .mg-pos, html.dark-mode .mg-pos { color:#4ade80; }
  body.dark-mode .mg-neg, html.dark-mode .mg-neg { color:#f87171; }
  body.dark-mode .mg-ok, html.dark-mode .mg-ok { color:#4ade80; }
  body.dark-mode .mg-prod-meta, html.dark-mode .mg-prod-meta { color:#94a3b8; }
</style>

<a href="{{ route('dashboard') }}" class="mg-back"><i class="fa-solid fa-arrow-left"></i> Volver al Panel</a>

<div class="mg-head">
  <div>
    <h1 class="mg-title">Tabla de Márgenes y Rentabilidad</h1>
    <p class="mg-sub">Análisis neto por SKU (costo vs PVP), control fiscal de IVA, utilidad potencial en inventario y ajuste directo de precios.</p>
  </div>

  <div class="mg-head-actions">
    <a href="{{ $mgUrl(['iva' => $filtros['neto'] ? 0 : 1]) }}"
       class="mg-btn mg-btn-net {{ $filtros['neto'] ? 'active' : '' }}"
       title="{{ $filtros['neto'] ? 'Cambiar a margen bruto (con IVA)' : 'Cambiar a margen neto (sin IVA)' }}">
      <i class="fa-solid fa-percent"></i>
      {{ $filtros['neto'] ? 'Margen Neto (sin IVA ' . $ivaLabel . '%)' : 'Margen Bruto (con IVA ' . $ivaLabel . '%)' }}
    </a>
    <a href="{{ route('inventario.margenes.csv', request()->query()) }}" class="mg-btn">
      <i class="fa-solid fa-file-csv"></i> Exportar CSV
    </a>
    <a href="{{ route('inventario.margenes.pdf', request()->query()) }}" target="_blank" class="mg-btn">
      <i class="fa-solid fa-print"></i> Imprimir
    </a>
  </div>
</div>

{{-- KPI --}}
<div class="mg-kpis">
  <div class="mg-kpi mg-kpi-highlight">
    <div class="mg-kpi-head">
      <span>Margen Ponderado del Stock</span>
      <i class="fa-solid {{ $resumen['ponderado'] >= 0 ? 'fa-arrow-trend-up mg-ic-blue' : 'fa-arrow-trend-down mg-ic-red' }}"></i>
    </div>
    <div class="mg-kpi-value">{{ number_format($resumen['ponderado'], 1) }}%</div>
    <div class="mg-kpi-sub">{{ $resumen['total'] }} SKUs analizados · Meta mín: <b>{{ $filtros['meta'] }}%</b></div>
  </div>

  <div class="mg-kpi">
    <div class="mg-kpi-head">
      <span>Capital Invertido en Stock</span>
      <i class="fa-solid fa-boxes-stacked mg-ic-gray"></i>
    </div>
    <div class="mg-kpi-value">${{ number_format($resumen['capital'], 2) }}</div>
    <div class="mg-kpi-sub">Costo acumulado de existencias actuales</div>
  </div>

  <div class="mg-kpi">
    <div class="mg-kpi-head">
      <span>Utilidad Potencial en Stock</span>
      <i class="fa-solid fa-circle-check mg-ic-green"></i>
    </div>
    <div class="mg-kpi-value" style="color:{{ $resumen['utilidad'] < 0 ? '#b91c1c' : '#15803d' }}">
      {{ $resumen['utilidad'] < 0 ? '-$' : '$' }}{{ number_format(abs($resumen['utilidad']), 2) }}
    </div>
    <div class="mg-kpi-sub">{{ $resumen['rentables'] }} SKUs rentables</div>
  </div>

  <div class="mg-kpi mg-kpi-alert">
    <div class="mg-kpi-head">
      <span>Requieren Ajuste de Precio</span>
      <i class="fa-solid fa-triangle-exclamation mg-ic-red"></i>
    </div>
    <div class="mg-kpi-value" style="color:#b91c1c">{{ $resumen['requierenAjuste'] }}</div>
    <div class="mg-kpi-sub">{{ $resumen['sinPrecio'] }} sin precio/pérdida · {{ $resumen['bajoMeta'] }} margen bajo</div>
  </div>
</div>

{{-- Filtros --}}
<div class="mg-toolbar">
  <form method="GET" action="{{ route('inventario.margenes') }}" id="mgFilterForm">
    <input type="hidden" name="estado" value="{{ $filtros['estado'] }}">
    <input type="hidden" name="meta" value="{{ $filtros['meta'] }}">
    @if(!$filtros['neto'])
      <input type="hidden" name="iva" value="0">
    @endif

    <div class="mg-filter-row">
      <div class="mg-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="q" value="{{ $filtros['q'] }}" placeholder="Buscar por SKU, código de barras o producto..." autocomplete="off">
        <button type="submit">Buscar</button>
      </div>

      <select name="categoria_id" class="mg-select" onchange="this.form.submit()">
        <option value="">Todas las categorías</option>
        @foreach($categorias as $c)
          <option value="{{ $c->id }}" {{ (string) $filtros['categoriaId'] === (string) $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
        @endforeach
      </select>

      <div class="mg-meta-ctrl">
        <span class="mg-meta-label">Meta mín:</span>
        <div class="mg-seg">
          @foreach([15, 20, 25, 30] as $m)
            <a href="{{ $mgUrl(['meta' => $m]) }}" class="{{ $filtros['meta'] === $m ? 'active' : '' }}">{{ $m }}%</a>
          @endforeach
        </div>
      </div>

      <select name="orden" class="mg-select" onchange="this.form.submit()">
        <option value="menor_margen"  {{ $filtros['orden'] === 'menor_margen' ? 'selected' : '' }}>↑ Menor margen % primero</option>
        <option value="mayor_margen"  {{ $filtros['orden'] === 'mayor_margen' ? 'selected' : '' }}>↓ Mayor margen % primero</option>
        <option value="mayor_utilidad" {{ $filtros['orden'] === 'mayor_utilidad' ? 'selected' : '' }}>Mayor utilidad primero</option>
        <option value="stock"         {{ $filtros['orden'] === 'stock' ? 'selected' : '' }}>Mayor stock primero</option>
        <option value="nombre"        {{ $filtros['orden'] === 'nombre' ? 'selected' : '' }}>Nombre A–Z</option>
      </select>
    </div>
  </form>

  <div class="mg-under-row">
    <div class="mg-pills">
      <a href="{{ $mgUrl(['estado' => 'todos']) }}" class="mg-pill {{ $filtros['estado'] === 'todos' ? 'active' : '' }}">Todos ({{ $resumen['total'] }})</a>
      <a href="{{ $mgUrl(['estado' => 'sin_precio']) }}" class="mg-pill {{ $filtros['estado'] === 'sin_precio' ? 'active' : '' }}">Sin precio / Pérdida ({{ $resumen['sinPrecio'] }})</a>
      <a href="{{ $mgUrl(['estado' => 'bajo_meta']) }}" class="mg-pill {{ $filtros['estado'] === 'bajo_meta' ? 'active' : '' }}">Margen bajo ({{ $resumen['bajoMeta'] }})</a>
      <a href="{{ $mgUrl(['estado' => 'rentables']) }}" class="mg-pill {{ $filtros['estado'] === 'rentables' ? 'active' : '' }}">Rentables ({{ $resumen['rentables'] }})</a>
    </div>
    <div class="mg-under-actions">
      <div class="mg-hint">Edita el PVP en la fila para simular la rentabilidad antes de guardar.</div>
      <button type="button" class="mg-btn-select" onclick="mgSeleccionarBajoMeta()" title="Marcar los productos que no alcanzan la meta de margen">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Seleccionar bajo meta
      </button>
    </div>
  </div>
</div>

{{-- Barra de selección --}}
<div class="mg-bulk" id="mgBulk">
  <i class="fa-solid fa-square-check"></i>
  <span><b id="mgBulkCount">0</b> producto(s) seleccionados</span>
  <span class="spacer"></span>
  <button type="button" class="mg-bulk-btn" onclick="mgFijarSeleccionados()">
    <i class="fa-solid fa-tag"></i> Fijar precio sugerido
  </button>
  <button type="button" class="mg-bulk-clear" onclick="mgLimpiarSeleccion()">Limpiar selección</button>
</div>

<form method="POST" action="{{ route('inventario.margenes.fijar') }}" id="mgBulkForm" style="display:none">
  @csrf
  <input type="hidden" name="meta" value="{{ $filtros['meta'] }}">
  @if(!$filtros['neto'])
    <input type="hidden" name="iva" value="0">
  @endif
  <div id="mgBulkIds"></div>
</form>

{{-- Tabla --}}
<div class="mg-table-card">
  <div class="mg-table-wrap">
    <table class="mg-table">
      <thead>
        <tr>
          <th style="width:34px">
            <input type="checkbox" class="mg-check" id="mgCheckAll" title="Seleccionar todos">
          </th>
          <th>SKU / Producto</th>
          <th class="mg-center" style="width:76px">Stock</th>
          <th class="mg-right" style="width:88px">Compra ($)</th>
          <th style="width:112px">Venta PVP ($)</th>
          <th class="mg-right" style="width:96px">Venta Neta</th>
          <th class="mg-right" style="width:96px">Margen ($)</th>
          <th style="width:112px">Margen % / Markup</th>
          <th class="mg-right" style="width:108px">Utilidad Stock</th>
          <th class="mg-right" style="width:106px">Sugerido</th>
        </tr>
      </thead>
      <tbody>
        @forelse($productos as $f)
          @php
            $p = $f['producto'];
            $gravado = ((int) $p->exento === 1) ? 'Exento' : 'Gravado ' . $ivaLabel . '%';
          @endphp
          <tr data-estado="{{ $f['estado'] }}"
              data-ajuste="{{ $f['estado'] !== 'rentable' ? 1 : 0 }}"
              data-costo="{{ $f['costo'] }}"
              data-stock="{{ (int) $p->stock }}"
              data-factor="{{ $f['exento'] ? 1 : 1 + ($ivaPorc / 100) }}">
            <td>
              <input type="checkbox" class="mg-check mg-row-check" value="{{ $p->id }}">
            </td>

            <td>
              <div class="mg-prod-name">{{ $p->nombre }}</div>
              <div class="mg-prod-meta">
                {{ $p->sku ?: 'Sin SKU' }} · {{ $p->categoria->nombre ?? 'Sin categoría' }} ·
                <span class="{{ $f['exento'] ? 'mg-exento' : 'mg-gravado' }}">{{ $gravado }}</span>
              </div>
            </td>

            <td class="mg-center"><span class="mg-stock">{{ (int) $p->stock }} <small>u.</small></span></td>

            <td class="mg-right mg-muted">${{ number_format($f['costo'], 2) }}</td>

            <td>
              <form method="POST" action="{{ route('inventario.margenes.precio', $p->id) }}" class="mg-price-form">
                @csrf
                @method('PATCH')
                <div class="mg-price {{ $f['pvp'] <= 0 ? 'mg-price-invalid' : '' }}">
                  <span>$</span>
                  <input type="number" name="precio_venta" step="0.01" min="0" inputmode="decimal"
                         value="{{ number_format($f['pvp'], 2, '.', '') }}"
                         oninput="mgPreview(this)" onkeydown="mgPriceKey(event, this)">
                  <button type="submit" class="mg-save" title="Guardar precio de venta">
                    <i class="fa-solid fa-check"></i>
                  </button>
                </div>
              </form>
            </td>

            <td class="mg-right"><span class="mg-neta mg-money">${{ number_format($f['venta_neta'], 2) }}</span></td>

            <td class="mg-right">
              <span class="mg-margin mg-strong {{ $f['margen'] < 0 ? 'mg-neg' : ($f['margen'] > 0 ? 'mg-pos' : '') }}">
                {{ $f['margen'] < 0 ? '-$' : '+$' }}{{ number_format(abs($f['margen']), 2) }}
              </span>
            </td>

            <td>
              <div class="mg-pct-line">
                <i class="fa-solid {{ $f['margen'] < 0 ? 'fa-arrow-trend-down mg-neg' : 'fa-arrow-trend-up mg-pos' }}"></i>
                <span class="mg-pct {{ $f['margen'] < 0 ? 'mg-neg' : ($f['margen'] > 0 ? 'mg-pos' : 'mg-muted') }}">{{ number_format($f['margen_pct'], 1) }}%</span>
              </div>
              <div class="mg-meta-line">
                @if($f['pvp'] <= 0)
                  <span class="mg-neg">Sin precio</span>
                @else
                  <span class="mg-markup {{ $f['markup'] < 0 ? 'mg-neg' : 'mg-pos' }}">Markup {{ $f['markup'] >= 0 ? '+' : '' }}{{ number_format($f['markup'], 0) }}%</span>
                @endif
              </div>
            </td>

            <td class="mg-right">
              <div class="mg-utility {{ $f['utilidad'] < 0 ? 'mg-neg' : ($f['utilidad'] > 0 ? 'mg-pos' : '') }}">
                {{ $f['utilidad'] < 0 ? '-$' : '+$' }}{{ number_format(abs($f['utilidad']), 2) }}
              </div>
              <div class="mg-inv">Inv: ${{ number_format($f['capital'], 2) }}</div>
            </td>

            <td class="mg-right">
              <span class="mg-ok" style="{{ $f['estado'] === 'rentable' ? '' : 'display:none' }}">
                <i class="fa-solid fa-check"></i> Meta OK
              </span>
              <button type="button" class="mg-suggest"
                      style="{{ $f['estado'] !== 'rentable' ? '' : 'display:none' }}"
                      data-precio="{{ number_format($f['sugerido'], 2, '.', '') }}"
                      onclick="mgFijar(this)"
                      title="Cargar el precio sugerido y guardarlo">
                Fijar ${{ number_format($f['sugerido'], 2) }}
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="mg-empty">
              <i class="fa-solid fa-magnifying-glass"></i>
              <strong>Sin productos para los filtros seleccionados</strong>
              Prueba con otra categoría, otro estado o limpia la búsqueda.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mg-pagination">
    {{ $productos->links() }}
  </div>
</div>

<script>
  const MG_META = {{ $filtros['meta'] }};
  const MG_NETO = {{ $filtros['neto'] ? 'true' : 'false' }};

  const mgFmt = (v) => Math.abs(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const mgMoneySigned = (v) => (v < 0 ? '-$' : '+$') + mgFmt(v);

  function mgPreview(input) {
    const form = input.closest('.mg-price-form');
    const row  = input.closest('tr');
    const box  = input.closest('.mg-price');

    const costo  = parseFloat(row.dataset.costo) || 0;
    const stock  = parseInt(row.dataset.stock, 10) || 0;
    const factor = parseFloat(row.dataset.factor) || 1;
    const pvp    = Math.max(0, parseFloat(input.value) || 0);

    const neta   = MG_NETO ? (factor > 0 ? pvp / factor : 0) : pvp;
    const margen = neta - costo;
    const pct    = neta > 0 ? (margen / neta) * 100 : 0;
    const markup = costo > 0 ? (margen / costo) * 100 : 0;
    const util   = margen * stock;

    box.classList.toggle('mg-price-invalid', pvp <= 0);
    form.classList.add('mg-dirty');

    row.querySelector('.mg-neta').textContent = '$' + mgFmt(neta);

    const m = row.querySelector('.mg-margin');
    m.textContent = mgMoneySigned(margen);
    m.classList.toggle('mg-pos', margen > 0);
    m.classList.toggle('mg-neg', margen < 0);

    const pctEl = row.querySelector('.mg-pct');
    pctEl.textContent = pct.toFixed(1) + '%';
    pctEl.classList.toggle('mg-pos', margen > 0);
    pctEl.classList.toggle('mg-neg', margen < 0);
    pctEl.classList.toggle('mg-muted', margen === 0);

    const trend = row.querySelector('.mg-pct-line i');
    trend.classList.toggle('fa-arrow-trend-down', margen < 0);
    trend.classList.toggle('fa-arrow-trend-up', margen >= 0);
    trend.classList.toggle('mg-neg', margen < 0);
    trend.classList.toggle('mg-pos', margen >= 0);

    const metaLine = row.querySelector('.mg-meta-line');
    if (pvp <= 0) {
      metaLine.innerHTML = '<span class="mg-neg">Sin precio</span>';
    } else {
      metaLine.innerHTML = '<span class="mg-markup ' + (markup < 0 ? 'mg-neg' : 'mg-pos') + '">Markup ' + (markup >= 0 ? '+' : '') + Math.round(markup) + '%</span>';
    }

    const u = row.querySelector('.mg-utility');
    u.textContent = mgMoneySigned(util);
    u.classList.toggle('mg-pos', util > 0);
    u.classList.toggle('mg-neg', util < 0);

    const estado = (pvp <= 0 || margen <= 0) ? 'sin_precio' : (pct < MG_META ? 'bajo_meta' : 'rentable');
    row.dataset.estado = estado;
    row.dataset.ajuste = estado === 'rentable' ? '0' : '1';

    const ok = row.querySelector('.mg-ok');
    const sug = row.querySelector('.mg-suggest');
    if (ok && sug) {
      ok.style.display = estado === 'rentable' ? 'inline-flex' : 'none';
      sug.style.display = estado === 'rentable' ? 'none' : 'inline-block';
    }
  }

  function mgPriceKey(event, input) {
    if (event.key === 'Enter') {
      event.preventDefault();
      mgPreview(input);
      input.closest('form').requestSubmit();
    }
    if (event.key === 'Escape') {
      input.value = input.defaultValue;
      mgPreview(input);
      input.blur();
    }
  }

  function mgFijar(btn) {
    const row = btn.closest('tr');
    const input = row.querySelector('input[name="precio_venta"]');
    input.value = btn.dataset.precio;
    mgPreview(input);
    input.closest('form').requestSubmit();
  }

  function mgUpdateBulk() {
    const checks = [...document.querySelectorAll('.mg-row-check')];
    const selected = checks.filter((c) => c.checked);
    const bar = document.getElementById('mgBulk');
    bar.classList.toggle('show', selected.length > 0);
    document.getElementById('mgBulkCount').textContent = selected.length;

    const all = document.getElementById('mgCheckAll');
    if (all) {
      all.checked = checks.length > 0 && selected.length === checks.length;
      all.indeterminate = selected.length > 0 && selected.length < checks.length;
    }

    checks.forEach((c) => c.closest('tr').classList.toggle('mg-row-selected', c.checked));
  }

  document.getElementById('mgCheckAll')?.addEventListener('change', (e) => {
    document.querySelectorAll('.mg-row-check').forEach((c) => { c.checked = e.target.checked; });
    mgUpdateBulk();
  });

  document.querySelectorAll('.mg-row-check').forEach((c) => c.addEventListener('change', mgUpdateBulk));

  function mgSeleccionarBajoMeta() {
    document.querySelectorAll('.mg-row-check').forEach((c) => {
      c.checked = c.closest('tr').dataset.ajuste === '1';
    });
    mgUpdateBulk();
  }

  function mgLimpiarSeleccion() {
    document.querySelectorAll('.mg-row-check').forEach((c) => { c.checked = false; });
    mgUpdateBulk();
  }

  function mgFijarSeleccionados() {
    const ids = [...document.querySelectorAll('.mg-row-check')].filter((c) => c.checked).map((c) => c.value);
    if (!ids.length) return;

    const form = document.getElementById('mgBulkForm');
    const cont = document.getElementById('mgBulkIds');
    cont.innerHTML = '';
    form.querySelector('input[name="meta"]').value = MG_META;
    ids.forEach((id) => {
      const i = document.createElement('input');
      i.type = 'hidden';
      i.name = 'ids[]';
      i.value = id;
      cont.appendChild(i);
    });
    form.submit();
  }
</script>
@endsection
