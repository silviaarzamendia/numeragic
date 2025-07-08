<?php
$page_title = "Free Numerology Calculators | Discover Your Numerological Energy - Numeragic";
$page_description = "Free numerology calculators to discover your life path, destiny number, compatibility and business numerology. Unlock your numerological secrets now!";
$page_keywords = "free numerology calculator, life path number, destiny number, numerology compatibility, business numerology, lucky numbers calculator";
$current_page = "home";

include 'includes/header.php';
?>

<div class="container">
        <!-- Main Header -->
        <header class="header">
            <h1>🔮 Numeragic</h1>
            <p>Free numerology calculators to discover your numerological energy</p>
        </header>

        <!-- Main Calculators Grid -->
        <section class="calculators-grid">
            <!-- Business (your main calculator) -->
            <a href="/en/business" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon">🏢</span>
                <h3>Business Numerology</h3>
                <p>Discover your company's numerological energy and find the perfect name for your business</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Personal Names -->
            <a href="/en/personal-names" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon">✨</span>
                <h3>Personal Names</h3>
                <p>Calculate your destiny number and discover your personality traits according to numerology</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Life Path Number -->
            <a href="/en/life-path" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon">🛤️</span>
                <h3>Life Path Number</h3>
                <p>Find your life path and the purpose you came to fulfill in this existence</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Compatibility -->
            <a href="/en/compatibility" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon">💕</span>
                <h3>Couple Compatibility</h3>
                <p>Analyze the numerological compatibility between two people and discover their love potential</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Personality -->
            <a href="/en/personality-number" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon">🎭</span>
                <h3>Personality Number</h3>
                <p>Discover how others perceive you and what your outer image is according to numerology</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Lucky Numbers -->
            <a href="/en/lucky-numbers" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon">🍀</span>
                <h3>Lucky Numbers</h3>
                <p>Find your personal lucky numbers based on your birth date and name</p>
                <span class="calculator-badge">View calculator</span>
            </a>
        </section>

        <!-- Oracle Section (less prominent) -->
        <section class="oracle-section" data-calculator="oraculo">
            <h2>🔮 Numerological Oracle</h2>
            <p>Do you have a specific question? Consult our unique numerological oracle</p>
            <a href="/en/numerology-oracle" class="oracle-btn">View Oracle</a>
        </section>

        <!-- Blog Section -->
        <section class="blog-section">
            <h2>📚 Latest numerology posts</h2>
            
            <div class="blog-articles">
                
                 
                <a href="/en/blog/why-take-couple-compatibility-test-complete-guide" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/test-compatibilidad-pareja.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Relationships and love</span>
                        <h3 class="blog-title">Why Take a Couple Compatibility Test? The Complete Guide to Strengthening Your Relationship</h3>
                        <p class="blog-excerpt">Discover the benefits of taking a couple compatibility test and how to use the results to strengthen your relationship. Includes free numerological compatibility calculator.</p>
                        <span class="blog-more">Read more →</span>
                    </div>
                </a>

                <a href="/en/blog/what-is-numerology-complete-guide" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/que-es-numerologia.avif');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Basic guides</span>
                        <h3 class="blog-title">What is numerology? Complete guide for beginners</h3>
                        <p class="blog-excerpt">Discover the fascinating world of numerology from scratch. Learn what it is, how it works and how you can use it in your daily life.</p>
                        <span class="blog-more">Read more →</span>
                    </div>
                </a>

                
                <a href="/en/blog/how-to-choose-perfect-company-name-numerology" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/nombre-para-tu-empresa.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Business numerology</span>
                        <h3 class="blog-title">How to choose the perfect company name with numerology</h3>
                        <p class="blog-excerpt">Learn to use numerology to create company names that attract success, customers and prosperity. </p>
                        <span class="blog-more">Read more →</span>
                    </div>                    
                </a>

                <a href="/en/blog/numbers-that-attract-love-lasting-relationships" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/compatibilidad-pareja.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Love & relationships</span>
                        <h3 class="blog-title">Numbers that attract love and lasting relationships</h3>
                        <p class="blog-excerpt">Discover which numbers have the power to attract love into your life and how to use them to find lasting relationships.</p>
                        <span class="blog-more">Read more →</span>
                    </div>                    
                </a>
            </div>

            <div class="blog-footer">
                <a href="/en/blog">View all posts</a>
            </div>
        </section>
</div>

<?php include 'includes/footer.php'; ?>