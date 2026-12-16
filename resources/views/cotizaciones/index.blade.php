@extends('layouts.main')
@section('title','Administrar Cotizaciones')
@section('content')

<style>
.cot-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cot-filter-card, body.dark-mode .cot-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.cot-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr) auto;
  gap: 12px;
  align-items: end;
}
@media (max-width: 980px) { .cot-filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px) { .cot-filter-grid { grid-template-columns: 1fr; } }

.cot-filter-lbl {
  display: block;
  font-size: 0.8rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .cot-filter-lbl, body.dark-mode .cot-filter-lbl { color: #cbd5e1; }

.cot-toggle-btn {
  background: none;
  border: none;
  padding: 0;
  font-size: 1.15rem;
  cursor: pointer;
  line-height: 1;
  margin-right: 6px;
  vertical-align: middle;
}
.cot-toggle-btn.is-closed { color: #0284c7; }
.cot-toggle-btn.is-open { color: #dc2626; }

.cot-expand-row td {
  background: #f8fafc !important;
  padding: 14px 20px !important;
  border-bottom: 1px solid #e2e8f0 !important;
}
html.dark-mode .cot-expand-row td, body.dark-mode .cot-expand-row td {
  background: #151822 !important;
  border-color: #2c3244 !important;
}

.cot-menu-wrap { position: relative; display: inline-block; }
.cot-menu-btn {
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
.cot-menu-btn:hover { background: #0369a1; }

.cot-menu-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  margin-top: 4px;
  min-width: 185px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,23,42,0.18);
  z-index: 999;
  display: none;
  overflow: hidden;
}
html.dark-mode .cot-menu-dropdown, body.dark-mode .cot-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.cot-menu-item {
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
.cot-menu-item:hover { background: #f1f5f9; }
html.dark-mode .cot-menu-item, body.dark-mode .cot-menu-item { color: #f1f5f9; }
html.dark-mode .cot-menu-item:hover, body.dark-mode .cot-menu-item:hover { background: #242938; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-file-lines"></i> Administrar Cotizaciones
    </h1>
    <p class="page-sub" style="color:#94a3b8; margin-top:4px">Listado de presupuestos y propuestas comerciales emitidas a clientes</p>
  </div>
</div>

{{-- PANEL SUPERIOR DE FILTROS --}}
<div class="cot-filter-card">
  <form method="GET" action="{{ route('cotizaciones.index') }}">
    <input type="hidden" name="per_page" value="{{ $perPage ?? 25 }}">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <div class="cot-filter-grid">
      <div>
        <label class="cot-filter-lbl">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
      </div>
      <div>
        <label class="cot-filter-lbl">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
      </div>
      <div>
        <label class="cot-filter-lbl">Vendedor</label>
        <select name="usuario_id" class="form-control">
          <option value="">Todos</option>
          @foreach($vendedores ?? [] as $ven)
            <option value="{{ $ven->id }}" {{ (string)request('usuario_id') === (string)$ven->id ? 'selected' : '' }}>{{ $ven->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="cot-filter-lbl">Estado</label>
        <select name="estado" class="form-control">
          <option value="">Seleccionar</option>
          <option value="vigente" {{ request('estado') === 'vigente' ? 'selected' : '' }}>Vigente</option>
          <option value="convertida" {{ request('estado') === 'convertida' ? 'selected' : '' }}>Convertida</option>
          <option value="vencida" {{ request('estado') === 'vencida' ? 'selected' : '' }}>Vencida</option>
          <option value="cancelada" {{ request('estado') === 'cancelada' ? 'selected' : '' }}>Anulada</option>
        </select>
      </div>
      <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-end">
        <button type="submit" class="btn btn-primary" style="font-weight:800; width:100%; display:flex; align-items:center; justify-content:center; gap:6px">
          <i class="fa-solid fa-magnifying-glass"></i> Mostrar
        </button>
        <a href="{{ route('cotizaciones.nueva') }}" class="btn btn-primary" style="font-weight:800; width:100%; display:flex; align-items:center; justify-content:center; gap:6px; background:#0284c7; border:none">
          <i class="fa-solid fa-plus"></i> Agregar Cotización
        </a>
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px">
  <div class="card-body p-0">
    {{-- Barra de Búsqueda y Selector de Registros --}}
    <div class="table-toolbar" style="padding:14px 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
      <div style="display:flex; align-items:center; gap:10px; flex:1; max-width:420px">
        <form method="GET" action="{{ route('cotizaciones.index') }}" style="display:flex; gap:8px; width:100%">
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por código, cliente..." class="form-control" style="flex:1">
          <input type="hidden" name="per_page" value="{{ $perPage ?? 25 }}">
          <input type="hidden" name="desde" value="{{ request('desde') }}">
          <input type="hidden" name="hasta" value="{{ request('hasta') }}">
          <input type="hidden" name="usuario_id" value="{{ request('usuario_id') }}">
          <input type="hidden" name="estado" value="{{ request('estado') }}">
          <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
      </div>

      <div style="display:flex; align-items:center; gap:8px">
        <span style="font-size:0.85rem; color:#94a3b8">Mostrar:</span>
        <select class="form-control" style="width:auto; padding:6px 12px; font-weight:700" onchange="window.location='{{ route('cotizaciones.index') }}?q={{ urlencode(request('q','')) }}&desde={{ urlencode(request('desde','')) }}&hasta={{ urlencode(request('hasta','')) }}&usuario_id={{ urlencode(request('usuario_id','')) }}&estado={{ urlencode(request('estado','')) }}&per_page=' + this.value">
          <option value="10" {{ ($perPage ?? 25) == 10 ? 'selected' : '' }}>10 registros</option>
          <option value="25" {{ ($perPage ?? 25) == 25 ? 'selected' : '' }}>25 registros</option>
          <option value="50" {{ ($perPage ?? 25) == 50 ? 'selected' : '' }}>50 registros</option>
          <option value="100" {{ ($perPage ?? 25) == 100 ? 'selected' : '' }}>100 registros</option>
        </select>
      </div>
    </div>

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
      <table class="table" id="cotTable" style="margin:0; width:100%; border-collapse:collapse">
        <thead>
          <tr>
            <th><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">ID {!! $sortIcon('id') !!}</a></th>
            <th><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Fecha {!! $sortIcon('created_at') !!}</a></th>
            <th>Hora</th>
            <th><a href="{{ $sortUrl('codigo') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Documento {!! $sortIcon('codigo') !!}</a></th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th><a href="{{ $sortUrl('valida_hasta') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Válida Hasta {!! $sortIcon('valida_hasta') !!}</a></th>
            <th><a href="{{ $sortUrl('total') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Total {!! $sortIcon('total') !!}</a></th>
            <th><a href="{{ $sortUrl('estado') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Estado {!! $sortIcon('estado') !!}</a></th>
          </tr>
        </thead>
        <tbody>
          @forelse($cotizaciones as $c)
          <tr>
            <td style="white-space:nowrap">
              <button type="button" class="cot-toggle-btn is-closed" onclick="toggleCotRow({{ $c->id }}, this)" title="Desplegar opciones">
                <i class="fa-solid fa-circle-plus"></i>
              </button>
              <span style="font-family:monospace; font-weight:700">{{ $c->id }}</span>
            </td>
            <td style="white-space:nowrap">{{ $c->created_at->format('d-m-Y') }}</td>
            <td style="white-space:nowrap; color:#64748b">{{ $c->created_at->format('g:i A') }}</td>
            <td style="white-space:nowrap">
              <button type="button" onclick='mostrarDetalleCotizacion(@json($c))'
                      style="background:none; border:none; padding:0; font-family:monospace; font-weight:700; color:#0284c7; cursor:pointer; text-decoration:underline">
                {{ $c->codigo }}
              </button>
            </td>
            <td><strong>{{ strtoupper($c->cliente->nombre ?? 'CLIENTE GENERAL') }}</strong></td>
            <td>{{ $c->usuario->nombre ?? 'Sistema' }}</td>
            <td style="white-space:nowrap">
              @if($c->valida_hasta)
                <span>{{ $c->valida_hasta->format('d-m-Y') }}</span>
                @if($c->estado==='vigente' && $c->valida_hasta->isPast())
                  <span class="badge badge-danger" style="margin-left:4px">Vencida</span>
                @endif
              @else <span style="color:#64748b">—</span>
              @endif
            </td>
            <td><strong style="color:#10b981; font-size:0.95rem">{{ number_format($c->total, 2) }}</strong></td>
            <td>
              <span class="badge badge-{{ $c->estado==='vigente'?'success':($c->estado==='convertida'?'primary':($c->estado==='vencida'?'danger':($c->estado==='cancelada'?'dark':'warning'))) }}" style="padding:4px 10px; border-radius:6px">
                {{ $c->estado==='cancelada' ? 'Anulada' : ucfirst($c->estado) }}
              </span>
            </td>
          </tr>

          {{-- FILA DESPLEGABLE CON SIGNO MÁS --}}
          <tr id="cotExpand-{{ $c->id }}" class="cot-expand-row" style="display:none">
            <td colspan="9">
              <div style="display:flex; flex-direction:column; gap:12px">
                <div style="display:flex; align-items:center; gap:24px; flex-wrap:wrap">
                  <div>
                    <strong style="margin-right:8px">Estado</strong>
                    <span class="badge badge-{{ $c->estado==='vigente'?'success':($c->estado==='convertida'?'primary':($c->estado==='vencida'?'danger':($c->estado==='cancelada'?'dark':'warning'))) }}" style="padding:4px 10px; font-size:0.8rem">
                      {{ $c->estado==='cancelada' ? 'Anulada' : ucfirst($c->estado) }}
                    </span>
                  </div>
                  <div style="font-size:0.84rem; color:#64748b">
                    <strong>Items:</strong> {{ $c->items->count() }} prod. ({{ $c->items->sum('cantidad') }} uds)
                  </div>
                </div>

                <div style="display:flex; align-items:center; gap:16px">
                  <strong>Acciones</strong>
                  <div class="cot-menu-wrap">
                    <button type="button" class="cot-menu-btn" onclick="toggleCotMenu({{ $c->id }}, event)">
                      Menu <i class="fa-solid fa-caret-down"></i>
                    </button>
                    <div id="cotMenu-{{ $c->id }}" class="cot-menu-dropdown">
                      @if($c->estado === 'vigente')
                      <form method="POST" action="{{ route('cotizaciones.convertir', $c->id) }}" style="margin:0"
                            onsubmit="return confirm('¿Convertir esta cotización a venta?')">
                        @csrf
                        <button type="submit" class="cot-menu-item">
                          <i class="fa-solid fa-cart-shopping" style="width:16px; color:#10b981"></i> Convertir a Venta
                        </button>
                      </form>
                      @endif
                      <button type="button" class="cot-menu-item" onclick='closeAllCotMenus(); mostrarDetalleCotizacion(@json($c))'>
                        <i class="fa-solid fa-eye" style="width:16px"></i> Ver
                      </button>
                      <a href="{{ route('cotizaciones.show', $c->id) }}" class="cot-menu-item">
                        <i class="fa-solid fa-file-lines" style="width:16px"></i> Ver Ficha
                      </a>
                      <a href="{{ route('cotizaciones.pdf', $c->id) }}" target="_blank" class="cot-menu-item">
                        <i class="fa-solid fa-file-pdf" style="width:16px; color:#0284c7"></i> Ver PDF
                      </a>
                      @if(session('user.rol') === 'admin' && in_array($c->estado, ['vigente','vencida']))
                      <button type="button" class="cot-menu-item" style="color:#dc2626" onclick="closeAllCotMenus(); anularCotizacion({{ $c->id }})">
                        <i class="fa-solid fa-circle-xmark" style="width:16px"></i> Anular
                      </button>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted" style="padding:2.5rem; text-align:center">
              <i class="fa-solid fa-file-invoice" style="font-size:2rem; opacity:0.3; display:block; margin-bottom:8px"></i>
              Sin cotizaciones registradas con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="table-footer">
      {{ $cotizaciones->links() }}
    </div>
  </div>
</div>

{{-- MODAL INLINE: VER DETALLE DE COTIZACIÓN EN LA MISMA PANTALLA --}}
<div id="modalDetalleCotizacion" class="modal-overlay modal-slide-up" onclick="if(event.target===this)cerrarDetalleCotizacion()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; align-items:center; justify-content:center; padding:15px">
  <div class="dp-modal-box" style="max-width:750px; width:100%">
    <div class="dp-modal-header" style="padding:14px 20px; display:flex; justify-content:space-between; align-items:center">
      <h3 class="dp-title" style="margin:0; font-size:1.15rem; display:flex; align-items:center; gap:8px">
        <i class="fa-solid fa-file-invoice-dollar"></i> Presupuesto / Cotización: <span id="modalCotCodigo" class="dp-strong"></span>
      </h3>
      <button type="button" onclick="cerrarDetalleCotizacion()" class="dp-close-btn">&times;</button>
    </div>

    <div style="padding:20px; max-height:75vh; overflow-y:auto">
      <div class="dp-modal-info" style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; padding:12px 16px; margin-bottom:16px; font-size:0.88rem">
        <div><span class="dp-muted">Cliente:</span> <strong id="modalCotCliente" style="display:block"></strong></div>
        <div><span class="dp-muted">Fecha Emisión:</span> <span id="modalCotFecha" style="display:block"></span></div>
        <div><span class="dp-muted">Válida Hasta:</span> <span id="modalCotValida" style="color:#f59e0b; display:block; font-weight:700"></span></div>
      </div>

      <h4 class="dp-title" style="font-size:0.92rem; font-weight:800; margin:0 0 10px 0; text-transform:uppercase">Ítems Cotizados</h4>
      <table class="dp-modal-table" style="margin-bottom:16px; font-size:0.88rem">
        <thead>
          <tr>
            <th>Producto</th>
            <th style="text-align:center">Cant.</th>
            <th style="text-align:right">Precio Unit.</th>
            <th style="text-align:right">Subtotal</th>
          </tr>
        </thead>
        <tbody id="modalCotItemsBody"></tbody>
      </table>

      <div style="display:flex; justify-content:flex-end">
        <div style="width:280px; font-size:0.9rem; line-height:1.8">
          <div style="display:flex; justify-content:space-between">
            <span class="dp-muted">Base Gravada (sin IVA):</span>
            <strong id="modalCotBase">$0.00</strong>
          </div>
          <div style="display:flex; justify-content:space-between">
            <span class="dp-muted">IVA (13% incluido):</span>
            <strong id="modalCotIva" class="dp-title">$0.00</strong>
          </div>
          <div style="display:flex; justify-content:space-between; border-top:2px solid #0284c7; padding-top:6px; margin-top:4px">
            <span class="dp-strong" style="font-size:1.05rem; font-weight:800">TOTAL COTIZADO:</span>
            <span id="modalCotTotal" style="font-size:1.25rem; font-weight:900; color:#10b981">$0.00</span>
          </div>
        </div>
      </div>
    </div>

    <div class="dp-modal-footer" style="padding:14px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px">
      <div style="display:flex; gap:8px; flex-wrap:wrap">
        <a id="modalCotBtnPdf" href="#" target="_blank" class="btn btn-primary btn-sm" style="display:inline-flex; align-items:center; gap:6px">
          <i class="fa-solid fa-file-pdf"></i> Ver PDF
        </a>
        <a id="modalCotBtnFicha" href="#" class="btn btn-secondary btn-sm" style="display:inline-flex; align-items:center; gap:6px">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Ficha Completa
        </a>
      </div>
      <button type="button" onclick="cerrarDetalleCotizacion()" class="btn btn-secondary btn-sm">Cerrar</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
function toggleCotRow(id, btn) {
  const row = document.getElementById('cotExpand-' + id);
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
    closeAllCotMenus();
  }
}

function closeAllCotMenus() {
  document.querySelectorAll('.cot-menu-dropdown').forEach(m => m.style.display = 'none');
}

function toggleCotMenu(id, e) {
  e.stopPropagation();
  const menu = document.getElementById('cotMenu-' + id);
  const wasOpen = menu.style.display === 'block';
  closeAllCotMenus();
  menu.style.display = wasOpen ? 'none' : 'block';
}

document.addEventListener('click', closeAllCotMenus);

function mostrarDetalleCotizacion(cot) {
  document.getElementById('modalCotCodigo').textContent = cot.codigo;
  document.getElementById('modalCotCliente').textContent = (cot.cliente && cot.cliente.nombre) ? cot.cliente.nombre : 'Cliente general';
  document.getElementById('modalCotFecha').textContent = new Date(cot.created_at).toLocaleString('es-SV');
  document.getElementById('modalCotValida').textContent = cot.valida_hasta ? cot.valida_hasta.substring(0, 10) : 'Sin vencimiento';

  const total = parseFloat(cot.total || 0);
  const base = total > 0 ? (total / 1.13) : 0;
  const iva = total - base;

  document.getElementById('modalCotBase').textContent = '$' + base.toFixed(2);
  document.getElementById('modalCotIva').textContent = '$' + iva.toFixed(2);
  document.getElementById('modalCotTotal').textContent = '$' + total.toFixed(2);
  document.getElementById('modalCotBtnFicha').href = `/cotizaciones/${cot.id}`;
  document.getElementById('modalCotBtnPdf').href = `/cotizaciones/${cot.id}/pdf`;

  const tbody = document.getElementById('modalCotItemsBody');
  tbody.innerHTML = '';
  if (cot.items && cot.items.length) {
    cot.items.forEach(i => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><strong>${i.nombre_producto || (i.producto ? i.producto.nombre : 'Producto')}</strong></td>
        <td style="text-align:center">${i.cantidad}</td>
        <td style="text-align:right">$${parseFloat(i.precio_unitario || 0).toFixed(2)}</td>
        <td style="text-align:right; font-weight:700; color:#10b981">$${parseFloat(i.subtotal || 0).toFixed(2)}</td>
      `;
      tbody.appendChild(tr);
    });
  } else {
    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:1rem" class="dp-muted">Sin ítems</td></tr>';
  }

  abrirModalAnimado('modalDetalleCotizacion');
}

function cerrarDetalleCotizacion() {
  cerrarModalAnimado('modalDetalleCotizacion');
}

function anularCotizacion(id) {
  if (!confirm('¿Anular esta cotización? Ya no podrá convertirse a venta.')) return;
  fetch(`/cotizaciones/${id}/anular`, {
    method: 'PATCH',
    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept':'application/json'}
  })
  .then(async r => ({status: r.status, body: await r.json()}))
  .then(({status, body}) => {
    if (status === 200 && body.ok) location.reload();
    else alert(body.error || 'No se pudo anular la cotización.');
  })
  .catch(() => alert('Error al anular la cotización.'));
}
</script>
@endpush
@endsection
