<?php
namespace App\Http\Controllers;

use App\Models\{Ruta, Cliente};
use Illuminate\Http\Request;

class RutaController extends Controller
{
    public function index()
    {
        $rutas = Ruta::orderBy('nombre')->get();
        return view('clientes.rutas', compact('rutas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:150|unique:rutas,nombre',
            'descripcion' => 'required|string|max:2000',
        ], [
            'nombre.required'      => 'El nombre de la ruta es obligatorio.',
            'nombre.unique'        => 'Ya existe una ruta con ese nombre.',
            'descripcion.required' => 'La descripción de la ruta es obligatoria.',
        ]);

        $ruta = Ruta::create([
            'nombre'      => trim($request->nombre),
            'descripcion' => trim($request->descripcion),
            'activo'      => true,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'ok'    => true,
                'ruta'  => $ruta,
                'html'  => $this->filaHtml($ruta),
            ]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta "' . $ruta->nombre . '" creada correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $ruta = Ruta::findOrFail($id);

        $request->validate([
            'nombre'      => 'required|string|max:150|unique:rutas,nombre,' . $ruta->id,
            'descripcion' => 'required|string|max:2000',
        ], [
            'nombre.required'      => 'El nombre de la ruta es obligatorio.',
            'nombre.unique'        => 'Ya existe una ruta con ese nombre.',
            'descripcion.required' => 'La descripción de la ruta es obligatoria.',
        ]);

        $nombreAnterior = $ruta->nombre;
        $ruta->update([
            'nombre'      => trim($request->nombre),
            'descripcion' => trim($request->descripcion),
        ]);

        if ($nombreAnterior !== $ruta->nombre) {
            Cliente::where('ruta', $nombreAnterior)->update(['ruta' => $ruta->nombre]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'ok'   => true,
                'ruta' => $ruta->fresh(),
                'html' => $this->filaHtml($ruta->fresh()),
            ]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta actualizada correctamente.');
    }

    public function destroy(Request $request, int $id)
    {
        $ruta = Ruta::findOrFail($id);
        $nombre = $ruta->nombre;

        Cliente::where('ruta', $nombre)->update(['ruta' => null]);
        $ruta->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta "' . $nombre . '" eliminada correctamente.');
    }

    private function filaHtml(Ruta $ruta): string
    {
        $editar  = e(json_encode(['id' => $ruta->id, 'nombre' => $ruta->nombre, 'descripcion' => $ruta->descripcion]));
        $nombre  = e($ruta->nombre);
        $desc    = e($ruta->descripcion);
        $clientes = $ruta->clientes_count;

        return '<tr data-ruta-id="' . $ruta->id . '">'
            . '<td><strong>' . $nombre . '</strong></td>'
            . '<td>' . $desc . '</td>'
            . '<td class="rt-count">' . $clientes . ' cliente(s)</td>'
            . '<td><span class="rt-badge">Activa</span></td>'
            . '<td class="rt-actions">'
            . '<button type="button" class="rt-btn rt-btn-edit" onclick=\'abrirModalRuta(' . $editar . ')\'><i class="fa-solid fa-pen"></i> Editar</button> '
            . '<button type="button" class="rt-btn rt-btn-del" onclick="eliminarRuta(' . $ruta->id . ', this)"><i class="fa-solid fa-trash-can"></i> Eliminar</button>'
            . '</td></tr>';
    }
}
