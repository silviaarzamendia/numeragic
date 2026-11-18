<?php
$page_title = "Guía de Tarot | Significados Completos de las Cartas Rider-Waite | Numeragic";
$page_description = "Descubre el significado de cada carta del Tarot Rider-Waite. Guía completa con interpretaciones, carta del día y búsqueda rápida. ¡Ideal para principiantes!";
$page_keywords = "tarot rider waite, significado cartas tarot, carta del dia, guia tarot principiantes, tarot gratis, arcanos mayores menores";
$current_page = "tarot";

include 'includes/header.php';

?>
<link rel="stylesheet" href="<?php echo base_url('/css/tarot.css?v=1.5'); ?>">
<div class="container">
    <!-- Header Principal -->
    <header class="header">
        <h1>🔮 Guía de Tarot Rider-Waite</h1>
        <p>Descubre el significado de cada carta del tarot más popular del mundo</p>
    </header>
    <!-- Calculadora Principal -->
    <main class="calculator-container" style="text-align: center;">
        <section class="card calculator-card">
            <h2>Busca tu Carta de Tarot</h2>
            
            <div class="input-group">
                <label for="cardSearch">Escribe el nombre de la carta o su número:</label>
                <div class="search-container">
                    <input 
                        type="text" 
                        id="cardSearch" 
                        placeholder="Ej: El Mago, 1, As de Copas, Rey..."
                        autocomplete="off"
                    >
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>

            <h2>ó elige tu carta del día</h2>
            <p>La lanzamos siempre en posición normal, <br>pero mostramos ambos significados: principal e invertido.</p>

            <div class="button-group">
                <button type="button" id="randomCard" class="btn-secondary tarot-btn">
                    🔮 Sorpréndeme
                </button>
                <button type="button" id="clearSearch" class="btn-outline" style="display: none;">
                    ✖️ Limpiar
                </button>
            </div>
        </section>

        <!-- Resultado -->
        <section class="card result-card" id="cardResult" style="display: none;">
            <div class="card-display">
                <div class="card-image-container">
                    <img id="cardImage" src="" alt="" class="tarot-card-img">
                </div>
                <div class="card-info">
                    <h3 id="cardName"></h3>
                    <p id="cardType" class="card-type"></p>
                    <div id="cardKeywords" class="card-keywords"></div>
                </div>
            </div>

            <div class="card-meanings">
                <div class="meaning-section">
                    <h4>💫 Significado Principal</h4>
                    <p id="uprightMeaning"></p>
                </div>
                
                <div class="meaning-section">
                    <h4>🔄 Significado Invertido</h4>
                    <p id="reversedMeaning"></p>
                </div>
            </div>
        </section>
    </main>

    <div class="intro-section">
        <p>El tarot llegó a España por las rutas comerciales mediterráneas en el siglo XV, y desde entonces ha tenido una presencia constante en la cultura esotérica hispanohablante. En México, Argentina y España existen tradiciones lectoras propias que mezclan el simbolismo del Rider-Waite con influencias locales: el curanderismo, la santería, el espiritismo kardecista. El resultado es una práctica del tarot que en el mundo hispanohablante rara vez es puramente intelectual — siempre hay una dimensión emocional y espiritual que la hace más viva.</p>
        
        <p>Las 78 cartas del Tarot Rider-Waite funcionan como un vocabulario visual para lo que es difícil de nombrar directamente: miedos, patrones que se repiten, decisiones que se evitan. No predicen el futuro — reflejan el presente con más honestidad de la que a veces uno se permite. Úsalo como herramienta de reflexión: formula una pregunta concreta, extrae una carta y observa qué parte de tu situación te devuelve el espejo. Usa nuestra guía completa para explorar cada carta del mazo.</p>
