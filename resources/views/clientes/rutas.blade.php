@extends('layouts.main')
@section('title', 'Administrar Rutas de Reparto')

@section('content')
@php
  $empresa = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technnology');
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $diasMap = ['L' => 'Lun', 'M' => 'Mar', 'X' => 'Mié', 'J' => 'Jue', 'V' => 'Vie', 'S' => 'Sáb', 'D' => 'Dom'];
  $estadoClass = ['activa' => 'activa', 'en_ruta' => 'en-ruta', 'liquidada' => 'liquidada', 'pausada' => 'pausada'];
  $queryBase = request()->except(['estado', 'page']);
@endphp

<style>
.main-content, .content-area { min-width: 0 !important; }
.rt-wrap {
  --rt-card: #ffffff;
  --rt-border: #e5e9f2;
  --rt-border-soft: #eef2f7;
  --rt-text: #0f172a;
  --rt-text-2: #475569;
  --rt-muted: #64748b;
  --rt-muted-2: #94a3b8;
  --rt-soft: #f8fafc;
  --rt-blue: #2563eb;
  --rt-blue-dk: #1d4ed8;
  --rt-blue-soft: #eff6ff;
  --rt-green: #059669;
  --rt-green-soft: #ecfdf5;
  --rt-red: #dc2626;
  --rt-red-soft: #fef2f2;
  --rt-amber: #b45309;
  --rt-amber-soft: #fffbeb;
  --rt-purple: #7c3aed;
  --rt-purple-soft: #f5f3ff;
  --rt-shadow: 0 1px 2px rgba(15, 23, 42, .05);
  color: var(--rt-text);
  font-family: 'Nunito', system-ui, -apple-system, sans-serif;
  max-width: 1320px;
  margin: 0 auto;
  font-size: 13px;
}
.rt-wrap *, .rt-wrap *::before, .rt-wrap *::after { box-sizing: border-box; }
body.dark-mode .rt-wrap, html.dark-mode .rt-wrap, body.monochrome-mode .rt-wrap {
  --rt-card: #1a1e29;
  --rt-border: #2c3244;
  --rt-border-soft: #262c3b;
  --rt-text: #f1f5f9;
  --rt-text-2: #cbd5e1;
  --rt-muted: #94a3b8;
  --rt-muted-2: #64748b;
  --rt-soft: #151a25;
  --rt-blue: #60a5fa;
  --rt-blue-dk: #3b82f6;
  --rt-blue-soft: #172b47;
  --rt-green: #34d399;
  --rt-green-soft: #0f2f26;
  --rt-red: #f87171;
  --rt-red-soft: #3b1a1a;
  --rt-amber: #fbbf24;
  --rt-amber-soft: #2e2612;
  --rt-purple: #a78bfa;
  --rt-purple-soft: #241f3d;
  --rt-shadow: 0 1px 2px rgba(0, 0, 0, .25);
}
.rt-wrap input, .rt-wrap select, .rt-wrap textarea, .rt-wrap button { font-family: inherit; }

.rt-back { display: inline-flex; align-items: center; gap: 6px; color: var(--rt-blue); font-size: 12px; font-weight: 800; text-decoration: none; margin-bottom: 10px; }
.rt-back:hover { text-decoration: underline; }
.rt-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--rt-border); margin-bottom: 16px; flex-wrap: wrap; }
.rt-title-row { display: flex; align-items: flex-start; gap: 12px; }
.rt-title-icon { width: 38px; height: 38px; border-radius: 10px; background: var(--rt-blue-soft); color: var(--rt-blue); display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.rt-title { margin: 0; font-size: 24px; line-height: 1.12; font-weight: 900; color: var(--rt-text); letter-spacing: -.01em; }
.rt-sub { margin: 5px 0 0; color: var(--rt-muted); font-size: 12.5px; }
.rt-head-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 18px; }

