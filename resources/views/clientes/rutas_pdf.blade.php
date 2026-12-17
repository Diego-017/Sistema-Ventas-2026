<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Rutas de Reparto - {{ date('d/m/Y') }}</title>
@php
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $badgeEstado = [
    'activa'    => 'badge-green',
    'en_ruta'   => 'badge-blue',
    'liquidada' => 'badge-gray',
    'pausada'   => 'badge-amber',
  ];
  $estadoFiltro = $filtros['estado'] === ''
    ? 'Todas'
    : ($filtros['estado'] === 'activas'
        ? 'Activas (Activa + En Ruta)'
        : (\App\Models\Ruta::ESTADOS[$filtros['estado']] ?? ucfirst($filtros['estado'])));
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
  .badge-blue  { background:#e0f2fe; color:#0369a1; }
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
  <a href="{{ route('rutas.index', request()->query()) }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Gestión Logística y Distribución',
    'titulo' => 'REPORTE DE OPERACIONES',
    'subtituloDoc' => 'ADMINISTRAR RUTAS DE REPARTO',
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="meta-bar">
    <div><strong>Sucursal:</strong> {{ $filtros['sucursal'] !== '' ? $filtros['sucursal'] : 'Todas las sucursales' }}</div>
    <div><strong>Responsable:</strong> {{ $responsableNombre }}</div>
    <div><strong>Estado:</strong> {{ $estadoFiltro }}</div>
    @if($filtros['q'] !== '')
      <div><strong>Búsqueda:</strong> {{ $filtros['q'] }}</div>
    @endif
    <div><strong>Responsable de Emisión:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Rutas:</strong> {{ $resumen['total'] }} {{ $resumen['total'] === 1 ? 'listada' : 'listadas' }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Rutas Operativas</div>
      <div class="resumen-val pos">{{ $resumen['operativas'] }} <span style="font-size:9px;color:#64748b;font-weight:700">de {{ $resumen['total'] }} registradas</span></div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">En Ruta</div>
      <div class="resumen-val" style="color:#0369a1">{{ $resumen['en_ruta'] }}</div>
      <div class="resumen-sub">unidades en tránsito</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Paradas / Clientes</div>
      <div class="resumen-val">{{ $resumen['paradas'] }} <span style="font-size:9px;color:#b45309;font-weight:700">{{ $resumen['pendientes'] }} pendientes</span></div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Programado / Recaudado</div>
      <div class="resumen-val">{{ $simbolo }}{{ number_format($resumen['programado'], 2) }}</div>
      <div class="resumen-sub pos">{{ $simbolo }}{{ number_format($resumen['recaudado'], 2) }} cobrado</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th style="width:150px">Código / Ruta</th>
        <th style="width:130px">Sucursal / Zona</th>
        <th style="width:150px">Responsable / Unidad</th>
        <th class="text-center" style="width:64px">Días</th>
        <th class="text-center" style="width:70px">Paradas</th>
        <th class="text-right" style="width:100px">Por Cobrar / Cobrado</th>
        <th class="text-center" style="width:70px">Estado</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rutas as $r)
        @php $badge = $badgeEstado[$r->estado] ?? 'badge-gray'; @endphp
        <tr>
          <td>
            <span class="code">{{ $r->codigo }}</span>
            <strong style="display:block;margin-top:1px">{{ $r->nombre }}</strong>
            @if($r->descripcion)
              <span class="sub">{{ \Illuminate\Support\Str::limit($r->descripcion, 46) }}</span>
            @endif
          </td>
          <td>
            {{ $r->sucursal ?: '—' }}
            <span class="sub">{{ $r->zona ?: 'Zona no definida' }}</span>
          </td>
          <td>
            {{ $r->usuario->nombre ?? 'Sin asignar' }}
            <span class="sub">{{ $r->vehiculo ?: 'Unidad sin asignar' }}</span>
            <span class="sub">{{ $r->placa ?: 'Sin placa' }} · Salida {{ $r->hora_salida ? substr((string) $r->hora_salida, 0, 5) : '--:--' }}</span>
          </td>
          <td class="text-center">{{ $r->dias_array ? implode(' ', $r->dias_array) : '—' }}</td>
          <td class="text-center">
            <strong>{{ $r->paradas_count }}</strong>
            <span class="sub">{{ $r->paradas_pendientes }} pend. · {{ $r->paradas_cobradas }} cobr.</span>
          </td>
          <td class="text-right">
            <strong>{{ $simbolo }}{{ number_format($r->total_esperado, 2) }}</strong>
            <span class="sub {{ $r->total_cobrado > 0 ? 'pos' : '' }}">{{ $simbolo }}{{ number_format($r->total_cobrado, 2) }} cobrado</span>
          </td>
          <td class="text-center"><span class="badge {{ $badge }}">{{ $r->estado_label }}</span></td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center" style="padding:18px;color:#64748b">Sin rutas de reparto para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>
      @include('partials.pdf_op_sig', ['label' => 'Firma Responsable de Rutas'])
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
