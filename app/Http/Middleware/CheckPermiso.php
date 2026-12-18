<?php
namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermiso
{
    public function handle(Request $request, Closure $next, string ...$permisos): Response
    {
        $userId = session('user_id');
        $usuario = $request->attributes->get('authUser');
        if (!$usuario) {
            $usuario = $userId ? Usuario::find($userId) : null;
            if ($usuario) {
                $request->attributes->set('authUser', $usuario);
            }
        }

        if (!$usuario || !$usuario->activo) {
            $request->session()->flush();
            return redirect()->route('login')->with('error', 'Tu sesión ya no está activa. Contacta al administrador.');
        }

        // Sin permisos especificados, solo requiere sesión activa.
        if (empty($permisos)) {
            return $next($request);
        }

        // Admin siempre pasa; el resto necesita al menos uno de los permisos.
        if ($usuario->tieneAlgunPermiso($permisos)) {
            $request->attributes->set('permiso_autorizado', true);
            return $next($request);
        }

        $permisoLabel = collect($permisos)
            ->map(fn ($p) => \App\Support\Permisos::LISTA[$p]['label'] ?? $p)
            ->implode(' / ');

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Acceso restringido. No tienes permiso para realizar esta acción.',
            ], 403);
        }

        return response()->view('errores.sin_permiso', [
            'usuario' => $usuario,
            'permiso' => $permisoLabel,
            'permisosRequeridos' => $permisos,
        ], 403);
    }
}
