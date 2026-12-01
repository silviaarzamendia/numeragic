<?php
$page_title = "Compatibilidade Numerológica | Descubra se Vocês São Feitos um para o Outro | Numeragic";
$page_description = "Descubra a compatibilidade numerológica entre duas pessoas. Análise detalhada de relacionamentos, sociedades e vínculos segundo a numerologia.";
$page_keywords = "compatibilidade numerologia, números compatíveis, relacionamentos numerologia, compatibilidade casal numerologia, sócios numerologia, análise relacionamentos";
$current_page = "compatibilidade";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Compatibilidade Numerológica ✨</h1>
    <p>Descubra a compatibilidade entre dois números e seu potencial de relacionamento</p>
</header>
<main class="card">
    <section class="input-section">
        <h2>Calcule a Compatibilidade</h2>
        
        <div class="compatibility-inputs">
            <div class="person-input">
                <h3 style="color: #667eea; margin-bottom: 15px;">💕 Primeira Pessoa</h3>
                <div class="input-group">
                    <label for="person1Name">Nome:</label>
                    <input type="text" id="person1Name" placeholder="Ex: João Silva" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person1Type">Tipo de cálculo:</label>
                    <select id="person1Type">
                        <option value="destino">Número do Destino (nome completo)</option>
                        <option value="vida">Número da Vida (data nascimento)</option>
                        <option value="personalidade">Número da Personalidade (consoantes)</option>
                    </select>
                </div>
                <div id="person1DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person1Day">Dia:</label>
                        <input type="number" id="person1Day" min="1" max="31" placeholder="15">
                    </div>
                    <div class="input-group">
                        <label for="person1Month">Mês:</label>
                        <select id="person1Month">
                            <option value="">Mês</option>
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
                        <label for="person1Year">Ano:</label>
                        <input type="number" id="person1Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
            
            <div class="person-input">
                <h3 style="color: #764ba2; margin-bottom: 15px;">💕 Segunda Pessoa</h3>
                <div class="input-group">
                    <label for="person2Name">Nome:</label>
                    <input type="text" id="person2Name" placeholder="Ex: Maria Santos" maxlength="60">
                </div>
                <div class="input-group">
                    <label for="person2Type">Tipo de cálculo:</label>
                    <select id="person2Type">
                        <option value="destino">Número do Destino (nome completo)</option>
                        <option value="vida">Número da Vida (data nascimento)</option>
                        <option value="personalidade">Número da Personalidade (consoantes)</option>
                    </select>
                </div>
                <div id="person2DateFields" style="display: none;">
                    <div class="input-group">
                        <label for="person2Day">Dia:</label>
                        <input type="number" id="person2Day" min="1" max="31" placeholder="20">
                    </div>
                    <div class="input-group">
                        <label for="person2Month">Mês:</label>
                        <select id="person2Month">
                            <option value="">Mês</option>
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
                        <label for="person2Year">Ano:</label>
                        <input type="number" id="person2Year" min="1900" max="2025" placeholder="1985">
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <button class="btn" onclick="calculateCompatibility()" type="button" aria-label="Calcular compatibilidade numerológica">
                Calcular Compatibilidade
            </button>
        </div>
    </section>

    <section id="compatibilityResult" class="result" aria-live="polite">
        <h2>Compatibilidade entre: <span id="compatibilityNames"></span></h2>
        <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin: 20px 0;">
            <div style="text-align: center;">
                <div class="number-display" id="number1Display" style="color: #667eea; font-size: 3em;"></div>
                <p id="person1Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
            <div style="font-size: 2em; color: #e53e3e;">💕</div>
            <div style="text-align: center;">
                <div class="number-display" id="number2Display" style="color: #764ba2; font-size: 3em;"></div>
                <p id="person2Info" style="color: #4a5568; font-weight: 600;"></p>
            </div>
        </div>
        
        <div class="meaning" id="compatibilityMeaning">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<div class="intro-section">
    <p>Caetano Veloso e Paula Lavigne têm uma diferença de 18 anos e energias numerológicas que se complementam em maneiras que poucos esperariam: onde um é impulso criativo, o outro é ancoragem. No Brasil, onde relações afetivas e parcerias profissionais muitas vezes se misturam — sócios que são amigos, famílias que são empresas — entender a dinâmica numérica entre duas pessoas vai além do casal romântico.</p>
    
    <p>A compatibilidade numerológica brasileira tem uma dimensão extra: em uma cultura tão diversa e relacional, entender as energias complementares ajuda não só nos relacionamentos amorosos, mas nas sociedades comerciais, nas amizades de longa data e nas dinâmicas familiares. Use nossa calculadora gratuita para descobrir como dois números interagem — e o que isso revela sobre a química entre vocês.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Como funciona a compatibilidade numerológica?</h3>
    <p>A compatibilidade numerológica se baseia em como as energias de diferentes números interagem entre si. Alguns números se complementam naturalmente porque suas energias fluem na mesma direção, enquanto outros criam fricção porque representam abordagens de vida muito diferentes.</p>
    
    <p>Por exemplo, o número 1 (independente, líder) e o número 2 (colaborativo, sensível) têm energias opostas que podem se complementar maravilhosamente (o 1 toma decisões, o 2 traz harmonia) ou entrar em conflito constantemente (o 1 quer controle, o 2 precisa de consulta). O resultado depende da consciência e vontade de ambas as pessoas.</p>
    
    <p>A numerologia não prevê se um relacionamento "funcionará" ou não, mas revela as dinâmicas naturais que emergirão entre duas pessoas. É como um mapa que mostra o terreno: alguns caminhos são mais fáceis de percorrer, mas qualquer caminho pode ser transitado com o esforço adequado.</p>
    
    <p style="font-weight: 500; color: #2E86AB; margin-top: 15px;">Importante: Você pode calcular compatibilidade usando diferentes números (Destino, Caminho de Vida, Personalidade) e cada um revelará um aspecto diferente do relacionamento. O número do Destino mostra compatibilidade de propósito, o do Caminho de Vida mostra compatibilidade de jornada, e o da Personalidade mostra compatibilidade social.</p>
