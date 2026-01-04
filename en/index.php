<?php
$page_title = "Free Numerology Calculators | Discover Your Numerological Energy - Numeragic";
$page_description = "Free numerology calculators to discover your life path, destiny number, compatibility and business numerology. Unlock your numerological secrets now!";
$page_keywords = "free numerology calculator, life path number, destiny number, numerology compatibility, business numerology, lucky numbers calculator";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('en', 6);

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
                <h3><img src="/images/empresas.svg" style="max-width: 30px;">Business Numerology</h3>
                <p>Discover your company's numerological energy and find the perfect name for your business. For example, if your company is called 'Luna Digital', we'll calculate its numerological vibration and tell you if it's aligned with your mission.</p>
<p>Ideal for entrepreneurs looking for a name that resonates with their purpose.</p>
                <span class="calculator-badge">View Business Calculator</span>
            </a>

            <!-- Personal Names -->
            <a href="/en/personal-names" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="/images/nombres.svg" style="max-width: 30px;"> Personal Names</h3>
                <p>Calculate your destiny number and discover your personality traits according to numerology. For example, if your name is 'Mary Johnson', we'll reveal what natural talents you have and how others perceive you.</p>
<p>Know your name's energy and understand better who you really are.</p>
                <span class="calculator-badge">View Names Calculator</span>
            </a>

            <!-- Life Path Number -->
            <a href="/en/life-path" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="/images/camino.svg" style="max-width: 30px;"> Life Path Number</h3>
                <p>Find your life path and the purpose you came to fulfill in this existence. If you were born on 08/15/1990, you'll discover what your main mission is and what challenges you'll face in your personal development.</p>
<p>Your birth date reveals the map of your life and destiny.</p>
                <span class="calculator-badge">View Life Path Calculator</span>
            </a>

            <!-- Compatibility -->
            <a href="/en/compatibility" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="/images/compatibilidad.svg" style="max-width: 30px;"> Couple Compatibility</h3>
                <p>Analyze the numerological compatibility between two people and discover their love potential. For example, compare 'John Smith' and 'Anna Lopez' to see if their energies complement each other or if they need to work on certain aspects.</p>
<p>Ideal for better understanding your relationship and strengthening emotional bonds.</p>
                <span class="calculator-badge">View Compatibility Calculator</span>
            </a>

            <!-- Personality -->
            <a href="/en/personality-number" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="/images/personalidad.svg" style="max-width: 30px;"> Personality Number</h3>
                <p>Discover how others perceive you and what your outer image is according to numerology. Your personality number reveals the first impression you make and how you're seen in social and professional settings.</p>
<p>Know the mask you show the world and learn to use it consciously.</p>
                <span class="calculator-badge">View Personality Calculator</span>
            </a>

            <!-- Lucky Numbers -->
            <a href="/en/lucky-numbers" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <h3><img src="/images/suerte.svg" style="max-width: 30px;"> Lucky Numbers</h3>
                <p>Find your personal lucky numbers based on your birth date and name. These numbers have a special vibration with you and can help you in important decisions, lotteries or simply as an energetic guide.</p>
<p>Discover which numbers carry your vibrational signature and use them in your favor.</p>
                <span class="calculator-badge">View Lucky Numbers Calculator</span>
            </a>
        </section>


<!-- Educational Block about Numerology -->
<section class="intro-section" style="border-radius: 20px;padding: 40px;margin-bottom: 40px;text-align: center;border: 1px solid rgba(255,255,255,0.3); background: none; box-shadow: none;">
    
    <h2 style="color: #f7c50e;font-size: 2em;margin-bottom: 25px;font-weight: 600;">Have you ever felt that certain names or dates "resonate" with you in a special way?</h2>
    
    <div style="text-align: center;max-width: 700px;margin: 0 auto;color: white;line-height: 1.8;font-size: 1.1em;letter-spacing: .5px;">
        
        <p style="margin-bottom: 20px;font-size: 1.15em;font-weight: 500; color: #ffffff">
            That's no coincidence. <strong style="color: #ffffff;">Numerology helps you validate what your intuition already knows.</strong>
        </p>
        
        <p style="margin-bottom: 20px;">
            It's not about predicting the future, but understanding the energy around you to make decisions more aligned with who you really are.
        </p>
        
        <p style="margin-bottom: 25px;">
            Each number from 1 to 9 has a unique vibration. When we apply this wisdom to your <b>name</b>, <b>birth date</b> or your <b>company's name</b>, we reveal <b>valuable information</b> about your path and purpose.
        </p>
        
        <p style="font-weight: 400; font-size: 1.05em; padding: 20px; background: rgba(247, 197, 14, 0.1); border-radius: 15px; border: 1px solid rgba(247, 197, 14, 0.3);">
            All you need is <strong style="color: #f7c50e;">your full name or birth date</strong>. Calculations are <strong style="color: #f7c50e;">instant, free and completely private</strong>. 
        </p>
    </div>
</section>

        <!-- Oracle Section  -->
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