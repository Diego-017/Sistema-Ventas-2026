<?php
namespace App\Http\Controllers;

use App\Models\{Cliente, Venta, VentaItem, Credito, PagoCredito, Cotizacion, Ruta, Configuracion};
use App\Support\PdfRenderer;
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

        $ids = $clientes->pluck('id')->all();
        if (!empty($ids)) {
            $ventasStats = Venta::whereIn('cliente_id', $ids)
                ->where('estado', 'completada')
                ->select('cliente_id', DB::raw('COUNT(*) as cnt'), DB::raw('COALESCE(SUM(total),0) as total'))
                ->groupBy('cliente_id')
                ->get()
                ->keyBy('cliente_id');

            $cotizStats = Cotizacion::whereIn('cliente_id', $ids)
                ->select('cliente_id', DB::raw('COUNT(*) as cnt'))
                ->groupBy('cliente_id')
                ->pluck('cnt', 'cliente_id');

            $saldos = Credito::whereIn('cliente_id', $ids)
                ->whereIn('estado', ['pendiente', 'vencido'])
                ->select('cliente_id', DB::raw('COALESCE(SUM(saldo),0) as saldo'))
                ->groupBy('cliente_id')
                ->pluck('saldo', 'cliente_id');

            $ultimasVentas = Venta::with('credito:id,venta_id,estado')
                ->whereIn('cliente_id', $ids)
                ->where('estado', 'completada')
                ->latest('created_at')
                ->get(['id', 'cliente_id', 'codigo', 'metodo_pago', 'total', 'created_at'])
                ->groupBy('cliente_id');

            foreach ($clientes->getCollection() as $c) {
                $st = $ventasStats->get($c->id);
                $saldoPend = round((float) ($saldos[$c->id] ?? 0), 2);
                $lim = (float) ($c->limite_credito ?? 0);
                $recientes = ($ultimasVentas->get($c->id) ?? collect())->take(3)->values();
                $primera = $recientes->first();

                $c->setAttribute('ventas_count', (int) ($st->cnt ?? 0));
                $c->setAttribute('total_comprado', round((float) ($st->total ?? 0), 2));
                $c->setAttribute('cotiz_count', (int) ($cotizStats[$c->id] ?? 0));
                $c->setAttribute('saldo_pendiente', $saldoPend);
                $c->setAttribute('credito_disponible', ($c->tipo === 'credito' && $lim > 0) ? round(max(0, $lim - $saldoPend), 2) : 0.0);
                $c->setAttribute('ultima_venta_doc', $primera?->codigo);
                $c->setAttribute('ultima_venta_total', $primera ? round((float) $primera->total, 2) : null);
                $c->setAttribute('ultimas_compras', $recientes->map(function ($v) {
                    $pend = $v->credito && in_array($v->credito->estado, ['pendiente', 'vencido'], true);
                    return [
                        'id'          => $v->id,
                        'codigo'      => $v->codigo,
                        'fecha'       => optional($v->created_at)->format('Y-m-d'),
                        'pago'        => ucfirst((string) ($v->metodo_pago ?: 'Efectivo')),
                        'estado'      => $pend ? 'Pendiente' : 'Pagada',
                        'total'       => round((float) $v->total, 2),
                    ];
                })->all());
            }
        }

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

        // Actualizar créditos vencidos automáticamente
        Credito::where('cliente_id', $id)
            ->where('estado', 'pendiente')
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<', today())
            ->update(['estado' => 'vencido']);

        $ventas = Venta::with(['items', 'usuario', 'credito'])
            ->where('cliente_id', $id)
            ->where('estado', 'completada')
            ->latest('created_at')
            ->get();

        $creditos = Credito::with(['venta', 'pagos.usuario'])
            ->where('cliente_id', $id)
            ->orderByRaw("CASE estado WHEN 'vencido' THEN 1 WHEN 'pendiente' THEN 2 WHEN 'pagado' THEN 3 ELSE 4 END")
            ->latest('created_at')
            ->get();

        $abonos = PagoCredito::with(['credito.venta', 'usuario'])
            ->whereHas('credito', fn ($q) => $q->where('cliente_id', $id))
            ->latest('created_at')
            ->get();

        $comprasCount   = $ventas->count();
        $totalComprado  = (float) $ventas->sum('total');
        $ticketPromedio = $comprasCount > 0 ? round($totalComprado / $comprasCount, 2) : 0;

        $creditosPendientes = $creditos->whereIn('estado', ['pendiente', 'vencido']);
        $saldoPendiente     = (float) $creditosPendientes->sum('saldo');
        $vencidos           = $creditos->where('estado', 'vencido');
        $vencidosCount      = $vencidos->count();
        $vencidosMonto      = (float) $vencidos->sum('saldo');
        $porCobrarCount     = $creditosPendientes->count();

        $limiteCredito  = (float) ($cliente->limite_credito ?? 0);
        $cupoDisponible = max(0, $limiteCredito - $saldoPendiente);
        $pctCupoUsado   = $limiteCredito > 0 ? min(100, round(($saldoPendiente / $limiteCredito) * 100)) : 0;

        $totalAbonado = (float) $abonos->sum('monto');
        $abonosCount  = $abonos->count();
        $ultimaVenta  = $ventas->first();

        $productosTop5 = VentaItem::query()
            ->join('ventas', 'ventas.id', '=', 'venta_items.venta_id')
            ->where('ventas.cliente_id', $id)
            ->where('ventas.estado', 'completada')
            ->select(
                'venta_items.nombre_producto',
                DB::raw('SUM(venta_items.cantidad) as unidades'),
                DB::raw('SUM(venta_items.subtotal) as total')
            )
            ->groupBy('venta_items.nombre_producto')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $cotizacionesRecientes = Cotizacion::where('cliente_id', $id)
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('clientes.show', compact(
            'cliente',
            'ventas',
            'creditos',
            'abonos',
            'comprasCount',
            'totalComprado',
            'ticketPromedio',
            'saldoPendiente',
            'vencidosCount',
            'vencidosMonto',
            'porCobrarCount',
            'limiteCredito',
            'cupoDisponible',
            'pctCupoUsado',
            'totalAbonado',
            'abonosCount',
            'ultimaVenta',
            'productosTop5',
            'cotizacionesRecientes'
        ));
    }

    public function estadoCuentaPdf(int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $config  = Configuracion::all_config();

        $ventas = Venta::with(['items', 'usuario', 'credito'])
            ->where('cliente_id', $id)
            ->where('estado', 'completada')
            ->latest('created_at')
            ->get();

        $creditos = Credito::with(['venta', 'pagos'])
            ->where('cliente_id', $id)
            ->latest('created_at')
            ->get();

        $totalComprado  = (float) $ventas->sum('total');
        $saldoPendiente = (float) $creditos->whereIn('estado', ['pendiente', 'vencido'])->sum('saldo');
        $totalAbonado   = (float) $creditos->sum('monto_pagado');

        return PdfRenderer::fromView('clientes.estado_cuenta_pdf', compact(
            'cliente', 'config', 'ventas', 'creditos', 'totalComprado', 'saldoPendiente', 'totalAbonado'
        ), [
            'filename' => 'estado-cuenta-' . $cliente->id . '.pdf',
        ]);
    }

    public function historialCsv(int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $ventas  = Venta::with(['items', 'usuario', 'credito'])
            ->where('cliente_id', $id)
            ->where('estado', 'completada')
            ->latest('created_at')
            ->get();

        $filename = 'estado-cuenta-cliente-' . $cliente->id . '-' . now()->format('Ymd-His') . '.csv';
        return response()->streamDownload(function () use ($ventas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Código / Folio', 'Fecha', 'Documento', 'Vendedor', 'Artículos', 'Pago', 'Estado', 'Saldo Pendiente', 'Total'], ';');
            foreach ($ventas as $v) {
                $resumen = $v->items->map(fn ($i) => $i->cantidad . 'x ' . $i->nombre_producto)->implode(', ');
                $saldo = ($v->credito && in_array($v->credito->estado, ['pendiente', 'vencido'], true)) ? (float) $v->credito->saldo : 0;
                fputcsv($out, [
                    $v->codigo,
                    optional($v->created_at)->format('d/m/Y H:i'),
                    $v->tipo_venta === 'credito' ? 'Crédito Fiscal / Factura' : 'Factura / Ticket',
                    $v->usuario->nombre ?? 'Sistema',
                    $resumen,
                    ucfirst($v->metodo_pago ?? 'efectivo'),
                    $saldo > 0 ? 'Saldo pendiente' : 'Pagada',
                    number_format($saldo, 2, '.', ''),
                    number_format((float) $v->total, 2, '.', ''),
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function ajustarCredito(Request $request, int $id)
    {
        $cliente = Cliente::findOrFail($id);
        $request->validate([
            'tipo'           => 'required|in:contado,credito',
            'limite_credito' => 'nullable|numeric|min:0',
            'dias_credito'   => 'nullable|integer|min:0|max:365',
        ]);

        $cliente->update([
            'tipo'           => $request->input('tipo'),
            'limite_credito' => (float) $request->input('limite_credito', 0),
            'dias_credito'   => (int) $request->input('dias_credito', 0),
        ]);

        return back()->with('success', 'Condiciones de crédito actualizadas para ' . $cliente->nombre . '.');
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
