@extends('layouts.main')
@section('title','Reporte de Kardex')

@section('content')
@php
  $fmt  = fn ($v) => number_format((float) $v, 2);
  $num  = fn ($v) => number_format((int) $v);
  $kxUrl = function (array $overrides = []) {
      $params = array_merge(request()->query(), $overrides);
      foreach ($params as $k => $v) {
          if ($v === null || $v === '') unset($params[$k]);
      }
      return route('reportes.kardex.buscar', $params);
  };

  $points   = $chart['points'];
  $nPoints  = count($points);
  $variacion = (int) $kpis['variacion'];
  $movTotal  = max(1, (int) $kpis['entradas_qty'] + (int) $kpis['salidas_qty']);
  $entPct    = (int) round(((int) $kpis['entradas_qty'] / $movTotal) * 100);
  $salPct    = max(0, 100 - $entPct);
  $bajoMinimo = (int) $kpis['final_qty'] < (int) $resumen['minimo'];
  $periodos = [
    'hoy'          => ['Hoy', 'fa-sun'],
    '7d'           => ['7 días', 'fa-calendar-week'],
    'mes'          => ['Este mes', 'fa-calendar-days'],
    'mes_anterior' => ['Mes anterior', 'fa-calendar-minus'],
    'anio'         => ['Este año', 'fa-calendar'],
    'todo'         => ['Todo', 'fa-infinity'],
  ];
  $tipoLabel = ['todos' => 'Todos los movimientos', 'entrada' => 'Solo entradas', 'salida' => 'Solo salidas', 'ajuste' => 'Solo ajustes'][$tipo];
@endphp

