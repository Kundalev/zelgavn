/* ============================================================
   Preloader — only on the winter main page
   ============================================================ */
(function () {
  'use strict';

  var root = document.querySelector('[data-preloader]');
  if (!root) return;

  var percentEl = root.querySelector('[data-pl-percent]');
  var html = document.documentElement;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finished = false;

  // Winter preloader: show only in the seasonal window (01.12 – 31.01).
  if (!html.classList.contains('winter')) {
    if (root.parentNode) root.parentNode.removeChild(root);
    return;
  }

  html.classList.add('pl-lock');

  function setProgress(value) {
    var p = Math.max(0, Math.min(100, value));
    root.style.setProperty('--pl-lit', p + '%');
    if (percentEl) percentEl.textContent = Math.round(p) + '%';
  }

  function finish() {
    if (finished) return;
    finished = true;
    root.classList.add('pl--hidden');
    html.classList.remove('pl-lock');
    window.setTimeout(function () {
      if (root.parentNode) root.parentNode.removeChild(root);
    }, 60);
    document.dispatchEvent(new CustomEvent('preloader:done'));
  }

  function reveal() {
    if (finished) return;
    setProgress(100);
    root.classList.add('pl--done');

    window.setTimeout(function () {
      root.classList.add('pl--reveal');
      // last column: delay .54s + animation .72s + small tail
      window.setTimeout(finish, reduceMotion ? 30 : 1320);
    }, reduceMotion ? 0 : 300);
  }

  if (reduceMotion) {
    setProgress(100);
    reveal();
    return;
  }

  var pageLoaded = document.readyState === 'complete';
  var introDone = false;
  var ticking = false;

  if (!pageLoaded) {
    window.addEventListener('load', function () {
      pageLoaded = true;
      if (introDone) finishToFull();
    }, { once: true });
  }

  // 0 → 90% while the page starts rendering
  var duration = 1700;
  var start = null;

  function easeInOutSine(t) {
    return 0.5 - 0.5 * Math.cos(Math.PI * t);
  }

  function tick(now) {
    if (start === null) start = now;
    var t = Math.min(1, (now - start) / duration);
    setProgress(easeInOutSine(t) * 90);
    if (t < 1) {
      window.requestAnimationFrame(tick);
    } else {
      introDone = true;
      if (pageLoaded) finishToFull();
    }
  }

  // 90 → 100% once the page has loaded
  function finishToFull() {
    if (ticking || finished) return;
    ticking = true;
    var from = 90;
    var to = 100;
    var fullDuration = 260;
    var fullStart = null;

    function fullTick(now) {
      if (fullStart === null) fullStart = now;
      var t = Math.min(1, (now - fullStart) / fullDuration);
      setProgress(from + (to - from) * t);
      if (t < 1) {
        window.requestAnimationFrame(fullTick);
      } else {
        reveal();
      }
    }
    window.requestAnimationFrame(fullTick);
  }

  window.requestAnimationFrame(function (now) {
    start = now;
    window.requestAnimationFrame(tick);
  });

  // Failsafe: never keep the page locked if something goes wrong
  window.setTimeout(function () {
    if (!finished) {
      introDone = true;
      pageLoaded = true;
      finishToFull();
    }
  }, 7000);
})();
