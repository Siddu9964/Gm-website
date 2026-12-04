<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;

require_once GMW_ROOT . DIRECTORY_SEPARATOR . 'frontend' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'doctor_card.php';

/** @var string $branch */
/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$allDoctors = $bootstrap['doctors'] ?? [];
$specialties = $bootstrap['specialties'] ?? [];
$bInfo = $bootstrap['branches'][$branch] ?? ['short_name' => 'Nagarabhavi'];

$initSearch = (string) ($_GET['search'] ?? '');
$initSpec = (string) ($_GET['specialty'] ?? '');
$initDay = (string) ($_GET['day'] ?? '');

$availableCount = count(array_filter(
    $allDoctors,
    static fn (array $d): bool => strtolower((string) ($d['availability'] ?? '')) === 'available'
));

$weekdays = [
    ['Mon', 'Monday'],
    ['Tue', 'Tuesday'],
    ['Wed', 'Wednesday'],
    ['Thu', 'Thursday'],
    ['Fri', 'Friday'],
    ['Sat', 'Saturday'],
];

$quickSpecs = [
    ['', 'All'],
    ['cardiology', 'Cardiology'],
    ['orthopedics', 'Orthopaedics'],
    ['general-laparoscopic-surgery', 'Surgery'],
    ['obstetrics-gynecology', 'OBG'],
    ['internal-medicine-diabetology', 'Medicine'],
];
?>

<section class="gm-page-hero bg-architectural-grid" style="padding-block: 2.5rem;">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Doctors &amp; Consultants</span>
    </nav>

    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow">Live Specialist Roster · <span data-branch-short><?= $e($bInfo['short_name']) ?></span> Campus</span>
        <h1 class="display-lg" style="margin-top: 0.8rem;" data-i18n="doctors_title">
          <?= $e($t('doctors_title')) ?>
        </h1>
      </div>
      <p class="muted-text" style="font-size: 0.98rem;">
        Browse compact, transparent doctor profiles—compare OPD hours, active days, chamber
        numbers, and consultation fees at a glance.
      </p>
    </div>

    <div class="gm-reveal gm-reveal-up gm-card" style="margin-top: 1.65rem; padding: 1.15rem 1.25rem; gap: 0.95rem; transition-delay: 0.06s;">
      <div class="grid-4" style="align-items: end; gap: 0.9rem;">
        <div class="gm-field">
          <label class="gm-label" for="doc-q">Search Doctor or Qualification</label>
          <input
            type="search"
            id="doc-q"
            value="<?= $e($initSearch) ?>"
            class="gm-input"
            placeholder="e.g. Dr. Ramesh, Cardiology, MS…"
          />
        </div>
        <div class="gm-field">
          <label class="gm-label" for="doc-spec">Department / Specialty</label>
          <select id="doc-spec" class="gm-select">
            <option value="">All Departments (<?= count($allDoctors) ?>)</option>
            <?php foreach ($specialties as $sp): ?>
              <option value="<?= $e($sp['slug']) ?>" <?= $initSpec === $sp['slug'] ? 'selected' : '' ?>>
                <?= $e($sp['short']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="gm-field">
          <label class="gm-label" for="doc-day">OPD Day</label>
          <select id="doc-day" class="gm-select">
            <option value="">Any Day</option>
            <?php foreach ($weekdays as [$k, $lbl]): ?>
              <option value="<?= $e($k) ?>" <?= $initDay === $k ? 'selected' : '' ?>><?= $e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
          <button
            type="button"
            id="doc-avail-toggle"
            class="btn btn-outline tabular-nums"
            style="flex: 1; height: 44px; padding-inline: 0.85rem;"
          >
            <span class="pulse-dot"></span>
            <span id="doc-avail-label">Available (<?= $availableCount ?>)</span>
          </button>
          <button type="button" id="doc-reset-btn" class="btn btn-outline" style="height: 44px; padding-inline: 0.9rem;">
            Reset
          </button>
        </div>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.65rem; padding-top: 0.75rem; border-top: 1px solid var(--emerald-10); font-size: 0.8rem;">
        <span class="muted-text tabular-nums" id="doc-results-summary">
          Showing <strong style="color: var(--c-black);"><?= count($allDoctors) ?></strong> of <?= count($allDoctors) ?> specialists at <strong><?= $e($bInfo['short_name']) ?></strong>
        </span>
        <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap; max-width: 100%;">
          <div class="gm-filter-bar" id="doc-quick-chips">
            <?php foreach ($quickSpecs as [$slug, $label]): ?>
              <button
                type="button"
                class="gm-chip <?= $initSpec === $slug ? 'is-active' : '' ?>"
                style="padding: 0.28rem 0.72rem; font-size: 0.75rem;"
                data-doc-spec-chip="<?= $e($slug) ?>"
              >
                <?= $e($label) ?>
              </button>
            <?php endforeach; ?>
          </div>

          <div class="dept-view-toggle" role="group" aria-label="Doctor Card Layout">
            <button type="button" class="dept-view-btn is-active" data-doc-view="executive">
              Executive Pass
            </button>
            <button type="button" class="dept-view-btn" data-doc-view="banner">
              Banner Cards
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 2.25rem;">
  <div class="gm-container" id="doctors-directory-container">
    <div class="doc-exec-grid">
      <?php foreach ($allDoctors as $idx => $doc): ?>
        <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= ($idx % 4) * 0.04 ?>s;">
          <div style="width: 100%; display: flex;">
            <?= render_doctor_card($doc, 'executive') ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

