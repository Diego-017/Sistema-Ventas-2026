<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') — DigitalsPos</title>
<link rel="stylesheet" href="{{ asset('vendor/fonts/nunito/nunito.css') }}?v={{ @filemtime(public_path('vendor/fonts/nunito/nunito.css')) ?: time() }}">
<link rel="stylesheet" href="{{ asset('vendor/fontawesome/all.min.css') }}?v={{ @filemtime(public_path('vendor/fontawesome/all.min.css')) ?: time() }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: time() }}">
<script>
  (function() {
    var stored = localStorage.getItem('digitalspos_dark_mode');
    var isDark = stored === null || stored === '1' || localStorage.getItem('digitalspos_monochrome_mode') === '1';
    if (isDark) {
      document.documentElement.classList.add('dark-mode', 'monochrome-mode');
    }
  })();
  document.addEventListener('DOMContentLoaded', function() {
    if (document.documentElement.classList.contains('dark-mode')) {
      document.body.classList.add('dark-mode', 'monochrome-mode');
    }
  });
</script>
@stack('head')
</head>
<body class="{{ request()->routeIs('ventas.nueva') ? 'pos-sale-fullscreen' : '' }}">
<div class="app-wrapper">

  <aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
      <span class="brand-icon"><i class="fa-solid fa-store" style="color:#38bdf8"></i></span>
      <div>
        <div class="brand-name">{{ \App\Models\Configuracion::get('eslogan','DigitalsPos') }}</div>
        <div class="brand-sub">{{ \App\Models\Configuracion::get('nombre_negocio','Mi Negocio') }}</div>
      </div>
    </a>

    <nav class="sidebar-nav" id="sidebarNav">
      <a href="{{ route('dashboard') }}" class="nav-item nav-top {{ request()->routeIs('dashboard') ? 'active':'' }}">
        <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span><span class="nav-label">Inicio</span>
      </a>

      @php
        $stockBajoCount   = $layoutStockBajoCount ?? \App\Models\Producto::activo()->lowStock()->count();
        $creditosVencidos = $layoutCreditosVencidos ?? \App\Models\Credito::where('estado','vencido')->count();
        $cajaAbiertaNav   = \App\Models\Caja::abierta();
        $authU            = request()->attributes->get('authUser') ?: \App\Models\Usuario::find(session('user_id'));
        $esAdmin          = $authU ? $authU->rol === 'admin' : ((session('user')['rol'] ?? session('user.rol')) === 'admin');
        $can              = fn (...$perms) => $authU ? $authU->tieneAlgunPermiso($perms) : false;

        // Determina qué grupo debe abrirse automáticamente según la ruta activa
        $openVentas      = request()->routeIs(['ventas.*']);
        $openCotizaciones= request()->routeIs('cotizaciones.*');
        $openClientes    = request()->routeIs(['clientes.*','rutas.*']);
        $openCreditos    = request()->routeIs('creditos.*');
        $openProductos   = request()->routeIs(['productos.*']);
        $openCategorias  = request()->routeIs(['categorias.*','subcategorias.*']);
        $openCompras     = request()->routeIs('compras.*');
        $openStock       = request()->is('inventario/stock', 'inventario/stock-lote', 'inventario/traslados*', 'inventario/cargas*');
        $openControl     = request()->is('inventario/margenes*', 'inventario/vencimientos*', 'inventario/hoja-conteo*');
        $openProveedores = request()->routeIs('proveedores.*');
        $openImpresoras  = request()->routeIs('impresoras.*');
        $openCajas       = request()->is('caja*');
        $openReportes    = request()->routeIs('reportes.*');
        $openAdmin       = request()->routeIs(['usuarios.*','configuracion.*']);
      @endphp

      {{-- VENTAS --}}
      <div class="nav-group {{ $openVentas ? 'open':'' }}" data-group="ventas">
        <button type="button" class="nav-group-header {{ $openVentas ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-cart-shopping"></i></span><span class="nav-label">Ventas</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('ventas.nueva') }}" class="nav-subitem {{ request()->routeIs('ventas.nueva') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Agregar Ventas</span>
          </a>
          <a href="{{ route('ventas.index') }}" class="nav-subitem {{ request()->routeIs(['ventas.index','ventas.ver']) ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Ventas</span>
          </a>
          @if($esAdmin)
          <a href="{{ route('ventas.vendedor') }}" class="nav-subitem {{ request()->routeIs('ventas.vendedor') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Ventas por Vendedor</span>
          </a>
          @endif
        </div></div>
      </div>

      {{-- COTIZACIONES --}}
      <div class="nav-group {{ $openCotizaciones ? 'open':'' }}" data-group="cotizaciones">
        <button type="button" class="nav-group-header {{ $openCotizaciones ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-file-invoice"></i></span><span class="nav-label">Cotizaciones</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('cotizaciones.nueva') }}" class="nav-subitem {{ request()->routeIs('cotizaciones.nueva') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Nueva Cotización</span>
          </a>
          <a href="{{ route('cotizaciones.index') }}" class="nav-subitem {{ request()->routeIs(['cotizaciones.index','cotizaciones.show']) ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Cotizaciones</span>
          </a>
        </div></div>
      </div>

      {{-- CLIENTES --}}
      <div class="nav-group {{ $openClientes ? 'open':'' }}" data-group="clientes">
        <button type="button" class="nav-group-header {{ $openClientes ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-users"></i></span><span class="nav-label">Clientes</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('clientes.index') }}" class="nav-subitem {{ request()->routeIs('clientes.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Cliente</span>
          </a>
          <a href="{{ route('rutas.index') }}" class="nav-subitem {{ request()->routeIs('rutas.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Rutas</span>
          </a>
        </div></div>
      </div>

      {{-- CUENTAS POR COBRAR --}}
      <div class="nav-group {{ $openCreditos ? 'open':'' }}" data-group="creditos">
        <button type="button" class="nav-group-header {{ $openCreditos ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-credit-card"></i></span><span class="nav-label">Cuentas por Cobrar</span>
          @if($creditosVencidos > 0)<span class="badge-nav danger">{{ $creditosVencidos }}</span>@endif
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('creditos.index') }}" class="nav-subitem {{ request()->routeIs('creditos.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Créditos</span>
          </a>
        </div></div>
      </div>

      {{-- PRODUCTOS --}}
      <div class="nav-group {{ $openProductos ? 'open':'' }}" data-group="productos">
        <button type="button" class="nav-group-header {{ $openProductos ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></span><span class="nav-label">Productos</span>
          @if($stockBajoCount > 0)<span class="badge-nav danger">{{ $stockBajoCount }}</span>@endif
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          @if($can('productos'))
          <a href="{{ route('productos.crear') }}" class="nav-subitem {{ request()->routeIs('productos.crear') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Nuevo Producto</span>
          </a>
          @endif
          <a href="{{ route('productos.index') }}" class="nav-subitem {{ request()->routeIs('productos.index') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Productos</span>
          </a>
          <a href="{{ route('productos.catalogo') }}" class="nav-subitem {{ request()->routeIs('productos.catalogo') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Catálogo de Productos</span>
          </a>
        </div></div>
      </div>

      {{-- CATEGORÍAS --}}
      <div class="nav-group {{ $openCategorias ? 'open':'' }}" data-group="categorias">
        <button type="button" class="nav-group-header {{ $openCategorias ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-tags"></i></span><span class="nav-label">Categorías</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('categorias.index') }}" class="nav-subitem {{ request()->routeIs('categorias.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Categorías</span>
          </a>
          <a href="{{ route('subcategorias.index') }}" class="nav-subitem {{ request()->routeIs('subcategorias.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Subcategorías</span>
          </a>
        </div></div>
      </div>

      {{-- COMPRAS --}}
      @if($can('compras','compras_ver'))
      <div class="nav-group {{ $openCompras ? 'open':'' }}" data-group="compras">
        <button type="button" class="nav-group-header {{ $openCompras ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-truck-ramp-box"></i></span><span class="nav-label">Compras</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          @if($can('compras'))
          <a href="{{ route('compras.crear') }}" class="nav-subitem {{ request()->routeIs('compras.crear') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Nueva Compra</span>
          </a>
          @endif
          <a href="{{ route('compras.index') }}" class="nav-subitem {{ request()->routeIs(['compras.index','compras.ver']) ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Compras</span>
          </a>
        </div></div>
      </div>
      @endif

      {{-- INVENTARIO --}}
      @if($can('inventario','inventario_ajustar','productos_ver'))
      <div class="nav-group {{ $openStock ? 'open':'' }}" data-group="inventario">
        <button type="button" class="nav-group-header {{ $openStock ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-warehouse"></i></span><span class="nav-label">Inventario</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          @if($can('inventario','productos_ver'))
          <a href="{{ route('inventario.stock') }}" class="nav-subitem {{ request()->is('inventario/stock') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Consultar Stock</span>
          </a>
          @endif
          @if($can('inventario','inventario_ajustar'))
          <a href="{{ route('inventario.stock_lote') }}" class="nav-subitem {{ request()->is('inventario/stock-lote') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Consulta de Stock Lote</span>
          </a>
          <a href="{{ route('inventario.cargas.index') }}" class="nav-subitem {{ request()->is('inventario/cargas*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Cargas</span>
          </a>
          <a href="{{ route('inventario.traslados') }}" class="nav-subitem {{ request()->is('inventario/traslados') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Traslados</span>
          </a>
          @endif
        </div></div>
      </div>
      @endif

      {{-- CONTROL DE INVENTARIO --}}
      @if($can('conteos','inventario','inventario_ajustar','costos','productos_ver'))
      <div class="nav-group {{ $openControl ? 'open':'' }}" data-group="control-inventario">
        <button type="button" class="nav-group-header {{ $openControl ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-clipboard-check"></i></span><span class="nav-label">Control de Inventario</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          @if($can('conteos','inventario'))
          <a href="{{ route('inventario.hoja_conteo') }}" class="nav-subitem {{ request()->routeIs('inventario.hoja_conteo*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Hoja de Conteo</span>
          </a>
          @endif
          @if($can('inventario','productos_ver'))
          <a href="{{ route('inventario.vencimientos') }}" class="nav-subitem {{ request()->is('inventario/vencimientos') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Vencimientos</span>
          </a>
          @endif
          @if($esAdmin)
          <a href="{{ route('inventario.margenes') }}" class="nav-subitem {{ request()->is('inventario/margenes') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Tabla de Márgenes</span>
          </a>
          @endif
        </div></div>
      </div>
      @endif

      {{-- PROVEEDORES --}}
      <div class="nav-group {{ $openProveedores ? 'open':'' }}" data-group="proveedores">
        <button type="button" class="nav-group-header {{ $openProveedores ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-truck"></i></span><span class="nav-label">Proveedores</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('proveedores.index') }}" class="nav-subitem {{ request()->routeIs('proveedores.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Proveedor</span>
          </a>
        </div></div>
      </div>

      @if($esAdmin)
      {{-- IMPRESORAS --}}
      <div class="nav-group {{ $openImpresoras ? 'open':'' }}" data-group="impresoras">
        <button type="button" class="nav-group-header {{ $openImpresoras ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-print"></i></span><span class="nav-label">Impresoras</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('impresoras.index') }}" class="nav-subitem {{ request()->routeIs('impresoras.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Impresoras</span>
          </a>
        </div></div>
      </div>
      @endif

      {{-- CAJAS Y FINANZAS --}}
      <div class="nav-group {{ $openCajas ? 'open':'' }}" data-group="cajas">
        <button type="button" class="nav-group-header {{ $openCajas ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-cash-register"></i></span><span class="nav-label">Cajas y Finanzas</span>
          @if($cajaAbiertaNav)<span class="badge-nav success">Abierta</span>@endif
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('caja.administrar_corte') }}" class="nav-subitem {{ request()->routeIs(['caja.administrar_corte','caja.index','caja.form_apertura','caja.form_cierre']) ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Corte</span>
          </a>
          <a href="{{ route('caja.movimientos') }}" class="nav-subitem {{ request()->is('caja/movimientos*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Administrar Movimientos</span>
          </a>
          <a href="{{ route('caja.reporte_movimientos') }}" class="nav-subitem {{ request()->routeIs('caja.reporte_movimientos') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Reporte de Movimientos</span>
          </a>
          @if($esAdmin)
          <a href="{{ route('caja.historial') }}" class="nav-subitem {{ request()->is('caja/historial*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Historial de Cortes</span>
          </a>
          @endif
        </div></div>
      </div>

      @if($can('reportes','reportes_exportar','costos','inventario'))
      {{-- REPORTES --}}
      <div class="nav-group {{ $openReportes ? 'open':'' }}" data-group="reportes">
        <button type="button" class="nav-group-header {{ $openReportes ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-chart-pie"></i></span><span class="nav-label">Reportes</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
                    <a href="{{ route('reportes.index') }}" class="nav-subitem {{ request()->routeIs('reportes.index', 'reportes.estadisticas') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Reportes y Estadísticas</span>
          </a>
          <a href="{{ route('reportes.kardex.buscar') }}" class="nav-subitem {{ request()->is('reportes/kardex*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Reporte Kardex</span>
          </a>
        </div></div>
      </div>

      {{-- ADMINISTRACIÓN --}}
      <div class="nav-group {{ $openAdmin ? 'open':'' }}" data-group="admin">
        <button type="button" class="nav-group-header {{ $openAdmin ? 'active':'' }}" onclick="toggleNavGroup(this)">
          <span class="nav-icon"><i class="fa-solid fa-gear"></i></span><span class="nav-label">Administración</span>
          <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        <div class="nav-group-wrap"><div class="nav-group-body">
          <a href="{{ route('dashboard.contenido') }}" class="nav-subitem {{ request()->routeIs('dashboard.contenido') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Contenido del Sistema</span>
          </a>
          <a href="{{ route('usuarios.index') }}" class="nav-subitem {{ request()->routeIs('usuarios.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Usuarios</span>
          </a>
          <a href="{{ route('configuracion.index') }}" class="nav-subitem {{ request()->routeIs('configuracion.*') ? 'active':'' }}">
            <span class="nav-dot"></span><span>Configuración</span>
          </a>
        </div></div>
      </div>
      @endif
    </nav>

    <div class="sidebar-user">
      <div class="user-info">
        <span class="user-avatar">{{ strtoupper(substr(session('user.nombre','U'),0,1)) }}</span>
        <div>
          <div class="user-name">{{ session('user.nombre') }}</div>
          <div class="user-role">{{ session('user.rol') }}</div>
        </div>
      </div>
      <div class="user-actions">
        <a href="{{ route('perfil') }}" class="btn-profile">Mi Perfil</a>
        <a href="{{ route('logout') }}" class="btn-logout">Salir</a>
      </div>
    </div>
  </aside>

  <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

  <main class="main-content">
    <header class="top-bar">
      <div class="top-bar-left">
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" title="Contraer / Expandir menú lateral" aria-controls="sidebar" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
        <span class="top-company-badge"><i class="fa-solid fa-store" style="margin-right:6px"></i>{{ \App\Models\Configuracion::get('nombre_negocio', 'Super Emmanuel') }}</span>
      </div>

      <div class="top-bar-right">
        @if(\App\Models\Caja::abierta())
          <a href="{{ route('caja.administrar_corte') }}" class="caja-badge open" title="Ver estado de caja actual">
            <span class="pulse-dot"></span> Caja Abierta
          </a>
        @else
          <a href="{{ route('caja.administrar_corte') }}" class="caja-badge closed" title="Realizar apertura de caja">
            <i class="fa-solid fa-circle-xmark" style="margin-right:4px"></i> Sin Caja
          </a>
        @endif

        <a href="{{ route('impresoras.index') }}" class="top-icon-btn" title="Impresoras y Terminales POS">
          <i class="fa-solid fa-print"></i>
        </a>

        <div class="top-icon-dropdown" style="position:relative">
          <button type="button" class="top-icon-btn notif-btn" onclick="toggleNotifDropdown()" title="Notificaciones del sistema">
            <i class="fa-solid fa-bell"></i>
            @php $totalAlertas = $stockBajoCount + $creditosVencidos; @endphp
            @if($totalAlertas > 0)
              <span class="notif-count">{{ $totalAlertas }}</span>
            @endif
          </button>
          <div id="notifDropdownMenu" class="notif-dropdown-panel" style="display:none">
            <div class="notif-panel-header">Alertas del Sistema</div>
            @if($stockBajoCount > 0)
              <a href="{{ route('inventario.stock') }}" class="notif-item danger">
                <i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px"></i> {{ $stockBajoCount }} productos con stock bajo o agotado.
              </a>
            @endif
            @if($creditosVencidos > 0)
              <a href="{{ route('creditos.index') }}" class="notif-item warning">
                <i class="fa-solid fa-credit-card" style="color:#f59e0b; margin-right:6px"></i> {{ $creditosVencidos }} créditos con plazo vencido.
              </a>
            @endif
            @if($totalAlertas === 0)
              <div class="notif-item-empty"><i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px"></i> Todo en orden. No hay alertas activas.</div>
            @endif
          </div>
        </div>

        <button type="button" class="top-icon-btn" id="monochromeToggleBtn" onclick="toggleDarkMode()" title="Modo Oscuro / Modo Claro">
          <i class="fa-solid fa-circle-half-stroke"></i>
        </button>

        <button type="button" class="top-icon-btn" id="fullscreenToggleBtn" onclick="toggleFullScreen()" title="Pantalla completa (Modo POS)" aria-pressed="false">
          <i class="fa-solid fa-expand"></i>
        </button>

        <div class="top-user-pill">
          <span class="user-avatar-mini">{{ strtoupper(substr(session('user.nombre', 'U'), 0, 1)) }}</span>
          <div class="user-meta-mini">
            <span class="user-name-mini">{{ session('user.nombre', 'yancilp') }}</span>
            <span class="user-status-online"><span class="status-dot"></span> En línea</span>
          </div>
        </div>
      </div>
    </header>

    <div class="content-area">
      @if(session('success'))
        <div class="alert alert-success" id="flash-msg">
          <span><i class="fa-solid fa-circle-check" style="margin-right:6px"></i>{{ session('success') }}</span>
          <button onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer"><i class="fa-solid fa-xmark"></i></button>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-error" id="flash-msg">
          <span><i class="fa-solid fa-circle-xmark" style="margin-right:6px"></i>{{ session('error') }}</span>
          <button onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer"><i class="fa-solid fa-xmark"></i></button>
        </div>
      @endif
      @if(isset($errors) && $errors->any())
        <div class="alert alert-error">
          <ul style="margin:0;padding-left:16px">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </div>
  </main>
</div>
@include('partials.page_loader')
<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) ?: time() }}"></script>
@stack('scripts')
</body>
</html>
