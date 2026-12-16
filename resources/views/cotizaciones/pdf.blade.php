<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cotización {{ $cotizacion->codigo }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; }
  body { background:#f1f5f9; padding:20px; color:#0f172a; font-size:11px; }
  .sheet { max-width:800px; margin:0 auto; background:#fff; padding:28px 32px; border:1px solid #cbd5e1; box-shadow:0 4px 15px rgba(0,0,0,0.08); }

  .doc-header { display:grid; grid-template-columns:1.4fr 1fr; gap:20px; align-items:start; border-bottom:3px solid #0ea5e9; padding-bottom:16px; margin-bottom:18px; }
  .brand-name { font-size:20px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:0.3px; }
  .brand-info { font-size:10px; color:#475569; line-height:1.5; margin-top:6px; }
  .doc-box { text-align:right; }
  .doc-type { font-size:22px; font-weight:900; color:#0ea5e9; letter-spacing:1px; }
  .doc-code { font-family:monospace; font-size:12px; font-weight:700; margin-top:4px; }
  .doc-meta { font-size:10px; color:#475569; margin-top:6px; line-height:1.5; }

  .status-pill { display:inline-block; padding:3px 10px; border-radius:999px; font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; margin-top:6px; }
  .st-vigente { background:#d4f7e8; color:#0d7a4e; }
  .st-vencida { background:#fde8e6; color:#c0392b; }
  .st-convertida { background:#daf4f7; color:#1a87a0; }
  .st-cancelada { background:#e2e3e5; color:#383d41; }

  .parties { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px; }
  .party-box { border:1px solid #e2e8f0; border-radius:6px; padding:10px 12px; }
  .party-title { font-size:9px; font-weight:800; text-transform:uppercase; color:#64748b; letter-spacing:0.6px; margin-bottom:6px; }
  .party-name { font-size:12px; font-weight:800; color:#0f172a; margin-bottom:3px; }
  .party-line { font-size:10px; color:#475569; line-height:1.5; }

  table.items { width:100%; border-collapse:collapse; margin-bottom:16px; }
  table.items th { background:#0f172a; color:#fff; font-size:9px; text-transform:uppercase; letter-spacing:0.4px; padding:7px 8px; text-align:left; }
  table.items td { padding:7px 8px; border-bottom:1px solid #e2e8f0; font-size:10.5px; }
  table.items tbody tr:nth-child(even) { background:#f8fafc; }
  .text-center { text-align:center; }
  .text-right { text-align:right; }

  .totals-wrap { display:flex; justify-content:flex-end; margin-bottom:14px; }
  .totals { width:270px; font-size:10.5px; }
  .totals .row { display:flex; justify-content:space-between; padding:4px 0; color:#475569; }
  .totals .row.total { border-top:2px solid #0ea5e9; margin-top:4px; padding-top:8px; font-size:14px; font-weight:900; color:#0f172a; }
  .totals .row.total span:last-child { color:#059669; }

  .notes-box { border:1px solid #e2e8f0; border-left:4px solid #0ea5e9; border-radius:4px; padding:10px 12px; font-size:10px; color:#475569; line-height:1.6; margin-bottom:22px; }
  .notes-box strong { color:#0f172a; }

  .terms { font-size:9px; color:#64748b; line-height:1.6; margin-bottom:24px; }
  .terms strong { color:#334155; }

  .signatures { display:grid; grid-template-columns:1fr 1fr; gap:60px; margin-top:34px; }
  .sig-line { border-top:1px solid #94a3b8; padding-top:6px; text-align:center; font-size:9px; color:#475569; }

  .doc-footer { margin-top:26px; padding-top:10px; border-top:1px solid #e2e8f0; text-align:center; font-size:8.5px; color:#94a3b8; }

  .no-print-bar { max-width:800px; margin:0 auto 12px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:#2563eb; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; font-family:Arial, sans-serif; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; font-family:Arial, sans-serif; }

  @media print {
    body { background:#fff; padding:0; }
    .sheet { border:none; box-shadow:none; padding:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 14mm 12mm; size: A4 portrait; }
  }
</style>
</head>
<body>

@php
  $total = (float) $cotizacion->total;
  $descuento = (float) $cotizacion->descuento;
  $ivaPct = (float) ($config['iva'] ?? 13);
  $base = $total > 0 ? round($total / (1 + ($ivaPct / 100)), 2) : 0;
  $iva = round($total - $base, 2);
  $estadoClase = 'st-' . $cotizacion->estado;
  $estadoTexto = $cotizacion->estado === 'cancelada' ? 'Anulada' : ucfirst($cotizacion->estado);
  $cfgColor = $config['color_primario'] ?? '#0ea5e9';
  $cfgSimbolo = $config['simbolo_moneda'] ?? '$';
  $cfgLogoPath = $config['logo_path'] ?? '';
  $cfgLogoTam = $config['logo_tamano'] ?? 'md';
  $cfgLogoMaxH = $cfgLogoTam === 'sm' ? '36px' : ($cfgLogoTam === 'lg' ? '64px' : '48px');
  $cfgEmail = $config['email_negocio'] ?? ($config['email'] ?? '');
@endphp

<div class="no-print-bar">
  <a href="{{ url()->previous() ?: route('cotizaciones.index') }}" class="btn-back">← Volver</a>
  <button onclick="window.print()" class="btn-print" style="background:{{ $cfgColor }}">Imprimir / Guardar PDF</button>
</div>

<div class="sheet" style="position:relative">
  @if(($config['pdf_marca_agua'] ?? '0') === '1' && ($cotizacion->estado ?? '') === 'cancelada')
    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;font-size:64px;font-weight:900;color:rgba(220,38,38,0.14);transform:rotate(-28deg);z-index:2">ANULADA</div>
  @endif
  {{-- Encabezado --}}
  <div class="doc-header" style="border-bottom-color:{{ $cfgColor }}">
    <div>
      <div class="brand-name" style="color:{{ $cfgColor }}">{{ $config['nombre_negocio'] ?? 'Apex Technology' }}</div>
      @if(!empty($config['razon_social']))<div style="font-size:10px;font-weight:700;color:#334155">{{ $config['razon_social'] }}</div>@endif
      <div class="brand-info">
        @if(!empty($config['giro']))<div><strong>Giro:</strong> {{ $config['giro'] }}</div>@endif
        @if(!empty($config['direccion']))<div><strong>Dirección:</strong> {{ $config['direccion'] }}</div>@endif
        @if(!empty($config['nit']) || !empty($config['nrc']))
          <div>
            @if(!empty($config['nit']))<strong>NIT:</strong> {{ $config['nit'] }}@endif
            @if(!empty($config['nit']) && !empty($config['nrc'])) &nbsp;|&nbsp; @endif
            @if(!empty($config['nrc']))<strong>NRC:</strong> {{ $config['nrc'] }}@endif
          </div>
        @endif
        @if(!empty($config['telefono']) || !empty($cfgEmail))
          <div>
            @if(!empty($config['telefono']))<strong>Tel.:</strong> {{ $config['telefono'] }}@endif
            @if(!empty($config['telefono']) && !empty($cfgEmail)) &nbsp;|&nbsp; @endif
            @if(!empty($cfgEmail))<strong>Correo:</strong> {{ $cfgEmail }}@endif
          </div>
        @endif
      </div>
    </div>
    <div class="doc-box">
      @if($cfgLogoPath && file_exists(public_path($cfgLogoPath)))
        <div style="margin-bottom:8px">
          <img src="{{ asset($cfgLogoPath) }}" alt="Logo" style="max-height:{{ $cfgLogoMaxH }};max-width:160px;object-fit:contain">
        </div>
      @endif
      <div class="doc-type" style="color:{{ $cfgColor }}">COTIZACIÓN</div>
      <div class="doc-code">{{ $cotizacion->codigo }}</div>
      <div class="doc-meta">
        <div><strong>Emisión:</strong> {{ $cotizacion->created_at->format('d/m/Y H:i') }}</div>
        <div><strong>Válida hasta:</strong> {{ $cotizacion->valida_hasta ? $cotizacion->valida_hasta->format('d/m/Y') : 'Sin vencimiento' }}</div>
      </div>
      <span class="status-pill {{ $estadoClase }}">{{ $estadoTexto }}</span>
    </div>
  </div>

  {{-- Cliente y vendedor --}}
  <div class="parties">
    <div class="party-box">
      <div class="party-title">Cliente</div>
      <div class="party-name">{{ $cotizacion->cliente->nombre ?? 'Cliente general' }}</div>
      @if($cotizacion->cliente)
        @if($cotizacion->cliente->nit)<div class="party-line"><strong>NIT:</strong> {{ $cotizacion->cliente->nit }}</div>@endif
        @if($cotizacion->cliente->nrc)<div class="party-line"><strong>NRC:</strong> {{ $cotizacion->cliente->nrc }}</div>@endif
        @if($cotizacion->cliente->direccion)<div class="party-line"><strong>Dirección:</strong> {{ $cotizacion->cliente->direccion }}</div>@endif
        @if($cotizacion->cliente->telefono)<div class="party-line"><strong>Teléfono:</strong> {{ $cotizacion->cliente->telefono }}</div>@endif
        @if($cotizacion->cliente->email)<div class="party-line"><strong>Correo:</strong> {{ $cotizacion->cliente->email }}</div>@endif
      @endif
    </div>
    <div class="party-box">
      <div class="party-title">Elaborada por</div>
      <div class="party-name">{{ $cotizacion->usuario->nombre ?? 'Sistema' }}</div>
      <div class="party-line">Documento no fiscal. Precios expresados en dólares (USD) con IVA incluido.</div>
      <div class="party-line" style="margin-top:6px"><strong>Ítems:</strong> {{ $cotizacion->items->count() }} · <strong>Cantidad total:</strong> {{ $cotizacion->items->sum('cantidad') }} uds</div>
    </div>
  </div>

  {{-- Items --}}
  <table class="items">
    <thead>
      <tr>
        <th style="width:26px">#</th>
        <th>Descripción</th>
        <th style="width:70px" class="text-center">Cant.</th>
        <th style="width:90px" class="text-right">Precio Unit.</th>
        <th style="width:95px" class="text-right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($cotizacion->items as $i => $item)
      <tr>
        <td class="text-center">{{ $i + 1 }}</td>
        <td>{{ $item->nombre_producto }}</td>
        <td class="text-center">{{ $item->cantidad }}</td>
        <td class="text-right">{{ $cfgSimbolo }}{{ number_format($item->precio_unitario, 2) }}</td>
        <td class="text-right">{{ $cfgSimbolo }}{{ number_format($item->subtotal, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{-- Totales --}}
  <div class="totals-wrap">
    <div class="totals">
      <div class="row"><span>Subtotal:</span><span>{{ $cfgSimbolo }}{{ number_format($cotizacion->subtotal, 2) }}</span></div>
      @if($descuento > 0)
      <div class="row"><span>Descuento:</span><span style="color:#c0392b">-{{ $cfgSimbolo }}{{ number_format($descuento, 2) }}</span></div>
      @endif
      <div class="row"><span>Base gravada (sin IVA):</span><span>{{ $cfgSimbolo }}{{ number_format($base, 2) }}</span></div>
      <div class="row"><span>IVA {{ $ivaPct }}% (incluido):</span><span>{{ $cfgSimbolo }}{{ number_format($iva, 2) }}</span></div>
      <div class="row total" style="border-top-color:{{ $cfgColor }}"><span>TOTAL:</span><span>{{ $cfgSimbolo }}{{ number_format($total, 2) }}</span></div>
    </div>
  </div>

  @if(($config['pdf_mostrar_bancos'] ?? '1') === '1' && (!empty($config['banco1_numero']) || !empty($config['banco2_numero'])))
    <div class="notes-box" style="border-left-color:{{ $cfgColor }};background:#f8fafc">
      <strong>Cuentas para transferencia:</strong><br>
      @if(!empty($config['banco1_numero']))
        {{ $config['banco1_nombre'] ?? 'Banco 1' }} ({{ $config['banco1_tipo'] ?? 'Corriente' }}): <strong>{{ $config['banco1_numero'] }}</strong><br>
      @endif
      @if(!empty($config['banco2_numero']))
        {{ $config['banco2_nombre'] ?? 'Banco 2' }} ({{ $config['banco2_tipo'] ?? 'Ahorros' }}): <strong>{{ $config['banco2_numero'] }}</strong>
      @endif
    </div>
  @endif

  @if($cotizacion->notas)
  <div class="notes-box">
    <strong>Notas / Observaciones:</strong><br>
    {{ $cotizacion->notas }}
  </div>
  @endif

  <div class="terms">
    <strong>Condiciones:</strong> Esta cotización es válida hasta la fecha indicada. Los precios pueden variar sin previo aviso después de su vencimiento.
    La conversión a venta está sujeta a disponibilidad de inventario y confirmación del cliente.
  </div>

  @php
    $cotOpId = $cotizacion->usuario_id ?? session('user_id') ?? 0;
    $cotOpMeta = json_decode((string) \App\Models\Configuracion::get('perfil_u' . $cotOpId . '_meta', '{}'), true) ?: [];
    $cotOpFirma = $cotOpMeta['firma_data'] ?? '';
    $cotOpDui = $cotOpMeta['dui'] ?? '';
  @endphp
  <div class="signatures" style="align-items:end">
    <div class="sig-line">Firma del Cliente</div>
    <div style="text-align:center">
      @if(!empty($cotOpFirma) && str_starts_with($cotOpFirma, 'data:image/'))
        <img src="{{ $cotOpFirma }}" alt="Firma vendedor" style="max-height:46px;max-width:170px;object-fit:contain;margin-bottom:4px">
      @endif
      <div class="sig-line">{{ $cotizacion->usuario->nombre ?? 'Vendedor' }} — Vendedor @if($cotOpDui) &middot; Doc: {{ $cotOpDui }} @endif</div>
    </div>
  </div>

  <div class="doc-footer">
    {{ $config['nombre_negocio'] ?? 'Apex Technology' }} &middot; {{ $config['pie_documento'] ?? ('Cotización generada por el sistema el ' . now()->format('d/m/Y H:i')) }}
  </div>
</div>

</body>
</html>
