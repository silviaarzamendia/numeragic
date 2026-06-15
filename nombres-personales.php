<?php
$page_title = "Numerología de Nombres Personales | Descubre tu Número de Destino | Numeragic";
$page_description = "Calcula la numerología de tu nombre completo y descubre tu número de destino. Análisis gratuito de personalidad y características según la numerología.";
$page_keywords = "numerología nombres personales, número destino, numerología personalidad, calculadora nombres, significado nombres numerología, análisis numerológico personal";
$current_page = "nombres-personales";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerología de<br>Nombres Personales ✨</h1>
    <p>Descubre tu número de destino y las características de tu personalidad</p>
</header>
<main class="card">
    <section class="input-section">
        <h2>Calcula la Numerología de tu Nombre</h2>
        <div class="input-group">
            <label for="firstName">Nombre(s):</label>
            <input type="text" id="firstName" placeholder="Ej: Juan Carlos" maxlength="30">
        </div>
        <div class="input-group">
            <label for="lastName">Apellido(s):</label>
            <input type="text" id="lastName" placeholder="Ej: García López" maxlength="30">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Usa tu nombre completo tal como aparece en tu documento de identidad
        </small>
        <button class="btn" onclick="calculatePersonalNumerology()" type="button" aria-label="Calcular numerología del nombre personal">
            Calcular mi Numerología
        </button>
    </section>

    <section id="personalResult" class="result" aria-live="polite">
        <h2>Resultado para: <span id="personalResultName"></span></h2>
        <div class="number-display" id="personalNumerologyNumber" role="img" aria-label="Número de destino"></div>
        <div class="meaning" id="personalMeaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<div class="intro-section">
    <p>Pablo Neruda —cuyo nombre real era Ricardo Eliécer Neftalí Reyes Basoalto— eligió su seudónimo artístico intuitivamente, y ese nombre vibra en el 11: el número maestro del inspirador, del poeta que toca almas. Gabriela Mistral, otra voz monumental de las letras latinoamericanas, lleva en su nombre una energía de 7: profundidad, búsqueda interior y sabiduría que trasciende lo aparente. En la literatura hispanoamericana, los nombres —reales o elegidos— parecen resonar siempre con el legado que dejan.</p>
    
    <p>Tu número de destino no decide quién eres, pero describe la energía con la que navegas el mundo con mayor naturalidad. Si tu número indica comunicación y expresión (3), probablemente las palabras son tu herramienta más poderosa. Si indica análisis y profundidad (7), es posible que hayas pasado años buscando respuestas que otros ni siquiera se preguntan. Usa nuestra calculadora gratuita para descubrir qué dice la numerología sobre el potencial que lleva tu nombre.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Por qué es importante conocer tu número de destino?</h3>
    <p>Tu número de destino es como un mapa personal que revela tus talentos innatos y el camino donde tu energía fluye naturalmente. No te dice qué hacer con tu vida, pero sí te ayuda a entender por qué ciertas actividades te resultan más fáciles o satisfactorias que otras.</p>
    
    <p>Conocer tu número de destino te permite tomar decisiones más alineadas con quien realmente eres. Por ejemplo, si tu número indica energía creativa y comunicativa, forzarte a trabajar en un ambiente puramente técnico y aislado puede generar frustración. No significa que no puedas hacerlo, sino que reconocer tu naturaleza te ayuda a buscar el equilibrio correcto.</p>
    
    <p>Es una herramienta de autoconocimiento que valida lo que probablemente ya intuías sobre ti mismo, dándote el lenguaje para entenderlo y comunicarlo mejor.</p>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Cómo se calcula el número de destino?</h3>
<p>El número de destino se calcula sumando los valores numerológicos de todas las letras de tu nombre completo de nacimiento (tal como aparece en tu acta de nacimiento) y reduciendo el resultado a un solo dígito, excepto los números maestros 11, 22 y 33.</p>

<h4>Ejemplo paso a paso:</h4>
<p>Supongamos que tu nombre completo es <strong>"MARIA GONZALEZ"</strong></p>

<p><strong>MARIA:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>M = 4, A = 1, R = 9, I = 9, A = 1</li>
    <li>4 + 1 + 9 + 9 + 1 = 24 → 2 + 4 = 6</li>
</ul>

<p><strong>GONZALEZ:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>G = 7, O = 6, N = 5, Z = 8, A = 1, L = 3, E = 5, Z = 8</li>
    <li>7 + 6 + 5 + 8 + 1 + 3 + 5 + 8 = 43 → 4 + 3 = 7</li>
