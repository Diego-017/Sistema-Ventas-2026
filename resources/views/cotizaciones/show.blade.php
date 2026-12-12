@extends('layouts.main')
@section('title','Detalle de Cotización')
@section('content')

@php
  $esAdmin = session('user.rol') === 'admin';
  $badgeMap = ['vigente'=>'success','convertida'=>'primary','vencida'=>'danger','cancelada'=>'dark'];
@endphp

<div class="page-header">
  <h1><i class="fa-solid fa-file-lines"></i> {{ $cotizacion->codigo }}</h1>
  <div style="display:flex;gap:8px; flex-wrap:wrap">
    <a href="{{ route('cotizaciones.pdf',$cotizacion->id) }}" target="_blank" class="btn btn-primary">
      <i class="fa-solid fa-file-lines"></i> Ver PDF
    </a>
    <button onclick="window.print()" class="btn btn-secondary"><i class="fa-solid fa-print"></i> Imprimir</button>
    <a href="{{ route('cotizaciones.index') }}" class="btn btn-light">← Volver</a>
    @if($cotizacion->estado==='vigente')
    <form method="POST" action="{{ route('cotizaciones.convertir',$cotizacion->id) }}"
          onsubmit="return confirm('¿Convertir a venta?')">
      @csrf
      <button type="submit" class="btn btn-success"><i class="fa-solid fa-boxes-stacked"></i> Convertir a Venta</button>
    </form>
    @endif
    @if($esAdmin && in_array($cotizacion->estado, ['vigente','vencida']))
    <button type="button" onclick="anularCotizacion({{ $cotizacion->id }})" class="btn btn-danger">
      <i class="fa-solid fa-circle-xmark"></i> Anular
    </button>
    @endif
  </div>
</div>

<div class="card receipt">
  <div class="receipt-header">
    <div class="receipt-logo"><i class="fa-solid fa-pen-to-square"></i></div>
    <h2>Cotización</h2>
    <p class="receipt-code">{{ $cotizacion->codigo }}</p>
    <p>{{ $cotizacion->created_at->format('d/m/Y H:i') }}</p>
    <span class="badge badge-{{ $badgeMap[$cotizacion->estado] ?? 'info' }}">
      {{ $cotizacion->estado === 'cancelada' ? 'ANULADA' : strtoupper($cotizacion->estado) }}
    </span>
    @if($cotizacion->estado==='vencida')
    <span class="badge badge-danger" style="margin-left:4px"><i class="fa-solid fa-clock"></i> VENCIDA</span>
    @endif
  </div>
  <div class="receipt-meta">
    @if($cotizacion->cliente)
    <div class="meta-row"><span>Cliente:</span><span>{{ $cotizacion->cliente->nombre }}</span></div>
    @if($cotizacion->cliente->nit)
    <div class="meta-row"><span>NIT:</span><span>{{ $cotizacion->cliente->nit }}</span></div>
    @endif
    @endif
    <div class="meta-row"><span>Generado por:</span><span>{{ $cotizacion->usuario->nombre ?? 'Sistema' }}</span></div>
    @if($cotizacion->valida_hasta)
    <div class="meta-row"><span>Válida hasta:</span><span>{{ $cotizacion->valida_hasta->format('d/m/Y') }}</span></div>
    @endif
    @if($cotizacion->notas)
    <div class="meta-row"><span>Notas:</span><span>{{ $cotizacion->notas }}</span></div>
    @endif
  </div>
  <table class="table">
    <thead><tr><th>Producto</th><th style="text-align:center">Cant.</th><th style="text-align:right">Precio</th><th style="text-align:right">Subtotal</th></tr></thead>
    <tbody>
      @foreach($cotizacion->items as $item)
      <tr>
        <td>{{ $item->nombre_producto }}</td>
        <td style="text-align:center">{{ $item->cantidad }}</td>
        <td style="text-align:right">${{ number_format($item->precio_unitario,2) }}</td>
        <td style="text-align:right">${{ number_format($item->subtotal,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="receipt-footer">
    <div class="total-row"><span>Subtotal:</span><span>${{ number_format($cotizacion->subtotal,2) }}</span></div>
    @if($cotizacion->descuento > 0)
    <div class="total-row" style="color:#dc2626"><span>Descuento:</span><span>-${{ number_format($cotizacion->descuento,2) }}</span></div>
    @endif
    <div class="total-row total-final"><span>TOTAL:</span><span>${{ number_format($cotizacion->total,2) }}</span></div>
  </div>
</div>

@push('scripts')
<script>
function anularCotizacion(id) {
  if (!confirm('¿Anular esta cotización? Ya no podrá convertirse a venta.')) return;
  fetch(`/cotizaciones/${id}/anular`, {
    method: 'PATCH',
    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept':'application/json'}
  })
  .then(async r => ({status: r.status, body: await r.json()}))
  .then(({status, body}) => {
    if (status === 200 && body.ok) location.href = '{{ route('cotizaciones.index') }}';
    else alert(body.error || 'No se pudo anular la cotización.');
  })
  .catch(() => alert('Error al anular la cotización.'));
}
</script>
@endpush
@endsection
