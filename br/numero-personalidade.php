<?php
$page_title = "Número da Personalidade | Calculadora de Imagem Exterior Numerológica";
$page_description = "Descubra seu número da personalidade baseado nas consoantes do seu nome. Saiba como os outros te percebem e sua imagem exterior segundo a numerologia.";
$page_keywords = "número personalidade, imagem exterior numerologia, consoantes nome, percepção outros numerologia, personalidade exterior";
$current_page = "numero-personalidade";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número da Personalidade ✨</h1>
    <p>Descubra como os outros te percebem e sua imagem exterior</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcule seu Número da Personalidade</h2>
        <div class="input-group">
            <label for="personalityFirstName">Nome(s):</label>
            <input type="text" id="personalityFirstName" placeholder="Ex: João Carlos" maxlength="30">
        </div>
        <div class="input-group">
            <label for="personalityLastName">Sobrenome(s):</label>
            <input type="text" id="personalityLastName" placeholder="Ex: Silva Santos" maxlength="30">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Apenas as consoantes do seu nome serão usadas para este cálculo
        </small>
        <button class="btn" onclick="calculatePersonalityNumber()" type="button" aria-label="Calcular número da personalidade">
            Calcular minha Personalidade Exterior
        </button>
    </section>

    <section id="personalityResult" class="result" aria-live="polite">
        <h2>Resultado para: <span id="personalityResultName"></span></h2>
        <div class="number-display" id="personalityNumberDisplay" role="img" aria-label="Número da personalidade"></div>
        <div class="meaning" id="personalityMeaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>O que é o Número da Personalidade?</h3>
    <p>O número da personalidade revela a imagem que você projeta para o mundo exterior. É calculado usando unicamente as consoantes do seu nome completo e representa como os outros te percebem antes de te conhecerem profundamente.</p>
    
    <h4>Como é calculado?</h4>
    <p>São consideradas unicamente as consoantes (B, C, D, F, G, H, J, K, L, M, N, P, Q, R, S, T, V, W, X, Y, Z) do seu nome completo, são atribuídos seus valores numerológicos e somados até obter um dígito (exceto números mestres).</p>
    <p><strong>Exemplo:</strong> Para "João Silva":</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Consoantes: J-S-LV</li>
        <li>Valores: J=1, S=1, L=3, V=4</li>
        <li>Soma: 1+1+3+4 = 9</li>
    </ul>
    
    <h4>O que revela seu número da personalidade:</h4>
    <ul>
        <li><strong>Primeira impressão:</strong> Como os outros te veem ao te conhecer</li>
        <li><strong>Imagem exterior:</strong> A personalidade que você mostra ao mundo</li>
        <li><strong>Máscara social:</strong> O "personagem" que você usa em sociedade</li>
        <li><strong>Forças aparentes:</strong> Qualidades que outros notam primeiro</li>
        <li><strong>Estilo pessoal:</strong> Sua forma natural de se apresentar</li>
        <li><strong>Magnetismo:</strong> O que atrai outros em direção a você</li>
    </ul>
    
    <h4>🇧🇷 Contexto brasileiro:</h4>
    <p>No Brasil, o número da personalidade ganha nuances especiais considerando nossa cultura calorosa e comunicativa:</p>
    <ul>
        <li><strong>Jeitinho brasileiro:</strong> Capacidade de ser carismático e flexível</li>
        <li><strong>Hospitalidade:</strong> Como você recebe e acolhe outras pessoas</li>
        <li><strong>Expressividade:</strong> Forma brasileira de se comunicar com gestos e emoção</li>
        <li><strong>Sociabilidade:</strong> Facilidade natural para fazer amizades</li>
        <li><strong>Autenticidade:</strong> Equilíbrio entre ser genuíno e diplomático</li>
    </ul>
    
    <h4>A trindade numerológica completa:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida (nome completo). <a href="/br/nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número do Caminho de Vida:</strong> Seu caminho de vida (data de nascimento). <a href="/br/caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior (consoantes do nome).</p>
    
    <h4>Diferença chave:</h4>
    <p>Enquanto o Número do Destino mostra quem você é em seu interior e seu propósito, o Número da Personalidade revela a máscara que você usa e como outros te percebem superficialmente.</p>
    
    <h4>💡 Dicas para brasileiros:</h4>
    <ul>
        <li><strong>Consoantes do português:</strong> Ç conta como C para fins numerológicos</li>
        <li><strong>Nomes compostos:</strong> João Carlos = todas as consoantes dos dois nomes</li>
        <li><strong>Sobrenomes brasileiros:</strong> Silva, Santos, Oliveira - todos contam</li>
        <li><strong>Apelidos vs nome oficial:</strong> Use sempre o nome completo oficial</li>
    </ul>
</aside>

<section class="card related-tools">
    <h3>🔮 Complete sua análise numerológica</h3>
    <div class="tools-grid">
        <div class="tool-card">
            <span class="tool-icon">✨</span>
            <h4>Número do Destino</h4>
            <p>Descubra seu propósito de vida através da numerologia do seu nome completo.</p>
            <a href="/br/nomes-pessoais" class="tool-link">Calcular destino</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">🛤️</span>
            <h4>Caminho de Vida</h4>
            <p>Conheça seu caminho de vida baseado na sua data de nascimento.</p>
            <a href="/br/caminho-vida" class="tool-link">Calcular caminho</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">💕</span>
            <h4>Compatibilidade</h4>
            <p>Analise a compatibilidade numerológica com seu parceiro ou amigo.</p>
            <a href="/br/compatibilidade" class="tool-link">Verificar compatibilidade</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">🏢</span>
            <h4>Numerologia Empresarial</h4>
            <p>Descubra a energia numerológica da sua empresa ou marca.</p>
            <a href="/br/empresas" class="tool-link">Calcular empresa</a>
        </div>
    </div>
</section>

<footer class="disclaimer">
    <p><strong>📌 Importante:</strong> O número da personalidade mostra como você é percebido externamente, mas lembre-se de que sua verdadeira essência é muito mais profunda. Use esta informação para entender melhor suas interações sociais e primeiras impressões.</p>
</footer>

<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>