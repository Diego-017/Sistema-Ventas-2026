@extends('layouts.main')
@section('title', 'Administrar Corte')

@section('content')
@include('caja._styles')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $abierta = $cajaActual && $cajaActual->estado === 'abierta';
  $empresa = \App\Models\Configuracion::get('nombre_negocio', 'Apex Technnology');
  $authU = request()->attributes->get('authUser') ?: \App\Models\Usuario::find(session('user_id'));
  $puedeMov = $authU ? $authU->tieneAlgunPermiso(['caja_movimientos']) : false;
  $puedeEliminar = $puedeMov;
  $turnoActual = old('turno', $ultimoCierre->turno ?? ($cajaActual->turno_label ?? $turnos[0] ?? ''));
  $primerTurno = $turnos[0] ?? 'Turno 1 · Matutino (06:00–14:00)';
  $corteDestacadoId = (int) session('corte_destacado', 0);
  $autoOpenTicketId = (int) session('auto_open_ticket', 0);
  $autoOpenTicketUrl = $autoOpenTicketId > 0 ? route('caja.ticket', $autoOpenTicketId) : null;
@endphp

<div class="ca-wrap">
  @include('caja._header', [
      'crumbLabel' => 'Administrar Corte',
      'backHref'   => route('dashboard'),
      'backText'   => 'Volver al Panel',
  ])

  @if(session('warning'))
    <div class="ca-alert ca-alert-amber"><i class="fa-solid fa-circle-exclamation"></i><div>{{ session('warning') }}</div></div>
  @endif

  @if(!$abierta)
    {{-- ══════════ CAJA CERRADA ══════════ --}}
    @php
      $ultimoCorteCaja = $ultimoCierre ?: $ultimoCorte;
    @endphp
    <div class="ca-open-card">
      <div class="ca-open-head">
        <div class="ca-open-head-left">
          <span class="ca-pill-closed"><i class="fa-solid fa-lock"></i> Caja Cerrada</span>
          <span class="ca-open-path">{{ $empresa }} · Matriz ({{ $sucursalSeleccionada }}) · {{ $cajaActual->codigo ?? $cajaActual->nombre }}</span>
        </div>
        <div class="ca-open-expected">Esperado actual en gaveta: <strong>${{ $fmt(0) }}</strong></div>
      </div>

      <div class="ca-open-info">
        <div class="ca-oi"><span>Nombre / Cajero:</span><strong class="ca-muted-inline">Sin apertura</strong></div>
        <div class="ca-oi"><span>Fecha Apertura:</span><strong>—</strong></div>
        <div class="ca-oi"><span>Hora Apertura:</span><strong>—</strong></div>
        <div class="ca-oi"><span>Monto Apertura:</span><strong>${{ $fmt(0) }}</strong></div>
        <div class="ca-oi"><span>Turno:</span><strong class="ca-muted-inline">Sin turno activo</strong></div>
        <div class="ca-oi"><span>Ventas del Turno:</span><strong class="ca-green">${{ $fmt(0) }} <span class="ca-muted-inline">(0 docs)</span></strong></div>
      </div>

      <div class="ca-open-summary">
        <div>
          <div class="ca-os-label">Fondo Inicial</div>
          <div class="ca-os-val">${{ $fmt(0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">+ Ventas Efectivo</div>
          <div class="ca-os-val ca-green">+${{ $fmt(0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">+ Entradas Caja</div>
          <div class="ca-os-val ca-blue">+${{ $fmt(0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">- Retiros / Gastos</div>
          <div class="ca-os-val ca-red">-${{ $fmt(0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">Otros Pagos (Tarj/Transf)</div>
          <div class="ca-os-val">${{ $fmt(0) }}</div>
        </div>
      </div>

      <div class="ca-open-actions">
        <div class="ca-start-box">
          <div class="ca-start-title">Aperturar Caja</div>
          <div class="ca-start-sub">
            @if($ultimoCorteCaja)
              Último cierre: {{ $ultimoCorteCaja->folio_formateado }} ({{ $ultimoCorteCaja->created_at ? $ultimoCorteCaja->created_at->format('Y-m-d H:i') : '—' }})
            @else
              Sin cortes registrados aún
            @endif
          </div>
          <div class="ca-start-btns">
            <button type="button" class="ca-btn ca-btn-green" onclick="caAbrirApertura()"><i class="fa-solid fa-lock-open"></i> Aperturar Caja</button>
            @if($ultimoCorteCaja)
              <a href="{{ route('caja.administrar_corte', array_filter(['sucursal' => $sucursalSeleccionada, 'caja_id' => $cajaActual->id ?? null, 'ticket' => $ultimoCorteCaja->id])) }}" class="ca-btn ca-btn-ghost"><i class="fa-regular fa-file-lines"></i> Último Ticket</a>
            @else
              <button type="button" class="ca-btn ca-btn-ghost" disabled><i class="fa-regular fa-file-lines"></i> Último Ticket</button>
            @endif
          </div>
        </div>
      </div>
    </div>
  @else
    {{-- ══════════ CAJA ABIERTA: Apertura vigente ══════════ --}}
    @php
      $res = $resumen ?? [];
    @endphp
    <div class="ca-open-card">
      <div class="ca-open-head">
        <div class="ca-open-head-left">
          <span class="ca-pill-green"><i class="fa-regular fa-circle-check"></i> Apertura Vigente</span>
          <span class="ca-open-path">{{ $empresa }} · Matriz ({{ $sucursalSeleccionada }}) · {{ $cajaActual->codigo ?? $cajaActual->nombre }}</span>
        </div>
        <div class="ca-open-expected">Esperado actual en gaveta: <strong>${{ $fmt($res['esperado'] ?? 0) }}</strong></div>
      </div>

      <div class="ca-open-info">
        <div class="ca-oi"><span>Nombre / Cajero:</span><strong>{{ $cajaActual->usuario->nombre ?? '—' }}</strong></div>
        <div class="ca-oi"><span>Fecha Apertura:</span><strong>{{ $cajaActual->abierta_at ? $cajaActual->abierta_at->format('Y-m-d') : '—' }}</strong></div>
        <div class="ca-oi"><span>Hora Apertura:</span><strong>{{ $cajaActual->abierta_at ? $cajaActual->abierta_at->format('H:i:s') : '—' }}</strong></div>
        <div class="ca-oi"><span>Monto Apertura:</span><strong>${{ $fmt($cajaActual->monto_apertura) }}</strong></div>
        <div class="ca-oi"><span>Turno:</span><strong>{{ $cajaActual->turno_corto }}</strong></div>
        <div class="ca-oi"><span>Ventas del Turno:</span><strong class="ca-green">${{ $fmt($res['total'] ?? 0) }} <span class="ca-muted-inline">({{ (int) ($res['docs'] ?? 0) }} docs)</span></strong></div>
      </div>

      <div class="ca-open-summary">
        <div>
          <div class="ca-os-label">Fondo Inicial</div>
          <div class="ca-os-val">${{ $fmt($res['fondo'] ?? 0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">+ Ventas Efectivo</div>
          <div class="ca-os-val ca-green">+${{ $fmt($res['efectivo'] ?? 0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">+ Entradas Caja</div>
          <div class="ca-os-val ca-blue">+${{ $fmt($res['entradas'] ?? 0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">- Retiros / Gastos</div>
          <div class="ca-os-val ca-red">-${{ $fmt($res['retiros'] ?? 0) }}</div>
        </div>
        <div>
          <div class="ca-os-label">Otros Pagos (Tarj/Transf)</div>
          <div class="ca-os-val">${{ $fmt($res['otros'] ?? 0) }}</div>
        </div>
      </div>

      <div class="ca-open-actions">
        @if($esPropietarioCaja)
          <a href="{{ route('caja.realizar_corte_form', array_filter(['sucursal' => $sucursalSeleccionada, 'caja_id' => $cajaActual->id])) }}" class="ca-btn ca-btn-blue"><i class="fa-regular fa-file-lines"></i> Realizar Corte</a>
          <a href="{{ route('caja.realizar_corte_form', array_filter(['sucursal' => $sucursalSeleccionada, 'caja_id' => $cajaActual->id, 'tipo' => 'z'])) }}" class="ca-btn ca-btn-red" title="Corte Z — cierre total"><i class="fa-solid fa-lock"></i> Cerrar Turno</a>
        @endif
      </div>
      @if(!$esPropietarioCaja)
        <div class="ca-note-lock">
          <i class="fa-solid fa-lock" style="margin-top:2px"></i>
          <div>Esta caja fue abierta por <strong>{{ $cajaActual->usuario->nombre ?? 'otro usuario' }}</strong>. Solo dicho cajero puede realizar cortes o cerrar el turno.</div>
        </div>
      @endif
    </div>
  @endif

  {{-- Movimientos de efectivo en este turno --}}
  <div class="ca-card ca-mov-card">
    <div class="ca-card-head ca-mov-head" style="padding:16px 18px 12px">
      <div>
        <h3>Movimientos de Efectivo en Este Turno</h3>
        <p>Entradas de sencillo o retiros parciales registrados en esta apertura.</p>
      </div>
      @if($puedeMov)
        <button type="button" class="ca-btn ca-btn-ghost ca-btn-sm" data-caja-abierta="{{ $abierta ? '1' : '0' }}" onclick="caAbrirMov('ingreso')"><i class="fa-solid fa-plus"></i> Registrar Movimiento</button>
      @endif
    </div>

      @forelse($movimientos as $mv)
        @php
          $esEntrada = $mv->tipo === 'ingreso';
          $tipoLbl = ['ingreso' => 'Ingreso', 'egreso' => 'Egreso', 'retiro' => 'Retiro'][$mv->tipo] ?? ucfirst($mv->tipo);
        @endphp
        <div class="ca-mov-row">
          <div class="ca-mov-left">
            <span class="ca-mov-ico {{ $esEntrada ? 'in' : 'out' }}"><i class="fa-solid {{ $esEntrada ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i></span>
            <div>
              <div class="ca-mov-title">{{ $mv->concepto }}</div>
              <div class="ca-mov-meta">{{ $tipoLbl }} · {{ $mv->created_at ? $mv->created_at->format('d/m/Y H:i') : '' }} · {{ $mv->usuario->nombre ?? '—' }}</div>
            </div>
          </div>
          <div class="ca-mov-right">
            <span class="ca-mov-amount {{ $esEntrada ? 'ca-green' : 'ca-red' }}">{{ $esEntrada ? '+' : '-' }}${{ $fmt($mv->monto) }}</span>
            @if($puedeEliminar && $esPropietarioCaja && $abierta)
              <form method="POST" action="{{ route('caja.movimientos.eliminar', $mv->id) }}" onsubmit="return confirm('¿Eliminar este movimiento?')" style="margin:0">
                @csrf @method('DELETE')
                <button type="submit" class="ca-btn ca-btn-ghost ca-btn-xs" title="Eliminar movimiento"><i class="fa-regular fa-trash-can"></i></button>
              </form>
            @endif
          </div>
        </div>
      @empty
        <div class="ca-empty">Sin movimientos manuales registrados en esta caja.</div>
      @endforelse
  </div>

  {{-- ══════════ Últimos Cortes Registrados ══════════ --}}
  <div class="ca-card">
    <div class="ca-card-head ca-table-head" style="padding:15px 18px 11px;margin-bottom:0">
      <div>
        <h3><i class="fa-regular fa-file-lines ca-muted"></i> Últimos Cortes Registrados</h3>
      </div>
      <a href="{{ route('caja.historial', array_filter(['sucursal' => $sucursalSeleccionada, 'caja_id' => $cajaActual->id ?? null])) }}" class="ca-link" style="font-size:11.5px">Ver todo el historial →</a>
    </div>
    <div class="ca-table-wrap">
      <table class="ca-table">
        <thead>
          <tr>
            <th>Fecha / Folio</th>
            <th>Sucursal / Turno</th>
            <th>Cajero</th>
            <th class="ca-right">Total Ventas</th>
            <th class="ca-right">Efectivo Caja</th>
            <th class="ca-right">Diferencia</th>
            <th class="ca-center">Comprobante</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cortesRecientes as $cr)
            @php
              $crTotal = (float) $cr->total_ventas;
              if ($crTotal <= 0) {
                  $crTotal = (float) $cr->ventas_efectivo + (float) $cr->ventas_tarjeta + (float) $cr->ventas_transferencia + (float) $cr->ventas_credito;
              }
              $crDiff = (float) $cr->diferencia;
            @endphp
            <tr class="{{ $corteDestacadoId > 0 && (int) $cr->id === $corteDestacadoId ? 'ca-row-new' : '' }}" @if($corteDestacadoId > 0 && (int) $cr->id === $corteDestacadoId) data-corte-nuevo="1" @endif>
              <td>
                <div class="ca-strong">{{ $cr->folio_formateado }} · {{ $cr->tipo_label }}@if($corteDestacadoId > 0 && (int) $cr->id === $corteDestacadoId)<span class="ca-badge ca-badge-blue" style="margin-left:6px">Nuevo</span>@endif</div>
                <div class="ca-sub">{{ $cr->created_at ? $cr->created_at->format('Y-m-d H:i') : '—' }}</div>
              </td>
              <td>
                <div class="ca-strong">{{ $empresa }} · Matriz ({{ $cr->sucursal ?: '—' }})</div>
                <div class="ca-sub">{{ $cr->caja->codigo ?? 'Caja' }} · {{ $cr->turno ?: '—' }}</div>
              </td>
              <td>{{ $cr->usuario->nombre ?? '—' }}</td>
              <td class="ca-right ca-strong">${{ $fmt($crTotal) }}</td>
              <td class="ca-right ca-strong">${{ $fmt($cr->efectivo_contado) }}</td>
              <td class="ca-right ca-strong {{ $crDiff < 0 ? 'ca-red' : 'ca-green' }}">${{ $fmt($crDiff) }}</td>
              <td class="ca-center">
                <a href="{{ route('caja.administrar_corte', array_filter(['sucursal' => $cr->sucursal ?: null, 'caja_id' => $cr->caja_id, 'ticket' => $cr->id])) }}" class="ca-btn ca-btn-ghost ca-btn-xs"><i class="fa-regular fa-file-lines"></i> Ver Ticket</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="ca-center ca-muted" style="padding:26px 14px">No hay cortes registrados aún.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Aperturar Caja --}}
<div id="caAperturaModal" class="ca-modal-backdrop" style="display:none" role="dialog" aria-modal="true" aria-label="Aperturar Caja">
  <div class="ca-dialog ca-dialog-sm ca-wrap">
    <div class="ca-dialog-head">
      <h3>Aperturar Caja</h3>
      <button type="button" class="ca-dialog-close" onclick="caCerrarApertura()" aria-label="Cerrar">&times;</button>
    </div>
    <form method="POST" action="{{ route('caja.abrir') }}" id="formApertura" novalidate>
      @csrf
      <input type="hidden" name="caja_id" value="{{ $cajaActual->id ?? '' }}">
      <input type="hidden" name="nombre" value="{{ $cajaActual->nombre ?? 'Caja Principal' }}">
      <input type="hidden" name="sucursal" value="{{ $sucursalSeleccionada }}">

      <div class="ca-dialog-body">
        <div class="ca-field">
          <label for="apCajero">Cajero / Responsable *</label>
          <select name="usuario_id" id="apCajero" class="ca-input">
            @foreach($cajeros as $cj)
              <option value="{{ $cj->id }}" @selected((int) old('usuario_id', (int) ($cajaActual->usuario_id ?? session('user_id'))) === (int) $cj->id)>{{ $cj->nombre }}</option>
            @endforeach
          </select>
        </div>
        <div class="ca-field">
          <label for="apTurno">Turno Asignado *</label>
          <select name="turno" id="apTurno" class="ca-input">
            @foreach($turnos as $t)
              <option value="{{ $t }}" @selected($t === $primerTurno)>{{ $t }}</option>
            @endforeach
          </select>
        </div>
        <div class="ca-field">
          <label for="apMonto">Monto de Apertura ($) *</label>
          <div class="ca-amount-wrap">
            <span>$</span>
            <input type="number" name="monto_apertura" id="apMonto" class="ca-input ca-amount-input" step="0.01" min="0" value="{{ old('monto_apertura') }}" placeholder="0.00" inputmode="decimal" autocomplete="off">
          </div>
        </div>
        <div class="ca-field" style="margin-bottom:0">
          <label for="apNotas">Observaciones de Apertura</label>
          <textarea name="notas_apertura" id="apNotas" class="ca-input ca-textarea" placeholder="Ej: Gaveta revisada, billetes de $1 y $5 provistos...">{{ old('notas_apertura') }}</textarea>
        </div>
      </div>
      <div class="ca-dialog-foot">
        <button type="button" class="ca-btn ca-btn-ghost" onclick="caCerrarApertura()">Cancelar</button>
        <button type="submit" class="ca-btn ca-btn-green"><i class="fa-solid fa-lock-open"></i> Aperturar Caja</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Registrar Movimiento --}}
<div id="caMovModal" class="ca-modal-backdrop" style="display:none" role="dialog" aria-modal="true">
  <div class="ca-dialog ca-dialog-sm ca-wrap">
    <div class="ca-dialog-head">
      <h3>Registrar Movimiento de Caja</h3>
      <button type="button" class="ca-dialog-close" onclick="caCerrarMov()">&times;</button>
    </div>
    <form method="POST" action="{{ route('caja.gasto') }}" id="caMovForm" novalidate>
      @csrf
      <div class="ca-dialog-body">
        <div class="ca-field">
          <label for="mvTipo">Tipo de Movimiento *</label>
          <select name="tipo" id="mvTipo" class="ca-input">
            <option value="ingreso">Ingreso a caja (entrada de sencillo)</option>
            <option value="egreso">Egreso / Gasto</option>
            <option value="retiro">Retiro parcial</option>
          </select>
        </div>
        <div class="ca-field">
          <label for="mvConcepto">Concepto *</label>
          <input type="text" name="concepto" id="mvConcepto" class="ca-input" maxlength="200" placeholder="Ej: Retiro para pago de proveedor" autocomplete="off">
        </div>
        <div class="ca-field" style="margin-bottom:0">
          <label for="mvMonto">Monto ($) *</label>
          <input type="number" name="monto" id="mvMonto" class="ca-input" step="0.01" min="0.01" placeholder="0.00" inputmode="decimal" autocomplete="off">
        </div>
      </div>
      <div class="ca-dialog-foot">
        <button type="button" class="ca-btn ca-btn-ghost" onclick="caCerrarMov()">Cancelar</button>
        <button type="submit" class="ca-btn ca-btn-primary"><i class="fa-solid fa-check"></i> Guardar Movimiento</button>
      </div>
    </form>
  </div>
</div>

@include('caja._ticket', ['ticket' => $ticket, 'ticketCloseUrl' => route('caja.administrar_corte', array_filter(['sucursal' => $sucursalSeleccionada, 'caja_id' => $cajaActual->id ?? null]))])

@if($autoOpenTicketUrl)
<script>
  // Tras guardar un corte: abrir/actualizar la ventana con el detalle del corte recién registrado.
  (function () {
    var url = @json($autoOpenTicketUrl);
    var win = null;
    try { win = window.open(url, 'caCorteDetalle'); } catch (e) { win = null; }
    if (!win) { try { win = window.open(url, '_blank'); } catch (e) { win = null; } }
  })();
</script>
@endif
<script>
  (function () {
    var row = document.querySelector('tr[data-corte-nuevo="1"]');
    if (row && row.scrollIntoView) {
      setTimeout(function () {
        try { row.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
      }, 350);
    }
  })();
</script>

<script>
  function caShowToast(msg, type) {
    var t = document.getElementById('caLocalToast');
    if (!t) {
      t = document.createElement('div');
      t.id = 'caLocalToast';
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.className = 'ca-local-toast' + (type === 'error' ? ' is-error' : '');
    t.style.display = 'block';
    clearTimeout(window.__caLocalToastTimer);
    window.__caLocalToastTimer = setTimeout(function () { t.style.display = 'none'; }, 3200);
  }
  window.caToast = caShowToast;

  function caCambiarSucursal(form) {
    if (!form) return;
    var cajaSel = form.querySelector('select[name="caja_id"]');
    // Al cambiar de sucursal, deja que el servidor elija la primera caja de esa sucursal
    if (cajaSel) cajaSel.disabled = true;
    form.submit();
  }

  // Modal Aperturar Caja
  function caAbrirApertura() {
    var m = document.getElementById('caAperturaModal');
    if (!m) return;
    m.style.display = 'flex';
    var s = document.getElementById('apCajero');
    if (s) setTimeout(function () { s.focus(); }, 60);
  }
  function caCerrarApertura() {
    var m = document.getElementById('caAperturaModal');
    if (m) m.style.display = 'none';
  }
  (function () {
    var m = document.getElementById('caAperturaModal');
    if (!m) return;
    m.addEventListener('click', function (e) { if (e.target === m) caCerrarApertura(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && m.style.display !== 'none') caCerrarApertura();
    });
  })();

  // Monto de apertura (solo escritura manual)
  (function () {
    var input = document.getElementById('apMonto');
    var form = document.getElementById('formApertura');
    if (input) {
      input.addEventListener('focus', function () { input.select(); });
    }
    if (form) {
      form.addEventListener('submit', function (e) {
        var monto = parseFloat(input.value);
        if (isNaN(monto) || monto < 0) {
          e.preventDefault();
          if (window.caToast) window.caToast('Ingresa un monto de apertura válido.', 'error');
          else alert('Ingresa un monto de apertura válido.');
          input.focus();
        }
      });
    }
  })();

  // Modal movimiento
  function caAbrirMov(tipo) {
    var trigger = document.querySelector('[data-caja-abierta]');
    if (trigger && trigger.getAttribute('data-caja-abierta') === '0') {
      caShowToast('Primero apertura la caja para registrar movimientos.', 'error');
      return;
    }
    var m = document.getElementById('caMovModal');
    if (!m) return;
    m.style.display = 'flex';
    var sel = document.getElementById('mvTipo');
    if (sel && tipo) sel.value = tipo;
    var c = document.getElementById('mvConcepto');
    if (c) setTimeout(function () { c.focus(); }, 60);
  }
  function caCerrarMov() {
    var m = document.getElementById('caMovModal');
    if (m) m.style.display = 'none';
  }
  (function () {
    var m = document.getElementById('caMovModal');
    if (!m) return;
    m.addEventListener('click', function (e) { if (e.target === m) caCerrarMov(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && m.style.display !== 'none') caCerrarMov(); });
    var f = document.getElementById('caMovForm');
    if (f) f.addEventListener('submit', function (e) {
      var concepto = document.getElementById('mvConcepto').value.trim();
      var monto = parseFloat(document.getElementById('mvMonto').value);
      if (!concepto || isNaN(monto) || monto <= 0) {
        e.preventDefault();
        if (window.caToast) window.caToast('Completa concepto y un monto mayor a 0.', 'error');
        else alert('Completa concepto y un monto mayor a 0.');
      }
    });
  })();
</script>
@endsection
