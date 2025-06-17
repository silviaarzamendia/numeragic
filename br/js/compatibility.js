// ============================================
// COMPATIBILIDADE NUMEROLÓGICA - NUMERAGIC.COM
// ============================================

// CONFIGURAÇÃO DOS DROPDOWNS DE DATA
document.addEventListener('DOMContentLoaded', function() {
    function setupDateFields() {
        const person1Type = document.getElementById('person1Type');
        const person2Type = document.getElementById('person2Type');
        const person1DateFields = document.getElementById('person1DateFields');
        const person2DateFields = document.getElementById('person2DateFields');

        person1Type.addEventListener('change', function() {
            person1DateFields.style.display = this.value === 'vida' ? 'block' : 'none';
        });

        person2Type.addEventListener('change', function() {
            person2DateFields.style.display = this.value === 'vida' ? 'block' : 'none';
        });
    }

    setupDateFields();
});

// FUNÇÕES DE CÁLCULO NUMEROLÓGICO BASE
function isVowel(char) {
    return 'AEIOUÁÉÍÓÚÀÈÌÒÙÂÊÎÔÛÃÕÄËÏÖÜ'.includes(char.toUpperCase());
}

function calculateName(name) {
    const letterValues = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8,
        'Á': 1, 'À': 1, 'Â': 1, 'Ã': 1, 'É': 5, 'È': 5, 'Ê': 5, 'Í': 9, 'Ì': 9, 'Î': 9,
        'Ó': 6, 'Ò': 6, 'Ô': 6, 'Õ': 6, 'Ú': 3, 'Ù': 3, 'Û': 3, 'Ç': 3,
        'Ä': 1, 'Ë': 5, 'Ï': 9, 'Ö': 6, 'Ü': 3
    };
    
    let sum = 0;
    for (let char of name.toUpperCase()) {
        if (letterValues[char]) {
            sum += letterValues[char];
        }
    }
    
    while (sum > 9 && sum !== 11 && sum !== 22 && sum !== 33) {
        let newSum = 0;
        while (sum > 0) {
            newSum += sum % 10;
            sum = Math.floor(sum / 10);
        }
        sum = newSum;
    }
    
    return sum;
}

function calculateConsonants(name) {
    const letterValues = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8,
        'Á': 1, 'À': 1, 'Â': 1, 'Ã': 1, 'É': 5, 'È': 5, 'Ê': 5, 'Í': 9, 'Ì': 9, 'Î': 9,
        'Ó': 6, 'Ò': 6, 'Ô': 6, 'Õ': 6, 'Ú': 3, 'Ù': 3, 'Û': 3, 'Ç': 3,
        'Ä': 1, 'Ë': 5, 'Ï': 9, 'Ö': 6, 'Ü': 3
    };
    
    let sum = 0;
    for (let char of name.toUpperCase()) {
        if (letterValues[char] && !isVowel(char)) {
            sum += letterValues[char];
        }
    }
    
    while (sum > 9 && sum !== 11 && sum !== 22 && sum !== 33) {
        let newSum = 0;
        while (sum > 0) {
            newSum += sum % 10;
            sum = Math.floor(sum / 10);
        }
        sum = newSum;
    }
    
    return sum;
}

function calculateLifePath(day, month, year) {
    let sum = day + month + year;
    
    while (sum > 9 && sum !== 11 && sum !== 22 && sum !== 33) {
        let newSum = 0;
        while (sum > 0) {
            newSum += sum % 10;
            sum = Math.floor(sum / 10);
        }
        sum = newSum;
    }
    
    return sum;
}

