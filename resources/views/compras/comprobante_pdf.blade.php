<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Compra {{ $compra->codigo }}</title>
@php
  $cfgColor = $config['color_primario'] ?? '#2563eb';
  $cfgSimb  = $config['simbolo_moneda'] ?? '$';
  $cfgMon   = $config['moneda'] ?? 'USD';
  $cfgIva   = $config['iva'] ?? '13';
  $sumas    = (float) ($compra->sumas ?? $compra->items->sum('subtotal'));
  $iva      = (float) ($compra->iva ?? 0);
  $perc     = (float) ($compra->percepcion ?? 0);
  $ret      = (float) ($compra->retencion ?? 0);
  $total    = (float) ($compra->total ?? ($sumas + $iva + $perc - $ret));
@endphp
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:11px; }
  .pdf-container { max-width:900px; margin:0 auto; background:#fff; padding:28px 32px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); position:relative; }
  .meta-list { display:grid; grid-template-columns:180px 1fr; row-gap:5px; column-gap:12px; margin-bottom:18px; font-size:10.5px; }
  .meta-list strong { color:#0f172a; text-transform:uppercase; }
  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:16px; font-size:10.5px; }
  .table-pdf th { background:#f8fafc; color:#0f172a; padding:8px; font-weight:800; text-transform:uppercase; font-size:9.5px; border:1px solid #cbd5e1; }
  .table-pdf td { padding:7px 8px; border:1px solid #cbd5e1; vertical-align:middle; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .sum-row td { background:#fff; font-size:10.5px; }
  .total-row td { background:#f8fafc; font-weight:900; font-size:13px; color:#0f172a; }
  .signatures { display:grid; grid-template-columns:1fr 1fr; gap:60px; margin-top:34px; }
  .sig-line { border-top:1px solid #94a3b8; padding-top:6px; text-align:center; font-size:9.5px; color:#475569; }
  .no-print-bar { max-width:900px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:{{ $cfgColor }}; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; }
  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; border-radius:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 12mm; size: A4 portrait; }
  }
</style>
</head>
<body>

<div class="no-print-bar">
  <a href="{{ url()->previous() ?: route('compras.index') }}" class="btn-back">&larr; Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @if(($config['pdf_marca_agua'] ?? '0') === '1' && ($compra->estado ?? '') === 'anulada')
    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;font-size:64px;font-weight:900;color:rgba(220,38,38,0.14);transform:rotate(-28deg);z-index:2">ANULADA</div>
  @endif

  @include('partials.pdf_header', [
    'subtitulo' => 'Registro de Compras y Entradas a Inventario',
    'titulo' => 'COMPRA ' . $compra->codigo,
    'extraDoc' => 'Fecha de impresión ' . now()->format('d/m/Y H:i'),
  ])

  <div class="meta-list">
    <strong>REGISTRADO POR:</strong>
    <span>{{ strtoupper($compra->usuario->nombre ?? 'ADMINISTRADOR') }}</span>

    <strong>CONCEPTO:</strong>
    <span>{{ strtoupper($compra->concepto ?: 'COMPRA') }}</span>

    <strong>DOCUMENTO:</strong>
    <span>{{ strtoupper(($compra->tipo_documento ?: 'CREDITO FISCAL') . ($compra->numero_documento ? ' · ' . $compra->numero_documento : '') . ' · ' . ($compra->condicion_pago ?: 'CONTADO')) }}</span>

    <strong>PROVEEDOR:</strong>
    <span>{{ strtoupper($compra->proveedor->nombre ?? 'COMPRA DIRECTA / SIN PROVEEDOR') }}</span>

    <strong>FECHA DOCUMENTO:</strong>
    <span>{{ $compra->fecha_documento ? \Carbon\Carbon::parse($compra->fecha_documento)->format('d/m/Y') : optional($compra->created_at)->format('d/m/Y') }}</span>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th class="text-center" style="width:55px">Cant.</th>
        <th class="text-center" style="width:85px">Código</th>
        <th>Descripción del Producto</th>
        <th class="text-center" style="width:95px">Presentación</th>
        <th class="text-center" style="width:95px">Lote / Venc.</th>
        <th class="text-right" style="width:85px">Costo Unit.</th>
        <th class="text-right" style="width:95px">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($compra->items as $item)
        @php
          $codigo = $item->producto->codigo_barras ?? $item->producto->codigo ?? ('#' . $item->producto_id);
          $loteTxt = collect([$item->lote ?: null, $item->vencimiento ? \Carbon\Carbon::parse($item->vencimiento)->format('d/m/Y') : null])->filter()->implode(' · ');
        @endphp
        <tr>
          <td class="text-center"><strong>{{ $item->cantidad }}</strong></td>
          <td class="text-center" style="color:#475569">{{ $codigo }}</td>
          <td><strong>{{ $item->nombre_producto }}</strong></td>
          <td class="text-center">{{ strtoupper($item->presentacion ?: 'UNIDAD') }}</td>
          <td class="text-center">{{ $loteTxt ?: '—' }}</td>
          <td class="text-right">{{ $cfgSimb }}{{ number_format((float) $item->precio_unitario, 2) }}</td>
          <td class="text-right"><strong>{{ $cfgSimb }}{{ number_format((float) $item->subtotal, 2) }}</strong></td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr class="sum-row">
        <td colspan="6" class="text-right">Sumas:</td>
        <td class="text-right">{{ $cfgSimb }}{{ number_format($sumas, 2) }}</td>
      </tr>
      @if($iva > 0)
        <tr class="sum-row">
          <td colspan="6" class="text-right">IVA ({{ $cfgIva }}%):</td>
          <td class="text-right">{{ $cfgSimb }}{{ number_format($iva, 2) }}</td>
        </tr>
      @endif
      @if($perc > 0)
        <tr class="sum-row">
          <td colspan="6" class="text-right">Percepción:</td>
          <td class="text-right">{{ $cfgSimb }}{{ number_format($perc, 2) }}</td>
        </tr>
      @endif
      @if($ret > 0)
        <tr class="sum-row">
          <td colspan="6" class="text-right">Retención:</td>
          <td class="text-right">-{{ $cfgSimb }}{{ number_format($ret, 2) }}</td>
        </tr>
      @endif
      <tr class="total-row">
        <td colspan="6" class="text-right">Total:</td>
        <td class="text-right">{{ $cfgMon === 'USD' ? 'US' : $cfgMon }}{{ $cfgSimb }}{{ number_format($total, 2) }}</td>
      </tr>
    </tfoot>
  </table>

  @if(!empty($compra->notas))
    <div style="border:1px solid #cbd5e1;border-left:3px solid {{ $cfgColor }};padding:8px 10px;border-radius:4px;font-size:10px;margin-bottom:18px;color:#475569">
      <strong style="color:#0f172a">Notas:</strong> {{ $compra->notas }}
    </div>
  @endif

  @php
    $cmpOpId = $compra->usuario_id ?? session('user_id') ?? 0;
    $cmpOpMeta = json_decode((string) \App\Models\Configuracion::get('perfil_u' . $cmpOpId . '_meta', '{}'), true) ?: [];
    $cmpOpFirma = $cmpOpMeta['firma_data'] ?? '';
    $cmpOpDui = $cmpOpMeta['dui'] ?? '';
  @endphp
  <div class="signatures" style="align-items:end">
    <div style="text-align:center">
      @if(!empty($cmpOpFirma) && str_starts_with($cmpOpFirma, 'data:image/'))
        <img src="{{ $cmpOpFirma }}" alt="Firma responsable" style="max-height:46px;max-width:170px;object-fit:contain;margin-bottom:4px">
      @endif
      <div class="sig-line">Firma Responsable de Almacén / Compras @if($cmpOpDui) &middot; Doc: {{ $cmpOpDui }} @endif</div>
    </div>
    <div class="sig-line">Firma del Proveedor / Entregado por</div>
  </div>

  @include('partials.pdf_footer')
</div>

</body>
</html>
