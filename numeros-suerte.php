<?php
$page_title = "Números de la Suerte | Descubre tus Números Personales para 2026 | Numeragic";
$page_description = "Descubre tus números de la suerte personalizados con tu nombre y fecha de nacimiento. Calculadora gratuita para encontrar tu código de la suerte.";
$page_keywords = "numeros de la suerte, calculadora suerte personal, numeros suerte, suerte numerologia, codigo fortuna";
$current_page = "numeros-suerte";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Calculadora de la Suerte ✨</h1>
    <p>Descubre tus números personales de la suerte y energía positiva con la calculadora de la suerte Numeragic</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcula tus Números de la Suerte</h2>
        
        <div class="input-group">
            <label for="luckyName">Nombre completo:</label>
            <input type="text" id="luckyName" placeholder="Ej: Juan Carlos García López" maxlength="50">
        </div>
        <div>Fecha de nacimiento:</div>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="input-group">
                <label for="luckyDay">Día:</label>
                <input type="number" id="luckyDay" min="1" max="31" placeholder="15">
            </div>
            <div class="input-group">
                <label for="luckyMonth">Mes:</label>
                <select id="luckyMonth">
                    <option value="">Mes</option>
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
                <label for="luckyYear">Año:</label>
                <input type="number" id="luckyYear" min="1900" max="2025" placeholder="1990">
            </div>
        </div>

        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Tus números de la suerte se calculan basándose en tu numerología personal completa
        </small>
        
        <button class="btn" onclick="calculateLuckyNumbers()" type="button" aria-label="Calcular números de la suerte">
            Generar mis Números de la Suerte
        </button>
    </section>

    <section id="luckyResult" class="result" aria-live="polite">
        <h2>Números de la Suerte para: <span id="luckyResultName"></span></h2>
        
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; margin: 20px 0; color: white; text-align: center;">
            <h3 style="margin-bottom: 15px; color: white;">🍀 Tus Números Principales de la Suerte</h3>
            <div id="mainLuckyNumbers" style="font-size: 2em; font-weight: bold; margin: 15px 0;"></div>
            <p style="opacity: 0.9; font-size: 1.1em;">Úsalos para decisiones importantes y momentos especiales</p>
        </div>

        <div class="meaning" id="luckyMeaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<div class="intro-section">
    <p>En las culturas hispanohablantes, los números con significado personal tienen una presencia cotidiana que va más allá de la suerte: el número de la casa donde creciste, la fecha de un aniversario que se usa para la lotería, el número de camiseta que un ídolo llevó durante su mejor temporada. La numerología no inventa esta relación con los números —la sistematiza, dándole un origen en la fecha y el nombre de cada persona.</p>
    
    <p>Tus números de la suerte personales no son mejores ni peores que los de cualquier otra persona: son simplemente los que vibran en la misma frecuencia que tu energía. Usarlos conscientemente no es superstición, es prestarle atención a las señales que ya están en tu vida. Muchas personas descubren que sus números numerológicos coinciden exactamente con los que ya usan intuitivamente. Usa nuestra calculadora gratuita para descubrir los tuyos y ver si reconoces alguno.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Qué son los números de la suerte en numerología?</h3>
    <p>Los números de la suerte son vibraciones numéricas que están en armonía natural con tu energía personal. Se calculan a partir de tu fecha de nacimiento y nombre completo, revelando qué números resuenan mejor con tu camino de vida.</p>
    
    <p>A diferencia de las supersticiones, estos números no "garantizan" nada, sino que funcionan como una brújula energética. Te ayudan a elegir fechas o momentos que fluyen mejor con tu energía natural, similar a cómo algunas personas se sienten más productivas por la mañana y otras por la noche.</p>
    
    <p>Piensa en ellos como aliados que te acompañan en tus decisiones importantes, no como una fórmula mágica. La verdadera suerte siempre viene de tus acciones, preparación y esfuerzo.</p>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Cómo funcionan los Números de la Suerte?</h3>
    <p>Los números de la suerte se calculan combinando múltiples aspectos de tu numerología personal: tu número de destino (de tu nombre), número de vida (de tu fecha de nacimiento), y patrones energéticos únicos que surgen de la combinación de ambos.</p>

    <p><strong>Por ejemplo:</strong> Si tu número de vida es 5 y tu número de destino es 3, tu número de poder personal será 8 (5+3). Este número llevará tu firma energética y te acompañará como un aliado en tus decisiones.</p>

    <p>Luego calculamos números complementarios basados en diferentes aspectos de tu carta numerológica, creando un conjunto de 5-7 números que vibran en armonía contigo.</p>

    <h4>¿Para qué usar tus números de la suerte?</h4>
    <p>Úsalos como guía (no como obsesión) para elegir momentos especiales:</p>
    <ul>
        <li><strong>Lanzamientos importantes:</strong> Elegir el día para inaugurar tu negocio, lanzar un producto o abrir una nueva sucursal</li>
        <li><strong>Eventos significativos:</strong> Fechas para bodas, viajes importantes o mudanzas cuando tenés flexibilidad</li>
        <li><strong>Reuniones clave:</strong> Si podés elegir, programa esa reunión importante en uno de tus días favorables</li>
        <li><strong>Nuevos comienzos:</strong> Iniciar un curso, proyecto personal o cambio de vida</li>
    </ul>

    <p style="font-style: italic; color: #666; margin-top: 15px;"><strong>Importante:</strong> Estos números son una herramienta complementaria. Nunca reemplaces la planificación seria, el análisis de mercado o el consejo profesional por numerología. Úsalos como un factor más cuando tenés flexibilidad en las fechas.</p>
    
    <h4>Tipos de números que recibirás:</h4>
    <ul>
        <li><strong>🎯 Números Principales:</strong> Tus 5 números más poderosos para uso general</li>
        <li><strong>🎲 Número de Poder:</strong> Tu número más fuerte para decisiones personales</li>
        <li><strong>💰 Números de Abundancia:</strong> Especiales para temas materiales</li>
        <li><strong>❤️ Números de Armonía:</strong> Para asuntos espirituales</li>
        <li><strong>🚀 Números de Acción:</strong> Para nuevos comienzos e iniciativas</li>
        <li><strong>📅 Días Favorables:</strong> Días del mes que son especialmente afortunados</li>
    </ul>
    
    <h4>Calcula tu numerología completa:</h4>
    <p><strong>Número de Destino:</strong> Tu propósito de vida. <a href="nombres-personales" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Vida:</strong> Tu camino de vida. <a href="numero-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Personalidad:</strong> Tu imagen exterior. <a href="numero-personalidad" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Compatibilidad:</strong> Con otras personas. <a href="compatibilidad" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    
    <h4>💡 Tip importante:</h4>
    <p>Los números de la suerte son más efectivos cuando los usas con intención positiva y confianza. La numerología potencia tu energía natural, pero siempre combinada con acción consciente y buenas decisiones.</p>
