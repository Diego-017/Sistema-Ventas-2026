<?php
namespace App\Http\Controllers;

use App\Models\Impresora;
use Illuminate\Http\Request;

class ImpresoraController extends Controller
{
    public function index()
    {
        $impresoras = Impresora::orderByDesc('predeterminada')->orderBy('nombre')->get();
        $config     = \App\Models\Configuracion::all_config();

        $resumen = [
            'total'          => $impresoras->count(),
            'activas'        => $impresoras->where('activa', 1)->count(),
            'inactivas'      => $impresoras->where('activa', 0)->count(),
            'predeterminada' => optional($impresoras->firstWhere('predeterminada', 1))->nombre,
            'termicas'       => $impresoras->where('tipo', 'termica')->count(),
        ];

        $ticketConfig = [
            'encabezado'      => $config['ticket_encabezado']      ?? ($config['nombre_negocio'] ?? 'DigitalsPos'),
            'subencabezado'   => $config['ticket_subencabezado']   ?? '',
            'pie'             => $config['ticket_pie']             ?? '¡Gracias por su compra!',
            'mostrar_logo'    => ($config['ticket_mostrar_logo']    ?? '1') === '1',
            'mostrar_cajero'  => ($config['ticket_mostrar_cajero']  ?? '1') === '1',
            'mostrar_cliente' => ($config['ticket_mostrar_cliente'] ?? '1') === '1',
            'mostrar_iva'     => ($config['ticket_mostrar_iva']     ?? '1') === '1',
            'mostrar_telefono'=> ($config['ticket_mostrar_telefono']?? '1') === '1',
            'mostrar_direccion'=>($config['ticket_mostrar_direccion']?? '1') === '1',
            'auto_imprimir'   => ($config['ticket_auto_imprimir']   ?? '1') === '1',
            'abrir_cajon'     => ($config['ticket_abrir_cajon']     ?? '0') === '1',
            'corte_papel'     => ($config['ticket_corte_papel']     ?? '1') === '1',
            'incluir_nit'     => ($config['ticket_incluir_nit']     ?? '0') === '1',
            'qr'              => ($config['ticket_qr']              ?? '0') === '1',
            'papel'           => (string) ($config['ticket_papel']  ?? 'auto'),
            'fuente'          => (string) ($config['ticket_fuente'] ?? '12'),
            'margen'          => (string) ($config['ticket_margen'] ?? '8'),
            'copias'          => (string) ($config['ticket_copias'] ?? '1'),
        ];

        $documentosRuteo = $this->documentosRuteo();
        $ruteo = [];
        foreach ($documentosRuteo as $clave => $doc) {
            $ruteo[$clave] = (int) ($config['ruteo_' . $clave] ?? 0);
        }

        $cola = \App\Models\ImpresionCola::with('impresora')->orderByDesc('id')->limit(10)->get();

        return view('impresoras.index', compact('impresoras', 'resumen', 'ticketConfig', 'config', 'documentosRuteo', 'ruteo', 'cola'));
    }

    /** Tipos de documento que se pueden ruteared a una impresora específica. */
    private function documentosRuteo(): array
    {
        return [
            'ticket'     => ['nombre' => 'Ticket de Venta (Consumidor final)', 'icono' => 'fa-receipt', 'detalle' => 'Imprime el ticket de la venta al finalizar.'],
            'factura'    => ['nombre' => 'Crédito Fiscal / Factura / Cotización', 'icono' => 'fa-file-invoice', 'detalle' => 'Comprobantes con datos fiscales del cliente.'],
            'etiquetas'  => ['nombre' => 'Etiquetas de Código de Barras y Precio', 'icono' => 'fa-barcode', 'detalle' => 'Impresión desde Productos e Inventario.'],
            'corte'      => ['nombre' => 'Corte X / Z y Arqueo de Caja', 'icono' => 'fa-cash-register', 'detalle' => 'Resúmenes del turno y cierre de caja.'],
        ];
    }

    public function guardarRuteo(Request $request)
    {
        $this->requireAdmin();

        foreach (array_keys($this->documentosRuteo()) as $clave) {
            $id = (int) $request->input('ruteo_' . $clave, 0);
            if ($id > 0 && !Impresora::whereKey($id)->exists()) {
                $id = 0;
            }
            \App\Models\Configuracion::set('ruteo_' . $clave, (string) $id);
        }

        return back()->with('success', 'Ruteo de impresión actualizado.');
    }

    public function limpiarCola()
    {
        $this->requireAdmin();
        \App\Models\ImpresionCola::whereIn('estado', ['impreso', 'error'])->delete();
        return back()->with('success', 'Cola de impresión limpiada.');
    }

