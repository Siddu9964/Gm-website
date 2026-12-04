<?php

declare(strict_types=1);

namespace GM\Services\CatalogService;

use GM\Framework\Database\ConnectionManager;
use GM\Shared\Data\HospitalCatalogData;
use GM\Shared\Helpers\BranchHelper;

/**
 * Repository for institutional metadata, dual-campus info, specialties, facilities, and protocols.
 */
final class CatalogRepository
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDepartments(string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize($branch);
        $specialties = HospitalCatalogData::specialties();

        $liveRows = ConnectionManager::fetchAll(
            "SELECT department_id, department_name, department_type, description, floor_number, building_name, contact_number, status
             FROM departments
             WHERE status IS NULL OR status = '' OR status = 'Active'
             ORDER BY sl_no ASC",
            [],
            $b
        );

        if (is_array($liveRows) && $liveRows !== []) {
            foreach ($specialties as &$spec) {
                foreach ($liveRows as $row) {
                    if (BranchHelper::matchSpecialtySlug((string) ($row['department_name'] ?? '')) === $spec['slug']) {
                        $spec['hms_department_id'] = $row['department_id'];
                        if (!empty($row['floor_number'])) {
                            $building = !empty($row['building_name']) ? (' · ' . $row['building_name']) : '';
                            $spec['floor'] = 'Floor ' . $row['floor_number'] . $building;
                        }
                        if (!empty($row['contact_number'])) {
                            $spec['contact_number'] = $row['contact_number'];
                        }
                        break;
                    }
                }
            }
            unset($spec);
        }

        return $specialties;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSpecialtyBySlug(string $slug, string $branch = 'nagarabhavi'): ?array
    {
        $target = strtolower(trim($slug));
        foreach ($this->getDepartments($branch) as $spec) {
            if (($spec['slug'] ?? '') === $target) {
                return $spec;
            }
        }
        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public function getCatalogBundle(string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize($branch);
        return [
            'hospital' => HospitalCatalogData::hospital(),
            'branches' => HospitalCatalogData::branches(),
            'centre_of_excellence' => HospitalCatalogData::centreOfExcellence(),
            'golden_hour_protocols' => HospitalCatalogData::goldenHourProtocols(),
            'admission_prep_guides' => HospitalCatalogData::admissionPrepGuides(),
            'specialties' => $this->getDepartments($b),
            'symptom_navigator' => HospitalCatalogData::symptomNavigator(),
            'facilities' => HospitalCatalogData::facilities(),
            'tpa_partners' => HospitalCatalogData::tpaPartners(),
            'testimonials' => HospitalCatalogData::testimonials(),
            'faqs' => HospitalCatalogData::faqs(),
            'clinical_standards' => HospitalCatalogData::clinicalStandards(),
            'clinical_technologies' => HospitalCatalogData::clinicalTechnologies(),
            'health_packages' => HospitalCatalogData::healthPackages(),
            'gallery' => HospitalCatalogData::galleryItems(),
            'gallery_videos' => HospitalCatalogData::galleryVideos(),
        ];
    }
}

