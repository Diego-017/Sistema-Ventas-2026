@extends('layouts.main')
@section('title', $cliente ? 'Editar Cliente: ' . $cliente->nombre : 'Nuevo Cliente')

@section('content')
<style>
.cli-page { padding: 6px 0 30px; }
.cli-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 18px;
}
.cli-title { font-size: 1.55rem; font-weight: 800; margin: 0; color: #0f172a; }
.cli-sub { font-size: 0.85rem; color: #64748b; margin-top: 2px; }
html.dark-mode .cli-title, body.dark-mode .cli-title { color: #f8fafc; }

.cli-nav-pills {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  flex-wrap: wrap;
}
.cli-pill-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  border-radius: 8px;
  font-size: 0.82rem;
  font-weight: 700;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  color: #334155;
  text-decoration: none !important;
  transition: .15s;
}
.cli-pill-btn:hover { background: #f8fafc; color: #0f172a; }
.cli-pill-btn.active {
  background: #0f172a;
  color: #ffffff !important;
  border-color: #0f172a;
}
html.dark-mode .cli-pill-btn, body.dark-mode .cli-pill-btn {
  background: #1a1e29;
  border-color: #2c3244;
  color: #cbd5e1;
}
html.dark-mode .cli-pill-btn.active, body.dark-mode .cli-pill-btn.active {
  background: #2563eb;
  border-color: #2563eb;
  color: #ffffff !important;
}

.cli-layout {
  display: grid;
  grid-template-columns: 1fr 360px;
  gap: 20px;
  align-items: start;
}
@media (max-width: 1080px) { .cli-layout { grid-template-columns: 1fr; } }

.cli-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 18px;
  box-shadow: 0 1px 3px rgba(15,23,42,0.04);
}
html.dark-mode .cli-card, body.dark-mode .cli-card {
  background: #1a1e29;
  border-color: #2c3244;
}
.cli-card-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 16px;
}
.cli-card-title {
  font-size: 1rem;
  font-weight: 800;
  margin: 0;
  color: #0f172a;
  display: flex;
  align-items: center;
  gap: 8px;
}
html.dark-mode .cli-card-title, body.dark-mode .cli-card-title { color: #f1f5f9; }

.cli-seg-group {
  display: inline-flex;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 3px;
  gap: 3px;
}
html.dark-mode .cli-seg-group, body.dark-mode .cli-seg-group {
  background: #12141c;
  border-color: #2c3244;
}
.cli-seg-btn {
  border: none;
  background: transparent;
  padding: 5px 12px;
  border-radius: 6px;
  font-size: 0.78rem;
  font-weight: 700;
  color: #64748b;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.cli-seg-btn.active {
  background: #ffffff;
  color: #0f172a;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}
html.dark-mode .cli-seg-btn.active, body.dark-mode .cli-seg-btn.active {
  background: #2563eb;
  color: #ffffff;
}

.cli-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
.cli-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px; }
.cli-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px; margin-bottom: 14px; }
@media (max-width: 760px) { .cli-grid-2, .cli-grid-3, .cli-grid-4 { grid-template-columns: 1fr; } }

.cli-lbl { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 5px; }
html.dark-mode .cli-lbl, body.dark-mode .cli-lbl { color: #cbd5e1; }

.cli-check-tile {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px 12px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: #f8fafc;
  cursor: pointer;
}
html.dark-mode .cli-check-tile, body.dark-mode .cli-check-tile {
  background: #141822;
  border-color: #2c3244;
}
.cli-check-tile strong { display: block; font-size: 0.82rem; color: #0f172a; }
.cli-check-tile small { display: block; font-size: 0.72rem; color: #64748b; }
html.dark-mode .cli-check-tile strong, body.dark-mode .cli-check-tile strong { color: #f1f5f9; }

.cli-preview-avatar {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  background: #2563eb;
  color: #ffffff;
  font-weight: 900;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.cli-ficha-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 7px 0;
  font-size: 0.84rem;
  border-bottom: 1px dashed rgba(148,163,184,0.22);
}
.cli-ficha-row:last-child { border-bottom: none; }
</style>

<div class="cli-page">
  {{-- CABECERA --}}
  <div class="cli-header">
    <div>
      <h1 class="cli-title">{{ $cliente ? 'Editar Cliente' : 'Nuevo Cliente' }}</h1>
      <div class="cli-sub">Directorio comercial · Documentos tributarios DTE, tarifas y líneas de crédito</div>
    </div>
    <div class="cli-nav-pills">
      <a href="{{ route('clientes.index') }}" class="cli-pill-btn">
        <i class="fa-solid fa-users"></i> Administrar ({{ $totalClientes ?? \App\Models\Cliente::count() }})
      </a>
      <a href="{{ route('clientes.crear') }}" class="cli-pill-btn active">
        <i class="fa-solid fa-user-plus"></i> {{ $cliente ? 'Editando #'.$cliente->id : 'Nuevo Cliente' }}
      </a>
      <a href="{{ route('dashboard') }}" class="cli-pill-btn">
        <i class="fa-solid fa-arrow-left"></i> Inicio
      </a>
    </div>
  </div>

  <form id="cliForm" action="{{ $cliente ? route('clientes.actualizar', $cliente->id) : route('clientes.guardar') }}" method="POST">
    @csrf
    @if($cliente) @method('PUT') @endif
    <input type="hidden" name="crear_otro" id="crearOtroInput" value="0">

    <div class="cli-layout">
      {{-- COLUMNA IZQUIERDA (3 BLOQUES) --}}
      <div>
        {{-- 1. INFORMACIÓN GENERAL Y UBICACIÓN --}}
        <div class="cli-card">
          <div class="cli-card-head">
            <h3 class="cli-card-title">
              <i class="fa-regular fa-user" style="color:#2563eb"></i> 1. Información General y Ubicación
            </h3>
            @php $esEmpresa = !empty(old('nrc', $cliente->nrc ?? '')) || !empty(old('nombre_comercial', $cliente->nombre_comercial ?? '')); @endphp
            <div class="cli-seg-group">
              <button type="button" class="cli-seg-btn {{ !$esEmpresa ? 'active' : '' }}" id="btnPersonaNatural" onclick="setTipoContribuyente('natural')">
                <i class="fa-regular fa-user"></i> Persona Natural
              </button>
              <button type="button" class="cli-seg-btn {{ $esEmpresa ? 'active' : '' }}" id="btnEmpresaCcf" onclick="setTipoContribuyente('empresa')">
                <i class="fa-regular fa-building"></i> Empresa / Contribuyente (CCF)
              </button>
            </div>
          </div>

          <div class="cli-grid-2">
            <div>
              <label class="cli-lbl">Nombre completo / Razón social <span style="color:#ef4444">*</span></label>
              <input type="text" name="nombre" id="cliNombreInput" class="form-control" required
                     value="{{ old('nombre', $cliente->nombre ?? '') }}" placeholder="Ej: Juan Carlos Pérez Martínez" oninput="syncPreview()">
              @error('nombre')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
            </div>
            <div>
              <label class="cli-lbl">Nombre comercial / Alias</label>
              <input type="text" name="nombre_comercial" id="cliComercialInput" class="form-control"
                     value="{{ old('nombre_comercial', $cliente->nombre_comercial ?? '') }}" placeholder="Ej: Comercial El Sol" oninput="syncPreview()">
            </div>
          </div>

          <div class="cli-grid-3">
            <div>
              <label class="cli-lbl">Correo electrónico (DTE)</label>
              <input type="email" name="email" class="form-control"
                     value="{{ old('email', $cliente->email ?? '') }}" placeholder="cliente@correo.com">
              @error('email')<span class="text-danger" style="font-size:0.78rem">{{ $message }}</span>@enderror
            </div>
            <div>
              <label class="cli-lbl">Teléfono / WhatsApp</label>
              <input type="text" name="telefono" class="form-control"
                     value="{{ old('telefono', $cliente->telefono ?? '') }}" placeholder="7123-4567">
            </div>
            <div>
              <label class="cli-lbl">Giro / Actividad económica</label>
              <input type="text" name="giro" class="form-control"
                     value="{{ old('giro', $cliente->giro ?? '') }}" placeholder="Ej: Venta de abarrotes al por mayor">
            </div>
          </div>

          <div style="margin-bottom:14px">
            <label class="cli-lbl">Dirección completa</label>
            <input type="text" name="direccion" class="form-control"
                   value="{{ old('direccion', $cliente->direccion ?? '') }}" placeholder="Calle, Barrio, Avenida, Edificio #...">
          </div>

          <div class="cli-grid-3" style="margin-bottom:0">
            <div>
              <label class="cli-lbl">Departamento</label>
              <input type="text" name="departamento" class="form-control"
                     value="{{ old('departamento', $cliente->departamento ?? 'San Salvador') }}" placeholder="San Salvador">
            </div>
            <div>
              <label class="cli-lbl">Municipio / Distrito</label>
              <input type="text" name="municipio" class="form-control"
                     value="{{ old('municipio', $cliente->municipio ?? 'San Salvador Centro') }}" placeholder="San Salvador Centro">
            </div>
            <div>
              <label class="cli-lbl">Ruta</label>
              <select name="ruta" class="form-control">
                @php $rutaSel = old('ruta', $cliente->ruta ?? ''); @endphp
                <option value="">Sin ruta asignada</option>
                @foreach(($rutas ?? collect()) as $r)
                  <option value="{{ $r->nombre }}" {{ $rutaSel === $r->nombre ? 'selected' : '' }}>{{ $r->nombre }}</option>
                @endforeach
                @if($rutaSel && !collect($rutas ?? [])->pluck('nombre')->contains($rutaSel))
                  <option value="{{ $rutaSel }}" selected>{{ $rutaSel }} (actual)</option>
                @endif
              </select>
            </div>
          </div>
        </div>

        {{-- 2. DATOS FISCALES Y DOCUMENTOS TRIBUTARIOS --}}
        <div class="cli-card">
          <div class="cli-card-head">
            <h3 class="cli-card-title">
              <i class="fa-regular fa-file-lines" style="color:#2563eb"></i> 2. Datos Fiscales y Documentos Tributarios
            </h3>
            <span style="font-size:0.76rem; color:#64748b">Formato automático DUI · NIT · NRC</span>
          </div>

          <div class="cli-grid-4">
            <div>
              <label class="cli-lbl">Documento principal</label>
              <select name="tipo_documento" id="cliTipoDoc" class="form-control">
                @php $tDoc = old('tipo_documento', $cliente->tipo_documento ?? 'dui'); @endphp
                <option value="dui" {{ $tDoc === 'dui' ? 'selected' : '' }}>DUI</option>
                <option value="nit" {{ $tDoc === 'nit' ? 'selected' : '' }}>NIT</option>
                <option value="pasaporte" {{ $tDoc === 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                <option value="carnet_residente" {{ $tDoc === 'carnet_residente' ? 'selected' : '' }}>Carnet Residente</option>
                <option value="otro" {{ $tDoc === 'otro' ? 'selected' : '' }}>Otro</option>
              </select>
            </div>
            <div>
              <label class="cli-lbl">Número de DUI</label>
              <input type="text" name="dui" id="cliDuiInput" class="form-control"
                     value="{{ old('dui', $cliente->dui ?? '') }}" placeholder="00000000-0" oninput="syncPreview()">
            </div>
            <div>
              <label class="cli-lbl">Número de NIT</label>
              <input type="text" name="nit" id="cliNitInput" class="form-control"
                     value="{{ old('nit', $cliente->nit ?? '') }}" placeholder="0000-000000-000-0" oninput="syncPreview()">
            </div>
            <div>
              <label class="cli-lbl">Número de NRC</label>
              <input type="text" name="nrc" id="cliNrcInput" class="form-control"
                     value="{{ old('nrc', $cliente->nrc ?? '') }}" placeholder="000000-0" oninput="syncPreview()">
            </div>
          </div>

          <label class="cli-lbl" style="margin-bottom:8px">Reglas fiscales en facturación DTE</label>
          <div class="cli-grid-3" style="margin-bottom:0">
            <label class="cli-check-tile">
              <input type="checkbox" name="retiene_iva" id="chkRetIva" value="1" onchange="syncPreview()"
                     {{ old('retiene_iva', $cliente->retiene_iva ?? false) ? 'checked' : '' }} style="margin-top:3px">
              <div>
                <strong>Retiene IVA (1%)</strong>
                <small>Gran contribuyente</small>
              </div>
            </label>
            <label class="cli-check-tile">
              <input type="checkbox" name="retiene_renta" id="chkRetRenta" value="1" onchange="syncPreview()"
                     {{ old('retiene_renta', $cliente->retiene_renta ?? false) ? 'checked' : '' }} style="margin-top:3px">
              <div>
                <strong>Retiene Renta</strong>
                <small>Aplica retención ISR</small>
              </div>
            </label>
            <label class="cli-check-tile">
              <input type="checkbox" name="aplica_percepcion" id="chkPerc" value="1" onchange="syncPreview()"
                     {{ old('aplica_percepcion', $cliente->aplica_percepcion ?? false) ? 'checked' : '' }} style="margin-top:3px">
              <div>
                <strong>Aplica Percepción (1%)</strong>
                <small>Entre contribuyentes</small>
              </div>
            </label>
          </div>
        </div>

        {{-- 3. CONDICIONES COMERCIALES, TARIFAS Y CRÉDITO --}}
        @php $tCli = old('tipo', $cliente->tipo ?? 'contado'); @endphp
        <div class="cli-card">
          <div class="cli-card-head">
            <h3 class="cli-card-title">
              <i class="fa-regular fa-credit-card" style="color:#2563eb"></i> 3. Condiciones Comerciales, Tarifas y Crédito
            </h3>
          </div>

          <input type="hidden" name="tipo" id="cliTipoInput" value="{{ $tCli }}">
          <div style="margin-bottom:14px">
            <label class="cli-lbl" style="margin-bottom:6px">Condición de pago</label>
            <div class="cli-seg-group">
              <button type="button" class="cli-seg-btn {{ $tCli === 'contado' ? 'active' : '' }}" id="btnPagoContado" onclick="setCondicionPago('contado')">Contado</button>
              <button type="button" class="cli-seg-btn {{ $tCli === 'credito' ? 'active' : '' }}" id="btnPagoCredito" onclick="setCondicionPago('credito')">Crédito</button>
            </div>
          </div>

          <div id="contadoNotice" style="display:{{ $tCli === 'contado' ? 'block' : 'none' }}; border:1px dashed #cbd5e1; border-radius:8px; padding:10px 14px; font-size:0.8rem; color:#64748b; margin-bottom:14px">
            Cliente configurado solo de <strong>Contado</strong>. Cambia a <strong>Crédito</strong> si deseas autorizar límite y días de plazo.
          </div>

          <div id="creditoFields" class="cli-grid-2" style="display:{{ $tCli === 'credito' ? 'grid' : 'none' }}; margin-bottom:14px">
            <div>
              <label class="cli-lbl">Límite de Crédito ($)</label>
              <input type="number" step="0.01" name="limite_credito" id="cliLimiteInput" class="form-control"
                     value="{{ old('limite_credito', $cliente->limite_credito ?? 0) }}" min="0" oninput="syncPreview()">
            </div>
            <div>
              <label class="cli-lbl">Días de Crédito (Plazo)</label>
              <input type="number" name="dias_credito" id="cliDiasInput" class="form-control"
                     value="{{ old('dias_credito', $cliente->dias_credito ?? 30) }}" min="0" oninput="syncPreview()">
            </div>
          </div>

          <div class="cli-grid-2" style="margin-bottom:0">
            <label class="cli-check-tile">
              <input type="checkbox" name="comisiona" value="1"
                     {{ old('comisiona', $cliente->comisiona ?? false) ? 'checked' : '' }} style="margin-top:3px">
              <div>
                <strong>Genera comisión a vendedor</strong>
                <small>Aplica cálculo en ventas asignadas</small>
              </div>
            </label>
            <label class="cli-check-tile">
              <input type="checkbox" checked style="margin-top:3px" disabled>
              <div>
                <strong>Enviar DTE / PDF por correo al facturar</strong>
                <small>Disponible si se registra correo DTE</small>
              </div>
            </label>
          </div>
        </div>
      </div>

      {{-- COLUMNA DERECHA: VISTA PREVIA EN POS --}}
      <div style="position:sticky; top:20px">
        <div class="cli-card">
          <div class="cli-card-head" style="margin-bottom:14px">
            <h3 class="cli-card-title">
              <i class="fa-solid fa-dollar-sign" style="color:#2563eb"></i> Vista Previa en POS
            </h3>
            <span style="font-size:0.76rem; font-weight:700; color:#10b981">Activo</span>
          </div>

          <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px">
            <div class="cli-preview-avatar" id="prevAvatar">N</div>
            <div>
              <strong id="prevNombre" style="font-size:0.95rem; display:block">{{ $cliente->nombre ?? 'Nombre o Razón Social' }}</strong>
              <span id="prevTipoPersona" style="font-size:0.76rem; color:#64748b">Persona Natural · Consumidor Final</span>
            </div>
          </div>

          <div style="margin-bottom:14px">
            <div class="cli-ficha-row">
              <span style="color:#64748b">Comprobante sugerido</span>
              <strong id="prevDocSugerido" style="color:#2563eb">Factura Consumidor Final</strong>
            </div>
            <div class="cli-ficha-row">
              <span style="color:#64748b">DUI / NIT</span>
              <strong id="prevDocNum">Sin asignar</strong>
            </div>
            <div class="cli-ficha-row">
              <span style="color:#64748b">N.º NRC</span>
              <strong id="prevNrc">No inscrito</strong>
            </div>
            <div class="cli-ficha-row">
              <span style="color:#64748b">Cupo de crédito</span>
              <strong id="prevCredito">Solo Contado</strong>
            </div>
            <div class="cli-ficha-row">
              <span style="color:#64748b">Reglas fiscales</span>
              <strong id="prevReglas">Estándar</strong>
            </div>
          </div>

          <div id="prevAlertNombre" style="font-size:0.78rem; color:#d97706; font-weight:700; margin-bottom:12px; display:{{ !empty($cliente->nombre) ? 'none' : 'block' }}">
            <i class="fa-solid fa-triangle-exclamation"></i> Falta ingresar Nombre o Razón Social
          </div>

          <button type="button" class="btn btn-primary btn-block" onclick="submitCliente(false)"
                  style="width:100%; height:42px; font-weight:800; background:#2563eb; border:none; margin-bottom:8px">
            <i class="fa-solid fa-floppy-disk"></i> {{ $cliente ? 'Guardar Cambios' : 'Registrar Cliente' }}
          </button>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px">
            @if(!$cliente)
            <button type="button" class="btn btn-light" onclick="submitCliente(true)" style="font-weight:700; font-size:0.8rem">
              Guardar y otro
            </button>
            @endif
            <a href="{{ route('clientes.index') }}" class="btn btn-light" style="font-weight:700; font-size:0.8rem; text-align:center; {{ $cliente ? 'grid-column:1 / -1' : '' }}">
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
let tipoContribuyente = '{{ $esEmpresa ? "empresa" : "natural" }}';

function setTipoContribuyente(tipo) {
  tipoContribuyente = tipo;
  document.getElementById('btnPersonaNatural').classList.toggle('active', tipo === 'natural');
  document.getElementById('btnEmpresaCcf').classList.toggle('active', tipo === 'empresa');
  syncPreview();
}

function setCondicionPago(cond) {
  document.getElementById('cliTipoInput').value = cond;
  document.getElementById('btnPagoContado').classList.toggle('active', cond === 'contado');
  document.getElementById('btnPagoCredito').classList.toggle('active', cond === 'credito');
  document.getElementById('contadoNotice').style.display = cond === 'contado' ? 'block' : 'none';
  document.getElementById('creditoFields').style.display = cond === 'credito' ? 'grid' : 'none';
  syncPreview();
}

function syncPreview() {
  const nombre = document.getElementById('cliNombreInput').value.trim();
  const dui    = document.getElementById('cliDuiInput').value.trim();
  const nit    = document.getElementById('cliNitInput').value.trim();
  const nrc    = document.getElementById('cliNrcInput').value.trim();
  const tipo   = document.getElementById('cliTipoInput').value;
  const limite = parseFloat(document.getElementById('cliLimiteInput')?.value || 0);
  const dias   = parseInt(document.getElementById('cliDiasInput')?.value || 30);

  document.getElementById('prevAvatar').textContent = nombre ? nombre[0].toUpperCase() : 'N';
  document.getElementById('prevNombre').textContent = nombre || 'Nombre o Razón Social';
  document.getElementById('prevAlertNombre').style.display = nombre ? 'none' : 'block';

  const esCcf = tipoContribuyente === 'empresa' || nrc.length > 0;
  document.getElementById('prevTipoPersona').textContent = esCcf ? 'Empresa / Contribuyente · CCF' : 'Persona Natural · Consumidor Final';
  document.getElementById('prevDocSugerido').textContent = esCcf ? 'Crédito Fiscal (CCF)' : 'Factura Consumidor Final';

  document.getElementById('prevDocNum').textContent = dui || nit || 'Sin asignar';
  document.getElementById('prevNrc').textContent    = nrc || 'No inscrito';
  document.getElementById('prevCredito').textContent = tipo === 'credito'
    ? `$${limite.toFixed(2)} (${dias} días)`
    : 'Solo Contado';

  const reglas = [];
  if (document.getElementById('chkRetIva').checked) reglas.push('Ret. IVA 1%');
  if (document.getElementById('chkRetRenta').checked) reglas.push('Ret. Renta');
  if (document.getElementById('chkPerc').checked) reglas.push('Perc. 1%');
  document.getElementById('prevReglas').textContent = reglas.length ? reglas.join(', ') : 'Estándar';
}

function submitCliente(crearOtro) {
  document.getElementById('crearOtroInput').value = crearOtro ? '1' : '0';
  document.getElementById('cliForm').requestSubmit();
}

document.addEventListener('DOMContentLoaded', syncPreview);
</script>
@endpush
@endsection
