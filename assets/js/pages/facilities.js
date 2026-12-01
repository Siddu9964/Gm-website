(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    if (!GM) return;

    var grid = document.getElementById('facilities-bed-grid');
    if (!grid) return;

    document.addEventListener('gm:branch-changed', function (ev) {
      var bedSummary = (ev.detail && ev.detail.bootstrap && ev.detail.bootstrap.bed_summary) || [];
      if (bedSummary.length === 0) return;

      grid.innerHTML = bedSummary.map(function (bItem) {
        var tot = Math.max(1, Number(bItem.total) || 1);
        var avail = Number(bItem.available) || 0;
        var pctAvail = Math.min(100, Math.max(6, Math.round((avail / tot) * 100)));
        return (
          '<div style="display:flex;">' +
          '<div class="gm-spotlight-card gm-card" style="justify-content:space-between;gap:1.1rem;width:100%;">' +
          '<div>' +
          '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">' +
          '<span class="gm-badge gm-badge-linen tabular-nums"><span class="pulse-dot"></span><span>' + avail + ' Available</span></span>' +
          '<span class="tabular-nums" style="font-size:0.78rem;color:var(--linen-72);">of ' + tot + ' Beds</span>' +
          '</div>' +
          '<h3 class="heading-md" style="color:var(--c-linen);margin-top:0.9rem;">' + GM.escapeHtml(bItem.room_type) + '</h3>' +
          '<p style="font-size:0.85rem;color:var(--linen-82);margin-top:0.45rem;">' + GM.escapeHtml(bItem.features) + '</p>' +
          '</div>' +
          '<div>' +
          '<div style="height:6px;border-radius:var(--r-pill);background-color:var(--linen-22);overflow:hidden;">' +
          '<div style="width:' + pctAvail + '%;height:100%;background-color:var(--c-linen);border-radius:var(--r-pill);transition:width 1s var(--ease-out-expo);"></div>' +
          '</div>' +
          '<div class="tabular-nums" style="display:flex;justify-content:space-between;font-size:0.74rem;color:var(--linen-72);margin-top:0.4rem;">' +
          '<span>Ready for Admission</span><span>' + pctAvail + '% Open</span>' +
          '</div>' +
          '</div>' +
          '</div>' +
          '</div>'
        );
      }).join('');
    });
  });
})();

