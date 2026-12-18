@php
  $loaderLogoPath = (string) \App\Models\Configuracion::get('logo_path', '');
  $loaderLogoOk   = $loaderLogoPath !== '' && file_exists(public_path($loaderLogoPath));
  $loaderBrand    = (string) \App\Models\Configuracion::get('nombre_negocio', 'DigitalsPos');
  $loaderLogoVer  = $loaderLogoOk ? (@filemtime(public_path($loaderLogoPath)) ?: time()) : time();
@endphp
{{-- Animación global de carga: panel que sube desde abajo con el logo de la empresa --}}
<div id="posPageLoader" class="pos-page-loader" aria-hidden="true" role="status" aria-live="polite">
  <div class="pos-page-loader-sheet">
    @if($loaderLogoOk)
      <img src="{{ asset($loaderLogoPath) }}?v={{ $loaderLogoVer }}" alt="{{ $loaderBrand }}" class="pos-page-loader-logo">
    @else
      <span class="pos-page-loader-brand">{{ $loaderBrand }}</span>
    @endif
    <span class="pos-page-loader-bar" aria-hidden="true"><span></span></span>
  </div>
</div>
