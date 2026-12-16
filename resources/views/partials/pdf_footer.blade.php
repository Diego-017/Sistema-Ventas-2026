@php
  $cfg = isset($config) && is_array($config) ? $config : \App\Models\Configuracion::all_config();
  $cfgNombre = $cfg['nombre_negocio'] ?? 'Apex Technology';
  $cfgPie = $cfg['pie_documento'] ?? '';
  $ftOpId = session('user_id') ?? 0;
  $ftOpNombre = session('user.nombre') ?? (is_array(session('user')) ? (session('user')['nombre'] ?? '') : '');
  $ftOpMeta = json_decode((string) \App\Models\Configuracion::get('perfil_u' . $ftOpId . '_meta', '{}'), true) ?: [];
  $ftOpFirma = $ftOpMeta['firma_data'] ?? '';
  $ftOpDui = $ftOpMeta['dui'] ?? '';
@endphp

<div style="margin-top:14px;padding-top:8px;border-top:1px solid #cbd5e1;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:8.5px;color:#64748b;">
  <span>{{ $cfgNombre }} &middot; {{ $cfgPie ?: 'Documento generado por el sistema' }}</span>
  <div style="display:flex;align-items:center;gap:10px;">
    @if(!empty($ftOpFirma) && str_starts_with($ftOpFirma, 'data:image/'))
      <span style="display:inline-flex;align-items:center;gap:6px;">
        <img src="{{ $ftOpFirma }}" alt="Firma" style="max-height:24px;max-width:90px;object-fit:contain;">
        <span>{{ $ftOpNombre }}@if($ftOpDui) ({{ $ftOpDui }})@endif</span>
      </span>
    @endif
    <span>Impreso: {{ now()->format('d/m/Y H:i') }}</span>
  </div>
</div>
