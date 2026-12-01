<?php

declare(strict_types=1);

namespace GM\Services\AppointmentService;

use GM\Framework\Database\ConnectionManager;
use GM\Shared\Data\HospitalCatalogData;
use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Storage\ContinuityStore;

/**
 * Repository for Patient Family Lookup, OPD Slot Booking, and Live OPD Queue Token Tracking.
 */
final class AppointmentRepository
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $doc
     * @return array<string, mixed>
     */
    public function bookAppointment(array $data, array $doc, string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize((string) ($data['branch'] ?? $branch));
        $date = trim((string) ($data['appointment_date'] ?? ''));
        $timeRaw = trim((string) ($data['appointment_time'] ?? ''));
        $phone = preg_replace('/\D/', '', (string) ($data['phone'] ?? '')) ?? '';
        $firstName = trim((string) ($data['first_name'] ?? ''));
        $lastName = trim((string) ($data['last_name'] ?? ''));
        $age = (int) ($data['age'] ?? 30) ?: 30;
        $rawSex = (string) ($data['sex'] ?? 'Male');
        $sex = in_array($rawSex, ['Male', 'Female', 'Other'], true) ? $rawSex : 'Male';
        $email = trim((string) ($data['email'] ?? ''));
        $reason = trim((string) ($data['reason'] ?? 'OPD Consultation')) ?: 'OPD Consultation';
        $existingPid = trim((string) ($data['patient_id'] ?? ''));

        $normTime = strlen($timeRaw) === 5 ? "{$timeRaw}:00" : $timeRaw;
        $tz = new \DateTimeZone('Asia/Kolkata');
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $date, $tz);
        $dtFormatted = $dt !== false ? $dt->format('D, d M Y') : $date;

        $branches = HospitalCatalogData::branches();
        $branchInfo = $branches[$b] ?? $branches['nagarabhavi'];

        if (ConnectionManager::isDbLive($b)) {
            $patientId = '';
            $patientFullName = trim("{$firstName} {$lastName}");

            if ($existingPid !== '') {
                $pRow = ConnectionManager::fetchOne(
                    'SELECT patient_id, first_name, last_name, phone FROM patient WHERE patient_id = ?',
                    [$existingPid],
                    $b
                );
                if ($pRow !== null) {
                    $patientId = (string) $pRow['patient_id'];
                    $patientFullName = trim(($pRow['first_name'] ?? '') . ' ' . ($pRow['last_name'] ?? ''));
                }
            }

            if ($patientId === '') {
                $matchRow = ConnectionManager::fetchOne(
                    'SELECT patient_id, first_name, last_name FROM patient WHERE phone = ? AND LOWER(first_name) = LOWER(?) LIMIT 1',
                    [$phone, $firstName],
                    $b
                );
                if ($matchRow !== null) {
                    $patientId = (string) $matchRow['patient_id'];
                    $patientFullName = trim(($matchRow['first_name'] ?? '') . ' ' . ($matchRow['last_name'] ?? ''));
                } else {
                    $cntRow = ConnectionManager::fetchOne(
                        'SELECT COUNT(*) AS cnt FROM patient WHERE phone = ?',
                        [$phone],
                        $b
                    );
                    if (((int) ($cntRow['cnt'] ?? 0)) >= 5) {
                        return [
                            'success' => false,
                            'error' => 'Up to 5 family members are already registered with this mobile number. Please select an existing family profile.',
                        ];
                    }
                    $patientId = $this->generateNextPatientId($b);
                    ConnectionManager::execute(
                        "INSERT INTO patient (patient_id, first_name, last_name, age, sex, phone, email, date, time, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE(), CURTIME(), 'Active')",
                        [$patientId, $firstName, $lastName, $age, $sex, $phone, $email],
                        $b
                    );
                }
            }

            $dup = ConnectionManager::fetchOne(
                "SELECT appointment_id FROM appointments
                 WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
                   AND (appointment_status IS NULL OR appointment_status NOT IN ('Cancelled', '2'))",
                [$doc['doctor_id'], $date, $normTime],
                $b
            );
            if ($dup !== null) {
                return [
                    'success' => false,
                    'error' => 'This time slot was just reserved. Please pick another open slot.',
                ];
            }

            $aptId = $this->generateNextAppointmentId($b);
            $tokRow = ConnectionManager::fetchOne(
                'SELECT COALESCE(MAX(token_number), 0) + 1 AS next_tok FROM appointments WHERE appointment_date = ?',
                [$date],
                $b
            );
            $tokenNumber = (int) ($tokRow['next_tok'] ?? 1) ?: 1;
            $fee = (float) $doc['consultation_fee'];

            $ins = ConnectionManager::execute(
                "INSERT INTO appointments (
                   appointment_id, patient_id, patient_name, phone, email,
                   doctor_id, doctor_name, specialization,
                   appointment_date, appointment_time, reason,
                   appointment_status, token_number, consultation_fee, discount, total_amount,
                   appointment_type, payment_status, payment_mode
                 ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Scheduled', ?, ?, 0, ?, 'OPD', 'Pending', 'Pay at Hospital')",
                [
                    $aptId,
                    $patientId,
                    $patientFullName,
                    $phone,
                    $email,
                    $doc['doctor_id'],
                    $doc['full_name'],
                    $doc['specialization'],
                    $date,
                    $normTime,
                    $reason,
                    $tokenNumber,
                    $fee,
                    $fee,
                ],
                $b
            );

            if (!empty($ins['ok'])) {
                return [
                    'success' => true,
                    'mode' => 'hms_live',
                    'booking' => [
                        'appointment_id' => $aptId,
                        'patient_id' => $patientId,
                        'patient_name' => $patientFullName,
                        'phone' => $phone,
                        'doctor_id' => $doc['doctor_id'],
                        'doctor_name' => $doc['full_name'],
                        'specialization' => $doc['specialization'],
                        'room_number' => $doc['room_number'],
                        'branch' => $b,
                        'branch_name' => $branchInfo['name'],
                        'branch_address' => $branchInfo['address'],
                        'appointment_date' => $date,
                        'date_formatted' => $dtFormatted,
                        'appointment_time' => $normTime,
                        'time_formatted' => BranchHelper::formatTime12($normTime),
                        'token_number' => $tokenNumber,
                        'consultation_fee' => $fee,
                        'reason' => $reason,
                    ],
                ];
            }
        }

        // Graceful Continuity Mode persisted via file-locked JSON when local MySQL is paused
        $compactDate = BranchHelper::compactDateIst();

        // Resolve or register patient profile in continuity store
        $patientResult = ContinuityStore::mutateList(
            "patients_{$b}",
            static function (array $patients) use ($existingPid, $phone, $firstName, $lastName, $age, $sex, $email, $compactDate, $b): array {
                if ($existingPid !== '') {
                    foreach ($patients as $p) {
                        if (($p['patient_id'] ?? '') === $existingPid) {
                            return [
                                'items' => $patients,
                                'result' => [
                                    'ok' => true,
                                    'patient_id' => $existingPid,
                                    'full_name' => $p['full_name'] ?? trim("{$firstName} {$lastName}"),
                                ],
                            ];
                        }
                    }
                    return [
                        'items' => $patients,
                        'result' => [
                            'ok' => true,
                            'patient_id' => $existingPid,
                            'full_name' => trim("{$firstName} {$lastName}") ?: 'Registered Patient',
                        ],
                    ];
                }

                $samePhoneCount = 0;
                foreach ($patients as $p) {
                    if (($p['phone'] ?? '') === $phone) {
                        $samePhoneCount++;
                        if (strcasecmp((string) ($p['first_name'] ?? ''), $firstName) === 0) {
                            return [
                                'items' => $patients,
                                'result' => [
                                    'ok' => true,
                                    'patient_id' => $p['patient_id'],
                                    'full_name' => $p['full_name'],
                                ],
                            ];
                        }
                    }
                }

                if ($samePhoneCount >= 5) {
                    return [
                        'items' => $patients,
                        'result' => [
                            'ok' => false,
                            'error' => 'Up to 5 family members are already registered with this mobile number. Please select an existing family profile.',
                        ],
                    ];
                }

                $seq = count($patients) + 1;
                $pid = sprintf('PID-%s-%03d', $compactDate, $seq);
                $fullName = trim("{$firstName} {$lastName}") ?: 'Registered Patient';
                $patients[] = [
                    'patient_id' => $pid,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'full_name' => $fullName,
                    'age' => $age,
                    'sex' => $sex,
                    'phone' => $phone,
                    'email' => $email,
                    'branch' => $b,
                ];

                return [
                    'items' => $patients,
                    'result' => [
                        'ok' => true,
                        'patient_id' => $pid,
                        'full_name' => $fullName,
                    ],
                ];
            }
        );

        if (empty($patientResult['ok'])) {
            return [
                'success' => false,
                'error' => (string) ($patientResult['error'] ?? 'Unable to resolve patient profile.'),
            ];
        }

        $patientId = (string) $patientResult['patient_id'];
        $patientFullName = (string) $patientResult['full_name'];

        return ContinuityStore::mutateList(
            "appointments_{$b}",
            static function (array $appointments) use ($doc, $date, $normTime, $dtFormatted, $patientId, $patientFullName, $phone, $reason, $b, $branchInfo, $compactDate): array {
                foreach ($appointments as $existing) {
                    if (
                        ($existing['doctor_id'] ?? '') === $doc['doctor_id'] &&
                        ($existing['appointment_date'] ?? '') === $date &&
                        substr((string) ($existing['appointment_time'] ?? ''), 0, 5) === substr($normTime, 0, 5) &&
                        ($existing['status'] ?? 'Scheduled') !== 'Cancelled'
                    ) {
                        return [
                            'items' => $appointments,
                            'result' => [
                                'success' => false,
                                'error' => 'This time slot was just reserved. Please pick another open slot.',
                            ],
                        ];
                    }
                }

                $seq = count($appointments) + 1;
                $aptId = sprintf('APT-%s-%04d', $compactDate, 100 + $seq);
                $tokenNumber = 12 + $seq;

                $booking = [
                    'appointment_id' => $aptId,
                    'patient_id' => $patientId,
                    'patient_name' => $patientFullName,
                    'phone' => $phone,
                    'doctor_id' => $doc['doctor_id'],
                    'doctor_name' => $doc['full_name'],
                    'specialization' => $doc['specialization'],
                    'room_number' => $doc['room_number'],
                    'branch' => $b,
                    'branch_name' => $branchInfo['name'],
                    'branch_address' => $branchInfo['address'],
                    'appointment_date' => $date,
                    'date_formatted' => $dtFormatted,
                    'appointment_time' => $normTime,
                    'time_formatted' => BranchHelper::formatTime12($normTime),
                    'token_number' => $tokenNumber,
                    'consultation_fee' => (float) $doc['consultation_fee'],
                    'reason' => $reason,
                    'status' => 'Scheduled',
                ];

                $appointments[] = $booking;

                return [
                    'items' => $appointments,
                    'result' => [
                        'success' => true,
                        'mode' => 'local_continuity',
                        'booking' => $booking,
                    ],
                ];
            }
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function trackOpdToken(string $appointmentId, string $phoneLast4, string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize($branch);
        $aptId = strtoupper(trim($appointmentId));
        $last4 = preg_replace('/\D/', '', $phoneLast4) ?? '';

        if ($aptId === '' || strlen($last4) !== 4) {
            return [
                'success' => false,
                'error' => 'Enter your Appointment ID (e.g. APT-YYYYMMDD-0001) and the last 4 digits of your registered mobile number.',
            ];
        }

        foreach ([$b, BranchHelper::alternate($b)] as $tryBranch) {
            foreach (ContinuityStore::readList("appointments_{$tryBranch}") as $dApt) {
                $dPhone = preg_replace('/\D/', '', (string) ($dApt['phone'] ?? '')) ?? '';
                if (strtoupper((string) ($dApt['appointment_id'] ?? '')) === $aptId && str_ends_with($dPhone, $last4)) {
                    $myTok = (int) ($dApt['token_number'] ?? 1);
                    return [
                        'success' => true,
                        'data' => [
                            'appointment_id' => $dApt['appointment_id'],
                            'doctor_name' => $dApt['doctor_name'],
                            'specialization' => $dApt['specialization'],
                            'appointment_date' => $dApt['appointment_date'],
                            'your_token' => $myTok,
                            'current_token' => max(1, $myTok - 2),
                            'estimated_wait' => 'Approx. 15–20 mins',
                            'status' => $dApt['status'] ?? 'Scheduled',
                            'branch' => BranchHelper::displayName((string) ($dApt['branch'] ?? $b)),
                        ],
                    ];
                }
            }
        }

        $row = ConnectionManager::fetchOne(
            'SELECT appointment_id, doctor_id, doctor_name, specialization, appointment_date, appointment_time,
                    token_number, appointment_status, phone
             FROM appointments
             WHERE appointment_id = ? LIMIT 1',
            [$aptId],
            $b
        );

        $rowPhone = preg_replace('/\D/', '', (string) ($row['phone'] ?? '')) ?? '';
        if ($row === null || !str_ends_with($rowPhone, $last4)) {
            return [
                'success' => false,
                'error' => 'No matching appointment found for this ID and mobile verification digits on the selected campus.',
            ];
        }

        $completedRow = ConnectionManager::fetchOne(
            "SELECT COALESCE(MAX(token_number), 0) AS serving_tok
             FROM appointments
             WHERE doctor_id = ? AND appointment_date = ? AND appointment_status IN ('Completed', '0')",
            [$row['doctor_id'], $row['appointment_date']],
            $b
        );

        $serving = max(1, (int) ($completedRow['serving_tok'] ?? 1) ?: 1);
        $yourToken = (int) ($row['token_number'] ?? 1) ?: 1;
        $ahead = max(0, $yourToken - $serving);

        return [
            'success' => true,
            'data' => [
                'appointment_id' => $row['appointment_id'],
                'doctor_name' => $row['doctor_name'] ?: 'Assigned Specialist',
                'specialization' => $row['specialization'] ?: 'OPD',
                'appointment_date' => $row['appointment_date'],
                'your_token' => $yourToken,
                'current_token' => $serving,
                'estimated_wait' => $ahead === 0
                    ? 'Next in Cabin / Ready'
                    : sprintf('Approx. %d mins (%d ahead)', $ahead * 10, $ahead),
                'status' => (string) ($row['appointment_status'] ?? 'Scheduled'),
                'branch' => BranchHelper::displayName($b),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function lookupFamilyByPhone(string $rawPhone, string $preferredBranch = 'nagarabhavi'): array
    {
        $phone = preg_replace('/\D/', '', $rawPhone) ?? '';
        if (strlen($phone) !== 10) {
            return ['success' => false, 'error' => 'Please enter a valid 10-digit mobile number.'];
        }

        $primary = BranchHelper::normalize($preferredBranch);
        $alt = BranchHelper::alternate($primary);
        $members = [];
        $matchedBranch = $primary;

        foreach ([$primary, $alt] as $br) {
            $rows = ConnectionManager::fetchAll(
                "SELECT patient_id, first_name, last_name, age, sex
                 FROM patient
                 WHERE phone LIKE ? AND (status IS NULL OR status = '' OR status != 'Inactive')
                 ORDER BY sl_no ASC LIMIT 5",
                ["%{$phone}"],
                $br
            );
            if (is_array($rows) && $rows !== []) {
                foreach ($rows as $r) {
                    $members[] = [
                        'patient_id' => (string) $r['patient_id'],
                        'full_name' => trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')),
                        'age' => (int) ($r['age'] ?? 0),
                        'sex' => (string) ($r['sex'] ?? ''),
                        'branch' => $br,
                    ];
                }
                $matchedBranch = $br;
                break;
            }
        }

        // Also check continuity store if live DB returned nothing
        if ($members === []) {
            foreach ([$primary, $alt] as $br) {
                $localMatches = [];
                foreach (ContinuityStore::readList("patients_{$br}") as $p) {
                    $pPhone = preg_replace('/\D/', '', (string) ($p['phone'] ?? '')) ?? '';
                    if (str_ends_with($pPhone, $phone)) {
                        $localMatches[] = [
                            'patient_id' => (string) $p['patient_id'],
                            'full_name' => (string) ($p['full_name'] ?? ''),
                            'age' => (int) ($p['age'] ?? 0),
                            'sex' => (string) ($p['sex'] ?? ''),
                            'branch' => $br,
                        ];
                    }
                    if (count($localMatches) >= 5) {
                        break;
                    }
                }
                if ($localMatches !== []) {
                    $members = $localMatches;
                    $matchedBranch = $br;
                    break;
                }
            }
        }

        return [
            'success' => true,
            'found' => count($members) > 0,
            'branch' => $matchedBranch,
            'members' => $members,
        ];
    }

    private function generateNextPatientId(string $branch): string
    {
        $prefix = 'PID-' . BranchHelper::compactDateIst() . '-';
        $row = ConnectionManager::fetchOne(
            'SELECT patient_id FROM patient WHERE patient_id LIKE ? ORDER BY patient_id DESC LIMIT 1',
            ["{$prefix}%"],
            $branch
        );
        $seq = 1;
        if ($row !== null && !empty($row['patient_id'])) {
            $seq = ((int) substr((string) $row['patient_id'], strlen($prefix))) + 1;
        }
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }

    private function generateNextAppointmentId(string $branch): string
    {
        $prefix = 'APT-' . BranchHelper::compactDateIst() . '-';
        $row = ConnectionManager::fetchOne(
            'SELECT appointment_id FROM appointments WHERE appointment_id LIKE ? ORDER BY appointment_id DESC LIMIT 1',
            ["{$prefix}%"],
            $branch
        );
        $seq = 1;
        if ($row !== null && !empty($row['appointment_id'])) {
            $seq = ((int) substr((string) $row['appointment_id'], strlen($prefix))) + 1;
        }
        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}

