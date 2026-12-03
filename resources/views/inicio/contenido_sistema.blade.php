@extends('layouts.main')
@section('title', 'Contenido del Sistema')

@section('content')
<div class="page-header" style="margin-bottom: 22px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0; display:flex; align-items:center; gap:10px">
      <i class="fa-solid fa-folder-open" style="color:#eab308"></i> Contenido del Sistema
    </h1>
    <p class="page-sub" style="color:#94a3b8; margin-top:4px">
      Métricas y catálogos globales registrados en la plataforma
    </p>
  </div>
  <div style="display:flex; gap:10px">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="font-weight:700">
      <i class="fa-solid fa-arrow-left"></i> Volver al Inicio
    </a>
  </div>
</div>

<div class="card" style="border-radius:12px; padding:22px">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
    <h3 style="font-size:1.05rem; font-weight:800; margin:0; display:flex; align-items:center; gap:8px">
      <i class="fa-solid fa-cubes" style="color:#38bdf8"></i> Resumen de Catálogos y Módulos
    </h3>
    <span style="font-size:0.82rem; color:#94a3b8">Acceso directo a cada módulo administrativo</span>
  </div>

  <div class="system-counters-grid">
    {{-- 1. Usuarios Registrados (Amarillo) --}}
    <div class="sys-card sys-yellow">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalUsuarios }}</div>
          <div class="sys-label">Usuarios Registrados</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-user-plus"></i></div>
      </div>
      <a href="{{ route('usuarios.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>

    {{-- 2. Roles Registrados (Cyan) --}}
    <div class="sys-card sys-cyan">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalRoles }}</div>
          <div class="sys-label">Roles Registrados</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-id-card"></i></div>
      </div>
      <a href="{{ route('usuarios.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>

    {{-- 3. Categorías Registradas (Verde) --}}
    <div class="sys-card sys-green">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalCategorias }}</div>
          <div class="sys-label">Categorías Registradas</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-tags"></i></div>
      </div>
      <a href="{{ route('categorias.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>

    {{-- 4. Productos Registrados (Azul) --}}
    <div class="sys-card sys-blue">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalProductos }}</div>
          <div class="sys-label">Productos Registrados</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-boxes-stacked"></i></div>
      </div>
      <a href="{{ route('productos.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>

    {{-- 5. Proveedores Registrados (Gris Oscuro) --}}
    <div class="sys-card sys-dark">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalProveedores }}</div>
          <div class="sys-label">Proveedores Registrados</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-truck"></i></div>
      </div>
      <a href="{{ route('proveedores.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>

    {{-- 6. Compras Registradas (Rojo) --}}
    <div class="sys-card sys-red">
      <div class="sys-card-body">
        <div class="sys-card-left">
          <div class="sys-count">{{ $totalCompras }}</div>
          <div class="sys-label">Compras Registradas</div>
        </div>
        <div class="sys-watermark"><i class="fa-solid fa-cart-arrow-down"></i></div>
      </div>
      <a href="{{ route('compras.index') }}" class="sys-card-footer">
        <span>Más detalle</span> <i class="fa-solid fa-arrow-right" style="margin-left:4px"></i>
      </a>
    </div>
  </div>
</div>
@endsection
