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

function calculateNumerology() {
    //console.log('🎯 calculateNumerology iniciando...');
    
    const name = document.getElementById('companyName').value.trim();
    const startTime = Date.now();
    
    //console.log('📝 Nombre ingresado:', name.length > 0 ? 'SÍ' : 'NO');
    
    // 🚨 TRACKING: Error - Campo vacío
    if (!name) {
        //console.log('🚨 Error: Campo vacío');
        if (typeof trackBusinessError !== 'undefined') trackBusinessError('empty_input_business', 'medium');
        alert('Por favor, ingresa el nombre de tu empresa');
        return;
    }

    // 🚨 TRACKING: Error - Muy corto
    if (name.length < 2) {
        //console.log('🚨 Error: Nombre muy corto');
        if (typeof trackBusinessError !== 'undefined') trackBusinessError('input_too_short_business', 'low');
        alert('El nombre debe tener al menos 2 caracteres');
        return;
    }

    try {
        //console.log('🔢 Iniciando cálculo numerológico...');
        
        // Calcular la suma de todas las letras
        let sum = 0;
        for (let char of name) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reducir a un solo dígito (excepto números maestros)
        const finalNumber = reduceToSingleDigit(sum);
        
        //console.log('✅ Cálculo completado. Resultado:', finalNumber);

        // Mostrar resultado
        document.getElementById('resultName').textContent = name;
        document.getElementById('numerologyNumber').textContent = finalNumber;
        document.getElementById('meaningContent').innerHTML = getMeaning(finalNumber);
        document.getElementById('result').style.display = 'block';

        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal de conversión
        trackCalculatorUsage('business', {
            'page_location': window.location.href,
            'language': 'es',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico para resultado
        if (typeof gtag !== 'undefined') gtag('event', 'business_numerology_calculated', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        
        
        //console.log('📊 Tracking comercial enviado correctamente');
        
        // Scroll al resultado
        document.getElementById('result').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('business', 'calculation_failed');
        console.error('Error en cálculo:', error);
        alert('Error en el cálculo. Por favor, intenta nuevamente.');
    }
}

// FUNCIONES AUXILIARES PARA BUSINESS INTELLIGENCE





function getSessionValue() {
    const calculatorsUsed = parseInt(sessionStorage.getItem('calculators_used') || '0');
    const timeOnSite = getTimeOnPage();
    
    if (calculatorsUsed >= 3 && timeOnSite > 300) return 'premium';
    if (calculatorsUsed >= 2 && timeOnSite > 180) return 'high';
    if (calculatorsUsed >= 1 && timeOnSite > 60) return 'medium';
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

function getMeaning(number) {
    const meanings = {
        1: {
            title: "El Líder Pionero",
            description: "Tu empresa tiene una energía de liderazgo excepcional. Es perfecta para ser pionera en su industria.",
            characteristics: [
                { label: "Fortalezas", value: "Liderazgo, innovación, independencia" },
                { label: "Tipo de negocio", value: "Startups, tecnología, consultoría, emprendimientos innovadores" },
                { label: "Energía", value: "Dinámica y emprendedora" },
                { label: "Potencial", value: "Muy alto para liderar mercados" },
                { label: "Colores para tu marca", value: getColorsForNumber(1) }
            ],
            advice: "Tu empresa o emprendimiento está destinado a ser número uno en su campo. Enfócate en la innovación y no temas tomar riesgos calculados."
        },
        2: {
            title: "El Colaborador Diplomático",
            description: "Tu empresa vibra con energía de cooperación y diplomacia. Excelente para negocios que requieren trabajo en equipo.",
            characteristics: [
                { label: "Fortalezas", value: "Cooperación, diplomacia, sensibilidad" },
                { label: "Tipo de negocio", value: "Servicios, relaciones públicas, mediación" },
                { label: "Energía", value: "Colaborativa y armoniosa" },
                { label: "Potencial", value: "Excelente para sociedades y alianzas" },
                { label: "Colores para tu marca", value: getColorsForNumber(2) }
            ],
            advice: "El éxito llegará través de la colaboración. Busca socios estratégicos y enfócate en las relaciones humanas."
        },
        3: {
            title: "El Comunicador Creativo",
            description: "Tu empresa está llena de creatividad y capacidad comunicativa. Perfecta para industrias creativas y de comunicación.",
            characteristics: [
                { label: "Fortalezas", value: "Creatividad, comunicación, optimismo" },
                { label: "Tipo de negocio", value: "Medios, arte, entretenimiento, marketing" },
                { label: "Energía", value: "Creativa y expresiva" },
                { label: "Potencial", value: "Alto para inspirar y entretener" },
                { label: "Colores para tu marca", value: getColorsForNumber(3) }
            ],
            advice: "Usa tu creatividad para destacar. La comunicación efectiva será tu ventaja competitiva principal."
        },
        4: {
            title: "El Constructor Sistemático",
            description: "Tu empresa tiene energía de estabilidad y construcción sólida. Ideal para negocios que requieren estructura y paciencia.",
            characteristics: [
                { label: "Fortalezas", value: "Estabilidad, metodología, perseverancia" },
                { label: "Tipo de negocio", value: "Construcción, manufactura, finanzas" },
                { label: "Energía", value: "Estable y confiable" },
                { label: "Potencial", value: "Excelente para crecimiento sostenido" },
                { label: "Colores para tu marca", value: getColorsForNumber(4) }
            ],
            advice: "La constancia será tu éxito. Construye bases sólidas y mantén la disciplina en tus procesos."
        },
        5: {
            title: "El Aventurero Dinámico",
            description: "Tu empresa vibra con energía de libertad y cambio. Perfecta para emprendimientos dinámicos y en constante evolución.",
            characteristics: [
                { label: "Fortalezas", value: "Adaptabilidad, libertad, innovación" },
                { label: "Tipo de negocio", value: "Tecnología, viajes, emprendimientos digitales, startups disruptivas" },
                { label: "Energía", value: "Libre y adaptable" },
                { label: "Potencial", value: "Excelente para mercados cambiantes" },
                { label: "Colores para tu marca", value: getColorsForNumber(5) }
            ],
            advice: "Tu emprendimiento prosperará con la versatilidad. Mantente flexible y aprovecha las nuevas oportunidades del mercado."
        },
        6: {
            title: "El Cuidador Responsable",
            description: "Tu empresa tiene energía de servicio y responsabilidad. Excelente para negocios centrados en el cuidado y la familia.",
            characteristics: [
                { label: "Fortalezas", value: "Responsabilidad, cuidado, armonía" },
                { label: "Tipo de negocio", value: "Salud, educación, servicios familiares" },
                { label: "Energía", value: "Nutritiva y protectora" },
                { label: "Potencial", value: "Alto para generar confianza y lealtad" },
                { label: "Colores para tu marca", value: getColorsForNumber(6) }
            ],
            advice: "El servicio genuino será tu éxito. Enfócate en cuidar y nutrir a tus clientes como familia."
        },
        7: {
            title: "El Investigador Sabio",
            description: "Tu empresa vibra con energía de sabiduría y análisis profundo. Perfecta para investigación y especialización.",
            characteristics: [
                { label: "Fortalezas", value: "Sabiduría, análisis, especialización" },
                { label: "Tipo de negocio", value: "Investigación, consultoría, tecnología" },
                { label: "Energía", value: "Analítica y especializada" },
                { label: "Potencial", value: "Excelente para nichos especializados" },
                { label: "Colores para tu marca", value: getColorsForNumber(7) }
            ],
            advice: "La especialización será tu ventaja. Enfócate en ser el experto en tu campo específico."
        },
        8: {
            title: "El Magnate del Éxito",
            description: "Tu empresa tiene energía de poder y éxito material. Perfecta para grandes logros financieros y empresariales.",
            characteristics: [
                { label: "Fortalezas", value: "Poder, éxito material, organización" },
                { label: "Tipo de negocio", value: "Finanzas, bienes raíces, corporaciones" },
                { label: "Energía", value: "Poderosa y ambiciosa" },
                { label: "Potencial", value: "Muy alto para éxito financiero" },
                { label: "Colores para tu marca", value: getColorsForNumber(8) }
            ],
            advice: "El éxito material está en tu destino. Mantén la integridad mientras construyes tu imperio."
        },
        9: {
            title: "El Humanitario Visionario",
            description: "Tu empresa vibra con energía humanitaria y visión global. Perfecta para causar impacto positivo en el mundo.",
            characteristics: [
                { label: "Fortalezas", value: "Humanitarismo, visión global, generosidad" },
                { label: "Tipo de negocio", value: "ONGs, educación global, sostenibilidad" },
                { label: "Energía", value: "Humanitaria y visionaria" },
                { label: "Potencial", value: "Alto para impacto social positivo" },
                { label: "Colores para tu marca", value: getColorsForNumber(9) }
            ],
            advice: "Tu misión trasciende el dinero. Enfócate en cómo tu empresa puede mejorar el mundo."
        },
        11: {
            title: "El Visionario Iluminado (Número Maestro)",
            description: "Tu empresa tiene energía de iluminación e inspiración. Potencial para liderar transformaciones importantes.",
            characteristics: [
                { label: "Fortalezas", value: "Iluminación, inspiración, intuición" },
                { label: "Tipo de negocio", value: "Innovación, espiritualidad, liderazgo" },
                { label: "Energía", value: "Inspiradora e intuitiva" },
                { label: "Potencial", value: "Extraordinario para transformar industrias" },
                { label: "Colores para tu marca", value: getColorsForNumber(11) }
            ],
            advice: "Tu empresa puede iluminar nuevos caminos. Confía en tu intuición y lidera con el ejemplo."
        },
        22: {
            title: "El Constructor Maestro (Número Maestro)",
            description: "Tu empresa combina visión con capacidad práctica. Potencial para construir algo duradero y significativo.",
            characteristics: [
                { label: "Fortalezas", value: "Visión práctica, construcción masiva, liderazgo" },
                { label: "Tipo de negocio", value: "Grandes proyectos, infraestructura, tecnología" },
                { label: "Energía", value: "Visionaria y práctica" },
                { label: "Potencial", value: "Extraordinario para proyectos masivos" },
                { label: "Colores para tu marca", value: getColorsForNumber(22) }
            ],
            advice: "Puedes construir algo que perdure generaciones. Piensa en grande pero mantén los pies en la tierra."
        },
        33: {
            title: "El Maestro Sanador (Número Maestro)",
            description: "Tu empresa tiene energía de sanación y servicio universal. Potencial de impacto transformador.",
            characteristics: [
                { label: "Fortalezas", value: "Sanación, servicio universal, compasión" },
                { label: "Tipo de negocio", value: "Salud, bienestar, transformación" },
                { label: "Energía", value: "Sanadora y transformadora" },
                { label: "Potencial", value: "Extraordinario para cambio positivo" },
                { label: "Colores para tu marca", value: getColorsForNumber(33) }
            ],
            advice: "Tu empresa puede sanar y transformar vidas. El servicio desinteresado será tu camino al éxito."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descripción:</strong> ${meaning.description}</p>
        <div class="characteristics">
    `;
    
meaning.characteristics.forEach(char => {
    if (char.label === "Colores para tu marca") {
        html += `
            <div class="char-item colors-wide" style="display: block;">
                <strong>${char.label}</strong>
                <div style="margin-top: 10px;">${char.value}</div>
            </div>
        `;
    } else {
        html += `
            <div class="char-item">
                <strong>${char.label}</strong>
                <span>${char.value}</span>
            </div>
        `;
    }
});
    
    html += `
        </div>
       
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Consejo:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Permitir calcular con Enter
document.addEventListener('DOMContentLoaded', function() {
    //console.log('🔧 Configurando listener de Enter para numerología...');
    
    const input = document.getElementById('companyName');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                //console.log('⌨️ Enter presionado, calculando...');
                calculateNumerology();
            }
        });
        //console.log('✅ Listener de Enter configurado');
    } else {
        //console.log('⚠️ Input companyName no encontrado');
    }
});
// FUNCIONES FALTANTES
function getUserEngagementLevel() {
    const timeOnPage = getTimeOnPage();
    const scrollPercent = getScrollPercentage();
    
    if (timeOnPage > 120 && scrollPercent > 50) return 'high';
    if (timeOnPage > 60 && scrollPercent > 25) return 'medium';
    return 'low';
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
function getColorsForNumber(number) {
    const colorData = {
        1: {
            colors: ['#FF4444', '#2E86AB', '#A23B72'],
            names: ['Rojo líder', 'Azul confianza', 'Magenta innovador'],
            explanation: 'Colores que reflejan tu liderazgo natural y energía pionera.'
        },
        2: {
            colors: ['#67B7DC', '#E8F4FD', '#45B7D1'],
            names: ['Azul armonía', 'Celeste suave', 'Turquesa equilibrio'], 
            explanation: 'Tonos que transmiten colaboración y diplomacia.'
        },
        3: {
            colors: ['#FFB800', '#FF6B35', '#F7931E'],
            names: ['Amarillo creativo', 'Naranja expresivo', 'Dorado comunicativo'],
            explanation: 'Colores vibrantes que estimulan la creatividad y comunicación.'
        },
        4: {
            colors: ['#2F4858', '#8B4513', '#556B2F'],
            names: ['Azul sólido', 'Marrón tierra', 'Verde estable'],
            explanation: 'Colores que proyectan estabilidad y confianza.'
        },
        5: {
            colors: ['#FF6B35', '#17A2B8', '#FFC107'],
            names: ['Naranja dinámico', 'Turquesa aventura', 'Amarillo energía'],
            explanation: 'Colores que reflejan tu energía dinámica y adaptable.'
        },
        6: {
            colors: ['#28A745', '#FF69B4', '#CD853F'],
            names: ['Verde cuidado', 'Rosa servicio', 'Beige calidez'],
            explanation: 'Colores que transmiten cuidado y responsabilidad.'
        },
        7: {
            colors: ['#6F42C1', '#4A90E2', '#708090'],
            names: ['Violeta místico', 'Azul sabiduría', 'Gris plateado'],
            explanation: 'Tonos que reflejan profundidad y conocimiento.'
        },
        8: {
            colors: ['#1C1C1C', '#FFD700', '#B8860B'],
            names: ['Negro poder', 'Dorado éxito', 'Bronce autoridad'],
            explanation: 'Colores que proyectan autoridad y éxito material.'
        },
        9: {
            colors: ['#DC3545', '#8A2BE2', '#4B0082'],
            names: ['Rojo pasión', 'Violeta visión', 'Índigo sabiduría'],
            explanation: 'Colores que expresan idealismo y visión global.'
        }
    };
    
    const data = colorData[number] || colorData[5];
    
    return `
        <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
            ${data.colors.map((color, index) => 
                `<div style="text-align: center; min-width: 80px;">
                    <div style="width: 50px; height: 50px; background-color: ${color}; border-radius: 6px; margin: 0 auto 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"></div>
                    <div style="font-size: 0.8em; font-weight: 500; margin-bottom: 2px;">${data.names[index]}</div>
                    <div style="font-size: 0.7em; color: #666; font-family: monospace;">${color}</div>
                </div>`
            ).join('')}
        </div>
        <p style="font-size: 0.9em; color: #555; font-style: italic; margin-top: 10px; text-align: center;">${data.explanation}</p>
    `;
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
