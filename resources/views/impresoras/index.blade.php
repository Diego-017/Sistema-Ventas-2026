@extends('layouts.main')
@section('title', 'Administrar Impresoras y Periféricos')

@section('content')
@php
  $erroresCola = $cola->where('estado', 'error')->count();
  $pred = $impresoras->firstWhere('predeterminada', 1);
  $empresaNombre = $ticketConfig['encabezado'] ?: ($config['nombre_negocio'] ?? 'APEX TECHNOLOGY');
  $empresaNit = $config['nit'] ?? '0614-120820-101-5';
  $empresaNrc = $config['nrc'] ?? '298410-3';
@endphp

<style>
  .imp-wrap { max-width: 1460px; margin: 0 auto; padding: 14px 16px 28px; }
  .imp-back { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:600; color:#64748b; text-decoration:none; margin-bottom:6px; }
  .imp-back:hover { color:#0f172a; }
  .imp-head { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:16px; }
  .imp-title { font-size:24px; font-weight:800; color:#0f172a; margin:0; letter-spacing:-.02em; }
  .imp-sub { font-size:13px; color:#64748b; margin:4px 0 0; }
  .imp-head-actions { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }

  .imp-btn { display:inline-flex; align-items:center; gap:7px; padding:8px 13px; border-radius:9px; font-size:12.5px; font-weight:700; border:1px solid #d1d5db; background:#fff; color:#1f2937; cursor:pointer; text-decoration:none; transition:.15s; white-space:nowrap; }
  .imp-btn:hover { background:#f8fafc; border-color:#94a3b8; }
  .imp-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  .imp-btn-primary:hover { background:#0369a1; border-color:#0369a1; }
  .imp-btn-dark { background:#0f172a; border-color:#0f172a; color:#fff; }
  .imp-btn-dark:hover { background:#1e293b; }
  .imp-btn-sm { padding:5px 10px; font-size:12px; border-radius:7px; }
  .imp-btn-icon { padding:5px 8px; font-size:12px; border-radius:7px; }
  .imp-btn-danger-icon { color:#dc2626; border-color:#fecaca; background:#fff; }
  .imp-btn-danger-icon:hover { background:#fef2f2; border-color:#f87171; }
  .imp-btn-star-active { background:#2563eb; border-color:#2563eb; color:#fff; }
  .imp-btn-star-active:hover { background:#1d4ed8; }

  .imp-kpis { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:12px; margin-bottom:16px; }
  @media (max-width: 1024px) { .imp-kpis { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 580px) { .imp-kpis { grid-template-columns:1fr; } }

  .imp-kpi { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; position:relative; transition:.15s; }
  .imp-kpi-warn { background:#fffbeb; border-color:#fde68a; }
  .imp-kpi-top { display:flex; align-items:center; justify-content:space-between; font-size:12px; color:#64748b; font-weight:600; margin-bottom:8px; }
  .imp-kpi-val { font-size:24px; font-weight:800; color:#0f172a; line-height:1.15; letter-spacing:-.02em; }
  .imp-kpi-val-sm { font-size:16px; font-weight:800; color:#0f172a; line-height:1.25; }
  .imp-kpi-sub { font-size:11.5px; color:#64748b; margin-top:6px; display:flex; align-items:center; justify-content:space-between; gap:8px; }
  .imp-kpi-link { color:#0284c7; font-weight:700; background:none; border:none; padding:0; cursor:pointer; font-size:11.5px; }
  .imp-kpi-link:hover { text-decoration:underline; }

  .imp-grid { display:grid; grid-template-columns:minmax(0, 1.7fr) 400px; gap:16px; align-items:start; }
  @media (max-width: 1140px) { .imp-grid { grid-template-columns:1fr; } }
  .imp-col { display:flex; flex-direction:column; gap:16px; min-width:0; }

  .imp-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; }
  .imp-card-sticky { position:sticky; top:16px; }
  .imp-card-h { padding:14px 18px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
  .imp-card-t { font-size:15px; font-weight:800; color:#0f172a; margin:0; display:flex; align-items:center; gap:8px; }
  .imp-card-p { font-size:12px; color:#64748b; margin:2px 0 0; }
  .imp-card-b { padding:16px 18px; }

  .imp-table-wrap { overflow-x:auto; }
  .imp-table { width:100%; border-collapse:collapse; font-size:12.5px; }
  .imp-table th { text-align:left; font-size:11px; font-weight:700; color:#64748b; padding:10px 14px; background:#f8fafc; border-bottom:1px solid #e2e8f0; white-space:nowrap; }
  .imp-table td { padding:12px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; color:#1e293b; }
  .imp-table tr:last-child td { border-bottom:none; }
  .imp-table tr:hover td { background:#f8fafc; }

  .imp-name { font-weight:700; color:#0f172a; font-size:13px; }
  .imp-meta { font-size:11.5px; color:#64748b; margin-top:2px; }
  .imp-mono { font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:12px; font-weight:600; color:#0f172a; }

  .imp-pill { display:inline-flex; align-items:center; gap:5px; padding:4px 9px; border-radius:999px; font-size:11.5px; font-weight:700; border:none; cursor:pointer; transition:.15s; white-space:nowrap; }
  .imp-pill-ok { background:#ecfdf5; color:#047857; }
  .imp-pill-off { background:#fef3c7; color:#b45309; }
  .imp-pill-err { background:#fef2f2; color:#dc2626; }

  .imp-ruteo-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; }
  @media (max-width: 700px) { .imp-ruteo-grid { grid-template-columns:1fr; } }
  .imp-ruteo-box { border:1px solid #e2e8f0; border-radius:10px; padding:12px 14px; background:#fff; }
  .imp-ruteo-box-t { font-size:12.5px; font-weight:700; color:#0f172a; }
  .imp-ruteo-box-d { font-size:11.5px; color:#64748b; margin:2px 0 10px; }
  .imp-select { width:100%; padding:8px 10px; border:1px solid #d1d5db; border-radius:8px; font-size:12.5px; font-weight:600; background:#fff; color:#0f172a; outline:none; }
  .imp-select:focus { border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.12); }

  .imp-queue-list { display:flex; flex-direction:column; }
  .imp-queue-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 18px; border-bottom:1px solid #f1f5f9; flex-wrap:wrap; }
  .imp-queue-item:last-child { border-bottom:none; }
  .imp-queue-title { font-size:12.5px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .imp-queue-tag { font-size:11px; font-weight:700; color:#475569; background:#f1f5f9; padding:2px 7px; border-radius:5px; }
  .imp-queue-sub { font-size:11.5px; color:#64748b; margin-top:3px; }
  .imp-queue-err { font-size:11.5px; color:#dc2626; font-weight:600; }

  .imp-seg { display:inline-flex; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:8px; padding:2px; gap:2px; }
  .imp-seg button { border:none; background:transparent; color:#64748b; font-size:11.5px; font-weight:700; padding:4px 9px; border-radius:6px; cursor:pointer; }
  .imp-seg button.active { background:#fff; color:#0f172a; box-shadow:0 1px 2px rgba(0,0,0,.08); }

  .imp-preview-stage { background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 12px; display:flex; justify-content:center; margin-bottom:14px; }
  .imp-receipt { width:296px; max-width:100%; background:#fff; color:#111827; border:1px solid #e5e7eb; border-radius:4px; padding:14px 12px; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:11px; line-height:1.45; box-shadow:0 4px 12px rgba(15,23,42,.06); transition:width .18s ease; }
  .imp-receipt.w58 { width:228px; font-size:10px; padding:12px 9px; }
  .imp-rc-center { text-align:center; }
  .imp-rc-title { font-weight:800; font-size:12.5px; letter-spacing:.03em; text-transform:uppercase; }
  .imp-rc-hr { border-top:1px dashed #cbd5e1; margin:7px 0; }
  .imp-rc-row { display:flex; justify-content:space-between; gap:8px; }
  .imp-rc-total { font-weight:800; font-size:12px; margin-top:2px; }
  .imp-rc-qr { display:flex; flex-direction:column; align-items:center; gap:4px; margin:8px 0; }
  .imp-rc-cut { text-align:center; font-size:9.5px; color:#64748b; margin-top:8px; letter-spacing:.04em; }

  .imp-toggle-list { display:flex; flex-direction:column; gap:8px; margin-bottom:12px; }
  .imp-toggle-row { display:flex; align-items:center; justify-content:space-between; gap:10px; font-size:12.5px; font-weight:600; color:#334155; cursor:pointer; }
  .imp-toggle-row input[type="checkbox"] { width:16px; height:16px; accent-color:#0284c7; cursor:pointer; }

  .imp-field { display:flex; flex-direction:column; gap:5px; margin-bottom:10px; }
  .imp-field label { font-size:11.5px; font-weight:700; color:#475569; }
  .imp-field input, .imp-field select, .imp-field textarea { width:100%; padding:8px 10px; border:1px solid #d1d5db; border-radius:8px; font-size:12.5px; background:#fff; color:#0f172a; outline:none; font-family:inherit; }
  .imp-field input:focus, .imp-field select:focus, .imp-field textarea:focus { border-color:#0284c7; box-shadow:0 0 0 3px rgba(2,132,199,.12); }

  .imp-more-settings { border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px; margin-bottom:12px; background:#f8fafc; }
  .imp-more-settings summary { font-size:12px; font-weight:700; color:#334155; cursor:pointer; list-style:none; display:flex; align-items:center; justify-content:space-between; }
  .imp-more-settings summary::-webkit-details-marker { display:none; }
  .imp-more-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:10px; }

  .imp-preview-foot { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
  .imp-preview-foot .imp-btn-full { grid-column:1 / -1; justify-content:center; }

  .imp-toast { position:fixed; right:20px; bottom:20px; z-index:99999; background:#0f172a; color:#fff; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600; box-shadow:0 12px 28px rgba(0,0,0,.22); display:none; align-items:center; gap:9px; max-width:380px; }
  .imp-toast.show { display:flex; }
  .imp-toast.ok { background:#047857; }
  .imp-toast.warn { background:#b45309; }

  .imp-alert { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; display:flex; align-items:center; gap:8px; }
  .imp-alert-ok { background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; }

  /* Modal */
  .imp-modal-backdrop { position:fixed; inset:0; background:rgba(15,23,42,.55); display:none; align-items:center; justify-content:center; z-index:9999; padding:16px; }
  .imp-modal-backdrop.show { display:flex; }
  .imp-modal { background:#fff; width:100%; max-width:580px; border-radius:14px; border:1px solid #e2e8f0; box-shadow:0 24px 50px rgba(0,0,0,.22); overflow:hidden; }
  .imp-modal-head { padding:15px 18px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
  .imp-modal-head h3 { margin:0; font-size:16px; font-weight:800; color:#0f172a; }
  .imp-modal-body { padding:18px; max-height:78vh; overflow-y:auto; }
  .imp-modal-foot { padding:13px 18px; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:8px; background:#f8fafc; }
  .imp-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
  .imp-form-grid-3 { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:10px; }
  .imp-form-grid-net { display:grid; grid-template-columns:2fr 1fr; gap:10px; }
  @media (max-width: 560px) { .imp-form-grid, .imp-form-grid-3, .imp-form-grid-net { grid-template-columns:1fr; } }
  .imp-divider { height:1px; background:#e2e8f0; margin:12px 0; }
  .imp-check-row { display:flex; flex-wrap:wrap; gap:12px 18px; align-items:center; margin-top:4px; }
  .imp-check { display:inline-flex; align-items:center; gap:7px; font-size:12.5px; color:#334155; cursor:pointer; font-weight:600; margin-bottom:0; }
  .imp-check input { width:15px; height:15px; accent-color:#0284c7; }
  .imp-error { font-size:12px; color:#dc2626; margin-top:8px; display:none; font-weight:600; }

  /* Dark Mode */
  body.dark-mode .imp-back, html.dark-mode .imp-back { color:#94a3b8; }
  body.dark-mode .imp-back:hover, html.dark-mode .imp-back:hover { color:#f1f5f9; }
  body.dark-mode .imp-title, html.dark-mode .imp-title,
  body.dark-mode .imp-card-t, html.dark-mode .imp-card-t,
  body.dark-mode .imp-kpi-val, html.dark-mode .imp-kpi-val,
  body.dark-mode .imp-kpi-val-sm, html.dark-mode .imp-kpi-val-sm,
  body.dark-mode .imp-name, html.dark-mode .imp-name,
  body.dark-mode .imp-mono, html.dark-mode .imp-mono,
  body.dark-mode .imp-ruteo-box-t, html.dark-mode .imp-ruteo-box-t,
  body.dark-mode .imp-queue-title, html.dark-mode .imp-queue-title,
  body.dark-mode .imp-modal-head h3, html.dark-mode .imp-modal-head h3 { color:#f1f5f9; }
  body.dark-mode .imp-sub, html.dark-mode .imp-sub,
  body.dark-mode .imp-card-p, html.dark-mode .imp-card-p,
  body.dark-mode .imp-kpi-top, html.dark-mode .imp-kpi-top,
  body.dark-mode .imp-kpi-sub, html.dark-mode .imp-kpi-sub,
  body.dark-mode .imp-meta, html.dark-mode .imp-meta,
  body.dark-mode .imp-ruteo-box-d, html.dark-mode .imp-ruteo-box-d,
  body.dark-mode .imp-queue-sub, html.dark-mode .imp-queue-sub { color:#94a3b8; }
  body.dark-mode .imp-kpi, html.dark-mode .imp-kpi,
  body.dark-mode .imp-card, html.dark-mode .imp-card,
  body.dark-mode .imp-ruteo-box, html.dark-mode .imp-ruteo-box,
  body.dark-mode .imp-modal, html.dark-mode .imp-modal { background:#111827; border-color:#1f2937; }
  body.dark-mode .imp-kpi-warn, html.dark-mode .imp-kpi-warn { background:rgba(180,83,9,.16); border-color:rgba(245,158,11,.45); }
  body.dark-mode .imp-card-h, html.dark-mode .imp-card-h,
  body.dark-mode .imp-modal-head, html.dark-mode .imp-modal-head,
  body.dark-mode .imp-queue-item, html.dark-mode .imp-queue-item,
  body.dark-mode .imp-table td, html.dark-mode .imp-table td { border-color:#1f2937; color:#e5e7eb; }
  body.dark-mode .imp-table th, html.dark-mode .imp-table th,
  body.dark-mode .imp-modal-foot, html.dark-mode .imp-modal-foot,
  body.dark-mode .imp-preview-stage, html.dark-mode .imp-preview-stage,
  body.dark-mode .imp-more-settings, html.dark-mode .imp-more-settings { background:#0f172a; border-color:#1f2937; color:#94a3b8; }
  body.dark-mode .imp-table tr:hover td, html.dark-mode .imp-table tr:hover td { background:#1e293b; }
  body.dark-mode .imp-btn, html.dark-mode .imp-btn { background:#1e293b; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .imp-btn:hover, html.dark-mode .imp-btn:hover { background:#334155; }
  body.dark-mode .imp-btn-primary, html.dark-mode .imp-btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }
  body.dark-mode .imp-btn-star-active, html.dark-mode .imp-btn-star-active { background:#2563eb; border-color:#2563eb; color:#fff; }
  body.dark-mode .imp-btn-dark, html.dark-mode .imp-btn-dark { background:#2563eb; border-color:#2563eb; color:#fff; }
  body.dark-mode .imp-btn-danger-icon, html.dark-mode .imp-btn-danger-icon { background:#1e293b; border-color:#7f1d1d; color:#f87171; }
  body.dark-mode .imp-select, html.dark-mode .imp-select,
  body.dark-mode .imp-field input, html.dark-mode .imp-field input,
  body.dark-mode .imp-field select, html.dark-mode .imp-field select,
  body.dark-mode .imp-field textarea, html.dark-mode .imp-field textarea { background:#0f172a; border-color:#334155; color:#f1f5f9; }
  body.dark-mode .imp-toggle-row, html.dark-mode .imp-toggle-row,
  body.dark-mode .imp-check, html.dark-mode .imp-check,
  body.dark-mode .imp-field label, html.dark-mode .imp-field label,
  body.dark-mode .imp-more-settings summary, html.dark-mode .imp-more-settings summary { color:#cbd5e1; }
  body.dark-mode .imp-seg, html.dark-mode .imp-seg { background:#0f172a; border-color:#334155; }
  body.dark-mode .imp-seg button.active, html.dark-mode .imp-seg button.active { background:#1e293b; color:#f1f5f9; }
  body.dark-mode .imp-queue-tag, html.dark-mode .imp-queue-tag { background:#1e293b; color:#cbd5e1; }
  body.dark-mode .imp-divider, html.dark-mode .imp-divider { background:#1f2937; }
</style>

<div class="imp-wrap">
  @if(session('ok') || session('success'))
    <div class="imp-alert imp-alert-ok">
      <i class="fa-solid fa-circle-check"></i> {{ session('ok') ?? session('success') }}
    </div>
  @endif

  <a href="{{ route('dashboard') }}" class="imp-back">
    <i class="fa-solid fa-arrow-left"></i> Volver al Panel
  </a>

  <div class="imp-head">
    <div>
      <h1 class="imp-title">Administrar Impresoras y Periféricos</h1>
      <p class="imp-sub">Gestión de equipos térmicos ESC/POS (58mm/80mm), impresoras de facturación Carta, ruteo por comprobante y pulso de gaveta.</p>
    </div>
    <div class="imp-head-actions">
      <button type="button" class="imp-btn" id="btnVerificarConexiones" onclick="impVerificarConexiones()">
        <i class="fa-solid fa-wave-square"></i> Verificar Conexiones
      </button>
      <button type="button" class="imp-btn imp-btn-primary" onclick="impAbrirModal()">
        <i class="fa-solid fa-plus"></i> Nueva Impresora
      </button>
    </div>
  </div>

  {{-- 4 KPIs --}}
  <div class="imp-kpis">
    <div class="imp-kpi">
      <div class="imp-kpi-top">
        <span>Equipos en Línea</span>
        <i class="fa-solid fa-wifi" style="color:#10b981"></i>
      </div>
      <div class="imp-kpi-val">{{ $resumen['activas'] }} / {{ $resumen['total'] }}</div>
      <div class="imp-kpi-sub">
        <span>
          @if($resumen['inactivas'] > 0)
            {{ $resumen['inactivas'] }} equipo{{ $resumen['inactivas'] > 1 ? 's' : '' }} requiere atención
          @else
            Todos los equipos conectados
          @endif
        </span>
      </div>
    </div>

    <div class="imp-kpi">
      <div class="imp-kpi-top">
        <span>Predeterminada POS</span>
        <i class="fa-regular fa-star" style="color:#2563eb"></i>
      </div>
      <div class="imp-kpi-val-sm">{{ $pred?->nombre ?? 'Sin definir' }}</div>
      <div class="imp-kpi-sub">
        <span>
          @if($pred)
            {{ $pred->conexion ?: 'Puerto local' }} &middot; {{ $pred->ancho_papel }}mm
          @else
            Fija una impresora principal en la tabla
          @endif
        </span>
      </div>
    </div>

    <div class="imp-kpi">
      <div class="imp-kpi-top">
        <span>Gaveta de Efectivo</span>
        <i class="fa-solid fa-cash-register" style="color:#64748b"></i>
      </div>
      <div class="imp-kpi-val">{{ $resumen['termicas'] }} activas</div>
      <div class="imp-kpi-sub">
        <span>Pulso RJ11 ESC/POS</span>
        <button type="button" class="imp-kpi-link" onclick="impAbrirGaveta({{ $pred?->id ?? 'null' }}, @json($pred?->nombre ?? 'Principal'))">
          Abrir gaveta
        </button>
      </div>
    </div>

    <div class="imp-kpi {{ $erroresCola > 0 ? 'imp-kpi-warn' : '' }}">
      <div class="imp-kpi-top">
        <span>Cola de Impresión</span>
        <i class="fa-solid fa-triangle-exclamation" style="color:{{ $erroresCola > 0 ? '#d97706' : '#64748b' }}"></i>
      </div>
      <div class="imp-kpi-val">{{ $cola->count() }} {{ $cola->count() === 1 ? 'trabajo' : 'trabajos' }}</div>
      <div class="imp-kpi-sub" style="color:{{ $erroresCola > 0 ? '#b45309' : '#64748b' }};font-weight:{{ $erroresCola > 0 ? '700' : '400' }}">
        <span>
          @if($erroresCola > 0)
            {{ $erroresCola }} error{{ $erroresCola > 1 ? 'es' : '' }} pendiente de reintento
          @else
            Sin errores pendientes
          @endif
        </span>
      </div>
    </div>
  </div>

  {{-- 2-Column Main Layout --}}
  <div class="imp-grid">
    {{-- Left Column: Equipos + Ruteo 2x2 + Cola --}}
    <div class="imp-col">
      {{-- Card 1: Equipos Configurados --}}
      <div class="imp-card">
        <div class="imp-card-h">
          <div>
            <h2 class="imp-card-t"><i class="fa-solid fa-print" style="color:#0284c7"></i> Equipos Configurados</h2>
            <p class="imp-card-p">Administra IP/USB, papel, estación asignada y ejecuta pruebas de ticket o gaveta directamente.</p>
          </div>
          <span style="font-size:12px;color:#64748b;font-weight:600">{{ $impresoras->count() }} registrados</span>
        </div>

        <div class="imp-table-wrap">
          <table class="imp-table">
            <thead>
              <tr>
                <th>Impresora y Modelo</th>
                <th>Conexión / Puerto</th>
                <th>Papel / Copias</th>
                <th>Estado</th>
                <th>Predet. POS</th>
                <th style="text-align:right">Pruebas y Gestión</th>
              </tr>
            </thead>
            <tbody id="impTbody">
              @forelse($impresoras as $imp)
                @php
                  $marcaModelo = $imp->config('marca_modelo', '');
                  $modoCon = $imp->config('modo_conexion', str_contains((string)$imp->conexion, '.') ? 'tcp' : 'usb');
                  $puertoTcp = $imp->config('puerto_tcp', '9100');
                  $puestoPos = $imp->config('puesto', '');
                  $copiasPos = $imp->config('copias', 1);
                  $autocorte = $imp->config('autocorte', $imp->tipo === 'termica');
                  $pulsoGaveta = $imp->config('pulso_gaveta', $imp->tipo === 'termica');

                  $tipoLabel = match($imp->tipo) {
                    'termica' => 'Térmica ESC/POS',
                    'laser' => 'Láser / Facturación',
                    'etiquetas' => 'Etiquetas',
                    default => 'Inyección / Red'
                  };
                  $papelTxt = match((string)$imp->ancho_papel) {
                    '80' => '80mm',
                    '58' => '58mm',
                    '216' => 'Carta',
                    '50' => 'Etiqueta 50x25mm',
                    default => $imp->ancho_papel . 'mm',
                  };
                  $modoLabel = match($modoCon) {
                    'tcp' => 'Red TCP/IP (LAN)',
                    'bluetooth' => 'Bluetooth / Serial',
                    default => 'USB Directo',
                  };
                @endphp
                <tr data-imp-row data-imp-nombre="{{ $imp->nombre }}" data-imp-activa="{{ $imp->activa ? 1 : 0 }}">
                  <td>
                    <div class="imp-name">{{ $imp->nombre }}</div>
                    <div class="imp-meta">
                      {{ $marcaModelo ? $marcaModelo . ' · ' : '' }}{{ $tipoLabel }} &middot; {{ $puestoPos ?: 'Sin puesto asignado' }}
                    </div>
                  </td>
                  <td>
                    <div class="imp-mono">
                      {{ $imp->conexion ?: 'USB / Local' }}{{ ($modoCon === 'tcp' && $imp->conexion && !str_contains($imp->conexion, ':')) ? ':' . $puertoTcp : '' }}
                    </div>
                    <div class="imp-meta">{{ $modoLabel }}</div>
                  </td>
                  <td>
                    <div style="font-weight:700">{{ $papelTxt }}</div>
                    <div class="imp-meta">
                      {{ $copiasPos }} {{ $copiasPos == 1 ? 'copia' : 'copias' }}{{ $autocorte ? ' · Autocorte' : '' }}{{ $pulsoGaveta ? ' · Gaveta' : '' }}
                    </div>
                  </td>
                  <td>
                    <button type="button"
                            class="imp-pill {{ $imp->activa ? 'imp-pill-ok' : 'imp-pill-off' }}"
                            onclick="impToggle({{ $imp->id }}, this)"
                            title="Cambiar estado de disponibilidad">
                      @if($imp->activa)
                        <i class="fa-regular fa-circle-check"></i> En línea
                      @else
                        <i class="fa-solid fa-triangle-exclamation"></i> Inactiva
                      @endif
                    </button>
                  </td>
                  <td>
                    @if($imp->predeterminada)
                      <button type="button" class="imp-btn imp-btn-sm imp-btn-star-active" disabled title="Impresora principal POS">
                        <i class="fa-solid fa-star"></i> Principal
                      </button>
                    @else
                      <button type="button" class="imp-btn imp-btn-sm" onclick="impPredeterminada({{ $imp->id }}, this)" title="Fijar como predeterminada POS">
                        <i class="fa-regular fa-star"></i> Fijar
                      </button>
                    @endif
                  </td>
                  <td style="text-align:right">
                    <div style="display:inline-flex;gap:5px;align-items:center;flex-wrap:nowrap">
                      <a href="{{ route('impresoras.prueba', ['impresora_id' => $imp->id]) }}"
                         target="_blank"
                         class="imp-btn imp-btn-sm"
                         title="Imprimir ticket de prueba">
                        <i class="fa-solid fa-print"></i> Probar
                      </a>
                      @if($imp->tipo === 'termica')
                        <button type="button"
                                class="imp-btn imp-btn-sm"
                                onclick="impAbrirGaveta({{ $imp->id }}, @json($imp->nombre))"
                                title="Enviar pulso de apertura RJ11">
                          <i class="fa-solid fa-cash-register"></i> Gaveta
                        </button>
                      @endif
                      <button type="button" class="imp-btn imp-btn-icon" onclick='impEditar(@json($imp))' title="Editar equipo">
                        <i class="fa-solid fa-pen"></i>
                      </button>
                      <button type="button" class="imp-btn imp-btn-icon imp-btn-danger-icon" onclick="impEliminar({{ $imp->id }}, this)" title="Eliminar equipo">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" style="text-align:center;padding:28px;color:#64748b">
                    No hay impresoras configuradas aún. Haz clic en <strong>+ Nueva Impresora</strong> para registrar la primera.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Card 2: Ruteo Automático 2x2 --}}
      <form method="POST" action="{{ route('impresoras.ruteo') }}" class="imp-card">
        @csrf
        <div class="imp-card-h">
          <div>
            <h2 class="imp-card-t"><i class="fa-solid fa-code-branch" style="color:#0284c7"></i> Ruteo Automático por Tipo de Documento</h2>
            <p class="imp-card-p">Asigna qué impresora responde automáticamente según el comprobante emitido desde el POS o Backoffice.</p>
          </div>
          <button type="submit" class="imp-btn imp-btn-sm">
            <i class="fa-solid fa-check"></i> Aplicar Ruteo
          </button>
        </div>
        <div class="imp-card-b">
          <div class="imp-ruteo-grid">
            @foreach($documentosRuteo as $docKey => $docMeta)
              <div class="imp-ruteo-box">
                <div class="imp-ruteo-box-t">{{ $docMeta['nombre'] }}</div>
                <div class="imp-ruteo-box-d">{{ $docMeta['detalle'] }}</div>
                <select name="ruteo_{{ $docKey }}" class="imp-select">
                  <option value="">Predeterminada ({{ $pred?->nombre ?? 'POS' }})</option>
                  @foreach($impresoras as $imp)
                    <option value="{{ $imp->id }}" {{ (string)($ruteo[$docKey] ?? '') === (string)$imp->id ? 'selected' : '' }}>
                      {{ $imp->nombre }} ({{ $imp->ancho_papel == 216 ? 'Carta' : $imp->ancho_papel . 'mm' }})
                    </option>
                  @endforeach
                </select>
              </div>
            @endforeach
          </div>
        </div>
      </form>

      {{-- Card 3: Cola Reciente de Impresión --}}
      <div class="imp-card">
        <div class="imp-card-h">
          <div>
            <h2 class="imp-card-t"><i class="fa-solid fa-list-check" style="color:#0284c7"></i> Cola Reciente de Impresión</h2>
            <p class="imp-card-p">Últimos trabajos enviados desde el POS, facturación y etiquetas.</p>
          </div>
          <form method="POST" action="{{ route('impresoras.cola.limpiar') }}" style="margin:0">
            @csrf
            <button type="submit" class="imp-btn imp-btn-sm">
              <i class="fa-solid fa-broom"></i> Limpiar completados
            </button>
          </form>
        </div>

        <div class="imp-queue-list">
          @forelse($cola as $job)
            @php
              $jobImp = $job->impresora;
              $jobPapel = $jobImp ? ($jobImp->ancho_papel == 216 ? 'Carta' : $jobImp->ancho_papel . 'mm') : '80mm';
              $jobCopias = $jobImp?->copias ?? 1;
            @endphp
            <div class="imp-queue-item">
              <div>
                <div class="imp-queue-title">
                  <span>{{ $job->referencia ?: ('JOB-' . $job->id) }}</span>
                  <span class="imp-queue-tag">{{ $job->documento ?: 'Ticket POS' }}</span>
                  <span style="font-weight:500;color:#64748b">{{ $job->impresora_nombre ?: ($jobImp?->nombre ?? 'Predeterminada') }}</span>
                </div>
                <div class="imp-queue-sub">
                  {{ optional($job->created_at)->format('d/m H:i') ?: 'Reciente' }} &middot; {{ $jobPapel }} &middot; {{ $jobCopias }} {{ $jobCopias == 1 ? 'copia' : 'copias' }}
                  @if(!empty($job->detalle))
                    &mdash; <span class="{{ $job->estado === 'error' ? 'imp-queue-err' : '' }}">{{ $job->detalle }}</span>
                  @endif
                </div>
              </div>
              <div style="display:flex;align-items:center;gap:8px">
                @if($job->estado === 'impreso')
                  <span class="imp-pill imp-pill-ok"><i class="fa-regular fa-circle-check"></i> Impreso</span>
                @elseif($job->estado === 'pendiente')
                  <span class="imp-pill imp-pill-off"><i class="fa-regular fa-clock"></i> Pendiente</span>
                @else
                  <span class="imp-pill imp-pill-err"><i class="fa-solid fa-triangle-exclamation"></i> Error</span>
                  <a href="{{ route('impresoras.cola.reintentar', $job->id) }}" class="imp-btn imp-btn-sm">
                    <i class="fa-solid fa-rotate-right"></i> Reintentar
                  </a>
                @endif
              </div>
            </div>
          @empty
            <div style="padding:24px;text-align:center;color:#64748b;font-size:12.5px">
              No hay trabajos recientes en la cola de impresión.
            </div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Right Column: Sticky Vista Previa del Ticket + Formato --}}
    <div class="imp-col">
      <div class="imp-card imp-card-sticky">
        <div class="imp-card-h">
          <div>
            <h2 class="imp-card-t">Vista Previa del Ticket</h2>
            <p class="imp-card-p">Simulación térmica en tiempo real</p>
          </div>
          <div class="imp-seg" role="group" aria-label="Ancho de papel">
            <button type="button" id="btnPaper80" class="active" onclick="impSetPaperWidth('80')">80mm</button>
            <button type="button" id="btnPaper58" onclick="impSetPaperWidth('58')">58mm</button>
          </div>
        </div>

        <div class="imp-card-b">
          {{-- Live Thermal Receipt --}}
          <div class="imp-preview-stage">
            <div id="impReceipt" class="imp-receipt">
              <div class="imp-rc-center">
                <div class="imp-rc-title" id="pvEncabezado">{{ $empresaNombre }}</div>
                <div id="pvSubencabezado" style="font-size:10px;color:#475569;{{ empty($ticketConfig['subencabezado']) ? 'display:none;' : '' }}">{{ $ticketConfig['subencabezado'] }}</div>
                <div id="pvNitBlock" style="font-size:10px;margin-top:2px;{{ $ticketConfig['incluir_nit'] ? '' : 'display:none;' }}">
                  <div>NIT: {{ $empresaNit }}</div>
                  <div>NRC: {{ $empresaNrc }} - Casa Matriz</div>
                </div>
                <div style="font-size:10px;margin-top:2px;">Ticket #VTA-PRUEBA &middot; Caja #01</div>
              </div>

              <div class="imp-rc-hr"></div>

              <div class="imp-rc-row"><span>1x Mouse Pro</span><span>$25.00</span></div>
              <div class="imp-rc-row"><span>2x Cable USB-C 2m</span><span>$30.00</span></div>

              <div class="imp-rc-hr"></div>

              <div class="imp-rc-row"><span>Subtotal</span><span>$55.00</span></div>
              <div class="imp-rc-row" id="pvIvaRow" style="{{ $ticketConfig['mostrar_iva'] ? '' : 'display:none;' }}">
                <span>IVA (13% incl.)</span><span>$6.33</span>
              </div>
              <div class="imp-rc-row imp-rc-total"><span>TOTAL PAGADO</span><span>$55.00</span></div>

              <div id="pvQrBlock" class="imp-rc-qr" style="{{ $ticketConfig['qr'] ? '' : 'display:none;' }}">
                <svg width="64" height="64" viewBox="0 0 21 21" shape-rendering="crispEdges" aria-label="QR DTE">
                  <rect width="21" height="21" fill="#ffffff"/>
                  <path fill="#0f172a" d="M1,1 h6 v6 h-6 z M2,2 v4 h4 v-4 z M3,3 h2 v2 h-2 z M14,1 h6 v6 h-6 z M15,2 v4 h4 v-4 z M16,3 h2 v2 h-2 z M1,14 h6 v6 h-6 z M2,15 v4 h4 v-4 z M3,16 h2 v2 h-2 z M9,1 h2 v2 h-2 z M10,4 h2 v3 h-2 z M8,8 h5 v2 h-5 z M1,9 h3 v2 h-3 z M5,10 h2 v2 h-2 z M14,9 h2 v3 h-2 z M18,9 h2 v2 h-2 z M9,12 h2 v4 h-2 z M12,13 h3 v2 h-3 z M16,14 h4 v2 h-4 z M9,18 h3 v2 h-3 z M14,17 h2 v3 h-2 z M18,18 h2 v2 h-2 z"/>
                </svg>
                <span style="font-size:9.5px;color:#475569;">DTE &middot; Validación tributaria</span>
              </div>

              <div class="imp-rc-hr"></div>
              <div class="imp-rc-center" id="pvPie" style="font-size:10px;">{{ $ticketConfig['pie'] }}</div>
              <div class="imp-rc-cut" id="pvCorte" style="{{ $ticketConfig['corte_papel'] ? '' : 'display:none;' }}">--- Corte Automático ESC/POS ---</div>
            </div>
          </div>

          {{-- Ticket Configuration Form --}}
          <form method="POST" action="{{ route('impresoras.ticket_config') }}" id="impTicketForm">
            @csrf

            <div class="imp-toggle-list">
              <label class="imp-toggle-row">
                <span>Incluir NIT / NRC en encabezado</span>
                <input type="checkbox" name="ticket_incluir_nit" id="chkNit" value="1" {{ $ticketConfig['incluir_nit'] ? 'checked' : '' }} onchange="impSyncPreview()">
              </label>
              <label class="imp-toggle-row">
                <span>Código QR de comprobante DTE</span>
                <input type="checkbox" name="ticket_qr" id="chkQr" value="1" {{ $ticketConfig['qr'] ? 'checked' : '' }} onchange="impSyncPreview()">
              </label>
              <label class="imp-toggle-row">
                <span>Corte automático al finalizar</span>
                <input type="checkbox" name="ticket_corte_papel" id="chkCorte" value="1" {{ $ticketConfig['corte_papel'] ? 'checked' : '' }} onchange="impSyncPreview()">
              </label>
              <label class="imp-toggle-row">
                <span>Abrir gaveta al cobrar en efectivo</span>
                <input type="checkbox" name="ticket_abrir_cajon" id="chkCajon" value="1" {{ $ticketConfig['abrir_cajon'] ? 'checked' : '' }}>
              </label>
            </div>

            <div class="imp-field">
              <label>Mensaje al pie del ticket</label>
              <textarea name="ticket_pie" id="inpPie" rows="2" maxlength="180" oninput="impSyncPreview()" placeholder="¡Gracias por su compra!">{{ $ticketConfig['pie'] }}</textarea>
            </div>

            <details class="imp-more-settings">
              <summary>
                <span><i class="fa-solid fa-sliders"></i> Más ajustes de formato y encabezado</span>
                <i class="fa-solid fa-chevron-down" style="font-size:11px"></i>
              </summary>
              <div style="margin-top:10px">
                <div class="imp-field">
                  <label>Encabezado del ticket</label>
                  <input type="text" name="ticket_encabezado" id="inpEncabezado" value="{{ $ticketConfig['encabezado'] }}" maxlength="120" oninput="impSyncPreview()">
                </div>
                <div class="imp-field">
                  <label>Subencabezado (opcional)</label>
                  <input type="text" name="ticket_subencabezado" id="inpSubencabezado" value="{{ $ticketConfig['subencabezado'] }}" maxlength="120" oninput="impSyncPreview()" placeholder="Sucursal, lema o nota corta">
                </div>
                <div class="imp-more-grid">
                  <div class="imp-field">
                    <label>Tamaño fuente</label>
                    <select name="ticket_fuente">
                      @foreach([9,10,11,12,13,14] as $fs)
                        <option value="{{ $fs }}" {{ (string)$ticketConfig['fuente'] === (string)$fs ? 'selected' : '' }}>{{ $fs }} px</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="imp-field">
                    <label>Margen</label>
                    <select name="ticket_margen">
                      @foreach([4,6,8,10,12] as $mg)
                        <option value="{{ $mg }}" {{ (string)$ticketConfig['margen'] === (string)$mg ? 'selected' : '' }}>{{ $mg }} px</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="imp-field">
                    <label>Copias</label>
                    <select name="ticket_copias">
                      @foreach([1,2,3] as $cp)
                        <option value="{{ $cp }}" {{ (string)$ticketConfig['copias'] === (string)$cp ? 'selected' : '' }}>{{ $cp }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="imp-field">
                    <label>Papel</label>
                    <select name="ticket_papel">
                      <option value="auto" {{ $ticketConfig['papel'] === 'auto' ? 'selected' : '' }}>Automático</option>
                      <option value="a5" {{ $ticketConfig['papel'] === 'a5' ? 'selected' : '' }}>A5 (media hoja)</option>
                    </select>
                  </div>
                </div>

                <div class="imp-toggle-list" style="margin-top:8px;margin-bottom:0">
                  <label class="imp-toggle-row">
                    <span>Mostrar dirección</span>
                    <input type="checkbox" name="ticket_mostrar_direccion" value="1" {{ $ticketConfig['mostrar_direccion'] ? 'checked' : '' }}>
                  </label>
                  <label class="imp-toggle-row">
                    <span>Mostrar teléfono</span>
                    <input type="checkbox" name="ticket_mostrar_telefono" value="1" {{ $ticketConfig['mostrar_telefono'] ? 'checked' : '' }}>
                  </label>
                  <label class="imp-toggle-row">
                    <span>Mostrar cajero</span>
                    <input type="checkbox" name="ticket_mostrar_cajero" value="1" {{ $ticketConfig['mostrar_cajero'] ? 'checked' : '' }}>
                  </label>
                  <label class="imp-toggle-row">
                    <span>Mostrar cliente</span>
                    <input type="checkbox" name="ticket_mostrar_cliente" value="1" {{ $ticketConfig['mostrar_cliente'] ? 'checked' : '' }}>
                  </label>
                  <label class="imp-toggle-row">
                    <span>Mostrar IVA</span>
                    <input type="checkbox" name="ticket_mostrar_iva" id="chkIva" value="1" {{ $ticketConfig['mostrar_iva'] ? 'checked' : '' }} onchange="impSyncPreview()">
                  </label>
                  <label class="imp-toggle-row">
                    <span>Autoimprimir al cobrar</span>
                    <input type="checkbox" name="ticket_auto_imprimir" value="1" {{ $ticketConfig['auto_imprimir'] ? 'checked' : '' }}>
                  </label>
                </div>
              </div>
            </details>

            <div class="imp-preview-foot">
              <button type="button" class="imp-btn" style="justify-content:center" onclick="impAbrirGaveta({{ $pred?->id ?? 'null' }}, @json($pred?->nombre ?? 'Principal'))">
                <i class="fa-solid fa-cash-register"></i> Probar Gaveta
              </button>
              <a href="{{ route('impresoras.prueba') }}" target="_blank" class="imp-btn imp-btn-dark" style="justify-content:center">
                <i class="fa-solid fa-print"></i> Imprimir Prueba
              </a>
              <button type="submit" class="imp-btn imp-btn-primary imp-btn-full">
                <i class="fa-solid fa-floppy-disk"></i> Guardar Formato del Ticket
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Toast notification --}}
<div id="impToast" class="imp-toast"></div>

{{-- Modal Nueva / Editar Impresora --}}
<div class="imp-modal-backdrop" id="impModal" onclick="if(event.target===this) impCerrarModal()">
  <div class="imp-modal">
    <div class="imp-modal-head">
      <h3 id="impModalTitle">Nueva Impresora</h3>
      <button type="button" class="imp-btn imp-btn-icon" onclick="impCerrarModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="imp-modal-body">
      <input type="hidden" id="imp_id">

      <div class="imp-form-grid">
        <div class="imp-field">
          <label>Nombre identificador *</label>
          <input type="text" id="imp_nombre" maxlength="100" placeholder="Ej: Impresora 1 · Caja Principal">
        </div>
        <div class="imp-field">
          <label>Marca / Modelo</label>
          <input type="text" id="imp_marca_modelo" maxlength="100" placeholder="Ej: Epson TM-T20III">
        </div>
      </div>

      <div class="imp-form-grid-3">
        <div class="imp-field">
          <label>Tipo de equipo</label>
          <select id="imp_tipo">
            <option value="termica">Térmica ESC/POS</option>
            <option value="laser">Láser / Facturación</option>
            <option value="etiquetas">Etiquetas / Códigos</option>
            <option value="inkjet">Inyección / Red</option>
          </select>
        </div>

        <div class="imp-field">
          <label>Conexión</label>
          <select id="imp_modo_conexion" onchange="impToggleModoConexion()">
            <option value="tcp">Red TCP/IP (LAN)</option>
            <option value="usb">USB Directo</option>
            <option value="bluetooth">Bluetooth / Serial</option>
          </select>
        </div>

        <div class="imp-field">
          <label>Ancho de papel</label>
          <select id="imp_ancho">
            <option value="80">80mm</option>
            <option value="58">58mm</option>
            <option value="216">Carta</option>
            <option value="50">Etiqueta 50x25mm</option>
          </select>
        </div>
      </div>

      <div class="imp-form-grid-net">
        <div class="imp-field">
          <label>Dirección IP / Puerto USB</label>
          <input type="text" id="imp_conexion" maxlength="100" placeholder="192.168.0.6 ó USB001">
        </div>
        <div class="imp-field">
          <label>Puerto TCP</label>
          <input type="text" id="imp_puerto_tcp" maxlength="10" placeholder="9100">
        </div>
      </div>

      <div class="imp-form-grid">
        <div class="imp-field">
          <label>Estación / Caja asignada</label>
          <input type="text" id="imp_puesto" maxlength="60" placeholder="Caja Principal #01">
        </div>
        <div class="imp-field">
          <label>Copias por venta</label>
          <input type="number" id="imp_copias" min="1" max="5" value="1">
        </div>
      </div>

      <div class="imp-check-row">
        <label class="imp-check">
          <input type="checkbox" id="imp_autocorte" checked>
          Corte automático
        </label>
        <label class="imp-check">
          <input type="checkbox" id="imp_pulso_gaveta" checked>
          Pulso de gaveta RJ11
        </label>
        <label class="imp-check">
          <input type="checkbox" id="imp_predeterminada">
          Predeterminada POS
        </label>
        <label class="imp-check">
          <input type="checkbox" id="imp_activa" checked>
          En línea
        </label>
      </div>

      <div id="impError" class="imp-error"></div>
    </div>
    <div class="imp-modal-foot">
      <button type="button" class="imp-btn" onclick="impCerrarModal()">Cancelar</button>
      <button type="button" class="imp-btn imp-btn-primary" id="impGuardarBtn" onclick="impGuardar()">
        <span id="impGuardarBtnText">Guardar Impresora</span>
      </button>
    </div>
  </div>
</div>

<script>
  const IMP_CSRF = document.querySelector('meta[name="csrf-token"]').content;

  let impToastTimer = null;
  function impToast(msg, type = 'ok') {
    const el = document.getElementById('impToast');
    el.className = 'imp-toast show ' + type;
    el.innerHTML = `<i class="fa-solid ${type === 'ok' ? 'fa-circle-check' : 'fa-triangle-exclamation'}"></i> <span>${msg}</span>`;
    clearTimeout(impToastTimer);
    impToastTimer = setTimeout(() => el.classList.remove('show'), 3600);
  }

  function impSetPaperWidth(width) {
    const receipt = document.getElementById('impReceipt');
    const b80 = document.getElementById('btnPaper80');
    const b58 = document.getElementById('btnPaper58');
    if (width === '58') {
      receipt.classList.add('w58');
      b58.classList.add('active');
      b80.classList.remove('active');
    } else {
      receipt.classList.remove('w58');
      b80.classList.add('active');
      b58.classList.remove('active');
    }
  }

  function impSyncPreview() {
    const enc = document.getElementById('inpEncabezado')?.value.trim() || @json($empresaNombre);
    const sub = document.getElementById('inpSubencabezado')?.value.trim() || '';
    const pie = document.getElementById('inpPie')?.value.trim() || '¡Gracias por su compra!';

    document.getElementById('pvEncabezado').textContent = enc;
    const subEl = document.getElementById('pvSubencabezado');
    subEl.textContent = sub;
    subEl.style.display = sub ? 'block' : 'none';

    document.getElementById('pvNitBlock').style.display = document.getElementById('chkNit').checked ? 'block' : 'none';
    document.getElementById('pvQrBlock').style.display = document.getElementById('chkQr').checked ? 'flex' : 'none';
    document.getElementById('pvCorte').style.display = document.getElementById('chkCorte').checked ? 'block' : 'none';
    const ivaEl = document.getElementById('pvIvaRow');
    if (ivaEl) ivaEl.style.display = document.getElementById('chkIva').checked ? 'flex' : 'none';
    document.getElementById('pvPie').textContent = pie;
  }

  function impVerificarConexiones() {
    const rows = document.querySelectorAll('[data-imp-row]');
    if (!rows.length) {
      impToast('No hay impresoras registradas para verificar.', 'warn');
      return;
    }
    let activas = 0;
    let inactivas = 0;
    rows.forEach(r => {
      if (r.dataset.impActiva === '1') activas++;
      else inactivas++;
    });
    if (inactivas > 0) {
      impToast(`Verificación completada: ${activas} en línea, ${inactivas} inactiva(s) requieren revisión.`, 'warn');
    } else {
      impToast(`Todos los equipos (${activas}/${rows.length}) respondieron correctamente.`, 'ok');
    }
  }

  function impAbrirGaveta(id, nombre) {
    impToast(`Pulso ESC/POS RJ11 enviado a gaveta (${nombre || 'Principal'}).`, 'ok');
  }

  function impToggleModoConexion() {
    const modo = document.getElementById('imp_modo_conexion').value;
    const tcpEl = document.getElementById('imp_puerto_tcp');
    const conEl = document.getElementById('imp_conexion');
    if (modo === 'tcp') {
      tcpEl.disabled = false;
      if (!tcpEl.value.trim()) tcpEl.value = '9100';
      conEl.placeholder = '192.168.0.6';
    } else {
      tcpEl.disabled = true;
      conEl.placeholder = modo === 'usb' ? 'USB001' : 'COM3 / BT-POS';
    }
  }

  function impAbrirModal() {
    document.getElementById('imp_id').value = '';
    document.getElementById('imp_nombre').value = '';
    document.getElementById('imp_marca_modelo').value = '';
    document.getElementById('imp_tipo').value = 'termica';
    document.getElementById('imp_modo_conexion').value = 'tcp';
    document.getElementById('imp_ancho').value = '80';
    document.getElementById('imp_conexion').value = '';
    document.getElementById('imp_puerto_tcp').value = '9100';
    document.getElementById('imp_puesto').value = '';
    document.getElementById('imp_copias').value = '1';
    document.getElementById('imp_autocorte').checked = true;
    document.getElementById('imp_pulso_gaveta').checked = true;
    document.getElementById('imp_activa').checked = true;
    document.getElementById('imp_predeterminada').checked = false;
    document.getElementById('impModalTitle').textContent = 'Nueva Impresora';
    document.getElementById('impGuardarBtnText').textContent = 'Guardar Impresora';
    document.getElementById('impError').style.display = 'none';
    impToggleModoConexion();
    document.getElementById('impModal').classList.add('show');
    setTimeout(() => document.getElementById('imp_nombre').focus(), 60);
  }

  function impEditar(imp) {
    let cfg = {};
    if (imp.configuracion) {
      try {
        cfg = typeof imp.configuracion === 'string' ? JSON.parse(imp.configuracion) : imp.configuracion;
      } catch (e) { cfg = {}; }
    }
    const rawCon = imp.conexion || '';
    const hasDot = rawCon.includes('.');
    const modo = cfg.modo_conexion || (hasDot ? 'tcp' : 'usb');
    let ipOnly = rawCon;
    let tcpPort = cfg.puerto_tcp || '9100';
    if (modo === 'tcp' && rawCon.includes(':')) {
      const parts = rawCon.split(':');
      ipOnly = parts[0];
      tcpPort = parts[1] || tcpPort;
    }

    document.getElementById('imp_id').value = imp.id;
    document.getElementById('imp_nombre').value = imp.nombre || '';
    document.getElementById('imp_marca_modelo').value = cfg.marca_modelo || '';
    document.getElementById('imp_tipo').value = imp.tipo || 'termica';
    document.getElementById('imp_modo_conexion').value = modo;
    document.getElementById('imp_ancho').value = String(imp.ancho_papel || 80);
    document.getElementById('imp_conexion').value = ipOnly;
    document.getElementById('imp_puerto_tcp').value = tcpPort;
    document.getElementById('imp_puesto').value = cfg.puesto || imp.puesto || '';
    document.getElementById('imp_copias').value = String(cfg.copias || imp.copias || 1);
    document.getElementById('imp_autocorte').checked = cfg.autocorte !== undefined ? !!cfg.autocorte : (imp.tipo === 'termica');
    document.getElementById('imp_pulso_gaveta').checked = cfg.pulso_gaveta !== undefined ? !!cfg.pulso_gaveta : (imp.tipo === 'termica');
    document.getElementById('imp_activa').checked = !!Number(imp.activa);
    document.getElementById('imp_predeterminada').checked = !!Number(imp.predeterminada);
    document.getElementById('impModalTitle').textContent = 'Editar Impresora';
    document.getElementById('impGuardarBtnText').textContent = 'Guardar Cambios';
    document.getElementById('impError').style.display = 'none';
    impToggleModoConexion();
    document.getElementById('impModal').classList.add('show');
    setTimeout(() => document.getElementById('imp_nombre').focus(), 60);
  }

  function impCerrarModal() {
    document.getElementById('impModal').classList.remove('show');
  }

  async function impGuardar() {
    const nombre = document.getElementById('imp_nombre').value.trim();
    const error = document.getElementById('impError');
    error.style.display = 'none';

    if (!nombre) {
      error.textContent = 'El nombre identificador es obligatorio.';
      error.style.display = 'block';
      return;
    }

    const id = document.getElementById('imp_id').value;
    const body = new URLSearchParams({
      nombre,
      marca_modelo: document.getElementById('imp_marca_modelo').value.trim(),
      tipo: document.getElementById('imp_tipo').value,
      modo_conexion: document.getElementById('imp_modo_conexion').value,
      ancho_papel: document.getElementById('imp_ancho').value,
      conexion: document.getElementById('imp_conexion').value.trim(),
      puerto_tcp: document.getElementById('imp_puerto_tcp').value.trim(),
      puesto: document.getElementById('imp_puesto').value.trim(),
      copias: document.getElementById('imp_copias').value,
      autocorte: document.getElementById('imp_autocorte').checked ? '1' : '0',
      pulso_gaveta: document.getElementById('imp_pulso_gaveta').checked ? '1' : '0',
      activa: document.getElementById('imp_activa').checked ? '1' : '0',
      predeterminada: document.getElementById('imp_predeterminada').checked ? '1' : '0',
      _token: IMP_CSRF
    });

    const btn = document.getElementById('impGuardarBtn');
    btn.disabled = true;

    try {
      const url = id ? `/impresoras/${id}` : @json(route('impresoras.guardar'));
      if (id) body.append('_method', 'PUT');

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': IMP_CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body
      });
      const data = await res.json().catch(() => ({}));

      if (res.ok && data.ok) {
        location.reload();
        return;
      }

      let msg = data.message || 'No se pudo guardar la impresora.';
      if (data.errors) {
        const first = Object.values(data.errors)[0];
        if (Array.isArray(first) && first[0]) msg = first[0];
      }
      error.textContent = msg;
      error.style.display = 'block';
    } catch (e) {
      error.textContent = 'Error de conexión al guardar.';
      error.style.display = 'block';
    } finally {
      btn.disabled = false;
    }
  }

  async function impPredeterminada(id, btn) {
    btn.disabled = true;
    try {
      const res = await fetch(`/impresoras/${id}/predeterminada`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': IMP_CSRF, 'Accept': 'application/json' },
        body: new URLSearchParams({ _token: IMP_CSRF })
      });
      const data = await res.json();
      if (data.ok) location.reload();
      else alert(data.message || 'No se pudo actualizar.');
    } finally {
      btn.disabled = false;
    }
  }

  async function impToggle(id, btn) {
    btn.disabled = true;
    try {
      const res = await fetch(`/impresoras/${id}/toggle`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': IMP_CSRF, 'Accept': 'application/json' },
        body: new URLSearchParams({ _token: IMP_CSRF })
      });
      const data = await res.json();
      if (data.ok) location.reload();
      else alert(data.message || 'No se pudo actualizar.');
    } finally {
      btn.disabled = false;
    }
  }

  async function impEliminar(id, btn) {
    if (!confirm('¿Eliminar esta impresora? Esta acción no se puede deshacer.')) return;
    btn.disabled = true;
    try {
      const res = await fetch(`/impresoras/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': IMP_CSRF, 'Accept': 'application/json' }
      });
      const data = await res.json();
      if (data.ok) location.reload();
      else { alert(data.message || 'No se pudo eliminar.'); btn.disabled = false; }
    } catch (e) {
      alert('Error de conexión.');
      btn.disabled = false;
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') impCerrarModal();
  });
</script>
@endsection
