(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var icons = window.GmIcons;
    var stage = document.getElementById('wizard-stage');
    if (!GM || !stage) return;

    var init = window.GM_BOOKING_INIT || {};
    var today = init.today || new Date().toISOString().slice(0, 10);
    var specialties = (GM.bootstrap && GM.bootstrap.specialties) || [];

    var state = {
      step: 1,
      wizBranch: init.branch || GM.branch || 'nagarabhavi',
      specialty: init.specialty || '',
      doctors: (GM.bootstrap && GM.bootstrap.doctors) || [],
      loadingDocs: false,
      selectedDoctor: null,
      date: init.date || today,
      slotsData: null,
      loadingSlots: false,
      selectedTime: '',
      selectedTimeLabel: '',
      lookupPhone: '',
      familyMatches: null,
      patientId: '',
      firstName: '',
      lastName: '',
      phone: '',
      age: '32',
      sex: 'Male',
      email: '',
      reason: init.reason || '',
      submitting: false,
      bookingResult: null,
      preselectedApplied: false,
      pretimeApplied: false,
    };

    function updateSummaryAndStepper() {
      document.querySelectorAll('[data-step-ind]').forEach(function (el) {
        var n = parseInt(el.getAttribute('data-step-ind') || '1', 10);
        el.classList.toggle('is-active', state.step === n);
        el.classList.toggle('is-done', state.step > n);
      });

      var sumBranch = document.getElementById('wiz-sum-branch');
      var sumDoc = document.getElementById('wiz-sum-doctor');
      var sumDocMeta = document.getElementById('wiz-sum-doctor-meta');
      var sumDt = document.getElementById('wiz-sum-datetime');
      var sumFee = document.getElementById('wiz-sum-fee');

      if (sumBranch) {
        sumBranch.textContent =
          state.wizBranch === 'basaveshwaranagar'
            ? 'GM Hospitals — Basaveshwaranagar'
            : 'GM Hospitals — Nagarabhavi';
      }
      if (sumDoc) {
        sumDoc.textContent = state.selectedDoctor ? state.selectedDoctor.full_name : (GM.t('wiz_select_specialist') || 'Select a specialist');
      }
      if (sumDocMeta) {
        if (state.selectedDoctor) {
          sumDocMeta.style.display = 'block';
          sumDocMeta.textContent = state.selectedDoctor.specialization + ' · ' + state.selectedDoctor.room_number;
        } else {
          sumDocMeta.style.display = 'none';
        }
      }
      if (sumDt) {
        sumDt.textContent = state.selectedTime
          ? state.date + ' · ' + (state.selectedTimeLabel || state.selectedTime)
          : state.date + ' · Pick a slot';
      }
      if (sumFee) {
        sumFee.textContent = state.selectedDoctor
          ? '₹' + Math.round(Number(state.selectedDoctor.consultation_fee || 500))
          : '—';
      }
    }

    function loadDoctorsForBranch() {
      state.loadingDocs = true;
      render();
      GM.apiFetch('doctors?branch=' + encodeURIComponent(state.wizBranch), { branch: state.wizBranch })
        .then(function (res) {
          if (!res || !res.success) return;
          state.doctors = res.data || [];
          if (init.doctor_id && !state.preselectedApplied) {
            state.preselectedApplied = true;
            var preDoc = state.doctors.find(function (d) {
              return String(d.doctor_id).toLowerCase() === String(init.doctor_id).toLowerCase();
            });
            if (preDoc) {
              state.selectedDoctor = preDoc;
              state.step = 2;
              loadSlots();
              return;
            }
          }
        })
        .finally(function () {
          state.loadingDocs = false;
          render();
        });
    }

    function loadSlots() {
      if (!state.selectedDoctor) return;
      state.loadingSlots = true;
      state.selectedTime = '';
      state.selectedTimeLabel = '';
      render();
      GM.apiFetch(
        'slots?doctor_id=' + encodeURIComponent(state.selectedDoctor.doctor_id) +
        '&date=' + encodeURIComponent(state.date) +
        '&branch=' + encodeURIComponent(state.wizBranch),
        { branch: state.wizBranch }
      )
        .then(function (res) {
          if (!res || !res.success) return;
          state.slotsData = res.data;
          if (init.time && !state.pretimeApplied && res.data && res.data.slots) {
            state.pretimeApplied = true;
            var preSlot = res.data.slots.find(function (s) {
              return s.available && String(s.time_24).indexOf(init.time) === 0;
            });
            if (preSlot) {
              state.selectedTime = preSlot.time_24;
              state.selectedTimeLabel = preSlot.time_label;
            }
          }
        })
        .finally(function () {
          state.loadingSlots = false;
          render();
        });
    }

    function downloadIcs() {
      var br = state.bookingResult;
      if (!br) return;
      var dtStart = String(br.appointment_date).replace(/-/g, '') + 'T' + String(br.appointment_time).replace(/:/g, '');
      var ics = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//GM Hospitals//GM_HMS//EN',
        'BEGIN:VEVENT',
        'UID:' + br.appointment_id + '@gmhospitals.com',
        'DTSTART:' + dtStart,
        'SUMMARY:OPD Consultation with ' + br.doctor_name + ' (' + br.appointment_id + ')',
        'LOCATION:' + br.branch_name + ', ' + br.branch_address,
        'DESCRIPTION:Token #' + br.token_number + ' | Patient ID: ' + br.patient_id,
        'END:VEVENT',
        'END:VCALENDAR',
      ].join('\r\n');
      var blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
      var a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = br.appointment_id + '.ics';
      a.click();
    }

    function buildQrSvg(booking) {
      var seedStr = String(booking.appointment_id) + String(booking.patient_id);
      var rects = [];
      for (var r = 0; r < 7; r++) {
        for (var c = 0; c < 7; c++) {
          var code = seedStr.charCodeAt((r * 7 + c) % seedStr.length);
          if ((code + r + c) % 2 === 0 || r === 0 || r === 6 || c === 0 || c === 6) {
            rects.push(
              '<rect x="' + (c * 10 + 5) + '" y="' + (r * 10 + 5) + '" width="8" height="8" rx="1.5" fill="#1ba6b1" />'
            );
          }
        }
      }
      return (
        '<svg width="96" height="96" viewBox="0 0 80 80" style="border:1px solid var(--emerald-22);border-radius:12px;background:#ffffff;" aria-label="Appointment Verification Matrix">' +
        rects.join('') +
        '</svg>'
      );
    }

    function renderStep1() {
      var filtered = state.doctors.filter(function (d) {
        return !state.specialty || d.specialty_slug === state.specialty;
      });

      var specOpts = specialties.map(function (sp) {
        return '<option value="' + GM.escapeHtml(sp.slug) + '"' + (state.specialty === sp.slug ? ' selected' : '') + '>' + GM.escapeHtml(sp.name) + '</option>';
      }).join('');

      var docsBody = '';
      if (state.loadingDocs) {
        docsBody = '<div class="grid-2" style="gap:1rem;"><div class="gm-skeleton" style="height:150px;"></div><div class="gm-skeleton" style="height:150px;"></div></div>';
      } else if (filtered.length === 0) {
        docsBody = '<div class="gm-card"><p>No specialists matched this department filter. Clear the filter to view all consultants.</p></div>';
      } else {
        docsBody = '<div class="grid-2" style="gap:1rem;">' + filtered.map(function (d) {
          var isSelected = state.selectedDoctor && state.selectedDoctor.doctor_id === d.doctor_id;
          var isAvail = String(d.availability || '').toLowerCase() === 'available';
          var selStyle = isSelected ? 'border-color:var(--c-emerald);background-color:var(--emerald-10);' : '';
          return (
            '<div class="gm-card gm-card-interactive" style="padding:1.25rem;gap:0.65rem;' + selStyle + '">' +
            '<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">' +
            '<span class="gm-badge ' + (isAvail ? 'gm-badge-solid' : 'gm-badge-tonal') + '">' + GM.escapeHtml(d.availability) + '</span>' +
            '<strong class="tabular-nums" style="color:var(--c-black);">₹' + Math.round(Number(d.consultation_fee || 500)) + '</strong>' +
            '</div>' +
            '<div class="heading-md">' + GM.escapeHtml(d.full_name) + '</div>' +
            '<div class="muted-text" style="font-size:0.82rem;">' + GM.escapeHtml(d.specialization) + ' · ' + GM.escapeHtml(d.qualification) + '</div>' +
            '<div class="muted-text tabular-nums" style="font-size:0.8rem;">OPD: ' + GM.escapeHtml(d.available_days) + ' (' + GM.escapeHtml(d.timings_display) + ')</div>' +
            '<button type="button" class="btn ' + (isSelected ? 'btn-primary' : 'btn-outline') + ' btn-sm" style="margin-top:auto;" data-select-doctor="' + GM.escapeHtml(d.doctor_id) + '">' +
            '<span>' + GM.escapeHtml(GM.t('wiz_select_slots') || 'Select & View Slots') + '</span>' +
            '</button>' +
            '</div>'
          );
        }).join('') + '</div>';
      }

      stage.innerHTML =
        '<div>' +
        '<h2 class="display-md" style="margin-bottom:1.15rem;">' + GM.escapeHtml(GM.t('wiz_step1_heading') || '1. Choose Campus & Specialist') + '</h2>' +
        '<div class="grid-2" style="margin-bottom:1.25rem;">' +
        '<div class="gm-field"><label class="gm-label" for="wiz-branch">' + GM.escapeHtml(GM.t('wiz_hospital_campus') || 'Hospital Campus') + '</label>' +
        '<select id="wiz-branch" class="gm-select">' +
        '<option value="nagarabhavi"' + (state.wizBranch === 'nagarabhavi' ? ' selected' : '') + '>GM Hospitals — Nagarabhavi (Main)</option>' +
        '<option value="basaveshwaranagar"' + (state.wizBranch === 'basaveshwaranagar' ? ' selected' : '') + '>GM Hospitals — Basaveshwaranagar</option>' +
        '</select></div>' +
        '<div class="gm-field"><label class="gm-label" for="wiz-specialty">' + GM.escapeHtml(GM.t('wiz_filter_dept') || 'Filter by Department') + '</label>' +
        '<select id="wiz-specialty" class="gm-select"><option value="">All Specialties</option>' + specOpts + '</select></div>' +
        '</div>' +
        docsBody +
        '</div>';

      var branchSel = document.getElementById('wiz-branch');
      var specSel = document.getElementById('wiz-specialty');
      if (branchSel) {
        branchSel.addEventListener('change', function () {
          state.wizBranch = branchSel.value;
          state.selectedDoctor = null;
          loadDoctorsForBranch();
        });
      }
      if (specSel) {
        specSel.addEventListener('change', function () {
          state.specialty = specSel.value;
          render();
        });
      }
      stage.querySelectorAll('[data-select-doctor]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var id = btn.getAttribute('data-select-doctor');
          var found = state.doctors.find(function (d) { return d.doctor_id === id; });
          if (found) {
            state.selectedDoctor = found;
            state.step = 2;
            loadSlots();
          }
        });
      });
    }

    function renderStep2() {
      var slotsHtml = '';
      if (state.loadingSlots) {
        slotsHtml = '<div class="gm-skeleton" style="height:120px;"></div>';
      } else if (!state.slotsData || !state.slotsData.available_on_day) {
        slotsHtml =
          '<div class="gm-card" style="border-style:dashed;">' +
          '<p class="heading-sm">Schedule Notice</p>' +
          '<p class="muted-text" style="margin-top:0.35rem;">' +
          GM.escapeHtml((state.slotsData && state.slotsData.reason) || 'No OPD slots scheduled on this date.') +
          '</p></div>';
      } else {
        var btns = (state.slotsData.slots || []).map(function (s) {
          var cls = 'slot-btn' + (state.selectedTime === s.time_24 ? ' is-selected' : '');
          return (
            '<button type="button" class="' + cls + '" ' +
            (s.available ? '' : 'disabled ') +
            'data-slot-time="' + GM.escapeHtml(s.time_24) + '" data-slot-label="' + GM.escapeHtml(s.time_label) + '">' +
            GM.escapeHtml(s.time_label) +
            '</button>'
          );
        }).join('');
        slotsHtml =
          '<div class="gm-label" style="margin-bottom:0.65rem;">Available Slots on ' + GM.escapeHtml(state.slotsData.day_name) + '</div>' +
          '<div class="slot-grid tabular-nums">' + btns + '</div>';
      }

      stage.innerHTML =
        '<div>' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem;">' +
        '<h2 class="display-md">' + GM.escapeHtml(GM.t('wiz_step2_heading') || '2. Select Date & Time Slot') + '</h2>' +
        '<button type="button" class="btn btn-outline btn-sm" id="wiz-back-1">' + GM.escapeHtml(GM.t('wiz_change_doctor') || '← Change Doctor') + '</button>' +
        '</div>' +
        '<div class="gm-field" style="max-width:280px;margin-bottom:1.35rem;">' +
        '<label class="gm-label" for="wiz-date">' + GM.escapeHtml(GM.t('wiz_appt_date') || 'Appointment Date') + '</label>' +
        '<input type="date" id="wiz-date" class="gm-input tabular-nums" min="' + GM.escapeHtml(today) + '" value="' + GM.escapeHtml(state.date) + '" />' +
        '</div>' +
        slotsHtml +
        '<div class="wiz-submit-row">' +
        '<button type="button" class="btn btn-primary" id="wiz-next-3"' + (state.selectedTime ? '' : ' disabled') + '>' +
        '<span>' + GM.escapeHtml(GM.t('wiz_continue_details') || 'Continue to Patient Details') + '</span>' + icons.render('arrow-right', 16, 'icon-arrow') +
        '</button>' +
        '</div>' +
        '</div>';

      var backBtn = document.getElementById('wiz-back-1');
      if (backBtn) backBtn.addEventListener('click', function () { state.step = 1; render(); });

      var dateInput = document.getElementById('wiz-date');
      if (dateInput) {
        dateInput.addEventListener('change', function () {
          state.date = dateInput.value;
          loadSlots();
        });
      }

      stage.querySelectorAll('[data-slot-time]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          state.selectedTime = btn.getAttribute('data-slot-time') || '';
          state.selectedTimeLabel = btn.getAttribute('data-slot-label') || '';
          render();
        });
      });

      var nextBtn = document.getElementById('wiz-next-3');
      if (nextBtn) {
        nextBtn.addEventListener('click', function () {
          if (state.selectedTime) {
            state.step = 3;
            render();
          }
        });
      }
    }

    function renderStep3() {
      var familyHtml = '';
      if (state.familyMatches) {
        if (state.familyMatches.found && state.familyMatches.members && state.familyMatches.members.length > 0) {
          var chips = state.familyMatches.members.map(function (m) {
            var active = state.patientId === m.patient_id;
            return '<button type="button" class="gm-chip ' + (active ? 'is-active' : '') + '" data-family-pid="' + GM.escapeHtml(m.patient_id) + '">' +
              GM.escapeHtml(m.full_name) + ' (' + GM.escapeHtml(m.patient_id) + ')</button>';
          }).join('');
          familyHtml =
            '<div style="margin-top:0.75rem;">' +
            '<div style="font-size:0.8rem;font-weight:700;margin-bottom:0.45rem;">Select a registered family member (or fill new details below):</div>' +
            '<div style="display:flex;flex-wrap:wrap;gap:0.5rem;">' + chips + '</div>' +
            '</div>';
        } else {
          familyHtml =
            '<div style="margin-top:0.75rem;"><div class="muted-text" style="font-size:0.82rem;">' +
            'New mobile number — a fresh GM_HMS Patient ID (PID) will be created automatically.' +
            '</div></div>';
        }
      }

      stage.innerHTML =
        '<div>' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem;">' +
        '<h2 class="display-md">3. Patient Identification</h2>' +
        '<button type="button" class="btn btn-outline btn-sm" id="wiz-back-2">← Change Slot</button>' +
        '</div>' +
        '<div class="gm-card" style="background-color:var(--emerald-06);padding:1.15rem;margin-bottom:1.35rem;">' +
        '<div class="gm-label" style="margin-bottom:0.4rem;">Visited GM Hospitals before? Enter mobile to load family PIDs from MySQL</div>' +
        '<div class="wiz-phone-lookup-row">' +
        '<input type="tel" id="wiz-lookup-phone" class="gm-input tabular-nums" maxlength="10" placeholder="10-digit mobile number" value="' + GM.escapeHtml(state.lookupPhone) + '" />' +
        '<button type="button" class="btn btn-outline btn-sm" id="wiz-lookup-btn">Find Registered Profiles</button>' +
        '</div>' +
        familyHtml +
        '</div>' +
        '<form id="wiz-patient-form" style="display:flex;flex-direction:column;gap:1rem;">' +
        '<div class="grid-2">' +
        '<div class="gm-field"><label class="gm-label" for="wiz-fname">Patient First Name *</label>' +
        '<input type="text" id="wiz-fname" class="gm-input" required placeholder="e.g. Ramesh" value="' + GM.escapeHtml(state.firstName) + '" /></div>' +
        '<div class="gm-field"><label class="gm-label" for="wiz-lname">Last Name</label>' +
        '<input type="text" id="wiz-lname" class="gm-input" placeholder="e.g. Kumar" value="' + GM.escapeHtml(state.lastName) + '" /></div>' +
        '</div>' +
        '<div class="grid-3">' +
        '<div class="gm-field"><label class="gm-label" for="wiz-phone">Mobile Number *</label>' +
        '<input type="tel" id="wiz-phone" class="gm-input tabular-nums" maxlength="10" required placeholder="9876543210" value="' + GM.escapeHtml(state.phone) + '" /></div>' +
        '<div class="gm-field"><label class="gm-label" for="wiz-age">Age (Years) *</label>' +
        '<input type="number" id="wiz-age" class="gm-input tabular-nums" min="0" max="120" required value="' + GM.escapeHtml(state.age) + '" /></div>' +
        '<div class="gm-field"><label class="gm-label" for="wiz-sex">Gender *</label>' +
        '<select id="wiz-sex" class="gm-select">' +
        '<option value="Male"' + (state.sex === 'Male' ? ' selected' : '') + '>Male</option>' +
        '<option value="Female"' + (state.sex === 'Female' ? ' selected' : '') + '>Female</option>' +
        '<option value="Other"' + (state.sex === 'Other' ? ' selected' : '') + '>Other</option>' +
        '</select></div>' +
        '</div>' +
        '<div class="grid-2">' +
        '<div class="gm-field"><label class="gm-label" for="wiz-email">Email (for appointment slip)</label>' +
        '<input type="email" id="wiz-email" class="gm-input" placeholder="optional@email.com" value="' + GM.escapeHtml(state.email) + '" /></div>' +
        '<div class="gm-field"><label class="gm-label" for="wiz-reason">Symptoms / Visit Reason</label>' +
        '<input type="text" id="wiz-reason" class="gm-input" placeholder="e.g. General checkup, Knee pain…" value="' + GM.escapeHtml(state.reason) + '" /></div>' +
        '</div>' +
        '<div class="wiz-submit-row">' +
        '<button type="submit" class="btn btn-primary btn-lg" id="wiz-confirm-btn"' + (state.submitting ? ' disabled' : '') + '>' +
        icons.render('check-circle-2', 18) +
        '<span>' + (state.submitting ? 'Generating GM_HMS Appointment Token…' : 'Confirm Appointment & Generate Token') + '</span>' +
        '</button>' +
        '</div>' +
        '</form>' +
        '</div>';

      var backBtn = document.getElementById('wiz-back-2');
      if (backBtn) backBtn.addEventListener('click', function () { state.step = 2; render(); });

      var lookupInput = document.getElementById('wiz-lookup-phone');
      var lookupBtn = document.getElementById('wiz-lookup-btn');
      var fnameInput = document.getElementById('wiz-fname');
      var lnameInput = document.getElementById('wiz-lname');
      var phoneInput = document.getElementById('wiz-phone');
      var ageInput = document.getElementById('wiz-age');
      var sexInput = document.getElementById('wiz-sex');
      var emailInput = document.getElementById('wiz-email');
      var reasonInput = document.getElementById('wiz-reason');

      if (lookupInput) lookupInput.addEventListener('input', function () { state.lookupPhone = lookupInput.value; });
      if (fnameInput) fnameInput.addEventListener('input', function () { state.firstName = fnameInput.value; });
      if (lnameInput) lnameInput.addEventListener('input', function () { state.lastName = lnameInput.value; });
      if (phoneInput) phoneInput.addEventListener('input', function () { state.phone = phoneInput.value; });
      if (ageInput) ageInput.addEventListener('input', function () { state.age = ageInput.value; });
      if (sexInput) sexInput.addEventListener('change', function () { state.sex = sexInput.value; });
      if (emailInput) emailInput.addEventListener('input', function () { state.email = emailInput.value; });
      if (reasonInput) reasonInput.addEventListener('input', function () { state.reason = reasonInput.value; });

      if (lookupBtn) {
        lookupBtn.addEventListener('click', function () {
          var clean = String(state.lookupPhone || '').replace(/\D/g, '');
          if (clean.length !== 10) {
            GM.addToast('Enter a valid 10-digit mobile number to look up existing records.');
            return;
          }
          state.phone = clean;
          GM.apiFetch('patients/lookup-phone', {
            method: 'POST',
            body: { phone: clean, branch: state.wizBranch },
            branch: state.wizBranch,
          }).then(function (res) {
            state.familyMatches = res;
            render();
          });
        });
      }

      stage.querySelectorAll('[data-family-pid]').forEach(function (chip) {
        chip.addEventListener('click', function () {
          var pid = chip.getAttribute('data-family-pid');
          var member = state.familyMatches && state.familyMatches.members
            ? state.familyMatches.members.find(function (m) { return m.patient_id === pid; })
            : null;
          if (!member) return;
          var parts = String(member.full_name || '').split(' ');
          state.patientId = member.patient_id;
          state.firstName = parts[0] || '';
          state.lastName = parts.slice(1).join(' ');
          if (member.age) state.age = String(member.age);
          if (member.sex) state.sex = member.sex;
          render();
        });
      });

      var form = document.getElementById('wiz-patient-form');
      if (form) {
        form.addEventListener('submit', function (ev) {
          ev.preventDefault();
          if (!state.selectedDoctor || !state.selectedTime || state.submitting) return;
          state.submitting = true;
          render();

          GM.apiFetch('appointments/book', {
            method: 'POST',
            branch: state.wizBranch,
            body: {
              branch: state.wizBranch,
              doctor_id: state.selectedDoctor.doctor_id,
              appointment_date: state.date,
              appointment_time: state.selectedTime,
              patient_id: state.patientId.trim(),
              first_name: state.firstName.trim(),
              last_name: state.lastName.trim(),
              phone: state.phone.trim(),
              age: parseInt(state.age || '30', 10),
              sex: state.sex,
              email: state.email.trim(),
              reason: state.reason.trim() || 'OPD Consultation',
            },
          })
            .then(function (res) {
              if (!res || !res.success) {
                GM.addToast((res && res.error) || 'Could not complete booking.');
                return;
              }
              state.bookingResult = res.booking;
              state.step = 4;
              GM.addToast('Appointment ' + res.booking.appointment_id + ' confirmed! Token #' + res.booking.token_number);
            })
            .catch(function () {
              GM.addToast('Network error while booking. Please try again.');
            })
            .finally(function () {
              state.submitting = false;
              render();
            });
        });
      }
    }

    function renderStep4() {
      var br = state.bookingResult;
      if (!br) return;
      stage.innerHTML =
        '<div class="token-pass">' +
        '<div class="token-pass-head">' +
        '<div>' +
        '<span class="gm-badge gm-badge-solid">✓ Confirmed OPD Appointment Pass</span>' +
        '<h2 class="display-md" style="margin-top:0.65rem;">' + GM.escapeHtml(br.branch_name) + '</h2>' +
        '<p class="muted-text" style="font-size:0.84rem;">' + GM.escapeHtml(br.branch_address) + '</p>' +
        '</div>' +
        '<div class="token-pass-score tabular-nums">' +
        '<div class="muted-text" style="font-size:0.74rem;text-transform:uppercase;">OPD Queue Token</div>' +
        '<div class="serif-display" style="font-size:3.25rem;line-height:1;color:var(--c-black);">#' + GM.escapeHtml(br.token_number) + '</div>' +
        '</div>' +
        '</div>' +
        '<div class="grid-2" style="margin-top:1.35rem;align-items:center;">' +
        '<div class="doctor-meta-list tabular-nums" style="border-top:none;padding-top:0;">' +
        '<div class="doctor-meta-row"><span>Appointment ID</span><strong style="color:var(--c-black);">' + GM.escapeHtml(br.appointment_id) + '</strong></div>' +
        '<div class="doctor-meta-row"><span>Patient ID (PID)</span><strong style="color:var(--c-black);">' + GM.escapeHtml(br.patient_id) + '</strong></div>' +
        '<div class="doctor-meta-row"><span>Patient Name</span><strong>' + GM.escapeHtml(br.patient_name) + '</strong></div>' +
        '<div class="doctor-meta-row"><span>Specialist</span><strong>' + GM.escapeHtml(br.doctor_name) + ' (' + GM.escapeHtml(br.specialization) + ')</strong></div>' +
        '<div class="doctor-meta-row"><span>Date &amp; Time</span><strong>' + GM.escapeHtml(br.date_formatted) + ' · ' + GM.escapeHtml(br.time_formatted) + '</strong></div>' +
        '<div class="doctor-meta-row"><span>Chamber &amp; Fee</span><strong>' + GM.escapeHtml(br.room_number) + ' · ₹' + Math.round(Number(br.consultation_fee || 500)) + ' (Pay at Desk)</strong></div>' +
        '</div>' +
        '<div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;">' +
        buildQrSvg(br) +
        '<span class="muted-text tabular-nums" style="font-size:0.75rem;">Present at Reception / OPD Vitals</span>' +
        '</div>' +
        '</div>' +
        '<div class="no-print" style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.65rem;padding-top:1.25rem;border-top:1px solid var(--emerald-15);">' +
        '<button type="button" class="btn btn-primary btn-sm" id="wiz-print-btn">' + icons.render('printer', 15) + '<span>Print / Save PDF Pass</span></button>' +
        '<button type="button" class="btn btn-outline btn-sm" id="wiz-ics-btn">' + icons.render('calendar', 15) + '<span>Add to Calendar (.ics)</span></button>' +
        '<a href="' + GM.escapeHtml(GM.url('/patient-resources')) + '#live-token" class="btn btn-outline btn-sm"><span>Track Live OPD Token</span></a>' +
        '</div>' +
        '</div>';

      var printBtn = document.getElementById('wiz-print-btn');
      var icsBtn = document.getElementById('wiz-ics-btn');
      if (printBtn) printBtn.addEventListener('click', function () { window.print(); });
      if (icsBtn) icsBtn.addEventListener('click', downloadIcs);
    }

    function render() {
      updateSummaryAndStepper();
      if (state.step === 1) renderStep1();
      else if (state.step === 2) renderStep2();
      else if (state.step === 3) renderStep3();
      else if (state.step === 4) renderStep4();
    }

    document.addEventListener('gm:lang-changed', function () {
      updateSummaryAndStepper();
      if (state.step === 1 || state.step === 2) {
        render();
      }
    });

    loadDoctorsForBranch();
  });
})();

