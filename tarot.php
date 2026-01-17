<?php
$page_title = "🔮 Guía de Tarot GRATIS | Significados y Cartas Rider-Waite";
$page_description = "Descubre el significado de cada carta del Tarot Rider-Waite. Guía completa con interpretaciones, carta del día y búsqueda rápida. ¡Ideal para principiantes!";
$page_keywords = "tarot rider waite, significado cartas tarot, carta del dia, guia tarot principiantes, tarot gratis, arcanos mayores menores";
$current_page = "tarot";

include 'includes/header.php';

?>
<link rel="stylesheet" href="/css/tarot.css?v=1.5">
<div class="container">
    <!-- Header Principal -->
    <header class="header">
        <h1>🔮 Guía de Tarot Rider-Waite</h1>
        <p>Descubre el significado de cada carta del tarot más popular del mundo</p>
    </header>
    <div class="intro-section">
        <p>El Tarot Rider-Waite es el mazo más popular y estudiado del mundo, creado en 1909 por Arthur Edward Waite y la artista Pamela Colman Smith. Sus 78 cartas combinan simbolismo universal, psicología profunda y sabiduría ancestral para ofrecer perspectivas sobre situaciones presentes, patrones inconscientes y caminos posibles. Cada carta funciona como un espejo que refleja aspectos de tu vida que quizás no habías visto conscientemente.</p>
        
        <p>El tarot no predice un futuro fijo, sino que ilumina las energías presentes en tu vida y te ayuda a tomar decisiones más conscientes. Grandes pensadores como Carl Jung reconocieron el valor del tarot como herramienta de introspección y autoconocimiento. Usa nuestra guía completa para explorar el significado de cada carta y descubrir cómo el tarot puede servir como brújula en tu camino de crecimiento personal.</p>
    </div>

    <!-- Calculadora Principal -->
    <main class="calculator-container" style="text-align: center;">
        <section class="card calculator-card">
            <h2>Busca tu Carta de Tarot</h2>
            
            <div class="input-group">
                <label for="cardSearch">Escribe el nombre de la carta o su número:</label>
                <div class="search-container">
                    <input 
                        type="text" 
                        id="cardSearch" 
                        placeholder="Ej: El Mago, 1, As de Copas, Rey..."
                        autocomplete="off"
                    >
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>

            <h2>ó elige tu carta del día</h2>
            <p>La lanzamos siempre en posición normal, <br>pero mostramos ambos significados: principal e invertido.</p>

            <div class="button-group">
                <button type="button" id="randomCard" class="btn-secondary tarot-btn">
                    🔮 Sorpréndeme
                </button>
                <button type="button" id="clearSearch" class="btn-outline" style="display: none;">
                    ✖️ Limpiar
                </button>
            </div>
        </section>

        <!-- Resultado -->
        <section class="card result-card" id="cardResult" style="display: none;">
            <div class="card-display">
                <div class="card-image-container">
                    <img id="cardImage" src="" alt="" class="tarot-card-img">
                </div>
                <div class="card-info">
                    <h3 id="cardName"></h3>
                    <p id="cardType" class="card-type"></p>
                    <div id="cardKeywords" class="card-keywords"></div>
                </div>
            </div>

            <div class="card-meanings">
                <div class="meaning-section">
                    <h4>💫 Significado Principal</h4>
                    <p id="uprightMeaning"></p>
                </div>
                
                <div class="meaning-section">
                    <h4>🔄 Significado Invertido</h4>
                    <p id="reversedMeaning"></p>
                </div>
            </div>
        </section>
    </main>

    <aside class="card info-section" style="margin-bottom: 30px;">
    <h3>¿Qué es el Tarot y cómo funciona?</h3>
    <p>El Tarot es un sistema de 78 cartas ilustradas que se usa como herramienta de reflexión y autoconocimiento desde hace siglos. Aunque muchos lo asocian con "adivinar el futuro", su verdadero valor está en ayudarte a explorar tu situación actual desde diferentes perspectivas.</p>
    
    <p>Cada carta del Tarot representa arquetipos universales - patrones de experiencia humana que todos reconocemos: el inicio de un viaje (El Loco), el amor (Los Enamorados), los desafíos (La Torre). Cuando consultas el Tarot, las cartas actúan como un espejo que refleja aspectos de tu situación que quizás no habías considerado conscientemente.</p>
    
    <p>No se trata de magia o poderes sobrenaturales, sino de usar símbolos para activar tu intuición y pensamiento reflexivo. Es similar a cómo un buen libro o película puede hacerte ver tu vida de manera diferente - el Tarot simplemente usa imágenes en lugar de palabras.</p>
    
    <p style="font-weight: 500; color: #2E86AB; margin-top: 15px;">El Tarot no predice un futuro fijo e inevitable. En cambio, te muestra posibles caminos basados en tu situación actual, recordándote que siempre tienes el poder de elegir y cambiar tu dirección.</p>