</aside>

<aside class="card info-section">
    <h3>¿Cómo usar tus números de manera inteligente?</h3>
    
    <h4>📅 Para emprendedores y negocios:</h4>
    <p>Sofía tenía que elegir entre 3 fechas posibles para el lanzamiento de su tienda online. Todas eran viables desde el punto de vista logístico. Consultó sus números de la suerte y eligió el día 7 (uno de sus números principales). ¿Hizo la diferencia? Quizás no, pero le dio confianza extra ese día, y eso sí importa.</p>
    
    <h4>🎯 Para decisiones personales:</h4>
    <p>Cuando tenés que elegir entre opciones igualmente buenas, tus números pueden ser el "desempate" que necesitás. Por ejemplo, si estás entre dos fechas para una cirugía programada, o entre dos departamentos con características similares (uno en el piso 3, otro en el 8), tus números pueden darte esa pequeña inclinación.</p>
    
    <h4>💡 La forma correcta de usarlos:</h4>
    <ul>
        <li>✅ Úsalos como desempate cuando ya evaluaste todas las variables racionales y seguís sin decidirte</li>
        <li>✅ Aplícalos para fechas, elecciones estéticas o decisiones de bajo riesgo donde la "inclinación" cuenta</li>
        <li>✅ Úsalos para reforzar la confianza en una decisión que ya tomaste por buenas razones</li>
        <li>❌ No los uses para evadir análisis: si todavía no hiciste los números del negocio, el número de la suerte no los reemplaza</li>
        <li>❌ No los uses en apuestas, juegos de azar ni decisiones financieras de riesgo — no existe ventaja estadística ahí</li>
        <li>❌ No postergues una acción necesaria porque "el día no es favorable" — la oportunidad no espera a tu número</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: los números de la suerte son como una brújula que te ayuda a navegar, pero eres tú quien debe caminar. La verdadera suerte se construye con preparación, esfuerzo y buenas decisiones.</p>
</aside>

