<?php
$page_title = "🛤️ Calcula Tu Número de Vida GRATIS | Descubre Tu Camino de Vida";
$page_description = "Descubre tu número de vida basado en tu fecha de nacimiento. Conoce tu camino de vida, lecciones principales y propósito según la numerología.";
$page_keywords = "número de vida, camino de vida numerología, fecha de nacimiento numerología, lecciones de vida, propósito vida numerología";
$current_page = "numero-vida";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número de Vida ✨</h1>
    <p>Descubre tu camino de vida y las lecciones que viniste a aprender</p>
</header>
<div class="intro-section">
    <p>Tu fecha de nacimiento no es aleatoria. Según la numerología, el día que llegaste a este mundo marca tu camino de vida: el propósito central que viniste a cumplir, las lecciones que aprenderás y los talentos que desarrollarás. Figuras como Albert Einstein (número 8, dominio material y logros) o Mother Teresa (número 9, servicio humanitario) nacieron en fechas que reflejaban su misión de vida.</p>
    
    <p>Cada número del 1 al 9 representa un camino diferente con sus propias oportunidades y desafíos. Conocer tu número de vida no dicta tu destino, pero te muestra el terreno natural donde florecerás y te ayuda a entender por qué ciertas experiencias se repiten en tu vida. Usa nuestra calculadora gratuita para descubrir el mapa de tu existencia.</p>
</div>

<main class="card">
    <section class="input-section">
        <h2>Calcula tu Número de Vida</h2>
        <div class="input-group">
            <label for="birthDay">Día de nacimiento:</label>
            <input type="number" id="birthDay" min="1" max="31" placeholder="15">
        </div>
        <div class="input-group">
            <label for="birthMonth">Mes de nacimiento:</label>
            <select id="birthMonth">
                <option value="">Selecciona tu mes</option>
                <option value="1">Enero</option>
                <option value="2">Febrero</option>
                <option value="3">Marzo</option>
                <option value="4">Abril</option>
                <option value="5">Mayo</option>
                <option value="6">Junio</option>
                <option value="7">Julio</option>
                <option value="8">Agosto</option>
                <option value="9">Septiembre</option>
                <option value="10">Octubre</option>
                <option value="11">Noviembre</option>
                <option value="12">Diciembre</option>
            </select>
        </div>
        <div class="input-group">
            <label for="birthYear">Año de nacimiento:</label>
            <input type="number" id="birthYear" min="1900" max="2025" placeholder="1990">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Usa siempre la fecha real de nacimiento, incluso si hay discrepancias en documentos oficiales.
        </small>
        <button class="btn" onclick="calculateLifePath()" type="button" aria-label="Calcular número de vida">
            Calcular mi Número de Vida
        </button>
    </section>

    <section id="lifePathResult" class="result" aria-live="polite">
        <h2>Tu fecha: <span id="lifePathDate"></span></h2>
        <div class="number-display" id="lifePathNumber" role="img" aria-label="Número de vida"></div>
        <div class="meaning" id="lifePathMeaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Por qué el número de vida es el más importante en numerología?</h3>
    <p>Tu número de vida es considerado el número más significativo de tu carta numerológica porque se basa en algo que no puede cambiar: tu fecha de nacimiento. Mientras que tu nombre (y por lo tanto tu número de destino) puede variar si cambias tu nombre legalmente, la fecha en que llegaste a este mundo es fija y permanente.</p>
    
    <p>Piensa en el número de vida como el "marco" de tu existencia, mientras que el número de destino es la "pintura" que creas dentro de ese marco. Tu número de vida define el escenario general, las lecciones fundamentales y el tipo de experiencias que encontrarás repetidamente a lo largo de tu vida.</p>
    
    <p>No determina tu destino, pero sí señala el camino donde tu alma encontrará las mayores oportunidades de crecimiento y evolución. Es como el currículum que tu alma eligió antes de nacer.</p>
</aside>

<aside class="card info-section"  style="margin-bottom: 30px;">
    <h3>¿Qué revela tu número de vida en profundidad?</h3>

<h4>🛤️ Tu camino principal:</h4>
<p>No se trata de una profesión específica o un destino literal, sino del tipo de energía que caracterizará tu viaje. Por ejemplo, un número de vida 1 experimentará constantemente situaciones que requieren independencia y liderazgo, mientras que un 6 encontrará repetidamente oportunidades (y desafíos) relacionados con el cuidado y la responsabilidad hacia otros.</p>

