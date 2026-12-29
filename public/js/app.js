// DigitalsPos — Enterprise POS App JS

const SIDEBAR_COLLAPSED_KEY = 'digitalspos_sidebar_collapsed';
const DARK_MODE_KEY         = 'digitalspos_dark_mode';
const ACTIVE_GROUP_KEY      = 'digitalspos_active_nav_group';

// ── Toggle de Modo Oscuro (Convierte paneles blancos a oscuro con letras blancas) ────
function toggleDarkMode() {
  // Evita dobles clics mientras se muestra la animación de carga
  if (window.__toggleModeBusy) return;
  window.__toggleModeBusy = true;

  // Guarda la preferencia y refresca la página para aplicar el tema desde el inicio
  // en todas las vistas (incluidos modales, tablas y estilos cargados por cada pantalla).
  const isDark = !document.body.classList.contains('dark-mode');
  localStorage.setItem(DARK_MODE_KEY, isDark ? '1' : '0');
  localStorage.setItem('digitalspos_monochrome_mode', isDark ? '1' : '0');

  // Muestra la misma animación global de carga que usan los enlaces y formularios.
  // Se recarga de inmediato (como cualquier navegación) para que la animación se vea
  // durante la transición, igual que en las demás acciones del sistema.
  if (typeof window.posShowPageLoader === 'function') window.posShowPageLoader();
  window.setTimeout(function () {
    window.location.reload();
  }, 60);
}

// Alias para compatibilidad con código existente
const toggleMonochromeMode = toggleDarkMode;

// ── Toggle de barra lateral (3 barras / Hamburguesa) ─────────────
const MOBILE_SIDEBAR_MAX = 900;

function _sidebarIsMobile() {
  return window.innerWidth <= MOBILE_SIDEBAR_MAX;
}

// Sincroniza overlay, bloqueo de scroll y accesibilidad del sidebar móvil
function _syncSidebarBackdrop() {
  const sidebar  = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const toggle   = document.getElementById('sidebarToggle');
  const open = !!(sidebar && sidebar.classList.contains('open') && _sidebarIsMobile());

  if (backdrop) {
    backdrop.classList.toggle('show', open);
    backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
  }
  document.body.classList.toggle('sidebar-open', open);
  if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  if (sidebar) {
    if (_sidebarIsMobile()) sidebar.setAttribute('aria-hidden', open ? 'false' : 'true');
    else sidebar.removeAttribute('aria-hidden');
  }
}

function closeMobileSidebar() {
  const sidebar = document.getElementById('sidebar');
  if (sidebar) sidebar.classList.remove('open');
  _syncSidebarBackdrop();
}

function toggleSidebar() {
  const wrapper = document.querySelector('.app-wrapper');
  const sidebar = document.getElementById('sidebar');
  closeSidebarFlyout();

  if (_sidebarIsMobile()) {
    if (sidebar) sidebar.classList.toggle('open');
    _syncSidebarBackdrop();
  } else {
    if (sidebar) sidebar.classList.remove('open');
    if (wrapper) {
      const isCollapsed = wrapper.classList.toggle('sidebar-collapsed');
      localStorage.setItem(SIDEBAR_COLLAPSED_KEY, isCollapsed ? '1' : '0');
    }
    _syncSidebarBackdrop();
  }
}

// ── Pantalla Completa persistente (Modo Quiosco / POS) ─────────────
// El navegador sale de pantalla completa al navegar entre páginas. Para que
// el modo se mantenga al usar cualquier función, la pantalla completa se
// aplica a la ventana superior y la aplicación se muestra dentro de un iframe
// que ocupa todo el viewport: así los enlaces, filtros, formularios, recargas
// y navegación entre módulos ocurren dentro del iframe sin salir del modo.
// Solo se desactiva pulsando de nuevo el icono de pantalla completa.
const FULLSCREEN_KEY = 'digitalspos_fullscreen_mode';
const POS_SHELL_ID = 'posFullscreenShellFrame';
let _fsWanted = false;
let _fsReentryArmed = false;
let _fsReentryHandler = null;
let _fsLastToggle = 0;

// Devuelve la ventana superior cuando este documento corre dentro del iframe del shell
function _posShellParent() {
  try {
    if (window.self !== window.top) {
      const p = window.top;
      if (p.__posShell && p.__posShell.active) return p;
    }
  } catch (e) {}
  return null;
}

