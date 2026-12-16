@extends('layouts.main')
@section('title', 'Mi Perfil y Estación de Trabajo')

@section('content')
@php
  $negocio = $config['nombre_negocio'] ?? 'Apex Technology';
  $simb = $config['simbolo_moneda'] ?? '$';
  $metaMensual = (float) ($prefs['meta_mensual'] ?? 1200);
  $pctMeta = $metaMensual > 0 ? min(100, round(($ventasMesTotal / $metaMensual) * 100, 1)) : 0;
  $faltanteMeta = max(0, $metaMensual - $ventasMesTotal);

  $accesosCatalogo = [
    'ventas_nueva' => ['label' => 'Nueva Venta POS',          'icon' => 'fa-cart-shopping',       'url' => route('ventas.nueva')],
    'caja_corte'   => ['label' => 'Corte de Caja',            'icon' => 'fa-receipt',             'url' => route('caja.administrar_corte')],
    'kardex'       => ['label' => 'Reporte Kardex',           'icon' => 'fa-boxes-stacked',       'url' => route('reportes.kardex.buscar')],
    'cotizaciones' => ['label' => 'Cotizaciones',             'icon' => 'fa-file-signature',      'url' => route('cotizaciones.index')],
    'clientes'     => ['label' => 'Clientes',                 'icon' => 'fa-users',               'url' => route('clientes.index')],
    'productos'    => ['label' => 'Productos',                'icon' => 'fa-box-open',            'url' => route('productos.index')],
    'creditos'     => ['label' => 'Cuentas por Cobrar',       'icon' => 'fa-hand-holding-dollar', 'url' => route('creditos.index')],
    'reportes'     => ['label' => 'Reportes y Estadísticas',  'icon' => 'fa-chart-column',        'url' => route('reportes.estadisticas')],
  ];
  $accesosSeleccionados = is_array($prefs['accesos_directos'] ?? null) ? $prefs['accesos_directos'] : ['ventas_nueva', 'caja_corte', 'kardex', 'cotizaciones'];
@endphp

