<?php
namespace App\Support;

use App\Models\Usuario;
use Illuminate\Support\Collection;

/**
 * Catálogo único de permisos, roles operativos y plantillas por defecto
 * para la Gestión de Usuarios y Permisos.
 */
class Permisos
{
    /** Permisos granulares del sistema (orden de la matriz operativa). */
    public const LISTA = [
        // Ventas / POS
        'dashboard' => [
            'label'  => 'Ver dashboard e indicadores',
            'modulo' => 'General',
            'icono'  => 'fa-gauge',
        ],
        'facturar' => [
            'label'  => 'Facturar en POS y cobrar ventas',
            'modulo' => 'Ventas',
            'icono'  => 'fa-receipt',
        ],
        'ventas_ver' => [
            'label'  => 'Ver historial de ventas y tickets',
            'modulo' => 'Ventas',
            'icono'  => 'fa-file-invoice',
        ],
        'descuentos' => [
            'label'  => 'Aplicar descuentos en mostrador',
            'modulo' => 'Ventas',
            'icono'  => 'fa-percent',
        ],
        'anulaciones' => [
            'label'  => 'Anular ventas y emitir devoluciones',
            'modulo' => 'Ventas',
            'icono'  => 'fa-rotate-left',
        ],
        'cotizaciones' => [
            'label'  => 'Crear y gestionar cotizaciones',
            'modulo' => 'Ventas',
            'icono'  => 'fa-file-signature',
        ],

        // Clientes / Créditos
        'clientes' => [
            'label'  => 'Gestionar clientes',
            'modulo' => 'Clientes',
            'icono'  => 'fa-users',
        ],
        'creditos' => [
            'label'  => 'Gestionar créditos y cobros (CxC)',
            'modulo' => 'Clientes',
            'icono'  => 'fa-hand-holding-dollar',
        ],

        // Catálogo
        'productos_ver' => [
            'label'  => 'Ver productos y existencias',
            'modulo' => 'Catálogo',
            'icono'  => 'fa-box-open',
        ],
        'productos' => [
            'label'  => 'Crear y editar productos',
            'modulo' => 'Catálogo',
            'icono'  => 'fa-pen-to-square',
        ],
        'productos_eliminar' => [
            'label'  => 'Eliminar productos',
            'modulo' => 'Catálogo',
            'icono'  => 'fa-trash-can',
        ],
        'categorias' => [
            'label'  => 'Gestionar categorías y subcategorías',
            'modulo' => 'Catálogo',
            'icono'  => 'fa-tags',
        ],

        // Compras / Proveedores
        'compras_ver' => [
            'label'  => 'Ver historial de compras',
            'modulo' => 'Compras',
            'icono'  => 'fa-cart-shopping',
        ],
        'compras' => [
            'label'  => 'Registrar compras a proveedores',
            'modulo' => 'Compras',
            'icono'  => 'fa-truck-ramp-box',
        ],
        'compras_anular' => [
            'label'  => 'Anular compras',
            'modulo' => 'Compras',
            'icono'  => 'fa-ban',
        ],
        'proveedores' => [
            'label'  => 'Gestionar proveedores',
            'modulo' => 'Compras',
            'icono'  => 'fa-truck',
        ],

        // Inventario
        'inventario' => [
            'label'  => 'Ver inventario, stock y Kardex',
            'modulo' => 'Inventario',
            'icono'  => 'fa-boxes-stacked',
        ],
        'inventario_ajustar' => [
            'label'  => 'Ajustar stock y hacer traslados',
            'modulo' => 'Inventario',
            'icono'  => 'fa-right-left',
        ],
        'conteos' => [
            'label'  => 'Realizar conteos físicos de inventario',
            'modulo' => 'Inventario',
            'icono'  => 'fa-clipboard-check',
        ],

        // Cajas
        'caja_abrir' => [
            'label'  => 'Abrir y cerrar caja propia',
            'modulo' => 'Cajas',
            'icono'  => 'fa-cash-register',
        ],
        'caja_movimientos' => [
            'label'  => 'Registrar ingresos y egresos de caja',
            'modulo' => 'Cajas',
            'icono'  => 'fa-money-bill-transfer',
        ],
        'caja_cortes' => [
            'label'  => 'Ver y generar cortes X / Z',
            'modulo' => 'Cajas',
            'icono'  => 'fa-file-invoice-dollar',
        ],
        'caja_historial' => [
            'label'  => 'Ver historial de todas las cajas',
            'modulo' => 'Cajas',
            'icono'  => 'fa-clock-rotate-left',
        ],

        // Reportes / Finanzas
        'reportes' => [
            'label'  => 'Ver reportes y estadísticas',
            'modulo' => 'Reportes',
            'icono'  => 'fa-chart-pie',
        ],
        'reportes_exportar' => [
            'label'  => 'Exportar reportes y CSV',
            'modulo' => 'Reportes',
            'icono'  => 'fa-file-export',
        ],
        'costos' => [
            'label'  => 'Ver costos de compra y márgenes',
            'modulo' => 'Finanzas',
            'icono'  => 'fa-chart-line',
        ],

        // Sistema
        'configuracion' => [
            'label'  => 'Cambiar configuración del negocio',
            'modulo' => 'Sistema',
            'icono'  => 'fa-sliders',
        ],
        'impresoras' => [
            'label'  => 'Administrar impresoras y tickets',
            'modulo' => 'Sistema',
            'icono'  => 'fa-print',
        ],
        'sistema' => [
            'label'  => 'Administrar usuarios, roles y permisos',
            'modulo' => 'Sistema',
            'icono'  => 'fa-user-gear',
        ],
    ];

