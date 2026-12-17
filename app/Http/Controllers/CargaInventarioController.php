<?php
namespace App\Http\Controllers;

use App\Models\{CargaInventario, CargaInventarioItem, Producto, Usuario, Lote, Configuracion};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CargaInventarioController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 10;

        $query = CargaInventario::with(['usuario', 'items'])->orderByDesc('id');

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->input('hasta'));
        }
        if ($request->filled('sucursal')) {
            $query->where('sucursal', $request->input('sucursal'));
        }
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('codigo', 'like', "%{$q}%")
                  ->orWhere('concepto', 'like', "%{$q}%")
                  ->orWhere('tipo', 'like', "%{$q}%")
                  ->orWhereHas('usuario', fn ($u) => $u->where('nombre', 'like', "%{$q}%"));
            });
        }

        $cargas = $query->paginate($perPage)->withQueryString();
        $sucursales = $this->sucursales();

        return view('inventario.cargas.index', compact('cargas', 'sucursales', 'perPage'));
    }

    public function create()
    {
        $productos = Producto::activo()->orderBy('nombre')->get([
            'id', 'nombre', 'sku', 'codigo_barras', 'precio_compra', 'precio_venta', 'stock', 'unidad', 'exento',
        ]);
        $sucursales = $this->sucursales();
        $tipos = CargaInventario::TIPOS;

        return view('inventario.cargas.form', compact('productos', 'sucursales', 'tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'concepto' => 'required|string|max:150',
            'tipo'     => 'required|in:' . implode(',', array_keys(CargaInventario::TIPOS)),
            'sucursal' => 'nullable|string|max:150',
        ], [
            'concepto.required' => 'El concepto es obligatorio.',
            'tipo.required'     => 'Selecciona un tipo de carga.',
            'tipo.in'           => 'El tipo de carga no es válido.',
        ]);

        $items = json_decode((string) $request->input('items', '[]'), true);
        if (!is_array($items) || empty($items)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Agrega al menos un producto a la carga.'], 422);
            }
            return back()->withInput()->with('error', 'Agrega al menos un producto a la carga.');
        }

        $cargaId = null;
        $codigo  = null;
        $ivaPct  = (float) \App\Models\Configuracion::get('iva', 13);
        $ivaFactor = 1 + ($ivaPct / 100);
        if ($ivaFactor <= 1) { $ivaFactor = 1.13; }

        DB::transaction(function () use ($request, $items, $ivaFactor, &$cargaId, &$codigo) {
            $total = 0.0;
            $normalizados = [];

            foreach ($items as $item) {
                $producto = Producto::find($item['producto_id'] ?? null);
                if (!$producto) {
                    continue;
                }
                $cantidad    = max(1, (int) ($item['cantidad'] ?? 1));
                $costo       = max(0, (float) ($item['costo'] ?? 0));
                $costoIva    = $costo * $ivaFactor;
                $subtotal    = round($cantidad * $costo, 2);
                $precioVenta = max(0, (float) ($item['precio_venta'] ?? 0));
                $lote        = !empty($item['lote']) ? trim((string) $item['lote']) : null;
                $vencimiento = !empty($item['vencimiento']) ? $item['vencimiento'] : null;
                $presentacion = trim((string) ($item['presentacion'] ?? '')) ?: ($producto->unidad ?: 'Unidad');

                $total += $subtotal;

                $normalizados[] = [
                    'producto'      => $producto,
                    'producto_id'   => $producto->id,
                    'nombre'        => $producto->nombre,
                    'cantidad'      => $cantidad,
                    'presentacion'  => $presentacion,
                    'costo'         => round($costo, 2),
                    'costo_iva'     => round($costoIva, 4),
                    'subtotal'      => $subtotal,
                    'precio_venta'  => round($precioVenta, 2),
                    'lote'          => $lote,
                    'vencimiento'   => $vencimiento,
                ];
            }

            if (empty($normalizados)) {
                return;
            }

            $carga = CargaInventario::create([
                'codigo'     => 'CINV-' . strtoupper(uniqid()),
                'concepto'   => trim($request->concepto),
                'tipo'       => $request->tipo,
                'sucursal'   => $request->sucursal,
                'total'      => round($total, 2),
                'estado'     => 'completada',
                'usuario_id' => $this->userId(),
            ]);

            foreach ($normalizados as $n) {
                CargaInventarioItem::create([
                    'carga_id'        => $carga->id,
                    'producto_id'     => $n['producto_id'],
                    'nombre_producto' => $n['nombre'],
                    'cantidad'        => $n['cantidad'],
                    'presentacion'    => $n['presentacion'],
                    'costo'           => $n['costo'],
                    'costo_iva'       => $n['costo_iva'],
                    'subtotal'        => $n['subtotal'],
                    'precio_venta'    => $n['precio_venta'],
                    'lote'            => $n['lote'],
                    'vencimiento'     => $n['vencimiento'],
                ]);

                $updateData = [
                    'stock'         => DB::raw('stock + ' . $n['cantidad']),
                    'precio_compra' => $n['costo'],
                ];
                if ($n['precio_venta'] > 0) {
                    $updateData['precio_venta'] = $n['precio_venta'];
                }
                Producto::where('id', $n['producto_id'])->update($updateData);

                if ($n['lote'] || $n['vencimiento']) {
                    Lote::create([
                        'producto_id'       => $n['producto_id'],
                        'compra_id'         => null,
                        'numero_lote'       => $n['lote'] ?: ('LOT-' . $carga->id . '-' . $n['producto_id']),
                        'bodega'            => $carga->sucursal,
                        'cantidad_inicial'  => $n['cantidad'],
                        'cantidad_actual'   => $n['cantidad'],
                        'costo_unitario'    => $n['costo'],
                        'fecha_vencimiento' => $n['vencimiento'],
                    ]);
                }
            }

            $cargaId = $carga->id;
            $codigo  = $carga->codigo;
        });

        if (!$cargaId) {
            $msg = 'No se pudo registrar la carga: no hay productos válidos.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => $msg], 422);
            }
            return back()->withInput()->with('error', $msg);
        }

        session()->flash('success', 'Carga de inventario ' . $codigo . ' registrada correctamente. Stock actualizado.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'id' => $cargaId, 'codigo' => $codigo]);
        }
        return redirect()->route('inventario.cargas.index')->with('success', 'Carga de inventario registrada correctamente. Stock actualizado.');
    }

    public function show(int $id)
    {
        $carga = CargaInventario::with(['usuario', 'items'])->findOrFail($id);
        return response()->json(['ok' => true, 'carga' => $carga]);
    }

    public function anular(Request $request, int $id)
    {
        $carga = CargaInventario::with('items')->findOrFail($id);
        if ($carga->estado === 'anulada') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'La carga ya fue anulada.'], 422);
            }
            return back()->with('error', 'La carga ya fue anulada.');
        }

        DB::transaction(function () use ($carga) {
            foreach ($carga->items as $item) {
                if (!$item->producto_id) continue;
                $producto = Producto::find($item->producto_id);
                if (!$producto) continue;
                $descontar = min((int) $producto->stock, (int) $item->cantidad);
                if ($descontar > 0) {
                    $producto->decrement('stock', $descontar);
                }

                // Revertir lote creado por esta carga (si aplica)
                if ($item->lote || $item->vencimiento) {
                    $numeroLote = $item->lote ?: ('LOT-' . $carga->id . '-' . $item->producto_id);
                    $lote = Lote::where('producto_id', $item->producto_id)
                        ->where('numero_lote', $numeroLote)
                        ->where('cantidad_inicial', (int) $item->cantidad)
                        ->orderByDesc('id')
                        ->first();
                    if ($lote) {
                        $nuevoActual = max(0, (int) $lote->cantidad_actual - (int) $item->cantidad);
                        $lote->cantidad_actual = $nuevoActual;
                        $lote->save();
                    }
                }
            }
            $carga->update(['estado' => 'anulada']);
        });

        session()->flash('success', 'Carga ' . $carga->codigo . ' anulada correctamente. Stock actualizado.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'estado' => 'anulada']);
        }
        return redirect()->route('inventario.cargas.index')->with('success', 'Carga ' . $carga->codigo . ' anulada correctamente. Stock actualizado.');
    }

    private function sucursales(): array
    {
        $lista = CargaInventario::whereNotNull('sucursal')->where('sucursal', '<>', '')
            ->distinct()->orderBy('sucursal')->pluck('sucursal')->all();

        foreach (['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'] as $d) {
            if (!in_array($d, $lista, true)) $lista[] = $d;
        }
        return $lista;
    }
}
