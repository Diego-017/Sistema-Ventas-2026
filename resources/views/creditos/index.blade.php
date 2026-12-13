@extends('layouts.main')
@section('title','Créditos')
@section('content')

@push('head')
<style>
  .cred-page-head { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
  .cred-title { font-size:1.8rem; font-weight:800; color:#2563eb; margin:0; display:flex; align-items:center; gap:10px; }
  .cred-breadcrumb { font-size:.9rem; color:#64748b; font-weight:600; }
  .cred-breadcrumb a { color:#2563eb; text-decoration:none; }
  .cred-breadcrumb a:hover { text-decoration:underline; }

  .cred-card { border-radius:6px; border:1px solid #e5e7eb; background:#fff; overflow:visible; }
  .cred-card-inner { padding:16px 16px 0; }
  .cred-sucursal { width:340px; max-width:100%; height:42px; border-radius:4px; font-weight:700; color:#334155; background:#fff; border:1px solid #cbd5e1; }

  .cred-banner { display:flex; align-items:center; gap:16px; margin-top:16px; padding:18px 22px; border-radius:5px;
    background:#1597ab; color:#fff; }
  .cred-banner-icon { width:52px; height:42px; flex:0 0 auto; border-radius:6px; background:rgba(255,255,255,.18);
    display:flex; align-items:center; justify-content:center; font-size:1.35rem; }
  .cred-banner-label { font-size:.95rem; font-weight:600; color:rgba(255,255,255,.92); }
  .cred-banner-amount { font-size:1.35rem; font-weight:800; color:#fff; margin-top:2px; }

  .cred-search-row { display:flex; justify-content:flex-end; align-items:center; gap:10px; padding:16px 0 10px; border-top:1px solid #e5e7eb; margin-top:16px; }
  .cred-search-row label { font-weight:600; color:#475569; margin:0; }
  .cred-search-input { width:230px; max-width:100%; }

  .cred-table-wrap { width:100%; overflow-x:auto; }
  .cred-table { width:100%; min-width:860px; border-collapse:collapse; }
  .cred-table th { background:#fff; color:#1e293b; font-weight:800; font-size:.82rem; text-transform:none; letter-spacing:0;
    padding:12px 14px; border-bottom:1px solid #e5e7eb; border-top:1px solid #e5e7eb; white-space:nowrap; text-align:left; }
  .cred-table th:first-child, .cred-table td:first-child { min-width:240px; }
  .cred-table td { padding:11px 14px; border-bottom:1px solid #eef2f7; font-size:.9rem; color:#0f172a; vertical-align:middle; }
  .cred-table td.cred-right { text-align:right; }
  .cred-table tbody tr:hover td { background:#f8fafc; }
  .cred-table tfoot td { padding:12px 14px; border-top:1px solid #e5e7eb; border-bottom:none; background:#fff;
    font-size:.82rem; font-weight:800; color:#1e293b; white-space:nowrap; }
  .cred-sort { display:flex; align-items:center; justify-content:space-between; gap:10px; width:100%;
    color:inherit; text-decoration:none; font-weight:800; }
  .cred-sort i { color:#94a3b8; font-size:.78rem; }
  .cred-sort:hover i { color:#2563eb; }
  .cred-sort.active i { color:#2563eb; }
  .cred-sub { font-size:.72rem; color:#64748b; margin-top:2px; font-weight:600; }
  .cred-badge { display:inline-block; margin-left:6px; padding:1px 7px; border-radius:10px; font-size:.68rem; font-weight:800; }
  .cred-badge.danger { background:#fee2e2; color:#b91c1c; }
  .cred-badge.warning { background:#fef3c7; color:#b45309; }
  .cred-badge.success { background:#dcfce7; color:#15803d; }
  .cred-paid { color:#0f9d58; font-weight:700; }
  .cred-negative { color:#dc2626; }
  .cred-zero { color:#15803d; }

  .cred-menu { position:relative; display:inline-block; width:100%; }
  .cred-menu-btn { width:100%; background:#0d6efd; color:#fff; border:1px solid #0a58ca; border-radius:4px; padding:8px 12px;
    font-weight:800; font-size:.9rem; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; }
  .cred-menu-btn:hover { background:#0b5ed7; }
  .cred-menu-panel { display:none; position:fixed; top:0; left:0; z-index:10050; min-width:215px;
    background:#fff; border:1px solid #e2e8f0; border-radius:6px; box-shadow:0 10px 28px rgba(15,23,42,.18); padding:5px; }
  .cred-menu.open .cred-menu-panel { display:block; }
  .cred-menu-item { display:flex; align-items:center; gap:9px; width:100%; padding:9px 11px; border:0; background:none;
    color:#334155; font-size:.86rem; font-weight:600; text-decoration:none; border-radius:4px; cursor:pointer; text-align:left; }
  .cred-menu-item:hover { background:#f1f5f9; color:#0d6efd; }
  .cred-menu-item i { width:16px; text-align:center; color:#64748b; }
  .cred-empty { text-align:center; padding:48px 16px; color:#64748b; }
  .cred-empty i { display:block; font-size:2rem; opacity:.4; margin-bottom:8px; }

  body.dark-mode .cred-title, body.monochrome-mode .cred-title { color:#60a5fa; }
  body.dark-mode .cred-breadcrumb, body.monochrome-mode .cred-breadcrumb { color:#94a3b8; }
  body.dark-mode .cred-card, body.monochrome-mode .cred-card { background:#1a1e29; border-color:#2c3244; }
  body.dark-mode .cred-sucursal, body.monochrome-mode .cred-sucursal { background:#202534; color:#f1f5f9; border-color:#3b4254; }
  body.dark-mode .cred-search-row, body.monochrome-mode .cred-search-row { border-color:#2c3244; }
  body.dark-mode .cred-search-row label, body.monochrome-mode .cred-search-row label { color:#cbd5e1; }
  body.dark-mode .cred-table th, body.monochrome-mode .cred-table th { background:#202534; color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .cred-table td, body.monochrome-mode .cred-table td { color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .cred-table tfoot td, body.monochrome-mode .cred-table tfoot td { background:#202534; color:#e2e8f0; border-color:#2c3244; }
  body.dark-mode .cred-table tbody tr:hover td, body.monochrome-mode .cred-table tbody tr:hover td { background:#202534; }
  body.dark-mode .cred-sub, body.monochrome-mode .cred-sub { color:#94a3b8; }
  body.dark-mode .cred-menu-panel, body.monochrome-mode .cred-menu-panel { background:#202534; border-color:#334155; }
  body.dark-mode .cred-menu-item, body.monochrome-mode .cred-menu-item { color:#e2e8f0; }
  body.dark-mode .cred-menu-item:hover, body.monochrome-mode .cred-menu-item:hover { background:#2b3245; color:#60a5fa; }
  body.dark-mode .cred-empty, body.monochrome-mode .cred-empty { color:#94a3b8; }
</style>
@endpush

@php
  $money = function ($v) {
      $v = (float) $v;
      return ($v < 0 ? '-$' : '$') . number_format(abs($v), 2);
  };
  $sortUrl = function ($col) use ($sort, $dir) {
      $newDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
      return route('creditos.index', array_merge(request()->query(), ['sort' => $col, 'dir' => $newDir]));
  };
  $sortIcon = function ($col) use ($sort, $dir) {
      if ($sort !== $col) return 'fa-sort';
      return $dir === 'asc' ? 'fa-sort-up' : 'fa-sort-down';
  };

  $modalCreditos = [];
  foreach ($creditosPorCliente as $cid => $lista) {
      $modalCreditos[$cid] = $lista->map(function ($x) {
          return [
              'codigo'  => optional($x->venta)->codigo ?? 'Sin venta',
              'vence'   => $x->fecha_vencimiento ? $x->fecha_vencimiento->format('d/m/Y') : '—',
              'total'   => (float) $x->monto_total,
              'abonado' => (float) $x->monto_pagado,
              'saldo'   => (float) $x->saldo,
              'estado'  => $x->estado,
              'show'    => route('creditos.show', $x->id),
          ];
      })->values();
  }
@endphp

<div class="cred-page-head">
  <h1 class="cred-title"><i class="fa-solid fa-wallet"></i> Créditos</h1>
  <nav class="cred-breadcrumb">
    <a href="{{ route('dashboard') }}">Inicio</a> <span>/</span> <span>Créditos</span>
  </nav>
</div>

<div class="card cred-card">
  <div class="cred-card-inner">

    {{-- Filtro de sucursal --}}
    <form method="GET" action="{{ route('creditos.index') }}" id="credSucursalForm">
      <select name="sucursal" class="form-control cred-sucursal" onchange="this.form.submit()">
        <option value="TODAS" {{ $sucursal === 'TODAS' ? 'selected' : '' }}>TODAS LAS SUCURSALES</option>
        @foreach(array_slice($sucursales, 1) as $s)
          <option value="{{ $s }}" {{ $sucursal === $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
      </select>
      <input type="hidden" name="q" value="{{ $q }}">
      <input type="hidden" name="sort" value="{{ $sort }}">
      <input type="hidden" name="dir" value="{{ $dir }}">
    </form>

    {{-- Banner de saldo adeudado --}}
    <div class="cred-banner">
      <div class="cred-banner-icon"><i class="fa-solid fa-credit-card"></i></div>
      <div>
        <div class="cred-banner-label">Saldo adeudado por clientes</div>
        <div class="cred-banner-amount">{{ ((float) $totalAdeudado) < 0 ? '-$ ' : '$ ' }}{{ number_format(abs((float) $totalAdeudado), 2) }}</div>
      </div>
    </div>

    {{-- Búsqueda --}}
    <div class="cred-search-row">
      <form method="GET" action="{{ route('creditos.index') }}" style="display:flex; align-items:center; gap:10px">
        <input type="hidden" name="sucursal" value="{{ $sucursal }}">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <label for="credSearch">Buscar:</label>
        <input type="search" id="credSearch" name="q" value="{{ $q }}" class="form-control cred-search-input" autocomplete="off">
      </form>
    </div>
  </div>

  <div class="cred-table-wrap">
    <table class="cred-table">
      <thead>
        <tr>
          <th>
            <a href="{{ $sortUrl('nombre') }}" class="cred-sort {{ $sort === 'nombre' ? 'active' : '' }}">
              <span>Nombre</span> <i class="fa-solid {{ $sortIcon('nombre') }}"></i>
            </a>
          </th>
          <th>
            <a href="{{ $sortUrl('monto_inicial') }}" class="cred-sort {{ $sort === 'monto_inicial' ? 'active' : '' }}">
              <span>Monto Inicial</span> <i class="fa-solid {{ $sortIcon('monto_inicial') }}"></i>
            </a>
          </th>
          <th>
            <a href="{{ $sortUrl('abonado') }}" class="cred-sort {{ $sort === 'abonado' ? 'active' : '' }}">
              <span>Abonado</span> <i class="fa-solid {{ $sortIcon('abonado') }}"></i>
            </a>
          </th>
          <th>
            <a href="{{ $sortUrl('saldo') }}" class="cred-sort {{ $sort === 'saldo' ? 'active' : '' }}">
              <span>Saldo Pendiente</span> <i class="fa-solid {{ $sortIcon('saldo') }}"></i>
            </a>
          </th>
          <th style="width:220px">
            <div class="cred-sort" style="cursor:default">
              <span>Acciones</span> <i class="fa-solid fa-sort"></i>
            </div>
          </th>
        </tr>
      </thead>
      <tbody>
        @forelse($clientes as $c)
          @php
            $lista   = $creditosPorCliente->get($c->cliente_id, collect());
            $vencidos = $lista->where('estado', 'vencido')->count();
            $abono   = $lista->filter(fn ($x) => (float) $x->saldo > 0)->sortByDesc('saldo')->first();
            $saldo   = (float) $c->saldo;
          @endphp
          <tr>
            <td>
              <strong>{{ $c->cliente_nombre }}</strong>
              <div class="cred-sub">
                {{ $c->creditos_count }} crédito{{ (int) $c->creditos_count === 1 ? '' : 's' }}
                @if($saldo <= 0)
                  <span class="cred-badge success">Pagado</span>
                @elseif($vencidos > 0)
                  <span class="cred-badge danger">{{ $vencidos }} vencido{{ $vencidos === 1 ? '' : 's' }}</span>
                @else
                  <span class="cred-badge warning">Pendiente</span>
                @endif
              </div>
            </td>
            <td class="cred-right">{{ $money($c->monto_inicial) }}</td>
            <td class="cred-right cred-paid">{{ $money($c->abonado) }}</td>
            <td class="cred-right">
              <strong class="{{ $saldo < 0 ? 'cred-negative' : ($saldo > 0 ? '' : 'cred-zero') }}">{{ $money($saldo) }}</strong>
            </td>
            <td class="cred-right">
              <div class="cred-menu" data-cred-menu>
                <button type="button" class="cred-menu-btn" onclick="toggleCredMenu(event, this)">
                  Menu <i class="fa-solid fa-caret-down"></i>
                </button>
                <div class="cred-menu-panel">
                  <button type="button" class="cred-menu-item"
                          data-cliente-id="{{ (int) $c->cliente_id }}"
                          data-cliente-nombre="{{ $c->cliente_nombre }}"
                          onclick="abrirCredModalDesdeBoton(this)">
                    <i class="fa-solid fa-list"></i> Ver créditos
                  </button>
                  @if($abono)
                    <a class="cred-menu-item" href="{{ route('creditos.show', $abono->id) }}">
                      <i class="fa-solid fa-money-bill-wave"></i> Registrar abono
                    </a>
                  @else
                    <span class="cred-menu-item" style="cursor:not-allowed; opacity:.55">
                      <i class="fa-solid fa-circle-check"></i> Sin saldo pendiente
                    </span>
                  @endif
                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="cred-empty">
                <i class="fa-solid fa-credit-card"></i>
                No hay créditos registrados{{ $q !== '' ? ' para "'.$q.'"' : '' }}.
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr>
          <td>Nombre</td>
          <td class="cred-right">Monto Inicial</td>
          <td class="cred-right">Abonado</td>
          <td class="cred-right">Saldo Pendiente</td>
          <td class="cred-right">Acciones</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="table-footer">
    {{ $clientes->links('pagination.custom') }}
  </div>
</div>

{{-- Modal: créditos individuales del cliente --}}
<div id="credModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; align-items:center; justify-content:center; padding:16px;">
  <div class="dp-modal-box" style="width:100%; max-width:900px; max-height:90vh; display:flex; flex-direction:column;">
    <div class="dp-modal-header" style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <h3 id="credModalTitulo" class="dp-title" style="margin:0; font-size:1.15rem; font-weight:800;">Créditos del cliente</h3>
        <span class="dp-muted" style="font-size:.8rem">Detalle de créditos y abonos registrados</span>
      </div>
      <button type="button" class="dp-close-btn" onclick="cerrarCredModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div style="padding:18px 20px; overflow-y:auto; flex:1;">
      <table class="dp-modal-table">
        <thead>
          <tr>
            <th>Comprobante</th>
            <th>Vence</th>
            <th style="text-align:right">Monto Inicial</th>
            <th style="text-align:right">Abonado</th>
            <th style="text-align:right">Saldo</th>
            <th>Estado</th>
            <th style="text-align:right">Acción</th>
          </tr>
        </thead>
        <tbody id="credModalBody"></tbody>
      </table>
    </div>
    <div class="dp-modal-footer" style="padding:14px 20px; display:flex; justify-content:space-between; align-items:center;">
      <span class="dp-muted">Saldo pendiente del cliente: <strong id="credModalSaldo" class="dp-title">$0.00</strong></span>
      <button type="button" class="btn btn-secondary btn-sm" onclick="cerrarCredModal()">Cerrar</button>
    </div>
  </div>
</div>

@push('scripts')
<script>
  window.creditosClientes = @json($modalCreditos);

  function credMoney(v) {
    v = parseFloat(v || 0);
    return (v < 0 ? '-$' : '$') + Math.abs(v).toFixed(2);
  }

  function toggleCredMenu(event, btn) {
    event.stopPropagation();
    const menu = btn.closest('[data-cred-menu]');
    const panel = menu.querySelector('.cred-menu-panel');
    const abierto = menu.classList.contains('open');

    closeCredMenus();
    if (abierto) return;

    menu.classList.add('open');

    const rect = btn.getBoundingClientRect();
    const pw = panel.offsetWidth || 215;
    const ph = panel.offsetHeight || 120;

    let left = rect.right - pw;
    if (left < 8) left = 8;
    if (left + pw > window.innerWidth - 8) left = window.innerWidth - pw - 8;

    let top = rect.bottom + 4;
    if (window.innerHeight - rect.bottom < ph + 12) {
      top = rect.top - ph - 4;
      if (top < 8) top = 8;
    }

    panel.style.left = left + 'px';
    panel.style.top  = top + 'px';
  }

  function closeCredMenus() {
    document.querySelectorAll('[data-cred-menu].open').forEach(m => m.classList.remove('open'));
  }

  document.addEventListener('click', closeCredMenus);
  window.addEventListener('scroll', closeCredMenus, true);
  window.addEventListener('resize', closeCredMenus);

  function abrirCredModalDesdeBoton(btn) {
    abrirCredModal(btn.dataset.clienteId, btn.dataset.clienteNombre);
  }

  function abrirCredModal(clienteId, nombre) {
    const creditos = (window.creditosClientes || {})[String(clienteId)] || [];
    const tbody = document.getElementById('credModalBody');
    const saldoTotal = creditos.reduce((acc, c) => acc + parseFloat(c.saldo || 0), 0);

    document.getElementById('credModalTitulo').textContent = nombre || 'Créditos del cliente';
    document.getElementById('credModalSaldo').textContent = credMoney(saldoTotal);
    tbody.innerHTML = '';

    if (!creditos.length) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center">Sin créditos registrados.</td></tr>';
    } else {
      creditos.forEach(c => {
        const tr = document.createElement('tr');
        const badge = c.estado === 'pagado' ? 'success' : (c.estado === 'vencido' ? 'danger' : 'warning');
        const saldoClass = parseFloat(c.saldo) < 0 ? 'cred-negative' : (parseFloat(c.saldo) > 0 ? '' : 'cred-zero');
        tr.innerHTML = `
          <td><strong>${c.codigo}</strong></td>
          <td>${c.vence}</td>
          <td style="text-align:right">${credMoney(c.total)}</td>
          <td style="text-align:right" class="cred-paid">${credMoney(c.abonado)}</td>
          <td style="text-align:right"><strong class="${saldoClass}">${credMoney(c.saldo)}</strong></td>
          <td><span class="badge badge-${badge}">${c.estado}</span></td>
          <td style="text-align:right"><a href="${c.show}" class="btn btn-sm ${parseFloat(c.saldo) > 0 ? 'btn-primary' : 'btn-secondary'}">${parseFloat(c.saldo) > 0 ? 'Abonar' : 'Ver'}</a></td>
        `;
        tbody.appendChild(tr);
      });
    }

    const modal = document.getElementById('credModal');
    modal.style.display = 'flex';
  }

  function cerrarCredModal() {
    document.getElementById('credModal').style.display = 'none';
  }

  document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarCredModal(); });
  document.getElementById('credModal').addEventListener('click', e => {
    if (e.target.id === 'credModal') cerrarCredModal();
  });
</script>
@endpush
@endsection
