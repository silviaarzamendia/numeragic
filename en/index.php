<?php
$page_title = "Free Numerology Calculators | Names, Business, Life Path & Compatibility | Numeragic";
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
            <img src="<?php echo image_url('logo-numeragic-blanco.svg'); ?>" alt="Numeragic" class="logo-home" >
            <p>Free numerology calculators to discover your numerological energy</p>
        </header>

        <!-- Main Calculators Grid -->
        <section class="calculators-grid">
            <!-- Business (your main calculator) -->
            <a href="<?php echo base_url('/en/business'); ?>" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <h3><img src="<?php echo image_url('empresas.svg'); ?>" style="max-width: 30px;">Business Numerology</h3>
                <p>Discover your company's numerological energy and find the perfect name for your business. For example, if your company is called 'Luna Digital', we'll calculate its numerological vibration and tell you if it's aligned with your mission.</p>
<p>Ideal for entrepreneurs looking for a name that resonates with their purpose.</p>
                <span class="calculator-badge">View Business Calculator</span>
            </a>

            <!-- Personal Names -->
            <a href="<?php echo base_url('/en/personal-names'); ?>" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="<?php echo image_url('nombres.svg'); ?>" style="max-width: 30px;"> Personal Names</h3>
                <p>Calculate your destiny number and discover your personality traits according to numerology. For example, if your name is 'Mary Johnson', we'll reveal what natural talents you have and how others perceive you.</p>
<p>Know your name's energy and understand better who you really are.</p>
                <span class="calculator-badge">View Names Calculator</span>
            </a>

            <!-- Life Path Number -->
            <a href="<?php echo base_url('/en/life-path'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="<?php echo image_url('camino.svg'); ?>" style="max-width: 30px;"> Life Path Number</h3>
                <p>Find your life path and the purpose you came to fulfill in this existence. If you were born on 08/15/1990, you'll discover what your main mission is and what challenges you'll face in your personal development.</p>
<p>Your birth date reveals the map of your life and destiny.</p>
                <span class="calculator-badge">View Life Path Calculator</span>
            </a>

            <!-- Compatibility -->
            <a href="<?php echo base_url('/en/compatibility'); ?>" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="<?php echo image_url('compatibilidad.svg'); ?>" style="max-width: 30px;"> Couple Compatibility</h3>
                <p>Analyze the numerological compatibility between two people and discover their love potential. For example, compare 'John Smith' and 'Anna Lopez' to see if their energies complement each other or if they need to work on certain aspects.</p>
<p>Ideal for better understanding your relationship and strengthening emotional bonds.</p>
                <span class="calculator-badge">View Compatibility Calculator</span>
            </a>

            <!-- Personality -->
            <a href="<?php echo base_url('/en/personality-number'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="<?php echo image_url('personalidad.svg'); ?>" style="max-width: 30px;"> Personality Number</h3>
                <p>Discover how others perceive you and what your outer image is according to numerology. Your personality number reveals the first impression you make and how you're seen in social and professional settings.</p>
