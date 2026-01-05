<?php
$page_title = "Numerology Blog | Guides, Tips and Numerological Analysis";
$page_description = "Discover the secrets of numerology with our complete guides, celebrity analysis, business tips and everything about numbers and destiny.";
$page_keywords = "numerology blog, numerology guides, celebrity numerology, business numerology, numerological advice, numerology articles";
$current_page = "blog";

// Incluir sistema de blog
require_once '../../blog-system/config/database.php';
require_once '../../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();

// Parámetros de paginación
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$posts_per_page = 10;

// Obtener posts en inglés
$posts = $blog_manager->getPublishedPosts('en', $page, $posts_per_page);
$total_posts = $blog_manager->getTotalPublishedPosts();
$total_pages = ceil($total_posts / $posts_per_page);

include '../includes/header.php';
?>

<div class="blog-container">
    <header class="blog-header">
        <h1>✨ Numerology Blog ✨</h1>
        <p>Discover the secrets of numbers and their influence on your life</p>
    </header>

    <div class="blog-intro">
        <p>Welcome to our numerology blog, where we explore how numbers influence your life, relationships and decisions. Here you'll find practical guides to calculate your life path number, couple compatibility analysis, tips for choosing business names with good energy and much more.</p>
        <p>We publish educational content regularly, from basic numerology concepts to deep analysis of how to apply this ancient wisdom in your daily life. Browse by categories or discover our most recent articles.</p>
    </div>

    <!-- Articles Grid -->
    <?php if (empty($posts)): ?>
        <div class="no-posts">
            <p>Coming soon: interesting content about numerology.</p>
            <a href="/en/" class="btn btn-primary">Back to home</a>
        </div>
    <?php else: ?>
        <div class="articles-grid">
            <?php foreach ($posts as $post): ?>
                <article class="article-card">
                    <a href="<?php echo $post['slug']; ?>" style="display: block; text-decoration: none;">
    <div class="article-image" style="background-image: url('<?php 
        // Usar image_list para thumbnails, con fallback a imagen por defecto
        if ($post['image_list']) {
            echo '/images/blog/' . $post['image_list'];
        } else {
            echo '/images/blog/default-thumbnail.jpg';
        }
    ?>');">
    </div>
</a>
                    <div class="article-content">
                        <?php if ($post['category_name']): ?>
                            <span class="article-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                        <?php endif; ?>
                        <h2 class="article-title">
                            <a href="<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                        </h2>
                        <?php if ($post['excerpt']): ?>
                            <p class="article-excerpt">
                                <?php echo htmlspecialchars($post['excerpt']); ?>
                            </p>
                        <?php endif; ?>
                        <div class="article-meta">
                            <span style="display: flex; align-items: center;"><img src="/images/calendar.png" style="width: 20px" /> <?php 
                                $months = [
                                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                                ];
                                $date = new DateTime($post['published_at']);
                                echo $months[(int)$date->format('n')] . ' ' . $date->format('Y');
                            ?></span>
                            <a href="<?php echo $post['slug']; ?>" class="read-more">Read more →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($total_pages > 1): ?>
            <nav class="pagination">
                <?php if ($page > 1): ?>
                    <a href="/en/blog/?page=<?php echo $page - 1; ?>" class="pagination-prev">
                        ← Previous
                    </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="/en/blog/?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="/en/blog/?page=<?php echo $page + 1; ?>" class="pagination-next">
                        Next →
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

    <!-- Related Calculators Section -->
    <div class="related-calculators">
        <h3>🧮 Try our numerological calculators</h3>
        <div class="calculator-links">
            <a href="../business" class="calculator-link">🏢 Business numerology</a>
            <a href="../personal-names" class="calculator-link">🎯 Destiny number</a>
            <a href="../life-path" class="calculator-link">🛤️ Life path number</a>
            <a href="../personality-number" class="calculator-link">👁️ Personality</a>
            <a href="../compatibility" class="calculator-link">💕 Compatibility</a>
            <a href="../lucky-numbers" class="calculator-link">🍀 Lucky numbers</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>