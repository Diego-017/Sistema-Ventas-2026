<?php
namespace App\Http\Controllers;

use App\Models\{Cliente, Venta, Credito};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('nombre')->paginate(20);
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $cliente = null;
        $totalClientes = Cliente::count();
        return view('clientes.form', compact('cliente', 'totalClientes'));
    }

    public function edit(int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $totalClientes = Cliente::count();
        return view('clientes.form', compact('cliente', 'totalClientes'));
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
            'retiene_iva','retiene_renta','aplica_percepcion','comisiona',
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
            'retiene_iva','retiene_renta','aplica_percepcion','comisiona',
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
