<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

/**
 * Renders the reusable filterable Hospital Photo Gallery and Video Tours sections.
 *
 * @param array<int, array<string, string>> $galleryItems
 */
function render_gallery_section(array $galleryItems, bool $isHomePreview = false, string $lang = 'en'): string
{
    if ($galleryItems === []) {
        return '';
    }

    $lang = Translator::normalize($lang);
    $e = static fn (mixed $v): string => ViewHelper::e($v);
    $url = static fn (string $p): string => ViewHelper::url($p);
    $asset = static fn (string $p): string => ViewHelper::asset($p);
    $t = static fn (string $k): string => Translator::t($k, $lang);

    $displayItems = $isHomePreview ? array_slice($galleryItems, 0, 4) : $galleryItems;

    $galCats = ['All'];
    foreach ($displayItems as $gi) {
        $gc = (string) ($gi['category'] ?? '');
        if ($gc !== '' && !in_array($gc, $galCats, true)) {
            $galCats[] = $gc;
        }
    }

    ob_start();
    ?>
    <section class="gm-section" id="<?= $isHomePreview ? 'hospital-gallery' : 'photo-gallery' ?>">
      <div class="gm-container">
        <div class="gm-reveal gm-reveal-up section-header" style="margin-bottom: 1.35rem;">
          <div class="section-header-copy">
            <span class="eyebrow" data-i18n="gal_eyebrow"><?= $e($t('gal_eyebrow')) ?></span>
            <h2 class="display-lg" data-i18n="gal_title"><?= $e($t('gal_title')) ?></h2>
            <p class="lead-text" data-i18n="gal_lead">
              <?= $e($t('gal_lead')) ?>
            </p>
          </div>
          <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
            <?php if ($isHomePreview): ?>
              <a href="<?= $e($url('/gallery')) ?>#video-gallery" class="btn btn-outline btn-sm">
                <?= SvgIcon::render('video', 15) ?>
                <span data-i18n="vid_tours_btn"><?= $e($t('vid_tours_btn')) ?></span>
              </a>
              <a href="<?= $e($url('/gallery')) ?>" class="btn btn-primary btn-sm">
                <span>Open Full Gallery (<?= count($galleryItems) ?>)</span>
                <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
              </a>
            <?php else: ?>
              <a href="#video-gallery" class="btn btn-primary btn-sm">
                <?= SvgIcon::render('video', 15) ?>
                <span>Jump to Video Tours</span>
              </a>
            <?php endif; ?>
          </div>
        </div>

        <?php if (!$isHomePreview): ?>
          <div class="gm-filter-bar" data-gallery-filters style="margin-bottom: 1.25rem;">
            <?php foreach ($galCats as $gc): ?>
              <button
                type="button"
                class="gm-chip <?= $gc === 'All' ? 'is-active' : '' ?>"
                data-gallery-cat="<?= $e($gc) ?>"
              >
                <?= $gc === 'All' ? ('All Photos (' . count($displayItems) . ')') : $e($gc) ?>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="gallery-grid" data-gallery-grid>
          <?php foreach ($displayItems as $gIdx => $gi): ?>
            <button
              type="button"
              class="gm-reveal gm-reveal-up gallery-card"
              style="transition-delay: <?= ($gIdx % 4) * 0.05 ?>s;"
              data-gallery-item="<?= $gIdx ?>"
              data-gallery-category="<?= $e($gi['category']) ?>"
            >
              <div class="gallery-media">
                <img
                  src="<?= $e($asset((string) $gi['image'])) ?>"
                  alt="<?= $e($gi['title']) ?>"
                  loading="lazy"
                />
                <span class="gallery-tag"><?= $e($gi['tag']) ?></span>
                <span class="gallery-zoom-badge" aria-hidden="true">
                  <?= SvgIcon::render('search', 15) ?>
                </span>
              </div>
              <div class="gallery-body">
                <div class="gallery-title"><?= $e($gi['title']) ?></div>
                <div class="gallery-sub"><?= $e($gi['caption']) ?></div>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

/**
 * Renders the dedicated Clinical & Campus Video Tours section with external links and inline modal playback.
 *
 * @param array<int, array<string, string>> $videos
 */
function render_video_gallery_section(array $videos, string $lang = 'en'): string
{
    if ($videos === []) {
        return '';
    }

    $lang = Translator::normalize($lang);
    $e = static fn (mixed $v): string => ViewHelper::e($v);
    $asset = static fn (string $p): string => ViewHelper::asset($p);
    $t = static fn (string $k): string => Translator::t($k, $lang);

    $vidCats = ['All'];
    foreach ($videos as $v) {
        $vc = (string) ($v['category'] ?? '');
        if ($vc !== '' && !in_array($vc, $vidCats, true)) {
            $vidCats[] = $vc;
        }
    }

    ob_start();
    ?>
    <section class="gm-section section-emerald bg-architectural-grid" id="video-gallery">
      <div class="gm-container">
        <div class="gm-reveal gm-reveal-up section-header" style="margin-bottom: 1.35rem;">
          <div class="section-header-copy">
            <span class="eyebrow">Clinical Video Walkthroughs</span>
            <h2 class="display-lg" data-i18n="vid_section_title"><?= $e($t('vid_section_title')) ?></h2>
            <p class="lead-text">
              Watch facility walkthroughs of our 24*7 Emergency wing, HEPA laminar-flow OTs, ICU telemetry, and diagnostics.
            </p>
          </div>
        </div>

        <div class="gm-filter-bar" data-video-filters style="margin-bottom: 1.25rem;">
          <?php foreach ($vidCats as $vc): ?>
            <button
              type="button"
              class="gm-chip <?= $vc === 'All' ? 'is-active' : '' ?>"
              data-video-cat="<?= $e($vc) ?>"
            >
              <?= $vc === 'All' ? ('All Videos (' . count($videos) . ')') : $e($vc) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="video-gallery-grid" data-video-grid>
          <?php foreach ($videos as $vIdx => $vid): ?>
            <article
              class="gm-reveal gm-reveal-up video-card"
              style="transition-delay: <?= ($vIdx % 3) * 0.05 ?>s;"
              data-video-category="<?= $e($vid['category']) ?>"
            >
              <a
                href="<?= $e($vid['video_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="video-thumb-link"
                data-video-trigger="<?= $vIdx ?>"
                aria-label="Play or open <?= $e($vid['title']) ?>"
              >
                <img
                  src="<?= $e($asset((string) $vid['poster'])) ?>"
                  alt="<?= $e($vid['title']) ?>"
                  loading="lazy"
                />
                <span class="video-code-tag"><?= $e($vid['code']) ?></span>
                <span class="video-duration-tag tabular-nums"><?= $e($vid['duration']) ?></span>
                <span class="video-play-btn" aria-hidden="true">
                  <?= SvgIcon::render('play', 20) ?>
                </span>
              </a>

              <div class="video-card-body">
                <div class="video-card-meta">
                  <span class="gm-badge gm-badge-tonal"><?= $e($vid['category']) ?></span>
                </div>
                <h3 class="video-card-title"><?= $e($vid['title']) ?></h3>
                <p class="video-card-caption"><?= $e($vid['caption']) ?></p>

                <div class="video-card-actions">
                  <a
                    href="<?= $e($vid['video_url']) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-primary btn-sm"
                    data-video-trigger="<?= $vIdx ?>"
                    style="flex: 1;"
                  >
                    <?= SvgIcon::render('play', 14) ?>
                    <span>Watch Video</span>
                  </a>
                  <a
                    href="<?= $e($vid['video_url']) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline btn-sm"
                    title="Open external video link"
                  >
                    <?= SvgIcon::render('arrow-up-right', 15) ?>
                  </a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
