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
    
    /*console.log('📝 Dados digitados:', {
        day: day || 'NÃO',
        month: month || 'NÃO',
        year: year || 'NÃO'
    });*/
    
    // 🚨 TRACKING: Erros
    if (!day || !month || !year) {
        //console.log('🚨 Erro: Data incompleta');
        trackBusinessError('incomplete_date_life_path', 'medium');
        alert('Por favor, complete toda sua data de nascimento');
        return;
    }

    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        //console.log('🚨 Erro: Data inválida');
        trackBusinessError('invalid_date_life_path', 'low');
        alert('Por favor, digite uma data válida');
        return;
    }

    try {
        //console.log('🔢 Calculando número do caminho de vida...');
        
        // Reduzir cada componente separadamente
        const reducedDay = reduceToSingleDigit(day);
        const reducedMonth = reduceToSingleDigit(month);
        const reducedYear = reduceToSingleDigit(year);
        
        // Somar os componentes reduzidos
        const sum = reducedDay + reducedMonth + reducedYear;
        const finalNumber = reduceToSingleDigit(sum);

        // Formatar data para exibir
        const monthNames = ["", "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho",
                           "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"];
        const formattedDate = `${day} de ${monthNames[month]} de ${year}`;

        // Mostrar resultado
        document.getElementById('lifePathDate').textContent = formattedDate;
        document.getElementById('lifePathNumber').textContent = finalNumber;
        document.getElementById('lifePathMeaningContent').innerHTML = getLifePathMeaning(finalNumber);
        document.getElementById('lifePathResult').style.display = 'block';
        
        //console.log('✅ Cálculo do número do caminho de vida completado');
        
        // 🚀 TRACKING COMERCIAL COMPLETO
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Enviando tracking comercial...');
        
        // Evento principal
        trackCalculatorUsage('life_path', {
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
        
        //console.log('📊 Tracking do número do caminho de vida enviado');
        
        // Scroll ao resultado
        document.getElementById('lifePathResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Erro no cálculo:', error);
        trackCalculatorError(calculatorType, 'calculation_failed');
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
    }
}

function getLifePathMeaning(number) {
    const meanings = {
        1: {
            title: "O Caminho do Pioneiro",
            description: "Seu caminho de vida é marcado pela liderança e inovação. Você veio aprender a ser independente e liderar com confiança.",
            lessons: "Desenvolver independência, liderança natural e capacidade de iniciar projetos",
            challenges: "Superar o egoísmo, impaciência e tendência a ser muito dominante",
            opportunities: "Empreendedorismo, liderança, inovação e abrir novos caminhos",
            evolution: "De dependente a líder, de seguidor a pioneiro",
            advice: "Confie nos seus instintos e não tenha medo de tomar a iniciativa. Seu propósito é liderar e inspirar outros através do exemplo."
        },
        2: {
            title: "O Caminho do Cooperador",
            description: "Seu caminho se centra na cooperação e diplomacia. Você veio aprender o valor de trabalhar em equipe e criar harmonia.",
            lessons: "Desenvolver cooperação, diplomacia e sensibilidade em relação aos outros",
            challenges: "Superar a indecisão, dependência excessiva e falta de confiança",
            opportunities: "Mediação, trabalho em equipe, colaborações e criar paz",
            evolution: "De conflituoso a pacificador, de individualista a colaborador",
            advice: "Sua força está na união com outros. Desenvolva sua intuição e aprenda a mediar conflitos."
        },
        3: {
            title: "O Caminho do Comunicador",
            description: "Seu caminho está cheio de criatividade e expressão. Você veio aprender a se comunicar com alegria e inspirar outros.",
            lessons: "Desenvolver criatividade, comunicação efetiva e capacidade de inspirar",
            challenges: "Superar a dispersão, superficialidade e falta de foco",
            opportunities: "Arte, comunicação, entretenimento e inspirar alegria nos outros",
            evolution: "De tímido a expressivo, de sério a alegre",
            advice: "Use sua criatividade para iluminar o mundo. Sua missão é trazer alegria e beleza para a vida das pessoas."
        },
        4: {
            title: "O Caminho do Construtor",
            description: "Seu caminho envolve construir bases sólidas e sistemas duradouros. Você veio aprender paciência e determinação.",
            lessons: "Desenvolver disciplina, organização e capacidade de construir com paciência",
            challenges: "Superar a rigidez, teimosia e resistência a mudanças",
            opportunities: "Construção, organização, criação de sistemas duradouros",
            evolution: "De desorganizado a metódico, de impaciente a perseverante",
            advice: "Seu valor está na capacidade de criar coisas que durem. Seja o alicerce sobre o qual outros podem construir."
        },
        5: {
            title: "O Caminho do Aventureiro",
            description: "Seu caminho está cheio de mudanças e aventuras. Você veio aprender sobre liberdade e explorar novos horizontes.",
            lessons: "Desenvolver adaptabilidade, coragem para mudanças e espírito aventureiro",
            challenges: "Superar a inquietude, impulsividade e dificuldade com compromissos",
            opportunities: "Viagens, mudanças, exploração e trazer progresso",
            evolution: "De restrito a livre, de temeroso a corajoso",
            advice: "Abrace as mudanças como oportunidades de crescimento. Sua missão é mostrar aos outros que a liberdade é possível."
        },
        6: {
            title: "O Caminho do Cuidador",
            description: "Seu caminho é dedicado ao cuidado e responsabilidade pelos outros. Você veio aprender sobre amor incondicional e serviço.",
            lessons: "Desenvolver compaixão, responsabilidade e capacidade de cuidar",
            challenges: "Superar a superproteção, sacrifício excessivo e preocupação constante",
            opportunities: "Cuidado, ensino, cura e criar ambientes harmoniosos",
            evolution: "De egoísta a altruísta, de indiferente a compassivo",
            advice: "Seu coração é sua maior força. Use sua capacidade de amar para curar e nutrir o mundo ao seu redor."
        },
        7: {
            title: "O Caminho do Buscador",
            description: "Seu caminho envolve a busca pela verdade e sabedoria profunda. Você veio aprender sobre espiritualidade e conhecimento.",
            lessons: "Desenvolver intuição, sabedoria e capacidade de análise profunda",
            challenges: "Superar o isolamento, perfeccionismo e tendência ao ceticismo excessivo",
            opportunities: "Pesquisa, espiritualidade, análise e compartilhar sabedoria",
            evolution: "De superficial a profundo, de ignorante a sábio",
            advice: "Confie na sua intuição e busque sempre a verdade mais profunda. Sua missão é iluminar outros com sua sabedoria."
        },
        8: {
            title: "O Caminho do Executivo",
            description: "Seu caminho está focado no sucesso material e poder. Você veio aprender sobre liderança executiva e manifestação material.",
            lessons: "Desenvolver habilidades executivas, ambição equilibrada e senso de justiça",
            challenges: "Superar a ganância, autoritarismo e obsessão pelo poder",
            opportunities: "Liderança empresarial, sucesso financeiro e criação de abundância",
            evolution: "De pobre a próspero, de seguidor a líder executivo",
            advice: "Use seu poder para o bem maior. Sua missão é criar abundância que beneficie a todos."
        },
        9: {
            title: "O Caminho do Humanitário",
            description: "Seu caminho é dedicado ao serviço humanitário e transformação global. Você veio aprender sobre amor universal e compaixão.",
            lessons: "Desenvolver compaixão universal, generosidade e visão global",
            challenges: "Superar o idealismo excessivo, amargura e tendência ao sacrifício extremo",
            opportunities: "Serviço humanitário, transformação social e inspirar mudanças globais",
            evolution: "De egoísta a altruísta, de local a universal",
            advice: "Seu coração abrange toda a humanidade. Use sua compaixão para transformar o mundo."
        },
        11: {
            title: "O Caminho do Inspirador (Mestre)",
            description: "Seu caminho envolve inspirar e iluminar outros através da intuição elevada. Você veio para ser um canal de luz.",
            lessons: "Desenvolver intuição extraordinária, inspiração e liderança espiritual",
            challenges: "Superar a hipersensibilidade, ansiedade e pressão da responsabilidade espiritual",
            opportunities: "Liderança inspiradora, cura espiritual e despertar consciências",
            evolution: "De comum a extraordinário, de seguidor a inspirador",
            advice: "Confie na sua intuição divina. Sua missão é ser um farol de luz para a humanidade."
        },
        22: {
            title: "O Caminho do Construtor Mestre",
            description: "Seu caminho envolve manifestar grandes visões no mundo material. Você veio para construir algo duradouro e transformador.",
            lessons: "Desenvolver visão prática, capacidade de manifestação e liderança construtiva",
            challenges: "Superar a pressão extrema, perfeccionismo paralisante e medo do fracasso",
            opportunities: "Grandes projetos, transformação estrutural e legado duradouro",
            evolution: "De sonhador a realizador, de pequeno a grandioso",
            advice: "Suas visões podem transformar o mundo. Tenha coragem de manifestar seus sonhos mais ambiciosos."
        },
        33: {
            title: "O Caminho do Mestre Curador",
            description: "Seu caminho é dedicado à cura e elevação da consciência humana. Você veio para ser um canal de amor incondicional.",
            lessons: "Desenvolver amor incondicional, capacidade de cura e elevação espiritual",
            challenges: "Superar o autossacrifício extremo, sobrecarga emocional e expectativas irreais",
            opportunities: "Cura profunda, transformação espiritual e elevação da consciência coletiva",
            evolution: "De ferido a curador, de comum a extraordinário",
            advice: "Seu amor pode curar o mundo. Use sua energia para elevar a consciência da humanidade."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descrição:</strong> ${meaning.description}</p>
        <div class="life-path-details">
            <div class="detail-section">
                <h4>📚 Lições a Aprender</h4>
                <p>${meaning.lessons}</p>
            </div>
            <div class="detail-section">
                <h4>⚠️ Desafios a Superar</h4>
                <p>${meaning.challenges}</p>
            </div>
            <div class="detail-section">
                <h4>🚀 Oportunidades</h4>
                <p>${meaning.opportunities}</p>
            </div>
            <div class="detail-section">
                <h4>🌱 Evolução Esperada</h4>
                <p>${meaning.evolution}</p>
            </div>
            <div class="detail-section">
                <h4>💡 Conselho Principal</h4>
                <p style="font-style: italic; color: #667eea;">${meaning.advice}</p>
            </div>
        </div>
    `;
    
    return html;
}

// Permitir calcular com Enter
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('#birthDay, #birthMonth, #birthYear');
    inputs.forEach(input => {
        if (input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    calculateLifePath();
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