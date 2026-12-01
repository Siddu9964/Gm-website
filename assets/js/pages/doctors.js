(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    if (!GM) return;

    var qInput = document.getElementById('doc-q');
    var specSelect = document.getElementById('doc-spec');
    var daySelect = document.getElementById('doc-day');
    var availToggle = document.getElementById('doc-avail-toggle');
    var availLabel = document.getElementById('doc-avail-label');
    var resetBtn = document.getElementById('doc-reset-btn');
    var summaryEl = document.getElementById('doc-results-summary');
    var quickChips = document.getElementById('doc-quick-chips');
    var viewBtns = document.querySelectorAll('[data-doc-view]');
    var container = document.getElementById('doctors-directory-container');
    if (!container) return;

    var onlyAvailable = false;
    var cardView = 'executive';

    function filterAndRender() {
      var allDoctors = (GM.bootstrap && GM.bootstrap.doctors) || [];
      var bInfo = GM.getActiveBranchInfo();
      var search = (qInput ? qInput.value : '').trim().toLowerCase();
      var specialty = specSelect ? specSelect.value : '';
      var day = daySelect ? daySelect.value : '';

      var availCount = allDoctors.filter(function (d) {
        return String(d.availability || '').toLowerCase() === 'available';
      }).length;
      if (availLabel) {
        availLabel.textContent = 'Available (' + availCount + ')';
      }

      if (quickChips) {
        quickChips.querySelectorAll('[data-doc-spec-chip]').forEach(function (chip) {
          chip.classList.toggle('is-active', chip.getAttribute('data-doc-spec-chip') === specialty);
        });
      }

      var filtered = allDoctors.filter(function (doc) {
        if (onlyAvailable && String(doc.availability || '').toLowerCase() !== 'available') {
          return false;
        }
        if (
          specialty &&
          doc.specialty_slug !== specialty &&
          String(doc.specialization || '').toLowerCase().indexOf(specialty.toLowerCase()) === -1
        ) {
          return false;
        }
        if (day && String(doc.available_days || '').toLowerCase().indexOf(day.toLowerCase()) === -1) {
          return false;
        }
        if (search) {
          var hay = (
            doc.full_name + ' ' + doc.specialization + ' ' + doc.qualification + ' ' + doc.designation
          ).toLowerCase();
          if (hay.indexOf(search) === -1) return false;
        }
        return true;
      });

      if (summaryEl) {
        summaryEl.innerHTML =
          'Showing <strong style="color:var(--c-black);">' + filtered.length + '</strong> of ' +
          allDoctors.length + ' specialists at <strong>' + GM.escapeHtml(bInfo.short_name) + '</strong>';
      }

      if (filtered.length === 0) {
        container.innerHTML =
          '<div class="gm-card" style="text-align:center;padding:3rem;max-width:540px;margin-inline:auto;">' +
          '<h2 class="heading-md">No doctors matched your filter combination.</h2>' +
          '<p class="muted-text" style="margin-top:0.5rem;">Try clearing the availability, day, or department filter, or switch campus in the top bar.</p>' +
          '<button type="button" id="doc-empty-reset" class="btn btn-primary btn-sm" style="align-self:center;margin-top:1.25rem;">Show All Specialists</button>' +
          '</div>';
        var emptyReset = document.getElementById('doc-empty-reset');
        if (emptyReset) emptyReset.addEventListener('click', resetFilters);
        return;
      }

      var gridClass = cardView === 'executive' ? 'doc-exec-grid' : 'doc-banner-grid';
      container.innerHTML =
        '<div class="' + gridClass + '">' +
        filtered.map(function (doc) {
          return '<div style="width:100%;display:flex;">' + GM.renderDoctorCardHtml(doc, cardView) + '</div>';
        }).join('') +
        '</div>';
    }

    function resetFilters() {
      if (qInput) qInput.value = '';
      if (specSelect) specSelect.value = '';
      if (daySelect) daySelect.value = '';
      onlyAvailable = false;
      if (availToggle) {
        availToggle.classList.remove('btn-primary');
        availToggle.classList.add('btn-outline');
        var dot = availToggle.querySelector('span:first-child');
        if (dot) dot.className = 'pulse-dot';
      }
      if (window.history && window.history.replaceState) {
        window.history.replaceState({}, '', GM.url('/doctors'));
      }
      filterAndRender();
    }

    if (qInput) qInput.addEventListener('input', filterAndRender);
    if (specSelect) specSelect.addEventListener('change', filterAndRender);
    if (daySelect) daySelect.addEventListener('change', filterAndRender);

    if (availToggle) {
      availToggle.addEventListener('click', function () {
        onlyAvailable = !onlyAvailable;
        availToggle.classList.toggle('btn-primary', onlyAvailable);
        availToggle.classList.toggle('btn-outline', !onlyAvailable);
        var dot = availToggle.querySelector('span:first-child');
        if (dot) dot.className = onlyAvailable ? 'pulse-dot-linen' : 'pulse-dot';
        filterAndRender();
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', resetFilters);
    }

    if (quickChips) {
      quickChips.addEventListener('click', function (ev) {
        var chip = ev.target && ev.target.closest('[data-doc-spec-chip]');
        if (!chip) return;
        var val = chip.getAttribute('data-doc-spec-chip') || '';
        if (specSelect) specSelect.value = val;
        filterAndRender();
      });
    }

    viewBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        cardView = btn.getAttribute('data-doc-view') || 'executive';
        viewBtns.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        filterAndRender();
      });
    });

    // Apply initial URL query filters cleanly
    if ((qInput && qInput.value) || (specSelect && specSelect.value) || (daySelect && daySelect.value)) {
      filterAndRender();
    }

    document.addEventListener('gm:branch-changed', function (ev) {
      var docs = (ev.detail && ev.detail.bootstrap && ev.detail.bootstrap.doctors) || [];
      if (specSelect) {
        var firstOpt = specSelect.querySelector('option[value=""]');
        if (firstOpt) firstOpt.textContent = 'All Departments (' + docs.length + ')';
      }
      filterAndRender();
    });
  });
})();

