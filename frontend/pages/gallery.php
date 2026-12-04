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
$t = static fn (string $k): string => Translator::t($k, $lang);

$galleryItems = $bootstrap['gallery'] ?? [];
$galleryVideos = $bootstrap['gallery_videos'] ?? [];
$bInfo = $bootstrap['branches'][$branch] ?? ['short_name' => 'Nagarabhavi'];
?>

<section class="gm-page-hero bg-architectural-grid" style="padding-block: 2.35rem;">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Hospital Photo &amp; Video Gallery</span>
    </nav>

    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow">Campus &amp; Clinical Media · <span data-branch-short><?= $e($bInfo['short_name']) ?></span></span>
        <h1 class="display-xl" style="margin-top: 0.85rem;" data-i18n="gallery_page_title">
          <?= $e($t('gallery_page_title')) ?>
        </h1>
      </div>
      <div style="display: flex; flex-direction: column; gap: 0.9rem; align-items: flex-start;">
        <p class="lead-text">
          Browse high-resolution photographs and guided video walkthroughs of our surgical suites, ICUs, diagnostics, and patient rooms.
        </p>
        <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
          <a href="#photo-gallery" class="btn btn-primary btn-sm">
            <?= SvgIcon::render('scan-line', 15) ?>
            <span>Photos (<?= count($galleryItems) ?>)</span>
          </a>
          <a href="#video-gallery" class="btn btn-outline btn-sm">
            <?= SvgIcon::render('video', 15) ?>
            <span>Video Tours (<?= count($galleryVideos) ?>)</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?= render_gallery_section($galleryItems, false, $lang) ?>

<?= render_video_gallery_section($galleryVideos, $lang) ?>

