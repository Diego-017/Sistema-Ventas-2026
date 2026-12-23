<?php
namespace App\Http\Controllers;

use App\Mail\DocumentoPdfMail;
use App\Models\{Cotizacion, CotizacionItem, Cliente, Producto, Venta, VentaItem};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail, Validator};
use Throwable;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        // Marcar vencidas automáticamente
        Cotizacion::where('estado','vigente')
            ->whereNotNull('valida_hasta')
            ->where('valida_hasta','<', today())
            ->update(['estado' => 'vencida']);

        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50, 100])) $perPage = 25;

        $query = Cotizacion::with(['cliente','usuario','items.producto']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function($b) use ($q) {
                $b->where('codigo', 'like', "%{$q}%")
                  ->orWhereHas('cliente', fn($c) => $c->where('nombre', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->input('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->input('hasta'));
        }
        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->input('usuario_id'));
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        $allowedSorts = ['id', 'created_at', 'codigo', 'valida_hasta', 'total', 'estado'];
        $sort = in_array($request->input('sort'), $allowedSorts) ? $request->input('sort') : 'created_at';
        $dir  = $request->input('dir') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sort, $dir);

        $cotizaciones = $query->paginate($perPage)->withQueryString();
        $vendedores   = \App\Models\Usuario::orderBy('nombre')->get(['id', 'nombre']);

        return view('cotizaciones.index', compact('cotizaciones', 'perPage', 'vendedores', 'sort', 'dir'));
    }

    public function nueva()
    {
        $clientes            = Cliente::orderBy('nombre')->get();
        $productosFrecuentes = Producto::activo()->orderBy('nombre')->limit(4)->get(['id','nombre','codigo_barras','precio_venta','stock']);
        $totalCotizaciones   = Cotizacion::count();
        return view('cotizaciones.nueva', compact('clientes', 'productosFrecuentes', 'totalCotizaciones'));
    }

    public function store(Request $request)
    {
        $items = json_decode($request->input('items','[]'), true);
        if (empty($items)) {
            return response()->json(['error' => 'Agrega al menos un producto.'], 422);
        }

        $cotizacionId = null;
        DB::transaction(function () use ($request, $items, &$cotizacionId) {
            $subtotal  = collect($items)->sum('subtotal');
            $descuento = (float) $request->input('descuento', 0);
            $total     = max(0, $subtotal - $descuento);

            $cotizacion = Cotizacion::create([
                'codigo'       => 'COT-' . strtoupper(uniqid()),
                'cliente_id'   => $request->input('cliente_id') ?: null,
                'usuario_id'   => $this->userId(),
                'subtotal'     => $subtotal,
                'descuento'    => $descuento,
                'total'        => $total,
                'estado'       => 'vigente',
                'valida_hasta' => $request->input('valida_hasta') ?: null,
                'notas'        => $request->input('notas'),
            ]);

            foreach ($items as $item) {
                CotizacionItem::create([
                    'cotizacion_id'   => $cotizacion->id,
                    'producto_id'     => $item['producto_id'] ?? null,
                    'nombre_producto' => $item['nombre'],
                    'cantidad'        => (int) $item['cantidad'],
                    'precio_unitario' => (float) $item['precio'],
                    'subtotal'        => (float) $item['subtotal'],
                ]);
            }
            $cotizacionId = $cotizacion->id;
        });

        return response()->json(['ok' => true, 'id' => $cotizacionId]);
    }

    public function show(int $id)
    {
        $cotizacion = Cotizacion::with(['cliente','usuario','items.producto'])->findOrFail($id);
        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function pdf(int $id, Request $request)
    {
        $cotizacion = Cotizacion::with(['cliente','usuario','items.producto'])->findOrFail($id);
        $config = \App\Models\Configuracion::all_config();

        // Vista previa incrustada en el modal (iframe): se mantiene el HTML.
        if ($request->boolean('embed')) {
            return view('cotizaciones.pdf', compact('cotizacion','config'));
        }

        return PdfRenderer::fromView('cotizaciones.pdf', compact('cotizacion','config'), [
            'filename' => 'cotizacion-' . ($cotizacion->codigo ?: $cotizacion->id) . '.pdf',
        ]);
    }

    /**
     * Reenvía la cotización por correo con su PDF adjunto.
     */
    public function enviarCorreo(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'correo' => 'required|email|max:150',
        ], [
            'correo.required' => 'Ingresa el correo del destinatario.',
            'correo.email'    => 'Ingresa un correo electrónico válido.',
        ]);

        if ($validator->fails()) {
            return response()->json(['ok' => false, 'error' => $validator->errors()->first('correo')], 422);
        }

        $cotizacion = Cotizacion::with(['cliente','usuario','items.producto'])->findOrFail($id);
        $config     = \App\Models\Configuracion::all_config();
        $correo     = trim((string) $request->input('correo'));
        $simbolo    = $config['simbolo_moneda'] ?? '$';
        $negocio    = (string) ($config['nombre_negocio'] ?? config('app.name', 'VentasPro'));
        $codigo     = $cotizacion->codigo ?: ('COT-' . $cotizacion->id);
        $archivo    = 'cotizacion-' . preg_replace('/[^A-Za-z0-9._-]/', '-', $codigo) . '.pdf';

        try {
            $pdf = PdfRenderer::fromView('cotizaciones.pdf', compact('cotizacion', 'config'), [
                'filename' => $archivo,
            ]);

            if (stripos((string) $pdf->headers->get('Content-Type'), 'application/pdf') === false) {
                throw new \RuntimeException('No se pudo generar el PDF de la cotización.');
            }

            $cliente = $cotizacion->cliente->nombre ?? 'cliente';
            $mensaje = 'Estimado/a ' . $cliente . ': adjuntamos su cotización ' . $codigo
                     . ' por un total de ' . $simbolo . number_format((float) $cotizacion->total, 2)
                     . '. El documento PDF va adjunto a este correo.';

            $fromEmail = ((string) ($config['email_negocio'] ?? '')) ?: (string) config('mail.from.address');
            $fromName  = $negocio;

            Mail::to($correo)->send(
                (new DocumentoPdfMail(
                    pdfBinary: (string) $pdf->getContent(),
                    pdfFilename: $archivo,
                    asunto: 'Cotización ' . $codigo,
                    titulo: 'Cotización ' . $codigo,
                    mensaje: $mensaje,
                    negocio: $negocio,
                ))->from($fromEmail, $fromName)
            );
        } catch (Throwable $e) {
            Log::error('No se pudo reenviar la cotización por correo', [
                'cotizacion_id' => $cotizacion->id,
                'correo'        => $correo,
                'error'         => $e->getMessage(),
            ]);

            return response()->json([
                'ok'    => false,
                'error' => 'No se pudo enviar el correo. Intenta nuevamente o revisa la configuración de correo.',
            ], 500);
        }

        return response()->json([
            'ok'      => true,
            'message' => 'Correo enviado correctamente a ' . $correo . ' con el PDF adjunto.',
        ]);
    }

    public function anular(int $id)
    {
        $this->requireAdmin();
        $cotizacion = Cotizacion::findOrFail($id);

        if (!in_array($cotizacion->estado, ['vigente','vencida'])) {
            return response()->json(['ok'=>false, 'error'=>'Solo se pueden anular cotizaciones vigentes o vencidas.'], 422);
        }

        $cotizacion->update(['estado' => 'cancelada']);

        return response()->json(['ok'=>true]);
    }

    public function convertir(int $id)
    {
        $cotizacion = Cotizacion::with(['items.producto'])->findOrFail($id);

        if ($cotizacion->valida_hasta && $cotizacion->valida_hasta->isPast() && $cotizacion->estado === 'vigente') {
            $cotizacion->update(['estado' => 'vencida']);
            return back()->with('error', 'La cotización está vencida y no puede convertirse a venta.');
        }

        if ($cotizacion->estado !== 'vigente') {
            return back()->with('error', 'Solo se pueden convertir cotizaciones vigentes.');
        }

        foreach ($cotizacion->items as $item) {
            if ($item->producto && $item->producto->stock < $item->cantidad) {
                return back()->with('error', "Stock insuficiente: {$item->nombre_producto} (disponible: {$item->producto->stock}).");
            }
        }

        $ventaId = null;
        DB::transaction(function () use ($cotizacion, &$ventaId) {
            $venta = Venta::create([
                'codigo'      => 'VTA-' . strtoupper(uniqid()),
                'cliente_id'  => $cotizacion->cliente_id,
                'usuario_id'  => $this->userId(),
                'subtotal'    => $cotizacion->subtotal,
                'descuento'   => $cotizacion->descuento,
                'total'       => $cotizacion->total,
                'metodo_pago' => 'efectivo',
                'estado'      => 'completada',
                'notas'       => 'Convertida de cotización ' . $cotizacion->codigo,
            ]);

            foreach ($cotizacion->items as $item) {
                VentaItem::create([
                    'venta_id'        => $venta->id,
                    'producto_id'     => $item->producto_id,
                    'nombre_producto' => $item->nombre_producto,
                    'cantidad'        => $item->cantidad,
                    'precio_unitario' => $item->precio_unitario,
                    'descuento'       => 0,
                    'subtotal'        => $item->subtotal,
                ]);
                if ($item->producto_id) {
                    Producto::where('id', $item->producto_id)->decrement('stock', $item->cantidad);
                }
            }

            $cotizacion->update(['estado' => 'convertida']);
            $ventaId = $venta->id;
        });

        return redirect()->route('ventas.ver', $ventaId)
                         ->with('success', 'Cotización convertida a venta exitosamente.');
    }
}
