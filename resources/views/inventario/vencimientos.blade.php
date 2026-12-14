@extends('layouts.main')
@section('title', 'Control de Vencimientos')

@section('content')
@php
  $estados = [
    'vencido'    => ['VENCIDO',    'vc-badge-red'],
    'por_vencer' => ['POR VENCER', 'vc-badge-amber'],
    'vigente'    => ['VIGENTE',    'vc-badge-green'],
    'sin_fecha'  => ['SIN FECHA',  'vc-badge-gray'],
    'retirado'   => ['RETIRADO',   'vc-badge-slate'],
  ];

  $base = array_filter([
    'q'            => $filtros['q'] !== '' ? $filtros['q'] : null,
    'categoria_id' => $filtros['categoriaId'],
    'bodega'       => $filtros['bodega'] !== '' ? $filtros['bodega'] : null,
    'dias'         => $filtros['dias'] !== 30 ? $filtros['dias'] : null,
    'per_page'     => $filtros['perPage'] !== 25 ? $filtros['perPage'] : null,
  ], fn ($v) => $v !== null && $v !== '');

  $pillUrl = fn (string $estado) => route('inventario.vencimientos', $estado === 'todos' ? $base : array_merge($base, ['estado' => $estado]));
@endphp

<style>
  /* ── Encabezado ─────────────────────────────────────── */
  .vc-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.9rem; color:#64748b; margin-bottom:6px; }
  .vc-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
  .vc-breadcrumb a:hover { text-decoration:underline; }
  .vc-breadcrumb .sep { color:#94a3b8; }
  .vc-breadcrumb .current { color:#0f172a; font-weight:700; }

  .vc-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
  .vc-title { font-size:1.9rem; font-weight:800; color:#0f172a; margin:0; letter-spacing:-.4px; }
  .vc-sub { margin-top:6px; color:#64748b; font-size:.86rem; font-weight:600; }
  .vc-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .vc-btn {
    display:inline-flex; align-items:center; gap:7px; padding:9px 14px; border-radius:7px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-weight:700; font-size:.84rem;
    cursor:pointer; text-decoration:none; white-space:nowrap; transition:.15s; line-height:1.2;
  }
  .vc-btn:hover { background:#f1f5f9; border-color:#94a3b8; }
  .vc-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .vc-btn-primary:hover { background:#0369a1; border-color:#0369a1; }
  .vc-btn-danger { background:#fff; border-color:#fecaca; color:#b91c1c; }
  .vc-btn-danger:hover { background:#fef2f2; border-color:#fca5a5; }
  .vc-btn:disabled { opacity:.45; cursor:not-allowed; }

  /* ── Tarjetas KPI ───────────────────────────────────── */
  .vc-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:16px; }
  @media (max-width:1100px) { .vc-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:560px)  { .vc-kpis { grid-template-columns:1fr; } }

  .vc-kpi {
    background:#fff; border:1px solid #e2e8f0; border-radius:9px; padding:14px 16px;
    box-shadow:0 1px 2px rgba(15,23,42,.04); min-height:108px; display:flex; flex-direction:column;
  }
  .vc-kpi-head { display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:.78rem; font-weight:700; color:#64748b; }
  .vc-kpi-head i { font-size:1rem; }
  .vc-ic-blue  { color:#0284c7; }
  .vc-ic-green { color:#16a34a; }
  .vc-ic-amber { color:#d97706; }
  .vc-ic-red   { color:#dc2626; }
  .vc-kpi-value { font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.15; margin-top:8px; }
  .vc-kpi-sub { margin-top:auto; font-size:.75rem; color:#64748b; font-weight:600; padding-top:8px; }

  /* ── Barra de filtros ───────────────────────────────── */
  .vc-toolbar {
    background:#fff; border:1px solid #e2e8f0; border-radius:9px; padding:14px 16px;
    margin-bottom:16px; box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .vc-filter-row { display:grid; grid-template-columns:minmax(240px,1.6fr) minmax(170px,1fr) 170px minmax(150px,.9fr) auto; gap:10px; align-items:center; }
  @media (max-width:1150px) { .vc-filter-row { grid-template-columns:1fr 1fr; } }
  @media (max-width:640px)  { .vc-filter-row { grid-template-columns:1fr; } }

  .vc-search { display:flex; align-items:center; gap:8px; height:42px; border:1px solid #cbd5e1; border-radius:7px; padding:0 6px 0 12px; background:#fff; }
  .vc-search > i { color:#94a3b8; font-size:.82rem; }
  .vc-search input { flex:1; min-width:0; border:none; outline:none; background:transparent; font-size:.85rem; color:#0f172a; }
  .vc-search input::placeholder { color:#94a3b8; }
  .vc-search button { border:none; background:#0284c7; color:#fff; font-weight:800; font-size:.78rem; border-radius:5px; padding:8px 11px; cursor:pointer; }
  .vc-search button:hover { background:#0369a1; }

  .vc-select, .vc-input {
    width:100%; height:42px; border:1px solid #cbd5e1; border-radius:7px; background:#fff;
    color:#334155; font-size:.85rem; font-weight:600; padding:0 10px; outline:none;
  }
  .vc-input { padding:0 12px; }
  .vc-select:focus, .vc-input:focus, .vc-search:focus-within {
    border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.13);
  }

  .vc-filter-row2 { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-top:13px; }
  .vc-pills { display:flex; gap:7px; flex-wrap:wrap; }
  .vc-pill {
    display:inline-flex; align-items:center; gap:5px; border:1px solid #e2e8f0; background:#fff; color:#64748b;
    border-radius:99px; padding:6px 12px; font-size:.76rem; font-weight:800; cursor:pointer;
    text-decoration:none; transition:.15s; white-space:nowrap;
  }
  .vc-pill:hover { background:#f8fafc; color:#334155; }
  .vc-pill.active { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .vc-pill b { font-weight:800; }
  .vc-pill .dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
  .vc-dot-red { background:#dc2626; } .vc-dot-amber { background:#d97706; }
  .vc-dot-green { background:#16a34a; } .vc-dot-gray { background:#94a3b8; }
  .vc-tools-right { display:flex; align-items:center; gap:10px; font-size:.78rem; color:#64748b; font-weight:600; }
  .vc-perpage { height:34px; border:1px solid #cbd5e1; border-radius:6px; background:#fff; padding:0 8px; font-size:.78rem; font-weight:700; color:#334155; outline:none; }

  /* ── Tabla ──────────────────────────────────────────── */
  .vc-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.05); }
  .vc-table-wrap { overflow-x:auto; }
  .vc-table { width:100%; min-width:1080px; border-collapse:collapse; }
  .vc-table thead th { background:#1e293b; color:#fff; font-size:.74rem; font-weight:800; text-align:left; padding:12px; white-space:nowrap; }
  .vc-table tbody td { padding:11px 12px; border-bottom:1px solid #eef2f7; font-size:.84rem; vertical-align:middle; color:#0f172a; }
  .vc-table tbody tr:last-child td { border-bottom:none; }
  .vc-table tbody tr:hover td { background:#f8fafc; }

  .vc-lote { font-weight:800; color:#0f172a; font-size:.82rem; white-space:nowrap; }
  .vc-lote-sub { font-size:.71rem; color:#94a3b8; margin-top:3px; font-weight:600; }
  .vc-prod-name { font-weight:800; color:#0f172a; line-height:1.25; }
  .vc-prod-meta { font-size:.72rem; color:#94a3b8; margin-top:3px; font-weight:600; }
  .vc-money { white-space:nowrap; color:#334155; font-weight:600; }
  .vc-money-strong { white-space:nowrap; color:#0f172a; font-weight:800; }
  .vc-qty { font-weight:800; color:#0f172a; white-space:nowrap; }
  .vc-qty small { font-weight:600; color:#94a3b8; font-size:.72rem; }
  .vc-muted { color:#94a3b8; }

  .vc-badge { display:inline-block; padding:4px 9px; border-radius:5px; font-size:.7rem; font-weight:800; white-space:nowrap; }
  .vc-badge-red   { background:#fee2e2; color:#b91c1c; }
  .vc-badge-amber { background:#fef3c7; color:#b45309; }
  .vc-badge-green { background:#dcfce7; color:#15803d; }
  .vc-badge-gray  { background:#f1f5f9; color:#64748b; }
  .vc-badge-slate { background:#e2e8f0; color:#334155; }
  .vc-promo-tag {
    display:inline-block; margin-top:4px; padding:2px 6px; border-radius:4px;
    background:#ede9fe; color:#6d28d9; font-size:.66rem; font-weight:800; white-space:nowrap;
  }

  .vc-days { display:inline-block; padding:3px 8px; border-radius:99px; font-size:.72rem; font-weight:800; white-space:nowrap; }
  .vc-days-red   { background:#fee2e2; color:#b91c1c; }
  .vc-days-amber { background:#fef3c7; color:#b45309; }
  .vc-days-green { background:#dcfce7; color:#15803d; }
  .vc-days-none  { background:#f1f5f9; color:#94a3b8; }

  /* ── Menú de acciones ───────────────────────────────── */
  .vc-actions { position:relative; text-align:right; }
  .vc-menu-btn {
    width:32px; height:32px; border:1px solid #e2e8f0; background:#fff; border-radius:6px;
    color:#475569; cursor:pointer; font-size:.9rem; display:inline-flex; align-items:center; justify-content:center;
  }
  .vc-menu-btn:hover { background:#f1f5f9; border-color:#cbd5e1; }
  .vc-menu {
    display:none; position:absolute; right:0; top:38px; z-index:40; min-width:208px;
    background:#fff; border:1px solid #e2e8f0; border-radius:8px; box-shadow:0 12px 30px rgba(15,23,42,.16);
    padding:5px; text-align:left;
  }
  .vc-menu.open { display:block; }
  .vc-menu-item {
    display:flex; align-items:center; gap:9px; width:100%; padding:9px 10px; border:none; background:none;
    color:#334155; font-size:.8rem; font-weight:700; border-radius:5px; cursor:pointer; text-decoration:none; white-space:nowrap;
  }
  .vc-menu-item:hover { background:#f1f5f9; }
  .vc-menu-item i { width:15px; text-align:center; color:#64748b; }
  .vc-menu-item.danger { color:#b91c1c; }
  .vc-menu-item.danger i { color:#dc2626; }
  .vc-menu-item.danger:hover { background:#fef2f2; }
  .vc-menu-sep { height:1px; background:#eef2f7; margin:4px 6px; }
  .vc-readonly { font-size:.74rem; color:#94a3b8; font-weight:700; }

  .vc-empty { text-align:center; padding:2.75rem 1rem !important; color:#94a3b8; }
  .vc-empty i { font-size:2rem; opacity:.35; display:block; margin-bottom:9px; }
  .vc-empty strong { display:block; color:#475569; font-size:.92rem; margin-bottom:4px; }

  .vc-note {
    display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:16px;
    background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:10px 14px;
    font-size:.82rem; font-weight:600; color:#1e40af;
  }
  .vc-note i { color:#0284c7; }
  .vc-note a { margin-left:auto; color:#0369a1; font-weight:800; text-decoration:none; white-space:nowrap; }
  .vc-note a:hover { text-decoration:underline; }

  .vc-pagination { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; padding:12px 16px; border-top:1px solid #eef2f7; font-size:.8rem; color:#64748b; font-weight:600; }
  .vc-pagination .pagination { margin:0; }

  /* ── Modales ────────────────────────────────────────── */
  .vc-modal-title { display:flex; align-items:center; gap:9px; font-size:.95rem; font-weight:800; color:#0f172a; }
  .vc-modal-title i { color:#0284c7; }
  .vc-field { margin-bottom:13px; }
  .vc-field label { display:block; font-size:.78rem; font-weight:800; color:#334155; margin-bottom:5px; }
  .vc-field .hint { font-size:.72rem; color:#94a3b8; font-weight:600; margin-top:4px; }
  .vc-summary-box { background:#f8fafc; border:1px solid #e2e8f0; border-radius:7px; padding:11px 13px; font-size:.82rem; color:#334155; margin-bottom:14px; }
  .vc-summary-box strong { color:#0f172a; }
  .vc-summary-box .muted { color:#94a3b8; }
  .vc-promo-preview { display:flex; justify-content:space-between; align-items:center; gap:10px; background:#f5f3ff; border:1px solid #ddd6fe; border-radius:7px; padding:10px 13px; margin-top:2px; }
  .vc-promo-preview span { font-size:.76rem; font-weight:700; color:#6d28d9; }
  .vc-promo-preview strong { font-size:1.05rem; font-weight:900; color:#5b21b6; }
  .vc-warning { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:7px; padding:11px 13px; font-size:.82rem; font-weight:600; }

  /* ── Modo oscuro ────────────────────────────────────── */
  body.dark-mode .vc-title, html.dark-mode .vc-title { color:#f1f5f9; }
  body.dark-mode .vc-kpi, html.dark-mode .vc-kpi,
  body.dark-mode .vc-toolbar, html.dark-mode .vc-toolbar,
  body.dark-mode .vc-table-card, html.dark-mode .vc-table-card { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .vc-kpi-value, html.dark-mode .vc-kpi-value { color:#f1f5f9; }
  body.dark-mode .vc-table tbody td, html.dark-mode .vc-table tbody td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .vc-table tbody tr:hover td, html.dark-mode .vc-table tbody tr:hover td { background:#202534; }
  body.dark-mode .vc-lote, html.dark-mode .vc-lote,
  body.dark-mode .vc-prod-name, html.dark-mode .vc-prod-name,
  body.dark-mode .vc-qty, html.dark-mode .vc-qty,
  body.dark-mode .vc-money-strong, html.dark-mode .vc-money-strong { color:#f1f5f9; }
  body.dark-mode .vc-search, html.dark-mode .vc-search,
  body.dark-mode .vc-select, html.dark-mode .vc-select,
  body.dark-mode .vc-input, html.dark-mode .vc-input,
  body.dark-mode .vc-perpage, html.dark-mode .vc-perpage { background:#0f1420; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .vc-search input, html.dark-mode .vc-search input { color:#f1f5f9; }
  body.dark-mode .vc-pill, html.dark-mode .vc-pill { background:#1a1e29; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .vc-pill.active, html.dark-mode .vc-pill.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .vc-btn, html.dark-mode .vc-btn { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .vc-menu-btn, html.dark-mode .vc-menu-btn { background:#1a1e29; border-color:#334155; color:#cbd5e1; }
  body.dark-mode .vc-menu, html.dark-mode .vc-menu { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .vc-menu-item, html.dark-mode .vc-menu-item { color:#e2e8f0; }
  body.dark-mode .vc-menu-item:hover, html.dark-mode .vc-menu-item:hover { background:#202534; }
  body.dark-mode .vc-summary-box, html.dark-mode .vc-summary-box { background:#0f1420; border-color:#334155; color:#cbd5e1; }
  body.dark-mode .vc-pagination, html.dark-mode .vc-pagination { border-color:#2c3244; }
  body.dark-mode .vc-breadcrumb .current, html.dark-mode .vc-breadcrumb .current { color:#f1f5f9; }

  body.dark-mode .vc-badge-red, html.dark-mode .vc-badge-red,
  body.dark-mode .vc-days-red, html.dark-mode .vc-days-red { background:#7f1d1d; color:#fecaca; }
  body.dark-mode .vc-badge-amber, html.dark-mode .vc-badge-amber,
  body.dark-mode .vc-days-amber, html.dark-mode .vc-days-amber { background:#78350f; color:#fde68a; }
  body.dark-mode .vc-badge-green, html.dark-mode .vc-badge-green,
  body.dark-mode .vc-days-green, html.dark-mode .vc-days-green { background:#14532d; color:#bbf7d0; }
  body.dark-mode .vc-badge-gray, html.dark-mode .vc-badge-gray,
  body.dark-mode .vc-days-none, html.dark-mode .vc-days-none { background:#334155; color:#cbd5e1; }
  body.dark-mode .vc-badge-slate, html.dark-mode .vc-badge-slate { background:#475569; color:#e2e8f0; }
  body.dark-mode .vc-promo-tag, html.dark-mode .vc-promo-tag { background:#4c1d95; color:#ddd6fe; }

  body.dark-mode .vc-kpi-sub, html.dark-mode .vc-kpi-sub { color:#94a3b8; }
  body.dark-mode #vcFechaModal .modal, html.dark-mode #vcFechaModal .modal,
  body.dark-mode #vcPromoModal .modal, html.dark-mode #vcPromoModal .modal,
  body.dark-mode #vcRetirarModal .modal, html.dark-mode #vcRetirarModal .modal { background:#1a1e29; border:1px solid #2c3244; }
  body.dark-mode .vc-modal-title, html.dark-mode .vc-modal-title { color:#f1f5f9; }
  body.dark-mode .vc-field label, html.dark-mode .vc-field label { color:#cbd5e1; }
  body.dark-mode .vc-summary-box strong, html.dark-mode .vc-summary-box strong { color:#f1f5f9; }
  body.dark-mode .vc-promo-preview, html.dark-mode .vc-promo-preview { background:#2e1065; border-color:#4c1d95; }
  body.dark-mode .vc-promo-preview span, html.dark-mode .vc-promo-preview span { color:#c4b5fd; }
  body.dark-mode .vc-promo-preview strong, html.dark-mode .vc-promo-preview strong { color:#ddd6fe; }
  body.dark-mode .vc-warning, html.dark-mode .vc-warning { background:#450a0a; border-color:#7f1d1d; color:#fecaca; }
  body.dark-mode .vc-note, html.dark-mode .vc-note { background:#0c1e33; border-color:#1e3a5f; color:#bfdbfe; }
  body.dark-mode .vc-note a, html.dark-mode .vc-note a { color:#7dd3fc; }
</style>

<div class="vc-breadcrumb">
  <a href="{{ route('inventario.stock') }}">Inventario</a>
  <span class="sep">/</span>
  <span class="current">Vencimientos</span>
</div>

<div class="vc-head">
  <div>
    <h1 class="vc-title">Control de Vencimientos</h1>
    <div class="vc-sub">
      {{ now()->format('d/m/Y') }}
      · Responsable: {{ session('user.nombre', 'Administrador') }}
      · {{ $filtros['bodega'] !== '' ? $filtros['bodega'] : 'Todas las bodegas' }}
      · {{ $resumen['total'] }} lotes en control
    </div>
  </div>

  <div class="vc-head-actions">
    <a href="{{ route('inventario.vencimientos.csv', request()->query()) }}" class="vc-btn">
      <i class="fa-solid fa-file-csv"></i> Exportar CSV
    </a>
    <a href="{{ route('inventario.vencimientos.pdf', request()->query()) }}" target="_blank" class="vc-btn">
      <i class="fa-solid fa-print"></i> Imprimir / PDF
    </a>
    <a href="{{ route('inventario.stock') }}" class="vc-btn">
      <i class="fa-solid fa-arrow-left"></i> Volver
    </a>
  </div>
</div>

{{-- KPI --}}
<div class="vc-kpis">
  <div class="vc-kpi">
    <div class="vc-kpi-head"><span>Lotes Vencidos</span><i class="fa-solid fa-circle-exclamation vc-ic-red"></i></div>
    <div class="vc-kpi-value">{{ $resumen['vencidos'] }}</div>
    <div class="vc-kpi-sub">{{ $resumen['unidadesVencidas'] }} unidades requieren retiro inmediato</div>
  </div>
  <div class="vc-kpi">
    <div class="vc-kpi-head"><span>Por Vencer</span><i class="fa-solid fa-hourglass-half vc-ic-amber"></i></div>
    <div class="vc-kpi-value">{{ $resumen['porVencer'] }}</div>
    <div class="vc-kpi-sub">Próximos {{ $filtros['dias'] }} días</div>
  </div>
  <div class="vc-kpi">
    <div class="vc-kpi-head"><span>Lotes Vigentes</span><i class="fa-solid fa-circle-check vc-ic-green"></i></div>
    <div class="vc-kpi-value">{{ $resumen['vigentes'] }}</div>
    <div class="vc-kpi-sub">Con más de {{ $filtros['dias'] }} días de vida útil</div>
  </div>
  <div class="vc-kpi">
    <div class="vc-kpi-head"><span>Valor en Riesgo</span><i class="fa-solid fa-sack-dollar vc-ic-blue"></i></div>
    <div class="vc-kpi-value">${{ number_format($resumen['valorRiesgo'], 2) }}</div>
    <div class="vc-kpi-sub">Costo de lotes vencidos y por vencer</div>
  </div>
</div>

{{-- Aviso de lotes sin fecha --}}
@if($resumen['sinFecha'] > 0)
  <div class="vc-note">
    <i class="fa-regular fa-calendar-plus"></i>
    <span>{{ $resumen['sinFecha'] }} {{ $resumen['sinFecha'] === 1 ? 'lote no tiene' : 'lotes no tienen' }} fecha de caducidad registrada. Agrégala desde el menú de acciones para incluirlos en el control.</span>
    <a href="{{ $pillUrl('sin_fecha') }}">Ver lotes sin fecha →</a>
  </div>
@endif

{{-- Filtros --}}
<div class="vc-toolbar">
  <form method="GET" action="{{ route('inventario.vencimientos') }}" id="vcFilterForm">
    <input type="hidden" name="estado" value="{{ $filtros['estado'] }}">
    <div class="vc-filter-row">
      <div class="vc-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="q" value="{{ $filtros['q'] }}" placeholder="Buscar producto, SKU o lote..." autocomplete="off">
        <button type="submit">Buscar</button>
      </div>

      <select name="categoria_id" class="vc-select" onchange="this.form.submit()">
        <option value="">Todas las categorías</option>
        @foreach($categorias as $c)
          <option value="{{ $c->id }}" {{ (string) $filtros['categoriaId'] === (string) $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
        @endforeach
      </select>

      <select name="dias" class="vc-select" onchange="this.form.submit()" title="Rango para considerar un lote próximo a vencer">
        @foreach([7, 15, 30, 60, 90] as $d)
          <option value="{{ $d }}" {{ $filtros['dias'] === $d ? 'selected' : '' }}>Vence en {{ $d }} días</option>
        @endforeach
      </select>

      <select name="bodega" class="vc-select" onchange="this.form.submit()">
        <option value="">Todas las bodegas</option>
        @foreach($bodegas as $b)
          <option value="{{ $b }}" {{ $filtros['bodega'] === $b ? 'selected' : '' }}>{{ $b }}</option>
        @endforeach
      </select>

      <a href="{{ route('inventario.vencimientos') }}" class="vc-btn" title="Limpiar filtros">
        <i class="fa-solid fa-filter-circle-xmark"></i> Limpiar
      </a>
    </div>
  </form>

  <div class="vc-filter-row2">
    <div class="vc-pills">
      <a href="{{ $pillUrl('todos') }}" class="vc-pill {{ $filtros['estado'] === 'todos' ? 'active' : '' }}">Todos <b>({{ $resumen['total'] }})</b></a>
      <a href="{{ $pillUrl('vencidos') }}" class="vc-pill {{ $filtros['estado'] === 'vencidos' ? 'active' : '' }}"><span class="dot vc-dot-red"></span> Vencidos <b>({{ $resumen['vencidos'] }})</b></a>
      <a href="{{ $pillUrl('por_vencer') }}" class="vc-pill {{ $filtros['estado'] === 'por_vencer' ? 'active' : '' }}"><span class="dot vc-dot-amber"></span> Por vencer <b>({{ $resumen['porVencer'] }})</b></a>
      <a href="{{ $pillUrl('vigentes') }}" class="vc-pill {{ $filtros['estado'] === 'vigentes' ? 'active' : '' }}"><span class="dot vc-dot-green"></span> Vigentes <b>({{ $resumen['vigentes'] }})</b></a>
      <a href="{{ $pillUrl('sin_fecha') }}" class="vc-pill {{ $filtros['estado'] === 'sin_fecha' ? 'active' : '' }}"><span class="dot vc-dot-gray"></span> Sin fecha <b>({{ $resumen['sinFecha'] }})</b></a>
      <a href="{{ $pillUrl('retirados') }}" class="vc-pill {{ $filtros['estado'] === 'retirados' ? 'active' : '' }}">Retirados <b>({{ $resumen['retirados'] }})</b></a>
    </div>

    <div class="vc-tools-right">
      <span>Mostrar</span>
      <select class="vc-perpage" onchange="vcCambiarPerPage(this.value)">
        @foreach([10, 25, 50, 100] as $pp)
          <option value="{{ $pp }}" {{ $filtros['perPage'] === $pp ? 'selected' : '' }}>{{ $pp }}</option>
        @endforeach
      </select>
      <span>registros</span>
    </div>
  </div>
</div>

{{-- Tabla --}}
<div class="vc-table-card">
  <div class="vc-table-wrap">
    <table class="vc-table">
      <thead>
        <tr>
          <th>Lote / Bodega</th>
          <th>Producto</th>
          <th>Categoría</th>
          <th>Existencias</th>
          <th>Costo Unit.</th>
          <th>Valor Lote</th>
          <th>Vence</th>
          <th>Días Restantes</th>
          <th>Estado</th>
          <th style="text-align:right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($lotes as $l)
          @php
            $estado = $l->estado_vencimiento;
            [$estadoTexto, $estadoClase] = $estados[$estado] ?? ['—', 'vc-badge-gray'];
            $dias = $l->dias_restantes;
          @endphp
          <tr>
            <td>
              <div class="vc-lote">{{ $l->numero_lote }}</div>
              <div class="vc-lote-sub">{{ $l->bodega ?: 'Bodega Principal' }}</div>
            </td>

            <td>
              <div class="vc-prod-name">{{ $l->producto->nombre ?? 'Producto eliminado' }}</div>
              <div class="vc-prod-meta">SKU: {{ $l->producto->sku ?: '—' }}</div>
            </td>

            <td>{{ $l->producto->categoria->nombre ?? '—' }}</td>

            <td>
              <span class="vc-qty">{{ $l->cantidad_actual }} u.</span>
              <div class="vc-lote-sub">de {{ $l->cantidad_inicial }} iniciales</div>
            </td>

            <td class="vc-money">${{ number_format((float) $l->costo_unitario, 2) }}</td>

            <td class="vc-money-strong">${{ number_format($l->valor_lote, 2) }}</td>

            <td>
              @if($l->fecha_vencimiento)
                <span style="font-weight:700; white-space:nowrap">{{ $l->fecha_vencimiento->format('d/m/Y') }}</span>
              @else
                <span class="vc-muted">Sin fecha</span>
              @endif
            </td>

            <td>
              @if($dias === null)
                <span class="vc-days vc-days-none">—</span>
              @elseif($dias < 0)
                <span class="vc-days vc-days-red">Vencido hace {{ abs($dias) }} d</span>
              @elseif($dias === 0)
                <span class="vc-days vc-days-red">Vence hoy</span>
              @elseif($dias <= 30)
                <span class="vc-days vc-days-amber">{{ $dias }} días</span>
              @else
                <span class="vc-days vc-days-green">{{ $dias }} días</span>
              @endif
            </td>

            <td>
              <span class="vc-badge {{ $estadoClase }}">{{ $estadoTexto }}</span>
              @if($l->promocion_activa)
                <div class="vc-promo-tag" title="Promoción hasta {{ $l->promocion_hasta ? $l->promocion_hasta->format('d/m/Y') : 'sin fecha' }}">
                  -{{ rtrim(rtrim(number_format((float) $l->promocion_descuento, 2, '.', ''), '0'), '.') }}% PROMO
                </div>
              @endif
            </td>

            <td class="vc-actions">
              @if((session('user.rol') ?? '') === 'admin')
                <button type="button" class="vc-menu-btn" onclick="vcToggleMenu(event, {{ $l->id }})" title="Acciones del lote">
                  <i class="fa-solid fa-ellipsis"></i>
                </button>
                <div class="vc-menu" id="vcMenu{{ $l->id }}">
                  <button type="button" class="vc-menu-item"
                          data-id="{{ $l->id }}"
                          data-lote="{{ $l->numero_lote }}"
                          data-nombre="{{ $l->producto->nombre ?? 'Producto' }}"
                          data-fecha="{{ $l->fecha_vencimiento ? $l->fecha_vencimiento->format('Y-m-d') : '' }}"
                          onclick="vcAbrirFecha(this)">
                    <i class="fa-regular fa-calendar-days"></i>
                    {{ $l->fecha_vencimiento ? 'Editar fecha de vencimiento' : 'Registrar fecha de vencimiento' }}
                  </button>

                  @if($l->cantidad_actual > 0)
                    <button type="button" class="vc-menu-item"
                            data-id="{{ $l->id }}"
                            data-lote="{{ $l->numero_lote }}"
                            data-nombre="{{ $l->producto->nombre ?? 'Producto' }}"
                            data-precio="{{ (float) ($l->producto->precio_venta ?? 0) }}"
                            data-descuento="{{ $l->promocion_descuento }}"
                            data-hasta="{{ $l->promocion_hasta ? $l->promocion_hasta->format('Y-m-d') : '' }}"
                            onclick="vcAbrirPromo(this)">
                      <i class="fa-solid fa-tag"></i>
                      {{ $l->promocion_activa ? 'Editar promoción' : 'Promocionar lote' }}
                    </button>

                    @if($l->promocion_activa)
                      <form method="POST" action="{{ route('inventario.vencimientos.promocion.quitar', $l->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="vc-menu-item" onclick="return confirm('¿Quitar la promoción del lote {{ $l->numero_lote }}?')">
                          <i class="fa-solid fa-tag-slash"></i> Quitar promoción
                        </button>
                      </form>
                    @endif

                    <div class="vc-menu-sep"></div>

                    <button type="button" class="vc-menu-item danger"
                            data-id="{{ $l->id }}"
                            data-lote="{{ $l->numero_lote }}"
                            data-nombre="{{ $l->producto->nombre ?? 'Producto' }}"
                            data-cantidad="{{ $l->cantidad_actual }}"
                            data-stock="{{ (int) ($l->producto->stock ?? 0) }}"
                            onclick="vcAbrirRetirar(this)">
                      <i class="fa-solid fa-box-archive"></i> Retirar lote del inventario
                    </button>
                  @endif
                </div>
              @else
                <span class="vc-readonly">Solo lectura</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="vc-empty">
              <i class="fa-solid fa-box-open"></i>
              <strong>Sin lotes para los filtros seleccionados</strong>
              Prueba con otro estado, categoría o bodega.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="vc-pagination">
    {{ $lotes->links() }}
  </div>
</div>

{{-- MODAL: FECHA DE VENCIMIENTO --}}
<div id="vcFechaModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)vcCerrar('vcFechaModal')">
  <div class="modal" style="max-width:470px">
    <div class="modal-header">
      <div class="vc-modal-title"><i class="fa-regular fa-calendar-days"></i> Fecha de vencimiento</div>
      <button type="button" onclick="vcCerrar('vcFechaModal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" id="vcFechaForm">
      @csrf
      @method('PATCH')
      <div class="modal-body">
        <div class="vc-summary-box">
          Lote <strong id="vcFechaLote">—</strong><br>
          <span id="vcFechaProducto" class="muted">—</span>
        </div>
        <div class="vc-field">
          <label for="vcFechaInput">Fecha de caducidad</label>
          <input type="date" name="fecha_vencimiento" id="vcFechaInput" class="vc-input" required>
          <div class="hint">La fecha define si el lote está vencido, por vencer o vigente.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="vc-btn" onclick="vcCerrar('vcFechaModal')">Cancelar</button>
        <button type="submit" class="vc-btn vc-btn-primary"><i class="fa-solid fa-check"></i> Guardar fecha</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL: PROMOCIÓN --}}
<div id="vcPromoModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)vcCerrar('vcPromoModal')">
  <div class="modal" style="max-width:500px">
    <div class="modal-header">
      <div class="vc-modal-title"><i class="fa-solid fa-tag"></i> Promoción para dar salida</div>
      <button type="button" onclick="vcCerrar('vcPromoModal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" id="vcPromoForm">
      @csrf
      @method('PUT')
      <div class="modal-body">
        <div class="vc-summary-box">
          Lote <strong id="vcPromoLote">—</strong><br>
          <span id="vcPromoProducto" class="muted">—</span>
        </div>

        <div class="vc-field">
          <label for="vcPromoDescuento">Descuento (%)</label>
          <input type="number" name="descuento" id="vcPromoDescuento" class="vc-input" min="1" max="90" step="1" required oninput="vcRecalcularPromo()">
        </div>

        <div class="vc-field">
          <label for="vcPromoHasta">Promoción válida hasta</label>
          <input type="date" name="promocion_hasta" id="vcPromoHasta" class="vc-input" value="{{ now()->addDays(7)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
        </div>

        <div class="vc-promo-preview">
          <span>Precio promocional</span>
          <strong id="vcPromoPrecio">$0.00</strong>
        </div>
        <div class="hint" style="margin-top:6px">Precio normal: <span id="vcPromoBase">$0.00</span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="vc-btn" onclick="vcCerrar('vcPromoModal')">Cancelar</button>
        <button type="submit" class="vc-btn vc-btn-primary"><i class="fa-solid fa-check"></i> Aplicar promoción</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL: RETIRAR LOTE --}}
<div id="vcRetirarModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)vcCerrar('vcRetirarModal')">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">
      <div class="vc-modal-title"><i class="fa-solid fa-box-archive" style="color:#dc2626"></i> Retirar lote del inventario</div>
      <button type="button" onclick="vcCerrar('vcRetirarModal')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" id="vcRetirarForm">
      @csrf
      <div class="modal-body">
        <div class="vc-summary-box" id="vcRetirarResumen">—</div>
        <div class="vc-warning">
          <i class="fa-solid fa-triangle-exclamation"></i>
          Las unidades se descontarán del stock del producto y el lote quedará marcado como retirado. Esta acción no se puede deshacer.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="vc-btn" onclick="vcCerrar('vcRetirarModal')">Cancelar</button>
        <button type="submit" class="vc-btn vc-btn-danger"><i class="fa-solid fa-box-archive"></i> Retirar lote</button>
      </div>
    </form>
  </div>
</div>

<script>
  const VC_LOTES_URL = @json(url('/inventario/vencimientos/lotes'));
  const VC_LIST_URL  = @json(route('inventario.vencimientos'));
  const VC_FILTROS   = @json(array_merge($base, ['estado' => $filtros['estado']]));

  function vcCambiarPerPage(pp) {
    const params = new URLSearchParams(VC_FILTROS);
    params.set('per_page', pp);
    location.href = VC_LIST_URL + '?' + params.toString();
  }

  function vcAbrir(id) { document.getElementById(id).style.display = 'flex'; }
  function vcCerrar(id) { document.getElementById(id).style.display = 'none'; }

  function vcToggleMenu(event, id) {
    event.stopPropagation();
    const menu = document.getElementById('vcMenu' + id);
    const abierto = menu.classList.contains('open');
    document.querySelectorAll('.vc-menu.open').forEach(m => m.classList.remove('open'));
    if (!abierto) menu.classList.add('open');
  }

  document.addEventListener('click', () => {
    document.querySelectorAll('.vc-menu.open').forEach(m => m.classList.remove('open'));
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.vc-menu.open').forEach(m => m.classList.remove('open'));
      ['vcFechaModal', 'vcPromoModal', 'vcRetirarModal'].forEach(vcCerrar);
    }
  });

  function vcAbrirFecha(btn) {
    const d = btn.dataset;
    document.getElementById('vcFechaForm').action = VC_LOTES_URL + '/' + d.id + '/fecha';
    document.getElementById('vcFechaLote').textContent = d.lote;
    document.getElementById('vcFechaProducto').textContent = d.nombre;
    document.getElementById('vcFechaInput').value = d.fecha || '';
    vcAbrir('vcFechaModal');
    setTimeout(() => document.getElementById('vcFechaInput').focus(), 60);
  }

  let vcPromoBase = 0;

  function vcAbrirPromo(btn) {
    const d = btn.dataset;
    vcPromoBase = parseFloat(d.precio || 0);

    document.getElementById('vcPromoForm').action = VC_LOTES_URL + '/' + d.id + '/promocion';
    document.getElementById('vcPromoLote').textContent = d.lote;
    document.getElementById('vcPromoProducto').textContent = d.nombre;

    document.getElementById('vcPromoDescuento').value = d.descuento && parseFloat(d.descuento) > 0
      ? Math.round(parseFloat(d.descuento))
      : 20;
    document.getElementById('vcPromoHasta').value = d.hasta || '{{ now()->addDays(7)->format('Y-m-d') }}';

    vcRecalcularPromo();
    vcAbrir('vcPromoModal');
  }

  function vcRecalcularPromo() {
    const desc = parseFloat(document.getElementById('vcPromoDescuento').value || 0);
    const precio = vcPromoBase * (1 - (desc / 100));
    document.getElementById('vcPromoBase').textContent = '$' + vcPromoBase.toFixed(2);
    document.getElementById('vcPromoPrecio').textContent = '$' + (precio > 0 ? precio.toFixed(2) : '0.00');
  }

  function vcAbrirRetirar(btn) {
    const d = btn.dataset;
    const cantidad = parseInt(d.cantidad || 0, 10);
    const stock = parseInt(d.stock || 0, 10);
    const nuevo = Math.max(0, stock - cantidad);

    document.getElementById('vcRetirarForm').action = VC_LOTES_URL + '/' + d.id + '/retirar';
    document.getElementById('vcRetirarResumen').innerHTML =
      'Lote <strong>' + d.lote + '</strong><br>' +
      '<span class="muted">' + d.nombre + '</span><br><br>' +
      'Se retirarán <strong>' + cantidad + ' unidades</strong>.<br>' +
      'Stock del producto: <strong>' + stock + ' → ' + nuevo + '</strong>';

    vcAbrir('vcRetirarModal');
  }
</script>
@endsection