</aside>
<aside class="card info-section"style="margin-bottom: 30px;">
    <h3>O que é a Compatibilidade Numerológica?</h3>
    <p>A compatibilidade numerológica analisa como diferentes números interagem entre si, revelando o potencial de harmonia, desafios e complementaridade em qualquer tipo de relacionamento.</p>
    
    <h4>Tipos de relacionamentos que você pode analisar:</h4>
    <ul>
        <li><strong>Casais românticos:</strong> Compatibilidade amorosa e potencial de relacionamento duradouro</li>
        <li><strong>Sócios comerciais:</strong> Como funcionariam juntos em um negócio ou projeto</li>
        <li><strong>Amizades:</strong> Nível de compreensão mútua e afinidade natural</li>
        <li><strong>Relacionamentos familiares:</strong> Dinâmicas entre pais e filhos, irmãos, etc.</li>
        <li><strong>Equipes de trabalho:</strong> Colaboração profissional e sinergia no trabalho</li>
        <li><strong>Empresas associadas:</strong> Compatibilidade entre marcas ou organizações</li>
    </ul>
    
    <h4>Níveis de compatibilidade:</h4>
    <ul>
        <li><strong>🔥 Excelente (90-100%):</strong> Harmonia natural, compreensão intuitiva</li>
        <li><strong>💚 Muito boa (75-89%):</strong> Grande potencial com pequenos ajustes</li>
        <li><strong>👍 Boa (60-74%):</strong> Compatível com esforço mútuo</li>
        <li><strong>⚖️ Moderada (45-59%):</strong> Requer trabalho e compreensão</li>
        <li><strong>⚠️ Desafiadora (30-44%):</strong> Possível com muito esforço e paciência</li>
        <li><strong>❌ Difícil (0-29%):</strong> Grandes diferenças que requerem transformação</li>
    </ul>
    
    <h4>Calcule todos os seus números:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida (nome completo). <a href="nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Vida:</strong> Seu caminho de vida (data de nascimento). <a href="caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior (consoantes do nome). <a href="numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Numerologia Empresarial:</strong> Energia de marcas e empresas. <a href="empresas" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
</aside>

