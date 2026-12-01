<?php
$page_title = "Numerology Oracle | Free Mystical Answers to Your Questions | Numeragic";
$page_description = "Ask the Numerology Oracle about love, work, money and more. Receive instant numerological guidance for entertainment. Try it free now!";
$page_keywords = "mystical oracle numerology, spiritual oracle free, numerology divination free, esoteric numerology oracle, mystical questions answers, spiritual guidance entertainment, fortune oracle free";
$current_page = "numerology-oracle";

include 'includes/header.php';
?>

<header class="header">
    <h1>🔮 Numerological Oracle</h1>
    <p>Ask the numerology universe about any aspect of your life</p>
</header>

<section class="calculator-section oracle">
    <div class="oracle-container">
        
        <form class="oracle-form" id="oracleForm">
            <div class="oracle-input-group">
                <label for="consultArea" class="oracle-label">Choose a topic:</label>
                <select id="consultArea" name="consultArea" class="oracle-select">
                    <option value="general">🌟 General Consultation</option>
                    <option value="amor">💕 Love and Relationships</option>
                    <option value="trabajo">💼 Work and Career</option>
                    <option value="dinero">💰 Money and Abundance</option>
                    <option value="familia">🏠 Family and Home</option>
                    <option value="crecimiento">🌱 Personal Growth</option>
                </select>
            </div>
            
            <div class="oracle-question-prompt">
                <p>Ask your question mentally and focus on it...</p>
            </div>
            
            <button type="button" class="oracle-btn" onclick="consultOracle()" id="oracleBtn">
                🔮 Consult the Oracle
            </button>
        </form>
        
        <div class="oracle-crystal-container" id="crystalContainer">
            <div class="oracle-crystal-ball" id="crystalBall">
                <img src="<?php echo asset("en/images/magic-ball.webp"); ?>" alt="Mystical crystal ball">
                <div class="oracle-number-reveal" id="numberReveal"></div>
            </div>
        </div>
        
        <div class="oracle-result" id="result">
            <div class="oracle-result-card">
                <div class="oracle-result-number" id="resultNumber"></div>
                <div class="oracle-result-interpretation" id="resultInterpretation"></div>
                <div class="oracle-result-area" id="resultArea"></div>
                <button class="oracle-ask-again" onclick="resetOracle()">✨ Ask another question</button>
            </div>
        </div>
    </div>
</section>

