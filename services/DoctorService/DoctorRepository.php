<?php

declare(strict_types=1);

namespace GM\Services\DoctorService;

use GM\Framework\Database\ConnectionManager;
use GM\Shared\Data\HospitalCatalogData;
use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Storage\ContinuityStore;

/**
 * Repository for Doctor Roster queries, photo asset resolution, and live OPD slot generation.
 */
final class DoctorRepository
{
    /**
     * @param array<string, mixed> $filters
     * @return array<int, array<string, mixed>>
     */
    public function getDoctors(string $branch = 'nagarabhavi', array $filters = []): array
    {
        $b = BranchHelper::normalize($branch);
        $sql = "
            SELECT
              d.doctor_id,
              d.full_name,
              d.gender,
              d.qualification,
              d.specialization,
              d.sub_specialization,
              d.designation,
              d.experience_years,
              d.department_id,
              d.room_number,
              d.consultation_fee,
              d.available_days,
              d.in_time,
              d.out_time,
              d.emergency_available,
              d.medical_council,
              d.registration_number,
              d.photo,
              d.status,
              CASE
                WHEN d.status IS NOT NULL AND d.status != '' AND d.status != 'Active' THEN 'Off-Duty'
                WHEN d.available_days IS NOT NULL AND d.available_days != ''
                     AND REPLACE(REPLACE(REPLACE(d.available_days, ' ', ''), '\r', ''), '\n', '') NOT LIKE CONCAT('%', DATE_FORMAT(NOW(), '%a'), '%') THEN 'Off-Duty'
                WHEN d.in_time IS NOT NULL AND (
                  (d.out_time IS NOT NULL AND CURTIME() BETWEEN d.in_time AND d.out_time)
                  OR (d.out_time IS NULL AND CURTIME() >= d.in_time)
                  OR (d.out_time < d.in_time AND (CURTIME() >= d.in_time OR CURTIME() <= d.out_time))
                ) THEN 'Available'
                ELSE 'Off-Duty'
              END AS availability
            FROM doctors d
            WHERE (d.status = 'Active' OR d.status IS NULL OR d.status = '')
            ORDER BY d.full_name ASC
        ";

        $rows = ConnectionManager::fetchAll($sql, [], $b);
        $source = 'hms_live';

        if (!is_array($rows) || $rows === []) {
            $source = 'seed_catalog';
            $rows = array_values(array_filter(
                HospitalCatalogData::fallbackDoctors(),
                static fn (array $doc): bool => (($doc['branch'] ?? 'both') === 'both') || ($doc['branch'] ?? '') === $b
            ));
        }

        $formatted = [];
        foreach ($rows as $row) {
            $doc = $this->formatPublicDoctor($row, $b, $source);

            if (!empty($filters['specialty'])) {
                $targetSpec = strtolower(trim((string) $filters['specialty']));
                if (
                    $doc['specialty_slug'] !== $targetSpec &&
                    !str_contains(strtolower((string) $doc['specialization']), $targetSpec)
                ) {
                    continue;
                }
            }

            if (
                !empty($filters['availability']) &&
                strtolower((string) $filters['availability']) === 'available' &&
                strtolower((string) $doc['availability']) !== 'available'
            ) {
                continue;
            }

            if (!empty($filters['day'])) {
                $dayNeedle = substr(strtolower(trim((string) $filters['day'])), 0, 3);
                if (!str_contains(strtolower((string) $doc['available_days']), $dayNeedle)) {
                    continue;
                }
            }

            if (!empty($filters['search'])) {
                $q = strtolower(trim((string) $filters['search']));
                $hay = strtolower(
                    $doc['full_name'] . ' ' . $doc['specialization'] . ' ' . $doc['qualification'] . ' ' . $doc['designation']
                );
                if (!str_contains($hay, $q)) {
                    continue;
                }
            }

            $formatted[] = $doc;
        }

        return $formatted;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getDoctorById(
        string $doctorId,
        string $branch = 'nagarabhavi',
        bool $strictBranch = false
    ): ?array {
        $b = BranchHelper::normalize($branch);
        $target = strtolower(trim($doctorId));
        $branchesToCheck = $strictBranch ? [$b] : [$b, BranchHelper::alternate($b)];

        foreach ($branchesToCheck as $tryBranch) {
            $docs = $this->getDoctors($tryBranch);
            foreach ($docs as $doc) {
                if (strtolower((string) $doc['doctor_id']) === $target) {
                    return $doc;
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public function getAvailableSlots(string $doctorId, string $dateStr, string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize($branch);
        $doc = $this->getDoctorById($doctorId, $b, true);
        if ($doc === null) {
            return ['available_on_day' => false, 'reason' => 'Doctor not found at the selected campus.', 'slots' => []];
        }

        $today = BranchHelper::todayIsoIst();
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr) || $dateStr < $today) {
            return [
                'available_on_day' => false,
                'reason' => 'Please select today or an upcoming date.',
                'slots' => [],
            ];
        }

        $tz = new \DateTimeZone('Asia/Kolkata');
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $dateStr, $tz);
        if ($dt === false) {
            return [
                'available_on_day' => false,
                'reason' => 'Please select today or an upcoming date.',
                'slots' => [],
            ];
        }

        $dayShort = $dt->format('D');
        $availDays = preg_replace('/\s+/', '', (string) $doc['available_days']) ?? '';
        if ($availDays !== '' && !str_contains(strtolower($availDays), strtolower($dayShort))) {
            return [
                'available_on_day' => false,
                'reason' => "{$doc['full_name']} conducts OPD on {$doc['available_days']}. Please pick one of those days.",
                'slots' => [],
            ];
        }

        $bookedTimes = [];
        $bookedRows = ConnectionManager::fetchAll(
            "SELECT appointment_time FROM appointments
             WHERE doctor_id = ? AND appointment_date = ?
               AND (appointment_status IS NULL OR appointment_status NOT IN ('Cancelled', '2'))",
            [$doc['doctor_id'], $dateStr],
            $b
        );
        if (is_array($bookedRows)) {
            foreach ($bookedRows as $br) {
                if (!empty($br['appointment_time'])) {
                    $bookedTimes[substr((string) $br['appointment_time'], 0, 5)] = true;
                }
            }
        }

        foreach (ContinuityStore::readList("appointments_{$b}") as $demo) {
            if (
                ($demo['doctor_id'] ?? '') === $doc['doctor_id'] &&
                ($demo['appointment_date'] ?? '') === $dateStr &&
                ($demo['status'] ?? 'Scheduled') !== 'Cancelled'
            ) {
                $bookedTimes[substr((string) ($demo['appointment_time'] ?? ''), 0, 5)] = true;
            }
        }

        $startMin = $this->parseMinutes((string) $doc['in_time_raw'], 9 * 60 + 30);
        $endMin = $this->parseMinutes((string) $doc['out_time_raw'], 17 * 60 + 30);
        if ($endMin <= $startMin) {
            $startMin = 9 * 60 + 30;
            $endMin = 17 * 60 + 30;
        }

        $nowIst = BranchHelper::nowIst();
        $nowMinutesBuffer = ((int) $nowIst->format('G') * 60) + (int) $nowIst->format('i') + 15;

        $slots = [];
        for ($mins = $startMin; $mins < $endMin; $mins += 30) {
            $hh = str_pad((string) intdiv($mins, 60), 2, '0', STR_PAD_LEFT);
            $mm = str_pad((string) ($mins % 60), 2, '0', STR_PAD_LEFT);
            $hhmm = "{$hh}:{$mm}";
            if ($hhmm === '13:30') {
                continue;
            }

            $isPast = $dateStr === $today && $mins < $nowMinutesBuffer;
            $isBooked = isset($bookedTimes[$hhmm]);

            $slots[] = [
                'time_24' => "{$hhmm}:00",
                'time_label' => BranchHelper::formatTime12("{$hhmm}:00"),
                'available' => !$isPast && !$isBooked,
                'state' => $isBooked ? 'booked' : ($isPast ? 'passed' : 'open'),
            ];
        }

        return [
            'available_on_day' => true,
            'doctor' => $doc,
            'date' => $dateStr,
            'day_name' => $dt->format('l, d M Y'),
            'slots' => $slots,
        ];
    }

    /**
     * @param array<string, mixed> $r
     * @return array<string, mixed>
     */
    private function formatPublicDoctor(array $r, string $branch, string $source): array
    {
        $name = trim((string) ($r['full_name'] ?? 'Consultant Specialist'));
        if (!preg_match('/^dr\b/i', $name)) {
            $name = 'Dr. ' . $name;
        }

        $spec = trim((string) ($r['specialization'] ?? 'General Medicine'));
        $photoUrl = null;
        if (!empty($r['photo'])) {
            $rawPhoto = trim((string) $r['photo']);
            if (preg_match('#^https?://#i', $rawPhoto)) {
                $photoUrl = $rawPhoto;
            } else {
                $cleanRel = ltrim(str_replace('\\', '/', $rawPhoto), '/');
                $base = basename($cleanRel);
                $candidates = [
                    $cleanRel,
                    "assets/Doctors/doctors_image/{$base}",
                    "uploads/{$base}",
                ];
                foreach ($candidates as $cand) {
                    $fullPath = HMS_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cand);
                    if (is_file($fullPath)) {
                        $photoUrl = '/hms-assets/' . $cand;
                        break;
                    }
                }
            }
        }

        $stripped = trim((string) preg_replace('/^Dr\.?\s*/i', '', $name));
        $words = preg_split('/\s+/', $stripped, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $firstChar = isset($words[0][0]) ? $words[0][0] : 'G';
        $secondChar = isset($words[1][0]) ? $words[1][0] : 'M';
        $initials = strtoupper($firstChar . $secondChar);

        $inRaw = (string) ($r['in_time'] ?? '09:30:00');
        $outRaw = (string) ($r['out_time'] ?? '17:30:00');
        $inTime = BranchHelper::formatTime12($inRaw, '09:30 AM');
        $outTime = BranchHelper::formatTime12($outRaw, '05:30 PM');

        return [
            'doctor_id' => (string) ($r['doctor_id'] ?? 'DOC-1001'),
            'full_name' => $name,
            'initials' => $initials,
            'qualification' => (string) ($r['qualification'] ?? 'MBBS, MD / MS'),
            'specialization' => $spec,
            'sub_specialization' => (string) ($r['sub_specialization'] ?? ''),
            'specialty_slug' => BranchHelper::matchSpecialtySlug($spec),
            'designation' => (string) ($r['designation'] ?? "Consultant — {$spec}"),
            'experience_years' => (int) ($r['experience_years'] ?? 12) ?: 12,
            'consultation_fee' => (float) ($r['consultation_fee'] ?? 500) ?: 500.0,
            'room_number' => (string) ($r['room_number'] ?? 'OPD Wing'),
            'available_days' => (string) ($r['available_days'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat'),
            'in_time_raw' => $inRaw,
            'out_time_raw' => $outRaw,
            'timings_display' => "{$inTime} – {$outTime}",
            'availability' => (string) ($r['availability'] ?? 'Available'),
            'emergency_available' => (string) ($r['emergency_available'] ?? 'Yes'),
            'medical_council' => (string) ($r['medical_council'] ?? 'Karnataka Medical Council (KMC)'),
            'registration_number' => (string) ($r['registration_number'] ?? ''),
            'photo_url' => $photoUrl,
            'branch' => $branch,
            'source' => $source,
        ];
    }

    private function parseMinutes(string $raw, int $defaultMinutes): int
    {
        if (preg_match('/^(\d{1,2}):(\d{2})/', $raw, $m)) {
            return ((int) $m[1] * 60) + (int) $m[2];
        }
        return $defaultMinutes;
    }
}

