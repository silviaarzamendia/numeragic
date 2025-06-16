<?php
$page_title = "Numerological Compatibility | Calculate Compatibility Between Numbers";
$page_description = "Discover numerological compatibility between two people or businesses. Detailed analysis of relationships, partnerships, and bonds according to numerology.";
$page_keywords = "numerology compatibility, compatible numbers, numerology relationships, couple compatibility numerology, business partners numerology, relationship analysis";
$current_page = "compatibility";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerological Compatibility ✨</h1>
    <p>Discover the compatibility between two numbers and their relationship potential</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Compatibility Between Numbers</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
            <div class="person-input">
                <h3 style="color: #667eea; margin-bottom: 15px;">First Person/Business</h3>
                <div class="input-group">
                    <label for="person1Name">Name:</label>
                    <input type="text" id="person1Name" placeholder="e.g. John Smith" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person1Type">Calculation type:</label>
                    <select id="person1Type">
                        <option value="destiny">Destiny Number</option>     <!-- destino → destiny -->
                        <option value="life">Life Path Number</option>      <!-- vida → life -->
                        <option value="personality">Personality Number</option> <!-- personalidad → personality -->
                    </select>
                </div>
                <div id="person1DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person1Day">Day:</label>
                        <input type="number" id="person1Day" min="1" max="31" placeholder="15">
                    </div>
                    <div class="input-group">
                        <label for="person1Month">Month:</label>
                        <select id="person1Month">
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
                        <label for="person1Year">Year:</label>
                        <input type="number" id="person1Year" min="1900" max="2025" placeholder="1990">
                    </div>
                </div>
            </div>

            <div class="person-input">
                <h3 style="color: #764ba2; margin-bottom: 15px;">Second Person/Business</h3>
                <div class="input-group">
                    <label for="person2Name">Name:</label>
                    <input type="text" id="person2Name" placeholder="e.g. Mary Johnson" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person2Type">Calculation type:</label>
                    <select id="person2Type">
                        <option value="destiny">Destiny Number</option>
                        <option value="life">Life Path Number</option> 
                        <option value="personality">Personality Number</option>
                    </select>
                </div>
                <div id="person2DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person2Day">Day:</label>
                        <input type="number" id="person2Day" min="1" max="31" placeholder="22">
                    </div>
                    <div class="input-group">
                        <label for="person2Month">Month:</label>
                        <select id="person2Month">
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
                        <label for="person2Year">Year:</label>
                        <input type="number" id="person2Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <button class="btn" onclick="calculateCompatibility()" type="button" aria-label="Calculate numerological compatibility">
                Calculate Compatibility
            </button>
        </div>
    </section>

    <section id="compatibilityResult" class="result" aria-live="polite">
        <h2>Compatibility between: <span id="compatibilityNames"></span></h2>
        <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin: 20px 0;">
            <div style="text-align: center;">
                <div class="number-display" id="number1Display" style="color: #667eea; font-size: 3em;"></div>
                <p id="person1Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
            <div style="font-size: 2em; color: #e53e3e;">💕</div>
            <div style="text-align: center;">
                <div class="number-display" id="number2Display" style="color: #764ba2; font-size: 3em;"></div>
                <p id="person2Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
        </div>
        <div class="meaning" id="compatibilityMeaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>What is Numerological Compatibility?</h3>
    <p>Numerological compatibility analyzes how different numbers interact with each other, revealing the potential for harmony, challenges, and complementarity in any type of relationship.</p>
    
    <h4>Types of relationships you can analyze:</h4>
    <ul>
        <li><strong>Romantic couples:</strong> Love compatibility and potential for lasting relationship</li>
        <li><strong>Business partners:</strong> How they would work together in business or projects</li>
        <li><strong>Friendships:</strong> Level of mutual understanding and natural affinity</li>
        <li><strong>Family relationships:</strong> Dynamics between parents and children, siblings, etc.</li>
        <li><strong>Work teams:</strong> Professional collaboration and workplace synergy</li>
        <li><strong>Associated companies:</strong> Compatibility between brands or organizations</li>
    </ul>
    
    <h4>Compatibility levels:</h4>
    <ul>
        <li><strong>🔥 Excellent (90-100%):</strong> Natural harmony, intuitive understanding</li>
        <li><strong>💚 Very good (75-89%):</strong> Great potential with small adjustments</li>
        <li><strong>👍 Good (60-74%):</strong> Compatible with mutual effort</li>
        <li><strong>⚖️ Moderate (45-59%):</strong> Requires work and understanding</li>
        <li><strong>⚠️ Challenging (30-44%):</strong> Possible with much effort and patience</li>
        <li><strong>❌ Difficult (0-29%):</strong> Major differences requiring transformation</li>
    </ul>
    
    <h4>Calculate all your numbers:</h4>
    <p><strong>Destiny Number:</strong> Your life purpose (full name). <a href="personal-names" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Life Path Number:</strong> Your life path (birth date). <a href="life-path" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Personality Number:</strong> Your outer image (name consonants). <a href="personality-number" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Business Numerology:</strong> Energy of brands and companies. <a href="business" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/compatibility.js"></script>
</body>
</html>