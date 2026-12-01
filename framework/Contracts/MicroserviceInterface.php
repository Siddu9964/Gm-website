<?php

declare(strict_types=1);

namespace GM\Framework\Contracts;

use GM\Framework\Http\Request;
use GM\Framework\Http\Response;

/**
 * Contract implemented by every standalone GM Hospitals microservice kernel.
 */
interface MicroserviceInterface
{
    /**
     * Unique service identifier (e.g., "catalog-service").
     */
    public function name(): string;

    /**
     * Handle an inbound HTTP request and return a structured HTTP response.
     */
    public function handle(Request $request): Response;
}

