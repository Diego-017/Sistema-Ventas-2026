@extends('layouts.main')
@section('title', (session('user.rol') ?? (is_array(session('user')) ? (session('user')['rol'] ?? '') : (session('user')->rol ?? ''))) === 'admin' ? 'Panel de Administración' : 'Panel de Ventas')

@section('content')
@php
  $esAdmin = (session('user.rol') ?? (is_array(session('user')) ? (session('user')['rol'] ?? '') : (session('user')->rol ?? ''))) === 'admin';
  $totalMetodos = (float) collect($metodosPago)->sum('total');
  $totalVtxMetodos = (int) collect($metodosPago)->sum('cantidad');
  $descuadresCount = $descuadresRecientes->count();
  $cajasMostrar = $cajasVivo
      ->sortBy(fn($c) => ($c->estado === 'abierta' ? 0 : 1) * 1000 + $c->id)
      ->take(2);

  // Estadísticas del gráfico de rendimiento
  $sparkVals = array_map('floatval', $chartVentas);
  $sparkMax  = max(1, $sparkVals ? max($sparkVals) : 0);
  $sparkN    = max(2, count($sparkVals));
  $sparkPts  = [];
  foreach ($sparkVals as $i => $val) {
      $x = round(($i / ($sparkN - 1)) * 96, 1);
      $y = round(30 - (($val / $sparkMax) * 24), 1);
      $sparkPts[] = $x . ',' . $y;
  }
  $sparkPoints     = implode(' ', $sparkPts);
  $sparkAreaPoints = '0,32 ' . $sparkPoints . ' 96,32';
  $sparkLastIdx    = count($sparkVals) - 1;
  $sparkLastX      = $sparkLastIdx >= 0 ? round(($sparkLastIdx / ($sparkN - 1)) * 96, 1) : 96;
  $sparkLastY      = $sparkLastIdx >= 0 ? round(30 - (($sparkVals[$sparkLastIdx] / $sparkMax) * 24), 1) : 30;

  $maxIdx = 0;
  $maxVal = -1;
  foreach ($chartVentas as $i => $v) {
      if ((float) $v > $maxVal) { $maxVal = (float) $v; $maxIdx = $i; }
  }
  $peakLabel       = $chartLabels[$maxIdx] ?? '';
  $totVentasChart  = array_sum(array_map('floatval', $chartVentas));
  $totComprasChart = array_sum(array_map('floatval', $chartCompras));
  $totMargenChart  = array_sum(array_map('floatval', $chartMargen));
  $activosVentas   = array_filter($chartVentas, fn($v) => (float) $v > 0);
  $activosCount    = count($activosVentas);
  $promedioActivo  = $activosCount > 0 ? array_sum($activosVentas) / $activosCount : 0;
  $sinDatosChart   = ($totVentasChart + $totComprasChart + $totMargenChart) <= 0;

  // Datos derivados para la capa visual optimizada
  $baseNetaKpi      = $ventasPeriodo > 0 ? ($ventasPeriodo / 1.13) : 0;
  $ratioMargen      = max(0, min(100, (float) $rentabilidadPct));
  $ratioCompras     = $ventasPeriodo > 0 ? min(100, round(($comprasPeriodo / $ventasPeriodo) * 100)) : 0;
  $totalUltimasVentas = (float) $ultimasVentas->sum('total');
  $maxIngresoTop    = max(1, (float) $topProductos->max('ingresos'));
  $maxClienteTotal  = max(1, (float) collect($topClientes)->max('total'));

  $pagoMeta = [
      'efectivo'      => ['icon' => 'fa-money-bill-wave',    'cls' => 'pago-efectivo',      'label' => 'Efectivo'],
      'tarjeta'       => ['icon' => 'fa-credit-card',        'cls' => 'pago-tarjeta',       'label' => 'Tarjeta'],
      'transferencia' => ['icon' => 'fa-building-columns',   'cls' => 'pago-transferencia', 'label' => 'Transferencia'],
      'credito'       => ['icon' => 'fa-file-invoice-dollar','cls' => 'pago-credito',       'label' => 'Crédito'],
  ];
  $iniciales = function ($nombre) {
      $nombre = trim((string) $nombre);
      if ($nombre === '') return 'PG';
      $partes = preg_split('/\s+/u', $nombre) ?: [];
      $ini = mb_substr($partes[0], 0, 1);
      if (count($partes) > 1) $ini .= mb_substr($partes[count($partes) - 1], 0, 1);
      return mb_strtoupper($ini);
  };
@endphp

<style>
/* ====== Panel de Administración ====== */
.dashboard-page {
  --d-border: #e2e8f0;
  --d-border-soft: #f1f5f9;
  --d-panel: #ffffff;
  --d-text: #0f172a;
  --d-muted: #64748b;
  --d-soft: #f8fafc;
  --d-blue: #2563eb;
  --d-rose: #e11d48;
  --d-emerald: #059669;
}
html.dark-mode .dashboard-page, body.dark-mode .dashboard-page {
  --d-border: #2c3244;
  --d-border-soft: #282d3c;
  --d-panel: #1a1e29;
  --d-text: #f1f5f9;
  --d-muted: #94a3b8;
  --d-soft: #202533;
  --d-blue: #60a5fa;
  --d-rose: #fb7185;
  --d-emerald: #34d399;
}

.dash-banner-caja {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
  padding: 12px 18px;
  border-radius: 10px;
  border: 1px solid #f59e0b;
  background: #fffbeb;
  color: #92400e;
  margin-bottom: 16px;
}
html.dark-mode .dash-banner-caja, body.dark-mode .dash-banner-caja {
  background: rgba(245, 158, 11, 0.12);
  border-color: rgba(245, 158, 11, 0.45);
  color: #fcd34d;
}