<!-- FAQ Números de la Suerte -->
<section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
    <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 30px; font-weight: 600; text-align: center;">Preguntas frecuentes sobre los números de la suerte</h2>

    <div style="max-width: 800px; margin: 0 auto;">

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Los números de la suerte sirven para ganar en la lotería?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Esta es la pregunta más importante de responder con honestidad: no. Los juegos de azar dependen del azar matemático, y ningún sistema numerológico puede alterarlo. Lo que los números de la suerte sí hacen es darte una referencia energética personal: fechas o momentos que resuenan con tu vibración para tomar decisiones con más confianza. Si querés usar tus números en un sorteo por el valor simbólico, está bien —pero nunca como estrategia financiera.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Mis números de la suerte siempre son los mismos o cambian?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Tus números principales —derivados de tu nombre y fecha de nacimiento— son estables porque reflejan quien sos. Sin embargo, la numerología trabaja con ciclos: dependiendo del año personal en que te encontrás, algunos números cobran más protagonismo. Por eso tiene sentido recalcular en momentos de grandes transiciones: un cambio de trabajo, una mudanza, el inicio de un proyecto nuevo.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Cuál es la diferencia entre el número de la suerte y el número de vida?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Tu número de vida (calculado solo con tu fecha de nacimiento) describe el camino que viniste a recorrer: tu propósito central. Los números de la suerte combinan ese número de vida con tu número de destino y otros aspectos de tu carta numerológica, creando un conjunto de frecuencias que resuenan especialmente con vos. El número de vida es el camino; los números de la suerte son los momentos y elementos de ese camino que están más alineados con tu energía.
            </div>
        </details>

        <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Por qué la calculadora me da varios números y no uno solo?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                Porque tu energía numerológica no se resume en un único número. La calculadora genera entre 5 y 7 números porque cada uno refleja un aspecto distinto: números principales para uso general, número de poder para decisiones clave, números de abundancia, de armonía y de acción. No hay un único "número ganador" —hay un conjunto de frecuencias, y cada una es más útil en un contexto diferente.
            </div>
        </details>

        <details style="margin-bottom: 0; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
            <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                ¿Cómo sé si estoy usando bien mis números de la suerte?
            </summary>
            <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                La señal más clara es que los usás como un factor más, no como el único criterio. Si los usás para elegir entre opciones ya viables —una fecha de lanzamiento, el día de una reunión cuando tenés flexibilidad, el número de un local entre dos opciones similares— estás usando la herramienta correctamente. Si los estás usando para reemplazar análisis, posponer algo urgente o tomar decisiones financieras importantes, es momento de dar un paso atrás. Los números son la brújula; vos sos quien camina.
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
      "name": "¿Los números de la suerte sirven para ganar en la lotería?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. Los juegos de azar dependen del azar matemático, y ningún sistema numerológico puede alterarlo. Lo que los números de la suerte sí hacen es darte una referencia energética personal: fechas o momentos que resuenan con tu vibración para tomar decisiones con más confianza. Si querés usarlos en un sorteo por el valor simbólico, está bien —pero nunca como estrategia financiera."
      }
    },
    {
      "@type": "Question",
      "name": "¿Mis números de la suerte siempre son los mismos o cambian?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Tus números principales —derivados de tu nombre y fecha de nacimiento— son estables porque reflejan quien sos. Sin embargo, la numerología trabaja con ciclos: dependiendo del año personal en que te encontrás, algunos números cobran más protagonismo. Por eso tiene sentido recalcular en momentos de grandes transiciones: un cambio de trabajo, una mudanza, el inicio de un proyecto nuevo."
      }
    },
    {
      "@type": "Question",
      "name": "¿Cuál es la diferencia entre el número de la suerte y el número de vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "El número de vida (calculado con la fecha de nacimiento) describe el camino que viniste a recorrer: tu propósito central. Los números de la suerte combinan ese número de vida con el número de destino y otros aspectos de tu carta numerológica, creando un conjunto de frecuencias que resuenan especialmente con vos. El número de vida es el camino; los números de la suerte son los momentos y elementos de ese camino más alineados con tu energía."
      }
    },
    {
      "@type": "Question",
      "name": "¿Por qué la calculadora me da varios números y no uno solo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Porque tu energía numerológica no se resume en un único número. La calculadora genera entre 5 y 7 números porque cada uno refleja un aspecto distinto: números principales para uso general, número de poder para decisiones clave, números de abundancia, de armonía y de acción. No hay un único número ganador —hay un conjunto de frecuencias, cada una más útil en un contexto diferente."
      }
    },
    {
      "@type": "Question",
      "name": "¿Cómo sé si estoy usando bien mis números de la suerte?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "La señal más clara es que los usás como un factor más, no como el único criterio. Úsalos para elegir entre opciones ya viables: una fecha de lanzamiento, el día de una reunión cuando tenés flexibilidad, el número de un local entre dos opciones similares. Si los estás usando para reemplazar análisis o tomar decisiones financieras importantes, es momento de dar un paso atrás. Los números son la brújula; vos sos quien camina."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última actualización: marzo 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/lucky-numbers.js"></script>
</body>
</html>