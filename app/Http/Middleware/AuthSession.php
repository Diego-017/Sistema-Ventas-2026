<?php
namespace App\Http\Middleware;
use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = session('user_id');
        if (! $id) {
            return redirect()->route('login');
        }

        // Si el usuario fue suspendido/editado, aplicar el cambio en la siguiente petición.
        $usuario = Usuario::find($id);
        if (! $usuario || ! $usuario->activo) {
            $request->session()->flush();
            return redirect()->route('login')->with('error', 'Tu acceso fue suspendido o ya no está disponible.');
        }

        // Refresca datos de sesión (rol/nombre) para reflejar cambios de administración.
        session(['user' => $usuario->toArray()]);
        $request->attributes->set('authUser', $usuario);

        return $next($request);
    }
}
