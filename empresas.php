<?php
$page_title = "🚀 Elige el Nombre PERFECTO para Tu Empresa, Startup o Emprendimiento | Calculadora Gratis";
$page_description ="Descubre la energía numerológica de tu empresa con nuestra calculadora gratuita. Obtén análisis completo + colores recomendados para tu marca. Encuentra el nombre perfecto para tu startup.";
$page_keywords = "numerología empresas, numerología startup, numerología emprendimiento, numerología nombres comerciales, calculadora numerología, números empresas, energía marca, numerología negocios, nombre empresa numerología, startup numerología, emprendedores numerología, emprendimiento numerología, colores empresa, colores logo";
$current_page = "empresas";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerología para tu Empresa, Startup o Emprendimiento ✨</h1>
    <p>Descubre la energía numerológica de tu marca y su potencial de éxito</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcula la Numerología de tu Empresa</h2>
        <div class="input-group">
            <label for="companyName">Nombre de tu Empresa o Marca:</label>
            <input type="text" id="companyName" placeholder="Ej: Apple, Microsoft, Tesla, tu emprendimiento..." maxlength="50" aria-describedby="company-help">
            <small id="company-help" style="color: #666; font-size: 0.9em; margin-top: 5px; display: block;">
                Ingresa el nombre completo de tu empresa tal como aparece oficialmente
            </small>
        </div>
        <button class="btn" onclick="calculateNumerology()" type="button" aria-label="Calcular numerología del nombre empresarial">
            Calcular Numerología
        </button>
    </section>

    <section id="result" class="result" aria-live="polite">
        <h2>Resultado para: <span id="resultName"></span></h2>
        <div class="number-display" id="numerologyNumber" role="img" aria-label="Número numerológico"></div>
        <div class="meaning" id="meaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>¿Por qué es importante la numerología en los negocios y emprendimientos?</h3>
    <p>La numerología empresarial ha sido utilizada por empresarios y emprendedores exitosos durante décadas para tomar decisiones estratégicas sobre nombres comerciales, fechas de lanzamiento y estrategias de marca.</p>
    
    <h4>Beneficios de conocer la numerología de tu empresa o emprendimiento:</h4>
    <ul>
        <li><strong>Elección del nombre perfecto:</strong> Encuentra un nombre que vibre con energías de éxito y prosperidad para tu startup o emprendimiento</li>
        <li><strong>Energía de marca:</strong> Cada número vibra con una energía específica que puede influir en el éxito y reconocimiento de tu empresa</li>
        <li><strong>Atracción de clientes:</strong> Los números pueden resonar con diferentes tipos de audiencia y mercados objetivo</li>
        <li><strong>Diferenciación competitiva:</strong> Un nombre con buena energía numerológica puede destacar en mercados saturados</li>
        <li><strong>Confianza del fundador:</strong> Creer en la energía positiva de tu marca genera más confianza y determinación</li>
        <li><strong>Coherencia energética:</strong> Alinear nombre, misión y valores con la numerología para mayor impacto</li>
    </ul>
    
    <h4>Ejemplos de empresas famosas y su numerología:</h4>
    <p>Muchas empresas exitosas tienen números que coinciden con su industria y enfoque empresarial. La numerología puede explicar por qué ciertos nombres resuenan tan fuertemente con el público.</p>
    <p><strong>Apple:</strong> Su nombre suma 22, un número maestro de innovación y liderazgo global.</p>
    <p><strong>Google:</strong> Vibra con el número 7, perfecto para la búsqueda del conocimiento y la investigación.</p>
    
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/numerology.js"></script>
<script src="js/sharing-system.js"></script>
</body>
</html>