// Devuelve el objeto del shell solo si estamos en la ventana superior que lo creó
function _posShellTop() {
  return (window.self === window.top && window.__posShell && window.__posShell.active) ? window.__posShell : null;
}

function _fsElement() {
  const shellParent = _posShellParent();
  if (shellParent) {
    return shellParent.document.fullscreenElement || shellParent.document.webkitFullscreenElement || null;
  }
  return document.fullscreenElement || document.webkitFullscreenElement || null;
}

function _fsSupported() {
  const el = document.documentElement;
  return !!(el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen);
}

function _updateFullscreenBtn() {
  const btn = document.getElementById('fullscreenToggleBtn');
  if (!btn) return;
  const shellParent = _posShellParent();
  if (shellParent) {
    _fsWanted = !!(shellParent.__posShell && shellParent.__posShell.wanted);
  }
  const active = !!_fsElement();
  btn.classList.toggle('fs-active', active);
  btn.setAttribute('aria-pressed', active ? 'true' : 'false');
  btn.title = active
    ? 'Salir de pantalla completa'
    : (_fsWanted ? 'Volver a pantalla completa' : 'Pantalla completa (Modo POS)');
  const icon = btn.querySelector('i');
  if (icon) {
    icon.classList.toggle('fa-expand', !active);
    icon.classList.toggle('fa-compress', active);
  }
}

// En navegadores Chromium se captura la tecla Esc mientras el modo está activo
function _lockEscapeKey() {
  if (navigator.keyboard && typeof navigator.keyboard.lock === 'function') {
    try { navigator.keyboard.lock(['Escape']).catch(() => {}); } catch (e) {}
  }
}

function _unlockEscapeKey() {
  if (navigator.keyboard && typeof navigator.keyboard.unlock === 'function') {
    try { navigator.keyboard.unlock(); } catch (e) {}
  }
}

function _disarmFullscreenReentry() {
  if (_fsReentryHandler) {
    window.removeEventListener('pointerdown', _fsReentryHandler, true);
    window.removeEventListener('touchstart', _fsReentryHandler, true);
    window.removeEventListener('keydown', _fsReentryHandler, true);
    _fsReentryHandler = null;
  }
  _fsReentryArmed = false;
}

function _armFullscreenReentry() {
  const shell = _posShellTop();
  const wanted = shell ? shell.wanted : _fsWanted;
  if (!wanted || _fsElement() || _fsReentryArmed) return;
  _fsReentryArmed = true;
  _fsReentryHandler = function (ev) {
    const sh = _posShellTop();
    const stillWanted = sh ? sh.wanted : _fsWanted;
    if (!stillWanted || _fsElement()) {
      _disarmFullscreenReentry();
      return;
    }
    // El botón de pantalla completa decide en su propio click
    if (ev.target && ev.target.closest && (ev.target.closest('#fullscreenToggleBtn') || ev.target.closest('#posShellExitBtn'))) return;
    if (ev.type === 'keydown' && (ev.key === 'Escape' || ev.key === 'F5' || ev.key === 'F11' || ev.key === 'F12')) return;
    _disarmFullscreenReentry();
    _requestTopFullscreen(function () { _armFullscreenReentry(); });
  };
  window.addEventListener('pointerdown', _fsReentryHandler, true);
  window.addEventListener('touchstart', _fsReentryHandler, true);
  window.addEventListener('keydown', _fsReentryHandler, true);
}

// Pide pantalla completa para la ventana superior (documento raíz)
function _requestTopFullscreen(onFail) {
  if (_fsElement()) return;
  const el = document.documentElement;
  let result = null;
  try {
    if (el.requestFullscreen) {
      result = el.requestFullscreen({ navigationUI: 'hide' });
    } else if (el.webkitRequestFullscreen) {
      result = el.webkitRequestFullscreen();
    } else if (el.mozRequestFullScreen) {
      result = el.mozRequestFullScreen();
    } else if (el.msRequestFullscreen) {
      result = el.msRequestFullscreen();
    }
  } catch (err) {
    result = null;
  }
  if (result && typeof result.then === 'function') {
    result.then(() => {
      const sh = _posShellTop();
      const wanted = sh ? sh.wanted : _fsWanted;
      if (wanted && _fsElement()) _lockEscapeKey();
      _syncFullscreenUI();
    }).catch(() => {
      // Sin gesto de usuario el navegador lo rechaza: se reintenta en el siguiente toque
      if (typeof onFail === 'function') onFail();
      _syncFullscreenUI();
    });
  } else {
    // Navegadores antiguos (webkit) sin promesa: comprobar en el siguiente ciclo
    setTimeout(() => {
      _syncFullscreenUI();
      if (typeof onFail === 'function' && !_fsElement()) onFail();
    }, 250);
  }
}

