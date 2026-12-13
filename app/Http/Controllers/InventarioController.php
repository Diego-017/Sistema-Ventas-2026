<?php

namespace App\Http\Controllers;

use App\Models\{Producto, Categoria, Proveedor, Usuario, Lote, Traslado, TrasladoItem, AuditoriaActividad};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    // ── Consultar Stock ──────────────────────────────────────
    public function stock(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = (string) $request->input('sort', 'nombre');
        $dir  = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Producto::activo()
            ->with(['categoria', 'proveedor'])
            ->select('productos.*');

        if ($request->filled('q')) {
            $query->search($request->input('q'));
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->input('categoria_id'));
        }

        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->input('proveedor_id'));
        }

        switch ($sort) {
            case 'categoria':
                $query->orderBy(
                    Categoria::select('nombre')->whereColumn('categorias.id', 'productos.categoria_id'),
                    $dir
                );
                break;
            case 'costo':
                $query->orderBy('precio_compra', $dir);
                break;
            case 'unidad':
                $query->orderBy('unidad', $dir);
                break;
            case 'existencia':
                $query->orderBy('stock', $dir);
                break;
            case 'id':
                $query->orderBy('id', $dir);
                break;
            case 'nombre':
            default:
                $sort = 'nombre';
                $query->orderBy('nombre', $dir);
        }

        $productos = $query->paginate($perPage)->withQueryString();

        $categorias  = Categoria::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();

        $sucursales = DB::table('sucursales')
            ->orderBy('nombre')
            ->pluck('nombre')
            ->merge(['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'])
            ->unique()
            ->values();

        return view('inventario.stock', compact(
            'productos', 'categorias', 'proveedores', 'sucursales', 'perPage', 'sort', 'dir'
        ));
    }

    // ── Consulta de Stock por Lote ───────────────────────────
    public function stockLote(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = (string) $request->input('sort', 'id');
        $dir  = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Lote::with(['producto.categoria', 'producto.subcategoria'])
            ->where('cantidad_actual', '>', 0)
            ->select('lotes.*');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('lotes.numero_lote', 'like', "%{$q}%")
                  ->orWhereHas('producto', function ($p) use ($q) {
                      $p->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%")
                        ->orWhere('codigo_barras', 'like', "%{$q}%")
                        ->orWhere('codigo_barras2', 'like', "%{$q}%");
                  });
            });
        }

        if ($request->filled('categoria_id')) {
            $cat = $request->input('categoria_id');
            $query->whereHas('producto', fn ($p) => $p->where('categoria_id', $cat));
        }

        if ($request->filled('subcategoria_id')) {
            $sub = $request->input('subcategoria_id');
            $query->whereHas('producto', fn ($p) => $p->where('subcategoria_id', $sub));
        }

        switch ($sort) {
            case 'nombre':
                $query->orderBy(
                    Producto::select('nombre')->whereColumn('productos.id', 'lotes.producto_id'),
                    $dir
                );
                break;
            case 'categoria':
                $query->orderByRaw(
                    "(SELECT c.nombre FROM categorias c " .
                    "INNER JOIN productos p ON p.categoria_id = c.id " .
                    "WHERE p.id = lotes.producto_id LIMIT 1) {$dir}"
                );
                break;
            case 'costo':
                $query->orderBy('lotes.costo_unitario', $dir);
                break;
            case 'unidad':
                $query->orderBy(
                    Producto::select('unidad')->whereColumn('productos.id', 'lotes.producto_id'),
                    $dir
                );
                break;
            case 'existencia':
                $query->orderBy('lotes.cantidad_actual', $dir);
                break;
            case 'id':
            default:
                $sort = 'id';
                $query->orderBy('lotes.id', $dir);
        }

        $lotes = $query->paginate($perPage)->withQueryString();

        $categorias    = Categoria::orderBy('nombre')->get();
        $subcategorias = \App\Models\Subcategoria::orderBy('nombre')->get();

        $sucursales = DB::table('sucursales')
            ->orderBy('nombre')
            ->pluck('nombre')
            ->merge(['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'])
            ->unique()
            ->values();

        return view('inventario.stock_lote', compact(
            'lotes', 'categorias', 'subcategorias', 'sucursales', 'perPage', 'sort', 'dir'
        ));
    }

    // ── Modificar existencia / costo de un lote ──────────────
    public function updateLote(Request $request, int $id)
    {
        $request->validate([
            'cantidad_actual'   => 'required|integer|min:0',
            'costo_unitario'    => 'required|numeric|min:0',
            'fecha_vencimiento' => 'nullable|date',
        ]);

        $lote = Lote::with('producto')->findOrFail($id);

        $nueva    = (int) $request->input('cantidad_actual');
        $anterior = (int) $lote->cantidad_actual;
        $delta    = $nueva - $anterior;

        if ($lote->producto && ((int) $lote->producto->stock + $delta) < 0) {
            return back()->with('error', 'La existencia indicada supera el stock disponible del producto.');
        }

        DB::transaction(function () use ($lote, $request, $nueva, $delta) {
            $lote->update([
                'cantidad_actual'   => $nueva,
                'costo_unitario'    => $request->input('costo_unitario'),
                'fecha_vencimiento' => $request->input('fecha_vencimiento') ?: null,
            ]);

            if ($delta !== 0 && $lote->producto) {
                Producto::where('id', $lote->producto_id)
                    ->update(['stock' => DB::raw('stock + (' . (int) $delta . ')')]);
            }
        });

        return back()->with('success', 'Lote actualizado correctamente.');
    }

    // ── Tabla de Márgenes (Rentabilidad) ─────────────────────
    public function margenes()
    {
        $this->requireAdmin();
        $productos = Producto::activo()
            ->with(['categoria'])
            ->orderBy('nombre')
            ->paginate(25);

        return view('inventario.margenes', compact('productos'));
    }

    // ── Control de Vencimientos ──────────────────────────────
    public function vencimientos()
    {
        $lotesVencidos = Lote::with(['producto.categoria'])
            ->where('cantidad_actual', '>', 0)
            ->whereDate('fecha_vencimiento', '<', today())
            ->get();

        $lotesProximos = Lote::with(['producto.categoria'])
            ->where('cantidad_actual', '>', 0)
            ->whereDate('fecha_vencimiento', '>=', today())
            ->whereDate('fecha_vencimiento', '<=', today()->addDays(30))
            ->get();

        $lotesVigentes = Lote::with(['producto.categoria'])
            ->where('cantidad_actual', '>', 0)
            ->whereDate('fecha_vencimiento', '>', today()->addDays(30))
            ->get();

        return view('inventario.vencimientos', compact('lotesVencidos', 'lotesProximos', 'lotesVigentes'));
    }

    // ── Traslados / Ajustes de Inventario ───────────────────
    
    public function trasladoPdf(int $id)
    {
        $traslado = Traslado::with(['usuario', 'items.producto'])->findOrFail($id);
        $config = \App\Models\Configuracion::pluck('valor','clave')->toArray();
        return view('inventario.traslado_pdf', compact('traslado', 'config'));
    }

    public function traslados(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = (string) $request->input('sort', 'id');
        $dir  = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Traslado::with(['usuario', 'items.producto'])->select('traslados.*');

        if ($request->filled('desde')) {
            $query->whereDate('traslados.created_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('traslados.created_at', '<=', $request->input('hasta'));
        }
        if ($request->filled('sucursal')) {
            $suc = $request->input('sucursal');
            $query->whereHas('usuario', fn ($u) => $u->where('sucursal', $suc));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($b) use ($q) {
                $b->where('traslados.concepto', 'like', "%{$q}%")
                  ->orWhere('traslados.notas', 'like', "%{$q}%")
                  ->orWhere('traslados.tipo', 'like', "%{$q}%")
                  ->orWhereHas('usuario', fn ($u) => $u->where('nombre', 'like', "%{$q}%"))
                  ->orWhereHas('items.producto', function ($p) use ($q) {
                      $p->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%")
                        ->orWhere('codigo_barras', 'like', "%{$q}%");
                  });

                if (ctype_digit($q)) {
                    $b->orWhere('traslados.id', (int) $q);
                }
            });
        }

        switch ($sort) {
            case 'created_at':
                $query->orderBy('traslados.created_at', $dir);
                break;
            case 'hora':
                $query->orderByRaw("TIME(traslados.created_at) {$dir}");
                break;
            case 'usuario':
                $query->orderBy(
                    Usuario::select('nombre')->whereColumn('usuarios.id', 'traslados.usuario_id'),
                    $dir
                );
                break;
            case 'concepto':
                $query->orderBy('traslados.concepto', $dir);
                break;
            case 'tipo':
                $query->orderBy('traslados.tipo', $dir);
                break;
            case 'total':
                $query->orderByRaw(
                    "(SELECT COALESCE(SUM(ABS(ti.cantidad_ajuste) * p.precio_compra), 0) " .
                    "FROM traslado_items ti INNER JOIN productos p ON p.id = ti.producto_id " .
                    "WHERE ti.traslado_id = traslados.id) {$dir}"
                );
                break;
            case 'id':
            default:
                $sort = 'id';
                $query->orderBy('traslados.id', $dir);
        }

        $traslados = $query->paginate($perPage)->withQueryString();

        $sucursales = Usuario::whereNotNull('sucursal')
            ->where('sucursal', '<>', '')
            ->distinct()
            ->orderBy('sucursal')
            ->pluck('sucursal')
            ->merge(['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'])
            ->unique()
            ->values();

        return view('inventario.traslados', compact('traslados', 'sucursales', 'perPage', 'sort', 'dir'));
    }

    public function storeTraslado(Request $request)
    {
        $request->validate([
            'concepto'            => 'required|string|max:200',
            'tipo'                => 'required|in:entrada,salida,ajuste',
            'items'               => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad'    => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $traslado = Traslado::create([
                'usuario_id' => $this->userId(),
                'concepto'   => $request->concepto,
                'tipo'       => $request->tipo,
                'notas'      => $request->notas,
            ]);

            foreach ($request->items as $item) {
                $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);
                $cantidadAntes = $producto->stock;

                if ($request->tipo === 'entrada') {
                    $nuevaCantidad = $cantidadAntes + $item['cantidad'];
                } elseif ($request->tipo === 'salida') {
                    $nuevaCantidad = max(0, $cantidadAntes - $item['cantidad']);
                } else { // ajuste
                    $nuevaCantidad = $item['cantidad'];
                }

                $ajuste = $nuevaCantidad - $cantidadAntes;

                TrasladoItem::create([
                    'traslado_id'      => $traslado->id,
                    'producto_id'      => $producto->id,
                    'cantidad_antes'   => $cantidadAntes,
                    'cantidad_ajuste'  => $ajuste,
                    'cantidad_despues' => $nuevaCantidad,
                    'notas'            => $item['notas'] ?? null,
                ]);

                $producto->update(['stock' => $nuevaCantidad]);
            }
        });

        AuditoriaActividad::registrar(
            'Inventario',
            'Ajuste/Traslado de Stock',
            "Concepto: {$request->concepto} | Tipo: {$request->tipo}"
        );

        return redirect()->route('inventario.traslados')
            ->with('success', 'Traslado/ajuste registrado correctamente.');
    }
}
