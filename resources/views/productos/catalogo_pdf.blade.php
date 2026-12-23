<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Catálogo de Productos - {{ date('d/m/Y') }}</title>
@php
  $cfgColor = $config['color_primario'] ?? '#2563eb';
  $cfgSimb  = $config['simbolo_moneda'] ?? '$';
@endphp
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; }
  body { background:#f1f5f9; padding:24px; color:#1e293b; font-size:10px; }
  .pdf-container { max-width:1050px; margin:0 auto; background:#fff; padding:24px 28px; border-radius:6px; box-shadow:0 4px 15px rgba(0,0,0,.08); }
  .resumen { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:14px; }
  .resumen-box { border:1px solid #cbd5e1; border-radius:4px; padding:8px 10px; background:#f8fafc; }
  .resumen-lbl { font-size:8.5px; font-weight:800; color:#64748b; text-transform:uppercase; }
  .resumen-val { font-size:14px; font-weight:900; color:#0f172a; margin-top:2px; }
  .table-pdf { width:100%; border-collapse:collapse; margin-bottom:18px; font-size:9.5px; }
  .table-pdf th { background:#1e293b; color:#fff; padding:6px 8px; font-weight:800; text-transform:uppercase; font-size:8.5px; border:1px solid #1e293b; text-align:left; }
  .table-pdf td { padding:6px 8px; border:1px solid #cbd5e1; vertical-align:middle; }
  .table-pdf tbody tr:nth-child(even) { background:#f8fafc; }
  .text-right { text-align:right !important; }
  .text-center { text-align:center !important; }
  .thumb { width:34px; height:34px; object-fit:cover; border-radius:4px; border:1px solid #e2e8f0; }
  .no-print-bar { max-width:1050px; margin:0 auto 14px; display:flex; justify-content:space-between; align-items:center; }
  .btn-print { background:{{ $cfgColor }}; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:800; cursor:pointer; font-size:12px; }
  .btn-back { background:#64748b; color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:700; font-size:12px; }
  @media print {
    body { background:#fff; padding:0; }
    .pdf-container { box-shadow:none; padding:0; border-radius:0; max-width:100%; }
    .no-print-bar { display:none !important; }
    @page { margin: 10mm; size: portrait; }
  }
</style>
</head>
<body>

<div class="no-print-bar">
  <a href="{{ route('productos.catalogo', request()->query()) }}" class="btn-back">&larr; Volver al Catálogo</a>
  <button onclick="window.print()" class="btn-print">Imprimir / Guardar como PDF</button>
</div>

<div class="pdf-container">
  @include('partials.pdf_header', [
    'subtitulo' => 'Catálogo Comercial de Productos',
    'titulo' => 'CATÁLOGO DE PRODUCTOS',
    'subtituloDoc' => 'LISTA DE PRECIOS Y EXISTENCIAS',
    'extraDoc' => 'Emitido: ' . now()->format('d/m/Y H:i'),
  ])

  <div class="resumen">
    <div class="resumen-box">
      <div class="resumen-lbl">Productos en Catálogo</div>
      <div class="resumen-val">{{ $productos->count() }}</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Existencia Total</div>
      <div class="resumen-val">{{ number_format($productos->sum('stock')) }} uds</div>
    </div>
    <div class="resumen-box">
      <div class="resumen-lbl">Disponibles</div>
      <div class="resumen-val">{{ $productos->where('stock', '>', 0)->count() }}</div>
    </div>
  </div>

  <table class="table-pdf">
    <thead>
      <tr>
        <th class="text-center" style="width:48px">Img</th>
        <th style="width:95px">Código de barras</th>
        <th>Producto y Descripción</th>
        <th style="width:120px">Categoría</th>
        <th class="text-center" style="width:70px">Stock</th>
        <th class="text-right" style="width:85px">Precio Venta</th>
      </tr>
    </thead>
    <tbody>
      @forelse($productos as $p)
        <tr>
          <td class="text-center">
            @if(!empty($p->imagen) && file_exists(public_path($p->imagen)))
              <img src="{{ asset($p->imagen) }}" alt="{{ $p->nombre }}" class="thumb">
            @else
              <span style="color:#94a3b8;font-size:8px">Sin img</span>
            @endif
          </td>
          <td>{{ $p->codigo_barras ?: ('#' . $p->id) }}</td>
          <td>
            <strong>{{ $p->nombre }}</strong>
            @if(!empty($p->descripcion))
              <div style="font-size:8.5px;color:#64748b;margin-top:2px">{{ \Illuminate\Support\Str::limit($p->descripcion, 90) }}</div>
            @endif
          </td>
          <td>{{ $p->categoria->nombre ?? '—' }}</td>
          <td class="text-center" style="font-weight:800;color:{{ $p->stock <= 0 ? '#dc2626' : '#0f172a' }}">{{ (int) $p->stock }}</td>
          <td class="text-right" style="font-weight:800;color:#059669">{{ $cfgSimb }}{{ number_format((float) $p->precio_venta, 2) }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center" style="padding:18px;color:#64748b">No hay productos para los filtros seleccionados.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:34px; display:grid; grid-template-columns:1fr 1fr; gap:50px; text-align:center; font-size:10px; color:#475569; align-items:end">
    <div>
      @include('partials.pdf_op_sig', ['label' => 'Elaborado / Responsable'])
    </div>
    <div>
      <div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
        Autorizado / Gerencia
      </div>
    </div>
  </div>

  @include('partials.pdf_footer')
</div>

</body>
</html>