// Actualiza el icono del botón tanto en la ventana superior como en el iframe visible
function _syncFullscreenUI() {
  _updateFullscreenBtn();
  const shell = _posShellTop();
  if (shell && shell.iframe) {
    try {
      const w = shell.iframe.contentWindow;
      if (w && typeof w._updateFullscreenBtn === 'function') w._updateFullscreenBtn();
    } catch (e) {}
  }
}

function _onPosShellFrameLoad() {
  const shell = _posShellTop();
  if (!shell || !shell.iframe) return;
  const f = shell.iframe;
  try {
    const win = f.contentWindow;
    const href = win.location.href;
    if (!href || href === 'about:blank') return;
    // Mantener la barra de direcciones de la ventana superior sincronizada con la página visible
    try { history.replaceState(history.state, '', href); } catch (e) {}
    try {
      const doc = f.contentDocument;
      if (doc && doc.title) document.title = doc.title;
      _ensurePosShellExitButton(doc, win);
    } catch (e) {}
    _bindPosShellReentry(win);
    try {
      if (win && typeof win._updateFullscreenBtn === 'function') win._updateFullscreenBtn();
    } catch (e) {}
    if (shell.wanted && !_fsElement()) _armFullscreenReentry();
  } catch (e) {}
}

// Dentro del iframe, cualquier toque o tecla recupera la pantalla completa si se perdió
function _bindPosShellReentry(win) {
  try {
    if (!win || win.__posShellReentryBound) return;
    win.__posShellReentryBound = true;
    const handler = function (ev) {
      const sh = _posShellTop();
      if (!sh || !sh.active || !sh.wanted) return;
      if (_fsElement()) return;
      if (!_posIsElement(ev.target)) return;
      if (ev.target.closest && (ev.target.closest('#fullscreenToggleBtn') || ev.target.closest('#posShellExitBtn'))) return;
      if (ev.type === 'keydown' && (ev.key === 'Escape' || ev.key === 'F5' || ev.key === 'F11' || ev.key === 'F12')) return;
      _requestTopFullscreen(function () {});
    };
    win.addEventListener('pointerdown', handler, true);
    win.addEventListener('touchstart', handler, true);
    win.addEventListener('keydown', handler, true);
  } catch (e) {}
}

function _posIsElement(target) {
  try {
    return !!(target && typeof target.closest === 'function');
  } catch (e) {
    return false;
  }
}

// En páginas sin barra superior con el icono (p. ej. login) muestra un botón flotante para salir
function _ensurePosShellExitButton(doc, win) {
  try {
    if (!doc || !doc.body) return;
    if (doc.getElementById('fullscreenToggleBtn') || doc.getElementById('posShellExitBtn')) return;
    const btn = doc.createElement('button');
    btn.id = 'posShellExitBtn';
    btn.type = 'button';
    btn.title = 'Salir de pantalla completa';
    btn.setAttribute('aria-label', 'Salir de pantalla completa');
    btn.innerHTML = '<i class="fa-solid fa-compress"></i>';
    btn.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:2147483647;width:42px;height:42px;border-radius:50%;border:none;background:#1d4ed8;color:#fff;font-size:1rem;cursor:pointer;box-shadow:0 6px 18px rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;';
    btn.addEventListener('click', function (ev) {
      ev.preventDefault();
      ev.stopPropagation();
      try { window.top.toggleFullScreen(); } catch (e) {}
    });
    doc.body.appendChild(btn);
  } catch (e) {}
}

// Crea el iframe que ocupa toda la ventana y aloja la aplicación
function _createPosShell() {
  if (window.self !== window.top) return null;
  if (window.__posShell && window.__posShell.active) return window.__posShell;

  const shell = { active: true, wanted: !!_fsWanted, iframe: null };
  window.__posShell = shell;
  _disarmFullscreenReentry();

  const iframe = document.createElement('iframe');
  iframe.id = POS_SHELL_ID;
  iframe.title = 'Sistema de Ventas';
  iframe.setAttribute('allow', 'fullscreen; clipboard-read; clipboard-write; autoplay; camera; microphone');
  iframe.setAttribute('allowfullscreen', '');
  iframe.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;border:0;margin:0;padding:0;display:block;background:#0f172a;z-index:2147483646;';
  iframe.addEventListener('load', _onPosShellFrameLoad);
  shell.iframe = iframe;
  iframe.src = location.href;
  document.documentElement.style.overflow = 'hidden';
  if (document.body) document.body.style.overflow = 'hidden';
  document.documentElement.appendChild(iframe);
  return shell;
}

