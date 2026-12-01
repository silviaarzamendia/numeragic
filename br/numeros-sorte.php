<?php
$page_title = "Números da Sorte | Descubra seus Números Pessoais para 2026 | Numeragic";
$page_description = "Descubra seus números da sorte personalizados com seu nome e data de nascimento. Calculadora gratuita para encontrar seu código da fortuna.";
$page_keywords = "numeros da sorte, calculadora sorte pessoal, numeros fortuna, sorte numerologia, codigo fortuna";
$current_page = "numeros-sorte";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Calculadora de números da Sorte ✨</h1>
    <p>Descubra seus números pessoais de sorte, fortuna e energia positiva com a calculadora Numeragic</p>
</header>
<main class="card">
    <section class="input-section">
        <h2>Calcule seus Números da Sorte</h2>
        
        <div class="input-group">
            <label for="luckyName">Nome completo:</label>
            <input type="text" id="luckyName" placeholder="Ex: João Carlos Silva Santos" maxlength="50">
        </div>
        <div>Data de nascimento:</div>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="input-group">
                <label for="luckyDay">Dia:</label>
                <input type="number" id="luckyDay" min="1" max="31" placeholder="15">
            </div>
            <div class="input-group">
                <label for="luckyMonth">Mês:</label>
                <select id="luckyMonth">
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
                <label for="luckyYear">Ano:</label>
                <input type="number" id="luckyYear" min="1900" max="2025" placeholder="1990">
            </div>
        </div>

        <small style="color: #666; font-size: 0.9em; margin-bottom: 20px; display: block; text-align: center;">
            Seus números da sorte são calculados baseados na sua numerologia pessoal completa
        </small>
        
        <button class="btn" onclick="calculateLuckyNumbers()" type="button" aria-label="Calcular números da sorte">
            Gerar meus Números da Sorte
        </button>
    </section>

    <section id="luckyResult" class="result" aria-live="polite">
        <h2>Números da Sorte para: <span id="luckyResultName"></span></h2>
        
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; margin: 20px 0; color: white; text-align: center;">
            <h3 style="margin-bottom: 15px; color: white;">🍀 Seus Números Principais da Sorte</h3>
            <div id="mainLuckyNumbers" style="font-size: 2em; font-weight: bold; margin: 15px 0;"></div>
            <p style="opacity: 0.9; font-size: 1.1em;">Use-os para decisões pessoais e momentos especiais</p>
        </div>

        <div class="meaning" id="luckyMeaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<div class="intro-section">
    <p>No Brasil, a relação com números de sorte tem raízes culturais profundas — da Mega-Sena ao jogo do bicho, da escolha da data do casamento ao número da placa do carro. Mas há uma diferença entre escolher números por tradição ou por acaso e escolher números que genuinamente ressoam com sua energia pessoal. A numerologia traz um método para essa escolha: os números que saem do seu nome e da sua data de nascimento são sua assinatura numérica.</p>
    
    <p>Seus números da sorte numerológicos não vão garantir um prêmio na loteria — mas podem te dar uma base mais intencional para as escolhas que dependem de intuição: datas de abertura de empresa, números de conta, datas de casamento. Muitos brasileiros já escolhem esses números com algum critério pessoal; a numerologia transforma esse critério em algo sistemático. Use nossa calculadora gratuita para descobrir seus números pessoais e ver se algum já aparecia na sua vida.</p>
</div>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>O que são números da sorte na numerologia?</h3>
    <p>Os números da sorte são vibrações numéricas que estão em harmonia natural com sua energia pessoal. São calculados a partir da sua data de nascimento e nome completo, revelando quais números ressoam melhor com seu caminho de vida.</p>
    
    <p>Diferente de superstições, estes números não "garantem" nada, mas funcionam como uma bússola energética. Te ajudam a escolher datas ou momentos que fluem melhor com sua energia natural, similar a como algumas pessoas se sentem mais produtivas pela manhã e outras à noite.</p>
    
    <p>Pense neles como aliados que te acompanham nas suas decisões importantes, não como uma fórmula mágica. A verdadeira sorte sempre vem das suas ações, preparação e esforço.</p>
</aside>

<aside class="card info-section" style="margin-bottom: 30px;">
    <h3>Como funcionam os Números da Sorte?</h3>
<p>Os números da sorte são calculados combinando múltiplos aspectos da sua numerologia pessoal: seu número do destino (do seu nome), número do caminho de vida (da sua data de nascimento), e padrões energéticos únicos que surgem da combinação de ambos.</p>

<p><strong>Por exemplo:</strong> Se seu número do caminho de vida é 5 e seu número do destino é 3, seu número de poder pessoal será 8 (5+3). Este número levará sua assinatura energética e te acompanhará como um aliado nas suas decisões.</p>

