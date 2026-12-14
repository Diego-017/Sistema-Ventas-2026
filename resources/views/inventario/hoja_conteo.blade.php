@extends('layouts.main')
@section('title','Hoja de Conteo')
@section('content')

<style>
  /* ── Encabezado ─────────────────────────────────────── */
  .hc-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.9rem; color:#64748b; margin-bottom:6px; }
  .hc-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
  .hc-breadcrumb a:hover { text-decoration:underline; }
  .hc-breadcrumb .sep { color:#94a3b8; }
  .hc-breadcrumb .current { color:#0f172a; font-weight:700; }

  .hc-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
  .hc-title { font-size:1.9rem; font-weight:800; color:#0f172a; margin:0; letter-spacing:-.4px; }
  .hc-sub { margin-top:6px; color:#64748b; font-size:.86rem; font-weight:600; }
  .hc-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .hc-btn {
    display:inline-flex; align-items:center; gap:7px; padding:9px 14px; border-radius:7px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-weight:700; font-size:.84rem;
    cursor:pointer; text-decoration:none; white-space:nowrap; transition:.15s; line-height:1.2;
  }
  .hc-btn:hover { background:#f1f5f9; border-color:#94a3b8; }
  .hc-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .hc-btn-primary:hover { background:#0369a1; border-color:#0369a1; }
  .hc-btn:disabled { opacity:.45; cursor:not-allowed; }
  .hc-btn-on { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }

  /* ── Tarjetas KPI ───────────────────────────────────── */
  .hc-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:16px; }
  @media (max-width:1100px) { .hc-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:560px)  { .hc-kpis { grid-template-columns:1fr; } }

  .hc-kpi {
    background:#fff; border:1px solid #e2e8f0; border-radius:9px; padding:14px 16px;
    box-shadow:0 1px 2px rgba(15,23,42,.04); min-height:108px; display:flex; flex-direction:column;
  }
  .hc-kpi-head { display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:.78rem; font-weight:700; color:#64748b; }
  .hc-kpi-head i { font-size:1rem; }
  .hc-ic-blue  { color:#0284c7; }
  .hc-ic-green { color:#16a34a; }
  .hc-ic-amber { color:#d97706; }
  .hc-ic-red   { color:#dc2626; }
  .hc-kpi-value { font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.15; margin-top:8px; display:flex; align-items:baseline; gap:10px; }
  .hc-kpi-pct { margin-left:auto; font-size:.82rem; font-weight:800; color:#0284c7; }
  .hc-kpi-sub { margin-top:auto; font-size:.75rem; color:#64748b; font-weight:600; padding-top:8px; }
  .hc-progress { height:5px; background:#e2e8f0; border-radius:99px; margin-top:10px; overflow:hidden; }
  .hc-progress > div { height:100%; background:#0284c7; border-radius:99px; transition:width .25s; }

  /* ── Barra de herramientas ──────────────────────────── */
  .hc-toolbar {
    background:#fff; border:1px solid #e2e8f0; border-radius:9px; padding:14px 16px;
    margin-bottom:16px; box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .hc-toolbar-row { display:grid; grid-template-columns:minmax(300px,1.5fr) minmax(190px,1fr) 180px 210px; gap:10px; align-items:center; }
  @media (max-width:1100px) { .hc-toolbar-row { grid-template-columns:1fr 1fr; } }
  @media (max-width:640px)  { .hc-toolbar-row { grid-template-columns:1fr; } }

  .hc-scan { display:flex; align-items:center; gap:8px; border:1px solid #cbd5e1; border-radius:7px; padding:4px 4px 4px 12px; background:#fff; }
  .hc-scan > i { color:#0284c7; }
  .hc-scan input { flex:1; min-width:0; border:none; outline:none; background:transparent; font-size:.86rem; color:#0f172a; padding:6px 0; }
  .hc-scan input::placeholder { color:#94a3b8; }
  .hc-scan button { border:none; background:#0284c7; color:#fff; font-weight:800; font-size:.8rem; border-radius:5px; padding:8px 12px; cursor:pointer; white-space:nowrap; }
  .hc-scan button:hover { background:#0369a1; }

  .hc-filter { display:flex; align-items:center; gap:8px; height:42px; border:1px solid #cbd5e1; border-radius:7px; padding:0 12px; background:#fff; }
  .hc-filter i { color:#94a3b8; font-size:.8rem; }
  .hc-filter input { border:none; outline:none; background:transparent; flex:1; min-width:0; font-size:.85rem; color:#0f172a; }

  .hc-select, .hc-input {
    width:100%; height:42px; border:1px solid #cbd5e1; border-radius:7px; background:#fff;
    color:#334155; font-size:.85rem; font-weight:600; padding:0 10px; outline:none;
  }
  .hc-input { padding:0 12px; }
  .hc-select:focus, .hc-input:focus, .hc-filter:focus-within, .hc-scan:focus-within {
    border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.13);
  }

  .hc-toolbar-row2 { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-top:12px; }
  .hc-pills { display:flex; gap:7px; flex-wrap:wrap; }
  .hc-pill {
    border:1px solid #e2e8f0; background:#fff; color:#64748b; border-radius:99px;
    padding:6px 12px; font-size:.76rem; font-weight:800; cursor:pointer; transition:.15s;
  }
  .hc-pill:hover { background:#f8fafc; }
  .hc-pill.active { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .hc-row-actions { display:flex; gap:14px; align-items:center; flex-wrap:wrap; }
  .hc-linkbtn { display:inline-flex; align-items:center; gap:6px; background:none; border:none; color:#475569; font-size:.78rem; font-weight:700; cursor:pointer; padding:4px 0; }
  .hc-linkbtn:hover { color:#0284c7; }

  /* ── Tabla ──────────────────────────────────────────── */
  .hc-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.05); }
  .hc-table-wrap { overflow-x:auto; }
  .hc-table { width:100%; min-width:1000px; border-collapse:collapse; }
  .hc-table thead th { background:#1e293b; color:#fff; font-size:.76rem; font-weight:800; text-align:left; padding:12px 12px; white-space:nowrap; }
  .hc-table thead th:first-child { width:48px; text-align:center; }
  .hc-table tbody td { padding:11px 12px; border-bottom:1px solid #eef2f7; font-size:.85rem; vertical-align:middle; color:#0f172a; }
  .hc-table tbody tr:last-child td { border-bottom:none; }
  .hc-table tbody tr:hover td { background:#f8fafc; }
  .hc-table tbody tr.hc-flash td { background:#e0f2fe !important; }

  .hc-num { text-align:center; color:#94a3b8; font-weight:700; font-size:.8rem; }
  .hc-prod-name { font-weight:800; color:#0f172a; line-height:1.25; }
  .hc-prod-meta { font-size:.72rem; color:#94a3b8; margin-top:3px; font-weight:600; }
  .hc-money { white-space:nowrap; color:#334155; font-weight:600; }
  .hc-stock { font-weight:800; color:#0f172a; }

  .hc-stepper { display:inline-flex; align-items:center; gap:4px; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:6px; padding:3px; }
  .hc-step {
    width:26px; height:28px; border:1px solid #e2e8f0; background:#fff; border-radius:4px;
    color:#475569; font-weight:800; font-size:.9rem; cursor:pointer; line-height:1;
    display:flex; align-items:center; justify-content:center;
  }
  .hc-step:hover { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .hc-count {
    width:62px; height:28px; border:none; background:transparent; text-align:center;
    font-weight:800; font-size:.86rem; color:#0f172a; outline:none; -moz-appearance:textfield;
  }
  .hc-count::-webkit-outer-spin-button, .hc-count::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
  .hc-count::placeholder { color:#94a3b8; font-weight:600; font-size:.72rem; }
  .hc-eq { background:#e2e8f0; color:#475569; }

  .hc-badge { display:inline-block; padding:4px 9px; border-radius:5px; font-size:.72rem; font-weight:800; white-space:nowrap; }
  .hc-badge-pending { background:#f1f5f9; color:#94a3b8; }
  .hc-badge-ok   { background:#dcfce7; color:#15803d; }
  .hc-badge-up   { background:#dcfce7; color:#15803d; }
  .hc-badge-down { background:#fee2e2; color:#b91c1c; }
  .hc-pos { color:#16a34a; }
  .hc-neg { color:#dc2626; }
  .hc-muted { color:#94a3b8; }
  .hc-impact { font-weight:800; white-space:nowrap; }

  .hc-obs {
    width:100%; min-width:155px; height:34px; border:1px solid #e2e8f0; border-radius:5px;
    padding:0 9px; font-size:.78rem; color:#334155; background:#fff; outline:none;
  }
  .hc-obs:focus { border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.12); }

  .hc-empty { text-align:center; padding:2.5rem 1rem !important; color:#94a3b8; }
  .hc-empty i { font-size:2rem; opacity:.35; display:block; margin-bottom:8px; }

  /* ── Toast ──────────────────────────────────────────── */
  .hc-toast {
    position:fixed; right:22px; bottom:22px; background:#0f172a; color:#fff; padding:12px 18px;
    border-radius:8px; font-size:.84rem; font-weight:700; box-shadow:0 10px 30px rgba(0,0,0,.25);
    opacity:0; transform:translateY(12px); pointer-events:none; transition:.2s; z-index:9999;
  }
  .hc-toast.show { opacity:1; transform:none; }
  .hc-toast.error { background:#b91c1c; }

  /* ── Modo oscuro ────────────────────────────────────── */
  body.dark-mode .hc-title, html.dark-mode .hc-title { color:#f1f5f9; }
  body.dark-mode .hc-kpi, html.dark-mode .hc-kpi,
  body.dark-mode .hc-toolbar, html.dark-mode .hc-toolbar,
  body.dark-mode .hc-table-card, html.dark-mode .hc-table-card { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .hc-kpi-value, html.dark-mode .hc-kpi-value { color:#f1f5f9; }
  body.dark-mode .hc-table tbody td, html.dark-mode .hc-table tbody td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .hc-table tbody tr:hover td, html.dark-mode .hc-table tbody tr:hover td { background:#202534; }
  body.dark-mode .hc-prod-name, html.dark-mode .hc-prod-name,
  body.dark-mode .hc-stock, html.dark-mode .hc-stock { color:#f1f5f9; }
  body.dark-mode .hc-filter, html.dark-mode .hc-filter,
  body.dark-mode .hc-scan, html.dark-mode .hc-scan,
  body.dark-mode .hc-select, html.dark-mode .hc-select,
  body.dark-mode .hc-input, html.dark-mode .hc-input,
  body.dark-mode .hc-obs, html.dark-mode .hc-obs { background:#0f1420; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .hc-filter input, html.dark-mode .hc-filter input,
  body.dark-mode .hc-scan input, html.dark-mode .hc-scan input { color:#f1f5f9; }
  body.dark-mode .hc-stepper, html.dark-mode .hc-stepper { background:#202534; border-color:#2c3244; }
  body.dark-mode .hc-step, html.dark-mode .hc-step { background:#0f1420; border-color:#334155; color:#cbd5e1; }
  body.dark-mode .hc-count, html.dark-mode .hc-count { color:#f1f5f9; }
  body.dark-mode .hc-pill, html.dark-mode .hc-pill { background:#1a1e29; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .hc-pill.active, html.dark-mode .hc-pill.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .hc-btn, html.dark-mode .hc-btn { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .hc-badge-pending, html.dark-mode .hc-badge-pending { background:#202534; color:#94a3b8; }
  body.dark-mode .hc-breadcrumb .current, html.dark-mode .hc-breadcrumb .current { color:#f1f5f9; }
</style>

<div class="hc-breadcrumb">
  <a href="{{ route('inventario.stock') }}">Inventario</a>
  <span class="sep">/</span>
  <span class="current">Hoja de Conteo</span>
</div>

<div class="hc-head">
  <div>
    <h1 class="hc-title">Hoja de Conteo de Inventario</h1>
    <div class="hc-sub">
      {{ now()->format('d/m/Y') }}
      · Responsable: {{ session('user.nombre', 'Administrador') }}
      · {{ $bodega }}
    </div>
  </div>

  <div class="hc-head-actions">
    {{-- Conteo ciego --}}
    <form method="POST" action="{{ route('inventario.hoja_conteo.config') }}" style="display:inline">
      @csrf
      <input type="hidden" name="ciego" value="{{ $ciego ? 0 : 1 }}">
      <input type="hidden" name="bodega" value="{{ $bodega }}">
      <button type="submit" class="hc-btn {{ $ciego ? 'hc-btn-on' : '' }}" title="{{ $ciego ? 'Mostrar existencias del sistema' : 'Ocultar existencias del sistema durante el conteo' }}">
        <i class="fa-solid {{ $ciego ? 'fa-eye' : 'fa-eye-slash' }}"></i> Conteo Ciego
      </button>
    </form>

    <a href="{{ route('inventario.hoja_conteo.csv') }}" class="hc-btn">
      <i class="fa-solid fa-file-csv"></i> Exportar CSV
    </a>

    <a href="{{ route('inventario.hoja_conteo.pdf') }}" target="_blank" class="hc-btn">
      <i class="fa-solid fa-file-pdf"></i> Reporte PDF / Imprimir
    </a>

    <a href="{{ route('inventario.stock') }}" class="hc-btn">
      <i class="fa-solid fa-arrow-left"></i> Volver
    </a>

    @if((session('user.rol') ?? '') === 'admin')
    <form method="POST" action="{{ route('inventario.hoja_conteo.aplicar') }}" style="display:inline"
          onsubmit="return confirm('¿Aplicar los ajustes de inventario?\n\nEl stock del sistema se actualizará con las cantidades contadas. Esta acción no se puede deshacer.');">
      @csrf
      <button type="submit" id="hcApplyBtn" class="hc-btn hc-btn-primary" {{ $resumen['diferencias'] === 0 ? 'disabled' : '' }}>
        <i class="fa-solid fa-check"></i>
        <span>Aplicar Ajuste (<span id="hcApplyCount">{{ $resumen['diferencias'] }}</span>)</span>
      </button>
    </form>
    @endif
  </div>
</div>

{{-- ── KPIs ─────────────────────────────────────────────── --}}
<div class="hc-kpis">
  <div class="hc-kpi">
    <div class="hc-kpi-head"><span>Progreso del Conteo</span><i class="fa-solid fa-gauge-high hc-ic-blue"></i></div>
    <div class="hc-kpi-value">
      <span id="hcProgresoValor">{{ $resumen['contados'] }} / {{ $resumen['total'] }}</span>
      <span class="hc-kpi-pct" id="hcProgresoPct">{{ $resumen['progreso'] }}%</span>
    </div>
    <div class="hc-progress"><div id="hcProgresoBar" style="width:{{ $resumen['progreso'] }}%"></div></div>
    <div class="hc-kpi-sub" id="hcProgresoSub">{{ $resumen['pendientes'] }} producto{{ $resumen['pendientes'] === 1 ? '' : 's' }} aún por contar</div>
  </div>

  <div class="hc-kpi">
    <div class="hc-kpi-head"><span>Cuadrados / Pendientes</span><i class="fa-solid fa-circle-check hc-ic-green"></i></div>
    <div class="hc-kpi-value" id="hcCuadradosValor">{{ $resumen['cuadrados'] }}</div>
    <div class="hc-kpi-sub" id="hcCuadradosSub">{{ $resumen['pendientes'] }} producto{{ $resumen['pendientes'] === 1 ? '' : 's' }} aún por contar</div>
  </div>

  <div class="hc-kpi">
    <div class="hc-kpi-head"><span>Diferencias en Unidades</span><i class="fa-solid fa-triangle-exclamation hc-ic-amber"></i></div>
    <div class="hc-kpi-value" id="hcDiferenciasValor">
      {{ $ciego ? '•••' : $resumen['diferencias'] . ' ítem' . ($resumen['diferencias'] === 1 ? '' : 's') }}
    </div>
    <div class="hc-kpi-sub" id="hcDiferenciasSub">
      {{ $ciego ? 'Conteo ciego activo' : '+' . $resumen['sobrantes'] . ' sobrantes · -' . $resumen['faltantes'] . ' faltantes' }}
    </div>
  </div>

  <div class="hc-kpi">
    <div class="hc-kpi-head"><span>Impacto Neto al Costo</span><i class="fa-solid fa-coins hc-ic-red"></i></div>
    <div class="hc-kpi-value {{ $resumen['impacto'] < 0 ? 'hc-neg' : ($resumen['impacto'] > 0 ? 'hc-pos' : '') }}" id="hcImpactoValor">
      {{ $ciego ? '•••' : (($resumen['impacto'] < 0 ? '-$' : '$') . number_format(abs($resumen['impacto']), 2)) }}
    </div>
    <div class="hc-kpi-sub">Valoración de ajustes pendientes</div>
  </div>
</div>

{{-- ── Herramientas ─────────────────────────────────────── --}}
<div class="hc-toolbar">
  <div class="hc-toolbar-row">
    <div class="hc-scan">
      <i class="fa-solid fa-barcode"></i>
      <input id="hcScan" type="text" autocomplete="off" placeholder="Escanear código o SKU..." title="Escanear código o SKU y presionar Enter para sumar +1">
      <button type="button" id="hcScanBtn">+1 Conteo</button>
    </div>

    <div class="hc-filter">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input id="hcFiltro" type="search" autocomplete="off" placeholder="Filtrar producto o SKU...">
    </div>

    <select id="hcCat" class="hc-select" aria-label="Categoría">
      <option value="">Todas las categorías</option>
      @foreach($categorias as $cat)
        <option value="{{ $cat->nombre }}">{{ $cat->nombre }}</option>
      @endforeach
    </select>

    <form method="POST" action="{{ route('inventario.hoja_conteo.config') }}" style="margin:0">
      @csrf
      <input type="hidden" name="ciego" value="{{ $ciego ? 1 : 0 }}">
      <select name="bodega" class="hc-select" onchange="this.form.submit()" aria-label="Bodega">
        @foreach($sucursales->push($bodega)->unique() as $suc)
          <option value="{{ $suc }}" {{ $bodega === $suc ? 'selected' : '' }}>{{ $suc }}</option>
        @endforeach
      </select>
    </form>
  </div>

  <div class="hc-toolbar-row2">
    <div class="hc-pills">
      <button type="button" class="hc-pill active" data-estado="todos">Todos (<span id="hcPillTodos">{{ $resumen['total'] }}</span>)</button>
      <button type="button" class="hc-pill" data-estado="pendiente">Por contar (<span id="hcPillPend">{{ $resumen['pendientes'] }}</span>)</button>
      <button type="button" class="hc-pill" data-estado="diferencia">Con diferencia (<span id="hcPillDif">{{ $resumen['diferencias'] }}</span>)</button>
      <button type="button" class="hc-pill" data-estado="cuadrado">Cuadrados (<span id="hcPillCuad">{{ $resumen['cuadrados'] }}</span>)</button>
    </div>

    <div class="hc-row-actions">
      <form method="POST" action="{{ route('inventario.hoja_conteo.igualar') }}" style="display:inline"
            onsubmit="return confirm('¿Igualar todos los productos pendientes al stock del sistema?');">
        @csrf
        <button type="submit" class="hc-linkbtn">
          <i class="fa-solid fa-check-double"></i> Igualar pendientes al sistema
        </button>
      </form>

      <form method="POST" action="{{ route('inventario.hoja_conteo.reiniciar') }}" style="display:inline"
            onsubmit="return confirm('¿Reiniciar la hoja de conteo? Se borrarán todos los conteos y observaciones.');">
        @csrf
        <button type="submit" class="hc-linkbtn">
          <i class="fa-solid fa-rotate-left"></i> Reiniciar hoja
        </button>
      </form>
    </div>
  </div>
</div>

{{-- ── Tabla ────────────────────────────────────────────── --}}
<div class="hc-table-card">
  <div class="hc-table-wrap">
    <table class="hc-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Producto / Código</th>
          <th>Costo Unit.</th>
          <th>Stock Sistema</th>
          <th>Conteo Real</th>
          <th>Diferencia</th>
          <th>Impacto ($)</th>
          <th>Observaciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($filas as $f)
          @php
            $p      = $f['producto'];
            $conteo = $f['conteo'];
            $diff   = $f['diff'];
            $estado = $conteo === null ? 'pendiente' : ($diff === 0 ? 'cuadrado' : 'diferencia');
          @endphp
          <tr class="hc-row"
              data-id="{{ $p->id }}"
              data-stock="{{ (int) $p->stock }}"
              data-costo="{{ (float) $p->precio_compra }}"
              data-nombre="{{ $p->nombre }}"
              data-sku="{{ $p->sku }}"
              data-barras="{{ trim(($p->codigo_barras ?? '') . ' ' . ($p->codigo_barras2 ?? '')) }}"
              data-categoria="{{ $p->categoria->nombre ?? '' }}"
              data-estado="{{ $estado }}">

            <td class="hc-num">{{ $loop->iteration }}</td>

            <td>
              <div class="hc-prod-name">{{ $p->nombre }}</div>
              <div class="hc-prod-meta">
                {{ $p->sku ?? 'SIN SKU' }}
                · {{ $p->categoria->nombre ?? 'General' }}
                · {{ ucfirst($p->unidad ?? 'unidad') }}
              </div>
            </td>

            <td class="hc-money">${{ number_format((float) $p->precio_compra, 2) }}</td>

            <td><span class="hc-stock">{{ $ciego ? '•••' : (int) $p->stock }}</span></td>

            <td>
              <div class="hc-stepper">
                <button type="button" class="hc-step" data-accion="menos" aria-label="Restar">−</button>
                <input type="number" class="hc-count" min="0" step="1"
                       value="{{ $conteo === null ? '' : (int) $conteo }}"
                       placeholder="Por contar" aria-label="Conteo real">
                <button type="button" class="hc-step" data-accion="mas" aria-label="Sumar">+</button>
                <button type="button" class="hc-step hc-eq" data-accion="igual" title="Igualar al stock del sistema"
                        @if($ciego) style="display:none" @endif>=</button>
              </div>
            </td>

            <td class="hc-diff-cell">
              @if($conteo === null)
                <span class="hc-badge hc-badge-pending">Pendiente</span>
              @elseif($ciego)
                <span class="hc-badge hc-badge-pending">Oculto</span>
              @elseif($diff === 0)
                <span class="hc-badge hc-badge-ok">Cuadrado</span>
              @elseif($diff > 0)
                <span class="hc-badge hc-badge-up">+{{ $diff }} Sobrante</span>
              @else
                <span class="hc-badge hc-badge-down">{{ $diff }} Faltante</span>
              @endif
            </td>

            <td class="hc-impact-cell">
              @if($conteo === null || $ciego)
                <span class="hc-impact hc-muted">—</span>
              @elseif($diff === 0)
                <span class="hc-impact hc-muted">$0.00</span>
              @elseif($diff > 0)
                <span class="hc-impact hc-pos">+${{ number_format($f['impacto'], 2) }}</span>
              @else
                <span class="hc-impact hc-neg">-${{ number_format(abs($f['impacto']), 2) }}</span>
              @endif
            </td>

            <td>
              <input type="text" class="hc-obs" maxlength="255" value="{{ $f['obs'] }}" placeholder="Motivo o ubicación...">
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="hc-empty">
              <i class="fa-solid fa-box-open"></i>
              No hay productos activos para contar.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div id="hcToast" class="hc-toast"></div>

@push('scripts')
<script>
(function () {
  const csrf      = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const urlGuardar = @json(route('inventario.hoja_conteo.guardar'));
  const ciego      = @json($ciego);
  const timers     = {};

  let filtro = '';
  let cat    = '';
  let estado = 'todos';

  const rows = () => Array.from(document.querySelectorAll('tr.hc-row'));
  const fmt  = n => new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Math.abs(n));
  const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };

  function toast(msg, tipo) {
    const box = document.getElementById('hcToast');
    if (!box) return;
    box.textContent = msg;
    box.className = 'hc-toast show ' + (tipo || 'ok');
    clearTimeout(box._t);
    box._t = setTimeout(() => { box.className = 'hc-toast'; }, 3200);
  }

  function datos(tr) {
    const input = tr.querySelector('.hc-count');
    const raw   = input.value.trim();
    const conteo = raw === '' ? null : Math.max(0, parseInt(raw, 10) || 0);
    return {
      id: tr.dataset.id,
      stock: parseInt(tr.dataset.stock, 10) || 0,
      costo: parseFloat(tr.dataset.costo) || 0,
      conteo,
      obs: tr.querySelector('.hc-obs').value,
      tr, input
    };
  }

  function pintar(tr) {
    const f       = datos(tr);
    const diffEl  = tr.querySelector('.hc-diff-cell');
    const impEl   = tr.querySelector('.hc-impact-cell');
    const stockEl = tr.querySelector('.hc-stock');
    const eq      = tr.querySelector('.hc-eq');

    if (stockEl) stockEl.textContent = ciego ? '•••' : f.stock;
    if (eq) eq.style.display = ciego ? 'none' : '';

    if (f.conteo === null) {
      diffEl.innerHTML = '<span class="hc-badge hc-badge-pending">Pendiente</span>';
      impEl.innerHTML  = '<span class="hc-impact hc-muted">—</span>';
      tr.dataset.estado = 'pendiente';
      return;
    }

    const diff = f.conteo - f.stock;
    tr.dataset.estado = diff === 0 ? 'cuadrado' : 'diferencia';

    if (ciego) {
      diffEl.innerHTML = '<span class="hc-badge hc-badge-pending">Oculto</span>';
      impEl.innerHTML  = '<span class="hc-impact hc-muted">—</span>';
    } else if (diff === 0) {
      diffEl.innerHTML = '<span class="hc-badge hc-badge-ok">Cuadrado</span>';
      impEl.innerHTML  = '<span class="hc-impact hc-muted">$0.00</span>';
    } else if (diff > 0) {
      diffEl.innerHTML = `<span class="hc-badge hc-badge-up">+${diff} Sobrante</span>`;
      impEl.innerHTML  = `<span class="hc-impact hc-pos">+$${fmt(diff * f.costo)}</span>`;
    } else {
      diffEl.innerHTML = `<span class="hc-badge hc-badge-down">${diff} Faltante</span>`;
      impEl.innerHTML  = `<span class="hc-impact hc-neg">-$${fmt(diff * f.costo)}</span>`;
    }
  }

  function resumen() {
    const all = rows();
    const total = all.length;
    let contados = 0, cuadrados = 0, difs = 0, sob = 0, falt = 0, impacto = 0;

    all.forEach(tr => {
      const f = datos(tr);
      if (f.conteo === null) return;
      contados++;
      const diff = f.conteo - f.stock;
      if (diff === 0) {
        cuadrados++;
      } else {
        difs++;
        if (diff > 0) sob++; else falt++;
        impacto += diff * f.costo;
      }
    });

    const pend = total - contados;
    const pct  = total ? Math.round(contados / total * 100) : 0;

    setText('hcProgresoValor', `${contados} / ${total}`);
    setText('hcProgresoPct', `${pct}%`);
    const bar = document.getElementById('hcProgresoBar');
    if (bar) bar.style.width = pct + '%';
    setText('hcProgresoSub', `${pend} producto${pend === 1 ? '' : 's'} aún por contar`);

    setText('hcCuadradosValor', cuadrados);
    setText('hcCuadradosSub', `${pend} producto${pend === 1 ? '' : 's'} aún por contar`);

    if (ciego) {
      setText('hcDiferenciasValor', '•••');
      setText('hcDiferenciasSub', 'Conteo ciego activo');
      const impCiego = document.getElementById('hcImpactoValor');
      if (impCiego) { impCiego.textContent = '•••'; impCiego.className = 'hc-kpi-value'; }
    } else {
      setText('hcDiferenciasValor', `${difs} ítem${difs === 1 ? '' : 's'}`);
      setText('hcDiferenciasSub', `+${sob} sobrantes · -${falt} faltantes`);
      const imp = document.getElementById('hcImpactoValor');
      if (imp) {
        imp.textContent = (impacto < 0 ? '-$' : '$') + fmt(impacto);
        imp.className = 'hc-kpi-value ' + (impacto < 0 ? 'hc-neg' : (impacto > 0 ? 'hc-pos' : ''));
      }
    }

    setText('hcPillTodos', total);
    setText('hcPillPend', pend);
    setText('hcPillDif', difs);
    setText('hcPillCuad', cuadrados);
    setText('hcApplyCount', difs);

    const btn = document.getElementById('hcApplyBtn');
    if (btn) btn.disabled = difs === 0;

    filtrar();
  }

  function filtrar() {
    const q = filtro.toLowerCase().trim();
    rows().forEach(tr => {
      const nombre = (tr.dataset.nombre || '').toLowerCase();
      const sku    = (tr.dataset.sku || '').toLowerCase();
      const barras = (tr.dataset.barras || '').toLowerCase();
      const obs    = tr.querySelector('.hc-obs').value.toLowerCase();

      const okTexto  = !q || nombre.includes(q) || sku.includes(q) || barras.includes(q) || obs.includes(q);
      const okCat    = !cat || tr.dataset.categoria === cat;
      const okEstado = estado === 'todos' || tr.dataset.estado === estado;

      tr.style.display = (okTexto && okCat && okEstado) ? '' : 'none';
    });
  }

  function guardar(tr, inmediato) {
    const f = datos(tr);
    clearTimeout(timers[f.id]);
    timers[f.id] = setTimeout(async () => {
      try {
        const res = await fetch(urlGuardar, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ producto_id: f.id, conteo: f.conteo, obs: f.obs }),
          keepalive: true
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);
      } catch (e) {
        toast('No se pudo guardar el conteo. Revisa la conexión.', 'error');
      }
    }, inmediato ? 0 : 220);
  }

  function cambiar(tr, valor) {
    const input = tr.querySelector('.hc-count');
    input.value = valor;
    pintar(tr);
    resumen();
    guardar(tr, true);
  }

  rows().forEach(tr => {
    const input = tr.querySelector('.hc-count');

    input.addEventListener('input', () => {
      pintar(tr);
      resumen();
      guardar(tr);
    });

    input.addEventListener('change', () => {
      if (input.value !== '') input.value = Math.max(0, parseInt(input.value, 10) || 0);
      pintar(tr);
      resumen();
      guardar(tr, true);
    });

    tr.querySelectorAll('.hc-step').forEach(btn => {
      btn.addEventListener('click', () => {
        const accion = btn.dataset.accion;
        const actual = input.value === '' ? null : Math.max(0, parseInt(input.value, 10) || 0);
        let nuevo = actual ?? 0;

        if (accion === 'menos') nuevo = Math.max(0, (actual ?? 0) - 1);
        if (accion === 'mas')   nuevo = (actual ?? 0) + 1;
        if (accion === 'igual') nuevo = parseInt(tr.dataset.stock, 10) || 0;

        cambiar(tr, nuevo);
      });
    });

    tr.querySelector('.hc-obs').addEventListener('change', () => guardar(tr, true));
  });

  // Escáner de código / SKU
  const scan = document.getElementById('hcScan');
  function escanear() {
    const code = scan.value.trim();
    if (!code) { scan.focus(); return; }

    const lower = code.toLowerCase();
    let tr = rows().find(t =>
      (t.dataset.sku || '').toLowerCase() === lower ||
      (t.dataset.barras || '').toLowerCase().split(/\s+/).includes(lower)
    );
    if (!tr) {
      tr = rows().find(t =>
        (t.dataset.sku || '').toLowerCase().includes(lower) ||
        (t.dataset.barras || '').toLowerCase().includes(lower)
      );
    }
    if (!tr) { toast('Producto no encontrado: ' + code, 'error'); return; }

    const input  = tr.querySelector('.hc-count');
    const actual = input.value === '' ? 0 : Math.max(0, parseInt(input.value, 10) || 0);

    cambiar(tr, actual + 1);
    tr.classList.add('hc-flash');
    setTimeout(() => tr.classList.remove('hc-flash'), 1100);
    tr.scrollIntoView({ behavior: 'smooth', block: 'center' });

    scan.value = '';
    scan.focus();
  }

  scan.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); escanear(); }
  });
  document.getElementById('hcScanBtn').addEventListener('click', escanear);

  // Filtros
  document.getElementById('hcFiltro').addEventListener('input', e => { filtro = e.target.value; filtrar(); });
  document.getElementById('hcCat').addEventListener('change', e => { cat = e.target.value; filtrar(); });

  document.querySelectorAll('.hc-pill').forEach(p => {
    p.addEventListener('click', () => {
      document.querySelectorAll('.hc-pill').forEach(x => x.classList.remove('active'));
      p.classList.add('active');
      estado = p.dataset.estado;
      filtrar();
    });
  });

  // Estado inicial
  rows().forEach(pintar);
  resumen();
})();
</script>
@endpush

@endsection
