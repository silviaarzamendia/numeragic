<?php
$page_title = "Destiny Number Calculator | Discover Your Life Purpose Through Your Name | Numeragic";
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

<div class="intro-section">
    <p>Maya Angelou's name carries the vibration of 7 — the seeker, the one who transforms suffering into wisdom through deep introspection. Elvis Presley resonates with 8 — power, magnetism, and material mastery on a scale the world had never seen before. These aren't retroactive justifications; they're patterns that numerologists point to when explaining why certain people seem to fully inhabit who they are: their name's energy and their lived expression are in alignment.</p>
    
    <p>Your destiny number is calculated from your full birth name — the one on your birth certificate, before nicknames, stage names, or legal changes. That name was given before anyone knew who you'd become, which is part of what makes it numerologically significant. Use our free calculator to find your destiny number and explore what numerology says about the talents and tendencies you've been carrying since before you had a say in it.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Why is it important to know your destiny number?</h3>
    <p>Your destiny number is like a personal map that reveals your innate talents and the path where your energy flows naturally. It doesn't tell you what to do with your life, but it helps you understand why certain activities feel easier or more satisfying than others.</p>
    
    <p>Knowing your destiny number allows you to make decisions more aligned with who you really are. For example, if your number indicates creative and communicative energy, forcing yourself to work in a purely technical and isolated environment might generate frustration. It doesn't mean you can't do it, but recognizing your nature helps you find the right balance.</p>
    
    <p>It's a self-knowledge tool that validates what you probably already intuited about yourself, giving you the language to understand and communicate it better.</p>
</aside>

<aside class="card info-section"  style="margin-bottom: 30px;">
    <h3>How is the destiny number calculated?</h3>
<p>The destiny number is calculated by adding the numerological values of all the letters in your full birth name (as it appears on your birth certificate) and reducing the result to a single digit, except for master numbers 11, 22, and 33.</p>

<h4>Step-by-step example:</h4>
<p>Let's say your full name is <strong>"MARY JOHNSON"</strong></p>

<p><strong>MARY:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>M = 4, A = 1, R = 9, Y = 7</li>
    <li>4 + 1 + 9 + 7 = 21 → 2 + 1 = 3</li>
</ul>

<p><strong>JOHNSON:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>J = 1, O = 6, H = 8, N = 5, S = 1, O = 6, N = 5</li>
    <li>1 + 6 + 8 + 5 + 1 + 6 + 5 = 32 → 3 + 2 = 5</li>
</ul>

<p><strong>Final result:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0;">
    <li>MARY (3) + JOHNSON (5) = 8 = <strong style="color: #2E86AB; font-size: 1.2em;">8</strong></li>
</ul>

<p>In this example, the destiny number would be <strong>8</strong>, which represents power, success, and material achievement.</p>

<p style="font-style: italic; color: #666; margin-top: 15px;"><strong>Important note:</strong> Always use your full legal name, as it appears on official documents. Nicknames or stage names have their own energy, but your destiny number is calculated with your birth name.</p>
    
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

<aside class="card info-section">
    <h3>How to use your destiny number in practical life?</h3>
    
    <h4>🎓 For career guidance:</h4>
    <p>If you're choosing a career or considering a professional change, your destiny number gives you clues about environments and activities where your natural energy flows better. A number 3 will probably feel more fulfilled in creative or communicative areas, while a number 8 may excel in finance or business management.</p>
    
    <h4>💭 For self-knowledge and personal development:</h4>
    <p>Understanding your number helps you be more compassionate with yourself. If your number indicates sensitivity and creativity (like 2 or 6), recognizing this allows you to stop judging yourself for not being "tougher" or "more competitive," and instead honor your natural strengths of empathy and collaboration.</p>
    
    <h4>❤️ To improve relationships:</h4>
    <p>Knowing your number and that of close people helps you understand personality differences. Not to justify behaviors, but to communicate better. If your number is 1 (independent) and your partner is 6 (family-oriented), understanding these energies helps navigate conflicts with more understanding.</p>
    
    <h4>💡 The right way to use it:</h4>
    <ul >
        <li>✅ Use it to put words to talents you'd already noticed but didn't know how to name</li>
        <li>✅ Apply it to understand why certain careers or roles feel natural and others feel forced</li>
        <li>✅ Share it with people close to you as a starting point for more honest conversations about who you are</li>
        <li>❌ Don't use it to limit yourself: the number describes a tendency, not a ceiling</li>
        <li>❌ Don't use it as an argument for avoiding developing skills that aren't "your number"</li>
        <li>❌ Don't judge other people by their number before you know them — it describes potential, not guaranteed behavior</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Remember: your destiny number describes natural tendencies, not limitations. You can develop any skill with effort and practice, but knowing your natural energy helps you work with it, not against it.</p>
