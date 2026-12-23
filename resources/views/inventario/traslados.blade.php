@extends('layouts.main')
@section('title','Traslados')
@section('content')

<style>
.trl-breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.92rem;
  color: #64748b;
}
.trl-breadcrumb a { color: #0284c7; font-weight: 700; text-decoration: none; }
.trl-breadcrumb a:hover { text-decoration: underline; }
.trl-breadcrumb .sep { color: #94a3b8; }
.trl-breadcrumb .current { color: #0f172a; font-weight: 700; }
html.dark-mode .trl-breadcrumb .current, body.dark-mode .trl-breadcrumb .current { color: #f1f5f9; }

.trl-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .trl-filter-card, body.dark-mode .trl-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.trl-filter-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
  gap: 12px;
  align-items: end;
}
@media (max-width: 1000px) { .trl-filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px)  { .trl-filter-grid { grid-template-columns: 1fr; } }

.trl-filter-lbl {
  display: block;
  font-size: 0.8rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .trl-filter-lbl, body.dark-mode .trl-filter-lbl { color: #cbd5e1; }

.trl-toolbar {
  padding: 14px 18px;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  border-bottom: 1px solid #e2e8f0;
}
html.dark-mode .trl-toolbar, body.dark-mode .trl-toolbar { border-color: #2c3244; }
.trl-search-form { display:flex; align-items:center; gap:9px; max-width:100%; }
.trl-search-form input[type="search"] { width:280px; max-width:100%; min-width:0; }
.trl-search-lbl { font-size: 0.9rem; color: #334155; font-weight: 700; white-space:nowrap; }
html.dark-mode .trl-search-lbl, body.dark-mode .trl-search-lbl { color: #cbd5e1; }
@media (max-width: 640px) {
  .trl-toolbar { justify-content: stretch; }
  .trl-search-form { width:100%; flex-wrap:wrap; }
  .trl-search-form input[type="search"] { width:auto; flex:1 1 140px; }
  .trl-search-lbl { display:none; }
}

.trl-table { margin: 0; width: 100%; border-collapse: collapse; }
.trl-table thead th {
  padding: 11px 9px;
  font-size: 0.8rem;
  font-weight: 800;
  white-space: nowrap;
}
.trl-table tbody td {
  padding: 10px 9px;
  font-size: 0.84rem;
  vertical-align: middle;
}
.trl-table tbody tr:hover td { background: rgba(2,132,199,0.045); }
.trl-id { font-family: monospace; font-weight: 700; color: #1e293b; }
html.dark-mode .trl-id, body.dark-mode .trl-id { color: #e2e8f0; }

.trl-badge {
  display: inline-block;
  padding: 4px 9px;
  border-radius: 6px;
  font-size: 0.72rem;
  font-weight: 800;
  color: #fff;
  white-space: nowrap;
}
.trl-badge-activo    { background: #0284c7; }
.trl-badge-recb      { background: #0284c7; }
.trl-badge-entrada   { background: #16a34a; }
.trl-badge-salida    { background: #dc2626; }
.trl-badge-ajuste    { background: #d97706; }

.trl-menu-wrap { position: relative; display: inline-block; }
.trl-menu-btn {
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
.trl-menu-btn:hover { background: #0369a1; }

.trl-menu-dropdown {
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
html.dark-mode .trl-menu-dropdown, body.dark-mode .trl-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.trl-menu-item {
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
.trl-menu-item:hover { background: #f1f5f9; }
html.dark-mode .trl-menu-item, body.dark-mode .trl-menu-item { color: #f1f5f9; }
html.dark-mode .trl-menu-item:hover, body.dark-mode .trl-menu-item:hover { background: #242938; }

.trl-empty { text-align: center; padding: 2.5rem 1rem !important; color: #94a3b8; }
.trl-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }

.trl-det-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
  margin-bottom: 16px;
  font-size: 0.88rem;
}
@media (max-width: 700px) { .trl-det-grid { grid-template-columns: 1fr 1fr; } }
.trl-det-grid span.lbl { color: #94a3b8; display: block; font-size: 0.78rem; }
.trl-det-grid strong { display: block; margin-top: 2px; }
</style>

<div class="page-header" style="margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-cart-flatbed"></i> Traslados
    </h1>
  </div>
  <div class="trl-breadcrumb">
    <a href="{{ route('dashboard') }}">Inicio</a>
    <span class="sep">/</span>
    <span class="current">Traslados</span>
  </div>
</div>

{{-- PANEL DE FILTROS --}}
<div class="trl-filter-card">
  <form method="GET" action="{{ route('inventario.traslados') }}">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    <div class="trl-filter-grid">
      <div>
        <label class="trl-filter-lbl">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
      </div>
      <div>
        <label class="trl-filter-lbl">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
      </div>
      <div>
        <label class="trl-filter-lbl">Sucursal</label>
        <select name="sucursal" class="form-control">
          <option value="">Todas</option>
          @foreach($sucursales as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-primary" style="font-weight:800; display:flex; align-items:center; justify-content:center; gap:6px; white-space:nowrap">
          <i class="fa-solid fa-magnifying-glass"></i> Mostrar
        </button>
      </div>
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:12px">
      <button type="button" onclick="abrirModalTraslado()" class="btn btn-primary"
              style="font-weight:800; background:#0284c7; border:none; display:inline-flex; align-items:center; gap:6px">
        <i class="fa-solid fa-plus"></i> Agregar Traslado
      </button>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BUSCADOR --}}
    <div class="trl-toolbar">
      <form method="GET" action="{{ route('inventario.traslados') }}" class="trl-search-form">
        <input type="hidden" name="desde" value="{{ request('desde') }}">
        <input type="hidden" name="hasta" value="{{ request('hasta') }}">
        <input type="hidden" name="sucursal" value="{{ request('sucursal') }}">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <span class="trl-search-lbl">Buscar:</span>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="ID, concepto, usuario, producto...">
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
      $totalTraslado = function ($t) {
          return $t->items->sum(fn ($i) => abs((int) $i->cantidad_ajuste) * (float) ($i->producto->precio_compra ?? 0));
      };
    @endphp

    <div style="overflow-x:auto">
      <table class="table trl-table" id="trasladosTable">
        <thead>
          <tr>
            <th style="width:110px"><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">ID {!! $sortIcon('id') !!}</a></th>
            <th style="width:105px"><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Fecha {!! $sortIcon('created_at') !!}</a></th>
            <th style="width:90px"><a href="{{ $sortUrl('hora') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Hora {!! $sortIcon('hora') !!}</a></th>
            <th><a href="{{ $sortUrl('usuario') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Registrado por {!! $sortIcon('usuario') !!}</a></th>
            <th><a href="{{ $sortUrl('concepto') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Concepto {!! $sortIcon('concepto') !!}</a></th>
            <th style="text-align:right; width:110px"><a href="{{ $sortUrl('total') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Total {!! $sortIcon('total') !!}</a></th>
            <th style="width:95px">Estado <i class="fa-solid fa-sort" style="opacity:0.35; margin-left:4px"></i></th>
            <th style="width:120px">Seguimiento <i class="fa-solid fa-sort" style="opacity:0.35; margin-left:4px"></i></th>
            <th style="width:100px"><a href="{{ $sortUrl('tipo') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Tipo {!! $sortIcon('tipo') !!}</a></th>
            <th style="text-align:right; width:110px; white-space:nowrap">Acciones <i class="fa-solid fa-sort" style="opacity:0.35; margin-left:4px"></i></th>
          </tr>
        </thead>
        <tbody>
          @forelse($traslados as $t)
          @php
            $total = $totalTraslado($t);
            $tipoLabel = $t->tipo === 'entrada' ? 'Entrada' : ($t->tipo === 'salida' ? 'Salida' : 'Ajuste');
            $tipoClass = $t->tipo === 'entrada' ? 'trl-badge-entrada' : ($t->tipo === 'salida' ? 'trl-badge-salida' : 'trl-badge-ajuste');
          @endphp
          <tr>
            <td><span class="trl-id">{{ $t->id }}</span></td>
            <td style="white-space:nowrap">{{ $t->created_at->format('d-m-Y') }}</td>
            <td style="white-space:nowrap; color:#64748b">{{ $t->created_at->format('g:i A') }}</td>
            <td style="white-space:nowrap">{{ $t->usuario->nombre ?? 'Sistema' }}</td>
            <td>{{ $t->concepto ?: '—' }}</td>
            <td style="text-align:right; white-space:nowrap"><strong>US${{ number_format($total, 2) }}</strong></td>
            <td><span class="trl-badge trl-badge-activo">Activo</span></td>
            <td><span class="trl-badge trl-badge-recb">Aplicado</span></td>
            <td><span class="trl-badge {{ $tipoClass }}">{{ $tipoLabel }}</span></td>
            <td style="text-align:right; white-space:nowrap">
              <div class="trl-menu-wrap">
                <button type="button" class="trl-menu-btn" onclick="toggleTrlMenu({{ $t->id }}, event)">
                  Menu <i class="fa-solid fa-caret-down"></i>
                </button>
                <div id="trlMenu-{{ $t->id }}" class="trl-menu-dropdown">
                  <button type="button" class="trl-menu-item"
                          data-traslado="{{ json_encode($t) }}"
                          data-total="{{ $total }}"
                          data-fecha="{{ $t->created_at->format('d-m-Y') }}"
                          data-hora="{{ $t->created_at->format('g:i A') }}"
                          onclick="closeAllTrlMenus(); mostrarDetalleTraslado(this)">
                    <i class="fa-solid fa-eye" style="width:16px"></i> Ver Detalle
                  </button>
                  <a href="{{ route('inventario.traslados.pdf', $t->id) }}" target="_blank" class="trl-menu-item">
                    <i class="fa-solid fa-file-pdf" style="width:16px"></i> PDF
                  </a>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="trl-empty">
              <i class="fa-solid fa-cart-flatbed"></i>
              No hay traslados registrados con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="table-footer">
      {{ $traslados->links() }}
    </div>
  </div>
</div>

@include('partials.det_modal_styles')
@php
  $trlLogoPath = \App\Models\Configuracion::get('logo_path', '');
  $trlNegocio  = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technology');
@endphp

{{-- MODAL: VER DETALLE DEL TRASLADO --}}
<div id="modalDetalleTraslado" class="modal-overlay modal-slide-up" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:15px" onclick="if(event.target===this)cerrarDetalleTraslado()">
  <div class="vta-det-card" style="max-height:92vh;overflow-y:auto">
    <div class="vta-det-head">
      <div>
        <div style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <span>Movimiento / Traslado</span>
          <span>&middot;</span>
          <strong id="detTrasladoTipo" style="color:#0284c7">Ajuste</strong>
          <span>&middot;</span>
          <strong id="detTrasladoEstado" style="color:#16a34a">Activo / Aplicado</strong>
        </div>
        <h2 style="margin:4px 0 3px;font-size:22px;font-weight:800;letter-spacing:-.02em">Traslado #<span id="detTrasladoId"></span></h2>
        <div style="font-size:12px;color:#64748b">
          <span id="detTrasladoFecha">—</span> &middot; <span id="detTrasladoHora">—</span> &middot; Por: <strong id="detTrasladoUsuario">—</strong>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:12px">
        <div class="vta-det-logo">
          @if($trlLogoPath && file_exists(public_path($trlLogoPath)))
            <img src="{{ asset($trlLogoPath) }}" alt="{{ $trlNegocio }}">
          @else
            <span style="font-weight:800;color:#0f172a;font-size:12px">{{ strtoupper($trlNegocio) }}</span>
          @endif
        </div>
        <button type="button" onclick="cerrarDetalleTraslado()" style="background:transparent;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1">&times;</button>
      </div>
    </div>

    <div class="vta-det-dte">
      <strong>Concepto:</strong> <span id="detTrasladoConcepto">—</span>
    </div>

    <div style="padding:16px 22px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong style="font-size:13px"><i class="fa-solid fa-cart-flatbed" style="color:#2563eb;margin-right:6px"></i> Productos Ajustados</strong>
      </div>
      <div class="vta-det-table-wrap">
        <table class="vta-det-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th style="text-align:center">Antes</th>
              <th style="text-align:center">Ajuste</th>
              <th style="text-align:center">Después</th>
              <th style="text-align:right">Valor</th>
              <th>Notas</th>
            </tr>
          </thead>
          <tbody id="detTrasladoItems"></tbody>
        </table>
      </div>

      <div style="display:flex;justify-content:flex-end">
        <div style="min-width:240px;font-size:13px">
          <div style="display:flex;justify-content:space-between;border-top:1px solid #cbd5e1;padding-top:6px;align-items:center">
            <strong>TOTAL TRASLADO:</strong>
            <strong id="detTrasladoTotal" style="font-size:20px;color:#0284c7">US$0.00</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="vta-det-actions">
      <button type="button" class="vta-det-btn vta-det-btn-blue" onclick="trlAbrirVisor()">
        <i class="fa-solid fa-file-pdf"></i> Imprimir PDF
      </button>
      <button type="button" onclick="cerrarDetalleTraslado()" class="vta-det-btn vta-det-btn-dark" style="margin-left:auto">Cerrar</button>
    </div>
  </div>
</div>

{{-- Visor PDF Traslado en la misma pantalla --}}
<div id="trlVisorOverlay" class="vta-cmp-overlay" onclick="if(event.target===this) trlCerrarVisor()">
  <div class="vta-cmp-bar">
    <div class="vta-cmp-row">
      <button type="button" class="vta-cmp-btn" onclick="trlCerrarVisor()"><i class="fa-solid fa-arrow-left"></i> Volver al Detalle</button>
      <span style="color:#4ade80;font-size:12.5px;font-weight:700"><i class="fa-regular fa-circle-check"></i> Traslado #<strong id="trlVisorId"></strong></span>
      <button type="button" class="vta-cmp-btn vta-cmp-btn-blue" onclick="document.getElementById('trlVisorFrame').contentWindow.print()"><i class="fa-solid fa-print"></i> Imprimir / Guardar PDF</button>
    </div>
  </div>
  <iframe id="trlVisorFrame" class="vta-cmp-frame" src="about:blank" title="PDF Traslado"></iframe>
</div>

{{-- MODAL: NUEVO TRASLADO --}}
<div id="trasladoModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)cerrarModal()">
  <div class="modal" style="max-width:700px">
    <div class="modal-header"><h3>Nuevo Traslado / Ajuste de Inventario</h3><button onclick="cerrarModal()"><i class="fa-solid fa-xmark"></i></button></div>
    <div class="modal-body">
      <form id="trasladoForm" method="POST" action="{{ route('inventario.traslados.store') }}">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label>Concepto <span class="req">*</span></label>
            <input type="text" name="concepto" class="form-control" required placeholder="Ej: Ajuste por conteo físico">
          </div>
          <div class="form-group">
            <label>Tipo <span class="req">*</span></label>
            <select name="tipo" class="form-control" id="tipoTraslado">
              <option value="entrada">Entrada</option>
              <option value="salida">Salida</option>
              <option value="ajuste">Ajuste</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Notas</label>
          <textarea name="notas" class="form-control" rows="2" placeholder="Observaciones..."></textarea>
        </div>

        <div class="card" style="margin-top:12px">
          <div class="card-header">
            <h3>Productos a ajustar</h3>
            <div style="display:flex;gap:8px">
              <input type="text" id="searchProdTraslado" class="form-control" placeholder="Buscar producto..." style="width:220px">
            </div>
          </div>
          <div id="searchResTraslado" class="search-results" style="margin:0 16px 8px"></div>
          <div class="card-body p-0">
            <table class="table" id="trasladoItems">
              <thead><tr><th>Producto</th><th>Stock Actual</th><th id="colCantidad">Cantidad</th><th>Notas</th><th></th></tr></thead>
              <tbody id="trasladoBody">
                <tr id="emptyTraslado"><td colspan="5" class="text-center text-muted" style="padding:1.5rem">Agrega productos</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
      <button class="btn btn-primary" onclick="submitTraslado()"><i class="fa-solid fa-circle-check"></i> Guardar Traslado</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
/* ── Menú de acciones ─────────────────────────────────── */
function closeAllTrlMenus() {
  document.querySelectorAll('.trl-menu-dropdown').forEach(m => m.style.display = 'none');
}

function toggleTrlMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('trlMenu-' + id);
  if (!menu) return;

  const wasOpen = menu.style.display === 'block';
  closeAllTrlMenus();
  if (wasOpen) return;

  menu.style.display = 'block';

  const rect = ev.currentTarget.getBoundingClientRect();
  const mw = menu.offsetWidth || 190;
  const mh = menu.offsetHeight || 100;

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

document.addEventListener('click', closeAllTrlMenus);
window.addEventListener('scroll', closeAllTrlMenus, true);
window.addEventListener('resize', closeAllTrlMenus);

/* ── Detalle del traslado ─────────────────────────────── */
let _trlActualId = null;
function mostrarDetalleTraslado(btn) {
  const t = JSON.parse(btn.dataset.traslado);
  _trlActualId = t.id;
  const total = parseFloat(btn.dataset.total || 0);
  const fechaTxt = btn.dataset.fecha || '—';
  const horaTxt = btn.dataset.hora || '—';
  const usd = v => 'US$' + parseFloat(v || 0).toFixed(2);

  document.getElementById('detTrasladoId').textContent = t.id;
  document.getElementById('detTrasladoFecha').textContent = fechaTxt;
  document.getElementById('detTrasladoHora').textContent = horaTxt;
  document.getElementById('detTrasladoUsuario').textContent = (t.usuario && t.usuario.nombre) ? t.usuario.nombre : 'Sistema';
  document.getElementById('detTrasladoConcepto').textContent = t.concepto || '—';

  const tipo = t.tipo === 'entrada' ? 'Entrada' : (t.tipo === 'salida' ? 'Salida' : 'Ajuste');
  document.getElementById('detTrasladoTipo').textContent = tipo;
  document.getElementById('detTrasladoEstado').textContent = 'Activo / Aplicado';
  document.getElementById('detTrasladoTotal').textContent = usd(total);

  const tbody = document.getElementById('detTrasladoItems');
  tbody.innerHTML = '';

  if (t.items && t.items.length) {
    t.items.forEach(i => {
      const precio = (i.producto && i.producto.precio_compra) ? parseFloat(i.producto.precio_compra) : 0;
      const valor = Math.abs(parseInt(i.cantidad_ajuste || 0, 10)) * precio;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><strong>${i.producto ? i.producto.nombre : 'Producto eliminado'}</strong></td>
        <td style="text-align:center">${i.cantidad_antes}</td>
        <td style="text-align:center; font-weight:700; color:${parseInt(i.cantidad_ajuste, 10) < 0 ? '#dc2626' : '#16a34a'}">${i.cantidad_ajuste}</td>
        <td style="text-align:center">${i.cantidad_despues}</td>
        <td style="text-align:right">${usd(valor)}</td>
        <td>${i.notas || '—'}</td>
      `;
      tbody.appendChild(tr);
    });
  } else {
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:1rem; color:#94a3b8">Sin ítems desglosados</td></tr>';
  }

  abrirModalAnimado('modalDetalleTraslado');
}

function trlAbrirVisor() {
  if (!_trlActualId) return;
  document.getElementById('trlVisorId').textContent = _trlActualId;
  document.getElementById('trlVisorFrame').src = '{{ url('/inventario/traslados') }}/' + _trlActualId + '/pdf?embed=1';
  document.getElementById('trlVisorOverlay').classList.add('open');
}

function trlCerrarVisor() {
  document.getElementById('trlVisorOverlay').classList.remove('open');
  document.getElementById('trlVisorFrame').src = 'about:blank';
}

function cerrarDetalleTraslado() {
  cerrarModalAnimado('modalDetalleTraslado');
}

/* ── Nuevo traslado ───────────────────────────────────── */
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const trasladoCart = {};

function abrirModalTraslado(){
  document.getElementById('trasladoModal').style.display='flex';
}
function cerrarModal(){ document.getElementById('trasladoModal').style.display='none'; }

let timer;
document.getElementById('searchProdTraslado').addEventListener('input', function(){
  clearTimeout(timer);
  timer = setTimeout(async () => {
    if(this.value.length < 2){ document.getElementById('searchResTraslado').innerHTML=''; return; }
    const res = await fetch(`/productos/buscar?q=${encodeURIComponent(this.value)}`);
    const list = await res.json();
    document.getElementById('searchResTraslado').innerHTML = list.map(p => `
      <div class="search-item" onclick='addTrasladoItem(${JSON.stringify(p)})'>
        <strong>${p.nombre}</strong>
        <span style="float:right;color:#4f46e5">Stock: <strong>${p.stock}</strong></span><br>
        <small class="text-muted">Código: ${p.codigo_barras||'—'}</small>
      </div>`).join('') || '<div class="search-item text-muted">Sin resultados</div>';
  }, 300);
});

function addTrasladoItem(p){
  document.getElementById('searchResTraslado').innerHTML='';
  document.getElementById('searchProdTraslado').value='';
  if(trasladoCart[p.id]) return;
  trasladoCart[p.id] = p;
  renderTrasladoItems();
}

function removeTrasladoItem(id){ delete trasladoCart[id]; renderTrasladoItems(); }

function renderTrasladoItems(){
  const ids = Object.keys(trasladoCart);
  const tbody = document.getElementById('trasladoBody');
  const tipo = document.getElementById('tipoTraslado').value;
  const label = tipo === 'ajuste' ? 'Cantidad Final' : 'Cantidad';
  document.getElementById('colCantidad').textContent = label;

  if(!ids.length){
    tbody.innerHTML='<tr id="emptyTraslado"><td colspan="5" class="text-center text-muted" style="padding:1.5rem">Agrega productos</td></tr>';
    return;
  }
  tbody.innerHTML = ids.map(id => {
    const p = trasladoCart[id];
    return `<tr>
      <td>${p.nombre}</td>
      <td><span class="badge badge-success">${p.stock}</span></td>
      <td><input type="number" name="items[${id}][cantidad]" min="1" value="1"
           data-producto="${id}" class="form-control form-control-sm" style="width:80px" required></td>
      <td><input type="text" name="items[${id}][notas]" class="form-control form-control-sm" placeholder="Nota...">
          <input type="hidden" name="items[${id}][producto_id]" value="${id}"></td>
      <td><button type="button" class="btn btn-sm btn-danger" onclick="removeTrasladoItem(${id})"><i class="fa-solid fa-xmark"></i></button></td>
    </tr>`;
  }).join('');
}

document.getElementById('tipoTraslado').addEventListener('change', renderTrasladoItems);

function submitTraslado(){
  if(!Object.keys(trasladoCart).length){ alert('Agrega al menos un producto.'); return; }
  document.getElementById('trasladoForm').submit();
}
</script>
@endpush

@endsection
