@extends('layouts.main')
@section('title', 'Administrar Rutas')

@section('content')
<style>
.rt-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:18px; flex-wrap:wrap; }
.rt-breadcrumb { font-size:.86rem; color:#64748b; display:flex; align-items:center; gap:8px; }
.rt-breadcrumb a { color:#0284c7; font-weight:700; text-decoration:none; }
.rt-breadcrumb .cur { color:#0f172a; font-weight:700; }
html.dark-mode .rt-breadcrumb .cur, body.dark-mode .rt-breadcrumb .cur { color:#f1f5f9; }
.rt-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 1px 3px rgba(15,23,42,.05); overflow:hidden; }
html.dark-mode .rt-card, body.dark-mode .rt-card { background:#1a1e29; border-color:#2c3244; }
.rt-card-head { padding:16px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
html.dark-mode .rt-card-head, body.dark-mode .rt-card-head { border-bottom-color:#2c3244; }
.rt-card-head h3 { margin:0; font-size:1rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px; }
html.dark-mode .rt-card-head h3, body.dark-mode .rt-card-head h3 { color:#f1f5f9; }
.rt-card-head p { margin:3px 0 0; font-size:.8rem; color:#64748b; }
.rt-btn-primary { background:#0284c7; color:#fff; border:none; border-radius:8px; padding:9px 16px; font-weight:800; font-size:.84rem; cursor:pointer; display:inline-flex; align-items:center; gap:8px; }
.rt-btn-primary:hover { background:#0369a1; }
.rt-btn-ghost { background:#fff; color:#475569; border:1px solid #dbe3ee; border-radius:8px; padding:9px 16px; font-weight:700; font-size:.84rem; cursor:pointer; }
.rt-btn-ghost:hover { background:#f8fafc; }
html.dark-mode .rt-btn-ghost, body.dark-mode .rt-btn-ghost { background:#1a1e29; color:#cbd5e1; border-color:#3a4258; }
.rt-table-wrap { overflow-x:auto; }
.rt-table { width:100%; border-collapse:collapse; font-size:.86rem; }
.rt-table th { background:#f8fafc; color:#475569; font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.05em; padding:12px 16px; text-align:left; border-bottom:1px solid #e5e9f2; white-space:nowrap; }
html.dark-mode .rt-table th, body.dark-mode .rt-table th { background:#151a25; color:#94a3b8; border-bottom-color:#2c3244; }
.rt-table td { padding:13px 16px; border-bottom:1px solid #eef2f7; color:#334155; vertical-align:middle; }
html.dark-mode .rt-table td, body.dark-mode .rt-table td { color:#cbd5e1; border-bottom-color:#262c3b; }
.rt-table tbody tr:hover { background:#f8fafc; }
html.dark-mode .rt-table tbody tr:hover, body.dark-mode .rt-table tbody tr:hover { background:#1f2533; }
.rt-table tbody tr:last-child td { border-bottom:none; }
.rt-badge { display:inline-flex; align-items:center; padding:4px 10px; border-radius:999px; font-size:.72rem; font-weight:800; background:#ecfdf5; color:#059669; }
html.dark-mode .rt-badge, body.dark-mode .rt-badge { background:#0f2f26; color:#34d399; }
.rt-count { color:#64748b; font-weight:700; font-size:.82rem; }
.rt-actions { white-space:nowrap; }
.rt-btn { border:1px solid #dbe3ee; background:#fff; color:#334155; border-radius:7px; padding:6px 10px; font-size:.76rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }
.rt-btn:hover { background:#f8fafc; }
.rt-btn-edit { color:#0369a1; border-color:#bae6fd; background:#f0f9ff; }
.rt-btn-edit:hover { background:#e0f2fe; }
.rt-btn-del { color:#dc2626; border-color:#fecaca; background:#fef2f2; }
.rt-btn-del:hover { background:#fee2e2; }
html.dark-mode .rt-btn, body.dark-mode .rt-btn { background:#1a1e29; border-color:#3a4258; color:#cbd5e1; }
html.dark-mode .rt-btn-edit, body.dark-mode .rt-btn-edit { background:#172b47; color:#7dd3fc; border-color:#1e4d78; }
html.dark-mode .rt-btn-del, body.dark-mode .rt-btn-del { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }
.rt-empty { padding:42px 18px; text-align:center; color:#94a3b8; }
.rt-empty i { font-size:2rem; display:block; margin-bottom:10px; opacity:.35; }

/* Modal */
.rt-modal-backdrop { position:fixed; inset:0; background:rgba(15,23,42,.55); z-index:9999; display:none; align-items:center; justify-content:center; padding:16px; overflow-y:auto; }
.rt-modal { background:#fff; border-radius:14px; width:100%; max-width:620px; box-shadow:0 20px 50px rgba(15,23,42,.28); overflow:hidden; border:1px solid #e5e9f2; animation:rtPop .18s ease-out; }
html.dark-mode .rt-modal, body.dark-mode .rt-modal { background:#1a1e29; border-color:#2c3244; color:#f1f5f9; }
@keyframes rtPop { from { transform:translateY(8px) scale(.98); opacity:0; } to { transform:translateY(0) scale(1); opacity:1; } }
.rt-modal-head { padding:16px 20px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; gap:10px; }
html.dark-mode .rt-modal-head, body.dark-mode .rt-modal-head { border-bottom-color:#2c3244; }
.rt-modal-head h3 { margin:0; font-size:1.2rem; font-weight:800; color:#111827; }
html.dark-mode .rt-modal-head h3, body.dark-mode .rt-modal-head h3 { color:#f1f5f9; }
.rt-modal-close { background:none; border:none; font-size:1.5rem; line-height:1; color:#94a3b8; cursor:pointer; padding:0 2px; }
.rt-modal-close:hover { color:#475569; }
.rt-modal-body { padding:20px; }
.rt-field { margin-bottom:16px; }
.rt-field:last-child { margin-bottom:0; }
.rt-label { display:block; font-size:.84rem; font-weight:700; color:#1e293b; margin-bottom:6px; }
html.dark-mode .rt-label, body.dark-mode .rt-label { color:#e2e8f0; }
.rt-label .req { color:#ef4444; margin-left:2px; }
.rt-input, .rt-textarea { width:100%; border:1px solid #d7dde7; border-radius:8px; padding:11px 14px; font-size:.9rem; font-family:inherit; color:#0f172a; background:#fff; outline:none; transition:border-color .15s, box-shadow .15s; }
.rt-input:focus, .rt-textarea:focus { border-color:#7dd3fc; box-shadow:0 0 0 3px rgba(14,165,233,.12); }
.rt-textarea { min-height:120px; resize:vertical; }
html.dark-mode .rt-input, html.dark-mode .rt-textarea, body.dark-mode .rt-input, body.dark-mode .rt-textarea { background:#111622; color:#f1f5f9; border-color:#3a4258; }
.rt-help { margin-top:6px; font-size:.76rem; color:#94a3b8; }
.rt-modal-foot { padding:14px 20px; border-top:1px solid #eef2f7; display:flex; align-items:center; justify-content:flex-end; gap:10px; background:#fafbfd; }
html.dark-mode .rt-modal-foot, body.dark-mode .rt-modal-foot { background:#151a25; border-top-color:#2c3244; }
.rt-error { display:none; margin-bottom:14px; padding:10px 12px; border-radius:8px; background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; font-size:.82rem; font-weight:600; }
html.dark-mode .rt-error, body.dark-mode .rt-error { background:#3b1a1a; color:#fca5a5; border-color:#7f1d1d; }
</style>

<div class="rt-page-head">
  <div>
    <h1 style="color:#0284c7; font-size:1.75rem; font-weight:800; margin:0; display:flex; align-items:center; gap:10px;">
      <i class="fa-solid fa-route"></i> Administrar Rutas
    </h1>
    <p style="margin:5px 0 0; color:#64748b; font-size:.9rem;">Crea y organiza las rutas de reparto o visita para asignarlas a tus clientes.</p>
  </div>
  <div class="rt-breadcrumb">
    <a href="{{ route('dashboard') }}">Inicio</a>
    <span>/</span>
    <a href="{{ route('clientes.index') }}">Clientes</a>
    <span>/</span>
    <span class="cur">Rutas</span>
  </div>
</div>

<div class="rt-card">
  <div class="rt-card-head">
    <div>
      <h3><i class="fa-solid fa-map-location-dot" style="color:#0284c7"></i> Rutas registradas</h3>
      <p id="rtCountLabel">{{ $rutas->count() }} ruta(s) en total</p>
    </div>
    <button type="button" class="rt-btn-primary" onclick="abrirModalRuta()">
      <i class="fa-solid fa-plus"></i> Agregar Ruta
    </button>
  </div>

  <div class="rt-table-wrap">
    <table class="rt-table">
      <thead>
        <tr>
          <th style="width:24%">Nombre</th>
          <th>Descripción</th>
          <th style="width:140px">Clientes</th>
          <th style="width:110px">Estado</th>
          <th style="width:190px">Acciones</th>
        </tr>
      </thead>
      <tbody id="rutasTbody">
        @forelse($rutas as $ruta)
          <tr data-ruta-id="{{ $ruta->id }}">
            <td><strong>{{ $ruta->nombre }}</strong></td>
            <td>{{ $ruta->descripcion }}</td>
            <td class="rt-count">{{ $ruta->clientes_count }} cliente(s)</td>
            <td><span class="rt-badge">Activa</span></td>
            <td class="rt-actions">
              <button type="button" class="rt-btn rt-btn-edit"
                      onclick='abrirModalRuta(@json(["id"=>$ruta->id,"nombre"=>$ruta->nombre,"descripcion"=>$ruta->descripcion]))'>
                <i class="fa-solid fa-pen"></i> Editar
              </button>
              <button type="button" class="rt-btn rt-btn-del" onclick="eliminarRuta({{ $ruta->id }}, this)">
                <i class="fa-solid fa-trash-can"></i> Eliminar
              </button>
            </td>
          </tr>
        @empty
          <tr id="rtEmptyRow">
            <td colspan="5">
              <div class="rt-empty">
                <i class="fa-solid fa-route"></i>
                Aún no hay rutas registradas. Crea la primera con el botón <strong>Agregar Ruta</strong>.
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- MODAL AGREGAR / EDITAR RUTA --}}
<div id="modalRuta" class="rt-modal-backdrop" onclick="if(event.target===this)cerrarModalRuta()">
  <div class="rt-modal" role="dialog" aria-modal="true" aria-labelledby="rtModalTitle">
    <div class="rt-modal-head">
      <h3 id="rtModalTitle">Agregar Ruta</h3>
      <button type="button" class="rt-modal-close" onclick="cerrarModalRuta()" aria-label="Cerrar">&times;</button>
    </div>
    <form id="formRuta" novalidate>
      @csrf
      <input type="hidden" id="rutaId" value="">
      <div class="rt-modal-body">
        <div id="rtFormError" class="rt-error"></div>

        <div class="rt-field">
          <label class="rt-label" for="rutaNombre">Nombre<span class="req">*</span></label>
          <input type="text" id="rutaNombre" class="rt-input" maxlength="150" placeholder="Ej: Ruta Centro, Zona Norte..." autocomplete="off">
          <div class="rt-help">Nombre corto para identificar la ruta.</div>
        </div>

        <div class="rt-field">
          <label class="rt-label" for="rutaDescripcion">Descripción<span class="req">*</span></label>
          <textarea id="rutaDescripcion" class="rt-textarea" maxlength="2000" placeholder="Describe la zona, colonias o referencia de la ruta..."></textarea>
        </div>
      </div>
      <div class="rt-modal-foot">
        <button type="button" class="rt-btn-ghost" onclick="cerrarModalRuta()">Cerrar</button>
        <button type="submit" class="rt-btn-primary" id="btnGuardarRuta">
          <i class="fa-solid fa-floppy-disk"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  const modal = document.getElementById('modalRuta');
  const form = document.getElementById('formRuta');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  function showError(msg) {
    const box = document.getElementById('rtFormError');
    box.textContent = msg;
    box.style.display = 'block';
  }
  function clearError() {
    const box = document.getElementById('rtFormError');
    box.textContent = '';
    box.style.display = 'none';
  }
  function toast(msg, type) {
    if (window.mostrarToast) { window.mostrarToast(msg, type || 'success'); return; }
    const t = document.createElement('div');
    t.style.cssText = 'position:fixed;right:20px;bottom:20px;z-index:10050;padding:12px 16px;border-radius:10px;color:#fff;font-weight:700;font-size:.84rem;box-shadow:0 10px 24px rgba(0,0,0,.25);background:' + (type === 'error' ? '#dc2626' : '#059669');
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .3s'; setTimeout(() => t.remove(), 300); }, 2800);
  }
  function actualizarConteo() {
    const rows = document.querySelectorAll('#rutasTbody tr[data-ruta-id]').length;
    const lbl = document.getElementById('rtCountLabel');
    if (lbl) lbl.textContent = rows + ' ruta(s) en total';
  }

  window.abrirModalRuta = function (ruta) {
    clearError();
    form.reset();
    document.getElementById('rutaId').value = ruta ? ruta.id : '';
    document.getElementById('rutaNombre').value = ruta ? (ruta.nombre || '') : '';
    document.getElementById('rutaDescripcion').value = ruta ? (ruta.descripcion || '') : '';
    document.getElementById('rtModalTitle').textContent = ruta ? 'Editar Ruta' : 'Agregar Ruta';
    modal.style.display = 'flex';
    setTimeout(() => document.getElementById('rutaNombre').focus(), 60);
  };

  window.cerrarModalRuta = function () {
    modal.style.display = 'none';
    clearError();
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.style.display === 'flex') cerrarModalRuta();
  });

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    clearError();

    const id = document.getElementById('rutaId').value.trim();
    const nombre = document.getElementById('rutaNombre').value.trim();
    const descripcion = document.getElementById('rutaDescripcion').value.trim();

    if (!nombre) { showError('El nombre de la ruta es obligatorio.'); document.getElementById('rutaNombre').focus(); return; }
    if (!descripcion) { showError('La descripción de la ruta es obligatoria.'); document.getElementById('rutaDescripcion').focus(); return; }

    const btn = document.getElementById('btnGuardarRuta');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    try {
      const url = id ? ('{{ url("/clientes/rutas") }}/' + id) : '{{ route("rutas.guardar") }}';
      const payload = { nombre, descripcion, _token: csrf };
      if (id) payload._method = 'PUT';

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok || data.ok === false) {
        const msg = data.error || (data.errors ? Object.values(data.errors).flat().join(' ') : 'No se pudo guardar la ruta.');
        showError(msg);
        return;
      }

      const tbody = document.getElementById('rutasTbody');
      const empty = document.getElementById('rtEmptyRow');
      if (empty) empty.remove();

      if (id) {
        const row = tbody.querySelector('tr[data-ruta-id="' + id + '"]');
        if (row && data.html) row.outerHTML = data.html;
        else window.location.reload();
        toast('Ruta actualizada correctamente.');
      } else {
        if (data.html) {
          tbody.insertAdjacentHTML('afterbegin', data.html);
        } else {
          window.location.reload();
          return;
        }
        toast('Ruta creada correctamente.');
      }

      actualizarConteo();
      cerrarModalRuta();
    } catch (err) {
      showError('Ocurrió un error de conexión. Intenta nuevamente.');
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar';
    }
  });

  window.eliminarRuta = async function (id, btnEl) {
    if (!confirm('¿Eliminar esta ruta? Los clientes que la tengan asignada quedarán sin ruta.')) return;
    btnEl.disabled = true;
    try {
      const res = await fetch('{{ url("/clientes/rutas") }}/' + id, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ _method: 'DELETE', _token: csrf })
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false) {
        toast(data.error || 'No se pudo eliminar la ruta.', 'error');
        btnEl.disabled = false;
        return;
      }
      const row = document.querySelector('tr[data-ruta-id="' + id + '"]');
      if (row) row.remove();
      actualizarConteo();
      const tbody = document.getElementById('rutasTbody');
      if (!tbody.querySelector('tr[data-ruta-id]')) {
        tbody.innerHTML = '<tr id="rtEmptyRow"><td colspan="5"><div class="rt-empty"><i class="fa-solid fa-route"></i>Aún no hay rutas registradas. Crea la primera con el botón <strong>Agregar Ruta</strong>.</div></td></tr>';
      }
      toast('Ruta eliminada correctamente.');
    } catch (err) {
      toast('Error de conexión al eliminar la ruta.', 'error');
      btnEl.disabled = false;
    }
  };
})();
</script>
@endsection
