<?php

declare(strict_types=1);

namespace GM\Services\DiagnosticsService;

use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Shared\Helpers\BranchHelper;

/**
 * HTTP request handlers for DiagnosticsService.
 */
final class DiagnosticsController
{
    public function __construct(private readonly DiagnosticsRepository $repo)
    {
    }

    public function health(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'service' => 'diagnostics-service',
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    public function diagnostics(Request $request): Response
    {
        $branch = $request->branch();
        $data = $this->repo->getDiagnostics(
            $branch,
            (string) $request->query('category', 'ALL'),
            (string) $request->query('search', '')
        );

        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $data,
        ]);
    }

    public function bedSummary(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $this->repo->getBedSummary($branch),
        ]);
    }
}

