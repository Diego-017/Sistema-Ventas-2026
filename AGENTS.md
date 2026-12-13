# Contexto del proyecto — Sistema de Ventas

> Memoria persistente para el agente. Actualizar cuando cambie la arquitectura o el flujo de negocio.

## Stack y entorno
- Laravel 11 (PHP), Blade, CSS propio (sin Bootstrap), Chart.js 4, MySQL.
- Proyecto real: `C:\Users\Admin\Desktop\ventas\Sistema-Ventas-2026-main`.
- Servidor de desarrollo activo en `http://localhost:8000` (`php artisan serve`).
- BD: `sistema_ventas` (ver `.env`). Credenciales demo: `admin@ventas.com / 123456`, `vendedor@ventas.com / 123456`.
- Autenticación por sesión propia (`app/Http/Middleware/AuthSession.php`), no usa el guard estándar de Laravel.
- Roles: `admin` y `vendedor` (`requireAdmin()` en `Controller`).

## Módulo Historial de Ventas (/ventas)
### Rutas (`routes/web.php`)
| Método | URI | Acción | Nombre |
|---|---|---|---|
| GET | /ventas | `VentaController@index` | `ventas.index` |
| GET | /ventas/nueva | `VentaController@nueva` | `ventas.nueva` |
| GET | /ventas/por-vendedor | `VentaController@porVendedor` (admin) | `ventas.vendedor` |
| POST | /ventas | `VentaController@store` | `ventas.guardar` |
| GET | /ventas/{id}/pdf | `VentaController@pdf` | `ventas.pdf` |
| GET | /ventas/{id} | `VentaController@show` | `ventas.ver` |
| PATCH | /ventas/{id}/anular | `VentaController@anular` (admin) | `ventas.anular` |

### Controlador: `app/Http/Controllers/VentaController.php`
- `index`: filtro `q` por código o nombre de cliente; paginación `per_page` (10/25/50/100, por defecto 25); orden descendente por `created_at`; eager load `cliente`, `usuario`, `items`. Vista: `resources/views/ventas/index.blade.php`.
- `store`: crea venta dentro de una transacción. Valida stock. Precio de venta **incluye IVA 13% integrado** (Base = Total/1.13, IVA = Total − Base). Maneja exentos, descuento global, percepción (1% si `cliente->aplica_percepcion`), retención (1% si `cliente->retiene_iva`).
  - Código: `VTA-<uniqid>` o `PREV-<uniqid>` para preventa (`estado=pendiente`).
  - Preventa: no descuenta stock, no abre caja, no crea crédito.
  - Venta a crédito: crea registro en `creditos` con vencimiento según `cliente->dias_credito` (default 30).
  - Descuenta stock y suma `total_ventas` a la caja abierta (`Caja::abierta()`).
  - Si viene `preventa_id`, elimina la preventa origen.
- `anular`: solo admin; repone stock, resta de caja, estado `anulada`.
- `pdf`: vista `ventas/pdf.blade.php` con configuración del negocio.
- `porVendedor`: agrega ventas completadas del mes por usuario.

### Modelo: `app/Models/Venta.php`
- Tabla `ventas`; sin `updated_at` (`const UPDATED_AT = null`).
- Relaciones: `cliente`, `usuario`, `caja`, `items` (hasMany `VentaItem`).
- Estados: `completada`, `anulada`, `pendiente` (preventa).

### Esquema clave (`database/migrations/`)
- `2024_01_01_000004_create_ventas_table.php`: `ventas` (codigo único, cliente_id nullable, usuario_id, subtotal, descuento, total, metodo_pago, estado, notas, created_at) y `venta_items`.
- `2026_07_05_000001_campos_fiscales_y_combos.php`: agrega a `ventas` → `impuesto`, `venta_exenta`, `percepcion`, `retencion`, `tipo_venta`, `caja_id`.

### Vista: `resources/views/ventas/index.blade.php`
- Tabla con código, fecha/hora, cliente, vendedor, total, items/cant., estado y acciones. Modal de detalle, PDF y ticket.

## Módulo Créditos / Cuentas por Cobrar (/creditos)
### Rutas (`routes/web.php`)
| Método | URI | Acción | Nombre |
|---|---|---|---|
| GET | /creditos | `CreditoController@index` | `creditos.index` |
| GET | /creditos/{id} | `CreditoController@show` | `creditos.show` |
| POST | /creditos/{id}/pago | `CreditoController@registrarPago` | `creditos.pago` |

### Controlador: `app/Http/Controllers/CreditoController.php`
- `index` (rediseñado según referencia visual): marca vencidos automáticamente, filtra por `sucursal` (vía `venta.caja.sucursal`), `q` (nombre de cliente) y ordena por `sort`/`dir` (`nombre`, `monto_inicial`, `abonado`, `saldo`). Agrupa por cliente con `SUM(monto_total)`, `SUM(monto_pagado)` y `SUM(saldo)`. Pagina de 25. Pasa `$totalAdeudado`, `$clientes`, `$creditosPorCliente`, `$sucursales`, `$sucursal`.
- `registrarPago`: valida monto ≤ saldo, crea `PagoCredito`, actualiza `monto_pagado`, `saldo` y estado (`pagado` si saldo ≤ 0).
- `show`: detalle del crédito con venta/items y pagos.

### Vista: `resources/views/creditos/index.blade.php`
- Diseño tipo DataTables: título "Créditos" y breadcrumb, banner teal "Saldo adeudado por clientes", selector de sucursal (TODAS/LAS PALMERAS/Sucursal Central/Norte/Sur/Bodega Principal), búsqueda y tabla por cliente con columnas ordenables: Nombre, Monto Inicial, Abonado, Saldo Pendiente, Acciones.
- Menú por cliente: "Ver créditos" (modal con créditos individuales) y "Registrar abono" (va al `show` del crédito con mayor saldo).
- Paginación con `pagination.custom`; estilos con prefijo `.cred-*` y overrides para modo oscuro.
- Datos para el modal se pasan con `@json($modalCreditos)`; los botones usan `data-cliente-id` / `data-cliente-nombre` para evitar errores de comillas.

## Convenciones
- UI y mensajes en español; moneda `$` (El Salvador, IVA 13%).
- Vistas Blade en `resources/views/<modulo>/`; layout `layouts/main.blade.php` con `@push('scripts')` / `@push('head')`.
- Nombres de tablas/modelos en español; controladores en singular (`VentaController`).
- No editar `vendor/` ni `public/storage/` (enlace de almacenamiento).

## Estado del repositorio (al actualizar esta nota)
- Rama `main`; último commit: `5bdfb06 Actualizacion sistema de ventas`.
- Hay cambios sin commitear del usuario en varios módulos (categorías, clientes, compras, inventario, productos, proveedores, subcategorías, layout, etc.). **No descartar sin confirmar.**
- Cambios de créditos implementados y verificados en navegador (sin errores de consola).
