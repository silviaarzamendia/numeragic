<?php
$page_title = "Número de Personalidad | Conoce tu Imagen Exterior Numerológica | Numeragic";
$page_description = "Descubre tu número de personalidad basado en las consonantes de tu nombre. Conoce cómo te perciben otros y tu imagen exterior según la numerología.";
$page_keywords = "número de personalidad, imagen exterior numerología, consonantes nombre, percepción otros numerología, personalidad exterior";
$current_page = "numero-personalidad";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número de Personalidad ✨</h1>
    <p>Descubre cómo te perciben otros y tu imagen exterior</p>
</header>
<main class="card">
    <section class="input-section">
        <h2>Calcula tu Número de Personalidad</h2>
        <div class="input-group">
            <label for="personalityFirstName">Nombre(s):</label>
            <input type="text" id="personalityFirstName" placeholder="Ej: Juan Carlos" maxlength="30">
        </div>
        <div class="input-group">
            <label for="personalityLastName">Apellido(s):</label>
            <input type="text" id="personalityLastName" placeholder="Ej: García López" maxlength="30">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Solo se usarán las consonantes de tu nombre para este cálculo
        </small>
        <button class="btn" onclick="calculatePersonalityNumber()" type="button" aria-label="Calcular número de personalidad">
            Calcular mi Personalidad Exterior
        </button>
    </section>

    <section id="personalityResult" class="result" aria-live="polite">
        <h2>Resultado para: <span id="personalityResultName"></span></h2>
        <div class="number-display" id="personalityNumberDisplay" role="img" aria-label="Número de personalidad"></div>
        <div class="meaning" id="personalityMeaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<div class="intro-section">
    <p>Penélope Cruz proyecta magnetismo intenso y profundidad emocional —exactamente lo que las consonantes de su nombre describen en numerología. Rafael Nadal, cuyas consonantes suman 8, proyecta lo que el mundo ve: determinación, poder y una voluntad que no reconoce límites. En el mundo hispanohablante, los grandes referentes públicos son a menudo los mejores ejemplos de personas que viven alineadas con la imagen que su nombre proyecta antes de que digan una sola palabra.</p>
    
    <p>La diferencia entre el número de personalidad y el número de destino es la diferencia entre cómo entras a una habitación y quién eres cuando te quedas. Tu número de personalidad es lo que la gente percibe en los primeros minutos —antes de que se hayan formado una opinión real. Conocerlo te ayuda a entender por qué la gente te ve de una manera determinada aunque tú te sientas muy diferente por dentro. Usa nuestra calculadora gratuita para descubrir tu imagen exterior.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Por qué es importante conocer tu número de personalidad?</h3>
    <p>Tu número de personalidad es la "primera impresión" que das a los demás, la máscara social que usas (consciente o inconscientemente) cuando interactúas con el mundo. Es la diferencia entre quién eres en tu interior y cómo te ven los demás antes de conocerte profundamente.</p>
    
    <p>Conocer este número es especialmente útil en contextos profesionales y sociales. Si tu número de personalidad proyecta confianza y liderazgo (como el 1 o el 8), pero tu número de destino es más introspectivo (como el 7), entender esta diferencia te ayuda a navegar situaciones sociales sin sentir que estás "fingiendo" - simplemente estás usando tu máscara natural.</p>
    
    <p>También te ayuda a entender por qué las primeras impresiones que causas pueden ser diferentes de cómo te sientes internamente. No es hipocresía, es la forma natural en que tu energía se presenta al mundo exterior.</p>
</aside>
<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Qué es el Número de Personalidad?</h3>
    <p>El número de personalidad revela la imagen que proyectas al mundo exterior. Se calcula usando únicamente las consonantes de tu nombre completo y representa cómo te perciben otros antes de conocerte profundamente.</p>
    
    <h4>¿Cómo se calcula?</h4>
    <p>Se toman únicamente las consonantes (B, C, D, F, G, H, J, K, L, M, N, P, Q, R, S, T, V, W, X, Y, Z) de tu nombre completo, se les asigna su valor numerológico y se suman hasta obtener un dígito (excepto números maestros).</p>
    <p><strong>Ejemplo:</strong> Para "Juan García":</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Consonantes: J-N G-R-C</li>
        <li>Valores: J=1, N=5, G=7, R=9, C=3</li>
        <li>Suma: 1+5+7+9+3 = 25 → 2+5 = 7</li>
    </ul>
    
    <h4>Lo que revela tu número de personalidad:</h4>
    <ul>
        <li><strong>Primera impresión:</strong> Cómo te ven otros al conocerte</li>
        <li><strong>Imagen exterior:</strong> La personalidad que muestras al mundo</li>
        <li><strong>Máscara social:</strong> El "personaje" que usas en sociedad</li>
        <li><strong>Fortalezas aparentes:</strong> Cualidades que otros notan primero</li>
        <li><strong>Estilo personal:</strong> Tu forma natural de presentarte</li>
        <li><strong>Magnetismo:</strong> Qué atrae a otros hacia ti</li>
    </ul>
    
    <h4>La trinidad numerológica completa:</h4>
    <p><strong>Número de Destino:</strong> Tu propósito de vida (nombre completo). <a href="nombres-personales" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Vida:</strong> Tu camino de vida (fecha de nacimiento). <a href="numero-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Personalidad:</strong> Tu imagen exterior (consonantes del nombre).</p>
    
    <h4>Diferencia clave:</h4>
    <p>Mientras que el Número de Destino muestra quién eres en tu interior y tu propósito, el Número de Personalidad revela la máscara que usas y cómo otros te perciben superficialmente.</p>
