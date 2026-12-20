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

  /* ---------- 5. Smooth-scroll for hero pairs & dropdown (offset for header) ---------- */
  function scrollToId(id) {
    const target = document.getElementById(id);
    if (!target) return;
    const headerH = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 76;
    const top = target.getBoundingClientRect().top + window.scrollY - headerH - 20;
    window.scrollTo({ top: top, behavior: 'smooth' });
  }

  document.querySelectorAll('.sol-pair, .dropdown-card a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      const href = a.getAttribute('href');
      if (!href || !href.startsWith('#')) return;
      e.preventDefault();
      scrollToId(href.slice(1));
    });
  });
})();
