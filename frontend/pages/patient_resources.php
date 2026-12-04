<?php

declare(strict_types=1);

use GM\Shared\Helpers\BranchHelper;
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

$faqs = $bootstrap['faqs'] ?? [];
$prepGuides = $bootstrap['admission_prep_guides'] ?? [];
$bInfo = $bootstrap['branches'][$branch] ?? [
    'landline' => '080 2301 1600',
    'landline_tel' => '+918023011600',
];
$todayCompact = BranchHelper::compactDateIst();

$journeySteps = [
    [
        'step' => '01 · OPD Visit',
        'title' => 'Registration, Vitals & Consultation',
        'desc' => "Present your online APT pass at Reception or walk straight to the OPD Vitals Station. Your BP, pulse, SpO2, and temperature sync instantly to the doctor's console.",
    ],
    [
        'step' => '02 · Inpatient Admission',
        'title' => 'Bed Allocation & Transparent Billing',
        'desc' => 'Choose General, Semi-Private, Deluxe, or ICU accommodation. Our IPD desk initiates TPA pre-authorization or self-pay advance receipts with itemized daily transparency.',
    ],
    [
        'step' => '03 · Paperless Discharge',
        'title' => 'Summary, Medications & Follow-Up',
        'desc' => 'Upon clinical clearance, receive a structured IPD Discharge Summary, take-home medication counseling, and scheduled OPD follow-up care.',
    ],
];
?>

<section class="gm-page-hero bg-architectural-grid">
  <div class="gm-container">
    <nav class="gm-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= $e($url('/')) ?>">Home</a>
      <span>/</span>
      <span>Patient Information &amp; Resources</span>
    </nav>
    <div class="gm-reveal gm-reveal-up page-hero-split">
      <div>
        <span class="eyebrow">Patient &amp; Family Handbook</span>
        <h1 class="display-xl" style="margin-top: 0.9rem;" data-i18n="patient_guide_title">
          <?= $e($t('patient_guide_title')) ?>
        </h1>
      </div>
      <p class="lead-text">
        Track your live OPD queue token, review diagnostic &amp; surgical preparation
        checklists, and understand our cashless insurance, visiting, and discharge workflows.
      </p>
    </div>
  </div>
</section>

