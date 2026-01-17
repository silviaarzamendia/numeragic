<?php
$page_title = "Numerologia de Nomes Pessoais | Descubra seu Número do Destino";
$page_description = "Calcule a numerologia do seu nome completo e descubra seu número do destino. Análise gratuita de personalidade e características segundo a numerologia.";
$page_keywords = "numerologia nomes pessoais, número destino, numerologia personalidade, calculadora nomes, significado nomes numerologia, análise numerológica pessoal";
$current_page = "nomes-pessoais";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerologia de Nomes Pessoais ✨</h1>
    <p>Descubra seu número do destino e as características da sua personalidade</p>
</header>
<div class="intro-section">
    <p>Seu nome completo não é coincidência. Segundo a numerologia, cada letra carrega uma vibração específica que, ao somar-se, revela seu número de destino: a energia com a qual você veio a este mundo e o potencial que carrega dentro de si. Grandes personalidades como Oprah Winfrey (número 11, mestra inspiradora) ou Steve Jobs (número 1, líder pioneiro) tiveram nomes que refletiam perfeitamente seu propósito de vida.</p>
    
    <p>Cada número de 1 a 9 representa um arquétipo diferente de personalidade, talentos naturais e desafios de vida. Conhecer seu número de destino não muda quem você é, mas ajuda a entender por que certas coisas saem naturalmente enquanto outras requerem mais esforço. Use nossa calculadora gratuita para descobrir o que seu nome diz sobre seu verdadeiro ser.</p>
</div>

<main class="card">
    <section class="input-section">
        <h2>Calcule a Numerologia do seu Nome</h2>
        <div class="input-group">
            <label for="firstName">Nome(s):</label>
            <input type="text" id="firstName" placeholder="Ex: João Carlos" maxlength="30">
        </div>
        <div class="input-group">
            <label for="lastName">Sobrenome(s):</label>
            <input type="text" id="lastName" placeholder="Ex: Silva Santos" maxlength="30">
        </div>
        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Use seu nome completo como aparece no seu documento de identidade
        </small>
        <button class="btn" onclick="calculatePersonalNumerology()" type="button" aria-label="Calcular numerologia do nome pessoal">
            Calcular minha Numerologia
        </button>
    </section>

    <section id="personalResult" class="result" aria-live="polite">
        <h2>Resultado para: <span id="personalResultName"></span></h2>
        <div class="number-display" id="personalNumerologyNumber" role="img" aria-label="Número do destino"></div>
        <div class="meaning" id="personalMeaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Por que é importante conhecer seu número do destino?</h3>
    <p>Seu número do destino é como um mapa pessoal que revela seus talentos inatos e o caminho onde sua energia flui naturalmente. Não te diz o que fazer com sua vida, mas sim te ajuda a entender por que certas atividades são mais fáceis ou satisfatórias para você do que outras.</p>
    
    <p>Conhecer seu número do destino permite tomar decisões mais alinhadas com quem você realmente é. Por exemplo, se seu número indica energia criativa e comunicativa, forçar-se a trabalhar em um ambiente puramente técnico e isolado pode gerar frustração. Não significa que você não possa fazê-lo, mas reconhecer sua natureza te ajuda a buscar o equilíbrio correto.</p>
    
    <p>É uma ferramenta de autoconhecimento que valida o que você provavelmente já intuía sobre si mesmo, dando-lhe a linguagem para entendê-lo e comunicá-lo melhor.</p>
</aside>
<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Como se calcula o número do destino?</h3>
<p>O número do destino é calculado somando os valores numerológicos de todas as letras do seu nome completo de nascimento (tal como aparece na sua certidão de nascimento) e reduzindo o resultado a um único dígito, exceto os números mestres 11, 22 e 33.</p>

<h4>Exemplo passo a passo:</h4>
<p>Suponhamos que seu nome completo seja <strong>"MARIA SANTOS"</strong></p>

<p><strong>MARIA:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>M = 4, A = 1, R = 9, I = 9, A = 1</li>
    <li>4 + 1 + 9 + 9 + 1 = 24 → 2 + 4 = 6</li>
</ul>

