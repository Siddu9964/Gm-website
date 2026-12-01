<?php

declare(strict_types=1);

namespace GM\Services\CatalogService;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;

/**
 * Isolated microservice kernel for CatalogService.
 */
final class Kernel implements MicroserviceInterface
{
    private Router $router;

    public function __construct(?TransportInterface $transport = null)
    {
        $controller = new CatalogController(new CatalogRepository());
        $this->router = new Router();

        $this->router->get('/health', fn (Request $req): Response => $controller->health($req));
        $this->router->get('/catalog', fn (Request $req): Response => $controller->catalog($req));
        $this->router->get('/hospital', fn (): Response => $controller->hospital());
        $this->router->get('/branches', fn (): Response => $controller->branches());
        $this->router->post('/branches/switch', fn (Request $req): Response => $controller->switchBranch($req));
        $this->router->get('/departments', fn (Request $req): Response => $controller->departments($req));
        $this->router->get('/departments/{slug}', fn (Request $req): Response => $controller->departmentDetail($req));
        $this->router->get('/facilities', fn (): Response => $controller->facilities());
        $this->router->get('/symptoms', fn (): Response => $controller->symptoms());
    }

    public function name(): string
    {
        return 'catalog-service';
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request)
            ?? Response::error('Unknown CatalogService route: ' . $request->path(), 404);
    }
}

