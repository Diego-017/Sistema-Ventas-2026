@extends('layouts.main')
@section('title','Detalle de Compra')
@section('content')
<div class="page-header">
  <h1><i class="fa-solid fa-cart-shopping"></i> {{ $compra->codigo }}</h1>
  <div>
    <a href="{{ route('compras.pdf',$compra->id) }}" target="_blank" class="btn btn-primary"><i class="fa-solid fa-file-lines"></i> Ver PDF Oficial</a>
    <button onclick="window.print()" class="btn btn-secondary"><i class="fa-solid fa-print"></i> Imprimir</button>
    <a href="{{ route('compras.index') }}" class="btn btn-secondary">← Volver</a>
  </div>
</div>
<div class="card receipt">
  <div class="receipt-header">
    <h2>Orden de Compra</h2>
    <p class="receipt-code">{{ $compra->codigo }}</p>
    <p>{{ $compra->fecha_documento ? \Carbon\Carbon::parse($compra->fecha_documento)->format('d/m/Y') : $compra->created_at->format('d/m/Y H:i') }} · {{ $compra->tipo_documento ?? 'Crédito Fiscal' }} {{ $compra->numero_documento ? '(' . $compra->numero_documento . ')' : '' }}</p>
    <p>Concepto: {{ $compra->concepto ?? 'COMPRA' }} · Condición: {{ $compra->condicion_pago ?? 'Contado' }}</p>
    @if($compra->proveedor)<p>Proveedor: {{ $compra->proveedor->nombre }}</p>@endif
    <p>Registrado por: {{ $compra->usuario->nombre }}</p>
    <span class="badge badge-{{ $compra->estado==='completada'?'success':'danger' }}">{{ strtoupper($compra->estado) }}</span>
  </div>
  <table class="table">
    <thead><tr><th>Producto</th><th>Cant.</th><th>Presentación</th><th>Costo Unit.</th><th>Lote</th><th>Subtotal</th></tr></thead>
    <tbody>
      @foreach($compra->items as $item)
      <tr>
        <td>{{ $item->nombre_producto }}</td>
        <td>{{ $item->cantidad }}</td>
        <td>{{ $item->presentacion ?? 'Unidad' }}</td>
        <td>${{ number_format($item->precio_unitario,2) }}</td>
        <td>{{ $item->lote ?: '—' }}</td>
        <td>${{ number_format($item->subtotal,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="receipt-footer">
    <div class="total-row"><span>Sumas:</span><span>${{ number_format($compra->sumas ?: $compra->items->sum('subtotal'),2) }}</span></div>
    @if(($compra->iva ?? 0) > 0)<div class="total-row"><span>IVA (13%):</span><span>${{ number_format($compra->iva,2) }}</span></div>@endif
    @if(($compra->percepcion ?? 0) > 0)<div class="total-row"><span>Percepción:</span><span>${{ number_format($compra->percepcion,2) }}</span></div>@endif
    @if(($compra->retencion ?? 0) > 0)<div class="total-row"><span>Retención:</span><span>-${{ number_format($compra->retencion,2) }}</span></div>@endif
    <div class="total-row total-final"><span>TOTAL:</span><span>${{ number_format($compra->total,2) }}</span></div>
  </div>
</div>
@endsection
