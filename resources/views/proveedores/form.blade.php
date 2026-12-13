@extends('layouts.main')
@section('title', $proveedor ? 'Editar Proveedor: ' . $proveedor->nombre : 'Nuevo Proveedor')
@section('content')

<style>
.pvf-breadcrumb {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 8px;
  font-size: 0.9rem;
  color: #64748b;
  margin-bottom: 10px;
}
.pvf-breadcrumb a { color: #0284c7; font-weight: 700; text-decoration: none; }
.pvf-breadcrumb a:hover { text-decoration: underline; }
.pvf-breadcrumb .sep { color: #94a3b8; }
.pvf-breadcrumb .current { color: #0f172a; font-weight: 700; }
html.dark-mode .pvf-breadcrumb .current, body.dark-mode .pvf-breadcrumb .current { color: #f1f5f9; }

.pvf-title-bar {
  background: #0284c7;
  color: #fff;
  border-radius: 6px 6px 0 0;
  padding: 10px 18px;
  font-size: 1rem;
  font-weight: 700;
  letter-spacing: .2px;
}
.pvf-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-top: none;
  border-radius: 0 0 6px 6px;
  padding: 22px 22px 18px;
  margin-bottom: 26px;
  overflow: visible;
}
html.dark-mode .pvf-card, body.dark-mode .pvf-card {
  background: #1a1e29;
  border-color: #2c3244;
}

.pvf-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 18px;
}
.pvf-field { min-width: 0; }
.pvf-field.span-2 { grid-column: span 2; }
.pvf-field.span-4 { grid-column: span 4; }
@media (max-width: 1150px) {
  .pvf-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .pvf-field.span-4 { grid-column: span 2; }
}
@media (max-width: 680px) {
  .pvf-grid { grid-template-columns: 1fr; }
  .pvf-field.span-2, .pvf-field.span-4 { grid-column: span 1; }
}

.pvf-label {
  display: block;
  font-size: 0.82rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 6px;
  text-transform: none;
  letter-spacing: 0;
}
html.dark-mode .pvf-label, body.dark-mode .pvf-label { color: #e2e8f0; }
.pvf-label .req { color: #dc2626; }

.pvf-input {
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
.pvf-input::placeholder { color: #94a3b8; }
.pvf-input:focus {
  border-color: #0284c7;
  box-shadow: 0 0 0 3px rgba(2,132,199,.15);
}
.pvf-input.is-invalid { border-color: #dc2626; }
html.dark-mode .pvf-input, body.dark-mode .pvf-input {
  background: #0f1420;
  border-color: #334155;
  color: #f1f5f9;
}

.pvf-section-bar {
  background: #0284c7;
  color: #fff;
  border-radius: 6px 6px 0 0;
  padding: 9px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 0.92rem;
  font-weight: 700;
  margin-top: 26px;
}
.pvf-plus {
  background: transparent;
  border: none;
  color: #fff;
  font-size: 1.15rem;
  font-weight: 700;
  line-height: 1;
  cursor: pointer;
  padding: 2px 6px;
  border-radius: 4px;
}
.pvf-plus:hover { background: rgba(255,255,255,.18); }

.pvf-section-body {
  border: 1px solid #e2e8f0;
  border-top: none;
  border-radius: 0 0 6px 6px;
  background: #fff;
  padding: 16px;
}
html.dark-mode .pvf-section-body, body.dark-mode .pvf-section-body {
  background: #1a1e29;
  border-color: #2c3244;
}

.pvf-contacts { width: 100%; border-collapse: collapse; }
.pvf-contacts thead th {
  background: #0284c7;
  color: #fff;
  text-align: left;
  padding: 9px 10px;
  font-size: 0.8rem;
  font-weight: 800;
  white-space: nowrap;
}
.pvf-contacts thead th:last-child { text-align: center; width: 70px; }
.pvf-contacts tbody td { padding: 7px 6px; vertical-align: middle; }
.pvf-contacts .pvf-input { padding: 7px 10px; font-size: 0.83rem; }
.pvf-del {
  background: #fee2e2;
  color: #b91c1c;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 5px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
.pvf-del:hover { background: #fecaca; }
.pvf-empty {
  text-align: center;
  color: #94a3b8;
  font-size: 0.85rem;
  padding: 18px 10px !important;
}
html.dark-mode .pvf-del, body.dark-mode .pvf-del { background: #3b1d1d; color: #fca5a5; }

.pvf-actions {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  margin-top: 22px;
  padding-top: 16px;
  border-top: 1px solid #e2e8f0;
}
html.dark-mode .pvf-actions, body.dark-mode .pvf-actions { border-color: #2c3244; }
.pvf-btn-save {
  background: #0284c7;
  border: none;
  color: #fff;
  font-weight: 800;
  font-size: 0.88rem;
  padding: 9px 22px;
  border-radius: 5px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.pvf-btn-save:hover { background: #0369a1; }
.pvf-btn-cancel {
  background: #e2e8f0;
  border: none;
  color: #334155;
  font-weight: 700;
  font-size: 0.88rem;
  padding: 9px 20px;
  border-radius: 5px;
  text-decoration: none !important;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.pvf-btn-cancel:hover { background: #cbd5e1; }
html.dark-mode .pvf-btn-cancel, body.dark-mode .pvf-btn-cancel { background: #2c3244; color: #e2e8f0; }

.pvf-errors {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #991b1b;
  border-radius: 6px;
  padding: 12px 16px;
  margin-bottom: 18px;
  font-size: 0.85rem;
}
.pvf-errors ul { margin: 6px 0 0 18px; padding: 0; }
html.dark-mode .pvf-errors, body.dark-mode .pvf-errors {
  background: #2a1616;
  border-color: #7f1d1d;
  color: #fca5a5;
}
</style>

@php
  $editing = (bool) $proveedor;
  $accion  = $editing ? 'Editar Proveedor Avanzado' : 'Agregar Proveedor';

  $departamentosSV = ['Ahuachapán','Santa Ana','Sonsonate','Chalatenango','La Libertad',
                      'San Salvador','Cuscatlán','La Paz','Cabañas','San Vicente',
                      'Usulután','San Miguel','Morazán','La Unión'];

  $deptActual = old('departamento', $proveedor->departamento ?? '');
  $distActual = old('municipio', $proveedor->municipio ?? '');
  $giroActual = old('giro', $proveedor->giro ?? '');
  $tipoDoc    = old('tipo_documento', $proveedor->tipo_documento ?? 'dui');

  $percepcion  = (string) (int) old('aplica_percepcion', (int) ($proveedor->aplica_percepcion ?? 0));
  $retencion   = (string) (int) old('aplica_retencion_renta', (int) ($proveedor->aplica_retencion_renta ?? 0));
  $activoVal   = (string) (int) old('activo', (int) ($proveedor->activo ?? 1));

  $contactRows = old('contactos');
  if ($contactRows === null) {
      $contactRows = $contactos->map(fn ($c) => [
          'nombre'   => $c->nombre,
          'cargo'    => $c->cargo,
          'telefono' => $c->telefono,
          'correo'   => $c->correo,
      ])->all();
  }
  $contactRows = array_values($contactRows);

  $girosLista = collect($giros ?? [])->all();
  if ($giroActual !== '' && !in_array($giroActual, $girosLista, true)) {
      array_unshift($girosLista, $giroActual);
  }
  $municipiosLista = collect($municipios ?? [])->all();
  if ($distActual !== '' && !in_array($distActual, $municipiosLista, true)) {
      array_unshift($municipiosLista, $distActual);
  }
@endphp

<div class="pvf-breadcrumb">
  <a href="{{ route('dashboard') }}">Inicio</a>
  <span class="sep">/</span>
  <a href="{{ route('proveedores.index') }}">Proveedores</a>
  <span class="sep">/</span>
  <span class="current">{{ $accion }}</span>
</div>

<div class="pvf-title-bar">{{ $accion }}</div>

<div class="pvf-card">
  <form action="{{ $editing ? route('proveedores.actualizar', $proveedor->id) : route('proveedores.guardar') }}"
        method="POST" id="pvfProveedorForm" autocomplete="off">
    @csrf
    @if($editing)
      @method('PUT')
    @endif

    @if($errors->any())
      <div class="pvf-errors">
        <strong><i class="fa-solid fa-triangle-exclamation"></i> Revisa los datos:</strong>
        <ul>
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="pvf-grid">
      <div class="pvf-field">
        <label class="pvf-label">Nombre <span class="req">*</span></label>
        <input type="text" name="nombre" class="pvf-input" required maxlength="150"
               value="{{ old('nombre', $proveedor->nombre ?? '') }}" placeholder="NOMBRE DEL PROVEEDOR">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Razón Social</label>
        <input type="text" name="razon_social" class="pvf-input" maxlength="200"
               value="{{ old('razon_social', $proveedor->razon_social ?? '') }}" placeholder="Razón Social">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Dirección</label>
        <input type="text" name="direccion" class="pvf-input" maxlength="500"
               value="{{ old('direccion', $proveedor->direccion ?? '') }}" placeholder="DIRECCIÓN">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Correo</label>
        <input type="email" name="email" class="pvf-input" maxlength="150"
               value="{{ old('email', $proveedor->email ?? '') }}" placeholder="alias@dominio.com">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Teléfono</label>
        <input type="text" name="telefono" class="pvf-input" maxlength="30"
               value="{{ old('telefono', $proveedor->telefono ?? '') }}" placeholder="0000-0000">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Departamento</label>
        <select name="departamento" class="pvf-input">
          <option value="">Seleccione una opción</option>
          @foreach($departamentosSV as $dep)
            <option value="{{ $dep }}" {{ $deptActual === $dep ? 'selected' : '' }}>{{ $dep }}</option>
          @endforeach
          @if($deptActual !== '' && !in_array($deptActual, $departamentosSV, true))
            <option value="{{ $deptActual }}" selected>{{ $deptActual }}</option>
          @endif
        </select>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Distrito</label>
        <input type="text" name="municipio" class="pvf-input" list="pvfDistritos" maxlength="60"
               value="{{ $distActual }}" placeholder="Seleccione una opción">
        <datalist id="pvfDistritos">
          @foreach($municipiosLista as $mun)
            <option value="{{ $mun }}"></option>
          @endforeach
        </datalist>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Documento</label>
        <select name="tipo_documento" class="pvf-input">
          <option value="dui" {{ $tipoDoc === 'dui' ? 'selected' : '' }}>DUI</option>
          <option value="nit" {{ $tipoDoc === 'nit' ? 'selected' : '' }}>NIT</option>
        </select>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Giro</label>
        <select name="giro" class="pvf-input">
          <option value="">Seleccione una opción</option>
          @foreach($girosLista as $g)
            <option value="{{ $g }}" {{ $giroActual === $g ? 'selected' : '' }}>{{ $g }}</option>
          @endforeach
        </select>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">DUI</label>
        <input type="text" name="dui" class="pvf-input" maxlength="30"
               value="{{ old('dui', $proveedor->dui ?? '') }}" placeholder="0000-000000-000-0">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">NIT</label>
        <input type="text" name="nit" class="pvf-input" maxlength="30"
               value="{{ old('nit', $proveedor->nit ?? '') }}" placeholder="0000-000000-000-0">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">NRC</label>
        <input type="text" name="nrc" class="pvf-input" maxlength="30"
               value="{{ old('nrc', $proveedor->nrc ?? '') }}" placeholder="NRC">
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Percepción</label>
        <select name="aplica_percepcion" class="pvf-input">
          <option value="0" {{ $percepcion === '0' ? 'selected' : '' }}>NO</option>
          <option value="1" {{ $percepcion === '1' ? 'selected' : '' }}>SI</option>
        </select>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Retención de Renta</label>
        <select name="aplica_retencion_renta" class="pvf-input">
          <option value="0" {{ $retencion === '0' ? 'selected' : '' }}>NO</option>
          <option value="1" {{ $retencion === '1' ? 'selected' : '' }}>SI</option>
        </select>
      </div>

      <div class="pvf-field">
        <label class="pvf-label">Estado</label>
        <select name="activo" class="pvf-input">
          <option value="1" {{ $activoVal === '1' ? 'selected' : '' }}>Activo</option>
          <option value="0" {{ $activoVal === '0' ? 'selected' : '' }}>Inactivo</option>
        </select>
      </div>
    </div>

    {{-- ─────────── CONTACTOS ─────────── --}}
    <div class="pvf-section-bar">
      <span><i class="fa-solid fa-address-book" style="margin-right:6px"></i> Contactos</span>
      <button type="button" class="pvf-plus" onclick="pvfAddContact()" title="Agregar contacto">+</button>
    </div>
    <div class="pvf-section-body" style="padding:0">
      <table class="pvf-contacts">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Cargo</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Accion</th>
          </tr>
        </thead>
        <tbody id="pvfContactsBody">
          @if(empty($contactRows))
            <tr id="pvfNoContacts">
              <td colspan="5" class="pvf-empty">
                Sin contactos registrados. Usa el botón <strong>+</strong> para agregar uno.
              </td>
            </tr>
          @endif
          @foreach($contactRows as $i => $row)
            <tr class="pvf-contact-row">
              <td>
                <input type="text" class="pvf-input" name="contactos[{{ $i }}][nombre]"
                       value="{{ old("contactos.$i.nombre", $row['nombre'] ?? '') }}" placeholder="Nombre completo" maxlength="120">
              </td>
              <td>
                <input type="text" class="pvf-input" name="contactos[{{ $i }}][cargo]"
                       value="{{ old("contactos.$i.cargo", $row['cargo'] ?? '') }}" placeholder="Cargo" maxlength="100">
              </td>
              <td>
                <input type="text" class="pvf-input" name="contactos[{{ $i }}][telefono]"
                       value="{{ old("contactos.$i.telefono", $row['telefono'] ?? '') }}" placeholder="0000-0000" maxlength="30">
              </td>
              <td>
                <input type="email" class="pvf-input" name="contactos[{{ $i }}][correo]"
                       value="{{ old("contactos.$i.correo", $row['correo'] ?? '') }}" placeholder="correo@dominio.com" maxlength="150">
              </td>
              <td style="text-align:center">
                <button type="button" class="pvf-del" onclick="pvfRemoveContact(this)" title="Eliminar contacto">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- ─────────── CONDICIONES COMERCIALES ─────────── --}}
    <div class="pvf-section-bar">
      <span><i class="fa-solid fa-file-invoice-dollar" style="margin-right:6px"></i> Condiciones Comerciales y Datos Bancarios</span>
    </div>
    <div class="pvf-section-body">
      <div class="pvf-grid">
        <div class="pvf-field">
          <label class="pvf-label">Plazo de Crédito (Días)</label>
          <input type="number" name="dias_credito" class="pvf-input" min="0" max="3650"
                 value="{{ old('dias_credito', $proveedor->dias_credito ?? 30) }}" placeholder="30">
        </div>

        <div class="pvf-field">
          <label class="pvf-label">Límite de Crédito ($)</label>
          <input type="number" step="0.01" min="0" name="limite_credito" class="pvf-input"
                 value="{{ old('limite_credito', $proveedor->limite_credito ?? '0.00') }}" placeholder="0.00">
        </div>

        <div class="pvf-field">
          <label class="pvf-label">Banco para Pagos</label>
          <input type="text" name="banco_nombre" class="pvf-input" maxlength="100"
                 value="{{ old('banco_nombre', $proveedor->banco_nombre ?? '') }}" placeholder="Ej: Banco Agrícola, BAC...">
        </div>

        <div class="pvf-field">
          <label class="pvf-label">Número de Cuenta</label>
          <input type="text" name="numero_cuenta" class="pvf-input" maxlength="100"
                 value="{{ old('numero_cuenta', $proveedor->numero_cuenta ?? '') }}" placeholder="Ej: 001-234567-8">
        </div>

        <div class="pvf-field">
          <label class="pvf-label">Teléfono Secundario / WhatsApp</label>
          <input type="text" name="telefono_secundario" class="pvf-input" maxlength="50"
                 value="{{ old('telefono_secundario', $proveedor->telefono_secundario ?? '') }}" placeholder="0000-0000">
        </div>

        <div class="pvf-field">
          <label class="pvf-label">Sitio Web / Catálogo</label>
          <input type="text" name="sitio_web" class="pvf-input" maxlength="150"
                 value="{{ old('sitio_web', $proveedor->sitio_web ?? '') }}" placeholder="https://www.proveedor.com">
        </div>

        <div class="pvf-field span-2">
          <label class="pvf-label">Notas / Observaciones</label>
          <textarea name="notas" class="pvf-input" rows="2" maxlength="2000"
                    placeholder="Entregas, fletes, descuentos por pronto pago...">{{ old('notas', $proveedor->notas ?? '') }}</textarea>
        </div>
      </div>
    </div>

    <div class="pvf-actions">
      <a href="{{ route('proveedores.index') }}" class="pvf-btn-cancel">
        <i class="fa-solid fa-xmark"></i> Cancelar
      </a>
      <button type="submit" class="pvf-btn-save">
        <i class="fa-solid fa-floppy-disk"></i> Guardar
      </button>
    </div>
  </form>
</div>

@push('scripts')
<script>
let pvfContactIdx = {{ count($contactRows) }};

function pvfEsc(v) {
  return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);
  });
}

function pvfRemoveNoContacts() {
  const empty = document.getElementById('pvfNoContacts');
  if (empty) empty.remove();
}

function pvfEnsureNoContacts() {
  const body = document.getElementById('pvfContactsBody');
  if (!body) return;
  if (body.querySelectorAll('.pvf-contact-row').length === 0) {
    body.innerHTML = '<tr id="pvfNoContacts"><td colspan="5" class="pvf-empty">' +
      'Sin contactos registrados. Usa el botón <strong>+</strong> para agregar uno.</td></tr>';
  }
}

function pvfAddContact(data) {
  data = data || {};
  const body = document.getElementById('pvfContactsBody');
  if (!body) return;
  pvfRemoveNoContacts();

  const i = pvfContactIdx++;
  const tr = document.createElement('tr');
  tr.className = 'pvf-contact-row';
  tr.innerHTML =
    '<td><input type="text" class="pvf-input" name="contactos[' + i + '][nombre]" value="' + pvfEsc(data.nombre) + '" placeholder="Nombre completo" maxlength="120"></td>' +
    '<td><input type="text" class="pvf-input" name="contactos[' + i + '][cargo]" value="' + pvfEsc(data.cargo) + '" placeholder="Cargo" maxlength="100"></td>' +
    '<td><input type="text" class="pvf-input" name="contactos[' + i + '][telefono]" value="' + pvfEsc(data.telefono) + '" placeholder="0000-0000" maxlength="30"></td>' +
    '<td><input type="email" class="pvf-input" name="contactos[' + i + '][correo]" value="' + pvfEsc(data.correo) + '" placeholder="correo@dominio.com" maxlength="150"></td>' +
    '<td style="text-align:center"><button type="button" class="pvf-del" onclick="pvfRemoveContact(this)" title="Eliminar contacto"><i class="fa-solid fa-trash"></i></button></td>';

  body.appendChild(tr);
  const first = tr.querySelector('input');
  if (first) first.focus();
}

function pvfRemoveContact(btn) {
  const tr = btn.closest('tr');
  if (tr) tr.remove();
  pvfEnsureNoContacts();
}
</script>
@endpush

@endsection
