<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

/** @var array<string, mixed> $pageData */
/** @var array<string, mixed> $bootstrap */

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);

$diagnostics = $pageData['diagnostics'] ?? [];
$healthPackages = $bootstrap['health_packages'] ?? [];

$serviceStreams = [
    [
        'icon' => 'stethoscope',
        'title' => 'Token-Managed Outpatient (OPD)',
        'desc' => 'Structured specialist consultations with pre-consultation vitals, clinical charting, and zero-error e-prescriptions.',
    ],
    [
        'icon' => 'bed',
        'title' => 'Inpatient & Critical Care (IPD)',
        'desc' => 'Seamless admission across General, Semi-Private, Deluxe, and ICU suites with 24*7 nursing MAR charts and cashless TPA billing.',
    ],
    [
        'icon' => 'scissors',
        'title' => 'Day-Care & Minimal Access Surgery',
        'desc' => 'Laparoscopic gallbladder, hernia, appendix, laser stone (RIRS/URSL), and arthroscopic procedures enabling rapid same- or next-day discharge.',
    ],
    [
        'icon' => 'baby',
        'title' => 'Maternity, Birthing & NICU',
        'desc' => 'Antenatal ultrasound, painless epidural delivery, high-risk obstetrics, neonatal phototherapy/NICU, and childhood immunizations.',
    ],
    [
        'icon' => 'activity',
        'title' => 'Hemodialysis & Renal Care',
        'desc' => 'RO-purified maintenance hemodialysis and bedside ICU SLED dialysis supervised by senior nephrologists and dialysis technologists.',
    ],
    [
        'icon' => 'heart-handshake',
        'title' => 'Physiotherapy, Dental & Dietetics',
        'desc' => 'Post-joint-replacement gait training, stroke neuro-rehab, maxillofacial dental surgery, and individualized therapeutic dietetics.',
    ],
];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Medical Services &amp; Diagnostics</span>
    </nav>
    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow">Comprehensive Care Continuum</span>
        <h1 class="display-xl" style="margin-top: 0.9rem;">
          Diagnostic, medical &amp; surgical clinical services.
        </h1>
      </div>
      <div style="display: flex; flex-direction: column; gap: 1rem; align-items: flex-start;">
        <p class="lead-text">
          Transparent pricing, automated 24*7 laboratory testing, spiral CT &amp; ultrasound
          imaging, and multidisciplinary inpatient &amp; day-care treatments.
        </p>
        <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
          <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-primary btn-sm">
            Book OPD Consultation
          </a>
          <a href="#diagnostics-explorer" class="btn btn-outline btn-sm">
            Diagnostic Tariff Directory
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="grid-3">
      <?php foreach ($serviceStreams as $idx => $st): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= ($idx % 3) * 0.06 ?>s;">
          <div class="gm-spotlight-card gm-card gm-card-interactive" style="width: 100%;">
            <div class="gm-icon-box" style="margin-bottom: 1rem;">
              <?= SvgIcon::render($st['icon'], 22) ?>
            </div>
            <h2 class="heading-md" style="margin-bottom: 0.5rem;"><?= $e($st['title']) ?></h2>
            <p class="muted-text"><?= $e($st['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 0;" id="diagnostics-explorer">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">24*7 Pathology &amp; Radiology Catalog</span>
        <h2 class="display-lg">Diagnostic Test &amp; Scan Directory</h2>
        <p class="lead-text">
          Check preparation guidelines, sample type, turnaround times, and standard tariffs
          before visiting.
        </p>
      </div>
    </div>

    <div
      class="gm-reveal gm-reveal-up gm-card"
      style="padding: 1.15rem 1.35rem; margin-bottom: 1.5rem; flex-direction: row; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;"
    >
      <div class="gm-filter-bar" id="diag-cat-filters">
        <button type="button" class="gm-chip is-active" data-diag-cat="ALL" id="diag-all-btn">
          All Diagnostics (<?= count($diagnostics) ?>)
        </button>
        <button type="button" class="gm-chip" data-diag-cat="LAB">
          Pathology Laboratory
        </button>
        <button type="button" class="gm-chip" data-diag-cat="RADIOLOGY">
          Radiology &amp; CT / USG / Echo
        </button>
      </div>
      <div class="gm-toolbar-search">
        <input
          type="search"
          id="diag-search-input"
          class="gm-input"
          placeholder="Search CBC, HbA1c, CT Brain, Echo…"
        />
      </div>
    </div>

    <div class="gm-reveal gm-reveal-up gm-table-wrap gm-table-wrap-cards" style="transition-delay: 0.08s;">
      <table class="gm-table gm-table-responsive tabular-nums">
        <thead>
          <tr>
            <th>Code</th>
            <th>Test / Procedure Name</th>
            <th>Department</th>
            <th>Sample / Modality</th>
            <th>Patient Preparation</th>
            <th>Turnaround</th>
            <th>Tariff</th>
          </tr>
        </thead>
        <tbody id="diag-table-body">
          <?php foreach ($diagnostics as $dg): ?>
            <?php $price = (float) ($dg['price'] ?? 0); ?>
            <tr>
              <td data-label="Code"><strong class="mono-code"><?= $e($dg['service_id']) ?></strong></td>
              <td data-label="Test / Procedure" style="font-weight: 700; color: var(--c-black);"><?= $e($dg['name']) ?></td>
              <td data-label="Department">
                <span class="gm-badge <?= ($dg['category'] ?? '') === 'RADIOLOGY' ? 'gm-badge-solid' : 'gm-badge-tonal' ?>">
                  <?= $e($dg['category']) ?>
                </span>
              </td>
              <td data-label="Sample / Modality"><?= $e($dg['sample']) ?></td>
              <td data-label="Preparation"><?= $e($dg['prep']) ?></td>
              <td data-label="Turnaround"><?= $e($dg['tat']) ?></td>
              <td data-label="Tariff"><strong><?= $price > 0 ? ('₹' . (int) round($price)) : 'At Desk' ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php if ($healthPackages !== []): ?>
  <section class="gm-section" style="padding-top: 0;" id="health-packages">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow">Preventive &amp; Executive Diagnostics</span>
          <h2 class="display-lg">Preventive Health Checkup Packages</h2>
          <p class="lead-text">
            Comprehensive pathology, cardiac, and imaging screening bundles with physician
            consultation and same-day verified LIS reporting.
          </p>
        </div>
      </div>

      <div class="packages-grid">
        <?php foreach ($healthPackages as $idx => $pkg): ?>
          <article class="gm-reveal gm-reveal-up gm-spotlight-card gm-card package-card" style="transition-delay: <?= $idx * 0.06 ?>s;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <span class="tech-code-tag"><?= $e($pkg['code']) ?></span>
                <span class="gm-badge gm-badge-tonal"><?= $e($pkg['badge']) ?></span>
              </div>
              <h3 class="heading-md" style="margin-bottom: 0.75rem;"><?= $e($pkg['title']) ?></h3>
              <div class="package-price-row tabular-nums">
                <span class="package-price-now">₹<?= number_format((int) $pkg['price_now']) ?></span>
                <span class="package-price-was">₹<?= number_format((int) $pkg['price_was']) ?></span>
              </div>
              <ul class="check-list" style="margin-top: 0.9rem;">
                <?php foreach ((array) ($pkg['includes'] ?? []) as $inc): ?>
                  <li style="font-size: 0.84rem;"><?= $e($inc) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <a
              href="<?= $e($url('/book-appointment')) ?>?reason=<?= $e(rawurlencode((string) $pkg['title'])) ?>"
              class="btn btn-primary btn-sm"
              style="width: 100%;"
            >
              <?= SvgIcon::render('calendar-plus', 15) ?>
              <span>Book Screening</span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<script>
  window.GM_INITIAL_DIAGNOSTICS = <?= ViewHelper::jsonForScript(['items' => $diagnostics]) ?>;
</script>

