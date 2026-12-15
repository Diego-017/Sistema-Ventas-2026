<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Gestión Comercial - {{ $config['nombre_negocio'] ?? 'DigitalsPos' }}</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#eef2f7; padding:18px; color:#1e293b; font-size:9px; }
  .pdf-container { width:1080px; max-width:100%; margin:0 auto; background:#fff; padding:20px 24px; border-radius:6px; box-shadow:0 4px 16px rgba(0,0,0,.08); }

  .no-print { width:1080px; max-width:100%; margin:0 auto 10px; display:flex; justify-content:space-between; align-items:center; gap:10px; }
  .btn { border:1px solid #cbd5e1; background:#fff; color:#334155; padding:7px 14px; border-radius:6px; font-weight:800; font-size:11px; text-decoration:none; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }
  .btn-primary { background:#0284c7; border-color:#0284c7; color:#fff; }

  .pdf-header { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; border-bottom:2px solid #0f172a; padding-bottom:8px; margin-bottom:8px; }
  .brand-title { font-size:16px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.4px; }
  .brand-sub { font-size:7.5px; color:#64748b; font-weight:700; margin-top:2px; }
  .doc-box { text-align:right; }
  .doc-title { font-size:13px; font-weight:900; color:#0369a1; text-transform:uppercase; letter-spacing:.4px; }
  .doc-period { font-size:8px; color:#475569; font-weight:700; margin-top:2px; }
  .doc-code { font-size:7px; color:#94a3b8; font-weight:700; margin-top:2px; }

  .meta-bar { display:flex; flex-wrap:wrap; gap:4px 16px; background:#f8fafc; border:1px solid #cbd5e1; border-radius:4px; padding:5px 9px; margin-bottom:8px; font-size:7.6px; }
  .meta-bar b { color:#0f172a; }
  .meta-bar span { color:#475569; }

  .kpis { display:grid; grid-template-columns:repeat(5,1fr); gap:6px; margin-bottom:8px; }
  .kpi { border:1px solid #cbd5e1; border-radius:4px; padding:5px 8px; background:#fff; min-height:52px; }
  .kpi-head { font-size:6.4px; text-transform:uppercase; letter-spacing:.3px; color:#64748b; font-weight:900; }
  .kpi-value { font-size:13px; font-weight:900; color:#0f172a; margin-top:2px; line-height:1.1; }
  .kpi-sub { font-size:6.6px; color:#64748b; font-weight:700; margin-top:2px; }
  .kpi.blue { background:#f0f9ff; border-color:#bae6fd; }
  .kpi.green { background:#f0fdf4; border-color:#bbf7d0; }
  .kpi.amber { background:#fffbeb; border-color:#fde68a; }
  .kpi.red { background:#fff7f7; border-color:#fecaca; }

  .doc-grid { display:grid; grid-template-columns:1.65fr 1fr; gap:8px; margin-bottom:8px; align-items:stretch; }
  .doc-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px; align-items:stretch; }
  .doc-card { border:1px solid #cbd5e1; border-radius:4px; padding:7px 9px 8px; background:#fff; min-width:0; break-inside:avoid; }
  .doc-card-head { display:flex; justify-content:space-between; align-items:baseline; gap:8px; margin-bottom:4px; }
  .doc-card-title { font-size:8.6px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.25px; }
  .doc-card-sub { font-size:6.6px; color:#64748b; font-weight:700; }

  .legend { display:flex; gap:14px; align-items:center; margin-top:4px; font-size:6.6px; color:#475569; font-weight:700; }
  .legend .dot { display:inline-block; width:7px; height:7px; border-radius:99px; margin-right:4px; }
  .legend .push { margin-left:auto; color:#94a3b8; }

  .pagos-flex { display:flex; align-items:center; gap:8px; flex:1; }
  .pagos-list { flex:1; min-width:0; }
  .pago-row { display:grid; grid-template-columns:9px minmax(0,1fr) auto; gap:5px; align-items:center; padding:3px 0; border-bottom:1px dashed #e2e8f0; font-size:7px; }
  .pago-row:last-child { border-bottom:none; }
  .pago-dot { width:7px; height:7px; border-radius:99px; }
  .pago-name { color:#475569; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .pago-name small { color:#94a3b8; }
  .pago-amount { text-align:right; white-space:nowrap; }
  .pago-amount b { display:block; color:#0f172a; font-size:7.2px; }
  .pago-amount small { display:block; color:#94a3b8; font-size:6.2px; font-weight:700; }

  table { width:100%; border-collapse:collapse; }
  thead th { background:#1e293b; color:#e2e8f0; padding:4px 3px; font-size:6.3px; text-transform:uppercase; letter-spacing:.2px; font-weight:800; border:1px solid #334155; }
  tbody td { padding:0 3px; line-height:16px; border:1px solid #dbe2ea; font-size:6.9px; vertical-align:middle; }
  tbody tr:nth-child(even) td { background:#fbfdff; }
  tfoot td { padding:0 3px; line-height:16px; background:#f1f5f9; border:1px solid #cbd5e1; font-size:7px; font-weight:900; color:#0f172a; }
  .right { text-align:right; }
  .center { text-align:center; }
  .muted { color:#94a3b8; }
  .strong { font-weight:900; color:#0f172a; }
  .pos { color:#15803d; font-weight:900; }
  .neg { color:#b91c1c; font-weight:900; }
  .empty { text-align:center; padding:9px !important; color:#94a3b8; font-weight:700; }

  .doc-note { font-size:6.5px; color:#64748b; font-weight:600; line-height:1.45; margin:2px 0 8px; }
  .doc-note b { color:#334155; }

  table.detalle { table-layout:fixed; }
  table.detalle td { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  table.detalle tr.detalle-caption th { background:#f8fafc; color:#0f172a; font-size:7.4px; text-align:left; text-transform:uppercase; letter-spacing:.3px; border:1px solid #cbd5e1; border-bottom:none; padding:4px 5px; }
  table.detalle tr.detalle-caption .cap-right { float:right; color:#64748b; font-weight:700; text-transform:none; letter-spacing:0; font-size:6.8px; }
  table.detalle tr.total-row td { background:#f1f5f9; border:1px solid #cbd5e1; font-size:7px; font-weight:900; color:#0f172a; }

  .page-break { page-break-before:always; break-before:page; }
  .doc-mini-head { display:flex; justify-content:space-between; align-items:baseline; gap:10px; border-bottom:1px solid #cbd5e1; padding-bottom:4px; margin-bottom:7px; font-size:6.8px; color:#64748b; font-weight:700; }
  .doc-mini-head b { color:#0f172a; }
  .section-title { font-size:11px; font-weight:900; color:#0f172a; text-transform:uppercase; letter-spacing:.35px; }
  .section-sub { font-size:6.8px; color:#64748b; font-weight:700; margin:2px 0 6px; }

  .firmas { display:grid; grid-template-columns:repeat(3,1fr); gap:32px; margin-top:28px; text-align:center; font-size:7.4px; color:#475569; }
  .firmas .line { border-top:1px solid #94a3b8; padding-top:5px; margin:0 18px; }
  .doc-footer { display:flex; justify-content:space-between; gap:10px; border-top:1px solid #e2e8f0; margin-top:8px; padding-top:4px; font-size:6.2px; color:#94a3b8; font-weight:700; }

  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { width:100%; max-width:none; padding:0; box-shadow:none; border-radius:0; }
    .no-print { display:none !important; }
    .doc-card, .kpi, .firmas { break-inside:avoid; }
    .doc-card.split, .doc-card.split table { break-inside:auto; }
    tbody tr { break-inside:avoid; }
    thead { display:table-header-group; }
    .page-break { page-break-before:always; break-before:page; }
    @page { size:A4 landscape; margin:8mm; }
    body, .pdf-container { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  }
</style>
</head>
<body>

@php
  $fmt   = fn ($v) => number_format((float) $v, 2);
  $num   = fn ($v) => number_format((int) $v);
  $pct   = fn ($v) => number_format((float) $v, 1);
  $money = fn ($v) => '$' . number_format((float) $v, 2);
  $signed = fn ($v) => ($v < 0 ? '-$' : '+$') . number_format(abs((float) $v), 2);
  $compact = function ($v) {
      $v = (float) $v;
      if (abs($v) >= 1000) {
          return '$' . rtrim(rtrim(number_format($v / 1000, 1, '.', ''), '0'), '.') . 'k';
      }
      return '$' . number_format($v, 0);
  };
  $eje = function (float $max): array {
      $max = max(4.0, $max);
      $paso = $max / 4;
      $mag  = pow(10, floor(log10($paso)));
      $norm = $paso / $mag;
      if ($norm <= 1)      { $mult = 1; }
      elseif ($norm <= 2)  { $mult = 2; }
      elseif ($norm <= 2.5){ $mult = 2.5; }
      elseif ($norm <= 5)  { $mult = 5; }
      else                 { $mult = 10; }
      return [$mult * $mag * 4, $mult * $mag];
  };

  $brand    = $config['nombre_negocio'] ?? 'DIGITALSPOS';
  $moneda   = $config['moneda'] ?? 'USD';
  $totalUnidades = (int) $productos->sum('unidades');
  $varPositivo   = $variacionIngresos >= 0;
  $docCode       = 'RS-' . now()->format('Ymd-His');

  $totRes = [
      'ventas'   => $resumenMensual->sum('ventas'),
      'ingresos' => $resumenMensual->sum('ingresos'),
      'compras'  => $resumenMensual->sum('compras'),
      'balance'  => $resumenMensual->sum('balance'),
  ];

  // ── Geometría y escala tendencia ─────────────────────────────
  $tW = 600; $tH = 190; $tL = 42; $tR = 6; $tT = 8; $tB = 22;
  $tPlotW = $tW - $tL - $tR;
  $tPlotH = $tH - $tT - $tB;
  $tN     = max(1, count($chartIngresos));
  $tMax   = max(1.0, max($chartIngresos), max($chartUtilidad));
  [$tTop, $tStep] = $eje((float) $tMax);
  $tX = fn ($i) => $tL + ($tN <= 1 ? $tPlotW / 2 : ($i * $tPlotW / ($tN - 1)));
  $tY = fn ($v) => $tT + $tPlotH - (min((float) $v, $tTop) / $tTop) * $tPlotH;

  $ingPts = [];
  $utilPts = [];
  foreach ($chartIngresos as $i => $v) {
      $ingPts[] = round($tX($i), 1) . ',' . round($tY($v), 1);
  }
  foreach ($chartUtilidad as $i => $v) {
      $utilPts[] = round($tX($i), 1) . ',' . round($tY($v), 1);
  }
  $baseY   = $tT + $tPlotH;
  $areaD   = 'M ' . round($tX(0), 1) . ' ' . $baseY . ' L ' . implode(' L ', $ingPts) . ' L ' . round($tX($tN - 1), 1) . ' ' . $baseY . ' Z';
  $ingD    = 'M ' . implode(' L ', $ingPts);
  $utilD   = 'M ' . implode(' L ', $utilPts);
  $labelStep = max(1, (int) ceil($tN / 7));

  // ── Geometría y escala comparativa mensual ───────────────────
  $mW = 600; $mH = 175; $mL = 42; $mR = 6; $mT = 8; $mB = 20;
  $mPlotW = $mW - $mL - $mR;
  $mPlotH = $mH - $mT - $mB;
  $mCount = max(1, count($meses));
  $mMax   = max(1.0, max(array_column($meses, 'ingresos')), max(array_column($meses, 'compras')));
  [$mTop, $mStep] = $eje((float) $mMax);
  $mGroupW = $mPlotW / $mCount;
  $mBarW   = min(10.0, $mGroupW * 0.30);
  $mBaseY  = $mT + $mPlotH;
  $mY = fn ($v) => $mT + $mPlotH - (min((float) $v, $mTop) / $mTop) * $mPlotH;

  // ── Dona de métodos de pago ──────────────────────────────────
  $donutR    = 60;
  $donutCirc = 2 * M_PI * $donutR;
  $pagosTotal = (float) $metodos->sum('total');
@endphp

<div class="no-print">
  <a href="{{ route('reportes.index', request()->except('auto')) }}" class="btn">← Volver a Reportes</a>
  <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">

  {{-- ══════════ PÁGINA 1: RESUMEN EJECUTIVO ══════════ --}}
  <div class="pdf-header">
    <div>
      <div class="brand-title">{{ $brand }}</div>
      <div class="brand-sub">
        Sistema de inventario y ventas
        @if(!empty($config['direccion'])) · {{ $config['direccion'] }} @endif
        @if(!empty($config['telefono'])) · Tel. {{ $config['telefono'] }} @endif
        @if(!empty($config['email_negocio'])) · {{ $config['email_negocio'] }} @endif
      </div>
    </div>
    <div class="doc-box">
      <div class="doc-title">Reporte de Gestión Comercial</div>
      <div class="doc-period">PERÍODO: {{ $desde->format('d/m/Y') }} AL {{ $hasta->format('d/m/Y') }}</div>
      <div class="doc-code">Emitido: {{ now()->format('d/m/Y H:i') }} · Código: {{ $docCode }}</div>
    </div>
  </div>

  <div class="meta-bar">
    <span><b>PERÍODO:</b> {{ $periodoLabel }}</span>
    <span><b>BODEGA:</b> {{ $bodega === 'todas' ? 'Todas las bodegas' : $bodega }}</span>
    <span><b>MONEDA:</b> {{ $moneda }}</span>
    <span><b>TRANSACCIONES:</b> {{ $num($totalTransacciones) }}</span>
    <span><b>UNIDADES VENDIDAS:</b> {{ $num($totalUnidades) }}</span>
    <span><b>FLUJO NETO:</b> <span class="{{ $flujoNeto >= 0 ? 'pos' : 'neg' }}">{{ $signed($flujoNeto) }}</span></span>
  </div>

  <div class="kpis">
    <div class="kpi blue">
      <div class="kpi-head">Ingresos del Período</div>
      <div class="kpi-value">{{ $money($totalIngresos) }}</div>
      <div class="kpi-sub">
        <span class="{{ $varPositivo ? 'pos' : 'neg' }}">{{ $varPositivo ? '↑' : '↓' }} {{ $pct(abs($variacionIngresos)) }}%</span>
        vs período anterior
      </div>
    </div>
    <div class="kpi green">
      <div class="kpi-head">Utilidad Estimada</div>
      <div class="kpi-value">{{ $money($utilidadTotal) }}</div>
      <div class="kpi-sub"><span class="pos">{{ $pct($margen) }}%</span> de margen bruto</div>
    </div>
    <div class="kpi">
      <div class="kpi-head">Transacciones</div>
      <div class="kpi-value">{{ $num($totalTransacciones) }}</div>
      <div class="kpi-sub">{{ $num($totalUnidades) }} uds · Ticket prom. {{ $money($ticketPromedio) }}</div>
    </div>
    <div class="kpi amber">
      <div class="kpi-head">Inversión en Compras</div>
      <div class="kpi-value">{{ $money($totalCompras) }}</div>
      <div class="kpi-sub">Flujo neto: <span class="{{ $flujoNeto >= 0 ? 'pos' : 'neg' }}">{{ $signed($flujoNeto) }}</span></div>
    </div>
    <div class="kpi {{ $creditosPendientes > 0 ? 'red' : '' }}">
      <div class="kpi-head">Créditos Pendientes</div>
      <div class="kpi-value">{{ $money($creditosPendientes) }}</div>
      <div class="kpi-sub">{{ $num($cuentasActivas) }} {{ (int) $cuentasActivas === 1 ? 'cuenta activa' : 'cuentas activas' }}</div>
    </div>
  </div>

  <div class="doc-grid">
    <div class="doc-card">
      <div class="doc-card-head">
        <span class="doc-card-title">Tendencia de Ventas y Utilidad</span>
        <span class="doc-card-sub">{{ $desde->format('d/m') }} al {{ $hasta->format('d/m') }}</span>
      </div>
      <svg viewBox="0 0 {{ $tW }} {{ $tH }}" width="100%" role="img" aria-label="Tendencia de ingresos y utilidad">
        <defs>
          <linearGradient id="trendArea" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#0284c7" stop-opacity=".26" />
            <stop offset="100%" stop-color="#0284c7" stop-opacity=".02" />
          </linearGradient>
        </defs>
        @for ($g = 0; $g <= 4; $g++)
          @php $gv = $tTop / 4 * $g; $gy = $tY($gv); @endphp
          <line x1="{{ $tL }}" y1="{{ round($gy, 1) }}" x2="{{ $tW - $tR }}" y2="{{ round($gy, 1) }}" stroke="#e2e8f0" stroke-width="0.7" />
          <text x="{{ $tL - 4 }}" y="{{ round($gy + 2.3, 1) }}" text-anchor="end" font-size="6.1" fill="#94a3b8" font-weight="700">{{ $compact($gv) }}</text>
        @endfor
        <path d="{{ $areaD }}" fill="url(#trendArea)" stroke="none" />
        <path d="{{ $ingD }}" fill="none" stroke="#0284c7" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" />
        <path d="{{ $utilD }}" fill="none" stroke="#10b981" stroke-width="1.3" stroke-dasharray="4 3" stroke-linejoin="round" stroke-linecap="round" />
        @foreach($chartIngresos as $i => $v)
          @if($v > 0)
            <circle cx="{{ round($tX($i), 1) }}" cy="{{ round($tY($v), 1) }}" r="1.4" fill="#0284c7" />
          @endif
        @endforeach
        @for ($i = 0; $i < $tN; $i += $labelStep)
          <text x="{{ round($tX($i), 1) }}" y="{{ $tH - 6 }}" text-anchor="middle" font-size="5.9" fill="#94a3b8" font-weight="700">{{ $chartLabels[$i] }}</text>
        @endfor
        @if((($tN - 1) % $labelStep) !== 0)
          <text x="{{ round($tX($tN - 1), 1) }}" y="{{ $tH - 6 }}" text-anchor="middle" font-size="5.9" fill="#94a3b8" font-weight="700">{{ $chartLabels[$tN - 1] }}</text>
        @endif
      </svg>
      <div class="legend">
        <span><span class="dot" style="background:#0284c7"></span>Ingresos ($)</span>
        <span><span class="dot" style="background:#10b981"></span>Utilidad estimada ($)</span>
        <span class="push">{{ $num($diasActivos) }} {{ (int) $diasActivos === 1 ? 'día con actividad' : 'días con actividad' }}</span>
      </div>
    </div>

    <div class="doc-card" style="display:flex;flex-direction:column">
      <div class="doc-card-head">
        <span class="doc-card-title">Métodos de Pago</span>
        <span class="doc-card-sub">Distribución del período</span>
      </div>
      @if($metodos->count())
        <div class="pagos-flex">
          <svg viewBox="0 0 170 170" style="width:148px;height:148px;flex-shrink:0" role="img" aria-label="Distribución de métodos de pago">
            <circle cx="85" cy="85" r="{{ $donutR }}" fill="none" stroke="#eef2f7" stroke-width="22" />
            @php $acc = 0.0; @endphp
            @foreach($metodos as $m)
              @php
                $dash  = max(0.2, $donutCirc * ((float) $m['pct'] / 100) - 1.4);
                $resto = max(0.0, $donutCirc - $dash);
              @endphp
              <circle cx="85" cy="85" r="{{ $donutR }}" fill="none" stroke="{{ $m['color'] }}" stroke-width="22"
                      stroke-dasharray="{{ round($dash, 2) }} {{ round($resto, 2) }}"
                      stroke-dashoffset="{{ round(-$acc, 2) }}"
                      transform="rotate(-90 85 85)" />
              @php $acc += $donutCirc * ((float) $m['pct'] / 100); @endphp
            @endforeach
            <text x="85" y="78" text-anchor="middle" font-size="6.5" fill="#94a3b8" font-weight="900" letter-spacing=".5">TOTAL</text>
            <text x="85" y="94" text-anchor="middle" font-size="12" fill="#0f172a" font-weight="900">{{ $money($pagosTotal) }}</text>
          </svg>
          <div class="pagos-list">
            @foreach($metodos as $m)
              <div class="pago-row">
                <span class="pago-dot" style="background:{{ $m['color'] }}"></span>
                <span class="pago-name">{{ $m['label'] }} <small>({{ $m['cantidad'] }})</small></span>
                <span class="pago-amount">
                  <b>{{ $money($m['total']) }}</b>
                  <small>{{ $pct($m['pct']) }}%</small>
                </span>
              </div>
            @endforeach
          </div>
        </div>
      @else
        <div class="empty">Sin pagos registrados en el período.</div>
      @endif
    </div>
  </div>

  <div class="doc-grid">
    <div class="doc-card">
      <div class="doc-card-head">
        <span class="doc-card-title">Comparativa Mensual: Ventas vs Compras</span>
        <span class="doc-card-sub">Últimos 12 meses</span>
      </div>
      <svg viewBox="0 0 {{ $mW }} {{ $mH }}" width="100%" role="img" aria-label="Comparativa mensual de ventas y compras">
        @for ($g = 0; $g <= 4; $g++)
          @php $gv = $mTop / 4 * $g; $gy = $mY($gv); @endphp
          <line x1="{{ $mL }}" y1="{{ round($gy, 1) }}" x2="{{ $mW - $mR }}" y2="{{ round($gy, 1) }}" stroke="#e2e8f0" stroke-width="0.7" />
          <text x="{{ $mL - 4 }}" y="{{ round($gy + 2.3, 1) }}" text-anchor="end" font-size="6.1" fill="#94a3b8" font-weight="700">{{ $compact($gv) }}</text>
        @endfor
        @foreach($meses as $i => $mes)
          @php
            $gx = $mL + $i * $mGroupW;
            $cx = $gx + $mGroupW / 2;
            $yV = $mY($mes['ingresos']);
            $yC = $mY($mes['compras']);
          @endphp
          <rect x="{{ round($cx - $mBarW - 1, 1) }}" y="{{ round($yV, 1) }}" width="{{ round($mBarW, 1) }}"
                height="{{ round($mBaseY - $yV, 1) }}" fill="#10b981" rx="1" />
          <rect x="{{ round($cx + 1, 1) }}" y="{{ round($yC, 1) }}" width="{{ round($mBarW, 1) }}"
                height="{{ round($mBaseY - $yC, 1) }}" fill="#fb7185" rx="1" />
          <text x="{{ round($cx, 1) }}" y="{{ $mH - 5 }}" text-anchor="middle" font-size="5.9" fill="#94a3b8" font-weight="700">{{ $mes['label'] }}</text>
        @endforeach
      </svg>
      <div class="legend">
        <span><span class="dot" style="background:#10b981"></span>Ventas ($)</span>
        <span><span class="dot" style="background:#fb7185"></span>Compras ($)</span>
      </div>
    </div>

    <div class="doc-card">
      <div class="doc-card-head">
        <span class="doc-card-title">Resumen Mensual Auditado</span>
        <span class="doc-card-sub">Consolidado 6 meses</span>
      </div>
      <table>
        <thead>
          <tr>
            <th>Mes</th>
            <th class="right">Ventas</th>
            <th class="right">Ingresos</th>
            <th class="right">Compras</th>
            <th class="right">Balance</th>
          </tr>
        </thead>
        <tbody>
          @forelse($resumenMensual as $m)
            <tr>
              <td class="strong">{{ $m['label_largo'] }}</td>
              <td class="right">{{ $num($m['ventas']) }}</td>
              <td class="right">{{ $money($m['ingresos']) }}</td>
              <td class="right">{{ $money($m['compras']) }}</td>
              <td class="right"><span class="{{ $m['balance'] < 0 ? 'neg' : 'pos' }}">{{ $signed($m['balance']) }}</span></td>
            </tr>
          @empty
            <tr><td colspan="5" class="empty">Sin historial mensual.</td></tr>
          @endforelse
        </tbody>
        <tfoot>
          <tr>
            <td>Total {{ $resumenMensual->count() }} meses</td>
            <td class="right">{{ $num($totRes['ventas']) }}</td>
            <td class="right">{{ $money($totRes['ingresos']) }}</td>
            <td class="right">{{ $money($totRes['compras']) }}</td>
            <td class="right"><span class="{{ $totRes['balance'] < 0 ? 'neg' : 'pos' }}">{{ $signed($totRes['balance']) }}</span></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="doc-note">
    <b>Nota metodológica:</b> los ingresos corresponden al total facturado (incluye IVA) de ventas completadas. La utilidad estimada se calcula con el costo promedio ponderado de los lotes de la bodega seleccionada y, en su defecto, con el costo de compra del producto. Las compras consideran órdenes en estado completada. La bodega afecta el costo y el margen, no la facturación.
  </div>

  <div class="doc-footer">
    <span>Documento generado automáticamente por {{ $brand }} · {{ now()->format('d/m/Y H:i') }}</span>
    <span>Resumen ejecutivo</span>
  </div>

  {{-- ══════════ PÁGINA 2: DESGLOSE COMERCIAL ══════════ --}}
  <div class="page-break"></div>

  <div class="doc-mini-head">
    <span><b>{{ $brand }}</b> · Reporte de Gestión Comercial</span>
    <span>{{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · Desglose comercial</span>
  </div>

  <div class="section-title">Desglose Comercial del Período</div>
  <div class="section-sub">Productos, categorías y vendedores con mayor contribución a los ingresos del período.</div>

  <div class="doc-card" style="margin-bottom:8px">
    <div class="doc-card-head">
      <span class="doc-card-title">Top Productos por Ingresos</span>
      <span class="doc-card-sub">{{ $topProductos->count() }} {{ (int) $topProductos->count() === 1 ? 'producto' : 'productos' }} · Enlace de trazabilidad disponible en el sistema</span>
    </div>
    <table>
      <thead>
        <tr>
          <th style="width:22px">#</th>
          <th>Producto</th>
          <th>SKU</th>
          <th>Categoría</th>
          <th class="right">Unidades</th>
          <th class="right">Ingresos</th>
          <th class="right">Utilidad</th>
          <th class="right">Margen</th>
          <th class="right">% Período</th>
        </tr>
      </thead>
      <tbody>
        @forelse($topProductos as $i => $p)
          <tr>
            <td class="center muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
            <td class="strong">{{ $p['nombre'] }}</td>
            <td class="muted">{{ $p['sku'] ?: '—' }}</td>
            <td>{{ $p['categoria'] }}</td>
            <td class="right">{{ $num($p['unidades']) }}</td>
            <td class="right strong">{{ $money($p['ingresos']) }}</td>
            <td class="right {{ $p['utilidad'] < 0 ? 'neg' : 'pos' }}">{{ $money($p['utilidad']) }}</td>
            <td class="right">{{ $pct($p['margen']) }}%</td>
            <td class="right">{{ $pct($p['pct']) }}%</td>
          </tr>
        @empty
          <tr><td colspan="9" class="empty">Sin ventas registradas en el período.</td></tr>
        @endforelse
      </tbody>
      @if($topProductos->count())
        <tfoot>
          <tr>
            <td colspan="4">TOTAL DEL PERÍODO</td>
            <td class="right">{{ $num($totalUnidades) }}</td>
            <td class="right">{{ $money($ingresoNeto) }}</td>
            <td class="right">{{ $money($utilidadTotal) }}</td>
            <td class="right">{{ $pct($margen) }}%</td>
            <td class="right">100.0%</td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>

  <div class="doc-grid-2">
    <div class="doc-card">
      <div class="doc-card-head">
        <span class="doc-card-title">Rentabilidad por Categoría</span>
        <span class="doc-card-sub">{{ $categorias->count() }} {{ (int) $categorias->count() === 1 ? 'categoría' : 'categorías' }}</span>
      </div>
      <table>
        <thead>
          <tr>
            <th style="width:22px">#</th>
            <th>Categoría</th>
            <th class="right">Unds</th>
            <th class="right">Ingresos</th>
            <th class="right">Utilidad</th>
            <th class="right">Margen</th>
            <th class="right">%</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categorias as $i => $c)
            <tr>
              <td class="center muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
              <td class="strong">{{ $c['nombre'] }}</td>
              <td class="right">{{ $num($c['unidades']) }}</td>
              <td class="right">{{ $money($c['ingresos']) }}</td>
              <td class="right {{ $c['utilidad'] < 0 ? 'neg' : 'pos' }}">{{ $money($c['utilidad']) }}</td>
              <td class="right">{{ $pct($c['margen']) }}%</td>
              <td class="right">{{ $pct($c['pct']) }}%</td>
            </tr>
          @empty
            <tr><td colspan="7" class="empty">Sin categorías con ventas.</td></tr>
          @endforelse
        </tbody>
        @if($categorias->count())
          <tfoot>
            <tr>
              <td colspan="2">TOTAL</td>
              <td class="right">{{ $num($totalUnidades) }}</td>
              <td class="right">{{ $money($ingresoNeto) }}</td>
              <td class="right">{{ $money($utilidadTotal) }}</td>
              <td class="right">{{ $pct($margen) }}%</td>
              <td class="right">100.0%</td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>

    <div class="doc-card">
      <div class="doc-card-head">
        <span class="doc-card-title">Desempeño por Vendedor</span>
        <span class="doc-card-sub">{{ $vendedores->count() }} {{ (int) $vendedores->count() === 1 ? 'vendedor' : 'vendedores' }}</span>
      </div>
      <table>
        <thead>
          <tr>
            <th style="width:22px">#</th>
            <th>Vendedor</th>
            <th class="right">Ventas</th>
            <th class="right">Ingresos</th>
            <th class="right">Utilidad</th>
            <th class="right">Margen</th>
            <th class="right">%</th>
          </tr>
        </thead>
        <tbody>
          @forelse($vendedores as $i => $v)
            <tr>
              <td class="center muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
              <td class="strong">{{ $v['nombre'] }}</td>
              <td class="right">{{ $num($v['total_ventas']) }}</td>
              <td class="right">{{ $money($v['ingresos']) }}</td>
              <td class="right {{ $v['utilidad'] < 0 ? 'neg' : 'pos' }}">{{ $money($v['utilidad']) }}</td>
              <td class="right">{{ $pct($v['margen']) }}%</td>
              <td class="right">{{ $pct($v['pct']) }}%</td>
            </tr>
          @empty
            <tr><td colspan="7" class="empty">Sin ventas de vendedores.</td></tr>
          @endforelse
        </tbody>
        @if($vendedores->count())
          <tfoot>
            <tr>
              <td colspan="2">TOTAL</td>
              <td class="right">{{ $num($totalTransacciones) }}</td>
              <td class="right">{{ $money($ingresoNeto) }}</td>
              <td class="right">{{ $money($utilidadTotal) }}</td>
              <td class="right">{{ $pct($margen) }}%</td>
              <td class="right">100.0%</td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>

  <div class="doc-card split" style="margin-bottom:8px">
    <table class="detalle">
      <colgroup>
        <col style="width:26px">
        <col style="width:152px">
        <col style="width:108px">
        <col>
        <col style="width:158px">
        <col style="width:118px">
        <col style="width:92px">
      </colgroup>
      <thead>
        <tr class="detalle-caption">
          <th colspan="7">
            Detalle de ventas del período · {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }}
            <span class="cap-right">{{ $ventasDetalle->count() }} {{ (int) $ventasDetalle->count() === 1 ? 'transacción completada' : 'transacciones completadas' }} · Orden cronológico</span>
          </th>
        </tr>
        <tr>
          <th style="width:22px">#</th>
          <th>Código</th>
          <th>Fecha</th>
          <th>Cliente</th>
          <th>Vendedor</th>
          <th>Método de Pago</th>
          <th class="right">Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($ventasDetalle as $i => $v)
          <tr>
            <td class="center muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
            <td class="strong">{{ $v['codigo'] }}</td>
            <td>{{ $v['fecha']->format('d/m/Y H:i') }}</td>
            <td>{{ $v['cliente'] }}</td>
            <td>{{ $v['vendedor'] }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $v['metodo'])) }}</td>
            <td class="right strong">{{ $money($v['total']) }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="empty">Sin ventas registradas en el período.</td></tr>
        @endforelse
        @if($ventasDetalle->count())
          <tr class="total-row">
            <td colspan="6">TOTAL DEL PERÍODO</td>
            <td class="right">{{ $money($ventasDetalle->sum('total')) }}</td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>

  <div class="doc-note">
    <b>Trazabilidad:</b> el detalle de existencias y movimientos de cada producto puede consultarse en el módulo Kardex. Los enlaces directos a productos, categorías y vendedores están disponibles en la versión interactiva del reporte.
  </div>

  <div class="firmas">
    <div><div class="line">Elaborado por: {{ session('user.nombre', 'Administrador') }}</div></div>
    <div><div class="line">Revisado por: Auditoría Comercial</div></div>
    <div><div class="line">Autorizado por: Gerencia General</div></div>
  </div>

  <div class="doc-footer">
    <span>Reporte de Gestión Comercial · {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · {{ $bodega === 'todas' ? 'Todas las bodegas' : $bodega }}</span>
    <span>Documento generado automáticamente por {{ $brand }}</span>
  </div>

</div>

@if(request('auto'))
<script>
  window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 400);
  });
</script>
@endif

</body>
</html>
