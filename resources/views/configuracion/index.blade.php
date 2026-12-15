@extends('layouts.main')
@section('title', 'Configuración del Negocio')

@section('content')
@php
  $v = fn (string $k, string $def = '') => (string) ($config[$k] ?? $def);
  $b = fn (string $k, bool $def = false) => isset($config[$k]) ? $config[$k] === '1' : $def;

  $nombreNegocio = $v('nombre_negocio', 'Apex Technology');
  $razonSocial   = $v('razon_social', $nombreNegocio . ' S.A. de C.V.');
  $nit           = $v('nit', '0614-210522-104-8');
  $nrc           = $v('nrc', '318492-5');
  $logoPath      = $v('logo_path', '');
  $logoNombre    = $v('logo_nombre', $logoPath ? basename($logoPath) : 'logo-apex-technology.svg');
  $logoTamano    = $v('logo_tamano', 'md');
  $moneda        = $v('moneda', 'USD');
  $simbolo       = $v('simbolo_moneda', '$');
  $iva           = $v('iva', '13');
  $colorPrimario = $v('color_primario', '#2563eb');
  $pieDoc        = $v('pie_documento', 'Documento emitido conforme a normativa tributaria vigente. Precios expresados en USD. Garantía limitada de fábrica según factura original.');
  $banco1Nombre  = $v('banco1_nombre', 'Banco Agrícola');
  $banco1Tipo    = $v('banco1_tipo', 'Corriente');
  $banco1Numero  = $v('banco1_numero', '590-048219-4');
  $banco2Nombre  = $v('banco2_nombre', 'BAC Credomatic');
  $banco2Tipo    = $v('banco2_tipo', 'Ahorros');
  $banco2Numero  = $v('banco2_numero', '2014-8891-02');
@endphp

