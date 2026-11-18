<?php
$page_title = "Numerology Blog | Guides, Tips and Numerological Analysis";
$page_description = "Discover the secrets of numerology with our complete guides, celebrity analysis, business tips and everything about numbers and destiny.";
$page_keywords = "numerology blog, numerology guides, celebrity numerology, business numerology, numerological advice, numerology articles";
$current_page = "blog";

require_once '../../blog-system/config/database.php';
require_once '../../blog-system/classes/BlogManager.php';
require_once '../../blog-system/classes/CategoryTagManager.php';

$blog_manager = new BlogManager();
$cat_manager = new CategoryTagManager();

$all_categories = $cat_manager->getCategoriesWithCount();
$all_tags = $cat_manager->getTagsWithCount();

$filter_categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
$filter_tag = isset($_GET['tag']) ? trim($_GET['tag']) : '';

if ($filter_categoria) {
    $filtered_category = null;
    foreach ($all_categories as $cat) {
        if ($cat['slug_en'] === $filter_categoria) {
            $filtered_category = $cat;
            break;
        }
    }
    if ($filtered_category) {
        $posts = $blog_manager->getPublishedPosts('en', 1, 9999, $filtered_category['id']);
    } else {
        $posts = [];
    }
    $total_pages = 1;
    $page = 1;
} elseif ($filter_tag) {
    $posts = $blog_manager->getPublishedPostsByTag('en', $filter_tag);
    $total_pages = 1;
    $page = 1;
} else {
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $posts_per_page = 10;
    $posts = $blog_manager->getPublishedPosts('en', $page, $posts_per_page);
    $total_posts = $blog_manager->getTotalPublishedPosts();
    $total_pages = ceil($total_posts / $posts_per_page);
}

include '../includes/header.php';
?>

<div class="blog-container">
    <header class="blog-header">
        <h1>✨ Numerology Blog ✨</h1>
        <p>Discover the secrets of numbers and their influence on your life</p>
    </header>

    <!-- Category filters and tag cloud -->
    <div class="blog-filters">
        <div class="category-filters">
            <a href="<?php echo base_url('/en/blog/'); ?>" class="filter-btn <?php echo !$filter_categoria && !$filter_tag ? 'active' : ''; ?>">All</a>
            <?php foreach ($all_categories as $cat): ?>
                <?php if ($cat['post_count'] > 0): ?>
                <a href="<?php echo base_url('/en/blog/?categoria=<?php echo htmlspecialchars($cat['slug_en']); ?>'); ?>"
                   class="filter-btn <?php echo $filter_categoria === $cat['slug_en'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name_en']); ?>
                    <span class="filter-count">(<?php echo $cat['post_count']; ?>)</span>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php
        $tags_with_posts = array_filter($all_tags, fn($t) => $t['post_count'] > 0);
        if (!empty($tags_with_posts)):
        ?>
        <div class="tag-cloud">
            <?php foreach ($tags_with_posts as $tag): ?>
            <a href="<?php echo base_url('/en/blog/?tag=<?php echo htmlspecialchars($tag['slug_en']); ?>'); ?>"
               class="tag-btn <?php echo $filter_tag === $tag['slug_en'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($tag['name_en']); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Articles Grid -->
    <?php if (empty($posts)): ?>
        <div class="no-posts">
            <p>No articles in this category yet.</p>
            <a href="<?php echo base_url('/en/blog/'); ?>" class="btn btn-primary">View all articles</a>
        </div>
    <?php else: ?>
        <div class="articles-grid">
            <?php foreach ($posts as $post): ?>
                <article class="article-card">
                    <a href="<?php echo $post['slug']; ?>" style="display: block; text-decoration: none;">
                        <div class="article-image" style="background-image: url('<?php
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
                            <span style="display: flex; align-items: center;"><img src="<?php echo image_url('calendar.png'); ?>" style="width: 20px" /> <?php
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
                    <a href="<?php echo base_url('/en/blog/?page=<?php echo $page - 1; ?>'); ?>" class="pagination-prev">← Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="<?php echo base_url('/en/blog/?page=<?php echo $i; ?>'); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="<?php echo base_url('/en/blog/?page=<?php echo $page + 1; ?>'); ?>" class="pagination-next">Next →</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>

    <div class="blog-intro">
        <p>Welcome to our numerology blog, where we explore how numbers influence your life, relationships and decisions. Here you'll find practical guides to calculate your life path number, couple compatibility analysis, tips for choosing business names with good energy and much more.</p>
        <p>We publish educational content regularly, from basic numerology concepts to deep analysis of how to apply this ancient wisdom in your daily life. Browse by categories or discover our most recent articles.</p>
    </div>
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
