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

function calculateLuckyNumbers() {
    const name = document.getElementById('luckyName').value.trim();
    const day = parseInt(document.getElementById('luckyDay').value);
    const month = parseInt(document.getElementById('luckyMonth').value);
    const year = parseInt(document.getElementById('luckyYear').value);
    
    if (!name || !day || !month || !year) {
        alert('Please complete all fields');
        return;
    }

    if (day < 1 || day > 31 || month < 1 || month > 12 || year < 1900 || year > 2025) {
        alert('Please enter a valid date');
        return;
    }

    // Calculate base numbers
    const destinyNumber = calculateDestinyNumber(name);
    const lifePathNumber = calculateLifePathNumber(day, month, year);
    const personalityNumber = calculatePersonalityNumber(name);
    
    // Generate lucky numbers
    const luckyNumbers = generateLuckyNumbers(destinyNumber, lifePathNumber, personalityNumber, day, month, year);
    
    // Show result
    document.getElementById('luckyResultName').textContent = name;
    document.getElementById('mainLuckyNumbers').textContent = luckyNumbers.main.join(' - ');
    document.getElementById('luckyMeaningContent').innerHTML = getLuckyNumbersMeaning(luckyNumbers, destinyNumber, lifePathNumber);
    document.getElementById('luckyResult').style.display = 'block';
    
    gtag('event', 'calculator_used', {
        'calculator_type': 'lucky_numbers',
        'page_location': 'en_home',  // 👈 DIFERENTE
        'user_name_length': name.length,
        'birth_year': year
    });
    // Scroll to result
    document.getElementById('luckyResult').scrollIntoView({ behavior: 'smooth' });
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
    
    // Main numbers (5 most important numbers)
    numbers.main = [
        destiny,
        lifePath,
        personality,
        reduceToSingleDigit(day + month),
        reduceToSingleDigit(destiny + lifePath)
    ];
    
    // Remove duplicates and sort
    numbers.main = [...new Set(numbers.main)].sort((a, b) => a - b);
    
    // If we have less than 5, add more based on combinations
    while (numbers.main.length < 5) {
        const newNum = reduceToSingleDigit(numbers.main[0] + numbers.main[numbers.main.length - 1] + numbers.main.length);
        if (!numbers.main.includes(newNum)) {
            numbers.main.push(newNum);
        } else {
            numbers.main.push(reduceToSingleDigit(newNum + 1));
        }
    }
    
    numbers.main = numbers.main.slice(0, 5).sort((a, b) => a - b);
    
    // Abundance numbers (for money and material success)
    numbers.abundance = [
        reduceToSingleDigit(destiny * 2),
        reduceToSingleDigit(lifePath + 8), // 8 is the number of material success
        reduceToSingleDigit(day + month + 1), // 1 is the number of leadership
        reduceToSingleDigit(destiny + lifePath + personality)
    ];
    numbers.abundance = [...new Set(numbers.abundance)].slice(0, 3);
    
    // Harmony numbers (for relationships and love)
    numbers.harmony = [
        reduceToSingleDigit(personality + 2), // 2 is the number of cooperation
        reduceToSingleDigit(destiny + 6), // 6 is the number of love
        reduceToSingleDigit(month + 9) // 9 is the universal number
    ];
    numbers.harmony = [...new Set(numbers.harmony)].slice(0, 3);
    
    // Action numbers (for new beginnings)
    numbers.action = [
        reduceToSingleDigit(lifePath + 1), // 1 is the number of new beginnings
        reduceToSingleDigit(destiny + 3), // 3 is the number of creativity
        reduceToSingleDigit(day + 5) // 5 is the number of change
    ];
    numbers.action = [...new Set(numbers.action)].slice(0, 3);
    
    // Favorable days of the month
    numbers.favorableDays = [
        day,
        reduceToSingleDigit(destiny),
        reduceToSingleDigit(lifePath),
        reduceToSingleDigit(day + destiny),
        reduceToSingleDigit(month + lifePath)
    ];
    numbers.favorableDays = [...new Set(numbers.favorableDays)].filter(d => d <= 31).slice(0, 5);
    
    return numbers;
}

