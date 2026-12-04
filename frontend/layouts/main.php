<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

/** @var string $branch */
/** @var string $lang */
/** @var string $routePath */
/** @var string $pageTitle */
/** @var string $pageContent */
/** @var string|null $pageScript */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$specialties = $bootstrap['specialties'] ?? [];
$branches = $bootstrap['branches'] ?? [];
$hospital = $bootstrap['hospital'] ?? [
    'email' => 'wellness@gmhospitals.in',
    'motto' => 'Quality is never an accident. It is the result of planning, teamwork, and a commitment to excellence.',
    'hms_login_url' => 'http://localhost/GM_HMS/login.php',
];

$bInfo = $branches[$branch] ?? $branches['nagarabhavi'] ?? [
    'short_name' => 'Nagarabhavi',
    'landline' => '080 2301 1600',
    'landline_tel' => '+918023011600',
    'mobile' => '+91 99000 35235',
    'mobile_tel' => '+919900035235',
    'emergency_tel' => '+918023011600',
];

$navItems = [
    ['to' => '/', 'label' => $t('nav_home'), 'i18n' => 'nav_home', 'end' => true, 'hasMega' => false],
    ['to' => '/about', 'label' => $t('nav_about'), 'i18n' => 'nav_about', 'end' => false, 'hasMega' => false],
    ['to' => '/departments', 'label' => $t('nav_specialties'), 'i18n' => 'nav_specialties', 'end' => false, 'hasMega' => true],
    ['to' => '/doctors', 'label' => $t('nav_doctors'), 'i18n' => 'nav_doctors', 'end' => false, 'hasMega' => false],
    ['to' => '/facilities', 'label' => $t('nav_facilities'), 'i18n' => 'nav_facilities', 'end' => false, 'hasMega' => false],
    ['to' => '/gallery', 'label' => $t('nav_gallery'), 'i18n' => 'nav_gallery', 'end' => false, 'hasMega' => false],
    ['to' => '/patient-resources', 'label' => $t('nav_patient_guide'), 'i18n' => 'nav_patient_guide', 'end' => false, 'hasMega' => false],
    ['to' => '/contact', 'label' => $t('nav_contact'), 'i18n' => 'nav_contact', 'end' => false, 'hasMega' => false],
];

$isNavActive = static function (string $to, bool $exact) use ($routePath): bool {
    if ($exact) {
        return $routePath === $to;
    }
    return $routePath === $to || str_starts_with($routePath, $to . '/');
};
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#1ba6b1" />
  <title><?= $e($pageTitle) ?></title>
  <meta
    name="description"
    content="GM Hospitals (GM Group) offers 24*7 Emergency, ICU, Laminar-Flow Operation Theatres, Cardiology, Orthopaedics, Neurosciences, Urology, Maternity, Diagnostics, and Online Appointment Booking in West Bengaluru."
  />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&family=Noto+Sans+Kannada:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="<?= $e($asset('assets/css/tokens.css')) ?>" />
  <link rel="stylesheet" href="<?= $e($asset('assets/css/components.css')) ?>" />
  <link rel="stylesheet" href="<?= $e($asset('assets/css/pages.css')) ?>" />
  <link rel="stylesheet" href="<?= $e($asset('assets/css/motion.css')) ?>" />
