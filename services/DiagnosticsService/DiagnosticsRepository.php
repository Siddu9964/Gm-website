<?php

declare(strict_types=1);

namespace GM\Services\DiagnosticsService;

use GM\Framework\Database\ConnectionManager;
use GM\Shared\Data\HospitalCatalogData;
use GM\Shared\Helpers\BranchHelper;

/**
 * Repository for 24*7 Pathology Lab, Radiology Imaging catalog, and Ward/ICU Bed Telemetry.
 */
final class DiagnosticsRepository
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDiagnostics(
        string $branch = 'nagarabhavi',
        string $category = 'ALL',
        string $search = ''
    ): array {
        $b = BranchHelper::normalize($branch);
        $cat = strtoupper(trim($category ?: 'ALL'));
        $results = [];

        if (($cat === 'ALL' || $cat === 'LAB') && ConnectionManager::tableExists('lab_services', $b)) {
            $labRows = ConnectionManager::fetchAll('SELECT * FROM lab_services LIMIT 60', [], $b);
            if (is_array($labRows)) {
                foreach ($labRows as $lr) {
                    $name = trim((string) ($lr['test_name'] ?? $lr['service_name'] ?? ''));
                    if ($name === '') {
                        continue;
                    }
                    $results[] = [
                        'service_id' => (string) ($lr['service_id'] ?? 'LAB'),
                        'category' => 'LAB',
                        'name' => $name,
                        'sample' => (string) ($lr['sample_type'] ?? 'Blood / Serum'),
                        'prep' => (string) ($lr['collection_instructions'] ?? 'Standard clinical sample'),
                        'tat' => !empty($lr['tat_hours']) ? ($lr['tat_hours'] . ' Hours') : 'Same Day',
                        'price' => (float) ($lr['price'] ?? $lr['rate'] ?? $lr['amount'] ?? 0),
                    ];
                }
            }
        }

        if (($cat === 'ALL' || $cat === 'RADIOLOGY') && ConnectionManager::tableExists('radiology_services', $b)) {
            $radRows = ConnectionManager::fetchAll('SELECT * FROM radiology_services LIMIT 60', [], $b);
            if (is_array($radRows)) {
                foreach ($radRows as $rr) {
                    $name = trim((string) ($rr['billing_name'] ?? $rr['service_name'] ?? ''));
                    if ($name === '') {
                        continue;
                    }
                    $results[] = [
                        'service_id' => (string) ($rr['service_id'] ?? 'RDS'),
                        'category' => 'RADIOLOGY',
                        'name' => $name,
                        'sample' => (string) ($rr['modality_name'] ?? 'Radiology Imaging'),
                        'prep' => 'Report at Ground Floor Radiology Desk',
                        'tat' => '1–2 Hours',
                        'price' => (float) ($rr['price'] ?? $rr['rate'] ?? $rr['amount'] ?? 0),
                    ];
                }
            }
        }

        if ($results === []) {
            $results = HospitalCatalogData::fallbackDiagnostics();
        }

        $q = strtolower(trim($search));
        return array_values(array_filter($results, static function (array $item) use ($cat, $q): bool {
            if ($cat !== '' && $cat !== 'ALL' && ($item['category'] ?? '') !== $cat) {
                return false;
            }
            if ($q !== '') {
                $hay = strtolower(($item['name'] ?? '') . ' ' . ($item['service_id'] ?? '') . ' ' . ($item['sample'] ?? ''));
                if (!str_contains($hay, $q)) {
                    return false;
                }
            }
            return true;
        }));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getBedSummary(string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize($branch);

        if (ConnectionManager::tableExists('hospital_beds', $b)) {
            $rows = ConnectionManager::fetchAll(
                "SELECT
                   COALESCE(NULLIF(TRIM(room_type), ''), 'General Ward') AS room_type,
                   COUNT(*) AS total,
                   SUM(CASE WHEN (status = 'Available' OR status IS NULL OR status = '') AND (patient_id IS NULL OR patient_id = '') THEN 1 ELSE 0 END) AS available
                 FROM hospital_beds
                 GROUP BY COALESCE(NULLIF(TRIM(room_type), ''), 'General Ward')",
                [],
                $b
            );

            if (is_array($rows) && $rows !== []) {
                $featureMap = [
                    'general' => 'Ventilated bays, central oxygen pipeline, nurse call bell & hygienic washrooms',
                    'semi' => 'Twin-sharing privacy partition, attendant couch, climate control & dietary service',
                    'private' => 'Dedicated single executive room, attached washroom, attendant sofa-bed & TV',
                    'icu' => '1:1 critical care nursing, multipara telemetry, ventilator & HEPA isolation support',
                ];

                return array_map(static function (array $r) use ($featureMap): array {
                    $rt = (string) $r['room_type'];
                    $low = strtolower($rt);
                    $features = $featureMap['general'];
                    foreach ($featureMap as $key => $desc) {
                        if (str_contains($low, $key)) {
                            $features = $desc;
                            break;
                        }
                    }

                    return [
                        'room_type' => $rt,
                        'total' => (int) ($r['total'] ?? 0),
                        'available' => max(0, (int) ($r['available'] ?? 0)),
                        'features' => $features,
                    ];
                }, $rows);
            }
        }

        return HospitalCatalogData::fallbackBeds();
    }
}