function _onFullscreenChange() {
  const shell = _posShellTop();
  if (shell) {
    // El shell (iframe) sigue vivo; solo cambia el estado de pantalla completa
    if (_fsElement()) {
      _disarmFullscreenReentry();
      if (shell.wanted) _lockEscapeKey();
    } else {
      _unlockEscapeKey();
      if (shell.wanted) _armFullscreenReentry();
    }
    _syncFullscreenUI();
    return;
  }

  const isFs = !!_fsElement();
  if (isFs) {
    _disarmFullscreenReentry();
    if (_fsWanted) {
      _lockEscapeKey();
    } else {
      _unlockEscapeKey();
      try {
        if (document.exitFullscreen) {
          const p = document.exitFullscreen();
          if (p && p.catch) p.catch(() => {});
        }
      } catch (e) {}
    }
  } else {
    _unlockEscapeKey();
    if (_fsWanted) _armFullscreenReentry();
  }
  _updateFullscreenBtn();
}

function toggleFullScreen() {
  // Click dentro del iframe del shell: delegar en la ventana superior
  const shellParent = _posShellParent();
  if (shellParent) {
    try { shellParent.toggleFullScreen(); } catch (e) {}
    return;
  }

  const now = Date.now();
  // Evita que un doble toque accidental en el icono active y desactive a la vez
  if (now - _fsLastToggle < 350) return;
  _fsLastToggle = now;

  if (!_fsSupported()) {
    console.warn('La pantalla completa no está disponible en este navegador.');
    return;
  }

  const shell = _posShellTop();

  // El shell ya existe: solo alternar pantalla completa (el iframe se conserva
  // para no perder el estado de la página en la que está el usuario)
  if (shell) {
    if (shell.wanted && _fsElement()) {
      shell.wanted = false;
      try { sessionStorage.removeItem(FULLSCREEN_KEY); } catch (e) {}
      _unlockEscapeKey();
      try {
        if (document.exitFullscreen) {
          const p = document.exitFullscreen();
          if (p && p.catch) p.catch(() => {});
        } else if (document.webkitExitFullscreen) {
          document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
          document.msExitFullscreen();
        }
      } catch (e) {}
      _syncFullscreenUI();
      return;
    }
    shell.wanted = true;
    try { sessionStorage.setItem(FULLSCREEN_KEY, '1'); } catch (e) {}
    _requestTopFullscreen(function () { _armFullscreenReentry(); });
    _syncFullscreenUI();
    return;
  }

  // Primera vez: activar el modo persistente (shell + pantalla completa)
  _fsWanted = true;
  try { sessionStorage.setItem(FULLSCREEN_KEY, '1'); } catch (e) {}
  _createPosShell();
  _requestTopFullscreen(function () { _armFullscreenReentry(); });
  _syncFullscreenUI();
}

function initFullscreenMode() {
  // Dentro del iframe del shell: el control de pantalla completa lo lleva la ventana superior
  const shellParent = _posShellParent();
  if (shellParent) {
    _fsWanted = !!(shellParent.__posShell && shellParent.__posShell.wanted);
    _updateFullscreenBtn();
    return;
  }

  try { _fsWanted = sessionStorage.getItem(FULLSCREEN_KEY) === '1'; } catch (e) { _fsWanted = false; }
  _updateFullscreenBtn();

  if (_fsWanted && _fsSupported()) {
    // Se recargó la página superior con el modo activo: recrear el shell con la
    // página actual y recuperar la pantalla completa en el primer toque.
    _createPosShell();
    _requestTopFullscreen(function () { _armFullscreenReentry(); });
    _armFullscreenReentry();
  }
}

document.addEventListener('fullscreenchange', _onFullscreenChange);
document.addEventListener('webkitfullscreenchange', _onFullscreenChange);
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initFullscreenMode);
} else {
  initFullscreenMode();
}

// ── Dropdown de Notificaciones ────────────────────────────────────
function toggleNotifDropdown() {
  const menu = document.getElementById('notifDropdownMenu');
  if (menu) {
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
  }
}

