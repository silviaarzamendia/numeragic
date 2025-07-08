<?php
$page_title = "Calculadoras de Numerologia Grátis | Descubra Sua Energia Numerológica - Numeragic";
$page_description = "Calculadoras de numerologia gratuitas para descobrir seu caminho de vida, número do destino, compatibilidade e numerologia empresarial. Desvende seus segredos numerológicos agora!";
$page_keywords = "calculadora numerologia grátis, número do caminho da vida, número do destino, compatibilidade numerologia, numerologia empresarial, números da sorte calculadora";
$current_page = "home";

include 'includes/header.php';
?>

<div class="container">
        <!-- Cabeçalho Principal -->
        <header class="header">
            <h1>🔮 Numeragic</h1>
            <p>Calculadoras de numerologia gratuitas para descobrir sua energia numerológica</p>
        </header>

        <!-- Grade Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (sua calculadora principal) -->
            <a href="/br/empresas" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon">🏢</span>
                <h3>Numerologia Empresarial</h3>
                <p>Descubra a energia numerológica da sua empresa e encontre o nome perfeito para seu negócio</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Nomes Pessoais -->
            <a href="/br/nomes-pessoais" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon">✨</span>
                <h3>Nomes Pessoais</h3>
                <p>Calcule seu número do destino e descubra as características da sua personalidade segundo a numerologia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Número da Vida -->
            <a href="/br/caminho-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon">🛤️</span>
                <h3>Caminho de Vida</h3>
                <p>Encontre seu caminho de vida e o propósito que você veio cumprir nesta existência</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Compatibilidade -->
            <a href="/br/compatibilidade" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon">💕</span>
                <h3>Compatibilidade de Casal</h3>
                <p>Analise a compatibilidade numerológica entre duas pessoas e descubra seu potencial amoroso</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Personalidade -->
            <a href="/br/numero-personalidade" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon">🎭</span>
                <h3>Número da Personalidade</h3>
                <p>Descubra como os outros te percebem e qual é sua imagem exterior segundo a numerologia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Números da Sorte -->
            <a href="/br/numeros-sorte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon">🍀</span>
                <h3>Números da Sorte</h3>
                <p>Encontre seus números pessoais da sorte baseados na sua data de nascimento e nome</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>
        </section>

        <!-- Seção do Oráculo (menos proeminente) -->
        <section class="oracle-section" data-calculator="oraculo">
            <h2>🔮 Oráculo Numerológico</h2>
            <p>Tem uma pergunta específica? Consulte nosso oráculo numerológico único</p>
            <a href="/br/oraculo-numerologia" class="oracle-btn">Ver Oráculo</a>
        </section>

        <!-- Seção do Blog -->
        <section class="blog-section">
            <h2>📚 Últimos artigos de numerologia</h2>
            
            <div class="blog-articles">

                <a href="/br/blog/por-que-fazer-teste-compatibilidade-casal-guia-completo" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/test-compatibilidad-pareja.jpg')"></div>
                    <div class="blog-content">
                        <span class="blog-category">Relacionamentos e amor</span>
                        <h3 class="blog-title">Por que fazer um teste de compatibilidade de casal? O guia completo para fortalecer seu relacionamento</h3>
                        <p class="blog-excerpt">Descubra os benefícios de fazer um teste de compatibilidade de casal e como usar os resultados para fortalecer seu relacionamento. Inclui calculadora de compatibilidade numerológica gratuita...</p>
                        <span class="blog-more">Leia mais →</span>
                    </div>
                </a>

                <a href="/br/blog/o-que-e-numerologia-guia-completo" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/que-es-numerologia.avif')"></div>
                    <div class="blog-content">
                        <span class="blog-category">Guias básicos</span>
                        <h3 class="blog-title">O que é numerologia? Guia completo para iniciantes</h3>
                        <p class="blog-excerpt">Descubra o fascinante mundo da numerologia do zero. Aprenda o que é, como funciona e como você pode usá-la no seu dia a dia.</p>
                        <span class="blog-more">Leia mais →</span>
                    </div>
                </a>

                <a href="/br/blog/como-escolher-nome-empresa-numerologia" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/nombre-para-tu-empresa.jpg')"></div>
                    <div class="blog-content">
                        <span class="blog-category">Numerologia empresarial</span>
                        <h3 class="blog-title">Como escolher o nome perfeito para sua empresa com numerologia</h3>
                        <p class="blog-excerpt">Aprenda a utilizar a numerologia para criar nomes de empresa que atraem sucesso, clientes e prosperidade. Guia passo a passo...</p>
                        <span class="blog-more">Leia mais →</span>
                    </div>
                </a>

                <a href="/br/blog/numeros-que-atraem-amor-relacionamentos-duradouros" class="blog-article">
                    <div class="blog-image" style="background-image: url('../images/blog/thumbnails/compatibilidad-pareja.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Amor e relacionamentos</span>
                        <h3 class="blog-title">Números que atraem amor e relacionamentos duradouros</h3>
                        <p class="blog-excerpt">Descubra quais números têm o poder de atrair amor para sua vida e como usá-los para encontrar relacionamentos duradouros.</p>
                        <span class="blog-more">Leia mais →</span>
                    </div>
                </a>
            </div>

            <div class="blog-footer">
                <a href="/br/blog">Ver todos</a>
            </div>
        </section>
</div>

<?php include 'includes/footer.php'; ?>