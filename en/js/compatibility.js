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

function calculateNumberByType(name, type, day, month, year) {
    switch(type) {
        case 'destiny':
            let sum = 0;
            for (let char of name) {
                if (char.match(/[A-Za-z]/)) {
                    sum += letterToNumber(char);
                }
            }
            return reduceToSingleDigit(sum);
            
        case 'life':
            if (!day || !month || !year) return null;
            const reducedDay = reduceToSingleDigit(day);
            const reducedMonth = reduceToSingleDigit(month);
            const reducedYear = reduceToSingleDigit(year);
            const totalSum = reducedDay + reducedMonth + reducedYear;
            return reduceToSingleDigit(totalSum);
            
        case 'personality':
            let consonantSum = 0;
            for (let char of name) {
                if (isConsonant(char)) {
                    consonantSum += letterToNumber(char);
                }
            }
            return reduceToSingleDigit(consonantSum);
            
        default:
            return null;
    }
}

function calculateCompatibility() {
    //console.log('🎯 calculateCompatibility starting...');
    
    const person1Name = document.getElementById('person1Name').value.trim();
    const person1Type = document.getElementById('person1Type').value;
    const person2Name = document.getElementById('person2Name').value.trim();
    const person2Type = document.getElementById('person2Type').value;
    const startTime = Date.now();
    
    /*console.log('📝 Data entered:', {
        person1: person1Name.length > 0 ? 'YES' : 'NO',
        person2: person2Name.length > 0 ? 'YES' : 'NO',
        type1: person1Type,
        type2: person2Type
    });*/
    
    // 🚨 TRACKING: Errors
    if (!person1Name || !person2Name) {
        //console.log('🚨 Error: Missing names');
        trackCalculatorError('compatibility', 'calculation_failed');
        alert('Please enter both names');
        return;
    }
    
    // Get additional data if necessary
    const person1Day = parseInt(document.getElementById('person1Day').value);
    const person1Month = parseInt(document.getElementById('person1Month').value);
    const person1Year = parseInt(document.getElementById('person1Year').value);
    
    const person2Day = parseInt(document.getElementById('person2Day').value);
    const person2Month = parseInt(document.getElementById('person2Month').value);
    const person2Year = parseInt(document.getElementById('person2Year').value);
    
    try {
        //console.log('🔢 Calculating compatibility...');
        
        // Calculate numbers
        const number1 = calculateNumberByType(person1Name, person1Type, person1Day, person1Month, person1Year);
        const number2 = calculateNumberByType(person2Name, person2Type, person2Day, person2Month, person2Year);
        
        if (number1 === null || number2 === null) {
            trackCalculatorError('compatibility', 'calculation_failed');
            alert('Please complete all required fields');
            return;
        }
        
        // Show result
        document.getElementById('compatibilityNames').textContent = `${person1Name} and ${person2Name}`;
        document.getElementById('number1Display').textContent = number1;
        document.getElementById('number2Display').textContent = number2;
        
        const typeNames = {
            'destiny': 'Destiny Number',
            'life': 'Life Path Number', 
            'personality': 'Personality Number'
        };
        
        document.getElementById('person1Info').textContent = `${person1Name} - ${typeNames[person1Type]}`;
        document.getElementById('person2Info').textContent = `${person2Name} - ${typeNames[person2Type]}`;
        
        document.getElementById('compatibilityMeaningContent').innerHTML = getCompatibilityMeaning(number1, number2, person1Name, person2Name);
        document.getElementById('compatibilityResult').style.display = 'block';
        
        //console.log('✅ Compatibility calculation completed');
        
        // 🚀 COMPLETE COMMERCIAL TRACKING
        const calculationTime = Date.now() - startTime;
        
        //console.log('📊 Sending commercial tracking...');
        
       
        
       
        
        //console.log('📊 Compatibility tracking sent');
        
        // Scroll to result
        document.getElementById('compatibilityResult').scrollIntoView({ behavior: 'smooth' });
        
    } catch (error) {
        //console.log('🚨 Error in calculation:', error);
        console.error('Error:', error);
        alert('Calculation error. Please try again.');
    }
}

