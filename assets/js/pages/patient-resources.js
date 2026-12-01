(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var icons = window.GmIcons;
    if (!GM) return;

    var form = document.getElementById('opd-token-form');
    var aptInput = document.getElementById('tok-apt');
    var phoneInput = document.getElementById('tok-phone');
    var submitBtn = document.getElementById('tok-submit-btn');
    var resultBox = document.getElementById('opd-token-result');
    if (!form || !resultBox) return;

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var aptId = (aptInput ? aptInput.value : '').trim();
      var last4 = (phoneInput ? phoneInput.value : '').trim();

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = icons.render('radio', 16) + '<span>Checking Live Queue…</span>';
      }
      resultBox.innerHTML = '';

      GM.apiFetch(
        'opd-token?appointment_id=' + encodeURIComponent(aptId) +
        '&phone_last4=' + encodeURIComponent(last4) +
        '&branch=' + encodeURIComponent(GM.branch)
      )
        .then(function (res) {
          if (!res || !res.success) {
            resultBox.innerHTML =
              '<div class="gm-card" style="border-style:dashed;">' +
              '<p class="heading-sm">Verification Notice</p>' +
              '<p class="muted-text" style="margin-top:0.35rem;">' +
              GM.escapeHtml((res && res.error) || 'No matching appointment found.') +
              '</p></div>';
            return;
          }

          var d = res.data;
          resultBox.innerHTML =
            '<div class="gm-card section-emerald" style="padding:1.65rem;">' +
            '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.75rem;flex-wrap:wrap;">' +
            '<span class="eyebrow">' + GM.escapeHtml(d.branch) + ' Campus · ' + GM.escapeHtml(d.status) + '</span>' +
            '<span class="tabular-nums" style="font-size:0.84rem;">' + GM.escapeHtml(d.appointment_id) + '</span>' +
            '</div>' +
            '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:1rem;margin-top:1.25rem;">' +
            '<div>' +
            '<div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;opacity:0.8;">Your Queue Token</div>' +
            '<div class="serif-display tabular-nums" style="font-size:2.75rem;color:var(--c-linen);">#' + GM.escapeHtml(d.your_token) + '</div>' +
            '</div>' +
            '<div>' +
            '<div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;opacity:0.8;">Currently Consulting</div>' +
            '<div class="serif-display tabular-nums" style="font-size:2.75rem;color:var(--c-linen);">#' + GM.escapeHtml(d.current_token) + '</div>' +
            '</div>' +
            '<div>' +
            '<div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;opacity:0.8;">Estimated Wait</div>' +
            '<div style="font-weight:700;font-size:1.05rem;color:var(--c-linen);margin-top:0.5rem;">' + GM.escapeHtml(d.estimated_wait) + '</div>' +
            '</div>' +
            '</div>' +
            '<div style="margin-top:1rem;padding-top:0.85rem;border-top:1px solid var(--linen-22);font-size:0.88rem;">' +
            'Consultant: <strong>' + GM.escapeHtml(d.doctor_name) + '</strong> (' + GM.escapeHtml(d.specialization) + ') · Date: ' + GM.escapeHtml(d.appointment_date) +
            '</div>' +
            '</div>';
        })
        .catch(function () {
          resultBox.innerHTML =
            '<div class="gm-card" style="border-style:dashed;">' +
            '<p class="heading-sm">Verification Notice</p>' +
            '<p class="muted-text" style="margin-top:0.35rem;">Unable to reach queue service right now. Please call reception directly.</p>' +
            '</div>';
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = icons.render('radio', 16) + '<span>Check Live Queue Position</span>';
          }
        });
    });
  });
})();

