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
    console.log('🎯 calculatePersonalNumerology iniciando...');
    
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const startTime = Date.now();
    
    console.log('📝 Datos ingresados:', {
        firstName: firstName.length > 0 ? 'SÍ' : 'NO',
        lastName: lastName.length > 0 ? 'SÍ' : 'NO'
    });
    
    // 🚨 TRACKING: Errores
    if (!firstName || !lastName) {
        console.log('🚨 Error: Faltan nombres');
        trackBusinessError('missing_names_personal', 'medium');
        alert('Please enter your complete first and last name');
        return;
    }

    const fullName = firstName + ' ' + lastName;

    try {
        console.log('🔢 Calculando numerología personal...');
        
        // Calculate the sum of all letters
        let sum = 0;
        for (let char of fullName) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reduce to a single digit (except master numbers)
        const finalNumber = reduceToSingleDigit(sum);

        // Show result
        document.getElementById('personalResultName').textContent = fullName;
        document.getElementById('personalNumerologyNumber').textContent = finalNumber;
        document.getElementById('personalMeaningContent').innerHTML = getPersonalMeaning(finalNumber);
        document.getElementById('personalResult').style.display = 'block';
        
        console.log('✅ Cálculo de numerología personal completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personal_names', {
            'name_length_category': categorizeLength(fullName.length),
            'first_name_length': firstName.length,
            'last_name_length': lastName.length,
            'result_number': finalNumber,
            'is_master_number': [11, 22, 33].includes(finalNumber),
            'calculation_duration_ms': calculationTime,
            'session_value': getSessionValue(),
            'conversion_value': 1
        });
        
        // Evento específico
        gtag('event', 'personal_numerology_calculated', {
            'result_number': finalNumber,
            'name_complexity': getNameComplexity(fullName),
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'high_value_content': [11, 22, 33].includes(finalNumber),
            'calculation_successful': true
        });
        
        // Track contenido premium (números maestros)
        if ([11, 22, 33].includes(finalNumber)) {
            console.log('🌟 Número maestro detectado!');
            gtag('event', 'premium_content_viewed', {
                'content_type': 'master_number_personal',
                'premium_value': 'high',
                'calculator_type': 'personal_names'
            });
        }
        
        console.log('📊 Tracking de numerología personal enviado');
        
        // Scroll to result
        document.getElementById('personalResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        console.log('🚨 Error en cálculo:', error);
        trackBusinessError('calculation_failed_personal_names', 'high');
        console.error('Error:', error);
        alert('Calculation error. Please try again.');
    }
}

