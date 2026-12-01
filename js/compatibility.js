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

function calculateNumberByType(name, type, day, month, year) {
    switch(type) {
        case 'destino':
            let sum = 0;
            for (let char of name) {
                if (char.match(/[A-Za-z]/)) {
                    sum += letterToNumber(char);
                }
            }
            return reduceToSingleDigit(sum);
            
        case 'vida':
            if (!day || !month || !year) return null;
            const reducedDay = reduceToSingleDigit(day);
            const reducedMonth = reduceToSingleDigit(month);
            const reducedYear = reduceToSingleDigit(year);
            const totalSum = reducedDay + reducedMonth + reducedYear;
            return reduceToSingleDigit(totalSum);
            
        case 'personalidad':
            let consonantSum = 0;
            for (let char of name) {
                if (isConsonant(char)) {
                    consonantSum += letterToNumber(char);
                }
            }
            return reduceToSingleDigit(consonantSum);
            
        default:
            return null;
    }
}

function calculateCompatibility() {
    //console.log('🎯 calculateCompatibility iniciando...');
    
    const person1Name = document.getElementById('person1Name').value.trim();
    const person1Type = document.getElementById('person1Type').value;
    const person2Name = document.getElementById('person2Name').value.trim();
    const person2Type = document.getElementById('person2Type').value;
    const startTime = Date.now();
    
    /*console.log('📝 Datos ingresados:', {
        person1: person1Name.length > 0 ? 'SÍ' : 'NO',
        person2: person2Name.length > 0 ? 'SÍ' : 'NO',
        type1: person1Type,
        type2: person2Type
    });*/
    
    // 🚨 TRACKING: Errores
    if (!person1Name || !person2Name) {
        //console.log('🚨 Error: Faltan nombres');
        trackCalculatorError('compatibility', 'calculation_failed');
        alert('Por favor, ingresa ambos nombres');
        return;
    }
    
    // Obtener datos adicionales si es necesario
    const person1Day = parseInt(document.getElementById('person1Day').value);
    const person1Month = parseInt(document.getElementById('person1Month').value);
    const person1Year = parseInt(document.getElementById('person1Year').value);
    
    const person2Day = parseInt(document.getElementById('person2Day').value);
    const person2Month = parseInt(document.getElementById('person2Month').value);
    const person2Year = parseInt(document.getElementById('person2Year').value);
    
    try {
        //console.log('🔢 Calculando compatibilidad...');
        
        // Calcular números (tu código original)
        const number1 = calculateNumberByType(person1Name, person1Type, person1Day, person1Month, person1Year);
        const number2 = calculateNumberByType(person2Name, person2Type, person2Day, person2Month, person2Year);
        
        if (number1 === null || number2 === null) {
            trackCalculatorError('compatibility', 'calculation_failed');
            alert('Por favor, completa todos los campos requeridos');
            return;
        }
        
        // Mostrar resultado (tu código original)
        document.getElementById('compatibilityNames').textContent = `${person1Name} y ${person2Name}`;
        document.getElementById('number1Display').textContent = number1;
        document.getElementById('number2Display').textContent = number2;
        
        const typeNames = {
            'destino': 'Número de Destino',
            'vida': 'Número de Vida', 
            'personalidad': 'Número de Personalidad'
        };
        
        
        
        document.getElementById('compatibilityMeaning').innerHTML = getCompatibilityMeaning(number1, number2, person1Name, person2Name);
        document.getElementById('compatibilityResult').style.display = 'block';
        
        //console.log('✅ Cálculo de compatibilidad completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        
        
      
        
        //console.log('📊 Tracking de compatibilidad enviado');
        
        // Scroll al resultado
        document.getElementById('compatibilityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        console.error('Error:', error);
        alert('Error en el cálculo. Intenta nuevamente.');
    }
}

// FUNCIONES AUXILIARES ADICIONALES
function getCompatibilityLevel(num1, num2) {
    const diff = Math.abs(num1 - num2);
    if (diff === 0) return 'perfect';
    if (diff <= 2) return 'high';
    if (diff <= 4) return 'medium';
    return 'low';
}

function isMasterNumber(number) {
    return [11, 22, 33].includes(number);
}

function getCompatibilityMeaning(num1, num2, name1, name2) {
    const compatibilityData = {
        // Número 1 compatibilidades
        "1-1": { score: 85, level: "Muy buena", description: "Dos líderes naturales que se entienden perfectamente", challenges: "Pueden competir por el liderazgo", strengths: "Ambición compartida, independencia mutua, respeto por la iniciativa" },
        "1-2": { score: 70, level: "Buena", description: "El líder y el cooperador se complementan bien", challenges: "Diferencias en estilos de toma de decisiones", strengths: "Uno lidera, el otro apoya diplomáticamente" },
        "1-3": { score: 88, level: "Muy buena", description: "Liderazgo + creatividad = combinación poderosa", challenges: "El 3 puede distraerse de los objetivos del 1", strengths: "Innovación práctica, comunicación efectiva" },
        "1-4": { score: 65, level: "Buena", description: "Visión + estructura = potencial de éxito", challenges: "Ritmos diferentes: rápido vs. metódico", strengths: "El 1 inspira, el 4 construye sistemáticamente" },
        "1-5": { score: 82, level: "Muy buena", description: "Aventura y liderazgo en perfecta sintonía", challenges: "Ambos pueden ser impacientes con la rutina", strengths: "Dinamismo, adaptabilidad, espíritu pionero" },
        "1-6": { score: 58, level: "Moderada", description: "El líder independiente vs. el cuidador responsable", challenges: "Conflicto entre libertad y responsabilidad", strengths: "Balance entre ambición y cuidado" },
        "1-7": { score: 72, level: "Buena", description: "Liderazgo práctico + sabiduría profunda", challenges: "Diferentes formas de abordar los problemas", strengths: "Decisiones informadas, visión estratégica" },
        "1-8": { score: 90, level: "Excelente", description: "Dos números de poder que se potencian", challenges: "Pueden ser demasiado competitivos", strengths: "Ambición material, liderazgo ejecutivo compartido" },
        "1-9": { score: 76, level: "Muy buena", description: "Liderazgo personal + visión humanitaria", challenges: "Prioridades diferentes: personal vs. universal", strengths: "Impacto positivo amplificado" },
        
        // Número 2 compatibilidades
        "2-2": { score: 92, level: "Excelente", description: "Armonía perfecta entre dos almas cooperativas", challenges: "Pueden evitar confrontaciones necesarias", strengths: "Comprensión mutua, paz, diplomacia natural" },
        "2-3": { score: 85, level: "Muy buena", description: "Sensibilidad + creatividad = belleza pura", challenges: "Ambos pueden ser emocionalmente variables", strengths: "Inspiración artística, comunicación empática" },
        "2-4": { score: 88, level: "Muy buena", description: "Cooperación + estabilidad = base sólida", challenges: "El 2 puede sentirse limitado por la rigidez del 4", strengths: "Construcción armoniosa, trabajo en equipo eficaz" },
        "2-5": { score: 62, level: "Buena", description: "Estabilidad emocional vs. libertad aventurera", challenges: "Necesidades diferentes de seguridad vs. cambio", strengths: "El 2 tranquiliza, el 5 aventura" },
        "2-6": { score: 95, level: "Excelente", description: "Dos corazones cuidadores en perfecta sintonía", challenges: "Pueden descuidar sus propias necesidades", strengths: "Amor incondicional, servicio mutuo, familia ideal" },
        "2-7": { score: 78, level: "Muy buena", description: "Intuición emocional + sabiduría espiritual", challenges: "El 7 puede ser demasiado reservado para el 2", strengths: "Conexión profunda, comprensión intuitiva" },
        "2-8": { score: 70, level: "Buena", description: "Sensibilidad + poder ejecutivo", challenges: "Diferentes valores: emocionales vs. materiales", strengths: "El 2 humaniza al 8, el 8 da estructura al 2" },
        "2-9": { score: 87, level: "Muy buena", description: "Cooperación + humanitarismo universal", challenges: "El 9 puede estar demasiado enfocado globalmente", strengths: "Servicio conjunto, compasión amplificada" },
        
        // Más compatibilidades
        "3-3": { score: 83, level: "Muy buena", description: "Doble creatividad y alegría desbordante", challenges: "Pueden dispersarse y no concretar proyectos", strengths: "Inspiración mutua, diversión garantizada" },
        "3-4": { score: 65, level: "Buena", description: "Creatividad vs. estructura", challenges: "Ritmos diferentes", strengths: "El 3 inspira, el 4 materializa" },
        "3-5": { score: 91, level: "Excelente", description: "Creatividad + aventura = vida emocionante", challenges: "Pueden evitar responsabilidades", strengths: "Versatilidad y experiencias ricas" },
        "3-6": { score: 80, level: "Muy buena", description: "Expresión + cuidado", challenges: "El 6 puede ser protector", strengths: "Arte con propósito" },
        "3-7": { score: 74, level: "Buena", description: "Expresión + reflexión", challenges: "Necesidades sociales diferentes", strengths: "Comunicación profunda" },
        "3-8": { score: 77, level: "Muy buena", description: "Creatividad + éxito", challenges: "Valores diferentes", strengths: "Arte comercial exitoso" },
        "3-9": { score: 86, level: "Muy buena", description: "Expresión + mensaje universal", challenges: "Profundidad vs. ligereza", strengths: "Arte que inspira" },
        
        "4-4": { score: 89, level: "Muy buena", description: "Doble estabilidad y construcción sólida", challenges: "Pueden ser demasiado rígidos", strengths: "Confiabilidad absoluta, construcción metódica" },
        "4-5": { score: 55, level: "Moderada", description: "Estabilidad vs. cambio", challenges: "Filosofías opuestas", strengths: "Balance entre base y flexibilidad" },
        "4-6": { score: 93, level: "Excelente", description: "Estabilidad + responsabilidad = familia perfecta", challenges: "Pueden ser conservadores", strengths: "Hogar sólido" },
        "4-7": { score: 81, level: "Muy buena", description: "Estructura + sabiduría", challenges: "Práctico vs. teórico", strengths: "Decisiones fundamentadas" },
        "4-8": { score: 87, level: "Muy buena", description: "Construcción + éxito = imperio", challenges: "Materialismo excesivo", strengths: "Éxito sostenible" },
        "4-9": { score: 68, level: "Buena", description: "Practicidad + idealismo", challenges: "Concreto vs. abstracto", strengths: "Servicio organizado" },
        
        "5-5": { score: 88, level: "Muy buena", description: "Doble libertad y aventura", challenges: "Evitan compromisos", strengths: "Experiencias ricas" },
        "5-6": { score: 63, level: "Buena", description: "Libertad vs. responsabilidad", challenges: "Volar vs. anidar", strengths: "Balance aventura-hogar" },
        "5-7": { score: 79, level: "Muy buena", description: "Exploración + búsqueda", challenges: "Activa vs. contemplativa", strengths: "Sabiduría experiencial" },
        "5-8": { score: 72, level: "Buena", description: "Versatilidad + ambición", challenges: "Resistencia a estructura", strengths: "Éxito dinámico" },
        "5-9": { score: 84, level: "Muy buena", description: "Experiencia + visión universal", challenges: "Personal vs. universal", strengths: "Impacto global" },
        
        "6-6": { score: 91, level: "Excelente", description: "Doble amor y cuidado", challenges: "Descuidan otros aspectos", strengths: "Hogar perfecto" },
        "6-7": { score: 75, level: "Muy buena", description: "Cuidado + sabiduría", challenges: "El 7 necesita espacio", strengths: "Amor consciente" },
        "6-8": { score: 78, level: "Muy buena", description: "Responsabilidad + éxito", challenges: "Familia vs. carrera", strengths: "Estabilidad próspera" },
        "6-9": { score: 89, level: "Muy buena", description: "Cuidado + servicio universal", challenges: "Familia vs. mundo", strengths: "Servicio amplificado" },
        
        "7-7": { score: 86, level: "Muy buena", description: "Doble búsqueda espiritual", challenges: "Aislamiento excesivo", strengths: "Comprensión profunda" },
        "7-8": { score: 67, level: "Buena", description: "Sabiduría vs. éxito material", challenges: "Valores diferentes", strengths: "Éxito consciente" },
        "7-9": { score: 92, level: "Excelente", description: "Sabiduría + compasión universal", challenges: "Demasiado idealistas", strengths: "Sabiduría compasiva" },
        
        "8-8": { score: 84, level: "Muy buena", description: "Doble poder y ambición", challenges: "Competencia excesiva", strengths: "Éxito amplificado" },
        "8-9": { score: 71, level: "Buena", description: "Éxito + servicio humanitario", challenges: "Personal vs. universal", strengths: "Filantropía efectiva" },
        
        "9-9": { score: 88, level: "Muy buena", description: "Doble servicio universal", challenges: "Descuidan lo personal", strengths: "Impacto mundial" },
        
        // Números maestros
        "1-11": { score: 85, level: "Muy buena", description: "Liderazgo + inspiración", challenges: "Sensibilidad diferente", strengths: "Liderazgo inspirado" },
        "2-11": { score: 94, level: "Excelente", description: "Cooperación + inspiración", challenges: "Hipersensibilidad", strengths: "Intuición amplificada" },
        "11-11": { score: 87, level: "Muy buena", description: "Doble inspiración", challenges: "Sobrecarga energética", strengths: "Conexión telepática" },
        "1-22": { score: 88, level: "Muy buena", description: "Liderazgo + manifestación", challenges: "Expectativas altas", strengths: "Visión práctica" },
        "4-22": { score: 95, level: "Excelente", description: "Estructura + visión maestra", challenges: "Presión por perfección", strengths: "Construcción visionaria" },
        "6-33": { score: 92, level: "Excelente", description: "Cuidado + amor universal", challenges: "Agotamiento por dar", strengths: "Amor sanador" },
        "9-33": { score: 96, level: "Excelente", description: "Servicio + amor universal", challenges: "Intensidad emocional", strengths: "Transformación mundial" }
    };

    // Crear clave para buscar compatibilidad (orden no importa)
    const key1 = `${num1}-${num2}`;
    const key2 = `${num2}-${num1}`;
    
    let compatibility = compatibilityData[key1] || compatibilityData[key2];
    
    // Si no hay datos específicos, calcular compatibilidad básica
    if (!compatibility) {
        const score = calculateBasicCompatibility(num1, num2);
        compatibility = getBasicCompatibility(score);
    }
    
    const scoreColor = getScoreColor(compatibility.score);
    
    let html = `
        <div style="text-align: center; margin-bottom: 25px;">
            <div style="background: ${scoreColor}; color: white; padding: 15px 30px; border-radius: 25px; display: inline-block; font-size: 1.2em; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                ${compatibility.score}% - Compatibilidad ${compatibility.level}
            </div>
        </div>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 12px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px; text-align: center;">Análisis de Compatibilidad</h4>
            <p style="font-size: 1.1em; color: #4a5568; margin-bottom: 15px; text-align: center;">
                <strong>${compatibility.description}</strong>
            </p>
        </div>
        
         <div class="compatibility-results-grid">
            <div style="background: #e6fffa; padding: 20px; border-radius: 10px; border-left: 4px solid #38a169;">
                <h5 style="color: #38a169; margin-bottom: 10px; font-size: 1.1em;">💪 Fortalezas de la Relación</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.strengths}</p>
            </div>
            
            <div style="background: #fff5f5; padding: 20px; border-radius: 10px; border-left: 4px solid #e53e3e;">
                <h5 style="color: #e53e3e; margin-bottom: 10px; font-size: 1.1em;">⚠️ Desafíos a Trabajar</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.challenges}</p>
            </div>
        </div>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 10px; margin: 20px 0;">
            <h5 style="color: #667eea; margin-bottom: 15px; text-align: center;">💡 Consejos para Mejorar la Relación</h5>
            <div style="color: #4a5568; line-height: 1.6;">
                ${getCompatibilityAdvice(num1, num2, compatibility.level)}
            </div>
        </div>
    `;
    
    return html;
}

function calculateBasicCompatibility(num1, num2) {
    const diff = Math.abs(num1 - num2);
    if (diff === 0) return 85;
    if (diff === 1 || diff === 2) return 75;
    if (diff === 3 || diff === 4) return 65;
    return 55;
}

function getBasicCompatibility(score) {
    if (score >= 80) return { score, level: "Muy buena", description: "Números con buena afinidad natural", challenges: "Pequeñas diferencias en enfoque", strengths: "Comprensión mutua y objetivos similares" };
    if (score >= 65) return { score, level: "Buena", description: "Compatibilidad que requiere trabajo mutuo", challenges: "Diferentes formas de ver la vida", strengths: "Crecimiento mutuo y aprendizaje" };
    return { score, level: "Moderada", description: "Relación que necesita esfuerzo consciente", challenges: "Diferencias significativas de perspectiva", strengths: "Oportunidad de crecimiento y balance" };
}

function getScoreColor(score) {
    if (score >= 90) return '#38a169';
    if (score >= 75) return '#68d391';
    if (score >= 60) return '#4fd1c7';
    if (score >= 45) return '#f6e05e';
    if (score >= 30) return '#fc8181';
    return '#e53e3e';
}

function getCompatibilityAdvice(num1, num2, level) {
    const advice = {
        "Excelente": `
            <p>• <strong>Celebren su conexión natural:</strong> Tienen una compatibilidad excepcional que es un regalo raro.</p>
            <p>• <strong>Mantengan la individualidad:</strong> Aunque se entiendan bien, cada uno debe conservar su identidad única.</p>
            <p>• <strong>Crezcan juntos:</strong> Usen esta armonía como base para alcanzar metas mayores.</p>
        `,
        "Muy buena": `
            <p>• <strong>Trabajen las pequeñas diferencias:</strong> Su compatibilidad es alta, solo necesitan ajustes menores.</p>
            <p>• <strong>Comuniquen abiertamente:</strong> Hablen sobre las expectativas y necesidades de cada uno.</p>
            <p>• <strong>Apoyen los sueños mutuos:</strong> Son un gran equipo cuando se apoyan conscientemente.</p>
        `,
        "Buena": `
            <p>• <strong>Inviertan en comprensión mutua:</strong> Dediquen tiempo a entender las perspectivas del otro.</p>
            <p>• <strong>Celebren las diferencias:</strong> Lo que los hace diferentes puede ser su mayor fortaleza.</p>
            <p>• <strong>Desarrollen paciencia:</strong> Las mejores relaciones requieren tiempo y dedicación para florecer.</p>
        `,
        "Moderada": `
            <p>• <strong>Trabajen conscientemente:</strong> Esta relación necesita esfuerzo intencional de ambas partes.</p>
            <p>• <strong>Busquen puntos en común:</strong> Enfóquense en los valores y metas que comparten.</p>
            <p>• <strong>Practiquen la empatía:</strong> Tomen tiempo para entender realmente la perspectiva del otro.</p>
        `
    };
    
    return advice[level] || advice["Moderada"];
}

// Event listeners para mostrar/ocultar campos de fecha
document.getElementById('person1Type').addEventListener('change', function() {
    const dateFields = document.getElementById('person1DateFields');
    dateFields.style.display = this.value === 'vida' ? 'block' : 'none';
});

document.getElementById('person2Type').addEventListener('change', function() {
    const dateFields = document.getElementById('person2DateFields');
    dateFields.style.display = this.value === 'vida' ? 'block' : 'none';
});

// Estilos adicionales para los campos de entrada
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[type="text"], input[type="number"], select');
    inputs.forEach(input => {
        input.style.cssText = `
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        `;
    });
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
