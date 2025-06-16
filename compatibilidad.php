<?php
$page_title = "Compatibilidad Numerológica | Calcula la Compatibilidad entre Números";
$page_description = "Descubre la compatibilidad numerológica entre dos personas o empresas. Análisis detallado de relaciones, sociedades y vínculos según la numerología.";
$page_keywords = "compatibilidad numerología, números compatibles, relaciones numerología, compatibilidad pareja numerología, socios numerología, análisis relaciones";
$current_page = "compatibilidad";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Compatibilidad Numerológica ✨</h1>
    <p>Descubre la compatibilidad entre dos números y su potencial de relación</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcula la Compatibilidad entre Números</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 20px;">
            <div class="person-input">
                <h3 style="color: #667eea; margin-bottom: 15px;">Primera Persona/Empresa</h3>
                <div class="input-group">
                    <label for="person1Name">Nombre:</label>
                    <input type="text" id="person1Name" placeholder="Ej: Juan García" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person1Type">Tipo de cálculo:</label>
                    <select id="person1Type">
                        <option value="destino">Número de Destino (nombre completo)</option>
                        <option value="vida">Número de Vida (fecha nacimiento)</option>
                        <option value="personalidad">Número de Personalidad (consonantes)</option>
                    </select>
                </div>
                <div id="person1DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person1Day">Día:</label>
                        <input type="number" id="person1Day" min="1" max="31" placeholder="15">
                    </div>
                    <div class="input-group">
                        <label for="person1Month">Mes:</label>
                        <select id="person1Month">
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
                        <label for="person1Year">Año:</label>
                        <input type="number" id="person1Year" min="1900" max="2025" placeholder="1990">
                    </div>
                </div>
            </div>

            <div class="person-input">
                <h3 style="color: #764ba2; margin-bottom: 15px;">Segunda Persona/Empresa</h3>
                <div class="input-group">
                    <label for="person2Name">Nombre:</label>
                    <input type="text" id="person2Name" placeholder="Ej: María López" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person2Type">Tipo de cálculo:</label>
                    <select id="person2Type">
                        <option value="destino">Número de Destino (nombre completo)</option>
                        <option value="vida">Número de Vida (fecha nacimiento)</option>
                        <option value="personalidad">Número de Personalidad (consonantes)</option>
                    </select>
                </div>
                <div id="person2DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person2Day">Día:</label>
                        <input type="number" id="person2Day" min="1" max="31" placeholder="22">
                    </div>
                    <div class="input-group">
                        <label for="person2Month">Mes:</label>
                        <select id="person2Month">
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
                        <label for="person2Year">Año:</label>
                        <input type="number" id="person2Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <button class="btn" onclick="calculateCompatibility()" type="button" aria-label="Calcular compatibilidad numerológica">
                Calcular Compatibilidad
            </button>
        </div>
    </section>

    <section id="compatibilityResult" class="result" aria-live="polite">
        <h2>Compatibilidad entre: <span id="compatibilityNames"></span></h2>
        <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin: 20px 0;">
            <div style="text-align: center;">
                <div class="number-display" id="number1Display" style="color: #667eea; font-size: 3em;"></div>
                <p id="person1Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
            <div style="font-size: 2em; color: #e53e3e;">💕</div>
            <div style="text-align: center;">
                <div class="number-display" id="number2Display" style="color: #764ba2; font-size: 3em;"></div>
                <p id="person2Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
        </div>
        <div style="text-align: center; margin: 20px 0;">
            <p><span id="type1Display"></span> vs <span id="type2Display"></span></p>
            <div style="background: #f0f4f8; padding: 15px; border-radius: 10px; margin: 10px 0;">
                <h3>Puntuación: <span id="compatibilityScore"></span></h3>
                <h4>Nivel: <span id="compatibilityLevel"></span></h4>
            </div>
        </div>
        <div class="meaning" id="compatibilityMeaning">
            <!-- El contenido se generará dinámicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>¿Qué es la Compatibilidad Numerológica?</h3>
    <p>La compatibilidad numerológica analiza cómo interactúan diferentes números entre sí, revelando el potencial de armonía, desafíos y complementariedad en cualquier tipo de relación.</p>
    
    <h4>Tipos de relaciones que puedes analizar:</h4>
    <ul>
        <li><strong>Parejas románticas:</strong> Compatibilidad amorosa y potencial de relación duradera</li>
        <li><strong>Socios comerciales:</strong> Cómo funcionarían juntos en un negocio o proyecto</li>
        <li><strong>Amistades:</strong> Nivel de comprensión mutua y afinidad natural</li>
        <li><strong>Relaciones familiares:</strong> Dinámicas entre padres e hijos, hermanos, etc.</li>
        <li><strong>Equipos de trabajo:</strong> Colaboración profesional y sinergia laboral</li>
        <li><strong>Empresas asociadas:</strong> Compatibilidad entre marcas o organizaciones</li>
    </ul>
    
    <h4>Niveles de compatibilidad:</h4>
    <ul>
        <li><strong>🔥 Excelente (90-100%):</strong> Armonía natural, comprensión intuitiva</li>
        <li><strong>💚 Muy buena (75-89%):</strong> Gran potencial con pequeños ajustes</li>
        <li><strong>👍 Buena (60-74%):</strong> Compatible con esfuerzo mutuo</li>
        <li><strong>⚖️ Moderada (45-59%):</strong> Requiere trabajo y comprensión</li>
        <li><strong>⚠️ Desafiante (30-44%):</strong> Posible con mucho esfuerzo y paciencia</li>
        <li><strong>❌ Difícil (0-29%):</strong> Grandes diferencias que requieren transformación</li>
    </ul>
    
    <h4>Calcula todos tus números:</h4>
    <p><strong>Número de Destino:</strong> Tu propósito de vida (nombre completo). <a href="nombres-personales" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Vida:</strong> Tu camino de vida (fecha de nacimiento). <a href="numero-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Número de Personalidad:</strong> Tu imagen exterior (consonantes del nombre). <a href="numero-personalidad" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
    <p><strong>Numerología Empresarial:</strong> Energía de marcas y empresas. <a href="empresas" style="color: #667eea; text-decoration: underline;">→ Calcular aquí</a></p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/compatibility.js"></script>
</body>
</html>