// FUNÇÃO PRINCIPAL DE CÁLCULO DE COMPATIBILIDADE
function calculateCompatibility() {
    try {
        const person1Name = document.getElementById('person1Name').value.trim();
        const person2Name = document.getElementById('person2Name').value.trim();
        const person1Type = document.getElementById('person1Type').value;
        const person2Type = document.getElementById('person2Type').value;
        
        if (!person1Name || !person2Name) {
            alert('Por favor, insira ambos os nomes para calcular a compatibilidade.');
            return;
        }
        
        let number1, number2;
        let type1Label, type2Label;
        
        // Calcular número da primeira pessoa
        if (person1Type === 'vida') {
            const day1 = parseInt(document.getElementById('person1Day').value);
            const month1 = parseInt(document.getElementById('person1Month').value);
            const year1 = parseInt(document.getElementById('person1Year').value);
            
            if (!day1 || !month1 || !year1) {
                alert('Por favor, insira a data de nascimento completa da primeira pessoa.');
                return;
            }
            
            number1 = calculateLifePath(day1, month1, year1);
            type1Label = 'Número da Vida';
        } else if (person1Type === 'personalidade') {
            number1 = calculateConsonants(person1Name);
            type1Label = 'Número da Personalidade';
        } else {
            number1 = calculateName(person1Name);
            type1Label = 'Número do Destino';
        }
        
        // Calcular número da segunda pessoa
        if (person2Type === 'vida') {
            const day2 = parseInt(document.getElementById('person2Day').value);
            const month2 = parseInt(document.getElementById('person2Month').value);
            const year2 = parseInt(document.getElementById('person2Year').value);
            
            if (!day2 || !month2 || !year2) {
                alert('Por favor, insira a data de nascimento completa da segunda pessoa.');
                return;
            }
            
            number2 = calculateLifePath(day2, month2, year2);
            type2Label = 'Número da Vida';
        } else if (person2Type === 'personalidade') {
            number2 = calculateConsonants(person2Name);
            type2Label = 'Número da Personalidade';
        } else {
            number2 = calculateName(person2Name);
            type2Label = 'Número do Destino';
        }
        
        // Exibir resultado
        const compatibility = getCompatibilityMeaning(number1, number2, person1Name, person2Name);
        
        // Atualizar interface
        document.getElementById('compatibilityNames').textContent = `${person1Name} & ${person2Name}`;
        document.getElementById('number1Display').textContent = number1;
        document.getElementById('number2Display').textContent = number2;
        document.getElementById('person1Info').textContent = `${person1Name} - ${type1Label}: ${number1}`;
        document.getElementById('person2Info').textContent = `${person2Name} - ${type2Label}: ${number2}`;
        document.getElementById('compatibilityMeaning').innerHTML = compatibility;
        
        // Mostrar resultado
        document.getElementById('compatibilityResult').style.display = 'block';
        
        // Tracking básico SEM dados sensíveis
        trackCalculatorUsage('compatibility', {
            'page_location': window.location.href,
            'language': 'pt-BR',
            'session_calculator_count': getSessionCalculatorCount(),
            'user_type': getUserType(),
            'device_category': getDeviceCategory()
        });
        
        // Scroll para o resultado
        document.getElementById('compatibilityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        // Tracking de erro SEM informações sensíveis
        trackCalculatorError('compatibility', 'calculation_failed');
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
    }
}

// FUNÇÃO PARA OBTER SIGNIFICADO DA COMPATIBILIDADE
function getCompatibilityMeaning(num1, num2, name1, name2) {
    const compatibilityData = {
        // Número 1 compatibilidades
        "1-1": { score: 85, level: "Muito boa", description: "Dois líderes naturais que se entendem perfeitamente", challenges: "Podem competir pela liderança", strengths: "Ambição compartilhada, independência mútua, respeito pela iniciativa" },
        "1-2": { score: 70, level: "Boa", description: "O líder e o cooperador se complementam bem", challenges: "Diferenças nos estilos de tomada de decisão", strengths: "Um lidera, o outro apoia diplomaticamente" },
        "1-3": { score: 88, level: "Muito boa", description: "Liderança + criatividade = combinação poderosa", challenges: "O 3 pode se distrair dos objetivos do 1", strengths: "Inovação prática, comunicação eficaz" },
        "1-4": { score: 65, level: "Boa", description: "Visão + estrutura = potencial de sucesso", challenges: "Ritmos diferentes: rápido vs. metódico", strengths: "O 1 inspira, o 4 constrói sistematicamente" },
        "1-5": { score: 82, level: "Muito boa", description: "Aventura e liderança em perfeita sintonia", challenges: "Ambos podem ser impacientes com a rotina", strengths: "Dinamismo, adaptabilidade, espírito pioneiro" },
        "1-6": { score: 58, level: "Moderada", description: "O líder independente vs. o cuidador responsável", challenges: "Independência vs. responsabilidade familiar", strengths: "O 1 protege, o 6 nutre" },
        "1-7": { score: 74, level: "Boa", description: "Ação + reflexão podem se equilibrar", challenges: "Diferenças de ritmo e estilo social", strengths: "Decisões bem fundamentadas" },
        "1-8": { score: 89, level: "Muito boa", description: "Liderança + sucesso material = poder", challenges: "Competição por controle", strengths: "Sucesso amplificado" },
        "1-9": { score: 63, level: "Boa", description: "Liderança pessoal vs. serviço universal", challenges: "Foco pessoal vs. humanitário", strengths: "Liderança com propósito social" },
        
        // Número 2 compatibilidades
        "2-2": { score: 90, level: "Excelente", description: "Dupla harmonia e compreensão mútua perfeita", challenges: "Podem evitar tomar decisões difíceis", strengths: "Comunicação intuitiva, apoio incondicional" },
        "2-3": { score: 85, level: "Muito boa", description: "Cooperação + expressão = comunicação perfeita", challenges: "O 2 pode ser muito sensível às variações do 3", strengths: "Criatividade equilibrada, expressão harmoniosa" },
        "2-4": { score: 93, level: "Excelente", description: "Cooperação + estabilidade = base sólida", challenges: "Podem ser excessivamente cautelosos", strengths: "Construção paciente e estável" },
        "2-5": { score: 67, level: "Boa", description: "Estabilidade vs. mudança = aprendizado mútuo", challenges: "Necessidades diferentes de segurança", strengths: "O 2 suaviza, o 5 dinamiza" },
        "2-6": { score: 96, level: "Excelente", description: "Cooperação + cuidado = relacionamento perfeito", challenges: "Podem ser superprotetores", strengths: "Harmonia familiar, cuidado mútuo" },
        "2-7": { score: 78, level: "Muito boa", description: "Intuição + sabedoria = compreensão profunda", challenges: "Necessidades sociais diferentes", strengths: "Conexão espiritual profunda" },
        "2-8": { score: 72, level: "Boa", description: "Diplomacia + sucesso material", challenges: "Valores diferentes: emocional vs. material", strengths: "O 2 humaniza o 8, o 8 dá estrutura ao 2" },
        "2-9": { score: 87, level: "Muito boa", description: "Cooperação + humanitarismo universal", challenges: "O 9 pode estar muito focado globalmente", strengths: "Serviço conjunto, compaixão amplificada" },
        
        // Mais compatibilidades
        "3-3": { score: 83, level: "Muito boa", description: "Dupla criatividade e alegria transbordante", challenges: "Podem se dispersar e não concretizar projetos", strengths: "Inspiração mútua, diversão garantida" },
        "3-4": { score: 65, level: "Boa", description: "Criatividade vs. estrutura", challenges: "Ritmos diferentes", strengths: "O 3 inspira, o 4 materializa" },
        "3-5": { score: 91, level: "Excelente", description: "Criatividade + aventura = vida emocionante", challenges: "Podem evitar responsabilidades", strengths: "Versatilidade e experiências ricas" },
        "3-6": { score: 80, level: "Muito boa", description: "Expressão + cuidado", challenges: "O 6 pode ser protetor", strengths: "Arte com propósito" },
        "3-7": { score: 74, level: "Boa", description: "Expressão + reflexão", challenges: "Necessidades sociais diferentes", strengths: "Comunicação profunda" },
        "3-8": { score: 77, level: "Muito boa", description: "Criatividade + sucesso", challenges: "Valores diferentes", strengths: "Arte comercial bem-sucedida" },
        "3-9": { score: 86, level: "Muito boa", description: "Expressão + mensagem universal", challenges: "Profundidade vs. leveza", strengths: "Arte que inspira" },
        
        "4-4": { score: 89, level: "Muito boa", description: "Dupla estabilidade e construção sólida", challenges: "Podem ser rígidos demais", strengths: "Confiabilidade absoluta, construção metódica" },
        "4-5": { score: 55, level: "Moderada", description: "Estabilidade vs. mudança", challenges: "Filosofias opostas", strengths: "Equilíbrio entre base e flexibilidade" },
        "4-6": { score: 93, level: "Excelente", description: "Estabilidade + responsabilidade = família perfeita", challenges: "Podem ser conservadores", strengths: "Lar sólido" },
        "4-7": { score: 81, level: "Muito boa", description: "Estrutura + sabedoria", challenges: "Prático vs. teórico", strengths: "Decisões fundamentadas" },
        "4-8": { score: 87, level: "Muito boa", description: "Construção + sucesso = império", challenges: "Materialismo excessivo", strengths: "Sucesso sustentável" },
        "4-9": { score: 68, level: "Boa", description: "Praticidade + idealismo", challenges: "Concreto vs. abstrato", strengths: "Serviço organizado" },
        
        "5-5": { score: 88, level: "Muito boa", description: "Dupla liberdade e aventura", challenges: "Evitam compromissos", strengths: "Experiências ricas" },
        "5-6": { score: 63, level: "Boa", description: "Liberdade vs. responsabilidade", challenges: "Voar vs. criar raízes", strengths: "O 5 liberta, o 6 estabiliza" },
        "5-7": { score: 75, level: "Boa", description: "Aventura + busca interior", challenges: "Externo vs. interno", strengths: "Jornadas de descoberta" },
        "5-8": { score: 79, level: "Muito boa", description: "Liberdade + ambição material", challenges: "Aventura vs. estabilidade", strengths: "Sucesso dinâmico" },
        "5-9": { score: 84, level: "Muito boa", description: "Liberdade + serviço universal", challenges: "Pessoal vs. humanitário", strengths: "Expansão consciente" },
        
        "6-6": { score: 94, level: "Excelente", description: "Duplo cuidado e responsabilidade familiar", challenges: "Podem ser possessivos", strengths: "Família perfeita, cuidado incondicional" },
        "6-7": { score: 71, level: "Boa", description: "Cuidado + sabedoria espiritual", challenges: "Material vs. espiritual", strengths: "Cuidado consciente" },
        "6-8": { score: 83, level: "Muito boa", description: "Responsabilidade + sucesso material", challenges: "Valores diferentes", strengths: "Sucesso consciente" },
        "6-9": { score: 92, level: "Excelente", description: "Cuidado + compaixão universal", challenges: "Idealistas demais", strengths: "Sabedoria compassiva" },
        
        "7-7": { score: 86, level: "Muito boa", description: "Dupla sabedoria e busca espiritual", challenges: "Podem se isolar do mundo", strengths: "Compreensão profunda, crescimento espiritual" },
        "7-8": { score: 69, level: "Boa", description: "Sabedoria + sucesso material", challenges: "Valores diferentes", strengths: "Sucesso consciente" },
        "7-9": { score: 92, level: "Excelente", description: "Sabedoria + compaixão universal", challenges: "Idealistas demais", strengths: "Sabedoria compassiva" },
        
        "8-8": { score: 84, level: "Muito boa", description: "Duplo poder e ambição", challenges: "Competição excessiva", strengths: "Sucesso amplificado" },
        "8-9": { score: 71, level: "Boa", description: "Sucesso + serviço humanitário", challenges: "Pessoal vs. universal", strengths: "Filantropia eficaz" },
        
        "9-9": { score: 88, level: "Muito boa", description: "Duplo serviço universal", challenges: "Negligenciam o pessoal", strengths: "Impacto mundial" },
        
        // Números mestres
        "1-11": { score: 85, level: "Muito boa", description: "Liderança + inspiração", challenges: "Sensibilidade diferente", strengths: "Liderança inspirada" },
        "2-11": { score: 94, level: "Excelente", description: "Cooperação + inspiração", challenges: "Hipersensibilidade", strengths: "Intuição amplificada" },
        "11-11": { score: 87, level: "Muito boa", description: "Dupla inspiração", challenges: "Sobrecarga energética", strengths: "Conexão telepática" },
        "1-22": { score: 88, level: "Muito boa", description: "Liderança + manifestação", challenges: "Expectativas altas", strengths: "Visão prática" },
        "4-22": { score: 95, level: "Excelente", description: "Estrutura + visão mestre", challenges: "Pressão por perfeição", strengths: "Construção visionária" },
        "6-33": { score: 92, level: "Excelente", description: "Cuidado + amor universal", challenges: "Esgotamento por doar", strengths: "Amor curador" },
        "9-33": { score: 96, level: "Excelente", description: "Serviço + amor universal", challenges: "Intensidade emocional", strengths: "Transformação mundial" }
    };

    // Criar chave para buscar compatibilidade (ordem não importa)
    const key1 = `${num1}-${num2}`;
    const key2 = `${num2}-${num1}`;
    
    let compatibility = compatibilityData[key1] || compatibilityData[key2];
    
    // Se não há dados específicos, calcular compatibilidade básica
    if (!compatibility) {
        const score = calculateBasicCompatibility(num1, num2);
        compatibility = getBasicCompatibility(score);
    }
    
    const scoreColor = getScoreColor(compatibility.score);
    
    let html = `
        <div style="text-align: center; margin-bottom: 25px;">
            <div style="background: ${scoreColor}; color: white; padding: 15px 30px; border-radius: 25px; display: inline-block; font-size: 1.2em; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                ${compatibility.score}% - Compatibilidade ${compatibility.level}
            </div>
        </div>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 12px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px; text-align: center;">Análise de Compatibilidade</h4>
            <p style="font-size: 1.1em; color: #4a5568; margin-bottom: 15px; text-align: center;">
                <strong>${compatibility.description}</strong>
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #e6fffa; padding: 20px; border-radius: 10px; border-left: 4px solid #38a169;">
                <h5 style="color: #38a169; margin-bottom: 10px; font-size: 1.1em;">💪 Forças do Relacionamento</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.strengths}</p>
            </div>
            
            <div style="background: #fff5f5; padding: 20px; border-radius: 10px; border-left: 4px solid #e53e3e;">
                <h5 style="color: #e53e3e; margin-bottom: 10px; font-size: 1.1em;">⚠️ Desafios a Trabalhar</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.challenges}</p>
            </div>
        </div>
        
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; margin: 25px 0;">
            <h4 style="color: white; margin-bottom: 15px; text-align: center;">💡 Dicas para Fortalecer a Relação</h4>
            <div style="color: #f7fafc; line-height: 1.6; text-align: center;">
                ${getRelationshipTips(num1, num2)}
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px; padding: 20px; background: #f8f9ff; border-radius: 10px;">
            <p style="color: #4a5568; margin-bottom: 15px;">
                <strong>Quer uma análise ainda mais completa?</strong>
            </p>
            <p style="color: #666; font-size: 0.95em;">
                Calcule todos os números numerológicos de ambas as pessoas para uma visão 360° da compatibilidade.
            </p>
        </div>
    `;
    
    return html;
}

// FUNÇÕES AUXILIARES DE COMPATIBILIDADE
function calculateBasicCompatibility(num1, num2) {
    const difference = Math.abs(num1 - num2);
    
    if (difference === 0) return 95; // Números idênticos
    if (difference === 1) return 85; // Números consecutivos
    if (difference === 2) return 75; // Diferença pequena
    if (difference === 3) return 65; // Diferença moderada
    if (difference === 4) return 55; // Diferença considerável
    if (difference === 5) return 45; // Diferença grande
    if (difference === 6) return 40; // Diferença muito grande
    if (difference === 7) return 35; // Opostos
    if (difference === 8) return 30; // Muito diferentes
    return 25; // Extremamente diferentes
}

function getBasicCompatibility(score) {
    if (score >= 90) return { score, level: "Excelente", description: "Harmonia natural e compreensão intuitiva", challenges: "Podem se acomodar na zona de conforto", strengths: "Sintonia perfeita e apoio mútuo" };
    if (score >= 75) return { score, level: "Muito boa", description: "Grande potencial com pequenos ajustes", challenges: "Pequenas diferenças de perspectiva", strengths: "Complementaridade e crescimento mútuo" };
    if (score >= 60) return { score, level: "Boa", description: "Compatível com esforço mútuo", challenges: "Requer comunicação e compreensão", strengths: "Aprendizado e evolução conjunta" };
    if (score >= 45) return { score, level: "Moderada", description: "Requer trabalho e paciência", challenges: "Diferenças significativas de valores", strengths: "Oportunidade de crescimento pessoal" };
    if (score >= 30) return { score, level: "Desafiadora", description: "Possível com muito esforço", challenges: "Visões de mundo muito diferentes", strengths: "Potencial de transformação mútua" };
    return { score, level: "Difícil", description: "Grandes diferenças que requerem transformação", challenges: "Conflitos fundamentais de personalidade", strengths: "Crescimento através de desafios extremos" };
}

function getScoreColor(score) {
    if (score >= 90) return '#38a169'; // Verde
    if (score >= 75) return '#48bb78'; // Verde claro
    if (score >= 60) return '#68d391'; // Verde mais claro
    if (score >= 45) return '#f6ad55'; // Laranja
    if (score >= 30) return '#fc8181'; // Vermelho claro
    return '#e53e3e'; // Vermelho
}

function getRelationshipTips(num1, num2) {
    const tips = {
        "1-1": "Alternem a liderança e respeitem o espaço individual de cada um.",
        "1-2": "O 1 deve valorizar a sensibilidade do 2, e o 2 deve apoiar as iniciativas do 1.",
        "1-3": "Canalizem a criatividade do 3 para os objetivos práticos do 1.",
        "2-2": "Pratiquem tomar decisões juntos sem procrastinar.",
        "2-3": "O 2 deve dar espaço para a expressão do 3, que deve ser mais sensível.",
        "3-3": "Definam metas concretas para não se dispersarem.",
        "4-4": "Introduzam novidades e flexibilidade na rotina.",
        "5-5": "Criem uma base estável para suas aventuras conjuntas.",
        "6-6": "Cuidem também de vocês mesmos, não apenas dos outros.",
        "7-7": "Equilibrem a introspecção com atividades sociais.",
        "8-8": "Colaborem em vez de competir, focando em objetivos compartilhados.",
        "9-9": "Não se esqueçam das necessidades pessoais enquanto servem ao mundo."
    };
    
    const key1 = `${num1}-${num2}`;
    const key2 = `${num2}-${num1}`;
    
    return tips[key1] || tips[key2] || "Conversem abertamente sobre suas diferenças e encontrem pontos em comum para construir uma base sólida de relacionamento.";
}

// FUNÇÕES DE TRACKING SEM DADOS SENSÍVEIS
function trackCalculatorUsage(calculatorType, data) {
    if (typeof gtag !== 'undefined') {
        gtag('event', 'calculator_used', {
            'calculator_type': calculatorType,
            'page_location': data.page_location || window.location.href,
            'language': data.language || 'pt-BR',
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
            'language': 'pt-BR'
        });
    }
}

// FUNÇÕES AUXILIARES PARA TRACKING
function getSessionCalculatorCount() {
    // Conta quantas vezes calculadoras foram usadas nesta sessão
    let count = sessionStorage.getItem('calculator_count') || 0;
    count = parseInt(count) + 1;
    sessionStorage.setItem('calculator_count', count);
    return count;
}

function getUserType() {
    // Determina tipo de usuário baseado no comportamento
    const calculatorCount = sessionStorage.getItem('calculator_count') || 0;
    if (calculatorCount > 3) return 'engaged';
    if (calculatorCount > 1) return 'returning';
    return 'new';
}

function getDeviceCategory() {
    // Detecta categoria do dispositivo
    const width = window.innerWidth;
    if (width <= 768) return 'mobile';
    if (width <= 1024) return 'tablet';
    return 'desktop';
}