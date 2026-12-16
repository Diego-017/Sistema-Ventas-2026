@php
  $t = $ticket;
  $fmt = fn ($v) => number_format((float) $v, 2);
  $difClass = ((float) $t['diferencia']) < 0 ? 'ca-t-red' : 'ca-t-green';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $t['tipo_ticket'] }} — {{ $t['folio'] }}</title>
@include('caja._ticket_paper_styles')
<style>
  html, body { margin: 0; padding: 0; }
  body { background: #eef2f7; color: #0f172a; font-family: 'Nunito', 'Segoe UI', system-ui, -apple-system, sans-serif; }
  .tk-page { width: 376px; max-width: 100%; margin: 0 auto; padding: 18px 12px 30px; }
  .tk-toolbar { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; }
  .tk-btn { display: inline-flex; align-items: center; gap: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; padding: 9px 14px; border-radius: 8px; font-weight: 700; font-size: 12.5px; cursor: pointer; font-family: inherit; text-decoration: none; line-height: 1.1; }
  .tk-btn:hover { background: #f8fafc; }
  .tk-btn-primary { background: #2563eb; border-color: #2563eb; color: #ffffff; }
  .tk-btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
  .tk-auto-note { text-align: center; font-size: 11.5px; color: #64748b; margin: 0 0 10px; line-height: 1.35; }
  .tk-page .ca-ticket-paper { box-shadow: 0 8px 24px rgba(15, 23, 42, .08); }
  @media print {
    html, body { background: #ffffff !important; }
    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .tk-toolbar, .tk-auto-note { display: none !important; }
    .tk-page { width: 80mm !important; max-width: 80mm !important; padding: 0 !important; margin: 0 auto !important; }
    .tk-page .ca-ticket-paper { border: none !important; border-radius: 0 !important; box-shadow: none !important; padding: 2px !important; }
    @page { margin: 6mm; }
  }
</style>
</head>
<body>
  <div class="tk-page">
    <div class="tk-toolbar">
      <button type="button" class="tk-btn tk-btn-primary" onclick="window.print()">Imprimir de nuevo</button>
      <button type="button" class="tk-btn" onclick="window.close()">Cerrar pestaña</button>
    </div>
    <div class="tk-auto-note" id="tkAutoNote">Abriendo el diálogo de impresión…</div>
    @include('caja._ticket_paper', ['t' => $t, 'fmt' => $fmt, 'difClass' => $difClass])
  </div>
  <script>
    (function () {
      var printed = false;
      function autoPrint() {
        if (printed) return;
        printed = true;
        var note = document.getElementById('tkAutoNote');
        try { window.focus(); window.print(); } catch (e) {}
        if (note) note.textContent = 'Si el diálogo de impresión no apareció, pulsa "Imprimir de nuevo".';
      }
      if (document.readyState === 'complete') {
        setTimeout(autoPrint, 350);
      } else {
        window.addEventListener('load', function () { setTimeout(autoPrint, 350); });
      }
    })();
  </script>
</body>
</html>
