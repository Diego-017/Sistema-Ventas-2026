<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Movimientos de Caja - {{ date('d/m/Y') }}</title>
@php
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $empresa = \App\Models\Configuracion::get('nombre_negocio', config('app.name'));
  $fmt = fn ($v) => number_format((float) $v, 2);
  $desdeTxt = \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y');
  $hastaTxt = \Carbon\Carbon::parse($fechaFin)->format('d/m/Y');
  $tiposBadge = ['ingreso' => 'badge-green', 'egreso' => 'badge-red', 'retiro' => 'badge-amber'];
  $tiposLbl = ['ingreso' => 'Ingreso', 'egreso' => 'Egreso', 'retiro' => 'Retiro'];
@endphp
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:1100px; margin:0 auto; background:#fff; padding:24px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }

  .meta-bar { display:flex; flex-wrap:wrap; gap:6px 24px; margin-bottom:12px; font-size:10px; color:#475569; background:#f8fafc; padding:8px 12px; border:1px solid #cbd5e1; border-radius:4px; }
  .meta-bar strong { color:#0f172a; }

  .resumen { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-bottom:14px; }
  .resumen-box { border:1px solid #cbd5e1; border-radius:4px; padding:7px 9px; background:#fff; }
  .resumen-lbl { font-size:8.5px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.4px; }
  .resumen-val { font-size:14px; font-weight:900; color:#0f172a; margin-top:2px; }
  .pos { color:#16a34a; }
  .neg { color:#dc2626; }
  .muted { color:#94a3b8; }

  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:18px; font-size:9px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; white-space:nowrap; }
  .table-pdf td { padding:5px 6px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tbody tr:nth-child(even) td { background:#fbfdff; }
  .table-pdf tfoot td { padding:6px; background:#f1f5f9; border:1px solid #cbd5e1; font-size:9px; font-weight:900; color:#0f172a; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-red   { background:#fee2e2; color:#b91c1c; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-green { background:#dcfce7; color:#15803d; }
  .badge-gray  { background:#f1f5f9; color:#64748b; }

  .no-print-bar { max-width:1100px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; gap:10px; }
  .btn-print { background:#0284c7; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; }

  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; border-radius:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 10mm; size: landscape; }
  }
</style>
</head>
<body>

<div class="no-print-bar">
  <a href="{{ route('caja.reporte_movimientos', request()->query()) }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Control de Caja y Tesorería',
    'titulo' => 'REPORTE DE CAJA',
    'subtituloDoc' => 'REPORTE DE MOVIMIENTOS',
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="meta-bar">
    <div><strong>Empresa:</strong> {{ $empresa }}</div>
    <div><strong>Sucursal:</strong> {{ $sucursalSeleccionada }}</div>
    <div><strong>Desde:</strong> {{ $desdeTxt }}</div>
    <div><strong>Hasta:</strong> {{ $hastaTxt }}</div>
    <div><strong>Generado por:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Movimientos:</strong> {{ $totales['cantidad'] }} {{ $totales['cantidad'] === 1 ? 'registrado' : 'registrados' }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Movimientos</div>
      <div class="resumen-val" style="color:#0369a1">{{ $totales['cantidad'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Total Ingresos</div>
      <div class="resumen-val pos">{{ $simbolo }}{{ $fmt($totales['ingresos']) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Total Salidas</div>
      <div class="resumen-val neg">{{ $simbolo }}{{ $fmt($totales['salidas']) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Neto (Ingresos - Salidas)</div>
      <div class="resumen-val {{ $totales['neto'] >= 0 ? 'pos' : 'neg' }}">{{ $simbolo }}{{ $fmt($totales['neto']) }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th class="text-center" style="width:32px">#</th>
        <th style="width:68px">Fecha</th>
        <th style="width:68px">Hora</th>
        <th style="width:95px">Caja</th>
        <th class="text-center" style="width:68px">Tipo</th>
        <th>Concepto</th>
        <th style="width:110px">Usuario</th>
        <th class="text-right" style="width:84px">Ingreso</th>
        <th class="text-right" style="width:84px">Salida</th>
      </tr>
    </thead>
    <tbody>
      @forelse($movimientos as $i => $mv)
        @php
          $esIngreso = $mv->tipo === 'ingreso';
          $badge = $tiposBadge[$mv->tipo] ?? 'badge-gray';
          $tipoLbl = $tiposLbl[$mv->tipo] ?? ucfirst((string) $mv->tipo);
        @endphp
        <tr>
          <td class="text-center" style="color:#64748b;font-weight:700">{{ $i + 1 }}</td>
          <td>{{ $mv->created_at ? $mv->created_at->format('d/m/Y') : '—' }}</td>
          <td>{{ $mv->created_at ? $mv->created_at->format('h:i A') : '—' }}</td>
          <td>{{ $mv->caja->codigo ?? ('Caja #' . $mv->caja_id) }}</td>
          <td class="text-center"><span class="badge {{ $badge }}">{{ $tipoLbl }}</span></td>
          <td>{{ $mv->concepto }}</td>
          <td>{{ $mv->usuario->nombre ?? '—' }}</td>
          <td class="text-right pos" style="font-weight:800">@if($esIngreso){{ $simbolo }}{{ $fmt($mv->monto) }}@else<span class="muted">—</span>@endif</td>
          <td class="text-right neg" style="font-weight:800">@if(!$esIngreso){{ $simbolo }}{{ $fmt($mv->monto) }}@else<span class="muted">—</span>@endif</td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="text-center" style="padding:18px;color:#64748b">No se encontraron movimientos de caja para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="7" class="text-right">TOTALES DEL PERÍODO</td>
        <td class="text-right pos">{{ $simbolo }}{{ $fmt($totales['ingresos']) }}</td>
        <td class="text-right neg">{{ $simbolo }}{{ $fmt($totales['salidas']) }}</td>
      </tr>
    </tfoot>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>
      @include('partials.pdf_op_sig', ['label' => 'Elaborado por: ' . session('user.nombre', 'Administrador')])
    </div>
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Revisado por: Administración / Contabilidad
      </div>
    </div>
  </div>
  @include('partials.pdf_footer')
</div>

</body>
</html>
