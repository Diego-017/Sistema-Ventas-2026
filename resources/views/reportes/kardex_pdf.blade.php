<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Kardex - {{ $tab === 'producto' && $producto ? $producto->nombre : 'Bitácora Global' }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#eef2f7; padding:20px; color:#1e293b; font-size:9px; }
  .pdf-container { max-width:1120px; margin:0 auto; background:#fff; padding:22px; border-radius:6px; box-shadow:0 4px 16px rgba(0,0,0,.08); }

  .pdf-header { display:flex; justify-content:space-between; align-items:flex-start; gap:14px; border-bottom:2px solid #0f172a; padding-bottom:9px; margin-bottom:10px; }
  .brand-title { font-size:16px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.4px; }
  .brand-sub { font-size:8px; color:#64748b; font-weight:700; margin-top:2px; }
  .doc-box { text-align:right; }
  .doc-title { font-size:13px; font-weight:900; color:#0369a1; text-transform:uppercase; letter-spacing:.4px; }
  .doc-period { font-size:8.5px; color:#475569; font-weight:700; margin-top:2px; }
  .doc-code { font-size:7.5px; color:#94a3b8; font-weight:700; margin-top:2px; }

  .meta-bar { display:flex; flex-wrap:wrap; gap:6px 18px; background:#f8fafc; border:1px solid #cbd5e1; border-radius:4px; padding:7px 10px; margin-bottom:9px; font-size:8.5px; }
  .meta-bar b { color:#0f172a; }
  .meta-bar span { color:#475569; }

  .kpis { display:grid; grid-template-columns:repeat(5,1fr); gap:6px; margin-bottom:10px; }
  .kpi { border:1px solid #cbd5e1; border-radius:4px; padding:6px 8px; background:#fff; }
  .kpi-head { font-size:6.8px; text-transform:uppercase; letter-spacing:.3px; color:#64748b; font-weight:900; }
  .kpi-value { font-size:13px; font-weight:900; color:#0f172a; margin-top:2px; }
  .kpi-sub { font-size:7px; color:#64748b; font-weight:700; margin-top:1px; }
  .kpi.blue { background:#f0f9ff; border-color:#bae6fd; }
  .kpi.green { background:#f0fdf4; border-color:#bbf7d0; }
  .kpi.red { background:#fff7f7; border-color:#fecaca; }
  .kpi .green { color:#15803d; }
  .kpi .red { color:#b91c1c; }

  table { width:100%; border-collapse:collapse; }
  thead th { background:#1e293b; color:#e2e8f0; padding:5px 4px; font-size:6.6px; text-transform:uppercase; letter-spacing:.2px; font-weight:800; border:1px solid #334155; }
  tbody td { padding:4px; border:1px solid #dbe2ea; font-size:7.2px; vertical-align:middle; }
  tbody tr:nth-child(even) td { background:#fbfdff; }
  .right { text-align:right; }
  .center { text-align:center; }
  .doc { font-family:monospace; font-weight:800; color:#0369a1; }
  .doc.out { color:#b91c1c; }
  .muted { color:#94a3b8; }
  .strong { font-weight:900; color:#0f172a; }
  .in { color:#15803d; font-weight:900; }
  .out { color:#b91c1c; font-weight:900; }
  tr.initial td { background:#f0f9ff !important; font-weight:700; border-color:#bae6fd; }
  tfoot td { padding:5px 4px; background:#f1f5f9; border:1px solid #cbd5e1; font-size:7.4px; font-weight:900; color:#0f172a; }
  .empty { text-align:center; padding:12px !important; color:#94a3b8; font-weight:700; }

  .firmas { display:grid; grid-template-columns:repeat(3,1fr); gap:28px; margin-top:32px; text-align:center; font-size:8px; color:#475569; }
  .firmas .line { border-top:1px solid #94a3b8; padding-top:5px; margin:0 18px; }

  .no-print { max-width:1120px; margin:0 auto 12px; display:flex; justify-content:space-between; align-items:center; gap:10px; }
  .btn { border:1px solid #cbd5e1; background:#fff; color:#334155; padding:7px 14px; border-radius:6px; font-weight:800; font-size:11px; text-decoration:none; cursor:pointer; }
  .btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }

  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; max-width:100%; }
    .no-print { display:none !important; }
    @page { size: A4 landscape; margin: 8mm; }
  }
</style>
</head>
<body>

@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $num = fn ($v) => number_format((int) $v);
  $titulo = $tab === 'producto' && $producto ? $producto->nombre : 'Bitácora Global';
  $esGlobal = $tab === 'global';
  $cols = $esGlobal ? 12 : 11;
@endphp

<div class="no-print">
  <a href="{{ route('reportes.kardex.buscar', request()->query()) }}" class="btn">← Volver al Kardex</a>
  <button onclick="window.print()" class="btn btn-primary">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  <div class="pdf-header">
    <div>
      <div class="brand-title">{{ $config['nombre_negocio'] ?? 'DIGITALSPOS' }}</div>
      <div class="brand-sub">
        {{ $config['direccion'] ?? 'Sistema de inventario y ventas' }}
        @if(!empty($config['telefono'])) · Tel. {{ $config['telefono'] }} @endif
      </div>
    </div>
    <div class="doc-box">
      <div class="doc-title">Reporte de Kardex</div>
      <div class="doc-period">PERÍODO: {{ $desde->format('d/m/Y') }} AL {{ $hasta->format('d/m/Y') }}</div>
      <div class="doc-code">Emitido: {{ now()->format('d/m/Y H:i') }} · {{ $periodoLabel }}</div>
    </div>
  </div>

  <div class="meta-bar">
    <span><b>{{ $esGlobal ? 'ALCANCE:' : 'PRODUCTO:' }}</b> {{ strtoupper($titulo) }}</span>
    @if(!$esGlobal && $producto)
      <span><b>SKU:</b> {{ $producto->sku ?: '—' }}</span>
      <span><b>CATEGORÍA:</b> {{ $producto->categoria->nombre ?? 'General' }}</span>
      <span><b>STOCK ACTUAL:</b> {{ $num($producto->stock) }} u.</span>
      <span><b>STOCK MÍNIMO:</b> {{ $num($producto->stock_minimo) }} u.</span>
    @else
      <span><b>PRODUCTOS:</b> {{ $num($resumen['productos']) }}</span>
    @endif
    <span><b>BODEGA:</b> {{ $bodega === 'todas' ? 'Todas' : $bodega }}</span>
    <span><b>VALORACIÓN:</b> {{ $valoracionLabel }}</span>
  </div>

  <div class="kpis">
    <div class="kpi">
      <div class="kpi-head">Saldo Inicial</div>
      <div class="kpi-value">{{ $num($kpis['inicial_qty']) }} u.</div>
      <div class="kpi-sub">${{ $fmt($kpis['inicial_valor']) }}</div>
    </div>
    <div class="kpi green">
      <div class="kpi-head">Entradas</div>
      <div class="kpi-value green">+{{ $num($kpis['entradas_qty']) }} u.</div>
      <div class="kpi-sub">${{ $fmt($kpis['entradas_valor']) }}</div>
    </div>
    <div class="kpi red">
      <div class="kpi-head">Salidas</div>
      <div class="kpi-value red">-{{ $num($kpis['salidas_qty']) }} u.</div>
      <div class="kpi-sub">${{ $fmt($kpis['salidas_valor']) }}</div>
    </div>
    <div class="kpi blue">
      <div class="kpi-head">Saldo Final</div>
      <div class="kpi-value">{{ $num($kpis['final_qty']) }} u.</div>
      <div class="kpi-sub">${{ $fmt($kpis['final_valor']) }}</div>
    </div>
    <div class="kpi">
      <div class="kpi-head">Variación Neta</div>
      <div class="kpi-value {{ (int) $kpis['variacion'] >= 0 ? 'green' : 'red' }}">
        {{ (int) $kpis['variacion'] > 0 ? '+' : '' }}{{ $num($kpis['variacion']) }} u.
      </div>
      <div class="kpi-sub">{{ $num($kpis['movimientos']) }} movimientos</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:62px">Fecha / Hora</th>
        @if($esGlobal)<th style="width:96px">Producto</th>@endif
        <th style="width:72px">Documento</th>
        <th>Concepto</th>
        <th style="width:64px">Bodega</th>
        <th style="width:38px">Entrada</th>
        <th style="width:52px">Total Ent.</th>
        <th style="width:38px">Salida</th>
        <th style="width:52px">Total Sal.</th>
        <th style="width:44px">Saldo</th>
        <th style="width:52px">Costo Prom.</th>
        <th style="width:64px">Valorizado</th>
      </tr>
    </thead>
    <tbody>
      <tr class="initial">
        <td class="center">{{ $desde->format('d/m/Y') }}</td>
        @if($esGlobal)<td>Todos los productos</td>@endif
        <td class="doc">INICIAL</td>
        <td>Inventario disponible al inicio del período</td>
        <td>{{ $bodega === 'todas' ? 'Todas' : $bodega }}</td>
        <td class="center muted">—</td>
        <td class="right muted">—</td>
        <td class="center muted">—</td>
        <td class="right muted">—</td>
        <td class="right strong">{{ $num($kpis['inicial_qty']) }}</td>
        <td class="right">${{ $fmt($kpis['inicial_costo']) }}</td>
        <td class="right strong">${{ $fmt($kpis['inicial_valor']) }}</td>
      </tr>

      @forelse($movimientos as $m)
        @php $entrada = $m['delta'] > 0; @endphp
        <tr>
          <td class="center">{{ $m['fecha']->format('d/m/Y') }}<br><span class="muted">{{ $m['fecha']->format('H:i') }}</span></td>
          @if($esGlobal)<td>{{ $m['producto'] }}<br><span class="muted">{{ $m['sku'] ?: 'Sin SKU' }}</span></td>@endif
          <td><span class="doc {{ $entrada ? '' : 'out' }}">{{ $m['documento'] }}</span><br><span class="muted">{{ $m['tipo_documento'] }}</span></td>
          <td>{{ $m['concepto'] }}<br><span class="muted">{{ $m['usuario'] }}</span></td>
          <td>{{ $m['bodega'] }}</td>
          @if($entrada)
            <td class="center in">+{{ $num($m['delta']) }}</td>
            <td class="right">${{ $fmt($m['total_mov']) }}</td>
            <td class="center muted">—</td>
            <td class="right muted">—</td>
          @else
            <td class="center muted">—</td>
            <td class="right muted">—</td>
            <td class="center out">{{ $num(abs($m['delta'])) }}</td>
            <td class="right">${{ $fmt($m['total_mov']) }}</td>
          @endif
          <td class="right strong">{{ $num($m['saldo']) }}</td>
          <td class="right">${{ $fmt($m['costo_prom']) }}</td>
          <td class="right strong">${{ $fmt($m['valor']) }}</td>
        </tr>
      @empty
        <tr><td colspan="{{ $cols }}" class="empty">Sin movimientos en el período seleccionado.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="{{ $esGlobal ? 5 : 4 }}">TOTALES DEL PERÍODO</td>
        <td class="right">{{ $num($kpis['entradas_qty']) }}</td>
        <td class="right">${{ $fmt($kpis['entradas_valor']) }}</td>
        <td class="right">{{ $num($kpis['salidas_qty']) }}</td>
        <td class="right">${{ $fmt($kpis['salidas_valor']) }}</td>
        <td class="right">{{ $num($kpis['final_qty']) }}</td>
        <td class="right">—</td>
        <td class="right">${{ $fmt($kpis['final_valor']) }}</td>
      </tr>
    </tfoot>
  </table>

  <div class="firmas">
    <div><div class="line">Elaborado por: {{ session('user.nombre', 'Administrador') }}</div></div>
    <div><div class="line">Revisado por: Auditor de Inventario</div></div>
    <div><div class="line">Autorizado por: Gerencia General</div></div>
  </div>
</div>

</body>
</html>