</aside>

    <!-- Información Adicional -->
    <aside class="card info-section">
        <h3>🃏 Sobre el Tarot Rider-Waite</h3>
            <p>El Tarot Rider-Waite Smith es la baraja más popular y reconocida mundialmente. Creada en 1909 por Arthur Edward Waite con ilustraciones de Pamela Colman Smith, revolucionó el mundo del Tarot al ser la primera baraja en ilustrar escenas completas en todas las cartas de los Arcanos Menores, no solo en los Arcanos Mayores.</p>

            <p>Esta innovación hizo que el Tarot fuera mucho más accesible para principiantes, ya que cada carta cuenta una historia visual clara. Por ejemplo, en el Tres de Espadas, ves literalmente un corazón atravesado por tres espadas - la imagen comunica dolor emocional de manera inmediata, sin necesitar memorizar significados abstractos.</p>

            <p><strong>¿Por qué es tan popular?</strong> Su simbolismo es rico pero no abrumador, sus imágenes son memorables, y la mayoría de libros y recursos de Tarot modernos se basan en este sistema. Si aprendes Rider-Waite, podrás trabajar con el 80% de las barajas disponibles en el mercado.</p>
        
        <h4>🔮 ¿Cómo usar esta guía?</h4>
        <ul>
            <li><strong>Buscar carta específica:</strong> Escribe su nombre o número en el buscador</li>
            <li><strong>Carta del día:</strong> Usa el botón aleatorio para una lectura diaria</li>
            <li><strong>Explorar:</strong> Prueba escribir "rey", "copas" o números para filtrar</li>
        </ul>

        <h4>🎴 Estructura del Tarot:</h4>
        <div class="tarot-structure">
            <div class="tarot-section">
                <h5>🌟 Arcanos Mayores (22 cartas)</h5>
                <p>Representan lecciones espirituales importantes y eventos significativos en tu vida. Van del 0 (El Loco) al 21 (El Mundo).</p>
            </div>
            
            <div class="tarot-section">
                <h5>🃏 Arcanos Menores (56 cartas)</h5>
                <p>Representan situaciones cotidianas y están divididos en 4 palos:</p>
                <ul>
                    <li><strong>🏆 Copas:</strong> Emociones, amor, relaciones</li>
                    <li><strong>⚔️ Espadas:</strong> Mente, comunicación, conflictos</li>
                    <li><strong>🔥 Bastos:</strong> Acción, trabajo, energía</li>
                    <li><strong>💰 Oros:</strong> Dinero, recursos materiales, carrera</li>
                </ul>
            </div>
        </div>

        <h4>📚 Otras calculadoras numerológicas:</h4>
        <p><strong>Número de Destino:</strong> Tu propósito de vida según tu nombre. <a href="nombres-personales" class="link">→ Calcular aquí</a></p>
        <p><strong>Número de Vida:</strong> Tu camino según tu fecha de nacimiento. <a href="numero-vida" class="link">→ Calcular aquí</a></p>
        <p><strong>Compatibilidad:</strong> Analiza la armonía entre dos personas. <a href="compatibilidad" class="link">→ Calcular aquí</a></p>
    </aside>

    <aside class="card info-section">
    <h3>¿Cómo usar el Tarot de forma responsable y ética?</h3>
    
    <h4>✅ Úsalo PARA:</h4>
    <ul>
        <li><strong>Autoconocimiento:</strong> Explorar tus emociones, miedos y esperanzas desde diferentes ángulos</li>
        <li><strong>Reflexión profunda:</strong> Cuando necesitas pensar sobre una situación compleja y quieres nuevas perspectivas</li>
        <li><strong>Explorar opciones:</strong> Ver diferentes caminos posibles y sus consecuencias potenciales</li>
        <li><strong>Validar intuición:</strong> Cuando sientes algo pero no sabes cómo expresarlo, el Tarot puede darte el lenguaje</li>
        <li><strong>Journaling creativo:</strong> Usar las cartas como prompts para escribir y procesar experiencias</li>
    </ul>
    
    <h4>❌ NO lo uses PARA:</h4>
    <ul>
        <li><strong>Tomar decisiones médicas:</strong> "¿Debería hacerme la cirugía?" - consulta a médicos, no al Tarot</li>
        <li><strong>Decisiones legales o financieras importantes:</strong> Usa profesionales calificados para estos temas</li>
        <li><strong>Evitar responsabilidad:</strong> "El Tarot dijo que..." no es excusa para tus decisiones</li>
        <li><strong>Obsesionarte:</strong> Si consultas las cartas 10 veces al día sobre lo mismo, es ansiedad, no espiritualidad</li>
        <li><strong>Manipular a otros:</strong> "Las cartas dicen que debes hacer..." es manipulación, no guía</li>
        <li><strong>Reemplazar terapia:</strong> El Tarot puede complementar el autoconocimiento, pero no sustituye ayuda profesional</li>
    </ul>
    
    <h4>🔮 El enfoque saludable:</h4>
    <p>Trata al Tarot como un consejero sabio que te hace preguntas importantes, no como un dictador que te da órdenes. Las cartas muestran posibilidades, no certezas. Tu libre albedrío, acciones y decisiones siempre son más poderosos que cualquier carta.</p>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Recuerda: el mejor uso del Tarot es cuando te ayuda a pensar más profundamente sobre tu vida, no cuando te dice qué pensar. Úsalo como una linterna que ilumina caminos, no como un GPS que elimina tu capacidad de elegir.</p>
</aside>

<?php include 'includes/footer.php'; ?>



<script src="js/tarot.js"></script>