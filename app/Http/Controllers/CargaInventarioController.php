<?php
namespace App\Http\Controllers;

use App\Models\{CargaInventario, CargaInventarioItem, Producto, Usuario, Lote, Configuracion};
use App\Support\PdfRenderer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CargaInventarioController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // Listado
    // ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) $perPage = 10;

        $cargas = $this->filteredQuery($request)
            ->with(['usuario', 'items'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $todas = CargaInventario::with('items')->get();
        $aplicadas = $todas->where('estado', 'completada');

        $kpis = [
            'total'      => $todas->count(),
            'aplicadas'  => $aplicadas->count(),
            'costo'      => round((float) $aplicadas->sum('total'), 2),
            'unidades'   => (int) $aplicadas->sum(fn (CargaInventario $c) => $c->unidades_totales),
            'borradores' => $todas->where('estado', 'borrador')->count(),
        ];

        $sucursales = $this->sucursales();
        $tipos      = CargaInventario::TIPOS;
        $estados    = [
            'todas'      => 'Todas',
            'aplicadas'  => 'Aplicadas',
            'borradores' => 'Borradores',
            'anuladas'   => 'Anuladas',
        ];
        $tabCounts = [
            'todas'      => $todas->count(),
            'aplicadas'  => $aplicadas->count(),
            'borradores' => $todas->where('estado', 'borrador')->count(),
            'anuladas'   => $todas->where('estado', 'anulada')->count(),
        ];
        $queryBase = $request->except(['estado', 'page']);
        $empresa   = Configuracion::get('nombre_negocio', 'Apex Technnology');
        $razonSocial = Configuracion::get('razon_social', $empresa);
        $simbolo   = Configuracion::get('simbolo_moneda', '$');

        return view('inventario.cargas.index', compact(
            'cargas', 'sucursales', 'tipos', 'estados', 'kpis', 'perPage', 'queryBase',
            'empresa', 'razonSocial', 'simbolo', 'tabCounts'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $cargas = $this->filteredQuery($request)
            ->with(['usuario', 'items'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
        $filename = 'cargas_inventario_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($cargas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Folio', 'Fecha', 'Hora', 'Registrado por', 'Tipo', 'Doc. Respaldo', 'Concepto',
                'Sucursal', 'Productos', 'Unidades', 'Total costo', 'Estado', 'Observaciones',
            ]);
            foreach ($cargas as $c) {
                fputcsv($out, [
                    $c->codigo,
                    $c->fecha ? $c->fecha->format('Y-m-d') : ($c->created_at ? $c->created_at->format('Y-m-d') : ''),
                    $c->created_at ? $c->created_at->format('H:i') : '',
                    $c->usuario->nombre ?? 'Sistema',
                    $c->tipo_label,
                    $c->doc_respaldo,
                    $c->concepto,
                    $c->sucursal,
                    $c->items->count(),
                    $c->unidades_totales,
                    number_format((float) $c->total, 2, '.', ''),
                    $c->estado_label,
                    $c->observaciones,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $cargas = $this->filteredQuery($request)
            ->with(['usuario', 'items'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $aplicadas = $cargas->where('estado', 'completada');

        $resumen = [
            'total'      => $cargas->count(),
            'aplicadas'  => $aplicadas->count(),
            'unidades'   => (int) $aplicadas->sum(fn (CargaInventario $c) => $c->unidades_totales),
            'costo'      => round((float) $aplicadas->sum('total'), 2),
            'borradores' => $cargas->where('estado', 'borrador')->count(),
            'anuladas'   => $cargas->where('estado', 'anulada')->count(),
        ];

        $filtros = [
            'desde'    => (string) $request->input('desde', ''),
            'hasta'    => (string) $request->input('hasta', ''),
            'sucursal' => (string) $request->input('sucursal', ''),
            'tipo'     => (string) $request->input('tipo', ''),
            'estado'   => (string) $request->input('estado', ''),
            'q'        => trim((string) $request->input('q', '')),
        ];

        return PdfRenderer::fromView('inventario.cargas.pdf', compact('cargas', 'resumen', 'filtros'), [
            'filename' => 'cargas-inventario.pdf',
        ]);
    }

    public function comprobantePdf(int $id)
    {
        $carga = CargaInventario::with(['usuario', 'items.producto'])->findOrFail($id);
        return PdfRenderer::fromView('inventario.cargas.comprobante_pdf', compact('carga'), [
            'filename' => 'carga-' . $carga->id . '.pdf',
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // Formulario
    // ─────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $cargaInicial = null;
        $modo = 'nueva';

        if ($request->filled('duplicar')) {
            $origen = CargaInventario::with(['items'])->find((int) $request->input('duplicar'));
            if ($origen) {
                $cargaInicial = $this->cargaInicialDesde($origen, true);
                $modo = 'duplicar';
            }
        }

        return view('inventario.cargas.form', $this->formViewData($cargaInicial, $modo, null));
    }

    public function edit(int $id)
    {
        $carga = CargaInventario::with('items')->findOrFail($id);
        if ($carga->estado !== 'borrador') {
            return redirect()->route('inventario.cargas.index')
                ->with('error', 'Solo las cargas en borrador se pueden editar. Usa "Duplicar" para crear una copia.');
        }

        $cargaInicial = $this->cargaInicialDesde($carga, false);

        return view('inventario.cargas.form', $this->formViewData($cargaInicial, 'editar', $carga->id));
    }

    /** Búsqueda de productos (AJAX) y productos con stock bajo para el formulario de carga. */
    public function productosJson(Request $request)
    {
        $query = Producto::activo()->with('presentaciones');

        if ($request->boolean('stock_bajo')) {
            $query->whereColumn('stock', '<=', 'stock_minimo')
                ->orderBy('stock')
                ->orderBy('nombre')
                ->limit(30);
        } else {
            $q = trim((string) $request->input('q', ''));
            if ($q !== '') {
                $query->search($q);
            }
            $query->orderBy('nombre')->limit(20);
        }

        $productos = $query->get()->map(fn (Producto $p) => $this->productoPayload($p))->values();

        return response()->json(['ok' => true, 'productos' => $productos]);
    }

    // ─────────────────────────────────────────────────────────────
    // Guardar / actualizar
    // ─────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        return $this->guardarCarga($request, null);
    }

    public function update(Request $request, int $id)
    {
        $carga = CargaInventario::with('items')->findOrFail($id);
        if ($carga->estado !== 'borrador') {
            return $this->errorResponse($request, 'Solo se pueden editar cargas en borrador.', 422);
        }

        return $this->guardarCarga($request, $carga);
    }

    private function guardarCarga(Request $request, ?CargaInventario $carga)
    {
        $rawItems = $request->input('items', []);
        if (is_string($rawItems)) {
            $rawItems = json_decode($rawItems, true) ?: [];
        }
        if (!is_array($rawItems)) $rawItems = [];
        $request->merge(['items' => $rawItems]);

        $validated = $request->validate([
            'concepto'      => 'required|string|max:150',
            'tipo'          => ['required', Rule::in(array_keys(CargaInventario::TIPOS))],
            'sucursal'      => 'required|string|max:150',
            'doc_respaldo'  => 'nullable|string|max:60',
            'fecha'         => 'nullable|date',
            'observaciones' => 'nullable|string|max:2000',
            'modo_costos'   => ['nullable', Rule::in(['con_iva', 'neto'])],
            'accion'        => ['nullable', Rule::in(['borrador', 'aplicar'])],
            'items'         => 'array',
        ], [
            'concepto.required' => 'El concepto es obligatorio.',
            'concepto.max'      => 'El concepto no puede exceder 150 caracteres.',
            'tipo.required'     => 'Selecciona un tipo de carga.',
            'tipo.in'           => 'El tipo de carga no es válido.',
            'sucursal.required' => 'Selecciona la sucursal o bodega.',
            'fecha.date'        => 'La fecha no es válida.',
        ]);

        $ivaPct = (float) Configuracion::get('iva', 13);
        if ($ivaPct <= 0) $ivaPct = 13;
        $ivaFactor = 1 + ($ivaPct / 100);
        if ($ivaFactor <= 1) $ivaFactor = 1.13;

        $modoCostos = ($validated['modo_costos'] ?? 'neto') === 'con_iva' ? 'con_iva' : 'neto';

        $normalizados = [];
        $total = 0.0;
        $totalUnidades = 0;

        foreach ($rawItems as $item) {
            if (!is_array($item)) continue;
            $producto = Producto::find($item['producto_id'] ?? null);
            if (!$producto) continue;

            $cantidad     = max(1, (int) ($item['cantidad'] ?? 1));
            $factor       = round(max(1, (float) ($item['factor'] ?? 1)), 2);
            $unidades     = (int) max(1, round($cantidad * $factor));
            $costoEntrada = round(max(0, (float) ($item['costo'] ?? 0)), 2);
            if ($modoCostos === 'con_iva') {
                $costoIva  = $costoEntrada;
                $costoNeto = round($costoEntrada / $ivaFactor, 2);
            } else {
                $costoNeto = $costoEntrada;
                $costoIva  = round($costoNeto * $ivaFactor, 2);
            }
            $subtotal     = round($unidades * $costoIva, 2);
            $precioVenta  = round(max(0, (float) ($item['precio_venta'] ?? 0)), 2);
            $lote         = !empty($item['lote']) ? trim((string) $item['lote']) : null;
            $vencimiento  = $this->parseFecha($item['vencimiento'] ?? null);
            $presentacion = trim((string) ($item['presentacion'] ?? '')) ?: ($producto->unidad ?: 'Unidad');

            $total += $subtotal;
            $totalUnidades += $unidades;

            $normalizados[] = [
                'producto_id'    => $producto->id,
                'sku'            => $producto->sku,
                'nombre_producto'=> $producto->nombre,
                'cantidad'       => $cantidad,
                'factor'         => $factor,
                'unidades'       => $unidades,
                'presentacion'   => $presentacion,
                'costo'          => $costoNeto,
                'costo_iva'      => $costoIva,
                'subtotal'       => $subtotal,
                'precio_venta'   => $precioVenta,
                'lote'           => $lote,
                'vencimiento'    => $vencimiento,
            ];
        }

        if (empty($normalizados)) {
            return $this->errorResponse($request, 'Agrega al menos un producto válido a la carga.');
        }

        $accion = ($validated['accion'] ?? 'aplicar') === 'borrador' ? 'borrador' : 'aplicar';
        $estado = $accion === 'borrador' ? 'borrador' : 'completada';
        $fecha  = $this->parseFecha($validated['fecha'] ?? null) ?: now()->format('Y-m-d');

        $meta = [
            'concepto'      => trim($validated['concepto']),
            'tipo'          => $validated['tipo'],
            'doc_respaldo'  => !empty($validated['doc_respaldo']) ? trim($validated['doc_respaldo']) : null,
            'fecha'         => $fecha,
            'sucursal'      => trim($validated['sucursal']),
            'observaciones' => !empty($validated['observaciones']) ? trim($validated['observaciones']) : null,
            'total'         => round($total, 2),
            'unidades'      => $totalUnidades,
            'estado'        => $estado,
        ];

        DB::transaction(function () use (&$carga, $meta, $normalizados, $accion) {
            if ($carga) {
                $carga->update($meta);
                $carga->items()->delete();
            } else {
                $carga = CargaInventario::create(array_merge($meta, [
                    'codigo'     => CargaInventario::siguienteCodigo(),
                    'usuario_id' => $this->userId(),
                ]));
            }

            foreach ($normalizados as $n) {
                CargaInventarioItem::create(array_merge($n, ['carga_id' => $carga->id]));
            }

            if ($accion === 'aplicar') {
                $this->aplicarStockYCarga($carga, $normalizados);
            }
        });

        $msg = $accion === 'borrador'
            ? 'Carga ' . $carga->codigo . ' guardada como borrador. El stock aún no se modifica.'
            : 'Carga ' . $carga->codigo . ' aplicada correctamente. Stock y lotes actualizados.';
        session()->flash('success', $msg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'       => true,
                'id'       => $carga->id,
                'codigo'   => $carga->codigo,
                'estado'   => $carga->estado,
                'message'  => $msg,
                'redirect' => route('inventario.cargas.index'),
            ]);
        }

        return redirect()->route('inventario.cargas.index')->with('success', $msg);
    }

    /** Aplica un borrador al stock (lo marca como completada y crea lotes). */
    public function apply(Request $request, int $id)
    {
        $carga = CargaInventario::with('items')->findOrFail($id);
        if ($carga->estado !== 'borrador') {
            return $this->errorResponse($request, 'La carga ya fue aplicada o anulada.', 422);
        }

        $normalizados = $carga->items->map(fn (CargaInventarioItem $it) => [
            'producto_id'  => $it->producto_id,
            'unidades'     => $it->unidades_reales,
            'costo'        => (float) $it->costo,
            'precio_venta' => (float) $it->precio_venta,
            'lote'         => $it->lote,
            'vencimiento'  => $it->vencimiento ? $it->vencimiento->format('Y-m-d') : null,
        ])->filter(fn ($n) => $n['producto_id'] && $n['unidades'] > 0)->values()->all();

        DB::transaction(function () use ($carga, $normalizados) {
            $carga->update(['estado' => 'completada']);
            $this->aplicarStockYCarga($carga, $normalizados);
        });

        $msg = 'Carga ' . $carga->codigo . ' aplicada al stock correctamente.';
        session()->flash('success', $msg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'       => true,
                'estado'   => 'completada',
                'message'  => $msg,
                'redirect' => route('inventario.cargas.index'),
            ]);
        }

        return redirect()->route('inventario.cargas.index')->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────────
    // Detalle / anulación
    // ─────────────────────────────────────────────────────────────

    public function show(int $id)
    {
        $carga = CargaInventario::with(['usuario', 'items.producto'])->findOrFail($id);
        return response()->json(['ok' => true, 'carga' => $this->comprobanteData($carga)]);
    }

    public function anular(Request $request, int $id)
    {
        $carga = CargaInventario::with('items')->findOrFail($id);
        if ($carga->estado === 'anulada') {
            return $this->errorResponse($request, 'La carga ya fue anulada.');
        }

        DB::transaction(function () use ($carga) {
            // Solo una carga aplicada (completada) afectó el stock; los borradores no lo tocaron.
            if ($carga->estado === 'completada') {
                foreach ($carga->items as $item) {
                    if (!$item->producto_id) continue;
                    $producto = Producto::find($item->producto_id);
                    if (!$producto) continue;
                    $unidades = $item->unidades_reales;

                    $descontar = min((int) $producto->stock, $unidades);
                    if ($descontar > 0) {
                        $producto->decrement('stock', $descontar);
                    }

                    // Revertir lote creado por esta carga (si aplica)
                    if ($item->lote || $item->vencimiento) {
                        $numeroLote = $item->lote ?: ('LOT-' . $carga->id . '-' . $item->producto_id);
                        $lote = Lote::where('producto_id', $item->producto_id)
                            ->where('numero_lote', $numeroLote)
                            ->where('cantidad_inicial', $unidades)
                            ->orderByDesc('id')
                            ->first();
                        if ($lote) {
                            $lote->cantidad_actual = max(0, (int) $lote->cantidad_actual - $unidades);
                            $lote->save();
                        }
                    }
                }
            }
            $carga->update(['estado' => 'anulada']);
        });

        $msg = 'Carga ' . $carga->codigo . ' anulada correctamente.';
        session()->flash('success', $msg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'       => true,
                'estado'   => 'anulada',
                'message'  => $msg,
                'redirect' => route('inventario.cargas.index'),
            ]);
        }

        return redirect()->route('inventario.cargas.index')->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────

    private function filteredQuery(Request $request)
    {
        $query = CargaInventario::query();

        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->input('hasta'));
        }
        if ($request->filled('sucursal')) {
            $query->where('sucursal', $request->input('sucursal'));
        }
        if ($request->filled('tipo') && array_key_exists($request->input('tipo'), CargaInventario::TIPOS)) {
            $query->where('tipo', $request->input('tipo'));
        }
        if ($request->filled('estado')) {
            $estado = $request->input('estado');
            $map = [
                'aplicadas'  => 'completada',
                'borradores' => 'borrador',
                'anuladas'   => 'anulada',
            ];
            if (isset($map[$estado])) {
                $query->where('estado', $map[$estado]);
            } elseif (in_array($estado, ['completada', 'borrador', 'anulada'], true)) {
                $query->where('estado', $estado);
            }
        }
        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $tiposMatch = [];
            foreach (CargaInventario::TIPOS as $k => $label) {
                if (mb_stripos($label, $q) !== false || mb_stripos(CargaInventario::TIPOS_CORTOS[$k] ?? '', $q) !== false) {
                    $tiposMatch[] = $k;
                }
            }
            $query->where(function ($b) use ($q, $tiposMatch) {
                $b->where('codigo', 'like', "%{$q}%")
                  ->orWhere('concepto', 'like', "%{$q}%")
                  ->orWhere('doc_respaldo', 'like', "%{$q}%")
                  ->orWhere('sucursal', 'like', "%{$q}%")
                  ->orWhere('observaciones', 'like', "%{$q}%")
                  ->orWhereHas('usuario', fn ($u) => $u->where('nombre', 'like', "%{$q}%"));
                if (!empty($tiposMatch)) {
                    $b->orWhereIn('tipo', $tiposMatch);
                }
            });
        }

        return $query;
    }

    private function aplicarStockYCarga(CargaInventario $carga, array $normalizados): void
    {
        foreach ($normalizados as $n) {
            if (empty($n['producto_id']) || (int) ($n['unidades'] ?? 0) <= 0) continue;
            $producto = Producto::lockForUpdate()->find($n['producto_id']);
            if (!$producto) continue;

            $updateData = [
                'stock'         => (int) $producto->stock + (int) $n['unidades'],
                'precio_compra' => round((float) $n['costo'], 2),
            ];
            if ((float) ($n['precio_venta'] ?? 0) > 0) {
                $updateData['precio_venta'] = round((float) $n['precio_venta'], 2);
            }
            $producto->update($updateData);

            if (!empty($n['lote']) || !empty($n['vencimiento'])) {
                Lote::create([
                    'producto_id'       => $producto->id,
                    'compra_id'         => null,
                    'numero_lote'       => !empty($n['lote']) ? $n['lote'] : ('LOT-' . $carga->id . '-' . $producto->id),
                    'bodega'            => $carga->sucursal,
                    'cantidad_inicial'  => (int) $n['unidades'],
                    'cantidad_actual'   => (int) $n['unidades'],
                    'costo_unitario'    => round((float) $n['costo'], 2),
                    'fecha_vencimiento' => $n['vencimiento'] ?? null,
                ]);
            }
        }
    }

    private function formViewData(?array $cargaInicial, string $modo, ?int $cargaId): array
    {
        $productos = Producto::activo()->with('presentaciones')->orderBy('nombre')->get();
        $sugeridos = $productos
            ->filter(fn (Producto $p) => (int) $p->stock <= (int) $p->stock_minimo)
            ->sortBy('stock')
            ->take(3)
            ->values();
        if ($sugeridos->isEmpty()) {
            $sugeridos = $productos->take(3)->values();
        }

        $ivaPct = (float) Configuracion::get('iva', 13);
        if ($ivaPct <= 0) $ivaPct = 13;

        return [
            'sucursales'     => $this->sucursales(),
            'tipos'          => CargaInventario::TIPOS,
            'sugeridos'      => $sugeridos->map(fn (Producto $p) => $this->productoPayload($p))->values(),
            'cargaInicial'   => $cargaInicial,
            'modoFormulario' => $modo,
            'cargaId'        => $cargaId,
            'ivaPct'         => $ivaPct,
            'simbolo'        => Configuracion::get('simbolo_moneda', '$'),
            'empresa'        => Configuracion::get('nombre_negocio', 'Apex Technnology'),
        ];
    }

    private function cargaInicialDesde(CargaInventario $origen, bool $duplicar): array
    {
        $items = $origen->items->map(function (CargaInventarioItem $it) {
            $p = $it->producto_id ? Producto::with('presentaciones')->find($it->producto_id) : null;
            if (!$p || !$p->activo) return null;

            return [
                'producto_id'     => $p->id,
                'nombre'          => $p->nombre,
                'sku'             => $p->sku,
                'stock_actual'    => (int) $p->stock,
                'unidad'          => $p->unidad ?: 'Unidad',
                'presentaciones'  => $p->presentaciones->map(fn ($pr) => [
                    'nombre' => $pr->nombre,
                    'factor' => (float) $pr->factor,
                ])->values()->all(),
                'cantidad'        => (int) $it->cantidad,
                'factor'          => (float) ($it->factor ?: 1),
                'presentacion'    => $it->presentacion ?: ($p->unidad ?: 'Unidad'),
                'costo'           => (float) $it->costo, // costo neto unitario
                'precio_venta'    => (float) $it->precio_venta,
                'lote'            => $it->lote ?: '',
                'vencimiento'     => $it->vencimiento ? $it->vencimiento->format('Y-m-d') : '',
            ];
        })->filter()->values()->all();

        $concepto = (string) $origen->concepto;
        if ($duplicar) {
            $sufijo = ' (Copia)';
            $concepto = mb_substr($concepto, 0, 150 - mb_strlen($sufijo)) . $sufijo;
        }

        return [
            'id'            => $duplicar ? null : $origen->id,
            'codigo'        => $duplicar ? CargaInventario::siguienteCodigo() : $origen->codigo,
            'concepto'      => $concepto,
            'tipo'          => $origen->tipo,
            'doc_respaldo'  => $origen->doc_respaldo ?: '',
            'fecha'         => $duplicar ? now()->format('Y-m-d') : ($origen->fecha ? $origen->fecha->format('Y-m-d') : now()->format('Y-m-d')),
            'sucursal'      => $origen->sucursal ?: '',
            'observaciones' => $origen->observaciones ?: '',
            'items'         => $items,
        ];
    }

    private function productoPayload(Producto $p): array
    {
        return [
            'id'             => $p->id,
            'nombre'         => $p->nombre,
            'sku'            => $p->sku,
            'codigo_barras'  => $p->codigo_barras,
            'precio_compra'  => (float) $p->precio_compra,
            'precio_venta'   => (float) $p->precio_venta,
            'stock'          => (int) $p->stock,
            'stock_minimo'   => (int) $p->stock_minimo,
            'unidad'         => $p->unidad ?: 'Unidad',
            'exento'         => (bool) $p->exento,
            'presentaciones' => $p->presentaciones->map(fn ($pr) => [
                'nombre' => $pr->nombre,
                'factor' => (float) $pr->factor,
            ])->values()->all(),
        ];
    }

    private function comprobanteData(CargaInventario $c): array
    {
        $items = $c->items->map(function (CargaInventarioItem $it) {
            $sku = $it->sku ?: ($it->producto->sku ?? '');
            return [
                'id'              => $it->id,
                'sku'             => $sku !== '' ? $sku : '—',
                'nombre_producto' => $it->nombre_producto,
                'presentacion'    => $it->presentacion ?: 'Unidad',
                'cantidad'        => (int) $it->cantidad,
                'factor'          => (float) ($it->factor ?: 1),
                'unidades'        => $it->unidades_reales,
                'lote'            => $it->lote,
                'vencimiento'     => $it->vencimiento ? $it->vencimiento->format('Y-m-d') : null,
                'costo'           => (float) $it->costo,
                'costo_iva'       => (float) $it->costo_iva,
                'subtotal'        => (float) $it->subtotal,
                'precio_venta'    => (float) $it->precio_venta,
            ];
        })->values();

        return [
            'id'            => $c->id,
            'codigo'        => $c->codigo,
            'concepto'      => $c->concepto,
            'tipo'          => $c->tipo,
            'tipo_label'    => $c->tipo_label,
            'tipo_corto'    => $c->tipo_corto,
            'doc_respaldo'  => $c->doc_respaldo,
            'fecha'         => $c->fecha ? $c->fecha->format('Y-m-d') : ($c->created_at ? $c->created_at->format('Y-m-d') : ''),
            'fecha_hora'    => $c->fecha_hora,
            'sucursal'      => $c->sucursal,
            'observaciones' => $c->observaciones,
            'total'         => (float) $c->total,
            'unidades'      => $c->unidades_totales,
            'estado'        => $c->estado,
            'estado_label'  => $c->estado_label,
            'usuario'       => $c->usuario->nombre ?? 'Sistema',
            'items'         => $items,
        ];
    }

    private function parseFecha($value): ?string
    {
        if (!$value) return null;
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function errorResponse(Request $request, string $msg, int $status = 422)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => false, 'error' => $msg, 'message' => $msg], $status);
        }
        return back()->withInput()->with('error', $msg);
    }

    private function sucursales(): array
    {
        $lista = [
            'Apex Technology · Matriz',
            'Apex Technology · Sucursal Las Palmeras',
            'Sucursal Central',
            'Sucursal Norte',
            'Sucursal Sur',
        ];

        $existentes = CargaInventario::whereNotNull('sucursal')->where('sucursal', '<>', '')
            ->distinct()->orderBy('sucursal')->pluck('sucursal')->all();

        foreach ($existentes as $suc) {
            if (!in_array($suc, $lista, true)) $lista[] = $suc;
        }
        return $lista;
    }
}
