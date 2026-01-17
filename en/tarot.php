<?php
$page_title = "🔮 FREE Tarot Guide | Rider-Waite Card Meanings & Daily Reading";
$page_description = "Discover the meaning of every Tarot Rider-Waite card. Complete guide with interpretations, daily card reading and quick search. Perfect for beginners!";
$page_keywords = "tarot rider waite, tarot card meanings, daily tarot card, tarot guide beginners, free tarot, major minor arcana";
$current_page = "tarot";

include 'includes/header.php';
?>
<link rel="stylesheet" href="/css/tarot.css?v=1.5">
<div class="container">
    <!-- Header Principal -->
    <header class="header">
        <h1>🔮 Rider-Waite Tarot Guide</h1>
        <p>Discover the meaning of every card in the world's most popular tarot deck</p>
    </header>
    <div class="intro-section">
        <p>The Rider-Waite Tarot is the world's most popular and studied deck, created in 1909 by Arthur Edward Waite and artist Pamela Colman Smith. Its 78 cards combine universal symbolism, deep psychology, and ancestral wisdom to offer perspectives on present situations, unconscious patterns, and possible paths. Each card functions as a mirror reflecting aspects of your life you may not have consciously seen.</p>
        
        <p>Tarot doesn't predict a fixed future, but rather illuminates the energies present in your life and helps you make more conscious decisions. Great thinkers like Carl Jung recognized tarot's value as a tool for introspection and self-knowledge. Use our complete guide to explore the meaning of each card and discover how tarot can serve as a compass on your personal growth journey.</p>
    </div>
    <!-- Calculadora Principal -->
     <main class="calculator-container" style="text-align: center;">
        <section class="card calculator-card">
            <h2>Find Your Tarot Card</h2>
            
            <div class="input-group">
                <label for="cardSearch">Type the card name or its number:</label>
                <div class="search-container">
                    <input 
                        type="text" 
                        id="cardSearch" 
                        placeholder="Ex: The Magician, 1, Ace of Cups, King..."
                        autocomplete="off"
                    >
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>

            <h2>or choose your daily card</h2>
            <p>We always draw it in upright position, <br>but we show both meanings: upright and reversed.</p>

            <div class="button-group">
                <button type="button" id="randomCard" class="btn-secondary tarot-btn">
                    🔮 Surprise Me
                </button>
                <button type="button" id="clearSearch" class="btn-outline" style="display: none;">
                    ✖️ Clear
                </button>
            </div>
        </section>

        <!-- Resultado -->
        <section class="card result-card" id="cardResult" style="display: none;">
            <div class="card-display">
                <div class="card-image-container">
                    <img id="cardImage" src="" alt="" class="tarot-card-img">
                </div>
                <div class="card-info">
                    <h3 id="cardName"></h3>
                    <p id="cardType" class="card-type"></p>
                    <div id="cardKeywords" class="card-keywords"></div>
                </div>
            </div>

            <div class="card-meanings">
                <div class="meaning-section">
                    <h4>💫 Upright Meaning</h4>
                    <p id="uprightMeaning"></p>
                </div>
                
                <div class="meaning-section">
                    <h4>🔄 Reversed Meaning</h4>
                    <p id="reversedMeaning"></p>
                </div>
            </div>
        </section>
    </main>


    <aside class="card info-section" style="margin-bottom: 30px;">
    <h3>What is Tarot and how does it work?</h3>
    <p>Tarot is a system of 78 illustrated cards that has been used as a tool for reflection and self-knowledge for centuries. While many associate it with "fortune-telling," its true value lies in helping you explore your current situation from different perspectives.</p>
    
    <p>Each Tarot card represents universal archetypes - patterns of human experience we all recognize: the beginning of a journey (The Fool), love (The Lovers), challenges (The Tower). When you consult Tarot, the cards act as a mirror reflecting aspects of your situation you may not have consciously considered.</p>
    
    <p>It's not about magic or supernatural powers, but about using symbols to activate your intuition and reflective thinking. It's similar to how a good book or movie can make you see your life differently - Tarot simply uses images instead of words.</p>
    
    <p style="font-weight: 500; color: #2E86AB; margin-top: 15px;">Tarot doesn't predict a fixed, inevitable future. Instead, it shows you possible paths based on your current situation, reminding you that you always have the power to choose and change your direction.</p>
</aside>
    <!-- Información Adicional -->
    <aside class="card info-section">
        <h3>🃏 About the Rider-Waite Tarot</h3>
