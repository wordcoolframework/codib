/* ============================================================
   CODIB — Vanta Birds background layers
   - Loads three.js + vanta.birds locally, only when a layer nears the viewport.
   - Starts only in-view layers and pauses them when they leave the screen.
   - Decor only: aria-hidden stages, CSS background stays as fallback.
   ============================================================ */
(function () {
  'use strict';

  var stages = Array.prototype.slice.call(document.querySelectorAll('[data-vanta="birds"]'));
  if (!stages.length) return;

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
  if (reduceMotion || (connection && connection.saveData)) return;

  function hasWebGL() {
    try {
      var canvas = document.createElement('canvas');
      return !!(window.WebGLRenderingContext && (canvas.getContext('webgl') || canvas.getContext('experimental-webgl')));
    } catch (e) {
      return false;
    }
  }
  if (!hasWebGL()) return;

  // Local vendor files, resolved from this script's own URL.
  var self = document.currentScript;
  var base = (self && self.src ? self.src : window.location.origin + '/js/vanta-birds.js')
    .replace(/js\/vanta-birds\.js(\?.*)?$/, 'vendor/vanta/');

  var loaded = false;
  var loading = false;
  var pending = stages.slice();
  var live = [];
  var ticking = false;

  // Mouse reaction only for real mouse/pen pointers; touch screens skip it.
  var finePointer = !!(window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches);
  var pointer = { x: 0, y: 0 };
  var pointerTicking = false;

  function feedMouse() {
    pointerTicking = false;
    if (document.hidden || !live.length) return;
    live.forEach(function (stage) {
      var effect = stage.vantaEffect;
      if (!effect || effect.__codibPaused || typeof effect.onMouseMove !== 'function') return;
      var rect = stage.getBoundingClientRect();
      if (rect.width <= 0 || rect.height <= 0) return;
      if (pointer.x < rect.left || pointer.x > rect.right || pointer.y < rect.top || pointer.y > rect.bottom) return;
      // Vanta takes 0..1 coordinates inside the stage (both GPU and CPU paths).
      effect.onMouseMove((pointer.x - rect.left) / rect.width, (pointer.y - rect.top) / rect.height);
    });
  }

  if (finePointer) {
    window.addEventListener('pointermove', function (e) {
      if (e.pointerType === 'touch') return;
      pointer.x = e.clientX;
      pointer.y = e.clientY;
      if (pointerTicking) return;
      pointerTicking = true;
      window.requestAnimationFrame(feedMouse);
    }, { passive: true });
  }

  function hex(value, fallback) {
    if (!value) return fallback;
    var n = parseInt(String(value).replace('#', ''), 16);
    return isNaN(n) ? fallback : n;
  }

  function num(value, fallback) {
    var n = parseFloat(value);
    return isNaN(n) ? fallback : n;
  }

  function inView(stage, margin) {
    var rect = stage.getBoundingClientRect();
    var vh = window.innerHeight || document.documentElement.clientHeight || 0;
    return rect.bottom > -margin && rect.top < vh + margin;
  }

  function pause(stage) {
    var effect = stage.vantaEffect;
    if (!effect || effect.__codibPaused) return;
    effect.__codibPaused = true;
    if (effect.req) {
      window.cancelAnimationFrame(effect.req);
      effect.req = null;
    }
  }

  function resume(stage) {
    var effect = stage.vantaEffect;
    if (!effect || !effect.__codibPaused) return;
    effect.__codibPaused = false;
    effect.prevNow = 0;
    effect.animationLoop();
  }

  function init(stage) {
    if (stage.dataset.vantaReady === '1' || !window.VANTA || !window.VANTA.BIRDS) return;

    var mobile = window.matchMedia && window.matchMedia('(max-width: 720px)').matches;
    var lowPower = (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4) ||
      (navigator.deviceMemory && navigator.deviceMemory <= 4);

    var opacity = mobile
      ? num(stage.dataset.opacityMobile, num(stage.dataset.opacity, 0.75))
      : num(stage.dataset.opacity, 0.75);

    // Vanta sizes its bird grid as 2^quantity, so keep it a whole number.
    // Weak devices and phones keep 16 GPU birds (or 24 CPU birds) at most.
    var quantity = Math.max(1, Math.round(num(stage.dataset.quantity, 2)));
    if (mobile || lowPower) quantity = Math.min(quantity, 2);

    stage.style.setProperty('--vo', String(opacity));

    try {
      var effect = window.VANTA.BIRDS({
        el: stage,
        THREE: window.THREE,
        mouseControls: false,
        touchControls: false,
        gyroControls: false,
        minHeight: 180.0,
        minWidth: 180.0,
        scale: 1.0,
        scaleMobile: 1.25,
        backgroundColor: hex(stage.dataset.bg, 0x0F1E38),
        backgroundAlpha: 0,
        color1: hex(stage.dataset.color1, 0xC5A059),
        color2: hex(stage.dataset.color2, 0xF3F5F8),
        colorMode: 'lerpGradient',
        birdSize: num(stage.dataset.birdSize, 1),
        wingSpan: num(stage.dataset.wingSpan, 26),
        speedLimit: num(stage.dataset.speed, 3),
        separation: 22,
        alignment: 20,
        cohesion: 22,
        quantity: quantity
      });
      effect.__codibPaused = false;
      stage.vantaEffect = effect;
      stage.dataset.vantaReady = '1';
      live.push(stage);
      window.requestAnimationFrame(function () {
        stage.classList.add('is-ready');
      });
    } catch (e) {
      // Keep the CSS background as the fallback.
    }
  }

  function check() {
    ticking = false;
    if (!loaded) return;

    // Start layers that come near the viewport (each layer starts once).
    pending = pending.filter(function (stage) {
      if (!inView(stage, 200)) return true;
      init(stage);
      return false;
    });

    // Animate only on-screen layers; pause the rest to save CPU/GPU.
    live.forEach(function (stage) {
      if (document.hidden) {
        pause(stage);
      } else if (inView(stage, 200)) {
        resume(stage);
      } else {
        pause(stage);
      }
    });
  }

  function requestCheck() {
    if (ticking || !loaded) return;
    ticking = true;
    window.requestAnimationFrame(check);
  }

  window.addEventListener('scroll', requestCheck, { passive: true });
  window.addEventListener('resize', requestCheck);
  window.addEventListener('pageshow', check);
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      live.forEach(pause);
    } else {
      check();
    }
  });

  function start() {
    if (loaded || loading) return;
    loading = true;

    var three = document.createElement('script');
    three.src = base + 'three.min.js';
    three.async = true;
    three.onload = function () {
      var birds = document.createElement('script');
      birds.src = base + 'vanta.birds.min.js';
      birds.async = true;
      birds.onload = function () {
        loading = false;
        loaded = true;
        check();
      };
      birds.onerror = function () { loading = false; };
      document.head.appendChild(birds);
    };
    three.onerror = function () { loading = false; };
    document.head.appendChild(three);
  }

  function schedule() {
    if ('requestIdleCallback' in window) {
      window.requestIdleCallback(start, { timeout: 2000 });
    } else {
      window.setTimeout(start, 400);
    }
  }

  // Wait for the page to finish loading, so the effect never slows first paint or LCP.
  if (document.readyState === 'complete') schedule();
  else window.addEventListener('load', schedule, { once: true });

  window.addEventListener('pagehide', function () {
    live.forEach(function (stage) {
      if (stage.vantaEffect && typeof stage.vantaEffect.destroy === 'function') {
        stage.vantaEffect.destroy();
      }
    });
    live = [];
    pending = [];
  });
})();