<p>Know the mask you show the world and learn to use it consciously.</p>
                <span class="calculator-badge">View Personality Calculator</span>
            </a>

            <!-- Lucky Numbers -->
            <a href="<?php echo base_url('/en/lucky-numbers'); ?>" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <h3><img src="<?php echo image_url('suerte.svg'); ?>" style="max-width: 30px;"> Lucky Numbers</h3>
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

        <!-- What is numerology? -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 25px; font-weight: 600;">What is numerology and what is it for?</h2>

            <div style="color: #2d3748; line-height: 1.8; font-size: 1.05em; letter-spacing: .3px;">

                <p style="margin-bottom: 18px;">
                    Numerology is the study of the relationship between numbers and the patterns of human life. Its origins trace back to ancient Greece: the philosopher Pythagoras —yes, the one behind the theorem— developed the idea that the universe has a mathematical foundation and that numbers are more than abstract symbols. They are <strong style="color: #2E86AB;">frequencies, patterns, energies</strong> that repeat in nature and in our existence.
                </p>

                <p style="margin-bottom: 18px;">
                    In practice, numerology works like a <strong>mirror</strong>. When we calculate the number derived from your full name or birth date, we're not "guessing" anything: we're translating information that already exists in your history into a language that helps you see it more clearly.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">How does the calculation work?</h3>

                <p style="margin-bottom: 18px;">
                    Every letter of the alphabet has a numerical value from 1 to 9. Your full name, converted into numbers and reduced, produces your <strong style="color: #2E86AB;">destiny number</strong>: the core energy you brought into this world. Your birth date, added the same way, reveals your <strong style="color: #2E86AB;">life path number</strong>: the journey you came to walk. These numbers describe tendencies, natural strengths and challenges that —if you look at your history honestly— you already recognize in yourself.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">What do people use it for today?</h3>

                <ul style="margin-bottom: 18px; padding-left: 0; list-style: none;">
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">To <strong>choose a business name</strong> with a vibration aligned to their mission — companies like Apple, Tesla and Amazon have names whose energy reflects who they are</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">To <strong>understand relationship dynamics</strong> from a fresh perspective</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">To <strong>make decisions</strong> with more confidence when logic alone isn't enough</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">To <strong>recognize personal patterns</strong> and stop judging them as flaws</li>
                </ul>

                <p style="margin-bottom: 18px;">
                    Numerology doesn't tell you what's going to happen. It shows you what energy you're bringing to what's already happening. It doesn't replace your judgment: it complements it.
                </p>

                <p style="padding: 20px; background: rgba(46,134,171,0.1); border-radius: 15px; border: 1px solid rgba(46,134,171,0.3); font-size: 1.05em; margin-bottom: 0;">
                    At Numeragic, we present numerology for what it is: a <strong>millennia-old symbolic system</strong> that can reveal patterns your intuition was already sensing, but didn't yet know how to name. <strong style="color: #2E86AB;">No predictions. No determinism. Just clarity.</strong>
                </p>
            </div>
        </section>

        <!-- Numerology FAQ -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 30px; font-weight: 600; text-align: center;">Frequently asked questions about numerology</h2>

            <div style="max-width: 800px; margin: 0 auto;">

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        What is numerology and how does it work?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Numerology is a system of knowledge that studies the relationship between numbers and the patterns of a person's life. It works by assigning numerical values (1 to 9) to the letters of your name and the digits of your birth date. By reducing those sums you get a number that describes your vital energy, your purpose and your natural tendencies. It doesn't predict events: it reveals the energies you're already working with.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        How do I calculate my life path number?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Add all the digits of your birth date and reduce them to a single digit. For example, if you were born on 08/15/1990: 0+8+1+5+1+9+9+0 = 33 → 3+3 = 6. Your life path number would be 6. Important exception: if at any intermediate step you get 11, 22 or 33, don't reduce further — these are master numbers. You can calculate it automatically in our <a href="<?php echo base_url('/en/life-path'); ?>" style="color: #2E86AB;">life path calculator</a>.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        Does numerology have a scientific basis?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Not in the conventional academic sense. Numerology is a symbolic and philosophical system, not an empirical science. Its value lies in practical usefulness: many people find in it a coherent framework for understanding their patterns, strengths and challenges — similar to other self-knowledge tools like MBTI or the Enneagram. At Numeragic, we use it exactly that way: as a guide, not as absolute truth.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        What are master numbers 11, 22 and 33?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        These are numbers that aren't reduced further because they carry an especially intense vibration. <strong style="color: #2E86AB;">11</strong> represents elevated intuition and spiritual sensitivity. <strong style="color: #2E86AB;">22</strong>, the "Master Builder", embodies the ability to materialize grand visions in the real world. <strong style="color: #2E86AB;">33</strong> is the number of the spiritual master, associated with teaching and universal compassion. They appear when intermediate steps in your calculation sum to exactly 11, 22 or 33.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        How is numerology different from astrology?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Astrology analyzes the position of the planets at the moment of your birth. Numerology works exclusively with numbers derived from your name and birth date, with no reference to celestial positions. They're complementary systems that share the same goal — self-knowledge — but with different languages. Many people use both in parallel: astrology describes the <em>external energetic context</em>, numerology describes <em>personal inner energy</em>.
                    </div>
                </details>

                <details style="margin-bottom: 0; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        Can I change my destiny if I don't like my number?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Numerology doesn't determine your destiny: it describes it as a tendency. There's no such thing as a "bad" number — each one has challenges and strengths. What numerology reveals are the energies you're working with, not a sentence. The core premise is that when you understand your energetic pattern, you can work <em>with</em> it instead of against it. The numbers are the map, but you always decide how to walk the territory.
                    </div>
                </details>

            </div>
        </section>

        <!-- Oracle Section  -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="<?php echo image_url('tarot.svg'); ?>" style="max-width: 80px;">
            <h2>Rider-Waite Tarot Guide</h2>
            <p>Want to learn tarot or consult a specific card? Discover the meaning of the 78 cards from the world's most popular tarot deck</p>
            <a href="tarot" class="oracle-btn">View Tarot</a>
        </section>

        <!-- Blog Section -->
        <section class="blog-section">
            <h2><img src="<?php echo image_url('blog.svg'); ?>" style="max-width: 40px;"> Latest numerology posts</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="<?php echo base_url('/en/blog/<?php echo $post['slug']; ?>'); ?>" class="blog-article">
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
                <a href="<?php echo base_url('/en/blog'); ?>">View all posts</a>
            </div>
        </section>
