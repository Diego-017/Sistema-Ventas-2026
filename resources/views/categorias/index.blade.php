@extends('layouts.main')
@section('title','Categorías de Productos')
@section('content')

<style>
.cgr-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cgr-filter-card, body.dark-mode .cgr-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.cgr-filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}
.cgr-filter-group { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.cgr-filter-lbl {
  display: block;
  font-size: 0.78rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .cgr-filter-lbl, body.dark-mode .cgr-filter-lbl { color: #cbd5e1; }

.cgr-menu-wrap { position: relative; display: inline-block; }
.cgr-menu-btn {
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
.cgr-menu-btn:hover { background: #0369a1; }
.cgr-menu-dropdown {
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
html.dark-mode .cgr-menu-dropdown, body.dark-mode .cgr-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.cgr-menu-item {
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
.cgr-menu-item:hover { background: #f1f5f9; }
html.dark-mode .cgr-menu-item, body.dark-mode .cgr-menu-item { color: #f1f5f9; }
html.dark-mode .cgr-menu-item:hover, body.dark-mode .cgr-menu-item:hover { background: #242938; }

.cgr-id { font-family: monospace; font-weight: 700; color: #64748b; }
html.dark-mode .cgr-id, body.dark-mode .cgr-id { color: #94a3b8; }
.cgr-name { font-weight: 800; color: #0f172a; line-height: 1.25; }
html.dark-mode .cgr-name, body.dark-mode .cgr-name { color: #f1f5f9; }
.cgr-sub { font-size: 0.74rem; color: #94a3b8; margin-top: 3px; }
.cgr-empty { text-align: center; padding: 2.5rem 1rem; color: #94a3b8; }
.cgr-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-tags"></i> Categorías de Productos
    </h1>
    <p class="page-sub" style="margin-top:4px">Familias y departamentos para clasificar tu inventario</p>
  </div>
  <div style="font-size:0.9rem; color:#64748b; align-self:center">
    <a href="{{ route('dashboard') }}" style="color:#0284c7; font-weight:700; text-decoration:none">Inicio</a>
    <span style="margin:0 6px">/</span>
    <span style="color:#0f172a; font-weight:700">Categorías de Productos</span>
  </div>
</div>

{{-- PANEL SUPERIOR: ESTADO / AGREGAR --}}
<div class="cgr-filter-card">
  <form method="GET" action="{{ route('categorias.index') }}" id="cgrFilterForm">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">

    <div class="cgr-filter-bar">
      <div class="cgr-filter-group">
        <div style="min-width:180px">
          <label class="cgr-filter-lbl">Estado</label>
          <select name="estado" class="form-control" onchange="this.form.submit()">
            <option value="">Todos</option>
            <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
        </div>
      </div>

      <div style="display:flex; gap:8px; align-items:center">
        @if(request()->hasAny(['q','estado']))
          <a href="{{ route('categorias.index') }}" class="btn btn-secondary" title="Limpiar filtros">
            <i class="fa-solid fa-eraser"></i>
          </a>
        @endif
        <a href="{{ route('categorias.crear') }}" class="btn btn-primary" style="font-weight:800; background:#0284c7; border:none">
          <i class="fa-solid fa-plus"></i> Agregar Categoría
        </a>
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BARRA: MOSTRAR / BUSCAR --}}
    <div class="table-toolbar" style="padding:14px 18px; border-bottom:1px solid #e2e8f0">
      <form method="GET" action="{{ route('categorias.index') }}" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; width:100%">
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
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Nombre, código o descripción..." class="form-control" style="width:280px">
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

    <table class="table" id="catTable" style="margin:0; width:100%; border-collapse:collapse">
      <thead>
        <tr>
          <th style="width:140px"><a href="{{ $sortUrl('id') }}" style="color:inherit; text-decoration:none; white-space:nowrap">ID {!! $sortIcon('id') !!}</a></th>
          <th><a href="{{ $sortUrl('nombre') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Nombre {!! $sortIcon('nombre') !!}</a></th>
          <th style="width:140px"><a href="{{ $sortUrl('activo') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Estado {!! $sortIcon('activo') !!}</a></th>
          <th style="width:180px; text-align:right; white-space:nowrap">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categorias as $c)
        <tr class="{{ $c->activo ? '' : 'row-inactive' }}">
          <td>
            <span class="cgr-id">{{ $c->id }}</span>
            @if($c->codigo)
              <div class="cgr-sub">Cód. {{ $c->codigo }}</div>
            @endif
          </td>
          <td>
            <div class="cgr-name">{{ $c->nombre }}</div>
            <div class="cgr-sub">
              <i class="fa-solid fa-box"></i> {{ $c->productos_count }} producto(s)
              <span style="margin:0 6px">·</span>
              <i class="fa-solid fa-folder-tree"></i> {{ $c->subcategorias_count }} subcategoría(s)
            </div>
          </td>
          <td>
            @if($c->activo)
              <span class="badge" style="background:#0284c7; color:#fff; font-weight:700; padding:4px 10px; border-radius:6px">Activo</span>
            @else
              <span class="badge badge-danger" style="font-weight:700; padding:4px 10px; border-radius:6px">Inactivo</span>
            @endif
          </td>
          <td style="text-align:right; white-space:nowrap">
            <div class="cgr-menu-wrap">
              <button type="button" class="cgr-menu-btn" onclick="toggleCgrMenu({{ $c->id }}, event)">
                Menu <i class="fa-solid fa-caret-down"></i>
              </button>
              <div id="cgrMenu-{{ $c->id }}" class="cgr-menu-dropdown">
                <a href="{{ route('categorias.editar', $c->id) }}" class="cgr-menu-item">
                  <i class="fa-solid fa-pen-to-square" style="width:16px"></i> Editar
                </a>
                <a href="{{ route('productos.index', ['categoria_id' => $c->id]) }}" class="cgr-menu-item">
                  <i class="fa-solid fa-boxes-stacked" style="width:16px"></i> Ver Productos
                </a>
                @if(session('user.rol') === 'admin')
                <a href="{{ route('categorias.confirmar_eliminar', $c->id) }}" class="cgr-menu-item" style="color:#dc2626">
                  <i class="fa-solid fa-trash" style="width:16px"></i> Eliminar
                </a>
                @endif
              </div>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="cgr-empty">
            <i class="fa-solid fa-tags"></i>
            No hay categorías registradas con los filtros seleccionados.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="table-footer">
      {{ $categorias->links() }}
    </div>
  </div>
</div>

@push('scripts')
<script>
function closeAllCgrMenus() {
  document.querySelectorAll('.cgr-menu-dropdown').forEach(d => d.style.display = 'none');
}
function toggleCgrMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('cgrMenu-' + id);
  if (!menu) return;
  const isOpen = menu.style.display === 'block';
  closeAllCgrMenus();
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
document.addEventListener('click', closeAllCgrMenus);
</script>
@endpush

@endsection
