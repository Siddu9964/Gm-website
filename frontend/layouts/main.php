<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\Icons\SvgIcon;

/** @var string $branch */
/** @var string $routePath */
/** @var string $pageTitle */
/** @var string $pageContent */
/** @var string|null $pageScript */
/** @var array<string, mixed> $bootstrap */

$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$asset = static fn (string $p): string => ViewHelper::asset($p);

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
    ['to' => '/', 'label' => 'Home', 'end' => true, 'hasMega' => false],
    ['to' => '/about', 'label' => 'About', 'end' => false, 'hasMega' => false],
    ['to' => '/departments', 'label' => 'Specialties', 'end' => false, 'hasMega' => true],
    ['to' => '/doctors', 'label' => 'Doctors', 'end' => false, 'hasMega' => false],
    ['to' => '/facilities', 'label' => 'Facilities', 'end' => false, 'hasMega' => false],
    ['to' => '/services', 'label' => 'Services', 'end' => false, 'hasMega' => false],
    ['to' => '/patient-resources', 'label' => 'Patient Guide', 'end' => false, 'hasMega' => false],
    ['to' => '/contact', 'label' => 'Contact', 'end' => false, 'hasMega' => false],
];

$isNavActive = static function (string $to, bool $exact) use ($routePath): bool {
    if ($exact) {
        return $routePath === $to;
    }
    return $routePath === $to || str_starts_with($routePath, $to . '/');
};
?>
<!DOCTYPE html>
<html lang="en">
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
    href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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
          <span class="branch-switcher-label">Campus:</span>
          <button
            type="button"
            class="branch-btn <?= $branch === 'nagarabhavi' ? 'is-active' : '' ?>"
            data-branch-switch="nagarabhavi"
          >
            Nagarabhavi
          </button>
          <button
            type="button"
            class="branch-btn <?= $branch === 'basaveshwaranagar' ? 'is-active' : '' ?>"
            data-branch-switch="basaveshwaranagar"
          >
            Basaveshwaranagar
          </button>
        </div>

        <a
          href="tel:<?= $e($bInfo['emergency_tel']) ?>"
          class="topbar-emergency tabular-nums"
          data-branch-emergency-link
        >
          <span class="pulse-dot-linen"></span>
          <span>
            <span class="topbar-er-prefix">24*7 Emergency: </span>
            <strong data-branch-landline><?= $e($bInfo['landline']) ?></strong>
          </span>
        </a>
      </div>

      <div class="gm-topbar-right">
        <a href="<?= $e($url('/patient-resources')) ?>#live-token" class="topbar-link">
          <?= SvgIcon::render('radio', 14) ?>
          <span>Live OPD Token</span>
        </a>
        <span class="topbar-divider"></span>
        <a href="<?= $e($url('/facilities')) ?>#bed-availability" class="topbar-link">
          <?= SvgIcon::render('bed', 14) ?>
          <span>Live Bed Status</span>
        </a>
        <span class="topbar-divider"></span>
        <a
          href="<?= $e($hospital['hms_login_url'] ?? 'http://localhost/GM_HMS/login.php') ?>"
          class="topbar-link"
          title="GM_HMS Clinical & Staff Console"
        >
          <?= SvgIcon::render('shield-check', 14) ?>
          <span>Staff HMS Login</span>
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
          <span class="gm-brand-title">GM Hospitals</span>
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
              <span class="gm-nav-label"><?= $e($item['label']) ?></span>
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
          <span class="gm-search-label">Search</span>
          <span class="gm-kbd-hint">Ctrl K</span>
        </button>
        <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-primary btn-sm gm-header-cta">
          <?= SvgIcon::render('calendar-plus', 16) ?>
          <span>Book Appointment</span>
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
      <span class="serif-display" style="font-size: 1.7rem; color: var(--c-linen);">
        GM Hospitals
      </span>
      <button type="button" class="btn btn-ghost-linen btn-sm" id="gm-drawer-close">
        <?= SvgIcon::render('x', 16) ?>
        <span>Close</span>
      </button>
    </div>

    <div class="gm-drawer-campus">
      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--linen-82);">
        <span>Active Hospital Campus</span>
        <button
          type="button"
          id="gm-drawer-search"
          style="display: inline-flex; align-items: center; gap: 0.35rem; color: var(--c-linen); font-weight: 700;"
        >
          <?= SvgIcon::render('search', 14) ?>
          <span>Quick Search</span>
        </button>
      </div>
      <div class="gm-drawer-campus-btns">
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $branch === 'nagarabhavi' ? 'is-active' : '' ?>"
          data-branch-switch="nagarabhavi"
        >
          Nagarabhavi
        </button>
        <button
          type="button"
          class="gm-drawer-campus-btn <?= $branch === 'basaveshwaranagar' ? 'is-active' : '' ?>"
          data-branch-switch="basaveshwaranagar"
        >
          Basaveshwaranagar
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
          <span class="gm-mobile-nav-label"><?= $e($item['label']) ?></span>
          <span class="gm-mobile-nav-arrow">
            <?= SvgIcon::render('arrow-up-right', 17) ?>
          </span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
      <a href="<?= $e($url('/book-appointment')) ?>" class="btn btn-linen btn-lg" style="width: 100%;">
        <?= SvgIcon::render('calendar-plus', 18) ?>
        <span>Book OPD Appointment</span>
      </a>
      <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.82rem; color: var(--linen-82);">
        <span>24*7 Emergency: <span data-branch-landline><?= $e($bInfo['landline']) ?></span></span>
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
      <span>24*7 ER</span>
    </a>
    <a href="<?= $e($url('/doctors')) ?>" class="gm-dock-item">
      <?= SvgIcon::render('stethoscope', 18) ?>
      <span>Doctors</span>
    </a>
    <a href="<?= $e($url('/book-appointment')) ?>" class="gm-dock-item is-primary">
      <?= SvgIcon::render('calendar-check', 18) ?>
      <span>Book Now</span>
    </a>
    <a href="<?= $e($url('/contact')) ?>" class="gm-dock-item">
      <?= SvgIcon::render('map-pin', 18) ?>
      <span>Locations</span>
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
            <h3 class="serif-display" style="font-size: 1.65rem; color: var(--c-linen); margin-top: 0.25rem;">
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
              <div class="serif-display" style="font-size: 1.65rem; color: var(--c-linen); line-height: 1.05;">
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
          <div class="gm-footer-title">Centre of Excellence</div>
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
          <div class="gm-footer-title">Patient Services</div>
          <ul class="gm-footer-links">
            <li><a href="<?= $e($url('/book-appointment')) ?>">Book OPD Appointment</a></li>
            <li><a href="<?= $e($url('/doctors')) ?>">Find a Specialist Doctor</a></li>
            <li><a href="<?= $e($url('/services')) ?>">Medical &amp; Surgical Services</a></li>
            <li><a href="<?= $e($url('/services')) ?>#diagnostics-explorer">Diagnostic &amp; CT Catalog</a></li>
            <li><a href="<?= $e($url('/facilities')) ?>#bed-availability">Live Ward &amp; ICU Bed Status</a></li>
            <li><a href="<?= $e($url('/patient-resources')) ?>#live-token">Live OPD Token Tracker</a></li>
          </ul>
        </div>

        <div>
          <div class="gm-footer-title">Institution &amp; HMS</div>
          <ul class="gm-footer-links">
            <li><a href="<?= $e($url('/about')) ?>">About GM Hospitals &amp; GM Group</a></li>
            <li><a href="<?= $e($url('/facilities')) ?>">Laminar-Flow OT &amp; ICU</a></li>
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
          <span>PHP Microservices · Connected to GM_HMS MySQL</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Quick Find & Scroll Top Bar -->
  <div class="gm-floating-quickbar no-print" id="gm-floating-quickbar">
    <button type="button" class="gm-quickbar-btn" data-open-search title="Quick Clinical Search (Ctrl+K)">
      <?= SvgIcon::render('search', 16) ?>
      <span>Quick Find</span>
    </button>
    <button type="button" class="gm-quickbar-top" id="gm-scroll-top-btn" aria-label="Scroll back to top" title="Back to top">
      ↑
    </button>
  </div>

  <!-- Global Search Modal (Ctrl+K) -->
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

  <!-- Toast Notification Stack -->
  <div class="gm-toast-stack" id="gm-toast-stack" aria-live="polite"></div>

  <!-- Hydrated Runtime Config & Bootstrap Payload -->
  <script>
    window.GM_CONFIG = <?= ViewHelper::jsonForScript([
        'basePath' => ViewHelper::basePath(),
        'apiBase' => ViewHelper::url('/api'),
        'branch' => $branch,
        'route' => $routePath,
        'todayIst' => \GM\Shared\Helpers\BranchHelper::todayIsoIst(),
    ]) ?>;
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

