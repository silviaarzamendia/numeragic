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

    <!-- Información Adicional -->
    <aside class="card info-section">
        <h3>🃏 Sobre el Tarot Rider-Waite</h3>
        <p>El Tarot Rider-Waite Smith es la baraja más popular y reconocida mundialmente. Creada en 1909 por Arthur Edward Waite con ilustraciones de Pamela Colman Smith, es perfecta para principiantes por su simbolismo claro y detallado.</p>
        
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
</div>

<?php include 'includes/footer.php'; ?>



<script src="js/tarot.js"></script>