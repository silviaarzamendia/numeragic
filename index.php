<?php
$page_title = "Blog de Numerología | Guías, Consejos y Análisis Numerológicos";
$page_description = "Calculadoras de numerologia gratis para descubrir tu camino de vida, número do destino, compatibilidad y numerologia empresarial. Descubrí tus secretos numerológicos ahora!";
$page_keywords = "oráculo numerologico gratis, preguntas numerología gratis, respuestas numerológicas, guía numerológica entretenimiento, oráculo online gratuito, numerología gratis, preguntas místicas";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once 'blog-system/config/database.php';
require_once 'blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('es', 2);

include 'includes/header.php';
?>

<div class="container">
        <!-- Header Principal -->
        <header class="header">
            <img src="/images/logo-numeragic-blanco.svg" alt="Numeragic" class="logo-home" >
            <p>Calculadoras de numerología gratuitas para descubrir tu energía numerológica</p>
        </header>


        <!-- Bloque Educativo sobre Numerología -->
        <section class="intro-section" style="background: white; border-radius: 20px; padding: 40px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); text-align: center;">
            
            
            <h2 style="color: #2E86AB; font-size: 1.8em; margin-bottom: 20px; font-weight: 600;">✨¿Qué es la Numerología y Cómo Puede Ayudarte?✨</h2>
            
            <div style="text-align: left; max-width: 700px; margin: 0 auto; color: #4a5568; line-height: 1.7;">
                <p style="margin-bottom: 15px;">
                    La numerología es una herramienta ancestral que te ayuda a descubrir la energía que los números tienen en tu vida. Cada número del 1 al 9 tiene una vibración única, y cuando aplicamos esta sabiduría a tu nombre, fecha de nacimiento o incluso al nombre de tu empresa, podemos revelar información valiosa sobre tu camino y propósito.
                </p>
                
                <p style="margin-bottom: 15px;">
                    <strong style="color: #2E86AB;">¿Alguna vez sentiste que ciertos nombres o fechas "resuenan" contigo de manera especial? </strong><br>Eso no es casualidad. La numerología te ayuda a validar lo que tu intuición ya sabe. No se trata de predecir el futuro, sino de entender mejor la energía que te rodea para tomar decisiones más alineadas con quien realmente eres.
                </p>
                
                <h3 style="color: #2E86AB; font-size: 1.3em; margin: 25px 0 15px 0; font-weight: 600;">¿Para qué sirve la numerología?</h3>
                
                <p style="margin-bottom: 10px;">Nuestras calculadoras gratuitas te permiten explorar diferentes aspectos de tu vida:</p>
                
                <ul style="list-style: none; padding-left: 0; margin-bottom: 20px;">
                    <li style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">✨ Descubrir tu número de personalidad y entender tus talentos naturales</li>
                    <li style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">🏢 Encontrar el nombre perfecto para tu empresa que vibre con su verdadera misión</li>
                    <li style="padding: 8px 0; border-bottom: 1px solid #f1f5f9;">💕 Analizar la compatibilidad energética entre personas</li>
                    <li style="padding: 8px 0;">🔮 Identificar tu camino de vida y propósito personal</li>
                </ul>
                
                <p style="text-align: center; font-weight: 500;  font-size: 1.05em;">
                    Todo lo que necesitas es <strong style="color: #2E86AB;">tu nombre completo o fecha de nacimiento</strong>. Los cálculos son <strong style="color: #2E86AB;">instantáneos, gratuitos y completamente privados</strong>. Comienza explorando cualquiera de nuestras calculadoras y descubre qué tienen los números para revelarte.
                </p>
            </div>
        </section>

        <!-- Grid Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (tu calculadora principal) -->
            <a href="/empresas" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <span class="calculator-icon"><img src="/images/empresas.svg" style="max-width: 80px;"></span>
                <h3>Numerología Empresarial</h3>
                <p>Descubre la energía numerológica de tu empresa y encuentra el nombre perfecto para tu negocio</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Nombres Personales -->
            <a href="/nombres-personales" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <span class="calculator-icon"><img src="/images/nombres.svg" style="max-width: 80px;"></span>
                <h3>Nombres Personales</h3>
                <p>Calcula tu número de destino y descubre las características de tu personalidad según la numerología</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Número de Vida -->
            <a href="/numero-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <span class="calculator-icon"><img src="/images/camino.svg" style="max-width: 80px;"></span>
                <h3>Número de Vida</h3>
                <p>Encuentra tu camino de vida y el propósito que viniste a cumplir en esta existencia</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Compatibilidad -->
            <a href="/compatibilidad" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <span class="calculator-icon"><img src="/images/compatibilidad.svg" style="max-width: 80px;"></span>
                <h3>Compatibilidad de Pareja</h3>
                <p>Analiza la compatibilidad numerológica entre dos personas y descubre su potencial amoroso</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Personalidad -->
            <a href="/numero-personalidad" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <span class="calculator-icon"><img src="/images/personalidad.svg" style="max-width: 80px;"></span>
                <h3>Número de Personalidad</h3>
                <p>Descubre cómo te perciben los demás y cuál es tu imagen exterior según la numerología</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>

            <!-- Números de la Suerte -->
            <a href="/numeros-suerte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <span class="calculator-icon"><img src="/images/suerte.svg" style="max-width: 80px;"></span>
                <h3>Números de la Suerte</h3>
                <p>Encuentra tus números personales de la suerte basados en tu fecha de nacimiento y nombre</p>
                <span class="calculator-badge">Ver calculadora</span>
            </a>
        </section>

        <!-- Sección del Tarot -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="/images/tarot.svg" style="max-width: 80px;">    
            <h2>Guía de Tarot Rider-Waite</h2>
            <p>¿Quieres aprender tarot o consultar una carta específica? Descubre el significado de las 78 cartas del tarot más popular del mundo</p>
            <a href="/tarot" class="oracle-btn">Ver Tarot</a>
        </section>

        <!-- Sección del Blog -->
        <section class="blog-section">
            <h2><img src="/images/blog.svg" style="max-width: 40px;"> Últimas notas sobre numerología</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="/blog/<?php echo $post['slug']; ?>" class="blog-article">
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
                                <span class="blog-more">Leer más →</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback si no hay posts -->
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Próximamente publicaremos contenido sobre numerología.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="blog-footer">
                <a href="/blog">Ver todos los artículos</a>
            </div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>

</body>
</html>