<p><strong>SANTOS:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0; font-family: monospace;">
    <li>S = 1, A = 1, N = 5, T = 2, O = 6, S = 1</li>
    <li>1 + 1 + 5 + 2 + 6 + 1 = 16 → 1 + 6 = 7</li>
</ul>

<p><strong>Resultado final:</strong></p>
<ul style="list-style: none; padding-left: 25px; margin: 10px 0;">
    <li>MARIA (6) + SANTOS (7) = 13 → 1 + 3 = <strong style="color: #2E86AB; font-size: 1.2em;">4</strong></li>
</ul>

<p>Neste exemplo, o número do destino seria <strong>4</strong>, que representa estabilidade, construção e organização.</p>

<p style="font-style: italic; color: #666; margin-top: 15px;"><strong>Nota importante:</strong> Sempre use seu nome completo legal, tal como aparece em documentos oficiais. Apelidos ou nomes artísticos têm sua própria energia, mas seu número do destino é calculado com seu nome de nascimento.</p>
    
    <h4>O que revela seu número do destino:</h4>
    <ul>
        <li><strong>Propósito de vida:</strong> A missão principal que você veio cumprir nesta vida</li>
        <li><strong>Talentos naturais:</strong> As habilidades inatas que você possui desde o nascimento</li>
        <li><strong>Características de personalidade:</strong> Traços dominantes na sua forma de ser</li>
        <li><strong>Carreira ideal:</strong> Profissões que se alinham com sua energia natural</li>
        <li><strong>Forças e desafios:</strong> Aspectos a potencializar e áreas de crescimento</li>
        <li><strong>Compatibilidade:</strong> Como você se relaciona com outros números</li>
    </ul>
    
    <h4>Diferença com outros números numerológicos:</h4>
    <p><strong>Número do Destino:</strong> Baseado no seu nome completo e mostra seu propósito de vida.</p>
    <p><strong>Número da Vida:</strong> Baseado na sua data de nascimento e revela seu caminho de vida. <a href="/br/caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Baseado apenas nas consoantes do seu nome. <a href="/br/numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    
    
</aside>


<aside class="card info-section">
    <h3>Como usar seu número do destino na vida prática?</h3>
    
    <h4>🎓 Para orientação vocacional:</h4>
    <p>Se você está escolhendo carreira ou considerando uma mudança profissional, seu número do destino te dá pistas sobre ambientes e atividades onde sua energia natural flui melhor. Um número 3 provavelmente se sentirá mais realizado em áreas criativas ou comunicativas, enquanto um número 8 pode se destacar em finanças ou gestão empresarial.</p>
    
    <h4>💭 Para autoconhecimento e desenvolvimento pessoal:</h4>
    <p>Entender seu número te ajuda a ser mais compassivo consigo mesmo. Se seu número indica sensibilidade e criatividade (como o 2 ou o 6), reconhecer isso permite que você pare de se julgar por não ser "mais duro" ou "mais competitivo", e em vez disso honre suas forças naturais de empatia e colaboração.</p>
    
    <h4>❤️ Para melhorar relacionamentos:</h4>
    <p>Conhecer seu número e o das pessoas próximas te ajuda a entender diferenças de personalidade. Não para justificar comportamentos, mas para se comunicar melhor. Se seu número é 1 (independente) e seu parceiro é 6 (orientado à família), entender essas energias ajuda a navegar conflitos com mais compreensão.</p>
    
    <h4>💡 A forma correta de usá-lo:</h4>
    <ul >
        <li>✅ Use-o como ferramenta de autoconhecimento e validação</li>
        <li>✅ Permita que confirme o que você já intuía sobre si</li>
        <li>✅ Aplique-o para entender melhor suas reações e preferências</li>
        <li>❌ Não o use como desculpa ("sou assim por causa do meu número")</li>
        <li>❌ Não limite seu crescimento baseando-se só em numerologia</li>
        <li>❌ Não tome decisões importantes exclusivamente por isso</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: seu número do destino descreve tendências naturais, não limitações. Você pode desenvolver qualquer habilidade com esforço e prática, mas conhecer sua energia natural te ajuda a trabalhar a favor dela, não contra ela.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>