<style>
  .cfg-page {
    --cfg-card:#ffffff; --cfg-soft:#f8fafc; --cfg-border:#e2e8f0; --cfg-text:#0f172a;
    --cfg-muted:#64748b; --cfg-faint:#94a3b8; --cfg-blue:#2563eb; --cfg-blue-soft:#eff6ff;
    max-width:1460px; margin:0 auto; padding:12px 16px 32px; color:var(--cfg-text); font-size:13px;
  }
  html.dark-mode .cfg-page, body.dark-mode .cfg-page {
    --cfg-card:#111827; --cfg-soft:#0f172a; --cfg-border:#1f2937; --cfg-text:#f1f5f9;
    --cfg-muted:#94a3b8; --cfg-faint:#64748b; --cfg-blue-soft:rgba(37,99,235,.16);
  }

  .cfg-crumbs { display:flex; align-items:center; gap:7px; font-size:12px; color:var(--cfg-muted); margin-bottom:10px; }
  .cfg-crumbs a { color:var(--cfg-muted); text-decoration:none; }
  .cfg-crumbs a:hover { color:var(--cfg-blue); }
  .cfg-crumbs b { color:var(--cfg-text); font-weight:700; }

  .cfg-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:14px; }
  .cfg-head-main { display:flex; align-items:center; gap:12px; }
  .cfg-head-icon { width:40px; height:40px; border-radius:10px; background:var(--cfg-blue-soft); color:var(--cfg-blue); display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  .cfg-head h1 { margin:0; font-size:22px; font-weight:800; letter-spacing:-.02em; color:var(--cfg-text); }
  .cfg-head p { margin:3px 0 0; font-size:12.5px; color:var(--cfg-muted); }
  .cfg-head-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .cfg-btn { display:inline-flex; align-items:center; gap:7px; height:36px; padding:0 13px; border-radius:9px; border:1px solid var(--cfg-border); background:var(--cfg-card); color:var(--cfg-text); font-size:12.5px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s; white-space:nowrap; }
  .cfg-btn:hover { background:var(--cfg-soft); border-color:#94a3b8; }
  .cfg-btn-primary { background:var(--cfg-blue); border-color:var(--cfg-blue); color:#fff; }
  .cfg-btn-primary:hover { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
  .cfg-btn-danger { color:#dc2626; border-color:#fecaca; }
  .cfg-btn-danger:hover { background:#fef2f2; border-color:#f87171; }
  .cfg-btn-sm { height:30px; padding:0 10px; font-size:12px; border-radius:7px; }

  .cfg-tabs-bar { background:var(--cfg-card); border:1px solid var(--cfg-border); border-radius:11px; padding:8px 12px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:16px; }
  .cfg-tabs { display:flex; gap:4px; flex-wrap:wrap; }
  .cfg-tab { display:inline-flex; align-items:center; gap:7px; padding:7px 12px; border-radius:8px; border:none; background:transparent; color:var(--cfg-muted); font-size:12.5px; font-weight:700; cursor:pointer; transition:.15s; }
  .cfg-tab:hover { color:var(--cfg-text); background:var(--cfg-soft); }
  .cfg-tab.is-active { background:var(--cfg-blue); color:#fff; }
  .cfg-sync { display:flex; align-items:center; gap:12px; font-size:12px; flex-wrap:wrap; }
  .cfg-sync-ok { color:#16a34a; font-weight:700; display:inline-flex; align-items:center; gap:5px; }
  .cfg-reset-btn { background:none; border:none; color:var(--cfg-muted); font-size:12px; font-weight:600; cursor:pointer; padding:0; }
  .cfg-reset-btn:hover { color:var(--cfg-text); text-decoration:underline; }

  .cfg-grid { display:grid; grid-template-columns:minmax(0, 1.7fr) 380px; gap:16px; align-items:start; }
  @media (max-width: 1140px) { .cfg-grid { grid-template-columns:1fr; } }
  .cfg-col { display:flex; flex-direction:column; gap:16px; min-width:0; }

  .cfg-card { background:var(--cfg-card); border:1px solid var(--cfg-border); border-radius:12px; overflow:hidden; }
  .cfg-right-sticky { position:sticky; top:16px; max-height:calc(100vh - 28px); overflow-y:auto; padding-right:2px; }
  .cfg-card-h { padding:14px 18px; border-bottom:1px solid var(--cfg-border); display:flex; align-items:flex-start; justify-content:space-between; gap:12px; flex-wrap:wrap; }
  .cfg-card-t { margin:0; font-size:15px; font-weight:800; color:var(--cfg-text); }
  .cfg-card-p { margin:3px 0 0; font-size:12px; color:var(--cfg-muted); }
  .cfg-card-b { padding:16px 18px; }

  .cfg-badge-blue { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:999px; font-size:11.5px; font-weight:700; background:var(--cfg-blue-soft); color:var(--cfg-blue); margin-top:8px; }

  /* Logo upload area */
  .cfg-logo-grid { display:grid; grid-template-columns:1.15fr 1fr; gap:14px; align-items:stretch; }
  @media (max-width: 720px) { .cfg-logo-grid { grid-template-columns:1fr; } }
  .cfg-dropzone { border:1.5px dashed var(--cfg-border); border-radius:11px; background:var(--cfg-soft); padding:20px 16px; display:flex; align-items:center; gap:14px; cursor:pointer; transition:.15s; }
  .cfg-dropzone:hover { border-color:var(--cfg-blue); background:var(--cfg-blue-soft); }
  .cfg-dropzone-icon { width:44px; height:44px; border-radius:10px; background:var(--cfg-card); border:1px solid var(--cfg-border); display:flex; align-items:center; justify-content:center; color:var(--cfg-blue); font-size:18px; flex-shrink:0; }
  .cfg-logo-panel { border:1px solid var(--cfg-border); border-radius:11px; padding:12px 14px; background:var(--cfg-soft); display:flex; flex-direction:column; gap:10px; }
  .cfg-logo-size-row { display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:12px; color:var(--cfg-muted); font-weight:600; }
  .cfg-seg { display:inline-flex; background:var(--cfg-card); border:1px solid var(--cfg-border); border-radius:8px; padding:2px; gap:2px; }
  .cfg-seg button { border:none; background:transparent; color:var(--cfg-muted); font-size:11.5px; font-weight:700; padding:4px 9px; border-radius:6px; cursor:pointer; }
  .cfg-seg button.is-active { background:var(--cfg-blue); color:#fff; }
  .cfg-logo-box { background:#fff; border:1px solid #e2e8f0; border-radius:9px; min-height:74px; display:flex; align-items:center; justify-content:center; padding:10px; }
  .cfg-logo-box img { max-width:100%; max-height:58px; object-fit:contain; }
  .cfg-logo-actions { display:grid; grid-template-columns:1fr auto; gap:8px; }

  /* Form controls */
  .cfg-fgrid-3 { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:12px; margin-bottom:12px; }
  .cfg-fgrid-2 { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:12px; margin-bottom:12px; }
  .cfg-fgrid-2-1 { display:grid; grid-template-columns:2fr 1fr; gap:12px; margin-bottom:12px; }
  .cfg-fgrid-1-2 { display:grid; grid-template-columns:1fr 2fr; gap:12px; margin-bottom:12px; }
  .cfg-fgrid-5 { display:grid; grid-template-columns:1.6fr .7fr 1fr .8fr .8fr; gap:10px; margin-bottom:12px; }
  @media (max-width: 820px) {
    .cfg-fgrid-3, .cfg-fgrid-2, .cfg-fgrid-2-1, .cfg-fgrid-1-2, .cfg-fgrid-5 { grid-template-columns:1fr; }
  }
  .cfg-field { display:flex; flex-direction:column; gap:5px; }
  .cfg-field label { font-size:11.5px; font-weight:700; color:var(--cfg-muted); }
  .cfg-field input, .cfg-field select, .cfg-field textarea { width:100%; padding:8px 11px; border:1px solid var(--cfg-border); border-radius:8px; font-size:12.5px; background:var(--cfg-card); color:var(--cfg-text); outline:none; font-family:inherit; }
  .cfg-field input:focus, .cfg-field select:focus, .cfg-field textarea:focus { border-color:var(--cfg-blue); box-shadow:0 0 0 3px rgba(37,99,235,.12); }

  .cfg-check-card { border:1px solid var(--cfg-border); border-radius:10px; padding:11px 14px; background:var(--cfg-soft); display:flex; align-items:flex-start; gap:10px; cursor:pointer; }
  .cfg-check-card input { width:16px; height:16px; margin-top:2px; accent-color:var(--cfg-blue); flex-shrink:0; }
  .cfg-check-card strong { display:block; font-size:12.5px; color:var(--cfg-text); }
  .cfg-check-card span { display:block; font-size:11.5px; color:var(--cfg-muted); margin-top:2px; }

  /* Preview */
  .cfg-preview-stage { background:var(--cfg-soft); border:1px solid var(--cfg-border); border-radius:10px; padding:12px; }
  .cfg-doc-preview { background:#fff; color:#0f172a; border:1px solid #e2e8f0; border-radius:8px; padding:14px; font-size:11px; line-height:1.45; box-shadow:0 4px 12px rgba(15,23,42,.05); }
  .cfg-doc-preview.is-ticket { max-width:270px; margin:0 auto; font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:10.5px; }
  .cfg-doc-top { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; margin-bottom:10px; }
  .cfg-doc-logo-box { border:1px solid #e2e8f0; border-radius:7px; padding:5px 8px; display:flex; align-items:center; justify-content:center; background:#fff; flex-shrink:0; }
  .cfg-doc-logo-box img.sz-sm { max-height:24px; max-width:85px; }
  .cfg-doc-logo-box img.sz-md { max-height:34px; max-width:115px; }
  .cfg-doc-logo-box img.sz-lg { max-height:46px; max-width:145px; }
  .cfg-doc-table-head { display:flex; justify-content:space-between; padding:6px 9px; border-radius:5px; color:#fff; font-weight:700; font-size:11px; margin:8px 0 6px; }
  .cfg-doc-banks { background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 10px; margin-top:10px; font-size:10.5px; color:#475569; }
  .cfg-doc-foot { margin-top:10px; padding-top:8px; border-top:1px dashed #cbd5e1; font-size:9.8px; color:#64748b; }

  /* Right modules card */
  .cfg-mod-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px; }
  .cfg-mod-box { border:1px solid var(--cfg-border); border-radius:9px; padding:10px 12px; background:var(--cfg-soft); }
  .cfg-mod-box span { display:block; font-size:11px; color:var(--cfg-muted); font-weight:600; }
  .cfg-mod-box strong { display:block; font-size:19px; font-weight:800; color:var(--cfg-text); margin-top:2px; }
  .cfg-mod-link { display:flex; align-items:center; justify-content:space-between; padding:10px 12px; border:1px solid var(--cfg-border); border-radius:9px; color:var(--cfg-text); font-size:12.5px; font-weight:700; text-decoration:none; margin-top:8px; transition:.15s; }
  .cfg-mod-link:hover { background:var(--cfg-soft); border-color:var(--cfg-blue); color:var(--cfg-blue); }

  .cfg-table { width:100%; border-collapse:collapse; font-size:12.5px; }
  .cfg-table th { text-align:left; font-size:11px; font-weight:700; color:var(--cfg-muted); padding:9px 12px; background:var(--cfg-soft); border-bottom:1px solid var(--cfg-border); }
  .cfg-table td { padding:10px 12px; border-bottom:1px solid var(--cfg-border); color:var(--cfg-text); }
  .cfg-table tr:last-child td { border-bottom:none; }

  .cfg-alert-ok { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; display:flex; align-items:center; gap:8px; }
  .cfg-alert-err { padding:11px 14px; border-radius:10px; margin-bottom:14px; font-size:13px; font-weight:600; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
</style>

<div class="cfg-page">
  <nav class="cfg-crumbs">
    <a href="{{ route('dashboard') }}">{{ $nombreNegocio }}</a><span>/</span>
    <span>Administración</span><span>/</span>
    <b>Configuración del Negocio</b>
  </nav>

  @if(session('success'))
    <div class="cfg-alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="cfg-alert-err">
      <ul style="margin:0;padding-left:18px">
        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
      </ul>
    </div>
  @endif

  <header class="cfg-head">
    <div class="cfg-head-main">
      <div class="cfg-head-icon"><i class="fa-solid fa-gear"></i></div>
      <div>
        <h1>Configuración del Negocio</h1>
        <p>Centro maestro de marca blanca, logo PDF, reglas POS/pagos, cuentas bancarias, auditoría de cajas, sucursales y folios DTE.</p>
      </div>
    </div>
    <div class="cfg-head-actions">
      <a href="{{ route('dashboard') }}" class="cfg-btn"><i class="fa-solid fa-arrow-left"></i> Inicio</a>
      <a href="{{ route('configuracion.respaldo') }}" class="cfg-btn"><i class="fa-solid fa-download"></i> Respaldar JSON</a>
      <button type="button" class="cfg-btn cfg-btn-primary" onclick="document.getElementById('cfgMainForm').submit()">
        <i class="fa-solid fa-floppy-disk"></i> Guardar Configuración
      </button>
    </div>
  </header>

  {{-- Barra de Pestañas --}}
  <div class="cfg-tabs-bar">
    <div class="cfg-tabs" role="tablist">
      <button type="button" class="cfg-tab is-active" data-tab="empresa"><i class="fa-regular fa-building"></i> Empresa y Logo</button>
      <button type="button" class="cfg-tab" data-tab="apariencia"><i class="fa-solid fa-palette"></i> Apariencia y PDFs</button>
      <button type="button" class="cfg-tab" data-tab="pos"><i class="fa-regular fa-credit-card"></i> POS, Pagos y Bancos</button>
      <button type="button" class="cfg-tab" data-tab="cajas"><i class="fa-solid fa-location-dot"></i> Cajas y Sucursales</button>
      <button type="button" class="cfg-tab" data-tab="folios"><i class="fa-regular fa-file-lines"></i> Folios y DTE</button>
    </div>
    <div class="cfg-sync">
      <span class="cfg-sync-ok"><i class="fa-regular fa-circle-check"></i> Configuración sincronizada</span>
      <form method="POST" action="{{ route('configuracion.restaurar') }}" style="margin:0" onsubmit="return confirm('¿Restaurar los valores predeterminados de impuestos, PDF y reglas POS?')">
        @csrf
        <button type="submit" class="cfg-reset-btn">Restaurar predeterminados</button>
      </form>
    </div>
  </div>

  <form id="cfgMainForm" method="POST" action="{{ route('configuracion.update') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="logo_tamano" id="inpLogoTamano" value="{{ $logoTamano }}">
    <input type="hidden" name="eliminar_logo" id="inpEliminarLogo" value="0">

    <div class="cfg-grid">
      {{-- COLUMNA IZQUIERDA (5 PESTAÑAS) --}}
      <div class="cfg-col">

        {{-- TAB 1: EMPRESA Y LOGO --}}
        <div class="cfg-tab-pane" data-pane="empresa">
          <div style="display:flex;flex-direction:column;gap:16px">
            {{-- Card Logo --}}
            <div class="cfg-card">
              <div class="cfg-card-h">
                <div>
                  <h2 class="cfg-card-t">Logo de la Empresa (Superior Derecho en PDFs)</h2>
                  <p class="cfg-card-p">Acepta cualquier formato de imagen (PNG, JPG, SVG, WEBP, GIF, BMP, AVIF). Se muestra automáticamente en la esquina superior derecha de todos los PDFs del sistema.</p>
                  <span class="cfg-badge-blue">Posición PDF: Superior Derecha</span>
                </div>
              </div>
              <div class="cfg-card-b">
                <div class="cfg-logo-grid">
                  <label class="cfg-dropzone" for="inpLogoFile">
                    <div class="cfg-dropzone-icon"><i class="fa-regular fa-image"></i></div>
                    <div>
                      <div style="font-weight:700;color:var(--cfg-text);font-size:13px">Haz clic o arrastra tu logo aquí</div>
                      <div style="font-size:11.5px;color:var(--cfg-muted);margin-top:2px">Cualquier formato de imagen &middot; Fondo transparente recomendado</div>
                      <div style="font-size:11.5px;color:var(--cfg-blue);font-weight:600;margin-top:4px" id="cfgLogoFilename">
                        Archivo actual: {{ $logoNombre }}
                      </div>
                    </div>
                    <input type="file" name="logo_file" id="inpLogoFile" accept="image/*" style="display:none" onchange="cfgPreviewLogo(this)">
                  </label>

                  <div class="cfg-logo-panel">
                    <div class="cfg-logo-size-row">
                      <span>Tamaño en PDF:</span>
                      <div class="cfg-seg">
                        <button type="button" class="{{ $logoTamano === 'sm' ? 'is-active' : '' }}" onclick="cfgSetLogoSize('sm', this)">Pequeño</button>
                        <button type="button" class="{{ $logoTamano === 'md' ? 'is-active' : '' }}" onclick="cfgSetLogoSize('md', this)">Mediano</button>
                        <button type="button" class="{{ $logoTamano === 'lg' ? 'is-active' : '' }}" onclick="cfgSetLogoSize('lg', this)">Grande</button>
                      </div>
                    </div>
                    <div class="cfg-logo-box" id="cfgLogoBox">
                      @if($logoPath && file_exists(public_path($logoPath)))
                        <img src="{{ asset($logoPath) }}" alt="Logo empresa" id="cfgLogoImg">
                      @else
                        <div id="cfgLogoFallback" style="display:flex;align-items:center;gap:10px">
                          <span style="width:38px;height:38px;border-radius:9px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px">A</span>
                          <div style="text-align:left;line-height:1.15">
                            <div style="font-weight:800;font-size:13px;color:#0f172a">APEX TECH</div>
                            <div style="font-size:10px;color:#64748b">POS &amp; RETAIL</div>
                          </div>
                        </div>
                      @endif
                    </div>
                    <div class="cfg-logo-actions">
                      <button type="button" class="cfg-btn cfg-btn-sm" style="justify-content:center" onclick="document.getElementById('inpLogoFile').click()">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i> Cambiar imagen
                      </button>
                      <button type="button" class="cfg-btn cfg-btn-sm cfg-btn-danger" onclick="cfgRemoveLogo()">
                        <i class="fa-regular fa-trash-can"></i> Quitar
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- Card Identidad Comercial --}}
            <div class="cfg-card">
              <div class="cfg-card-h">
                <div>
                  <h2 class="cfg-card-t">Identidad Comercial, Sucursal Principal y Contacto</h2>
                </div>
              </div>
              <div class="cfg-card-b">
                <div class="cfg-fgrid-3">
                  <div class="cfg-field">
                    <label>Nombre Comercial *</label>
                    <input type="text" name="nombre_negocio" id="inpNombreNegocio" required value="{{ $nombreNegocio }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Razón Social / Denominación Legal</label>
                    <input type="text" name="razon_social" id="inpRazonSocial" value="{{ $razonSocial }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Representante Legal / Propietario</label>
                    <input type="text" name="representante_legal" value="{{ $v('representante_legal', 'Ing. Alejandro Morales') }}">
                  </div>
                </div>

                <div class="cfg-fgrid-3">
                  <div class="cfg-field">
                    <label>Correo de Facturación y DTE</label>
                    <input type="email" name="email_negocio" value="{{ $v('email_negocio', 'facturacion@apextech.sv') }}">
                  </div>
                  <div class="cfg-field">
                    <label>Teléfono Fijo</label>
                    <input type="text" name="telefono" value="{{ $v('telefono', '2222-3333') }}">
                  </div>
                  <div class="cfg-field">
                    <label>WhatsApp Comercial</label>
                    <input type="text" name="whatsapp" value="{{ $v('whatsapp', '+503 7890-1234') }}">
                  </div>
                </div>

                <div class="cfg-fgrid-2-1">
                  <div class="cfg-field">
                    <label>Dirección de Casa Matriz</label>
                    <input type="text" name="direccion" value="{{ $v('direccion', 'Blvd. Los Próceres #218, Col. San Mateo') }}">
                  </div>
                  <div class="cfg-field">
                    <label>Sitio Web</label>
                    <input type="text" name="sitio_web" value="{{ $v('sitio_web', 'www.apextech.sv') }}">
                  </div>
                </div>

                <div class="cfg-fgrid-3" style="margin-bottom:0">
                  <div class="cfg-field">
                    <label>Ciudad y País</label>
                    <input type="text" name="ciudad_pais" value="{{ $v('ciudad_pais', 'San Salvador, El Salvador') }}">
                  </div>
                  <div class="cfg-field">
                    <label>Horario de Atención</label>
                    <input type="text" name="horario_atencion" value="{{ $v('horario_atencion', 'Lun - Sáb · 08:00 a 18:30') }}">
                  </div>
                  <div class="cfg-field">
                    <label>Zona Horaria</label>
                    <select name="zona_horaria">
                      @foreach(['America/El_Salvador' => 'El Salvador (GMT-6)', 'America/Guatemala' => 'Guatemala (GMT-6)', 'America/Tegucigalpa' => 'Honduras (GMT-6)', 'America/Mexico_City' => 'México Centro (GMT-6)', 'America/Panama' => 'Panamá (GMT-5)'] as $tzKey => $tzLabel)
                        <option value="{{ $tzKey }}" {{ $v('zona_horaria', 'America/El_Salvador') === $tzKey ? 'selected' : '' }}>{{ $tzLabel }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
            </div>

            {{-- Card Registro Tributario, Moneda e Impuestos --}}
            <div class="cfg-card">
              <div class="cfg-card-h">
                <div>
                  <h2 class="cfg-card-t">Registro Tributario, Moneda e Impuestos</h2>
                </div>
              </div>
              <div class="cfg-card-b">
                <div class="cfg-fgrid-3">
                  <div class="cfg-field">
                    <label>NIT / Identificación Fiscal</label>
                    <input type="text" name="nit" id="inpNit" value="{{ $nit }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>NRC (Registro de IVA)</label>
                    <input type="text" name="nrc" id="inpNrc" value="{{ $nrc }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Categoría de Contribuyente</label>
                    <select name="categoria_contribuyente">
                      @foreach(['Gran Contribuyente', 'Mediano Contribuyente', 'Pequeño Contribuyente', 'No Contribuyente'] as $cat)
                        <option value="{{ $cat }}" {{ $v('categoria_contribuyente', 'Mediano Contribuyente') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <div class="cfg-fgrid-1-2">
                  <div class="cfg-field">
                    <label>Régimen Fiscal</label>
                    <select name="regimen_fiscal">
                      @foreach(['Régimen General IVA', 'Régimen Simplificado', 'Exento / Zona Franca'] as $reg)
                        <option value="{{ $reg }}" {{ $v('regimen_fiscal', 'Régimen General IVA') === $reg ? 'selected' : '' }}>{{ $reg }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="cfg-field">
                    <label>Giro / Actividad Económica Principal</label>
                    <input type="text" name="giro" value="{{ $v('giro', 'Venta al por menor y mayor de equipo informático y periféricos') }}">
                  </div>
                </div>

                <div class="cfg-fgrid-5">
                  <div class="cfg-field">
                    <label>Moneda Principal</label>
                    <select name="moneda" id="inpMoneda" onchange="cfgSyncPreview()">
                      @foreach(['USD' => 'USD · Dólar Estadounidense', 'GTQ' => 'GTQ · Quetzal', 'HNL' => 'HNL · Lempira', 'MXN' => 'MXN · Peso Mexicano', 'CRC' => 'CRC · Colón'] as $mCode => $mLabel)
                        <option value="{{ $mCode }}" {{ $moneda === $mCode ? 'selected' : '' }}>{{ $mLabel }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="cfg-field">
                    <label>Símbolo</label>
                    <input type="text" name="simbolo_moneda" id="inpSimbolo" maxlength="5" value="{{ $simbolo }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Decimales</label>
                    <select name="decimales">
                      <option value="2" {{ $v('decimales', '2') === '2' ? 'selected' : '' }}>2 (0.00)</option>
                      <option value="0" {{ $v('decimales', '2') === '0' ? 'selected' : '' }}>0 (0)</option>
                      <option value="4" {{ $v('decimales', '2') === '4' ? 'selected' : '' }}>4 (0.0000)</option>
                    </select>
                  </div>
                  <div class="cfg-field">
                    <label>IVA (%)</label>
                    <input type="number" name="iva" id="inpIva" step="0.01" min="0" max="100" value="{{ $iva }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Retención (%)</label>
                    <input type="number" name="retencion" step="0.01" min="0" max="100" value="{{ $v('retencion', '1') }}">
                  </div>
                </div>

                <label class="cfg-check-card">
                  <input type="checkbox" name="precio_incluye_iva" id="chkPrecioIva" value="1" {{ $b('precio_incluye_iva', true) ? 'checked' : '' }} onchange="cfgSyncPreview()">
                  <div>
                    <strong>Los precios de venta del catálogo ya incluyen IVA (<span id="lblIvaPct">{{ $iva }}</span>%)</strong>
                    <span>En el POS el cliente paga el PVP exacto y el IVA se desglosa internamente.</span>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 2: APARIENCIA Y PDFs --}}
        <div class="cfg-tab-pane" data-pane="apariencia" hidden>
          <div class="cfg-card">
            <div class="cfg-card-h">
              <div>
                <h2 class="cfg-card-t">Apariencia de Documentos y PDFs</h2>
                <p class="cfg-card-p">Personaliza colores corporativos, tamaño de hoja y elementos visibles en facturas, cotizaciones y reportes.</p>
              </div>
            </div>
            <div class="cfg-card-b">
              <div class="cfg-fgrid-2">
                <div class="cfg-field">
                  <label>Color primario en encabezados PDF</label>
                  <div style="display:flex;gap:8px;align-items:center">
                    <input type="color" name="color_primario" id="inpColorPrimario" value="{{ $colorPrimario }}" style="width:52px;height:38px;padding:3px" oninput="cfgSyncPreview()">
                    <input type="text" value="{{ $colorPrimario }}" readonly style="font-family:monospace" id="inpColorHex">
                  </div>
                </div>
                <div class="cfg-field">
                  <label>Formato de papel por defecto</label>
                  <select name="pdf_formato">
                    <option value="carta" {{ $v('pdf_formato', 'carta') === 'carta' ? 'selected' : '' }}>Carta (Letter 8.5" x 11")</option>
                    <option value="a4" {{ $v('pdf_formato', 'carta') === 'a4' ? 'selected' : '' }}>A4 (210mm x 297mm)</option>
                    <option value="media" {{ $v('pdf_formato', 'carta') === 'media' ? 'selected' : '' }}>Media Carta</option>
                  </select>
                </div>
              </div>

              <div class="cfg-field" style="margin-bottom:12px">
                <label>Pie de página legal en comprobantes PDF</label>
                <textarea name="pie_documento" id="inpPieDoc" rows="2" oninput="cfgSyncPreview()">{{ $pieDoc }}</textarea>
              </div>

              <div style="display:flex;flex-direction:column;gap:10px">
                <label class="cfg-check-card">
                  <input type="checkbox" name="pdf_mostrar_qr" value="1" {{ $b('pdf_mostrar_qr', true) ? 'checked' : '' }}>
                  <div>
                    <strong>Incluir código QR de verificación DTE en documentos</strong>
                    <span>Agrega el sello visual de validación tributaria en facturas y cotizaciones PDF.</span>
                  </div>
                </label>
                <label class="cfg-check-card">
                  <input type="checkbox" name="pdf_mostrar_bancos" id="chkPdfBancos" value="1" {{ $b('pdf_mostrar_bancos', true) ? 'checked' : '' }} onchange="cfgSyncPreview()">
                  <div>
                    <strong>Mostrar cuentas bancarias para transferencia en PDF</strong>
                    <span>Imprime el recuadro con las cuentas bancarias configuradas al pie de cotizaciones y facturas.</span>
                  </div>
                </label>
                <label class="cfg-check-card">
                  <input type="checkbox" name="pdf_marca_agua" value="1" {{ $b('pdf_marca_agua', false) ? 'checked' : '' }}>
                  <div>
                    <strong>Mostrar marca de agua en documentos anulados / copia</strong>
                    <span>Superpone una marca diagonal discreta cuando un comprobante está anulado.</span>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 3: POS, PAGOS Y BANCOS --}}
        <div class="cfg-tab-pane" data-pane="pos" hidden>
          <div style="display:flex;flex-direction:column;gap:16px">
            <div class="cfg-card">
              <div class="cfg-card-h">
                <div>
                  <h2 class="cfg-card-t">Reglas Operativas del Punto de Venta (POS)</h2>
                  <p class="cfg-card-p">Control de stock, apertura obligatoria de caja y comportamiento al finalizar una venta.</p>
                </div>
              </div>
              <div class="cfg-card-b" style="display:flex;flex-direction:column;gap:10px">
                <label class="cfg-check-card">
                  <input type="checkbox" name="pos_requerir_caja_abierta" value="1" {{ $b('pos_requerir_caja_abierta', true) ? 'checked' : '' }}>
                  <div>
                    <strong>Exigir caja abierta para facturar en POS</strong>
                    <span>Bloquea el cobro si el cajero o vendedor no tiene un turno abierto.</span>
                  </div>
                </label>
                <label class="cfg-check-card">
                  <input type="checkbox" name="pos_auto_imprimir_ticket" value="1" {{ $b('pos_auto_imprimir_ticket', true) ? 'checked' : '' }}>
                  <div>
                    <strong>Imprimir ticket automáticamente al completar venta</strong>
                    <span>Envía el comprobante a la impresora asignada inmediatamente tras confirmar el pago.</span>
                  </div>
                </label>
                <label class="cfg-check-card">
                  <input type="checkbox" name="pos_permitir_sin_stock" value="1" {{ $b('pos_permitir_sin_stock', false) ? 'checked' : '' }}>
                  <div>
                    <strong>Permitir vender productos con inventario en cero</strong>
                    <span>Desactívalo para mantener control estricto de existencias en tiempo real.</span>
                  </div>
                </label>
                <div class="cfg-field" style="max-width:260px;margin-top:4px">
                  <label>Tope máximo global de descuento (%)</label>
                  <input type="number" name="pos_descuento_max_global" min="0" max="100" step="1" value="{{ $v('pos_descuento_max_global', '25') }}">
                </div>
              </div>
            </div>

            <div class="cfg-card">
              <div class="cfg-card-h">
                <div>
                  <h2 class="cfg-card-t">Cuentas Bancarias para Transferencias</h2>
                  <p class="cfg-card-p">Se muestran en el recuadro de pago de cotizaciones, créditos y comprobantes PDF.</p>
                </div>
              </div>
              <div class="cfg-card-b">
                <div class="cfg-fgrid-3">
                  <div class="cfg-field">
                    <label>Banco #1</label>
                    <input type="text" name="banco1_nombre" id="inpBanco1Nombre" value="{{ $banco1Nombre }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Tipo de cuenta</label>
                    <select name="banco1_tipo" id="inpBanco1Tipo" onchange="cfgSyncPreview()">
                      <option value="Corriente" {{ $banco1Tipo === 'Corriente' ? 'selected' : '' }}>Corriente</option>
                      <option value="Ahorros" {{ $banco1Tipo === 'Ahorros' ? 'selected' : '' }}>Ahorros</option>
                    </select>
                  </div>
                  <div class="cfg-field">
                    <label>Número de cuenta</label>
                    <input type="text" name="banco1_numero" id="inpBanco1Numero" value="{{ $banco1Numero }}" oninput="cfgSyncPreview()">
                  </div>
                </div>

                <div class="cfg-fgrid-3" style="margin-bottom:0">
                  <div class="cfg-field">
                    <label>Banco #2</label>
                    <input type="text" name="banco2_nombre" id="inpBanco2Nombre" value="{{ $banco2Nombre }}" oninput="cfgSyncPreview()">
                  </div>
                  <div class="cfg-field">
                    <label>Tipo de cuenta</label>
                    <select name="banco2_tipo" id="inpBanco2Tipo" onchange="cfgSyncPreview()">
                      <option value="Corriente" {{ $banco2Tipo === 'Corriente' ? 'selected' : '' }}>Corriente</option>
                      <option value="Ahorros" {{ $banco2Tipo === 'Ahorros' ? 'selected' : '' }}>Ahorros</option>
                    </select>
                  </div>
                  <div class="cfg-field">
                    <label>Número de cuenta</label>
                    <input type="text" name="banco2_numero" id="inpBanco2Numero" value="{{ $banco2Numero }}" oninput="cfgSyncPreview()">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 4: CAJAS Y SUCURSALES --}}
        <div class="cfg-tab-pane" data-pane="cajas" hidden>
          <div class="cfg-card">
            <div class="cfg-card-h">
              <div>
                <h2 class="cfg-card-t">Cajas Registradas, Sucursales y Auditoría</h2>
                <p class="cfg-card-p">Listado real de cajas configuradas en el sistema y políticas de cierre.</p>
              </div>
              <a href="{{ route('caja.administrar_corte') }}" class="cfg-btn cfg-btn-sm">
                <i class="fa-solid fa-cash-register"></i> Ir a Administrar Corte
              </a>
            </div>
            <div class="cfg-card-b">
              <div style="overflow-x:auto;margin-bottom:14px;border:1px solid var(--cfg-border);border-radius:9px">
                <table class="cfg-table">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Caja</th>
                      <th>Sucursal</th>
                      <th>Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($cajas as $caja)
                      <tr>
                        <td>#{{ str_pad((string)$caja->id, 2, '0', STR_PAD_LEFT) }}</td>
                        <td><strong>{{ $caja->nombre }}</strong></td>
                        <td>{{ $caja->sucursal ?: 'Matriz' }}</td>
                        <td>{{ $caja->estado ?? 'Disponible' }}</td>
                      </tr>
                    @empty
                      <tr><td colspan="4" style="text-align:center;color:var(--cfg-muted)">No hay cajas registradas aún.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              <div style="display:flex;flex-direction:column;gap:10px">
                <label class="cfg-check-card">
                  <input type="checkbox" name="caja_cerrar_solo_dueno" value="1" {{ $b('caja_cerrar_solo_dueno', true) ? 'checked' : '' }}>
                  <div>
                    <strong>Restringir cierre de caja al usuario que la abrió</strong>
                    <span>Evita que otros vendedores cierren o realicen cortes de cajas ajenas.</span>
                  </div>
                </label>
                <label class="cfg-check-card">
                  <input type="checkbox" name="caja_requerir_conteo_ciego" value="1" {{ $b('caja_requerir_conteo_ciego', false) ? 'checked' : '' }}>
                  <div>
                    <strong>Solicitar arqueo ciego de efectivo al cierre</strong>
                    <span>El cajero ingresa el efectivo contado antes de ver el saldo esperado del turno.</span>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>

        {{-- TAB 5: FOLIOS Y DTE --}}
        <div class="cfg-tab-pane" data-pane="folios" hidden>
          <div class="cfg-card">
            <div class="cfg-card-h">
              <div>
                <h2 class="cfg-card-t">Folios, Series y Facturación Electrónica (DTE)</h2>
                <p class="cfg-card-p">Configura prefijos de numeración interna y parámetros de emisión DTE.</p>
              </div>
            </div>
            <div class="cfg-card-b">
              <div class="cfg-fgrid-3">
                <div class="cfg-field">
                  <label>Prefijo Ventas</label>
                  <input type="text" name="prefijo_venta" value="{{ $v('prefijo_venta', 'VTA-') }}">
                </div>
                <div class="cfg-field">
                  <label>Prefijo Cotizaciones</label>
                  <input type="text" name="prefijo_cotizacion" value="{{ $v('prefijo_cotizacion', 'COT-') }}">
                </div>
                <div class="cfg-field">
                  <label>Prefijo Compras</label>
                  <input type="text" name="prefijo_compra" value="{{ $v('prefijo_compra', 'CMP-') }}">
                </div>
              </div>

              <div class="cfg-fgrid-3" style="margin-bottom:0">
                <div class="cfg-field">
                  <label>Ambiente DTE</label>
                  <select name="dte_ambiente">
                    <option value="00" {{ $v('dte_ambiente', '00') === '00' ? 'selected' : '' }}>00 · Pruebas / Homologación</option>
                    <option value="01" {{ $v('dte_ambiente', '00') === '01' ? 'selected' : '' }}>01 · Producción</option>
                  </select>
                </div>
                <div class="cfg-field">
                  <label>Código Establecimiento</label>
                  <input type="text" name="dte_cod_establecimiento" value="{{ $v('dte_cod_establecimiento', 'M001') }}">
                </div>
                <div class="cfg-field">
                  <label>Punto de Venta</label>
                  <input type="text" name="dte_punto_venta" value="{{ $v('dte_punto_venta', 'P001') }}">
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      {{-- COLUMNA DERECHA STICKY (SIN SUPERPOSICIÓN) --}}
      <div class="cfg-col cfg-right-sticky">
        {{-- Card Vista Previa del Comprobante --}}
        <div class="cfg-card">
          <div class="cfg-card-h">
            <div>
              <h2 class="cfg-card-t">Vista Previa del Comprobante</h2>
              <p class="cfg-card-p" id="pvModeLabel">PDF Carta (Letter) &middot; Logo sup. derecha</p>
            </div>
            <div class="cfg-seg">
              <button type="button" id="btnPvPdf" class="is-active" onclick="cfgSetPreviewMode('pdf')">PDF Carta</button>
              <button type="button" id="btnPvTicket" onclick="cfgSetPreviewMode('ticket')">Ticket 80mm</button>
            </div>
          </div>
          <div class="cfg-card-b">
            <div class="cfg-preview-stage">
              <div id="cfgDocPreview" class="cfg-doc-preview">
                <div class="cfg-doc-top">
                  <div>
                    <div id="pvEmpresa" style="font-weight:800;color:{{ $colorPrimario }};font-size:11px;text-transform:uppercase">{{ $nombreNegocio }}</div>
                    <div style="font-weight:800;font-size:13px;color:#0f172a;margin-top:2px">Documento PDF &middot; COT-0...</div>
                    <div id="pvRazon" style="font-size:10.5px;color:#475569">{{ $razonSocial }}</div>
                    <div style="font-size:10px;color:#64748b">NIT: <span id="pvNit">{{ $nit }}</span> &middot; NRC: <span id="pvNrc">{{ $nrc }}</span></div>
                  </div>
                  <div class="cfg-doc-logo-box" id="pvLogoContainer">
                    @if($logoPath && file_exists(public_path($logoPath)))
                      <img src="{{ asset($logoPath) }}" alt="Logo" id="pvLogoImg" class="sz-{{ $logoTamano }}">
                    @else
                      <div id="pvLogoFallback" style="display:flex;align-items:center;gap:6px">
                        <span style="width:26px;height:26px;border-radius:6px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px">A</span>
                        <div style="line-height:1.1;text-align:left">
                          <div style="font-weight:800;font-size:10px;color:#0f172a">APEX TECH</div>
                          <div style="font-size:8px;color:#64748b">POS &amp; RETAIL</div>
                        </div>
                      </div>
                    @endif
                  </div>
                </div>

                <div style="display:flex;justify-content:space-between;font-size:10.5px;color:#475569;margin-bottom:4px">
                  <span>Sucursal: Casa Matriz</span>
                  <span>{{ now()->format('d/m/Y') }}</span>
                </div>

                <div class="cfg-doc-table-head" id="pvTableHead" style="background:{{ $colorPrimario }}">
                  <span>Concepto</span>
                  <span>Total</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:4px 2px;font-size:11px">
                  <span>2x Mouse Pro USB</span>
                  <strong><span class="pvSimb">{{ $simbolo }}</span>50.00</strong>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding-top:8px;border-top:1px solid #e2e8f0">
                  <span style="font-size:10.5px;color:#64748b" id="pvIvaTxt">IVA {{ $iva }}% (incl.)</span>
                  <strong style="font-size:12.5px;color:#0f172a">Total: <span class="pvSimb">{{ $simbolo }}</span>50.00 <span id="pvMoneda">{{ $moneda }}</span></strong>
                </div>

                <div class="cfg-doc-banks" id="pvBancosBox">
                  <strong>Cuentas para transferencia:</strong>
                  <div id="pvBanco1">{{ $banco1Nombre }} ({{ $banco1Tipo }}): {{ $banco1Numero }}</div>
                  <div id="pvBanco2">{{ $banco2Nombre }} ({{ $banco2Tipo }}): {{ $banco2Numero }}</div>
                </div>

                <div class="cfg-doc-foot" id="pvPieDoc">{{ $pieDoc }}</div>
              </div>
            </div>
          </div>
        </div>

        {{-- Card Módulos Sincronizados --}}
        <div class="cfg-card">
          <div class="cfg-card-h">
            <h2 class="cfg-card-t"><i class="fa-solid fa-shield-halved" style="color:#16a34a"></i> Módulos Sincronizados</h2>
            <span style="font-size:11.5px;color:#16a34a;font-weight:700">En vivo</span>
          </div>
          <div class="cfg-card-b">
            <div class="cfg-mod-grid">
              <div class="cfg-mod-box">
                <span>Sucursales Activas</span>
                <strong>{{ $sucursalesActivas }}</strong>
              </div>
              <div class="cfg-mod-box">
                <span>Cuentas Bancarias</span>
                <strong>{{ $cuentasBancarias }}</strong>
              </div>
              <div class="cfg-mod-box">
                <span>Personal Activo</span>
                <strong>{{ $personalActivo }}</strong>
              </div>
              <div class="cfg-mod-box">
                <span>Impresoras en Línea</span>
                <strong>{{ $impresorasLinea }}</strong>
              </div>
            </div>

            <a href="{{ route('usuarios.index') }}" class="cfg-mod-link">
              <span>Administrar Usuarios y PINs</span>
              <i class="fa-solid fa-arrow-right" style="font-size:11px"></i>
            </a>
            <a href="{{ route('impresoras.index') }}" class="cfg-mod-link">
              <span>Configurar Impresoras Térmicas</span>
              <i class="fa-solid fa-arrow-right" style="font-size:11px"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  document.querySelectorAll('.cfg-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      document.querySelectorAll('.cfg-tab').forEach(b => b.classList.toggle('is-active', b === btn));
      document.querySelectorAll('.cfg-tab-pane').forEach(p => {
        p.hidden = p.dataset.pane !== target;
      });
    });
  });

  function cfgSetPreviewMode(mode) {
    const box = document.getElementById('cfgDocPreview');
    const lbl = document.getElementById('pvModeLabel');
    const bPdf = document.getElementById('btnPvPdf');
    const bTk = document.getElementById('btnPvTicket');
    if (mode === 'ticket') {
      box.classList.add('is-ticket');
      lbl.textContent = 'Ticket Térmico 80mm · POS';
      bTk.classList.add('is-active');
      bPdf.classList.remove('is-active');
    } else {
      box.classList.remove('is-ticket');
      lbl.textContent = 'PDF Carta (Letter) · Logo sup. derecha';
      bPdf.classList.add('is-active');
      bTk.classList.remove('is-active');
    }
  }

  function cfgSetLogoSize(size, btn) {
    document.getElementById('inpLogoTamano').value = size;
    btn.closest('.cfg-seg').querySelectorAll('button').forEach(b => b.classList.toggle('is-active', b === btn));
    const img = document.getElementById('pvLogoImg');
    if (img) {
      img.className = 'sz-' + size;
    }
  }

  function cfgPreviewLogo(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    document.getElementById('inpEliminarLogo').value = '0';
    document.getElementById('cfgLogoFilename').textContent = 'Archivo seleccionado: ' + file.name;
    const reader = new FileReader();
    reader.onload = function (e) {
      const url = e.target.result;
      const size = document.getElementById('inpLogoTamano').value || 'md';
      document.getElementById('cfgLogoBox').innerHTML = `<img src="${url}" alt="Logo" id="cfgLogoImg">`;
      document.getElementById('pvLogoContainer').innerHTML = `<img src="${url}" alt="Logo" id="pvLogoImg" class="sz-${size}">`;
    };
    reader.readAsDataURL(file);
  }

  function cfgRemoveLogo() {
    document.getElementById('inpEliminarLogo').value = '1';
    document.getElementById('inpLogoFile').value = '';
    document.getElementById('cfgLogoFilename').textContent = 'Sin logo personalizado (predeterminado)';
    const fallbackHtml = `<div style="display:flex;align-items:center;gap:8px"><span style="width:30px;height:30px;border-radius:7px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px">A</span><div style="text-align:left;line-height:1.1"><div style="font-weight:800;font-size:11px;color:#0f172a">APEX TECH</div><div style="font-size:8.5px;color:#64748b">POS &amp; RETAIL</div></div></div>`;
    document.getElementById('cfgLogoBox').innerHTML = fallbackHtml;
    document.getElementById('pvLogoContainer').innerHTML = fallbackHtml;
  }

  function cfgSyncPreview() {
    const nombre = document.getElementById('inpNombreNegocio')?.value.trim() || 'Apex Technology';
    const razon = document.getElementById('inpRazonSocial')?.value.trim() || nombre;
    const nit = document.getElementById('inpNit')?.value.trim() || '';
    const nrc = document.getElementById('inpNrc')?.value.trim() || '';
    const moneda = document.getElementById('inpMoneda')?.value || 'USD';
    const simbolo = document.getElementById('inpSimbolo')?.value.trim() || '$';
    const iva = document.getElementById('inpIva')?.value || '13';
    const inclIva = document.getElementById('chkPrecioIva')?.checked;
    const color = document.getElementById('inpColorPrimario')?.value || '#2563eb';
    const pie = document.getElementById('inpPieDoc')?.value.trim() || '';
    const verBancos = document.getElementById('chkPdfBancos')?.checked;

    document.getElementById('pvEmpresa').textContent = nombre;
    document.getElementById('pvEmpresa').style.color = color;
    document.getElementById('pvRazon').textContent = razon;
    document.getElementById('pvNit').textContent = nit;
    document.getElementById('pvNrc').textContent = nrc;
    document.getElementById('pvMoneda').textContent = moneda;
    document.querySelectorAll('.pvSimb').forEach(el => el.textContent = simbolo);
    document.getElementById('lblIvaPct').textContent = iva;
    document.getElementById('pvIvaTxt').textContent = inclIva ? `IVA ${iva}% (incl.)` : `IVA ${iva}%`;
    document.getElementById('pvTableHead').style.background = color;
    const hexEl = document.getElementById('inpColorHex');
    if (hexEl) hexEl.value = color;
    document.getElementById('pvPieDoc').textContent = pie;

    const b1 = `${document.getElementById('inpBanco1Nombre')?.value || ''} (${document.getElementById('inpBanco1Tipo')?.value || ''}): ${document.getElementById('inpBanco1Numero')?.value || ''}`;
    const b2 = `${document.getElementById('inpBanco2Nombre')?.value || ''} (${document.getElementById('inpBanco2Tipo')?.value || ''}): ${document.getElementById('inpBanco2Numero')?.value || ''}`;
    document.getElementById('pvBanco1').textContent = b1;
    document.getElementById('pvBanco2').textContent = b2;
    document.getElementById('pvBancosBox').style.display = verBancos ? 'block' : 'none';
  }
</script>
@endsection
