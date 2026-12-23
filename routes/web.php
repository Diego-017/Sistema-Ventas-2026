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
    ImpresoraController, HojaConteoController,
    RutaController, CargaInventarioController
};

// ── AUTH ────────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/login/codigo', [AuthController::class, 'loginCodigo'])->name('login.codigo');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth.session')->group(function () {

    // Dashboard (acceso general autenticado)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/contenido-sistema', [DashboardController::class, 'contenidoSistema'])->name('dashboard.contenido');

    // Perfil (cualquier usuario autenticado y activo)
    Route::get('/perfil',                  [AuthController::class, 'perfil'])->name('perfil');
    Route::post('/perfil',                 [AuthController::class, 'actualizarPerfil'])->name('perfil.update');
    Route::get('/perfil/exportar-ventas',  [AuthController::class, 'exportarMisVentas'])->name('perfil.exportar_ventas');

    // ── VENTAS / POS ────────────────────────────────────────────
    Route::middleware('permiso:facturar,ventas_ver,anulaciones,descuentos,reportes')->group(function () {
        Route::get('/ventas',                [VentaController::class, 'index'])->name('ventas.index')->middleware('permiso:ventas_ver,facturar');
        Route::get('/ventas/nueva',          [VentaController::class, 'nueva'])->name('ventas.nueva')->middleware('permiso:facturar');
        Route::get('/ventas/por-vendedor',   [VentaController::class, 'porVendedor'])->name('ventas.vendedor')->middleware('permiso:reportes,ventas_ver');
        Route::get('/ventas/por-vendedor/csv', [VentaController::class, 'porVendedorCsv'])->name('ventas.vendedor.csv')->middleware('permiso:reportes,ventas_ver');
        Route::get('/ventas/por-vendedor/pdf', [VentaController::class, 'porVendedorPdf'])->name('ventas.vendedor.pdf')->middleware('permiso:reportes,ventas_ver');
        Route::post('/ventas/por-vendedor/liquidar', [VentaController::class, 'liquidarComisiones'])->name('ventas.vendedor.liquidar')->middleware('permiso:reportes');
        Route::post('/ventas',               [VentaController::class, 'store'])->name('ventas.guardar')->middleware('permiso:facturar');
        Route::get('/ventas/{id}/pdf',       [VentaController::class, 'pdf'])->name('ventas.pdf')->middleware('permiso:ventas_ver,facturar');
        Route::get('/ventas/{id}/dte-json',  [VentaController::class, 'dteJson'])->name('ventas.dte_json')->middleware('permiso:ventas_ver,facturar');
        Route::get('/ventas/{id}',           [VentaController::class, 'show'])->name('ventas.ver')->middleware('permiso:ventas_ver,facturar');
        Route::patch('/ventas/{id}/anular',  [VentaController::class, 'anular'])->name('ventas.anular')->middleware('permiso:anulaciones');
    });

    // ── CLIENTES ────────────────────────────────────────────────
    Route::middleware('permiso:clientes,creditos,facturar')->group(function () {
        Route::get('/clientes',              [ClienteController::class, 'index'])->name('clientes.index')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/crear',        [ClienteController::class, 'create'])->name('clientes.crear')->middleware('permiso:clientes');
        Route::get('/clientes/buscar',       [ClienteController::class, 'search'])->name('clientes.buscar');
        Route::get('/clientes/rutas',        [RutaController::class, 'index'])->name('rutas.index')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/rutas/exportar',[RutaController::class, 'exportCsv'])->name('rutas.exportar')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/rutas/pdf',     [RutaController::class, 'exportPdf'])->name('rutas.pdf')->middleware('permiso:clientes,creditos');
        Route::post('/clientes/rutas',       [RutaController::class, 'store'])->name('rutas.guardar')->middleware('permiso:clientes');
        Route::put('/clientes/rutas/{id}',   [RutaController::class, 'update'])->name('rutas.actualizar')->middleware('permiso:clientes');
        Route::delete('/clientes/rutas/{id}',[RutaController::class, 'destroy'])->name('rutas.eliminar')->middleware('permiso:clientes');
        Route::patch('/clientes/rutas/{ruta}/paradas/{parada}', [RutaController::class, 'updateParada'])->name('rutas.paradas.actualizar')->middleware('permiso:clientes');
        Route::patch('/clientes/rutas/{id}/liquidar', [RutaController::class, 'liquidar'])->name('rutas.liquidar')->middleware('permiso:clientes');
        Route::get('/clientes/{id}',         [ClienteController::class, 'show'])->name('clientes.show')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/{id}/estado-cuenta-pdf', [ClienteController::class, 'estadoCuentaPdf'])->name('clientes.estado_cuenta_pdf')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/{id}/historial-csv',     [ClienteController::class, 'historialCsv'])->name('clientes.historial_csv')->middleware('permiso:clientes,creditos');
        Route::patch('/clientes/{id}/ajustar-credito', [ClienteController::class, 'ajustarCredito'])->name('clientes.ajustar_credito')->middleware('permiso:clientes,creditos');
        Route::get('/clientes/{id}/editar',  [ClienteController::class, 'edit'])->name('clientes.editar')->middleware('permiso:clientes');
        Route::get('/clientes/{id}/eliminar',[ClienteController::class, 'confirmDelete'])->name('clientes.confirmar_eliminar')->middleware('permiso:clientes');
        Route::post('/clientes',             [ClienteController::class, 'store'])->name('clientes.guardar')->middleware('permiso:clientes');
        Route::put('/clientes/{id}',         [ClienteController::class, 'update'])->name('clientes.actualizar')->middleware('permiso:clientes');
        Route::delete('/clientes/{id}',      [ClienteController::class, 'destroy'])->name('clientes.eliminar')->middleware('permiso:clientes');
    });

    // ── PRODUCTOS ───────────────────────────────────────────────
    Route::middleware('permiso:productos_ver,productos,productos_eliminar,inventario')->group(function () {
        Route::get('/productos',             [ProductoController::class, 'index'])->name('productos.index')->middleware('permiso:productos_ver,productos,inventario');
        Route::get('/productos/catalogo',    [ProductoController::class, 'catalogo'])->name('productos.catalogo')->middleware('permiso:productos_ver,productos,inventario');
        Route::get('/productos/catalogo/pdf',[ProductoController::class, 'catalogoPdf'])->name('productos.catalogo.pdf')->middleware('permiso:productos_ver,productos,inventario');
        Route::get('/productos/buscar',      [ProductoController::class, 'search'])->name('productos.buscar')->middleware('permiso:productos_ver,productos,facturar,compras,inventario,cotizaciones');
        Route::get('/productos/crear',       [ProductoController::class, 'create'])->name('productos.crear')->middleware('permiso:productos');
        Route::post('/productos',            [ProductoController::class, 'store'])->name('productos.guardar')->middleware('permiso:productos');
        Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->name('productos.editar')->middleware('permiso:productos');
        Route::put('/productos/{id}',        [ProductoController::class, 'update'])->name('productos.actualizar')->middleware('permiso:productos');
        Route::delete('/productos/{id}',     [ProductoController::class, 'destroy'])->name('productos.eliminar')->middleware('permiso:productos_eliminar');
        Route::patch('/productos/{id}/activar', [ProductoController::class, 'activar'])->name('productos.activar')->middleware('permiso:productos');
    });

    // ── CATEGORÍAS / SUBCATEGORÍAS ──────────────────────────────
    Route::middleware('permiso:categorias,productos')->group(function () {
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
    });

    // ── INVENTARIO ──────────────────────────────────────────────
    Route::middleware('permiso:inventario,inventario_ajustar,conteos,compras,compras_ver,productos_ver,costos')->group(function () {
        Route::get('/inventario/compras',               [CompraController::class,     'index'])->name('compras.index')->middleware('permiso:compras_ver,compras');
        Route::get('/inventario/compras/crear',          [CompraController::class,     'create'])->name('compras.crear')->middleware('permiso:compras');
        Route::post('/inventario/compras',               [CompraController::class,     'store'])->name('compras.guardar')->middleware('permiso:compras');
        Route::get('/inventario/compras/{id}/pdf',       [CompraController::class, 'pdf'])->name('compras.pdf')->middleware('permiso:compras_ver,compras');
        Route::post('/inventario/compras/{id}/enviar-correo', [CompraController::class, 'enviarCorreo'])->name('compras.enviar_correo')->middleware('permiso:compras_ver,compras');
        Route::get('/inventario/compras/{id}',           [CompraController::class,     'show'])->name('compras.ver')->middleware('permiso:compras_ver,compras');
        Route::patch('/inventario/compras/{id}/anular',  [CompraController::class,     'anular'])->name('compras.anular')->middleware('permiso:compras_anular');
        Route::patch('/inventario/compras/{id}/retransmitir', [CompraController::class, 'retransmitir'])->name('compras.retransmitir')->middleware('permiso:compras');
        Route::patch('/inventario/compras/{id}/verificacion', [CompraController::class, 'verificacion'])->name('compras.verificacion')->middleware('permiso:compras_ver,compras');

        Route::get('/inventario/stock',                  [InventarioController::class, 'stock'])->name('inventario.stock')->middleware('permiso:inventario,productos_ver');
Route::get('/inventario/stock/{id}/detalle',     [InventarioController::class, 'stockDetalle'])->whereNumber('id')->name('inventario.stock.detalle')->middleware('permiso:inventario,productos_ver');
        Route::get('/inventario/stock/pdf',              [InventarioController::class, 'stockPdf'])->name('inventario.stock.pdf')->middleware('permiso:inventario,productos_ver');
        Route::get('/inventario/stock-lote',             [InventarioController::class, 'stockLote'])->name('inventario.stock_lote')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/stock-lote/pdf',         [InventarioController::class, 'stockLotePdf'])->name('inventario.stock_lote.pdf')->middleware('permiso:inventario,inventario_ajustar');
        Route::patch('/inventario/stock-lote/{id}',       [InventarioController::class, 'updateLote'])->name('inventario.stock_lote.update')->middleware('permiso:inventario_ajustar');
        Route::get('/inventario/traslados/{id}/pdf',     [InventarioController::class, 'trasladoPdf'])->name('inventario.traslados.pdf')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/traslados',              [InventarioController::class, 'traslados'])->name('inventario.traslados')->middleware('permiso:inventario,inventario_ajustar');
        Route::post('/inventario/traslados',             [InventarioController::class, 'storeTraslado'])->name('inventario.traslados.store')->middleware('permiso:inventario_ajustar');
        Route::get('/inventario/margenes',               [InventarioController::class, 'margenes'])->name('inventario.margenes')->middleware('permiso:costos,reportes');
        Route::get('/inventario/margenes/csv',           [InventarioController::class, 'margenesCsv'])->name('inventario.margenes.csv')->middleware('permiso:costos,reportes');
        Route::get('/inventario/margenes/pdf',           [InventarioController::class, 'margenesPdf'])->name('inventario.margenes.pdf')->middleware('permiso:costos,reportes');
        Route::patch('/inventario/margenes/{id}/precio', [InventarioController::class, 'margenesActualizarPrecio'])->name('inventario.margenes.precio')->middleware('permiso:costos,productos');
        Route::post('/inventario/margenes/fijar-sugeridos', [InventarioController::class, 'margenesFijarSugeridos'])->name('inventario.margenes.fijar')->middleware('permiso:costos,productos');
        Route::get('/inventario/vencimientos',           [InventarioController::class, 'vencimientos'])->name('inventario.vencimientos')->middleware('permiso:inventario,productos_ver');
        Route::get('/inventario/vencimientos/csv',       [InventarioController::class, 'vencimientosCsv'])->name('inventario.vencimientos.csv')->middleware('permiso:inventario,reportes');
        Route::get('/inventario/vencimientos/pdf',       [InventarioController::class, 'vencimientosPdf'])->name('inventario.vencimientos.pdf')->middleware('permiso:inventario,reportes');
        Route::patch('/inventario/vencimientos/lotes/{id}/fecha', [InventarioController::class, 'vencimientoFecha'])->name('inventario.vencimientos.fecha')->middleware('permiso:inventario_ajustar,inventario');
        Route::put('/inventario/vencimientos/lotes/{id}/promocion', [InventarioController::class, 'vencimientoPromocion'])->name('inventario.vencimientos.promocion')->middleware('permiso:inventario_ajustar,inventario');
        Route::delete('/inventario/vencimientos/lotes/{id}/promocion', [InventarioController::class, 'vencimientoQuitarPromocion'])->name('inventario.vencimientos.promocion.quitar')->middleware('permiso:inventario_ajustar,inventario');
        Route::post('/inventario/vencimientos/lotes/{id}/retirar', [InventarioController::class, 'vencimientoRetirar'])->name('inventario.vencimientos.retirar')->middleware('permiso:inventario_ajustar,inventario');

        // Cargas de inventario
        Route::get('/inventario/cargas',                  [CargaInventarioController::class, 'index'])->name('inventario.cargas.index')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/cargas/exportar',         [CargaInventarioController::class, 'exportCsv'])->name('inventario.cargas.exportar')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/cargas/pdf',              [CargaInventarioController::class, 'exportPdf'])->name('inventario.cargas.pdf')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/cargas/productos',        [CargaInventarioController::class, 'productosJson'])->name('inventario.cargas.productos')->middleware('permiso:inventario_ajustar,inventario');
        Route::get('/inventario/cargas/crear',            [CargaInventarioController::class, 'create'])->name('inventario.cargas.create')->middleware('permiso:inventario_ajustar,inventario');
        Route::post('/inventario/cargas',                 [CargaInventarioController::class, 'store'])->name('inventario.cargas.store')->middleware('permiso:inventario_ajustar,inventario');
        Route::get('/inventario/cargas/{id}/editar',      [CargaInventarioController::class, 'edit'])->name('inventario.cargas.editar')->middleware('permiso:inventario_ajustar,inventario');
        Route::put('/inventario/cargas/{id}',             [CargaInventarioController::class, 'update'])->name('inventario.cargas.actualizar')->middleware('permiso:inventario_ajustar,inventario');
        Route::patch('/inventario/cargas/{id}/aplicar',   [CargaInventarioController::class, 'apply'])->name('inventario.cargas.aplicar')->middleware('permiso:inventario_ajustar,inventario');
        Route::patch('/inventario/cargas/{id}/anular',    [CargaInventarioController::class, 'anular'])->name('inventario.cargas.anular')->middleware('permiso:inventario_ajustar,inventario');
        Route::get('/inventario/cargas/{id}/pdf',         [CargaInventarioController::class, 'comprobantePdf'])->name('inventario.cargas.comprobante_pdf')->middleware('permiso:inventario,inventario_ajustar');
        Route::get('/inventario/cargas/{id}',             [CargaInventarioController::class, 'show'])->name('inventario.cargas.show')->middleware('permiso:inventario,inventario_ajustar');

        // Hoja de conteo
        Route::get('/inventario/hoja-conteo',            [HojaConteoController::class, 'index'])->name('inventario.hoja_conteo')->middleware('permiso:conteos,inventario');
        Route::post('/inventario/hoja-conteo/guardar',   [HojaConteoController::class, 'guardar'])->name('inventario.hoja_conteo.guardar')->middleware('permiso:conteos,inventario');
        Route::post('/inventario/hoja-conteo/config',    [HojaConteoController::class, 'config'])->name('inventario.hoja_conteo.config')->middleware('permiso:conteos,inventario');
        Route::post('/inventario/hoja-conteo/igualar',   [HojaConteoController::class, 'igualar'])->name('inventario.hoja_conteo.igualar')->middleware('permiso:conteos,inventario');
        Route::post('/inventario/hoja-conteo/reiniciar', [HojaConteoController::class, 'reiniciar'])->name('inventario.hoja_conteo.reiniciar')->middleware('permiso:conteos,inventario');
        Route::post('/inventario/hoja-conteo/aplicar',   [HojaConteoController::class, 'aplicar'])->name('inventario.hoja_conteo.aplicar')->middleware('permiso:inventario_ajustar,conteos');
        Route::get('/inventario/hoja-conteo/csv',        [HojaConteoController::class, 'csv'])->name('inventario.hoja_conteo.csv')->middleware('permiso:conteos,inventario,reportes');
        Route::get('/inventario/hoja-conteo/pdf',        [HojaConteoController::class, 'pdf'])->name('inventario.hoja_conteo.pdf')->middleware('permiso:conteos,inventario,reportes');
    });

    // ── PROVEEDORES ─────────────────────────────────────────────
    Route::middleware('permiso:proveedores,compras,compras_ver')->group(function () {
        Route::get('/proveedores',                   [ProveedorController::class, 'index'])->name('proveedores.index');
        Route::get('/proveedores/crear',             [ProveedorController::class, 'create'])->name('proveedores.crear')->middleware('permiso:proveedores');
        Route::get('/proveedores/{id}/editar',       [ProveedorController::class, 'edit'])->name('proveedores.editar')->middleware('permiso:proveedores');
        Route::get('/proveedores/{id}/eliminar',     [ProveedorController::class, 'confirmDelete'])->name('proveedores.confirmar_eliminar')->middleware('permiso:proveedores');
        Route::post('/proveedores',                  [ProveedorController::class, 'store'])->name('proveedores.guardar')->middleware('permiso:proveedores');
        Route::put('/proveedores/{id}',              [ProveedorController::class, 'update'])->name('proveedores.actualizar')->middleware('permiso:proveedores');
        Route::delete('/proveedores/{id}',           [ProveedorController::class, 'destroy'])->name('proveedores.eliminar')->middleware('permiso:proveedores');
    });

    // ── CUENTAS POR COBRAR ──────────────────────────────────────
    Route::middleware('permiso:creditos,clientes')->group(function () {
        Route::get('/creditos',              [CreditoController::class, 'index'])->name('creditos.index');
        Route::get('/creditos/{id}',         [CreditoController::class, 'show'])->name('creditos.show');
        Route::post('/creditos/{id}/pago',   [CreditoController::class, 'registrarPago'])->name('creditos.pago')->middleware('permiso:creditos');
    });

    // ── COTIZACIONES ─────────────────────────────────────────────
    Route::middleware('permiso:cotizaciones,facturar,ventas_ver')->group(function () {
        Route::get('/cotizaciones',                      [CotizacionController::class, 'index'])->name('cotizaciones.index');
        Route::get('/cotizaciones/nueva',                [CotizacionController::class, 'nueva'])->name('cotizaciones.nueva')->middleware('permiso:cotizaciones');
        Route::post('/cotizaciones',                     [CotizacionController::class, 'store'])->name('cotizaciones.store')->middleware('permiso:cotizaciones');
        Route::get('/cotizaciones/{id}/pdf',             [CotizacionController::class, 'pdf'])->name('cotizaciones.pdf');
        Route::post('/cotizaciones/{id}/enviar-correo',   [CotizacionController::class, 'enviarCorreo'])->name('cotizaciones.enviar_correo');
        Route::get('/cotizaciones/{id}',                 [CotizacionController::class, 'show'])->name('cotizaciones.show');
        Route::post('/cotizaciones/{id}/convertir',      [CotizacionController::class, 'convertir'])->name('cotizaciones.convertir')->middleware('permiso:cotizaciones,facturar');
        Route::patch('/cotizaciones/{id}/anular',        [CotizacionController::class, 'anular'])->name('cotizaciones.anular')->middleware('permiso:cotizaciones,anulaciones');
    });

    // ── IMPRESORAS ───────────────────────────────────────────────
    Route::middleware('permiso:impresoras,configuracion,sistema')->group(function () {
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
    });
    Route::get('/impresoras/ticket/{id}', [ImpresoraController::class, 'ticket'])->name('impresoras.ticket')
        ->middleware('permiso:impresoras,configuracion,sistema,ventas_ver,facturar');

    // ── CAJA Y CORTE ─────────────────────────────────────────────
    Route::middleware('permiso:caja_abrir,caja_movimientos,caja_cortes,caja_historial')->group(function () {
        Route::get('/caja',                  [CajaController::class, 'index'])->name('caja.index');
        Route::get('/caja/corte-admin',      [CajaController::class, 'administrarCorte'])->name('caja.administrar_corte')->middleware('permiso:caja_cortes,caja_historial');
        Route::get('/caja/apertura',         [CajaController::class, 'formApertura'])->name('caja.form_apertura')->middleware('permiso:caja_abrir');
        Route::get('/caja/corte-x/{id}',     [CajaController::class, 'corteX'])->name('caja.corte_x')->middleware('permiso:caja_cortes');
        Route::get('/caja/realizar-corte',   [CajaController::class, 'formCorte'])->name('caja.realizar_corte_form')->middleware('permiso:caja_cortes,caja_abrir');
        Route::post('/caja/realizar-corte',  [CajaController::class, 'guardarCorte'])->name('caja.guardar_corte')->middleware('permiso:caja_cortes,caja_abrir');
        Route::get('/caja/exportar-cortes',  [CajaController::class, 'exportarCortes'])->name('caja.exportar_cortes')->middleware('permiso:caja_cortes,caja_historial');
        Route::get('/caja/ticket/{corte}',   [CajaController::class, 'ticket'])->name('caja.ticket')->middleware('permiso:caja_cortes,caja_historial');
        Route::post('/caja/abrir',           [CajaController::class, 'abrir'])->name('caja.abrir')->middleware('permiso:caja_abrir');
        Route::post('/caja/cerrar',          [CajaController::class, 'cerrar'])->name('caja.cerrar')->middleware('permiso:caja_abrir,caja_cortes');
        Route::post('/caja/gasto',           [CajaController::class, 'registrarGasto'])->name('caja.gasto')->middleware('permiso:caja_movimientos');
        Route::delete('/caja/movimientos/{id}', [CajaController::class, 'eliminarMovimiento'])->name('caja.movimientos.eliminar')->middleware('permiso:caja_movimientos');
        Route::get('/caja/movimientos',      [CajaController::class, 'movimientos'])->name('caja.movimientos')->middleware('permiso:caja_movimientos,caja_historial');
        Route::get('/caja/reporte-movimientos', [CajaController::class, 'reporteMovimientos'])->name('caja.reporte_movimientos')->middleware('permiso:caja_movimientos,caja_historial,caja_cortes');
        Route::get('/caja/reporte-movimientos/pdf', [CajaController::class, 'reporteMovimientosPdf'])->name('caja.reporte_movimientos.pdf')->middleware('permiso:caja_movimientos,caja_historial,caja_cortes');
        Route::get('/caja/reporte-movimientos/csv', [CajaController::class, 'reporteMovimientosCsv'])->name('caja.reporte_movimientos.csv')->middleware('permiso:caja_movimientos,caja_historial,caja_cortes');
        Route::get('/caja/corte/{id}',       [CajaController::class, 'corte'])->name('caja.corte')->middleware('permiso:caja_cortes,caja_historial');
        Route::get('/caja/historial',        [CajaController::class, 'historial'])->name('caja.historial')->middleware('permiso:caja_historial,caja_cortes');
    });

    // ── REPORTES ─────────────────────────────────────────────────
    Route::middleware('permiso:reportes,reportes_exportar,costos')->group(function () {
        Route::get('/reportes/estadisticas', [ReporteController::class, 'estadisticas'])->name('reportes.estadisticas');
        Route::get('/reportes',              [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/imprimir',     [ReporteController::class, 'imprimir'])->name('reportes.imprimir');
        Route::get('/reportes/exportar',     [ReporteController::class, 'exportCsv'])->name('reportes.exportar')->middleware('permiso:reportes_exportar,reportes');
        Route::get('/reportes/resumen-mensual/csv', [ReporteController::class, 'exportResumenCsv'])->name('reportes.resumen.csv')->middleware('permiso:reportes_exportar,reportes');
        Route::get('/reportes/hoja-conteo/pdf', fn() => redirect()->route('inventario.hoja_conteo.pdf'))->name('reportes.hoja_conteo.pdf');
        Route::get('/reportes/hoja-conteo',     fn() => redirect()->route('inventario.hoja_conteo'))->name('reportes.hoja_conteo');
        Route::get('/reportes/kardex',                [ReporteController::class, 'kardexBuscar'])->name('reportes.kardex.buscar')->middleware('permiso:inventario,reportes,costos');
        Route::get('/reportes/kardex/export/csv',     [ReporteController::class, 'kardexCsv'])->name('reportes.kardex.csv')->middleware('permiso:reportes_exportar,inventario,reportes');
        Route::get('/reportes/kardex/export/pdf',     [ReporteController::class, 'kardexPdf'])->name('reportes.kardex.pdf')->middleware('permiso:reportes_exportar,inventario,reportes');
        Route::get('/reportes/kardex/{id}/pdf',       [ReporteController::class, 'kardexDetallePdf'])->name('reportes.kardex.detalle_pdf')->middleware('permiso:inventario,reportes,costos');
        Route::get('/reportes/kardex/{id}/excel',     [ReporteController::class, 'kardexExcel'])->name('reportes.kardex.excel')->middleware('permiso:reportes_exportar,inventario,reportes');
        Route::get('/reportes/kardex/{id}',           [ReporteController::class, 'kardex'])->name('reportes.kardex')->middleware('permiso:inventario,reportes,costos');
    });

    // ── ADMIN ─────────────────────────────────────────────────────
    Route::middleware('permiso:sistema')->group(function () {
        Route::get('/usuarios',                [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/exportar',       [UsuarioController::class, 'exportar'])->name('usuarios.exportar');
        Route::get('/usuarios/crear',          [UsuarioController::class, 'create'])->name('usuarios.crear');
        Route::get('/usuarios/{id}/editar',    [UsuarioController::class, 'edit'])->name('usuarios.editar');
        Route::get('/usuarios/{id}/eliminar',  [UsuarioController::class, 'confirmDelete'])->name('usuarios.confirmar_eliminar');
        Route::delete('/usuarios/{id}',        [UsuarioController::class, 'destroy'])->name('usuarios.eliminar');
        Route::post('/usuarios',               [UsuarioController::class, 'store'])->name('usuarios.guardar');
        Route::put('/usuarios/{id}',           [UsuarioController::class, 'update'])->name('usuarios.actualizar');
        Route::patch('/usuarios/{id}/toggle',  [UsuarioController::class, 'toggle'])->name('usuarios.toggle');
        Route::post('/usuarios/{id}/pin',      [UsuarioController::class, 'pin'])->name('usuarios.pin');
        Route::patch('/usuarios/permisos-rol', [UsuarioController::class, 'permisosRol'])->name('usuarios.permisos_rol');
    });

    Route::middleware('permiso:configuracion,sistema')->group(function () {
        Route::get('/configuracion',           [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::post('/configuracion',          [ConfiguracionController::class, 'update'])->name('configuracion.update');
        Route::get('/configuracion/respaldo',  [ConfiguracionController::class, 'respaldo'])->name('configuracion.respaldo');
        Route::post('/configuracion/restaurar',[ConfiguracionController::class, 'restaurar'])->name('configuracion.restaurar');
    });
});
