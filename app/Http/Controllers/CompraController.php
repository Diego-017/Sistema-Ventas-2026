<?php
namespace App\Http\Controllers;

use App\Models\{Compra, CompraItem, Producto, Proveedor, Caja, Lote, Usuario};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        // Permitido para admin y empleado
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = (string) $request->input('sort', 'id');
        $dir  = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Compra::with(['proveedor', 'usuario', 'items'])->select('compras.*');

        if ($request->filled('desde')) {
            $query->whereDate('compras.created_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('compras.created_at', '<=', $request->input('hasta'));
        }
        if ($request->filled('sucursal')) {
            $suc = $request->input('sucursal');
            $query->whereHas('usuario', fn ($u) => $u->where('sucursal', $suc));
        }
        if (in_array($request->input('estado'), ['completada', 'pendiente', 'anulada'], true)) {
            $query->where('compras.estado', $request->input('estado'));
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('compras.codigo', 'like', "%{$q}%")
                  ->orWhere('compras.concepto', 'like', "%{$q}%")
                  ->orWhere('compras.numero_documento', 'like', "%{$q}%")
                  ->orWhere('compras.tipo_documento', 'like', "%{$q}%")
                  ->orWhereHas('proveedor', fn ($p) => $p->where('nombre', 'like', "%{$q}%"))
                  ->orWhereHas('usuario', fn ($u) => $u->where('nombre', 'like', "%{$q}%"));
            });
        }

        switch ($sort) {
            case 'created_at':
                $query->orderBy('compras.created_at', $dir);
                break;
            case 'hora':
                $query->orderByRaw("TIME(compras.created_at) {$dir}");
                break;
            case 'usuario':
                $query->orderBy(
                    Usuario::select('nombre')->whereColumn('usuarios.id', 'compras.usuario_id'),
                    $dir
                );
                break;
            case 'documento':
                $query->orderBy('compras.numero_documento', $dir);
                break;
            case 'fecha_documento':
                $query->orderBy('compras.fecha_documento', $dir);
                break;
            case 'concepto':
                $query->orderBy('compras.concepto', $dir);
                break;
            case 'total':
                $query->orderBy('compras.total', $dir);
                break;
            case 'estado':
                $query->orderBy('compras.estado', $dir);
                break;
            case 'id':
            default:
                $sort = 'id';
                $query->orderBy('compras.id', $dir);
        }

        $compras = $query->paginate($perPage)->withQueryString();

        $sucursales = Usuario::whereNotNull('sucursal')
            ->where('sucursal', '<>', '')
            ->distinct()
            ->orderBy('sucursal')
            ->pluck('sucursal')
            ->merge(['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'])
            ->unique()
            ->values();

        return view('compras.index', compact('compras', 'sucursales', 'perPage', 'sort', 'dir'));
    }

    public function create()
    {
        // Permitido para admin y empleado
        $proveedores = Proveedor::orderBy('nombre')->get();
        $productos   = Producto::activo()->orderBy('nombre')->get([
            'id', 'nombre', 'sku', 'precio_compra', 'precio_venta', 'stock', 'stock_minimo', 'unidad'
        ]);
        $stockBajo   = Producto::activo()->lowStock()->orderBy('stock')->limit(10)->get([
            'id', 'nombre', 'sku', 'precio_compra', 'precio_venta', 'stock', 'stock_minimo', 'unidad', 'proveedor_id'
        ]);
        $ultimosProv = Producto::ultimoProveedorPorProducto(
            $stockBajo->whereNull('proveedor_id')->pluck('id')->all()
        );
        foreach ($stockBajo as $sb) {
            if (!$sb->proveedor_id && isset($ultimosProv[$sb->id])) {
                $sb->proveedor_id = $ultimosProv[$sb->id];
            }
        }
        $cajaAbierta = Caja::abierta();

        $bodegas = Lote::whereNotNull('bodega')
            ->where('bodega', '<>', '')
            ->distinct()
            ->orderBy('bodega')
            ->pluck('bodega')
            ->merge(['Bodega Principal'])
            ->unique()
            ->values();

        return view('compras.form', compact('proveedores', 'productos', 'stockBajo', 'cajaAbierta', 'bodegas'));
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
            $bodega     = trim((string) $request->input('bodega', '')) ?: 'Bodega Principal';

            $compra = Compra::create([
                'codigo'           => 'COM-' . strtoupper(uniqid()),
                'concepto'         => $request->input('concepto', 'COMPRA'),
                'tipo_documento'   => $tipoDoc,
                'numero_documento' => $request->input('numero_documento'),
                'fecha_documento'  => $request->input('fecha_documento') ?: today()->toDateString(),
                'condicion_pago'   => $request->input('condicion_pago', 'Contado'),
                'bodega'           => $bodega,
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
                    'verificado'      => 1,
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
                        'bodega'            => $bodega,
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
        $config = \App\Models\Configuracion::all_config();
        return view('compras.comprobante_pdf', compact('compra','config'));
    }

    public function show(Request $request, int $id)
    {
        // Permitido para admin y empleado
        $compra = Compra::with(['proveedor','usuario','items.producto'])->findOrFail($id);

        if ($request->boolean('partial')) {
            return view('compras._detalle', [
                'compra' => $compra,
                'modo'   => 'modal',
            ]);
        }

        return view('compras.show', compact('compra'));
    }

    public function verificacion(Request $request, int $id)
    {
        $compra = Compra::with('items')->findOrFail($id);

        if ($compra->estado === 'anulada') {
            return response()->json(['ok' => false, 'error' => 'No se puede verificar una compra anulada.'], 422);
        }

        $data = $request->validate([
            'item_id'    => 'nullable|integer',
            'verificado' => 'required|boolean',
        ]);

        $verificado = (bool) $data['verificado'];

        if (!empty($data['item_id'])) {
            $item = $compra->items->firstWhere('id', (int) $data['item_id']);
            if (!$item) {
                return response()->json(['ok' => false, 'error' => 'El ítem no pertenece a esta compra.'], 404);
            }
            $item->update(['verificado' => $verificado ? 1 : 0]);
        } else {
            CompraItem::where('compra_id', $compra->id)->update(['verificado' => $verificado ? 1 : 0]);
        }

        $items = $compra->items()->orderBy('id')->get(['id', 'verificado']);

        return response()->json([
            'ok'          => true,
            'verificados' => $items->where('verificado', true)->count(),
            'total'       => $items->count(),
            'items'       => $items->map(fn ($i) => [
                'id'         => (int) $i->id,
                'verificado' => (bool) $i->verificado,
            ])->values(),
        ]);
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

    public function retransmitir(int $id)
    {
        // En este sistema no hay envío DTE para compras: "Retransmitir"
        // confirma una compra pendiente y la deja finalizada.
        $compra = Compra::findOrFail($id);
        if ($compra->estado === 'pendiente') {
            $compra->update(['estado' => 'completada']);
        }
        return response()->json(['ok' => true, 'estado' => $compra->estado]);
    }
}
