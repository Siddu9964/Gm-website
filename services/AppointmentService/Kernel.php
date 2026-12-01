<?php

declare(strict_types=1);

namespace GM\Services\AppointmentService;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Gateway\ServiceRegistry;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;

/**
 * Isolated microservice kernel for AppointmentService.
 */
final class Kernel implements MicroserviceInterface
{
    private Router $router;

    public function __construct(?TransportInterface $transport = null)
    {
        $resolvedTransport = $transport ?? ServiceRegistry::createTransport();
        $controller = new AppointmentController(new AppointmentRepository(), $resolvedTransport);
        $this->router = new Router();

        $this->router->get('/health', fn (Request $req): Response => $controller->health($req));
        $this->router->post('/appointments/book', fn (Request $req): Response => $controller->book($req));
        $this->router->get('/opd-token', fn (Request $req): Response => $controller->opdToken($req));
        $this->router->post('/patients/lookup-phone', fn (Request $req): Response => $controller->lookupPhone($req));
    }

    public function name(): string
    {
        return 'appointment-service';
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request)
            ?? Response::error('Unknown AppointmentService route: ' . $request->path(), 404);
    }
}

