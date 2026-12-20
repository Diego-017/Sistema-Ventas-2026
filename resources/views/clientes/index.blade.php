@extends('layouts.main')
@section('title','Administrar Clientes')
@section('content')

<style>
.cli-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cli-filter-card, body.dark-mode .cli-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.cli-filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}
.cli-filter-group { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.cli-filter-lbl {
  display: block;
  font-size: 0.78rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .cli-filter-lbl, body.dark-mode .cli-filter-lbl { color: #cbd5e1; }

.cli-menu-wrap { position: relative; display: inline-block; }
.cli-menu-btn {
  background: #0284c7;
  color: #ffffff;
  border: none;
  border-radius: 6px;
  padding: 7px 16px;
  font-weight: 700;
  font-size: 0.84rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}
.cli-menu-btn:hover { background: #0369a1; }
.cli-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  height: 34px;
  padding: 0 14px;
  border-radius: var(--radius, 6px);
  border: 1px solid #e2e8f0;
  background: #ffffff;
  color: #334155;
  font-size: 0.82rem;
  font-weight: 800;
  line-height: 1.2;
  text-decoration: none;
  cursor: pointer;
  white-space: nowrap;
  transition: .15s;
}
.cli-btn:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
.cli-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
.cli-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }
html.dark-mode .cli-btn, body.dark-mode .cli-btn { background: #1a1e29; border-color: #334155; color: #e2e8f0; }
html.dark-mode .cli-btn:hover, body.dark-mode .cli-btn:hover { background: #242938; border-color: #475569; color: #f1f5f9; }
html.dark-mode .cli-btn-primary, body.dark-mode .cli-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
html.dark-mode .cli-btn-primary:hover, body.dark-mode .cli-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }
.cli-menu-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  margin-top: 4px;
  min-width: 195px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,23,42,0.18);
  z-index: 999;
  display: none;
  overflow: hidden;
}
html.dark-mode .cli-menu-dropdown, body.dark-mode .cli-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.cli-menu-item {
  display: flex;
  align-items: center;
  gap: 10px;
  width: 100%;
  padding: 9px 14px;
  border: none;
  background: transparent;
  color: #1e293b;
  font-size: 0.85rem;
  font-weight: 600;
  text-align: left;
  text-decoration: none !important;
  cursor: pointer;
}
.cli-menu-item:hover { background: #f1f5f9; }
html.dark-mode .cli-menu-dropdown .cli-menu-item, body.dark-mode .cli-menu-dropdown .cli-menu-item { color: #f1f5f9 !important; }
html.dark-mode .cli-menu-dropdown .cli-menu-item:hover, body.dark-mode .cli-menu-dropdown .cli-menu-item:hover { background: #242938; }
.cli-menu-item.danger { color: #dc2626; }
.cli-menu-item.danger:hover { background: #fef2f2; color: #b91c1c; }
html.dark-mode .cli-menu-dropdown .cli-menu-item.danger, body.dark-mode .cli-menu-dropdown .cli-menu-item.danger { color: #f87171 !important; }
html.dark-mode .cli-menu-dropdown .cli-menu-item.danger:hover, body.dark-mode .cli-menu-dropdown .cli-menu-item.danger:hover { background: #3b1a1a; color: #fca5a5 !important; }

.cli-name { font-weight: 800; color: #0f172a; line-height: 1.25; }
html.dark-mode .cli-name, body.dark-mode .cli-name { color: #f1f5f9; }
.cli-sub { font-size: 0.74rem; color: #94a3b8; margin-top: 3px; }
.cli-doc { font-family: monospace; color: #334155; }
html.dark-mode .cli-doc, body.dark-mode .cli-doc { color: #cbd5e1; }
.cli-fac {
  display: inline-block;
  background: #e0f2fe;
  color: #0369a1;
  font-weight: 800;
  font-size: 0.72rem;
  padding: 3px 9px;
  border-radius: 6px;
  letter-spacing: .4px;
}
html.dark-mode .cli-fac, body.dark-mode .cli-fac { background: #0c4a6e; color: #bae6fd; }
.cli-empty { text-align: center; padding: 2.5rem 1rem; color: #94a3b8; }
.cli-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-users"></i> Clientes
    </h1>
  </div>
</div>

{{-- PANEL SUPERIOR: DEPARTAMENTO / TIPO / ESTADO / AGREGAR --}}
<div class="cli-filter-card">
  <form method="GET" action="{{ route('clientes.index') }}" id="cliFilterForm">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    <div class="cli-filter-bar">
      <div class="cli-filter-group">
        <div style="min-width:210px">
          <label class="cli-filter-lbl">Departamento</label>
          <select name="departamento" class="form-control" onchange="this.form.submit()">
            <option value="">Todos</option>
            @foreach($departamentos as $depto)
              <option value="{{ $depto }}" {{ request('departamento') === $depto ? 'selected' : '' }}>{{ $depto }}</option>
            @endforeach
          </select>
        </div>
        <div style="min-width:160px">
          <label class="cli-filter-lbl">Tipo</label>
          <select name="tipo" class="form-control" onchange="this.form.submit()">
            <option value="">Todos</option>
            <option value="contado" {{ request('tipo') === 'contado' ? 'selected' : '' }}>Contado</option>
            <option value="credito" {{ request('tipo') === 'credito' ? 'selected' : '' }}>Crédito</option>
          </select>
        </div>
        <div style="min-width:160px">
          <label class="cli-filter-lbl">Estado</label>
          <select name="estado" class="form-control" onchange="this.form.submit()">
            <option value="">Todos</option>
            <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
        </div>
      </div>

      <div style="display:flex; gap:8px; align-items:center">
        @if(request()->hasAny(['q','departamento','tipo','estado']))
          <a href="{{ route('clientes.index') }}" class="cli-btn" title="Limpiar filtros" aria-label="Limpiar filtros">
            <i class="fa-solid fa-eraser"></i>
          </a>
        @endif
        <a href="{{ route('clientes.crear') }}" class="cli-btn cli-btn-primary">
          <i class="fa-solid fa-user-plus"></i> Agregar Cliente
        </a>
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BARRA: MOSTRAR / BUSCAR --}}
    <div class="table-toolbar" style="padding:14px 18px; border-bottom:1px solid #e2e8f0">
      <form method="GET" action="{{ route('clientes.index') }}" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; width:100%">
        <input type="hidden" name="departamento" value="{{ request('departamento') }}">
        <input type="hidden" name="tipo" value="{{ request('tipo') }}">
        <input type="hidden" name="estado" value="{{ request('estado') }}">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">

        <div style="display:flex; align-items:center; gap:8px">
          <span style="font-size:0.85rem; color:#94a3b8">Mostrar:</span>
          <select name="per_page" class="form-control" style="width:auto; padding:6px 12px; font-weight:700" onchange="this.form.submit()">
            <option value="10"  {{ $perPage == 10  ? 'selected' : '' }}>10 registros</option>
            <option value="25"  {{ $perPage == 25  ? 'selected' : '' }}>25 registros</option>
            <option value="50"  {{ $perPage == 50  ? 'selected' : '' }}>50 registros</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 registros</option>
          </select>
        </div>

        <div style="display:flex; align-items:center; gap:8px">
          <span style="font-size:0.85rem; color:#94a3b8; font-weight:700">Buscar:</span>
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Nombre, correo, teléfono, NIT/DUI..." class="form-control" style="width:280px">
          <button type="submit" class="cli-btn" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>

    @php
      $curSort = $sort ?? 'id';
      $curDir  = $dir ?? 'asc';
      $sortUrl = function(string $col) use ($curSort, $curDir) {
          $nextDir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
          return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir]);
      };
      $sortIcon = function(string $col) use ($curSort, $curDir) {
          if ($curSort !== $col) return '<i class="fa-solid fa-sort" style="opacity:0.35; margin-left:4px"></i>';
          return $curDir === 'asc'
              ? '<i class="fa-solid fa-sort-up" style="color:#0284c7; margin-left:4px"></i>'
              : '<i class="fa-solid fa-sort-down" style="color:#0284c7; margin-left:4px"></i>';
      };
    @endphp

    <table class="table" id="cliTable" style="margin:0; width:100%; border-collapse:collapse">
        <thead>
          <tr>
            <th style="width:54px"><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap"># {!! $sortIcon('id') !!}</a></th>
            <th><a href="{{ $sortUrl('nombre') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Nombre {!! $sortIcon('nombre') !!}</a></th>
            <th><a href="{{ $sortUrl('direccion') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Dirección {!! $sortIcon('direccion') !!}</a></th>
            <th><a href="{{ $sortUrl('telefono') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Teléfono {!! $sortIcon('telefono') !!}</a></th>
            <th><a href="{{ $sortUrl('email') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Correo {!! $sortIcon('email') !!}</a></th>
            <th><a href="{{ $sortUrl('facturar_con') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Facturar {!! $sortIcon('facturar_con') !!}</a></th>
            <th><a href="{{ $sortUrl('documento') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Nit / Dui {!! $sortIcon('documento') !!}</a></th>
            <th style="white-space:nowrap"><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">F. Creación {!! $sortIcon('created_at') !!}</a></th>
            <th style="white-space:nowrap"><a href="{{ $sortUrl('ultima_compra') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Ult. Compra {!! $sortIcon('ultima_compra') !!}</a></th>
            <th style="text-align:right; white-space:nowrap">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($clientes as $c)
          @php
            $numFila = ($clientes->firstItem() ?? 1) + $loop->index;
            $doc     = $c->nit ?: ($c->dui ?: '—');
            $factura = strtoupper($c->facturar_con ?: 'FAC');
            $ultima  = $c->ultima_compra ? \Illuminate\Support\Carbon::parse($c->ultima_compra)->format('d-m-Y') : '—';
          @endphp
          <tr class="{{ $c->activo ? '' : 'row-inactive' }}">
            <td style="color:#94a3b8; font-weight:700">{{ $numFila }}</td>
            <td>
              <div class="cli-name">{{ $c->nombre }}</div>
              @if($c->nombre_comercial && $c->nombre_comercial !== $c->nombre)
                <div class="cli-sub">{{ $c->nombre_comercial }}</div>
              @endif
              @if(!$c->activo)
                <span class="badge badge-danger" style="font-size:.6rem; margin-top:3px">Inactivo</span>
              @endif
            </td>
            <td style="font-size:0.86rem">{{ $c->direccion ?: '—' }}</td>
            <td style="white-space:nowrap">{{ $c->telefono ?: '—' }}</td>
            <td style="font-size:0.85rem">{{ $c->email ?: '—' }}</td>
            <td><span class="cli-fac">{{ $factura }}</span></td>
            <td><span class="cli-doc">{{ $doc }}</span></td>
            <td style="white-space:nowrap">{{ optional($c->created_at)->format('d-m-Y') ?? '—' }}</td>
            <td style="white-space:nowrap">
              {{ $ultima }}
              @if($c->tipo === 'credito')
                <span class="badge badge-warning" style="font-size:.6rem; margin-left:4px"><i class="fa-solid fa-credit-card"></i> Crédito</span>
              @endif
            </td>
            <td style="text-align:right; white-space:nowrap">
              <div class="cli-menu-wrap">
                <button type="button" class="cli-menu-btn" onclick="toggleCliMenu({{ $c->id }}, event)">
                  Menu <i class="fa-solid fa-caret-down"></i>
                </button>
                <div id="cliMenu-{{ $c->id }}" class="cli-menu-dropdown">
                  <button type="button" class="cli-menu-item" onclick='closeAllCliMenus(); mostrarDetalleCliente(@json($c))'>
                    <i class="fa-solid fa-eye" style="width:16px"></i> Ver
                  </button>
                  <a href="{{ route('clientes.show', $c->id) }}" class="cli-menu-item">
                    <i class="fa-solid fa-clock-rotate-left" style="width:16px"></i> Historial y Saldo
                  </a>
                  <a href="{{ route('clientes.editar', $c->id) }}" class="cli-menu-item">
                    <i class="fa-solid fa-pen-to-square" style="width:16px"></i> Editar
                  </a>
                  @if(session('user.rol') === 'admin')
                  <a href="{{ route('clientes.confirmar_eliminar', $c->id) }}" class="cli-menu-item danger">
                    <i class="fa-solid fa-trash" style="width:16px"></i> Eliminar
                  </a>
                  @endif
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="cli-empty">
              <i class="fa-solid fa-users-slash"></i>
              No hay clientes registrados con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>

    <div class="table-footer">
      {{ $clientes->links() }}
    </div>
  </div>
</div>

@include('partials.det_modal_styles')
@php
  $cliLogoPath = \App\Models\Configuracion::get('logo_path', '');
  $cliNegocio  = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technology');
@endphp

{{-- MODAL INLINE: VER FICHA DE CLIENTE EN LA MISMA PANTALLA --}}
<style>
  .cli-det-kpis {
    display:grid; grid-template-columns:repeat(4,minmax(0,1fr));
    border-bottom:1px solid #e2e8f0; background:#f8fafc;
  }
  @media (max-width:720px) { .cli-det-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
  .cli-det-kpi {
    padding:12px 18px; border-right:1px solid #e2e8f0;
  }
  .cli-det-kpi:last-child { border-right:none; }
  .cli-det-kpi-lbl { font-size:11.5px; color:#64748b; font-weight:600; margin-bottom:4px; }
  .cli-det-kpi-val { font-size:18px; font-weight:800; color:#0f172a; line-height:1.2; font-variant-numeric:tabular-nums; }
  .cli-det-kpi-sub { font-size:11px; color:#64748b; margin-top:3px; }
  .cli-det-copy {
    display:inline-flex; align-items:center; justify-content:center;
    width:24px; height:24px; border-radius:6px; border:1px solid transparent;
    background:transparent; color:#64748b; cursor:pointer; vertical-align:middle; margin-left:4px;
    transition:.15s;
  }
  .cli-det-copy:hover { background:#f1f5f9; border-color:#cbd5e1; color:#0f172a; }
  .cli-det-wa {
    display:inline-flex; align-items:center; gap:5px; padding:2px 9px; border-radius:7px;
    border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; font-size:11.5px;
    font-weight:700; text-decoration:none; margin-left:6px; vertical-align:middle;
  }
  .cli-det-wa:hover { background:#dcfce7; }
  .cli-det-addr {
    padding:14px 22px; font-size:12.5px; color:#475569; border-bottom:1px solid #e2e8f0;
    display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap;
  }
  .cli-det-map {
    display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:8px;
    border:1px solid #cbd5e1; background:#fff; color:#334155; font-size:12px; font-weight:700;
    text-decoration:none; white-space:nowrap; transition:.15s;
  }
  .cli-det-map:hover { border-color:#0284c7; color:#0284c7; }
  .cli-det-recent { padding:14px 22px 6px; }
  .cli-det-recent-head {
    display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;
  }
  .cli-det-recent-title { font-size:13px; font-weight:800; color:#0f172a; display:inline-flex; align-items:center; gap:7px; }
  .cli-det-recent-title i { color:#0284c7; }
  .cli-det-ver-todas { font-size:12px; font-weight:700; color:#0284c7; text-decoration:none; }
  .cli-det-ver-todas:hover { text-decoration:underline; }
  .cli-det-btn-green {
    background:#f0f9ff !important; color:#0369a1 !important; border-color:#bae6fd !important;
  }
  .cli-det-btn-green:hover { background:#e0f2fe !important; border-color:#7dd3fc !important; }
  .cli-det-st-pagada { color:#10b981; font-weight:700; }
  .cli-det-st-pendiente { color:#d97706; font-weight:700; }
  .cli-kpi-blue { color:#0284c7; }
  .cli-link { color:#0284c7; }
  .cli-venta-link { color:#0284c7; font-weight:700; text-decoration:none; }
  .cli-venta-link:hover { color:#0369a1; text-decoration:underline; }
  .cli-det-recent .vta-det-table th {
    background:#f8f9fc; color:#858796; font-size:.74rem; font-weight:700;
    text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #e2e8f0;
  }
  .cli-det-recent .vta-det-table td { border-bottom-color:#f1f3f8; }
  .vta-det-card .vta-det-btn-blue { background:#0284c7; border-color:#0284c7; }
  .vta-det-card .vta-det-btn-blue:hover { background:#0369a1; border-color:#0369a1; }
  html.dark-mode .vta-det-card .vta-det-btn-blue, body.dark-mode .vta-det-card .vta-det-btn-blue { background:#0284c7 !important; border-color:#0284c7 !important; color:#fff !important; }
  html.dark-mode .vta-det-card .vta-det-btn-blue:hover, body.dark-mode .vta-det-card .vta-det-btn-blue:hover { background:#0369a1 !important; border-color:#0369a1 !important; }

  html.dark-mode .cli-det-kpis, body.dark-mode .cli-det-kpis { background:#202534; border-color:#2c3244; }
  html.dark-mode .cli-det-kpi, body.dark-mode .cli-det-kpi { border-color:#334155; }
  html.dark-mode .cli-det-kpi-lbl, body.dark-mode .cli-det-kpi-lbl,
  html.dark-mode .cli-det-kpi-sub, body.dark-mode .cli-det-kpi-sub { color:#94a3b8; }
  html.dark-mode .cli-det-kpi-val, body.dark-mode .cli-det-kpi-val { color:#f1f5f9; }
  html.dark-mode .cli-det-copy:hover, body.dark-mode .cli-det-copy:hover { background:#334155; border-color:#475569; color:#f1f5f9; }
  html.dark-mode .cli-det-wa, body.dark-mode .cli-det-wa { background:#064e3b; border-color:#065f46; color:#6ee7b7; }
  html.dark-mode .cli-det-addr, body.dark-mode .cli-det-addr { border-color:#334155; color:#cbd5e1; }
  html.dark-mode .cli-det-map, body.dark-mode .cli-det-map { background:#0f172a; border-color:#334155; color:#e2e8f0; }
  html.dark-mode .cli-det-recent-title, body.dark-mode .cli-det-recent-title { color:#f1f5f9; }
  html.dark-mode .cli-det-recent-title i, body.dark-mode .cli-det-recent-title i,
  html.dark-mode .cli-det-ver-todas, body.dark-mode .cli-det-ver-todas,
  html.dark-mode .cli-link, body.dark-mode .cli-link,
  html.dark-mode .cli-venta-link, body.dark-mode .cli-venta-link,
  html.dark-mode .cli-kpi-blue, body.dark-mode .cli-kpi-blue { color:#38bdf8 !important; }
  html.dark-mode .cli-det-btn-green, body.dark-mode .cli-det-btn-green { background:#0c2433 !important; border-color:#1e4e6e !important; color:#7dd3fc !important; }
  html.dark-mode .cli-det-btn-green:hover, body.dark-mode .cli-det-btn-green:hover { background:#0e2c3f !important; border-color:#0369a1 !important; }
  html.dark-mode .cli-det-recent .vta-det-table th, body.dark-mode .cli-det-recent .vta-det-table th { background:#202534; color:#94a3b8; border-color:#2c3244; }
  html.dark-mode .cli-det-recent .vta-det-table td, body.dark-mode .cli-det-recent .vta-det-table td { border-color:#2c3244; }
</style>

<div id="modalDetalleCliente" class="modal-overlay modal-slide-up" onclick="if(event.target===this)cerrarDetalleCliente()" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:15px">
  <div class="vta-det-card" style="max-height:92vh;overflow-y:auto">
    <div class="vta-det-head">
      <div>
        <div style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <span>Ficha de Cliente</span>
          <span>&middot;</span>
          <strong id="modalClienteTipo">Contado</strong>
          <span>&middot;</span>
          <span id="modalClienteDocTipo">Consumidor Final</span>
        </div>
        <h2 id="modalClienteNombre" style="margin:4px 0 3px;font-size:22px;font-weight:800;letter-spacing:-.02em">Cliente</h2>
        <div style="font-size:12px;color:#64748b">
          Comercial: <strong id="modalClienteComercial">—</strong> &middot; NRC: <strong id="modalClienteNrc">No inscrito</strong>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:12px">
        <div class="vta-det-logo" style="min-width:120px;padding:8px 12px">
          @if($cliLogoPath && file_exists(public_path($cliLogoPath)))
            <img src="{{ asset($cliLogoPath) }}" alt="{{ $cliNegocio }}">
          @else
            <span style="font-weight:800;color:#0f172a;font-size:12px">{{ strtoupper($cliNegocio) }}</span>
          @endif
        </div>
        <button type="button" onclick="cerrarDetalleCliente()" style="background:transparent;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1">&times;</button>
      </div>
    </div>

    <div class="cli-det-kpis">
      <div class="cli-det-kpi">
        <div class="cli-det-kpi-lbl">Total comprado</div>
        <div class="cli-det-kpi-val" id="modalKpiTotal">$0.00</div>
        <div class="cli-det-kpi-sub" id="modalKpiTotalSub">0 ventas &middot; 0 cotiz.</div>
      </div>
      <div class="cli-det-kpi">
        <div class="cli-det-kpi-lbl">Saldo pendiente</div>
        <div class="cli-det-kpi-val" id="modalKpiSaldo" style="color:#f59e0b">$0.00</div>
        <div class="cli-det-kpi-sub" id="modalKpiSaldoSub">Sin saldo pendiente</div>
      </div>
      <div class="cli-det-kpi">
        <div class="cli-det-kpi-lbl">Crédito disponible</div>
        <div class="cli-det-kpi-val cli-kpi-blue" id="modalKpiDisp">$0.00</div>
        <div class="cli-det-kpi-sub" id="modalKpiDispSub">Contado</div>
      </div>
      <div class="cli-det-kpi">
        <div class="cli-det-kpi-lbl">Última compra</div>
        <div class="cli-det-kpi-val" id="modalKpiUltima" style="font-size:16px">Sin compras</div>
        <div class="cli-det-kpi-sub" id="modalKpiUltimaSub">—</div>
      </div>
    </div>

    <div class="vta-det-parties">
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:5px">Identificación Fiscal</div>
        <div style="font-size:13px;font-weight:800">
          DUI / NIT: <span id="modalClienteDoc" class="cli-link">—</span>
          <button type="button" class="cli-det-copy" title="Copiar documento" onclick="cliCopyText('modalClienteDoc', this)">
            <i class="fa-solid fa-copy"></i>
          </button>
        </div>
        <div style="font-size:12px;color:#64748b;margin-top:4px">Giro: <span id="modalClienteGiro">—</span></div>
        <div style="font-size:12px;color:#64748b;margin-top:4px">Reglas: <span id="modalClienteReglas">Régimen estándar</span></div>
      </div>
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:5px">Contacto y Envío DTE</div>
        <div style="font-size:13px;font-weight:800;display:flex;align-items:center;flex-wrap:wrap;gap:4px">
          <span>Tel: <span id="modalClienteTel">—</span></span>
          <a id="modalClienteWa" href="#" target="_blank" rel="noopener" class="cli-det-wa" style="display:none">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
          </a>
        </div>
        <div style="font-size:12px;color:#64748b;margin-top:4px;display:flex;align-items:center;gap:4px">
          <span id="modalClienteEmail">—</span>
          <button type="button" id="modalClienteEmailCopy" class="cli-det-copy" title="Copiar correo" onclick="cliCopyText('modalClienteEmail', this)" style="display:none">
            <i class="fa-solid fa-copy"></i>
          </button>
        </div>
        <div style="font-size:12px;color:#64748b;margin-top:4px">Envío automático DTE: <strong id="modalClienteDte">Sin correo</strong></div>
      </div>
    </div>

    <div class="cli-det-addr">
      <div>
        <div><strong>Dirección:</strong> <span id="modalClienteDir">—</span></div>
        <div style="margin-top:4px"><strong>Departamento / Municipio:</strong> <span id="modalClienteDepto">—</span> / <span id="modalClienteMun">—</span></div>
      </div>
      <a id="modalClienteMapa" href="#" target="_blank" rel="noopener" class="cli-det-map">
        <i class="fa-solid fa-location-dot"></i> Ver mapa
      </a>
    </div>

    <div class="cli-det-recent">
      <div class="cli-det-recent-head">
        <span class="cli-det-recent-title"><i class="fa-solid fa-clock"></i> Últimas compras</span>
        <a id="modalClienteVerTodas" href="#" class="cli-det-ver-todas">Ver todas (0)</a>
      </div>
      <div class="vta-det-table-wrap">
        <table class="vta-det-table">
          <thead>
            <tr>
              <th>Documento</th>
              <th>Fecha</th>
              <th>Pago</th>
              <th>Estado</th>
              <th class="r">Total</th>
            </tr>
          </thead>
          <tbody id="modalClienteComprasBody">
            <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:16px">Sin compras registradas.</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="vta-det-actions">
      <a id="modalClienteBtnFicha" href="#" class="vta-det-btn vta-det-btn-blue">
        <i class="fa-solid fa-file-invoice-dollar"></i> Ver Historial y Saldo
      </a>
      <a id="modalClienteBtnPdf" href="#" target="_blank" class="vta-det-btn">
        <i class="fa-solid fa-file-pdf"></i> Estado de Cuenta PDF
      </a>
      <a id="modalClienteBtnEditar" href="#" class="vta-det-btn">
        <i class="fa-solid fa-pen"></i> Editar Ficha
      </a>
      <a id="modalClienteBtnVender" href="#" class="vta-det-btn cli-det-btn-green">
        <i class="fa-solid fa-cart-plus"></i> Vender
      </a>
      <button type="button" onclick="cerrarDetalleCliente()" class="vta-det-btn vta-det-btn-dark" style="margin-left:auto">Cerrar</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
function closeAllCliMenus() {
  document.querySelectorAll('.cli-menu-dropdown').forEach(d => d.style.display = 'none');
}
function toggleCliMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('cliMenu-' + id);
  if (!menu) return;
  const isOpen = menu.style.display === 'block';
  closeAllCliMenus();
  if (isOpen) return;

  // Abrir hacia arriba si no hay espacio suficiente debajo del botón.
  menu.style.display = 'block';
  const need = menu.offsetHeight || 200;
  const rect = ev.currentTarget.getBoundingClientRect();
  if (window.innerHeight - rect.bottom < need + 12) {
    menu.style.top = 'auto';
    menu.style.bottom = '100%';
    menu.style.marginTop = '0';
    menu.style.marginBottom = '4px';
  } else {
    menu.style.bottom = 'auto';
    menu.style.top = '100%';
    menu.style.marginBottom = '0';
    menu.style.marginTop = '4px';
  }
}
document.addEventListener('click', closeAllCliMenus);

function cliCopyText(elId, btn) {
  const txt = (document.getElementById(elId)?.textContent || '').trim();
  if (!txt || txt === '—') return;
  navigator.clipboard?.writeText(txt).then(() => {
    const icon = btn.querySelector('i');
    if (icon) {
      const prev = icon.className;
      icon.className = 'fa-solid fa-check';
      btn.style.color = '#10b981';
      setTimeout(() => { icon.className = prev; btn.style.color = ''; }, 1300);
    }
  });
}

function cliFmtMoney(n) {
  return '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function mostrarDetalleCliente(c) {
  document.getElementById('modalClienteNombre').textContent = c.nombre || 'Cliente';
  document.getElementById('modalClienteComercial').textContent = c.nombre_comercial || '—';
  document.getElementById('modalClienteTipo').innerHTML = c.tipo === 'credito'
    ? '<span style="color:#0284c7"><i class="fa-solid fa-credit-card"></i> Crédito</span>'
    : '<span style="color:#10b981"><i class="fa-solid fa-money-bill-wave"></i> Contado</span>';
  document.getElementById('modalClienteDocTipo').textContent = c.facturar_con || (c.nrc ? 'Contribuyente' : 'Consumidor Final');
  document.getElementById('modalClienteDoc').textContent = c.dui || c.nit || c.documento || '—';
  document.getElementById('modalClienteNrc').textContent = c.nrc || 'No inscrito';
  document.getElementById('modalClienteGiro').textContent = c.giro || '—';

  const reglas = [];
  if (c.retiene_iva) reglas.push('Retiene IVA');
  if (c.retiene_renta) reglas.push('Retiene Renta');
  if (c.aplica_percepcion) reglas.push('Percepción');
  document.getElementById('modalClienteReglas').textContent = reglas.length ? reglas.join(' · ') : 'Régimen estándar';

  const tel = c.telefono || '';
  document.getElementById('modalClienteTel').textContent = tel || '—';
  const waBtn = document.getElementById('modalClienteWa');
  const digits = tel.replace(/\D/g, '');
  if (digits.length >= 8) {
    const waNum = digits.length === 8 ? '503' + digits : digits;
    waBtn.href = 'https://wa.me/' + waNum;
    waBtn.style.display = 'inline-flex';
  } else {
    waBtn.style.display = 'none';
  }

  const email = c.email || '';
  document.getElementById('modalClienteEmail').textContent = email || '—';
  document.getElementById('modalClienteEmailCopy').style.display = email ? 'inline-flex' : 'none';
  document.getElementById('modalClienteDte').textContent = email ? 'Activado' : 'Sin correo';

  const dir = c.direccion || '';
  const depto = c.departamento || '';
  const mun = c.municipio || '';
  document.getElementById('modalClienteDir').textContent = dir || '—';
  document.getElementById('modalClienteDepto').textContent = depto || '—';
  document.getElementById('modalClienteMun').textContent = mun || '—';
  const mapQuery = [dir, mun, depto, 'El Salvador'].filter(Boolean).join(', ');
  const mapBtn = document.getElementById('modalClienteMapa');
  mapBtn.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(mapQuery);

  // KPIs reales
  const vCount = Number(c.ventas_count || 0);
  const cCount = Number(c.cotiz_count || 0);
  document.getElementById('modalKpiTotal').textContent = cliFmtMoney(c.total_comprado || 0);
  document.getElementById('modalKpiTotalSub').textContent = `${vCount} ${vCount === 1 ? 'venta' : 'ventas'} · ${cCount} cotiz.`;

  const saldoPend = Number(c.saldo_pendiente || 0);
  const saldoEl = document.getElementById('modalKpiSaldo');
  saldoEl.textContent = cliFmtMoney(saldoPend);
  saldoEl.style.color = saldoPend > 0 ? '#f59e0b' : '#10b981';
  document.getElementById('modalKpiSaldoSub').textContent = saldoPend > 0 ? 'Con crédito activo' : 'Sin saldo pendiente';

  const lim = Number(c.limite_credito || 0);
  const dias = Number(c.dias_credito || 0);
  const disp = Number(c.credito_disponible || 0);
  document.getElementById('modalKpiDisp').textContent = cliFmtMoney(disp);
  document.getElementById('modalKpiDispSub').textContent = (c.tipo === 'credito' && lim > 0)
    ? `Cupo ${cliFmtMoney(lim)} · ${dias}d`
    : 'Contado';

  const ultFecha = c.ultima_compra ? String(c.ultima_compra).slice(0, 10) : '';
  document.getElementById('modalKpiUltima').textContent = ultFecha || 'Sin compras';
  document.getElementById('modalKpiUltimaSub').textContent = c.ultima_venta_doc
    ? `${c.ultima_venta_doc} · ${cliFmtMoney(c.ultima_venta_total || 0)}`
    : '—';

  // Últimas compras
  document.getElementById('modalClienteVerTodas').textContent = `Ver todas (${vCount})`;
  document.getElementById('modalClienteVerTodas').href = `/clientes/${c.id}`;

  const tbody = document.getElementById('modalClienteComprasBody');
  const compras = Array.isArray(c.ultimas_compras) ? c.ultimas_compras : [];
  if (compras.length) {
    tbody.innerHTML = compras.map(v => {
      const stCls = v.estado === 'Pendiente' ? 'cli-det-st-pendiente' : 'cli-det-st-pagada';
      return `<tr>
        <td><a href="/ventas/${v.id}" class="cli-venta-link">${v.codigo || '—'}</a></td>
        <td>${v.fecha || '—'}</td>
        <td>${v.pago || 'Efectivo'}</td>
        <td class="${stCls}">${v.estado || 'Pagada'}</td>
        <td class="r" style="font-weight:700">${cliFmtMoney(v.total)}</td>
      </tr>`;
    }).join('');
  } else {
    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:16px">Sin compras registradas.</td></tr>';
  }

  document.getElementById('modalClienteBtnFicha').href = `/clientes/${c.id}`;
  document.getElementById('modalClienteBtnPdf').href = `/clientes/${c.id}/estado-cuenta-pdf`;
  document.getElementById('modalClienteBtnEditar').href = `/clientes/${c.id}/editar`;
  document.getElementById('modalClienteBtnVender').href = `/ventas/nueva?cliente_id=${c.id}`;

  abrirModalAnimado('modalDetalleCliente');
}

function cerrarDetalleCliente() {
  cerrarModalAnimado('modalDetalleCliente');
}
</script>
@endpush

@endsection
