@extends('layouts.main')
@section('title','Gestión de Usuarios y Permisos')

@section('content')
@php
  $negocio = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technology');
  $totalPermisos = count($permisos);
  $usuariosData = $usuarios->map(fn ($u) => [
      'id'         => $u->id,
      'nombre'     => $u->nombre,
      'email'      => $u->email,
      'telefono'   => $u->telefono,
      'cargo'      => $u->cargo,
      'direccion'  => $u->direccion,
      'notas'      => $u->notas,
      'rol'        => $u->rol,
      'sucursal'   => $u->etiquetaSucursal(),
      'caja'       => $u->caja,
      'turno'      => $u->turno,
      'tope'       => (float) $u->tope_descuento,
      'permisos'   => $u->permisosEfectivos(),
      'tiene_pin'  => $u->tienePin(),
      'pin_dig'    => $u->pinDigitos(),
      'codigo'     => $u->codigo_acceso,
      'activo'     => (bool) $u->activo,
      'ventas'     => (int) $u->ventas_count,
  ])->values();
@endphp

<style>
.um-page{
  --um-card:#ffffff; --um-soft:#f8fafc; --um-border:#e5e9f2; --um-text:#0f172a;
  --um-muted:#64748b; --um-faint:#94a3b8;
  --um-blue:#2563eb; --um-blue-soft:#eff6ff; --um-green:#16a34a; --um-green-soft:#ecfdf5;
  --um-orange:#e8890c; --um-orange-soft:#fff7ed; --um-purple:#7c3aed; --um-purple-soft:#f5f3ff;
  --um-red:#dc2626; --um-red-soft:#fef2f2;
  color:var(--um-text);
  font-size:13px;
}
html.dark-mode .um-page{
  --um-card:#101c2f; --um-soft:#0b1526; --um-border:#1f2e47; --um-text:#e2e8f0;
  --um-muted:#94a3b8; --um-faint:#64748b;
  --um-blue-soft:rgba(37,99,235,.16); --um-green-soft:rgba(22,163,74,.14);
  --um-orange-soft:rgba(232,137,12,.14); --um-purple-soft:rgba(124,58,237,.16);
  --um-red-soft:rgba(220,38,38,.14);
}

/* ── Encabezado ───────────────────────────────────────────── */
.um-crumbs{display:flex;align-items:center;gap:7px;font-size:11.5px;color:var(--um-faint);margin-bottom:10px}
.um-crumbs span{color:var(--um-faint);opacity:.6}
.um-crumbs a{color:var(--um-faint);text-decoration:none}
.um-crumbs a:hover{color:var(--um-blue)}
.um-crumbs b{color:var(--um-muted);font-weight:600}

.um-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:16px;flex-wrap:wrap}
.um-head-main{display:flex;align-items:center;gap:12px;min-width:0}
.um-head-icon{width:40px;height:40px;border-radius:11px;background:var(--um-blue-soft);color:var(--um-blue);display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.um-head h1{margin:0;font-size:22px;font-weight:800;letter-spacing:-.2px;color:var(--um-text)}
.um-head p{margin:3px 0 0;font-size:12.5px;color:var(--um-muted)}
.um-head-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}

.um-btn{display:inline-flex;align-items:center;gap:7px;height:34px;padding:0 13px;border-radius:8px;
  border:1px solid var(--um-border);background:var(--um-card);color:var(--um-text);
  font-size:12px;font-weight:700;cursor:pointer;text-decoration:none;transition:.15s;white-space:nowrap}
