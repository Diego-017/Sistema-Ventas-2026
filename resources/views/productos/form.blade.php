@extends('layouts.main')
@section('title', $producto ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<style>
.prod-page { padding: 6px 0 30px; }

.prod-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  height: 34px; padding: 0 14px; border-radius: var(--radius, 6px);
  border: 1px solid #bae6fd; background: #f0f9ff; color: #0369a1;
  font-size: 0.82rem; font-weight: 800; line-height: 1.2;
  text-decoration: none; cursor: pointer; white-space: nowrap; transition: .15s;
}
.prod-btn:hover { background: #e0f2fe; border-color: #7dd3fc; color: #0369a1; }
.prod-btn-primary { background: #0284c7; border-color: #0284c7; color: #fff; }
.prod-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #fff; }
.prod-btn-sm { height: 30px; padding: 0 10px; font-size: 0.76rem; }
.prod-btn-block { width: 100%; }
.prod-btn-danger { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
.prod-btn-danger:hover { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
html.dark-mode .prod-btn, body.dark-mode .prod-btn { background: #0c2433; border-color: #1e4e6e; color: #7dd3fc; }
html.dark-mode .prod-btn:hover, body.dark-mode .prod-btn:hover { background: #0e2c3f; border-color: #0369a1; color: #bae6fd; }
html.dark-mode .prod-btn-primary, body.dark-mode .prod-btn-primary { background: #0284c7; border-color: #0284c7; color: #fff; }
html.dark-mode .prod-btn-primary:hover, body.dark-mode .prod-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #fff; }
html.dark-mode .prod-btn-danger, body.dark-mode .prod-btn-danger { background: #3b1a1a; border-color: #5b2525; color: #f87171; }
html.dark-mode .prod-btn-danger:hover, body.dark-mode .prod-btn-danger:hover { background: #4a1f1f; border-color: #7f2d2d; color: #fca5a5; }

.prod-layout {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 20px;
  align-items: start;
}
@media (max-width: 1080px) { .prod-layout { grid-template-columns: 1fr; } }

.prod-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .prod-card, body.dark-mode .prod-card {
  background: #1a1e29;
  border-color: #2c3244;
}

.prod-card-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 16px;
}
.prod-card-title {
  font-size: 1rem;
  font-weight: 800;
  margin: 0;
  color: #0f172a;
  display: flex;
  align-items: center;
  gap: 8px;
}
.prod-card-title i { color: #0284c7; }
html.dark-mode .prod-card-title, body.dark-mode .prod-card-title { color: #f1f5f9; }
html.dark-mode .prod-card-title i, body.dark-mode .prod-card-title i { color: #38bdf8; }

.prod-link-action {
  font-size: 0.78rem;
  font-weight: 800;
  color: #0284c7;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  text-decoration: none;
}
.prod-link-action:hover { color: #0369a1; text-decoration: underline; }
html.dark-mode .prod-link-action, body.dark-mode .prod-link-action { color: #38bdf8; }
html.dark-mode .prod-link-action:hover, body.dark-mode .prod-link-action:hover { color: #7dd3fc; }

.prod-lbl-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 5px;
}
.prod-lbl { font-size: 0.8rem; font-weight: 800; color: #334155; margin: 0; }
html.dark-mode .prod-lbl, body.dark-mode .prod-lbl { color: #cbd5e1; }

.prod-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
.prod-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px; }
@media (max-width: 720px) { .prod-grid-2, .prod-grid-3 { grid-template-columns: 1fr; } }

.prod-hint { font-size: 0.75rem; color: #64748b; margin-top: 4px; display: block; }
.prod-hint.green { color: #10b981; font-weight: 700; }
.prod-muted { color: #64748b; }
.prod-price { color: #0284c7; }
html.dark-mode .prod-hint, body.dark-mode .prod-hint,
html.dark-mode .prod-muted, body.dark-mode .prod-muted { color: #94a3b8; }
html.dark-mode .prod-hint.green, body.dark-mode .prod-hint.green { color: #34d399; }
html.dark-mode .prod-price, body.dark-mode .prod-price { color: #38bdf8; }

.tax-toggle-group {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-wrap: wrap;
}
.tax-pill {
  border: 1px solid #cbd5e1;
  background: #f8f9fc;
  color: #475569;
  font-size: 0.76rem;
  font-weight: 800;
  padding: 4px 10px;
  border-radius: 6px;
  cursor: pointer;
  transition: .15s;
}
.tax-pill:hover { background: #f1f5f9; border-color: #94a3b8; }
.tax-pill.active {
  background: #0284c7;
  color: #ffffff;
  border-color: #0284c7;
}
.tax-pill.active:hover { background: #0369a1; border-color: #0369a1; }
html.dark-mode .tax-pill, body.dark-mode .tax-pill {
  background: #1a1e29;
  color: #cbd5e1;
  border-color: #334155;
}
html.dark-mode .tax-pill:hover, body.dark-mode .tax-pill:hover {
  background: #242938;
  border-color: #475569;
}
html.dark-mode .tax-pill.active, body.dark-mode .tax-pill.active {
  background: #0284c7;
  color: #ffffff;
  border-color: #0284c7;
}
html.dark-mode .tax-pill.active:hover, body.dark-mode .tax-pill.active:hover {
  background: #0369a1;
  border-color: #0369a1;
}
.tax-info-badge {
  background: #f0f9ff;
  color: #0369a1;
  border: 1px solid #bae6fd;
  font-size: 0.74rem;
  font-weight: 800;
  padding: 4px 10px;
  border-radius: 6px;
}
html.dark-mode .tax-info-badge, body.dark-mode .tax-info-badge {
  background: #0c2433;
  color: #7dd3fc;
  border-color: #1e4e6e;
}

.check-tile-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin-bottom: 16px;
}
@media (max-width: 720px) { .check-tile-grid { grid-template-columns: 1fr; } }
.check-tile {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px 12px;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  background: #f8f9fc;
  cursor: pointer;
  transition: .15s;
}
.check-tile:hover { border-color: #bae6fd; background: #f0f9ff; }
html.dark-mode .check-tile, body.dark-mode .check-tile {
  background: #202534;
  border-color: #2c3244;
}
html.dark-mode .check-tile:hover, body.dark-mode .check-tile:hover {
  background: #242938;
  border-color: #334155;
}
.check-tile strong { display: block; font-size: 0.82rem; color: #0f172a; }
.check-tile small { display: block; font-size: 0.72rem; color: #64748b; }
html.dark-mode .check-tile strong, body.dark-mode .check-tile strong { color: #f1f5f9; }
html.dark-mode .check-tile small, body.dark-mode .check-tile small { color: #94a3b8; }

.pres-empty-box {
  border: 1px dashed #cbd5e1;
  border-radius: 10px;
  padding: 12px;
  text-align: center;
  font-size: 0.8rem;
  color: #64748b;
  margin-top: 10px;
}
html.dark-mode .pres-empty-box, body.dark-mode .pres-empty-box { border-color: #334155; color: #94a3b8; }

.upload-zone {
  border: 2px dashed #cbd5e1;
  border-radius: 10px;
  padding: 24px 16px;
  text-align: center;
  cursor: pointer;
  background: #f8f9fc;
  transition: .2s;
}
.upload-zone:hover { border-color: #0284c7; background: #f0f9ff; }
.upload-zone.dragover { border-color:#0284c7; background:#e0f2fe; }
html.dark-mode .upload-zone, body.dark-mode .upload-zone {
  background: #202534;
  border-color: #334155;
}
html.dark-mode .upload-zone:hover, body.dark-mode .upload-zone:hover {
  background: #0c2433;
  border-color: #0284c7;
}
html.dark-mode .upload-zone.dragover, body.dark-mode .upload-zone.dragover {
  background: #0c2433;
  border-color: #0284c7;
}

.ficha-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 7px 0;
  font-size: 0.84rem;
  border-bottom: 1px dashed rgba(148,163,184,0.2);
}
.ficha-row:last-child { border-bottom: none; }
</style>

<div class="prod-page">
  <form id="prodForm"
        action="{{ $producto ? route('productos.actualizar', $producto->id) : route('productos.guardar') }}"
        method="POST" enctype="multipart/form-data">
    @csrf
    @if($producto) @method('PUT') @endif
    <input type="hidden" name="crear_otro" id="crearOtroInput" value="0">
    <input type="hidden" name="combo_items" id="comboItemsInput">
    <input type="hidden" name="presentaciones" id="presentacionesInput">

    {{-- CABECERA --}}
    <div class="page-header" style="margin-bottom:16px">
      <div>
        <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
          <i class="fa-solid fa-box-open"></i> {{ $producto ? 'Editar Producto' : 'Nuevo Producto' }}
        </h1>
      </div>
      <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center">
        <a href="{{ route('productos.index') }}" class="prod-btn">
          <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
        @if(!$producto)
        <button type="button" class="prod-btn" onclick="submitProducto(true)">
          <i class="fa-solid fa-plus"></i> Guardar y crear otro
        </button>
        @endif
        <button type="button" class="prod-btn prod-btn-primary" onclick="submitProducto(false)">
          <i class="fa-solid fa-floppy-disk"></i> {{ $producto ? 'Actualizar Producto' : 'Guardar Producto' }}
        </button>
      </div>
    </div>

    <div class="prod-layout">
      {{-- COLUMNA IZQUIERDA (3 BLOQUES NUMERADOS) --}}
      <div>
        {{-- 1. IDENTIFICACIÓN Y CLASIFICACIÓN --}}
        <div class="prod-card">
          <div class="prod-card-head" style="justify-content:flex-end">
            <button type="button" class="prod-link-action" onclick="toggleBarcode2()">+ Código de barras alterno</button>
          </div>

          <div class="prod-grid-2">
            <div>
              <div class="prod-lbl-row">
                <label class="prod-lbl">SKU / Código interno</label>
              </div>
              <input type="text" name="sku" id="skuInput" class="form-control"
                     value="{{ old('sku', $producto->sku ?? '') }}" placeholder="TECH-001" oninput="syncFicha()">
              @error('sku')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
            </div>

            <div>
              <div class="prod-lbl-row">
                <label class="prod-lbl">Código de barras</label>
              </div>
              <input type="text" name="codigo_barras" id="barcodeInput" class="form-control"
                     value="{{ old('codigo_barras', $producto->codigo_barras ?? '') }}" placeholder="Escanea o genera un código...">
            </div>
          </div>

          <div id="barcode2Wrap" style="display:{{ old('codigo_barras2', $producto->codigo_barras2 ?? '') ? 'block' : 'none' }}; margin-bottom:14px">
            <label class="prod-lbl" style="display:block; margin-bottom:5px">Código de barras alterno</label>
            <input type="text" name="codigo_barras2" class="form-control"
                   value="{{ old('codigo_barras2', $producto->codigo_barras2 ?? '') }}" placeholder="Código de barras secundario (opcional)">
          </div>

          <div style="margin-bottom:14px">
            <label class="prod-lbl" style="display:block; margin-bottom:5px">Nombre del producto <span style="color:#ef4444">*</span></label>
            <input type="text" name="nombre" id="nombreInput" class="form-control" required
                   value="{{ old('nombre', $producto->nombre ?? '') }}" placeholder="Ej: Mouse Inalámbrico Logitech M185 Negro" oninput="syncFicha()">
            @error('nombre')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
          </div>

          <div class="prod-grid-3">
            <div>
              <div class="prod-lbl-row">
                <label class="prod-lbl">Categoría</label>
              </div>
              <select name="categoria_id" id="categoriaSelect" class="form-control" onchange="cargarSubcategorias(this.value); syncFicha()">
                <option value="">— Sin categoría —</option>
                @foreach($categorias as $c)
                  <option value="{{ $c->id }}" {{ old('categoria_id', $producto->categoria_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <div class="prod-lbl-row">
                <label class="prod-lbl">Subcategoría</label>
              </div>
              <select name="subcategoria_id" id="subcategoriaSelect" class="form-control" onchange="syncFicha()">
                <option value="">— Sin subcategoría —</option>
                @foreach($subcategorias ?? [] as $s)
                  <option value="{{ $s->id }}" {{ old('subcategoria_id', $producto->subcategoria_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->nombre }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <div class="prod-lbl-row">
                <label class="prod-lbl">Proveedor principal</label>
              </div>
              <select name="proveedor_id" class="form-control">
                <option value="">Compra directa / Sin proveedor fijo</option>
                @foreach($proveedores as $p)
                  <option value="{{ $p->id }}" {{ old('proveedor_id', $producto->proveedor_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nombre }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div>
            <label class="prod-lbl" style="display:block; margin-bottom:5px">Descripción o especificaciones (opcional)</label>
            <textarea name="descripcion" class="form-control" rows="2" placeholder="Garantía, modelo, compatibilidad o notas visibles en catálogo...">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
          </div>
        </div>

        {{-- 2. PRECIOS, IVA Y MARGEN DE GANANCIA --}}
        @php $esExento = (bool) old('exento', $producto->exento ?? false); @endphp
        <div class="prod-card">
          <div class="prod-card-head" style="justify-content:flex-end">
            <div class="tax-toggle-group">
              <input type="checkbox" name="exento" id="exentoCheck" value="1" style="display:none" {{ $esExento ? 'checked' : '' }}>
              <button type="button" class="tax-pill {{ !$esExento ? 'active' : '' }}" id="btnGravado" onclick="setExento(false)">Gravado (IVA 13%)</button>
              <button type="button" class="tax-pill {{ $esExento ? 'active' : '' }}" id="btnExento" onclick="setExento(true)">Exento (Art. 45/46)</button>
              <span class="tax-info-badge">P. Venta ya incluye IVA</span>
            </div>
          </div>

          <div class="prod-grid-3">
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Precio compra ($ sin IVA)</label>
              <input type="number" name="precio_compra" id="precioCompraInput" step="0.01" min="0" class="form-control"
                     value="{{ old('precio_compra', $producto->precio_compra ?? '0.00') }}" oninput="onCompraOrMargenChange()">
              <span class="prod-hint" id="hintCostoIva">Costo con IVA: $0.00</span>
            </div>

            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Margen (%) — auto-calcula venta</label>
              <div style="position:relative">
                <input type="number" id="margenInput" step="0.1" class="form-control" value="30.0" oninput="onCompraOrMargenChange()" style="padding-right:28px">
                <span style="position:absolute; right:10px; top:8px; color:#94a3b8; font-weight:700">%</span>
              </div>
              <span class="prod-hint green" id="hintMargen">Ganancia: $0.00 · Margen saludable</span>
            </div>

            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Precio venta ($) <span style="color:#ef4444">*</span></label>
              <input type="number" name="precio_venta" id="precioVentaInput" step="0.01" min="0.01" required class="form-control"
                     value="{{ old('precio_venta', $producto->precio_venta ?? '') }}" oninput="onVentaChange()" style="font-weight:800; color:#0284c7">
              <span class="prod-hint" id="hintFinalCliente">Final al cliente: $0.00</span>
              @error('precio_venta')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
            </div>
          </div>

          <div class="prod-grid-3" style="align-items:end; margin-bottom:0">
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Precio mayoreo ($)</label>
              <input type="number" name="precio_mayoreo" id="precioMayoreoInput" step="0.01" min="0" class="form-control"
                     value="{{ old('precio_mayoreo', $producto->precio_mayoreo ?? '0.00') }}" oninput="syncFicha()">
            </div>
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Aplica desde (uds)</label>
              <input type="number" id="mayoreoUdsInput" min="1" class="form-control" value="6">
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:6px">
              <span class="prod-hint" id="hintMargenMayoreo" style="margin:0">Margen mayoreo: 0.0%</span>
              <button type="button" class="prod-link-action" onclick="toggleComision()">+ Configurar comisión</button>
            </div>
          </div>

          <div id="comisionWrap" class="prod-grid-2" style="display:{{ old('tipo_comision', $producto->tipo_comision ?? 'ninguno') !== 'ninguno' ? 'grid' : 'none' }}; margin-top:14px; padding-top:14px; border-top:1px dashed rgba(148,163,184,0.3)">
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Tipo de comisión</label>
              <select name="tipo_comision" id="tipoComision" class="form-control">
                @foreach(['ninguno'=>'Ninguna','porcentaje'=>'% sobre venta','monto_fijo'=>'Monto fijo por venta'] as $val => $label)
                  <option value="{{ $val }}" {{ old('tipo_comision', $producto->tipo_comision ?? 'ninguno') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Valor de la comisión</label>
              <input type="number" name="valor_comision" step="0.01" min="0" class="form-control" value="{{ old('valor_comision', $producto->valor_comision ?? 0) }}">
            </div>
          </div>

          @if($producto)
          <div style="margin-top:14px">
            <label class="prod-lbl" style="display:block; margin-bottom:5px">Motivo del cambio de precio (si aplica)</label>
            <input type="text" name="motivo_cambio_precio" class="form-control" placeholder="Ej: Ajuste por inflación, nuevo proveedor...">
          </div>
          @endif
        </div>

        {{-- 3. INVENTARIO, TRAZABILIDAD Y PRESENTACIONES --}}
        <div class="prod-card">
          <div class="prod-grid-3">
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Stock inicial</label>
              <input type="number" name="stock" id="stockInput" min="0" class="form-control"
                     value="{{ old('stock', $producto->stock ?? 0) }}" oninput="syncFicha()">
            </div>
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Stock mínimo (alerta)</label>
              <input type="number" name="stock_minimo" id="stockMinInput" min="0" class="form-control"
                     value="{{ old('stock_minimo', $producto->stock_minimo ?? 5) }}" oninput="syncFicha()">
            </div>
            <div>
              <label class="prod-lbl" style="display:block; margin-bottom:5px">Unidad de medida base</label>
              <select name="unidad" id="unidadSelect" class="form-control" onchange="syncFicha()">
                @foreach(['unidad','caja','lata','bolsa','kg','lb','litro','metro','par'] as $u)
                  <option value="{{ $u }}" {{ old('unidad', $producto->unidad ?? 'unidad') == $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="check-tile-grid">
            <label class="check-tile">
              <input type="checkbox" id="chkLote" style="margin-top:3px">
              <div>
                <strong>Controlar Lote y Vencimiento</strong>
                <small>Exige lote al registrar compras</small>
              </div>
            </label>

            <label class="check-tile">
              <input type="checkbox" name="activo" value="1" checked style="margin-top:3px">
              <div>
                <strong>Disponible en POS</strong>
                <small>Visible para venta inmediata</small>
              </div>
            </label>

            <label class="check-tile">
              <input type="checkbox" name="es_combo" id="esCombo" value="1" style="margin-top:3px"
                     onchange="document.getElementById('comboBuilder').style.display = this.checked ? 'block' : 'none'"
                     {{ old('es_combo', $producto->es_combo ?? false) ? 'checked' : '' }}>
              <div>
                <strong>Es Combo / Paquete</strong>
                <small>Agrupa otros productos</small>
              </div>
            </label>
          </div>

          {{-- Combo Builder --}}
          <div id="comboBuilder" style="display:{{ old('es_combo', $producto->es_combo ?? false) ? 'block' : 'none' }}; padding:14px; border-radius:8px; border:1px solid rgba(148,163,184,0.3); margin-bottom:16px">
            <label class="prod-lbl" style="display:block; margin-bottom:8px">Componentes del combo</label>
            <div id="comboItemsBody"></div>
            <div style="display:grid; grid-template-columns:1fr 90px 110px; gap:8px; margin-top:8px">
              <select id="comboProductoSelect" class="form-control">
                <option value="">— Elegir producto —</option>
                @foreach($otrosProductos ?? [] as $op)
                  <option value="{{ $op->id }}" data-nombre="{{ $op->nombre }}">{{ $op->nombre }}</option>
                @endforeach
              </select>
              <input type="number" id="comboCantidad" value="1" min="1" class="form-control" placeholder="Cant.">
              <button type="button" class="prod-btn" style="height:38px" onclick="agregarComboItem()">+ Agregar</button>
            </div>
          </div>

          {{-- Presentaciones Adicionales --}}
          <div style="border-top:1px solid rgba(148,163,184,0.2); padding-top:14px">
            <div style="margin-bottom:10px">
              <strong style="font-size:0.86rem; display:block"><i class="fa-solid fa-layer-group prod-muted" style="margin-right:5px"></i> Presentaciones adicionales (empaques de venta)</strong>
            </div>

            <div style="display:grid; grid-template-columns:1.5fr 1fr 1fr 110px; gap:8px; align-items:end">
              <div>
                <label class="prod-lbl" style="display:block; margin-bottom:4px">Nombre de presentación</label>
                <input type="text" id="presNombre" class="form-control" placeholder="Ej: Caja x24, Six Pack">
              </div>
              <div>
                <label class="prod-lbl" style="display:block; margin-bottom:4px">Unidades que contiene</label>
                <input type="number" id="presFactor" value="6" min="0.01" step="0.01" class="form-control">
              </div>
              <div>
                <label class="prod-lbl" style="display:block; margin-bottom:4px">Precio venta ($)</label>
                <input type="number" id="presPrecio" value="0.00" min="0" step="0.01" class="form-control">
              </div>
              <button type="button" class="prod-btn" style="height:38px" onclick="agregarPresentacion()">+ Agregar</button>
            </div>

            <div id="presentacionesBody"></div>
          </div>
        </div>
      </div>

      {{-- COLUMNA DERECHA: IMAGEN + RESUMEN DE FICHA --}}
      <div style="position:sticky; top:20px">
        {{-- IMAGEN DEL PRODUCTO --}}
        <div class="prod-card">
          <div class="prod-card-head" style="margin-bottom:12px">
            <h3 class="prod-card-title"><i class="fa-solid fa-image"></i> Imagen del Producto</h3>
          </div>

          <input type="file" name="imagen" id="imagenInput" accept="image/*" style="display:none" onchange="previewImagen(this)">
          <div class="upload-zone" id="imagenDropZone" onclick="document.getElementById('imagenInput').click()"
               ondragover="event.preventDefault(); this.classList.add('dragover')"
               ondragleave="this.classList.remove('dragover')"
               ondrop="dropImagen(event)">
            <div id="imagenPreviewWrap" style="margin-bottom:10px; display:{{ !empty($producto->imagen) ? 'block' : 'none' }}">
              <img id="imagenPreviewImg" src="{{ !empty($producto->imagen) ? asset('storage/'.$producto->imagen) : '' }}"
                   alt="Vista previa del producto"
                   style="max-height:150px; border-radius:8px; max-width:100%; object-fit:contain">
            </div>
            <div id="imagenPlaceholder" style="display:{{ !empty($producto->imagen) ? 'none' : 'block' }}">
              <i class="fa-solid fa-image" style="font-size:2rem; color:#94a3b8; margin-bottom:8px; display:block"></i>
              <strong style="font-size:0.86rem; display:block">Arrastra una imagen aquí o haz clic</strong>
              <span class="prod-muted" style="font-size:0.75rem; display:block; margin:4px 0 12px">JPG, PNG, WEBP, GIF, BMP, SVG, AVIF o ICO · Máx. 5 MB</span>
            </div>
            <span class="prod-btn prod-btn-sm">
              <i class="fa-solid fa-upload"></i> Seleccionar archivo
            </span>
          </div>
          <div id="imagenNombre" style="font-size:0.75rem; color:#0284c7; font-weight:700; margin-top:8px; display:none"></div>
          @error('imagen')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
        </div>

        {{-- RESUMEN DE FICHA --}}
        <div class="prod-card">
          <div class="prod-card-head" style="margin-bottom:10px; border-bottom:1px solid rgba(148,163,184,0.2); padding-bottom:10px">
            <h3 class="prod-card-title"><i class="fa-solid fa-clipboard-list"></i> Resumen de Ficha</h3>
            <span id="fichaSku" class="prod-muted" style="font-family:monospace; font-size:0.78rem; font-weight:700">{{ $producto->sku ?? 'SIN SKU' }}</span>
          </div>

          <div style="margin-bottom:14px">
            <strong id="fichaNombre" style="font-size:0.95rem; display:block">{{ $producto->nombre ?? 'Nombre del producto' }}</strong>
            <span id="fichaMeta" class="prod-muted" style="font-size:0.76rem">Sin categoría · Unidad</span>
          </div>

          <div style="margin-bottom:12px">
            <div class="ficha-row">
              <span class="prod-muted">Costo compra (c/ IVA)</span>
              <strong id="fichaCosto">$0.00</strong>
            </div>
            <div class="ficha-row">
              <span class="prod-muted">Precio venta público</span>
              <strong id="fichaVenta" class="prod-price">$0.00</strong>
            </div>
            <div class="ficha-row">
              <span class="prod-muted">Ganancia neta / ud</span>
              <strong id="fichaGanancia" style="color:#10b981">$0.00 (0.0%)</strong>
            </div>
            <div class="ficha-row">
              <span class="prod-muted">Régimen fiscal</span>
              <strong id="fichaRegimen">Gravado (IVA 13%)</strong>
            </div>
            <div class="ficha-row">
              <span class="prod-muted">Stock inicial / Mínimo</span>
              <strong id="fichaStock">0 / 5 unidades</strong>
            </div>
            <div class="ficha-row">
              <span class="prod-muted">Presentaciones</span>
              <strong id="fichaPres">0 adicionales</strong>
            </div>
          </div>

          <div id="fichaSalud" style="font-size:0.8rem; font-weight:700; color:#10b981; margin-bottom:14px">
            <i class="fa-solid fa-circle-check"></i> Margen saludable
          </div>

          <button type="button" class="prod-btn prod-btn-primary prod-btn-block" onclick="submitProducto(false)"
                  style="height:42px; margin-bottom:8px">
            <i class="fa-solid fa-floppy-disk"></i> {{ $producto ? 'Actualizar Producto' : 'Guardar Producto' }}
          </button>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px">
            @if(!$producto)
            <button type="button" class="prod-btn prod-btn-sm" onclick="submitProducto(true)">
              Guardar y otro
            </button>
            @endif
            <a href="{{ route('productos.index') }}" class="prod-btn prod-btn-sm" style="{{ $producto ? 'grid-column:1 / -1' : '' }}">
              Cancelar
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

@push('scripts')
<script>
function toggleBarcode2() {
  const el = document.getElementById('barcode2Wrap');
  el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
function toggleComision() {
  const el = document.getElementById('comisionWrap');
  el.style.display = el.style.display === 'none' ? 'grid' : 'none';
}
function autogenerarSku() {
  const rand = Math.floor(100 + Math.random() * 900);
  document.getElementById('skuInput').value = 'PROD-' + rand;
  syncFicha();
}
function generarEan() {
  let code = '741';
  for (let i = 0; i < 9; i++) code += Math.floor(Math.random() * 10);
  let sum = 0;
  for (let i = 0; i < 12; i++) sum += parseInt(code[i]) * (i % 2 === 0 ? 1 : 3);
  const check = (10 - (sum % 10)) % 10;
  document.getElementById('barcodeInput').value = code + check;
}

function previewImagen(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];
  const reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('imagenPreviewImg').src = e.target.result;
    document.getElementById('imagenPreviewWrap').style.display = 'block';
    document.getElementById('imagenPlaceholder').style.display = 'none';
    const nombre = document.getElementById('imagenNombre');
    if (nombre) {
      nombre.textContent = file.name + ' · ' + (file.size / 1024).toFixed(0) + ' KB';
      nombre.style.display = 'block';
    }
  };
  reader.readAsDataURL(file);
}

function dropImagen(event) {
  event.preventDefault();
  const zone = document.getElementById('imagenDropZone');
  zone.classList.remove('dragover');
  const files = event.dataTransfer && event.dataTransfer.files;
  if (!files || !files.length) return;
  const input = document.getElementById('imagenInput');
  const dt = new DataTransfer();
  dt.items.add(files[0]);
  input.files = dt.files;
  previewImagen(input);
}

function setExento(esExento) {
  document.getElementById('exentoCheck').checked = esExento;
  document.getElementById('btnGravado').classList.toggle('active', !esExento);
  document.getElementById('btnExento').classList.toggle('active', esExento);
  onVentaChange();
}

function onCompraOrMargenChange() {
  const compra = Math.max(0, parseFloat(document.getElementById('precioCompraInput').value) || 0);
  const margen = parseFloat(document.getElementById('margenInput').value) || 0;
  const exento = document.getElementById('exentoCheck').checked;
  const costoConIva = exento ? compra : +(compra * 1.13).toFixed(2);
  if (compra > 0) {
    const venta = +(costoConIva * (1 + (margen / 100))).toFixed(2);
    document.getElementById('precioVentaInput').value = venta.toFixed(2);
  }
  syncFicha();
}

function onVentaChange() {
  const compra = Math.max(0, parseFloat(document.getElementById('precioCompraInput').value) || 0);
  const venta  = Math.max(0, parseFloat(document.getElementById('precioVentaInput').value) || 0);
  const exento = document.getElementById('exentoCheck').checked;
  const costoConIva = exento ? compra : +(compra * 1.13).toFixed(2);
  if (costoConIva > 0 && venta > 0) {
    const margen = (((venta - costoConIva) / costoConIva) * 100).toFixed(1);
    document.getElementById('margenInput').value = margen;
  }
  syncFicha();
}

function syncFicha() {
  const sku    = document.getElementById('skuInput').value.trim() || 'SIN SKU';
  const nombre = document.getElementById('nombreInput').value.trim() || 'Nombre del producto';
  const catSel = document.getElementById('categoriaSelect');
  const subSel = document.getElementById('subcategoriaSelect');
  const catTxt = catSel.value ? catSel.selectedOptions[0].textContent : 'Sin categoría';
  const subTxt = subSel.value ? subSel.selectedOptions[0].textContent : '';
  const uniTxt = document.getElementById('unidadSelect').selectedOptions[0].textContent;

  const compra = Math.max(0, parseFloat(document.getElementById('precioCompraInput').value) || 0);
  const venta  = Math.max(0, parseFloat(document.getElementById('precioVentaInput').value) || 0);
  const mayoreo = Math.max(0, parseFloat(document.getElementById('precioMayoreoInput').value) || 0);
  const exento = document.getElementById('exentoCheck').checked;
  const costoConIva = exento ? compra : +(compra * 1.13).toFixed(2);
  const ganancia = venta - costoConIva;
  const pct = costoConIva > 0 ? ((ganancia / costoConIva) * 100) : 0;
  const pctMayoreo = costoConIva > 0 && mayoreo > 0 ? (((mayoreo - costoConIva) / costoConIva) * 100).toFixed(1) : '0.0';

  document.getElementById('hintCostoIva').textContent = (exento ? 'Costo (Exento): $' : 'Costo con IVA: $') + costoConIva.toFixed(2);
  document.getElementById('hintFinalCliente').textContent = 'Final al cliente: $' + venta.toFixed(2);
  document.getElementById('hintMargen').textContent = `Ganancia: $${ganancia.toFixed(2)} · ${pct >= 15 ? 'Margen saludable' : 'Margen bajo'}`;
  document.getElementById('hintMargen').style.color = pct >= 15 ? '#10b981' : '#f59e0b';
  document.getElementById('hintMargenMayoreo').textContent = `Margen mayoreo: ${pctMayoreo}%`;

  document.getElementById('fichaSku').textContent = sku;
  document.getElementById('fichaNombre').textContent = nombre;
  document.getElementById('fichaMeta').textContent = [catTxt, subTxt, uniTxt].filter(Boolean).join(' · ');
  document.getElementById('fichaCosto').textContent = '$' + costoConIva.toFixed(2);
  document.getElementById('fichaVenta').textContent = '$' + venta.toFixed(2);
  document.getElementById('fichaGanancia').textContent = `$${ganancia.toFixed(2)} (${pct.toFixed(1)}%)`;
  document.getElementById('fichaRegimen').textContent = exento ? 'Exento (Art. 45/46)' : 'Gravado (IVA 13%)';

  const st  = document.getElementById('stockInput').value || 0;
  const min = document.getElementById('stockMinInput').value || 0;
  document.getElementById('fichaStock').textContent = `${st} / ${min} unidades`;
  document.getElementById('fichaPres').textContent  = `${presentaciones.length} adicionales`;

  const saludEl = document.getElementById('fichaSalud');
  if (ganancia > 0 && pct >= 15) {
    saludEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> Margen saludable';
    saludEl.style.color = '#10b981';
  } else {
    saludEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Revisar margen';
    saludEl.style.color = '#f59e0b';
  }
}

function submitProducto(crearOtro) {
  document.getElementById('crearOtroInput').value = crearOtro ? '1' : '0';
  document.getElementById('prodForm').requestSubmit();
}

async function cargarSubcategorias(catId){
  const sel = document.getElementById('subcategoriaSelect');
  sel.innerHTML = '<option value="">— Sin subcategoría —</option>';
  if(!catId) return;
  const res = await fetch(`/subcategorias/por-categoria/${catId}`);
  const list = await res.json();
  list.forEach(s => {
    sel.innerHTML += `<option value="${s.id}">${s.nombre}</option>`;
  });
}

// Combos
@php
  $comboItemsIniciales = ($producto ?? null)?->comboItems?->map(fn($i) => [
      'componente_id' => $i->componente_id,
      'nombre'        => $i->componente->nombre ?? '—',
      'cantidad'      => $i->cantidad,
  ])->values() ?? [];
@endphp
let comboItems = @json($comboItemsIniciales);

function renderComboItems(){
  const body = document.getElementById('comboItemsBody');
  if(!comboItems.length){ body.innerHTML = '<p class="prod-hint">Sin componentes agregados.</p>'; }
  else {
    body.innerHTML = '<table class="table table-sm" style="margin:6px 0"><tbody>' + comboItems.map((it,idx) => `
      <tr><td>${it.nombre}</td><td>x${it.cantidad}</td>
      <td style="text-align:right"><button type="button" class="prod-btn prod-btn-sm prod-btn-danger" onclick="quitarComboItem(${idx})"><i class="fa-solid fa-xmark"></i></button></td></tr>
    `).join('') + '</tbody></table>';
  }
  document.getElementById('comboItemsInput').value = JSON.stringify(comboItems);
}
function agregarComboItem(){
  const sel = document.getElementById('comboProductoSelect');
  const cant = parseInt(document.getElementById('comboCantidad').value) || 1;
  if(!sel.value) return;
  comboItems.push({ componente_id: parseInt(sel.value), nombre: sel.selectedOptions[0].dataset.nombre, cantidad: cant });
  sel.value = ''; document.getElementById('comboCantidad').value = 1;
  renderComboItems();
}
function quitarComboItem(idx){ comboItems.splice(idx,1); renderComboItems(); }
renderComboItems();

// Presentaciones
@php
  $presentacionesIniciales = ($producto ?? null)?->presentaciones?->map(fn($p) => [
      'nombre' => $p->nombre, 'factor' => $p->factor, 'precio' => $p->precio,
  ])->values() ?? [];
@endphp
let presentaciones = @json($presentacionesIniciales);

function renderPresentaciones(){
  const body = document.getElementById('presentacionesBody');
  if(!presentaciones.length){
    body.innerHTML = '<div class="pres-empty-box">Sin presentaciones adicionales (solo se venderá por unidad).</div>';
  } else {
    body.innerHTML = '<table class="table table-sm" style="margin-top:10px"><tbody>' + presentaciones.map((p,idx) => `
      <tr><td><strong>${p.nombre}</strong></td><td>${p.factor} uds</td><td>$${parseFloat(p.precio).toFixed(2)}</td>
      <td style="text-align:right"><button type="button" class="prod-btn prod-btn-sm prod-btn-danger" onclick="quitarPresentacion(${idx})"><i class="fa-solid fa-xmark"></i></button></td></tr>
    `).join('') + '</tbody></table>';
  }
  document.getElementById('presentacionesInput').value = JSON.stringify(presentaciones);
  syncFicha();
}
function agregarPresentacion(){
  const nombre = document.getElementById('presNombre').value.trim();
  const factor = parseFloat(document.getElementById('presFactor').value) || 1;
  const precio = parseFloat(document.getElementById('presPrecio').value) || 0;
  if(!nombre) return;
  presentaciones.push({ nombre, factor, precio });
  document.getElementById('presNombre').value = '';
  document.getElementById('presFactor').value = 6;
  document.getElementById('presPrecio').value = '0.00';
  renderPresentaciones();
}
function quitarPresentacion(idx){ presentaciones.splice(idx,1); renderPresentaciones(); }

document.addEventListener('DOMContentLoaded', function() {
  renderPresentaciones();
  onVentaChange();
});
</script>
@endpush
@endsection
