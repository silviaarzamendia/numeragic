<?php
$page_title = "Free Numerology Calculators | Discover Your Numerological Energy - Numeragic";
$page_description = "Free numerology calculators to discover your life path, destiny number, compatibility and business numerology. Unlock your numerological secrets now!";
$page_keywords = "free numerology calculator, life path number, destiny number, numerology compatibility, business numerology, lucky numbers calculator";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('en', 2);

include 'includes/header.php';
?>

<div class="container">
        <!-- Main Header -->
        <header class="header">
            <img src="/images/logo-numeragic-blanco.svg" alt="Numeragic" class="logo-home" >
            <p>Free numerology calculators to discover your numerological energy</p>
        </header>

        <!-- Main Calculators Grid -->
        <section class="calculators-grid">
            <!-- Business (your main calculator) -->
            <a href="/en/business" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon"><img src="/images/empresas.svg" style="max-width: 80px;"></span>
                <h3>Business Numerology</h3>
                <p>Discover your company's numerological energy and find the perfect name for your business</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Personal Names -->
            <a href="/en/personal-names" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon"><img src="/images/nombres.svg" style="max-width: 80px;"></span>
                <h3>Personal Names</h3>
                <p>Calculate your destiny number and discover your personality traits according to numerology</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Life Path Number -->
            <a href="/en/life-path" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon"><img src="/images/camino.svg" style="max-width: 80px;"></span>
                <h3>Life Path Number</h3>
                <p>Find your life path and the purpose you came to fulfill in this existence</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Compatibility -->
            <a href="/en/compatibility" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon"><img src="/images/compatibilidad.svg" style="max-width: 80px;"></span>
                <h3>Couple Compatibility</h3>
                <p>Analyze the numerological compatibility between two people and discover their love potential</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Personality -->
            <a href="/en/personality-number" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon"><img src="/images/personalidad.svg" style="max-width: 80px;"></span>
                <h3>Personality Number</h3>
                <p>Discover how others perceive you and what your outer image is according to numerology</p>
                <span class="calculator-badge">View calculator</span>
            </a>

            <!-- Lucky Numbers -->
            <a href="/en/lucky-numbers" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon"><img src="/images/suerte.svg" style="max-width: 80px;"></span>
                <h3>Lucky Numbers</h3>
                <p>Find your personal lucky numbers based on your birth date and name</p>
                <span class="calculator-badge">View calculator</span>
            </a>
        </section>

        <!-- Oracle Section (less prominent) -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="/images/tarot.svg" style="max-width: 80px;">
            <h2>Rider-Waite Tarot Guide</h2>
            <p>Want to learn tarot or consult a specific card? Discover the meaning of the 78 cards from the world's most popular tarot deck</p>
            <a href="tarot" class="oracle-btn">View Tarot</a>
        </section>

        <!-- Blog Section -->
        <section class="blog-section">
            <h2><img src="/images/blog.svg" style="max-width: 40px;"> Latest numerology posts</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="/en/blog/<?php echo $post['slug']; ?>" class="blog-article">
                            <div class="blog-image" style="background-image: url('<?php 
                                if ($post['image_list']) {
                                    echo '/images/blog/' . $post['image_list'];
                                } else {
                                    echo '/images/blog/default-thumbnail.jpg';
                                }
                            ?>');"></div>
                            <div class="blog-content">
                                <?php if ($post['category_name']): ?>
                                    <span class="blog-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                <?php endif; ?>
                                <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <?php if ($post['excerpt']): ?>
                                    <p class="blog-excerpt"><?php echo htmlspecialchars(substr($post['excerpt'], 0, 120)) . '...'; ?></p>
                                <?php endif; ?>
                                <span class="blog-more">Read more →</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback if no posts -->
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Coming soon: interesting content about numerology.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="blog-footer">
                <a href="/en/blog">View all posts</a>
            </div>
        </section>
</div>

<?php include 'includes/footer.php'; ?>