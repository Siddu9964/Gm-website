<?php

declare(strict_types=1);

use GM\Shared\Helpers\ViewHelper;
use GM\Shared\I18n\Translator;
use GM\Shared\Icons\SvgIcon;

/** @var string $branch */
/** @var string $lang */
/** @var array<string, mixed> $bootstrap */

$lang = Translator::normalize($lang ?? 'en');
$e = static fn (mixed $v): string => ViewHelper::e($v);
$url = static fn (string $p): string => ViewHelper::url($p);
$t = static fn (string $k): string => Translator::t($k, $lang);

$branches = $bootstrap['branches'] ?? [];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Contact &amp; Hospital Campuses</span>
    </nav>
    <div class="page-hero-split">
      <div>
        <span class="eyebrow" data-i18n="contact_eyebrow"><?= $e($t('contact_eyebrow')) ?></span>
        <h1 class="display-xl" style="margin-top: 0.9rem;" data-i18n="contact_title">
          <?= $e($t('contact_title')) ?>
        </h1>
      </div>
      <p class="lead-text">
        Two accessible multi-specialty campuses in West Bengaluru—Nagarabhavi and
        Basaveshwaranagar—staffed 24*7 for acute medical emergencies and scheduled care.
      </p>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="grid-2">
      <?php foreach ($branches as $br): ?>
        <div class="gm-card" style="gap: 1.15rem;">
          <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
            <span class="gm-badge gm-badge-solid"><?= $e($br['badge']) ?></span>
            <a href="<?= $e($br['directions_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
              <?= SvgIcon::render('navigation', 15) ?>
              <span>Google Maps</span>
            </a>
          </div>

          <h2 class="display-md"><?= $e($br['name']) ?></h2>
          <p class="muted-text"><?= $e($br['address']) ?></p>

          <div class="gm-duotone-wrap" style="height: 240px; border-radius: var(--r-md);">
            <iframe
              src="<?= $e($br['map_embed']) ?>"
              title="Map of <?= $e($br['name']) ?>"
              class="gm-duotone-map"
              style="border: 0; width: 100%; height: 100%;"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>

          <div class="doctor-meta-list tabular-nums">
            <div class="doctor-meta-row">
              <span>24*7 Reception &amp; ER</span>
              <a href="tel:<?= $e($br['landline_tel']) ?>" style="font-weight: 800; color: var(--c-black);">
                <?= $e($br['landline']) ?>
              </a>
            </div>
            <div class="doctor-meta-row">
              <span>Appointment Helpline</span>
              <a href="tel:<?= $e($br['mobile_tel']) ?>" style="font-weight: 800; color: var(--c-black);">
                <?= $e($br['mobile']) ?>
              </a>
            </div>
            <div class="doctor-meta-row">
              <span>Email Desk</span>
              <a href="mailto:<?= $e($br['email']) ?>" style="font-weight: 700; color: var(--c-black);">
                <?= $e($br['email']) ?>
              </a>
            </div>
            <div class="doctor-meta-row">
              <span>OPD Hours</span>
              <span><?= $e($br['hours_opd']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="gm-section" style="padding-top: 0;">
  <div class="gm-container">
    <div class="wizard-shell">
      <div class="gm-card" style="padding: clamp(1.75rem,3vw,2.5rem);">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 0.85rem;">
          Patient Relations Desk
        </span>
        <h2 class="display-md" data-i18n="contact_form_title"><?= $e($t('contact_form_title')) ?></h2>
        <p class="muted-text" style="margin-top: 0.4rem; margin-bottom: 1.5rem;">
          For non-emergency queries, second-opinion requests, corporate health tie-ups, or
          feedback, write to us below.
        </p>

        <form id="contact-inquiry-form" style="display: flex; flex-direction: column; gap: 1rem;">
          <div class="grid-2">
            <div class="gm-field">
              <label class="gm-label" for="inq-name">Full Name *</label>
              <input type="text" id="inq-name" class="gm-input" placeholder="Your full name" required />
            </div>
            <div class="gm-field">
              <label class="gm-label" for="inq-phone">10-Digit Mobile Number *</label>
              <input type="tel" id="inq-phone" class="gm-input tabular-nums" maxlength="10" placeholder="9876543210" required />
            </div>
          </div>

          <div class="grid-2">
            <div class="gm-field">
              <label class="gm-label" for="inq-email">Email Address</label>
              <input type="email" id="inq-email" class="gm-input" placeholder="you@example.com" />
            </div>
            <div class="gm-field">
              <label class="gm-label" for="inq-branch">Preferred Campus</label>
              <select id="inq-branch" class="gm-select">
                <option value="nagarabhavi" <?= $branch === 'nagarabhavi' ? 'selected' : '' ?>>GM Hospitals — Nagarabhavi</option>
                <option value="basaveshwaranagar" <?= $branch === 'basaveshwaranagar' ? 'selected' : '' ?>>GM Hospitals — Basaveshwaranagar</option>
              </select>
            </div>
          </div>

          <div class="gm-field">
            <label class="gm-label" for="inq-topic">Department / Inquiry Topic</label>
            <select id="inq-topic" class="gm-select">
              <option value="OPD Consultation Callback">OPD Consultation Callback</option>
              <option value="Surgery / Second Opinion Estimate">Surgery / Second Opinion Estimate</option>
              <option value="Cashless Insurance / TPA Query">Cashless Insurance / TPA Query</option>
              <option value="Corporate Healthcare Tie-Up">Corporate Healthcare Tie-Up</option>
              <option value="Medical Records / Patient Feedback">Medical Records / Patient Feedback</option>
            </select>
          </div>

          <div class="gm-field">
            <label class="gm-label" for="inq-msg">How can we assist you? *</label>
            <textarea id="inq-msg" rows="4" class="gm-textarea" placeholder="Share brief details of your question…" required></textarea>
          </div>

          <button type="submit" id="inq-submit-btn" class="btn btn-primary btn-lg" style="align-self: flex-start;">
            <?= SvgIcon::render('send', 18) ?>
            <span>Submit Message</span>
          </button>
        </form>
      </div>

      <aside class="booking-summary-card" style="position: static;">
        <span class="eyebrow">Medical Emergency?</span>
        <h3 class="serif-display" style="font-size: 2rem; color: var(--c-linen); margin-top: 0.75rem;" data-i18n="contact_er_title">
          <?= $e($t('contact_er_title')) ?>
        </h3>
        <p style="color: var(--linen-82); font-size: 0.9rem; margin-top: 0.65rem;">
          For chest pain, stroke signs, breathlessness, trauma, or high fever, call our 24*7
          Emergency Desk directly for immediate ambulance or casualty readiness.
        </p>
        <div class="tabular-nums" style="display: flex; flex-direction: column; gap: 0.65rem; margin-top: 1.35rem;">
          <a href="tel:+918023011600" class="btn btn-linen btn-sm" style="justify-content: space-between;">
            <span>Nagarabhavi ER</span>
            <strong>080 2301 1600</strong>
          </a>
          <a href="tel:+918022211600" class="btn btn-ghost-linen btn-sm" style="justify-content: space-between;">
            <span>Basaveshwaranagar ER</span>
            <strong>080 2221 1600</strong>
          </a>
          <a href="tel:108" class="btn btn-ghost-linen btn-sm" style="justify-content: space-between;">
            <span>National Ambulance</span>
            <strong>108 / 112</strong>
          </a>
        </div>
      </aside>
    </div>
  </div>
</section>

