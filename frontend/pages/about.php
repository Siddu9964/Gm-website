<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$hospital = $bootstrap['hospital'] ?? [
    'motto' => 'Quality is never an accident. It is the result of planning, teamwork, and a commitment to excellence.',
    'group_founded' => '1958',
    'founder' => 'Late Sri G. Mallikarjunappa (Former Member of Parliament)',
    'leadership' => [],
];
$branches = $bootstrap['branches'] ?? [];

$pillars = [
    [
        'icon' => 'eye',
        'title' => 'Our Vision',
        'body' => 'To transform the patient and family healthcare experience in Bengaluru through innovative, collaborative, and accessible medical approaches that set enduring benchmarks in clinical outcomes.',
    ],
    [
        'icon' => 'compass',
        'title' => 'Our Mission',
        'body' => 'To bridge community healthcare gaps by uniting advanced surgical & diagnostic technology with standardized clinical ethics, patient privacy, and transparent pricing.',
    ],
    [
        'icon' => 'landmark',
        'title' => 'GM Group Heritage',
        'body' => 'Rooted in the GM Group founded in ' . ($hospital['group_founded'] ?? '1958') . ' by ' . ($hospital['founder'] ?? 'Late Sri G. Mallikarjunappa') . ', carrying forward six decades of public trust across education, infrastructure, and healthcare.',
    ],
];