.rt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 800; line-height: 1.1; border: 1px solid transparent; cursor: pointer; text-decoration: none; white-space: nowrap; transition: background .15s, border-color .15s, color .15s; }
.rt-btn i { font-size: 12px; }
.rt-btn-primary { background: linear-gradient(180deg, #2f6bf0, #1d4ed8); color: #fff; box-shadow: 0 1px 2px rgba(29, 78, 216, .35); }
.rt-btn-primary:hover { background: linear-gradient(180deg, #2563eb, #1e40af); color: #fff; }
.rt-btn-outline { background: var(--rt-card); color: var(--rt-text-2); border-color: var(--rt-border); }
.rt-btn-outline:hover { background: var(--rt-soft); color: var(--rt-text); }
.rt-btn-green { background: #059669; color: #fff; }
.rt-btn-green:hover { background: #047857; color: #fff; }
.rt-btn-soft { background: var(--rt-blue-soft); color: var(--rt-blue); border-color: transparent; }
.rt-btn-soft:hover { background: #dbeafe; }
body.dark-mode .rt-wrap .rt-btn-soft:hover, html.dark-mode .rt-wrap .rt-btn-soft:hover { background: #1e3a5f; }
.rt-btn-danger { background: var(--rt-red-soft); color: var(--rt-red); border-color: transparent; }
.rt-btn-danger:hover { background: #fee2e2; }
body.dark-mode .rt-wrap .rt-btn-danger:hover, html.dark-mode .rt-wrap .rt-btn-danger:hover { background: #4a1f1f; }
.rt-btn-sm { padding: 6px 10px; font-size: 11.5px; border-radius: 7px; }
.rt-btn-icon { width: 32px; height: 32px; padding: 0; border-radius: 8px; }
.rt-btn-primary, .rt-btn-green { color: #fff; }
.rt-btn:disabled { opacity: .5; cursor: not-allowed; }

.rt-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
@media (max-width: 1050px) { .rt-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .rt-kpis { grid-template-columns: 1fr; } }
.rt-kpi { background: var(--rt-card); border: 1px solid var(--rt-border); border-radius: 12px; padding: 13px 16px; box-shadow: var(--rt-shadow); }
.rt-kpi-lbl { font-size: 11px; font-weight: 800; color: var(--rt-muted); margin-bottom: 4px; }
.rt-kpi-main { display: flex; align-items: baseline; gap: 6px; font-size: 23px; font-weight: 900; color: var(--rt-text); line-height: 1.15; }
.rt-kpi-main small { font-size: 11px; font-weight: 700; color: var(--rt-muted-2); }
.rt-kpi-sub { margin-top: 4px; font-size: 11.5px; font-weight: 700; color: var(--rt-muted); }
.rt-kpi-main.blue { color: var(--rt-blue); }
.rt-kpi-main.green { color: var(--rt-green); }
.rt-kpi-main.amber { color: var(--rt-amber); }
.rt-kpi-main.red { color: var(--rt-red); }
.rt-kpi-sub.amber { color: var(--rt-amber); }
.rt-kpi-sub.green { color: var(--rt-green); }

.rt-filter-card { background: var(--rt-card); border: 1px solid var(--rt-border); border-radius: 12px; padding: 10px 12px; box-shadow: var(--rt-shadow); margin-bottom: 14px; }
.rt-filter-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.rt-select, .rt-input { height: 38px; border: 1px solid var(--rt-border); border-radius: 8px; background-color: var(--rt-card); color: var(--rt-text); padding: 0 12px; font-size: 12.5px; font-weight: 700; outline: none; }
.rt-select { min-width: 165px; padding-right: 30px; appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; cursor: pointer; }
.rt-input:focus, .rt-select:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59, 130, 246, .12); }
.rt-chips { display: flex; align-items: center; gap: 2px; background: var(--rt-soft); border: 1px solid var(--rt-border-soft); border-radius: 9px; padding: 3px; flex-wrap: wrap; }
.rt-chip { display: inline-flex; align-items: center; padding: 6px 11px; border-radius: 7px; font-size: 11.5px; font-weight: 800; color: var(--rt-muted); text-decoration: none; white-space: nowrap; }
.rt-chip:hover { color: var(--rt-text); }
.rt-chip.active { background: var(--rt-card); color: var(--rt-blue); box-shadow: 0 1px 2px rgba(15, 23, 42, .10); }
.rt-search { margin-left: auto; position: relative; min-width: 250px; flex: 1 1 250px; max-width: 330px; }
.rt-search i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--rt-muted-2); font-size: 12px; }
.rt-search input { width: 100%; padding-left: 32px; font-weight: 600; }

.rt-card { background: var(--rt-card); border: 1px solid var(--rt-border); border-radius: 12px; box-shadow: var(--rt-shadow); overflow: hidden; }
.rt-table-wrap { overflow-x: auto; }
.rt-table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1120px; }
.rt-table th { background: var(--rt-soft); color: var(--rt-muted); font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; text-align: left; padding: 10px 14px; border-bottom: 1px solid var(--rt-border-soft); white-space: nowrap; }
.rt-table td { padding: 12px 14px; border-bottom: 1px solid var(--rt-border-soft); vertical-align: top; color: var(--rt-text); }
.rt-table tbody tr:last-child td { border-bottom: none; }
.rt-table tbody tr:hover { background: var(--rt-soft); }
.rt-code { display: inline-flex; flex-direction: column; align-items: flex-start; gap: 2px; color: var(--rt-blue); font-weight: 900; font-size: 12px; letter-spacing: .02em; cursor: pointer; border: none; background: transparent; padding: 0; }
.rt-code:hover { text-decoration: underline; }
.rt-route-name { font-weight: 900; color: var(--rt-text); line-height: 1.25; }
.rt-desc { margin-top: 4px; color: var(--rt-muted); font-size: 11.5px; line-height: 1.35; max-width: 260px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.rt-muted { color: var(--rt-muted); font-size: 11.5px; }
.rt-strong { font-weight: 800; color: var(--rt-text); }
.rt-line { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
.rt-line + .rt-line { margin-top: 3px; }
.rt-line i { color: var(--rt-muted-2); font-size: 11px; width: 13px; text-align: center; }
.rt-days { display: flex; gap: 2px; flex-wrap: nowrap; }
.rt-day { width: 20px; height: 20px; flex: 0 0 20px; border-radius: 5px; display: inline-flex; align-items: center; justify-content: center; font-size: 9.5px; font-weight: 800; background: var(--rt-soft); color: var(--rt-muted-2); border: 1px solid var(--rt-border-soft); }
.rt-day.on { background: #1e293b; color: #fff; border-color: #1e293b; }
body.dark-mode .rt-wrap .rt-day.on, html.dark-mode .rt-wrap .rt-day.on { background: #e2e8f0; color: #0f172a; border-color: #e2e8f0; }
.rt-money { font-weight: 900; font-size: 14px; color: var(--rt-text); white-space: nowrap; }
.rt-money-sub { margin-top: 2px; font-size: 11px; font-weight: 700; color: var(--rt-blue); white-space: nowrap; }
.rt-money-sub.done { color: var(--rt-green); }
.rt-paradas-meta { margin-top: 2px; font-size: 11px; color: var(--rt-muted); white-space: nowrap; }
.rt-badge { display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px; border-radius: 7px; font-size: 11px; font-weight: 800; white-space: nowrap; border: 1px solid transparent; }
.rt-badge i { font-size: 9px; }
.rt-badge-activa { background: var(--rt-green-soft); color: var(--rt-green); border-color: rgba(5, 150, 105, .18); }
.rt-badge-en-ruta { background: var(--rt-blue-soft); color: var(--rt-blue); border-color: rgba(37, 99, 235, .18); }
.rt-badge-liquidada { background: var(--rt-soft); color: var(--rt-muted); border-color: var(--rt-border); }
.rt-badge-pausada { background: var(--rt-amber-soft); color: var(--rt-amber); border-color: rgba(180, 83, 9, .18); }
.rt-actions { display: flex; align-items: center; justify-content: flex-end; gap: 5px; flex-wrap: wrap; min-width: 170px; }
.rt-action-btn { display: inline-flex; align-items: center; justify-content: center; gap: 5px; height: 30px; padding: 0 9px; border-radius: 7px; border: 1px solid var(--rt-border); background: var(--rt-card); color: var(--rt-text-2); font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap; }
.rt-action-btn:hover { background: var(--rt-soft); color: var(--rt-text); }
.rt-action-btn.primary { background: var(--rt-blue); color: #fff; border-color: var(--rt-blue); }
.rt-action-btn.primary:hover { background: var(--rt-blue-dk); }
.rt-action-btn.icon { width: 30px; padding: 0; }
.rt-action-btn.danger { color: var(--rt-red); }
.rt-action-btn.danger:hover { background: var(--rt-red-soft); }
.rt-empty { padding: 42px 18px; text-align: center; color: var(--rt-muted-2); }
.rt-empty i { font-size: 2rem; display: block; margin-bottom: 10px; opacity: .35; }
.rt-table-foot { padding: 11px 16px; border-top: 1px solid var(--rt-border-soft); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 11.5px; color: var(--rt-muted); }
.rt-pager { display: flex; align-items: center; gap: 6px; }
.rt-pager a, .rt-pager span { padding: 5px 9px; border-radius: 7px; border: 1px solid var(--rt-border); background: var(--rt-card); color: var(--rt-blue); font-weight: 800; text-decoration: none; font-size: 11.5px; }
.rt-pager a:hover { background: var(--rt-soft); }
.rt-pager span { color: var(--rt-muted); }
.rt-pager .is-disabled { color: var(--rt-muted-2); }

/* Modales */
.rt-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .55); z-index: 9999; display: none; align-items: center; justify-content: center; padding: 16px; overflow-y: auto; }
.rt-modal { background: var(--rt-card); color: var(--rt-text); border: 1px solid var(--rt-border); border-radius: 14px; width: 100%; max-width: 760px; box-shadow: 0 22px 55px rgba(15, 23, 42, .28); overflow: hidden; animation: rtPop .18s ease-out; margin: auto; }
.rt-modal-lg { max-width: 960px; }
.rt-modal-sm { max-width: 460px; }
@keyframes rtPop { from { transform: translateY(8px) scale(.985); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
.rt-modal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 15px 20px; border-bottom: 1px solid var(--rt-border-soft); }
.rt-modal-head-left { display: flex; align-items: flex-start; gap: 10px; min-width: 0; }
.rt-modal-ico { width: 32px; height: 32px; border-radius: 9px; background: var(--rt-blue-soft); color: var(--rt-blue); display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; margin-top: 1px; }
.rt-modal-head h3 { margin: 0; font-size: 16px; font-weight: 900; color: var(--rt-text); line-height: 1.2; }
.rt-modal-head p { margin: 4px 0 0; color: var(--rt-muted); font-size: 11.5px; line-height: 1.35; }
.rt-modal-close { border: none; background: transparent; color: var(--rt-muted); font-size: 22px; line-height: 1; cursor: pointer; padding: 2px 4px; flex-shrink: 0; }
.rt-modal-close:hover { color: var(--rt-text); }
.rt-modal-body { padding: 18px 20px; max-height: calc(100vh - 190px); overflow-y: auto; }
.rt-modal-foot { display: flex; align-items: center; justify-content: flex-end; gap: 9px; padding: 13px 20px; border-top: 1px solid var(--rt-border-soft); background: var(--rt-soft); flex-wrap: wrap; }
.rt-modal-foot.between { justify-content: space-between; }

.rt-section { margin-bottom: 18px; }
.rt-section:last-child { margin-bottom: 0; }
.rt-section-title { margin: 0 0 10px; font-size: 11px; font-weight: 900; color: var(--rt-muted); letter-spacing: .03em; text-transform: uppercase; }
.rt-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
.rt-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
@media (max-width: 700px) { .rt-grid-3, .rt-grid-2 { grid-template-columns: 1fr; } }
.rt-field { margin-bottom: 12px; }
.rt-field:last-child { margin-bottom: 0; }
.rt-label { display: block; font-size: 11.5px; font-weight: 800; color: var(--rt-text-2); margin-bottom: 5px; }
.rt-req { color: var(--rt-red); }
.rt-field .rt-input, .rt-field .rt-select { width: 100%; height: 38px; min-width: 0; }
.rt-field textarea.rt-input { height: auto; min-height: 70px; padding: 9px 11px; resize: vertical; line-height: 1.4; font-weight: 600; }
.rt-field .rt-input[readonly] { background: var(--rt-soft); color: var(--rt-muted); }
.rt-veh-placa { display: flex; gap: 6px; }
.rt-veh-placa .rt-input { flex: 1; min-width: 0; }

.rt-day-picker { display: flex; gap: 5px; flex-wrap: wrap; padding-top: 3px; }
.rt-day-toggle { min-width: 38px; height: 34px; padding: 0 10px; border-radius: 7px; border: 1px solid var(--rt-border); background: var(--rt-card); color: var(--rt-muted); font-size: 11.5px; font-weight: 800; cursor: pointer; }
.rt-day-toggle:hover { background: var(--rt-soft); color: var(--rt-text); }
.rt-day-toggle.active { background: var(--rt-blue); border-color: var(--rt-blue); color: #fff; }
body.dark-mode .rt-wrap .rt-day-toggle.active, html.dark-mode .rt-wrap .rt-day-toggle.active { background: #3b82f6; border-color: #3b82f6; color: #fff; }

.rt-paradas-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 9px; }
.rt-paradas-header .rt-section-title { margin: 0; }
.rt-add-stop { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.rt-add-stop .rt-select { height: 34px; min-width: 240px; font-size: 11.5px; padding: 0 28px 0 10px; }
.rt-editor-list { border: 1px solid var(--rt-border-soft); border-radius: 9px; overflow: hidden; background: var(--rt-soft); }
.rt-editor-empty { padding: 22px 14px; text-align: center; color: var(--rt-muted-2); font-size: 11.5px; }
.rt-editor-item { display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; background: var(--rt-card); border-bottom: 1px solid var(--rt-border-soft); }
.rt-editor-item:last-child { border-bottom: none; }
.rt-editor-num { width: 22px; height: 22px; border-radius: 5px; background: #1e293b; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; flex-shrink: 0; margin-top: 2px; }
body.dark-mode .rt-wrap .rt-editor-num, html.dark-mode .rt-wrap .rt-editor-num { background: #e2e8f0; color: #0f172a; }
.rt-editor-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 5px; }
.rt-editor-info .rt-input { height: 32px; font-size: 11.5px; width: 100%; }
.rt-editor-info .rt-input.name { font-weight: 800; }
.rt-editor-sub { display: grid; grid-template-columns: 1fr 1.4fr; gap: 5px; }
.rt-editor-amount { display: flex; align-items: center; gap: 4px; flex-shrink: 0; padding-top: 1px; }
.rt-editor-amount span { color: var(--rt-muted); font-weight: 800; font-size: 11px; }
.rt-editor-amount .rt-input { width: 95px; height: 32px; text-align: right; font-size: 11.5px; padding: 0 7px; font-weight: 800; }
.rt-editor-actions { display: flex; align-items: center; gap: 3px; flex-shrink: 0; padding-top: 1px; }
.rt-mini-btn { width: 27px; height: 27px; border-radius: 6px; border: 1px solid var(--rt-border); background: var(--rt-card); color: var(--rt-muted); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; }
.rt-mini-btn:hover { background: var(--rt-soft); color: var(--rt-text); }
.rt-mini-btn.danger { color: var(--rt-red); }
.rt-mini-btn.danger:hover { background: var(--rt-red-soft); }

/* Seguimiento */
.rt-track-route-meta { font-size: 11.5px; color: var(--rt-muted); margin-top: 3px; }
.rt-track-item { border: 1px solid var(--rt-border); border-radius: 11px; padding: 12px 14px; margin-bottom: 10px; background: var(--rt-card); }
.rt-track-item:last-child { margin-bottom: 0; }
.rt-track-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.rt-track-head { display: flex; align-items: flex-start; gap: 9px; min-width: 0; }
.rt-track-num { width: 21px; height: 21px; border-radius: 5px; background: #1e293b; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; flex-shrink: 0; margin-top: 1px; }
body.dark-mode .rt-wrap .rt-track-num, html.dark-mode .rt-wrap .rt-track-num { background: #e2e8f0; color: #0f172a; }
.rt-track-name { font-weight: 900; color: var(--rt-text); font-size: 12.5px; line-height: 1.25; }
.rt-track-dir { color: var(--rt-muted); font-size: 11px; margin-top: 3px; line-height: 1.3; }
.rt-track-note { color: var(--rt-blue); font-size: 11px; font-weight: 700; margin-top: 3px; }
.rt-pill { display: inline-flex; align-items: center; padding: 4px 9px; border-radius: 6px; font-size: 10.5px; font-weight: 800; white-space: nowrap; border: 1px solid transparent; }
.rt-pill-pendiente { background: var(--rt-soft); color: var(--rt-muted); border-color: var(--rt-border); }
.rt-pill-entregado { background: var(--rt-purple-soft); color: var(--rt-purple); border-color: rgba(124, 58, 237, .18); }
.rt-pill-cobrado { background: var(--rt-green-soft); color: var(--rt-green); border-color: rgba(5, 150, 105, .20); }
.rt-pill-reprogramado { background: var(--rt-amber-soft); color: var(--rt-amber); border-color: rgba(180, 83, 9, .18); }
.rt-track-mid { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; padding: 10px 0 8px 30px; margin-top: 7px; border-top: 1px solid var(--rt-border-soft); font-size: 11.5px; color: var(--rt-muted); }
.rt-track-mid strong { color: var(--rt-text); }
.rt-cobrado-wrap { display: inline-flex; align-items: center; gap: 6px; }
.rt-cobrado-wrap input { width: 94px; height: 31px; border: 1px solid var(--rt-border); border-radius: 7px; background: var(--rt-card); color: var(--rt-text); text-align: right; font-weight: 800; font-size: 11.5px; outline: none; padding: 0 7px; }
.rt-cobrado-wrap input:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59, 130, 246, .12); }
.rt-track-btns { display: flex; gap: 5px; flex-wrap: wrap; padding-left: 30px; }
.rt-status-btn { padding: 5px 9px; border-radius: 6px; border: 1px solid var(--rt-border); background: var(--rt-card); color: var(--rt-muted); font-size: 10.5px; font-weight: 800; cursor: pointer; }
.rt-status-btn:hover { background: var(--rt-soft); color: var(--rt-text); }
.rt-status-btn.active[data-estado="pendiente"] { background: #1e293b; border-color: #1e293b; color: #fff; }
.rt-status-btn.active[data-estado="entregado"] { background: var(--rt-purple); border-color: var(--rt-purple); color: #fff; }
.rt-status-btn.active[data-estado="cobrado"] { background: var(--rt-green); border-color: var(--rt-green); color: #fff; }
.rt-status-btn.active[data-estado="reprogramado"] { background: var(--rt-amber); border-color: var(--rt-amber); color: #fff; }
body.dark-mode .rt-wrap .rt-status-btn.active[data-estado="pendiente"], html.dark-mode .rt-wrap .rt-status-btn.active[data-estado="pendiente"] { background: #e2e8f0; border-color: #e2e8f0; color: #0f172a; }
.rt-track-empty { text-align: center; padding: 30px 16px; color: var(--rt-muted-2); }

/* Hoja de ruta */
.rt-hoja-body { background: #eef2f7; padding: 18px; }
body.dark-mode .rt-wrap .rt-hoja-body, html.dark-mode .rt-wrap .rt-hoja-body { background: #111622; }
.rt-hoja-paper { background: #fff; color: #0f172a; border: 1px solid #e2e8f0; border-radius: 4px; padding: 26px 30px 22px; max-width: 880px; margin: 0 auto; font-family: 'Nunito', system-ui, sans-serif; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); }
.rt-hoja-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; padding-bottom: 14px; border-bottom: 1px solid #e5e9f2; }
.rt-hoja-company { font-size: 11px; font-weight: 900; letter-spacing: .06em; color: #2563eb; text-transform: uppercase; margin-bottom: 4px; }
.rt-hoja-title { font-size: 20px; font-weight: 900; color: #0f172a; margin: 0 0 4px; }
.rt-hoja-meta { color: #64748b; font-size: 11px; margin-top: 2px; }
.rt-hoja-brand { border: 1px solid #cbd5e1; border-radius: 7px; padding: 10px 16px; display: flex; align-items: center; gap: 10px; white-space: nowrap; }
.rt-hoja-logo { width: 32px; height: 32px; border-radius: 7px; background: #2563eb; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px; }
.rt-hoja-brand-name { font-size: 12px; font-weight: 900; color: #0f172a; letter-spacing: .02em; }
.rt-hoja-brand-sub { font-size: 9px; font-weight: 700; color: #64748b; letter-spacing: .05em; }
.rt-hoja-info { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; background: #f8fafc; border: 1px solid #e5e9f2; border-radius: 8px; padding: 12px 16px; margin: 14px 0; }
.rt-hoja-info-lbl { font-size: 10px; font-weight: 800; color: #64748b; margin-bottom: 4px; }
.rt-hoja-info-val { font-size: 11.5px; font-weight: 800; color: #0f172a; }
.rt-hoja-info-val.green { color: #059669; }
.rt-hoja-table { width: 100%; border-collapse: collapse; font-size: 11px; margin-top: 10px; }
.rt-hoja-table th { background: #f1f5f9; color: #475569; font-size: 9.5px; font-weight: 900; text-transform: uppercase; padding: 8px 10px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.rt-hoja-table td { padding: 10px 10px; border-bottom: 1px solid #eef2f7; vertical-align: top; color: #0f172a; }
.rt-hoja-table .num { color: #64748b; font-weight: 800; }
.rt-hoja-client { font-weight: 800; font-size: 11.5px; }
.rt-hoja-address { color: #64748b; font-size: 10px; margin-top: 2px; }
.rt-hoja-sign { display: inline-block; width: 120px; border-bottom: 1px solid #64748b; height: 16px; }
.rt-hoja-foot { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-top: 20px; padding-top: 12px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 10px; flex-wrap: wrap; }
.rt-hoja-foot-line { display: inline-block; width: 210px; border-bottom: 1px dashed #94a3b8; height: 14px; vertical-align: bottom; }
.rt-toast { position: fixed; right: 20px; bottom: 20px; z-index: 10050; background: #059669; color: #fff; padding: 11px 16px; border-radius: 10px; font-size: 12.5px; font-weight: 800; box-shadow: 0 12px 28px rgba(0, 0, 0, .25); opacity: 0; transform: translateY(8px); transition: opacity .2s, transform .2s; pointer-events: none; max-width: 380px; }
.rt-toast.show { opacity: 1; transform: translateY(0); }
.rt-toast.error { background: #b91c1c; }
#rt-loading { position: fixed; inset: 0; z-index: 10040; background: rgba(15, 23, 42, .25); display: none; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 13px; }
#rt-loading.show { display: flex; }
</style>

<div class="rt-wrap">
  <div class="rt-head">
    <div>
      <a href="{{ route('dashboard') }}" class="rt-back"><i class="fa-solid fa-arrow-left"></i> Volver al Panel</a>
      <div class="rt-title-row">
        <span class="rt-title-icon"><i class="fa-solid fa-route"></i></span>
        <div>
          <h1 class="rt-title">Administrar Rutas de Reparto</h1>
          <p class="rt-sub">Organiza zonas de cobertura, asigna responsables y vehículos, ordena paradas de clientes e imprime hojas de ruta.</p>
        </div>
      </div>
    </div>
    <div class="rt-head-actions">
      <a href="{{ route('rutas.exportar', request()->query()) }}" class="rt-btn rt-btn-outline"><i class="fa-solid fa-download"></i> Exportar CSV</a>
      <a href="{{ route('rutas.pdf', request()->query()) }}" target="_blank" class="rt-btn rt-btn-outline"><i class="fa-solid fa-file-pdf"></i> Exportar PDF</a>
      <button type="button" class="rt-btn rt-btn-outline" onclick="abrirPickerHoja()"><i class="fa-solid fa-print"></i> Hoja de Ruta</button>
      <button type="button" class="rt-btn rt-btn-primary" onclick="abrirModalRuta()"><i class="fa-solid fa-plus"></i> Agregar Ruta</button>
    </div>
  </div>

  <div class="rt-kpis">
    <div class="rt-kpi">
      <div class="rt-kpi-lbl">Rutas Operativas</div>
      <div class="rt-kpi-main">{{ $kpis['operativas'] }} <small>de {{ $kpis['total'] }} registradas</small></div>
    </div>
    <div class="rt-kpi">
      <div class="rt-kpi-lbl">En Recorrido Hoy</div>
      <div class="rt-kpi-main blue">{{ $kpis['en_ruta'] }} <small>unidades en tránsito</small></div>
    </div>
    <div class="rt-kpi">
      <div class="rt-kpi-lbl">Paradas / Clientes</div>
      <div class="rt-kpi-main">{{ $kpis['paradas'] }} <small class="rt-kpi-sub amber">{{ $kpis['pendientes'] }} pendientes</small></div>
    </div>
    <div class="rt-kpi">
      <div class="rt-kpi-lbl">Programado / Recaudado</div>
      <div class="rt-kpi-main green">{{ $simbolo }}{{ number_format($kpis['programado'], 2) }} <small>({{ $simbolo }}{{ number_format($kpis['recaudado'], 2) }} cobrado)</small></div>
    </div>
  </div>

  <div class="rt-filter-card">
    <form method="GET" action="{{ route('rutas.index') }}" class="rt-filter-form">
      <input type="hidden" name="per_page" value="{{ $perPage }}">
      <select name="sucursal" class="rt-select" onchange="this.form.submit()" aria-label="Sucursal">
        <option value="">Todas las sucursales</option>
        @foreach($sucursales as $suc)
          <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
        @endforeach
      </select>
      <select name="responsable" class="rt-select" onchange="this.form.submit()" aria-label="Responsable">
        <option value="">Todos los responsables</option>
        @foreach($usuarios as $u)
          <option value="{{ $u->id }}" {{ (string) request('responsable') === (string) $u->id ? 'selected' : '' }}>{{ $u->nombre }}</option>
        @endforeach
      </select>
      <div class="rt-chips">
        <a href="{{ route('rutas.index', array_filter($queryBase + ['sucursal' => request('sucursal'), 'responsable' => request('responsable')], fn($v) => $v !== null && $v !== '')) }}" class="rt-chip {{ !request('estado') ? 'active' : '' }}">Todas</a>
        <a href="{{ route('rutas.index', array_merge($queryBase, ['estado' => 'activas'])) }}" class="rt-chip {{ request('estado') === 'activas' ? 'active' : '' }}">Activas</a>
        <a href="{{ route('rutas.index', array_merge($queryBase, ['estado' => 'en_ruta'])) }}" class="rt-chip {{ request('estado') === 'en_ruta' ? 'active' : '' }}">En Ruta</a>
        <a href="{{ route('rutas.index', array_merge($queryBase, ['estado' => 'liquidada'])) }}" class="rt-chip {{ request('estado') === 'liquidada' ? 'active' : '' }}">Liquidadas</a>
        <a href="{{ route('rutas.index', array_merge($queryBase, ['estado' => 'pausada'])) }}" class="rt-chip {{ request('estado') === 'pausada' ? 'active' : '' }}">Pausadas</a>
      </div>
      <div class="rt-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" name="q" value="{{ request('q') }}" class="rt-input" placeholder="Buscar ruta, zona, placa o chofer...">
      </div>
    </form>
  </div>

  <div class="rt-card">
    <div class="rt-table-wrap">
      <table class="rt-table">
        <thead>
          <tr>
            <th style="width:195px">Código / Ruta</th>
            <th style="width:190px">Sucursal y Cobertura</th>
            <th style="width:205px">Responsable / Unidad</th>
            <th style="width:188px">Días</th>
            <th style="width:140px">Paradas / Por Cobrar</th>
            <th style="width:105px">Estado</th>
            <th style="text-align:right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rutas as $r)
            @php
              $totalEsperado = $r->total_esperado;
              $totalCobrado = $r->total_cobrado;
              $dias = $r->dias_array;
              $badgeClass = $estadoClass[$r->estado] ?? 'liquidada';
            @endphp
            <tr data-ruta-row="{{ $r->id }}">
              <td>
                <button type="button" class="rt-code" onclick="abrirModalRuta({{ $r->id }})">{{ $r->codigo }}</button>
                <div class="rt-route-name" style="margin-top:4px">{{ $r->nombre }}</div>
                <div class="rt-desc" title="{{ $r->descripcion }}">{{ $r->descripcion ?: 'Sin descripción / referencias' }}</div>
              </td>
              <td>
                <div class="rt-line"><i class="fa-solid fa-building"></i><span class="rt-strong">{{ $r->sucursal ?: '—' }}</span></div>
                <div class="rt-line"><i class="fa-solid fa-location-dot"></i><span class="rt-muted">{{ $r->zona ?: 'Zona no definida' }}</span></div>
              </td>
              <td>
                <div class="rt-line"><i class="fa-solid fa-user"></i><span class="rt-strong">{{ $r->usuario->nombre ?? 'Sin asignar' }}</span></div>
                <div class="rt-line"><i class="fa-solid fa-truck"></i><span class="rt-muted">{{ $r->vehiculo ?: 'Unidad sin asignar' }}</span></div>
                <div class="rt-line"><i class="fa-regular fa-clock"></i><span class="rt-muted">{{ $r->placa ?: 'Sin placa' }} · Salida {{ $r->hora_salida ? substr($r->hora_salida, 0, 5) : '--:--' }}</span></div>
              </td>
              <td>
                <div class="rt-days">
                  @foreach(['L','M','X','J','V','S','D'] as $d)
                    <span class="rt-day {{ in_array($d, $dias, true) ? 'on' : '' }}">{{ $d }}</span>
                  @endforeach
                </div>
              </td>
              <td>
                <div class="rt-money">{{ $simbolo }}{{ number_format($totalEsperado, 2) }}</div>
                <div class="rt-money-sub {{ $totalCobrado > 0 ? 'done' : '' }}">{{ $simbolo }}{{ number_format($totalCobrado, 2) }} cobrado</div>
                <div class="rt-paradas-meta">{{ $r->paradas_cobradas }}/{{ $r->paradas_count }} paradas · {{ $r->paradas_pendientes }} pend.</div>
              </td>
              <td>
                <span class="rt-badge rt-badge-{{ $badgeClass }}"><i class="fa-solid fa-circle"></i> {{ $r->estado_label }}</span>
              </td>
              <td>
                <div class="rt-actions">
                  <button type="button" class="rt-action-btn" onclick="abrirParadas({{ $r->id }})"><i class="fa-solid fa-list-check"></i> Paradas</button>
                  @if($r->estado !== 'liquidada')
                    <button type="button" class="rt-action-btn primary" onclick="abrirParadas({{ $r->id }})"><i class="fa-solid fa-dollar-sign"></i> Cobrar</button>
                  @endif
                  <button type="button" class="rt-action-btn icon" title="Hoja de ruta" onclick="abrirHoja({{ $r->id }})"><i class="fa-solid fa-print"></i></button>
                  <button type="button" class="rt-action-btn icon" title="Editar ruta" onclick="abrirModalRuta({{ $r->id }})"><i class="fa-solid fa-pen"></i></button>
                  <button type="button" class="rt-action-btn icon danger" title="Eliminar ruta" onclick="eliminarRuta({{ $r->id }}, this)"><i class="fa-solid fa-trash-can"></i></button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7">
                <div class="rt-empty">
                  <i class="fa-solid fa-route"></i>
                  No hay rutas registradas con los filtros seleccionados. Crea la primera con <strong>Agregar Ruta</strong>.
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="rt-table-foot">
      <span>
        @if($rutas->total() > 0)
          Mostrando {{ $rutas->firstItem() }} al {{ $rutas->lastItem() }} de {{ $rutas->total() }} rutas
        @else
          Mostrando 0 rutas
        @endif
      </span>
      <div class="rt-pager">
        @if($rutas->onFirstPage())
          <span class="is-disabled">Anterior</span>
        @else
          <a href="{{ $rutas->previousPageUrl() }}">Anterior</a>
        @endif
        <span>{{ $rutas->currentPage() }} / {{ max(1, $rutas->lastPage()) }}</span>
        @if($rutas->hasMorePages())
          <a href="{{ $rutas->nextPageUrl() }}">Siguiente</a>
        @else
          <span class="is-disabled">Siguiente</span>
        @endif
      </div>
    </div>
  </div>

{{-- MODAL AGREGAR / EDITAR RUTA --}}
<div id="modalRuta" class="rt-modal-backdrop" onclick="if(event.target===this)cerrarModalRuta()">
  <div class="rt-modal" role="dialog" aria-modal="true" aria-labelledby="rtModalTitle">
    <div class="rt-modal-head">
      <div class="rt-modal-head-left">
        <span class="rt-modal-ico"><i class="fa-solid fa-route"></i></span>
        <div>
          <h3 id="rtModalTitle">Agregar Ruta</h3>
          <p id="rtModalSub">Define cobertura, responsable, días de visita y paradas de clientes.</p>
        </div>
      </div>
      <button type="button" class="rt-modal-close" onclick="cerrarModalRuta()" aria-label="Cerrar">&times;</button>
    </div>
    <form id="formRuta" novalidate>
      <div class="rt-modal-body">
        <div id="rtFormError" style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:8px;background:var(--rt-red-soft);color:var(--rt-red);font-size:12px;font-weight:700;"></div>

        <div class="rt-section">
          <div class="rt-section-title">1. Información General y Cobertura</div>
          <div class="rt-grid-3">
            <div class="rt-field">
              <label class="rt-label" for="rCodigo">Código</label>
              <input type="text" id="rCodigo" class="rt-input" readonly value="{{ $siguienteCodigo }}">
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rNombre">Nombre de la Ruta <span class="rt-req">*</span></label>
              <input type="text" id="rNombre" class="rt-input" maxlength="150" placeholder="Ej: Zona Escalón · Antiguo Cuscatlán">
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rSucursal">Sucursal de Salida <span class="rt-req">*</span></label>
              <select id="rSucursal" class="rt-select">
                <option value="">Seleccionar...</option>
                @foreach($sucursales as $suc)
                  <option value="{{ $suc }}">{{ $suc }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="rt-grid-2">
            <div class="rt-field">
              <label class="rt-label" for="rZona">Zona / Municipios de Cobertura</label>
              <input type="text" id="rZona" class="rt-input" maxlength="200" placeholder="Ej: San Salvador Centro, Escalón">
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rEstado">Estado Operativo</label>
              <select id="rEstado" class="rt-select">
                @foreach($estados as $val => $label)
                  <option value="{{ $val }}">{{ $label }}{{ $val === 'activa' ? ' (Lista para despacho)' : ($val === 'en_ruta' ? ' (En tránsito)' : '') }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="rt-field">
            <label class="rt-label" for="rDescripcion">Descripción / Referencias de Ruta <span class="rt-req">*</span></label>
            <textarea id="rDescripcion" class="rt-input" maxlength="2000" placeholder="Detalle de cobertura, puntos de entrega o instrucciones especiales..."></textarea>
          </div>
        </div>

        <div class="rt-section">
          <div class="rt-section-title">2. Responsable, Unidad y Frecuencia</div>
          <div class="rt-grid-3">
            <div class="rt-field">
              <label class="rt-label" for="rUsuario">Vendedor / Motorista <span class="rt-req">*</span></label>
              <select id="rUsuario" class="rt-select">
                <option value="">Seleccionar...</option>
                @foreach($usuarios as $u)
                  <option value="{{ $u->id }}">{{ $u->nombre }}</option>
                @endforeach
              </select>
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rVehiculo">Vehículo / Placa</label>
              <div class="rt-veh-placa">
                <input type="text" id="rPlaca" class="rt-input" maxlength="40" placeholder="P-482-910">
                <input type="text" id="rVehiculo" class="rt-input" maxlength="100" placeholder="Panel Hílux">
              </div>
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rHora">Hora Salida</label>
              <input type="time" id="rHora" class="rt-input" value="08:00">
            </div>
          </div>
          <div class="rt-grid-2">
            <div class="rt-field">
              <label class="rt-label">Días de Operación <span class="rt-req">*</span></label>
              <div class="rt-day-picker" id="rDias">
                @foreach(['L' => 'Lun', 'M' => 'Mar', 'X' => 'Mié', 'J' => 'Jue', 'V' => 'Vie', 'S' => 'Sáb', 'D' => 'Dom'] as $d => $lbl)
                  <button type="button" class="rt-day-toggle" data-dia="{{ $d }}" onclick="toggleDia(this)">{{ $lbl }}</button>
                @endforeach
              </div>
            </div>
            <div class="rt-field">
              <label class="rt-label" for="rMeta">Meta Estimada ($)</label>
              <input type="number" id="rMeta" class="rt-input" min="0" step="0.01" placeholder="1500.00">
            </div>
          </div>
        </div>

        <div class="rt-section">
          <div class="rt-paradas-header">
            <div class="rt-section-title">3. Clientes y Orden de Paradas (<span id="rParadasCount">0</span>)</div>
            <div class="rt-add-stop">
              <select id="rClienteSelect" class="rt-select">
                <option value="">Seleccionar cliente...</option>
              </select>
              <button type="button" class="rt-btn rt-btn-outline rt-btn-sm" onclick="agregarParadaEditor()"><i class="fa-solid fa-plus"></i> Agregar Parada</button>
            </div>
          </div>
          <div id="rParadasEditor" class="rt-editor-list"></div>
        </div>
      </div>
      <div class="rt-modal-foot">
        <button type="button" class="rt-btn rt-btn-outline" onclick="cerrarModalRuta()">Cerrar</button>
        <button type="submit" class="rt-btn rt-btn-primary" id="btnGuardarRuta"><i class="fa-solid fa-circle-check"></i> Guardar</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL PARADAS Y SEGUIMIENTO --}}
<div id="modalParadas" class="rt-modal-backdrop" onclick="if(event.target===this)cerrarModalParadas()">
  <div class="rt-modal rt-modal-lg" role="dialog" aria-modal="true">
    <div class="rt-modal-head">
      <div class="rt-modal-head-left">
        <span class="rt-modal-ico"><i class="fa-solid fa-list-check"></i></span>
        <div>
          <h3>Paradas y Seguimiento — <span id="trkTitle"></span></h3>
          <div class="rt-track-route-meta" id="trkMeta"></div>
        </div>
      </div>
      <button type="button" class="rt-modal-close" onclick="cerrarModalParadas()" aria-label="Cerrar">&times;</button>
    </div>
    <div class="rt-modal-body" id="trkList"></div>
    <div class="rt-modal-foot between">
      <button type="button" class="rt-btn rt-btn-outline" onclick="imprimirDesdeTracking()"><i class="fa-solid fa-print"></i> Imprimir Hoja de Ruta</button>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="rt-btn rt-btn-outline" onclick="cerrarModalParadas()">Cerrar</button>
        <button type="button" class="rt-btn rt-btn-green" id="btnLiquidar" onclick="liquidarRuta()"><i class="fa-solid fa-circle-check"></i> Liquidar Ruta</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOJA DE RUTA --}}
<div id="modalHoja" class="rt-modal-backdrop" onclick="if(event.target===this)cerrarModalHoja()">
  <div class="rt-modal rt-modal-lg" role="dialog" aria-modal="true">
    <div class="rt-modal-head">
      <div class="rt-modal-head-left">
        <div>
          <h3>Hoja de Ruta y Manifiesto de Entrega — <span id="hojaTitle"></span></h3>
        </div>
      </div>
      <button type="button" class="rt-modal-close" onclick="cerrarModalHoja()" aria-label="Cerrar">&times;</button>
    </div>
    <div class="rt-modal-body rt-hoja-body">
      <div id="hojaPaper" class="rt-hoja-paper"></div>
    </div>
    <div class="rt-modal-foot">
      <button type="button" class="rt-btn rt-btn-outline" onclick="cerrarModalHoja()">Cerrar</button>
      <button type="button" class="rt-btn rt-btn-primary" onclick="imprimirHoja()"><i class="fa-solid fa-print"></i> Imprimir / Guardar PDF</button>
    </div>
  </div>
</div>

{{-- MODAL PICKER HOJA --}}
<div id="modalPickerHoja" class="rt-modal-backdrop" onclick="if(event.target===this)cerrarPickerHoja()">
  <div class="rt-modal rt-modal-sm" role="dialog" aria-modal="true">
    <div class="rt-modal-head">
      <div class="rt-modal-head-left">
        <span class="rt-modal-ico"><i class="fa-solid fa-print"></i></span>
        <div><h3>Seleccionar Ruta</h3><p>Elige la ruta para generar su hoja de ruta imprimible.</p></div>
      </div>
      <button type="button" class="rt-modal-close" onclick="cerrarPickerHoja()">&times;</button>
    </div>
    <div class="rt-modal-body">
      <div class="rt-field">
        <label class="rt-label" for="pickerHojaSelect">Ruta</label>
        <select id="pickerHojaSelect" class="rt-select" style="width:100%"></select>
      </div>
    </div>
    <div class="rt-modal-foot">
      <button type="button" class="rt-btn rt-btn-outline" onclick="cerrarPickerHoja()">Cerrar</button>
      <button type="button" class="rt-btn rt-btn-primary" onclick="verHojaDesdePicker()"><i class="fa-solid fa-eye"></i> Ver Hoja de Ruta</button>
    </div>
  </div>
</div>

<div id="rt-loading"><i class="fa-solid fa-spinner fa-spin" style="margin-right:8px"></i> Procesando...</div>
<div id="rtToast" class="rt-toast"></div>
</div>{{-- /.rt-wrap --}}

<script type="application/json" id="rutasData">@json($rutasData)</script>
<script type="application/json" id="clientesData">@json($clientesData)</script>
<script>
(function () {
  const RUTAS = JSON.parse(document.getElementById('rutasData').textContent || '[]');
  const CLIENTES = JSON.parse(document.getElementById('clientesData').textContent || '[]');
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const SIMBOLO = @json($simbolo);
  const EMPRESA = @json($empresa);
  const BASE_RUTAS = @json(url('/clientes/rutas'));
  const SIGUIENTE_CODIGO = @json($siguienteCodigo);
  const DIAS_LABEL = { L: 'Lun', M: 'Mar', X: 'Mié', J: 'Jue', V: 'Vie', S: 'Sáb', D: 'Dom' };
  const ESTADO_LABEL = { pendiente: 'Pendiente', entregado: 'Entregado', cobrado: 'Cobrado', reprogramado: 'Reprogramar' };
  const ESTADOS_RUTA_LABEL = { activa: 'Activa', en_ruta: 'En Ruta', liquidada: 'Liquidada', pausada: 'Pausada' };

  let editandoId = null;
  let paradasEditor = [];
  let rutaActualTracking = null;
  let rutaActualHoja = null;
  let necesitaReload = false;

  function money(n) { return SIMBOLO + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function esc(str) { return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;'); }
  function showToast(msg, isError) {
    const t = document.getElementById('rtToast');
    t.textContent = msg;
    t.className = 'rt-toast show' + (isError ? ' error' : '');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.className = 'rt-toast'; }, 2800);
  }
  function setLoading(on) {
    document.getElementById('rt-loading').classList.toggle('show', !!on);
  }
  function findRuta(id) { return RUTAS.find(r => Number(r.id) === Number(id)) || null; }
  function rutaById(id) { return findRuta(id); }

  // ── Modal Agregar / Editar Ruta ────────────────────────────────
  const modalRuta = document.getElementById('modalRuta');
  const modalParadas = document.getElementById('modalParadas');
  const modalHoja = document.getElementById('modalHoja');
  const modalPickerHoja = document.getElementById('modalPickerHoja');
  const clienteSelect = document.getElementById('rClienteSelect');

  function poblarClientesSelect() {
    clienteSelect.innerHTML = '<option value="">Seleccionar cliente...</option>' + CLIENTES.map(c => {
      return '<option value="' + c.id + '">' + esc(c.nombre) + '</option>';
    }).join('');
  }
  function mostrarErrorForm(msg) {
    const box = document.getElementById('rtFormError');
    if (!msg) { box.style.display = 'none'; box.textContent = ''; return; }
    box.textContent = msg;
    box.style.display = 'block';
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  window.abrirModalRuta = function (id) {
    mostrarErrorForm('');
    editandoId = id ? Number(id) : null;
    const r = id ? findRuta(id) : null;
    if (id && !r) { showToast('No se encontró la ruta.', true); return; }

    document.getElementById('rtModalTitle').textContent = r ? ('Editar Ruta · ' + (r.codigo || '')) : 'Agregar Ruta';
    document.getElementById('rtModalSub').textContent = r
      ? 'Define cobertura, responsable, días de visita y paradas de clientes.'
      : 'Define cobertura, responsable, días de visita y paradas de clientes.';

    document.getElementById('rCodigo').value = r ? (r.codigo || '') : SIGUIENTE_CODIGO;
    document.getElementById('rNombre').value = r ? (r.nombre || '') : '';
    document.getElementById('rSucursal').value = r ? (r.sucursal || '') : '';
    document.getElementById('rZona').value = r ? (r.zona || '') : '';
    document.getElementById('rEstado').value = r ? (r.estado || 'activa') : 'activa';
    document.getElementById('rDescripcion').value = r ? (r.descripcion || '') : '';
    document.getElementById('rUsuario').value = r ? (r.usuario_id || '') : '';
    document.getElementById('rVehiculo').value = r ? (r.vehiculo || '') : '';
    document.getElementById('rPlaca').value = r ? (r.placa || '') : '';
    document.getElementById('rHora').value = r ? (r.hora_salida || '08:00') : '08:00';
    document.getElementById('rMeta').value = r && Number(r.meta_estimada) ? Number(r.meta_estimada).toFixed(2) : '';

    document.querySelectorAll('#rDias .rt-day-toggle').forEach(btn => {
      btn.classList.toggle('active', !!(r && Array.isArray(r.dias) && r.dias.includes(btn.dataset.dia)));
    });

    paradasEditor = r && Array.isArray(r.paradas)
      ? r.paradas.map(p => ({
          id: p.id,
          cliente_id: p.cliente_id || '',
          nombre_cliente: p.nombre_cliente || '',
          direccion: p.direccion || '',
          telefono: p.telefono || '',
          nota: p.nota || '',
          monto_esperado: Number(p.monto_esperado || 0),
          monto_cobrado: Number(p.monto_cobrado || 0),
          estado: p.estado || 'pendiente'
        }))
      : [];

    renderEditorParadas();
    modalRuta.style.display = 'flex';
    setTimeout(() => document.getElementById('rNombre').focus(), 80);
  };

  window.cerrarModalRuta = function () {
    modalRuta.style.display = 'none';
    mostrarErrorForm('');
  };

  window.toggleDia = function (btn) {
    btn.classList.toggle('active');
  };

  function renderEditorParadas() {
    const cont = document.getElementById('rParadasEditor');
    document.getElementById('rParadasCount').textContent = paradasEditor.length;

    if (!paradasEditor.length) {
      cont.innerHTML = '<div class="rt-editor-empty">Sin clientes asignados aún. Selecciona un cliente arriba para armar la secuencia de entrega.</div>';
      return;
    }

    cont.innerHTML = paradasEditor.map((p, idx) => `
      <div class="rt-editor-item" data-idx="${idx}">
        <div class="rt-editor-num">${idx + 1}</div>
        <div class="rt-editor-info">
          <input type="text" class="rt-input name" placeholder="Nombre del cliente" value="${esc(p.nombre_cliente)}" oninput="editarParadaCampo(${idx}, 'nombre_cliente', this.value)">
          <input type="text" class="rt-input" placeholder="Dirección / referencia" value="${esc(p.direccion)}" oninput="editarParadaCampo(${idx}, 'direccion', this.value)">
          <div class="rt-editor-sub">
            <input type="text" class="rt-input" placeholder="Teléfono" value="${esc(p.telefono)}" oninput="editarParadaCampo(${idx}, 'telefono', this.value)">
            <input type="text" class="rt-input" placeholder="Nota / instrucción" value="${esc(p.nota)}" oninput="editarParadaCampo(${idx}, 'nota', this.value)">
          </div>
        </div>
        <div class="rt-editor-amount">
          <span>${SIMBOLO}</span>
          <input type="number" class="rt-input" min="0" step="0.01" value="${Number(p.monto_esperado || 0).toFixed(2)}" oninput="editarParadaCampo(${idx}, 'monto_esperado', this.value)">
        </div>
        <div class="rt-editor-actions">
          <button type="button" class="rt-mini-btn" title="Subir" onclick="moverParada(${idx}, -1)" ${idx === 0 ? 'disabled' : ''}><i class="fa-solid fa-arrow-up"></i></button>
          <button type="button" class="rt-mini-btn" title="Bajar" onclick="moverParada(${idx}, 1)" ${idx === paradasEditor.length - 1 ? 'disabled' : ''}><i class="fa-solid fa-arrow-down"></i></button>
          <button type="button" class="rt-mini-btn danger" title="Quitar" onclick="quitarParadaEditor(${idx})"><i class="fa-solid fa-trash-can"></i></button>
        </div>
      </div>
    `).join('');
  }

  window.editarParadaCampo = function (idx, campo, valor) {
    if (!paradasEditor[idx]) return;
    paradasEditor[idx][campo] = (campo === 'monto_esperado') ? Math.max(0, parseFloat(valor || '0') || 0) : valor;
  };

  window.moverParada = function (idx, dir) {
    const nuevo = idx + dir;
    if (nuevo < 0 || nuevo >= paradasEditor.length) return;
    const tmp = paradasEditor[idx];
    paradasEditor[idx] = paradasEditor[nuevo];
    paradasEditor[nuevo] = tmp;
    renderEditorParadas();
  };

  window.quitarParadaEditor = function (idx) {
    paradasEditor.splice(idx, 1);
    renderEditorParadas();
  };

  window.agregarParadaEditor = function () {
    const id = Number(clienteSelect.value || 0);
    if (!id) { mostrarErrorForm('Selecciona un cliente para agregar la parada.'); return; }
    const c = CLIENTES.find(x => Number(x.id) === id);
    if (!c) return;
    if (paradasEditor.some(p => Number(p.cliente_id) === id)) {
      mostrarErrorForm('Ese cliente ya está agregado en las paradas de esta ruta.');
      return;
    }
    mostrarErrorForm('');
    paradasEditor.push({
      id: null,
      cliente_id: c.id,
      nombre_cliente: c.nombre || '',
      direccion: c.direccion || [c.municipio, c.departamento].filter(Boolean).join(', '),
      telefono: c.telefono || '',
      nota: '',
      monto_esperado: 0,
      monto_cobrado: 0,
      estado: 'pendiente'
    });
    clienteSelect.value = '';
    renderEditorParadas();
  };

  document.getElementById('formRuta').addEventListener('submit', async function (e) {
    e.preventDefault();
    mostrarErrorForm('');

    const nombre = document.getElementById('rNombre').value.trim();
    const sucursal = document.getElementById('rSucursal').value;
    const descripcion = document.getElementById('rDescripcion').value.trim();
    const usuarioId = document.getElementById('rUsuario').value;
    const estado = document.getElementById('rEstado').value;
    const dias = Array.from(document.querySelectorAll('#rDias .rt-day-toggle.active')).map(b => b.dataset.dia);

    if (!nombre) { mostrarErrorForm('El nombre de la ruta es obligatorio.'); document.getElementById('rNombre').focus(); return; }
    if (!sucursal) { mostrarErrorForm('Selecciona la sucursal de salida.'); document.getElementById('rSucursal').focus(); return; }
    if (!descripcion) { mostrarErrorForm('La descripción / referencias de la ruta es obligatoria.'); document.getElementById('rDescripcion').focus(); return; }
    if (!usuarioId) { mostrarErrorForm('Selecciona un vendedor o motorista.'); document.getElementById('rUsuario').focus(); return; }
    if (!dias.length) { mostrarErrorForm('Selecciona al menos un día de operación.'); return; }

    const paradas = paradasEditor.map(p => ({
      id: p.id || null,
      cliente_id: p.cliente_id || null,
      nombre_cliente: (p.nombre_cliente || '').trim(),
      direccion: (p.direccion || '').trim(),
      telefono: (p.telefono || '').trim(),
      nota: (p.nota || '').trim(),
      monto_esperado: Number(p.monto_esperado || 0),
      monto_cobrado: Number(p.monto_cobrado || 0),
      estado: p.estado || 'pendiente'
    }));

    const payload = {
      codigo: document.getElementById('rCodigo').value.trim(),
      nombre,
      sucursal,
      zona: document.getElementById('rZona').value.trim(),
      estado,
      descripcion,
      usuario_id: Number(usuarioId),
      vehiculo: document.getElementById('rVehiculo').value.trim(),
      placa: document.getElementById('rPlaca').value.trim(),
      hora_salida: document.getElementById('rHora').value || null,
      dias,
      meta_estimada: Number(document.getElementById('rMeta').value || 0),
      paradas
    };

    const btn = document.getElementById('btnGuardarRuta');
    btn.disabled = true;
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
      const url = editandoId ? (BASE_RUTAS + '/' + editandoId) : BASE_RUTAS;
      const method = editandoId ? 'PUT' : 'POST';
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(Object.assign({ _method: method, _token: CSRF }, payload))
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        const msg = data.message || data.error || (data.errors ? Object.values(data.errors).flat().join(' ') : 'No se pudo guardar la ruta.');
        mostrarErrorForm(msg);
        btn.disabled = false;
        btn.innerHTML = original;
        return;
      }
      cerrarModalRuta();
      showToast(data.message || 'Ruta guardada correctamente.');
      setTimeout(() => window.location.reload(), 450);
    } catch (err) {
      mostrarErrorForm('Ocurrió un error de conexión al guardar la ruta.');
      btn.disabled = false;
      btn.innerHTML = original;
    }
  });

  window.eliminarRuta = async function (id, btnEl) {
    const r = findRuta(id);
    if (!confirm('¿Eliminar la ruta ' + (r ? r.codigo + ' · ' + r.nombre : '#' + id) + '? Se eliminarán también sus paradas.')) return;
    btnEl.disabled = true;
    try {
      const res = await fetch(BASE_RUTAS + '/' + id, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ _method: 'DELETE', _token: CSRF })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        showToast(data.message || data.error || 'No se pudo eliminar la ruta.', true);
        btnEl.disabled = false;
        return;
      }
      showToast(data.message || 'Ruta eliminada correctamente.');
      setTimeout(() => window.location.reload(), 400);
    } catch (err) {
      showToast('Error de conexión al eliminar la ruta.', true);
      btnEl.disabled = false;
    }
  };

  // ── Seguimiento de Paradas ─────────────────────────────────────
  function paradaBadge(estado) {
    return '<span class="rt-pill rt-pill-' + esc(estado) + '">' + esc(ESTADO_LABEL[estado] || estado) + '</span>';
  }

  function renderTracking() {
    const r = rutaActualTracking;
    if (!r) return;
    document.getElementById('trkTitle').textContent = (r.codigo || '') + ' · ' + (r.nombre || '');
    document.getElementById('trkMeta').textContent = [
      r.usuario || 'Sin asignar',
      [r.placa, r.vehiculo].filter(Boolean).join(' · '),
      'Salida ' + (r.hora_salida || '--:--')
    ].filter(Boolean).join(' · ');

    const cont = document.getElementById('trkList');
    const paradas = Array.isArray(r.paradas) ? r.paradas : [];
    if (!paradas.length) {
      cont.innerHTML = '<div class="rt-track-empty"><i class="fa-solid fa-location-dot" style="font-size:1.5rem;display:block;margin-bottom:8px;opacity:.35;"></i>Esta ruta aún no tiene paradas registradas.</div>';
    } else {
      cont.innerHTML = paradas.map((p, idx) => {
        const esperado = Number(p.monto_esperado || 0);
        const cobrado = Number(p.monto_cobrado || 0);
        const botones = ['pendiente', 'entregado', 'cobrado', 'reprogramado'].map(est => {
          const label = est === 'reprogramado' ? 'Reprogramar' : ESTADO_LABEL[est];
          return '<button type="button" class="rt-status-btn ' + (p.estado === est ? 'active' : '') + '" data-estado="' + est + '" onclick="cambiarEstadoParada(' + p.id + ', \'' + est + '\')">' + label + '</button>';
        }).join('');
        return `
          <div class="rt-track-item" data-parada="${p.id}">
            <div class="rt-track-top">
              <div class="rt-track-head">
                <span class="rt-track-num">#${idx + 1}</span>
                <div>
                  <div class="rt-track-name">${esc(p.nombre_cliente)}</div>
                  <div class="rt-track-dir">${esc(p.direccion || 'Sin dirección registrada')}${p.telefono ? ' · Tel: ' + esc(p.telefono) : ''}</div>
                  ${p.nota ? '<div class="rt-track-note">Nota: ' + esc(p.nota) + '</div>' : ''}
                </div>
              </div>
              ${paradaBadge(p.estado)}
            </div>
            <div class="rt-track-mid">
              <span>Esperado: <strong>${money(esperado)}</strong></span>
              <label class="rt-cobrado-wrap">Cobrado: <input type="number" min="0" step="0.01" value="${cobrado}" onchange="guardarCobradoParada(${p.id}, this.value)"></label>
            </div>
            <div class="rt-track-btns">${botones}</div>
          </div>
        `;
      }).join('');
    }

    const btnLiq = document.getElementById('btnLiquidar');
    btnLiq.disabled = r.estado === 'liquidada';
    btnLiq.innerHTML = r.estado === 'liquidada'
      ? '<i class="fa-solid fa-lock"></i> Ruta Liquidada'
      : '<i class="fa-solid fa-circle-check"></i> Liquidar Ruta';
  }

  window.abrirParadas = function (id) {
    const r = findRuta(id);
    if (!r) return;
    rutaActualTracking = JSON.parse(JSON.stringify(r));
    renderTracking();
    modalParadas.style.display = 'flex';
  };

  window.cerrarModalParadas = function () {
    modalParadas.style.display = 'none';
    if (necesitaReload) {
      necesitaReload = false;
      window.location.reload();
    }
  };

  async function actualizarParada(paradaId, payload) {
    if (!rutaActualTracking) return;
    try {
      const res = await fetch(BASE_RUTAS + '/' + rutaActualTracking.id + '/paradas/' + paradaId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(Object.assign({ _method: 'PATCH', _token: CSRF }, payload))
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        showToast(data.message || data.error || 'No se pudo actualizar la parada.', true);
        return false;
      }
      if (data.ruta) {
        rutaActualTracking = data.ruta;
        const idx = RUTAS.findIndex(x => Number(x.id) === Number(data.ruta.id));
        if (idx >= 0) RUTAS[idx] = data.ruta;
      }
      necesitaReload = true;
      renderTracking();
      return true;
    } catch (err) {
      showToast('Error de conexión al actualizar la parada.', true);
      return false;
    }
  }

  window.cambiarEstadoParada = function (paradaId, estado) {
    actualizarParada(paradaId, { estado });
  };

  window.guardarCobradoParada = function (paradaId, valor) {
    const monto = Math.max(0, parseFloat(valor || '0') || 0);
    actualizarParada(paradaId, { monto_cobrado: monto });
  };

  window.liquidarRuta = async function () {
    if (!rutaActualTracking) return;
    if (!confirm('¿Liquidar la ruta ' + rutaActualTracking.codigo + '? Se marcará como liquidada.')) return;
    const btn = document.getElementById('btnLiquidar');
    btn.disabled = true;
    try {
      const res = await fetch(BASE_RUTAS + '/' + rutaActualTracking.id + '/liquidar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ _method: 'PATCH', _token: CSRF })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        showToast(data.message || data.error || 'No se pudo liquidar la ruta.', true);
        btn.disabled = false;
        return;
      }
      if (data.ruta) {
        rutaActualTracking = data.ruta;
        const idx = RUTAS.findIndex(x => Number(x.id) === Number(data.ruta.id));
        if (idx >= 0) RUTAS[idx] = data.ruta;
      }
      necesitaReload = true;
      renderTracking();
      showToast(data.message || 'Ruta liquidada correctamente.');
    } catch (err) {
      showToast('Error de conexión al liquidar la ruta.', true);
      btn.disabled = false;
    }
  };

  // ── Hoja de Ruta ───────────────────────────────────────────────
  function buildHojaHtml(r) {
    const paradas = Array.isArray(r.paradas) ? r.paradas : [];
    const total = paradas.reduce((s, p) => s + Number(p.monto_esperado || 0), 0);
    const rows = paradas.length
      ? paradas.map((p, i) => `
          <tr>
            <td class="num">${i + 1}</td>
            <td>
              <div class="rt-hoja-client">${esc(p.nombre_cliente)}</div>
              <div class="rt-hoja-address">${esc(p.direccion || 'Sin dirección')}</div>
            </td>
            <td>${esc(p.telefono || '—')}</td>
            <td style="font-weight:800;white-space:nowrap;">${money(Number(p.monto_esperado || 0))}</td>
            <td><span class="rt-hoja-sign"></span></td>
          </tr>`).join('')
      : '<tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:24px;">Sin paradas registradas.</td></tr>';

    return `
      <div class="rt-hoja-top">
        <div>
          <div class="rt-hoja-company">${esc(EMPRESA)}</div>
          <div class="rt-hoja-title">HOJA DE RUTA · ${esc(r.codigo || '')}</div>
          <div class="rt-hoja-meta">${esc(r.nombre || '')}</div>
          <div class="rt-hoja-meta">Sucursal: ${esc(r.sucursal || '—')}${r.zona ? ' · Zona: ' + esc(r.zona) : ''}</div>
        </div>
        <div class="rt-hoja-brand">
          <div class="rt-hoja-logo">${esc((EMPRESA || 'A').trim().charAt(0).toUpperCase())}</div>
          <div>
            <div class="rt-hoja-brand-name">${esc(EMPRESA.toUpperCase())}</div>
            <div class="rt-hoja-brand-sub">POS &amp; RETAIL</div>
          </div>
        </div>
      </div>
      <div class="rt-hoja-info">
        <div><div class="rt-hoja-info-lbl">Responsable</div><div class="rt-hoja-info-val">${esc(r.usuario || 'Sin asignar')}</div></div>
        <div><div class="rt-hoja-info-lbl">Vehículo / Placa</div><div class="rt-hoja-info-val">${esc([r.placa, r.vehiculo].filter(Boolean).join(' · ') || '—')}</div></div>
        <div><div class="rt-hoja-info-lbl">Hora Salida</div><div class="rt-hoja-info-val">${esc(r.hora_salida || '--:--')}</div></div>
        <div><div class="rt-hoja-info-lbl">Total a Recaudar</div><div class="rt-hoja-info-val green">${money(total)}</div></div>
      </div>
      <table class="rt-hoja-table">
        <thead>
          <tr><th style="width:32px">#</th><th>Cliente / Dirección</th><th style="width:100px">Teléfono</th><th style="width:95px">Por Cobrar</th><th style="width:140px">Firma Recibido</th></tr>
        </thead>
        <tbody>${rows}</tbody>
      </table>
      <div class="rt-hoja-foot">
        <div><i class="fa-regular fa-clock"></i> Actualizado: Hoy · ${esc(r.hora_salida || '--:--')}</div>
        <div>Firma Motorista / Liquidador: <span class="rt-hoja-foot-line"></span></div>
      </div>
    `;
  }

  window.abrirHoja = function (id) {
    const r = findRuta(id);
    if (!r) return;
    rutaActualHoja = r;
    document.getElementById('hojaTitle').textContent = r.codigo || '';
    document.getElementById('hojaPaper').innerHTML = buildHojaHtml(r);
    modalHoja.style.display = 'flex';
  };

  window.cerrarModalHoja = function () { modalHoja.style.display = 'none'; };

  window.imprimirDesdeTracking = function () {
    if (!rutaActualTracking) return;
    const r = findRuta(rutaActualTracking.id) || rutaActualTracking;
    rutaActualHoja = r;
    document.getElementById('hojaTitle').textContent = r.codigo || '';
    document.getElementById('hojaPaper').innerHTML = buildHojaHtml(r);
    modalHoja.style.display = 'flex';
  };

  window.imprimirHoja = function () {
    if (!rutaActualHoja) return;
    const paper = buildHojaHtml(rutaActualHoja);
    const win = window.open('', '_blank', 'width=950,height=760');
    if (!win) { showToast('Permite las ventanas emergentes para imprimir la hoja de ruta.', true); return; }
    const css = `
      body { font-family: 'Nunito', Arial, sans-serif; background: #eef2f7; margin: 0; padding: 24px; color: #0f172a; }
      .rt-hoja-paper { background: #fff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 26px 30px 22px; max-width: 880px; margin: 0 auto; }
      .rt-hoja-top { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; padding-bottom:14px; border-bottom:1px solid #e5e9f2; }
      .rt-hoja-company { font-size:11px; font-weight:900; letter-spacing:.06em; color:#2563eb; text-transform:uppercase; margin-bottom:4px; }
      .rt-hoja-title { font-size:20px; font-weight:900; margin:0 0 4px; }
      .rt-hoja-meta { color:#64748b; font-size:11px; margin-top:2px; }
      .rt-hoja-brand { border:1px solid #cbd5e1; border-radius:7px; padding:10px 16px; display:flex; align-items:center; gap:10px; white-space:nowrap; }
      .rt-hoja-logo { width:32px; height:32px; border-radius:7px; background:#2563eb; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-weight:900; font-size:18px; }
      .rt-hoja-brand-name { font-size:12px; font-weight:900; }
      .rt-hoja-brand-sub { font-size:9px; font-weight:700; color:#64748b; letter-spacing:.05em; }
      .rt-hoja-info { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; background:#f8fafc; border:1px solid #e5e9f2; border-radius:8px; padding:12px 16px; margin:14px 0; }
      .rt-hoja-info-lbl { font-size:10px; font-weight:800; color:#64748b; margin-bottom:4px; }
      .rt-hoja-info-val { font-size:11.5px; font-weight:800; }
      .rt-hoja-info-val.green { color:#059669; }
      .rt-hoja-table { width:100%; border-collapse:collapse; font-size:11px; margin-top:10px; }
      .rt-hoja-table th { background:#f1f5f9; color:#475569; font-size:9.5px; font-weight:900; text-transform:uppercase; padding:8px 10px; text-align:left; border-bottom:1px solid #e2e8f0; }
      .rt-hoja-table td { padding:10px; border-bottom:1px solid #eef2f7; vertical-align:top; }
      .rt-hoja-table .num { color:#64748b; font-weight:800; }
      .rt-hoja-client { font-weight:800; font-size:11.5px; }
      .rt-hoja-address { color:#64748b; font-size:10px; margin-top:2px; }
      .rt-hoja-sign { display:inline-block; width:120px; border-bottom:1px solid #64748b; height:16px; }
      .rt-hoja-foot { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-top:20px; padding-top:12px; border-top:1px solid #e2e8f0; color:#64748b; font-size:10px; flex-wrap:wrap; }
      .rt-hoja-foot-line { display:inline-block; width:210px; border-bottom:1px dashed #94a3b8; height:14px; vertical-align:bottom; }
      @media print { body { background:#fff; padding:0; } .rt-hoja-paper { border:none; max-width:none; } }
    `;
    win.document.open();
    win.document.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Hoja de Ruta ' + esc(rutaActualHoja.codigo || '') + '</title><style>' + css + '</style></head><body><div class="rt-hoja-paper">' + paper + '</div></body></html>');
    win.document.close();
    win.focus();
    setTimeout(() => { try { win.print(); } catch (e) {} }, 350);
  };

  // Picker de hoja de ruta
  window.abrirPickerHoja = function () {
    if (!RUTAS.length) { showToast('No hay rutas registradas para imprimir.', true); return; }
    const sel = document.getElementById('pickerHojaSelect');
    sel.innerHTML = RUTAS.map(r => '<option value="' + r.id + '">' + esc((r.codigo || '') + ' · ' + (r.nombre || '')) + '</option>').join('');
    modalPickerHoja.style.display = 'flex';
  };
  window.cerrarPickerHoja = function () { modalPickerHoja.style.display = 'none'; };
  window.verHojaDesdePicker = function () {
    const id = Number(document.getElementById('pickerHojaSelect').value || 0);
    if (!id) return;
    cerrarPickerHoja();
    abrirHoja(id);
  };

  // Cerrar modales con Escape / backdrop
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (modalRuta.style.display === 'flex') cerrarModalRuta();
    else if (modalParadas.style.display === 'flex') cerrarModalParadas();
    else if (modalHoja.style.display === 'flex') cerrarModalHoja();
    else if (modalPickerHoja.style.display === 'flex') cerrarPickerHoja();
  });

  poblarClientesSelect();
})();
</script>
@endsection
