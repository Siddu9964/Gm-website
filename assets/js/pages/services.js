(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    if (!GM) return;

    var diagnostics = (window.GM_INITIAL_DIAGNOSTICS && window.GM_INITIAL_DIAGNOSTICS.items) || [];
    var catBar = document.getElementById('diag-cat-filters');
    var allBtn = document.getElementById('diag-all-btn');
    var searchInput = document.getElementById('diag-search-input');
    var tbody = document.getElementById('diag-table-body');
    if (!tbody) return;

    var activeCat = 'ALL';
    var search = '';

    function render() {
      if (allBtn) {
        allBtn.textContent = 'All Diagnostics (' + diagnostics.length + ')';
      }
      var q = search.trim().toLowerCase();
      var filtered = diagnostics.filter(function (dg) {
        if (activeCat !== 'ALL' && dg.category !== activeCat) return false;
        if (!q) return true;
        return (dg.service_id + ' ' + dg.name + ' ' + dg.sample).toLowerCase().indexOf(q) !== -1;
      });

      tbody.innerHTML = filtered.map(function (dg) {
        var price = Number(dg.price || 0);
        var badgeCls = dg.category === 'RADIOLOGY' ? 'gm-badge-solid' : 'gm-badge-tonal';
        return (
          '<tr>' +
          '<td data-label="Code"><strong>' + GM.escapeHtml(dg.service_id) + '</strong></td>' +
          '<td data-label="Test / Procedure" style="font-weight:700;color:var(--c-black);">' + GM.escapeHtml(dg.name) + '</td>' +
          '<td data-label="Department"><span class="gm-badge ' + badgeCls + '">' + GM.escapeHtml(dg.category) + '</span></td>' +
          '<td data-label="Sample / Modality">' + GM.escapeHtml(dg.sample) + '</td>' +
          '<td data-label="Preparation">' + GM.escapeHtml(dg.prep) + '</td>' +
          '<td data-label="Turnaround">' + GM.escapeHtml(dg.tat) + '</td>' +
          '<td data-label="Tariff"><strong>' + (price > 0 ? '₹' + Math.round(price) : 'At Desk') + '</strong></td>' +
          '</tr>'
        );
      }).join('');
    }

    if (catBar) {
      catBar.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-diag-cat]');
        if (!btn) return;
        activeCat = btn.getAttribute('data-diag-cat') || 'ALL';
        catBar.querySelectorAll('[data-diag-cat]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        render();
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        search = searchInput.value;
        render();
      });
    }

    document.addEventListener('gm:branch-changed', function (ev) {
      var br = (ev.detail && ev.detail.branch) || GM.branch;
      GM.apiFetch('diagnostics?branch=' + encodeURIComponent(br), { branch: br }).then(function (res) {
        if (res && res.success) {
          diagnostics = res.data || [];
          render();
        }
      });
    });
  });
})();