</ul>

<p><strong>Resultado final:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0;">
    <li>MARIA (6) + GONZALEZ (7) = 13 → 1 + 3 = <strong style="color: #2E86AB; font-size: 1.2em;">4</strong></li>
</ul>

<p>En este ejemplo, el número de destino sería <strong>4</strong>, que representa estabilidad, construcción y organización.</p>

<p style="font-style: italic; color: #666; margin-top: 15px;"><strong>Nota importante:</strong> Siempre usa tu nombre completo legal, tal como aparece en documentos oficiales. Los apodos o nombres artísticos tienen su propia energía, pero tu número de destino se calcula con tu nombre de nacimiento.</p>
    
    <h4>Lo que revela tu número de destino:</h4>
    <ul>
        <li><strong>Propósito de vida:</strong> La misión principal que viniste a cumplir en esta vida</li>
        <li><strong>Talentos naturales:</strong> Las habilidades innatas que posees desde el nacimiento</li>
        <li><strong>Características de personalidad:</strong> Rasgos dominantes en tu forma de ser</li>
        <li><strong>Carrera ideal:</strong> Profesiones que se alinean con tu energía natural</li>
        <li><strong>Fortalezas y desafíos:</strong> Aspectos a potenciar y áreas de crecimiento</li>
        <li><strong>Compatibilidad:</strong> Cómo te relacionas con otros números</li>
    </ul>
    
    <h4>Diferencia con otros números numerológicos:</h4>
    <p><strong>Número de Destino:</strong> Se basa en tu nombre completo y muestra tu propósito de vida.</p>
    <p><strong>Número de Vida:</strong> Se basa en tu fecha de nacimiento y revela tu camino de vida. <a href="numero-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Personalidad:</strong> Se basa solo en las consonantes de tu nombre. <a href="numero-personalidad" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
</aside>

<aside class="card info-section">
    <h3>¿Cómo usar tu número de destino en la vida práctica?</h3>
    
    <h4>🎓 Para orientación vocacional:</h4>
    <p>Si estás eligiendo carrera o considerando un cambio profesional, tu número de destino te da pistas sobre ambientes y actividades donde tu energía natural fluye mejor. Un número 3 probablemente se sienta más realizado en áreas creativas o comunicativas, mientras que un número 8 puede destacar en finanzas o gestión empresarial.</p>
    
    <h4>💭 Para autoconocimiento y desarrollo personal:</h4>
    <p>Entender tu número te ayuda a ser más compasivo contigo mismo. Si tu número indica sensibilidad y creatividad (como el 2 o el 6), reconocer esto te permite dejar de juzgarte por no ser "más duro" o "más competitivo", y en cambio honrar tus fortalezas naturales de empatía y colaboración.</p>
    
    <h4>❤️ Para mejorar relaciones:</h4>
    <p>Conocer tu número y el de las personas cercanas te ayuda a entender diferencias de personalidad. No para justificar comportamientos, sino para comunicarte mejor. Si tu número es 1 (independiente) y tu pareja es 6 (orientado a familia), entender estas energías ayuda a navegar conflictos con más comprensión.</p>
    
    <h4>💡 La forma correcta de usarlo:</h4>
    <ul>
        <li>✅ Úsalo para poner palabras a talentos que ya notabas pero no sabías cómo nombrar</li>
        <li>✅ Aplícalo para entender por qué ciertas carreras o roles se sienten naturales y otros se sienten forzados</li>
        <li>✅ Compártelo con personas cercanas como punto de partida para conversaciones más honestas sobre cómo sos</li>
        <li>❌ No lo uses para autolimitarte: el número describe una tendencia, no un techo</li>
        <li>❌ No lo uses como argumento para evitar desarrollar habilidades que no son "tu número"</li>
        <li>❌ No evalúes a otras personas por su número antes de conocerlas — describe potencial, no comportamiento garantizado</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de destino describe tendencias naturales, no limitaciones. Puedes desarrollar cualquier habilidad con esfuerzo y práctica, pero conocer tu energía natural te ayuda a trabajar a favor de ella, no en contra.</p>
</aside>

