<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tabla de Márgenes - {{ date('d/m/Y') }}</title>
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
  .table-pdf th { background:#1e293b; color:#fff; padding:6px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; white-space:nowrap; }
  .table-pdf td { padding:5px 6px; border:1px solid #cbd5e1; vertical-align:middle; }
  .text-right { text-align:right; }
  .text-center { text-align:center; }
  .badge { display:inline-block; padding:2px 6px; border-radius:3px; font-size:8px; font-weight:800; white-space:nowrap; }
  .badge-red   { background:#fee2e2; color:#b91c1c; }
  .badge-amber { background:#fef3c7; color:#b45309; }
  .badge-green { background:#dcfce7; color:#15803d; }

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
    'sin_precio' => ['SIN PRECIO', 'badge-red'],
    'bajo_meta'  => ['MARGEN BAJO', 'badge-amber'],
    'rentable'   => ['RENTABLE', 'badge-green'],
  ];

  $filtroMeta = $filtros['estado'] === 'todos'
    ? 'Todos los estados'
    : ($estadosPdf[$filtros['estado']][0] ?? 'Todos');
@endphp

<div class="no-print-bar">
  <a href="{{ route('inventario.margenes', request()->query()) }}" class="btn-back">← Volver</a>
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
      <div class="doc-sub">TABLA DE MÁRGENES Y RENTABILIDAD</div>
    </div>
  </div>

  <div class="meta-bar">
    <div><strong>Fecha de Emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
    <div><strong>Responsable:</strong> {{ session('user.nombre', 'Administrador') }}</div>
    <div><strong>Meta mínima:</strong> {{ $filtros['meta'] }}%</div>
    <div><strong>Cálculo:</strong> {{ $filtros['neto'] ? 'Neto (sin IVA ' . rtrim(rtrim(number_format($ivaPorc, 2, '.', ''), '0'), '.') . '%)' : 'Bruto (con IVA)' }}</div>
    <div><strong>Estado:</strong> {{ $filtroMeta }}</div>
    <div><strong>Productos:</strong> {{ count($filas) }} listados</div>
  </div>

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Margen Ponderado</div>
      <div class="resumen-val {{ $resumen['ponderado'] < 0 ? 'neg' : 'pos' }}">{{ number_format($resumen['ponderado'], 1) }}%</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Capital Invertido</div>
      <div class="resumen-val">${{ number_format($resumen['capital'], 2) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Utilidad Potencial</div>
      <div class="resumen-val {{ $resumen['utilidad'] < 0 ? 'neg' : 'pos' }}">{{ $resumen['utilidad'] < 0 ? '-$' : '$' }}{{ number_format(abs($resumen['utilidad']), 2) }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Requieren Ajuste</div>
      <div class="resumen-val neg">{{ $resumen['requierenAjuste'] }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th>SKU / Producto</th>
        <th style="width:95px">Categoría</th>
        <th class="text-center" style="width:48px">Stock</th>
        <th class="text-right" style="width:58px">Compra</th>
        <th class="text-right" style="width:58px">PVP</th>
        <th class="text-right" style="width:62px">Venta Neta</th>
        <th class="text-right" style="width:62px">Margen $</th>
        <th class="text-right" style="width:52px">Margen %</th>
        <th class="text-right" style="width:70px">Utilidad</th>
        <th class="text-center" style="width:78px">Estado</th>
      </tr>
    </thead>
    <tbody>
      @forelse($filas as $f)
        @php
          $p = $f['producto'];
          [$texto, $clase] = $estadosPdf[$f['estado']] ?? ['—', 'badge-amber'];
        @endphp
        <tr>
          <td>
            <strong>{{ $p->nombre }}</strong><br>
            <span class="muted">
              {{ $p->sku ?: 'Sin SKU' }} · {{ (int) $p->exento === 1 ? 'Exento' : 'Gravado' }}
            </span>
          </td>
          <td>{{ $p->categoria->nombre ?? '—' }}</td>
          <td class="text-center"><strong>{{ (int) $p->stock }}</strong></td>
          <td class="text-right">${{ number_format($f['costo'], 2) }}</td>
          <td class="text-right">${{ number_format($f['pvp'], 2) }}</td>
          <td class="text-right">${{ number_format($f['venta_neta'], 2) }}</td>
          <td class="text-right {{ $f['margen'] < 0 ? 'neg' : 'pos' }}">
            <strong>{{ $f['margen'] < 0 ? '-$' : '+$' }}{{ number_format(abs($f['margen']), 2) }}</strong>
          </td>
          <td class="text-right {{ $f['margen_pct'] < 0 ? 'neg' : 'pos' }}"><strong>{{ number_format($f['margen_pct'], 1) }}%</strong></td>
          <td class="text-right {{ $f['utilidad'] < 0 ? 'neg' : 'pos' }}">
            <strong>{{ $f['utilidad'] < 0 ? '-$' : '+$' }}{{ number_format(abs($f['utilidad']), 2) }}</strong>
          </td>
          <td class="text-center"><span class="badge {{ $clase }}">{{ $texto }}</span></td>
        </tr>
      @empty
        <tr>
          <td colspan="10" class="text-center">Sin productos para los filtros seleccionados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569">
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Firma Responsable de Inventario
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
