<?php
$page_title = "Lucky Numbers | Free Personal Fortune Calculator - Numeragic";
$page_description = "Discover your personalized lucky numbers with your name and birth date. Free calculator to find your fortune code and personal lucky numbers.";
$page_keywords = "lucky numbers, personal lucky numbers calculator, fortune numbers, lottery numbers, numerology luck, fortune code, personal luck calculator";
$current_page = "home";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Lucky Numbers ✨</h1>
    <p>Discover your personal numbers of fortune and positive energy</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Your Lucky Numbers</h2>
        
        <div class="input-group">
            <label for="luckyName">Full name:</label>
            <input type="text" id="luckyName" placeholder="e.g. John Michael Smith Johnson" maxlength="60">
        </div>
        <div>Birth date</div>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="input-group">
                <label for="luckyDay">Day:</label>
                <input type="number" id="luckyDay" min="1" max="31" placeholder="15">
            </div>
            <div class="input-group">
                <label for="luckyMonth">Month:</label>
                <select id="luckyMonth">
                    <option value="">Month</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                </select>
            </div>
            <div class="input-group">
                <label for="luckyYear">Year:</label>
                <input type="number" id="luckyYear" min="1900" max="2025" placeholder="1990">
            </div>
        </div>

        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Your lucky numbers are calculated based on your complete personal numerology
        </small>
        
        <button class="btn" onclick="calculateLuckyNumbers()" type="button" aria-label="Calculate lucky numbers">
            Generate My Lucky Numbers
        </button>
    </section>

    <section id="luckyResult" class="result" aria-live="polite">
        <h2>Lucky Numbers for: <span id="luckyResultName"></span></h2>
        
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; margin: 20px 0; color: white; text-align: center;">
            <h3 style="margin-bottom: 15px; color: white;">🍀 Your Main Lucky Numbers</h3>
            <div id="mainLuckyNumbers" style="font-size: 2em; font-weight: bold; margin: 15px 0;"></div>
            <p style="opacity: 0.9; font-size: 1.1em;">Use them for important decisions, lottery, and special moments</p>
        </div>

        <div class="meaning" id="luckyMeaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>How do Lucky Numbers work?</h3>
    <p>Lucky numbers are calculated by combining multiple aspects of your personal numerology: your destiny number, life path number, and unique energetic patterns from your birth date and full name.</p>
    
    <h4>What to use your lucky numbers for?</h4>
    <ul>
        <li><strong>Lottery and games:</strong> Use your main numbers to increase your chances</li>
        <li><strong>Important decisions:</strong> Dates for signing contracts, moving, starting projects</li>
        <li><strong>Address selection:</strong> House, office, or apartment numbers</li>
        <li><strong>Codes and passwords:</strong> Numbers that resonate with your personal energy</li>
        <li><strong>Special dates:</strong> Days for important events like weddings or launches</li>
        <li><strong>Investments:</strong> Amounts that align with your numerological vibration</li>
    </ul>
    
    <h4>Types of numbers you'll receive:</h4>
    <ul>
        <li><strong>🎯 Main Numbers:</strong> Your 5 most powerful numbers for general use</li>
        <li><strong>🎲 Power Number:</strong> Your strongest number for crucial decisions</li>
        <li><strong>💰 Abundance Numbers:</strong> Special for financial and material matters</li>
        <li><strong>❤️ Harmony Numbers:</strong> For relationships and heart matters</li>
        <li><strong>🚀 Action Numbers:</strong> For new beginnings and initiatives</li>
        <li><strong>📅 Favorable Days:</strong> Days of the month that are especially lucky for you</li>
    </ul>
    
    <h4>Calculate your complete numerology:</h4>
    <p><strong>Destiny Number:</strong> Your life purpose. <a href="personal-names" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Life Path Number:</strong> Your life path. <a href="life-path" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Personality Number:</strong> Your outer image. <a href="personality-number" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Compatibility:</strong> With other people. <a href="compatibility" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    
    <h4>💡 Important tip:</h4>
    <p>Lucky numbers are most effective when you use them with positive intention and confidence. Numerology enhances your natural energy, but always combined with conscious action and good decisions.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/lucky-numbers.js"></script>
</body>
</html>