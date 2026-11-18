<?php
$page_title = "Calculadora de Numerología Gratis | Nombres, Empresas, Vida y Pareja | Numeragic";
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
            <img src="<?php echo image_url('logo-numeragic-blanco.svg'); ?>" alt="Numeragic" class="logo-home" >
            <p>Calculadoras de numerología gratuitas para descubrir tu energía numerológica</p>
        </header>


        

        <!-- Grid Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (tu calculadora principal) -->
            <a href="<?php echo base_url('/empresas'); ?>" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <h3><img src="<?php echo image_url('empresas.svg'); ?>" style="max-width: 30px;"> Numerología Empresarial</h3>
                <p>Descubre la energía numerológica de tu empresa y encuentra el nombre perfecto para tu negocio. Por ejemplo, si tu empresa se llama 'Luna Digital', calcularemos su vibración numerológica y te diremos si está alineada con tu misión.</p>
                <p> Ideal para emprendedores que buscan un nombre que resuene con su propósito.</p>
                <span class="calculator-badge">Ver calculadora de Empresas</span>
            </a>

            <!-- Nombres Personales -->
            <a href="<?php echo base_url('/nombres-personales'); ?>" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="<?php echo image_url('nombres.svg'); ?>" style="max-width: 30px;"> Nombres Personales</h3>
                <p>Calcula tu número de destino y descubre las características de tu personalidad según la numerología. Por ejemplo, si te llamas 'María González', revelaremos qué talentos naturales tienes y cómo te perciben los demás.</p>
                <p>Conoce la energía de tu nombre y entiende mejor quién eres realmente.
</p>
                <span class="calculator-badge">Ver calculadora de Nombres</span>
            </a>

            <!-- Número de Vida -->
            <a href="<?php echo base_url('/numero-vida'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="<?php echo image_url('camino.svg'); ?>" style="max-width: 30px;"> Número<br> de Vida</h3>
                <p>Encuentra tu camino de vida y el propósito que viniste a cumplir en esta existencia. Si naciste el 15/08/1990, descubrirás cuál es tu misión principal y qué desafíos enfrentarás en tu desarrollo personal.</p>
                <p>Tu fecha de nacimiento revela el mapa de tu vida y tu destino.</p>
                <span class="calculator-badge">Ver calculadora de Vida</span>
            </a>

            <!-- Compatibilidad -->
            <a href="<?php echo base_url('/compatibilidad'); ?>" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="<?php echo image_url('compatibilidad.svg'); ?>" style="max-width: 30px;"> Compatibilidad de Pareja</h3>
                <p>Analiza la compatibilidad numerológica entre dos personas y descubre su potencial amoroso. Por ejemplo, compara 'Juan Pérez' y 'Ana López' para ver si sus energías se complementan o si necesitan trabajar ciertos aspectos.</p>
                <p>Ideal para entender mejor tu relación y fortalecer vínculos afectivos.</p>
                <span class="calculator-badge">Ver calculadora de Compatibilidad</span>
            </a>

            <!-- Personalidad -->
            <a href="<?php echo base_url('/numero-personalidad'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="<?php echo image_url('personalidad.svg'); ?>" style="max-width: 30px;"> Número de Personalidad</h3>
                <p>Descubre cómo te perciben los demás y cuál es tu imagen exterior según la numerología. Tu número de personalidad revela la primera impresión que causas y cómo te ven en el ámbito social y profesional.</p>
                <p>Conoce la máscara que muestras al mundo y aprende a usarla conscientemente.</p>
                <span class="calculator-badge">Ver calculadora de Personalidad</span>
            </a>

            <!-- Números de la Suerte -->
            <a href="<?php echo base_url('/numeros-suerte'); ?>" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
               <h3><img src="<?php echo image_url('suerte.svg'); ?>" style="max-width: 30px;"> Números de la Suerte</h3>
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
            Cada número del 1 al 9 tiene una vibración única. Cuando aplicamos esta sabiduría a tu <b>nombre</b>, <b>fecha de nacimiento</b> o al <b>nombre de tu empresa</b>, revelamos <b>información valiosa</b> sobre tu camino y propósito.
        </p>
        
        <p style="font-weight: 400; font-size: 1.05em; padding: 20px; background: rgba(247, 197, 14, 0.1); border-radius: 15px; border: 1px solid rgba(247, 197, 14, 0.3);">
            Todo lo que necesitas es <strong style="color: #f7c50e;">tu nombre completo o fecha de nacimiento</strong>. Los cálculos son <strong style="color: #f7c50e;">instantáneos, gratuitos y completamente privados</strong>. 
        </p>
    </div>