// ADDITIONAL HELPER FUNCTIONS
function getCompatibilityLevel(num1, num2) {
    const diff = Math.abs(num1 - num2);
    if (diff === 0) return 'perfect';
    if (diff <= 2) return 'high';
    if (diff <= 4) return 'medium';
    return 'low';
}

function isMasterNumber(number) {
    return [11, 22, 33].includes(number);
}

function getCompatibilityMeaning(num1, num2, name1, name2) {
    const compatibilityData = {
        // Number 1 compatibilities
        "1-1": { score: 85, level: "Very good", description: "Two natural leaders who understand each other perfectly", challenges: "May compete for leadership", strengths: "Shared ambition, mutual independence, respect for initiative" },
        "1-2": { score: 70, level: "Good", description: "The leader and the cooperator complement each other well", challenges: "Differences in decision-making styles", strengths: "One leads, the other supports diplomatically" },
        "1-3": { score: 88, level: "Very good", description: "Leadership + creativity = powerful combination", challenges: "The 3 may get distracted from the 1's goals", strengths: "Practical innovation, effective communication" },
        "1-4": { score: 65, level: "Good", description: "Vision + structure = potential for success", challenges: "Different rhythms: fast vs. methodical", strengths: "The 1 inspires, the 4 builds systematically" },
        "1-5": { score: 82, level: "Very good", description: "Adventure and leadership in perfect harmony", challenges: "Both may be impatient with routine", strengths: "Dynamism, adaptability, pioneering spirit" },
        "1-6": { score: 58, level: "Moderate", description: "The independent leader vs. the responsible caregiver", challenges: "Conflict between freedom and responsibility", strengths: "Balance between ambition and care" },
        "1-7": { score: 72, level: "Good", description: "Practical leadership + deep wisdom", challenges: "Different ways of approaching problems", strengths: "Informed decisions, strategic vision" },
        "1-8": { score: 90, level: "Excellent", description: "Two power numbers that enhance each other", challenges: "May be too competitive", strengths: "Material ambition, shared executive leadership" },
        "1-9": { score: 76, level: "Very good", description: "Personal leadership + humanitarian vision", challenges: "Different priorities: personal vs. universal", strengths: "Amplified positive impact" },
        
        // Number 2 compatibilities
        "2-2": { score: 92, level: "Excellent", description: "Perfect harmony between two cooperative souls", challenges: "May avoid necessary confrontations", strengths: "Mutual understanding, peace, natural diplomacy" },
        "2-3": { score: 85, level: "Very good", description: "Sensitivity + creativity = pure beauty", challenges: "Both may be emotionally variable", strengths: "Artistic inspiration, empathetic communication" },
        "2-4": { score: 88, level: "Very good", description: "Cooperation + stability = solid foundation", challenges: "The 2 may feel limited by the 4's rigidity", strengths: "Harmonious construction, effective teamwork" },
        "2-5": { score: 62, level: "Good", description: "Emotional stability vs. adventurous freedom", challenges: "Different needs for security vs. change", strengths: "The 2 calms, the 5 adventures" },
        "2-6": { score: 95, level: "Excellent", description: "Two caring hearts in perfect harmony", challenges: "May neglect their own needs", strengths: "Unconditional love, mutual service, ideal family" },
        "2-7": { score: 78, level: "Very good", description: "Emotional intuition + spiritual wisdom", challenges: "The 7 may be too reserved for the 2", strengths: "Deep connection, intuitive understanding" },
        "2-8": { score: 70, level: "Good", description: "Sensitivity + executive power", challenges: "Different values: emotional vs. material", strengths: "The 2 humanizes the 8, the 8 gives structure to the 2" },
        "2-9": { score: 87, level: "Very good", description: "Cooperation + universal humanitarianism", challenges: "The 9 may be too globally focused", strengths: "Joint service, amplified compassion" },
        
        // More compatibilities
        "3-3": { score: 83, level: "Very good", description: "Double creativity and overflowing joy", challenges: "May scatter and not complete projects", strengths: "Mutual inspiration, guaranteed fun" },
        "3-4": { score: 65, level: "Good", description: "Creativity vs. structure", challenges: "Different rhythms", strengths: "The 3 inspires, the 4 materializes" },
        "3-5": { score: 91, level: "Excellent", description: "Creativity + adventure = exciting life", challenges: "May avoid responsibilities", strengths: "Versatility and rich experiences" },
        "3-6": { score: 80, level: "Very good", description: "Expression + care", challenges: "The 6 may be protective", strengths: "Art with purpose" },
        "3-7": { score: 74, level: "Good", description: "Expression + reflection", challenges: "Different social needs", strengths: "Deep communication" },
        "3-8": { score: 77, level: "Very good", description: "Creativity + success", challenges: "Different values", strengths: "Successful commercial art" },
        "3-9": { score: 86, level: "Very good", description: "Expression + universal message", challenges: "Depth vs. lightness", strengths: "Art that inspires" },
        
        "4-4": { score: 89, level: "Very good", description: "Double stability and solid construction", challenges: "May be too rigid", strengths: "Absolute reliability, methodical construction" },
        "4-5": { score: 55, level: "Moderate", description: "Stability vs. change", challenges: "Opposite philosophies", strengths: "Balance between foundation and flexibility" },
        "4-6": { score: 93, level: "Excellent", description: "Stability + responsibility = perfect family", challenges: "May be conservative", strengths: "Solid home" },
        "4-7": { score: 81, level: "Very good", description: "Structure + wisdom", challenges: "Practical vs. theoretical", strengths: "Well-founded decisions" },
        "4-8": { score: 87, level: "Very good", description: "Construction + success = empire", challenges: "Excessive materialism", strengths: "Sustainable success" },
        "4-9": { score: 68, level: "Good", description: "Practicality + idealism", challenges: "Concrete vs. abstract", strengths: "Organized service" },
        
        "5-5": { score: 88, level: "Very good", description: "Double freedom and adventure", challenges: "Avoid commitments", strengths: "Rich experiences" },
        "5-6": { score: 63, level: "Good", description: "Freedom vs. responsibility", challenges: "Flying vs. nesting", strengths: "Adventure-home balance" },
        "5-7": { score: 79, level: "Very good", description: "Exploration + search", challenges: "Active vs. contemplative", strengths: "Experiential wisdom" },
        "5-8": { score: 72, level: "Good", description: "Versatility + ambition", challenges: "Resistance to structure", strengths: "Dynamic success" },
        "5-9": { score: 84, level: "Very good", description: "Experience + universal vision", challenges: "Personal vs. universal", strengths: "Global impact" },
        
        "6-6": { score: 91, level: "Excellent", description: "Double love and care", challenges: "Neglect other aspects", strengths: "Perfect home" },
        "6-7": { score: 75, level: "Very good", description: "Care + wisdom", challenges: "The 7 needs space", strengths: "Conscious love" },
        "6-8": { score: 78, level: "Very good", description: "Responsibility + success", challenges: "Family vs. career", strengths: "Prosperous stability" },
        "6-9": { score: 89, level: "Very good", description: "Care + universal service", challenges: "Family vs. world", strengths: "Amplified service" },
        
        "7-7": { score: 86, level: "Very good", description: "Double spiritual search", challenges: "Excessive isolation", strengths: "Deep understanding" },
        "7-8": { score: 67, level: "Good", description: "Wisdom vs. material success", challenges: "Different values", strengths: "Conscious success" },
        "7-9": { score: 92, level: "Excellent", description: "Wisdom + universal compassion", challenges: "Too idealistic", strengths: "Compassionate wisdom" },
        
        "8-8": { score: 84, level: "Very good", description: "Double power and ambition", challenges: "Excessive competition", strengths: "Amplified success" },
        "8-9": { score: 71, level: "Good", description: "Success + humanitarian service", challenges: "Personal vs. universal", strengths: "Effective philanthropy" },
        
        "9-9": { score: 88, level: "Very good", description: "Double universal service", challenges: "Neglect the personal", strengths: "World impact" },
        
        // Master numbers
        "1-11": { score: 85, level: "Very good", description: "Leadership + inspiration", challenges: "Different sensitivity", strengths: "Inspired leadership" },
        "2-11": { score: 94, level: "Excellent", description: "Cooperation + inspiration", challenges: "Hypersensitivity", strengths: "Amplified intuition" },
        "11-11": { score: 87, level: "Very good", description: "Double inspiration", challenges: "Energy overload", strengths: "Telepathic connection" },
        "1-22": { score: 88, level: "Very good", description: "Leadership + manifestation", challenges: "High expectations", strengths: "Practical vision" },
        "4-22": { score: 95, level: "Excellent", description: "Structure + master vision", challenges: "Pressure for perfection", strengths: "Visionary construction" },
        "6-33": { score: 92, level: "Excellent", description: "Care + universal love", challenges: "Exhaustion from giving", strengths: "Healing love" },
        "9-33": { score: 96, level: "Excellent", description: "Service + universal love", challenges: "Emotional intensity", strengths: "World transformation" }
    };

    // Create key to search compatibility (order doesn't matter)
    const key1 = `${num1}-${num2}`;
    const key2 = `${num2}-${num1}`;
    
    let compatibility = compatibilityData[key1] || compatibilityData[key2];
    
    // If no specific data, calculate basic compatibility
    if (!compatibility) {
        const score = calculateBasicCompatibility(num1, num2);
        compatibility = getBasicCompatibility(score);
    }
    
    const scoreColor = getScoreColor(compatibility.score);
    
    let html = `
        <div style="text-align: center; margin-bottom: 25px;">
            <div style="background: ${scoreColor}; color: white; padding: 15px 30px; border-radius: 25px; display: inline-block; font-size: 1.2em; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                ${compatibility.score}% - ${compatibility.level} Compatibility
            </div>
        </div>
        
        <div style="background: #f0f4f8; padding: 20px; border-radius: 12px; margin: 20px 0;">
            <h4 style="color: #2d3748; margin-bottom: 15px; text-align: center;">Compatibility Analysis</h4>
            <p style="font-size: 1.1em; color: #4a5568; margin-bottom: 15px; text-align: center;">
                <strong>${compatibility.description}</strong>
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
            <div style="background: #e6fffa; padding: 20px; border-radius: 10px; border-left: 4px solid #38a169;">
                <h5 style="color: #38a169; margin-bottom: 10px; font-size: 1.1em;">💪 Relationship Strengths</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.strengths}</p>
            </div>
            
            <div style="background: #fff5f5; padding: 20px; border-radius: 10px; border-left: 4px solid #e53e3e;">
                <h5 style="color: #e53e3e; margin-bottom: 10px; font-size: 1.1em;">⚠️ Challenges to Work On</h5>
                <p style="color: #2d3748; line-height: 1.5;">${compatibility.challenges}</p>
            </div>
        </div>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 10px; margin: 20px 0;">
            <h5 style="color: #667eea; margin-bottom: 15px; text-align: center;">💡 Tips to Improve the Relationship</h5>
            <div style="color: #4a5568; line-height: 1.6;">
                ${getCompatibilityAdvice(num1, num2, compatibility.level)}
            </div>
        </div>
    `;
    
    return html;
}

