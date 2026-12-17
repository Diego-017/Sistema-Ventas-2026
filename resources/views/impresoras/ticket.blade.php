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
  $modoPregunta = !empty($preguntar);
  $mostrarMarco = !empty($preview) || $modoPregunta;
  $qrData = trim(implode(' | ', array_filter([
    (string) ($venta->codigo ?? ''),
    'Total: ' . number_format((float) ($venta->total ?? 0), 2),
    $venta->created_at?->format('d/m/Y H:i'),
  ])));
@endphp
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', Courier, monospace; }
  body {
    background: {{ $mostrarMarco ? '#eef2f7' : '#fff' }};
    color: #111;
    padding: {{ $mostrarMarco ? '18px' : '0' }};
  }
  .ticket-wrap {
    width: {{ $ancho }}mm;
    max-width: 100%;
    margin: {{ $mostrarMarco ? '0 auto' : '0' }};
    background: #fff;
    padding: {{ $margen }}px {{ max(4, $margen - 2) }}px;
    font-size: {{ $fontBase }}px;
    line-height: 1.35;
    box-shadow: {{ $mostrarMarco ? '0 8px 28px rgba(15,23,42,.18)' : 'none' }};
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

  /* Pregunta automática al finalizar una venta */
  .tk-ask-overlay, .tk-ask-overlay *, .tk-ask-toolbar, .tk-ask-toolbar * {
    font-family: 'Nunito', 'Segoe UI', system-ui, -apple-system, sans-serif;
  }
  .tk-ask-overlay {
    position: fixed; inset: 0; z-index: 99999;
    background: rgba(15, 23, 42, .55);
    display: flex; align-items: center; justify-content: center;
    padding: 18px;
  }
  .tk-ask-card {
    width: 100%; max-width: 390px;
    background: #ffffff; color: #0f172a;
    border: 1px solid #e5e9f2; border-radius: 16px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, .35);
    padding: 24px 22px 20px; text-align: center;
    animation: tkAskPop .18s ease-out;
  }
  @keyframes tkAskPop { from { transform: translateY(8px) scale(.98); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
  .tk-ask-ico {
    width: 54px; height: 54px; margin: 0 auto 12px;
    border-radius: 14px; background: #eff6ff; color: #2563eb;
    display: flex; align-items: center; justify-content: center;
  }
  .tk-ask-ico svg { width: 26px; height: 26px; }
  .tk-ask-title { font-size: 18px; font-weight: 800; line-height: 1.25; margin: 0 0 5px; color: #0f172a; letter-spacing: -.01em; }
  .tk-ask-sub { font-size: 12.5px; color: #64748b; font-weight: 600; margin: 0 0 14px; line-height: 1.4; }
  .tk-ask-timer {
    display: inline-flex; align-items: center; gap: 8px;
    background: #f8fafc; border: 1px solid #e5e9f2; border-radius: 999px;
    padding: 6px 13px; font-size: 12px; font-weight: 700; color: #475569;
    margin-bottom: 18px;
  }
  .tk-ask-timer.is-urgent { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
  .tk-ask-timer strong { font-size: 14px; font-weight: 800; min-width: 14px; display: inline-block; text-align: center; }
  .tk-ask-btns { display: flex; gap: 9px; }
  .tk-ask-btn {
    flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    border-radius: 9px; padding: 11px 14px; font-size: 13px; font-weight: 800;
    font-family: inherit; cursor: pointer; border: 1px solid transparent; line-height: 1.1;
    transition: background .15s ease, border-color .15s ease;
  }
  .tk-ask-btn svg { width: 15px; height: 15px; }
  .tk-ask-btn-yes { background: #2563eb; color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, .35); }
  .tk-ask-btn-yes:hover { background: #1d4ed8; }
  .tk-ask-btn-no { background: #ffffff; color: #475569; border-color: #e5e9f2; }
  .tk-ask-btn-no:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
  .tk-ask-toolbar {
    display: none; position: fixed; top: 14px; left: 50%; transform: translateX(-50%);
    z-index: 1000; gap: 8px; align-items: center;
    background: #ffffff; border: 1px solid #e5e9f2; border-radius: 10px;
    padding: 7px 8px; box-shadow: 0 10px 26px rgba(15, 23, 42, .16);
    font-family: 'Nunito', 'Segoe UI', system-ui, -apple-system, sans-serif;
  }
  .tk-ask-toolbar.is-visible { display: flex; }
  body.tk-ask-printed { padding-top: 66px; }
  .tk-ask-toolbar .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    padding: 8px 14px; border-radius: 7px;
    border: 1px solid #cbd5e1; background: #ffffff; color: #334155;
    font-size: 12.5px; font-weight: 700; line-height: 1.1; cursor: pointer;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
  }
  .tk-ask-toolbar .btn:hover { background: #f8fafc; border-color: #94a3b8; color: #0f172a; }
  .tk-ask-toolbar .btn-primary { background: #2563eb; border-color: #2563eb; color: #ffffff !important; box-shadow: 0 1px 2px rgba(37, 99, 235, .35); }
  .tk-ask-toolbar .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; color: #ffffff !important; }

  @media print {
    body { background: #fff !important; padding: 0 !important; }
    .ticket-wrap { box-shadow: none; margin: 0; width: {{ (int) ($impresora->ancho_papel ?? 80) }}mm; }
    .preview-bar, .tk-ask-overlay, .tk-ask-toolbar { display: none !important; }
    @page { margin: 0; }
  }
</style>
</head>
<body @if(empty($preview) && empty($preguntar) && !request()->boolean('embed') && (($config['ticket_auto_imprimir'] ?? '1') === '1')) onload="window.print()" @endif style="{{ request()->boolean('embed') ? 'background:transparent;padding:0;' : '' }}">

  @if(!empty($preview) && !request()->boolean('embed'))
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

  @if($modoPregunta)
    <div id="tkAskOverlay" class="tk-ask-overlay" role="dialog" aria-modal="true" aria-labelledby="tkAskTitle">
      <div class="tk-ask-card">
        <div class="tk-ask-ico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        </div>
        <h2 class="tk-ask-title" id="tkAskTitle">¿Deseas imprimir el ticket?</h2>
        <p class="tk-ask-sub">Venta {{ $venta->codigo }} · {{ $simb }}{{ number_format((float) $venta->total, 2) }}</p>
        <div class="tk-ask-timer" id="tkAskTimer">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
          <span>Se cerrará automáticamente en <strong id="tkAskCount">10</strong> s</span>
        </div>
        <div class="tk-ask-btns">
          <button type="button" class="tk-ask-btn tk-ask-btn-no" id="tkAskNo">No, cerrar</button>
          <button type="button" class="tk-ask-btn tk-ask-btn-yes" id="tkAskYes">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Sí, imprimir
          </button>
        </div>
      </div>
    </div>

    <div id="tkAskToolbar" class="tk-ask-toolbar">
      <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir de nuevo</button>
      <button type="button" class="btn" onclick="window.close()">Cerrar pestaña</button>
    </div>

    <script>
      (function () {
        var overlay = document.getElementById('tkAskOverlay');
        var countEl = document.getElementById('tkAskCount');
        var timerBox = document.getElementById('tkAskTimer');
        var toolbar = document.getElementById('tkAskToolbar');
        var deadline = Date.now() + 10000;
        var interval = null;
        var respondido = false;
        var volverUrl = @json(route('ventas.ver', $venta->id));

        function cerrarVentana() {
          clearInterval(interval);
          try { window.close(); } catch (e) {}
          setTimeout(function () {
            if (!window.closed && !window.opener) { window.location.href = volverUrl; }
          }, 300);
        }

        function imprimir() {
          if (respondido) return;
          respondido = true;
          clearInterval(interval);
          overlay.style.display = 'none';
          toolbar.classList.add('is-visible');
          document.body.classList.add('tk-ask-printed');
          window.addEventListener('afterprint', function () {
            setTimeout(cerrarVentana, 250);
          }, { once: true });
          setTimeout(function () {
            try { window.focus(); window.print(); } catch (e) {}
          }, 120);
        }

        function actualizar() {
          var s = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
          if (countEl) countEl.textContent = s;
          if (timerBox) timerBox.classList.toggle('is-urgent', s <= 3);
          if (s <= 0 && !respondido) { cerrarVentana(); }
        }

        document.getElementById('tkAskYes').addEventListener('click', imprimir);
        document.getElementById('tkAskNo').addEventListener('click', function () {
          respondido = true;
          cerrarVentana();
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && !respondido) {
            respondido = true;
            cerrarVentana();
          }
        });

        actualizar();
        interval = setInterval(actualizar, 200);
      })();
    </script>
  @endif

</body>
</html>
