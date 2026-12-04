(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var icons = window.GmIcons;
    if (!GM) return;

    var catBar = document.getElementById('dept-cat-filters');
    var searchInput = document.getElementById('dept-search-input');
    var container = document.getElementById('dept-directory-container');
    var viewButtons = document.querySelectorAll('[data-dept-view]');
    if (!container) return;

    var activeCat = 'all';
    var search = '';
    var viewMode = 'editorial';
    var selectedSlug = 'cardiology';

    function getFiltered() {
      var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
      var q = search.trim().toLowerCase();
      return specs.filter(function (spec) {
        if (activeCat !== 'all' && spec.category !== activeCat) return false;
        if (!q) return true;
        var blob = (
          spec.name + ' ' + spec.tagline + ' ' +
          (spec.conditions || []).join(' ') + ' ' + (spec.procedures || []).join(' ')
        ).toLowerCase();
        return blob.indexOf(q) !== -1;
      });
    }

    function render() {
      var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
      var filtered = getFiltered();

      if (filtered.length === 0) {
        container.innerHTML =
          '<div class="gm-card" style="text-align:center;padding:3rem;max-width:540px;margin-inline:auto;">' +
          '<h2 class="heading-md">No departments matched “' + GM.escapeHtml(search) + '”.</h2>' +
          '<p class="muted-text" style="margin-top:0.4rem;">Clear the search box or category filter to view all specialties.</p>' +
          '<button type="button" class="btn btn-primary btn-sm" id="dept-empty-reset" style="align-self:center;margin-top:1.15rem;">Show All Departments</button>' +
          '</div>';
        var resetBtn = document.getElementById('dept-empty-reset');
        if (resetBtn) {
          resetBtn.addEventListener('click', function () {
            search = '';
            activeCat = 'all';
            if (searchInput) searchInput.value = '';
            if (catBar) {
              catBar.querySelectorAll('[data-dept-filter]').forEach(function (b) {
                b.classList.toggle('is-active', b.getAttribute('data-dept-filter') === 'all');
              });
            }
            render();
          });
        }
        return;
      }

      if (viewMode === 'editorial') {
        container.innerHTML =
          '<div class="dept-editorial-list">' +
          filtered.map(function (spec) {
            var num = specs.findIndex(function (s) { return s.slug === spec.slug; }) + 1;
            var procs = (spec.procedures || []).slice(0, 4).map(function (p) {
              return '<span class="dept-proc-chip">' + GM.escapeHtml(p) + '</span>';
            }).join('');
            return (
              '<article class="gm-spotlight-card dept-editorial-row">' +
              '<div class="dept-editorial-index tabular-nums">' +
              '<span class="dept-editorial-num">' + String(num).padStart(2, '0') + '</span>' +
              '<div class="gm-icon-box" style="width:40px;height:40px;border-radius:11px;">' +
              icons.render(spec.icon || 'stethoscope', 20) +
              '</div>' +
              '</div>' +
              '<div>' +
              '<div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;margin-bottom:0.45rem;">' +
              '<span class="tech-code-tag">' + GM.escapeHtml(spec.code || ('DEPT-' + String(num).padStart(3, '0'))) + '</span>' +
              '<span class="gm-badge gm-badge-tonal">' + GM.escapeHtml(spec.category) + '</span>' +
              '<span class="muted-text" style="font-size:0.76rem;font-weight:700;">' + GM.escapeHtml(spec.floor) + '</span>' +
              '</div>' +
              '<h2 class="display-md" style="font-size:1.6rem;"><a href="' + GM.escapeHtml(GM.url('/departments/' + spec.slug)) + '">' + GM.escapeHtml(spec.name) + '</a></h2>' +
              '<p class="muted-text" style="margin-top:0.35rem;font-size:0.9rem;">' + GM.escapeHtml(spec.tagline) + '</p>' +
              '</div>' +
              '<div class="dept-editorial-procs">' +
              '<div style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--ink-muted);margin-bottom:0.5rem;">Key Procedures &amp; Treatments</div>' +
              '<div class="dept-proc-chips">' + procs + '</div>' +
              '</div>' +
              '<div class="dept-editorial-actions">' +
              '<a href="' + GM.escapeHtml(GM.url('/book-appointment') + '?specialty=' + encodeURIComponent(spec.slug)) + '" class="btn btn-primary btn-sm">' +
              icons.render('calendar-plus', 15) + '<span>Book OPD</span></a>' +
              '<a href="' + GM.escapeHtml(GM.url('/departments/' + spec.slug)) + '" class="btn btn-outline btn-sm">' +
              '<span>View Details</span>' + icons.render('arrow-up-right', 15) + '</a>' +
              '</div>' +
              '</article>'
            );
          }).join('') +
          '</div>';
      } else {
        var activeSpec = filtered.find(function (s) { return s.slug === selectedSlug; }) || filtered[0] || specs[0];
        if (!activeSpec) return;
        selectedSlug = activeSpec.slug;

        var railHtml = filtered.map(function (spec) {
          var num = specs.findIndex(function (s) { return s.slug === spec.slug; }) + 1;
          var isSel = spec.slug === activeSpec.slug;
          return (
            '<button type="button" role="tab" aria-selected="' + (isSel ? 'true' : 'false') + '" class="dept-rail-btn ' + (isSel ? 'is-active' : '') + '" data-split-slug="' + GM.escapeHtml(spec.slug) + '">' +
            '<span class="dept-rail-num tabular-nums">' + String(num).padStart(2, '0') + '</span>' +
            '<span class="dept-rail-icon">' + icons.render(spec.icon || 'stethoscope', 18) + '</span>' +
            '<span style="flex:1;min-width:0;">' +
            '<span class="dept-rail-title" style="display:block;">' + GM.escapeHtml(spec.name) + '</span>' +
            '<span class="dept-rail-meta" style="display:block;">' + GM.escapeHtml(spec.category) + ' · ' + GM.escapeHtml(spec.floor) + '</span>' +
            '</span>' +
            icons.render('chevron-right', 16) +
            '</button>'
          );
        }).join('');

        var conds = (activeSpec.conditions || []).map(function (c) {
          return '<li style="font-size:0.86rem;">' + GM.escapeHtml(c) + '</li>';
        }).join('');
        var procs = (activeSpec.procedures || []).map(function (p) {
          return '<li style="font-size:0.86rem;">' + GM.escapeHtml(p) + '</li>';
        }).join('');
        var techs = (activeSpec.technology || []).map(function (t) {
          return '<span class="dept-tech-pill">+ ' + GM.escapeHtml(t) + '</span>';
        }).join('');

        container.innerHTML =
          '<div class="dept-explorer-shell">' +
          '<div class="dept-explorer-rail" role="tablist">' + railHtml + '</div>' +
          '<div class="dept-explorer-stage">' +
          '<div class="dept-stage-banner section-emerald bg-architectural-grid">' +
          '<div style="display:flex;flex-wrap:wrap;gap:0.6rem;align-items:center;margin-bottom:0.9rem;">' +
          '<span class="tech-code-tag">' + GM.escapeHtml(activeSpec.code || 'DEPT-001') + '</span>' +
          '<span class="eyebrow">' + GM.escapeHtml(activeSpec.category) + '</span>' +
          '<span class="gm-badge gm-badge-linen">' + GM.escapeHtml(activeSpec.floor) + '</span>' +
          '</div>' +
          '<h2 class="display-md" style="color:var(--c-linen);">' + GM.escapeHtml(activeSpec.name) + '</h2>' +
          '<p style="color:var(--linen-82);margin-top:0.65rem;font-size:0.95rem;">' + GM.escapeHtml(activeSpec.overview) + '</p>' +
          '</div>' +
          '<div class="dept-stage-body">' +
          '<div class="dept-stage-columns">' +
          '<div class="dept-stage-box"><div style="font-size:0.74rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--c-black);margin-bottom:0.65rem;">Conditions Treated</div><ul class="check-list">' + conds + '</ul></div>' +
          '<div class="dept-stage-box"><div style="font-size:0.74rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--c-black);margin-bottom:0.65rem;">Procedures &amp; Interventions</div><ul class="check-list">' + procs + '</ul></div>' +
          '</div>' +
          '<div class="dept-tech-pills">' + techs + '</div>' +
          '<div style="display:flex;gap:0.75rem;flex-wrap:wrap;padding-top:0.9rem;border-top:1px solid var(--emerald-15);">' +
          '<a href="' + GM.escapeHtml(GM.url('/book-appointment') + '?specialty=' + encodeURIComponent(activeSpec.slug)) + '" class="btn btn-primary">' +
          icons.render('calendar-plus', 16) + '<span>Book ' + GM.escapeHtml(activeSpec.short) + ' OPD</span></a>' +
          '<a href="' + GM.escapeHtml(GM.url('/departments/' + activeSpec.slug)) + '" class="btn btn-outline">' +
          '<span>Open Dedicated Specialty Page</span>' + icons.render('arrow-up-right', 16) + '</a>' +
          '</div>' +
          '</div>' +
          '</div>' +
          '</div>';

        container.querySelectorAll('[data-split-slug]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            selectedSlug = btn.getAttribute('data-split-slug') || '';
            render();
          });
        });
      }
    }

    if (catBar) {
      catBar.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-dept-filter]');
        if (!btn) return;
        activeCat = btn.getAttribute('data-dept-filter') || 'all';
        catBar.querySelectorAll('[data-dept-filter]').forEach(function (b) {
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

    viewButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        viewMode = btn.getAttribute('data-dept-view') || 'editorial';
        viewButtons.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        render();
      });
    });
  });
})();