function calculateBasicCompatibility(num1, num2) {
    const diff = Math.abs(num1 - num2);
    if (diff === 0) return 85;
    if (diff === 1 || diff === 2) return 75;
    if (diff === 3 || diff === 4) return 65;
    return 55;
}

function getBasicCompatibility(score) {
    if (score >= 80) return { score, level: "Very good", description: "Numbers with good natural affinity", challenges: "Small differences in approach", strengths: "Mutual understanding and similar goals" };
    if (score >= 65) return { score, level: "Good", description: "Compatibility that requires mutual work", challenges: "Different ways of seeing life", strengths: "Mutual growth and learning" };
    return { score, level: "Moderate", description: "Relationship that needs conscious effort", challenges: "Significant differences in perspective", strengths: "Opportunity for growth and balance" };
}

function getScoreColor(score) {
    if (score >= 90) return '#38a169';
    if (score >= 75) return '#68d391';
    if (score >= 60) return '#4fd1c7';
    if (score >= 45) return '#f6e05e';
    if (score >= 30) return '#fc8181';
    return '#e53e3e';
}

function getCompatibilityAdvice(num1, num2, level) {
    const advice = {
        "Excellent": `
            <p>• <strong>Celebrate your natural connection:</strong> You have exceptional compatibility that is a rare gift.</p>
            <p>• <strong>Maintain individuality:</strong> Although you understand each other well, each should preserve their unique identity.</p>
            <p>• <strong>Grow together:</strong> Use this harmony as a foundation to achieve greater goals.</p>
        `,
        "Very good": `
            <p>• <strong>Work on small differences:</strong> Your compatibility is high, you just need minor adjustments.</p>
            <p>• <strong>Communicate openly:</strong> Talk about each other's expectations and needs.</p>
            <p>• <strong>Support each other's dreams:</strong> You're a great team when you consciously support each other.</p>
        `,
        "Good": `
            <p>• <strong>Invest in mutual understanding:</strong> Dedicate time to understanding each other's perspectives.</p>
            <p>• <strong>Celebrate differences:</strong> What makes you different can be your greatest strength.</p>
            <p>• <strong>Develop patience:</strong> The best relationships require time and dedication to flourish.</p>
        `,
        "Moderate": `
            <p>• <strong>Work consciously:</strong> This relationship needs intentional effort from both parties.</p>
            <p>• <strong>Find common ground:</strong> Focus on the values and goals you share.</p>
            <p>• <strong>Practice empathy:</strong> Take time to truly understand the other's perspective.</p>
        `
    };
    
    return advice[level] || advice["Moderate"];
}

