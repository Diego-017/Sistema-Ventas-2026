@extends('layouts.main')
@section('title','Detalle de Compra')
@section('content')
<div class="cmpd-page">
  @include('compras._detalle', ['compra' => $compra, 'modo' => 'pagina'])
</div>
@endsection

@push('scripts')
@include('compras._detalle_scripts')
<script>
  if (window.CmpDetalle) window.CmpDetalle.initAll();
</script>
@endpush
