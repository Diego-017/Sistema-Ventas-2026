<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Control de Vencimientos - {{ date('d/m/Y') }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:1100px; margin:0 auto; background:#fff; padding:24px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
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

  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:18px; font-size:9px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; }
  .table-pdf td { padding:5px 6px; border:1px solid #cbd5e1; vertical-align:middle; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-red   { background:#fee2e2; color:#b91c1c; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-green { background:#dcfce7; color:#15803d; }
  .badge-gray  { background:#f1f5f9; color:#64748b; }
  .badge-promo { background:#ede9fe; color:#6d28d9; }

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

@php
  $estadosPdf = [
    'vencido'    => ['VENCIDO',    'badge-red'],
    'por_vencer' => ['POR VENCER', 'badge-amber'],
    'vigente'    => ['VIGENTE',    'badge-green'],
    'sin_fecha'  => ['SIN FECHA',  'badge-gray'],
    'retirado'   => ['RETIRADO',   'badge-gray'],
  ];
@endphp

<div class="no-print-bar">
  <a href="{{ route('inventario.vencimientos', request()->query()) }}" class="btn-back">← Volver</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  <div class="pdf-header">
    <div>
      <div class="brand-title">{{ $config['nombre_negocio'] ?? 'DIGITALSPOS' }}</div>
      <div style="font-size:9.5px; color:#64748b">{{ $config['eslogan'] ?? 'Control y Auditoría de Stock' }}</div>
    </div>
    <div class="doc-title">
      <div>REPORTE DE INVENTARIO</div>
      <div class="doc-sub">CONTROL DE VENCIMIENTOS</div>
    </div>
  </div>

  <div class="meta-bar">
    <div><strong>Bodega:</strong> {{ request('bodega') ?: 'Todas las bodegas' }}</div>
    <div><strong>Fecha de Emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
    <div><strong>Responsable:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Lotes:</strong> {{ $lotes->count() }} listados</div>
    <div><strong>Rango por vencer:</strong> {{ $resumen['dias'] }} días</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Lotes Vencidos</div>
      <div class="resumen-val neg">{{ $resumen['vencidos'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Por Vencer</div>
      <div class="resumen-val">{{ $resumen['porVencer'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Vigentes</div>
      <div class="resumen-val pos">{{ $resumen['vigentes'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Valor en Riesgo</div>
      <div class="resumen-val">${{ number_format($resumen['valorRiesgo'], 2) }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th style="width:90px">Lote</th>
        <th>Producto</th>
        <th style="width:95px">Categoría</th>
        <th style="width:70px">Bodega</th>
        <th class="text-center" style="width:55px">Exist.</th>
        <th class="text-right" style="width:55px">Costo</th>
        <th class="text-right" style="width:65px">Valor</th>
        <th class="text-center" style="width:65px">Vence</th>
        <th class="text-center" style="width:70px">Días</th>
        <th class="text-center" style="width:70px">Estado</th>
        <th class="text-center" style="width:70px">Promoción</th>
      </tr>
    </thead>
    <tbody>
      @forelse($lotes as $l)
        @php
          $estado = $l->estado_vencimiento;
          [$texto, $clase] = $estadosPdf[$estado] ?? ['—', 'badge-gray'];
          $dias = $l->dias_restantes;
        @endphp
        <tr>
          <td style="font-family:monospace; font-weight:700">{{ $l->numero_lote }}</td>
          <td><strong>{{ $l->producto->nombre ?? 'N/A' }}</strong><br><span class="muted">{{ $l->producto->sku ?: '—' }}</span></td>
          <td>{{ $l->producto->categoria->nombre ?? '—' }}</td>
          <td>{{ $l->bodega ?: '—' }}</td>
          <td class="text-center"><strong>{{ $l->cantidad_actual }}</strong></td>
          <td class="text-right">${{ number_format((float) $l->costo_unitario, 2) }}</td>
          <td class="text-right"><strong>${{ number_format($l->valor_lote, 2) }}</strong></td>
          <td class="text-center">{{ $l->fecha_vencimiento ? $l->fecha_vencimiento->format('d/m/Y') : 'Sin fecha' }}</td>
          <td class="text-center">
            @if($dias === null) — @elseif($dias < 0) Vencido ({{ abs($dias) }} d) @else {{ $dias }} d @endif
          </td>
          <td class="text-center"><span class="badge {{ $clase }}">{{ $texto }}</span></td>
          <td class="text-center">
            @if($l->promocion_activa)
              <span class="badge badge-promo">-{{ rtrim(rtrim(number_format((float) $l->promocion_descuento, 2, '.', ''), '0'), '.') }}%</span>
            @else
              <span class="muted">—</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="11" class="text-center">Sin lotes para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569">
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Responsable de Almacén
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
