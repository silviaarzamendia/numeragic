<?php
$page_title = "Calculadoras de Numerologia Grátis | Descubra Sua Energia Numerológica - Numeragic";
$page_description = "Calculadoras de numerologia gratuitas para descobrir seu caminho de vida, número do destino, compatibilidade e numerologia empresarial. Desvende seus segredos numerológicos agora!";
$page_keywords = "calculadora numerologia grátis, número do caminho da vida, número do destino, compatibilidade numerologia, numerologia empresarial, números da sorte calculadora";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('br', 6);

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
                <h3><img src="/images/empresas.svg" style="max-width: 30px;">Numerologia Empresarial</h3>
                <p>Descubra a energia numerológica da sua empresa e encontre o nome perfeito para seu negócio. Por exemplo, se sua empresa se chama 'Luna Digital', calcularemos sua vibração numerológica e te diremos se está alinhada com sua missão.</p>
<p>Ideal para empreendedores que buscam um nome que ressoe com seu propósito.</p>
                <span class="calculator-badge">Ver Calculadora Empresarial</span>
            </a>

            <!-- Nomes Pessoais -->
            <a href="/br/nomes-pessoais" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="/images/nombres.svg" style="max-width: 30px;"> Nomes Pessoais</h3>
                <p>Calcule seu número do destino e descubra as características da sua personalidade segundo a numerologia. Por exemplo, se você se chama 'Maria Gonzalez', revelaremos que talentos naturais você tem e como os outros te percebem.</p>
<p>Conheça a energia do seu nome e entenda melhor quem você realmente é.</p>
                <span class="calculator-badge">Ver Calculadora de Nomes</span>
            </a>

            <!-- Número da Vida -->
            <a href="/br/caminho-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="/images/camino.svg" style="max-width: 30px;"> Caminho de Vida</h3>
                <p>Encontre seu caminho de vida e o propósito que você veio cumprir nesta existência. Se você nasceu em 15/08/1990, descobrirá qual é sua missão principal e que desafios enfrentará no seu desenvolvimento pessoal.</p>
<p>Sua data de nascimento revela o mapa da sua vida e destino.</p>
                <span class="calculator-badge">Ver Calculadora de Vida</span>
            </a>

            <!-- Compatibilidade -->
            <a href="/br/compatibilidade" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="/images/compatibilidad.svg" style="max-width: 30px;"> Compatibilidade de Casal</h3>
                <p>Analise a compatibilidade numerológica entre duas pessoas e descubra seu potencial amoroso. Por exemplo, compare 'João Pereira' e 'Ana Lopez' para ver se suas energias se complementam ou se precisam trabalhar certos aspectos.</p>
<p>Ideal para entender melhor seu relacionamento e fortalecer vínculos afetivos.</p>
                <span class="calculator-badge">Ver Calculadora de Compatibilidade</span>
            </a>

            <!-- Personalidade -->
            <a href="/br/numero-personalidade" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="/images/personalidad.svg" style="max-width: 30px;"> Número da Personalidade</h3>
                <p>Descubra como os outros te percebem e qual é sua imagem exterior segundo a numerologia. Seu número da personalidade revela a primeira impressão que você causa e como é visto no âmbito social e profissional.</p>
<p>Conheça a máscara que você mostra ao mundo e aprenda a usá-la conscientemente.</p>
                <span class="calculator-badge">Ver Calculadora de Personalidade</span>
            </a>

            <!-- Números da Sorte -->
            <a href="/br/numeros-sorte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <h3><img src="/images/suerte.svg" style="max-width: 30px;"> Números da Sorte</h3>
                <p>Encontre seus números pessoais da sorte baseados na sua data de nascimento e nome. Estes números têm uma vibração especial com você e podem te ajudar em decisões importantes, sorteios ou simplesmente como guia energética.</p>
<p>Descubra quais números levam sua assinatura vibratória e use-os a seu favor.</p>
                <span class="calculator-badge">Ver Calculadora da Sorte</span>
            </a>
        </section>

        <!-- Bloco Educativo sobre Numerologia -->
<section class="intro-section" style="border-radius: 20px;padding: 40px;margin-bottom: 40px;text-align: center;border: 1px solid rgba(255,255,255,0.3); background: none; box-shadow: none;">
    
    <h2 style="color: #f7c50e;font-size: 2em;margin-bottom: 25px;font-weight: 600;">Alguma vez você sentiu que certos nomes ou datas "ressoam" com você de maneira especial?</h2>
    
    <div style="text-align: center;max-width: 700px;margin: 0 auto;color: white;line-height: 1.8;font-size: 1.1em;letter-spacing: .5px;">
        
        <p style="margin-bottom: 20px;font-size: 1.15em;font-weight: 500; color: #ffffff">
            Isso não é casualidade. <strong style="color: #ffffff;">A numerologia te ajuda a validar o que sua intuição já sabe.</strong>
        </p>
        
        <p style="margin-bottom: 20px;">
            Não se trata de prever o futuro, mas de entender a energia que te rodeia para tomar decisões mais alinhadas com quem você realmente é.
        </p>
        
        <p style="margin-bottom: 25px;">
            Cada número de 1 a 9 tem uma vibração única. Quando aplicamos esta sabedoria ao seu <b>nome</b>, <b>data de nascimento</b> ou ao <b>nome da sua empresa</b>, revelamos <b>informação valiosa</b> sobre seu caminho e propósito.
        </p>
        
        <p style="font-weight: 400; font-size: 1.05em; padding: 20px; background: rgba(247, 197, 14, 0.1); border-radius: 15px; border: 1px solid rgba(247, 197, 14, 0.3);">
            Tudo o que você precisa é <strong style="color: #f7c50e;">seu nome completo ou data de nascimento</strong>. Os cálculos são <strong style="color: #f7c50e;">instantâneos, gratuitos e completamente privados</strong>. 
        </p>
    </div>
</section>

        <!-- Seção do Oráculo  -->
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