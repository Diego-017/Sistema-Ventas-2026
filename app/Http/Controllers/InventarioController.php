<?php

namespace App\Http\Controllers;

use App\Models\{Producto, Categoria, Proveedor, Usuario, Lote, Traslado, TrasladoItem, AuditoriaActividad, PrecioHistorial, Configuracion};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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

    // ── Detalle de stock de un producto (modal en Consultar Stock) ──
    public function stockDetalle(int $id)
    {
        $producto = Producto::with(['categoria', 'subcategoria', 'proveedor'])->findOrFail($id);

        $lotes = Lote::where('producto_id', $producto->id)
            ->orderByRaw('CASE WHEN cantidad_actual > 0 THEN 0 ELSE 1 END')
            ->orderByRaw('fecha_vencimiento IS NULL')
            ->orderBy('fecha_vencimiento')
            ->orderBy('id')
            ->get();

        $bodegas = $lotes
            ->groupBy(fn ($l) => trim((string) ($l->bodega ?: '')) ?: 'Sin bodega')
            ->map(fn ($grupo, $bodega) => [
                'bodega'     => $bodega,
                'lotes'      => $grupo->count(),
                'existencia' => round((float) $grupo->sum('cantidad_actual'), 2),
            ])
            ->sortByDesc('existencia')
            ->values();

        return response()->json([
            'id'            => $producto->id,
            'nombre'        => $producto->nombre,
            'sku'           => $producto->sku,
            'codigo_barras' => $producto->codigo_barras ?: $producto->codigo_barras2,
            'categoria'     => $producto->categoria->nombre ?? null,
            'subcategoria'  => $producto->subcategoria->nombre ?? null,
            'proveedor'     => $producto->proveedor->nombre ?? null,
            'unidad'        => $producto->unidad ?: 'unidad',
            'exento'        => (bool) $producto->exento,
            'activo'        => (bool) $producto->activo,
            'stock'         => (float) $producto->stock,
            'stock_minimo'  => (float) $producto->stock_minimo,
            'precio_compra' => (float) $producto->precio_compra,
            'precio_venta'  => (float) $producto->precio_venta,
            'precio_mayoreo'=> (float) $producto->precio_mayoreo,
            'total_lotes'   => round((float) $lotes->sum('cantidad_actual'), 2),
            'bodegas'       => $bodegas,
            'lotes'         => $lotes->map(fn ($l) => [
                'numero'      => $l->numero_lote,
                'bodega'      => trim((string) ($l->bodega ?: '')) ?: 'Sin bodega',
                'inicial'     => (float) $l->cantidad_inicial,
                'existencia'  => (float) $l->cantidad_actual,
                'costo'       => (float) $l->costo_unitario,
                'vence'       => $l->fecha_vencimiento ? \Carbon\Carbon::parse($l->fecha_vencimiento)->format('d/m/Y') : null,
                'promocion'   => (bool) $l->promocion_activa,
            ])->values(),
        ]);
    }

    public function stockPdf(Request $request)
    {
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
                $query->orderBy(Categoria::select('nombre')->whereColumn('categorias.id', 'productos.categoria_id'), $dir);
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
            default:
                $query->orderBy('nombre', $dir);
        }

        $productos = $query->get();
        $config    = Configuracion::all_config();

        return PdfRenderer::fromView('inventario.stock_pdf', compact('productos', 'config'), [
            'filename' => 'stock-inventario.pdf',
        ]);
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

    public function stockLotePdf(Request $request)
    {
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
                $query->orderBy(Producto::select('nombre')->whereColumn('productos.id', 'lotes.producto_id'), $dir);
                break;
            case 'categoria':
                $query->orderByRaw("(SELECT c.nombre FROM categorias c INNER JOIN productos p ON p.categoria_id = c.id WHERE p.id = lotes.producto_id LIMIT 1) {$dir}");
                break;
            case 'costo':
                $query->orderBy('lotes.costo_unitario', $dir);
                break;
            case 'unidad':
                $query->orderBy(Producto::select('unidad')->whereColumn('productos.id', 'lotes.producto_id'), $dir);
                break;
            case 'existencia':
                $query->orderBy('lotes.cantidad_actual', $dir);
                break;
            default:
                $query->orderBy('lotes.id', $dir);
        }

        $lotes  = $query->get();
        $config = Configuracion::all_config();

        return PdfRenderer::fromView('inventario.stock_lote_pdf', compact('lotes', 'config'), [
            'filename' => 'stock-por-lote.pdf',
        ]);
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
    public function margenes(Request $request)
    {
        $this->requireAdmin();

        $filtros = $this->filtrosMargenes($request);
        [$filas, $resumen] = $this->datosMargenes($filtros);

        $page    = max(1, (int) $request->input('page', 1));
        $perPage = 25;

        $productos = new LengthAwarePaginator(
            array_slice($filas, ($page - 1) * $perPage, $perPage),
            count($filas),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $categorias = Categoria::orderBy('nombre')->get();
        $ivaPorc    = round($this->tasaIva() * 100, 2);

        return view('inventario.margenes', compact(
            'productos', 'resumen', 'categorias', 'filtros', 'ivaPorc'
        ));
    }

    /** Guardar el PVP editado directamente en una fila. */
    public function margenesActualizarPrecio(Request $request, int $id)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'precio_venta' => 'required|numeric|min:0|max:999999.99',
        ]);

        $producto = Producto::findOrFail($id);
        $anterior = round((float) $producto->precio_venta, 2);
        $nuevo    = round((float) $data['precio_venta'], 2);

        if (abs($anterior - $nuevo) < 0.001) {
            return back()->with('success', 'El precio de venta no cambió.');
        }

        DB::transaction(function () use ($producto, $anterior, $nuevo) {
            PrecioHistorial::create([
                'producto_id'            => $producto->id,
                'usuario_id'             => $this->userId(),
                'precio_compra_anterior' => $producto->precio_compra,
                'precio_compra_nuevo'    => $producto->precio_compra,
                'precio_venta_anterior'  => $anterior,
                'precio_venta_nuevo'     => $nuevo,
                'motivo'                 => 'Ajuste desde Tabla de Márgenes',
            ]);

            $producto->update(['precio_venta' => $nuevo]);
        });

        AuditoriaActividad::registrar(
            'Productos',
            'Precio de venta actualizado',
            $producto->nombre . ': $' . number_format($anterior, 2) . ' → $' . number_format($nuevo, 2)
        );

        return back()->with('success', 'Precio de venta de ' . $producto->nombre . ' actualizado a $' . number_format($nuevo, 2) . '.');
    }

    /** Aplicar el precio sugerido a los productos seleccionados. */
    public function margenesFijarSugeridos(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:productos,id',
            'meta'  => 'required|integer|in:15,20,25,30',
        ]);

        $tasa     = $this->tasaIva();
        $meta     = (int) $data['meta'];
        $neto     = $request->has('iva') ? $request->boolean('iva') : true;
        $productos = Producto::whereIn('id', $data['ids'])->get();

        $actualizados = 0;
        $omitidos     = 0;

        DB::transaction(function () use ($productos, $meta, $tasa, $neto, &$actualizados, &$omitidos) {
            foreach ($productos as $producto) {
                $costo = (float) $producto->precio_compra;
                if ($costo <= 0) continue;

                $factor   = ((int) $producto->exento === 1) ? 1.0 : (1 + $tasa);
                $anterior = round((float) $producto->precio_venta, 2);

                // Venta considerada según el modo activo (neta sin IVA / bruta con IVA)
                $venta     = $neto ? ($factor > 0 ? $anterior / $factor : 0) : $anterior;
                $margenPct = $venta > 0 ? (($venta - $costo) / $venta) * 100 : 0;

                if ($margenPct >= $meta) { $omitidos++; continue; } // Ya cumple la meta

                $nuevo = $neto
                    ? round(($costo / (1 - ($meta / 100))) * $factor, 2)
                    : round($costo / (1 - ($meta / 100)), 2);

                if (abs($anterior - $nuevo) < 0.001) { $omitidos++; continue; }

                PrecioHistorial::create([
                    'producto_id'            => $producto->id,
                    'usuario_id'             => $this->userId(),
                    'precio_compra_anterior' => $producto->precio_compra,
                    'precio_compra_nuevo'    => $producto->precio_compra,
                    'precio_venta_anterior'  => $anterior,
                    'precio_venta_nuevo'     => $nuevo,
                    'motivo'                 => 'Precio sugerido (meta ' . $meta . '%) desde Tabla de Márgenes',
                ]);

                $producto->update(['precio_venta' => $nuevo]);
                $actualizados++;
            }
        });

        if ($actualizados === 0) {
            return back()->with('success', 'Los productos seleccionados ya cumplen la meta del ' . $meta . '%. No se modificó ningún precio.');
        }

        AuditoriaActividad::registrar(
            'Productos',
            'Precios sugeridos aplicados',
            $actualizados . ' producto(s) ajustados a la meta de margen del ' . $meta . '%'
        );

        $mensaje = 'Se fijó el precio sugerido en ' . $actualizados . ' producto(s).';
        if ($omitidos > 0) {
            $mensaje .= ' ' . $omitidos . ' ya cumplían la meta y se mantuvieron sin cambios.';
        }

        return back()->with('success', $mensaje);
    }

    public function margenesCsv(Request $request)
    {
        $this->requireAdmin();

        $filtros = $this->filtrosMargenes($request);
        [$filas] = $this->datosMargenes($filtros);

        $archivo = 'margenes_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($filas, $filtros) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'SKU', 'Producto', 'Categoría', 'Impuesto', 'Stock', 'Compra',
                'PVP', 'Venta Neta', 'Margen $', 'Margen %', 'Markup %',
                'Utilidad Stock', 'Estado',
            ]);

            $etiquetas = [
                'sin_precio' => 'SIN PRECIO / PÉRDIDA',
                'bajo_meta'  => 'MARGEN BAJO',
                'rentable'   => 'RENTABLE',
            ];

            foreach ($filas as $f) {
                $p = $f['producto'];
                fputcsv($out, [
                    $p->sku ?? '',
                    $p->nombre,
                    $p->categoria->nombre ?? '',
                    ((int) $p->exento === 1) ? 'Exento' : 'Gravado ' . rtrim(rtrim(number_format($f['iva_porc'], 2, '.', ''), '0'), '.') . '%',
                    (int) $p->stock,
                    number_format($f['costo'], 2, '.', ''),
                    number_format($f['pvp'], 2, '.', ''),
                    number_format($f['venta_neta'], 2, '.', ''),
                    number_format($f['margen'], 2, '.', ''),
                    number_format($f['margen_pct'], 1, '.', ''),
                    number_format($f['markup'], 1, '.', ''),
                    number_format($f['utilidad'], 2, '.', ''),
                    $etiquetas[$f['estado']] ?? '',
                ]);
            }

            fclose($out);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function margenesPdf(Request $request)
    {
        $this->requireAdmin();

        $filtros = $this->filtrosMargenes($request);
        [$filas, $resumen] = $this->datosMargenes($filtros);
        $ivaPorc = round($this->tasaIva() * 100, 2);
        $config  = Configuracion::all_config();

        return PdfRenderer::fromView('inventario.margenes_pdf', compact('filas', 'resumen', 'filtros', 'ivaPorc', 'config'), [
            'filename' => 'margenes-rentabilidad.pdf',
        ]);
    }

    /** Parámetros de la Tabla de Márgenes. */
    private function filtrosMargenes(Request $request): array
    {
        $meta = (int) $request->input('meta', 25);
        if (!in_array($meta, [15, 20, 25, 30], true)) $meta = 25;

        $estado = (string) $request->input('estado', 'todos');
        if (!in_array($estado, ['todos', 'sin_precio', 'bajo_meta', 'rentables'], true)) $estado = 'todos';

        $orden = (string) $request->input('orden', 'menor_margen');
        if (!in_array($orden, ['menor_margen', 'mayor_margen', 'mayor_utilidad', 'nombre', 'stock'], true)) {
            $orden = 'menor_margen';
        }

        return [
            'q'           => trim((string) $request->input('q', '')),
            'categoriaId' => $request->filled('categoria_id') ? (int) $request->input('categoria_id') : null,
            'meta'        => $meta,
            'estado'      => $estado,
            'orden'       => $orden,
            'neto'        => $request->has('iva') ? $request->boolean('iva') : true,
        ];
    }

    /** Calcula márgenes, utilidades y estado de cada producto. */
    private function datosMargenes(array $filtros): array
    {
        $tasa = $this->tasaIva();

        $productos = Producto::activo()
            ->with(['categoria'])
            ->when($filtros['q'] !== '', fn ($q) => $q->search($filtros['q']))
            ->when($filtros['categoriaId'], fn ($q) => $q->where('categoria_id', $filtros['categoriaId']))
            ->orderBy('nombre')
            ->get();

        $filas = [];

        foreach ($productos as $p) {
            $costo   = (float) $p->precio_compra;
            $pvp     = (float) $p->precio_venta;
            $stock   = (int) $p->stock;
            $exento  = (int) $p->exento === 1;
            $factor  = $exento ? 1.0 : (1 + $tasa);
            $porc    = $exento ? 0.0 : round($tasa * 100, 2);

            $ventaNeta = $filtros['neto'] ? ($factor > 0 ? $pvp / $factor : 0) : $pvp;
            $margen    = $ventaNeta - $costo;
            $margenPct = $ventaNeta > 0 ? ($margen / $ventaNeta) * 100 : 0;
            $markup    = $costo > 0 ? ($margen / $costo) * 100 : 0;
            $utilidad  = $margen * $stock;
            $capital   = $costo * $stock;

            $sugerido = $costo > 0
                ? ($filtros['neto']
                    ? round(($costo / (1 - ($filtros['meta'] / 100))) * $factor, 2)
                    : round($costo / (1 - ($filtros['meta'] / 100)), 2))
                : 0.0;

            $estado = ($pvp <= 0 || $margen <= 0)
                ? 'sin_precio'
                : ($margenPct < $filtros['meta'] ? 'bajo_meta' : 'rentable');

            $filas[] = [
                'producto'   => $p,
                'costo'      => $costo,
                'pvp'        => $pvp,
                'venta_neta' => $ventaNeta,
                'margen'     => $margen,
                'margen_pct' => $margenPct,
                'markup'     => $markup,
                'utilidad'   => $utilidad,
                'capital'    => $capital,
                'sugerido'   => $sugerido,
                'estado'     => $estado,
                'exento'     => $exento,
                'iva_porc'   => $porc,
            ];
        }

        $capitalTotal  = array_sum(array_column($filas, 'capital'));
        $utilidadTotal = array_sum(array_column($filas, 'utilidad'));
        $base          = $capitalTotal + $utilidadTotal;

        $resumen = [
            'total'       => count($filas),
            'ponderado'   => $base > 0 ? ($utilidadTotal / $base) * 100 : 0,
            'capital'     => $capitalTotal,
            'utilidad'    => $utilidadTotal,
            'sinPrecio'   => count(array_filter($filas, fn ($f) => $f['estado'] === 'sin_precio')),
            'bajoMeta'    => count(array_filter($filas, fn ($f) => $f['estado'] === 'bajo_meta')),
            'rentables'   => count(array_filter($filas, fn ($f) => $f['estado'] === 'rentable')),
            'meta'        => $filtros['meta'],
            'neto'        => $filtros['neto'],
        ];
        $resumen['requierenAjuste'] = $resumen['sinPrecio'] + $resumen['bajoMeta'];

        $visibles = $filtros['estado'] === 'todos'
            ? $filas
            : array_values(array_filter($filas, fn ($f) => $f['estado'] === $filtros['estado']));

        $orden = $filtros['orden'];
        usort($visibles, function ($a, $b) use ($orden) {
            $cmp = match ($orden) {
                'mayor_margen'   => $b['margen_pct'] <=> $a['margen_pct'],
                'mayor_utilidad' => $b['utilidad']   <=> $a['utilidad'],
                'stock'          => $b['producto']->stock <=> $a['producto']->stock,
                'nombre'         => strcasecmp($a['producto']->nombre, $b['producto']->nombre),
                default          => $a['margen_pct'] <=> $b['margen_pct'],
            };
            return $cmp !== 0 ? $cmp : strcasecmp($a['producto']->nombre, $b['producto']->nombre);
        });

        return [$visibles, $resumen];
    }

    /** Tasa de IVA configurada (13% por defecto). */
    private function tasaIva(): float
    {
        $iva = Configuracion::get('iva');
        $iva = ($iva === null) ? 13.0 : (float) $iva;

        return $iva > 1 ? $iva / 100 : $iva;
    }

    // ── Control de Vencimientos ──────────────────────────────
    public function vencimientos(Request $request)
    {
        [$query, $filtros] = $this->consultaVencimientos($request);

        $lotes      = $query->paginate($filtros['perPage'])->withQueryString();
        $resumen    = $this->resumenVencimientos($filtros['dias']);
        $categorias = Categoria::orderBy('nombre')->get();

        $bodegas = Lote::query()
            ->whereNotNull('bodega')
            ->where('bodega', '<>', '')
            ->distinct()
            ->orderBy('bodega')
            ->pluck('bodega');
        if ($bodegas->isEmpty()) $bodegas = collect(['Bodega Principal']);

        return view('inventario.vencimientos', compact(
            'lotes', 'resumen', 'categorias', 'bodegas', 'filtros'
        ));
    }

    // ── Registrar / corregir la fecha de caducidad de un lote ─
    public function vencimientoFecha(Request $request, int $id)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'fecha_vencimiento' => 'required|date',
        ]);

        $lote = Lote::with('producto')->findOrFail($id);
        $antes = $lote->fecha_vencimiento ? $lote->fecha_vencimiento->format('d/m/Y') : 'sin fecha';

        $lote->update(['fecha_vencimiento' => $data['fecha_vencimiento']]);

        AuditoriaActividad::registrar(
            'Inventario',
            'Fecha de vencimiento actualizada',
            'Lote ' . $lote->numero_lote . ' (' . ($lote->producto->nombre ?? 'Producto') . '): '
                . $antes . ' → ' . $lote->fecha_vencimiento->format('d/m/Y')
        );

        return back()->with('success', 'Fecha de vencimiento actualizada correctamente.');
    }

    // ── Promoción para dar salida a un lote ──────────────────
    public function vencimientoPromocion(Request $request, int $id)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'descuento'       => 'required|numeric|min:1|max:90',
            'promocion_hasta' => 'required|date|after_or_equal:today',
        ]);

        $lote = Lote::with('producto')->findOrFail($id);

        $lote->update([
            'promocion_activa'    => true,
            'promocion_descuento' => $data['descuento'],
            'promocion_hasta'     => $data['promocion_hasta'],
        ]);

        AuditoriaActividad::registrar(
            'Inventario',
            'Promoción de lote',
            'Lote ' . $lote->numero_lote . ' (' . ($lote->producto->nombre ?? 'Producto') . '): '
                . rtrim(rtrim(number_format((float) $data['descuento'], 2, '.', ''), '0'), '.')
                . '% de descuento hasta ' . \Carbon\Carbon::parse($data['promocion_hasta'])->format('d/m/Y')
        );

        return back()->with('success', 'Promoción aplicada al lote ' . $lote->numero_lote . '.');
    }

    // ── Quitar la promoción del lote ─────────────────────────
    public function vencimientoQuitarPromocion(int $id)
    {
        $this->requireAdmin();

        $lote = Lote::findOrFail($id);
        $lote->update([
            'promocion_activa'    => false,
            'promocion_descuento' => null,
            'promocion_hasta'     => null,
        ]);

        AuditoriaActividad::registrar(
            'Inventario',
            'Promoción retirada',
            'Lote ' . $lote->numero_lote . ' vuelve a su precio normal'
        );

        return back()->with('success', 'Promoción retirada del lote ' . $lote->numero_lote . '.');
    }

    // ── Retirar del inventario un lote vencido ───────────────
    public function vencimientoRetirar(int $id)
    {
        $this->requireAdmin();

        $lote = Lote::with('producto')->findOrFail($id);
        $cantidad = (int) $lote->cantidad_actual;

        if ($cantidad <= 0) {
            return back()->with('error', 'El lote ya no tiene existencias por retirar.');
        }

        DB::transaction(function () use ($lote, $cantidad) {
            if ($lote->producto) {
                $nuevoStock = max(0, (int) $lote->producto->stock - $cantidad);
                $lote->producto->update(['stock' => $nuevoStock]);
            }

            $lote->update([
                'cantidad_actual'  => 0,
                'promocion_activa' => false,
                'retirado_at'      => now(),
            ]);
        });

        AuditoriaActividad::registrar(
            'Inventario',
            'Lote retirado',
            'Lote ' . $lote->numero_lote . ' (' . ($lote->producto->nombre ?? 'Producto') . '): '
                . $cantidad . ' unidades retiradas del inventario',
            round($cantidad * (float) $lote->costo_unitario, 2)
        );

        return back()->with('success', 'Lote ' . $lote->numero_lote . ' retirado: ' . $cantidad . ' unidades descontadas del stock.');
    }

    // ── Exportar el control de vencimientos ──────────────────
    public function vencimientosCsv(Request $request)
    {
        [$query] = $this->consultaVencimientos($request);
        $lotes = $query->get();

        $archivo = 'vencimientos_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($lotes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Lote', 'Producto', 'SKU', 'Categoría', 'Bodega', 'Existencias',
                'Costo Unitario', 'Valor Lote', 'Vence', 'Días Restantes',
                'Estado', 'Promoción',
            ]);

            foreach ($lotes as $l) {
                $estado = [
                    'vencido'    => 'VENCIDO',
                    'por_vencer' => 'POR VENCER',
                    'vigente'    => 'VIGENTE',
                    'sin_fecha'  => 'SIN FECHA',
                    'retirado'   => 'RETIRADO',
                ][$l->estado_vencimiento] ?? '—';

                fputcsv($out, [
                    $l->numero_lote,
                    $l->producto->nombre ?? 'N/A',
                    $l->producto->sku ?? '',
                    $l->producto->categoria->nombre ?? '',
                    $l->bodega ?? '',
                    $l->cantidad_actual,
                    number_format((float) $l->costo_unitario, 2, '.', ''),
                    number_format($l->valor_lote, 2, '.', ''),
                    $l->fecha_vencimiento ? $l->fecha_vencimiento->format('d/m/Y') : 'Sin fecha',
                    $l->dias_restantes ?? '',
                    $estado,
                    $l->promocion_activa
                        ? rtrim(rtrim(number_format((float) $l->promocion_descuento, 2, '.', ''), '0'), '.') . '% hasta ' . ($l->promocion_hasta ? $l->promocion_hasta->format('d/m/Y') : '')
                        : 'No',
                ]);
            }

            fclose($out);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function vencimientosPdf(Request $request)
    {
        [$query] = $this->consultaVencimientos($request);
        $lotes   = $query->get();
        $resumen = $this->resumenVencimientos((int) $request->input('dias', 30));
        $config = \App\Models\Configuracion::all_config();

        return PdfRenderer::fromView('inventario.vencimientos_pdf', compact('lotes', 'resumen', 'config'), [
            'filename' => 'vencimientos.pdf',
        ]);
    }

    /** Parámetros normalizados de los filtros de vencimientos. */
    private function parametrosVencimientos(Request $request): array
    {
        $dias = (int) $request->input('dias', 30);
        if (!in_array($dias, [7, 15, 30, 60, 90], true)) $dias = 30;

        $estado = (string) $request->input('estado', 'todos');
        if (!in_array($estado, ['todos', 'vencidos', 'por_vencer', 'vigentes', 'sin_fecha', 'retirados'], true)) {
            $estado = 'todos';
        }

        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        return [
            'q'           => trim((string) $request->input('q', '')),
            'categoriaId' => $request->filled('categoria_id') ? (int) $request->input('categoria_id') : null,
            'bodega'      => trim((string) $request->input('bodega', '')),
            'estado'      => $estado,
            'dias'        => $dias,
            'perPage'     => $perPage,
        ];
    }

    /** Consulta de lotes con los filtros de la pantalla. */
    private function consultaVencimientos(Request $request): array
    {
        $f    = $this->parametrosVencimientos($request);
        $hoy  = today();
        $limite = $hoy->copy()->addDays($f['dias']);

        $query = Lote::query()->with(['producto.categoria'])->select('lotes.*');

        if ($f['estado'] === 'retirados') {
            $query->whereNotNull('lotes.retirado_at');
        } else {
            $query->where('lotes.cantidad_actual', '>', 0);
        }

        switch ($f['estado']) {
            case 'vencidos':
                $query->whereDate('lotes.fecha_vencimiento', '<', $hoy);
                break;
            case 'por_vencer':
                $query->whereDate('lotes.fecha_vencimiento', '>=', $hoy)
                      ->whereDate('lotes.fecha_vencimiento', '<=', $limite);
                break;
            case 'vigentes':
                $query->whereDate('lotes.fecha_vencimiento', '>', $limite);
                break;
            case 'sin_fecha':
                $query->whereNull('lotes.fecha_vencimiento');
                break;
        }

        if ($f['q'] !== '') {
            $q = $f['q'];
            $query->where(function ($w) use ($q) {
                $w->where('lotes.numero_lote', 'like', "%{$q}%")
                  ->orWhereHas('producto', function ($p) use ($q) {
                      $p->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                  });
            });
        }

        if ($f['categoriaId']) {
            $query->whereHas('producto', fn ($p) => $p->where('categoria_id', $f['categoriaId']));
        }

        if ($f['bodega'] !== '') {
            $query->where('lotes.bodega', $f['bodega']);
        }

        $query->orderByRaw('lotes.fecha_vencimiento IS NULL')
              ->orderBy('lotes.fecha_vencimiento')
              ->orderBy('lotes.id');

        return [$query, $f];
    }

    /** Indicadores del encabezado. */
    private function resumenVencimientos(int $dias): array
    {
        $hoy    = today();
        $limite = $hoy->copy()->addDays($dias);

        $activos = fn () => Lote::query()->where('lotes.cantidad_actual', '>', 0);

        $vencidos  = $activos()->whereDate('lotes.fecha_vencimiento', '<', $hoy)->count();
        $porVencer = $activos()->whereDate('lotes.fecha_vencimiento', '>=', $hoy)
            ->whereDate('lotes.fecha_vencimiento', '<=', $limite)->count();
        $vigentes  = $activos()->whereDate('lotes.fecha_vencimiento', '>', $limite)->count();
        $sinFecha  = $activos()->whereNull('lotes.fecha_vencimiento')->count();
        $retirados = Lote::whereNotNull('lotes.retirado_at')->count();

        $unidadesVencidas = (int) $activos()
            ->whereDate('lotes.fecha_vencimiento', '<', $hoy)
            ->sum('lotes.cantidad_actual');

        $valorRiesgo = (float) $activos()
            ->where(function ($w) use ($hoy, $limite) {
                $w->whereDate('lotes.fecha_vencimiento', '<', $hoy)
                  ->orWhere(function ($q) use ($hoy, $limite) {
                      $q->whereDate('lotes.fecha_vencimiento', '>=', $hoy)
                        ->whereDate('lotes.fecha_vencimiento', '<=', $limite);
                  });
            })
            ->selectRaw('COALESCE(SUM(lotes.cantidad_actual * lotes.costo_unitario), 0) as total')
            ->value('total');

        return [
            'vencidos'         => $vencidos,
            'porVencer'        => $porVencer,
            'vigentes'         => $vigentes,
            'sinFecha'         => $sinFecha,
            'retirados'        => $retirados,
            'total'            => $vencidos + $porVencer + $vigentes + $sinFecha,
            'unidadesVencidas' => $unidadesVencidas,
            'valorRiesgo'      => $valorRiesgo,
            'dias'             => $dias,
        ];
    }

    // ── Traslados / Ajustes de Inventario ───────────────────
    
    public function trasladoPdf(int $id, Request $request)
    {
        $traslado = Traslado::with(['usuario', 'items.producto'])->findOrFail($id);
        $config = \App\Models\Configuracion::all_config();

        // Vista previa incrustada en el modal (iframe): se mantiene el HTML.
        if ($request->boolean('embed')) {
            return view('inventario.traslado_pdf', compact('traslado', 'config'));
        }

        return PdfRenderer::fromView('inventario.traslado_pdf', compact('traslado', 'config'), [
            'filename' => 'traslado-' . $traslado->id . '.pdf',
        ]);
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