    public function reintentarCola(int $id)
    {
        $entrada = \App\Models\ImpresionCola::findOrFail($id);
        $entrada->update(['estado' => 'pendiente', 'detalle' => 'Reintentado por el usuario.']);

        if ($entrada->venta_id && \App\Models\Venta::whereKey($entrada->venta_id)->exists()) {
            return redirect()->route('impresoras.ticket', $entrada->venta_id);
        }

        return back()->with('error', 'No se encontró la venta asociada para reintentar.');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['configuracion'] = $this->configuracionExtra($request);

        if ($data['predeterminada']) {
            Impresora::where('predeterminada', 1)->update(['predeterminada' => 0]);
        }

        $impresora = Impresora::create($data);

        return response()->json(['ok' => true, 'id' => $impresora->id]);
    }

    public function update(Request $request, int $id)
    {
        $impresora = Impresora::findOrFail($id);
        $data      = $this->validated($request);
        $data['configuracion'] = $this->configuracionExtra($request, $impresora);

        if ($data['predeterminada']) {
            Impresora::where('predeterminada', 1)->where('id', '!=', $id)->update(['predeterminada' => 0]);
        }

        $impresora->update($data);

        return response()->json(['ok' => true]);
    }

    public function destroy(int $id)
    {
        $this->requireAdmin();
        Impresora::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    public function predeterminada(int $id)
    {
        $impresora = Impresora::findOrFail($id);
        Impresora::where('predeterminada', 1)->update(['predeterminada' => 0]);
        $impresora->update(['predeterminada' => true, 'activa' => true]);
        return response()->json(['ok' => true]);
    }

    public function toggle(int $id)
    {
        $impresora = Impresora::findOrFail($id);
        $nuevo = !$impresora->activa;
        $payload = ['activa' => $nuevo];
        if (!$nuevo) $payload['predeterminada'] = false;
        $impresora->update($payload);
        return response()->json(['ok' => true, 'activa' => $nuevo]);
    }

    public function guardarTicket(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'ticket_encabezado'       => 'nullable|string|max:120',
            'ticket_subencabezado'    => 'nullable|string|max:120',
            'ticket_pie'              => 'nullable|string|max:180',
            'ticket_fuente'           => 'nullable|integer|min:9|max:16',
            'ticket_margen'           => 'nullable|integer|min:0|max:20',
            'ticket_copias'           => 'nullable|integer|min:1|max:5',
            'ticket_mostrar_logo'     => 'nullable',
            'ticket_mostrar_cajero'   => 'nullable',
            'ticket_mostrar_cliente'  => 'nullable',
            'ticket_mostrar_iva'      => 'nullable',
            'ticket_mostrar_telefono' => 'nullable',
            'ticket_mostrar_direccion'=> 'nullable',
            'ticket_auto_imprimir'    => 'nullable',
            'ticket_abrir_cajon'      => 'nullable',
            'ticket_corte_papel'      => 'nullable',
            'ticket_incluir_nit'      => 'nullable',
            'ticket_qr'               => 'nullable',
            'ticket_papel'            => 'nullable|in:auto,a5',
        ]);

        \App\Models\Configuracion::set('ticket_encabezado', $data['ticket_encabezado'] ?? '');
        \App\Models\Configuracion::set('ticket_subencabezado', $data['ticket_subencabezado'] ?? '');
        \App\Models\Configuracion::set('ticket_pie', $data['ticket_pie'] ?? '¡Gracias por su compra!');
        \App\Models\Configuracion::set('ticket_fuente', (string) ($data['ticket_fuente'] ?? 12));
        \App\Models\Configuracion::set('ticket_margen', (string) ($data['ticket_margen'] ?? 8));
        \App\Models\Configuracion::set('ticket_copias', (string) ($data['ticket_copias'] ?? 1));
        \App\Models\Configuracion::set('ticket_papel', $data['ticket_papel'] ?? 'auto');
        foreach (['mostrar_logo','mostrar_cajero','mostrar_cliente','mostrar_iva','mostrar_telefono','mostrar_direccion','auto_imprimir','abrir_cajon','corte_papel','incluir_nit','qr'] as $k) {
            \App\Models\Configuracion::set('ticket_' . $k, $request->boolean('ticket_' . $k) ? '1' : '0');
        }

