<?php
namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = $request->input('sort', 'id');
        $dir  = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Proveedor::query()
            ->withMax(['compras as ultima_compra' => fn($q) => $q->where('estado', 'completada')], 'created_at');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('nombre', 'like', "%{$q}%")
                  ->orWhere('razon_social', 'like', "%{$q}%")
                  ->orWhere('contacto', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('telefono', 'like', "%{$q}%")
                  ->orWhere('nit', 'like', "%{$q}%")
                  ->orWhere('dui', 'like', "%{$q}%")
                  ->orWhere('nrc', 'like', "%{$q}%")
                  ->orWhere('direccion', 'like', "%{$q}%")
                  ->orWhereHas('contactos', function ($c) use ($q) {
                      $c->where('nombre', 'like', "%{$q}%")
                        ->orWhere('cargo', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%")
                        ->orWhere('correo', 'like', "%{$q}%");
                  });
            });
        }

        if ($request->filled('departamento')) {
            $query->where('departamento', $request->input('departamento'));
        }

        switch ($sort) {
            case 'nombre':
                $query->orderBy('nombre', $dir);
                break;
            case 'direccion':
                $query->orderBy('direccion', $dir);
                break;
            case 'email':
                $query->orderBy('email', $dir);
                break;
            case 'telefono':
                $query->orderBy('telefono', $dir);
                break;
            case 'documento':
                $query->orderByRaw("COALESCE(NULLIF(nit, ''), dui, nrc, '') {$dir}");
                break;
            case 'created_at':
                $query->orderBy('created_at', $dir);
                break;
            case 'ultima_compra':
                $query->orderByRaw(
                    "(SELECT MAX(c.created_at) FROM compras c " .
                    "WHERE c.proveedor_id = proveedores.id AND c.estado = 'completada') {$dir}"
                );
                break;
            case 'id':
            default:
                $sort = 'id';
                $query->orderBy('id', $dir);
        }

        $proveedores = $query->paginate($perPage)->withQueryString();

        $departamentos = Proveedor::whereNotNull('departamento')
            ->where('departamento', '<>', '')
            ->distinct()
            ->orderBy('departamento')
            ->pluck('departamento');

        return view('proveedores.index', compact('proveedores', 'departamentos', 'perPage', 'sort', 'dir'));
    }

    public function create()
    {
        $proveedor = null;
        $contactos = collect();
        $municipios = $this->municipios();
        $giros      = $this->giros();

        return view('proveedores.form', compact('proveedor', 'contactos', 'municipios', 'giros'));
    }

    public function edit(int $id)
    {
        $proveedor = Proveedor::with('contactos')->findOrFail($id);
        $contactos = $proveedor->contactos;
        $municipios = $this->municipios();
        $giros      = $this->giros();

        return view('proveedores.form', compact('proveedor', 'contactos', 'municipios', 'giros'));
    }

    public function confirmDelete(int $id)
    {
        $this->requireAdmin();
        $proveedor = Proveedor::withCount('compras')->findOrFail($id);
        return view('proveedores.eliminar', compact('proveedor'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $p = Proveedor::create($data);
        $this->syncContactos($p, (array) $request->input('contactos', []));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'id' => $p->id]);
        }
        return redirect()->route('proveedores.index')->with('success', 'Proveedor "' . $p->nombre . '" registrado con éxito.');
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validatedData($request);
        $p = Proveedor::findOrFail($id);
        $p->update($data);
        $this->syncContactos($p, (array) $request->input('contactos', []));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }
        return redirect()->route('proveedores.index')->with('success', 'Proveedor "' . $p->nombre . '" actualizado con éxito.');
    }

    public function destroy(int $id, Request $request)
    {
        $this->requireAdmin();
        $p = Proveedor::findOrFail($id);
        $nombre = $p->nombre;
        $p->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }
        return redirect()->route('proveedores.index')->with('success', 'Proveedor "' . $nombre . '" eliminado correctamente.');
    }

    /* ───────────────────────── Helpers ───────────────────────── */

    private function validatedData(Request $request): array
    {
        $request->validate([
            'nombre'              => 'required|string|max:150',
            'razon_social'        => 'nullable|string|max:200',
            'direccion'           => 'nullable|string|max:500',
            'email'               => 'nullable|email|max:150',
            'telefono'            => 'nullable|string|max:30',
            'telefono_secundario' => 'nullable|string|max:50',
            'departamento'        => 'nullable|string|max:60',
            'municipio'           => 'nullable|string|max:60',
            'giro'                => 'nullable|string|max:150',
            'tipo_documento'      => 'nullable|in:dui,nit',
            'dui'                 => 'nullable|string|max:30',
            'nit'                 => 'nullable|string|max:30',
            'nrc'                 => 'nullable|string|max:30',
            'contacto'            => 'nullable|string|max:100',
            'cargo_contacto'      => 'nullable|string|max:100',
            'dias_credito'        => 'nullable|integer|min:0|max:3650',
            'limite_credito'      => 'nullable|numeric|min:0',
            'banco_nombre'        => 'nullable|string|max:100',
            'numero_cuenta'       => 'nullable|string|max:100',
            'sitio_web'           => 'nullable|string|max:150',
            'notas'               => 'nullable|string|max:2000',
            'contactos'           => 'nullable|array',
            'contactos.*.nombre'  => 'nullable|string|max:120',
            'contactos.*.cargo'   => 'nullable|string|max:100',
            'contactos.*.telefono'=> 'nullable|string|max:30',
            'contactos.*.correo'  => 'nullable|email|max:150',
        ]);

        return [
            'nombre'              => $request->input('nombre'),
            'razon_social'        => $request->input('razon_social'),
            'direccion'           => $request->input('direccion'),
            'email'               => $request->input('email'),
            'telefono'            => $request->input('telefono'),
            'telefono_secundario' => $request->input('telefono_secundario'),
            'departamento'        => $request->input('departamento'),
            'municipio'           => $request->input('municipio'),
            'giro'                => $request->input('giro'),
            'tipo_documento'      => $request->input('tipo_documento') ?: 'nit',
            'dui'                 => $request->input('dui'),
            'nit'                 => $request->input('nit'),
            'nrc'                 => $request->input('nrc'),
            'contacto'            => $request->input('contacto'),
            'cargo_contacto'      => $request->input('cargo_contacto'),
            'dias_credito'        => (int) ($request->input('dias_credito') ?: 30),
            'limite_credito'      => (float) ($request->input('limite_credito') ?: 0),
            'banco_nombre'        => $request->input('banco_nombre'),
            'numero_cuenta'       => $request->input('numero_cuenta'),
            'sitio_web'           => $request->input('sitio_web'),
            'notas'               => $request->input('notas'),
            'aplica_percepcion'      => $request->boolean('aplica_percepcion'),
            'aplica_retencion_renta' => $request->boolean('aplica_retencion_renta'),
            'activo'                 => $request->boolean('activo'),
        ];
    }

    private function syncContactos(Proveedor $proveedor, array $rows): void
    {
        $proveedor->contactos()->delete();

        $orden = 0;
        foreach ($rows as $row) {
            if (!is_array($row)) continue;

            $nombre   = trim((string) ($row['nombre']   ?? ''));
            $cargo    = trim((string) ($row['cargo']    ?? ''));
            $telefono = trim((string) ($row['telefono'] ?? ''));
            $correo   = trim((string) ($row['correo']   ?? ''));

            if ($nombre === '' && $cargo === '' && $telefono === '' && $correo === '') {
                continue;
            }

            $proveedor->contactos()->create([
                'nombre'   => $nombre ?: null,
                'cargo'    => $cargo ?: null,
                'telefono' => $telefono ?: null,
                'correo'   => $correo ?: null,
                'orden'    => $orden++,
            ]);
        }
    }

    private function municipios()
    {
        $base = ['San Salvador', 'Santa Ana', 'San Miguel', 'Soyapango', 'Mejicanos',
                 'Santa Tecla', 'Apopa', 'Delgado', 'Tonacatepeque', 'Ilopango'];

        return Proveedor::whereNotNull('municipio')
            ->where('municipio', '<>', '')
            ->distinct()
            ->orderBy('municipio')
            ->pluck('municipio')
            ->merge($base)
            ->unique()
            ->sort()
            ->values();
    }

    private function giros()
    {
        $base = ['MAYORISTA', 'MINORISTA', 'DISTRIBUIDOR', 'IMPORTADOR', 'EXPORTADOR',
                 'SERVICIOS', 'MANUFACTURA', 'OTRO'];

        return Proveedor::whereNotNull('giro')
            ->where('giro', '<>', '')
            ->distinct()
            ->orderBy('giro')
            ->pluck('giro')
            ->merge($base)
            ->unique()
            ->sort()
            ->values();
    }
}
