<?php

declare(strict_types=1);

use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

require_once GMW_ROOT . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'doctor_card.php';
require_once GMW_ROOT . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'gallery_section.php';

/** @var string $branch */
/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$today = BranchHelper::todayIsoIst();
$branches = $bootstrap['branches'] ?? [];
$bInfo = $branches[$branch] ?? $branches['nagarabhavi'] ?? [
    'short_name' => 'Nagarabhavi',
    'landline' => '080 2301 1600',
    'landline_tel' => '+918023011600',
    'emergency_tel' => '+918023011600',
];

$specialties = $bootstrap['specialties'] ?? [];
$doctors = $bootstrap['doctors'] ?? [];
$coeItems = $bootstrap['centre_of_excellence'] ?? [];
$symptoms = $bootstrap['symptom_navigator'] ?? [];
$facilities = $bootstrap['facilities'] ?? [];
$goldenHour = $bootstrap['golden_hour_protocols'] ?? [];
$tpaPartners = $bootstrap['tpa_partners'] ?? [];
$testimonials = $bootstrap['testimonials'] ?? [];
$faqs = $bootstrap['faqs'] ?? [];
$stats = $bootstrap['hospital']['stats'] ?? [];
$clinicalStandards = $bootstrap['clinical_standards'] ?? [];
$clinicalTechnologies = $bootstrap['clinical_technologies'] ?? [];
$healthPackages = $bootstrap['health_packages'] ?? [];
$galleryItems = $bootstrap['gallery'] ?? [];
$bedSummary = $bootstrap['bed_summary'] ?? [];

$totalBeds = 0;
$openBeds = 0;
$icuOpen = 0;
foreach ($bedSummary as $bRow) {
    $totalBeds += (int) ($bRow['total'] ?? 0);
    $openBeds += (int) ($bRow['available'] ?? 0);
    if (stripos((string) ($bRow['room_type'] ?? ''), 'ICU') !== false) {
        $icuOpen += (int) ($bRow['available'] ?? 0);
    }
}

$activeSym = $symptoms[0] ?? null;
$activeSymSpec = null;
if ($activeSym !== null) {
    foreach ($specialties as $s) {
        if (($s['slug'] ?? '') === ($activeSym['specialty_slug'] ?? '')) {
            $activeSymSpec = $s;
            break;
        }
    }
    if ($activeSymSpec === null && isset($specialties[0])) {
        $activeSymSpec = $specialties[0];
    }
}

$activeFacility = $facilities[0] ?? null;