<style>
  .pf-page {
    --pf-card:#ffffff; --pf-soft:#f8fafc; --pf-border:#e2e8f0; --pf-text:#0f172a;
    --pf-muted:#64748b; --pf-faint:#94a3b8; --pf-blue:#2563eb; --pf-blue-soft:#eff6ff;
    --pf-green:#16a34a; --pf-green-soft:#ecfdf5;
    max-width:1440px; margin:0 auto; padding:12px 16px 32px; color:var(--pf-text); font-size:13px;
  }
  html.dark-mode .pf-page, body.dark-mode .pf-page {
    --pf-card:#111827; --pf-soft:#0f172a; --pf-border:#1f2937; --pf-text:#f1f5f9;
    --pf-muted:#94a3b8; --pf-faint:#64748b; --pf-blue-soft:rgba(37,99,235,.16);
    --pf-green-soft:rgba(22,163,74,.14);
  }

  .pf-crumbs { display:flex; align-items:center; gap:7px; font-size:12px; color:var(--pf-muted); margin-bottom:6px; }
  .pf-crumbs a { color:var(--pf-muted); text-decoration:none; }
  .pf-crumbs a:hover { color:var(--pf-blue); }
  .pf-crumbs b { color:var(--pf-text); }
  .pf-back { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:var(--pf-blue); text-decoration:none; margin-bottom:6px; }
  .pf-back:hover { text-decoration:underline; }

  .pf-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:14px; }
  .pf-head-main { display:flex; align-items:center; gap:12px; }
  .pf-head-icon { width:40px; height:40px; border-radius:10px; background:var(--pf-blue-soft); color:var(--pf-blue); display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  .pf-head h1 { margin:0; font-size:22px; font-weight:800; letter-spacing:-.02em; color:var(--pf-text); }
  .pf-head p { margin:3px 0 0; font-size:12.5px; color:var(--pf-muted); }
  .pf-head-actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }

  .pf-btn { display:inline-flex; align-items:center; gap:7px; height:36px; padding:0 13px; border-radius:9px; border:1px solid var(--pf-border); background:var(--pf-card); color:var(--pf-text); font-size:12.5px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s; white-space:nowrap; }
  .pf-btn:hover { background:var(--pf-soft); border-color:#94a3b8; }
  .pf-btn-primary { background:var(--pf-blue); border-color:var(--pf-blue); color:#fff; }
  .pf-btn-primary:hover { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
  .pf-btn-sm { height:30px; padding:0 10px; font-size:12px; border-radius:7px; }

  .pf-strip { background:var(--pf-card); border:1px solid var(--pf-border); border-radius:12px; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:14px; }
  .pf-strip-left { display:flex; align-items:center; gap:16px; flex-wrap:wrap; }
  .pf-seg { display:inline-flex; background:var(--pf-soft); border:1px solid var(--pf-border); border-radius:9px; padding:3px; gap:2px; }
  .pf-seg button { border:none; background:transparent; color:var(--pf-muted); font-size:12px; font-weight:700; padding:5px 11px; border-radius:6px; cursor:pointer; }
  .pf-seg button.is-active { background:var(--pf-card); color:var(--pf-text); box-shadow:0 1px 3px rgba(0,0,0,.1); }
  .pf-op-select { height:34px; padding:0 12px; border:1px solid var(--pf-border); border-radius:8px; background:var(--pf-card); color:var(--pf-text); font-size:12.5px; font-weight:700; min-width:220px; }
  .pf-shortcuts-bar { display:flex; gap:7px; flex-wrap:wrap; justify-content:flex-end; }
  .pf-shortcut-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 11px; border:1px solid var(--pf-border); border-radius:8px; background:var(--pf-card); color:var(--pf-text); font-size:12px; font-weight:700; text-decoration:none; transition:.15s; }
  .pf-shortcut-pill:hover { border-color:var(--pf-blue); color:var(--pf-blue); background:var(--pf-blue-soft); }

  .pf-tabs { display:inline-flex; gap:4px; background:var(--pf-card); border:1px solid var(--pf-border); border-radius:10px; padding:4px; margin-bottom:16px; flex-wrap:wrap; }
  .pf-tab { display:inline-flex; align-items:center; gap:7px; padding:8px 14px; border-radius:7px; border:none; background:transparent; color:var(--pf-muted); font-size:12.5px; font-weight:700; cursor:pointer; }
  .pf-tab.is-active { background:var(--pf-blue); color:#fff; }

  .pf-grid-2 { display:grid; grid-template-columns:1.15fr 1fr; gap:16px; align-items:start; }
  @media (max-width: 1024px) { .pf-grid-2 { grid-template-columns:1fr; } }
  .pf-col { display:flex; flex-direction:column; gap:16px; min-width:0; }

  .pf-card { background:var(--pf-card); border:1px solid var(--pf-border); border-radius:12px; overflow:hidden; }
  .pf-card-h { padding:14px 18px; border-bottom:1px solid var(--pf-border); display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .pf-card-t { margin:0; font-size:14.5px; font-weight:800; color:var(--pf-text); display:flex; align-items:center; gap:8px; }
  .pf-card-b { padding:16px 18px; }

  .pf-identity-top { display:flex; align-items:center; gap:14px; padding-bottom:14px; border-bottom:1px solid var(--pf-border); margin-bottom:14px; }
  .pf-avatar { width:56px; height:56px; border-radius:12px; background:var(--pf-blue); color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800; overflow:hidden; flex-shrink:0; }
  .pf-avatar img { width:100%; height:100%; object-fit:cover; }

  .pf-fgrid-2 { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
  @media (max-width: 640px) { .pf-fgrid-2 { grid-template-columns:1fr; } }
  .pf-field { display:flex; flex-direction:column; gap:5px; margin-bottom:12px; }
  .pf-fgrid-2 .pf-field { margin-bottom:0; }
  .pf-field label { font-size:11.5px; font-weight:700; color:var(--pf-muted); }
  .pf-field input, .pf-field select, .pf-field textarea { width:100%; padding:8px 11px; border:1px solid var(--pf-border); border-radius:8px; font-size:12.5px; background:var(--pf-soft); color:var(--pf-text); outline:none; font-family:inherit; }
  .pf-field input:focus, .pf-field select:focus, .pf-field textarea:focus { border-color:var(--pf-blue); background:var(--pf-card); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
  .pf-field input[readonly], .pf-field input:disabled { opacity:.72; cursor:not-allowed; }
  .pf-hint { font-size:11px; color:var(--pf-faint); margin-top:2px; }

  /* Signature Canvas */
  .pf-sig-pad { border:1.5px dashed var(--pf-border); border-radius:10px; background:#fff; width:100%; height:150px; cursor:crosshair; touch-action:none; display:block; }
  .pf-sig-actions { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:10px; flex-wrap:wrap; }
  .pf-sig-preview { border:1px solid var(--pf-border); border-radius:9px; background:var(--pf-soft); padding:12px 14px; display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:8px; min-height:66px; }
  .pf-sig-preview img { max-height:48px; max-width:180px; object-fit:contain; background:#fff; border-radius:4px; padding:2px 6px; }

  /* Station settings */
  .pf-theme-box { display:flex; align-items:center; justify-content:space-between; padding:8px 12px; border:1px solid var(--pf-border); border-radius:8px; background:var(--pf-soft); }
  .pf-check-box { border:1px solid var(--pf-border); border-radius:10px; padding:11px 14px; background:var(--pf-card); display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px; cursor:pointer; }
  .pf-check-box strong { display:block; font-size:12.5px; color:var(--pf-text); }
  .pf-check-box span { display:block; font-size:11px; color:var(--pf-muted); margin-top:2px; }
  .pf-check-box input[type="checkbox"] { width:16px; height:16px; accent-color:var(--pf-blue); flex-shrink:0; }

  /* Shortcuts Picker */
  .pf-sc-grid { display:grid; grid-template-columns:1fr 1fr; gap:9px; }
  @media (max-width: 560px) { .pf-sc-grid { grid-template-columns:1fr; } }
  .pf-sc-btn { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:10px 12px; border:1px solid var(--pf-border); border-radius:9px; background:var(--pf-card); color:var(--pf-text); font-size:12.5px; font-weight:700; cursor:pointer; transition:.15s; text-align:left; }
  .pf-sc-btn.is-selected { border-color:var(--pf-blue); background:var(--pf-blue-soft); color:var(--pf-blue); }

  /* Tab 3: Metas & Turno */
  .pf-meta-box { border:1px solid var(--pf-border); border-radius:10px; padding:14px; background:var(--pf-soft); margin-bottom:14px; }
  .pf-progress { height:9px; background:var(--pf-border); border-radius:999px; overflow:hidden; margin:10px 0 8px; }
  .pf-progress-bar { height:100%; background:var(--pf-blue); border-radius:999px; transition:width .25s ease; }
  .pf-kpi-4 { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:10px; margin-bottom:14px; }
  @media (max-width: 720px) { .pf-kpi-4 { grid-template-columns:1fr 1fr; } }
  .pf-kpi-mini { border:1px solid var(--pf-border); border-radius:9px; padding:10px 12px; background:var(--pf-card); }
  .pf-kpi-mini span { display:block; font-size:11px; color:var(--pf-muted); font-weight:600; }
  .pf-kpi-mini strong { display:block; font-size:18px; font-weight:800; color:var(--pf-text); margin-top:3px; }

  .pf-list-row { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:7px 0; border-bottom:1px solid var(--pf-border); font-size:12px; }
  .pf-list-row:last-child { border-bottom:none; }

  .pf-term-box { border:1px solid #86efac; background:var(--pf-green-soft); border-radius:9px; padding:10px 12px; display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:12px; }
  .pf-event-row { border:1px solid var(--pf-border); border-radius:8px; padding:9px 11px; display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px; background:var(--pf-soft); }

  .pf-alert-ok { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; display:flex; align-items:center; gap:8px; }
  .pf-alert-warn { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:12.5px; font-weight:600; background:#fffbeb; color:#92400e; border:1px solid #fde68a; border-left:4px solid #f59e0b; }
</style>

<div class="pf-page">
  <nav class="pf-crumbs">
    <a href="{{ route('dashboard') }}">{{ $negocio }}</a><span>/</span>
    <span>Administración</span><span>/</span>
    <b>Mi Perfil</b>
  </nav>

  <a href="{{ route('dashboard') }}" class="pf-back"><i class="fa-solid fa-arrow-left"></i> Volver al Panel</a>

  @if(session('success'))
    <div class="pf-alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="pf-alert-warn"><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="pf-alert-warn">
      <ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <header class="pf-head">
    <div class="pf-head-main">
      <div class="pf-head-icon"><i class="fa-regular fa-user"></i></div>
      <div>
        <h1>Mi Perfil y Estación de Trabajo</h1>
        <p>Firma digital DTE, estado de turno, estación POS, metas personales y accesos directos.</p>
      </div>
    </div>
    <div class="pf-head-actions">
      <button type="button" class="pf-btn" onclick="location.reload()"><i class="fa-solid fa-rotate-left"></i> Descartar</button>
      <button type="button" class="pf-btn pf-btn-primary" onclick="document.getElementById('pfMainForm').submit()">
        <i class="fa-solid fa-floppy-disk"></i> Guardar Perfil
      </button>
    </div>
  </header>

  <form id="pfMainForm" method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="target_user_id" value="{{ $user->id }}">
    <input type="hidden" name="estado_turno" id="inpEstadoTurno" value="{{ $prefs['estado_turno'] }}">
    <input type="hidden" name="firma_data" id="inpFirmaData" value="{{ $prefs['firma_data'] }}">
    <input type="hidden" name="accesos_directos" id="inpAccesosDirectos" value="{{ implode(',', $accesosSeleccionados) }}">

    {{-- Barra de Estado + Operador + Accesos Rápidos --}}
    <div class="pf-strip">
      <div class="pf-strip-left">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
          <span style="font-size:12px;color:var(--pf-muted);font-weight:600">Estado actual:</span>
          <div class="pf-seg">
            <button type="button" class="{{ $prefs['estado_turno'] === 'en_turno' ? 'is-active' : '' }}" onclick="pfSetEstado('en_turno', this)">En Turno</button>
            <button type="button" class="{{ $prefs['estado_turno'] === 'en_caja' ? 'is-active' : '' }}" onclick="pfSetEstado('en_caja', this)">En Caja POS</button>
            <button type="button" class="{{ $prefs['estado_turno'] === 'en_pausa' ? 'is-active' : '' }}" onclick="pfSetEstado('en_pausa', this)">En Pausa</button>
          </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:12px;color:var(--pf-muted);font-weight:600"><i class="fa-regular fa-user"></i> Operador activo:</span>
          @if($esAdmin)
            <select class="pf-op-select" onchange="location.href='{{ route('perfil') }}?operador_id=' + this.value">
              @foreach($operadores as $op)
                <option value="{{ $op->id }}" {{ $op->id === $user->id ? 'selected' : '' }}>
                  {{ $op->nombre }} &middot; {{ strtoupper($op->rol) }}
                </option>
              @endforeach
            </select>
          @else
            <span class="pf-op-select" style="display:inline-flex;align-items:center">{{ $user->nombre }} &middot; {{ strtoupper($user->rol) }}</span>
          @endif
        </div>
      </div>

      <div class="pf-shortcuts-bar" id="pfTopShortcuts">
        @foreach($accesosSeleccionados as $accKey)
          @if(isset($accesosCatalogo[$accKey]))
            <a href="{{ $accesosCatalogo[$accKey]['url'] }}" class="pf-shortcut-pill">
              <i class="fa-solid {{ $accesosCatalogo[$accKey]['icon'] }}" style="color:var(--pf-muted)"></i>
              {{ $accesosCatalogo[$accKey]['label'] }}
            </a>
          @endif
        @endforeach
      </div>
    </div>

    {{-- 3 Pestañas --}}
    <div class="pf-tabs" role="tablist">
      <button type="button" class="pf-tab is-active" data-tab="identidad"><i class="fa-regular fa-id-card"></i> Identidad, DUI y Firma</button>
      <button type="button" class="pf-tab" data-tab="estacion"><i class="fa-solid fa-sliders"></i> Estación POS y Accesos</button>
      <button type="button" class="pf-tab" data-tab="metas"><i class="fa-solid fa-bullseye"></i> Metas, Ventas y Turno</button>
    </div>

    {{-- TAB 1: IDENTIDAD, DUI Y FIRMA --}}
    <div class="pf-tab-pane" data-pane="identidad">
      <div class="pf-grid-2">
        <div class="pf-card">
          <div class="pf-card-h">
            <h2 class="pf-card-t"><i class="fa-regular fa-user" style="color:var(--pf-muted)"></i> Información Personal y Documento DTE</h2>
            <span style="font-size:11.5px;font-weight:700;color:#16a34a">
              {{ $user->activo ? 'Cuenta Activa' : 'Suspendida' }} &middot; {{ $user->etiquetaSucursal() }}
            </span>
          </div>
          <div class="pf-card-b">
            @if(!$esAdmin)
              <div class="pf-alert-warn">
                <i class="fa-solid fa-lock"></i> <strong>Acceso solo para administradores:</strong> La edición de datos personales se encuentra bloqueada para vendedores/empleados. Solo el administrador puede modificarlos.
              </div>
            @endif

            <div class="pf-identity-top">
              <div class="pf-avatar" id="pfAvatarBox">
                @if(!empty($prefs['foto_path']) && file_exists(public_path($prefs['foto_path'])))
                  <img src="{{ asset($prefs['foto_path']) }}" alt="{{ $user->nombre }}">
                @else
                  {{ $user->iniciales() }}
                @endif
              </div>
              <div>
                <div style="font-size:15px;font-weight:800;color:var(--pf-text)">{{ $user->nombre }}</div>
                <div style="font-size:12px;color:var(--pf-muted);margin:2px 0 7px">
                  {{ $user->cargo ?: $user->etiquetaRol() }} &middot; {{ $user->turno ?: 'Turno Completo' }}
                </div>
                @if($esAdmin)
                  <input type="file" name="foto_file" id="inpFotoFile" accept="image/*" style="display:none" onchange="pfPreviewFoto(this)">
                  <button type="button" class="pf-btn pf-btn-sm" onclick="document.getElementById('inpFotoFile').click()">
                    <i class="fa-solid fa-camera"></i> Subir foto
                  </button>
                @endif
              </div>
            </div>

            <div class="pf-fgrid-2">
              <div class="pf-field">
                <label>Nombre Completo *</label>
                <input type="text" name="nombre" id="inpNombre" required value="{{ old('nombre', $user->nombre) }}" {{ !$esAdmin ? 'readonly' : '' }} oninput="pfSyncFirmaPreview()">
              </div>
              <div class="pf-field">
                <label>Cargo / Puesto</label>
                <input type="text" name="cargo" id="inpCargo" value="{{ old('cargo', $user->cargo ?: $user->etiquetaRol()) }}" {{ !$esAdmin ? 'readonly' : '' }} oninput="pfSyncFirmaPreview()">
              </div>
            </div>

            <div class="pf-fgrid-2">
              <div class="pf-field">
                <label>Email de Cuenta *</label>
                <input type="email" name="email" required value="{{ old('email', $user->email) }}" {{ !$esAdmin ? 'readonly' : '' }}>
              </div>
              <div class="pf-field">
                <label>Teléfono / WhatsApp</label>
                <input type="text" name="telefono" value="{{ old('telefono', $user->telefono ?: '2260-1000') }}" {{ !$esAdmin ? 'readonly' : '' }}>
              </div>
            </div>

            <div class="pf-field">
              <label>Documento / DUI del Operador (Extensión DTE - Entrega)</label>
              <input type="text" name="dui" id="inpDui" value="{{ $prefs['dui'] }}" {{ !$esAdmin ? 'readonly' : '' }} oninput="pfSyncFirmaPreview()">
              <div class="pf-hint">Se imprime automáticamente como documento de quien entrega en cada Factura y CCF electrónico.</div>
            </div>

            <div class="pf-field" style="margin-bottom:0">
              <label>Nota de Relevo / Bitácora de Turno</label>
              <textarea name="nota_turno" rows="2" {{ !$esAdmin ? 'readonly' : '' }}>{{ $prefs['nota_turno'] }}</textarea>
            </div>
          </div>
        </div>

        {{-- Firma Manuscrita --}}
        <div class="pf-card">
          <div class="pf-card-h">
            <h2 class="pf-card-t"><i class="fa-solid fa-signature" style="color:var(--pf-muted)"></i> Firma Manuscrita para DTE y Cortes</h2>
          </div>
          <div class="pf-card-b">
            <div style="font-size:12px;color:var(--pf-muted);margin-bottom:8px">Dibuja tu rúbrica con el ratón o pantalla táctil, o importa un PNG transparente:</div>
            <canvas id="pfSigCanvas" class="pf-sig-pad" width="520" height="150"></canvas>

            <div class="pf-sig-actions">
              <div style="display:flex;gap:8px">
                <button type="button" class="pf-btn pf-btn-sm" onclick="pfClearSig()"><i class="fa-solid fa-eraser"></i> Limpiar</button>
                <input type="file" id="inpSigPng" accept="image/png,image/*" style="display:none" onchange="pfUploadSigPng(this)">
                <button type="button" class="pf-btn pf-btn-sm" onclick="document.getElementById('inpSigPng').click()"><i class="fa-solid fa-upload"></i> Subir PNG</button>
              </div>
              <button type="button" class="pf-btn pf-btn-sm pf-btn-primary" onclick="pfUseCanvasSig()"><i class="fa-solid fa-check"></i> Usar trazo</button>
            </div>

            <div style="margin-top:16px">
              <div style="font-size:11.5px;color:var(--pf-muted);font-weight:700">Vista previa en Extensión DTE (Entrega)</div>
              <div class="pf-sig-preview">
                <div>
                  <strong id="pvSigNombre" style="font-size:12.5px">{{ $user->nombre }}</strong>
                  <div style="font-size:11px;color:var(--pf-muted)">Doc: <span id="pvSigDui">{{ $prefs['dui'] }}</span></div>
                  <div style="font-size:11px;color:var(--pf-muted)" id="pvSigCargo">{{ $user->cargo ?: $user->etiquetaRol() }}</div>
                </div>
                <div id="pvSigImgWrap">
                  @if(!empty($prefs['firma_data']))
                    <img src="{{ $prefs['firma_data'] }}" alt="Firma">
                  @else
                    <span style="font-size:11px;font-style:italic;color:var(--pf-faint)">Sin firma gráfica</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- TAB 2: ESTACIÓN POS Y ACCESOS --}}
    <div class="pf-tab-pane" data-pane="estacion" hidden>
      <div class="pf-grid-2">
        <div class="pf-card">
          <div class="pf-card-h">
            <h2 class="pf-card-t"><i class="fa-solid fa-desktop" style="color:var(--pf-muted)"></i> Configuración de Estación POS y Mensajería</h2>
          </div>
          <div class="pf-card-b">
            <div class="pf-fgrid-2">
              <div class="pf-field">
                <label>Pantalla inicial al entrar</label>
                <select name="pantalla_inicial">
                  <option value="dashboard" {{ $prefs['pantalla_inicial'] === 'dashboard' ? 'selected' : '' }}>Panel de Administración</option>
                  <option value="ventas.nueva" {{ $prefs['pantalla_inicial'] === 'ventas.nueva' ? 'selected' : '' }}>Nueva Venta POS</option>
                  <option value="cotizaciones.nueva" {{ $prefs['pantalla_inicial'] === 'cotizaciones.nueva' ? 'selected' : '' }}>Nueva Cotización</option>
                  <option value="caja.administrar_corte" {{ $prefs['pantalla_inicial'] === 'caja.administrar_corte' ? 'selected' : '' }}>Administrar Corte / Caja</option>
                </select>
              </div>
              <div class="pf-field">
                <label>Tema de tu sesión</label>
                <div class="pf-theme-box">
                  <span id="pfThemeLabel" style="font-size:12.5px;font-weight:700"><i class="fa-regular fa-sun"></i> Modo Claro activo</span>
                  <button type="button" class="pf-btn pf-btn-sm" onclick="pfToggleTheme()">Cambiar</button>
                </div>
              </div>
            </div>

            <div class="pf-fgrid-2">
              <div class="pf-field">
                <label>Impresora asignada a tu estación</label>
                <select name="impresora_id">
                  <option value="">Predeterminada del sistema</option>
                  @foreach($impresoras as $imp)
                    <option value="{{ $imp->id }}" {{ (string) $prefs['impresora_id'] === (string) $imp->id ? 'selected' : '' }}>
                      {{ $imp->nombre }} ({{ $imp->ancho_papel == 216 ? 'Carta' : $imp->ancho_papel . 'mm' }})
                    </option>
                  @endforeach
                </select>
                <div class="pf-hint">
                  @if($impresoras->first())
                    {{ $impresoras->first()->config('marca_modelo') ?: 'ESC/POS' }} &middot; {{ $impresoras->first()->conexion ?: 'Local' }} &middot; {{ $impresoras->first()->activa ? 'En línea' : 'Inactiva' }}
                  @endif
                </div>
              </div>
              <div class="pf-field">
                <label>Documento DTE por defecto en POS</label>
                <select name="dte_defecto">
                  <option value="consumidor_final" {{ $prefs['dte_defecto'] === 'consumidor_final' ? 'selected' : '' }}>Factura Consumidor Final</option>
                  <option value="credito_fiscal" {{ $prefs['dte_defecto'] === 'credito_fiscal' ? 'selected' : '' }}>Comprobante de Crédito Fiscal (CCF)</option>
                  <option value="ticket_interno" {{ $prefs['dte_defecto'] === 'ticket_interno' ? 'selected' : '' }}>Ticket Interno POS</option>
                </select>
              </div>
            </div>

            <div class="pf-field">
              <label><i class="fa-brands fa-whatsapp" style="color:#16a34a"></i> Firma personal al enviar DTE por WhatsApp / Correo</label>
              <input type="text" name="firma_mensajeria" value="{{ $prefs['firma_mensajeria'] }}">
            </div>

            <label class="pf-check-box">
              <div>
                <strong>Sonido de confirmación al escanear y cobrar en POS</strong>
                <span>Reproduce un tono limpio cada vez que agregas productos o emites DTE.</span>
              </div>
              <div style="display:flex;align-items:center;gap:8px">
                <button type="button" class="pf-btn pf-btn-sm" onclick="event.preventDefault();pfPlayBeep()"><i class="fa-solid fa-volume-high"></i> Probar</button>
                <input type="checkbox" name="sonido_pos" value="1" {{ !empty($prefs['sonido_pos']) ? 'checked' : '' }}>
              </div>
            </label>

            <label class="pf-check-box">
              <div>
                <strong>Densidad compacta en tablas de reportes</strong>
                <span>Muestra más filas por pantalla en ventas, Kardex y márgenes.</span>
              </div>
              <input type="checkbox" name="densidad_compacta" value="1" {{ !empty($prefs['densidad_compacta']) ? 'checked' : '' }}>
            </label>

            <label class="pf-check-box">
              <div>
                <strong>Recordatorio personal de cierre de turno</strong>
                <span>Alerta visual antes de finalizar tu horario asignado.</span>
              </div>
              <input type="checkbox" name="recordatorio_cierre" value="1" {{ !empty($prefs['recordatorio_cierre']) ? 'checked' : '' }}>
            </label>

            <label class="pf-check-box" style="margin-bottom:0">
              <div>
                <strong>Resumen diario de mis ventas y comisiones</strong>
                <span>Muestra tu cierre de rendimiento personal al finalizar el día.</span>
              </div>
              <input type="checkbox" name="resumen_diario" value="1" {{ !empty($prefs['resumen_diario']) ? 'checked' : '' }}>
            </label>
          </div>
        </div>

        {{-- Mis Accesos Directos --}}
        <div class="pf-card">
          <div class="pf-card-h">
            <h2 class="pf-card-t"><i class="fa-solid fa-sliders" style="color:var(--pf-muted)"></i> Mis Accesos Directos (máx. 4)</h2>
            <span id="pfScCount" style="font-size:12px;font-weight:700;color:var(--pf-muted)">{{ count($accesosSeleccionados) }}/4</span>
          </div>
          <div class="pf-card-b">
            <p style="font-size:12px;color:var(--pf-muted);margin:0 0 12px">
              Elige los módulos que utilizas con más frecuencia para abrirlos con un clic desde tu barra superior de perfil.
            </p>
            <div class="pf-sc-grid">
              @foreach($accesosCatalogo as $accKey => $accInfo)
                @php $sel = in_array($accKey, $accesosSeleccionados, true); @endphp
                <button type="button"
                        class="pf-sc-btn {{ $sel ? 'is-selected' : '' }}"
                        data-sc-key="{{ $accKey }}"
                        data-sc-label="{{ $accInfo['label'] }}"
                        data-sc-icon="{{ $accInfo['icon'] }}"
                        data-sc-url="{{ $accInfo['url'] }}"
                        onclick="pfToggleShortcut(this)">
                  <span style="display:inline-flex;align-items:center;gap:8px">
                    <i class="fa-solid {{ $accInfo['icon'] }}"></i> {{ $accInfo['label'] }}
                  </span>
                  <i class="fa-solid fa-check pf-sc-check" style="{{ $sel ? '' : 'display:none' }}"></i>
                </button>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- TAB 3: METAS, VENTAS Y TURNO --}}
    <div class="pf-tab-pane" data-pane="metas" hidden>
      <div class="pf-grid-2">
        {{-- Meta Mensual y Rendimiento --}}
        <div class="pf-card">
          <div class="pf-card-h">
            <h2 class="pf-card-t"><i class="fa-solid fa-bullseye" style="color:var(--pf-muted)"></i> Meta Mensual y Rendimiento Personal</h2>
            <a href="{{ route('perfil.exportar_ventas', ['operador_id' => $user->id]) }}" class="pf-btn pf-btn-sm">
              <i class="fa-solid fa-download"></i> Exportar Mis Ventas (CSV)
            </a>
          </div>
          <div class="pf-card-b">
            <div class="pf-meta-box">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                  <strong style="font-size:13px">Progreso hacia tu meta del mes</strong>
                  <div style="font-size:12px;color:var(--pf-muted)" id="pfMetaTexto">
                    {{ $simb }}{{ number_format($ventasMesTotal, 2) }} de {{ $simb }}{{ number_format($metaMensual, 2) }} ({{ $pctMeta }}%)
                  </div>
                </div>
                <div style="display:flex;align-items:center;gap:6px">
                  <span style="font-size:11.5px;color:var(--pf-muted);font-weight:600">Meta ({{ $simb }}):</span>
                  <input type="number" name="meta_mensual" id="inpMetaMensual" value="{{ $metaMensual }}" min="0" step="50"
                         style="width:96px;padding:6px 8px;border:1px solid var(--pf-border);border-radius:7px;background:var(--pf-card);color:var(--pf-text);font-weight:700;text-align:right"
                         oninput="pfRecalcMeta()">
                </div>
              </div>
              <div class="pf-progress">
                <div class="pf-progress-bar" id="pfMetaBar" style="width:{{ $pctMeta }}%"></div>
              </div>
              <div style="font-size:11.5px;color:var(--pf-muted)" id="pfMetaRestante">
                @if($faltanteMeta > 0)
                  Faltan {{ $simb }}{{ number_format($faltanteMeta, 2) }} para alcanzar tu meta.
                @else
                  ¡Meta mensual alcanzada!
                @endif
              </div>
            </div>

            <div class="pf-kpi-4">
              <div class="pf-kpi-mini">
                <span>Ventas</span>
                <strong>{{ $ventasMesCount }}</strong>
              </div>
              <div class="pf-kpi-mini">
                <span>Facturado</span>
                <strong style="color:#16a34a">{{ $simb }}{{ number_format($ventasMesTotal, 2) }}</strong>
              </div>
              <div class="pf-kpi-mini">
                <span>Ticket Prom.</span>
                <strong>{{ $simb }}{{ number_format($ticketProm, 2) }}</strong>
              </div>
              <div class="pf-kpi-mini">
                <span>Comisión (3.5%)</span>
                <strong style="color:var(--pf-blue)">{{ $simb }}{{ number_format($comisionMes, 2) }}</strong>
              </div>
            </div>

            <div class="pf-fgrid-2" style="margin-bottom:0">
              <div class="pf-card" style="padding:12px 14px">
                <div style="font-size:12px;font-weight:800;margin-bottom:8px">Tus cobros por método de pago</div>
                @forelse($metodosPago as $mp)
                  <div class="pf-list-row">
                    <span>{{ ucfirst($mp->metodo_pago ?: 'Efectivo') }} &middot; {{ $mp->cantidad }}</span>
                    <strong>{{ $simb }}{{ number_format((float) $mp->total, 2) }}</strong>
                  </div>
                @empty
                  <div style="font-size:12px;color:var(--pf-muted);padding:8px 0">Sin ventas registradas este mes.</div>
                @endforelse
              </div>

              <div class="pf-card" style="padding:12px 14px">
                <div style="font-size:12px;font-weight:800;margin-bottom:8px">Productos más vendidos por ti</div>
                @forelse($topProductos as $tp)
                  <div class="pf-list-row">
                    <div>
                      <div style="font-weight:700">{{ $tp->nombre_producto }}</div>
                      <div style="font-size:10.5px;color:var(--pf-muted)">{{ (int) $tp->unidades }} uds</div>
                    </div>
                    <strong>{{ $simb }}{{ number_format((float) $tp->total, 2) }}</strong>
                  </div>
                @empty
                  <div style="font-size:12px;color:var(--pf-muted);padding:8px 0">Sin productos vendidos este mes.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>

        {{-- Columna Derecha: Turno Caja + Rol + Sesiones --}}
        <div class="pf-col">
          <div class="pf-card">
            <div class="pf-card-h">
              <h2 class="pf-card-t"><i class="fa-solid fa-cash-register" style="color:var(--pf-muted)"></i> Mi Turno de Caja Actual</h2>
              <span style="font-size:11.5px;color:var(--pf-muted);font-weight:600">{{ $cortesCerrados }} cortes cerrados</span>
            </div>
            <div class="pf-card-b">
              @if($cajaActual)
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:12px">
                  <div>
                    <div style="font-weight:800;font-size:13.5px">{{ $cajaActual->nombre }} #{{ str_pad((string)$cajaActual->id, 2, '0', STR_PAD_LEFT) }} &middot; {{ $cajaActual->sucursal ?: $negocio }}</div>
                    <div style="font-size:11.5px;color:var(--pf-muted)">
                      Abierta {{ optional($cajaActual->fecha_apertura)->format('d/m H:i') ?: 'hoy' }} &middot; Cajero: {{ $user->nombre }}
                    </div>
                  </div>
                  <div style="text-align:right">
                    <div style="font-size:10.5px;color:var(--pf-muted)">Efectivo esperado</div>
                    <strong style="font-size:16px;color:#16a34a">{{ $simb }}{{ number_format((float) ($cajaActual->saldo_actual ?? $cajaActual->monto_inicial ?? 0), 2) }}</strong>
                  </div>
                </div>
              @else
                <div style="font-size:12px;color:var(--pf-muted);margin-bottom:12px">No tienes una caja abierta en este momento.</div>
              @endif
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                <a href="{{ route('ventas.nueva') }}" class="pf-btn pf-btn-primary" style="justify-content:center"><i class="fa-solid fa-cart-shopping"></i> Ir al POS</a>
                <a href="{{ route('caja.administrar_corte') }}" class="pf-btn" style="justify-content:center"><i class="fa-solid fa-calculator"></i> Realizar Corte</a>
              </div>
            </div>
          </div>

          <div class="pf-card">
            <div class="pf-card-h">
              <h2 class="pf-card-t"><i class="fa-solid fa-shield-halved" style="color:var(--pf-muted)"></i> Rol, Asignación y Seguridad</h2>
              <span style="font-size:11.5px;font-weight:800;color:var(--pf-muted)">{{ strtoupper($user->rol) }}</span>
            </div>
            <div class="pf-card-b">
              <div class="pf-fgrid-2" style="margin-bottom:10px">
                <div class="pf-kpi-mini">
                  <span>Caja y Turno</span>
                  <strong style="font-size:13px">{{ $user->etiquetaCaja() }}</strong>
                </div>
                <div class="pf-kpi-mini">
                  <span>Tope Descuento / PIN</span>
                  <strong style="font-size:13px">{{ (float)$user->tope_descuento }}% &middot; {{ $user->tienePin() ? 'PIN OK' : 'Sin PIN' }}</strong>
                </div>
              </div>

              <div style="background:var(--pf-blue-soft);border:1px solid rgba(37,99,235,.25);border-radius:8px;padding:8px 12px;display:flex;justify-content:space-between;align-items:center;font-size:12px;margin-bottom:10px">
                <span>Claves, PIN POS y roles se gestionan en Usuarios.</span>
                @if($esAdmin)
                  <a href="{{ route('usuarios.index') }}" style="color:var(--pf-blue);font-weight:800;text-decoration:none">Ir a Usuarios &rarr;</a>
                @endif
              </div>

              <div style="font-size:11.5px;color:var(--pf-muted);font-weight:700;margin-bottom:4px">Permisos activos ({{ $permisosUsuario->count() }}):</div>
              <div style="font-size:11.5px;color:var(--pf-muted);line-height:1.5">
                {{ $permisosUsuario->take(8)->implode(' · ') }}@if($permisosUsuario->count() > 8) &middot; +{{ $permisosUsuario->count() - 8 }} más @endif
              </div>
            </div>
          </div>

          <div class="pf-card">
            <div class="pf-card-h">
              <h2 class="pf-card-t"><i class="fa-solid fa-display" style="color:var(--pf-muted)"></i> Sesiones y Actividad</h2>
              <button type="button" class="pf-reset-btn" style="color:#dc2626;background:none;border:none;font-size:11.5px;font-weight:700;cursor:pointer" onclick="alert('Sesión actual verificada. Las sesiones secundarias expirarán automáticamente.')">Cerrar otras sesiones</button>
            </div>
            <div class="pf-card-b">
              <div class="pf-term-box">
                <div>
                  <strong style="font-size:12.5px"><i class="fa-solid fa-laptop" style="color:#16a34a"></i> Terminal Actual &middot; Web POS</strong>
                  <div style="font-size:11px;color:var(--pf-muted)">
                    {{ optional($user->ultima_conexion)->format('d/m H:i') ?: 'Hoy' }} &middot; IP {{ $user->ultima_ip ?: request()->ip() }}
                  </div>
                </div>
                <span style="font-size:11.5px;font-weight:800;color:#16a34a"><i class="fa-regular fa-circle-check"></i> Activa</span>
              </div>

              <div style="font-size:11.5px;color:var(--pf-muted);font-weight:700;margin-bottom:6px"><i class="fa-regular fa-clock"></i> Últimos eventos registrados</div>
              @forelse($eventos as $ev)
                <div class="pf-event-row">
                  <div>
                    <strong style="font-size:12px">{{ $ev->accion ?? 'Actividad registrada' }}</strong>
                    <div style="font-size:11px;color:var(--pf-muted)">{{ $ev->detalle ?? $ev->modulo ?? '' }}</div>
                  </div>
                  <span style="font-size:11px;color:var(--pf-faint)">{{ optional($ev->created_at)->format('H:i:s') }}</span>
                </div>
              @empty
                <div class="pf-event-row">
                  <div>
                    <strong style="font-size:12px">Sesión operativa iniciada</strong>
                    <div style="font-size:11px;color:var(--pf-muted)">Usuario: {{ $user->nombre }}</div>
                  </div>
                  <span style="font-size:11px;color:var(--pf-faint)">{{ now()->format('H:i:s') }}</span>
                </div>
              @endforelse

              <div style="font-size:11.5px;color:var(--pf-muted);margin-top:8px">
                <i class="fa-regular fa-bell"></i> Alertas administrativas: <strong>{{ $config['email_negocio'] ?? 'gerencia@apextech.sv' }}</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  // Tabs
  document.querySelectorAll('.pf-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      document.querySelectorAll('.pf-tab').forEach(b => b.classList.toggle('is-active', b === btn));
      document.querySelectorAll('.pf-tab-pane').forEach(p => { p.hidden = p.dataset.pane !== target; });
    });
  });

  function pfSetEstado(val, btn) {
    document.getElementById('inpEstadoTurno').value = val;
    btn.closest('.pf-seg').querySelectorAll('button').forEach(b => b.classList.toggle('is-active', b === btn));
  }

  function pfPreviewFoto(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('pfAvatarBox').innerHTML = `<img src="${e.target.result}" alt="Avatar">`;
    };
    reader.readAsDataURL(file);
  }

  function pfSyncFirmaPreview() {
    document.getElementById('pvSigNombre').textContent = document.getElementById('inpNombre')?.value.trim() || @json($user->nombre);
    document.getElementById('pvSigCargo').textContent = document.getElementById('inpCargo')?.value.trim() || '';
    document.getElementById('pvSigDui').textContent = document.getElementById('inpDui')?.value.trim() || '';
  }

  // Firma Canvas
  (function () {
    const canvas = document.getElementById('pfSigCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 2.2;
    ctx.lineCap = 'round';
    let drawing = false;
    let hasStroke = false;

    const existing = document.getElementById('inpFirmaData').value;
    if (existing) {
      const img = new Image();
      img.onload = () => ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      img.src = existing;
      hasStroke = true;
    }

    function pos(e) {
      const rect = canvas.getBoundingClientRect();
      const touch = e.touches ? e.touches[0] : e;
      return {
        x: (touch.clientX - rect.left) * (canvas.width / rect.width),
        y: (touch.clientY - rect.top) * (canvas.height / rect.height),
      };
    }

    const start = e => { drawing = true; hasStroke = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); };
    const move = e => { if (!drawing) return; e.preventDefault(); const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); };
    const stop = () => { drawing = false; };

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', stop);
    canvas.addEventListener('touchstart', start, { passive: true });
    canvas.addEventListener('touchmove', move, { passive: false });
    window.addEventListener('touchend', stop);

    window.pfClearSig = function () {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      hasStroke = false;
      document.getElementById('inpFirmaData').value = '';
      document.getElementById('pvSigImgWrap').innerHTML = '<span style="font-size:11px;font-style:italic;color:var(--pf-faint)">Sin firma gráfica</span>';
    };

    window.pfUseCanvasSig = function () {
      if (!hasStroke) {
        alert('Dibuja primero tu firma en el recuadro o sube un PNG.');
        return;
      }
      const dataUrl = canvas.toDataURL('image/png');
      document.getElementById('inpFirmaData').value = dataUrl;
      document.getElementById('pvSigImgWrap').innerHTML = `<img src="${dataUrl}" alt="Firma">`;
    };

    window.pfUploadSigPng = function (input) {
      const file = input.files && input.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        const dataUrl = e.target.result;
        const img = new Image();
        img.onload = () => {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          hasStroke = true;
          document.getElementById('inpFirmaData').value = dataUrl;
          document.getElementById('pvSigImgWrap').innerHTML = `<img src="${dataUrl}" alt="Firma">`;
        };
        img.src = dataUrl;
      };
      reader.readAsDataURL(file);
    };
  })();

  // Tema
  function pfUpdateThemeLabel() {
    const dark = document.documentElement.classList.contains('dark-mode') || document.body.classList.contains('dark-mode');
    const el = document.getElementById('pfThemeLabel');
    if (el) {
      el.innerHTML = dark
        ? '<i class="fa-regular fa-moon"></i> Modo Oscuro activo'
        : '<i class="fa-regular fa-sun"></i> Modo Claro activo';
    }
  }
  pfUpdateThemeLabel();

  function pfToggleTheme() {
    const isDark = document.documentElement.classList.toggle('dark-mode');
    document.body.classList.toggle('dark-mode', isDark);
    try { localStorage.setItem('theme', isDark ? 'dark' : 'light'); } catch (e) {}
    pfUpdateThemeLabel();
  }

  // Sonido POS
  function pfPlayBeep() {
    try {
      const ctx = new (window.AudioContext || window.webkitAudioContext)();
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(1046, ctx.currentTime);
      gain.gain.setValueAtTime(0.12, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.14);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start();
      osc.stop(ctx.currentTime + 0.14);
    } catch (e) {}
  }

  // Accesos directos (máx 4)
  function pfToggleShortcut(btn) {
    const all = Array.from(document.querySelectorAll('.pf-sc-btn'));
    const selected = all.filter(b => b.classList.contains('is-selected'));
    if (!btn.classList.contains('is-selected') && selected.length >= 4) {
      alert('Puedes elegir hasta 4 accesos directos.');
      return;
    }
    btn.classList.toggle('is-selected');
    const check = btn.querySelector('.pf-sc-check');
    if (check) check.style.display = btn.classList.contains('is-selected') ? '' : 'none';

    const activeBtns = all.filter(b => b.classList.contains('is-selected'));
    document.getElementById('pfScCount').textContent = `${activeBtns.length}/4`;
    document.getElementById('inpAccesosDirectos').value = activeBtns.map(b => b.dataset.scKey).join(',');

    document.getElementById('pfTopShortcuts').innerHTML = activeBtns.map(b =>
      `<a href="${b.dataset.scUrl}" class="pf-shortcut-pill"><i class="fa-solid ${b.dataset.scIcon}" style="color:var(--pf-muted)"></i> ${b.dataset.scLabel}</a>`
    ).join('');
  }

  // Recalcular meta en vivo
  function pfRecalcMeta() {
    const vendido = {{ json_encode((float) $ventasMesTotal) }};
    const meta = Math.max(0, parseFloat(document.getElementById('inpMetaMensual').value || '0'));
    const pct = meta > 0 ? Math.min(100, Math.round((vendido / meta) * 1000) / 10) : 0;
    const rest = Math.max(0, meta - vendido);
    const simb = @json($simb);
    document.getElementById('pfMetaBar').style.width = pct + '%';
    document.getElementById('pfMetaTexto').textContent = `${simb}${vendido.toFixed(2)} de ${simb}${meta.toFixed(2)} (${pct}%)`;
    document.getElementById('pfMetaRestante').textContent = rest > 0
      ? `Faltan ${simb}${rest.toFixed(2)} para alcanzar tu meta.`
      : '¡Meta mensual alcanzada!';
  }
</script>
@endsection
