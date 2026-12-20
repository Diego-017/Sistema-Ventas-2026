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
.csk-id-btn {
  font-family: monospace;
  font-size: 0.85rem;
  font-weight: 800;
  color: #0284c7;
  background: transparent;
  border: none;
  border-bottom: 1px dashed rgba(2,132,199,.55);
  padding: 1px 2px;
  cursor: pointer;
  transition: color .15s, background .15s, border-color .15s;
}
.csk-id-btn:hover {
  color: #0369a1;
  background: rgba(2,132,199,.10);
  border-bottom-color: #0369a1;
  border-radius: 3px;
}
.csk-id-btn:focus-visible {
  outline: 2px solid #0284c7;
  outline-offset: 2px;
  border-radius: 3px;
}
html.dark-mode .csk-id-btn, body.dark-mode .csk-id-btn { color: #38bdf8; border-bottom-color: rgba(56,189,248,.5); }
html.dark-mode .csk-id-btn:hover, body.dark-mode .csk-id-btn:hover { color: #7dd3fc; background: rgba(56,189,248,.12); border-bottom-color: #7dd3fc; }

/* ---------- Modal Detalle de Stock ---------- */
.csk-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 1400;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(15,23,42,.55);
  backdrop-filter: blur(2px);
}
.csk-modal-overlay.open { display: flex; }

.csk-modal {
  display: flex;
  flex-direction: column;
  width: 100%;
  max-width: 760px;
  max-height: calc(100vh - 40px);
  background: #ffffff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 24px 60px rgba(2,6,23,.35);
  animation: cskModalIn .18s ease-out;
}
@keyframes cskModalIn {
  from { opacity: 0; transform: translateY(10px) scale(.985); }
  to   { opacity: 1; transform: none; }
}

.csk-modal-head {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px 18px;
  border-bottom: 1px solid #e2e8f0;
  background: linear-gradient(180deg, #f8fafc, #ffffff);
}
.csk-modal-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 auto;
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: #e0f2fe;
  color: #0284c7;
  font-size: 16px;
}
.csk-modal-title { margin: 0; font-size: 1rem; font-weight: 800; color: #0f172a; }
.csk-modal-sub {
  margin: 2px 0 0;
  font-size: 0.8rem;
  font-weight: 600;
  color: #64748b;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.csk-modal-close {
  margin-left: auto;
  flex: 0 0 auto;
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 8px;
  background: #f1f5f9;
  color: #475569;
  font-size: 20px;
  line-height: 1;
  cursor: pointer;
  transition: background .15s, color .15s;
}
.csk-modal-close:hover { background: #e2e8f0; color: #0f172a; }

.csk-modal-body { padding: 18px; overflow-y: auto; }

.csk-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
.csk-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 9px;
  border: 1px solid #e2e8f0;
  border-radius: 99px;
  background: #f1f5f9;
  color: #475569;
  font-size: 0.72rem;
  font-weight: 700;
  line-height: 1.5;
}
.csk-chip.is-sku { font-family: monospace; background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
.csk-chip.is-ok { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
.csk-chip.is-warn { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }

.csk-stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
  margin-bottom: 18px;
}
@media (max-width: 640px) { .csk-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.csk-stat {
  padding: 10px 12px;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  background: #f8fafc;
}
.csk-stat-lbl {
  display: block;
  font-size: 0.66rem;
  font-weight: 800;
  letter-spacing: .4px;
  text-transform: uppercase;
  color: #64748b;
}
.csk-stat-val { display: block; margin-top: 2px; font-size: 1.05rem; font-weight: 900; color: #0f172a; }
.csk-stat-val.is-zero { color: #dc2626; }

.csk-sec { margin-bottom: 16px; }
.csk-sec:last-child { margin-bottom: 0; }
.csk-sec-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 0 0 8px;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: .5px;
  text-transform: uppercase;
  color: #475569;
}

.csk-mtable { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
.csk-mtable thead th {
  padding: 8px 12px;
  background: #f1f5f9;
  border-bottom: 1px solid #e2e8f0;
  color: #334155;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: .3px;
  text-transform: uppercase;
  text-align: left;
  white-space: nowrap;
}
.csk-mtable tbody td { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; color: #1e293b; }
.csk-mtable tbody tr:last-child td { border-bottom: none; }
.csk-mtable tbody tr:hover td { background: rgba(2,132,199,.04); }
.csk-mtable tfoot td {
  padding: 9px 12px;
  border-top: 2px solid #e2e8f0;
  background: #f8fafc;
  font-weight: 900;
  color: #0f172a;
}
.csk-mtable .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
.csk-mtable .muted { color: #64748b; }
.csk-mtable .mono { font-family: monospace; font-size: 0.78rem; }

.csk-lotes-wrap {
  max-height: 220px;
  overflow: auto;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
}
.csk-lotes-wrap .csk-mtable { min-width: 560px; }
.csk-lotes-wrap .csk-mtable thead th { position: sticky; top: 0; z-index: 1; }

.csk-empty-note {
  padding: 18px;
  border: 1px dashed #cbd5e1;
  border-radius: 10px;
  background: #f8fafc;
  color: #64748b;
  font-size: 0.82rem;
  text-align: center;
}

.csk-note {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  margin: 0 0 16px;
  padding: 8px 11px;
  border: 1px solid #fde68a;
  border-radius: 8px;
  background: #fffbeb;
  color: #92400e;
  font-size: 0.78rem;
  font-weight: 600;
  line-height: 1.45;
}
.csk-note i { margin-top: 1px; }

.csk-loading { padding: 34px 16px; text-align: center; color: #64748b; font-size: 0.85rem; }
.csk-loading i { margin-right: 6px; }

.csk-modal-foot {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 18px;
  border-top: 1px solid #e2e8f0;
  background: #f8fafc;
}
.csk-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  height: 36px;
  padding: 0 14px;
  border-radius: 8px;
  font-size: 0.82rem;
  font-weight: 700;
  text-decoration: none !important;
  cursor: pointer;
  transition: .15s;
}
.csk-btn-light { background: #ffffff; border: 1px solid #cbd5e1; color: #334155; }
.csk-btn-light:hover { background: #f1f5f9; }
.csk-btn-primary { margin-left: auto; background: #0284c7; border: 1px solid #0284c7; color: #ffffff; }
.csk-btn-primary:hover { background: #0369a1; border-color: #0369a1; }

html.dark-mode .csk-modal, body.dark-mode .csk-modal { background: #1a1e29; }
html.dark-mode .csk-modal-head, body.dark-mode .csk-modal-head {
  background: #1a1e29;
  border-color: #2c3244;
}
html.dark-mode .csk-modal-icon, body.dark-mode .csk-modal-icon { background: #0c2536; color: #38bdf8; }
html.dark-mode .csk-modal-title, body.dark-mode .csk-modal-title { color: #f1f5f9; }
html.dark-mode .csk-modal-sub, body.dark-mode .csk-modal-sub { color: #94a3b8; }
html.dark-mode .csk-modal-close, body.dark-mode .csk-modal-close { background: #242938; color: #cbd5e1; }
html.dark-mode .csk-modal-close:hover, body.dark-mode .csk-modal-close:hover { background: #2f3648; color: #ffffff; }
html.dark-mode .csk-chip, body.dark-mode .csk-chip { background: #242938; border-color: #384156; color: #cbd5e1; }
html.dark-mode .csk-chip.is-sku, body.dark-mode .csk-chip.is-sku { background: #0c2536; border-color: #1e4a68; color: #7dd3fc; }
html.dark-mode .csk-chip.is-ok, body.dark-mode .csk-chip.is-ok { background: #06281f; border-color: #14532d; color: #6ee7b7; }
html.dark-mode .csk-chip.is-warn, body.dark-mode .csk-chip.is-warn { background: #2a1114; border-color: #7f1d1d; color: #fca5a5; }
html.dark-mode .csk-stat, body.dark-mode .csk-stat { background: #141822; border-color: #2c3244; }
html.dark-mode .csk-stat-lbl, body.dark-mode .csk-stat-lbl { color: #94a3b8; }
html.dark-mode .csk-stat-val, body.dark-mode .csk-stat-val { color: #f1f5f9; }
html.dark-mode .csk-stat-val.is-zero, body.dark-mode .csk-stat-val.is-zero { color: #f87171; }
html.dark-mode .csk-sec-title, body.dark-mode .csk-sec-title { color: #cbd5e1; }
html.dark-mode .csk-mtable thead th, body.dark-mode .csk-mtable thead th {
  background: #242938;
  border-color: #384156;
  color: #cbd5e1;
}
html.dark-mode .csk-mtable tbody td, body.dark-mode .csk-mtable tbody td { color: #e2e8f0; border-color: #2a3040; }
html.dark-mode .csk-mtable tbody tr:hover td, body.dark-mode .csk-mtable tbody tr:hover td { background: rgba(56,189,248,.06); }
html.dark-mode .csk-mtable tfoot td, body.dark-mode .csk-mtable tfoot td {
  background: #141822;
  border-color: #384156;
  color: #f1f5f9;
}
html.dark-mode .csk-mtable .muted, body.dark-mode .csk-mtable .muted { color: #94a3b8; }
html.dark-mode .csk-lotes-wrap, body.dark-mode .csk-lotes-wrap { border-color: #384156; }
html.dark-mode .csk-empty-note, body.dark-mode .csk-empty-note {
  background: #141822;
  border-color: #384156;
  color: #94a3b8;
}
html.dark-mode .csk-note, body.dark-mode .csk-note {
  background: #2a1f0b;
  border-color: #78350f;
  color: #fcd34d;
}
html.dark-mode .csk-loading, body.dark-mode .csk-loading { color: #94a3b8; }
html.dark-mode .csk-modal-foot, body.dark-mode .csk-modal-foot { background: #141822; border-color: #2c3244; }
html.dark-mode .csk-btn-light, body.dark-mode .csk-btn-light { background: #242938; border-color: #384156; color: #cbd5e1; }
html.dark-mode .csk-btn-light:hover, body.dark-mode .csk-btn-light:hover { background: #2f3648; }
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
          <td>
            <button type="button" class="csk-id-btn"
                    data-detalle-url="{{ route('inventario.stock.detalle', $p->id) }}"
                    data-nombre="{{ $p->nombre }}"
                    onclick="abrirDetalleStock(this)"
                    title="Ver detalle de stock">{{ $p->sku ?: ($p->codigo_barras ?: $p->id) }}</button>
          </td>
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

{{-- MODAL: DETALLE DE STOCK --}}
<div class="csk-modal-overlay" id="cskModalDetalle" role="dialog" aria-modal="true" aria-labelledby="cskDetalleTitulo">
  <div class="csk-modal" role="document">
    <div class="csk-modal-head">
      <div class="csk-modal-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
      <div style="min-width:0">
        <h3 class="csk-modal-title" id="cskDetalleTitulo">Detalle de stock</h3>
        <p class="csk-modal-sub" id="cskDetalleProducto">Cargando…</p>
      </div>
      <button type="button" class="csk-modal-close" id="cskDetalleCerrarX" aria-label="Cerrar detalle">&times;</button>
    </div>

    <div class="csk-modal-body" id="cskDetalleBody">
      <div class="csk-loading"><i class="fa-solid fa-spinner fa-spin"></i> Cargando detalle…</div>
    </div>

    <div class="csk-modal-foot">
      @php $cskUser = request()->attributes->get('authUser') ?: \App\Models\Usuario::find(session('user_id')); @endphp
      @if($cskUser?->tienePermiso('inventario_ajustar'))
        <a href="#" id="cskDetalleVerLotes" class="csk-btn csk-btn-light" style="display:none">
          <i class="fa-solid fa-layer-group"></i> Ver lotes
        </a>
      @endif
      <button type="button" class="csk-btn csk-btn-primary" id="cskDetalleCerrar">Cerrar</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
  const overlay  = document.getElementById('cskModalDetalle');
  if (!overlay) return;

  const body     = document.getElementById('cskDetalleBody');
  const subtitle = document.getElementById('cskDetalleProducto');
  const btnX     = document.getElementById('cskDetalleCerrarX');
  const btnClose = document.getElementById('cskDetalleCerrar');
  const verLotes = document.getElementById('cskDetalleVerLotes');
  let lastFocus  = null;
  let controller = null;

  const money = n => '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const qty   = n => {
    const v = Number(n || 0);
    return Number.isInteger(v) ? String(v) : v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  };

  function el(tag, cls, text) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text !== undefined && text !== null) node.textContent = text;
    return node;
  }

  function chip(text, cls) {
    return el('span', 'csk-chip' + (cls ? ' ' + cls : ''), text);
  }

  function stat(label, value, zero) {
    const box = el('div', 'csk-stat');
    box.appendChild(el('span', 'csk-stat-lbl', label));
    box.appendChild(el('span', 'csk-stat-val' + (zero ? ' is-zero' : ''), value));
    return box;
  }

  function table(headers, rows, foot) {
    const table = el('table', 'csk-mtable');
    const thead = el('thead');
    const trh = el('tr');
    headers.forEach(h => {
      const th = el('th', h.num ? 'num' : '', h.label);
      trh.appendChild(th);
    });
    thead.appendChild(trh);
    table.appendChild(thead);

    const tbody = el('tbody');
    rows.forEach(cells => {
      const tr = el('tr');
      cells.forEach(c => {
        const td = el('td', (c && c.cls) || '', c && c.text !== undefined ? c.text : c);
        tr.appendChild(td);
      });
      tbody.appendChild(tr);
    });
    table.appendChild(tbody);

    if (foot) {
      const tfoot = el('tfoot');
      const trf = el('tr');
      foot.forEach(c => {
        const td = el('td', (c && c.cls) || '', c && c.text !== undefined ? c.text : c);
        trf.appendChild(td);
      });
      tfoot.appendChild(trf);
      table.appendChild(tfoot);
    }

    return table;
  }

  function render(d) {
    body.textContent = '';
    subtitle.textContent = d.nombre || 'Producto';
    subtitle.title = d.nombre || '';

    // Chips de identificación
    const chips = el('div', 'csk-chips');
    if (d.sku) chips.appendChild(chip('SKU: ' + d.sku, 'is-sku'));
    if (d.codigo_barras && d.codigo_barras !== d.sku) chips.appendChild(chip('Código: ' + d.codigo_barras));
    if (d.categoria) chips.appendChild(chip('Categoría: ' + d.categoria));
    if (d.subcategoria) chips.appendChild(chip('Subcategoría: ' + d.subcategoria));
    if (d.proveedor) chips.appendChild(chip('Proveedor: ' + d.proveedor));
    chips.appendChild(chip('Unidad: ' + d.unidad));
    chips.appendChild(d.exento ? chip('Exento de IVA', 'is-ok') : chip('Gravado'));
    if (Number(d.stock) <= 0) {
      chips.appendChild(chip('Sin existencia', 'is-warn'));
    } else if (Number(d.stock) <= Number(d.stock_minimo)) {
      chips.appendChild(chip('Bajo stock mínimo (' + qty(d.stock_minimo) + ')', 'is-warn'));
    }
    body.appendChild(chips);

    // Indicadores
    const stats = el('div', 'csk-stats');
    stats.appendChild(stat('Existencia total', qty(d.stock), Number(d.stock) <= 0));
    stats.appendChild(stat('En lotes', qty(d.total_lotes)));
    stats.appendChild(stat('Costo', money(d.precio_compra)));
    stats.appendChild(stat('Precio venta', money(d.precio_venta)));
    body.appendChild(stats);

    if (Math.abs(Number(d.stock) - Number(d.total_lotes)) > 0.009) {
      const note = el('div', 'csk-note');
      const icon = el('i', 'fa-solid fa-circle-info');
      note.appendChild(icon);
      note.appendChild(el('span', '', 'Los lotes suman ' + qty(d.total_lotes) + ' y la existencia global del producto es ' + qty(d.stock) + '.'));
      body.appendChild(note);
    }

    // Existencia por sucursal / bodega
    const secBodegas = el('div', 'csk-sec');
    const titleBodegas = el('h4', 'csk-sec-title');
    titleBodegas.appendChild(el('span', '', 'Existencia por sucursal'));
    titleBodegas.appendChild(el('span', '', (d.bodegas || []).length + ' bodega(s)'));
    secBodegas.appendChild(titleBodegas);

    if (d.bodegas && d.bodegas.length) {
      secBodegas.appendChild(table(
        [
          { label: 'Sucursal / Bodega' },
          { label: 'Lotes', num: true },
          { label: 'Existencia', num: true }
        ],
        d.bodegas.map(b => [
          { text: b.bodega },
          { text: qty(b.lotes), cls: 'num muted' },
          { text: qty(b.existencia), cls: 'num' }
        ]),
        [
          { text: 'Total' },
          { text: qty(d.bodegas.reduce((s, b) => s + Number(b.lotes || 0), 0)), cls: 'num muted' },
          { text: qty(d.total_lotes), cls: 'num' }
        ]
      ));
    } else {
      secBodegas.appendChild(el('div', 'csk-empty-note', 'Este producto aún no tiene lotes registrados. La existencia mostrada es la del inventario global.'));
    }
    body.appendChild(secBodegas);

    // Lotes registrados
    if (d.lotes && d.lotes.length) {
      const secLotes = el('div', 'csk-sec');
      const titleLotes = el('h4', 'csk-sec-title');
      titleLotes.appendChild(el('span', '', 'Lotes registrados'));
      titleLotes.appendChild(el('span', '', d.lotes.length + ' lote(s)'));
      secLotes.appendChild(titleLotes);

      const wrap = el('div', 'csk-lotes-wrap');
      wrap.appendChild(table(
        [
          { label: 'Lote' },
          { label: 'Bodega' },
          { label: 'Inicial', num: true },
          { label: 'Existencia', num: true },
          { label: 'Costo', num: true },
          { label: 'Vence' }
        ],
        d.lotes.map(l => [
          { text: l.numero || '—', cls: 'mono' },
          { text: l.bodega },
          { text: qty(l.inicial), cls: 'num muted' },
          { text: qty(l.existencia), cls: 'num' + (Number(l.existencia) <= 0 ? ' muted' : '') },
          { text: money(l.costo), cls: 'num muted' },
          { text: l.vence || '—', cls: 'muted' }
        ])
      ));
      secLotes.appendChild(wrap);
      body.appendChild(secLotes);
    }

    if (verLotes && d.sku) {
      verLotes.href = @json(route('inventario.stock_lote')) + '?q=' + encodeURIComponent(d.sku);
      verLotes.style.display = '';
    }
  }

  function abrir(url, nombre) {
    lastFocus = document.activeElement;
    subtitle.textContent = nombre || 'Cargando…';
    body.innerHTML = '<div class="csk-loading"><i class="fa-solid fa-spinner fa-spin"></i> Cargando detalle…</div>';
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    btnX.focus();

    if (controller) controller.abort();
    controller = new AbortController();

    fetch(url, {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      signal: controller.signal
    })
      .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
      })
      .then(render)
      .catch(err => {
        if (err.name === 'AbortError') return;
        body.textContent = '';
        body.appendChild(el('div', 'csk-empty-note', 'No se pudo cargar el detalle del producto. Intenta de nuevo.'));
      });
  }

  function cerrar() {
    if (!overlay.classList.contains('open')) return;
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    if (controller) { controller.abort(); controller = null; }
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  window.abrirDetalleStock = function (btn) {
    if (!btn) return;
    abrir(btn.dataset.detalleUrl, btn.dataset.nombre);
  };

  btnX.addEventListener('click', cerrar);
  btnClose.addEventListener('click', cerrar);
  overlay.addEventListener('mousedown', function (e) {
    if (e.target === overlay) cerrar();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('open')) {
      e.preventDefault();
      cerrar();
    }
  });
})();
</script>
@endpush
