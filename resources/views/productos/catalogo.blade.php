@extends('layouts.main')
@section('title','Catálogo de Productos')
@section('content')

<style>
  .cat-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 16px;
  }
  .cat-stat {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
  }
  .cat-stat .lbl { font-size: 0.76rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b; display: flex; align-items: center; gap: 6px; }
  .cat-stat .n { font-size: 1.35rem; font-weight: 900; color: #0f172a; margin-top: 4px; }
  .cat-stat .sub { font-size: 0.75rem; color: #94a3b8; margin-top: 2px; }
  .cat-stat.ok .n { color: #059669; }
  .cat-stat.warn .n { color: #d97706; }
  .cat-stat.bad .n { color: #dc2626; }

  .cat-filter {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 18px;
  }
  .cat-filter form { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr auto; gap: 10px; align-items: end; }
  .cat-filter label { display: block; font-size: 0.76rem; font-weight: 800; color: #334155; margin-bottom: 5px; }
  @media (max-width: 980px) { .cat-filter form { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 560px) { .cat-filter form { grid-template-columns: 1fr; } }

  .cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }

  .cat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 4px rgba(15,23,42,0.05);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .cat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,23,42,0.10); }

  .cat-img { position: relative; display: block; height: 168px; background: #f1f5f9; overflow: hidden; }
  .cat-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .cat-img-ph { display: flex; align-items: center; justify-content: center; height: 100%; font-size: 2.6rem; color: #94a3b8; }
  .cat-status { position: absolute; top: 10px; right: 10px; padding: 4px 9px; border-radius: 999px; font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .3px; }
  .cat-status.ok   { background: #d4f7e8; color: #0d7a4e; }
  .cat-status.warn { background: #fef3c7; color: #b45309; }
  .cat-status.bad  { background: #fde8e6; color: #c0392b; }

  .cat-body { padding: 14px 15px 15px; display: flex; flex-direction: column; gap: 9px; flex: 1; }
  .cat-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
  .cat-name { font-size: 0.98rem; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.3; }
  .cat-price { font-size: 1.05rem; font-weight: 900; color: #059669; white-space: nowrap; }
  .cat-meta { display: flex; flex-wrap: wrap; gap: 10px; font-size: 0.76rem; color: #64748b; }
  .cat-meta span { display: inline-flex; align-items: center; gap: 5px; }
  .cat-desc { font-size: 0.82rem; color: #475569; line-height: 1.45; margin: 0; min-height: 36px; }
  .cat-stock { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .cat-min { font-size: 0.74rem; color: #94a3b8; }
  .cat-dates { display: flex; flex-direction: column; gap: 3px; font-size: 0.74rem; color: #64748b; border-top: 1px dashed #e2e8f0; padding-top: 8px; }
  .cat-dates span { display: inline-flex; align-items: center; gap: 5px; }
  .cat-actions { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; }
  .cat-iva { font-size: 0.72rem; color: #94a3b8; text-align: right; }

  .cat-empty { text-align: center; padding: 3rem 1rem; color: #94a3b8; }
  .cat-empty i { font-size: 2.6rem; opacity: .35; display: block; margin-bottom: 10px; }

  body.dark-mode .cat-stat, body.dark-mode .cat-filter, body.dark-mode .cat-card {
    background: #1a1e29; border-color: #2c3244;
  }
  body.dark-mode .cat-stat .n, body.dark-mode .cat-name { color: #f1f5f9; }
  body.dark-mode .cat-filter label { color: #cbd5e1; }
  body.dark-mode .cat-desc { color: #cbd5e1; }
  body.dark-mode .cat-dates { border-color: #2c3244; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1><i class="fa-solid fa-images"></i> Catálogo de Productos</h1>
    <p class="page-sub" style="margin-top:4px">Imágenes, descripción, stock y fechas de tus productos registrados</p>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap">
    <a href="{{ route('productos.catalogo.pdf', request()->query()) }}" target="_blank" class="btn btn-secondary"><i class="fa-solid fa-file-pdf"></i> Exportar PDF</a>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary"><i class="fa-solid fa-table-list"></i> Administrar</a>
    <a href="{{ route('ventas.nueva') }}" class="btn btn-primary"><i class="fa-solid fa-cash-register"></i> Ir al POS</a>
  </div>
</div>

{{-- RESUMEN --}}
<div class="cat-stats">
  <div class="cat-stat">
    <div class="lbl"><i class="fa-solid fa-boxes-stacked"></i> Productos</div>
    <div class="n">{{ $resumen['total'] }}</div>
    <div class="sub">Activos en catálogo</div>
  </div>
  <div class="cat-stat ok">
    <div class="lbl"><i class="fa-solid fa-circle-check"></i> Disponibles</div>
    <div class="n">{{ $resumen['disponibles'] }}</div>
    <div class="sub">Por encima del mínimo</div>
  </div>
  <div class="cat-stat warn">
    <div class="lbl"><i class="fa-solid fa-triangle-exclamation"></i> Stock bajo</div>
    <div class="n">{{ $resumen['bajos'] }}</div>
    <div class="sub">Requieren reposición</div>
  </div>
  <div class="cat-stat bad">
    <div class="lbl"><i class="fa-solid fa-ban"></i> Agotados</div>
    <div class="n">{{ $resumen['agotados'] }}</div>
    <div class="sub">Sin existencias</div>
  </div>
  <div class="cat-stat">
    <div class="lbl"><i class="fa-solid fa-coins"></i> Valor inventario</div>
    <div class="n">${{ number_format($resumen['valor'], 2) }}</div>
    <div class="sub">Costo de mercadería</div>
  </div>
</div>

{{-- FILTROS --}}
<div class="cat-filter">
  <form method="GET" action="{{ route('productos.catalogo') }}">
    <div>
      <label>Buscar</label>
      <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre, SKU o código de barras...">
    </div>
    <div>
      <label>Categoría</label>
      <select name="categoria_id" class="form-control">
        <option value="">Todas</option>
        @foreach($categorias as $cat)
          <option value="{{ $cat->id }}" {{ (string)request('categoria_id') === (string)$cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label>Stock</label>
      <select name="estado" class="form-control">
        <option value="">Todos</option>
        <option value="disponible" {{ request('estado')==='disponible' ? 'selected' : '' }}>Disponible</option>
        <option value="bajo" {{ request('estado')==='bajo' ? 'selected' : '' }}>Stock bajo</option>
        <option value="agotado" {{ request('estado')==='agotado' ? 'selected' : '' }}>Agotado</option>
      </select>
    </div>
    <div>
      <label>Ordenar por</label>
      <select name="orden" class="form-control">
        <option value="reciente" {{ request('orden','reciente')==='reciente' ? 'selected' : '' }}>Más recientes</option>
        <option value="actualizado" {{ request('orden')==='actualizado' ? 'selected' : '' }}>Última actualización</option>
        <option value="nombre" {{ request('orden')==='nombre' ? 'selected' : '' }}>Nombre (A-Z)</option>
        <option value="precio_asc" {{ request('orden')==='precio_asc' ? 'selected' : '' }}>Precio (menor)</option>
        <option value="precio_desc" {{ request('orden')==='precio_desc' ? 'selected' : '' }}>Precio (mayor)</option>
      </select>
    </div>
    <div style="display:flex; gap:8px">
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>
      @if(request()->hasAny(['q','categoria_id','estado','orden']))
      <a href="{{ route('productos.catalogo') }}" class="btn btn-secondary" title="Limpiar filtros"><i class="fa-solid fa-eraser"></i></a>
      @endif
    </div>
  </form>
</div>

{{-- GRID --}}
@if($productos->count())
<div class="cat-grid">
  @foreach($productos as $p)
    @php
      if ($p->stock <= 0) {
          $stCls = 'bad'; $stTxt = 'Agotado';
      } elseif ($p->stock <= $p->stock_minimo) {
          $stCls = 'warn'; $stTxt = 'Stock bajo';
      } else {
          $stCls = 'ok'; $stTxt = 'Disponible';
      }
    @endphp
    <article class="cat-card">
      <a href="{{ route('productos.editar', $p->id) }}" class="cat-img" title="Ver producto">
        @if($p->imagen)
          <img src="{{ asset('storage/'.$p->imagen) }}" alt="{{ $p->nombre }}" loading="lazy">
        @else
          <span class="cat-img-ph"><i class="fa-solid fa-box-open"></i></span>
        @endif
        <span class="cat-status {{ $stCls }}">{{ $stTxt }}</span>
      </a>

      <div class="cat-body">
        <div class="cat-top">
          <h3 class="cat-name">{{ $p->nombre }}</h3>
          <span class="cat-price">${{ number_format($p->precio_venta, 2) }}</span>
        </div>

        <div class="cat-meta">
          <span><i class="fa-solid fa-barcode"></i> {{ $p->sku ?: 'Sin SKU' }}</span>
          <span><i class="fa-solid fa-tag"></i> {{ $p->categoria->nombre ?? 'Sin categoría' }}</span>
        </div>

        <p class="cat-desc">
          {{ $p->descripcion ? \Illuminate\Support\Str::limit($p->descripcion, 120) : 'Sin descripción registrada.' }}
        </p>

        <div class="cat-stock">
          <span class="badge badge-{{ $stCls === 'ok' ? 'success' : ($stCls === 'warn' ? 'warning' : 'danger') }}">
            {{ $p->stock }} {{ $p->unidad }}
          </span>
          <span class="cat-min">Mínimo: {{ $p->stock_minimo }}</span>
          @if($p->exento)<span class="badge badge-info" style="font-size:.65rem">EXENTO</span>@endif
          @if($p->es_combo)<span class="badge badge-warning" style="font-size:.65rem">COMBO</span>@endif
        </div>

        <div class="cat-dates">
          <span><i class="fa-regular fa-calendar-plus"></i>
            Agregado: {{ optional($p->created_at)->format('d/m/Y') ?? '—' }}
          </span>
          <span title="Se actualiza al editar el producto o al entrar/salir mercadería">
            <i class="fa-solid fa-rotate"></i>
            Actualizado: {{ optional($p->updated_at)->format('d/m/Y H:i') ?? '—' }}
          </span>
        </div>

        <div class="cat-actions">
          <a href="{{ route('productos.editar', $p->id) }}" class="btn btn-sm btn-secondary">
            <i class="fa-solid fa-pen-to-square"></i> Ver / Editar
          </a>
          <span class="cat-iva">Con IVA: ${{ number_format($p->precio_con_iva, 2) }}</span>
        </div>
      </div>
    </article>
  @endforeach
</div>

<div class="table-footer" style="margin-top:16px; border-top:1px solid #e2e8f0">
  {{ $productos->links() }}
</div>
@else
<div class="card">
  <div class="cat-empty">
    <i class="fa-solid fa-box-open"></i>
    <p>No hay productos que coincidan con los filtros.</p>
    <a href="{{ route('productos.catalogo') }}" class="btn btn-secondary btn-sm">Limpiar filtros</a>
  </div>
</div>
@endif

@endsection
