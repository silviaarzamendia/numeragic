<?php
$page_title = "✨ FREE Destiny Number Calculator | Discover Your Life Purpose Through Names";
$page_description = "Calculate your full name numerology and discover your destiny number. Free personality and characteristics analysis according to numerology.";
$page_keywords = "personal name numerology, destiny number, personality numerology, name calculator, name meaning numerology, personal numerological analysis";
$current_page = "personal-names";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Personal Name Numerology ✨</h1>
    <p>Discover your destiny number and your personality characteristics</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Your Name's Numerology</h2>
        <div class="input-group">
            <label for="firstName">First Name(s):</label>
            <input type="text" id="firstName" placeholder="e.g. John Michael" maxlength="30">
        </div>
        <div class="input-group">
            <label for="lastName">Last Name(s):</label>
            <input type="text" id="lastName" placeholder="e.g. Smith Johnson" maxlength="30">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Use your full name as it appears on your identity document
        </small>
        <button class="btn" onclick="calculatePersonalNumerology()" type="button" aria-label="Calculate personal name numerology">
            Calculate My Numerology
        </button>
    </section>

    <section id="personalResult" class="result" aria-live="polite">
        <h2>Result for: <span id="personalResultName"></span></h2>
        <div class="number-display" id="personalNumerologyNumber" role="img" aria-label="Destiny number"></div>
        <div class="meaning" id="personalMeaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>What is the Destiny Number?</h3>
    <p>The destiny number, also known as the expression number, is calculated using your full birth name. It reveals your life purpose, natural talents, and the path you should follow to reach your maximum potential.</p>
    
    <h4>How is it calculated?</h4>
    <p>The numerological values of all letters in your full name (first and last names) are added together and reduced to a single digit, except for master numbers 11, 22, and 33.</p>
    
    <h4>What your destiny number reveals:</h4>
    <ul>
        <li><strong>Life purpose:</strong> The main mission you came to fulfill in this life</li>
        <li><strong>Natural talents:</strong> The innate abilities you possess from birth</li>
        <li><strong>Personality characteristics:</strong> Dominant traits in your way of being</li>
        <li><strong>Ideal career:</strong> Professions that align with your natural energy</li>
        <li><strong>Strengths and challenges:</strong> Aspects to enhance and areas for growth</li>
        <li><strong>Compatibility:</strong> How you relate to other numbers</li>
    </ul>
    
    <h4>Difference with other numerological numbers:</h4>
    <p><strong>Destiny Number:</strong> Based on your full name and shows your life purpose.</p>
    <p><strong>Life Path Number:</strong> Based on your birth date and reveals your life path. <a href="life-path" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Personality Number:</strong> Based only on the consonants of your name. <a href="personality-number" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>