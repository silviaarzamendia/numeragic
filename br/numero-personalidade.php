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
<div class="intro-section">
    <p>Seu número de personalidade revela a máscara social que você mostra ao mundo: como os outros te percebem nas primeiras impressões, que energia você projeta em ambientes profissionais e sociais, e qual é sua "marca pessoal" natural. Figuras públicas como Elon Musk (número 1, líder audaz) ou Michelle Obama (número 6, serviço e responsabilidade) projetam uma imagem que coincide perfeitamente com seu número de personalidade.</p>
    
    <p>Cada número de 1 a 9 representa uma imagem exterior diferente que pode ou não coincidir com seu ser interior. Conhecer seu número de personalidade ajuda a entender a diferença entre como você se vê e como o mundo te vê, permitindo usar conscientemente esta "primeira impressão" a seu favor em situações sociais e profissionais. Use nossa calculadora gratuita para descobrir sua imagem exterior.</p>
</div>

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
    
    <h4>A trindade numerológica completa:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida (nome completo). <a href="/br/nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número do Caminho de Vida:</strong> Seu caminho de vida (data de nascimento). <a href="/br/caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior (consoantes do nome).</p>
    
    <h4>Diferença chave:</h4>
    <p>Enquanto o Número do Destino mostra quem você é em seu interior e seu propósito, o Número da Personalidade revela a máscara que você usa e como outros te percebem superficialmente.</p>
    
    <h4>💡 Dicas para falantes de língua portuguesa:</h4>
    <ul>
        <li><strong>Consoantes do português:</strong> Ç conta como C para fins numerológicos</li>
        <li><strong>Nomes compostos:</strong> João Carlos = todas as consoantes dos dois nomes</li>
        <li><strong>Sobrenomes brasileiros:</strong> Silva, Santos, Oliveira - todos contam</li>
        <li><strong>Apelidos vs nome oficial:</strong> Use sempre o nome completo oficial</li>
    </ul>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Por que é importante conhecer seu número da personalidade?</h3>
    <p>Seu número da personalidade é a "primeira impressão" que você causa nos outros, a máscara social que você usa (consciente ou inconscientemente) quando interage com o mundo. É a diferença entre quem você é por dentro e como os outros te veem antes de te conhecer profundamente.</p>
    
    <p>Conhecer esse número é especialmente útil em contextos profissionais e sociais. Se seu número da personalidade projeta confiança e liderança (como 1 ou 8), mas seu número do destino é mais introspectivo (como 7), entender essa diferença te ajuda a navegar situações sociais sem sentir que está "fingindo" - você está simplesmente usando sua máscara natural.</p>
    
    <p>Também te ajuda a entender por que as primeiras impressões que você causa podem ser diferentes de como você se sente internamente. Não é hipocrisia, é a forma natural em que sua energia se apresenta ao mundo exterior.</p>
</aside>

<aside class="card info-section" style="margin-top: 30px; margin-bottom: 30px; background: #f8f9ff;">
    <h3>O que acontece quando seu número da personalidade é diferente do seu número do destino?</h3>
    
    <p>É completamente normal (e comum) que seu número da personalidade seja diferente do seu número do destino. Na verdade, essa diferença pode ser muito reveladora:</p>
    
    <h4>Quando são similares ou iguais:</h4>
    <p>Seu interior e exterior estão alinhados. O que você vê é o que você tem. Essas pessoas geralmente se sentem autênticas e confortáveis em situações sociais porque não sentem que estão "atuando".</p>
    
    <h4>Quando são muito diferentes:</h4>
    <p>Pode haver uma lacuna entre como você se sente internamente e como é percebido. Por exemplo, se seu número do destino é 2 (sensível, colaborativo) mas sua personalidade é 8 (poderoso, autoritário), as pessoas podem te ver como mais duro ou forte do que você realmente é. Isso pode gerar mal-entendidos até que as pessoas te conheçam melhor.</p>
    
    <h4>Isso é um problema?</h4>
    <p style="margin-bottom: 0;">Não necessariamente. Seu número da personalidade pode ser uma "armadura" útil que te protege enquanto você desenvolve confiança com os outros. O desafio é quando você sente que está "atuando" constantemente e nunca mostra seu verdadeiro eu. A chave é a consciência: saber que você tem uma máscara permite escolher quando usá-la e quando tirá-la.</p>
</aside>


<?php include 'includes/footer.php'; ?>

<script src="js/personality-number.js"></script>
</body>
</html>