.um-btn i{font-size:11.5px;color:var(--um-muted)}
.um-btn:hover{border-color:#cbd5e1;background:var(--um-soft)}
html.dark-mode .um-btn:hover{border-color:#2b3d5c;background:#0d1a2c}
.um-btn-primary{background:var(--um-blue);border-color:var(--um-blue);color:#fff}
.um-btn-primary i{color:#fff}
.um-btn-primary:hover{background:#1d4ed8;border-color:#1d4ed8;color:#fff}

/* ── KPIs ─────────────────────────────────────────────────── */
.um-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:14px}
.um-kpi{background:var(--um-card);border:1px solid var(--um-border);border-radius:11px;padding:13px 15px;
  display:flex;align-items:flex-start;justify-content:space-between;gap:10px;min-height:82px}
.um-kpi-label{font-size:11.5px;color:var(--um-muted);font-weight:600;margin-bottom:6px}
.um-kpi-value{font-size:21px;font-weight:800;line-height:1;color:var(--um-text);letter-spacing:-.4px}
.um-kpi-value small{font-size:13px;font-weight:600;color:var(--um-faint);margin-left:3px}
.um-kpi-sub{font-size:10.8px;color:var(--um-faint);margin-top:7px;line-height:1.35}
.um-kpi-icon{font-size:16px;margin-top:1px}
.um-kpi-icon.green{color:#22b573}
.um-kpi-icon.purple{color:#8b5cf6}
.um-kpi-icon.blue{color:#3b82f6}
.um-kpi-icon.cyan{color:#0ea5e9}

/* ── Panel principal ──────────────────────────────────────── */
.um-card{background:var(--um-card);border:1px solid var(--um-border);border-radius:11px}
.um-panel-head{display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:12px 14px;border-bottom:1px solid var(--um-border);flex-wrap:wrap}
.um-tabs{display:flex;gap:6px;background:var(--um-soft);border:1px solid var(--um-border);border-radius:9px;padding:4px}
.um-tab{display:inline-flex;align-items:center;gap:7px;border:none;background:transparent;color:var(--um-muted);
  font-size:12px;font-weight:700;padding:7px 12px;border-radius:6px;cursor:pointer;transition:.15s;white-space:nowrap}
.um-tab i{font-size:11px}
.um-tab.is-active{background:var(--um-card);color:var(--um-text);box-shadow:0 1px 3px rgba(15,23,42,.10)}
.um-seg{display:flex;gap:2px;background:var(--um-soft);border:1px solid var(--um-border);border-radius:9px;padding:4px}
.um-seg button{border:none;background:transparent;color:var(--um-muted);font-size:11.5px;font-weight:700;
  padding:6px 11px;border-radius:6px;cursor:pointer;transition:.15s}
.um-seg button.is-active{background:var(--um-card);color:var(--um-text);box-shadow:0 1px 3px rgba(15,23,42,.10)}

.um-filters{display:flex;gap:9px;padding:12px 14px;border-bottom:1px solid var(--um-border);flex-wrap:wrap}
.um-search{position:relative;flex:1 1 300px;min-width:220px}
.um-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:11.5px;color:var(--um-faint)}
.um-search input{width:100%;height:36px;padding:0 12px 0 32px;border:1px solid var(--um-border);border-radius:8px;
  background:var(--um-card);color:var(--um-text);font-size:12px;outline:none}
.um-search input::placeholder{color:var(--um-faint)}
.um-search input:focus{border-color:#93b4f7;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.um-select{height:36px;min-width:170px;padding:0 30px 0 11px;border:1px solid var(--um-border);border-radius:8px;
  background:var(--um-card);color:var(--um-text);font-size:12px;font-weight:600;outline:none;
  appearance:none;background-image:url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 11px center}
.um-select:focus{border-color:#93b4f7}

/* ── Tabla ────────────────────────────────────────────────── */
.um-table-wrap{overflow-x:auto}
.um-table{width:100%;border-collapse:collapse}
.um-table thead th{background:var(--um-soft);color:var(--um-muted);font-size:10.3px;font-weight:800;
  text-transform:uppercase;letter-spacing:.35px;text-align:left;padding:10px 12px;border-bottom:1px solid var(--um-border);white-space:nowrap}
.um-table tbody td{padding:11px 12px;border-bottom:1px solid var(--um-border);vertical-align:middle;font-size:12px}
.um-table tbody tr:last-child td{border-bottom:none}
.um-table tbody tr:hover td{background:rgba(37,99,235,.03)}
.um-user{display:flex;align-items:center;gap:10px;min-width:190px}
.um-avatar{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:800;color:#fff;flex-shrink:0;letter-spacing:.3px}
.um-avatar.is-off{filter:grayscale(.9);opacity:.75}
.um-user-name{font-size:12.5px;font-weight:800;color:var(--um-text);line-height:1.25}
.um-user-meta{font-size:11px;color:var(--um-muted);margin-top:2px;line-height:1.3}
.um-user-meta b{color:var(--um-muted);font-weight:700}
.um-user-sub{font-size:10.5px;color:var(--um-faint)}

.um-cell{line-height:1.45}
.um-cell-main{color:var(--um-text);font-size:11.8px}
.um-cell-main.link{color:#2f6fed;text-decoration:none;font-weight:600}
.um-cell-main.link:hover{text-decoration:underline}
.um-cell-sub{font-size:10.8px;color:var(--um-muted);margin-top:2px}
.um-cell-sub b{color:var(--um-text);font-weight:700}
.um-cell-faint{font-size:10.4px;color:var(--um-faint);margin-top:3px}

.um-role{display:inline-flex;align-items:center;gap:6px;font-size:11.6px;font-weight:800;line-height:1.3}
.um-role i{font-size:11px}
.um-role.admin{color:#e8890c !important}
.um-role.supervisor{color:#7c3aed !important}
.um-role.cajero{color:#2563eb !important}
.um-role.vendedor{color:#16a34a !important}
.um-role.bodeguero{color:#0891b2 !important}
.um-role.contador{color:#64748b !important}

.um-pin{display:inline-flex;align-items:center;gap:6px;font-size:11.4px;font-weight:800}
.um-pin.ok{color:#0f9d58 !important}
.um-pin.off{color:#d97706 !important}
.um-pin i{font-size:11px}
.um-code-chip{display:inline-flex;align-items:center;gap:4px;margin-top:5px;padding:2px 8px;border-radius:6px;
  background:#eef4ff;color:#2563eb;font-size:10.8px;font-weight:800;letter-spacing:.5px}
.um-code-chip i{font-size:9.5px}
html.dark-mode .um-code-chip{background:rgba(37,99,235,.18);color:#93c5fd}

.um-state{display:inline-flex;align-items:center;gap:6px;font-size:11.4px;font-weight:700}
.um-state.on{color:#16a34a !important}
.um-state.off{color:#64748b !important}
.um-state i{font-size:11px}

.um-actions{display:flex;gap:5px;justify-content:flex-end;flex-wrap:nowrap}
.um-mini{display:inline-flex;align-items:center;gap:5px;height:27px;padding:0 9px;border-radius:6px;
  border:1px solid var(--um-border);background:var(--um-card);color:var(--um-text);font-size:11px;font-weight:700;
  cursor:pointer;transition:.15s;white-space:nowrap}
.um-mini i{font-size:10px;color:var(--um-muted)}
.um-mini:hover{background:var(--um-soft);border-color:#cbd5e1}
.um-mini.warn{color:#c2740b;border-color:#f6d9a8;background:#fffaf0}
.um-mini.warn i{color:#c2740b}
.um-mini.ok{color:#0f9d58;border-color:#bfe8cf;background:#f1fbf5}
.um-mini.ok i{color:#0f9d58}
html.dark-mode .um-mini.warn{background:rgba(232,137,12,.12);border-color:rgba(232,137,12,.35)}
html.dark-mode .um-mini.ok{background:rgba(22,163,74,.12);border-color:rgba(22,163,74,.35)}

.um-empty{padding:26px;text-align:center;color:var(--um-muted);font-size:12px}

/* ── Matriz ───────────────────────────────────────────────── */
.um-matriz-head{padding:14px 16px 4px}
.um-matriz-head h3{margin:0;font-size:14px;font-weight:800;color:var(--um-text)}
.um-matriz-head p{margin:3px 0 0;font-size:11.5px;color:var(--um-muted)}
.um-matriz th.um-role-col{text-align:center;min-width:150px}
.um-matriz th.um-role-col .um-mrole{display:block;font-size:11.4px;font-weight:800;text-transform:none;letter-spacing:0}
.um-matriz th.um-role-col small{display:block;margin-top:2px;font-size:10.3px;font-weight:600;color:var(--um-faint);text-transform:none;letter-spacing:0}
.um-matriz td{text-align:center;padding:10px 8px}
.um-matriz td.um-perm-cell{text-align:left;min-width:250px}
.um-perm-name{font-size:12px;font-weight:700;color:var(--um-text)}
.um-perm-mod{font-size:10.4px;color:var(--um-faint);margin-top:2px}
.um-check{width:24px;height:24px;border-radius:6px;border:1px solid #cfe9d9;background:#eafaf0;color:#16a34a;
  display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-size:10px;transition:.15s}
.um-check.off{border-color:#e6eaf2;background:var(--um-soft);color:#94a3b8}
.um-check.locked{cursor:not-allowed;opacity:.85}
.um-check:hover:not(.locked){transform:scale(1.06)}
html.dark-mode .um-check{border-color:rgba(22,163,74,.4);background:rgba(22,163,74,.14)}
html.dark-mode .um-check.off{border-color:var(--um-border);background:var(--um-soft);color:#64748b}

/* ── Modales ──────────────────────────────────────────────── */
.um-modal{position:fixed;inset:0;z-index:1200;display:none;align-items:center;justify-content:center;padding:20px;
  background:rgba(15,23,42,.72)}
.um-modal.is-open{display:flex}
.um-modal-card{width:100%;max-width:760px;max-height:92vh;overflow:auto;background:#ffffff;
  border:1px solid #dbe3ef;border-radius:14px;box-shadow:0 28px 80px rgba(15,23,42,.45);opacity:1;isolation:isolate}
html.dark-mode .um-modal-card{background:#101c2f;border-color:#24324a}
.um-modal-card.sm{max-width:430px}
.um-modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px 12px;
  background:inherit;border-bottom:1px solid var(--um-border);position:sticky;top:0;z-index:2}
.um-modal-head h2{margin:0;font-size:16.5px;font-weight:800;color:var(--um-text)}
.um-modal-head p{margin:3px 0 0;font-size:11.6px;color:var(--um-muted)}
.um-modal-x{border:none;background:transparent;color:var(--um-faint);font-size:18px;line-height:1;cursor:pointer;padding:2px 4px}
.um-modal-x:hover{color:var(--um-text)}
.um-modal-body{padding:0 20px 4px}
.um-modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:14px 20px 18px;border-top:1px solid var(--um-border);margin-top:14px}
.um-modal-foot .um-btn{height:36px}

.um-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px 14px;padding:0 20px}
.um-field{min-width:0}
.um-field.full{grid-column:1 / -1}
.um-field label{display:block;font-size:11.3px;font-weight:700;color:var(--um-muted);margin-bottom:5px}
.um-field label b{color:var(--um-red);margin-left:2px}
.um-input,.um-field select,.um-field input{width:100%;height:36px;border:1px solid var(--um-border);border-radius:8px;
  background:var(--um-card);color:var(--um-text);font-size:12px;padding:0 11px;outline:none}
.um-field select{appearance:none;padding-right:28px;
  background-image:url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 10px center}
.um-field input:focus,.um-field select:focus,.um-field textarea:focus{border-color:#93b4f7;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.um-field input::placeholder,.um-field textarea::placeholder{color:var(--um-faint)}
.um-field textarea{width:100%;min-height:64px;border:1px solid var(--um-border);border-radius:8px;background:var(--um-card);color:var(--um-text);font-size:12px;padding:9px 11px;outline:none;resize:vertical;font-family:inherit}
.um-inline{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.um-input-group{display:flex;gap:7px}
.um-input-group input{flex:1;min-width:0}
.um-input-group .um-mini{height:36px;padding:0 11px}
.um-hint{font-size:10.5px;color:var(--um-faint);margin-top:4px;line-height:1.35}
.um-eye{position:relative}
.um-eye input{padding-right:34px}
.um-eye button{position:absolute;right:2px;top:2px;height:32px;width:30px;border:none;background:transparent;
  color:var(--um-faint);cursor:pointer;border-radius:6px}
.um-eye button:hover{color:var(--um-text)}

.um-perms{border:1px solid var(--um-border);border-radius:9px;margin:14px 20px 0;padding:11px 12px;background:#f8fafc}
html.dark-mode .um-perms{background:#0b1526}
.um-perms-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:9px;flex-wrap:wrap}
.um-perms-head strong{font-size:11.6px;color:var(--um-text)}
.um-perms-head span{font-size:10.6px;color:var(--um-faint)}
.um-perms-grid{display:grid;grid-template-columns:1fr 1fr;gap:7px 12px}
@media (max-width:900px){.um-perms-grid{grid-template-columns:1fr}}
.um-perm-group{margin-top:10px}
.um-perm-group:first-of-type{margin-top:0}
.um-perm-group-title{font-size:10.4px;font-weight:800;color:var(--um-muted);text-transform:uppercase;letter-spacing:.45px;margin:0 0 6px}
.um-perm{display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--um-border);
  border-radius:7px;padding:7px 9px;font-size:11.2px;color:var(--um-text);cursor:pointer;line-height:1.25}
html.dark-mode .um-perm{background:#101c2f}
.um-perm input{width:14px;height:14px;accent-color:#2563eb;flex-shrink:0;margin:0}
.um-perm:hover{border-color:#bfd3f8}

.um-alert{margin:12px 20px 0;border-radius:8px;padding:9px 11px;font-size:11.5px;font-weight:600;
  background:var(--um-red-soft);color:#b91c1c;border:1px solid rgba(220,38,38,.25)}
.um-alert ul{margin:0;padding-left:16px}

.um-tmp{margin:12px 0 0;border:1px solid var(--um-border);border-radius:8px;background:var(--um-soft);padding:9px 11px}
.um-tmp-label{font-size:10.6px;color:var(--um-muted);margin-bottom:3px}
.um-tmp-row{display:flex;align-items:center;justify-content:space-between;gap:10px}
.um-tmp-row code{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13.5px;font-weight:800;color:var(--um-text);letter-spacing:.4px}
.um-copy{border:none;background:transparent;color:#2563eb;font-size:11px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:5px}
.um-copy:hover{text-decoration:underline}

.um-toast{position:fixed;right:20px;bottom:20px;z-index:1300;background:#0f9d58;color:#fff;border-radius:9px;
  padding:11px 16px;font-size:12px;font-weight:700;box-shadow:0 12px 30px rgba(15,23,42,.28);
  display:none;align-items:center;gap:8px}
.um-toast.is-open{display:flex}

@media (max-width:1100px){
  .um-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (max-width:720px){
  .um-kpis{grid-template-columns:1fr}
  .um-form-grid{grid-template-columns:1fr}
  .um-perms-grid{grid-template-columns:1fr}
  .um-head-actions{width:100%}
}
</style>

<div class="um-page">

  <nav class="um-crumbs">
    <a href="{{ route('dashboard') }}">{{ $negocio }}</a><span>/</span>
    <a href="{{ route('usuarios.index') }}">Administración</a><span>/</span>
    <b>Gestión de Usuarios</b>
  </nav>

  <header class="um-head">
    <div class="um-head-main">
      <div class="um-head-icon"><i class="fa-solid fa-user-gear"></i></div>
      <div>
        <h1>Gestión de Usuarios y Permisos</h1>
        <p>Control de accesos, roles operativos, cajas asignadas, topes de descuento y PIN rápido POS.</p>
      </div>
    </div>
    <div class="um-head-actions">
      <a href="{{ route('dashboard') }}" class="um-btn"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('usuarios.exportar') }}" class="um-btn"><i class="fa-solid fa-download"></i> Exportar CSV</a>
      <button type="button" class="um-btn um-btn-primary" onclick="umAbrirUsuario(null)">
        <i class="fa-solid fa-user-plus"></i> Nuevo Usuario
      </button>
    </div>
  </header>

  <section class="um-kpis">
    <div class="um-kpi">
      <div>
        <div class="um-kpi-label">Personal Activo</div>
        <div class="um-kpi-value">{{ $activos }} <small>/ {{ $totalUsuarios }}</small></div>
        <div class="um-kpi-sub">
          @if($suspendidos === 0)
            Sin cuentas suspendidas
          @else
            {{ $suspendidos }} {{ $suspendidos === 1 ? 'cuenta suspendida' : 'cuentas suspendidas' }}
          @endif
        </div>
      </div>
      <i class="fa-solid fa-user-check um-kpi-icon green"></i>
    </div>

    <div class="um-kpi">
      <div>
        <div class="um-kpi-label">Nivel de Supervisión</div>
        <div class="um-kpi-value">{{ $supervision }}</div>
        <div class="um-kpi-sub">Admins y supervisores con autorización de anulaciones</div>
      </div>
      <i class="fa-solid fa-shield-halved um-kpi-icon purple"></i>
    </div>

    <div class="um-kpi">
      <div>
        <div class="um-kpi-label">Cobertura PIN Rápido POS</div>
        <div class="um-kpi-value">{{ $conPin }} <small>/ {{ $totalUsuarios }}</small></div>
        <div class="um-kpi-sub">Cambio rápido de cajero y autorización de descuentos</div>
      </div>
      <i class="fa-solid fa-key um-kpi-icon blue"></i>
    </div>

    <div class="um-kpi">
      <div>
        <div class="um-kpi-label">Sucursales Asignadas</div>
        <div class="um-kpi-value">{{ $sucursalesCount }}</div>
        <div class="um-kpi-sub">Matriz y sucursales con personal asignado</div>
      </div>
      <i class="fa-solid fa-building-user um-kpi-icon cyan"></i>
    </div>
  </section>

  <section class="um-card">
    <div class="um-panel-head">
      <div class="um-tabs">
        <button type="button" class="um-tab is-active" data-tab="directorio">
          <i class="fa-solid fa-address-book"></i> Directorio de Personal ({{ $totalUsuarios }})
        </button>
        <button type="button" class="um-tab" data-tab="matriz">
          <i class="fa-solid fa-shield-halved"></i> Matriz de Roles y Permisos
        </button>
      </div>
      <div class="um-seg" id="umEstadoSeg">
        <button type="button" class="is-active" data-estado="todos">Todos</button>
        <button type="button" data-estado="activos">Activos</button>
        <button type="button" data-estado="suspendidos">Suspendidos</button>
      </div>
    </div>

    <div class="um-filters" id="umFiltros">
      <div class="um-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="umBuscar" placeholder="Buscar por nombre, correo, teléfono o caja...">
      </div>
      <select class="um-select" id="umFiltroRol">
        <option value="">Todos los roles</option>
        @foreach($roles as $clave => $info)
          <option value="{{ $clave }}">{{ $info['label'] }}</option>
        @endforeach
      </select>
      <select class="um-select" id="umFiltroSucursal">
        <option value="">Todas las sucursales</option>
        @foreach($sucursales as $sucursal)
          <option value="{{ $sucursal }}">{{ $sucursal }}</option>
        @endforeach
      </select>
    </div>

    {{-- ══════════ DIRECTORIO ══════════ --}}
    <div class="um-tab-pane" id="umPaneDirectorio">
      <div class="um-table-wrap">
        <table class="um-table" id="umTablaUsuarios">
          <thead>
            <tr>
              <th style="min-width:200px">Usuario</th>
              <th style="min-width:210px">Acceso / Última Conexión</th>
              <th style="min-width:170px">Rol y Tope Desc.</th>
              <th style="min-width:190px">Sucursal / Caja</th>
              <th style="min-width:130px">Seguridad POS</th>
              <th style="min-width:100px">Estado</th>
              <th style="text-align:right;min-width:210px">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($usuarios as $u)
              @php
                $rolInfo = $roles[$u->rol] ?? ['label' => ucfirst($u->rol), 'color' => '#64748b', 'icono' => 'fa-user'];
                $esPropio = $u->id === session('user_id');
                $ultima = $u->ultima_conexion;
                if ($ultima) {
                    if ($ultima->isToday())       { $ultimaTxt = 'Hoy · ' . $ultima->format('H:i'); }
                    elseif ($ultima->isYesterday()) { $ultimaTxt = 'Ayer · ' . $ultima->format('H:i'); }
                    else                          { $ultimaTxt = $ultima->format('d/m/Y · H:i'); }
                } else {
                    $ultimaTxt = 'Sin accesos registrados';
                }
              @endphp
              <tr data-id="{{ $u->id }}"
                  data-estado="{{ $u->activo ? 'activos' : 'suspendidos' }}"
                  data-rol="{{ $u->rol }}"
                  data-sucursal="{{ $u->etiquetaSucursal() }}"
                  data-buscar="{{ mb_strtolower($u->nombre . ' ' . $u->email . ' ' . ($u->telefono ?: '') . ' ' . $u->etiquetaCaja() . ' ' . $u->etiquetaSucursal() . ' ' . ($u->codigo_acceso ?: '')) }}">
                <td>
                  <div class="um-user">
                    <span class="um-avatar {{ $u->activo ? '' : 'is-off' }}" style="background:{{ $rolInfo['color'] }}">{{ $u->iniciales() }}</span>
                    <div>
                      <div class="um-user-name">{{ $u->nombre }}</div>
                      <div class="um-user-meta">
                        {{ $u->telefono ?: 'Sin teléfono' }} · <b>{{ (int) $u->ventas_count }}</b>
                      </div>
                      <div class="um-user-sub">ventas</div>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="um-cell">
                    <a href="mailto:{{ $u->email }}" class="um-cell-main link">{{ $u->email }}</a>
                    <div class="um-cell-sub">{{ $ultimaTxt }}@if($u->ultima_ip) · IP <b>{{ $u->ultima_ip }}</b>@endif</div>
                    @if($u->tieneCodigo())
                      <span class="um-code-chip" title="Código de acceso para iniciar sesión sin contraseña"><i class="fa-solid fa-hashtag"></i> {{ $u->codigo_acceso }}</span>
                    @else
                      <div class="um-cell-faint">Sin código de acceso</div>
                    @endif
                  </div>
                </td>
                <td>
                  <div class="um-cell">
                    <span class="um-role {{ $u->rol }}"><i class="fa-solid {{ $rolInfo['icono'] }}"></i> {{ $rolInfo['label'] }}</span>
                    <div class="um-cell-sub">Máx. desc.: <b>{{ rtrim(rtrim(number_format((float) $u->tope_descuento, 2, '.', ''), '0'), '.') ?: '0' }}%</b> · {{ $u->totalPermisos() }}/{{ $totalPermisos }} permisos</div>
                  </div>
                </td>
                <td>
                  <div class="um-cell">
                    <div class="um-cell-main">{{ $u->etiquetaSucursal() }}</div>
                    <div class="um-cell-sub">{{ $u->etiquetaCaja() }}@if($u->turno) · {{ $u->turno }}@endif</div>
                    <div class="um-cell-faint">Alta: {{ optional($u->created_at)->format('d/m/Y') }}</div>
                  </div>
                </td>
                <td>
                  @if($u->tienePin())
                    <span class="um-pin ok"><i class="fa-solid fa-key"></i> PIN activo ({{ $u->pinDigitos() }} díg.)</span>
                  @else
                    <span class="um-pin off"><i class="fa-solid fa-triangle-exclamation"></i> Sin PIN POS</span>
                  @endif
                </td>
                <td>
                  @if($u->activo)
                    <span class="um-state on"><i class="fa-solid fa-circle-check"></i> Activo</span>
                  @else
                    <span class="um-state off"><i class="fa-solid fa-circle-pause"></i> Suspendido</span>
                  @endif
                </td>
                <td>
                  <div class="um-actions">
                    <button type="button" class="um-mini" onclick="umAbrirUsuario({{ $u->id }})">
                      <i class="fa-solid fa-pen"></i> Editar
                    </button>
                    <button type="button" class="um-mini" onclick="umAbrirSeguridad({{ $u->id }})">
                      <i class="fa-solid fa-key"></i> PIN / Clave
                    </button>
                    @if(!$esPropio)
                      <button type="button" class="um-mini {{ $u->activo ? 'warn' : 'ok' }}" onclick="umToggle({{ $u->id }}, {{ $u->activo ? 1 : 0 }})">
                        <i class="fa-solid fa-{{ $u->activo ? 'ban' : 'rotate-right' }}"></i> {{ $u->activo ? 'Suspender' : 'Reactivar' }}
                      </button>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="7"><div class="um-empty">Aún no hay usuarios registrados.</div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="um-empty" id="umSinResultados" hidden>No hay usuarios que coincidan con los filtros aplicados.</div>
    </div>

    {{-- ══════════ MATRIZ ══════════ --}}
    <div class="um-tab-pane" id="umPaneMatriz" hidden>
      <div class="um-matriz-head">
        <h3>Matriz Operativa por Rol</h3>
        <p>Haz clic en cualquier permiso para activarlo o quitarlo. El cambio se guarda automáticamente para la plantilla del rol.</p>
      </div>
      <div class="um-table-wrap">
        <table class="um-table um-matriz" id="umMatriz">
          <thead>
            <tr>
              <th>Permiso / Capacidad del Sistema</th>
              @foreach($rolesMatriz as $rol)
                @php $info = $roles[$rol]; @endphp
                <th class="um-role-col">
                  <span class="um-mrole" style="color:{{ $info['color'] }}">{{ $info['label'] }}</span>
                  <small>{{ $resumenRoles[$rol]['usuarios'] }} {{ $resumenRoles[$rol]['usuarios'] === 1 ? 'usuario' : 'usuarios' }} · Desc. {{ rtrim(rtrim(number_format($resumenRoles[$rol]['tope'], 2, '.', ''), '0'), '.') ?: '0' }}%</small>
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($permisos as $clave => $permiso)
              <tr>
                <td class="um-perm-cell">
                  <div class="um-perm-name">{{ $permiso['label'] }}</div>
                  <div class="um-perm-mod">{{ $permiso['modulo'] }}</div>
                </td>
                @foreach($rolesMatriz as $rol)
                  @php
                    $activo = (bool) ($matriz[$rol][$clave] ?? false);
                  @endphp
                  <td>
                    <button type="button"
                            class="um-check {{ $activo ? '' : 'off' }}"
                            data-rol="{{ $rol }}" data-permiso="{{ $clave }}"
                            data-activo="{{ $activo ? 1 : 0 }}"
                            title="Clic para activar o quitar este permiso">
                      <i class="fa-solid fa-{{ $activo ? 'check' : 'xmark' }}"></i>
                    </button>
                  </td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

{{-- ══════════ MODAL USUARIO ══════════ --}}
<div class="um-modal" id="umModalUsuario">
  <div class="um-modal-card" role="dialog" aria-modal="true" aria-labelledby="umModalTitulo">
    <div class="um-modal-head">
      <div>
        <h2 id="umModalTitulo">Registrar Nuevo Usuario</h2>
        <p id="umModalSub">Configura credenciales, rol operativo, caja asignada y permisos granulares.</p>
      </div>
      <button type="button" class="um-modal-x" onclick="umCerrar('umModalUsuario')" aria-label="Cerrar">&times;</button>
    </div>

    @if($errors->any())
      <div class="um-alert">
        <ul>
          @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form id="umForm" method="POST" action="{{ route('usuarios.guardar') }}" novalidate>
      @csrf
      <input type="hidden" name="_method" value="PUT" id="umFormMethod" disabled>
      <input type="hidden" name="_modal" value="{{ old('_modal', 'crear') }}" id="umFormModal">
      <input type="hidden" name="permisos_present" value="1">

      <div class="um-form-grid">
        <div class="um-field">
          <label>Nombre completo <b>*</b></label>
          <input type="text" name="nombre" id="umNombre" value="{{ old('nombre') }}" placeholder="Ej. Andrea Carolina Mejía" required>
        </div>
        <div class="um-field">
          <label>Correo electrónico (Login) <b>*</b></label>
          <input type="email" name="email" id="umEmail" value="{{ old('email') }}" placeholder="usuario@apextech.sv" required>
        </div>

        <div class="um-field">
          <label>Teléfono de contacto</label>
          <input type="text" name="telefono" id="umTelefono" value="{{ old('telefono') }}" placeholder="7000-0000">
        </div>
        <div class="um-field">
          <label>Cargo / puesto</label>
          <input type="text" name="cargo" id="umCargo" value="{{ old('cargo') }}" placeholder="Ej. Cajera principal, Supervisor de turno">
        </div>

        <div class="um-field">
          <label>Rol operativo <b>*</b></label>
          <select name="rol" id="umRol" required>
            @foreach($roles as $clave => $info)
              <option value="{{ $clave }}" {{ old('rol') === $clave ? 'selected' : '' }}>{{ $info['label'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="um-field">
          <label>Sucursal asignada</label>
          <select name="sucursal" id="umSucursal">
            @foreach($sucursales as $sucursal)
              <option value="{{ $sucursal }}" {{ old('sucursal') === $sucursal ? 'selected' : '' }}>{{ $sucursal }}</option>
            @endforeach
          </select>
        </div>

        <div class="um-field">
          <label>Caja y turno habitual</label>
          <div class="um-inline">
            <select name="caja" id="umCaja">
              <option value="">Sin caja</option>
              @foreach($cajas as $caja)
                <option value="{{ $caja->id }}" {{ (string) old('caja') === (string) $caja->id ? 'selected' : '' }}>
                  {{ $caja->nombre }} #{{ str_pad((string) $caja->id, 2, '0', STR_PAD_LEFT) }}
                </option>
              @endforeach
            </select>
            <select name="turno" id="umTurno">
              <option value="">Sin turno</option>
              @foreach($turnos as $turno)
                <option value="{{ $turno }}" {{ old('turno') === $turno ? 'selected' : '' }}>{{ $turno }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="um-field">
          <label>Tope máximo de descuento (%)</label>
          <input type="number" name="tope_descuento" id="umTope" min="0" max="100" step="1" value="{{ old('tope_descuento', 0) }}">
        </div>

        <div class="um-field">
          <label>PIN Rápido POS (4–6 dígitos)</label>
          <div class="um-input-group">
            <div class="um-eye" style="flex:1">
              <input type="text" name="pin" id="umPin" inputmode="numeric" maxlength="6" autocomplete="off"
                     value="{{ old('pin') }}" placeholder="••••">
              <button type="button" onclick="umVerPin('umPin', this)" title="Mostrar / ocultar PIN"><i class="fa-regular fa-eye"></i></button>
            </div>
            <button type="button" class="um-mini" onclick="umGenerarPin('umPin')"><i class="fa-solid fa-dice"></i> Generar</button>
          </div>
          <div class="um-hint">Para cambio rápido de cajero y autorización en POS.</div>
        </div>
        <div class="um-field">
          <label id="umPasswordLabel">Contraseña de acceso</label>
          <div class="um-input-group">
            <div class="um-eye" style="flex:1">
              <input type="password" name="password" id="umPassword" autocomplete="new-password" placeholder="Dejar vacío para generar automática">
              <button type="button" onclick="umVerPin('umPassword', this)" title="Mostrar / ocultar"><i class="fa-regular fa-eye"></i></button>
            </div>
            <button type="button" class="um-mini" onclick="umGenerarClave()"><i class="fa-solid fa-wand-magic-sparkles"></i> Generar</button>
          </div>
          <div class="um-hint" id="umPasswordHint">Si la dejas vacía, el sistema generará una clave temporal.</div>
        </div>

        <div class="um-field">
          <label>Código de acceso (Login por Código)</label>
          <div class="um-input-group">
            <input type="text" name="codigo_acceso" id="umCodigoAcceso" maxlength="20" autocomplete="off" spellcheck="false"
                   value="{{ old('codigo_acceso') }}" placeholder="Ej. APX-7K2M9Q" style="text-transform:uppercase">
            <button type="button" class="um-mini" onclick="umGenerarCodigoAcceso()"><i class="fa-solid fa-dice"></i> Generar</button>
          </div>
          <div class="um-hint">Con este código el usuario inicia sesión desde la pestaña «Código». Si lo dejas vacío al crear la cuenta, se generará uno automáticamente.</div>
        </div>

        <div class="um-field">
          <label>Dirección</label>
          <input type="text" name="direccion" id="umDireccion" value="{{ old('direccion') }}" placeholder="Colonia, municipio, referencia">
        </div>
        <div class="um-field">
          <label>Notas internas</label>
          <textarea name="notas" id="umNotas" rows="2" placeholder="Observaciones internas (solo administración)">{{ old('notas') }}</textarea>
        </div>
      </div>

      <div class="um-perms">
        <div class="um-perms-head">
          <div>
            <strong>Permisos asignados al usuario</strong>
            <div style="font-size:10.5px;color:var(--um-faint);margin-top:2px">Marca los accesos que tendrá este usuario en todo el sistema.</div>
          </div>
          <div style="display:flex;gap:6px;align-items:center">
            <span id="umPermsHint">Prefllenado según rol</span>
            <button type="button" class="um-mini" onclick="umMarcarPermisos(true)">Todos</button>
            <button type="button" class="um-mini" onclick="umMarcarPermisos(false)">Ninguno</button>
          </div>
        </div>
        @php
          $permisosPorModulo = collect($permisos)->groupBy('modulo', true);
        @endphp
        @foreach($permisosPorModulo as $modulo => $items)
          <div class="um-perm-group">
            <div class="um-perm-group-title">{{ $modulo }}</div>
            <div class="um-perms-grid">
              @foreach($items as $clave => $permiso)
                <label class="um-perm">
                  <input type="checkbox" name="permisos[]" value="{{ $clave }}" data-permiso="{{ $clave }}">
                  <span>{{ $permiso['label'] }}</span>
                </label>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>

      <div class="um-modal-foot">
        <button type="button" class="um-btn" onclick="umCerrar('umModalUsuario')">Cancelar</button>
        <button type="submit" class="um-btn um-btn-primary" id="umSubmit">Crear Usuario</button>
      </div>
    </form>
  </div>
</div>

{{-- ══════════ MODAL SEGURIDAD ══════════ --}}
<div class="um-modal" id="umModalSeguridad">
  <div class="um-modal-card sm" role="dialog" aria-modal="true" aria-labelledby="umSegTitulo">
    <div class="um-modal-head">
      <div>
        <h2 id="umSegTitulo" style="color:#2563eb;font-size:13px;font-weight:800;margin-bottom:4px">Seguridad de Acceso</h2>
        <p id="umSegNombre" style="font-size:16px;font-weight:800;color:var(--um-text);margin:0">Usuario</p>
      </div>
      <button type="button" class="um-modal-x" onclick="umCerrar('umModalSeguridad')" aria-label="Cerrar">&times;</button>
    </div>

    <form id="umSegForm" method="POST" action="" novalidate>
      @csrf
      <div class="um-modal-body">
        <div class="um-field">
          <label>Nuevo PIN rápido POS (4–6 dígitos)</label>
          <div class="um-input-group">
            <input type="text" name="pin" id="umSegPin" inputmode="numeric" maxlength="6" autocomplete="off" placeholder="••••">
            <button type="button" class="um-mini" onclick="umGenerarPin('umSegPin')"><i class="fa-solid fa-rotate"></i> Aleatorio</button>
          </div>
        </div>

        <div class="um-tmp">
          <div class="um-tmp-label">Clave temporal sugerida para <span id="umSegEmail">usuario@apextech.sv</span></div>
          <div class="um-tmp-row">
            <code id="umSegClave">Apx#000000</code>
            <button type="button" class="um-copy" onclick="umCopiarClave()"><i class="fa-regular fa-copy"></i> Copiar</button>
          </div>
        </div>
        <input type="hidden" name="password" id="umSegPassword">
      </div>

      <div class="um-modal-foot">
        <button type="button" class="um-btn" onclick="umCerrar('umModalSeguridad')">Cancelar</button>
        <button type="submit" class="um-btn um-btn-primary">Guardar PIN y Clave</button>
      </div>
    </form>
  </div>
</div>

<div class="um-toast" id="umToast"><i class="fa-solid fa-circle-check"></i> <span></span></div>

@push('scripts')
<script>
(function () {
  const USUARIOS = @json($usuariosData);
  const PLANTILLAS = @json(\App\Support\Permisos::PLANTILLAS);
  const ROLES = @json($roles);
  const CSRF = document.querySelector('meta[name="csrf-token"]').content;
  const porId = {};
  USUARIOS.forEach(u => porId[u.id] = u);

  const modalUsuario = document.getElementById('umModalUsuario');
  const modalSeguridad = document.getElementById('umModalSeguridad');
  const form = document.getElementById('umForm');
  const segForm = document.getElementById('umSegForm');
  let editando = null;
  let seguridadId = null;

  /* ── Utilidades de modal ─────────────────────────────── */
  window.umCerrar = function (id) {
    document.getElementById(id).classList.remove('is-open');
    document.body.style.overflow = '';
  };
  function abrir(id) {
    document.getElementById(id).classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  /* ── Tabs / filtros ──────────────────────────────────── */
  const tabs = document.querySelectorAll('.um-tab');
  const paneDirectorio = document.getElementById('umPaneDirectorio');
  const paneMatriz = document.getElementById('umPaneMatriz');
  const filtros = document.getElementById('umFiltros');
  const seg = document.getElementById('umEstadoSeg');

  tabs.forEach(tab => tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.toggle('is-active', t === tab));
    const esDirectorio = tab.dataset.tab === 'directorio';
    paneDirectorio.hidden = !esDirectorio;
    paneMatriz.hidden = esDirectorio;
    filtros.style.display = esDirectorio ? '' : 'none';
    seg.style.display = esDirectorio ? '' : 'none';
  }));

  const buscar = document.getElementById('umBuscar');
  const fRol = document.getElementById('umFiltroRol');
  const fSucursal = document.getElementById('umFiltroSucursal');
  let estadoActual = 'todos';

  seg.querySelectorAll('button').forEach(b => b.addEventListener('click', () => {
    seg.querySelectorAll('button').forEach(x => x.classList.toggle('is-active', x === b));
    estadoActual = b.dataset.estado;
    aplicarFiltros();
  }));

  [buscar, fRol, fSucursal].forEach(el => el.addEventListener('input', aplicarFiltros));
  [fRol, fSucursal].forEach(el => el.addEventListener('change', aplicarFiltros));

  function aplicarFiltros() {
    const texto = (buscar.value || '').trim().toLowerCase();
    const rol = fRol.value;
    const sucursal = fSucursal.value;
    let visibles = 0;

    document.querySelectorAll('#umTablaUsuarios tbody tr[data-id]').forEach(tr => {
      const coincideTexto = !texto || (tr.dataset.buscar || '').includes(texto);
      const coincideEstado = estadoActual === 'todos' || tr.dataset.estado === estadoActual;
      const coincideRol = !rol || tr.dataset.rol === rol;
      const coincideSucursal = !sucursal || tr.dataset.sucursal === sucursal;
      const visible = coincideTexto && coincideEstado && coincideRol && coincideSucursal;
      tr.hidden = !visible;
      if (visible) visibles++;
    });

    document.getElementById('umSinResultados').hidden = visibles > 0;
  }

  /* ── Permisos: plantillas por rol ────────────────────── */
  const checks = () => Array.from(document.querySelectorAll('#umForm input[name="permisos[]"]'));

  function marcarPlantilla(rol) {
    const activos = PLANTILLAS[rol] || [];
    checks().forEach(c => c.checked = activos.includes(c.dataset.permiso));
  }

  function actualizarHint(rol) {
    const label = (ROLES[rol] || {}).label || rol;
    document.getElementById('umPermsHint').textContent = 'Plantilla: ' + label;
  }

  window.umMarcarPermisos = function (estado) {
    checks().forEach(c => c.checked = !!estado);
    document.getElementById('umPermsHint').textContent = estado ? 'Todos los permisos marcados' : 'Sin permisos marcados';
  };

  document.getElementById('umRol').addEventListener('change', function () {
    marcarPlantilla(this.value);
    actualizarHint(this.value);
    const tope = (ROLES[this.value] || {}).tope;
    if (tope !== undefined) document.getElementById('umTope').value = tope;
  });

  /* ── Abrir modal usuario (crear / editar) ────────────── */
  window.umAbrirUsuario = function (id) {
    editando = id || null;
    form.reset();
    document.getElementById('umFormMethod').disabled = true;
    document.getElementById('umFormModal').value = id ? 'editar:' + id : 'crear';
    document.getElementById('umModalTitulo').textContent = id ? 'Editar perfil: ' + ((porId[id] || {}).nombre || 'Usuario') : 'Registrar Nuevo Usuario';
    document.getElementById('umModalSub').textContent = 'Configura credenciales, rol operativo, caja asignada y permisos granulares.';
    document.getElementById('umSubmit').textContent = id ? 'Guardar Cambios' : 'Crear Usuario';
    document.getElementById('umPin').value = '';
    document.getElementById('umPin').placeholder = '••••';
    document.getElementById('umPassword').value = '';
    document.getElementById('umCodigoAcceso').value = '';
    document.getElementById('umPasswordLabel').textContent = id ? 'Nueva contraseña (opcional)' : 'Contraseña de acceso';
    document.getElementById('umPasswordHint').textContent = id
      ? 'Déjala en blanco para mantener la contraseña actual.'
      : 'Si la dejas vacía, el sistema generará una clave temporal.';

    if (id) {
      const u = porId[id] || {};
      form.action = '{{ url('usuarios') }}/' + id;
      document.getElementById('umFormMethod').disabled = false;
      document.getElementById('umNombre').value = u.nombre || '';
      document.getElementById('umEmail').value = u.email || '';
      document.getElementById('umTelefono').value = u.telefono || '';
      document.getElementById('umCargo').value = u.cargo || '';
      document.getElementById('umRol').value = u.rol || 'vendedor';
      document.getElementById('umSucursal').value = u.sucursal || '';
      document.getElementById('umCaja').value = u.caja || '';
      document.getElementById('umTurno').value = u.turno || '';
      document.getElementById('umTope').value = u.tope != null ? u.tope : 0;
      document.getElementById('umDireccion').value = u.direccion || '';
      document.getElementById('umNotas').value = u.notas || '';
      document.getElementById('umCodigoAcceso').value = u.codigo || '';
      checks().forEach(c => c.checked = (u.permisos || []).includes(c.dataset.permiso));
      actualizarHint(u.rol || 'vendedor');
    } else {
      form.action = '{{ route('usuarios.guardar') }}';
      const rol = 'vendedor';
      document.getElementById('umRol').value = rol;
      document.getElementById('umTope').value = (ROLES[rol] || {}).tope || 0;
      marcarPlantilla(rol);
      actualizarHint(rol);
    }

    abrir('umModalUsuario');
    setTimeout(() => document.getElementById('umNombre').focus(), 60);
  };

  /* ── Seguridad: PIN + clave temporal ─────────────────── */
  function claveTemporal() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let out = 'Apx#';
    for (let i = 0; i < 6; i++) out += chars[Math.floor(Math.random() * chars.length)];
    return out;
  }

  window.umAbrirSeguridad = function (id) {
    seguridadId = id;
    const u = porId[id] || {};
    document.getElementById('umSegNombre').textContent = u.nombre || 'Usuario';
    document.getElementById('umSegEmail').textContent = u.email || '';
    document.getElementById('umSegPin').value = '';
    document.getElementById('umSegClave').textContent = claveTemporal();
    document.getElementById('umSegPassword').value = document.getElementById('umSegClave').textContent;
    segForm.action = '{{ url('usuarios') }}/' + id + '/pin';
    abrir('umModalSeguridad');
    setTimeout(() => document.getElementById('umSegPin').focus(), 60);
  };

  window.umCopiarClave = function () {
    const clave = document.getElementById('umSegClave').textContent;
    navigator.clipboard.writeText(clave).then(() => umToast('Clave temporal copiada al portapapeles.'));
  };

  /* ── PIN: generar / mostrar ──────────────────────────── */
  window.umGenerarPin = function (inputId) {
    let pin = '';
    for (let i = 0; i < 4; i++) pin += Math.floor(Math.random() * 10);
    document.getElementById(inputId).value = pin;
  };

  window.umVerPin = function (inputId, btn) {
    const input = document.getElementById(inputId);
    const icono = btn.querySelector('i');
    const visible = input.type === 'text';
    input.type = visible ? 'password' : 'text';
    icono.className = visible ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
  };

  window.umGenerarCodigoAcceso = function () {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let out = 'APX-';
    for (let i = 0; i < 6; i++) out += chars[Math.floor(Math.random() * chars.length)];
    const input = document.getElementById('umCodigoAcceso');
    input.value = out;
    input.focus();
  };

  window.umGenerarClave = function () {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789#@!';
    let out = '';
    for (let i = 0; i < 10; i++) out += chars[Math.floor(Math.random() * chars.length)];
    const input = document.getElementById('umPassword');
    input.value = out;
    input.type = 'text';
    const btn = input.closest('.um-input-group').querySelector('.um-eye button i');
    if (btn) btn.className = 'fa-regular fa-eye-slash';
  };

  /* ── Suspender / reactivar ───────────────────────────── */
  window.umToggle = async function (id, activo) {
    if (!confirm(activo ? '¿Suspender el acceso de este usuario?' : '¿Reactivar el acceso de este usuario?')) return;
    try {
      const res = await fetch('{{ url('usuarios') }}/' + id + '/toggle', {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
      });
      const data = await res.json();
      if (data.ok) {
        umToast(activo ? 'Usuario suspendido.' : 'Usuario reactivado.');
        setTimeout(() => location.reload(), 650);
      } else {
        alert(data.error || 'No se pudo cambiar el estado.');
      }
    } catch (e) {
      alert('Error al comunicar con el servidor.');
    }
  };

  /* ── Matriz de permisos por rol ──────────────────────── */
  document.querySelectorAll('#umMatriz .um-check').forEach(btn => {
    btn.addEventListener('click', async () => {
      btn.disabled = true;
      try {
        const res = await fetch('{{ route('usuarios.permisos_rol') }}', {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': CSRF,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ rol: btn.dataset.rol, permiso: btn.dataset.permiso })
        });
        const data = await res.json();
        if (data.ok) {
          const activo = !!data.activo;
          btn.dataset.activo = activo ? 1 : 0;
          btn.classList.toggle('off', !activo);
          btn.querySelector('i').className = 'fa-solid fa-' + (activo ? 'check' : 'xmark');
        } else {
          alert(data.message || 'No se pudo actualizar el permiso.');
        }
      } catch (e) {
        alert('Error al comunicar con el servidor.');
      } finally {
        btn.disabled = false;
      }
    });
  });

  /* ── Formularios por fetch ───────────────────────────── */
  function enviarFormulario(f, onOk) {
    const datos = new FormData(f);
    fetch(f.action, {
      method: 'POST',
      body: datos,
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    }).then(async res => {
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        onOk(data);
      } else if (data.errors) {
        const primero = Object.values(data.errors)[0];
        umToast(Array.isArray(primero) ? primero[0] : primero, true);
      } else {
        umToast(data.mensaje || 'No se pudo guardar. Revisa los datos.', true);
      }
    }).catch(() => umToast('Error al comunicar con el servidor.', true));
  }

  function validarForm() {
    const nombre = document.getElementById('umNombre').value.trim();
    const email = document.getElementById('umEmail').value.trim();
    if (!nombre) { umToast('Escribe al menos el nombre del usuario.', true); document.getElementById('umNombre').focus(); return false; }
    if (!email) { umToast('Escribe el correo de acceso del usuario.', true); document.getElementById('umEmail').focus(); return false; }
    const pin = document.getElementById('umPin').value.trim();
    if (pin && !/^\d{4,6}$/.test(pin)) { umToast('El PIN debe tener entre 4 y 6 dígitos (o déjalo vacío).', true); document.getElementById('umPin').focus(); return false; }
    const pass = document.getElementById('umPassword').value;
    if (pass && pass.length < 6) { umToast('La contraseña debe tener al menos 6 caracteres (o déjala vacía).', true); document.getElementById('umPassword').focus(); return false; }
    const codigo = document.getElementById('umCodigoAcceso').value.trim().toUpperCase();
    if (codigo && !/^[A-Z0-9-]{4,20}$/.test(codigo)) { umToast('El código de acceso debe tener entre 4 y 20 caracteres (letras, números y guiones).', true); document.getElementById('umCodigoAcceso').focus(); return false; }
    if (codigo) document.getElementById('umCodigoAcceso').value = codigo;
    return true;
  }

  form.addEventListener('submit', function (e) {
    if (!validarForm()) {
      e.preventDefault();
      return;
    }
    if (!editando) return; // El alta se envía de forma tradicional para mostrar la clave temporal.
    e.preventDefault();
    enviarFormulario(form, () => {
      umCerrar('umModalUsuario');
      umToast('Perfil actualizado correctamente.');
      setTimeout(() => location.reload(), 650);
    });
  });

  segForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const pin = document.getElementById('umSegPin').value.trim();
    if (!/^\d{4,6}$/.test(pin)) {
      umToast('El PIN debe tener entre 4 y 6 dígitos.', true);
      document.getElementById('umSegPin').focus();
      return;
    }
    enviarFormulario(segForm, () => {
      umCerrar('umModalSeguridad');
      umToast('PIN rápido y clave de acceso actualizados.');
      setTimeout(() => location.reload(), 700);
    });
  });

  /* ── Toast ───────────────────────────────────────────── */
  let toastTimer = null;
  function umToast(mensaje, error) {
    const el = document.getElementById('umToast');
    el.style.background = error ? '#dc2626' : '#0f9d58';
    el.querySelector('i').className = error ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
    el.querySelector('span').textContent = mensaje;
    el.classList.add('is-open');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('is-open'), 3600);
  }

  /* ── Cierre por fondo / ESC ──────────────────────────── */
  [modalUsuario, modalSeguridad].forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) umCerrar(m.id); });
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      umCerrar('umModalUsuario');
      umCerrar('umModalSeguridad');
    }
  });

  /* ── Estado inicial (errores o enlaces directos) ─────── */
  @if($errors->any())
    (function () {
      const modal = @json(old('_modal', 'crear'));
      const esEditar = typeof modal === 'string' && modal.indexOf('editar:') === 0;
      const id = esEditar ? parseInt(modal.split(':')[1], 10) : null;

      if (esEditar && id) {
        form.action = '{{ url('usuarios') }}/' + id;
        document.getElementById('umFormMethod').disabled = false;
        document.getElementById('umModalTitulo').textContent = 'Editar perfil';
        document.getElementById('umSubmit').textContent = 'Guardar Cambios';
        document.getElementById('umPermsHint').textContent = 'Permisos asignados al usuario';
      } else {
        form.action = '{{ route('usuarios.guardar') }}';
        document.getElementById('umFormMethod').disabled = true;
        document.getElementById('umModalTitulo').textContent = 'Registrar Nuevo Usuario';
        document.getElementById('umSubmit').textContent = 'Crear Usuario';
      }
      // Mantiene los valores old() renderizados por Blade (no resetear).
      abrir('umModalUsuario');
    })();
  @elseif($abrirModal)
    @if(str_starts_with((string) $abrirModal, 'editar:'))
      umAbrirUsuario({{ (int) explode(':', (string) $abrirModal)[1] }});
    @else
      umAbrirUsuario(null);
    @endif
  @endif
})();
</script>
@endpush
@endsection
