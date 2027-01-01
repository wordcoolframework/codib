(function () {
  'use strict';

  /* ---------- Reading progress hairline (all pages) ---------- */
  const progress = document.getElementById('scrollProgress');
  if (progress) {
    let ticking = false;
    const update = function () {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const ratio = max > 0 ? Math.min(Math.max(window.scrollY / max, 0), 1) : 0;
      progress.style.transform = 'scaleX(' + ratio + ')';
      ticking = false;
    };
    window.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* ---------- Page transitions: quiet abort on slow loads or hidden tabs ---------- */
  window.addEventListener('pageswap', function (event) {
    var transition = event.viewTransition;
    if (transition && transition.ready && typeof transition.ready.catch === 'function') {
      transition.ready.catch(function () {});
    }
  });
})();
