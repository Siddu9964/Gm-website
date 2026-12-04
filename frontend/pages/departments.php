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
$t = static fn (string $k): string => Translator::t($k, $lang);

$specialties = $bootstrap['specialties'] ?? [];
$categories = [];
foreach ($specialties as $s) {
    $cat = (string) ($s['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Departments &amp; Specialties</span>
    </nav>

    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow"><?= count($specialties) ?: 16 ?> Clinical Specialties &amp; Units</span>
        <h1 class="display-xl" style="margin-top: 0.9rem;" data-i18n="depts_title">
          <?= $e($t('depts_title')) ?>
        </h1>
      </div>
      <p class="lead-text">
        Every clinical department at GM Hospitals works collaboratively with 24*7 diagnostics,
        critical care intensivists, HEPA laminar-flow theatres, and specialized nursing teams.
      </p>
    </div>

    <div
      class="gm-reveal gm-reveal-up gm-card"
      style="margin-top: 2rem; padding: 1.15rem 1.35rem; flex-direction: row; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between; transition-delay: 0.08s;"
    >
      <div class="gm-filter-bar" id="dept-cat-filters">
        <button type="button" class="gm-chip is-active" data-dept-filter="all">
          All (<?= count($specialties) ?>)
        </button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" class="gm-chip" data-dept-filter="<?= $e($cat) ?>">
            <?= $e($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="gm-toolbar-controls">
        <div class="gm-toolbar-search">
          <input
            type="search"
            id="dept-search-input"
            class="gm-input"
            placeholder="Search specialty, condition or procedure…"
          />
        </div>
        <div class="dept-view-toggle" role="group" aria-label="Directory View Mode">
          <button type="button" class="dept-view-btn is-active" data-dept-view="editorial">
            Editorial Rows
          </button>
          <button type="button" class="dept-view-btn" data-dept-view="interactive">
            Split Explorer
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container" id="dept-directory-container">
    <div class="dept-editorial-list">
      <?php foreach ($specialties as $idx => $spec): ?>
        <div class="gm-reveal gm-reveal-up" style="transition-delay: <?= ($idx % 4) * 0.04 ?>s;">
          <article class="gm-spotlight-card dept-editorial-row">
            <div class="dept-editorial-index tabular-nums">
              <span class="dept-editorial-num"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <div class="gm-icon-box" style="width: 40px; height: 40px; border-radius: 11px;">
                <?= SvgIcon::render((string) ($spec['icon'] ?? 'stethoscope'), 20) ?>
              </div>
            </div>

            <div>
              <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; margin-bottom: 0.45rem;">
                <span class="tech-code-tag"><?= $e($spec['code'] ?? ('DEPT-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT))) ?></span>
                <span class="gm-badge gm-badge-tonal"><?= $e($spec['category']) ?></span>
                <span class="muted-text" style="font-size: 0.76rem; font-weight: 700;"><?= $e($spec['floor']) ?></span>
              </div>
              <h2 class="display-md" style="font-size: 1.6rem;">
                <a href="<?= $e($url('/departments/' . $spec['slug'])) ?>"><?= $e($spec['name']) ?></a>
              </h2>
              <p class="muted-text" style="margin-top: 0.35rem; font-size: 0.9rem;"><?= $e($spec['tagline']) ?></p>
            </div>

            <div class="dept-editorial-procs">
              <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.09em; color: var(--ink-muted); margin-bottom: 0.5rem;">
                Key Procedures &amp; Treatments
              </div>
              <div class="dept-proc-chips">
                <?php foreach (array_slice((array) ($spec['procedures'] ?? []), 0, 4) as $proc): ?>
                  <span class="dept-proc-chip"><?= $e($proc) ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="dept-editorial-actions">
              <a href="<?= $e($url('/book-appointment')) ?>?specialty=<?= $e(rawurlencode((string) $spec['slug'])) ?>" class="btn btn-primary btn-sm">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book OPD</span>
              </a>
              <a href="<?= $e($url('/departments/' . $spec['slug'])) ?>" class="btn btn-outline btn-sm">
                <span>View Details</span>
                <?= SvgIcon::render('arrow-up-right', 15) ?>
              </a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

