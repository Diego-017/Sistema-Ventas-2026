@extends('layouts.main')
@section('title', 'Nueva Compra / Entrada de Inventario')

@section('content')
<style>
.compra-page { padding: 6px 0 24px; }
.compra-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 16px;
}
.compra-title { font-size: 1.5rem; font-weight: 800; margin: 0; color: #0f172a; }
.compra-sub { font-size: 0.85rem; color: #64748b; margin-top: 2px; }
html.dark-mode .compra-title, body.dark-mode .compra-title { color: #f8fafc; }

.compra-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  margin-bottom: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  overflow: hidden;
}
html.dark-mode .compra-card, body.dark-mode .compra-card {
  background: #1a1e29;
  border-color: #2c3244;
}

.compra-search-box { padding: 14px 18px; position: relative; }
.compra-search-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 10px;
}
.compra-search-wrap { position: relative; }
.compra-search-wrap i {
  position: absolute;
  left: 14px;
  top: 14px;
  color: #94a3b8;
}
.compra-search-input {
  width: 100%;
  height: 42px;
  padding-left: 40px;
  padding-right: 14px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 0.9rem;
  outline: none;
}
.compra-search-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
}
.compra-dropdown {
  position: absolute;
  top: 46px;
  left: 0;
  right: 0;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  max-height: 280px;
  overflow-y: auto;
  z-index: 999;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  display: none;
}
html.dark-mode .compra-dropdown, body.dark-mode .compra-dropdown {
  background: #151822;
  border-color: #2c3244;
}
.compra-drop-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 14px;
  border-bottom: 1px solid #f1f5f9;
  cursor: pointer;
}
html.dark-mode .compra-drop-item, body.dark-mode .compra-drop-item { border-color: #282d3c; }
.compra-drop-item:hover { background: #f8fafc; }
html.dark-mode .compra-drop-item:hover, body.dark-mode .compra-drop-item:hover { background: #202534; }

.compra-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
.compra-table thead th {
  background: #0f172a;
  color: #f8fafc;
  font-weight: 700;
  padding: 10px 8px;
  text-align: left;
  white-space: nowrap;
}
.compra-table tbody td {
  padding: 8px;
  border-bottom: 1px solid #e2e8f0;
  vertical-align: middle;
}
html.dark-mode .compra-table tbody td, body.dark-mode .compra-table tbody td {
  border-color: #282d3c;
  color: #f1f5f9;
}
.ct-input {
  height: 30px;
  padding: 2px 6px;
  font-size: 0.8rem;
  border: 1px solid #cbd5e1;
  border-radius: 5px;
  width: 100%;
}
html.dark-mode .ct-input, body.dark-mode .ct-input {
  background: #12141c;
  color: #ffffff;
  border-color: #334155;
}

.low-stock-chips {
  display: flex;
  justify-content: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 12px;
}
.low-stock-chip {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 8px 12px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: #f8fafc;
  font-size: 0.8rem;
  min-width: 240px;
}
html.dark-mode .low-stock-chip, body.dark-mode .low-stock-chip {
  background: #141822;
  border-color: #2c3244;
}

.compra-table-foot {
  padding: 10px 16px;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
  font-size: 0.82rem;
  color: #475569;
}
html.dark-mode .compra-table-foot, body.dark-mode .compra-table-foot {
  background: #151822;
  border-color: #2c3244;
  color: #94a3b8;
}

.compra-bottom-grid {
  display: grid;
  grid-template-columns: 1.25fr 1fr;
  gap: 18px;
  align-items: start;
}
@media (max-width: 1024px) { .compra-bottom-grid { grid-template-columns: 1fr; } }

.compra-card-pad { padding: 16px 18px; }
.compra-section-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 14px;
}
.compra-section-title {
  font-size: 0.98rem;
  font-weight: 800;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}
.compra-form-row3 {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 10px;
  margin-bottom: 12px;
}
.compra-form-row2 {
  display: grid;
  grid-template-columns: 1.3fr 1fr;
  gap: 10px;
  margin-bottom: 12px;
}
@media (max-width: 640px) {
  .compra-form-row3, .compra-form-row2 { grid-template-columns: 1fr; }
}
.compra-lbl {
  display: block;
  font-size: 0.78rem;
  font-weight: 700;
  color: #475569;
  margin-bottom: 4px;
}
html.dark-mode .compra-lbl, body.dark-mode .compra-lbl { color: #cbd5e1; }

.fiscal-boxes-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
  margin-bottom: 16px;
}
@media (max-width: 640px) { .fiscal-boxes-grid { grid-template-columns: repeat(2, 1fr); } }
.fiscal-box {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 8px 10px;
  background: #f8fafc;
}
html.dark-mode .fiscal-box, body.dark-mode .fiscal-box {
  background: #141822;
  border-color: #2c3244;
}
.fiscal-box small {
  display: block;
  font-size: 0.72rem;
  color: #64748b;
  font-weight: 700;
  margin-bottom: 3px;
}
.fiscal-box strong { font-size: 1rem; font-weight: 800; }

.compra-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-top: 1px solid #e2e8f0;
  margin-bottom: 12px;
}
html.dark-mode .compra-total-row, body.dark-mode .compra-total-row { border-color: #2c3244; }
</style>

<div class="compra-page">
  {{-- CABECERA --}}
  <div class="compra-header">
    <div>
      <h1 class="compra-title"><i class="fa-solid fa-cart-flatbed" style="color:#2563eb; margin-right:6px"></i> Nueva Compra / Entrada de Inventario</h1>
      <div class="compra-sub">Ingresa mercancía por presentación, calcula costo con IVA, ajusta margen de venta y asigna lote</div>
    </div>
    <div style="display:flex; gap:8px">
      <a href="{{ route('compras.index') }}" class="btn btn-dark" style="font-weight:700">
        <i class="fa-solid fa-arrow-left"></i> Volver
      </a>
    </div>
  </div>

  {{-- BUSCADOR DE PRODUCTOS (ANCHO COMPLETO - IMAGEN 4) --}}
  <div class="compra-card" style="overflow:visible">
    <div class="compra-search-box">
      <div class="compra-search-head">
        <span style="font-size:0.85rem; font-weight:800; color:#2563eb">
          <i class="fa-solid fa-barcode"></i> Buscar producto (Nombre, SKU o código de barras)
        </span>
        <div style="display:flex; gap:8px; flex-wrap:wrap">
          <button type="button" class="btn btn-sm" onclick="cargarTodosStockBajo()"
                  style="background:#fffbeb; border:1px solid #f59e0b; color:#b45309; font-weight:800">
            <i class="fa-solid fa-triangle-exclamation"></i> Cargar Stock Bajo ({{ $stockBajo->count() }})
          </button>
          <a href="{{ route('productos.crear') }}" class="btn btn-sm"
             style="background:#eff6ff; border:1px solid #93c5fd; color:#1d4ed8; font-weight:800">
            <i class="fa-solid fa-box-open"></i> Nuevo Producto
          </a>
        </div>
      </div>

      <div class="compra-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="searchProd" class="compra-search-input"
               placeholder="Buscar producto por nombre, SKU o código de barras para agregar a la entrada..."
               autocomplete="off" autofocus>
        <div id="searchResults" class="compra-dropdown"></div>
      </div>
    </div>

    {{-- TABLA DE ÍTEMS (COLUMNAS DE IMAGENES 1-4) --}}
    <div style="overflow-x:auto">
      <table class="compra-table" id="compraTable">
        <thead>
          <tr>
            <th style="min-width:170px">Producto</th>
            <th style="width:76px">Cantidad</th>
            <th style="width:105px">Presentación</th>
            <th style="width:88px">Costo</th>
            <th style="width:88px">Costo IVA</th>
            <th style="width:82px">Margen (%)</th>
            <th style="width:88px">P. Venta</th>
            <th style="width:92px; text-align:right">Subtotal</th>
            <th style="width:95px">Lote</th>
            <th style="width:120px">Vencimiento</th>
            <th style="width:55px; text-align:center">Acción</th>
          </tr>
        </thead>
        <tbody id="compraBody">
          <tr id="emptyRow">
            <td colspan="11" style="padding:26px 16px; text-align:center; color:#64748b">
              <div>Aún no hay productos en la entrada. Busca arriba o agrega con 1 clic los productos con menor existencia:</div>
              @if($stockBajo->count() > 0)
                <div class="low-stock-chips">
                  @foreach($stockBajo->take(3) as $sb)
                    <div class="low-stock-chip">
                      <div style="text-align:left">
                        <strong style="display:block">{{ $sb->nombre }}</strong>
                        <span style="font-size:0.74rem; color:#64748b">
                          Stock: <strong style="color:#ef4444">{{ $sb->stock }}</strong> · Costo: ${{ number_format($sb->precio_compra, 2) }}
                        </span>
                      </div>
                      <button type="button" class="btn btn-sm" style="color:#2563eb; font-weight:800; background:none; border:none"
                              onclick='addItem(@json($sb))'>
                        + Ingresar
                      </button>
                    </div>
                  @endforeach
                </div>
              @endif
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="compra-table-foot">
      Líneas: <strong id="lblLineas">0</strong> · Unidades totales a ingresar: <strong id="lblUnidades">0</strong>
    </div>
  </div>

  {{-- FORMULARIO INFERIOR EN 2 COLUMNAS (IMAGEN 4 + FUNCIONES DE IMAGENES 1-3) --}}
  <form id="compraForm" method="POST" action="{{ route('compras.guardar') }}">
    @csrf
    <input type="hidden" name="items" id="itemsInput">

    <div class="compra-bottom-grid">
      {{-- IZQUIERDA: DATOS DEL COMPROBANTE Y PROVEEDOR --}}
      <div class="compra-card compra-card-pad">
        <div class="compra-section-head">
          <h3 class="compra-section-title">
            <i class="fa-solid fa-truck-fast" style="color:#2563eb"></i> Datos del Comprobante y Proveedor
          </h3>
          <a href="{{ route('proveedores.crear') }}" style="font-size:0.8rem; font-weight:800; color:#2563eb; text-decoration:none">
            + Nuevo proveedor
          </a>
        </div>

        <div class="compra-form-row3">
          <div>
            <label class="compra-lbl">Concepto</label>
            <select name="concepto" id="conceptoSelect" class="form-control">
              <option value="COMPRA" selected>COMPRA</option>
              <option value="DEVOLUCION">DEVOLUCIÓN</option>
              <option value="AJUSTE">AJUSTE / ENTRADA</option>
            </select>
          </div>
          <div>
            <label class="compra-lbl">Tipo de Documento</label>
            <select name="tipo_documento" id="tipoDocSelect" class="form-control" onchange="recalcTotals()">
              <option value="Credito Fiscal" selected>Credito Fiscal</option>
              <option value="Sujeto Excluido">Sujeto Excluido</option>
              <option value="Remision">Remision</option>
            </select>
          </div>
          <div>
            <label class="compra-lbl">N.º Documento</label>
            <input type="text" name="numero_documento" class="form-control" placeholder="Ej. CCF-001 (opcional)">
          </div>
        </div>

        <div class="compra-form-row2">
          <div>
            <label class="compra-lbl">Proveedor</label>
            <input type="search" id="buscarProveedor" class="form-control" style="margin-bottom:6px; height:32px; font-size:0.8rem" placeholder="Buscar proveedor por nombre o NIT...">
            <select name="proveedor_id" id="proveedorSelect" class="form-control">
              <option value="">Compra directa / Sin proveedor fijo</option>
              @foreach($proveedores as $p)
                <option value="{{ $p->id }}">{{ $p->nit ? $p->nit . ' | ' : '' }}{{ $p->nombre }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="compra-lbl">Fecha Documento</label>
            <input type="date" name="fecha_documento" class="form-control" value="{{ now('America/El_Salvador')->toDateString() }}">
          </div>
        </div>

        <div class="compra-form-row2">
          <div>
            <label class="compra-lbl">Condición de Pago</label>
            <select name="condicion_pago" class="form-control">
              <option value="Contado" selected>Contado</option>
              <option value="A crédito">A crédito</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
          <div>
            <label class="compra-lbl">Notas / Referencia</label>
            <input type="text" name="notas" class="form-control" placeholder="Opcional...">
          </div>
        </div>

        <div style="padding:10px 12px; border-radius:8px; background:rgba(148,163,184,0.1); font-size:0.8rem; color:#64748b">
          @if($cajaAbierta)
            <i class="fa-solid fa-cash-register" style="color:#10b981; margin-right:6px"></i>
            Efectivo disponible en <strong>{{ $cajaAbierta->nombre }}</strong>:
            <strong style="color:#10b981">${{ number_format($cajaAbierta->balance_estimado, 2) }}</strong>
          @else
            <i class="fa-solid fa-circle-info" style="color:#f59e0b; margin-right:6px"></i>
            No hay caja abierta actualmente. La compra actualizará directamente el inventario.
          @endif
        </div>
      </div>

      {{-- DERECHA: RESUMEN FISCAL DE COMPRA --}}
      <div class="compra-card compra-card-pad">
        <div class="compra-section-head">
          <h3 class="compra-section-title">
            <i class="fa-solid fa-file-invoice-dollar" style="color:#2563eb"></i> Resumen Fiscal de Compra
          </h3>
          <span id="badgeConcepto" style="font-size:0.75rem; font-weight:800; color:#64748b">COMPRA</span>
        </div>

        <div class="fiscal-boxes-grid">
          <div class="fiscal-box">
            <small>Sumas</small>
            <strong id="lblSumas">$0.00</strong>
          </div>
          <div class="fiscal-box">
            <small>IVA (13%)</small>
            <strong id="lblIva">$0.00</strong>
          </div>
          <div class="fiscal-box">
            <small>Percepción ($)</small>
            <input type="number" name="percepcion" id="inputPercepcion" value="0.00" min="0" step="0.01"
                   class="ct-input" style="text-align:right; font-weight:700" oninput="recalcTotals()">
          </div>
          <div class="fiscal-box">
            <small>Retención ($)</small>
            <input type="number" name="retencion" id="inputRetencion" value="0.00" min="0" step="0.01"
                   class="ct-input" style="text-align:right; font-weight:700" oninput="recalcTotals()">
          </div>
        </div>

        <div class="compra-total-row">
          <span style="font-size:1rem; font-weight:800">TOTAL COMPRA:</span>
          <span id="lblTotal" style="font-size:1.6rem; font-weight:900; color:#2563eb">$0.00</span>
        </div>

        <button type="submit" id="btnGuardar" class="btn btn-primary btn-block"
                style="width:100%; height:44px; font-weight:800; font-size:0.95rem; display:flex; align-items:center; justify-content:center; gap:8px">
          <i class="fa-solid fa-circle-check"></i> Guardar Compra e Ingresar Stock
        </button>
      </div>
    </div>
  </form>
</div>

@push('scripts')
<script>
const cart = [];
const stockBajoData = @json($stockBajo);
const searchInput = document.getElementById('searchProd');
const dropdownBox = document.getElementById('searchResults');
let searchTimer = null;

document.getElementById('conceptoSelect').addEventListener('change', function() {
  document.getElementById('badgeConcepto').textContent = this.value;
});

document.getElementById('buscarProveedor').addEventListener('input', function() {
  const q = this.value.toLowerCase().trim();
  const sel = document.getElementById('proveedorSelect');
  let first = null;
  Array.from(sel.options).forEach(opt => {
    if (!opt.value) { opt.style.display = ''; return; }
    const match = !q || opt.textContent.toLowerCase().includes(q);
    opt.style.display = match ? '' : 'none';
    if (match && first === null) first = opt.value;
  });
  if (q && first !== null) sel.value = first;
});

searchInput.addEventListener('input', function() {
  clearTimeout(searchTimer);
  const term = this.value.trim();
  if (term.length < 2) {
    dropdownBox.innerHTML = '';
    dropdownBox.style.display = 'none';
    return;
  }
  searchTimer = setTimeout(() => doSearch(term), 250);
});

async function doSearch(term) {
  try {
    const res = await fetch(`{{ route('productos.buscar') }}?q=${encodeURIComponent(term)}`);
    const list = await res.json();
    if (!list.length) {
      dropdownBox.innerHTML = '<div style="padding:12px; color:#94a3b8; text-align:center">Sin resultados para "' + term + '"</div>';
      dropdownBox.style.display = 'block';
      return;
    }
    dropdownBox.innerHTML = list.map(p => `
      <div class="compra-drop-item" onclick='addItem(${JSON.stringify(p)})'>
        <div>
          <strong>${p.nombre}</strong>
          <div style="font-size:0.75rem; color:#64748b">SKU: ${p.sku || '—'} · Stock actual: ${p.stock}</div>
        </div>
        <strong style="color:#2563eb">Costo: $${parseFloat(p.precio_compra || 0).toFixed(2)}</strong>
      </div>
    `).join('');
    dropdownBox.style.display = 'block';
  } catch (e) {
    console.error(e);
  }
}

document.addEventListener('click', function(e) {
  if (!searchInput.contains(e.target) && !dropdownBox.contains(e.target)) {
    dropdownBox.style.display = 'none';
  }
});

function addItem(p) {
  dropdownBox.style.display = 'none';
  searchInput.value = '';

  const existing = cart.find(i => i.producto_id == p.id);
  if (existing) {
    existing.cantidad++;
    existing.subtotal = existing.cantidad * existing.costo;
    renderTable();
    return;
  }

  const costo = parseFloat(p.precio_compra || 0);
  const costoIva = +(costo * 1.13).toFixed(4);
  const pVenta = parseFloat(p.precio_venta || 0);
  const margen = costoIva > 0 && pVenta > 0 ? +(((pVenta - costoIva) / costoIva) * 100).toFixed(2) : 25;

  cart.push({
    producto_id: p.id,
    nombre: p.nombre,
    sku: p.sku || '—',
    cantidad: 1,
    presentacion: p.unidad || 'Unidad',
    costo: costo,
    costo_iva: costoIva,
    margen: margen,
    precio_venta: pVenta > 0 ? pVenta : +(costoIva * 1.25).toFixed(2),
    subtotal: costo,
    lote: '',
    vencimiento: ''
  });
  renderTable();
}

function cargarTodosStockBajo() {
  if (!stockBajoData.length) {
    alert('No hay productos con stock bajo en este momento.');
    return;
  }
  stockBajoData.forEach(p => addItem(p));
}

function removeItem(idx) {
  cart.splice(idx, 1);
  renderTable();
}

function updateRowCosto(idx, val) {
  const c = Math.max(0, parseFloat(val) || 0);
  const item = cart[idx];
  item.costo = c;
  item.costo_iva = +(c * 1.13).toFixed(4);
  item.precio_venta = +(item.costo_iva * (1 + (item.margen / 100))).toFixed(2);
  item.subtotal = +(item.cantidad * c).toFixed(2);
  renderTable();
}

function updateRowCostoIva(idx, val) {
  const ci = Math.max(0, parseFloat(val) || 0);
  const item = cart[idx];
  item.costo_iva = ci;
  item.costo = +(ci / 1.13).toFixed(4);
  item.precio_venta = +(ci * (1 + (item.margen / 100))).toFixed(2);
  item.subtotal = +(item.cantidad * item.costo).toFixed(2);
  renderTable();
}

function updateRowMargen(idx, val) {
  const m = parseFloat(val) || 0;
  const item = cart[idx];
  item.margen = m;
  item.precio_venta = +(item.costo_iva * (1 + (m / 100))).toFixed(2);
  renderTable();
}

function updateRowPVenta(idx, val) {
  const pv = Math.max(0, parseFloat(val) || 0);
  const item = cart[idx];
  item.precio_venta = pv;
  item.margen = item.costo_iva > 0 ? +(((pv - item.costo_iva) / item.costo_iva) * 100).toFixed(2) : 0;
  renderTable();
}

function updateRowField(idx, field, val) {
  if (field === 'cantidad') {
    cart[idx].cantidad = Math.max(1, parseInt(val) || 1);
    cart[idx].subtotal = +(cart[idx].cantidad * cart[idx].costo).toFixed(2);
    renderTable();
  } else {
    cart[idx][field] = val;
  }
}

function renderTable() {
  const tbody = document.getElementById('compraBody');
  if (!cart.length) {
    tbody.innerHTML = `
      <tr id="emptyRow">
        <td colspan="11" style="padding:26px 16px; text-align:center; color:#64748b">
          <div>Aún no hay productos en la entrada. Busca arriba o agrega con 1 clic productos con menor existencia.</div>
        </td>
      </tr>`;
    document.getElementById('lblLineas').textContent = '0';
    document.getElementById('lblUnidades').textContent = '0';
    recalcTotals();
    return;
  }

  let html = '';
  let unidades = 0;
  cart.forEach((it, idx) => {
    unidades += it.cantidad;
    html += `
      <tr>
        <td>
          <strong>${it.nombre}</strong>
          <div style="font-size:0.72rem; color:#64748b">SKU: ${it.sku}</div>
        </td>
        <td><input type="number" min="1" class="ct-input" value="${it.cantidad}" onchange="updateRowField(${idx}, 'cantidad', this.value)"></td>
        <td>
          <select class="ct-input" onchange="updateRowField(${idx}, 'presentacion', this.value)">
            ${['Unidad','Caja','Paquete','Docena','Fardo'].map(pr => `<option value="${pr}" ${it.presentacion === pr ? 'selected' : ''}>${pr}</option>`).join('')}
          </select>
        </td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${it.costo.toFixed(2)}" onchange="updateRowCosto(${idx}, this.value)"></td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${it.costo_iva.toFixed(2)}" onchange="updateRowCostoIva(${idx}, this.value)"></td>
        <td><input type="number" step="0.1" class="ct-input" value="${it.margen}" onchange="updateRowMargen(${idx}, this.value)"></td>
        <td><input type="number" step="0.01" min="0" class="ct-input" value="${it.precio_venta.toFixed(2)}" onchange="updateRowPVenta(${idx}, this.value)"></td>
        <td style="text-align:right; font-weight:800">$${it.subtotal.toFixed(2)}</td>
        <td><input type="text" class="ct-input" placeholder="Lote" value="${it.lote}" oninput="updateRowField(${idx}, 'lote', this.value)"></td>
        <td><input type="date" class="ct-input" value="${it.vencimiento}" onchange="updateRowField(${idx}, 'vencimiento', this.value)"></td>
        <td style="text-align:center">
          <button type="button" class="btn btn-sm btn-danger" style="padding:3px 7px" onclick="removeItem(${idx})">
            <i class="fa-solid fa-trash"></i>
          </button>
        </td>
      </tr>`;
  });

  tbody.innerHTML = html;
  document.getElementById('lblLineas').textContent = cart.length;
  document.getElementById('lblUnidades').textContent = unidades;
  recalcTotals();
}

function recalcTotals() {
  const sumas = cart.reduce((s, i) => s + i.subtotal, 0);
  const tipoDoc = document.getElementById('tipoDocSelect').value;
  const iva = tipoDoc === 'Credito Fiscal' ? +(sumas * 0.13).toFixed(2) : 0;
  const perc = Math.max(0, parseFloat(document.getElementById('inputPercepcion').value) || 0);
  const ret  = Math.max(0, parseFloat(document.getElementById('inputRetencion').value) || 0);
  const total = Math.max(0, sumas + iva + perc - ret);

  document.getElementById('lblSumas').textContent = '$' + sumas.toFixed(2);
  document.getElementById('lblIva').textContent   = '$' + iva.toFixed(2);
  document.getElementById('lblTotal').textContent = '$' + total.toFixed(2);
}

document.getElementById('compraForm').addEventListener('submit', function(e) {
  if (!cart.length) {
    e.preventDefault();
    alert('Agrega al menos un producto a la entrada de inventario.');
    return;
  }
  document.getElementById('itemsInput').value = JSON.stringify(cart);
  const btn = document.getElementById('btnGuardar');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando Compra...';
});
</script>
@endpush
@endsection
