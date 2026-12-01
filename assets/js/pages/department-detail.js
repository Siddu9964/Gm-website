(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var grid = document.getElementById('dept-detail-doctors');
    if (!GM || !grid) return;

    var slug = grid.getAttribute('data-dept-slug') || '';
    if (!slug) return;

    document.addEventListener('gm:branch-changed', function (ev) {
      var br = (ev.detail && ev.detail.branch) || GM.branch;
      GM.apiFetch('departments/' + encodeURIComponent(slug) + '?branch=' + encodeURIComponent(br), { branch: br })
        .then(function (res) {
          if (!res || !res.success || !Array.isArray(res.doctors)) return;
          grid.innerHTML = res.doctors.map(function (doc) {
            return GM.renderDoctorCardHtml(doc, 'executive');
          }).join('');
        });
    });
  });
})();

