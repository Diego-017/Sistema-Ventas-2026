<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>DigitalsPos — Acceso</title>
<link rel="stylesheet" href="{{ asset('vendor/fonts/nunito/nunito.css') }}?v={{ @filemtime(public_path('vendor/fonts/nunito/nunito.css')) ?: time() }}">
<link rel="stylesheet" href="{{ asset('vendor/fontawesome/all.min.css') }}?v={{ @filemtime(public_path('vendor/fontawesome/all.min.css')) ?: time() }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: time() }}">
</head>
<body class="auth-body">
@if(session('error'))
  <div style="position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;background:#f8d7da;color:#721c24;padding:12px 24px;border-radius:8px;border:1px solid #f5c6cb;font-family:Nunito,sans-serif;font-weight:600">
    <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
  </div>
@endif
@yield('content')
@include('partials.page_loader')
<script>
// Animación de carga al iniciar sesión (mismo panel que el resto del sistema)
(function () {
  var loader = document.getElementById('posPageLoader');
  if (!loader) return;
  var autoHideTimer = null;

  function showLoader() {
    clearTimeout(autoHideTimer);
    loader.classList.add('is-visible');
    loader.setAttribute('aria-hidden', 'false');
    autoHideTimer = setTimeout(hideLoader, 6500);
  }
  function hideLoader() {
    clearTimeout(autoHideTimer);
    loader.classList.remove('is-visible');
    loader.setAttribute('aria-hidden', 'true');
  }

  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    var form = e.target;
    if (!form || form.tagName !== 'FORM') return;
    if (form.hasAttribute('data-no-loader')) return;
    var target = (form.getAttribute('target') || '').toLowerCase().trim();
    if (target && target !== '_self') return;
    showLoader();
  }, false);

  window.addEventListener('pageshow', hideLoader);
})();
</script>
</body>
</html>
