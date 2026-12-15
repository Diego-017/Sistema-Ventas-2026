@php
  $cfg = isset($config) && is_array($config) ? $config : \App\Models\Configuracion::all_config();
  $cfgColor = $cfg['color_primario'] ?? '#0f172a';
  $cfgNombre = $cfg['nombre_negocio'] ?? 'Apex Technology';
  $cfgRazon = $cfg['razon_social'] ?? '';
  $cfgNit = $cfg['nit'] ?? '';
  $cfgNrc = $cfg['nrc'] ?? '';
  $cfgDir = $cfg['direccion'] ?? '';
  $cfgTel = $cfg['telefono'] ?? '';
  $cfgEmail = $cfg['email_negocio'] ?? ($cfg['email'] ?? '');
  $cfgLogoPath = $cfg['logo_path'] ?? '';
  $cfgLogoTam = $cfg['logo_tamano'] ?? 'md';
  $cfgLogoMaxH = $cfgLogoTam === 'sm' ? '34px' : ($cfgLogoTam === 'lg' ? '60px' : '46px');
@endphp

<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:14px;border-bottom:2.5px solid {{ $cfgColor }};padding-bottom:10px;">
  <div>
    <div style="font-size:18px;font-weight:900;color:{{ $cfgColor }};text-transform:uppercase;letter-spacing:.4px;">{{ $cfgNombre }}</div>
    @if($cfgRazon !== '' && $cfgRazon !== $cfgNombre)
      <div style="font-size:10px;font-weight:700;color:#334155;margin-top:1px;">{{ $cfgRazon }}</div>
    @endif
    <div style="font-size:9.5px;color:#475569;margin-top:3px;line-height:1.4;">
      @if(!empty($subtitulo))
        <div>{{ $subtitulo }}</div>
      @endif
      @if($cfgNit !== '' || $cfgNrc !== '')
        <div>
          @if($cfgNit !== '')<strong>NIT:</strong> {{ $cfgNit }}@endif
          @if($cfgNit !== '' && $cfgNrc !== '') &nbsp;|&nbsp; @endif
          @if($cfgNrc !== '')<strong>NRC:</strong> {{ $cfgNrc }}@endif
        </div>
      @endif
      @if($cfgDir !== '' || $cfgTel !== '' || $cfgEmail !== '')
        <div>
          {{ collect([$cfgDir ?: null, $cfgTel ? 'Tel: ' . $cfgTel : null, $cfgEmail ?: null])->filter()->implode(' · ') }}
        </div>
      @endif
    </div>
  </div>

  <div style="display:flex;align-items:flex-start;gap:14px;text-align:right;">
    <div>
      <div style="font-size:15px;font-weight:900;color:#0f172a;text-transform:uppercase;">{{ $titulo ?? 'REPORTE' }}</div>
      @if(!empty($subtituloDoc))
        <div style="font-size:11px;font-weight:700;color:{{ $cfgColor }};">{{ $subtituloDoc }}</div>
      @endif
      @if(!empty($extraDoc))
        <div style="font-size:9.5px;color:#64748b;margin-top:2px;">{{ $extraDoc }}</div>
      @endif
    </div>
    @if($cfgLogoPath !== '' && file_exists(public_path($cfgLogoPath)))
      <img src="{{ asset($cfgLogoPath) }}" alt="Logo" style="max-height:{{ $cfgLogoMaxH }};max-width:140px;object-fit:contain;">
    @endif
  </div>
</div>
