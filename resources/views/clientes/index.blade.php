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
html.dark-mode .cli-menu-item, body.dark-mode .cli-menu-item { color: #f1f5f9; }
html.dark-mode .cli-menu-item:hover, body.dark-mode .cli-menu-item:hover { background: #242938; }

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
    <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-users"></i> Clientes
    </h1>
    <p class="page-sub" style="margin-top:4px">Directorio de clientes, datos fiscales y última compra</p>
  </div>
  <div style="font-size:0.9rem; color:#64748b; align-self:center">
    <a href="{{ route('dashboard') }}" style="color:#0284c7; font-weight:700; text-decoration:none">Inicio</a>
    <span style="margin:0 6px">/</span>
    <span style="color:#0f172a; font-weight:700">Clientes</span>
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
          <a href="{{ route('clientes.index') }}" class="btn btn-secondary" title="Limpiar filtros">
            <i class="fa-solid fa-eraser"></i>
          </a>
        @endif
        <a href="{{ route('clientes.crear') }}" class="btn btn-primary" style="font-weight:800; background:#0284c7; border:none">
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
          <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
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
                    <i class="fa-solid fa-address-card" style="width:16px"></i> Ver Ficha
                  </button>
                  <a href="{{ route('clientes.show', $c->id) }}" class="cli-menu-item">
                    <i class="fa-solid fa-clock-rotate-left" style="width:16px"></i> Historial y Saldo
                  </a>
                  <a href="{{ route('clientes.editar', $c->id) }}" class="cli-menu-item">
                    <i class="fa-solid fa-pen-to-square" style="width:16px"></i> Editar
                  </a>
                  @if(session('user.rol') === 'admin')
                  <a href="{{ route('clientes.confirmar_eliminar', $c->id) }}" class="cli-menu-item" style="color:#dc2626">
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
<div id="modalDetalleCliente" class="modal-overlay modal-slide-up" onclick="if(event.target===this)cerrarDetalleCliente()" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:15px">
  <div class="vta-det-card" style="max-height:92vh;overflow-y:auto">
    <div class="vta-det-head">
      <div>
        <div style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
          <span>Ficha de Cliente</span>
          <span>&middot;</span>
          <strong id="modalClienteTipo">Contado</strong>
        </div>
        <h2 id="modalClienteNombre" style="margin:4px 0 3px;font-size:22px;font-weight:800;letter-spacing:-.02em">Cliente</h2>
        <div style="font-size:12px;color:#64748b">
          Comercial: <strong id="modalClienteComercial">—</strong> &middot; NRC: <strong id="modalClienteNrc">—</strong>
        </div>
      </div>
      <div style="display:flex;align-items:flex-start;gap:12px">
        <div class="vta-det-logo">
          @if($cliLogoPath && file_exists(public_path($cliLogoPath)))
            <img src="{{ asset($cliLogoPath) }}" alt="{{ $cliNegocio }}">
          @else
            <span style="font-weight:800;color:#0f172a;font-size:12px">{{ strtoupper($cliNegocio) }}</span>
          @endif
        </div>
        <button type="button" onclick="cerrarDetalleCliente()" style="background:transparent;border:none;font-size:20px;color:#64748b;cursor:pointer;line-height:1">&times;</button>
      </div>
    </div>

    <div class="vta-det-parties">
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:4px">Identificación Fiscal</div>
        <div style="font-size:13px;font-weight:800">DUI / NIT: <span id="modalClienteDoc" style="color:#2563eb">—</span></div>
        <div style="font-size:12px;color:#64748b;margin-top:4px">Giro: <span id="modalClienteGiro">—</span></div>
      </div>
      <div>
        <div style="font-size:11.5px;color:#64748b;font-weight:600;margin-bottom:4px">Contacto y Ubicación</div>
        <div style="font-size:13px;font-weight:800">Tel: <span id="modalClienteTel">—</span></div>
        <div style="font-size:12px;color:#64748b;margin-top:2px" id="modalClienteEmail">—</div>
      </div>
    </div>

    <div style="padding:14px 22px;font-size:12.5px;color:#475569">
      <div><strong>Dirección:</strong> <span id="modalClienteDir">—</span></div>
      <div style="margin-top:4px"><strong>Departamento / Municipio:</strong> <span id="modalClienteDepto">—</span> / <span id="modalClienteMun">—</span></div>
    </div>

    <div class="vta-det-actions">
      <a id="modalClienteBtnFicha" href="#" class="vta-det-btn vta-det-btn-blue">
        <i class="fa-solid fa-chart-line"></i> Ver Historial y Saldo
      </a>
      <a id="modalClienteBtnPdf" href="#" target="_blank" class="vta-det-btn">
        <i class="fa-solid fa-file-pdf"></i> Estado de Cuenta PDF
      </a>
      <a id="modalClienteBtnEditar" href="#" class="vta-det-btn">
        <i class="fa-solid fa-pen"></i> Editar Ficha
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

function mostrarDetalleCliente(c) {
  document.getElementById('modalClienteNombre').textContent = c.nombre;
  document.getElementById('modalClienteComercial').textContent = c.nombre_comercial || '—';
  document.getElementById('modalClienteTipo').innerHTML = c.tipo === 'credito'
    ? '<span style="color:#f59e0b"><i class="fa-solid fa-credit-card"></i> Crédito</span>'
    : '<span style="color:#10b981"><i class="fa-solid fa-money-bill-wave"></i> Contado</span>';
  document.getElementById('modalClienteDoc').textContent = c.dui || c.nit || c.documento || '—';
  document.getElementById('modalClienteNrc').textContent = c.nrc || '—';
  document.getElementById('modalClienteTel').textContent = c.telefono || '—';
  document.getElementById('modalClienteEmail').textContent = c.email || '—';
  document.getElementById('modalClienteGiro').textContent = c.giro || '—';
  document.getElementById('modalClienteDir').textContent = c.direccion || '—';
  document.getElementById('modalClienteDepto').textContent = c.departamento || '—';
  document.getElementById('modalClienteMun').textContent = c.municipio || '—';

  document.getElementById('modalClienteBtnFicha').href = `/clientes/${c.id}`;
  document.getElementById('modalClienteBtnPdf').href = `/clientes/${c.id}/estado-cuenta-pdf`;
  document.getElementById('modalClienteBtnEditar').href = `/clientes/${c.id}/editar`;

  abrirModalAnimado('modalDetalleCliente');
}

function cerrarDetalleCliente() {
  cerrarModalAnimado('modalDetalleCliente');
}
</script>
@endpush

@endsection
