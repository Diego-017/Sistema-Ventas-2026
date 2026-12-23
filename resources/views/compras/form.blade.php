@extends('layouts.main')
@section('title', 'Nueva Compra / Entrada de Inventario')

@section('content')
@php
  $hoy = now('America/El_Salvador')->toDateString();
  $listaBodegas = ($bodegas ?? collect(['Bodega Principal']));
  if (!$listaBodegas->contains('Bodega Principal')) $listaBodegas = $listaBodegas->push('Bodega Principal');
  $provData = $proveedores->map(fn ($p) => ['id' => $p->id, 'nombre' => $p->nombre, 'nit' => $p->nit])->values();
  $recibeDefault = old('recibe_bodega', data_get(session('user'), 'nombre', ''));
@endphp
<style>
  .compra-page {
    --cp-card: #ffffff;
    --cp-border: #e2e8f0;
    --cp-border-soft: #f1f5f9;
    --cp-text: #0f172a;
    --cp-text2: #334155;
    --cp-muted: #64748b;
    --cp-soft: #f8fafc;
    --cp-input: #ffffff;
    --cp-input-border: #e2e8f0;
    --cp-blue: #0284c7;
    --cp-blue-soft: rgba(2, 132, 199, .08);
    --cp-green: #059669;
    --cp-shadow: 0 10px 30px rgba(15, 23, 42, .06);
    padding: 4px 0 28px;
    color: var(--cp-text);
  }
  html.dark-mode .compra-page, body.dark-mode .compra-page {
    --cp-card: #151b2b;
    --cp-border: #2a3650;
    --cp-border-soft: #233049;
    --cp-text: #f1f5f9;
    --cp-text2: #cbd5e1;
    --cp-muted: #94a3b8;
    --cp-soft: #101726;
    --cp-input: #101726;
    --cp-input-border: #2a3650;
    --cp-blue: #38bdf8;
    --cp-blue-soft: rgba(56, 189, 248, .12);
    --cp-green: #34d399;
    --cp-shadow: 0 18px 48px rgba(0, 0, 0, .35);
  }
  .compra-page [hidden] { display: none !important; }

  .compra-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
  .compra-title { display: flex; align-items: center; gap: 10px; margin: 0; font-size: 1.65rem; font-weight: 900; letter-spacing: -.03em; line-height: 1.15; color: var(--cp-text); }
  .compra-title i { color: var(--cp-blue); font-size: 1.3rem; }
  .compra-head-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

  .cp-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    height: 38px; padding: 0 15px; border-radius: 9px; border: 1px solid var(--cp-input-border);
    background: var(--cp-card); color: var(--cp-text); font-family: inherit; font-size: 12.5px; font-weight: 800;
    cursor: pointer; text-decoration: none; white-space: nowrap; line-height: 1;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
  }
  .cp-btn:hover { background: var(--cp-soft); }
  .cp-btn:disabled { opacity: .72; cursor: wait; }
  .cp-btn-dark { background: #0f172a; border-color: #0f172a; color: #ffffff; }
  .cp-btn-dark:hover { background: #1e293b; border-color: #1e293b; color: #ffffff; }
  .cp-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
  .cp-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }
  html.dark-mode .cp-btn-dark, body.dark-mode .cp-btn-dark { background: #334155; border-color: #475569; color: #f8fafc; }
  html.dark-mode .cp-btn-dark:hover, body.dark-mode .cp-btn-dark:hover { background: #475569; }
  html.dark-mode .cp-btn-primary, body.dark-mode .cp-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
  html.dark-mode .cp-btn-primary:hover, body.dark-mode .cp-btn-primary:hover { background: #0369a1; border-color: #0369a1; }

  .cp-notice {
    display: none; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; padding: 10px 14px;
    border-radius: 10px; border: 1px solid rgba(37, 99, 235, .25); background: var(--cp-blue-soft);
    color: var(--cp-text2); font-size: 12px; font-weight: 700;
  }
  .cp-notice.is-visible { display: flex; }
  .cp-notice > i { color: var(--cp-blue); }
  .cp-notice button { margin-left: auto; border: none; background: transparent; color: var(--cp-blue); font: inherit; font-weight: 800; cursor: pointer; padding: 0; }
  .cp-notice button:hover { text-decoration: underline; }

  .compra-card {
    background: var(--cp-card); border: 1px solid var(--cp-border); border-radius: 14px;
    margin-bottom: 16px; box-shadow: var(--cp-shadow); overflow: hidden;
  }
  .compra-card-pad { padding: 18px; }
  .compra-top-grid { display: grid; grid-template-columns: minmax(0, 1.42fr) minmax(320px, 1fr); gap: 16px; align-items: stretch; margin-bottom: 16px; }
  .compra-top-grid > .compra-card { margin-bottom: 0; }
  @media (max-width: 1024px) { .compra-top-grid { grid-template-columns: 1fr; } }
  .cp-search-card { overflow: visible; }

  .compra-section-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
  .compra-section-title { display: flex; align-items: center; gap: 8px; margin: 0; font-size: 13px; font-weight: 800; color: var(--cp-text); }
  .compra-section-title i { color: var(--cp-blue); }
  .cp-doc-head-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .cp-link { font-size: 11.5px; font-weight: 800; color: var(--cp-blue); text-decoration: none; }
  .cp-link:hover { text-decoration: underline; }
  .cp-badge {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    border: 1px solid var(--cp-border); background: var(--cp-soft); color: var(--cp-muted);
    font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase;
  }

  .cp-seg { display: inline-flex; align-items: center; gap: 2px; padding: 3px; border-radius: 9px; background: var(--cp-soft); border: 1px solid var(--cp-border); }
  .cp-seg-btn {
    height: 27px; padding: 0 12px; border: none; border-radius: 7px; background: transparent;
    color: var(--cp-muted); font-family: inherit; font-size: 11px; font-weight: 800; line-height: 1;
    cursor: pointer; transition: background .15s ease, color .15s ease, box-shadow .15s ease;
  }
  .cp-seg-btn:hover { color: var(--cp-text); }
  .cp-seg-btn.is-active { background: #0284c7; color: #ffffff; box-shadow: 0 2px 8px rgba(2, 132, 199, .28); }
  html.dark-mode .cp-seg-btn.is-active, body.dark-mode .cp-seg-btn.is-active { background: #0284c7; color: #ffffff; }

  .cp-form-grid { display: grid; gap: 12px; margin-bottom: 12px; }
  .cp-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .cp-grid-prov { grid-template-columns: 1.65fr 1fr; }
  .cp-grid-dte-only { grid-template-columns: 1fr; }
  @media (max-width: 700px) {
    .cp-grid-3, .cp-grid-prov, .cp-grid-dte-only { grid-template-columns: 1fr; }
  }
  .compra-lbl { display: block; margin-bottom: 5px; font-size: 11px; font-weight: 700; color: var(--cp-muted); }
  .cp-req { color: #ef4444; font-weight: 900; }
  .cp-lbl-row { display: flex; justify-content: space-between; align-items: center; gap: 6px; margin-bottom: 5px; }
  .cp-lbl-row .compra-lbl { margin-bottom: 0; }
  .cp-mini-link { border: none; background: transparent; padding: 0; color: var(--cp-blue); font-family: inherit; font-size: 10.5px; font-weight: 800; cursor: pointer; line-height: 1; }
  .cp-mini-link:hover { text-decoration: underline; }
  .cp-control {
    width: 100%; height: 38px; padding: 0 11px; border: 1px solid var(--cp-input-border); border-radius: 9px;
    background: var(--cp-input); color: var(--cp-text); font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .cp-control::placeholder { color: #94a3b8; font-weight: 500; }
  .cp-control:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .14); }
  .cp-control.cp-auto-filled { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .22); transition: border-color .2s ease, box-shadow .2s ease; }
  html.dark-mode .cp-control.cp-auto-filled, body.dark-mode .cp-control.cp-auto-filled { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(96, 165, 250, .25); }
  html.dark-mode .cp-control, body.dark-mode .cp-control { color-scheme: dark; }
  html.dark-mode .cp-control:focus, body.dark-mode .cp-control:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, .16); }
  .cp-control[type="number"] { -moz-appearance: textfield; text-align: right; }
  .cp-control[type="number"]::-webkit-outer-spin-button,
  .cp-control[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

  /* Proveedor: combobox con búsqueda por nombre o NIT */
  .cp-combo { position: relative; }
  .cp-combo-drop {
    position: absolute; top: calc(100% + 5px); left: 0; right: 0; display: none; z-index: 1100;
    max-height: 240px; overflow-y: auto; background: var(--cp-card); border: 1px solid var(--cp-border);
    border-radius: 10px; box-shadow: 0 18px 44px rgba(15, 23, 42, .18); padding: 4px;
  }
  .cp-combo-drop.is-open { display: block; }
  .cp-combo-opt { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 9px 10px; border-radius: 7px; cursor: pointer; font-size: 12px; }
  .cp-combo-opt:hover { background: var(--cp-soft); }
  .cp-combo-opt-name { font-weight: 700; color: var(--cp-text); }
  .cp-combo-opt-nit { font-size: 10.5px; font-weight: 600; color: var(--cp-muted); white-space: nowrap; }
  .cp-combo-opt.is-empty { color: var(--cp-muted); font-weight: 600; border-bottom: 1px solid var(--cp-border-soft); border-radius: 7px 7px 0 0; margin-bottom: 2px; }
  .cp-combo-empty { padding: 10px; text-align: center; font-size: 11.5px; font-weight: 600; color: var(--cp-muted); }

  .cp-doc-foot { display: flex; justify-content: flex-end; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 4px; padding-top: 12px; border-top: 1px solid var(--cp-border-soft); }
  .cp-attach { display: inline-flex; align-items: center; gap: 4px; max-width: 100%; }
  .cp-attach-btn {
    display: inline-flex; align-items: center; gap: 7px; max-width: 100%; height: 32px; padding: 0 10px;
    border: 1px dashed var(--cp-input-border); border-radius: 8px; background: transparent; color: var(--cp-muted);
    font-family: inherit; font-size: 11.5px; font-weight: 700; cursor: pointer; line-height: 1;
    transition: color .15s ease, border-color .15s ease, background .15s ease;
  }
  .cp-attach-btn:hover, .cp-attach-btn.has-file { color: var(--cp-blue); border-color: var(--cp-blue); background: var(--cp-blue-soft); }
  .cp-attach-btn span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 220px; }
  .cp-attach-clear { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border: none; border-radius: 7px; background: transparent; color: var(--cp-muted); font-size: 12px; cursor: pointer; }
  .cp-attach-clear:hover { color: #dc2626; background: rgba(220, 38, 38, .1); }

  /* Resumen fiscal */
  .cp-fiscal-card { display: flex; flex-direction: column; }
  .cp-fiscal-spacer { flex: 1 1 auto; min-height: 34px; }
  .fiscal-boxes-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; align-items: end; }
  @media (max-width: 640px) { .fiscal-boxes-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  .fiscal-box {
    display: flex; flex-direction: column; justify-content: center; gap: 2px; min-height: 58px; padding: 9px 11px;
    border: 1px solid var(--cp-border); border-radius: 10px; background: var(--cp-soft);
  }
  .fiscal-box span { display: block; font-size: 10.5px; font-weight: 700; color: var(--cp-muted); }
  .fiscal-box strong { font-size: 14px; font-weight: 800; color: var(--cp-text); white-space: nowrap; }
  .fiscal-box.is-iva strong { color: var(--cp-blue); }
  .fiscal-input .cp-control { height: 38px; font-weight: 700; }
  .cp-pct-btn {
    height: 18px; padding: 0 6px; border-radius: 5px; border: 1px solid var(--cp-border);
    background: var(--cp-soft); color: var(--cp-muted); font-family: inherit; font-size: 9.5px; font-weight: 800;
    line-height: 1; cursor: pointer; flex: 0 0 auto;
  }
  .cp-pct-btn:hover { color: var(--cp-blue); border-color: var(--cp-blue); background: var(--cp-blue-soft); }

  .cp-invoice-total-row { display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 8px; }
  .cp-invoice-total-row label { font-size: 11px; font-weight: 700; color: var(--cp-muted); white-space: nowrap; }
  .cp-invoice-total-input { width: 128px; height: 34px !important; text-align: right; font-weight: 700 !important; font-size: 12px !important; }
  .cp-invoice-diff { margin: -2px 0 8px; font-size: 10.5px; font-weight: 700; }
  .cp-invoice-diff.is-ok { color: var(--cp-green); }
  .cp-invoice-diff.is-warn { color: #b45309; }
  html.dark-mode .cp-invoice-diff.is-warn, body.dark-mode .cp-invoice-diff.is-warn { color: #fbbf24; }

  .compra-total-row {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    margin-bottom: 14px; padding: 13px 0 0; border-top: 1px solid var(--cp-border);
  }
  .compra-total-row > span:first-child { font-size: 12px; font-weight: 800; letter-spacing: .01em; color: var(--cp-text); }
  #lblTotal { font-size: 1.75rem; font-weight: 900; letter-spacing: -.02em; line-height: 1; color: var(--cp-blue); }
  .cp-save-btn { width: 100%; height: 44px; }

  /* Buscador y tabla */
  .compra-search-box { padding: 16px 18px 14px; }
  .compra-search-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
  .compra-search-title { display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 800; color: var(--cp-blue); }
  .compra-search-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .cp-check { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: var(--cp-muted); cursor: pointer; user-select: none; white-space: nowrap; }
  .cp-check input { width: 15px; height: 15px; margin: 0; accent-color: #0284c7; cursor: pointer; }
  .cp-chip-btn {
    display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 11px; border-radius: 8px;
    font-family: inherit; font-size: 11.5px; font-weight: 800; cursor: pointer; text-decoration: none;
    white-space: nowrap; line-height: 1; transition: filter .15s ease;
  }
  .cp-chip-btn:hover { filter: brightness(.97); }
  .cp-chip-warn { background: #fffbeb; border: 1px solid #fcd34d; color: #b45309; }
  .cp-chip-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #0369a1; }
  html.dark-mode .cp-chip-warn, body.dark-mode .cp-chip-warn { background: rgba(245, 158, 11, .12); border-color: rgba(245, 158, 11, .35); color: #fbbf24; }
  html.dark-mode .cp-chip-info, body.dark-mode .cp-chip-info { background: rgba(56, 189, 248, .12); border-color: rgba(96, 165, 250, .35); color: #93c5fd; }

  .compra-search-wrap { position: relative; }
  .compra-search-wrap > i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none; }
  .compra-search-input {
    width: 100%; height: 42px; padding: 0 14px 0 38px; border: 1px solid var(--cp-input-border); border-radius: 10px;
    background: var(--cp-input); color: var(--cp-text); font-family: inherit; font-size: 13px; font-weight: 600; outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .compra-search-input::placeholder { color: #94a3b8; font-weight: 500; }
  .compra-search-input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .14); }
  html.dark-mode .compra-search-input, body.dark-mode .compra-search-input { color-scheme: dark; }
  html.dark-mode .compra-search-input:focus, body.dark-mode .compra-search-input:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, .16); }

  .compra-dropdown {
    position: absolute; top: calc(100% + 6px); left: 0; right: 0; display: none; z-index: 1000;
    max-height: 300px; overflow-y: auto; background: var(--cp-card); border: 1px solid var(--cp-border);
    border-radius: 12px; box-shadow: 0 18px 44px rgba(15, 23, 42, .18);
  }
  .compra-drop-item { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 14px; border-bottom: 1px solid var(--cp-border-soft); cursor: pointer; }
  .compra-drop-item:last-child { border-bottom: none; }
  .compra-drop-item:hover { background: var(--cp-soft); }
  .compra-drop-name { font-size: 12.5px; font-weight: 800; color: var(--cp-text); }
  .compra-drop-sub { margin-top: 2px; font-size: 11px; font-weight: 600; color: var(--cp-muted); }
  .compra-drop-price { font-size: 12px; font-weight: 800; color: var(--cp-blue); white-space: nowrap; }
  .compra-drop-empty { padding: 14px; text-align: center; font-size: 12px; color: var(--cp-muted); font-weight: 600; }

  .cp-table-wrap { overflow-x: auto; max-width: 100%; }
  .compra-table { width: 100%; min-width: 1066px; table-layout: fixed; border-collapse: collapse; font-size: 12.5px; }
  .compra-table thead th {
    padding: 10px; background: #0f172a; color: #f8fafc; border-right: 1px solid rgba(255, 255, 255, .08);
    font-size: 10.5px; font-weight: 800; letter-spacing: .04em; text-align: left; text-transform: uppercase; white-space: nowrap;
  }
  .compra-table thead th:last-child { border-right: none; text-align: center; }
  html.dark-mode .compra-table thead th, body.dark-mode .compra-table thead th { background: #0b1220; color: #e2e8f0; border-right-color: rgba(255, 255, 255, .06); }
  .compra-table tbody td { padding: 10px; border-bottom: 1px solid var(--cp-border-soft); vertical-align: middle; color: var(--cp-text); }
  .compra-table tbody tr:last-child td { border-bottom: none; }
  .compra-table tbody tr:not(#emptyRow):hover td { background: var(--cp-soft); }
  .compra-table.no-lotes thead th:nth-child(9),
  .compra-table.no-lotes thead th:nth-child(10),
  .compra-table.no-lotes tbody td:nth-child(9),
  .compra-table.no-lotes tbody td:nth-child(10) { display: none; }

  .cp-prod-name { font-weight: 800; line-height: 1.25; }
  .cp-prod-sub { display: flex; flex-wrap: wrap; gap: 2px 6px; margin-top: 2px; font-size: 10.5px; font-weight: 600; color: var(--cp-muted); }
  .cp-prod-sub .up { color: var(--cp-green); font-weight: 800; }

  .ct-input {
    width: 100%; height: 34px; padding: 0 8px; border: 1px solid var(--cp-input-border); border-radius: 8px;
    background: var(--cp-input); color: var(--cp-text); font-family: inherit; font-size: 12px; font-weight: 600; outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .compra-table td .ct-input { padding: 0 6px; font-size: 11.5px; }
  .compra-table td select.ct-input { padding-right: 2px; }
  .ct-input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .14); }
  html.dark-mode .ct-input, body.dark-mode .ct-input { color-scheme: dark; }
  html.dark-mode .ct-input:focus, body.dark-mode .ct-input:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, .16); }
  .ct-input[type="number"] { text-align: right; -moz-appearance: textfield; }
  .ct-input[type="number"]::-webkit-outer-spin-button,
  .ct-input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
  .cp-margin-input { color: #047857 !important; font-weight: 800 !important; }
  html.dark-mode .cp-margin-input, body.dark-mode .cp-margin-input { color: #34d399 !important; }

  .cp-stepper { display: inline-flex; align-items: center; height: 34px; border: 1px solid var(--cp-input-border); border-radius: 8px; background: var(--cp-input); overflow: hidden; }
  .cp-stepper button { width: 26px; height: 100%; padding: 0; border: none; background: transparent; color: var(--cp-muted); font-family: inherit; font-size: 14px; font-weight: 800; line-height: 1; cursor: pointer; }
  .cp-stepper button:hover { background: var(--cp-blue-soft); color: var(--cp-blue); }
  .cp-stepper input {
    width: 36px; height: 100%; padding: 0; border: none; background: transparent; color: var(--cp-text);
    font-family: inherit; font-size: 12px; font-weight: 800; text-align: center; outline: none;
    -moz-appearance: textfield;
  }
  .cp-stepper input::-webkit-outer-spin-button,
  .cp-stepper input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

  .cp-subtotal { text-align: right; font-weight: 900; white-space: nowrap; }
  .cp-icon-btn {
    display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0;
    border: 1px solid transparent; border-radius: 8px; background: transparent; color: var(--cp-muted);
    font-size: 12.5px; cursor: pointer; transition: background .15s ease, color .15s ease;
  }
  .cp-icon-btn:hover { background: rgba(220, 38, 38, .08); color: #dc2626; }
  html.dark-mode .cp-icon-btn:hover, body.dark-mode .cp-icon-btn:hover { background: rgba(248, 113, 113, .12); color: #f87171; }

  .compra-table-foot {
    display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 11px 16px; background: var(--cp-soft); border-top: 1px solid var(--cp-border);
    font-size: 12px; font-weight: 600; color: var(--cp-muted);
  }
  .compra-table-foot strong { color: var(--cp-text); font-weight: 800; }
  .cp-foot-info { display: flex; align-items: center; gap: 10px 22px; flex-wrap: wrap; }
  .cp-cost-mode { display: inline-flex; align-items: center; gap: 7px; white-space: nowrap; }
  .cp-cost-mode label { font-size: 11.5px; font-weight: 700; color: var(--cp-muted); }
  .cp-foot-select {
    height: 30px; padding: 0 26px 0 9px; border: 1px solid var(--cp-input-border); border-radius: 8px;
    background: var(--cp-input); color: var(--cp-text); font-family: inherit; font-size: 11.5px; font-weight: 700; outline: none; cursor: pointer;
  }
  .cp-foot-select:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .12); }
  html.dark-mode .cp-foot-select, body.dark-mode .cp-foot-select { color-scheme: dark; }
  .cp-clear-btn { border: none; background: transparent; padding: 0; color: #e11d48; font-family: inherit; font-size: 11.5px; font-weight: 800; cursor: pointer; }
  .cp-clear-btn:hover { text-decoration: underline; }
  .cp-clear-btn:disabled { color: var(--cp-muted); opacity: .5; cursor: not-allowed; text-decoration: none; }
  html.dark-mode .cp-clear-btn, body.dark-mode .cp-clear-btn { color: #fb7185; }

  .cp-empty { padding: 24px 16px !important; text-align: center; }
  .cp-empty-text { font-size: 12.5px; font-weight: 600; color: var(--cp-muted); }
  .low-stock-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-top: 14px; text-align: left; }
  @media (max-width: 1100px) { .low-stock-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 620px) { .low-stock-grid { grid-template-columns: 1fr; } }
  .low-stock-chip {
    display: flex; flex-direction: column; gap: 5px; padding: 10px 12px;
    border: 1px solid var(--cp-border); border-radius: 10px; background: var(--cp-card); font-size: 11.5px;
  }
  .low-stock-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
  .low-stock-chip strong { font-weight: 800; color: var(--cp-text); line-height: 1.25; }
  .low-stock-chip .sub { font-size: 10.5px; font-weight: 600; color: var(--cp-muted); }
  .low-stock-chip .low { color: #ef4444; font-weight: 800; }
  .low-stock-chip .add { border: none; background: transparent; padding: 0; color: var(--cp-blue); font-family: inherit; font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap; flex: 0 0 auto; }
  .low-stock-chip .add:hover { text-decoration: underline; }
</style>

<div class="compra-page">
  {{-- CABECERA --}}
  <div class="page-header" style="margin-bottom:16px">
    <div>
      <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
        <i class="fa-solid fa-cart-shopping"></i> Nueva Compra / Entrada de Inventario
      </h1>
    </div>
    <div class="compra-head-actions">
      <button type="button" class="cp-btn" id="btnBorrador" onclick="guardarBorrador()">
        <i class="fa-solid fa-floppy-disk"></i> Guardar Borrador
      </button>
      <a href="{{ route('compras.index') }}" class="cp-btn cp-btn-dark">
        <i class="fa-solid fa-arrow-left"></i> Volver
      </a>
    </div>
  </div>

  <div class="cp-notice" id="draftNotice" role="status">
    <i class="fa-solid fa-clock-rotate-left"></i>
    <span id="draftNoticeText"></span>
    <button type="button" onclick="descartarBorrador()">Descartar borrador</button>
  </div>

  <form id="compraForm" method="POST" action="{{ route('compras.guardar') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="items" id="itemsInput">
    <input type="hidden" name="actualizar_costo" id="actualizarCostoInput" value="ultimo">
    <input type="hidden" name="modo_documento" id="modoDocumentoInput" value="fisico">

    <div class="compra-top-grid">
      {{-- IZQUIERDA: DATOS DEL COMPROBANTE Y PROVEEDOR --}}
      <div class="compra-card compra-card-pad cp-doc-card">
        <div class="compra-section-head">
          <h3 class="compra-section-title">
            <i class="fa-solid fa-truck-fast"></i> Datos del Comprobante y Proveedor
          </h3>
          <div class="cp-doc-head-right">
            <div class="cp-seg" role="group" aria-label="Tipo de comprobante">
              <button type="button" class="cp-seg-btn is-active" data-modo-doc="fisico">Físico</button>
              <button type="button" class="cp-seg-btn" data-modo-doc="dte">DTE</button>
            </div>
            <a href="{{ route('proveedores.crear') }}" class="cp-link">+ Nuevo proveedor</a>
          </div>
        </div>

        <div class="cp-form-grid cp-grid-3">
          <div>
            <label class="compra-lbl" for="conceptoSelect">Concepto</label>
            <select name="concepto" id="conceptoSelect" class="cp-control">
              <option value="COMPRA" selected>COMPRA</option>
              <option value="REABASTECIMIENTO">REABASTECIMIENTO</option>
              <option value="COMPRA LOCAL">COMPRA LOCAL</option>
              <option value="IMPORTACIÓN">IMPORTACIÓN</option>
            </select>
          </div>
          <div>
            <label class="compra-lbl" for="tipoDocSelect">Tipo de Documento</label>
            <select name="tipo_documento" id="tipoDocSelect" class="cp-control" onchange="recalcTotals()">
              <option value="Credito Fiscal" selected>Crédito Fiscal (CCF)</option>
              <option value="Factura">Factura</option>
              <option value="Nota de Remision">Nota de Remisión</option>
              <option value="Sin documento">Sin documento</option>
            </select>
          </div>
          <div>
            <label class="compra-lbl" id="lblNumeroDoc" for="numeroDocumento">N° Documento <span class="cp-req">*</span></label>
            <input type="text" id="numeroDocumento" name="numero_documento" class="cp-control" placeholder="Ej. CCF-004912" maxlength="80" autocomplete="off">
          </div>
        </div>

        <div class="cp-form-grid cp-grid-dte-only" id="dteUuidRow" hidden>
          <div>
            <label class="compra-lbl" for="codigoGeneracion">Código de Generación (UUID / Sello MH)</label>
            <input type="text" id="codigoGeneracion" name="codigo_generacion" class="cp-control" placeholder="Ej. 8F3A12B4-9C1D-4G21-A5E7-1234567890AB" maxlength="80" autocomplete="off">
          </div>
        </div>

        <div class="cp-form-grid cp-grid-prov">
          <div>
            <label class="compra-lbl" for="proveedorBuscar">Proveedor</label>
            <div class="cp-combo" id="proveedorCombo">
              <input type="hidden" name="proveedor_id" id="proveedorSelect" value="">
              <input type="text" id="proveedorBuscar" class="cp-control" placeholder="Compra directa / Sin proveedor fijo (busca por nombre o NIT)..." autocomplete="off" role="combobox" aria-expanded="false" aria-controls="proveedorDrop" aria-autocomplete="list">
              <div class="cp-combo-drop" id="proveedorDrop" role="listbox"></div>
            </div>
          </div>
          <div>
            <div class="cp-lbl-row">
              <label class="compra-lbl" for="fechaDocumento">Fecha Documento</label>
              <button type="button" class="cp-mini-link" onclick="setFechaHoy()">Hoy</button>
            </div>
            <input type="date" id="fechaDocumento" name="fecha_documento" class="cp-control" value="{{ $hoy }}" data-default="{{ $hoy }}">
          </div>
        </div>

        <div class="cp-form-grid cp-grid-3">
          <div>
            <label class="compra-lbl" for="fechaIngreso">Fecha de Ingreso</label>
            <input type="date" id="fechaIngreso" name="fecha_ingreso" class="cp-control" value="{{ $hoy }}" data-default="{{ $hoy }}">
          </div>
          <div>
            <label class="compra-lbl" for="bodegaSelect">Bodega Destino</label>
            <select name="bodega" id="bodegaSelect" class="cp-control">
              @foreach($listaBodegas as $b)
                <option value="{{ $b }}" {{ $b === 'Bodega Principal' ? 'selected' : '' }}>{{ $b }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="compra-lbl" for="condicionPagoSelect">Condición de Pago</label>
            <select name="condicion_pago" id="condicionPagoSelect" class="cp-control">
              <option value="Contado" selected>Contado (Efectivo Caja)</option>
              <option value="A crédito">Crédito</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
        </div>

        <div class="cp-form-grid cp-grid-3" style="margin-bottom:0">
          <div>
            <label class="compra-lbl" for="ordenCompra">Orden de Compra (OC)</label>
            <input type="text" id="ordenCompra" name="orden_compra" class="cp-control" placeholder="Ej. OC-2026-041" maxlength="60" autocomplete="off">
          </div>
          <div>
            <label class="compra-lbl" for="recibeBodega">Recibe en bodega</label>
            <input type="text" id="recibeBodega" name="recibe_bodega" class="cp-control" placeholder="Nombre de quien recibe" maxlength="120" autocomplete="off" value="{{ $recibeDefault }}">
          </div>
          <div>
            <label class="compra-lbl" for="notasInput">Notas / Referencia</label>
            <input type="text" id="notasInput" name="notas" class="cp-control" placeholder="Opcional..." maxlength="255" autocomplete="off">
          </div>
        </div>

        <div class="cp-doc-foot">
          <div class="cp-attach">
            <input type="file" id="adjuntoInput" name="adjunto" accept=".pdf,.jpg,.jpeg,.png,.webp" hidden onchange="onAdjuntoChange(this)">
            <button type="button" class="cp-attach-btn" id="btnAdjunto" onclick="document.getElementById('adjuntoInput').click()">
              <i class="fa-solid fa-paperclip"></i> <span id="adjuntoLabel">Adjuntar factura PDF/foto</span>
            </button>
            <button type="button" class="cp-attach-clear" id="adjuntoClear" onclick="quitarAdjunto()" title="Quitar archivo" aria-label="Quitar archivo" hidden>
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>
      </div>

      {{-- DERECHA: RESUMEN FISCAL DE COMPRA --}}
      <div class="compra-card compra-card-pad cp-fiscal-card">
        <div class="compra-section-head">
          <h3 class="compra-section-title">
            <i class="fa-solid fa-file-invoice-dollar"></i> Resumen Fiscal de Compra
          </h3>
          <span class="cp-badge" id="badgeConcepto">COMPRA</span>
        </div>

        <div class="fiscal-boxes-grid">
          <div class="fiscal-box">
            <span>Sumas</span>
            <strong id="lblSumas">$0.00</strong>
          </div>
          <div class="fiscal-box is-iva">
            <span>IVA (13%)</span>
            <strong id="lblIva">$0.00</strong>
          </div>
          <div class="fiscal-input">
            <div class="cp-lbl-row">
              <label class="compra-lbl" for="inputPercepcion">Percepción</label>
              <button type="button" class="cp-pct-btn" onclick="aplicarPorcentaje('inputPercepcion')" title="Aplicar 1% sobre las sumas">1%</button>
            </div>
            <input type="number" name="percepcion" id="inputPercepcion" value="0.00" min="0" step="0.01" class="cp-control" oninput="recalcTotals()">
          </div>
          <div class="fiscal-input">
            <div class="cp-lbl-row">
              <label class="compra-lbl" for="inputRetencion">Retención</label>
              <button type="button" class="cp-pct-btn" onclick="aplicarPorcentaje('inputRetencion')" title="Aplicar 1% sobre las sumas">1%</button>
            </div>
            <input type="number" name="retencion" id="inputRetencion" value="0.00" min="0" step="0.01" class="cp-control" oninput="recalcTotals()">
          </div>
        </div>

        <div class="cp-fiscal-spacer"></div>

        <div class="cp-invoice-total-row">
          <label for="inputTotalFactura">Total en factura (opcional):</label>
          <input type="number" name="total_factura" id="inputTotalFactura" class="cp-control cp-invoice-total-input" value="0.00" min="0" step="0.01" oninput="recalcTotals()">
        </div>
        <div class="cp-invoice-diff" id="lblDiferenciaFactura" hidden></div>

        <div class="compra-total-row">
          <span>TOTAL COMPRA:</span>
          <span id="lblTotal">$0.00</span>
        </div>

        <button type="submit" id="btnGuardar" class="cp-btn cp-btn-primary cp-save-btn">
          <i class="fa-solid fa-circle-check"></i> <span id="btnGuardarLabel">Guardar Compra e Ingresar Stock (F9)</span>
        </button>
      </div>
    </div>
  </form>

  {{-- BUSCADOR DE PRODUCTOS Y TABLA DE ÍTEMS --}}
  <div class="compra-card cp-search-card" id="searchCard">
    <div class="compra-search-box">
      <div class="compra-search-head">
        <span class="compra-search-title">
          <i class="fa-solid fa-barcode"></i> Buscar producto (Nombre o código de barras · F2)
        </span>
        <div class="compra-search-actions">
          <label class="cp-check" for="chkLotesVenc">
            <input type="checkbox" id="chkLotesVenc" checked onchange="toggleLotesVencimiento()"> Lotes y vencimiento
          </label>
          <button type="button" class="cp-chip-btn cp-chip-warn" onclick="cargarTodosStockBajo()">
            <i class="fa-solid fa-triangle-exclamation"></i> Cargar Stock Bajo ({{ $stockBajo->count() }})
          </button>
          <a href="{{ route('productos.crear') }}" class="cp-chip-btn cp-chip-info">
            <i class="fa-solid fa-box-open"></i> Nuevo Producto
          </a>
        </div>
      </div>

      <div class="compra-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="searchProd" class="compra-search-input"
               placeholder="Buscar producto por nombre o código de barras para agregar a la entrada..."
               autocomplete="off" autofocus>
        <div id="searchResults" class="compra-dropdown"></div>
      </div>
    </div>

    <div class="cp-table-wrap" id="tableWrap">
      <table class="compra-table" id="compraTable">
        <thead>
          <tr>
            <th style="width:156px">Producto</th>
            <th style="width:90px">Cantidad</th>
            <th style="width:112px">Presentación</th>
            <th style="width:84px; text-align:right">Costo</th>
            <th style="width:86px; text-align:right">Costo IVA</th>
            <th style="width:78px; text-align:right">Margen (%)</th>
            <th style="width:84px; text-align:right">P. Venta</th>
            <th style="width:88px; text-align:right">Subtotal</th>
            <th style="width:98px">Lote</th>
            <th style="width:126px">Vencimiento</th>
            <th style="width:64px">Acción</th>
          </tr>
        </thead>
        <tbody id="compraBody">
          <tr id="emptyRow">
            <td colspan="11" class="cp-empty">
              <div class="cp-empty-text">Aún no hay productos en la entrada. Busca arriba o agrega con 1 clic los productos con menor existencia:</div>
              @if($stockBajo->count() > 0)
                <div class="low-stock-grid">
                  @foreach($stockBajo as $sb)
                    <div class="low-stock-chip">
                      <div class="low-stock-top">
                        <strong>{{ $sb->nombre }}</strong>
                        <button type="button" class="add" onclick="addStockItem({{ $loop->index }})">+ Ingresar</button>
                      </div>
                      <span class="sub">Stock: <span class="low">{{ $sb->stock }}</span> · Costo: ${{ number_format($sb->precio_compra, 2) }}</span>
                    </div>
                  @endforeach
                </div>
              @endif
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="compra-table-foot">
      <div class="cp-foot-info">
        <span>Líneas: <strong id="lblLineas">0</strong> · Unidades totales a ingresar: <strong id="lblUnidades">0</strong></span>
        <span class="cp-cost-mode">
          <label for="actualizarCostoSelect">Actualizar costo:</label>
          <select id="actualizarCostoSelect" class="cp-foot-select" onchange="sincronizarModoCosto()">
            <option value="ultimo" selected>Último costo</option>
            <option value="promedio">Costo promedio</option>
            <option value="no">No actualizar</option>
          </select>
        </span>
      </div>
      <button type="button" class="cp-clear-btn" id="btnLimpiarTabla" onclick="limpiarTabla()">Limpiar tabla</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
const DRAFT_KEY = 'digitalspos_compra_borrador_v1';
const HOY_DEFAULT = @json($hoy);
const PROVEEDORES = @json($provData);
const RECIBE_DEFAULT = @json($recibeDefault);
const cart = [];
const stockBajoData = @json($stockBajo);
const searchInput = document.getElementById('searchProd');
const dropdownBox = document.getElementById('searchResults');
let searchTimer = null;
let searchList = [];

const PRESENTACIONES = [
  { v: 'Unidad', l: 'Unidad (x1)' },
  { v: 'Caja', l: 'Caja' },
  { v: 'Paquete', l: 'Paquete' },
  { v: 'Docena', l: 'Docena' },
  { v: 'Fardo', l: 'Fardo' }
];

function byId(id) { return document.getElementById(id); }
function esc(v) {
  return String(v == null ? '' : v)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}
function money(n) { return '$' + (Number(n) || 0).toFixed(2); }
function num(v, def) { const n = parseFloat(v); return isFinite(n) ? n : (def || 0); }
function intVal(v, def) { const n = parseInt(v, 10); return isFinite(n) ? n : (def || 0); }

/* ── Cabecera: concepto y tipo de comprobante ──────────── */
function badgeConcepto() {
  const sel = byId('conceptoSelect');
  byId('badgeConcepto').textContent = sel ? sel.value : 'COMPRA';
}

function setModoDocumento(modo) {
  const esDte = modo === 'dte';
  const hidden = byId('modoDocumentoInput');
  if (hidden) hidden.value = esDte ? 'dte' : 'fisico';
  document.querySelectorAll('[data-modo-doc]').forEach(function (btn) {
    btn.classList.toggle('is-active', btn.dataset.modoDoc === (esDte ? 'dte' : 'fisico'));
  });
  const uuidRow = byId('dteUuidRow');
  if (uuidRow) uuidRow.hidden = !esDte;
  const lbl = byId('lblNumeroDoc');
  if (lbl) lbl.innerHTML = (esDte ? 'N° Control DTE' : 'N° Documento') + ' <span class="cp-req">*</span>';
  const inp = byId('numeroDocumento');
  if (inp) inp.placeholder = esDte ? 'DTE-03-M001P001-...' : 'Ej. CCF-004912';
}

function setFechaHoy() {
  const inp = byId('fechaDocumento');
  if (inp) inp.value = HOY_DEFAULT;
}

/* ── Proveedor: búsqueda por nombre o NIT ──────────────── */
function proveedorPorId(id) {
  if (id == null || id === '') return null;
  return PROVEEDORES.find(function (p) { return String(p.id) === String(id); }) || null;
}
function proveedorEtiqueta(provId) {
  const p = proveedorPorId(provId);
  if (!p) return '';
  return (p.nit ? p.nit + ' | ' : '') + p.nombre;
}
function proveedorNombre(provId) {
  const p = proveedorPorId(provId);
  return p ? p.nombre : '';
}
function cerrarProveedorDrop() {
  const drop = byId('proveedorDrop');
  const inp = byId('proveedorBuscar');
  if (drop) drop.classList.remove('is-open');
  if (inp) inp.setAttribute('aria-expanded', 'false');
}
function renderProveedorDrop(filtro) {
  const drop = byId('proveedorDrop');
  const inp = byId('proveedorBuscar');
  if (!drop || !inp) return;
  const q = (filtro || '').trim().toLowerCase();
  const list = PROVEEDORES.filter(function (p) {
    return !q || String(p.nombre || '').toLowerCase().includes(q) || String(p.nit || '').toLowerCase().includes(q);
  });
  let html = '';
  if (!q) {
    html += '<div class="cp-combo-opt is-empty" role="option" data-prov-id=""><span>Compra directa / Sin proveedor fijo</span></div>';
  }
  html += list.map(function (p) {
    return '<div class="cp-combo-opt" role="option" data-prov-id="' + p.id + '">' +
      '<span class="cp-combo-opt-name">' + esc(p.nombre) + '</span>' +
      (p.nit ? '<span class="cp-combo-opt-nit">NIT ' + esc(p.nit) + '</span>' : '') +
      '</div>';
  }).join('');
  if (!list.length) html += '<div class="cp-combo-empty">Sin proveedores que coincidan</div>';
  drop.innerHTML = html;
  drop.classList.add('is-open');
  inp.setAttribute('aria-expanded', 'true');
}

function setProveedor(provId, opts) {
  opts = opts || {};
  const hidden = byId('proveedorSelect');
  const inp = byId('proveedorBuscar');
  if (!hidden || !inp) return false;
  const p = proveedorPorId(provId);
  if (!p) {
    hidden.value = '';
    inp.value = '';
    return false;
  }
  hidden.value = String(p.id);
  inp.value = proveedorEtiqueta(p.id);
  if (opts.highlight) {
    inp.classList.remove('cp-auto-filled');
    void inp.offsetWidth;
    inp.classList.add('cp-auto-filled');
    clearTimeout(setProveedor._timer);
    setProveedor._timer = setTimeout(function () { inp.classList.remove('cp-auto-filled'); }, 1500);
  }
  cerrarProveedorDrop();
  return true;
}

/* Detecta el proveedor del producto agregado y lo selecciona automáticamente */
function autoSeleccionarProveedor(provId) {
  return setProveedor(provId, { highlight: true });
}

/* ── Búsqueda de productos ─────────────────────────────── */
searchInput.addEventListener('input', function () {
  clearTimeout(searchTimer);
  const term = this.value.trim();
  if (term.length < 2) {
    dropdownBox.innerHTML = '';
    dropdownBox.style.display = 'none';
    searchList = [];
    return;
  }
  searchTimer = setTimeout(() => doSearch(term), 220);
});

async function doSearch(term) {
  try {
    const res = await fetch(`{{ route('productos.buscar') }}?q=${encodeURIComponent(term)}`, {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    });
    const list = await res.json();
    searchList = Array.isArray(list) ? list : [];
    if (!searchList.length) {
      dropdownBox.innerHTML = '<div class="compra-drop-empty">Sin resultados para "' + esc(term) + '"</div>';
      dropdownBox.style.display = 'block';
      return;
    }
    dropdownBox.innerHTML = searchList.map((p, i) => {
      const prov = proveedorNombre(p.proveedor_id);
      return `
      <div class="compra-drop-item" onclick="addSearchItem(${i})">
        <div>
          <div class="compra-drop-name">${esc(p.nombre)}</div>
          <div class="compra-drop-sub">Código: ${esc(p.codigo_barras || '—')} · Stock actual: ${intVal(p.stock, 0)}${prov ? ' · Proveedor: ' + esc(prov) : ''}</div>
        </div>
        <div class="compra-drop-price">Costo: ${money(p.precio_compra)}</div>
      </div>`;
    }).join('');
    dropdownBox.style.display = 'block';
  } catch (e) {
    console.error(e);
  }
}

document.addEventListener('click', function (e) {
  if (!searchInput.contains(e.target) && !dropdownBox.contains(e.target)) {
    dropdownBox.style.display = 'none';
  }
});

function addSearchItem(i) {
  if (searchList[i]) addItem(searchList[i]);
}
function addStockItem(i) {
  if (stockBajoData[i]) addItem(stockBajoData[i]);
}

/* ── Gestión de ítems ──────────────────────────────────── */
function addItem(p) {
  dropdownBox.style.display = 'none';
  searchInput.value = '';
  searchList = [];

  const pid = p.id != null ? p.id : p.producto_id;
  autoSeleccionarProveedor(p.proveedor_id != null ? p.proveedor_id : (p.proveedor && p.proveedor.id));
  const existing = cart.find(i => String(i.producto_id) === String(pid));
  if (existing) {
    existing.cantidad++;
    existing.subtotal = +(existing.cantidad * existing.costo).toFixed(2);
    renderTable();
    return;
  }

  const costo = Math.max(0, num(p.precio_compra, 0));
  const costoIva = +(costo * 1.13).toFixed(4);
  const pVenta = Math.max(0, num(p.precio_venta, 0));
  const margen = pVenta > 0 ? +(((pVenta - costoIva) / pVenta) * 100).toFixed(2) : 25;

  cart.push({
    producto_id: pid,
    nombre: p.nombre || 'Producto',
    codigo_barras: p.codigo_barras || '—',
    stock_actual: intVal(p.stock, 0),
    cantidad: 1,
    presentacion: p.unidad || 'Unidad',
    costo: costo,
    costo_iva: costoIva,
    margen: margen,
    precio_venta: pVenta > 0 ? +pVenta.toFixed(2) : +(costoIva * 1.25).toFixed(2),
    subtotal: +costo.toFixed(2),
    lote: '',
    vencimiento: ''
  });
  renderTable();
}

function cargarTodosStockBajo() {
  if (!stockBajoData.length) {
    alert('No hay productos con stock bajo en este momento.');
    return;
  }
  stockBajoData.forEach(p => addItem(p));
}

function removeItem(idx) {
  cart.splice(idx, 1);
  renderTable();
}

function limpiarTabla() {
  if (!cart.length) return;
  cart.length = 0;
  renderTable();
}

function stepCantidad(idx, delta) {
  const item = cart[idx];
  if (!item) return;
  item.cantidad = Math.max(1, intVal(item.cantidad, 1) + delta);
  item.subtotal = +(item.cantidad * item.costo).toFixed(2);
  renderTable();
}

function precioDesdeMargen(costoIva, margen) {
  const m = Math.min(99.9, num(margen, 0));
  return +(costoIva / (1 - (m / 100))).toFixed(2);
}

function updateRowCosto(idx, val) {
  const item = cart[idx];
  if (!item) return;
  const c = Math.max(0, num(val, 0));
  item.costo = c;
  item.costo_iva = +(c * 1.13).toFixed(4);
  item.precio_venta = precioDesdeMargen(item.costo_iva, item.margen);
  item.subtotal = +(item.cantidad * c).toFixed(2);
  renderTable();
}

function updateRowCostoIva(idx, val) {
  const item = cart[idx];
  if (!item) return;
  const ci = Math.max(0, num(val, 0));
  item.costo_iva = ci;
  item.costo = +(ci / 1.13).toFixed(4);
  item.precio_venta = precioDesdeMargen(ci, item.margen);
  item.subtotal = +(item.cantidad * item.costo).toFixed(2);
  renderTable();
}

function updateRowMargen(idx, val) {
  const item = cart[idx];
  if (!item) return;
  item.margen = Math.min(99.9, num(val, 0));
  item.precio_venta = precioDesdeMargen(item.costo_iva, item.margen);
  renderTable();
}

function updateRowPVenta(idx, val) {
  const item = cart[idx];
  if (!item) return;
  const pv = Math.max(0, num(val, 0));
  item.precio_venta = pv;
  item.margen = pv > 0 ? +(((pv - item.costo_iva) / pv) * 100).toFixed(2) : 0;
  renderTable();
}

function updateRowField(idx, field, val) {
  const item = cart[idx];
  if (!item) return;
  if (field === 'cantidad') {
    item.cantidad = Math.max(1, intVal(val, 1));
    item.subtotal = +(item.cantidad * item.costo).toFixed(2);
    renderTable();
  } else {
    item[field] = val;
  }
}

function toggleLotesVencimiento() {
  const chk = byId('chkLotesVenc');
  const table = byId('compraTable');
  if (table) table.classList.toggle('no-lotes', chk ? !chk.checked : false);
}

function sincronizarModoCosto() {
  const sel = byId('actualizarCostoSelect');
  const hidden = byId('actualizarCostoInput');
  if (sel && hidden) hidden.value = sel.value;
}

function emptyRowHtml() {
  let chips = '';
  if (stockBajoData.length) {
    chips = '<div class="low-stock-grid">' + stockBajoData.map((sb, i) => `
      <div class="low-stock-chip">
        <div class="low-stock-top">
          <strong>${esc(sb.nombre)}</strong>
          <button type="button" class="add" onclick="addStockItem(${i})">+ Ingresar</button>
        </div>
        <span class="sub">Stock: <span class="low">${intVal(sb.stock, 0)}</span> · Costo: ${money(sb.precio_compra)}</span>
      </div>`).join('') + '</div>';
  }
  return `<tr id="emptyRow">
    <td colspan="11" class="cp-empty">
      <div class="cp-empty-text">Aún no hay productos en la entrada. Busca arriba o agrega con 1 clic los productos con menor existencia:</div>
      ${chips}
    </td>
  </tr>`;
}

function renderTable() {
  const tbody = byId('compraBody');
  if (!cart.length) {
    tbody.innerHTML = emptyRowHtml();
    byId('lblLineas').textContent = '0';
    byId('lblUnidades').textContent = '0';
    byId('btnLimpiarTabla').disabled = true;
    recalcTotals();
    return;
  }

  let html = '';
  let unidades = 0;
  cart.forEach((it, idx) => {
    unidades += it.cantidad;
    const stockActual = intVal(it.stock_actual, 0);
    const stockDespues = stockActual + intVal(it.cantidad, 0);
    const pres = PRESENTACIONES.slice();
    if (!pres.some(x => x.v === it.presentacion)) pres.unshift({ v: it.presentacion, l: it.presentacion });

    html += `
      <tr>
        <td>
          <div class="cp-prod-name">${esc(it.nombre)}</div>
          <div class="cp-prod-sub">
            <span>${esc(it.codigo_barras || '—')}</span>
            <span>· Stock: ${stockActual} → <span class="up">${stockDespues}</span></span>
          </div>
        </td>
        <td>
          <div class="cp-stepper">
            <button type="button" onclick="stepCantidad(${idx}, -1)" aria-label="Disminuir cantidad">−</button>
            <input type="number" min="1" value="${it.cantidad}" onchange="updateRowField(${idx}, 'cantidad', this.value)" aria-label="Cantidad">
            <button type="button" onclick="stepCantidad(${idx}, 1)" aria-label="Aumentar cantidad">+</button>
          </div>
        </td>
        <td>
          <select class="ct-input" onchange="updateRowField(${idx}, 'presentacion', this.value)" aria-label="Presentación">
            ${pres.map(pr => `<option value="${esc(pr.v)}" ${it.presentacion === pr.v ? 'selected' : ''}>${esc(pr.l)}</option>`).join('')}
          </select>
        </td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${num(it.costo, 0).toFixed(2)}" onchange="updateRowCosto(${idx}, this.value)" aria-label="Costo"></td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${num(it.costo_iva, 0).toFixed(2)}" onchange="updateRowCostoIva(${idx}, this.value)" aria-label="Costo con IVA"></td>
        <td><input type="number" step="0.1" class="ct-input cp-margin-input" value="${num(it.margen, 0)}" onchange="updateRowMargen(${idx}, this.value)" aria-label="Margen"></td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${num(it.precio_venta, 0).toFixed(2)}" onchange="updateRowPVenta(${idx}, this.value)" aria-label="Precio venta"></td>
        <td class="cp-subtotal">${money(it.subtotal)}</td>
        <td><input type="text" class="ct-input" placeholder="LOT-001" value="${esc(it.lote)}" oninput="updateRowField(${idx}, 'lote', this.value)" aria-label="Lote"></td>
        <td><input type="date" class="ct-input" value="${esc(it.vencimiento)}" onchange="updateRowField(${idx}, 'vencimiento', this.value)" aria-label="Vencimiento"></td>
        <td style="text-align:center">
          <button type="button" class="cp-icon-btn" onclick="removeItem(${idx})" title="Quitar producto" aria-label="Quitar producto">
            <i class="fa-solid fa-trash-can"></i>
          </button>
        </td>
      </tr>`;
  });

  tbody.innerHTML = html;
  byId('lblLineas').textContent = cart.length;
  byId('lblUnidades').textContent = unidades;
  byId('btnLimpiarTabla').disabled = false;
  recalcTotals();
}

function recalcTotals() {
  const sumas = cart.reduce((s, i) => s + num(i.subtotal, 0), 0);
  const tipoDoc = byId('tipoDocSelect').value;
  const iva = (tipoDoc === 'Credito Fiscal' || tipoDoc === 'Factura') ? +(sumas * 0.13).toFixed(2) : 0;
  const perc = Math.max(0, num(byId('inputPercepcion').value, 0));
  const ret = Math.max(0, num(byId('inputRetencion').value, 0));
  const total = Math.max(0, sumas + iva + perc - ret);

  byId('lblSumas').textContent = money(sumas);
  byId('lblIva').textContent = money(iva);
  byId('lblTotal').textContent = money(total);

  const tfEl = byId('inputTotalFactura');
  const diffEl = byId('lblDiferenciaFactura');
  if (diffEl) {
    const tf = tfEl ? Math.max(0, num(tfEl.value, 0)) : 0;
    if (tf > 0 && (sumas > 0 || total > 0)) {
      const diff = +(tf - total).toFixed(2);
      if (Math.abs(diff) < 0.005) {
        diffEl.textContent = 'Coincide con el total de la compra';
        diffEl.className = 'cp-invoice-diff is-ok';
      } else {
        diffEl.textContent = 'Diferencia con la factura: ' + money(diff);
        diffEl.className = 'cp-invoice-diff is-warn';
      }
      diffEl.hidden = false;
    } else {
      diffEl.hidden = true;
      diffEl.textContent = '';
    }
  }
}

function aplicarPorcentaje(id) {
  const sumas = cart.reduce((s, i) => s + num(i.subtotal, 0), 0);
  const el = byId(id);
  if (!el) return;
  el.value = (sumas * 0.01).toFixed(2);
  recalcTotals();
}

/* ── Adjunto de factura ────────────────────────────────── */
function onAdjuntoChange(input) {
  const file = input && input.files && input.files[0];
  const lbl = byId('adjuntoLabel');
  const clear = byId('adjuntoClear');
  const btn = byId('btnAdjunto');
  if (!lbl || !clear || !btn) return;
  if (file) {
    const name = file.name.length > 30 ? file.name.slice(0, 27) + '…' : file.name;
    lbl.textContent = name;
    btn.classList.add('has-file');
    clear.hidden = false;
  } else {
    lbl.textContent = 'Adjuntar factura PDF/foto';
    btn.classList.remove('has-file');
    clear.hidden = true;
  }
}
function quitarAdjunto() {
  const input = byId('adjuntoInput');
  if (input) input.value = '';
  onAdjuntoChange(input);
}

/* ── Borrador (localStorage) ───────────────────────────── */
function getSelectVal(id) {
  const el = byId(id);
  return el ? el.value : '';
}
function setSelectVal(id, val) {
  const el = byId(id);
  if (!el || val == null) return;
  if (el.tagName === 'SELECT' && Array.from(el.options).some(o => o.value === String(val))) el.value = String(val);
}
function mostrarAviso(texto) {
  byId('draftNoticeText').textContent = texto;
  byId('draftNotice').classList.add('is-visible');
}
function ocultarAviso() {
  byId('draftNotice').classList.remove('is-visible');
}
function leerBorrador() {
  try {
    const raw = localStorage.getItem(DRAFT_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch (e) {
    return null;
  }
}
function fechaBonita(iso) {
  try {
    const d = new Date(iso);
    if (isNaN(d.getTime())) return '';
    return d.toLocaleDateString('es-SV', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
           d.toLocaleTimeString('es-SV', { hour: '2-digit', minute: '2-digit' });
  } catch (e) {
    return '';
  }
}

function guardarBorrador() {
  const draft = {
    saved_at: new Date().toISOString(),
    cart: cart,
    concepto: getSelectVal('conceptoSelect'),
    tipo_documento: getSelectVal('tipoDocSelect'),
    modo_documento: byId('modoDocumentoInput') ? byId('modoDocumentoInput').value : 'fisico',
    numero_documento: (byId('numeroDocumento') || {}).value || '',
    codigo_generacion: (byId('codigoGeneracion') || {}).value || '',
    proveedor_id: getSelectVal('proveedorSelect'),
    fecha_documento: (byId('fechaDocumento') || {}).value || HOY_DEFAULT,
    fecha_ingreso: (byId('fechaIngreso') || {}).value || HOY_DEFAULT,
    condicion_pago: getSelectVal('condicionPagoSelect'),
    bodega: getSelectVal('bodegaSelect'),
    orden_compra: (byId('ordenCompra') || {}).value || '',
    recibe_bodega: (byId('recibeBodega') || {}).value || '',
    notas: (byId('notasInput') || {}).value || '',
    percepcion: (byId('inputPercepcion') || {}).value || '0.00',
    retencion: (byId('inputRetencion') || {}).value || '0.00',
    total_factura: (byId('inputTotalFactura') || {}).value || '0.00',
    actualizar_costo: getSelectVal('actualizarCostoSelect') || 'ultimo',
    lotes_vencimiento: byId('chkLotesVenc') ? byId('chkLotesVenc').checked : true
  };
  try {
    localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
  } catch (e) {
    console.error(e);
    alert('No se pudo guardar el borrador en este navegador.');
    return;
  }
  const totalLineas = cart.reduce((s, i) => s + num(i.subtotal, 0), 0);
  mostrarAviso('Borrador guardado · ' + cart.length + ' ' + (cart.length === 1 ? 'línea' : 'líneas') + ' · ' + money(totalLineas));
}

function normalizarItem(it) {
  const costo = Math.max(0, num(it.costo, 0));
  const cantidad = Math.max(1, intVal(it.cantidad, 1));
  return {
    producto_id: it.producto_id,
    nombre: (it.nombre || 'Producto').toString(),
    codigo_barras: (it.codigo_barras || '—').toString(),
    stock_actual: intVal(it.stock_actual, 0),
    cantidad: cantidad,
    presentacion: (it.presentacion || 'Unidad').toString(),
    costo: costo,
    costo_iva: Math.max(0, num(it.costo_iva, +(costo * 1.13).toFixed(4))),
    margen: num(it.margen, 25),
    precio_venta: Math.max(0, num(it.precio_venta, 0)),
    subtotal: +(cantidad * costo).toFixed(2),
    lote: (it.lote || '').toString(),
    vencimiento: (it.vencimiento || '').toString()
  };
}

function restaurarBorrador() {
  const d = leerBorrador();
  if (!d || typeof d !== 'object') return;

  setSelectVal('conceptoSelect', d.concepto);
  badgeConcepto();
  setSelectVal('tipoDocSelect', d.tipo_documento);
  setModoDocumento(d.modo_documento === 'dte' ? 'dte' : 'fisico');
  if (byId('numeroDocumento')) byId('numeroDocumento').value = d.numero_documento || '';
  if (byId('codigoGeneracion')) byId('codigoGeneracion').value = d.codigo_generacion || '';
  setProveedor(d.proveedor_id || '');
  if (byId('fechaDocumento')) byId('fechaDocumento').value = d.fecha_documento || HOY_DEFAULT;
  if (byId('fechaIngreso')) byId('fechaIngreso').value = d.fecha_ingreso || HOY_DEFAULT;
  setSelectVal('condicionPagoSelect', d.condicion_pago);
  setSelectVal('bodegaSelect', d.bodega);
  if (byId('ordenCompra')) byId('ordenCompra').value = d.orden_compra || '';
  if (byId('recibeBodega')) byId('recibeBodega').value = d.recibe_bodega != null ? d.recibe_bodega : RECIBE_DEFAULT;
  if (byId('notasInput')) byId('notasInput').value = d.notas || '';
  if (byId('inputPercepcion')) byId('inputPercepcion').value = num(d.percepcion, 0).toFixed(2);
  if (byId('inputRetencion')) byId('inputRetencion').value = num(d.retencion, 0).toFixed(2);
  if (byId('inputTotalFactura')) byId('inputTotalFactura').value = num(d.total_factura, 0).toFixed(2);
  if (byId('chkLotesVenc')) byId('chkLotesVenc').checked = d.lotes_vencimiento !== false;
  toggleLotesVencimiento();
  setSelectVal('actualizarCostoSelect', d.actualizar_costo || 'ultimo');
  sincronizarModoCosto();

  if (Array.isArray(d.cart)) {
    d.cart.forEach(it => {
      if (it && it.producto_id != null) cart.push(normalizarItem(it));
    });
  }
  renderTable();

  const f = fechaBonita(d.saved_at).replace(/\.+$/, '');
  mostrarAviso('Borrador restaurado' + (f ? ' del ' + f + '.' : '.'));
}

function descartarBorrador() {
  try { localStorage.removeItem(DRAFT_KEY); } catch (e) { /* ignore */ }
  cart.length = 0;
  setSelectVal('conceptoSelect', 'COMPRA');
  badgeConcepto();
  setSelectVal('tipoDocSelect', 'Credito Fiscal');
  setModoDocumento('fisico');
  if (byId('numeroDocumento')) byId('numeroDocumento').value = '';
  if (byId('codigoGeneracion')) byId('codigoGeneracion').value = '';
  setProveedor('');
  if (byId('fechaDocumento')) byId('fechaDocumento').value = HOY_DEFAULT;
  if (byId('fechaIngreso')) byId('fechaIngreso').value = HOY_DEFAULT;
  setSelectVal('condicionPagoSelect', 'Contado');
  setSelectVal('bodegaSelect', 'Bodega Principal');
  if (byId('ordenCompra')) byId('ordenCompra').value = '';
  if (byId('recibeBodega')) byId('recibeBodega').value = RECIBE_DEFAULT;
  if (byId('notasInput')) byId('notasInput').value = '';
  if (byId('inputPercepcion')) byId('inputPercepcion').value = '0.00';
  if (byId('inputRetencion')) byId('inputRetencion').value = '0.00';
  if (byId('inputTotalFactura')) byId('inputTotalFactura').value = '0.00';
  if (byId('chkLotesVenc')) byId('chkLotesVenc').checked = true;
  toggleLotesVencimiento();
  setSelectVal('actualizarCostoSelect', 'ultimo');
  sincronizarModoCosto();
  quitarAdjunto();
  ocultarAviso();
  renderTable();
}

/* ── Envío y atajos de teclado ─────────────────────────── */
document.getElementById('compraForm').addEventListener('submit', function (e) {
  const btn = byId('btnGuardar');
  if (btn && btn.disabled) {
    e.preventDefault();
    return;
  }
  if (!cart.length) {
    e.preventDefault();
    alert('Agrega al menos un producto a la entrada de inventario.');
    searchInput.focus();
    return;
  }
  const adjInput = byId('adjuntoInput');
  const adjFile = adjInput && adjInput.files && adjInput.files[0];
  if (adjFile) {
    const extOk = /\.(pdf|jpe?g|png|webp)$/i.test(adjFile.name || '');
    if (!extOk || adjFile.size > 10 * 1024 * 1024) {
      e.preventDefault();
      alert('El adjunto debe ser un PDF o imagen (JPG, PNG o WEBP) de máximo 10 MB.');
      return;
    }
  }
  const lotesOn = !byId('chkLotesVenc') || byId('chkLotesVenc').checked;
  const payload = lotesOn ? cart : cart.map(it => Object.assign({}, it, { lote: '', vencimiento: '' }));
  byId('itemsInput').value = JSON.stringify(payload);
  byId('actualizarCostoInput').value = getSelectVal('actualizarCostoSelect') || 'ultimo';
  byId('modoDocumentoInput').value = byId('modoDocumentoInput').value === 'dte' ? 'dte' : 'fisico';
  /* El borrador se conserva hasta que el listado confirme la compra guardada,
     para no perder lo escrito si el servidor rechaza el formulario. */
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando Compra...';
  }
});

document.addEventListener('keydown', function (e) {
  if (e.key === 'F2') {
    e.preventDefault();
    if (searchInput) { searchInput.focus(); searchInput.select(); }
  } else if (e.key === 'F9') {
    e.preventDefault();
    const form = byId('compraForm');
    if (!form) return;
    if (typeof form.requestSubmit === 'function') form.requestSubmit();
    else form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
  }
});

/* ── Inicio ────────────────────────────────────────────── */
document.getElementById('conceptoSelect').addEventListener('change', badgeConcepto);
document.querySelectorAll('[data-modo-doc]').forEach(function (btn) {
  btn.addEventListener('click', function () { setModoDocumento(btn.dataset.modoDoc); });
});

const provBuscar = byId('proveedorBuscar');
const provDrop = byId('proveedorDrop');
if (provBuscar && provDrop) {
  provBuscar.addEventListener('focus', function () {
    renderProveedorDrop(byId('proveedorSelect').value ? '' : this.value);
  });
  provBuscar.addEventListener('input', function () {
    const hidden = byId('proveedorSelect');
    if (hidden.value && this.value !== proveedorEtiqueta(hidden.value)) hidden.value = '';
    renderProveedorDrop(this.value);
  });
  provBuscar.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      if (provDrop.classList.contains('is-open')) {
        const opt = provDrop.querySelector('.cp-combo-opt');
        if (opt) opt.click();
      }
    } else if (e.key === 'Escape') {
      cerrarProveedorDrop();
      this.blur();
    }
  });
  provDrop.addEventListener('mousedown', function (e) { e.preventDefault(); });
  provDrop.addEventListener('click', function (e) {
    const opt = e.target.closest('.cp-combo-opt');
    if (!opt) return;
    setProveedor(opt.dataset.provId || '');
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('#proveedorCombo')) cerrarProveedorDrop();
  });
}

setModoDocumento('fisico');
toggleLotesVencimiento();
sincronizarModoCosto();
badgeConcepto();
renderTable();
if (leerBorrador()) restaurarBorrador();
</script>
@endpush
@endsection
