<?php

declare(strict_types=1);

/**
 * Router script for PHP built-in web server (`php -S 127.0.0.1:8000 router.php`).
 * Mirrors .htaccess behavior cleanly when running outside Apache.
 */

$uriPath = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');

if (preg_match('#^/(?:framework|services|shared|storage|config|bin|frontend)(?:/|$)#i', $uriPath) ||
    preg_match('#^/(?:\.env|router\.php)$#i', $uriPath)) {
    http_response_code(403);
    exit('Forbidden');
}

if ($uriPath === '/api' || str_starts_with($uriPath, '/api/')) {
    require __DIR__ . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'index.php';
    return true;
}

if (str_starts_with($uriPath, '/hms-assets/')) {
    require __DIR__ . DIRECTORY_SEPARATOR . 'hms-assets.php';
    return true;
}

$publicFile = __DIR__ . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $uriPath), DIRECTORY_SEPARATOR);
if ($uriPath !== '/' && is_file($publicFile)) {
    return false;
}

require __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
return true;

