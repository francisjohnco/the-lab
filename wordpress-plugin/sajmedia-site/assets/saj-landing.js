/* SAJMedia landing pages: counters, bars and score rings that run when they scroll into view. */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function fmt(n, f) { return f ? n.toLocaleString('en-US') : String(n); }
  function count(el) {
    var t = +el.getAttribute('data-rr-count'), f = el.hasAttribute('data-rr-fmt');
    if (reduce) { el.textContent = fmt(t, f); return; }
    var s = null;
    function step(ts) { if (!s) s = ts; var p = Math.min(1, (ts - s) / 1600); el.textContent = fmt(Math.round(t * (1 - Math.pow(1 - p, 3))), f); if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  }
  function fire(root) {
    if (root.getAttribute('data-rr-done')) return;
    root.setAttribute('data-rr-done', '1');
    [].forEach.call(root.querySelectorAll('[data-rr-count]'), count);
    [].forEach.call(root.querySelectorAll('[data-rr-w]'), function (b) { b.style.width = b.getAttribute('data-rr-w') + '%'; });
    [].forEach.call(root.querySelectorAll('.rr-val'), function (c) { c.style.strokeDashoffset = 440 - 440 * c.getAttribute('data-rr-to') / 100; });
    [].forEach.call(root.querySelectorAll('.rr-mv'), function (c) { c.style.strokeDashoffset = 151 - 151 * c.getAttribute('data-rr-to') / 100; });
  }
  function init() {
    var els = document.querySelectorAll('[data-rr-fire]');
    if (!('IntersectionObserver' in window)) { [].forEach.call(els, fire); return; }
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { fire(e.target); io.unobserve(e.target); } }); }, { threshold: 0.2 });
    [].forEach.call(els, function (e) { io.observe(e); });
    setTimeout(function () { [].forEach.call(els, function (e) { if (e.getBoundingClientRect().top < window.innerHeight) fire(e); }); }, 3000);
  }
  if (document.readyState !== 'loading') init(); else document.addEventListener('DOMContentLoaded', init);
})();
