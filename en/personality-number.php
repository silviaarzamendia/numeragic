<?php
$page_title = "Personality Number | Outer Image Numerological Calculator";
$page_description = "Discover your personality number based on the consonants of your name. Learn how others perceive you and your outer image according to numerology.";
$page_keywords = "personality number, outer image numerology, name consonants, others perception numerology, external personality";
$current_page = "personality-number";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Personality Number ✨</h1>
    <p>Discover how others perceive you and your outer image</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Your Personality Number</h2>
        <div class="input-group">
            <label for="personalityFirstName">First Name(s):</label>
            <input type="text" id="personalityFirstName" placeholder="e.g. John Michael" maxlength="60">
        </div>
        <div class="input-group">
            <label for="personalityLastName">Last Name(s):</label>
            <input type="text" id="personalityLastName" placeholder="e.g. Smith Johnson" maxlength="60">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Only the consonants of your name will be used for this calculation
        </small>
        <button class="btn" onclick="calculatePersonalityNumber()" type="button" aria-label="Calculate personality number">
            Calculate My Outer Personality
        </button>
    </section>

    <section id="personalityResult" class="result" aria-live="polite">
        <h2>Result for: <span id="personalityResultName"></span></h2>
        <div class="number-display" id="personalityNumberDisplay" role="img" aria-label="Personality number"></div>
        <div class="meaning" id="personalityMeaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>What is the Personality Number?</h3>
    <p>The personality number reveals the image you project to the outside world. It's calculated using only the consonants of your full name and represents how others perceive you before getting to know you deeply.</p>
    
    <h4>How is it calculated?</h4>
    <p>Only the consonants (B, C, D, F, G, H, J, K, L, M, N, P, Q, R, S, T, V, W, X, Y, Z) of your full name are taken, assigned their numerological value, and added until obtaining a digit (except master numbers).</p>
    <p><strong>Example:</strong> For "John Smith":</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Consonants: J-H-N S-M-T-H</li>
        <li>Values: J=1, H=8, N=5, S=1, M=4, T=2, H=8</li>
        <li>Sum: 1+8+5+1+4+2+8 = 29 → 2+9 = 11</li>
    </ul>
    
    <h4>What your personality number reveals:</h4>
    <ul>
        <li><strong>First impression:</strong> How others see you when meeting you</li>
        <li><strong>Outer image:</strong> The personality you show to the world</li>
        <li><strong>Social mask:</strong> The "character" you use in society</li>
        <li><strong>Apparent strengths:</strong> Qualities others notice first</li>
        <li><strong>Personal style:</strong> Your natural way of presenting yourself</li>
        <li><strong>Magnetism:</strong> What attracts others to you</li>
    </ul>
    
    <h4>The complete numerological trinity:</h4>
    <p><strong>Destiny Number:</strong> Your life purpose (full name). <a href="personal-names" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Life Path Number:</strong> Your life path (birth date). <a href="life-path" style="color: #667eea; text-decoration: underline;">→ Calculate here</a></p>
    <p><strong>Personality Number:</strong> Your outer image (name consonants).</p>
    
    <h4>Key difference:</h4>
    <p>While the Destiny Number shows who you are inside and your purpose, the Personality Number reveals the mask you wear and how others perceive you superficially.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>