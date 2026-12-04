<?php

declare(strict_types=1);

/**
 * Automated verification suite for the GM Hospitals PHP Microservices + HTML/JS/CSS architecture.
 * Tests PHP syntax, isolated service kernels, API Gateway orchestration, offline continuity storage,
 * and all 12 frontend SSR routes under both root "/" and Apache "/gm_website" base paths.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'Autoloader.php';

use GM\Framework\Gateway\ApiGateway;
use GM\Framework\Gateway\InProcessTransport;
use GM\Framework\Gateway\ServiceRegistry;
use GM\Framework\Http\Request;

$failures = 0;
$passes = 0;

function assert_true(bool $condition, string $label): void
{
    global $failures, $passes;
    if ($condition) {
        $passes++;
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        fwrite(STDERR, "[FAIL] {$label}\n");
    }
}

echo "=== 1. PHP Syntax Check Across All PHP Files ===\n";
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(GMW_ROOT));
$phpFiles = [];
foreach ($it as $file) {
    /** @var SplFileInfo $file */
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    if (str_contains($path, DIRECTORY_SEPARATOR . 'node_modules' . DIRECTORY_SEPARATOR)) {
        continue;
    }
    $phpFiles[] = $path;
}

$lintErrors = 0;
foreach ($phpFiles as $pf) {
    $cmd = 'php -l ' . escapeshellarg($pf) . ' 2>&1';
    exec($cmd, $out, $rc);
    if ($rc !== 0) {
        $lintErrors++;
        fwrite(STDERR, "Lint error in {$pf}: " . implode("\n", $out) . "\n");
    }
}
assert_true($lintErrors === 0, 'All ' . count($phpFiles) . ' PHP files pass syntax lint');

echo "\n=== 2. Isolated Microservice Kernels & API Gateway (In-Process Transport) ===\n";
$gateway = new ApiGateway(new InProcessTransport(ServiceRegistry::services()));

$healthRes = $gateway->handle(new Request('GET', '/health', ['verbose' => '1', 'branch' => 'nagarabhavi']));
$healthJson = $healthRes->decodeJson() ?? [];
assert_true($healthRes->statusCode() === 200 && !empty($healthJson['success']), 'GET /api/health returns 200 success');
assert_true(count($healthJson['services'] ?? []) === 5, 'All 5 microservices report healthy in /api/health?verbose=1');

$bootRes = $gateway->handle(new Request('GET', '/bootstrap', ['branch' => 'nagarabhavi']));
$bootJson = $bootRes->decodeJson() ?? [];
assert_true($bootRes->statusCode() === 200 && count($bootJson['specialties'] ?? []) === 16, 'GET /api/bootstrap returns 16 clinical specialties');
assert_true(count($bootJson['doctors'] ?? []) >= 6, 'GET /api/bootstrap returns Nagarabhavi doctors');
assert_true(count($bootJson['bed_summary'] ?? []) >= 4, 'GET /api/bootstrap returns bed summary');

$switchRes = $gateway->handle(new Request('POST', '/branch/switch', [], ['branch' => 'basaveshwaranagar']));
$switchJson = $switchRes->decodeJson() ?? [];
assert_true($switchRes->statusCode() === 200 && ($switchJson['branch'] ?? '') === 'basaveshwaranagar', 'POST /api/branch/switch switches to basaveshwaranagar');

$deptRes = $gateway->handle(new Request('GET', '/departments/cardiology'));
$deptJson = $deptRes->decodeJson() ?? [];
assert_true($deptRes->statusCode() === 200 && ($deptJson['data']['slug'] ?? '') === 'cardiology', 'GET /api/departments/cardiology succeeds');
assert_true(count($deptJson['doctors'] ?? []) >= 1, 'GET /api/departments/cardiology returns department doctors');

$dept404 = $gateway->handle(new Request('GET', '/departments/non-existent-dept'));
assert_true($dept404->statusCode() === 404, 'GET /api/departments/unknown returns 404');

$docRes = $gateway->handle(new Request('GET', '/doctors/DOC-1001'));
$docJson = $docRes->decodeJson() ?? [];
assert_true($docRes->statusCode() === 200 && ($docJson['data']['doctor_id'] ?? '') === 'DOC-1001', 'GET /api/doctors/DOC-1001 succeeds');
assert_true(is_array($docJson['slot_preview'] ?? null), 'GET /api/doctors/DOC-1001 includes slot_preview');

