<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
?>

<section class="gm-section">
  <div class="gm-container" style="text-align: center; max-width: 660px; padding-block: 3rem;">
    <span class="eyebrow">404 · Route Not Found</span>
    <h1 class="display-lg" style="margin-top: 1rem;">
      We couldn’t locate that clinical page.
    </h1>
    <p class="lead-text" style="margin-top: 1rem;">
      The link may have moved or been updated. Explore our departments, consult a specialist,
      or reach our 24*7 emergency desk directly.
    </p>
    <div style="display: flex; justify-content: center; gap: 0.85rem; flex-wrap: wrap; margin-top: 2rem;">
      <a href="<?= $e($url('/')) ?>" class="btn btn-primary btn-lg">
        <?= SvgIcon::render('home', 18) ?>
        <span>Return to Homepage</span>
      </a>
      <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-outline btn-lg">
        <?= SvgIcon::render('calendar-plus', 18) ?>
        <span>Book Appointment</span>
      </a>
    </div>
  </div>
</section>

