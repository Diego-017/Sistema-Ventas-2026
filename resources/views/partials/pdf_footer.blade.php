@php
  $cfg = isset($config) && is_array($config) ? $config : \App\Models\Configuracion::all_config();
  $cfgNombre = $cfg['nombre_negocio'] ?? 'Apex Technology';
  $cfgPie = $cfg['pie_documento'] ?? '';
@endphp

<div style="margin-top:14px;padding-top:8px;border-top:1px solid #cbd5e1;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:8.5px;color:#64748b;">
  <span>{{ $cfgNombre }} &middot; {{ $cfgPie ?: 'Documento generado por el sistema' }}</span>
  <span>Impreso: {{ now()->format('d/m/Y H:i') }}</span>
</div>
