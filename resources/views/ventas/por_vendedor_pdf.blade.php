<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ventas por Vendedor - {{ date('d/m/Y') }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:1120px; margin:0 auto; background:#fff; padding:24px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
  .pdf-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:2px solid #0f172a; padding-bottom:10px; }
  .brand-title { font-size:18px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.5px; }
  .doc-title { font-size:15px; font-weight:900; color:#0f172a; text-transform:uppercase; text-align:right; }
  .doc-sub { font-size:11px; font-weight:700; color:#0284c7; }

  .meta-bar { display:flex; flex-wrap:wrap; gap:6px 24px; margin-bottom:12px; font-size:10px; color:#475569; background:#f8fafc; padding:8px 12px; border:1px solid #cbd5e1; border-radius:4px; }
  .meta-bar strong { color:#0f172a; }

  .resumen { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-bottom:14px; }
  .resumen-box { border:1px solid #cbd5e1; border-radius:4px; padding:7px 9px; background:#fff; }
  .resumen-lbl { font-size:8.5px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.4px; }
  .resumen-val { font-size:14px; font-weight:900; color:#0f172a; margin-top:2px; }
  .pos { color:#16a34a; }
  .neg { color:#dc2626; }
  .muted { color:#94a3b8; }

  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:14px; font-size:9px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; white-space:nowrap; }
  .table-pdf td { padding:5px 6px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tfoot td { background:#f8fafc; font-weight:800; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-blue { background:#e0f2fe; color:#0369a1; }
  .badge-gray { background:#f1f5f9; color:#64748b; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-violet { background:#ede9fe; color:#6d28d9; }

  .no-print-bar { max-width:1120px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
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

@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $pct = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.');
  $turnosPdf = [
    'matutino'   => ['Matutino', 'badge-amber'],
    'vespertino' => ['Vespertino', 'badge-blue'],
    'nocturno'   => ['Nocturno', 'badge-violet'],
  ];
@endphp

<div class="no-print-bar">
  <a href="{{ route('ventas.vendedor', request()->query()) }}" class="btn-back">← Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  <div class="pdf-header">
    <div>
      <div class="brand-title">{{ $config['nombre_negocio'] ?? 'DIGITALSPOS' }}</div>
      <div style="font-size:9.5px; color:#64748b">{{ $config['eslogan'] ?? 'Control y Auditoría de Ventas' }}</div>
    </div>
    <div class="doc-title">
      <div>REPORTE DE VENTAS</div>
      <div class="doc-sub">VENTAS POR VENDEDOR</div>
    </div>
  </div>

  <div class="meta-bar">
    <div><strong>Período:</strong> {{ $periodoTitulo }}</div>
    <div><strong>Rango:</strong> {{ $rangoLabel }}</div>
    <div><strong>Fecha de Emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
    <div><strong>Responsable:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Vendedores:</strong> {{ $resumen['vendedores'] }}</div>
    <div><strong>Meta por vendedor:</strong> ${{ $fmt($metaVendedor) }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Ventas Netas en Curso</div>
      <div class="resumen-val">${{ $fmt($resumen['total']) }}</div>
      <div class="muted" style="font-size:8.5px;margin-top:2px">Meta ${{ $fmt($resumen['meta']) }} · {{ $pct($resumen['metaPct']) }}%</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Operaciones y Ticket Prom.</div>
      <div class="resumen-val">{{ $resumen['tickets'] }} ventas</div>
      <div class="muted" style="font-size:8.5px;margin-top:2px">Ticket ${{ $fmt($resumen['ticketPromedio']) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Comisiones del Corte</div>
      <div class="resumen-val pos">${{ $fmt($resumen['comisiones']) }}</div>
      <div class="muted" style="font-size:8.5px;margin-top:2px">Según método de pago</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Anulaciones y Devoluciones</div>
      <div class="resumen-val neg">${{ $fmt($resumen['anuladasMonto']) }}</div>
      <div class="muted" style="font-size:8.5px;margin-top:2px">{{ $resumen['anuladas'] }} anulaciones</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th style="width:22px">#</th>
        <th>Vendedor</th>
        <th style="width:72px">Turno</th>
        <th class="text-center" style="width:52px">Ventas</th>
        <th class="text-center" style="width:52px">Tickets</th>
        <th class="text-right" style="width:72px">Venta Total</th>
        <th class="text-right" style="width:68px">Promedio</th>
        <th class="text-right" style="width:72px">Margen</th>
        <th class="text-right" style="width:70px">Comisiones</th>
        <th class="text-center" style="width:55px">Anuladas</th>
        <th class="text-right" style="width:72px">Meta</th>
        <th class="text-right" style="width:52px">% Meta</th>
      </tr>
    </thead>
    <tbody>
      @forelse($vendedores as $i => $v)
        @php
          [$turnoTxt, $turnoCls] = $turnosPdf[$v['turnoClave']] ?? ['Sin turno', 'badge-gray'];
        @endphp
        <tr>
          <td class="text-center">{{ $i + 1 }}</td>
          <td>
            <strong>{{ $v['nombre'] }}</strong><br>
            <span class="muted">{{ $v['email'] ?: '—' }}</span>
          </td>
          <td><span class="badge {{ $turnoCls }}">{{ $turnoTxt }}</span></td>
          <td class="text-center">{{ $v['ventas'] }}</td>
          <td class="text-center">{{ $v['tickets'] }}</td>
          <td class="text-right"><strong>${{ $fmt($v['total']) }}</strong></td>
          <td class="text-right">${{ $fmt($v['promedio']) }}</td>
          <td class="text-right {{ $v['margen'] < 0 ? 'neg' : 'pos' }}">${{ $fmt($v['margen']) }} <span class="muted">({{ $pct($v['margenPct']) }}%)</span></td>
          <td class="text-right"><strong>${{ $fmt($v['comisiones']) }}</strong></td>
          <td class="text-center {{ $v['anuladas'] > 0 ? 'neg' : 'muted' }}">{{ $v['anuladas'] }}</td>
          <td class="text-right">${{ $fmt($v['meta']) }}</td>
          <td class="text-right">{{ $pct($v['metaPct']) }}%</td>
        </tr>
      @empty
        <tr>
          <td colspan="12" class="text-center">Sin vendedores para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3">Totales del corte</td>
        <td class="text-center">{{ $resumen['tickets'] }}</td>
        <td class="text-center">{{ $resumen['tickets'] }}</td>
        <td class="text-right">${{ $fmt($resumen['total']) }}</td>
        <td class="text-right">${{ $fmt($resumen['ticketPromedio']) }}</td>
        <td class="text-right">${{ $fmt($resumen['margen']) }} ({{ $pct($resumen['margenPct']) }}%)</td>
        <td class="text-right">${{ $fmt($resumen['comisiones']) }}</td>
        <td class="text-center">{{ $resumen['anuladas'] }}</td>
        <td class="text-right">${{ $fmt($resumen['meta']) }}</td>
        <td class="text-right">{{ $pct($resumen['metaPct']) }}%</td>
      </tr>
    </tfoot>
  </table>

  @if($seleccionado)
    <div style="border:1px solid #cbd5e1;border-radius:4px;padding:9px 12px;margin-bottom:14px;background:#f8fafc">
      <div style="font-size:9px;font-weight:900;color:#0f172a;text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px">
        Ficha de comisiones · {{ $seleccionado['nombre'] }}
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:6px 28px;font-size:9px;color:#475569">
        <div><strong>Turno:</strong> {{ $seleccionado['turnoNombre'] }} ({{ $seleccionado['horario'] }})</div>
        <div><strong>Efectivo:</strong> ${{ $fmt($seleccionado['comisionPorMetodo']['efectivo']['monto']) }}</div>
        <div><strong>Tarjeta:</strong> ${{ $fmt($seleccionado['comisionPorMetodo']['tarjeta']['monto']) }}</div>
        <div><strong>Transferencia:</strong> ${{ $fmt($seleccionado['comisionPorMetodo']['transferencia']['monto']) }}</div>
        <div><strong>Margen:</strong> ${{ $fmt($seleccionado['margen']) }} ({{ $pct($seleccionado['margenPct']) }}%)</div>
        <div><strong>Tasa descuento:</strong> {{ $pct($seleccionado['tasaDescuento']) }}%</div>
        <div><strong>Comisión total:</strong> ${{ $fmt($seleccionado['comisiones']) }}</div>
      </div>
    </div>
  @endif

  <div style="margin-top:34px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569">
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Responsable de Ventas
      </div>
    </div>
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Auditor / Supervisor
      </div>
    </div>
  </div>
</div>

</body>
</html>