// ── Acordeón del menú lateral (Función de Módulos Desplegables) ────
function toggleNavGroup(headerEl) {
  const group = headerEl.closest('.nav-group');
  if (!group) return;

  // En modo colapsado (solo iconos) desplegamos un flyout lateral con las opciones
  const wrapper = document.querySelector('.app-wrapper');
  if (wrapper && wrapper.classList.contains('sidebar-collapsed') && window.innerWidth > MOBILE_SIDEBAR_MAX) {
    openSidebarFlyout(group, headerEl);
    return;
  }

  closeSidebarFlyout();
  const wasOpen = group.classList.contains('open');

  // En modo acordeón inteligente: cerramos los otros grupos para mantener el menú despejado
  document.querySelectorAll('.nav-group.open').forEach(g => {
    if (g !== group) {
      g.classList.remove('open');
    }
  });

  // Alternar el grupo clickeado
  const willOpen = !wasOpen;
  group.classList.toggle('open', willOpen);

  const name = group.dataset.group;
  if (willOpen) {
    localStorage.setItem(ACTIVE_GROUP_KEY, name);
  } else {
    localStorage.removeItem(ACTIVE_GROUP_KEY);
  }
}

// ── Apertura / cierre animado de modales de detalle (desde abajo) ──
function abrirModalAnimado(id) {
  const modal = typeof id === 'string' ? document.getElementById(id) : id;
  if (!modal) return;
  clearTimeout(modal._animCloseTimer);
  modal.classList.remove('visible');
  modal.style.display = 'flex';
  // Forzar reflow para que la transición desde abajo siempre se reproduzca
  void modal.offsetHeight;
  requestAnimationFrame(() => modal.classList.add('visible'));
}

function cerrarModalAnimado(id, callback) {
  const modal = typeof id === 'string' ? document.getElementById(id) : id;
  if (!modal || modal.style.display === 'none') return;
  modal.classList.remove('visible');
  clearTimeout(modal._animCloseTimer);
  modal._animCloseTimer = setTimeout(() => {
    modal.style.display = 'none';
    if (typeof callback === 'function') callback();
  }, 370);
}

// ── Flyout de submenú cuando el sidebar está colapsado ─────────────
let _sidebarFlyoutGroup = null;

function closeSidebarFlyout() {
  const existing = document.getElementById('sidebarFlyout');
  if (existing) existing.remove();
  _sidebarFlyoutGroup = null;
}

function openSidebarFlyout(group, headerEl) {
  const existing = document.getElementById('sidebarFlyout');
  const sameGroup = _sidebarFlyoutGroup === group;
  closeSidebarFlyout();
  if (sameGroup) return;

  const links = Array.from(group.querySelectorAll('.nav-group-wrap .nav-subitem'));
  if (!links.length) return;

  const sidebar = document.getElementById('sidebar');
  const flyout = document.createElement('div');
  flyout.id = 'sidebarFlyout';
  flyout.className = 'sidebar-flyout';

  const title = document.createElement('div');
  title.className = 'sidebar-flyout-title';
  title.textContent = (group.querySelector('.nav-label')?.textContent || '').trim();
  flyout.appendChild(title);

  links.forEach(link => {
    const clone = link.cloneNode(true);
    clone.classList.remove('active');
    if (link.classList.contains('active')) clone.classList.add('active');
    flyout.appendChild(clone);
  });

  document.body.appendChild(flyout);
  _sidebarFlyoutGroup = group;

  const sideRect = sidebar ? sidebar.getBoundingClientRect() : { right: 68 };
  const headRect = headerEl.getBoundingClientRect();
  const flyRect = flyout.getBoundingClientRect();
  const left = Math.round(sideRect.right + 10);
  let top = Math.round(headRect.top);
  const maxTop = window.innerHeight - flyRect.height - 12;
  if (top > maxTop) top = Math.max(12, maxTop);

  flyout.style.left = left + 'px';
  flyout.style.top = top + 'px';
}

document.addEventListener('click', (e) => {
  const flyout = document.getElementById('sidebarFlyout');
  if (!flyout) return;
  if (flyout.contains(e.target)) return;
  if (e.target.closest('.nav-group-header')) return;
  closeSidebarFlyout();
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeSidebarFlyout();
});
window.addEventListener('resize', closeSidebarFlyout);

