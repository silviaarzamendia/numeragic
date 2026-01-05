<?php
$page_title = "Blog de Numerología | Guías, Consejos y Análisis Numerológicos";
$page_description = "Descubre los secretos de la numerología con nuestras guías completas, análisis de famosos, consejos empresariales y todo sobre números y destino.";
$page_keywords = "blog numerología, guías numerología, numerología famosos, numerología empresas, consejos numerológicos, artículos numerología";
$current_page = "blog";

// Incluir sistema de blog
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();

// Parámetros de paginación
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$posts_per_page = 10;

// Obtener posts
$posts = $blog_manager->getPublishedPosts('es', $page, $posts_per_page);
$total_posts = $blog_manager->getTotalPublishedPosts();
$total_pages = ceil($total_posts / $posts_per_page);

include '../includes/header.php';
?>

<div class="blog-container">
    <header class="blog-header">
        <h1>✨ Blog de Numerología ✨</h1>
        <p>Descubre los secretos de los números y su influencia en tu vida</p>
    </header>

    <div class="blog-intro">
        <p>Bienvenido a nuestro blog de numerología, donde exploramos cómo los números influyen en tu vida, relaciones y decisiones. Aquí encontrarás guías prácticas para calcular tu número de vida, análisis de compatibilidad de parejas, consejos para elegir nombres empresariales con buena energía y mucho más.</p>
        <p>Publicamos contenido educativo regularmente, desde conceptos básicos de numerología hasta análisis profundos de cómo aplicar esta sabiduría ancestral en tu día a día. Navega por categorías o descubre nuestros artículos más recientes.</p>
    </div>

    <!-- Grid de Artículos -->
    <?php if (empty($posts)): ?>
        <div class="no-posts">
            <p>Próximamente publicaremos contenido interesante sobre numerología.</p>
            <a href="/" class="btn btn-primary">Volver al inicio</a>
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
                                // Formato de fecha como en tu ejemplo "Julio 2025"
                                $meses = [
                                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                                ];
                                $fecha = new DateTime($post['published_at']);
                                echo $meses[(int)$fecha->format('n')] . ' ' . $fecha->format('Y');
                            ?></span>
                            <a href="<?php echo $post['slug']; ?>" class="read-more">Leer más →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($total_pages > 1): ?>
            <nav class="pagination">
                <?php if ($page > 1): ?>
                    <a href="/blog/?page=<?php echo $page - 1; ?>" class="pagination-prev">
                        ← Anterior
                    </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="/blog/?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="/blog/?page=<?php echo $page + 1; ?>" class="pagination-next">
                        Siguiente →
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

    <!-- Sección de Calculadoras Relacionadas -->
    <div class="related-calculators">
        <h3>Prueba nuestras calculadoras numerológicas</h3>
        <div class="calculator-links">
            <a href="../empresas" class="calculator-link">🏢 Numerología empresas</a>
            <a href="../nombres-personales" class="calculator-link">🎯 Número de destino</a>
            <a href="../numero-vida" class="calculator-link">🛤️ Número de vida</a>
            <a href="../numero-personalidad" class="calculator-link">👁️ Personalidad</a>
            <a href="../compatibilidad" class="calculator-link">💕 Compatibilidad</a>
            <a href="../numeros-suerte" class="calculator-link">🍀 Números de suerte</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>