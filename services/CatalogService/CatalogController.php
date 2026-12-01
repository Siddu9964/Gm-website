<?php

declare(strict_types=1);

namespace GM\Services\CatalogService;

use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Shared\Data\HospitalCatalogData;
use GM\Shared\Helpers\BranchHelper;

/**
 * HTTP request handlers for CatalogService.
 */
final class CatalogController
{
    public function __construct(private readonly CatalogRepository $repo)
    {
    }

    public function health(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'service' => 'catalog-service',
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    public function catalog(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json(array_merge(
            ['success' => true, 'branch' => $branch],
            $this->repo->getCatalogBundle($branch)
        ));
    }

    public function hospital(): Response
    {
        return Response::json([
            'success' => true,
            'data' => HospitalCatalogData::hospital(),
        ]);
    }

    public function branches(): Response
    {
        return Response::json([
            'success' => true,
            'data' => HospitalCatalogData::branches(),
        ]);
    }

    public function switchBranch(Request $request): Response
    {
        $branch = $request->branch();
        $branches = HospitalCatalogData::branches();
        return Response::json([
            'success' => true,
            'branch' => $branch,
            'info' => $branches[$branch] ?? $branches['nagarabhavi'],
        ]);
    }

    public function departments(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $this->repo->getDepartments($branch),
        ]);
    }

    public function departmentDetail(Request $request): Response
    {
        $branch = $request->branch();
        $slug = (string) $request->routeParam('slug', '');
        $spec = $this->repo->getSpecialtyBySlug($slug, $branch);
        if ($spec === null) {
            return Response::error('Specialty not found', 404);
        }
        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $spec,
        ]);
    }

    public function facilities(): Response
    {
        return Response::json([
            'success' => true,
            'data' => HospitalCatalogData::facilities(),
        ]);
    }

    public function symptoms(): Response
    {
        return Response::json([
            'success' => true,
            'data' => HospitalCatalogData::symptomNavigator(),
        ]);
    }
}

