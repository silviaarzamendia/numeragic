// Mapeamento de letras para números
function letterToNumber(letter) {
    const mapping = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8
    };
    return mapping[letter.toUpperCase()] || 0;
}

function isConsonant(letter) {
    const vowels = 'AEIOU';
    return letter.match(/[A-Za-z]/) && !vowels.includes(letter.toUpperCase());
}

function reduceToSingleDigit(num) {
    // Mantém números mestres 11, 22, 33
    if (num === 11 || num === 22 || num === 33) return num;
    
    while (num > 9) {
        num = num.toString().split('').reduce((sum, digit) => sum + parseInt(digit), 0);
        if (num === 11 || num === 22 || num === 33) break;
    }
    return num;
}

function calculateLuckyNumbers() {
    const name = document.getElementById('luckyName').value.trim();
    const day = parseInt(document.getElementById('luckyDay').value);
    const month = parseInt(document.getElementById('luckyMonth').value);
    const year = parseInt(document.getElementById('luckyYear').value);

    // Validações
    if (!name || !day || !month || !year) {
        alert('Por favor, complete todos os campos');
        return;
    }

    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        alert('Por favor, digite uma data válida');
        return;
    }

    try {
        // Calcular números base
        const destinyNumber = calculateDestinyNumber(name);
        const lifePathNumber = calculateLifePathNumber(day, month, year);
        const personalityNumber = calculatePersonalityNumber(name);
        
        // Gerar números da sorte
        const luckyNumbers = generateLuckyNumbers(destinyNumber, lifePathNumber, personalityNumber, day, month, year);
        
        // Mostrar resultado
        document.getElementById('luckyResultName').textContent = name;
        document.getElementById('mainLuckyNumbers').textContent = luckyNumbers.main.join(' - ');
        document.getElementById('luckyMeaningContent').innerHTML = getLuckyNumbersMeaning(luckyNumbers, destinyNumber, lifePathNumber);
        document.getElementById('luckyResult').style.display = 'block';
        
        // Scroll para o resultado
        document.getElementById('luckyResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro no cálculo. Tente novamente.');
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
    
    // Números principais (5 números mais importantes)
    numbers.main = [
        destiny,
        lifePath,
        personality,
        reduceToSingleDigit(day + month),
        reduceToSingleDigit(destiny + lifePath)
    ];
    
    // Eliminar duplicados e ordenar
    numbers.main = [...new Set(numbers.main)].sort((a, b) => a - b);
    
    // Se tivermos menos de 5, adicionar mais baseados em combinações
    while (numbers.main.length < 5) {
        const newNum = reduceToSingleDigit(numbers.main[0] + numbers.main[numbers.main.length - 1] + numbers.main.length);
        if (!numbers.main.includes(newNum)) {
            numbers.main.push(newNum);
        } else {
            numbers.main.push(reduceToSingleDigit(newNum + 1));
        }
    }
    
    numbers.main = numbers.main.slice(0, 5).sort((a, b) => a - b);
    
    // Números de abundância (para dinheiro e sucesso material)
    numbers.abundance = [
        reduceToSingleDigit(destiny * 2),
        reduceToSingleDigit(lifePath + 8), // 8 é o número do sucesso material
        reduceToSingleDigit(day + month + 1), // 1 é o número da liderança
        reduceToSingleDigit(destiny + lifePath + personality)
    ];
    numbers.abundance = [...new Set(numbers.abundance)].sort((a, b) => a - b);
    
    // Números de harmonia (para relacionamentos e amor)
    numbers.harmony = [
        reduceToSingleDigit(personality + 2), // 2 é o número da cooperação
        reduceToSingleDigit(lifePath + 6), // 6 é o número do amor
        reduceToSingleDigit(day + 9), // 9 é o número da compaixão
        reduceToSingleDigit(destiny + personality)
    ];
    numbers.harmony = [...new Set(numbers.harmony)].sort((a, b) => a - b);
    
    // Números de ação (para novos começos e iniciativas)
    numbers.action = [
        reduceToSingleDigit(destiny + 1), // 1 é o número da ação
        reduceToSingleDigit(lifePath + 5), // 5 é o número da mudança
        reduceToSingleDigit(month + year % 100),
        reduceToSingleDigit(personality + 3) // 3 é o número da criatividade
    ];
    numbers.action = [...new Set(numbers.action)].sort((a, b) => a - b);
    
    // Dias favoráveis do mês
    numbers.favorableDays = [
        destiny,
        lifePath,
        personality,
        reduceToSingleDigit(day),
        reduceToSingleDigit(destiny + lifePath),
        reduceToSingleDigit(day + month)
    ];
    numbers.favorableDays = [...new Set(numbers.favorableDays)].filter(day => day <= 31).sort((a, b) => a - b);
    
    return numbers;
}

