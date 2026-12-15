<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, DashboardController,
    ProductoController, VentaController, ClienteController,
    ReporteController, CompraController, CajaController,
    ConfiguracionController, UsuarioController,
    CategoriaController, ProveedorController,
    SubcategoriaController, InventarioController,
    CreditoController, CotizacionController,
    ImpresoraController, HojaConteoController
};

// ── AUTH ────────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth.session')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/contenido-sistema', [DashboardController::class, 'contenidoSistema'])->name('dashboard.contenido');

    // Perfil
    Route::get('/perfil',  [AuthController::class, 'perfil'])->name('perfil');
    Route::post('/perfil', [AuthController::class, 'actualizarPerfil'])->name('perfil.update');

    // ── VENTAS ──────────────────────────────────────────────────
    Route::get('/ventas',                [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/nueva',          [VentaController::class, 'nueva'])->name('ventas.nueva');
    Route::get('/ventas/por-vendedor',   [VentaController::class, 'porVendedor'])->name('ventas.vendedor');
    Route::get('/ventas/por-vendedor/csv', [VentaController::class, 'porVendedorCsv'])->name('ventas.vendedor.csv');
    Route::get('/ventas/por-vendedor/pdf', [VentaController::class, 'porVendedorPdf'])->name('ventas.vendedor.pdf');
    Route::post('/ventas/por-vendedor/liquidar', [VentaController::class, 'liquidarComisiones'])->name('ventas.vendedor.liquidar');
    Route::post('/ventas',               [VentaController::class, 'store'])->name('ventas.guardar');
        Route::get('/ventas/{id}/pdf',       [VentaController::class, 'pdf'])->name('ventas.pdf');
    Route::get('/ventas/{id}',           [VentaController::class, 'show'])->name('ventas.ver');
    Route::patch('/ventas/{id}/anular',  [VentaController::class, 'anular'])->name('ventas.anular');

    // ── CLIENTES ────────────────────────────────────────────────
    Route::get('/clientes',              [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear',        [ClienteController::class, 'create'])->name('clientes.crear');
    Route::get('/clientes/buscar',       [ClienteController::class, 'search'])->name('clientes.buscar');
    Route::get('/clientes/{id}',         [ClienteController::class, 'show'])->name('clientes.show');
    Route::get('/clientes/{id}/editar',  [ClienteController::class, 'edit'])->name('clientes.editar');
    Route::get('/clientes/{id}/eliminar',[ClienteController::class, 'confirmDelete'])->name('clientes.confirmar_eliminar');
    Route::post('/clientes',             [ClienteController::class, 'store'])->name('clientes.guardar');
    Route::put('/clientes/{id}',         [ClienteController::class, 'update'])->name('clientes.actualizar');
    Route::delete('/clientes/{id}',      [ClienteController::class, 'destroy'])->name('clientes.eliminar');

    // ── PRODUCTOS ───────────────────────────────────────────────
    Route::get('/productos',             [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/catalogo',    [ProductoController::class, 'catalogo'])->name('productos.catalogo');
    Route::get('/productos/buscar',      [ProductoController::class, 'search'])->name('productos.buscar');
    Route::get('/productos/crear',       [ProductoController::class, 'create'])->name('productos.crear');
    Route::post('/productos',            [ProductoController::class, 'store'])->name('productos.guardar');
    Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->name('productos.editar');
    Route::put('/productos/{id}',        [ProductoController::class, 'update'])->name('productos.actualizar');
    Route::delete('/productos/{id}',     [ProductoController::class, 'destroy'])->name('productos.eliminar');
    Route::patch('/productos/{id}/activar', [ProductoController::class, 'activar'])->name('productos.activar');

    // ── CATEGORÍAS / SUBCATEGORÍAS ──────────────────────────────
    Route::get('/categorias',                  [CategoriaController::class,    'index'])->name('categorias.index');
    Route::get('/categorias/crear',            [CategoriaController::class,    'create'])->name('categorias.crear');
    Route::get('/categorias/{id}/editar',      [CategoriaController::class,    'edit'])->name('categorias.editar');
    Route::get('/categorias/{id}/eliminar',    [CategoriaController::class,    'confirmDelete'])->name('categorias.confirmar_eliminar');
    Route::post('/categorias',                 [CategoriaController::class,    'store'])->name('categorias.guardar');
    Route::put('/categorias/{id}',             [CategoriaController::class,    'update'])->name('categorias.actualizar');
    Route::delete('/categorias/{id}',          [CategoriaController::class,    'destroy'])->name('categorias.eliminar');

    Route::get('/subcategorias',                  [SubcategoriaController::class, 'index'])->name('subcategorias.index');
    Route::get('/subcategorias/crear',            [SubcategoriaController::class, 'create'])->name('subcategorias.crear');
    Route::get('/subcategorias/{id}/editar',      [SubcategoriaController::class, 'edit'])->name('subcategorias.editar');
    Route::get('/subcategorias/{id}/eliminar',    [SubcategoriaController::class, 'confirmDelete'])->name('subcategorias.confirmar_eliminar');
    Route::post('/subcategorias',                 [SubcategoriaController::class, 'store'])->name('subcategorias.guardar');
    Route::put('/subcategorias/{id}',             [SubcategoriaController::class, 'update'])->name('subcategorias.actualizar');
    Route::delete('/subcategorias/{id}',          [SubcategoriaController::class, 'destroy'])->name('subcategorias.eliminar');
    Route::get('/subcategorias/por-categoria/{id}', [SubcategoriaController::class, 'porCategoria'])->name('subcategorias.por_categoria');

    // ── INVENTARIO ──────────────────────────────────────────────
    Route::get('/inventario/compras',               [CompraController::class,     'index'])->name('compras.index');
    Route::get('/inventario/compras/crear',          [CompraController::class,     'create'])->name('compras.crear');
    Route::post('/inventario/compras',               [CompraController::class,     'store'])->name('compras.guardar');
        Route::get('/inventario/compras/{id}/pdf',       [CompraController::class, 'pdf'])->name('compras.pdf');
    Route::get('/inventario/compras/{id}',           [CompraController::class,     'show'])->name('compras.ver');
    Route::patch('/inventario/compras/{id}/anular',  [CompraController::class,     'anular'])->name('compras.anular');
Route::patch('/inventario/compras/{id}/retransmitir', [CompraController::class, 'retransmitir'])->name('compras.retransmitir');
    Route::get('/inventario/stock',                  [InventarioController::class, 'stock'])->name('inventario.stock');
    Route::get('/inventario/stock-lote',             [InventarioController::class, 'stockLote'])->name('inventario.stock_lote');
Route::patch('/inventario/stock-lote/{id}',       [InventarioController::class, 'updateLote'])->name('inventario.stock_lote.update');
        Route::get('/inventario/traslados/{id}/pdf',     [InventarioController::class, 'trasladoPdf'])->name('inventario.traslados.pdf');
    Route::get('/inventario/traslados',              [InventarioController::class, 'traslados'])->name('inventario.traslados');
    Route::post('/inventario/traslados',             [InventarioController::class, 'storeTraslado'])->name('inventario.traslados.store');
    Route::get('/inventario/margenes',               [InventarioController::class, 'margenes'])->name('inventario.margenes');
    Route::get('/inventario/margenes/csv',           [InventarioController::class, 'margenesCsv'])->name('inventario.margenes.csv');
    Route::get('/inventario/margenes/pdf',           [InventarioController::class, 'margenesPdf'])->name('inventario.margenes.pdf');
    Route::patch('/inventario/margenes/{id}/precio', [InventarioController::class, 'margenesActualizarPrecio'])->name('inventario.margenes.precio');
    Route::post('/inventario/margenes/fijar-sugeridos', [InventarioController::class, 'margenesFijarSugeridos'])->name('inventario.margenes.fijar');
    Route::get('/inventario/vencimientos',           [InventarioController::class, 'vencimientos'])->name('inventario.vencimientos');
    Route::get('/inventario/vencimientos/csv',       [InventarioController::class, 'vencimientosCsv'])->name('inventario.vencimientos.csv');
    Route::get('/inventario/vencimientos/pdf',       [InventarioController::class, 'vencimientosPdf'])->name('inventario.vencimientos.pdf');
    Route::patch('/inventario/vencimientos/lotes/{id}/fecha', [InventarioController::class, 'vencimientoFecha'])->name('inventario.vencimientos.fecha');
    Route::put('/inventario/vencimientos/lotes/{id}/promocion', [InventarioController::class, 'vencimientoPromocion'])->name('inventario.vencimientos.promocion');
    Route::delete('/inventario/vencimientos/lotes/{id}/promocion', [InventarioController::class, 'vencimientoQuitarPromocion'])->name('inventario.vencimientos.promocion.quitar');
    Route::post('/inventario/vencimientos/lotes/{id}/retirar', [InventarioController::class, 'vencimientoRetirar'])->name('inventario.vencimientos.retirar');

    // ── HOJA DE CONTEO ──────────────────────────────────────────
    Route::get('/inventario/hoja-conteo',            [HojaConteoController::class, 'index'])->name('inventario.hoja_conteo');
    Route::post('/inventario/hoja-conteo/guardar',   [HojaConteoController::class, 'guardar'])->name('inventario.hoja_conteo.guardar');
    Route::post('/inventario/hoja-conteo/config',    [HojaConteoController::class, 'config'])->name('inventario.hoja_conteo.config');
    Route::post('/inventario/hoja-conteo/igualar',   [HojaConteoController::class, 'igualar'])->name('inventario.hoja_conteo.igualar');
    Route::post('/inventario/hoja-conteo/reiniciar', [HojaConteoController::class, 'reiniciar'])->name('inventario.hoja_conteo.reiniciar');
    Route::post('/inventario/hoja-conteo/aplicar',   [HojaConteoController::class, 'aplicar'])->name('inventario.hoja_conteo.aplicar');
    Route::get('/inventario/hoja-conteo/csv',        [HojaConteoController::class, 'csv'])->name('inventario.hoja_conteo.csv');
    Route::get('/inventario/hoja-conteo/pdf',        [HojaConteoController::class, 'pdf'])->name('inventario.hoja_conteo.pdf');

    // ── PROVEEDORES ─────────────────────────────────────────────
    Route::get('/proveedores',                   [ProveedorController::class, 'index'])->name('proveedores.index');
    Route::get('/proveedores/crear',             [ProveedorController::class, 'create'])->name('proveedores.crear');
    Route::get('/proveedores/{id}/editar',       [ProveedorController::class, 'edit'])->name('proveedores.editar');
    Route::get('/proveedores/{id}/eliminar',     [ProveedorController::class, 'confirmDelete'])->name('proveedores.confirmar_eliminar');
    Route::post('/proveedores',                  [ProveedorController::class, 'store'])->name('proveedores.guardar');
    Route::put('/proveedores/{id}',              [ProveedorController::class, 'update'])->name('proveedores.actualizar');
    Route::delete('/proveedores/{id}',           [ProveedorController::class, 'destroy'])->name('proveedores.eliminar');

    // ── CUENTAS POR COBRAR ──────────────────────────────────────
    Route::get('/creditos',              [CreditoController::class, 'index'])->name('creditos.index');
    Route::get('/creditos/{id}',         [CreditoController::class, 'show'])->name('creditos.show');
    Route::post('/creditos/{id}/pago',   [CreditoController::class, 'registrarPago'])->name('creditos.pago');

    // ── COTIZACIONES ─────────────────────────────────────────────
    Route::get('/cotizaciones',                      [CotizacionController::class, 'index'])->name('cotizaciones.index');
    Route::get('/cotizaciones/nueva',                [CotizacionController::class, 'nueva'])->name('cotizaciones.nueva');
    Route::post('/cotizaciones',                     [CotizacionController::class, 'store'])->name('cotizaciones.store');
    Route::get('/cotizaciones/{id}/pdf',             [CotizacionController::class, 'pdf'])->name('cotizaciones.pdf');
    Route::get('/cotizaciones/{id}',                 [CotizacionController::class, 'show'])->name('cotizaciones.show');
    Route::post('/cotizaciones/{id}/convertir',      [CotizacionController::class, 'convertir'])->name('cotizaciones.convertir');
    Route::patch('/cotizaciones/{id}/anular',        [CotizacionController::class, 'anular'])->name('cotizaciones.anular');

    // ── IMPRESORAS ───────────────────────────────────────────────
    Route::get('/impresoras',                   [ImpresoraController::class, 'index'])->name('impresoras.index');
    Route::post('/impresoras',                  [ImpresoraController::class, 'store'])->name('impresoras.guardar');
    Route::post('/impresoras/ticket-config',    [ImpresoraController::class, 'guardarTicket'])->name('impresoras.ticket_config');
    Route::post('/impresoras/ruteo',            [ImpresoraController::class, 'guardarRuteo'])->name('impresoras.ruteo');
    Route::post('/impresoras/cola/limpiar',     [ImpresoraController::class, 'limpiarCola'])->name('impresoras.cola.limpiar');
    Route::get('/impresoras/cola/{id}/reintentar', [ImpresoraController::class, 'reintentarCola'])->name('impresoras.cola.reintentar');
    Route::get('/impresoras/prueba',            [ImpresoraController::class, 'prueba'])->name('impresoras.prueba');
    Route::post('/impresoras/{id}/predeterminada', [ImpresoraController::class, 'predeterminada'])->name('impresoras.predeterminada');
    Route::post('/impresoras/{id}/toggle',      [ImpresoraController::class, 'toggle'])->name('impresoras.toggle');
    Route::put('/impresoras/{id}',              [ImpresoraController::class, 'update'])->name('impresoras.actualizar');
    Route::delete('/impresoras/{id}',           [ImpresoraController::class, 'destroy'])->name('impresoras.eliminar');
    Route::get('/impresoras/ticket/{id}',       [ImpresoraController::class, 'ticket'])->name('impresoras.ticket');

    // ── CAJA Y CORTE ─────────────────────────────────────────────
    Route::get('/caja',                  [CajaController::class, 'index'])->name('caja.index');
    Route::get('/caja/corte-admin',      [CajaController::class, 'administrarCorte'])->name('caja.administrar_corte');
    Route::get('/caja/apertura',         [CajaController::class, 'formApertura'])->name('caja.form_apertura');
    Route::get('/caja/corte-x/{id}',     [CajaController::class, 'corteX'])->name('caja.corte_x');
    Route::post('/caja/abrir',           [CajaController::class, 'abrir'])->name('caja.abrir');
    Route::post('/caja/cerrar',          [CajaController::class, 'cerrar'])->name('caja.cerrar');
    Route::post('/caja/gasto',           [CajaController::class, 'registrarGasto'])->name('caja.gasto');
    Route::delete('/caja/movimientos/{id}', [CajaController::class, 'eliminarMovimiento'])->name('caja.movimientos.eliminar');
    Route::get('/caja/movimientos',      [CajaController::class, 'movimientos'])->name('caja.movimientos');
    Route::get('/caja/corte/{id}',       [CajaController::class, 'corte'])->name('caja.corte');
    Route::get('/caja/historial',        [CajaController::class, 'historial'])->name('caja.historial');

    // ── REPORTES ─────────────────────────────────────────────────
        Route::get('/reportes/estadisticas', [ReporteController::class, 'estadisticas'])->name('reportes.estadisticas');
    Route::get('/reportes',              [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/imprimir',     [ReporteController::class, 'imprimir'])->name('reportes.imprimir');
    Route::get('/reportes/exportar',     [ReporteController::class, 'exportCsv'])->name('reportes.exportar');
    Route::get('/reportes/resumen-mensual/csv', [ReporteController::class, 'exportResumenCsv'])->name('reportes.resumen.csv');
    Route::get('/reportes/hoja-conteo/pdf', fn() => redirect()->route('inventario.hoja_conteo.pdf'))->name('reportes.hoja_conteo.pdf');
    Route::get('/reportes/hoja-conteo',     fn() => redirect()->route('inventario.hoja_conteo'))->name('reportes.hoja_conteo');
    Route::get('/reportes/kardex',                [ReporteController::class, 'kardexBuscar'])->name('reportes.kardex.buscar');
    Route::get('/reportes/kardex/export/csv',     [ReporteController::class, 'kardexCsv'])->name('reportes.kardex.csv');
    Route::get('/reportes/kardex/export/pdf',     [ReporteController::class, 'kardexPdf'])->name('reportes.kardex.pdf');
    Route::get('/reportes/kardex/{id}/pdf',       [ReporteController::class, 'kardexDetallePdf'])->name('reportes.kardex.detalle_pdf');
    Route::get('/reportes/kardex/{id}/excel',     [ReporteController::class, 'kardexExcel'])->name('reportes.kardex.excel');
    Route::get('/reportes/kardex/{id}',           [ReporteController::class, 'kardex'])->name('reportes.kardex');

    // ── ADMIN ─────────────────────────────────────────────────────
    Route::get('/usuarios',               [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear',         [UsuarioController::class, 'create'])->name('usuarios.crear');
    Route::get('/usuarios/{id}/editar',   [UsuarioController::class, 'edit'])->name('usuarios.editar');
    Route::get('/usuarios/{id}/eliminar', [UsuarioController::class, 'confirmDelete'])->name('usuarios.confirmar_eliminar');
    Route::delete('/usuarios/{id}',       [UsuarioController::class, 'destroy'])->name('usuarios.eliminar');
    Route::post('/usuarios',              [UsuarioController::class, 'store'])->name('usuarios.guardar');
    Route::put('/usuarios/{id}',          [UsuarioController::class, 'update'])->name('usuarios.actualizar');
    Route::patch('/usuarios/{id}/toggle', [UsuarioController::class, 'toggle'])->name('usuarios.toggle');

    Route::get('/configuracion',          [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::post('/configuracion',         [ConfiguracionController::class, 'update'])->name('configuracion.update');
});
