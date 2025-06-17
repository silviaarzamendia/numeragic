function letterToNumber(letter) {
    const values = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8
    };
    return values[letter.toUpperCase()] || 0;
}

function isConsonant(letter) {
    const vowels = 'AEIOU';
    return letter.match(/[A-Za-z]/) && !vowels.includes(letter.toUpperCase());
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
    
    /*console.log('📝 Nomes digitados:', {
        firstName: firstName.length > 0 ? 'SIM' : 'NÃO',
        lastName: lastName.length > 0 ? 'SIM' : 'NÃO'
    });*/
    
    // 🚨 TRACKING: Erros
    if (!firstName || !lastName) {
        //console.log('🚨 Erro: Faltam nomes');
        trackBusinessError('missing_names_personality', 'medium');
        alert('Por favor, digite seu nome e sobrenome completos');
        return;
    }

    const fullName = firstName + ' ' + lastName;
    let consonantsUsed = [];

    try {
        //console.log('🔢 Calculando número da personalidade...');
        
        // Calcular a soma apenas das consoantes
        let sum = 0;
        for (let char of fullName) {
            if (isConsonant(char)) {
                sum += letterToNumber(char);
                consonantsUsed.push(char.toUpperCase());
            }
        }

        // Reduzir a um único dígito (exceto números mestres)
        const finalNumber = reduceToSingleDigit(sum);

        // Mostrar resultado
        document.getElementById('personalityResultName').textContent = fullName;
        document.getElementById('personalityNumberDisplay').textContent = finalNumber;
        document.getElementById('personalityMeaningContent').innerHTML = getPersonalityMeaning(finalNumber, consonantsUsed);
        document.getElementById('personalityResult').style.display = 'block';
        
        //console.log('✅ Cálculo do número da personalidade completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personality', {
            'page_location': window.location.href,
            'language': 'pt-BR',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico
        gtag('event', 'calculator_used', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        //console.log('📊 Tracking do número da personalidade enviado');
        
        // Scroll ao resultado
        document.getElementById('personalityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Erro no cálculo:', error);
       trackCalculatorError('personality', 'calculation_failed');
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
    }
}

function getPersonalityMeaning(number, consonants) {
    const meanings = {
        1: {
            title: "Personalidade do Líder",
            description: "Você projeta uma imagem de liderança e confiança. Os outros te veem como alguém independente, ambicioso e com autoridade natural.",
            firstImpression: "Confiante, determinado e independente",
            magnetism: "Seu carisma de líder natural atrai pessoas que buscam direção",
            socialMask: "Você se apresenta como alguém que tem tudo sob controle e sabe para onde está indo",
            apparentStrengths: "Liderança, determinação, coragem e iniciativa",
            style: "Direto, assertivo e com presença marcante"
        },
        2: {
            title: "Personalidade do Diplomata",
            description: "Você projeta uma imagem de harmonia e cooperação. Os outros te percebem como alguém gentil, sensível e fácil de se relacionar.",
            firstImpression: "Amigável, gentil e diplomático",
            magnetism: "Sua capacidade de criar harmonia atrai pessoas que buscam paz e compreensão",
            socialMask: "Você se apresenta como alguém que prefere cooperar do que competir",
            apparentStrengths: "Diplomacia, sensibilidade, capacidade de mediar conflitos",
            style: "Suave, atencioso e sempre preocupado com o bem-estar dos outros"
        },
        3: {
            title: "Personalidade do Comunicador",
            description: "Você projeta uma imagem vibrante e criativa. Os outros te veem como alguém alegre, expressivo e inspirador.",
            firstImpression: "Carismático, criativo e comunicativo",
            magnetism: "Sua energia positiva e criatividade atraem pessoas que buscam inspiração e alegria",
            socialMask: "Você se apresenta como alguém otimista que sempre tem algo interessante para compartilhar",
            apparentStrengths: "Comunicação, criatividade, otimismo e capacidade de inspirar",
            style: "Expressivo, colorido e sempre com uma palavra de encorajamento"
        },
        4: {
            title: "Personalidade do Organizador",
            description: "Você projeta uma imagem de estabilidade e confiabilidade. Os outros te percebem como alguém prático, organizado e em quem podem confiar.",
            firstImpression: "Confiável, prático e organizado",
            magnetism: "Sua estabilidade atrai pessoas que buscam segurança e estrutura",
            socialMask: "Você se apresenta como alguém com os pés no chão e que pode ser contado",
            apparentStrengths: "Organização, praticidade, confiabilidade e perseverança",
            style: "Metódico, consistente e sempre preparado"
        },
        5: {
            title: "Personalidade do Aventureiro",
            description: "Você projeta uma imagem dinâmica e livre. Os outros te veem como alguém versátil, aventureiro e cheio de energia.",
            firstImpression: "Dinâmico, versátil e aventureiro",
            magnetism: "Sua energia contagiante atrai pessoas que buscam novidades e aventuras",
            socialMask: "Você se apresenta como alguém que está sempre pronto para a próxima aventura",
            apparentStrengths: "Versatilidade, adaptabilidade, energia e coragem para mudanças",
            style: "Espontâneo, energético e sempre em movimento"
        },
        6: {
            title: "Personalidade do Cuidador",
            description: "Você projeta uma imagem calorosa e protetora. Os outros te percebem como alguém carinhoso, responsável e confiável.",
            firstImpression: "Carinhoso, responsável e protetor",
            magnetism: "Sua natureza acolhedora atrai pessoas que buscam cuidado e compreensão",
            socialMask: "Você se apresenta como alguém que se preocupa genuinamente com o bem-estar dos outros",
            apparentStrengths: "Compaixão, responsabilidade, capacidade de cuidar e criar harmonia",
            style: "Acolhedor, atencioso e sempre disposto a ajudar"
        },
        7: {
            title: "Personalidade do Analista",
            description: "Você projeta uma imagem misteriosa e intelectual. Os outros te veem como alguém profundo, analítico e sábio.",
            firstImpression: "Misterioso, intelectual e observador",
            magnetism: "Sua profundidade atrai pessoas que buscam conhecimento e sabedoria",
            socialMask: "Você se apresenta como alguém que pensa antes de falar e tem insights únicos",
            apparentStrengths: "Análise, intuição, sabedoria e capacidade de ver além da superfície",
            style: "Reservado, thoughtful e com um ar de mistério"
        },
        8: {
            title: "Personalidade do Executivo",
            description: "Você projeta uma imagem de poder e sucesso. Os outros te percebem como alguém ambicioso, bem-sucedido e autoridade em seu campo.",
            firstImpression: "Poderoso, bem-sucedido e ambicioso",
            magnetism: "Sua aura de sucesso atrai pessoas que buscam prosperidade e reconhecimento",
            socialMask: "Você se apresenta como alguém que sabe como ter sucesso na vida",
            apparentStrengths: "Liderança executiva, ambição, senso de justiça e capacidade de materializar",
            style: "Autoritário, elegante e com presença imponente"
        },
        9: {
            title: "Personalidade do Humanitário",
            description: "Você projeta uma imagem compassiva e generosa. Os outros te veem como alguém que se preocupa com causas maiores e o bem da humanidade.",
            firstImpression: "Compassivo, generoso e visionário",
            magnetism: "Sua generosidade de espírito atrai pessoas que compartilham ideais humanitários",
            socialMask: "Você se apresenta como alguém que pensa no bem maior e nas causas importantes",
            apparentStrengths: "Compaixão universal, generosidade, visão ampla e capacidade de inspirar",
            style: "Gentil, inclusivo e com um toque de sabedoria mundial"
        },
        11: {
            title: "Personalidade do Inspirador (Mestre)",
            description: "Você projeta uma imagem carismática e inspiradora. Os outros te percebem como alguém especial, intuitivo e com uma energia elevada.",
            firstImpression: "Carismático, inspirador e intuitivo",
            magnetism: "Sua energia elevada atrai pessoas que buscam inspiração e crescimento espiritual",
            socialMask: "Você se apresenta como alguém que tem acesso a insights especiais e sabedoria superior",
            apparentStrengths: "Intuição extraordinária, carisma, capacidade de inspirar e energia elevada",
            style: "Magnético, inspirador e com uma presença quase etérea"
        },
        22: {
            title: "Personalidade do Construtor Mestre",
            description: "Você projeta uma imagem de grande potencial e capacidade realizadora. Os outros te veem como alguém capaz de manifestar grandes visões.",
            firstImpression: "Visionário, capaz e transformador",
            magnetism: "Seu potencial para grandes realizações atrai pessoas que querem participar de algo significativo",
            socialMask: "Você se apresenta como alguém que pode transformar sonhos em realidade",
            apparentStrengths: "Visão prática, capacidade de manifestação, liderança transformadora",
            style: "Impressionante, visionário e com uma aura de grande potencial"
        },
        33: {
            title: "Personalidade do Mestre Curador",
            description: "Você projeta uma imagem de amor universal e capacidade de cura. Os outros te percebem como alguém que pode curar e elevar.",
            firstImpression: "Amoroso, curador e elevado",
            magnetism: "Sua energia de amor incondicional atrai pessoas que buscam cura e elevação",
            socialMask: "Você se apresenta como alguém que ama incondicionalmente e pode curar feridas profundas",
            apparentStrengths: "Amor incondicional, capacidade de cura, elevação espiritual",
            style: "Amoroso, curativo e com uma presença que transmite paz profunda"
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descrição:</strong> ${meaning.description}</p>
        
        <div class="personality-details">
            <div class="detail-item">
                <h4>👁️ Primeira Impressão</h4>
                <p>${meaning.firstImpression}</p>
            </div>
            <div class="detail-item">
                <h4>🧲 Seu Magnetismo</h4>
                <p>${meaning.magnetism}</p>
            </div>
            <div class="detail-item">
                <h4>🎭 Máscara Social</h4>
                <p>${meaning.socialMask}</p>
            </div>
            <div class="detail-item">
                <h4>💪 Forças Aparentes</h4>
                <p>${meaning.apparentStrengths}</p>
            </div>
            <div class="detail-item">
                <h4>✨ Seu Estilo</h4>
                <p>${meaning.style}</p>
            </div>
        </div>
        
        <div class="consonants-used">
            <h4>🔤 Consoantes Utilizadas no Cálculo</h4>
            <p><strong>${consonants.join(' - ')}</strong></p>
            <small>Essas consoantes do seu nome formam a base da sua personalidade exterior.</small>
        </div>
    `;
    
    return html;
}

// Permitir calcular com Enter
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('#personalityFirstName, #personalityLastName');
    inputs.forEach(input => {
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    calculatePersonalityNumber();
                }
            });
        }
    });
});

// FUNÇÕES AUXILIARES PARA BUSINESS INTELLIGENCE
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
