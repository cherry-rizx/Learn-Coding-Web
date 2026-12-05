<?php

/**
 * Router untuk server bawaan PHP (dipakai saat hosting lewat ngrok).
 *
 *   PHP_CLI_SERVER_WORKERS=4 php -S localhost:8080 -t public server-router.php
 *
 * Server bawaan PHP mengirim file statis tanpa header cache dan tanpa kompresi,
 * sehingga setiap pindah halaman browser mengunduh ulang CSS, JS, font, dan gambar.
 * Router ini menambahkan:
 *   - Cache-Control + ETag/Last-Modified (balasan 304 kalau file belum berubah);
 *   - kompresi gzip untuk file teks (CSS, JS, SVG, WASM).
 * Di Apache, aturan yang sama ada di public/.htaccess.
 */

$public = realpath(__DIR__ . '/public');
$uri    = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
$file   = $uri !== '/' ? realpath($public . $uri) : false;

if ($file !== false && is_file($file) && str_starts_with($file, $public . DIRECTORY_SEPARATOR)
    && ! str_ends_with($file, '.php')) {
    serve_static($file, $uri);

    return true;
}

// Selain file statis, semua request diteruskan ke CodeIgniter.
// Halaman HTML tidak dikompres di sini: CodeIgniter menolak zlib.output_compression,
// dan ob_gzhandler mengirim header terlalu awal sehingga session gagal dimulai.
$_SERVER['SCRIPT_NAME'] = '/index.php';

require $public . '/index.php';

function serve_static(string $file, string $uri): void
{
    $types = [
        'css' => 'text/css; charset=UTF-8', 'js' => 'text/javascript; charset=UTF-8', 'mjs' => 'text/javascript; charset=UTF-8',
        'json' => 'application/json', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'gif' => 'image/gif', 'ico' => 'image/x-icon',
        'woff2' => 'font/woff2', 'woff' => 'font/woff', 'wasm' => 'application/wasm', 'txt' => 'text/plain; charset=UTF-8',
        'map' => 'application/json', 'html' => 'text/html; charset=UTF-8',
    ];
    $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $type = $types[$ext] ?? (mime_content_type($file) ?: 'application/octet-stream');
    $mtime = (int) filemtime($file);
    $size  = (int) filesize($file);
    $etag  = '"' . dechex($mtime) . '-' . dechex($size) . '"';

    if (isset($_GET['v']) || str_starts_with($uri, '/assets/fonts/')) {
        $cache = 'public, max-age=31536000, immutable'; // URL berversi / font: tidak pernah berubah
    } elseif (str_starts_with($uri, '/vendor/')) {
        $cache = 'public, max-age=604800';              // pustaka pihak ketiga: 7 hari
    } else {
        $cache = 'no-cache';                             // selalu cek ulang, tapi cukup dibalas 304
    }

    header('Content-Type: ' . $type);
    header('Cache-Control: ' . $cache);
    header('ETag: ' . $etag);
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
    header('Vary: Accept-Encoding');

    $inm = $_SERVER['HTTP_IF_NONE_MATCH'] ?? null;
    $ims = $_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? null;

    if (($inm !== null && trim($inm) === $etag) || ($inm === null && $ims !== null && strtotime($ims) >= $mtime)) {
        http_response_code(304);

        return;
    }

    $compressible = in_array($ext, ['css', 'js', 'mjs', 'json', 'svg', 'txt', 'map', 'html', 'wasm'], true);

    if ($compressible && $size > 1024 && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
        // Hasil kompresi disimpan supaya file besar (php-wasm ±12 MB) tidak dikompres ulang tiap request
        $cacheDir = __DIR__ . '/writable/cache/static-gz';
        $cacheFile = $cacheDir . '/' . md5($file . '|' . $mtime . '|' . $size) . '.gz';
        $body = is_file($cacheFile) ? file_get_contents($cacheFile) : false;

        if ($body === false) {
            $body = gzencode((string) file_get_contents($file), 6);
            @mkdir($cacheDir, 0775, true);
            @file_put_contents($cacheFile, $body, LOCK_EX);
        }
        header('Content-Encoding: gzip');
        header('Content-Length: ' . strlen($body));

        if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
            echo $body;
        }

        return;
    }

    header('Content-Length: ' . $size);

    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        readfile($file);
    }
}
