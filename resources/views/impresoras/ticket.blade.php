<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ticket {{ $venta->codigo }}</title>
@php
  $papelConfig = (string) ($config['ticket_papel'] ?? 'auto');
  $ancho = $papelConfig === 'a5' ? 145 : (int) ($impresora->ancho_papel ?? 80);
  $fontBase = (int) ($config['ticket_fuente'] ?? ($ancho <= 58 ? 10 : 11));
  $fontBase = max(9, min(16, $fontBase));
  $margen = (int) ($config['ticket_margen'] ?? 8);
  $margen = max(0, min(20, $margen));
  $copias = max(1, min(5, (int) ($config['ticket_copias'] ?? 1)));
  $mostrarDir = ($config['ticket_mostrar_direccion'] ?? '1') === '1';
  $mostrarTel = ($config['ticket_mostrar_telefono'] ?? '1') === '1';
  $mostrarCajero = ($config['ticket_mostrar_cajero'] ?? '1') === '1';
  $mostrarCliente = ($config['ticket_mostrar_cliente'] ?? '1') === '1';
  $mostrarIva = ($config['ticket_mostrar_iva'] ?? '1') === '1';
  $incluirNit = ($config['ticket_incluir_nit'] ?? '0') === '1';
  $mostrarQr = ($config['ticket_qr'] ?? '0') === '1';
  $simb = (string) ($config['simbolo_moneda'] ?? '$');
  $logoPath = (string) ($config['logo_path'] ?? '');
  $qrData = trim(implode(' | ', array_filter([
    (string) ($venta->codigo ?? ''),
    'Total: ' . number_format((float) ($venta->total ?? 0), 2),
    $venta->created_at?->format('d/m/Y H:i'),
  ])));
