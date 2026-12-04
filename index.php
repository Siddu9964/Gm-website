<?php

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'Autoloader.php';

use GM\Framework\Gateway\ApiGateway;
use GM\Framework\Http\Request;
use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;

// Resolve active branch & language from query param, cookie, or default
$branch = BranchHelper::normalize(
    (string) ($_GET['branch'] ?? $_COOKIE['gm_branch'] ?? 'nagarabhavi')
);
$lang = Translator::normalize(
    (string) ($_GET['lang'] ?? $_COOKIE['gm_lang'] ?? 'en')
);

// Compute route path relative to installation base path (supports both "/" and "/gm_website")
$rawUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$parsedPath = (string) (parse_url($rawUri, PHP_URL_PATH) ?: '/');
$basePath = ViewHelper::basePath();
if ($basePath !== '' && str_starts_with($parsedPath, $basePath)) {
    $parsedPath = substr($parsedPath, strlen($basePath)) ?: '/';
}
$routePath = '/' . trim($parsedPath, '/');
if ($routePath === '//') {
    $routePath = '/';
}

// Fetch SSR bootstrap payload via API Gateway boundary
$gateway = new ApiGateway();
$bootstrapRes = $gateway->handle(new Request('GET', '/bootstrap', ['branch' => $branch]));
$bootstrap = $bootstrapRes->decodeJson() ?? [];

$pageView = 'not_found';
$pageTitle = 'GM Hospitals — Multi-Specialty Healthcare in Nagarabhavi & Basaveshwaranagar, Bengaluru';
$pageScript = null;
$pageData = [];
$httpStatus = 200;

if ($routePath === '/') {
    $pageView = 'home';
    $pageScript = 'assets/js/pages/home.js';
} elseif ($routePath === '/about') {
    $pageView = 'about';
    $pageTitle = 'About GM Hospitals — Legacy Since 1958 | GM Healthcare Bengaluru';
} elseif ($routePath === '/departments') {
    $pageView = 'departments';
    $pageTitle = 'Departments & Clinical Specialties | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/departments.js';
} elseif (preg_match('#^/departments/([^/]+)$#', $routePath, $m)) {
    $slug = rawurldecode($m[1]);
    $detailRes = $gateway->handle(new Request('GET', '/departments/' . rawurlencode($slug), ['branch' => $branch]));
    $detail = $detailRes->decodeJson();
    if ($detailRes->isSuccess() && !empty($detail['success']) && !empty($detail['data'])) {
        $pageView = 'department_detail';
        $pageData = $detail;
        $pageTitle = ($detail['data']['name'] ?? 'Department') . ' | GM Hospitals Bengaluru';
        $pageScript = 'assets/js/pages/department-detail.js';
    } else {
        $httpStatus = 404;
    }
} elseif ($routePath === '/doctors') {
    $pageView = 'doctors';
    $pageTitle = 'Doctors & Specialist Consultants | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/doctors.js';
} elseif (preg_match('#^/doctors/([^/]+)$#', $routePath, $m)) {
    $doctorId = rawurldecode($m[1]);
    $docRes = $gateway->handle(new Request('GET', '/doctors/' . rawurlencode($doctorId), ['branch' => $branch]));
    $docDetail = $docRes->decodeJson();
    if ($docRes->isSuccess() && !empty($docDetail['success']) && !empty($docDetail['data'])) {
        $pageView = 'doctor_profile';
        $pageData = $docDetail;
        $pageTitle = ($docDetail['data']['full_name'] ?? 'Doctor Profile') . ' | GM Hospitals Bengaluru';
        $pageScript = 'assets/js/pages/doctor-profile.js';
    } else {
        $httpStatus = 404;
    }
} elseif ($routePath === '/facilities') {
    $pageView = 'facilities';
    $pageTitle = '24*7 Hospital Facilities & Live Bed Status | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/facilities.js';
} elseif ($routePath === '/gallery') {
    $pageView = 'gallery';
    $pageTitle = 'Hospital Photo & Video Gallery | GM Hospitals Bengaluru';
} elseif ($routePath === '/services') {
    $pageView = 'services';
    $pageTitle = 'Medical Services & 24*7 Diagnostics Catalog | GM Hospitals Bengaluru';
    $diagRes = $gateway->handle(new Request('GET', '/diagnostics', ['branch' => $branch]));
    $pageData['diagnostics'] = $diagRes->decodeJson()['data'] ?? [];
    $pageScript = 'assets/js/pages/services.js';
} elseif ($routePath === '/patient-resources') {
    $pageView = 'patient_resources';
    $pageTitle = 'Patient Guide & Live OPD Token Tracker | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/patient-resources.js';
} elseif ($routePath === '/book-appointment') {
    $pageView = 'book_appointment';
    $pageTitle = 'Book OPD Appointment | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/book-appointment.js';
} elseif ($routePath === '/contact') {
    $pageView = 'contact';
    $pageTitle = 'Contact & Hospital Campuses | GM Hospitals Bengaluru';
    $pageScript = 'assets/js/pages/contact.js';
} else {
    $httpStatus = 404;
}

if ($httpStatus !== 200) {
    http_response_code($httpStatus);
    $pageTitle = 'Page Not Found | GM Hospitals';
}

// Render inner page view into $content
ob_start();
$viewFile = __DIR__ . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $pageView . '.php';
require $viewFile;
$pageContent = (string) ob_get_clean();

// Render full shell layout
require __DIR__ . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'main.php';
