<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

require_once GMW_ROOT . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'gallery_section.php';

/** @var string $branch */
/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$facilities = $bootstrap['facilities'] ?? [];
$bedSummary = $bootstrap['bed_summary'] ?? [];
$galleryItems = $bootstrap['gallery'] ?? [];
$bInfo = $bootstrap['branches'][$branch] ?? [
    'short_name' => 'Nagarabhavi',
    'name' => 'GM Hospitals — Nagarabhavi Flagship',
    'landline' => '080 2301 1600',
    'landline_tel' => '+918023011600',
];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Hospital Facilities &amp; Infrastructure</span>
    </nav>
    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow">Tertiary Infrastructure · <span data-branch-short><?= $e($bInfo['short_name']) ?></span></span>
        <h1 class="display-xl" style="margin-top: 0.9rem;" data-i18n="facilities_title">
          <?= $e($t('facilities_title')) ?>
        </h1>
      </div>
      <div style="display: flex; flex-direction: column; gap: 1rem; align-items: flex-start;">
        <p class="lead-text">
          Class-100 HEPA modular OTs, 1:1 intensivist-supervised ICUs, 24*7 spiral CT, and automated pathology.
        </p>
        <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
          <a href="#bed-availability" class="btn btn-primary btn-sm">
            <?= SvgIcon::render('bed', 16) ?>
            <span>Live Bed Availability</span>
          </a>
          <a href="<?= $e($url('/gallery')) ?>" class="btn btn-outline btn-sm">
            <span>Photo &amp; Video Gallery</span>
            <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 2rem;">
  <div class="gm-container">
    <?php foreach ($facilities as $idx => $fac): ?>
      <article class="gm-reveal gm-reveal-up facility-row" id="<?= $e($fac['id']) ?>" style="transition-delay: 0.05s;">
        <div class="gm-duotone-wrap facility-media">
          <img
            src="<?= $e($asset((string) $fac['image'])) ?>"
            alt="<?= $e($fac['title']) ?>"
            class="gm-duotone-img"
            loading="<?= $idx < 2 ? 'eager' : 'lazy' ?>"
          />
        </div>
        <div style="display: flex; flex-direction: column; gap: 0.95rem; align-items: flex-start;">
          <div style="display: flex; align-items: center; gap: 0.65rem;">
            <div class="gm-icon-box">
              <?= SvgIcon::render((string) ($fac['icon'] ?? 'ambulance'), 22) ?>
            </div>
            <span class="gm-badge gm-badge-tonal"><?= $e($fac['badge']) ?></span>
          </div>
          <h2 class="display-md"><?= $e($fac['title']) ?></h2>
          <p class="lead-text" style="font-size: 1rem;"><?= $e($fac['summary']) ?></p>
          <ul class="check-list">
            <?php foreach ((array) ($fac['highlights'] ?? []) as $hl): ?>
              <li><?= $e($hl) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="gm-section section-emerald bg-architectural-grid" id="bed-availability">
  <div class="gm-container">
    <div class="gm-reveal gm-reveal-up section-header">
      <div class="section-header-copy">
        <span class="eyebrow">Live Ward &amp; ICU Telemetry · Privacy Protected</span>
        <h2 class="display-lg">Inpatient Wards, Suites &amp; ICU Availability</h2>
        <p class="lead-text">
          Real-time aggregated bed status across <span data-branch-name><?= $e($bInfo['name']) ?></span>. Call our 24*7 Admission Desk
          prior to transfer to reserve an ICU or private room.
        </p>
      </div>
      <a href="tel:<?= $e($bInfo['landline_tel']) ?>" class="btn btn-linen tabular-nums" data-branch-landline-link>
        <?= SvgIcon::render('phone-call', 16) ?>
        <span>Admission Desk: <span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
      </a>
    </div>

    <div class="grid-4" id="facilities-bed-grid">
      <?php foreach ($bedSummary as $idx => $bItem): ?>
        <?php
        $tot = max(1, (int) ($bItem['total'] ?? 1));
        $avail = (int) ($bItem['available'] ?? 0);
        $pctAvail = min(100, max(6, (int) round(($avail / $tot) * 100)));
        ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.07 ?>s;">
          <div class="gm-spotlight-card gm-card" style="justify-content: space-between; gap: 1.1rem; width: 100%;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
                <span class="gm-badge gm-badge-linen tabular-nums">
                  <span class="pulse-dot"></span>
                  <span data-counter="<?= $avail ?>" data-suffix=" Available"><?= $avail ?> Available</span>
                </span>
                <span class="tabular-nums" style="font-size: 0.78rem; color: var(--linen-72);">
                  of <?= $tot ?> Beds
                </span>
              </div>
              <h3 class="heading-md" style="color: var(--c-linen); margin-top: 0.9rem;">
                <?= $e($bItem['room_type']) ?>
              </h3>
              <p style="font-size: 0.85rem; color: var(--linen-82); margin-top: 0.45rem;">
                <?= $e($bItem['features']) ?>
              </p>
            </div>

            <div>
              <div style="height: 6px; border-radius: var(--r-pill); background-color: var(--linen-22); overflow: hidden;">
                <div style="width: <?= $pctAvail ?>%; height: 100%; background-color: var(--c-linen); border-radius: var(--r-pill); transition: width 1s var(--ease-out-expo);"></div>
              </div>
              <div class="tabular-nums" style="display: flex; justify-content: space-between; font-size: 0.74rem; color: var(--linen-72); margin-top: 0.4rem;">
                <span>Ready for Admission</span>
                <span><?= $pctAvail ?>% Open</span>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= render_gallery_section($galleryItems, true, $lang) ?>

