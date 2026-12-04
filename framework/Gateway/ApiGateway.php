<?php

declare(strict_types=1);

namespace GM\Framework\Gateway;

use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Framework\Http\Router;
use GM\Shared\Helpers\BranchHelper;

/**
 * API Gateway orchestrating frontend requests across the 5 modular PHP microservices.
 */
final class ApiGateway
{
    private Router $router;
    private TransportInterface $transport;

    public function __construct(?TransportInterface $transport = null)
    {
        $this->transport = $transport ?? ServiceRegistry::createTransport();
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function handle(Request $request): Response
    {
        $response = $this->router->dispatch($request);
        if ($response !== null) {
            return $response;
        }
        return Response::error('Unknown API endpoint: ' . $request->path(), 404);
    }

    private function registerRoutes(): void
    {
        $this->router->get('/health', fn (Request $req): Response => $this->health($req));
        $this->router->get('/microservices/status', fn (Request $req): Response => $this->microservicesStatus($req));
        $this->router->get('/bootstrap', fn (Request $req): Response => $this->bootstrap($req));

        $this->router->post('/branch/switch', fn (Request $req): Response =>
            $this->transport->send('catalog-service', $req->withPath('/branches/switch'))
        );

        $this->router->get('/departments', fn (Request $req): Response =>
            $this->transport->send('catalog-service', $req->withPath('/departments'))
        );

        $this->router->get('/departments/{slug}', fn (Request $req): Response => $this->departmentDetail($req));

        $this->router->get('/doctors', fn (Request $req): Response =>
            $this->transport->send('doctor-service', $req->withPath('/doctors'))
        );

        $this->router->get('/doctors/{doctorId}', fn (Request $req): Response => $this->doctorDetail($req));

        $this->router->get('/slots', fn (Request $req): Response =>
            $this->transport->send('doctor-service', $req->withPath('/slots'))
        );

        $this->router->post('/appointments/book', fn (Request $req): Response =>
            $this->transport->send('appointment-service', $req->withPath('/appointments/book'))
        );

        $this->router->get('/diagnostics', fn (Request $req): Response =>
            $this->transport->send('diagnostics-service', $req->withPath('/diagnostics'))
        );

        $this->router->get('/bed-summary', fn (Request $req): Response =>
            $this->transport->send('diagnostics-service', $req->withPath('/bed-summary'))
        );

        $this->router->get('/opd-token', fn (Request $req): Response =>
            $this->transport->send('appointment-service', $req->withPath('/opd-token'))
        );

        $this->router->post('/inquiries', fn (Request $req): Response =>
            $this->transport->send('inquiry-service', $req->withPath('/inquiries'))
        );

        $this->router->post('/patients/lookup-phone', fn (Request $req): Response =>
            $this->transport->send('appointment-service', $req->withPath('/patients/lookup-phone'))
        );
    }

    private function health(Request $request): Response
    {
        $branch = $request->branch();
        $dbLive = ConnectionManager::isDbLive($branch);
        $servicesStatus = [];

        if ($request->query('verbose') === '1') {
            $servicesStatus = $this->probeAllServices($branch);
        }

        $payload = [
            'success' => true,
            'engine' => 'php-microservices-pdo',
            'transport' => $this->transport->mode(),
            'branch' => $branch,
            'db_live' => $dbLive,
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ];

        if ($servicesStatus !== []) {
            $payload['services'] = $servicesStatus;
        }

        return Response::json($payload);
    }

    private function microservicesStatus(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'gateway' => 'gm-api-gateway',
            'transport' => $this->transport->mode(),
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'services' => $this->probeAllServices($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function probeAllServices(string $branch): array
    {
        $services = ServiceRegistry::services();
        $calls = [];
        foreach ($services as $name => $meta) {
            $calls[$name] = [
                'service' => $name,
                'request' => new Request('GET', '/health', ['branch' => $branch]),
            ];
        }

        $start = microtime(true);
        $responses = $this->transport->sendBatch($calls);
        $totalLatencyMs = round((microtime(true) - $start) * 1000, 2);

        $out = [];
        foreach ($services as $name => $meta) {
            $res = $responses[$name] ?? Response::error('No response', 503);
            $decoded = $res->decodeJson() ?? [];
            $out[$name] = [
                'status' => $res->isSuccess() ? 'healthy' : 'degraded',
                'http_code' => $res->statusCode(),
                'latency_ms' => $totalLatencyMs,
                'url' => $meta['url'] ?? null,
                'description' => $meta['description'] ?? '',
                'details' => $decoded,
            ];
        }
        return $out;
    }

    private function bootstrap(Request $request): Response
    {
        $branch = $request->branch();

        $batch = $this->transport->sendBatch([
            'catalog' => ['service' => 'catalog-service', 'request' => new Request('GET', '/catalog', ['branch' => $branch])],
            'doctors' => ['service' => 'doctor-service', 'request' => new Request('GET', '/doctors', ['branch' => $branch])],
            'beds' => ['service' => 'diagnostics-service', 'request' => new Request('GET', '/bed-summary', ['branch' => $branch])],
        ]);

        $catalog = ($batch['catalog'] ?? Response::error('Catalog error', 500))->decodeJson() ?? [];
        $doctors = (($batch['doctors'] ?? Response::error('Doctor error', 500))->decodeJson() ?? [])['data'] ?? [];
        $beds = (($batch['beds'] ?? Response::error('Diagnostics error', 500))->decodeJson() ?? [])['data'] ?? [];
        $dbLive = ConnectionManager::isDbLive($branch);

        return Response::json([
            'success' => true,
            'branch' => $branch,
            'db_live' => $dbLive,
            'transport' => $this->transport->mode(),
            'hospital' => $catalog['hospital'] ?? [],
            'branches' => $catalog['branches'] ?? [],
            'centre_of_excellence' => $catalog['centre_of_excellence'] ?? [],
            'golden_hour_protocols' => $catalog['golden_hour_protocols'] ?? [],
            'admission_prep_guides' => $catalog['admission_prep_guides'] ?? [],
            'specialties' => $catalog['specialties'] ?? [],
            'doctors' => $doctors,
            'symptom_navigator' => $catalog['symptom_navigator'] ?? [],
            'facilities' => $catalog['facilities'] ?? [],
            'tpa_partners' => $catalog['tpa_partners'] ?? [],
            'testimonials' => $catalog['testimonials'] ?? [],
            'faqs' => $catalog['faqs'] ?? [],
            'clinical_standards' => $catalog['clinical_standards'] ?? [],
            'clinical_technologies' => $catalog['clinical_technologies'] ?? [],
            'health_packages' => $catalog['health_packages'] ?? [],
            'gallery' => $catalog['gallery'] ?? [],
            'gallery_videos' => $catalog['gallery_videos'] ?? [],
            'bed_summary' => $beds,
        ]);
    }

    private function departmentDetail(Request $request): Response
    {
        $branch = $request->branch();
        $slug = (string) $request->routeParam('slug', '');

        $specRes = $this->transport->send(
            'catalog-service',
            new Request('GET', '/departments/' . rawurlencode($slug), ['branch' => $branch])
        );
        if (!$specRes->isSuccess()) {
            return $specRes;
        }

        $specData = $specRes->decodeJson()['data'] ?? null;
        if (!is_array($specData)) {
            return Response::error('Specialty not found', 404);
        }

        $docRes = $this->transport->send(
            'doctor-service',
            new Request('GET', '/doctors', ['branch' => $branch, 'specialty' => (string) ($specData['slug'] ?? $slug)])
        );
        $doctors = $docRes->decodeJson()['data'] ?? [];

        if ($doctors === []) {
            $allRes = $this->transport->send('doctor-service', new Request('GET', '/doctors', ['branch' => $branch]));
            $doctors = array_slice((array) ($allRes->decodeJson()['data'] ?? []), 0, 3);
        }

        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $specData,
            'doctors' => $doctors,
        ]);
    }

    private function doctorDetail(Request $request): Response
    {
        $branch = $request->branch();
        $doctorId = (string) $request->routeParam('doctorId', '');

        $docRes = $this->transport->send(
            'doctor-service',
            new Request('GET', '/doctors/' . rawurlencode($doctorId), ['branch' => $branch])
        );
        if (!$docRes->isSuccess()) {
            return $docRes;
        }

        $payload = $docRes->decodeJson() ?? [];
        $doc = $payload['data'] ?? null;
        if (!is_array($doc)) {
            return Response::error('Doctor not found', 404);
        }

        $specSlug = (string) ($doc['specialty_slug'] ?? '');
        $docBranch = (string) ($doc['branch'] ?? $branch);
        $specRes = $this->transport->send(
            'catalog-service',
            new Request('GET', '/departments/' . rawurlencode($specSlug), ['branch' => $docBranch])
        );
        $specInfo = $specRes->decodeJson()['data'] ?? null;

        return Response::json([
            'success' => true,
            'data' => $doc,
            'specialty' => $specInfo,
            'slot_preview' => $payload['slot_preview'] ?? null,
        ]);
    }
}