</aside>

<!-- FAQ Personal Names -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Frequently asked questions about name numerology</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">What's the difference between the destiny number and the life path number?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">They come from different sources and reveal different things. The <strong>destiny number</strong> comes from your full name at birth and shows the potential you carry — your natural talents, innate characteristics, and the direction your energy flows. The <strong>life path number</strong> comes from your birth date and describes the terrain of your journey — the lessons that will repeat, the challenges you'll face, and the opportunities available. Think of it this way: your destiny number is <em>who you are</em>, your life path number is <em>where you're headed</em>. Both are valuable — they're complementary, not competing.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Should I use accents and special characters in my name?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">In traditional Pythagorean numerology, each letter maps to a value from 1 to 9 regardless of diacritical marks. So "é" is treated the same as "e," "ñ" as "n," and so on. The letter itself carries the vibration — the accent is a written convention, not a fundamental shift in the sound's energy. Our calculator handles this automatically, so you can enter your name exactly as it's written and the system normalizes it correctly.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Does a legal name change affect my destiny number?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">It adds a new layer rather than replacing the original. Your birth name remains the foundation — numerology considers it the "original blueprint" you arrived with. A married name, a stage name, or a legally changed name creates its own energy and can influence how you're perceived or how you operate in daily life. Many numerologists calculate both: the birth name destiny number as your core energy, and the current name as your active or social vibration. Neither cancels the other out.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">What if my destiny number doesn't feel like me at all?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">That's more common than people expect — especially before age 30. The destiny number describes potential and natural tendencies, not a fully realized personality. Many people spend the first decades of their life either unconsciously expressing their number or actively resisting it. If the description feels foreign, it may be worth asking: <em>Is this something I've been suppressing, or something I'm still developing?</em> Sometimes what doesn't "feel like us" is exactly what we're in the process of growing into.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Can I calculate the destiny number of someone else using their name?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Yes, the math works regardless of whose name you enter. But keep in mind that the result describes <em>their</em> natural tendencies and potential — not a prediction of their behavior or a tool for judging them. If you use it in a relationship or professional context, the most constructive approach is to use it as a starting point for curiosity and conversation, not as a final verdict on who someone is. Numbers describe patterns, not people.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What's the difference between the destiny number and the life path number?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The destiny number comes from your full name at birth and shows the potential you carry — your natural talents, innate characteristics, and the direction your energy flows. The life path number comes from your birth date and describes the terrain of your journey. Your destiny number is who you are, your life path number is where you're headed. Both are complementary, not competing."
      }
    },
    {
      "@type": "Question",
      "name": "Should I use accents and special characters in my name?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "In traditional Pythagorean numerology, each letter maps to a value from 1 to 9 regardless of diacritical marks. The letter itself carries the vibration — the accent is a written convention. Our calculator handles this automatically, normalizing accented characters correctly."
      }
    },
    {
      "@type": "Question",
      "name": "Does a legal name change affect my destiny number?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "It adds a new layer rather than replacing the original. Your birth name remains the foundation — the original blueprint you arrived with. A married name, stage name, or legally changed name creates its own energy. Many numerologists calculate both: the birth name as your core energy, and the current name as your active or social vibration."
      }
    },
    {
      "@type": "Question",
      "name": "What if my destiny number doesn't feel like me at all?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "That's more common than people expect — especially before age 30. The destiny number describes potential and natural tendencies, not a fully realized personality. If the description feels foreign, ask yourself: Is this something I've been suppressing, or something I'm still developing? Sometimes what doesn't feel like us is exactly what we're in the process of growing into."
      }
    },
    {
      "@type": "Question",
      "name": "Can I calculate the destiny number of someone else using their name?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, the math works regardless of whose name you enter. But the result describes their natural tendencies and potential — not a prediction of their behavior. Use it as a starting point for curiosity and conversation, not as a final verdict on who someone is. Numbers describe patterns, not people."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Last updated: March 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>