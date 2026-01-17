<?php
$page_title = "Numerología de Nombres Personales | Descubre tu Número de Destino";
$page_description = "Calcula la numerología de tu nombre completo y descubre tu número de destino. Análisis gratuito de personalidad y características según la numerología.";
$page_keywords = "numerología nombres personales, número destino, numerología personalidad, calculadora nombres, significado nombres numerología, análisis numerológico personal";
$current_page = "nombres-personales";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerología de<br>Nombres Personales ✨</h1>
    <p>Descubre tu número de destino y las características de tu personalidad</p>
</header>
<div class="intro-section">
    <p>Tu nombre completo no es casualidad. Según la numerología, cada letra porta una vibración específica que, al sumarse, revela tu número de destino: la energía con la que viniste a este mundo y el potencial que llevas dentro. Grandes personalidades como Oprah Winfrey (número 11, maestra inspiradora) o Steve Jobs (número 1, líder pionero) tuvieron nombres que reflejaban perfectamente su propósito de vida.</p>
    
    <p>Cada número del 1 al 9 representa un arquetipo diferente de personalidad, talentos naturales y desafíos de vida. Conocer tu número de destino no cambia quién eres, pero te ayuda a entender por qué ciertas cosas te salen naturalmente mientras otras requieren más esfuerzo. Usa nuestra calculadora gratuita para descubrir qué dice tu nombre sobre tu verdadero ser.</p>
</div>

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
        <li>✅ Úsalo como herramienta de autoconocimiento y validación</li>
        <li>✅ Permite que confirme lo que ya intuías sobre ti</li>
        <li>✅ Aplícalo para entender mejor tus reacciones y preferencias</li>
        <li>❌ No lo uses como excusa ("soy así por mi número")</li>
        <li>❌ No limites tu crecimiento basándote solo en numerología</li>
        <li>❌ No tomes decisiones importantes exclusivamente por esto</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: tu número de destino describe tendencias naturales, no limitaciones. Puedes desarrollar cualquier habilidad con esfuerzo y práctica, pero conocer tu energía natural te ayuda a trabajar a favor de ella, no en contra.</p>
</aside>
<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>