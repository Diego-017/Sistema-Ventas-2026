@extends('layouts.main')
@section('title','Consultar Stock')
@section('content')

<style>
.csk-breadcrumb {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 8px;
  font-size: 0.92rem;
  color: #64748b;
  margin-bottom: 10px;
}
.csk-breadcrumb a { color: #0284c7; font-weight: 700; text-decoration: none; }
.csk-breadcrumb a:hover { text-decoration: underline; }
.csk-breadcrumb .sep { color: #94a3b8; }
.csk-breadcrumb .current { color: #0f172a; font-weight: 700; }
html.dark-mode .csk-breadcrumb .current, body.dark-mode .csk-breadcrumb .current { color: #f1f5f9; }

.csk-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  overflow: hidden;
  margin-bottom: 26px;
}
html.dark-mode .csk-card, body.dark-mode .csk-card {
  background: #1a1e29;
  border-color: #2c3244;
}

.csk-title-bar {
  background: #0284c7;
  color: #fff;
  padding: 11px 18px;
  font-size: 1rem;
  font-weight: 700;
  letter-spacing: .2px;
}

.csk-filter-area { padding: 20px 20px 18px; }
.csk-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 18px;
}
@media (max-width: 1000px) { .csk-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 600px)  { .csk-filter-grid { grid-template-columns: 1fr; } }

.csk-lbl {
  display: block;
  font-size: 0.83rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 6px;
  text-transform: none;
}
html.dark-mode .csk-lbl, body.dark-mode .csk-lbl { color: #e2e8f0; }

.csk-input {
  width: 100%;
  padding: 9px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 4px;
  font-size: 0.86rem;
  color: #0f172a;
  background: #fff;
  outline: none;
  font-family: inherit;
  transition: border-color .15s, box-shadow .15s;
}
.csk-input::placeholder { color: #94a3b8; }
.csk-input:focus {
  border-color: #0284c7;
  box-shadow: 0 0 0 3px rgba(2,132,199,.15);
}
html.dark-mode .csk-input, body.dark-mode .csk-input {
  background: #0f1420;
  border-color: #334155;
  color: #f1f5f9;
}

.csk-table { width: 100%; border-collapse: collapse; }
.csk-table thead th {
  background: #0284c7;
  color: #fff;
  padding: 10px 16px;
  font-size: 0.82rem;
  font-weight: 800;
  text-align: left;
  white-space: nowrap;
}
.csk-table thead th a { color: #fff; text-decoration: none; }
.csk-table thead th a:hover { text-decoration: underline; }
.csk-table tbody td {
  padding: 14px 16px;
  border-bottom: 1px solid #e2e8f0;
  font-size: 0.85rem;
  vertical-align: middle;
}
.csk-table tbody tr:last-child td { border-bottom: none; }
.csk-table tbody tr:hover td { background: rgba(2,132,199,.045); }
html.dark-mode .csk-table tbody td, body.dark-mode .csk-table tbody td { border-color: #2c3244; }

.csk-id {
  font-family: monospace;
  font-weight: 800;
  color: #0284c7;
  white-space: nowrap;
}
.csk-name { font-weight: 600; color: #1e293b; }
html.dark-mode .csk-name, body.dark-mode .csk-name { color: #e2e8f0; }
.csk-muted { color: #64748b; }
.csk-stock-zero { color: #dc2626; font-weight: 800; }
.csk-empty { text-align: center; padding: 2.5rem 1rem !important; color: #94a3b8; }
.csk-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }
</style>

<div class="csk-breadcrumb">
  <a href="{{ route('dashboard') }}">Inicio</a>
  <span class="sep">/</span>
  <span class="current">Consultar Stock</span>
</div>

<div class="csk-card">
  <div class="csk-title-bar" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
    <span>Consultar Stock</span>
    <a href="{{ route('inventario.stock.pdf', request()->query()) }}" target="_blank"
       style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.18);color:#fff;border:1px solid rgba(255,255,255,0.4);padding:5px 12px;border-radius:6px;font-size:0.82rem;font-weight:700;text-decoration:none">
      <i class="fa-solid fa-file-pdf"></i> Exportar PDF
    </a>
  </div>

  {{-- FILTROS --}}
  <form method="GET" action="{{ route('inventario.stock') }}" class="csk-filter-area" id="cskForm">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">

    <div class="csk-filter-grid">
      <div>
        <label class="csk-lbl">Buscar Producto</label>
        <input type="search" name="q" class="csk-input" value="{{ request('q') }}"
               placeholder="Ingrese nombre de producto">
      </div>

      <div>
        <label class="csk-lbl">Categoria</label>
        <select name="categoria_id" class="csk-input" onchange="this.form.submit()">
          <option value="">Todas Las Categoria</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat->id }}" {{ (string) request('categoria_id') === (string) $cat->id ? 'selected' : '' }}>
              {{ $cat->nombre }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="csk-lbl">Proveedor</label>
        <select name="proveedor_id" class="csk-input" onchange="this.form.submit()">
          <option value="">Seleccione una opcion</option>
          @foreach($proveedores as $prov)
            <option value="{{ $prov->id }}" {{ (string) request('proveedor_id') === (string) $prov->id ? 'selected' : '' }}>
              {{ $prov->nombre }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="csk-lbl">Sucursal</label>
        <select name="sucursal" class="csk-input" onchange="this.form.submit()"
                title="El inventario actual es global (no maneja existencias por sucursal)">
          <option value="">Todas</option>
          @foreach($sucursales as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <button type="submit" style="display:none">Buscar</button>
  </form>

  @php
    $curSort = $sort ?? 'nombre';
    $curDir  = $dir ?? 'asc';
    $sortUrl = function(string $col) use ($curSort, $curDir) {
        $nextDir = ($curSort === $col && $curDir === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir]);
    };
    $sortIcon = function(string $col) use ($curSort, $curDir) {
        if ($curSort !== $col) return '<i class="fa-solid fa-sort" style="opacity:0.45; margin-left:5px"></i>';
        return $curDir === 'asc'
            ? '<i class="fa-solid fa-sort-up" style="color:#ffffff; margin-left:5px"></i>'
            : '<i class="fa-solid fa-sort-down" style="color:#ffffff; margin-left:5px"></i>';
    };
    $fmtCosto = function ($valor) {
        $s = rtrim(rtrim(number_format((float) $valor, 4, '.', ','), '0'), '.');
        return '$' . ($s === '' ? '0' : $s);
    };
  @endphp

  <div style="overflow-x:auto">
    <table class="csk-table" id="stockTable">
      <thead>
        <tr>
          <th style="width:190px">Id</th>
          <th><a href="{{ $sortUrl('nombre') }}">Nombre {!! $sortIcon('nombre') !!}</a></th>
          <th style="width:190px"><a href="{{ $sortUrl('categoria') }}">Categoria {!! $sortIcon('categoria') !!}</a></th>
          <th style="width:140px"><a href="{{ $sortUrl('costo') }}">Costo {!! $sortIcon('costo') !!}</a></th>
          <th style="width:130px"><a href="{{ $sortUrl('unidad') }}">Unidad {!! $sortIcon('unidad') !!}</a></th>
          <th style="width:140px"><a href="{{ $sortUrl('existencia') }}">Existencia {!! $sortIcon('existencia') !!}</a></th>
        </tr>
      </thead>
      <tbody>
        @forelse($productos as $p)
        <tr>
          <td><span class="csk-id">{{ $p->sku ?: ($p->codigo_barras ?: $p->id) }}</span></td>
          <td><span class="csk-name">{{ mb_strtoupper($p->nombre, 'UTF-8') }}</span></td>
          <td class="csk-muted">{{ $p->categoria ? mb_strtoupper($p->categoria->nombre, 'UTF-8') : '—' }}</td>
          <td>{{ $fmtCosto($p->precio_compra) }}</td>
          <td class="csk-muted">{{ mb_strtoupper($p->unidad ?: 'unidad', 'UTF-8') }}</td>
          <td>
            <span class="{{ $p->stock <= 0 ? 'csk-stock-zero' : '' }}">{{ $p->stock }}</span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="csk-empty">
            <i class="fa-solid fa-box-open"></i>
            No hay productos que coincidan con los filtros seleccionados.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="table-footer">
    {{ $productos->links() }}
  </div>
</div>

@endsection