</head>
<body>
  <!-- Scroll Progress Indicator -->
  <div class="gm-scroll-progress-track" aria-hidden="true">
    <div class="gm-scroll-progress-bar" id="gm-scroll-progress-bar"></div>
  </div>

  <!-- Top Utility & Global Multi-Branch Switcher -->
  <div class="gm-topbar">
    <div class="gm-container gm-topbar-inner">
      <div class="gm-topbar-left">
        <div class="branch-switcher" role="group" aria-label="Select GM Hospitals Campus">
          <span class="branch-switcher-label" data-i18n="campus_label"><?= $e($t('campus_label')) ?></span>
          <button
            type="button"
            class="branch-btn <?= $branch === 'nagarabhavi' ? 'is-active' : '' ?>"
            data-branch-switch="nagarabhavi"
            data-i18n="branch_nagarabhavi"
          >
            <?= $e($t('branch_nagarabhavi')) ?>
          </button>
          <button
            type="button"
            class="branch-btn <?= $branch === 'basaveshwaranagar' ? 'is-active' : '' ?>"
            data-branch-switch="basaveshwaranagar"
            data-i18n="branch_basaveshwaranagar"
          >
            <?= $e($t('branch_basaveshwaranagar')) ?>
          </button>
        </div>

        <a
          href="tel:<?= $e($bInfo['emergency_tel']) ?>"
          class="topbar-emergency tabular-nums"
          data-branch-emergency-link
        >
          <span class="pulse-dot-linen"></span>
          <span>
            <span class="topbar-er-prefix" data-i18n="er_prefix"><?= $e($t('er_prefix')) ?></span>
            <strong data-branch-landline><?= $e($bInfo['landline']) ?></strong>
          </span>
        </a>

        <div class="lang-switcher" role="group" aria-label="Language Switcher">
          <button
            type="button"
            class="lang-btn <?= $lang === 'en' ? 'is-active' : '' ?>"
            data-lang-switch="en"
            aria-pressed="<?= $lang === 'en' ? 'true' : 'false' ?>"
          >
            EN
          </button>
          <button
            type="button"
            class="lang-btn <?= $lang === 'kn' ? 'is-active' : '' ?>"
            data-lang-switch="kn"
            aria-pressed="<?= $lang === 'kn' ? 'true' : 'false' ?>"
          >
            ಕನ್ನಡ
          </button>
        </div>
      </div>

      <div class="gm-topbar-right">
        <a href="<?= $e($url('/patient-resources')) ?>#live-token" class="topbar-link">
          <?= SvgIcon::render('radio', 14) ?>
          <span data-i18n="topbar_live_token"><?= $e($t('topbar_live_token')) ?></span>
        </a>
        <span class="topbar-divider"></span>
        <a href="<?= $e($url('/facilities')) ?>#bed-availability" class="topbar-link">
          <?= SvgIcon::render('bed', 14) ?>
          <span data-i18n="topbar_live_beds"><?= $e($t('topbar_live_beds')) ?></span>
        </a>
        <span class="topbar-divider"></span>
        <a
          href="<?= $e($hospital['hms_login_url'] ?? 'http://localhost/GM_HMS/login.php') ?>"
          class="topbar-link"
          title="GM_HMS Clinical & Staff Console"
        >
          <?= SvgIcon::render('shield-check', 14) ?>
          <span data-i18n="topbar_staff_hms"><?= $e($t('topbar_staff_hms')) ?></span>
        </a>
      </div>
    </div>
  </div>

  <!-- Sticky Main Architectural Header -->
  <header class="gm-header" id="gm-header">
    <div class="gm-container gm-header-inner">
      <a href="<?= $e($url('/')) ?>" class="gm-brand" aria-label="GM Hospitals Home">
        <div class="gm-brand-crest">
          <img
            src="<?= $e($asset('assets/images/gm-logo.png')) ?>"
            alt="GM Hospitals Crest"
            width="46"
            height="46"
          />
        </div>
        <div class="gm-brand-text">
          <span class="gm-brand-title" data-i18n="brand_title"><?= $e($t('brand_title')) ?></span>
          <span class="gm-brand-sub" data-branch-subtitle><?= $e($bInfo['short_name']) ?> · Bengaluru</span>
        </div>
      </a>

      <nav class="gm-nav" aria-label="Primary Navigation">
        <?php foreach ($navItems as $idx => $item): ?>
          <?php $active = $isNavActive($item['to'], $item['end']); ?>
          <div
            class="gm-nav-item <?= $item['hasMega'] ? 'has-mega' : '' ?>"
            style="--nav-i: <?= $idx ?>;"
          >
            <a
              href="<?= $e($url($item['to'])) ?>"
              class="gm-nav-link <?= $active ? 'is-active' : '' ?>"
            >
              <span class="gm-nav-dot" aria-hidden="true"></span>
              <span class="gm-nav-label" data-i18n="<?= $e($item['i18n']) ?>"><?= $e($item['label']) ?></span>
              <?php if ($item['hasMega']): ?>
                <?= SvgIcon::render('chevron-down', 14, 'gm-nav-chevron') ?>
              <?php endif; ?>
            </a>

            <?php if ($item['hasMega']): ?>
              <div class="gm-megamenu" role="region" aria-label="Clinical Specialties">
                <div class="gm-megamenu-head">
                  <div>
                    <div class="heading-sm">
                      <?= count($specialties) ?: 16 ?> Clinical Specialties &amp; Units
                    </div>
                    <div class="muted-text" style="font-size: 0.8rem;">
                      Integrated multi-specialty medical, surgical, dental &amp; critical care
                    </div>
                  </div>
                  <a href="<?= $e($url('/departments')) ?>" class="btn btn-outline btn-sm">
                    <span>Explore All</span>
                    <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
                  </a>
                </div>
                <div class="gm-megamenu-grid">
                  <?php foreach (array_slice($specialties, 0, 12) as $spec): ?>
                    <a
                      href="<?= $e($url('/departments/' . $spec['slug'])) ?>"
                      class="gm-mega-item"
                    >
                      <div class="gm-mega-icon">
                        <?= SvgIcon::render((string) ($spec['icon'] ?? 'stethoscope'), 17) ?>
                      </div>
                      <div>
                        <div class="gm-mega-title"><?= $e($spec['short']) ?></div>
                        <div class="gm-mega-meta"><?= $e($spec['category']) ?></div>
                      </div>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </nav>

      <div class="gm-header-actions">
        <button
          type="button"
          class="gm-header-search-btn"
          data-open-search
          aria-label="Search Doctors, Specialties and Diagnostics"
        >
          <?= SvgIcon::render('search', 15, '', 'color: var(--c-emerald);') ?>
          <span class="gm-search-label" data-i18n="search_label"><?= $e($t('search_label')) ?></span>
        </button>
        <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-primary btn-sm gm-header-cta">
          <?= SvgIcon::render('calendar-plus', 16) ?>
          <span data-i18n="book_appointment"><?= $e($t('book_appointment')) ?></span>
        </a>
        <button
          type="button"
          class="gm-menu-toggle"
          id="gm-drawer-open"
          aria-label="Open Navigation Menu"
        >
          <?= SvgIcon::render('menu', 20) ?>
        </button>
      </div>
    </div>
  </header>

  <!-- Full-Screen Mobile Architectural Drawer -->
  <aside class="gm-mobile-drawer" id="gm-mobile-drawer" aria-hidden="true">
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <span class="gm-brand-title" style="color: var(--c-linen);" data-i18n="brand_title">
        <?= $e($t('brand_title')) ?>
      </span>
      <button type="button" class="btn btn-ghost-linen btn-sm" id="gm-drawer-close">
        <?= SvgIcon::render('x', 16) ?>
        <span data-i18n="close_label"><?= $e($t('close_label')) ?></span>
      </button>
    </div>

    <div class="gm-drawer-campus">
      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--linen-82);">
        <span data-i18n="active_campus_label"><?= $e($t('active_campus_label')) ?></span>
        <button
          type="button"
          id="gm-drawer-search"
          style="display: inline-flex; align-items: center; gap: 0.35rem; color: var(--c-linen); font-weight: 700;"
        >
          <?= SvgIcon::render('search', 14) ?>
          <span data-i18n="quick_search"><?= $e($t('quick_search')) ?></span>
        </button>
      </div>
      <div class="gm-drawer-campus-btns">
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $branch === 'nagarabhavi' ? 'is-active' : '' ?>"
          data-branch-switch="nagarabhavi"
          data-i18n="branch_nagarabhavi"
        >
          <?= $e($t('branch_nagarabhavi')) ?>
        </button>
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $branch === 'basaveshwaranagar' ? 'is-active' : '' ?>"
          data-branch-switch="basaveshwaranagar"
          data-i18n="branch_basaveshwaranagar"
        >
          <?= $e($t('branch_basaveshwaranagar')) ?>
        </button>
      </div>
      <div class="gm-drawer-campus-btns" style="margin-top: 0.15rem;">
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $lang === 'en' ? 'is-active' : '' ?>"
          data-lang-switch="en"
        >
          English (EN)
        </button>
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $lang === 'kn' ? 'is-active' : '' ?>"
          data-lang-switch="kn"
        >
          ಕನ್ನಡ (KN)
        </button>
      </div>
    </div>

    <nav class="gm-mobile-nav-links" aria-label="Mobile Navigation">
      <?php foreach ($navItems as $idx => $item): ?>
        <?php $active = $isNavActive($item['to'], $item['end']); ?>
        <a
          href="<?= $e($url($item['to'])) ?>"
          style="--nav-i: <?= $idx ?>;"
          class="gm-mobile-nav-pill <?= $active ? 'is-active' : '' ?>"
        >
          <span class="gm-mobile-nav-label" data-i18n="<?= $e($item['i18n']) ?>"><?= $e($item['label']) ?></span>
          <span class="gm-mobile-nav-arrow">
            <?= SvgIcon::render('arrow-up-right', 17) ?>
          </span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
      <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-linen btn-lg" style="width: 100%;">
        <?= SvgIcon::render('calendar-plus', 18) ?>
        <span data-i18n="book_opd_appointment"><?= $e($t('book_opd_appointment')) ?></span>
      </a>
      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.82rem; color: var(--linen-82);">
        <span><span data-i18n="er_prefix"><?= $e($t('er_prefix')) ?></span><span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
        <a href="<?= $e($hospital['hms_login_url'] ?? 'http://localhost/GM_HMS/login.php') ?>" style="text-decoration: underline;">
          Staff HMS
        </a>
      </div>
    </div>
  </aside>

  <!-- Persistent Mobile Quick-Action Dock -->
  <div class="gm-mobile-dock" role="navigation" aria-label="Mobile Quick Actions">
    <a href="tel:<?= $e($bInfo['emergency_tel']) ?>" class="gm-dock-item" data-branch-emergency-link>
      <?= SvgIcon::render('phone-call', 18) ?>
      <span data-i18n="dock_er"><?= $e($t('dock_er')) ?></span>
    </a>
    <a href="<?= $e($url('/doctors')) ?>" class="gm-dock-item">
      <?= SvgIcon::render('stethoscope', 18) ?>
      <span data-i18n="dock_doctors"><?= $e($t('dock_doctors')) ?></span>
    </a>
    <a href="<?= $e($url('/book-appointment')) ?>" class="gm-dock-item is-primary">
      <?= SvgIcon::render('calendar-check', 18) ?>
      <span data-i18n="dock_book"><?= $e($t('dock_book')) ?></span>
    </a>
    <a href="<?= $e($url('/contact')) ?>" class="gm-dock-item">
      <?= SvgIcon::render('map-pin', 18) ?>
      <span data-i18n="dock_locations"><?= $e($t('dock_locations')) ?></span>
    </a>
  </div>

  <!-- Animated Route Stage -->
  <main id="main-content">
    <div class="gm-route-stage">
      <?= $pageContent ?>
    </div>
  </main>

  <!-- Architectural Dual-Campus Footer -->
  <footer class="gm-footer">
    <div class="gm-container">
      <div class="gm-footer-branches">
        <?php foreach ($branches as $bSlug => $b): ?>
          <div class="gm-footer-branch-card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
              <span class="eyebrow"><?= $e($b['badge']) ?></span>
              <span class="gm-badge gm-badge-linen tabular-nums">
                <span class="pulse-dot"></span>
                <span>24*7 Emergency</span>
              </span>
            </div>
            <h3 class="heading-md" style="font-size: 1.35rem; color: var(--c-linen); margin-top: 0.25rem;">
              <?= $e($b['name']) ?>
            </h3>
            <p style="font-size: 0.9rem; color: var(--linen-82);"><?= $e($b['address']) ?></p>
            <div class="tabular-nums" style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.9rem; font-weight: 700; color: var(--c-linen); margin-top: 0.25rem;">
              <a href="tel:<?= $e($b['landline_tel']) ?>">☎ <?= $e($b['landline']) ?></a>
              <a href="tel:<?= $e($b['mobile_tel']) ?>">✆ <?= $e($b['mobile']) ?></a>
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 0.65rem; margin-top: 0.4rem;">
              <a href="<?= $e($b['directions_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost-linen btn-sm">
                <?= SvgIcon::render('map-pin', 15) ?>
                <span>Get Directions</span>
              </a>
              <a href="<?= $e($url('/book-appointment')) ?>?branch=<?= $e(rawurlencode((string) $bSlug)) ?>" class="btn btn-linen btn-sm">
                <?= SvgIcon::render('calendar-plus', 15) ?>
                <span>Book at <?= $e($b['short_name']) ?></span>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="gm-footer-grid">
        <div>
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
            <div class="gm-brand-crest">
              <img src="<?= $e($asset('assets/images/gm-logo.png')) ?>" alt="GM Hospitals Logo" width="46" height="46" />
            </div>
            <div>
              <div class="gm-brand-title" style="font-size: 1.45rem; color: var(--c-linen); line-height: 1.08;">
                GM Hospitals
              </div>
              <div style="font-size: 0.7rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--linen-72);">
                A Unit of GM Group · Since 1958
              </div>
            </div>
          </div>
          <p style="font-size: 0.9rem; color: var(--linen-72); max-width: 340px; margin-bottom: 1.15rem;">
            “<?= $e($hospital['motto'] ?? '') ?>”
          </p>
          <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
            <a href="mailto:<?= $e($hospital['email'] ?? 'wellness@gmhospitals.in') ?>" class="btn btn-ghost-linen btn-sm">
              <?= SvgIcon::render('mail', 15) ?>
              <span><?= $e($hospital['email'] ?? 'wellness@gmhospitals.in') ?></span>
            </a>
          </div>
        </div>

        <div>
          <div class="gm-footer-title" data-i18n="footer_coe"><?= $e($t('footer_coe')) ?></div>
          <ul class="gm-footer-links">
            <?php foreach (array_slice($specialties, 0, 7) as $spec): ?>
              <li>
                <a href="<?= $e($url('/departments/' . $spec['slug'])) ?>"><?= $e($spec['short']) ?></a>
              </li>
            <?php endforeach; ?>
            <li>
              <a href="<?= $e($url('/departments')) ?>">View All <?= count($specialties) ?: 16 ?> Specialties →</a>
            </li>
          </ul>
        </div>

        <div>
          <div class="gm-footer-title" data-i18n="footer_services"><?= $e($t('footer_services')) ?></div>
          <ul class="gm-footer-links">
            <li><a href="<?= $e($url('/book-appointment')) ?>">Book OPD Appointment</a></li>
            <li><a href="<?= $e($url('/doctors')) ?>">Find a Specialist Doctor</a></li>
            <li><a href="<?= $e($url('/services')) ?>#diagnostics-explorer">Diagnostic &amp; CT Catalog</a></li>
            <li><a href="<?= $e($url('/facilities')) ?>#bed-availability">Live Ward &amp; ICU Bed Status</a></li>
            <li><a href="<?= $e($url('/patient-resources')) ?>#live-token">Live OPD Token Tracker</a></li>
          </ul>
        </div>

        <div>
          <div class="gm-footer-title" data-i18n="footer_institution"><?= $e($t('footer_institution')) ?></div>
          <ul class="gm-footer-links">
            <li><a href="<?= $e($url('/about')) ?>">About GM Hospitals &amp; GM Group</a></li>
            <li><a href="<?= $e($url('/facilities')) ?>">Laminar-Flow OT &amp; ICU</a></li>
            <li><a href="<?= $e($url('/gallery')) ?>">Photo &amp; Video Gallery</a></li>
            <li><a href="<?= $e($url('/gallery')) ?>#video-gallery">Hospital Video Walkthroughs</a></li>
            <li><a href="<?= $e($url('/patient-resources')) ?>#insurance-desk">Cashless Insurance &amp; TPAs</a></li>
            <li><a href="<?= $e($url('/patient-resources')) ?>#patient-charter">Patient Rights &amp; Charter</a></li>
            <li><a href="<?= $e($url('/contact')) ?>">24*7 Emergency &amp; Locations</a></li>
            <li><a href="<?= $e($hospital['hms_login_url'] ?? 'http://localhost/GM_HMS/login.php') ?>">GM_HMS Staff &amp; Doctor Console ↗</a></li>
          </ul>
        </div>
      </div>

      <div class="gm-footer-bottom">
        <div>
          © <?= date('Y') ?> GM Hospitals (GM Healthcare · GM Group). All rights reserved.
        </div>
        <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
          <span>Nagarabhavi · Basaveshwaranagar, Bengaluru</span>
          <span>GM_HMS Connected · Clinical Microservices Architecture</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Quick Find & Scroll Top Bar -->
  <div class="gm-floating-quickbar no-print" id="gm-floating-quickbar">
    <button type="button" class="gm-quickbar-btn" data-open-search title="Quick Clinical Search">
      <?= SvgIcon::render('search', 16) ?>
      <span data-i18n="quick_find"><?= $e($t('quick_find')) ?></span>
    </button>
    <button type="button" class="gm-quickbar-top" id="gm-scroll-top-btn" aria-label="Scroll back to top" title="Back to top">
      ↑
    </button>
  </div>

  <!-- Global Search Modal -->
  <div
    class="gm-modal-backdrop"
    id="gm-search-modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-label="Search GM Hospitals Doctors, Specialties and Diagnostics"
  >
    <div class="gm-modal gm-search-modal">
      <div class="gm-search-modal-head">
        <?= SvgIcon::render('search', 20, '', 'color: var(--c-emerald);') ?>
        <input
          type="search"
          id="gm-search-modal-input"
          class="gm-search-modal-input"
          placeholder="Search doctors, specialties, symptoms (e.g. chest pain, knee), CT or lab tests…"
        />
        <button type="button" class="gm-chip" id="gm-search-modal-close">ESC</button>
      </div>
      <div class="gm-search-modal-body" id="gm-search-modal-body"></div>
    </div>
  </div>

  <!-- Global Gallery Lightbox Modal -->
  <div
    class="gm-modal-backdrop"
    id="gm-lightbox-backdrop"
    role="dialog"
    aria-modal="true"
    aria-label="Hospital Infrastructure Photo Preview"
  >
    <div class="gm-modal gm-lightbox-modal">
      <div class="gm-lightbox-stage">
        <img src="" alt="" id="gm-lightbox-img" />
      </div>
      <div class="gm-lightbox-footer">
        <div>
          <span class="tech-code-tag" id="gm-lightbox-tag">CLINICAL UNIT</span>
          <h3 class="heading-md" id="gm-lightbox-title" style="margin-top: 0.4rem;"></h3>
          <p class="muted-text" id="gm-lightbox-caption" style="margin-top: 0.15rem;"></p>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <button type="button" class="btn btn-outline btn-sm" id="gm-lightbox-prev" aria-label="Previous photo">
            <?= SvgIcon::render('chevron-left', 16) ?>
          </button>
          <button type="button" class="btn btn-outline btn-sm" id="gm-lightbox-next" aria-label="Next photo">
            <?= SvgIcon::render('chevron-right', 16) ?>
          </button>
          <button type="button" class="btn btn-primary btn-sm" id="gm-lightbox-close">
            <span>Close</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Global Gallery Video Player Modal -->
  <div
    class="gm-modal-backdrop"
    id="gm-video-backdrop"
    role="dialog"
    aria-modal="true"
    aria-label="Hospital Clinical Video Tour"
  >
    <div class="gm-modal gm-lightbox-modal">
      <div class="gm-video-stage" id="gm-video-stage"></div>
      <div class="gm-lightbox-footer">
        <div>
          <span class="tech-code-tag" id="gm-video-code">VID-01</span>
          <h3 class="heading-md" id="gm-video-title" style="margin-top: 0.4rem;"></h3>
          <p class="muted-text" id="gm-video-caption" style="margin-top: 0.15rem;"></p>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" id="gm-video-ext">
            <span>Open Link</span>
            <?= SvgIcon::render('arrow-up-right', 15) ?>
          </a>
          <button type="button" class="btn btn-primary btn-sm" id="gm-video-close">
            <span>Close</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Notification Stack -->
  <div class="gm-toast-stack" id="gm-toast-stack" aria-live="polite"></div>

  <!-- Hydrated Runtime Config & Bootstrap Payload -->
  <script>
    window.GM_CONFIG = <?= ViewHelper::jsonForScript([
        'basePath' => ViewHelper::basePath(),
        'apiBase' => ViewHelper::url('/api'),
        'branch' => $branch,
        'lang' => $lang,
        'route' => $routePath,
        'todayIst' => \GM\Shared\Helpers\BranchHelper::todayIsoIst(),
    ]) ?>;
    window.GM_I18N = <?= ViewHelper::jsonForScript(Translator::dictionary()) ?>;
    window.GM_BOOTSTRAP = <?= ViewHelper::jsonForScript($bootstrap) ?>;
  </script>
  <script src="<?= $e($asset('assets/js/icons.js')) ?>"></script>
  <script src="<?= $e($asset('assets/js/motion.js')) ?>"></script>
  <script src="<?= $e($asset('assets/js/core.js')) ?>"></script>
  <?php if ($pageScript !== null): ?>
    <script src="<?= $e($asset($pageScript)) ?>"></script>
  <?php endif; ?>
</body>
</html>