// Mantener sincronizado el sidebar móvil al cambiar de tamaño la ventana
let _sidebarResizeRaf = null;
window.addEventListener('resize', () => {
  if (_sidebarResizeRaf) cancelAnimationFrame(_sidebarResizeRaf);
  _sidebarResizeRaf = requestAnimationFrame(() => {
    _sidebarResizeRaf = null;
    const sidebar = document.getElementById('sidebar');
    if (!_sidebarIsMobile() && sidebar && sidebar.classList.contains('open')) {
      sidebar.classList.remove('open');
    }
    _syncSidebarBackdrop();
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const wrapper = document.querySelector('.app-wrapper');

  // Restaurar estado colapsado en desktop si el usuario lo guardó
  if (window.innerWidth > MOBILE_SIDEBAR_MAX && localStorage.getItem(SIDEBAR_COLLAPSED_KEY) === '1') {
    if (wrapper) wrapper.classList.add('sidebar-collapsed');
  }
  _syncSidebarBackdrop();

  // Sidebar móvil: cerrar con backdrop, con Escape o al elegir un enlace
  const sidebarBackdrop = document.getElementById('sidebarBackdrop');
  if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeMobileSidebar);
  const sidebarEl = document.getElementById('sidebar');
  if (sidebarEl) {
    sidebarEl.addEventListener('click', (e) => {
      if (_sidebarIsMobile() && e.target.closest('a')) closeMobileSidebar();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && document.body.classList.contains('sidebar-open')) closeMobileSidebar();
  });

  // Restaurar Modo Oscuro si estaba activo
  const isDarkActive = localStorage.getItem(DARK_MODE_KEY) === '1' || localStorage.getItem('digitalspos_monochrome_mode') === '1';
  if (isDarkActive) {
    document.body.classList.add('dark-mode', 'monochrome-mode');
    document.documentElement.classList.add('dark-mode', 'monochrome-mode');
    const darkBtn = document.getElementById('monochromeToggleBtn');
    if (darkBtn) {
      darkBtn.classList.add('active-dark');
      darkBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
      darkBtn.title = 'Cambiar a Modo Claro';
    }
  }

  // Acordeón: asegurar que el grupo activo de la página actual esté abierto
  const activeSubitem = document.querySelector('.nav-subitem.active');
  if (activeSubitem) {
    const parentGroup = activeSubitem.closest('.nav-group');
    if (parentGroup) {
      document.querySelectorAll('.nav-group.open').forEach(g => {
        if (g !== parentGroup) g.classList.remove('open');
      });
      parentGroup.classList.add('open');
    }
  } else {
    const lastOpen = localStorage.getItem(ACTIVE_GROUP_KEY);
    if (lastOpen) {
      const g = document.querySelector(`.nav-group[data-group="${lastOpen}"]`);
      if (g) g.classList.add('open');
    }
  }

  // Auto-ocultar flash messages
  const flash = document.getElementById('flash-msg');
  if (flash) {
    setTimeout(() => {
      flash.style.transition = 'opacity .4s';
      flash.style.opacity    = '0';
      setTimeout(() => flash.remove(), 400);
    }, 4000);
  }

  // Cerrar elementos emergentes al hacer clic fuera
  document.addEventListener('click', e => {
    const sidebar = document.getElementById('sidebar');
    const toggle  = document.getElementById('sidebarToggle');
    const notifBtn  = document.querySelector('.notif-btn');
    const notifMenu = document.getElementById('notifDropdownMenu');

    // Cerrar sidebar en mobile al hacer click afuera
    if (sidebar && sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) && e.target !== toggle && (!toggle || !toggle.contains(e.target))) {
      closeMobileSidebar();
    }

    // Cerrar dropdown de notificaciones si hace clic afuera
    if (notifMenu && notifMenu.style.display !== 'none') {
      if (!notifMenu.contains(e.target) && (!notifBtn || !notifBtn.contains(e.target))) {
        notifMenu.style.display = 'none';
      }
    }
  });
});

