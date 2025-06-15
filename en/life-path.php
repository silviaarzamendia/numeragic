<?php
$page_title = "Life Path Number | Numerological Life Path Calculator";
$page_description = "Discover your life path number based on your birth date. Learn about your life path, main lessons, and purpose according to numerology.";
$page_keywords = "life path number, life path numerology, birth date numerology, life lessons, life purpose numerology";
$current_page = "life-path";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Life Path Number ✨</h1>
    <p>Discover your life path and the lessons you came to learn</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Your Life Path Number</h2>
        <div class="input-group">
            <label for="birthDay">Birth day:</label>
            <input type="number" id="birthDay" min="1" max="31" placeholder="15">
        </div>
        <div class="input-group">
            <label for="birthMonth">Birth month:</label>
            <select id="birthMonth">
                <option value="">Select your month</option>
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
            <label for="birthYear">Birth year:</label>
            <input type="number" id="birthYear" min="1900" max="2025" placeholder="1990">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Always use your actual birth date, even if there are discrepancies in official documents.
        </small>
        <button class="btn" onclick="calculateLifePath()" type="button" aria-label="Calculate life path number">
            Calculate My Life Path Number
        </button>
    </section>

    <section id="lifePathResult" class="result" aria-live="polite">
        <h2>Your date: <span id="lifePathDate"></span></h2>
        <div class="number-display" id="lifePathNumber" role="img" aria-label="Life path number"></div>
        <div class="meaning" id="lifePathMeaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>What is the Life Path Number?</h3>
    <p>The life path number, also known as the life path, is the most important number in your numerological chart. It's calculated by adding all the digits of your complete birth date and represents the main path you will travel in this life.</p>
    
    <h4>How is it calculated?</h4>
    <p>The day, month, and year of your birth are added separately, then these results are added together until obtaining a single digit (except 11, 22, and 33).</p>
    <p><strong>Example:</strong> If you were born on 07/15/1985:</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Day: 1 + 5 = 6</li>
        <li>Month: 7</li>
        <li>Year: 1 + 9 + 8 + 5 = 23 → 2 + 3 = 5</li>
        <li>Total: 6 + 7 + 5 = 18 → 1 + 8 = 9</li>
    </ul>
    
    <h4>What your life path number reveals:</h4>
    <ul>
        <li><strong>Main path:</strong> The general direction your life will take</li>
        <li><strong>Important lessons:</strong> The key learnings you must master</li>
        <li><strong>Recurring challenges:</strong> Obstacles that will appear for your growth</li>
        <li><strong>Opportunities:</strong> The best ways to achieve success</li>
        <li><strong>Spiritual evolution:</strong> How you will grow at the soul level</li>
    </ul>
    
    <h4>Other important numbers:</h4>
    <p><strong>Destiny Number:</strong> Based on your full name and shows your purpose. <a href="personal-names" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Personality Number:</strong> Based on the consonants of your name. <a href="personality-number" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>