$deptCategories = ['All'];
foreach ($specialties as $s) {
    $cat = (string) ($s['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $deptCategories, true)) {
        $deptCategories[] = $cat;
    }
}

$activeDept = $specialties[0] ?? null;
$coeLoopItems = $coeItems !== [] ? array_merge($coeItems, $coeItems) : [];
?>

<!-- 1. ARCHITECTURAL SPLIT HERO & INSTANT APPOINTMENT DOCK -->
<section class="hero-home bg-architectural-grid">
  <div class="gm-container">
    <div class="hero-grid">
      <div class="gm-reveal gm-reveal-up hero-copy">
        <span class="eyebrow" data-hero-eyebrow>
          GM Healthcare · <?= $e($bInfo['short_name']) ?> &amp; West Bengaluru
        </span>
        <h1 class="display-xl">
          <span data-i18n="hero_h1_line1"><?= $e($t('hero_h1_line1')) ?></span>
          <br />
          <span class="hero-accent" data-i18n="hero_h1_line2"><?= $e($t('hero_h1_line2')) ?></span>
        </h1>
        <p class="lead-text" style="max-width: 580px;" data-i18n="hero_lead">
          <?= $e($t('hero_lead')) ?>
        </p>

        <div class="hero-cta-row">
          <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-primary btn-lg">
            <?= SvgIcon::render('calendar-plus', 18) ?>
            <span data-i18n="hero_cta_book"><?= $e($t('hero_cta_book')) ?></span>
            <?= SvgIcon::render('arrow-right', 18, 'icon-arrow') ?>
          </a>
          <a
            href="tel:<?= $e($bInfo['emergency_tel']) ?>"
            class="btn btn-outline btn-lg tabular-nums"
            data-branch-emergency-link
          >
            <span class="pulse-dot"></span>
            <span><span data-i18n="dock_er"><?= $e($t('dock_er')) ?></span>: <span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
          </a>
        </div>

        <div class="hero-trust-pills">
          <span class="hero-trust-pill">
            <?= SvgIcon::render('shield-check', 15) ?> <span data-i18n="hero_pill_ot"><?= $e($t('hero_pill_ot')) ?></span>
          </span>
          <span class="hero-trust-pill">
            <?= SvgIcon::render('heart-pulse', 15) ?> <span data-i18n="hero_pill_icu"><?= $e($t('hero_pill_icu')) ?></span>
          </span>
          <span class="hero-trust-pill">
            <?= SvgIcon::render('file-check-2', 15) ?> <span data-i18n="hero_pill_tpa"><?= $e($t('hero_pill_tpa')) ?></span>
          </span>
        </div>
      </div>

      <div class="gm-reveal gm-reveal-scale hero-visual-stage" style="transition-delay: 0.1s;">
        <div class="gm-duotone-wrap hero-main-frame">
          <img
            src="<?= $e($asset('assets/images/gm-interior.jpg')) ?>"
            alt="GM Hospitals Multi-Specialty Campus Building & 24*7 Emergency Entrance"
            class="gm-duotone-img"
          />
        </div>

        <div class="hero-caption-strip">
          <div class="hero-telemetry-card">
            <div class="gm-icon-box" style="width: 38px; height: 38px; border-radius: 10px;">
              <?= SvgIcon::render('ambulance', 18) ?>
            </div>
            <div>
              <div class="mono-code" style="font-size: 0.65rem; text-transform: uppercase; color: var(--ink-muted);" data-i18n="hero_tel_er_label">
                <?= $e($t('hero_tel_er_label')) ?>
              </div>
              <div style="font-weight: 800; font-size: 0.84rem; color: var(--c-black);" data-i18n="hero_tel_er_val">
                <?= $e($t('hero_tel_er_val')) ?>
              </div>
            </div>
          </div>

          <a href="#home-live-telemetry" class="hero-telemetry-card">
            <div class="gm-icon-box" style="width: 38px; height: 38px; border-radius: 10px;">
              <?= SvgIcon::render('bed', 18) ?>
            </div>
            <div>
              <div class="mono-code" style="font-size: 0.65rem; text-transform: uppercase; color: var(--ink-muted);" data-i18n="hero_tel_bed_label">
                <?= $e($t('hero_tel_bed_label')) ?>
              </div>
              <div class="tabular-nums" style="font-weight: 800; font-size: 0.84rem; color: var(--c-black);" data-hero-bed-summary>
                <?= $openBeds ?>/<?= max(1, $totalBeds) ?> Open · ICU: <?= $icuOpen ?>
              </div>
            </div>
          </a>

          <div class="hero-telemetry-card hero-telemetry-bottom">
            <span class="pulse-dot-linen"></span>
            <div>
              <div class="mono-code" style="font-size: 0.62rem; text-transform: uppercase; color: var(--linen-72);" data-i18n="hero_tel_roster_label">
                <?= $e($t('hero_tel_roster_label')) ?>
              </div>
              <div class="tabular-nums" style="font-weight: 700; font-size: 0.84rem; color: var(--c-linen); white-space: nowrap;" data-hero-doc-count>
                <?= count($doctors) ?>+ Consultants
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Instant Appointment Finder Bar -->
    <?php
    $qbSpecCounts = [];
    foreach ($doctors as $doc) {
        $slug = (string) ($doc['specialty_slug'] ?? '');
        if ($slug !== '') {
            $qbSpecCounts[$slug] = ($qbSpecCounts[$slug] ?? 0) + 1;
        }
    }
    ?>
    <div class="gm-reveal gm-reveal-up" style="transition-delay: 0.16s;">
      <form id="home-quick-book-form" class="hero-quick-book">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; flex-wrap: wrap; gap: 0.5rem;">
          <div style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.86rem; color: var(--c-black);">
            <?= SvgIcon::render('sparkles', 16, '', 'color: var(--c-emerald);') ?>
            <span data-i18n="qb_title"><?= $e($t('qb_title')) ?></span>
          </div>
          <span class="muted-text tabular-nums" id="qb-status-note" style="font-size: 0.78rem;">
            Showing <?= count($doctors) ?> consultants at <?= $e($bInfo['short_name']) ?> · Instant APT Token Generation
          </span>
        </div>

        <div class="hero-quick-book-grid">
          <div class="gm-field">
            <label class="gm-label" for="qb-branch" data-i18n="qb_campus"><?= $e($t('qb_campus')) ?></label>
            <select id="qb-branch" class="gm-select" name="branch">
              <option value="nagarabhavi" <?= $branch === 'nagarabhavi' ? 'selected' : '' ?>>Nagarabhavi (Main)</option>
              <option value="basaveshwaranagar" <?= $branch === 'basaveshwaranagar' ? 'selected' : '' ?>>Basaveshwaranagar</option>
            </select>
          </div>
          <div class="gm-field">
            <label class="gm-label" for="qb-specialty" data-i18n="qb_specialty"><?= $e($t('qb_specialty')) ?></label>
            <select id="qb-specialty" class="gm-select" name="specialty">
              <option value="">All Specialties (<?= count($doctors) ?>)</option>
              <?php foreach ($specialties as $sp): ?>
                <?php $spCount = (int) ($qbSpecCounts[$sp['slug']] ?? 0); ?>
                <option value="<?= $e($sp['slug']) ?>">
                  <?= $e($sp['short']) ?><?= $spCount > 0 ? " ({$spCount})" : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="gm-field">
            <label class="gm-label" for="qb-doctor" data-i18n="qb_doctor"><?= $e($t('qb_doctor')) ?></label>
            <select id="qb-doctor" class="gm-select" name="doctor_id">
              <?php if ($doctors === []): ?>
                <option value="">No consultants available at <?= $e($bInfo['short_name']) ?></option>
              <?php else: ?>
                <option value="">Any Available Specialist (<?= count($doctors) ?>)</option>
                <?php foreach ($doctors as $doc): ?>
                  <option value="<?= $e($doc['doctor_id']) ?>">
                    <?= $e($doc['full_name']) ?> — <?= $e($doc['specialization']) ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="gm-field">
            <label class="gm-label" for="qb-date" data-i18n="qb_date"><?= $e($t('qb_date')) ?></label>
            <input type="date" id="qb-date" name="date" class="gm-input tabular-nums" min="<?= $e($today) ?>" value="<?= $e($today) ?>" />
          </div>
          <button type="submit" class="btn btn-primary" style="height: 46px;">
            <span data-i18n="qb_submit"><?= $e($t('qb_submit')) ?></span>
            <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- 2. VERIFIED GM HOSPITALS INSTITUTIONAL METRICS BAND -->
<section class="gm-section-tight section-emerald">
  <div class="gm-container">
    <div class="stats-band">
      <?php foreach ($stats as $idx => $st): ?>
        <div class="gm-reveal gm-reveal-up stat-tile" style="transition-delay: <?= $idx * 0.07 ?>s;">
          <div class="stat-number tabular-nums">
            <span data-counter="<?= $e((string) $st['value']) ?>" data-suffix="<?= $e((string) $st['suffix']) ?>">
              <?= $e((string) $st['value']) . $e((string) $st['suffix']) ?>
            </span>
          </div>
          <div style="font-weight: 700; font-size: 1rem; color: var(--c-linen); margin-top: 0.45rem;">
            <?= $e($st['label']) ?>
          </div>
          <div style="font-size: 0.83rem; color: var(--linen-72); margin-top: 0.2rem;">
            <?= $e($st['detail']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($clinicalStandards !== []): ?>
  <section class="clinical-standards-bar" aria-label="Clinical Standards and Infrastructure Protocols">
    <div class="gm-container">
      <div class="clinical-standards-grid">
        <?php foreach ($clinicalStandards as $std): ?>
          <div class="clinical-standard-item">
            <?= SvgIcon::render('shield-check', 18, '', 'color: var(--c-emerald); flex-shrink: 0;') ?>
            <div>
              <div class="clinical-standard-code"><?= $e($std['code']) ?></div>
              <div class="clinical-standard-label"><?= $e($std['label']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 3. CENTRE OF EXCELLENCE (OFFICIAL GM HOSPITALS FLAGSHIP SHOWCASE) -->
<section class="gm-section" id="centre-of-excellence">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up coe-header">
      <span class="eyebrow" data-i18n="coe_eyebrow"><?= $e($t('coe_eyebrow')) ?></span>
      <h2 class="display-lg" data-i18n="coe_title"><?= $e($t('coe_title')) ?></h2>
      <p class="lead-text" data-i18n="coe_lead">
        <?= $e($t('coe_lead')) ?>
      </p>
    </div>

    <div class="coe-carousel-shell" id="coe-carousel-shell">
      <div class="coe-viewport-wrap">
        <button type="button" class="coe-side-arrow" id="coe-prev-side" aria-label="Previous Centre of Excellence">
          <?= SvgIcon::render('chevron-left', 20) ?>
        </button>

        <div class="coe-track" id="coe-carousel" role="list" aria-label="Centre of Excellence Specialities">
          <?php foreach ($coeLoopItems as $coe): ?>
            <div class="coe-slide" role="listitem">
              <a href="<?= $e($url('/departments/' . $coe['specialty_slug'])) ?>" class="coe-item">
                <div class="coe-box">
                  <img
                    src="<?= $e($asset((string) $coe['icon_image'])) ?>"
                    alt="<?= $e($coe['title']) ?> — Centre of Excellence"
                    class="coe-box-icon"
                    width="88"
                    height="88"
                    loading="lazy"
                  />
                </div>
                <div class="coe-content">
                  <h3 class="coe-title"><?= $e($coe['title']) ?></h3>
                  <span class="coe-subtitle"><?= $e($coe['subtitle']) ?></span>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>

        <button type="button" class="coe-side-arrow" id="coe-next-side" aria-label="Next Centre of Excellence">
          <?= SvgIcon::render('chevron-right', 20) ?>
        </button>
      </div>

      <div class="coe-footer-bar">
        <div class="coe-footer-controls" style="display: flex; align-items: center; gap: 0.85rem;">
          <div class="coe-nav-group">
            <button type="button" class="coe-nav-btn" id="coe-prev-btn" aria-label="Scroll Left">
              <?= SvgIcon::render('chevron-left', 18) ?>
            </button>
            <button type="button" class="coe-nav-btn" id="coe-next-btn" aria-label="Scroll Right">
              <?= SvgIcon::render('chevron-right', 18) ?>
            </button>
          </div>

          <div class="coe-dots" role="tablist" aria-label="Slide Indicators">
            <?php foreach ($coeItems as $dotIdx => $coe): ?>
              <button
                type="button"
                class="coe-dot <?= $dotIdx === 0 ? 'is-active' : '' ?>"
                data-coe-dot="<?= $dotIdx ?>"
                aria-label="Jump to <?= $e($coe['title']) ?>"
              ></button>
            <?php endforeach; ?>
          </div>
        </div>

        <a href="<?= $e($url('/departments')) ?>" class="btn btn-outline">
          <span>View All <?= count($specialties) ?: 16 ?> Specialities</span>
          <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
        </a>
      </div>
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

<!-- 4. INTERACTIVE MASTER–DETAIL CLINICAL DEPARTMENTS EXPLORER -->
<section class="gm-section" style="padding-top: 2.5rem;" id="home-dept-explorer">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header" style="margin-bottom: 1.5rem;">
      <div class="section-header-copy">
        <span class="eyebrow"><?= count($specialties) ?: 16 ?> Multi-Specialty Clinical Departments</span>
        <h2 class="display-lg" data-i18n="dept_exp_title"><?= $e($t('dept_exp_title')) ?></h2>
        <p class="lead-text" data-i18n="dept_exp_lead">
          <?= $e($t('dept_exp_lead')) ?>
        </p>
      </div>
      <a href="<?= $e($url('/departments')) ?>" class="btn btn-outline">
        <span>Full Departments Directory</span>
        <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
      </a>
    </div>

    <div class="gm-reveal gm-reveal-up gm-filter-bar" id="home-dept-cats" style="margin-bottom: 1.65rem; transition-delay: 0.05s;">
      <?php foreach ($deptCategories as $catName): ?>
        <button
          type="button"
          class="gm-chip <?= $catName === 'All' ? 'is-active' : '' ?>"
          data-dept-cat="<?= $e($catName) ?>"
        >
          <?= $catName === 'All' ? ('All Wings (' . count($specialties) . ')') : $e($catName) ?>
        </button>
      <?php endforeach; ?>
    </div>

    <?php if ($activeDept !== null): ?>
      <div class="gm-reveal gm-reveal-up dept-explorer-shell" style="transition-delay: 0.08s;">
        <div class="dept-explorer-rail" id="home-dept-rail" role="tablist" aria-label="GM Hospitals Clinical Departments">
          <?php foreach ($specialties as $idx => $spec): ?>
            <?php $isSel = $idx === 0; ?>
            <button
              type="button"
              role="tab"
              aria-selected="<?= $isSel ? 'true' : 'false' ?>"
              class="dept-rail-btn <?= $isSel ? 'is-active' : '' ?>"
              data-dept-slug="<?= $e($spec['slug']) ?>"
            >
              <span class="dept-rail-num tabular-nums"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="dept-rail-icon">
                <?= SvgIcon::render((string) ($spec['icon'] ?? 'stethoscope'), 18) ?>
              </span>
              <span style="flex: 1; min-width: 0;">
                <span class="dept-rail-title" style="display: block;"><?= $e($spec['name']) ?></span>
                <span class="dept-rail-meta" style="display: block;"><?= $e($spec['category']) ?> · <?= $e($spec['floor']) ?></span>
              </span>
              <?= SvgIcon::render('chevron-right', 16) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="dept-explorer-stage" id="home-dept-stage" role="tabpanel">
          <div class="dept-stage-banner section-emerald bg-architectural-grid">
            <div class="dept-stage-banner-watermark tabular-nums">01</div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center; margin-bottom: 0.9rem;">
              <span class="tech-code-tag"><?= $e($activeDept['code'] ?? 'DEPT-001') ?></span>
              <span class="eyebrow"><?= $e($activeDept['category']) ?></span>
              <span class="gm-badge gm-badge-linen"><?= $e($activeDept['floor']) ?></span>
            </div>
            <h3 class="display-md" style="color: var(--c-linen);"><?= $e($activeDept['name']) ?></h3>
            <p style="color: var(--linen-82); margin-top: 0.65rem; font-size: 0.95rem; max-width: 680px;">
              <?= $e($activeDept['overview']) ?>
            </p>
          </div>

          <div class="dept-stage-body">
            <div class="dept-stage-columns">
              <div class="dept-stage-box">
                <div style="font-size: 0.74rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.09em; color: var(--c-black); margin-bottom: 0.65rem;">
                  Conditions Treated
                </div>
                <ul class="check-list">
                  <?php foreach (array_slice((array) ($activeDept['conditions'] ?? []), 0, 4) as $cond): ?>
                    <li style="font-size: 0.86rem;"><?= $e($cond) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="dept-stage-box">
                <div style="font-size: 0.74rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.09em; color: var(--c-black); margin-bottom: 0.65rem;">
                  Key Procedures &amp; Care
                </div>
                <ul class="check-list">
                  <?php foreach (array_slice((array) ($activeDept['procedures'] ?? []), 0, 4) as $proc): ?>
                    <li style="font-size: 0.86rem;"><?= $e($proc) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>

            <div>
              <div style="font-size: 0.73rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.09em; color: var(--ink-muted); margin-bottom: 0.5rem;">
                Dedicated Clinical Infrastructure
              </div>
              <div class="dept-tech-pills">
                <?php foreach ((array) ($activeDept['technology'] ?? []) as $tech): ?>
                  <span class="dept-tech-pill">+ <?= $e($tech) ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.85rem; padding-top: 1rem; border-top: 1px solid var(--emerald-15);">
              <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                <a href="<?= $e($url('/book-appointment')) ?>?specialty=<?= $e(rawurlencode((string) $activeDept['slug'])) ?>" class="btn btn-primary">
                  <?= SvgIcon::render('calendar-plus', 16) ?>
                  <span>Book <?= $e($activeDept['short']) ?> OPD</span>
                </a>
                <a href="<?= $e($url('/departments/' . $activeDept['slug'])) ?>" class="btn btn-outline">
                  <span>Full Department Page</span>
                  <?= SvgIcon::render('arrow-up-right', 16) ?>
                </a>
              </div>
              <a href="<?= $e($url('/doctors')) ?>?specialty=<?= $e(rawurlencode((string) $activeDept['slug'])) ?>" class="muted-text" style="font-weight: 700; font-size: 0.84rem; color: var(--c-black);">
                View <?= $e($activeDept['short']) ?> Consultants →
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 5. INTERACTIVE SYMPTOM-TO-SPECIALTY GUIDED NAVIGATOR -->
<?php if ($activeSym !== null && $activeSymSpec !== null): ?>
  <section class="gm-section" style="padding-top: 0;">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up gm-card" style="padding: clamp(1.75rem,3.5vw,3rem); background-color: var(--emerald-06);">
        <div class="section-header" style="margin-bottom: 2rem;">
          <div class="section-header-copy">
            <span class="eyebrow" data-i18n="sym_eyebrow"><?= $e($t('sym_eyebrow')) ?></span>
            <h2 class="display-md" data-i18n="sym_title"><?= $e($t('sym_title')) ?></h2>
            <p class="muted-text" data-i18n="sym_lead">
              <?= $e($t('sym_lead')) ?>
            </p>
          </div>
        </div>

        <div class="symptom-layout">
          <div class="symptom-buttons-grid" id="home-symptom-buttons" role="tablist" aria-label="Common Health Concerns">
            <?php foreach ($symptoms as $idx => $sym): ?>
              <button
                type="button"
                class="symptom-btn <?= $idx === 0 ? 'is-active' : '' ?>"
                data-symptom-idx="<?= $idx ?>"
              >
                <span><?= $e($sym['label']) ?></span>
                <?= SvgIcon::render('chevron-right', 16) ?>
              </button>
            <?php endforeach; ?>
          </div>

          <div class="symptom-result-panel" id="home-symptom-panel" aria-live="polite">
            <div>
              <span class="eyebrow"><?= $e($activeSym['urgency']) ?></span>
              <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--linen-72); margin-top: 1.25rem;">
                Recommended GM Department
              </div>
              <h3 class="serif-display" style="font-size: 2.1rem; color: var(--c-linen); margin-top: 0.3rem;">
                <?= $e($activeSymSpec['name']) ?>
              </h3>
              <p style="color: var(--linen-82); margin-top: 0.75rem; font-size: 0.95rem;">
                <?= $e($activeSym['hint']) ?>
              </p>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; padding-top: 1rem; border-top: 1px solid var(--linen-22);">
              <a href="<?= $e($url('/book-appointment')) ?>?specialty=<?= $e(rawurlencode((string) $activeSymSpec['slug'])) ?>" class="btn btn-linen btn-sm">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book Specialist Slot</span>
              </a>
              <a href="<?= $e($url('/departments/' . $activeSymSpec['slug'])) ?>" class="btn btn-ghost-linen btn-sm">
                <span>Department Overview</span>
                <?= SvgIcon::render('arrow-right', 15) ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 6. MEET OUR SPECIALIST CONSULTANTS -->
<section class="gm-section" style="padding-top: 0;">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Clinical Leadership · <span data-branch-short><?= $e($bInfo['short_name']) ?></span></span>
        <h2 class="display-lg" data-i18n="doc_section_title"><?= $e($t('doc_section_title')) ?></h2>
        <p class="lead-text" data-i18n="doc_section_lead">
          <?= $e($t('doc_section_lead')) ?>
        </p>
      </div>
      <a href="<?= $e($url('/doctors')) ?>" class="btn btn-outline">
        <span>Full Doctor Directory</span>
        <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
      </a>
    </div>

    <div class="doc-exec-grid" id="home-doctors-grid">
      <?php foreach (array_slice($doctors, 0, 6) as $idx => $doc): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= ($idx % 2) * 0.06 ?>s;">
          <div style="width: 100%; display: flex;">
            <?= render_doctor_card($doc, 'executive') ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. INTERACTIVE 24*7 HOSPITAL FACILITIES EXPLORER -->
<?php if ($activeFacility !== null): ?>
  <section class="gm-section section-emerald bg-architectural-grid">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow" data-i18n="fac_eyebrow"><?= $e($t('fac_eyebrow')) ?></span>
          <h2 class="display-lg" data-i18n="fac_title">
            <?= $e($t('fac_title')) ?>
          </h2>
          <p class="lead-text">
            Select a unit to inspect our 24*7 critical care, surgical, imaging, and pharmacy systems.
          </p>
        </div>
        <a href="<?= $e($url('/facilities')) ?>" class="btn btn-linen">
          <span>Full Facility Tour &amp; Live Beds</span>
          <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
        </a>
      </div>

      <div class="gm-reveal gm-reveal-up facility-tabs-shell" style="transition-delay: 0.08s;">
        <div class="facility-tabs-nav" id="home-facility-tabs" role="tablist" aria-label="24*7 Hospital Units">
          <?php foreach ($facilities as $idx => $fac): ?>
            <button
              type="button"
              role="tab"
              aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
              class="facility-tab-btn <?= $idx === 0 ? 'is-active' : '' ?>"
              data-facility-idx="<?= $idx ?>"
            >
              <?= SvgIcon::render((string) ($fac['icon'] ?? 'ambulance'), 24) ?>
              <div>
                <div class="facility-tab-badge">24*7 Active</div>
                <div style="font-weight: 700; font-size: 0.96rem; margin-top: 0.15rem;">
                  <?= $e($fac['title']) ?>
                </div>
              </div>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="facility-tab-stage" id="home-facility-stage" role="tabpanel">
          <div class="gm-duotone-wrap" style="aspect-ratio: 16/11;">
            <img
              src="<?= $e($asset((string) $activeFacility['image'])) ?>"
              alt="<?= $e($activeFacility['title']) ?>"
              class="gm-duotone-img"
            />
          </div>
          <div style="display: flex; flex-direction: column; gap: 0.9rem;">
            <span class="eyebrow" style="align-self: flex-start;"><?= $e($activeFacility['badge']) ?></span>
            <h3 class="display-md"><?= $e($activeFacility['title']) ?></h3>
            <p class="muted-text" style="font-size: 0.94rem;"><?= $e($activeFacility['summary']) ?></p>
            <ul class="check-list">
              <?php foreach ((array) ($activeFacility['highlights'] ?? []) as $hl): ?>
                <li style="font-size: 0.88rem;"><?= $e($hl) ?></li>
              <?php endforeach; ?>
            </ul>
            <div style="display: flex; gap: 0.65rem; flex-wrap: wrap; margin-top: 0.35rem;">
              <a href="<?= $e($url('/facilities')) ?>#<?= $e($activeFacility['id']) ?>" class="btn btn-primary btn-sm">
                <span>Inspect Unit Details</span>
                <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
              </a>
              <a href="tel:<?= $e($bInfo['emergency_tel']) ?>" class="btn btn-outline btn-sm tabular-nums" data-branch-emergency-link>
                <span>24*7 Desk: <span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 8. ADVANCED CLINICAL TECHNOLOGY & LIVE BED TELEMETRY -->
<?php if ($clinicalTechnologies !== []): ?>
  <section class="gm-section bg-architectural-grid" id="home-live-telemetry">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow" data-i18n="tech_eyebrow"><?= $e($t('tech_eyebrow')) ?></span>
          <h2 class="display-lg" data-i18n="tech_title"><?= $e($t('tech_title')) ?></h2>
          <p class="lead-text">
            Class-100 laminar surgical suites, 24*7 spiral CT &amp; PACS, automated STAT pathology,
            and live ward/ICU bed telemetry.
          </p>
        </div>
        <a href="<?= $e($url('/services')) ?>#diagnostics-explorer" class="btn btn-outline">
          <span>Explore Diagnostics Tariff</span>
          <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
        </a>
      </div>

      <div class="tech-system-grid">
        <?php foreach ($clinicalTechnologies as $idx => $tech): ?>
          <article class="gm-reveal gm-reveal-up tech-system-card" style="transition-delay: <?= $idx * 0.06 ?>s;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.95rem;">
                <div class="gm-icon-box">
                  <?= SvgIcon::render((string) ($tech['icon'] ?? 'activity'), 22) ?>
                </div>
                <span class="tech-code-tag"><?= $e($tech['code']) ?></span>
              </div>
              <h3 class="heading-md" style="margin-bottom: 0.5rem;"><?= $e($tech['title']) ?></h3>
              <p class="muted-text" style="font-size: 0.87rem;"><?= $e($tech['summary']) ?></p>
            </div>
            <ul class="tech-spec-list">
              <?php foreach ((array) ($tech['specs'] ?? []) as $spLine): ?>
                <li><?= $e($spLine) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($bedSummary !== []): ?>
        <div class="gm-reveal gm-reveal-up live-telemetry-panel" style="transition-delay: 0.1s;">
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
              <div style="display: flex; align-items: center; gap: 0.55rem;">
                <span class="pulse-dot-linen"></span>
                <span class="mono-code" style="color: var(--linen-82); text-transform: uppercase;">
                  LIVE BED &amp; ICU TELEMETRY · <span data-branch-short><?= $e($bInfo['short_name']) ?></span>
                </span>
              </div>
              <h3 class="heading-md" style="color: var(--c-linen); margin-top: 0.25rem;">
                Real-Time Ward, Suite &amp; Critical Care Availability
              </h3>
            </div>
            <a href="<?= $e($url('/facilities')) ?>#bed-availability" class="btn btn-linen btn-sm">
              <?= SvgIcon::render('bed', 15) ?>
              <span>Detailed Bed Matrix</span>
            </a>
          </div>

          <div class="telemetry-bed-grid tabular-nums" id="home-telemetry-bed-grid">
            <?php foreach ($bedSummary as $bRow): ?>
              <?php
              $tot = max(1, (int) ($bRow['total'] ?? 1));
              $avail = (int) ($bRow['available'] ?? 0);
              $pct = min(100, max(6, (int) round(($avail / $tot) * 100)));
              ?>
              <div class="telemetry-bed-cell">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
                  <span style="font-weight: 700; font-size: 0.88rem; color: var(--c-linen);"><?= $e($bRow['room_type']) ?></span>
                  <span class="mono-code" style="color: var(--c-linen);"><?= $avail ?>/<?= $tot ?></span>
                </div>
                <div class="telemetry-bar-track">
                  <div class="telemetry-bar-fill" style="width: <?= $pct ?>%;"></div>
                </div>
                <div style="font-size: 0.74rem; color: var(--linen-82);">
                  <?= $avail ?> Ready for Admission (<?= $pct ?>% Open)
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<!-- 9. HOSPITAL & CLINICAL INFRASTRUCTURE GALLERY -->
<?= render_gallery_section($galleryItems, true, $lang) ?>

<!-- 10. GOLDEN HOUR EMERGENCY RECOGNITION & TRIAGE GUIDE -->
<?php if ($goldenHour !== []): ?>
  <section class="gm-section">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow" data-i18n="gh_eyebrow"><?= $e($t('gh_eyebrow')) ?></span>
          <h2 class="display-lg" data-i18n="gh_title"><?= $e($t('gh_title')) ?></h2>
          <p class="lead-text">
            Immediate triage protocols for cardiac, stroke, and trauma emergencies within the critical first 60 minutes.
          </p>
        </div>
        <a href="tel:<?= $e($bInfo['emergency_tel']) ?>" class="btn btn-primary tabular-nums" data-branch-emergency-link>
          <span class="pulse-dot-linen"></span>
          <span>Call 24*7 ER: <span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
        </a>
      </div>

      <div class="grid-3">
        <?php foreach ($goldenHour as $idx => $gh): ?>
          <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.08 ?>s;">
            <article class="gm-spotlight-card gm-card golden-hour-card" style="width: 100%;">
              <div>
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                  <div class="gm-icon-box">
                    <?= SvgIcon::render((string) ($gh['icon'] ?? 'ambulance'), 22) ?>
                  </div>
                  <span class="tech-code-tag"><?= $e($gh['badge']) ?></span>
                </div>
                <h3 class="heading-md" style="margin-bottom: 0.75rem;"><?= $e($gh['title']) ?></h3>
                <ul class="check-list" style="margin-bottom: 1rem;">
                  <?php foreach ((array) ($gh['signs'] ?? []) as $sign): ?>
                    <li style="font-size: 0.88rem;"><?= $e($sign) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="golden-hour-action-box">
                <strong style="display: block; margin-bottom: 0.25rem;">Immediate Action En Route:</strong>
                <span><?= $e($gh['immediate_action']) ?></span>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 10. PREVENTIVE & EXECUTIVE HEALTH SCREENING PACKAGES -->
<?php if ($healthPackages !== []): ?>
  <section class="gm-section" style="padding-top: 0;" id="home-health-packages">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow" data-i18n="pkg_eyebrow"><?= $e($t('pkg_eyebrow')) ?></span>
          <h2 class="display-lg" data-i18n="pkg_title"><?= $e($t('pkg_title')) ?></h2>
          <p class="lead-text">
            Comprehensive diagnostic packages with physician review and same-day verified LIS reports.
          </p>
        </div>
        <a href="<?= $e($url('/services')) ?>#health-packages" class="btn btn-outline">
          <span>View All Packages &amp; Tariffs</span>
          <?= SvgIcon::render('arrow-right', 16, 'icon-arrow') ?>
        </a>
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

<!-- 11. CASHLESS INSURANCE MARQUEE & PATIENT STORIES -->
<section class="gm-section" style="padding-top: 0;">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow" data-i18n="tpa_eyebrow"><?= $e($t('tpa_eyebrow')) ?></span>
        <h2 class="display-md" data-i18n="tpa_title"><?= $e($t('tpa_title')) ?></h2>
        <p class="muted-text">
          Dedicated TPA pre-authorization desk assisting planned surgeries and 24*7 emergency
          admissions across both campuses.
        </p>
      </div>
      <a href="<?= $e($url('/patient-resources')) ?>#insurance-desk" class="btn btn-outline btn-sm">
        <span>View TPA Document Checklist</span>
        <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
      </a>
    </div>

    <div class="marquee-viewport" aria-label="Insurance and TPA Partners">
      <div class="marquee-track">
        <?php foreach (array_merge($tpaPartners, $tpaPartners) as $tpa): ?>
          <div class="tpa-pill">+ <?= $e($tpa) ?></div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="grid-3" style="margin-top: 3rem;">
      <?php foreach ($testimonials as $idx => $testi): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.08 ?>s;">
          <blockquote class="gm-spotlight-card gm-card" style="width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 0.85rem;">
              <span class="tech-code-tag">VERIFIED PATIENT OUTCOME</span>
              <?= SvgIcon::render('check-circle-2', 18, '', 'color: var(--c-emerald);') ?>
            </div>
            <p style="font-size: 0.95rem; color: var(--ink-body); flex: 1; margin-bottom: 1.25rem;">
              “<?= $e($testi['quote']) ?>”
            </p>
            <footer style="padding-top: 0.9rem; border-top: 1px solid var(--emerald-15); display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
              <div>
                <div style="font-weight: 700; color: var(--c-black); font-size: 0.9rem;"><?= $e($testi['name']) ?></div>
                <div class="muted-text" style="font-size: 0.78rem;"><?= $e($testi['location']) ?></div>
              </div>
              <span class="gm-badge gm-badge-tonal"><?= $e($testi['specialty']) ?></span>
            </footer>
          </blockquote>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 10. FREQUENTLY ASKED QUESTIONS -->
<section class="gm-section" style="padding-top: 0;">
  <div class="gm-container">
    <div class="faq-split-layout">
      <div class="gm-reveal gm-reveal-up gm-card section-emerald" style="padding: 2rem; gap: 1rem;">
        <span class="eyebrow" style="align-self: flex-start;" data-i18n="faq_eyebrow"><?= $e($t('faq_eyebrow')) ?></span>
        <h2 class="display-md" style="color: var(--c-linen);" data-i18n="faq_title">
          <?= $e($t('faq_title')) ?>
        </h2>
        <p style="color: var(--linen-82); font-size: 0.92rem;">
          Have a question about specialist OPD slots, cashless insurance approval, surgical
          second opinions, or live token tracking? Our 24*7 desk is ready to assist.
        </p>
        <div style="display: flex; flex-wrap: wrap; gap: 0.65rem; margin-top: 0.5rem;">
          <a href="tel:<?= $e($bInfo['landline_tel']) ?>" class="btn btn-linen btn-sm tabular-nums" data-branch-landline-link>
            <?= SvgIcon::render('phone-call', 15) ?>
            <span data-branch-landline><?= $e($bInfo['landline']) ?></span>
          </a>
          <a href="<?= $e($url('/contact')) ?>" class="btn btn-ghost-linen btn-sm">
            <span>Ask Patient Desk</span>
          </a>
        </div>
      </div>

      <div class="gm-reveal gm-reveal-up gm-accordion" style="transition-delay: 0.08s;">
        <?php foreach ($faqs as $idx => $faq): ?>
          <details class="gm-accordion-item" <?= $idx === 0 ? 'open' : '' ?>>
            <summary>
              <span><?= $e($faq['q']) ?></span>
              <?= SvgIcon::render('plus', 18) ?>
            </summary>
            <div class="gm-accordion-body"><?= $e($faq['a']) ?></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

