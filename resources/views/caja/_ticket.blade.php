@if(!empty($ticket))
@php
  $t = $ticket;
  $fmt = fn ($v) => number_format((float) $v, 2);
  $difClass = ((float) $t['diferencia']) < 0 ? 'ca-t-red' : 'ca-t-green';
  $closeUrl = $ticketCloseUrl ?? '';
  $ticketUrl = route('caja.ticket', $t['id']);
  $autoPrint = session('auto_print_ticket') && (int) session('auto_print_ticket') === (int) $t['id'];
@endphp
@include('caja._ticket_paper_styles')
<style id="caTicketStyles">
  .ca-ticket-modal, .ca-ticket-modal * { box-sizing: border-box; }
  .ca-ticket-modal { background: #ffffff !important; color: #0f172a !important; border: 1px solid #e5e9f2; border-radius: 14px; width: 100%; max-width: 440px; box-shadow: 0 22px 55px rgba(15, 23, 42, .32); overflow: hidden; display: flex; flex-direction: column; max-height: 93vh; animation: caPop .18s ease-out; }
  .ca-ticket-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 13px 16px; border-bottom: 1px solid #eef2f7; background: #ffffff !important; }
  .ca-ticket-modal-title { font-size: 13.5px; font-weight: 800; color: #0f172a !important; letter-spacing: -.005em; font-family: 'Nunito', system-ui, sans-serif; }
  .ca-ticket-close { border: none; background: transparent; color: #64748b !important; font-size: 21px; line-height: 1; cursor: pointer; padding: 0 3px; }
  .ca-ticket-close:hover { color: #0f172a !important; }
  .ca-ticket-modal-body { padding: 14px 16px; overflow-y: auto; background: #ffffff !important; }
  .ca-ticket-modal-foot { display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 11px 16px 13px; border-top: 1px solid #eef2f7; background: #ffffff !important; }
  .ca-ticket-modal-foot .ca-btn { font-family: 'Nunito', system-ui, sans-serif; }
  .ca-ticket-modal .ca-ticket-paper { border: 1px solid #e2e8f0; border-radius: 9px; padding: 14px 14px 12px; }
  @media (max-width: 480px) {
    .ca-ticket-modal { max-width: 100%; }
  }
  #ticketPrintHolder { display: none; }
  @media print {
    body.ca-printing-ticket { background: #fff !important; }
    body.ca-printing-ticket > *:not(#ticketPrintHolder) { display: none !important; }
    body.ca-printing-ticket > #ticketPrintHolder { display: block !important; width: 80mm !important; max-width: 80mm !important; margin: 0 auto !important; }
    body.ca-printing-ticket #ticketPrintHolder .ca-ticket-modal { width: 80mm !important; max-width: 80mm !important; max-height: none !important; border: none !important; border-radius: 0 !important; box-shadow: none !important; overflow: visible !important; animation: none !important; margin: 0 auto !important; background: #fff !important; display: block !important; }
    body.ca-printing-ticket #ticketPrintHolder .ca-ticket-modal-body { padding: 0 !important; overflow: visible !important; background: #fff !important; }
    body.ca-printing-ticket #ticketPrintHolder .ca-ticket-paper { border: none !important; border-radius: 0 !important; padding: 2px !important; }
    @page { margin: 6mm; }
  }
</style>
<div id="ticketModal" class="ca-modal-backdrop" style="display:flex" data-close-url="{{ $closeUrl }}" data-ticket-url="{{ $ticketUrl }}" data-auto-print="{{ $autoPrint ? '1' : '0' }}" role="dialog" aria-modal="true" aria-label="{{ $t['tipo_ticket'] }} {{ $t['folio'] }}">
  <div class="ca-ticket-modal">
    <div class="ca-ticket-modal-head">
      <div class="ca-ticket-modal-title">{{ $t['tipo_ticket'] }} — {{ $t['folio'] }}</div>
      <button type="button" class="ca-ticket-close" onclick="caCerrarTicket()" aria-label="Cerrar">&times;</button>
    </div>
    <div class="ca-ticket-modal-body">
      @include('caja._ticket_paper', ['t' => $t, 'fmt' => $fmt, 'difClass' => $difClass])
    </div>
    <div class="ca-ticket-modal-foot">
      <button type="button" class="ca-btn ca-btn-ghost" onclick="caCerrarTicket()">Cerrar</button>
      <button type="button" class="ca-btn ca-btn-primary" onclick="caImprimirTicket()"><i class="fa-solid fa-print"></i> Imprimir Ticket</button>
    </div>
  </div>
</div>
<script>
  function caCerrarTicket() {
    var m = document.getElementById('ticketModal');
    if (!m) return;
    var url = m.getAttribute('data-close-url') || '';
    if (url) { window.location.href = url; return; }
    m.style.display = 'none';
  }
  // Imprime únicamente el ticket en la página actual (respaldo si el navegador bloquea la pestaña nueva).
  function caImprimirEnPagina() {
    var m = document.getElementById('ticketModal');
    var modal = m ? m.querySelector('.ca-ticket-modal') : null;
    if (!modal) return;
    var old = document.getElementById('ticketPrintHolder');
    if (old && old.parentNode) old.parentNode.removeChild(old);
    var clone = modal.cloneNode(true);
    clone.querySelectorAll('.ca-ticket-modal-head, .ca-ticket-modal-foot').forEach(function (el) { el.remove(); });
    var holder = document.createElement('div');
    holder.id = 'ticketPrintHolder';
    holder.appendChild(clone);
    document.body.appendChild(holder);
    document.body.classList.add('ca-printing-ticket');
    setTimeout(function () {
      try { window.focus(); window.print(); } catch (e) {}
      setTimeout(function () {
        document.body.classList.remove('ca-printing-ticket');
        if (holder.parentNode) holder.parentNode.removeChild(holder);
      }, 1200);
    }, 80);
  }
  // Abre el ticket en una pestaña nueva (con impresión automática) y, si se bloquea, imprime aquí.
  function caImprimirTicket() {
    var m = document.getElementById('ticketModal');
    var url = m ? m.getAttribute('data-ticket-url') : '';
    if (url) {
      var w = null;
      try { w = window.open(url, '_blank'); } catch (e) { w = null; }
      if (w) {
        try { w.focus(); } catch (e) {}
        return;
      }
    }
    caImprimirEnPagina();
  }
  (function () {
    var m = document.getElementById('ticketModal');
    if (!m) return;
    m.addEventListener('click', function (e) {
      if (e.target === m) caCerrarTicket();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') caCerrarTicket();
    });
    // Impresión automática tras guardar el corte
    if (m.getAttribute('data-auto-print') === '1') {
      setTimeout(function () {
        var url = m.getAttribute('data-ticket-url');
        var w = null;
        try { w = window.open(url, '_blank'); } catch (e) { w = null; }
        if (!w) caImprimirEnPagina();
      }, 450);
    }
  })();
</script>
@endif