<aside class="card info-section" style="margin-top: 30px; margin-bottom: 30px; background: #fff5f5;">
    <h3>Além da porcentagem: entendendo a compatibilidade real</h3>
    
    <h4>⚠️ Baixa compatibilidade NÃO significa que devem se separar:</h4>
    <p>Uma porcentagem baixa simplesmente indica que vocês têm diferentes formas naturais de ver o mundo. Isso pode gerar fricção, mas também crescimento mútuo. Muitos casais bem-sucedidos têm baixa compatibilidade numerológica porque aprendem a valorizar e respeitar suas diferenças.</p>
    
    <h4>✨ Alta compatibilidade NÃO garante um relacionamento perfeito:</h4>
    <p>Duas pessoas com 95% de compatibilidade ainda precisam de comunicação, esforço e compromisso. Alta compatibilidade significa que "falam a mesma língua" naturalmente, mas ainda assim devem escolher se ouvir, resolver conflitos e crescer juntos.</p>
    
    <h4>💪 O fator mais importante: vontade consciente</h4>
    <p>A compatibilidade numerológica é como ter o vento a favor ou contra você. Com vento a favor (alta compatibilidade) a viagem é mais fácil, mas você ainda precisa navegar. Contra o vento (baixa compatibilidade) a viagem é mais desafiadora, mas muitos navegadores experientes preferem esses desafios porque os fazem crescer.</p>
    
    <p style="font-weight: 500; color: #A23B72; margin-top: 15px;">A pergunta não é "somos compatíveis?" mas "estamos dispostos a trabalhar com nossas diferenças (ou semelhanças) para construir algo lindo juntos?"</p>
</aside>
<aside class="card info-section">
    <h3>Como usar a compatibilidade numerológica de forma saudável?</h3>
    
    <h4>✅ Use-a PARA:</h4>
    <ul>
        <li><strong>Entender estilos relacionais:</strong> Por que você processa conflitos de forma diferente do seu parceiro tem menos a ver com defeitos e mais com energias distintas</li>
        <li><strong>Antecipar atritos:</strong> Saber que seus números colidem em certo território (ex.: independência vs. necessidade de união) permite se preparar antes que exploda</li>
        <li><strong>Reconhecer o que o outro traz:</strong> Cada número tem pontos fortes; a compatibilidade também revela por que essa pessoa é complementar, não apenas diferente</li>
        <li><strong>Melhorar como você se comunica:</strong> Nem todos processam igual nem precisam das mesmas coisas — isso te dá vocabulário para pedir o que precisa</li>
    </ul>

    <h4>❌ NÃO a use PARA:</h4>
    <ul>
        <li><strong>Decidir o futuro de um relacionamento:</strong> Uma porcentagem baixa não condena nada; uma alta não garante nada</li>
        <li><strong>Filtrar pessoas antes de conhecê-las:</strong> O número descreve energia, não caráter nem valores</li>
        <li><strong>Justificar falta de esforço:</strong> "Somos incompatíveis por causa dos nossos números" é uma forma de não se responsabilizar</li>
        <li><strong>Gerar ansiedade sobre um relacionamento que funciona:</strong> Se você está bem, nenhuma porcentagem deveria te assustar</li>
        <li><strong>Tomar decisões unilaterais:</strong> A numerologia não é argumento em uma conversa de casal — é ferramenta pessoal</li>
    </ul>

    <h4>🌟 A abordagem saudável:</h4>
    <p>Use a compatibilidade numerológica como uma linguagem para entender melhor seu parceiro, não como um veredicto sobre o seu relacionamento. É uma ferramenta para compreensão, não para decisão.</p>

    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: os melhores relacionamentos não são os que têm alta compatibilidade numerológica, mas os que têm compatibilidade de valores, respeito mútuo e disposição de crescer juntos. Os números mostram apenas o estilo, não o amor.</p>
</aside>