/* Encabezado */
.dash-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  flex-wrap: wrap;
  gap: 12px 18px;
  margin-bottom: 16px;
}
.dash-meta {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px;
  font-size: 0.75rem;
  color: var(--d-muted);
  margin-bottom: 5px;
}
.dash-meta-sep { opacity: .55; }
.dash-meta .is-open { color: #059669; font-weight: 700; }
.dash-meta .is-open i { font-size: 0.45rem; vertical-align: middle; margin-right: 2px; }
.dash-meta .is-closed { color: #d97706; font-weight: 700; }
.dash-meta .is-closed i { font-size: 0.45rem; vertical-align: middle; margin-right: 2px; }
html.dark-mode .dash-meta .is-open, body.dark-mode .dash-meta .is-open { color: #34d399; }
html.dark-mode .dash-meta .is-closed, body.dark-mode .dash-meta .is-closed { color: #fbbf24; }

.dash-title {
  font-size: 1.7rem;
  font-weight: 800;
  color: var(--d-text);
  letter-spacing: -.02em;
  margin: 0;
  line-height: 1.15;
}
.dash-head-actions {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px 14px;
}
.dash-period-group {
  display: inline-flex;
  align-items: center;
  gap: 16px;
}
.dash-period-btn {
  padding: 4px 0;
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--d-muted);
  text-decoration: none !important;
  border-bottom: 2px solid transparent;
  transition: .15s;
  white-space: nowrap;
}
.dash-period-btn:hover { color: var(--d-text); }
.dash-period-btn.active {
  color: var(--d-text);
  border-bottom-color: var(--d-blue);
}
.dash-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  font-weight: 700;
  color: #334155;
  text-decoration: none !important;
  white-space: nowrap;
  transition: .15s;
}
.dash-link:hover { color: #0f172a; }
html.dark-mode .dash-link, body.dark-mode .dash-link { color: #cbd5e1; }
html.dark-mode .dash-link:hover, body.dark-mode .dash-link:hover { color: #ffffff; }

.dash-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  height: 34px;
  padding: 0 14px;
  border-radius: 8px;
  border: none;
  font-size: 0.8rem;
  font-weight: 700;
  text-decoration: none !important;
  white-space: nowrap;
  cursor: pointer;
  transition: .15s;
}
.dash-pill .kbd { opacity: .8; font-size: 0.72rem; font-weight: 800; }
.dash-pill-primary { background: #2563eb; color: #ffffff !important; }
.dash-pill-primary:hover { background: #1d4ed8; color: #ffffff !important; }
.dash-pill-soft {
  background: #dbeafe;
  color: #1d4ed8 !important;
  border: 1px solid #bfdbfe;
}
.dash-pill-soft:hover { background: #bfdbfe; color: #1e40af !important; }
html.dark-mode .dash-pill-soft, body.dark-mode .dash-pill-soft {
  background: rgba(37, 99, 235, 0.18);
  color: #93c5fd !important;
  border-color: rgba(59, 130, 246, 0.3);
}
html.dark-mode .dash-pill-soft:hover, body.dark-mode .dash-pill-soft:hover { background: rgba(37, 99, 235, 0.3); }
.dash-pill-dark {
  height: 30px;
  padding: 0 13px;
  border-radius: 999px;
  background: #0f172a;
  color: #ffffff !important;
  font-size: 0.76rem;
  font-weight: 800;
}
.dash-pill-dark:hover { background: #1e293b; color: #ffffff !important; }

/* KPIs */
.dash-kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 0;
  margin-bottom: 16px;
  background: var(--d-panel);
  border: 1px solid var(--d-border);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.dash-kpi-card {
  position: relative;
  background: transparent;
  border: none;
  border-right: 1px solid var(--d-border);
  border-radius: 0;
  padding: 14px 20px 13px;
  display: flex;
  flex-direction: column;
  box-shadow: none;
  min-width: 0;
  transition: background .18s;
}
.dash-kpi-card:hover { background: var(--d-soft); }
.dash-kpi-card.is-alert { background: linear-gradient(180deg, rgba(244, 63, 94, .05), transparent 68%); }
.dash-kpi-card:last-child { border-right: none; }
.dash-kpi-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  font-size: 0.78rem;
  color: var(--d-muted);
  font-weight: 700;
  margin-bottom: 7px;
}
.dash-kpi-top a.kpi-review {
  color: var(--d-blue) !important;
  text-decoration: none !important;
  font-weight: 800;
  font-size: 0.72rem;
  white-space: nowrap;
}
.dash-kpi-top a.kpi-review:hover { text-decoration: underline !important; }
.dash-kpi-label {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  min-width: 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.kpi-ico {
  width: 24px;
  height: 24px;
  border-radius: 7px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.68rem;
  flex: 0 0 auto;
}
.kpi-ico-blue    { background: rgba(37, 99, 235, .10); color: #2563eb; }
.kpi-ico-emerald { background: rgba(16, 185, 129, .12); color: #059669; }
.kpi-ico-violet  { background: rgba(99, 102, 241, .12); color: #4f46e5; }
.kpi-ico-rose    { background: rgba(244, 63, 94, .12); color: #e11d48; }
.kpi-delta {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 7px;
  border-radius: 999px;
  font-size: 0.68rem;
  font-weight: 800;
  white-space: nowrap;
  font-variant-numeric: tabular-nums;
}
.kpi-delta.is-up   { background: rgba(16, 185, 129, .12); color: #059669; }
.kpi-delta.is-down { background: rgba(244, 63, 94, .12); color: #e11d48; }
.kpi-chip {
  font-size: 0.68rem;
  font-weight: 800;
  padding: 2px 8px;
  border-radius: 999px;
  white-space: nowrap;
  font-variant-numeric: tabular-nums;
}
.kpi-chip-blue    { background: rgba(37, 99, 235, .10); color: #2563eb; }
.kpi-chip-emerald { background: rgba(16, 185, 129, .12); color: #059669; }
.kpi-chip-violet  { background: rgba(99, 102, 241, .12); color: #4f46e5; }
.dash-kpi-val {
  font-size: 1.62rem;
  font-weight: 800;
  color: var(--d-text);
  line-height: 1.15;
  letter-spacing: -.02em;
  margin-bottom: 6px;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}
.dash-kpi-bar {
  height: 5px;
  border-radius: 999px;
  background: rgba(148, 163, 184, .2);
  overflow: hidden;
  margin: 2px 0 4px;
}
.dash-kpi-bar > span { display: block; height: 100%; border-radius: 999px; }
.dash-kpi-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 4px 8px;
  flex-wrap: wrap;
  font-size: 0.72rem;
  color: var(--d-muted);
  margin-top: auto;
  padding-top: 5px;
}
.dash-kpi-foot strong { color: var(--d-text); font-weight: 800; }
.kpi-alerts {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  margin-top: auto;
  padding-top: 4px;
}
.alert-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 7px;
  border-radius: 6px;
  border: 1px solid var(--d-border);
  background: var(--d-soft);
  color: var(--d-muted);
  font-size: 0.66rem;
  font-weight: 700;
  white-space: nowrap;
}
.alert-pill i { font-size: 0.58rem; }
.alert-pill.is-bad  { background: rgba(244, 63, 94, .08);  border-color: rgba(244, 63, 94, .22);  color: #e11d48; }
.alert-pill.is-warn { background: rgba(245, 158, 11, .10); border-color: rgba(245, 158, 11, .28); color: #b45309; }
.alert-pill.is-ok   { background: rgba(16, 185, 129, .08); border-color: rgba(16, 185, 129, .22); color: #059669; }
.dash-kpi-spark {
  position: absolute;
  right: 18px;
  top: 44px;
  width: 78px;
  height: 28px;
  pointer-events: none;
}
.dash-kpi-spark polyline { fill: none; stroke: #2563eb; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.spark-dot { fill: #2563eb; }

html.dark-mode .kpi-ico-blue, body.dark-mode .kpi-ico-blue { background: rgba(96, 165, 250, .16); color: #93c5fd; }
html.dark-mode .kpi-ico-emerald, body.dark-mode .kpi-ico-emerald { background: rgba(52, 211, 153, .15); color: #6ee7b7; }
html.dark-mode .kpi-ico-violet, body.dark-mode .kpi-ico-violet { background: rgba(129, 140, 248, .16); color: #a5b4fc; }
html.dark-mode .kpi-ico-rose, body.dark-mode .kpi-ico-rose { background: rgba(251, 113, 133, .16); color: #fda4af; }
html.dark-mode .kpi-delta.is-up, body.dark-mode .kpi-delta.is-up { background: rgba(52, 211, 153, .15); color: #34d399; }
html.dark-mode .kpi-delta.is-down, body.dark-mode .kpi-delta.is-down { background: rgba(251, 113, 133, .15); color: #fb7185; }
html.dark-mode .kpi-chip-blue, body.dark-mode .kpi-chip-blue { background: rgba(96, 165, 250, .15); color: #93c5fd; }
html.dark-mode .kpi-chip-emerald, body.dark-mode .kpi-chip-emerald { background: rgba(52, 211, 153, .15); color: #34d399; }
html.dark-mode .kpi-chip-violet, body.dark-mode .kpi-chip-violet { background: rgba(129, 140, 248, .16); color: #a5b4fc; }
html.dark-mode .alert-pill.is-bad, body.dark-mode .alert-pill.is-bad { background: rgba(251, 113, 133, .10); border-color: rgba(251, 113, 133, .26); color: #fb7185; }
html.dark-mode .alert-pill.is-warn, body.dark-mode .alert-pill.is-warn { background: rgba(251, 191, 36, .10); border-color: rgba(251, 191, 36, .26); color: #fcd34d; }
html.dark-mode .alert-pill.is-ok, body.dark-mode .alert-pill.is-ok { background: rgba(52, 211, 153, .10); border-color: rgba(52, 211, 153, .24); color: #34d399; }
html.dark-mode .dash-kpi-card.is-alert, body.dark-mode .dash-kpi-card.is-alert { background: linear-gradient(180deg, rgba(251, 113, 133, .07), transparent 68%); }
html.dark-mode .dash-kpi-spark polyline, body.dark-mode .dash-kpi-spark polyline { stroke: #60a5fa; }
html.dark-mode .spark-dot, body.dark-mode .spark-dot { fill: #60a5fa; }

@media (max-width: 1100px) {
  .dash-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .dash-kpi-card:nth-child(2) { border-right: none; }
  .dash-kpi-card:nth-child(1), .dash-kpi-card:nth-child(2) { border-bottom: 1px solid var(--d-border); }
}
@media (max-width: 640px) {
  .dash-kpi-grid { grid-template-columns: 1fr; }
  .dash-kpi-card { border-right: none; border-bottom: 1px solid var(--d-border); }
  .dash-kpi-card:last-child { border-bottom: none; }
  .dash-kpi-spark { top: 42px; right: 16px; }
}

/* Grids de paneles */
.dash-main-grid,
.dash-second-grid {
  display: grid;
  grid-template-columns: 1.65fr 1fr;
  gap: 16px;
  margin-bottom: 16px;
  align-items: stretch;
}
.dash-main-grid > *,
.dash-second-grid > * { min-width: 0; }
@media (max-width: 1024px) {
  .dash-main-grid, .dash-second-grid { grid-template-columns: 1fr; }
}

.dash-panel {
  background: var(--d-panel);
  border: 1px solid var(--d-border);
  border-radius: 12px;
  padding: 18px;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.dash-panel-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 10px;
}
.dash-panel-title {
  font-size: 0.98rem;
  font-weight: 800;
  color: var(--d-text);
  margin: 0;
}
.dash-panel-sub {
  font-size: 0.76rem;
  color: var(--d-muted);
  margin-top: 2px;
}

/* Tabs subrayados */
.dash-underline-tabs {
  display: flex;
  align-items: center;
  gap: 18px;
  flex-wrap: wrap;
}
.dash-utab {
  position: relative;
  border: none;
  background: transparent;
  padding: 6px 0 9px;
  font-size: 0.84rem;
  font-weight: 800;
  color: var(--d-muted);
  cursor: pointer;
  white-space: nowrap;
  transition: color .15s;
}
.dash-utab:hover { color: var(--d-text); }
.dash-utab.active { color: var(--d-text); }
.dash-utab.active::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: -1px;
  height: 2px;
  border-radius: 2px;
  background: var(--d-blue);
}
.dash-alert-count { color: #ef4444; font-weight: 800; }

/* Rendimiento financiero */
.dash-chart-panel { display: flex; flex-direction: column; }
.dash-chart-toolbar {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  justify-content: flex-end;
}
.dash-mini-link {
  font-size: 0.78rem;
  font-weight: 700;
  color: var(--d-blue) !important;
  text-decoration: none !important;
  white-space: nowrap;
}
.dash-mini-link:hover { text-decoration: underline !important; }
.chart-stats {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 8px;
  margin-bottom: 10px;
}
.chart-stat {
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 8px 10px;
  border-radius: 10px;
  border: 1px solid var(--d-border);
  background: var(--d-soft);
  min-width: 0;
}
.chart-stat .cs-ico {
  width: 28px;
  height: 28px;
  border-radius: 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.72rem;
  flex: 0 0 auto;
}
.chart-stat .cs-txt { display: flex; flex-direction: column; min-width: 0; line-height: 1.25; }
.chart-stat .cs-lbl {
  font-size: 0.64rem;
  font-weight: 700;
  color: var(--d-muted);
  text-transform: uppercase;
  letter-spacing: .04em;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.chart-stat strong {
  font-size: 0.92rem;
  font-weight: 800;
  color: var(--d-text);
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.chart-stat.cs-blue .cs-ico    { background: rgba(37, 99, 235, .12); color: #2563eb; }
.chart-stat.cs-slate .cs-ico   { background: rgba(100, 116, 139, .14); color: #475569; }
.chart-stat.cs-emerald .cs-ico { background: rgba(16, 185, 129, .12); color: #059669; }
html.dark-mode .chart-stat.cs-blue .cs-ico, body.dark-mode .chart-stat.cs-blue .cs-ico { background: rgba(96, 165, 250, .16); color: #93c5fd; }
html.dark-mode .chart-stat.cs-slate .cs-ico, body.dark-mode .chart-stat.cs-slate .cs-ico { background: rgba(148, 163, 184, .18); color: #cbd5e1; }
html.dark-mode .chart-stat.cs-emerald .cs-ico, body.dark-mode .chart-stat.cs-emerald .cs-ico { background: rgba(52, 211, 153, .15); color: #6ee7b7; }

.dash-chart-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px 12px;
  font-size: 0.72rem;
  color: var(--d-muted);
  margin-bottom: 6px;
}
.dash-chart-meta strong { color: var(--d-text); }
.dash-chart-legend {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px 12px;
}
.dash-chart-legend strong { color: var(--d-text); }
.dash-dot {
  display: inline-block;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  margin-right: 4px;
  vertical-align: middle;
  flex: 0 0 auto;
}
.dash-chart-box {
  position: relative;
  height: 220px;
  width: 100%;
}
.chart-empty {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 3px;
  text-align: center;
  padding: 12px;
  background: var(--d-panel);
  border-radius: 8px;
}
.chart-empty-ico {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 1.5px dashed var(--d-border);
  color: var(--d-muted);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
  margin-bottom: 6px;
}
.chart-empty strong { font-size: 0.86rem; font-weight: 800; color: var(--d-text); }
.chart-empty span:last-child { font-size: 0.72rem; color: var(--d-muted); max-width: 280px; }
.dash-chart-foot {
  margin-top: 8px;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 4px 10px;
  font-size: 0.7rem;
  color: #94a3b8;
}
@media (max-width: 600px) {
  .dash-chart-box { height: 200px; }
}
@media (max-width: 520px) {
  .chart-stat { padding: 7px 8px; gap: 4px; }
  .chart-stat .cs-ico { display: none; }
  .chart-stat .cs-lbl { font-size: 0.6rem; }
  .chart-stat strong { font-size: 0.84rem; }
}

/* Columna lateral: Cajas + Mix de pago */
.dash-side-panel { padding: 0; display: flex; flex-direction: column; }
.dash-side-section { padding: 16px 18px; }
.dash-side-section + .dash-side-section { border-top: 1px solid var(--d-border); }
.dash-cajas-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}
@media (max-width: 520px) { .dash-cajas-grid { grid-template-columns: 1fr; } }
.caja-card {
  display: flex;
  flex-direction: column;
  gap: 5px;
  padding: 11px 12px;
  border-radius: 10px;
  border: 1px solid var(--d-border);
  background: var(--d-soft);
  min-width: 0;
  transition: border-color .15s, box-shadow .15s;
}
.caja-card:hover { border-color: #cbd5e1; box-shadow: 0 2px 8px rgba(15, 23, 42, .06); }
html.dark-mode .caja-card:hover, body.dark-mode .caja-card:hover { border-color: #3a4257; }
.caja-card.is-open {
  border-color: rgba(16, 185, 129, .35);
  background: linear-gradient(180deg, rgba(16, 185, 129, .08), rgba(16, 185, 129, .02));
}
.caja-card.is-danger {
  border-color: rgba(244, 63, 94, .35);
  background: linear-gradient(180deg, rgba(244, 63, 94, .08), rgba(244, 63, 94, .02));
}
.caja-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
  min-width: 0;
}
.caja-live-title {
  font-weight: 800;
  font-size: 0.84rem;
  color: var(--d-text);
  line-height: 1.2;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  min-width: 0;
}
.caja-pill-open {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 1px 8px;
  border-radius: 999px;
  background: rgba(16, 185, 129, 0.14);
  color: #059669;
  font-size: 0.64rem;
  font-weight: 800;
  white-space: nowrap;
  flex: 0 0 auto;
}
.caja-pill-open .pulse-dot { width: 6px; height: 6px; background: #10b981; box-shadow: 0 0 6px #10b981; }
html.dark-mode .caja-pill-open, body.dark-mode .caja-pill-open { color: #34d399; background: rgba(16, 185, 129, 0.18); }
.caja-pill-closed {
  display: inline-flex;
  align-items: center;
  padding: 1px 8px;
  border-radius: 999px;
  background: rgba(100, 116, 139, 0.12);
  color: #64748b;
  font-size: 0.64rem;
  font-weight: 700;
  white-space: nowrap;
  flex: 0 0 auto;
}
.caja-descuadre {
  color: #e11d48;
  font-size: 0.76rem;
  font-weight: 800;
  white-space: nowrap;
  flex: 0 0 auto;
  font-variant-numeric: tabular-nums;
}
html.dark-mode .caja-descuadre, body.dark-mode .caja-descuadre { color: #fb7185; }
.caja-live-meta {
  font-size: 0.68rem;
  color: var(--d-muted);
  line-height: 1.35;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.caja-live-meta i { font-size: 0.62rem; margin-right: 3px; opacity: .8; }
.caja-card-foot {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-top: 3px;
  padding-top: 7px;
  border-top: 1px dashed var(--d-border);
  min-height: 26px;
}
.caja-balance {
  font-size: 0.66rem;
  color: var(--d-muted);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  min-width: 0;
}
.caja-balance strong { color: var(--d-text); font-weight: 800; font-size: 0.74rem; font-variant-numeric: tabular-nums; }
.caja-alert-note {
  font-size: 0.66rem;
  font-weight: 700;
  color: #e11d48;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  min-width: 0;
}
.caja-alert-note i { font-size: 0.58rem; margin-right: 3px; }
html.dark-mode .caja-alert-note, body.dark-mode .caja-alert-note { color: #fb7185; }
.caja-card-foot a {
  flex: 0 0 auto;
  font-size: 0.72rem;
  font-weight: 800;
  color: var(--d-blue) !important;
  text-decoration: none !important;
  white-space: nowrap;
}
.caja-card-foot a.is-danger { color: #e11d48 !important; }
html.dark-mode .caja-card-foot a.is-danger, body.dark-mode .caja-card-foot a.is-danger { color: #fb7185 !important; }
.caja-card-foot a:hover { text-decoration: underline !important; }

.mix-total-chip {
  font-size: 0.68rem;
  font-weight: 800;
  color: var(--d-text);
  background: var(--d-soft);
  border: 1px solid var(--d-border);
  padding: 2px 9px;
  border-radius: 999px;
  white-space: nowrap;
  font-variant-numeric: tabular-nums;
}
.mix-bar {
  display: flex;
  height: 10px;
  border-radius: 999px;
  background: var(--d-border);
  overflow: hidden;
  margin-bottom: 11px;
}
.mix-seg { height: 100%; display: block; }
.seg-efectivo      { background: #2563eb; }
.seg-tarjeta       { background: #6366f1; }
.seg-transferencia { background: #10b981; }
.seg-credito       { background: #f59e0b; }
.mix-row {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 48px 40px 92px;
  align-items: center;
  gap: 6px;
  padding: 5px 0;
  font-size: 0.8rem;
  color: var(--d-text);
}
.mix-lbl {
  display: flex;
  align-items: center;
  gap: 3px;
  font-weight: 600;
  min-width: 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.mix-count { text-align: right; color: var(--d-muted); font-size: 0.68rem; white-space: nowrap; font-variant-numeric: tabular-nums; }
.mix-pct { text-align: right; color: var(--d-muted); font-size: 0.74rem; font-variant-numeric: tabular-nums; }
.mix-amt { text-align: right; font-weight: 800; font-size: 0.8rem; white-space: nowrap; font-variant-numeric: tabular-nums; }
.mix-summary {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
  padding-top: 9px;
  border-top: 1px dashed var(--d-border);
  font-size: 0.72rem;
  color: var(--d-muted);
}
.mix-summary strong { color: var(--d-text); font-weight: 800; font-size: 0.8rem; font-variant-numeric: tabular-nums; }

/* Paneles inferiores */
.dash-bottom-panel,
.dash-stock-panel { padding: 0; overflow: hidden; display: flex; flex-direction: column; }
.dash-bottom-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 8px 12px;
  padding: 8px 18px 0;
  border-bottom: 1px solid var(--d-border);
}
.dash-bottom-tools {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px 14px;
  padding-bottom: 7px;
}
.dash-search {
  display: flex;
  align-items: center;
  gap: 6px;
  border-bottom: 1px solid var(--d-border);
  padding: 2px 2px 4px;
  min-width: 150px;
}
.dash-search i { color: var(--d-muted); font-size: 0.75rem; }
.dash-search input {
  border: none;
  outline: none;
  background: transparent;
  font-size: 0.78rem;
  color: var(--d-text);
  width: 170px;
  max-width: 100%;
  padding: 0;
  min-width: 0;
}
.dash-search input::placeholder { color: var(--d-muted); opacity: .8; }
.dash-select {
  border: none;
  border-bottom: 1px solid var(--d-border);
  background: transparent;
  font-size: 0.76rem;
  font-weight: 700;
  color: var(--d-muted);
  padding: 4px 2px;
  cursor: pointer;
  max-width: 100%;
}
html.dark-mode .dash-select, body.dark-mode .dash-select { background-color: transparent; color: var(--d-muted); }
html.dark-mode .dash-select option, body.dark-mode .dash-select option { background: #1a1e29; color: #f1f5f9; }
.dash-icon-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--d-muted) !important;
  font-size: 0.8rem;
  text-decoration: none !important;
  padding: 0;
  width: 28px;
  height: 28px;
  border-radius: 7px;
  border: 1px solid transparent;
  background: transparent;
  cursor: pointer;
  transition: background .15s, color .15s, border-color .15s;
}
.dash-icon-btn:hover {
  color: var(--d-text) !important;
  background: var(--d-soft);
  border-color: var(--d-border);
}

.dash-table-wrap { overflow-x: auto; }
.dash-table { width: 100%; border-collapse: collapse; margin: 0; font-size: 0.8rem; }
#tablaUltimasVentas { min-width: 640px; }
#tablaSupervision { min-width: 600px; }
#tablaSupervision thead th, #tablaSupervision tbody td { padding-left: 12px; padding-right: 12px; }
#tablaSupervision thead th:first-child, #tablaSupervision tbody td:first-child { padding-left: 18px; }
#tablaSupervision thead th:last-child, #tablaSupervision tbody td:last-child { padding-right: 18px; }
html.dark-mode .seg-efectivo, body.dark-mode .seg-efectivo { background: #3b82f6; }
html.dark-mode .seg-tarjeta, body.dark-mode .seg-tarjeta { background: #818cf8; }
html.dark-mode .seg-transferencia, body.dark-mode .seg-transferencia { background: #34d399; }
html.dark-mode .seg-credito, body.dark-mode .seg-credito { background: #fbbf24; }
.dash-table thead th {
  padding: 9px 18px;
  text-align: left;
  font-size: 0.7rem;
  font-weight: 700;
  color: var(--d-muted);
  border-bottom: 1px solid var(--d-border);
  white-space: nowrap;
  background: transparent;
}
.dash-table tbody td {
  padding: 10px 18px;
  border-bottom: 1px solid var(--d-border-soft);
  vertical-align: middle;
  color: var(--d-text);
}
.dash-table tbody tr:last-child td { border-bottom: none; }
.dash-table tbody tr:hover td { background: var(--d-soft); }
.dash-folio {
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.74rem;
  font-weight: 700;
  color: var(--d-blue) !important;
  text-decoration: none !important;
  white-space: nowrap;
}
.dash-folio:hover { text-decoration: underline !important; }
.dash-cell-muted { color: var(--d-muted) !important; white-space: nowrap; }
.dash-fecha {
  color: var(--d-blue) !important;
  font-size: 0.76rem;
  font-weight: 600;
  white-space: nowrap;
  font-variant-numeric: tabular-nums;
}
.dash-accion { font-weight: 700; color: var(--d-text); line-height: 1.25; white-space: nowrap; }
.dash-modulo { font-size: 0.68rem; color: var(--d-muted); margin-top: 1px; }

/* Cliente, método de pago y pie de tabla */
.client-cell { display: flex; align-items: center; gap: 8px; min-width: 0; }
.client-avatar {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.6rem;
  font-weight: 800;
  letter-spacing: .02em;
  flex: 0 0 auto;
  background: rgba(37, 99, 235, .10);
  color: #2563eb;
}
.client-name { font-weight: 700; color: var(--d-text); line-height: 1.25; }
.pago-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 2px 8px;
  border-radius: 999px;
  font-size: 0.7rem;
  font-weight: 700;
  white-space: nowrap;
}
.pago-pill i { font-size: 0.6rem; opacity: .85; }
.pago-efectivo      { background: rgba(16, 185, 129, .12); color: #047857; }
.pago-tarjeta       { background: rgba(99, 102, 241, .12); color: #4338ca; }
.pago-transferencia { background: rgba(6, 182, 212, .12);  color: #0e7490; }
.pago-credito       { background: rgba(245, 158, 11, .14); color: #b45309; }
.pago-otro          { background: var(--d-soft); color: var(--d-muted); border: 1px solid var(--d-border); }
.dash-amount { text-align: right; font-weight: 800; color: #059669; white-space: nowrap; font-variant-numeric: tabular-nums; }
html.dark-mode .client-avatar, body.dark-mode .client-avatar { background: rgba(96, 165, 250, .16); color: #93c5fd; }
html.dark-mode .pago-efectivo, body.dark-mode .pago-efectivo { background: rgba(52, 211, 153, .15); color: #34d399; }
html.dark-mode .pago-tarjeta, body.dark-mode .pago-tarjeta { background: rgba(129, 140, 248, .16); color: #a5b4fc; }
html.dark-mode .pago-transferencia, body.dark-mode .pago-transferencia { background: rgba(34, 211, 238, .15); color: #67e8f9; }
html.dark-mode .pago-credito, body.dark-mode .pago-credito { background: rgba(251, 191, 36, .15); color: #fcd34d; }
html.dark-mode .dash-amount, body.dark-mode .dash-amount { color: #34d399; }
.dash-table-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 6px 10px;
  flex-wrap: wrap;
  padding: 9px 18px;
  border-top: 1px solid var(--d-border);
  font-size: 0.72rem;
  color: var(--d-muted);
  margin-top: auto;
}
.dash-table-foot strong { color: var(--d-text); font-weight: 800; font-variant-numeric: tabular-nums; }
.dash-table-foot i { margin-right: 4px; opacity: .75; }

#dashTabVentas { display: flex; flex-direction: column; flex: 1 1 auto; }
#dashTabVentas .dash-table-wrap { flex: 1 1 auto; }
#dashTabSupervision { display: flex; flex-direction: column; flex: 1 1 auto; }

.dash-alert-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: auto;
  padding: 10px 18px;
  background: #fef2f2;
  border-top: 1px solid #fecaca;
  color: #b91c1c;
  font-size: 0.78rem;
}
.dash-alert-bar a { color: #b91c1c !important; font-weight: 800; text-decoration: none !important; white-space: nowrap; }
.dash-alert-bar a:hover { text-decoration: underline !important; }
html.dark-mode .dash-alert-bar, body.dark-mode .dash-alert-bar {
  background: rgba(239, 68, 68, 0.08);
  border-top-color: rgba(239, 68, 68, 0.25);
  color: #f87171;
}
html.dark-mode .dash-alert-bar a, body.dark-mode .dash-alert-bar a { color: #f87171 !important; }

/* Más vendidos / Stock / Clientes */
.dash-list-body { padding: 6px 18px 10px; display: flex; flex-direction: column; flex: 1 1 auto; }
.dash-prod-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
  padding: 9px 0;
  border-bottom: 1px solid var(--d-border-soft);
}
.dash-prod-row:last-child { border-bottom: none; }
.dash-prod-main { display: flex; align-items: flex-start; gap: 9px; min-width: 0; flex: 1; }
.dash-prod-info { min-width: 0; flex: 1; }
.rank-badge {
  width: 22px;
  height: 22px;
  border-radius: 7px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.66rem;
  font-weight: 800;
  flex: 0 0 auto;
  margin-top: 1px;
  background: var(--d-soft);
  color: var(--d-muted);
  border: 1px solid var(--d-border);
  font-variant-numeric: tabular-nums;
}
.rank-badge.rank-1 { background: rgba(245, 158, 11, .16); color: #b45309; border-color: rgba(245, 158, 11, .38); }
.rank-badge.rank-2 { background: rgba(100, 116, 139, .16); color: #475569; border-color: rgba(100, 116, 139, .32); }
.rank-badge.rank-3 { background: rgba(180, 83, 9, .13); color: #9a3412; border-color: rgba(180, 83, 9, .3); }
.rank-badge.rank-danger { background: rgba(244, 63, 94, .10); color: #e11d48; border-color: rgba(244, 63, 94, .25); font-size: 0.6rem; }
html.dark-mode .rank-badge.rank-1, body.dark-mode .rank-badge.rank-1 { color: #fcd34d; }
html.dark-mode .rank-badge.rank-2, body.dark-mode .rank-badge.rank-2 { color: #cbd5e1; }
html.dark-mode .rank-badge.rank-3, body.dark-mode .rank-badge.rank-3 { color: #fdba74; }
html.dark-mode .rank-badge.rank-danger, body.dark-mode .rank-badge.rank-danger { color: #fb7185; }
.dash-prod-name {
  font-weight: 700;
  font-size: 0.82rem;
  color: var(--d-text);
  line-height: 1.3;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}
.dash-prod-meta { font-size: 0.68rem; color: var(--d-muted); margin-top: 2px; line-height: 1.35; }
.meta-tag {
  display: inline-block;
  font-size: 0.62rem;
  font-weight: 700;
  color: var(--d-muted);
  background: var(--d-soft);
  border: 1px solid var(--d-border);
  border-radius: 5px;
  padding: 0 5px;
  margin-right: 4px;
}
.prod-bar {
  height: 4px;
  border-radius: 999px;
  background: rgba(148, 163, 184, .18);
  overflow: hidden;
  margin-top: 5px;
}
.prod-bar > span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #3b82f6, #2563eb); }
.prod-bar-violet > span { background: linear-gradient(90deg, #818cf8, #6366f1); }
.prod-bar-danger > span { background: linear-gradient(90deg, #fb7185, #e11d48); }
.dash-prod-side { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; flex: 0 0 auto; }
.dash-prod-amt { font-size: 0.84rem; font-weight: 800; color: var(--d-text); white-space: nowrap; font-variant-numeric: tabular-nums; }
.prod-share { font-size: 0.62rem; color: var(--d-muted); font-weight: 700; white-space: nowrap; }
.prod-reponer { font-size: 0.68rem; font-weight: 800; color: var(--d-blue) !important; text-decoration: none !important; white-space: nowrap; }
.prod-reponer:hover { text-decoration: underline !important; }
.dash-empty { text-align: center; color: var(--d-muted); padding: 2rem 1rem; font-size: 0.82rem; }

.dash-stock-healthy {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 26px 16px 22px;
  min-height: 200px;
  flex: 1;
}
.healthy-ring {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: rgba(16, 185, 129, .10);
  border: 1px solid rgba(16, 185, 129, .28);
  color: #10b981;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.05rem;
  margin-bottom: 12px;
  box-shadow: 0 0 0 6px rgba(16, 185, 129, .07);
}
html.dark-mode .healthy-ring, body.dark-mode .healthy-ring {
  background: rgba(16, 185, 129, .14);
  border-color: rgba(52, 211, 153, .35);
  color: #34d399;
  box-shadow: 0 0 0 6px rgba(16, 185, 129, .08);
}
.healthy-title { font-weight: 800; font-size: 0.9rem; color: var(--d-text); }
.healthy-sub { font-size: 0.74rem; color: var(--d-muted); margin-top: 3px; max-width: 250px; }

.dash-stock-stats {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  border-top: 1px solid var(--d-border);
  padding: 12px 0;
  margin-top: auto;
  text-align: center;
}
.dash-stock-stats > div,
.dash-stock-stats > a {
  display: flex;
  flex-direction: column;
  gap: 2px;
  border-right: 1px solid var(--d-border);
  padding: 0 6px;
  min-width: 0;
  text-decoration: none !important;
  color: inherit;
  transition: background .15s;
}
.dash-stock-stats > a:hover { background: var(--d-soft); }
.dash-stock-stats > div:last-child,
.dash-stock-stats > a:last-child { border-right: none; }
.dash-stock-stats strong {
  font-size: 1.02rem;
  font-weight: 800;
  color: var(--d-text);
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}
.dash-stock-stats span { font-size: 0.68rem; color: var(--d-muted); }

@media (max-width: 640px) {
  .dash-title { font-size: 1.45rem; }
  .dash-head-actions { gap: 8px 10px; }
  .dash-chart-toolbar { justify-content: flex-start; }
  .dash-bottom-head { padding: 8px 14px 0; }
  .dash-bottom-tools { padding-bottom: 8px; gap: 8px 10px; }
  .dash-search { flex: 1 1 100%; }
  .dash-search input { width: 100%; }
  .dash-table thead th, .dash-table tbody td { padding-left: 14px; padding-right: 14px; }
  .dash-side-section { padding: 14px; }
  .dash-list-body { padding: 4px 14px 8px; }
  .dash-alert-bar { padding: 10px 14px; }
  .dash-table-foot { padding: 9px 14px; }
  .dash-kpi-card { padding: 12px 16px; }
  .mix-row { grid-template-columns: minmax(0, 1fr) 46px 38px 82px; gap: 4px; }
  .dash-stock-panel .dash-underline-tabs { gap: 12px; }
  .dash-stock-panel .dash-pill-dark { padding: 0 11px; margin-left: auto; }
}
</style>

<div class="dashboard-page">

  {{-- Aviso si no hay caja abierta --}}
  @if(!$caja)
    <div class="dash-banner-caja">
      <div style="display:flex; align-items:center; gap:10px; font-size:0.9rem">
        <i class="fa-solid fa-triangle-exclamation" style="font-size:1.1rem"></i>
        <div>
          <strong>No hay caja abierta en este turno.</strong> Realiza la apertura para habilitar cobros en el POS.
        </div>
      </div>
      <a href="{{ route('caja.form_apertura') }}" class="btn btn-sm" style="background:#d97706; color:#ffffff; font-weight:800; border:none; padding:7px 16px; border-radius:7px">
        Realizar Apertura
      </a>
    </div>
  @endif

  {{-- Encabezado Principal --}}
  <div class="dash-head">
    <div>
      <div class="dash-meta">
        <span>{{ \App\Models\Configuracion::get('nombre_negocio', 'Super Emmanuel') }}</span>
        <span class="dash-meta-sep">·</span>
        <span>{{ session('user.nombre', 'Administrador') }}</span>
        <span class="dash-meta-sep">·</span>
        @if($caja)
          <span class="is-open"><i class="fa-solid fa-circle"></i> {{ $caja->nombre }} abierta</span>
        @else
          <span class="is-closed"><i class="fa-solid fa-circle"></i> Sin caja abierta</span>
        @endif
        <span class="dash-meta-sep">·</span>
        <span><i class="fa-regular fa-clock"></i> {{ now()->format('H:i:s') }}</span>
      </div>
      <h1 class="dash-title">
        {{ $esAdmin ? 'Panel de Administración' : 'Panel de Ventas' }}
      </h1>
    </div>

    <div class="dash-head-actions">
      @if($esAdmin)
        <div class="dash-period-group">
          <a href="{{ route('dashboard', ['periodo' => 'hoy']) }}" class="dash-period-btn {{ $periodo === 'hoy' ? 'active' : '' }}">Hoy</a>
          <a href="{{ route('dashboard', ['periodo' => '7d']) }}" class="dash-period-btn {{ $periodo === '7d' ? 'active' : '' }}">7 días</a>
          <a href="{{ route('dashboard', ['periodo' => 'mes']) }}" class="dash-period-btn {{ $periodo === 'mes' ? 'active' : '' }}">Este mes</a>
        </div>

        <a href="{{ route('dashboard.contenido') }}" class="dash-link">
          <i class="fa-solid fa-folder-open" style="color:#f59e0b"></i> Contenido del Sistema
        </a>

        <a href="{{ route('reportes.index') }}" class="dash-pill dash-pill-soft">
          <i class="fa-solid fa-chart-pie"></i> Ver Reportes y Estadísticas
        </a>
      @endif

      <a href="{{ route('ventas.nueva') }}" class="dash-pill dash-pill-primary">
        <i class="fa-solid fa-cart-shopping"></i> Nueva Venta <span class="kbd">F2</span>
      </a>
    </div>
  </div>

  {{-- ── 6 BLOQUES DE ACCESO RÁPIDO (mismo diseño, más compactos) ── --}}
  <div class="enterprise-tiles-grid" style="margin-bottom: 16px">
    <a href="{{ route('ventas.nueva') }}" class="ent-tile tile-orange">
      <div class="ent-tile-title">Venta</div>
      <div class="ent-tile-sub">POS</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-cart-shopping"></i></span>
    </a>

    <a href="{{ route('clientes.index') }}" class="ent-tile tile-green">
      <div class="ent-tile-title">Clientes</div>
      <div class="ent-tile-sub">Administración</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-users"></i></span>
    </a>

    <a href="{{ route('productos.index') }}" class="ent-tile tile-cyan">
      <div class="ent-tile-title">Productos</div>
      <div class="ent-tile-sub">Administración</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-box-open"></i></span>
    </a>

    <a href="{{ route('creditos.index') }}" class="ent-tile tile-dark">
      <div class="ent-tile-title">Creditos</div>
      <div class="ent-tile-sub">Administración</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-credit-card"></i></span>
    </a>

    <a href="{{ route('inventario.stock') }}" class="ent-tile tile-slate">
      <div class="ent-tile-title">Stock</div>
      <div class="ent-tile-sub">Consultar</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
    </a>

    <a href="{{ route('caja.administrar_corte') }}" class="ent-tile tile-red">
      <div class="ent-tile-title">Corte Caja</div>
      <div class="ent-tile-sub">Administración</div>
      <span class="ent-tile-icon"><i class="fa-solid fa-cash-register"></i></span>
    </a>
  </div>

  {{-- EXCLUSIVO PARA ADMINISTRADOR --}}
  @if($esAdmin)

  {{-- 1. FILA DE 4 KPIs --}}
  <div class="dash-kpi-grid">
    {{-- Ventas --}}
    <div class="dash-kpi-card">
      <div class="dash-kpi-top">
        <span class="dash-kpi-label"><span class="kpi-ico kpi-ico-blue"><i class="fa-solid fa-sack-dollar"></i></span>Ventas ({{ $periodoLabel }})</span>
        <span class="kpi-delta {{ $variacionVentas >= 0 ? 'is-up' : 'is-down' }}"
              title="Variación vs. período anterior (${{ number_format($ventasPrev, 2) }})">
          <i class="fa-solid {{ $variacionVentas >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>{{ $variacionVentas >= 0 ? '+' : '' }}{{ $variacionVentas }}%
        </span>
      </div>
      <div class="dash-kpi-val">${{ number_format($ventasPeriodo, 2) }}</div>
      <svg class="dash-kpi-spark" viewBox="0 0 100 34" preserveAspectRatio="none" aria-hidden="true">
        <defs>
          <linearGradient id="sparkAreaFill" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#2563eb" stop-opacity="0.26"></stop>
            <stop offset="100%" stop-color="#2563eb" stop-opacity="0"></stop>
          </linearGradient>
        </defs>
        <polygon points="{{ $sparkAreaPoints }}" fill="url(#sparkAreaFill)"></polygon>
        <polyline points="{{ $sparkPoints }}"></polyline>
        <circle class="spark-dot" cx="{{ $sparkLastX }}" cy="{{ $sparkLastY }}" r="2.4"></circle>
      </svg>
      <div class="dash-kpi-foot">
        <span><strong>{{ $cantVentasPeriodo }}</strong> {{ $cantVentasPeriodo === 1 ? 'venta' : 'ventas' }}</span>
        <span>Ticket prom: <strong>${{ number_format($ticketPromedio, 2) }}</strong></span>
      </div>
    </div>

    {{-- Margen Estimado --}}
    <div class="dash-kpi-card">
      <div class="dash-kpi-top">
        <span class="dash-kpi-label"><span class="kpi-ico kpi-ico-emerald"><i class="fa-solid fa-chart-pie"></i></span>Margen Estimado</span>
        <span class="kpi-chip kpi-chip-emerald">{{ $rentabilidadPct }}% rentab.</span>
      </div>
      <div class="dash-kpi-val">${{ number_format($margenPeriodo, 2) }}</div>
      <div class="dash-kpi-bar" title="Rentabilidad sobre la base neta del período: {{ $rentabilidadPct }}%">
        <span style="width: {{ $ratioMargen }}%; background: linear-gradient(90deg, #34d399, #059669);"></span>
      </div>
      <div class="dash-kpi-foot">
        <span>Utilidad bruta estimada</span>
        <span>Base neta: <strong>${{ number_format($baseNetaKpi, 2) }}</strong></span>
      </div>
    </div>

    {{-- Compras / CxC --}}
    <div class="dash-kpi-card">
      <div class="dash-kpi-top">
        <span class="dash-kpi-label"><span class="kpi-ico kpi-ico-violet"><i class="fa-solid fa-receipt"></i></span>Compras / CxC</span>
        <span class="kpi-chip kpi-chip-blue" title="Saldo por cobrar de créditos">Cobrar ${{ number_format($saldoPorCobrar, 2) }}</span>
      </div>
      <div class="dash-kpi-val">${{ number_format($comprasPeriodo, 2) }}</div>
      <div class="dash-kpi-bar" title="Las compras equivalen al {{ $ratioCompras }}% de las ventas del período">
        <span style="width: {{ $ratioCompras }}%; background: linear-gradient(90deg, #818cf8, #6366f1);"></span>
      </div>
      <div class="dash-kpi-foot">
        <span>{{ $cantComprasPeriodo }} {{ $cantComprasPeriodo === 1 ? 'orden' : 'órdenes' }} · {{ $creditosActivos }} créditos activos</span>
        @if($creditosVencidos > 0)
          <span style="color: var(--d-rose, #e11d48); font-weight: 800;">{{ $creditosVencidos }} vencido{{ $creditosVencidos === 1 ? '' : 's' }}</span>
        @endif
      </div>
    </div>

    {{-- Atención Requerida --}}
    <div class="dash-kpi-card {{ $atencionTotal > 0 ? 'is-alert' : '' }}">
      <div class="dash-kpi-top">
        <span class="dash-kpi-label"><span class="kpi-ico kpi-ico-rose"><i class="fa-solid fa-bell"></i></span>Atención Requerida</span>
        <a href="{{ route('inventario.stock') }}" class="kpi-review">Revisar →</a>
      </div>
      <div class="dash-kpi-val" style="color:{{ $atencionTotal > 0 ? '#ef4444' : '#10b981' }}">{{ $atencionTotal }}</div>
      <div class="kpi-alerts">
        <span class="alert-pill {{ $stockBajo->count() > 0 ? 'is-bad' : 'is-ok' }}"><i class="fa-solid fa-box"></i>{{ $stockBajo->count() }} stock</span>
        <span class="alert-pill {{ $descuadresCount > 0 ? 'is-bad' : 'is-ok' }}"><i class="fa-solid fa-scale-unbalanced"></i>{{ $descuadresCount }} descuadre{{ $descuadresCount === 1 ? '' : 's' }}</span>
        <span class="alert-pill {{ $cotizacionesVigentes > 0 ? 'is-warn' : 'is-ok' }}"><i class="fa-solid fa-file-lines"></i>{{ $cotizacionesVigentes }} cotiz.</span>
        @if($creditosVencidos > 0)
          <span class="alert-pill is-bad"><i class="fa-solid fa-credit-card"></i>{{ $creditosVencidos }} créd. vencido{{ $creditosVencidos === 1 ? '' : 's' }}</span>
        @endif
      </div>
    </div>
  </div>

  {{-- 2. RENDIMIENTO FINANCIERO + CAJAS EN VIVO + MIX DE PAGO --}}
  <div class="dash-main-grid">
    {{-- Izquierda: Rendimiento Financiero --}}
    <div class="dash-panel dash-chart-panel">
      <div class="dash-panel-head">
        <div>
          <h3 class="dash-panel-title">Rendimiento Financiero</h3>
          <div class="dash-panel-sub">
            {{ $periodo === 'hoy' ? 'Flujo horario' : 'Flujo diario (' . $periodoLabel . ')' }} · Promedio activo ${{ number_format($promedioActivo, 2) }}
          </div>
        </div>
        <div class="dash-chart-toolbar">
          <div class="dash-underline-tabs">
            <button type="button" class="dash-utab active" onclick="switchChartMode('comparativa', this)">Ventas vs. Compras</button>
            <button type="button" class="dash-utab" onclick="switchChartMode('margen', this)">Margen Neto</button>
          </div>
          <a href="{{ route('reportes.index') }}" class="dash-mini-link">
            Analítica <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:0.65rem"></i>
          </a>
        </div>
      </div>

      <div class="chart-stats">
        <div class="chart-stat cs-blue">
          <span class="cs-ico"><i class="fa-solid fa-arrow-trend-up"></i></span>
          <span class="cs-txt"><span class="cs-lbl">Ventas</span><strong>${{ number_format($totVentasChart, 2) }}</strong></span>
        </div>
        <div class="chart-stat cs-slate">
          <span class="cs-ico"><i class="fa-solid fa-cart-flatbed"></i></span>
          <span class="cs-txt"><span class="cs-lbl">Compras</span><strong>${{ number_format($totComprasChart, 2) }}</strong></span>
        </div>
        <div class="chart-stat cs-emerald">
          <span class="cs-ico"><i class="fa-solid fa-sack-dollar"></i></span>
          <span class="cs-txt"><span class="cs-lbl">Margen</span><strong>${{ number_format($totMargenChart, 2) }}</strong></span>
        </div>
      </div>

      <div class="dash-chart-meta">
        <span><i class="fa-solid fa-bolt" style="color:#f59e0b; margin-right:3px"></i>Pico: <strong>{{ $peakLabel }}</strong>{{ $maxVal > 0 ? ' · $' . number_format($maxVal, 2) : '' }}</span>
        <span>{{ $cantVentasPeriodo }} tx · {{ $activosCount }} {{ $periodo === 'hoy' ? ($activosCount === 1 ? 'hora' : 'horas') : ($activosCount === 1 ? 'día' : 'días') }} con ventas</span>
      </div>

      <div class="dash-chart-box">
        <canvas id="chartRendimiento"></canvas>
        @if($sinDatosChart)
          <div class="chart-empty">
            <span class="chart-empty-ico"><i class="fa-solid fa-chart-column"></i></span>
            <strong>Sin movimientos en este período</strong>
            <span>Las ventas y compras aparecerán aquí en cuanto registres operaciones.</span>
          </div>
        @endif
      </div>
      <div class="dash-chart-foot">
        <span>Pasa el cursor sobre cualquier columna para inspeccionar</span>
        <span>{{ $periodoLabel }} · {{ count($chartLabels) }} puntos</span>
      </div>
    </div>

    {{-- Derecha: Cajas en Vivo + Mix por Método de Pago --}}
    <div class="dash-panel dash-side-panel">
      <div class="dash-side-section">
        <div class="dash-panel-head" style="margin-bottom:10px">
          <h3 class="dash-panel-title">Cajas y Turnos en Vivo</h3>
          <a href="{{ route('caja.administrar_corte') }}" class="dash-mini-link">Ver todas</a>
        </div>

        @if($cajasMostrar->count() > 0)
          <div class="dash-cajas-grid">
            @foreach($cajasMostrar as $cj)
              @php
                $ultimoCorte = $cj->cortes->first();
                $esAbierta = $cj->estado === 'abierta';
                $tieneDescuadre = !$esAbierta && $ultimoCorte && (float) $ultimoCorte->diferencia < -0.01;
              @endphp
              <div class="caja-card {{ $esAbierta ? 'is-open' : ($tieneDescuadre ? 'is-danger' : '') }}">
                <div class="caja-card-top">
                  <span class="caja-live-title" title="{{ $cj->nombre }}">{{ $cj->nombre }}</span>
                  @if($esAbierta)
                    <span class="caja-pill-open"><span class="pulse-dot"></span>Abierta</span>
                  @elseif($tieneDescuadre)
                    <span class="caja-descuadre">-${{ number_format(abs((float) $ultimoCorte->diferencia), 2) }}</span>
                  @else
                    <span class="caja-pill-closed">Cerrada</span>
                  @endif
                </div>
                <div class="caja-live-meta">
                  <i class="fa-regular fa-user"></i>{{ $cj->usuario->nombre ?? 'Sin asignar' }}
                  @if($esAbierta)
                    · {{ $cj->turno_corto ?: 'Turno' }}
                  @elseif($cj->cerrada_at)
                    · Cierre {{ \Carbon\Carbon::parse($cj->cerrada_at)->format('d/m H:i') }}
                  @endif
                </div>
                <div class="caja-card-foot">
                  @if($esAbierta)
                    <span class="caja-balance" title="Balance estimado en caja: apertura + ventas - gastos">Balance <strong>${{ number_format($cj->balance_estimado, 2) }}</strong></span>
                    <a href="{{ route('caja.administrar_corte', ['caja_id' => $cj->id]) }}">Corte →</a>
                  @elseif($tieneDescuadre)
                    <span class="caja-alert-note"><i class="fa-solid fa-triangle-exclamation"></i>Por conciliar</span>
                    <a class="is-danger" href="{{ route('caja.administrar_corte', ['caja_id' => $cj->id]) }}">Conciliar →</a>
                  @else
                    <span class="caja-balance" title="Saldo final estimado de la caja">Saldo <strong>${{ number_format($cj->balance_estimado, 2) }}</strong></span>
                    <a href="{{ route('caja.form_apertura', ['caja_id' => $cj->id]) }}">Abrir →</a>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div style="color:#94a3b8; font-size:0.85rem; padding:1rem 0; text-align:center">No hay cajas registradas.</div>
        @endif
      </div>

      <div class="dash-side-section">
        <div class="dash-panel-head" style="margin-bottom:12px">
          <h3 class="dash-panel-title">Mix por Método de Pago</h3>
          <span class="mix-total-chip" title="Total cobrado en el período">${{ number_format($totalMetodos, 2) }}</span>
        </div>

        <div class="mix-bar" role="img" aria-label="Distribución por método de pago">
          @foreach($metodosPago as $key => $m)
            @if($totalMetodos > 0 && $m['total'] > 0)
              @php $share = ($m['total'] / $totalMetodos) * 100; @endphp
              <span class="mix-seg seg-{{ $key }}" style="width:{{ number_format($share, 2, '.', '') }}%"
                    title="{{ $m['label'] }}: ${{ number_format($m['total'], 2) }} ({{ round($share) }}%)"></span>
            @endif
          @endforeach
        </div>

        <div class="mix-legend">
          @foreach($metodosPago as $key => $m)
            @php $pct = $totalMetodos > 0 ? round(($m['total'] / $totalMetodos) * 100) : 0; @endphp
            <div class="mix-row">
              <span class="mix-lbl"><i class="dash-dot seg-{{ $key }}"></i>{{ $m['label'] }}</span>
              <span class="mix-count">{{ $m['cantidad'] }} {{ $m['cantidad'] === 1 ? 'vta' : 'vtas' }}</span>
              <span class="mix-pct">{{ $pct }}%</span>
              <strong class="mix-amt">${{ number_format($m['total'], 2) }}</strong>
            </div>
          @endforeach
        </div>

        <div class="mix-summary">
          <span>Total cobrado · {{ $totalVtxMetodos }} {{ $totalVtxMetodos === 1 ? 'venta' : 'ventas' }}</span>
          <strong>${{ number_format($totalMetodos, 2) }}</strong>
        </div>
      </div>
    </div>
  </div>

  {{-- 3. ÚLTIMAS VENTAS / SUPERVISIÓN + MÁS VENDIDOS / STOCK --}}
  <div class="dash-second-grid">
    {{-- Izquierda: Últimas Ventas / Supervisión --}}
    <div class="dash-panel dash-bottom-panel">
      <div class="dash-bottom-head">
        <div class="dash-underline-tabs">
          <button type="button" class="dash-utab active" onclick="switchDashBottomTab('ventas', this)">
            Últimas Ventas ({{ $ultimasVentas->count() }})
          </button>
          <button type="button" class="dash-utab" onclick="switchDashBottomTab('supervision', this)">
            Supervisión @if($descuadresCount > 0)<span class="dash-alert-count">· {{ $descuadresCount }} alerta{{ $descuadresCount === 1 ? '' : 's' }}</span>@endif
          </button>
        </div>

        <div class="dash-bottom-tools">
          <div class="dash-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="filtroUltimasVentas" placeholder="Filtrar folio o cliente..." autocomplete="off" aria-label="Buscar">
          </div>
          <select id="dashModuloFilter" class="dash-select" style="display:none" aria-label="Filtrar por módulo">
            <option value="todos">Todos los módulos</option>
            <option value="cortes">Cortes de Caja</option>
            <option value="movimientos">Movimientos de Caja</option>
            <option value="ventas">Ventas</option>
          </select>
          <button type="button" class="dash-icon-btn" id="btnExportDash" onclick="exportarDashCSV()" title="Exportar CSV" aria-label="Exportar CSV de la tabla visible">
            <i class="fa-solid fa-download"></i>
          </button>
          <a href="{{ route('ventas.index') }}" class="dash-mini-link" id="dashVerTodas"
             data-ventas-url="{{ route('ventas.index') }}"
             data-supervision-url="{{ route('caja.historial') }}">Ver todas →</a>
        </div>
      </div>

      {{-- Tab Últimas Ventas --}}
      <div id="dashTabVentas">
        <div class="dash-table-wrap">
          <table class="dash-table" id="tablaUltimasVentas">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Fecha y hora</th>
                <th>Cliente</th>
                <th>Pago</th>
                <th style="text-align:right">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ultimasVentas as $v)
                @php
                  $clienteNombre = $v->cliente->nombre ?? 'Público General';
                  $pagoKey = strtolower((string) ($v->metodo_pago ?: ''));
                  $pm = $pagoMeta[$pagoKey] ?? ['icon' => 'fa-wallet', 'cls' => 'pago-otro', 'label' => ucfirst($pagoKey ?: '—')];
                @endphp
                <tr>
                  <td>
                    <a href="{{ route('ventas.pdf', $v->id) }}" target="_blank" class="dash-folio" title="Abrir PDF DTE">
                      {{ $v->codigo }}
                    </a>
                  </td>
                  <td class="dash-cell-muted">{{ $v->created_at->format('d/m') }} · {{ $v->created_at->format('H:i') }}</td>
                  <td>
                    <div class="client-cell">
                      <span class="client-avatar">{{ $iniciales($clienteNombre) }}</span>
                      <span class="client-name">{{ $clienteNombre }}</span>
                    </div>
                  </td>
                  <td>
                    <span class="pago-pill {{ $pm['cls'] }}"><i class="fa-solid {{ $pm['icon'] }}"></i>{{ $pm['label'] }}</span>
                  </td>
                  <td class="dash-amount">${{ number_format($v->total, 2) }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted" style="padding:1.5rem">Sin ventas registradas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($ultimasVentas->count() > 0)
          <div class="dash-table-foot">
            <span><i class="fa-solid fa-receipt"></i>Mostrando <strong>{{ $ultimasVentas->count() }}</strong> {{ $ultimasVentas->count() === 1 ? 'venta' : 'ventas' }} recientes</span>
            <span>Total listado: <strong>${{ number_format($totalUltimasVentas, 2) }}</strong></span>
          </div>
        @endif
      </div>

      {{-- Tab Supervisión --}}
      <div id="dashTabSupervision" style="display:none">
        <div class="dash-table-wrap">
          <table class="dash-table" id="tablaSupervision">
            <thead>
              <tr>
                <th>Fecha y hora</th>
                <th>Usuario</th>
                <th>Acción / Módulo</th>
                <th>Detalle</th>
                <th style="text-align:right">Monto</th>
              </tr>
            </thead>
            <tbody>
              @forelse($actividadesSupervision as $act)
                <tr data-filtro="{{ $act['filtro'] }}">
                  <td class="dash-fecha">{{ $act['fecha'] ? \Carbon\Carbon::parse($act['fecha'])->format('d/m · H:i:s') : '—' }}</td>
                  <td><strong>{{ $act['usuario'] }}</strong></td>
                  <td>
                    <div class="dash-accion">{{ $act['accion'] }}</div>
                    <div class="dash-modulo">{{ $act['modulo'] }}</div>
                  </td>
                  <td style="color:{{ $act['tipo'] === 'negativo' ? '#ef4444' : ($act['tipo'] === 'positivo' ? '#10b981' : '#64748b') }}; font-weight:{{ $act['tipo'] === 'negativo' ? '700' : '500' }}">{{ $act['detalle'] }}</td>
                  <td style="text-align:right; font-weight:800; color:{{ $act['tipo'] === 'positivo' ? '#10b981' : ($act['tipo'] === 'negativo' ? '#ef4444' : '#64748b') }}">
                    {{ $act['monto'] < 0 ? '-$' . number_format(abs($act['monto']), 2) : '$' . number_format($act['monto'], 2) }}
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted" style="padding:1.5rem">Sin actividad reciente registrada.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($descuadresCount > 0)
          @php $d0 = $descuadresRecientes->first(); @endphp
          <div class="dash-alert-bar">
            <span>Descuadre de {{ $d0->diferencia < 0 ? '-$' : '$' }}{{ number_format(abs((float) $d0->diferencia), 2) }} en {{ $d0->caja->nombre ?? 'Caja' }} pendiente de conciliación.</span>
            <a href="{{ route('caja.historial') }}">Auditar y conciliar →</a>
          </div>
        @endif
      </div>
    </div>

    {{-- Derecha: Más Vendidos / Stock / Clientes --}}
    <div class="dash-panel dash-side-panel dash-stock-panel">
      <div class="dash-bottom-head" style="padding-bottom:0">
        <div class="dash-underline-tabs">
          <button type="button" class="dash-utab active" onclick="switchProdTab('vendidos', this)">Más Vendidos</button>
          <button type="button" class="dash-utab" onclick="switchProdTab('stock', this)">Stock ({{ $stockBajo->count() }})</button>
          <button type="button" class="dash-utab" onclick="switchProdTab('clientes', this)">Clientes</button>
        </div>
        <a href="{{ route('compras.crear') }}" class="dash-pill dash-pill-dark" style="margin-bottom:7px">
          <i class="fa-solid fa-plus"></i> Compra
        </a>
      </div>

      {{-- Tab Más Vendidos --}}
      <div id="tabProdVendidos" class="dash-list-body">
        @forelse($topProductos as $idx => $tp)
          @php $shareTop = $maxIngresoTop > 0 ? max(4, (int) round(((float) $tp->ingresos / $maxIngresoTop) * 100)) : 0; @endphp
          <div class="dash-prod-row">
            <div class="dash-prod-main">
              <span class="rank-badge rank-{{ $idx < 3 ? $idx + 1 : 'n' }}">{{ $idx + 1 }}</span>
              <div class="dash-prod-info">
                <div class="dash-prod-name" title="{{ $tp->nombre_producto }}">{{ $tp->nombre_producto }}</div>
                <div class="dash-prod-meta"><span class="meta-tag">{{ $tp->categoria }}</span>{{ $tp->total_vendido }} uds vendidas · Stock {{ $tp->stock_actual }}</div>
                <div class="prod-bar" title="{{ $shareTop }}% de los ingresos del producto líder"><span style="width:{{ $shareTop }}%"></span></div>
              </div>
            </div>
            <div class="dash-prod-side">
              <strong class="dash-prod-amt">${{ number_format($tp->ingresos, 2) }}</strong>
              <span class="prod-share">{{ $shareTop }}% del líder</span>
            </div>
          </div>
        @empty
          <div class="dash-empty">Sin ventas de productos en este período.</div>
        @endforelse
      </div>

      {{-- Tab Stock Bajo --}}
      <div id="tabProdStock" class="dash-list-body" style="display:none">
        @if($stockBajo->count() > 0)
          @foreach($stockBajo->take(5) as $sb)
            @php
              $minStock = max(1, (int) $sb->stock_minimo);
              $ratioStock = max(4, min(100, (int) round(((float) $sb->stock / $minStock) * 100)));
            @endphp
            <div class="dash-prod-row">
              <div class="dash-prod-main">
                <span class="rank-badge rank-danger"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <div class="dash-prod-info">
                  <div class="dash-prod-name">{{ $sb->nombre }}</div>
                  <div class="dash-prod-meta">{{ $sb->categoria->nombre ?? 'General' }} · Mínimo {{ $sb->stock_minimo }} · Actual {{ $sb->stock }}</div>
                  <div class="prod-bar prod-bar-danger" title="{{ $ratioStock }}% del stock mínimo"><span style="width:{{ $ratioStock }}%"></span></div>
                </div>
              </div>
              <div class="dash-prod-side">
                <span class="badge badge-danger" style="font-weight:800">Stock: {{ $sb->stock }}</span>
                <a href="{{ route('compras.crear') }}" class="prod-reponer">Reponer →</a>
              </div>
            </div>
          @endforeach
        @else
          <div class="dash-stock-healthy">
            <div class="healthy-ring"><i class="fa-solid fa-check"></i></div>
            <div class="healthy-title">Inventario saludable</div>
            <div class="healthy-sub">Todos los productos están sobre el stock mínimo.</div>
          </div>
        @endif
      </div>

      {{-- Tab Clientes --}}
      <div id="tabProdClientes" class="dash-list-body" style="display:none">
        @forelse($topClientes as $idx => $tc)
          @php $shareCliente = $maxClienteTotal > 0 ? max(4, (int) round(((float) $tc->total / $maxClienteTotal) * 100)) : 0; @endphp
          <div class="dash-prod-row">
            <div class="dash-prod-main">
              <span class="rank-badge rank-{{ $idx < 3 ? $idx + 1 : 'n' }}">{{ $idx + 1 }}</span>
              <div class="dash-prod-info">
                <div class="dash-prod-name" title="{{ $tc->nombre }}">{{ $tc->nombre }}</div>
                <div class="dash-prod-meta">
                  {{ $tc->compras }} {{ (int) $tc->compras === 1 ? 'compra' : 'compras' }} · Ticket prom. ${{ number_format(((int) $tc->compras) > 0 ? $tc->total / $tc->compras : 0, 2) }}
                </div>
                <div class="prod-bar prod-bar-violet" title="{{ $shareCliente }}% del cliente con mayor consumo"><span style="width:{{ $shareCliente }}%"></span></div>
              </div>
            </div>
            <div class="dash-prod-side">
              <strong class="dash-prod-amt">${{ number_format($tc->total, 2) }}</strong>
              <span class="prod-share">{{ $shareCliente }}% del top</span>
            </div>
          </div>
        @empty
          <div class="dash-empty">Sin ventas a clientes en este período.</div>
        @endforelse
      </div>

      {{-- Resumen de inventario (tabs Vendidos / Stock) --}}
      <div class="dash-stock-stats" id="dashFootStock">
        <a href="{{ route('productos.index') }}" title="Ver catálogo de productos"><strong>{{ $totalSkus }}</strong><span>SKUs</span></a>
        <a href="{{ route('inventario.stock') }}" title="Ver stock bajo"><strong style="color:{{ $stockBajo->count() > 0 ? '#ef4444' : '#10b981' }}">{{ $stockBajo->count() }}</strong><span>Bajos</span></a>
        <a href="{{ route('inventario.stock') }}" title="Ver inventario valorizado"><strong style="color:#2563eb">${{ number_format($costoInventario, 2) }}</strong><span>Costo inv.</span></a>
      </div>

      {{-- Resumen de clientes (tab Clientes) --}}
      <div class="dash-stock-stats" id="dashFootClientes" style="display:none">
        <a href="{{ route('clientes.index') }}" title="Clientes atendidos en el período"><strong>{{ $clientesAtendidos }}</strong><span>Atendidos</span></a>
        <a href="{{ route('clientes.index') }}" title="Clientes registrados en el sistema"><strong>{{ $totalClientes }}</strong><span>Registrados</span></a>
        <div title="Porcentaje de ventas de mostrador (sin cliente registrado)"><strong style="color:#2563eb">{{ $pctMostrador }}%</strong><span>Mostrador</span></div>
      </div>
    </div>
  </div>

  @push('scripts')
  <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}?v={{ @filemtime(public_path('vendor/chartjs/chart.umd.min.js')) ?: time() }}"></script>
  <script>
  const labelsChart  = @json($chartLabels);
  const ventasChart  = @json($chartVentas);
  const comprasChart = @json($chartCompras);
  const margenChart  = @json($chartMargen);

  let chartInst = null;
  function renderChart(mode) {
    const canvas = document.getElementById('chartRendimiento');
    if (!canvas || typeof Chart === 'undefined') return;
    const ctx = canvas.getContext('2d');
    if (chartInst) { chartInst.destroy(); chartInst = null; }

    const isDark = document.documentElement.classList.contains('dark-mode') || document.body.classList.contains('dark-mode');
    const gridColor = isDark ? 'rgba(148,163,184,0.14)' : 'rgba(15,23,42,0.06)';
    const tickColor = isDark ? '#94a3b8' : '#64748b';
    const money = v => '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const grad = (c, from, to) => {
      const area = c.chart.chartArea;
      if (!area) return from;
      const g = c.chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
      g.addColorStop(0, from);
      g.addColorStop(1, to);
      return g;
    };

    const datasets = mode === 'comparativa'
      ? [
          {
            label: 'Ventas', data: ventasChart,
            backgroundColor: c => grad(c, '#3b82f6', '#1d4ed8'), hoverBackgroundColor: '#1d4ed8',
            borderRadius: 5, borderSkipped: false, barPercentage: 0.5, categoryPercentage: 0.6, maxBarThickness: 24
          },
          {
            label: 'Compras', data: comprasChart,
            backgroundColor: isDark ? 'rgba(148,163,184,0.55)' : '#cbd5e1',
            hoverBackgroundColor: isDark ? 'rgba(148,163,184,0.8)' : '#94a3b8',
            borderRadius: 5, borderSkipped: false, barPercentage: 0.5, categoryPercentage: 0.6, maxBarThickness: 24
          }
        ]
      : [
          {
            label: 'Margen Neto', data: margenChart,
            backgroundColor: c => grad(c, '#34d399', '#059669'), hoverBackgroundColor: '#059669',
            borderRadius: 5, borderSkipped: false, barPercentage: 0.45, categoryPercentage: 0.6, maxBarThickness: 24
          }
        ];

    chartInst = new Chart(ctx, {
      type: 'bar',
      data: { labels: labelsChart, datasets: datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#0f172a',
            titleColor: '#e2e8f0',
            bodyColor: '#f8fafc',
            padding: 10,
            cornerRadius: 8,
            boxPadding: 4,
            usePointStyle: true,
            callbacks: {
              label: c => ' ' + c.dataset.label + ': ' + money(c.parsed.y)
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: tickColor, font: { size: 10.5 }, maxRotation: 0, autoSkip: true, maxTicksLimit: 14 }
          },
          y: {
            beginAtZero: true,
            border: { display: false },
            grid: { color: gridColor },
            ticks: {
              color: tickColor,
              font: { size: 10.5 },
              maxTicksLimit: 5,
              callback: v => '$' + Number(v).toLocaleString('en-US')
            }
          }
        }
      }
    });
  }

  function switchChartMode(mode, btn) {
    btn.closest('.dash-underline-tabs').querySelectorAll('.dash-utab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderChart(mode);
  }

  function switchProdTab(tab, btn) {
    btn.closest('.dash-underline-tabs').querySelectorAll('.dash-utab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const map = { vendidos: 'tabProdVendidos', stock: 'tabProdStock', clientes: 'tabProdClientes' };
    Object.keys(map).forEach(k => {
      const el = document.getElementById(map[k]);
      if (el) el.style.display = tab === k ? '' : 'none';
    });
    const footStock = document.getElementById('dashFootStock');
    const footCli = document.getElementById('dashFootClientes');
    if (footStock) footStock.style.display = tab === 'clientes' ? 'none' : '';
    if (footCli) footCli.style.display = tab === 'clientes' ? '' : 'none';
  }

  let dashBottomTab = 'ventas';

  function aplicarFiltroDash() {
    const q = (document.getElementById('filtroUltimasVentas')?.value || '').toLowerCase().trim();

    if (dashBottomTab === 'ventas') {
      document.querySelectorAll('#tablaUltimasVentas tbody tr').forEach(tr => {
        if (tr.querySelector('td[colspan]')) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
      return;
    }

    const mod = document.getElementById('dashModuloFilter')?.value || 'todos';
    document.querySelectorAll('#tablaSupervision tbody tr').forEach(tr => {
      if (tr.querySelector('td[colspan]') || !tr.dataset.filtro) return;
      const coincideTexto = tr.textContent.toLowerCase().includes(q);
      const coincideModulo = mod === 'todos' || tr.dataset.filtro === mod;
      tr.style.display = (coincideTexto && coincideModulo) ? '' : 'none';
    });
  }

  function switchDashBottomTab(tab, btn) {
    dashBottomTab = tab;
    btn.closest('.dash-underline-tabs').querySelectorAll('.dash-utab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.getElementById('dashTabVentas').style.display = tab === 'ventas' ? '' : 'none';
    document.getElementById('dashTabSupervision').style.display = tab === 'supervision' ? '' : 'none';

    const sel = document.getElementById('dashModuloFilter');
    if (sel) sel.style.display = tab === 'supervision' ? '' : 'none';

    const inp = document.getElementById('filtroUltimasVentas');
    if (inp) inp.placeholder = tab === 'ventas' ? 'Filtrar folio o cliente...' : 'Buscar usuario o detalle...';

    const link = document.getElementById('dashVerTodas');
    if (link) link.href = tab === 'ventas' ? link.dataset.ventasUrl : link.dataset.supervisionUrl;

    aplicarFiltroDash();
  }

  // Exporta a CSV las filas visibles de la tabla activa (Últimas Ventas o Supervisión)
  function exportarDashCSV() {
    const esVentas = dashBottomTab === 'ventas';
    const table = document.getElementById(esVentas ? 'tablaUltimasVentas' : 'tablaSupervision');
    if (!table) return;

    const headers = [...table.querySelectorAll('thead th')].map(th => th.textContent.replace(/\s+/g, ' ').trim());
    const rows = [headers];

    [...table.querySelectorAll('tbody tr')].forEach(tr => {
      if (tr.style.display === 'none' || tr.querySelector('td[colspan]')) return;
      const tds = [...tr.querySelectorAll('td')];
      const fila = tds.map((td, i) => {
        if (esVentas && i === 2) {
          const nombre = td.querySelector('.client-name');
          return (nombre ? nombre.textContent : td.textContent).replace(/\s+/g, ' ').trim();
        }
        return td.textContent.replace(/\s+/g, ' ').trim();
      });
      rows.push(fila);
    });

    const csv = rows.map(r => r.map(c => '"' + String(c).replace(/"/g, '""') + '"').join(';')).join('\r\n');
    const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = (esVentas ? 'ultimas-ventas-' : 'supervision-actividad-') + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1500);
  }

  document.getElementById('filtroUltimasVentas')?.addEventListener('input', aplicarFiltroDash);
  document.getElementById('dashModuloFilter')?.addEventListener('change', aplicarFiltroDash);

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => renderChart('comparativa'));
  } else {
    renderChart('comparativa');
  }
  </script>
  @endpush

  @endif
</div>
@endsection
