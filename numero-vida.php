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

<aside class="card info-section">
    <h3>¿Qué es el Número de Vida?</h3>
    <p>El número de vida, también conocido como camino de vida, es el número más importante en tu carta numerológica. Se calcula sumando todos los dígitos de tu fecha de nacimiento completa y representa el camino principal que recorrerás en esta vida.</p>
    
    <h4>¿Cómo se calcula?</h4>
    <p>Se suman el día, mes y año de tu nacimiento por separado, luego se suman estos resultados hasta obtener un solo dígito (excepto 11, 22 y 33).</p>
    <p><strong>Ejemplo:</strong> Si naciste el 15/07/1985:</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Día: 1 + 5 = 6</li>
        <li>Mes: 7</li>
        <li>Año: 1 + 9 + 8 + 5 = 23 → 2 + 3 = 5</li>
        <li>Total: 6 + 7 + 5 = 18 → 1 + 8 = 9</li>
    </ul>
    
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

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>