<p>Depois calculamos números complementares baseados em diferentes aspectos da sua carta numerológica, criando um conjunto de 5-7 números que vibram em harmonia com você.</p>

<h4>Para que usar seus números da sorte?</h4>
<p>Use-os como guia (não como obsessão) para escolher momentos especiais:</p>
<ul>
    <li><strong>Lançamentos importantes:</strong> Escolher o dia para inaugurar seu negócio, lançar um produto ou abrir uma nova filial</li>
    <li><strong>Eventos significativos:</strong> Datas para casamentos, viagens importantes ou mudanças quando você tem flexibilidade</li>
    <li><strong>Reuniões chave:</strong> Se você pode escolher, programe aquela reunião importante em um dos seus dias favoráveis</li>
    <li><strong>Novos começos:</strong> Iniciar um curso, projeto pessoal ou mudança de vida</li>
</ul>

<p style="font-style: italic; color: #666; margin-top: 15px;"><strong>Importante:</strong> Estes números são uma ferramenta complementar. Nunca substitua o planejamento sério, a análise de mercado ou o conselho profissional por numerologia. Use-os como um fator a mais quando você tem flexibilidade nas datas.</p>

    <h4>Tipos de números que você receberá:</h4>
    <ul>
        <li><strong>🎯 Números Principais:</strong> Seus 5 números mais poderosos para uso geral</li>
        <li><strong>🎲 Número de Poder:</strong> Seu número mais forte para decisões pessoais</li>
        <li><strong>💰 Números de Abundância:</strong> Especiais para temas materiais</li>
        <li><strong>❤️ Números de Harmonia:</strong> Para relacionamentos e assuntos do coração</li>
        <li><strong>🚀 Números de Ação:</strong> Para novos começos e iniciativas</li>
        <li><strong>📅 Dias Favoráveis:</strong> Dias do mês que são especialmente afortunados</li>
    </ul>
    
    <h4>Calculate sua numerologia completa:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida. <a href="<?php echo base_url('/br/nomes-pessoais'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Vida:</strong> Seu caminho de vida. <a href="<?php echo base_url('/br/caminho-vida'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior. <a href="<?php echo base_url('/br/numero-personalidade'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Compatibilidade:</strong> Com outras pessoas. <a href="<?php echo base_url('/br/compatibilidade'); ?>" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    
    <h4>💡 Dica importante:</h4>
    <p>Os números da sorte são mais efetivos quando você os usa com intenção positiva e confiança. A numerologia potencializa sua energia natural, mas sempre combinada com ação consciente e boas decisões.</p>
</aside>

<aside class="card info-section">
    <h3>Como usar seus números de forma inteligente?</h3>
    
    <h4>📅 Para empreendedores e negócios:</h4>
    <p>Sofia tinha que escolher entre 3 datas possíveis para o lançamento da sua loja online. Todas eram viáveis do ponto de vista logístico. Consultou seus números da sorte e escolheu o dia 7 (um dos seus números principais). Fez diferença? Talvez não, mas lhe deu confiança extra nesse dia, e isso sim importa.</p>
    
    <h4>🎯 Para decisões pessoais:</h4>
    <p>Quando você tem que escolher entre opções igualmente boas, seus números podem ser o "desempate" que você precisa. Por exemplo, se você está entre duas datas para uma cirurgia programada, ou entre dois apartamentos com características similares (um no andar 3, outro no 8), seus números podem te dar aquela pequena inclinação.</p>
    
    <h4>💡 A forma correta de usá-los:</h4>
    <ul>
        <li>✅ Use-os como desempate quando já avaliou todas as variáveis racionais e ainda não consegue se decidir</li>
        <li>✅ Aplique-os para datas, escolhas estéticas ou decisões de baixo risco onde a "inclinação" pessoal conta</li>
        <li>✅ Use-os para reforçar a confiança em uma decisão que você já tomou por boas razões</li>
        <li>❌ Não os use para fugir da análise: se você ainda não fez as contas do negócio, o número da sorte não as substitui</li>
        <li>❌ Não os use em apostas, jogos de azar ou decisões financeiras de risco — não existe vantagem estatística aí</li>
        <li>❌ Não adie uma ação necessária porque "o dia não é favorável" — a oportunidade não espera pelo seu número</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: os números da sorte são como uma bússola que te ajuda a navegar, mas é você quem deve caminhar. A verdadeira sorte se constrói com preparação, esforço e boas decisões.</p>
</aside>

<!-- FAQ Números da Sorte -->
<section style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border-radius: 20px; padding: 40px; max-width: 860px; margin: 40px auto;">
    <h2 style="color: #2E86AB; font-size: 1.6em; margin-bottom: 24px;">Perguntas Frequentes sobre Números da Sorte</h2>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Os números da sorte servem para ganhar na loteria?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Não. Os números da sorte em numerologia não foram criados para prever sorteios aleatórios — esse não é o seu propósito. O valor deles está em ajudar você a identificar datas, decisões e contextos que estão em harmonia natural com sua energia pessoal. Usá-los para apostar dinheiro é tratar a numerologia como um atalho para a fortuna, o que não é. É uma ferramenta de autoconhecimento, não um sistema de jogo.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Qual é a diferença entre os números da sorte e o meu Número do Caminho de Vida?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">O Número do Caminho de Vida é um único número calculado apenas com sua data de nascimento — representa sua trajetória essencial ao longo da vida. Os números da sorte são um conjunto mais amplo (5 a 7 números) calculados a partir da combinação da data de nascimento <strong>e</strong> do nome completo, capturando tanto seu caminho quanto a assinatura energética da sua identidade. Pense no Caminho de Vida como a estrada; os números da sorte são as condições que tornam sua jornada mais alinhada.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Por que recebo vários números da sorte em vez de apenas um?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Porque números diferentes ressoam com áreas diferentes da vida. Alguns números do seu conjunto se conectam especialmente com novos começos e ação, outros com relacionamentos e harmonia, outros com decisões materiais. Ter um conjunto, e não um único "número mágico", reflete que você é uma pessoa multidimensional — não apenas um tipo de energia.</p>
    </details>

    <details style="border-bottom: 1px solid #e2e8f0; padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Os números da sorte mudam com o tempo?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">Seus números da sorte centrais — baseados na sua data de nascimento e nome completo — permanecem estáveis ao longo da vida, já que esses dados não mudam. O que se transforma são os <strong>ciclos do ano pessoal</strong>, que criam janelas temporárias onde certos números ganham um peso extra durante um ano ou período específico. Os números estáveis são sua base; os ciclos são o ritmo que se sobrepõe a ela.</p>
    </details>

    <details style="padding: 16px 0;">
        <summary style="font-weight: 600; color: #2d3748; cursor: pointer; font-size: 1.05em;">Como usar os números da sorte no dia a dia sem criar uma dependência?</summary>
        <p style="color: #4a5568; margin-top: 12px; line-height: 1.7;">A abordagem mais saudável é usá-los como um desempate suave, não como um manual de regras. Quando você tem duas opções igualmente válidas — datas, endereços, momentos — e uma delas está alinhada com seus números, isso pode trazer confiança e intencionalidade extras. O que evitar: deixar de fazer algo necessário porque "hoje não é o meu dia", ou tomar decisões importantes exclusivamente com base na numerologia. Os números apoiam sua clareza; eles não a substituem.</p>
    </details>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Os números da sorte servem para ganhar na loteria?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não. Os números da sorte em numerologia não foram criados para prever sorteios aleatórios. O valor deles está em ajudar você a identificar datas, decisões e contextos que estão em harmonia natural com sua energia pessoal. É uma ferramenta de autoconhecimento, não um sistema de jogo."
      }
    },
    {
      "@type": "Question",
      "name": "Qual é a diferença entre os números da sorte e o meu Número do Caminho de Vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "O Número do Caminho de Vida é um único número calculado apenas com sua data de nascimento. Os números da sorte são um conjunto mais amplo calculados a partir da combinação da data de nascimento e do nome completo. Pense no Caminho de Vida como a estrada; os números da sorte são as condições que tornam sua jornada mais alinhada."
      }
    },
    {
      "@type": "Question",
      "name": "Por que recebo vários números da sorte em vez de apenas um?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Porque números diferentes ressoam com áreas diferentes da vida. Alguns se conectam com novos começos e ação, outros com relacionamentos e harmonia, outros com decisões materiais. Ter um conjunto reflete que você é uma pessoa multidimensional — não apenas um tipo de energia."
      }
    },
    {
      "@type": "Question",
      "name": "Os números da sorte mudam com o tempo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Seus números da sorte centrais permanecem estáveis ao longo da vida, já que sua data de nascimento e nome não mudam. O que se transforma são os ciclos do ano pessoal, que criam janelas temporárias onde certos números ganham um peso extra durante um período específico."
      }
    },
    {
      "@type": "Question",
      "name": "Como usar os números da sorte no dia a dia sem criar uma dependência?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Use-os como um desempate suave, não como um manual de regras. Quando você tem duas opções igualmente válidas e uma delas está alinhada com seus números, isso pode trazer confiança extra. Evite deixar de fazer algo necessário porque hoje não é o seu dia, ou tomar decisões importantes exclusivamente com base na numerologia."
      }
    }
  ]
}
</script>

<!-- JavaScript para a calculadora -->
<script src="<?php echo asset("br/js/lucky-numbers.js"); ?>"></script>

<p style="font-size: 0.78em; color: rgba(255,255,255,0.7); margin: 16px 0 4px; text-align: center;">Última atualização: março de 2026</p>

<?php include 'includes/footer.php'; ?>