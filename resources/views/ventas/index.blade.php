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
#modalVerVenta .dp-modal-box {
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
#modalVerVenta.visible .dp-modal-box { transform: translateY(0); }
@media (prefers-reduced-motion: reduce) {
  #modalVerVenta, #modalVerVenta .dp-modal-box { transition: none !important; }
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
            $vData = $v->load('items', 'cliente', 'usuario');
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

{{-- MODAL EN LA MISMA PANTALLA: VER DETALLE DE VENTA --}}
<div id="modalVerVenta" onclick="if(event.target===this) cerrarModalVerVenta()" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div class="dp-modal-box" style="width:100%; max-width:760px; max-height:90vh; display:flex; flex-direction:column;">
    {{-- Header Modal --}}
    <div class="dp-modal-header" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
      <div style="display:flex; align-items:center; gap:10px">
        <span class="dp-title" style="font-size:1.3rem"><i class="fa-solid fa-receipt"></i></span>
        <div>
          <h3 id="modalVentaCodigo" class="dp-title" style="margin:0; font-size:1.15rem; font-weight:800;">VTA-XXXX</h3>
          <span id="modalVentaFecha" class="dp-muted" style="font-size:0.8rem;">Fecha</span>
        </div>
      </div>
      <button type="button" class="dp-close-btn" onclick="cerrarModalVerVenta()">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    {{-- Body Modal --}}
    <div style="padding:20px; overflow-y:auto; flex:1">
      <div class="dp-modal-info" style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px; font-size:0.88rem; padding:14px;">
        <div><strong>Cliente:</strong> <span id="modalVentaCliente" class="dp-title" style="font-weight:700">General</span></div>
        <div><strong>Vendedor / Cajero:</strong> <span id="modalVentaUsuario">Admin</span></div>
        <div><strong>Condición de Pago:</strong> <span id="modalVentaTipo">Contado (Efectivo)</span></div>
        <div><strong>Estado:</strong> <span id="modalVentaEstado" class="badge badge-success">Completada</span></div>
      </div>

      <h4 class="dp-title" style="font-size:0.95rem; font-weight:800; margin:0 0 10px">
        <i class="fa-solid fa-cart-shopping" style="margin-right:6px"></i> Productos Facturados
      </h4>
      <table class="dp-modal-table" style="margin-bottom:18px">
        <thead>
          <tr>
            <th>Producto</th>
            <th style="text-align:center">Cant.</th>
            <th style="text-align:right">Precio Unit.</th>
            <th style="text-align:right">Subtotal</th>
          </tr>
        </thead>
        <tbody id="modalVentaItems"></tbody>
      </table>

      {{-- Totales --}}
      <div style="display:flex; justify-content:flex-end">
        <div style="width:280px; font-size:0.9rem; line-height:1.8">
          <div style="display:flex; justify-content:space-between">
            <span class="dp-muted">Base Gravada:</span>
            <strong id="modalVentaSubtotal">$0.00</strong>
          </div>
          <div style="display:flex; justify-content:space-between">
            <span class="dp-muted">IVA (13% incluido):</span>
            <strong id="modalVentaIva" class="dp-title">$0.00</strong>
          </div>
          <div style="display:flex; justify-content:space-between; border-top:1px solid rgba(148,163,184,0.3); padding-top:6px; margin-top:4px">
            <span style="font-size:1.1rem; font-weight:800">TOTAL:</span>
            <span id="modalVentaTotal" style="font-size:1.25rem; font-weight:900; color:#10b981">$0.00</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Footer Modal --}}
    <div class="dp-modal-footer" style="padding:14px 20px; display:flex; justify-content:space-between; align-items:center;">
      <div style="display:flex; gap:8px">
        <a id="modalVentaBtnPdf" href="#" target="_blank" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-file-lines"></i> Ver PDF DTE
        </a>
        <a id="modalVentaBtnTicket" href="#" target="_blank" class="btn btn-light btn-sm">
          <i class="fa-solid fa-print"></i> Ticket
        </a>
      </div>
      <button type="button" onclick="cerrarModalVerVenta()" class="btn btn-secondary btn-sm">Cerrar</button>
    </div>
  </div>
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

function mostrarDetalleVenta(v) {
  document.getElementById('modalVentaCodigo').textContent = v.codigo;
  document.getElementById('modalVentaFecha').textContent = new Date(v.created_at).toLocaleString('es-SV');
  document.getElementById('modalVentaCliente').textContent = (v.cliente && v.cliente.nombre) ? v.cliente.nombre : 'Clientes Varios';
  document.getElementById('modalVentaUsuario').textContent = (v.usuario && v.usuario.nombre) ? v.usuario.nombre : 'Sistema';
  document.getElementById('modalVentaTipo').textContent = 'Contado (Efectivo)';
  document.getElementById('modalVentaEstado').textContent = (v.estado || 'completada').toUpperCase();

  const total = parseFloat(v.total || 0);
  const baseGravada = total / 1.13;
  const iva = total - baseGravada;

  document.getElementById('modalVentaSubtotal').textContent = '$' + baseGravada.toFixed(2);
  document.getElementById('modalVentaIva').textContent = '$' + iva.toFixed(2);
  document.getElementById('modalVentaTotal').textContent = '$' + total.toFixed(2);

  document.getElementById('modalVentaBtnPdf').href = `/ventas/${v.id}/pdf`;
  document.getElementById('modalVentaBtnTicket').href = `/impresoras/ticket/${v.id}`;

  const tbody = document.getElementById('modalVentaItems');
  tbody.innerHTML = '';
  if (v.items && v.items.length) {
    v.items.forEach(i => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><strong>${i.nombre_producto || 'Producto'}</strong></td>
        <td style="text-align:center">${i.cantidad}</td>
        <td style="text-align:right">$${parseFloat(i.precio_unitario).toFixed(2)}</td>
        <td style="text-align:right"><strong>$${parseFloat(i.subtotal).toFixed(2)}</strong></td>
      `;
      tbody.appendChild(tr);
    });
  } else {
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Sin ítems desglosados</td></tr>';
  }

  const modal = document.getElementById('modalVerVenta');
  modal.classList.remove('visible');
  modal.style.display = 'flex';
  // Forzar reflow para que la transición desde abajo siempre se reproduzca
  void modal.offsetHeight;
  requestAnimationFrame(() => modal.classList.add('visible'));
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
