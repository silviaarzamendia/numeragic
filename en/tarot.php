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

    <!-- Información Adicional -->
    <aside class="card info-section">
        <h3>🃏 About Rider-Waite Tarot</h3>
        <p>The Rider-Waite Smith tarot is the most popular and recognized deck worldwide. Created in 1909 by Arthur Edward Waite with illustrations by Pamela Colman Smith, it's perfect for beginners due to its clear and detailed symbolism.</p>
        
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
</div>

<?php include 'includes/footer.php'; ?>



<script src="js/tarot.js"></script>