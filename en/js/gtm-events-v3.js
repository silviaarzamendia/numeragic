// 🚀 GTM Events - ENFOQUE COMERCIAL para Numeragic (ESPAÑOL) - DEBUG VERSION
// Datos estratégicos para aumentar tráfico y optimizar publicidad

////console.log('🟢 GTM Events v3 CARGANDO...', new Date().toLocaleTimeString());

document.addEventListener('DOMContentLoaded', function() {
    //console.log('🟢 DOMContentLoaded ejecutado en GTM Events v3');
    
    // 1. TRACKEAR NAVEGACIÓN ENTRE CALCULADORAS
    const calculatorLinks = document.querySelectorAll('a[href*="empresas"], a[href*="compatibilidad"], a[href*="numero-vida"], a[href*="numero-personalidad"], a[href*="nombres-personales"], a[href*="numeros-suerte"]');
    
    //console.log('🔗 Enlaces de calculadoras encontrados:', calculatorLinks.length);
    
    calculatorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const destination = this.getAttribute('href');
            const linkText = this.textContent.trim();
            
            //console.log('🎯 Click en enlace:', destination);
            
            if (typeof gtag !== 'undefined') gtag('event', 'internal_link_click', {
                'link_destination': destination,
                'link_text': linkText,
                'source_page': window.location.pathname,
                'link_url': destination
            });
        });
    });
    
    // 2. ENGAGEMENT PROFUNDO (Para AdSense)
    //console.log('⏰ Configurando timers de engagement...');
    
    setTimeout(() => {
        //console.log('📊 Enviando evento: 30 segundos engagement');
        if (typeof gtag !== 'undefined') gtag('event', 'page_engagement', {
            'engagement_time': '30_seconds',
            'page_type': 'calculator',
            'page_location': window.location.pathname
        });
    }, 30000);
    
    setTimeout(() => {
        //console.log('📊 Enviando evento: 60 segundos engagement');
        if (typeof gtag !== 'undefined') gtag('event', 'page_engagement_deep', {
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
                //console.log('📜 Scroll profundo detectado:', scrollPercent + '%');
                if (typeof gtag !== 'undefined') gtag('event', 'scroll_deep', {
                    'scroll_depth': '75_percent',
                    'page_location': window.location.pathname,
                    'calculator_type': getCurrentCalculatorType()
                });
                scrollTracked = true;
            }
        }
    });
    
    // 4. CONVERSION FUNNEL
    //console.log('🔄 Iniciando tracking de conversion funnel...');
    trackConversionFunnel();
});

// FUNCIONES PRINCIPALES PARA CALCULADORAS
function trackCalculatorUsage(calculatorType, additionalData = {}) {
    //console.log('🎯 trackCalculatorUsage llamada con:', calculatorType, additionalData);
    
    const baseData = {
        'calculator_type': calculatorType,
        'page_location': window.location.pathname,
        'language': 'es',
        'session_calculator_count': getSessionCalculatorCount(),
        'user_type': getUserType(),
        'device_category': getDeviceCategory()
    };
    
    const eventData = Object.assign(baseData, additionalData);
    
    //console.log('📤 Enviando eventos GTM:', eventData);
    
    if (typeof gtag !== 'undefined') gtag('event', 'calculator_used', eventData);
    if (typeof gtag !== 'undefined') gtag('event', `calculator_${calculatorType}`, eventData);
}

function trackBusinessError(errorType, impact = 'low') {
    //console.log('🚨 Error trackeado:', errorType, 'impacto:', impact);

    if (typeof gtag !== 'undefined') {
        if (typeof gtag !== 'undefined') gtag('event', 'calculator_error', {
            'error_type': errorType,
            'business_impact': impact,
            'calculator_type': getCurrentCalculatorType(),
            'user_type': getUserType()
        });
    }
}

