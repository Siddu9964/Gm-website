(function () {
  'use strict';

  var cfg = window.GM_CONFIG || {};
  var bootstrap = window.GM_BOOTSTRAP || {};
  var activeBranch = cfg.branch || 'nagarabhavi';
  var diagnosticsCache = [];

  function escapeHtml(val) {
    return String(val == null ? '' : val)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function url(path) {
    var base = String(cfg.basePath || '').replace(/\/+$/, '');
    var clean = '/' + String(path || '').replace(/^\/+/, '');
    if (clean === '/') {
      return base ? base + '/' : '/';
    }
    return base + clean;
  }

  function assetUrl(path) {
    var p = String(path || '');
    if (!p) return '';
    if (/^https?:\/\//i.test(p)) return p;
    var base = String(cfg.basePath || '').replace(/\/+$/, '');
    var clean = '/' + p.replace(/^\/+/, '');
    return base + clean;
  }

  function addToast(message) {
    var stack = document.getElementById('gm-toast-stack');
    if (!stack) return;
    var toast = document.createElement('div');
    toast.className = 'gm-toast';
    toast.innerHTML =
      '<span class="pulse-dot-linen" style="margin-top:5px;"></span>' +
      '<div style="flex:1;">' +
      escapeHtml(message) +
      '</div>';
    stack.appendChild(toast);
    setTimeout(function () {
      if (toast.parentNode) toast.parentNode.removeChild(toast);
    }, 4200);
  }

  function apiFetch(endpoint, options) {
    var opts = options || {};
    var cleanEp = String(endpoint || '').replace(/^\/+/, '');
    var apiBase = String(cfg.apiBase || url('/api')).replace(/\/+$/, '');
    var targetUrl = apiBase + '/' + cleanEp;
    var method = String(opts.method || 'GET').toUpperCase();
    var headers = Object.assign(
      {
        Accept: 'application/json',
        'X-Hospital-Branch': opts.branch || activeBranch,
      },
      opts.headers || {}
    );

    var body = opts.body;
    if (body && typeof body === 'object' && !(body instanceof FormData)) {
      headers['Content-Type'] = 'application/json';
      body = JSON.stringify(body);
    }

    return fetch(targetUrl, { method: method, headers: headers, body: body }).then(function (res) {
      return res.json();
    });
  }

  function getActiveBranchInfo() {
    var branches = (bootstrap && bootstrap.branches) || {};
    return (
      branches[activeBranch] ||
      branches.nagarabhavi || {
        short_name: 'Nagarabhavi',
        name: 'GM Hospitals — Nagarabhavi Flagship',
        landline: '080 2301 1600',
        landline_tel: '+918023011600',
        emergency_tel: '+918023011600',
      }
    );
  }

  function syncBranchDom() {
    var bInfo = getActiveBranchInfo();

    document.querySelectorAll('[data-branch-switch]').forEach(function (btn) {
      var target = btn.getAttribute('data-branch-switch');
      if (target === activeBranch) {
        btn.classList.add('is-active');
      } else {
        btn.classList.remove('is-active');
      }
    });

    document.querySelectorAll('[data-branch-subtitle]').forEach(function (el) {
      el.textContent = bInfo.short_name + ' · Bengaluru';
    });

    document.querySelectorAll('[data-branch-short]').forEach(function (el) {
      el.textContent = bInfo.short_name;
    });

    document.querySelectorAll('[data-branch-name]').forEach(function (el) {
      el.textContent = bInfo.name || ('GM Hospitals — ' + bInfo.short_name);
    });

    document.querySelectorAll('[data-branch-landline]').forEach(function (el) {
      el.textContent = bInfo.landline;
    });

    document.querySelectorAll('[data-branch-emergency-link]').forEach(function (el) {
      el.setAttribute('href', 'tel:' + bInfo.emergency_tel);
    });

    document.querySelectorAll('[data-branch-landline-link]').forEach(function (el) {
      el.setAttribute('href', 'tel:' + bInfo.landline_tel);
    });
  }

  function setBranchCookie(branch) {
    try {
      localStorage.setItem('gm_branch', branch);
    } catch (e) {
      // Ignore storage error
    }
    document.cookie = 'gm_branch=' + encodeURIComponent(branch) + '; path=/; max-age=2592000; SameSite=Lax';
  }

  function switchBranch(nextBranch, silent) {
    if (!nextBranch || nextBranch === activeBranch) return Promise.resolve(bootstrap);
    activeBranch = nextBranch;
    cfg.branch = nextBranch;
    setBranchCookie(nextBranch);
    syncBranchDom();

    if (!silent) {
      var label = nextBranch === 'basaveshwaranagar' ? 'Basaveshwaranagar' : 'Nagarabhavi';
      addToast('Switched active campus to GM Hospitals — ' + label + '. Syncing live MySQL data…');
    }

    diagnosticsCache = [];

    return Promise.all([
      apiFetch('branch/switch', { method: 'POST', body: { branch: nextBranch }, branch: nextBranch }).catch(function () {
        return null;
      }),
      apiFetch('bootstrap?branch=' + encodeURIComponent(nextBranch), { branch: nextBranch }),
    ]).then(function (results) {
      var data = results[1];
      if (data && data.success) {
        bootstrap = data;
        window.GM_BOOTSTRAP = data;
        syncBranchDom();
        document.dispatchEvent(
          new CustomEvent('gm:branch-changed', {
            detail: { branch: activeBranch, bootstrap: bootstrap },
          })
        );
      }
      return bootstrap;
    });
  }

  function renderDoctorCardHtml(doc, variant) {
    var v = variant || 'executive';
    var icons = window.GmIcons;
    var weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    var isAvail = String(doc.availability || '').toLowerCase() === 'available';
    var daysLower = String(doc.available_days || '').toLowerCase();
    var profileUrl = url('/doctors/' + encodeURIComponent(doc.doctor_id));
    var bookUrl = url('/book-appointment') + '?doctor_id=' + encodeURIComponent(doc.doctor_id);
    var fee = Math.round(Number(doc.consultation_fee || 500));
    var dayChips = weekDays
      .map(function (d) {
        var on = daysLower.indexOf(d.toLowerCase()) !== -1;
        return '<span class="doc-day-chip ' + (on ? 'is-on' : '') + '">' + d + '</span>';
      })
      .join('');

    if (v === 'banner') {
      var avatarInner = doc.photo_url
        ? '<img src="' + escapeHtml(assetUrl(doc.photo_url)) + '" alt="' + escapeHtml(doc.full_name) + '" loading="lazy" />'
        : '<span>' + escapeHtml(doc.initials) + '</span>';
      return (
        '<article class="gm-spotlight-card doc-banner-card">' +
        '<div class="doc-banner-head bg-architectural-grid">' +
        '<span class="doc-banner-spec">' + escapeHtml(doc.specialization) + '</span>' +
        '<span class="doc-banner-status ' + (isAvail ? 'is-online' : '') + '">' +
        '<span class="' + (isAvail ? 'pulse-dot' : '') + '"></span>' +
        '<span>' + (isAvail ? 'Available' : 'OPD') + '</span>' +
        '</span>' +
        '</div>' +
        '<div class="doc-banner-avatar-row">' +
        '<a href="' + escapeHtml(profileUrl) + '" class="doc-banner-avatar" aria-label="' + escapeHtml(doc.full_name) + '">' +
        avatarInner +
        '</a>' +
        '<span class="gm-badge gm-badge-tonal tabular-nums">' + escapeHtml(doc.experience_years) + '+ Yrs Experience</span>' +
        '</div>' +
        '<div class="doc-banner-body">' +
        '<h3 class="doc-banner-name"><a href="' + escapeHtml(profileUrl) + '">' + escapeHtml(doc.full_name) + '</a></h3>' +
        '<p class="doc-banner-qual">' + escapeHtml(doc.qualification) + '</p>' +
        '<div class="doc-banner-metrics tabular-nums">' +
        '<div><span>Timings</span><strong>' + escapeHtml(doc.timings_display) + '</strong></div>' +
        '<div><span>Chamber</span><strong>' + escapeHtml(doc.room_number) + '</strong></div>' +
        '<div><span>OPD Fee</span><strong>₹' + fee + '</strong></div>' +
        '</div>' +
        '<div class="doc-exec-days" style="margin-top:0.75rem;">' + dayChips + '</div>' +
        '<div class="doc-banner-actions">' +
        '<a href="' + escapeHtml(bookUrl) + '" class="btn btn-primary btn-sm" style="flex:1;">' +
        icons.render('calendar-plus', 15) +
        '<span>Book Appointment</span>' +
        '</a>' +
        '<a href="' + escapeHtml(profileUrl) + '" class="btn btn-outline btn-sm"><span>Profile</span></a>' +
        '</div>' +
        '</div>' +
        '</article>'
      );
    }

    var execAvatar = doc.photo_url
      ? '<img src="' + escapeHtml(assetUrl(doc.photo_url)) + '" alt="' + escapeHtml(doc.full_name) + '" loading="lazy" />'
      : '<span class="doc-exec-initials">' + escapeHtml(doc.initials) + '</span>';

    return (
      '<article class="gm-spotlight-card doc-exec-card">' +
      '<div class="doc-exec-media bg-architectural-grid">' +
      '<a href="' + escapeHtml(profileUrl) + '" class="doc-exec-avatar" aria-label="' + escapeHtml(doc.full_name) + '">' +
      execAvatar +
      '</a>' +
      '<span class="doc-exec-exp tabular-nums">' + escapeHtml(doc.experience_years) + '+ Yrs Exp</span>' +
      '</div>' +
      '<div class="doc-exec-main">' +
      '<div class="doc-exec-top-tags">' +
      '<span class="doc-exec-spec-pill">' +
      icons.render('stethoscope', 13, '', 'color:var(--c-emerald);flex-shrink:0;') +
      '<span>' + escapeHtml(doc.specialization) + '</span>' +
      '</span>' +
      '<span class="doc-exec-status ' + (isAvail ? 'is-online' : '') + '">' +
      (isAvail ? '<span class="pulse-dot-linen"></span>' : '') +
      '<span>' + (isAvail ? 'Available Today' : 'Scheduled OPD') + '</span>' +
      '</span>' +
      '</div>' +
      '<h3 class="doc-exec-name"><a href="' + escapeHtml(profileUrl) + '">' + escapeHtml(doc.full_name) + '</a></h3>' +
      '<p class="doc-exec-qual">' + escapeHtml(doc.qualification) + '</p>' +
      '<div class="doc-exec-schedule tabular-nums">' +
      '<div class="doc-exec-hours">' +
      icons.render('calendar', 14, '', 'color:var(--c-emerald);flex-shrink:0;') +
      '<span>OPD:</span><strong>' + escapeHtml(doc.timings_display) + '</strong>' +
      '</div>' +
      '<div class="doc-exec-days" aria-label="OPD Days: ' + escapeHtml(doc.available_days) + '">' + dayChips + '</div>' +
      '</div>' +
      '</div>' +
      '<div class="doc-exec-aside tabular-nums">' +
      '<div class="doc-exec-fee-block">' +
      '<span class="doc-exec-fee-label">Consultation Fee</span>' +
      '<div class="doc-exec-fee-value">₹' + fee + '</div>' +
      '<span class="doc-exec-room">Chamber: ' + escapeHtml(doc.room_number) + '</span>' +
      '</div>' +
      '<div class="doc-exec-cta-col">' +
      '<a href="' + escapeHtml(bookUrl) + '" class="btn btn-primary btn-sm" style="width:100%;">' +
      icons.render('calendar-plus', 15) +
      '<span>Book Slot</span>' +
      '</a>' +
      '<a href="' + escapeHtml(profileUrl) + '" class="btn btn-outline btn-sm" style="width:100%;">' +
      '<span>View Profile</span>' +
      icons.render('arrow-up-right', 14) +
      '</a>' +
      '</div>' +
      '</div>' +
      '</article>'
    );
  }

  function initHeaderAndDrawer() {
    var header = document.getElementById('gm-header');
    var drawer = document.getElementById('gm-mobile-drawer');
    var openBtn = document.getElementById('gm-drawer-open');
    var closeBtn = document.getElementById('gm-drawer-close');
    var drawerSearchBtn = document.getElementById('gm-drawer-search');

    if (header) {
      var onScroll = function () {
        header.classList.toggle('is-scrolled', window.scrollY > 18);
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    var syncScrollLock = function () {
      var searchOpen = document.getElementById('gm-search-modal-backdrop')?.classList.contains('is-open');
      var drawerOpen = drawer?.classList.contains('is-open');
      document.body.style.overflow = searchOpen || drawerOpen ? 'hidden' : '';
    };

    if (drawer && openBtn && closeBtn) {
      openBtn.addEventListener('click', function () {
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        syncScrollLock();
      });

      closeBtn.addEventListener('click', function () {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        syncScrollLock();
      });
    }

    if (drawerSearchBtn && drawer) {
      drawerSearchBtn.addEventListener('click', function () {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        openSearchModal();
      });
    }

    document.querySelectorAll('[data-branch-switch]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-branch-switch');
        if (target) switchBranch(target, false);
      });
    });
  }

  function renderSearchModalBody(query) {
    var body = document.getElementById('gm-search-modal-body');
    if (!body) return;
    var icons = window.GmIcons;
    var specialties = bootstrap.specialties || [];
    var doctors = bootstrap.doctors || [];
    var symptoms = bootstrap.symptom_navigator || [];
    var q = String(query || '').trim().toLowerCase();

    var matchedSymptoms = !q
      ? symptoms.slice(0, 3)
      : symptoms.filter(function (sym) {
          return (sym.label + ' ' + sym.hint).toLowerCase().indexOf(q) !== -1;
        }).slice(0, 4);

    var matchedSpecs = !q
      ? specialties.slice(0, 4)
      : specialties.filter(function (s) {
          return (
            s.name + ' ' + s.short + ' ' + s.tagline + ' ' +
            (s.procedures || []).join(' ') + ' ' + (s.conditions || []).join(' ')
          ).toLowerCase().indexOf(q) !== -1;
        }).slice(0, 5);

    var matchedDocs = !q
      ? doctors.slice(0, 4)
      : doctors.filter(function (d) {
          return (d.full_name + ' ' + d.specialization + ' ' + d.qualification + ' ' + d.designation)
            .toLowerCase()
            .indexOf(q) !== -1;
        }).slice(0, 5);

    var matchedDiags = !q
      ? diagnosticsCache.slice(0, 3)
      : diagnosticsCache.filter(function (dg) {
          return (dg.name + ' ' + dg.service_id + ' ' + dg.sample).toLowerCase().indexOf(q) !== -1;
        }).slice(0, 4);

    var total = matchedSymptoms.length + matchedSpecs.length + matchedDocs.length + matchedDiags.length;

    if (total === 0) {
      body.innerHTML =
        '<div style="text-align:center;padding:2rem 1rem;">' +
        '<p class="heading-sm">No exact match for “' + escapeHtml(query) + '”</p>' +
        '<p class="muted-text" style="margin-top:0.35rem;">Try searching by specialty (Cardiology, Orthopaedics), symptom, or book an OPD consultation directly.</p>' +
        '<a href="' + escapeHtml(url('/book-appointment')) + '" class="btn btn-primary btn-sm" style="margin-top:1rem;">Book OPD Consultation</a>' +
        '</div>';
      return;
    }

    var html = '';

    if (matchedSymptoms.length > 0) {
      html += '<div class="gm-search-group"><div class="gm-search-group-label">Symptoms &amp; Care Routing</div>';
      matchedSymptoms.forEach(function (sym) {
        html +=
          '<a href="' + escapeHtml(url('/departments/' + sym.specialty_slug)) + '" class="gm-search-row">' +
          '<div><div class="gm-search-row-title">' + escapeHtml(sym.label) + '</div>' +
          '<div class="gm-search-row-sub">' + escapeHtml(sym.hint) + '</div></div>' +
          '<span class="gm-badge gm-badge-tonal">' + escapeHtml(sym.urgency) + '</span>' +
          '</a>';
      });
      html += '</div>';
    }

    if (matchedSpecs.length > 0) {
      html += '<div class="gm-search-group"><div class="gm-search-group-label">Specialties &amp; Centres</div>';
      matchedSpecs.forEach(function (sp) {
        html +=
          '<a href="' + escapeHtml(url('/departments/' + sp.slug)) + '" class="gm-search-row">' +
          '<div style="display:flex;align-items:center;gap:0.75rem;">' +
          '<div class="gm-icon-box" style="width:36px;height:36px;border-radius:10px;">' +
          icons.render(sp.icon || 'stethoscope', 17) +
          '</div>' +
          '<div><div class="gm-search-row-title">' + escapeHtml(sp.name) + '</div>' +
          '<div class="gm-search-row-sub">' + escapeHtml(sp.floor) + '</div></div>' +
          '</div>' +
          icons.render('arrow-up-right', 16, '', 'color:var(--c-emerald);') +
          '</a>';
      });
      html += '</div>';
    }

    if (matchedDocs.length > 0) {
      html += '<div class="gm-search-group"><div class="gm-search-group-label">Specialist Consultants</div>';
      matchedDocs.forEach(function (doc) {
        html +=
          '<a href="' + escapeHtml(url('/doctors/' + encodeURIComponent(doc.doctor_id))) + '" class="gm-search-row">' +
          '<div><div class="gm-search-row-title">' + escapeHtml(doc.full_name) + '</div>' +
          '<div class="gm-search-row-sub">' + escapeHtml(doc.specialization) + ' · ' + escapeHtml(doc.qualification) + '</div></div>' +
          '<span class="gm-badge gm-badge-solid tabular-nums">₹' + Math.round(Number(doc.consultation_fee || 500)) + '</span>' +
          '</a>';
      });
      html += '</div>';
    }

    if (matchedDiags.length > 0) {
      html += '<div class="gm-search-group"><div class="gm-search-group-label">24*7 Diagnostics &amp; Imaging</div>';
      matchedDiags.forEach(function (dg) {
        var priceText = Number(dg.price) > 0 ? '₹' + Math.round(Number(dg.price)) : '24*7';
        html +=
          '<a href="' + escapeHtml(url('/services')) + '#diagnostics-explorer" class="gm-search-row">' +
          '<div><div class="gm-search-row-title">' + escapeHtml(dg.name) + '</div>' +
          '<div class="gm-search-row-sub">' + escapeHtml(dg.category) + ' · ' + escapeHtml(dg.prep) + ' · TAT: ' + escapeHtml(dg.tat) + '</div></div>' +
          '<span class="gm-badge gm-badge-tonal tabular-nums">' + priceText + '</span>' +
          '</a>';
      });
      html += '</div>';
    }

    body.innerHTML = html;
  }

  function openSearchModal() {
    var backdrop = document.getElementById('gm-search-modal-backdrop');
    var input = document.getElementById('gm-search-modal-input');
    if (!backdrop || !input) return;

    backdrop.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    input.value = '';
    renderSearchModalBody('');
    setTimeout(function () {
      input.focus();
    }, 60);

    if (diagnosticsCache.length === 0) {
      apiFetch('diagnostics?branch=' + encodeURIComponent(activeBranch)).then(function (res) {
        if (res && res.success) {
          diagnosticsCache = res.data || [];
          renderSearchModalBody(input.value);
        }
      });
    }
  }

  function closeSearchModal() {
    var backdrop = document.getElementById('gm-search-modal-backdrop');
    if (!backdrop) return;
    backdrop.classList.remove('is-open');
    var drawerOpen = document.getElementById('gm-mobile-drawer')?.classList.contains('is-open');
    if (!drawerOpen) {
      document.body.style.overflow = '';
    }
  }

  function initSearchModal() {
    var backdrop = document.getElementById('gm-search-modal-backdrop');
    var input = document.getElementById('gm-search-modal-input');
    var closeBtn = document.getElementById('gm-search-modal-close');

    document.querySelectorAll('[data-open-search]').forEach(function (btn) {
      btn.addEventListener('click', openSearchModal);
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', closeSearchModal);
    }

    if (backdrop) {
      backdrop.addEventListener('click', function (ev) {
        if (ev.target === backdrop) closeSearchModal();
      });
    }

    if (input) {
      input.addEventListener('input', function () {
        renderSearchModalBody(input.value);
      });
    }

    window.addEventListener('keydown', function (ev) {
      if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === 'k') {
        ev.preventDefault();
        if (backdrop && backdrop.classList.contains('is-open')) {
          closeSearchModal();
        } else {
          openSearchModal();
        }
      } else if (ev.key === 'Escape' && backdrop && backdrop.classList.contains('is-open')) {
        closeSearchModal();
      }
    });
  }

  window.GM = {
    get branch() {
      return activeBranch;
    },
    get bootstrap() {
      return bootstrap;
    },
    getActiveBranchInfo: getActiveBranchInfo,
    url: url,
    assetUrl: assetUrl,
    escapeHtml: escapeHtml,
    apiFetch: apiFetch,
    addToast: addToast,
    setBranchPreference: setBranchCookie,
    switchBranch: switchBranch,
    renderDoctorCardHtml: renderDoctorCardHtml,
    openSearchModal: openSearchModal,
    closeSearchModal: closeSearchModal,
  };

  document.addEventListener('DOMContentLoaded', function () {
    initHeaderAndDrawer();
    initSearchModal();

    // Reconcile stored branch preference if no query param override was passed
    try {
      var params = new URLSearchParams(window.location.search);
      var stored = localStorage.getItem('gm_branch');
      if (!params.has('branch') && stored && stored !== activeBranch && (stored === 'nagarabhavi' || stored === 'basaveshwaranagar')) {
        switchBranch(stored, true);
      } else {
        setBranchCookie(activeBranch);
      }
    } catch (e) {
      // Ignore
    }

    if (window.location.hash) {
      var targetEl = document.querySelector(window.location.hash);
      if (targetEl) {
        setTimeout(function () {
          targetEl.scrollIntoView({ behavior: 'smooth' });
        }, 80);
      }
    }
  });
})();

