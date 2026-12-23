{{--
  Modal reutilizable: "Reenviar Correo"
  Uso desde cualquier vista:
    <button onclick='abrirReenviarCorreo(@json(route(...)), @json($email))'>Reenviar</button>
  Envía el correo al backend (POST JSON { correo }) y muestra un mensaje breve de resultado.
--}}
<style>
  .rc-overlay {
    position: fixed; inset: 0; z-index: 10080; display: none; align-items: center; justify-content: center;
    padding: max(20px, env(safe-area-inset-top, 0px)) max(20px, env(safe-area-inset-right, 0px))
             max(20px, env(safe-area-inset-bottom, 0px)) max(20px, env(safe-area-inset-left, 0px));
    background: rgba(15, 23, 42, .62); backdrop-filter: blur(3px);
    overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;
  }
  .rc-overlay.open { display: flex; }
  body.rc-modal-open { overflow: hidden; }
  .rc-card {
    width: 100%; max-width: 560px; margin: auto; flex-shrink: 0;
    background: #ffffff; color: #0f172a;
    border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;
    box-shadow: 0 24px 60px rgba(15, 23, 42, .35);
    animation: rcPop .18s ease-out;
  }
  @keyframes rcPop {
    from { opacity: 0; transform: translateY(8px) scale(.985); }
    to   { opacity: 1; transform: none; }
  }
  @keyframes rcSheetUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: none; }
  }
  .rc-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 16px 20px; border-bottom: 1px solid #e2e8f0;
  }
  .rc-title {
    display: flex; align-items: center; gap: 10px; min-width: 0;
    font-size: 1.02rem; font-weight: 800; letter-spacing: .2px; color: #0f172a;
  }
  .rc-title i { font-size: 1rem; color: #0284c7; }
  .rc-close {
    background: transparent; border: none; color: #64748b; font-size: 1.55rem;
    font-weight: 700; line-height: 1; cursor: pointer; padding: 0 2px;
    min-width: 38px; min-height: 38px; display: inline-flex; align-items: center; justify-content: center;
    flex-shrink: 0; border-radius: 8px;
  }
  .rc-close:hover { color: #0f172a; }
  .rc-body { padding: 20px 20px 6px; overflow-y: auto; }
  .rc-lbl {
    display: block; font-size: .92rem; font-weight: 800; color: #0f172a; margin-bottom: 9px;
  }
  .rc-input {
    width: 100%; max-width: 100%; height: 46px; padding: 0 14px; border-radius: 6px;
    border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a;
    font-size: .95rem; font-family: inherit; outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .rc-input::placeholder { color: #94a3b8; }
  .rc-input:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .16); }
  .rc-msg {
    display: none; align-items: flex-start; gap: 8px; margin-top: 12px;
    padding: 10px 12px; border-radius: 7px; border: 1px solid transparent;
    font-size: .84rem; font-weight: 700; line-height: 1.45; overflow-wrap: anywhere;
  }
  .rc-msg.is-ok  { display: flex; background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
  .rc-msg.is-err { display: flex; background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
  .rc-msg i { margin-top: 2px; flex-shrink: 0; }
  .rc-foot {
    display: flex; justify-content: flex-end; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 16px 20px 20px;
  }
  .rc-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 40px; padding: 0 18px; border-radius: 6px; border: 1px solid transparent;
    font-size: .86rem; font-weight: 800; font-family: inherit; cursor: pointer;
    transition: background .15s ease, border-color .15s ease, opacity .15s ease;
    -webkit-tap-highlight-color: transparent;
  }
  .rc-btn-send { background: #ef4444; border-color: #ef4444; color: #ffffff; }
  .rc-btn-send:hover { background: #dc2626; border-color: #dc2626; }
  .rc-btn-send:disabled { opacity: .65; cursor: not-allowed; }
  .rc-btn-close { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }
  .rc-btn-close:hover { background: #e2e8f0; }

  html.dark-mode .rc-card, body.dark-mode .rc-card {
    background: #1b1f27; color: #f8fafc; border-color: #2b3240;
    box-shadow: 0 24px 60px rgba(0, 0, 0, .55);
  }
  html.dark-mode .rc-head, body.dark-mode .rc-head { border-color: #2b3240; }
  html.dark-mode .rc-title, body.dark-mode .rc-title { color: #f8fafc; }
  html.dark-mode .rc-title i, body.dark-mode .rc-title i { color: #38bdf8; }
  html.dark-mode .rc-close, body.dark-mode .rc-close { color: #94a3b8; }
  html.dark-mode .rc-close:hover, body.dark-mode .rc-close:hover { color: #ffffff; }
  html.dark-mode .rc-lbl, body.dark-mode .rc-lbl { color: #f1f5f9; }
  html.dark-mode .rc-input, body.dark-mode .rc-input {
    background: #141820; color: #f8fafc; border-color: #475569;
  }
  html.dark-mode .rc-input::placeholder, body.dark-mode .rc-input::placeholder { color: #64748b; }
  html.dark-mode .rc-input:focus, body.dark-mode .rc-input:focus {
    border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, .18);
  }
  html.dark-mode .rc-msg.is-ok, body.dark-mode .rc-msg.is-ok {
    background: rgba(16, 185, 129, .14); border-color: rgba(52, 211, 153, .4); color: #6ee7b7;
  }
  html.dark-mode .rc-msg.is-err, body.dark-mode .rc-msg.is-err {
    background: rgba(239, 68, 68, .14); border-color: rgba(248, 113, 113, .4); color: #fca5a5;
  }
  html.dark-mode .rc-btn-close, body.dark-mode .rc-btn-close {
    background: #1f2530; border-color: #475569; color: #e2e8f0;
  }
  html.dark-mode .rc-btn-close:hover, body.dark-mode .rc-btn-close:hover { background: #2a3240; }

  /* Responsivo: tablet */
  @media (max-width: 640px) {
    .rc-card { max-width: 100%; }
  }
  /* Responsivo: móvil — hoja inferior (bottom sheet) */
  @media (max-width: 560px) {
    .rc-overlay {
      align-items: flex-end; justify-content: stretch;
      padding: max(12px, env(safe-area-inset-top, 0px)) 0 0;
      padding-bottom: 0;
    }
    .rc-card {
      max-width: 100%; margin: auto 0 0; border-radius: 16px 16px 0 0;
      border-left: 0; border-right: 0; border-bottom: 0;
      animation: rcSheetUp .22s ease-out;
      box-shadow: 0 -14px 44px rgba(15, 23, 42, .38);
    }
    .rc-head { padding: 14px 16px; }
    .rc-title { font-size: 1rem; }
    .rc-body { padding: 16px 16px 4px; }
    .rc-input { height: 48px; font-size: 16px; }
    .rc-foot {
      padding: 12px 16px calc(16px + env(safe-area-inset-bottom, 0px));
      gap: 8px; flex-wrap: nowrap;
    }
    .rc-foot .rc-btn { flex: 1 1 0; min-height: 46px; padding: 0 12px; }
  }
  /* Responsivo: pantallas muy angostas — botones apilados a ancho completo */
  @media (max-width: 340px) {
    .rc-foot { flex-direction: column-reverse; flex-wrap: wrap; }
    .rc-foot .rc-btn { flex: 1 1 100%; width: 100%; }
  }
  /* Responsivo: horizontal corto (teléfonos girados) — tarjeta centrada con scroll */
  @media (max-height: 480px) {
    .rc-overlay { align-items: center; padding: max(8px, env(safe-area-inset-top, 0px)) 16px; overflow-y: auto; }
    .rc-card { margin: auto; border-radius: 10px; max-height: none; border: 1px solid #e2e8f0; }
    html.dark-mode .rc-card, body.dark-mode .rc-card { border-color: #2b3240; }
    .rc-head { padding: 10px 16px; }
    .rc-body { padding: 12px 16px 2px; }
    .rc-input { height: 42px; }
    .rc-foot { padding: 10px 16px 12px; flex-wrap: nowrap; }
  }
  @media (prefers-reduced-motion: reduce) {
    .rc-card { animation: none !important; }
    .rc-btn, .rc-input, .rc-close { transition: none !important; }
  }
</style>

<div id="modalReenviarCorreo" class="rc-overlay" role="dialog" aria-modal="true" aria-labelledby="rcTitulo"
     aria-hidden="true" onclick="if(event.target===this) cerrarReenviarCorreo()" style="display:none">
  <div class="rc-card">
    <div class="rc-head">
      <div class="rc-title" id="rcTitulo">
        <i class="fa-solid fa-paper-plane"></i> Reenviar Correo
      </div>
      <button type="button" class="rc-close" onclick="cerrarReenviarCorreo()" aria-label="Cerrar">&times;</button>
    </div>
    <div class="rc-body">
      <label class="rc-lbl" for="rcCorreo">Correo</label>
      <input type="email" id="rcCorreo" class="rc-input" placeholder="correo@ejemplo.com"
             autocomplete="off" spellcheck="false" inputmode="email">
      <div id="rcMsg" class="rc-msg" role="status" aria-live="polite"></div>
    </div>
    <div class="rc-foot">
      <button type="button" id="rcBtnEnviar" class="rc-btn rc-btn-send" onclick="enviarCorreoDocumento()">
        <i class="fa-solid fa-paper-plane"></i> Enviar Correo
      </button>
      <button type="button" class="rc-btn rc-btn-close" onclick="cerrarReenviarCorreo()">Cerrar</button>
    </div>
  </div>
</div>

<script>
(function () {
  var rcEstado = { url: '', opener: null };

  function rcFocusables(modal) {
    return Array.prototype.slice.call(modal.querySelectorAll('button, input, [href], select, textarea, [tabindex]:not([tabindex="-1"])'))
      .filter(function (el) { return !el.disabled && el.offsetParent !== null; });
  }

  function rcEsc(str) {
    return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }

  function rcSetMsg(tipo, texto) {
    var box = document.getElementById('rcMsg');
    if (!box) return;
    box.className = 'rc-msg';
    if (!texto) { box.innerHTML = ''; return; }
    var ok = tipo === 'ok';
    box.classList.add(ok ? 'is-ok' : 'is-err');
    box.innerHTML = '<i class="fa-solid ' + (ok ? 'fa-circle-check' : 'fa-triangle-exclamation') + '"></i><span>' + texto + '</span>';
  }

  window.abrirReenviarCorreo = function (url, correo) {
    var modal = document.getElementById('modalReenviarCorreo');
    var input = document.getElementById('rcCorreo');
    var btn   = document.getElementById('rcBtnEnviar');
    if (!modal || !input || !btn) return;

    rcEstado.url = url || '';
    rcEstado.opener = document.activeElement;
    input.value = correo || '';
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Enviar Correo';
    rcSetMsg('', '');

    modal.style.display = 'flex';
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('rc-modal-open');
    setTimeout(function () {
      try { input.focus(); input.select(); } catch (e) {}
    }, 60);
  };

  window.cerrarReenviarCorreo = function () {
    var modal = document.getElementById('modalReenviarCorreo');
    if (!modal) return;
    modal.classList.remove('open');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('rc-modal-open');
    rcSetMsg('', '');
    var opener = rcEstado.opener;
    rcEstado.opener = null;
    if (opener && typeof opener.focus === 'function' && document.contains(opener)) {
      try { opener.focus(); } catch (e) {}
    }
  };

  window.enviarCorreoDocumento = function () {
    var input = document.getElementById('rcCorreo');
    var btn   = document.getElementById('rcBtnEnviar');
    if (!input || !btn || btn.disabled) return;

    var correo = (input.value || '').trim();
    if (!correo) {
      rcSetMsg('err', 'Ingresa el correo del destinatario.');
      input.focus();
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(correo)) {
      rcSetMsg('err', 'Ingresa un correo electrónico válido.');
      input.focus();
      return;
    }
    if (!rcEstado.url) {
      rcSetMsg('err', 'No se pudo identificar el documento a reenviar.');
      return;
    }

    rcSetMsg('', '');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando...';

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var token    = csrfMeta ? csrfMeta.getAttribute('content') : '';

    fetch(rcEstado.url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({ correo: correo })
    })
    .then(function (r) {
      return r.text().then(function (txt) {
        var data = {};
        try { data = JSON.parse(txt); } catch (e) {}
        return { ok: r.ok, status: r.status, data: data };
      });
    })
    .then(function (res) {
      if (res.ok && res.data && res.data.ok) {
        rcSetMsg('ok', rcEsc(res.data.message || ('Correo enviado correctamente a ' + correo + ' con el PDF adjunto.')));
      } else {
        var msg = (res.data && (res.data.error || (res.data.errors && res.data.errors.correo && res.data.errors.correo[0])))
                  || 'No se pudo enviar el correo. Intenta nuevamente.';
        rcSetMsg('err', rcEsc(msg));
      }
    })
    .catch(function () {
      rcSetMsg('err', 'No se pudo enviar el correo. Revisa tu conexión e intenta nuevamente.');
    })
    .finally(function () {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Enviar Correo';
    });
  };

  document.addEventListener('keydown', function (e) {
    var modal = document.getElementById('modalReenviarCorreo');
    if (!modal || !modal.classList.contains('open')) return;
    if (e.key === 'Escape') {
      e.preventDefault();
      window.cerrarReenviarCorreo();
      return;
    }
    // Mantener el foco dentro del modal al tabular
    if (e.key === 'Tab') {
      var items = rcFocusables(modal);
      if (!items.length) return;
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && (document.activeElement === first || !modal.contains(document.activeElement))) {
        e.preventDefault(); last.focus();
      } else if (!e.shiftKey && (document.activeElement === last || !modal.contains(document.activeElement))) {
        e.preventDefault(); first.focus();
      }
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('rcCorreo');
    if (!input) return;
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        window.enviarCorreoDocumento();
      }
    });
  });
})();
</script>