<script>
    const interpretations = {
        general: {
            1: "It's time to take the initiative. Your leadership energy is at its peak. Trust your instincts and take the first step.",
            2: "Collaboration and patience will be your best allies. Don't force situations, let them flow naturally.",
            3: "Your creativity and communication skills will shine. Express your ideas with confidence and optimism.",
            4: "Consistent work and discipline will lead you to success. Build solid foundations for the future.",
            5: "Changes and new experiences are coming. Stay flexible and embrace opportunities.",
            6: "Love, family, and responsibility are priorities. Take care of those who matter to you.",
            7: "Seek inner wisdom. It's time for deep reflection and spiritual growth.",
            8: "Material success and recognition are within your reach. Your determination will bear fruit.",
            9: "Help others and contribute to the common good. Your generosity will be rewarded.",
            11: "Your intuition is extraordinarily elevated. Trust your deepest perceptions.",
            22: "You can manifest great visions into reality. Think big and act with purpose."
        },
        amor: {
            1: "Take the initiative in love. If you're single, dare to conquer. If you have a partner, lead by example.",
            2: "Harmony and mutual understanding will strengthen your relationship. Listen with an open heart.",
            3: "Communication and joy will renew passion. Express your feelings without fear.",
            4: "Build solid relationships based on trust and commitment. Stability brings happiness.",
            5: "New romantic adventures or positive changes in your current relationship are approaching.",
            6: "Unconditional love and family harmony are your strength. Nurture close relationships.",
            7: "Connect spiritually with your partner or seek someone who understands your deep soul.",
            8: "Recognition and mutual respect will elevate your relationship to new levels of commitment.",
            9: "Love unconditionally and forgive. Your loving generosity will heal wounds from the past.",
            11: "A special karmic connection is present. Trust the signs of destiny in love.",
            22: "You can build an extraordinary and lasting relationship that inspires others."
        },
        trabajo: {
            1: "Lead new projects and make important decisions. Your leadership ability will be recognized.",
            2: "Work as a team and seek reliable partners. Collaboration will multiply your results.",
            3: "Use your creativity and communication skills. Present your ideas with enthusiasm and clarity.",
            4: "Perseverance and methodical work will lead you to success. Maintain constant discipline.",
            5: "Positive professional changes are approaching. Stay open to new opportunities.",
            6: "Balance work and personal life. Your responsibility will be valued by superiors.",
            7: "Develop your expertise and specialization. Your professional wisdom will be highly sought after.",
            8: "Important material achievements and promotions are on the way. Your ambition will pay off.",
            9: "Contribute to the common good through your work. Humanitarian projects will bring you satisfaction.",
            11: "Your professional intuition is very sharp. Trust your hunches about work decisions.",
            22: "You can create something lasting and meaningful in your career. Think about long-term impact."
        },
        dinero: {
            1: "Invest in yourself and new opportunities. Your financial independence is growing.",
            2: "Financial partnerships or joint investments will be beneficial. Seek trusted advice.",
            3: "Diversify your income sources. Your creativity can generate economic opportunities.",
            4: "Save and build wealth gradually. Financial stability requires patience and discipline.",
            5: "Positive financial changes are approaching. Stay alert to new income sources.",
            6: "Balance family and personal expenses. Your generosity will be rewarded economically.",
            7: "Invest in your education and personal growth. Knowledge will be your best investment.",
            8: "Great financial opportunities are coming. Your business vision will yield excellent results.",
            9: "Donate and share your abundance. What you give generously will return multiplied.",
            11: "Trust your financial intuition. Your perceptions about investments will be very accurate.",
            22: "You can build lasting wealth. Think about long-term investments and financial legacy."
        },
        familia: {
            1: "Take leadership in family matters. Your initiative will resolve pending conflicts.",
            2: "Family unity and cooperation will be essential. Seek compromises that benefit everyone.",
            3: "Organize family gatherings and keep communication open. Joy will return to the home.",
            4: "Establish traditions and routines that strengthen family bonds. Stability is key.",
            5: "Positive changes in family dynamics. New members or moves will bring renewal.",
            6: "Your role as a family caregiver will be fundamental. Unconditional love will heal wounds.",
            7: "Seek ancestral wisdom and honor family traditions. Spirituality will unite everyone.",
            8: "Family success and recognition are coming. Your family will be a source of pride.",
            9: "Forgive and heal past family relationships. Your generosity will transform the environment.",
            11: "Deep and special family connections will be revealed. Trust karmic bonds.",
            22: "You can create a lasting family legacy. Your positive influence will mark generations."
        },
        crecimiento: {
            1: "Begin a new chapter of self-discovery. Your authenticity is your greatest strength.",
            2: "Develop your emotional intelligence and empathy. Relationships will be your school of growth.",
            3: "Express your creativity and joy of living. Your optimism will inspire others to grow too.",
            4: "Build solid habits and personal discipline. Constant growth requires structure.",
            5: "Embrace changes as opportunities for evolution. Your adaptability is a great virtue.",
            6: "Cultivate self-love and compassion toward others. Your heart is your wisest guide.",
            7: "Deepen your spirituality and inner wisdom. Meditation will accelerate your evolution.",
            8: "Develop your personal power and confidence. Your ability to manifest is extraordinary.",
            9: "Serve others as part of your growth. Your evolution will benefit all humanity.",
            11: "Your spiritual intuition is awakening. Trust your psychic gifts and elevated perceptions.",
            22: "You are destined to be a spiritual teacher. Your growth will inspire massive transformations."
        }
    };

    const areaNames = {
        general: "General Consultation",
        amor: "Love and Relationships",
        trabajo: "Work and Career", 
        dinero: "Money and Abundance",
        familia: "Family and Home",
        crecimiento: "Personal Growth"
    };

    function consultOracle() {
        const btn = document.getElementById('oracleBtn');
        const crystalContainer = document.getElementById('crystalContainer');
        const crystalBall = document.getElementById('crystalBall');
        const numberReveal = document.getElementById('numberReveal');
        const result = document.getElementById('result');
        
        // Disable button
        btn.disabled = true;
        btn.textContent = '🔮 Consulting...';
        
        // Show crystal ball
        crystalContainer.classList.add('show');
        
        setTimeout(() => {
            // Animate crystal ball
            crystalBall.classList.add('consulting');
            
            setTimeout(() => {
                // Generate number (1-9 plus master numbers 11, 22)
                const numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 22];
                const randomNumber = numbers[Math.floor(Math.random() * numbers.length)];
                
                // Show number in the ball
                numberReveal.textContent = randomNumber;
                numberReveal.classList.add('show');
                
                setTimeout(() => {
                    // Show result
                    showResult(randomNumber);
                    
                    // Restore button
                    btn.disabled = false;
                    btn.textContent = '🔮 Consult the Oracle';
                    crystalBall.classList.remove('consulting');
                    
                }, 1000);
            }, 1000);
        }, 500);
    }

    function showResult(number) {
        const area = document.getElementById('consultArea').value;
        const resultDiv = document.getElementById('result');
        const resultNumber = document.getElementById('resultNumber');
        const resultInterpretation = document.getElementById('resultInterpretation');
        const resultArea = document.getElementById('resultArea');
        
        resultNumber.textContent = `Your number is: ${number}`;
        resultInterpretation.textContent = interpretations[area][number];
        resultArea.textContent = `Consulted area: ${areaNames[area]}`;
        
        resultDiv.classList.add('show');
    }

    function resetOracle() {
        const crystalContainer = document.getElementById('crystalContainer');
        const numberReveal = document.getElementById('numberReveal');
        const result = document.getElementById('result');
        
        // Hide elements
        crystalContainer.classList.remove('show');
        numberReveal.classList.remove('show');
        result.classList.remove('show');
        
        // Clear number
        setTimeout(() => {
            numberReveal.textContent = '';
        }, 500);
        
        // Smooth scroll to top
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Initialization
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔮 Numerological Oracle loaded correctly');
    });
</script>

<?php include 'includes/footer.php'; ?>