<p>The Rider-Waite Smith Tarot is the most popular and recognized deck worldwide. Created in 1909 by Arthur Edward Waite with illustrations by Pamela Colman Smith, it revolutionized the Tarot world by being the first deck to illustrate complete scenes on all Minor Arcana cards, not just the Major Arcana.</p>

<p>This innovation made Tarot much more accessible for beginners, as each card tells a clear visual story. For example, in the Three of Swords, you literally see a heart pierced by three swords - the image immediately communicates emotional pain without needing to memorize abstract meanings.</p>

<p><strong>Why is it so popular?</strong> Its symbolism is rich but not overwhelming, its images are memorable, and most modern Tarot books and resources are based on this system. If you learn Rider-Waite, you can work with 80% of decks available on the market.</p>
        
        <h4>🔮 How to use this guide?</h4>
        <ul>
            <li><strong>Find specific card:</strong> Type its name or number in the search box</li>
            <li><strong>Daily card:</strong> Use the random button for a daily reading</li>
            <li><strong>Explore:</strong> Try typing "king", "cups" or numbers to filter</li>
        </ul>

        <h4>🎴 Tarot Structure:</h4>
        <div class="tarot-structure">
            <div class="tarot-section">
                <h5>🌟 Major Arcana (22 cards)</h5>
                <p>Represent important spiritual lessons and significant events in your life. They go from 0 (The Fool) to 21 (The World).</p>
            </div>
            
            <div class="tarot-section">
                <h5>🃏 Minor Arcana (56 cards)</h5>
                <p>Represent everyday situations and are divided into 4 suits:</p>
                <ul>
                    <li><strong>🏆 Cups:</strong> Emotions, love, relationships</li>
                    <li><strong>⚔️ Swords:</strong> Mind, communication, conflicts</li>
                    <li><strong>🔥 Wands:</strong> Action, work, energy</li>
                    <li><strong>💰 Pentacles:</strong> Money, material resources, career</li>
                </ul>
            </div>
        </div>

        <h4>📚 Other numerology calculators:</h4>
        <p><strong>Destiny Number:</strong> Your life purpose according to your name. <a href="personal-names" class="link">→ Calculate here</a></p>
        <p><strong>Life Path Number:</strong> Your path according to your birth date. <a href="life-path" class="link">→ Calculate here</a></p>
        <p><strong>Compatibility:</strong> Analyze harmony between two people. <a href="compatibility" class="link">→ Calculate here</a></p>
    </aside>


    <aside class="card info-section">
    <h3>How to use Tarot responsibly and ethically?</h3>
    
    <h4>✅ Use it TO:</h4>
    <ul>
        <li><strong>Self-knowledge:</strong> Explore your emotions, fears, and hopes from different angles</li>
        <li><strong>Deep reflection:</strong> When you need to think about a complex situation and want new perspectives</li>
        <li><strong>Explore options:</strong> See different possible paths and their potential consequences</li>
        <li><strong>Validate intuition:</strong> When you feel something but don't know how to express it, Tarot can give you the language</li>
        <li><strong>Creative journaling:</strong> Use the cards as prompts to write and process experiences</li>
    </ul>
    
    <h4>❌ Do NOT use it TO:</h4>
    <ul>
        <li><strong>Make medical decisions:</strong> "Should I have the surgery?" - consult doctors, not Tarot</li>
        <li><strong>Important legal or financial decisions:</strong> Use qualified professionals for these matters</li>
        <li><strong>Avoid responsibility:</strong> "The Tarot said..." is not an excuse for your decisions</li>
        <li><strong>Obsess:</strong> If you consult the cards 10 times a day about the same thing, it's anxiety, not spirituality</li>
        <li><strong>Manipulate others:</strong> "The cards say you must..." is manipulation, not guidance</li>
        <li><strong>Replace therapy:</strong> Tarot can complement self-knowledge, but doesn't substitute professional help</li>
    </ul>
    
    <h4>🔮 The healthy approach:</h4>
    <p>Treat Tarot as a wise counselor who asks you important questions, not as a dictator giving orders. Cards show possibilities, not certainties. Your free will, actions, and decisions are always more powerful than any card.</p>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Remember: the best use of Tarot is when it helps you think more deeply about your life, not when it tells you what to think. Use it as a flashlight that illuminates paths, not as a GPS that eliminates your ability to choose.</p>
</aside>

<?php include 'includes/footer.php'; ?>



<script src="js/tarot.js"></script>