// CONVERSION FUNNEL
function trackConversionFunnel() {
    //console.log('🔄 trackConversionFunnel iniciando...');
    
    // Paso 1: Página cargada
    const pageLoadData = {
        'calculator_type': getCurrentCalculatorType(),
        'loading_time': getPageLoadTime()
    };
    
    //console.log('📊 Enviando funnel_page_loaded:', pageLoadData);
    if (typeof gtag !== 'undefined') gtag('event', 'funnel_page_loaded', pageLoadData);
    
    // Paso 2: Interacción con formulario
    const inputs = document.querySelectorAll('input, select');
    //console.log('📝 Inputs encontrados para tracking:', inputs.length);
    
    let formInteractionTracked = false;
    
    inputs.forEach((input, index) => {
        //console.log(`📝 Configurando listener en input ${index}:`, input.id || input.name || 'sin-id');
        
        input.addEventListener('focus', function() {
            if (!formInteractionTracked) {
                //console.log('🎯 Primera interacción con formulario detectada');
                
                if (typeof gtag !== 'undefined') gtag('event', 'funnel_form_start', {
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
    
    //console.log('🔍 getCurrentCalculatorType llamada');
    //console.log('🔍 URL pathname:', path);
    //console.log('🔍 URL completa:', window.location.href);
    
    // Checks más específicos primero
    if (path === '/empresas') {
        //console.log('✅ Detectado: empresas (exacto)');
        return 'business';
    }
    if (path === '/compatibilidad') {
        //console.log('✅ Detectado: compatibilidad (exacto)');
        return 'compatibility';
    }
    if (path === '/numero-vida') {
        //console.log('✅ Detectado: numero-vida (exacto)');
        return 'life_path';
    }
    if (path === '/numero-personalidad') {
        //console.log('✅ Detectado: numero-personalidad (exacto)');
        return 'personality';
    }
    if (path === '/nombres-personales') {
        //console.log('✅ Detectado: nombres-personales (exacto)');
        return 'personal_names';
    }
    if (path === '/numeros-suerte') {
        //console.log('✅ Detectado: numeros-suerte (exacto)');
        return 'lucky_numbers';
    }
    
    // Checks con includes como fallback
    if (path.includes('empresas')) {
        //console.log('✅ Detectado: empresas (includes)');
        return 'business';
    }
    if (path.includes('compatibilidad')) {
        //console.log('✅ Detectado: compatibilidad (includes)');
        return 'compatibility';
    }
    if (path.includes('numero-vida')) {
        //console.log('✅ Detectado: numero-vida (includes)');
        return 'life_path';
    }
    if (path.includes('numero-personalidad')) {
        //console.log('✅ Detectado: numero-personalidad (includes)');
        return 'personality';
    }
    if (path.includes('nombres-personales')) {
        //console.log('✅ Detectado: nombres-personales (includes)');
        return 'personal_names';
    }
    if (path.includes('numeros-suerte')) {
        //console.log('✅ Detectado: numeros-suerte (includes)');
        return 'lucky_numbers';
    }
    
    // Inglés
    if (path === '/en/' || path === '/en') {
        //console.log('✅ Detectado: homepage EN');
        return 'homepage';
    }
    if (path.includes('business')) {
        //console.log('✅ Detectado: business EN');
        return 'business';
    }
    if (path.includes('compatibility')) {
        //console.log('✅ Detectado: compatibility EN');
        return 'compatibility';
    }
    if (path.includes('life-path')) {
        //console.log('✅ Detectado: life-path EN');
        return 'life_path';
    }
    if (path.includes('personality-number')) {
        //console.log('✅ Detectado: personality-number EN');
        return 'personality';
    }
    if (path.includes('personal-names')) {
        //console.log('✅ Detectado: personal-names EN');
        return 'personal_names';
    }
    if (path.includes('lucky-numbers')) {
        //console.log('✅ Detectado: lucky-numbers EN');
        return 'lucky_numbers';
    }
    
    // Homepage al final
    if (path === '/' || path === '') {
        //console.log('✅ Detectado: homepage ES');
        return 'homepage';
    }
    
    //console.log('❌ NO DETECTADO - path:', path);
    //console.log('❌ Devolviendo: unknown');
    return 'unknown';
}

function getUserType() {
    //console.log('👤 getUserType llamada');
    
    const visits = parseInt(localStorage.getItem('numeragic_visits') || '0') + 1;
    localStorage.setItem('numeragic_visits', visits.toString());
    
    let type;
    if (visits === 1) type = 'new_visitor';
    else if (visits <= 3) type = 'returning';
    else type = 'power_user';
    
    //console.log('👤 Visitas:', visits, 'Tipo:', type);
    return type;
}

function getSessionCalculatorCount() {
    //console.log('🔢 getSessionCalculatorCount llamada');
    
    const count = parseInt(sessionStorage.getItem('calculators_used') || '0') + 1;
    sessionStorage.setItem('calculators_used', count.toString());
    
    //console.log('🔢 Calculadoras usadas en sesión:', count);
    return count;
}

function getDeviceCategory() {
    const width = window.innerWidth;
    let category;
    
    if (width < 768) category = 'mobile';
    else if (width < 1024) category = 'tablet';
    else category = 'desktop';
    
    //console.log('📱 Dispositivo:', category, 'ancho:', width);
    return category;
}

function getScrollPercentage() {
    const scrolled = window.scrollY;
    const total = document.body.scrollHeight - window.innerHeight;
    const percent = Math.round((scrolled / total) * 100);
    
    ////console.log('📜 Scroll:', percent + '%');
    return percent;
}

function getTimeOnPage() {
    const time = Math.round((Date.now() - (window.pageStartTime || Date.now())) / 1000);
    //console.log('⏰ Tiempo en página:', time + 's');
    return time;
}

function getPageLoadTime() {
    const loadTime = window.performance ? window.performance.timing.loadEventEnd - window.performance.timing.navigationStart : 0;
    //console.log('⚡ Tiempo de carga:', loadTime + 'ms');
    return loadTime;
}

// Inicializar
window.pageStartTime = Date.now();
//console.log('🟢 GTM Events v3 COMPLETAMENTE CARGADO', new Date().toLocaleTimeString());

// Test con delay para timing
setTimeout(() => {
    //console.log('🧪 TEST - Tipo de calculadora:', getCurrentCalculatorType());
}, 100);