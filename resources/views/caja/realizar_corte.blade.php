@extends('layouts.main')
@section('title', 'Realizar Corte')

@section('content')
@include('caja._styles')
@php
  $fmt = fn ($v) => number_format((float) $v, 2);
  $abierta = $cajaActual && $cajaActual->estado === 'abierta';
  $res = $resumen ?? [];
  $empresa = $empresa ?? \App\Models\Configuracion::get('nombre_negocio', 'Apex Technnology');
  $tipoActual = in_array($tipo ?? 'caja', ['caja', 'x', 'z'], true) ? $tipo : 'caja';
  $hoy = now()->format('Y-m-d');
  $esCaja = $tipoActual === 'caja';
  $esperado = (float) ($res['esperado'] ?? 0);
  $contadoInicial = old('efectivo_contado', $esCaja ? 0 : 0);
  $baseParams = array_filter([
      'sucursal' => $sucursalSeleccionada ?? null,
      'caja_id'  => $cajaActual->id ?? null,
  ], fn ($v) => $v !== null && $v !== '');
  $closeUrl = $abierta
      ? route('caja.realizar_corte_form', array_merge($baseParams, ['tipo' => $tipoActual]))
      : route('caja.administrar_corte', $baseParams);
@endphp

<div class="ca-wrap">
  @include('caja._header', [
      'crumbLabel'      => 'Realizar Corte',
      'backHref'        => route('caja.administrar_corte', $baseParams),
      'backText'        => 'Volver a Apertura Vigente',
      'title'           => 'Realizar Corte',
      'titleIcon'       => 'fa-solid fa-cash-register',
      'subtitle'        => 'Selecciona Corte Caja, Corte X o Corte Z. En Corte X/Z se reinicia a $0.00 y el ticket imprime el detalle completo del monto total.',
      'showVistaApertura' => true,
      'toolbarAction'   => route('caja.realizar_corte_form'),
  ])

  @if(session('warning'))
    <div class="ca-alert ca-alert-amber"><i class="fa-solid fa-circle-exclamation"></i><div>{{ session('warning') }}</div></div>
  @endif

  @if(!$abierta)
    <div class="ca-card">
      <div class="ca-card-pad" style="text-align:center;padding:34px 22px">
        <span class="ca-title-icon" style="margin:0 auto 12px"><i class="fa-solid fa-lock"></i></span>
        <h3 style="margin:0 0 6px;font-size:16px;font-weight:800">No hay una caja abierta para realizar el corte</h3>
        <p class="ca-muted" style="margin:0 auto 18px;max-width:520px;font-size:12.5px;line-height:1.45">
          La caja <strong>{{ $cajaActual->codigo ?? 'seleccionada' }}</strong> está cerrada. Debes abrir una caja y registrar el turno para poder realizar un corte.
        </p>
        <a href="{{ route('caja.administrar_corte', array_filter(['sucursal' => $sucursalSeleccionada ?? null])) }}" class="ca-btn ca-btn-primary"><i class="fa-solid fa-arrow-left"></i> Ir a Apertura de Caja</a>
      </div>
    </div>
  @else
    @php
      $pctIva = (float) \App\Models\Configuracion::get('iva', 13);
    @endphp
    <div class="ca-form-card">
      <div class="ca-form-card-head">
        <span class="ca-form-card-title"><i class="fa-solid fa-receipt"></i> Realizar Corte — {{ $cajaActual->codigo ?? $cajaActual->nombre }} ({{ $cajaActual->usuario->nombre ?? '—' }})</span>
        <span class="ca-form-card-meta">{{ $empresa }} · Matriz ({{ $sucursalSeleccionada }}) · {{ $cajaActual->turno_corto }}</span>
      </div>

      <form method="POST" action="{{ route('caja.guardar_corte') }}" id="formCorte" novalidate>
        @csrf
        <input type="hidden" name="caja_id" value="{{ $cajaActual->id }}">

        <div class="ca-form-body">
          @if(!$esPropietarioCaja)
            <div class="ca-alert ca-alert-red"><i class="fa-solid fa-lock"></i><div>Esta caja fue abierta por <strong>{{ $cajaActual->usuario->nombre ?? 'otro usuario' }}</strong>. Solo dicho cajero puede realizar el corte.</div></div>
          @endif

          <div class="ca-form-top">
            <div class="ca-field">
              <label for="tipoCorte">Tipo Corte</label>
              <select name="tipo_corte" id="tipoCorte" class="ca-input">
                <option value="caja" @selected($tipoActual === 'caja')>Corte Caja (Arqueo físico de efectivo)</option>
                <option value="x" @selected($tipoActual === 'x')>Corte X (Parcial — calcula efectivo/contado en caja)</option>
                <option value="z" @selected($tipoActual === 'z')>Corte Z (Cierre total — calcula caja en $0.00)</option>
              </select>
            </div>
            <div class="ca-field">
              <label for="fechaCorte">Fecha</label>
              <input type="date" name="fecha" id="fechaCorte" class="ca-input" value="{{ old('fecha', $hoy) }}">
            </div>
          </div>

          <div class="ca-form-cols">
            <div class="ca-panel">
              <div class="ca-panel-head">Resumen de Documentos</div>
              <table class="ca-mini-table">
                <thead>
                  <tr><th>Documento</th><th>Cant.</th><th>Total</th></tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Factura Consumidor Final (FCF)</td>
                    <td>{{ (int) ($res['fcf_docs'] ?? 0) }}</td>
                    <td>${{ $fmt(0) }}</td>
                  </tr>
                  <tr>
                    <td>Comprobante de Crédito Fiscal (CCF)</td>
                    <td>{{ (int) ($res['ccf_docs'] ?? 0) }}</td>
                    <td>${{ $fmt(0) }}</td>
                  </tr>
                  <tr>
                    <td>Doc. de Venta / TICKET</td>
                    <td>{{ (int) ($res['tkt_docs'] ?? 0) }}</td>
                    <td>${{ $fmt($res['total'] ?? 0) }}</td>
                  </tr>
                  <tr class="ca-total-row">
                    <td>Total Documentos</td>
                    <td>{{ (int) ($res['docs'] ?? 0) }}</td>
                    <td>${{ $fmt($res['total'] ?? 0) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="ca-form-right">
              <div class="ca-panel">
                <div class="ca-panel-head">Total Movimientos de Caja</div>
                <table class="ca-mini-table">
                  <thead>
                    <tr><th>Tipo Movimiento</th><th>Total</th></tr>
                  </thead>
                  <tbody>
                    <tr><td>Fondo Inicial de Apertura</td><td>${{ $fmt($res['fondo'] ?? 0) }}</td></tr>
                    <tr><td>Entradas / Ingresos de Caja (+)</td><td class="ca-green">+${{ $fmt($res['entradas'] ?? 0) }}</td></tr>
                    <tr><td>Salidas / Retiros de Caja (-)</td><td class="ca-red">-${{ $fmt($res['retiros'] ?? 0) }}</td></tr>
                  </tbody>
                </table>
              </div>

              <div class="ca-panel">
                <div class="ca-panel-head">Tipos de pago</div>
                <table class="ca-mini-table">
                  <thead>
                    <tr><th>Tipo</th><th>Total</th></tr>
                  </thead>
                  <tbody>
                    <tr><td>Efectivo</td><td>${{ $fmt($res['efectivo'] ?? 0) }}</td></tr>
                    <tr><td>Tarjeta POS</td><td>${{ $fmt($res['tarjeta'] ?? 0) }}</td></tr>
                    <tr><td>Transferencia Bancaria</td><td>${{ $fmt($res['transferencia'] ?? 0) }}</td></tr>
                    <tr><td>Crédito / CxC</td><td>${{ $fmt($res['credito'] ?? 0) }}</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="ca-panel" style="margin-top:16px">
            <div class="ca-panel-head" style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap">
              <span>Total documentos y Efectivo en Caja</span>
              <button type="button" class="ca-btn ca-btn-head ca-btn-xs" onclick="caAbrirDenoms()"><i class="fa-solid fa-calculator"></i> Contar billetes / monedas</button>
            </div>
            <table class="ca-total-table">
              <tbody>
                <tr>
                  <td>Base Neta Gravada</td>
                  <td class="ca-right">${{ $fmt($res['subtotal'] ?? 0) }}</td>
                </tr>
                <tr>
                  <td>IVA ({{ rtrim(rtrim(number_format($pctIva, 2, '.', ''), '0'), '.') }}%)</td>
                  <td class="ca-right">${{ $fmt($res['iva'] ?? 0) }}</td>
                </tr>
                <tr>
                  <td class="ca-strong">MONTO TOTAL DE DOCUMENTOS ({{ (int) ($res['docs'] ?? 0) }} docs)</td>
                  <td class="ca-right ca-strong">${{ $fmt($res['total'] ?? 0) }}</td>
                </tr>
                <tr class="ca-eff-row">
                  <td class="ca-eff-cell-left">
                    <div class="ca-strong">EFECTIVO EN CAJA</div>
                    <div class="ca-sub" id="caEsperadoLabel">Esperado en gaveta: ${{ $fmt($esperado) }}</div>
                  </td>
                  <td class="ca-right">
                    <div class="ca-cash-wrap">
                      <span>$</span>
                      <input type="number" name="efectivo_contado" id="caCashInput" class="ca-cash-input" step="0.01" min="0" value="{{ old('efectivo_contado', number_format($contadoInicial, 2, '.', '')) }}" inputmode="decimal" autocomplete="off" @if(!$esCaja) readonly @endif>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="ca-sub" id="caTipoHint" style="margin-top:10px;@if($esCaja) display:none; @endif">
            <i class="fa-solid fa-circle-info"></i> En Corte X / Corte Z el efectivo en caja se reinicia a <strong>$0.00</strong> y la diferencia queda en <strong>$0.00</strong>. El Corte Z además cierra la caja y el turno.
          </div>
        </div>

        <div class="ca-form-footer">
          <input type="text" name="notas" id="caNotas" class="ca-input ca-obs" maxlength="1000" value="{{ old('notas') }}" placeholder="Observación del corte (opcional)..." autocomplete="off">
          <span class="ca-dif">Dif: <strong id="caDif">${{ $fmt(0) }}</strong></span>
          <div class="ca-footer-btns">
            <a href="{{ route('caja.administrar_corte', $baseParams) }}" class="ca-btn ca-btn-ghost">Cancelar</a>
            <button type="submit" class="ca-btn ca-btn-primary" @if(!$esPropietarioCaja) disabled @endif><i class="fa-solid fa-floppy-disk"></i> Guardar y Ver Ticket</button>
          </div>
        </div>
      </form>
    </div>

    {{-- Modal conteo de billetes y monedas --}}
    <div id="caDenomModal" class="ca-modal-backdrop" style="display:none" role="dialog" aria-modal="true" aria-label="Contar billetes y monedas">
      <div class="ca-dialog ca-dialog-sm">
        <div class="ca-dialog-head">
          <h3>Contar billetes / monedas</h3>
          <button type="button" class="ca-dialog-close" onclick="caCerrarDenoms()">&times;</button>
        </div>
        <div class="ca-dialog-body">
          <div class="ca-denoms-grid" id="caDenomsGrid">
            @foreach([1000, 500, 200, 100, 50, 20, 10, 5, 1, 0.5, 0.25, 0.1, 0.05, 0.01] as $d)
              <div class="ca-denom">
                <label for="den_{{ str_replace('.', '_', (string) $d) }}">${{ rtrim(rtrim(number_format($d, 2, '.', ''), '0'), '.') }}</label>
                <input type="number" id="den_{{ str_replace('.', '_', (string) $d) }}" class="ca-input ca-denom-in" data-val="{{ $d }}" min="0" step="1" value="" placeholder="0" inputmode="numeric">
              </div>
            @endforeach
          </div>
          <div class="ca-denom-total">
            <span>Total contado</span>
            <strong id="caDenomTotal">$0.00</strong>
          </div>
        </div>
        <div class="ca-dialog-foot">
          <button type="button" class="ca-btn ca-btn-ghost" onclick="caLimpiarDenoms()">Limpiar</button>
          <button type="button" class="ca-btn ca-btn-primary" onclick="caAplicarDenoms()"><i class="fa-solid fa-check"></i> Usar este monto</button>
        </div>
      </div>
    </div>
  @endif
</div>

@include('caja._ticket', ['ticket' => $ticket, 'ticketCloseUrl' => $closeUrl])

<script>
  function caCambiarSucursal(form) {
    if (!form) return;
    var cajaSel = form.querySelector('select[name="caja_id"]');
    if (cajaSel) cajaSel.disabled = true;
    form.submit();
  }

  (function () {
    var form = document.getElementById('formCorte');
    if (!form) return;
    var tipoSel = document.getElementById('tipoCorte');
    var cash = document.getElementById('caCashInput');
    var difEl = document.getElementById('caDif');
    var hint = document.getElementById('caTipoHint');
    var esperado = {{ json_encode($esperado) }};
    var fmt = function (n) { return '$' + (isFinite(n) ? n : 0).toFixed(2); };

    function actualizar() {
      if (!cash || !difEl) return;
      var esCaja = tipoSel && tipoSel.value === 'caja';
      if (hint) hint.style.display = esCaja ? 'none' : '';
      if (!esCaja) {
        cash.value = '0.00';
        cash.readOnly = true;
        difEl.textContent = fmt(0);
        difEl.className = '';
        return;
      }
      cash.readOnly = false;
      var v = parseFloat(cash.value);
      if (isNaN(v)) v = 0;
      var dif = v - esperado;
      difEl.textContent = fmt(dif);
      difEl.className = dif < -0.004 ? 'ca-red' : (dif > 0.004 ? 'ca-green' : '');
    }

    if (tipoSel) tipoSel.addEventListener('change', actualizar);
    if (cash) cash.addEventListener('input', actualizar);
    actualizar();

    form.addEventListener('submit', function (e) {
      if (tipoSel && tipoSel.value === 'caja') {
        var v = parseFloat(cash.value);
        if (isNaN(v) || v < 0) {
          e.preventDefault();
          if (window.caToast) window.caToast('Ingresa el efectivo contado en caja.', 'error');
          else alert('Ingresa el efectivo contado en caja.');
          cash.focus();
          return;
        }
      }
      // Pre-abrir la ventana de detalle dentro del gesto del usuario;
      // al redirigir a Administrar Corte se navegará al ticket del corte recién guardado.
      try { window.open('about:blank', 'caCorteDetalle'); } catch (err) {}
    });
  })();

  // Conteo de denominaciones
  function caDenomSuma() {
    var total = 0;
    document.querySelectorAll('.ca-denom-in').forEach(function (inp) {
      var c = parseInt(inp.value, 10);
      if (isNaN(c) || c < 0) c = 0;
      total += c * parseFloat(inp.getAttribute('data-val'));
    });
    return Math.round(total * 100) / 100;
  }
  function caDenomRefrescar() {
    var el = document.getElementById('caDenomTotal');
    if (el) el.textContent = '$' + caDenomSuma().toFixed(2);
  }
  function caAbrirDenoms() {
    var m = document.getElementById('caDenomModal');
    if (!m) return;
    // Precargar los valores existentes del efectivo contado si hay
    m.style.display = 'flex';
    caDenomRefrescar();
    var first = m.querySelector('.ca-denom-in');
    if (first) setTimeout(function () { first.focus(); }, 60);
  }
  function caCerrarDenoms() {
    var m = document.getElementById('caDenomModal');
    if (m) m.style.display = 'none';
  }
  function caLimpiarDenoms() {
    document.querySelectorAll('.ca-denom-in').forEach(function (inp) { inp.value = ''; });
    caDenomRefrescar();
  }
  function caAplicarDenoms() {
    var total = caDenomSuma();
    var cash = document.getElementById('caCashInput');
    if (cash && !cash.readOnly) {
      cash.value = total.toFixed(2);
      cash.dispatchEvent(new Event('input'));
    }
    caCerrarDenoms();
  }
  (function () {
    var m = document.getElementById('caDenomModal');
    if (!m) return;
    m.addEventListener('input', function (e) {
      if (e.target.classList.contains('ca-denom-in')) caDenomRefrescar();
    });
    m.addEventListener('click', function (e) { if (e.target === m) caCerrarDenoms(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && m.style.display !== 'none') caCerrarDenoms(); });
  })();
</script>
@endsection