@endphp
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', Courier, monospace; }
  body {
    background: {{ !empty($preview) ? '#eef2f7' : '#fff' }};
    color: #111;
    padding: {{ !empty($preview) ? '18px' : '0' }};
  }
  .ticket-wrap {
    width: {{ $ancho }}mm;
    max-width: 100%;
    margin: {{ !empty($preview) ? '0 auto' : '0' }};
    background: #fff;
    padding: {{ $margen }}px {{ max(4, $margen - 2) }}px;
    font-size: {{ $fontBase }}px;
    line-height: 1.35;
    box-shadow: {{ !empty($preview) ? '0 8px 28px rgba(15,23,42,.18)' : 'none' }};
  }
  .center { text-align: center; }
  .right { text-align: right; }
  .bold { font-weight: 700; }
  .muted { color: #444; }
  .sep { border-top: 1px dashed #333; margin: 6px 0; }
  .sep-solid { border-top: 1px solid #333; margin: 6px 0; }
  .brand { font-size: {{ (int) ($impresora->ancho_papel ?? 80) <= 58 ? '13px' : '15px' }}; font-weight: 700; letter-spacing: .2px; }
  .row { display: flex; justify-content: space-between; gap: 8px; }
  .row span:last-child { text-align: right; }
  table { width: 100%; border-collapse: collapse; }
  td, th { padding: 2px 0; vertical-align: top; }
  .items td { font-size: {{ (int) ($impresora->ancho_papel ?? 80) <= 58 ? '9.5px' : '10px' }}; }
  .total-row td { padding-top: 3px; }
  .grand { font-size: {{ (int) ($impresora->ancho_papel ?? 80) <= 58 ? '12px' : '14px' }}; font-weight: 700; }
  .small { font-size: {{ (int) ($impresora->ancho_papel ?? 80) <= 58 ? '9px' : '9.5px' }}; }
  .preview-bar {
    width: {{ (int) ($impresora->ancho_papel ?? 80) }}mm;
    max-width: 100%;
    margin: 0 auto 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-family: Arial, sans-serif;
    font-size: 12px;
    color: #334155;
  }
  .preview-bar .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
  }
  .preview-bar .btn-primary { background: #0284c7; border-color: #0284c7; color: #fff; }
  @media print {
    body { background: #fff; padding: 0; }
    .ticket-wrap { box-shadow: none; margin: 0; width: {{ (int) ($impresora->ancho_papel ?? 80) }}mm; }
    .preview-bar { display: none !important; }
    @page { margin: 0; }
  }
</style>
</head>
<body @if(empty($preview) && (($config['ticket_auto_imprimir'] ?? '1') === '1')) onload="window.print()" @endif>

  @if(!empty($preview))
    <div class="preview-bar">
      <div>
        <strong>Vista previa de ticket</strong>
        <span style="color:#64748b"> · {{ $impresora->nombre ?? 'Sin impresora predeterminada' }} · {{ (int) ($impresora->ancho_papel ?? 80) }}mm</span>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-primary" onclick="window.print()">Imprimir prueba</button>
        <button class="btn" onclick="window.close()">Cerrar</button>
      </div>
    </div>
  @endif

  <div class="ticket-wrap">
    @php
      $ticketEncabezado = trim((string) ($config['ticket_encabezado'] ?? ''));
      $nombreNegocio    = trim((string) ($config['nombre_negocio'] ?? 'Apex Technology'));
    @endphp
    @if($logoPath !== '' && file_exists(public_path($logoPath)))
      <div class="center" style="margin-bottom:4px">
        <img src="{{ asset($logoPath) }}" alt="Logo" style="max-height:36px;max-width:120px;object-fit:contain">
      </div>
    @endif
    <div class="center brand">{{ $ticketEncabezado !== '' ? $ticketEncabezado : $nombreNegocio }}</div>
    @if($ticketEncabezado !== '' && $ticketEncabezado !== $nombreNegocio)
      <div class="center small muted">{{ $nombreNegocio }}</div>
    @endif
    @if(!empty($config['razon_social']))
      <div class="center small muted">{{ $config['razon_social'] }}</div>
    @endif
    @if($mostrarDir && !empty($config['direccion']))
      <div class="center small">{{ $config['direccion'] }}</div>
    @endif
    @if($mostrarTel && (!empty($config['telefono']) || !empty($config['email_negocio'])))
      <div class="center small">
        {{ collect([!empty($config['telefono']) ? 'Tel: '.$config['telefono'] : null, $config['email_negocio'] ?? null])->filter()->implode(' · ') }}
      </div>
    @endif
    @if(!empty($config['ticket_subencabezado']))
      <div class="center small muted">{{ $config['ticket_subencabezado'] }}</div>
    @endif
    @if($incluirNit && (!empty($config['nit']) || !empty($config['nrc'])))
      <div class="center small">
        @if(!empty($config['nit']))NIT: {{ $config['nit'] }}@endif
        @if(!empty($config['nit']) && !empty($config['nrc'])) · @endif
        @if(!empty($config['nrc']))NRC: {{ $config['nrc'] }}@endif
      </div>
    @endif

    <div class="sep"></div>

    <div class="row"><span>Ticket:</span><span class="bold">{{ $venta->codigo }}</span></div>
    <div class="row"><span>Fecha:</span><span>{{ $venta->created_at->format('d/m/Y H:i:s') }}</span></div>
    @if($mostrarCajero)
      <div class="row"><span>Cajero:</span><span>{{ $venta->usuario->nombre ?? 'Sistema' }}</span></div>
    @endif
    <div class="row"><span>Pago:</span><span>{{ ucfirst($venta->metodo_pago ?? 'efectivo') }}</span></div>
    @if($mostrarCliente && $venta->cliente)
      <div class="row"><span>Cliente:</span><span>{{ $venta->cliente->nombre ?? 'Consumidor final' }}</span></div>
    @endif

    <div class="sep"></div>

    <table class="items">
      <thead>
        <tr>
          <th style="text-align:left">Producto</th>
          <th style="text-align:right">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($venta->items as $item)
          <tr>
            <td colspan="2">{{ $item->nombre_producto }}</td>
          </tr>
          <tr>
            <td class="muted">{{ $item->cantidad }} x {{ $simb }}{{ number_format((float) $item->precio_unitario, 2) }}</td>
            <td class="right">{{ $simb }}{{ number_format((float) $item->subtotal, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="sep"></div>

    <table>
      <tr class="total-row">
        <td>Subtotal</td>
        <td class="right">{{ $simb }}{{ number_format((float) ($venta->subtotal ?? 0), 2) }}</td>
      </tr>
      @if(($venta->descuento ?? 0) > 0)
        <tr class="total-row">
          <td>Descuento</td>
          <td class="right">-{{ $simb }}{{ number_format((float) $venta->descuento, 2) }}</td>
        </tr>
      @endif
      @if($mostrarIva)
        <tr class="total-row">
          <td>IVA</td>
          <td class="right">{{ $simb }}{{ number_format((float) ($venta->impuesto ?? 0), 2) }}</td>
        </tr>
      @endif
      @if(($venta->percepcion ?? 0) > 0)
        <tr class="total-row">
          <td>Percepción</td>
          <td class="right">{{ $simb }}{{ number_format((float) $venta->percepcion, 2) }}</td>
        </tr>
      @endif
      @if(($venta->retencion ?? 0) > 0)
        <tr class="total-row">
          <td>Retención</td>
          <td class="right">-{{ $simb }}{{ number_format((float) $venta->retencion, 2) }}</td>
        </tr>
      @endif
      <tr class="total-row grand">
        <td>TOTAL</td>
        <td class="right">{{ $simb }}{{ number_format((float) ($venta->total ?? 0), 2) }}</td>
      </tr>
    </table>

    @if(!empty($venta->notas))
      <div class="sep"></div>
      <div class="small"><span class="bold">Nota:</span> {{ $venta->notas }}</div>
    @endif

    @if($mostrarQr && $qrData !== '')
      <div class="sep"></div>
      <div class="center">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode($qrData) }}"
             alt="QR {{ $venta->codigo }}" width="110" height="110"
             style="width:110px;height:110px"
             onerror="this.style.display='none'; document.getElementById('qrFallback').style.display='block';">
        <div id="qrFallback" class="small muted" style="display:none">QR: {{ $qrData }}</div>
        <div class="small muted">Comprobante electrónico</div>
      </div>
    @endif

    @php
      $tkOpId = $venta->usuario_id ?? ($venta->usuario->id ?? session('user_id') ?? 0);
      $tkOpMeta = json_decode((string) \App\Models\Configuracion::get('perfil_u' . $tkOpId . '_meta', '{}'), true) ?: [];
      $tkOpFirma = $tkOpMeta['firma_data'] ?? '';
      $tkOpDui = $tkOpMeta['dui'] ?? '';
    @endphp
    @if(!empty($tkOpFirma) && str_starts_with($tkOpFirma, 'data:image/'))
      <div class="sep"></div>
      <div class="center">
        <img src="{{ $tkOpFirma }}" alt="Firma" style="max-height:34px;max-width:130px;object-fit:contain;filter:grayscale(100%) contrast(140%)">
        <div class="small muted">Entrega: {{ $venta->usuario->nombre ?? 'Operador' }}@if($tkOpDui) · Doc: {{ $tkOpDui }}@endif</div>
      </div>
    @endif

    <div class="sep"></div>
    <div class="center bold">{{ $config['ticket_pie'] ?? '¡Gracias por su compra!' }}</div>
    <div class="center small muted" style="margin-top:4px">{{ $config['nombre_negocio'] ?? 'DigitalsPos' }}</div>
    @if(!empty($preview))
      <div class="center small muted" style="margin-top:6px">*** DOCUMENTO DE PRUEBA ***</div>
    @endif
  </div>

</body>
</html>
