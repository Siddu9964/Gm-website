(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var icons = window.GmIcons;
    if (!GM) return;

    var bootstrap = GM.bootstrap || {};

    // 1. Quick OPD Slot Finder Form (Branch- & Specialty-Isolated Consultant List)
    var qbForm = document.getElementById('home-quick-book-form');
    var qbBranch = document.getElementById('qb-branch');
    var qbSpec = document.getElementById('qb-specialty');
    var qbDoc = document.getElementById('qb-doctor');
    var qbDate = document.getElementById('qb-date');
    var qbStatusNote = document.getElementById('qb-status-note');

    var qbState = {
      branch: qbBranch ? qbBranch.value : GM.branch,
      branchDoctors: bootstrap.doctors || [],
      reqSeq: 0,
    };

    function getBranchShortLabel(branchSlug) {
      return branchSlug === 'basaveshwaranagar' ? 'Basaveshwaranagar' : 'Nagarabhavi';
    }

    function filterQuickBookDoctors(docsList, specSlug) {
      if (!specSlug) return docsList;
      var target = String(specSlug).trim().toLowerCase();
      return docsList.filter(function (doc) {
        return (
          String(doc.specialty_slug || '').toLowerCase() === target ||
          String(doc.specialization || '').toLowerCase().indexOf(target) !== -1
        );
      });
    }

    function renderQuickBookSpecialties() {
      if (!qbSpec) return;
      var prevSpec = qbSpec.value;
      var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
      var counts = {};
      qbState.branchDoctors.forEach(function (doc) {
        var slug = String(doc.specialty_slug || '');
        if (slug) counts[slug] = (counts[slug] || 0) + 1;
      });

      var optionsHtml = '<option value="">All Specialties (' + qbState.branchDoctors.length + ')</option>';
      optionsHtml += specs.map(function (sp) {
        var cnt = counts[sp.slug] || 0;
        var label = sp.short + (cnt > 0 ? ' (' + cnt + ')' : '');
        return '<option value="' + GM.escapeHtml(sp.slug) + '">' + GM.escapeHtml(label) + '</option>';
      }).join('');

      qbSpec.innerHTML = optionsHtml;
      qbSpec.value = prevSpec;
    }

    function renderQuickBookDoctors(doctorsSubset, isLoading) {
      if (!qbDoc) return;
      var branchLabel = getBranchShortLabel(qbState.branch);
      var specSlug = qbSpec ? qbSpec.value : '';

      if (isLoading) {
        qbDoc.disabled = true;
        qbDoc.innerHTML = '<option value="">Loading ' + GM.escapeHtml(branchLabel) + ' consultants…</option>';
        if (qbStatusNote) {
          qbStatusNote.textContent = 'Checking live ' + branchLabel + ' consultant roster…';
        }
        return;
      }

      qbDoc.disabled = false;
      var prevDocId = qbDoc.value;
      var list = Array.isArray(doctorsSubset) ? doctorsSubset : filterQuickBookDoctors(qbState.branchDoctors, specSlug);

      if (list.length === 0) {
        var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
        var specObj = specs.find(function (s) { return s.slug === specSlug; });
        var deptName = specObj ? specObj.short : 'this specialty';
        qbDoc.innerHTML = '<option value="">' +
          GM.escapeHtml(specSlug ? ('No ' + deptName + ' consultants at ' + branchLabel) : ('No consultants available at ' + branchLabel)) +
          '</option>';
        qbDoc.value = '';
        if (qbStatusNote) {
          qbStatusNote.textContent = specSlug
            ? '0 ' + deptName + ' consultants at ' + branchLabel + ' · Try All Specialties or switch campus'
            : '0 consultants found at ' + branchLabel;
        }
        return;
      }

      var optionsHtml = '<option value="">Any Available Specialist (' + list.length + ')</option>';
      optionsHtml += list.map(function (doc) {
        return '<option value="' + GM.escapeHtml(doc.doctor_id) + '">' +
          GM.escapeHtml(doc.full_name) + ' — ' + GM.escapeHtml(doc.specialization) +
          '</option>';
      }).join('');
      qbDoc.innerHTML = optionsHtml;

      var stillValid = list.some(function (doc) { return doc.doctor_id === prevDocId; });
      qbDoc.value = stillValid ? prevDocId : '';

      if (qbStatusNote) {
        var specsAll = (GM.bootstrap && GM.bootstrap.specialties) || [];
        var matchedSpec = specsAll.find(function (s) { return s.slug === specSlug; });
        qbStatusNote.textContent = specSlug && matchedSpec
          ? 'Showing ' + list.length + ' ' + matchedSpec.short + ' consultant' + (list.length === 1 ? '' : 's') + ' at ' + branchLabel
          : 'Showing ' + list.length + ' consultants at ' + branchLabel + ' · Instant APT Token Generation';
      }
    }

    function fetchQuickBookDoctors(targetBranch, targetSpec) {
      var seq = ++qbState.reqSeq;
      qbState.branch = targetBranch;
      renderQuickBookDoctors(null, true);

      var endpoint = 'doctors?branch=' + encodeURIComponent(targetBranch);
      if (targetSpec) {
        endpoint += '&specialty=' + encodeURIComponent(targetSpec);
      }

      // Fetch full branch roster when changing branch so department counts stay accurate
      if (!targetSpec) {
        return GM.apiFetch(endpoint, { branch: targetBranch })
          .then(function (res) {
            if (seq !== qbState.reqSeq) return;
            qbState.branchDoctors = (res && res.success && Array.isArray(res.data)) ? res.data : [];
            renderQuickBookSpecialties();
            renderQuickBookDoctors(qbState.branchDoctors, false);
          })
          .catch(function () {
            if (seq !== qbState.reqSeq) return;
            renderQuickBookDoctors([], false);
          });
      }

      return Promise.all([
        GM.apiFetch('doctors?branch=' + encodeURIComponent(targetBranch), { branch: targetBranch }),
        GM.apiFetch(endpoint, { branch: targetBranch }),
      ])
        .then(function (results) {
          if (seq !== qbState.reqSeq) return;
          var allRes = results[0];
          var filteredRes = results[1];
          qbState.branchDoctors = (allRes && allRes.success && Array.isArray(allRes.data)) ? allRes.data : [];
          renderQuickBookSpecialties();
          var filteredList = (filteredRes && filteredRes.success && Array.isArray(filteredRes.data))
            ? filteredRes.data
            : filterQuickBookDoctors(qbState.branchDoctors, targetSpec);
          renderQuickBookDoctors(filteredList, false);
        })
        .catch(function () {
          if (seq !== qbState.reqSeq) return;
          renderQuickBookDoctors([], false);
        });
    }

    if (qbBranch) {
      qbBranch.addEventListener('change', function () {
        if (qbDoc) qbDoc.value = '';
        fetchQuickBookDoctors(qbBranch.value, qbSpec ? qbSpec.value : '');
      });
    }

    if (qbSpec) {
      qbSpec.addEventListener('change', function () {
        var currentBranch = qbBranch ? qbBranch.value : qbState.branch;
        var selectedSpec = qbSpec.value;
        var seq = ++qbState.reqSeq;

        // Immediate responsive filter from the active branch's roster, confirmed live against DoctorService
        renderQuickBookDoctors(filterQuickBookDoctors(qbState.branchDoctors, selectedSpec), false);

        var ep = 'doctors?branch=' + encodeURIComponent(currentBranch) +
          (selectedSpec ? '&specialty=' + encodeURIComponent(selectedSpec) : '');
        GM.apiFetch(ep, { branch: currentBranch }).then(function (res) {
          if (seq !== qbState.reqSeq) return;
          if (res && res.success && Array.isArray(res.data)) {
            if (!selectedSpec) {
              qbState.branchDoctors = res.data;
              renderQuickBookSpecialties();
            }
            renderQuickBookDoctors(res.data, false);
          }
        });
      });
    }

    if (qbForm) {
      qbForm.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var selectedBranch = qbBranch ? qbBranch.value : GM.branch;
        if (selectedBranch && selectedBranch !== GM.branch) {
          GM.setBranchPreference(selectedBranch);
        }
        var params = new URLSearchParams();
        params.set('branch', selectedBranch);
        if (qbSpec && qbSpec.value) params.set('specialty', qbSpec.value);
        if (qbDoc && qbDoc.value) params.set('doctor_id', qbDoc.value);
        if (qbDate && qbDate.value) params.set('date', qbDate.value);
        window.location.href = GM.url('/book-appointment') + '?' + params.toString();
      });
    }

    // 2. Centre of Excellence Infinite Auto-Scrolling Carousel
    var coeShell = document.getElementById('coe-carousel-shell');
    var coeTrack = document.getElementById('coe-carousel');
    var coeItems = bootstrap.centre_of_excellence || [];
    var coeIndex = 0;
    var coePaused = false;
    var coeTimer = null;
    var dragState = { down: false, startX: 0, scrollLeft: 0, moved: false };

    function getStepWidth() {
      if (!coeTrack) return 300;
      var slides = coeTrack.querySelectorAll('.coe-slide');
      if (slides.length >= 2) {
        return slides[1].offsetLeft - slides[0].offsetLeft;
      }
      return slides[0] ? slides[0].getBoundingClientRect().width : 300;
    }

    function updateCoeDots() {
      document.querySelectorAll('[data-coe-dot]').forEach(function (dot) {
        var idx = parseInt(dot.getAttribute('data-coe-dot') || '0', 10);
        dot.classList.toggle('is-active', idx === coeIndex);
      });
    }

    function goToCoeIndex(nextIdx) {
      var total = coeItems.length;
      if (!coeTrack || !total) return;
      var step = getStepWidth();

      if (nextIdx < 0) {
        coeTrack.scrollTo({ left: total * step, behavior: 'instant' });
        window.requestAnimationFrame(function () {
          coeTrack.scrollTo({ left: (total - 1) * step, behavior: 'smooth' });
        });
        coeIndex = total - 1;
        updateCoeDots();
        return;
      }

      coeTrack.scrollTo({ left: nextIdx * step, behavior: 'smooth' });
      if (nextIdx >= total) {
        coeIndex = 0;
        setTimeout(function () {
          if (coeTrack) coeTrack.scrollTo({ left: 0, behavior: 'instant' });
        }, 520);
      } else {
        coeIndex = nextIdx;
      }
      updateCoeDots();
    }

    function startCoeAuto() {
      if (coeTimer) clearInterval(coeTimer);
      if (!coeTrack || !coeItems.length) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      coeTimer = setInterval(function () {
        if (!coePaused) goToCoeIndex(coeIndex + 1);
      }, 2600);
    }

    if (coeShell && coeTrack) {
      coeShell.addEventListener('mouseenter', function () { coePaused = true; });
      coeShell.addEventListener('mouseleave', function () { coePaused = false; });
      coeShell.addEventListener('touchstart', function () { coePaused = true; }, { passive: true });
      coeShell.addEventListener('touchend', function () { coePaused = false; });

      coeTrack.addEventListener('mousedown', function (e) {
        dragState = {
          down: true,
          startX: e.pageX - coeTrack.offsetLeft,
          scrollLeft: coeTrack.scrollLeft,
          moved: false,
        };
      });
      coeTrack.addEventListener('mousemove', function (e) {
        if (!dragState.down) return;
        var x = e.pageX - coeTrack.offsetLeft;
        var walk = (x - dragState.startX) * 1.2;
        if (Math.abs(walk) > 6) dragState.moved = true;
        coeTrack.scrollLeft = dragState.scrollLeft - walk;
      });
      coeTrack.addEventListener('mouseup', function () { dragState.down = false; });
      coeTrack.addEventListener('mouseleave', function () { dragState.down = false; });
      coeTrack.querySelectorAll('.coe-item').forEach(function (link) {
        link.addEventListener('click', function (e) {
          if (dragState.moved) e.preventDefault();
        });
      });

      ['coe-prev-side', 'coe-prev-btn'].forEach(function (id) {
        var btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', function () { goToCoeIndex(coeIndex - 1); });
      });
      ['coe-next-side', 'coe-next-btn'].forEach(function (id) {
        var btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', function () { goToCoeIndex(coeIndex + 1); });
      });
      document.querySelectorAll('[data-coe-dot]').forEach(function (dot) {
        dot.addEventListener('click', function () {
          goToCoeIndex(parseInt(dot.getAttribute('data-coe-dot') || '0', 10));
        });
      });

      startCoeAuto();
    }

    // 3. Master-Detail Departments Explorer
    var deptCatsWrap = document.getElementById('home-dept-cats');
    var deptRail = document.getElementById('home-dept-rail');
    var deptStage = document.getElementById('home-dept-stage');
    var activeDeptCat = 'All';
    var activeDeptSlug = (bootstrap.specialties && bootstrap.specialties[0] && bootstrap.specialties[0].slug) || 'cardiology';

    function renderDeptStage(spec, globalNum) {
      if (!deptStage || !spec) return;
      var conds = (spec.conditions || []).slice(0, 4).map(function (c) {
        return '<li style="font-size:0.86rem;">' + GM.escapeHtml(c) + '</li>';
      }).join('');
      var procs = (spec.procedures || []).slice(0, 4).map(function (p) {
        return '<li style="font-size:0.86rem;">' + GM.escapeHtml(p) + '</li>';
      }).join('');
      var techs = (spec.technology || []).map(function (t) {
        return '<span class="dept-tech-pill">+ ' + GM.escapeHtml(t) + '</span>';
      }).join('');

      deptStage.innerHTML =
        '<div class="dept-stage-banner section-emerald bg-architectural-grid">' +
        '<div class="dept-stage-banner-watermark tabular-nums">' + String(globalNum || 1).padStart(2, '0') + '</div>' +
        '<div style="display:flex;flex-wrap:wrap;gap:0.6rem;align-items:center;margin-bottom:0.9rem;">' +
        '<span class="tech-code-tag">' + GM.escapeHtml(spec.code || ('DEPT-' + String(globalNum || 1).padStart(3, '0'))) + '</span>' +
        '<span class="eyebrow">' + GM.escapeHtml(spec.category) + '</span>' +
        '<span class="gm-badge gm-badge-linen">' + GM.escapeHtml(spec.floor) + '</span>' +
        '</div>' +
        '<h3 class="display-md" style="color:var(--c-linen);">' + GM.escapeHtml(spec.name) + '</h3>' +
        '<p style="color:var(--linen-82);margin-top:0.65rem;font-size:0.95rem;max-width:680px;">' + GM.escapeHtml(spec.overview) + '</p>' +
        '</div>' +
        '<div class="dept-stage-body">' +
        '<div class="dept-stage-columns">' +
        '<div class="dept-stage-box"><div style="font-size:0.74rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--c-black);margin-bottom:0.65rem;">Conditions Treated</div><ul class="check-list">' + conds + '</ul></div>' +
        '<div class="dept-stage-box"><div style="font-size:0.74rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--c-black);margin-bottom:0.65rem;">Key Procedures &amp; Care</div><ul class="check-list">' + procs + '</ul></div>' +
        '</div>' +
        '<div><div style="font-size:0.73rem;font-weight:800;text-transform:uppercase;letter-spacing:0.09em;color:var(--ink-muted);margin-bottom:0.5rem;">Dedicated Clinical Infrastructure</div><div class="dept-tech-pills">' + techs + '</div></div>' +
        '<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.85rem;padding-top:1rem;border-top:1px solid var(--emerald-15);">' +
        '<div style="display:flex;gap:0.65rem;flex-wrap:wrap;">' +
        '<a href="' + GM.escapeHtml(GM.url('/book-appointment') + '?specialty=' + encodeURIComponent(spec.slug)) + '" class="btn btn-primary">' +
        icons.render('calendar-plus', 16) + '<span>Book ' + GM.escapeHtml(spec.short) + ' OPD</span></a>' +
        '<a href="' + GM.escapeHtml(GM.url('/departments/' + spec.slug)) + '" class="btn btn-outline">' +
        '<span>Full Department Page</span>' + icons.render('arrow-up-right', 16) + '</a>' +
        '</div>' +
        '<a href="' + GM.escapeHtml(GM.url('/doctors') + '?specialty=' + encodeURIComponent(spec.slug)) + '" class="muted-text" style="font-weight:700;font-size:0.84rem;color:var(--c-black);">' +
        'View ' + GM.escapeHtml(spec.short) + ' Consultants →</a>' +
        '</div>' +
        '</div>';
    }

    function renderDeptExplorer() {
      var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
      var list = activeDeptCat === 'All' ? specs : specs.filter(function (s) { return s.category === activeDeptCat; });
      var active = list.find(function (s) { return s.slug === activeDeptSlug; }) || list[0] || specs[0];
      if (!active || !deptRail) return;
      activeDeptSlug = active.slug;

      deptRail.innerHTML = list.map(function (spec) {
        var globalNum = specs.findIndex(function (s) { return s.slug === spec.slug; }) + 1;
        var isSel = spec.slug === active.slug;
        return (
          '<button type="button" role="tab" aria-selected="' + (isSel ? 'true' : 'false') + '" class="dept-rail-btn ' + (isSel ? 'is-active' : '') + '" data-dept-slug="' + GM.escapeHtml(spec.slug) + '">' +
          '<span class="dept-rail-num tabular-nums">' + String(globalNum).padStart(2, '0') + '</span>' +
          '<span class="dept-rail-icon">' + icons.render(spec.icon || 'stethoscope', 18) + '</span>' +
          '<span style="flex:1;min-width:0;">' +
          '<span class="dept-rail-title" style="display:block;">' + GM.escapeHtml(spec.name) + '</span>' +
          '<span class="dept-rail-meta" style="display:block;">' + GM.escapeHtml(spec.category) + ' · ' + GM.escapeHtml(spec.floor) + '</span>' +
          '</span>' +
          icons.render('chevron-right', 16) +
          '</button>'
        );
      }).join('');

      var activeNum = specs.findIndex(function (s) { return s.slug === active.slug; }) + 1;
      renderDeptStage(active, activeNum);
    }

    if (deptCatsWrap) {
      deptCatsWrap.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-dept-cat]');
        if (!btn) return;
        activeDeptCat = btn.getAttribute('data-dept-cat') || 'All';
        deptCatsWrap.querySelectorAll('[data-dept-cat]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
        var first = activeDeptCat === 'All' ? specs[0] : specs.find(function (s) { return s.category === activeDeptCat; });
        if (first) activeDeptSlug = first.slug;
        renderDeptExplorer();
      });
    }

    if (deptRail) {
      deptRail.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-dept-slug]');
        if (!btn) return;
        activeDeptSlug = btn.getAttribute('data-dept-slug') || '';
        renderDeptExplorer();
      });
    }

    // 4. Symptom-to-Specialty Navigator
    var symBtns = document.getElementById('home-symptom-buttons');
    var symPanel = document.getElementById('home-symptom-panel');
    if (symBtns && symPanel) {
      symBtns.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-symptom-idx]');
        if (!btn) return;
        var idx = parseInt(btn.getAttribute('data-symptom-idx') || '0', 10);
        var syms = (GM.bootstrap && GM.bootstrap.symptom_navigator) || [];
        var specs = (GM.bootstrap && GM.bootstrap.specialties) || [];
        var sym = syms[idx] || syms[0];
        if (!sym) return;
        var spec = specs.find(function (s) { return s.slug === sym.specialty_slug; }) || specs[0];
        if (!spec) return;

        symBtns.querySelectorAll('[data-symptom-idx]').forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });

        symPanel.innerHTML =
          '<div>' +
          '<span class="eyebrow">' + GM.escapeHtml(sym.urgency) + '</span>' +
          '<div style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--linen-72);margin-top:1.25rem;">Recommended GM Department</div>' +
          '<h3 class="serif-display" style="font-size:2.1rem;color:var(--c-linen);margin-top:0.3rem;">' + GM.escapeHtml(spec.name) + '</h3>' +
          '<p style="color:var(--linen-82);margin-top:0.75rem;font-size:0.95rem;">' + GM.escapeHtml(sym.hint) + '</p>' +
          '</div>' +
          '<div style="display:flex;flex-wrap:wrap;gap:0.75rem;padding-top:1rem;border-top:1px solid var(--linen-22);">' +
          '<a href="' + GM.escapeHtml(GM.url('/book-appointment') + '?specialty=' + encodeURIComponent(spec.slug)) + '" class="btn btn-linen btn-sm">' +
          icons.render('calendar-plus', 15) + '<span>Book Specialist Slot</span></a>' +
          '<a href="' + GM.escapeHtml(GM.url('/departments/' + spec.slug)) + '" class="btn btn-ghost-linen btn-sm">' +
          '<span>Department Overview</span>' + icons.render('arrow-right', 15) + '</a>' +
          '</div>';
      });
    }

    // 5. 24*7 Hospital Facilities Explorer
    var facTabs = document.getElementById('home-facility-tabs');
    var facStage = document.getElementById('home-facility-stage');
    if (facTabs && facStage) {
      facTabs.addEventListener('click', function (ev) {
        var btn = ev.target && ev.target.closest('[data-facility-idx]');
        if (!btn) return;
        var idx = parseInt(btn.getAttribute('data-facility-idx') || '0', 10);
        var facs = (GM.bootstrap && GM.bootstrap.facilities) || [];
        var fac = facs[idx] || facs[0];
        if (!fac) return;
        var bInfo = GM.getActiveBranchInfo();

        facTabs.querySelectorAll('[data-facility-idx]').forEach(function (b) {
          var active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        var highlights = (fac.highlights || []).map(function (hl) {
          return '<li style="font-size:0.88rem;">' + GM.escapeHtml(hl) + '</li>';
        }).join('');

        facStage.innerHTML =
          '<div class="gm-duotone-wrap" style="aspect-ratio:16/11;">' +
          '<img src="' + GM.escapeHtml(GM.assetUrl(fac.image)) + '" alt="' + GM.escapeHtml(fac.title) + '" class="gm-duotone-img" />' +
          '</div>' +
          '<div style="display:flex;flex-direction:column;gap:0.9rem;">' +
          '<span class="eyebrow" style="align-self:flex-start;">' + GM.escapeHtml(fac.badge) + '</span>' +
          '<h3 class="display-md">' + GM.escapeHtml(fac.title) + '</h3>' +
          '<p class="muted-text" style="font-size:0.94rem;">' + GM.escapeHtml(fac.summary) + '</p>' +
          '<ul class="check-list">' + highlights + '</ul>' +
          '<div style="display:flex;gap:0.65rem;flex-wrap:wrap;margin-top:0.35rem;">' +
          '<a href="' + GM.escapeHtml(GM.url('/facilities') + '#' + fac.id) + '" class="btn btn-primary btn-sm">' +
          '<span>Inspect Unit Details</span>' + icons.render('arrow-right', 15, 'icon-arrow') + '</a>' +
          '<a href="tel:' + GM.escapeHtml(bInfo.emergency_tel) + '" class="btn btn-outline btn-sm tabular-nums">' +
          '<span>24*7 Desk: ' + GM.escapeHtml(bInfo.landline) + '</span></a>' +
          '</div>' +
          '</div>';
      });
    }

    // 6. Sync dynamic campus sections when user switches campus globally
    document.addEventListener('gm:branch-changed', function (ev) {
      var detail = ev.detail || {};
      var nextData = detail.bootstrap || {};
      var bInfo = GM.getActiveBranchInfo();
      var docs = nextData.doctors || [];

      var heroEyebrow = document.querySelector('[data-hero-eyebrow]');
      if (heroEyebrow) {
        heroEyebrow.textContent = 'GM Healthcare · ' + bInfo.short_name + ' & West Bengaluru';
      }

      var heroDocCount = document.querySelector('[data-hero-doc-count]');
      if (heroDocCount) {
        heroDocCount.textContent = docs.length + '+ Consultants';
      }

      if (qbBranch) qbBranch.value = detail.branch;
      qbState.reqSeq += 1;
      qbState.branch = detail.branch;
      qbState.branchDoctors = docs;
      renderQuickBookSpecialties();
      renderQuickBookDoctors(null, false);

      var homeDocsGrid = document.getElementById('home-doctors-grid');
      if (homeDocsGrid) {
        homeDocsGrid.innerHTML = docs.slice(0, 6).map(function (doc) {
          return '<div style="width:100%;display:flex;">' + GM.renderDoctorCardHtml(doc, 'executive') + '</div>';
        }).join('');
      }

      var beds = nextData.bed_summary || [];
      var totalBeds = 0;
      var openBeds = 0;
      var icuOpen = 0;
      beds.forEach(function (b) {
        totalBeds += Number(b.total || 0);
        openBeds += Number(b.available || 0);
        if (String(b.room_type || '').toLowerCase().indexOf('icu') !== -1) {
          icuOpen += Number(b.available || 0);
        }
      });

      var heroBedEl = document.querySelector('[data-hero-bed-summary]');
      if (heroBedEl && beds.length > 0) {
        heroBedEl.textContent = openBeds + '/' + Math.max(1, totalBeds) + ' Open · ICU: ' + icuOpen;
      }

      var telGrid = document.getElementById('home-telemetry-bed-grid');
      if (telGrid && beds.length > 0) {
        telGrid.innerHTML = beds.map(function (bRow) {
          var tot = Math.max(1, Number(bRow.total || 1));
          var avail = Number(bRow.available || 0);
          var pct = Math.min(100, Math.max(6, Math.round((avail / tot) * 100)));
          return (
            '<div class="telemetry-bed-cell">' +
            '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">' +
            '<span style="font-weight:700;font-size:0.88rem;color:var(--c-linen);">' + GM.escapeHtml(bRow.room_type) + '</span>' +
            '<span class="mono-code" style="color:var(--c-linen);">' + avail + '/' + tot + '</span>' +
            '</div>' +
            '<div class="telemetry-bar-track"><div class="telemetry-bar-fill" style="width:' + pct + '%;"></div></div>' +
            '<div style="font-size:0.74rem;color:var(--linen-82);">' + avail + ' Ready for Admission (' + pct + '% Open)</div>' +
            '</div>'
          );
        }).join('');
      }
    });
  });
})();

