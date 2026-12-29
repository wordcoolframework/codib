import './bootstrap';

/*
 * Weglot public script (script route).
 * The script loads only when a public ID exists and the visitor has given consent.
 * Without an ID, no request is made and the language controls stay hidden.
 */
const weglotPublicId = String(import.meta.env.VITE_WEGLOT_PUBLIC_ID || '').trim();
const weglotLocales = ['en', 'fa'];

function hasWeglotConsent() {
    try {
        return window.CODIB_CONSENT === true || window.localStorage.getItem('codib-consent') === 'granted';
    } catch (error) {
        return window.CODIB_CONSENT === true;
    }
}

function languageName(code) {
    try {
        return new Intl.DisplayNames([code], { type: 'language' }).of(code) || code.toUpperCase();
    } catch (error) {
        return code.toUpperCase();
    }
}

function currentWeglotLang() {
    if (window.Weglot && typeof window.Weglot.getCurrentLang === 'function') {
        return window.Weglot.getCurrentLang();
    }
    return (document.documentElement.lang || 'en').slice(0, 2).toLowerCase();
}

function syncWeglotSwitcher(switcher) {
    const current = String(currentWeglotLang() || '').toLowerCase();
    switcher.querySelectorAll('[data-weglot-lang]').forEach(function (button) {
        const active = button.getAttribute('data-weglot-lang') === current;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
}

function showWeglotSwitcher() {
    if (document.querySelector('[data-weglot-switcher]')) {
        return;
    }
    const target = document.querySelector('.header-actions');
    if (!target) {
        return;
    }

    const switcher = document.createElement('div');
    switcher.className = 'lang-switch weglot-lang-switch';
    switcher.setAttribute('role', 'group');
    switcher.setAttribute('aria-label', 'Language');
    switcher.setAttribute('data-weglot-switcher', 'true');

    weglotLocales.forEach(function (code) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = code.toUpperCase();
        button.setAttribute('data-weglot-lang', code);
        button.setAttribute('aria-label', languageName(code));
        button.setAttribute('aria-pressed', 'false');
        button.addEventListener('click', function () {
            if (window.Weglot && typeof window.Weglot.switchTo === 'function') {
                window.Weglot.switchTo(code);
            }
        });
        switcher.appendChild(button);
    });

    target.insertBefore(switcher, target.firstChild);
    syncWeglotSwitcher(switcher);

    if (window.Weglot && typeof window.Weglot.on === 'function') {
        window.Weglot.on('languageChanged', function () {
            syncWeglotSwitcher(switcher);
        });
    }
}

function bindWeglotSwitcher() {
    if (window.Weglot && window.Weglot.initialized) {
        showWeglotSwitcher();
        return;
    }
    if (window.Weglot && typeof window.Weglot.on === 'function') {
        window.Weglot.on('initialized', showWeglotSwitcher);
    }
}

function loadWeglot() {
    if (!/^[A-Za-z0-9_-]+$/.test(weglotPublicId)) {
        return;
    }
    if (!hasWeglotConsent()) {
        window.addEventListener('codib:consent', loadWeglot, { once: true });
        return;
    }
    if (document.querySelector('script[data-weglot-public-id]')) {
        return;
    }
    const script = document.createElement('script');
    script.src = 'https://cdn.weglot.com/weglot.min.js?init=' + encodeURIComponent(weglotPublicId);
    script.async = true;
    script.setAttribute('data-weglot-public-id', 'true');
    script.addEventListener('load', bindWeglotSwitcher);
    document.head.appendChild(script);
}

loadWeglot();
