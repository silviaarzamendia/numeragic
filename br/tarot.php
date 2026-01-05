<?php
$page_title = "🔮 Guia de Tarot GRÁTIS | Significados das Cartas Rider-Waite";
$page_description = "Descubra o significado de cada carta do Tarot Rider-Waite. Guia completo com interpretações, carta do dia e busca rápida. Ideal para iniciantes!";
$page_keywords = "tarot rider waite, significado cartas tarot, carta do dia, guia tarot iniciantes, tarot gratis, arcanos maiores menores";
$current_page = "tarot";

include 'includes/header.php';
?>
<link rel="stylesheet" href="/css/tarot.css?v=1.5">
<div class="container">
    <!-- Header Principal -->
    <header class="header">
        <h1>🔮 Guia de Tarot Rider-Waite</h1>
        <p>Descubra o significado de cada carta do tarot mais popular do mundo</p>
    </header>

    <!-- Calculadora Principal -->
     <main class="calculator-container" style="text-align: center;">
        <section class="card calculator-card">
            <h2>Encontre Sua Carta de Tarot</h2>
            
            <div class="input-group">
                <label for="cardSearch">Digite o nome da carta ou seu número:</label>
                <div class="search-container">
                    <input 
                        type="text" 
                        id="cardSearch" 
                        placeholder="Ex: O Mago, 1, Ás de Copas, Rei..."
                        autocomplete="off"
                    >
                    <div id="searchResults" class="search-results"></div>
                </div>
            </div>

            <h2>ou escolha sua carta do dia</h2>
            <p>Sempre a tiramos na posição normal, <br>mas mostramos ambos significados: normal e invertido.</p>

            <div class="button-group">
                <button type="button" id="randomCard" class="btn-secondary tarot-btn">
                    🔮 Me Surpreenda
                </button>
                <button type="button" id="clearSearch" class="btn-outline" style="display: none;">
                    ✖️ Limpar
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
                    <h4>💫 Significado Normal</h4>
                    <p id="uprightMeaning"></p>
                </div>
                
                <div class="meaning-section">
                    <h4>🔄 Significado Invertido</h4>
                    <p id="reversedMeaning"></p>
                </div>
            </div>
        </section>
    </main>

    <!-- Informação Adicional -->
    <aside class="card info-section">
        <h3>🃏 Sobre o Tarot Rider-Waite</h3>
        <p>O Tarot Rider-Waite Smith é o baralho mais popular e reconhecido mundialmente. Criado em 1909 por Arthur Edward Waite com ilustrações de Pamela Colman Smith, é perfeito para iniciantes devido ao seu simbolismo claro e detalhado.</p>
        
        <h4>🔮 Como usar este guia?</h4>
        <ul>
            <li><strong>Encontrar carta específica:</strong> Digite seu nome ou número na caixa de busca</li>
            <li><strong>Carta do dia:</strong> Use o botão aleatório para uma leitura diária</li>
            <li><strong>Explorar:</strong> Tente escrever "rei", "copas" ou números para filtrar</li>
        </ul>

        <h4>🎴 Estrutura do Tarot:</h4>
        <div class="tarot-structure">
            <div class="tarot-section">
                <h5>🌟 Arcanos Maiores (22 cartas)</h5>
                <p>Representam lições espirituais importantes e eventos significativos na sua vida. Vão de 0 (O Louco) até 21 (O Mundo).</p>
            </div>
            
            <div class="tarot-section">
                <h5>🃏 Arcanos Menores (56 cartas)</h5>
                <p>Representam situações cotidianas e estão divididos em 4 naipes:</p>
                <ul>
                    <li><strong>🏆 Copas:</strong> Emoções, amor, relacionamentos</li>
                    <li><strong>⚔️ Espadas:</strong> Mente, comunicação, conflitos</li>
                    <li><strong>🔥 Paus:</strong> Ação, trabalho, energia</li>
                    <li><strong>💰 Ouros:</strong> Dinheiro, recursos materiais, carreira</li>
                </ul>
            </div>
        </div>

        <h4>📚 Outras calculadoras numerológicas:</h4>
        <p><strong>Número do Destino:</strong> Seu propósito de vida segundo seu nome. <a href="nomes-pessoais" class="link">→ Calcular aqui</a></p>
        <p><strong>Número do Caminho de Vida:</strong> Seu caminho segundo sua data de nascimento. <a href="caminho-vida" class="link">→ Calcular aqui</a></p>
        <p><strong>Compatibilidade:</strong> Analise a harmonia entre duas pessoas. <a href="compatibilidade" class="link">→ Calcular aqui</a></p>
    </aside>
</div>

<?php include 'includes/footer.php'; ?>

<script src="js/tarot.js"></script>