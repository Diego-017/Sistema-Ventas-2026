@extends('layouts.main')
@section('title', 'Cargas de inventario')

@section('content')
<style>
.ci-breadcrumb { display:flex; align-items:center; gap:8px; font-size:.9rem; color:#64748b; margin-bottom:6px; }
.ci-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.ci-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .ci-breadcrumb .cur, body.dark-mode .ci-breadcrumb .cur { color:#f1f5f9; }
.ci-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 1px 3px rgba(15,23,42,.04); }
html.dark-mode .ci-card, body.dark-mode .ci-card { background:#1a1e29; border-color:#2c3244; }
.ci-filter { padding:16px 18px; margin-bottom:18px; }
.ci-filter-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)) auto; gap:12px; align-items:end; }
@media (max-width: 1100px) { .ci-filter-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 640px) { .ci-filter-grid { grid-template-columns: 1fr; } }
.ci-lbl { display:block; font-size:.78rem; font-weight:800; color:#334155; margin-bottom:5px; }
html.dark-mode .ci-lbl, body.dark-mode .ci-lbl { color:#cbd5e1; }
.ci-input { width:100%; height:40px; border:1px solid #d7dde7; border-radius:8px; padding:0 12px; font-size:.86rem; background:#fff; color:#0f172a; outline:none; }
.ci-input:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.10); }
html.dark-mode .ci-input, body.dark-mode .ci-input { background:#111622; color:#f1f5f9; border-color:#3a4258; color-scheme:dark; }
.ci-btn { display:inline-flex; align-items:center; gap:8px; border:none; border-radius:8px; padding:10px 16px; font-weight:800; font-size:.84rem; cursor:pointer; text-decoration:none; white-space:nowrap; }
.ci-btn-primary { background:#0284c7; color:#fff; }
.ci-btn-primary:hover { background:#0369a1; color:#fff; }
.ci-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; }
.ci-btn-ghost:hover { background:#f8fafc; }
html.dark-mode .ci-btn-ghost, body.dark-mode .ci-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
.ci-toolbar { padding:14px 18px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .ci-toolbar, body.dark-mode .ci-toolbar { border-bottom-color:#2c3244; }
.ci-search { display:flex; align-items:center; gap:10px; }
.ci-search-lbl { font-weight:700; color:#334155; font-size:.86rem; }
html.dark-mode .ci-search-lbl, body.dark-mode .ci-search-lbl { color:#cbd5e1; }
.ci-table-wrap { overflow-x:auto; }
.ci-table { width:100%; border-collapse:collapse; font-size:.84rem; min-width:980px; }
.ci-table th { background:#f8fafc; color:#475569; font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.04em; padding:12px 14px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .ci-table th, body.dark-mode .ci-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.ci-table td { padding:12px 14px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
html.dark-mode .ci-table td, body.dark-mode .ci-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.ci-table tbody tr:hover { background:#f8fafc; }
html.dark-mode .ci-table tbody tr:hover, body.dark-mode .ci-table tbody tr:hover { background:#1f2533; }
.ci-badge { display:inline-flex; align-items:center; padding:4px 10px; border-radius:999px; font-size:.7rem; font-weight:800; }
.ci-badge-ok { background:#ecfdf5; color:#059669; }
.ci-badge-off { background:#fef2f2; color:#dc2626; }
html.dark-mode .ci-badge-ok, body.dark-mode .ci-badge-ok { background:#0f2f26; color:#34d399; }
html.dark-mode .ci-badge-off, body.dark-mode .ci-badge-off { background:#3b1a1a; color:#fca5a5; }
.ci-id { color:#0284c7; font-weight:800; }
.ci-money { font-weight:800; color:#0f172a; white-space:nowrap; }
html.dark-mode .ci-money, body.dark-mode .ci-money { color:#f1f5f9; }
.ci-actions { white-space:nowrap; text-align:right; }
.ci-action { border:1px solid #dbe3ee; background:#fff; color:#334155; border-radius:7px; padding:6px 10px; font-size:.74rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }
.ci-action:hover { background:#f8fafc; }
.ci-action-view { color:#0369a1; border-color:#bae6fd; background:#f0f9ff; }
.ci-action-del { color:#dc2626; border-color:#fecaca; background:#fef2f2; }
html.dark-mode .ci-action, body.dark-mode .ci-action { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
html.dark-mode .ci-action-view, body.dark-mode .ci-action-view { background:#172b47; color:#7dd3fc; border-color:#1e4d78; }
html.dark-mode .ci-action-del, body.dark-mode .ci-action-del { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }
.ci-empty { padding:40px 18px; text-align:center; color:#94a3b8; }
.ci-empty i { font-size:2rem; display:block; margin-bottom:10px; opacity:.35; }
.ci-footer { padding:14px 18px; border-top:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .ci-footer, body.dark-mode .ci-footer { border-top-color:#2c3244; }
.ci-page-info { font-size:.8rem; color:#64748b; }

/* modal detalle */
.ci-modal-backdrop { position:fixed; inset:0; background:rgba(15,23,42,.55); z-index:9999; display:none; align-items:center; justify-content:center; padding:16px; overflow-y:auto; }
.ci-modal { background:#fff; border-radius:14px; width:100%; max-width:980px; box-shadow:0 20px 50px rgba(15,23,42,.28); overflow:hidden; border:1px solid #e5e9f2; }
html.dark-mode .ci-modal, body.dark-mode .ci-modal { background:#1a1e29; border-color:#2c3244; color:#f1f5f9; }
.ci-modal-head { padding:16px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:10px; }
html.dark-mode .ci-modal-head, body.dark-mode .ci-modal-head { border-bottom-color:#2c3244; }
.ci-modal-head h3 { margin:0; font-size:1.1rem; font-weight:800; color:#0f172a; }
html.dark-mode .ci-modal-head h3, body.dark-mode .ci-modal-head h3 { color:#f1f5f9; }
.ci-modal-close { background:none; border:none; font-size:1.5rem; line-height:1; color:#94a3b8; cursor:pointer; }
.ci-modal-body { padding:18px 20px; }
.ci-det-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:14px 18px; margin-bottom:18px; }
@media (max-width: 800px) { .ci-det-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
.ci-det-lbl { display:block; font-size:.72rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.04em; margin-bottom:4px; }
.ci-det-val { font-size:.9rem; font-weight:700; color:#0f172a; }
html.dark-mode .ci-det-val, body.dark-mode .ci-det-val { color:#f1f5f9; }
.ci-modal-foot { padding:14px 20px; border-top:1px solid #eef2f7; display:flex; justify-content:flex-end; gap:10px; background:#fafbfd; }
html.dark-mode .ci-modal-foot, body.dark-mode .ci-modal-foot { background:#151a25; border-top-color:#2c3244; }
</style>

<div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:16px; flex-wrap:wrap;">
  <div>
    <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0; display:flex; align-items:center; gap:10px;">
      <i class="fa-solid fa-boxes-packing"></i> Cargas de inventario
    </h1>
    <p style="margin:5px 0 0; color:#64748b; font-size:.9rem;">Registra ingresos de inventario inicial, remisiones o traslados y actualiza el stock automáticamente.</p>
  </div>
  <div class="ci-breadcrumb">
    <a href="{{ route('dashboard') }}">Inicio</a>
    <span>/</span>
    <span class="cur">Cargas de inventario</span>
  </div>
</div>

<div class="ci-card ci-filter">
  <form method="GET" action="{{ route('inventario.cargas.index') }}">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <div class="ci-filter-grid">
      <div>
        <label class="ci-lbl">Desde</label>
        <input type="date" name="desde" class="ci-input" value="{{ request('desde') }}">
      </div>
      <div>
        <label class="ci-lbl">Hasta</label>
        <input type="date" name="hasta" class="ci-input" value="{{ request('hasta') }}">
      </div>
      <div>
        <label class="ci-lbl">Sucursal</label>
        <select name="sucursal" class="ci-input">
          <option value="">Todas</option>
          @foreach($sucursales as $suc)
            <option value="{{ $suc }}" {{ request('sucursal') === $suc ? 'selected' : '' }}>{{ $suc }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="ci-lbl">Mostrar</label>
        <select name="per_page" class="ci-input" onchange="this.form.submit()">
          @foreach([10,25,50,100] as $n)
            <option value="{{ $n }}" {{ (int)$perPage === $n ? 'selected' : '' }}>{{ $n }} registros</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex; gap:8px; align-items:flex-end;">
        <button type="submit" class="ci-btn ci-btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Mostrar</button>
        @if(request()->hasAny(['desde','hasta','sucursal','q']) && (request('desde') || request('hasta') || request('sucursal') || request('q')))
          <a href="{{ route('inventario.cargas.index') }}" class="ci-btn ci-btn-ghost">Limpiar</a>
        @endif
      </div>
    </div>
  </form>
</div>

<div class="ci-card" style="overflow:visible;">
  <div class="ci-toolbar">
    <form method="GET" action="{{ route('inventario.cargas.index') }}" class="ci-search">
      <input type="hidden" name="desde" value="{{ request('desde') }}">
      <input type="hidden" name="hasta" value="{{ request('hasta') }}">
      <input type="hidden" name="sucursal" value="{{ request('sucursal') }}">
      <input type="hidden" name="per_page" value="{{ $perPage }}">
      <span class="ci-search-lbl">Buscar:</span>
      <input type="search" name="q" value="{{ request('q') }}" class="ci-input" style="width:280px; max-width:100%;" placeholder="Código, concepto, usuario, tipo...">
      <button type="submit" class="ci-btn ci-btn-ghost" style="padding:10px 12px;" title="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>

    <a href="{{ route('inventario.cargas.create') }}" class="ci-btn ci-btn-primary">
      <i class="fa-solid fa-plus"></i> Carga de Inventario
    </a>
  </div>

  <div class="ci-table-wrap">
    <table class="ci-table">
      <thead>
        <tr>
          <th style="width:90px">ID</th>
          <th style="width:110px">Fecha</th>
          <th style="width:90px">Hora</th>
          <th>Registrado por</th>
          <th style="width:150px">Tipo</th>
          <th>Concepto</th>
          <th style="text-align:right; width:120px">Total</th>
          <th style="width:100px">Estado</th>
          <th style="text-align:right; width:140px">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($cargas as $c)
          @php
            $tipoLabel = $c->tipo_label;
            $esAnulada = $c->estado === 'anulada';
          @endphp
          <tr>
            <td><span class="ci-id">#{{ $c->id }}</span></td>
            <td style="white-space:nowrap">{{ $c->created_at ? $c->created_at->format('d-m-Y') : '—' }}</td>
            <td style="white-space:nowrap; color:#64748b">{{ $c->created_at ? $c->created_at->format('g:i A') : '—' }}</td>
            <td>{{ $c->usuario->nombre ?? 'Sistema' }}</td>
            <td style="font-weight:700; font-size:.78rem;">{{ $tipoLabel }}</td>
            <td>{{ $c->concepto }}</td>
            <td style="text-align:right" class="ci-money">${{ number_format((float)$c->total, 2) }}</td>
            <td>
              <span class="ci-badge {{ $esAnulada ? 'ci-badge-off' : 'ci-badge-ok' }}">{{ $esAnulada ? 'Anulada' : 'Activa' }}</span>
            </td>
            <td class="ci-actions">
              <button type="button" class="ci-action ci-action-view" onclick="verCarga({{ $c->id }})">
                <i class="fa-solid fa-eye"></i> Ver
              </button>
              @if(!$esAnulada)
                <form method="POST" action="{{ route('inventario.cargas.anular', $c->id) }}" style="display:inline" onsubmit="return confirm('¿Anular esta carga? Se descontará el stock cargado (sin bajar de 0).')">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="ci-action ci-action-del" title="Anular carga"><i class="fa-solid fa-ban"></i></button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9">
              <div class="ci-empty">
                <i class="fa-solid fa-boxes-packing"></i>
                No hay cargas de inventario registradas con los filtros seleccionados.
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="ci-footer">
    <div class="ci-page-info">
      @if($cargas->total() > 0)
        Mostrando {{ $cargas->firstItem() }} a {{ $cargas->lastItem() }} de {{ $cargas->total() }} registros
      @else
        Mostrando 0 registros
      @endif
    </div>
    <div>{{ $cargas->links() }}</div>
  </div>
</div>

{{-- MODAL VER CARGA --}}
<div id="modalVerCarga" class="ci-modal-backdrop" onclick="if(event.target===this)cerrarVerCarga()">
  <div class="ci-modal">
    <div class="ci-modal-head">
      <h3><i class="fa-solid fa-boxes-packing" style="color:#0284c7"></i> Detalle de Carga #<span id="vcId"></span></h3>
      <button type="button" class="ci-modal-close" onclick="cerrarVerCarga()">&times;</button>
    </div>
    <div class="ci-modal-body">
      <div class="ci-det-grid">
        <div><span class="ci-det-lbl">Fecha</span><div class="ci-det-val" id="vcFecha">—</div></div>
        <div><span class="ci-det-lbl">Hora</span><div class="ci-det-val" id="vcHora">—</div></div>
        <div><span class="ci-det-lbl">Registrado por</span><div class="ci-det-val" id="vcUsuario">—</div></div>
        <div><span class="ci-det-lbl">Tipo</span><div class="ci-det-val" id="vcTipo">—</div></div>
        <div><span class="ci-det-lbl">Concepto</span><div class="ci-det-val" id="vcConcepto">—</div></div>
        <div><span class="ci-det-lbl">Sucursal</span><div class="ci-det-val" id="vcSucursal">—</div></div>
        <div><span class="ci-det-lbl">Estado</span><div class="ci-det-val" id="vcEstado">—</div></div>
        <div><span class="ci-det-lbl">Total</span><div class="ci-det-val" id="vcTotal">—</div></div>
      </div>

      <div class="ci-table-wrap" style="border:1px solid #e5e9f2; border-radius:10px; overflow:hidden;">
        <table class="ci-table" style="min-width:900px; margin:0;">
          <thead>
            <tr>
              <th>Producto</th>
              <th style="width:90px; text-align:center">Cantidad</th>
              <th style="width:110px">Presentación</th>
              <th style="width:100px; text-align:right">Costo</th>
              <th style="width:110px; text-align:right">Costo IVA</th>
              <th style="width:100px; text-align:right">Subtotal</th>
              <th style="width:110px; text-align:right">Precio Venta</th>
              <th style="width:110px">Lote</th>
              <th style="width:120px">Vencimiento</th>
            </tr>
          </thead>
          <tbody id="vcItems">
            <tr><td colspan="9" style="text-align:center; color:#94a3b8; padding:18px;">Sin detalle.</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="ci-modal-foot">
      <button type="button" class="ci-btn ci-btn-ghost" onclick="cerrarVerCarga()">Cerrar</button>
    </div>
  </div>
</div>

<script>
function cerrarVerCarga() {
  const m = document.getElementById('modalVerCarga');
  if (m) m.style.display = 'none';
}
async function verCarga(id) {
  const m = document.getElementById('modalVerCarga');
  const tbody = document.getElementById('vcItems');
  tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; color:#64748b; padding:18px;">Cargando...</td></tr>';
  m.style.display = 'flex';
  try {
    const res = await fetch('{{ url("/inventario/cargas") }}/' + id, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    if (!res.ok || !data.ok) throw new Error(data.error || 'No se pudo cargar el detalle.');
    const c = data.carga;
    const dt = c.created_at ? new Date(c.created_at) : null;
    document.getElementById('vcId').textContent = c.id;
    document.getElementById('vcFecha').textContent = dt ? dt.toLocaleDateString('es-SV') : '—';
    document.getElementById('vcHora').textContent = dt ? dt.toLocaleTimeString('es-SV', { hour: 'numeric', minute: '2-digit' }) : '—';
    document.getElementById('vcUsuario').textContent = c.usuario?.nombre || 'Sistema';
    document.getElementById('vcTipo').textContent = (c.tipo || '').replace(/_/g, ' ').toUpperCase();
    document.getElementById('vcConcepto').textContent = c.concepto || '—';
    document.getElementById('vcSucursal').textContent = c.sucursal || '—';
    document.getElementById('vcEstado').textContent = c.estado === 'anulada' ? 'Anulada' : 'Activa';
    document.getElementById('vcTotal').textContent = '$' + Number(c.total || 0).toFixed(2);

    const items = Array.isArray(c.items) ? c.items : [];
    if (!items.length) {
      tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; color:#94a3b8; padding:18px;">Esta carga no tiene detalle.</td></tr>';
      return;
    }
    tbody.innerHTML = items.map(it => {
      const venc = it.vencimiento ? String(it.vencimiento).slice(0, 10) : '—';
      return '<tr>'
        + '<td><strong>' + escapeHtml(it.nombre_producto || '') + '</strong></td>'
        + '<td style="text-align:center; font-weight:700;">' + Number(it.cantidad || 0) + '</td>'
        + '<td>' + escapeHtml(it.presentacion || 'Unidad') + '</td>'
        + '<td style="text-align:right">$' + Number(it.costo || 0).toFixed(2) + '</td>'
        + '<td style="text-align:right">$' + Number(it.costo_iva || 0).toFixed(4) + '</td>'
        + '<td style="text-align:right; font-weight:700;">$' + Number(it.subtotal || 0).toFixed(2) + '</td>'
        + '<td style="text-align:right">$' + Number(it.precio_venta || 0).toFixed(2) + '</td>'
        + '<td>' + escapeHtml(it.lote || '—') + '</td>'
        + '<td>' + escapeHtml(venc) + '</td>'
        + '</tr>';
    }).join('');
  } catch (err) {
    tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; color:#dc2626; padding:18px;">' + escapeHtml(err.message || 'Error al cargar el detalle.') + '</td></tr>';
  }
}
function escapeHtml(str) {
  return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') cerrarVerCarga();
});
</script>
@endsection
