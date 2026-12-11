/* SAJMedia Site */
(function () {
  'use strict';
  var d = document, w = window, root = d.documentElement;
  var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function qa(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
  function ready(fn) { if (d.readyState !== 'loading') fn(); else d.addEventListener('DOMContentLoaded', fn); }

  ready(function () {
    /* Header shadow, progress bar, mobile action bar */
    var hdr = d.querySelector('.hdr'), bar = d.querySelector('.progress'), mbar = d.querySelector('.mbar');
    var ticking = false;
    function onScroll() {
      ticking = false;
      var y = w.pageYOffset || root.scrollTop, max = root.scrollHeight - root.clientHeight;
      if (bar) bar.style.setProperty('--p', max > 0 ? (y / max).toFixed(4) : 0);
      if (hdr) hdr.classList.toggle('is-scrolled', y > 24);
      if (mbar) mbar.classList.toggle('is-on', y > 420);
    }
    w.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
    onScroll();

    /* Mobile drawer */
    var burger = d.querySelector('.burger'), drawer = d.querySelector('.drawer');
    function setOpen(open) {
      if (!hdr || !drawer) return;
      root.style.setProperty('--saj-nav-h', hdr.getBoundingClientRect().bottom + 'px');
      hdr.classList.toggle('is-open', open);
      drawer.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      d.body.classList.toggle('saj-lock', open);
    }
    if (burger) {
      burger.addEventListener('click', function () { setOpen(!hdr.classList.contains('is-open')); });
      d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && hdr.classList.contains('is-open')) setOpen(false); });
      qa('.drawer a').forEach(function (a) {
        a.addEventListener('click', function () { var h = a.getAttribute('href') || ''; if (h !== '#' && h.indexOf('#') !== -1) setOpen(false); });
      });
    }

    /* Submenus: tap the arrow (drawer and touch screens) */
    qa('.sub-toggle').forEach(function (b) {
      b.addEventListener('click', function (e) {
        e.preventDefault();
        var li = b.parentNode, open = !li.classList.contains('is-open');
        qa('.is-open', li.parentNode).forEach(function (x) { if (x !== li && x.tagName === 'LI') x.classList.remove('is-open'); });
        li.classList.toggle('is-open', open);
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
    qa('.drawer .menu-item-has-children > a[href="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); var t = a.parentNode.querySelector('.sub-toggle'); if (t) t.click(); });
    });

    /* FAQ */
    qa('.qa__q').forEach(function (b) {
      b.addEventListener('click', function () {
        var item = b.parentNode, open = !item.classList.contains('is-open');
        item.classList.toggle('is-open', open);
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });

    /* Scroll reveals */
    var els = qa('.rv');
    if (!('IntersectionObserver' in w) || reduce) {
      els.forEach(function (el) { el.classList.add('in'); });
    } else {
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      els.forEach(function (el) { io.observe(el); });
      /* Safety net: anything still hidden after 4 seconds is shown. */
      setTimeout(function () { els.forEach(function (el) { if (el.getBoundingClientRect().top < w.innerHeight) el.classList.add('in'); }); }, 4000);
    }
  });
})();
