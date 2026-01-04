<?php
$page_title = "Blog de Numerología | Guías, Consejos y Análisis Numerológicos";
$page_description = "Calculadoras de numerologia gratis para descubrir tu camino de vida, número do destino, compatibilidad y numerologia empresarial. Descubrí tus secretos numerológicos ahora!";
$page_keywords = "oráculo numerologico gratis, preguntas numerología gratis, respuestas numerológicas, guía numerológica entretenimiento, oráculo online gratuito, numerología gratis, preguntas místicas";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once 'blog-system/config/database.php';
require_once 'blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('es', 6);

include 'includes/header.php';
?>

<div class="container">
        <!-- Header Principal -->
        <header class="header">
            <img src="/images/logo-numeragic-blanco.svg" alt="Numeragic" class="logo-home" >
            <p>Calculadoras de numerología gratuitas para descubrir tu energía numerológica</p>
        </header>


        

        <!-- Grid Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (tu calculadora principal) -->
            <a href="/empresas" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <h3><img src="/images/empresas.svg" style="max-width: 30px;"> Numerología Empresarial</h3>
                <p>Descubre la energía numerológica de tu empresa y encuentra el nombre perfecto para tu negocio. Por ejemplo, si tu empresa se llama 'Luna Digital', calcularemos su vibración numerológica y te diremos si está alineada con tu misión.</p>
                <p> Ideal para emprendedores que buscan un nombre que resuene con su propósito.</p>
                <span class="calculator-badge">Ver calculadora de Empresas</span>
            </a>

            <!-- Nombres Personales -->
            <a href="/nombres-personales" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="/images/nombres.svg" style="max-width: 30px;"> Nombres Personales</h3>
                <p>Calcula tu número de destino y descubre las características de tu personalidad según la numerología. Por ejemplo, si te llamas 'María González', revelaremos qué talentos naturales tienes y cómo te perciben los demás.</p>
                <p>Conoce la energía de tu nombre y entiende mejor quién eres realmente.
</p>
                <span class="calculator-badge">Ver calculadora de Nombres</span>
            </a>

            <!-- Número de Vida -->
            <a href="/numero-vida" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="/images/camino.svg" style="max-width: 30px;"> Número<br> de Vida</h3>
                <p>Encuentra tu camino de vida y el propósito que viniste a cumplir en esta existencia. Si naciste el 15/08/1990, descubrirás cuál es tu misión principal y qué desafíos enfrentarás en tu desarrollo personal.</p>
                <p>Tu fecha de nacimiento revela el mapa de tu vida y tu destino.</p>
                <span class="calculator-badge">Ver calculadora de Vida</span>
            </a>

            <!-- Compatibilidad -->
            <a href="/compatibilidad" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="/images/compatibilidad.svg" style="max-width: 30px;"> Compatibilidad de Pareja</h3>
                <p>Analiza la compatibilidad numerológica entre dos personas y descubre su potencial amoroso. Por ejemplo, compara 'Juan Pérez' y 'Ana López' para ver si sus energías se complementan o si necesitan trabajar ciertos aspectos.</p>
                <p>Ideal para entender mejor tu relación y fortalecer vínculos afectivos.</p>
                <span class="calculator-badge">Ver calculadora de Compatibilidad</span>
            </a>

            <!-- Personalidad -->
            <a href="/numero-personalidad" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="/images/personalidad.svg" style="max-width: 30px;"> Número de Personalidad</h3>
                <p>Descubre cómo te perciben los demás y cuál es tu imagen exterior según la numerología. Tu número de personalidad revela la primera impresión que causas y cómo te ven en el ámbito social y profesional.</p>
                <p>Conoce la máscara que muestras al mundo y aprende a usarla conscientemente.</p>
                <span class="calculator-badge">Ver calculadora de Personalidad</span>
            </a>

            <!-- Números de la Suerte -->
            <a href="/numeros-suerte" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
               <h3><img src="/images/suerte.svg" style="max-width: 30px;"> Números de la Suerte</h3>
                <p>Encuentra tus números personales de la suerte basados en tu fecha de nacimiento y nombre. Estos números tienen una vibración especial contigo y pueden ayudarte en decisiones importantes, sorteos o simplemente como guía energética.</p>
                <p>Descubre qué números llevan tu firma vibratoria y úsalos a tu favor.</p>
                <span class="calculator-badge">Ver calculadora de la Suerte</span>
            </a>
        </section>


        <!-- Bloque Educativo sobre Numerología -->
<section class="intro-section" style="border-radius: 20px;padding: 40px;margin-bottom: 40px;text-align: center;border: 1px solid rgba(255,255,255,0.3); background: none; box-shadow: none;">
    
    <h2 style="color: #f7c50e;font-size: 2em;margin-bottom: 25px;font-weight: 600;">¿Alguna vez sentiste que ciertos nombres o fechas "resuenan" contigo de manera especial?</h2>
    
    <div style="text-align: center;max-width: 700px;margin: 0 auto;color: white;line-height: 1.8;font-size: 1.1em;letter-spacing: .5px;">
        
        <p style="margin-bottom: 20px;font-size: 1.15em;font-weight: 500; color: #ffffff">
           Eso no es casualidad.  <strong style="color: #ffffff;">La numerología te ayuda a validar lo que tu intuición ya sabe.</strong>
        </p>
        
        <p style="margin-bottom: 20px;">
            No se trata de predecir el futuro, sino de entender la energía que te rodea para tomar decisiones más alineadas con quien realmente eres.
        </p>
        
        <p style="margin-bottom: 25px;">
            Cada número del 1 al 9 tiene una vibración única. Cuando aplicamos esta sabiduría a tu <u>nombre</u>, <u>fecha de nacimiento</u> o al <u>nombre de tu empresa</u>, <span style="background: rgba(255,255,255,.2);border-radius: 3px;display: inline-block;padding: 0 14px;">revelamos información valiosa sobre tu camino y propósito.</span>
        </p>
        
        <p style="font-weight: 400; font-size: 1.05em; padding: 20px; background: rgba(247, 197, 14, 0.1); border-radius: 15px; border: 1px solid rgba(247, 197, 14, 0.3);">
            Todo lo que necesitas es <strong style="color: #f7c50e;">tu nombre completo o fecha de nacimiento</strong>. Los cálculos son <strong style="color: #f7c50e;">instantáneos, gratuitos y completamente privados</strong>. 
        </p>
    </div>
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