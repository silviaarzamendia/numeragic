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
    console.log('🎯 calculatePersonalityNumber iniciando...');
    
    const firstName = document.getElementById('personalityFirstName').value.trim();
    const lastName = document.getElementById('personalityLastName').value.trim();
    const startTime = Date.now();
    
    console.log('📝 Datos ingresados:', {
        firstName: firstName.length > 0 ? 'SÍ' : 'NO',
        lastName: lastName.length > 0 ? 'SÍ' : 'NO'
    });
    
    // 🚨 TRACKING: Errores
    if (!firstName || !lastName) {
        console.log('🚨 Error: Faltan nombres');
        trackBusinessError('missing_names_personality', 'medium');
        alert('Please enter your complete first and last name');
        return;
    }

    const fullName = firstName + ' ' + lastName;
    let consonantsUsed = [];

    try {
        console.log('🔢 Calculando número de personalidad...');
        
        // Calculate the sum of only the consonants
        let sum = 0;
        for (let char of fullName) {
            if (isConsonant(char)) {
                sum += letterToNumber(char);
                consonantsUsed.push(char.toUpperCase());
            }
        }

        // Reduce to a single digit (except master numbers)
        const finalNumber = reduceToSingleDigit(sum);

        // Show result
        document.getElementById('personalityResultName').textContent = fullName;
        document.getElementById('personalityNumberDisplay').textContent = finalNumber;
        document.getElementById('personalityMeaningContent').innerHTML = getPersonalityMeaning(finalNumber, consonantsUsed);
        document.getElementById('personalityResult').style.display = 'block';
        
        console.log('✅ Cálculo de número de personalidad completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personality', {
            'name_length_category': categorizeLength(fullName.length),
            'first_name_length': firstName.length,
            'last_name_length': lastName.length,
            'consonants_count': consonantsUsed.length,
            'result_number': finalNumber,
            'is_master_number': [11, 22, 33].includes(finalNumber),
            'calculation_duration_ms': calculationTime,
            'session_value': getSessionValue(),
            'conversion_value': 1
        });
        
        // Evento específico
        gtag('event', 'personality_number_calculated', {
            'result_number': finalNumber,
            'consonants_count': consonantsUsed.length,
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
                'content_type': 'master_number_personality',
                'premium_value': 'high',
                'calculator_type': 'personality'
            });
        }
        
        console.log('📊 Tracking de número de personalidad enviado');
        
        // Scroll to result
        document.getElementById('personalityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        console.log('🚨 Error en cálculo:', error);
        trackBusinessError('calculation_failed_personality', 'high');
        console.error('Error:', error);
        alert('Calculation error. Please try again.');
    }
}

