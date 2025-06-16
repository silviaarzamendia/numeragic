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
    console.log('🎯 calculateNumerology iniciando...');
    
    const name = document.getElementById('companyName').value.trim();
    const startTime = Date.now();
    
    console.log('📝 Nombre ingresado:', name.length > 0 ? 'SÍ' : 'NO');
    
    // 🚨 TRACKING: Error - Campo vacío
    if (!name) {
        console.log('🚨 Error: Campo vacío');
        trackBusinessError('empty_input_business', 'medium');
        alert('Please enter your company name');
        return;
    }

    // 🚨 TRACKING: Error - Muy corto
    if (name.length < 2) {
        console.log('🚨 Error: Nombre muy corto');
        trackBusinessError('input_too_short_business', 'low');
        alert('The name must have at least 2 characters');
        return;
    }

    try {
        console.log('🔢 Iniciando cálculo numerológico...');
        
        // Calculate the sum of all letters
        let sum = 0;
        for (let char of name) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reduce to a single digit (except master numbers)
        const finalNumber = reduceToSingleDigit(sum);
        
        console.log('✅ Cálculo completado. Resultado:', finalNumber);

        // Show result
        document.getElementById('resultName').textContent = name;
        document.getElementById('numerologyNumber').textContent = finalNumber;
        document.getElementById('meaningContent').innerHTML = getMeaning(finalNumber);
        document.getElementById('result').style.display = 'block';

        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        console.log('📊 Enviando tracking comercial...');
        
        // Evento principal de conversión
        trackCalculatorUsage('business', {
            // Datos para AdSense optimization
            'input_length_category': categorizeLength(name.length),
            'input_language': detectLanguage(name),
            'has_numbers': /\d/.test(name),
            'has_special_chars': /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(name),
            'calculation_duration_ms': calculationTime,
            
            // Datos para SEO y UX
            'result_type': categorizeNumber(finalNumber),
            'session_value': getSessionValue(),
            
            // Business metrics
            'conversion_value': 1,
            'user_satisfaction_proxy': calculationTime < 1000 ? 'fast' : 'slow'
        });
        
        // Evento específico para resultado
        gtag('event', 'business_numerology_calculated', {
            'result_category': categorizeNumber(finalNumber),
            'input_complexity': getInputComplexity(name),
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        // Track contenido premium (números maestros)
        if ([11, 22, 33].includes(finalNumber)) {
            console.log('🌟 Número maestro detectado!');
            gtag('event', 'premium_content_viewed', {
                'content_type': 'master_number_business',
                'premium_value': 'high',
                'calculator_type': 'business'
            });
        }
        
        console.log('📊 Tracking comercial enviado correctamente');
        
        // Scroll to result
        document.getElementById('result').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        console.log('🚨 Error en cálculo:', error);
        trackBusinessError('calculation_failed_business', 'high');
        console.error('Error en cálculo:', error);
        alert('Calculation error. Please try again.');
    }
}

function getMeaning(number) {
    const meanings = {
        1: {
            title: "The Innovative Leader",
            description: "Your company has the energy of leadership and innovation. It's perfect for being a pioneer in its industry.",
            characteristics: [
                { label: "Strengths", value: "Leadership, innovation, independence" },
                { label: "Business type", value: "Startups, technology, consulting" },
                { label: "Energy", value: "Dynamic and entrepreneurial" },
                { label: "Potential", value: "Very high for market leadership" }
            ],
            advice: "This company is destined to be number one in its field. Focus on innovation and don't be afraid to take calculated risks."
        },
        2: {
            title: "The Diplomatic Collaborator",
            description: "Your company vibrates with energy of cooperation and diplomacy. Excellent for businesses that require teamwork.",
            characteristics: [
                { label: "Strengths", value: "Cooperation, diplomacy, sensitivity" },
                { label: "Business type", value: "Services, mediation, partnerships" },
                { label: "Energy", value: "Harmonious and collaborative" },
                { label: "Potential", value: "Excellent for strategic alliances" }
            ],
            advice: "Leverage the collaborative energy. Partnerships and joint ventures will be key to your success."
        },
        3: {
            title: "The Creative Communicator",
            description: "Your company has extraordinary creative and communicative energy. Perfect for creative industries.",
            characteristics: [
                { label: "Strengths", value: "Creativity, communication, optimism" },
                { label: "Business type", value: "Marketing, arts, entertainment" },
                { label: "Energy", value: "Joyful and expressive" },
                { label: "Potential", value: "High in creative industries" }
            ],
            advice: "Your company will shine in marketing and communication. Creativity will be your key differentiator."
        },
        4: {
            title: "The Stable Builder",
            description: "Your company emanates stability and reliability. Ideal for businesses that require solidity and trust.",
            characteristics: [
                { label: "Strengths", value: "Stability, organization, reliability" },
                { label: "Business type", value: "Construction, finance, manufacturing" },
                { label: "Energy", value: "Solid and trustworthy" },
                { label: "Potential", value: "Excellent for sustained growth" }
            ],
            advice: "Build on solid foundations. Trust and quality will be your best marketing tools."
        },
        5: {
            title: "The Dynamic Adventurer",
            description: "Your company vibrates with energy of freedom and change. Perfect for dynamic and evolving industries.",
            characteristics: [
                { label: "Strengths", value: "Adaptability, freedom, dynamism" },
                { label: "Business type", value: "Travel, technology, commerce" },
                { label: "Energy", value: "Versatile and adaptable" },
                { label: "Potential", value: "High in changing markets" }
            ],
            advice: "Stay flexible and adaptable. Market changes will be opportunities for you."
        },
        6: {
            title: "The Responsible Caregiver",
            description: "Your company has energy of service and responsibility. Excellent for businesses focused on wellbeing.",
            characteristics: [
                { label: "Strengths", value: "Responsibility, care, service" },
                { label: "Business type", value: "Health, education, family" },
                { label: "Energy", value: "Nurturing and protective" },
                { label: "Potential", value: "Very high in human services" }
            ],
            advice: "Focus on customer service and social responsibility. Your company can make a real difference."
        },
        7: {
            title: "The Specialized Analyst",
            description: "Your company vibrates with energy of analysis and specialization. Ideal for specific niches and technical expertise.",
            characteristics: [
                { label: "Strengths", value: "Analysis, specialization, precision" },
                { label: "Business type", value: "Research, technology, consulting" },
                { label: "Energy", value: "Analytical and specialized" },
                { label: "Potential", value: "Excellent in specific niches" }
            ],
            advice: "Become the expert in your industry. Deep specialization will be your competitive advantage."
        },
        8: {
            title: "The Success Magnate",
            description: "Your company has energy of material success and achievements. Perfect for generating abundance and recognition.",
            characteristics: [
                { label: "Strengths", value: "Material success, authority, achievements" },
                { label: "Business type", value: "Finance, real estate, corporate" },
                { label: "Energy", value: "Powerful and ambitious" },
                { label: "Potential", value: "Very high for great achievements" }
            ],
            advice: "Think big. Your company has potential for significant material achievements and recognition."
        },
        9: {
            title: "The Humanitarian Visionary",
            description: "Your company vibrates with energy of universal service and broad vision. Ideal for positive social impact.",
            characteristics: [
                { label: "Strengths", value: "Universal vision, service, compassion" },
                { label: "Business type", value: "NGOs, social impact, global" },
                { label: "Energy", value: "Inspiring and universal" },
                { label: "Potential", value: "High for global impact" }
            ],
            advice: "Your company can have a positive impact on the world. Focus on long-term vision and common good."
        },
        11: {
            title: "The Inspiring Master (Master Number)",
            description: "Master number! Your company has energy of inspiration and spiritual mastery. Potential for visionary leadership.",
            characteristics: [
                { label: "Strengths", value: "Inspiration, intuition, spiritual leadership" },
                { label: "Business type", value: "Coaching, spirituality, innovation" },
                { label: "Energy", value: "Inspirational and visionary" },
                { label: "Potential", value: "Extraordinary for inspiring changes" }
            ],
            advice: "Your company can inspire and transform entire industries. Trust your intuition and unique vision."
        },
        22: {
            title: "The Master Builder (Master Number)",
            description: "Master number! Your company combines vision with materialization ability. Potential to build something lasting.",
            characteristics: [
                { label: "Strengths", value: "Practical vision, construction, materialization" },
                { label: "Business type", value: "Large projects, infrastructure" },
                { label: "Energy", value: "Visionary and practical" },
                { label: "Potential", value: "Extraordinary for great achievements" }
            ],
            advice: "Your company can build something that endures over time. Combine your vision with practical action."
        },
        33: {
            title: "The Master Healer (Master Number)",
            description: "Master number! Your company has energy of healing and universal service. Potential for transformative impact.",
            characteristics: [
                { label: "Strengths", value: "Healing, universal service, compassion" },
                { label: "Business type", value: "Health, wellness, transformation" },
                { label: "Energy", value: "Healing and transformative" },
                { label: "Potential", value: "Extraordinary for positive change" }
            ],
            advice: "Your company can heal and transform lives. Selfless service will be your path to success."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Description:</strong> ${meaning.description}</p>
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
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Advice:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Allow calculating with Enter
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Configurando listener de Enter para numerología...');
    
    const input = document.getElementById('companyName');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                console.log('⌨️ Enter presionado, calculando...');
                calculateNumerology();
            }
        });
        console.log('✅ Listener de Enter configurado');
    } else {
        console.log('⚠️ Input companyName no encontrado');
    }
});

// FUNCIONES AUXILIARES PARA BUSINESS INTELLIGENCE
function categorizeLength(length) {
    if (length <= 10) return 'short';
    if (length <= 20) return 'medium';
    return 'long';
}

function categorizeNumber(number) {
    if ([11, 22, 33].includes(number)) return 'master_number';
    if (number >= 1 && number <= 9) return 'single_digit';
    return 'compound';
}

function detectLanguage(text) {
    const spanishChars = /[ñáéíóúü]/i;
    return spanishChars.test(text) ? 'spanish' : 'other';
}

function getInputComplexity(text) {
    const factors = [
        text.length > 15,
        /\d/.test(text),
        /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test(text),
        text.split(' ').length > 2
    ];
    const complexity = factors.filter(Boolean).length;
    
    if (complexity >= 3) return 'high';
    if (complexity >= 2) return 'medium';
    return 'low';
}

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