    /** Roles operativos con su lenguaje visual. */
    public const ROLES = [
        'admin' => [
            'label' => 'Administrador',
            'color' => '#e8890c',
            'icono' => 'fa-crown',
            'tope'  => 100,
        ],
        'supervisor' => [
            'label' => 'Supervisor de Tienda',
            'color' => '#7c3aed',
            'icono' => 'fa-user-shield',
            'tope'  => 20,
        ],
        'cajero' => [
            'label' => 'Cajero POS',
            'color' => '#2563eb',
            'icono' => 'fa-cash-register',
            'tope'  => 8,
        ],
        'vendedor' => [
            'label' => 'Vendedor',
            'color' => '#16a34a',
            'icono' => 'fa-user-tie',
            'tope'  => 5,
        ],
        'bodeguero' => [
            'label' => 'Encargado de Inventario',
            'color' => '#0891b2',
            'icono' => 'fa-boxes-stacked',
            'tope'  => 0,
        ],
        'contador' => [
            'label' => 'Auditor / Contador',
            'color' => '#64748b',
            'icono' => 'fa-calculator',
            'tope'  => 0,
        ],
    ];

    /** Roles visibles en la matriz operativa (orden de columnas). */
    public const ROLES_MATRIZ = ['admin', 'supervisor', 'cajero', 'vendedor'];

    /** Plantilla base de permisos por rol. */
    public const PLANTILLAS = [
        'admin' => [
            'dashboard','facturar','ventas_ver','descuentos','anulaciones','cotizaciones',
            'clientes','creditos',
            'productos_ver','productos','productos_eliminar','categorias',
            'compras_ver','compras','compras_anular','proveedores',
            'inventario','inventario_ajustar','conteos',
            'caja_abrir','caja_movimientos','caja_cortes','caja_historial',
            'reportes','reportes_exportar','costos',
            'configuracion','impresoras','sistema',
        ],
        'supervisor' => [
            'dashboard','facturar','ventas_ver','descuentos','anulaciones','cotizaciones',
            'clientes','creditos',
            'productos_ver','productos','categorias',
            'compras_ver','compras','proveedores',
            'inventario','inventario_ajustar','conteos',
            'caja_abrir','caja_movimientos','caja_cortes','caja_historial',
            'reportes','reportes_exportar','costos',
        ],
        'cajero' => [
            'dashboard','facturar','ventas_ver','descuentos','cotizaciones',
            'clientes','creditos',
            'productos_ver',
            'caja_abrir','caja_movimientos','caja_cortes',
            'reportes',
        ],
        'vendedor' => [
            'dashboard','facturar','ventas_ver','descuentos','cotizaciones',
            'clientes',
            'productos_ver',
        ],
        'bodeguero' => [
            'dashboard',
            'productos_ver','productos','categorias',
            'compras_ver','compras','proveedores',
            'inventario','inventario_ajustar','conteos',
            'reportes','costos',
        ],
        'contador' => [
            'dashboard','ventas_ver',
            'clientes','creditos',
            'compras_ver',
            'inventario',
            'caja_historial',
            'reportes','reportes_exportar','costos',
        ],
    ];

    /** Turnos habituales de caja. */
    public const TURNOS = [
        'Turno 1 · Matutino',
        'Turno 2 · Vespertino',
        'Turno 3 · Nocturno',
        'Turno Completo',
    ];

    public static function roles(): array
    {
        return self::ROLES;
    }

    public static function rol(string $rol): array
    {
        return self::ROLES[$rol] ?? [
            'label' => ucfirst($rol),
            'color' => '#64748b',
            'icono' => 'fa-user',
            'tope'  => 0,
        ];
    }

    public static function etiquetaRol(string $rol): string
    {
        return self::rol($rol)['label'];
    }

    /** Permisos por defecto de un rol según su plantilla. */
    public static function plantilla(string $rol): array
    {
        return self::PLANTILLAS[$rol] ?? [];
    }

    /**
     * Permisos efectivos de un usuario: los guardados o, en su defecto,
     * la plantilla de su rol.
     */
    public static function deUsuario(Usuario $usuario): array
    {
        $guardados = $usuario->permisos;

        if (is_array($guardados) && !empty($guardados)) {
            return array_values(array_intersect(array_keys(self::LISTA), $guardados));
        }

        return self::plantilla((string) $usuario->rol);
    }

    /** Matriz de permisos por rol (con overrides persistidos). */
    public static function matriz(): array
    {
        $overrides = \Illuminate\Support\Facades\DB::table('rol_permisos')
            ->get()
            ->groupBy('rol');

        $matriz = [];

        foreach (self::ROLES_MATRIZ as $rol) {
            $base = self::plantilla($rol);
            $map  = [];

            foreach (array_keys(self::LISTA) as $permiso) {
                $map[$permiso] = in_array($permiso, $base, true);
            }

            foreach ($overrides[$rol] ?? [] as $fila) {
                if (array_key_exists($fila->permiso, $map)) {
                    $map[$fila->permiso] = (bool) $fila->activo;
                }
            }

            $matriz[$rol] = $map;
        }

        return $matriz;
    }

    /** Roles adicionales con personal asignado (fuera de la matriz base). */
    public static function rolesExtra(Collection $usuarios): array
    {
        return $usuarios->pluck('rol')
            ->unique()
            ->reject(fn ($rol) => in_array($rol, self::ROLES_MATRIZ, true) || !isset(self::ROLES[$rol]))
            ->values()
            ->all();
    }
}
