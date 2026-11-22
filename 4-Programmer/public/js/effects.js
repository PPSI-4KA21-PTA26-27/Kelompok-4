/* effects.js — scroll reveal, progress bar, header, back-to-top, parallax, ripple, drag carousel, FAQ halus. */
(function () {
  var d = document, root = d.documentElement;
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $$ = function (s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); };

  /* 1) Reveal saat scroll */
  var groups = [
    ['.hero .chip,.hero h1,.hero p,.hero .row,.hero small,.prinsip > div', '', .08],
    ['.sec .top', '', 0], ['.grid3 > .kartu', '', .1], ['.langkah > div', '', .08], ['.sec .center', '', 0],
    ['.fitur > div', '', .1], ['.testi .roll img', 'z', .08], ['.faq > details', '', .08], ['.bantuan', '', 0],
    ['.page .crumb,.page h1,.page .lead', '', .06], ['.page .notice,.page .two > *,.page .dua > *,.page h2', '', .08],
    ['.profil .cerita', 'l', 0], ['.profil .vis', 'r', 0], ['.kontak2 .box', 'l', 0], ['.kontak2 .tips > *', '', .08],
    ['.detail .foto', 'l', 0], ['.detail > div:last-child', 'r', 0], ['.filter', '', 0], ['.ulasan-grid > .ulasan', '', .1], ['.frm .fhead,.frm .tahap,.frm .fcard', '', .06], ['.kwrap > *', '', .07], ['.ac > *:not(.flash)', '', .05]
  ];
  if (!reduce && 'IntersectionObserver' in window) {
    try {
      root.classList.add('js');
      var seen = new Set(), items = [];
      groups.forEach(function (g) {
        var n = new Map();
        $$(g[0]).forEach(function (el) {
          if (seen.has(el)) return; seen.add(el);
          var i = n.get(el.parentNode) || 0; n.set(el.parentNode, i + 1);
          el.classList.add('rv'); if (g[1]) el.classList.add(g[1]);
          el.style.setProperty('--d', Math.min(i * g[2], .6) + 's'); items.push(el);
        });
      });
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) {
          if (!e.isIntersecting) return;
          var el = e.target; io.unobserve(el); el.classList.add('in');
          setTimeout(function () { el.classList.remove('rv', 'in', 'l', 'r', 'z'); el.style.removeProperty('--d'); }, 1400);
        });
      }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
      items.forEach(function (el) { io.observe(el); });
    } catch (err) { $$('.rv').forEach(function (el) { el.classList.remove('rv'); }); }
  }

  /* 2) Progress bar, header, back-to-top, parallax hero */
  var bar = d.createElement('div'); bar.id = 'progress'; d.body.appendChild(bar);
  var up = d.createElement('button'); up.id = 'to-top'; up.type = 'button'; up.setAttribute('aria-label', 'Kembali ke atas');
  up.innerHTML = '<i class="bi bi-arrow-up"></i>'; d.body.appendChild(up);
  up.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
  var hdr = $$('.hdr')[0], hero = $$('.hero')[0], tick = false;
  function onScroll() {
    var y = window.pageYOffset, max = root.scrollHeight - window.innerHeight;
    bar.style.setProperty('--p', max > 0 ? Math.min(y / max, 1) : 0);
    if (hdr) hdr.classList.toggle('scrolled', y > 8);
    up.classList.toggle('show', y > 500);
    if (hero && !reduce) hero.style.setProperty('--py', Math.min(y * .15, 40) + 'px');
    tick = false;
  }
  window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* 3) Ripple pada tombol */
  d.addEventListener('pointerdown', function (e) {
    var b = e.target.closest && e.target.closest('.btn,.ab,.btn-admin');
    if (!b || b.disabled || b.getAttribute('aria-disabled') === 'true') return;
    var r = b.getBoundingClientRect(), s = Math.max(r.width, r.height), sp = d.createElement('span');
    sp.className = 'ripple';
    sp.style.cssText = 'width:' + s + 'px;height:' + s + 'px;left:' + (e.clientX - r.left - s / 2) + 'px;top:' + (e.clientY - r.top - s / 2) + 'px';
    b.appendChild(sp); setTimeout(function () { sp.remove(); }, 600);
  });

  /* 4) Carousel testimoni: tarik dengan mouse */
  var roll = d.getElementById('roll');
  if (roll) {
    var down = false, sx = 0, sl = 0; roll.style.cursor = 'grab';
    roll.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; sx = e.clientX; sl = roll.scrollLeft; roll.style.scrollSnapType = 'none'; roll.style.cursor = 'grabbing';
    });
    window.addEventListener('pointermove', function (e) { if (down) roll.scrollLeft = sl - (e.clientX - sx); });
    window.addEventListener('pointerup', function () { if (!down) return; down = false; roll.style.cursor = 'grab'; roll.style.scrollSnapType = ''; });
    roll.addEventListener('dragstart', function (e) { e.preventDefault(); });
  }

  /* 4b) Menu hamburger (mobile) */
  var burger = $$('.burger')[0];
  if (burger && hdr) {
    var setMenu = function (o) {
      hdr.classList.toggle('open', o); burger.setAttribute('aria-expanded', o ? 'true' : 'false');
      burger.setAttribute('aria-label', o ? 'Tutup menu' : 'Buka menu'); burger.firstElementChild.className = 'bi ' + (o ? 'bi-x-lg' : 'bi-list');
    };
    burger.addEventListener('click', function () { setMenu(!hdr.classList.contains('open')); });
    $$('.nav a', hdr).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 768) setMenu(false); });
  }

  /* 4c) FAQ di mobile: hanya pertanyaan pertama yang terbuka (sesuai Figma) */
  if (window.matchMedia && matchMedia('(max-width:768px)').matches) $$('.faq details').forEach(function (dt, i) { if (i > 0) dt.removeAttribute('open'); });

  /* 5) FAQ buka/tutup halus */
  if (!reduce) $$('.faq details').forEach(function (dt) {
    var s = dt.querySelector('summary'), p = dt.querySelector('p');
    if (!s || !p || !p.animate) return;
    s.addEventListener('click', function (e) {
      e.preventDefault();
      var open = dt.open, h;
      if (!open) dt.open = true;
      h = p.offsetHeight; p.style.overflow = 'hidden';
      var from = { height: '0px', opacity: 0, marginTop: '0px' }, to = { height: h + 'px', opacity: 1, marginTop: '12px' };
      var a = p.animate(open ? [to, from] : [from, to], { duration: 260, easing: 'ease', fill: 'forwards' });
      a.onfinish = function () { if (open) dt.open = false; a.cancel(); p.style.overflow = ''; };
    });
  });
})();
