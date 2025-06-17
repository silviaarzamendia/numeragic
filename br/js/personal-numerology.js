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
    
    /*console.log('📝 Nomes digitados:', {
        firstName: firstName.length > 0 ? 'SIM' : 'NÃO',
        lastName: lastName.length > 0 ? 'SIM' : 'NÃO'
    });*/
    
    // 🚨 TRACKING: Erros
    if (!firstName || !lastName) {
        //console.log('🚨 Erro: Faltam nomes');
        trackBusinessError('missing_names_personal', 'medium');
        alert('Por favor, digite seu nome e sobrenome completos');
        return;
    }

    const fullName = firstName + ' ' + lastName;

    try {
        //console.log('🔢 Calculando numerologia pessoal...');
        
        // Calcular a soma de todas as letras
        let sum = 0;
        for (let char of fullName) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reduzir a um único dígito (exceto números mestres)
        const finalNumber = reduceToSingleDigit(sum);

        // Mostrar resultado
        document.getElementById('personalResultName').textContent = fullName;
        document.getElementById('personalNumerologyNumber').textContent = finalNumber;
        document.getElementById('personalMeaningContent').innerHTML = getPersonalMeaning(finalNumber);
        document.getElementById('personalResult').style.display = 'block';
        
        //console.log('✅ Cálculo de numerologia pessoal completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('personal_names', {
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
        
        //console.log('📊 Tracking de numerologia pessoal enviado');
        
        // Scroll ao resultado
        document.getElementById('personalResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Erro no cálculo:', error);
        trackCalculatorError('personal_names', 'calculation_failed');
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
    }
}

