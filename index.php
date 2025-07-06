<?php
$page_title = "Blog de Numerología | Guías, Consejos y Análisis Numerológicos";
$page_description = "Calculadoras de numerologia gratis para descubrir tu camino de vida, número do destino, compatibilidad y numerologia empresarial. Descubrí tus secretos numerológicos ahora!";
$page_keywords = "oráculo numerologico gratis, preguntas numerología gratis, respuestas numerológicas, guía numerológica entretenimiento, oráculo online gratuito, numerología gratis, preguntas místicas";
$current_page = "home";

include 'includes/header.php';
?>

<div class="container">
        <!-- Header Principal -->
        <header class="header">
            <h1>🔮 Numeragic</h1>
            <p>Calculadoras de numerología gratuitas para descubrir tu energía numerológica</p>
        </header>

        <!-- Grid Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (tu calculadora principal) -->
            <a href="/empresas" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon">🏢</span>
                <h3>Numerología Empresarial</h3>
                <p>Descubre la energía numerológica de tu empresa y encuentra el nombre perfecto para tu negocio</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Nombres Personales -->
            <a href="/nombres-personales" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon">✨</span>
                <h3>Nombres Personales</h3>
                <p>Calcula tu número de destino y descubre las características de tu personalidad según la numerología</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Número de Vida -->
            <a href="/numero-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon">🛤️</span>
                <h3>Número de Vida</h3>
                <p>Encuentra tu camino de vida y el propósito que viniste a cumplir en esta existencia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Compatibilidad -->
            <a href="/compatibilidad" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon">💕</span>
                <h3>Compatibilidad de Pareja</h3>
                <p>Analiza la compatibilidad numerológica entre dos personas y descubre su potencial amoroso</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Personalidad -->
            <a href="/numero-personalidad" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon">🎭</span>
                <h3>Número de Personalidad</h3>
                <p>Descubre cómo te perciben los demás y cuál es tu imagen exterior según la numerología</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Números de la Suerte -->
            <a href="/numeros-suerte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon">🍀</span>
                <h3>Números de la Suerte</h3>
                <p>Encuentra tus números personales de la suerte basados en tu fecha de nacimiento y nombre</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>
        </section>

        <!-- Sección del Oráculo (menos prominente) -->
        <section class="oracle-section" data-calculator="oraculo">
            <h2>🔮 Oráculo Numerológico</h2>
            <p>¿Tienes una pregunta específica? Consulta nuestro oráculo numerológico único</p>
            <a href="/oraculo-numerologia" class="oracle-btn">Ver Oráculo</a>
        </section>

        <!-- Sección del Blog -->
        <section class="blog-section">
            <h2>📚 Últimas notas sobre numerología</h2>
            
            <div class="blog-articles">
                <a href="/blog/analisis-numerologico-donald-trump-imperio-empresarial" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/analisis-numerologia-donald-trump.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Numerología empresarial</span>
                        <h3 class="blog-title">Análisis numerológico de Donald Trump: Los números detrás del imperio empresarial</h3>
                        <p class="blog-excerpt">Descubre los secretos numerológicos detrás del éxito empresarial de Donald Trump y cómo construyó un imperio multimillonario...</p>
                        <span class="blog-more">Leer más →</span>
                    </div>
                </a>

                <a href="/blog/que-es-numerologia-guia-completa" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/que-es-numerologia.avif');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Guías básicas</span>
                        <h3 class="blog-title">¿Qué es la numerología? Guía completa para principiantes</h3>
                        <p class="blog-excerpt">Descubre los fundamentos de la numerología, cómo funciona y por qué millones de personas confían en los números...</p>
                        <span class="blog-more">Leer más →</span>
                    </div>
                </a>

                <a href="/blog/como-elegir-nombre-empresa-numerologia" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/nombre-para-tu-empresa.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Numerología empresarial</span>
                        <h3 class="blog-title">Cómo elegir el nombre perfecto para tu empresa o emprendimiento con numerología</h3>
                        <p class="blog-excerpt">Aprende a utilizar la numerología para crear nombres de empresa que atraigan éxito, clientes y prosperidad...</p>
                        <span class="blog-more">Leer más →</span>
                    </div>
                </a>

                <a href="/blog/compatibilidad-numerologica-parejas-guia" class="blog-article">
                    <div class="blog-image" style="background-image: url('/images/blog/thumbnails/compatibilidad-pareja.jpg');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Relaciones y amor</span>
                        <h3 class="blog-title">Compatibilidad numerológica en parejas: guía completa</h3>
                        <p class="blog-excerpt">Descubre cómo la numerología puede revelar la compatibilidad entre dos personas y qué números funcionan mejor...</p>
                        <span class="blog-more">Leer más →</span>
                    </div>
                </a>
            </div>

            <div class="blog-footer">
                <a href="/blog">Ver todos los artículos</a>
            </div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>

</body>
</html>