</div>

    <aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Qué es el Tarot y cómo funciona?</h3>
    <p>El Tarot es un sistema de 78 cartas ilustradas que se usa como herramienta de reflexión y autoconocimiento desde hace siglos. Aunque muchos lo asocian con "adivinar el futuro", su verdadero valor está en ayudarte a explorar tu situación actual desde diferentes perspectivas.</p>
    
    <p>Cada carta del Tarot representa arquetipos universales - patrones de experiencia humana que todos reconocemos: el inicio de un viaje (El Loco), el amor (Los Enamorados), los desafíos (La Torre). Cuando consultas el Tarot, las cartas actúan como un espejo que refleja aspectos de tu situación que quizás no habías considerado conscientemente.</p>
    
    <p>No se trata de magia o poderes sobrenaturales, sino de usar símbolos para activar tu intuición y pensamiento reflexivo. Es similar a cómo un buen libro o película puede hacerte ver tu vida de manera diferente - el Tarot simplemente usa imágenes en lugar de palabras.</p>
    
    <p style="font-weight: 500; color: #2E86AB; margin-top: 15px;">El Tarot no predice un futuro fijo e inevitable. En cambio, te muestra posibles caminos basados en tu situación actual, recordándote que siempre tienes el poder de elegir y cambiar tu dirección.</p>
</aside>

    <!-- Información Adicional -->
    <aside class="card info-section">
        <h3>🃏 Sobre el Tarot Rider-Waite</h3>
            <p>El Tarot Rider-Waite Smith es la baraja más popular y reconocida mundialmente. Creada en 1909 por Arthur Edward Waite con ilustraciones de Pamela Colman Smith, revolucionó el mundo del Tarot al ser la primera baraja en ilustrar escenas completas en todas las cartas de los Arcanos Menores, no solo en los Arcanos Mayores.</p>

            <p>Esta innovación hizo que el Tarot fuera mucho más accesible para principiantes, ya que cada carta cuenta una historia visual clara. Por ejemplo, en el Tres de Espadas, ves literalmente un corazón atravesado por tres espadas - la imagen comunica dolor emocional de manera inmediata, sin necesitar memorizar significados abstractos.</p>

            <p><strong>¿Por qué es tan popular?</strong> Su simbolismo es rico pero no abrumador, sus imágenes son memorables, y la mayoría de libros y recursos de Tarot modernos se basan en este sistema. Si aprendes Rider-Waite, podrás trabajar con el 80% de las barajas disponibles en el mercado.</p>
        
        <h4>🔮 ¿Cómo usar esta guía?</h4>
        <ul>
            <li><strong>Buscar carta específica:</strong> Escribe su nombre o número en el buscador</li>
            <li><strong>Carta del día:</strong> Usa el botón aleatorio para una lectura diaria</li>
            <li><strong>Explorar:</strong> Prueba escribir "rey", "copas" o números para filtrar</li>
        </ul>

        <h4>🎴 Estructura del Tarot:</h4>
        <div class="tarot-structure">
            <div class="tarot-section">
                <h5>🌟 Arcanos Mayores (22 cartas)</h5>
                <p>Representan lecciones espirituales importantes y eventos significativos en tu vida. Van del 0 (El Loco) al 21 (El Mundo).</p>
            </div>
            
            <div class="tarot-section">
                <h5>🃏 Arcanos Menores (56 cartas)</h5>
                <p>Representan situaciones cotidianas y están divididos en 4 palos:</p>
                <ul>
                    <li><strong>🏆 Copas:</strong> Emociones, amor, relaciones</li>
                    <li><strong>⚔️ Espadas:</strong> Mente, comunicación, conflictos</li>
                    <li><strong>🔥 Bastos:</strong> Acción, trabajo, energía</li>
                    <li><strong>💰 Oros:</strong> Dinero, recursos materiales, carrera</li>
                </ul>
            </div>
        </div>

        <h4>📚 Otras calculadoras numerológicas:</h4>
        <p><strong>Número de Destino:</strong> Tu propósito de vida según tu nombre. <a href="nombres-personales" class="link">→ Calcular aquí</a></p>
        <p><strong>Número de Vida:</strong> Tu camino según tu fecha de nacimiento. <a href="numero-vida" class="link">→ Calcular aquí</a></p>
        <p><strong>Compatibilidad:</strong> Analiza la armonía entre dos personas. <a href="compatibilidad" class="link">→ Calcular aquí</a></p>
    </aside>

    <aside class="card info-section">
    <h3>¿Cómo usar el Tarot de forma responsable y ética?</h3>
    
    <h4>✅ Úsalo PARA:</h4>
    <ul>
        <li><strong>Hacerte preguntas que evitás:</strong> Una carta puede nombrar algo que sabés pero no querés ver todavía</li>
        <li><strong>Explorar escenarios:</strong> No como predicción de lo que va a pasar, sino como mapa de lo que podría pasar si seguís en la misma dirección</li>
        <li><strong>Procesar emociones difusas:</strong> Cuando algo te pesa pero no podés ponerle nombre, el Tarot puede darte el lenguaje</li>
        <li><strong>Pausar y reflexionar:</strong> En momentos de decisión, antes de actuar por impulso</li>
        <li><strong>Escritura y creatividad:</strong> Usar las cartas como punto de partida para explorar narrativas propias</li>
    </ul>

    <h4>❌ NO lo uses PARA:</h4>
    <ul>
        <li><strong>Decisiones de salud:</strong> Para eso hay médicos — el Tarot no diagnostica ni trata</li>
        <li><strong>Sustituir análisis legal o financiero:</strong> Una carta no reemplaza un contador ni un abogado</li>
        <li><strong>Delegar tu responsabilidad:</strong> "Las cartas dijeron que..." no es argumento para una decisión que vos tomaste</li>
        <li><strong>Consultar en bucle sobre lo mismo:</strong> Eso es ansiedad disfrazada de espiritualidad — el Tarot no cambia porque lo preguntes diez veces</li>
        <li><strong>Influir en decisiones ajenas:</strong> Usar el Tarot para convencer a alguien de algo es manipulación, no guía</li>
    </ul>

    <h4>🔮 El enfoque saludable:</h4>
    <p>Trata al Tarot como un espejo que te devuelve preguntas, no como un oráculo que te da respuestas. Las cartas muestran posibilidades, no certezas. Tu libre albedrío, acciones y decisiones siempre son más poderosos que cualquier carta.</p>

    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: el mejor uso del Tarot es cuando te ayuda a pensar más honestamente sobre tu vida, no cuando evitás pensar delegándoselo. Úsalo como una pregunta abierta, no como una respuesta cerrada.</p>
