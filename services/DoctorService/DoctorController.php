<?php

declare(strict_types=1);

namespace GM\Services\DoctorService;

use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Shared\Helpers\BranchHelper;

/**
 * HTTP request handlers for DoctorService.
 */
final class DoctorController
{
    public function __construct(private readonly DoctorRepository $repo)
    {
    }

    public function health(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'service' => 'doctor-service',
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    public function index(Request $request): Response
    {
        $branch = $request->branch();
        $data = $this->repo->getDoctors($branch, [
            'specialty' => (string) $request->query('specialty', ''),
            'availability' => (string) $request->query('availability', ''),
            'day' => (string) $request->query('day', ''),
            'search' => (string) $request->query('search', ''),
        ]);

        return Response::json([
            'success' => true,
            'branch' => $branch,
            'data' => $data,
        ]);
    }

    public function show(Request $request): Response
    {
        $branch = $request->branch();
        $doctorId = (string) $request->routeParam('doctorId', '');
        $strictBranch = $request->query('strict_branch') === '1';
        $doc = $this->repo->getDoctorById($doctorId, $branch, $strictBranch);

        if ($doc === null) {
            return Response::error('Doctor not found', 404);
        }

        $today = BranchHelper::todayIsoIst();
        $docBranch = (string) ($doc['branch'] ?? $branch);
        $slotPreview = $this->repo->getAvailableSlots((string) $doc['doctor_id'], $today, $docBranch);
        if (empty($slotPreview['available_on_day'])) {
            $slotPreview = $this->repo->getAvailableSlots(
                (string) $doc['doctor_id'],
                BranchHelper::tomorrowIsoIst(),
                $docBranch
            );
        }

        return Response::json([
            'success' => true,
            'data' => $doc,
            'slot_preview' => $slotPreview,
        ]);
    }

    public function slots(Request $request): Response
    {
        $branch = $request->branch();
        $doctorId = (string) $request->query('doctor_id', '');
        $date = trim((string) $request->query('date', '')) ?: BranchHelper::todayIsoIst();

        $data = $this->repo->getAvailableSlots($doctorId, $date, $branch);
        return Response::json([
            'success' => true,
            'data' => $data,
        ]);
    }
}

