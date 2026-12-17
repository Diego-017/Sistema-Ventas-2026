<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cargas de Inventario - {{ date('d/m/Y') }}</title>
@php
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $badgeEstado = [
    'completada' => 'badge-green',
    'borrador'   => 'badge-amber',
    'anulada'    => 'badge-red',
  ];
  $fmtFecha = function ($v) {
      if (!$v) return 'Sin límite';
      try { return \Carbon\Carbon::parse($v)->format('d/m/Y'); } catch (\Throwable $e) { return $v; }
  };
  $estadoFiltro = match ($filtros['estado']) {
      '', 'todas'                    => 'Todas',
      'aplicadas', 'completada'      => 'Aplicadas',
      'borradores', 'borrador'       => 'Borradores',
      'anuladas', 'anulada'          => 'Anuladas',
      default                        => ucfirst($filtros['estado']),
  };
  $tipoFiltro = $filtros['tipo'] !== ''
      ? (\App\Models\CargaInventario::TIPOS[$filtros['tipo']] ?? ucfirst($filtros['tipo']))
      : 'Todos los tipos';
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
  .resumen-sub { font-size:8px; color:#64748b; font-weight:700; margin-top:2px; }
  .pos { color:#16a34a; }
  .neg { color:#dc2626; }
  .muted { color:#94a3b8; }

  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:18px; font-size:9px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; white-space:nowrap; }
  .table-pdf td { padding:5px 6px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tbody tr:nth-child(even) td { background:#fbfdff; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-red   { background:#fee2e2; color:#b91c1c; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-green { background:#dcfce7; color:#15803d; }
  .badge-gray  { background:#f1f5f9; color:#64748b; }
  .code { font-family:monospace; font-weight:800; color:#0369a1; }
  .sub { display:block; color:#64748b; font-size:8.5px; margin-top:1px; }

  .no-print-bar { max-width:1100px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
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
  <a href="{{ route('inventario.cargas.index', request()->query()) }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Control y Auditoría de Stock',
    'titulo' => 'REPORTE DE INVENTARIO',
    'subtituloDoc' => 'CARGAS DE INVENTARIO',
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="meta-bar">
    <div><strong>Desde:</strong> {{ $fmtFecha($filtros['desde']) }}</div>
    <div><strong>Hasta:</strong> {{ $fmtFecha($filtros['hasta']) }}</div>
    <div><strong>Sucursal:</strong> {{ $filtros['sucursal'] !== '' ? $filtros['sucursal'] : 'Todas las sucursales' }}</div>
    <div><strong>Tipo de Carga:</strong> {{ $tipoFiltro }}</div>
    <div><strong>Estado:</strong> {{ $estadoFiltro }}</div>
    @if($filtros['q'] !== '')
      <div><strong>Búsqueda:</strong> {{ $filtros['q'] }}</div>
    @endif
    <div><strong>Responsable de Emisión:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Cargas:</strong> {{ $resumen['total'] }} {{ $resumen['total'] === 1 ? 'listada' : 'listadas' }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Cargas Registradas</div>
      <div class="resumen-val">{{ $resumen['total'] }} <span style="font-size:9px;color:#64748b;font-weight:700">{{ $resumen['aplicadas'] }} aplicadas · {{ $resumen['borradores'] }} borradores</span></div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Costo Total Ingresado</div>
      <div class="resumen-val">{{ $simbolo }}{{ number_format($resumen['costo'], 2) }}</div>
      <div class="resumen-sub">Solo cargas aplicadas al stock</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Unidades Cargadas</div>
      <div class="resumen-val">{{ number_format($resumen['unidades']) }}</div>
      <div class="resumen-sub">Unidades reales ingresadas</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Borradores Pendientes</div>
      <div class="resumen-val" style="color:#b45309">{{ $resumen['borradores'] }}</div>
      <div class="resumen-sub">Sin afectar el stock todavía</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th style="width:112px">Folio / Fecha</th>
        <th style="width:105px">Registrado por</th>
        <th style="width:115px">Tipo / Doc.</th>
        <th>Concepto / Sucursal</th>
        <th class="text-center" style="width:50px">Prods.</th>
        <th class="text-center" style="width:56px">Unidades</th>
        <th class="text-right" style="width:82px">Total Costo</th>
        <th class="text-center" style="width:85px">Estado</th>
      </tr>
    </thead>
    <tbody>
      @forelse($cargas as $c)
        @php $badge = $badgeEstado[$c->estado] ?? 'badge-gray'; @endphp
        <tr>
          <td>
            <span class="code">{{ $c->codigo }}</span>
            <span class="sub">{{ $c->fecha ? $c->fecha->format('d/m/Y') : ($c->created_at ? $c->created_at->format('d/m/Y') : '—') }}@if($c->created_at) · {{ $c->created_at->format('H:i') }}@endif</span>
          </td>
          <td>{{ $c->usuario->nombre ?? 'Sistema' }}</td>
          <td>
            {{ $c->tipo_label }}
            <span class="sub">{{ $c->doc_respaldo ?: 'Sin doc. respaldo' }}</span>
          </td>
          <td>
            <strong>{{ $c->concepto }}</strong>
            <span class="sub">{{ $c->sucursal ?: '—' }}@if($c->observaciones) · {{ \Illuminate\Support\Str::limit($c->observaciones, 60) }}@endif</span>
          </td>
          <td class="text-center">{{ $c->items->count() }}</td>
          <td class="text-center"><strong>{{ number_format($c->unidades_totales) }}</strong></td>
          <td class="text-right"><strong>{{ $simbolo }}{{ number_format((float) $c->total, 2) }}</strong></td>
          <td class="text-center"><span class="badge {{ $badge }}">{{ $c->estado_label }}</span></td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="text-center" style="padding:18px;color:#64748b">Sin cargas de inventario para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>
      @include('partials.pdf_op_sig', ['label' => 'Firma Responsable de Inventario'])
    </div>
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Auditor / Supervisor
      </div>
    </div>
  </div>
  @include('partials.pdf_footer')
</div>

</body>
</html>
