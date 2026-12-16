// DigitalsPos — Enterprise POS App JS

const SIDEBAR_COLLAPSED_KEY = 'digitalspos_sidebar_collapsed';
const DARK_MODE_KEY         = 'digitalspos_dark_mode';
const ACTIVE_GROUP_KEY      = 'digitalspos_active_nav_group';

// ── Toggle de Modo Oscuro (Convierte paneles blancos a oscuro con letras blancas) ────
function toggleDarkMode() {
  const isDark = document.body.classList.toggle('dark-mode');
  document.body.classList.toggle('monochrome-mode', isDark);
  document.documentElement.classList.toggle('dark-mode', isDark);
  document.documentElement.classList.toggle('monochrome-mode', isDark);
  localStorage.setItem(DARK_MODE_KEY, isDark ? '1' : '0');
  localStorage.setItem('digitalspos_monochrome_mode', isDark ? '1' : '0');

  const btn = document.getElementById('monochromeToggleBtn');
  if (btn) {
    btn.classList.toggle('active-dark', isDark);
    btn.innerHTML = isDark ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
    btn.title = isDark ? 'Cambiar a Modo Claro' : 'Cambiar a Modo Oscuro';
  }
}

// Alias para compatibilidad con código existente
const toggleMonochromeMode = toggleDarkMode;

// ── Toggle de barra lateral (3 barras / Hamburguesa) ─────────────
function toggleSidebar() {
  const wrapper = document.querySelector('.app-wrapper');
  const sidebar = document.getElementById('sidebar');
  closeSidebarFlyout();

  if (window.innerWidth <= 768) {
    if (sidebar) sidebar.classList.toggle('open');
  } else {
    if (wrapper) {
      const isCollapsed = wrapper.classList.toggle('sidebar-collapsed');
      localStorage.setItem(SIDEBAR_COLLAPSED_KEY, isCollapsed ? '1' : '0');
    }
  }
}

// ── Pantalla Completa (Modo Quiosco / POS) ────────────────────────
function toggleFullScreen() {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen().catch(err => {
      console.warn("Error al activar pantalla completa: ", err);
    });
  } else {
    if (document.exitFullscreen) {
      document.exitFullscreen();
    }
  }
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
  if (wrapper && wrapper.classList.contains('sidebar-collapsed') && window.innerWidth > 768) {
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

document.addEventListener('DOMContentLoaded', () => {
  const wrapper = document.querySelector('.app-wrapper');

  // Restaurar estado colapsado en desktop si el usuario lo guardó
  if (window.innerWidth > 768 && localStorage.getItem(SIDEBAR_COLLAPSED_KEY) === '1') {
    if (wrapper) wrapper.classList.add('sidebar-collapsed');
  }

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
        !sidebar.contains(e.target) && e.target !== toggle && !toggle.contains(e.target)) {
      sidebar.classList.remove('open');
    }

    // Cerrar dropdown de notificaciones si hace clic afuera
    if (notifMenu && notifMenu.style.display !== 'none') {
      if (!notifMenu.contains(e.target) && (!notifBtn || !notifBtn.contains(e.target))) {
        notifMenu.style.display = 'none';
      }
    }
  });
});
