<?php

declare(strict_types=1);

namespace GM\Services\AppointmentService;

use GM\Framework\Contracts\TransportInterface;
use GM\Framework\Database\ConnectionManager;
use GM\Framework\Http\Request;
use GM\Framework\Http\Response;
use GM\Shared\Helpers\BranchHelper;

/**
 * HTTP request handlers for AppointmentService.
 * Verifies doctors via inter-service call to DoctorService.
 */
final class AppointmentController
{
    public function __construct(
        private readonly AppointmentRepository $repo,
        private readonly TransportInterface $transport
    ) {
    }

    public function health(Request $request): Response
    {
        $branch = $request->branch();
        return Response::json([
            'success' => true,
            'service' => 'appointment-service',
            'branch' => $branch,
            'db_live' => ConnectionManager::isDbLive($branch),
            'time' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
        ]);
    }

    public function book(Request $request): Response
    {
        $branch = $request->branch();
        $data = $request->body();

        $doctorId = trim((string) ($data['doctor_id'] ?? ''));
        $date = trim((string) ($data['appointment_date'] ?? ''));
        $timeRaw = trim((string) ($data['appointment_time'] ?? ''));
        $phone = preg_replace('/\D/', '', (string) ($data['phone'] ?? '')) ?? '';
        $firstName = trim((string) ($data['first_name'] ?? ''));
        $existingPid = trim((string) ($data['patient_id'] ?? ''));

        if ($doctorId === '' || $date === '' || $timeRaw === '') {
            return Response::error('Doctor, appointment date, and time slot are required.', 400);
        }
        if (strlen($phone) !== 10) {
            return Response::error('Please enter a valid 10-digit mobile number.', 400);
        }
        if ($existingPid === '' && strlen($firstName) < 2) {
            return Response::error('Patient first name is required.', 400);
        }

        // Cross-service call to DoctorService to verify specialist details on the selected campus
        $docRes = $this->transport->send(
            'doctor-service',
            new Request('GET', '/doctors/' . rawurlencode($doctorId), [
                'branch' => $branch,
                'strict_branch' => '1',
            ])
        );

        $docPayload = $docRes->decodeJson();
        $doc = is_array($docPayload['data'] ?? null) ? $docPayload['data'] : null;
        if (!$docRes->isSuccess() || $doc === null) {
            return Response::error('Selected doctor could not be verified.', 400);
        }

        $result = $this->repo->bookAppointment($data, $doc, $branch);
        return Response::json($result, !empty($result['success']) ? 201 : 400);
    }

    public function opdToken(Request $request): Response
    {
        $branch = $request->branch();
        $result = $this->repo->trackOpdToken(
            (string) $request->query('appointment_id', ''),
            (string) $request->query('phone_last4', ''),
            $branch
        );

        return Response::json($result, !empty($result['success']) ? 200 : 404);
    }

    public function lookupPhone(Request $request): Response
    {
        $branch = $request->branch();
        $phone = (string) ($request->body()['phone'] ?? '');
        $result = $this->repo->lookupFamilyByPhone($phone, $branch);
        return Response::json($result, !empty($result['success']) ? 200 : 400);
    }
}

