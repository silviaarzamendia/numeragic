// Cookie Consent Banner - Numeragic
// GDPR / LGPD compliant — Google Consent Mode v2 + AdSense

(function () {
    const STORAGE_KEY = 'numeragic_consent';

    // ── Language detection ────────────────────────────────────────────────────
    function detectLang() {
        var p = window.location.pathname;
        if (p.indexOf('/en/') === 0 || p === '/en') return 'en';
        if (p.indexOf('/br/') === 0 || p === '/br') return 'br';
        return 'es';
    }

    var texts = {
        es: {
            title:  'Usamos cookies',
            body:   'Este sitio usa cookies de terceros (Google Analytics y Google AdSense) para analizar el tráfico y mostrarte anuncios relevantes. Podés aceptar o rechazar las no esenciales.',
            accept: 'Aceptar todo',
            reject: 'Rechazar no esenciales',
            more:   'Política de Cookies',
            policy: '/politica-cookies'
        },
        en: {
            title:  'We use cookies',
            body:   'This site uses third-party cookies (Google Analytics and Google AdSense) to analyze traffic and show you relevant ads. You can accept or reject non-essential cookies.',
            accept: 'Accept all',
            reject: 'Reject non-essential',
            more:   'Cookie Policy',
            policy: '/en/cookie-policy'
        },
        br: {
            title:  'Usamos cookies',
            body:   'Este site usa cookies de terceiros (Google Analytics e Google AdSense) para analisar o tráfego e exibir anúncios relevantes. Você pode aceitar ou rejeitar os não essenciais.',
            accept: 'Aceitar tudo',
            reject: 'Rejeitar não essenciais',
            more:   'Política de Cookies',
            policy: '/br/politica-cookies'
        }
    };

    // ── Consent storage ───────────────────────────────────────────────────────
    function getConsent() {
        try { return localStorage.getItem(STORAGE_KEY); } catch (e) { return null; }
    }

    function saveConsent(value) {
        try { localStorage.setItem(STORAGE_KEY, value); } catch (e) {}
    }

    // ── Apply consent signals to Google Consent Mode v2 ──────────────────────
    function applyConsent(value) {
        if (typeof gtag === 'undefined') return;
        if (value === 'accepted') {
            gtag('consent', 'update', {
                ad_storage:         'granted',
                ad_user_data:       'granted',
                ad_personalization: 'granted',
                analytics_storage:  'granted'
            });
            injectAdSense();
        } else {
            gtag('consent', 'update', {
                ad_storage:         'denied',
                ad_user_data:       'denied',
                ad_personalization: 'denied',
                analytics_storage:  'denied'
            });
        }
    }

    // ── Inject AdSense script dynamically after consent ───────────────────────
    function injectAdSense() {
        if (document.querySelector('script[src*="pagead2.googlesyndication.com"]')) return;
        var s = document.createElement('script');
        s.async = true;
        s.crossOrigin = 'anonymous';
        s.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2602333835821604';
        document.head.appendChild(s);
    }

    // ── Banner HTML + events ──────────────────────────────────────────────────
    function showBanner(lang) {
        var t = texts[lang] || texts.es;

        var banner = document.createElement('div');
        banner.id = 'cb';
        banner.innerHTML =
            '<div class="cb-inner">' +
                '<div class="cb-text">' +
                    '<strong>' + t.title + '</strong>' +
                    '<p>' + t.body + ' <a href="' + t.policy + '">' + t.more + '</a></p>' +
                '</div>' +
                '<div class="cb-btns">' +
                    '<button id="cb-accept">' + t.accept + '</button>' +
                    '<button id="cb-reject">'  + t.reject + '</button>' +
                '</div>' +
            '</div>';

        document.body.appendChild(banner);

        // Animate in
        requestAnimationFrame(function () {
            requestAnimationFrame(function () { banner.classList.add('cb-show'); });
        });

        document.getElementById('cb-accept').addEventListener('click', function () {
            saveConsent('accepted');
            applyConsent('accepted');
            hideBanner();
        });
        document.getElementById('cb-reject').addEventListener('click', function () {
            saveConsent('rejected');
            applyConsent('rejected');
            hideBanner();
        });
    }

    function hideBanner() {
        var banner = document.getElementById('cb');
        if (!banner) return;
        banner.classList.remove('cb-show');
        setTimeout(function () { if (banner.parentNode) banner.parentNode.removeChild(banner); }, 350);
    }

    // ── CSS ───────────────────────────────────────────────────────────────────
    var css = [
        '#cb{position:fixed;bottom:0;left:0;right:0;background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);color:#fff;padding:16px 20px;box-shadow:0 -4px 20px rgba(0,0,0,.35);z-index:99999;transform:translateY(100%);transition:transform .35s ease;font-family:inherit}',
        '#cb.cb-show{transform:translateY(0)}',
        '.cb-inner{max-width:1100px;margin:0 auto;display:flex;align-items:center;gap:20px;flex-wrap:wrap}',
        '.cb-text{flex:1;min-width:260px}',
        '.cb-text strong{display:block;font-size:1em;margin-bottom:5px}',
        '.cb-text p{margin:0;font-size:.86em;line-height:1.5;opacity:.9}',
        '.cb-text a{color:#7ec8e3;text-underline-offset:2px}',
        '.cb-btns{display:flex;gap:10px;flex-shrink:0;flex-wrap:wrap}',
        '#cb-accept{background:#2E86AB;color:#fff;border:none;padding:10px 22px;border-radius:22px;font-size:.9em;font-weight:700;cursor:pointer;transition:background .2s}',
        '#cb-accept:hover{background:#236f8f}',
        '#cb-reject{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.45);padding:10px 18px;border-radius:22px;font-size:.88em;cursor:pointer;transition:background .2s}',
        '#cb-reject:hover{background:rgba(255,255,255,.1)}',
        '@media(max-width:600px){.cb-inner{flex-direction:column;align-items:stretch}.cb-btns{flex-direction:column}#cb-accept,#cb-reject{text-align:center;width:100%}}'
    ].join('');

    var style = document.createElement('style');
    style.textContent = css;
    document.head.appendChild(style);

    // ── Init ─────────────────────────────────────────────────────────────────
    var stored = getConsent();

    if (stored) {
        // Decision already made — apply silently, no banner
        applyConsent(stored);
        return;
    }

    // No decision yet — show banner once DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { showBanner(detectLang()); });
    } else {
        showBanner(detectLang());
    }

}());