<style>
  /* ── Encabezado ─────────────────────────────────────── */
  .main-content, .content-area { min-width:0; }
  .kx-back { display:inline-flex; align-items:center; gap:7px; color:#0284c7; font-size:.84rem; font-weight:700; text-decoration:none; margin-bottom:10px; }
  .kx-back:hover { text-decoration:underline; }
  .kx-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
  .kx-title { font-size:1.85rem; font-weight:800; color:#0f172a; margin:0; letter-spacing:-.4px; }
  .kx-sub { margin-top:6px; color:#64748b; font-size:.86rem; font-weight:600; }
  .kx-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .kx-btn {
    display:inline-flex; align-items:center; gap:7px; padding:9px 14px; border-radius:7px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-weight:700; font-size:.82rem;
    cursor:pointer; text-decoration:none; white-space:nowrap; transition:.15s; line-height:1.2;
  }
  .kx-btn:hover { background:#f1f5f9; border-color:#94a3b8; }
  .kx-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .kx-btn-primary:hover { background:#0369a1; border-color:#0369a1; }

  /* ── Pestañas ───────────────────────────────────────── */
  .kx-tabs { display:flex; align-items:center; gap:6px; flex-wrap:wrap; border-bottom:1px solid #e2e8f0; margin-bottom:14px; }
  .kx-tab {
    display:inline-flex; align-items:center; gap:7px; padding:10px 14px; border-radius:7px 7px 0 0;
    border:1px solid transparent; border-bottom:none; color:#64748b; font-size:.82rem; font-weight:800;
    text-decoration:none; transition:.15s; position:relative; top:1px;
  }
  .kx-tab:hover { color:#0f172a; background:#f8fafc; }
  .kx-tab.active { background:#fff; border-color:#e2e8f0; color:#0369a1; box-shadow:0 -2px 0 #0284c7 inset; }
  .kx-tab i { font-size:.78rem; }
  .kx-tab-meta { margin-left:auto; font-size:.72rem; font-weight:700; color:#94a3b8; padding-bottom:8px; }

  /* ── Filtros ────────────────────────────────────────── */
  .kx-filter-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; margin-bottom:14px; box-shadow:0 1px 2px rgba(15,23,42,.04); }
  .kx-period-row { display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
  .kx-period-lbl { font-size:.72rem; font-weight:900; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-right:4px; }
  .kx-pill {
    display:inline-flex; align-items:center; gap:5px; padding:6px 11px; border-radius:99px;
    border:1px solid #e2e8f0; background:#fff; color:#64748b; font-size:.73rem; font-weight:800;
    text-decoration:none; transition:.15s; white-space:nowrap;
  }
  .kx-pill:hover { background:#f8fafc; color:#334155; }
  .kx-pill.active { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .kx-pill i { font-size:.65rem; }
  .kx-pill-spacer { margin-left:auto; display:flex; align-items:center; gap:6px; }
  .kx-chip {
    display:inline-flex; align-items:center; gap:5px; padding:5px 10px; border-radius:99px;
    background:#f1f5f9; border:1px solid #e2e8f0; color:#475569; font-size:.69rem; font-weight:800;
  }
  .kx-chip i { color:#0284c7; font-size:.65rem; }

  .kx-filter-form { display:flex; align-items:flex-end; gap:9px; flex-wrap:wrap; padding-top:12px; border-top:1px solid #eef2f7; }
  .kx-field { display:flex; flex-direction:column; gap:4px; min-width:0; }
  .kx-field > span { font-size:.68rem; font-weight:900; color:#64748b; text-transform:uppercase; letter-spacing:.3px; }
  .kx-input {
    height:36px; border:1px solid #cbd5e1; border-radius:6px; background:#fff; color:#0f172a;
    font-size:.8rem; font-weight:700; padding:0 9px; outline:none; min-width:0;
  }
  .kx-input:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(125,211,252,.25); }
  .kx-field select.kx-input { cursor:pointer; padding-right:6px; }
  .kx-field-product { flex:1 1 230px; min-width:200px; }
  .kx-field-search { flex:1 1 170px; min-width:150px; }
  .kx-field-date .kx-input { width:140px; }
  .kx-field-sm select.kx-input { min-width:125px; }
  .kx-apply { height:36px; }

  /* ── Ficha del producto ─────────────────────────────── */
  .kx-product-strip {
    display:flex; align-items:center; gap:14px; flex-wrap:wrap; background:#f8fafc;
    border:1px solid #e2e8f0; border-radius:9px; padding:10px 14px; margin-bottom:14px;
  }
  .kx-product-avatar {
    width:38px; height:38px; border-radius:9px; background:#e0f2fe; color:#0369a1;
    display:inline-flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;
  }
  .kx-product-main { min-width:0; }
  .kx-product-main strong { display:block; font-size:.9rem; font-weight:800; color:#0f172a; line-height:1.2; }
  .kx-product-main span { display:block; font-size:.7rem; color:#94a3b8; font-weight:700; margin-top:2px; }
  .kx-product-stats { display:flex; gap:22px; flex-wrap:wrap; margin-left:auto; }
  .kx-product-stat { text-align:right; }
  .kx-product-stat span { display:block; font-size:.62rem; text-transform:uppercase; letter-spacing:.4px; color:#94a3b8; font-weight:900; }
  .kx-product-stat strong { display:block; font-size:.88rem; color:#0f172a; font-weight:800; margin-top:1px; }
  .kx-product-stat .bad { color:#b91c1c; }
  .kx-product-stat .ok { color:#15803d; }

  /* ── KPI ────────────────────────────────────────────── */
  .kx-kpis { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-bottom:14px; }
  @media (max-width:1200px) { .kx-kpis { grid-template-columns:repeat(3,minmax(0,1fr)); } }
  @media (max-width:720px)  { .kx-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:460px)  { .kx-kpis { grid-template-columns:1fr; } }

  .kx-kpi { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:13px 14px; min-height:104px; display:flex; flex-direction:column; box-shadow:0 1px 2px rgba(15,23,42,.04); }
  .kx-kpi-highlight { background:#f7fbff; border-color:#bfdbfe; box-shadow:0 0 0 1px rgba(191,219,254,.35); }
  .kx-kpi-in { background:#f7fdf9; border-color:#bbf7d0; }
  .kx-kpi-out { background:#fff7f7; border-color:#fecaca; }
  .kx-kpi-head { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; font-size:.73rem; font-weight:800; color:#475569; }
  .kx-kpi-head i { font-size:.92rem; }
  .kx-kpi-value { font-size:1.55rem; font-weight:800; color:#0f172a; line-height:1.15; margin-top:7px; }
  .kx-kpi-value small { font-size:.72rem; font-weight:800; color:#64748b; margin-left:3px; }
  .kx-kpi-sub { margin-top:auto; font-size:.7rem; color:#64748b; font-weight:600; padding-top:7px; }
  .kx-kpi-sub b { color:#475569; }
  .kx-pos { color:#15803d; }
  .kx-neg { color:#b91c1c; }

  /* ── Layout principal ───────────────────────────────── */
  .kx-main { display:grid; grid-template-columns:minmax(0,1.75fr) minmax(260px,.85fr); gap:14px; margin-bottom:14px; align-items:stretch; }
  @media (max-width:1080px) { .kx-main { grid-template-columns:1fr; } }
  .kx-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 1px 2px rgba(15,23,42,.04); overflow:hidden; min-width:0; }
  .kx-card-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:14px 16px 0; }
  .kx-card-title { margin:0; font-size:.95rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px; }
  .kx-card-title i { color:#0284c7; font-size:.85rem; }
  .kx-card-sub { margin:3px 0 0; font-size:.72rem; color:#94a3b8; font-weight:600; }
  .kx-card-hint { font-size:.7rem; color:#94a3b8; font-weight:700; text-align:right; line-height:1.4; white-space:nowrap; }
  .kx-card-body { padding:12px 16px 16px; }

  /* ── Gráfico de líneas ──────────────────────────────── */
  .kx-chart-wrap { overflow-x:auto; padding:2px 0 4px; }
  .kx-chart-svg { display:block; width:100%; min-width:520px; height:auto; overflow:visible; }
  .kx-grid-line { stroke:#eef2f7; stroke-width:1; stroke-dasharray:3 4; }
  .kx-axis-y, .kx-axis-x { fill:#94a3b8; font-size:10px; font-weight:700; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  .kx-line { fill:none; stroke:#0284c7; stroke-width:2.4; stroke-linecap:round; stroke-linejoin:round; }
  .kx-area-top { stop-color:#0284c7; stop-opacity:.26; }
  .kx-area-bottom { stop-color:#0284c7; stop-opacity:0; }
  .kx-dot { fill:#ffffff; stroke:#0284c7; stroke-width:2; transition:.15s; }
  .kx-dot-last { fill:#0284c7; stroke:#ffffff; stroke-width:2.4; }
  .kx-dot-hit { fill:transparent; cursor:pointer; }
  .kx-pt:hover .kx-dot { fill:#0284c7; stroke:#7dd3fc; stroke-width:3; }
  .kx-min-line { stroke:#f59e0b; stroke-width:1.4; stroke-dasharray:5 4; }
  .kx-min-lbl { fill:#b45309; font-size:9.5px; font-weight:900; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  .kx-last-lbl-bg { fill:#0284c7; }
  .kx-last-lbl { fill:#ffffff; font-size:10.5px; font-weight:900; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  .kx-chart-foot { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-top:10px; padding-top:9px; border-top:1px solid #f1f5f9; font-size:.68rem; color:#94a3b8; font-weight:700; }
  .kx-chart-foot b { color:#475569; }
  .kx-chart-card { display:flex; flex-direction:column; }
  .kx-chart-card .kx-card-body { flex:1; display:flex; flex-direction:column; }
  .kx-chart-extra { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px; margin-top:auto; padding-top:10px; }
  .kx-chart-extra > div { background:#f8fafc; border:1px solid #eef2f7; border-radius:7px; padding:6px 9px; min-width:0; }
  .kx-chart-extra span { display:block; font-size:.6rem; text-transform:uppercase; letter-spacing:.3px; color:#94a3b8; font-weight:900; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .kx-chart-extra strong { display:block; font-size:.82rem; font-weight:800; color:#0f172a; margin-top:1px; }
  .kx-chart-empty { height:196px; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#94a3b8; gap:6px; }
  .kx-chart-empty i { font-size:1.7rem; opacity:.4; }

  /* ── Resumen lateral ────────────────────────────────── */
  .kx-summary { display:flex; flex-direction:column; height:100%; }
  .kx-summary-list { display:flex; flex-direction:column; }
  .kx-summary-row { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:8px 0; border-bottom:1px dashed #eef2f7; font-size:.76rem; }
  .kx-summary-row:last-child { border-bottom:none; }
  .kx-summary-row > span { color:#64748b; font-weight:700; display:inline-flex; align-items:center; gap:6px; }
  .kx-summary-row > span i { width:13px; text-align:center; color:#94a3b8; font-size:.72rem; }
  .kx-summary-row > strong { color:#0f172a; font-weight:800; white-space:nowrap; }
  .kx-mix { margin-top:12px; }
  .kx-mix-lbl { display:flex; justify-content:space-between; font-size:.66rem; font-weight:900; color:#64748b; margin-bottom:5px; }
  .kx-mix-bar { display:flex; height:9px; border-radius:99px; overflow:hidden; background:#f1f5f9; }
  .kx-mix-in { background:linear-gradient(90deg,#15803d,#4ade80); }
  .kx-mix-out { background:linear-gradient(90deg,#f87171,#b91c1c); }
  .kx-alert { margin-top:12px; display:flex; align-items:center; gap:8px; padding:9px 10px; border-radius:7px; background:#fffbeb; border:1px solid #fde68a; color:#92400e; font-size:.7rem; font-weight:800; line-height:1.3; }
  .kx-ok { margin-top:12px; display:flex; align-items:center; gap:8px; padding:9px 10px; border-radius:7px; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:.7rem; font-weight:800; line-height:1.3; }

  /* ── Tabla ──────────────────────────────────────────── */
  .kx-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.05); }
  .kx-table-head { display:flex; align-items:center; gap:10px; flex-wrap:wrap; padding:14px 16px 12px; border-bottom:1px solid #eef2f7; }
  .kx-table-head h2 { margin:0; font-size:.95rem; font-weight:800; color:#0f172a; }
  .kx-table-head p { margin:3px 0 0; font-size:.71rem; color:#94a3b8; font-weight:600; }
  .kx-table-tools { display:flex; align-items:center; gap:6px; margin-left:auto; flex-wrap:wrap; }
  .kx-table-wrap { overflow-x:auto; }
  .kx-table { width:100%; border-collapse:collapse; table-layout:fixed; min-width:940px; }
  .kx-table.global { min-width:1120px; }
  .kx-table th, .kx-table td { overflow:hidden; }
  .kx-table thead th {
    background:#1e293b; color:#e2e8f0; font-size:.64rem; font-weight:800; text-transform:uppercase;
    letter-spacing:.3px; text-align:left; padding:9px 10px; white-space:nowrap;
  }
  .kx-table thead th.right { text-align:right; }
  .kx-table tbody td { padding:9px 10px; border-bottom:1px solid #eef2f7; font-size:.76rem; color:#0f172a; vertical-align:middle; }
  .kx-table tbody tr:last-child td { border-bottom:none; }
  .kx-table tbody tr:hover td { background:#f8fafc; }
  .kx-table .right { text-align:right; }
  .kx-table .center { text-align:center; }
  .kx-date { font-weight:800; white-space:nowrap; }
  .kx-time { font-size:.65rem; color:#94a3b8; font-weight:700; margin-top:1px; }
  .kx-doc { display:inline-flex; align-items:center; font-family:monospace; font-size:.7rem; font-weight:800; color:#0369a1; background:#e0f2fe; border:1px solid #bae6fd; border-radius:4px; padding:2px 6px; white-space:nowrap; }
  .kx-doc.salida { color:#b91c1c; background:#fee2e2; border-color:#fecaca; }
  .kx-doc.ajuste { color:#b45309; background:#fef3c7; border-color:#fde68a; }
  .kx-muted { font-size:.64rem; color:#94a3b8; font-weight:700; margin-top:2px; display:flex; align-items:center; gap:4px; }
  .kx-concept { font-weight:700; color:#334155; max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .kx-in { color:#15803d; font-weight:900; }
  .kx-out { color:#b91c1c; font-weight:900; }
  .kx-dash { color:#cbd5e1; font-weight:800; }
  .kx-strong { font-weight:900; color:#0f172a; white-space:nowrap; }
  .kx-prod-name { font-weight:800; color:#0f172a; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .kx-row-initial td { background:#f7fbff; border-top:1px solid #dbeafe; }
  .kx-row-initial:hover td { background:#f0f9ff !important; }
  .kx-empty { text-align:center; padding:2.2rem 1rem !important; color:#94a3b8; }
  .kx-empty i { font-size:1.9rem; opacity:.35; display:block; margin-bottom:8px; }
  .kx-empty strong { display:block; color:#475569; font-size:.88rem; margin-bottom:3px; }
  .kx-table tfoot td { padding:10px; background:#f8fafc; border-top:1px solid #e2e8f0; font-size:.74rem; font-weight:900; color:#0f172a; }
  .kx-table tfoot td.right { text-align:right; }
  .kx-table-foot { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 16px; border-top:1px solid #eef2f7; font-size:.69rem; color:#94a3b8; font-weight:700; flex-wrap:wrap; }
  .kx-table-foot b { color:#475569; }

  /* ── Modo oscuro ────────────────────────────────────── */
  body.dark-mode .kx-title, html.dark-mode .kx-title,
  body.dark-mode .kx-card-title, html.dark-mode .kx-card-title,
  body.dark-mode .kx-table-head h2, html.dark-mode .kx-table-head h2,
  body.dark-mode .kx-product-main strong, html.dark-mode .kx-product-main strong { color:#f1f5f9; }
  body.dark-mode .kx-filter-card, html.dark-mode .kx-filter-card,
  body.dark-mode .kx-card, html.dark-mode .kx-card,
  body.dark-mode .kx-table-card, html.dark-mode .kx-table-card,
  body.dark-mode .kx-kpi, html.dark-mode .kx-kpi { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .kx-kpi-highlight, html.dark-mode .kx-kpi-highlight { background:#10202f; border-color:#1e4e6e; }
  body.dark-mode .kx-kpi-in, html.dark-mode .kx-kpi-in { background:#10241a; border-color:#1e5236; }
  body.dark-mode .kx-kpi-out, html.dark-mode .kx-kpi-out { background:#2a1717; border-color:#5c2626; }
  body.dark-mode .kx-kpi-value, html.dark-mode .kx-kpi-value { color:#f1f5f9; }
  body.dark-mode .kx-kpi-head, html.dark-mode .kx-kpi-head { color:#cbd5e1; }
  body.dark-mode .kx-kpi-sub, html.dark-mode .kx-kpi-sub { color:#94a3b8; }
  body.dark-mode .kx-btn, html.dark-mode .kx-btn { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .kx-tabs, html.dark-mode .kx-tabs { border-color:#2c3244; }
  body.dark-mode .kx-tab, html.dark-mode .kx-tab { color:#cbd5e1; }
  body.dark-mode .kx-tab.active, html.dark-mode .kx-tab.active { background:#1a1e29; border-color:#2c3244; color:#7dd3fc; }
  body.dark-mode .kx-pill, html.dark-mode .kx-pill { background:#1a1e29; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .kx-pill.active, html.dark-mode .kx-pill.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .kx-chip, html.dark-mode .kx-chip { background:#202534; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .kx-filter-form, html.dark-mode .kx-filter-form { border-color:#2c3244; }
  body.dark-mode .kx-field > span, html.dark-mode .kx-field > span { color:#94a3b8; }
  body.dark-mode .kx-input, html.dark-mode .kx-input { background:#0f1420; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .kx-product-strip, html.dark-mode .kx-product-strip { background:#141822; border-color:#2c3244; }
  body.dark-mode .kx-product-main strong, html.dark-mode .kx-product-main strong,
  body.dark-mode .kx-product-stat strong, html.dark-mode .kx-product-stat strong { color:#f1f5f9; }
  body.dark-mode .kx-product-avatar, html.dark-mode .kx-product-avatar { background:#0c4a6e; color:#7dd3fc; }
  body.dark-mode .kx-grid-line, html.dark-mode .kx-grid-line { stroke:#2c3244; }
  body.dark-mode .kx-axis-y, html.dark-mode .kx-axis-y,
  body.dark-mode .kx-axis-x, html.dark-mode .kx-axis-x { fill:#94a3b8; }
  body.dark-mode .kx-line, html.dark-mode .kx-line { stroke:#38bdf8; }
  body.dark-mode .kx-area-top, html.dark-mode .kx-area-top { stop-color:#38bdf8; stop-opacity:.3; }
  body.dark-mode .kx-dot, html.dark-mode .kx-dot { fill:#1a1e29; stroke:#38bdf8; }
  body.dark-mode .kx-dot-last, html.dark-mode .kx-dot-last { fill:#38bdf8; stroke:#1a1e29; }
  body.dark-mode .kx-chart-foot, html.dark-mode .kx-chart-foot { border-color:#2c3244; }
  body.dark-mode .kx-chart-extra > div, html.dark-mode .kx-chart-extra > div { background:#141822; border-color:#2c3244; }
  body.dark-mode .kx-chart-extra strong, html.dark-mode .kx-chart-extra strong { color:#f1f5f9; }
  body.dark-mode .kx-summary-row, html.dark-mode .kx-summary-row { border-color:#2c3244; }
  body.dark-mode .kx-summary-row > span, html.dark-mode .kx-summary-row > span { color:#94a3b8; }
  body.dark-mode .kx-summary-row > strong, html.dark-mode .kx-summary-row > strong { color:#f1f5f9; }
  body.dark-mode .kx-table-head, html.dark-mode .kx-table-head { border-color:#2c3244; }
  body.dark-mode .kx-table tbody td, html.dark-mode .kx-table tbody td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .kx-table tbody tr:hover td, html.dark-mode .kx-table tbody tr:hover td { background:#202534; }
  body.dark-mode .kx-row-initial td, html.dark-mode .kx-row-initial td { background:#102534; border-color:#1e4e6e; }
  body.dark-mode .kx-row-initial:hover td, html.dark-mode .kx-row-initial:hover td { background:#122b3d !important; }
  body.dark-mode .kx-concept, html.dark-mode .kx-concept { color:#cbd5e1; }
  body.dark-mode .kx-strong, html.dark-mode .kx-strong,
  body.dark-mode .kx-prod-name, html.dark-mode .kx-prod-name,
  body.dark-mode .kx-date, html.dark-mode .kx-date { color:#f1f5f9; }
  body.dark-mode .kx-table tfoot td, html.dark-mode .kx-table tfoot td { background:#141822; border-color:#2c3244; color:#f1f5f9; }
  body.dark-mode .kx-table-foot, html.dark-mode .kx-table-foot { border-color:#2c3244; }
  body.dark-mode .kx-alert, html.dark-mode .kx-alert { background:#2a2413; border-color:#5c4a14; color:#fcd34d; }
  body.dark-mode .kx-ok, html.dark-mode .kx-ok { background:#10241a; border-color:#1e5236; color:#86efac; }
  body.dark-mode .kx-doc, html.dark-mode .kx-doc { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .kx-doc.salida, html.dark-mode .kx-doc.salida { background:#3b1d1d; border-color:#7f1d1d; color:#fca5a5; }
  body.dark-mode .kx-doc.ajuste, html.dark-mode .kx-doc.ajuste { background:#2a2413; border-color:#5c4a14; color:#fcd34d; }
  body.dark-mode .kx-dash, html.dark-mode .kx-dash { color:#475569; }
  body.dark-mode .kx-min-lbl, html.dark-mode .kx-min-lbl { fill:#fcd34d; }
  body.dark-mode .kx-last-lbl-bg, html.dark-mode .kx-last-lbl-bg { fill:#0369a1; }
  body.dark-mode .kx-min-line, html.dark-mode .kx-min-line { stroke:#fbbf24; }
</style>

<a href="{{ route('reportes.index') }}" class="kx-back"><i class="fa-solid fa-arrow-left"></i> Volver a Reportes</a>

<div class="kx-head">
  <div>
    <h1 class="kx-title">Reporte de Kardex</h1>
    <p class="kx-sub">Control físico y valorado del inventario · {{ $periodoLabel }}</p>
  </div>
  <div class="kx-head-actions">
    <a href="{{ route('reportes.index') }}" class="kx-btn"><i class="fa-solid fa-chart-pie"></i> Reportes</a>
    <a href="{{ route('reportes.kardex.csv', request()->query()) }}" class="kx-btn"><i class="fa-solid fa-file-csv"></i> Exportar CSV</a>
    <a href="{{ route('reportes.kardex.pdf', request()->query()) }}" target="_blank" class="kx-btn kx-btn-primary"><i class="fa-solid fa-print"></i> Imprimir Kardex</a>
  </div>
</div>

{{-- Pestañas --}}
<div class="kx-tabs">
  <a href="{{ $kxUrl(['tab' => 'producto']) }}" class="kx-tab {{ $tab === 'producto' ? 'active' : '' }}">
    <i class="fa-solid fa-box"></i> Kardex por Producto
  </a>
  <a href="{{ $kxUrl(['tab' => 'global']) }}" class="kx-tab {{ $tab === 'global' ? 'active' : '' }}">
    <i class="fa-solid fa-list-check"></i> Bitácora Global
  </a>
  <span class="kx-tab-meta">
    <i class="fa-regular fa-clock"></i> {{ $num($kpis['movimientos']) }} movimientos · {{ $periodoLabel }}
  </span>
</div>

{{-- Filtros --}}
<div class="kx-filter-card">
  <div class="kx-period-row">
    <span class="kx-period-lbl">Período</span>
    @foreach($periodos as $clave => $p)
      <a href="{{ $kxUrl(['periodo' => $clave]) }}" class="kx-pill {{ $periodo === $clave ? 'active' : '' }}">
        <i class="fa-solid {{ $p[1] }}"></i> {{ $p[0] }}
      </a>
    @endforeach
    <div class="kx-pill-spacer">
      <span class="kx-chip"><i class="fa-solid fa-boxes-stacked"></i> {{ $tab === 'producto' ? ($producto->nombre ?? 'Sin producto') : 'Todos los productos' }}</span>
      <span class="kx-chip"><i class="fa-solid fa-scale-balanced"></i> {{ $valoracionLabel }}</span>
    </div>
  </div>

  <form method="GET" action="{{ route('reportes.kardex.buscar') }}" class="kx-filter-form">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input type="hidden" name="periodo" value="rango">

    @if($tab === 'producto')
      <label class="kx-field kx-field-product">
        <span>Producto</span>
        <select name="producto_id" class="kx-input" onchange="this.form.submit()">
          @foreach($productos as $p)
            <option value="{{ $p->id }}" {{ (int) $productoId === (int) $p->id ? 'selected' : '' }}>
              {{ $p->nombre }}{{ $p->sku ? ' · ' . $p->sku : '' }}
            </option>
          @endforeach
        </select>
      </label>
    @endif

    <label class="kx-field kx-field-search">
      <span>Buscar</span>
      <input type="text" name="q" value="{{ $q }}" class="kx-input" placeholder="Nombre, SKU o código…">
    </label>

    <label class="kx-field kx-field-date">
      <span>Desde</span>
      <input type="date" name="desde" value="{{ $desdeStr }}" class="kx-input" onchange="this.form.submit()">
    </label>

    <label class="kx-field kx-field-date">
      <span>Hasta</span>
      <input type="date" name="hasta" value="{{ $hastaStr }}" class="kx-input" onchange="this.form.submit()">
    </label>

    <label class="kx-field kx-field-sm">
      <span>Bodega</span>
      <select name="bodega" class="kx-input" onchange="this.form.submit()">
        <option value="todas" {{ $bodega === 'todas' ? 'selected' : '' }}>Todas</option>
        @foreach($bodegas as $b)
          <option value="{{ $b }}" {{ $bodega === $b ? 'selected' : '' }}>{{ $b }}</option>
        @endforeach
      </select>
    </label>

    <label class="kx-field kx-field-sm">
      <span>Tipo</span>
      <select name="tipo" class="kx-input" onchange="this.form.submit()">
        <option value="todos" {{ $tipo === 'todos' ? 'selected' : '' }}>Todos</option>
        <option value="entrada" {{ $tipo === 'entrada' ? 'selected' : '' }}>Entradas</option>
        <option value="salida" {{ $tipo === 'salida' ? 'selected' : '' }}>Salidas</option>
        <option value="ajuste" {{ $tipo === 'ajuste' ? 'selected' : '' }}>Ajustes</option>
      </select>
    </label>

    <label class="kx-field kx-field-sm">
      <span>Valoración</span>
      <select name="valoracion" class="kx-input" onchange="this.form.submit()">
        @foreach($valoraciones as $clave => $nombre)
          <option value="{{ $clave }}" {{ $valoracion === $clave ? 'selected' : '' }}>{{ $nombre }}</option>
        @endforeach
      </select>
    </label>

    <button type="submit" class="kx-btn kx-btn-primary kx-apply"><i class="fa-solid fa-filter"></i> Aplicar</button>
  </form>
</div>

@if($tab === 'producto' && $producto)
  @php
    $stockProducto = (int) $producto->stock;
    $minProducto   = (int) $producto->stock_minimo;
  @endphp
  <div class="kx-product-strip">
    <span class="kx-product-avatar"><i class="fa-solid fa-box"></i></span>
    <div class="kx-product-main">
      <strong>{{ $producto->nombre }}</strong>
      <span>
        {{ $producto->sku ?: 'Sin SKU' }}
        @if($producto->codigo_barras) · {{ $producto->codigo_barras }} @endif
        @if($producto->categoria) · {{ $producto->categoria->nombre }} @endif
      </span>
    </div>
    <div class="kx-product-stats">
      <div class="kx-product-stat">
        <span>Stock actual</span>
        <strong class="{{ $stockProducto < $minProducto ? 'bad' : 'ok' }}">{{ $num($stockProducto) }} u.</strong>
      </div>
      <div class="kx-product-stat">
        <span>Stock mínimo</span>
        <strong>{{ $num($minProducto) }} u.</strong>
      </div>
      <div class="kx-product-stat">
        <span>Costo prom.</span>
        <strong>${{ $fmt($kpis['final_costo']) }}</strong>
      </div>
      <div class="kx-product-stat">
        <span>Precio venta</span>
        <strong>${{ $fmt($producto->precio_venta) }}</strong>
      </div>
    </div>
  </div>
@endif

{{-- KPI --}}
<div class="kx-kpis">
  <div class="kx-kpi">
    <div class="kx-kpi-head"><span>Saldo Inicial</span><i class="fa-solid fa-flag-checkered"></i></div>
    <div class="kx-kpi-value">{{ $num($kpis['inicial_qty']) }}<small>u.</small></div>
    <div class="kx-kpi-sub">Valorizado: <b>${{ $fmt($kpis['inicial_valor']) }}</b></div>
  </div>

  <div class="kx-kpi kx-kpi-in">
    <div class="kx-kpi-head"><span>Entradas</span><i class="fa-solid fa-arrow-down-to-bracket" style="color:#15803d"></i></div>
    <div class="kx-kpi-value kx-pos">+{{ $num($kpis['entradas_qty']) }}<small>u.</small></div>
    <div class="kx-kpi-sub">Valor: <b>${{ $fmt($kpis['entradas_valor']) }}</b></div>
  </div>

  <div class="kx-kpi kx-kpi-out">
    <div class="kx-kpi-head"><span>Salidas</span><i class="fa-solid fa-arrow-up-from-bracket" style="color:#b91c1c"></i></div>
    <div class="kx-kpi-value kx-neg">-{{ $num($kpis['salidas_qty']) }}<small>u.</small></div>
    <div class="kx-kpi-sub">Valor: <b>${{ $fmt($kpis['salidas_valor']) }}</b></div>
  </div>

  <div class="kx-kpi kx-kpi-highlight">
    <div class="kx-kpi-head"><span>Saldo Final</span><i class="fa-solid fa-warehouse" style="color:#0284c7"></i></div>
    <div class="kx-kpi-value">{{ $num($kpis['final_qty']) }}<small>u.</small></div>
    <div class="kx-kpi-sub">Valorizado: <b>${{ $fmt($kpis['final_valor']) }}</b></div>
  </div>

  <div class="kx-kpi">
    <div class="kx-kpi-head"><span>Variación Neta</span><i class="fa-solid fa-arrow-trend-up"></i></div>
    <div class="kx-kpi-value {{ $variacion > 0 ? 'kx-pos' : ($variacion < 0 ? 'kx-neg' : '') }}">
      {{ $variacion > 0 ? '+' : '' }}{{ $num($variacion) }}<small>u.</small>
    </div>
    <div class="kx-kpi-sub">
      @if($variacion > 0)
        Movimiento positivo en el período
      @elseif($variacion < 0)
        Consumo mayor a las entradas
      @else
        Sin variación en el período
      @endif
    </div>
  </div>
</div>

<div class="kx-main">
  {{-- Gráfico --}}
  <div class="kx-card kx-chart-card">
    <div class="kx-card-head">
      <div>
        <h2 class="kx-card-title"><i class="fa-solid fa-chart-area"></i> Evolución Histórica de Existencias</h2>
        <p class="kx-card-sub">Saldo de unidades al cierre de cada {{ $chart['por_mes'] ? 'mes' : 'día' }} del período.</p>
      </div>
      <span class="kx-card-hint">Stock mínimo: <b>{{ $num($chart['min']) }} u.</b></span>
    </div>
    <div class="kx-card-body">
      @if($nPoints > 0)
        @php
          $vbW = 720; $vbH = 284;
          $padL = 42; $padR = 16; $padT = 18; $padB = 30;
          $plotW = $vbW - $padL - $padR;
          $plotH = $vbH - $padT - $padB;

          $rawMax  = max(1, (int) $chart['max']);
          $mag     = pow(10, floor(log10($rawMax)));
          $norm    = $rawMax / $mag;
          $niceMax = 10 * $mag;
          foreach ([1, 2, 2.5, 5, 10] as $ns) {
              if ($norm <= $ns) { $niceMax = $ns * $mag; break; }
          }

          $xy = [];
          foreach ($points as $i => $pt) {
              $x = $nPoints === 1 ? $padL + $plotW / 2 : $padL + ($i / ($nPoints - 1)) * $plotW;
              $y = $padT + $plotH - min(1, max(0, $pt['value'] / $niceMax)) * $plotH;
              $xy[] = ['x' => $x, 'y' => $y, 'label' => $pt['label'], 'value' => (int) $pt['value']];
          }

          $d = 'M' . round($xy[0]['x'], 1) . ',' . round($xy[0]['y'], 1);
          for ($i = 1; $i < $nPoints; $i++) {
              $x0 = $xy[$i - 1]['x']; $y0 = $xy[$i - 1]['y'];
              $x1 = $xy[$i]['x'];     $y1 = $xy[$i]['y'];
              $mx = round(($x0 + $x1) / 2, 1);
              $d .= ' C' . $mx . ',' . round($y0, 1) . ' ' . $mx . ',' . round($y1, 1) . ' ' . round($x1, 1) . ',' . round($y1, 1);
          }
          $baseY  = $padT + $plotH;
          $areaD  = $d . ' L' . round($xy[$nPoints - 1]['x'], 1) . ',' . $baseY . ' L' . round($xy[0]['x'], 1) . ',' . $baseY . ' Z';

          $last      = $xy[$nPoints - 1];
          $colW      = $plotW / max(1, $nPoints);
          $lblEvery  = max(1, (int) ceil($nPoints / 7));
          $minY      = $chart['min'] > 0 ? $padT + $plotH - min(1, $chart['min'] / $niceMax) * $plotH : null;
          $fmtTick   = fn ($v) => number_format((int) round($v), 0);

          $serieVals = array_column($xy, 'value');
          $serieMin  = min($serieVals);
          $serieMax  = max($serieVals);
          $serieAvg  = array_sum($serieVals) / count($serieVals);

          $lw = max(38, strlen($num($last['value'])) * 6.6 + 16);
          $lx = min($last['x'] + 12, $padL + $plotW - $lw);
          $ly = $last['y'] - 25;
          if ($ly < $padT - 2) { $ly = $last['y'] + 11; }
        @endphp

        <div class="kx-chart-wrap">
          <svg class="kx-chart-svg" viewBox="0 0 {{ $vbW }} {{ $vbH }}" role="img"
               aria-label="Evolución de existencias. Cierre: {{ $num($last['value']) }} unidades.">
            <defs>
              <linearGradient id="kxAreaGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" class="kx-area-top"/>
                <stop offset="100%" class="kx-area-bottom"/>
              </linearGradient>
            </defs>

            {{-- Rejilla horizontal + eje Y --}}
            @for($t = 0; $t <= 4; $t++)
              @php
                $tv = $niceMax * $t / 4;
                $ty = $baseY - ($t / 4) * $plotH;
              @endphp
              <line class="kx-grid-line" x1="{{ $padL }}" y1="{{ round($ty, 1) }}" x2="{{ $padL + $plotW }}" y2="{{ round($ty, 1) }}"/>
              <text class="kx-axis-y" x="{{ $padL - 8 }}" y="{{ round($ty + 3.5, 1) }}" text-anchor="end">{{ $fmtTick($tv) }}</text>
            @endfor

            {{-- Etiquetas del eje X --}}
            @foreach($xy as $i => $c)
              @if($i % $lblEvery === 0 || $i === $nPoints - 1)
                @php
                  $anchor = 'middle';
                  $labelX = $c['x'];
                  if ($nPoints > 1 && $i === 0) { $anchor = 'start'; $labelX = $padL; }
                  elseif ($nPoints > 1 && $i === $nPoints - 1) { $anchor = 'end'; $labelX = $padL + $plotW; }
                @endphp
                <text class="kx-axis-x" x="{{ round($labelX, 1) }}" y="{{ $vbH - 8 }}" text-anchor="{{ $anchor }}">{{ $c['label'] }}</text>
              @endif
            @endforeach

            {{-- Línea de stock mínimo --}}
            @if($minY !== null)
              <line class="kx-min-line" x1="{{ $padL }}" y1="{{ round($minY, 1) }}" x2="{{ $padL + $plotW }}" y2="{{ round($minY, 1) }}"/>
              <text class="kx-min-lbl" x="{{ $padL + $plotW - 2 }}" y="{{ round(max($padT + 8, $minY - 6), 1) }}" text-anchor="end">Mín {{ $num($chart['min']) }}</text>
            @endif

            {{-- Área y línea --}}
            <path d="{{ $areaD }}" fill="url(#kxAreaGrad)"/>
            <path class="kx-line" d="{{ $d }}"/>

            {{-- Puntos con tooltip --}}
            @foreach($xy as $i => $c)
              <g class="kx-pt">
                <title>{{ $c['label'] }} · {{ $num($c['value']) }} u.</title>
                <rect class="kx-dot-hit" x="{{ round($c['x'] - $colW / 2, 1) }}" y="{{ $padT }}"
                      width="{{ round(max($colW, 8), 1) }}" height="{{ $plotH }}"/>
                <circle class="kx-dot {{ $i === $nPoints - 1 ? 'kx-dot-last' : '' }}"
                        cx="{{ round($c['x'], 1) }}" cy="{{ round($c['y'], 1) }}"
                        r="{{ $i === $nPoints - 1 ? 4.5 : 3 }}"/>
              </g>
            @endforeach

            {{-- Etiqueta del saldo final --}}
            <g>
              <rect class="kx-last-lbl-bg" x="{{ round($lx, 1) }}" y="{{ round($ly, 1) }}" width="{{ round($lw, 1) }}" height="17" rx="8.5"/>
              <text class="kx-last-lbl" x="{{ round($lx + $lw / 2, 1) }}" y="{{ round($ly + 12, 1) }}" text-anchor="middle">{{ $num($last['value']) }}</text>
            </g>
          </svg>
        </div>
        <div class="kx-chart-foot">
          <span><i class="fa-solid fa-circle" style="color:#0284c7;font-size:.5rem"></i> Existencias al cierre</span>
          <span>Inicio: <b>{{ $num($points[0]['value']) }} u.</b> · Cierre: <b>{{ $num($points[$nPoints - 1]['value']) }} u.</b> · Máx: <b>{{ $num($chart['max']) }} u.</b></span>
        </div>
        <div class="kx-chart-extra">
          <div><span>Saldo máximo</span><strong>{{ $num($serieMax) }} u.</strong></div>
          <div><span>Saldo mínimo</span><strong>{{ $num($serieMin) }} u.</strong></div>
          <div><span>Promedio</span><strong>{{ $num(round($serieAvg)) }} u.</strong></div>
        </div>
      @else
        <div class="kx-chart-empty">
          <i class="fa-solid fa-chart-area"></i>
          <strong style="color:#475569">Sin datos para graficar</strong>
          <span style="font-size:.75rem">Ajusta el período o los filtros seleccionados.</span>
        </div>
      @endif
    </div>
  </div>

  {{-- Resumen de valorización --}}
  <div class="kx-card">
    <div class="kx-card-head">
      <div>
        <h2 class="kx-card-title"><i class="fa-solid fa-coins"></i> Resumen de Valorización</h2>
        <p class="kx-card-sub">{{ $valoracionLabel }}</p>
      </div>
    </div>
    <div class="kx-card-body kx-summary">
      <div class="kx-summary-list">
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-boxes-stacked"></i> Productos analizados</span>
          <strong>{{ $num($resumen['productos']) }}</strong>
        </div>
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-layer-group"></i> Unidades al cierre</span>
          <strong>{{ $num($kpis['final_qty']) }} u.</strong>
        </div>
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-sack-dollar"></i> Inventario valorizado</span>
          <strong>${{ $fmt($kpis['final_valor']) }}</strong>
        </div>
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-tag"></i> Costo promedio unitario</span>
          <strong>${{ $fmt($kpis['final_costo']) }}</strong>
        </div>
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-triangle-exclamation"></i> Stock mínimo acumulado</span>
          <strong>{{ $num($resumen['minimo']) }} u.</strong>
        </div>
        <div class="kx-summary-row">
          <span><i class="fa-solid fa-list-check"></i> Movimientos del período</span>
          <strong>{{ $num($kpis['movimientos']) }}</strong>
        </div>
      </div>

      <div class="kx-mix">
        <div class="kx-mix-lbl">
          <span>Entradas {{ $num($kpis['entradas_qty']) }} u.</span>
          <span>Salidas {{ $num($kpis['salidas_qty']) }} u.</span>
        </div>
        <div class="kx-mix-bar">
          <div class="kx-mix-in" style="width:{{ $entPct }}%"></div>
          <div class="kx-mix-out" style="width:{{ $salPct }}%"></div>
        </div>
      </div>

      @if($bajoMinimo)
        <div class="kx-alert">
          <i class="fa-solid fa-triangle-exclamation"></i>
          El saldo final está por debajo del stock mínimo configurado.
        </div>
      @else
        <div class="kx-ok">
          <i class="fa-solid fa-circle-check"></i>
          El saldo final cubre el stock mínimo del período.
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Libro auxiliar --}}
<div class="kx-table-card">
  <div class="kx-table-head">
    <div>
      <h2>Libro Auxiliar de Kardex</h2>
      <p>Detalle cronológico de entradas, salidas y saldos valorizados.</p>
    </div>
    <div class="kx-table-tools">
      <span class="kx-chip"><i class="fa-solid fa-list-ol"></i> {{ $num($kpis['movimientos']) }} filas</span>
      <span class="kx-chip"><i class="fa-solid fa-filter"></i> {{ $tipoLabel }}</span>
      <span class="kx-chip"><i class="fa-solid fa-warehouse"></i> {{ $bodega === 'todas' ? 'Todas las bodegas' : $bodega }}</span>
    </div>
  </div>

  <div class="kx-table-wrap">
    <table class="kx-table {{ $tab === 'global' ? 'global' : '' }}">
      <thead>
        <tr>
          <th style="width:88px">Fecha / Hora</th>
          @if($tab === 'global')
            <th style="width:160px">Producto</th>
          @endif
          <th style="width:100px">Documento</th>
          <th>Concepto y Bodega</th>
          <th class="right" style="width:60px">Entrada</th>
          <th class="right" style="width:80px">Total Ent.</th>
          <th class="right" style="width:60px">Salida</th>
          <th class="right" style="width:80px">Total Sal.</th>
          <th class="right" style="width:64px">Saldo</th>
          <th class="right" style="width:78px">Costo Prom.</th>
          <th class="right" style="width:90px">Valorizado</th>
        </tr>
      </thead>
      <tbody>
        {{-- Saldo inicial --}}
        <tr class="kx-row-initial">
          <td>
            <div class="kx-date">{{ $desde->format('d/m/Y') }}</div>
            <div class="kx-time">{{ $desde->format('H:i') }}</div>
          </td>
          @if($tab === 'global')
            <td>
              <div class="kx-prod-name">Todos los productos</div>
              <div class="kx-muted">{{ $num($resumen['productos']) }} artículos</div>
            </td>
          @endif
          <td><span class="kx-doc">INICIAL</span></td>
          <td>
            <div class="kx-concept">Inventario disponible al inicio del período</div>
            <div class="kx-muted"><i class="fa-solid fa-warehouse"></i> {{ $bodega === 'todas' ? 'Todas las bodegas' : $bodega }} · Sistema</div>
          </td>
          <td class="right kx-dash">—</td>
          <td class="right kx-dash">—</td>
          <td class="right kx-dash">—</td>
          <td class="right kx-dash">—</td>
          <td class="right kx-strong">{{ $num($kpis['inicial_qty']) }}</td>
          <td class="right">${{ $fmt($kpis['inicial_costo']) }}</td>
          <td class="right kx-strong">${{ $fmt($kpis['inicial_valor']) }}</td>
        </tr>

        @forelse($movimientos as $m)
          @php $esEntrada = $m['delta'] > 0; @endphp
          <tr>
            <td>
              <div class="kx-date">{{ $m['fecha']->format('d/m/Y') }}</div>
              <div class="kx-time">{{ $m['fecha']->format('H:i') }}</div>
            </td>
            @if($tab === 'global')
              <td>
                <div class="kx-prod-name" title="{{ $m['producto'] }}">{{ $m['producto'] }}</div>
                <div class="kx-muted">{{ $m['sku'] ?: 'Sin SKU' }}</div>
              </td>
            @endif
            <td>
              <span class="kx-doc {{ $m['clase'] }}">{{ $m['documento'] }}</span>
              <div class="kx-muted">{{ $m['tipo_documento'] }}</div>
            </td>
            <td>
              <div class="kx-concept" title="{{ $m['concepto'] }}">{{ $m['concepto'] }}</div>
              <div class="kx-muted"><i class="fa-solid fa-warehouse"></i> {{ $m['bodega'] }} · {{ $m['usuario'] }}</div>
            </td>
            @if($esEntrada)
              <td class="right"><span class="kx-in">+{{ $num($m['delta']) }}</span></td>
              <td class="right">${{ $fmt($m['total_mov']) }}</td>
              <td class="right kx-dash">—</td>
              <td class="right kx-dash">—</td>
            @else
              <td class="right kx-dash">—</td>
              <td class="right kx-dash">—</td>
              <td class="right"><span class="kx-out">{{ $num(abs($m['delta'])) }}</span></td>
              <td class="right">${{ $fmt($m['total_mov']) }}</td>
            @endif
            <td class="right kx-strong">{{ $num($m['saldo']) }}</td>
            <td class="right">${{ $fmt($m['costo_prom']) }}</td>
            <td class="right kx-strong">${{ $fmt($m['valor']) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="{{ $tab === 'global' ? 11 : 10 }}" class="kx-empty">
              <i class="fa-solid fa-inbox"></i>
              <strong>Sin movimientos en el período</strong>
              Prueba con otro rango de fechas, bodega o tipo de movimiento.
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr>
          <td colspan="{{ $tab === 'global' ? 4 : 3 }}">Totales del período</td>
          <td class="right">{{ $num($kpis['entradas_qty']) }}</td>
          <td class="right">${{ $fmt($kpis['entradas_valor']) }}</td>
          <td class="right">{{ $num($kpis['salidas_qty']) }}</td>
          <td class="right">${{ $fmt($kpis['salidas_valor']) }}</td>
          <td class="right">{{ $num($kpis['final_qty']) }}</td>
          <td class="right">—</td>
          <td class="right">${{ $fmt($kpis['final_valor']) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="kx-table-foot">
    <span>
      <i class="fa-regular fa-calendar"></i>
      {{ $desde->format('d/m/Y') }} — {{ $hasta->format('d/m/Y') }} ·
      {{ $num($kpis['movimientos']) }} movimientos
    </span>
    <span>Saldo final al {{ $hasta->format('d/m/Y') }}: <b>{{ $num($kpis['final_qty']) }} u. · ${{ $fmt($kpis['final_valor']) }}</b></span>
  </div>
</div>
@endsection
