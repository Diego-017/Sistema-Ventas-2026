<div id="ticketPaper" class="ca-ticket-paper">
  <div class="ca-tk-head">
    <div class="ca-tk-brand">
      <div class="ca-tk-biz">{{ strtoupper($t['empresa']) }}</div>
      <div>{{ $t['empresa'] }} ·</div>
      <div>{{ $t['subtitulo'] }}</div>
      <div>{{ $t['folio'] }} · {{ $t['fecha'] }}</div>
    </div>
    <div class="ca-tk-logo">
      <span class="ca-tk-logo-a">A</span>
      <div class="ca-tk-logo-txt">
        <div class="ca-tk-logo-name">APEX TECH</div>
        <div class="ca-tk-logo-sub">POS &amp; RETAIL</div>
      </div>
    </div>
  </div>
  <div class="ca-tk-sep"></div>
  <div class="ca-tk-row"><span>Caja:</span><strong>{{ $t['caja_nombre'] }}</strong></div>
  <div class="ca-tk-row"><span>Turno:</span><strong>{{ $t['turno'] }}</strong></div>
  <div class="ca-tk-row"><span>Cajero:</span><strong>{{ $t['cajero'] }}</strong></div>

  <div class="ca-tk-sec">DETALLE DE DOCUMENTOS (T. DOC.)</div>
  <div class="ca-tk-row"><span>FCF ({{ $t['fcf_docs'] }} docs)</span><span>${{ $fmt(0) }}</span></div>
  <div class="ca-tk-row"><span>CCF ({{ $t['ccf_docs'] }} docs)</span><span>${{ $fmt(0) }}</span></div>
  <div class="ca-tk-row"><span>TKT ({{ $t['tkt_docs'] }} docs)</span><span>${{ $fmt($t['total']) }}</span></div>

  <div class="ca-tk-sec">MOVIMIENTOS DE CAJA Y EFECTIVO</div>
  <div class="ca-tk-row"><span>Fondo Inicial</span><span>${{ $fmt($t['fondo']) }}</span></div>
  <div class="ca-tk-row"><span>+ Ventas Efectivo</span><span>${{ $fmt($t['ventas_efectivo']) }}</span></div>
  <div class="ca-tk-row"><span>+ Entradas Caja</span><span>${{ $fmt($t['entradas']) }}</span></div>
  <div class="ca-tk-row"><span>- Retiros / Gastos</span><span>${{ $fmt($t['retiros']) }}</span></div>
  <div class="ca-tk-row ca-tk-strong"><span>Esperado Gaveta</span><span>${{ $fmt($t['esperado']) }}</span></div>
  <div class="ca-tk-row ca-tk-strong"><span>Efectivo Declarado</span><span>${{ $fmt($t['contado']) }}</span></div>

  <div class="ca-tk-sec">DETALLE POR TIPOS DE PAGO</div>
  <div class="ca-tk-row"><span>Efectivo:</span><span>${{ $fmt($t['ventas_efectivo']) }}</span></div>
  <div class="ca-tk-row"><span>Tarjeta POS:</span><span>${{ $fmt($t['tarjeta']) }}</span></div>
  <div class="ca-tk-row"><span>Transferencias:</span><span>${{ $fmt($t['transferencia']) }}</span></div>
  <div class="ca-tk-row"><span>Crédito / CxC:</span><span>${{ $fmt($t['credito']) }}</span></div>

  <div class="ca-tk-sec">DETALLE DEL MONTO TOTAL</div>
  <div class="ca-tk-row"><span>Sub total Neto:</span><span>${{ $fmt($t['subtotal']) }}</span></div>
  <div class="ca-tk-row"><span>IVA (13%):</span><span>${{ $fmt($t['iva']) }}</span></div>
  <div class="ca-tk-row ca-tk-strong"><span>MONTO TOTAL VENTAS:</span><span class="ca-t-green">${{ $fmt($t['total']) }}</span></div>
  <div class="ca-tk-row"><span>Diferencia Caja:</span><span class="{{ $difClass }}">${{ $fmt($t['diferencia']) }}</span></div>
  <div class="ca-tk-row"><span>Retiro a Bóveda:</span><span>${{ $fmt($t['tipo'] === 'z' ? $t['contado'] : 0) }}</span></div>
  <div class="ca-tk-sep"></div>
  <div class="ca-tk-note">Nota: {{ $t['notas'] ?: 'Corte ' . $t['tipo_label'] . ' verificado.' }}</div>
</div>
