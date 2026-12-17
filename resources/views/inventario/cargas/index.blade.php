@extends('layouts.main')
@section('title', 'Cargas de Inventario')

@section('content')
@php
  $estadoActual = request('estado', 'todas');
  if (!array_key_exists($estadoActual, $estados)) $estadoActual = 'todas';
  $hayFiltros = request()->filled('desde') || request()->filled('hasta') || request()->filled('sucursal')
      || request()->filled('tipo') || request()->filled('q');
  $parametrosBase = request()->except(['estado', 'page']);
  $tabUrl = fn ($k) => route('inventario.cargas.index', array_merge($parametrosBase, ['estado' => $k]));
  $tipoClases = [
      'inventario_inicial' => 'ci-tipo-inicial',
      'remision'           => 'ci-tipo-remision',
      'traslado'           => 'ci-tipo-traslado',
  ];
@endphp
<style>
.main-content, .content-area { min-width: 0 !important; }
.ci-wrap { max-width: 1600px; margin: 0 auto; }

/* Cabecera */
.ci-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
.ci-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.82rem; color:#64748b; margin-bottom:8px; }
.ci-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.ci-breadcrumb a:hover { text-decoration:underline; }
.ci-breadcrumb i { font-size:.6rem; opacity:.7; }
.ci-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .ci-breadcrumb .cur, body.dark-mode .ci-breadcrumb .cur { color:#f1f5f9; }
.ci-title { margin:0; font-size:1.85rem; font-weight:900; color:#0f172a; letter-spacing:-.02em; display:flex; align-items:center; gap:12px; }
.ci-title .ci-title-ico { width:40px; height:40px; border-radius:11px; background:linear-gradient(135deg,#0ea5e9,#0284c7); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:1.05rem; box-shadow:0 6px 14px rgba(2,132,199,.28); }
html.dark-mode .ci-title, body.dark-mode .ci-title { color:#f8fafc; }
.ci-sub { margin:6px 0 0; color:#64748b; font-size:.9rem; }
.ci-head-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

/* Botones */
.ci-btn { display:inline-flex; align-items:center; gap:8px; border:none; border-radius:9px; padding:10px 16px; font-weight:800; font-size:.84rem; cursor:pointer; text-decoration:none; white-space:nowrap; font-family:inherit; transition:background .15s, box-shadow .15s, transform .1s; }
.ci-btn:active { transform:translateY(1px); }
.ci-btn-primary { background:#0284c7; color:#fff; box-shadow:0 4px 12px rgba(2,132,199,.25); }
.ci-btn-primary:hover { background:#0369a1; color:#fff; }
.ci-btn-success { background:#059669; color:#fff; box-shadow:0 4px 12px rgba(5,150,105,.22); }
.ci-btn-success:hover { background:#047857; color:#fff; }
.ci-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; }
.ci-btn-ghost:hover { background:#f8fafc; color:#0f172a; }
html.dark-mode .ci-btn-ghost, body.dark-mode .ci-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
html.dark-mode .ci-btn-ghost:hover, body.dark-mode .ci-btn-ghost:hover { background:#222838; color:#f1f5f9; }

/* KPIs */
.ci-kpis { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:14px; margin-bottom:18px; }
@media (max-width: 1100px) { .ci-kpis { grid-template-columns:repeat(2, minmax(0,1fr)); } }
@media (max-width: 560px) { .ci-kpis { grid-template-columns:1fr; } }
.ci-kpi { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; display:flex; align-items:center; gap:14px; box-shadow:0 1px 3px rgba(15,23,42,.04); }
html.dark-mode .ci-kpi, body.dark-mode .ci-kpi { background:#1a1e29; border-color:#2c3244; }
.ci-kpi-ico { width:46px; height:46px; border-radius:12px; display:inline-flex; align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0; }
.ci-kpi-ico.blue { background:#e0f2fe; color:#0284c7; }
.ci-kpi-ico.green { background:#d1fae5; color:#059669; }
.ci-kpi-ico.violet { background:#ede9fe; color:#7c3aed; }
.ci-kpi-ico.amber { background:#fef3c7; color:#d97706; }
html.dark-mode .ci-kpi-ico.blue, body.dark-mode .ci-kpi-ico.blue { background:#122c44; color:#38bdf8; }
html.dark-mode .ci-kpi-ico.green, body.dark-mode .ci-kpi-ico.green { background:#0f2f26; color:#34d399; }
html.dark-mode .ci-kpi-ico.violet, body.dark-mode .ci-kpi-ico.violet { background:#271f47; color:#a78bfa; }
html.dark-mode .ci-kpi-ico.amber, body.dark-mode .ci-kpi-ico.amber { background:#3a2a10; color:#fbbf24; }
.ci-kpi-lbl { font-size:.74rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.05em; }
.ci-kpi-val { font-size:1.5rem; font-weight:900; color:#0f172a; line-height:1.15; margin-top:2px; }
html.dark-mode .ci-kpi-val, body.dark-mode .ci-kpi-val { color:#f8fafc; }
.ci-kpi-sub { font-size:.74rem; color:#94a3b8; margin-top:2px; }

/* Filtros */
.ci-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 1px 3px rgba(15,23,42,.04); }
html.dark-mode .ci-card, body.dark-mode .ci-card { background:#1a1e29; border-color:#2c3244; }
.ci-filter { padding:16px 18px; margin-bottom:16px; }
.ci-filter-grid { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)) auto; gap:12px; align-items:end; }
@media (max-width: 1150px) { .ci-filter-grid { grid-template-columns:repeat(2, minmax(0,1fr)); } }
@media (max-width: 640px) { .ci-filter-grid { grid-template-columns:1fr; } }
.ci-lbl { display:block; font-size:.74rem; font-weight:800; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.04em; }
html.dark-mode .ci-lbl, body.dark-mode .ci-lbl { color:#94a3b8; }
.ci-input { width:100%; height:40px; border:1px solid #d7dde7; border-radius:9px; padding:0 12px; font-size:.86rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; }
.ci-input:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .ci-input, body.dark-mode .ci-input { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.ci-filter-btns { display:flex; gap:8px; align-items:flex-end; }

/* Tabs + búsqueda */
.ci-toolbar { padding:0 18px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; border-bottom:1px solid #eef2f7; }
html.dark-mode .ci-toolbar, body.dark-mode .ci-toolbar { border-bottom-color:#2c3244; }
.ci-tabs { display:flex; align-items:center; gap:4px; flex-wrap:wrap; }
.ci-tab { display:inline-flex; align-items:center; gap:7px; padding:14px 12px 12px; font-size:.84rem; font-weight:800; color:#64748b; text-decoration:none; border-bottom:3px solid transparent; margin-bottom:-1px; transition:color .15s, border-color .15s; }
.ci-tab:hover { color:#0284c7; }
.ci-tab .ci-tab-count { display:inline-flex; align-items:center; justify-content:center; min-width:22px; height:20px; padding:0 6px; border-radius:999px; background:#f1f5f9; color:#64748b; font-size:.7rem; font-weight:800; }
html.dark-mode .ci-tab .ci-tab-count, body.dark-mode .ci-tab .ci-tab-count { background:#252b3b; color:#94a3b8; }
.ci-tab.active { color:#0284c7; border-bottom-color:#0284c7; }
.ci-tab.active .ci-tab-count { background:#e0f2fe; color:#0284c7; }
html.dark-mode .ci-tab, body.dark-mode .ci-tab { color:#94a3b8; }
html.dark-mode .ci-tab:hover, body.dark-mode .ci-tab:hover { color:#38bdf8; }
html.dark-mode .ci-tab.active, body.dark-mode .ci-tab.active { color:#38bdf8; border-bottom-color:#38bdf8; }
html.dark-mode .ci-tab.active .ci-tab-count, body.dark-mode .ci-tab.active .ci-tab-count { background:#122c44; color:#38bdf8; }
.ci-search { display:flex; align-items:center; gap:8px; padding:10px 0; }
.ci-search-box { position:relative; }
.ci-search-box i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:.82rem; pointer-events:none; }
.ci-search-box .ci-input { width:300px; max-width:100%; padding-left:34px; height:38px; border-radius:999px; }
.ci-search-pill { position:absolute; right:12px; top:50%; transform:translateY(-50%); font-size:.68rem; font-weight:800; color:#94a3b8; border:1px solid #e2e8f0; border-radius:5px; padding:1px 5px; pointer-events:none; }
html.dark-mode .ci-search-pill, body.dark-mode .ci-search-pill { border-color:#3a4258; color:#64748b; }

/* Tabla */
.ci-table-wrap { overflow-x:auto; }
.ci-table { width:100%; border-collapse:collapse; font-size:.84rem; min-width:880px; }
.ci-table th { background:#f8fafc; color:#64748b; font-size:.68rem; font-weight:800; text-transform:uppercase; letter-spacing:.05em; padding:11px 8px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .ci-table th, body.dark-mode .ci-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.ci-table td { padding:12px 8px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
.ci-table th:first-child, .ci-table td:first-child { padding-left:14px; }
.ci-table th:last-child, .ci-table td:last-child { padding-right:14px; }
html.dark-mode .ci-table td, body.dark-mode .ci-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.ci-table tbody tr { transition:background .12s; }
.ci-table tbody tr:hover { background:#f8fafc; }
html.dark-mode .ci-table tbody tr:hover, body.dark-mode .ci-table tbody tr:hover { background:#1f2533; }
.ci-table tbody tr:last-child td { border-bottom:none; }
.ci-table .ta-r { text-align:right; }
.ci-table .ta-c { text-align:center; }
.ci-folio { color:#0284c7; font-weight:900; font-size:.9rem; text-decoration:none; background:none; border:none; padding:0; cursor:pointer; font-family:inherit; letter-spacing:.01em; }
.ci-folio:hover { text-decoration:underline; color:#0369a1; }
html.dark-mode .ci-folio, body.dark-mode .ci-folio { color:#38bdf8; }
.ci-mini-edit { display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:6px; margin-left:4px; color:#b45309; background:#fef3c7; font-size:.66rem; text-decoration:none; vertical-align:middle; }
.ci-mini-edit:hover { background:#fde68a; color:#92400e; }
html.dark-mode .ci-mini-edit, body.dark-mode .ci-mini-edit { background:#3a2a10; color:#fbbf24; }
.ci-fecha-sub { font-size:.72rem; color:#94a3b8; margin-top:2px; white-space:nowrap; }
.ci-user { display:flex; align-items:center; gap:7px; font-size:.82rem; min-width:0; }
.ci-user span:last-child { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.ci-avatar { width:26px; height:26px; border-radius:50%; background:#e0f2fe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-weight:900; font-size:.7rem; flex-shrink:0; }
html.dark-mode .ci-avatar, body.dark-mode .ci-avatar { background:#122c44; color:#38bdf8; }
.ci-tipo-chip { display:inline-flex; align-items:center; padding:3px 9px; border-radius:6px; font-size:.7rem; font-weight:800; white-space:nowrap; }
.ci-tipo-remision { background:#e0f2fe; color:#0369a1; }
.ci-tipo-traslado { background:#ede9fe; color:#6d28d9; }
.ci-tipo-inicial { background:#d1fae5; color:#047857; }
html.dark-mode .ci-tipo-remision, body.dark-mode .ci-tipo-remision { background:#122c44; color:#7dd3fc; }
html.dark-mode .ci-tipo-traslado, body.dark-mode .ci-tipo-traslado { background:#271f47; color:#c4b5fd; }
html.dark-mode .ci-tipo-inicial, body.dark-mode .ci-tipo-inicial { background:#0f2f26; color:#6ee7b7; }
.ci-doc { font-size:.74rem; color:#94a3b8; margin-top:3px; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
.ci-concepto { font-weight:800; color:#0f172a; line-height:1.3; }
html.dark-mode .ci-concepto, body.dark-mode .ci-concepto { color:#f1f5f9; }
.ci-sucursal-sub { font-size:.75rem; color:#94a3b8; margin-top:2px; }
.ci-unidades { font-weight:900; color:#0f172a; font-size:.95rem; }
html.dark-mode .ci-unidades, body.dark-mode .ci-unidades { color:#f1f5f9; }
.ci-unidades small { font-size:.7rem; font-weight:700; color:#94a3b8; margin-left:2px; }
.ci-money { font-weight:900; color:#0f172a; white-space:nowrap; font-variant-numeric:tabular-nums; }
html.dark-mode .ci-money, body.dark-mode .ci-money { color:#f8fafc; }
.ci-badge { display:inline-flex; align-items:center; gap:5px; padding:4px 8px; border-radius:999px; font-size:.68rem; font-weight:800; white-space:nowrap; }
.ci-badge::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
.ci-badge-ok { background:#d1fae5; color:#047857; }
.ci-badge-draft { background:#fef3c7; color:#b45309; }
.ci-badge-off { background:#fee2e2; color:#b91c1c; }
html.dark-mode .ci-badge-ok, body.dark-mode .ci-badge-ok { background:#0f2f26; color:#34d399; }
html.dark-mode .ci-badge-draft, body.dark-mode .ci-badge-draft { background:#3a2a10; color:#fbbf24; }
html.dark-mode .ci-badge-off, body.dark-mode .ci-badge-off { background:#3b1a1a; color:#fca5a5; }
.ci-actions { white-space:nowrap; text-align:right; }
.ci-actions-inner { display:inline-flex; align-items:center; gap:3px; justify-content:flex-end; }
.ci-action { display:inline-flex; align-items:center; justify-content:center; gap:5px; width:28px; height:28px; border:1px solid #dbe3ee; background:#fff; color:#475569; border-radius:7px; font-size:.72rem; cursor:pointer; text-decoration:none; transition:background .12s, color .12s, border-color .12s; }
.ci-action:hover { background:#f1f5f9; color:#0f172a; }
.ci-action-view:hover { background:#e0f2fe; border-color:#bae6fd; color:#0284c7; }
.ci-action-copy:hover { background:#ede9fe; border-color:#ddd6fe; color:#7c3aed; }
.ci-action-edit:hover { background:#fef3c7; border-color:#fde68a; color:#b45309; }
.ci-action-del { color:#dc2626; border-color:#fecaca; background:#fef2f2; }
.ci-action-del:hover { background:#fee2e2; color:#b91c1c; }
html.dark-mode .ci-action, body.dark-mode .ci-action { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
html.dark-mode .ci-action:hover, body.dark-mode .ci-action:hover { background:#252b3b; color:#f1f5f9; }
html.dark-mode .ci-action-del, body.dark-mode .ci-action-del { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }
.ci-apply { display:inline-flex; align-items:center; gap:3px; height:28px; padding:0 8px; border:none; border-radius:7px; background:#059669; color:#fff; font-weight:800; font-size:.7rem; cursor:pointer; font-family:inherit; transition:background .12s; }
.ci-apply:hover { background:#047857; }
.ci-empty { padding:46px 18px; text-align:center; color:#94a3b8; }
.ci-empty i { font-size:2.1rem; display:block; margin-bottom:10px; opacity:.35; }
.ci-empty strong { display:block; color:#475569; font-size:.95rem; margin-bottom:4px; }
html.dark-mode .ci-empty strong, body.dark-mode .ci-empty strong { color:#cbd5e1; }
.ci-footer { padding:14px 18px; border-top:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .ci-footer, body.dark-mode .ci-footer { border-top-color:#2c3244; }
.ci-page-info { font-size:.8rem; color:#64748b; }
.ci-perpage { display:flex; align-items:center; gap:8px; font-size:.78rem; color:#64748b; }
.ci-perpage select { height:32px; border:1px solid #d7dde7; border-radius:7px; padding:0 8px; background:#fff; color:#334155; font-size:.78rem; }
html.dark-mode .ci-perpage select, body.dark-mode .ci-perpage select { background:#111622; color:#e2e8f0; border-color:#3a4258; }

/* Selector de impresión */
#iframePrint { position:fixed; width:0; height:0; border:0; right:0; bottom:0; visibility:hidden; }

/* Modal comprobante */
.ci-modal-backdrop { position:fixed; inset:0; background:rgba(15,23,42,.58); backdrop-filter:blur(2px); z-index:9999; display:none; align-items:center; justify-content:center; padding:18px; overflow-y:auto; }
.ci-modal-backdrop.open { display:flex; animation:ciFade .18s ease-out; }
@keyframes ciFade { from { opacity:0; } to { opacity:1; } }
@keyframes ciSlide { from { opacity:0; transform:translateY(110vh); } to { opacity:1; transform:translateY(0); } }
.ci-modal-doc { background:#fff; border-radius:16px; width:100%; max-width:860px; max-height:calc(100vh - 36px); display:flex; flex-direction:column; box-shadow:0 24px 60px rgba(15,23,42,.32); overflow:hidden; animation:ciSlide .36s cubic-bezier(.22,1,.36,1); }
html.dark-mode .ci-modal-doc, body.dark-mode .ci-modal-doc { background:#141925; border:1px solid #2c3244; }
.ci-doc-toolbar { padding:14px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-shrink:0; }
html.dark-mode .ci-doc-toolbar, body.dark-mode .ci-doc-toolbar { border-bottom-color:#2c3244; }
.ci-doc-toolbar-title { font-weight:800; font-size:.95rem; color:#0f172a; display:flex; align-items:center; gap:9px; }
.ci-doc-toolbar-title i { color:#0284c7; }
html.dark-mode .ci-doc-toolbar-title, body.dark-mode .ci-doc-toolbar-title { color:#f1f5f9; }
.ci-modal-close { background:none; border:none; font-size:1.55rem; line-height:1; color:#94a3b8; cursor:pointer; padding:0 4px; }
.ci-modal-close:hover { color:#dc2626; }
.ci-doc-scroll { overflow-y:auto; padding:22px; background:#f1f5f9; flex:1; }
html.dark-mode .ci-doc-scroll, body.dark-mode .ci-doc-scroll { background:#0f131d; }
.ci-modal-foot { padding:14px 20px; border-top:1px solid #eef2f7; display:flex; justify-content:flex-end; gap:10px; background:#fafbfd; flex-shrink:0; }
html.dark-mode .ci-modal-foot, body.dark-mode .ci-modal-foot { background:#151a25; border-top-color:#2c3244; }

/* Documento imprimible (siempre claro, estilo papel) */
.ci-doc-paper { background:#fff; color:#0f172a; border:1px solid #e2e8f0; border-radius:10px; padding:30px 34px 26px; box-shadow:0 6px 20px rgba(15,23,42,.08); font-size:.82rem; line-height:1.45; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
.ci-doc-paper * { box-sizing:border-box; }
.ci-paper-top { display:flex; justify-content:space-between; align-items:flex-start; gap:20px; padding-bottom:16px; border-bottom:3px solid #0284c7; }
.ci-paper-eyebrow { font-size:.68rem; font-weight:900; letter-spacing:.14em; color:#0284c7; text-transform:uppercase; margin-bottom:6px; }
.ci-paper-empresa { font-size:1.45rem; font-weight:900; color:#0f172a; margin:0; letter-spacing:-.01em; }
.ci-paper-razon { font-size:.78rem; color:#64748b; margin-top:2px; }
.ci-paper-right { text-align:right; }
.ci-paper-brand { display:inline-flex; align-items:center; gap:9px; padding:7px 12px 7px 8px; border-radius:10px; background:#f0f9ff; border:1px solid #bae6fd; margin-bottom:9px; }
.ci-paper-logo { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#0ea5e9,#0369a1); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem; }
.ci-paper-brand strong { display:block; font-size:.76rem; font-weight:900; color:#0369a1; letter-spacing:.04em; line-height:1.1; }
.ci-paper-brand small { display:block; font-size:.62rem; color:#64748b; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
.ci-paper-docline { font-size:.78rem; color:#475569; margin-top:2px; }
.ci-paper-docline strong { color:#0f172a; font-weight:800; }
.ci-paper-info { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:0; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; margin:18px 0; background:#f8fafc; }
.ci-paper-info > div { padding:10px 14px; border-right:1px solid #e2e8f0; }
.ci-paper-info > div:last-child { border-right:none; }
.ci-paper-info span { display:block; font-size:.62rem; font-weight:900; letter-spacing:.08em; text-transform:uppercase; color:#64748b; margin-bottom:3px; }
.ci-paper-info strong { display:block; font-size:.82rem; font-weight:800; color:#0f172a; }
.ci-paper-estado { display:inline-flex; align-items:center; gap:5px; padding:2px 9px; border-radius:999px; font-size:.68rem !important; font-weight:900 !important; }
.ci-paper-estado.ok { background:#d1fae5; color:#047857 !important; }
.ci-paper-estado.draft { background:#fef3c7; color:#b45309 !important; }
.ci-paper-estado.off { background:#fee2e2; color:#b91c1c !important; }
.ci-paper-table { width:100%; border-collapse:collapse; font-size:.78rem; margin-bottom:16px; }
.ci-paper-table th { background:#f1f5f9; color:#475569; font-size:.62rem; font-weight:900; letter-spacing:.07em; text-transform:uppercase; padding:9px 10px; text-align:left; border-bottom:2px solid #e2e8f0; white-space:nowrap; }
.ci-paper-table th.r, .ci-paper-table td.r { text-align:right; }
.ci-paper-table th.c, .ci-paper-table td.c { text-align:center; }
.ci-paper-table td { padding:9px 10px; border-bottom:1px solid #eef2f7; color:#1e293b; vertical-align:top; }
.ci-paper-table .p-name { font-weight:800; color:#0f172a; }
.ci-paper-table .p-sub { font-size:.68rem; color:#94a3b8; margin-top:1px; }
.ci-paper-table .mono { font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:.74rem; }
.ci-paper-totales { display:flex; justify-content:flex-end; margin-bottom:18px; }
.ci-paper-totalbox { min-width:230px; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; }
.ci-paper-totalbox .row { display:flex; justify-content:space-between; gap:20px; padding:8px 14px; font-size:.76rem; color:#475569; border-bottom:1px solid #eef2f7; }
.ci-paper-totalbox .row.total { background:#f0f9ff; border-bottom:none; align-items:center; padding:10px 14px; }
.ci-paper-totalbox .row.total span { font-size:.7rem; font-weight:900; text-transform:uppercase; letter-spacing:.07em; color:#0369a1; }
.ci-paper-totalbox .row.total strong { font-size:1.2rem; font-weight:900; color:#0284c7; }
.ci-paper-obs { background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; padding:11px 14px; margin-bottom:24px; font-size:.78rem; color:#334155; }
.ci-paper-obs span { display:block; font-size:.62rem; font-weight:900; letter-spacing:.08em; text-transform:uppercase; color:#64748b; margin-bottom:3px; }
.ci-paper-firmas { display:grid; grid-template-columns:1fr 1fr; gap:46px; margin:40px 12px 14px; }
.ci-paper-firma { text-align:center; }
.ci-paper-firma .linea { border-top:1.5px solid #475569; padding-top:6px; font-size:.72rem; font-weight:800; color:#334155; }
.ci-paper-firma .cargo { font-size:.64rem; color:#94a3b8; margin-top:2px; }
.ci-paper-foot { text-align:center; font-size:.64rem; color:#94a3b8; margin-top:16px; border-top:1px solid #eef2f7; padding-top:9px; }
/* El documento siempre se muestra como papel claro, incluso en tema oscuro */
#ciPrintDoc .ci-paper-empresa { color:#0f172a !important; }
#ciPrintDoc .ci-paper-razon { color:#64748b !important; }
#ciPrintDoc .ci-paper-eyebrow { color:#0284c7 !important; }
#ciPrintDoc .ci-paper-info span, #ciPrintDoc .ci-paper-obs span { color:#64748b !important; }
#ciPrintDoc .ci-paper-info strong { color:#0f172a !important; }
#ciPrintDoc .ci-paper-docline { color:#475569 !important; }
#ciPrintDoc .ci-paper-docline strong { color:#0f172a !important; }
#ciPrintDoc .ci-paper-brand strong { color:#0369a1 !important; }
#ciPrintDoc .ci-paper-brand small { color:#64748b !important; }
#ciPrintDoc .ci-paper-table th { color:#475569 !important; background:#f1f5f9 !important; }
#ciPrintDoc .ci-paper-table td { color:#1e293b !important; }
#ciPrintDoc .ci-paper-table td strong, #ciPrintDoc .ci-paper-table .p-name { color:#0f172a !important; }
#ciPrintDoc .ci-paper-table .p-sub { color:#94a3b8 !important; }
#ciPrintDoc .ci-paper-totalbox .row { color:#475569 !important; }
#ciPrintDoc .ci-paper-totalbox .row span { color:#475569 !important; }
#ciPrintDoc .ci-paper-totalbox .row strong { color:#0f172a !important; }
#ciPrintDoc .ci-paper-totalbox .row.total span { color:#0369a1 !important; }
#ciPrintDoc .ci-paper-totalbox .row.total strong { color:#0284c7 !important; }
#ciPrintDoc .ci-paper-obs { color:#334155 !important; }
#ciPrintDoc .ci-paper-firma .linea { color:#334155 !important; }
#ciPrintDoc .ci-paper-firma .cargo { color:#94a3b8 !important; }
#ciPrintDoc .ci-paper-foot { color:#94a3b8 !important; }
#ciPrintDoc .ci-paper-estado.ok { color:#047857 !important; background:#d1fae5 !important; }
#ciPrintDoc .ci-paper-estado.draft { color:#b45309 !important; background:#fef3c7 !important; }
#ciPrintDoc .ci-paper-estado.off { color:#b91c1c !important; background:#fee2e2 !important; }

/* Toast */
.ci-toast { position:fixed; top:20px; right:20px; z-index:10050; display:flex; flex-direction:column; gap:8px; pointer-events:none; }
.ci-toast-item { pointer-events:auto; display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:10px; background:#0f172a; color:#fff; font-size:.84rem; font-weight:700; box-shadow:0 12px 30px rgba(15,23,42,.3); animation:ciToastIn .25s ease-out; max-width:380px; }
.ci-toast-item.ok i { color:#34d399; }
.ci-toast-item.err i { color:#f87171; }
@keyframes ciToastIn { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }

/* Impresión: solo el documento */
@media print {
  @page { size: letter portrait; margin: 11mm; }
  html, body { background:#fff !important; height:auto !important; overflow:visible !important; }
  body * { visibility:hidden !important; }
  #modalComprobante, #modalComprobante * { visibility:visible !important; }
  #modalComprobante { position:absolute !important; left:0 !important; top:0 !important; right:auto !important; bottom:auto !important; width:100% !important; height:auto !important; padding:0 !important; margin:0 !important; background:#fff !important; display:block !important; overflow:visible !important; backdrop-filter:none !important; z-index:auto !important; }
  .ci-modal-doc { max-width:100% !important; max-height:none !important; width:100% !important; border:none !important; border-radius:0 !important; box-shadow:none !important; background:#fff !important; overflow:visible !important; display:block !important; animation:none !important; }
  .ci-doc-toolbar, .ci-modal-foot { display:none !important; }
  .ci-doc-scroll { padding:0 !important; overflow:visible !important; background:#fff !important; max-height:none !important; }
  .ci-doc-paper { border:none !important; border-radius:0 !important; box-shadow:none !important; padding:0 !important; margin:0 !important; }
  .ci-paper-table tr, .ci-paper-firmas, .ci-paper-obs { page-break-inside:avoid; break-inside:avoid; }
}
</style>

<div class="ci-wrap">
  <div class="ci-head">
    <div>
      <div class="ci-breadcrumb">
        <a href="{{ route('dashboard') }}">Inicio</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Inventario</span>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="cur">Cargas de Inventario</span>
      </div>
      <h1 class="ci-title">
        <span class="ci-title-ico"><i class="fa-solid fa-boxes-packing"></i></span>
        Cargas de Inventario
      </h1>
      <p class="ci-sub">Registra y controla los ingresos de inventario por compras, remisiones, traslados o inventario inicial.</p>
    </div>
    <div class="ci-head-actions">
      <a href="{{ route('inventario.cargas.exportar', $parametrosBase + (request('estado') ? ['estado' => request('estado')] : [])) }}" class="ci-btn ci-btn-ghost">
        <i class="fa-solid fa-file-csv"></i> Exportar CSV
      </a>
      <a href="{{ route('inventario.cargas.pdf', $parametrosBase + (request('estado') ? ['estado' => request('estado')] : [])) }}" target="_blank" class="ci-btn ci-btn-ghost">
        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
      </a>
      <a href="{{ route('inventario.cargas.create') }}" class="ci-btn ci-btn-primary">
        <i class="fa-solid fa-plus"></i> Carga de Inventario
      </a>
    </div>
  </div>

  {{-- KPIs --}}
  <div class="ci-kpis">
    <div class="ci-kpi">
      <span class="ci-kpi-ico green"><i class="fa-solid fa-circle-check"></i></span>
      <div>
        <div class="ci-kpi-lbl">Cargas Aplicadas</div>
        <div class="ci-kpi-val">{{ number_format($kpis['aplicadas']) }}</div>
        <div class="ci-kpi-sub">{{ $kpis['total'] }} {{ $kpis['total'] === 1 ? 'carga registrada' : 'cargas registradas' }}</div>
      </div>
    </div>
    <div class="ci-kpi">
      <span class="ci-kpi-ico blue"><i class="fa-solid fa-sack-dollar"></i></span>
      <div>
        <div class="ci-kpi-lbl">Costo Total Ingresado</div>
        <div class="ci-kpi-val">{{ $simbolo }}{{ number_format($kpis['costo'], 2) }}</div>
        <div class="ci-kpi-sub">Solo cargas aplicadas al stock</div>
      </div>
    </div>
    <div class="ci-kpi">
      <span class="ci-kpi-ico violet"><i class="fa-solid fa-cubes"></i></span>
      <div>
        <div class="ci-kpi-lbl">Unidades Cargadas</div>
        <div class="ci-kpi-val">{{ number_format($kpis['unidades']) }}</div>
        <div class="ci-kpi-sub">Unidades reales ingresadas</div>
      </div>
    </div>
    <div class="ci-kpi">
      <span class="ci-kpi-ico amber"><i class="fa-solid fa-file-pen"></i></span>
      <div>
        <div class="ci-kpi-lbl">Borradores Pendientes</div>
        <div class="ci-kpi-val">{{ number_format($kpis['borradores']) }}</div>
        <div class="ci-kpi-sub">Sin afectar el stock todavía</div>
      </div>
    </div>
  </div>

  {{-- Filtros --}}
  <div class="ci-card ci-filter">
    <form method="GET" action="{{ route('inventario.cargas.index') }}" id="filtrosForm">
      <input type="hidden" name="estado" value="{{ $estadoActual !== 'todas' ? $estadoActual : '' }}">
      <input type="hidden" name="q" value="{{ request('q') }}">
      <input type="hidden" name="per_page" value="{{ $perPage }}">
      <div class="ci-filter-grid">
        <div>
          <label class="ci-lbl" for="fDesde">Desde</label>
          <input type="date" id="fDesde" name="desde" class="ci-input" value="{{ request('desde') }}">
        </div>
        <div>
          <label class="ci-lbl" for="fHasta">Hasta</label>
          <input type="date" id="fHasta" name="hasta" class="ci-input" value="{{ request('hasta') }}">
        </div>
        <div>
          <label class="ci-lbl" for="fSucursal">Sucursal / Bodega</label>
          <select id="fSucursal" name="sucursal" class="ci-input">
            <option value="">Todas las sucursales</option>
            @foreach($sucursales as $suc)
              <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="ci-lbl" for="fTipo">Tipo de Carga</label>
          <select id="fTipo" name="tipo" class="ci-input">
            <option value="">Todos los tipos</option>
            @foreach($tipos as $valor => $label)
              <option value="{{ $valor }}" {{ request('tipo') === $valor ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="ci-filter-btns">
          <button type="submit" class="ci-btn ci-btn-primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
          @if($hayFiltros || $estadoActual !== 'todas')
            <a href="{{ route('inventario.cargas.index') }}" class="ci-btn ci-btn-ghost"><i class="fa-solid fa-rotate-left"></i> Limpiar</a>
          @endif
        </div>
      </div>
    </form>
  </div>

  {{-- Listado --}}
  <div class="ci-card">
    <div class="ci-toolbar">
      <div class="ci-tabs">
        @foreach($estados as $k => $label)
          <a href="{{ $tabUrl($k) }}" class="ci-tab {{ $estadoActual === $k ? 'active' : '' }}">
            {{ $label }}
            <span class="ci-tab-count">{{ $tabCounts[$k] ?? 0 }}</span>
          </a>
        @endforeach
      </div>
      <form method="GET" action="{{ route('inventario.cargas.index') }}" class="ci-search" id="buscarForm">
        <input type="hidden" name="desde" value="{{ request('desde') }}">
        <input type="hidden" name="hasta" value="{{ request('hasta') }}">
        <input type="hidden" name="sucursal" value="{{ request('sucursal') }}">
        <input type="hidden" name="tipo" value="{{ request('tipo') }}">
        <input type="hidden" name="estado" value="{{ $estadoActual !== 'todas' ? $estadoActual : '' }}">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="ci-search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" name="q" id="buscarInput" value="{{ request('q') }}" class="ci-input" placeholder="Buscar folio, concepto, doc..." autocomplete="off" style="padding-right:40px;">
          <span class="ci-search-pill">Enter</span>
        </div>
      </form>
    </div>

    <div class="ci-table-wrap">
      <table class="ci-table">
        <thead>
          <tr>
            <th style="width:128px">Folio / Fecha</th>
            <th style="width:134px">Registrado por</th>
            <th style="width:120px">Tipo / Doc.</th>
            <th>Concepto y Sucursal</th>
            <th class="ta-r" style="width:70px">Unidades</th>
            <th class="ta-r" style="width:96px">Total Costo</th>
            <th style="width:150px">Estado</th>
            <th class="ta-r" style="width:126px">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cargas as $c)
            @php
              $estado = $c->estado;
              $esAnulada = $estado === 'anulada';
              $esBorrador = $estado === 'borrador';
              $esAplicada = $estado === 'completada';
              $badgeClass = $esAplicada ? 'ci-badge-ok' : ($esBorrador ? 'ci-badge-draft' : 'ci-badge-off');
              $tipoClass = $tipoClases[$c->tipo] ?? 'ci-tipo-remision';
              $inicial = mb_strtoupper(mb_substr($c->usuario->nombre ?? 'S', 0, 1));
              $unidades = $c->unidades_totales;
              $fechaTxt = $c->fecha ? $c->fecha->format('Y-m-d') : ($c->created_at ? $c->created_at->format('Y-m-d') : '—');
              $horaTxt = $c->created_at ? $c->created_at->format('H:i') : '';
            @endphp
            <tr data-id="{{ $c->id }}">
              <td>
                @if($esBorrador)
                  <a href="{{ route('inventario.cargas.editar', $c->id) }}" class="ci-folio" title="Editar borrador">{{ $c->codigo }}</a>
                  <a href="{{ route('inventario.cargas.editar', $c->id) }}" class="ci-mini-edit" title="Editar borrador"><i class="fa-solid fa-pen"></i></a>
                @else
                  <button type="button" class="ci-folio" onclick="verComprobante({{ $c->id }})" title="Ver comprobante">{{ $c->codigo }}</button>
                @endif
                <div class="ci-fecha-sub">{{ $fechaTxt }}{{ $horaTxt ? ' · ' . $horaTxt : '' }}</div>
              </td>
              <td>
                <div class="ci-user">
                  <span class="ci-avatar">{{ $inicial }}</span>
                  <span>{{ $c->usuario->nombre ?? 'Sistema' }}</span>
                </div>
              </td>
              <td>
                <span class="ci-tipo-chip {{ $tipoClass }}">{{ $c->tipo_corto }}</span>
                <div class="ci-doc">{{ $c->doc_respaldo ?: 'Sin documento' }}</div>
              </td>
              <td>
                <div class="ci-concepto">{{ $c->concepto }}</div>
                <div class="ci-sucursal-sub"><i class="fa-solid fa-location-dot" style="margin-right:4px; opacity:.7;"></i>{{ $c->sucursal ?: 'Sin sucursal' }}</div>
              </td>
              <td class="ta-r"><span class="ci-unidades">{{ number_format($unidades) }}<small>uds</small></span></td>
              <td class="ta-r"><span class="ci-money">{{ $simbolo }}{{ number_format((float) $c->total, 2) }}</span></td>
              <td><span class="ci-badge {{ $badgeClass }}">{{ $c->estado_label }}</span></td>
              <td class="ci-actions">
                <div class="ci-actions-inner">
                  @if($esBorrador)
                    <button type="button" class="ci-apply" onclick="aplicarCarga({{ $c->id }}, '{{ $c->codigo }}')" title="Aplicar carga al stock">
                      <i class="fa-solid fa-check"></i> Aplicar
                    </button>
                  @endif
                  <button type="button" class="ci-action ci-action-view" onclick="verComprobante({{ $c->id }})" title="Comprobante">
                    <i class="fa-solid fa-file-invoice"></i>
                  </button>
                  <a href="{{ route('inventario.cargas.comprobante_pdf', $c->id) }}" target="_blank" class="ci-action ci-action-view" title="Exportar PDF">
                    <i class="fa-solid fa-file-pdf"></i>
                  </a>
                  @if(!$esAnulada)
                    <a href="{{ route('inventario.cargas.create', ['duplicar' => $c->id]) }}" class="ci-action ci-action-copy" title="Duplicar carga" onclick="return confirm('¿Duplicar la carga {{ $c->codigo }}? Se abrirá una nueva carga con los mismos productos.')">
                      <i class="fa-solid fa-copy"></i>
                    </a>
                    <button type="button" class="ci-action ci-action-del" onclick="anularCarga({{ $c->id }}, '{{ $c->codigo }}', '{{ $esAplicada ? 'aplicada' : 'borrador' }}')" title="Anular carga">
                      <i class="fa-solid fa-ban"></i>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8">
                <div class="ci-empty">
                  <i class="fa-solid fa-boxes-packing"></i>
                  <strong>No hay cargas de inventario</strong>
                  No se encontraron cargas con los filtros seleccionados.
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="ci-footer">
      <div class="ci-page-info">
        @if($cargas->total() > 0)
          Mostrando {{ $cargas->firstItem() }} a {{ $cargas->lastItem() }} de {{ $cargas->total() }} registros
        @else
          Mostrando 0 registros
        @endif
      </div>
      <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
        <form method="GET" action="{{ route('inventario.cargas.index') }}" class="ci-perpage">
          @foreach(['desde','hasta','sucursal','tipo','estado','q'] as $campo)
            @if(request()->filled($campo))
              <input type="hidden" name="{{ $campo }}" value="{{ request($campo) }}">
            @endif
          @endforeach
          <label for="perPageSel">Mostrar</label>
          <select id="perPageSel" name="per_page" onchange="this.form.submit()">
            @foreach([10,25,50,100] as $n)
              <option value="{{ $n }}" {{ (int)$perPage === $n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
          </select>
        </form>
        <div>{{ $cargas->links() }}</div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL COMPROBANTE --}}
<div id="modalComprobante" class="ci-modal-backdrop" onclick="if(event.target===this)cerrarComprobante()">
  <div class="ci-modal-doc" role="dialog" aria-modal="true" aria-label="Comprobante de Carga de Inventario">
    <div class="ci-doc-toolbar">
      <span class="ci-doc-toolbar-title"><i class="fa-solid fa-file-invoice"></i> Comprobante de Carga de Inventario</span>
      <button type="button" class="ci-modal-close" onclick="cerrarComprobante()" aria-label="Cerrar">&times;</button>
    </div>
    <div class="ci-doc-scroll">
      <div id="ciPrintDoc" class="ci-doc-paper">
        <div style="text-align:center; color:#94a3b8; padding:40px 10px;">
          <i class="fa-solid fa-spinner fa-spin" style="font-size:1.6rem;"></i>
          <div style="margin-top:10px; font-weight:700;">Cargando comprobante...</div>
        </div>
      </div>
    </div>
    <div class="ci-modal-foot">
      <button type="button" class="ci-btn ci-btn-ghost" onclick="cerrarComprobante()">Cerrar</button>
      <a id="ciPdfComprobanteBtn" href="#" target="_blank" class="ci-btn ci-btn-ghost" style="display:none; text-decoration:none;">
        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
      </a>
      <button type="button" class="ci-btn ci-btn-primary" onclick="imprimirComprobante()">
        <i class="fa-solid fa-print"></i> Imprimir / Guardar PDF
      </button>
    </div>
  </div>
</div>

{{-- Toast --}}
<div id="ciToast" class="ci-toast"></div>

<script>
(function () {
  const EMPRESA = @json($empresa);
  const RAZON = @json($razonSocial);
  const SIMBOLO = @json($simbolo);
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const BASE_URL = @json(url('/inventario/cargas'));

  window.escapeHtml = function (str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
  };
  const esc = window.escapeHtml;
  function money(n) { return SIMBOLO + Number(n || 0).toFixed(2); }
  function num(n, d) { return Number(n || 0).toLocaleString('es-SV', { minimumFractionDigits: d ?? 0, maximumFractionDigits: d ?? 0 }); }

  function toast(msg, tipo) {
    const cont = document.getElementById('ciToast');
    const el = document.createElement('div');
    el.className = 'ci-toast-item ' + (tipo === 'err' ? 'err' : 'ok');
    el.innerHTML = '<i class="fa-solid ' + (tipo === 'err' ? 'fa-circle-exclamation' : 'fa-circle-check') + '"></i><span>' + esc(msg) + '</span>';
    cont.appendChild(el);
    setTimeout(() => { el.style.transition = 'opacity .3s, transform .3s'; el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; setTimeout(() => el.remove(), 320); }, 3200);
  }

  // ── Filtros y búsqueda en tiempo real ────────────────────────────
  const buscarInput = document.getElementById('buscarInput');
  const buscarForm = document.getElementById('buscarForm');
  let buscarTimer = null;
  if (buscarInput && buscarForm) {
    buscarInput.addEventListener('input', function () {
      clearTimeout(buscarTimer);
      buscarTimer = setTimeout(() => buscarForm.submit(), 450);
    });
    buscarInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') { e.preventDefault(); clearTimeout(buscarTimer); buscarForm.submit(); }
      if (e.key === 'Escape' && this.value !== '') { this.value = ''; clearTimeout(buscarTimer); buscarForm.submit(); }
    });
  }
  document.querySelectorAll('#filtrosForm select, #filtrosForm input[type="date"]').forEach(el => {
    el.addEventListener('change', () => document.getElementById('filtrosForm').submit());
  });

  // ── Acciones sobre cargas ────────────────────────────────────────
  async function patchCarga(url) {
    const res = await fetch(url, {
      method: 'PATCH',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF }
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.ok === false) throw new Error(data.error || data.message || 'No se pudo completar la acción.');
    return data;
  }

  window.aplicarCarga = async function (id, codigo) {
    if (!confirm('¿Aplicar la carga ' + codigo + ' al stock?\n\nLas unidades se sumarán al inventario y se crearán los lotes indicados.')) return;
    try {
      const data = await patchCarga(BASE_URL + '/' + id + '/aplicar');
      toast(data.message || 'Carga aplicada correctamente.');
      setTimeout(() => window.location.reload(), 650);
    } catch (err) {
      toast(err.message || 'No se pudo aplicar la carga.', 'err');
    }
  };

  window.anularCarga = async function (id, codigo, tipo) {
    const msg = tipo === 'aplicada'
      ? '¿Anular la carga ' + codigo + '?\n\nSe descontarán del stock las unidades cargadas y se revertirán sus lotes.'
      : '¿Anular el borrador ' + codigo + '?\n\nEl borrador quedará anulado y ya no podrá aplicarse.';
    if (!confirm(msg)) return;
    try {
      const data = await patchCarga(BASE_URL + '/' + id + '/anular');
      toast(data.message || 'Carga anulada correctamente.');
      setTimeout(() => window.location.reload(), 650);
    } catch (err) {
      toast(err.message || 'No se pudo anular la carga.', 'err');
    }
  };

  // ── Comprobante ──────────────────────────────────────────────────
  const modal = document.getElementById('modalComprobante');
  const doc = document.getElementById('ciPrintDoc');
  const pdfBtn = document.getElementById('ciPdfComprobanteBtn');
  let cargandoId = null;

  window.cerrarComprobante = function () {
    modal.classList.remove('open');
    document.body.style.overflow = '';
    if (pdfBtn) {
      pdfBtn.style.display = 'none';
      pdfBtn.href = '#';
    }
  };

  window.verComprobante = async function (id) {
    if (cargandoId === id && modal.classList.contains('open')) return;
    cargandoId = id;
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    if (pdfBtn) {
      pdfBtn.href = BASE_URL + '/' + id + '/pdf';
      pdfBtn.style.display = 'inline-flex';
    }
    doc.innerHTML = '<div style="text-align:center; color:#94a3b8; padding:40px 10px;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.6rem;"></i><div style="margin-top:10px; font-weight:700;">Cargando comprobante...</div></div>';
    try {
      const res = await fetch(BASE_URL + '/' + id, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      if (!res.ok || !data.ok) throw new Error(data.error || 'No se pudo cargar el comprobante.');
      doc.innerHTML = renderComprobante(data.carga);
    } catch (err) {
      doc.innerHTML = '<div style="text-align:center; color:#dc2626; padding:40px 10px; font-weight:700;">' + esc(err.message || 'Error al cargar el comprobante.') + '</div>';
      if (pdfBtn) pdfBtn.style.display = 'none';
    } finally {
      if (cargandoId === id) cargandoId = null;
    }
  };

  function renderComprobante(c) {
    const estadoCls = c.estado === 'completada' ? 'ok' : (c.estado === 'borrador' ? 'draft' : 'off');
    const items = Array.isArray(c.items) ? c.items : [];
    const filas = items.length ? items.map(it => {
      const cant = Number(it.cantidad || 0);
      const factor = Number(it.factor || 1);
      const uds = Number(it.unidades || Math.round(cant * factor));
      const venc = it.vencimiento ? '<div class="p-sub">Vence: ' + esc(String(it.vencimiento).slice(0, 10)) + '</div>' : '';
      return '<tr>'
        + '<td class="mono">' + esc(it.sku || '—') + '</td>'
        + '<td><div class="p-name">' + esc(it.nombre_producto || '') + '</div></td>'
        + '<td>' + esc(it.presentacion || 'Unidad') + '</td>'
        + '<td class="c"><strong>' + cant + '</strong><div class="p-sub">' + uds + ' uds</div></td>'
        + '<td><span class="mono">' + esc(it.lote || '—') + '</span>' + venc + '</td>'
        + '<td class="r">' + money(it.costo_iva) + '</td>'
        + '<td class="r"><strong>' + money(it.subtotal) + '</strong></td>'
        + '</tr>';
    }).join('') : '<tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:18px;">Esta carga no tiene productos registrados.</td></tr>';

    const unidadTxt = num(c.unidades || 0) + (Number(c.unidades || 0) === 1 ? ' unidad' : ' unidades');
    const concepto = c.concepto || '—';
    const sucursal = c.sucursal || '—';
    const docResp = c.doc_respaldo || '—';
    const obs = c.observaciones ? esc(c.observaciones).replace(/\n/g, '<br>') : 'Sin observaciones.';
    const inicial = esc(String(EMPRESA || 'A').trim().charAt(0).toUpperCase() || 'A');

    return ''
      + '<div class="ci-paper-top">'
      +   '<div>'
      +     '<div class="ci-paper-eyebrow">Carga de Inventario · ' + esc(c.codigo || '') + '</div>'
      +     '<h2 class="ci-paper-empresa">' + esc(EMPRESA || '') + '</h2>'
      +     '<div class="ci-paper-razon">' + esc(RAZON || '') + '</div>'
      +   '</div>'
      +   '<div class="ci-paper-right">'
      +     '<div class="ci-paper-brand"><span class="ci-paper-logo"><i class="fa-solid fa-bolt"></i></span><span><strong>' + esc(EMPRESA || '') + '</strong><small>Inventario</small></span></div>'
      +     '<div class="ci-paper-docline">Doc: <strong>' + esc(docResp) + '</strong></div>'
      +     '<div class="ci-paper-docline">Fecha: <strong>' + esc(c.fecha_hora || c.fecha || '—') + '</strong></div>'
      +   '</div>'
      + '</div>'
      + '<div class="ci-paper-info">'
      +   '<div><span>Tipo de Carga</span><strong>' + esc(c.tipo_label || '—') + '</strong></div>'
      +   '<div><span>Bodega / Sucursal</span><strong>' + esc(sucursal) + '</strong></div>'
      +   '<div><span>Registrado por</span><strong>' + esc(c.usuario || 'Sistema') + '</strong></div>'
      +   '<div><span>Estado</span><strong class="ci-paper-estado ' + estadoCls + '">' + esc(c.estado_label || '—') + '</strong></div>'
      + '</div>'
      + '<div style="font-size:.72rem; color:#475569; margin:-8px 0 12px;"><strong style="color:#0f172a;">Concepto:</strong> ' + esc(concepto) + '</div>'
      + '<table class="ci-paper-table">'
      +   '<thead><tr>'
      +     '<th style="width:86px">SKU</th>'
      +     '<th>Producto</th>'
      +     '<th style="width:110px">Presentación</th>'
      +     '<th class="c" style="width:70px">Cant.</th>'
      +     '<th style="width:120px">Lote</th>'
      +     '<th class="r" style="width:92px">Costo c/IVA</th>'
      +     '<th class="r" style="width:92px">Subtotal</th>'
      +   '</tr></thead>'
      +   '<tbody>' + filas + '</tbody>'
      + '</table>'
      + '<div class="ci-paper-totales">'
      +   '<div class="ci-paper-totalbox">'
      +     '<div class="row"><span>Productos</span><strong>' + items.length + '</strong></div>'
      +     '<div class="row"><span>Unidades</span><strong>' + unidadTxt + '</strong></div>'
      +     '<div class="row total"><span>Total General</span><strong>' + money(c.total) + '</strong></div>'
      +   '</div>'
      + '</div>'
      + '<div class="ci-paper-obs"><span>Observaciones</span>' + obs + '</div>'
      + '<div class="ci-paper-firmas">'
      +   '<div class="ci-paper-firma"><div class="linea">Entregado / Despachado por</div><div class="cargo">Nombre y firma</div></div>'
      +   '<div class="ci-paper-firma"><div class="linea">Recibido conforme en Bodega</div><div class="cargo">Nombre y firma</div></div>'
      + '</div>'
      + '<div class="ci-paper-foot">Comprobante generado por ' + esc(EMPRESA || 'el sistema') + ' · ' + esc(c.codigo || '') + '</div>';
  }

  window.imprimirComprobante = function () {
    if (!doc || !doc.querySelector('.ci-paper-top')) { toast('Primero carga un comprobante.', 'err'); return; }
    window.print();
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('open')) cerrarComprobante();
  });
})();
</script>
@endsection
