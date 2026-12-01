<?php
/**
 * Post Individual - Numeragic Blog
 * Sistema dinámico que obtiene el post por slug
 */

// Incluir sistema de blog (carga BASE_PATH y las funciones helper)
require_once '../blog-system/config/database.php';
require_once '../includes/functions.php';
require_once '../blog-system/classes/BlogManager.php';

// Capturar el slug de la URL
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Quitar BASE_PATH (ej: /numeragic) antes de extraer el slug
if (defined('BASE_PATH') && BASE_PATH !== '' && strpos($path, BASE_PATH) === 0) {
    $path = substr($path, strlen(BASE_PATH));
}

// Extraer slug del path /blog/slug-aqui
$slug = '';
if (preg_match('#^/blog/([^/]+)/?$#', $path, $matches)) {
    $slug = $matches[1];
}

// Si no hay slug, redireccionar al índice del blog
if (empty($slug)) {
    header('Location: ' . base_url('/blog/'));
    exit;
}

$blog_manager = new BlogManager();
$post = $blog_manager->getPostBySlug($slug, 'es');

// Si no existe el post, mostrar 404
if (!$post) {
    header('HTTP/1.1 404 Not Found');
    // Podrías incluir tu página 404 aquí
    echo "<h1>Post no encontrado</h1>";
    exit;
}

// Obtener posts relacionados
$related_posts = $blog_manager->getRelatedPosts($post['id'], 'es', $post['category_id'], 2);

// Variables para el header
$page_title = $post['seo_title_es'] ?: $post['title_es'];
$page_description = $post['meta_description_es'] ?: substr(strip_tags($post['excerpt_es']), 0, 160);
$page_keywords = $post['meta_keywords_es'];
$current_page = "blog-post";

// Configurar imagen para Open Graph
if ($post && $post['image_list']) {
    $og_image = site_url('/images/blog/' . $post['image_list']);
} else {
    $og_image = site_url('/images/numeragic-default-share.jpg');
}

include '../includes/header.php';
?>

<div class="blog-container">
    <article class="article-single">
        <?php if ($post['image_content']): ?>
                    <img src="<?php echo image_url('blog/' . $post['image_content']); ?>" 
                        alt="<?php echo htmlspecialchars($post['image_alt_es']); ?>" class="heroimg">
            <?php endif; ?>
        <!-- Breadcrumbs -->
        <nav class="breadcrumbs">
            <a href="<?php echo base_url('/'); ?>">Inicio</a> 
            &raquo; <a href="<?php echo base_url('/blog/'); ?>">Blog</a>
            <?php if ($post['category_name']): ?>
                &raquo; <span><?php echo htmlspecialchars($post['category_name']); ?></span>
            <?php endif; ?>
            &raquo; <span><?php echo htmlspecialchars($post['title_es']); ?></span>
        </nav>
        
        <header class="article-header">
            
            
            <h1><?php echo htmlspecialchars($post['title_es']); ?></h1>
            
            <div class="article-meta">
                <span class="article-date"  style="display: flex; align-items: center;">
                    <img src="<?php echo image_url('calendar.png'); ?>" style="width: 20px" /> <?php echo date('d/m/Y', strtotime($post['published_at'])); ?>
                </span>
                <span class="reading-time" style="display: flex; align-items: center;">
                    <img src="<?php echo image_url('stopwatch.png'); ?>" style="width: 20px" />  <?php echo $post['reading_time']; ?> min de lectura
                </span>
                <?php if ($post['category_name']): ?>
                    <span class="article-category">
                        <?php echo htmlspecialchars($post['category_name']); ?>
                    </span>
                <?php endif; ?>
                <span class="article-author">
                    👤 <?php echo htmlspecialchars($post['author']); ?>
                </span>
            </div>
        </header>

        

        <div class="article-content">
            <?php echo $post['content_es']; ?>
        </div>
        
        <?php if (!empty($post['tags'])): ?>
            <div class="article-tags">
                <h4>Tags:</h4>
                <?php foreach ($post['tags'] as $tag): ?>
                    <span class="tag"><?php echo htmlspecialchars($tag['name']); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Compartir en redes sociales -->
        <div class="social-share">
            <h4>Compartir este artículo:</h4>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(site_url('/blog/' . $post['slug_es'])); ?>"
               target="_blank" rel="noopener"><img src="<?php echo image_url('facebook-f.svg'); ?>" style="width: 24px; margin-right: 3px"> Facebook</a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(site_url('/blog/' . $post['slug_es'])); ?>&text=<?php echo urlencode($post['title_es']); ?>"
               target="_blank" rel="noopener"><img src="<?php echo image_url('twitter-x.svg'); ?>" style="width: 24px; margin-right: 3px"> Twitter</a>
            <a href="https://wa.me/?text=<?php echo urlencode($post['title_es'] . ' ' . site_url('/blog/' . $post['slug_es'])); ?>"
               target="_blank" rel="noopener"><img src="<?php echo image_url('whatsapp.svg'); ?>" style="width: 24px; margin-right: 3px"> WhatsApp</a>
        </div>
    </article>
    
    <?php if (!empty($related_posts)): ?>
        <section class="related-posts">
            <h3>Artículos relacionados</h3>
            <div class="related-posts-grid">
                <?php foreach ($related_posts as $related): ?>
                    <article class="related-post">
                        <a href="<?php echo base_url('/blog/' . $related['slug']); ?>">
                            <?php if ($related['image_list']): ?>
                                <img src="<?php echo image_url('blog/' . $related['image_content']); ?>" 
                                     alt="<?php echo htmlspecialchars($related['image_alt']); ?>">
                            <?php endif; ?>
                            <h4><?php echo htmlspecialchars($related['title']); ?></h4>
                            <?php if ($related['excerpt']): ?>
                                <p><?php echo htmlspecialchars(substr($related['excerpt'], 0, 100)) . '...'; ?></p>
                            <?php endif; ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <!-- Navegación del blog -->
    <div style="text-align: center; margin: 40px 0;">
        <a href="../blog" class="btn">← Volver al blog</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>