</section>

        <!-- Sección ¿Qué es la numerología? -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 25px; font-weight: 600;">¿Qué es la numerología y para qué sirve?</h2>

            <div style="color: #2d3748; line-height: 1.8; font-size: 1.05em; letter-spacing: .3px;">

                <p style="margin-bottom: 18px;">
                    La numerología es el estudio de la relación entre los números y los patrones de la vida humana. Su origen se remonta a la antigua Grecia: el filósofo Pitágoras —sí, el mismo del teorema— desarrolló la idea de que el universo tiene una base matemática y que los números son más que símbolos abstractos. Son <strong style="color: #2E86AB;">frecuencias, patrones, energías</strong> que se repiten en la naturaleza y en nuestra existencia.
                </p>

                <p style="margin-bottom: 18px;">
                    En la práctica, la numerología funciona como un <strong>espejo</strong>. Cuando calculamos el número derivado de tu nombre completo o tu fecha de nacimiento, no estamos "adivinando" nada: estamos traduciendo información que ya existe en tu historia a un lenguaje que puede ayudarte a verla con más claridad.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">¿Cómo funciona el cálculo?</h3>

                <p style="margin-bottom: 18px;">
                    Cada letra del alfabeto tiene un valor numérico del 1 al 9. Tu nombre completo, convertido en números y reducido, produce tu <strong style="color: #2E86AB;">número de destino</strong>: la energía central con la que llegaste al mundo. Tu fecha de nacimiento, sumada de la misma manera, revela tu <strong style="color: #2E86AB;">número de vida</strong>: el camino que viniste a recorrer. Estos números describen tendencias, fortalezas naturales y desafíos que —si mirás tu historia con honestidad— ya reconocés en vos mismo.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">¿Para qué la usan las personas hoy?</h3>

                <ul style="margin-bottom: 18px; padding-left: 0; list-style: none;">
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>elegir el nombre</strong> de una empresa con una vibración alineada a su misión</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>entender dinámicas</strong> en sus relaciones desde una perspectiva nueva</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>tomar decisiones</strong> con más confianza cuando la lógica no alcanza</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>reconocer patrones</strong> propios y dejar de juzgarlos como defectos</li>
                </ul>

                <p style="margin-bottom: 18px;">
                    La numerología no te dice qué va a pasar. Te muestra qué energía estás aportando a lo que ya está pasando. No reemplaza tu criterio: lo complementa.
                </p>

                <p style="padding: 20px; background: rgba(46,134,171,0.1); border-radius: 15px; border: 1px solid rgba(46,134,171,0.3); font-size: 1.05em; margin-bottom: 0;">
                    En Numeragic presentamos la numerología como lo que es: un <strong>sistema simbólico milenario</strong> que puede revelar patrones que tu intuición ya percibía, pero que aún no sabía cómo nombrar. <strong style="color: #2E86AB;">Sin predicciones. Sin determinismos. Solo claridad.</strong>
                </p>
            </div>
        </section>

        <!-- FAQ de Numerología -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 30px; font-weight: 600; text-align: center;">Preguntas frecuentes sobre numerología</h2>

            <div style="max-width: 800px; margin: 0 auto;">

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿Qué es la numerología y cómo funciona?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        La numerología es un sistema de conocimiento que estudia la relación entre los números y los patrones de la vida de una persona. Funciona asignando valores numéricos (del 1 al 9) a las letras de tu nombre y a los dígitos de tu fecha de nacimiento. Al reducir esas sumas obtenés un número que describe tu energía vital, tu propósito y tus tendencias naturales. No predice eventos: revela energías con las que ya estás trabajando.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿Cómo se calcula el número de vida?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Sumás todos los dígitos de tu fecha de nacimiento y los reducís hasta llegar a un solo dígito. Por ejemplo, si naciste el 15/08/1990: 1+5+0+8+1+9+9+0 = 33 → 3+3 = 6. Tu número de vida sería el 6. Excepción importante: si en un paso intermedio obtenés 11, 22 o 33, no los reducís más: son números maestros. Podés calcularlo automáticamente en nuestra <a href="<?php echo base_url('/numero-vida'); ?>" style="color: #2E86AB;">calculadora de número de vida</a>.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿La numerología tiene base científica?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        No en el sentido académico convencional. La numerología es un sistema simbólico y filosófico, no una ciencia empírica. Su valor está en la utilidad práctica: muchas personas encuentran en ella un marco coherente para entender sus patrones, fortalezas y desafíos, de manera similar a otras herramientas de autoconocimiento como el MBTI o el eneagrama. En Numeragic la usamos exactamente así: como guía, no como verdad absoluta.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿Qué son los números maestros 11, 22 y 33?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Son números que no se reducen porque poseen una vibración especialmente intensa. El <strong style="color: #2E86AB;">11</strong> representa la intuición elevada y la sensibilidad espiritual. El <strong style="color: #2E86AB;">22</strong>, el "Maestro Constructor", encarna la capacidad de materializar grandes visiones en el plano concreto. El <strong style="color: #2E86AB;">33</strong> es el número del maestro espiritual, asociado a la enseñanza y la compasión universal. Aparecen cuando los pasos intermedios de tu cálculo suman exactamente 11, 22 o 33.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿En qué se diferencia la numerología de la astrología?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        La astrología analiza la posición de los planetas al momento de tu nacimiento. La numerología trabaja exclusivamente con números derivados de tu nombre y fecha de nacimiento, sin referencia a posiciones celestiales. Son sistemas complementarios que comparten el mismo objetivo —el autoconocimiento— con lenguajes distintos. Muchas personas las usan en paralelo: la astrología describe el <em>contexto energético externo</em>, la numerología describe la <em>energía personal interna</em>.
                    </div>
                </details>

                <details style="margin-bottom: 0; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        ¿Puedo cambiar mi destino si no me gusta mi número?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        La numerología no determina tu destino: lo describe como tendencia. No existe un número "malo": cada uno tiene desafíos y fortalezas. Lo que revela la numerología son las energías con las que trabajás, no una condena. La premisa central es que cuando entendés tu patrón energético, podés trabajar <em>con</em> él en lugar de contra él. Los números son el mapa, pero siempre sos vos quien decide cómo caminar el territorio.
                    </div>
                </details>

            </div>
        </section>

        <!-- Sección del Tarot -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="<?php echo image_url('tarot.svg'); ?>" style="max-width: 80px;">    
            <h2>Guía de Tarot Rider-Waite</h2>
            <p>¿Quieres aprender tarot o consultar una carta específica? Descubre el significado de las 78 cartas del tarot más popular del mundo</p>
            <a href="<?php echo base_url('/tarot'); ?>" class="oracle-btn">Ver Tarot</a>
        </section>

        <!-- Sección del Blog -->
        <section class="blog-section">
            <h2><img src="<?php echo image_url('blog.svg'); ?>" style="max-width: 40px;"> Últimas notas sobre numerología</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="<?php echo base_url('/blog/<?php echo $post['slug']; ?>'); ?>" class="blog-article">
                            <div class="blog-image" style="background-image: url('<?php 
                                if ($post['image_list']) {
                                    echo '/images/blog/' . $post['image_list'];
                                } else {
                                    echo '/images/blog/default-thumbnail.jpg';
                                }
                            ?>');"></div>
                            <div class="blog-content">
                                <?php if ($post['category_name'] ?? null): ?>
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
                <a href="<?php echo base_url('/blog'); ?>">Ver todos los artículos</a>
            </div>
        </section>
    </div>

