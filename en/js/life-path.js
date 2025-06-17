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
        day: !isNaN(day) ? 'SÍ' : 'NO',
        month: !isNaN(month) ? 'SÍ' : 'NO',
        year: !isNaN(year) ? 'SÍ' : 'NO'
    });*/
    
    // 🚨 TRACKING: Error - Campos incompletos
    if (!day || !month || !year) {
        //console.log('🚨 Error: Fecha incompleta');
        trackBusinessError('incomplete_date_life_path', 'medium');
        alert('Please complete your entire birth date');
        return;
    }

    // 🚨 TRACKING: Error - Fecha inválida
    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        //console.log('🚨 Error: Fecha inválida');
        trackBusinessError('invalid_date_life_path', 'low');
        alert('Please enter a valid date');
        return;
    }

    try {
        //console.log('🔢 Calculando número de vida...');
        
        // Reduce each component separately
        const reducedDay = reduceToSingleDigit(day);
        const reducedMonth = reduceToSingleDigit(month);
        const reducedYear = reduceToSingleDigit(year);
        
        // Add the reduced components
        const sum = reducedDay + reducedMonth + reducedYear;
        const finalNumber = reduceToSingleDigit(sum);

        // Format date for display
        const monthNames = ["", "January", "February", "March", "April", "May", "June",
                           "July", "August", "September", "October", "November", "December"];
        const formattedDate = `${monthNames[month]} ${day}, ${year}`;

        // Show result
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
            'language': 'en',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico
        gtag('event', 'life_path_calculated', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        
        
        //console.log('📊 Tracking de número de vida enviado');
        
        // Scroll to result
        document.getElementById('lifePathResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error en cálculo:', error);
        trackCalculatorError('life_path', 'calculation_failed');
        console.error('Error:', error);
        alert('Calculation error. Please try again.');
    }
}

