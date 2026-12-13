@extends('layouts.main')
@section('title','Administrar Proveedores')
@section('content')

<style>
.prv-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .prv-filter-card, body.dark-mode .prv-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.prv-filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}
.prv-filter-lbl {
  display: block;
  font-size: 0.78rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .prv-filter-lbl, body.dark-mode .prv-filter-lbl { color: #cbd5e1; }

.prv-menu-wrap { position: relative; display: inline-block; }
.prv-menu-btn {
  background: #0284c7;
  color: #ffffff;
  border: none;
  border-radius: 6px;
  padding: 7px 18px;
  font-weight: 700;
  font-size: 0.84rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}
.prv-menu-btn:hover { background: #0369a1; }
.prv-menu-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  margin-top: 4px;
  min-width: 190px;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,23,42,0.18);
  z-index: 999;
  display: none;
  overflow: hidden;
}
html.dark-mode .prv-menu-dropdown, body.dark-mode .prv-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.prv-menu-item {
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
.prv-menu-item:hover { background: #f1f5f9; }
html.dark-mode .prv-menu-item, body.dark-mode .prv-menu-item { color: #f1f5f9; }
html.dark-mode .prv-menu-item:hover, body.dark-mode .prv-menu-item:hover { background: #242938; }

.prv-name { font-weight: 800; color: #0f172a; line-height: 1.25; }
html.dark-mode .prv-name, body.dark-mode .prv-name { color: #f1f5f9; }
.prv-sub { font-size: 0.74rem; color: #94a3b8; margin-top: 3px; }
.prv-doc { font-family: monospace; color: #334155; }
html.dark-mode .prv-doc, body.dark-mode .prv-doc { color: #cbd5e1; }
.prv-empty { text-align: center; padding: 2.5rem 1rem; color: #94a3b8; }
.prv-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-truck-field"></i> Proveedores
    </h1>
    <p class="page-sub" style="margin-top:4px">Directorio de proveedores, datos fiscales y última compra</p>
  </div>
  <div style="font-size:0.9rem; color:#64748b; align-self:center">
    <a href="{{ route('dashboard') }}" style="color:#0284c7; font-weight:700; text-decoration:none">Inicio</a>
    <span style="margin:0 6px">/</span>
    <span style="color:#0f172a; font-weight:700">Proveedores</span>
  </div>
</div>

{{-- PANEL SUPERIOR: DEPARTAMENTO / AGREGAR --}}
<div class="prv-filter-card">
  <form method="GET" action="{{ route('proveedores.index') }}" id="prvFilterForm">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    <div class="prv-filter-bar">
      <div style="min-width:230px">
        <label class="prv-filter-lbl">Departamento</label>
        <select name="departamento" class="form-control" onchange="this.form.submit()">
          <option value="">Todos</option>
          @foreach($departamentos as $depto)
            <option value="{{ $depto }}" {{ request('departamento') === $depto ? 'selected' : '' }}>{{ $depto }}</option>
          @endforeach
        </select>
      </div>

      <div style="display:flex; gap:8px; align-items:center">
        @if(request()->hasAny(['q','departamento']))
          <a href="{{ route('proveedores.index') }}" class="btn btn-secondary" title="Limpiar filtros">
            <i class="fa-solid fa-eraser"></i>
          </a>
        @endif
        <a href="{{ route('proveedores.crear') }}" class="btn btn-primary" style="font-weight:800; background:#0284c7; border:none">
          <i class="fa-solid fa-plus"></i> Agregar Proveedor
        </a>
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BARRA: MOSTRAR / BUSCAR --}}
    <div class="table-toolbar" style="padding:14px 18px; border-bottom:1px solid #e2e8f0">
      <form method="GET" action="{{ route('proveedores.index') }}" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; width:100%">
        <input type="hidden" name="departamento" value="{{ request('departamento') }}">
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
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Nombre, NIT/DUI, correo, teléfono..." class="form-control" style="width:290px">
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

    <table class="table" id="provTable" style="margin:0; width:100%; border-collapse:collapse">
      <thead>
        <tr>
          <th style="width:54px"><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">N {!! $sortIcon('id') !!}</a></th>
          <th><a href="{{ $sortUrl('nombre') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Nombre {!! $sortIcon('nombre') !!}</a></th>
          <th><a href="{{ $sortUrl('direccion') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Dirección {!! $sortIcon('direccion') !!}</a></th>
          <th><a href="{{ $sortUrl('email') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Correo {!! $sortIcon('email') !!}</a></th>
          <th><a href="{{ $sortUrl('telefono') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Teléfono {!! $sortIcon('telefono') !!}</a></th>
          <th><a href="{{ $sortUrl('documento') }}" style="color:inherit; text-decoration:none; white-space:nowrap">NIT / Dui {!! $sortIcon('documento') !!}</a></th>
          <th style="white-space:nowrap"><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">F. Creación {!! $sortIcon('created_at') !!}</a></th>
          <th style="white-space:nowrap"><a href="{{ $sortUrl('ultima_compra') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Ult. Compra {!! $sortIcon('ultima_compra') !!}</a></th>
          <th style="width:160px; text-align:right; white-space:nowrap">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($proveedores as $p)
        @php
          $numFila = ($proveedores->firstItem() ?? 1) + $loop->index;
          $doc     = $p->nit ?: ($p->dui ?: ($p->nrc ?: '—'));
          $ultima  = $p->ultima_compra ? \Illuminate\Support\Carbon::parse($p->ultima_compra)->format('d-m-Y') : '—';
        @endphp
        <tr>
          <td style="color:#94a3b8; font-weight:700">{{ $numFila }}</td>
          <td>
            <div class="prv-name">{{ $p->nombre }}</div>
            @if($p->razon_social && $p->razon_social !== $p->nombre)
              <div class="prv-sub">{{ $p->razon_social }}</div>
            @endif
            @if($p->aplica_percepcion || $p->aplica_retencion_renta)
              <div style="margin-top:3px">
                @if($p->aplica_percepcion)<span class="badge badge-info" style="font-size:.62rem">PERCEPCIÓN</span>@endif
                @if($p->aplica_retencion_renta)<span class="badge badge-warning" style="font-size:.62rem">RET. RENTA</span>@endif
              </div>
            @endif
          </td>
          <td style="font-size:0.86rem">{{ $p->direccion ?: '—' }}</td>
          <td style="font-size:0.85rem">{{ $p->email ?: '—' }}</td>
          <td style="white-space:nowrap">{{ $p->telefono ?: '—' }}</td>
          <td><span class="prv-doc">{{ $doc }}</span></td>
          <td style="white-space:nowrap">{{ optional($p->created_at)->format('d-m-Y') ?? '—' }}</td>
          <td style="white-space:nowrap">{{ $ultima }}</td>
          <td style="text-align:right; white-space:nowrap">
            <div class="prv-menu-wrap">
              <button type="button" class="prv-menu-btn" onclick="togglePrvMenu({{ $p->id }}, event)">
                Menu <i class="fa-solid fa-caret-down"></i>
              </button>
              <div id="prvMenu-{{ $p->id }}" class="prv-menu-dropdown">
                <a href="{{ route('proveedores.editar', $p->id) }}" class="prv-menu-item">
                  <i class="fa-solid fa-pen-to-square" style="width:16px"></i> Editar
                </a>
                <a href="{{ route('productos.index', ['proveedor_id' => $p->id]) }}" class="prv-menu-item">
                  <i class="fa-solid fa-boxes-stacked" style="width:16px"></i> Ver Productos
                </a>
                @if(session('user.rol') === 'admin')
                <a href="{{ route('proveedores.confirmar_eliminar', $p->id) }}" class="prv-menu-item" style="color:#dc2626">
                  <i class="fa-solid fa-trash" style="width:16px"></i> Eliminar
                </a>
                @endif
              </div>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="prv-empty">
            <i class="fa-solid fa-truck-field"></i>
            No hay proveedores registrados con los filtros seleccionados.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="table-footer">
      {{ $proveedores->links() }}
    </div>
  </div>
</div>

@push('scripts')
<script>
function closeAllPrvMenus() {
  document.querySelectorAll('.prv-menu-dropdown').forEach(d => d.style.display = 'none');
}
function togglePrvMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('prvMenu-' + id);
  if (!menu) return;
  const isOpen = menu.style.display === 'block';
  closeAllPrvMenus();
  if (isOpen) return;

  // Abrir hacia arriba si no hay espacio suficiente debajo del botón.
  menu.style.display = 'block';
  const need = menu.offsetHeight || 180;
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
document.addEventListener('click', closeAllPrvMenus);
</script>
@endpush

@endsection
