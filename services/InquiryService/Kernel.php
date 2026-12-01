<?php

declare(strict_types=1);

namespace GM\Services\InquiryService;

use GM\Framework\Contracts\MicroserviceInterface;
use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;

/**
 * Isolated microservice kernel for InquiryService.
 */
final class Kernel implements MicroserviceInterface
{
    private Router $router;

    public function __construct(?TransportInterface $transport = null)
    {
        $controller = new InquiryController(new InquiryRepository());
        $this->router = new Router();

        $this->router->get('/health', fn (Request $req): Response => $controller->health($req));
        $this->router->post('/inquiries', fn (Request $req): Response => $controller->store($req));
    }

    public function name(): string
    {
        return 'inquiry-service';
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request)
            ?? Response::error('Unknown InquiryService route: ' . $request->path(), 404);
    }
}

