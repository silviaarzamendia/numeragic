function letterToNumber(letter) {
    const values = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8
    };
    return values[letter.toUpperCase()] || 0;
}

function isConsonant(letter) {
    const vowels = ['A', 'E', 'I', 'O', 'U'];
    return !vowels.includes(letter.toUpperCase()) && letter.match(/[A-Za-z]/);
}

function reduceToSingleDigit(number) {
    while (number > 9 && number !== 11 && number !== 22 && number !== 33) {
        number = number.toString().split('').reduce((sum, digit) => sum + parseInt(digit), 0);
    }
    return number;
}

function calculatePersonalityNumber() {
    //console.log('🎯 calculatePersonalityNumber iniciando...');
    
    const firstName = document.getElementById('personalityFirstName').value.trim();
    const lastName = document.getElementById('personalityLastName').value.trim();
    const startTime = Date.now();
    
    /*console.log('📝 Datos ingresados:', {
        firstName: firstName.length > 0 ? 'SÍ' : 'NO',
        lastName: lastName.length > 0 ? 'SÍ' : 'NO'
    });*/
    
    // 🚨 TRACKING: Errores
    if (!firstName || !lastName) {
        //console.log('🚨 Error: Faltan nombres');
        if (typeof trackBusinessError !== 'undefined') {
            trackBusinessError('missing_names_personality', 'medium');
        }
        alert('Por favor, ingresa tu nombre y apellido completos');
        return;
    }

    const fullName = firstName + ' ' + lastName;
    let consonantsUsed = [];

    try {
        //console.log('🔢 Calculando número de personalidad...');
        
        // Calcular la suma de solo las consonantes
        let sum = 0;
        for (let char of fullName) {
            if (isConsonant(char)) {
                sum += letterToNumber(char);
                consonantsUsed.push(char.toUpperCase());
            }
        }

        // Reducir a un solo dígito (excepto números maestros)
        const finalNumber = reduceToSingleDigit(sum);

        // Mostrar resultado
        document.getElementById('personalityResultName').textContent = fullName;
        document.getElementById('personalityNumberDisplay').textContent = finalNumber;
        document.getElementById('personalityMeaningContent').innerHTML = getPersonalityMeaning(finalNumber, consonantsUsed);
        document.getElementById('personalityResult').style.display = 'block';
        
        //console.log('✅ Cálculo de número de personalidad completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personality', {
            'page_location': window.location.href,
            'language': 'es',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico
        if (typeof gtag !== 'undefined') {
            if (typeof gtag !== 'undefined') gtag('event', 'calculator_used', {

                'user_engagement': getUserEngagementLevel(),
                'adsense_value': calculateAdsenseValue(),
                'calculation_successful': true
            });
        }
        
        //console.log('📊 Tracking de número de personalidad enviado');
        
        // Scroll al resultado
        document.getElementById('personalityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('personality', 'calculation_failed');
        console.error('Error:', error);
        alert('Error en el cálculo. Intenta nuevamente.');
    }
}

function getPersonalityMeaning(number, consonants) {
    const meanings = {
        1: {
            title: "Personalidad del Líder",
            description: "Proyectas una imagen de liderazgo y confianza. Los demás te ven como alguien independiente, ambicioso y con autoridad natural.",
            firstImpression: "Fuerte, decidido, independiente y con presencia de liderazgo",
            socialMask: "Te presentas como alguien seguro de sí mismo, pionero y con iniciativa",
            strengths: "Carisma natural, presencia de comando, originalidad, determinación",
            style: "Directo, profesional, elegante pero funcional, con toques de innovación",
            magnetism: "Atraes a personas que buscan liderazgo y dirección clara",
            advice: "Tu imagen de liderago es natural. Úsa tu presencia para inspirar, no intimidar."
        },
        2: {
            title: "Personalidad del Diplomático",
            description: "Proyectas calma y armonía. Los demás te perciben como alguien cooperativo, sensible y fácil de abordar.",
            firstImpression: "Amable, accesible, colaborativo y pacífico",
            socialMask: "Te presentas como alguien que busca la armonía y evita los conflictos",
            strengths: "Empatía visible, capacidad de escucha, tacto social, sensibilidad",
            style: "Suave, armónico, colores calmados, elegancia discreta",
            magnetism: "Atraes a personas que buscan paz, comprensión y apoyo emocional",
            advice: "Tu don para crear armonía es evidente. No tengas miedo de mostrar tus opiniones también."
        },
        3: {
            title: "Personalidad del Comunicador",
            description: "Irradias alegría y creatividad. Los demás te ven como alguien expresivo, optimista y con gran energía comunicativa.",
            firstImpression: "Alegre, expresivo, creativo y socialmente brillante",
            socialMask: "Te presentas como alguien divertido, artístico y con gran capacidad de comunicación",
            strengths: "Carisma comunicativo, creatividad evidente, optimismo contagioso, humor",
            style: "Colorido, expresivo, artístico, con toques creativos y originales",
            magnetism: "Atraes a personas que buscan inspiración, diversión y expresión creativa",
            advice: "Tu alegría es magnética. Úsa tu expresividad para elevar el ánimo de otros."
        },
        4: {
            title: "Personalidad del Constructor",
            description: "Proyectas estabilidad y confiabilidad. Los demás te perciben como alguien organizado, práctico y en quien se puede confiar.",
            firstImpression: "Confiable, organizado, estable y muy trabajador",
            socialMask: "Te presentas como alguien metódico, responsable y con los pies en la tierra",
            strengths: "Confiabilidad evidente, organización natural, practicidad, persistencia",
            style: "Clásico, funcional, bien estructurado, calidad sobre cantidad",
            magnetism: "Atraes a personas que buscan estabilidad, seguridad y confianza",
            advice: "Tu imagen de solidez tranquiliza a otros. Permítete mostrar también tu lado más flexible."
        },
        5: {
            title: "Personalidad del Aventurero",
            description: "Irradias libertad y dinamismo. Los demás te ven como alguien versátil, aventurero y lleno de energía.",
            firstImpression: "Dinámico, libre, aventurero y lleno de historias interesantes",
            socialMask: "Te presentas como alguien independiente, curioso y con experiencias diversas",
            strengths: "Versatilidad evidente, energía contagiosa, adaptabilidad, experiencias variadas",
            style: "Casual pero sofisticado, cómodo para el movimiento, con toques internacionales",
            magnetism: "Atraes a personas que buscan aventura, libertad y nuevas experiencias",
            advice: "Tu energía es estimulante. Comparte tus experiencias para inspirar a otros a expandir sus horizontes."
        },
        6: {
            title: "Personalidad del Cuidador",
            description: "Proyectas calidez y responsabilidad. Los demás te perciben como alguien cariñoso, confiable y protector.",
            firstImpression: "Cálido, protector, responsable y con instinto maternal/paternal",
            socialMask: "Te presentas como alguien en quien se puede confiar para cuidar y apoyar",
            strengths: "Calidez natural, instinto protector, responsabilidad evidente, compasión",
            style: "Cálido, acogedor, familiar, con toques hogareños y confortables",
            magnetism: "Atraes a personas que buscan cuidado, apoyo y un ambiente seguro",
            advice: "Tu naturaleza cuidadora es reconfortante. Recuerda también cuidar de ti mismo."
        },
        7: {
            title: "Personalidad del Místico",
            description: "Proyectas misterio y profundidad. Los demás te perciben como alguien intelectual, reservado y con sabiduría interior.",
            firstImpression: "Misterioso, intelectual, profundo y con aire de sabiduría",
            socialMask: "Te presentas como alguien reflexivo, analítico y con conocimientos profundos",
            strengths: "Aura de sabiduría, profundidad evidente, intuición visible, originalidad intelectual",
            style: "Elegante pero único, con toques místicos o intelectuales, calidad refinada",
            magnetism: "Atraes a personas que buscan profundidad, sabiduría y conversaciones significativas",
            advice: "Tu aura de misterio intriga a otros. Comparte gradualmente tu sabiduría interior."
        },
        8: {
            title: "Personalidad del Ejecutivo",
            description: "Irradias éxito y autoridad. Los demás te ven como alguien poderoso, ambicioso y materialmente exitoso.",
            firstImpression: "Exitoso, poderoso, ambicioso y con presencia ejecutiva",
            socialMask: "Te presentas como alguien que ha logrado el éxito y maneja bien el poder",
            strengths: "Presencia de autoridad, éxito evidente, ambición visible, capacidad organizativa",
            style: "Ejecutivo elegante, marcas de prestigio, imagen de éxito y profesionalismo",
            magnetism: "Atraes a personas que buscan éxito, poder y oportunidades materiales",
            advice: "Tu imagen de éxito inspira respeto. Úsa tu autoridad para elevar a otros también."
        },
        9: {
            title: "Personalidad del Humanitario",
            description: "Proyectas compasión y sabiduría universal. Los demás te perciben como alguien generoso, sabio y con visión amplia.",
            firstImpression: "Compasivo, sabio, generoso y con perspectiva universal",
            socialMask: "Te presentas como alguien que se preocupa por el bien común y tiene visión amplia",
            strengths: "Compasión evidente, sabiduría natural, generosidad visible, perspectiva global",
            style: "Elegante pero accesible, con toques étnicos o universales, calidad consciente",
            magnetism: "Atraes a personas que buscan sabiduría, compasión y propósito superior",
            advice: "Tu compasión toca corazones. Canaliza tu generosidad de manera que también te nutra."
        },
        11: {
            title: "Personalidad del Maestro Inspirador",
            description: "¡Personalidad maestra! Irradias una energía especial e inspiradora. Los demás sienten tu sensibilidad extraordinaria y capacidad visionaria.",
            firstImpression: "Inspirador, sensible, visionario y con energía espiritual elevada",
            socialMask: "Te presentas como alguien con intuición excepcional y capacidad de inspirar",
            strengths: "Inspiración natural, sensibilidad extrema, intuición evidente, carisma espiritual",
            style: "Único y visionario, con toques artísticos o espirituales, elegancia inspiradora",
            magnetism: "Atraes a personas que buscan inspiración espiritual y despertar de conciencia",
            advice: "Tu energía inspiradora es un regalo. Aprende a proteger tu sensibilidad mientras compartes tu luz."
        },
        22: {
            title: "Personalidad del Maestro Constructor",
            description: "¡Personalidad maestra! Proyectas una combinación única de visión y practicidad. Los demás perciben tu capacidad de materializar grandes sueños.",
            firstImpression: "Visionario práctico, constructor de grandes proyectos, líder material-espiritual",
            socialMask: "Te presentas como alguien capaz de hacer realidad visiones grandiosas",
            strengths: "Visión práctica, capacidad de manifestación, liderazgo inspirado, construcción duradera",
            style: "Elegancia visionaria pero práctica, calidad excepcional, estilo constructor",
            magnetism: "Atraes a personas que buscan hacer realidad grandes visiones y proyectos duraderos",
            advice: "Tu capacidad de materializar visiones impresiona. Úsa este don para crear algo que perdure."
        },
        33: {
            title: "Personalidad del Maestro Sanador",
            description: "¡Personalidad maestra! Irradias amor incondicional y capacidad sanadora. Los demás sienten inmediatamente tu compasión transformadora.",
            firstImpression: "Sanador natural, amoroso incondicional, transformador compasivo",
            socialMask: "Te presentas como alguien con capacidad de sanar y transformar através del amor",
            strengths: "Amor irradiante, compasión transformadora, capacidad sanadora evidente, servicio natural",
            style: "Elegancia sanadora, colores suaves pero poderosos, presencia reconfortante",
            magnetism: "Atraes a personas que necesitan sanación, amor incondicional y transformación profunda",
            advice: "Tu presencia sanadora es un bálsamo para otros. Cuida tu propia energía mientras sanas al mundo."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descripción:</strong> ${meaning.description}</p>
        
        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Consonantes usadas: ${consonants.join(', ')}</h4>
        </div>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Tu Imagen Exterior:</h4>
            
            <p style="margin-bottom: 10px;"><strong style="color: #667eea;">👁️ Primera impresión:</strong> ${meaning.firstImpression}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #805ad5;">🎭 Máscara social:</strong> ${meaning.socialMask}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #38a169;">💪 Fortalezas aparentes:</strong> ${meaning.strengths}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #d69e2e;">👔 Estilo personal:</strong> ${meaning.style}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #e53e3e;">🧲 Magnetismo:</strong> ${meaning.magnetism}</p>
        </div>
        
        <p style="margin-top: 20px; font-style: italic; color: #667eea; background: #edf2f7; padding: 15px; border-radius: 8px;">
            <strong>Consejo para tu imagen:</strong> ${meaning.advice}
        </p>
    `;
    
    return html;
}

// Permitir calcular con Enter en ambos campos
document.getElementById('personalityFirstName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculatePersonalityNumber();
    }
});

document.getElementById('personalityLastName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculatePersonalityNumber();
    }
});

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