</aside>

<aside class="card info-section" style="margin-top: 30px; margin-bottom: 30px; background: #f8f9ff; ">
    <h3>¿Qué pasa cuando tu número de personalidad es diferente de tu número de destino?</h3>
    
    <p>Es completamente normal (y común) que tu número de personalidad sea diferente de tu número de destino. De hecho, esta diferencia puede ser muy reveladora:</p>
    
    <h4>Cuando son similares o iguales:</h4>
    <p>Tu interior y exterior están alineados. Lo que ves es lo que hay. Estas personas suelen sentirse auténticas y cómodas en situaciones sociales porque no sienten que están "actuando".</p>
    
    <h4>Cuando son muy diferentes:</h4>
    <p>Puede haber una brecha entre cómo te sientes internamente y cómo te perciben. Por ejemplo, si tu número de destino es 2 (sensible, colaborativo) pero tu personalidad es 8 (poderoso, autoritario), la gente puede verte como más duro o fuerte de lo que realmente eres. Esto puede generar malentendidos hasta que las personas te conozcan mejor.</p>
    
    <h4>¿Es esto un problema?</h4>
    <p style="margin-bottom: 0;">No necesariamente. Tu número de personalidad puede ser una "armadura" útil que te protege mientras desarrollas confianza con otros. El desafío es cuando sientes que estás "actuando" constantemente y nunca muestras tu verdadero yo. La clave es la consciencia: saber que tienes una máscara te permite elegir cuándo usarla y cuándo quitarla.</p>
</aside>

<aside class="card info-section">
    <h3>¿Cómo usar conscientemente tu número de personalidad?</h3>
    
    <h4>💼 Para entrevistas de trabajo y networking:</h4>
    <p>Tu número de personalidad es tu "vendedor automático". Si proyectas liderazgo (1, 8) o creatividad (3, 5), úsalo a tu favor en entrevistas. Si tu número es más discreto (2, 4, 7), reconoce que tal vez necesites esforzarte conscientemente para proyectar confianza en estos contextos, aunque no sea tu estado natural.</p>
    
    <h4>❤️ Para relaciones personales:</h4>
    <p>Entender tu número de personalidad ayuda a tus seres queridos a comprender por qué actúas diferente en público versus en privado. Si proyectas independencia (número 1) pero necesitas profunda conexión emocional (número de destino 2), explicar esto a tu pareja puede prevenir malentendidos.</p>
    
    <h4>🪞 Para autoconocimiento:</h4>
    <p>Pregúntate: ¿Me siento cómodo con la imagen que proyecto? ¿O siento que estoy "actuando" todo el tiempo? Si es lo segundo, tal vez estás forzando una personalidad que no te pertenece, o necesitas trabajar en integrar mejor tu interior con tu exterior.</p>
    
    <h4>💡 La forma correcta de usarlo:</h4>
    <ul>
        <li>✅ Úsalo para entender qué imagen proyectás antes de que la gente te conozca bien</li>
        <li>✅ Aplícalo cuando prepares una entrevista, presentación o cualquier contexto donde la primera impresión pesa</li>
        <li>✅ Úsalo para detectar si la imagen que proyectás coincide con cómo querés que te perciban — y ajustar si no</li>
        <li>❌ No finjas ser alguien que no sos porque "tu número proyecta X" — la autenticidad siempre supera a la imagen calculada</li>
        <li>❌ No confundas la capa exterior con tu identidad completa — la personalidad es la puerta, no la casa</li>
        <li>❌ No uses tu número para evitar mostrar vulnerabilidad donde sí es apropiado mostrarla</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de personalidad es la puerta de entrada a quien eres, no la casa completa. Es válido tener una "versión pública" de ti mismo, siempre que no olvides quién eres cuando cierras esa puerta.</p>
</aside>

