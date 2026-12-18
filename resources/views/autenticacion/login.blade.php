@extends('layouts.auth')
@section('title', ($negocio ?? 'DigitalsPos') . ' — Acceso')
@section('content')
@php
  $modoInicial = (session('login_mode') === 'codigo' || $errors->has('codigo')) ? 'codigo' : 'clave';
  $flashError  = session('error');
  $logoUrl     = $logoPath
      ? asset($logoPath) . '?v=' . (@filemtime(public_path($logoPath)) ?: time())
      : null;
@endphp
<div class="auth-shell">
  <div class="auth-brand">
    @if($logoUrl)
      <div class="auth-brand-logo">
        <img src="{{ $logoUrl }}" alt="Logo de {{ $negocio }}">
      </div>
      <p class="auth-brand-sub">Sistema de Punto de Venta</p>
    @else
      <div class="auth-brand-fallback"><i class="fa-solid fa-store"></i></div>
      <div class="auth-brand-name">{{ $negocio }}</div>
      <p class="auth-brand-sub">Sistema de Punto de Venta</p>
    @endif
  </div>

  <div class="auth-card">
    <h1 class="auth-heading">Ingrese sus credenciales</h1>

    @if($flashError || $errors->any())
      <div class="auth-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i>
        <div>
          @if($flashError)<div>{{ $flashError }}</div>@endif
          @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
        </div>
      </div>
    @endif

    <div class="auth-tabs" role="tablist" aria-label="Método de acceso">
      <button type="button" role="tab" class="auth-tab {{ $modoInicial === 'clave' ? 'is-active' : '' }}"
              data-auth-tab="clave" aria-selected="{{ $modoInicial === 'clave' ? 'true' : 'false' }}">
        Usuario/Clave
      </button>
      <button type="button" role="tab" class="auth-tab {{ $modoInicial === 'codigo' ? 'is-active' : '' }}"
              data-auth-tab="codigo" aria-selected="{{ $modoInicial === 'codigo' ? 'true' : 'false' }}">
        Código
      </button>
    </div>

    <form class="auth-form" data-auth-panel="clave" action="{{ route('login.post') }}" method="POST" @if($modoInicial !== 'clave') hidden @endif>
      @csrf
      <div class="auth-field">
        <input type="text" name="email" value="{{ old('email') }}" placeholder="Usuario o correo electrónico"
               autocomplete="username" autocapitalize="none" spellcheck="false" required
               @if($modoInicial === 'clave') autofocus @endif>
        <span class="auth-field-icon" aria-hidden="true"><i class="fa-solid fa-keyboard"></i></span>
      </div>
      <div class="auth-field">
        <input type="password" name="password" id="loginPassword" placeholder="Clave"
               autocomplete="current-password" required>
        <button type="button" class="auth-field-icon auth-eye" id="loginPasswordToggle"
                aria-label="Mostrar u ocultar clave" title="Mostrar u ocultar clave">
          <i class="fa-regular fa-eye"></i>
        </button>
      </div>
      <button type="submit" class="auth-submit">Iniciar Sesión</button>
    </form>

    <form class="auth-form" data-auth-panel="codigo" action="{{ route('login.codigo') }}" method="POST" @if($modoInicial !== 'codigo') hidden @endif>
      @csrf
      <div class="auth-field">
        <input type="text" name="codigo" id="loginCodigo" value="{{ old('codigo') }}" placeholder="Código de acceso"
               maxlength="24" autocomplete="off" autocapitalize="characters" spellcheck="false" required
               style="text-transform:uppercase" @if($modoInicial === 'codigo') autofocus @endif>
        <span class="auth-field-icon" aria-hidden="true"><i class="fa-solid fa-keyboard"></i></span>
      </div>
      <p class="auth-field-hint">Ingresa el código asignado por el administrador para acceder sin contraseña.</p>
      <button type="submit" class="auth-submit">Iniciar Sesión</button>
    </form>
  </div>
</div>

<script>
(function () {
  var tabs = document.querySelectorAll('[data-auth-tab]');
  var paneles = document.querySelectorAll('[data-auth-panel]');

  function activar(modo, enfocar) {
    tabs.forEach(function (tab) {
      var activo = tab.getAttribute('data-auth-tab') === modo;
      tab.classList.toggle('is-active', activo);
      tab.setAttribute('aria-selected', activo ? 'true' : 'false');
    });
    paneles.forEach(function (panel) {
      var activo = panel.getAttribute('data-auth-panel') === modo;
      panel.hidden = !activo;
      if (activo && enfocar) {
        var campo = panel.querySelector('input:not([type="hidden"])');
        if (campo) setTimeout(function () { campo.focus(); }, 20);
      }
    });
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      activar(tab.getAttribute('data-auth-tab'), true);
    });
  });

  var eye = document.getElementById('loginPasswordToggle');
  if (eye) {
    eye.addEventListener('click', function () {
      var input = document.getElementById('loginPassword');
      var visible = input.type === 'password';
      input.type = visible ? 'text' : 'password';
      eye.querySelector('i').className = visible ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
      input.focus();
    });
  }
})();
</script>
@endsection
