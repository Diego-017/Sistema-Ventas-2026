<?php

namespace App\Http\Controllers;

use App\Models\{Caja, Gasto, CorteCaja, Venta, Usuario, Configuracion};
use App\Support\PdfRenderer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CajaController extends Controller
{
    private const TURNOS = [
        'Turno 1 · Matutino (06:00–14:00)',
        'Turno 2 · Vespertino (14:00–22:00)',
        'Turno 3 · Nocturno (22:00–06:00)',
        'Turno Completo (08:00–18:00)',
    ];

    /**
     * Administrar Cajas fusionado con Corte de Caja:
     * Redirige directamente al panel unificado 'Administrar Corte'
     */
    public function index()
    {
        return redirect()->route('caja.administrar_corte');
    }

    /**
     * Página dedicada para Apertura de Caja y Turno.
     * La apertura ahora se realiza directamente en el panel principal.
     */
    public function formApertura(Request $request)
    {
        return redirect()->route('caja.administrar_corte', array_filter([
            'sucursal' => $request->get('sucursal'),
            'caja_id'  => $request->get('caja_id'),
        ]));
    }

    /**
     * Panel Principal Unificado: Administrar Corte
     */
    public function administrarCorte(Request $request)
    {
        [$sucursales, $sucursalSeleccionada, $cajas, $cajaActual, $cajaAbierta, $cajasTodas] = $this->contextoCaja($request);

        $esPropietarioCaja = $cajaActual && (int) $cajaActual->usuario_id === $this->userId();
        $resumen = null;
        if ($cajaActual && $cajaActual->estado === 'abierta') {
            $resumen = $this->resumenCaja($cajaActual);
        }

        $ultimoCorte  = $cajaActual ? $cajaActual->cortes()->with('usuario')->orderByDesc('id')->first() : null;
        $ultimoCierre = null;
        if ($cajaActual) {
            $ultimoCierre = $cajaActual->cortes()->with('usuario')->where('tipo_corte', 'z')->orderByDesc('id')->first()
                ?? $ultimoCorte;
        }

        $cortesRecientes = CorteCaja::with(['usuario', 'caja'])->orderByDesc('id')->limit(7)->get();
        $cortesCount     = CorteCaja::count();
        $movimientosQuery = $cajaActual
            ? Gasto::with('usuario')->where('caja_id', $cajaActual->id)
            : null;
        if ($movimientosQuery && $cajaActual->abierta_at) {
            $movimientosQuery->where('created_at', '>=', $cajaActual->abierta_at);
            if ($cajaActual->estado === 'cerrada' && $cajaActual->cerrada_at) {
                $movimientosQuery->where('created_at', '<=', $cajaActual->cerrada_at);
            }
        }
        $movimientos      = $movimientosQuery ? $movimientosQuery->orderByDesc('id')->get() : collect();
        $movimientosCount = $movimientos->count();
        $cajeros = Usuario::where('activo', 1)->orderBy('nombre')->get(['id', 'nombre', 'rol']);

        $ticket = null;
        if ($request->filled('ticket')) {
            $corteTicket = CorteCaja::with(['caja', 'usuario'])->find($request->ticket);
            if ($corteTicket) {
                $ticket = $this->ticketData($corteTicket);
            }
        }

        $turnos = self::TURNOS;
        $tab = 'administrar';

        return view('caja.corte_admin', compact(
            'sucursales', 'sucursalSeleccionada', 'cajas', 'cajaActual', 'cajaAbierta',
            'esPropietarioCaja', 'resumen', 'ultimoCorte', 'ultimoCierre', 'cortesRecientes',
            'cortesCount', 'movimientos', 'movimientosCount', 'cajeros', 'turnos', 'ticket', 'tab'
        ));
    }

    /**
     * Formulario "Realizar Corte" (Corte Caja / Corte X / Corte Z)
     */
    public function formCorte(Request $request)
    {
        [$sucursales, $sucursalSeleccionada, $cajas, $cajaActual, $cajaAbierta, $cajasTodas] = $this->contextoCaja($request);

        $ticket = null;
        $ticketCorte = null;
        if ($request->filled('ticket')) {
            $ticketCorte = CorteCaja::with(['caja', 'usuario'])->find($request->ticket);
            if ($ticketCorte) {
                $ticket = $this->ticketData($ticketCorte);
                $cajaActual = $cajasTodas->firstWhere('id', $ticketCorte->caja_id) ?? $cajaActual;
                if ($cajaActual) {
                    $sucursalSeleccionada = $cajaActual->sucursal ?? $sucursalSeleccionada;
                    $cajas = $cajasTodas->where('sucursal', $sucursalSeleccionada)->values();
                    if ($cajas->isEmpty()) {
                        $cajas = $cajasTodas;
                    }
                }
            }
        }

        $abierta = $cajaActual && $cajaActual->estado === 'abierta';
        $esPropietarioCaja = $cajaActual && (int) $cajaActual->usuario_id === $this->userId();
        $resumen = $abierta ? $this->resumenCaja($cajaActual) : null;

        $tipo = (string) $request->get('tipo', 'caja');
        if (!in_array($tipo, ['caja', 'x', 'z'], true)) {
            $tipo = 'caja';
        }

        $cortesCount      = CorteCaja::count();
        $movimientosCount = 0;
        if ($cajaActual) {
            $mq = Gasto::where('caja_id', $cajaActual->id);
            if ($cajaActual->abierta_at) {
                $mq->where('created_at', '>=', $cajaActual->abierta_at);
                if ($cajaActual->estado === 'cerrada' && $cajaActual->cerrada_at) {
                    $mq->where('created_at', '<=', $cajaActual->cerrada_at);
                }
            }
            $movimientosCount = $mq->count();
        }
        $cajeros          = Usuario::where('activo', 1)->orderBy('nombre')->get(['id', 'nombre', 'rol']);
        $turnos           = self::TURNOS;
        $tab              = 'realizar';
        $empresa          = Configuracion::get('nombre_negocio', 'Apex Technnology');

        return view('caja.realizar_corte', compact(
            'sucursales', 'sucursalSeleccionada', 'cajas', 'cajaActual', 'cajaAbierta',
            'esPropietarioCaja', 'resumen', 'tipo', 'cortesCount', 'movimientosCount',
            'cajeros', 'turnos', 'ticket', 'ticketCorte', 'tab', 'empresa'
        ));
    }

    /**
     * Guardar un corte (Corte Caja / Corte X / Corte Z) y emitir ticket.
     */
    public function guardarCorte(Request $request)
    {
        $request->validate([
            'caja_id'         => 'required|integer|exists:cajas,id',
            'tipo_corte'      => 'required|in:caja,x,z',
            'fecha'           => 'nullable|date',
            'efectivo_contado'=> 'nullable|numeric|min:0',
            'notas'           => 'nullable|string|max:1000',
            'denominaciones'  => 'nullable|array',
        ]);

        $caja = Caja::findOrFail($request->caja_id);

        if ($caja->estado !== 'abierta') {
            return redirect()->route('caja.administrar_corte', ['caja_id' => $caja->id])
                ->with('error', 'La caja seleccionada no está abierta. No se puede realizar el corte.');
        }

        if ((int) $caja->usuario_id !== $this->userId()) {
            $cajeroNombre = $caja->usuario ? $caja->usuario->nombre : 'otro usuario';
            return redirect()->route('caja.administrar_corte', ['caja_id' => $caja->id])
                ->with('error', "ACCESO DENEGADO: Esta caja fue abierta por '{$cajeroNombre}'. Solo dicho cajero puede realizar el corte o cierre de caja.");
        }

        $tipo    = (string) $request->tipo_corte;
        $resumen = $this->resumenCaja($caja);

        if ($tipo === 'caja') {
            $contado    = $request->filled('efectivo_contado')
                ? round((float) $request->efectivo_contado, 2)
                : $resumen['esperado'];
            $diferencia = round($contado - $resumen['esperado'], 2);
        } else {
            // Corte X / Corte Z: el efectivo en caja se reinicia a $0.00
            $contado    = 0.0;
            $diferencia = 0.0;
        }

        $prefijo = match ($tipo) {
            'x'     => 'CTX',
            'z'     => 'CTZ',
            default => 'CTC',
        };

        $denoms = $request->input('denominaciones');
        $corte = null;

        DB::transaction(function () use ($request, $caja, $tipo, $prefijo, $resumen, $contado, $diferencia, $denoms, &$corte) {
            $corte = new CorteCaja([
                'caja_id'              => $caja->id,
                'usuario_id'           => $this->userId(),
                'sucursal'             => $caja->sucursal ?? 'LAS PALMERAS',
                'turno'                => $caja->turno_label,
                'tipo_corte'           => $tipo,
                'efectivo_esperado'    => $resumen['esperado'],
                'efectivo_contado'     => $contado,
                'diferencia'           => $diferencia,
                'ventas_efectivo'      => $resumen['efectivo'],
                'ventas_tarjeta'       => $resumen['tarjeta'],
                'ventas_transferencia' => $resumen['transferencia'],
                'ventas_credito'       => $resumen['credito'],
                'fondo_inicial'        => $resumen['fondo'],
                'entradas_caja'        => $resumen['entradas'],
                'retiros_caja'         => $resumen['retiros'],
                'total_ventas'         => $resumen['total'],
                'subtotal'             => $resumen['subtotal'],
                'iva'                  => $resumen['iva'],
                'total_documentos'     => $resumen['docs'],
                'otros_pagos'          => $resumen['otros'],
                'denominaciones'       => $denoms ? json_encode($denoms) : null,
                'notas'                => $request->notas,
            ]);

            $fechaBase = $request->filled('fecha') ? Carbon::parse($request->fecha) : now();
            $corte->created_at = $fechaBase->copy()->setTimeFrom(now());
            $corte->save();

            // Folio consecutivo con base en el ID del corte
            $corte->folio = $prefijo . '-' . str_pad((string) $corte->id, 5, '0', STR_PAD_LEFT);
            $corte->saveQuietly();

            if ($tipo === 'z') {
                $caja->update([
                    'monto_cierre'  => $contado,
                    'total_ventas'  => $resumen['total'],
                    'total_gastos'  => $resumen['retiros'],
                    'estado'        => 'cerrada',
                    'cerrada_at'    => now(),
                    'notas_cierre'  => $request->notas,
                ]);
            }
        });

        $mensaje = match ($tipo) {
            'x'     => "Corte X registrado correctamente. Folio {$corte->folio_formateado}.",
            'z'     => "Corte Z finalizado. Caja cerrada con éxito. Folio {$corte->folio_formateado}.",
            default => "Corte Caja registrado correctamente. Folio {$corte->folio_formateado}.",
        };

        return redirect()
            ->route('caja.administrar_corte', ['caja_id' => $caja->id])
            ->with('success', $mensaje)
            ->with('corte_destacado', $corte->id)
            ->with('auto_open_ticket', $corte->id);
    }

    /**
     * Procesar Apertura de Caja
     */
    public function abrir(Request $request)
    {
        $cajaAbierta = Caja::abierta();
        if ($cajaAbierta) {
            $cajeroNombre = $cajaAbierta->usuario ? $cajaAbierta->usuario->nombre : 'otro usuario';
            return redirect()->route('caja.administrar_corte', ['caja_id' => $cajaAbierta->id])
                ->with('error', "Actualmente ya existe una caja abierta ('{$cajaAbierta->nombre}') asignada a {$cajeroNombre}. Debe cerrarse antes de realizar una nueva apertura.");
        }

        $request->validate([
            'monto_apertura' => 'required|numeric|min:0',
            'nombre'         => 'nullable|string|max:100',
            'sucursal'       => 'nullable|string|max:150',
            'turno'          => 'nullable|string|max:60',
            'notas_apertura' => 'nullable|string|max:500',
            'usuario_id'     => 'nullable|integer|exists:usuarios,id',
        ]);

        $usuarioId = $request->filled('usuario_id') ? (int) $request->usuario_id : $this->userId();

        $caja = null;
        if ($request->filled('caja_id')) {
            $caja = Caja::find($request->caja_id);
        }

        if (!$caja) {
            $caja = Caja::create([
                'nombre'          => $request->nombre ?? 'Caja Principal',
                'sucursal'        => $request->sucursal ?? 'LAS PALMERAS',
                'turno'           => $request->turno ?? self::TURNOS[0],
                'usuario_id'      => $usuarioId,
                'monto_apertura'  => $request->monto_apertura,
                'estado'          => 'abierta',
                'abierta_at'      => now(),
                'notas_apertura'  => $request->notas_apertura,
            ]);
        } else {
            $caja->update([
                'sucursal'        => $request->sucursal ?? $caja->sucursal ?? 'LAS PALMERAS',
                'turno'           => $request->turno ?? self::TURNOS[0],
                'usuario_id'      => $usuarioId,
                'monto_apertura'  => $request->monto_apertura,
                'monto_cierre'    => null,
                'total_ventas'    => 0,
                'total_gastos'    => 0,
                'estado'          => 'abierta',
                'abierta_at'      => now(),
                'cerrada_at'      => null,
                'notas_apertura'  => $request->notas_apertura,
                'notas_cierre'    => null,
            ]);
        }

        return redirect()->route('caja.administrar_corte', ['caja_id' => $caja->id])
            ->with('success', "Apertura realizada en {$caja->nombre} con $" . number_format((float) $caja->monto_apertura, 2) . '.');
    }

    /**
     * Procesar Cierre de Caja (Corte Z) — compatibilidad con formularios anteriores.
     */
    public function cerrar(Request $request)
    {
        $caja = Caja::abierta();
        if (!$caja) {
            return redirect()->route('caja.administrar_corte')
                ->with('error', 'No hay ninguna caja abierta para cerrar.');
        }

        if ((int) $caja->usuario_id !== $this->userId()) {
            $cajeroNombre = $caja->usuario ? $caja->usuario->nombre : 'otro usuario';
            return redirect()->route('caja.administrar_corte')
                ->with('error', "ACCESO DENEGADO: Esta caja fue abierta por '{$cajeroNombre}'. Solo dicho cajero puede realizar el cierre o corte de caja.");
        }

        $request->validate([
            'monto_cierre' => 'required|numeric|min:0',
        ]);

        $resumen    = $this->resumenCaja($caja);
        $esperado   = $resumen['esperado'];
        $contado    = (float) $request->monto_cierre;
        $diferencia = $contado - $esperado;

        DB::transaction(function () use ($caja, $request, $esperado, $contado, $diferencia, $resumen) {
            $corte = new CorteCaja([
                'caja_id'              => $caja->id,
                'usuario_id'           => $this->userId(),
                'sucursal'             => $caja->sucursal ?? 'LAS PALMERAS',
                'turno'                => $caja->turno_label,
                'tipo_corte'           => 'z',
                'efectivo_esperado'    => $esperado,
                'efectivo_contado'     => $contado,
                'diferencia'           => $diferencia,
                'ventas_efectivo'      => $resumen['efectivo'],
                'ventas_tarjeta'       => $resumen['tarjeta'],
                'ventas_transferencia' => $resumen['transferencia'],
                'ventas_credito'       => $resumen['credito'],
                'fondo_inicial'        => $resumen['fondo'],
                'entradas_caja'        => $resumen['entradas'],
                'retiros_caja'         => $resumen['retiros'],
                'total_ventas'         => $resumen['total'],
                'subtotal'             => $resumen['subtotal'],
                'iva'                  => $resumen['iva'],
                'total_documentos'     => $resumen['docs'],
                'otros_pagos'          => $resumen['otros'],
                'denominaciones'       => $request->denominaciones ? json_encode($request->denominaciones) : null,
                'notas'                => $request->notas_cierre,
            ]);
            $corte->save();
            $corte->folio = 'CTZ-' . str_pad((string) $corte->id, 5, '0', STR_PAD_LEFT);
            $corte->saveQuietly();

            $caja->update([
                'monto_cierre' => $contado,
                'total_ventas' => $resumen['total'],
                'total_gastos' => $resumen['retiros'],
                'estado'       => 'cerrada',
                'cerrada_at'   => now(),
                'notas_cierre' => $request->notas_cierre,
            ]);
        });

        return redirect()->route('caja.administrar_corte')
            ->with('success', 'Corte Z finalizado correctamente. Caja cerrada con éxito.');
    }

    /**
     * Corte X (Lectura de Turno Parcial) — vista de impresión directa.
     */
    public function corteX(int $id)
    {
        $caja = Caja::with(['usuario', 'ventas' => function ($q) use ($id) {
            $q->where('estado', 'completada');
            $c = Caja::find($id);
            if ($c && $c->abierta_at) {
                $q->where('created_at', '>=', $c->abierta_at);
            }
        }])->findOrFail($id);

        if ($caja->estado !== 'abierta') {
            return back()->with('error', 'La caja seleccionada no está abierta.');
        }

        $resumen = $this->resumenCaja($caja);

        return view('caja.corte_x', [
            'caja'             => $caja,
            'ventasDesglose'   => collect(),
            'ingresosExtra'    => $resumen['entradas'],
            'egresosGastos'    => $resumen['retiros'],
            'efectivoVentas'   => $resumen['efectivo'],
            'tarjetaVentas'    => $resumen['tarjeta'],
            'transfVentas'     => $resumen['transferencia'],
            'creditoVentas'    => $resumen['credito'],
            'efectivoEsperado' => $resumen['esperado'],
        ]);
    }

    /**
     * Movimientos de Caja (Gastos / Retiros / Ingresos)
     */
    public function registrarGasto(Request $request)
    {
        $request->validate([
            'concepto' => 'required|string|max:200',
            'monto'    => 'required|numeric|min:0.01',
            'tipo'     => 'required|in:egreso,retiro,ingreso',
        ]);

        $caja = Caja::abierta();
        if (!$caja) {
            return back()->with('error', 'No hay ninguna caja abierta. Debe abrir una caja para registrar movimientos.');
        }

        Gasto::create([
            'caja_id'    => $caja->id,
            'usuario_id' => $this->userId(),
            'concepto'   => $request->concepto,
            'monto'      => $request->monto,
            'tipo'       => $request->tipo,
        ]);

        if (in_array($request->tipo, ['egreso', 'retiro'], true)) {
            $caja->increment('total_gastos', $request->monto);
        }

        return back()->with('success', 'Movimiento registrado correctamente.');
    }

    public function corte(int $cajaId)
    {
        $caja = Caja::with(['usuario', 'cortes.usuario', 'ventas.cliente'])->findOrFail($cajaId);
        $ultimo = $caja->cortes->last();
        if ($ultimo) {
            return redirect()->route('caja.administrar_corte', ['caja_id' => $caja->id, 'ticket' => $ultimo->id]);
        }
        return redirect()->route('caja.administrar_corte', ['caja_id' => $caja->id]);
    }

    /**
     * Historial de Cortes: Solo Administrador
     */
    public function historial(Request $request)
    {
        $this->requireAdmin();

        [$sucursales, $sucursalSeleccionada, $cajas, $cajaActual, $cajaAbierta, $cajasTodas] = $this->contextoCaja($request);

        $query = CorteCaja::with(['usuario', 'caja'])->orderByDesc('id');
        if ($request->filled('tipo') && in_array($request->tipo, ['caja', 'x', 'z'], true)) {
            $query->where('tipo_corte', $request->tipo);
        }
        if ($request->filled('caja_filtro')) {
            $query->where('caja_id', (int) $request->caja_filtro);
        }
        $cortes = $query->paginate(15)->withQueryString();

        $cortesCount      = CorteCaja::count();
        $movimientosCount = $cajaActual ? Gasto::where('caja_id', $cajaActual->id)->count() : 0;
        $tab              = 'historial';

        return view('caja.historial', compact(
            'sucursales', 'sucursalSeleccionada', 'cajas', 'cajaActual', 'cajaAbierta',
            'cajasTodas', 'cortes', 'cortesCount', 'movimientosCount', 'tab'
        ));
    }

    public function movimientos(Request $request)
    {
        [$sucursales, $sucursalSeleccionada, $cajas, $cajaActual, $cajaAbierta, $cajasTodas] = $this->contextoCaja($request);

        $query = Gasto::with(['usuario', 'caja'])->latest('id');

        if ($request->filled('caja_id')) {
            $query->where('caja_id', (int) $request->caja_id);
        }
        if ($request->filled('buscar')) {
            $query->where('concepto', 'like', '%' . $request->buscar . '%');
        }
        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->hasta);
        }

        $movimientos = $query->paginate(20)->withQueryString();
        $caja        = $cajaActual && $cajaActual->estado === 'abierta' ? $cajaActual : Caja::abierta();
        $cajasTodas  = Caja::orderBy('id')->get();

        $cortesCount      = CorteCaja::count();
        $movimientosCount = $cajaActual ? Gasto::where('caja_id', $cajaActual->id)->count() : 0;
        $tab              = 'movimientos';

        return view('caja.movimientos', compact(
            'movimientos', 'caja', 'cajas', 'cajasTodas', 'cortesCount', 'movimientosCount',
            'tab', 'sucursales', 'sucursalSeleccionada', 'cajaActual', 'cajaAbierta'
        ));
    }

    public function eliminarMovimiento(int $id)
    {
        $gasto = Gasto::findOrFail($id);

        if ($gasto->caja && $gasto->caja->estado === 'abierta' && in_array($gasto->tipo, ['egreso', 'retiro'], true)) {
            $gasto->caja->decrement('total_gastos', $gasto->monto);
        }

        $gasto->delete();

        return back()->with('success', 'Movimiento eliminado correctamente.');
    }

    /**
     * Reporte de movimientos de caja (detalle) por rango de fechas y sucursal.
     */
    public function reporteMovimientos(Request $request)
    {
        return view('caja.reporte_movimientos', $this->datosReporteMovimientos($request));
    }

    public function reporteMovimientosPdf(Request $request)
    {
        $datos = $this->datosReporteMovimientos($request);
        if (!$datos['generado']) {
            return redirect()->route('caja.reporte_movimientos', $request->query())
                ->with('error', 'Selecciona fecha de inicio, fecha final y sucursal para generar el reporte.');
        }

        return PdfRenderer::fromView('caja.reporte_movimientos_pdf', $datos, [
            'filename' => 'reporte-movimientos.pdf',
        ]);
    }

    public function reporteMovimientosCsv(Request $request)
    {
        $datos = $this->datosReporteMovimientos($request);
        if (!$datos['generado']) {
            return redirect()->route('caja.reporte_movimientos', $request->query())
                ->with('error', 'Selecciona fecha de inicio, fecha final y sucursal para exportar el reporte.');
        }

        $movimientos = $datos['movimientos'];
        $filename = 'reporte_movimientos_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($movimientos) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                '#', 'Fecha', 'Hora', 'Caja', 'Tipo', 'Concepto', 'Usuario', 'Ingreso', 'Salida',
            ]);
            foreach ($movimientos as $i => $mv) {
                $esIngreso = $mv->tipo === 'ingreso';
                $tipoLbl = ['ingreso' => 'Ingreso', 'egreso' => 'Egreso', 'retiro' => 'Retiro'][$mv->tipo]
                    ?? ucfirst((string) $mv->tipo);
                fputcsv($out, [
                    $i + 1,
                    $mv->created_at ? $mv->created_at->format('d/m/Y') : '',
                    $mv->created_at ? $mv->created_at->format('H:i') : '',
                    $mv->caja->codigo ?? ('Caja #' . $mv->caja_id),
                    $tipoLbl,
                    $mv->concepto,
                    $mv->usuario->nombre ?? '',
                    $esIngreso ? number_format((float) $mv->monto, 2, '.', '') : '',
                    !$esIngreso ? number_format((float) $mv->monto, 2, '.', '') : '',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function datosReporteMovimientos(Request $request): array
    {
        $sucursales = $this->sucursales();
        $sucursalSeleccionada = $request->input('sucursal', $sucursales[0] ?? 'LAS PALMERAS');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');

        $generado = false;
        $movimientos = collect();
        $totales = [
            'ingresos' => 0.0,
            'salidas'  => 0.0,
            'neto'     => 0.0,
            'cantidad' => 0,
        ];

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin') && $request->filled('sucursal')) {
            $request->validate([
                'fecha_inicio' => 'required|date',
                'fecha_fin'    => 'required|date|after_or_equal:fecha_inicio',
                'sucursal'     => 'required|string',
            ], [
                'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
                'fecha_fin.required'    => 'La fecha final es obligatoria.',
                'fecha_fin.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha de inicio.',
                'sucursal.required'     => 'Selecciona una sucursal.',
            ]);

            $generado = true;
            $movimientos = Gasto::with(['usuario', 'caja'])
                ->whereHas('caja', fn ($q) => $q->where('sucursal', $request->sucursal))
                ->whereDate('created_at', '>=', $request->fecha_inicio)
                ->whereDate('created_at', '<=', $request->fecha_fin)
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();

            foreach ($movimientos as $mv) {
                $monto = (float) $mv->monto;
                if ($mv->tipo === 'ingreso') {
                    $totales['ingresos'] += $monto;
                } else {
                    $totales['salidas'] += $monto;
                }
                $totales['cantidad']++;
            }
            $totales['neto'] = round($totales['ingresos'] - $totales['salidas'], 2);
            $totales['ingresos'] = round($totales['ingresos'], 2);
            $totales['salidas']  = round($totales['salidas'], 2);
        }

        return compact(
            'sucursales', 'sucursalSeleccionada', 'fechaInicio', 'fechaFin',
            'generado', 'movimientos', 'totales'
        );
    }

    /**
     * Ticket de corte en pestaña independiente (con impresión automática).
     */
    public function ticket(int $id)
    {
        $corte  = CorteCaja::with(['caja', 'usuario'])->findOrFail($id);
        $ticket = $this->ticketData($corte);

        return view('caja.ticket', compact('ticket'));
    }

    /**
     * Exportar cortes a CSV.
     */
    public function exportarCortes(Request $request): StreamedResponse
    {
        $query = CorteCaja::with(['usuario', 'caja'])->orderByDesc('id');
        if ($request->filled('caja_id')) {
            $query->where('caja_id', (int) $request->caja_id);
        }
        if ($request->filled('tipo') && in_array($request->tipo, ['caja', 'x', 'z'], true)) {
            $query->where('tipo_corte', $request->tipo);
        }
        $cortes = $query->get();

        $filename = 'cortes_caja_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($cortes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Folio', 'Tipo', 'Fecha', 'Sucursal', 'Caja', 'Turno', 'Cajero',
                'Total Ventas', 'Subtotal', 'IVA', 'Documentos',
                'Efectivo', 'Tarjeta', 'Transferencia', 'Credito',
                'Fondo Inicial', 'Entradas', 'Retiros', 'Esperado', 'Contado', 'Diferencia', 'Notas',
            ]);
            foreach ($cortes as $c) {
                $t = $this->ticketData($c);
                fputcsv($out, [
                    $t['folio'], $t['tipo_label'], $c->created_at?->format('d/m/Y H:i'), $t['sucursal'],
                    $t['caja_nombre'], $t['turno'], $t['cajero'],
                    number_format($t['total'], 2, '.', ''),
                    number_format($t['subtotal'], 2, '.', ''),
                    number_format($t['iva'], 2, '.', ''),
                    $t['docs'],
                    number_format($t['ventas_efectivo'], 2, '.', ''),
                    number_format($t['tarjeta'], 2, '.', ''),
                    number_format($t['transferencia'], 2, '.', ''),
                    number_format($t['credito'], 2, '.', ''),
                    number_format($t['fondo'], 2, '.', ''),
                    number_format($t['entradas'], 2, '.', ''),
                    number_format($t['retiros'], 2, '.', ''),
                    number_format($t['esperado'], 2, '.', ''),
                    number_format($t['contado'], 2, '.', ''),
                    number_format($t['diferencia'], 2, '.', ''),
                    $c->notas,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ─────────────────────────────────────────────────────────────
    // Helpers internos
    // ─────────────────────────────────────────────────────────────

    private function sucursales(): array
    {
        $lista = Caja::whereNotNull('sucursal')->where('sucursal', '<>', '')
            ->distinct()->orderBy('sucursal')->pluck('sucursal')->all();
        foreach (['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'] as $d) {
            if (!in_array($d, $lista, true)) {
                $lista[] = $d;
            }
        }
        return $lista;
    }

    private function contextoCaja(Request $request): array
    {
        $sucursales = $this->sucursales();
        $cajasTodas = Caja::with('usuario')->orderBy('id')->get();

        if ($cajasTodas->isEmpty()) {
            Caja::create([
                'nombre' => 'CAJA 2lp', 'sucursal' => 'LAS PALMERAS', 'turno' => self::TURNOS[0],
                'usuario_id' => $this->userId(), 'monto_apertura' => 0, 'estado' => 'cerrada',
            ]);
            Caja::create([
                'nombre' => 'CAJA 1', 'sucursal' => 'LAS PALMERAS', 'turno' => self::TURNOS[0],
                'usuario_id' => $this->userId(), 'monto_apertura' => 0, 'estado' => 'cerrada',
            ]);
            $cajasTodas = Caja::with('usuario')->orderBy('id')->get();
        }

        $cajaAbierta = Caja::abierta();
        $cajaActual = null;

        if ($request->filled('caja_id')) {
            $cajaActual = $cajasTodas->firstWhere('id', (int) $request->caja_id);
        }
        if (!$cajaActual && $request->filled('sucursal')) {
            $cajaActual = $cajasTodas->where('sucursal', $request->sucursal)->sortBy('id')->first();
        }
        if (!$cajaActual && $cajaAbierta) {
            $cajaActual = $cajasTodas->firstWhere('id', $cajaAbierta->id);
        }
        if (!$cajaActual) {
            $cajaActual = $cajasTodas->first();
        }

        $sucursalSeleccionada = $cajaActual->sucursal
            ?? $request->get('sucursal')
            ?? ($sucursales[0] ?? 'LAS PALMERAS');

        $cajas = $cajasTodas->where('sucursal', $sucursalSeleccionada)->values();
        if ($cajas->isEmpty()) {
            $cajas = $cajasTodas;
        }
        if ($cajaActual && !$cajas->contains('id', $cajaActual->id)) {
            $cajas = $cajas->prepend($cajaActual)->values();
        }

        return [$sucursales, $sucursalSeleccionada, $cajas, $cajaActual, $cajaAbierta, $cajasTodas];
    }

    private function resumenCaja(Caja $caja): array
    {
        $ventasQuery = Venta::with('cliente:id,nombre,facturar_con,nrc')
            ->where('caja_id', $caja->id)
            ->where('estado', 'completada');

        if ($caja->abierta_at) {
            $ventasQuery->where('created_at', '>=', $caja->abierta_at);
        }
        if ($caja->estado === 'cerrada' && $caja->cerrada_at) {
            $ventasQuery->where('created_at', '<=', $caja->cerrada_at);
        }

        $ventas = $ventasQuery->get();

        $docs          = $ventas->count();
        $subtotal      = round((float) $ventas->sum('subtotal'), 2);
        $iva           = round((float) $ventas->sum('impuesto'), 2);
        $total         = round((float) $ventas->sum('total'), 2);
        $efectivo      = round((float) $ventas->filter(fn ($v) => $v->metodo_pago === 'efectivo' && $v->tipo_venta !== 'credito')->sum('total'), 2);
        $tarjeta       = round((float) $ventas->filter(fn ($v) => $v->metodo_pago === 'tarjeta' && $v->tipo_venta !== 'credito')->sum('total'), 2);
        $transferencia = round((float) $ventas->filter(fn ($v) => $v->metodo_pago === 'transferencia' && $v->tipo_venta !== 'credito')->sum('total'), 2);
        $credito       = round((float) $ventas->where('tipo_venta', 'credito')->sum('total'), 2);

        $fcfDocs = 0; $fcfTotal = 0.0;
        $ccfDocs = 0; $ccfTotal = 0.0;
        $tktDocs = 0; $tktTotal = 0.0;

        foreach ($ventas as $v) {
            $ctrl = strtoupper((string) ($v->numero_control ?? ''));
            $fac  = strtolower((string) ($v->cliente->facturar_con ?? ''));
            $nrc  = trim((string) ($v->cliente->nrc ?? ''));
            $monto = (float) $v->total;

            if (str_starts_with($ctrl, 'DTE-03') || str_contains($fac, 'ccf') || str_contains($fac, 'crédito fiscal') || str_contains($fac, 'credito fiscal') || $nrc !== '') {
                $ccfDocs++;
                $ccfTotal += $monto;
            } elseif (str_starts_with($ctrl, 'DTE-01') || str_contains($fac, 'consumidor') || str_contains($fac, 'fcf')) {
                $fcfDocs++;
                $fcfTotal += $monto;
            } else {
                $tktDocs++;
                $tktTotal += $monto;
            }
        }

        $gastosQuery = Gasto::where('caja_id', $caja->id);
        if ($caja->abierta_at) {
            $gastosQuery->where('created_at', '>=', $caja->abierta_at);
        }
        if ($caja->estado === 'cerrada' && $caja->cerrada_at) {
            $gastosQuery->where('created_at', '<=', $caja->cerrada_at);
        }

        $entradas = round((float) (clone $gastosQuery)->where('tipo', 'ingreso')->sum('monto'), 2);
        $retiros  = round((float) (clone $gastosQuery)->whereIn('tipo', ['egreso', 'retiro'])->sum('monto'), 2);
        $fondo    = round((float) $caja->monto_apertura, 2);

        $esperado = round($fondo + $efectivo + $entradas - $retiros, 2);
        $otros    = round($tarjeta + $transferencia, 2);

        return [
            'docs'          => $docs,
            'tkt_docs'      => $tktDocs,
            'tkt_total'     => round($tktTotal, 2),
            'fcf_docs'      => $fcfDocs,
            'fcf_total'     => round($fcfTotal, 2),
            'ccf_docs'      => $ccfDocs,
            'ccf_total'     => round($ccfTotal, 2),
            'subtotal'      => $subtotal,
            'iva'           => $iva,
            'total'         => $total,
            'efectivo'      => $efectivo,
            'tarjeta'       => $tarjeta,
            'transferencia' => $transferencia,
            'credito'       => $credito,
            'otros'         => $otros,
            'fondo'         => $fondo,
            'entradas'      => $entradas,
            'retiros'       => $retiros,
            'esperado'      => $esperado,
        ];
    }

    /**
     * Datos normalizados para pintar el ticket de corte (nuevos y antiguos registros).
     */
    private function ticketData(CorteCaja $corte): array
    {
        $caja    = $corte->caja;
        $usuario = $corte->usuario;
        $tipo    = $corte->tipo_normalizado;

        $esNuevo      = !empty($corte->folio);
        $ventasSum    = (float) $corte->ventas_efectivo + (float) $corte->ventas_tarjeta
            + (float) $corte->ventas_transferencia + (float) $corte->ventas_credito;

        $total    = (float) $corte->total_ventas;
        $subtotal = (float) $corte->subtotal;
        $iva      = (float) $corte->iva;

        if (!$esNuevo) {
            if ($total <= 0 && $ventasSum > 0) {
                $total = $ventasSum;
            }
            if ($subtotal <= 0 && $iva <= 0) {
                $subtotal = $total;
            } elseif ($subtotal <= 0) {
                $subtotal = max(0, $total - $iva);
            }
        }

        $docs = (int) ($corte->total_documentos ?: 0);
        if ($docs <= 0 && $corte->caja_id) {
            $docs = Venta::where('caja_id', $corte->caja_id)->where('estado', 'completada')->count();
        }

        $fondo = $esNuevo ? (float) $corte->fondo_inicial : (float) ($caja->monto_apertura ?? 0);

        $tipoCorto = match ($tipo) {
            'x'     => 'X',
            'z'     => 'Z',
            default => 'CAJA',
        };
        $subtitulo = match ($tipo) {
            'x'     => 'CORTE X · PARCIAL',
            'z'     => 'CORTE Z · CIERRE TOTAL',
            default => 'CORTE DE CAJA · ARQUEO',
        };

        return [
            'id'              => $corte->id,
            'folio'           => $corte->folio_formateado,
            'tipo'            => $tipo,
            'tipo_corto'      => $tipoCorto,
            'tipo_label'      => $corte->tipo_label,
            'tipo_ticket'     => 'Ticket de Corte ' . $tipoCorto,
            'subtitulo'       => $subtitulo,
            'fecha'           => $corte->created_at ? $corte->created_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i'),
            'fecha_larga'     => $corte->created_at ? $corte->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i'),
            'caja_nombre'     => $caja->codigo ?? ('Caja Principal #' . str_pad((string) $corte->caja_id, 2, '0', STR_PAD_LEFT)),
            'sucursal'        => $corte->sucursal ?: ($caja->sucursal ?? 'Sucursal Central'),
            'turno'           => $this->turnoLabelTexto($corte->turno ?: ($caja->turno_label ?? 'Turno 1 · Matutino (06:00–14:00)')),
            'cajero'          => $usuario->nombre ?? 'Administrador',
            'docs'            => $docs,
            'tkt_docs'        => $docs,
            'fcf_docs'        => 0,
            'ccf_docs'        => 0,
            'total'           => round($total, 2),
            'subtotal'        => round($subtotal, 2),
            'iva'             => round($iva, 2),
            'fondo'           => round($fondo, 2),
            'ventas_efectivo' => round((float) $corte->ventas_efectivo, 2),
            'tarjeta'         => round((float) $corte->ventas_tarjeta, 2),
            'transferencia'   => round((float) $corte->ventas_transferencia, 2),
            'credito'         => round((float) $corte->ventas_credito, 2),
            'entradas'        => round((float) ($esNuevo ? $corte->entradas_caja : 0), 2),
            'retiros'         => round((float) ($esNuevo ? $corte->retiros_caja : 0), 2),
            'esperado'        => round((float) $corte->efectivo_esperado, 2),
            'contado'         => round((float) $corte->efectivo_contado, 2),
            'diferencia'      => round((float) $corte->diferencia, 2),
            'notas'           => $corte->notas,
            'empresa'         => Configuracion::get('nombre_negocio', 'Apex Technnology'),
            'razon_social'    => Configuracion::get('razon_social', ''),
        ];
    }

    private function turnoLabelTexto(?string $turno): string
    {
        $t = trim((string) $turno);
        return match ($t) {
            '', '1', 'Turno 1' => 'Turno 1 · Matutino (06:00–14:00)',
            '2', 'Turno 2'      => 'Turno 2 · Vespertino (14:00–22:00)',
            '3', 'Turno 3'      => 'Turno 3 · Nocturno (22:00–06:00)',
            'Mañana'            => 'Turno Mañana',
            'Tarde'             => 'Turno Tarde',
            'Completo'          => 'Turno Completo (08:00–18:00)',
            default             => $t,
        };
    }
}