function getLifePathMeaning(number) {
    const meanings = {
        1: {
            title: "The Pioneer's Path",
            description: "Your life path is marked by leadership and innovation. You came to learn to be independent and lead with confidence.",
            lessons: "Develop independence, natural leadership, and the ability to initiate projects",
            challenges: "Overcome selfishness, impatience, and the tendency to be overly dominant",
            opportunities: "Entrepreneurship, leadership, innovation, and opening new paths",
            evolution: "From dependent to leader, from follower to pioneer",
            advice: "Trust your instincts and don't be afraid to take initiative. Your purpose is to lead and inspire others through example."
        },
        2: {
            title: "The Cooperator's Path",
            description: "Your path centers on cooperation and diplomacy. You came to learn the value of teamwork and creating harmony.",
            lessons: "Develop cooperation, diplomacy, and sensitivity towards others",
            challenges: "Overcome indecision, excessive dependence, and lack of confidence",
            opportunities: "Mediation, teamwork, collaborations, and creating peace",
            evolution: "From conflictive to peacemaker, from individualistic to collaborative",
            advice: "Your strength lies in union with others. Develop your intuition and learn to mediate conflicts."
        },
        3: {
            title: "The Communicator's Path",
            description: "Your path is full of creativity and expression. You came to learn to communicate with joy and inspire others.",
            lessons: "Develop creativity, effective communication, and authentic personal expression",
            challenges: "Overcome scattering, superficiality, and the tendency to criticize",
            opportunities: "Arts, communication, entertainment, and inspiring joy in others",
            evolution: "From quiet to expressive, from pessimistic to optimistic",
            advice: "Use your creativity to inspire. Your gift is bringing joy and beauty to the world through expression."
        },
        4: {
            title: "The Builder's Path",
            description: "Your path requires discipline and hard work. You came to learn to build solid foundations for the future.",
            lessons: "Develop discipline, organization, and the ability to build something lasting",
            challenges: "Overcome rigidity, pessimism, and resistance to change",
            opportunities: "Construction, administration, and creating stable systems",
            evolution: "From chaotic to organized, from impatient to perseverant",
            advice: "Your success comes from constant and methodical work. Build step by step towards your goals."
        },
        5: {
            title: "The Explorer's Path",
            description: "Your path is full of adventures and changes. You came to learn about freedom and diverse experiences.",
            lessons: "Develop adaptability, responsible freedom, and breadth of experiences",
            challenges: "Overcome restlessness, impulsiveness, and the tendency to escape",
            opportunities: "Travel, sales, communication, and bringing positive changes",
            evolution: "From restricted to free, from fearful to adventurous",
            advice: "Embrace change as your ally. Your mission is to experience life in all its diversity."
        },
        6: {
            title: "The Caregiver's Path",
            description: "Your path centers on service and responsibility. You came to learn about unconditional love and care.",
            lessons: "Develop responsibility, loving service, and care for family and community",
            challenges: "Overcome excessive control, martyrdom, and the tendency to sacrifice too much",
            opportunities: "Caring for others, healing, education, and creating family harmony",
            evolution: "From selfish to service-oriented, from indifferent to loving",
            advice: "Your purpose is to nurture and care. Learn to give love without losing your own identity."
        },
        7: {
            title: "The Seeker's Path",
            description: "Your path is one of introspection and spiritual search. You came to learn about inner wisdom and truth.",
            lessons: "Develop intuition, deep analysis, and spiritual connection",
            challenges: "Overcome isolation, excessive skepticism, and the tendency towards loneliness",
            opportunities: "Research, spiritual teaching, analysis, and seeking truth",
            evolution: "From superficial to deep, from materialistic to spiritual",
            advice: "Trust your intuition and seek inner truth. Your wisdom can illuminate many."
        },
        8: {
            title: "The Executive's Path",
            description: "Your path centers on material achievement and power. You came to learn about responsible success and authority.",
            lessons: "Develop executive leadership, power management, and ethical material success",
            challenges: "Overcome greed, excessive materialism, and abuse of power",
            opportunities: "Business, finance, organizational leadership, and creating abundance",
            evolution: "From poor to prosperous, from subordinate to leader",
            advice: "Use your power for the common good. True success includes elevating others with you."
        },
        9: {
            title: "The Humanitarian's Path",
            description: "Your path centers on universal service. You came to learn about compassion and selfless service.",
            lessons: "Develop universal compassion, selfless service, and spiritual wisdom",
            challenges: "Overcome martyrdom, energy dispersion, and disillusions",
            opportunities: "Humanitarian service, universal art, healing, and spiritual leadership",
            evolution: "From selfish to altruistic, from local to universal",
            advice: "Your mission is to serve the greater good. Your generosity can transform the world."
        },
        11: {
            title: "The Master Inspirer's Path",
            description: "Master path! Your journey is one of spiritual inspiration and visionary leadership. You came to elevate collective consciousness.",
            lessons: "Develop extreme intuition, spiritual leadership, and inspiration for others",
            challenges: "Handle hypersensitivity, high expectations, and spiritual pressure",
            opportunities: "Spiritual teaching, healing, visionary art, and intuitive guidance",
            evolution: "From sensitive to visionary, from confused to enlightened",
            advice: "Your sensitivity is your gift. Channel your intuition to inspire and guide others towards the light."
        },
        22: {
            title: "The Master Builder's Path",
            description: "Master path! Your journey combines spiritual vision with practical capacity. You came to materialize great dreams.",
            lessons: "Develop the ability to manifest visions, practical-spiritual leadership",
            challenges: "Handle the pressure of great expectations and responsibilities",
            opportunities: "Large projects, visionary leadership, building lasting legacies",
            evolution: "From dreamer to achiever, from visionary to builder",
            advice: "You have the power to make great visions reality. Combine your intuition with practical action."
        },
        33: {
            title: "The Master Healer's Path",
            description: "Master path! Your journey is one of universal healing and unconditional love. You came to heal the world through love.",
            lessons: "Develop universal love, healing capacity, and compassionate service",
            challenges: "Avoid exhaustion from giving too much and handle the world's pain",
            opportunities: "Holistic healing, transformation through love, compassionate leadership",
            evolution: "From wounded to healer, from fearful to loving",
            advice: "Your love has healing power. Learn to care for yourself while healing others with your infinite compassion."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Description:</strong> ${meaning.description}</p>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Your Life Path in Detail:</h4>
            
            <p style="margin-bottom: 10px;"><strong style="color: #667eea;">🎯 Main lessons:</strong> ${meaning.lessons}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #e53e3e;">⚡ Challenges to overcome:</strong> ${meaning.challenges}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #38a169;">🌟 Opportunities:</strong> ${meaning.opportunities}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #805ad5;">🚀 Spiritual evolution:</strong> ${meaning.evolution}</p>
        </div>
        
        <p style="margin-top: 20px; font-style: italic; color: #667eea; background: #edf2f7; padding: 15px; border-radius: 8px;">
            <strong>Message for your path:</strong> ${meaning.advice}
        </p>
    `;
    
    return html;
}

// Allow calculating with Enter in the fields
document.addEventListener('DOMContentLoaded', function() {
    //console.log('🔧 Configurando listeners de Enter para número de vida...');
    
    const dayInput = document.getElementById('birthDay');
    const monthInput = document.getElementById('birthMonth');
    const yearInput = document.getElementById('birthYear');
    
    if (dayInput) {
        dayInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                //console.log('⌨️ Enter presionado en birthDay, calculando...');
                calculateLifePath();
            }
        });
        //console.log('✅ Listener de Enter configurado para birthDay');
    }
    
    if (yearInput) {
        yearInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                //console.log('⌨️ Enter presionado en birthYear, calculando...');
                calculateLifePath();
            }
        });
        //console.log('✅ Listener de Enter configurado para birthYear');
    }
});

// Style for the select
const monthSelect = document.getElementById('birthMonth');
if (monthSelect) {
    monthSelect.style.cssText = `
        width: 100%;
        max-width: 400px;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1.1em;
        background: white;
        color: #2d3748;
    `;
}

// Style for number inputs
const dayInput = document.getElementById('birthDay');
if (dayInput) {
    dayInput.style.cssText = `
        width: 100%;
        max-width: 400px;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1.1em;
        text-align: center;
    `;
}

const yearInput = document.getElementById('birthYear');
if (yearInput) {
    yearInput.style.cssText = `
        width: 100%;
        max-width: 400px;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1.1em;
        text-align: center;
    `;
}

// FUNCIONES AUXILIARES PARA BUSINESS INTELLIGENCE



function getAgeCategory(birthYear) {
    const currentYear = new Date().getFullYear();
    const age = currentYear - birthYear;
    
    if (age < 25) return 'young';
    if (age < 45) return 'adult';
    if (age < 65) return 'mature';
    return 'senior';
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