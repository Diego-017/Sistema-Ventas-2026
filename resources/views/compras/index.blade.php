@extends('layouts.main')
@section('title','Administrar Compras')
@section('content')
@php
  $monSimbolo = \App\Models\Configuracion::get('simbolo_moneda', '$') ?: '$';
@endphp
<style>
  .cmp-page { padding: 4px 0 28px; }
  .cmp-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
  .cmp-head-title { display: flex; align-items: center; gap: 10px; margin: 0; font-size: 1.7rem; font-weight: 900; letter-spacing: -.03em; color: #0f172a; line-height: 1.15; }
  .cmp-head-title i { color: #2563eb; font-size: 1.3rem; }
  .cmp-head-right { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
  .cmp-crumb { display: flex; align-items: center; gap: 8px; font-size: .86rem; font-weight: 600; color: #64748b; }
  .cmp-crumb a { color: #2563eb; font-weight: 800; text-decoration: none; }
  .cmp-crumb a:hover { text-decoration: underline; }
  .cmp-crumb .is-current { color: #0f172a; font-weight: 800; }
  html.dark-mode .cmp-head-title, body.dark-mode .cmp-head-title,
  html.dark-mode .cmp-crumb .is-current, body.dark-mode .cmp-crumb .is-current { color: #f8fafc; }
  html.dark-mode .cmp-head-title i, body.dark-mode .cmp-head-title i,
  html.dark-mode .cmp-crumb a, body.dark-mode .cmp-crumb a { color: #60a5fa; }
  html.dark-mode .cmp-crumb, body.dark-mode .cmp-crumb { color: #94a3b8; }

  .cmp-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    height: 38px; padding: 0 15px; border-radius: 9px; border: 1px solid #e2e8f0;
    background: #ffffff; color: #0f172a; font-family: inherit; font-size: 12.5px; font-weight: 800;
    cursor: pointer; text-decoration: none; white-space: nowrap; line-height: 1;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
  }
  .cmp-btn:hover { background: #f1f5f9; }
  .cmp-btn-primary { background: #2563eb; border-color: #2563eb; color: #ffffff; }
  .cmp-btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; color: #ffffff; }
  html.dark-mode .cmp-btn, body.dark-mode .cmp-btn { background: #1c2538; border-color: #2a3650; color: #f1f5f9; }
  html.dark-mode .cmp-btn:hover, body.dark-mode .cmp-btn:hover { background: #26324a; }
  html.dark-mode .cmp-btn-primary, body.dark-mode .cmp-btn-primary { background: #2563eb; border-color: #2563eb; color: #ffffff; }
  html.dark-mode .cmp-btn-primary:hover, body.dark-mode .cmp-btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }

  .cmp-filter {
    background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px;
    padding: 16px 18px; margin-bottom: 16px;
    box-shadow: 0 12px 34px rgba(15, 23, 42, .06);
  }
  html.dark-mode .cmp-filter, body.dark-mode .cmp-filter {
    background: #151b2b; border-color: #2a3650; box-shadow: 0 18px 48px rgba(0, 0, 0, .35);
  }
  .cmp-filter-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)) minmax(200px, 1.35fr); gap: 12px; align-items: end; }
  @media (max-width: 1080px) { .cmp-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 560px)  { .cmp-filter-grid { grid-template-columns: 1fr; } }
  .cmp-lbl { display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 5px; }
  html.dark-mode .cmp-lbl, body.dark-mode .cmp-lbl { color: #94a3b8; }
  .cmp-input {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 9px;
    border: 1px solid #e2e8f0; background: #ffffff; color: #0f172a;
    font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .cmp-input::placeholder { color: #94a3b8; font-weight: 500; }
  .cmp-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .14); }
  html.dark-mode .cmp-input, body.dark-mode .cmp-input {
    background: #101726; border-color: #2a3650; color: #f1f5f9; color-scheme: dark;
  }
  html.dark-mode .cmp-input:focus, body.dark-mode .cmp-input:focus { border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96, 165, 250, .16); }
  .cmp-filter-actions { display: flex; align-items: center; gap: 8px; margin-top: 14px; flex-wrap: wrap; }

  .cmp-card {
    background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;
    box-shadow: 0 12px 34px rgba(15, 23, 42, .06);
  }
  html.dark-mode .cmp-card, body.dark-mode .cmp-card {
    background: #151b2b; border-color: #2a3650; box-shadow: 0 18px 48px rgba(0, 0, 0, .35);
  }
  .cmp-card-head {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 14px 18px; border-bottom: 1px solid #e2e8f0;
  }
  html.dark-mode .cmp-card-head, body.dark-mode .cmp-card-head { border-color: #2a3650; }
  .cmp-card-title { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 800; color: #0f172a; }
  .cmp-card-title i { color: #2563eb; }
  html.dark-mode .cmp-card-title, body.dark-mode .cmp-card-title { color: #f1f5f9; }
  html.dark-mode .cmp-card-title i, body.dark-mode .cmp-card-title i { color: #60a5fa; }
  .cmp-count {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    font-size: 11px; font-weight: 800; color: #475569; background: #f1f5f9;
  }
  html.dark-mode .cmp-count, body.dark-mode .cmp-count { background: #1f2a3e; color: #cbd5e1; }

  .cmp-table-wrap { overflow-x: auto; }
  .cmp-table { width: 100%; border-collapse: collapse; font-size: 12.5px; min-width: 1020px; }
  .cmp-table th {
    text-align: left; padding: 10px 12px; font-size: 10px; letter-spacing: .05em; text-transform: uppercase;
    color: #64748b; font-weight: 800; background: #f8fafc; border-bottom: 1px solid #e2e8f0; white-space: nowrap;
  }
  .cmp-table th a { color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
  .cmp-table th a:hover { color: #2563eb; }
  .cmp-table td { padding: 11px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #0f172a; }
  .cmp-table tbody tr:last-child td { border-bottom: none; }
  .cmp-table tbody tr:hover td { background: #f8fafc; }
  html.dark-mode .cmp-table th, body.dark-mode .cmp-table th { background: #101726; color: #94a3b8; border-color: #2a3650; }
  html.dark-mode .cmp-table td, body.dark-mode .cmp-table td { color: #f1f5f9; border-color: #233049; }
  html.dark-mode .cmp-table tbody tr:hover td, body.dark-mode .cmp-table tbody tr:hover td { background: #1a2234; }
  html.dark-mode .cmp-table th a:hover, body.dark-mode .cmp-table th a:hover { color: #60a5fa; }

  .cmp-code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-weight: 800; font-size: 12px; color: #2563eb; white-space: nowrap; }
  html.dark-mode .cmp-code, body.dark-mode .cmp-code { color: #60a5fa; }
  .cmp-strong { font-weight: 700; white-space: nowrap; }
  .cmp-row-sub { margin-top: 2px; font-size: 10.5px; font-weight: 600; color: #64748b; white-space: nowrap; }
  html.dark-mode .cmp-row-sub, body.dark-mode .cmp-row-sub { color: #94a3b8; }
  .cmp-prov { font-weight: 800; text-transform: uppercase; letter-spacing: .01em; }
  .cmp-concept { max-width: 240px; font-weight: 600; color: #334155; }
  html.dark-mode .cmp-concept, body.dark-mode .cmp-concept { color: #cbd5e1; }
  .cmp-muted { color: #64748b; font-weight: 600; white-space: nowrap; }
  html.dark-mode .cmp-muted, body.dark-mode .cmp-muted { color: #94a3b8; }
  .cmp-total { font-weight: 900; color: #059669; white-space: nowrap; }
  html.dark-mode .cmp-total, body.dark-mode .cmp-total { color: #34d399; }

  .cmp-chip {
    display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px;
    font-size: 10.5px; font-weight: 800; line-height: 1.5; white-space: nowrap;
  }
  .cmp-chip::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
  .cmp-chip-finalizado { color: #047857; background: rgba(16, 185, 129, .12); }
  .cmp-chip-pendiente  { color: #b45309; background: rgba(245, 158, 11, .15); }
  .cmp-chip-anulado    { color: #b91c1c; background: rgba(220, 38, 38, .12); }
  html.dark-mode .cmp-chip-finalizado, body.dark-mode .cmp-chip-finalizado { color: #34d399; background: rgba(52, 211, 153, .12); }
  html.dark-mode .cmp-chip-pendiente, body.dark-mode .cmp-chip-pendiente { color: #fbbf24; background: rgba(251, 191, 36, .14); }
  html.dark-mode .cmp-chip-anulado, body.dark-mode .cmp-chip-anulado { color: #f87171; background: rgba(248, 113, 113, .14); }

  .cmp-actions-cell { text-align: right; white-space: nowrap; }
  .cmp-actions { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; }
  .cmp-more {
    display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px;
    border: 1px solid #e2e8f0; background: #ffffff; color: #475569; cursor: pointer; line-height: 1;
    transition: background .15s ease, border-color .15s ease;
  }
  .cmp-more:hover { background: #f1f5f9; border-color: #cbd5e1; }
  html.dark-mode .cmp-more, body.dark-mode .cmp-more { background: #1c2538; border-color: #2a3650; color: #cbd5e1; }
  html.dark-mode .cmp-more:hover, body.dark-mode .cmp-more:hover { background: #26324a; }

  .cmp-menu-wrap { position: relative; display: inline-block; }
  .cmp-menu-dropdown {
    position: fixed; top: 0; left: 0; min-width: 190px; display: none; overflow: hidden;
    background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, .22); z-index: 10050;
  }
  html.dark-mode .cmp-menu-dropdown, body.dark-mode .cmp-menu-dropdown { background: #1a2234; border-color: #334155; }
  .cmp-menu-item {
    display: flex; align-items: center; gap: 10px; width: 100%; padding: 9px 14px; border: none;
    background: transparent; color: #1e293b; font-family: inherit; font-size: 12px; font-weight: 700;
    text-align: left; text-decoration: none !important; cursor: pointer;
  }
  .cmp-menu-item:hover { background: #f1f5f9; }
  .cmp-menu-item.is-primary { color: #1d4ed8; }
  .cmp-menu-item.is-primary:hover { background: rgba(37, 99, 235, .08); }
  .cmp-menu-item.is-danger { color: #dc2626; }
  .cmp-menu-item.is-danger:hover { background: rgba(220, 38, 38, .08); }
  html.dark-mode .cmp-menu-item, body.dark-mode .cmp-menu-item { color: #f1f5f9; }
  html.dark-mode .cmp-menu-item:hover, body.dark-mode .cmp-menu-item:hover { background: #242e42; }
  html.dark-mode .cmp-menu-item.is-primary, body.dark-mode .cmp-menu-item.is-primary { color: #93c5fd; }
  html.dark-mode .cmp-menu-item.is-danger, body.dark-mode .cmp-menu-item.is-danger { color: #f87171; }
  html.dark-mode .cmp-menu-item.is-danger:hover, body.dark-mode .cmp-menu-item.is-danger:hover { background: rgba(248, 113, 113, .12); }

  .cmp-empty { text-align: center; padding: 40px 12px !important; color: #94a3b8 !important; font-weight: 600; }
  .cmp-empty i { display: block; font-size: 1.8rem; opacity: .35; margin-bottom: 8px; }
  .cmp-pagination { padding: 12px 16px; border-top: 1px solid #e2e8f0; }
  html.dark-mode .cmp-pagination, body.dark-mode .cmp-pagination { border-color: #2a3650; }

  #modalDetalleCompra {
    position: fixed; inset: 0; z-index: 10060; display: none; align-items: flex-start; justify-content: center;
    padding: 20px; overflow-y: auto; background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px);
  }
  #modalDetalleCompra > .cmpd-modal-wrap { width: 100%; max-width: 920px; margin: auto; }
  #modalDetalleCompra .cmpd-loading {
    background: #ffffff; color: #64748b; border-radius: 16px; padding: 46px 20px; text-align: center;
    font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  html.dark-mode #modalDetalleCompra .cmpd-loading, body.dark-mode #modalDetalleCompra .cmpd-loading { background: #151b2b; color: #94a3b8; }
</style>

<div class="cmp-page">
  <div class="cmp-head">
    <h1 class="cmp-head-title"><i class="fa-solid fa-cart-shopping"></i> Administrar Compras</h1>
    <div class="cmp-head-right">
      <div class="cmp-crumb">
        <a href="{{ route('dashboard') }}">Inicio</a>
        <span>/</span>
        <span class="is-current">Compras</span>
      </div>
      <a href="{{ route('compras.crear') }}" class="cmp-btn cmp-btn-primary">
        <i class="fa-solid fa-plus"></i> Agregar Compra
      </a>
    </div>
  </div>

  <form method="GET" action="{{ route('compras.index') }}" class="cmp-filter">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <div class="cmp-filter-grid">
      <div>
        <label class="cmp-lbl" for="cmpDesde">Desde</label>
        <input id="cmpDesde" type="date" name="desde" value="{{ request('desde') }}" class="cmp-input">
      </div>
      <div>
        <label class="cmp-lbl" for="cmpHasta">Hasta</label>
        <input id="cmpHasta" type="date" name="hasta" value="{{ request('hasta') }}" class="cmp-input">
      </div>
      <div>
        <label class="cmp-lbl" for="cmpSucursal">Sucursal</label>
        <select id="cmpSucursal" name="sucursal" class="cmp-input">
          <option value="">Todas</option>
          @foreach($sucursales as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="cmp-lbl" for="cmpEstado">Estado</label>
        <select id="cmpEstado" name="estado" class="cmp-input">
          <option value="">Todos</option>
          <option value="completada" {{ request('estado') === 'completada' ? 'selected' : '' }}>Finalizado</option>
          <option value="pendiente"  {{ request('estado') === 'pendiente'  ? 'selected' : '' }}>No Transmitido</option>
          <option value="anulada"    {{ request('estado') === 'anulada'    ? 'selected' : '' }}>Anulado</option>
        </select>
      </div>
      <div>
        <label class="cmp-lbl" for="cmpBuscar">Buscar</label>
        <input id="cmpBuscar" type="search" name="q" value="{{ request('q') }}" class="cmp-input" placeholder="Código, proveedor, documento...">
      </div>
    </div>
    <div class="cmp-filter-actions">
      <button type="submit" class="cmp-btn cmp-btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Mostrar</button>
      <a href="{{ route('compras.index') }}" class="cmp-btn"><i class="fa-solid fa-rotate-left"></i> Limpiar</a>
    </div>
  </form>

  @php
    $curSort = $sort ?? 'id';
    $curDir  = $dir ?? 'desc';
    $sortUrl = function (string $col) use ($curSort, $curDir) {
        $nextDir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir]);
    };
    $sortIcon = function (string $col) use ($curSort, $curDir) {
        if ($curSort !== $col) return '<i class="fa-solid fa-sort" style="opacity:0.35"></i>';
        return $curDir === 'asc'
            ? '<i class="fa-solid fa-sort-up" style="color:#2563eb"></i>'
            : '<i class="fa-solid fa-sort-down" style="color:#2563eb"></i>';
    };
  @endphp

  <div class="cmp-card">
    <div class="cmp-card-head">
      <div class="cmp-card-title"><i class="fa-solid fa-list"></i> Compras registradas</div>
      <span class="cmp-count">{{ $compras->total() }} {{ $compras->total() === 1 ? 'registro' : 'registros' }}</span>
    </div>

    <div class="cmp-table-wrap">
      <table class="cmp-table" id="comprasTable">
        <thead>
          <tr>
            <th><a href="{{ $sortUrl('id') }}">Comprobante {!! $sortIcon('id') !!}</a></th>
            <th><a href="{{ $sortUrl('created_at') }}">Fecha {!! $sortIcon('created_at') !!}</a></th>
            <th><a href="{{ $sortUrl('documento') }}">Documento {!! $sortIcon('documento') !!}</a></th>
            <th>Proveedor</th>
            <th><a href="{{ $sortUrl('concepto') }}">Concepto {!! $sortIcon('concepto') !!}</a></th>
            <th><a href="{{ $sortUrl('usuario') }}">Registrado por {!! $sortIcon('usuario') !!}</a></th>
            <th style="text-align:right"><a href="{{ $sortUrl('total') }}">Total {!! $sortIcon('total') !!}</a></th>
            <th><a href="{{ $sortUrl('estado') }}">Estado {!! $sortIcon('estado') !!}</a></th>
            <th style="text-align:right">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($compras as $c)
          @php
            $estadoLabel = $c->estado === 'completada' ? 'Finalizado' : ($c->estado === 'pendiente' ? 'No Transmitido' : 'Anulado');
            $estadoClass = $c->estado === 'completada' ? 'cmp-chip-finalizado' : ($c->estado === 'pendiente' ? 'cmp-chip-pendiente' : 'cmp-chip-anulado');

            $tipoRaw   = trim((string) ($c->tipo_documento ?? ''));
            $tipoCorto = match (mb_strtolower($tipoRaw)) {
                'credito fiscal', 'comprobante de credito fiscal', 'ccf' => 'CCF',
                'factura', 'factura electronica', 'factura de consumo' => 'FAC',
                'nota de remision', 'remision' => 'NR',
                'sin documento', 'sin doc' => 'SD',
                'comprobante de retencion' => 'CR',
                'nota de credito' => 'NC',
                default => $tipoRaw !== '' ? mb_strtoupper(mb_substr($tipoRaw, 0, 6)) : 'DOC',
            };
            $docNum   = trim((string) ($c->numero_documento ?? ''));
            $docLabel = $tipoCorto . ($docNum !== '' ? ' · ' . $docNum : '');
            $itemsQty = $c->items->count();
            $udsQty   = (int) $c->items->sum('cantidad');
            $provDoc  = $c->proveedor->nrc ?? ($c->proveedor->nit ?? null);
          @endphp
          <tr>
            <td>
              <div class="cmp-code">{{ $c->codigo }}</div>
              <div class="cmp-row-sub">#{{ $c->id }} · {{ $itemsQty }} {{ $itemsQty === 1 ? 'ítem' : 'ítems' }} · {{ $udsQty }} uds</div>
            </td>
            <td>
              <div class="cmp-strong">{{ $c->created_at->format('d/m/Y') }}</div>
              <div class="cmp-row-sub">{{ $c->created_at->format('g:i A') }}</div>
            </td>
            <td>
              <div class="cmp-strong">{{ $docLabel }}</div>
              <div class="cmp-row-sub">Fecha doc: {{ $c->fecha_documento ? \Illuminate\Support\Carbon::parse($c->fecha_documento)->format('d/m/Y') : '—' }}</div>
            </td>
            <td>
              <div class="cmp-prov">{{ mb_strtoupper($c->proveedor->nombre ?? 'Sin proveedor') }}</div>
              @if($provDoc)<div class="cmp-row-sub">NRC/NIT: {{ $provDoc }}</div>@endif
            </td>
            <td class="cmp-concept">{{ $c->concepto ?: 'COMPRA' }}</td>
            <td class="cmp-muted">{{ $c->usuario->nombre ?? 'Sistema' }}</td>
            <td style="text-align:right"><span class="cmp-total">{{ $monSimbolo }}{{ number_format((float) $c->total, 2) }}</span></td>
            <td><span class="cmp-chip {{ $estadoClass }}">{{ $estadoLabel }}</span></td>
            <td class="cmp-actions-cell">
              <div class="cmp-actions">
                <div class="cmp-menu-wrap">
                  <button type="button" class="cmp-more" onclick="toggleCmpMenu({{ $c->id }}, event)" title="Más acciones" aria-label="Más acciones">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                  </button>
                  <div id="cmpMenu-{{ $c->id }}" class="cmp-menu-dropdown">
                    <button type="button" class="cmp-menu-item is-primary" onclick="abrirDetalleCompra({{ $c->id }})">
                      <i class="fa-solid fa-eye" style="width:16px"></i> Ver compra
                    </button>
                    <a href="{{ route('compras.pdf', $c->id) }}" target="_blank" rel="noopener" class="cmp-menu-item">
                      <i class="fa-solid fa-file-pdf" style="width:16px"></i> Imprimir PDF
                    </a>
                    @if($c->estado === 'pendiente')
                    <button type="button" class="cmp-menu-item" onclick="retransmitirCompra({{ $c->id }})">
                      <i class="fa-solid fa-share-nodes" style="width:16px"></i> Retransmitir
                    </button>
                    @endif
                    @if($c->estado === 'completada')
                    <button type="button" class="cmp-menu-item is-danger" onclick="anularCompra({{ $c->id }})">
                      <i class="fa-solid fa-ban" style="width:16px"></i> Anular
                    </button>
                    @endif
                  </div>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="cmp-empty">
              <i class="fa-solid fa-cart-shopping"></i>
              No hay compras registradas con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="cmp-pagination table-footer">
      {{ $compras->links() }}
    </div>
  </div>
</div>

{{-- MODAL: VER COMPROBANTE DE COMPRA --}}
<div id="modalDetalleCompra" class="cmpd-overlay" onclick="if(event.target===this)cerrarDetalleCompra()" data-base-url="{{ url('/inventario/compras') }}" role="dialog" aria-modal="true" aria-label="Comprobante de compra" aria-hidden="true">
  <div class="cmpd-modal-wrap" id="modalDetalleCompraBody"></div>
</div>
@endsection

@push('scripts')
@include('compras._detalle_scripts')
<script>
  var CMP_BASE_URL = @json(url('/inventario/compras'));
  var _cmpDetalleReq = 0;

  function closeAllCmpMenus() {
    document.querySelectorAll('.cmp-menu-dropdown').forEach(function (m) { m.style.display = 'none'; });
  }

  function toggleCmpMenu(id, ev) {
    if (ev) ev.stopPropagation();
    var menu = document.getElementById('cmpMenu-' + id);
    if (!menu) return;

    var wasOpen = menu.style.display === 'block';
    closeAllCmpMenus();
    if (wasOpen) return;

    menu.style.display = 'block';

    var rect = ev.currentTarget.getBoundingClientRect();
    var mw = menu.offsetWidth || 190;
    var mh = menu.offsetHeight || 170;

    var left = rect.right - mw;
    if (left < 8) left = 8;
    if (left + mw > window.innerWidth - 8) left = window.innerWidth - mw - 8;

    var top = rect.bottom + 4;
    if (window.innerHeight - rect.bottom < mh + 12) {
      top = rect.top - mh - 4;
      if (top < 8) top = 8;
    }

    menu.style.left = left + 'px';
    menu.style.top = top + 'px';
  }

  document.addEventListener('click', closeAllCmpMenus);
  window.addEventListener('scroll', closeAllCmpMenus, true);
  window.addEventListener('resize', closeAllCmpMenus);

  function pedirJson(url, method) {
    return fetch(url, {
      method: method,
      credentials: 'same-origin',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (d) {
        if (!r.ok || !d.ok) throw new Error(d.error || 'No se pudo completar la operación.');
        return d;
      });
    });
  }

  function anularCompra(id) {
    closeAllCmpMenus();
    if (!confirm('¿Anular esta compra? Se revertirá el stock ingresado.')) return;
    pedirJson(CMP_BASE_URL + '/' + id + '/anular', 'PATCH')
      .then(function () { location.reload(); })
      .catch(function (err) { alert(err.message || 'No se pudo anular la compra.'); });
  }

  function retransmitirCompra(id) {
    closeAllCmpMenus();
    if (!confirm('¿Marcar esta compra como transmitida/finalizada?')) return;
    pedirJson(CMP_BASE_URL + '/' + id + '/retransmitir', 'PATCH')
      .then(function () { location.reload(); })
      .catch(function (err) { alert(err.message || 'No se pudo retransmitir la compra.'); });
  }

  function abrirDetalleCompra(id, trigger) {
    var modal = document.getElementById('modalDetalleCompra');
    var body = document.getElementById('modalDetalleCompraBody');
    if (!modal || !body) return;
    closeAllCmpMenus();

    if (trigger) trigger.disabled = true;
    var reqId = ++_cmpDetalleReq;
    modal.setAttribute('aria-hidden', 'false');
    body.innerHTML = '<div class="cmpd-loading"><i class="fa-solid fa-spinner fa-spin"></i> Cargando comprobante de compra...</div>';
    if (typeof abrirModalAnimado === 'function') abrirModalAnimado(modal);
    else { modal.style.display = 'flex'; modal.classList.add('visible'); }

    fetch(CMP_BASE_URL + '/' + id + '?partial=1', {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    }).then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.text();
    }).then(function (html) {
      if (reqId !== _cmpDetalleReq) return;
      body.innerHTML = html;
      if (window.CmpDetalle) window.CmpDetalle.initAll();
      modal.scrollTop = 0;
      // Animación de entrada del comprobante (deslizar desde abajo)
      var card = body.querySelector('.cmpd-card');
      if (card) {
        card.classList.add('cmpd-entering');
        var quitarEntrada = function () { card.classList.remove('cmpd-entering'); };
        card.addEventListener('animationend', quitarEntrada, { once: true });
        setTimeout(quitarEntrada, 600);
      }
    }).catch(function (err) {
      if (reqId !== _cmpDetalleReq) return;
      console.error(err);
      body.innerHTML = '<div class="cmpd-loading"><i class="fa-solid fa-triangle-exclamation"></i> No se pudo cargar el comprobante de compra.</div>';
    }).finally(function () {
      if (trigger) trigger.disabled = false;
    });
  }

  function cerrarDetalleCompra() {
    var modal = document.getElementById('modalDetalleCompra');
    if (!modal) return;
    _cmpDetalleReq++;
    closeAllCmpMenus();
    var clear = function () {
      var body = document.getElementById('modalDetalleCompraBody');
      if (body) body.innerHTML = '';
      modal.setAttribute('aria-hidden', 'true');
    };
    var card = document.querySelector('#modalDetalleCompraBody .cmpd-card');
    if (card) card.classList.remove('cmpd-entering');
    if (typeof cerrarModalAnimado === 'function') {
      cerrarModalAnimado(modal, clear);
    } else {
      modal.classList.remove('visible');
      modal.style.display = 'none';
      clear();
    }
  }

  @if (session('success'))
    <script>
      try { localStorage.removeItem('digitalspos_compra_borrador_v1'); } catch (e) {}
    </script>
  @endif
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      var modal = document.getElementById('modalDetalleCompra');
      if (modal && modal.style.display === 'flex') cerrarDetalleCompra();
    }
  });
</script>
@endpush
