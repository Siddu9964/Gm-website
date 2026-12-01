<?php

declare(strict_types=1);

use GM\Framework\Database\EnvLoader;

return [
    // Transport mode: 'in_process' (zero-config for XAMPP Apache) or 'http' (multi-process PHP services via cURL)
    'transport' => EnvLoader::get('GM_SERVICE_TRANSPORT', 'in_process'),

    'gateway' => [
        'host' => EnvLoader::get('GATEWAY_HOST', '127.0.0.1'),
        'port' => (int) EnvLoader::get('GATEWAY_PORT', '8000'),
        'timeout_ms' => 5000,
    ],

    'services' => [
        'catalog-service' => [
            'name' => 'catalog-service',
            'description' => 'Hospital Metadata, Dual-Campus Profiles, 16 Clinical Specialties & Content Catalog',
            'url' => EnvLoader::get('CATALOG_SERVICE_URL', 'http://127.0.0.1:8001'),
            'kernel' => \GM\Services\CatalogService\Kernel::class,
        ],
        'doctor-service' => [
            'name' => 'doctor-service',
            'description' => 'Specialist Consultant Roster, Live Availability & Real-Time OPD Slot Engine',
            'url' => EnvLoader::get('DOCTOR_SERVICE_URL', 'http://127.0.0.1:8002'),
            'kernel' => \GM\Services\DoctorService\Kernel::class,
        ],
        'appointment-service' => [
            'name' => 'appointment-service',
            'description' => 'Patient Family Identity Lookup, OPD Appointment Booking & Queue Token Tracker',
            'url' => EnvLoader::get('APPOINTMENT_SERVICE_URL', 'http://127.0.0.1:8003'),
            'kernel' => \GM\Services\AppointmentService\Kernel::class,
        ],
        'diagnostics-service' => [
            'name' => 'diagnostics-service',
            'description' => '24*7 Pathology Lab, Radiology Catalog & Ward/ICU Bed Availability Telemetry',
            'url' => EnvLoader::get('DIAGNOSTICS_SERVICE_URL', 'http://127.0.0.1:8004'),
            'kernel' => \GM\Services\DiagnosticsService\Kernel::class,
        ],
        'inquiry-service' => [
            'name' => 'inquiry-service',
            'description' => 'Patient Relations Desk Callback & Inquiry Persistence',
            'url' => EnvLoader::get('INQUIRY_SERVICE_URL', 'http://127.0.0.1:8005'),
            'kernel' => \GM\Services\InquiryService\Kernel::class,
        ],
    ],
];
