@php
  $cmpCfg        = \App\Models\Configuracion::all_config();
  $cmpSimbolo    = $cmpCfg['simbolo_moneda'] ?? '$';
  $cmpNegocio    = trim((string) ($cmpCfg['nombre_negocio'] ?? 'Apex Technology'));
  $cmpLogoPath   = $cmpCfg['logo_path'] ?? '';
  $cmpLogoUrl    = ($cmpLogoPath && file_exists(public_path($cmpLogoPath)))
      ? asset($cmpLogoPath) . '?v=' . (@filemtime(public_path($cmpLogoPath)) ?: time())
      : null;

  $cmpItems       = $compra->items ?? collect();
  $cmpTotalLineas = $cmpItems->count();
  $cmpTotalUds    = (int) $cmpItems->sum('cantidad');
  $cmpVerificados = $cmpItems->filter(fn ($i) => (bool) ($i->verificado ?? false))->count();
  $cmpEstado      = $compra->estado ?: 'completada';
  $cmpEstadoLabel = $cmpEstado === 'completada' ? 'Finalizado' : ($cmpEstado === 'pendiente' ? 'No Transmitido' : 'Anulado');
  $cmpAnulada     = $cmpEstado === 'anulada';

  $cmpTipoRaw   = trim((string) ($compra->tipo_documento ?? ''));
  $cmpTipoCorto = match (mb_strtolower($cmpTipoRaw)) {
      'credito fiscal', 'comprobante de credito fiscal', 'ccf' => 'CCF',
      'factura', 'factura electronica', 'factura de consumo' => 'FAC',
      'nota de remision', 'remision' => 'NR',
      'sin documento', 'sin doc' => 'SD',
      'comprobante de retencion' => 'CR',
      'nota de credito' => 'NC',
      default => $cmpTipoRaw !== '' ? mb_strtoupper(mb_substr($cmpTipoRaw, 0, 6)) : 'DOC',
  };
  $cmpDocNum   = trim((string) ($compra->numero_documento ?? ''));
  $cmpDocLabel = $cmpTipoCorto . ($cmpDocNum !== '' ? ' · ' . $cmpDocNum : '');
  $cmpDocCopy  = $cmpDocNum !== '' ? $cmpDocNum : $cmpDocLabel;

  $cmpUsuario   = $compra->usuario->nombre ?? 'Sistema';
  $cmpProveedor = $compra->proveedor->nombre ?? 'Sin proveedor';
  $cmpProvNrc   = $compra->proveedor->nrc ?? null;
  $cmpProvNit   = $compra->proveedor->nit ?? null;
  $cmpProvDoc   = $cmpProvNrc ? 'NRC: ' . $cmpProvNrc : ($cmpProvNit ? 'NIT: ' . $cmpProvNit : null);
  $cmpCondicion = $compra->condicion_pago ?: 'Contado';
  $cmpConcepto  = trim((string) ($compra->concepto ?: 'COMPRA'));

  $cmpFechaCompra = $compra->fecha_documento
      ? \Illuminate\Support\Carbon::parse($compra->fecha_documento)->format('Y-m-d')
      : ($compra->created_at ? $compra->created_at->format('Y-m-d') : '—');
  $cmpFechaIngreso = $compra->fecha_ingreso
      ? \Illuminate\Support\Carbon::parse($compra->fecha_ingreso)->format('d/m/Y')
      : ($compra->created_at ? $compra->created_at->format('d/m/Y') . ' · ' . $compra->created_at->format('g:i A') : '—');
  $cmpModoDoc       = ($compra->modo_documento ?? 'fisico') === 'dte' ? 'DTE' : 'Físico';
  $cmpCodigoGen     = trim((string) ($compra->codigo_generacion ?? ''));
  $cmpOrdenCompra   = trim((string) ($compra->orden_compra ?? ''));
  $cmpRecibe        = trim((string) ($compra->recibe_bodega ?? ''));
  $cmpAdjuntoPath   = trim((string) ($compra->adjunto ?? ''));
  $cmpAdjuntoUrl    = ($cmpAdjuntoPath !== '' && file_exists(public_path($cmpAdjuntoPath))) ? asset($cmpAdjuntoPath) : null;

  $cmpSucursal = trim((string) ($compra->usuario->sucursal ?? '')) ?: 'Sucursal Central';
  $cmpBodega   = trim((string) ($compra->bodega ?? '')) ?: (\App\Models\Lote::where('compra_id', $compra->id)->value('bodega') ?: 'Bodega Principal');
  $cmpDestino  = $cmpSucursal . ' · ' . $cmpBodega;

  $cmpSumas      = (float) ($compra->sumas ?? $cmpItems->sum('subtotal'));
  $cmpIva        = (float) ($compra->iva ?? 0);
  $cmpPercepcion = (float) ($compra->percepcion ?? 0);
  $cmpRetencion  = (float) ($compra->retencion ?? 0);
  $cmpTotal      = (float) ($compra->total ?? max(0, $cmpSumas + $cmpIva + $cmpPercepcion - $cmpRetencion));

  $cmpPagado = $cmpEstado === 'completada' ? $cmpTotal : 0.0;
  $cmpSaldo  = $cmpEstado === 'pendiente' ? $cmpTotal : 0.0;

  $cmpCondLower = mb_strtolower($cmpCondicion);
  if (str_contains($cmpCondLower, 'contado')) {
      $cmpPlazo = 'Pago inmediato';
  } else {
      $cmpDias  = (int) ($compra->proveedor->dias_credito ?? 0);
      $cmpPlazo = 'Crédito' . ($cmpDias > 0 ? ' · ' . $cmpDias . ' días' : '');
  }

  $cmpNotas = trim((string) ($compra->notas ?? ''));
  $cmpNotas = $cmpNotas !== '' ? $cmpNotas : 'Sin observaciones registradas.';

  $cmpKardexProd = $cmpItems->first()->producto_id ?? null;
  $cmpKardexUrl  = $cmpKardexProd ? route('reportes.kardex', $cmpKardexProd) : route('reportes.kardex.buscar');
  $cmpUnidadesKardex = $cmpAnulada ? 0 : $cmpTotalUds;

  $cmpModo = $modo ?? 'pagina';
  $cmpInicial = trim((string) ($cmpNegocio !== '' ? $cmpNegocio : 'A'));
  $cmpInicial = mb_strtoupper(mb_substr($cmpInicial, 0, 1));
