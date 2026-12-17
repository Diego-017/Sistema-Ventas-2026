@extends('layouts.main')
@section('title','Compras')
@section('content')

<style>
.cmp-breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.92rem;
  color: #64748b;
}
.cmp-breadcrumb a { color: #0284c7; font-weight: 700; text-decoration: none; }
.cmp-breadcrumb a:hover { text-decoration: underline; }
.cmp-breadcrumb .sep { color: #94a3b8; }
.cmp-breadcrumb .current { color: #0f172a; font-weight: 700; }
html.dark-mode .cmp-breadcrumb .current, body.dark-mode .cmp-breadcrumb .current { color: #f1f5f9; }

.cmp-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cmp-filter-card, body.dark-mode .cmp-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.cmp-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
  gap: 12px;
  align-items: end;
}
@media (max-width: 1000px) { .cmp-filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px)  { .cmp-filter-grid { grid-template-columns: 1fr; } }

.cmp-filter-lbl {
  display: block;
  font-size: 0.8rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .cmp-filter-lbl, body.dark-mode .cmp-filter-lbl { color: #cbd5e1; }

.cmp-toolbar {
  padding: 14px 18px;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  border-bottom: 1px solid #e2e8f0;
}
html.dark-mode .cmp-toolbar, body.dark-mode .cmp-toolbar { border-color: #2c3244; }
.cmp-search-lbl { font-size: 0.9rem; color: #334155; font-weight: 700; }
html.dark-mode .cmp-search-lbl, body.dark-mode .cmp-search-lbl { color: #cbd5e1; }

.cmp-table { margin: 0; width: 100%; border-collapse: collapse; }
.cmp-table thead th {
  padding: 11px 9px;
  font-size: 0.8rem;
  font-weight: 800;
  white-space: nowrap;
}
.cmp-table tbody td {
  padding: 10px 9px;
  font-size: 0.84rem;
  vertical-align: middle;
}
.cmp-table tbody tr:hover td { background: rgba(2,132,199,0.045); }

.cmp-badge {
  display: inline-block;
  padding: 4px 9px;
  border-radius: 6px;
  font-size: 0.72rem;
  font-weight: 800;
  color: #fff;
  white-space: nowrap;
}
.cmp-badge-finalizado { background: #0284c7; }
.cmp-badge-no         { background: #dc2626; }
.cmp-badge-anulado    { background: #64748b; }

.cmp-menu-wrap { position: relative; display: inline-block; }
.cmp-menu-btn {
  background: #0284c7;
  color: #ffffff;
  border: none;
  border-radius: 6px;
  padding: 6px 16px;
  font-weight: 700;
  font-size: 0.82rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  white-space: nowrap;
}
.cmp-menu-btn:hover { background: #0369a1; }

/* Menú con posición fija para que no lo recorte el scroll horizontal de la tabla */
.cmp-menu-dropdown {
  position: fixed;
  top: 0;
  left: 0;
  min-width: 190px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,23,42,0.22);
  z-index: 10050;
  display: none;
  overflow: hidden;
}
html.dark-mode .cmp-menu-dropdown, body.dark-mode .cmp-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.cmp-menu-item {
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
.cmp-menu-item:hover { background: #f1f5f9; }
html.dark-mode .cmp-menu-item, body.dark-mode .cmp-menu-item { color: #f1f5f9; }
html.dark-mode .cmp-menu-item:hover, body.dark-mode .cmp-menu-item:hover { background: #242938; }

.cmp-empty { text-align: center; padding: 2.5rem 1rem !important; color: #94a3b8; }
.cmp-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="page-header" style="margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-cart-shopping"></i> Compras
    </h1>
  </div>
  <div class="cmp-breadcrumb">
    <a href="{{ route('dashboard') }}">Inicio</a>
    <span class="sep">/</span>
    <span class="current">Compras</span>
  </div>
</div>

{{-- PANEL DE FILTROS --}}
<div class="cmp-filter-card">
  <form method="GET" action="{{ route('compras.index') }}">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    <div class="cmp-filter-grid">
      <div>
        <label class="cmp-filter-lbl">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
      </div>
      <div>
        <label class="cmp-filter-lbl">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
      </div>
      <div>
        <label class="cmp-filter-lbl">Sucursal</label>
        <select name="sucursal" class="form-control">
          <option value="">Todas</option>
          @foreach($sucursales as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="cmp-filter-lbl">Estado</label>
        <select name="estado" class="form-control">
          <option value="">Seleccionar</option>
          <option value="completada" {{ request('estado') === 'completada' ? 'selected' : '' }}>Finalizado</option>
          <option value="pendiente"  {{ request('estado') === 'pendiente'  ? 'selected' : '' }}>No Transmitido</option>
          <option value="anulada"    {{ request('estado') === 'anulada'    ? 'selected' : '' }}>Anulado</option>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-primary" style="font-weight:800; display:flex; align-items:center; justify-content:center; gap:6px; white-space:nowrap">
          <i class="fa-solid fa-magnifying-glass"></i> Mostrar
        </button>
      </div>
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:12px">
      <a href="{{ route('compras.crear') }}" class="btn btn-primary" style="font-weight:800; background:#0284c7; border:none; display:inline-flex; align-items:center; gap:6px">
        <i class="fa-solid fa-plus"></i> Agregar Compra
      </a>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BUSCADOR --}}
    <div class="cmp-toolbar">
      <form method="GET" action="{{ route('compras.index') }}" style="display:flex; align-items:center; gap:9px">
        <input type="hidden" name="desde" value="{{ request('desde') }}">
        <input type="hidden" name="hasta" value="{{ request('hasta') }}">
        <input type="hidden" name="sucursal" value="{{ request('sucursal') }}">
        <input type="hidden" name="estado" value="{{ request('estado') }}">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <span class="cmp-search-lbl">Buscar:</span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control"
               style="width:280px" placeholder="ID, concepto, documento, proveedor...">
        <button type="submit" class="btn btn-secondary" title="Buscar">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
      </form>
    </div>

    @php
      $curSort = $sort ?? 'id';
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
      <table class="table cmp-table" id="comprasTable">
        <thead>
          <tr>
            <th style="width:70px"><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">ID {!! $sortIcon('id') !!}</a></th>
            <th style="width:95px"><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Fecha {!! $sortIcon('created_at') !!}</a></th>
            <th style="width:80px"><a href="{{ $sortUrl('hora') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Hora {!! $sortIcon('hora') !!}</a></th>
            <th><a href="{{ $sortUrl('usuario') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Registrado por {!! $sortIcon('usuario') !!}</a></th>
            <th>Proveedor</th>
            <th style="width:110px"><a href="{{ $sortUrl('documento') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Documento {!! $sortIcon('documento') !!}</a></th>
            <th style="width:105px"><a href="{{ $sortUrl('fecha_documento') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Fecha Doc {!! $sortIcon('fecha_documento') !!}</a></th>
            <th><a href="{{ $sortUrl('concepto') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Concepto {!! $sortIcon('concepto') !!}</a></th>
            <th style="text-align:right; width:100px"><a href="{{ $sortUrl('total') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Total {!! $sortIcon('total') !!}</a></th>
            <th style="width:120px"><a href="{{ $sortUrl('estado') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Estado {!! $sortIcon('estado') !!}</a></th>
            <th style="text-align:right; width:110px; white-space:nowrap">Acciones <i class="fa-solid fa-sort" style="opacity:0.35; margin-left:4px"></i></th>
          </tr>
        </thead>
        <tbody>
          @forelse($compras as $c)
          @php
            $estadoLabel = $c->estado === 'completada' ? 'Finalizado' : ($c->estado === 'pendiente' ? 'No Transmitido' : 'Anulado');
            $estadoClass = $c->estado === 'completada' ? 'cmp-badge-finalizado' : ($c->estado === 'pendiente' ? 'cmp-badge-no' : 'cmp-badge-anulado');
          @endphp
          <tr>
            <td style="font-family:monospace; font-weight:700; color:#0284c7">{{ $c->id }}</td>
            <td style="white-space:nowrap">{{ $c->created_at->format('d-m-Y') }}</td>
            <td style="white-space:nowrap; color:#64748b">{{ $c->created_at->format('g:i A') }}</td>
            <td style="white-space:nowrap">{{ $c->usuario->nombre ?? 'Sistema' }}</td>
            <td><strong>{{ strtoupper($c->proveedor->nombre ?? 'SIN PROVEEDOR') }}</strong></td>
            <td style="white-space:nowrap">{{ $c->numero_documento ?: '—' }}</td>
            <td style="white-space:nowrap">
              {{ $c->fecha_documento ? \Illuminate\Support\Carbon::parse($c->fecha_documento)->format('Y-m-d') : '—' }}
            </td>
            <td>{{ $c->concepto }}</td>
            <td style="text-align:right; white-space:nowrap"><strong>US${{ number_format($c->total, 2) }}</strong></td>
            <td><span class="cmp-badge {{ $estadoClass }}">{{ $estadoLabel }}</span></td>
            <td style="text-align:right; white-space:nowrap">
              <div class="cmp-menu-wrap">
                <button type="button" class="cmp-menu-btn" onclick="toggleCmpMenu({{ $c->id }}, event)">
                  Menu <i class="fa-solid fa-caret-down"></i>
                </button>
                <div id="cmpMenu-{{ $c->id }}" class="cmp-menu-dropdown">
                  @if($c->estado === 'pendiente')
                  <button type="button" class="cmp-menu-item" onclick="retransmitirCompra({{ $c->id }})">
                    <i class="fa-solid fa-share-nodes" style="width:16px"></i> Retransmitir
                  </button>
                  @endif
                  <button type="button" class="cmp-menu-item" onclick='closeAllCmpMenus(); mostrarDetalleCompra(@json($c))'>
                    <i class="fa-solid fa-eye" style="width:16px"></i> Ver Detalle
                  </button>
                  <a href="{{ route('compras.pdf', $c->id) }}" target="_blank" class="cmp-menu-item">
                    <i class="fa-solid fa-file-pdf" style="width:16px"></i> PDF
                  </a>
                  @if($c->estado === 'completada')
                  <button type="button" class="cmp-menu-item" onclick="anularCompra({{ $c->id }})" style="color:#dc2626">
                    <i class="fa-solid fa-ban" style="width:16px"></i> Anular
                  </button>
                  @endif
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="11" class="cmp-empty">
              <i class="fa-solid fa-cart-shopping"></i>
              No hay compras registradas con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="table-footer">
      {{ $compras->links() }}
    </div>
  </div>
</div>

@include('partials.det_modal_styles')
@php
  $cmpLogoPath = \App\Models\Configuracion::get('logo_path', '');
  $cmpNegocio  = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technology');
@endphp

{{-- MODAL: VER DETALLE DE COMPRA --}}
<div id="modalDetalleCompra" class="modal-overlay modal-slide-up" onclick="if(event.target===this)cerrarDetalleCompra()" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:15px">
  <div class="vta-det-card" style="max-height:92vh;overflow-y:auto">
    <div class="vta-det-head">
      <div>
        <div style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <span>Comprobante de Compra</span>
          <span>&middot;</span>
          <strong id="modalCompraEstado" style="color:#16a34a">Finalizado</strong>
        </div>
        <h2 id="modalCompraCodigo" style="margin:4px 0 3px;font-size:22px;font-weight:800;letter-spacing:-.02em">COM-00000</h2>
        <div style="font-size:12px;color:#64748b">
          Registro: <span id="modalCompraFecha"></span> &middot; Por: <strong id="modalCompraUsuario">Sistema</strong>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:12px">
        <div class="vta-det-logo">
          @if($cmpLogoPath && file_exists(public_path($cmpLogoPath)))
            <img src="{{ asset($cmpLogoPath) }}" alt="{{ $cmpNegocio }}">
          @else
            <span style="font-weight:800;color:#0f172a;font-size:12px">{{ strtoupper($cmpNegocio) }}</span>
          @endif
        </div>
        <button type="button" onclick="cerrarDetalleCompra()" style="background:transparent;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1">&times;</button>
      </div>
    </div>

    <div class="vta-det-parties">
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:4px">Proveedor</div>
        <div id="modalCompraProveedor" style="font-size:14px;font-weight:800">Sin proveedor</div>
      </div>
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:4px">Documento y Fecha</div>
        <div style="font-size:13px;font-weight:800">Doc: <span id="modalCompraDocumento">—</span></div>
        <div style="font-size:11.5px;color:#64748b;margin-top:2px">Fecha Doc: <span id="modalCompraFechaDoc">—</span></div>
      </div>
    </div>

    <div style="padding:16px 22px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong style="font-size:13px"><i class="fa-solid fa-cart-flatbed" style="color:#2563eb;margin-right:6px"></i> Ítems Ingresados al Inventario</strong>
      </div>
      <div class="vta-det-table-wrap">
        <table class="vta-det-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th style="text-align:center">Cant.</th>
              <th style="text-align:right">Costo Unit.</th>
              <th style="text-align:right">Subtotal</th>
            </tr>
          </thead>
          <tbody id="modalCompraItemsBody"></tbody>
        </table>
      </div>

      <div style="display:flex;justify-content:flex-end">
        <div style="width:260px;font-size:12.5px;line-height:1.8">
          <div style="display:flex;justify-content:space-between">
            <span style="color:#64748b">Sumas:</span>
            <strong id="modalCompraSumas">US$0.00</strong>
          </div>
          <div style="display:flex;justify-content:space-between">
            <span style="color:#64748b">IVA:</span>
            <strong id="modalCompraIva" style="color:#2563eb">US$0.00</strong>
          </div>
          <div style="display:flex;justify-content:space-between;border-top:1px solid #cbd5e1;padding-top:6px;margin-top:4px;align-items:center">
            <strong style="font-size:13px">TOTAL COMPRA:</strong>
            <strong id="modalCompraTotal" style="font-size:21px;color:#16a34a">US$0.00</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="vta-det-actions">
      <button type="button" class="vta-det-btn vta-det-btn-blue" onclick="cmpAbrirVisor()">
        <i class="fa-solid fa-file-pdf"></i> Imprimir Comprobante PDF
      </button>
      <a id="modalCompraBtnFicha" href="#" class="vta-det-btn">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Ficha Completa
      </a>
      <button type="button" onclick="cerrarDetalleCompra()" class="vta-det-btn vta-det-btn-dark" style="margin-left:auto">
        Cerrar
      </button>
    </div>
  </div>
</div>

{{-- Visor PDF Compra en la misma pantalla --}}
<div id="cmpVisorOverlay" class="vta-cmp-overlay" onclick="if(event.target===this) cmpCerrarVisor()">
  <div class="vta-cmp-bar">
    <div class="vta-cmp-row">
      <button type="button" class="vta-cmp-btn" onclick="cmpCerrarVisor()"><i class="fa-solid fa-arrow-left"></i> Volver al Detalle</button>
      <span style="color:#4ade80;font-size:12.5px;font-weight:700"><i class="fa-regular fa-circle-check"></i> Compra &middot; <strong id="cmpVisorCodigo"></strong></span>
      <button type="button" class="vta-cmp-btn vta-cmp-btn-blue" onclick="document.getElementById('cmpVisorFrame').contentWindow.print()"><i class="fa-solid fa-print"></i> Imprimir / Guardar PDF</button>
    </div>
  </div>
  <iframe id="cmpVisorFrame" class="vta-cmp-frame" src="about:blank" title="PDF Compra"></iframe>
</div>

@push('scripts')
<script>
function closeAllCmpMenus() {
  document.querySelectorAll('.cmp-menu-dropdown').forEach(m => m.style.display = 'none');
}

function toggleCmpMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('cmpMenu-' + id);
  if (!menu) return;

  const wasOpen = menu.style.display === 'block';
  closeAllCmpMenus();
  if (wasOpen) return;

  menu.style.display = 'block';

  const rect = ev.currentTarget.getBoundingClientRect();
  const mw = menu.offsetWidth || 190;
  const mh = menu.offsetHeight || 170;

  let left = rect.right - mw;
  if (left < 8) left = 8;
  if (left + mw > window.innerWidth - 8) left = window.innerWidth - mw - 8;

  let top = rect.bottom + 4;
  if (window.innerHeight - rect.bottom < mh + 12) {
    top = rect.top - mh - 4;
    if (top < 8) top = 8;
  }

  menu.style.left = left + 'px';
  menu.style.top  = top + 'px';
}

document.addEventListener('click', closeAllCmpMenus);
window.addEventListener('scroll', closeAllCmpMenus, true);
window.addEventListener('resize', closeAllCmpMenus);

function anularCompra(id) {
  if (!confirm('¿Anular esta compra? Se revertirá el stock ingresado.')) return;
  fetch('{{ url('/inventario/compras') }}/' + id + '/anular', {
    method: 'PATCH',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json'
    }
  }).then(r => r.json()).then(d => {
    if (d.ok) location.reload();
    else alert(d.error || 'No se pudo anular la compra.');
  }).catch(() => alert('Error de conexión al anular la compra.'));
}

function retransmitirCompra(id) {
  if (!confirm('¿Marcar esta compra como transmitida/finalizada?')) return;
  fetch('{{ url('/inventario/compras') }}/' + id + '/retransmitir', {
    method: 'PATCH',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'Accept': 'application/json'
    }
  }).then(r => r.json()).then(d => {
    if (d.ok) location.reload();
    else alert(d.error || 'No se pudo retransmitir la compra.');
  }).catch(() => alert('Error de conexión al retransmitir la compra.'));
}

let _cmpActual = null;
function mostrarDetalleCompra(compra) {
  _cmpActual = compra;
  const usd = v => 'US$' + parseFloat(v || 0).toFixed(2);

  document.getElementById('modalCompraCodigo').textContent = compra.codigo || ('#' + compra.id);
  document.getElementById('modalCompraProveedor').textContent = (compra.proveedor && compra.proveedor.nombre) ? compra.proveedor.nombre : 'Sin proveedor';
  document.getElementById('modalCompraDocumento').textContent = compra.numero_documento || '—';
  document.getElementById('modalCompraFechaDoc').textContent = compra.fecha_documento || '—';
  document.getElementById('modalCompraFecha').textContent = new Date(compra.created_at).toLocaleString('es-SV');
  document.getElementById('modalCompraUsuario').textContent = (compra.usuario && compra.usuario.nombre) ? compra.usuario.nombre : 'Sistema';

  let estado = 'Finalizado';
  if (compra.estado === 'pendiente') estado = 'No Transmitido';
  if (compra.estado === 'anulada')   estado = 'Anulado';
  document.getElementById('modalCompraEstado').textContent = estado;

  document.getElementById('modalCompraSumas').textContent = usd(compra.sumas);
  document.getElementById('modalCompraIva').textContent   = usd(compra.iva);
  document.getElementById('modalCompraTotal').textContent = usd(compra.total);

  document.getElementById('modalCompraBtnFicha').href = '{{ url('/inventario/compras') }}/' + compra.id;

  const tbody = document.getElementById('modalCompraItemsBody');
  tbody.innerHTML = '';
  if (compra.items && compra.items.length) {
    compra.items.forEach(i => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><strong>${i.nombre_producto || (i.producto ? i.producto.nombre : 'Producto')}</strong></td>
        <td style="text-align:center">${i.cantidad}</td>
        <td style="text-align:right">US$${parseFloat(i.costo_unitario || i.precio_unitario || 0).toFixed(2)}</td>
        <td style="text-align:right; font-weight:700; color:#10b981">US$${parseFloat(i.subtotal || 0).toFixed(2)}</td>
      `;
      tbody.appendChild(tr);
    });
  } else {
    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:1rem; color:#94a3b8">Sin ítems desglosados</td></tr>';
  }

  abrirModalAnimado('modalDetalleCompra');
}

function cmpAbrirVisor() {
  if (!_cmpActual) return;
  document.getElementById('cmpVisorCodigo').textContent = _cmpActual.codigo || ('#' + _cmpActual.id);
  document.getElementById('cmpVisorFrame').src = '{{ url('/inventario/compras') }}/' + _cmpActual.id + '/pdf';
  document.getElementById('cmpVisorOverlay').classList.add('open');
}

function cmpCerrarVisor() {
  document.getElementById('cmpVisorOverlay').classList.remove('open');
  document.getElementById('cmpVisorFrame').src = 'about:blank';
}

function cerrarDetalleCompra() {
  cerrarModalAnimado('modalDetalleCompra');
}
</script>
@endpush

@endsection
