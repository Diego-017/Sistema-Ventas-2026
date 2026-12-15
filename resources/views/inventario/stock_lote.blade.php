@extends('layouts.main')
@section('title','Consultar Stock por Lote')
@section('content')

<style>
.slt-breadcrumb {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 8px;
  font-size: 0.92rem;
  color: #64748b;
  margin-bottom: 10px;
}
.slt-breadcrumb a { color: #0284c7; font-weight: 700; text-decoration: none; }
.slt-breadcrumb a:hover { text-decoration: underline; }
.slt-breadcrumb .sep { color: #94a3b8; }
.slt-breadcrumb .current { color: #0f172a; font-weight: 700; }
html.dark-mode .slt-breadcrumb .current, body.dark-mode .slt-breadcrumb .current { color: #f1f5f9; }

.slt-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  overflow: hidden;
  margin-bottom: 26px;
}
html.dark-mode .slt-card, body.dark-mode .slt-card {
  background: #1a1e29;
  border-color: #2c3244;
}

.slt-title-bar {
  background: #0284c7;
  color: #fff;
  padding: 11px 18px;
  font-size: 1rem;
  font-weight: 700;
  letter-spacing: .2px;
}

.slt-filter-area { padding: 20px 20px 18px; }
.slt-filter-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 18px;
}
@media (max-width: 1000px) { .slt-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 600px)  { .slt-filter-grid { grid-template-columns: 1fr; } }

.slt-lbl {
  display: block;
  font-size: 0.83rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 6px;
}
html.dark-mode .slt-lbl, body.dark-mode .slt-lbl { color: #e2e8f0; }

.slt-input {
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
.slt-input::placeholder { color: #94a3b8; }
.slt-input:focus {
  border-color: #0284c7;
  box-shadow: 0 0 0 3px rgba(2,132,199,.15);
}
html.dark-mode .slt-input, body.dark-mode .slt-input {
  background: #0f1420;
  border-color: #334155;
  color: #f1f5f9;
}

.slt-table { width: 100%; border-collapse: collapse; }
.slt-table thead th {
  background: #0284c7;
  color: #fff;
  padding: 10px 16px;
  font-size: 0.82rem;
  font-weight: 800;
  text-align: left;
  white-space: nowrap;
}
.slt-table thead th a { color: #fff; text-decoration: none; }
.slt-table thead th a:hover { text-decoration: underline; }
.slt-table tbody td {
  padding: 14px 16px;
  border-bottom: 1px solid #e2e8f0;
  font-size: 0.85rem;
  vertical-align: middle;
}
.slt-table tbody tr:last-child td { border-bottom: none; }
.slt-table tbody tr:hover td { background: rgba(2,132,199,.045); }
html.dark-mode .slt-table tbody td, body.dark-mode .slt-table tbody td { border-color: #2c3244; }

.slt-id {
  font-family: monospace;
  font-weight: 700;
  color: #475569;
  word-break: break-all;
  line-height: 1.45;
}
html.dark-mode .slt-id, body.dark-mode .slt-id { color: #94a3b8; }
.slt-name { font-weight: 600; color: #1e293b; }
html.dark-mode .slt-name, body.dark-mode .slt-name { color: #e2e8f0; }
.slt-muted { color: #64748b; }
.slt-exist { font-weight: 700; color: #0f172a; }
html.dark-mode .slt-exist, body.dark-mode .slt-exist { color: #f1f5f9; }
.slt-empty { text-align: center; padding: 2.5rem 1rem !important; color: #94a3b8; }
.slt-empty i { font-size: 2rem; opacity: 0.3; display: block; margin-bottom: 8px; }

.slt-mod-btn {
  background: #0284c7;
  color: #fff;
  border: none;
  border-radius: 4px;
  padding: 8px 18px;
  font-size: 0.84rem;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  transition: background .15s;
}
.slt-mod-btn:hover { background: #0369a1; }

/* Modal de edición */
.slt-modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(15,23,42,0.65);
  z-index: 10000;
  align-items: center;
  justify-content: center;
  padding: 16px;
}
.slt-modal-overlay.open { display: flex; }
.slt-modal {
  width: 100%;
  max-width: 480px;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 20px 45px rgba(15,23,42,.35);
}
html.dark-mode .slt-modal, body.dark-mode .slt-modal { background: #1a1e29; }
.slt-modal-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  padding: 13px 18px;
  background: #0284c7;
  color: #fff;
}
.slt-modal-head h3 { margin: 0; font-size: 1rem; font-weight: 800; }
.slt-modal-close {
  background: transparent;
  border: none;
  color: #fff;
  font-size: 1.5rem;
  line-height: 1;
  cursor: pointer;
  padding: 0 4px;
}
.slt-modal-body { padding: 18px; }
.slt-modal-product {
  margin: 0 0 14px;
  padding: 10px 12px;
  border-radius: 6px;
  background: #f1f5f9;
  font-size: 0.85rem;
  color: #334155;
}
html.dark-mode .slt-modal-product, body.dark-mode .slt-modal-product {
  background: #0f1420;
  color: #cbd5e1;
}
.slt-modal-product strong { color: #0f172a; }
html.dark-mode .slt-modal-product strong, body.dark-mode .slt-modal-product strong { color: #f1f5f9; }
.slt-field { margin-bottom: 13px; }
.slt-field label {
  display: block;
  font-size: 0.82rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 5px;
}
html.dark-mode .slt-field label, body.dark-mode .slt-field label { color: #e2e8f0; }
.slt-modal-foot {
  display: flex;
  justify-content: flex-end;
  gap: 9px;
  padding: 13px 18px;
  border-top: 1px solid #e2e8f0;
}
html.dark-mode .slt-modal-foot, body.dark-mode .slt-modal-foot { border-color: #2c3244; }
.slt-btn-cancel {
  background: #e2e8f0;
  color: #1e293b;
  border: none;
  border-radius: 4px;
  padding: 8px 16px;
  font-size: 0.85rem;
  font-weight: 700;
  cursor: pointer;
}
html.dark-mode .slt-btn-cancel, body.dark-mode .slt-btn-cancel { background: #334155; color: #f1f5f9; }
.slt-btn-save {
  background: #0284c7;
  color: #fff;
  border: none;
  border-radius: 4px;
  padding: 8px 18px;
  font-size: 0.85rem;
  font-weight: 700;
  cursor: pointer;
}
.slt-btn-save:hover { background: #0369a1; }
</style>

<div class="slt-breadcrumb">
  <a href="{{ route('dashboard') }}">Inicio</a>
  <span class="sep">/</span>
  <span class="current">Consultar Stock</span>
</div>

<div class="slt-card">
  <div class="slt-title-bar" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
    <span>Consultar Stock</span>
    <a href="{{ route('inventario.stock_lote.pdf', request()->query()) }}" target="_blank"
       style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.18);color:#fff;border:1px solid rgba(255,255,255,0.4);padding:5px 12px;border-radius:6px;font-size:0.82rem;font-weight:700;text-decoration:none">
      <i class="fa-solid fa-file-pdf"></i> Exportar PDF
    </a>
  </div>

  {{-- FILTROS --}}
  <form method="GET" action="{{ route('inventario.stock_lote') }}" class="slt-filter-area" id="sltForm">
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">

    <div class="slt-filter-grid">
      <div>
        <label class="slt-lbl">Buscar Producto</label>
        <input type="search" name="q" class="slt-input" value="{{ request('q') }}"
               placeholder="Ingrese nombre de producto">
      </div>

      <div>
        <label class="slt-lbl">Categoria</label>
        <select name="categoria_id" class="slt-input" onchange="this.form.submit()">
          <option value="">Todas Las Categoria</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat->id }}" {{ (string) request('categoria_id') === (string) $cat->id ? 'selected' : '' }}>
              {{ $cat->nombre }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="slt-lbl">Subcategoria</label>
        <select name="subcategoria_id" class="slt-input" onchange="this.form.submit()">
          <option value="">Seleccione una opcion</option>
          @foreach($subcategorias as $sub)
            <option value="{{ $sub->id }}" {{ (string) request('subcategoria_id') === (string) $sub->id ? 'selected' : '' }}>
              {{ $sub->nombre }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="slt-lbl">Sucursal</label>
        <select name="sucursal" class="slt-input" onchange="this.form.submit()"
                title="El inventario por lote es global (no maneja existencias por sucursal)">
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
    $curSort = $sort ?? 'id';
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
    <table class="slt-table" id="loteTable">
      <thead>
        <tr>
          <th style="width:210px"><a href="{{ $sortUrl('id') }}">Id {!! $sortIcon('id') !!}</a></th>
          <th><a href="{{ $sortUrl('nombre') }}">Nombre {!! $sortIcon('nombre') !!}</a></th>
          <th style="width:190px"><a href="{{ $sortUrl('categoria') }}">Categoria {!! $sortIcon('categoria') !!}</a></th>
          <th style="width:140px"><a href="{{ $sortUrl('costo') }}">Costo {!! $sortIcon('costo') !!}</a></th>
          <th style="width:120px"><a href="{{ $sortUrl('unidad') }}">Unidad {!! $sortIcon('unidad') !!}</a></th>
          <th style="width:150px"><a href="{{ $sortUrl('existencia') }}">Existencia {!! $sortIcon('existencia') !!}</a></th>
          <th style="width:140px; text-align:center">Acción <i class="fa-solid fa-sort" style="opacity:0.45; margin-left:5px"></i></th>
        </tr>
      </thead>
      <tbody>
        @forelse($lotes as $l)
        <tr>
          <td>
            <span class="slt-id" title="Lote #{{ $l->id }}">{{ $l->numero_lote ?: ('LOTE-' . str_pad((string) $l->id, 5, '0', STR_PAD_LEFT)) }}</span>
          </td>
          <td>
            <span class="slt-name">{{ mb_strtoupper($l->producto->nombre ?? 'PRODUCTO ELIMINADO', 'UTF-8') }}</span>
          </td>
          <td class="slt-muted">
            {{ $l->producto && $l->producto->categoria ? mb_strtoupper($l->producto->categoria->nombre, 'UTF-8') : '—' }}
          </td>
          <td>{{ $fmtCosto($l->costo_unitario) }}</td>
          <td class="slt-muted">{{ mb_strtoupper($l->producto->unidad ?? 'UNIDAD', 'UTF-8') }}</td>
          <td><span class="slt-exist">{{ $l->cantidad_actual }}</span></td>
          <td style="text-align:center">
            <button type="button" class="slt-mod-btn"
                    data-id="{{ $l->id }}"
                    data-lote="{{ $l->numero_lote ?: ('LOTE-' . str_pad((string) $l->id, 5, '0', STR_PAD_LEFT)) }}"
                    data-producto="{{ $l->producto->nombre ?? 'Producto eliminado' }}"
                    data-existencia="{{ $l->cantidad_actual }}"
                    data-costo="{{ number_format((float) $l->costo_unitario, 2, '.', '') }}"
                    data-vence="{{ $l->fecha_vencimiento ? \Illuminate\Support\Carbon::parse($l->fecha_vencimiento)->format('Y-m-d') : '' }}"
                    onclick="abrirModalLote(this)">
              Modificar
            </button>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="slt-empty">
            <i class="fa-solid fa-barcode"></i>
            No hay lotes con existencia que coincidan con los filtros seleccionados.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="table-footer">
    {{ $lotes->links() }}
  </div>
</div>

{{-- MODAL: MODIFICAR LOTE --}}
<div id="modalLote" class="slt-modal-overlay">
  <div class="slt-modal">
    <div class="slt-modal-head">
      <h3><i class="fa-solid fa-barcode" style="margin-right:6px"></i> Modificar Lote</h3>
      <button type="button" class="slt-modal-close" onclick="cerrarModalLote()">&times;</button>
    </div>

    <form method="POST" id="formLote" action="">
      @csrf
      @method('PATCH')

      <div class="slt-modal-body">
        <p class="slt-modal-product">
          <strong id="modalLoteProducto">—</strong><br>
          <span id="modalLoteCodigo" style="font-family:monospace">—</span>
        </p>

        <div class="slt-field">
          <label for="modalExistencia">Existencia del lote</label>
          <input type="number" name="cantidad_actual" id="modalExistencia" class="slt-input"
                 min="0" step="1" required>
        </div>

        <div class="slt-field">
          <label for="modalCosto">Costo Unitario</label>
          <input type="number" name="costo_unitario" id="modalCosto" class="slt-input"
                 min="0" step="0.01" required>
        </div>

        <div class="slt-field" style="margin-bottom:0">
          <label for="modalVence">Fecha de Vencimiento</label>
          <input type="date" name="fecha_vencimiento" id="modalVence" class="slt-input">
        </div>
      </div>

      <div class="slt-modal-foot">
        <button type="button" class="slt-btn-cancel" onclick="cerrarModalLote()">Cancelar</button>
        <button type="submit" class="slt-btn-save">Guardar cambios</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function abrirModalLote(btn) {
  const d = btn.dataset;
  document.getElementById('formLote').action = '{{ url('/inventario/stock-lote') }}/' + d.id;
  document.getElementById('modalLoteProducto').textContent = d.producto;
  document.getElementById('modalLoteCodigo').textContent = d.lote;
  document.getElementById('modalExistencia').value = d.existencia;
  document.getElementById('modalCosto').value = d.costo;
  document.getElementById('modalVence').value = d.vence || '';
  document.getElementById('modalLote').classList.add('open');
}

function cerrarModalLote() {
  document.getElementById('modalLote').classList.remove('open');
}

document.getElementById('modalLote').addEventListener('click', function (ev) {
  if (ev.target === this) cerrarModalLote();
});

document.addEventListener('keydown', function (ev) {
  if (ev.key === 'Escape') cerrarModalLote();
});
</script>
@endpush

@endsection
