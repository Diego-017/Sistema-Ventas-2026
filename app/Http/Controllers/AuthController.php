<?php
namespace App\Http\Controllers;

use App\Models\AuditoriaActividad;
use App\Models\Caja;
use App\Models\Configuracion;
use App\Models\Impresora;
use App\Models\Usuario;
use App\Models\Venta;
use App\Models\VentaItem;
use App\Support\Permisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session()->has('user_id')) return redirect()->route('dashboard');

        $config   = Configuracion::all_config();
        $negocio  = (string) ($config['nombre_negocio'] ?? 'Apex Technology');
        $logoPath = trim((string) ($config['logo_path'] ?? ''));
        if ($logoPath === '' || !is_file(public_path($logoPath))) {
            $logoPath = null;
        }

        return view('autenticacion.login', compact('negocio', 'logoPath'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|max:150',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Ingresa tu usuario o correo electrónico.',
            'password.required' => 'Ingresa tu clave de acceso.',
        ]);

        $login    = trim((string) $request->input('email'));
        $password = (string) $request->input('password');

        $user = Usuario::where('activo', 1)
            ->where(function ($query) use ($login) {
                $query->where('email', $login)->orWhere('nombre', $login);
            })
            ->get()
            ->first(fn (Usuario $u) => password_verify($password, (string) $u->password));

        if ($user) {
            return $this->iniciarSesion($user, $request);
        }

        return redirect()->route('login')
                     ->withInput($request->only('email'))
                     ->with('login_mode', 'clave')
                     ->with('error', 'Usuario o clave incorrectos.');
    }

    public function loginCodigo(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:30',
        ], [
            'codigo.required' => 'Ingresa tu código de acceso.',
        ]);

        $claveLimite = 'login-codigo:' . $request->ip();
        if (RateLimiter::tooManyAttempts($claveLimite, 8)) {
            $segundos = RateLimiter::availableIn($claveLimite);
            return redirect()->route('login')
                         ->withInput($request->only('codigo'))
                         ->with('login_mode', 'codigo')
                         ->with('error', "Demasiados intentos fallidos. Espera {$segundos} segundos para volver a intentar.");
        }

        $codigo = strtoupper(trim((string) $request->input('codigo')));
        $user   = Usuario::where('activo', 1)
            ->where('codigo_acceso', $codigo)
            ->first();

        if ($user) {
            RateLimiter::clear($claveLimite);
            return $this->iniciarSesion($user, $request);
        }

        RateLimiter::hit($claveLimite, 60);

        return redirect()->route('login')
                     ->withInput($request->only('codigo'))
                     ->with('login_mode', 'codigo')
                     ->with('error', 'Código de acceso incorrecto.');
    }

    /** Inicia sesión y actualiza el registro de último acceso. */
    private function iniciarSesion(Usuario $user, Request $request)
    {
        $request->session()->regenerate();

        $user->forceFill([
            'ultima_conexion' => now(),
            'ultima_ip'       => $request->ip(),
        ])->save();

        session(['user_id' => $user->id, 'user' => $user->toArray()]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }

    public function perfil(Request $request)
    {
        $actual = Usuario::find($this->userId()) ?? Usuario::first() ?? new Usuario([
            'nombre' => 'Administrador', 'email' => 'admin@ventas.com', 'rol' => 'admin', 'activo' => 1
        ]);

        // Si es admin y selecciona otro operador en el selector superior, permite consultarlo
        $operadorId = $request->integer('operador_id');
        if ($actual->rol === 'admin' && $operadorId > 0) {
            $user = Usuario::find($operadorId) ?? $actual;
        } else {
            $user = $actual;
        }

        $esAdmin = $actual->rol === 'admin';
        $operadores = $esAdmin ? Usuario::orderBy('nombre')->get() : collect([$user]);
        $impresoras = Impresora::orderByDesc('predeterminada')->orderBy('nombre')->get();
        $config = Configuracion::all_config();

        // Preferencias personales guardadas en JSON dentro de configuracion
        $rawMeta = Configuracion::get('perfil_u' . ($user->id ?? 0) . '_meta', '{}');
        $meta = json_decode((string) $rawMeta, true);
        if (!is_array($meta)) $meta = [];

        $prefs = array_merge([
            'estado_turno'        => 'en_turno',
            'dui'                 => '0614-110682-101-6',
            'nota_turno'          => 'Caja principal cuadrando al día · Pendiente arqueo vespertino.',
            'foto_path'           => '',
            'firma_data'          => '',
            'pantalla_inicial'    => 'dashboard',
            'impresora_id'        => (string) ($impresoras->firstWhere('predeterminada', 1)?->id ?? ''),
            'dte_defecto'         => 'consumidor_final',
            'firma_mensajeria'    => 'Atendido por ' . $user->nombre . ' · Asesoría Comercial ' . ($config['nombre_negocio'] ?? 'Apex Technology'),
            'sonido_pos'          => true,
            'densidad_compacta'   => false,
            'recordatorio_cierre' => true,
            'resumen_diario'      => true,
            'accesos_directos'    => ['ventas_nueva', 'caja_corte', 'kardex', 'cotizaciones'],
            'meta_mensual'        => 1200,
        ], $meta);

        // Estadísticas reales del mes del usuario
        $uid = $user->id ?? 0;
        $ventasMesQuery = Venta::where('usuario_id', $uid)
            ->where('estado', '<>', 'anulada')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        $ventasMesCount = (clone $ventasMesQuery)->count();
        $ventasMesTotal = (float) (clone $ventasMesQuery)->sum('total');
        $ticketProm     = $ventasMesCount > 0 ? round($ventasMesTotal / $ventasMesCount, 2) : 0;
        $comisionMes    = round($ventasMesTotal * 0.035, 2);

        $metodosPago = Venta::where('usuario_id', $uid)
            ->where('estado', '<>', 'anulada')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->select('metodo_pago', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(total) as total'))
            ->groupBy('metodo_pago')
            ->orderByDesc('total')
            ->get();

        $topProductos = VentaItem::query()
            ->join('ventas', 'ventas.id', '=', 'venta_items.venta_id')
            ->where('ventas.usuario_id', $uid)
            ->where('ventas.estado', '<>', 'anulada')
            ->whereMonth('ventas.created_at', now()->month)
            ->whereYear('ventas.created_at', now()->year)
            ->select(
                'venta_items.nombre_producto',
                DB::raw('SUM(venta_items.cantidad) as unidades'),
                DB::raw('SUM(venta_items.subtotal) as total')
            )
            ->groupBy('venta_items.nombre_producto')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        // Turno de caja actual y cortes cerrados
        $cajaActual = Caja::where('estado', 'abierta')
            ->where(function ($q) use ($uid) {
                $q->where('usuario_id', $uid)->orWhereNull('usuario_id');
            })
            ->latest('id')
            ->first() ?? Caja::where('estado', 'abierta')->latest('id')->first();

        $cortesCerrados = Caja::where('estado', 'cerrada')
            ->where('usuario_id', $uid)
            ->count();

        // Permisos efectivos con etiquetas
        $listaPermisos = Permisos::LISTA;
        $permisosUsuario = collect($user->permisosEfectivos())
            ->map(fn ($k) => $listaPermisos[$k]['label'] ?? $k)
            ->values();

        // Eventos recientes de auditoría o ventas
        $eventos = collect();
        try {
            $eventos = AuditoriaActividad::where('usuario_id', $uid)
                ->latest('id')
                ->limit(4)
                ->get();
        } catch (\Throwable $e) {
            $eventos = collect();
        }

        return view('perfil.index', compact(
            'user',
            'actual',
            'esAdmin',
            'operadores',
            'impresoras',
            'config',
            'prefs',
            'ventasMesCount',
            'ventasMesTotal',
            'ticketProm',
            'comisionMes',
            'metodosPago',
            'topProductos',
            'cajaActual',
            'cortesCerrados',
            'permisosUsuario',
            'eventos'
        ));
    }

    public function actualizarPerfil(Request $request)
    {
        $actual = Usuario::find($this->userId()) ?? Usuario::first();
        if (!$actual) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        $targetId = $request->integer('target_user_id', $actual->id);
        $user = ($actual->rol === 'admin' && $targetId > 0) ? (Usuario::find($targetId) ?? $actual) : $actual;

        if ($actual->rol !== 'admin' && $user->id !== $actual->id) {
            return back()->with('error', 'Acceso solo para administradores.');
        }

        $rawMeta = Configuracion::get('perfil_u' . $user->id . '_meta', '{}');
        $meta = json_decode((string) $rawMeta, true);
        if (!is_array($meta)) $meta = [];

        // Si es admin, puede actualizar identidad y contraseña del usuario
        if ($actual->rol === 'admin') {
            $request->validate([
                'nombre'    => 'required|string|max:100',
                'email'     => 'required|email|max:150|unique:usuarios,email,' . $user->id,
                'telefono'  => 'nullable|string|max:50',
                'cargo'     => 'nullable|string|max:120',
                'password'  => 'nullable|min:6|confirmed',
                'foto_file' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif|max:4096',
            ]);

            $data = [
                'nombre'   => $request->nombre,
                'email'    => $request->email,
                'telefono' => $request->telefono,
                'cargo'    => $request->cargo,
            ];
            if ($request->filled('password')) {
                $data['password'] = bcrypt($request->password);
            }
            $user->update($data);

            if ($user->id === $actual->id) {
                session(['user' => $user->fresh()->toArray()]);
            }

            if ($request->hasFile('foto_file')) {
                $dir = public_path('uploads/perfiles');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                if (!empty($meta['foto_path']) && file_exists(public_path($meta['foto_path']))) {
                    @unlink(public_path($meta['foto_path']));
                }
                $file = $request->file('foto_file');
                $filename = 'avatar-u' . $user->id . '-' . time() . '.' . strtolower($file->getClientOriginalExtension() ?: 'png');
                $file->move($dir, $filename);
                $meta['foto_path'] = 'uploads/perfiles/' . $filename;
            }

            $meta['dui']        = trim((string) $request->input('dui', $meta['dui'] ?? ''));
            $meta['nota_turno'] = trim((string) $request->input('nota_turno', $meta['nota_turno'] ?? ''));
        }

        // Preferencias de estación, estado de turno, firma, accesos y meta mensual
        $estado = $request->input('estado_turno', $meta['estado_turno'] ?? 'en_turno');
        if (in_array($estado, ['en_turno', 'en_caja', 'en_pausa'], true)) {
            $meta['estado_turno'] = $estado;
        }

        if ($request->has('firma_data')) {
            $firma = (string) $request->input('firma_data', '');
            if ($firma === '' || str_starts_with($firma, 'data:image/')) {
                $meta['firma_data'] = $firma;
            }
        }

        $meta['pantalla_inicial']    = (string) $request->input('pantalla_inicial', $meta['pantalla_inicial'] ?? 'dashboard');
        $meta['impresora_id']        = (string) $request->input('impresora_id', $meta['impresora_id'] ?? '');
        $meta['dte_defecto']         = (string) $request->input('dte_defecto', $meta['dte_defecto'] ?? 'consumidor_final');
        $meta['firma_mensajeria']    = trim((string) $request->input('firma_mensajeria', $meta['firma_mensajeria'] ?? ''));
        $meta['sonido_pos']          = $request->boolean('sonido_pos');
        $meta['densidad_compacta']   = $request->boolean('densidad_compacta');
        $meta['recordatorio_cierre'] = $request->boolean('recordatorio_cierre');
        $meta['resumen_diario']      = $request->boolean('resumen_diario');

        $accesos = $request->input('accesos_directos', $meta['accesos_directos'] ?? []);
        if (is_string($accesos)) {
            $accesos = array_filter(explode(',', $accesos));
        }
        $meta['accesos_directos'] = array_slice(array_values((array) $accesos), 0, 4);

        $metaMensual = (float) $request->input('meta_mensual', $meta['meta_mensual'] ?? 1200);
        $meta['meta_mensual'] = max(0, $metaMensual);

        Configuracion::set('perfil_u' . $user->id . '_meta', json_encode($meta, JSON_UNESCAPED_UNICODE));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'mensaje' => 'Perfil y estación guardados correctamente.']);
        }

        return back()->with('success', 'Perfil y estación de trabajo actualizados correctamente.');
    }

    public function exportarMisVentas(Request $request)
    {
        $actual = Usuario::find($this->userId()) ?? Usuario::first();
        $targetId = ($actual && $actual->rol === 'admin' && $request->integer('operador_id') > 0)
            ? $request->integer('operador_id')
            : ($actual?->id ?? 0);

        $ventas = Venta::with('cliente')
            ->where('usuario_id', $targetId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->orderByDesc('id')
            ->get();

        $filename = 'mis-ventas-' . now()->format('Ymd-His') . '.csv';
        return response()->streamDownload(function () use ($ventas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Código', 'Fecha', 'Cliente', 'Método Pago', 'Estado', 'Total'], ';');
            foreach ($ventas as $v) {
                fputcsv($out, [
                    $v->codigo,
                    optional($v->created_at)->format('d/m/Y H:i'),
                    $v->cliente->nombre ?? 'Consumidor Final',
                    ucfirst($v->metodo_pago ?? 'efectivo'),
                    ucfirst($v->estado ?? 'completada'),
                    number_format((float) $v->total, 2, '.', ''),
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