</aside>

<!-- FAQ Tarot -->
<section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
    <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 30px; font-weight: 600; text-align: center;">Preguntas frecuentes sobre el tarot</h2>

    <div style="max-width: 800px; margin: 0 auto;">

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Qué carta del tarot me representa?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                En numerología y tarot existe el concepto de "carta natal" o carta del alma: se calcula sumando los dígitos de tu fecha de nacimiento y reduciéndolos hasta obtener un número del 1 al 22, que corresponde a un Arcano Mayor. Por ejemplo, si naciste el 15/08/1985: 1+5+0+8+1+9+8+5 = 37 → 3+7 = 10 → La Rueda de la Fortuna. Esta carta describe arquetipos y energías que forman parte de tu camino. No es un destino fijo —es una lente para entenderte mejor.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Hace falta tener un "don" especial para leer el tarot?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                No. El tarot no requiere habilidades psíquicas ni un don especial —requiere práctica, atención y disposición para la reflexión. Las 78 cartas tienen significados documentados, estudiados y accesibles para cualquiera. Lo que sí desarrollás con el tiempo es la capacidad de conectar los símbolos con tu situación personal: eso no es magia, es el mismo proceso que ocurre cuando un poema o una película "te habla" de manera inesperada.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Qué significa que una carta salga invertida?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Una carta invertida aparece girada 180° respecto a su posición normal. Su interpretación varía según la escuela: algunos lectores la ven como la energía de la carta bloqueada o en proceso interno, otros como una versión atenuada del significado original, y otros directamente invierten el mensaje. No hay una regla universal. En esta guía mostramos ambos significados —principal e invertido— para que puedas elegir la lectura que resuene más con tu situación.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Con qué frecuencia conviene consultar el tarot sobre lo mismo?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Una vez es suficiente para una misma pregunta en el mismo período. Consultar repetidamente la misma pregunta en el mismo día no genera más claridad —amplifica la ansiedad. El tarot funciona mejor cuando le das tiempo a la reflexión: consultar, anotar lo que sentiste, y dejarlo reposar. Si sentís la necesidad de releer constantemente la misma situación, esa urgencia es la información más importante —no la carta que salga.
            </div>
        </details>

        <details style="margin-bottom: 0; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿En qué se diferencia el tarot de las cartas de oráculo?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                El tarot es un sistema cerrado y estandarizado: siempre 78 cartas, con una estructura específica (22 Arcanos Mayores + 56 Menores divididos en 4 palos). Las cartas de oráculo, en cambio, son colecciones libres: pueden tener cualquier cantidad de cartas, cualquier temática y cualquier sistema de significados definido por su autor. El tarot tiene siglos de interpretación acumulada; el oráculo es más intuitivo y personal. Ninguno es mejor —son herramientas distintas para momentos distintos.
            </div>
        </details>

    </div>
