@extends('layouts.main')
@section('title','Administrar Ventas')
@section('content')

<style>
.vta-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .vta-filter-card, body.dark-mode .vta-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.vta-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr) auto;
  gap: 12px;
  align-items: end;
}
@media (max-width: 980px) { .vta-filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px) { .vta-filter-grid { grid-template-columns: 1fr; } }

.vta-filter-lbl {
  display: block;
  font-size: 0.8rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .vta-filter-lbl, body.dark-mode .vta-filter-lbl { color: #cbd5e1; }

.vta-toggle-btn {
  background: none;
  border: none;
  padding: 0;
  font-size: 1.15rem;
  cursor: pointer;
  line-height: 1;
  margin-right: 6px;
  vertical-align: middle;
}
.vta-toggle-btn.is-closed { color: #0284c7; }
.vta-toggle-btn.is-open { color: #dc2626; }

.venta-expand-row td {
  background: #f8fafc !important;
  padding: 14px 20px !important;
  border-bottom: 1px solid #e2e8f0 !important;
}
html.dark-mode .venta-expand-row td, body.dark-mode .venta-expand-row td {
  background: #151822 !important;
  border-color: #2c3244 !important;
}

.vta-menu-wrap {
  position: relative;
  display: inline-block;
}
.vta-menu-btn {
  background: #0284c7;
  color: #ffffff;
  border: none;
  border-radius: 6px;
  padding: 7px 18px;
  font-weight: 700;
  font-size: 0.85rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.vta-menu-btn:hover { background: #0369a1; }

.vta-menu-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  margin-top: 4px;
  min-width: 175px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,23,42,0.18);
  z-index: 999;
  display: none;
  overflow: hidden;
}
html.dark-mode .vta-menu-dropdown, body.dark-mode .vta-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.vta-menu-item {
  display: flex;
  align-items: center;
  gap: 10px;
  width: 100%;
  padding: 9px 14px;
  border: none;
  background: transparent;
  color: #1e293b;
  font-size: 0.86rem;
  font-weight: 600;
  text-align: left;
  text-decoration: none !important;
  cursor: pointer;
}
.vta-menu-item:hover { background: #f1f5f9; }
html.dark-mode .vta-menu-item, body.dark-mode .vta-menu-item { color: #f1f5f9; }
html.dark-mode .vta-menu-item:hover, body.dark-mode .vta-menu-item:hover { background: #242938; }

/* ── Modal Ver Venta: aparece deslizándose desde abajo y queda centrado ── */
#modalVerVenta {
  align-items: center !important;
  justify-content: center;
  padding: 16px !important;
  background: rgba(0,0,0,0) !important;
  transition: background .28s ease;
}
#modalVerVenta.visible { background: rgba(0,0,0,0.65) !important; }
#modalVerVenta .dp-modal-box,
#modalVerVenta .vta-det-card {
  width: 100%;
  max-width: 760px;
  max-height: 90vh;
  margin: 0;
  border-radius: 16px !important;
  box-shadow: 0 18px 50px rgba(0,0,0,.45);
  transform: translateY(110vh);
  transition: transform .36s cubic-bezier(.22,1,.36,1);
  will-change: transform;
}
#modalVerVenta.visible .dp-modal-box,
#modalVerVenta.visible .vta-det-card { transform: translateY(0); }
@media (prefers-reduced-motion: reduce) {
  #modalVerVenta, #modalVerVenta .dp-modal-box, #modalVerVenta .vta-det-card { transition: none !important; }
}
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-clipboard-list"></i> Administrar Ventas
    </h1>
    <p class="page-sub" style="color:#94a3b8; margin-top:4px">Historial de transacciones de ventas y comprobantes emitidos</p>
  </div>
</div>

{{-- PANEL SUPERIOR DE FILTROS (IMAGEN 1) --}}
<div class="vta-filter-card">
  <form method="GET" action="{{ route('ventas.index') }}">
    <input type="hidden" name="per_page" value="{{ $perPage ?? 25 }}">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <div class="vta-filter-grid">
      <div>
        <label class="vta-filter-lbl">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
      </div>
      <div>
        <label class="vta-filter-lbl">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
      </div>
      <div>
        <label class="vta-filter-lbl">Sucursal</label>
        <select name="sucursal" class="form-control">
          <option value="">Todas</option>
          @foreach($sucursales ?? [] as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="vta-filter-lbl">Estado</label>
        <select name="estado" class="form-control">
          <option value="">Seleccionar</option>
          <option value="completada" {{ request('estado') === 'completada' ? 'selected' : '' }}>Completada / Activo</option>
          <option value="anulada" {{ request('estado') === 'anulada' ? 'selected' : '' }}>Anulada</option>
          <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente / Preventa</option>
          <option value="transmitido" {{ request('estado') === 'transmitido' ? 'selected' : '' }}>Transmitido</option>
          <option value="no_transmitido" {{ request('estado') === 'no_transmitido' ? 'selected' : '' }}>No Transmitido</option>
        </select>
      </div>
      <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-end">
        <button type="submit" class="btn btn-primary" style="font-weight:800; width:100%; display:flex; align-items:center; justify-content:center; gap:6px">
          <i class="fa-solid fa-magnifying-glass"></i> Mostrar
        </button>
        <a href="{{ route('ventas.nueva') }}" class="btn btn-primary" style="font-weight:800; width:100%; display:flex; align-items:center; justify-content:center; gap:6px; background:#0284c7; border:none">
          <i class="fa-solid fa-plus"></i> Agregar Venta
        </a>
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px;">
  <div class="card-body p-0">
    {{-- Barra de Búsqueda y Selector de Registros --}}
    <div class="table-toolbar" style="padding:14px 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
      <div style="display:flex; align-items:center; gap:10px; flex:1; max-width:420px">
        <form method="GET" action="{{ route('ventas.index') }}" style="display:flex; gap:8px; width:100%">
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por código, número de control, cliente..." class="form-control" style="flex:1">
          <input type="hidden" name="per_page" value="{{ $perPage ?? 25 }}">
          <input type="hidden" name="desde" value="{{ request('desde') }}">
          <input type="hidden" name="hasta" value="{{ request('hasta') }}">
          <input type="hidden" name="sucursal" value="{{ request('sucursal') }}">
          <input type="hidden" name="estado" value="{{ request('estado') }}">
          <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
      </div>

      <div style="display:flex; align-items:center; gap:8px">
        <span style="font-size:0.85rem; color:#94a3b8">Mostrar:</span>
        <select class="form-control" style="width:auto; padding:6px 12px; font-weight:700" onchange="window.location='{{ route('ventas.index') }}?q={{ urlencode(request('q','')) }}&desde={{ urlencode(request('desde','')) }}&hasta={{ urlencode(request('hasta','')) }}&sucursal={{ urlencode(request('sucursal','')) }}&estado={{ urlencode(request('estado','')) }}&per_page=' + this.value">
          <option value="10" {{ ($perPage ?? 25) == 10 ? 'selected' : '' }}>10 registros</option>
          <option value="25" {{ ($perPage ?? 25) == 25 ? 'selected' : '' }}>25 registros</option>
          <option value="50" {{ ($perPage ?? 25) == 50 ? 'selected' : '' }}>50 registros</option>
          <option value="100" {{ ($perPage ?? 25) == 100 ? 'selected' : '' }}>100 registros</option>
        </select>
      </div>
    </div>

    {{-- Tabla de Ventas (Estructura 10 columnas + signo + desplegable) --}}
    @php
      $curSort = $sort ?? 'created_at';
      $curDir  = $dir ?? 'desc';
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
    <div style="overflow-x:auto">
      <table class="table" id="ventasTable" style="margin:0">
        <thead>
          <tr>
            <th><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">ID {!! $sortIcon('id') !!}</a></th>
            <th><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Fecha {!! $sortIcon('created_at') !!}</a></th>
            <th>Hora</th>
            <th><a href="{{ $sortUrl('numero_control') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Numero Control {!! $sortIcon('numero_control') !!}</a></th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th>Cajero</th>
            <th><a href="{{ $sortUrl('codigo') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Documento {!! $sortIcon('codigo') !!}</a></th>
            <th><a href="{{ $sortUrl('total') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Total {!! $sortIcon('total') !!}</a></th>
            <th><a href="{{ $sortUrl('estado_transmision') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Transmitido {!! $sortIcon('estado_transmision') !!}</a></th>
          </tr>
        </thead>
        <tbody>
          @forelse($ventas as $v)
          @php
            $vData = $v->load('items.producto', 'cliente', 'usuario', 'caja', 'credito');
            $numControl = $v->numero_control ?: ('DTE-01-S001P001-' . str_pad($v->id, 15, '0', STR_PAD_LEFT));
            $esTransmitido = ($v->estado_transmision === 'transmitido') || ($v->estado === 'completada' && $v->estado_transmision !== 'no_transmitido');
          @endphp
          <tr>
            <td style="white-space:nowrap">
              <button type="button" class="vta-toggle-btn is-closed" onclick="toggleVentaRow({{ $v->id }}, this)" title="Desplegar opciones">
                <i class="fa-solid fa-circle-plus"></i>
              </button>
              <span style="font-family:monospace; font-weight:700">{{ $v->id }}</span>
            </td>
            <td style="white-space:nowrap">{{ $v->created_at->format('d-m-Y') }}</td>
            <td style="white-space:nowrap; color:#64748b">{{ $v->created_at->format('g:i A') }}</td>
            <td style="font-family:monospace; font-size:0.8rem">{{ $numControl }}</td>
            <td><strong>{{ strtoupper($v->cliente->nombre ?? 'CLIENTES VARIOS') }}</strong></td>
            <td>{{ $v->vendedor->nombre ?? $v->usuario->nombre ?? 'Sistema' }}</td>
            <td>{{ $v->cajero->nombre ?? $v->caja?->usuario?->nombre ?? $v->usuario->nombre ?? 'Sistema' }}</td>
            <td style="white-space:nowrap">
              <button type="button" onclick='mostrarDetalleVenta(@json($vData))'
                      style="background:none; border:none; padding:0; font-family:monospace; font-weight:700; color:#0284c7; cursor:pointer; text-decoration:underline">
                {{ $v->codigo }}
              </button>
            </td>
            <td><strong style="color:#10b981; font-size:0.95rem">{{ number_format($v->total, 2) }}</strong></td>
            <td>
              @if($esTransmitido)
                <span class="badge badge-primary" style="background:#0284c7; color:#fff; font-weight:700; padding:4px 10px; border-radius:6px">Transmitido</span>
              @else
                <span class="badge badge-warning" style="font-weight:700; padding:4px 10px; border-radius:6px">No Transmitido</span>
              @endif
            </td>
          </tr>

          {{-- FILA DESPLEGABLE CON SIGNO MÁS (IMAGEN 2) --}}
          <tr id="ventaExpand-{{ $v->id }}" class="venta-expand-row" style="display:none">
            <td colspan="10">
              <div style="display:flex; flex-direction:column; gap:12px">
                <div style="display:flex; align-items:center; gap:24px; flex-wrap:wrap">
                  <div>
                    <strong style="margin-right:8px">Estado</strong>
                    <span class="badge badge-{{ $v->estado === 'completada' ? 'primary' : ($v->estado === 'anulada' ? 'danger' : 'warning') }}" style="padding:4px 10px; font-size:0.8rem">
                      {{ $v->estado === 'completada' ? 'Activo' : ucfirst($v->estado) }}
                    </span>
                  </div>
                  <div style="font-size:0.84rem; color:#64748b">
                    <strong>Items:</strong> {{ $v->items->count() }} prod. ({{ $v->items->sum('cantidad') }} uds)
                  </div>
                  @if($v->caja)
                  <div style="font-size:0.84rem; color:#64748b">
                    <strong>Sucursal:</strong> {{ $v->caja->sucursal ?? 'Central' }} · <strong>Caja:</strong> {{ $v->caja->nombre }}
                  </div>
                  @endif
                </div>

                <div style="display:flex; align-items:center; gap:16px">
                  <strong>Acciones</strong>
                  <div class="vta-menu-wrap">
                    <button type="button" class="vta-menu-btn" onclick="toggleVentaMenu({{ $v->id }}, event)">
                      Menu <i class="fa-solid fa-caret-down"></i>
                    </button>
                    <div id="ventaMenu-{{ $v->id }}" class="vta-menu-dropdown">
                      @if($v->estado === 'completada')
                      <button type="button" class="vta-menu-item" onclick="anularVenta({{ $v->id }})">
                        <i class="fa-solid fa-xmark" style="width:16px"></i> Anular
                      </button>
                      @endif
                      <a href="{{ route('impresoras.ticket', $v->id) }}" target="_blank" class="vta-menu-item">
                        <i class="fa-solid fa-print" style="width:16px"></i> Reimprimir
                      </a>
                      <a href="{{ route('ventas.pdf', $v->id) }}" target="_blank" class="vta-menu-item">
                        <i class="fa-solid fa-file-pdf" style="width:16px"></i> PDF
                      </a>
                      <button type="button" class="vta-menu-item" onclick='closeAllVentaMenus(); mostrarDetalleVenta(@json($vData))'>
                        <i class="fa-solid fa-eye" style="width:16px"></i> Ver
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center text-muted" style="padding:2.5rem">
              <i class="fa-solid fa-receipt" style="font-size:2rem; opacity:0.3; margin-bottom:8px; display:block"></i>
              No hay ventas registradas con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Paginación Global --}}
    <div class="table-footer">
      {{ $ventas->links() }}
    </div>
  </div>
</div>

{{-- ── MODAL VER VENTA (DISEÑO IMÁGENES 2, 3 Y 4) ────────────────────────── --}}
@php
  $vtaLogoPath = \App\Models\Configuracion::get('logo_path', '');
  $vtaNegocio  = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technology');
@endphp
<style>
  .vta-det-card {
    background:#ffffff; color:#0f172a; border-radius:16px; width:100%; max-width:740px;
    border:1px solid #e2e8f0; box-shadow:0 24px 60px rgba(0,0,0,0.35); overflow:hidden;
  }
  html.dark-mode .vta-det-card, body.dark-mode .vta-det-card {
    background:#111827; color:#f1f5f9; border-color:#1f2937;
  }
  .vta-det-head {
    padding:18px 22px 14px; border-bottom:1px solid #e2e8f0;
    display:flex; justify-content:space-between; align-items:flex-start; gap:14px;
  }
  html.dark-mode .vta-det-head, body.dark-mode .vta-det-head { border-color:#1f2937; }
  .vta-det-logo {
    border:1px solid #e2e8f0; border-radius:10px; padding:6px 12px; background:#fff;
    display:flex; align-items:center; justify-content:center; min-height:46px;
  }
  .vta-det-logo img { max-height:36px; max-width:130px; object-fit:contain; }
  .vta-det-dte {
    padding:10px 22px; background:#f8fafc; border-bottom:1px solid #e2e8f0;
    font-size:11.5px; color:#475569; line-height:1.55;
  }
  html.dark-mode .vta-det-dte, body.dark-mode .vta-det-dte {
    background:#0f172a; border-color:#1f2937; color:#94a3b8;
  }
  .vta-det-parties {
    display:grid; grid-template-columns:1fr 1fr; gap:18px; padding:14px 22px; border-bottom:1px solid #e2e8f0;
  }
  html.dark-mode .vta-det-parties, body.dark-mode .vta-det-parties { border-color:#1f2937; }
  @media (max-width:640px) { .vta-det-parties { grid-template-columns:1fr; } }
  .vta-det-table-wrap {
    border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; margin-bottom:14px;
  }
  html.dark-mode .vta-det-table-wrap, body.dark-mode .vta-det-table-wrap { border-color:#1f2937; }
  .vta-det-table { width:100%; border-collapse:collapse; font-size:12.5px; }
  .vta-det-table th {
    background:#f8fafc; color:#64748b; font-size:10.5px; font-weight:800;
    text-transform:uppercase; padding:9px 12px; border-bottom:1px solid #e2e8f0; text-align:left;
  }
  html.dark-mode .vta-det-table th, body.dark-mode .vta-det-table th {
    background:#0f172a; color:#94a3b8; border-color:#1f2937;
  }
  .vta-det-table td { padding:10px 12px; border-bottom:1px solid #f1f5f9; }
  html.dark-mode .vta-det-table td, body.dark-mode .vta-det-table td { border-color:#1f2937; }
  .vta-det-table tr:last-child td { border-bottom:none; }
  .vta-det-actions {
    padding:14px 22px 18px; border-top:1px solid #e2e8f0; background:#f8fafc;
    display:flex; flex-wrap:wrap; align-items:center; gap:8px;
  }
  html.dark-mode .vta-det-actions, body.dark-mode .vta-det-actions {
    background:#0f172a; border-color:#1f2937;
  }
  .vta-det-btn {
    display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 12px;
    border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#0f172a;
    font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s;
  }
  .vta-det-btn:hover { background:#f1f5f9; }
  html.dark-mode .vta-det-btn, body.dark-mode .vta-det-btn {
    background:#1e293b; border-color:#334155; color:#f1f5f9;
  }
  .vta-det-btn-blue { background:#2563eb; border-color:#2563eb; color:#fff !important; }
  .vta-det-btn-blue:hover { background:#1d4ed8; }
  .vta-det-btn-green { color:#16a34a !important; border-color:#86efac; }
  .vta-det-btn-danger { color:#dc2626 !important; border-color:#fecaca; }
  .vta-det-btn-dark { background:#0f172a; border-color:#0f172a; color:#fff !important; }

  .vta-cmp-overlay {
    position:fixed; inset:0; z-index:100000;
    background:rgba(15, 23, 42, .88); backdrop-filter:blur(4px);
    display:none; flex-direction:column; align-items:center; padding:16px 18px 24px; overflow-y:auto;
  }
  .vta-cmp-overlay.open { display:flex; }
  .vta-cmp-bar {
    width:100%; max-width:960px; background:#0f172a; border:1px solid #334155; border-radius:12px;
    padding:10px 14px; display:flex; flex-direction:column; gap:10px;
    box-shadow:0 18px 40px rgba(0,0,0,.45); margin-bottom:18px;
  }
  .vta-cmp-row { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; }
  .vta-cmp-btn {
    display:inline-flex; align-items:center; gap:6px; height:32px; padding:0 11px;
    border-radius:8px; border:1px solid #334155; background:#1e293b; color:#e2e8f0;
    font-size:12px; font-weight:700; cursor:pointer; text-decoration:none;
  }
  .vta-cmp-btn.active { background:#fff; color:#0f172a; border-color:#fff; }
  .vta-cmp-btn-blue { background:#2563eb; border-color:#2563eb; color:#fff; }
  .vta-cmp-frame {
    width:360px; max-width:100%; height:640px; min-height:520px;
    background:#fff; border:none; border-radius:12px; box-shadow:0 24px 60px rgba(0,0,0,.55);
    transition:width .2s ease;
  }
  .vta-cmp-frame.is-dte { width:920px; height:76vh; }
</style>

<div id="modalVerVenta" onclick="if(event.target===this) cerrarModalVerVenta()" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div class="vta-det-card" style="max-height:92vh;overflow-y:auto">
    {{-- Header --}}
    <div class="vta-det-head">
      <div>
        <div style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <span id="modalVentaDocTipo">Factura de Consumidor Final</span>
          <span>&middot;</span>
          <span id="modalVentaSucursal">Casa Matriz</span>
          <span>&middot;</span>
          <strong id="modalVentaEstado" style="color:#16a34a">Completada</strong>
        </div>
        <h2 id="modalVentaCodigo" style="margin:4px 0 3px;font-size:22px;font-weight:800;letter-spacing:-.02em">VTA-000000</h2>
        <div style="font-size:12px;color:#64748b">
          <span id="modalVentaFecha"></span> &middot; Cajero / Vendedor: <strong id="modalVentaUsuario">Administrador</strong>
        </div>
      </div>

      <div style="display:flex;align-items:flex-start;gap:12px">
        <div class="vta-det-logo">
          @if($vtaLogoPath && file_exists(public_path($vtaLogoPath)))
            <img src="{{ asset($vtaLogoPath) }}" alt="{{ $vtaNegocio }}">
          @else
            <div style="display:flex;align-items:center;gap:8px">
              <span style="width:28px;height:28px;border-radius:7px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800">A</span>
              <span style="font-weight:800;color:#0f172a;font-size:12px">{{ strtoupper($vtaNegocio) }}</span>
            </div>
          @endif
        </div>
        <button type="button" onclick="cerrarModalVerVenta()" style="background:transparent;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1">&times;</button>
      </div>
    </div>

    {{-- DTE Metadata --}}
    <div class="vta-det-dte">
      <div style="display:flex;flex-wrap:wrap;gap:6px 14px;align-items:center">
        <span><strong>Control:</strong> <span id="modalVentaControl" style="font-family:monospace">DTE-01-M001</span></span>
        <span>&middot;</span>
        <span><strong>Transmisión:</strong> Normal</span>
        <span>&middot;</span>
        <span><strong>Cód. Gen:</strong> <span id="modalVentaUuid" style="font-family:monospace"></span></span>
      </div>
      <div style="margin-top:4px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <button type="button" onclick="vtaCopiarUuid()" style="background:none;border:none;padding:0;color:#2563eb;font-weight:700;cursor:pointer;font-size:11.5px">
          <i class="fa-regular fa-copy"></i> Copiar UUID
        </button>
        <span><strong>Sello de Recepción:</strong> <span id="modalVentaSello" style="font-family:monospace"></span></span>
      </div>
    </div>

    {{-- Receptor y Condición de Pago --}}
    <div class="vta-det-parties">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px">
          <span style="font-size:11.5px;color:#64748b;font-weight:600">Receptor / Cliente</span>
          <a id="modalVentaClienteHist" href="#" style="font-size:11.5px;font-weight:700;color:#2563eb;text-decoration:none">Historial y Saldo &rarr;</a>
        </div>
        <div id="modalVentaCliente" style="font-size:14px;font-weight:800">Clientes Varios</div>
        <div id="modalVentaClienteDoc" style="font-size:11.5px;color:#64748b;margin-top:2px">Doc: 00000000-0</div>
      </div>

      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:4px">Condición de Pago y Saldo</div>
        <div id="modalVentaTipo" style="font-size:14px;font-weight:800">Contado &middot; Efectivo</div>
        <div id="modalVentaPagoDesc" style="font-size:11.5px;color:#64748b;margin-top:2px">Pago aplicado íntegramente ($0.00)</div>
      </div>
    </div>

    {{-- Productos Facturados --}}
    <div style="padding:16px 22px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong style="font-size:13px"><i class="fa-solid fa-bag-shopping" style="color:#2563eb;margin-right:6px"></i> Productos Facturados</strong>
        <span id="modalVentaUnidades" style="font-size:11.5px;color:#64748b;font-weight:600">0 unidades totales</span>
      </div>

      <div class="vta-det-table-wrap">
        <table class="vta-det-table">
          <thead>
            <tr>
              <th style="width:36px">#</th>
              <th>Producto</th>
              <th>Tributo</th>
              <th style="text-align:center">Cant.</th>
              <th style="text-align:right">Precio Unit.</th>
              <th style="text-align:right">Subtotal</th>
            </tr>
          </thead>
          <tbody id="modalVentaItems"></tbody>
        </table>
      </div>

      <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
        <div style="font-size:11.5px;color:#64748b">
          <strong>Entrega / Recepción:</strong> <span id="modalVentaEntrega">Administrador &rarr; Clientes Varios</span>
        </div>
        <div style="width:280px;font-size:12.5px;line-height:1.8">
          <div style="display:flex;justify-content:space-between">
            <span style="color:#64748b">Subtotal Gravado (sin IVA):</span>
            <strong id="modalVentaSubtotal">$0.00</strong>
          </div>
          <div style="display:flex;justify-content:space-between">
            <span style="color:#64748b">IVA (13% incluido):</span>
            <strong id="modalVentaIva" style="color:#2563eb">$0.00</strong>
          </div>
          <div style="display:flex;justify-content:space-between;border-top:1px solid #cbd5e1;padding-top:6px;margin-top:4px;align-items:center">
            <strong style="font-size:13px">TOTAL OPERACIÓN:</strong>
            <strong id="modalVentaTotal" style="font-size:21px;color:#16a34a">$0.00</strong>
          </div>
        </div>
      </div>
    </div>

    {{-- Acciones --}}
    <div class="vta-det-actions">
      <button type="button" class="vta-det-btn vta-det-btn-blue" onclick="vtaAbrirVisor('dte')">
        <i class="fa-regular fa-file-lines"></i> Ver PDF DTE
      </button>
      <button type="button" class="vta-det-btn" onclick="vtaAbrirVisor('ticket')">
        <i class="fa-solid fa-receipt"></i> Ticket 80mm
      </button>
      <button type="button" class="vta-det-btn vta-det-btn-green" onclick="vtaEnviarWhatsapp()">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </button>
      <button type="button" class="vta-det-btn" onclick="vtaEnviarCorreo()">
        <i class="fa-regular fa-envelope"></i> Correo
      </button>
      <a id="modalVentaRepetir" href="#" class="vta-det-btn">
        <i class="fa-solid fa-rotate-right"></i> Repetir en POS
      </a>
      <button type="button" id="modalVentaBtnAnular" class="vta-det-btn vta-det-btn-danger" onclick="vtaAnularDesdeModal()">
        <i class="fa-solid fa-ban"></i> Anular / NC
      </button>
      <button type="button" onclick="cerrarModalVerVenta()" class="vta-det-btn vta-det-btn-dark" style="margin-left:auto">
        Cerrar
      </button>
    </div>
  </div>
</div>

{{-- Visor DTE Carta / Ticket 80mm (Estilo Imagen 1) --}}
<div id="vtaCmpOverlay" class="vta-cmp-overlay" onclick="if(event.target===this) vtaCerrarVisor()">
  <div class="vta-cmp-bar">
    <div class="vta-cmp-row">
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <button type="button" class="vta-cmp-btn" onclick="vtaCerrarVisor()">
          <i class="fa-solid fa-arrow-left"></i> Volver al Detalle
        </button>
        <span style="color:#4ade80;font-size:12.5px;font-weight:700">
          <i class="fa-regular fa-circle-check"></i> Comprobante &middot; <strong id="vtaCmpCodigo"></strong>
        </span>
      </div>
      <button type="button" onclick="vtaCerrarVisor()" style="background:transparent;border:none;color:#94a3b8;font-size:18px;cursor:pointer">&times;</button>
    </div>
    <div class="vta-cmp-row" style="justify-content:flex-start">
      <div style="display:inline-flex;background:#020617;border:1px solid #334155;border-radius:9px;padding:2px;gap:2px">
        <button type="button" id="vtaCmpBtnDte" class="vta-cmp-btn" style="border:none" onclick="vtaSetModoVisor('dte')"><i class="fa-regular fa-file-lines"></i> DTE Carta</button>
        <button type="button" id="vtaCmpBtnTicket" class="vta-cmp-btn active" style="border:none" onclick="vtaSetModoVisor('ticket')"><i class="fa-solid fa-receipt"></i> Ticket 80mm</button>
      </div>
      <a id="vtaCmpJsonBtn" href="#" class="vta-cmp-btn" style="color:#facc15"><i class="fa-solid fa-code"></i> JSON DTE</a>
      <button type="button" class="vta-cmp-btn" onclick="vtaEnviarCorreo()"><i class="fa-regular fa-envelope"></i> Correo</button>
      <button type="button" class="vta-cmp-btn" style="color:#4ade80" onclick="vtaEnviarWhatsapp()"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
      <button type="button" class="vta-cmp-btn vta-cmp-btn-blue" onclick="vtaImprimirVisor()"><i class="fa-solid fa-print"></i> Imprimir / Guardar PDF</button>
    </div>
  </div>
  <iframe id="vtaCmpFrame" class="vta-cmp-frame" src="about:blank" title="Comprobante"></iframe>
</div>

@push('scripts')
<script>
function toggleVentaRow(id, btn) {
  const row = document.getElementById('ventaExpand-' + id);
  if (!row) return;
  const isHidden = row.style.display === 'none' || row.style.display === '';
  row.style.display = isHidden ? 'table-row' : 'none';
  if (isHidden) {
    btn.classList.remove('is-closed');
    btn.classList.add('is-open');
    btn.innerHTML = '<i class="fa-solid fa-circle-minus"></i>';
  } else {
    btn.classList.remove('is-open');
    btn.classList.add('is-closed');
    btn.innerHTML = '<i class="fa-solid fa-circle-plus"></i>';
    closeAllVentaMenus();
  }
}

function closeAllVentaMenus() {
  document.querySelectorAll('.vta-menu-dropdown').forEach(m => m.style.display = 'none');
}

function toggleVentaMenu(id, e) {
  e.stopPropagation();
  const menu = document.getElementById('ventaMenu-' + id);
  const wasOpen = menu.style.display === 'block';
  closeAllVentaMenus();
  menu.style.display = wasOpen ? 'none' : 'block';
}

document.addEventListener('click', closeAllVentaMenus);

function anularVenta(id) {
  if (!confirm('¿Estás seguro de anular esta venta? Se restaurará el stock de los productos.')) return;
  fetch(`/ventas/${id}/anular`, {
    method: 'PATCH',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json'
    }
  }).then(r => r.json()).then(d => {
    if (d.ok) location.reload();
    else alert(d.error || 'No se pudo anular la venta.');
  }).catch(() => alert('Error de conexión al anular la venta.'));
}

let _vtaActual = null;
let _vtaVisorModo = 'ticket';

function mostrarDetalleVenta(v) {
  _vtaActual = v;
  const esCredito = (v.tipo_venta || '') === 'credito';
  const docTipo = esCredito ? 'Comprobante de Crédito Fiscal' : 'Factura de Consumidor Final';
  const sucursal = (v.caja && v.caja.sucursal) ? v.caja.sucursal : 'Casa Matriz';
  const estado = (v.estado || 'completada');
  const estadoTxt = estado === 'completada' ? 'Completada' : (estado === 'anulada' ? 'Anulada' : 'Pendiente');
  const cajero = (v.usuario && v.usuario.nombre) ? v.usuario.nombre : 'Administrador';
  const cliNombre = (v.cliente && v.cliente.nombre) ? v.cliente.nombre : 'Clientes Varios';
  const cliDoc = (v.cliente && (v.cliente.nit || v.cliente.dui)) ? (v.cliente.nit || v.cliente.dui) : '00000000-0';

  document.getElementById('modalVentaDocTipo').textContent = docTipo;
  document.getElementById('modalVentaSucursal').textContent = sucursal;
  const estEl = document.getElementById('modalVentaEstado');
  estEl.textContent = estadoTxt;
  estEl.style.color = estado === 'completada' ? '#16a34a' : (estado === 'anulada' ? '#dc2626' : '#d97706');

  document.getElementById('modalVentaCodigo').textContent = v.codigo || ('VTA-' + v.id);
  document.getElementById('modalVentaFecha').textContent = new Date(v.created_at).toLocaleString('es-SV');
  document.getElementById('modalVentaUsuario').textContent = cajero;

  const ctrl = v.numero_control || ('DTE-01-S001P001-' + String(v.id).padStart(15, '0'));
  const uuid = (v.codigo_generacion || ('VTA-' + String(v.id).padStart(4, '0') + '-' + (v.codigo || ''))).toUpperCase();
  const sello = ('2026' + (v.codigo || 'VTA') + '99F4A1C8E7D2').replace(/[^A-Z0-9]/gi, '').slice(0, 26);
  document.getElementById('modalVentaControl').textContent = ctrl;
  document.getElementById('modalVentaUuid').textContent = uuid;
  document.getElementById('modalVentaSello').textContent = sello;

  document.getElementById('modalVentaCliente').textContent = cliNombre;
  document.getElementById('modalVentaClienteDoc').textContent = 'Doc: ' + cliDoc;
  const histEl = document.getElementById('modalVentaClienteHist');
  if (v.cliente_id) {
    histEl.href = `/clientes/${v.cliente_id}`;
    histEl.style.display = 'inline';
  } else {
    histEl.style.display = 'none';
  }

  const total = parseFloat(v.total || 0);
  const metodo = v.metodo_pago ? (v.metodo_pago.charAt(0).toUpperCase() + v.metodo_pago.slice(1)) : 'Efectivo';
  document.getElementById('modalVentaTipo').textContent = (esCredito ? 'Crédito' : 'Contado') + ' · ' + metodo;
  const saldoCr = (v.credito && ['pendiente', 'vencido'].includes(v.credito.estado)) ? parseFloat(v.credito.saldo || 0) : 0;
  document.getElementById('modalVentaPagoDesc').textContent = saldoCr > 0
    ? `Saldo pendiente de cobro ($${saldoCr.toFixed(2)})`
    : `Pago aplicado íntegramente ($${total.toFixed(2)})`;

  const baseGravada = total / 1.13;
  const iva = total - baseGravada;
  document.getElementById('modalVentaSubtotal').textContent = '$' + baseGravada.toFixed(2);
  document.getElementById('modalVentaIva').textContent = '$' + iva.toFixed(2);
  document.getElementById('modalVentaTotal').textContent = '$' + total.toFixed(2);
  document.getElementById('modalVentaEntrega').textContent = `${cajero} → ${cliNombre}`;

  document.getElementById('modalVentaRepetir').href = `/ventas/nueva?repetir=${v.id}`;
  document.getElementById('modalVentaBtnAnular').style.display = estado === 'completada' ? 'inline-flex' : 'none';

  const tbody = document.getElementById('modalVentaItems');
  tbody.innerHTML = '';
  let totalUds = 0;
  if (v.items && v.items.length) {
    v.items.forEach((i, idx) => {
      totalUds += parseInt(i.cantidad || 0, 10);
      const exento = i.producto && i.producto.exento ? 'Exento' : 'Gravado';
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td style="color:#64748b">${idx + 1}</td>
        <td><strong>${i.nombre_producto || 'Producto'}</strong></td>
        <td style="color:#64748b">${exento}</td>
        <td style="text-align:center">${i.cantidad}</td>
        <td style="text-align:right">$${parseFloat(i.precio_unitario).toFixed(2)}</td>
        <td style="text-align:right"><strong>$${parseFloat(i.subtotal).toFixed(2)}</strong></td>
      `;
      tbody.appendChild(tr);
    });
  } else {
    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Sin ítems desglosados</td></tr>';
  }
  document.getElementById('modalVentaUnidades').textContent = `${totalUds} ${totalUds === 1 ? 'unidad total' : 'unidades totales'}`;

  const modal = document.getElementById('modalVerVenta');
  modal.classList.remove('visible');
  modal.style.display = 'flex';
  void modal.offsetHeight;
  requestAnimationFrame(() => modal.classList.add('visible'));
}

function vtaCopiarUuid() {
  const txt = document.getElementById('modalVentaUuid').textContent;
  navigator.clipboard?.writeText(txt).then(() => alert('UUID copiado al portapapeles.'));
}

function vtaAbrirVisor(modo) {
  if (!_vtaActual) return;
  document.getElementById('vtaCmpCodigo').textContent = _vtaActual.codigo || ('VTA-' + _vtaActual.id);
  document.getElementById('vtaCmpJsonBtn').href = `/ventas/${_vtaActual.id}/dte-json`;
  vtaSetModoVisor(modo || 'ticket');
  document.getElementById('vtaCmpOverlay').classList.add('open');
}

function vtaSetModoVisor(modo) {
  if (!_vtaActual) return;
  _vtaVisorModo = modo;
  const frame = document.getElementById('vtaCmpFrame');
  const bDte  = document.getElementById('vtaCmpBtnDte');
  const bTk   = document.getElementById('vtaCmpBtnTicket');
  if (modo === 'dte') {
    bDte.classList.add('active');
    bTk.classList.remove('active');
    frame.classList.add('is-dte');
    frame.src = `/ventas/${_vtaActual.id}/pdf?embed=1`;
  } else {
    bTk.classList.add('active');
    bDte.classList.remove('active');
    frame.classList.remove('is-dte');
    frame.src = `/impresoras/ticket/${_vtaActual.id}?embed=1`;
  }
}

function vtaCerrarVisor() {
  document.getElementById('vtaCmpOverlay').classList.remove('open');
  document.getElementById('vtaCmpFrame').src = 'about:blank';
}

function vtaImprimirVisor() {
  const frame = document.getElementById('vtaCmpFrame');
  try {
    if (frame && frame.contentWindow) {
      frame.contentWindow.focus();
      frame.contentWindow.print();
      return;
    }
  } catch (e) {}
  if (_vtaActual) {
    window.open(_vtaVisorModo === 'dte' ? `/ventas/${_vtaActual.id}/pdf` : `/impresoras/ticket/${_vtaActual.id}`, '_blank');
  }
}

function vtaEnviarWhatsapp() {
  if (!_vtaActual) return;
  const tel = (_vtaActual.cliente && _vtaActual.cliente.telefono) ? String(_vtaActual.cliente.telefono).replace(/\D+/g, '') : '';
  const phone = tel ? (tel.length === 8 ? '503' + tel : tel) : '';
  const cli = (_vtaActual.cliente && _vtaActual.cliente.nombre) ? _vtaActual.cliente.nombre : 'Cliente';
  const msg = encodeURIComponent(`Hola ${cli}, compartimos su comprobante *${_vtaActual.codigo}* por *$${parseFloat(_vtaActual.total || 0).toFixed(2)}*.`);
  window.open(phone ? `https://wa.me/${phone}?text=${msg}` : `https://wa.me/?text=${msg}`, '_blank');
}

function vtaEnviarCorreo() {
  if (!_vtaActual) return;
  const email = (_vtaActual.cliente && _vtaActual.cliente.email) ? _vtaActual.cliente.email : '';
  const cli = (_vtaActual.cliente && _vtaActual.cliente.nombre) ? _vtaActual.cliente.nombre : 'Cliente';
  const sub = encodeURIComponent(`Comprobante ${_vtaActual.codigo}`);
  const body = encodeURIComponent(`Estimado/a ${cli},\n\nAdjuntamos los datos de su comprobante ${_vtaActual.codigo} por un total de $${parseFloat(_vtaActual.total || 0).toFixed(2)}.`);
  window.location.href = `mailto:${encodeURIComponent(email)}?subject=${sub}&body=${body}`;
}

function vtaAnularDesdeModal() {
  if (_vtaActual) anularVenta(_vtaActual.id);
}

let _ventaModalCloseTimer = null;
function cerrarModalVerVenta() {
  const modal = document.getElementById('modalVerVenta');
  if (!modal || modal.style.display === 'none') return;
  modal.classList.remove('visible');
  clearTimeout(_ventaModalCloseTimer);
  _ventaModalCloseTimer = setTimeout(() => {
    modal.style.display = 'none';
  }, 340);
}
</script>
@endpush
@endsection
