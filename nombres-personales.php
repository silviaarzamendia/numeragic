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

<aside class="card info-section">
    <h3>¿Qué es el Número de Destino?</h3>
    <p>El número de destino, también conocido como número de expresión, se calcula usando tu nombre completo de nacimiento. Revela tu propósito de vida, talentos naturales y el camino que debes seguir para alcanzar tu máximo potencial.</p>
    
    <h4>¿Cómo se calcula?</h4>
    <p>Se suman los valores numerológicos de todas las letras de tu nombre completo (nombres y apellidos) y se reduce a un solo dígito, excepto los números maestros 11, 22 y 33.</p>
    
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

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>