function getPersonalMeaning(number) {
    const meanings = {
        1: {
            title: "The Natural Leader",
            description: "You are an independent and pioneering person. Your destiny is to lead and innovate, opening new paths for others.",
            characteristics: [
                { label: "Personality", value: "Independent, ambitious, innovative" },
                { label: "Strengths", value: "Leadership, initiative, originality" },
                { label: "Ideal career", value: "Entrepreneurship, management, innovation" },
                { label: "Challenges", value: "Avoid selfishness and impatience" }
            ],
            advice: "Your mission is to be a pioneer and leader. Don't be afraid to take initiative and trust your instincts to open new paths.",
            compatibility: "Compatible with numbers 3, 5, and 9. Challenges with 2 and 6.",
            career: "CEO, entrepreneur, inventor, team leader, independent consultant."
        },
        2: {
            title: "The Cooperative Diplomat",
            description: "Your destiny is to create harmony and cooperation. You are the natural mediator who brings people together and facilitates collaboration.",
            characteristics: [
                { label: "Personality", value: "Cooperative, sensitive, diplomatic" },
                { label: "Strengths", value: "Mediation, teamwork, intuition" },
                { label: "Ideal career", value: "Human resources, mediation, services" },
                { label: "Challenges", value: "Avoid indecision and dependence" }
            ],
            advice: "Your gift lies in bringing people together and creating harmony. Develop your mediation skills and trust your intuition.",
            compatibility: "Compatible with numbers 4, 6, and 8. Challenges with 1 and 5.",
            career: "Mediator, counselor, human resources, social work, psychologist."
        },
        3: {
            title: "The Creative Communicator",
            description: "Your destiny is to inspire and communicate. You possess a natural talent for creative expression and effective communication.",
            characteristics: [
                { label: "Personality", value: "Creative, expressive, optimistic" },
                { label: "Strengths", value: "Communication, art, inspiration" },
                { label: "Ideal career", value: "Arts, communication, entertainment" },
                { label: "Challenges", value: "Avoid scattering and superficiality" }
            ],
            advice: "Your mission is to inspire others through your creativity. Develop your artistic and communicative talents.",
            compatibility: "Compatible with numbers 1, 5, and 7. Challenges with 4 and 8.",
            career: "Artist, writer, communicator, actor, designer, creative marketing."
        },
        4: {
            title: "The Systematic Builder",
            description: "Your destiny is to build solid and lasting structures. You are the foundation upon which others can build their dreams.",
            characteristics: [
                { label: "Personality", value: "Organized, practical, reliable" },
                { label: "Strengths", value: "Planning, stability, discipline" },
                { label: "Ideal career", value: "Administration, construction, finance" },
                { label: "Challenges", value: "Avoid rigidity and pessimism" }
            ],
            advice: "Your mission is to create solid foundations for the future. Your dedication and hard work are your best tools.",
            compatibility: "Compatible with numbers 2, 6, and 8. Challenges with 3 and 5.",
            career: "Architect, administrator, accountant, engineer, operations manager."
        },
        5: {
            title: "The Versatile Adventurer",
            description: "Your destiny is to explore and experiment. You are the free spirit who brings change and new perspectives to the world.",
            characteristics: [
                { label: "Personality", value: "Adventurous, versatile, curious" },
                { label: "Strengths", value: "Adaptability, freedom, experience" },
                { label: "Ideal career", value: "Travel, sales, research" },
                { label: "Challenges", value: "Avoid inconsistency and impulsiveness" }
            ],
            advice: "Your mission is to explore and bring new experiences. Embrace change and use your versatility as a strength.",
            compatibility: "Compatible with numbers 1, 3, and 7. Challenges with 2 and 4.",
            career: "Salesperson, traveler, researcher, journalist, international consultant."
        },
        6: {
            title: "The Responsible Caregiver",
            description: "Your destiny is to nurture and care. You are the heart that unites families and communities with love and responsibility.",
            characteristics: [
                { label: "Personality", value: "Caring, responsible, loving" },
                { label: "Strengths", value: "Service, family, compassion" },
                { label: "Ideal career", value: "Health, education, social services" },
                { label: "Challenges", value: "Avoid excessive control and sacrifice" }
            ],
            advice: "Your mission is to care for and nurture others. Your capacity to love and serve is your greatest gift to the world.",
            compatibility: "Compatible with numbers 2, 4, and 9. Challenges with 1 and 5.",
            career: "Doctor, teacher, nurse, social worker, family therapist."
        },
        7: {
            title: "The Spiritual Seeker",
            description: "Your destiny is to seek truth and wisdom. You are the deep researcher who unravels the mysteries of life.",
            characteristics: [
                { label: "Personality", value: "Analytical, spiritual, investigative" },
                { label: "Strengths", value: "Analysis, intuition, wisdom" },
                { label: "Ideal career", value: "Research, spirituality, analysis" },
                { label: "Challenges", value: "Avoid isolation and pessimism" }
            ],
            advice: "Your mission is to seek deep truth. Trust your intuition and develop your inner wisdom.",
            compatibility: "Compatible with numbers 3, 5, and 9. Challenges with 2 and 8.",
            career: "Researcher, philosopher, analyst, therapist, scientist, mystic."
        },
        8: {
            title: "The Ambitious Executive",
            description: "Your destiny is to achieve material success and lead organizations. You are the strategist who transforms visions into tangible realities.",
            characteristics: [
                { label: "Personality", value: "Ambitious, executive, material" },
                { label: "Strengths", value: "Leadership, organization, success" },
                { label: "Ideal career", value: "Business, finance, administration" },
                { label: "Challenges", value: "Avoid greed and excessive materialism" }
            ],
            advice: "Your mission is to achieve material success and lead organizations. Use your power to create shared abundance.",
            compatibility: "Compatible with numbers 2, 4, and 6. Challenges with 3 and 7.",
            career: "CEO, financial director, entrepreneur, banker, high-level executive."
        },
        9: {
            title: "The Universal Humanitarian",
            description: "Your destiny is to serve humanity. You are the generous soul who works for the common good and the elevation of consciousness.",
            characteristics: [
                { label: "Personality", value: "Humanitarian, generous, universal" },
                { label: "Strengths", value: "Compassion, service, broad vision" },
                { label: "Ideal career", value: "Social service, arts, spirituality" },
                { label: "Challenges", value: "Avoid martyrdom and dispersion" }
            ],
            advice: "Your mission is to serve the common good. Your generosity and broad vision can transform the world.",
            compatibility: "Compatible with numbers 6, 7, and other 9s. Challenges with 4 and 8.",
            career: "Social activist, humanitarian artist, healer, spiritual leader, philanthropist."
        },
        11: {
            title: "The Inspiring Master (Master Number)",
            description: "Master number! Your destiny is to inspire and illuminate. You possess special sensitivity and the ability to elevate collective consciousness.",
            characteristics: [
                { label: "Personality", value: "Inspiring, intuitive, visionary" },
                { label: "Strengths", value: "Intuition, inspiration, spiritual leadership" },
                { label: "Ideal career", value: "Spiritual teaching, arts, healing" },
                { label: "Challenges", value: "Managing extreme sensitivity" }
            ],
            advice: "Your mission is to be a beacon of light for others. Develop your intuition and share your inner wisdom.",
            compatibility: "Compatible with other master numbers and 2. Special intensity.",
            career: "Spiritual teacher, healer, visionary artist, life coach, medium."
        },
        22: {
            title: "The Master Builder (Master Number)",
            description: "Master number! Your destiny is to materialize great visions. You combine spiritual intuition with the practical ability to build.",
            characteristics: [
                { label: "Personality", value: "Practical visionary, builder, master" },
                { label: "Strengths", value: "Manifestation, construction, leadership" },
                { label: "Ideal career", value: "Large projects, architecture, leadership" },
                { label: "Challenges", value: "Managing pressure of high expectations" }
            ],
            advice: "Your mission is to build something lasting that benefits many. Combine your vision with practical action.",
            compatibility: "Compatible with numbers 4, 8, and other masters. Intense relationships.",
            career: "Visionary architect, large project leader, empire builder, social innovator."
        },
        33: {
            title: "The Master Healer (Master Number)",
            description: "Master number! Your destiny is to heal and elevate. You possess extraordinary compassion and the ability to transform lives through love.",
            characteristics: [
                { label: "Personality", value: "Healer, compassionate, transformer" },
                { label: "Strengths", value: "Healing, universal love, transformation" },
                { label: "Ideal career", value: "Healing, transformative arts, service" },
                { label: "Challenges", value: "Avoid exhaustion from giving too much" }
            ],
            advice: "Your mission is to heal and transform through love. Care for your own energy while serving others.",
            compatibility: "Compatible with 6, 9, and other masters. Deep and healing connections.",
            career: "Holistic healer, transformational therapist, healing artist, compassionate spiritual leader."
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
        <p style="margin-top: 15px; color: #4a5568;"><strong>Compatibility:</strong> ${meaning.compatibility}</p>
        <p style="margin-top: 10px; color: #4a5568;"><strong>Ideal careers:</strong> ${meaning.career}</p>
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Your mission:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Allow calculating with Enter in both fields
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Configurando listeners de Enter para numerología personal...');
    
    const firstNameInput = document.getElementById('firstName');
    const lastNameInput = document.getElementById('lastName');
    
    if (firstNameInput) {
        firstNameInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                console.log('⌨️ Enter presionado en firstName, calculando...');
                calculatePersonalNumerology();
            }
        });
        console.log('✅ Listener de Enter configurado para firstName');
    } else {
        console.log('⚠️ Input firstName no encontrado');
    }
    
    if (lastNameInput) {
        lastNameInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                console.log('⌨️ Enter presionado en lastName, calculando...');
                calculatePersonalNumerology();
            }
        });
        console.log('✅ Listener de Enter configurado para lastName');
    } else {
        console.log('⚠️ Input lastName no encontrado');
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

function getNameComplexity(text) {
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