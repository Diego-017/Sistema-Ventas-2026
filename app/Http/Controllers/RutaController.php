<?php
namespace App\Http\Controllers;

use App\Models\{Ruta, RutaParada, Cliente, Usuario, Caja};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RutaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $rutas = $this->filteredQuery($request)
            ->orderBy('codigo')
            ->paginate($perPage)
            ->withQueryString();

        $todas = Ruta::with(['usuario', 'paradas'])->orderBy('codigo')->get();
        $paradasTotales = $todas->flatMap->paradas;

        $kpis = [
            'total'             => $todas->count(),
            'operativas'        => $todas->whereIn('estado', ['activa', 'en_ruta'])->count(),
            'en_ruta'           => $todas->where('estado', 'en_ruta')->count(),
            'paradas'           => $paradasTotales->count(),
            'pendientes'        => $paradasTotales->whereIn('estado', ['pendiente', 'reprogramado'])->count(),
            'programado'        => round((float) $paradasTotales->sum('monto_esperado'), 2),
            'recaudado'         => round((float) $paradasTotales->sum('monto_cobrado'), 2),
        ];

        $sucursales = $this->sucursales();
        $usuarios = Usuario::where('activo', 1)->orderBy('nombre')->get(['id', 'nombre', 'rol']);
        $estados = Ruta::ESTADOS;
        $siguienteCodigo = Ruta::siguienteCodigo();

        $clientesData = Cliente::orderBy('nombre')->get([
            'id', 'nombre', 'direccion', 'telefono', 'departamento', 'municipio',
        ])->map(fn ($c) => [
            'id'          => $c->id,
            'nombre'      => $c->nombre,
            'direccion'   => $c->direccion,
            'telefono'    => $c->telefono,
            'departamento'=> $c->departamento,
            'municipio'   => $c->municipio,
        ])->values();

        // Todas las rutas (no solo la página visible) para edición, seguimiento, hoja de ruta y selector de impresión.
        $rutasData = $todas->map(fn (Ruta $r) => $this->rutaData($r))->values();

        return view('clientes.rutas', compact(
            'rutas', 'rutasData', 'clientesData', 'sucursales', 'usuarios',
            'estados', 'siguienteCodigo', 'kpis', 'perPage'
        ));
    }

    public function store(Request $request)
    {
        $this->prepareInput($request);
        $data = $this->validatedData($request);
        $paradas = $this->paradasInput($request);

        if (empty($data['codigo'])) {
            $data['codigo'] = Ruta::siguienteCodigo();
        }
        $data['dias'] = $this->normalizeDias($request->input('dias', []));
        $data['activo'] = true;
        $data['liquidada_at'] = null;

        $ruta = DB::transaction(function () use ($data, $paradas) {
            $ruta = Ruta::create($data);
            $this->syncParadas($ruta, $paradas);
            return $ruta;
        });

        session()->flash('success', 'Ruta "' . $ruta->nombre . '" creada correctamente.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'    => true,
                'id'    => $ruta->id,
                'ruta'  => $this->rutaData($ruta->fresh(['usuario', 'paradas'])),
                'html'  => $this->filaHtml($ruta->fresh(['usuario', 'paradas'])),
                'message' => 'Ruta creada correctamente.',
            ]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta "' . $ruta->nombre . '" creada correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $ruta = Ruta::with('paradas')->findOrFail($id);

        $this->prepareInput($request);
        $data = $this->validatedData($request, $ruta->id);
        $paradas = $this->paradasInput($request);

        if (empty($data['codigo'])) {
            $data['codigo'] = $ruta->codigo ?: Ruta::siguienteCodigo();
        }
        $data['dias'] = $this->normalizeDias($request->input('dias', []));
        if (($data['estado'] ?? '') !== 'liquidada') {
            $data['liquidada_at'] = null;
        }

        $nombreAnterior = $ruta->nombre;

        DB::transaction(function () use ($ruta, $data, $paradas) {
            $ruta->update($data);
            $this->syncParadas($ruta, $paradas);
        });

        if ($nombreAnterior !== $ruta->nombre) {
            Cliente::where('ruta', $nombreAnterior)->update(['ruta' => $ruta->nombre]);
        }

        session()->flash('success', 'Ruta actualizada correctamente.');

        if ($request->expectsJson() || $request->ajax()) {
            $fresh = $ruta->fresh(['usuario', 'paradas']);
            return response()->json([
                'ok'      => true,
                'id'      => $ruta->id,
                'ruta'    => $this->rutaData($fresh),
                'html'    => $this->filaHtml($fresh),
                'message' => 'Ruta actualizada correctamente.',
            ]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta actualizada correctamente.');
    }

    public function destroy(Request $request, int $id)
    {
        $ruta = Ruta::findOrFail($id);
        $nombre = $ruta->nombre;

        DB::transaction(function () use ($ruta, $nombre) {
            Cliente::where('ruta', $nombre)->update(['ruta' => null]);
            $ruta->delete();
        });

        session()->flash('success', 'Ruta "' . $nombre . '" eliminada correctamente.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'message' => 'Ruta eliminada correctamente.']);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta "' . $nombre . '" eliminada correctamente.');
    }

    public function updateParada(Request $request, int $rutaId, int $paradaId)
    {
        $ruta = Ruta::findOrFail($rutaId);
        $parada = RutaParada::where('ruta_id', $ruta->id)->findOrFail($paradaId);

        $validated = $request->validate([
            'estado'         => ['nullable', Rule::in(array_keys(RutaParada::ESTADOS))],
            'monto_cobrado'  => ['nullable', 'numeric', 'min:0'],
            'monto_esperado' => ['nullable', 'numeric', 'min:0'],
            'nota'           => ['nullable', 'string', 'max:1000'],
        ]);

        $nuevoEstado = $validated['estado'] ?? $parada->estado;

        if ($request->has('monto_cobrado')) {
            $parada->monto_cobrado = max(0, (float) $request->input('monto_cobrado'));
        }
        if ($request->has('monto_esperado')) {
            $parada->monto_esperado = max(0, (float) $request->input('monto_esperado'));
        }
        if ($request->has('nota')) {
            $parada->nota = $request->input('nota');
        }
        if ($nuevoEstado === 'cobrado' && (float) $parada->monto_cobrado <= 0 && (float) $parada->monto_esperado > 0) {
            $parada->monto_cobrado = $parada->monto_esperado;
        }

        $parada->estado = $nuevoEstado;
        $parada->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'      => true,
                'parada'  => $this->paradaData($parada->fresh()),
                'ruta'    => $this->rutaData($ruta->fresh(['usuario', 'paradas'])),
                'message' => 'Parada actualizada.',
            ]);
        }

        return back()->with('success', 'Parada actualizada correctamente.');
    }

    public function liquidar(Request $request, int $id)
    {
        $ruta = Ruta::with('paradas')->findOrFail($id);

        DB::transaction(function () use ($ruta) {
            $ruta->paradas()->where('monto_cobrado', '>', 0)->update(['estado' => 'cobrado']);
            $ruta->update([
                'estado'       => 'liquidada',
                'liquidada_at' => now(),
            ]);
        });

        session()->flash('success', 'Ruta ' . $ruta->codigo . ' liquidada correctamente.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok'      => true,
                'ruta'    => $this->rutaData($ruta->fresh(['usuario', 'paradas'])),
                'message' => 'Ruta liquidada correctamente.',
            ]);
        }

        return redirect()->route('rutas.index')->with('success', 'Ruta liquidada correctamente.');
    }

    public function exportPdf(Request $request)
    {
        $rutas = $this->filteredQuery($request)->orderBy('codigo')->get();

        $resumen = [
            'total'      => $rutas->count(),
            'operativas' => $rutas->filter(fn (Ruta $r) => in_array($r->estado, ['activa', 'en_ruta'], true))->count(),
            'en_ruta'    => $rutas->filter(fn (Ruta $r) => $r->estado === 'en_ruta')->count(),
            'paradas'    => (int) $rutas->sum(fn (Ruta $r) => $r->paradas_count),
            'pendientes' => (int) $rutas->sum(fn (Ruta $r) => $r->paradas_pendientes),
            'programado' => round((float) $rutas->sum(fn (Ruta $r) => $r->total_esperado), 2),
            'recaudado'  => round((float) $rutas->sum(fn (Ruta $r) => $r->total_cobrado), 2),
        ];

        $filtros = [
            'sucursal'    => (string) $request->input('sucursal', ''),
            'responsable' => (string) $request->input('responsable', ''),
            'estado'      => (string) $request->input('estado', ''),
            'q'           => trim((string) $request->input('q', '')),
        ];

        $responsableNombre = 'Todos los responsables';
        if ($filtros['responsable'] !== '') {
            $responsableNombre = Usuario::find((int) $filtros['responsable'])->nombre
                ?? ('Responsable #' . $filtros['responsable']);
        }

        return PdfRenderer::fromView('clientes.rutas_pdf', compact('rutas', 'resumen', 'filtros', 'responsableNombre'), [
            'filename' => 'rutas.pdf',
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rutas = $this->filteredQuery($request)->orderBy('codigo')->get();
        $filename = 'rutas_reparto_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rutas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Código', 'Ruta', 'Sucursal', 'Zona', 'Responsable', 'Vehículo', 'Placa',
                'Hora salida', 'Días', 'Estado', 'Paradas', 'Por cobrar', 'Cobrado', 'Meta',
            ]);
            foreach ($rutas as $r) {
                fputcsv($out, [
                    $r->codigo,
                    $r->nombre,
                    $r->sucursal,
                    $r->zona,
                    $r->usuario->nombre ?? '',
                    $r->vehiculo,
                    $r->placa,
                    $r->hora_salida ? substr((string) $r->hora_salida, 0, 5) : '',
                    implode(' ', $r->dias_array),
                    $r->estado_label,
                    $r->paradas_count,
                    number_format($r->total_esperado, 2, '.', ''),
                    number_format($r->total_cobrado, 2, '.', ''),
                    number_format((float) $r->meta_estimada, 2, '.', ''),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ─────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────

    private function filteredQuery(Request $request)
    {
        $query = Ruta::with(['usuario', 'paradas']);

        if ($request->filled('sucursal')) {
            $query->where('sucursal', $request->input('sucursal'));
        }
        if ($request->filled('responsable')) {
            $query->where('usuario_id', (int) $request->input('responsable'));
        }
        if ($request->filled('estado')) {
            $estado = $request->input('estado');
            if ($estado === 'activas') {
                $query->whereIn('estado', ['activa', 'en_ruta']);
            } elseif (array_key_exists($estado, Ruta::ESTADOS)) {
                $query->where('estado', $estado);
            }
        }
        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($b) use ($q) {
                $b->where('codigo', 'like', "%{$q}%")
                  ->orWhere('nombre', 'like', "%{$q}%")
                  ->orWhere('descripcion', 'like', "%{$q}%")
                  ->orWhere('sucursal', 'like', "%{$q}%")
                  ->orWhere('zona', 'like', "%{$q}%")
                  ->orWhere('vehiculo', 'like', "%{$q}%")
                  ->orWhere('placa', 'like', "%{$q}%")
                  ->orWhereHas('usuario', fn ($u) => $u->where('nombre', 'like', "%{$q}%"));
            });
        }

        return $query;
    }

    private function prepareInput(Request $request): void
    {
        $paradas = $request->input('paradas', []);
        if (is_string($paradas)) {
            $paradas = json_decode($paradas, true) ?: [];
        }
        if (!is_array($paradas)) {
            $paradas = [];
        }
        $request->merge(['paradas' => $paradas]);

        $dias = $request->input('dias', []);
        if (is_string($dias)) {
            $dias = json_decode($dias, true) ?: [];
        }
        if (!is_array($dias)) {
            $dias = [];
        }
        $request->merge(['dias' => $dias]);

        $hora = $request->input('hora_salida');
        if (is_string($hora) && strlen($hora) > 5) {
            $request->merge(['hora_salida' => substr($hora, 0, 5)]);
        }
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $codigoRule = ['nullable', 'string', 'max:20'];
        if ($ignoreId) {
            $codigoRule[] = Rule::unique('rutas', 'codigo')->ignore($ignoreId);
        } else {
            $codigoRule[] = Rule::unique('rutas', 'codigo');
        }

        $validated = $request->validate([
            'codigo'        => $codigoRule,
            'nombre'        => ['required', 'string', 'max:150'],
            'descripcion'   => ['nullable', 'string', 'max:2000'],
            'sucursal'      => ['required', 'string', 'max:150'],
            'zona'          => ['nullable', 'string', 'max:200'],
            'estado'        => ['required', Rule::in(array_keys(Ruta::ESTADOS))],
            'usuario_id'    => ['required', 'integer', 'exists:usuarios,id'],
            'vehiculo'      => ['nullable', 'string', 'max:100'],
            'placa'         => ['nullable', 'string', 'max:40'],
            'hora_salida'   => ['nullable', 'date_format:H:i'],
            'dias'          => ['nullable', 'array'],
            'dias.*'        => [Rule::in(Ruta::DIAS)],
            'meta_estimada' => ['nullable', 'numeric', 'min:0'],
            'paradas'       => ['nullable', 'array'],
            'paradas.*.id'  => ['nullable', 'integer'],
            'paradas.*.cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'paradas.*.nombre_cliente' => ['nullable', 'string', 'max:200'],
            'paradas.*.direccion' => ['nullable', 'string', 'max:500'],
            'paradas.*.telefono'  => ['nullable', 'string', 'max:50'],
            'paradas.*.nota'      => ['nullable', 'string', 'max:1000'],
            'paradas.*.monto_esperado' => ['nullable', 'numeric', 'min:0'],
            'paradas.*.monto_cobrado'  => ['nullable', 'numeric', 'min:0'],
            'paradas.*.estado'    => ['nullable', Rule::in(array_keys(RutaParada::ESTADOS))],
        ], [
            'nombre.required'      => 'El nombre de la ruta es obligatorio.',
            'sucursal.required'    => 'La sucursal de salida es obligatoria.',
            'usuario_id.required'  => 'Selecciona un vendedor o motorista.',
            'usuario_id.exists'    => 'El responsable seleccionado no existe.',
            'estado.required'      => 'Selecciona el estado operativo de la ruta.',
            'hora_salida.date_format' => 'La hora de salida debe tener el formato HH:MM.',
        ]);

        $validated['descripcion'] = $validated['descripcion'] ?? null;
        $validated['zona'] = $validated['zona'] ?? null;
        $validated['vehiculo'] = $validated['vehiculo'] ?? null;
        $validated['placa'] = $validated['placa'] ?? null;
        $validated['hora_salida'] = $validated['hora_salida'] ?? null;
        $validated['meta_estimada'] = round((float) ($validated['meta_estimada'] ?? 0), 2);

        return $validated;
    }

    private function paradasInput(Request $request): array
    {
        $paradas = $request->input('paradas', []);
        return is_array($paradas) ? $paradas : [];
    }

    private function normalizeDias($dias): array
    {
        if (is_string($dias)) {
            $dias = json_decode($dias, true) ?: [];
        }
        if (!is_array($dias)) {
            return [];
        }
        $dias = array_values(array_intersect(Ruta::DIAS, array_map('strtoupper', $dias)));
        return array_values(array_unique($dias));
    }

    private function syncParadas(Ruta $ruta, array $paradas): void
    {
        $keep = [];
        $clientesAsignados = [];

        foreach ($paradas as $i => $p) {
            if (!is_array($p)) {
                continue;
            }

            $cliente = !empty($p['cliente_id']) ? Cliente::find($p['cliente_id']) : null;
            $nombre = trim((string) ($p['nombre_cliente'] ?? '')) ?: ($cliente->nombre ?? '');
            if ($nombre === '') {
                continue;
            }

            $direccion = trim((string) ($p['direccion'] ?? '')) ?: ($cliente->direccion ?? '');
            $telefono  = trim((string) ($p['telefono'] ?? '')) ?: ($cliente->telefono ?? '');
            $estado    = (string) ($p['estado'] ?? 'pendiente');
            if (!array_key_exists($estado, RutaParada::ESTADOS)) {
                $estado = 'pendiente';
            }

            $attrs = [
                'cliente_id'     => $cliente->id ?? null,
                'nombre_cliente' => $nombre,
                'direccion'      => $direccion !== '' ? $direccion : null,
                'telefono'       => $telefono !== '' ? $telefono : null,
                'nota'           => trim((string) ($p['nota'] ?? '')) ?: null,
                'monto_esperado' => round(max(0, (float) ($p['monto_esperado'] ?? 0)), 2),
                'monto_cobrado'  => round(max(0, (float) ($p['monto_cobrado'] ?? 0)), 2),
                'estado'         => $estado,
                'orden'          => $i + 1,
            ];

            $parada = null;
            if (!empty($p['id'])) {
                $parada = RutaParada::where('ruta_id', $ruta->id)->find((int) $p['id']);
            }

            if ($parada) {
                $parada->update($attrs);
            } else {
                $parada = RutaParada::create(array_merge($attrs, ['ruta_id' => $ruta->id]));
            }

            $keep[] = $parada->id;
            if ($parada->cliente_id) {
                $clientesAsignados[] = $parada->cliente_id;
            }
        }

        if (!empty($keep)) {
            RutaParada::where('ruta_id', $ruta->id)->whereNotIn('id', $keep)->delete();
        } else {
            RutaParada::where('ruta_id', $ruta->id)->delete();
        }

        if (!empty($clientesAsignados)) {
            Cliente::whereIn('id', array_unique($clientesAsignados))->update(['ruta' => $ruta->nombre]);
        }
    }

    private function rutaData(Ruta $r): array
    {
        $r->loadMissing(['usuario', 'paradas']);

        return [
            'id'            => $r->id,
            'codigo'        => $r->codigo,
            'nombre'        => $r->nombre,
            'descripcion'   => $r->descripcion,
            'sucursal'      => $r->sucursal,
            'zona'          => $r->zona,
            'estado'        => $r->estado,
            'estado_label'  => $r->estado_label,
            'usuario_id'    => $r->usuario_id,
            'usuario'       => $r->usuario->nombre ?? 'Sin asignar',
            'vehiculo'      => $r->vehiculo,
            'placa'         => $r->placa,
            'hora_salida'   => $r->hora_salida ? substr((string) $r->hora_salida, 0, 5) : '',
            'dias'          => $r->dias_array,
            'meta_estimada' => (float) $r->meta_estimada,
            'total_esperado'=> $r->total_esperado,
            'total_cobrado' => $r->total_cobrado,
            'paradas_count' => $r->paradas_count,
            'pendientes'    => $r->paradas_pendientes,
            'cobradas'      => $r->paradas_cobradas,
            'paradas'       => $r->paradas->map(fn (RutaParada $p) => $this->paradaData($p))->values(),
        ];
    }

    private function paradaData(RutaParada $p): array
    {
        return [
            'id'             => $p->id,
            'cliente_id'     => $p->cliente_id,
            'nombre_cliente' => $p->nombre_cliente,
            'direccion'      => $p->direccion,
            'telefono'       => $p->telefono,
            'nota'           => $p->nota,
            'monto_esperado' => (float) $p->monto_esperado,
            'monto_cobrado'  => (float) $p->monto_cobrado,
            'estado'         => $p->estado,
            'estado_label'   => $p->estado_label,
            'orden'          => (int) $p->orden,
        ];
    }

    private function filaHtml(Ruta $ruta): string
    {
        return '';
    }

    private function sucursales(): array
    {
        $defaults = [
            'Apex Technology - Matriz',
            'Sucursal Las Palmeras',
            'Sucursal Central',
            'Sucursal Norte',
            'Sucursal Sur',
        ];

        $deRutas = Ruta::whereNotNull('sucursal')->where('sucursal', '<>', '')
            ->distinct()->pluck('sucursal')->all();
        $deCajas = Caja::whereNotNull('sucursal')->where('sucursal', '<>', '')
            ->distinct()->pluck('sucursal')->all();

        return array_values(array_unique(array_merge($defaults, $deRutas, $deCajas)));
    }
}
