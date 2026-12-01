<?php

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'Autoloader.php';

if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

use GM\Framework\Gateway\ApiGateway;
use GM\Framework\Http\Request;
use GM\Shared\Helpers\ViewHelper;

$stripPrefix = ViewHelper::basePath() . '/api';
$request = Request::fromGlobals($stripPrefix);

$gateway = new ApiGateway();
$gateway->handle($request)->send();