<h4>📚 Lecciones recurrentes:</h4>
<p>Verás ciertos temas aparecer una y otra vez en tu vida. Si tu número es 4, por ejemplo, la vida te presentará constantemente situaciones donde necesitarás desarrollar disciplina, estructura y paciencia. No es castigo, es tu currículum de aprendizaje.</p>

<h4>🌱 Evolución por etapas de vida:</h4>
<p>Tu número de vida se manifiesta de manera diferente según tu edad:</p>
<ul>
    <li><strong>Infancia y juventud (0-30 años):</strong> A menudo luchas contra tu número, resistiendo sus lecciones</li>
    <li><strong>Madurez temprana (30-50 años):</strong> Comienzas a reconocer patrones y a trabajar con tu energía natural</li>
    <li><strong>Madurez plena (50+ años):</strong> Dominas las lecciones y tu número se convierte en tu mayor fortaleza</li>
</ul>

<p style="font-style: italic; color: #666; margin-top: 15px;">Es común sentir que tu número "no te describe" cuando eres joven. Esto es normal, porque estás en proceso de aprender esas lecciones.</p>
    
    <h4>Lo que revela tu número de vida:</h4>
    <ul>
        <li><strong>Camino principal:</strong> La dirección general que tomará tu vida</li>
        <li><strong>Lecciones importantes:</strong> Los aprendizajes clave que debes dominar</li>
        <li><strong>Desafíos recurrentes:</strong> Obstáculos que aparecerán para tu crecimiento</li>
        <li><strong>Oportunidades:</strong> Las mejores formas de alcanzar el éxito</li>
        <li><strong>Evolución espiritual:</strong> Cómo crecerás a nivel del alma</li>
    </ul>
    
    <h4>Otros números importantes:</h4>
    <p><strong>Número de Destino:</strong> Se basa en tu nombre completo y muestra tu propósito. <a href="nombres-personales" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Personalidad:</strong> Se basa en las consonantes de tu nombre. <a href="numero-personalidad" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
</aside>

<aside class="card info-section">
    <h3>¿Cómo vivir alineado con tu número de vida?</h3>
    
    <h4>🎯 Reconoce los patrones:</h4>
    <p>Si notas que ciertos temas o desafíos aparecen repetidamente en tu vida (por ejemplo, siempre terminas en posiciones de liderazgo aunque no las busques, o siempre te encuentras cuidando a otros), probablemente estás viendo tu número de vida en acción. En lugar de resistirte, pregúntate: "¿Qué se supone que debo aprender de esto?"</p>
    
    <h4>💡 Cuando sientes que estás "fuera de camino":</h4>
    <p>Muchas personas sienten insatisfacción profunda cuando viven en contra de su número de vida. Un número 5 atrapado en un trabajo rutinario sin variedad, o un número 8 en una posición sin poder de decisión, experimentarán frustración constante. Si sientes que algo está "mal" en tu vida, revisa si estás honrando la energía de tu número.</p>
    
    <h4>🌟 Ejemplos prácticos de alineación:</h4>
    <ul>
        <li><strong>Número 1:</strong> Busca proyectos donde puedas tomar iniciativa, no solo seguir órdenes</li>
        <li><strong>Número 2:</strong> Cultiva ambientes colaborativos, evita el aislamiento excesivo</li>
        <li><strong>Número 3:</strong> Encuentra espacios para tu creatividad, aunque tu trabajo principal sea técnico</li>
        <li><strong>Número 4:</strong> Estructura tu vida con rutinas, pero permite algo de flexibilidad</li>
        <li><strong>Número 5:</strong> Incorpora variedad y novedad regularmente, evita el estancamiento</li>
    </ul>
    
    <h4>⚠️ La forma correcta de usarlo:</h4>
    <ul>
        <li>✅ Úsalo para entender por qué ciertas experiencias se repiten</li>
        <li>✅ Permite que te guíe hacia ambientes donde puedas florecer</li>
        <li>✅ Reconoce tus desafíos como oportunidades de crecimiento</li>
        <li>❌ No lo uses como excusa para no intentar cosas nuevas</li>
        <li>❌ No asumas que estás limitado solo a las características de tu número</li>
        <li>❌ No ignores tu libre albedrío en nombre de "tu camino de vida"</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de vida muestra el camino, pero tú decides cómo caminarlo. Dos personas con el mismo número de vida pueden tener vidas completamente diferentes, porque cada una elige cómo responder a sus lecciones.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>