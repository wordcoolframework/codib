(function () {
  'use strict';

  const html = document.documentElement;
  const body = document.body;
  const header = document.getElementById('header');

  /* Language switch */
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

  /* Header scroll */
  function onScroll() { header.classList.toggle('is-scrolled', window.scrollY > 24); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Mobile menu */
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

  /* Reveal */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
  }

  /* TOC scroll spy */
  const sections = Array.from(document.querySelectorAll('.cs-section'));
  const tocLinks = Array.from(document.querySelectorAll('.cs-toc-link'));

  function setActive(id) {
    tocLinks.forEach(function (l) {
      l.classList.toggle('active', l.dataset.target === id);
    });
  }

  if ('IntersectionObserver' in window && sections.length) {
    const spy = new IntersectionObserver(function (entries) {
      let best = null;
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          if (!best || e.intersectionRatio > best.intersectionRatio) best = e;
        }
      });
      if (best) setActive(best.target.id);
    }, { threshold: [0.1, 0.4, 0.7], rootMargin: '-20% 0px -55% 0px' });
    sections.forEach(function (s) { spy.observe(s); });
  }

  /* TOC smooth scroll */
  function scrollToSection(id) {
    const target = document.getElementById(id);
    if (!target) return;
    const headerH = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 76;
    const top = target.getBoundingClientRect().top + window.scrollY - headerH - 40;
    window.scrollTo({ top: top, behavior: 'smooth' });
  }

  tocLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      scrollToSection(link.dataset.target);
      setActive(link.dataset.target);
    });
  });
})();
