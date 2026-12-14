<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Hoja de Conteo de Inventario - {{ date('d/m/Y') }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:960px; margin:0 auto; background:#fff; padding:24px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
  .pdf-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom:2px solid #0f172a; padding-bottom:10px; }
  .brand-title { font-size:18px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.5px; }
  .doc-title { font-size:15px; font-weight:900; color:#0f172a; text-transform:uppercase; text-align:right; }
  .doc-sub { font-size:11px; font-weight:700; color:#0284c7; }

  .meta-bar { display:flex; flex-wrap:wrap; gap:6px 24px; margin-bottom:12px; font-size:10px; color:#475569; background:#f8fafc; padding:8px 12px; border:1px solid #cbd5e1; border-radius:4px; }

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
  .badge-ok   { background:#dcfce7; color:#15803d; }
  .badge-up   { background:#dcfce7; color:#15803d; }
  .badge-down { background:#fee2e2; color:#b91c1c; }
  .badge-pend { background:#f1f5f9; color:#94a3b8; }

  .no-print-bar { max-width:960px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:#0284c7; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; }

  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; border-radius:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 12mm 10mm; size: portrait; }
  }
</style>
</head>
<body>

<div class="no-print-bar">
  <a href="{{ route('inventario.hoja_conteo') }}" class="btn-back">← Volver</a>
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
      <div class="doc-sub">HOJA DE CONTEO FÍSICO</div>
    </div>
  </div>

  <div class="meta-bar">
    <div><strong>Bodega:</strong> {{ $bodega }}</div>
    <div><strong>Fecha de Emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
    <div><strong>Responsable:</strong> {{ $responsable }}</div>
    <div><strong>Productos:</strong> {{ $resumen['total'] }} ítems</div>
    <div><strong>Conteo:</strong> {{ $ciego ? 'CIEGO' : 'VISIBLE' }}</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Progreso</div>
      <div class="resumen-val">{{ $resumen['contados'] }} / {{ $resumen['total'] }} ({{ $resumen['progreso'] }}%)</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Cuadrados</div>
      <div class="resumen-val">{{ $resumen['cuadrados'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Diferencias</div>
      <div class="resumen-val">{{ $ciego ? '•••' : $resumen['diferencias'] }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Impacto Neto</div>
      <div class="resumen-val {{ $resumen['impacto'] < 0 ? 'neg' : ($resumen['impacto'] > 0 ? 'pos' : '') }}">
        {{ $ciego ? '•••' : (($resumen['impacto'] < 0 ? '-$' : '$') . number_format(abs($resumen['impacto']), 2)) }}
      </div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th class="text-center" style="width:28px">#</th>
        <th style="width:90px">Código / SKU</th>
        <th>Producto</th>
        <th style="width:85px">Categoría</th>
        <th class="text-center" style="width:55px">Unidad</th>
        <th class="text-right" style="width:60px">Costo</th>
        <th class="text-center" style="width:55px">Stock Sist.</th>
        <th class="text-center" style="width:55px">Conteo</th>
        <th class="text-center" style="width:80px">Diferencia</th>
        <th class="text-right" style="width:65px">Impacto</th>
        <th style="width:110px">Observaciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse($filas as $idx => $f)
        @php
          $p      = $f['producto'];
          $conteo = $f['conteo'];
          $diff   = $f['diff'];
        @endphp
        <tr>
          <td class="text-center">{{ $idx + 1 }}</td>
          <td style="font-family:monospace">{{ $p->sku ?? '—' }}</td>
          <td><strong>{{ $p->nombre }}</strong></td>
          <td>{{ $p->categoria->nombre ?? 'General' }}</td>
          <td class="text-center">{{ strtoupper($p->unidad ?? 'UNIDAD') }}</td>
          <td class="text-right">${{ number_format((float) $p->precio_compra, 2) }}</td>
          <td class="text-center"><strong>{{ $ciego ? '•••' : (int) $p->stock }}</strong></td>
          <td class="text-center">{{ $conteo === null ? '—' : (int) $conteo }}</td>
          <td class="text-center">
            @if($conteo === null)
              <span class="badge badge-pend">Pendiente</span>
            @elseif($ciego)
              <span class="badge badge-pend">Oculto</span>
            @elseif($diff === 0)
              <span class="badge badge-ok">Cuadrado</span>
            @elseif($diff > 0)
              <span class="badge badge-up">+{{ $diff }} Sobrante</span>
            @else
              <span class="badge badge-down">{{ $diff }} Faltante</span>
            @endif
          </td>
          <td class="text-right">
            @if($conteo === null || $ciego)
              <span class="muted">—</span>
            @elseif($diff > 0)
              <span class="pos">+${{ number_format($f['impacto'], 2) }}</span>
            @elseif($diff < 0)
              <span class="neg">-${{ number_format(abs($f['impacto']), 2) }}</span>
            @else
              <span class="muted">$0.00</span>
            @endif
          </td>
          <td>{{ $f['obs'] }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="11" class="text-center">Sin productos registrados en el inventario.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:40px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569">
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Responsable de Conteo Físico
      </div>
    </div>
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Auditor / Supervisor de Almacén
      </div>
    </div>
  </div>
</div>

</body>
</html>
