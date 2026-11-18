<?php
$page_title = "Numerologia de Nomes Pessoais | Descubra seu Número do Destino | Numeragic";
$page_description = "Calcule a numerologia do seu nome completo e descubra seu número do destino. Análise gratuita de personalidade e características segundo a numerologia.";
$page_keywords = "numerologia nomes pessoais, número destino, numerologia personalidade, calculadora nomes, significado nomes numerologia, análise numerológica pessoal";
$current_page = "nomes-pessoais";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerologia de Nomes Pessoais ✨</h1>
    <p>Descubra seu número do destino e as características da sua personalidade</p>
</header>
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

<div class="intro-section">
    <p>Chico Buarque carrega em seu nome uma vibração de 9 — serviço, universalidade e a capacidade de tocar o que há de mais humano em cada pessoa. Clarice Lispector vibra no 7 — profundidade interior, busca do essencial, linguagem que não se satisfaz com a superfície. No Brasil, onde o naming tem forte tradição cultural e espiritual — nomes de santos, de orixás, de avós — a ideia de que um nome carrega energia não é estranha: é quase óbvia.</p>
    
    <p>Seu número de destino vem do seu nome completo de registro — aquele que foi escolhido antes que ninguém soubesse quem você seria. É exatamente essa "neutralidade" que o torna numerologicamente relevante: é a assinatura energética que você trouxe, não a que construiu. Use nossa calculadora gratuita para descobrir o que seu nome revela sobre seus talentos naturais e o potencial que carrega dentro de você.</p>
</div>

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
    <p><strong>Número da Vida:</strong> Baseado na sua data de nascimento e revela seu caminho de vida. <a href="<?php echo base_url('/br/caminho-vida'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Baseado apenas nas consoantes do seu nome. <a href="<?php echo base_url('/br/numero-personalidade'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    
    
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
        <li>✅ Use-o para dar nome a talentos que você já notava mas não sabia como nomear</li>
        <li>✅ Aplique-o para entender por que certas carreiras ou papéis parecem naturais e outros parecem forçados</li>
        <li>✅ Compartilhe-o com pessoas próximas como ponto de partida para conversas mais honestas sobre quem você é</li>
        <li>❌ Não o use para se autolimitar: o número descreve uma tendência, não um teto</li>
        <li>❌ Não o use como argumento para evitar desenvolver habilidades que não são "do seu número"</li>
        <li>❌ Não avalie outras pessoas pelo número antes de conhecê-las — descreve potencial, não comportamento garantizado</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: seu número do destino descreve tendências naturais, não limitações. Você pode desenvolver qualquer habilidade com esforço e prática, mas conhecer sua energia natural te ajuda a trabalhar a favor dela, não contra ela.</p>
</aside>

<!-- FAQ Nomes Pessoais -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Perguntas frequentes sobre numerologia de nomes</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Qual é a diferença entre o número do destino e o número da vida?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Eles vêm de fontes diferentes e revelam coisas distintas. O <strong>número do destino</strong> vem do seu nome completo de nascimento e mostra o potencial que você carrega — seus talentos naturais, características inatas e a direção para onde sua energia flui. O <strong>número da vida</strong> vem da sua data de nascimento e descreve o terreno da sua jornada — as lições que vão se repetir, os desafios que você vai enfrentar e as oportunidades disponíveis. Uma forma de pensar: o número do destino é <em>quem você é</em>, o número da vida é <em>para onde você vai</em>. Os dois se complementam — não competem entre si.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Devo usar acentos e caracteres especiais no meu nome?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Na numerologia pitagórica tradicional, cada letra tem um valor de 1 a 9 independentemente dos acentos. O "é" é tratado igual ao "e", o "ç" igual ao "c", e assim por diante. A letra em si carrega a vibração — o acento é uma convenção gráfica, não uma mudança fundamental na energia do som. Nossa calculadora faz essa normalização automaticamente, então você pode digitar seu nome exatamente como está escrito.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Mudar o nome legalmente altera meu número do destino?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Acrescenta uma nova camada, mas não substitui a original. Seu nome de nascimento continua sendo a base — a numerologia o considera o "projeto original" com o qual você chegou ao mundo. Um nome de casamento, um nome artístico ou um nome alterado legalmente cria sua própria energia e pode influenciar como você é percebido ou como opera no cotidiano. Muitos numerólogos calculam os dois: o nome de nascimento como energia central, e o nome atual como vibração ativa ou social. Nenhum anula o outro.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">E se meu número do destino não parecer nada a ver comigo?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Isso é mais comum do que as pessoas imaginam — especialmente antes dos 30 anos. O número do destino descreve potencial e tendências naturais, não uma personalidade já completamente formada. Muitas pessoas passam as primeiras décadas da vida expressando seu número de forma inconsciente ou resistindo ativamente a ele. Se a descrição parecer estranha, vale perguntar: <em>Isso é algo que tenho reprimido, ou algo que ainda estou desenvolvendo?</em> O que "não parece ser eu" hoje às vezes é exatamente o que está em processo de amadurecer.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Posso calcular o número do destino de outra pessoa usando o nome dela?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sim, o cálculo funciona independentemente de quem seja o nome. Mas tenha em mente que o resultado descreve as tendências e o potencial <em>dessa pessoa</em> — não é uma previsão do comportamento dela nem uma ferramenta para julgá-la. Se você usar isso em um contexto de relacionamento ou profissional, a abordagem mais construtiva é usá-lo como ponto de partida para curiosidade e conversa, não como veredicto final sobre quem alguém é. Números descrevem padrões, não pessoas.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Qual é a diferença entre o número do destino e o número da vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "O número do destino vem do seu nome completo de nascimento e mostra o potencial que você carrega — seus talentos naturais e a direção para onde sua energia flui. O número da vida vem da sua data de nascimento e descreve o terreno da sua jornada. O número do destino é quem você é, o número da vida é para onde você vai. Os dois se complementam."
      }
    },
    {
      "@type": "Question",
      "name": "Devo usar acentos e caracteres especiais no meu nome?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Na numerologia pitagórica tradicional, cada letra tem um valor de 1 a 9 independentemente dos acentos. O 'é' é tratado igual ao 'e', o 'ç' igual ao 'c'. A letra carrega a vibração, não o acento. Nossa calculadora faz essa normalização automaticamente."
      }
    },
    {
      "@type": "Question",
      "name": "Mudar o nome legalmente altera meu número do destino?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Acrescenta uma nova camada, mas não substitui a original. Seu nome de nascimento continua sendo a base — o projeto original com o qual você chegou ao mundo. Um nome de casamento ou artístico cria sua própria energia. Muitos numerólogos calculam os dois: o nome de nascimento como energia central, e o nome atual como vibração ativa."
      }
    },
    {
      "@type": "Question",
      "name": "E se meu número do destino não parecer nada a ver comigo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Isso é mais comum do que as pessoas imaginam — especialmente antes dos 30 anos. O número do destino descreve potencial e tendências naturais, não uma personalidade já completamente formada. Se a descrição parecer estranha, vale perguntar: isso é algo que tenho reprimido, ou algo que ainda estou desenvolvendo? O que não parece ser você hoje pode ser exatamente o que está em processo de amadurecer."
      }
    },
    {
      "@type": "Question",
      "name": "Posso calcular o número do destino de outra pessoa usando o nome dela?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim, o cálculo funciona independentemente de quem seja o nome. Mas o resultado descreve as tendências e o potencial dessa pessoa — não é uma previsão do comportamento dela. Use-o como ponto de partida para curiosidade e conversa, não como veredicto final. Números descrevem padrões, não pessoas."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última atualização: março de 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>