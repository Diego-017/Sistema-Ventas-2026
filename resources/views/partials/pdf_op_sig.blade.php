@php
  $sigUid = $uid ?? session('user_id') ?? 0;
  $sigMeta = json_decode((string) \App\Models\Configuracion::get('perfil_u' . $sigUid . '_meta', '{}'), true) ?: [];
  $sigImg = $sigMeta['firma_data'] ?? '';
  $sigDui = $sigMeta['dui'] ?? '';
@endphp

@if(!empty($sigImg) && str_starts_with($sigImg, 'data:image/'))
  <img src="{{ $sigImg }}" alt="Firma operador" style="max-height:42px;max-width:160px;object-fit:contain;display:block;margin:0 auto 4px;">
@endif
<div style="border-top:1px solid #94a3b8; padding-top:6px; margin:0 30px">
  {{ $label ?? 'Firma Responsable' }}@if($sigDui) &middot; Doc: {{ $sigDui }}@endif
</div>