$safetyProtocols = [
    [
        'icon' => 'shield-check',
        'title' => 'WHO Surgical Checklists',
        'desc' => 'Mandatory pre-op, sign-in, time-out, and PACU recovery verification for every surgery.',
    ],
    [
        'icon' => 'wind',
        'title' => 'HEPA Laminar Sterility',
        'desc' => 'Positive-pressure laminar-flow surgical suites and dedicated ICU isolation bays to prevent cross-infection.',
    ],
    [
        'icon' => 'clipboard-check',
        'title' => 'Closed-Loop Medication',
        'desc' => 'Electronic Medication Administration Records (MAR) and FIFO batch-verified pharmacy dispensing.',
    ],
    [
        'icon' => 'recycle',
        'title' => 'BMW & Quality Compliance',
        'desc' => 'Strict biomedical waste tracking, post-surgery OT fumigation audits, and transparent billing.',
    ],
];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>About GM Hospitals</span>
    </nav>
    <div class="grid-2" style="align-items: center; gap: 2.5rem;">
      <div class="gm-reveal gm-reveal-up">
        <span class="eyebrow">A Unit of GM Group · Legacy Since 1958</span>
        <h1 class="display-xl" style="margin-top: 0.9rem;" data-i18n="about_title">
          <?= $e($t('about_title')) ?>
        </h1>
        <p class="lead-text" style="margin-top: 1.15rem;">
          GM Hospitals brings structured tertiary-grade clinical protocols, ethical medical
          practice, and evidence-based clinical care to families across Nagarabhavi, Basaveshwaranagar,
          and surrounding West Bengaluru neighborhoods.
        </p>
      </div>
      <div class="gm-reveal gm-reveal-scale" style="transition-delay: 0.1s;">
        <div class="gm-duotone-wrap" style="aspect-ratio: 16/10.5;">
          <img
            src="<?= $e($asset('assets/images/gm-interior.jpg')) ?>"
            alt="GM Hospitals Flagship Building"
            class="gm-duotone-img"
          />
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up gm-card section-emerald" style="padding: clamp(2rem,4vw,3.25rem); margin-bottom: 2.5rem; text-align: center;">
      <span class="eyebrow" style="margin-inline: auto;">Institutional Motto</span>
      <p class="display-md" style="margin-top: 1rem; max-width: 860px; margin-inline: auto; color: var(--c-linen);">
        “<?= $e($hospital['motto'] ?? '') ?>”
      </p>
    </div>

    <div class="grid-3">
      <?php foreach ($pillars as $idx => $item): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.08 ?>s;">
          <div class="gm-spotlight-card gm-card" style="width: 100%;">
            <div class="gm-icon-box" style="margin-bottom: 1.1rem;">
              <?= SvgIcon::render($item['icon'], 22) ?>
            </div>
            <h2 class="heading-md" style="margin-bottom: 0.6rem;"><?= $e($item['title']) ?></h2>
            <p class="muted-text" style="font-size: 0.95rem;"><?= $e($item['body']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="gm-container">
  <div class="gm-ecg-band" aria-hidden="true">
    <svg viewBox="0 0 1200 44" fill="none" preserveAspectRatio="none" class="gm-ecg-svg">
      <path d="M0 22 H420 L445 22 L462 8 L480 37 L498 4 L518 40 L534 16 L550 22 H1200" class="gm-ecg-track" />
      <path d="M0 22 H420 L445 22 L462 8 L480 37 L498 4 L518 40 L534 16 L550 22 H1200" class="gm-ecg-pulse" />
    </svg>
  </div>
</div>

<section class="gm-section" style="padding-top: 2.5rem;">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Governance &amp; Stewardship</span>
        <h2 class="display-lg">Guided by accountable clinical and institutional leadership.</h2>
      </div>
    </div>

    <div class="grid-2">
      <?php foreach ((array) ($hospital['leadership'] ?? []) as $idx => $leader): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.1 ?>s;">
          <div class="gm-spotlight-card gm-card" style="justify-content: space-between; gap: 1.5rem; width: 100%;">
            <p class="lead-text" style="font-family: var(--font-display); font-weight: 600; font-size: 1.22rem; line-height: 1.5; color: var(--c-black);">
              “<?= $e($leader['quote']) ?>”
            </p>
            <div style="display: flex; align-items: center; gap: 0.9rem; padding-top: 1rem; border-top: 1px solid var(--emerald-15);">
              <div class="gm-icon-box">
                <?= SvgIcon::render('award', 22) ?>
              </div>
              <div>
                <div class="heading-sm"><?= $e($leader['name']) ?></div>
                <div class="muted-text" style="font-size: 0.83rem;"><?= $e($leader['role']) ?></div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="gm-section section-emerald bg-architectural-grid">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Quality &amp; Patient Safety</span>
        <h2 class="display-lg">Clinical protocols engineered into every step of care.</h2>
        <p class="lead-text">
          Every prescription, vital chart, surgical checklist, and sterile workflow is audited
          round the clock across our surgical and inpatient units.
        </p>
      </div>
    </div>

    <div class="grid-4">
      <?php foreach ($safetyProtocols as $idx => $item): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.06 ?>s;">
          <div class="gm-spotlight-card gm-card" style="width: 100%;">
            <?= SvgIcon::render($item['icon'], 28, '', 'color: var(--c-linen); margin-bottom: 0.9rem;') ?>
            <h3 class="heading-sm" style="color: var(--c-linen); margin-bottom: 0.45rem;"><?= $e($item['title']) ?></h3>
            <p style="font-size: 0.86rem; color: var(--linen-82);"><?= $e($item['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Two Campuses · Unified Records</span>
        <h2 class="display-lg">Serving West Bengaluru across Nagarabhavi &amp; Basaveshwaranagar.</h2>
      </div>
    </div>

    <div class="grid-2">
      <?php $idx = 0; foreach ($branches as $bSlug => $br): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= ($idx++) * 0.1 ?>s;">
          <div class="gm-spotlight-card gm-card" style="gap: 1rem; width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
              <span class="gm-badge gm-badge-solid"><?= $e($br['badge']) ?></span>
              <span class="muted-text tabular-nums" style="font-weight: 700;"><?= $e($br['landline']) ?></span>
            </div>
            <h3 class="display-md"><?= $e($br['name']) ?></h3>
            <p class="muted-text"><?= $e($br['address']) ?></p>
            <ul class="check-list">
              <li><?= $e($br['hours_er']) ?></li>
              <li>OPD Timings: <?= $e($br['hours_opd']) ?></li>
              <li>Capacity: <?= $e($br['beds']) ?></li>
            </ul>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.5rem;">
              <a href="<?= $e($url('/book-appointment')) ?>?branch=<?= $e(rawurlencode((string) $bSlug)) ?>" class="btn btn-primary btn-sm">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book at <?= $e($br['short_name']) ?></span>
              </a>
              <a href="<?= $e($br['directions_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                <?= SvgIcon::render('map-pin', 15) ?>
                <span>Open Map</span>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