</div>

<!-- FAQ Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is numerology and how does it work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Numerology is a system of knowledge that studies the relationship between numbers and the patterns of a person's life. It works by assigning numerical values (1 to 9) to the letters of your name and the digits of your birth date. By reducing those sums you get a number that describes your vital energy, your purpose and your natural tendencies. It doesn't predict events: it reveals the energies you're already working with."
      }
    },
    {
      "@type": "Question",
      "name": "How do I calculate my life path number?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Add all the digits of your birth date and reduce them to a single digit. For example, born on 08/15/1990: 0+8+1+5+1+9+9+0 = 33, then 3+3 = 6. Your life path number is 6. Exception: if at any step you get 11, 22 or 33, don't reduce further — these are master numbers."
      }
    },
    {
      "@type": "Question",
      "name": "Does numerology have a scientific basis?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Not in the conventional academic sense. Numerology is a symbolic and philosophical system, not an empirical science. Its value lies in practical usefulness: many people find it a coherent framework for understanding their patterns, strengths and challenges, similar to tools like MBTI or the Enneagram."
      }
    },
    {
      "@type": "Question",
      "name": "What are master numbers 11, 22 and 33?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "These are numbers that carry an especially intense vibration and are not reduced further. 11 represents elevated intuition and spiritual sensitivity. 22, the Master Builder, embodies the ability to materialize grand visions. 33 is the number of the spiritual master, associated with teaching and universal compassion."
      }
    },
    {
      "@type": "Question",
      "name": "How is numerology different from astrology?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Astrology analyzes the position of the planets at the moment of birth. Numerology works with numbers derived from your name and birth date, with no reference to celestial positions. They are complementary systems: astrology describes the external energetic context, numerology describes personal inner energy."
      }
    },
    {
      "@type": "Question",
      "name": "Can I change my destiny if I don't like my number?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Numerology doesn't determine your destiny: it describes it as a tendency. There is no bad number — each has challenges and strengths. When you understand your energetic pattern, you can work with it instead of against it. The numbers are the map, but you always decide how to walk the territory."
      }
    }
  ]
}
</script>

<?php include 'includes/footer.php'; ?>