// Event listeners to show/hide date fields
document.getElementById('person1Type').addEventListener('change', function() {
    const dateFields = document.getElementById('person1DateFields');
    dateFields.style.display = this.value === 'life' ? 'block' : 'none';
});

document.getElementById('person2Type').addEventListener('change', function() {
    const dateFields = document.getElementById('person2DateFields');
    dateFields.style.display = this.value === 'life' ? 'block' : 'none';
});

// Additional styles for input fields
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[type="text"], input[type="number"], select');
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

// HELPER FUNCTIONS FOR BUSINESS INTELLIGENCE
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

// ADDITIONAL FUNCTIONS (need to be defined if missing from gtm-events-v3.js)
function getTimeOnPage() {
    // This should be defined in gtm-events-v3.js - if not available, add fallback
    if (typeof window.pageStartTime !== 'undefined') {
        return Math.floor((Date.now() - window.pageStartTime) / 1000);
    }
    return 0;
}

function getScrollPercentage() {
    // This should be defined in gtm-events-v3.js - if not available, add fallback
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    return scrollHeight > 0 ? Math.round((scrollTop / scrollHeight) * 100) : 0;
}

// AGREGAR AL FINAL DE en/js/compatibility.js:
function trackCalculatorUsage(calculatorType, data) {
    if (typeof gtag !== 'undefined') {
        gtag('event', 'calculator_used', {
            'calculator_type': calculatorType,
            'page_location': data.page_location || window.location.href,
            'language': data.language || 'en',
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
            'language': 'en'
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