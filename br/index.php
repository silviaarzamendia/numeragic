<?php
$page_title = "Calculadoras de Numerologia Grátis | Descubra Sua Energia Numerológica - Numeragic";
$page_description = "Calculadoras de numerologia gratuitas para descobrir seu caminho de vida, número do destino, compatibilidade e numerologia empresarial. Desvende seus segredos numerológicos agora!";
$page_keywords = "calculadora numerologia grátis, número do caminho da vida, número do destino, compatibilidade numerologia, numerologia empresarial, números da sorte calculadora";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('br', 2);

include 'includes/header.php';
?>

<div class="container">
        <!-- Cabeçalho Principal -->
        <header class="header">
            <img src="/images/logo-numeragic-blanco.svg" alt="Numeragic" class="logo-home" >
            <p>Calculadoras de numerologia gratuitas para descobrir sua energia numerológica</p>
        </header>

        <!-- Grade Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (sua calculadora principal) -->
            <a href="/br/empresas" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon"><img src="/images/empresas.svg" style="max-width: 80px;"></span>
                <h3>Numerologia Empresarial</h3>
                <p>Descubra a energia numerológica da sua empresa e encontre o nome perfeito para seu negócio</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Nomes Pessoais -->
            <a href="/br/nomes-pessoais" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon"><img src="/images/nombres.svg" style="max-width: 80px;"></span>
                <h3>Nomes Pessoais</h3>
                <p>Calcule seu número do destino e descubra as características da sua personalidade segundo a numerologia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Número da Vida -->
            <a href="/br/caminho-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon"><img src="/images/camino.svg" style="max-width: 80px;"></span>
                <h3>Caminho de Vida</h3>
                <p>Encontre seu caminho de vida e o propósito que você veio cumprir nesta existência</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Compatibilidade -->
            <a href="/br/compatibilidade" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon"><img src="/images/compatibilidad.svg" style="max-width: 80px;"></span>
                <h3>Compatibilidade de Casal</h3>
                <p>Analise a compatibilidade numerológica entre duas pessoas e descubra seu potencial amoroso</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Personalidade -->
            <a href="/br/numero-personalidade" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon"><img src="/images/personalidad.svg" style="max-width: 80px;"></span>
                <h3>Número da Personalidade</h3>
                <p>Descubra como os outros te percebem e qual é sua imagem exterior segundo a numerologia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Números da Sorte -->
            <a href="/br/numeros-sorte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon"><img src="/images/suerte.svg" style="max-width: 80px;"></span>
                <h3>Números da Sorte</h3>
                <p>Encontre seus números pessoais da sorte baseados na sua data de nascimento e nome</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>
        </section>

        <!-- Seção do Oráculo (menos proeminente) -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="/images/tarot.svg" style="max-width: 80px;">
            <h2>Guia de Tarot Rider-Waite</h2>
            <p>Quer aprender tarot ou consultar uma carta específica? Descubra o significado das 78 cartas do tarot mais popular do mundo</p>
            <a href="tarot" class="oracle-btn">Ver Tarot</a>
        </section>

        <!-- Seção do Blog -->
        <section class="blog-section">
            <h2><img src="/images/blog.svg" style="max-width: 40px;"> Últimos artigos de numerologia</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="/br/blog/<?php echo $post['slug']; ?>" class="blog-article">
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
                                <span class="blog-more">Ler mais →</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback se não há posts -->
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Em breve: conteúdo interessante sobre numerologia.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="blog-footer">
                <a href="/br/blog">Ver todos</a>
            </div>
        </section>
</div>

<?php include 'includes/footer.php'; ?>