<section class="gm-section" id="live-token">
  <div class="gm-container">
    <div class="grid-2" style="align-items: start; gap: 2rem;">
      <div class="gm-reveal gm-reveal-up gm-card" style="padding: 2rem;">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 0.85rem;" data-i18n="token_eyebrow">
          <?= $e($t('token_eyebrow')) ?>
        </span>
        <h2 class="display-md" data-i18n="token_title"><?= $e($t('token_title')) ?></h2>
        <p class="muted-text" style="margin-top: 0.5rem; margin-bottom: 1.35rem;">
          Booked an appointment today? Enter your <strong>Appointment ID</strong> and the
          <strong>last 4 digits</strong> of your registered mobile number to check the live
          cabin queue.
        </p>

        <form id="opd-token-form" style="display: flex; flex-direction: column; gap: 0.95rem;">
          <div class="gm-field">
            <label class="gm-label" for="tok-apt" data-i18n="token_apt_label"><?= $e($t('token_apt_label')) ?></label>
            <input
              type="text"
              id="tok-apt"
              class="gm-input tabular-nums"
              placeholder="e.g. APT-<?= $e($todayCompact) ?>-0001"
              required
            />
          </div>
          <div class="gm-field">
            <label class="gm-label" for="tok-phone" data-i18n="token_phone_label"><?= $e($t('token_phone_label')) ?></label>
            <input
              type="text"
              id="tok-phone"
              maxlength="4"
              pattern="\d{4}"
              class="gm-input tabular-nums"
              placeholder="e.g. 3523"
              required
            />
          </div>
          <button type="submit" class="btn btn-primary" id="tok-submit-btn">
            <?= SvgIcon::render('radio', 16) ?>
            <span data-i18n="token_btn"><?= $e($t('token_btn')) ?></span>
          </button>
        </form>

        <div id="opd-token-result" style="margin-top: 1.25rem;" aria-live="polite"></div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 1rem;">
        <?php foreach ($journeySteps as $idx => $item): ?>
          <div class="gm-reveal gm-reveal-up" style="transition-delay: <?= $idx * 0.08 ?>s;">
            <div class="gm-spotlight-card gm-card">
              <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <span class="gm-badge gm-badge-solid tabular-nums"><?= $e($item['step']) ?></span>
                <h3 class="heading-sm"><?= $e($item['title']) ?></h3>
              </div>
              <p class="muted-text"><?= $e($item['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($prepGuides !== []): ?>
  <section class="gm-section" style="padding-top: 0;">
    <div class="gm-container">
      <div class="gm-reveal gm-reveal-up section-header">
        <div class="section-header-copy">
          <span class="eyebrow">Before You Arrive</span>
          <h2 class="display-lg">Diagnostic, surgical &amp; second-opinion preparation.</h2>
          <p class="lead-text">
            Practical clinical checklists to ensure accurate test results and smooth admission
            on the day of your visit.
          </p>
        </div>
        <a href="<?= $e($url('/contact')) ?>" class="btn btn-outline btn-sm">
          <span>Request Surgical Second Opinion</span>
          <?= SvgIcon::render('arrow-right', 15, 'icon-arrow') ?>
        </a>
      </div>

      <div class="grid-3">
        <?php foreach ($prepGuides as $idx => $pg): ?>
          <div class="gm-reveal gm-reveal-up" style="display: flex; transition-delay: <?= $idx * 0.08 ?>s;">
            <div class="gm-spotlight-card gm-card" style="width: 100%; gap: 0.9rem;">
              <div class="gm-icon-box">
                <?= SvgIcon::render((string) ($pg['icon'] ?? 'microscope'), 22) ?>
              </div>
              <h3 class="heading-md"><?= $e($pg['title']) ?></h3>
              <ul class="check-list">
                <?php foreach ((array) ($pg['items'] ?? []) as $it): ?>
                  <li style="font-size: 0.88rem;"><?= $e($it) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<section class="gm-section section-emerald bg-architectural-grid" id="insurance-desk">
  <div class="gm-container">
    <div class="grid-2" style="gap: 2rem;">
      <div class="gm-reveal gm-reveal-up gm-card">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 0.85rem;">
          TPA &amp; Corporate Desk
        </span>
        <h2 class="display-md" style="color: var(--c-linen); margin-bottom: 0.75rem;">
          Cashless Hospitalization Checklist
        </h2>
        <p style="color: var(--linen-82); margin-bottom: 1rem; font-size: 0.93rem;">
          For planned surgeries, submit documents at our Insurance Desk 48 hours prior to
          admission. For emergency admissions, pre-authorization is initiated within 4 hours.
        </p>
        <ul class="check-list">
          <li>Valid Health Insurance / TPA E-Card &amp; current Policy Copy</li>
          <li>Patient's Aadhaar Card / Government Photo ID</li>
          <li>Corporate Employee ID Card (for corporate group policies)</li>
          <li>Treating Consultant's Admission Note &amp; Diagnostic Reports</li>
        </ul>
      </div>

      <div class="gm-reveal gm-reveal-up gm-card" id="patient-charter" style="transition-delay: 0.08s;">
        <span class="eyebrow" style="align-self: flex-start; margin-bottom: 0.85rem;">
          Hospital Guidelines
        </span>
        <h2 class="display-md" style="color: var(--c-linen); margin-bottom: 0.75rem;">
          Visiting Hours &amp; Patient Charter
        </h2>
        <ul class="check-list">
          <li>
            <strong>Inpatient Wards &amp; Rooms:</strong> 11:00 AM – 01:00 PM &amp; 05:00 PM – 07:30 PM
          </li>
          <li>
            <strong>Intensive Care Unit (ICU):</strong> 11:30 AM – 12:15 PM &amp; 05:30 PM – 06:15 PM (1 family member at a time to preserve sterile rest)
          </li>
          <li>
            <strong>Right to Informed Care:</strong> Every patient has the right to privacy, dignity, clear explanation of treatment plans, and itemized billing estimates.
          </li>
          <li>
            <strong>Infection Control:</strong> Outside food, flowers, and children under 12 are restricted in ICU and surgical recovery zones.
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="gm-section">
  <div class="gm-container">
    <div class="faq-split-layout">
      <div class="gm-reveal gm-reveal-up gm-card section-emerald" style="padding: 2rem; gap: 1rem;">
        <span class="eyebrow" style="align-self: flex-start;">Patient FAQs</span>
        <h2 class="display-md" style="color: var(--c-linen);">Frequently Asked Questions</h2>
        <p style="color: var(--linen-82); font-size: 0.92rem;">
          Need immediate clarification regarding admission deposits, insurance
          pre-authorization, or lab sample timings? Call our 24*7 Reception Desk.
        </p>
        <a
          href="tel:<?= $e($bInfo['landline_tel']) ?>"
          class="btn btn-linen btn-sm tabular-nums"
          style="align-self: flex-start;"
          data-branch-landline-link
        >
          <?= SvgIcon::render('phone-call', 15) ?>
          <span data-branch-landline><?= $e($bInfo['landline']) ?></span>
        </a>
      </div>
      <div class="gm-reveal gm-reveal-up gm-accordion" style="transition-delay: 0.08s;">
        <?php foreach ($faqs as $idx => $faq): ?>
          <details class="gm-accordion-item" <?= $idx === 0 ? 'open' : '' ?>>
            <summary>
              <span><?= $e($faq['q']) ?></span>
              <?= SvgIcon::render('plus', 18) ?>
            </summary>
            <div class="gm-accordion-body"><?= $e($faq['a']) ?></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

