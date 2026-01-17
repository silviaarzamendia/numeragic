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
<div class="intro-section">
    <p>Your personality number reveals the social mask you show the world: how others perceive you in first impressions, what energy you project in professional and social settings, and what your natural "personal brand" is. Public figures like Elon Musk (number 1, bold leader) or Michelle Obama (number 6, service and responsibility) project an image that perfectly matches their personality number.</p>
    
    <p>Each number from 1 to 9 represents a different outer image that may or may not match your inner self. Knowing your personality number helps you understand the difference between how you see yourself and how the world sees you, allowing you to consciously use this "first impression" to your advantage in social and professional situations. Use our free calculator to discover your outer image.</p>
</div>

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

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Why is it important to know your personality number?</h3>
    <p>Your personality number is the "first impression" you give to others, the social mask you use (consciously or unconsciously) when interacting with the world. It's the difference between who you are inside and how others see you before getting to know you deeply.</p>
    
    <p>Knowing this number is especially useful in professional and social contexts. If your personality number projects confidence and leadership (like 1 or 8), but your destiny number is more introspective (like 7), understanding this difference helps you navigate social situations without feeling like you're "faking it" - you're simply using your natural mask.</p>
    
    <p>It also helps you understand why the first impressions you make may be different from how you feel internally. It's not hypocrisy, it's the natural way your energy presents itself to the outside world.</p>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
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

<aside class="card info-section" style="margin-top: 30px; margin-bottom: 30px; background: #f8f9ff;" >
    <h3>What happens when your personality number differs from your destiny number?</h3>
    
    <p>It's completely normal (and common) for your personality number to be different from your destiny number. In fact, this difference can be very revealing:</p>
    
    <h4>When they're similar or the same:</h4>
    <p>Your interior and exterior are aligned. What you see is what you get. These people usually feel authentic and comfortable in social situations because they don't feel like they're "acting".</p>
    
    <h4>When they're very different:</h4>
    <p>There may be a gap between how you feel internally and how you're perceived. For example, if your destiny number is 2 (sensitive, collaborative) but your personality is 8 (powerful, authoritative), people may see you as tougher or stronger than you really are. This can create misunderstandings until people get to know you better.</p>
    
    <h4>Is this a problem?</h4>
    <p style="margin-bottom: 0;">Not necessarily. Your personality number can be a useful "armor" that protects you while you build trust with others. The challenge is when you feel like you're constantly "acting" and never showing your true self. The key is awareness: knowing you have a mask allows you to choose when to wear it and when to remove it.</p>
</aside>

<aside class="card info-section">
    <h3>How to consciously use your personality number?</h3>
    
    <h4>💼 For job interviews and networking:</h4>
    <p>Your personality number is your "automatic salesperson". If you project leadership (1, 8) or creativity (3, 5), use it to your advantage in interviews. If your number is more discreet (2, 4, 7), recognize that you may need to consciously effort to project confidence in these contexts, even if it's not your natural state.</p>
    
    <h4>❤️ For personal relationships:</h4>
    <p>Understanding your personality number helps your loved ones comprehend why you act differently in public versus in private. If you project independence (number 1) but need deep emotional connection (destiny number 2), explaining this to your partner can prevent misunderstandings.</p>
    
    <h4>🪞 For self-knowledge:</h4>
    <p>Ask yourself: Do I feel comfortable with the image I project? Or do I feel like I'm "acting" all the time? If it's the latter, you may be forcing a personality that doesn't belong to you, or you need to work on better integrating your interior with your exterior.</p>
    
    <h4>💡 The right way to use it:</h4>
    <ul>
        <li>Use it to understand the first impressions you make</li>
        <li>Recognize it's a tool, not a prison - you can modify how you present yourself</li>
        <li>Leverage it in professional contexts where first impressions matter</li>
        <li>Don't pretend to be someone you're not just because "your number says..."</li>
        <li>Don't use your personality number as an excuse not to show vulnerability</li>
        <li>Don't assume you're only your outer mask - your essence is deeper</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Remember: your personality number is the entrance door to who you are, not the entire house. It's valid to have a "public version" of yourself, as long as you don't forget who you are when you close that door.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>