<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

/** @var array<string, mixed> $pageData */

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);

$doc = $pageData['data'];
$specInfo = $pageData['specialty'] ?? null;
$slotPreview = $pageData['slot_preview'] ?? [];
$openSlots = array_slice(
    array_values(array_filter(
        (array) ($slotPreview['slots'] ?? []),
        static fn (array $s): bool => !empty($s['available'])
    )),
    0,
    4
);

$isAvail = strtolower((string) ($doc['availability'] ?? '')) === 'available';
$photoUrl = !empty($doc['photo_url']) ? $asset((string) $doc['photo_url']) : null;
$weekMap = [
    ['Mon', 'Monday'],
    ['Tue', 'Tuesday'],
    ['Wed', 'Wednesday'],
    ['Thu', 'Thursday'],
    ['Fri', 'Friday'],
    ['Sat', 'Saturday'],
    ['Sun', 'Sunday'],
];
?>

<section class="gm-page-hero bg-architectural-grid" data-doctor-profile-id="<?= $e($doc['doctor_id']) ?>">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <a href="<?= $e($url('/doctors')) ?>">Doctors</a>
      <span>/</span>
      <span><?= $e($doc['full_name']) ?></span>
    </nav>

    <div class="wizard-shell" style="align-items: center;">
      <div class="doc-profile-hero">
        <div class="gm-duotone-wrap doc-profile-photo">
          <?php if ($photoUrl !== null): ?>
            <img src="<?= $e($photoUrl) ?>" alt="<?= $e($doc['full_name']) ?>" class="gm-duotone-img" />
          <?php else: ?>
            <div class="doctor-monogram" style="width: 88px; height: 88px; font-size: 2.2rem;">
              <?= $e($doc['initials']) ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="doc-profile-info">
          <div style="display: flex; gap: 0.55rem; flex-wrap: wrap; align-items: center;">
            <span class="eyebrow"><?= $e($doc['specialization']) ?></span>
            <span class="gm-badge <?= $isAvail ? 'gm-badge-solid' : 'gm-badge-tonal' ?>">
              <?= $e($doc['availability']) ?>
            </span>
          </div>
          <h1 class="display-lg" style="margin-top: 0.75rem;"><?= $e($doc['full_name']) ?></h1>
          <p class="heading-sm" style="margin-top: 0.35rem; color: var(--ink-body);"><?= $e($doc['designation']) ?></p>
          <p class="muted-text" style="margin-top: 0.35rem; font-weight: 600;"><?= $e($doc['qualification']) ?></p>

          <div class="doc-profile-metrics tabular-nums">
            <div>
              <div class="muted-text" style="font-size: 0.75rem; text-transform: uppercase;">Experience</div>
              <strong style="font-size: 1.08rem; color: var(--c-black);"><?= $e((string) $doc['experience_years']) ?>+ Years</strong>
            </div>
            <div>
              <div class="muted-text" style="font-size: 0.75rem; text-transform: uppercase;">Consultation Fee</div>
              <strong style="font-size: 1.08rem; color: var(--c-black);">₹<?= (int) round((float) $doc['consultation_fee']) ?></strong>
            </div>
            <div>
              <div class="muted-text" style="font-size: 0.75rem; text-transform: uppercase;">Chamber</div>
              <strong style="font-size: 1.08rem; color: var(--c-black);"><?= $e($doc['room_number']) ?></strong>
            </div>
            <div>
              <div class="muted-text" style="font-size: 0.75rem; text-transform: uppercase;">Council Reg</div>
              <strong style="font-size: 1.08rem; color: var(--c-black);"><?= $e($doc['medical_council']) ?></strong>
            </div>
          </div>
        </div>
      </div>

      <div class="booking-summary-card" style="position: static;">
        <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--linen-72);">
          Direct HMS Slot Reservation
        </div>
        <h2 class="serif-display" style="font-size: 1.85rem; color: var(--c-linen); margin-top: 0.25rem;">
          Book Consultation
        </h2>
        <p style="font-size: 0.86rem; color: var(--linen-82); margin-top: 0.35rem;">
          OPD Hours: <strong class="tabular-nums"><?= $e($doc['timings_display']) ?></strong>
          <br />
          Days: <strong><?= $e($doc['available_days']) ?></strong>
        </p>

        <?php if ($openSlots !== []): ?>
          <div style="margin-top: 1rem;" id="doc-profile-slots-preview">
            <div style="font-size: 0.76rem; color: var(--linen-72); margin-bottom: 0.45rem;">
              Quick Select (<?= $e($slotPreview['day_name'] ?? 'Upcoming') ?>):
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
              <?php foreach ($openSlots as $sl): ?>
                <a
                  href="<?= $e($url('/book-appointment')) ?>?doctor_id=<?= $e(rawurlencode((string) $doc['doctor_id'])) ?>&date=<?= $e(rawurlencode((string) ($slotPreview['date'] ?? ''))) ?>&time=<?= $e(rawurlencode(substr((string) $sl['time_24'], 0, 5))) ?>"
                  class="btn btn-ghost-linen btn-sm tabular-nums"
                  style="padding: 0.4rem 0.7rem; font-size: 0.78rem;"
                >
                  <?= $e($sl['time_label']) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <a
          href="<?= $e($url('/book-appointment')) ?>?doctor_id=<?= $e(rawurlencode((string) $doc['doctor_id'])) ?>"
          class="btn btn-linen btn-lg"
          style="width: 100%; margin-top: 1.25rem;"
        >
          <?= SvgIcon::render('calendar-check', 18) ?>
          <span>Choose Date &amp; Book</span>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="grid-2">
      <div class="gm-card">
        <h2 class="display-md" style="margin-bottom: 0.85rem;">Clinical Expertise &amp; Approach</h2>
        <p class="muted-text" style="font-size: 0.96rem; margin-bottom: 1.15rem;">
          <?= $e($doc['full_name']) ?> serves as <?= $e($doc['designation']) ?> at GM Hospitals, delivering
          evidence-based outpatient evaluations, inpatient admissions, and multidisciplinary
          surgical/medical management supported by our 24*7 laboratory, radiology, and
          critical care teams.
        </p>
        <?php if (is_array($specInfo)): ?>
          <h3 class="heading-sm" style="margin-bottom: 0.6rem;">Core Procedures in <?= $e($specInfo['short']) ?></h3>
          <ul class="check-list">
            <?php foreach ((array) ($specInfo['procedures'] ?? []) as $proc): ?>
              <li><?= $e($proc) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div class="gm-card">
        <h2 class="display-md" style="margin-bottom: 0.85rem;">Weekly OPD Availability Matrix</h2>
        <div class="gm-table-wrap gm-table-wrap-cards">
          <table class="gm-table gm-table-responsive tabular-nums">
            <thead>
              <tr>
                <th>Day</th>
                <th>Status</th>
                <th>OPD Hours</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($weekMap as [$shortD, $fullD]): ?>
                <?php $activeDay = str_contains(strtolower((string) $doc['available_days']), strtolower($shortD)); ?>
                <tr>
                  <td data-label="Day"><strong><?= $e($fullD) ?></strong></td>
                  <td data-label="Status">
                    <?php if ($activeDay): ?>
                      <span class="gm-badge gm-badge-solid">OPD Active</span>
                    <?php else: ?>
                      <span class="gm-badge gm-badge-dashed">Emergency / On-Call</span>
                    <?php endif; ?>
                  </td>
                  <td data-label="OPD Hours"><?= $activeDay ? $e($doc['timings_display']) : 'By Prior Emergency Call' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

