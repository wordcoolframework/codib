(function () {
  'use strict';

  const html = document.documentElement;
  const body = document.body;
  const header = document.getElementById('header');

  /* ---------- Language switch ---------- */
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

  /* ---------- Header scroll state ---------- */
  function onScroll() { header.classList.toggle('is-scrolled', window.scrollY > 24); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile menu ---------- */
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

  /* ---------- Reveal on scroll ---------- */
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

  /* ---------- Values accordion ---------- */
  const valueItems = Array.from(document.querySelectorAll('.value-item'));

  valueItems.forEach(function (item) {
    const toggle = item.querySelector('.value-toggle');
    toggle.addEventListener('click', function () {
      const wasOpen = item.classList.contains('open');
      // Close all
      valueItems.forEach(function (v) {
        v.classList.remove('open');
        v.querySelector('.value-toggle').setAttribute('aria-expanded', 'false');
      });
      // Toggle clicked
      if (!wasOpen) {
        item.classList.add('open');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Open the first value by default
  if (valueItems.length) {
    valueItems[0].classList.add('open');
    valueItems[0].querySelector('.value-toggle').setAttribute('aria-expanded', 'true');
  }
})();
