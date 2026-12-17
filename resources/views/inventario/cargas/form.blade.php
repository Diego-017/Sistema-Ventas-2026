@extends('layouts.main')
@section('title', ($modoFormulario ?? 'nueva') === 'editar' ? 'Editar Carga de Inventario' : 'Agregar Carga de Inventario')

@section('content')
@php
  $esEdicion = ($modoFormulario ?? 'nueva') === 'editar' && !empty($cargaId);
  $tituloPagina = $esEdicion ? 'Editar Carga de Inventario' : 'Agregar Carga de Inventario';
  $codigoVisible = $cargaInicial['codigo'] ?? \App\Models\CargaInventario::siguienteCodigo();
  $sucursalDefault = old('sucursal', $cargaInicial['sucursal'] ?? ($sucursales[0] ?? ''));
@endphp
<style>
.main-content, .content-area { min-width: 0 !important; }
.cf-wrap { max-width: 1640px; margin: 0 auto; }
.cf-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
.cf-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.82rem; color:#64748b; margin-bottom:8px; flex-wrap:wrap; }
.cf-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.cf-breadcrumb a:hover { text-decoration:underline; }
.cf-breadcrumb i { font-size:.6rem; opacity:.7; }
.cf-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .cf-breadcrumb .cur, body.dark-mode .cf-breadcrumb .cur { color:#f1f5f9; }
.cf-title { margin:0; font-size:1.75rem; font-weight:900; color:#0f172a; letter-spacing:-.02em; display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
.cf-title .cf-title-ico { width:40px; height:40px; border-radius:11px; background:linear-gradient(135deg,#0ea5e9,#0284c7); color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:1.05rem; box-shadow:0 6px 14px rgba(2,132,199,.28); }
.cf-title .cf-code-pill { font-size:.7rem; font-weight:800; letter-spacing:.04em; padding:4px 10px; border-radius:999px; background:#e0f2fe; color:#0369a1; }
html.dark-mode .cf-title, body.dark-mode .cf-title { color:#f8fafc; }
html.dark-mode .cf-title .cf-code-pill, body.dark-mode .cf-title .cf-code-pill { background:#122c44; color:#7dd3fc; }
.cf-sub { margin:6px 0 0; color:#64748b; font-size:.9rem; }
.cf-head-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

.cf-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 1px 3px rgba(15,23,42,.05); }
html.dark-mode .cf-card, body.dark-mode .cf-card { background:#1a1e29; border-color:#2c3244; }
.cf-card-head { padding:16px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; }
html.dark-mode .cf-card-head, body.dark-mode .cf-card-head { border-bottom-color:#2c3244; }
.cf-card-head h2 { margin:0; font-size:1.05rem; font-weight:900; color:#0f172a; display:flex; align-items:center; gap:9px; }
.cf-card-head h2 i { color:#0284c7; }
.cf-card-head p { margin:3px 0 0; font-size:.78rem; color:#94a3b8; }
html.dark-mode .cf-card-head h2, body.dark-mode .cf-card-head h2 { color:#f1f5f9; }
.cf-card-body { padding:18px 20px 20px; }

/* Conmutador de modo de costos */
.cf-mode-switch { display:inline-flex; align-items:center; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:10px; padding:3px; gap:2px; }
html.dark-mode .cf-mode-switch, body.dark-mode .cf-mode-switch { background:#111622; border-color:#2c3244; }
.cf-mode-btn { border:none; background:transparent; color:#64748b; font-weight:800; font-size:.78rem; padding:8px 13px; border-radius:8px; cursor:pointer; font-family:inherit; display:inline-flex; align-items:center; gap:7px; transition:background .15s, color .15s, box-shadow .15s; white-space:nowrap; }
.cf-mode-btn:hover { color:#0f172a; }
.cf-mode-btn.active { background:#fff; color:#0284c7; box-shadow:0 1px 4px rgba(15,23,42,.12); }
html.dark-mode .cf-mode-btn, body.dark-mode .cf-mode-btn { color:#94a3b8; }
html.dark-mode .cf-mode-btn:hover, body.dark-mode .cf-mode-btn:hover { color:#f1f5f9; }
html.dark-mode .cf-mode-btn.active, body.dark-mode .cf-mode-btn.active { background:#1f2637; color:#38bdf8; box-shadow:0 1px 4px rgba(0,0,0,.35); }
.cf-mode-btn .cf-mode-dot { width:7px; height:7px; border-radius:50%; background:currentColor; opacity:.35; }
.cf-mode-btn.active .cf-mode-dot { opacity:1; }

/* Campos */
.cf-form-grid { display:grid; grid-template-columns: 1.35fr 1.15fr .95fr .85fr 1.35fr; gap:14px; align-items:end; }
@media (max-width: 1000px) { .cf-form-grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
@media (max-width: 760px) { .cf-form-grid { grid-template-columns: 1fr; } }
.cf-field label { display:block; font-size:.74rem; font-weight:800; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.04em; }
html.dark-mode .cf-field label, body.dark-mode .cf-field label { color:#94a3b8; }
.cf-req { color:#ef4444; }
.cf-input, .cf-select { width:100%; height:42px; border:1px solid #d7dde7; border-radius:9px; padding:0 12px; font-size:.87rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; transition:border-color .15s, box-shadow .15s; }
.cf-input:focus, .cf-select:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .cf-input, html.dark-mode .cf-select, body.dark-mode .cf-input, body.dark-mode .cf-select { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.cf-input::placeholder { color:#94a3b8; }

/* Buscador */
.cf-find { margin-top:18px; }
.cf-find-row { display:flex; gap:10px; align-items:stretch; }
@media (max-width: 760px) { .cf-find-row { flex-direction:column; } }
.cf-results { position:relative; flex:1; min-width:0; }
.cf-search-box { position:relative; }
.cf-search-box > i { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:.86rem; pointer-events:none; }
.cf-search-box .cf-input { padding-left:37px; padding-right:88px; }
.cf-enter-hint { position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:.68rem; font-weight:800; color:#94a3b8; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:6px; padding:3px 7px; pointer-events:none; }
html.dark-mode .cf-enter-hint, body.dark-mode .cf-enter-hint { background:#1a2130; border-color:#3a4258; color:#94a3b8; }
.cf-results-list { position:absolute; top:calc(100% + 5px); left:0; right:0; z-index:80; background:#fff; border:1px solid #dbe3ee; border-radius:11px; box-shadow:0 16px 36px rgba(15,23,42,.18); max-height:340px; overflow-y:auto; display:none; }
html.dark-mode .cf-results-list, body.dark-mode .cf-results-list { background:#1a1e29; border-color:#3a4258; box-shadow:0 16px 36px rgba(0,0,0,.45); }
.cf-result-item { padding:10px 14px; cursor:pointer; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; gap:12px; transition:background .1s; }
.cf-result-item:last-child { border-bottom:none; }
.cf-result-item:hover, .cf-result-item.active { background:#f0f9ff; }
html.dark-mode .cf-result-item, body.dark-mode .cf-result-item { border-bottom-color:#2c3244; }
html.dark-mode .cf-result-item:hover, html.dark-mode .cf-result-item.active, body.dark-mode .cf-result-item:hover, body.dark-mode .cf-result-item.active { background:#172b47; }
.cf-result-name { font-weight:800; color:#0f172a; font-size:.85rem; }
.cf-result-meta { font-size:.74rem; color:#64748b; margin-top:2px; }
html.dark-mode .cf-result-name, body.dark-mode .cf-result-name { color:#f1f5f9; }
.cf-result-right { text-align:right; white-space:nowrap; }
.cf-result-stock { font-size:.76rem; font-weight:800; color:#059669; }
.cf-result-stock.low { color:#dc2626; }
.cf-result-add { font-size:.68rem; font-weight:800; color:#0284c7; margin-top:2px; }
.cf-result-empty { padding:13px 14px; color:#64748b; font-size:.83rem; }

.cf-freq { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-top:12px; }
.cf-freq-lbl { font-size:.76rem; font-weight:800; color:#64748b; display:inline-flex; align-items:center; gap:6px; }
.cf-freq-lbl i { color:#f59e0b; }
.cf-chip { display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border-radius:999px; border:1px dashed #93c5fd; background:#f0f9ff; color:#0369a1; font-size:.75rem; font-weight:800; cursor:pointer; font-family:inherit; transition:background .12s, border-color .12s, transform .1s; }
.cf-chip:hover { background:#e0f2fe; border-style:solid; }
.cf-chip:active { transform:scale(.97); }
html.dark-mode .cf-chip, body.dark-mode .cf-chip { background:#122c44; border-color:#1e4d78; color:#7dd3fc; }
html.dark-mode .cf-chip:hover, body.dark-mode .cf-chip:hover { background:#173a5c; }

/* Botones */
.cf-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; border:none; border-radius:9px; padding:11px 17px; font-weight:800; font-size:.84rem; cursor:pointer; text-decoration:none; white-space:nowrap; font-family:inherit; transition:background .15s, box-shadow .15s, transform .1s, opacity .15s; }
.cf-btn:active { transform:translateY(1px); }
.cf-btn:disabled { opacity:.65; cursor:not-allowed; transform:none; }
.cf-btn-primary { background:#0284c7; color:#fff; box-shadow:0 4px 12px rgba(2,132,199,.25); }
.cf-btn-primary:hover { background:#0369a1; }
.cf-btn-success { background:#059669; color:#fff; box-shadow:0 4px 12px rgba(5,150,105,.24); }
.cf-btn-success:hover { background:#047857; }
.cf-btn-outline { background:#fff; color:#0369a1; border:1.5px solid #7dd3fc; }
.cf-btn-outline:hover { background:#f0f9ff; border-color:#38bdf8; }
html.dark-mode .cf-btn-outline, body.dark-mode .cf-btn-outline { background:#122c44; color:#7dd3fc; border-color:#1e4d78; }
html.dark-mode .cf-btn-outline:hover, body.dark-mode .cf-btn-outline:hover { background:#173a5c; }
.cf-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; }
.cf-btn-ghost:hover { background:#f8fafc; color:#0f172a; }
html.dark-mode .cf-btn-ghost, body.dark-mode .cf-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
html.dark-mode .cf-btn-ghost:hover, body.dark-mode .cf-btn-ghost:hover { background:#222838; color:#f1f5f9; }
.cf-btn-warn { background:#fff7ed; color:#c2410c; border:1px solid #fed7aa; }
.cf-btn-warn:hover { background:#ffedd5; border-color:#fdba74; }
html.dark-mode .cf-btn-warn, body.dark-mode .cf-btn-warn { background:#3a2410; color:#fdba74; border-color:#7c3f12; }
html.dark-mode .cf-btn-warn:hover, body.dark-mode .cf-btn-warn:hover { background:#4a2d14; }

/* Tabla editable */
.cf-table-wrap { overflow-x:auto; margin-top:16px; border:1px solid #e5e9f2; border-radius:12px; }
html.dark-mode .cf-table-wrap, body.dark-mode .cf-table-wrap { border-color:#2c3244; }
.cf-table { width:100%; border-collapse:collapse; font-size:.82rem; min-width:1180px; }
.cf-table th { background:#f8fafc; color:#64748b; font-size:.67rem; font-weight:900; text-transform:uppercase; letter-spacing:.05em; padding:11px 10px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .cf-table th, body.dark-mode .cf-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.cf-table td { padding:11px 10px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
html.dark-mode .cf-table td, body.dark-mode .cf-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.cf-table tbody tr { transition:background .15s; }
.cf-table tbody tr:hover { background:#fafcff; }
html.dark-mode .cf-table tbody tr:hover, body.dark-mode .cf-table tbody tr:hover { background:#1d2331; }
.cf-table tbody tr:last-child td { border-bottom:none; }
.cf-table tr.flash { animation:cfFlash 1s ease-out; }
@keyframes cfFlash { from { background:#dcfce7; } to { background:transparent; } }
html.dark-mode .cf-table tr.flash, body.dark-mode .cf-table tr.flash { animation:cfFlashDark 1s ease-out; }
@keyframes cfFlashDark { from { background:#123a2b; } to { background:transparent; } }
.cf-table .ta-r { text-align:right; }
.cf-table .ta-c { text-align:center; }
.cf-prod-name { font-weight:800; color:#0f172a; line-height:1.25; font-size:.85rem; }
html.dark-mode .cf-prod-name, body.dark-mode .cf-prod-name { color:#f1f5f9; }
.cf-prod-sku { font-size:.7rem; color:#94a3b8; margin-top:2px; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
.cf-stock-line { display:flex; align-items:center; gap:6px; margin-top:5px; font-size:.73rem; color:#64748b; }
.cf-stock-line .old { font-weight:700; color:#64748b; }
.cf-stock-line .arrow { color:#94a3b8; font-size:.62rem; }
.cf-stock-line .new { font-weight:900; color:#059669; background:#d1fae5; border-radius:5px; padding:1px 6px; }
html.dark-mode .cf-stock-line .new, body.dark-mode .cf-stock-line .new { background:#0f2f26; color:#34d399; }
.cf-table .inp { width:100%; height:36px; border:1px solid #d7dde7; border-radius:8px; padding:0 8px; font-size:.82rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; transition:border-color .15s, box-shadow .15s; }
.cf-table .inp:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.08); }
html.dark-mode .cf-table .inp, body.dark-mode .cf-table .inp { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.cf-table .inp-num { text-align:right; font-variant-numeric:tabular-nums; }
.cf-table .inp-center { text-align:center; font-weight:800; }
.cf-money-input { position:relative; }
.cf-money-input span { position:absolute; left:8px; top:50%; transform:translateY(-50%); font-size:.74rem; font-weight:800; color:#94a3b8; pointer-events:none; }
.cf-money-input .inp { padding-left:20px; }
.cf-pres-wrap { min-width:140px; }
.cf-pres-units { font-size:.68rem; color:#94a3b8; margin-top:3px; text-align:center; font-weight:700; }
.cf-calc { font-weight:800; color:#0f172a; white-space:nowrap; text-align:right; font-variant-numeric:tabular-nums; }
html.dark-mode .cf-calc, body.dark-mode .cf-calc { color:#f1f5f9; }
.cf-calc-sub { font-weight:900; color:#0284c7; white-space:nowrap; text-align:right; font-variant-numeric:tabular-nums; }
html.dark-mode .cf-calc-sub, body.dark-mode .cf-calc-sub { color:#38bdf8; }
.cf-calc-muted { color:#64748b; font-weight:700; }
.cf-margin { display:inline-flex; align-items:center; justify-content:center; margin-top:4px; padding:2px 8px; border-radius:999px; font-size:.7rem; font-weight:900; white-space:nowrap; width:100%; }
.cf-margin.ok { background:#d1fae5; color:#047857; }
.cf-margin.mid { background:#fef3c7; color:#b45309; }
.cf-margin.bad { background:#fee2e2; color:#b91c1c; }
html.dark-mode .cf-margin.ok, body.dark-mode .cf-margin.ok { background:#0f2f26; color:#34d399; }
html.dark-mode .cf-margin.mid, body.dark-mode .cf-margin.mid { background:#3a2a10; color:#fbbf24; }
html.dark-mode .cf-margin.bad, body.dark-mode .cf-margin.bad { background:#3b1a1a; color:#fca5a5; }
.cf-margin-cell { min-width:96px; text-align:center; }
.cf-del { border:1px solid #fecaca; background:#fef2f2; color:#dc2626; width:34px; height:34px; border-radius:8px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; transition:background .12s; }
.cf-del:hover { background:#fee2e2; }
html.dark-mode .cf-del, body.dark-mode .cf-del { background:#3b1a1a; border-color:#7f1d1d; color:#fca5a5; }
.cf-empty { padding:40px 16px; text-align:center; color:#94a3b8; }
.cf-empty i { font-size:1.9rem; display:block; margin-bottom:9px; opacity:.35; }
.cf-empty strong { display:block; color:#475569; font-size:.9rem; margin-bottom:3px; }
html.dark-mode .cf-empty strong, body.dark-mode .cf-empty strong { color:#cbd5e1; }

/* Observaciones */
.cf-obs { margin-top:16px; }
.cf-obs label { display:block; font-size:.74rem; font-weight:800; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.04em; }
html.dark-mode .cf-obs label, body.dark-mode .cf-obs label { color:#94a3b8; }
.cf-obs textarea { width:100%; min-height:66px; border:1px solid #d7dde7; border-radius:9px; padding:10px 12px; font-size:.86rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; resize:vertical; }
.cf-obs textarea:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .cf-obs textarea, body.dark-mode .cf-obs textarea { background:#111622; color:#f1f5f9; border-color:#3a4258; }

/* Pie */
.cf-footer { padding:16px 20px 18px; border-top:1px solid #eef2f7; background:#fafbfd; border-radius:0 0 14px 14px; }
html.dark-mode .cf-footer, body.dark-mode .cf-footer { border-top-color:#2c3244; background:#151a25; }
.cf-note-row { display:flex; align-items:center; gap:8px; font-size:.78rem; color:#64748b; margin-bottom:14px; }
.cf-note-row i { color:#0284c7; }
.cf-footer-main { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
.cf-summary { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.cf-stat { display:flex; flex-direction:column; padding:7px 14px; border-radius:10px; background:#fff; border:1px solid #e2e8f0; min-width:92px; }
html.dark-mode .cf-stat, body.dark-mode .cf-stat { background:#1a1e29; border-color:#2c3244; }
.cf-stat span { font-size:.66rem; font-weight:900; text-transform:uppercase; letter-spacing:.06em; color:#64748b; }
.cf-stat strong { font-size:1.1rem; font-weight:900; color:#0f172a; font-variant-numeric:tabular-nums; line-height:1.25; }
html.dark-mode .cf-stat strong, body.dark-mode .cf-stat strong { color:#f1f5f9; }
.cf-stat.cf-stat-total { background:#f0f9ff; border-color:#bae6fd; }
html.dark-mode .cf-stat.cf-stat-total, body.dark-mode .cf-stat.cf-stat-total { background:#122c44; border-color:#1e4d78; }
.cf-stat.cf-stat-total strong { color:#0284c7; font-size:1.25rem; }
html.dark-mode .cf-stat.cf-stat-total strong, body.dark-mode .cf-stat.cf-stat-total strong { color:#38bdf8; }
.cf-actions { display:flex; align-items:center; gap:9px; flex-wrap:wrap; justify-content:flex-end; }

.cf-error { display:none; margin-top:14px; padding:11px 13px; border-radius:9px; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; font-size:.83rem; font-weight:700; }
html.dark-mode .cf-error, body.dark-mode .cf-error { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }

/* Toast */
.cf-toast { position:fixed; top:20px; right:20px; z-index:10050; display:flex; flex-direction:column; gap:8px; pointer-events:none; }
.cf-toast-item { pointer-events:auto; display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:10px; background:#0f172a; color:#fff; font-size:.84rem; font-weight:700; box-shadow:0 12px 30px rgba(15,23,42,.3); animation:cfToastIn .25s ease-out; max-width:380px; }
.cf-toast-item.ok i { color:#34d399; }
.cf-toast-item.err i { color:#f87171; }
.cf-toast-item.info i { color:#38bdf8; }
@keyframes cfToastIn { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }
</style>

<div class="cf-wrap">
  <div class="cf-head">
    <div>
      <div class="cf-breadcrumb">
        <a href="{{ route('dashboard') }}">Inicio</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>Inventario</span>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="{{ route('inventario.cargas.index') }}">Cargas de Inventario</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span class="cur">{{ $esEdicion ? 'Editar' : 'Agregar' }}</span>
      </div>
      <h1 class="cf-title">
        <span class="cf-title-ico"><i class="fa-solid fa-boxes-packing"></i></span>
        {{ $tituloPagina }}
        <span class="cf-code-pill">{{ $codigoVisible }}</span>
      </h1>
      <p class="cf-sub">
        @if($esEdicion)
          Actualiza los datos del borrador. El stock no se modifica hasta que apliques la carga.
        @else
          Ingresa productos al inventario. Puedes guardar como borrador o aplicar la carga al stock de inmediato.
        @endif
      </p>
    </div>
    <div class="cf-head-actions">
      <a href="{{ route('inventario.cargas.index') }}" class="cf-btn cf-btn-ghost"><i class="fa-solid fa-arrow-left"></i> Volver al listado</a>
    </div>
  </div>

  <form id="formCarga" novalidate onsubmit="return false;">
    @csrf
    <div class="cf-card">
      <div class="cf-card-head">
        <div>
          <h2><i class="fa-solid fa-clipboard-list"></i> Datos de la Carga</h2>
          <p>Completa la información general y agrega los productos que ingresan al inventario.</p>
        </div>
        <div class="cf-mode-switch" id="modoSwitch" role="group" aria-label="Modo de costos">
          <button type="button" class="cf-mode-btn" data-modo="con_iva">
            <span class="cf-mode-dot"></span> Costos con IVA ({{ rtrim(rtrim(number_format($ivaPct, 2, '.', ''), '0'), '.') }}%)
          </button>
          <button type="button" class="cf-mode-btn active" data-modo="neto">
            <span class="cf-mode-dot"></span> Costos Netos + IVA
          </button>
        </div>
      </div>

      <div class="cf-card-body">
        <div class="cf-form-grid">
          <div class="cf-field">
            <label for="cConcepto">Concepto <span class="cf-req">*</span></label>
            <input type="text" id="cConcepto" class="cf-input" maxlength="150" value="{{ $cargaInicial['concepto'] ?? 'CARGA DE INVENTARIO' }}" placeholder="Ej: Compra de mercadería, remisión de bodega...">
          </div>
          <div class="cf-field">
            <label for="cTipo">Tipo de Carga <span class="cf-req">*</span></label>
            <select id="cTipo" class="cf-select">
              @foreach($tipos as $valor => $label)
                <option value="{{ $valor }}" {{ ($cargaInicial['tipo'] ?? 'remision') === $valor ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="cf-field">
            <label for="cDoc">Doc. Respaldo</label>
            <input type="text" id="cDoc" class="cf-input" maxlength="60" value="{{ $cargaInicial['doc_respaldo'] ?? '' }}" placeholder="Ej: REM-88412">
          </div>
          <div class="cf-field">
            <label for="cFecha">Fecha</label>
            <input type="date" id="cFecha" class="cf-input" value="{{ $cargaInicial['fecha'] ?? now()->format('Y-m-d') }}">
          </div>
          <div class="cf-field">
            <label for="cSucursal">Sucursal / Bodega <span class="cf-req">*</span></label>
            <select id="cSucursal" class="cf-select">
              <option value="">Seleccionar sucursal o bodega...</option>
              @foreach($sucursales as $suc)
                <option value="{{ $suc }}" {{ $sucursalDefault === $suc ? 'selected' : '' }}>{{ $suc }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="cf-find">
          <div class="cf-find-row">
            <div class="cf-results">
              <div class="cf-search-box">
                <i class="fa-solid fa-barcode"></i>
                <input type="text" id="buscarProducto" class="cf-input" placeholder="Buscar producto por nombre, SKU o código de barras..." autocomplete="off" spellcheck="false">
                <span class="cf-enter-hint">Enter ↵</span>
              </div>
              <div id="resultadosBusqueda" class="cf-results-list"></div>
            </div>
            <button type="button" id="btnStockBajo" class="cf-btn cf-btn-warn">
              <i class="fa-solid fa-arrow-down-short-wide"></i> Cargar Productos con Stock Bajo
            </button>
          </div>
          @if($sugeridos->count())
            <div class="cf-freq">
              <span class="cf-freq-lbl"><i class="fa-solid fa-bolt"></i> Productos frecuentes:</span>
              @foreach($sugeridos as $p)
                <button type="button" class="cf-chip" data-sugerido="{{ $p['id'] }}" title="{{ $p['nombre'] }} · Stock: {{ $p['stock'] }}">
                  + {{ $p['sku'] ?: \Illuminate\Support\Str::limit($p['nombre'], 16) }}
                </button>
              @endforeach
            </div>
          @endif
        </div>

        <div id="cfError" class="cf-error"></div>

        <div class="cf-table-wrap">
          <table class="cf-table">
            <thead>
              <tr>
                <th style="min-width:230px">Producto / Stock</th>
                <th style="width:86px; text-align:center">Cantidad</th>
                <th style="width:160px">Presentación</th>
                <th style="width:112px; text-align:right" data-lbl="costo">Costo Neto</th>
                <th style="width:108px; text-align:right" data-lbl="derivado">Costo + IVA</th>
                <th style="width:108px; text-align:right">Subtotal</th>
                <th style="width:124px; text-align:center">P. Venta / Margen</th>
                <th style="width:112px">Lote</th>
                <th style="width:148px">Vencimiento</th>
                <th style="width:66px; text-align:center">Acción</th>
              </tr>
            </thead>
            <tbody id="cargaBody">
              <tr id="emptyRow">
                <td colspan="10">
                  <div class="cf-empty">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <strong>Agrega productos a la carga</strong>
                    Busca un producto arriba y presiona Enter, usa los chips de productos frecuentes o carga los productos con stock bajo.
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="cf-obs">
          <label for="cObservaciones">Observaciones de Bodega</label>
          <textarea id="cObservaciones" maxlength="2000" placeholder="Ej: Mercadería recibida y verificada por bodega, queda constancia en el documento de respaldo...">{{ $cargaInicial['observaciones'] ?? '' }}</textarea>
        </div>
      </div>

      <div class="cf-footer">
        <div class="cf-note-row">
          <i class="fa-solid fa-circle-info"></i>
          <span>Al aplicar la carga, las unidades se suman al inventario y se genera su entrada en el Kardex. Si guardas como borrador, el stock no se modifica.</span>
        </div>
        <div class="cf-footer-main">
          <div class="cf-summary">
            <div class="cf-stat"><span>Productos</span><strong id="sumProductos">0</strong></div>
            <div class="cf-stat"><span>Unidades</span><strong id="sumUnidades">0</strong></div>
            <div class="cf-stat cf-stat-total"><span>Total</span><strong id="sumTotal">{{ $simbolo }}0.00</strong></div>
          </div>
          <div class="cf-actions">
            <a href="{{ route('inventario.cargas.index') }}" class="cf-btn cf-btn-ghost"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="button" id="btnBorrador" class="cf-btn cf-btn-outline">
              <i class="fa-regular fa-floppy-disk"></i> Guardar Borrador
            </button>
            <button type="button" id="btnAplicar" class="cf-btn cf-btn-success">
              <i class="fa-solid fa-circle-check"></i> Aplicar Carga al Stock
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<div id="cfToast" class="cf-toast"></div>

<script>
(function () {
  const IVA_PCT = Number(@json($ivaPct)) || 13;
  const IVA_FACTOR = 1 + (IVA_PCT / 100);
  const SIMBOLO = @json($simbolo);
  const ES_EDICION = @json($esEdicion);
  const CARGA_ID = @json($cargaId);
  const CARGA_INICIAL = @json($cargaInicial);
  const SUGERIDOS = @json($sugeridos);
  const productosUrl = @json(route('inventario.cargas.productos'));
  const storeUrl = @json(route('inventario.cargas.store'));
  const updateUrl = @json($esEdicion ? route('inventario.cargas.actualizar', $cargaId) : '');
  const indexUrl = @json(route('inventario.cargas.index'));
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  const items = new Map();
  let modo = 'neto';
  let searchTimer = null;
  let resultados = [];
  let resultadoActivo = -1;
  let searchSeq = 0;
  let ultimaQuery = '';
  let cargandoAccion = false;

  const inputBuscar = document.getElementById('buscarProducto');
  const resultadosBox = document.getElementById('resultadosBusqueda');
  const tbody = document.getElementById('cargaBody');
  const emptyRow = document.getElementById('emptyRow');
  const errorBox = document.getElementById('cfError');
  const toastBox = document.getElementById('cfToast');

  // ── Utilidades ──────────────────────────────────────────────────
  function esc(str) { return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;'); }
  function money(n) { return SIMBOLO + Number(n || 0).toLocaleString('es-SV', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function round2(n) { return Math.round((Number(n) || 0) * 100) / 100; }
  function num(n, d) { return Number(n || 0).toLocaleString('es-SV', { minimumFractionDigits: d ?? 0, maximumFractionDigits: d ?? 0 }); }
  function toast(msg, tipo) {
    const el = document.createElement('div');
    el.className = 'cf-toast-item ' + (tipo || 'ok');
    const ico = tipo === 'err' ? 'fa-circle-exclamation' : (tipo === 'info' ? 'fa-circle-info' : 'fa-circle-check');
    el.innerHTML = '<i class="fa-solid ' + ico + '"></i><span>' + esc(msg) + '</span>';
    toastBox.appendChild(el);
    setTimeout(() => { el.style.transition = 'opacity .3s, transform .3s'; el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; setTimeout(() => el.remove(), 320); }, 3200);
  }
  function showError(msg) {
    errorBox.textContent = msg;
    errorBox.style.display = 'block';
    errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  function clearError() { errorBox.textContent = ''; errorBox.style.display = 'none'; }

  // ── Cálculos por ítem ───────────────────────────────────────────
  function costoIva(it) { return round2(it.costoNeto * IVA_FACTOR); }
  function unidades(it) { return Math.max(1, Math.round((Number(it.cantidad) || 1) * (Number(it.factor) || 1))); }
  function subtotal(it) { return round2(unidades(it) * costoIva(it)); }
  function margen(it) {
    if (!(it.precio_venta > 0)) return null;
    return ((it.precio_venta - it.costoNeto) / it.precio_venta) * 100;
  }
  function costoEntrada(it) {
    return modo === 'con_iva' ? round2(it.costoNeto * IVA_FACTOR) : round2(it.costoNeto);
  }
  function presNombre(it) {
    const n = String(it.presentacion || it.unidad || 'Unidad').replace(/\s*\(x[\d.,]+\)\s*$/i, '').trim();
    return n || (it.unidad || 'Unidad');
  }
  function opcionesPresentacion(p, actual) {
    const opts = [];
    const unidad = p.unidad || 'Unidad';
    opts.push({ value: 'base|1|' + unidad, label: unidad + ' (x1)', nombre: unidad, factor: 1 });
    (p.presentaciones || []).forEach(pr => {
      const f = Number(pr.factor) || 1;
      opts.push({ value: 'p|' + f + '|' + pr.nombre, label: pr.nombre + ' (x' + num(f, f % 1 ? 2 : 0) + ')', nombre: pr.nombre, factor: f });
    });
    if (actual) {
      const f = Number(actual.factor) || 1;
      const nombre = presNombre(actual);
      if (!opts.some(o => Number(o.factor) === f && String(o.nombre).toLowerCase() === nombre.toLowerCase())) {
        opts.push({ value: 'c|' + f + '|' + nombre, label: nombre + ' (x' + num(f, f % 1 ? 2 : 0) + ')', nombre, factor: f });
      }
    }
    return opts;
  }
  function presLabel(it) {
    return presNombre(it) + ' (x' + num(it.factor, Number(it.factor) % 1 ? 2 : 0) + ')';
  }

  // ── Render de fila ──────────────────────────────────────────────
  function renderRow(it) {
    const tr = document.createElement('tr');
    tr.id = 'row-' + it.producto_id;
    tr.dataset.id = it.producto_id;
    const opts = opcionesPresentacion(it, it);
    const optionsHtml = opts.map(o => '<option value="' + esc(o.value) + '" data-nombre="' + esc(o.nombre) + '" data-factor="' + o.factor + '"' + (Number(o.factor) === Number(it.factor) && String(o.nombre).toLowerCase() === presNombre(it).toLowerCase() ? ' selected' : '') + '>' + esc(o.label) + '</option>').join('');
    const ci = costoIva(it);
    const m = margen(it);
    tr.innerHTML = ''
      + '<td>'
      +   '<div class="cf-prod-name">' + esc(it.nombre) + '</div>'
      +   '<div class="cf-prod-sku">SKU: ' + esc(it.sku || '—') + ' · ' + esc(it.unidad || 'Unidad') + '</div>'
      +   '<div class="cf-stock-line"><span>Stock:</span> <span class="old">' + num(it.stock_actual) + '</span> <i class="fa-solid fa-arrow-right arrow"></i> <span class="new" data-field="stockNuevo">' + num(it.stock_actual + unidades(it)) + '</span></div>'
      + '</td>'
      + '<td><input type="number" class="inp inp-center" min="1" step="1" inputmode="numeric" value="' + it.cantidad + '" data-id="' + it.producto_id + '" data-k="cantidad" aria-label="Cantidad"></td>'
      + '<td>'
      +   '<div class="cf-pres-wrap">'
      +     '<select class="inp" data-id="' + it.producto_id + '" data-k="presentacion" aria-label="Presentación">' + optionsHtml + '</select>'
      +     '<div class="cf-pres-units" data-field="udsPres">= ' + num(unidades(it)) + ' uds</div>'
      +   '</div>'
      + '</td>'
      + '<td><div class="cf-money-input"><span>' + SIMBOLO + '</span><input type="number" class="inp inp-num" min="0" step="0.01" inputmode="decimal" value="' + costoEntrada(it).toFixed(2) + '" data-id="' + it.producto_id + '" data-k="costo" aria-label="Costo"></div></td>'
      + '<td class="ta-r"><span class="cf-calc" data-field="derivado">' + money(modo === 'con_iva' ? it.costoNeto : ci) + '</span></td>'
      + '<td class="ta-r"><span class="cf-calc-sub" data-field="subtotal">' + money(subtotal(it)) + '</span></td>'
      + '<td>'
      +   '<div class="cf-money-input"><span>' + SIMBOLO + '</span><input type="number" class="inp inp-num" min="0" step="0.01" inputmode="decimal" value="' + Number(it.precio_venta || 0).toFixed(2) + '" data-id="' + it.producto_id + '" data-k="precio_venta" aria-label="Precio de venta"></div>'
      +   '<div class="cf-margin-cell"><span class="cf-margin ' + (m === null ? 'mid' : (m >= 20 ? 'ok' : (m >= 0 ? 'mid' : 'bad'))) + '" data-field="margen">' + (m === null ? '— % mg' : m.toFixed(1) + ' % mg') + '</span></div>'
      + '</td>'
      + '<td><input type="text" class="inp" value="' + esc(it.lote || '') + '" placeholder="Lote" maxlength="80" data-id="' + it.producto_id + '" data-k="lote" aria-label="Lote"></td>'
      + '<td><input type="date" class="inp" value="' + esc(it.vencimiento || '') + '" data-id="' + it.producto_id + '" data-k="vencimiento" aria-label="Vencimiento"></td>'
      + '<td class="ta-c"><button type="button" class="cf-del" data-quitar="' + it.producto_id + '" title="Quitar producto"><i class="fa-solid fa-trash-can"></i></button></td>';
    return tr;
  }

  function actualizarFila(it) {
    const tr = document.getElementById('row-' + it.producto_id);
    if (!tr) return;
    const set = (sel, val) => { const el = tr.querySelector(sel); if (el) el.textContent = val; };
    set('[data-field="stockNuevo"]', num(it.stock_actual + unidades(it)));
    set('[data-field="udsPres"]', '= ' + num(unidades(it)) + ' uds');
    set('[data-field="derivado"]', money(modo === 'con_iva' ? it.costoNeto : costoIva(it)));
    set('[data-field="subtotal"]', money(subtotal(it)));
    const mEl = tr.querySelector('[data-field="margen"]');
    if (mEl) {
      const m = margen(it);
      mEl.textContent = m === null ? '— % mg' : m.toFixed(1) + ' % mg';
      mEl.className = 'cf-margin ' + (m === null ? 'mid' : (m >= 20 ? 'ok' : (m >= 0 ? 'mid' : 'bad')));
    }
  }

  function recalcular() {
    let total = 0, totalUnidades = 0;
    items.forEach(it => {
      actualizarFila(it);
      total += subtotal(it);
      totalUnidades += unidades(it);
    });
    document.getElementById('sumProductos').textContent = num(items.size);
    document.getElementById('sumUnidades').textContent = num(totalUnidades);
    document.getElementById('sumTotal').textContent = money(total);
    if (emptyRow) emptyRow.style.display = items.size ? 'none' : '';
  }

  function actualizarEncabezados() {
    document.querySelectorAll('[data-lbl="costo"]').forEach(el => { el.textContent = modo === 'con_iva' ? 'Costo c/IVA' : 'Costo Neto'; });
    document.querySelectorAll('[data-lbl="derivado"]').forEach(el => { el.textContent = modo === 'con_iva' ? 'Costo Neto' : 'Costo + IVA'; });
    document.querySelectorAll('#modoSwitch .cf-mode-btn').forEach(b => b.classList.toggle('active', b.dataset.modo === modo));
  }

  function refrescarInputsCosto() {
    items.forEach(it => {
      const tr = document.getElementById('row-' + it.producto_id);
      const inp = tr ? tr.querySelector('[data-k="costo"]') : null;
      if (inp) inp.value = costoEntrada(it).toFixed(2);
    });
  }

  // ── Alta / baja de productos ────────────────────────────────────
  function addProducto(p, inicial) {
    if (!p || !p.id) return;
    if (items.has(p.id)) {
      const ex = items.get(p.id);
      ex.cantidad = (Number(ex.cantidad) || 1) + 1;
      const tr = document.getElementById('row-' + p.id);
      if (tr) {
        const inp = tr.querySelector('[data-k="cantidad"]');
        if (inp) inp.value = ex.cantidad;
        tr.classList.remove('flash'); void tr.offsetWidth; tr.classList.add('flash');
      }
      recalcular();
      return;
    }
    const unidad = p.unidad || 'Unidad';
    let item;
    if (inicial) {
      item = {
        producto_id: p.id,
        nombre: p.nombre || inicial.nombre || '',
        sku: p.sku || inicial.sku || '',
        stock_actual: Number(p.stock ?? inicial.stock_actual ?? 0),
        unidad,
        presentaciones: p.presentaciones || [],
        cantidad: Math.max(1, parseInt(inicial.cantidad || 1, 10) || 1),
        factor: Math.max(0.01, Number(inicial.factor || 1) || 1),
        presentacion: inicial.presentacion || unidad,
        costoNeto: round2(inicial.costoNeto ?? p.precio_compra ?? 0),
        precio_venta: round2(inicial.precio_venta ?? p.precio_venta ?? 0),
        lote: inicial.lote || '',
        vencimiento: inicial.vencimiento || ''
      };
    } else {
      item = {
        producto_id: p.id,
        nombre: p.nombre || '',
        sku: p.sku || '',
        stock_actual: Number(p.stock || 0),
        unidad,
        presentaciones: p.presentaciones || [],
        cantidad: 1,
        factor: 1,
        presentacion: unidad + ' (x1)',
        costoNeto: round2(p.precio_compra || 0),
        precio_venta: round2(p.precio_venta || 0),
        lote: '',
        vencimiento: ''
      };
    }
    items.set(item.producto_id, item);
    tbody.appendChild(renderRow(item));
    recalcular();
  }

  function quitarProducto(id) {
    items.delete(id);
    const tr = document.getElementById('row-' + id);
    if (tr) tr.remove();
    recalcular();
  }

  function addSugerido(id) {
    const p = SUGERIDOS.find(x => Number(x.id) === Number(id));
    if (p) { addProducto(p); toast(p.nombre + ' agregado a la carga.', 'ok'); inputBuscar.focus(); }
  }

  // ── Eventos de la tabla ─────────────────────────────────────────
  tbody.addEventListener('input', function (e) {
    const el = e.target.closest('[data-id][data-k]');
    if (!el) return;
    const id = Number(el.dataset.id);
    const key = el.dataset.k;
    const it = items.get(id);
    if (!it) return;
    if (key === 'cantidad') {
      const v = parseInt(el.value, 10);
      it.cantidad = (isNaN(v) || v < 1) ? 1 : v;
    } else if (key === 'costo') {
      const v = Math.max(0, parseFloat(el.value) || 0);
      it.costoNeto = modo === 'con_iva' ? round2(v / IVA_FACTOR) : round2(v);
    } else if (key === 'precio_venta') {
      it.precio_venta = Math.max(0, parseFloat(el.value) || 0);
    } else if (key === 'lote') {
      it.lote = el.value;
    } else if (key === 'vencimiento') {
      it.vencimiento = el.value;
    }
    recalcular();
  });

  tbody.addEventListener('change', function (e) {
    const el = e.target.closest('[data-id][data-k]');
    if (!el) return;
    const id = Number(el.dataset.id);
    const key = el.dataset.k;
    const it = items.get(id);
    if (!it) return;
    if (key === 'presentacion') {
      const opt = el.options[el.selectedIndex];
      if (opt) {
        it.factor = Math.max(0.01, Number(opt.dataset.factor || 1) || 1);
        it.presentacion = opt.dataset.nombre || it.unidad || 'Unidad';
      }
      recalcular();
    } else if (key === 'cantidad') {
      el.value = it.cantidad;
      recalcular();
    } else if (key === 'costo') {
      el.value = costoEntrada(it).toFixed(2);
      recalcular();
    } else if (key === 'precio_venta') {
      el.value = round2(it.precio_venta).toFixed(2);
      recalcular();
    }
  });

  tbody.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-quitar]');
    if (btn) quitarProducto(Number(btn.dataset.quitar));
  });

  // ── Conmutador de modo de costos ────────────────────────────────
  document.getElementById('modoSwitch').addEventListener('click', function (e) {
    const btn = e.target.closest('.cf-mode-btn');
    if (!btn) return;
    const nuevo = btn.dataset.modo === 'con_iva' ? 'con_iva' : 'neto';
    if (nuevo === modo) return;
    modo = nuevo;
    actualizarEncabezados();
    refrescarInputsCosto();
    recalcular();
  });

  // ── Búsqueda de productos ───────────────────────────────────────
  function ocultarResultados() {
    resultadosBox.style.display = 'none';
    resultadosBox.innerHTML = '';
    resultados = [];
    resultadoActivo = -1;
    ultimaQuery = '';
  }
  function marcarActivo() {
    resultadosBox.querySelectorAll('.cf-result-item').forEach(el => {
      el.classList.toggle('active', Number(el.dataset.idx) === resultadoActivo);
    });
    const activo = resultadosBox.querySelector('.cf-result-item.active');
    if (activo && activo.scrollIntoView) activo.scrollIntoView({ block: 'nearest' });
  }
  function pintarResultados() {
    if (!resultados.length) {
      resultadosBox.innerHTML = '<div class="cf-result-empty"><i class="fa-solid fa-circle-info"></i> No se encontraron productos para la búsqueda.</div>';
      resultadosBox.style.display = 'block';
      return;
    }
    resultadosBox.innerHTML = resultados.map((p, idx) => {
      const stock = Number(p.stock || 0);
      const bajo = stock <= Number(p.stock_minimo || 0);
      return '<div class="cf-result-item' + (idx === resultadoActivo ? ' active' : '') + '" data-idx="' + idx + '">'
        + '<div><div class="cf-result-name">' + esc(p.nombre) + '</div>'
        + '<div class="cf-result-meta">SKU: ' + esc(p.sku || '—') + ' · Costo: ' + money(p.precio_compra || 0) + ' · Venta: ' + money(p.precio_venta || 0) + '</div></div>'
        + '<div class="cf-result-right"><div class="cf-result-stock' + (bajo ? ' low' : '') + '">Stock: ' + num(stock) + '</div><div class="cf-result-add">+ Agregar</div></div>'
        + '</div>';
    }).join('');
    resultadosBox.style.display = 'block';
    marcarActivo();
  }
  async function buscarProductos(q) {
    const seq = ++searchSeq;
    try {
      const res = await fetch(productosUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      if (seq !== searchSeq) return;
      const lista = (data && Array.isArray(data.productos)) ? data.productos : [];
      if (inputBuscar.value.trim() !== q) return;
      resultados = lista;
      ultimaQuery = q;
      resultadoActivo = lista.length ? 0 : -1;
      pintarResultados();
    } catch (err) {
      if (seq !== searchSeq) return;
      resultados = [];
      ultimaQuery = '';
      resultadosBox.innerHTML = '<div class="cf-result-empty" style="color:#dc2626;">Error al buscar productos. Intenta nuevamente.</div>';
      resultadosBox.style.display = 'block';
    }
  }
  function elegirResultado(idx) {
    const p = resultados[idx];
    if (!p) return;
    addProducto(p);
    inputBuscar.value = '';
    ocultarResultados();
    inputBuscar.focus();
    toast(p.nombre + ' agregado a la carga.', 'ok');
  }

  inputBuscar.addEventListener('input', function () {
    const q = this.value.trim();
    clearTimeout(searchTimer);
    if (q.length < 1) { ocultarResultados(); return; }
    searchTimer = setTimeout(() => buscarProductos(q), 220);
  });
  inputBuscar.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown') {
      if (!resultados.length) return;
      e.preventDefault();
      resultadoActivo = (resultadoActivo + 1) % resultados.length;
      marcarActivo();
    } else if (e.key === 'ArrowUp') {
      if (!resultados.length) return;
      e.preventDefault();
      resultadoActivo = (resultadoActivo - 1 + resultados.length) % resultados.length;
      marcarActivo();
    } else if (e.key === 'Enter') {
      e.preventDefault();
      clearTimeout(searchTimer);
      const q = this.value.trim();
      if (!q) return;
      if (resultados.length && ultimaQuery === q && resultadosBox.style.display === 'block') {
        elegirResultado(resultadoActivo >= 0 ? resultadoActivo : 0);
      } else {
        buscarProductos(q).then(() => {
          if (resultados.length && ultimaQuery === q) elegirResultado(Math.max(0, resultadoActivo));
        });
      }
    } else if (e.key === 'Escape') {
      ocultarResultados();
    }
  });
  resultadosBox.addEventListener('click', function (e) {
    const item = e.target.closest('.cf-result-item[data-idx]');
    if (!item) return;
    elegirResultado(Number(item.dataset.idx));
  });
  resultadosBox.addEventListener('mousemove', function (e) {
    const item = e.target.closest('.cf-result-item[data-idx]');
    if (!item) return;
    const idx = Number(item.dataset.idx);
    if (idx !== resultadoActivo) { resultadoActivo = idx; marcarActivo(); }
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.cf-results')) ocultarResultados();
  });

  // Sugeridos
  document.querySelectorAll('[data-sugerido]').forEach(btn => {
    btn.addEventListener('click', () => addSugerido(Number(btn.dataset.sugerido)));
  });

  // ── Cargar productos con stock bajo ─────────────────────────────
  const btnStockBajo = document.getElementById('btnStockBajo');
  btnStockBajo.addEventListener('click', async function () {
    if (btnStockBajo.disabled) return;
    const htmlOriginal = btnStockBajo.innerHTML;
    btnStockBajo.disabled = true;
    btnStockBajo.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Cargando...';
    try {
      const res = await fetch(productosUrl + '?stock_bajo=1', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      const lista = (data && Array.isArray(data.productos)) ? data.productos : [];
      let agregados = 0;
      lista.forEach(p => {
        if (!items.has(p.id)) { addProducto(p); agregados++; }
      });
      if (!lista.length) toast('No hay productos con stock bajo o igual al mínimo.', 'info');
      else if (!agregados) toast('Los ' + lista.length + ' productos con stock bajo ya están en la carga.', 'info');
      else toast(agregados + ' producto' + (agregados === 1 ? '' : 's') + ' con stock bajo agregado' + (agregados === 1 ? '' : 's') + '.', 'ok');
    } catch (err) {
      toast('No se pudieron cargar los productos con stock bajo.', 'err');
    } finally {
      btnStockBajo.disabled = false;
      btnStockBajo.innerHTML = htmlOriginal;
    }
  });

  // ── Guardar / Aplicar ───────────────────────────────────────────
  function setCargando(accion, cargando) {
    const btnB = document.getElementById('btnBorrador');
    const btnA = document.getElementById('btnAplicar');
    btnB.disabled = cargando;
    btnA.disabled = cargando;
    const htmlB = '<i class="fa-regular fa-floppy-disk"></i> Guardar Borrador';
    const htmlA = '<i class="fa-solid fa-circle-check"></i> Aplicar Carga al Stock';
    const spin = '<i class="fa-solid fa-spinner fa-spin"></i> ';
    if (!cargando) { btnB.innerHTML = htmlB; btnA.innerHTML = htmlA; return; }
    if (accion === 'borrador') { btnB.innerHTML = spin + 'Guardando...'; btnA.innerHTML = htmlA; }
    else { btnA.innerHTML = spin + 'Aplicando...'; btnB.innerHTML = htmlB; }
  }

  async function guardar(accion) {
    if (cargandoAccion) return;
    clearError();

    const concepto = document.getElementById('cConcepto').value.trim();
    const tipo = document.getElementById('cTipo').value;
    const docRespaldo = document.getElementById('cDoc').value.trim();
    const fecha = document.getElementById('cFecha').value;
    const sucursal = document.getElementById('cSucursal').value;
    const observaciones = document.getElementById('cObservaciones').value.trim();

    if (!concepto) { showError('El concepto es obligatorio.'); document.getElementById('cConcepto').focus(); return; }
    if (!tipo) { showError('Selecciona un tipo de carga.'); document.getElementById('cTipo').focus(); return; }
    if (!sucursal) { showError('Selecciona la sucursal o bodega donde ingresará el inventario.'); document.getElementById('cSucursal').focus(); return; }
    if (items.size === 0) { showError('Agrega al menos un producto a la carga.'); inputBuscar.focus(); return; }

    for (const it of items.values()) {
      if (!it.cantidad || it.cantidad < 1) { showError('La cantidad de "' + it.nombre + '" debe ser mayor a 0.'); return; }
      if (!(it.costoNeto >= 0)) { showError('El costo de "' + it.nombre + '" no es válido.'); return; }
      if (it.precio_venta < 0) { showError('El precio de venta de "' + it.nombre + '" no puede ser negativo.'); return; }
    }

    const payload = {
      concepto,
      tipo,
      doc_respaldo: docRespaldo || null,
      fecha: fecha || null,
      sucursal,
      observaciones: observaciones || null,
      modo_costos: modo,
      accion,
      items: Array.from(items.values()).map(it => ({
        producto_id: it.producto_id,
        cantidad: Number(it.cantidad),
        factor: Number(it.factor) || 1,
        presentacion: presLabel(it),
        costo: costoEntrada(it),
        precio_venta: round2(it.precio_venta),
        lote: it.lote ? String(it.lote).trim() : null,
        vencimiento: it.vencimiento || null
      }))
    };

    cargandoAccion = true;
    setCargando(accion, true);
    try {
      const url = ES_EDICION && updateUrl ? updateUrl : storeUrl;
      const method = ES_EDICION && updateUrl ? 'PUT' : 'POST';
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        let msg = data.error || data.message || 'No se pudo guardar la carga.';
        if (data.errors && typeof data.errors === 'object') {
          const primero = Object.values(data.errors).flat()[0];
          if (primero) msg = primero;
        }
        showError(msg);
        cargandoAccion = false;
        setCargando(accion, false);
        return;
      }
      toast(data.message || 'Carga guardada correctamente.', 'ok');
      setTimeout(() => { window.location.href = data.redirect || indexUrl; }, 500);
    } catch (err) {
      showError('Ocurrió un error de conexión al guardar la carga. Intenta nuevamente.');
      cargandoAccion = false;
      setCargando(accion, false);
    }
  }

  document.getElementById('btnBorrador').addEventListener('click', () => guardar('borrador'));
  document.getElementById('btnAplicar').addEventListener('click', function () {
    const msg = ES_EDICION
      ? '¿Aplicar esta carga al stock?\n\nLas unidades se sumarán al inventario y se crearán los lotes indicados.'
      : '¿Aplicar la carga al stock?\n\nLas unidades se sumarán al inventario y se crearán los lotes indicados.';
    if (confirm(msg)) guardar('aplicar');
  });

  // ── Inicialización (edición de borrador) ────────────────────────
  actualizarEncabezados();
  if (CARGA_INICIAL && Array.isArray(CARGA_INICIAL.items)) {
    CARGA_INICIAL.items.forEach(it => {
      if (!it || !it.producto_id) return;
      addProducto({
        id: it.producto_id,
        nombre: it.nombre,
        sku: it.sku,
        stock: it.stock_actual,
        unidad: it.unidad || 'Unidad',
        presentaciones: it.presentaciones || [],
        precio_compra: it.costo,
        precio_venta: it.precio_venta
      }, it);
    });
  }
  recalcular();
})();
</script>
@endsection
