<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Stock por Lote - {{ date('d/m/Y') }}</title>
@php
  $cfgColor = $config['color_primario'] ?? '#0284c7';
  $cfgSimb  = $config['simbolo_moneda'] ?? '$';
  $totalUnidades = $lotes->sum('cantidad_actual');
  $valorTotal = $lotes->sum(fn ($l) => (float) $l->cantidad_actual * (float) $l->costo_unitario);
@endphp
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:1100px; margin:0 auto; background:#fff; padding:24px 28px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
  .resumen { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:14px; }
  .resumen-box { border:1px solid #cbd5e1; border-radius:4px; padding:8px 10px; background:#f8fafc; }
  .resumen-lbl { font-size:8.5px; font-weight:800; color:#64748b; text-transform:uppercase; }
  .resumen-val { font-size:14px; font-weight:900; color:#0f172a; margin-top:2px; }
  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:16px; font-size:9.5px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px 8px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; text-align:left; }
  .table-pdf td { padding:5px 8px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tbody tr:nth-child(even) { background:#f8fafc; }
  .text-right { text-align:right !important; }
  .text-center { text-align:center !important; }
  .no-print-bar { max-width:1100px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:{{ $cfgColor }}; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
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
  <a href="{{ route('inventario.stock_lote', request()->query()) }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Trazabilidad de Inventario por Lote',
    'titulo' => 'REPORTE DE INVENTARIO',
    'subtituloDoc' => 'CONSULTA DE STOCK POR LOTE',
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Lotes Activos</div>
      <div class="resumen-val">{{ $lotes->count() }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Existencia en Lotes</div>
      <div class="resumen-val">{{ number_format($totalUnidades) }} uds</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Valorización al Costo</div>
      <div class="resumen-val">{{ $cfgSimb }}{{ number_format($valorTotal, 2) }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th style="width:65px">ID</th>
        <th style="width:110px">Lote</th>
        <th>Producto</th>
        <th style="width:125px">Categoría</th>
        <th class="text-center" style="width:90px">Vencimiento</th>
        <th class="text-right" style="width:80px">Costo</th>
        <th class="text-center" style="width:75px">Unidad</th>
        <th class="text-right" style="width:80px">Existencia</th>
      </tr>
    </thead>
    <tbody>
      @forelse($lotes as $l)
        <tr>
          <td>#{{ $l->id }}</td>
          <td><strong>{{ $l->numero_lote ?: '—' }}</strong></td>
          <td><strong>{{ $l->producto->nombre ?? '—' }}</strong></td>
          <td>{{ $l->producto->categoria->nombre ?? '—' }}</td>
          <td class="text-center">{{ $l->fecha_vencimiento ? \Carbon\Carbon::parse($l->fecha_vencimiento)->format('d/m/Y') : '—' }}</td>
          <td class="text-right">{{ $cfgSimb }}{{ number_format((float) $l->costo_unitario, 2) }}</td>
          <td class="text-center">{{ strtoupper($l->producto->unidad ?? 'UNIDAD') }}</td>
          <td class="text-right" style="font-weight:800">{{ number_format((int) $l->cantidad_actual) }}</td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center" style="padding:18px;color:#64748b">Sin lotes con existencia.</td></tr>
      @endforelse
    </tbody>
  </table>

  @include('partials.pdf_footer')
</div>

</body>
</html>
