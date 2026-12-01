<?php

declare(strict_types=1);

namespace GM\Services\DoctorService;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;

/**
 * Isolated microservice kernel for DoctorService.
 */
final class Kernel implements MicroserviceInterface
{
    private Router $router;

    public function __construct(?TransportInterface $transport = null)
    {
        $controller = new DoctorController(new DoctorRepository());
        $this->router = new Router();

        $this->router->get('/health', fn (Request $req): Response => $controller->health($req));
        $this->router->get('/doctors', fn (Request $req): Response => $controller->index($req));
        $this->router->get('/doctors/{doctorId}', fn (Request $req): Response => $controller->show($req));
        $this->router->get('/slots', fn (Request $req): Response => $controller->slots($req));
    }

    public function name(): string
    {
        return 'doctor-service';
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request)
            ?? Response::error('Unknown DoctorService route: ' . $request->path(), 404);
    }
}

