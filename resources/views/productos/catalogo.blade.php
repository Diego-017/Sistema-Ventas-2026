@extends('layouts.main')
@section('title','Catálogo de Productos')
@section('content')

<style>
  .cat-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 14px;
    border-radius: var(--radius, 6px);
    border: 1px solid #bae6fd;
    background: #f0f9ff;
    color: #0369a1;
    font-size: 0.82rem;
    font-weight: 800;
    line-height: 1.2;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: .15s;
  }
  .cat-btn:hover { background: #e0f2fe; border-color: #7dd3fc; color: #0369a1; }
  .cat-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
  .cat-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }
  .cat-btn-sm { height: 30px; padding: 0 10px; font-size: 0.76rem; }
  .cat-btn-icon { width: 34px; padding: 0; }
  html.dark-mode .cat-btn, body.dark-mode .cat-btn { background: #0c2433; border-color: #1e4e6e; color: #7dd3fc; }
  html.dark-mode .cat-btn:hover, body.dark-mode .cat-btn:hover { background: #0e2c3f; border-color: #0369a1; color: #bae6fd; }
  html.dark-mode .cat-btn-primary, body.dark-mode .cat-btn-primary { background: #0284c7; border-color: #0284c7; color: #ffffff; }
  html.dark-mode .cat-btn-primary:hover, body.dark-mode .cat-btn-primary:hover { background: #0369a1; border-color: #0369a1; color: #ffffff; }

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
  .cat-stat .lbl i { color: #0284c7; }
  .cat-stat .n { font-size: 1.35rem; font-weight: 900; color: #0f172a; margin-top: 4px; }
  .cat-stat .sub { font-size: 0.75rem; color: #94a3b8; margin-top: 2px; }
  .cat-stat.ok .lbl i { color: #10b981; }
  .cat-stat.warn .lbl i { color: #d97706; }
  .cat-stat.bad .lbl i { color: #dc2626; }
  .cat-stat.ok .n { color: #10b981; }
  .cat-stat.warn .n { color: #d97706; }
  .cat-stat.bad .n { color: #dc2626; }

  .cat-filter {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 18px;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
  }
  .cat-filter form { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr auto; gap: 10px; align-items: end; }
  .cat-filter label { display: block; font-size: 0.8rem; font-weight: 800; color: #334155; margin-bottom: 5px; }
  @media (max-width: 980px) { .cat-filter form { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 560px) { .cat-filter form { grid-template-columns: 1fr; } }

  .cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }

  .cat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 3px rgba(15,23,42,0.04);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .cat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,23,42,0.10); }

  .cat-img { position: relative; display: block; height: 168px; background: #f8f9fc; overflow: hidden; }
  .cat-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .cat-img-ph { display: flex; align-items: center; justify-content: center; height: 100%; font-size: 2.6rem; color: #94a3b8; }
  .cat-status { position: absolute; top: 10px; right: 10px; padding: 4px 9px; border-radius: 999px; font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .3px; }
  .cat-status.ok   { background: #d1fae5; color: #047857; }
  .cat-status.warn { background: #fef3c7; color: #b45309; }
  .cat-status.bad  { background: #fee2e2; color: #b91c1c; }

  .cat-body { padding: 14px 15px 15px; display: flex; flex-direction: column; gap: 9px; flex: 1; }
  .cat-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
  .cat-name { font-size: 0.98rem; font-weight: 800; color: #0f172a; margin: 0; line-height: 1.3; }
  .cat-price { font-size: 1.05rem; font-weight: 900; color: #10b981; white-space: nowrap; }
  .cat-meta { display: flex; flex-wrap: wrap; gap: 10px; font-size: 0.76rem; color: #64748b; }
  .cat-meta span { display: inline-flex; align-items: center; gap: 5px; color: inherit; }
  .cat-desc { font-size: 0.82rem; color: #475569; line-height: 1.45; margin: 0; min-height: 36px; }
  .cat-stock { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .cat-min { font-size: 0.74rem; color: #94a3b8; }
  .cat-dates { display: flex; flex-direction: column; gap: 3px; font-size: 0.74rem; color: #64748b; border-top: 1px dashed #e2e8f0; padding-top: 8px; }
  .cat-dates span { display: inline-flex; align-items: center; gap: 5px; color: inherit; }
  .cat-actions { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; }
  .cat-iva { font-size: 0.72rem; color: #94a3b8; text-align: right; }

  .cat-empty { text-align: center; padding: 3rem 1rem; color: #94a3b8; }
  .cat-empty i { font-size: 2.6rem; opacity: .35; display: block; margin-bottom: 10px; }
  .cat-empty p { margin: 0 0 12px; }

  html.dark-mode .cat-stat, body.dark-mode .cat-stat,
  html.dark-mode .cat-filter, body.dark-mode .cat-filter,
  html.dark-mode .cat-card, body.dark-mode .cat-card {
    background: #1a1e29; border-color: #2c3244;
  }
  html.dark-mode .cat-stat .lbl, body.dark-mode .cat-stat .lbl { color: #94a3b8; }
  html.dark-mode .cat-stat .lbl i, body.dark-mode .cat-stat .lbl i { color: #38bdf8; }
  html.dark-mode .cat-stat.ok .lbl i, body.dark-mode .cat-stat.ok .lbl i { color: #34d399; }
  html.dark-mode .cat-stat.warn .lbl i, body.dark-mode .cat-stat.warn .lbl i { color: #fbbf24; }
  html.dark-mode .cat-stat.bad .lbl i, body.dark-mode .cat-stat.bad .lbl i { color: #f87171; }
  html.dark-mode .cat-stat .n, body.dark-mode .cat-stat .n { color: #f1f5f9; }
  html.dark-mode .cat-stat.ok .n, body.dark-mode .cat-stat.ok .n { color: #34d399; }
  html.dark-mode .cat-stat.warn .n, body.dark-mode .cat-stat.warn .n { color: #fbbf24; }
  html.dark-mode .cat-stat.bad .n, body.dark-mode .cat-stat.bad .n { color: #f87171; }
  html.dark-mode .cat-filter label, body.dark-mode .cat-filter label { color: #cbd5e1; }
  html.dark-mode .cat-card:hover, body.dark-mode .cat-card:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.35); }
  html.dark-mode .cat-img, body.dark-mode .cat-img { background: #202534; }
  html.dark-mode .cat-img-ph, body.dark-mode .cat-img-ph { color: #64748b; }
  html.dark-mode .cat-status.ok, body.dark-mode .cat-status.ok { background: #052e24; color: #6ee7b7; }
  html.dark-mode .cat-status.warn, body.dark-mode .cat-status.warn { background: #422006; color: #fde68a; }
  html.dark-mode .cat-status.bad, body.dark-mode .cat-status.bad { background: #3b1a1a; color: #f87171; }
  html.dark-mode .cat-name, body.dark-mode .cat-name { color: #f1f5f9; }
  html.dark-mode .cat-price, body.dark-mode .cat-price { color: #34d399; }
  html.dark-mode .cat-meta, body.dark-mode .cat-meta { color: #94a3b8; }
  html.dark-mode .cat-meta span, body.dark-mode .cat-meta span { color: #94a3b8; }
  html.dark-mode .cat-desc, body.dark-mode .cat-desc { color: #cbd5e1; }
  html.dark-mode .cat-min, body.dark-mode .cat-min { color: #94a3b8; }
  html.dark-mode .cat-dates, body.dark-mode .cat-dates { border-color: #2c3244; color: #94a3b8; }
  html.dark-mode .cat-dates span, body.dark-mode .cat-dates span { color: #94a3b8; }
  html.dark-mode .cat-iva, body.dark-mode .cat-iva { color: #94a3b8; }
  html.dark-mode .cat-empty, body.dark-mode .cat-empty { color: #94a3b8; }
  html.dark-mode .cat-stock .badge-success, body.dark-mode .cat-stock .badge-success { background: #052e24; color: #6ee7b7; }
  html.dark-mode .cat-stock .badge-warning, body.dark-mode .cat-stock .badge-warning { background: #422006; color: #fde68a; }
  html.dark-mode .cat-stock .badge-danger, body.dark-mode .cat-stock .badge-danger { background: #3b1a1a; color: #f87171; }
  html.dark-mode .cat-stock .badge-info, body.dark-mode .cat-stock .badge-info { background: #0c4a6e; color: #bae6fd; }
</style>

<div class="page-header" style="margin-bottom:16px">
  <div>
    <h1 style="color:#38bdf8; font-size:1.75rem; font-weight:800; margin:0">
      <i class="fa-solid fa-images"></i> Catálogo de Productos
    </h1>
  </div>
  <div style="display:flex; gap:8px; flex-wrap:wrap">
    <a href="{{ route('productos.catalogo.pdf', request()->query()) }}" target="_blank" class="cat-btn"><i class="fa-solid fa-file-pdf"></i> Exportar PDF</a>
    <a href="{{ route('productos.index') }}" class="cat-btn"><i class="fa-solid fa-table-list"></i> Administrar</a>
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
      <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre o código de barras...">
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
    <div style="display:flex; gap:8px; align-items:center">
      <button type="submit" class="cat-btn cat-btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>
      @if(request()->hasAny(['q','categoria_id','estado','orden']))
      <a href="{{ route('productos.catalogo') }}" class="cat-btn cat-btn-icon" title="Limpiar filtros" aria-label="Limpiar filtros"><i class="fa-solid fa-eraser"></i></a>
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
          <span><i class="fa-solid fa-barcode"></i> {{ $p->codigo_barras ?: 'Sin código' }}</span>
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
          <span><i class="fa-solid fa-calendar-plus"></i>
            Agregado: {{ optional($p->created_at)->format('d/m/Y') ?? '—' }}
          </span>
          <span title="Se actualiza al editar el producto o al entrar/salir mercadería">
            <i class="fa-solid fa-rotate"></i>
            Actualizado: {{ optional($p->updated_at)->format('d/m/Y H:i') ?? '—' }}
          </span>
        </div>

        <div class="cat-actions">
          <a href="{{ route('productos.editar', $p->id) }}" class="cat-btn cat-btn-sm">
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
    <a href="{{ route('productos.catalogo') }}" class="cat-btn cat-btn-sm"><i class="fa-solid fa-rotate-left"></i> Limpiar filtros</a>
  </div>
</div>
@endif

@endsection
