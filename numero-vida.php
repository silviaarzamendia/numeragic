<?php
$page_title = "Número de Vida | Calcula tu Camino de Vida Numerológico Gratis | Numeragic";
$page_description = "Descubre tu número de vida basado en tu fecha de nacimiento. Conoce tu camino de vida, lecciones principales y propósito según la numerología.";
$page_keywords = "número de vida, camino de vida numerología, fecha de nacimiento numerología, lecciones de vida, propósito vida numerología";
$current_page = "numero-vida";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número de Vida ✨</h1>
    <p>Descubre tu camino de vida y las lecciones que viniste a aprender</p>
</header>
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

<div class="intro-section">
    <p>Gabriel García Márquez nació el 6 de marzo de 1927: número de vida 1, el pionero que abre caminos donde no los había. No es casual que haya creado un género literario propio y se convirtiera en la voz de toda una generación latinoamericana. Frida Kahlo, nacida el 6 de julio de 1907, tiene número de vida 3: expresión, arte y la capacidad de convertir el dolor en lenguaje universal. Los grandes referentes del mundo hispanohablante muestran una y otra vez una coherencia notable entre su fecha de nacimiento y su misión.</p>
    
    <p>El número de vida no es determinismo: es un mapa del terreno donde tus talentos florecen con menos esfuerzo. Un número 2 puede llegar a ser líder, pero probablemente construirá ese liderazgo desde el consenso, no desde el mando unilateral. Conocer ese terreno no limita —orienta. Usa nuestra calculadora gratuita para descubrir el número que marca tu camino desde el día en que naciste.</p>
</div>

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
        <li>✅ Úsalo cuando notes que ciertos temas o conflictos aparecen una y otra vez sin que los busques</li>
        <li>✅ Consúltalo en momentos de transición: cambio de etapa, decisiones de largo plazo, cuando algo no encaja</li>
        <li>✅ Úsalo para entender los ciclos de tu vida, no para predecir lo que va a pasar</li>
        <li>❌ No lo uses para justificar inacción: "es que mi número es así" no es una razón, es una evasión</li>
        <li>❌ No lo consultes como si fuera un horóscopo diario — su valor es en la visión larga, no en el día a día</li>
        <li>❌ No asumas que conocer tu número te exime de trabajar tus sombras — las describe, no las resuelve</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de vida muestra el camino, pero tú decides cómo caminarlo. Dos personas con el mismo número de vida pueden tener vidas completamente diferentes, porque cada una elige cómo responder a sus lecciones.</p>
</aside>

<!-- FAQ Número de Vida -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Preguntas frecuentes sobre el número de vida</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Mi número de vida cambia si hay un error en mi partida de nacimiento?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sí y no. Si la fecha registrada en el documento oficial difiere de la fecha real en que naciste, la numerología trabaja siempre con la <strong>fecha biológica real</strong> — el momento en que llegaste al mundo. El número de vida no es un dato legal: es un dato de origen. Por eso la calculadora indica que uses la fecha real incluso si hay discrepancias en documentos oficiales.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Pueden dos personas con el mismo número de vida tener caracteres completamente distintos?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Absolutamente. El número de vida describe el terreno y las lecciones del camino, no la personalidad en sentido estricto. Dos personas con número 3 comparten una tendencia hacia la expresión y la creatividad — pero una puede canalizarlo hacia la escritura, otra hacia los negocios, y otra hacia el humor. Además, otros números de la carta numerológica (Destino, Personalidad) modulan cómo se expresa el número de vida en cada persona.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Qué son los números maestros 11, 22 y 33 y por qué no se reducen?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Los números maestros contienen una doble vibración que se considera cualitativamente distinta a su reducción. El <strong>11</strong> lleva la frecuencia del 2 pero amplificada hacia la intuición y la visión; el <strong>22</strong> lleva la del 4 pero orientada a la construcción de algo de impacto real; el <strong>33</strong> lleva la del 6 pero expresada como servicio y maestría compasiva. Se mantienen sin reducir porque su potencial es específico — aunque también implican desafíos más intensos que los números simples.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿El número de vida explica por qué me cuesta tanto cierto tipo de situaciones?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">En parte, sí. Cada número trae no solo oportunidades sino también su "sombra": los desafíos que ese camino inevitablemente presenta. Un número 1 a menudo enfrenta situaciones que ponen a prueba su ego y su miedo al fracaso; un número 2 tiende a luchar con la dificultad de poner límites. Reconocer la sombra del propio número no la elimina, pero sí le quita la sensación de que algo está "mal" en vos — y la convierte en una lección que podés trabajar conscientemente.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">¿Con qué frecuencia debería "consultar" mi número de vida?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">No hace falta consultarlo frecuentemente — no es una predicción diaria ni un horóscopo. Su mayor utilidad está en los momentos de revisión: cuando sentís que una etapa se cierra, cuando tomás decisiones de largo plazo, o cuando un patrón se repite y no entendés por qué. El número de vida es más una brújula de fondo que un mapa de ruta detallado. Una vez que internalizás su energía, ya no necesitás "consultarlo": simplemente sabés reconocer cuándo estás actuando desde él y cuándo te estás alejando.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "¿Mi número de vida cambia si hay un error en mi partida de nacimiento?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "La numerología trabaja siempre con la fecha biológica real — el momento en que llegaste al mundo. El número de vida no es un dato legal: es un dato de origen. Usá la fecha real incluso si hay discrepancias en documentos oficiales."
      }
    },
    {
      "@type": "Question",
      "name": "¿Pueden dos personas con el mismo número de vida tener caracteres completamente distintos?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutamente. El número de vida describe el terreno y las lecciones del camino, no la personalidad en sentido estricto. Otros números de la carta numerológica (Destino, Personalidad) modulan cómo se expresa el número de vida en cada persona."
      }
    },
    {
      "@type": "Question",
      "name": "¿Qué son los números maestros 11, 22 y 33 y por qué no se reducen?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Los números maestros contienen una doble vibración cualitativamente distinta a su reducción. El 11 amplifica la intuición y la visión; el 22 se orienta a la construcción de impacto real; el 33 expresa servicio y maestría compasiva. Se mantienen sin reducir porque su potencial es específico, aunque también implican desafíos más intensos."
      }
    },
    {
      "@type": "Question",
      "name": "¿El número de vida explica por qué me cuesta tanto cierto tipo de situaciones?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "En parte, sí. Cada número trae su sombra: los desafíos que ese camino inevitablemente presenta. Reconocer la sombra del propio número no la elimina, pero le quita la sensación de que algo está mal en vos y la convierte en una lección que podés trabajar conscientemente."
      }
    },
    {
      "@type": "Question",
      "name": "¿Con qué frecuencia debería consultar mi número de vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No hace falta consultarlo frecuentemente. Su mayor utilidad está en los momentos de revisión: cuando una etapa se cierra, al tomar decisiones de largo plazo, o cuando un patrón se repite. Es una brújula de fondo, no un horóscopo diario."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última actualización: marzo 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>