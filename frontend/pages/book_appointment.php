<?php

declare(strict_types=1);

use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;

/** @var string $branch */
/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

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
        <span class="eyebrow" data-i18n="book_eyebrow"><?= $e($t('book_eyebrow')) ?></span>
        <h1 class="display-lg" style="margin-top: 0.75rem;" data-i18n="book_title">
          <?= $e($t('book_title')) ?>
        </h1>
      </div>
      <p class="muted-text" style="font-size: 1rem;" data-i18n="book_lead">
        <?= $e($t('book_lead')) ?>
      </p>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 2.25rem;">
  <div class="gm-container">
    <div class="wizard-stepper no-print" id="wizard-stepper">
      <div class="wizard-step-indicator is-active" data-step-ind="1">
        <span class="wizard-step-num">1</span>
        <span data-i18n="wiz_step_1"><?= $e($t('wiz_step_1')) ?></span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="2">
        <span class="wizard-step-num">2</span>
        <span data-i18n="wiz_step_2"><?= $e($t('wiz_step_2')) ?></span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="3">
        <span class="wizard-step-num">3</span>
        <span data-i18n="wiz_step_3"><?= $e($t('wiz_step_3')) ?></span>
      </div>
      <div class="wizard-step-indicator" data-step-ind="4">
        <span class="wizard-step-num">4</span>
        <span data-i18n="wiz_step_4"><?= $e($t('wiz_step_4')) ?></span>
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
        <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--linen-72);" data-i18n="wiz_summary_title">
          <?= $e($t('wiz_summary_title')) ?>
        </div>
        <h3 class="serif-display" style="font-size: 1.85rem; color: var(--c-linen); margin-top: 0.25rem;" id="wiz-sum-branch">
          <?= $e($branchLabel) ?>
        </h3>

        <div style="display: flex; flex-direction: column; gap: 0.85rem; margin-top: 1.25rem; padding-top: 1.1rem; border-top: 1px solid var(--linen-22); font-size: 0.88rem;">
          <div>
            <div style="color: var(--linen-72); font-size: 0.75rem;" data-i18n="wiz_consultant"><?= $e($t('wiz_consultant')) ?></div>
            <strong style="color: var(--c-linen); font-size: 1rem;" id="wiz-sum-doctor" data-i18n="wiz_select_specialist"><?= $e($t('wiz_select_specialist')) ?></strong>
            <div style="color: var(--linen-72); font-size: 0.8rem; display: none;" id="wiz-sum-doctor-meta"></div>
          </div>
          <div class="tabular-nums">
            <div style="color: var(--linen-72); font-size: 0.75rem;" data-i18n="wiz_datetime"><?= $e($t('wiz_datetime')) ?></div>
            <strong style="color: var(--c-linen);" id="wiz-sum-datetime"><?= $e($initDate) ?> · Pick a slot</strong>
          </div>
          <div class="tabular-nums" style="display: flex; justify-content: space-between; padding-top: 0.85rem; border-top: 1px solid var(--linen-22);">
            <span style="color: var(--linen-72);" data-i18n="wiz_fee"><?= $e($t('wiz_fee')) ?></span>
            <strong style="color: var(--c-linen); font-size: 1.15rem;" id="wiz-sum-fee">—</strong>
          </div>
        </div>

        <p style="font-size: 0.78rem; color: var(--linen-72); margin-top: 1.15rem;" data-i18n="wiz_surcharge_note">
          <?= $e($t('wiz_surcharge_note')) ?>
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

