@extends('layouts.main')
@section('title', 'Agregar Carga de Inventario')

@section('content')
@php
  $ivaPct = (float) \App\Models\Configuracion::get('iva', 13);
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
@endphp
<style>
.cf-wrap { max-width: 1600px; margin: 0 auto; }
.cf-top { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:16px; flex-wrap:wrap; }
.cf-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.88rem; color:#64748b; }
.cf-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.cf-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .cf-breadcrumb .cur, body.dark-mode .cf-breadcrumb .cur { color:#f1f5f9; }
.cf-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 1px 3px rgba(15,23,42,.05); }
html.dark-mode .cf-card, body.dark-mode .cf-card { background:#1a1e29; border-color:#2c3244; }
.cf-card-head { padding:16px 20px; border-bottom:1px solid #eef2f7; }
html.dark-mode .cf-card-head, body.dark-mode .cf-card-head { border-bottom-color:#2c3244; }
.cf-card-head h2 { margin:0; font-size:1.3rem; font-weight:800; color:#0f172a; }
html.dark-mode .cf-card-head h2, body.dark-mode .cf-card-head h2 { color:#f1f5f9; }
.cf-card-body { padding:20px; }
.cf-grid { display:grid; grid-template-columns: minmax(0,1.4fr) minmax(260px,.5fr) minmax(260px,.5fr); gap:16px; align-items:end; }
@media (max-width: 1100px) { .cf-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 700px) { .cf-grid { grid-template-columns: 1fr; } }
.cf-field label { display:block; font-size:.8rem; font-weight:800; color:#334155; margin-bottom:6px; }
html.dark-mode .cf-field label, body.dark-mode .cf-field label { color:#cbd5e1; }
.cf-req { color:#ef4444; }
.cf-input, .cf-select { width:100%; height:42px; border:1px solid #d7dde7; border-radius:8px; padding:0 12px; font-size:.88rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; }
.cf-input:focus, .cf-select:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .cf-input, html.dark-mode .cf-select, body.dark-mode .cf-input, body.dark-mode .cf-select { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.cf-input[readonly] { background:#f8fafc; color:#334155; font-weight:800; }
html.dark-mode .cf-input[readonly], body.dark-mode .cf-input[readonly] { background:#151a25; color:#e2e8f0; }
.cf-total-box { position:relative; }
.cf-total-box .cf-prefix { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#64748b; font-weight:700; font-size:.86rem; }
.cf-total-box .cf-input { padding-left:42px; text-align:right; font-size:1rem; }
.cf-search-wrap { margin-top:20px; }
.cf-search-row { display:flex; gap:10px; align-items:stretch; }
.cf-search-row .cf-input { flex:1; }
.cf-btn { display:inline-flex; align-items:center; gap:8px; border:none; border-radius:8px; padding:10px 16px; font-weight:800; font-size:.84rem; cursor:pointer; text-decoration:none; white-space:nowrap; font-family:inherit; }
.cf-btn-primary { background:#0284c7; color:#fff; }
.cf-btn-primary:hover { background:#0369a1; }
.cf-btn-success { background:#059669; color:#fff; }
.cf-btn-success:hover { background:#047857; }
.cf-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; }
.cf-btn-ghost:hover { background:#f8fafc; }
html.dark-mode .cf-btn-ghost, body.dark-mode .cf-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
.cf-results { position:relative; }
.cf-results-list { position:absolute; top:100%; left:0; right:0; z-index:50; background:#fff; border:1px solid #dbe3ee; border-radius:10px; box-shadow:0 12px 28px rgba(15,23,42,.16); margin-top:4px; max-height:320px; overflow-y:auto; display:none; }
html.dark-mode .cf-results-list, body.dark-mode .cf-results-list { background:#1a1e29; border-color:#3a4258; }
.cf-result-item { padding:10px 14px; cursor:pointer; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; gap:12px; }
.cf-result-item:hover { background:#f0f9ff; }
html.dark-mode .cf-result-item, body.dark-mode .cf-result-item { border-bottom-color:#2c3244; }
html.dark-mode .cf-result-item:hover, body.dark-mode .cf-result-item:hover { background:#172b47; }
.cf-result-item:last-child { border-bottom:none; }
.cf-result-name { font-weight:700; color:#0f172a; font-size:.86rem; }
html.dark-mode .cf-result-name, body.dark-mode .cf-result-name { color:#f1f5f9; }
.cf-result-meta { font-size:.74rem; color:#64748b; margin-top:2px; }
.cf-result-stock { font-size:.76rem; font-weight:800; color:#059669; white-space:nowrap; }
.cf-result-stock.low { color:#dc2626; }

.cf-table-wrap { overflow-x:auto; margin-top:18px; border:1px solid #e5e9f2; border-radius:10px; }
html.dark-mode .cf-table-wrap, body.dark-mode .cf-table-wrap { border-color:#2c3244; }
.cf-table { width:100%; border-collapse:collapse; font-size:.82rem; min-width:1280px; }
.cf-table th { background:#f8fafc; color:#475569; font-size:.7rem; font-weight:800; text-transform:uppercase; letter-spacing:.04em; padding:11px 10px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .cf-table th, body.dark-mode .cf-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.cf-table td { padding:10px 10px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
html.dark-mode .cf-table td, body.dark-mode .cf-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.cf-table tbody tr:last-child td { border-bottom:none; }
.cf-table .inp { width:100%; min-width:72px; height:36px; border:1px solid #d7dde7; border-radius:7px; padding:0 8px; font-size:.82rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; }
.cf-table .inp:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.08); }
html.dark-mode .cf-table .inp, body.dark-mode .cf-table .inp { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.cf-table .inp-num { text-align:right; }
.cf-table .inp-center { text-align:center; }
.cf-del { border:1px solid #fecaca; background:#fef2f2; color:#dc2626; width:34px; height:34px; border-radius:8px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; }
.cf-del:hover { background:#fee2e2; }
html.dark-mode .cf-del, body.dark-mode .cf-del { background:#3b1a1a; border-color:#7f1d1d; color:#fca5a5; }
.cf-empty { padding:34px 16px; text-align:center; color:#94a3b8; }
.cf-footer { padding:16px 20px; border-top:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .cf-footer, body.dark-mode .cf-footer { border-top-color:#2c3244; }
.cf-note { font-size:.78rem; color:#64748b; }
.cf-summary { display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
.cf-total-label { font-size:.88rem; font-weight:800; color:#334155; }
html.dark-mode .cf-total-label, body.dark-mode .cf-total-label { color:#cbd5e1; }
.cf-total-val { font-size:1.35rem; font-weight:900; color:#0284c7; }
.cf-error { display:none; margin-top:14px; padding:10px 12px; border-radius:8px; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; font-size:.82rem; font-weight:600; }
html.dark-mode .cf-error, body.dark-mode .cf-error { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }
</style>

<div class="cf-wrap">
  <div class="cf-top">
    <div>
      <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0; display:flex; align-items:center; gap:10px;">
        <i class="fa-solid fa-boxes-packing"></i> Agregar Carga de Inventario
      </h1>
      <p style="margin:5px 0 0; color:#64748b; font-size:.9rem;">Ingresa productos al inventario. El stock se actualizará automáticamente al guardar.</p>
    </div>
    <div class="cf-breadcrumb">
      <a href="{{ route('dashboard') }}">Inicio</a>
      <span>/</span>
      <a href="{{ route('inventario.cargas.index') }}">Cargas de inventario</a>
      <span>/</span>
      <span class="cur">Agregar</span>
    </div>
  </div>

  <form id="formCarga" novalidate>
    @csrf
    <div class="cf-card">
      <div class="cf-card-head">
        <h2>Datos de la carga</h2>
      </div>
      <div class="cf-card-body">
        <div class="cf-grid">
          <div class="cf-field">
            <label for="cConcepto">Concepto <span class="cf-req">*</span></label>
            <input type="text" id="cConcepto" class="cf-input" maxlength="150" value="CARGA DE INVENTARIO" placeholder="Ej: CARGA DE INVENTARIO">
          </div>
          <div class="cf-field">
            <label for="cTipo">Tipo <span class="cf-req">*</span></label>
            <select id="cTipo" class="cf-select">
              @foreach($tipos as $valor => $label)
                <option value="{{ $valor }}">{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="cf-field">
            <label for="cTotal">Total</label>
            <div class="cf-total-box">
              <span class="cf-prefix">{{ $simbolo }}</span>
              <input type="text" id="cTotal" class="cf-input" value="0.00" readonly>
            </div>
          </div>
        </div>

        <div class="cf-grid" style="margin-top:16px; grid-template-columns: minmax(260px,.7fr) minmax(0,1.3fr);">
          <div class="cf-field">
            <label for="cSucursal">Sucursal</label>
            <select id="cSucursal" class="cf-select">
              <option value="">Seleccionar sucursal...</option>
              @foreach($sucursales as $suc)
                <option value="{{ $suc }}" {{ $suc === 'Sucursal Central' ? 'selected' : '' }}>{{ $suc }}</option>
              @endforeach
            </select>
          </div>
          <div class="cf-field cf-search-wrap" style="margin-top:0;">
            <label for="buscarProducto">Buscar producto</label>
            <div class="cf-results">
              <div class="cf-search-row">
                <input type="text" id="buscarProducto" class="cf-input" placeholder="Escribe nombre, SKU o código de barras..." autocomplete="off">
                <button type="button" class="cf-btn cf-btn-ghost" id="btnLimpiarBusqueda" title="Limpiar"><i class="fa-solid fa-xmark"></i></button>
              </div>
              <div id="resultadosBusqueda" class="cf-results-list"></div>
            </div>
          </div>
        </div>

        <div id="cfError" class="cf-error"></div>

        <div class="cf-table-wrap">
          <table class="cf-table">
            <thead>
              <tr>
                <th style="min-width:240px">Producto</th>
                <th style="width:95px">Cantidad</th>
                <th style="width:140px">Presentación</th>
                <th style="width:110px">Costo</th>
                <th style="width:120px">Costo IVA</th>
                <th style="width:110px">Subtotal</th>
                <th style="width:120px">Precio Marca</th>
                <th style="width:130px">Lote</th>
                <th style="width:150px">Vencimiento</th>
                <th style="width:70px; text-align:center">Acción</th>
              </tr>
            </thead>
            <tbody id="cargaBody">
              <tr id="emptyRow">
                <td colspan="10">
                  <div class="cf-empty">
                    <i class="fa-solid fa-magnifying-glass" style="font-size:1.6rem; display:block; margin-bottom:8px; opacity:.35;"></i>
                    Busca un producto y selecciónalo para agregarlo a la carga.
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="cf-footer">
        <div class="cf-note">
          <i class="fa-solid fa-circle-info" style="color:#0284c7"></i>
          Al guardar, el stock de cada producto aumentará según la cantidad cargada.
        </div>
        <div class="cf-summary">
          <div>
            <span class="cf-total-label">Productos:</span>
            <strong id="countItems" style="margin-left:6px; color:#0f172a;">0</strong>
          </div>
          <div>
            <span class="cf-total-label">Total:</span>
            <span class="cf-total-val" id="totalBig">{{ $simbolo }}0.00</span>
          </div>
          <a href="{{ route('inventario.cargas.index') }}" class="cf-btn cf-btn-ghost">Cancelar</a>
          <button type="submit" class="cf-btn cf-btn-success" id="btnGuardarCarga">
            <i class="fa-solid fa-floppy-disk"></i> Guardar Carga
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
(function () {
  const IVA_FACTOR = 1 + ({{ number_format($ivaPct, 4, '.', '') }} / 100);
  const SIMBOLO = @json($simbolo);
  const buscarUrl = @json(route('productos.buscar'));
  const storeUrl = @json(route('inventario.cargas.store'));
  const indexUrl = @json(route('inventario.cargas.index'));
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  const items = new Map(); // key: producto_id
  let searchTimer = null;

  const inputBuscar = document.getElementById('buscarProducto');
  const resultados = document.getElementById('resultadosBusqueda');
  const tbody = document.getElementById('cargaBody');
  const emptyRow = document.getElementById('emptyRow');
  const errorBox = document.getElementById('cfError');

  function showError(msg) { errorBox.textContent = msg; errorBox.style.display = 'block'; window.scrollTo({ top: 0, behavior: 'smooth' }); }
  function clearError() { errorBox.textContent = ''; errorBox.style.display = 'none'; }
  function money(n) { return SIMBOLO + Number(n || 0).toFixed(2); }
  function escapeHtml(str) { return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;'); }

  function recalcular() {
    let total = 0;
    let count = 0;
    items.forEach(it => {
      const subtotal = Number(it.cantidad || 0) * Number(it.costo || 0);
      it.subtotal = subtotal;
      it.costo_iva = Number(it.costo || 0) * IVA_FACTOR;
      total += subtotal;
      count++;
      const row = document.getElementById('row-' + it.producto_id);
      if (row) {
        row.querySelector('[data-field="subtotal"]').textContent = money(subtotal);
        row.querySelector('[data-field="costo_iva"]').textContent = SIMBOLO + Number(it.costo_iva).toFixed(4);
      }
    });
    document.getElementById('cTotal').value = total.toFixed(2);
    document.getElementById('totalBig').textContent = money(total);
    document.getElementById('countItems').textContent = count;
    emptyRow.style.display = count ? 'none' : '';
  }

  function renderRow(it) {
    const tr = document.createElement('tr');
    tr.id = 'row-' + it.producto_id;
    tr.innerHTML = `
      <td>
        <div style="font-weight:700; color:#0f172a;" class="cf-prod-name">${escapeHtml(it.nombre)}</div>
        <div style="font-size:.72rem; color:#64748b; margin-top:2px;">SKU: ${escapeHtml(it.sku || '—')} · Stock actual: ${Number(it.stock_actual || 0)}</div>
      </td>
      <td><input type="number" class="inp inp-num" min="1" step="1" value="${it.cantidad}" data-id="${it.producto_id}" data-k="cantidad"></td>
      <td><input type="text" class="inp" value="${escapeHtml(it.presentacion || 'Unidad')}" data-id="${it.producto_id}" data-k="presentacion" maxlength="60"></td>
      <td><input type="number" class="inp inp-num" min="0" step="0.01" value="${Number(it.costo || 0).toFixed(2)}" data-id="${it.producto_id}" data-k="costo"></td>
      <td style="text-align:right; font-weight:700; white-space:nowrap;" data-field="costo_iva">${SIMBOLO}${Number(it.costo_iva || 0).toFixed(4)}</td>
      <td style="text-align:right; font-weight:800; white-space:nowrap;" data-field="subtotal">${money(it.subtotal || 0)}</td>
      <td><input type="number" class="inp inp-num" min="0" step="0.01" value="${Number(it.precio_venta || 0).toFixed(2)}" data-id="${it.producto_id}" data-k="precio_venta"></td>
      <td><input type="text" class="inp" value="${escapeHtml(it.lote || '')}" placeholder="Lote" data-id="${it.producto_id}" data-k="lote" maxlength="80"></td>
      <td><input type="date" class="inp" value="${escapeHtml(it.vencimiento || '')}" data-id="${it.producto_id}" data-k="vencimiento"></td>
      <td style="text-align:center;"><button type="button" class="cf-del" onclick="window.__quitarCargaItem(${it.producto_id})" title="Quitar"><i class="fa-solid fa-trash-can"></i></button></td>
    `;
    return tr;
  }

  function addProducto(p) {
    if (items.has(p.id)) {
      const ex = items.get(p.id);
      ex.cantidad = Number(ex.cantidad || 0) + 1;
      const row = document.getElementById('row-' + p.id);
      if (row) row.querySelector('[data-k="cantidad"]').value = ex.cantidad;
      recalcular();
      return;
    }
    const costo = Number(p.precio_compra || 0);
    const it = {
      producto_id: p.id,
      nombre: p.nombre || '',
      sku: p.sku || '',
      stock_actual: Number(p.stock || 0),
      cantidad: 1,
      presentacion: p.unidad || 'Unidad',
      costo: costo,
      costo_iva: costo * IVA_FACTOR,
      subtotal: costo,
      precio_venta: Number(p.precio_venta || 0),
      lote: '',
      vencimiento: ''
    };
    items.set(p.id, it);
    tbody.appendChild(renderRow(it));
    recalcular();
  }

  window.__quitarCargaItem = function (id) {
    items.delete(id);
    const row = document.getElementById('row-' + id);
    if (row) row.remove();
    recalcular();
  };

  tbody.addEventListener('input', function (e) {
    const inp = e.target.closest('[data-id][data-k]');
    if (!inp) return;
    const id = Number(inp.dataset.id);
    const key = inp.dataset.k;
    const it = items.get(id);
    if (!it) return;

    if (key === 'cantidad') it.cantidad = Math.max(1, parseInt(inp.value || '1', 10) || 1);
    else if (key === 'costo') it.costo = Math.max(0, parseFloat(inp.value || '0') || 0);
    else if (key === 'precio_venta') it.precio_venta = Math.max(0, parseFloat(inp.value || '0') || 0);
    else if (key === 'presentacion') it.presentacion = inp.value;
    else if (key === 'lote') it.lote = inp.value;
    else if (key === 'vencimiento') it.vencimiento = inp.value;

    recalcular();
  });

  tbody.addEventListener('change', function (e) {
    const inp = e.target.closest('[data-id][data-k]');
    if (!inp) return;
    const id = Number(inp.dataset.id);
    const key = inp.dataset.k;
    const it = items.get(id);
    if (!it) return;
    if (key === 'cantidad') { inp.value = it.cantidad; }
    if (key === 'costo') { inp.value = Number(it.costo).toFixed(2); }
    if (key === 'precio_venta') { inp.value = Number(it.precio_venta).toFixed(2); }
    recalcular();
  });

  function ocultarResultados() { resultados.style.display = 'none'; resultados.innerHTML = ''; }
  function mostrarResultados(productos) {
    if (!productos.length) {
      resultados.innerHTML = '<div style="padding:12px 14px; color:#64748b; font-size:.84rem;">No se encontraron productos.</div>';
      resultados.style.display = 'block';
      return;
    }
    resultados.innerHTML = productos.map(p => {
      const stock = Number(p.stock || 0);
      return `
        <div class="cf-result-item" data-producto='${JSON.stringify(p).replace(/'/g, "&apos;")}'>
          <div>
            <div class="cf-result-name">${escapeHtml(p.nombre)}</div>
            <div class="cf-result-meta">SKU: ${escapeHtml(p.sku || '—')} · Costo: ${money(p.precio_compra || 0)} · Venta: ${money(p.precio_venta || 0)}</div>
          </div>
          <div class="cf-result-stock ${stock <= 0 ? 'low' : ''}">Stock: ${stock}</div>
        </div>`;
    }).join('');
    resultados.style.display = 'block';
  }

  async function buscar(q) {
    try {
      const res = await fetch(buscarUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();
      mostrarResultados(Array.isArray(data) ? data : []);
    } catch (e) {
      resultados.innerHTML = '<div style="padding:12px 14px; color:#dc2626; font-size:.84rem;">Error al buscar productos.</div>';
      resultados.style.display = 'block';
    }
  }

  inputBuscar.addEventListener('input', function () {
    const q = this.value.trim();
    clearTimeout(searchTimer);
    if (q.length < 1) { ocultarResultados(); return; }
    searchTimer = setTimeout(() => buscar(q), 250);
  });

  inputBuscar.addEventListener('focus', function () {
    if (this.value.trim().length >= 1 && resultados.innerHTML) resultados.style.display = 'block';
  });

  resultados.addEventListener('click', function (e) {
    const item = e.target.closest('.cf-result-item[data-producto]');
    if (!item) return;
    try {
      const p = JSON.parse(item.getAttribute('data-producto'));
      addProducto(p);
      inputBuscar.value = '';
      ocultarResultados();
      inputBuscar.focus();
    } catch (err) {}
  });

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.cf-results')) ocultarResultados();
  });

  document.getElementById('btnLimpiarBusqueda').addEventListener('click', function () {
    inputBuscar.value = '';
    ocultarResultados();
    inputBuscar.focus();
  });

  document.getElementById('formCarga').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearError();

    const concepto = document.getElementById('cConcepto').value.trim();
    const tipo = document.getElementById('cTipo').value;
    const sucursal = document.getElementById('cSucursal').value;

    if (!concepto) { showError('El concepto es obligatorio.'); document.getElementById('cConcepto').focus(); return; }
    if (!tipo) { showError('Selecciona un tipo de carga.'); return; }
    if (items.size === 0) { showError('Agrega al menos un producto a la carga.'); inputBuscar.focus(); return; }

    for (const it of items.values()) {
      if (!it.cantidad || it.cantidad < 1) { showError('La cantidad de "' + it.nombre + '" debe ser mayor a 0.'); return; }
      if (it.costo < 0) { showError('El costo de "' + it.nombre + '" no puede ser negativo.'); return; }
    }

    const payload = {
      concepto,
      tipo,
      sucursal,
      items: Array.from(items.values()).map(it => ({
        producto_id: it.producto_id,
        cantidad: Number(it.cantidad),
        presentacion: it.presentacion || 'Unidad',
        costo: Number(it.costo),
        precio_venta: Number(it.precio_venta),
        lote: it.lote || null,
        vencimiento: it.vencimiento || null
      }))
    };

    const btn = document.getElementById('btnGuardarCarga');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
      const res = await fetch(storeUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        const msg = data.error || (data.errors ? Object.values(data.errors).flat().join(' ') : 'No se pudo guardar la carga.');
        showError(msg);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar Carga';
        return;
      }
      window.location.href = indexUrl;
    } catch (err) {
      showError('Ocurrió un error de conexión al guardar la carga.');
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar Carga';
    }
  });
})();
</script>
@endsection