<!-- FAQ Nombres Personales -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Preguntas frecuentes sobre el número de destino</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Qué diferencia hay entre el número de destino y el número de vida?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Son los dos números más importantes de la carta numerológica y se confunden con frecuencia. El <strong>número de vida</strong> se calcula con la fecha de nacimiento y representa el camino, las lecciones y el tipo de experiencias que encontrarás repetidamente. El <strong>número de destino</strong> se calcula con el nombre completo de nacimiento y revela el propósito que viniste a expresar — los talentos y la misión que portás en tu identidad. Dicho de otro modo: el número de vida es el terreno que recorrés; el número de destino es lo que traés para recorrerlo.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Debo ingresar mi nombre con o sin tildes y caracteres especiales?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">En el sistema pitagórico tradicional — el que usa esta calculadora — se trabaja con el alfabeto latino básico sin tildes. Las letras con tilde (á, é, í, ó, ú) se tratan como su equivalente sin tilde, y la ñ como n. El acento no altera el valor numerológico de la letra. Lo que sí importa es incluir el nombre completo tal como aparece en el acta de nacimiento, con todos los nombres y apellidos.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Qué pasa si cambié mi nombre legalmente o uso un nombre artístico?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Tu número de destino de nacimiento sigue siendo el número base de tu identidad profunda — no cambia aunque hayas cambiado tu nombre legalmente. Lo interesante es calcular también el número del nombre que usás actualmente: ese número refleja la energía que proyectás en el presente y puede diferir del original. Muchos artistas o personas que cambian su nombre lo hacen intuitivamente buscando una vibración más afín a quiénes están deviniendo. Podés calcular ambos y compararlos.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿El número de destino describe cómo soy ahora o cómo podría llegar a ser?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Más lo segundo que lo primero. El número de destino describe un potencial y un propósito — no un estado fijo. Es frecuente que de joven no te reconozcas en tu número, especialmente si sus cualidades dominantes implican madurez o desarrollo consciente. Con el tiempo, a medida que trabajás sobre vos mismo, el número se vuelve más reconocible. Pensalo como una semilla: estaba desde el principio, pero necesita condiciones y tiempo para desplegarse.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Puedo calcular el número de destino de otra persona sin que lo sepa?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Técnicamente sí — solo necesitás el nombre completo. Pero la numerología es más útil como herramienta de autoconocimiento propio que como análisis de otros. Calcular el número de alguien para "entenderlo" sin que esa persona lo sepa puede llevar a proyecciones o interpretaciones sesgadas. Si querés usarla para mejorar una relación, lo más enriquecedor suele ser hacerlo juntos y conversar sobre qué resuena y qué no.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "¿Qué diferencia hay entre el número de destino y el número de vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "El número de vida se calcula con la fecha de nacimiento y representa el camino y las lecciones recurrentes. El número de destino se calcula con el nombre completo y revela el propósito y los talentos que portás en tu identidad. El número de vida es el terreno que recorrés; el número de destino es lo que traés para recorrerlo."
      }
    },
    {
      "@type": "Question",
      "name": "¿Debo ingresar mi nombre con o sin tildes y caracteres especiales?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "En el sistema pitagórico tradicional las tildes no alteran el valor numerológico: á, é, í, ó, ú se tratan como a, e, i, o, u, y la ñ como n. Lo que sí importa es incluir el nombre completo tal como aparece en el acta de nacimiento, con todos los nombres y apellidos."
      }
    },
    {
      "@type": "Question",
      "name": "¿Qué pasa si cambié mi nombre legalmente o uso un nombre artístico?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Tu número de destino de nacimiento sigue siendo el número base de tu identidad profunda. El nombre que usás actualmente refleja la energía que proyectás en el presente. Podés calcular ambos y compararlos: muchas personas cambian su nombre intuitivamente buscando una vibración más afín a quiénes están deviniendo."
      }
    },
    {
      "@type": "Question",
      "name": "¿El número de destino describe cómo soy ahora o cómo podría llegar a ser?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Más lo segundo. El número de destino describe un potencial y un propósito, no un estado fijo. Es frecuente no reconocerse en él de joven. Con el tiempo, a medida que trabajás sobre vos mismo, el número se vuelve más reconocible — como una semilla que necesita condiciones y tiempo para desplegarse."
      }
    },
    {
      "@type": "Question",
      "name": "¿Puedo calcular el número de destino de otra persona sin que lo sepa?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Técnicamente sí, pero la numerología es más útil como herramienta de autoconocimiento propio. Calcular el número de alguien sin que lo sepa puede llevar a proyecciones sesgadas. Si querés usarla para mejorar una relación, lo más enriquecedor es hacerlo juntos y conversar sobre qué resuena y qué no."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última actualización: marzo 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>