<?php
$page_title = "Blog de Numerologia | Guias, Conselhos e Análises Numerológicas";
$page_description = "Descubra os segredos da numerologia com nossos guias completos, análises de famosos, conselhos empresariais e tudo sobre números e destino.";
$page_keywords = "blog numerologia, guias numerologia, numerologia famosos, numerologia empresas, conselhos numerológicos, artigos numerologia";
$current_page = "blog";

// Incluir sistema de blog
require_once '../../blog-system/config/database.php';
require_once '../../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();

// Parámetros de paginación
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$posts_per_page = 10;

// Obtener posts en portugués
$posts = $blog_manager->getPublishedPosts('br', $page, $posts_per_page);
$total_posts = $blog_manager->getTotalPublishedPosts();
$total_pages = ceil($total_posts / $posts_per_page);

include '../includes/header.php';
?>

<div class="blog-container">
    <header class="blog-header">
        <h1>✨ Blog de Numerologia ✨</h1>
        <p>Descubra os segredos dos números e sua influência na sua vida</p>
    </header>
    <div class="blog-intro">
        <p>Bem-vindo ao nosso blog de numerologia, onde exploramos como os números influenciam sua vida, relacionamentos e decisões. Aqui você encontrará guias práticos para calcular seu número do caminho de vida, análise de compatibilidade de casais, dicas para escolher nomes empresariais com boa energia e muito mais.</p>
        <p>Publicamos conteúdo educativo regularmente, desde conceitos básicos de numerologia até análises profundas de como aplicar esta sabedoria ancestral no seu dia a dia. Navegue por categorias ou descubra nossos artigos mais recentes.</p>
    </div>

    <!-- Grid de Artigos -->
    <?php if (empty($posts)): ?>
        <div class="no-posts">
            <p>Em breve: conteúdo interessante sobre numerologia.</p>
            <a href="/br/" class="btn btn-primary">Voltar ao início</a>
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
                                $meses = [
                                    1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                                    5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                                    9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
                                ];
                                $fecha = new DateTime($post['published_at']);
                                echo $meses[(int)$fecha->format('n')] . ' ' . $fecha->format('Y');
                            ?></span>
                            <a href="<?php echo $post['slug']; ?>" class="read-more">Ler mais →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($total_pages > 1): ?>
            <nav class="pagination">
                <?php if ($page > 1): ?>
                    <a href="/br/blog/?page=<?php echo $page - 1; ?>" class="pagination-prev">
                        ← Anterior
                    </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="/br/blog/?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="/br/blog/?page=<?php echo $page + 1; ?>" class="pagination-next">
                        Próximo →
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>


   

    <!-- CTA para calculadoras -->
    <section class="related-calculators">
        <h3>🔮 Explore sua numerologia completa</h3>
        <p style="margin-bottom: 20px">Depois de ler sobre numerologia, que tal calcular seus próprios números?</p>
        <div class="calculator-links">
            <a href="../numeros-sorte" class="calculator-link">🍀 Números da Sorte</a>
            <a href="../nomes-pessoais" class="calculator-link">✨ Número do Destino</a>
            <a href="../caminho-vida" class="calculator-link">🛤️ Caminho de Vida</a>
            <a href="../compatibilidade" class="calculator-link">💕 Compatibilidade</a>
        </div>
    </section>
</div>

<?php include '../includes/footer.php'; ?>