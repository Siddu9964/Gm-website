<?php

declare(strict_types=1);

namespace GM\Services\InquiryService;

use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Shared\Helpers\BranchHelper;

/**
 * HTTP request handlers for InquiryService.
 */
final class InquiryController
{
    public function __construct(private readonly InquiryRepository $repo)
    {
    }

    public function health(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'service' => 'inquiry-service',
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    public function store(Request $request): Response
    {
        $branch = $request->branch();
        $result = $this->repo->saveInquiry($request->body(), $branch);
        return Response::json($result, !empty($result['success']) ? 201 : 400);
    }
}