<!-- FAQ Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "¿Qué es la numerología y cómo funciona?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "La numerología es un sistema de conocimiento que estudia la relación entre los números y los patrones de la vida de una persona. Funciona asignando valores numéricos (del 1 al 9) a las letras de tu nombre y a los dígitos de tu fecha de nacimiento. Al reducir esas sumas obtenés un número que describe tu energía vital, tu propósito y tus tendencias naturales. No predice eventos: revela energías con las que ya estás trabajando."
      }
    },
    {
      "@type": "Question",
      "name": "¿Cómo se calcula el número de vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sumás todos los dígitos de tu fecha de nacimiento y los reducís hasta llegar a un solo dígito. Por ejemplo, si naciste el 15/08/1990: 1+5+0+8+1+9+9+0 = 33, luego 3+3 = 6. Tu número de vida sería el 6. Excepción: si en un paso intermedio obtenés 11, 22 o 33, no los reducís más, son números maestros."
      }
    },
    {
      "@type": "Question",
      "name": "¿La numerología tiene base científica?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No en el sentido académico convencional. La numerología es un sistema simbólico y filosófico, no una ciencia empírica. Su valor está en la utilidad práctica: muchas personas encuentran en ella un marco coherente para entender sus patrones, fortalezas y desafíos, de manera similar a herramientas de autoconocimiento como el MBTI o el eneagrama."
      }
    },
    {
      "@type": "Question",
      "name": "¿Qué son los números maestros 11, 22 y 33?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Son números que no se reducen porque poseen una vibración especialmente intensa. El 11 representa la intuición elevada y la sensibilidad espiritual. El 22, el Maestro Constructor, encarna la capacidad de materializar grandes visiones. El 33 es el número del maestro espiritual, asociado a la enseñanza y la compasión universal."
      }
    },
    {
      "@type": "Question",
      "name": "¿En qué se diferencia la numerología de la astrología?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "La astrología analiza la posición de los planetas al momento del nacimiento. La numerología trabaja con números derivados del nombre y la fecha de nacimiento, sin referencia a posiciones celestiales. Son sistemas complementarios: la astrología describe el contexto energético externo, la numerología describe la energía personal interna."
      }
    },
    {
      "@type": "Question",
      "name": "¿Puedo cambiar mi destino si no me gusta mi número?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "La numerología no determina tu destino: lo describe como tendencia. No existe un número malo, cada uno tiene desafíos y fortalezas. Cuando entendés tu patrón energético, podés trabajar con él en lugar de contra él. Los números son el mapa, pero siempre sos vos quien decide cómo caminar el territorio."
      }
    }
  ]
}
</script>

<?php include 'includes/footer.php'; ?>

</body>
</html>