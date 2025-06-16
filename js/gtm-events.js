// 🚀 GTM Events - ENFOQUE COMERCIAL para Numeragic (ESPAÑOL)
// Datos estratégicos para aumentar tráfico y optimizar publicidad

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. TRACKEAR NAVEGACIÓN ENTRE CALCULADORAS
    const calculatorLinks = document.querySelectorAll('a[href*="empresas"], a[href*="compatibilidad"], a[href*="numero-vida"], a[href*="numero-personalidad"], a[href*="nombres-personales"], a[href*="numeros-suerte"]');
    
    calculatorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const destination = this.getAttribute('href');
            const linkText = this.textContent.trim();
            
            gtag('event', 'internal_link_click', {
                'link_destination': destination,
                'link_text': linkText,
                'source_page': window.location.pathname,
                'link_url': destination
            });
        });
    });
    
    // 2. ENGAGEMENT PROFUNDO (Para AdSense)
    setTimeout(() => {
        gtag('event', 'page_engagement', {
            'engagement_time': '30_seconds',
            'page_type': 'calculator',
            'page_location': window.location.pathname
        });
    }, 30000);
    
    setTimeout(() => {
        gtag('event', 'page_engagement_deep', {
            'engagement_time': '60_seconds',
            'calculator_type': getCurrentCalculatorType(),
            'user_type': getUserType()
        });
    }, 60000);
    
    // 3. SCROLL TRACKING
    let scrollTracked = false;
    window.addEventListener('scroll', function() {
        if (!scrollTracked) {
            const scrollPercent = getScrollPercentage();
            if (scrollPercent > 75) {
                gtag('event', 'scroll_deep', {
                    'scroll_depth': '75_percent',
                    'page_location': window.location.pathname,
                    'calculator_type': getCurrentCalculatorType()
                });
                scrollTracked = true;
            }
        }
    });
    
    // 4. CONVERSION FUNNEL
    trackConversionFunnel();
});

// FUNCIONES PRINCIPALES PARA CALCULADORAS
function trackCalculatorUsage(calculatorType, additionalData = {}) {
    const baseData = {
        'calculator_type': calculatorType,
        'page_location': window.location.pathname,
        'language': 'es',
        'session_calculator_count': getSessionCalculatorCount(),
        'user_type': getUserType(),
        'device_category': getDeviceCategory()
    };
    
    const eventData = Object.assign(baseData, additionalData);
    
    gtag('event', 'calculator_used', eventData);
    gtag('event', `calculator_${calculatorType}`, eventData);
}

function trackBusinessError(errorType, impact = 'low') {
    gtag('event', 'calculator_error', {
        'error_type': errorType,
        'business_impact': impact,
        'calculator_type': getCurrentCalculatorType(),
        'user_type': getUserType()
    });
}

// CONVERSION FUNNEL
function trackConversionFunnel() {
    // Paso 1: Página cargada
    gtag('event', 'funnel_page_loaded', {
        'calculator_type': getCurrentCalculatorType(),
        'loading_time': getPageLoadTime()
    });
    
    // Paso 2: Interacción con formulario
    const inputs = document.querySelectorAll('input, select');
    let formInteractionTracked = false;
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            if (!formInteractionTracked) {
                gtag('event', 'funnel_form_start', {
                    'calculator_type': getCurrentCalculatorType(),
                    'time_to_interaction': getTimeOnPage()
                });
                formInteractionTracked = true;
            }
        });
    });
}

// FUNCIONES AUXILIARES
function getCurrentCalculatorType() {
    const path = window.location.pathname;
    
    console.log('🔍 Detectando calculadora en:', path); // Debug temporal
    
    // Checks más específicos primero
    if (path === '/empresas') return 'business';
    if (path === '/compatibilidad') return 'compatibility';
    if (path === '/numero-vida') return 'life_path';
    if (path === '/numero-personalidad') return 'personality';
    if (path === '/nombres-personales') return 'personal_names';
    if (path === '/numeros-suerte') return 'lucky_numbers';
    
    // Checks con includes como fallback
    if (path.includes('empresas')) return 'business';
    if (path.includes('compatibilidad')) return 'compatibility';
    if (path.includes('numero-vida')) return 'life_path';
    if (path.includes('numero-personalidad')) return 'personality';
    if (path.includes('nombres-personales')) return 'personal_names';
    if (path.includes('numeros-suerte')) return 'lucky_numbers';
    
    // Inglés
    if (path === '/en/' || path === '/en') return 'homepage';
    if (path.includes('business')) return 'business';
    if (path.includes('compatibility')) return 'compatibility';
    if (path.includes('life-path')) return 'life_path';
    if (path.includes('personality-number')) return 'personality';
    if (path.includes('personal-names')) return 'personal_names';
    if (path.includes('lucky-numbers')) return 'lucky_numbers';
    
    // Homepage al final
    if (path === '/' || path === '') return 'homepage';
    
    console.log('⚠️ No detectado:', path);
    return 'unknown';
}

function getUserType() {
    const visits = parseInt(localStorage.getItem('numeragic_visits') || '0') + 1;
    localStorage.setItem('numeragic_visits', visits.toString());
    
    if (visits === 1) return 'new_visitor';
    if (visits <= 3) return 'returning';
    return 'power_user';
}

function getSessionCalculatorCount() {
    const count = parseInt(sessionStorage.getItem('calculators_used') || '0') + 1;
    sessionStorage.setItem('calculators_used', count.toString());
    return count;
}

function getDeviceCategory() {
    const width = window.innerWidth;
    if (width < 768) return 'mobile';
    if (width < 1024) return 'tablet';
    return 'desktop';
}

function getScrollPercentage() {
    const scrolled = window.scrollY;
    const total = document.body.scrollHeight - window.innerHeight;
    return Math.round((scrolled / total) * 100);
}

function getTimeOnPage() {
    return Math.round((Date.now() - (window.pageStartTime || Date.now())) / 1000);
}

function getPageLoadTime() {
    return window.performance ? window.performance.timing.loadEventEnd - window.performance.timing.navigationStart : 0;
}

// Inicializar
window.pageStartTime = Date.now();