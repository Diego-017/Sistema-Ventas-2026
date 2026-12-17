<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Estado de Cuenta - {{ $cliente->nombre }}</title>
@php
  $cfgColor = $config['color_primario'] ?? '#2563eb';
  $cfgSimb  = $config['simbolo_moneda'] ?? '$';
@endphp
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:980px; margin:0 auto; background:#fff; padding:24px 28px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
  .info-box { border:1px solid #cbd5e1; border-radius:5px; padding:10px 14px; background:#f8fafc; margin-bottom:14px; display:grid; grid-template-columns:1fr 1fr; gap:8px 18px; font-size:10px; }
  .resumen { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; margin-bottom:14px; }
  .resumen-box { border:1px solid #cbd5e1; border-radius:4px; padding:8px 10px; background:#fff; }
  .resumen-lbl { font-size:8px; font-weight:800; color:#64748b; text-transform:uppercase; }
  .resumen-val { font-size:14px; font-weight:900; color:#0f172a; margin-top:2px; }
  .sec-title { font-size:11px; font-weight:900; text-transform:uppercase; color:#0f172a; margin:14px 0 6px; letter-spacing:.3px; }
  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:14px; font-size:9.5px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px 8px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; text-align:left; }
  .table-pdf td { padding:5px 8px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tbody tr:nth-child(even) { background:#f8fafc; }
  .text-right { text-align:right !important; }
  .text-center { text-align:center !important; }
  .no-print-bar { max-width:980px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:{{ $cfgColor }}; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; }
  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; border-radius:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 12mm; size: portrait; }
  }
</style>
</head>
<body>

<div class="no-print-bar">
  <a href="{{ route('clientes.show', $cliente->id) }}" class="btn-back">&larr; Volver al Cliente</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Estado de Cuenta y Movimientos de Cliente',
    'titulo' => 'ESTADO DE CUENTA',
    'subtituloDoc' => strtoupper($cliente->nombre),
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="info-box">
    <div><strong>Cliente:</strong> {{ $cliente->nombre }} @if($cliente->nombre_comercial) ({{ $cliente->nombre_comercial }}) @endif</div>
    <div><strong>Condición:</strong> {{ $cliente->tipo === 'credito' ? 'Crédito (' . ((int)($cliente->dias_credito ?: 15)) . ' días)' : 'Contado' }}</div>
    <div><strong>DUI / NIT / NRC:</strong> {{ collect([$cliente->dui ? 'DUI: '.$cliente->dui : null, $cliente->nit ? 'NIT: '.$cliente->nit : null, $cliente->nrc ? 'NRC: '.$cliente->nrc : null])->filter()->implode(' · ') ?: '—' }}</div>
    <div><strong>Contacto:</strong> {{ collect([$cliente->telefono, $cliente->email])->filter()->implode(' · ') ?: '—' }}</div>
    <div style="grid-column:1 / -1"><strong>Dirección:</strong> {{ $cliente->direccion ?: '—' }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Total Comprado</div>
      <div class="resumen-val">{{ $cfgSimb }}{{ number_format($totalComprado, 2) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Saldo Pendiente (CxC)</div>
      <div class="resumen-val" style="color:#d97706">{{ $cfgSimb }}{{ number_format($saldoPendiente, 2) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Total Abonado</div>
      <div class="resumen-val" style="color:#16a34a">{{ $cfgSimb }}{{ number_format($totalAbonado, 2) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Límite / Cupo</div>
      <div class="resumen-val" style="color:#2563eb">{{ $cfgSimb }}{{ number_format(max(0, (float)$cliente->limite_credito - $saldoPendiente), 2) }}</div>
    </div>
  </div>

  @if($creditos->isNotEmpty())
    <div class="sec-title">Control de Créditos y Saldos</div>
    <table class="table-pdf">
      <thead>
        <tr>
          <th>Folio</th>
          <th>Emisión / Vence</th>
          <th class="text-right">Original</th>
          <th class="text-right">Abonado</th>
          <th class="text-right">Saldo</th>
          <th class="text-center">Estado</th>
        </tr>
      </thead>
      <tbody>
        @foreach($creditos as $cr)
          <tr>
            <td><strong>{{ $cr->venta->codigo ?? ('CRE-' . $cr->id) }}</strong></td>
            <td>{{ optional($cr->created_at)->format('d/m/Y') }} / Vence: {{ optional($cr->fecha_vencimiento)->format('d/m/Y') ?: '—' }}</td>
            <td class="text-right">{{ $cfgSimb }}{{ number_format((float) $cr->monto_total, 2) }}</td>
            <td class="text-right" style="color:#16a34a">{{ $cfgSimb }}{{ number_format((float) $cr->monto_pagado, 2) }}</td>
            <td class="text-right"><strong>{{ $cfgSimb }}{{ number_format((float) $cr->saldo, 2) }}</strong></td>
            <td class="text-center">{{ strtoupper($cr->estado) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif

  <div class="sec-title">Historial de Compras y Documentos</div>
  <table class="table-pdf">
    <thead>
      <tr>
        <th>Código / Folio</th>
        <th>Fecha</th>
        <th>Vendedor</th>
        <th>Artículos</th>
        <th>Pago</th>
        <th class="text-right">Total</th>
      </tr>
    </thead>
    <tbody>
      @forelse($ventas as $v)
        <tr>
          <td><strong>{{ $v->codigo }}</strong></td>
          <td>{{ optional($v->created_at)->format('d/m/Y H:i') }}</td>
          <td>{{ $v->usuario->nombre ?? 'Sistema' }}</td>
          <td>{{ $v->items->map(fn ($i) => $i->cantidad . 'x ' . $i->nombre_producto)->implode(', ') }}</td>
          <td>{{ ucfirst($v->metodo_pago ?? 'efectivo') }}</td>
          <td class="text-right"><strong>{{ $cfgSimb }}{{ number_format((float) $v->total, 2) }}</strong></td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center" style="padding:14px;color:#64748b">Sin compras registradas.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:34px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>@include('partials.pdf_op_sig', ['label' => 'Emitido por'])</div>
    <div><div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">Conformidad del Cliente</div></div>
  </div>

  @include('partials.pdf_footer')
</div>

</body>
</html>