<!-- FAQ Número de Personalidad -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Preguntas frecuentes sobre el número de personalidad</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Por qué se usan solo las consonantes para calcular este número?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">En la tradición pitagórica, las vocales y las consonantes representan planos diferentes de la identidad. Las <strong>vocales</strong> — sonidos abiertos y fluidos — expresan el mundo interior, las emociones y el alma. Las <strong>consonantes</strong> — sonidos más estructurados — representan lo que se proyecta hacia afuera, lo que otros perciben antes de profundizar en vos. El número de personalidad es literalmente la "capa consonántica" de tu nombre: la parte de tu identidad que el mundo recibe primero.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿El número de personalidad cambia si uso mi apodo en lugar de mi nombre completo?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sí, y esa diferencia puede ser reveladora. Tu nombre de nacimiento da el número de personalidad "base" — la imagen que portás desde el origen. Si usás habitualmente un apodo o una versión abreviada ("Santi" en vez de "Santiago"), ese nombre también genera su propio número, que refleja la imagen que proyectás en tu entorno cotidiano. No hay un número "correcto": el de nacimiento habla de la identidad profunda; el del nombre de uso habitual habla de la imagen presente.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Es posible que mi número de personalidad me genere malentendidos con otras personas?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sí, y es uno de los usos más prácticos de este número. Si tu número de personalidad proyecta una energía que no coincide con cómo te sentís internamente, podés generar lecturas equivocadas: que te vean más frío de lo que sos, más seguro de lo que te sentís, o más distante de lo que querés ser. Conocer ese desajuste te permite anticiparlo — trabajando en integrar mejor ambas capas, o simplemente explicándolo a quienes importan: "sé que parezco X, pero en realidad soy Y".</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿El número de personalidad influye en mi presencia en redes sociales?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sí, en cierta medida. Tu número de personalidad describe la imagen que proyectás naturalmente — y eso incluye cómo escribís, qué tipo de contenido te resulta auténtico publicar, y qué tono tomás espontáneamente online. Un número 3 (expresivo, comunicativo) tiende a generar presencia digital sin esfuerzo; un número 4 (metódico, reservado) puede sentir que "mostrarse" online requiere un esfuerzo mayor. Conocer tu número puede ayudarte a entender por qué ciertas plataformas o formatos te salen más naturalmente que otros.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Qué significa tener un número de personalidad 11 o 22?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Los números maestros en el número de personalidad son poco frecuentes y añaden una capa de intensidad a la imagen que proyectás. Un <strong>11</strong> de personalidad proyecta una presencia magnética, casi intuitiva — otros suelen sentir algo especial en vos sin poder explicarlo. Un <strong>22</strong> proyecta solidez y capacidad constructiva: la sensación de que "esta persona puede hacer cosas grandes". El desafío es que la expectativa que generás en otros puede ser difícil de sostener cuando aún estás en proceso de desarrollar esas cualidades.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "¿Por qué se usan solo las consonantes para calcular este número?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "En la tradición pitagórica, las vocales expresan el mundo interior y el alma, mientras que las consonantes representan lo que se proyecta hacia afuera. El número de personalidad es la capa consonántica del nombre: la parte de tu identidad que el mundo recibe primero."
      }
    },
    {
      "@type": "Question",
      "name": "¿El número de personalidad cambia si uso mi apodo en lugar de mi nombre completo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sí. El nombre de nacimiento da el número de personalidad base. Un apodo o nombre de uso habitual genera su propio número, que refleja la imagen que proyectás en tu entorno cotidiano. El de nacimiento habla de la identidad profunda; el del nombre habitual habla de la imagen presente."
      }
    },
    {
      "@type": "Question",
      "name": "¿Es posible que mi número de personalidad me genere malentendidos con otras personas?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sí. Si tu número de personalidad proyecta una energía que no coincide con cómo te sentís internamente, podés generar lecturas equivocadas: que te vean más frío, más seguro o más distante de lo que realmente sos. Conocer ese desajuste te permite anticiparlo y trabajar en integrarlo."
      }
    },
    {
      "@type": "Question",
      "name": "¿El número de personalidad influye en mi presencia en redes sociales?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sí. El número de personalidad describe la imagen que proyectás naturalmente, incluyendo el tono y estilo que tomás online. Un número 3 tiende a generar presencia digital sin esfuerzo; un número 4 puede sentir que mostrarse online requiere mayor esfuerzo consciente."
      }
    },
    {
      "@type": "Question",
      "name": "¿Qué significa tener un número de personalidad 11 o 22?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Los números maestros en la personalidad son poco frecuentes e intensifican la imagen proyectada. El 11 genera una presencia magnética e intuitiva. El 22 proyecta solidez y capacidad constructiva. El desafío es que la expectativa que generás en otros puede ser difícil de sostener mientras aún desarrollás esas cualidades."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última actualización: marzo 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>