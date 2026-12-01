function reduceToSingleDigit(number) {
    while (number > 9 && number !== 11 && number !== 22 && number !== 33) {
        number = number.toString().split('').reduce((sum, digit) => sum + parseInt(digit), 0);
    }
    return number;
}

function calculateLifePath() {
    //console.log('🎯 calculateLifePath iniciando...');
    
    const day = parseInt(document.getElementById('birthDay').value);
    const month = parseInt(document.getElementById('birthMonth').value);
    const year = parseInt(document.getElementById('birthYear').value);
    const startTime = Date.now();
    
    /*console.log('📝 Datos ingresados:', {
        day: day || 'NO',
        month: month || 'NO',
        year: year || 'NO'
    });*/
    
    // 🚨 TRACKING: Errores
    if (!day || !month || !year) {
        //console.log('🚨 Error: Fecha incompleta');
        if (typeof trackBusinessError !== 'undefined') trackBusinessError('incomplete_date_life_path', 'medium');
        alert('Por favor, completa toda tu fecha de nacimiento');
        return;
    }

    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        //console.log('🚨 Error: Fecha inválida');
        if (typeof trackBusinessError !== 'undefined') trackBusinessError('invalid_date_life_path', 'low');
        alert('Por favor, ingresa una fecha válida');
        return;
    }

    try {
        //console.log('🔢 Calculando número de vida...');
        
        // Reducir cada componente por separado
        const reducedDay = reduceToSingleDigit(day);
        const reducedMonth = reduceToSingleDigit(month);
        const reducedYear = reduceToSingleDigit(year);
        
        // Sumar los componentes reducidos
        const sum = reducedDay + reducedMonth + reducedYear;
        const finalNumber = reduceToSingleDigit(sum);

        // Formatear fecha para mostrar
        const monthNames = ["", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                           "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        const formattedDate = `${day} de ${monthNames[month]} de ${year}`;

        // Mostrar resultado
        document.getElementById('lifePathDate').textContent = formattedDate;
        document.getElementById('lifePathNumber').textContent = finalNumber;
        document.getElementById('lifePathMeaningContent').innerHTML = getLifePathMeaning(finalNumber);
        document.getElementById('lifePathResult').style.display = 'block';
        
        //console.log('✅ Cálculo de número de vida completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('life_path', {
            'page_location': window.location.href,
            'language': 'es',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico
        if (typeof gtag !== 'undefined') gtag('event', 'calculator_used', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        //console.log('📊 Tracking de número de vida enviado');
        
        // Scroll al resultado
        document.getElementById('lifePathResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('life_path', 'calculation_failed');
        console.error('Error:', error);
        alert('Error en el cálculo. Intenta nuevamente.');
    }
}

function getLifePathMeaning(number) {
    const meanings = {
        1: {
            title: "El Camino del Pionero",
            description: "Tu camino de vida está marcado por el liderazgo y la innovación. Viniste a aprender a ser independiente y a liderar con confianza.",
            lessons: "Desarrollar independencia, liderazgo natural, y la capacidad de iniciar proyectos",
            challenges: "Superar el egoísmo, la impaciencia, y la tendencia a ser demasiado dominante",
            opportunities: "Emprendimiento, liderazgo, innovación, y abrir nuevos caminos",
            evolution: "De dependiente a líder, de seguidor a pionero",
            advice: "Confía en tus instintos y no temas tomar la iniciativa. Tu propósito es liderar e inspirar a otros a través del ejemplo."
        },
        2: {
            title: "El Camino del Cooperador",
            description: "Tu camino se centra en la cooperación y la diplomacia. Viniste a aprender el valor de trabajar en equipo y crear armonía.",
            lessons: "Desarrollar cooperación, diplomacia, y sensibilidad hacia otros",
            challenges: "Superar la indecisión, la dependencia excesiva, y la falta de confianza",
            opportunities: "Mediación, trabajo en equipo, colaboraciones, y crear paz",
            evolution: "De conflictivo a pacificador, de individualista a colaborador",
            advice: "Tu fuerza está en la unión con otros. Desarrolla tu intuición y aprende a mediar conflictos."
        },
        3: {
            title: "El Camino del Comunicador",
            description: "Tu camino está lleno de creatividad y expresión. Viniste a aprender a comunicarte con alegría y inspirar a otros.",
            lessons: "Desarrollar creatividad, comunicación efectiva, y expresión personal auténtica",
            challenges: "Superar la dispersión, la superficialidad, y la tendencia a la crítica",
            opportunities: "Arte, comunicación, entretenimiento, y inspirar alegría en otros",
            evolution: "De callado a expresivo, de pesimista a optimista",
            advice: "Usa tu creatividad para inspirar. Tu don es traer alegría y belleza al mundo a través de la expresión."
        },
        4: {
            title: "El Camino del Constructor",
            description: "Tu camino requiere disciplina y trabajo duro. Viniste a aprender a construir bases sólidas para el futuro.",
            lessons: "Desarrollar disciplina, organización, y la capacidad de construir algo duradero",
            challenges: "Superar la rigidez, el pesimismo, y la resistencia al cambio",
            opportunities: "Construcción, administración, y crear sistemas estables",
            evolution: "De caótico a organizado, de impaciente a perseverante",
            advice: "Tu éxito viene del trabajo constante y metódico. Construye paso a paso hacia tus metas."
        },
        5: {
            title: "El Camino del Explorador",
            description: "Tu camino está lleno de aventuras y cambios. Viniste a aprender sobre la libertad y la experiencia diversa.",
            lessons: "Desarrollar adaptabilidad, libertad responsable, y amplitud de experiencias",
            challenges: "Superar la inquietud, la impulsividad, y la tendencia a escapar",
            opportunities: "Viajes, ventas, comunicación, y traer cambios positivos",
            evolution: "De restringido a libre, de temeroso a aventurero",
            advice: "Abraza el cambio como tu aliado. Tu misión es experimentar la vida en toda su diversidad."
        },
        6: {
            title: "El Camino del Cuidador",
            description: "Tu camino se centra en el servicio y la responsabilidad. Viniste a aprender sobre el amor incondicional y el cuidado.",
            lessons: "Desarrollar responsabilidad, servicio amoroso, y cuidado por la familia y comunidad",
            challenges: "Superar el control excesivo, el martirismo, y la tendencia a sacrificarse demasiado",
            opportunities: "Cuidado de otros, sanación, educación, y crear armonía familiar",
            evolution: "De egoísta a servicial, de indiferente a amoroso",
            advice: "Tu propósito es nutrir y cuidar. Aprende a dar amor sin perder tu propia identidad."
        },
        7: {
            title: "El Camino del Buscador",
            description: "Tu camino es de introspección y búsqueda espiritual. Viniste a aprender sobre la sabiduría interior y la verdad.",
            lessons: "Desarrollar intuición, análisis profundo, y conexión espiritual",
            challenges: "Superar el aislamiento, el escepticismo excesivo, y la tendencia a la soledad",
            opportunities: "Investigación, enseñanza espiritual, análisis, y búsqueda de la verdad",
            evolution: "De superficial a profundo, de materialista a espiritual",
            advice: "Confía en tu intuición y busca la verdad interior. Tu sabiduría puede iluminar a muchos."
        },
        8: {
            title: "El Camino del Ejecutivo",
            description: "Tu camino se centra en el logro material y el poder. Viniste a aprender sobre el éxito responsable y la autoridad.",
            lessons: "Desarrollar liderazgo ejecutivo, manejo del poder, y éxito material ético",
            challenges: "Superar la avaricia, el materialismo excesivo, y el abuso de poder",
            opportunities: "Negocios, finanzas, liderazgo organizacional, y crear abundancia",
            evolution: "De pobre a próspero, de subordinado a líder",
            advice: "Usa tu poder para el bien común. El éxito verdadero incluye elevar a otros contigo."
        },
        9: {
            title: "El Camino del Humanitario",
            description: "Tu camino se centra en el servicio universal. Viniste a aprender sobre la compasión y el servicio desinteresado.",
            lessons: "Desarrollar compasión universal, servicio desinteresado, y sabiduría espiritual",
            challenges: "Superar el martyrismo, la dispersión de energía, y las desilusiones",
            opportunities: "Servicio humanitario, arte universal, sanación, y liderazgo espiritual",
            evolution: "De egoísta a altruista, de local a universal",
            advice: "Tu misión es servir al bien mayor. Tu generosidad puede transformar el mundo."
        },
        11: {
            title: "El Camino del Maestro Inspirador",
            description: "¡Camino maestro! Tu sendero es de inspiración espiritual y liderazgo visionario. Viniste a elevar la conciencia colectiva.",
            lessons: "Desarrollar intuición extrema, liderazgo espiritual, e inspiración para otros",
            challenges: "Manejar la hipersensibilidad, las altas expectativas, y la presión espiritual",
            opportunities: "Enseñanza espiritual, sanación, arte visionario, y guía intuitiva",
            evolution: "De sensible a visionario, de confundido a iluminado",
            advice: "Tu sensibilidad es tu don. Canaliza tu intuición para inspirar y guiar a otros hacia la luz."
        },
        22: {
            title: "El Camino del Maestro Constructor",
            description: "¡Camino maestro! Tu sendero combina visión espiritual con capacidad práctica. Viniste a materializar grandes sueños.",
            lessons: "Desarrollar la capacidad de manifestar visiones, liderazgo práctico-espiritual",
            challenges: "Manejar la presión de las grandes expectativas y responsabilidades",
            opportunities: "Grandes proyectos, liderazgo visionario, construcción de legados duraderos",
            evolution: "De soñador a realizador, de visionario a constructor",
            advice: "Tienes el poder de hacer realidad grandes visiones. Combina tu intuición con acción práctica."
        },
        33: {
            title: "El Camino del Maestro Sanador",
            description: "¡Camino maestro! Tu sendero es de sanación universal y amor incondicional. Viniste a sanar el mundo a través del amor.",
            lessons: "Desarrollar amor universal, capacidad de sanación, y servicio compasivo",
            challenges: "Evitar el agotamiento por dar demasiado y manejar el dolor del mundo",
            opportunities: "Sanación holística, transformación através del amor, liderazgo compasivo",
            evolution: "De herido a sanador, de temeroso a amoroso",
            advice: "Tu amor tiene poder sanador. Aprende a cuidarte mientras sanas a otros con tu compasión infinita."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descripción:</strong> ${meaning.description}</p>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Tu Camino de Vida en Detalle:</h4>
            
            <p style="margin-bottom: 10px;"><strong style="color: #667eea;">🎯 Lecciones principales:</strong> ${meaning.lessons}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #e53e3e;">⚡ Desafíos a superar:</strong> ${meaning.challenges}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #38a169;">🌟 Oportunidades:</strong> ${meaning.opportunities}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #805ad5;">🚀 Evolución espiritual:</strong> ${meaning.evolution}</p>
        </div>
        
        <p style="margin-top: 20px; font-style: italic; color: #667eea; background: #edf2f7; padding: 15px; border-radius: 8px;">
            <strong>Mensaje para tu camino:</strong> ${meaning.advice}
        </p>
    `;
    
    return html;
}

// Permitir calcular con Enter en los campos
document.getElementById('birthDay').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculateLifePath();
    }
});

document.getElementById('birthYear').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculateLifePath();
    }
});

// Estilo para el select
document.getElementById('birthMonth').style.cssText = `
    width: 100%;
    max-width: 400px;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 1.1em;
    background: white;
    color: #2d3748;
`;

// Estilo para los inputs de número
document.getElementById('birthDay').style.cssText = `
    width: 100%;
    max-width: 400px;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 1.1em;
    text-align: center;
`;

document.getElementById('birthYear').style.cssText = `
    width: 100%;
    max-width: 400px;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 1.1em;
    text-align: center;
`;

// FUNCIONES AUXILIARES PARA BUSINESS INTELLIGENCE


function getSessionValue() {
    const calculatorsUsed = parseInt(sessionStorage.getItem('calculators_used') || '0');
    const timeOnSite = getTimeOnPage();
    
    if (calculatorsUsed >= 3 && timeOnSite > 300) return 'premium';
    if (calculatorsUsed >= 2 && timeOnSite > 180) return 'high';
    if (calculatorsUsed >= 1 && timeOnSite > 60) return 'medium';
    return 'low';
}

function getUserEngagementLevel() {
    const timeOnPage = getTimeOnPage();
    const scrollPercent = getScrollPercentage();
    
    if (timeOnPage > 120 && scrollPercent > 50) return 'high';
    if (timeOnPage > 60 && scrollPercent > 25) return 'medium';
    return 'low';
}

function calculateAdsenseValue() {
    const factors = {
        timeOnPage: getTimeOnPage() > 120,
        multipleCalculations: parseInt(sessionStorage.getItem('calculators_used') || '0') > 1,
        deepScroll: getScrollPercentage() > 50,
        highEngagement: getUserEngagementLevel() === 'high'
    };
    
    const score = Object.values(factors).filter(Boolean).length;
    
    if (score >= 3) return 'premium';
    if (score >= 2) return 'high';
    return 'standard';
}

// AGREGAR AL FINAL DEL ARCHIVO:
function trackCalculatorUsage(calculatorType, data) {
    if (typeof gtag !== 'undefined') {
        if (typeof gtag !== 'undefined') gtag('event', 'calculator_used', {
            'calculator_type': calculatorType,
            'page_location': data.page_location || window.location.href,
            'language': data.language || 'es',
            'session_calculator_count': data.session_calculator_count || 1,
            'user_type': data.user_type || 'visitor',
            'device_category': data.device_category || 'desktop'
        });
    }
}

function trackCalculatorError(calculatorType, errorType) {
    if (typeof gtag !== 'undefined') {
        if (typeof gtag !== 'undefined') gtag('event', 'calculator_error', {
            'calculator_type': calculatorType,
            'error_type': errorType,
            'page_location': window.location.href,
            'language': 'es'
        });
    }
}

function getSessionCalculatorCount() {
    let count = sessionStorage.getItem('calculator_count') || 0;
    count = parseInt(count) + 1;
    sessionStorage.setItem('calculator_count', count);
    return count;
}

function getUserType() {
    const calculatorCount = sessionStorage.getItem('calculator_count') || 0;
    if (calculatorCount > 3) return 'engaged';
    if (calculatorCount > 1) return 'returning';
    return 'new';
}

function getDeviceCategory() {
    const width = window.innerWidth;
    if (width <= 768) return 'mobile';
    if (width <= 1024) return 'tablet';
    return 'desktop';
}
function getTimeOnPage() {
    if (typeof window.pageLoadTime === 'undefined') {
        window.pageLoadTime = Date.now();
    }
    return Math.floor((Date.now() - window.pageLoadTime) / 1000);
}

function getScrollPercentage() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    return scrollHeight > 0 ? Math.round((scrollTop / scrollHeight) * 100) : 0;
}
