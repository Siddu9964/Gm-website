(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var GM = window.GM;
    var icons = window.GmIcons;
    if (!GM) return;

    var form = document.getElementById('contact-inquiry-form');
    var nameInput = document.getElementById('inq-name');
    var phoneInput = document.getElementById('inq-phone');
    var emailInput = document.getElementById('inq-email');
    var branchSelect = document.getElementById('inq-branch');
    var topicSelect = document.getElementById('inq-topic');
    var msgInput = document.getElementById('inq-msg');
    var submitBtn = document.getElementById('inq-submit-btn');

    document.addEventListener('gm:branch-changed', function (ev) {
      if (branchSelect && ev.detail && ev.detail.branch) {
        branchSelect.value = ev.detail.branch;
      }
    });

    if (!form) return;

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = icons.render('send', 18) + '<span>Submitting Inquiry…</span>';
      }

      var payload = {
        name: nameInput ? nameInput.value : '',
        phone: phoneInput ? phoneInput.value : '',
        email: emailInput ? emailInput.value : '',
        branch: branchSelect ? branchSelect.value : GM.branch,
        topic: topicSelect ? topicSelect.value : 'OPD Consultation Callback',
        message: msgInput ? msgInput.value : '',
      };

      GM.apiFetch('inquiries', {
        method: 'POST',
        body: payload,
        branch: payload.branch,
      })
        .then(function (res) {
          if (res && res.success) {
            GM.addToast(res.message + ' (Ref: ' + res.reference_id + ')');
            if (nameInput) nameInput.value = '';
            if (phoneInput) phoneInput.value = '';
            if (emailInput) emailInput.value = '';
            if (msgInput) msgInput.value = '';
          } else {
            GM.addToast((res && res.error) || 'Please check the form fields and try again.');
          }
        })
        .catch(function () {
          GM.addToast('Unable to submit inquiry right now. Please call our 24*7 helpline.');
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = icons.render('send', 18) + '<span>Submit Message</span>';
          }
        });
    });
  });
})();

