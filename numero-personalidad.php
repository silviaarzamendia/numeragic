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

<aside class="card info-section">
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

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>