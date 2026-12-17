<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comprobante de Carga {{ $carga->codigo }}</title>
@php
  $simbolo = \App\Models\Configuracion::get('simbolo_moneda', '$');
  $badgeEstado = [
    'completada' => 'badge-green',
    'borrador'   => 'badge-amber',
    'anulada'    => 'badge-red',
  ];
  $badge = $badgeEstado[$carga->estado] ?? 'badge-gray';
  $fechaCarga = $carga->fecha ? $carga->fecha->format('d/m/Y') : ($carga->created_at ? $carga->created_at->format('d/m/Y') : '—');
  $horaCarga = $carga->created_at ? $carga->created_at->format('H:i') : '';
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
  .table-pdf tfoot td { padding:6px; background:#f1f5f9; border:1px solid #cbd5e1; font-size:9px; font-weight:900; color:#0f172a; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-red   { background:#fee2e2; color:#b91c1c; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-green { background:#dcfce7; color:#15803d; }
  .badge-gray  { background:#f1f5f9; color:#64748b; }
  .code { font-family:monospace; font-weight:800; color:#0369a1; }
  .sub { display:block; color:#64748b; font-size:8.5px; margin-top:1px; }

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
  <a href="{{ route('inventario.cargas.index') }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Control y Auditoría de Stock',
    'titulo' => 'COMPROBANTE DE CARGA',
    'subtituloDoc' => 'CARGA DE INVENTARIO ' . $carga->codigo,
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="meta-bar">
    <div><strong>Folio:</strong> <span class="code">{{ $carga->codigo }}</span></div>
    <div><strong>Fecha:</strong> {{ $fechaCarga }}@if($horaCarga) {{ $horaCarga }}@endif</div>
    <div><strong>Estado:</strong> <span class="badge {{ $badge }}">{{ $carga->estado_label }}</span></div>
    <div><strong>Tipo:</strong> {{ $carga->tipo_label }}</div>
    <div><strong>Sucursal:</strong> {{ $carga->sucursal ?: '—' }}</div>
    <div><strong>Registrado por:</strong> {{ $carga->usuario->nombre ?? 'Sistema' }}</div>
    <div><strong>Doc. respaldo:</strong> {{ $carga->doc_respaldo ?: 'Sin documento' }}</div>
  </div>

  <div class="meta-bar" style="margin-top:-6px;">
    <div><strong>Concepto:</strong> {{ $carga->concepto }}</div>
    @if($carga->observaciones)
      <div><strong>Observaciones:</strong> {{ $carga->observaciones }}</div>
    @endif
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Productos</div>
      <div class="resumen-val">{{ $carga->items->count() }}</div>
      <div class="resumen-sub">Líneas en la carga</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Unidades Cargadas</div>
      <div class="resumen-val">{{ number_format($carga->unidades_totales) }}</div>
      <div class="resumen-sub">Unidades reales</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Total Costo</div>
      <div class="resumen-val">{{ $simbolo }}{{ number_format((float) $carga->total, 2) }}</div>
      <div class="resumen-sub">Costo total de la carga</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Estado</div>
      <div class="resumen-val" style="font-size:12px; margin-top:6px;"><span class="badge {{ $badge }}">{{ $carga->estado_label }}</span></div>
      <div class="resumen-sub">{{ $carga->estado === 'completada' ? 'Stock afectado' : ($carga->estado === 'borrador' ? 'Sin afectar stock' : 'Carga anulada') }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th class="text-center" style="width:32px">#</th>
        <th style="width:110px">SKU / Código</th>
        <th>Producto</th>
        <th class="text-center" style="width:56px">Cant.</th>
        <th class="text-center" style="width:72px">Presentación</th>
        <th class="text-center" style="width:56px">Unid.</th>
        <th class="text-right" style="width:78px">Costo</th>
        <th class="text-right" style="width:78px">Subtotal</th>
        <th class="text-right" style="width:78px">P. Venta</th>
        <th style="width:110px">Lote / Vence</th>
      </tr>
    </thead>
    <tbody>
      @forelse($carga->items as $i => $item)
        <tr>
          <td class="text-center" style="color:#64748b;font-weight:700">{{ $i + 1 }}</td>
          <td><span class="code">{{ $item->sku ?: ($item->producto->sku ?? '—') }}</span></td>
          <td><strong>{{ $item->nombre_producto ?: ($item->producto->nombre ?? 'Producto eliminado') }}</strong></td>
          <td class="text-center">{{ number_format((float) $item->cantidad, 2) }}</td>
          <td class="text-center">{{ $item->presentacion ?: ('x' . number_format((float) ($item->factor ?: 1), 2)) }}</td>
          <td class="text-center"><strong>{{ number_format($item->unidades_reales) }}</strong></td>
          <td class="text-right">{{ $simbolo }}{{ number_format((float) $item->costo, 2) }}</td>
          <td class="text-right"><strong>{{ $simbolo }}{{ number_format((float) $item->subtotal, 2) }}</strong></td>
          <td class="text-right">{{ $simbolo }}{{ number_format((float) $item->precio_venta, 2) }}</td>
          <td>
            {{ $item->lote ?: '—' }}
            <span class="sub">{{ $item->vencimiento ? $item->vencimiento->format('d/m/Y') : 'Sin vencimiento' }}</span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="10" class="text-center" style="padding:18px;color:#64748b">Esta carga no tiene productos registrados.</td>
        </tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td colspan="5" class="text-right">TOTALES</td>
        <td class="text-center">{{ number_format($carga->unidades_totales) }}</td>
        <td></td>
        <td class="text-right">{{ $simbolo }}{{ number_format((float) $carga->total, 2) }}</td>
        <td colspan="2"></td>
      </tr>
    </tfoot>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>
      @include('partials.pdf_op_sig', ['label' => 'Registrado por: ' . ($carga->usuario->nombre ?? 'Sistema')])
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
