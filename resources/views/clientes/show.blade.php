@extends('layouts.main')
@section('title', $cliente->nombre . ' · Historial y Saldo')

@section('content')
@php
  $simb = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $telDigits = preg_replace('/\D+/', '', (string) ($cliente->telefono ?? ''));
  $waUrl = $telDigits ? ('https://wa.me/' . (strlen($telDigits) === 8 ? '503' . $telDigits : $telDigits)) : null;

  $reglas = [];
  if ($cliente->retiene_iva)       $reglas[] = 'Retiene IVA (1%)';
  if ($cliente->retiene_renta)     $reglas[] = 'Retiene Renta';
  if ($cliente->aplica_percepcion) $reglas[] = 'Aplica Percepción';
  $reglasTxt = $reglas ? implode(' · ', $reglas) : 'Régimen estándar sin retenciones';

  $maxTopProd = (float) ($productosTop5->max('total') ?: 1);
  $creditosPend = $creditos->whereIn('estado', ['pendiente', 'vencido'])->values();
@endphp

<style>
  .cl-page {
    --cl-card:#ffffff; --cl-soft:#f8fafc; --cl-border:#e2e8f0; --cl-text:#0f172a;
    --cl-muted:#64748b; --cl-faint:#94a3b8; --cl-blue:#2563eb; --cl-blue-soft:#eff6ff;
    --cl-green:#16a34a; --cl-green-soft:#ecfdf5; --cl-amber:#d97706; --cl-red:#dc2626;
    max-width:1440px; margin:0 auto; padding:10px 16px 32px; color:var(--cl-text); font-size:13px;
  }
  html.dark-mode .cl-page, body.dark-mode .cl-page {
    --cl-card:#111827; --cl-soft:#0f172a; --cl-border:#1f2937; --cl-text:#f1f5f9;
    --cl-muted:#94a3b8; --cl-faint:#64748b; --cl-blue-soft:rgba(37,99,235,.16);
    --cl-green-soft:rgba(22,163,74,.14);
  }

  .cl-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:14px; }
  .cl-head h1 { margin:0; font-size:23px; font-weight:800; letter-spacing:-.02em; color:var(--cl-text); }
  .cl-head-sub { margin:4px 0 0; font-size:12.5px; color:var(--cl-muted); display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
  .cl-head-actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }

  .cl-btn { display:inline-flex; align-items:center; gap:7px; height:36px; padding:0 13px; border-radius:9px; border:1px solid var(--cl-border); background:var(--cl-card); color:var(--cl-text); font-size:12.5px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s; white-space:nowrap; }
  .cl-btn:hover { background:var(--cl-soft); border-color:#94a3b8; }
  .cl-btn-primary { background:var(--cl-blue); border-color:var(--cl-blue); color:#fff; }
  .cl-btn-primary:hover { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
  .cl-btn-green { background:var(--cl-green); border-color:var(--cl-green); color:#fff; }
  .cl-btn-green:hover { background:#15803d; border-color:#15803d; color:#fff; }
  .cl-btn-sm { height:30px; padding:0 10px; font-size:12px; border-radius:7px; }
  .cl-btn-abonar { height:28px; padding:0 10px; font-size:11.5px; border-radius:7px; border:1px solid #86efac; background:var(--cl-green-soft); color:var(--cl-green); font-weight:700; cursor:pointer; }
  .cl-btn-abonar:hover { background:var(--cl-green); color:#fff; border-color:var(--cl-green); }

  /* 4 KPIs */
  .cl-kpis { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:12px; margin-bottom:16px; }
  @media (max-width: 1024px) { .cl-kpis { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 580px) { .cl-kpis { grid-template-columns:1fr; } }
  .cl-kpi { background:var(--cl-card); border:1px solid var(--cl-border); border-radius:12px; padding:14px 16px; }
  .cl-kpi-top { display:flex; align-items:center; justify-content:space-between; font-size:12px; color:var(--cl-muted); font-weight:600; margin-bottom:6px; }
  .cl-kpi-val { font-size:23px; font-weight:800; line-height:1.15; letter-spacing:-.02em; color:var(--cl-text); }
  .cl-kpi-sub { font-size:11.5px; color:var(--cl-muted); margin-top:6px; }
  .cl-bar { height:6px; background:var(--cl-border); border-radius:999px; overflow:hidden; margin-top:8px; }
  .cl-bar-fill { height:100%; background:var(--cl-blue); border-radius:999px; }

  /* 2 Columns */
  .cl-grid { display:grid; grid-template-columns:340px minmax(0, 1fr); gap:16px; align-items:start; }
  @media (max-width: 1080px) { .cl-grid { grid-template-columns:1fr; } }
  .cl-col { display:flex; flex-direction:column; gap:16px; min-width:0; }

  .cl-card { background:var(--cl-card); border:1px solid var(--cl-border); border-radius:12px; overflow:hidden; }
  .cl-card-h { padding:14px 18px; border-bottom:1px solid var(--cl-border); display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .cl-card-t { margin:0; font-size:14.5px; font-weight:800; color:var(--cl-text); }
  .cl-card-p { margin:2px 0 0; font-size:12px; color:var(--cl-muted); }
  .cl-card-b { padding:16px 18px; }

  /* Info Cliente */
  .cl-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; padding-bottom:12px; border-bottom:1px solid var(--cl-border); margin-bottom:12px; }
  .cl-info-lbl { font-size:11px; color:var(--cl-muted); font-weight:600; }
  .cl-info-val { font-size:12.5px; font-weight:700; color:var(--cl-text); margin-top:2px; word-break:break-word; }
  .cl-info-row { padding-bottom:12px; border-bottom:1px solid var(--cl-border); margin-bottom:12px; }
  .cl-info-row:last-child { border-bottom:none; margin-bottom:0; padding-bottom:0; }
  .cl-wa-btn { display:inline-flex; align-items:center; gap:5px; padding:4px 9px; border-radius:7px; border:1px solid #86efac; background:var(--cl-green-soft); color:var(--cl-green); font-size:11.5px; font-weight:700; text-decoration:none; }
  .cl-wa-btn:hover { background:var(--cl-green); color:#fff; }

  /* Top 5 Productos */
  .cl-top-item { margin-bottom:12px; }
  .cl-top-item:last-child { margin-bottom:0; }
  .cl-top-row { display:flex; justify-content:space-between; gap:8px; font-size:12.5px; font-weight:700; color:var(--cl-text); }
  .cl-top-sub { text-align:right; font-size:11px; color:var(--cl-muted); margin-top:3px; }

  /* Cotizaciones recientes */
  .cl-cot-row { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:8px 0; border-bottom:1px solid var(--cl-border); }
  .cl-cot-row:last-child { border-bottom:none; padding-bottom:0; }

  /* Segmented Tabs & Filters */
  .cl-seg { display:inline-flex; background:var(--cl-soft); border:1px solid var(--cl-border); border-radius:9px; padding:3px; gap:2px; flex-wrap:wrap; }
  .cl-seg button { border:none; background:transparent; color:var(--cl-muted); font-size:12px; font-weight:700; padding:5px 10px; border-radius:6px; cursor:pointer; }
  .cl-seg button.is-active { background:var(--cl-card); color:var(--cl-text); box-shadow:0 1px 2px rgba(0,0,0,.08); }

  .cl-filter-bar { display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px; }
  .cl-search { position:relative; flex:1 1 240px; }
  .cl-search i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--cl-faint); font-size:12px; }
  .cl-search input { width:100%; height:36px; padding:0 12px 0 32px; border:1px solid var(--cl-border); border-radius:8px; background:var(--cl-soft); color:var(--cl-text); font-size:12.5px; outline:none; }
  .cl-search input:focus { border-color:var(--cl-blue); background:var(--cl-card); }

  /* Tables */
  .cl-table-wrap { overflow-x:auto; }
  .cl-table { width:100%; border-collapse:collapse; font-size:12.5px; }
  .cl-table th { text-align:left; font-size:11px; font-weight:700; color:var(--cl-muted); padding:10px 12px; background:var(--cl-soft); border-bottom:1px solid var(--cl-border); white-space:nowrap; }
  .cl-table-dark th { background:#0f172a; color:#f8fafc; border-bottom:none; }
  .cl-table td { padding:11px 12px; border-bottom:1px solid var(--cl-border); vertical-align:middle; color:var(--cl-text); }
  .cl-table tr:last-child td { border-bottom:none; }
  .cl-table tr:hover td { background:rgba(37,99,235,.03); }
  .cl-folio { color:var(--cl-blue); font-weight:700; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:12px; text-decoration:none; }
  .cl-folio:hover { text-decoration:underline; }
  .cl-foot-bar { display:flex; justify-content:space-between; align-items:center; padding:11px 14px; border-top:1px solid var(--cl-border); font-size:12px; color:var(--cl-muted); }

  /* Modal */
  .cl-modal-bg { position:fixed; inset:0; background:rgba(15,23,42,.55); display:none; align-items:center; justify-content:center; z-index:9999; padding:16px; }
  .cl-modal-bg.open { display:flex; }
  .cl-modal { background:var(--cl-card); border:1px solid var(--cl-border); border-radius:14px; width:100%; max-width:460px; box-shadow:0 24px 48px rgba(0,0,0,.22); overflow:hidden; }
  .cl-modal-h { padding:14px 18px; border-bottom:1px solid var(--cl-border); display:flex; justify-content:space-between; align-items:center; }
  .cl-modal-h h3 { margin:0; font-size:15.5px; font-weight:800; color:var(--cl-text); }
  .cl-modal-b { padding:16px 18px; }
  .cl-modal-f { padding:12px 18px; border-top:1px solid var(--cl-border); background:var(--cl-soft); display:flex; justify-content:flex-end; gap:8px; }
  .cl-field { display:flex; flex-direction:column; gap:5px; margin-bottom:12px; }
  .cl-field label { font-size:11.5px; font-weight:700; color:var(--cl-muted); }
  .cl-field input, .cl-field select, .cl-field textarea { width:100%; padding:8px 10px; border:1px solid var(--cl-border); border-radius:8px; background:var(--cl-soft); color:var(--cl-text); font-size:12.5px; outline:none; font-family:inherit; }

  .cl-alert-ok { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; display:flex; align-items:center; gap:8px; }
  .cl-alert-err { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
</style>

<div class="cl-page">
  @if(session('success'))
    <div class="cl-alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="cl-alert-err"><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</div>
  @endif

  {{-- Header --}}
  <header class="cl-head">
    <div>
      <h1>{{ $cliente->nombre }}</h1>
      <div class="cl-head-sub">
        <span>{{ $cliente->nombre_comercial ?: ($cliente->giro ?: 'Cliente General') }}</span>
        <span>&middot;</span>
        <span>{{ $cliente->nrc ? 'Contribuyente' : 'Consumidor Final' }}</span>
        <span>&middot;</span>
        <span>Condición: {{ $cliente->tipo === 'credito' ? 'Crédito (' . ((int)($cliente->dias_credito ?: 15)) . ' días)' : 'Contado' }}</span>
        <span>&middot;</span>
        <strong style="color:{{ $cliente->activo ? '#16a34a' : '#dc2626' }}">{{ $cliente->activo ? 'Activo' : 'Inactivo' }}</strong>
      </div>
    </div>
    <div class="cl-head-actions">
      <a href="{{ route('clientes.index') }}" class="cl-btn"><i class="fa-solid fa-arrow-left"></i> Volver al Directorio</a>
      <a href="{{ route('clientes.editar', $cliente->id) }}" class="cl-btn"><i class="fa-solid fa-pen"></i> Editar Ficha</a>
      <a href="{{ route('clientes.estado_cuenta_pdf', $cliente->id) }}" target="_blank" class="cl-btn"><i class="fa-solid fa-print"></i> Estado de Cuenta PDF</a>
      <a href="{{ route('ventas.nueva', ['cliente_id' => $cliente->id]) }}" class="cl-btn cl-btn-primary"><i class="fa-solid fa-cart-shopping"></i> Nueva Venta POS</a>
    </div>
  </header>

  {{-- 4 KPIs --}}
  <section class="cl-kpis">
    <div class="cl-kpi">
      <div class="cl-kpi-top"><span>Total Comprado Histórico</span></div>
      <div class="cl-kpi-val">{{ $simb }}{{ number_format($totalComprado, 2) }}</div>
      <div class="cl-kpi-sub">{{ $comprasCount }} {{ $comprasCount === 1 ? 'compra' : 'compras' }} &middot; Ticket prom. {{ $simb }}{{ number_format($ticketPromedio, 2) }}</div>
    </div>

    <div class="cl-kpi">
      <div class="cl-kpi-top"><span>Saldo Pendiente (CxC)</span></div>
      <div class="cl-kpi-val" style="color:{{ $saldoPendiente > 0 ? '#d97706' : '#16a34a' }}">{{ $simb }}{{ number_format($saldoPendiente, 2) }}</div>
      <div class="cl-kpi-sub">
        @if($vencidosCount > 0)
          {{ $vencidosCount }} vencida ({{ $simb }}{{ number_format($vencidosMonto, 2) }}) &middot; {{ $porCobrarCount }} por cobrar
        @elseif($porCobrarCount > 0)
          {{ $porCobrarCount }} {{ $porCobrarCount === 1 ? 'factura por cobrar' : 'facturas por cobrar' }}
        @else
          Sin saldos pendientes
        @endif
      </div>
    </div>

    <div class="cl-kpi">
      <div class="cl-kpi-top">
        <span>Cupo Disponible</span>
        <span>{{ $pctCupoUsado }}% usado</span>
      </div>
      <div class="cl-kpi-val" style="color:#2563eb">{{ $simb }}{{ number_format($cupoDisponible, 2) }}</div>
      <div class="cl-bar"><div class="cl-bar-fill" style="width:{{ $pctCupoUsado }}%"></div></div>
      <div class="cl-kpi-sub">Límite autorizado: {{ $simb }}{{ number_format($limiteCredito, 2) }}</div>
    </div>

    <div class="cl-kpi">
      <div class="cl-kpi-top"><span>Abonos y Última Compra</span></div>
      <div class="cl-kpi-val" style="color:#16a34a">{{ $simb }}{{ number_format($totalAbonado, 2) }}</div>
      <div class="cl-kpi-sub">
        {{ $abonosCount }} {{ $abonosCount === 1 ? 'abono' : 'abonos' }} &middot;
        Última: {{ $ultimaVenta ? optional($ultimaVenta->created_at)->format('d M · H:i') : 'Sin compras' }}
      </div>
    </div>
  </section>

  {{-- 2 Columnas --}}
  <div class="cl-grid">
    {{-- Columna Izquierda --}}
    <div class="cl-col">
      {{-- Card 1: Información del Cliente --}}
      <div class="cl-card">
        <div class="cl-card-h">
          <h2 class="cl-card-t">Información del Cliente</h2>
          <button type="button" class="cl-btn cl-btn-sm" style="border:none;color:var(--cl-blue);background:transparent" onclick="document.getElementById('clModalCredito').classList.add('open')">
            <i class="fa-solid fa-sliders"></i> Ajustar Crédito
          </button>
        </div>
        <div class="cl-card-b">
          <div class="cl-info-grid">
            <div>
              <div class="cl-info-lbl">DUI</div>
              <div class="cl-info-val">{{ $cliente->dui ?: '—' }}</div>
            </div>
            <div>
              <div class="cl-info-lbl">NIT</div>
              <div class="cl-info-val">{{ $cliente->nit ?: '—' }}</div>
            </div>
            <div>
              <div class="cl-info-lbl">NRC</div>
              <div class="cl-info-val">{{ $cliente->nrc ?: 'No inscrito' }}</div>
            </div>
            <div>
              <div class="cl-info-lbl">Tarifa / Condición</div>
              <div class="cl-info-val">{{ $cliente->tipo === 'credito' ? 'Crédito' : 'Público / Contado' }}</div>
            </div>
          </div>

          <div class="cl-info-row" style="display:flex;justify-content:space-between;align-items:center;gap:10px">
            <div>
              <div class="cl-info-lbl">Teléfono y Correo DTE</div>
              <div class="cl-info-val">{{ $cliente->telefono ?: 'Sin teléfono' }}</div>
              <div style="font-size:11.5px;color:var(--cl-muted);margin-top:2px">
                <i class="fa-regular fa-envelope"></i> {{ $cliente->email ?: 'Sin correo registrado' }}
              </div>
            </div>
            @if($waUrl)
              <a href="{{ $waUrl }}" target="_blank" class="cl-wa-btn"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            @endif
          </div>

          <div class="cl-info-row">
            <div class="cl-info-lbl">Giro y Dirección</div>
            <div class="cl-info-val">{{ $cliente->giro ?: 'Comercio general' }}</div>
            <div style="font-size:11.5px;color:var(--cl-muted);margin-top:2px">
              {{ collect([$cliente->direccion, $cliente->municipio, $cliente->departamento])->filter()->implode(' · ') ?: 'Sin dirección registrada' }}
            </div>
          </div>

          <div class="cl-info-row">
            <div class="cl-info-lbl">Reglas Tributarias</div>
            <div class="cl-info-val">{{ $reglasTxt }}</div>
          </div>
        </div>
      </div>

      {{-- Card 2: Productos Más Comprados (Top 5) --}}
      <div class="cl-card">
        <div class="cl-card-h">
          <h2 class="cl-card-t">Productos Más Comprados</h2>
          <span style="font-size:11.5px;color:var(--cl-muted);font-weight:600">Top 5</span>
        </div>
        <div class="cl-card-b">
          @forelse($productosTop5 as $tp)
            @php $pctProd = min(100, round(((float)$tp->total / $maxTopProd) * 100)); @endphp
            <div class="cl-top-item">
              <div class="cl-top-row">
                <span>{{ $tp->nombre_producto }}</span>
                <span>{{ $simb }}{{ number_format((float)$tp->total, 2) }}</span>
              </div>
              <div class="cl-bar" style="margin-top:5px"><div class="cl-bar-fill" style="width:{{ $pctProd }}%"></div></div>
              <div class="cl-top-sub">{{ (int)$tp->unidades }} {{ (int)$tp->unidades === 1 ? 'ud' : 'uds' }}</div>
            </div>
          @empty
            <div style="text-align:center;color:var(--cl-muted);font-size:12px;padding:10px 0">Sin productos comprados aún.</div>
          @endforelse
        </div>
      </div>

      {{-- Card 3: Cotizaciones Recientes --}}
      <div class="cl-card">
        <div class="cl-card-h">
          <h2 class="cl-card-t">Cotizaciones Recientes</h2>
          <span style="font-size:11.5px;color:var(--cl-muted);font-weight:600">{{ $cotizacionesRecientes->count() }} registradas</span>
        </div>
        <div class="cl-card-b">
          @forelse($cotizacionesRecientes as $cot)
            <div class="cl-cot-row">
              <div>
                <a href="{{ route('cotizaciones.show', $cot->id) }}" class="cl-folio" style="color:var(--cl-text)">{{ $cot->codigo }}</a>
                <div style="font-size:11px;color:var(--cl-muted)">
                  Vence {{ $cot->valida_hasta ? $cot->valida_hasta->format('Y-m-d') : '—' }} &middot; {{ ucfirst($cot->estado) }}
                </div>
              </div>
              <strong>{{ $simb }}{{ number_format((float)$cot->total, 2) }}</strong>
            </div>
          @empty
            <div style="text-align:center;color:var(--cl-muted);font-size:12px;padding:10px 0">Sin cotizaciones registradas.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Columna Derecha --}}
    <div class="cl-col">
      {{-- Card 1: Control de Saldo, CxC y Abonos --}}
      <div class="cl-card">
        <div class="cl-card-h">
          <div>
            <h2 class="cl-card-t">Control de Saldo, CxC y Abonos</h2>
            <p class="cl-card-p">Seguimiento de facturas al crédito, días de vencimiento y recibos de abono</p>
          </div>
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
            <div class="cl-seg">
              <button type="button" class="is-active" onclick="clTabCxc('creditos', this)">Créditos ({{ $creditos->count() }})</button>
              <button type="button" onclick="clTabCxc('abonos', this)">Abonos ({{ $abonos->count() }})</button>
            </div>
            @if($creditosPend->isNotEmpty())
              <button type="button" class="cl-btn cl-btn-green cl-btn-sm" onclick="clAbrirAbono({{ $creditosPend->first()->id }}, @json($creditosPend->first()->venta->codigo ?? 'CRE-' . $creditosPend->first()->id), {{ (float)$creditosPend->first()->saldo }})">
                <i class="fa-solid fa-plus"></i> Registrar Abono
              </button>
            @endif
          </div>
        </div>

        {{-- Sub-tab Créditos --}}
        <div id="clPaneCreditos" class="cl-table-wrap">
          <table class="cl-table">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Emisión / Vence</th>
                <th style="text-align:right">Original</th>
                <th style="text-align:right">Abonado</th>
                <th style="text-align:right">Saldo</th>
                <th>Estado</th>
                <th style="text-align:right">Acción</th>
              </tr>
            </thead>
            <tbody>
              @forelse($creditos as $cr)
                @php
                  $folioCr = $cr->venta->codigo ?? ('CRE-' . $cr->id);
                  $vencidoDias = ($cr->estado === 'vencido' && $cr->fecha_vencimiento) ? (int) $cr->fecha_vencimiento->diffInDays(today()) : 0;
                @endphp
                <tr>
                  <td>
                    <a href="{{ route('creditos.show', $cr->id) }}" class="cl-folio">{{ $folioCr }}</a>
                  </td>
                  <td>
                    <div>{{ optional($cr->created_at)->format('d M · H:i') }}</div>
                    <div style="font-size:11px;color:var(--cl-muted)">Vence: {{ optional($cr->fecha_vencimiento)->format('Y-m-d') ?: '—' }}</div>
                  </td>
                  <td style="text-align:right">{{ $simb }}{{ number_format((float)$cr->monto_total, 2) }}</td>
                  <td style="text-align:right;color:#16a34a;font-weight:700">{{ $simb }}{{ number_format((float)$cr->monto_pagado, 2) }}</td>
                  <td style="text-align:right;font-weight:800">{{ $simb }}{{ number_format((float)$cr->saldo, 2) }}</td>
                  <td>
                    @if($cr->estado === 'pagado')
                      <span style="color:#16a34a;font-weight:700">Pagado</span>
                    @elseif($cr->estado === 'vencido')
                      <span style="color:#dc2626;font-weight:700">Vencida ({{ $vencidoDias }}d)</span>
                    @else
                      <span style="color:#d97706;font-weight:700">Vigente por cobrar</span>
                    @endif
                  </td>
                  <td style="text-align:right">
                    @if(in_array($cr->estado, ['pendiente', 'vencido'], true))
                      <button type="button" class="cl-btn-abonar" onclick="clAbrirAbono({{ $cr->id }}, @json($folioCr), {{ (float)$cr->saldo }})">Abonar</button>
                    @else
                      <a href="{{ route('creditos.show', $cr->id) }}" class="cl-btn cl-btn-sm">Recibo</a>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" style="text-align:center;padding:22px;color:var(--cl-muted)">Este cliente no tiene créditos registrados.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Sub-tab Abonos --}}
        <div id="clPaneAbonos" class="cl-table-wrap" hidden>
          <table class="cl-table">
            <thead>
              <tr>
                <th>Fecha</th>
                <th>Factura / Crédito</th>
                <th>Método</th>
                <th>Registrado por</th>
                <th style="text-align:right">Monto</th>
              </tr>
            </thead>
            <tbody>
              @forelse($abonos as $ab)
                <tr>
                  <td>{{ optional($ab->created_at)->format('d M Y · H:i') }}</td>
                  <td>
                    <a href="{{ route('creditos.show', $ab->credito_id) }}" class="cl-folio">
                      {{ $ab->credito->venta->codigo ?? ('CRE-' . $ab->credito_id) }}
                    </a>
                  </td>
                  <td>{{ ucfirst($ab->metodo_pago ?? 'efectivo') }}</td>
                  <td>{{ $ab->usuario->nombre ?? 'Sistema' }}</td>
                  <td style="text-align:right;color:#16a34a;font-weight:800">{{ $simb }}{{ number_format((float)$ab->monto, 2) }}</td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center;padding:22px;color:var(--cl-muted)">Aún no se han registrado abonos.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Card 2: Historial de Compras y Documentos DTE --}}
      <div class="cl-card">
        <div class="cl-card-h">
          <div>
            <h2 class="cl-card-t">Historial de Compras y Documentos DTE</h2>
            <p class="cl-card-p">Haz clic en cualquier folio para abrir el detalle de artículos o reimprimir el DTE</p>
          </div>
          <a href="{{ route('clientes.historial_csv', $cliente->id) }}" class="cl-btn cl-btn-sm">
            <i class="fa-solid fa-download"></i> Exportar CSV
          </a>
        </div>

        <div class="cl-card-b" style="padding-bottom:10px">
          <div class="cl-filter-bar">
            <div class="cl-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="search" id="clBuscarHistorial" placeholder="Buscar por folio, producto o vendedor..." oninput="clFiltrarHistorial()">
            </div>
            <div class="cl-seg" id="clFiltroPagoSeg">
              <button type="button" class="is-active" data-filter="todas" onclick="clSetFiltroPago('todas', this)">Todas</button>
              <button type="button" data-filter="efectivo" onclick="clSetFiltroPago('efectivo', this)">Efectivo</button>
              <button type="button" data-filter="tarjeta" onclick="clSetFiltroPago('tarjeta', this)">Tarj. / Transf.</button>
              <button type="button" data-filter="credito" onclick="clSetFiltroPago('credito', this)">Crédito</button>
              <button type="button" data-filter="con_saldo" onclick="clSetFiltroPago('con_saldo', this)">Con Saldo</button>
            </div>
          </div>
        </div>

        <div class="cl-table-wrap">
          <table class="cl-table cl-table-dark" id="clHistorialTable">
            <thead>
              <tr>
                <th>Código / Folio</th>
                <th>Fecha</th>
                <th>Documento</th>
                <th>Resumen de Artículos</th>
                <th>Pago</th>
                <th>Estado</th>
                <th style="text-align:right">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ventas as $v)
                @php
                  $itemsResumen = $v->items->take(2)->map(fn ($i) => $i->cantidad . 'x ' . $i->nombre_producto)->implode(', ');
                  if ($v->items->count() > 2) $itemsResumen .= ' (+' . ($v->items->count() - 2) . '...)';
                  $saldoVenta = ($v->credito && in_array($v->credito->estado, ['pendiente', 'vencido'], true)) ? (float)$v->credito->saldo : 0;
                  $pagoRaw = strtolower((string)($v->tipo_venta === 'credito' ? 'credito' : ($v->metodo_pago ?? 'efectivo')));
                  $pagoGrupo = $pagoRaw === 'credito' ? 'credito' : (in_array($pagoRaw, ['tarjeta', 'transferencia'], true) ? 'tarjeta' : 'efectivo');
                @endphp
                <tr data-hist-row
                    data-pago="{{ $pagoGrupo }}"
                    data-saldo="{{ $saldoVenta > 0 ? '1' : '0' }}"
                    data-total="{{ (float)$v->total }}"
                    data-buscar="{{ mb_strtolower($v->codigo . ' ' . $itemsResumen . ' ' . ($v->usuario->nombre ?? '')) }}">
                  <td>
                    <a href="{{ route('ventas.ver', $v->id) }}" class="cl-folio">{{ $v->codigo }}</a>
                  </td>
                  <td style="white-space:nowrap">{{ optional($v->created_at)->format('d M · H:i') }}</td>
                  <td>{{ $v->tipo_venta === 'credito' ? 'Factura / CCF' : 'Factura' }}</td>
                  <td>
                    <div style="font-weight:600">{{ $itemsResumen ?: 'Sin detalle' }}</div>
                    <div style="font-size:11px;color:var(--cl-muted)">Vendedor: {{ $v->usuario->nombre ?? 'Administrador' }}</div>
                  </td>
                  <td>{{ $v->tipo_venta === 'credito' ? 'Crédito' : ucfirst($v->metodo_pago ?? 'Efectivo') }}</td>
                  <td>
                    @if($saldoVenta > 0)
                      <span style="color:#d97706;font-weight:700">Saldo {{ $simb }}{{ number_format($saldoVenta, 2) }}</span>
                    @else
                      <span style="color:#16a34a;font-weight:700">Pagada</span>
                    @endif
                  </td>
                  <td style="text-align:right;font-weight:800;white-space:nowrap">{{ $simb }}{{ number_format((float)$v->total, 2) }}</td>
                </tr>
              @empty
                <tr><td colspan="7" style="text-align:center;padding:24px;color:var(--cl-muted)">Este cliente aún no tiene compras registradas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="cl-foot-bar">
          <span id="clHistCount">Mostrando {{ $ventas->count() }} de {{ $ventas->count() }} compras registradas</span>
          <strong id="clHistTotal" style="color:var(--cl-text)">{{ $simb }}{{ number_format($totalComprado, 2) }}</strong>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal Registrar Abono --}}
@if($creditosPend->isNotEmpty())
<div class="cl-modal-bg" id="clModalAbono" onclick="if(event.target===this) this.classList.remove('open')">
  <div class="cl-modal">
    <div class="cl-modal-h">
      <h3><i class="fa-solid fa-hand-holding-dollar" style="color:#16a34a"></i> Registrar Abono</h3>
      <button type="button" class="cl-btn cl-btn-sm" onclick="document.getElementById('clModalAbono').classList.remove('open')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" id="clAbonoForm" action="{{ route('creditos.pago', $creditosPend->first()->id) }}">
      @csrf
      <div class="cl-modal-b">
        <div class="cl-field">
          <label>Factura / Crédito a abonar</label>
          <select id="clAbonoCreditoSel" onchange="clCambiarCreditoAbono(this)">
            @foreach($creditosPend as $cp)
              <option value="{{ $cp->id }}" data-saldo="{{ (float)$cp->saldo }}" data-url="{{ route('creditos.pago', $cp->id) }}">
                {{ $cp->venta->codigo ?? ('CRE-' . $cp->id) }} — Saldo: {{ $simb }}{{ number_format((float)$cp->saldo, 2) }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="cl-field">
          <label>Monto del Abono ({{ $simb }})</label>
          <input type="number" name="monto" id="clAbonoMonto" step="0.01" min="0.01" required value="{{ number_format((float)$creditosPend->first()->saldo, 2, '.', '') }}">
        </div>
        <div class="cl-field">
          <label>Método de Pago</label>
          <select name="metodo_pago">
            <option value="efectivo">Efectivo</option>
            <option value="transferencia">Transferencia Bancaria</option>
            <option value="tarjeta">Tarjeta</option>
          </select>
        </div>
        <div class="cl-field" style="margin-bottom:0">
          <label>Referencia / Nota (opcional)</label>
          <input type="text" name="notas" maxlength="200" placeholder="Ej. Recibo #001 o transferencia">
        </div>
      </div>
      <div class="cl-modal-f">
        <button type="button" class="cl-btn" onclick="document.getElementById('clModalAbono').classList.remove('open')">Cancelar</button>
        <button type="submit" class="cl-btn cl-btn-green"><i class="fa-solid fa-check"></i> Confirmar Abono</button>
      </div>
    </form>
  </div>
</div>
@endif

{{-- Modal Ajustar Crédito --}}
<div class="cl-modal-bg" id="clModalCredito" onclick="if(event.target===this) this.classList.remove('open')">
  <div class="cl-modal">
    <div class="cl-modal-h">
      <h3><i class="fa-solid fa-sliders" style="color:var(--cl-blue)"></i> Ajustar Condiciones de Crédito</h3>
      <button type="button" class="cl-btn cl-btn-sm" onclick="document.getElementById('clModalCredito').classList.remove('open')"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" action="{{ route('clientes.ajustar_credito', $cliente->id) }}">
      @csrf
      @method('PATCH')
      <div class="cl-modal-b">
        <div class="cl-field">
          <label>Condición comercial</label>
          <select name="tipo">
            <option value="contado" {{ $cliente->tipo === 'contado' ? 'selected' : '' }}>Contado</option>
            <option value="credito" {{ $cliente->tipo === 'credito' ? 'selected' : '' }}>Crédito autorizado</option>
          </select>
        </div>
        <div class="cl-field">
          <label>Límite de Crédito ({{ $simb }})</label>
          <input type="number" name="limite_credito" step="0.01" min="0" value="{{ number_format((float)$cliente->limite_credito, 2, '.', '') }}">
        </div>
        <div class="cl-field" style="margin-bottom:0">
          <label>Días de plazo</label>
          <input type="number" name="dias_credito" min="0" max="365" value="{{ (int)($cliente->dias_credito ?: 15) }}">
        </div>
      </div>
      <div class="cl-modal-f">
        <button type="button" class="cl-btn" onclick="document.getElementById('clModalCredito').classList.remove('open')">Cancelar</button>
        <button type="submit" class="cl-btn cl-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

<script>
  function clTabCxc(tab, btn) {
    btn.closest('.cl-seg').querySelectorAll('button').forEach(b => b.classList.toggle('is-active', b === btn));
    document.getElementById('clPaneCreditos').hidden = tab !== 'creditos';
    document.getElementById('clPaneAbonos').hidden = tab !== 'abonos';
  }

  function clAbrirAbono(creditoId, folio, saldo) {
    const modal = document.getElementById('clModalAbono');
    if (!modal) return;
    const sel = document.getElementById('clAbonoCreditoSel');
    if (sel) {
      sel.value = String(creditoId);
      clCambiarCreditoAbono(sel);
    }
    document.getElementById('clAbonoMonto').value = Number(saldo).toFixed(2);
    modal.classList.add('open');
  }

  function clCambiarCreditoAbono(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt) return;
    document.getElementById('clAbonoForm').action = opt.dataset.url;
    document.getElementById('clAbonoMonto').value = Number(opt.dataset.saldo || 0).toFixed(2);
    document.getElementById('clAbonoMonto').max = Number(opt.dataset.saldo || 0).toFixed(2);
  }

  let clPagoFiltro = 'todas';
  function clSetFiltroPago(filtro, btn) {
    clPagoFiltro = filtro;
    btn.closest('.cl-seg').querySelectorAll('button').forEach(b => b.classList.toggle('is-active', b === btn));
    clFiltrarHistorial();
  }

  function clFiltrarHistorial() {
    const q = (document.getElementById('clBuscarHistorial')?.value || '').trim().toLowerCase();
    const rows = Array.from(document.querySelectorAll('#clHistorialTable tbody tr[data-hist-row]'));
    let vis = 0;
    let sum = 0;
    rows.forEach(tr => {
      const okQ = !q || (tr.dataset.buscar || '').includes(q);
      const okF = clPagoFiltro === 'todas'
        || (clPagoFiltro === 'con_saldo' && tr.dataset.saldo === '1')
        || tr.dataset.pago === clPagoFiltro;
      const show = okQ && okF;
      tr.hidden = !show;
      if (show) {
        vis++;
        sum += parseFloat(tr.dataset.total || '0');
      }
    });
    const simb = @json($simb);
    document.getElementById('clHistCount').textContent = `Mostrando ${vis} de ${rows.length} compras registradas`;
    document.getElementById('clHistTotal').textContent = `${simb}${sum.toFixed(2)}`;
  }
</script>
@endsection
