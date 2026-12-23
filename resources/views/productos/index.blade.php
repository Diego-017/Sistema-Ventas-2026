@extends('layouts.main')
@section('title','Administrar Productos')
@section('content')

<style>
.prod-filter-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px 18px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .prod-filter-card, body.dark-mode .prod-filter-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.prod-filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}
.prod-filter-group { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.prod-filter-lbl {
  display: block;
  font-size: 0.8rem;
  font-weight: 800;
  color: #334155;
  margin-bottom: 5px;
}
html.dark-mode .prod-filter-lbl, body.dark-mode .prod-filter-lbl { color: #cbd5e1; }

.prod-tool-btn {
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
.prod-tool-btn:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
.prod-tool-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
.prod-tool-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }
.prod-tool-btn-icon { width: 34px; padding: 0; }
html.dark-mode .prod-tool-btn, body.dark-mode .prod-tool-btn { background: #1a1e29; border-color: #334155; color: #e2e8f0; }
html.dark-mode .prod-tool-btn:hover, body.dark-mode .prod-tool-btn:hover { background: #242938; border-color: #475569; color: #f1f5f9; }
html.dark-mode .prod-tool-btn-primary, body.dark-mode .prod-tool-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
html.dark-mode .prod-tool-btn-primary:hover, body.dark-mode .prod-tool-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }

.prod-table-toolbar { padding: 14px 18px; border-bottom: 1px solid #e2e8f0; }
html.dark-mode .prod-table-toolbar, body.dark-mode .prod-table-toolbar { border-color: #2c3244; }
.prod-toolbar-lbl { font-size: 0.85rem; color: #64748b; }
.prod-toolbar-lbl.strong { font-weight: 700; }
html.dark-mode .prod-toolbar-lbl, body.dark-mode .prod-toolbar-lbl { color: #94a3b8; }

.prod-sort-idle { opacity: 0.35; margin-left: 4px; }
.prod-sort-active { color: #0284c7; margin-left: 4px; }
html.dark-mode .prod-sort-active, body.dark-mode .prod-sort-active { color: #38bdf8; }

.prod-stock-bad { color: #dc2626; }
.prod-stock-low { color: #d97706; }
.prod-stock-ok { color: #10b981; }
html.dark-mode .prod-stock-bad, body.dark-mode .prod-stock-bad { color: #f87171; }
html.dark-mode .prod-stock-low, body.dark-mode .prod-stock-low { color: #fbbf24; }
html.dark-mode .prod-stock-ok, body.dark-mode .prod-stock-ok { color: #34d399; }

.prod-money { color: #10b981; }
html.dark-mode .prod-money, body.dark-mode .prod-money { color: #34d399; }

.prod-status-active {
  background: #0284c7;
  color: #ffffff;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: 6px;
}
.prod-status-inactive {
  background: #fef2f2;
  color: #dc2626;
  border: 1px solid #fecaca;
  font-weight: 800;
  padding: 4px 10px;
  border-radius: 6px;
}
html.dark-mode .prod-status-active, body.dark-mode .prod-status-active { background: #0284c7; color: #ffffff; }
html.dark-mode .prod-status-inactive, body.dark-mode .prod-status-inactive { background: #3b1a1a; border-color: #5b2525; color: #f87171; }

html.dark-mode #prodTable .badge-info, body.dark-mode #prodTable .badge-info { background: #0c4a6e; color: #bae6fd; }
html.dark-mode #prodTable .badge-warning, body.dark-mode #prodTable .badge-warning { background: #422006; color: #fde68a; }

.prod-menu-wrap { position: relative; display: inline-block; }
.prod-menu-btn {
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
.prod-menu-btn:hover { background: #0369a1; }
.prod-menu-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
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
html.dark-mode .prod-menu-dropdown, body.dark-mode .prod-menu-dropdown {
  background: #1a1e29;
  border-color: #334155;
}
.prod-menu-item {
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
.prod-menu-item:hover { background: #f1f5f9; }
.prod-menu-item.danger { color: #dc2626; }
.prod-menu-item.danger:hover { background: #fef2f2; color: #b91c1c; }
.prod-menu-item.success { color: #059669; }
.prod-menu-item.success:hover { background: #ecfdf5; color: #047857; }
html.dark-mode .prod-menu-item, body.dark-mode .prod-menu-item { color: #f1f5f9; }
html.dark-mode .prod-menu-item:hover, body.dark-mode .prod-menu-item:hover { background: #242938; }
html.dark-mode .prod-menu-dropdown .prod-menu-item, body.dark-mode .prod-menu-dropdown .prod-menu-item { color: #f1f5f9 !important; }
html.dark-mode .prod-menu-dropdown .prod-menu-item:hover, body.dark-mode .prod-menu-dropdown .prod-menu-item:hover { background: #242938; color: #ffffff !important; }
html.dark-mode .prod-menu-dropdown .prod-menu-item.danger, body.dark-mode .prod-menu-dropdown .prod-menu-item.danger { color: #f87171 !important; }
html.dark-mode .prod-menu-dropdown .prod-menu-item.danger:hover, body.dark-mode .prod-menu-dropdown .prod-menu-item.danger:hover { background: #3b1a1a; color: #fca5a5 !important; }
html.dark-mode .prod-menu-dropdown .prod-menu-item.success, body.dark-mode .prod-menu-dropdown .prod-menu-item.success { color: #34d399 !important; }
html.dark-mode .prod-menu-dropdown .prod-menu-item.success:hover, body.dark-mode .prod-menu-dropdown .prod-menu-item.success:hover { background: #0f2e24; color: #6ee7b7 !important; }

.prod-thumb {
  width: 46px;
  height: 46px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
  display: block;
}
.prod-ph {
  width: 46px;
  height: 46px;
  border-radius: 8px;
  background: #f1f5f9;
  color: #94a3b8;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.05rem;
}
html.dark-mode .prod-thumb, body.dark-mode .prod-thumb { border-color: #334155; }
html.dark-mode .prod-ph, body.dark-mode .prod-ph { background: #242938; }
.prod-name { font-weight: 800; color: #0f172a; line-height: 1.25; }
html.dark-mode .prod-name, body.dark-mode .prod-name { color: #f1f5f9; }
.prod-sub { font-size: 0.74rem; color: #94a3b8; margin-top: 3px; }
.prod-code { font-family: monospace; font-weight: 700; color: #334155; white-space: nowrap; }
html.dark-mode .prod-code, body.dark-mode .prod-code { color: #cbd5e1; }
.prod-empty {
  text-align: center;
  padding: 2.5rem 1rem;
  color: #94a3b8;
}
.prod-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-cart-shopping"></i> Productos
    </h1>
  </div>
</div>

{{-- PANEL SUPERIOR: PROVEEDOR / ESTADO / AGREGAR --}}
<div class="prod-filter-card">
  <form method="GET" action="{{ route('productos.index') }}" id="prodFilterForm">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    <input type="hidden" name="subcategoria_id" value="{{ request('subcategoria_id') }}">

    <div class="prod-filter-bar">
      <div class="prod-filter-group">
        <div style="min-width:250px">
          <label class="prod-filter-lbl">Proveedor</label>
          <select name="proveedor_id" class="form-control" onchange="this.form.submit()">
            <option value="">Todos los proveedores</option>
            @foreach($proveedores as $prov)
              <option value="{{ $prov->id }}" {{ (string)request('proveedor_id') === (string)$prov->id ? 'selected' : '' }}>
                {{ $prov->nombre }}
              </option>
            @endforeach
          </select>
        </div>
        <div style="min-width:170px">
          <label class="prod-filter-lbl">Estado</label>
          <select name="estado" class="form-control" onchange="this.form.submit()">
            <option value="">Todos</option>
            <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
        </div>
        <div style="min-width:180px">
          <label class="prod-filter-lbl">Categoría</label>
          <select name="categoria_id" class="form-control" onchange="this.form.submit()">
            <option value="">Todas</option>
            @foreach($categorias as $cat)
              <option value="{{ $cat->id }}" {{ (string)request('categoria_id') === (string)$cat->id ? 'selected' : '' }}>
                {{ $cat->nombre }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div style="display:flex; gap:8px; align-items:center">
        @if(request()->hasAny(['q','proveedor_id','estado','categoria_id','subcategoria_id']))
          <a href="{{ route('productos.index') }}" class="prod-tool-btn prod-tool-btn-icon" title="Limpiar filtros" aria-label="Limpiar filtros">
            <i class="fa-solid fa-eraser"></i>
          </a>
        @endif
        <a href="{{ route('productos.catalogo') }}" class="prod-tool-btn">
          <i class="fa-solid fa-images"></i> Catálogo
        </a>
        @if(session('user.rol') === 'admin' || session('user.rol') === 'vendedor')
        <a href="{{ route('productos.crear') }}" class="prod-tool-btn prod-tool-btn-primary">
          <i class="fa-solid fa-plus"></i> Agregar Producto
        </a>
        @endif
      </div>
    </div>
  </form>
</div>

<div class="card" style="border-radius:10px; overflow:visible;">
  <div class="card-body p-0">
    {{-- BARRA: MOSTRAR / BUSCAR --}}
    <div class="table-toolbar prod-table-toolbar">
      <form method="GET" action="{{ route('productos.index') }}" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; width:100%">
        <input type="hidden" name="proveedor_id" value="{{ request('proveedor_id') }}">
        <input type="hidden" name="estado" value="{{ request('estado') }}">
        <input type="hidden" name="categoria_id" value="{{ request('categoria_id') }}">
        <input type="hidden" name="subcategoria_id" value="{{ request('subcategoria_id') }}">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">

        <div style="display:flex; align-items:center; gap:8px">
          <span class="prod-toolbar-lbl">Mostrar:</span>
          <select name="per_page" class="form-control" style="width:auto; padding:6px 12px; font-weight:700" onchange="this.form.submit()">
            <option value="10"  {{ $perPage == 10  ? 'selected' : '' }}>10 registros</option>
            <option value="25"  {{ $perPage == 25  ? 'selected' : '' }}>25 registros</option>
            <option value="50"  {{ $perPage == 50  ? 'selected' : '' }}>50 registros</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 registros</option>
          </select>
        </div>

        <div style="display:flex; align-items:center; gap:8px">
          <span class="prod-toolbar-lbl strong">Buscar:</span>
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Código, nombre, proveedor..." class="form-control" style="width:260px">
          <button type="submit" class="prod-tool-btn prod-tool-btn-icon" title="Buscar" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>

    @php
      $curSort = $sort ?? 'created_at';
      $curDir  = $dir ?? 'desc';
      $sortUrl = function(string $col) use ($curSort, $curDir) {
          $nextDir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
          return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir]);
      };
      $sortIcon = function(string $col) use ($curSort, $curDir) {
          if ($curSort !== $col) return '<i class="fa-solid fa-sort prod-sort-idle"></i>';
          return $curDir === 'asc'
              ? '<i class="fa-solid fa-sort-up prod-sort-active"></i>'
              : '<i class="fa-solid fa-sort-down prod-sort-active"></i>';
      };
    @endphp

    <table class="table" id="prodTable" style="margin:0; width:100%; border-collapse:collapse">
        <thead>
          <tr>
            <th style="width:70px">Imagen</th>
            <th><a href="{{ $sortUrl('codigo_barras') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Código {!! $sortIcon('codigo_barras') !!}</a></th>
            <th><a href="{{ $sortUrl('nombre') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Nombre {!! $sortIcon('nombre') !!}</a></th>
            <th><a href="{{ $sortUrl('proveedor') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Proveedor {!! $sortIcon('proveedor') !!}</a></th>
            <th style="white-space:nowrap"><a href="{{ $sortUrl('created_at') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Creación {!! $sortIcon('created_at') !!}</a></th>
            <th style="white-space:nowrap"><a href="{{ $sortUrl('precio_venta') }}" style="color:inherit; text-decoration:none; white-space:nowrap">P. Sin IVA {!! $sortIcon('precio_venta') !!}</a></th>
            <th style="white-space:nowrap"><a href="{{ $sortUrl('precio_con_iva') }}" style="color:inherit; text-decoration:none; white-space:nowrap">P. Con IVA {!! $sortIcon('precio_con_iva') !!}</a></th>
            <th><a href="{{ $sortUrl('activo') }}" style="color:inherit; text-decoration:none; white-space:nowrap">Estado {!! $sortIcon('activo') !!}</a></th>
            <th style="text-align:right; white-space:nowrap">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($productos as $p)
          @php
            $stockCls = $p->stock <= 0 ? 'prod-stock-bad' : ($p->stock <= $p->stock_minimo ? 'prod-stock-low' : 'prod-stock-ok');
          @endphp
          <tr class="{{ $p->activo ? '' : 'row-inactive' }}">
            <td>
              @if($p->imagen)
                <img src="{{ asset('storage/'.$p->imagen) }}" alt="{{ $p->nombre }}" class="prod-thumb">
              @else
                <div class="prod-ph"><i class="fa-solid fa-basket-shopping"></i></div>
              @endif
            </td>
            <td>
              <span class="prod-code">{{ $p->codigo_barras ?: '—' }}</span>
            </td>
            <td>
              <div class="prod-name">{{ $p->nombre }}</div>
              <div class="prod-sub">
                <i class="fa-solid fa-cubes"></i> Stock:
                <strong class="{{ $stockCls }}">
                  {{ $p->stock }}
                </strong>
                {{ $p->unidad }} · Mín. {{ $p->stock_minimo }}
                @if($p->exento)<span class="badge badge-info" style="font-size:.6rem; margin-left:6px">EXENTO</span>@endif
                @if($p->es_combo)<span class="badge badge-warning" style="font-size:.6rem; margin-left:4px">COMBO</span>@endif
              </div>
            </td>
            <td style="font-size:0.86rem">{{ $p->proveedor->nombre ?? '—' }}</td>
            <td style="white-space:nowrap">{{ optional($p->created_at)->format('d-m-Y') ?? '—' }}</td>
            <td style="white-space:nowrap">${{ number_format($p->precio_venta, 2) }}</td>
            <td style="white-space:nowrap"><strong class="prod-money">${{ number_format($p->precio_con_iva, 2) }}</strong></td>
            <td>
              @if($p->activo)
                <span class="badge prod-status-active">Activo</span>
              @else
                <span class="badge prod-status-inactive">Inactivo</span>
              @endif
            </td>
            <td style="text-align:right; white-space:nowrap">
              <div class="prod-menu-wrap">
                <button type="button" class="prod-menu-btn" onclick="toggleProdMenu({{ $p->id }}, event)">
                  Menu <i class="fa-solid fa-caret-down"></i>
                </button>
                <div id="prodMenu-{{ $p->id }}" class="prod-menu-dropdown">
                  <a href="{{ route('productos.editar', $p->id) }}" class="prod-menu-item">
                    <i class="fa-solid fa-pen-to-square" style="width:16px"></i> Ver / Editar
                  </a>
                  <a href="{{ route('productos.catalogo', ['q' => $p->nombre]) }}" class="prod-menu-item">
                    <i class="fa-solid fa-images" style="width:16px"></i> Ver en Catálogo
                  </a>
                  @if(session('user.rol') === 'admin')
                    @if($p->activo)
                    <button type="button" class="prod-menu-item danger" onclick="delProd({{ $p->id }})">
                      <i class="fa-solid fa-trash" style="width:16px"></i> Eliminar
                    </button>
                    @else
                    <button type="button" class="prod-menu-item success" onclick="reactivarProd({{ $p->id }})">
                      <i class="fa-solid fa-rotate-left" style="width:16px"></i> Reactivar
                    </button>
                    @endif
                  @endif
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="prod-empty">
              <i class="fa-solid fa-box-open"></i>
              No hay productos registrados con los filtros seleccionados.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>

    <div class="table-footer">
      {{ $productos->links() }}
    </div>
  </div>
</div>

@push('scripts')
<script>
function closeAllProdMenus() {
  document.querySelectorAll('.prod-menu-dropdown').forEach(d => d.style.display = 'none');
}
function toggleProdMenu(id, ev) {
  if (ev) ev.stopPropagation();
  const menu = document.getElementById('prodMenu-' + id);
  if (!menu) return;
  const isOpen = menu.style.display === 'block';
  closeAllProdMenus();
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
document.addEventListener('click', closeAllProdMenus);

async function delProd(id) {
  if (!confirm('¿Eliminar este producto? Dejará de estar activo en el sistema.')) return;
  try {
    const r = await fetch(`/productos/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'Accept': 'application/json'
      }
    });
    const d = await r.json();
    if (d.ok) location.reload();
    else alert('No se pudo eliminar el producto.');
  } catch (e) {
    alert('Error al eliminar el producto.');
  }
}

async function reactivarProd(id) {
  if (!confirm('¿Reactivar este producto?')) return;
  try {
    const r = await fetch(`/productos/${id}/activar`, {
      method: 'PATCH',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'Accept': 'application/json'
      }
    });
    const d = await r.json();
    if (d.ok) location.reload();
    else alert('No se pudo reactivar el producto.');
  } catch (e) {
    alert('Error al reactivar el producto.');
  }
}
</script>
@endpush

@endsection