// Verify strict branch & specialty doctor isolation
$nagDocsRes = $gateway->handle(new Request('GET', '/doctors', ['branch' => 'nagarabhavi']));
$nagDocIds = array_column($nagDocsRes->decodeJson()['data'] ?? [], 'doctor_id');
assert_true(in_array('DOC-1002', $nagDocIds, true) && !in_array('DOC-1008', $nagDocIds, true), 'Nagarabhavi roster excludes Basaveshwaranagar-only doctors');

$basDocsRes = $gateway->handle(new Request('GET', '/doctors', ['branch' => 'basaveshwaranagar']));
$basDocIds = array_column($basDocsRes->decodeJson()['data'] ?? [], 'doctor_id');
assert_true(in_array('DOC-1008', $basDocIds, true) && !in_array('DOC-1002', $basDocIds, true) && !in_array('DOC-1006', $basDocIds, true), 'Basaveshwaranagar roster excludes Nagarabhavi-only doctors');

$nagCardioRes = $gateway->handle(new Request('GET', '/doctors', ['branch' => 'nagarabhavi', 'specialty' => 'cardiology']));
$nagCardioDocs = $nagCardioRes->decodeJson()['data'] ?? [];
assert_true(count($nagCardioDocs) >= 1 && ($nagCardioDocs[0]['specialty_slug'] ?? '') === 'cardiology', 'Branch + specialty filter returns matching Cardiology consultants');

$crossBranchSlots = $gateway->handle(new Request('GET', '/slots', ['doctor_id' => 'DOC-1002', 'branch' => 'basaveshwaranagar', 'date' => date('Y-m-d', strtotime('+2 days'))]));
assert_true(empty($crossBranchSlots->decodeJson()['data']['available_on_day']), 'Cross-branch slot lookup for Nagarabhavi-only doctor on Basaveshwaranagar is blocked');

$crossBranchBook = $gateway->handle(new Request('POST', '/appointments/book', [], [
    'branch' => 'basaveshwaranagar',
    'doctor_id' => 'DOC-1002',
    'appointment_date' => date('Y-m-d', strtotime('+2 days')),
    'appointment_time' => '10:00:00',
    'first_name' => 'Cross',
    'phone' => '9876543210',
]));
assert_true($crossBranchBook->statusCode() === 400, 'Cross-branch booking for Nagarabhavi-only doctor on Basaveshwaranagar is rejected');

