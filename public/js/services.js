(function () {
  'use strict';

  const html = document.documentElement;
  const body = document.body;
  const header = document.getElementById('header');

  /* ---------- 1. Language switch ---------- */
  function setLang(lang) {
    const isFa = lang === 'fa';
    html.lang = lang;
    html.dir = isFa ? 'rtl' : 'ltr';
    body.classList.toggle('lang-fa', isFa);

    document.querySelectorAll('[data-en]').forEach(function (el) {
      const val = el.getAttribute('data-' + lang);
      if (val !== null) el.textContent = val;
    });
    document.querySelectorAll('.lang-switch button').forEach(function (b) {
      b.classList.toggle('active', b.dataset.lang === lang);
    });
    try { localStorage.setItem('codib-lang', lang); } catch (e) {}
  }
  document.querySelectorAll('[data-lang]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.location.href = '/lang/' + btn.dataset.lang;
    });
  });
  setLang(window.CODIB_LOCALE || 'en');

  /* ---------- 2. Header scroll ---------- */
  function onScroll() { header.classList.toggle('is-scrolled', window.scrollY > 24); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- 3. Mobile menu ---------- */
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileMenu = document.getElementById('mobileMenu');
  menuToggle.addEventListener('click', function () {
    const open = mobileMenu.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(open));
    body.classList.toggle('menu-open', open);
    body.style.overflow = open ? 'hidden' : '';
  });
  mobileMenu.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', function () {
      mobileMenu.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
      body.classList.remove('menu-open');
      body.style.overflow = '';
    });
  });

  /* ---------- 4. Reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- 5. Scroll spy on service blocks ---------- */
  const blocks = Array.from(document.querySelectorAll('.svc-block'));
  const indexLinks = Array.from(document.querySelectorAll('.svc-index-link'));

  function setActive(id) {
    indexLinks.forEach(function (l) {
      l.classList.toggle('active', l.dataset.target === id);
    });
  }

  if ('IntersectionObserver' in window && blocks.length) {
    const spy = new IntersectionObserver(function (entries) {
      // Choose the block that is most visible
      let best = null;
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          if (!best || e.intersectionRatio > best.intersectionRatio) best = e;
        }
      });
      if (best) setActive(best.target.id);
    }, { threshold: [0.25, 0.5, 0.75], rootMargin: '-20% 0px -55% 0px' });
    blocks.forEach(function (b) { spy.observe(b); });
  }

  // Smooth scroll from index
  indexLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      const target = document.getElementById(link.dataset.target);
      if (!target) return;
      const top = target.getBoundingClientRect().top + window.scrollY - (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) + 20);
      window.scrollTo({ top: top, behavior: 'smooth' });
      setActive(link.dataset.target);
    });
  });

  // Smooth scroll from marker rows (hero)
  document.querySelectorAll('.svc-marker-row').forEach(function (a) {
    a.addEventListener('click', function (e) {
      const id = a.getAttribute('href').slice(1);
      const target = document.getElementById(id);
      if (!target) return;
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) + 20);
      window.scrollTo({ top: top, behavior: 'smooth' });
      setActive(id);
    });
  });
})();
