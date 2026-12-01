function letterToNumber(letter) {
    const values = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8
    };
    return values[letter.toUpperCase()] || 0;
}

function reduceToSingleDigit(number) {
    while (number > 9 && number !== 11 && number !== 22 && number !== 33) {
        number = number.toString().split('').reduce((sum, digit) => sum + parseInt(digit), 0);
    }
    return number;
}

function calculatePersonalNumerology() {
    //console.log('🎯 calculatePersonalNumerology iniciando...');
    
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const startTime = Date.now();
    
    /*console.log('📝 Datos ingresados:', {
        firstName: firstName.length > 0 ? 'SÍ' : 'NO',
        lastName: lastName.length > 0 ? 'SÍ' : 'NO'
    });*/
    
    // 🚨 TRACKING: Errores
    if (!firstName || !lastName) {
        //console.log('🚨 Error: Faltan nombres');
        if (typeof trackBusinessError !== 'undefined') trackBusinessError('missing_names_personal', 'medium');
        alert('Por favor, ingresa tu nombre y apellido completos');
        return;
    }

    const fullName = firstName + ' ' + lastName;

    try {
        //console.log('🔢 Calculando numerología personal...');
        
        // Calcular la suma de todas las letras
        let sum = 0;
        for (let char of fullName) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reducir a un solo dígito (excepto números maestros)
        const finalNumber = reduceToSingleDigit(sum);

        // Mostrar resultado
        document.getElementById('personalResultName').textContent = fullName;
        document.getElementById('personalNumerologyNumber').textContent = finalNumber;
        document.getElementById('personalMeaningContent').innerHTML = getPersonalMeaning(finalNumber);
        document.getElementById('personalResult').style.display = 'block';
        
        //console.log('✅ Cálculo de numerología personal completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personal_names', {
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
        
        //console.log('📊 Tracking de numerología personal enviado');
        
        // Scroll al resultado
        document.getElementById('personalResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('personal_names', 'calculation_failed');
        console.error('Error:', error);
        alert('Error en el cálculo. Intenta nuevamente.');
    }
}

function getPersonalMeaning(number) {
    const meanings = {
        1: {
            title: "El Líder Natural",
            description: "Eres una persona independiente y pionera. Tu destino es liderar e innovar, abriendo nuevos caminos para otros.",
            characteristics: [
                { label: "Personalidad", value: "Independiente, ambicioso, innovador" },
                { label: "Fortalezas", value: "Liderazgo, iniciativa, originalidad" },
                { label: "Carrera ideal", value: "Emprendimiento, dirección, innovación" },
                { label: "Desafíos", value: "Evitar el egoísmo y la impaciencia" }
            ],
            advice: "Tu misión es ser pionero y líder. No temas tomar la iniciativa y confía en tus instintos para abrir nuevos caminos.",
            compatibility: "Compatible con números 3, 5 y 9. Retos con 2 y 6.",
            career: "CEO, emprendedor, inventor, líder de equipo, consultor independiente."
        },
        2: {
            title: "El Diplomático Cooperativo",
            description: "Tu destino es crear armonía y cooperación. Eres el mediador natural que une a las personas y facilita la colaboración.",
            characteristics: [
                { label: "Personalidad", value: "Cooperativo, sensible, diplomático" },
                { label: "Fortalezas", value: "Mediación, trabajo en equipo, intuición" },
                { label: "Carrera ideal", value: "Recursos humanos, mediación, servicios" },
                { label: "Desafíos", value: "Evitar la indecisión y dependencia" }
            ],
            advice: "Tu don está en unir personas y crear armonía. Desarrolla tu capacidad de mediación y confía en tu intuición.",
            compatibility: "Compatible con números 4, 6 y 8. Retos con 1 y 5.",
            career: "Mediador, consejero, recursos humanos, trabajo social, psicólogo."
        },
        3: {
            title: "El Comunicador Creativo",
            description: "Tu destino es inspirar y comunicar. Posees un talento natural para la expresión creativa y la comunicación efectiva.",
            characteristics: [
                { label: "Personalidad", value: "Creativo, expresivo, optimista" },
                { label: "Fortalezas", value: "Comunicación, arte, inspiración" },
                { label: "Carrera ideal", value: "Arte, comunicación, entretenimiento" },
                { label: "Desafíos", value: "Evitar la dispersión y superficialidad" }
            ],
            advice: "Tu misión es inspirar a otros a través de tu creatividad. Desarrolla tus talentos artísticos y comunicativos.",
            compatibility: "Compatible con números 1, 5 y 7. Retos con 4 y 8.",
            career: "Artista, escritor, comunicador, actor, diseñador, marketing creativo."
        },
        4: {
            title: "El Constructor Sistemático",
            description: "Tu destino es construir estructuras sólidas y duraderas. Eres el fundamento sobre el cual otros pueden edificar sus sueños.",
            characteristics: [
                { label: "Personalidad", value: "Organizado, práctico, confiable" },
                { label: "Fortalezas", value: "Planificación, estabilidad, disciplina" },
                { label: "Carrera ideal", value: "Administración, construcción, finanzas" },
                { label: "Desafíos", value: "Evitar la rigidez y el pesimismo" }
            ],
            advice: "Tu misión es crear bases sólidas para el futuro. Tu dedicación y trabajo duro son tus mejores herramientas.",
            compatibility: "Compatible con números 2, 6 y 8. Retos con 3 y 5.",
            career: "Arquitecto, administrador, contador, ingeniero, gerente de operaciones."
        },
        5: {
            title: "El Aventurero Versátil",
            description: "Tu destino es explorar y experimentar. Eres el espíritu libre que trae cambio y nuevas perspectivas al mundo.",
            characteristics: [
                { label: "Personalidad", value: "Aventurero, versátil, curioso" },
                { label: "Fortalezas", value: "Adaptabilidad, libertad, experiencia" },
                { label: "Carrera ideal", value: "Viajes, ventas, investigación" },
                { label: "Desafíos", value: "Evitar la inconsistencia y la impulsividad" }
            ],
            advice: "Tu misión es explorar y traer nuevas experiencias. Abraza el cambio y usa tu versatilidad como fortaleza.",
            compatibility: "Compatible con números 1, 3 y 7. Retos con 2 y 4.",
            career: "Vendedor, viajero, investigador, periodista, consultor internacional."
        },
        6: {
            title: "El Cuidador Responsable",
            description: "Tu destino es nutrir y cuidar. Eres el corazón que une a las familias y comunidades con amor y responsabilidad.",
            characteristics: [
                { label: "Personalidad", value: "Cuidador, responsable, amoroso" },
                { label: "Fortalezas", value: "Servicio, familia, compasión" },
                { label: "Carrera ideal", value: "Salud, educación, servicios sociales" },
                { label: "Desafíos", value: "Evitar el control excesivo y el sacrificio" }
            ],
            advice: "Tu misión es cuidar y nutrir a otros. Tu capacidad de amar y servir es tu mayor regalo al mundo.",
            compatibility: "Compatible con números 2, 4 y 9. Retos con 1 y 5.",
            career: "Médico, maestro, enfermero, trabajador social, terapeuta familiar."
        },
        7: {
            title: "El Buscador Espiritual",
            description: "Tu destino es buscar la verdad y la sabiduría. Eres el investigador profundo que desentraña los misterios de la vida.",
            characteristics: [
                { label: "Personalidad", value: "Analítico, espiritual, investigador" },
                { label: "Fortalezas", value: "Análisis, intuición, sabiduría" },
                { label: "Carrera ideal", value: "Investigación, espiritualidad, análisis" },
                { label: "Desafíos", value: "Evitar el aislamiento y el pesimismo" }
            ],
            advice: "Tu misión es buscar la verdad profunda. Confía en tu intuición y desarrolla tu sabiduría interior.",
            compatibility: "Compatible con números 3, 5 y 9. Retos con 2 y 8.",
            career: "Investigador, filósofo, analista, terapeuta, científico, místico."
        },
        8: {
            title: "El Ejecutivo Ambicioso",
            description: "Tu destino es lograr el éxito material y liderar organizaciones. Eres el estratega que transforma visiones en realidades tangibles.",
            characteristics: [
                { label: "Personalidad", value: "Ambicioso, ejecutivo, material" },
                { label: "Fortalezas", value: "Liderazgo, organización, éxito" },
                { label: "Carrera ideal", value: "Negocios, finanzas, administración" },
                { label: "Desafíos", value: "Evitar la avaricia y el materialismo excesivo" }
            ],
            advice: "Tu misión es lograr el éxito material y liderar organizaciones. Usa tu poder para crear abundancia compartida.",
            compatibility: "Compatible con números 2, 4 y 6. Retos con 3 y 7.",
            career: "CEO, director financiero, empresario, banquero, ejecutivo de alto nivel."
        },
        9: {
            title: "El Humanitario Universal",
            description: "Tu destino es servir a la humanidad. Eres el alma generosa que trabaja por el bien común y la elevación de la conciencia.",
            characteristics: [
                { label: "Personalidad", value: "Humanitario, generoso, universal" },
                { label: "Fortalezas", value: "Compasión, servicio, visión amplia" },
                { label: "Carrera ideal", value: "Servicio social, arte, espiritualidad" },
                { label: "Desafíos", value: "Evitar el martirismo y la dispersión" }
            ],
            advice: "Tu misión es servir al bien común. Tu generosidad y visión amplia pueden transformar el mundo.",
            compatibility: "Compatible con números 6, 7 y otros 9. Retos con 4 y 8.",
            career: "Activista social, artista humanitario, sanador, líder espiritual, filántropo."
        },
        11: {
            title: "El Maestro Inspirador (Número Maestro)",
            description: "¡Número maestro! Tu destino es inspirar e iluminar. Posees una sensibilidad especial y la capacidad de elevar la conciencia colectiva.",
            characteristics: [
                { label: "Personalidad", value: "Inspirador, intuitivo, visionario" },
                { label: "Fortalezas", value: "Intuición, inspiración, liderazgo espiritual" },
                { label: "Carrera ideal", value: "Enseñanza espiritual, arte, sanación" },
                { label: "Desafíos", value: "Manejar la sensibilidad extrema" }
            ],
            advice: "Tu misión es ser un faro de luz para otros. Desarrolla tu intuición y comparte tu sabiduría interior.",
            compatibility: "Compatible con otros números maestros y el 2. Intensidad especial.",
            career: "Maestro espiritual, sanador, artista visionario, coach de vida, medium."
        },
        22: {
            title: "El Maestro Constructor (Número Maestro)",
            description: "¡Número maestro! Tu destino es materializar grandes visiones. Combinas la intuición espiritual con la capacidad práctica de construir.",
            characteristics: [
                { label: "Personalidad", value: "Visionario práctico, constructor, maestro" },
                { label: "Fortalezas", value: "Manifestación, construcción, liderazgo" },
                { label: "Carrera ideal", value: "Grandes proyectos, arquitectura, liderazgo" },
                { label: "Desafíos", value: "Manejar la presión de las grandes expectativas" }
            ],
            advice: "Tu misión es construir algo duradero que beneficie a muchos. Combina tu visión con acción práctica.",
            compatibility: "Compatible con números 4, 8 y otros maestros. Relaciones intensas.",
            career: "Arquitecto visionario, líder de grandes proyectos, constructor de imperios, innovador social."
        },
        33: {
            title: "El Maestro Sanador (Número Maestro)",
            description: "¡Número maestro! Tu destino es sanar y elevar. Posees una compasión extraordinaria y la capacidad de transformar vidas a través del amor.",
            characteristics: [
                { label: "Personalidad", value: "Sanador, compasivo, transformador" },
                { label: "Fortalezas", value: "Sanación, amor universal, transformación" },
                { label: "Carrera ideal", value: "Sanación, arte transformador, servicio" },
                { label: "Desafíos", value: "Evitar el agotamiento por dar demasiado" }
            ],
            advice: "Tu misión es sanar y transformar a través del amor. Cuida tu propia energía mientras sirves a otros.",
            compatibility: "Compatible con 6, 9 y otros maestros. Conexiones profundas y sanadoras.",
            career: "Sanador holístico, terapeuta transformacional, artista sanador, líder espiritual compasivo."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descripción:</strong> ${meaning.description}</p>
        <div class="characteristics">
    `;
    
    meaning.characteristics.forEach(char => {
        html += `
            <div class="char-item">
                <strong>${char.label}</strong>
                <span>${char.value}</span>
            </div>
        `;
    });
    
    html += `
        </div>
        <p style="margin-top: 15px; color: #4a5568;"><strong>Compatibilidad:</strong> ${meaning.compatibility}</p>
        <p style="margin-top: 10px; color: #4a5568;"><strong>Carreras ideales:</strong> ${meaning.career}</p>
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Tu misión:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Permitir calcular con Enter en ambos campos
document.getElementById('firstName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculatePersonalNumerology();
    }
});

document.getElementById('lastName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculatePersonalNumerology();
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