function getPersonalMeaning(number) {
    const meanings = {
        1: {
            title: "O Líder Natural",
            description: "Você é uma pessoa independente e pioneira. Seu destino é liderar e inovar, abrindo novos caminhos para outros.",
            personalityTraits: "Independente, ambicioso, determinado, corajoso",
            idealCareers: "Empreendedorismo, liderança executiva, inovação, consultoria",
            strengths: "Iniciativa natural, coragem para tomar decisões, capacidade de inspirar outros",
            challenges: "Pode ser muito impaciente, tendência ao egoísmo, dificuldade para trabalhar em equipe"
        },
        2: {
            title: "O Colaborador",
            description: "Você nasceu para cooperar e mediar. Seu destino envolve trabalhar com outros, criando harmonia e construindo pontes.",
            personalityTraits: "Diplomático, sensível, cooperativo, pacificador",
            idealCareers: "Recursos humanos, mediação, terapia, hospitalidade, artes",
            strengths: "Excelente em trabalho em equipe, sensibilidade emocional, habilidades diplomáticas",
            challenges: "Pode ser indeciso, muito sensível às críticas, tendência a evitar conflitos"
        },
        3: {
            title: "O Criativo",
            description: "Você possui um dom natural para a expressão criativa e comunicação. Seu destino é inspirar e entreter outros através da sua arte.",
            personalityTraits: "Criativo, comunicativo, otimista, inspirador",
            idealCareers: "Artes, comunicação, entretenimento, marketing, design",
            strengths: "Criatividade abundante, habilidades comunicativas, capacidade de inspirar alegria",
            challenges: "Pode ser disperso, tendência à superficialidade, dificuldade com disciplina"
        },
        4: {
            title: "O Organizador",
            description: "Você é a base sólida sobre a qual outros constroem. Seu destino envolve criar estruturas duradouras e sistemas eficientes.",
            personalityTraits: "Prático, organizado, confiável, trabalhador",
            idealCareers: "Engenharia, construção, contabilidade, administração, planejamento",
            strengths: "Extremamente confiável, excelente organizador, persistência admirável",
            challenges: "Pode ser rígido demais, resistente a mudanças, tendência ao pessimismo"
        },
        5: {
            title: "O Aventureiro",
            description: "Você nasceu para experimentar a liberdade e a aventura. Seu destino é explorar novos horizontes e trazer mudanças progressivas.",
            personalityTraits: "Aventureiro, versátil, curioso, independente",
            idealCareers: "Viagens, vendas, jornalismo, tecnologia, empreendedorismo",
            strengths: "Adaptabilidade excepcional, coragem para mudanças, visão progressista",
            challenges: "Pode ser impaciente, tendência à instabilidade, dificuldade com compromissos"
        },
        6: {
            title: "O Cuidador",
            description: "Você possui um coração compassivo e senso de responsabilidade. Seu destino é cuidar, ensinar e curar outros.",
            personalityTraits: "Compassivo, responsável, protetor, amoroso",
            idealCareers: "Saúde, educação, serviço social, família, aconselhamento",
            strengths: "Compaixão profunda, senso forte de responsabilidade, habilidade de cura",
            challenges: "Pode ser superprotetor, tendência ao sacrifício excessivo, preocupação constante"
        },
        7: {
            title: "O Buscador",
            description: "Você é um investigador natural da verdade. Seu destino envolve buscar conhecimento profundo e sabedoria espiritual.",
            personalityTraits: "Analítico, introspectivo, espiritual, sábio",
            idealCareers: "Pesquisa, ciência, espiritualidade, análise, filosofia",
            strengths: "Capacidade analítica excepcional, intuição desenvolvida, profundidade espiritual",
            challenges: "Pode ser muito reservado, tendência ao isolamento, perfeccionismo excessivo"
        },
        8: {
            title: "O Executor",
            description: "Você nasceu para o sucesso material e liderança empresarial. Seu destino envolve construir império e alcançar poder.",
            personalityTraits: "Ambicioso, executivo, materialista, poderoso",
            idealCareers: "Negócios, finanças, liderança corporativa, investimentos",
            strengths: "Habilidade executiva natural, visão para negócios, determinação inabalável",
            challenges: "Pode ser materialista demais, tendência ao autoritarismo, workaholism"
        },
        9: {
            title: "O Humanitário",
            description: "Você possui uma visão universal e compaixão pela humanidade. Seu destino é servir e transformar o mundo.",
            personalityTraits: "Humanitário, generoso, visionário, compassivo",
            idealCareers: "ONGs, serviço social, arte transformadora, liderança espiritual",
            strengths: "Compaixão universal, visão ampla, capacidade de inspirar transformação",
            challenges: "Pode ser muito idealista, tendência ao sacrifício excessivo, dificuldade com detalhes"
        },
        11: {
            title: "O Inspirador (Número Mestre)",
            description: "Você é um canal de inspiração e intuição elevada. Seu destino é iluminar o caminho para outros através da sua sensibilidade espiritual.",
            personalityTraits: "Intuitivo, inspirador, sensível, visionário",
            idealCareers: "Liderança espiritual, arte inspiradora, coaching, cura energética",
            strengths: "Intuição extraordinária, capacidade de inspirar outros, sensibilidade espiritual",
            challenges: "Pode ser hipersensível, tendência à ansiedade, dificuldade com aspectos práticos"
        },
        22: {
            title: "O Construtor Mestre",
            description: "Você tem o poder de manifestar grandes visões no mundo material. Seu destino é construir algo duradouro e transformador.",
            personalityTraits: "Visionário, construtor, prático, transformador",
            idealCareers: "Grandes projetos, arquitetura social, liderança transformadora",
            strengths: "Capacidade de manifestar grandes visões, combinação única de sonho e praticidade",
            challenges: "Pressão extrema para realizar, pode ser sobrecarregado pela responsabilidade"
        },
        33: {
            title: "O Mestre Curador",
            description: "Você é um canal de amor universal e cura. Seu destino é curar e elevar a consciência da humanidade através do amor incondicional.",
            personalityTraits: "Curador, amoroso, compassivo, elevado",
            idealCareers: "Cura holística, serviço espiritual, transformação consciencial",
            strengths: "Amor incondicional, capacidade de cura profunda, elevação espiritual",
            challenges: "Pode ser sobrecarregado pela sensibilidade, tendência ao autossacrifício extremo"
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descrição:</strong> ${meaning.description}</p>
        <div class="personal-characteristics">
            <div class="char-section">
                <h4>🌟 Traços de Personalidade</h4>
                <p>${meaning.personalityTraits}</p>
            </div>
            <div class="char-section">
                <h4>💼 Carreiras Ideais</h4>
                <p>${meaning.idealCareers}</p>
            </div>
            <div class="char-section">
                <h4>💪 Pontos Fortes</h4>
                <p>${meaning.strengths}</p>
            </div>
            <div class="char-section">
                <h4>⚠️ Desafios a Superar</h4>
                <p>${meaning.challenges}</p>
            </div>
        </div>
    `;
    
    return html;
}

// Permitir calcular com Enter
document.addEventListener('DOMContentLoaded', function() {
    const firstNameInput = document.getElementById('firstName');
    const lastNameInput = document.getElementById('lastName');
    
    [firstNameInput, lastNameInput].forEach(input => {
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    calculatePersonalNumerology();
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