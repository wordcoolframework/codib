(function () {
  'use strict';

  /* ============================================================
     DECLARATIONS AT TOP — IMPORTANT
     (fixes ReferenceError when switching to FA at init)
     ============================================================ */
  const html = document.documentElement;
  const body = document.body;
  let uploadedFiles = []; // ← MOVED UP — critical fix
  let currentStep = 1;

  const STEP_META = {
    1: {
      title: { en: 'Tell us who you are.', fa: 'بگویید شما کی هستید.' },
      desc: {
        en: 'We need your name, email, and a way to reach you. Company name is optional — we work with individuals too.',
        fa: 'ما به نام، ایمیل و راهی برای ارتباط با شما نیاز داریم. نام شرکت اختیاری است — ما با افراد هم کار می‌کنیم.'
      }
    },
    2: {
      title: { en: 'Tell us about the project.', fa: 'از پروژه بگویید.' },
      desc: {
        en: 'The type of work, what it needs to do, and any constraints. Be specific — clearer requests get clearer responses.',
        fa: 'نوع کار، آنچه باید انجام دهد و هر محدودیتی. دقیق باشید — درخواست‌های شفاف‌تر، پاسخ‌های شفاف‌تری می‌گیرند.'
      }
    },
    3: {
      title: { en: 'One last look.', fa: 'یک نگاه آخر.' },
      desc: {
        en: 'Attach anything useful, review the summary, and submit. You can come back and edit any field before sending.',
        fa: 'هر چیز مفیدی را پیوست کنید، خلاصه را بازبینی کنید و ارسال کنید. پیش از ارسال می‌توانید برگردید و هر فیلدی را ویرایش کنید.'
      }
    }
  };

  const BUDGET_LABELS = {
    under5k: { en: 'Under $5,000', fa: 'کمتر از ۵,۰۰۰ دلار' },
    '5k-15k': { en: '$5,000 — $15,000', fa: '۵,۰۰۰ تا ۱۵,۰۰۰ دلار' },
    '15k-50k': { en: '$15,000 — $50,000', fa: '۱۵,۰۰۰ تا ۵۰,۰۰۰ دلار' },
    '50k-100k': { en: '$50,000 — $100,000', fa: '۵۰,۰۰۰ تا ۱۰۰,۰۰۰ دلار' },
    over100k: { en: 'Over $100,000', fa: 'بیش از ۱۰۰,۰۰۰ دلار' },
    unsure: { en: 'Not sure yet', fa: 'هنوز مطمئن نیستم' }
  };
  const TIMELINE_LABELS = {
    asap: { en: 'As soon as possible', fa: 'در اسرع وقت' },
    '1-3': { en: '1 — 3 months', fa: '۱ تا ۳ ماه' },
    '3-6': { en: '3 — 6 months', fa: '۳ تا ۶ ماه' },
    '6plus': { en: '6+ months', fa: 'بیش از ۶ ماه' },
    flexible: { en: 'Flexible', fa: 'انعطاف‌پذیر' }
  };
  const TYPE_LABELS = {
    web: { en: 'Website Development', fa: 'توسعه وب‌سایت' },
    software: { en: 'Custom Software', fa: 'نرم‌افزار اختصاصی' },
    ai: { en: 'Artificial Intelligence', fa: 'هوش مصنوعی' },
    automation: { en: 'Business Automation', fa: 'اتوماسیون کسب‌وکار' },
    cloud: { en: 'Cloud Infrastructure', fa: 'زیرساخت ابری' },
    optimization: { en: 'Digital Optimization', fa: 'بهینه‌سازی دیجیتال' },
    other: { en: 'Other', fa: 'سایر' }
  };
  const COUNTRY_LABELS = {
    IR: { en: 'Iran', fa: 'ایران' },
    AE: { en: 'United Arab Emirates', fa: 'امارات' },
    TR: { en: 'Turkey', fa: 'ترکیه' },
    DE: { en: 'Germany', fa: 'آلمان' },
    UK: { en: 'United Kingdom', fa: 'بریتانیا' },
    US: { en: 'United States', fa: 'ایالات متحده' },
    CA: { en: 'Canada', fa: 'کانادا' },
    OTHER: { en: 'Other', fa: 'سایر' }
  };

  /* ---------- Language switch ---------- */
  function getLang() {
    return html.lang === 'fa' ? 'fa' : 'en';
  }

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

    if (typeof refreshReview === 'function') refreshReview();
    if (typeof updateSidebar === 'function') updateSidebar();
  }

  document.querySelectorAll('[data-lang]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.location.href = '/lang/' + btn.dataset.lang;
    });
  });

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

  /* ---------- DOM refs ---------- */
  const panels = Array.from(document.querySelectorAll('.step-panel'));
  const successPanel = document.getElementById('successPanel');
  const sidebarTitle = document.getElementById('sidebarTitle');
  const sidebarDesc = document.getElementById('sidebarDesc');
  const sidebarStepNum = document.getElementById('sidebarStepNum');
  const sidebarSteps = Array.from(document.querySelectorAll('.sidebar-step'));
  const formArea = document.getElementById('formArea');

  /* ---------- Sidebar ---------- */
  function updateSidebar() {
    const meta = STEP_META[currentStep];
    if (!meta) return;
    const lang = getLang();
    sidebarTitle.textContent = meta.title[lang];
    sidebarDesc.textContent = meta.desc[lang];
    sidebarStepNum.textContent = '0' + currentStep;

    sidebarSteps.forEach(function (stepEl) {
      const stepNum = parseInt(stepEl.dataset.step, 10);
      stepEl.classList.remove('current', 'done');
      if (stepNum < currentStep) stepEl.classList.add('done');
      else if (stepNum === currentStep) stepEl.classList.add('current');
    });
  }

  /* ---------- Step navigation ---------- */
  function goToStep(n) {
    currentStep = n;
    panels.forEach(function (p) {
      p.classList.toggle('active', parseInt(p.dataset.step, 10) === n);
    });
    successPanel.classList.remove('active');
    updateSidebar();

    const headerH = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 76;
    const top = formArea.getBoundingClientRect().top + window.scrollY - headerH;
    if (window.scrollY > top) {
      window.scrollTo({ top: top, behavior: 'smooth' });
    }
    const active = document.querySelector('.step-panel.active');
    if (active) {
      const firstInput = active.querySelector('input:not([type="radio"]):not([type="file"]), select, textarea');
      if (firstInput) setTimeout(function () { firstInput.focus({ preventScroll: true }); }, 100);
    }
  }

  /* ---------- Validation ---------- */
  function showFieldError(inputEl) {
    const field = inputEl.closest('.field');
    if (!field) return;
    field.classList.add('has-error');
    inputEl.classList.add('invalid');
    inputEl.setAttribute('aria-invalid', 'true');
  }

  function clearFieldError(inputEl) {
    const field = inputEl.closest('.field');
    if (field) field.classList.remove('has-error');
    inputEl.classList.remove('invalid');
    inputEl.removeAttribute('aria-invalid');
  }

  function validateStep(n) {
    let valid = true;
    let firstErrorEl = null;

    if (n === 1) {
      ['f-name', 'f-email', 'f-phone', 'f-country'].forEach(function (id) {
        const el = document.getElementById(id);
        const value = (el.value || '').trim();
        let ok = value.length > 0;
        if (id === 'f-email') ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        if (!ok) {
          showFieldError(el);
          if (!firstErrorEl) firstErrorEl = el;
          valid = false;
        } else {
          clearFieldError(el);
        }
      });
    }

    if (n === 2) {
      const typeChecked = document.querySelector('input[name="type"]:checked');
      const typeField = document.getElementById('typeGrid').closest('.field');
      if (!typeChecked) {
        typeField.classList.add('has-error');
        if (!firstErrorEl) firstErrorEl = typeField;
        valid = false;
      } else {
        typeField.classList.remove('has-error');
      }

      const desc = document.getElementById('f-desc');
      if ((desc.value || '').trim().length < 50) {
        showFieldError(desc);
        if (!firstErrorEl) firstErrorEl = desc;
        valid = false;
      } else {
        clearFieldError(desc);
      }
    }

    if (!valid && firstErrorEl) {
      firstErrorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
      if (typeof firstErrorEl.focus === 'function') {
        setTimeout(function () { firstErrorEl.focus({ preventScroll: true }); }, 300);
      }
    }

    return valid;
  }

  /* ---------- Clear errors on input ---------- */
  document.querySelectorAll('.field-input, .field-select, .field-textarea').forEach(function (el) {
    el.addEventListener('input', function () { clearFieldError(el); });
    el.addEventListener('change', function () { clearFieldError(el); });
  });

  /* ---------- Type cards — JS-driven checked state ---------- */
  const typeRadios = document.querySelectorAll('input[name="type"]');
  function updateTypeCards() {
    document.querySelectorAll('.type-card').forEach(function (card) {
      card.classList.remove('is-checked');
    });
    const checked = document.querySelector('input[name="type"]:checked');
    if (checked) {
      const card = checked.closest('.type-card');
      if (card) card.classList.add('is-checked');
      const field = document.getElementById('typeGrid').closest('.field');
      if (field) field.classList.remove('has-error');
    }
  }
  typeRadios.forEach(function (r) {
    r.addEventListener('change', updateTypeCards);
  });

  /* ---------- Description counter ---------- */
  const descEl = document.getElementById('f-desc');
  const descCounter = document.getElementById('descCounter');
  function updateCounter() {
    const len = (descEl.value || '').length;
    descCounter.textContent = len + ' / 50+';
    descCounter.style.color = len >= 50 ? 'var(--green)' : 'var(--gray-500)';
  }
  descEl.addEventListener('input', updateCounter);
  updateCounter();

  /* ---------- File upload ---------- */
  const uploadInput = document.getElementById('f-files');
  const uploadList = document.getElementById('uploadList');
  const uploadZone = document.getElementById('uploadZone');
  const MAX_SIZE = 20 * 1024 * 1024;

  function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }

  function renderUploadList() {
    uploadList.innerHTML = '';
    uploadedFiles.forEach(function (file, index) {
      const item = document.createElement('div');
      item.className = 'upload-item';
      item.innerHTML = ''
        + '<div class="upload-item-icon">'
        +   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>'
        + '</div>'
        + '<div class="upload-item-info">'
        +   '<p class="upload-item-name">' + escapeHtml(file.name) + '</p>'
        +   '<p class="upload-item-size">' + formatSize(file.size) + '</p>'
        + '</div>'
        + '<button type="button" class="upload-item-remove" data-index="' + index + '" aria-label="Remove file">'
        +   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
        + '</button>';
      uploadList.appendChild(item);
    });

    uploadList.querySelectorAll('.upload-item-remove').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const idx = parseInt(btn.dataset.index, 10);
        uploadedFiles.splice(idx, 1);
        renderUploadList();
        refreshReview();
      });
    });
    refreshReview();
  }

  function handleFiles(files) {
    Array.from(files).forEach(function (f) {
      if (f.size > MAX_SIZE) return;
      uploadedFiles.push({ name: f.name, size: f.size });
    });
    renderUploadList();
  }

  uploadInput.addEventListener('change', function (e) {
    handleFiles(e.target.files);
    uploadInput.value = '';
  });

  uploadZone.addEventListener('dragover', function (e) {
    e.preventDefault();
    uploadZone.classList.add('dragover');
  });
  uploadZone.addEventListener('dragleave', function () {
    uploadZone.classList.remove('dragover');
  });
  uploadZone.addEventListener('drop', function (e) {
    e.preventDefault();
    uploadZone.classList.remove('dragover');
    if (e.dataTransfer && e.dataTransfer.files) {
      handleFiles(e.dataTransfer.files);
    }
  });

  /* ---------- Review refresh ---------- */
  function setReviewValue(key, value, isFileList) {
    const el = document.querySelector('[data-review="' + key + '"]');
    if (!el) return;
    if (isFileList) {
      el.innerHTML = '';
      if (!value.length) {
        const span = document.createElement('span');
        span.style.color = 'var(--gray-300)';
        span.style.fontStyle = 'italic';
        span.style.fontSize = '.84rem';
        span.textContent = getLang() === 'fa' ? 'هیچ فایلی پیوست نشده' : 'No files attached';
        el.appendChild(span);
      } else {
        value.forEach(function (f) {
          const chip = document.createElement('span');
          chip.className = 'review-file';
          chip.textContent = f.name;
          el.appendChild(chip);
        });
      }
      return;
    }
    if (!value) {
      el.textContent = '—';
      el.classList.add('empty');
    } else {
      el.textContent = value;
      el.classList.remove('empty');
    }
  }

  function refreshReview() {
    const lang = getLang();

    setReviewValue('name', (document.getElementById('f-name').value || '').trim());
    setReviewValue('company', (document.getElementById('f-company').value || '').trim());
    setReviewValue('email', (document.getElementById('f-email').value || '').trim());
    setReviewValue('phone', (document.getElementById('f-phone').value || '').trim());

    const countryVal = document.getElementById('f-country').value;
    setReviewValue('country', countryVal ? (COUNTRY_LABELS[countryVal] ? COUNTRY_LABELS[countryVal][lang] : countryVal) : '');

    const typeChecked = document.querySelector('input[name="type"]:checked');
    setReviewValue('type', typeChecked ? (TYPE_LABELS[typeChecked.value] ? TYPE_LABELS[typeChecked.value][lang] : typeChecked.value) : '');

    const budgetVal = document.querySelector('input[name="budget"]:checked');
    setReviewValue('budget', budgetVal ? (BUDGET_LABELS[budgetVal.value] ? BUDGET_LABELS[budgetVal.value][lang] : budgetVal.value) : '');

    const timelineVal = document.querySelector('input[name="timeline"]:checked');
    setReviewValue('timeline', timelineVal ? (TIMELINE_LABELS[timelineVal.value] ? TIMELINE_LABELS[timelineVal.value][lang] : timelineVal.value) : '');

    const descVal = (document.getElementById('f-desc').value || '').trim();
    setReviewValue('description', descVal ? descVal : '');

    setReviewValue('files', uploadedFiles, true);
  }

  /* ---------- Step nav buttons ---------- */
  document.querySelectorAll('[data-action="next"]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const from = parseInt(btn.dataset.from, 10);
      if (validateStep(from)) {
        refreshReview();
        goToStep(from + 1);
      }
    });
  });
  document.querySelectorAll('[data-action="back"]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const from = parseInt(btn.dataset.from, 10);
      if (from > 1) goToStep(from - 1);
    });
  });
  document.querySelectorAll('.review-section-edit').forEach(function (btn) {
    btn.addEventListener('click', function () {
      goToStep(parseInt(btn.dataset.edit, 10));
    });
  });

  /* ---------- Submit ---------- */
  const consent = document.getElementById('f-consent');
  const consentError = document.getElementById('consentError');

  document.querySelector('[data-action="submit"]').addEventListener('click', function () {
    if (!consent.checked) {
      consentError.style.display = 'inline-flex';
      consent.focus();
      return;
    }
    consentError.style.display = 'none';

    const form = document.getElementById('projectForm');
    if (form) { form.submit(); }
  });

  consent.addEventListener('change', function () {
    if (consent.checked) consentError.style.display = 'none';
  });

  /* ---------- INIT ---------- */
  updateSidebar();
  refreshReview();
  updateTypeCards();

  setLang(window.CODIB_LOCALE || 'en');
})();