function getLuckyNumbersMeaning(luckyNumbers, destinyNumber, lifePathNumber) {
    const html = `
        <div style="background: #f0f8ff; padding: 25px; border-radius: 15px; margin: 20px 0; border-left: 5px solid #667eea;">
            <h4 style="color: #667eea; margin-bottom: 15px; text-align: center; font-size: 1.3em;">
                🎲 Seu Número de Poder: ${luckyNumbers.power}
            </h4>
            <p style="color: #2d3748; text-align: center; font-size: 1.1em; font-weight: 500;">
                ${getPowerNumberMeaning(luckyNumbers.power)}
            </p>
        </div>
        
        <div style="background: #f0fff4; padding: 20px; border-radius: 12px; margin: 20px 0; border-left: 4px solid #38a169;">
            <h4 style="color: #38a169; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">💰</span> Números de Abundância
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #38a169; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.abundance.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para finanças, investimentos e sucesso material</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #fef5e7; padding: 20px; border-radius: 12px; border-left: 4px solid #d69e2e;">
                <h4 style="color: #d69e2e; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">❤️</span> Números de Harmonia
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #d69e2e; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.harmony.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para amor, relacionamentos e assuntos do coração</p>
            </div>
            
            <div style="background: #e6fffa; padding: 20px; border-radius: 12px; border-left: 4px solid #319795;">
                <h4 style="color: #319795; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🚀</span> Números de Ação
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #319795; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.action.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">Para novos projetos e decisões importantes</p>
            </div>
        </div>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 12px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h4 style="color: #667eea; margin-bottom: 15px; display: flex; align-items: center;">
                <span style="margin-right: 8px;">📅</span> Dias Favoráveis do Mês
            </h4>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                ${luckyNumbers.favorableDays.map(day => 
                    `<div style="background: #667eea; color: white; padding: 8px 12px; border-radius: 8px; font-weight: bold;">${day}</div>`
                ).join('')}
            </div>
            <p style="color: #4a5568; margin-top: 15px; text-align: center; font-size: 0.9em;">
                Estes dias do mês são especialmente favoráveis para você
            </p>
        </div>
        
        <div style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 25px; border-radius: 15px; margin: 25px 0; color: white;">
            <h4 style="color: white; margin-bottom: 15px; text-align: center;">✨ Como Usar seus Números da Sorte</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9em; color: white">
                <div>
                    <p style="color: white"><strong>🎲 Para Loterias:</strong> Use seus números principais ou combine-os com números de abundância</p>
                    <p style="color: white"><strong>🏠 Endereços:</strong> Procure casas ou escritórios que somem a um dos seus números principais</p>
                    <p style="color: white"><strong>📞 Códigos:</strong> Incorpore seus números de poder em senhas importantes</p>
                </div>
                <div>
                    <p style="color: white"><strong>💼 Negócios:</strong> Lance projetos em dias favoráveis usando números de ação</p>
                    <p style="color: white"><strong>💕 Amor:</strong> Use números de harmonia para datas especiais e decisões românticas</p>
                    <p style="color: white"><strong>💰 Finanças:</strong> Considere números de abundância para investimentos importantes</p>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

function getPowerNumberMeaning(number) {
    const meanings = {
        1: "Liderança e novos começos. Use-o para iniciar projetos importantes.",
        2: "Cooperação e diplomacia. Perfeito para parcerias e trabalhos em equipe.",
        3: "Criatividade e comunicação. Ideal para expressão artística e social.",
        4: "Estabilidade e construção. Excelente para investimentos e bases sólidas.",
        5: "Liberdade e aventura. Use-o para mudanças importantes e novas experiências.",
        6: "Amor e responsabilidade. Perfeito para família, lar e cuidado com outros.",
        7: "Sabedoria e intuição. Ideal para decisões importantes e busca espiritual.",
        8: "Sucesso material e poder. Excelente para negócios e conquistas financeiras.",
        9: "Serviço universal e sabedoria. Perfeito para causas humanitárias e ajuda.",
        11: "Inspiração e intuição elevada. Use-o para decisões visionárias importantes.",
        22: "Manifestação de grandes visões. Ideal para projetos ambiciosos e duradouros.",
        33: "Amor universal e cura. Perfeito para serviço desinteressado e transformação."
    };
    
    return meanings[number] || "Número especial com energia única para seu crescimento pessoal.";
}

// Estilos adicionais para formulário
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