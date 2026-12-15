<?php
namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Configuracion;
use App\Models\Impresora;
use App\Models\Usuario;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    private const CHECKBOX_KEYS = [
        'precio_incluye_iva',
        'pdf_mostrar_qr',
        'pdf_mostrar_bancos',
        'pdf_marca_agua',
        'pos_permitir_sin_stock',
        'pos_requerir_caja_abierta',
        'pos_auto_imprimir_ticket',
        'caja_cerrar_solo_dueno',
        'caja_requerir_conteo_ciego',
    ];

    public function index()
    {
        $this->requireAdmin();
        $config = Configuracion::all_config();

        $cajas = Caja::orderBy('sucursal')->orderBy('id')->get();
        $sucursalesActivas = $cajas->pluck('sucursal')
            ->filter(fn ($s) => filled($s))
            ->unique()
            ->count() ?: 1;
        $personalActivo = Usuario::where('activo', 1)->count();
        $impresorasLinea = Impresora::where('activa', 1)->count();

        $cuentasBancarias = 0;
        if (!empty($config['banco1_nombre']) || !empty($config['banco1_numero'])) {
            $cuentasBancarias++;
        }
        if (!empty($config['banco2_nombre']) || !empty($config['banco2_numero'])) {
            $cuentasBancarias++;
        }
        if ($cuentasBancarias === 0 && !isset($config['banco1_nombre'])) {
            $cuentasBancarias = 2; // Valores predeterminados mostrados inicialmente
        }

        return view('configuracion.index', compact(
            'config',
            'cajas',
            'sucursalesActivas',
            'personalActivo',
            'impresorasLinea',
            'cuentasBancarias'
        ));
    }

    public function update(Request $request)
    {
        $this->requireAdmin();

        $request->validate([
            'nombre_negocio' => 'required|string|max:100',
            'moneda'         => 'required|string|max:10',
            'simbolo_moneda' => 'required|string|max:5',
            'iva'            => 'required|numeric|min:0|max:100',
            'retencion'      => 'nullable|numeric|min:0|max:100',
            'decimales'      => 'nullable|integer|in:0,2,4',
            'direccion'      => 'nullable|string|max:255',
            'telefono'       => 'nullable|string|max:40',
            'whatsapp'       => 'nullable|string|max:40',
            'email_negocio'  => 'nullable|email|max:120',
            'logo_file'      => 'nullable|file|mimes:png,jpg,jpeg,svg,webp,gif,bmp,avif|max:4096',
        ]);

        // Manejo de logo
        if ($request->input('eliminar_logo') === '1') {
            $oldPath = Configuracion::get('logo_path');
            if ($oldPath && str_starts_with($oldPath, 'uploads/config/') && file_exists(public_path($oldPath))) {
                @unlink(public_path($oldPath));
            }
            Configuracion::set('logo_path', '');
            Configuracion::set('logo_nombre', '');
        }

        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $dir = public_path('uploads/config');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $oldPath = Configuracion::get('logo_path');
            if ($oldPath && str_starts_with($oldPath, 'uploads/config/') && file_exists(public_path($oldPath))) {
                @unlink(public_path($oldPath));
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = 'logo-empresa-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            Configuracion::set('logo_path', 'uploads/config/' . $filename);
            Configuracion::set('logo_nombre', $file->getClientOriginalName());
        }

        // Guardar checkboxes explícitamente (1 o 0)
        foreach (self::CHECKBOX_KEYS as $cbKey) {
            Configuracion::set($cbKey, $request->boolean($cbKey) ? '1' : '0');
        }

        // Guardar resto de campos
        $ignorar = array_merge(['_token', '_method', 'logo_file', 'eliminar_logo'], self::CHECKBOX_KEYS);
        foreach ($request->except($ignorar) as $clave => $valor) {
            if (is_array($valor)) {
                $valor = json_encode($valor, JSON_UNESCAPED_UNICODE);
            }
            Configuracion::set((string) $clave, $valor !== null ? (string) $valor : '');
        }

        return back()->with('success', 'Configuración del negocio guardada correctamente.');
    }

    public function respaldo()
    {
        $this->requireAdmin();
        $payload = [
            'generado_en' => now()->toIso8601String(),
            'sistema'     => 'Sistema de Ventas 2026',
            'config'      => Configuracion::all_config(),
        ];

        $filename = 'respaldo-configuracion-' . now()->format('Ymd-His') . '.json';
        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public function restaurar()
    {
        $this->requireAdmin();

        $defaults = [
            'logo_tamano'              => 'md',
            'moneda'                   => 'USD',
            'simbolo_moneda'           => '$',
            'decimales'                => '2',
            'iva'                      => '13',
            'retencion'                => '1',
            'precio_incluye_iva'       => '1',
            'color_primario'           => '#2563eb',
            'pdf_formato'              => 'carta',
            'pdf_mostrar_qr'           => '1',
            'pdf_mostrar_bancos'       => '1',
            'pdf_marca_agua'           => '0',
            'pos_permitir_sin_stock'   => '0',
            'pos_requerir_caja_abierta'=> '1',
            'pos_auto_imprimir_ticket' => '1',
            'caja_cerrar_solo_dueno'   => '1',
            'caja_requerir_conteo_ciego'=> '0',
        ];

        foreach ($defaults as $k => $v) {
            Configuracion::set($k, $v);
        }

        return back()->with('success', 'Valores predeterminados de configuración restaurados.');
    }
}
