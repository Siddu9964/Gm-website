<?php

declare(strict_types=1);

namespace GM\Services\DiagnosticsService;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;

/**
 * Isolated microservice kernel for DiagnosticsService.
 */
final class Kernel implements MicroserviceInterface
{
    private Router $router;

    public function __construct(?TransportInterface $transport = null)
    {
        $controller = new DiagnosticsController(new DiagnosticsRepository());
        $this->router = new Router();

        $this->router->get('/health', fn (Request $req): Response => $controller->health($req));
        $this->router->get('/diagnostics', fn (Request $req): Response => $controller->diagnostics($req));
        $this->router->get('/bed-summary', fn (Request $req): Response => $controller->bedSummary($req));
    }

    public function name(): string
    {
        return 'diagnostics-service';
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request)
            ?? Response::error('Unknown DiagnosticsService route: ' . $request->path(), 404);
    }
}

