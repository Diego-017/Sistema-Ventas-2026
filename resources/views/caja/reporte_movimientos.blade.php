@extends('layouts.main')
@section('title', 'Reporte de Movimientos de Caja')

@section('content')
@include('caja._styles')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $empresa = \App\Models\Configuracion::get('nombre_negocio', config('app.name'));
@endphp

<style>
.rm-page { max-width: 1280px; margin: 0 auto; font-family: 'Nunito', system-ui, sans-serif; }
.rm-top { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:16px; flex-wrap:wrap; }
.rm-breadcrumb { font-size:.86rem; color:#64748b; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.rm-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.rm-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .rm-breadcrumb .cur, body.dark-mode .rm-breadcrumb .cur { color:#f1f5f9; }
.rm-title { margin:0; font-size:1.8rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:10px; }
html.dark-mode .rm-title, body.dark-mode .rm-title { color:#f1f5f9; }
.rm-sub { margin:5px 0 0; color:#64748b; font-size:.9rem; }
.rm-card { background:#fff; border:1px solid #e5e9f2; border-radius:12px; box-shadow:0 1px 2px rgba(15,23,42,.05); margin-bottom:16px; }
html.dark-mode .rm-card, body.dark-mode .rm-card { background:#1a1e29; border-color:#2c3244; }
.rm-card-pad { padding:20px; }
.rm-filter-grid { display:grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr) minmax(0,1fr) auto; gap:16px; align-items:end; }
@media (max-width: 980px) { .rm-filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 640px) { .rm-filter-grid { grid-template-columns: 1fr; } }
.rm-field label { display:block; font-size:.8rem; font-weight:800; color:#334155; margin-bottom:6px; }
html.dark-mode .rm-field label, body.dark-mode .rm-field label { color:#cbd5e1; }
.rm-req { color:#ef4444; }
.rm-input, .rm-select { width:100%; height:42px; border:1px solid #d7dde7; border-radius:8px; padding:0 12px; font-size:.88rem; background:#fff; color:#0f172a; outline:none; font-family:inherit; }
.rm-input:focus, .rm-select:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .rm-input, html.dark-mode .rm-select, body.dark-mode .rm-input, body.dark-mode .rm-select { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.rm-btn { display:inline-flex; align-items:center; gap:8px; border:none; border-radius:8px; padding:11px 18px; font-weight:800; font-size:.84rem; cursor:pointer; text-decoration:none; white-space:nowrap; font-family:inherit; }
.rm-btn-primary { background:#0284c7; color:#fff; }
.rm-btn-primary:hover { background:#0369a1; }
.rm-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; }
.rm-btn-ghost:hover { background:#f8fafc; }
html.dark-mode .rm-btn-ghost, body.dark-mode .rm-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }

.rm-summary { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:14px; padding:18px 20px; border-bottom:1px solid #eef2f7; }
html.dark-mode .rm-summary, body.dark-mode .rm-summary { border-bottom-color:#2c3244; }
@media (max-width: 900px) { .rm-summary { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 520px) { .rm-summary { grid-template-columns: 1fr; } }
.rm-kpi { padding:14px 16px; border:1px solid #eef2f7; border-radius:10px; background:#fafbfd; }
html.dark-mode .rm-kpi, body.dark-mode .rm-kpi { background:#151a25; border-color:#2c3244; }
.rm-kpi-lbl { font-size:.72rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.04em; margin-bottom:6px; }
.rm-kpi-val { font-size:1.35rem; font-weight:900; color:#0f172a; }
html.dark-mode .rm-kpi-val, body.dark-mode .rm-kpi-val { color:#f1f5f9; }
.rm-kpi-val.green { color:#059669; }
.rm-kpi-val.red { color:#dc2626; }
.rm-kpi-val.blue { color:#0284c7; }

.rm-table-head { padding:16px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .rm-table-head, body.dark-mode .rm-table-head { border-bottom-color:#2c3244; }
.rm-table-head h3 { margin:0; font-size:1rem; font-weight:800; color:#0f172a; }
html.dark-mode .rm-table-head h3, body.dark-mode .rm-table-head h3 { color:#f1f5f9; }
.rm-table-head p { margin:4px 0 0; font-size:.8rem; color:#64748b; }
.rm-table-wrap { overflow-x:auto; }
.rm-table { width:100%; border-collapse:collapse; font-size:.84rem; min-width:920px; }
.rm-table th { background:#f8fafc; color:#475569; font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.04em; padding:12px 14px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .rm-table th, body.dark-mode .rm-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.rm-table td { padding:11px 14px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
html.dark-mode .rm-table td, body.dark-mode .rm-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.rm-table tbody tr:hover { background:#f8fafc; }
html.dark-mode .rm-table tbody tr:hover, body.dark-mode .rm-table tbody tr:hover { background:#1f2533; }
.rm-badge { display:inline-flex; align-items:center; padding:4px 10px; border-radius:999px; font-size:.7rem; font-weight:800; }
.rm-badge-in { background:#ecfdf5; color:#059669; }
.rm-badge-out { background:#fef2f2; color:#dc2626; }
.rm-badge-ret { background:#fffbeb; color:#b45309; }
html.dark-mode .rm-badge-in, body.dark-mode .rm-badge-in { background:#0f2f26; color:#34d399; }
html.dark-mode .rm-badge-out, body.dark-mode .rm-badge-out { background:#3b1a1a; color:#fca5a5; }
html.dark-mode .rm-badge-ret, body.dark-mode .rm-badge-ret { background:#2e2612; color:#fcd34d; }
.rm-money-in { color:#059669; font-weight:800; }
.rm-money-out { color:#dc2626; font-weight:800; }
.rm-empty { padding:42px 18px; text-align:center; color:#94a3b8; }
.rm-empty i { font-size:2rem; display:block; margin-bottom:10px; opacity:.35; }
.rm-report-meta { padding:14px 20px; background:#f8fafc; border-bottom:1px solid #eef2f7; display:flex; gap:18px; flex-wrap:wrap; font-size:.82rem; color:#475569; }
html.dark-mode .rm-report-meta, body.dark-mode .rm-report-meta { background:#151a25; border-bottom-color:#2c3244; color:#94a3b8; }
.rm-report-meta strong { color:#0f172a; }
html.dark-mode .rm-report-meta strong, body.dark-mode .rm-report-meta strong { color:#f1f5f9; }
@media print {
  .sidebar, .topbar, .rm-no-print, .no-print, button, .rm-btn { display:none !important; }
  .content-area { margin:0 !important; padding:0 !important; }
  .rm-card { box-shadow:none !important; border:1px solid #ccc !important; }
  body { background:#fff !important; }
}
</style>

<div class="rm-page">
  <div class="rm-top">
    <div>
      <h1 class="rm-title"><i class="fa-solid fa-file-invoice-dollar" style="color:#0284c7"></i> Reporte de movimientos de caja</h1>
      <p class="rm-sub">Consulta el detalle de ingresos y egresos de caja por sucursal y rango de fechas.</p>
    </div>
    <div class="rm-breadcrumb rm-no-print">
      <a href="{{ route('dashboard') }}">Inicio</a>
      <span>/</span>
      <a href="{{ route('caja.administrar_corte') }}">Cajas</a>
      <span>/</span>
      <span class="cur">Reporte de movimientos</span>
    </div>
  </div>

  <div class="rm-card">
    <div class="rm-card-pad">
      <form method="GET" action="{{ route('caja.reporte_movimientos') }}">
        <div class="rm-filter-grid">
          <div class="rm-field">
            <label for="fecha_inicio">Fecha de Inicio <span class="rm-req">*</span></label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" class="rm-input" value="{{ old('fecha_inicio', $fechaInicio) }}" required>
          </div>
          <div class="rm-field">
            <label for="fecha_fin">Fecha Final <span class="rm-req">*</span></label>
            <input type="date" id="fecha_fin" name="fecha_fin" class="rm-input" value="{{ old('fecha_fin', $fechaFin) }}" required>
          </div>
          <div class="rm-field">
            <label for="sucursal">Sucursal <span class="rm-req">*</span></label>
            <select id="sucursal" name="sucursal" class="rm-select" required>
              <option value="">Seleccionar sucursal...</option>
              @foreach($sucursales as $suc)
                <option value="{{ $suc }}" {{ ($sucursalSeleccionada === $suc) ? 'selected' : '' }}>{{ $suc }}</option>
              @endforeach
            </select>
          </div>
          <div style="display:flex; gap:8px; align-items:flex-end;">
            <button type="submit" class="rm-btn rm-btn-primary">
              <i class="fa-solid fa-magnifying-glass"></i> Generar Reporte
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  @if($generado)
    <div class="rm-card">
      <div class="rm-report-meta">
        <span><strong>Empresa:</strong> {{ $empresa }}</span>
        <span><strong>Sucursal:</strong> {{ $sucursalSeleccionada }}</span>
        <span><strong>Desde:</strong> {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}</span>
        <span><strong>Hasta:</strong> {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
        <span><strong>Generado:</strong> {{ now()->format('d/m/Y h:i A') }}</span>
      </div>

      <div class="rm-summary">
        <div class="rm-kpi">
          <div class="rm-kpi-lbl">Movimientos</div>
          <div class="rm-kpi-val blue">{{ $totales['cantidad'] }}</div>
        </div>
        <div class="rm-kpi">
          <div class="rm-kpi-lbl">Total Ingresos</div>
          <div class="rm-kpi-val green">${{ $fmt($totales['ingresos']) }}</div>
        </div>
        <div class="rm-kpi">
          <div class="rm-kpi-lbl">Total Salidas</div>
          <div class="rm-kpi-val red">${{ $fmt($totales['salidas']) }}</div>
        </div>
        <div class="rm-kpi">
          <div class="rm-kpi-lbl">Neto (Ingresos - Salidas)</div>
          <div class="rm-kpi-val {{ $totales['neto'] >= 0 ? 'green' : 'red' }}">${{ $fmt($totales['neto']) }}</div>
        </div>
      </div>

      <div class="rm-table-head">
        <div>
          <h3><i class="fa-solid fa-list-ul" style="color:#64748b"></i> Detalle de movimientos</h3>
          <p>Movimientos registrados en la sucursal seleccionada dentro del rango de fechas.</p>
        </div>
        <div class="rm-no-print" style="display:flex; gap:8px; flex-wrap:wrap;">
          <a href="{{ route('caja.reporte_movimientos.csv', request()->query()) }}" class="rm-btn rm-btn-ghost"><i class="fa-solid fa-file-csv"></i> Exportar CSV</a>
          <a href="{{ route('caja.reporte_movimientos.pdf', request()->query()) }}" target="_blank" class="rm-btn rm-btn-ghost"><i class="fa-solid fa-file-pdf"></i> Exportar PDF</a>
          <button type="button" class="rm-btn rm-btn-ghost" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimir</button>
        </div>
      </div>

      <div class="rm-table-wrap">
        <table class="rm-table">
          <thead>
            <tr>
              <th style="width:70px">#</th>
              <th style="width:110px">Fecha</th>
              <th style="width:90px">Hora</th>
              <th style="width:120px">Caja</th>
              <th style="width:110px">Tipo</th>
              <th>Concepto</th>
              <th>Usuario</th>
              <th style="text-align:right; width:130px">Ingreso</th>
              <th style="text-align:right; width:130px">Salida</th>
            </tr>
          </thead>
          <tbody>
            @forelse($movimientos as $i => $mv)
              @php
                $esIngreso = $mv->tipo === 'ingreso';
                $badge = $esIngreso ? 'rm-badge-in' : ($mv->tipo === 'retiro' ? 'rm-badge-ret' : 'rm-badge-out');
                $tipoLbl = ['ingreso' => 'Ingreso', 'egreso' => 'Egreso', 'retiro' => 'Retiro'][$mv->tipo] ?? ucfirst($mv->tipo);
              @endphp
              <tr>
                <td style="color:#64748b; font-weight:700;">{{ $i + 1 }}</td>
                <td style="white-space:nowrap">{{ $mv->created_at ? $mv->created_at->format('d/m/Y') : '—' }}</td>
                <td style="white-space:nowrap; color:#64748b">{{ $mv->created_at ? $mv->created_at->format('h:i A') : '—' }}</td>
                <td>{{ $mv->caja->codigo ?? ('Caja #' . $mv->caja_id) }}</td>
                <td><span class="rm-badge {{ $badge }}">{{ $tipoLbl }}</span></td>
                <td>{{ $mv->concepto }}</td>
                <td>{{ $mv->usuario->nombre ?? '—' }}</td>
                <td style="text-align:right">@if($esIngreso)<span class="rm-money-in">${{ $fmt($mv->monto) }}</span>@else<span style="color:#cbd5e1">—</span>@endif</td>
                <td style="text-align:right">@if(!$esIngreso)<span class="rm-money-out">${{ $fmt($mv->monto) }}</span>@else<span style="color:#cbd5e1">—</span>@endif</td>
              </tr>
            @empty
              <tr>
                <td colspan="9">
                  <div class="rm-empty">
                    <i class="fa-solid fa-file-circle-xmark"></i>
                    No se encontraron movimientos de caja para los filtros seleccionados.
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
          @if($movimientos->count() > 0)
            <tfoot>
              <tr style="background:#f8fafc; font-weight:800;">
                <td colspan="7" style="padding:12px 14px; text-align:right; color:#334155;">TOTALES</td>
                <td style="padding:12px 14px; text-align:right; color:#059669;">${{ $fmt($totales['ingresos']) }}</td>
                <td style="padding:12px 14px; text-align:right; color:#dc2626;">${{ $fmt($totales['salidas']) }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
      </div>
    </div>
  @else
    <div class="rm-card">
      <div class="rm-empty" style="padding:56px 20px;">
        <i class="fa-solid fa-filter-circle-dollar"></i>
        Selecciona la <strong>Fecha de Inicio</strong>, <strong>Fecha Final</strong> y la <strong>Sucursal</strong>, luego presiona <strong>Generar Reporte</strong>.
      </div>
    </div>
  @endif
</div>
@endsection
