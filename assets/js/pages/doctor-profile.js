(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    if (!GM) return;

    var hero = document.querySelector('[data-doctor-profile-id]');
    if (!hero) return;
    var doctorId = hero.getAttribute('data-doctor-profile-id') || '';

    document.addEventListener('gm:branch-changed', function (ev) {
      var branch = (ev.detail && ev.detail.branch) || GM.branch;
      GM.apiFetch('doctors/' + encodeURIComponent(doctorId) + '?branch=' + encodeURIComponent(branch))
        .then(function (res) {
          if (!res || !res.success || !res.slot_preview) return;
          var previewWrap = document.getElementById('doc-profile-slots-preview');
          if (!previewWrap) return;
          var slotPreview = res.slot_preview;
          var openSlots = (slotPreview.slots || []).filter(function (s) { return s.available; }).slice(0, 4);
          if (openSlots.length === 0) {
            previewWrap.innerHTML = '';
            return;
          }
          previewWrap.innerHTML =
            '<div style="font-size:0.76rem;color:var(--linen-72);margin-bottom:0.45rem;">Quick Select (' +
            GM.escapeHtml(slotPreview.day_name || 'Upcoming') + '):</div>' +
            '<div style="display:flex;flex-wrap:wrap;gap:0.4rem;">' +
            openSlots.map(function (sl) {
              var href = GM.url('/book-appointment') +
                '?doctor_id=' + encodeURIComponent(doctorId) +
                '&date=' + encodeURIComponent(slotPreview.date) +
                '&time=' + encodeURIComponent(String(sl.time_24).slice(0, 5));
              return '<a href="' + GM.escapeHtml(href) + '" class="btn btn-ghost-linen btn-sm tabular-nums" style="padding:0.4rem 0.7rem;font-size:0.78rem;">' +
                GM.escapeHtml(sl.time_label) + '</a>';
            }).join('') +
            '</div>';
        });
    });
  });
})();

