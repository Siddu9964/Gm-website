<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

require_once GMW_ROOT . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'doctor_card.php';

/** @var array<string, mixed> $pageData */

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);

$spec = $pageData['data'];
$deptDoctors = $pageData['doctors'] ?? [];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <a href="<?= $e($url('/departments')) ?>">Departments</a>
      <span>/</span>
      <span><?= $e($spec['short']) ?></span>
    </nav>

    <div class="grid-2" style="align-items: center; gap: 2.5rem;">
      <div>
        <div style="display: flex; gap: 0.6rem; flex-wrap: wrap; align-items: center;">
          <span class="eyebrow"><?= $e($spec['category']) ?></span>
          <span class="gm-badge gm-badge-tonal"><?= $e($spec['floor']) ?></span>
        </div>
        <h1 class="display-lg" style="margin-top: 1rem;"><?= $e($spec['name']) ?></h1>
        <p class="lead-text" style="margin-top: 1rem;"><?= $e($spec['overview']) ?></p>

        <div style="display: flex; gap: 0.85rem; flex-wrap: wrap; margin-top: 1.65rem;">
          <a href="<?= $e($url('/book-appointment')) ?>?specialty=<?= $e(rawurlencode((string) $spec['slug'])) ?>" class="btn btn-primary btn-lg">
            <?= SvgIcon::render('calendar-plus', 18) ?>
            <span>Book <?= $e($spec['short']) ?> Consultation</span>
          </a>
          <a href="<?= $e($url('/departments')) ?>" class="btn btn-outline btn-lg">
            <span>All Specialties</span>
          </a>
        </div>
      </div>

      <div class="gm-card section-emerald" style="padding: 2rem; gap: 1.1rem;">
        <div style="display: flex; align-items: center; gap: 0.85rem;">
          <div class="gm-icon-box">
            <?= SvgIcon::render((string) ($spec['icon'] ?? 'stethoscope'), 22) ?>
          </div>
          <div>
            <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--linen-72);">
              Dedicated Technology
            </div>
            <div class="heading-md" style="color: var(--c-linen);">
              Clinical Capabilities
            </div>
          </div>
        </div>
        <ul class="check-list">
          <?php foreach ((array) ($spec['technology'] ?? []) as $tech): ?>
            <li><?= $e($tech) ?></li>
          <?php endforeach; ?>
          <li>24*7 Emergency, Pathology Lab &amp; Pharmacy Integration</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="grid-2">
      <div class="gm-card">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 1rem;">Clinical Scope</span>
        <h2 class="display-md" style="margin-bottom: 1.1rem;">Conditions We Treat</h2>
        <ul class="check-list">
          <?php foreach ((array) ($spec['conditions'] ?? []) as $cond): ?>
            <li><?= $e($cond) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="gm-card">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 1rem;">Interventions &amp; Care</span>
        <h2 class="display-md" style="margin-bottom: 1.1rem;">Procedures &amp; Treatments</h2>
        <ul class="check-list">
          <?php foreach ((array) ($spec['procedures'] ?? []) as $proc): ?>
            <li><?= $e($proc) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 0;">
  <div class="gm-container">
    <div class="section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Department Consultants</span>
        <h2 class="display-md">Specialists for <?= $e($spec['short']) ?></h2>
      </div>
      <a href="<?= $e($url('/doctors')) ?>" class="btn btn-outline btn-sm">View Full Roster</a>
    </div>

    <div class="doc-exec-grid" id="dept-detail-doctors" data-dept-slug="<?= $e($spec['slug']) ?>">
      <?php foreach ($deptDoctors as $doc): ?>
        <?= render_doctor_card($doc, 'executive') ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

