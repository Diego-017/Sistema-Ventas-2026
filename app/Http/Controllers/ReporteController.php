<?php
namespace App\Http\Controllers;

use App\Models\{Venta, Compra, Producto, Credito, Lote, Configuracion};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $this->requireAdmin();

        return view('reportes.index', $this->datosReporte($request));
    }

    public function imprimir(Request $request)
    {
        $this->requireAdmin();

        $data           = $this->datosReporte($request);
        $data['config'] = Configuracion::all_config();
        $data['ventasDetalle'] = Venta::with(['cliente', 'vendedor', 'usuario'])
            ->where('estado', 'completada')
            ->whereBetween('created_at', [$data['desde'], $data['hasta']])
            ->orderBy('created_at')
            ->get()
            ->map(fn ($v) => [
                'codigo'   => $v->codigo,
                'fecha'    => $v->created_at,
                'cliente'  => $v->cliente->nombre ?? 'Consumidor final',
                'vendedor' => $v->vendedor->nombre ?? $v->usuario->nombre ?? 'Sin vendedor',
                'metodo'   => $v->metodo_pago ?: '—',
                'total'    => (float) $v->total,
            ]);

        return PdfRenderer::fromView('reportes.imprimir', $data, [
            'filename' => 'reporte-general.pdf',
        ]);
    }

    private function datosReporte(Request $request): array
    {
        [$desde, $hasta, $dias, $rangoPersonalizado] = $this->resolverPeriodo($request);

        $bodega  = (string) $request->get('bodega', 'todas');
        $bodegas = Lote::query()
            ->whereNotNull('bodega')->where('bodega', '<>', '')
            ->distinct()->orderBy('bodega')->pluck('bodega');
        if ($bodega !== 'todas' && !$bodegas->contains($bodega)) {
            $bodega = 'todas';
        }

        // ── Ventas, compras y flujo del período ───────────────
        $ventasStats = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$desde, $hasta])
            ->selectRaw('COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad')
            ->first();
        $totalIngresos      = (float) ($ventasStats->total ?? 0);
        $totalTransacciones = (int) ($ventasStats->cantidad ?? 0);
        $ticketPromedio     = $totalTransacciones > 0 ? $totalIngresos / $totalTransacciones : 0.0;

        $totalCompras = (float) Compra::where('estado', 'completada')
            ->whereBetween('created_at', [$desde, $hasta])->sum('total');
        $flujoNeto = $totalIngresos - $totalCompras;

        // Variación de ingresos vs período anterior equivalente
        $largoPeriodo = $desde->diffInDays($hasta) + 1;
        $ingresosPrev = (float) Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$desde->copy()->subDays($largoPeriodo), $desde->copy()->subSecond()])
            ->sum('total');
        $variacionIngresos = $ingresosPrev > 0
            ? (($totalIngresos - $ingresosPrev) / $ingresosPrev) * 100
            : ($totalIngresos > 0 ? 100.0 : 0.0);

        $creditosStats = Credito::where('estado', '<>', 'pagado')
            ->selectRaw('COALESCE(SUM(saldo), 0) as saldo, COUNT(*) as cantidad')
            ->first();
        $creditosPendientes = (float) ($creditosStats->saldo ?? 0);
        $cuentasActivas     = (int) ($creditosStats->cantidad ?? 0);

        // ── Costo promedio por producto (según bodega) ────────
        $costosLote = DB::table('lotes')
            ->when($bodega !== 'todas', fn ($q) => $q->where('bodega', $bodega))
            ->where('cantidad_actual', '>', 0)
            ->selectRaw('producto_id, SUM(cantidad_actual * costo_unitario) / SUM(cantidad_actual) AS costo')
            ->groupBy('producto_id')
            ->pluck('costo', 'producto_id');

        // ── Líneas vendidas del período ───────────────────────
        $lineas = DB::table('venta_items as vi')
            ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
            ->leftJoin('productos as p', 'vi.producto_id', '=', 'p.id')
            ->leftJoin('categorias as c', 'p.categoria_id', '=', 'c.id')
            ->leftJoin('usuarios as u', DB::raw('COALESCE(v.vendedor_id, v.usuario_id)'), '=', 'u.id')
            ->where('v.estado', 'completada')
            ->whereBetween('v.created_at', [$desde, $hasta])
            ->get([
                'vi.producto_id', 'vi.nombre_producto', 'vi.cantidad', 'vi.subtotal',
                'p.sku', 'p.precio_compra', 'p.categoria_id',
                'c.nombre as categoria',
                'u.id as usuario_id', 'u.nombre as vendedor',
                'v.id as venta_id', 'v.total as venta_total',
                'v.created_at as fecha',
            ]);

        $productos  = [];
        $categorias = [];
        $vendedores = [];
        $porDia     = [];
        $itemsPorVenta = [];

        foreach ($lineas as $ln) {
            $itemsPorVenta[$ln->venta_id] = ($itemsPorVenta[$ln->venta_id] ?? 0) + (float) $ln->subtotal;
        }

        $cursor = $desde->copy()->startOfDay();
        while ($cursor->lte($hasta->copy()->startOfDay())) {
            $porDia[$cursor->format('Y-m-d')] = ['ingresos' => 0.0, 'utilidad' => 0.0];
            $cursor->addDay();
        }

        foreach ($lineas as $ln) {
            $cantidad = (int) $ln->cantidad;
            $baseVenta = $itemsPorVenta[$ln->venta_id] ?? 0;
            $ingreso  = $baseVenta > 0
                ? ((float) $ln->subtotal) * ((float) $ln->venta_total / $baseVenta)
                : (float) $ln->subtotal;
            $costoUnit = (float) ($costosLote[$ln->producto_id] ?? $ln->precio_compra ?? 0);
            $costo     = $costoUnit * $cantidad;
            $utilidad  = $ingreso - $costo;

            $clave = $ln->producto_id ?: ('n:' . mb_strtolower((string) $ln->nombre_producto));
            if (!isset($productos[$clave])) {
                $productos[$clave] = [
                    'id'           => $ln->producto_id,
                    'nombre'       => $ln->nombre_producto,
                    'sku'          => $ln->sku,
                    'categoria_id' => $ln->categoria_id,
                    'categoria'    => $ln->categoria ?: 'Sin categoría',
                    'unidades'     => 0, 'ingresos' => 0.0, 'costo' => 0.0, 'utilidad' => 0.0,
                ];
            }
            $productos[$clave]['unidades'] += $cantidad;
            $productos[$clave]['ingresos'] += $ingreso;
            $productos[$clave]['costo']    += $costo;
            $productos[$clave]['utilidad'] += $utilidad;

            $catClave = $ln->categoria_id ?: ('c:' . ($ln->categoria ?: 'Sin categoría'));
            if (!isset($categorias[$catClave])) {
                $categorias[$catClave] = [
                    'id' => $ln->categoria_id,
                    'nombre' => $ln->categoria ?: 'Sin categoría',
                    'productos' => [], 'unidades' => 0, 'ingresos' => 0.0, 'costo' => 0.0, 'utilidad' => 0.0,
                ];
            }
            $categorias[$catClave]['productos'][$clave] = true;
            $categorias[$catClave]['unidades'] += $cantidad;
            $categorias[$catClave]['ingresos'] += $ingreso;
            $categorias[$catClave]['costo']    += $costo;
            $categorias[$catClave]['utilidad'] += $utilidad;

            $venClave = $ln->usuario_id ?: 0;
            if (!isset($vendedores[$venClave])) {
                $vendedores[$venClave] = [
                    'id' => $ln->usuario_id,
                    'nombre' => $ln->vendedor ?: 'Sin vendedor',
                    'ventas' => [], 'unidades' => 0, 'ingresos' => 0.0, 'costo' => 0.0, 'utilidad' => 0.0,
                ];
            }
            $vendedores[$venClave]['ventas'][$ln->venta_id] = true;
            $vendedores[$venClave]['unidades'] += $cantidad;
            $vendedores[$venClave]['ingresos'] += $ingreso;
            $vendedores[$venClave]['costo']    += $costo;
            $vendedores[$venClave]['utilidad'] += $utilidad;

            $dia = Carbon::parse($ln->fecha)->format('Y-m-d');
            if (isset($porDia[$dia])) {
                $porDia[$dia]['ingresos'] += $ingreso;
                $porDia[$dia]['utilidad'] += $utilidad;
            }
        }

        $ingresoNeto   = array_sum(array_column($productos, 'ingresos'));
        $utilidadTotal = array_sum(array_column($productos, 'utilidad'));
        $margen        = $ingresoNeto > 0 ? ($utilidadTotal / $ingresoNeto) * 100 : 0.0;

        foreach ($productos as &$prod) {
            $prod['pct']    = $ingresoNeto > 0 ? ($prod['ingresos'] / $ingresoNeto) * 100 : 0;
            $prod['margen'] = $prod['ingresos'] > 0 ? ($prod['utilidad'] / $prod['ingresos']) * 100 : 0;
        }
        unset($prod);

        foreach ($categorias as &$cat) {
            $cat['total_productos'] = count($cat['productos']);
            unset($cat['productos']);
            $cat['pct']    = $ingresoNeto > 0 ? ($cat['ingresos'] / $ingresoNeto) * 100 : 0;
            $cat['margen'] = $cat['ingresos'] > 0 ? ($cat['utilidad'] / $cat['ingresos']) * 100 : 0;
        }
        unset($cat);

        foreach ($vendedores as &$ven) {
            $ven['total_ventas'] = count($ven['ventas']);
            unset($ven['ventas']);
            $ven['pct']    = $ingresoNeto > 0 ? ($ven['ingresos'] / $ingresoNeto) * 100 : 0;
            $ven['margen'] = $ven['ingresos'] > 0 ? ($ven['utilidad'] / $ven['ingresos']) * 100 : 0;
        }
        unset($ven);

        $productos  = collect($productos)->sortByDesc('ingresos')->values();
        $categorias = collect($categorias)->sortByDesc('ingresos')->values();
        $vendedores = collect($vendedores)->sortByDesc('ingresos')->values();
        $topProductos = $productos->take(8);

        // ── Serie diaria para la gráfica de tendencia ─────────
        $chartLabels = $chartIngresos = $chartUtilidad = [];
        foreach ($porDia as $fecha => $valores) {
            $chartLabels[]   = Carbon::parse($fecha)->format('d/m');
            $chartIngresos[] = round($valores['ingresos'], 2);
            $chartUtilidad[] = round($valores['utilidad'], 2);
        }
        $diasActivos = collect($porDia)->filter(fn ($d) => $d['ingresos'] > 0)->count();

        // ── Métodos de pago ───────────────────────────────────
        $metodosRaw = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$desde, $hasta])
            ->selectRaw('metodo_pago, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy('metodo_pago')->orderByDesc('total')->get();

        $paletaMetodos = [
            'efectivo'      => ['Efectivo', '#10b981'],
            'tarjeta'       => ['Tarjeta', '#3b82f6'],
            'transferencia' => ['Transferencia', '#8b5cf6'],
            'credito'       => ['Crédito', '#f59e0b'],
        ];
        $metodos = $metodosRaw->map(function ($m) use ($paletaMetodos, $totalIngresos) {
            $clave = strtolower((string) ($m->metodo_pago ?: 'otro'));
            [$label, $color] = $paletaMetodos[$clave] ?? [Str::title(str_replace('_', ' ', $clave)), '#94a3b8'];
            return [
                'clave'    => $clave,
                'label'    => $label,
                'color'    => $color,
                'cantidad' => (int) $m->cantidad,
                'total'    => (float) $m->total,
                'pct'      => $totalIngresos > 0 ? ((float) $m->total / $totalIngresos) * 100 : 0,
            ];
        })->values();

        // ── Resumen mensual auditado ──────────────────────────
        $meses          = $this->mesesResumen();
        $resumenMensual = collect($meses)->reverse()->take(6)->values();

        $periodoLabel = $rangoPersonalizado
            ? $desde->format('d/m/Y') . ' — ' . $hasta->format('d/m/Y')
            : ([
                7   => 'Últimos 7 días',
                15  => 'Últimos 15 días',
                30  => 'Últimos 30 días',
                90  => 'Últimos 3 meses',
                365 => 'Último año',
            ][$dias] ?? 'Últimos 30 días');

        $desdeStr = $desde->format('Y-m-d');
        $hastaStr = $hasta->format('Y-m-d');

        return compact(
            'desde', 'hasta', 'dias', 'rangoPersonalizado', 'desdeStr', 'hastaStr',
            'bodega', 'bodegas', 'periodoLabel',
            'totalIngresos', 'totalTransacciones', 'ticketPromedio',
            'totalCompras', 'flujoNeto', 'variacionIngresos',
            'creditosPendientes', 'cuentasActivas',
            'ingresoNeto', 'utilidadTotal', 'margen',
            'productos', 'topProductos', 'categorias', 'vendedores',
            'chartLabels', 'chartIngresos', 'chartUtilidad', 'diasActivos',
            'metodos', 'meses', 'resumenMensual'
        );
    }


    public function estadisticas(Request $request)
    {
        $this->requireAdmin();

        // Página fusionada: Reportes Generales + Análisis y Estadísticas
        return redirect()->route('reportes.index', $request->query());
    }

    // ── HELPERS DEL REPORTE UNIFICADO ──────────────────────────

    private function resolverPeriodo(Request $request): array
    {
        $diasParam   = $request->get('dias');
        $diasValido  = $diasParam !== null && $diasParam !== ''
            && in_array((int) $diasParam, [7, 15, 30, 90, 365], true);
        $dias        = $diasValido ? (int) $diasParam : 30;

        $rango = false;
        $desde = null;
        $hasta = null;

        // El rango personalizado solo aplica cuando no hay un período predefinido activo.
        if (!$diasValido && $request->filled('desde') && $request->filled('hasta')) {
            try {
                $desde = Carbon::parse($request->get('desde'))->startOfDay();
                $hasta = Carbon::parse($request->get('hasta'))->endOfDay();
                $rango = true;
            } catch (\Throwable $e) {
                $rango = false;
            }
        }

        if (!$rango) {
            $hasta = now()->endOfDay();
            $desde = now()->subDays($dias - 1)->startOfDay();
        } elseif ($desde->gt($hasta)) {
            $tmp   = $desde->copy();
            $desde = $hasta->copy()->startOfDay();
            $hasta = $tmp->endOfDay();
        }

        return [$desde, $hasta, $dias, $rango];
    }

    private function mesesResumen(): array
    {
        $meses = [];
        $inicio = now()->startOfMonth()->subMonths(11)->startOfDay();
        $fin = now()->endOfMonth();

        // Una sola consulta agrupada por mes para ventas y otra para compras (antes: 36 consultas).
        $ventasPorMes = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$inicio, $fin])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes, COUNT(*) as cantidad, COALESCE(SUM(total), 0) as total")
            ->groupBy('mes')
            ->get()
            ->keyBy('mes');

        $comprasPorMes = Compra::where('estado', 'completada')
            ->whereBetween('created_at', [$inicio, $fin])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes, COALESCE(SUM(total), 0) as total")
            ->groupBy('mes')
            ->get()
            ->keyBy('mes');

        for ($i = 11; $i >= 0; $i--) {
            $ref = now()->startOfMonth()->subMonths($i);
            $clave = $ref->format('Y-m');
            $ventaMes = $ventasPorMes[$clave] ?? null;
            $compraMes = $comprasPorMes[$clave] ?? null;
            $ingresos = (float) ($ventaMes->total ?? 0);
            $ventas = (int) ($ventaMes->cantidad ?? 0);
            $compras = (float) ($compraMes->total ?? 0);

            $meses[] = [
                'clave'       => $clave,
                'label'       => ucfirst($ref->translatedFormat('M')),
                'label_largo' => ucfirst($ref->translatedFormat('F Y')),
                'anio'        => (int) $ref->year,
                'ventas'      => $ventas,
                'ingresos'    => $ingresos,
                'compras'     => $compras,
                'balance'     => $ingresos - $compras,
            ];
        }

        return $meses;
    }

    
    public function hojaConteoPdf()
    {
        $productos = Producto::activo()
            ->with(['categoria','subcategoria'])
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get();
        $config = \App\Models\Configuracion::all_config();
        return view('reportes.hoja_conteo_pdf', compact('productos', 'config'));
    }

    public function hojaConteo()
    {
        $productos = Producto::activo()
            ->with(['categoria','subcategoria'])
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get();
        return view('reportes.hoja_conteo', compact('productos'));
    }

    // ── KARDEX ─────────────────────────────────────────────────

    public function kardexBuscar(Request $request)
    {
        $this->requireAdmin();

        return view('reportes.kardex', $this->kardexDatos($request));
    }

    public function kardex(int $id, Request $request)
    {
        return redirect()->route('reportes.kardex.buscar', array_merge($request->query(), [
            'tab' => 'producto', 'producto_id' => $id, 'periodo' => 'rango',
        ]));
    }

    public function kardexPdf(Request $request)
    {
        $this->requireAdmin();

        $data           = $this->kardexDatos($request);
        $data['config'] = Configuracion::all_config();

        return PdfRenderer::fromView('reportes.kardex_pdf', $data, [
            'filename' => 'kardex.pdf',
        ]);
    }

    public function kardexDetallePdf(int $id, Request $request)
    {
        return redirect()->route('reportes.kardex.pdf', array_merge($request->query(), [
            'tab' => 'producto', 'producto_id' => $id, 'periodo' => 'rango',
        ]));
    }

    public function kardexExcel(int $id, Request $request)
    {
        return redirect()->route('reportes.kardex.csv', array_merge($request->query(), [
            'tab' => 'producto', 'producto_id' => $id, 'periodo' => 'rango',
        ]));
    }

    public function kardexCsv(Request $request)
    {
        $this->requireAdmin();

        $data = $this->kardexDatos($request);
        $tab  = $data['tab'];
        $base = $tab === 'producto' && $data['producto']
            ? Str::slug($data['producto']->nombre)
            : 'global';
        $filename = 'kardex_' . $base . '_' . $data['desdeStr'] . '_' . $data['hastaStr'] . '.csv';

        return response()->stream(function () use ($data, $tab) {
            $out = fopen('php://output', 'w');
            fputs($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $head = ['Fecha y hora'];
            if ($tab === 'global') $head[] = 'Producto';
            $head = array_merge($head, [
                'Documento', 'Tipo', 'Concepto', 'Bodega',
                'Entrada', 'Total entrada', 'Salida', 'Total salida',
                'Saldo', 'Costo promedio', 'Valorizado', 'Usuario',
            ]);
            fputcsv($out, $head);

            $inicial = [$data['desde']->format('d/m/Y')];
            if ($tab === 'global') $inicial[] = '—';
            $inicial = array_merge($inicial, [
                'SALDO INICIAL', 'Inicial', 'Inventario al inicio del período',
                $data['bodega'] === 'todas' ? 'Todas' : $data['bodega'],
                '', '', '', '',
                $data['kpis']['inicial_qty'],
                number_format($data['kpis']['inicial_costo'], 2),
                number_format($data['kpis']['inicial_valor'], 2),
                'Sistema',
            ]);
            fputcsv($out, $inicial);

            foreach ($data['movimientos'] as $m) {
                $row = [$m['fecha']->format('d/m/Y H:i')];
                if ($tab === 'global') $row[] = $m['producto'];
                $row = array_merge($row, [
                    $m['documento'], $m['tipo_documento'], $m['concepto'], $m['bodega'],
                    $m['delta'] > 0 ? $m['delta'] : '',
                    $m['delta'] > 0 ? number_format($m['total_mov'], 2) : '',
                    $m['delta'] < 0 ? abs($m['delta']) : '',
                    $m['delta'] < 0 ? number_format($m['total_mov'], 2) : '',
                    $m['saldo'],
                    number_format($m['costo_prom'], 2),
                    number_format($m['valor'], 2),
                    $m['usuario'],
                ]);
                fputcsv($out, $row);
            }

            fclose($out);
        }, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /** Prepara todos los datos del reporte de Kardex (pantalla, PDF y CSV). */
    private function kardexDatos(Request $request): array
    {
        [$desde, $hasta, $periodo] = $this->rangoKardex($request);

        $tab        = $request->input('tab') === 'global' ? 'global' : 'producto';
        $q          = trim((string) $request->input('q', ''));
        $bodega     = trim((string) $request->input('bodega', 'todas')) ?: 'todas';
        $tipo       = in_array($request->input('tipo'), ['entrada', 'salida', 'ajuste'], true) ? $request->input('tipo') : 'todos';
        $valoracion = in_array($request->input('valoracion'), ['promedio', 'ultimo', 'estandar'], true) ? $request->input('valoracion') : 'promedio';

        $productos = Producto::with('categoria')->orderBy('nombre')->get();

        $bodegaMap = Lote::query()
            ->whereNotNull('bodega')->where('bodega', '<>', '')
            ->orderBy('id')
            ->get(['producto_id', 'bodega'])
            ->groupBy('producto_id')
            ->map(fn ($grupo) => $grupo->first()->bodega);

        $bodegas = $bodegaMap->values()->push('Bodega Principal')->unique()->sort()->values();

        $productoId = (int) $request->input('producto_id', 0);
        if ($tab === 'producto' && $productoId <= 0 && $productos->isNotEmpty()) {
            $productoId = (int) $productos->first()->id;
        }
        $producto = $productos->firstWhere('id', $productoId);

        $scope = $tab === 'producto'
            ? ($producto ? collect([$producto->id]) : collect())
            : $productos->pluck('id')->values();

        if ($q !== '') {
            $coinciden = $productos->filter(function ($p) use ($q) {
                return mb_stripos((string) $p->nombre, $q) !== false
                    || mb_stripos((string) $p->sku, $q) !== false
                    || mb_stripos((string) $p->codigo_barras, $q) !== false;
            })->pluck('id');

            if ($tab === 'global') {
                $scope = $scope->intersect($coinciden)->values();
            } else {
                $productos = $coinciden->isEmpty()
                    ? $productos
                    : $productos->filter(fn ($p) => $coinciden->contains($p->id))->values();
                if ($producto && !$productos->contains('id', $producto->id)) {
                    $productos->prepend($producto);
                }
            }
        }

        if ($bodega !== 'todas') {
            $scope = $scope->filter(fn ($id) => ($bodegaMap[(int) $id] ?? 'Bodega Principal') === $bodega)->values();
        }

        $calc = $this->calcularKardex($scope, $desde, $hasta, $bodegaMap, $valoracion);

        $movimientos = $tipo === 'todos'
            ? $calc['movimientos']
            : $calc['movimientos']->where('clase', $tipo)->values();

        $entradasQty = (int) $movimientos->where('delta', '>', 0)->sum('delta');
        $salidasQty  = (int) $movimientos->where('delta', '<', 0)->sum(fn ($m) => abs($m['delta']));
        $entradasVal = (float) $movimientos->where('delta', '>', 0)->sum('total_mov');
        $salidasVal  = (float) $movimientos->where('delta', '<', 0)->sum('total_mov');

        $kpis = [
            'inicial_qty'    => (int) $calc['inicial_qty'],
            'inicial_costo'  => (float) $calc['costo_actual'],
            'inicial_valor'  => (float) $calc['inicial_valor'],
            'entradas_qty'   => $entradasQty,
            'entradas_valor' => round($entradasVal, 2),
            'salidas_qty'    => $salidasQty,
            'salidas_valor'  => round($salidasVal, 2),
            'final_qty'      => (int) $calc['final_qty'],
            'final_costo'    => (float) $calc['costo_actual'],
            'final_valor'    => (float) $calc['final_valor'],
            'variacion'      => $entradasQty - $salidasQty,
            'movimientos'    => $movimientos->count(),
        ];

        $valoraciones = [
            'promedio' => 'Costo promedio ponderado',
            'ultimo'   => 'Último costo de compra',
            'estandar' => 'Costo estándar del producto',
        ];

        $periodoLabel = match ($periodo) {
            'hoy'          => 'Hoy · ' . $desde->format('d/m/Y'),
            '7d'           => 'Últimos 7 días',
            'mes'          => 'Mes en curso',
            'mes_anterior' => 'Mes anterior',
            'anio'         => 'Año en curso',
            'todo'         => 'Histórico completo',
            default        => 'Del ' . $desde->format('d/m/Y') . ' al ' . $hasta->format('d/m/Y'),
        };

        return [
            'tab'             => $tab,
            'productos'       => $productos,
            'producto'        => $producto,
            'productoId'      => $productoId,
            'bodegas'         => $bodegas,
            'bodega'          => $bodega,
            'bodegaMap'       => $bodegaMap,
            'q'               => $q,
            'tipo'            => $tipo,
            'valoracion'      => $valoracion,
            'valoracionLabel' => $valoraciones[$valoracion],
            'valoraciones'    => $valoraciones,
            'periodo'         => $periodo,
            'periodoLabel'    => $periodoLabel,
            'desde'           => $desde,
            'hasta'           => $hasta,
            'desdeStr'        => $desde->format('Y-m-d'),
            'hastaStr'        => $hasta->format('Y-m-d'),
            'movimientos'     => $movimientos,
            'kpis'            => $kpis,
            'chart'           => $calc['chart'],
            'resumen'         => $calc['resumen'],
        ];
    }

    /** Resuelve el rango de fechas a partir de los accesos rápidos o las fechas manuales. */
    private function rangoKardex(Request $request): array
    {
        $hoy     = today();
        $periodo = (string) $request->input('periodo', 'mes');

        $presets = [
            'hoy'          => [$hoy->copy()->startOfDay(), $hoy->copy()->endOfDay()],
            '7d'           => [$hoy->copy()->subDays(6)->startOfDay(), $hoy->copy()->endOfDay()],
            'mes'          => [$hoy->copy()->startOfMonth()->startOfDay(), $hoy->copy()->endOfDay()],
            'mes_anterior' => [$hoy->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay(), $hoy->copy()->subMonthNoOverflow()->endOfMonth()->endOfDay()],
            'anio'         => [$hoy->copy()->startOfYear()->startOfDay(), $hoy->copy()->endOfDay()],
        ];

        if ($periodo === 'rango' && $request->filled('desde') && $request->filled('hasta')) {
            $desde = Carbon::parse($request->input('desde'))->startOfDay();
            $hasta = Carbon::parse($request->input('hasta'))->endOfDay();
        } elseif ($periodo === 'todo') {
            $primera = collect([
                DB::table('ventas')->min('created_at'),
                DB::table('compras')->min('created_at'),
                DB::table('traslados')->min('created_at'),
                DB::table('cargas_inventario')->min('created_at'),
            ])->filter()->sort()->first();

            $desde = $primera ? Carbon::parse($primera)->startOfDay() : $hoy->copy()->startOfMonth()->startOfDay();
            $hasta = $hoy->copy()->endOfDay();
        } elseif (isset($presets[$periodo])) {
            [$desde, $hasta] = $presets[$periodo];
        } else {
            $periodo = 'mes';
            [$desde, $hasta] = $presets['mes'];
        }

        if ($desde->gt($hasta)) {
            [$desde, $hasta] = [$hasta->copy()->startOfDay(), $desde->copy()->endOfDay()];
        }

        return [$desde, $hasta, $periodo];
    }

    /** Construye el libro auxiliar, los saldos corridos y la serie histórica. */
    private function calcularKardex(Collection $ids, Carbon $desde, Carbon $hasta, Collection $bodegaMap, string $valoracion): array
    {
        $ids = $ids->map(fn ($id) => (int) $id)->unique()->values();

        if ($ids->isEmpty()) {
            return [
                'movimientos'   => collect(),
                'inicial_qty'   => 0,
                'inicial_valor' => 0,
                'final_qty'     => 0,
                'final_valor'   => 0,
                'costo_actual'  => 0,
                'chart'         => ['points' => [], 'min' => 0, 'max' => 0, 'unidades' => 0, 'por_mes' => false],
                'resumen'       => [
                    'productos'   => 0,
                    'minimo'      => 0,
                    'dias'        => max(1, (int) $desde->copy()->startOfDay()->diffInDays($hasta->copy()->startOfDay()) + 1),
                    'movimientos' => 0,
                ],
            ];
        }

        $productos = Producto::whereIn('id', $ids)->get()->keyBy('id');
        $movs      = collect();

        // Entradas por compras
        DB::table('compra_items as ci')
            ->join('compras as c', 'ci.compra_id', '=', 'c.id')
            ->leftJoin('proveedores as pv', 'c.proveedor_id', '=', 'pv.id')
            ->leftJoin('usuarios as u', 'c.usuario_id', '=', 'u.id')
            ->whereIn('ci.producto_id', $ids)
            ->where('c.estado', 'completada')
            ->where('c.created_at', '>=', $desde)
            ->orderBy('c.created_at')
            ->selectRaw("ci.producto_id, c.created_at AS fecha, c.codigo AS documento,
                         COALESCE(pv.nombre, 'Proveedor') AS proveedor,
                         ci.cantidad AS cantidad, ci.precio_unitario AS costo,
                         COALESCE(u.nombre, 'Sistema') AS usuario")
            ->get()
            ->each(function ($r) use (&$movs, $productos, $bodegaMap) {
                $pid = (int) $r->producto_id;
                $movs->push([
                    'producto_id'    => $pid,
                    'producto'       => $productos[$pid]->nombre ?? '—',
                    'sku'            => $productos[$pid]->sku ?? '',
                    'fecha'          => Carbon::parse($r->fecha),
                    'clase'          => 'entrada',
                    'tipo_documento' => 'Compra',
                    'documento'      => $r->documento,
                    'concepto'       => 'Compra a ' . $r->proveedor,
                    'bodega'         => $bodegaMap[$pid] ?? 'Bodega Principal',
                    'delta'          => (int) $r->cantidad,
                    'costo_mov'      => (float) $r->costo,
                    'usuario'        => $r->usuario,
                ]);
            });

        // Salidas por ventas
        DB::table('venta_items as vi')
            ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
            ->leftJoin('clientes as cl', 'v.cliente_id', '=', 'cl.id')
            ->leftJoin('usuarios as u', 'v.usuario_id', '=', 'u.id')
            ->whereIn('vi.producto_id', $ids)
            ->where('v.estado', 'completada')
            ->where('v.created_at', '>=', $desde)
            ->orderBy('v.created_at')
            ->selectRaw("vi.producto_id, v.created_at AS fecha, v.codigo AS documento,
                         COALESCE(cl.nombre, 'Cliente ocasional') AS cliente,
                         vi.cantidad AS cantidad,
                         COALESCE(u.nombre, 'Sistema') AS usuario")
            ->get()
            ->each(function ($r) use (&$movs, $productos, $bodegaMap) {
                $pid = (int) $r->producto_id;
                $movs->push([
                    'producto_id'    => $pid,
                    'producto'       => $productos[$pid]->nombre ?? '—',
                    'sku'            => $productos[$pid]->sku ?? '',
                    'fecha'          => Carbon::parse($r->fecha),
                    'clase'          => 'salida',
                    'tipo_documento' => 'Venta',
                    'documento'      => $r->documento,
                    'concepto'       => 'Venta POS · ' . $r->cliente,
                    'bodega'         => $bodegaMap[$pid] ?? 'Bodega Principal',
                    'delta'          => -1 * (int) $r->cantidad,
                    'costo_mov'      => 0.0,
                    'usuario'        => $r->usuario,
                ]);
            });

        // Entradas, salidas y ajustes manuales
        DB::table('traslado_items as ti')
            ->join('traslados as t', 'ti.traslado_id', '=', 't.id')
            ->leftJoin('usuarios as u', 't.usuario_id', '=', 'u.id')
            ->whereIn('ti.producto_id', $ids)
            ->where('t.created_at', '>=', $desde)
            ->orderBy('t.created_at')
            ->selectRaw("ti.producto_id, t.created_at AS fecha, t.id AS traslado_id,
                         t.tipo AS tipo_traslado, t.concepto AS concepto,
                         ti.cantidad_ajuste AS ajuste,
                         COALESCE(u.nombre, 'Sistema') AS usuario")
            ->get()
            ->each(function ($r) use (&$movs, $productos, $bodegaMap) {
                $pid  = (int) $r->producto_id;
                $tipo = in_array($r->tipo_traslado, ['entrada', 'salida'], true) ? $r->tipo_traslado : 'ajuste';
                $detalle = trim((string) $r->concepto);

                $movs->push([
                    'producto_id'    => $pid,
                    'producto'       => $productos[$pid]->nombre ?? '—',
                    'sku'            => $productos[$pid]->sku ?? '',
                    'fecha'          => Carbon::parse($r->fecha),
                    'clase'          => $tipo,
                    'tipo_documento' => 'Movimiento',
                    'documento'      => 'MOV-' . str_pad((string) $r->traslado_id, 5, '0', STR_PAD_LEFT),
                    'concepto'       => ucfirst($tipo) . ' de inventario' . ($detalle !== '' ? ' · ' . $detalle : ''),
                    'bodega'         => $bodegaMap[$pid] ?? 'Bodega Principal',
                    'delta'          => (int) $r->ajuste,
                    'costo_mov'      => 0.0,
                    'usuario'        => $r->usuario,
                ]);
            });

        // Entradas por cargas de inventario aplicadas al stock
        DB::table('carga_inventario_items as cii')
            ->join('cargas_inventario as cg', 'cii.carga_id', '=', 'cg.id')
            ->leftJoin('usuarios as u', 'cg.usuario_id', '=', 'u.id')
            ->whereIn('cii.producto_id', $ids)
            ->where('cg.estado', 'completada')
            ->where('cg.updated_at', '>=', $desde)
            ->orderBy('cg.updated_at')
            ->selectRaw("cii.producto_id, cg.updated_at AS fecha, cg.codigo AS documento,
                         cg.concepto AS concepto, cg.sucursal AS sucursal,
                         cii.unidades AS cantidad, cii.costo AS costo,
                         COALESCE(u.nombre, 'Sistema') AS usuario")
            ->get()
            ->each(function ($r) use (&$movs, $productos, $bodegaMap) {
                $pid = (int) $r->producto_id;
                $detalle = trim((string) $r->concepto);
                $movs->push([
                    'producto_id'    => $pid,
                    'producto'       => $productos[$pid]->nombre ?? '—',
                    'sku'            => $productos[$pid]->sku ?? '',
                    'fecha'          => Carbon::parse($r->fecha),
                    'clase'          => 'entrada',
                    'tipo_documento' => 'Carga',
                    'documento'      => $r->documento,
                    'concepto'       => 'Carga de inventario' . ($detalle !== '' ? ' · ' . $detalle : ''),
                    'bodega'         => $r->sucursal ?: ($bodegaMap[$pid] ?? 'Bodega Principal'),
                    'delta'          => (int) $r->cantidad,
                    'costo_mov'      => (float) $r->costo,
                    'usuario'        => $r->usuario,
                ]);
            });

        $movs = $movs->sortBy(fn ($m) => $m['fecha']->timestamp)->values();

        // Saldo inicial: el stock actual menos todos los movimientos desde la fecha inicial.
        $sumDesde = [];
        foreach ($movs as $m) {
            $sumDesde[$m['producto_id']] = ($sumDesde[$m['producto_id']] ?? 0) + $m['delta'];
        }

        $inicialQty  = [];
        $costoBase   = [];
        $costoActual = [];
        $ultimoCosto = [];

        foreach ($productos as $pid => $p) {
            $inicialQty[$pid]  = (int) $p->stock - ($sumDesde[$pid] ?? 0);
            $costoBase[$pid]   = (float) $p->precio_compra;
            $costoActual[$pid] = $costoBase[$pid];
            $ultimoCosto[$pid] = $costoBase[$pid];
        }

        $inicialValor = 0.0;
        foreach ($inicialQty as $pid => $qty) {
            $inicialValor += $qty * ($costoBase[$pid] ?? 0);
        }

        $enRango = $movs->filter(fn ($m) => $m['fecha']->lte($hasta))->values();
        $saldo   = $inicialQty;
        $filas   = collect();

        foreach ($enRango as $m) {
            $pid   = $m['producto_id'];
            $delta = $m['delta'];
            $base  = $costoBase[$pid] ?? 0.0;

            $costoEntrada = $m['costo_mov'] > 0
                ? $m['costo_mov']
                : ($ultimoCosto[$pid] ?? $base);

            if ($delta > 0) {
                $nuevo = ($saldo[$pid] ?? 0) + $delta;
                if ($nuevo > 0) {
                    $costoActual[$pid] = (
                        (max(0, $saldo[$pid] ?? 0) * ($costoActual[$pid] ?? $base))
                        + ($delta * $costoEntrada)
                    ) / $nuevo;
                } else {
                    $costoActual[$pid] = $costoEntrada;
                }
                $saldo[$pid] = $nuevo;
                if ($costoEntrada > 0) {
                    $ultimoCosto[$pid] = $costoEntrada;
                }
            } else {
                $saldo[$pid] = ($saldo[$pid] ?? 0) + $delta;
            }

            $costoProm = match ($valoracion) {
                'estandar' => $base,
                'ultimo'   => $ultimoCosto[$pid] ?? $base,
                default    => $costoActual[$pid] ?? $base,
            };

            $m['costo_prom'] = round((float) $costoProm, 2);
            $m['saldo']      = (int) $saldo[$pid];
            $m['valor']      = round($m['saldo'] * $costoProm, 2);
            $m['total_mov']  = round(abs($delta) * ($delta > 0 ? $costoEntrada : $costoProm), 2);
            $m['costo_in']   = round((float) $costoEntrada, 2);
            $filas->push($m);
        }

        $finalQty   = array_sum($saldo);
        $finalValor = 0.0;
        foreach ($saldo as $pid => $qty) {
            $finalValor += $qty * ($costoActual[$pid] ?? $costoBase[$pid] ?? 0);
        }
        $costoActualProm = $finalQty > 0 ? $finalValor / $finalQty : 0;

        // Serie histórica de existencias (diaria o mensual si el rango es amplio).
        $dias   = max(1, (int) $desde->copy()->startOfDay()->diffInDays($hasta->copy()->startOfDay()) + 1);
        $porMes = $dias > 62;
        $deltas = [];
        foreach ($enRango as $m) {
            $key = $porMes ? $m['fecha']->format('Y-m') : $m['fecha']->format('Y-m-d');
            $deltas[$key] = ($deltas[$key] ?? 0) + $m['delta'];
        }

        $points  = [];
        $running = (int) array_sum($inicialQty);

        if ($porMes) {
            $cursor = $desde->copy()->startOfMonth();
            $fin    = $hasta->copy()->startOfMonth();
            while ($cursor->lte($fin)) {
                $key      = $cursor->format('Y-m');
                $running += $deltas[$key] ?? 0;
                $points[] = ['label' => $cursor->format('m/y'), 'value' => $running];
                $cursor->addMonthNoOverflow();
            }
        } else {
            $cursor = $desde->copy()->startOfDay();
            while ($cursor->lte($hasta->copy()->startOfDay())) {
                $key      = $cursor->format('Y-m-d');
                $running += $deltas[$key] ?? 0;
                $points[] = ['label' => $cursor->format('d/m'), 'value' => $running];
                $cursor->addDay();
            }
        }

        $minimo   = (int) $productos->sum('stock_minimo');
        $maxChart = 1;
        foreach ($points as $pt) {
            $maxChart = max($maxChart, (int) $pt['value']);
        }
        $maxChart = max($maxChart, $minimo, 1);

        return [
            'movimientos'   => $filas,
            'inicial_qty'   => array_sum($inicialQty),
            'inicial_valor' => round($inicialValor, 2),
            'final_qty'     => $finalQty,
            'final_valor'   => round($finalValor, 2),
            'costo_actual'  => round($costoActualProm, 2),
            'chart'         => [
                'points'   => $points,
                'min'      => $minimo,
                'max'      => $maxChart,
                'unidades' => $finalQty,
                'por_mes'  => $porMes,
            ],
            'resumen'       => [
                'productos'   => $productos->count(),
                'minimo'      => $minimo,
                'dias'        => $dias,
                'movimientos' => $enRango->count(),
            ],
        ];
    }

    public function exportCsv(Request $request)
    {
        $this->requireAdmin();

        [$desde, $hasta] = $this->resolverPeriodo($request);
        $desdeStr = $desde->toDateString();
        $hastaStr = $hasta->toDateString();

        $filas = DB::table('ventas as v')
            ->leftJoin('clientes as c','v.cliente_id','=','c.id')
            ->join('usuarios as u','v.usuario_id','=','u.id')
            ->whereBetween(DB::raw('DATE(v.created_at)'),[$desdeStr,$hastaStr])
            ->where('v.estado','completada')
            ->orderByDesc('v.created_at')
            ->select('v.codigo','v.created_at','c.nombre as cliente','u.nombre as vendedor',
                     'v.subtotal','v.descuento','v.total','v.metodo_pago','v.estado')
            ->get();

        $filename = "ventas_{$desdeStr}_{$hastaStr}.csv";
        return response()->stream(function() use ($filas) {
            $h = fopen('php://output','w');
            fputs($h, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($h,['Código','Fecha','Cliente','Vendedor','Subtotal','Descuento','Total','Pago','Estado']);
            foreach($filas as $f) fputcsv($h,(array)$f);
            fclose($h);
        },200,[
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportResumenCsv()
    {
        $this->requireAdmin();

        // Mismo consolidado que la tabla visible: últimos 6 meses, del más reciente al más antiguo.
        $meses    = array_reverse(array_slice($this->mesesResumen(), -6));
        $filename = 'resumen_mensual_' . now()->format('Ymd_His') . '.csv';

        return response()->stream(function () use ($meses) {
            $h = fopen('php://output', 'w');
            fputs($h, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($h, ['Mes', 'Ventas', 'Ingresos', 'Compras', 'Balance']);
            foreach ($meses as $m) {
                fputcsv($h, [
                    $m['label_largo'],
                    $m['ventas'],
                    number_format($m['ingresos'], 2, '.', ''),
                    number_format($m['compras'], 2, '.', ''),
                    number_format($m['balance'], 2, '.', ''),
                ]);
            }
            fclose($h);
        }, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
