<?php
$page_title = "Número do Caminho de Vida | Calculadora de Caminho de Vida Numerológico";
$page_description = "Descubra seu número do caminho de vida baseado na sua data de nascimento. Conheça seu caminho de vida, lições principais e propósito segundo a numerologia.";
$page_keywords = "número caminho vida, caminho vida numerologia, data nascimento numerologia, lições vida, propósito vida numerologia";
$current_page = "caminho-vida";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Número do Caminho de Vida ✨</h1>
    <p>Descubra seu caminho de vida e as lições que veio aprender</p>
</header>
<div class="intro-section">
    <p>Sua data de nascimento não é aleatória. Segundo a numerologia, o dia em que você chegou a este mundo marca seu caminho de vida: o propósito central que você veio cumprir, as lições que aprenderá e os talentos que desenvolverá. Figuras como Albert Einstein (número 8, domínio material e conquistas) ou Madre Teresa (número 9, serviço humanitário) nasceram em datas que refletiam sua missão de vida.</p>
    
    <p>Cada número de 1 a 9 representa um caminho diferente com suas próprias oportunidades e desafios. Conhecer seu número de vida não dita seu destino, mas mostra o terreno natural onde você florescerá e ajuda a entender por que certas experiências se repetem em sua vida. Use nossa calculadora gratuita para descobrir o mapa da sua existência.</p>
</div>

<main class="card">
    <section class="input-section">
        <h2>Calcule seu Número do Caminho de Vida</h2>
        <div class="input-group">
            <label for="birthDay">Dia de nascimento:</label>
            <input type="number" id="birthDay" min="1" max="31" placeholder="15">
        </div>
        <div class="input-group">
            <label for="birthMonth">Mês de nascimento:</label>
            <select id="birthMonth">
                <option value="">Selecione seu mês</option>
                <option value="1">Janeiro</option>
                <option value="2">Fevereiro</option>
                <option value="3">Março</option>
                <option value="4">Abril</option>
                <option value="5">Maio</option>
                <option value="6">Junho</option>
                <option value="7">Julho</option>
                <option value="8">Agosto</option>
                <option value="9">Setembro</option>
                <option value="10">Outubro</option>
                <option value="11">Novembro</option>
                <option value="12">Dezembro</option>
            </select>
        </div>
        <div class="input-group">
            <label for="birthYear">Ano de nascimento:</label>
            <input type="number" id="birthYear" min="1900" max="2025" placeholder="1990">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Use sempre a data real de nascimento, mesmo se houver discrepâncias em documentos oficiais.
        </small>
        <button class="btn" onclick="calculateLifePath()" type="button" aria-label="Calcular número do caminho de vida">
            Calcular meu Número do Caminho de Vida
        </button>
    </section>

    <section id="lifePathResult" class="result" aria-live="polite">
        <h2>Sua data: <span id="lifePathDate"></span></h2>
        <div class="number-display" id="lifePathNumber" role="img" aria-label="Número do caminho de vida"></div>
        <div class="meaning" id="lifePathMeaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Por que o número do caminho de vida é o mais importante na numerologia?</h3>
    <p>Seu número do caminho de vida é considerado o número mais significativo da sua carta numerológica porque se baseia em algo que não pode mudar: sua data de nascimento. Enquanto seu nome (e portanto seu número do destino) pode variar se você mudar seu nome legalmente, a data em que você chegou a este mundo é fixa e permanente.</p>
    
    <p>Pense no número do caminho de vida como a "moldura" da sua existência, enquanto o número do destino é a "pintura" que você cria dentro dessa moldura. Seu número do caminho de vida define o cenário geral, as lições fundamentais e o tipo de experiências que você encontrará repetidamente ao longo da sua vida.</p>
    
    <p>Não determina seu destino, mas sim aponta o caminho onde sua alma encontrará as maiores oportunidades de crescimento e evolução. É como o currículo que sua alma escolheu antes de nascer.</p>
</aside>

<aside class="card info-section"  style="margin-bottom: 30px;">
    <h3>O que seu número do caminho de vida revela em profundidade?</h3>

<h4>🛤️ Seu caminho principal:</h4>
<p>Não se trata de uma profissão específica ou um destino literal, mas do tipo de energia que caracterizará sua jornada. Por exemplo, um número do caminho de vida 1 experimentará constantemente situações que requerem independência e liderança, enquanto um 6 encontrará repetidamente oportunidades (e desafios) relacionados ao cuidado e à responsabilidade para com os outros.</p>

