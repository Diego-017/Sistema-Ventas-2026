<?php
namespace App\Http\Controllers;

use App\Models\{Credito, PagoCredito, Cliente};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditoController extends Controller
{
    public function index(Request $request)
    {
        // Actualizar créditos vencidos automáticamente
        Credito::where('estado','pendiente')
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento','<', today())
            ->update(['estado' => 'vencido']);

        $sucursales = ['TODAS', 'LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'];
        $sucursal   = $request->input('sucursal', 'TODAS');
        if (!in_array($sucursal, $sucursales, true)) $sucursal = 'TODAS';

        $q   = trim((string) $request->input('q', ''));
        $dir = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sort = (string) $request->input('sort', 'nombre');

        $base = Credito::query()
            ->when($sucursal !== 'TODAS', function ($query) use ($sucursal) {
                $query->whereHas('venta.caja', fn ($c) => $c->where('sucursal', $sucursal));
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$q}%"));
            });

        $totalAdeudado = (float) (clone $base)->sum('saldo');

        $columnas = [
            'nombre'        => 'clientes.nombre',
            'monto_inicial' => 'monto_inicial',
            'abonado'       => 'abonado',
            'saldo'         => 'saldo',
        ];
        if (!array_key_exists($sort, $columnas)) $sort = 'nombre';

        $clientes = $base
            ->join('clientes', 'clientes.id', '=', 'creditos.cliente_id')
            ->selectRaw('clientes.id as cliente_id, clientes.nombre as cliente_nombre, COUNT(*) as creditos_count, SUM(creditos.monto_total) as monto_inicial, SUM(creditos.monto_pagado) as abonado, SUM(creditos.saldo) as saldo, MAX(creditos.fecha_vencimiento) as fecha_vencimiento')
            ->groupBy('clientes.id', 'clientes.nombre')
            ->orderBy($columnas[$sort], $dir)
            ->orderBy('clientes.nombre')
            ->paginate(25)
            ->withQueryString();

        // Créditos individuales de los clientes visibles (para el menú y el modal de detalle)
        $creditosPorCliente = Credito::with(['venta','usuario'])
            ->whereIn('cliente_id', $clientes->pluck('cliente_id'))
            ->orderByRaw("CASE estado WHEN 'vencido' THEN 1 WHEN 'pendiente' THEN 2 WHEN 'pagado' THEN 3 ELSE 4 END")
            ->latest('created_at')
            ->get()
            ->groupBy('cliente_id');

        return view('creditos.index', compact(
            'clientes', 'creditosPorCliente', 'totalAdeudado',
            'sucursales', 'sucursal', 'q', 'sort', 'dir'
        ));
    }

    public function show(int $id)
    {
        $credito = Credito::with(['cliente','usuario','venta.items','pagos.usuario'])->findOrFail($id);
        return view('creditos.show', compact('credito'));
    }

    public function registrarPago(Request $request, int $id)
    {
        $credito = Credito::findOrFail($id);

        if ($credito->estado === 'pagado') {
            return back()->with('error', 'Este crédito ya está pagado.');
        }

        $request->validate([
            'monto'  => 'required|numeric|min:0.01|max:' . $credito->saldo,
            'metodo' => 'required|in:efectivo,tarjeta,transferencia',
        ]);

        DB::transaction(function () use ($request, $credito) {
            PagoCredito::create([
                'credito_id' => $credito->id,
                'usuario_id' => $this->userId(),
                'monto'      => $request->monto,
                'metodo'     => $request->metodo,
                'notas'      => $request->notas,
            ]);

            $nuevoPagado = $credito->monto_pagado + $request->monto;
            $nuevoSaldo  = $credito->monto_total - $nuevoPagado;
            $nuevoEstado = $nuevoSaldo <= 0 ? 'pagado' : 'pendiente';

            $credito->update([
                'monto_pagado' => $nuevoPagado,
                'saldo'        => max(0, $nuevoSaldo),
                'estado'       => $nuevoEstado,
            ]);
        });

        return back()->with('success', 'Pago registrado correctamente.');
    }
}
