<?php
namespace App\Http\Controllers;

use App\Models\{Producto, Categoria, Subcategoria, Proveedor, PrecioHistorial};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 25;

        $sort = $request->input('sort', 'created_at');
        $dir  = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Producto::with(['categoria', 'subcategoria', 'proveedor']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('nombre', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%")
                  ->orWhere('codigo_barras', 'like', "%{$q}%")
                  ->orWhere('codigo_barras2', 'like', "%{$q}%");
            });
        }

        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->input('proveedor_id'));
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->input('categoria_id'));
        }

        if ($request->filled('subcategoria_id')) {
            $query->where('subcategoria_id', $request->input('subcategoria_id'));
        }

        if ($request->input('estado') === 'activo') {
            $query->where('activo', 1);
        } elseif ($request->input('estado') === 'inactivo') {
            $query->where('activo', 0);
        }

        switch ($sort) {
            case 'sku':
                $query->orderBy('sku', $dir);
                break;
            case 'nombre':
                $query->orderBy('nombre', $dir);
                break;
            case 'proveedor':
                $query->orderBy(
                    Proveedor::select('nombre')->whereColumn('proveedores.id', 'productos.proveedor_id'),
                    $dir
                );
                break;
            case 'precio_venta':
                $query->orderBy('precio_venta', $dir);
                break;
            case 'precio_con_iva':
                $query->orderByRaw("(precio_venta * IF(exento = 1, 1, 1.13)) {$dir}");
                break;
            case 'activo':
                $query->orderBy('activo', $dir);
                break;
            case 'created_at':
            default:
                $sort = 'created_at';
                $query->orderBy('created_at', $dir);
        }

        $productos   = $query->paginate($perPage)->withQueryString();
        $proveedores = Proveedor::orderBy('nombre')->get();
        $categorias  = Categoria::orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'proveedores', 'categorias', 'perPage', 'sort', 'dir'));
    }

    public function catalogo(Request $request)
    {
        $query = Producto::activo()->with(['categoria', 'subcategoria']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('nombre', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%")
                  ->orWhere('codigo_barras', 'like', "%{$q}%")
                  ->orWhere('codigo_barras2', 'like', "%{$q}%");
            });
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->input('categoria_id'));
        }

        switch ($request->input('estado')) {
            case 'agotado':
                $query->where('stock', '<=', 0);
                break;
            case 'bajo':
                $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'stock_minimo');
                break;
            case 'disponible':
                $query->whereColumn('stock', '>', 'stock_minimo');
                break;
        }

        switch ($request->input('orden')) {
            case 'nombre':
                $query->orderBy('nombre');
                break;
            case 'precio_asc':
                $query->orderBy('precio_venta');
                break;
            case 'precio_desc':
                $query->orderByDesc('precio_venta');
                break;
            case 'actualizado':
                $query->orderByDesc('updated_at');
                break;
            default:
                $query->orderByDesc('created_at');
        }

        $productos = $query->paginate(12)->withQueryString();

        $base = Producto::activo();
        $resumen = [
            'total'       => (clone $base)->count(),
            'disponibles' => (clone $base)->whereColumn('stock', '>', 'stock_minimo')->count(),
            'bajos'       => (clone $base)->where('stock', '>', 0)->whereColumn('stock', '<=', 'stock_minimo')->count(),
            'agotados'    => (clone $base)->where('stock', '<=', 0)->count(),
            'valor'       => (float) ((clone $base)->selectRaw('COALESCE(SUM(stock * precio_compra), 0) as v')->value('v') ?? 0),
        ];

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.catalogo', compact('productos', 'resumen', 'categorias'));
    }

    public function catalogoPdf(Request $request)
    {
        $query = Producto::activo()->with(['categoria', 'subcategoria']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($b) use ($q) {
                $b->where('nombre', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%")
                  ->orWhere('codigo_barras', 'like', "%{$q}%")
                  ->orWhere('codigo_barras2', 'like', "%{$q}%");
            });
        }
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->input('categoria_id'));
        }
        switch ($request->input('estado')) {
            case 'agotado':
                $query->where('stock', '<=', 0);
                break;
            case 'bajo':
                $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'stock_minimo');
                break;
            case 'disponible':
                $query->whereColumn('stock', '>', 'stock_minimo');
                break;
        }
        switch ($request->input('orden')) {
            case 'nombre':      $query->orderBy('nombre'); break;
            case 'precio_asc':  $query->orderBy('precio_venta'); break;
            case 'precio_desc': $query->orderByDesc('precio_venta'); break;
            case 'actualizado': $query->orderByDesc('updated_at'); break;
            default:            $query->orderByDesc('created_at');
        }

        $productos = $query->get();
        $config    = \App\Models\Configuracion::all_config();

        return PdfRenderer::fromView('productos.catalogo_pdf', compact('productos', 'config'), [
            'filename' => 'catalogo-productos.pdf',
        ]);
    }

    public function create()
    {
        // Permitido para admin y vendedor
        return view('productos.form', [
            'producto'       => null,
            'categorias'     => Categoria::orderBy('nombre')->get(),
            'subcategorias'  => Subcategoria::orderBy('nombre')->get(),
            'proveedores'    => Proveedor::orderBy('nombre')->get(),
            'otrosProductos' => Producto::activo()->orderBy('nombre')->get(['id','nombre']),
        ]);
    }

    public function store(Request $request)
    {
        // Permitido para admin y vendedor
        $data = $this->validatedData($request);
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos','public');
        }
        $producto = Producto::create($data);
        $this->syncExtras($request, $producto);
        if ($request->input('crear_otro') === '1') {
            return redirect()->route('productos.crear')->with('success', 'Producto creado correctamente. Puedes registrar otro.');
        }
        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(int $id)
    {
        // Permitido para admin y vendedor
        $producto = Producto::with(['categoria','subcategoria','proveedor','comboItems.componente','presentaciones'])->findOrFail($id);
        $subcategorias = $producto->categoria_id
            ? Subcategoria::where('categoria_id', $producto->categoria_id)->orderBy('nombre')->get()
            : collect();
        return view('productos.form', [
            'producto'       => $producto,
            'categorias'     => Categoria::orderBy('nombre')->get(),
            'subcategorias'  => $subcategorias,
            'proveedores'    => Proveedor::orderBy('nombre')->get(),
            'otrosProductos' => Producto::activo()->where('id','!=',$id)->orderBy('nombre')->get(['id','nombre']),
        ]);
    }

    public function update(Request $request, int $id)
    {
        // Permitido para admin y vendedor
        $producto = Producto::findOrFail($id);
        $data = $this->validatedData($request, $id);

        // Registrar historial si cambió el precio
        if ($producto->precio_compra != $data['precio_compra'] || $producto->precio_venta != $data['precio_venta']) {
            PrecioHistorial::create([
                'producto_id'            => $producto->id,
                'usuario_id'             => $this->userId(),
                'precio_compra_anterior' => $producto->precio_compra,
                'precio_compra_nuevo'    => $data['precio_compra'],
                'precio_venta_anterior'  => $producto->precio_venta,
                'precio_venta_nuevo'     => $data['precio_venta'],
                'motivo'                 => $request->input('motivo_cambio_precio'),
            ]);
        }

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos','public');
        }
        $producto->update($data);
        $this->syncExtras($request, $producto);
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        // Permitido para admin y vendedor
        Producto::findOrFail($id)->update(['activo' => 0]);
        return response()->json(['ok' => true]);
    }

    public function activar(int $id)
    {
        $this->requireAdmin();
        Producto::findOrFail($id)->update(['activo' => 1]);
        return response()->json(['ok' => true]);
    }

    public function search(Request $request)
    {
        $productos = Producto::activo()->search($request->get('q',''))->limit(15)->get([
            'id','nombre','sku','precio_venta','precio_mayoreo','precio_compra','stock','exento','proveedor_id'
        ]);
        $ultimosProv = Producto::ultimoProveedorPorProducto(
            $productos->whereNull('proveedor_id')->pluck('id')->all()
        );
        $productos->each(function ($p) use ($ultimosProv) {
            if (!$p->proveedor_id && isset($ultimosProv[$p->id])) {
                $p->proveedor_id = $ultimosProv[$p->id];
            }
            $p->append('precio_con_iva');
        });
        return response()->json($productos);
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $skuRule = 'nullable|string|max:50';
        if ($ignoreId) $skuRule .= '|unique:productos,sku,'.$ignoreId;

        return $request->validate([
            'sku'             => $skuRule,
            'codigo_barras'   => 'nullable|string|max:100',
            'codigo_barras2'  => 'nullable|string|max:100',
            'nombre'          => 'required|string|max:200',
            'descripcion'     => 'nullable|string',
            'categoria_id'    => 'nullable|exists:categorias,id',
            'subcategoria_id' => 'nullable|exists:subcategorias,id',
            'proveedor_id'    => 'nullable|exists:proveedores,id',
            'precio_compra'   => 'nullable|numeric|min:0',
            'precio_venta'    => 'required|numeric|min:0.01',
            'precio_mayoreo'  => 'nullable|numeric|min:0',
            'stock'           => 'nullable|integer|min:0',
            'stock_minimo'    => 'nullable|integer|min:0',
            'unidad'          => 'nullable|string|max:30',
            'imagen'          => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,bmp,svg,avif,ico|max:5120',
            'exento'          => 'nullable|boolean',
            'es_combo'        => 'nullable|boolean',
            'tipo_comision'   => 'nullable|in:ninguno,porcentaje,monto_fijo',
            'valor_comision'  => 'nullable|numeric|min:0',
        ]);
    }

    /** Guarda/reemplaza los componentes de un combo y las presentaciones extra de un producto. */
    private function syncExtras(Request $request, Producto $producto): void
    {
        if ($request->filled('combo_items')) {
            $items = json_decode($request->input('combo_items'), true) ?: [];
            $producto->comboItems()->delete();
            foreach ($items as $it) {
                if (empty($it['componente_id']) || (int)$it['componente_id'] === $producto->id) continue;
                \App\Models\ProductoComboItem::create([
                    'producto_id'   => $producto->id,
                    'componente_id' => $it['componente_id'],
                    'cantidad'      => max(1, (int)($it['cantidad'] ?? 1)),
                ]);
            }
        }

        if ($request->filled('presentaciones')) {
            $pres = json_decode($request->input('presentaciones'), true) ?: [];
            $producto->presentaciones()->delete();
            foreach ($pres as $p) {
                if (empty($p['nombre']) || !isset($p['precio'])) continue;
                \App\Models\ProductoPresentacion::create([
                    'producto_id' => $producto->id,
                    'nombre'      => $p['nombre'],
                    'factor'      => max(0.01, (float)($p['factor'] ?? 1)),
                    'precio'      => (float) $p['precio'],
                    'es_base'     => false,
                ]);
            }
        }
    }
}