<h4>📚 Lições recorrentes:</h4>
<p>Você verá certos temas aparecer repetidamente na sua vida. Se seu número é 4, por exemplo, a vida te apresentará constantemente situações onde você precisará desenvolver disciplina, estrutura e paciência. Não é castigo, é seu currículo de aprendizado.</p>

<h4>🌱 Evolução por etapas da vida:</h4>
<p>Seu número do caminho de vida se manifesta de maneira diferente dependendo da sua idade:</p>
<ul>
    <li><strong>Infância e juventude (0-30 anos):</strong> Frequentemente você luta contra seu número, resistindo às suas lições</li>
    <li><strong>Maturidade inicial (30-50 anos):</strong> Você começa a reconhecer padrões e a trabalhar com sua energia natural</li>
    <li><strong>Maturidade plena (50+ anos):</strong> Você domina as lições e seu número se torna sua maior força</li>
</ul>

<p style="font-style: italic; color: #666; margin-top: 15px;">É comum sentir que seu número "não te descreve" quando você é jovem. Isso é normal, porque você está no processo de aprender essas lições.</p>
    
    <h4>O que revela seu número do caminho de vida:</h4>
    <ul>
        <li><strong>Caminho principal:</strong> A direção geral que sua vida tomará</li>
        <li><strong>Lições importantes:</strong> Os aprendizados-chave que deve dominar</li>
        <li><strong>Desafios recorrentes:</strong> Obstáculos que aparecerão para seu crescimento</li>
        <li><strong>Oportunidades:</strong> As melhores formas de alcançar o sucesso</li>
        <li><strong>Evolução espiritual:</strong> Como crescerá no nível da alma</li>
        <li><strong>Talentos naturais:</strong> Habilidades que trouxe para este caminho</li>
    </ul>
    
    
</aside>
<aside class="card info-section">
    <h3>Como viver alinhado com seu número do caminho de vida?</h3>
    
    <h4>🎯 Reconheça os padrões:</h4>
    <p>Se você nota que certos temas ou desafios aparecem repetidamente na sua vida (por exemplo, você sempre termina em posições de liderança mesmo sem buscá-las, ou sempre se encontra cuidando de outros), provavelmente está vendo seu número do caminho de vida em ação. Em vez de resistir, pergunte-se: "O que eu deveria aprender com isso?"</p>
    
    <h4>💡 Quando você sente que está "fora do caminho":</h4>
    <p>Muitas pessoas sentem insatisfação profunda quando vivem contra seu número do caminho de vida. Um número 5 preso em um trabalho rotineiro sem variedade, ou um número 8 em uma posição sem poder de decisão, experimentarão frustração constante. Se você sente que algo está "errado" na sua vida, verifique se está honrando a energia do seu número.</p>
    
    <h4>🌟 Exemplos práticos de alinhamento:</h4>
    <ul>
        <li><strong>Número 1:</strong> Busque projetos onde você possa tomar iniciativa, não só seguir ordens</li>
        <li><strong>Número 2:</strong> Cultive ambientes colaborativos, evite o isolamento excessivo</li>
        <li><strong>Número 3:</strong> Encontre espaços para sua criatividade, mesmo que seu trabalho principal seja técnico</li>
        <li><strong>Número 4:</strong> Estruture sua vida com rotinas, mas permita alguma flexibilidade</li>
        <li><strong>Número 5:</strong> Incorpore variedade e novidade regularmente, evite a estagnação</li>
    </ul>
    
    <h4>⚠️ A forma correta de usá-lo:</h4>
    <ul>
        <li>✅ Use-o para entender por que certas experiências se repetem</li>
        <li>✅ Permita que te guie para ambientes onde você possa florescer</li>
        <li>✅ Reconheça seus desafios como oportunidades de crescimento</li>
        <li>❌ Não o use como desculpa para não tentar coisas novas</li>
        <li>❌ Não assuma que está limitado apenas às características do seu número</li>
        <li>❌ Não ignore seu livre arbítrio em nome do "seu caminho de vida"</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: seu número do caminho de vida mostra o caminho, mas você decide como caminhar. Duas pessoas com o mesmo número do caminho de vida podem ter vidas completamente diferentes, porque cada uma escolhe como responder às suas lições.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>