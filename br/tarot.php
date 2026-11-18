<?php
$page_title = "Guia de Tarot | Significados Completos das Cartas Rider-Waite | Numeragic";
$page_description = "Descubra o significado de cada carta do Tarot Rider-Waite. Guia completo com interpretações, carta do dia e busca rápida. Ideal para iniciantes!";
$page_keywords = "tarot rider waite, significado cartas tarot, carta do dia, guia tarot iniciantes, tarot gratis, arcanos maiores menores";
$current_page = "tarot";

include 'includes/header.php';
?>
<link rel="stylesheet" href="<?php echo base_url('/css/tarot.css?v=1.5'); ?>">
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

    <div class="intro-section">
        <p>No Brasil, o tarot nunca foi apenas uma prática importada da Europa — foi incorporado e transformado por uma das culturas espirituais mais ricas do mundo. A convivência do tarot com o espiritismo kardecista, com as tradições dos orixás e com a umbanda criou no Brasil um tipo de leitura que é simultaneamente analítica e intuitiva, pessoal e transpessoal. Não é casual que o Brasil seja um dos países com mais leitores de tarot per capita no mundo.</p>
        
        <p>O Tarot Rider-Waite, com suas 78 cartas de simbolismo universal, funciona especialmente bem na tradição brasileira porque faz o que os brasileiros sempre souberam fazer: combinar o visível com o invisível, o racional com o sensível, a análise com a intuição. Cada carta é um espelho — e às vezes o que esse espelho mostra é exatamente o que você sabia, mas ainda não estava pronto para ver. Use nosso guia completo para explorar cada carta e descobrir o que o tarot pode revelar sobre o seu momento atual.</p>
</div>

    <aside class="card info-section" style="margin-bottom: 30px;">
    <h3>O que é o Tarot e como funciona?</h3>
    <p>O Tarot é um sistema de 78 cartas ilustradas que é usado como ferramenta de reflexão e autoconhecimento há séculos. Embora muitos o associem com "adivinhar o futuro," seu verdadeiro valor está em te ajudar a explorar sua situação atual de diferentes perspectivas.</p>
    
    <p>Cada carta do Tarot representa arquétipos universais - padrões de experiência humana que todos reconhecemos: o início de uma jornada (O Louco), o amor (Os Enamorados), os desafios (A Torre). Quando você consulta o Tarot, as cartas agem como um espelho que reflete aspectos da sua situação que talvez você não havia considerado conscientemente.</p>
    
    <p>Não se trata de magia ou poderes sobrenaturais, mas de usar símbolos para ativar sua intuição e pensamento reflexivo. É similar a como um bom livro ou filme pode fazer você ver sua vida de maneira diferente - o Tarot simplesmente usa imagens em vez de palavras.</p>
    
    <p style="font-weight: 500; color: #2E86AB; margin-top: 15px;">O Tarot não prevê um futuro fixo e inevitável. Em vez disso, te mostra possíveis caminhos baseados na sua situação atual, lembrando-te que você sempre tem o poder de escolher e mudar sua direção.</p>
</aside>
    <!-- Informação Adicional -->
    <aside class="card info-section">
        <h3>🃏 Sobre o Tarot Rider-Waite</h3>
<p>O Tarot Rider-Waite Smith é o baralho mais popular e reconhecido mundialmente. Criado em 1909 por Arthur Edward Waite com ilustrações de Pamela Colman Smith, revolucionou o mundo do Tarot ao ser o primeiro baralho a ilustrar cenas completas em todas as cartas dos Arcanos Menores, não apenas nos Arcanos Maiores.</p>

<p>Esta inovação tornou o Tarot muito mais acessível para iniciantes, já que cada carta conta uma história visual clara. Por exemplo, no Três de Espadas, você vê literalmente um coração atravessado por três espadas - a imagem comunica dor emocional de maneira imediata, sem precisar memorizar significados abstratos.</p>

<p><strong>Por que é tão popular?</strong> Seu simbolismo é rico mas não avassalador, suas imagens são memoráveis, e a maioria dos livros e recursos de Tarot modernos se baseiam neste sistema. Se você aprender Rider-Waite, poderá trabalhar com 80% dos baralhos disponíveis no mercado.</p>
        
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

    <aside class="card info-section">
    <h3>Como usar o Tarot de forma responsável e ética?</h3>
    
    <h4>✅ Use-o PARA:</h4>
    <ul>
        <li><strong>Fazer perguntas que você evita:</strong> Uma carta pode nomear algo que você sabe mas ainda não quer ver</li>
        <li><strong>Explorar cenários:</strong> Não como previsão do que vai acontecer, mas como mapa do que poderia acontecer se você continuar na mesma direção</li>
        <li><strong>Processar emoções difusas:</strong> Quando algo te pesa mas você não consegue nomeá-lo, o Tarot pode te dar a linguagem</li>
        <li><strong>Pausar e refletir:</strong> Em momentos de decisão, antes de agir por impulso</li>
        <li><strong>Escrita e criatividade:</strong> Usar as cartas como ponto de partida para explorar narrativas próprias</li>
    </ul>

    <h4>❌ NÃO o use PARA:</h4>
    <ul>
        <li><strong>Decisões de saúde:</strong> Para isso existem médicos — o Tarot não diagnostica nem trata</li>
        <li><strong>Substituir análise legal ou financeira:</strong> Uma carta não substitui um contador nem um advogado</li>
        <li><strong>Delegar sua responsabilidade:</strong> "As cartas disseram que..." não é argumento para uma decisão que você tomou</li>
        <li><strong>Consultar em loop sobre a mesma coisa:</strong> Isso é ansiedade disfarçada de espiritualidade — o Tarot não muda porque você pergunta dez vezes</li>
        <li><strong>Influenciar decisões alheias:</strong> Usar o Tarot para convencer alguém de algo é manipulação, não orientação</li>
    </ul>

    <h4>🔮 A abordagem saudável:</h4>
    <p>Trate o Tarot como um espelho que te devolve perguntas, não como um oráculo que te dá respostas. As cartas mostram possibilidades, não certezas. Seu livre-arbítrio, ações e decisões são sempre mais poderosos do que qualquer carta.</p>

    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: o melhor uso do Tarot é quando ele te ajuda a pensar com mais honestidade sobre a sua vida, não quando você evita pensar delegando isso a ele. Use-o como uma pergunta aberta, não como uma resposta fechada.</p>
