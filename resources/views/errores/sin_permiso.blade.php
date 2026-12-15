@extends('layouts.main')
@section('title', 'Acceso restringido')

@section('content')
<div style="max-width:760px;margin:28px auto 0">
  <div style="background:#fff;border:1px solid #e5e9f2;border-radius:16px;padding:28px 28px 24px;box-shadow:0 10px 30px rgba(15,23,42,.06)">
    <div style="display:flex;align-items:flex-start;gap:16px">
      <div style="width:54px;height:54px;border-radius:14px;background:#fef2f2;color:#dc2626;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0">
        <i class="fa-solid fa-shield-halved"></i>
      </div>
      <div style="flex:1">
        <div style="font-size:12px;font-weight:800;color:#dc2626;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Acceso restringido</div>
        <h1 style="margin:0;font-size:24px;font-weight:800;color:#0f172a;letter-spacing:-.2px">No tienes permiso para entrar a esta sección</h1>
        <p style="margin:10px 0 0;font-size:14px;color:#475569;line-height:1.7">
          Tu usuario <strong style="color:#0f172a">{{ $usuario->nombre ?? 'actual' }}</strong> no tiene el permiso necesario para ver o realizar esta acción.
          Si crees que se trata de un error, contacta al administrador para que actualice tu perfil.
        </p>

        @if(!empty($permiso))
          <div style="margin-top:14px;display:inline-flex;align-items:center;gap:8px;background:#fff7ed;border:1px solid #fed7aa;color:#c2410c;border-radius:9px;padding:8px 12px;font-size:12px;font-weight:700">
            <i class="fa-solid fa-key"></i>
            Permiso requerido: {{ $permiso }}
          </div>
        @endif

        <div style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap">
          <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:8px;height:38px;padding:0 16px;border-radius:9px;background:#2563eb;color:#fff;text-decoration:none;font-size:13px;font-weight:700">
            <i class="fa-solid fa-house"></i> Ir al inicio
          </a>
          <a href="{{ url()->previous() }}" style="display:inline-flex;align-items:center;gap:8px;height:38px;padding:0 16px;border-radius:9px;background:#fff;color:#334155;text-decoration:none;font-size:13px;font-weight:700;border:1px solid #dbe3ef">
            <i class="fa-solid fa-arrow-left"></i> Volver
          </a>
        </div>
      </div>
    </div>
  </div>

  <div style="margin-top:14px;font-size:12px;color:#94a3b8;padding:0 4px">
    <i class="fa-solid fa-circle-info"></i> Los permisos se actualizan por el administrador desde <strong>Administración &gt; Usuarios</strong>.
  </div>
</div>

<style>
html.dark-mode .sin-permiso-card,
html.dark-mode [style*="background:#fff;border:1px solid #e5e9f2"] { background:#101c2f !important; border-color:#24324a !important; }
html.dark-mode h1[style] { color:#e2e8f0 !important; }
html.dark-mode p[style*="color:#475569"] { color:#94a3b8 !important; }
html.dark-mode strong[style*="color:#0f172a"] { color:#e2e8f0 !important; }
html.dark-mode a[style*="background:#fff;color:#334155"] { background:#16243a !important; color:#e2e8f0 !important; border-color:#24324a !important; }
html.dark-mode div[style*="background:#fff7ed"] { background:rgba(232,137,12,.14) !important; border-color:rgba(232,137,12,.35) !important; color:#fbbf24 !important; }
</style>
@endsection