@endphp
<style>
  .cmpd-card {
    --cmpd-bg: #ffffff;
    --cmpd-bg-soft: #f8fafc;
    --cmpd-bg-soft2: #f1f5f9;
    --cmpd-border: #e2e8f0;
    --cmpd-border-soft: #f1f5f9;
    --cmpd-text: #0f172a;
    --cmpd-text2: #475569;
    --cmpd-muted: #64748b;
    --cmpd-muted2: #94a3b8;
    --cmpd-blue: #2563eb;
    --cmpd-blue-soft: rgba(37, 99, 235, .08);
    --cmpd-green: #059669;
    --cmpd-btn-bg: #ffffff;
    --cmpd-btn-dark-bg: #0f172a;
    --cmpd-btn-dark-text: #ffffff;
    --cmpd-btn-dark-border: #0f172a;
    --cmpd-shadow: 0 18px 48px rgba(15, 23, 42, .16);
    background: var(--cmpd-bg);
    color: var(--cmpd-text);
    border: 1px solid var(--cmpd-border);
    border-radius: 16px;
    box-shadow: var(--cmpd-shadow);
    width: 100%;
    max-width: 920px;
    margin: 0 auto;
    overflow: hidden;
    font-size: 13px;
    line-height: 1.45;
    text-align: left;
  }
  html.dark-mode .cmpd-card, body.dark-mode .cmpd-card {
    --cmpd-bg: #151b2b;
    --cmpd-bg-soft: #1a2234;
    --cmpd-bg-soft2: #1f2a3e;
    --cmpd-border: #2a3650;
    --cmpd-border-soft: #233049;
    --cmpd-text: #f1f5f9;
    --cmpd-text2: #cbd5e1;
    --cmpd-muted: #94a3b8;
    --cmpd-muted2: #64748b;
    --cmpd-blue: #60a5fa;
    --cmpd-blue-soft: rgba(96, 165, 250, .12);
    --cmpd-green: #34d399;
    --cmpd-btn-bg: #1c2538;
    --cmpd-btn-dark-bg: #334155;
    --cmpd-btn-dark-text: #f8fafc;
    --cmpd-btn-dark-border: #475569;
    --cmpd-shadow: 0 24px 60px rgba(0, 0, 0, .5);
  }

  .cmpd-head {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 16px; padding: 18px 22px 14px;
  }
  .cmpd-eyebrow {
    display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
    font-size: 12px; font-weight: 700; color: var(--cmpd-muted);
  }
  .cmpd-status {
    display: inline-flex; align-items: center; padding: 2px 9px; border-radius: 999px;
    font-size: 10.5px; font-weight: 800; line-height: 1.5; white-space: nowrap;
  }
  .cmpd-status-completada { color: #16a34a; background: rgba(22, 163, 74, .12); }
  .cmpd-status-pendiente  { color: #d97706; background: rgba(217, 119, 6, .14); }
  .cmpd-status-anulada    { color: #dc2626; background: rgba(220, 38, 38, .12); }
  .cmpd-recepcion { color: var(--cmpd-text2); font-weight: 700; }
  .cmpd-code {
    margin: 6px 0 4px; font-size: 24px; line-height: 1.1; font-weight: 900;
    letter-spacing: -.02em; color: var(--cmpd-text); word-break: break-word;
  }
  .cmpd-meta { font-size: 12px; color: var(--cmpd-muted); }
  .cmpd-meta strong { color: var(--cmpd-text); }
  .cmpd-dot { margin: 0 3px; color: var(--cmpd-muted2); }

  .cmpd-head-right { display: flex; align-items: flex-start; gap: 10px; flex-shrink: 0; }
  .cmpd-brand {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 52px; min-width: 104px; padding: 7px 14px;
    border: 1px solid var(--cmpd-border); border-radius: 12px; background: var(--cmpd-bg);
  }
  .cmpd-brand img { max-height: 38px; max-width: 150px; object-fit: contain; display: block; }
  .cmpd-brand-mark {
    width: 34px; height: 34px; border-radius: 8px; background: #2563eb; color: #fff;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 16px; font-weight: 900; flex-shrink: 0;
  }
  .cmpd-brand-name { font-size: 11.5px; font-weight: 900; line-height: 1.15; color: var(--cmpd-text); letter-spacing: -.01em; }
  .cmpd-brand-sub { font-size: 7.5px; font-weight: 800; letter-spacing: .14em; color: var(--cmpd-muted); margin-top: 2px; }
  .cmpd-x {
    width: 28px; height: 28px; border: none; background: transparent; color: var(--cmpd-muted);
    font-size: 22px; line-height: 1; cursor: pointer; text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;
  }
  .cmpd-x:hover { background: var(--cmpd-bg-soft2); color: var(--cmpd-text); }

  .cmpd-tabsbar {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 0 22px; border-bottom: 1px solid var(--cmpd-border);
  }
  .cmpd-tabs { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
  .cmpd-tab {
    border: none; background: transparent; padding: 10px 14px; margin-bottom: -1px;
    font-family: inherit; font-size: 12.5px; font-weight: 700; color: var(--cmpd-muted);
    cursor: pointer; border-radius: 9px 9px 0 0;
    display: inline-flex; align-items: center; gap: 6px;
    border-bottom: 2px solid transparent;
  }
  .cmpd-tab i { font-size: 11px; }
  .cmpd-tab:hover { color: var(--cmpd-text); background: var(--cmpd-bg-soft); }
  .cmpd-tab.is-active {
    color: var(--cmpd-text); background: var(--cmpd-bg-soft2);
    border-bottom-color: var(--cmpd-blue);
  }
  .cmpd-kardex {
    font-size: 12px; font-weight: 700; color: var(--cmpd-blue); text-decoration: none;
    display: inline-flex; align-items: center; gap: 5px; padding: 10px 0; white-space: nowrap;
  }
  .cmpd-kardex:hover { text-decoration: underline; }

  .cmpd-body { padding: 16px 22px 4px; }
  .cmpd-pane { display: none; }
  .cmpd-pane.is-active { display: block; }

  .cmpd-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 13px 20px; }
  .cmpd-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .cmpd-grid + .cmpd-grid, .cmpd-grid + .cmpd-grid-3 { margin-top: 14px; }
  .cmpd-field { min-width: 0; }
  .cmpd-lbl { display: block; font-size: 11px; font-weight: 600; color: var(--cmpd-muted); margin-bottom: 2px; }
  .cmpd-val { display: block; font-size: 13px; font-weight: 700; color: var(--cmpd-text); word-break: break-word; }
  .cmpd-sub { display: block; font-size: 11px; font-weight: 600; color: var(--cmpd-muted); margin-top: 1px; }
  .cmpd-copy {
    border: none; background: transparent; color: var(--cmpd-muted); cursor: pointer;
    padding: 2px 4px; margin-left: 2px; font-size: 12px; vertical-align: middle; border-radius: 5px;
  }
  .cmpd-copy:hover { background: var(--cmpd-bg-soft2); color: var(--cmpd-blue); }

  .cmpd-items-head {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    margin: 18px 0 8px; flex-wrap: wrap;
  }
  .cmpd-items-title {
    font-weight: 800; font-size: 13px; display: flex; align-items: center; gap: 6px;
    color: var(--cmpd-text); flex-wrap: wrap;
  }
  .cmpd-items-title > i { color: var(--cmpd-blue); }
  .cmpd-items-meta { color: var(--cmpd-muted); font-weight: 600; font-size: 12px; }
  .cmpd-link {
    border: none; background: none; padding: 0; color: var(--cmpd-blue);
    font-family: inherit; font-weight: 700; font-size: 12px; cursor: pointer;
  }
  .cmpd-link:hover { text-decoration: underline; }

  .cmpd-table-wrap { border: 1px solid var(--cmpd-border); border-radius: 10px; overflow-x: auto; }
  .cmpd-table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 700px; }
  .cmpd-table th {
    text-align: left; font-size: 10px; letter-spacing: .04em; text-transform: uppercase;
    color: var(--cmpd-muted); font-weight: 800; padding: 9px 10px;
    background: var(--cmpd-bg-soft); border-bottom: 1px solid var(--cmpd-border); white-space: nowrap;
  }
  .cmpd-table td { padding: 10px; border-bottom: 1px solid var(--cmpd-border-soft); vertical-align: middle; color: var(--cmpd-text); }
  .cmpd-table tbody tr:last-child td { border-bottom: none; }
  .cmpd-table tbody tr:hover td { background: var(--cmpd-bg-soft); }
  .cmpd-check { width: 16px; height: 16px; accent-color: #2563eb; cursor: pointer; vertical-align: middle; }
  .cmpd-check:disabled { cursor: not-allowed; opacity: .5; }
  .cmpd-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; color: var(--cmpd-text2); font-weight: 600; font-size: 11.5px; }
  .cmpd-prod { font-weight: 700; color: var(--cmpd-text); }
  .cmpd-prod-sub { font-size: 10.5px; color: var(--cmpd-muted); margin-top: 1px; }
  .cmpd-price { font-weight: 700; }
  .cmpd-margin { font-size: 10.5px; color: var(--cmpd-green); font-weight: 700; margin-top: 1px; white-space: nowrap; }
  .cmpd-subtotal { color: var(--cmpd-green); font-weight: 800; white-space: nowrap; }
  .cmpd-empty { text-align: center; padding: 26px 10px !important; color: var(--cmpd-muted); }

  .cmpd-foot {
    display: grid; grid-template-columns: 1.55fr 1fr; gap: 24px;
    align-items: start; padding: 16px 0 14px;
  }
  .cmpd-foot-info { font-size: 12px; color: var(--cmpd-text2); }
  .cmpd-info-line { margin-bottom: 4px; }
  .cmpd-info-line span { color: var(--cmpd-muted); }
  .cmpd-info-line strong { color: var(--cmpd-text); }
  .cmpd-note { font-size: 10.5px; color: var(--cmpd-muted2); margin: 8px 0 0; line-height: 1.45; }
  .cmpd-totals { font-size: 12px; }
  .cmpd-total-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 3px 0; color: var(--cmpd-text2); }
  .cmpd-total-row strong { color: var(--cmpd-text); }
  .cmpd-total-row.is-iva strong { color: var(--cmpd-blue); }
  .cmpd-total-final {
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
    border-top: 1px solid var(--cmpd-border); margin-top: 6px; padding-top: 8px; font-weight: 800;
  }
  .cmpd-total-final strong { font-size: 21px; font-weight: 900; color: var(--cmpd-green); letter-spacing: -.02em; }

  .cmpd-obs { margin-top: 6px; padding: 14px 0 16px; border-top: 1px solid var(--cmpd-border); }
  .cmpd-obs h3 { margin: 0 0 6px; font-size: 13px; font-weight: 800; color: var(--cmpd-text); }
  .cmpd-obs p { margin: 0 0 8px; font-size: 12px; color: var(--cmpd-text2); }
  .cmpd-audit {
    color: var(--cmpd-muted) !important; font-weight: 600;
    padding-top: 10px; border-top: 1px dashed var(--cmpd-border);
  }
  .cmpd-impact-line { display: block; font-size: 12px; color: var(--cmpd-text2); }
  .cmpd-impact-line strong { color: var(--cmpd-text); }
  .cmpd-impact-saldo { display: block; font-size: 11.5px; font-weight: 700; color: #d97706; margin-top: 2px; }

  .cmpd-actions {
    display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
    padding: 14px 22px 16px; border-top: 1px solid var(--cmpd-border); background: var(--cmpd-bg-soft);
  }
  .cmpd-btn {
    display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px;
    border-radius: 9px; border: 1px solid var(--cmpd-border); background: var(--cmpd-btn-bg);
    color: var(--cmpd-text); font-family: inherit; font-size: 12px; font-weight: 800;
    cursor: pointer; text-decoration: none; white-space: nowrap; transition: background .15s, border-color .15s;
  }
  .cmpd-btn:hover { background: var(--cmpd-bg-soft2); }
  .cmpd-btn-primary { background: #2563eb; border-color: #2563eb; color: #fff; }
  .cmpd-btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
  .cmpd-btn-danger { color: #dc2626; border-color: #fecaca; background: var(--cmpd-btn-bg); }
  .cmpd-btn-danger:hover { background: rgba(220, 38, 38, .08); }
  .cmpd-btn-dark { background: var(--cmpd-btn-dark-bg); border-color: var(--cmpd-btn-dark-border); color: var(--cmpd-btn-dark-text); }
  .cmpd-btn-dark:hover { background: #1e293b; }
  html.dark-mode .cmpd-btn-dark:hover, body.dark-mode .cmpd-btn-dark:hover { background: #475569; }
  .cmpd-btn[hidden] { display: none !important; }
  .cmpd-btn-push { margin-left: auto; }

  .cmpd-page { padding: 4px 0 28px; }
  .cmpd-page .cmpd-card { box-shadow: 0 12px 34px rgba(15, 23, 42, .10); }

  .cmpd-overlay {
    position: fixed; inset: 0; z-index: 10060; display: none;
    align-items: flex-start; justify-content: center; padding: 20px;
    overflow-y: auto; background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px);
  }
  .cmpd-overlay > .cmpd-modal-wrap { width: 100%; max-width: 920px; margin: auto; }
  @keyframes cmpd-slide-in-up {
    from { transform: translateY(110vh); }
    to   { transform: translateY(0); }
  }
  .cmpd-overlay .cmpd-card { transform: translateY(110vh); transition: transform .36s cubic-bezier(.22, 1, .36, 1); will-change: transform; }
  .cmpd-overlay.visible .cmpd-card { transform: translateY(0); }
  .cmpd-overlay .cmpd-card.cmpd-entering { animation: cmpd-slide-in-up .36s cubic-bezier(.22, 1, .36, 1) both; }
  .cmpd-loading {
    background: var(--cmpd-bg, #ffffff); color: #64748b; border-radius: 16px;
    padding: 46px 20px; text-align: center; font-weight: 700; font-size: 13px;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  @media (prefers-reduced-motion: reduce) { .cmpd-overlay .cmpd-card { transition: none; } .cmpd-overlay .cmpd-card.cmpd-entering { animation: none; } }

  @media (max-width: 860px) {
    .cmpd-grid, .cmpd-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .cmpd-foot { grid-template-columns: 1fr; gap: 14px; }
  }
  @media (max-width: 600px) {
    .cmpd-head { flex-direction: column; padding: 16px 16px 12px; }
    .cmpd-head-right { width: 100%; justify-content: space-between; }
    .cmpd-tabsbar { padding: 0 12px; }
    .cmpd-tabs { width: 100%; }
    .cmpd-tab { flex: 1; justify-content: center; padding: 9px 8px; }
    .cmpd-body { padding: 14px 16px 4px; }
    .cmpd-grid, .cmpd-grid-3 { grid-template-columns: 1fr; gap: 10px; }
    .cmpd-actions { padding: 12px 16px 14px; }
    .cmpd-code { font-size: 20px; }
    .cmpd-btn-push { margin-left: 0 !important; width: 100%; justify-content: center; }
  }
</style>

<div class="cmpd-card" data-cmpd-card
     data-anulada="{{ $cmpAnulada ? '1' : '0' }}"
     data-verificacion-url="{{ route('compras.verificacion', $compra->id) }}"
     data-anular-url="{{ route('compras.anular', $compra->id) }}">
  {{-- CABECERA --}}
  <div class="cmpd-head">
    <div class="cmpd-head-main">
      <div class="cmpd-eyebrow">
        <span>Comprobante de Compra</span>
        <span class="cmpd-status cmpd-status-{{ $cmpEstado }}">{{ $cmpEstadoLabel }}</span>
        <span class="cmpd-recepcion" data-cmpd-recepcion>Recepción: {{ $cmpVerificados }}/{{ $cmpTotalLineas }} verificados</span>
      </div>
      <h1 class="cmpd-code">{{ $compra->codigo }}</h1>
      <div class="cmpd-meta">
        Ingreso: {{ $cmpFechaIngreso }}<span class="cmpd-dot">·</span>Registrada por: <strong>{{ $cmpUsuario }}</strong>
      </div>
    </div>

    <div class="cmpd-head-right">
      <div class="cmpd-brand" title="{{ $cmpNegocio }}">
        @if($cmpLogoUrl)
          <img src="{{ $cmpLogoUrl }}" alt="{{ $cmpNegocio }}">
        @else
          <span class="cmpd-brand-mark">{{ $cmpInicial }}</span>
          <span>
            <span class="cmpd-brand-name">{{ \Illuminate\Support\Str::limit(mb_strtoupper($cmpNegocio), 14, '') }}</span>
            <span class="cmpd-brand-sub">POS &amp; RETAIL</span>
          </span>
        @endif
      </div>
      @if($cmpModo === 'modal')
        <button type="button" class="cmpd-x" onclick="cerrarDetalleCompra()" aria-label="Cerrar">&times;</button>
      @else
        <a href="{{ route('compras.index') }}" class="cmpd-x" aria-label="Volver a compras">&times;</a>
      @endif
    </div>
  </div>

  {{-- PESTAÑAS --}}
  <div class="cmpd-tabsbar">
    <div class="cmpd-tabs" role="tablist" aria-label="Detalle de la compra">
      <button type="button" class="cmpd-tab is-active" role="tab" aria-selected="true" data-cmpd-tab="resumen">
        <i class="fa-solid fa-table-list"></i> Resumen e ítems
      </button>
      <button type="button" class="cmpd-tab" role="tab" aria-selected="false" data-cmpd-tab="ficha">
        <i class="fa-solid fa-file-shield"></i> Ficha completa y auditoría
      </button>
    </div>
    <a href="{{ $cmpKardexUrl }}" target="_blank" rel="noopener" class="cmpd-kardex">
      Ver movimientos en Kardex <i class="fa-solid fa-arrow-up-right-from-square"></i>
    </a>
  </div>

  <div class="cmpd-body">
    {{-- TAB 1: RESUMEN E ÍTEMS --}}
    <div class="cmpd-pane is-active" data-cmpd-pane="resumen" role="tabpanel">
      <div class="cmpd-grid">
        <div class="cmpd-field">
          <span class="cmpd-lbl">Documento</span>
          <span class="cmpd-val">
            {{ $cmpDocLabel }}
            <button type="button" class="cmpd-copy" data-cmpd-copy="{{ $cmpDocCopy }}" title="Copiar documento" aria-label="Copiar documento">
              <i class="fa-regular fa-copy"></i>
            </button>
          </span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Proveedor</span>
          <span class="cmpd-val">{{ $cmpProveedor }}</span>
          @if($cmpProvDoc)<span class="cmpd-sub">{{ $cmpProvDoc }}</span>@endif
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Registrada por</span>
          <span class="cmpd-val">{{ $cmpUsuario }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Condición de la compra</span>
          <span class="cmpd-val">{{ $cmpCondicion }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Fecha Compra</span>
          <span class="cmpd-val">{{ $cmpFechaCompra }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Fecha de Ingreso</span>
          <span class="cmpd-val">{{ $cmpFechaIngreso }}</span>
        </div>
        <div class="cmpd-field" style="grid-column: span 2">
          <span class="cmpd-lbl">Concepto</span>
          <span class="cmpd-val">{{ $cmpConcepto }}</span>
        </div>
      </div>

      <div class="cmpd-items-head">
        <div class="cmpd-items-title">
          <i class="fa-solid fa-cubes"></i> Ítems Ingresados al Inventario
          <span class="cmpd-items-meta">· {{ $cmpTotalLineas }} {{ $cmpTotalLineas === 1 ? 'línea' : 'líneas' }} · {{ $cmpTotalUds }} uds</span>
        </div>
        @if(!$cmpAnulada && $cmpTotalLineas > 0)
          <button type="button" class="cmpd-link" data-cmpd-toggle-all>
            {{ ($cmpTotalLineas > 0 && $cmpVerificados === $cmpTotalLineas) ? 'Desmarcar verificación' : 'Marcar todos' }}
          </button>
        @endif
      </div>

      <div class="cmpd-table-wrap">
        <table class="cmpd-table">
          <thead>
            <tr>
              <th style="width:44px; text-align:center">OK</th>
              <th style="width:64px">Cant.</th>
              <th style="width:86px">Código</th>
              <th>Descripción</th>
              <th style="width:96px">Presentación</th>
              <th style="width:90px; text-align:right">Costo</th>
              <th style="width:100px; text-align:right">Precio</th>
              <th style="width:100px; text-align:right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @forelse($cmpItems as $item)
              @php
                $costo     = (float) $item->precio_unitario;
                $costoIva  = (float) ($item->costo_iva ?: $costo);
                $precio    = (float) $item->precio_venta;
                $margen    = $precio > 0 ? (($precio - $costoIva) / $precio) * 100 : 0.0;
                $codigo    = $item->producto->sku ?? null;
                if (!$codigo) $codigo = $item->producto->codigo_barras ?? null;
                if (!$codigo) $codigo = '#' . $item->producto_id;
                $esExento  = (bool) ($item->producto->exento ?? false);
                $present   = trim((string) ($item->presentacion ?? '')) ?: 'Unidad';
              @endphp
              <tr data-cmpd-item="{{ $item->id }}">
                <td style="text-align:center">
                  <input type="checkbox" class="cmpd-check" data-cmpd-check
                         aria-label="Verificar {{ $item->nombre_producto }}"
                         @checked((bool) ($item->verificado ?? false))
                         @disabled($cmpAnulada)>
                </td>
                <td>{{ (int) $item->cantidad }}</td>
                <td class="cmpd-mono">{{ $codigo }}</td>
                <td>
                  <div class="cmpd-prod">{{ $item->nombre_producto }}</div>
                  <div class="cmpd-prod-sub">{{ $esExento ? 'Exento de IVA' : 'Gravado 13%' }}</div>
                </td>
                <td>{{ $present }}</td>
                <td style="text-align:right; white-space:nowrap">{{ $cmpSimbolo }}{{ number_format($costo, 2) }}</td>
                <td style="text-align:right; white-space:nowrap">
                  <div class="cmpd-price">{{ $cmpSimbolo }}{{ number_format($precio, 2) }}</div>
                  <div class="cmpd-margin">Margen {{ number_format($margen, 0) }}%</div>
                </td>
                <td style="text-align:right" class="cmpd-subtotal">{{ $cmpSimbolo }}{{ number_format((float) $item->subtotal, 2) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="cmpd-empty">
                  <i class="fa-solid fa-box-open"></i> Sin ítems registrados en esta compra.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="cmpd-foot">
        <div class="cmpd-foot-info">
          <div class="cmpd-info-line"><span>Bodega destino:</span> <strong>{{ $cmpDestino }}</strong></div>
          <div class="cmpd-info-line"><span>Notas:</span> {{ $cmpNotas }}</div>
          @if($cmpAdjuntoUrl)
            <div class="cmpd-info-line"><span>Factura adjunta:</span> <a href="{{ $cmpAdjuntoUrl }}" target="_blank" rel="noopener">{{ basename($cmpAdjuntoPath) }}</a></div>
          @endif
          <p class="cmpd-note">Los subtotales por línea muestran costo neto sin IVA; el impuesto se detalla en el resumen derecho.</p>
        </div>
        <div class="cmpd-totals">
          <div class="cmpd-total-row"><span>Sumas (sin IVA):</span><strong>{{ $cmpSimbolo }}{{ number_format($cmpSumas, 2) }}</strong></div>
          <div class="cmpd-total-row is-iva"><span>IVA (13%):</span><strong>{{ $cmpSimbolo }}{{ number_format($cmpIva, 2) }}</strong></div>
          @if($cmpPercepcion > 0)
            <div class="cmpd-total-row"><span>Percepción:</span><strong>{{ $cmpSimbolo }}{{ number_format($cmpPercepcion, 2) }}</strong></div>
          @endif
          @if($cmpRetencion > 0)
            <div class="cmpd-total-row"><span>Retención:</span><strong>-{{ $cmpSimbolo }}{{ number_format($cmpRetencion, 2) }}</strong></div>
          @endif
          <div class="cmpd-total-final">
            <span>TOTAL COMPRA:</span>
            <strong>{{ $cmpSimbolo }}{{ number_format($cmpTotal, 2) }}</strong>
          </div>
        </div>
      </div>
    </div>

    {{-- TAB 2: FICHA COMPLETA Y AUDITORÍA --}}
    <div class="cmpd-pane" data-cmpd-pane="ficha" role="tabpanel">
      <div class="cmpd-grid">
        <div class="cmpd-field">
          <span class="cmpd-lbl">Documento</span>
          <span class="cmpd-val">
            {{ $cmpDocLabel }}
            <button type="button" class="cmpd-copy" data-cmpd-copy="{{ $cmpDocCopy }}" title="Copiar documento" aria-label="Copiar documento">
              <i class="fa-regular fa-copy"></i>
            </button>
          </span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Proveedor</span>
          <span class="cmpd-val">{{ $cmpProveedor }}</span>
          @if($cmpProvDoc)<span class="cmpd-sub">{{ $cmpProvDoc }}</span>@endif
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Registrada por</span>
          <span class="cmpd-val">{{ $cmpUsuario }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Condición de la compra</span>
          <span class="cmpd-val">{{ $cmpCondicion }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Fecha Compra</span>
          <span class="cmpd-val">{{ $cmpFechaCompra }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Fecha de Ingreso</span>
          <span class="cmpd-val">{{ $cmpFechaIngreso }}</span>
        </div>
        <div class="cmpd-field" style="grid-column: span 2">
          <span class="cmpd-lbl">Concepto</span>
          <span class="cmpd-val">{{ $cmpConcepto }}</span>
        </div>
      </div>

      <div class="cmpd-grid cmpd-grid-3" style="margin-top:16px; padding-top:14px; border-top:1px solid var(--cmpd-border)">
        <div class="cmpd-field">
          <span class="cmpd-lbl">Bodega / Sucursal destino</span>
          <span class="cmpd-val">{{ $cmpDestino }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Impacto financiero</span>
          <span class="cmpd-impact-line">Pagado: <strong>{{ $cmpSimbolo }}{{ number_format($cmpPagado, 2) }}</strong></span>
          <span class="cmpd-impact-saldo">Saldo pendiente: {{ $cmpSimbolo }}{{ number_format($cmpSaldo, 2) }}</span>
        </div>
        <div class="cmpd-field">
          <span class="cmpd-lbl">Vencimiento / Plazo</span>
          <span class="cmpd-val">{{ $cmpPlazo }}</span>
        </div>
      </div>

      <div class="cmpd-grid" style="margin-top:16px; padding-top:14px; border-top:1px solid var(--cmpd-border)">
        <div class="cmpd-field">
          <span class="cmpd-lbl">Tipo de comprobante</span>
          <span class="cmpd-val">{{ $cmpModoDoc }}@if($cmpModoDoc === 'DTE' && $cmpCodigoGen) · {{ $cmpCodigoGen }}@endif</span>
        </div>
        @if($cmpOrdenCompra !== '')
          <div class="cmpd-field">
            <span class="cmpd-lbl">Orden de Compra (OC)</span>
            <span class="cmpd-val">{{ $cmpOrdenCompra }}</span>
          </div>
        @endif
        @if($cmpRecibe !== '')
          <div class="cmpd-field">
            <span class="cmpd-lbl">Recibe en bodega</span>
            <span class="cmpd-val">{{ $cmpRecibe }}</span>
          </div>
        @endif
        @if($cmpAdjuntoUrl)
          <div class="cmpd-field">
            <span class="cmpd-lbl">Factura adjunta</span>
            <span class="cmpd-val"><a href="{{ $cmpAdjuntoUrl }}" target="_blank" rel="noopener">Abrir archivo adjunto</a></span>
          </div>
        @endif
      </div>

      <div class="cmpd-obs">
        <h3>Observaciones de recepción y auditoría</h3>
        <p>{{ $cmpNotas }}</p>
        <p class="cmpd-audit" data-cmpd-audit data-unidades="{{ $cmpUnidadesKardex }}">
          Líneas verificadas físicamente: {{ $cmpVerificados }} de {{ $cmpTotalLineas }} · Total unidades afectadas en Kardex: {{ $cmpUnidadesKardex }}
        </p>
      </div>
    </div>
  </div>

  {{-- ACCIONES --}}
  <div class="cmpd-actions">
    <a href="{{ route('compras.pdf', $compra->id) }}" target="_blank" rel="noopener" class="cmpd-btn cmpd-btn-primary">
      <i class="fa-solid fa-print"></i> Imprimir Comprobante PDF
    </a>
    <button type="button" class="cmpd-btn" data-cmpd-goto="ficha">
      <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Ficha Completa
    </button>
    <button type="button" class="cmpd-btn" data-cmpd-goto="resumen" hidden>
      <i class="fa-solid fa-table-list"></i> Ver Tabla de Ítems
    </button>
    @if($compra->estado === 'completada')
      <button type="button" class="cmpd-btn cmpd-btn-danger" data-cmpd-anular>
        <i class="fa-solid fa-ban"></i> Anular
      </button>
    @endif
    @if($cmpModo === 'modal')
      <button type="button" class="cmpd-btn cmpd-btn-dark cmpd-btn-push" onclick="cerrarDetalleCompra()">Cerrar</button>
    @else
      <a href="{{ route('compras.index') }}" class="cmpd-btn cmpd-btn-dark cmpd-btn-push">Cerrar</a>
    @endif
  </div>
</div>
