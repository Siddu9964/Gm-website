<?php

declare(strict_types=1);

define('GMW_ROOT', dirname(__DIR__));
define('HMS_ROOT', dirname(GMW_ROOT) . DIRECTORY_SEPARATOR . 'GM_HMS');

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'GM\\Framework\\' => GMW_ROOT . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR,
        'GM\\Services\\'  => GMW_ROOT . DIRECTORY_SEPARATOR . 'services' . DIRECTORY_SEPARATOR,
        'GM\\Shared\\'    => GMW_ROOT . DIRECTORY_SEPARATOR . 'shared' . DIRECTORY_SEPARATOR,
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