function getLuckyNumbersMeaning(luckyNumbers, destiny, lifePath) {
    const powerMeaning = getPowerNumberMeaning(luckyNumbers.power);
    
    let html = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #fff5f5; padding: 20px; border-radius: 12px; border-left: 4px solid #e53e3e;">
                <h4 style="color: #e53e3e; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🎯</span> Power Number
                </h4>
                <div style="font-size: 2em; font-weight: bold; color: #e53e3e; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.power}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">${powerMeaning}</p>
            </div>
            
            <div style="background: #f0fff4; padding: 20px; border-radius: 12px; border-left: 4px solid #38a169;">
                <h4 style="color: #38a169; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">💰</span> Abundance Numbers
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #38a169; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.abundance.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">For finances, investments and material success</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #fef5e7; padding: 20px; border-radius: 12px; border-left: 4px solid #d69e2e;">
                <h4 style="color: #d69e2e; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">❤️</span> Harmony Numbers
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #d69e2e; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.harmony.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">For love, relationships and heart matters</p>
            </div>
            
            <div style="background: #e6fffa; padding: 20px; border-radius: 12px; border-left: 4px solid #319795;">
                <h4 style="color: #319795; margin-bottom: 10px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🚀</span> Action Numbers
                </h4>
                <div style="font-size: 1.5em; font-weight: bold; color: #319795; text-align: center; margin: 10px 0;">
                    ${luckyNumbers.action.join(' - ')}
                </div>
                <p style="color: #2d3748; font-size: 0.9em; text-align: center;">For new projects and important decisions</p>
            </div>
        </div>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 12px; margin: 20px 0; border-left: 4px solid #667eea;">
            <h4 style="color: #667eea; margin-bottom: 15px; display: flex; align-items: center;">
                <span style="margin-right: 8px;">📅</span> Favorable Days of the Month
            </h4>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                ${luckyNumbers.favorableDays.map(day => 
                    `<div style="background: #667eea; color: white; padding: 8px 12px; border-radius: 8px; font-weight: bold;">${day}</div>`
                ).join('')}
            </div>
            <p style="color: #4a5568; margin-top: 15px; text-align: center; font-size: 0.9em;">
                These days of the month are especially favorable for you
            </p>
        </div>
        
        <div style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 25px; border-radius: 15px; margin: 25px 0; color: white;">
            <h4 style="color: white; margin-bottom: 15px; text-align: center;">✨ How to Use Your Lucky Numbers</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9em; color: white">
                <div>
                    <p style="color: white"><strong>🎲 For Lottery:</strong> Use your main numbers or combine them with abundance numbers</p>
                    <p style="color: white"><strong>🏠 Addresses:</strong> Look for houses or offices that add up to one of your main numbers</p>
                    <p style="color: white"><strong>📞 Codes:</strong> Incorporate your power numbers in important passwords</p>
                </div>
                <div>
                    <p style="color: white"><strong>💼 Business:</strong> Launch projects on favorable days using action numbers</p>
                    <p style="color: white"><strong>💕 Love:</strong> Use harmony numbers for special dates and romantic decisions</p>
                    <p style="color: white"><strong>💰 Finance:</strong> Consider abundance numbers for important investments</p>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

function getPowerNumberMeaning(number) {
    const meanings = {
        1: "Leadership and new beginnings. Use it to start important projects.",
        2: "Cooperation and diplomacy. Perfect for partnerships and teamwork.",
        3: "Creativity and communication. Ideal for artistic expression and social activities.",
        4: "Stability and construction. Excellent for investments and solid foundations.",
        5: "Freedom and adventure. Use it for important changes and new experiences.",
        6: "Love and responsibility. Perfect for family, home and caring for others.",
        7: "Wisdom and intuition. Ideal for important decisions and spiritual search.",
        8: "Material success and power. Excellent for business and financial achievements.",
        9: "Universal service and wisdom. Perfect for humanitarian causes and helping others.",
        11: "Inspiration and elevated intuition. Use it for important visionary decisions.",
        22: "Manifestation of great visions. Ideal for ambitious and lasting projects.",
        33: "Universal love and healing. Perfect for selfless service and transformation."
    };
    
    return meanings[number] || "Special number with unique energy for your personal growth.";
}

// Additional styles for form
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