// ── Animación global de carga con el logo de la empresa ───────────
// Muestra un panel que sube desde abajo (partials.page_loader) cada vez que
// el usuario abre una funcionalidad que navega o envía un formulario.
(function initPageLoader() {
  // Sin retrasos: la animación se muestra y la navegación continúa de inmediato.
  let autoHideTimer = null;

  function loaderEl() {
    return document.getElementById('posPageLoader');
  }

  function showPageLoader() {
    const loader = loaderEl();
    if (!loader) return;
    clearTimeout(autoHideTimer);
    loader.classList.add('is-visible');
    loader.setAttribute('aria-hidden', 'false');
    // Seguridad: si la acción no llega a navegar (p. ej. cancelada o AJAX), ocultar.
    autoHideTimer = setTimeout(hidePageLoader, 6500);
  }

  function hidePageLoader() {
    const loader = loaderEl();
    if (!loader) return;
    clearTimeout(autoHideTimer);
    loader.classList.remove('is-visible');
    loader.setAttribute('aria-hidden', 'true');
  }

  window.posShowPageLoader = showPageLoader;
  window.posHidePageLoader = hidePageLoader;

  function clickModificado(e) {
    return e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey;
  }

  function enlaceNavega(a, e) {
    if (!a || clickModificado(e)) return false;
    if (a.hasAttribute('download') || a.hasAttribute('data-no-loader')) return false;
    const target = (a.getAttribute('target') || '').toLowerCase().trim();
    if (target && target !== '_self') return false;
    const raw = (a.getAttribute('href') || '').trim();
    if (!raw || raw === '#' || raw.startsWith('#') || /^javascript:/i.test(raw) || /^mailto:|^tel:/i.test(raw)) return false;
    try {
      const u = new URL(a.href, location.href);
      if (u.origin !== location.origin) return false;
      if (u.pathname === location.pathname && u.search === location.search) return false;
    } catch (err) {
      return false;
    }
    return true;
  }

  // Se escucha en fase burbuja y sin preventDefault: si otro handler ya
  // canceló el clic (modales, confirmaciones, AJAX), no se muestra nada.
  document.addEventListener('click', function (e) {
    if (e.defaultPrevented) return;
    if (e.target && e.target.closest && e.target.closest('[data-no-loader]')) return;

    const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (a && enlaceNavega(a, e)) {
      showPageLoader();
      return;
    }

    const btn = e.target && e.target.closest ? e.target.closest('button[onclick], input[type="button"][onclick], input[type="submit"][onclick], [role="button"][onclick]') : null;
    if (btn && !btn.disabled && !btn.hasAttribute('data-no-loader')) {
      const code = btn.getAttribute('onclick') || '';
      const navega = /location\s*\.\s*(href|assign|replace|reload)\b/i.test(code) || /\.submit\s*\(/i.test(code);
      const soloModal = /window\.open\s*\(/i.test(code) && !/location\s*\./i.test(code);
      if (navega && !soloModal) showPageLoader();
    }
  }, false);

  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    const form = e.target;
    if (!form || form.tagName !== 'FORM') return;
    if (form.hasAttribute('data-no-loader') || (form.closest && form.closest('[data-no-loader]'))) return;
    const target = (form.getAttribute('target') || '').toLowerCase().trim();
    if (target && target !== '_self') return;
    const action = (form.getAttribute('action') || '').trim();
    if (/^javascript:/i.test(action)) return;
    showPageLoader();
  }, false);

  window.addEventListener('pageshow', hidePageLoader);
  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'visible') hidePageLoader();
  });
  window.addEventListener('pagehide', function () {
    clearTimeout(autoHideTimer);
  });
})();

// ── Tablas responsivas: envuelve tablas sin contenedor con scroll ──
// Las tablas anchas se desplazan horizontalmente dentro de su tarjeta sin
// romper el ancho de la página en móviles y tablets.
(function initResponsiveTables() {
  function wrapTable(table) {
    if (!table || table.tagName !== 'TABLE') return;
    if (table.closest('.table-responsive')) return;
    if (table.hasAttribute('data-no-responsive')) return;
    if (table.closest('[data-no-responsive-wrap]')) return;
    var parent = table.parentElement;
    if (!parent) return;
    if (parent.closest('table')) return; // tablas anidadas: no envolver
    var wrap = document.createElement('div');
    wrap.className = 'table-responsive';
    parent.insertBefore(wrap, table);
    wrap.appendChild(table);
  }

  function scan(root) {
    if (!root || !root.querySelectorAll) return;
    root.querySelectorAll('table').forEach(wrapTable);
  }

  function start() {
    scan(document);
    if (typeof MutationObserver === 'undefined' || !document.body) return;
    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        m.addedNodes.forEach(function (node) {
          if (node.nodeType !== 1) return;
          if (node.tagName === 'TABLE') wrapTable(node);
          else scan(node);
        });
      });
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