<!-- FAQ Compatibilidade -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Perguntas frequentes sobre compatibilidade numerológica</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Posso calcular a compatibilidade usando os três tipos de número, ou devo escolher só um?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Pode — e é mais rico usar os três. O <strong>Número do Destino</strong> mostra se vocês compartilham propósito e direção de vida; o <strong>Número do Caminho de Vida</strong> revela como as jornadas essenciais e os instintos de cada um se alinham; o <strong>Número da Personalidade</strong> reflete como cada pessoa se apresenta socialmente e como se percebem mutuamente no dia a dia. Um casal pode ter alta compatibilidade de Destino e baixa de Personalidade — o que explica sentir uma compreensão profunda no plano essencial enquanto ainda entram em conflito nas interações cotidianas.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">A compatibilidade numerológica se aplica a sociedades empresariais também?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sim, e muitas vezes é mais útil nesse contexto do que no romântico. Em uma sociedade comercial, as diferenças de energia se expressam no estilo de tomar decisões, no ritmo de trabalho e na tolerância ao risco. Saber que um sócio é número 1 (visão, autonomia, iniciativa) e o outro é número 6 (responsabilidade, cuidado, construção coletiva) não prevê o resultado do negócio — mas ajuda a entender de onde virão os atritos, e a desenhar papéis que aproveitem essas diferenças em vez de deixá-las se tornarem fonte de conflito.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">O que significa quando duas pessoas têm o mesmo número?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Ter o mesmo número não garante harmonia perfeita — e tampouco complica as coisas. Duas pessoas com o mesmo número compartilham uma linguagem energética similar: tendem a perceber as situações de forma parecida, o que pode gerar compreensão natural ou, ao contrário, competição e pouca complementaridade. Dois 1s, por exemplo, podem se inspirar mutuamente ou entrar em conflito pelo controle e pela liderança. O resultado depende mais de como cada pessoa trabalhou o lado sombra do seu próprio número do que do número em si.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Como se interpreta a compatibilidade entre pais e filhos?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">A compatibilidade entre pais e filhos é especialmente útil para entender padrões de comunicação e necessidades energéticas distintas — sem o peso do "será que funcionamos juntos?" que existe nos contextos românticos. Um pai com número 8 (estrutura, conquista, resultados) pode ter dificuldade de se conectar com um filho número 7 (introspecção, mundo interior, necessidade de espaço para processar) se interpretar o silêncio como desinteresse. A numerologia aqui não é diagnóstico — é um vocabulário para reconhecer que pessoas que se amam podem ter formas genuinamente diferentes de vivenciar o mundo.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">O resultado muda se eu usar o nome de nascimento ou o nome que uso atualmente?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Sim, e a diferença pode ser informativa. O nome de nascimento carrega a energia da origem e do propósito mais profundo. O nome que você usa no dia a dia — incluindo apelidos ou nome alterado legalmente — reflete a identidade que você projeta ativamente no presente. Para compatibilidade cotidiana e social, o nome atual tende a ser mais relevante. Para uma leitura mais essencial, o nome de nascimento adiciona uma camada mais profunda. Na dúvida, calcule os dois e compare.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Posso calcular a compatibilidade usando os três tipos de número, ou devo escolher só um?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Pode usar os três, e é mais rico assim. O Número do Destino mostra compatibilidade de propósito; o Número do Caminho de Vida revela como as jornadas essenciais se alinham; o Número da Personalidade reflete como se percebem mutuamente no dia a dia. Um casal pode ter alta compatibilidade de Destino e baixa de Personalidade, o que explica compreensão profunda no plano essencial com conflitos nas interações cotidianas."
      }
    },
    {
      "@type": "Question",
      "name": "A compatibilidade numerológica se aplica a sociedades empresariais também?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim, e muitas vezes é mais útil nesse contexto do que no romântico. As diferenças de energia entre sócios se expressam no estilo de tomar decisões, ritmo de trabalho e tolerância ao risco. A numerologia ajuda a entender de onde virão os atritos e a desenhar papéis que aproveitem essas diferenças."
      }
    },
    {
      "@type": "Question",
      "name": "O que significa quando duas pessoas têm o mesmo número?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Ter o mesmo número não garante harmonia perfeita. Duas pessoas com o mesmo número compartilham uma linguagem energética similar, o que pode gerar compreensão natural ou competição e pouca complementaridade. O resultado depende mais de como cada pessoa trabalhou o lado sombra do seu próprio número."
      }
    },
    {
      "@type": "Question",
      "name": "Como se interpreta a compatibilidade entre pais e filhos?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "É especialmente útil para entender padrões de comunicação e necessidades energéticas distintas. A numerologia aqui não é diagnóstico — é um vocabulário para reconhecer que pessoas que se amam podem ter formas genuinamente diferentes de vivenciar o mundo."
      }
    },
    {
      "@type": "Question",
      "name": "O resultado muda se eu usar o nome de nascimento ou o nome que uso atualmente?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim. O nome de nascimento carrega a energia da origem e do propósito mais profundo. O nome atual reflete a identidade que você projeta no presente. Para compatibilidade cotidiana o nome atual tende a ser mais relevante; para uma leitura mais essencial, o nome de nascimento adiciona uma camada mais profunda."
      }
    }
  ]
}
</script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última atualização: março de 2026</p>

<?php include 'includes/footer.php'; ?>

<script src="<?php echo asset("br/js/compatibility.js"); ?>"></script>
</body>
</html>