<?php

namespace App\Http\Controllers;

use App\Models\{Venta, Producto, Caja, Compra, Credito, Cotizacion, CorteCaja, Gasto, Usuario, Categoria, Proveedor, Cliente};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periodo = $request->get('periodo', 'hoy');
        if (!in_array($periodo, ['hoy', '7d', 'mes'])) {
            $periodo = 'hoy';
        }

        // Rango de fechas actual y anterior para comparativa real
        if ($periodo === 'hoy') {
            $start = today()->startOfDay();
            $end   = now();
            $prevStart = today()->subDay()->startOfDay();
            $prevEnd   = today()->subDay()->endOfDay();
            $periodoLabel = 'Hoy';
        } elseif ($periodo === '7d') {
            $start = now()->subDays(6)->startOfDay();
            $end   = now();
            $prevStart = now()->subDays(13)->startOfDay();
            $prevEnd   = now()->subDays(7)->endOfDay();
            $periodoLabel = 'Últimos 7 días';
        } else {
            $start = now()->startOfMonth();
            $end   = now();
            $prevStart = now()->subMonth()->startOfMonth();
            $prevEnd   = now()->subMonth()->endOfMonth();
            $periodoLabel = 'Este mes';
        }

        // 1. KPI Ventas del período (una sola consulta para total y cantidad)
        $ventasStats = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad')
            ->first();
        $ventasPeriodo = (float) ($ventasStats->total ?? 0);
        $cantVentasPeriodo = (int) ($ventasStats->cantidad ?? 0);
        $ticketPromedio = $cantVentasPeriodo > 0 ? ($ventasPeriodo / $cantVentasPeriodo) : 0;

        $ventasPrev = (float) Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->sum('total');
        $variacionVentas = $ventasPrev > 0
            ? round((($ventasPeriodo - $ventasPrev) / $ventasPrev) * 100, 1)
            : ($ventasPeriodo > 0 ? 100.0 : 0.0);

        // 2. KPI Margen Estimado del período (IVA 13% incluido en precio_unitario)
        $margenPeriodo = (float) (DB::table('venta_items as vi')
            ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
            ->leftJoin('productos as p', 'vi.producto_id', '=', 'p.id')
            ->where('v.estado', 'completada')
            ->whereBetween('v.created_at', [$start, $end])
            ->selectRaw('SUM(((vi.precio_unitario / 1.13) - COALESCE(p.precio_compra, 0)) * vi.cantidad) as margen')
            ->value('margen') ?? 0);

        $baseNetaPeriodo = $ventasPeriodo > 0 ? ($ventasPeriodo / 1.13) : 0;
        $rentabilidadPct = $baseNetaPeriodo > 0 ? round(($margenPeriodo / $baseNetaPeriodo) * 100, 1) : 0;

        // 3. KPI Compras del período y Créditos por cobrar
        $comprasStats = Compra::where('estado', 'completada')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad')
            ->first();
        $comprasPeriodo = (float) ($comprasStats->total ?? 0);
        $cantComprasPeriodo = (int) ($comprasStats->cantidad ?? 0);

        $creditosPorEstado = Credito::whereIn('estado', ['pendiente', 'vencido'])
            ->selectRaw('estado, COUNT(*) as cantidad, COALESCE(SUM(saldo), 0) as saldo')
            ->groupBy('estado')
            ->get()
            ->keyBy('estado');
        $saldoPorCobrar = (float) $creditosPorEstado->sum('saldo');
        $creditosActivos = (int) $creditosPorEstado->sum('cantidad');
        $creditosVencidos = (int) ($creditosPorEstado['vencido']->cantidad ?? 0);

        // 4. KPI Atención Requerida (Stock bajo, Descuadres recientes, Cotizaciones)
        $stockBajo = Producto::activo()->lowStock()->with('categoria')->get();
        $descuadresRecientes = CorteCaja::with('caja')
            ->where('diferencia', '<', -0.01)
            ->where('created_at', '>=', now()->subDays(7))
            ->latest('created_at')
            ->get();
        $cotizacionesVigentes = Cotizacion::where('estado', 'vigente')->count();
        $atencionTotal = $stockBajo->count() + $descuadresRecientes->count();

        // Resumen de inventario para el panel de Stock
        $totalSkus = Producto::count();
        $costoInventario = (float) (Producto::selectRaw('COALESCE(SUM(stock * precio_compra), 0) as costo')->value('costo') ?? 0);

        // 5. Gráfica Rendimiento Financiero (Ventas vs Compras y Margen)
        $chartLabels = [];
        $chartVentas = [];
        $chartCompras = [];
        $chartMargen = [];

        if ($periodo === 'hoy') {
            $ventasPorHora = Venta::where('estado', 'completada')
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('HOUR(created_at) as h, SUM(total) as total')
                ->groupBy('h')->pluck('total', 'h');

            $comprasPorHora = Compra::where('estado', 'completada')
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('HOUR(created_at) as h, SUM(total) as total')
                ->groupBy('h')->pluck('total', 'h');

            $margenPorHora = DB::table('venta_items as vi')
                ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
                ->leftJoin('productos as p', 'vi.producto_id', '=', 'p.id')
                ->where('v.estado', 'completada')
                ->whereBetween('v.created_at', [$start, $end])
                ->selectRaw('HOUR(v.created_at) as h, SUM(((vi.precio_unitario / 1.13) - COALESCE(p.precio_compra, 0)) * vi.cantidad) as margen')
                ->groupBy('h')->pluck('margen', 'h');

            for ($h = 7; $h <= 20; $h++) {
                $chartLabels[]  = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $chartVentas[]  = round((float) ($ventasPorHora[$h] ?? 0), 2);
                $chartCompras[] = round((float) ($comprasPorHora[$h] ?? 0), 2);
                $chartMargen[]  = round((float) ($margenPorHora[$h] ?? 0), 2);
            }
        } else {
            $dias = $periodo === '7d' ? 6 : (now()->day - 1);
            $ventasPorDia = Venta::where('estado', 'completada')
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('DATE(created_at) as d, SUM(total) as total')
                ->groupBy('d')->pluck('total', 'd');

            $comprasPorDia = Compra::where('estado', 'completada')
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('DATE(created_at) as d, SUM(total) as total')
                ->groupBy('d')->pluck('total', 'd');

            $margenPorDia = DB::table('venta_items as vi')
                ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
                ->leftJoin('productos as p', 'vi.producto_id', '=', 'p.id')
                ->where('v.estado', 'completada')
                ->whereBetween('v.created_at', [$start, $end])
                ->selectRaw('DATE(v.created_at) as d, SUM(((vi.precio_unitario / 1.13) - COALESCE(p.precio_compra, 0)) * vi.cantidad) as margen')
                ->groupBy('d')->pluck('margen', 'd');

            for ($i = $dias; $i >= 0; $i--) {
                $fecha = now()->subDays($i)->toDateString();
                $chartLabels[]  = now()->subDays($i)->format('d/m');
                $chartVentas[]  = round((float) ($ventasPorDia[$fecha] ?? 0), 2);
                $chartCompras[] = round((float) ($comprasPorDia[$fecha] ?? 0), 2);
                $chartMargen[]  = round((float) ($margenPorDia[$fecha] ?? 0), 2);
            }
        }

        // 6. Ingresos por Método de Pago (datos reales de la tabla ventas)
        $metodosRaw = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('metodo_pago, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy('metodo_pago')
            ->get()
            ->keyBy('metodo_pago');

        $metodosPago = [
            'efectivo'      => ['label' => 'Efectivo',      'cantidad' => (int) ($metodosRaw['efectivo']->cantidad ?? 0),      'total' => (float) ($metodosRaw['efectivo']->total ?? 0)],
            'tarjeta'       => ['label' => 'Tarjeta',       'cantidad' => (int) ($metodosRaw['tarjeta']->cantidad ?? 0),       'total' => (float) ($metodosRaw['tarjeta']->total ?? 0)],
            'transferencia' => ['label' => 'Transferencia', 'cantidad' => (int) ($metodosRaw['transferencia']->cantidad ?? 0), 'total' => (float) ($metodosRaw['transferencia']->total ?? 0)],
            'credito'       => ['label' => 'Crédito',       'cantidad' => (int) ($metodosRaw['credito']->cantidad ?? 0),       'total' => (float) ($metodosRaw['credito']->total ?? 0)],
        ];

        // 7. Cajas y Turnos en Vivo (último corte por caja, sin window functions)
        $caja = Caja::abierta();
        $cajasVivo = Caja::with('usuario')->orderBy('id')->limit(4)->get();
        foreach ($cajasVivo as $cajaVivo) {
            $cajaVivo->setRelation(
                'cortes',
                CorteCaja::where('caja_id', $cajaVivo->id)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(1)
                    ->get()
            );
        }

        // 8. Últimas Ventas
        $ultimasVentas = Venta::with(['cliente', 'usuario'])
            ->where('estado', 'completada')
            ->latest('created_at')
            ->limit(8)
            ->get();

        // 9. Top Productos más vendidos en el período
        $topProductos = DB::table('venta_items as vi')
            ->join('ventas as v', 'vi.venta_id', '=', 'v.id')
            ->leftJoin('productos as p', 'vi.producto_id', '=', 'p.id')
            ->leftJoin('categorias as c', 'p.categoria_id', '=', 'c.id')
            ->where('v.estado', 'completada')
            ->whereBetween('v.created_at', [$start, $end])
            ->selectRaw('vi.producto_id, vi.nombre_producto, COALESCE(c.nombre, "General") as categoria, COALESCE(p.stock, 0) as stock_actual, SUM(vi.cantidad) as total_vendido, SUM(vi.subtotal) as ingresos')
            ->groupBy('vi.producto_id', 'vi.nombre_producto', 'c.nombre', 'p.stock')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        // 9b. Top Clientes del período (incluye ventas de mostrador / Público General)
        $topClientes = DB::table('ventas as v')
            ->leftJoin('clientes as c', 'v.cliente_id', '=', 'c.id')
            ->where('v.estado', 'completada')
            ->whereBetween('v.created_at', [$start, $end])
            ->selectRaw("COALESCE(v.cliente_id, 0) as cliente_key, COALESCE(c.nombre, 'Público General') as nombre, COUNT(*) as compras, COALESCE(SUM(v.total), 0) as total")
            ->groupByRaw("COALESCE(v.cliente_id, 0), COALESCE(c.nombre, 'Público General')")
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $totalClientes = Cliente::count();
        $ventasMostrador = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN cliente_id IS NULL THEN 1 ELSE 0 END) as mostrador')
            ->first();
        $clientesAtendidos = (int) DB::table('ventas')
            ->where('estado', 'completada')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('COUNT(DISTINCT COALESCE(cliente_id, 0)) as n')
            ->value('n');
        $pctMostrador = ($ventasMostrador->total ?? 0) > 0
            ? (int) round((($ventasMostrador->mostrador ?? 0) / $ventasMostrador->total) * 100)
            : 0;

        // 10. Supervisión de Actividad Reciente (Cortes, Movimientos de Caja, Ventas)
        $actividades = collect();

        foreach (CorteCaja::with(['usuario', 'caja'])->latest('created_at')->limit(5)->get() as $corte) {
            $dif = (float) $corte->diferencia;
            $estadoTxt = abs($dif) < 0.01 ? 'Estado: Cuadrada · Diferencia $0.00' : 'Estado: Con descuadre · Requiere revisión';
            $actividades->push([
                'fecha'   => $corte->created_at,
                'usuario' => $corte->usuario->nombre ?? 'Sistema',
                'modulo'  => 'Corte de Caja' . (isset($corte->caja->nombre) ? ' · ' . $corte->caja->nombre : ''),
                'filtro'  => 'cortes',
                'accion'  => 'Arqueo y conciliación',
                'detalle' => $estadoTxt,
                'monto'   => $dif,
                'tipo'    => abs($dif) < 0.01 ? 'neutral' : ($dif < 0 ? 'negativo' : 'positivo'),
            ]);
        }

        foreach (Gasto::with(['usuario', 'caja'])->latest('created_at')->limit(5)->get() as $gasto) {
            $esIngreso = $gasto->tipo === 'ingreso';
            $actividades->push([
                'fecha'   => $gasto->created_at,
                'usuario' => $gasto->usuario->nombre ?? 'Sistema',
                'modulo'  => 'Movimientos Caja',
                'filtro'  => 'movimientos',
                'accion'  => $esIngreso ? 'Registro de ingreso' : 'Registro de ' . $gasto->tipo,
                'detalle' => $gasto->concepto,
                'monto'   => $esIngreso ? (float) $gasto->monto : -(float) $gasto->monto,
                'tipo'    => $esIngreso ? 'positivo' : 'negativo',
            ]);
        }

        foreach ($ultimasVentas->take(5) as $v) {
            $actividades->push([
                'fecha'   => $v->created_at,
                'usuario' => $v->usuario->nombre ?? 'Sistema',
                'modulo'  => 'Ventas',
                'filtro'  => 'ventas',
                'accion'  => 'Venta ' . $v->codigo,
                'detalle' => ($v->cliente->nombre ?? 'Clientes Varios') . ' · ' . ucfirst($v->metodo_pago),
                'monto'   => (float) $v->total,
                'tipo'    => 'positivo',
            ]);
        }

        $actividadesSupervision = $actividades->sortByDesc('fecha')->take(10)->values();

        // Compartir conteos con el layout para evitar consultas duplicadas en el menú
        View::share('layoutStockBajoCount', $stockBajo->count());
        View::share('layoutCreditosVencidos', $creditosVencidos);

        return view('inicio.index', compact(
            'periodo',
            'periodoLabel',
            'ventasPeriodo',
            'cantVentasPeriodo',
            'ticketPromedio',
            'variacionVentas',
            'margenPeriodo',
            'rentabilidadPct',
            'comprasPeriodo',
            'cantComprasPeriodo',
            'saldoPorCobrar',
            'creditosActivos',
            'creditosVencidos',
            'stockBajo',
            'descuadresRecientes',
            'cotizacionesVigentes',
            'atencionTotal',
            'chartLabels',
            'chartVentas',
            'chartCompras',
            'chartMargen',
            'metodosPago',
            'caja',
            'cajasVivo',
            'ultimasVentas',
            'topProductos',
            'actividadesSupervision',
            'totalSkus',
            'costoInventario',
            'ventasPrev',
            'topClientes',
            'totalClientes',
            'clientesAtendidos',
            'pctMostrador'
        ));
    }

    /**
     * Página aparte para Contenido del Sistema (Imagen 1)
     */
    public function contenidoSistema()
    {
        $this->requireAdmin();

        $totalUsuarios    = Usuario::count();
        $totalRoles       = Usuario::distinct('rol')->count('rol') ?: 2;
        $totalCategorias  = Categoria::count();
        $totalProductos   = Producto::count();
        $totalProveedores = Proveedor::count();
        $totalCompras     = Compra::count();

        return view('inicio.contenido_sistema', compact(
            'totalUsuarios',
            'totalRoles',
            'totalCategorias',
            'totalProductos',
            'totalProveedores',
            'totalCompras'
        ));
    }
}
