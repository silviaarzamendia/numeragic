<?php
$page_title = "Número de Personalidad | Calculadora de Imagen Exterior Numerológica";
$page_description = "Descubre tu número de personalidad basado en las consonantes de tu nombre. Conoce cómo te perciben otros y tu imagen exterior según la numerología.";
$page_keywords = "número de personalidad, imagen exterior numerología, consonantes nombre, percepción otros numerología, personalidad exterior";
$current_page = "numero-personalidad";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número de Personalidad ✨</h1>
    <p>Descubre cómo te perciben otros y tu imagen exterior</p>
</header>
<div class="intro-section">
    <p>Tu número de personalidad revela la máscara social que muestras al mundo: cómo te perciben los demás en primeras impresiones, qué energía proyectas en entornos profesionales y sociales, y cuál es tu "marca personal" natural. Figuras públicas como Elon Musk (número 1, líder audaz) o Michelle Obama (número 6, servicio y responsabilidad) proyectan una imagen que coincide perfectamente con su número de personalidad.</p>
    
    <p>Cada número del 1 al 9 representa una imagen exterior diferente que puede o no coincidir con tu ser interior. Conocer tu número de personalidad te ayuda a entender la diferencia entre cómo te ves a ti mismo y cómo te ve el mundo, permitiéndote usar conscientemente esta "primera impresión" a tu favor en situaciones sociales y profesionales. Usa nuestra calculadora gratuita para descubrir tu imagen exterior.</p>
</div>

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
    <ul >
        <li>Úsalo para entender las primeras impresiones que causas</li>
        <li>Reconoce que es una herramienta, no una prisión - puedes modificar cómo te presentas</li>
        <li>Aprovéchalo en contextos profesionales donde la primera impresión importa</li>
        <li>No finjas ser alguien que no eres solo porque "tu número dice..."</li>
        <li>No uses tu número de personalidad como excusa para no mostrar vulnerabilidad</li>
        <li>No asumas que solo eres tu máscara exterior - tu esencia es más profunda</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de personalidad es la puerta de entrada a quien eres, no la casa completa. Es válido tener una "versión pública" de ti mismo, siempre que no olvides quién eres cuando cierras esa puerta.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>