</section>

<!-- FAQ Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "¿Qué carta del tarot me representa?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "En numerología y tarot existe el concepto de carta natal o carta del alma: se calcula sumando los dígitos de tu fecha de nacimiento y reduciéndolos hasta obtener un número del 1 al 22, que corresponde a un Arcano Mayor. Por ejemplo, si naciste el 15/08/1985: 1+5+0+8+1+9+8+5 = 37, luego 3+7 = 10, La Rueda de la Fortuna. Esta carta describe arquetipos y energías que forman parte de tu camino. No es un destino fijo —es una lente para entenderte mejor."
      }
    },
    {
      "@type": "Question",
      "name": "¿Hace falta tener un don especial para leer el tarot?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. El tarot no requiere habilidades psíquicas ni un don especial —requiere práctica, atención y disposición para la reflexión. Las 78 cartas tienen significados documentados, estudiados y accesibles para cualquiera. Lo que sí desarrollás con el tiempo es la capacidad de conectar los símbolos con tu situación personal: eso no es magia, es el mismo proceso que ocurre cuando un poema o una película te habla de manera inesperada."
      }
    },
    {
      "@type": "Question",
      "name": "¿Qué significa que una carta salga invertida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Una carta invertida aparece girada 180° respecto a su posición normal. Su interpretación varía según la escuela: algunos lectores la ven como la energía de la carta bloqueada o en proceso interno, otros como una versión atenuada del significado original, y otros directamente invierten el mensaje. No hay una regla universal. Lo importante es elegir la lectura que resuene más con tu situación."
      }
    },
    {
      "@type": "Question",
      "name": "¿Con qué frecuencia conviene consultar el tarot sobre lo mismo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Una vez es suficiente para una misma pregunta en el mismo período. Consultar repetidamente la misma pregunta en el mismo día no genera más claridad —amplifica la ansiedad. El tarot funciona mejor cuando le das tiempo a la reflexión: consultar, anotar lo que sentiste, y dejarlo reposar. Si sentís la necesidad de releer constantemente la misma situación, esa urgencia es la información más importante —no la carta que salga."
      }
    },
    {
      "@type": "Question",
      "name": "¿En qué se diferencia el tarot de las cartas de oráculo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "El tarot es un sistema cerrado y estandarizado: siempre 78 cartas, con 22 Arcanos Mayores y 56 Menores divididos en 4 palos. Las cartas de oráculo son colecciones libres: pueden tener cualquier cantidad de cartas y cualquier sistema de significados definido por su autor. El tarot tiene siglos de interpretación acumulada; el oráculo es más intuitivo y personal. Ninguno es mejor —son herramientas distintas para momentos distintos."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última actualización: marzo 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/tarot.js"></script>