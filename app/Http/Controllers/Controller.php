<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Support\Permisos;

abstract class Controller
{
    protected function authUser(): ?Usuario
    {
        $req = app()->bound('request') ? request() : null;
        if ($req && $req->attributes->has('authUser')) {
            return $req->attributes->get('authUser');
        }

        $id = (int) (session('user_id') ?? 0);
        if ($id <= 0) return null;

        static $cache = [];
        return $cache[$id] ??= Usuario::find($id);
    }

    protected function isAdmin(): bool
    {
        $u = $this->authUser();
        return $u ? $u->rol === 'admin' : ((session('user')['rol'] ?? '') === 'admin');
    }

    protected function requireAdmin(): void
    {
        if ($this->isAdmin()) return;

        // Si el middleware de permisos ya autorizó la ruta, no bloquear aquí.
        if (request()->attributes->get('permiso_autorizado') === true) return;

        // Fallback: permitir acceso a usuarios con permiso de sistema.
        $u = $this->authUser();
        if ($u && $u->tienePermiso('sistema')) return;

        abort(response()->view('errores.sin_permiso', [
            'usuario' => $u,
            'permiso' => 'Administración del sistema',
            'permisosRequeridos' => ['sistema'],
        ], 403));
    }

    protected function requirePermiso(string ...$permisos): void
    {
        $u = $this->authUser();
        if (!$u) abort(401);

        if ($u->tieneAlgunPermiso($permisos)) {
            request()->attributes->set('permiso_autorizado', true);
            return;
        }

        $permisoLabel = collect($permisos)
            ->map(fn ($p) => Permisos::LISTA[$p]['label'] ?? $p)
            ->implode(' / ');

        abort(response()->view('errores.sin_permiso', [
            'usuario' => $u,
            'permiso' => $permisoLabel,
            'permisosRequeridos' => $permisos,
        ], 403));
    }

    protected function userId(): int
    {
        return (int) (session('user_id') ?? 0);
    }
}
