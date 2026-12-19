<script>
(function () {
  if (window.__cmpdDetalleReady) return;
  window.__cmpdDetalleReady = true;

  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
  }

  function cardOf(el) {
    return el && el.closest ? el.closest('[data-cmpd-card]') : null;
  }

  function setTab(card, name) {
    card.querySelectorAll('[data-cmpd-tab]').forEach(function (btn) {
      var on = btn.getAttribute('data-cmpd-tab') === name;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    card.querySelectorAll('[data-cmpd-pane]').forEach(function (pane) {
      pane.classList.toggle('is-active', pane.getAttribute('data-cmpd-pane') === name);
    });
    card.querySelectorAll('[data-cmpd-goto]').forEach(function (btn) {
      btn.hidden = btn.getAttribute('data-cmpd-goto') === name;
    });
  }

  function applyState(card, data) {
    var items = Array.isArray(data.items) ? data.items : [];
    var byId = {};
    items.forEach(function (it) { byId[String(it.id)] = !!it.verificado; });

    card.querySelectorAll('[data-cmpd-check]').forEach(function (cb) {
      var tr = cb.closest('[data-cmpd-item]');
      var id = tr ? tr.getAttribute('data-cmpd-item') : null;
      if (id && Object.prototype.hasOwnProperty.call(byId, id)) cb.checked = byId[id];
    });

    var verificados = Number(data.verificados || 0);
    var total = Number(data.total || 0);
    var rec = card.querySelector('[data-cmpd-recepcion]');
    if (rec) rec.textContent = 'Recepción: ' + verificados + '/' + total + ' verificados';

    var audit = card.querySelector('[data-cmpd-audit]');
    if (audit) {
      var uds = audit.getAttribute('data-unidades') || '0';
      audit.textContent = 'Líneas verificadas físicamente: ' + verificados + ' de ' + total + ' · Total unidades afectadas en Kardex: ' + uds;
    }

    var toggle = card.querySelector('[data-cmpd-toggle-all]');
    if (toggle) toggle.textContent = (total > 0 && verificados === total) ? 'Desmarcar verificación' : 'Marcar todos';
  }

  function setBusy(card, busy) {
    var anulada = card.getAttribute('data-anulada') === '1';
    card.querySelectorAll('[data-cmpd-check]').forEach(function (cb) {
      cb.disabled = busy || anulada;
    });
    var toggle = card.querySelector('[data-cmpd-toggle-all]');
    if (toggle) toggle.disabled = busy;
  }

  function requestJson(url, method, payload) {
    return fetch(url, {
      method: method,
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfToken()
      },
      body: JSON.stringify(payload || {})
    }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (!res.ok || !data.ok) throw new Error(data.error || 'No se pudo completar la operación.');
        return data;
      });
    });
  }

  function toggleVerificacion(card, payload, checkboxes, prevStates) {
    setBusy(card, true);
    requestJson(card.getAttribute('data-verificacion-url'), 'PATCH', payload)
      .then(function (data) { applyState(card, data); })
      .catch(function (err) {
        checkboxes.forEach(function (cb, i) { cb.checked = !!prevStates[i]; });
        window.alert(err && err.message ? err.message : 'No se pudo actualizar la verificación.');
      })
      .finally(function () { setBusy(card, false); });
  }

  function copyDone(btn, oldClass) {
    var icon = btn.querySelector('i');
    if (!icon) return;
    icon.className = 'fa-solid fa-check';
    btn.classList.add('is-copied');
    setTimeout(function () {
      icon.className = oldClass;
      btn.classList.remove('is-copied');
    }, 1400);
  }

  function copyText(text, btn) {
    var icon = btn.querySelector('i');
    var oldClass = icon ? icon.className : '';
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try {
        document.execCommand('copy');
        copyDone(btn, oldClass);
      } catch (err) { /* ignore */ }
      document.body.removeChild(ta);
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        copyDone(btn, oldClass);
      }).catch(fallback);
    } else {
      fallback();
    }
  }

  document.addEventListener('click', function (e) {
    var tabBtn = e.target.closest('[data-cmpd-tab]');
    if (tabBtn) {
      var tabCard = cardOf(tabBtn);
      if (tabCard) setTab(tabCard, tabBtn.getAttribute('data-cmpd-tab'));
      return;
    }

    var gotoBtn = e.target.closest('[data-cmpd-goto]');
    if (gotoBtn) {
      var gotoCard = cardOf(gotoBtn);
      if (gotoCard) setTab(gotoCard, gotoBtn.getAttribute('data-cmpd-goto'));
      return;
    }

    var copyBtn = e.target.closest('[data-cmpd-copy]');
    if (copyBtn) {
      copyText(copyBtn.getAttribute('data-cmpd-copy') || '', copyBtn);
      return;
    }

    var toggleBtn = e.target.closest('[data-cmpd-toggle-all]');
    if (toggleBtn) {
      var toggleCard = cardOf(toggleBtn);
      if (!toggleCard || toggleCard.getAttribute('data-anulada') === '1') return;
      var checks = Array.prototype.slice.call(toggleCard.querySelectorAll('[data-cmpd-check]'));
      if (!checks.length) return;
      var allChecked = checks.every(function (cb) { return cb.checked; });
      var target = !allChecked;
      var prev = checks.map(function (cb) { return cb.checked; });
      checks.forEach(function (cb) { cb.checked = target; });
      toggleVerificacion(toggleCard, { verificado: target }, checks, prev);
      return;
    }

    var anularBtn = e.target.closest('[data-cmpd-anular]');
    if (anularBtn) {
      var anularCard = cardOf(anularBtn);
      if (!anularCard) return;
      if (!window.confirm('¿Anular esta compra? Se revertirá el stock ingresado.')) return;
      anularBtn.disabled = true;
      requestJson(anularCard.getAttribute('data-anular-url'), 'PATCH', {})
        .then(function () { window.location.reload(); })
        .catch(function (err) {
          anularBtn.disabled = false;
          window.alert(err && err.message ? err.message : 'No se pudo anular la compra.');
        });
    }
  });

  document.addEventListener('change', function (e) {
    var cb = e.target.closest('[data-cmpd-check]');
    if (!cb) return;
    var card = cardOf(cb);
    if (!card) return;
    var tr = cb.closest('[data-cmpd-item]');
    var itemId = tr ? parseInt(tr.getAttribute('data-cmpd-item'), 10) : null;
    if (!itemId) return;
    toggleVerificacion(card, { item_id: itemId, verificado: cb.checked }, [cb], [!cb.checked]);
  });

  window.CmpDetalle = {
    initAll: function () {
      document.querySelectorAll('[data-cmpd-card]').forEach(function (card) {
        var active = card.querySelector('[data-cmpd-tab].is-active') || card.querySelector('[data-cmpd-tab]');
        var name = active ? active.getAttribute('data-cmpd-tab') : 'resumen';
        setTab(card, name);
      });
    }
  };
})();
</script>