        return back()->with('success', 'Configuración de ticket actualizada.');
    }

    public function ticket(int $ventaId, Request $request)
    {
        $venta     = \App\Models\Venta::with(['cliente', 'usuario', 'items'])->findOrFail($ventaId);
        $esFiscal  = ($venta->tipo_venta ?? '') === 'credito' || !empty($venta->cliente?->nit);
        $tipoDoc   = $esFiscal ? 'factura' : 'ticket';
        $impresora = $this->resolverImpresora($request->integer('impresora_id'), $tipoDoc);
        $config    = \App\Models\Configuracion::all_config();
        $preview   = false;
        $preguntar = $request->boolean('preguntar');

        \App\Models\ImpresionCola::registrar([
            'documento'        => $esFiscal ? 'Factura / Crédito Fiscal' : 'Ticket POS',
            'referencia'       => $venta->codigo,
            'venta_id'         => $venta->id,
            'impresora_id'     => $impresora?->id,
            'impresora_nombre' => $impresora?->nombre ?? 'Sin impresora',
            'estado'           => $impresora ? 'impreso' : 'error',
            'detalle'          => $impresora
                ? $impresora->ancho_papel . 'mm · ' . ucfirst($impresora->tipo)
                : 'No hay impresora configurada para este documento.',
        ]);

        return view('impresoras.ticket', compact('venta', 'impresora', 'config', 'preview', 'preguntar'));
    }

    public function prueba(Request $request)
    {
        $impresora = $this->resolverImpresora($request->integer('impresora_id'));
        $config    = \App\Models\Configuracion::all_config();
        $preview   = $request->boolean('preview', true);
        $venta     = $this->ventaPrueba();

        return view('impresoras.ticket', compact('venta', 'impresora', 'config', 'preview'));
    }

    /** Resuelve la impresora: explícita → ruteo por tipo de documento → predeterminada. */
    private function resolverImpresora(?int $id, string $tipoDocumento = 'ticket'): ?Impresora
    {
        if ($id) {
            $imp = Impresora::find($id);
            if ($imp) return $imp;
        }

        $ruteoId = (int) \App\Models\Configuracion::get('ruteo_' . $tipoDocumento, 0);
        if ($ruteoId) {
            $imp = Impresora::find($ruteoId);
            if ($imp) return $imp;
        }

        return Impresora::predeterminada();
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:100',
            'marca_modelo'  => 'nullable|string|max:100',
            'tipo'          => 'required|in:termica,laser,etiquetas,inkjet',
            'modo_conexion' => 'nullable|in:tcp,usb,bluetooth',
            'conexion'      => 'nullable|string|max:100',
            'puerto_tcp'    => 'nullable|string|max:10',
            'ancho_papel'   => 'required|integer|in:50,58,80,216',
            'puesto'        => 'nullable|string|max:60',
            'copias'        => 'nullable|integer|min:1|max:5',
            'autocorte'     => 'nullable',
            'pulso_gaveta'  => 'nullable',
            'activa'        => 'nullable',
            'predeterminada'=> 'nullable',
        ]);

        return [
            'nombre'         => trim($data['nombre']),
            'tipo'           => $data['tipo'],
            'conexion'       => $data['conexion'] !== null ? trim($data['conexion']) : null,
            'ancho_papel'    => (int) $data['ancho_papel'],
            'activa'         => $request->boolean('activa', true),
            'predeterminada' => $request->boolean('predeterminada', false),
        ];
    }

    /** Guarda metadatos de hardware y preferencias dentro del JSON de configuración de la impresora. */
    private function configuracionExtra(Request $request, ?Impresora $actual = null): string
    {
        $cfg = [];
        if ($actual && is_string($actual->configuracion) && $actual->configuracion !== '') {
            $decoded = json_decode($actual->configuracion, true);
            if (is_array($decoded)) $cfg = $decoded;
        }

        $cfg['marca_modelo']  = trim((string) $request->input('marca_modelo', ''));
        $cfg['modo_conexion'] = in_array($request->input('modo_conexion'), ['tcp', 'usb', 'bluetooth'], true)
            ? $request->input('modo_conexion')
            : (str_contains((string) $request->input('conexion', ''), '.') ? 'tcp' : 'usb');
        $cfg['puerto_tcp']    = trim((string) $request->input('puerto_tcp', '9100')) ?: '9100';
        $cfg['puesto']        = trim((string) $request->input('puesto', ''));
        $cfg['copias']        = max(1, min(5, (int) $request->input('copias', 1)));
        $cfg['autocorte']     = $request->boolean('autocorte', true);
        $cfg['pulso_gaveta']  = $request->boolean('pulso_gaveta', $request->input('tipo') === 'termica');

        return json_encode($cfg, JSON_UNESCAPED_UNICODE);
    }

    private function ventaPrueba(): object
    {
        $items = collect([
            (object) ['nombre_producto' => 'Producto de prueba A', 'cantidad' => 2, 'precio_unitario' => 5.00, 'subtotal' => 10.00],
            (object) ['nombre_producto' => 'Producto de prueba B', 'cantidad' => 1, 'precio_unitario' => 3.50, 'subtotal' => 3.50],
        ]);

        return (object) [
            'id'           => 0,
            'codigo'       => 'TICKET-PRUEBA',
            'created_at'   => now(),
            'usuario'      => (object) ['nombre' => session('user.nombre', 'Cajero')],
            'cliente'      => (object) ['nombre' => 'Consumidor final', 'nit' => null],
            'tipo_venta'   => 'contado',
            'metodo_pago'  => 'efectivo',
            'subtotal'     => 13.50,
            'venta_exenta' => 0,
            'impuesto'     => 1.76,
            'percepcion'   => 0,
            'retencion'    => 0,
            'descuento'    => 0,
            'total'        => 15.26,
            'notas'        => 'Ticket de prueba de impresora.',
            'items'        => $items,
        ];
    }
}
