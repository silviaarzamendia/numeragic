<?php
$page_title = "Números de la Suerte | Calculadora de Números Personales de Fortuna";
$page_description = "Descubre tus números de la suerte personalizados basados en tu numerología. Números para lotería, decisiones importantes y momentos especiales.";
$page_keywords = "números de la suerte, números personales, fortuna numerología, números lotería, números especiales, suerte personal numerología";
$current_page = "numeros-suerte";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Números de la Suerte ✨</h1>
    <p>Descubre tus números personales de fortuna y energía positiva</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcula tus Números de la Suerte</h2>
        
        <div class="input-group">
            <label for="luckyName">Nombre completo:</label>
            <input type="text" id="luckyName" placeholder="Ej: Juan Carlos García López" maxlength="50">
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="input-group">
                <label for="luckyDay">Día de nacimiento:</label>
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
            <p style="opacity: 0.9; font-size: 1.1em;">Úsalos para decisiones importantes, lotería, y momentos especiales</p>
        </div>

        <div class="meaning" id="luckyMeaningContent">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>¿Cómo funcionan los Números de la Suerte?</h3>
    <p>Los números de la suerte se calculan combinando múltiples aspectos de tu numerología personal: tu número de destino, número de vida, y patrones energéticos únicos de tu fecha de nacimiento y nombre completo.</p>
    
    <h4>¿Para qué usar tus números de la suerte?</h4>
    <ul>
        <li><strong>Lotería y juegos:</strong> Utiliza tus números principales para aumentar tus posibilidades</li>
        <li><strong>Decisiones importantes:</strong> Fechas para firmar contratos, mudanzas, iniciar proyectos</li>
        <li><strong>Elección de direcciones:</strong> Números de casa, oficina, o apartamento</li>
        <li><strong>Códigos y contraseñas:</strong> Números que resuenen con tu energía personal</li>
        <li><strong>Fechas especiales:</strong> Días para eventos importantes como bodas o lanzamientos</li>
        <li><strong>Inversiones:</strong> Montos que se alineen con tu vibración numerológica</li>
    </ul>
    
    <h4>Tipos de números que recibirás:</h4>
    <ul>
        <li><strong>🎯 Números Principales:</strong> Tus 5 números más poderosos para uso general</li>
        <li><strong>🎲 Número de Poder:</strong> Tu número más fuerte para decisiones cruciales</li>
        <li><strong>💰 Números de Abundancia:</strong> Especiales para temas financieros y materiales</li>
        <li><strong>❤️ Números de Armonía:</strong> Para relaciones y asuntos del corazón</li>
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

<?php include 'includes/footer.php'; ?>

<script src="js/lucky-numbers.js"></script>
</body>
</html>