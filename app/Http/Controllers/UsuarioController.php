<?php
namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Usuario;
use App\Support\Permisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAdmin();

        $usuarios = Usuario::withCount('ventas')->orderBy('nombre')->get();

        $totalUsuarios   = $usuarios->count();
        $activos         = $usuarios->where('activo', true)->count();
        $suspendidos     = $totalUsuarios - $activos;
        $supervision     = $usuarios->whereIn('rol', ['admin', 'supervisor'])->count();
        $conPin          = $usuarios->filter(fn ($u) => $u->tienePin())->count();
        $sucursalesLista = $usuarios->pluck('sucursal')
            ->filter(fn ($s) => filled($s))
            ->map(fn ($s) => trim((string) $s))
            ->unique()
            ->sort()
            ->values();

        $sucursales = $sucursalesLista
            ->merge(Caja::query()->whereNotNull('sucursal')->where('sucursal', '<>', '')
                ->distinct()->orderBy('sucursal')->pluck('sucursal')
                ->map(fn ($s) => trim((string) $s)))
            ->merge(['Apex Technology · Matriz', 'Sucursales Las Palmeras'])
            ->map(fn ($s) => trim((string) $s))
            ->filter(fn ($s) => $s !== '')
            ->unique()
            ->values();

        $cajas = Caja::orderBy('sucursal')->orderBy('id')->get(['id', 'nombre', 'sucursal']);

        $matriz     = Permisos::matriz();
        $rolesExtra = Permisos::rolesExtra($usuarios);
        $rolesMatriz = array_merge(Permisos::ROLES_MATRIZ, $rolesExtra);

        $resumenRoles = [];
        foreach ($rolesMatriz as $rol) {
            $delRol = $usuarios->where('rol', $rol);
            $tope   = (float) ($delRol->max('tope_descuento') ?? 0);
            $resumenRoles[$rol] = [
                'usuarios' => $delRol->count(),
                'tope'     => $tope > 0 ? $tope : (float) Permisos::rol($rol)['tope'],
            ];
        }

        return view('usuarios.index', [
            'usuarios'        => $usuarios,
            'roles'           => Permisos::roles(),
            'rolesMatriz'     => $rolesMatriz,
            'permisos'        => Permisos::LISTA,
            'matriz'          => $matriz,
            'resumenRoles'    => $resumenRoles,
            'sucursales'      => $sucursales,
            'cajas'           => $cajas,
            'turnos'          => Permisos::TURNOS,
            'totalUsuarios'   => $totalUsuarios,
            'activos'         => $activos,
            'suspendidos'     => $suspendidos,
            'supervision'     => $supervision,
            'conPin'          => $conPin,
            'sucursalesCount' => $sucursalesLista->count(),
            'abrirModal'      => $request->get('nuevo') ? 'crear' : ($request->get('editar') ? 'editar:' . $request->get('editar') : null),
        ]);
    }

    public function create()
    {
        $this->requireAdmin();

        return redirect()->route('usuarios.index', ['nuevo' => 1]);
    }

    public function store(Request $request)
    {
        $this->requireAdmin();

        if ($request->filled('codigo_acceso')) {
            $request->merge(['codigo_acceso' => strtoupper(trim((string) $request->input('codigo_acceso')))]);
        }

        $request->validate([
            'nombre'         => 'required|string|max:100',
            'email'          => 'required|email|max:150|unique:usuarios,email',
            'rol'            => ['nullable', Rule::in(array_keys(Permisos::ROLES))],
            'telefono'       => 'nullable|string|max:50',
            'cargo'          => 'nullable|string|max:120',
            'direccion'      => 'nullable|string|max:255',
            'notas'          => 'nullable|string|max:1000',
            'sucursal'       => 'nullable|string|max:100',
            'caja'           => 'nullable|string|max:100',
            'turno'          => 'nullable|string|max:50',
            'tope_descuento' => 'nullable|numeric|min:0|max:100',
            'pin'            => 'nullable|digits_between:4,6',
            'password'       => 'nullable|string|min:6|max:64',
            'codigo_acceso'  => ['nullable', 'string', 'min:4', 'max:20', 'regex:/^[A-Z0-9-]+$/', Rule::unique('usuarios', 'codigo_acceso')],
            'permisos'       => 'nullable|array',
            'permisos.*'     => ['string', Rule::in(array_keys(Permisos::LISTA))],
        ], [
            'codigo_acceso.regex'  => 'El código de acceso solo admite letras, números y guiones (sin espacios).',
            'codigo_acceso.unique' => 'Ese código de acceso ya está asignado a otro usuario.',
            'codigo_acceso.min'    => 'El código de acceso debe tener al menos 4 caracteres.',
            'codigo_acceso.max'    => 'El código de acceso no puede superar los 20 caracteres.',
        ]);

        $rol = $request->filled('rol') ? (string) $request->rol : 'vendedor';

        $passwordPlano = $request->filled('password')
            ? (string) $request->password
            : Str::password(10, symbols: true);

        $codigoAcceso = $request->filled('codigo_acceso')
            ? (string) $request->codigo_acceso
            : $this->generarCodigoAcceso();

        $usuario = Usuario::create([
            'nombre'         => $request->nombre,
            'email'          => $request->email,
            'password'       => bcrypt($passwordPlano),
            'rol'            => $rol,
            'activo'         => 1,
            'telefono'       => $request->telefono,
            'cargo'          => $request->cargo ?: Permisos::etiquetaRol($rol),
            'direccion'      => $request->direccion,
            'notas'          => $request->notas,
            'sucursal'       => $request->sucursal ?: 'Apex Technology · Matriz',
            'caja'           => $request->caja,
            'turno'          => $request->turno,
            'tope_descuento' => (float) ($request->tope_descuento ?? 0),
            'permisos'       => $this->permisosDelRequest($request),
            'pin_hash'       => $request->filled('pin') ? Hash::make((string) $request->pin) : null,
            'pin_longitud'   => $request->filled('pin') ? strlen((string) $request->pin) : null,
            'codigo_acceso'  => $codigoAcceso,
        ]);

        $msg = $request->filled('password')
            ? 'Usuario creado correctamente.'
            : 'Usuario creado correctamente. Clave temporal de acceso: ' . $passwordPlano . ' — entrégala al colaborador y pídele cambiarla.';
        $msg .= ' Código de acceso para login: ' . $codigoAcceso . '.';

        return redirect()->route('usuarios.index')->with('success', $msg);
    }

    public function edit(int $id)
    {
        $this->requireAdmin();

        return redirect()->route('usuarios.index', ['editar' => $id]);
    }

    public function update(Request $request, int $id)
    {
        $this->requireAdmin();

        $user = Usuario::findOrFail($id);

        if ($request->filled('codigo_acceso')) {
            $request->merge(['codigo_acceso' => strtoupper(trim((string) $request->input('codigo_acceso')))]);
        }

        $request->validate([
            'nombre'         => 'required|string|max:100',
            'email'          => ['required', 'email', 'max:150', Rule::unique('usuarios', 'email')->ignore($id)],
            'rol'            => ['nullable', Rule::in(array_keys(Permisos::ROLES))],
            'telefono'       => 'nullable|string|max:50',
            'cargo'          => 'nullable|string|max:120',
            'direccion'      => 'nullable|string|max:255',
            'notas'          => 'nullable|string|max:1000',
            'sucursal'       => 'nullable|string|max:100',
            'caja'           => 'nullable|string|max:100',
            'turno'          => 'nullable|string|max:50',
            'tope_descuento' => 'nullable|numeric|min:0|max:100',
            'pin'            => 'nullable|digits_between:4,6',
            'password'       => 'nullable|string|min:6|max:64',
            'codigo_acceso'  => ['nullable', 'string', 'min:4', 'max:20', 'regex:/^[A-Z0-9-]+$/', Rule::unique('usuarios', 'codigo_acceso')->ignore($id)],
            'permisos'       => 'nullable|array',
            'permisos.*'     => ['string', Rule::in(array_keys(Permisos::LISTA))],
        ], [
            'codigo_acceso.regex'  => 'El código de acceso solo admite letras, números y guiones (sin espacios).',
            'codigo_acceso.unique' => 'Ese código de acceso ya está asignado a otro usuario.',
            'codigo_acceso.min'    => 'El código de acceso debe tener al menos 4 caracteres.',
            'codigo_acceso.max'    => 'El código de acceso no puede superar los 20 caracteres.',
        ]);

        $rol = $request->filled('rol') ? (string) $request->rol : (string) $user->rol;

        $data = [
            'nombre'         => $request->nombre,
            'email'          => $request->email,
            'rol'            => $rol,
            'telefono'       => $request->telefono,
            'cargo'          => $request->cargo ?: Permisos::etiquetaRol($rol),
            'direccion'      => $request->direccion,
            'notas'          => $request->notas,
            'sucursal'       => $request->sucursal,
            'caja'           => $request->caja,
            'turno'          => $request->turno,
            'tope_descuento' => (float) ($request->tope_descuento ?? 0),
            'permisos'       => $this->permisosDelRequest($request),
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt((string) $request->password);
        }

        if ($request->filled('pin')) {
            $data['pin_hash']     = Hash::make((string) $request->pin);
            $data['pin_longitud'] = strlen((string) $request->pin);
        }

        if ($request->filled('codigo_acceso')) {
            $data['codigo_acceso'] = (string) $request->codigo_acceso;
        }

        $user->update($data);

        $mensaje = 'Perfil de ' . $user->nombre . ' actualizado correctamente.';
        if ($request->filled('codigo_acceso')) {
            $mensaje .= ' Código de acceso para login: ' . $user->codigo_acceso . '.';
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'mensaje' => $mensaje]);
        }

        return redirect()->route('usuarios.index')->with('success', $mensaje);
    }

    /** Guarda el PIN rápido POS y, opcionalmente, una nueva clave de acceso. */
    public function pin(Request $request, int $id)
    {
        $this->requireAdmin();

        $request->validate([
            'pin'      => 'required|digits_between:4,6',
            'password' => 'nullable|string|min:8|max:64',
        ]);

        $user = Usuario::findOrFail($id);
        $user->pin_hash     = Hash::make((string) $request->pin);
        $user->pin_longitud = strlen((string) $request->pin);

        if ($request->filled('password')) {
            $user->password = bcrypt((string) $request->password);
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok'       => true,
                'pin'      => $user->pinDigitos(),
                'mensaje'  => 'PIN rápido y clave de acceso actualizados.',
            ]);
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'PIN rápido y clave de acceso actualizados para ' . $user->nombre . '.');
    }

    /** Alterna un permiso de la matriz operativa por rol. */
    public function permisosRol(Request $request)
    {
        $this->requireAdmin();

        $request->validate([
            'rol'     => ['required', Rule::in(array_keys(Permisos::ROLES))],
            'permiso' => ['required', Rule::in(array_keys(Permisos::LISTA))],
        ]);

        $rol     = (string) $request->rol;
        $permiso = (string) $request->permiso;

        $fila = \App\Models\RolPermiso::firstOrNew(['rol' => $rol, 'permiso' => $permiso]);
        $fila->activo = $fila->exists ? !$fila->activo : !in_array($permiso, Permisos::plantilla($rol), true);
        $fila->save();

        return response()->json(['ok' => true, 'activo' => (bool) $fila->activo]);
    }

    public function exportar()
    {
        $this->requireAdmin();

        $usuarios = Usuario::withCount('ventas')->orderBy('nombre')->get();
        $nombre   = 'directorio-usuarios-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($usuarios) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, [
                'Nombre', 'Correo', 'Teléfono', 'Rol', 'Sucursal', 'Caja', 'Turno',
                'Tope descuento (%)', 'PIN POS', 'Permisos', 'Estado', 'Ventas',
                'Última conexión', 'IP', 'Alta',
            ], ';');

            foreach ($usuarios as $u) {
                fputcsv($salida, [
                    $u->nombre,
                    $u->email,
                    $u->telefono ?: '',
                    $u->etiquetaRol(),
                    $u->sucursal ?: '',
                    $u->etiquetaCaja(),
                    $u->turno ?: '',
                    number_format((float) $u->tope_descuento, 2, '.', ''),
                    $u->tienePin() ? 'Activo (' . $u->pinDigitos() . ' díg.)' : 'Sin PIN',
                    $u->totalPermisos() . '/' . count(Permisos::LISTA),
                    $u->activo ? 'Activo' : 'Suspendido',
                    (int) $u->ventas_count,
                    optional($u->ultima_conexion)->format('d/m/Y H:i') ?? '',
                    $u->ultima_ip ?: '',
                    optional($u->created_at)->format('d/m/Y') ?? '',
                ], ';');
            }

            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function confirmDelete(int $id)
    {
        $this->requireAdmin();
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.eliminar', compact('usuario'));
    }

    public function destroy(int $id)
    {
        $this->requireAdmin();
        $user = Usuario::findOrFail($id);
        if ($user->id === $this->userId()) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar tu propio usuario de sesión.');
        }
        $user->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function toggle(int $id)
    {
        $this->requireAdmin();
        $user = Usuario::findOrFail($id);
        if ($user->id === $this->userId()) {
            return response()->json(['error' => 'No puedes suspender tu propio usuario de sesión.'], 422);
        }
        $user->update(['activo' => !$user->activo]);
        return response()->json(['ok' => true, 'activo' => $user->activo]);
    }

    /** Genera un código de acceso único para el login por código. */
    private function generarCodigoAcceso(): string
    {
        $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $sufijo = '';
            for ($i = 0; $i < 6; $i++) {
                $sufijo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
            }
            $codigo = 'APX-' . $sufijo;
        } while (Usuario::where('codigo_acceso', $codigo)->exists());

        return $codigo;
    }

    /** Permisos marcados en el formulario. */
    private function permisosDelRequest(Request $request): array
    {
        $marcados = array_values(array_intersect(
            array_keys(Permisos::LISTA),
            (array) $request->input('permisos', [])
        ));

        // Sin el marcador del formulario se asume la plantilla del rol.
        if (!$request->boolean('permisos_present')) {
            return Permisos::plantilla((string) $request->input('rol', 'vendedor'));
        }

        return $marcados;
    }
}
