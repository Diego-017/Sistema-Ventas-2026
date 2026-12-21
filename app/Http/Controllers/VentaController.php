<?php
namespace App\Http\Controllers;

use App\Models\{Venta, VentaItem, Producto, Cliente, Caja, Credito, Cotizacion, Usuario, AuditoriaActividad};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100])) $perPage = 25;

        $query = Venta::with(['cliente','usuario','vendedor','cajero','items.producto','caja.usuario','credito'])->latest('created_at');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function($b) use ($q) {
                $b->where('codigo', 'like', "%{$q}%")
                  ->orWhere('numero_control', 'like', "%{$q}%")
                  ->orWhereHas('cliente', fn($c) => $c->where('nombre', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->input('hasta'));
        }
        if ($request->filled('sucursal')) {
            $suc = $request->input('sucursal');
            $query->whereHas('caja', fn($c) => $c->where('sucursal', $suc));
        }
        if ($request->filled('estado')) {
            $est = $request->input('estado');
            if ($est === 'transmitido') {
                $query->where('estado_transmision', 'transmitido');
            } elseif ($est === 'no_transmitido') {
                $query->where(function($q) {
                    $q->whereNull('estado_transmision')->orWhere('estado_transmision', '!=', 'transmitido');
                });
            } else {
                $query->where('estado', $est);
            }
        }

        $sucursales = Caja::whereNotNull('sucursal')->distinct()->pluck('sucursal');
        if ($sucursales->isEmpty()) {
            $sucursales = collect(['LAS PALMERAS', 'Sucursal Central']);
        }

        $allowedSorts = ['id', 'created_at', 'numero_control', 'codigo', 'total', 'estado_transmision'];
        $sort = in_array($request->input('sort'), $allowedSorts) ? $request->input('sort') : 'created_at';
        $dir  = $request->input('dir') === 'asc' ? 'asc' : 'desc';
        $query->reorder($sort, $dir);

        $ventas = $query->paginate($perPage)->withQueryString();
        return view('ventas.index', compact('ventas', 'perPage', 'sucursales', 'sort', 'dir'));
    }

    public function nueva(Request $request)
    {
        // Marcar como vencidas las cotizaciones cuya vigencia ya terminó
        Cotizacion::where('estado', 'vigente')
            ->whereNotNull('valida_hasta')
            ->where('valida_hasta', '<', today())
            ->update(['estado' => 'vencida']);

        $clientes             = Cliente::orderBy('nombre')->get();
        $cajaAbierta          = Caja::abierta();
        $cotizacionesVigentes = Cotizacion::with(['cliente', 'items.producto'])
            ->where('estado', 'vigente')
            ->latest('created_at')
            ->limit(50)
            ->get();
        $preventas            = Venta::with(['cliente', 'items.producto'])
            ->where('estado', 'pendiente')
            ->latest('created_at')
            ->limit(30)
            ->get();
        $ventaRepetir         = $request->filled('repetir')
            ? Venta::with(['cliente', 'items.producto'])->find($request->integer('repetir'))
            : null;

        return view('ventas.nueva', compact('clientes', 'cajaAbierta', 'cotizacionesVigentes', 'preventas', 'ventaRepetir'));
    }

    public function store(Request $request)
    {
        $items = json_decode($request->input('items','[]'), true);
        if (empty($items)) return response()->json(['error'=>'Carrito vacío.'],422);

        // Validar stock
        foreach ($items as $item) {
            $p = Producto::find($item['producto_id'] ?? $item['id'] ?? null);
            if (!$p || $p->stock < $item['cantidad']) {
                $nombre = $item['nombre'] ?? 'producto';
                return response()->json(['error'=>"Stock insuficiente: {$nombre}"],422);
            }
        }

        $ventaId = null;
        $cotizacionProcesada = null;
        DB::transaction(function () use ($request, $items, &$ventaId, &$cotizacionProcesada) {
            $cliente = $request->filled('cliente_id') ? Cliente::find($request->input('cliente_id')) : null;

            // El precio de venta ya incluye el IVA (13%) integrado para que el cliente pague el precio exhibido.
            $descuento = (float) $request->input('descuento', 0);
            $montoBrutoTotal = collect($items)->sum(function($i) {
                return (float)($i['subtotal'] ?? ((float)$i['precio'] * (int)$i['cantidad']));
            });
            $montoConDescuento = max(0, $montoBrutoTotal - $descuento);

            // Separación de productos exentos y gravados
            $exenta = collect($items)->filter(fn($i) => !empty($i['exento']))->sum(fn($i) => (float)($i['subtotal'] ?? ((float)$i['precio'] * (int)$i['cantidad'])));
            $montoGravadoConIva = max(0, $montoConDescuento - $exenta);

            // Desglose fiscal de IVA 13% integrado: Base = Total / 1.13 | IVA = Total - Base
            $gravado = round($montoGravadoConIva / 1.13, 2);
            $impuesto = round($montoGravadoConIva - $gravado, 2);
            $subtotal = $gravado + $exenta;

            $percepcion = ($cliente && $cliente->aplica_percepcion) ? round($gravado * 0.01, 2) : 0;
            $retencion  = ($cliente && $cliente->retiene_iva)       ? round($gravado * 0.01, 2) : 0;

            // Total exacto a pagar (precio neto con IVA integrado)
            $total = max(0, $montoConDescuento + $percepcion - $retencion);
            $tipoPago = $request->input('tipo_venta','contado');
            $esPreventa = $request->input('estado') === 'pendiente';

            $venta = Venta::create([
                'codigo'       => ($esPreventa ? 'PREV-' : 'VTA-').strtoupper(uniqid()),
                'cliente_id'   => $cliente?->id,
                'usuario_id'   => $this->userId(),
                'caja_id'      => $esPreventa ? null : Caja::abierta()?->id,
                'subtotal'     => $subtotal,
                'descuento'    => $descuento,
                'impuesto'     => $impuesto,
                'venta_exenta' => $exenta,
                'percepcion'   => $percepcion,
                'retencion'    => $retencion,
                'total'        => $total,
                'metodo_pago'  => $request->input('metodo_pago','efectivo'),
                'tipo_venta'   => $tipoPago,
                'estado'       => $esPreventa ? 'pendiente' : 'completada',
                'notas'        => $request->input('notas'),
            ]);

            foreach ($items as $item) {
                VentaItem::create([
                    'venta_id'        => $venta->id,
                    'producto_id'     => $item['producto_id'] ?? $item['id'],
                    'nombre_producto' => $item['nombre'] ?? '',
                    'cantidad'        => (int)$item['cantidad'],
                    'precio_unitario' => (float)$item['precio'],
                    'descuento'       => (float)($item['descuento_item'] ?? 0),
                    'subtotal'        => (float)($item['subtotal'] ?? (float)$item['precio'] * (int)$item['cantidad']),
                ]);
                if (!$esPreventa) {
                    Producto::where('id',$item['producto_id'] ?? $item['id'])->decrement('stock',(int)$item['cantidad']);
                }
            }

            // Si es crédito, crear registro (usa los días de crédito propios del cliente si los tiene)
            if (!$esPreventa && $tipoPago === 'credito' && $venta->cliente_id) {
                $dias = $cliente?->dias_credito ?: 30;
                Credito::create([
                    'venta_id'         => $venta->id,
                    'cliente_id'       => $venta->cliente_id,
                    'usuario_id'       => $this->userId(),
                    'monto_total'      => $total,
                    'monto_pagado'     => 0,
                    'saldo'            => $total,
                    'estado'           => 'pendiente',
                    'fecha_vencimiento'=> now()->addDays($dias),
                    'notas'            => 'Venta a crédito: '.$venta->codigo,
                ]);
            }

            // Actualizar caja
            if (!$esPreventa && ($caja = Caja::abierta())) {
                $caja->increment('total_ventas', $total);
            }

            if (!$esPreventa && $request->filled('preventa_id')) {
                Venta::where('id', $request->input('preventa_id'))->where('estado', 'pendiente')->delete();
            }

            // Si la venta se facturó a partir de una cotización cargada en el POS,
            // convertirla automáticamente para que deje de aparecer como vigente.
            if (!$esPreventa && $request->filled('cotizacion_id')) {
                $cotizacion = Cotizacion::whereKey((int) $request->input('cotizacion_id'))
                    ->lockForUpdate()
                    ->first();

                if ($cotizacion) {
                    $estadoFinal = $cotizacion->estado;
                    if ($estadoFinal === 'vigente') {
                        if ($cotizacion->valida_hasta && $cotizacion->valida_hasta->lt(today())) {
                            $cotizacion->update(['estado' => 'vencida']);
                            $estadoFinal = 'vencida';
                        } else {
                            $cotizacion->update(['estado' => 'convertida']);
                            $estadoFinal = 'convertida';
                        }
                    }
                    $cotizacionProcesada = [
                        'id'     => $cotizacion->id,
                        'codigo' => $cotizacion->codigo,
                        'estado' => $estadoFinal,
                    ];
                }
            }

            $ventaId = $venta->id;
        });

        if ($request->expectsJson() || $request->ajax()) {
            $ventaEmitida = Venta::with(['cliente', 'usuario'])->find($ventaId);
            return response()->json([
                'ok' => true,
                'id' => $ventaId,
                'cotizacion' => $cotizacionProcesada,
                'venta' => $ventaEmitida ? [
                    'id'               => $ventaEmitida->id,
                    'codigo'           => $ventaEmitida->codigo,
                    'total'            => (float) $ventaEmitida->total,
                    'subtotal'         => (float) $ventaEmitida->subtotal,
                    'impuesto'         => (float) $ventaEmitida->impuesto,
                    'metodo_pago'      => $ventaEmitida->metodo_pago,
                    'tipo_venta'       => $ventaEmitida->tipo_venta,
                    'cliente_nombre'   => $ventaEmitida->cliente->nombre ?? 'Clientes Varios',
                    'cliente_email'    => $ventaEmitida->cliente->email ?? '',
                    'cliente_telefono' => $ventaEmitida->cliente->telefono ?? '',
                    'cajero_nombre'    => $ventaEmitida->usuario->nombre ?? 'Administrador',
                    'ticket_url'       => route('impresoras.ticket', $ventaEmitida->id) . '?embed=1',
                    'pdf_url'          => route('ventas.pdf', $ventaEmitida->id) . '?embed=1',
                    'json_dte_url'     => route('ventas.dte_json', $ventaEmitida->id),
                ] : null,
            ]);
        }
        $redirect = redirect()->route('ventas.ver', $ventaId)->with('success', 'Venta registrada correctamente.');
        if ($request->input('estado') !== 'pendiente') {
            $redirect->with('auto_print_venta', $ventaId);
        }
        return $redirect;
    }

    
    public function pdf(int $id, Request $request)
    {
        $venta = Venta::with(['cliente','usuario','items'])->findOrFail($id);
        $config = \App\Models\Configuracion::all_config();

        // Vista previa incrustada en el modal (iframe): se mantiene el HTML.
        if ($request->boolean('embed')) {
            return view('ventas.pdf', compact('venta','config'));
        }

        return PdfRenderer::fromView('ventas.pdf', compact('venta','config'), [
            'filename' => 'DTE-' . ($venta->codigo ?: $venta->id) . '.pdf',
        ]);
    }

    public function dteJson(int $id)
    {
        $venta  = Venta::with(['cliente', 'usuario', 'items'])->findOrFail($id);
        $config = \App\Models\Configuracion::all_config();

        $dte = [
            'identificacion' => [
                'version'           => 1,
                'ambiente'          => $config['dte_ambiente'] ?? '00',
                'tipoDte'           => ($venta->tipo_venta ?? '') === 'credito' ? '03' : '01',
                'numeroControl'     => 'DTE-01-' . ($config['dte_cod_establecimiento'] ?? 'S002') . ($config['dte_punto_venta'] ?? 'P001') . '-' . str_pad((string) $venta->id, 15, '0', STR_PAD_LEFT),
                'codigoGeneracion'  => strtoupper(md5($venta->codigo)),
                'fecEmi'            => optional($venta->created_at)->format('Y-m-d'),
                'horEmi'            => optional($venta->created_at)->format('H:i:s'),
                'tipoMoneda'        => $config['moneda'] ?? 'USD',
            ],
            'emisor' => [
                'nit'             => $config['nit'] ?? '',
                'nrc'             => $config['nrc'] ?? '',
                'nombre'          => $config['razon_social'] ?? ($config['nombre_negocio'] ?? 'Apex Technology'),
                'nombreComercial' => $config['nombre_negocio'] ?? 'Apex Technology',
                'telefono'        => $config['telefono'] ?? '',
                'correo'          => $config['email_negocio'] ?? '',
                'direccion'       => $config['direccion'] ?? '',
            ],
            'receptor' => [
                'nombre'   => $venta->cliente->nombre ?? 'Clientes Varios',
                'numDoc'   => $venta->cliente?->nit ?: ($venta->cliente?->dui ?: null),
                'nrc'      => $venta->cliente?->nrc ?? null,
                'telefono' => $venta->cliente?->telefono ?? null,
                'correo'   => $venta->cliente?->email ?? null,
            ],
            'cuerpoDocumento' => $venta->items->values()->map(fn ($it, $idx) => [
                'numItem'    => $idx + 1,
                'cantidad'   => (int) $it->cantidad,
                'descripcion'=> $it->nombre_producto,
                'precioUni'  => round((float) $it->precio_unitario, 2),
                'ventaGravada' => round((float) $it->subtotal, 2),
            ]),
            'resumen' => [
                'subTotal'            => round((float) $venta->subtotal, 2),
                'totalDescu'          => round((float) $venta->descuento, 2),
                'totalIva'            => round((float) $venta->impuesto, 2),
                'totalPagar'          => round((float) $venta->total, 2),
                'condicionOperacion'  => ($venta->tipo_venta ?? '') === 'credito' ? 2 : 1,
            ],
        ];

        return response()->streamDownload(function () use ($dte) {
            echo json_encode($dte, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $venta->codigo . '-DTE.json', ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public function show(int $id)
    {
        $venta = Venta::with(['cliente','usuario','items'])->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    public function anular(int $id)
    {
        $this->requireAdmin();
        $venta = Venta::with('items')->findOrFail($id);
        DB::transaction(function () use ($venta) {
            foreach ($venta->items as $item) {
                Producto::where('id',$item->producto_id)->increment('stock',$item->cantidad);
            }
            if ($caja = Caja::abierta()) {
                $caja->decrement('total_ventas', $venta->total);
            }
            $venta->update(['estado'=>'anulada']);
        });
        return response()->json(['ok'=>true]);
    }

    // ── Ventas por Vendedor ─────────────────────────────────
    private const META_VENDEDOR = 800.0;

    private const COMISIONES = [
        'efectivo'      => 0.025,
        'tarjeta'       => 0.030,
        'transferencia' => 0.015,
    ];

    private const TURNOS = [
        'matutino'   => ['nombre' => 'Matutino',   'horario' => '06:00 – 14:00', 'icono' => 'fa-sun'],
        'vespertino' => ['nombre' => 'Vespertino', 'horario' => '14:00 – 22:00', 'icono' => 'fa-cloud-sun'],
        'nocturno'   => ['nombre' => 'Nocturno',   'horario' => '22:00 – 06:00', 'icono' => 'fa-moon'],
    ];

    public function porVendedor(Request $request)
    {
        $this->requireAdmin();

        return view('ventas.por_vendedor', $this->datosPorVendedor($request));
    }

    public function porVendedorCsv(Request $request)
    {
        $this->requireAdmin();

        $datos = $this->datosPorVendedor($request);
        $archivo = 'ventas_por_vendedor_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($datos) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Vendedor', 'Turno', 'Período', 'Ventas', 'Tickets', 'Venta Total',
                'Promedio', 'Margen', 'Margen %', 'Comisiones', 'Anuladas',
                'Meta', '% Meta',
            ]);

            foreach ($datos['vendedores'] as $v) {
                fputcsv($out, [
                    $v['nombre'],
                    $v['turnoNombre'],
                    $datos['rangoLabel'],
                    $v['ventas'],
                    $v['tickets'],
                    number_format($v['total'], 2, '.', ''),
                    number_format($v['promedio'], 2, '.', ''),
                    number_format($v['margen'], 2, '.', ''),
                    number_format($v['margenPct'], 1, '.', ''),
                    number_format($v['comisiones'], 2, '.', ''),
                    $v['anuladas'],
                    number_format($v['meta'], 2, '.', ''),
                    number_format($v['metaPct'], 1, '.', ''),
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['Resumen del corte']);
            fputcsv($out, ['Ventas netas', number_format($datos['resumen']['total'], 2, '.', '')]);
            fputcsv($out, ['Operaciones', $datos['resumen']['tickets']]);
            fputcsv($out, ['Ticket promedio', number_format($datos['resumen']['ticketPromedio'], 2, '.', '')]);
            fputcsv($out, ['Comisiones', number_format($datos['resumen']['comisiones'], 2, '.', '')]);
            fputcsv($out, ['Anulaciones', $datos['resumen']['anuladas']]);

            fclose($out);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function porVendedorPdf(Request $request)
    {
        $this->requireAdmin();

        $datos = $this->datosPorVendedor($request);
        $config = \App\Models\Configuracion::all_config();

        return PdfRenderer::fromView('ventas.por_vendedor_pdf', array_merge($datos, compact('config')), [
            'filename' => 'ventas-por-vendedor.pdf',
        ]);
    }

    public function liquidarComisiones(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'vendedor_id' => 'required|integer|exists:usuarios,id',
            'monto'       => 'required|numeric|min:0',
            'periodo'     => 'nullable|string|max:150',
        ]);

        $vendedor = Usuario::findOrFail($data['vendedor_id']);
        $monto    = round((float) $data['monto'], 2);

        AuditoriaActividad::registrar(
            'Ventas',
            'Comisiones liquidadas',
            $vendedor->nombre . ' · ' . ($data['periodo'] ?: 'Período actual') . ' · $' . number_format($monto, 2),
            $monto
        );

        return back()->with('success', 'Comisiones liquidadas por $' . number_format($monto, 2) . ' a ' . $vendedor->nombre . '.');
    }

    /** Calcula todo lo que consume la pantalla de Ventas por Vendedor. */
    private function datosPorVendedor(Request $request): array
    {
        $hoy = now()->toDateString();

        $periodo = (string) $request->input('periodo', 'mes');
        if (!in_array($periodo, ['turno', 'dia', 'hora', 'semanal', 'mes', 'rango'], true)) {
            $periodo = 'mes';
        }

        $fecha = (string) $request->input('fecha', $hoy);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $fecha = $hoy;
        }

        $turno = (string) $request->input('turno', 'todos');
        if (!in_array($turno, ['todos', 'matutino', 'vespertino', 'nocturno'], true)) {
            $turno = 'todos';
        }

        $hora = (int) $request->input('hora', now()->format('G'));
        $hora = max(0, min(23, $hora));

        $horaDesde = (string) $request->input('hora_desde', '00:00');
        $horaHasta = (string) $request->input('hora_hasta', '23:59');
        if (!preg_match('/^\d{2}:\d{2}$/', $horaDesde)) $horaDesde = '00:00';
        if (!preg_match('/^\d{2}:\d{2}$/', $horaHasta)) $horaHasta = '23:59';

        $desdeInput = (string) $request->input('desde', '');
        $hastaInput = (string) $request->input('hasta', '');

        try {
            $base = Carbon::parse($fecha)->startOfDay();

            switch ($periodo) {
                case 'turno':
                    $inicio = Carbon::parse($fecha . ' ' . $horaDesde);
                    $fin    = Carbon::parse($fecha . ' ' . $horaHasta);
                    if ($fin->lessThanOrEqualTo($inicio)) $fin->addDay();
                    break;

                case 'dia':
                    $inicio = $base->copy()->startOfDay();
                    $fin    = $base->copy()->endOfDay();
                    break;

                case 'hora':
                    $inicio = $base->copy()->setTime($hora, 0, 0);
                    $fin    = $inicio->copy()->addHour()->subSecond();
                    break;

                case 'semanal':
                    $inicio = $base->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
                    $fin    = $inicio->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
                    break;

                case 'rango':
                    $inicio = $desdeInput !== '' ? Carbon::parse($desdeInput) : $base->copy()->startOfDay();
                    $fin    = $hastaInput !== '' ? Carbon::parse($hastaInput) : $base->copy()->endOfDay();
                    if ($fin->lessThan($inicio)) {
                        [$inicio, $fin] = [$fin, $inicio];
                    }
                    break;

                case 'mes':
                default:
                    $inicio = $base->copy()->startOfMonth();
                    $fin    = $base->copy()->endOfMonth();
                    break;
            }
        } catch (\Throwable $e) {
            $inicio = now()->startOfMonth();
            $fin    = now()->endOfMonth();
        }

        $ventas = Venta::with(['cliente', 'usuario', 'vendedor', 'items.producto'])
            ->whereBetween('created_at', [$inicio, $fin])
            ->orderBy('created_at')
            ->get();

        if ($turno !== 'todos') {
            $ventas = $ventas->filter(
                fn ($v) => $this->turnoDeHora((int) $v->created_at->format('G')) === $turno
            )->values();
        }

        $completadas = $ventas->where('estado', 'completada')->values();
        $anuladas    = $ventas->where('estado', 'anulada')->values();

        // Roster de vendedores activos + cualquier usuario con ventas en el período.
        $roster = Usuario::where('activo', 1)
            ->whereIn('rol', ['admin', 'vendedor'])
            ->orderBy('nombre')
            ->get()
            ->keyBy('id');

        foreach ($completadas as $v) {
            $sid = (int) ($v->vendedor_id ?: $v->usuario_id);
            if ($sid && !$roster->has($sid)) {
                $u = Usuario::find($sid);
                if ($u) $roster->put($sid, $u);
            }
        }

        $filas = [];
        foreach ($roster as $id => $u) {
            $filas[$id] = [
                'id'                => (int) $id,
                'nombre'            => $u->nombre,
                'email'             => $u->email ?? '',
                'ventas'            => 0,
                'tickets'           => 0,
                'total'             => 0.0,
                'promedio'          => 0.0,
                'margen'            => 0.0,
                'margenPct'         => 0.0,
                'comisiones'        => 0.0,
                'comisionPorMetodo' => [
                    'efectivo'      => ['monto' => 0.0, 'count' => 0],
                    'tarjeta'       => ['monto' => 0.0, 'count' => 0],
                    'transferencia' => ['monto' => 0.0, 'count' => 0],
                ],
                'descuentos'        => 0.0,
                'tasaDescuento'     => 0.0,
                'anuladas'          => 0,
                'anuladasMonto'     => 0.0,
                'meta'              => self::META_VENDEDOR,
                'metaPct'           => 0.0,
                'turnos'            => [],
                'turnoClave'        => null,
                'turnoNombre'       => 'Sin turno',
                'horario'           => '—',
            ];
        }

        foreach ($completadas as $v) {
            $sid = (int) ($v->vendedor_id ?: $v->usuario_id);
            if (!isset($filas[$sid])) continue;

            $metodo = (string) ($v->metodo_pago ?: 'efectivo');
            if (!isset($filas[$sid]['comisionPorMetodo'][$metodo])) $metodo = 'efectivo';

            $comision = (float) $v->total * (self::COMISIONES[$metodo] ?? 0.0);

            $filas[$sid]['ventas']++;
            $filas[$sid]['tickets']++;
            $filas[$sid]['total']      += (float) $v->total;
            $filas[$sid]['descuentos'] += (float) $v->descuento;
            $filas[$sid]['comisiones'] += $comision;
            $filas[$sid]['comisionPorMetodo'][$metodo]['monto'] += $comision;
            $filas[$sid]['comisionPorMetodo'][$metodo]['count']++;

            foreach ($v->items as $item) {
                $costo = (float) ($item->producto->precio_compra ?? 0);
                $filas[$sid]['margen'] += (float) $item->subtotal - ($costo * (int) $item->cantidad);
            }

            $tk = $this->turnoDeHora((int) $v->created_at->format('G'));
            $filas[$sid]['turnos'][$tk] = ($filas[$sid]['turnos'][$tk] ?? 0) + 1;
        }

        foreach ($anuladas as $v) {
            $sid = (int) ($v->vendedor_id ?: $v->usuario_id);
            if (!isset($filas[$sid])) continue;
            $filas[$sid]['anuladas']++;
            $filas[$sid]['anuladasMonto'] += (float) $v->total;
        }

        foreach ($filas as &$f) {
            $f['promedio']   = $f['ventas'] > 0 ? $f['total'] / $f['ventas'] : 0.0;
            $f['margenPct']  = $f['total'] > 0 ? ($f['margen'] / $f['total']) * 100 : 0.0;
            $f['tasaDescuento'] = ($f['total'] + $f['descuentos']) > 0
                ? ($f['descuentos'] / ($f['total'] + $f['descuentos'])) * 100
                : 0.0;
            $f['metaPct']    = $f['meta'] > 0 ? ($f['total'] / $f['meta']) * 100 : 0.0;

            if (!empty($f['turnos'])) {
                arsort($f['turnos']);
                $clave = array_key_first($f['turnos']);
                $f['turnoClave']  = $clave;
                $f['turnoNombre'] = self::TURNOS[$clave]['nombre'];
                $f['horario']     = self::TURNOS[$clave]['horario'];
            }
        }
        unset($f);

        // KPIs globales del corte (sin filtro de búsqueda de la tabla).
        $resumen = [
            'total'          => (float) $completadas->sum('total'),
            'tickets'        => $completadas->count(),
            'ticketPromedio' => 0.0,
            'comisiones'     => (float) collect($filas)->sum('comisiones'),
            'margen'         => (float) collect($filas)->sum('margen'),
            'margenPct'      => 0.0,
            'descuentos'     => (float) collect($filas)->sum('descuentos'),
            'tasaDescuento'  => 0.0,
            'anuladas'       => $anuladas->count(),
            'anuladasMonto'  => (float) $anuladas->sum('total'),
            'meta'           => self::META_VENDEDOR * max(1, count($filas)),
            'metaPct'        => 0.0,
            'vendedores'     => count($filas),
        ];

        $resumen['ticketPromedio'] = $resumen['tickets'] > 0 ? $resumen['total'] / $resumen['tickets'] : 0.0;
        $resumen['margenPct']      = $resumen['total'] > 0 ? ($resumen['margen'] / $resumen['total']) * 100 : 0.0;
        $resumen['tasaDescuento']  = ($resumen['total'] + $resumen['descuentos']) > 0
            ? ($resumen['descuentos'] / ($resumen['total'] + $resumen['descuentos'])) * 100
            : 0.0;
        $resumen['metaPct']        = $resumen['meta'] > 0 ? ($resumen['total'] / $resumen['meta']) * 100 : 0.0;

        // Búsqueda y orden de la tabla.
        $q = trim((string) $request->input('q', ''));
        $orden = (string) $request->input('orden', 'total');
        if (!in_array($orden, ['total', 'ventas', 'comisiones', 'nombre'], true)) {
            $orden = 'total';
        }

        $vendedores = collect($filas);

        if ($q !== '') {
            $vendedores = $vendedores->filter(
                fn ($v) => stripos($v['nombre'] . ' ' . $v['email'], $q) !== false
            );
        }

        $vendedores = $vendedores->sort(function ($a, $b) use ($orden) {
            return match ($orden) {
                'ventas'      => [$b['ventas'], $b['total']] <=> [$a['ventas'], $a['total']],
                'comisiones'  => $b['comisiones'] <=> $a['comisiones'],
                'nombre'      => strcasecmp($a['nombre'], $b['nombre']),
                default       => [$b['total'], $b['ventas']] <=> [$a['total'], $a['ventas']],
            };
        })->values()->all();

        // Vendedor seleccionado para la ficha lateral y los comprobantes.
        $seleccionadoId = (int) $request->input('vendedor', 0);
        $seleccionado = null;
        foreach ($vendedores as $v) {
            if ($v['id'] === $seleccionadoId) { $seleccionado = $v; break; }
        }
        if (!$seleccionado) {
            foreach ($vendedores as $v) {
                if ($v['ventas'] > 0) { $seleccionado = $v; break; }
            }
        }
        if (!$seleccionado && !empty($vendedores)) {
            $seleccionado = $vendedores[0];
        }

        $comprobantes = collect();
        if ($seleccionado) {
            $comprobantes = $completadas
                ->filter(fn ($v) => (int) ($v->vendedor_id ?: $v->usuario_id) === $seleccionado['id'])
                ->sortByDesc('created_at')
                ->take(6)
                ->values();
        }

        // Distribución por franjas de 3 horas.
        $franjas = [];
        for ($i = 0; $i < 8; $i++) {
            $desdeH = $i * 3;
            $hastaH = $desdeH + 3;
            $franjas[] = [
                'label' => str_pad((string) $desdeH, 2, '0', STR_PAD_LEFT) . '–' . str_pad((string) $hastaH, 2, '0', STR_PAD_LEFT),
                'desde' => $desdeH,
                'hasta' => $hastaH,
                'count' => 0,
                'total' => 0.0,
            ];
        }

        foreach ($completadas as $v) {
            $idx = intdiv((int) $v->created_at->format('G'), 3);
            if (!isset($franjas[$idx])) continue;
            $franjas[$idx]['count']++;
            $franjas[$idx]['total'] += (float) $v->total;
        }

        $maxFranja = max(1.0, max(array_column($franjas, 'total')));

        $vpBase = array_filter([
            'periodo'    => $periodo !== 'mes' ? $periodo : null,
            'fecha'      => $fecha !== $hoy ? $fecha : null,
            'turno'      => $turno !== 'todos' ? $turno : null,
            'hora'       => $periodo === 'hora' ? $hora : null,
            'desde'      => $periodo === 'rango' ? $desdeInput : null,
            'hasta'      => $periodo === 'rango' ? $hastaInput : null,
            'hora_desde' => $periodo === 'turno' && $horaDesde !== '00:00' ? $horaDesde : null,
            'hora_hasta' => $periodo === 'turno' && $horaHasta !== '23:59' ? $horaHasta : null,
            'vendedor'   => $seleccionado['id'] ?? null,
            'q'          => $q !== '' ? $q : null,
            'orden'      => $orden !== 'total' ? $orden : null,
        ], fn ($v) => $v !== null && $v !== '');

        $meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        $periodoTitulo = match ($periodo) {
            'turno'    => ($turno !== 'todos' ? 'Turno ' . self::TURNOS[$turno]['nombre'] : 'Todos los turnos') . ' · ' . $inicio->format('d/m/Y'),
            'dia'      => 'Día ' . $inicio->format('d/m/Y'),
            'hora'     => 'Hora ' . $inicio->format('H:00') . ' – ' . $inicio->copy()->addHour()->format('H:00'),
            'semanal'  => 'Semana del ' . $inicio->format('d/m') . ' al ' . $fin->format('d/m/Y'),
            'rango'    => 'Rango personalizado',
            default    => $meses[(int) $inicio->format('n')] . ' ' . $inicio->format('Y'),
        };

        return [
            'filtros' => [
                'periodo'    => $periodo,
                'fecha'      => $fecha,
                'turno'      => $turno,
                'hora'       => $hora,
                'desde'      => $periodo === 'rango' ? ($desdeInput ?: $inicio->format('Y-m-d\TH:i')) : '',
                'hasta'      => $periodo === 'rango' ? ($hastaInput ?: $fin->format('Y-m-d\TH:i')) : '',
                'hora_desde' => $horaDesde,
                'hora_hasta' => $horaHasta,
                'q'          => $q,
                'orden'      => $orden,
                'vendedor'   => $seleccionado['id'] ?? null,
            ],
            'vendedores'     => $vendedores,
            'resumen'        => $resumen,
            'seleccionado'   => $seleccionado,
            'comprobantes'   => $comprobantes,
            'franjas'        => $franjas,
            'maxFranja'      => $maxFranja,
            'turnos'         => self::TURNOS,
            'rangoLabel'     => $inicio->format('d/m/Y H:i') . ' – ' . $fin->format('d/m/Y H:i'),
            'periodoTitulo'  => $periodoTitulo,
            'vpBase'         => $vpBase,
            'metaVendedor'   => self::META_VENDEDOR,
            'comisionesTasa' => self::COMISIONES,
        ];
    }

    /** Turno al que pertenece una hora del día. */
    private function turnoDeHora(int $hora): string
    {
        if ($hora >= 6 && $hora < 14) return 'matutino';
        if ($hora >= 14 && $hora < 22) return 'vespertino';
        return 'nocturno';
    }
}
