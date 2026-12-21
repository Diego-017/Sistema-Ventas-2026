<?php

namespace App\Support;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

/**
 * Convierte las vistas de impresión (Blade) en archivos PDF reales usando
 * Chrome/Edge en modo headless y los entrega al navegador para que se abran
 * con el visor PDF integrado (sin la barra "Volver / Imprimir" de la página).
 */
class PdfRenderer
{
    private static ?string $resolvedBinary = null;
    private static bool $binaryResolved = false;

    /**
     * Genera un PDF a partir de una vista Blade.
     *
     * @param  string  $view     Nombre de la vista (ej. 'ventas.pdf')
     * @param  array   $data     Datos para la vista
     * @param  array   $options  ['filename' => 'documento.pdf']
     * @return Response          Respuesta application/pdf (inline) o HTML si no hay navegador disponible
     */
    public static function fromView(string $view, array $data = [], array $options = []): Response
    {
        $html = view($view, $data)->render();

        return static::fromHtml($html, $options);
    }

    /**
     * Genera un PDF a partir de HTML ya renderizado.
     */
    public static function fromHtml(string $html, array $options = []): Response
    {
        $filename = static::safeFilename($options['filename'] ?? 'documento.pdf');
        $binary   = static::browserBinary();

        if ($binary === null) {
            Log::warning('PdfRenderer: no se encontró Chrome/Edge; se devuelve la vista HTML.');

            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        $prepared = static::prepareHtml($html);
        $pdf      = static::renderWithBrowser($binary, $prepared);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Cache-Control'       => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'              => 'no-cache',
        ]);
    }

    /**
     * Indica si hay un navegador disponible para generar PDF.
     */
    public static function available(): bool
    {
        return static::browserBinary() !== null;
    }

    private static function prepareHtml(string $html): string
    {
        // Asegura codificación UTF-8.
        if (!preg_match('/<meta[^>]+charset/i', $html)) {
            if (stripos($html, '<head') !== false) {
                $html = preg_replace('/(<head[^>]*>)/i', '$1<meta charset="UTF-8">', $html, 1);
            } else {
                $html = '<meta charset="UTF-8">' . $html;
            }
        }

        // Base para resolver rutas relativas (logo, imágenes, etc.).
        if (stripos($html, '<base ') === false && stripos($html, '<head') !== false) {
            $base = rtrim(url('/'), '/') . '/';
            $html = preg_replace('/(<head[^>]*>)/i', '$1<base href="' . e($base) . '">', $html, 1);
        }

        // Estilos de impresión: fondo blanco, colores exactos y ocultar barras de acción.
        $printCss = <<<'CSS'
<style id="pdf-renderer-print">
@media print {
  html, body { background:#fff !important; }
  *, *::before, *::after { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
  .no-print-bar, .no-print, .no-imprimir, .pdf-toolbar, .print-hide { display:none !important; }
}
</style>
CSS;

        if (stripos($html, '</head>') !== false) {
            $html = preg_replace('/<\/head>/i', $printCss . "\n</head>", $html, 1);
        } else {
            $html = $printCss . "\n" . $html;
        }

        // Las imágenes (logo, firma, QR, etc.) se incrustan como data URI para
        // que el navegador headless no dependa de la red ni del servidor web
        // al momento de generar el PDF.
        $html = static::inlineImages($html);

        return $html;
    }

    private static function inlineImages(string $html): string
    {
        return preg_replace_callback(
            '/(<img\b[^>]*?\bsrc=)(["\'])(.*?)\2/is',
            static function (array $m): string {
                $raw = $m[3];

                if ($raw === '' || stripos($raw, 'data:') === 0) {
                    return $m[0];
                }

                $decoded = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $parts   = parse_url($decoded);
                if ($parts === false) {
                    return $m[0];
                }

                $path = $parts['path'] ?? '';
                if ($path === '') {
                    return $m[0];
                }

                $host = isset($parts['host']) ? strtolower($parts['host']) : null;
                $appHost = strtolower((string) parse_url((string) url('/'), PHP_URL_HOST));
                $isLocalFile = $host === null || $host === $appHost;

                if ($isLocalFile) {
                    $file = public_path(ltrim(rawurldecode($path), '/'));

                    if (is_file($file)) {
                        $data = @file_get_contents($file);
                        if ($data !== false) {
                            return $m[1] . $m[2] . static::toDataUri($data, $file) . $m[2];
                        }
                    }

                    return $m[0];
                }

                // Imagen remota (ej. códigos QR): se descarga y se incrusta.
                $dataUri = static::fetchRemoteImage($decoded);
                if ($dataUri === null) {
                    return $m[0];
                }

                return $m[1] . $m[2] . $dataUri . $m[2];
            },
            $html
        ) ?? $html;
    }

    private static function toDataUri(string $data, ?string $file = null): string
    {
        $mime = 'image/png';

        if ($file !== null && function_exists('mime_content_type')) {
            $detected = @mime_content_type($file);
            if (is_string($detected) && str_starts_with($detected, 'image/')) {
                $mime = $detected;
            }
        }

        if ($file === null && preg_match('/^\x89PNG/', $data)) {
            $mime = 'image/png';
        } elseif ($file === null && preg_match('/^(GIF8)/', $data)) {
            $mime = 'image/gif';
        } elseif ($file === null && preg_match('/^(RIFF.{4}WEBP)/s', $data)) {
            $mime = 'image/webp';
        } elseif ($file === null && preg_match('/^\xFF\xD8\xFF/', $data)) {
            $mime = 'image/jpeg';
        } elseif ($file === null && stripos(ltrim($data), '<svg') === 0) {
            $mime = 'image/svg+xml';
        }

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }

    /** @var array<string, string|null> */
    private static array $remoteImageCache = [];

    private static function fetchRemoteImage(string $url): ?string
    {
        if (array_key_exists($url, static::$remoteImageCache)) {
            return static::$remoteImageCache[$url];
        }

        $cacheDir  = storage_path('app/pdf-cache');
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . sha1($url) . '.img';

        if (is_file($cacheFile) && (time() - (int) @filemtime($cacheFile)) < 7 * 86400) {
            $cached = @file_get_contents($cacheFile);
            if (is_string($cached) && $cached !== '') {
                return static::$remoteImageCache[$url] = static::toDataUri($cached);
            }
        }

        $result = null;

        if (function_exists('curl_init')) {
            $data = null;
            $tooBig = false;

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 3,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT        => 6,
                CURLOPT_FAILONERROR    => true,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; VentasPDF/1.0)',
                CURLOPT_WRITEFUNCTION  => static function ($ch, string $chunk) use (&$data, &$tooBig): int {
                    $data = (string) $data . $chunk;

                    if (strlen($data) > 3 * 1024 * 1024) {
                        $tooBig = true;

                        return 0;
                    }

                    return strlen($chunk);
                },
            ]);

            curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);

            if (!$tooBig && $status >= 200 && $status < 300 && is_string($data) && $data !== '') {
                $isImage = preg_match('/^\x89PNG/', $data)
                    || preg_match('/^(GIF8)/', $data)
                    || preg_match('/^(RIFF.{4}WEBP)/s', $data)
                    || preg_match('/^\xFF\xD8\xFF/', $data)
                    || stripos(ltrim($data), '<svg') === 0;

                if ($isImage) {
                    if (!is_dir($cacheDir)) {
                        @mkdir($cacheDir, 0775, true);
                    }
                    @file_put_contents($cacheFile, $data);

                    $result = static::toDataUri($data);
                }
            }
        }

        static::$remoteImageCache[$url] = $result;

        return $result;
    }

    private static function renderWithBrowser(string $binary, string $html): string
    {
        $baseDir = storage_path('app/pdf-tmp');
        if (!is_dir($baseDir)) {
            @mkdir($baseDir, 0775, true);
        }

        $token    = bin2hex(random_bytes(8));
        $htmlPath = $baseDir . DIRECTORY_SEPARATOR . "doc-{$token}.html";
        $pdfPath  = $baseDir . DIRECTORY_SEPARATOR . "{$token}.pdf";
        $profile  = $baseDir . DIRECTORY_SEPARATOR . "profile-{$token}";

        if (@file_put_contents($htmlPath, $html) === false) {
            throw new \RuntimeException('No se pudo escribir el HTML temporal para generar el PDF.');
        }

        try {
            $args = [
                $binary,
                '--headless=new',
                '--disable-gpu',
                '--no-sandbox',
                '--disable-dev-shm-usage',
                '--disable-extensions',
                '--disable-background-networking',
                '--disable-component-update',
                '--disable-sync',
                '--metrics-recording-only',
                '--no-first-run',
                '--no-default-browser-check',
                '--user-data-dir=' . $profile,
                '--no-pdf-header-footer',
                '--print-to-pdf=' . $pdfPath,
                static::fileUrl($htmlPath),
            ];

            $process = new Process($args);
            $process->setTimeout((float) config('pdf.timeout', 60));
            $process->run();

            $pdf = static::waitForPdf($pdfPath, (int) config('pdf.timeout', 60));

            if ($pdf === null) {
                $err = trim($process->getErrorOutput() . ' ' . $process->getOutput());
                throw new \RuntimeException('No se pudo generar el PDF con el navegador. ' . $err);
            }

            return $pdf;
        } finally {
            // Pequeña espera para que el navegador termine de liberar su perfil.
            usleep(250000);
            @unlink($htmlPath);
            @unlink($pdfPath);
            static::removeDirectory($profile);
        }
    }

    /**
     * Espera a que el navegador termine de escribir el PDF (puede escribir de
     * forma asíncrona aunque el proceso lanzador ya haya terminado).
     */
    private static function waitForPdf(string $pdfPath, int $timeoutSeconds): ?string
    {
        $deadline   = microtime(true) + max(5, $timeoutSeconds);
        $lastSize   = -1;

        while (microtime(true) < $deadline) {
            clearstatcache(true, $pdfPath);

            if (is_file($pdfPath)) {
                $size = (int) @filesize($pdfPath);

                if ($size > 500 && $size === $lastSize) {
                    $pdf = @file_get_contents($pdfPath);
                    if ($pdf !== false && substr($pdf, 0, 4) === '%PDF') {
                        return $pdf;
                    }
                }

                $lastSize = $size;
            }

            usleep(200000);
        }

        return null;
    }

    private static function fileUrl(string $path): string
    {
        $normalized = str_replace('\\', '/', $path);
        if ($normalized === '' || $normalized[0] !== '/') {
            $normalized = '/' . $normalized;
        }

        return 'file://' . str_replace(' ', '%20', $normalized);
    }

    private static function browserBinary(): ?string
    {
        if (static::$binaryResolved) {
            return static::$resolvedBinary;
        }
        static::$binaryResolved = true;

        $configured = config('pdf.browser_path') ?: env('PDF_BROWSER_PATH');
        if (is_string($configured) && $configured !== '' && is_file($configured)) {
            return static::$resolvedBinary = $configured;
        }

        $candidates = [];

        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = [
                'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
                'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
                getenv('LOCALAPPDATA') . '\\Google\\Chrome\\Application\\chrome.exe',
                'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
                'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
            ];
        } elseif (PHP_OS_FAMILY === 'Darwin') {
            $candidates = [
                '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
                '/Applications/Chromium.app/Contents/MacOS/Chromium',
                '/Applications/Microsoft Edge.app/Contents/MacOS/Microsoft Edge',
            ];
        } else {
            $candidates = [
                '/usr/bin/google-chrome',
                '/usr/bin/google-chrome-stable',
                '/usr/bin/chromium',
                '/usr/bin/chromium-browser',
                '/snap/bin/chromium',
                '/usr/bin/microsoft-edge',
            ];
        }

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && $candidate !== '' && is_file($candidate)) {
                return static::$resolvedBinary = $candidate;
            }
        }

        // Último recurso: buscarlo en el PATH.
        $names = PHP_OS_FAMILY === 'Windows'
            ? ['chrome.exe', 'msedge.exe']
            : ['google-chrome', 'chromium', 'chromium-browser', 'microsoft-edge'];

        $pathEnv = getenv('PATH') ?: '';
        foreach (explode(PATH_SEPARATOR, $pathEnv) as $dir) {
            foreach ($names as $name) {
                $full = rtrim($dir, '\\/') . DIRECTORY_SEPARATOR . $name;
                if (is_file($full)) {
                    return static::$resolvedBinary = $full;
                }
            }
        }

        return static::$resolvedBinary = null;
    }

    private static function safeFilename(string $filename): string
    {
        $filename = basename(str_replace('\\', '/', $filename));
        $filename = preg_replace('/[^A-Za-z0-9._-]+/', '-', $filename) ?: 'documento.pdf';
        if (strtolower(substr($filename, -4)) !== '.pdf') {
            $filename .= '.pdf';
        }

        return $filename;
    }

    private static function removeDirectory(?string $dir): void
    {
        if (!$dir || !is_dir($dir)) {
            return;
        }

        $items = @scandir($dir) ?: [];
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                static::removeDirectory($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
