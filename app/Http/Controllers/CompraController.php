<?php
namespace App\Http\Controllers;

use App\Models\{Compra, CompraItem, Producto, Proveedor, Caja, Lote};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        // Permitido para admin y empleado
        $compras = Compra::with(['proveedor','usuario','items.producto'])->latest('created_at')->paginate(20);
        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        // Permitido para admin y empleado
        $proveedores = Proveedor::orderBy('nombre')->get();
        $productos   = Producto::activo()->orderBy('nombre')->get([
            'id', 'nombre', 'sku', 'precio_compra', 'precio_venta', 'stock', 'stock_minimo', 'unidad'
        ]);
        $stockBajo   = Producto::activo()->lowStock()->orderBy('stock')->limit(10)->get([
            'id', 'nombre', 'sku', 'precio_compra', 'precio_venta', 'stock', 'stock_minimo', 'unidad'
        ]);
        $cajaAbierta = Caja::abierta();

        return view('compras.form', compact('proveedores', 'productos', 'stockBajo', 'cajaAbierta'));
    }

    public function store(Request $request)
    {
        // Permitido para admin y empleado
        $items = json_decode($request->input('items', '[]'), true);
        if (empty($items)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Agrega al menos un producto a la entrada.'], 422);
            }
            return back()->with('error', 'Agrega al menos un producto a la entrada.');
        }

        $compraId = null;
        DB::transaction(function () use ($request, $items, &$compraId) {
            $tipoDoc    = $request->input('tipo_documento', 'Credito Fiscal');
            $sumas      = round(collect($items)->sum('subtotal'), 2);
            $iva        = ($tipoDoc === 'Credito Fiscal') ? round($sumas * 0.13, 2) : 0;
            $percepcion = round((float) $request->input('percepcion', 0), 2);
            $retencion  = round((float) $request->input('retencion', 0), 2);
            $total      = max(0, round($sumas + $iva + $percepcion - $retencion, 2));

            $compra = Compra::create([
                'codigo'           => 'COM-' . strtoupper(uniqid()),
                'concepto'         => $request->input('concepto', 'COMPRA'),
                'tipo_documento'   => $tipoDoc,
                'numero_documento' => $request->input('numero_documento'),
                'fecha_documento'  => $request->input('fecha_documento') ?: today()->toDateString(),
                'condicion_pago'   => $request->input('condicion_pago', 'Contado'),
                'sumas'            => $sumas,
                'iva'              => $iva,
                'percepcion'       => $percepcion,
                'retencion'        => $retencion,
                'proveedor_id'     => $request->input('proveedor_id') ?: null,
                'usuario_id'       => $this->userId(),
                'total'            => $total,
                'estado'           => 'completada',
                'notas'            => $request->input('notas'),
            ]);

            foreach ($items as $item) {
                $cantidad   = max(1, (int) ($item['cantidad'] ?? 1));
                $costo      = (float) ($item['costo'] ?? $item['precio'] ?? 0);
                $costoIva   = (float) ($item['costo_iva'] ?? round($costo * 1.13, 4));
                $margen     = (float) ($item['margen'] ?? 0);
                $pVenta     = (float) ($item['precio_venta'] ?? 0);
                $subtotal   = (float) ($item['subtotal'] ?? ($costo * $cantidad));
                $loteNum    = !empty($item['lote']) ? trim($item['lote']) : null;
                $venc       = !empty($item['vencimiento']) ? $item['vencimiento'] : null;

                CompraItem::create([
                    'compra_id'       => $compra->id,
                    'producto_id'     => $item['producto_id'],
                    'nombre_producto' => $item['nombre'],
                    'cantidad'        => $cantidad,
                    'presentacion'    => $item['presentacion'] ?? 'Unidad',
                    'precio_unitario' => $costo,
                    'costo_iva'       => $costoIva,
                    'margen'          => $margen,
                    'precio_venta'    => $pVenta,
                    'subtotal'        => $subtotal,
                    'lote'            => $loteNum,
                    'vencimiento'     => $venc,
                ]);

                // Actualizar stock, precio_compra y precio_venta (si se ajustó)
                $updateData = [
                    'stock'         => DB::raw('stock + ' . $cantidad),
                    'precio_compra' => $costo,
                ];
                if ($pVenta > 0) {
                    $updateData['precio_venta'] = $pVenta;
                }
                Producto::where('id', $item['producto_id'])->update($updateData);

                // Registrar lote si se especificó número de lote o vencimiento
                if ($loteNum || $venc) {
                    Lote::create([
                        'producto_id'       => $item['producto_id'],
                        'compra_id'         => $compra->id,
                        'numero_lote'       => $loteNum ?: ('LOT-' . $compra->id . '-' . $item['producto_id']),
                        'cantidad_inicial'  => $cantidad,
                        'cantidad_actual'   => $cantidad,
                        'costo_unitario'    => $costo,
                        'fecha_vencimiento' => $venc,
                    ]);
                }
            }

            $compraId = $compra->id;
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'id' => $compraId]);
        }
        return redirect()->route('compras.index')->with('success', 'Compra registrada correctamente. Stock y costos actualizados.');
    }

    public function pdf(int $id)
    {
        $compra = Compra::with(['proveedor','usuario','items.producto'])->findOrFail($id);
        $config = \App\Models\Configuracion::pluck('valor','clave')->toArray();
        return view('compras.pdf', compact('compra','config'));
    }

    public function show(int $id)
    {
        // Permitido para admin y empleado
        $compra = Compra::with(['proveedor','usuario','items'])->findOrFail($id);
        return view('compras.show', compact('compra'));
    }

    public function anular(int $id)
    {
        // Permitido para admin y empleado
        $compra = Compra::with('items')->findOrFail($id);
        DB::transaction(function () use ($compra) {
            foreach ($compra->items as $item) {
                Producto::where('id', $item->producto_id)
                    ->where('stock', '>=', $item->cantidad)
                    ->decrement('stock', $item->cantidad);
            }
            $compra->update(['estado' => 'anulada']);
        });
        return response()->json(['ok' => true]);
    }
}
