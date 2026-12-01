<?php

declare(strict_types=1);

namespace GM\Framework\Gateway;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;

/**
 * Isolated In-Process Microservice Transport for zero-config single-server XAMPP Apache execution.
 * Every service still executes solely through its isolated MicroserviceInterface kernel & Request/Response boundary.
 */
final class InProcessTransport implements TransportInterface
{
    /** @var array<string, MicroserviceInterface> */
    private array $kernels = [];

    /**
     * @param array<string, array<string, mixed>> $services
     */
    public function __construct(private readonly array $services)
    {
    }

    public function mode(): string
    {
        return 'in_process';
    }

    public function send(string $serviceName, Request $request): Response
    {
        $kernel = $this->resolveKernel($serviceName);
        if ($kernel === null) {
            return Response::error("Unknown microservice: {$serviceName}", 502);
        }
        return $kernel->handle($request);
    }

    /**
     * @param array<string, array{service: string, request: Request}> $calls
     * @return array<string, Response>
     */
    public function sendBatch(array $calls): array
    {
        $results = [];
        foreach ($calls as $key => $call) {
            $results[$key] = $this->send($call['service'], $call['request']);
        }
        return $results;
    }

    private function resolveKernel(string $serviceName): ?MicroserviceInterface
    {
        if (isset($this->kernels[$serviceName])) {
            return $this->kernels[$serviceName];
        }

        $meta = $this->services[$serviceName] ?? null;
        if (!is_array($meta) || empty($meta['kernel'])) {
            return null;
        }

        $class = (string) $meta['kernel'];
        if (!class_exists($class)) {
            return null;
        }

        $kernel = new $class($this);
        if (!$kernel instanceof MicroserviceInterface) {
            return null;
        }

        $this->kernels[$serviceName] = $kernel;
        return $kernel;
    }
}
