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
    
    //console.log('📝 Nome digitado:', name.length > 0 ? 'SIM' : 'NÃO');
    
    // 🚨 TRACKING: Erro - Campo vazio
    if (!name) {
        //console.log('🚨 Erro: Campo vazio');
        trackBusinessError('empty_input_business', 'medium');
        alert('Por favor, digite o nome da sua empresa');
        return;
    }

    // 🚨 TRACKING: Erro - Muito curto
    if (name.length < 2) {
        //console.log('🚨 Erro: Nome muito curto');
        trackBusinessError('input_too_short_business', 'low');
        alert('O nome deve ter pelo menos 2 caracteres');
        return;
    }

    try {
        //console.log('🔢 Iniciando cálculo numerológico...');
        
        // Calcular a soma de todas as letras
        let sum = 0;
        for (let char of name) {
            if (char.match(/[A-Za-z]/)) {
                sum += letterToNumber(char);
            }
        }

        // Reduzir a um único dígito (exceto números mestres)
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
        
        // Evento principal de conversão
        trackCalculatorUsage('business', {
            'page_location': window.location.href,
            'language': 'pt-BR',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Evento específico para business
        gtag('event', 'business_numerology_calculated', {
            'user_engagement': getUserEngagementLevel(),
            'adsense_value': calculateAdsenseValue(),
            'calculation_successful': true
        });
        
        //console.log('📊 Tracking enviado correctamente');
        
        // Scroll al resultado
        document.getElementById('result').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Erro no cálculo:', error);
        trackCalculatorError('business', 'calculation_failed');
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
    }
}

function getMeaning(number) {
    const meanings = {
        1: {
            title: "Número 1 - Liderança e Inovação",
            description: "Sua empresa possui energia de liderança natural e inovação constante. Potencial para ser pioneira em seu setor.",
            characteristics: [
                { label: "Pontos fortes", value: "Liderança, iniciativa, independência, coragem" },
                { label: "Tipo de negócio", value: "Startups, consultoria, tecnologia, franquias" },
                { label: "Energia", value: "Dinâmica e empreendedora" },
                { label: "Potencial", value: "Alto para ser líder de mercado" }
            ],
            advice: "Sua empresa tem potencial para liderar. Invista em inovação e seja o primeiro a explorar novos mercados."
        },
        2: {
            title: "Número 2 - Cooperação e Parceria",
            description: "Sua empresa vibra com energia de colaboração e trabalho em equipe. Ideal para negócios baseados em relacionamentos e parcerias.",
            characteristics: [
                { label: "Pontos fortes", value: "Cooperação, diplomacia, sensibilidade, equilíbrio" },
                { label: "Tipo de negócio", value: "RH, mediação, hospitalidade, serviços ao cliente" },
                { label: "Energia", value: "Harmoniosa e colaborativa" },
                { label: "Potencial", value: "Excelente para parcerias estratégicas" }
            ],
            advice: "Foque na construção de relacionamentos sólidos. Sua força está na capacidade de unir pessoas e criar parcerias."
        },
        3: {
            title: "Número 3 - Criatividade e Comunicação",
            description: "Sua empresa tem energia criativa e comunicativa excepcional. Perfeita para negócios que envolvem arte, mídia e expressão.",
            characteristics: [
                { label: "Pontos fortes", value: "Criatividade, comunicação, otimismo, inspiração" },
                { label: "Tipo de negócio", value: "Marketing, design, mídia, entretenimento, moda" },
                { label: "Energia", value: "Criativa e inspiradora" },
                { label: "Potencial", value: "Alto para inovação e expressão artística" }
            ],
            advice: "Use a criatividade como seu principal diferencial. Invista em comunicação visual impactante e marketing inovador."
        },
        4: {
            title: "Número 4 - Estabilidade e Organização",
            description: "Sua empresa possui energia de estabilidade e organização. Ideal para negócios que precisam de estrutura sólida e crescimento consistente.",
            characteristics: [
                { label: "Pontos fortes", value: "Estabilidade, organização, praticidade, confiabilidade" },
                { label: "Tipo de negócio", value: "Construção, engenharia, contabilidade, logística" },
                { label: "Energia", value: "Sólida e confiável" },
                { label: "Potencial", value: "Excelente para crescimento sustentável" }
            ],
            advice: "Construa uma base sólida para seu negócio. Foque em processos eficientes e crescimento gradual mas consistente."
        },
        5: {
            title: "Número 5 - Liberdade e Aventura",
            description: "Sua empresa vibra com energia de mudança e aventura. Perfeita para negócios dinâmicos que se adaptam rapidamente às mudanças do mercado.",
            characteristics: [
                { label: "Pontos fortes", value: "Versatilidade, liberdade, aventura, dinamismo" },
                { label: "Tipo de negócio", value: "Turismo, vendas, importação, eventos, tecnologia" },
                { label: "Energia", value: "Dinâmica e adaptável" },
                { label: "Potencial", value: "Alto para exploração de novos mercados" }
            ],
            advice: "Mantenha-se flexível e aberto a mudanças. Explore constantemente novos mercados e oportunidades."
        },
        6: {
            title: "Número 6 - Cuidado e Responsabilidade",
            description: "Sua empresa tem energia de cuidado e responsabilidade social. Ideal para negócios focados no bem-estar e impacto positivo na comunidade.",
            characteristics: [
                { label: "Pontos fortes", value: "Responsabilidade, cuidado, harmonia, serviço" },
                { label: "Tipo de negócio", value: "Saúde, educação, família, sustentabilidade, ONGs" },
                { label: "Energia", value: "Carinhosa e responsável" },
                { label: "Potencial", value: "Excelente para impacto social positivo" }
            ],
            advice: "Foque no impacto social positivo. Construa uma marca que as pessoas confiem e admirem pela sua responsabilidade."
        },
        7: {
            title: "Número 7 - Conhecimento e Espiritualidade",
            description: "Sua empresa possui energia de sabedoria e busca pelo conhecimento. Perfeita para negócios que envolvem pesquisa, análise e expertise técnica.",
            characteristics: [
                { label: "Pontos fortes", value: "Sabedoria, análise, intuição, especialização" },
                { label: "Tipo de negócio", value: "Pesquisa, consultoria, tecnologia, espiritualidade" },
                { label: "Energia", value: "Sábia e analítica" },
                { label: "Potencial", value: "Alto para se tornar referência técnica" }
            ],
            advice: "Posicione-se como especialista no seu campo. Invista em conhecimento e diferenciação técnica."
        },
        8: {
            title: "Número 8 - Poder e Sucesso Material",
            description: "Sua empresa vibra com energia de poder e sucesso financeiro. Ideal para negócios focados em crescimento, lucro e posições de liderança no mercado.",
            characteristics: [
                { label: "Pontos fortes", value: "Ambição, poder, sucesso material, organização" },
                { label: "Tipo de negócio", value: "Finanças, investimentos, corporações, luxo" },
                { label: "Energia", value: "Poderosa e ambiciosa" },
                { label: "Potencial", value: "Muito alto para sucesso financeiro" }
            ],
            advice: "Pense grande e aja com autoridade. Foque em crescimento e resultados financeiros sólidos."
        },
        9: {
            title: "Número 9 - Humanitarismo e Visão Global",
            description: "Sua empresa tem energia humanitária e visão global. Perfeita para negócios que buscam impacto social, transformação e benefício coletivo.",
            characteristics: [
                { label: "Pontos fortes", value: "Humanitarismo, generosidade, visão global, compaixão" },
                { label: "Tipo de negócio", value: "ONGs, impacto social, educação, sustentabilidade" },
                { label: "Energia", value: "Humanitária e transformadora" },
                { label: "Potencial", value: "Excelente para impacto global positivo" }
            ],
            advice: "Foque no impacto positivo no mundo. Construa uma missão que inspire e transforme comunidades."
        },
        11: {
            title: "Número 11 - Inspiração e Intuição (Mestre)",
            description: "Sua empresa possui energia de inspiração e intuição elevada. Potencial para liderar através de visão inovadora e inspiração.",
            characteristics: [
                { label: "Pontos fortes", value: "Inspiração, intuição, inovação, liderança visionária" },
                { label: "Tipo de negócio", value: "Tecnologia inovadora, coaching, arte inspiradora" },
                { label: "Energia", value: "Inspiradora e visionária" },
                { label: "Potencial", value: "Extraordinário para mudança paradigmática" }
            ],
            advice: "Sua empresa pode inspirar mudanças significativas. Confie na sua intuição e visão inovadora."
        },
        22: {
            title: "Número 22 - Construtor Mestre",
            description: "Sua empresa tem energia de manifestação de grandes visões. Potencial para construir algo duradouro e impactante em grande escala.",
            characteristics: [
                { label: "Pontos fortes", value: "Manifestação, construção, visão prática, impacto" },
                { label: "Tipo de negócio", value: "Grandes projetos, infraestrutura, transformação" },
                { label: "Energia", value: "Construtora e manifestadora" },
                { label: "Potencial", value: "Extraordinário para projetos de grande escala" }
            ],
            advice: "Sua empresa pode manifestar grandes visões. Foque em projetos ambiciosos com impacto duradouro."
        },
        33: {
            title: "Número 33 - Mestre Curador",
            description: "Sua empresa possui energia de cura e serviço universal. Potencial para impacto transformador através do amor e compaixão.",
            characteristics: [
                { label: "Pontos fortes", value: "Cura, serviço universal, compaixão, transformação" },
                { label: "Tipo de negócio", value: "Saúde, bem-estar, transformação pessoal" },
                { label: "Energia", value: "Curadora e transformadora" },
                { label: "Potencial", value: "Extraordinário para mudança positiva" }
            ],
            advice: "Sua empresa pode curar e transformar vidas. O serviço desinteressado será seu caminho para o sucesso."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descrição:</strong> ${meaning.description}</p>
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
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Conselho:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Permitir calcular com Enter
document.addEventListener('DOMContentLoaded', function() {
    //console.log('🔧 Configurando listener de Enter para numerologia...');
    
    const input = document.getElementById('companyName');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                //console.log('⌨️ Enter pressionado, calculando...');
                calculateNumerology();
            }
        });
        //console.log('✅ Listener de Enter configurado');
    } else {
        //console.log('⚠️ Input companyName não encontrado');
    }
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