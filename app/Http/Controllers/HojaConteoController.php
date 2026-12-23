<?php

namespace App\Http\Controllers;

use App\Models\{Producto, Categoria, AuditoriaActividad, Configuracion};
use App\Support\PdfRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HojaConteoController extends Controller
{
    private const SESSION_KEY = 'hoja_conteo';
    private const META_KEY    = 'hoja_conteo_meta';

    // ── Pantalla principal ───────────────────────────────────
    public function index()
    {
        $data = $this->construirHoja();

        $categorias = Categoria::orderBy('nombre')->get();

        $sucursales = DB::table('sucursales')
            ->orderBy('nombre')
            ->pluck('nombre')
            ->merge(['LAS PALMERAS', 'Sucursal Central', 'Sucursal Norte', 'Sucursal Sur', 'Bodega Principal'])
            ->unique()
            ->values();

        return view('inventario.hoja_conteo', [
            'filas'        => $data['filas'],
            'resumen'      => $data['resumen'],
            'bodega'       => $data['bodega'],
            'ciego'        => $data['ciego'],
            'categorias'   => $categorias,
            'sucursales'   => $sucursales,
        ]);
    }

    // ── Guardar un conteo (AJAX) ─────────────────────────────
    public function guardar(Request $request)
    {
        $data = $request->validate([
            'producto_id' => 'required|integer|exists:productos,id',
            'conteo'      => 'nullable|integer|min:0|max:1000000',
            'obs'         => 'nullable|string|max:255',
        ]);

        $hoja = session(self::SESSION_KEY, []);
        $id   = (int) $data['producto_id'];

        $hoja[$id] = [
            'conteo' => $request->exists('conteo') && $data['conteo'] !== null ? (int) $data['conteo'] : null,
            'obs'    => $data['obs'] ?? '',
        ];

        session([self::SESSION_KEY => $hoja]);

        return response()->json(['ok' => true]);
    }

    // ── Conteo ciego / bodega ────────────────────────────────
    public function config(Request $request)
    {
        $data = $request->validate([
            'ciego'  => 'nullable|boolean',
            'bodega' => 'nullable|string|max:120',
        ]);

        $meta       = session(self::META_KEY, []);
        $ciegoAntes = (bool) ($meta['ciego'] ?? false);

        if ($request->has('ciego')) {
            $meta['ciego'] = (bool) ($data['ciego'] ?? false);
        }
        if (!empty($data['bodega'])) {
            $meta['bodega'] = $data['bodega'];
        }

        session([self::META_KEY => $meta]);

        if ((bool) ($meta['ciego'] ?? false) !== $ciegoAntes) {
            $msg = !empty($meta['ciego'])
                ? 'Conteo ciego activado: las existencias del sistema están ocultas.'
                : 'Stock del sistema visible nuevamente.';
        } else {
            $msg = 'Bodega actualizada correctamente.';
        }

        return redirect()->route('inventario.hoja_conteo')->with('success', $msg);
    }

    // ── Igualar pendientes al stock del sistema ──────────────
    public function igualar()
    {
        $hoja = session(self::SESSION_KEY, []);

        Producto::activo()->get(['id', 'stock'])->each(function ($p) use (&$hoja) {
            $actual = $hoja[$p->id] ?? [];
            if (!array_key_exists('conteo', $actual) || $actual['conteo'] === null) {
                $hoja[$p->id] = [
                    'conteo' => (int) $p->stock,
                    'obs'    => $actual['obs'] ?? '',
                ];
            }
        });

        session([self::SESSION_KEY => $hoja]);

        return redirect()->route('inventario.hoja_conteo')
            ->with('success', 'Se igualaron los productos pendientes al stock del sistema.');
    }

    // ── Reiniciar hoja ───────────────────────────────────────
    public function reiniciar()
    {
        session()->forget([self::SESSION_KEY, self::META_KEY]);

        return redirect()->route('inventario.hoja_conteo')
            ->with('success', 'Hoja de conteo reiniciada.');
    }

    // ── Aplicar ajuste de inventario ─────────────────────────
    public function aplicar()
    {
        $this->requireAdmin();

        $hoja = session(self::SESSION_KEY, []);
        if (empty($hoja)) {
            return back()->with('error', 'No hay conteos registrados para aplicar.');
        }

        $productos = Producto::activo()->get()->keyBy('id');
        $ajustes   = [];

        foreach ($hoja as $id => $item) {
            if (!isset($productos[$id])) continue;

            $conteo = $item['conteo'] ?? null;
            if ($conteo === null) continue;

            $p    = $productos[$id];
            $diff = (int) $conteo - (int) $p->stock;
            if ($diff === 0) continue;

            $ajustes[] = [
                'producto' => $p,
                'anterior' => (int) $p->stock,
                'nuevo'    => (int) $conteo,
                'diff'     => $diff,
                'costo'    => (float) $p->precio_compra,
                'obs'      => $item['obs'] ?? '',
            ];
        }

        if (empty($ajustes)) {
            return back()->with('error', 'No hay diferencias pendientes de ajuste.');
        }

        DB::transaction(function () use ($ajustes) {
            foreach ($ajustes as $a) {
                $a['producto']->update(['stock' => $a['nuevo']]);
            }

            $detalle = collect($ajustes)->map(function ($a) {
                $extra = $a['obs'] !== '' ? " | Obs: {$a['obs']}" : '';
                return "{$a['producto']->nombre}: {$a['anterior']} → {$a['nuevo']} ({$a['diff']}){$extra}";
            })->implode(' || ');

            $impacto = collect($ajustes)->sum(fn ($a) => $a['diff'] * $a['costo']);

            AuditoriaActividad::registrar(
                'Inventario',
                'Ajuste por Hoja de Conteo',
                $detalle,
                round(abs($impacto), 2)
            );
        });

        session()->forget(self::SESSION_KEY);

        $n = count($ajustes);

        return redirect()->route('inventario.hoja_conteo')
            ->with('success', "Se aplicaron {$n} ajuste(s) de inventario correctamente.");
    }

    // ── Exportar CSV ─────────────────────────────────────────
    public function csv()
    {
        $data   = $this->construirHoja();
        $nombre = 'hoja-conteo-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM para Excel

            fputcsv($out, [
                'Producto', 'Código de barras', 'Categoria', 'Costo Unitario', 'Stock Sistema',
                'Conteo Real', 'Diferencia', 'Impacto', 'Observaciones',
            ]);

            foreach ($data['filas'] as $f) {
                fputcsv($out, [
                    $f['producto']->nombre,
                    $f['producto']->codigo_barras ?? '',
                    $f['producto']->categoria->nombre ?? '',
                    number_format((float) $f['producto']->precio_compra, 2, '.', ''),
                    $f['producto']->stock,
                    $f['conteo'] === null ? '' : $f['conteo'],
                    $f['diff'] === null ? '' : $f['diff'],
                    $f['impacto'] === null ? '' : number_format($f['impacto'], 2, '.', ''),
                    $f['obs'],
                ]);
            }

            fclose($out);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ── Reporte PDF / Imprimir ───────────────────────────────
    public function pdf()
    {
        $data   = $this->construirHoja();
        $config = Configuracion::all_config();

        return PdfRenderer::fromView('inventario.hoja_conteo_pdf', [
            'filas'       => $data['filas'],
            'resumen'     => $data['resumen'],
            'bodega'      => $data['bodega'],
            'ciego'       => $data['ciego'],
            'config'      => $config,
            'responsable' => session('user.nombre') ?? 'Administrador',
        ], [
            'filename' => 'hoja-conteo.pdf',
        ]);
    }

    // ── Construcción de la hoja (compartida) ─────────────────
    private function construirHoja(): array
    {
        $productos = Producto::activo()
            ->with(['categoria', 'subcategoria'])
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get();

        $hoja = session(self::SESSION_KEY, []);
        $meta = session(self::META_KEY, []);

        $bodega = $meta['bodega'] ?? 'Bodega Principal - Matriz';
        $ciego  = (bool) ($meta['ciego'] ?? false);

        $filas = $productos->map(function ($p) use ($hoja) {
            $item   = $hoja[$p->id] ?? [];
            $conteo = array_key_exists('conteo', $item) ? $item['conteo'] : null;
            $obs    = $item['obs'] ?? '';

            $diff    = $conteo === null ? null : (int) $conteo - (int) $p->stock;
            $impacto = $diff === null ? null : round($diff * (float) $p->precio_compra, 2);

            return [
                'producto' => $p,
                'conteo'   => $conteo,
                'obs'      => $obs,
                'diff'     => $diff,
                'impacto'  => $impacto,
            ];
        });

        $total      = $filas->count();
        $contados   = $filas->filter(fn ($f) => $f['conteo'] !== null)->count();
        $cuadrados  = $filas->filter(fn ($f) => $f['diff'] === 0)->count();
        $pendientes = $total - $contados;
        $diferencias = $filas->filter(fn ($f) => $f['diff'] !== null && $f['diff'] !== 0)->count();
        $sobrantes  = $filas->filter(fn ($f) => ($f['diff'] ?? 0) > 0)->count();
        $faltantes  = $filas->filter(fn ($f) => ($f['diff'] ?? 0) < 0)->count();
        $impacto    = round($filas->sum(fn ($f) => $f['impacto'] ?? 0), 2);
        $progreso   = $total > 0 ? (int) round($contados / $total * 100) : 0;

        return [
            'filas'  => $filas,
            'bodega' => $bodega,
            'ciego'  => $ciego,
            'resumen' => compact(
                'total', 'contados', 'cuadrados', 'pendientes',
                'diferencias', 'sobrantes', 'faltantes', 'impacto', 'progreso'
            ),
        ];
    }
}
