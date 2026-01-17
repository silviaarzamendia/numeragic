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
<div class="intro-section">
    <p>Your birth date is not random. According to numerology, the day you arrived in this world marks your life path: the central purpose you came to fulfill, the lessons you will learn, and the talents you will develop. Figures like Albert Einstein (number 8, material mastery and achievements) or Mother Teresa (number 9, humanitarian service) were born on dates that reflected their life mission.</p>
    
    <p>Each number from 1 to 9 represents a different path with its own opportunities and challenges. Knowing your life path number doesn't dictate your destiny, but it shows you the natural terrain where you'll flourish and helps you understand why certain experiences repeat in your life. Use our free calculator to discover the map of your existence.</p>
</div>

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


<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Why is the life path number the most important in numerology?</h3>
    <p>Your life path number is considered the most significant number in your numerological chart because it's based on something that cannot change: your birth date. While your name (and therefore your destiny number) can vary if you legally change your name, the date you arrived in this world is fixed and permanent.</p>
    
    <p>Think of the life path number as the "frame" of your existence, while the destiny number is the "painting" you create within that frame. Your life path number defines the general scenario, the fundamental lessons, and the type of experiences you'll encounter repeatedly throughout your life.</p>
    
    <p>It doesn't determine your destiny, but it does point to the path where your soul will find the greatest opportunities for growth and evolution. It's like the curriculum your soul chose before being born.</p>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>What does your life path number reveal in depth?</h3>

<h4>🛤️ Your main path:</h4>
<p>It's not about a specific profession or literal destination, but the type of energy that will characterize your journey. For example, a life path number 1 will constantly experience situations requiring independence and leadership, while a 6 will repeatedly find opportunities (and challenges) related to caring and responsibility toward others.</p>

<h4>📚 Recurring lessons:</h4>
<p>You'll see certain themes appear again and again in your life. If your number is 4, for instance, life will constantly present you with situations where you'll need to develop discipline, structure, and patience. It's not punishment, it's your learning curriculum.</p>

<h4>🌱 Evolution through life stages:</h4>
<p>Your life path number manifests differently depending on your age:</p>
<ul>
    <li><strong>Childhood and youth (0-30 years):</strong> Often you struggle against your number, resisting its lessons</li>
    <li><strong>Early maturity (30-50 years):</strong> You begin to recognize patterns and work with your natural energy</li>
    <li><strong>Full maturity (50+ years):</strong> You master the lessons and your number becomes your greatest strength</li>
</ul>

<p style="font-style: italic; color: #666; margin-top: 15px;">It's common to feel that your number "doesn't describe you" when you're young. This is normal, because you're in the process of learning those lessons.</p>
    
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

<aside class="card info-section">
    <h3>How to live aligned with your life path number?</h3>
    
    <h4>🎯 Recognize the patterns:</h4>
    <p>If you notice that certain themes or challenges appear repeatedly in your life (for example, you always end up in leadership positions even though you don't seek them, or you always find yourself caring for others), you're probably seeing your life path number in action. Instead of resisting, ask yourself: "What am I supposed to learn from this?"</p>
    
    <h4>💡 When you feel you're "off path":</h4>
    <p>Many people feel deep dissatisfaction when living against their life path number. A number 5 trapped in a routine job without variety, or a number 8 in a position without decision-making power, will experience constant frustration. If you feel something is "wrong" in your life, check if you're honoring your number's energy.</p>
    
    <h4>🌟 Practical examples of alignment:</h4>
    <ul>
        <li><strong>Number 1:</strong> Seek projects where you can take initiative, not just follow orders</li>
        <li><strong>Number 2:</strong> Cultivate collaborative environments, avoid excessive isolation</li>
        <li><strong>Number 3:</strong> Find spaces for your creativity, even if your main work is technical</li>
        <li><strong>Number 4:</strong> Structure your life with routines, but allow some flexibility</li>
        <li><strong>Number 5:</strong> Incorporate variety and novelty regularly, avoid stagnation</li>
    </ul>
    
    <h4>⚠️ The right way to use it:</h4>
    <ul>
        <li>✅ Use it to understand why certain experiences repeat</li>
        <li>✅ Let it guide you toward environments where you can flourish</li>
        <li>✅ Recognize your challenges as growth opportunities</li>
        <li>❌ Don't use it as an excuse not to try new things</li>
        <li>❌ Don't assume you're limited only to your number's characteristics</li>
        <li>❌ Don't ignore your free will in the name of "your life path"</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Remember: your life path number shows the path, but you decide how to walk it. Two people with the same life path number can have completely different lives, because each chooses how to respond to their lessons.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>