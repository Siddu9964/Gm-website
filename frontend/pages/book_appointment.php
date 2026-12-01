<?php

declare(strict_types=1);

use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Helpers\ViewHelper;

/** @var string $branch */
/** @var array<string, mixed> $bootstrap */

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);

$today = BranchHelper::todayIsoIst();
$initBranch = BranchHelper::normalize((string) ($_GET['branch'] ?? $branch));
$initSpecialty = (string) ($_GET['specialty'] ?? '');
$initDoctorId = (string) ($_GET['doctor_id'] ?? '');
$rawDate = (string) ($_GET['date'] ?? '');
$initDate = ($rawDate !== '' && $rawDate >= $today) ? $rawDate : $today;
$initTime = (string) ($_GET['time'] ?? '');
$initReason = (string) ($_GET['reason'] ?? '');

$branchLabel = $initBranch === 'basaveshwaranagar'
    ? 'GM Hospitals — Basaveshwaranagar'
    : 'GM Hospitals — Nagarabhavi';
?>

<section class="gm-page-hero bg-architectural-grid" style="padding-block: 2.5rem;">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Book OPD Appointment</span>
    </nav>
    <div class="page-hero-split">
      <div>
        <span class="eyebrow">Direct GM_HMS MySQL Appointment Engine</span>
        <h1 class="display-lg" style="margin-top: 0.75rem;">
          Schedule your specialist consultation.
        </h1>
      </div>
      <p class="muted-text" style="font-size: 1rem;">
        Real-time OPD slot verification, existing family profile lookup, and instant queue
        token generation—pay conveniently at the hospital desk.
      </p>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 2.25rem;">
  <div class="gm-container">
    <div class="wizard-stepper no-print" id="wizard-stepper">
      <div class="wizard-step-indicator is-active" data-step-ind="1">
        <span class="wizard-step-num">1</span>
        <span>Campus &amp; Doctor</span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="2">
        <span class="wizard-step-num">2</span>
        <span>Date &amp; Time Slot</span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="3">
        <span class="wizard-step-num">3</span>
        <span>Patient Details</span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="4">
        <span class="wizard-step-num">4</span>
        <span>OPD Token Pass</span>
      </div>
    </div>

    <div class="wizard-shell">
      <div class="gm-card" style="padding: clamp(1.5rem,3vw,2.35rem);" id="wizard-stage">
        <div class="grid-2" style="gap: 1rem;">
          <div class="gm-skeleton" style="height: 150px;"></div>
          <div class="gm-skeleton" style="height: 150px;"></div>
        </div>
      </div>

      <aside class="booking-summary-card no-print">
        <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--linen-72);">
          Appointment Summary
        </div>
        <h3 class="serif-display" style="font-size: 1.85rem; color: var(--c-linen); margin-top: 0.25rem;" id="wiz-sum-branch">
          <?= $e($branchLabel) ?>
        </h3>

        <div style="display: flex; flex-direction: column; gap: 0.85rem; margin-top: 1.25rem; padding-top: 1.1rem; border-top: 1px solid var(--linen-22); font-size: 0.88rem;">
          <div>
            <div style="color: var(--linen-72); font-size: 0.75rem;">Consultant</div>
            <strong style="color: var(--c-linen); font-size: 1rem;" id="wiz-sum-doctor">Select a specialist</strong>
            <div style="color: var(--linen-72); font-size: 0.8rem; display: none;" id="wiz-sum-doctor-meta"></div>
          </div>
          <div class="tabular-nums">
            <div style="color: var(--linen-72); font-size: 0.75rem;">Date &amp; Time Slot</div>
            <strong style="color: var(--c-linen);" id="wiz-sum-datetime"><?= $e($initDate) ?> · Pick a slot</strong>
          </div>
          <div class="tabular-nums" style="display: flex; justify-content: space-between; padding-top: 0.85rem; border-top: 1px solid var(--linen-22);">
            <span style="color: var(--linen-72);">Consultation Fee</span>
            <strong style="color: var(--c-linen); font-size: 1.15rem;" id="wiz-sum-fee">—</strong>
          </div>
        </div>

        <p style="font-size: 0.78rem; color: var(--linen-72); margin-top: 1.15rem;">
          ✦ Zero online booking surcharge. Pay via Cash, UPI, Card, or TPA desk upon arrival.
        </p>
      </aside>
    </div>
  </div>
</section>

<script>
  window.GM_BOOKING_INIT = <?= ViewHelper::jsonForScript([
      'branch' => $initBranch,
      'specialty' => $initSpecialty,
      'doctor_id' => $initDoctorId,
      'date' => $initDate,
      'time' => $initTime,
      'reason' => $initReason,
      'today' => $today,
  ]) ?>;
</script>

