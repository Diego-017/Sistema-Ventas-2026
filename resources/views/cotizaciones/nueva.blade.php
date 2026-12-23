@extends('layouts.main')
@section('title', 'Nueva Cotización')

@section('content')
<style>
.cot-page { padding: 6px 0 30px; }
.cot-nav-pills { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.cot-pill-btn {
  display: inline-flex; align-items: center; gap: 6px;
  height: 34px; padding: 0 14px; border-radius: var(--radius, 6px); font-size: 0.82rem; font-weight: 800;
  border: 1px solid #e2e8f0; background: #ffffff; color: #334155;
  text-decoration: none !important; cursor: pointer; transition: .15s;
}
.cot-pill-btn:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
.cot-pill-btn.active, .cot-pill-btn.active:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }
html.dark-mode .cot-pill-btn, body.dark-mode .cot-pill-btn { background: #1a1e29; border-color: #2c3244; color: #cbd5e1; }
html.dark-mode .cot-pill-btn:hover, body.dark-mode .cot-pill-btn:hover { background: #242938; border-color: #334155; color: #f1f5f9; }
html.dark-mode .cot-pill-btn.active, html.dark-mode .cot-pill-btn.active:hover,
body.dark-mode .cot-pill-btn.active, body.dark-mode .cot-pill-btn.active:hover { background: #0284c7; border-color: #0284c7; color: #ffffff !important; }

.cot-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 370px;
  gap: 20px;
  align-items: start;
}
.cot-layout > * { min-width: 0; }
@media (max-width: 1080px) { .cot-layout { grid-template-columns: minmax(0, 1fr); } }

.cot-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cot-card, body.dark-mode .cot-card { background: #1a1e29; border-color: #2c3244; }

.cot-card-head {
  display: flex; justify-content: space-between; align-items: center;
  padding: 13px 18px; border-bottom: 1px solid #e2e8f0;
}
html.dark-mode .cot-card-head, body.dark-mode .cot-card-head { border-color: #2c3244; }
.cot-card-title { font-size: 0.96rem; font-weight: 800; margin: 0; color: #0f172a; display: flex; align-items: center; gap: 8px; }
.cot-card-title i { color: #0284c7; }
html.dark-mode .cot-card-title, body.dark-mode .cot-card-title { color: #f1f5f9; }

.cot-search-wrap { position: relative; padding: 14px 18px; }
.cot-search-icon { position: absolute; left: 32px; top: 27px; color: #94a3b8; }
.cot-search-input {
  width: 100%; height: 42px; padding-left: 40px; padding-right: 14px;
  border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; outline: none;
  background: #ffffff; color: #0f172a;
}
.cot-search-input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2,132,199,0.14); }
html.dark-mode .cot-search-input, body.dark-mode .cot-search-input { background: #12141c; border-color: #334155; color: #ffffff; }

.cot-search-row { display: flex; gap: 10px; align-items: center; }
.cot-search-row .cot-search-input { flex: 1; min-width: 0; }
.cot-servicio-toggle {
  display: inline-flex; align-items: center; gap: 8px; height: 42px; padding: 0 14px;
  border: 1px solid #bae6fd; background: #f0f9ff; color: #0284c7; border-radius: 8px;
  font-size: 0.84rem; font-weight: 800; white-space: nowrap; cursor: pointer; transition: .15s;
}
.cot-servicio-toggle:hover { background: #e0f2fe; border-color: #7dd3fc; }
.cot-servicio-toggle.active { background: #0284c7; border-color: #0284c7; color: #ffffff; }
.cot-servicio-panel {
  display: grid; grid-template-columns: minmax(200px, 1fr) 90px 130px 150px 120px;
  gap: 12px; align-items: end;
  margin-top: 12px; padding: 14px; border: 1px solid #bae6fd; border-radius: 10px; background: #f8fbff;
}
.cot-servicio-panel[hidden] { display: none; }
@media (max-width: 900px) { .cot-servicio-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 900px) { .cot-servicio-panel > div:first-child { grid-column: 1 / -1; } }
@media (max-width: 560px) {
  .cot-search-wrap { padding: 12px; }
  .cot-search-icon { left: 26px; top: 25px; }
  .cot-search-row { flex-wrap: wrap; }
  .cot-search-row .cot-servicio-toggle { flex: 1 1 100%; justify-content: center; }
  .cot-card-head { flex-wrap: wrap; gap: 6px 10px; padding: 12px 14px; }
  .cot-dropdown { top: 56px; left: 12px; right: 12px; }
}
@media (max-width: 380px) { .cot-servicio-panel { grid-template-columns: 1fr; } }
html.dark-mode .cot-servicio-panel, body.dark-mode .cot-servicio-panel { background: #141822; border-color: #2c3244; }
html.dark-mode .cot-servicio-toggle, body.dark-mode .cot-servicio-toggle { background: #1a1e29; border-color: #2c3244; color: #38bdf8; }
html.dark-mode .cot-servicio-toggle.active, body.dark-mode .cot-servicio-toggle.active { background: #0284c7; border-color: #0284c7; color: #ffffff; }

.cot-dropdown {
  position: absolute; top: 60px; left: 18px; right: 18px;
  background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;
  max-height: 280px; overflow-y: auto; z-index: 999;
  box-shadow: 0 10px 25px rgba(15,23,42,0.15); display: none;
}
html.dark-mode .cot-dropdown, body.dark-mode .cot-dropdown { background: #151822; border-color: #334155; }
.cot-drop-item {
  display: flex; justify-content: space-between; align-items: center;
  padding: 10px 14px; border-bottom: 1px solid #f1f5f9; cursor: pointer;
}
html.dark-mode .cot-drop-item, body.dark-mode .cot-drop-item { border-color: #282d3c; }
.cot-drop-item:hover { background: #f8fafc; }
html.dark-mode .cot-drop-item:hover, body.dark-mode .cot-drop-item:hover { background: #202534; }

.cot-table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
.cot-table thead th {
  background: #f8f9fc; color: #858796; font-weight: 700; letter-spacing: .05em;
  padding: 10px 12px; text-align: left; font-size: 0.74rem; text-transform: uppercase;
  border-bottom: 2px solid #e2e8f0; white-space: nowrap;
}
.cot-table tbody td { padding: 10px 12px; border-bottom: 1px solid #f1f3f8; vertical-align: middle; color: #0f172a; }
.cot-table tbody tr:last-child td { border-bottom: none; }
html.dark-mode .cot-table thead th, body.dark-mode .cot-table thead th { background: #202534; color: #94a3b8; border-color: #2c3244; }
html.dark-mode .cot-table tbody td, body.dark-mode .cot-table tbody td { border-color: #282d3c; color: #f1f5f9; }

.freq-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
  max-width: 680px; margin: 14px auto 0;
}
@media (max-width: 640px) { .freq-grid { grid-template-columns: 1fr; } }
.freq-chip {
  display: flex; justify-content: space-between; align-items: center; gap: 10px;
  padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px;
  background: #f8fafc; text-align: left;
}
html.dark-mode .freq-chip, body.dark-mode .freq-chip { background: #141822; border-color: #2c3244; }

.qty-btn {
  width: 26px; height: 26px; border-radius: 4px; background: #f1f5f9;
  border: 1px solid #cbd5e1; color: #0f172a; font-weight: 800; cursor: pointer;
}
html.dark-mode .qty-btn, body.dark-mode .qty-btn { background: #242b3d; border-color: #334155; color: #ffffff; }
.qty-input {
  width: 46px; height: 26px; text-align: center; font-weight: 700;
  border: 1px solid #cbd5e1; border-radius: 4px; margin: 0 3px;
}
html.dark-mode .qty-input, body.dark-mode .qty-input { background: #12141c; border-color: #334155; color: #ffffff; }

.cot-lbl { display: block; font-size: 0.78rem; font-weight: 700; color: #475569; margin-bottom: 4px; }
html.dark-mode .cot-lbl, body.dark-mode .cot-lbl { color: #cbd5e1; }

.cot-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
@media (max-width: 720px) { .cot-grid-2 { grid-template-columns: 1fr; } }

.days-pill {
  border: 1px solid #cbd5e1; background: #f8fafc; color: #475569;
  font-size: 0.72rem; font-weight: 800; padding: 2px 7px; border-radius: 5px; cursor: pointer;
}
.days-pill.active { background: #0284c7; color: #ffffff; border-color: #0284c7; }

.note-chip {
  border: 1px solid #cbd5e1; background: #f8fafc; color: #475569;
  font-size: 0.74rem; font-weight: 600; padding: 3px 9px; border-radius: 99px; cursor: pointer;
}
.note-chip:hover { border-color: #7dd3fc; color: #0284c7; background: #f0f9ff; }
html.dark-mode .note-chip, body.dark-mode .note-chip { background: #141822; border-color: #334155; color: #cbd5e1; }

.cot-seg-group {
  display: grid; grid-template-columns: 1fr 1fr;
  background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 3px; gap: 3px;
}
html.dark-mode .cot-seg-group, body.dark-mode .cot-seg-group { background: #12141c; border-color: #2c3244; }
.cot-seg-btn {
  border: none; background: transparent; padding: 6px 8px; border-radius: 6px;
  font-size: 0.78rem; font-weight: 700; color: #64748b; cursor: pointer;
}
.cot-seg-btn.active { background: #0284c7; color: #ffffff; box-shadow: 0 1px 2px rgba(2,132,199,0.25); }
html.dark-mode .cot-seg-btn.active, body.dark-mode .cot-seg-btn.active { background: #0284c7; color: #ffffff; }

.cot-btn-main { background: #0284c7; border: none; color: #ffffff; transition: .15s; }
.cot-btn-main:hover:not(:disabled) { background: #0369a1; color: #ffffff; }
.cot-btn-main:disabled { opacity: .7; }
.cot-total { color: #10b981; }
.cot-iva { color: #0284c7; }
html.dark-mode .cot-iva, body.dark-mode .cot-iva { color: #38bdf8; }
.cot-link, .cot-link-btn { color: #0284c7; }
.cot-link:hover, .cot-link-btn:hover { color: #0369a1; }
html.dark-mode .cot-link, html.dark-mode .cot-link-btn,
body.dark-mode .cot-link, body.dark-mode .cot-link-btn { color: #38bdf8; }

.cot-btn-soft { background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; transition: .15s; }
.cot-btn-soft:hover:not(:disabled) { background: #e0f2fe; border-color: #7dd3fc; color: #0369a1; }
html.dark-mode .cot-btn-soft, body.dark-mode .cot-btn-soft { background: #0c2433; border-color: #1e4e6e; color: #7dd3fc; }
html.dark-mode .cot-btn-soft:hover:not(:disabled), body.dark-mode .cot-btn-soft:hover:not(:disabled) { background: #0e2c3f; border-color: #0369a1; color: #bae6fd; }

.cot-sum-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 7px 0; font-size: 0.86rem; border-bottom: 1px dashed rgba(148,163,184,0.22);
}
</style>

<div class="cot-page">
  {{-- CABECERA --}}
  <div class="page-header" style="margin-bottom:16px">
    <div>
      <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
        <i class="fa-solid fa-file-circle-plus"></i> Nueva Cotización
      </h1>
    </div>
    <div class="cot-nav-pills">
      <span class="cot-pill-btn active"><i class="fa-solid fa-plus"></i> Nueva Cotización</span>
      <a href="{{ route('cotizaciones.index') }}" class="cot-pill-btn">
        <i class="fa-solid fa-list"></i> Listado ({{ $totalCotizaciones ?? \App\Models\Cotizacion::count() }})
      </a>
      <button type="button" class="cot-pill-btn" onclick="limpiarCarritoCot()">
        <i class="fa-solid fa-trash-can"></i> Limpiar
      </button>
    </div>
  </div>

  <form id="formCotizacion" action="{{ route('cotizaciones.store') }}" method="POST">
    @csrf
    <input type="hidden" name="items" id="itemsInput">
    <input type="hidden" name="subtotal" id="subtotalInput">
    <input type="hidden" name="descuento" id="descuentoInput" value="0">
    <input type="hidden" name="total" id="totalInput">

    <div class="cot-layout">
      {{-- COLUMNA IZQUIERDA --}}
      <div>
        {{-- BUSCADOR --}}
        <div class="cot-card" style="overflow:visible">
          <div class="cot-search-wrap">
            <i class="fa-solid fa-magnifying-glass cot-search-icon"></i>
            <div class="cot-search-row">
              <input type="search" id="inputBuscarProd" class="cot-search-input"
                     placeholder="Buscar producto por nombre o código de barras..."
                     autocomplete="off" autofocus>
              <button type="button" class="cot-servicio-toggle" id="btnServicioLibre"
                      onclick="toggleServicioLibre()" aria-expanded="false" aria-controls="panelServicioLibre">
                <i class="fa-solid fa-screwdriver-wrench"></i> Servicio libre
              </button>
            </div>
            <div id="dropdownResultados" class="cot-dropdown"></div>

            <div class="cot-servicio-panel" id="panelServicioLibre" hidden>
              <div>
                <label class="cot-lbl">Descripción del servicio o ítem bajo pedido</label>
                <input type="text" id="srvDescripcion" class="form-control" placeholder="Ej: Instalación y configuración en sitio" autocomplete="off">
              </div>
              <div>
                <label class="cot-lbl">Cant.</label>
                <input type="number" id="srvCantidad" class="form-control" value="1" min="1" step="1">
              </div>
              <div>
                <label class="cot-lbl">Precio ($)</label>
                <input type="number" id="srvPrecio" class="form-control" placeholder="25.00" min="0" step="0.01">
              </div>
              <div>
                <label class="cot-lbl">Gravado</label>
                <select id="srvGravado" class="form-control">
                  <option value="gravado">Gravado</option>
                  <option value="exento">Exento</option>
                </select>
              </div>
              <div>
                <button type="button" id="btnAgregarServicio" onclick="agregarServicioLibre()" class="cot-btn-main"
                        style="width:100%; height:38px; font-weight:800; border-radius:var(--radius, 6px)">
                  <i class="fa-solid fa-plus"></i> Agregar
                </button>
              </div>
            </div>
          </div>
        </div>

        {{-- PRODUCTOS Y SERVICIOS EN COTIZACIÓN --}}
        <div class="cot-card" style="overflow:hidden">
          <div class="cot-card-head">
            <h3 class="cot-card-title">
              <i class="fa-solid fa-boxes-stacked"></i> Productos y Servicios en Cotización
            </h3>
            <span id="badgeLineas" style="font-size:0.78rem; color:#64748b; font-weight:700">0 líneas · 0 unidades</span>
          </div>

          <div style="overflow-x:auto">
            <table class="cot-table">
              <thead>
                <tr>
                  <th style="width:36px">#</th>
                  <th>Producto / Servicio</th>
                  <th style="width:70px; text-align:center">Stock</th>
                  <th style="width:120px; text-align:center">Cantidad</th>
                  <th style="width:95px; text-align:right">Precio Unit.</th>
                  <th style="width:85px; text-align:right">Desc. ($)</th>
                  <th style="width:95px; text-align:right">Subtotal</th>
                  <th style="width:55px; text-align:center">Acción</th>
                </tr>
              </thead>
              <tbody id="bodyCotizacion">
                <tr id="emptyRow">
                  <td colspan="8" style="text-align:center; padding:28px 16px; color:#64748b">
                    <strong style="display:block; font-size:0.9rem; margin-bottom:4px">Aún no has agregado ítems a la cotización</strong>
                    <span style="font-size:0.8rem">Busca arriba por nombre o código de barras o agrega con 1 clic los artículos frecuentes:</span>
                    @if(($productosFrecuentes ?? collect())->count() > 0)
                      <div class="freq-grid">
                        @foreach($productosFrecuentes as $pf)
                          <div class="freq-chip">
                            <div>
                              <strong style="display:block; font-size:0.82rem">{{ $pf->nombre }}</strong>
                              <span style="font-size:0.74rem; color:#64748b">Stock: {{ $pf->stock }} · ${{ number_format($pf->precio_venta, 2) }}</span>
                            </div>
                            <button type="button" class="btn btn-sm cot-link-btn" style="font-weight:800; background:none; border:none"
                                    onclick='agregarAlCarrito(@json($pf))'>
                              <i class="fa-solid fa-plus"></i> Agregar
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
        </div>

        {{-- DATOS DEL CLIENTE Y CONDICIONES COMERCIALES --}}
        <div class="cot-card" style="padding:18px 20px">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px">
            <h3 class="cot-card-title" style="font-size:0.98rem">
              <i class="fa-solid fa-address-card"></i> Datos del Cliente y Condiciones Comerciales
            </h3>
            <a href="{{ route('clientes.crear') }}" target="_blank" class="cot-link" style="font-size:0.8rem; font-weight:700; text-decoration:none">
              <i class="fa-solid fa-user-plus"></i> + Nuevo cliente / prospecto
            </a>
          </div>

          <div class="cot-grid-2">
            <div>
              <label class="cot-lbl">Cliente receptor</label>
              <select name="cliente_id" id="clienteSelect" class="form-control" onchange="syncClienteInfo()">
                <option value="" data-tel="Sin teléfono" data-tipo="Público">Clientes Varios</option>
                @foreach($clientes as $cl)
                  <option value="{{ $cl->id }}" data-tel="{{ $cl->telefono ?: 'Sin teléfono' }}" data-tipo="{{ ucfirst($cl->tipo ?? 'contado') }}">
                    {{ $cl->nombre }}{{ $cl->dui || $cl->nit ? ' (' . ($cl->dui ?: $cl->nit) . ')' : '' }}
                  </option>
                @endforeach
              </select>
              <span id="lblClienteInfo" style="font-size:0.74rem; color:#64748b; display:block; margin-top:4px">Sin teléfono · Tarifa: Público</span>
            </div>

            <div>
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px">
                <label class="cot-lbl" style="margin:0">Válida hasta</label>
                <div style="display:flex; gap:4px">
                  <button type="button" class="days-pill" onclick="setValidezDias(7, this)">7d</button>
                  <button type="button" class="days-pill active" onclick="setValidezDias(15, this)">15d</button>
                  <button type="button" class="days-pill" onclick="setValidezDias(30, this)">30d</button>
                </div>
              </div>
              <input type="date" name="valida_hasta" id="validaHastaInput" class="form-control"
                     value="{{ now('America/El_Salvador')->addDays(15)->format('Y-m-d') }}">
            </div>
          </div>

          <div class="cot-grid-2">
            <div>
              <label class="cot-lbl">Forma de pago esperada</label>
              <select id="formaPagoSelect" class="form-control">
                <option value="Contado (Efectivo / Tarjeta)">Contado (Efectivo / Tarjeta)</option>
                <option value="Transferencia Bancaria">Transferencia Bancaria</option>
                <option value="Crédito 15 días">Crédito 15 días</option>
                <option value="Crédito 30 días">Crédito 30 días</option>
                <option value="50% anticipo / 50% entrega">50% anticipo / 50% entrega</option>
              </select>
            </div>
            <div>
              <label class="cot-lbl">Tiempo de entrega</label>
              <select id="entregaSelect" class="form-control">
                <option value="Inmediata en tienda">Inmediata en tienda</option>
                <option value="24–48 horas hábiles">24–48 horas hábiles</option>
                <option value="3–5 días hábiles">3–5 días hábiles</option>
                <option value="Bajo pedido (7–10 días)">Bajo pedido (7–10 días)</option>
              </select>
            </div>
          </div>

          <div>
            <label class="cot-lbl">Notas y condiciones del presupuesto</label>
            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:8px">
              <button type="button" class="note-chip" onclick="appendNota('Precios incluyen IVA (13%).')">+ Precios incluyen IVA (13%)</button>
              <button type="button" class="note-chip" onclick="appendNota('Entrega inmediata en sucursal.')">+ Entrega inmediata en sucursal</button>
              <button type="button" class="note-chip" onclick="appendNota('Garantía de 12 meses por defectos de fábrica.')">+ Garantía de 12 meses por defectos de fábrica</button>
              <button type="button" class="note-chip" onclick="appendNota('Precios sujetos a disponibilidad de inventario.')">+ Precios sujetos a disponibilidad de inventario</button>
            </div>
            <textarea name="notas" id="notasCotInput" rows="2" class="form-control" style="resize:none">Precios válidos por 15 días. Incluye IVA.</textarea>
          </div>
        </div>
      </div>

      {{-- COLUMNA DERECHA: RESUMEN DE COTIZACIÓN --}}
      <div style="position:sticky; top:20px">
        <div class="cot-card" style="padding:18px">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px">
            <h3 class="cot-card-title" style="font-size:1rem">
              <i class="fa-solid fa-file-invoice-dollar"></i> Resumen de Cotización
            </h3>
            <span id="statItemsUds" style="font-size:0.78rem; color:#64748b; font-weight:700">0 ítems · 0 uds</span>
          </div>

          <div style="margin-bottom:14px">
            <label class="cot-lbl" style="margin-bottom:6px">Documento a cotizar</label>
            <div class="cot-seg-group">
              <button type="button" class="cot-seg-btn active" id="btnDocCf" onclick="setDocTipo('cf', this)">Consumidor Final</button>
              <button type="button" class="cot-seg-btn" id="btnDocCcf" onclick="setDocTipo('ccf', this)">Crédito Fiscal (CCF)</button>
            </div>
          </div>

          <div class="cot-sum-row">
            <span style="color:#64748b">Base Gravada (sin IVA)</span>
            <strong id="lblBaseGravada">$0.00</strong>
          </div>
          <div class="cot-sum-row">
            <span style="color:#64748b">Venta Exenta</span>
            <strong id="lblVentaExenta">$0.00</strong>
          </div>
          <div class="cot-sum-row">
            <span style="color:#64748b">IVA (13%)</span>
            <strong id="lblIvaCalculado" class="cot-iva">$0.00</strong>
          </div>
          <div class="cot-sum-row">
            <span style="color:#64748b">Descuento global</span>
            <div style="display:flex; align-items:center; gap:4px">
              <input type="number" step="0.01" min="0" value="0" id="inputDescuentoGlobal"
                     class="form-control" style="width:90px; height:30px; text-align:right; font-weight:700">
              <span style="color:#64748b; font-weight:700">$</span>
            </div>
          </div>

          <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0 12px">
            <strong style="font-size:0.95rem">TOTAL COTIZADO</strong>
            <strong id="lblTotalFinal" class="cot-total" style="font-size:1.75rem; font-weight:900">$0.00</strong>
          </div>

          <button type="submit" id="btnEmitirCot" class="btn btn-block cot-btn-main"
                  style="width:100%; height:44px; font-weight:800; margin-bottom:10px; display:flex; align-items:center; justify-content:center; gap:8px">
            <i class="fa-solid fa-floppy-disk"></i> Emitir y Guardar Cotización
          </button>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px">
            <button type="button" class="btn btn-light" onclick="window.print()" style="font-weight:700; font-size:0.8rem">
              <i class="fa-solid fa-print"></i> Vista PDF
            </button>
            <button type="button" class="btn btn-light" onclick="enviarWhatsapp()" style="font-weight:700; font-size:0.8rem">
              <i class="fa-brands fa-whatsapp" style="color:#10b981"></i> WhatsApp
            </button>
          </div>

          <button type="button" class="btn cot-btn-soft btn-block" onclick="guardarYConvertir()"
                  style="width:100%; font-weight:800; font-size:0.82rem">
            <i class="fa-solid fa-cart-shopping"></i> Convertir directo a Venta (POS)
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

@push('scripts')
<script>
const carritoCot = {};
let servicioSeq = 0;
let searchTimer = null;
const inputBuscar = document.getElementById('inputBuscarProd');
const dropdownRes = document.getElementById('dropdownResultados');

inputBuscar.addEventListener('input', function() {
  clearTimeout(searchTimer);
  const term = this.value.trim();
  if (term.length < 2) {
    dropdownRes.innerHTML = '';
    dropdownRes.style.display = 'none';
    return;
  }
  searchTimer = setTimeout(() => buscarProductosCot(term), 250);
});

async function buscarProductosCot(term) {
  try {
    const res = await fetch(`{{ route('productos.buscar') }}?q=${encodeURIComponent(term)}`);
    const items = await res.json();
    if (!items || !items.length) {
      dropdownRes.innerHTML = '<div style="padding:12px; color:#64748b; text-align:center">No se encontraron productos coincidentes.</div>';
      dropdownRes.style.display = 'block';
      return;
    }
    dropdownRes.innerHTML = items.map(p => `
      <div class="cot-drop-item" onclick='agregarAlCarrito(${JSON.stringify(p)})'>
        <div>
          <strong>${p.nombre}</strong>
          <div style="font-size:0.75rem; color:#64748b">Código: ${p.codigo_barras || '—'} · Stock: ${p.stock}</div>
        </div>
        <strong style="color:#10b981">$${parseFloat(p.precio_venta).toFixed(2)}</strong>
      </div>
    `).join('');
    dropdownRes.style.display = 'block';
  } catch (e) { console.error(e); }
}

document.addEventListener('click', function(e) {
  if (!inputBuscar.contains(e.target) && !dropdownRes.contains(e.target)) {
    dropdownRes.style.display = 'none';
  }
});

function agregarAlCarrito(prod) {
  dropdownRes.style.display = 'none';
  inputBuscar.value = '';
  inputBuscar.focus();

  if (carritoCot[prod.id]) {
    carritoCot[prod.id].cantidad++;
  } else {
    carritoCot[prod.id] = {
      id: prod.id,
      nombre: prod.nombre,
      codigo_barras: prod.codigo_barras || '—',
      stock: prod.stock ?? 0,
      precio: parseFloat(prod.precio_venta || 0),
      desc: 0,
      cantidad: 1
    };
  }
  renderizarTablaCot();
}

function agregarServicioLibre() {
  const descEl = document.getElementById('srvDescripcion');
  const cantEl = document.getElementById('srvCantidad');
  const precioEl = document.getElementById('srvPrecio');
  const gravEl = document.getElementById('srvGravado');

  const nombre = (descEl.value || '').trim();
  const cantidad = Math.max(1, parseInt(cantEl.value, 10) || 1);
  const precio = Math.max(0, parseFloat(precioEl.value) || 0);
  const exento = gravEl.value === 'exento';

  if (!nombre) { alert('Describe el servicio o ítem que deseas cotizar.'); descEl.focus(); return; }
  if (precio <= 0) { alert('Ingresa un precio mayor a 0 para el servicio.'); precioEl.focus(); return; }

  const key = 'srv-' + (++servicioSeq);
  carritoCot[key] = {
    id: null,
    nombre,
    codigo_barras: '',
    stock: 'N/A',
    precio,
    desc: 0,
    cantidad,
    servicio: true,
    exento
  };

  descEl.value = '';
  cantEl.value = 1;
  precioEl.value = '';
  gravEl.value = 'gravado';
  renderizarTablaCot();
  descEl.focus();
}

function toggleServicioLibre(force) {
  const panel = document.getElementById('panelServicioLibre');
  const btn = document.getElementById('btnServicioLibre');
  if (!panel || !btn) return;
  const abrir = (typeof force === 'boolean') ? force : panel.hidden;
  panel.hidden = !abrir;
  btn.classList.toggle('active', abrir);
  btn.setAttribute('aria-expanded', abrir ? 'true' : 'false');
  if (abrir) document.getElementById('srvDescripcion').focus();
}

['srvDescripcion', 'srvCantidad', 'srvPrecio'].forEach(id => {
  document.getElementById(id)?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); agregarServicioLibre(); }
  });
});

function cambiarCantidadCot(id, delta) {
  if (!carritoCot[id]) return;
  carritoCot[id].cantidad += delta;
  if (carritoCot[id].cantidad <= 0) delete carritoCot[id];
  renderizarTablaCot();
}

function setCantidadDirecta(id, val) {
  if (!carritoCot[id]) return;
  carritoCot[id].cantidad = Math.max(1, parseInt(val) || 1);
  renderizarTablaCot();
}

function setPrecioDirecto(id, val) {
  if (!carritoCot[id]) return;
  carritoCot[id].precio = Math.max(0, parseFloat(val) || 0);
  renderizarTablaCot();
}

function setDescDirecto(id, val) {
  if (!carritoCot[id]) return;
  carritoCot[id].desc = Math.max(0, parseFloat(val) || 0);
  renderizarTablaCot();
}

function eliminarItemCot(id) {
  delete carritoCot[id];
  renderizarTablaCot();
}

function limpiarCarritoCot() {
  if (Object.keys(carritoCot).length && !confirm('¿Desea vaciar todos los productos de la cotización?')) return;
  for (let k in carritoCot) delete carritoCot[k];
  renderizarTablaCot();
}

function renderizarTablaCot() {
  const ids = Object.keys(carritoCot);
  const tbody = document.getElementById('bodyCotizacion');

  if (!ids.length) {
    tbody.innerHTML = `
      <tr id="emptyRow">
        <td colspan="8" style="text-align:center; padding:28px 16px; color:#64748b">
          <strong style="display:block; font-size:0.9rem">Aún no has agregado ítems a la cotización</strong>
          <span style="font-size:0.8rem">Busca arriba por nombre o código de barras para agregar productos.</span>
        </td>
      </tr>`;
    document.getElementById('badgeLineas').textContent = '0 líneas · 0 unidades';
    document.getElementById('statItemsUds').textContent = '0 ítems · 0 uds';
    actualizarTotalesCot(0, 0);
    return;
  }

  let html = '';
  let idx = 1;
  let totalSub = 0;
  let totalExento = 0;
  let totalUds = 0;

  ids.forEach(id => {
    const it = carritoCot[id];
    const sub = Math.max(0, (it.cantidad * it.precio) - it.desc);
    if (it.exento) totalExento += sub; else totalSub += sub;
    totalUds += it.cantidad;

    html += `
      <tr>
        <td style="color:#64748b; font-weight:700">${idx++}</td>
        <td>
          <strong>${it.nombre}</strong>
          <div style="font-size:0.72rem; color:#64748b">${it.servicio ? ('Servicio libre · ' + (it.exento ? 'Exento' : 'Gravado')) : ('Código: ' + (it.codigo_barras || '—'))}</div>
        </td>
        <td style="text-align:center"><span class="badge badge-info">${it.stock}</span></td>
        <td style="text-align:center; white-space:nowrap">
          <button type="button" class="qty-btn" onclick="cambiarCantidadCot('${id}', -1)">-</button>
          <input type="number" class="qty-input" value="${it.cantidad}" min="1" onchange="setCantidadDirecta('${id}', this.value)">
          <button type="button" class="qty-btn" onclick="cambiarCantidadCot('${id}', 1)">+</button>
        </td>
        <td><input type="number" step="0.01" min="0" class="form-control" style="height:28px; font-size:0.8rem; text-align:right" value="${it.precio.toFixed(2)}" onchange="setPrecioDirecto('${id}', this.value)"></td>
        <td><input type="number" step="0.01" min="0" class="form-control" style="height:28px; font-size:0.8rem; text-align:right" value="${it.desc.toFixed(2)}" onchange="setDescDirecto('${id}', this.value)"></td>
        <td style="text-align:right; font-weight:800; color:#10b981">$${sub.toFixed(2)}</td>
        <td style="text-align:center">
          <button type="button" onclick="eliminarItemCot('${id}')" style="background:none; border:none; color:#ef4444; cursor:pointer">
            <i class="fa-solid fa-trash-can"></i>
          </button>
        </td>
      </tr>`;
  });

  tbody.innerHTML = html;
  document.getElementById('badgeLineas').textContent = `${ids.length} líneas · ${totalUds} unidades`;
  document.getElementById('statItemsUds').textContent = `${ids.length} ítems · ${totalUds} uds`;
  actualizarTotalesCot(totalSub, totalExento);
}

function actualizarTotalesCot(subtotalGravado = 0, subtotalExento = 0) {
  const desc = Math.max(0, parseFloat(document.getElementById('inputDescuentoGlobal').value) || 0);
  const bruto = subtotalGravado + subtotalExento;
  const total = Math.max(0, bruto - desc);
  const factor = bruto > 0 ? (total / bruto) : 0;
  const gravadoConIva = subtotalGravado * factor;
  const exento = subtotalExento * factor;
  const base = gravadoConIva > 0 ? (gravadoConIva / 1.13) : 0;
  const iva = gravadoConIva - base;

  document.getElementById('lblBaseGravada').textContent = '$' + base.toFixed(2);
  const lblExento = document.getElementById('lblVentaExenta');
  if (lblExento) lblExento.textContent = '$' + exento.toFixed(2);
  document.getElementById('lblIvaCalculado').textContent = '$' + iva.toFixed(2);
  document.getElementById('lblTotalFinal').textContent = '$' + total.toFixed(2);

  document.getElementById('subtotalInput').value = bruto.toFixed(2);
  document.getElementById('descuentoInput').value = desc.toFixed(2);
  document.getElementById('totalInput').value = total.toFixed(2);
}

document.getElementById('inputDescuentoGlobal').addEventListener('input', function() {
  let g = 0, e = 0;
  Object.values(carritoCot).forEach(it => {
    const sub = Math.max(0, (it.cantidad * it.precio) - it.desc);
    if (it.exento) e += sub; else g += sub;
  });
  actualizarTotalesCot(g, e);
});

function setValidezDias(dias, btn) {
  btn.parentElement.querySelectorAll('.days-pill').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const d = new Date();
  d.setDate(d.getDate() + dias);
  document.getElementById('validaHastaInput').value = d.toISOString().slice(0, 10);
}

function appendNota(txt) {
  const el = document.getElementById('notasCotInput');
  const cur = el.value.trim();
  if (!cur.includes(txt)) {
    el.value = cur ? (cur + ' ' + txt) : txt;
  }
}

function setDocTipo(tipo, btn) {
  btn.parentElement.querySelectorAll('.cot-seg-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

function syncClienteInfo() {
  const opt = document.getElementById('clienteSelect').selectedOptions[0];
  document.getElementById('lblClienteInfo').textContent = `${opt.dataset.tel || 'Sin teléfono'} · Tarifa: ${opt.dataset.tipo || 'Público'}`;
}

function enviarWhatsapp() {
  const total = document.getElementById('lblTotalFinal').textContent;
  const cli = document.getElementById('clienteSelect').selectedOptions[0].textContent.trim();
  const texto = encodeURIComponent(`Hola ${cli}, te comparto tu cotización por un total de ${total}. Válida hasta ${document.getElementById('validaHastaInput').value}.`);
  window.open(`https://wa.me/?text=${texto}`, '_blank');
}

async function enviarCotizacion(convertirDespues = false) {
  const ids = Object.keys(carritoCot);
  if (!ids.length) {
    alert('Por favor agregue al menos un producto a la cotización.');
    return;
  }

  const btn = document.getElementById('btnEmitirCot');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

  const items = ids.map(id => ({
    producto_id: carritoCot[id].id,
    nombre: carritoCot[id].nombre,
    cantidad: carritoCot[id].cantidad,
    precio: carritoCot[id].precio,
    subtotal: Math.max(0, (carritoCot[id].cantidad * carritoCot[id].precio) - carritoCot[id].desc)
  }));
  document.getElementById('itemsInput').value = JSON.stringify(items);

  try {
    const formData = new FormData(document.getElementById('formCotizacion'));
    const res = await fetch(document.getElementById('formCotizacion').action, {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    });
    const data = await res.json();
    if (data.ok) {
      window.location.href = convertirDespues ? `{{ route('ventas.nueva') }}` : `/cotizaciones/${data.id}`;
    } else {
      alert(data.error || 'Error al guardar la cotización.');
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Emitir y Guardar Cotización';
    }
  } catch (err) {
    console.error(err);
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Emitir y Guardar Cotización';
  }
}

document.getElementById('formCotizacion').addEventListener('submit', function(e) {
  e.preventDefault();
  enviarCotizacion(false);
});

function guardarYConvertir() {
  enviarCotizacion(true);
}
</script>
@endpush
@endsection
