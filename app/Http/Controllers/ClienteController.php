<?php
namespace App\Http\Controllers;

use App\Models\{Cliente, Venta, Credito, Ruta};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = $request->input('sort', 'id');
        $dir  = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Cliente::query()
            ->withMax(['ventas as ultima_compra' => fn($q) => $q->where('estado', 'completada')], 'created_at');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('nombre', 'like', "%{$q}%")
                  ->orWhere('nombre_comercial', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('telefono', 'like', "%{$q}%")
                  ->orWhere('nit', 'like', "%{$q}%")
                  ->orWhere('dui', 'like', "%{$q}%")
                  ->orWhere('nrc', 'like', "%{$q}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->input('tipo'));
        }

        if ($request->filled('departamento')) {
            $query->where('departamento', $request->input('departamento'));
        }

        if ($request->input('estado') === 'activo') {
            $query->where('activo', 1);
        } elseif ($request->input('estado') === 'inactivo') {
            $query->where('activo', 0);
        }

        switch ($sort) {
            case 'nombre':
                $query->orderBy('nombre', $dir);
                break;
            case 'direccion':
                $query->orderBy('direccion', $dir);
                break;
            case 'telefono':
                $query->orderBy('telefono', $dir);
                break;
            case 'email':
                $query->orderBy('email', $dir);
                break;
            case 'facturar_con':
                $query->orderBy('facturar_con', $dir);
                break;
            case 'documento':
                $query->orderByRaw("COALESCE(NULLIF(nit, ''), dui, '') {$dir}");
                break;
            case 'created_at':
                $query->orderBy('created_at', $dir);
                break;
            case 'ultima_compra':
                $query->orderByRaw(
                    "(SELECT MAX(v.created_at) FROM ventas v " .
                    "WHERE v.cliente_id = clientes.id AND v.estado = 'completada') {$dir}"
                );
                break;
            case 'id':
            default:
                $sort = 'id';
                $query->orderBy('id', $dir);
        }

        $clientes = $query->paginate($perPage)->withQueryString();

        $departamentos = Cliente::whereNotNull('departamento')
            ->where('departamento', '<>', '')
            ->distinct()
            ->orderBy('departamento')
            ->pluck('departamento');

        return view('clientes.index', compact('clientes', 'departamentos', 'perPage', 'sort', 'dir'));
    }

    public function create()
    {
        $cliente = null;
        $totalClientes = Cliente::count();
        $rutas = Ruta::orderBy('nombre')->get();
        return view('clientes.form', compact('cliente', 'totalClientes', 'rutas'));
    }

    public function edit(int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $totalClientes = Cliente::count();
        $rutas = Ruta::orderBy('nombre')->get();
        return view('clientes.form', compact('cliente', 'totalClientes', 'rutas'));
    }

    public function confirmDelete(int $id)
    {
        $this->requireAdmin();
        $cliente = Cliente::withCount(['ventas', 'creditos'])->findOrFail($id);
        return view('clientes.eliminar', compact('cliente'));
    }

    public function show(int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $ventas  = Venta::where('cliente_id',$id)
            ->where('estado','completada')
            ->latest('created_at')->paginate(10);
        $creditos = Credito::where('cliente_id',$id)->latest('created_at')->get();
        $totalComprado = Venta::where('cliente_id',$id)->where('estado','completada')->sum('total');
        return view('clientes.show', compact('cliente','ventas','creditos','totalComprado'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'         => 'required|string|max:150',
            'tipo'           => 'nullable|in:contado,credito',
            'limite_credito' => 'nullable|numeric|min:0',
            'tipo_documento' => 'nullable|in:dui,nit,pasaporte,carnet_residente,otro',
            'email'          => 'nullable|email|max:150',
        ]);
        $c = Cliente::create($request->only([
            'nombre','nombre_comercial','email','telefono','nit','dui','nrc','tipo_documento',
            'direccion','departamento','municipio','giro','tipo','limite_credito','dias_credito',
            'retiene_iva','retiene_renta','aplica_percepcion','comisiona','ruta',
        ]));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok'=>true,'id'=>$c->id,'nombre'=>$c->nombre]);
        }
        if ($request->input('crear_otro') === '1') {
            return redirect()->route('clientes.crear')->with('success', 'Cliente "' . $c->nombre . '" registrado con éxito. Puedes registrar otro.');
        }
        return redirect()->route('clientes.index')->with('success', 'Cliente "' . $c->nombre . '" registrado con éxito.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['nombre' => 'required|string|max:150']);
        $c = Cliente::findOrFail($id);
        $c->update($request->only([
            'nombre','nombre_comercial','email','telefono','nit','dui','nrc','tipo_documento',
            'direccion','departamento','municipio','giro','tipo','limite_credito','dias_credito',
            'retiene_iva','retiene_renta','aplica_percepcion','comisiona','ruta',
        ]));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok'=>true]);
        }
        return redirect()->route('clientes.index')->with('success', 'Cliente "' . $c->nombre . '" actualizado con éxito.');
    }

    public function destroy(int $id, Request $request)
    {
        $this->requireAdmin();
        $c = Cliente::findOrFail($id);
        $nombre = $c->nombre;
        $c->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok'=>true]);
        }
        return redirect()->route('clientes.index')->with('success', 'Cliente "' . $nombre . '" eliminado correctamente.');
    }

    public function search(Request $request)
    {
        $t = $request->get('q','');
        return response()->json(
            Cliente::where('nombre','like',"%$t%")->orWhere('nit','like',"%$t%")->limit(10)->get()
        );
    }
}
