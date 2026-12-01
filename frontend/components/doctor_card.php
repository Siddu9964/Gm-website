<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

/**
 * Renders a reusable Specialist Doctor Card in either 'executive' (default) or 'banner' layout.
 *
 * @param array<string, mixed> $doc
 */
function render_doctor_card(array $doc, string $variant = 'executive'): string
{
    $e = static fn (mixed $v): string => ViewHelper::e($v);
    $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    $isAvail = strtolower((string) ($doc['availability'] ?? '')) === 'available';
    $daysLower = strtolower((string) ($doc['available_days'] ?? ''));

    $doctorId = (string) ($doc['doctor_id'] ?? '');
    $profileUrl = ViewHelper::url('/doctors/' . rawurlencode($doctorId));
    $bookUrl = ViewHelper::url('/book-appointment') . '?doctor_id=' . rawurlencode($doctorId);
    $photoUrl = !empty($doc['photo_url']) ? ViewHelper::asset((string) $doc['photo_url']) : null;
    $fee = (int) round((float) ($doc['consultation_fee'] ?? 500));

    ob_start();
    if ($variant === 'banner') {
        ?>
        <article class="gm-spotlight-card doc-banner-card">
          <div class="doc-banner-head bg-architectural-grid">
            <span class="doc-banner-spec"><?= $e($doc['specialization'] ?? '') ?></span>
            <span class="doc-banner-status <?= $isAvail ? 'is-online' : '' ?>">
              <span class="<?= $isAvail ? 'pulse-dot' : '' ?>"></span>
              <span><?= $isAvail ? 'Available' : 'OPD' ?></span>
            </span>
          </div>

          <div class="doc-banner-avatar-row">
            <a href="<?= $e($profileUrl) ?>" class="doc-banner-avatar" aria-label="<?= $e($doc['full_name'] ?? '') ?>">
              <?php if ($photoUrl !== null): ?>
                <img src="<?= $e($photoUrl) ?>" alt="<?= $e($doc['full_name'] ?? '') ?>" loading="lazy" />
              <?php else: ?>
                <span><?= $e($doc['initials'] ?? 'GM') ?></span>
              <?php endif; ?>
            </a>
            <span class="gm-badge gm-badge-tonal tabular-nums">
              <?= $e((string) ($doc['experience_years'] ?? 12)) ?>+ Yrs Experience
            </span>
          </div>

          <div class="doc-banner-body">
            <h3 class="doc-banner-name">
              <a href="<?= $e($profileUrl) ?>"><?= $e($doc['full_name'] ?? '') ?></a>
            </h3>
            <p class="doc-banner-qual"><?= $e($doc['qualification'] ?? '') ?></p>

            <div class="doc-banner-metrics tabular-nums">
              <div>
                <span>Timings</span>
                <strong><?= $e($doc['timings_display'] ?? '') ?></strong>
              </div>
              <div>
                <span>Chamber</span>
                <strong><?= $e($doc['room_number'] ?? '') ?></strong>
              </div>
              <div>
                <span>OPD Fee</span>
                <strong>₹<?= $fee ?></strong>
              </div>
            </div>

            <div class="doc-exec-days" style="margin-top: 0.75rem;">
              <?php foreach ($weekDays as $d): ?>
                <?php $on = str_contains($daysLower, strtolower($d)); ?>
                <span class="doc-day-chip <?= $on ? 'is-on' : '' ?>"><?= $e($d) ?></span>
              <?php endforeach; ?>
            </div>

            <div class="doc-banner-actions">
              <a href="<?= $e($bookUrl) ?>" class="btn btn-primary btn-sm" style="flex: 1;">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book Appointment</span>
              </a>
              <a href="<?= $e($profileUrl) ?>" class="btn btn-outline btn-sm">
                <span>Profile</span>
              </a>
            </div>
          </div>
        </article>
        <?php
    } else {
        ?>
        <article class="gm-spotlight-card doc-exec-card">
          <div class="doc-exec-media bg-architectural-grid">
            <a href="<?= $e($profileUrl) ?>" class="doc-exec-avatar" aria-label="<?= $e($doc['full_name'] ?? '') ?>">
              <?php if ($photoUrl !== null): ?>
                <img src="<?= $e($photoUrl) ?>" alt="<?= $e($doc['full_name'] ?? '') ?>" loading="lazy" />
              <?php else: ?>
                <span class="doc-exec-initials"><?= $e($doc['initials'] ?? 'GM') ?></span>
              <?php endif; ?>
            </a>
            <span class="doc-exec-exp tabular-nums"><?= $e((string) ($doc['experience_years'] ?? 12)) ?>+ Yrs Exp</span>
          </div>

          <div class="doc-exec-main">
            <div class="doc-exec-top-tags">
              <span class="doc-exec-spec-pill">
                <?= SvgIcon::render('stethoscope', 13, '', 'color: var(--c-emerald); flex-shrink: 0;') ?>
                <span><?= $e($doc['specialization'] ?? '') ?></span>
              </span>

              <span class="doc-exec-status <?= $isAvail ? 'is-online' : '' ?>">
                <?php if ($isAvail): ?>
                  <span class="pulse-dot-linen"></span>
                <?php endif; ?>
                <span><?= $isAvail ? 'Available Today' : 'Scheduled OPD' ?></span>
              </span>
            </div>

            <h3 class="doc-exec-name">
              <a href="<?= $e($profileUrl) ?>"><?= $e($doc['full_name'] ?? '') ?></a>
            </h3>

            <p class="doc-exec-qual"><?= $e($doc['qualification'] ?? '') ?></p>

            <div class="doc-exec-schedule tabular-nums">
              <div class="doc-exec-hours">
                <?= SvgIcon::render('calendar', 14, '', 'color: var(--c-emerald); flex-shrink: 0;') ?>
                <span>OPD:</span>
                <strong><?= $e($doc['timings_display'] ?? '') ?></strong>
              </div>

              <div class="doc-exec-days" aria-label="OPD Days: <?= $e($doc['available_days'] ?? '') ?>">
                <?php foreach ($weekDays as $d): ?>
                  <?php $on = str_contains($daysLower, strtolower($d)); ?>
                  <span class="doc-day-chip <?= $on ? 'is-on' : '' ?>"><?= $e($d) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="doc-exec-aside tabular-nums">
            <div class="doc-exec-fee-block">
              <span class="doc-exec-fee-label">Consultation Fee</span>
              <div class="doc-exec-fee-value">₹<?= $fee ?></div>
              <span class="doc-exec-room">Chamber: <?= $e($doc['room_number'] ?? '') ?></span>
            </div>

            <div class="doc-exec-cta-col">
              <a href="<?= $e($bookUrl) ?>" class="btn btn-primary btn-sm" style="width: 100%;">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book Slot</span>
              </a>
              <a href="<?= $e($profileUrl) ?>" class="btn btn-outline btn-sm" style="width: 100%;">
                <span>View Profile</span>
                <?= SvgIcon::render('arrow-up-right', 14) ?>
              </a>
            </div>
          </div>
        </article>
        <?php
    }

    return (string) ob_get_clean();
}

