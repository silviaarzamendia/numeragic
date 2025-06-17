// 🚀 GTM Events - ENFOQUE COMERCIAL para Numeragic (PORTUGUÊS BRASILEIRO) - DEBUG VERSION
// Dados estratégicos para aumentar tráfego e otimizar publicidade

////console.log('🟢 GTM Events v3 CARREGANDO...', new Date().toLocaleTimeString());

document.addEventListener('DOMContentLoaded', function() {
    //console.log('🟢 DOMContentLoaded executado em GTM Events v3');
    
    // 1. TRACKEAR NAVEGAÇÃO ENTRE CALCULADORAS
    const calculatorLinks = document.querySelectorAll('a[href*="empresas"], a[href*="compatibilidade"], a[href*="caminho-vida"], a[href*="numero-personalidade"], a[href*="nomes-pessoais"], a[href*="numeros-suerte"]');
    
    //console.log('🔗 Links de calculadoras encontrados:', calculatorLinks.length);
    
    calculatorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const destination = this.getAttribute('href');
            const linkText = this.textContent.trim();
            
            //console.log('🎯 Click em link:', destination);
            
            gtag('event', 'internal_link_click', {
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
        gtag('event', 'page_engagement', {
            'engagement_time': '30_seconds',
            'page_type': 'calculator',
            'page_location': window.location.pathname
        });
    }, 30000);
    
    setTimeout(() => {
        //console.log('📊 Enviando evento: 60 segundos engagement');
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
                //console.log('📜 Scroll profundo detectado:', scrollPercent + '%');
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
    //console.log('🔄 Iniciando tracking de funil de conversão...');
    trackConversionFunnel();
});

// FUNÇÕES PRINCIPAIS PARA CALCULADORAS
function trackCalculatorUsage(calculatorType, additionalData = {}) {
    //console.log('🎯 trackCalculatorUsage chamada com:', calculatorType, additionalData);
    
    const baseData = {
        'calculator_type': calculatorType,
        'page_location': window.location.pathname,
        'language': 'pt-br',
        'session_calculator_count': getSessionCalculatorCount(),
        'user_type': getUserType(),
        'device_category': getDeviceCategory()
    };
    
    const eventData = Object.assign(baseData, additionalData);
    
    //console.log('📤 Enviando eventos GTM:', eventData);
    
    gtag('event', 'calculator_used', eventData);
    gtag('event', `calculator_${calculatorType}`, eventData);
}

function trackBusinessError(errorType, impact = 'low') {
    //console.log('🚨 Erro trackeado:', errorType, 'impacto:', impact);
    
    gtag('event', 'calculator_error', {
        'error_type': errorType,
        'business_impact': impact,
        'calculator_type': getCurrentCalculatorType(),
        'user_type': getUserType()
    });
}

// CONVERSION FUNNEL
function trackConversionFunnel() {
    //console.log('🔄 trackConversionFunnel iniciando...');
    
    // Passo 1: Página carregada
    const pageLoadData = {
        'calculator_type': getCurrentCalculatorType(),
        'loading_time': getPageLoadTime()
    };
    
    //console.log('📊 Enviando funnel_page_loaded:', pageLoadData);
    gtag('event', 'funnel_page_loaded', pageLoadData);
    
    // Passo 2: Interação com formulário
    const inputs = document.querySelectorAll('input, select');
    //console.log('📝 Inputs encontrados para tracking:', inputs.length);
    
    let formInteractionTracked = false;
    
    inputs.forEach((input, index) => {
        //console.log(`📝 Configurando listener em input ${index}:`, input.id || input.name || 'sem-id');
        
        input.addEventListener('focus', function() {
            if (!formInteractionTracked) {
                //console.log('🎯 Primeira interação com formulário detectada');
                
                gtag('event', 'funnel_form_start', {
                    'calculator_type': getCurrentCalculatorType(),
                    'time_to_interaction': getTimeOnPage()
                });
                formInteractionTracked = true;
            }
        });
    });
}

// FUNÇÕES AUXILIARES
function getCurrentCalculatorType() {
    const path = window.location.pathname;
    
    //console.log('🔍 getCurrentCalculatorType chamada');
    //console.log('🔍 URL pathname:', path);
    //console.log('🔍 URL completa:', window.location.href);
    
    // Checks mais específicos primeiro - Brasil
    if (path === '/br/empresas') {
        //console.log('✅ Detectado: empresas BR (exato)');
        return 'business';
    }
    if (path === '/br/compatibilidade') {
        //console.log('✅ Detectado: compatibilidade BR (exato)');
        return 'compatibility';
    }
    if (path === '/br/caminho-vida') {
        //console.log('✅ Detectado: caminho-vida BR (exato)');
        return 'life_path';
    }
    if (path === '/br/numero-personalidade') {
        //console.log('✅ Detectado: numero-personalidade BR (exato)');
        return 'personality';
    }
    if (path === '/br/nomes-pessoais') {
        //console.log('✅ Detectado: nomes-pessoais BR (exato)');
        return 'personal_names';
    }
    if (path === '/br/') {
        //console.log('✅ Detectado: homepage BR');
        return 'lucky_numbers';
    }
    
    // Checks com includes como fallback - Brasil
    if (path.includes('br/empresas')) {
        //console.log('✅ Detectado: empresas BR (includes)');
        return 'business';
    }
    if (path.includes('br/compatibilidade')) {
        //console.log('✅ Detectado: compatibilidade BR (includes)');
        return 'compatibility';
    }
    if (path.includes('br/caminho-vida')) {
        //console.log('✅ Detectado: caminho-vida BR (includes)');
        return 'life_path';
    }
    if (path.includes('br/numero-personalidade')) {
        //console.log('✅ Detectado: numero-personalidade BR (includes)');
        return 'personality';
    }
    if (path.includes('br/nomes-pessoais')) {
        //console.log('✅ Detectado: nomes-pessoais BR (includes)');
        return 'personal_names';
    }
    
    // Español
    if (path === '/' || path === '') {
        //console.log('✅ Detectado: homepage ES');
        return 'homepage';
    }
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
    
    //console.log('❌ NÃO DETECTADO - path:', path);
    //console.log('❌ Retornando: unknown');
    return 'unknown';
}

function getUserType() {
    //console.log('👤 getUserType chamada');
    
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
    //console.log('🔢 getSessionCalculatorCount chamada');
    
    const count = parseInt(sessionStorage.getItem('calculators_used') || '0') + 1;
    sessionStorage.setItem('calculators_used', count.toString());
    
    //console.log('🔢 Calculadoras usadas na sessão:', count);
    return count;
}

function getDeviceCategory() {
    const width = window.innerWidth;
    let category;
    
    if (width < 768) category = 'mobile';
    else if (width < 1024) category = 'tablet';
    else category = 'desktop';
    
    //console.log('📱 Dispositivo:', category, 'largura:', width);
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
    //console.log('⏰ Tempo na página:', time + 's');
    return time;
}

function getPageLoadTime() {
    const loadTime = window.performance ? window.performance.timing.loadEventEnd - window.performance.timing.navigationStart : 0;
    //console.log('⚡ Tempo de carregamento:', loadTime + 'ms');
    return loadTime;
}

// Inicializar
window.pageStartTime = Date.now();
//console.log('🟢 GTM Events v3 COMPLETAMENTE CARREGADO', new Date().toLocaleTimeString());

// Test com delay para timing
setTimeout(() => {
    //console.log('🧪 TEST - Tipo de calculadora:', getCurrentCalculatorType());
}, 100);