$tomorrow = (new DateTimeImmutable('+1 day', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
// Pick Monday if tomorrow is Sunday so DOC-1001 has OPD slots
$dtCheck = new DateTimeImmutable($tomorrow, new DateTimeZone('Asia/Kolkata'));
if ($dtCheck->format('D') === 'Sun') {
    $tomorrow = $dtCheck->modify('+1 day')->format('Y-m-d');
}

$slotsRes = $gateway->handle(new Request('GET', '/slots', ['doctor_id' => 'DOC-1001', 'date' => $tomorrow]));
$slotsJson = $slotsRes->decodeJson() ?? [];
$availableSlot = null;
foreach ($slotsJson['data']['slots'] ?? [] as $sl) {
    if (!empty($sl['available'])) {
        $availableSlot = $sl['time_24'];
        break;
    }
}
assert_true($slotsRes->statusCode() === 200 && $availableSlot !== null, "GET /api/slots returns open slots for DOC-1001 on {$tomorrow}");

echo "\n=== 3. End-to-End Booking, Slot Guard, Family Lookup, Token Tracking & Inquiries ===\n";
$testPhone = '98' . str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);
$bookRes = $gateway->handle(new Request('POST', '/appointments/book', [], [
    'branch' => 'nagarabhavi',
    'doctor_id' => 'DOC-1001',
    'appointment_date' => $tomorrow,
    'appointment_time' => $availableSlot,
    'first_name' => 'Verification',
    'last_name' => 'Patient',
    'phone' => $testPhone,
    'age' => 35,
    'sex' => 'Male',
    'email' => 'verify@example.com',
    'reason' => 'Automated Checkup',
]));
$bookJson = $bookRes->decodeJson() ?? [];
assert_true($bookRes->statusCode() === 201 && !empty($bookJson['success']), 'POST /api/appointments/book books slot and returns 201');
$aptId = (string) ($bookJson['booking']['appointment_id'] ?? '');
assert_true(str_starts_with($aptId, 'APT-'), "Generated Appointment ID ({$aptId})");

// Verify booked slot is now blocked in DoctorService /slots
$slotsAfterRes = $gateway->handle(new Request('GET', '/slots', ['doctor_id' => 'DOC-1001', 'date' => $tomorrow]));
$slotsAfterJson = $slotsAfterRes->decodeJson() ?? [];
$slotStillOpen = true;
foreach ($slotsAfterJson['data']['slots'] ?? [] as $sl) {
    if (($sl['time_24'] ?? '') === $availableSlot) {
        $slotStillOpen = !empty($sl['available']);
        break;
    }
}
assert_true(!$slotStillOpen, 'Booked slot is immediately marked unavailable in DoctorService');

// Verify duplicate booking rejection
$dupRes = $gateway->handle(new Request('POST', '/appointments/book', [], [
    'branch' => 'nagarabhavi',
    'doctor_id' => 'DOC-1001',
    'appointment_date' => $tomorrow,
    'appointment_time' => $availableSlot,
    'first_name' => 'Another',
    'phone' => $testPhone,
]));
assert_true($dupRes->statusCode() === 400, 'Duplicate slot reservation is rejected with 400');

// Verify Family Lookup
$lookupRes = $gateway->handle(new Request('POST', '/patients/lookup-phone', [], [
    'phone' => $testPhone,
    'branch' => 'nagarabhavi',
]));
$lookupJson = $lookupRes->decodeJson() ?? [];
assert_true($lookupRes->statusCode() === 200 && !empty($lookupJson['found']), 'POST /api/patients/lookup-phone locates newly registered family member');

// Verify Live OPD Token Tracker
$tokRes = $gateway->handle(new Request('GET', '/opd-token', [
    'appointment_id' => $aptId,
    'phone_last4' => substr($testPhone, -4),
    'branch' => 'nagarabhavi',
]));
$tokJson = $tokRes->decodeJson() ?? [];
assert_true($tokRes->statusCode() === 200 && ($tokJson['data']['appointment_id'] ?? '') === $aptId, 'GET /api/opd-token verifies and returns live queue position');

// Verify Diagnostics & Inquiries
$diagRes = $gateway->handle(new Request('GET', '/diagnostics', ['category' => 'RADIOLOGY']));
$diagJson = $diagRes->decodeJson() ?? [];
assert_true($diagRes->statusCode() === 200 && count($diagJson['data'] ?? []) >= 5, 'GET /api/diagnostics?category=RADIOLOGY returns radiology entries');

$inqRes = $gateway->handle(new Request('POST', '/inquiries', [], [
    'name' => 'Test Inquiry User',
    'phone' => $testPhone,
    'email' => 'inq@example.com',
    'branch' => 'nagarabhavi',
    'topic' => 'OPD Consultation Callback',
    'message' => 'Testing inquiry persistence in microservices.',
]));
$inqJson = $inqRes->decodeJson() ?? [];
assert_true($inqRes->statusCode() === 201 && str_starts_with((string) ($inqJson['reference_id'] ?? ''), 'INQ-'), 'POST /api/inquiries persists inquiry and returns reference ID');

// Clean up test continuity records created during verification
$cleanBucket = static function (string $bucket) use ($testPhone): void {
    \GM\Shared\Storage\ContinuityStore::mutateList($bucket, static function (array $items) use ($testPhone): array {
        $kept = array_values(array_filter($items, static fn (array $item): bool => ($item['phone'] ?? '') !== $testPhone));
        return ['items' => $kept, 'result' => true];
    });
};
$cleanBucket('appointments_nagarabhavi');
$cleanBucket('patients_nagarabhavi');
$cleanBucket('inquiries_nagarabhavi');

echo "\n=== 4. Frontend SSR Pages & Asset Verification ===\n";
$routesToCheck = [
    '/' => ['Precision Medicine.', 200],
    '/about' => ['Transforming community healthcare in West Bengaluru.', 200],
    '/departments' => ['Multidisciplinary medical', 200],
    '/departments/cardiology' => ['Cardiology &amp; Cardiac Care', 200],
    '/doctors' => ['Consult with experienced medical', 200],
    '/doctors/DOC-1001' => ['Dr. Gajendra K.', 200],
    '/facilities' => ['Inpatient Wards, Suites &amp; ICU Availability', 200],
    '/gallery' => ['Hospital photo &amp; video gallery.', 200],
    '/services' => ['Diagnostic Test &amp; Scan Directory', 200],
    '/patient-resources' => ['Track Your OPD Token Online', 200],
    '/book-appointment' => ['Schedule your specialist consultation.', 200],
    '/contact' => ['Reach GM Hospitals anytime, day or night.', 200],
    '/this-route-does-not-exist' => ['404 · Route Not Found', 404],
];

foreach ($routesToCheck as $rPath => [$needle, $expectedStatus]) {
    $runner = '<?php ' .
        '$_SERVER["REQUEST_METHOD"]="GET";' .
        '$_SERVER["REQUEST_URI"]=' . var_export($rPath, true) . ';' .
        '$_SERVER["DOCUMENT_ROOT"]=' . var_export(GMW_ROOT, true) . ';' .
        '$_SERVER["SCRIPT_NAME"]="/index.php";' .
        'require ' . var_export(GMW_ROOT . DIRECTORY_SEPARATOR . 'index.php', true) . ';';
    $tmp = tempnam(sys_get_temp_dir(), 'gm_route_');
    file_put_contents($tmp, $runner);
    $output = shell_exec('php ' . escapeshellarg($tmp));
    @unlink($tmp);
    assert_true(is_string($output) && str_contains($output, $needle), "SSR route {$rPath} renders expected content");
}

// Also test XAMPP /gm_website base path prefix handling
$apacheRunner = '<?php ' .
    '$_SERVER["REQUEST_METHOD"]="GET";' .
    '$_SERVER["REQUEST_URI"]="/gm_website/doctors";' .
    '$_SERVER["DOCUMENT_ROOT"]="D:/xampp/htdocs";' .
    '$_SERVER["SCRIPT_NAME"]="/gm_website/index.php";' .
    'require ' . var_export(GMW_ROOT . DIRECTORY_SEPARATOR . 'index.php', true) . ';';
$tmpApache = tempnam(sys_get_temp_dir(), 'gm_apache_');
file_put_contents($tmpApache, $apacheRunner);
$apacheOut = shell_exec('php ' . escapeshellarg($tmpApache));
@unlink($tmpApache);
assert_true(
    is_string($apacheOut) && str_contains($apacheOut, '/gm_website/assets/css/tokens.css') && str_contains($apacheOut, '"/gm_website/api"'),
    'XAMPP /gm_website base path auto-detection prefixes CSS/JS/API URLs properly'
);

// Verify Kannada (kn) SSR rendering via ?lang=kn
$knRunner = '<?php ' .
    '$_SERVER["REQUEST_METHOD"]="GET";' .
    '$_SERVER["REQUEST_URI"]="/?lang=kn";' .
    '$_GET["lang"]="kn";' .
    '$_SERVER["DOCUMENT_ROOT"]=' . var_export(GMW_ROOT, true) . ';' .
    '$_SERVER["SCRIPT_NAME"]="/index.php";' .
    'require ' . var_export(GMW_ROOT . DIRECTORY_SEPARATOR . 'index.php', true) . ';';
$tmpKn = tempnam(sys_get_temp_dir(), 'gm_kn_');
file_put_contents($tmpKn, $knRunner);
$knOut = shell_exec('php ' . escapeshellarg($tmpKn));
@unlink($tmpKn);
assert_true(
    is_string($knOut) && str_contains($knOut, '<html lang="kn">') && str_contains($knOut, 'ನಿಖರ ವೈದ್ಯಕೀಯ ಚಿಕಿತ್ಸೆ.'),
    'Kannada (?lang=kn) SSR renders localized headings and lang="kn"'
);

echo "\nSummary: {$passes} passed, {$failures} failed.\n";
exit($failures > 0 ? 1 : 0);

