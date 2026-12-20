@extends('layouts.main')
@section('title','Ventas por Vendedor')

@section('content')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $pct = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.');
  $vpUrl = fn (array $overrides = []) => route('ventas.vendedor', array_merge($vpBase, $overrides));
  $hoyStr = now()->toDateString();
  $iniciales = fn ($nombre) => mb_strtoupper(mb_substr(trim((string) $nombre), 0, 1));
  $metodos = [
    'efectivo'      => ['Efectivo', 'fa-money-bill-wave'],
    'tarjeta'       => ['Tarjeta', 'fa-credit-card'],
    'transferencia' => ['Transferencia', 'fa-building-columns'],
  ];
  $modos = [
    'turno'   => ['Por Turno', 'fa-clock'],
    'dia'     => ['Día / Fecha', 'fa-calendar-day'],
    'hora'    => ['Por Hora', 'fa-stopwatch'],
    'semanal' => ['Semanal', 'fa-calendar-week'],
    'mes'     => ['Mes', 'fa-calendar-days'],
    'rango'   => ['Rango de fechas y horas', 'fa-calendar-range'],
  ];
@endphp

<style>
  /* ── Encabezado ─────────────────────────────────────── */
  .vp-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .vp-btn {
    display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 13px; border-radius:var(--radius, 6px);
    border:1px solid #e2e8f0; background:#fff; color:#334155; font-weight:800; font-size:.82rem;
    cursor:pointer; text-decoration:none; white-space:nowrap; transition:.15s; line-height:1.2;
  }
  .vp-btn:hover { background:#f8fafc; border-color:#cbd5e1; color:#0f172a; }
  .vp-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .vp-btn-primary:hover { background:#0369a1; border-color:#0369a1; color:#fff; }

  /* ── Filtro / período ───────────────────────────────── */
  .vp-filter-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; margin-bottom:16px; box-shadow:0 1px 2px rgba(15,23,42,.04); }
  .vp-period-row { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .vp-mode {
    display:inline-flex; align-items:center; gap:6px; padding:7px 11px; border-radius:6px;
    border:1px solid transparent; color:#475569; font-size:.78rem; font-weight:800; text-decoration:none;
    background:transparent; transition:.15s; white-space:nowrap;
  }
  .vp-mode:hover { background:#f1f5f9; color:#0f172a; }
  .vp-mode.active { background:#0284c7; color:#fff; border-color:#0284c7; }
  .vp-mode i { font-size:.75rem; }

  .vp-filter-bottom { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-top:13px; padding-top:13px; border-top:1px solid #eef2f7; }
  .vp-date-form { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .vp-field { display:inline-flex; align-items:center; gap:7px; height:38px; border:1px solid #cbd5e1; background:#fff; border-radius:6px; padding:0 8px 0 10px; }
  .vp-field i { color:#94a3b8; font-size:.8rem; }
  .vp-field span { font-size:.72rem; color:#64748b; font-weight:800; white-space:nowrap; }
  .vp-field input, .vp-field select {
    border:none; outline:none; background:transparent; font-size:.82rem; color:#0f172a;
    font-weight:700; padding:0; min-width:0;
  }
  .vp-field input[type=date] { width:125px; }
  .vp-field input[type=time] { width:58px; }
  .vp-field select { height:100%; cursor:pointer; }
  .vp-hoy {
    display:inline-flex; align-items:center; justify-content:center; height:38px; padding:0 12px;
    border-radius:6px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155;
    font-size:.72rem; font-weight:900; letter-spacing:.3px; text-decoration:none;
  }
  .vp-hoy:hover { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }

  .vp-turno-pills { display:inline-flex; align-items:center; gap:5px; margin-left:auto; flex-wrap:wrap; }
  .vp-turno-lbl { font-size:.73rem; font-weight:800; color:#64748b; margin-right:2px; }
  .vp-pill {
    display:inline-flex; align-items:center; gap:5px; padding:6px 11px; border-radius:99px;
    border:1px solid #e2e8f0; background:#fff; color:#64748b; font-size:.73rem; font-weight:800;
    text-decoration:none; transition:.15s; white-space:nowrap;
  }
  .vp-pill:hover { background:#f8fafc; color:#334155; }
  .vp-pill.active { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .vp-pill i { font-size:.65rem; }

  .vp-active-cut { margin-left:auto; display:inline-flex; align-items:center; gap:7px; font-size:.72rem; font-weight:800; color:#475569; white-space:nowrap; }
  .vp-active-cut .dot { width:7px; height:7px; border-radius:50%; background:#22c55e; box-shadow:0 0 0 3px rgba(34,197,94,.15); }

  /* ── KPI ────────────────────────────────────────────── */
  .vp-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:16px; }
  @media (max-width:1100px) { .vp-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:560px)  { .vp-kpis { grid-template-columns:1fr; } }

  .vp-kpi { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:15px 16px; min-height:110px; display:flex; flex-direction:column; box-shadow:0 1px 2px rgba(15,23,42,.04); }
  .vp-kpi-highlight { background:#f7fbff; border-color:#bae6fd; box-shadow:0 0 0 1px rgba(186,230,253,.35); }
  .vp-kpi-alert { background:#fffdf3; border-color:#fde68a; }
  .vp-kpi-head { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; font-size:.77rem; font-weight:800; color:#475569; }
  .vp-kpi-head i { font-size:.95rem; }
  .vp-kpi-value { font-size:1.7rem; font-weight:800; color:#0f172a; line-height:1.15; margin-top:8px; }
  .vp-kpi-sub { margin-top:auto; font-size:.73rem; color:#64748b; font-weight:600; padding-top:8px; }
  .vp-kpi-sub b { color:#475569; }
  .vp-kpi-pos { color:#15803d; }
  .vp-kpi-neg { color:#b91c1c; }

  /* ── Layout de contenido ────────────────────────────── */
  .vp-main { display:grid; grid-template-columns:minmax(0,1.62fr) minmax(300px,.92fr); gap:14px; margin-bottom:16px; align-items:start; }
  @media (max-width:1080px) { .vp-main { grid-template-columns:1fr; } }
  .vp-col { display:flex; flex-direction:column; gap:14px; min-width:0; }

  .vp-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 1px 2px rgba(15,23,42,.04); overflow:hidden; }
  .vp-card-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:14px 16px 0; }
  .vp-card-title { margin:0; font-size:.95rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px; }
  .vp-card-title i { color:#0284c7; font-size:.85rem; }
  .vp-card-sub { margin:3px 0 0; font-size:.73rem; color:#94a3b8; font-weight:600; }
  .vp-card-hint { font-size:.7rem; color:#94a3b8; font-weight:600; text-align:right; line-height:1.4; max-width:250px; }
  .vp-card-body { padding:12px 16px 16px; }

  /* ── Comparativa ────────────────────────────────────── */
  .vp-comp-list { display:flex; flex-direction:column; gap:8px; }
  .vp-comp-row {
    display:grid; grid-template-columns:34px minmax(0,1fr) auto; gap:10px; align-items:center;
    border:1px solid #eef2f7; border-radius:8px; padding:9px 10px; text-decoration:none; color:inherit;
    transition:.15s;
  }
  .vp-comp-row:hover { background:#f8fafc; border-color:#e2e8f0; }
  .vp-comp-row.is-active { border-color:#7dd3fc; background:#f0f9ff; box-shadow:0 0 0 1px rgba(125,211,252,.3); }
  .vp-avatar {
    width:30px; height:30px; border-radius:50%; background:#e0f2fe; color:#0369a1;
    display:inline-flex !important; align-items:center; justify-content:center;
    font-weight:900; font-size:.78rem; line-height:1; flex-shrink:0; margin-top:0 !important;
  }
  .vp-comp-main { min-width:0; }
  .vp-comp-top { display:flex; align-items:center; justify-content:space-between; gap:8px; }
  .vp-comp-name { font-size:.82rem; font-weight:800; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .vp-comp-meta { font-size:.68rem; color:#64748b; font-weight:800; white-space:nowrap; }
  .vp-comp-sub { font-size:.69rem; color:#94a3b8; font-weight:600; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .vp-comp-barwrap { height:5px; background:#f1f5f9; border-radius:99px; overflow:hidden; margin-top:6px; }
  .vp-comp-bar { height:100%; border-radius:99px; background:linear-gradient(90deg,#0284c7,#38bdf8); min-width:0; }
  .vp-comp-bar.green { background:linear-gradient(90deg,#15803d,#4ade80); }
  .vp-comp-amount { text-align:right; white-space:nowrap; }
  .vp-comp-amount strong { display:block; font-size:.82rem; color:#0f172a; font-weight:900; }
  .vp-comp-amount span { font-size:.66rem; color:#94a3b8; font-weight:700; }

  /* ── Distribución horaria ───────────────────────────── */
  .vp-chart { position:relative; display:flex; align-items:flex-end; gap:8px; height:146px; padding:18px 2px 0; border-bottom:0; }
  .vp-chart-col { flex:1; min-width:0; display:flex; flex-direction:column; align-items:center; height:100%; }
  .vp-chart-bar { width:100%; max-width:34px; flex:1; display:flex; align-items:flex-end; }
  .vp-chart-bar > div { width:100%; border-radius:4px 4px 0 0; background:linear-gradient(180deg,#38bdf8,#0284c7); min-height:0; transition:.25s; }
  .vp-chart-count { font-size:.65rem; color:#64748b; font-weight:800; margin-top:5px; }
  .vp-chart-label { font-size:.62rem; color:#94a3b8; font-weight:700; margin-top:1px; white-space:nowrap; }
  .vp-chart-foot { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-top:9px; padding-top:9px; border-top:1px solid #f1f5f9; font-size:.68rem; color:#94a3b8; font-weight:700; }

  /* ── Ficha de turno ─────────────────────────────────── */
  .vp-ficha { background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 1px 2px rgba(15,23,42,.04); overflow:hidden; }
  .vp-ficha-body { padding:12px 16px 16px; }
  .vp-ficha-user { display:flex; align-items:center; gap:10px; margin-bottom:12px; }
  .vp-ficha-user .vp-avatar { width:38px; height:38px; font-size:.95rem; line-height:1; }
  .vp-ficha-user > div > strong { display:block; font-size:.95rem; color:#0f172a; font-weight:800; line-height:1.2; }
  .vp-ficha-user > div > span { display:block; font-size:.71rem; color:#94a3b8; font-weight:600; margin-top:2px; }
  .vp-ficha-tags { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:13px; }
  .vp-tag { display:inline-flex; align-items:center; gap:5px; font-size:.66rem; font-weight:800; color:#475569; background:#f8fafc; border:1px solid #e2e8f0; border-radius:5px; padding:4px 7px; }
  .vp-tag-matutino { background:#fef3c7; border-color:#fde68a; color:#b45309; }
  .vp-tag-vespertino { background:#e0f2fe; border-color:#bae6fd; color:#0369a1; }
  .vp-tag-nocturno { background:#ede9fe; border-color:#ddd6fe; color:#6d28d9; }
  .vp-tag-sin { background:#f1f5f9; border-color:#e2e8f0; color:#64748b; }

  .vp-ficha-section { border-top:1px solid #f1f5f9; padding-top:11px; margin-top:11px; }
  .vp-ficha-lbl { font-size:.67rem; text-transform:uppercase; letter-spacing:.4px; color:#94a3b8; font-weight:900; margin-bottom:7px; }
  .vp-ficha-row { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:4px 0; font-size:.76rem; }
  .vp-ficha-row > span { color:#64748b; font-weight:700; display:inline-flex; align-items:center; gap:6px; }
  .vp-ficha-row > span i { width:13px; text-align:center; color:#94a3b8; }
  .vp-ficha-row > strong { color:#0f172a; font-weight:800; white-space:nowrap; }
  .vp-ficha-row small { color:#94a3b8; font-weight:700; }
  .vp-ficha-total { display:flex; justify-content:space-between; align-items:center; gap:10px; margin-top:12px; padding-top:11px; border-top:1px dashed #e2e8f0; }
  .vp-ficha-total span { font-size:.72rem; text-transform:uppercase; letter-spacing:.4px; color:#64748b; font-weight:900; }
  .vp-ficha-total strong { font-size:1.45rem; font-weight:900; color:#0f172a; line-height:1; }

  .vp-liquidar {
    margin-top:13px; width:100%; display:inline-flex; align-items:center; justify-content:center; gap:8px;
    height:40px; border:none; border-radius:var(--radius, 6px); background:#0284c7; color:#fff; font-size:.78rem;
    font-weight:800; cursor:pointer; transition:.15s;
  }
  .vp-liquidar:hover { background:#0369a1; }
  .vp-liquidar:disabled { background:#cbd5e1; cursor:not-allowed; }

  /* ── Tabla ──────────────────────────────────────────── */
  .vp-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.05); margin-bottom:16px; }
  .vp-table-head { display:flex; align-items:center; gap:10px; flex-wrap:wrap; padding:12px 14px; border-bottom:1px solid #eef2f7; }
  .vp-search { display:flex; align-items:center; gap:7px; height:36px; border:1px solid #cbd5e1; border-radius:6px; padding:0 6px 0 10px; min-width:250px; max-width:360px; flex:1 1 250px; }
  .vp-search > i { color:#94a3b8; font-size:.78rem; }
  .vp-search input { flex:1; min-width:0; border:none; outline:none; background:transparent; font-size:.8rem; color:#0f172a; }
  .vp-search input::placeholder { color:#94a3b8; }
  .vp-search button { border:none; background:#f1f5f9; color:#475569; border-radius:4px; font-size:.7rem; font-weight:800; padding:5px 8px; cursor:pointer; }
  .vp-search button:hover { background:#e2e8f0; }
  .vp-chip { display:inline-flex; align-items:center; gap:5px; padding:5px 10px; border-radius:99px; background:#f1f5f9; border:1px solid #e2e8f0; color:#475569; font-size:.7rem; font-weight:800; }
  .vp-order { display:flex; align-items:center; gap:6px; margin-left:auto; font-size:.7rem; color:#64748b; font-weight:700; white-space:nowrap; }
  .vp-order select { height:32px; border:1px solid #cbd5e1; border-radius:5px; background:#fff; font-size:.72rem; font-weight:700; color:#334155; padding:0 6px; outline:none; cursor:pointer; }

  .vp-table-wrap { overflow-x:auto; }
  .vp-table { width:100%; border-collapse:collapse; min-width:980px; }
  .vp-table thead th {
    background:#f8f9fc; color:#858796; font-size:.72rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.05em; text-align:left; padding:10px 12px; white-space:nowrap;
    border-bottom:2px solid #e2e8f0;
  }
  .vp-table thead th.center { text-align:center; }
  .vp-table thead th.right { text-align:right; }
  .vp-table tbody td { padding:10px 12px; border-bottom:1px solid #f1f3f8; font-size:.79rem; color:#0f172a; vertical-align:middle; }
  .vp-table tbody tr:last-child td { border-bottom:none; }
  .vp-table tbody tr:hover td { background:#f8fafc; }
  .vp-table tbody tr.is-selected td { background:#f0f9ff; }
  .vp-table .center { text-align:center; }
  .vp-table .right { text-align:right; }
  .vp-seller-cell { display:flex; align-items:center; gap:8px; min-width:170px; }
  .vp-seller-cell > div > strong { display:block; font-size:.79rem; font-weight:800; color:#0f172a; line-height:1.2; }
  .vp-seller-cell > div > span { display:block; font-size:.66rem; color:#94a3b8; font-weight:600; margin-top:2px; }
  .vp-muted { color:#94a3b8; font-size:.7rem; font-weight:600; white-space:nowrap; }
  .vp-strong { font-weight:900; color:#0f172a; white-space:nowrap; }
  .vp-pos { color:#15803d; font-weight:800; }
  .vp-neg { color:#b91c1c; font-weight:800; }
  .vp-money { font-weight:800; white-space:nowrap; }
  .vp-subline { font-size:.64rem; color:#94a3b8; font-weight:700; margin-top:2px; white-space:nowrap; }
  .vp-com-badge { display:inline-flex; align-items:center; gap:3px; background:#e0f2fe; border:1px solid #bae6fd; color:#0369a1; border-radius:99px; padding:3px 7px; font-size:.68rem; font-weight:900; white-space:nowrap; }
  .vp-com-badge small { font-size:.6rem; color:#0284c7; font-weight:800; }
  .vp-anul { display:inline-flex; align-items:center; justify-content:center; min-width:22px; height:22px; border-radius:99px; background:#f1f5f9; color:#64748b; font-size:.68rem; font-weight:900; }
  .vp-anul-bad { background:#fee2e2; color:#b91c1c; }
  .vp-eye { display:inline-flex; align-items:center; justify-content:center; width:27px; height:27px; border-radius:6px; border:1px solid #e2e8f0; color:#64748b; background:#fff; text-decoration:none; }
  .vp-eye:hover { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
  .vp-empty { text-align:center; padding:2.4rem 1rem !important; color:#94a3b8; }
  .vp-empty i { font-size:1.9rem; opacity:.35; display:block; margin-bottom:8px; }
  .vp-empty strong { display:block; color:#475569; font-size:.9rem; margin-bottom:3px; }
  .vp-table-foot { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 14px; border-top:1px solid #eef2f7; font-size:.7rem; color:#94a3b8; font-weight:600; flex-wrap:wrap; }

  /* ── Comprobantes ───────────────────────────────────── */
  .vp-receipts { background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; box-shadow:0 1px 2px rgba(15,23,42,.04); }
  .vp-receipts-head { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:14px 16px; border-bottom:1px solid #eef2f7; flex-wrap:wrap; }
  .vp-receipts-head h2 { margin:0; font-size:.92rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px; }
  .vp-receipts-head h2 i { color:#0284c7; }
  .vp-receipts-head p { margin:3px 0 0; font-size:.7rem; color:#94a3b8; font-weight:600; }
  .vp-receipts-head > span { font-size:.68rem; color:#94a3b8; font-weight:700; }
  .vp-receipts-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; padding:14px 16px 16px; }
  @media (max-width:900px) { .vp-receipts-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  @media (max-width:560px) { .vp-receipts-grid { grid-template-columns:1fr; } }
  .vp-receipt { border:1px solid #e2e8f0; border-radius:8px; padding:10px 11px; background:#fbfdff; }
  .vp-receipt-top { display:flex; justify-content:space-between; align-items:center; gap:8px; }
  .vp-receipt-top strong { font-size:.73rem; font-weight:900; color:#0369a1; font-family:monospace; }
  .vp-method { display:inline-flex; align-items:center; gap:4px; font-size:.6rem; font-weight:900; text-transform:uppercase; color:#64748b; background:#f1f5f9; border-radius:4px; padding:2px 5px; }
  .vp-method i { color:#94a3b8; }
  .vp-receipt-mid { font-size:.67rem; color:#94a3b8; font-weight:700; margin-top:7px; }
  .vp-receipt-total { font-size:1.05rem; font-weight:900; color:#0f172a; margin-top:4px; }
  .vp-receipt-foot { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:6px; font-size:.64rem; color:#94a3b8; font-weight:600; }
  .vp-receipt-foot a { color:#0284c7; font-weight:800; text-decoration:none; }
  .vp-receipt-foot a:hover { text-decoration:underline; }
  .vp-receipts-empty { grid-column:1/-1; text-align:center; padding:1.8rem 1rem; color:#94a3b8; font-size:.8rem; font-weight:600; }

  /* ── Modal liquidación ──────────────────────────────── */
  .vp-modal { position:fixed; inset:0; background:rgba(15,23,42,.55); display:none; align-items:center; justify-content:center; padding:20px; z-index:9000; }
  .vp-modal.show { display:flex; }
  .vp-modal-box { background:#fff; border-radius:10px; width:100%; max-width:420px; padding:20px; box-shadow:0 20px 50px rgba(15,23,42,.35); }
  .vp-modal-box h3 { margin:0; font-size:1.05rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px; }
  .vp-modal-box h3 i { color:#0284c7; }
  .vp-modal-box p { margin:4px 0 0; color:#64748b; font-size:.78rem; font-weight:600; }
  .vp-modal-amount { margin:16px 0; padding:14px; border-radius:9px; background:#f0f9ff; border:1px solid #bae6fd; text-align:center; }
  .vp-modal-amount span { display:block; font-size:.68rem; color:#0369a1; font-weight:900; text-transform:uppercase; letter-spacing:.4px; }
  .vp-modal-amount strong { display:block; font-size:1.8rem; color:#0f172a; font-weight:900; margin-top:3px; }
  .vp-modal-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:16px; }
  .vp-modal-actions button { height:38px; padding:0 14px; border-radius:6px; font-size:.78rem; font-weight:800; cursor:pointer; border:1px solid #cbd5e1; background:#fff; color:#475569; }
  .vp-modal-actions button.confirm { background:#0284c7; border-color:#0284c7; color:#fff; }
  .vp-modal-actions button.confirm:hover { background:#0369a1; }

  /* ── Modo oscuro ────────────────────────────────────── */
  body.dark-mode .vp-ficha-user strong, html.dark-mode .vp-ficha-user strong,
  body.dark-mode .vp-card-title, html.dark-mode .vp-card-title,
  body.dark-mode .vp-receipts-head h2, html.dark-mode .vp-receipts-head h2 { color:#f1f5f9; }
  body.dark-mode .vp-receipts-head h2 i, html.dark-mode .vp-receipts-head h2 i,
  body.dark-mode .vp-modal-box h3 i, html.dark-mode .vp-modal-box h3 i { color:#38bdf8; }
  body.dark-mode .vp-kpi, html.dark-mode .vp-kpi,
  body.dark-mode .vp-card, html.dark-mode .vp-card,
  body.dark-mode .vp-ficha, html.dark-mode .vp-ficha,
  body.dark-mode .vp-table-card, html.dark-mode .vp-table-card,
  body.dark-mode .vp-receipts, html.dark-mode .vp-receipts,
  body.dark-mode .vp-filter-card, html.dark-mode .vp-filter-card { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .vp-kpi-highlight, html.dark-mode .vp-kpi-highlight { background:#10202f; border-color:#1e4e6e; }
  body.dark-mode .vp-kpi-alert, html.dark-mode .vp-kpi-alert { background:#2a2413; border-color:#5c4a14; }
  body.dark-mode .vp-kpi-value, html.dark-mode .vp-kpi-value { color:#f1f5f9; }
  body.dark-mode .vp-kpi-head, html.dark-mode .vp-kpi-head { color:#cbd5e1; }
  body.dark-mode .vp-kpi-sub, html.dark-mode .vp-kpi-sub { color:#94a3b8; }
  body.dark-mode .vp-kpi-pos, html.dark-mode .vp-kpi-pos,
  body.dark-mode .vp-pos, html.dark-mode .vp-pos { color:#4ade80; }
  body.dark-mode .vp-kpi-neg, html.dark-mode .vp-kpi-neg,
  body.dark-mode .vp-neg, html.dark-mode .vp-neg { color:#f87171; }
  body.dark-mode .vp-avatar, html.dark-mode .vp-avatar { background:#0c4a6e; color:#e0f2fe; }
  body.dark-mode .vp-btn, html.dark-mode .vp-btn { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .vp-btn:hover, html.dark-mode .vp-btn:hover { background:#242938; border-color:#475569; color:#f1f5f9; }
  body.dark-mode .vp-btn-primary, html.dark-mode .vp-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  body.dark-mode .vp-btn-primary:hover, html.dark-mode .vp-btn-primary:hover { background:#0369a1; border-color:#0369a1; color:#fff; }
  body.dark-mode .vp-liquidar:disabled, html.dark-mode .vp-liquidar:disabled { background:#334155; color:#94a3b8; }
  body.dark-mode .vp-mode, html.dark-mode .vp-mode { color:#cbd5e1; }
  body.dark-mode .vp-mode.active, html.dark-mode .vp-mode.active { background:#0284c7; border-color:#0284c7; color:#fff; }
  body.dark-mode .vp-filter-bottom, html.dark-mode .vp-filter-bottom { border-color:#2c3244; }
  body.dark-mode .vp-field, html.dark-mode .vp-field { background:#0f1420; border-color:#334155; }
  body.dark-mode .vp-field input, html.dark-mode .vp-field input,
  body.dark-mode .vp-field select, html.dark-mode .vp-field select { color:#f1f5f9; }
  body.dark-mode .vp-hoy, html.dark-mode .vp-hoy { background:#0f1420; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .vp-pill, html.dark-mode .vp-pill { background:#1a1e29; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .vp-pill.active, html.dark-mode .vp-pill.active { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .vp-active-cut, html.dark-mode .vp-active-cut { color:#cbd5e1; }
  body.dark-mode .vp-comp-row, html.dark-mode .vp-comp-row { border-color:#2c3244; }
  body.dark-mode .vp-comp-row:hover, html.dark-mode .vp-comp-row:hover { background:#202534; }
  body.dark-mode .vp-comp-row.is-active, html.dark-mode .vp-comp-row.is-active { background:#102534; border-color:#1e4e6e; }
  body.dark-mode .vp-comp-name, html.dark-mode .vp-comp-name,
  body.dark-mode .vp-comp-amount strong, html.dark-mode .vp-comp-amount strong { color:#f1f5f9; }
  body.dark-mode .vp-comp-barwrap, html.dark-mode .vp-comp-barwrap { background:#2c3244; }
  body.dark-mode .vp-chart-foot, html.dark-mode .vp-chart-foot { border-color:#2c3244; }
  body.dark-mode .vp-ficha-section, html.dark-mode .vp-ficha-section { border-color:#2c3244; }
  body.dark-mode .vp-ficha-row > span, html.dark-mode .vp-ficha-row > span { color:#94a3b8; }
  body.dark-mode .vp-ficha-row > strong, html.dark-mode .vp-ficha-row > strong,
  body.dark-mode .vp-ficha-total strong, html.dark-mode .vp-ficha-total strong { color:#f1f5f9; }
  body.dark-mode .vp-ficha-total, html.dark-mode .vp-ficha-total { border-color:#2c3244; }
  body.dark-mode .vp-tag, html.dark-mode .vp-tag { background:#202534; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .vp-table-head, html.dark-mode .vp-table-head { border-color:#2c3244; }
  body.dark-mode .vp-search, html.dark-mode .vp-search { background:#0f1420; border-color:#334155; }
  body.dark-mode .vp-search input, html.dark-mode .vp-search input { color:#f1f5f9; }
  body.dark-mode .vp-search button, html.dark-mode .vp-search button { background:#202534; color:#e2e8f0; }
  body.dark-mode .vp-search button:hover, html.dark-mode .vp-search button:hover { background:#2c3244; }
  body.dark-mode .vp-chip, html.dark-mode .vp-chip { background:#202534; border-color:#2c3244; color:#cbd5e1; }
  body.dark-mode .vp-order, html.dark-mode .vp-order { color:#94a3b8; }
  body.dark-mode .vp-anul, html.dark-mode .vp-anul { background:#202534; color:#cbd5e1; }
  body.dark-mode .vp-anul-bad, html.dark-mode .vp-anul-bad { background:#3b1d1d; color:#fca5a5; }
  body.dark-mode .vp-method, html.dark-mode .vp-method { background:#202534; color:#cbd5e1; }
  body.dark-mode .vp-com-badge, html.dark-mode .vp-com-badge { background:#0c4a6e; border-color:#0284c7; color:#e0f2fe; }
  body.dark-mode .vp-com-badge small, html.dark-mode .vp-com-badge small { color:#7dd3fc; }
  body.dark-mode .vp-order select, html.dark-mode .vp-order select { background:#0f1420; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .vp-table thead th, html.dark-mode .vp-table thead th { background:#202534; color:#94a3b8; border-color:#2c3244; }
  body.dark-mode .vp-table tbody td, html.dark-mode .vp-table tbody td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .vp-table tbody tr:hover td, html.dark-mode .vp-table tbody tr:hover td { background:#202534; }
  body.dark-mode .vp-table tbody tr.is-selected td, html.dark-mode .vp-table tbody tr.is-selected td { background:#102534; }
  body.dark-mode .vp-seller-cell strong, html.dark-mode .vp-seller-cell strong,
  body.dark-mode .vp-strong, html.dark-mode .vp-strong { color:#f1f5f9; }
  body.dark-mode .vp-eye, html.dark-mode .vp-eye { background:#1a1e29; border-color:#334155; color:#cbd5e1; }
  body.dark-mode .vp-table-foot, html.dark-mode .vp-table-foot { border-color:#2c3244; }
  body.dark-mode .vp-receipts-head, html.dark-mode .vp-receipts-head { border-color:#2c3244; }
  body.dark-mode .vp-receipt, html.dark-mode .vp-receipt { background:#141822; border-color:#2c3244; }
  body.dark-mode .vp-receipt-total, html.dark-mode .vp-receipt-total { color:#f1f5f9; }
  body.dark-mode .vp-modal-box, html.dark-mode .vp-modal-box { background:#1a1e29; border:1px solid #2c3244; }
  body.dark-mode .vp-modal-box h3, html.dark-mode .vp-modal-box h3 { color:#f1f5f9; }
  body.dark-mode .vp-modal-amount, html.dark-mode .vp-modal-amount { background:#0c2433; border-color:#1e4e6e; }
  body.dark-mode .vp-modal-amount strong, html.dark-mode .vp-modal-amount strong { color:#f1f5f9; }
  body.dark-mode .vp-modal-actions button, html.dark-mode .vp-modal-actions button { background:#1a1e29; border-color:#334155; color:#e2e8f0; }
  body.dark-mode .vp-modal-actions button.confirm, html.dark-mode .vp-modal-actions button.confirm { background:#0284c7; border-color:#0284c7; color:#fff; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-user-tie"></i> Ventas por Vendedor
    </h1>
  </div>
  <div class="vp-head-actions">
    <a href="{{ route('ventas.vendedor.csv', request()->query()) }}" class="vp-btn">
      <i class="fa-solid fa-file-csv"></i> Exportar CSV
    </a>
    <a href="{{ route('ventas.vendedor.pdf', request()->query()) }}" target="_blank" class="vp-btn vp-btn-primary">
      <i class="fa-solid fa-print"></i> Imprimir
    </a>
  </div>
</div>

{{-- Período y turnos --}}
<div class="vp-filter-card">
  <div class="vp-period-row">
    @foreach($modos as $clave => $modo)
      <a href="{{ $vpUrl(['periodo' => $clave]) }}" class="vp-mode {{ $filtros['periodo'] === $clave ? 'active' : '' }}">
        <i class="fa-solid {{ $modo[1] }}"></i> {{ $modo[0] }}
      </a>
    @endforeach
  </div>

  <div class="vp-filter-bottom">
    <form method="GET" action="{{ route('ventas.vendedor') }}" class="vp-date-form">
      <input type="hidden" name="periodo" value="{{ $filtros['periodo'] }}">
      <input type="hidden" name="orden" value="{{ $filtros['orden'] }}">
      @if($filtros['q'] !== '')
        <input type="hidden" name="q" value="{{ $filtros['q'] }}">
      @endif
      @if($filtros['turno'] !== 'todos')
        <input type="hidden" name="turno" value="{{ $filtros['turno'] }}">
      @endif
      @if($seleccionado)
        <input type="hidden" name="vendedor" value="{{ $seleccionado['id'] }}">
      @endif

      @if($filtros['periodo'] === 'rango')
        <label class="vp-field">
          <i class="fa-solid fa-calendar-days"></i><span>Desde</span>
          <input type="datetime-local" name="desde" value="{{ $filtros['desde'] }}" onchange="this.form.submit()">
        </label>
        <label class="vp-field">
          <i class="fa-solid fa-calendar-days"></i><span>Hasta</span>
          <input type="datetime-local" name="hasta" value="{{ $filtros['hasta'] }}" onchange="this.form.submit()">
        </label>
      @else
        <label class="vp-field">
          <i class="fa-solid fa-calendar-days"></i><span>Fecha exacta</span>
          <input type="date" name="fecha" value="{{ $filtros['fecha'] }}" onchange="this.form.submit()">
        </label>
        <a href="{{ $vpUrl(['fecha' => $hoyStr, 'periodo' => 'dia']) }}" class="vp-hoy">HOY</a>

        @if($filtros['periodo'] === 'turno')
          <label class="vp-field">
            <i class="fa-solid fa-clock"></i><span>De</span>
            <input type="time" name="hora_desde" value="{{ $filtros['hora_desde'] }}" onchange="this.form.submit()">
          </label>
          <label class="vp-field">
            <i class="fa-solid fa-clock"></i><span>A</span>
            <input type="time" name="hora_hasta" value="{{ $filtros['hora_hasta'] }}" onchange="this.form.submit()">
          </label>
        @endif

        @if($filtros['periodo'] === 'hora')
          <label class="vp-field">
            <i class="fa-solid fa-stopwatch"></i><span>Hora</span>
            <select name="hora" onchange="this.form.submit()">
              @for($h = 0; $h < 24; $h++)
                <option value="{{ $h }}" {{ (int) $filtros['hora'] === $h ? 'selected' : '' }}>
                  {{ str_pad((string) $h, 2, '0', STR_PAD_LEFT) }}:00
                </option>
              @endfor
            </select>
          </label>
        @endif
      @endif

      <noscript><button type="submit" class="vp-btn">Filtrar</button></noscript>
    </form>

    @if($filtros['periodo'] !== 'rango')
      <div class="vp-turno-pills">
        <span class="vp-turno-lbl">Turno:</span>
        <a href="{{ $vpUrl(['turno' => 'todos']) }}" class="vp-pill {{ $filtros['turno'] === 'todos' ? 'active' : '' }}">
          <i class="fa-solid fa-layer-group"></i> Todos
        </a>
        @foreach($turnos as $clave => $t)
          <a href="{{ $vpUrl(['turno' => $clave]) }}" class="vp-pill {{ $filtros['turno'] === $clave ? 'active' : '' }}">
            <i class="fa-solid {{ $t['icono'] }}"></i> {{ $t['nombre'] }}
          </a>
        @endforeach
      </div>
    @endif

    <div class="vp-active-cut">
      <span class="dot"></span> Corte activo: {{ $resumen['vendedores'] }} {{ $resumen['vendedores'] === 1 ? 'vendedor' : 'vendedores' }}
    </div>
  </div>
</div>

{{-- KPI --}}
<div class="vp-kpis">
  <div class="vp-kpi vp-kpi-highlight">
    <div class="vp-kpi-head">
      <span>Ventas Netas en Curso</span>
      <i class="fa-solid {{ $resumen['total'] >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
    </div>
    <div class="vp-kpi-value">${{ $fmt($resumen['total']) }}</div>
    <div class="vp-kpi-sub">Meta: <b>${{ $fmt($resumen['meta']) }}</b> · {{ $pct($resumen['metaPct']) }}% completado</div>
  </div>

  <div class="vp-kpi">
    <div class="vp-kpi-head">
      <span>Operaciones y Ticket Prom.</span>
      <i class="fa-solid fa-receipt"></i>
    </div>
    <div class="vp-kpi-value">{{ $resumen['tickets'] }} <span style="font-size:.85rem;color:#64748b;font-weight:700">ventas</span></div>
    <div class="vp-kpi-sub">Ticket promedio <b>${{ $fmt($resumen['ticketPromedio']) }}</b></div>
  </div>

  <div class="vp-kpi">
    <div class="vp-kpi-head">
      <span>Comisiones del Corte</span>
      <i class="fa-solid fa-coins"></i>
    </div>
    <div class="vp-kpi-value vp-kpi-pos">${{ $fmt($resumen['comisiones']) }}</div>
    <div class="vp-kpi-sub">Liquidadas según esquema del período</div>
  </div>

  <div class="vp-kpi vp-kpi-alert">
    <div class="vp-kpi-head">
      <span>Anulaciones y Devoluciones</span>
      <i class="fa-solid fa-rotate-left"></i>
    </div>
    <div class="vp-kpi-value vp-kpi-neg">${{ $fmt($resumen['anuladasMonto']) }}</div>
    <div class="vp-kpi-sub">{{ $resumen['anuladas'] }} {{ $resumen['anuladas'] === 1 ? 'anulación' : 'anulaciones' }} en el corte</div>
  </div>
</div>

<div class="vp-main">
  <div class="vp-col">
    {{-- Comparativa vs meta --}}
    <div class="vp-card">
      <div class="vp-card-head">
        <div>
          <h2 class="vp-card-title"><i class="fa-solid fa-chart-simple"></i> Comparativa de Vendedores vs Meta</h2>
          <p class="vp-card-sub">Cada barra compara la venta neta del vendedor contra su meta individual.</p>
        </div>
        <span class="vp-card-hint">Meta por vendedor: ${{ $fmt($metaVendedor) }}</span>
      </div>
      <div class="vp-card-body">
        <div class="vp-comp-list">
          @forelse($vendedores as $v)
            @php
              $w = min(100, max(0, (float) $v['metaPct']));
            @endphp
            <a href="{{ $vpUrl(['vendedor' => $v['id']]) }}" class="vp-comp-row {{ $seleccionado && $seleccionado['id'] === $v['id'] ? 'is-active' : '' }}">
              <span class="vp-avatar">{{ $iniciales($v['nombre']) }}</span>
              <div class="vp-comp-main">
                <div class="vp-comp-top">
                  <span class="vp-comp-name">{{ $v['nombre'] }}</span>
                  <span class="vp-comp-meta">{{ $v['metaPct'] >= 100 ? 'Meta alcanzada' : 'Meta ' . $pct($v['metaPct']) . '%' }}</span>
                </div>
                <div class="vp-comp-sub">{{ $v['turnoNombre'] }}{{ $v['horario'] !== '—' ? ' · ' . $v['horario'] : '' }}</div>
                <div class="vp-comp-barwrap">
                  <div class="vp-comp-bar {{ $v['metaPct'] >= 100 ? 'green' : '' }}" style="width:{{ $w }}%"></div>
                </div>
              </div>
              <div class="vp-comp-amount">
                <strong>${{ $fmt($v['total']) }}</strong>
                <span>{{ $v['ventas'] }} {{ $v['ventas'] === 1 ? 'venta' : 'ventas' }}</span>
              </div>
            </a>
          @empty
            <div class="vp-empty" style="padding:1.8rem 1rem">
              <i class="fa-solid fa-user-slash"></i>
              <strong>Sin vendedores para el filtro</strong>
              Prueba con otro período o limpia la búsqueda.
            </div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Distribución horaria --}}
    <div class="vp-card">
      <div class="vp-card-head">
        <div>
          <h2 class="vp-card-title"><i class="fa-solid fa-clock"></i> Distribución por Franja Horaria</h2>
          <p class="vp-card-sub">Concentración de ventas por bloques de 3 horas del período.</p>
        </div>
        <span class="vp-card-hint">Barra = monto vendido · Número = operaciones</span>
      </div>
      <div class="vp-card-body">
        <div class="vp-chart">
          @foreach($franjas as $f)
            @php $alto = $maxFranja > 0 ? max(0, ($f['total'] / $maxFranja) * 100) : 0; @endphp
            <div class="vp-chart-col" title="{{ $f['label'] }} · ${{ $fmt($f['total']) }} · {{ $f['count'] }} ventas">
              <div class="vp-chart-bar"><div style="height:{{ $alto }}%"></div></div>
              <div class="vp-chart-count">{{ $f['count'] }}</div>
              <div class="vp-chart-label">{{ $f['label'] }}</div>
            </div>
          @endforeach
        </div>
        <div class="vp-chart-foot">
          <span><i class="fa-solid fa-circle" style="color:#0284c7"></i> Monto por franja horaria</span>
          <span>{{ $resumen['tickets'] }} operaciones · ${{ $fmt($resumen['total']) }}</span>
        </div>
      </div>
    </div>
  </div>

  {{-- Ficha del vendedor --}}
  <div class="vp-col">
    <div class="vp-ficha">
      <div class="vp-card-head">
        <div>
          <h2 class="vp-card-title"><i class="fa-solid fa-id-card-clip"></i> Ficha de Turno y Comisiones</h2>
          <p class="vp-card-sub">Detalle del vendedor seleccionado</p>
        </div>
        @if($seleccionado)
          <a href="{{ $vpUrl(['vendedor' => $seleccionado['id']]) }}" class="vp-eye" title="Actualizar ficha">
            <i class="fa-solid fa-rotate"></i>
          </a>
        @endif
      </div>

      @if($seleccionado)
        <div class="vp-ficha-body">
          <div class="vp-ficha-user">
            <span class="vp-avatar">{{ $iniciales($seleccionado['nombre']) }}</span>
            <div>
              <strong>{{ $seleccionado['nombre'] }}</strong>
              <span>{{ $seleccionado['turnoNombre'] }}{{ $seleccionado['horario'] !== '—' ? ' · ' . $seleccionado['horario'] : '' }}</span>
            </div>
          </div>

          <div class="vp-ficha-tags">
            <span class="vp-tag vp-tag-{{ $seleccionado['turnoClave'] ?? 'sin' }}">
              <i class="fa-solid {{ $seleccionado['turnoClave'] ? $turnos[$seleccionado['turnoClave']]['icono'] : 'fa-minus' }}"></i>
              {{ $seleccionado['turnoNombre'] }}
            </span>
            <span class="vp-tag"><i class="fa-solid fa-clock"></i> {{ $rangoLabel }}</span>
          </div>

          <div class="vp-ficha-section" style="border-top:none;padding-top:0;margin-top:0">
            <div class="vp-ficha-lbl">Comisiones por método de pago</div>
            @foreach($metodos as $clave => $meta)
              @php $cm = $seleccionado['comisionPorMetodo'][$clave]; @endphp
              <div class="vp-ficha-row">
                <span><i class="fa-solid {{ $meta[1] }}"></i> {{ $meta[0] }} <small>({{ $cm['count'] }})</small></span>
                <strong>${{ $fmt($cm['monto']) }}</strong>
              </div>
            @endforeach
          </div>

          <div class="vp-ficha-section">
            <div class="vp-ficha-row">
              <span><i class="fa-solid fa-chart-line"></i> Margen del corte</span>
              <strong>${{ $fmt($seleccionado['margen']) }} <small>({{ $pct($seleccionado['margenPct']) }}%)</small></strong>
            </div>
            <div class="vp-ficha-row">
              <span><i class="fa-solid fa-tags"></i> Descuentos otorgados</span>
              <strong>${{ $fmt($seleccionado['descuentos']) }}</strong>
            </div>
            <div class="vp-ficha-row">
              <span><i class="fa-solid fa-percent"></i> Tasa de descuento</span>
              <strong>{{ $pct($seleccionado['tasaDescuento']) }}%</strong>
            </div>
          </div>

          <div class="vp-ficha-total">
            <span>Comisión del Corte</span>
            <strong>${{ $fmt($seleccionado['comisiones']) }}</strong>
          </div>

          <button type="button" class="vp-liquidar"
                  data-id="{{ $seleccionado['id'] }}"
                  data-nombre="{{ $seleccionado['nombre'] }}"
                  data-monto="{{ number_format($seleccionado['comisiones'], 2, '.', '') }}"
                  data-periodo="{{ $rangoLabel }}"
                  onclick="vpAbrirLiquidacion(this)"
                  {{ $seleccionado['ventas'] > 0 ? '' : 'disabled' }}>
            <i class="fa-solid fa-money-check-dollar"></i> Liquidar Comisiones
          </button>
        </div>
      @else
        <div class="vp-empty">
          <i class="fa-solid fa-user-slash"></i>
          <strong>Sin vendedor seleccionado</strong>
          Ajusta los filtros del corte.
        </div>
      @endif
    </div>
  </div>
</div>

{{-- Tabla de vendedores --}}
<div class="vp-table-card">
  <div class="vp-table-head">
    <form method="GET" action="{{ route('ventas.vendedor') }}" class="vp-search">
      <input type="hidden" name="periodo" value="{{ $filtros['periodo'] }}">
      <input type="hidden" name="fecha" value="{{ $filtros['fecha'] }}">
      <input type="hidden" name="turno" value="{{ $filtros['turno'] }}">
      <input type="hidden" name="orden" value="{{ $filtros['orden'] }}">
      @if($filtros['periodo'] === 'rango')
        <input type="hidden" name="desde" value="{{ $filtros['desde'] }}">
        <input type="hidden" name="hasta" value="{{ $filtros['hasta'] }}">
      @endif
      @if($filtros['periodo'] === 'turno')
        <input type="hidden" name="hora_desde" value="{{ $filtros['hora_desde'] }}">
        <input type="hidden" name="hora_hasta" value="{{ $filtros['hora_hasta'] }}">
      @endif
      @if($filtros['periodo'] === 'hora')
        <input type="hidden" name="hora" value="{{ $filtros['hora'] }}">
      @endif
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" name="q" value="{{ $filtros['q'] }}" placeholder="Buscar vendedor o correo...">
      <button type="submit">Buscar</button>
    </form>

    <span class="vp-chip"><i class="fa-solid fa-users"></i> Todos</span>

    <form method="GET" action="{{ route('ventas.vendedor') }}" class="vp-order">
      <input type="hidden" name="periodo" value="{{ $filtros['periodo'] }}">
      <input type="hidden" name="fecha" value="{{ $filtros['fecha'] }}">
      <input type="hidden" name="turno" value="{{ $filtros['turno'] }}">
      <input type="hidden" name="q" value="{{ $filtros['q'] }}">
      @if($seleccionado)
        <input type="hidden" name="vendedor" value="{{ $seleccionado['id'] }}">
      @endif
      <span>Ordenar por:</span>
      <select name="orden" onchange="this.form.submit()">
        <option value="total"      {{ $filtros['orden'] === 'total' ? 'selected' : '' }}>Monto Total</option>
        <option value="ventas"     {{ $filtros['orden'] === 'ventas' ? 'selected' : '' }}>Número de Ventas</option>
        <option value="comisiones" {{ $filtros['orden'] === 'comisiones' ? 'selected' : '' }}>Comisiones</option>
        <option value="nombre"     {{ $filtros['orden'] === 'nombre' ? 'selected' : '' }}>Nombre A–Z</option>
      </select>
    </form>
  </div>

  <div class="vp-table-wrap">
    <table class="vp-table">
      <thead>
        <tr>
          <th style="width:34px">#</th>
          <th>Vendedor y Turno</th>
          <th>Período</th>
          <th class="center" style="width:66px">Ventas</th>
          <th class="center" style="width:66px">Tickets</th>
          <th class="right" style="width:92px">Venta Total</th>
          <th class="right" style="width:84px">Promedio</th>
          <th class="right" style="width:88px">Margen</th>
          <th class="right" style="width:104px">Comisiones</th>
          <th class="center" style="width:70px">Anuladas</th>
          <th class="center" style="width:60px">Detalle</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vendedores as $i => $v)
          @php
            $comPct = $v['total'] > 0 ? ($v['comisiones'] / $v['total']) * 100 : 0;
          @endphp
          <tr class="{{ $seleccionado && $seleccionado['id'] === $v['id'] ? 'is-selected' : '' }}">
            <td class="vp-muted">{{ $i + 1 }}</td>
            <td>
              <div class="vp-seller-cell">
                <span class="vp-avatar">{{ $iniciales($v['nombre']) }}</span>
                <div>
                  <strong>{{ $v['nombre'] }}</strong>
                  <span>{{ $v['turnoNombre'] }}{{ $v['horario'] !== '—' ? ' · ' . $v['horario'] : '' }}</span>
                </div>
              </div>
            </td>
            <td><span class="vp-muted">{{ $rangoLabel }}</span></td>
            <td class="center"><span class="vp-strong">{{ $v['ventas'] }}</span></td>
            <td class="center"><span class="vp-muted" style="font-size:.76rem">{{ $v['tickets'] }}</span></td>
            <td class="right"><span class="vp-strong">${{ $fmt($v['total']) }}</span></td>
            <td class="right"><span class="vp-money">${{ $fmt($v['promedio']) }}</span></td>
            <td class="right">
              <span class="{{ $v['margen'] < 0 ? 'vp-neg' : 'vp-pos' }}">${{ $fmt($v['margen']) }}</span>
              <div class="vp-subline">{{ $pct($v['margenPct']) }}%</div>
            </td>
            <td class="right">
              <span class="vp-com-badge">${{ $fmt($v['comisiones']) }} <small>({{ $pct($comPct) }}%)</small></span>
            </td>
            <td class="center"><span class="vp-anul {{ $v['anuladas'] > 0 ? 'vp-anul-bad' : '' }}">{{ $v['anuladas'] }}</span></td>
            <td class="center">
              <a href="{{ $vpUrl(['vendedor' => $v['id']]) }}" class="vp-eye" title="Ver ficha de {{ $v['nombre'] }}">
                <i class="fa-solid fa-eye"></i>
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="11" class="vp-empty">
              <i class="fa-solid fa-magnifying-glass"></i>
              <strong>Sin vendedores para los filtros seleccionados</strong>
              Prueba con otro período, turno o limpia la búsqueda.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="vp-table-foot">
    <span>Mostrando {{ count($vendedores) }} {{ count($vendedores) === 1 ? 'vendedor' : 'vendedores' }} · {{ $periodoTitulo }}</span>
    <span>Actualizado {{ now()->format('d/m/Y H:i') }}</span>
  </div>
</div>

{{-- Comprobantes del vendedor seleccionado --}}
@if($seleccionado)
  <div class="vp-receipts">
    <div class="vp-receipts-head">
      <div>
        <h2><i class="fa-solid fa-receipt"></i> Comprobantes en el corte de {{ $seleccionado['nombre'] }}</h2>
      </div>
      <span>Auditoría del corte · {{ now()->format('H:i') }}</span>
    </div>
    <div class="vp-receipts-grid">
      @forelse($comprobantes as $c)
        <article class="vp-receipt">
          <div class="vp-receipt-top">
            <strong>{{ $c->codigo }}</strong>
            <span class="vp-method"><i class="fa-solid {{ $metodos[$c->metodo_pago][1] ?? 'fa-wallet' }}"></i> {{ $metodos[$c->metodo_pago][0] ?? ucfirst($c->metodo_pago) }}</span>
          </div>
          <div class="vp-receipt-mid">
            <i class="fa-solid fa-clock"></i> {{ $c->created_at->format('d/m/Y H:i') }}
            · {{ $c->items->sum('cantidad') }} {{ $c->items->sum('cantidad') === 1 ? 'artículo' : 'artículos' }}
          </div>
          <div class="vp-receipt-total">${{ $fmt($c->total) }}</div>
          <div class="vp-receipt-foot">
            <span>Cliente: {{ $c->cliente->nombre ?? 'Consumidor final' }}</span>
            <a href="{{ route('ventas.ver', $c->id) }}">Ver venta →</a>
          </div>
        </article>
      @empty
        <div class="vp-receipts-empty">
          <i class="fa-solid fa-folder-open"></i> Sin comprobantes para {{ $seleccionado['nombre'] }} en este período.
        </div>
      @endforelse
    </div>
  </div>
@endif

{{-- Modal de liquidación --}}
<div class="vp-modal" id="vpLiqModal">
  <div class="vp-modal-box">
    <h3><i class="fa-solid fa-money-check-dollar"></i> Liquidar comisiones</h3>
    <p>Vendedor: <strong id="vpLiqNombre">—</strong></p>
    <p>Período: <span id="vpLiqPeriodo">—</span></p>

    <div class="vp-modal-amount">
      <span>Comisión del corte</span>
      <strong>$<span id="vpLiqMonto">0.00</span></strong>
    </div>

    <form method="POST" action="{{ route('ventas.vendedor.liquidar') }}">
      @csrf
      <input type="hidden" name="vendedor_id" id="vpLiqId">
      <input type="hidden" name="monto" id="vpLiqMontoInput">
      <input type="hidden" name="periodo" id="vpLiqPeriodoInput">

      <div class="vp-modal-actions">
        <button type="button" onclick="vpCerrarLiquidacion()">Cancelar</button>
        <button type="submit" class="confirm"><i class="fa-solid fa-check"></i> Confirmar liquidación</button>
      </div>
    </form>
  </div>
</div>

<script>
  function vpAbrirLiquidacion(btn) {
    const monto = parseFloat(btn.dataset.monto || '0');
    document.getElementById('vpLiqNombre').textContent = btn.dataset.nombre;
    document.getElementById('vpLiqPeriodo').textContent = btn.dataset.periodo;
    document.getElementById('vpLiqMonto').textContent = monto.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('vpLiqId').value = btn.dataset.id;
    document.getElementById('vpLiqMontoInput').value = monto.toFixed(2);
    document.getElementById('vpLiqPeriodoInput').value = btn.dataset.periodo;
    document.getElementById('vpLiqModal').classList.add('show');
  }

  function vpCerrarLiquidacion() {
    document.getElementById('vpLiqModal').classList.remove('show');
  }

  document.getElementById('vpLiqModal').addEventListener('click', function (e) {
    if (e.target === this) vpCerrarLiquidacion();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') vpCerrarLiquidacion();
  });
</script>
@endsection
