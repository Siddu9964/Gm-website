<?php

declare(strict_types=1);

namespace GM\Framework\Contracts;

use GM\Framework\Http\Request;
use GM\Framework\Http\Response;

/**
 * Abstraction for invoking downstream microservices (HTTP cURL or isolated In-Process).
 */
interface TransportInterface
{
    /**
     * Dispatch a request to a named microservice.
     */
    public function send(string $serviceName, Request $request): Response;

    /**
     * Dispatch multiple microservice requests (concurrently when supported by driver).
     *
     * @param array<string, array{service: string, request: Request}> $calls
     * @return array<string, Response>
     */
    public function sendBatch(array $calls): array;

    /**
     * Active transport driver identifier ("http" or "in_process").
     */
    public function mode(): string;
}