</aside>

<!-- FAQ Tarot -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Perguntas Frequentes sobre Tarot</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Qual carta do tarot me representa?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Existe um conceito chamado <strong>carta natal</strong> ou carta de nascimento: obtém-se somando os dígitos da sua data de nascimento até chegar a um número entre 1 e 22 (os arcanos maiores). Por exemplo, se você nasceu em 15/04/1990, some 1+5+0+4+1+9+9+0 = 29, depois 2+9 = 11, que corresponde à carta A Justiça. Essa carta não "prediz" nada — reflete energias e padrões com os quais você tende a se identificar ao longo da vida.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">É preciso ter um "dom especial" para ler o tarot?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Não. O tarot é uma linguagem simbólica que qualquer pessoa pode aprender. Assim como um dicionário não exige telepatia para ser consultado, o tarot funciona como um sistema de imagens arquetípicas que dialogam com a intuição de quem interpreta. A prática constante, a observação honesta e a vontade de se conhecer melhor são as únicas "qualidades" necessárias.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">O que significa uma carta sair invertida?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Uma carta invertida (upside down) não significa necessariamente algo negativo. A interpretação mais útil é que a energia dessa carta está <strong>bloqueada, interiorizada ou em processo de integração</strong>. Por exemplo, A Estrela invertida pode indicar que a esperança existe, mas ainda não conseguiu se expressar plenamente. Essa leitura convida à reflexão, não ao alarmismo.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Com que frequência é recomendável consultar o tarot sobre o mesmo assunto?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Uma boa prática é <strong>não repetir a mesma pergunta em menos de um mês</strong>, a menos que a situação tenha mudado significativamente. Consultar repetidamente sobre o mesmo tema tende a gerar ansiedade e interpretações contraditórias. O tarot funciona melhor como ferramenta de reflexão periódica — não como oráculo a ser interrogado diariamente sobre as mesmas dúvidas.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Qual é a diferença entre o tarot e as cartas de oráculo?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">O tarot tem uma estrutura fixa: 78 cartas divididas em arcanos maiores (22) e menores (56), com um sistema simbólico reconhecível. As cartas de oráculo são <strong>sistemas abertos</strong>, sem estrutura padronizada — cada baralho tem seu próprio número de cartas, tema e simbologia. O tarot oferece profundidade estrutural; o oráculo oferece flexibilidade temática. Nenhum é superior: dependem do estilo e da afinidade de quem consulta.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Qual carta do tarot me representa?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Existe um conceito chamado carta natal ou carta de nascimento: obtém-se somando os dígitos da sua data de nascimento até chegar a um número entre 1 e 22 (os arcanos maiores). Essa carta reflete energias e padrões com os quais você tende a se identificar ao longo da vida."
      }
    },
    {
      "@type": "Question",
      "name": "É preciso ter um dom especial para ler o tarot?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não. O tarot é uma linguagem simbólica que qualquer pessoa pode aprender. A prática constante, a observação honesta e a vontade de se conhecer melhor são as únicas qualidades necessárias."
      }
    },
    {
      "@type": "Question",
      "name": "O que significa uma carta sair invertida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Uma carta invertida não significa necessariamente algo negativo. A interpretação mais útil é que a energia dessa carta está bloqueada, interiorizada ou em processo de integração. Essa leitura convida à reflexão, não ao alarmismo."
      }
    },
    {
      "@type": "Question",
      "name": "Com que frequência é recomendável consultar o tarot sobre o mesmo assunto?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Uma boa prática é não repetir a mesma pergunta em menos de um mês, a menos que a situação tenha mudado significativamente. O tarot funciona melhor como ferramenta de reflexão periódica."
      }
    },
    {
      "@type": "Question",
      "name": "Qual é a diferença entre o tarot e as cartas de oráculo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "O tarot tem uma estrutura fixa: 78 cartas divididas em arcanos maiores (22) e menores (56). As cartas de oráculo são sistemas abertos, sem estrutura padronizada — cada baralho tem seu próprio número de cartas, tema e simbologia."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última atualização: março de 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="js/tarot.js"></script>