function getPersonalityMeaning(number, consonants) {
    const meanings = {
        1: {
            title: "The Leader Personality",
            description: "You project an image of leadership and confidence. Others see you as someone independent, ambitious, and with natural authority.",
            firstImpression: "Strong, decisive, independent, and with leadership presence",
            socialMask: "You present yourself as someone confident, pioneering, and with initiative",
            strengths: "Natural charisma, commanding presence, originality, determination",
            style: "Direct, professional, elegant but functional, with innovative touches",
            magnetism: "You attract people who seek leadership and clear direction",
            advice: "Your leadership image is natural. Use your presence to inspire, not intimidate."
        },
        2: {
            title: "The Diplomat Personality",
            description: "You project calm and harmony. Others perceive you as someone cooperative, sensitive, and easy to approach.",
            firstImpression: "Kind, approachable, collaborative, and peaceful",
            socialMask: "You present yourself as someone who seeks harmony and avoids conflicts",
            strengths: "Visible empathy, listening ability, social tact, sensitivity",
            style: "Soft, harmonious, calming colors, discrete elegance",
            magnetism: "You attract people who seek peace, understanding, and emotional support",
            advice: "Your gift for creating harmony is evident. Don't be afraid to show your opinions too."
        },
        3: {
            title: "The Communicator Personality",
            description: "You radiate joy and creativity. Others see you as someone expressive, optimistic, and with great communicative energy.",
            firstImpression: "Cheerful, expressive, creative, and socially brilliant",
            socialMask: "You present yourself as someone fun, artistic, and with great communication skills",
            strengths: "Communicative charisma, evident creativity, contagious optimism, humor",
            style: "Colorful, expressive, artistic, with creative and original touches",
            magnetism: "You attract people who seek inspiration, fun, and creative expression",
            advice: "Your joy is magnetic. Use your expressiveness to lift others' spirits."
        },
        4: {
            title: "The Builder Personality",
            description: "You project stability and reliability. Others perceive you as someone organized, practical, and trustworthy.",
            firstImpression: "Reliable, organized, stable, and very hardworking",
            socialMask: "You present yourself as someone methodical, responsible, and down-to-earth",
            strengths: "Evident reliability, natural organization, practicality, persistence",
            style: "Classic, functional, well-structured, quality over quantity",
            magnetism: "You attract people who seek stability, security, and trust",
            advice: "Your image of solidity reassures others. Allow yourself to show your more flexible side too."
        },
        5: {
            title: "The Adventurer Personality",
            description: "You radiate freedom and dynamism. Others see you as someone versatile, adventurous, and full of energy.",
            firstImpression: "Dynamic, free, adventurous, and full of interesting stories",
            socialMask: "You present yourself as someone independent, curious, and with diverse experiences",
            strengths: "Evident versatility, contagious energy, adaptability, varied experiences",
            style: "Casual but sophisticated, comfortable for movement, with international touches",
            magnetism: "You attract people who seek adventure, freedom, and new experiences",
            advice: "Your energy is stimulating. Share your experiences to inspire others to expand their horizons."
        },
        6: {
            title: "The Caregiver Personality",
            description: "You project warmth and responsibility. Others perceive you as someone caring, reliable, and protective.",
            firstImpression: "Warm, protective, responsible, and with maternal/paternal instinct",
            socialMask: "You present yourself as someone who can be trusted to care and support",
            strengths: "Natural warmth, protective instinct, evident responsibility, compassion",
            style: "Warm, welcoming, familial, with homey and comfortable touches",
            magnetism: "You attract people who seek care, support, and a safe environment",
            advice: "Your caring nature is comforting. Remember to take care of yourself too."
        },
        7: {
            title: "The Mystic Personality",
            description: "You project mystery and depth. Others perceive you as someone intellectual, reserved, and with inner wisdom.",
            firstImpression: "Mysterious, intellectual, deep, and with an air of wisdom",
            socialMask: "You present yourself as someone reflective, analytical, and with deep knowledge",
            strengths: "Aura of wisdom, evident depth, visible intuition, intellectual originality",
            style: "Elegant but unique, with mystical or intellectual touches, refined quality",
            magnetism: "You attract people who seek depth, wisdom, and meaningful conversations",
            advice: "Your aura of mystery intrigues others. Gradually share your inner wisdom."
        },
        8: {
            title: "The Executive Personality",
            description: "You radiate success and authority. Others see you as someone powerful, ambitious, and materially successful.",
            firstImpression: "Successful, powerful, ambitious, and with executive presence",
            socialMask: "You present yourself as someone who has achieved success and handles power well",
            strengths: "Authoritative presence, evident success, visible ambition, organizational capacity",
            style: "Executive elegance, prestige brands, image of success and professionalism",
            magnetism: "You attract people who seek success, power, and material opportunities",
            advice: "Your image of success inspires respect. Use your authority to elevate others too."
        },
        9: {
            title: "The Humanitarian Personality",
            description: "You project compassion and universal wisdom. Others perceive you as someone generous, wise, and with broad vision.",
            firstImpression: "Compassionate, wise, generous, and with universal perspective",
            socialMask: "You present yourself as someone who cares about the common good and has broad vision",
            strengths: "Evident compassion, natural wisdom, visible generosity, global perspective",
            style: "Elegant but accessible, with ethnic or universal touches, conscious quality",
            magnetism: "You attract people who seek wisdom, compassion, and higher purpose",
            advice: "Your compassion touches hearts. Channel your generosity in ways that also nourish you."
        },
        11: {
            title: "The Master Inspirer Personality",
            description: "Master personality! You radiate special and inspiring energy. Others feel your extraordinary sensitivity and visionary capacity.",
            firstImpression: "Inspiring, sensitive, visionary, and with elevated spiritual energy",
            socialMask: "You present yourself as someone with exceptional intuition and ability to inspire",
            strengths: "Natural inspiration, extreme sensitivity, evident intuition, spiritual charisma",
            style: "Unique and visionary, with artistic or spiritual touches, inspiring elegance",
            magnetism: "You attract people who seek spiritual inspiration and consciousness awakening",
            advice: "Your inspiring energy is a gift. Learn to protect your sensitivity while sharing your light."
        },
        22: {
            title: "The Master Builder Personality",
            description: "Master personality! You project a unique combination of vision and practicality. Others perceive your ability to materialize great dreams.",
            firstImpression: "Practical visionary, builder of great projects, material-spiritual leader",
            socialMask: "You present yourself as someone capable of making grandiose visions reality",
            strengths: "Practical vision, manifestation capacity, inspired leadership, lasting construction",
            style: "Visionary but practical elegance, exceptional quality, builder style",
            magnetism: "You attract people who seek to make great visions and lasting projects reality",
            advice: "Your ability to materialize visions impresses. Use this gift to create something that endures."
        },
        33: {
            title: "The Master Healer Personality",
            description: "Master personality! You radiate unconditional love and healing capacity. Others immediately feel your transformative compassion.",
            firstImpression: "Natural healer, unconditionally loving, compassionate transformer",
            socialMask: "You present yourself as someone with the ability to heal and transform through love",
            strengths: "Radiating love, transformative compassion, evident healing capacity, natural service",
            style: "Healing elegance, soft but powerful colors, comforting presence",
            magnetism: "You attract people who need healing, unconditional love, and deep transformation",
            advice: "Your healing presence is a balm for others. Care for your own energy while healing the world."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Description:</strong> ${meaning.description}</p>
        
        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Consonants used: ${consonants.join(', ')}</h4>
        </div>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">Your Outer Image:</h4>
            
            <p style="margin-bottom: 10px;"><strong style="color: #667eea;">👁️ First impression:</strong> ${meaning.firstImpression}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #805ad5;">🎭 Social mask:</strong> ${meaning.socialMask}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #38a169;">💪 Apparent strengths:</strong> ${meaning.strengths}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #d69e2e;">👔 Personal style:</strong> ${meaning.style}</p>
            
            <p style="margin-bottom: 10px;"><strong style="color: #e53e3e;">🧲 Magnetism:</strong> ${meaning.magnetism}</p>
        </div>
        
        <p style="margin-top: 20px; font-style: italic; color: #667eea; background: #edf2f7; padding: 15px; border-radius: 8px;">
            <strong>Advice for your image:</strong> ${meaning.advice}
        </p>
    `;
    
    return html;
}

// Allow calculating with Enter in both fields
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Configurando listeners de Enter para número de personalidad...');
    
    const firstNameInput = document.getElementById('personalityFirstName');
    const lastNameInput = document.getElementById('personalityLastName');
    
    if (firstNameInput) {
        firstNameInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                console.log('⌨️ Enter presionado en personalityFirstName, calculando...');
                calculatePersonalityNumber();
            }
        });
        console.log('✅ Listener de Enter configurado para personalityFirstName');
    } else {
        console.log('⚠️ Input personalityFirstName no encontrado');
    }
    
    if (lastNameInput) {
        lastNameInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                console.log('⌨️ Enter presionado en personalityLastName, calculando...');
                calculatePersonalityNumber();
            }
        });
        console.log('✅ Listener de Enter configurado para personalityLastName');
    } else {
        console.log('⚠️ Input personalityLastName no encontrado');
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