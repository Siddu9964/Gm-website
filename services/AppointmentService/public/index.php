<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'Autoloader.php';

if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

$kernel = new \GM\Services\AppointmentService\Kernel();
$kernel->handle(\GM\Framework\Http\Request::fromGlobals())->send();

