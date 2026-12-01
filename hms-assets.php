<?php

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'Autoloader.php';

if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

use GM\Shared\Helpers\ViewHelper;

$rawPath = (string) ($_GET['path'] ?? '');
if ($rawPath === '') {
    $uriPath = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: '');
    $prefix = ViewHelper::basePath() . '/hms-assets/';
    if (str_starts_with($uriPath, $prefix)) {
        $rawPath = substr($uriPath, strlen($prefix));
    } elseif (str_starts_with($uriPath, '/hms-assets/')) {
        $rawPath = substr($uriPath, strlen('/hms-assets/'));
    }
}

$rel = ltrim(str_replace('\\', '/', rawurldecode($rawPath)), '/');
if ($rel === '' || str_contains($rel, '..')) {
    http_response_code(400);
    exit('Invalid asset path');
}

$allowedRoots = [
    'assets/Doctors/doctors_image' => HMS_ROOT . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'Doctors' . DIRECTORY_SEPARATOR . 'doctors_image',
    'uploads' => HMS_ROOT . DIRECTORY_SEPARATOR . 'uploads',
];

$targetFile = null;
foreach ($allowedRoots as $urlPrefix => $fsRoot) {
    if (!str_starts_with($rel, $urlPrefix . '/')) {
        continue;
    }
    $realRoot = realpath($fsRoot);
    if ($realRoot === false) {
        continue;
    }
    $sub = substr($rel, strlen($urlPrefix) + 1);
    $candidate = realpath($realRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $sub));
    if ($candidate !== false && is_file($candidate) && str_starts_with($candidate, $realRoot . DIRECTORY_SEPARATOR)) {
        $targetFile = $candidate;
        break;
    }
}

if ($targetFile === null) {
    http_response_code(404);
    exit('Asset not found');
}

$ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
$mimeMap = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'gif' => 'image/gif',
    'svg' => 'image/svg+xml',
];
$mime = $mimeMap[$ext] ?? 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Length: ' . (string) filesize($targetFile));
header('Cache-Control: public, max-age=86400');
readfile($targetFile);

