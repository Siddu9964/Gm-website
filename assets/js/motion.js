(function () {
  'use strict';

  function initScrollProgress() {
    var bar = document.getElementById('gm-scroll-progress-bar');
    if (!bar) return;
    var rafId = null;

    var update = function () {
      var docEl = document.documentElement;
      var max = docEl.scrollHeight - docEl.clientHeight;
      var pct = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
      bar.style.transform = 'scaleX(' + pct + ')';
      rafId = null;
    };

    var onScroll = function () {
      if (rafId === null) {
        rafId = window.requestAnimationFrame(update);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();
  }

  function initFloatingQuickBar() {
    var quickbar = document.getElementById('gm-floating-quickbar');
    var topBtn = document.getElementById('gm-scroll-top-btn');
    if (!quickbar) return;

    var onScroll = function () {
      if (window.scrollY > 460) {
        quickbar.classList.add('is-visible');
      } else {
        quickbar.classList.remove('is-visible');
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (topBtn) {
      topBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  function initReveals(root) {
    var scope = root || document;
    var nodes = scope.querySelectorAll('.gm-reveal:not(.is-visible)');
    if (!nodes.length) return;

    var reduced =
      !('IntersectionObserver' in window) ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduced) {
      nodes.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    nodes.forEach(function (el) {
      observer.observe(el);
    });
  }

  function initCounters(root) {
    var scope = root || document;
    var nodes = scope.querySelectorAll('[data-counter]:not([data-counter-done])');
    if (!nodes.length) return;

    var reduced =
      !('IntersectionObserver' in window) ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduced) {
      nodes.forEach(function (el) {
        var target = parseFloat(String(el.getAttribute('data-counter') || '0').replace(/[^0-9.]/g, '')) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        el.textContent = target + suffix;
        el.setAttribute('data-counter-done', '1');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          if (el.getAttribute('data-counter-done')) return;
          el.setAttribute('data-counter-done', '1');
          observer.unobserve(el);

          var target = parseFloat(String(el.getAttribute('data-counter') || '0').replace(/[^0-9.]/g, '')) || 0;
          var suffix = el.getAttribute('data-suffix') || '';
          var duration = 1400;
          var startTime = performance.now();

          el.textContent = '0' + suffix;
          var tick = function (now) {
            var elapsed = now - startTime;
            var progress = Math.min(1, elapsed / duration);
            var eased = 1 - Math.pow(1 - progress, 4);
            var val = Math.round(eased * target);
            el.textContent = val + suffix;
            if (progress < 1) {
              window.requestAnimationFrame(tick);
            } else {
              el.textContent = target + suffix;
            }
          };
          window.requestAnimationFrame(tick);
        });
      },
      { threshold: 0.25 }
    );

    nodes.forEach(function (el) {
      observer.observe(el);
    });
  }

  function initSpotlightDelegation() {
    document.addEventListener('mousemove', function (ev) {
      var card = ev.target && ev.target.closest ? ev.target.closest('.gm-spotlight-card') : null;
      if (!card) return;
      var rect = card.getBoundingClientRect();
      card.style.setProperty('--spot-x', ev.clientX - rect.left + 'px');
      card.style.setProperty('--spot-y', ev.clientY - rect.top + 'px');
    });
  }

  window.GmMotion = {
    refresh: function (root) {
      initReveals(root);
      initCounters(root);
    },
  };

  document.addEventListener('DOMContentLoaded', function () {
    initScrollProgress();
    initFloatingQuickBar();
    initSpotlightDelegation();
    window.GmMotion.refresh(document);
  });
})();

