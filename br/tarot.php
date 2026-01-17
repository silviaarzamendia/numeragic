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
    <div class="intro-section">
        <p>O Tarot Rider-Waite é o baralho mais popular e estudado do mundo, criado em 1909 por Arthur Edward Waite e a artista Pamela Colman Smith. Suas 78 cartas combinam simbolismo universal, psicologia profunda e sabedoria ancestral para oferecer perspectivas sobre situações presentes, padrões inconscientes e caminhos possíveis. Cada carta funciona como um espelho que reflete aspectos de sua vida que talvez você não tenha visto conscientemente.</p>
        
        <p>O tarot não prevê um futuro fixo, mas ilumina as energias presentes em sua vida e ajuda a tomar decisões mais conscientes. Grandes pensadores como Carl Jung reconheceram o valor do tarot como ferramenta de introspecção e autoconhecimento. Use nosso guia completo para explorar o significado de cada carta e descobrir como o tarot pode servir como bússola em seu caminho de crescimento pessoal.</p>
    </div>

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
        <li><strong>Autoconhecimento:</strong> Explorar suas emoções, medos e esperanças de diferentes ângulos</li>
        <li><strong>Reflexão profunda:</strong> Quando você precisa pensar sobre uma situação complexa e quer novas perspectivas</li>
        <li><strong>Explorar opções:</strong> Ver diferentes caminhos possíveis e suas consequências potenciais</li>
        <li><strong>Validar intuição:</strong> Quando você sente algo mas não sabe como expressar, o Tarot pode te dar a linguagem</li>
        <li><strong>Diário criativo:</strong> Usar as cartas como prompts para escrever e processar experiências</li>
    </ul>
    
    <h4>❌ NÃO o use PARA:</h4>
    <ul>
        <li><strong>Tomar decisões médicas:</strong> "Devo fazer a cirurgia?" - consulte médicos, não o Tarot</li>
        <li><strong>Decisões legais ou financeiras importantes:</strong> Use profissionais qualificados para esses assuntos</li>
        <li><strong>Evitar responsabilidade:</strong> "O Tarot disse que..." não é desculpa para suas decisões</li>
        <li><strong>Obsessionar-se:</strong> Se você consulta as cartas 10 vezes ao dia sobre a mesma coisa, é ansiedade, não espiritualidade</li>
        <li><strong>Manipular outros:</strong> "As cartas dizem que você deve..." é manipulação, não orientação</li>
        <li><strong>Substituir terapia:</strong> O Tarot pode complementar o autoconhecimento, mas não substitui ajuda profissional</li>
    </ul>
    
    <h4>🔮 A abordagem saudável:</h4>
    <p>Trate o Tarot como um conselheiro sábio que te faz perguntas importantes, não como um ditador que dá ordens. As cartas mostram possibilidades, não certezas. Seu livre arbítrio, ações e decisões sempre são mais poderosos que qualquer carta.</p>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: o melhor uso do Tarot é quando te ajuda a pensar mais profundamente sobre sua vida, não quando te diz o que pensar. Use-o como uma lanterna que ilumina caminhos, não como um GPS que elimina sua capacidade de escolher.</p>
</aside>


<?php include 'includes/footer.php'; ?>

<script src="js/tarot.js"></script>