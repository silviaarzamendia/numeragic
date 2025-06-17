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

function calculateLuckyNumbers() {
    //console.log('🎯 calculateLuckyNumbers iniciando...');
    
    const name = document.getElementById('luckyName').value.trim();
    const day = parseInt(document.getElementById('luckyDay').value);
    const month = parseInt(document.getElementById('luckyMonth').value);
    const year = parseInt(document.getElementById('luckyYear').value);
    const startTime = Date.now();
    
    /*console.log('📝 Datos ingresados:', {
        name: name.length > 0 ? 'SÍ' : 'NO',
        day: day || 'NO',
        month: month || 'NO', 
        year: year || 'NO'
    });*/
    
    // 🚨 TRACKING: Errores
    if (!name || !day || !month || !year) {
        //console.log('🚨 Error: Campos incompletos');
        trackBusinessError('incomplete_lucky_numbers_form', 'medium');
        alert('Por favor, completa todos los campos');
        return;
    }

    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        //console.log('🚨 Error: Fecha inválida');
        trackBusinessError('invalid_date_lucky_numbers', 'low');
        alert('Por favor, ingresa una fecha válida');
        return;
    }

    try {
        //console.log('🔢 Calculando números de la suerte...');
        
        // Tu código original de cálculo...
        const destinyNumber = calculateDestinyNumber(name);
        const lifePathNumber = calculateLifePathNumber(day, month, year);
        const personalityNumber = calculatePersonalityNumber(name);
        const luckyNumbers = generateLuckyNumbers(destinyNumber, lifePathNumber, personalityNumber, day, month, year);
        
        // Mostrar resultado original...
        document.getElementById('luckyResultName').textContent = name;
        document.getElementById('mainLuckyNumbers').textContent = luckyNumbers.main.join(' - ');
        document.getElementById('luckyMeaningContent').innerHTML = getLuckyNumbersMeaning(luckyNumbers, destinyNumber, lifePathNumber);
        document.getElementById('luckyResult').style.display = 'block';
        
        //console.log('✅ Cálculo completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('lucky_numbers', {
            'page_location': window.location.href,
            'language': 'es',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico
        gtag('event', 'lucky_numbers_calculated', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        //console.log('📊 Tracking enviado correctamente');
        
        // Scroll al resultado
        document.getElementById('luckyResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('lucky_numbers', 'calculation_failed');
        console.error('Error:', error);
        alert('Error en el cálculo. Intenta nuevamente.');
    }
}

function calculateDestinyNumber(name) {
    let sum = 0;
    for (let char of name) {
        if (char.match(/[A-Za-z]/)) {
            sum += letterToNumber(char);
        }
    }
    return reduceToSingleDigit(sum);
}

function calculateLifePathNumber(day, month, year) {
    const reducedDay = reduceToSingleDigit(day);
    const reducedMonth = reduceToSingleDigit(month);
    const reducedYear = reduceToSingleDigit(year);
    const totalSum = reducedDay + reducedMonth + reducedYear;
    return reduceToSingleDigit(totalSum);
}

function calculatePersonalityNumber(name) {
    let sum = 0;
    for (let char of name) {
        if (isConsonant(char)) {
            sum += letterToNumber(char);
        }
    }
    return reduceToSingleDigit(sum);
}

function generateLuckyNumbers(destiny, lifePath, personality, day, month, year) {
    const numbers = {
        main: [],
        power: destiny,
        abundance: [],
        harmony: [],
        action: [],
        favorableDays: []
    };
    
    // Números principales (5 números más importantes)
    numbers.main = [
        destiny,
        lifePath,
        personality,
        reduceToSingleDigit(day + month),
        reduceToSingleDigit(destiny + lifePath)
    ];
    
    // Eliminar duplicados y ordenar
    numbers.main = [...new Set(numbers.main)].sort((a, b) => a - b);
    
    // Si tenemos menos de 5, agregar más basados en combinaciones
    while (numbers.main.length < 5) {
        const newNum = reduceToSingleDigit(numbers.main[0] + numbers.main[numbers.main.length - 1] + numbers.main.length);
        if (!numbers.main.includes(newNum)) {
            numbers.main.push(newNum);
        } else {
            numbers.main.push(reduceToSingleDigit(newNum + 1));
        }
    }
    
    numbers.main = numbers.main.slice(0, 5).sort((a, b) => a - b);
    
    // Números de abundancia (para dinero y éxito material)
    numbers.abundance = [
        reduceToSingleDigit(destiny * 2),
        reduceToSingleDigit(lifePath + 8), // 8 es el número del éxito material
        reduceToSingleDigit(day + month + 1), // 1 es el número del liderazgo
        reduceToSingleDigit(destiny + lifePath + personality)
    ];
    numbers.abundance = [...new Set(numbers.abundance)].slice(0, 3);
    
    // Números de armonía (para relaciones y amor)
    numbers.harmony = [
        reduceToSingleDigit(personality + 2), // 2 es el número de la cooperación
        reduceToSingleDigit(destiny + 6), // 6 es el número del amor
        reduceToSingleDigit(month + 9) // 9 es el número universal
    ];
    numbers.harmony = [...new Set(numbers.harmony)].slice(0, 3);
    
    // Números de acción (para nuevos comienzos)
    numbers.action = [
        reduceToSingleDigit(lifePath + 1), // 1 es el número de nuevos comienzos
        reduceToSingleDigit(destiny + 3), // 3 es el número de la creatividad
        reduceToSingleDigit(day + 5) // 5 es el número del cambio
    ];
    numbers.action = [...new Set(numbers.action)].slice(0, 3);
    
    // Días favorables del mes
    numbers.favorableDays = [
        day,
        reduceToSingleDigit(destiny),
        reduceToSingleDigit(lifePath),
        reduceToSingleDigit(day + destiny),
        reduceToSingleDigit(month + lifePath)
    ];
    numbers.favorableDays = [...new Set(numbers.favorableDays)].filter(d => d <= 31).slice(0, 5);
    
    return numbers;
}

function getLuckyNumbersMeaning(luckyNumbers, destiny, lifePath) {
    const powerMeaning = getPowerNumberMeaning(luckyNumbers.power);
    
    let html = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #fff5f5; padding: 20px; border-radius: 12px; border-left: 4px solid #e53e3e;">
                <h4 style="color: #e53e3e; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🎯</span> Número de Poder
                </h4>
                <div style="font-size: 2em; font-weight: bold; color: #e53e3e; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.power}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">${powerMeaning}</p>
            </div>
            
            <div style="background: #f0fff4; padding: 20px; border-radius: 12px; border-left: 4px solid #38a169;">
                <h4 style="color: #38a169; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">💰</span> Números de Abundancia
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #38a169; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.abundance.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para finanzas, inversiones y éxito material</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #fef5e7; padding: 20px; border-radius: 12px; border-left: 4px solid #d69e2e;">
                <h4 style="color: #d69e2e; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">❤️</span> Números de Armonía
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #d69e2e; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.harmony.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para amor, relaciones y asuntos del corazón</p>
            </div>
            
            <div style="background: #e6fffa; padding: 20px; border-radius: 12px; border-left: 4px solid #319795;">
                <h4 style="color: #319795; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🚀</span> Números de Acción
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #319795; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.action.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para nuevos proyectos y decisiones importantes</p>
            </div>
        </div>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 12px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h4 style="color: #667eea; margin-bottom: 15px; display: flex; align-items: center;">
                <span style="margin-right: 8px;">📅</span> Días Favorables del Mes
            </h4>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                ${luckyNumbers.favorableDays.map(day => 
                    `<div style="background: #667eea; color: white; padding: 8px 12px; border-radius: 8px; font-weight: bold;">${day}</div>`
                ).join('')}
            </div>
            <p style="color: #4a5568; margin-top: 15px; text-align: center; font-size: 0.9em;">
                Estos días del mes son especialmente favorables para ti
            </p>
        </div>
        
        <div style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 25px; border-radius: 15px; margin: 25px 0; color: white;">
            <h4 style="color: white; margin-bottom: 15px; text-align: center;">✨ Cómo Usar tus Números de la Suerte</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9em; color: white">
                <div>
                    <p style="color: white"><strong>🎲 Para Lotería:</strong> Usa tus números principales o combínalos con números de abundancia</p>
                    <p style="color: white"><strong>🏠 Direcciones:</strong> Busca casas u oficinas que sumen a uno de tus números principales</p>
                    <p style="color: white"><strong>📞 Códigos:</strong> Incorpora tus números de poder en contraseñas importantes</p>
                </div>
                <div>
                    <p style="color: white"><strong>💼 Negocios:</strong> Lanza proyectos en días favorables usando números de acción</p>
                    <p style="color: white"><strong>💕 Amor:</strong> Usa números de armonía para fechas especiales y decisiones románticas</p>
                    <p style="color: white"><strong>💰 Finanzas:</strong> Considera números de abundancia para inversiones importantes</p>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

function getPowerNumberMeaning(number) {
    const meanings = {
        1: "Liderazgo y nuevos comienzos. Úsalo para iniciar proyectos importantes.",
        2: "Cooperación y diplomacia. Perfecto para asociaciones y trabajos en equipo.",
        3: "Creatividad y comunicación. Ideal para expresión artística y social.",
        4: "Estabilidad y construcción. Excelente para inversiones y bases sólidas.",
        5: "Libertad y aventura. Úsalo para cambios importantes y nuevas experiencias.",
        6: "Amor y responsabilidad. Perfecto para familia, hogar y cuidado de otros.",
        7: "Sabiduría e intuición. Ideal para decisiones importantes y búsqueda espiritual.",
        8: "Éxito material y poder. Excelente para negocios y logros financieros.",
        9: "Servicio universal y sabiduría. Perfecto para causas humanitarias y ayuda.",
        11: "Inspiración e intuición elevada. Úsalo para decisiones visionarias importantes.",
        22: "Manifestación de grandes visiones. Ideal para proyectos ambiciosos y duraderos.",
        33: "Amor universal y sanación. Perfecto para servicio desinteresado y transformación."
    };
    
    return meanings[number] || "Número especial con energía única para tu crecimiento personal.";
}

// Estilos adicionales para formulario
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('#luckyName, #luckyDay, #luckyMonth, #luckyYear');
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
        gtag('event', 'calculator_used', {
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
        gtag('event', 'calculator_error', {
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