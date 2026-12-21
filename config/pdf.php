<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navegador para generar PDF
    |--------------------------------------------------------------------------
    |
    | Ruta al ejecutable de Chrome/Edge (Chromium) que se usa en modo headless
    | para convertir las vistas de impresión en archivos PDF reales. Si se deja
    | vacío, el sistema intenta detectarlo automáticamente.
    |
    */
    'browser_path' => env('PDF_BROWSER_PATH'),

    /*
    |--------------------------------------------------------------------------
    | Tiempo máximo (segundos) para generar un PDF
    |--------------------------------------------------------------------------
    */
    'timeout' => (int) env('PDF_BROWSER_TIMEOUT', 60),

];
