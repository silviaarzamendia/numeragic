<?php
$page_title = "🍀 Descubra Seus Números da Sorte GRÁTIS | Calculadora Pessoal 2025";
$page_description = "Descubra seus números da sorte personalizados com seu nome e data de nascimento. Calculadora gratuita para encontrar seu código da fortuna.";
$page_keywords = "numeros da sorte, calculadora sorte pessoal, numeros fortuna, sorte numerologia, codigo fortuna";
$current_page = "numeros-sorte";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Calculadora de números da Sorte ✨</h1>
    <p>Descubra seus números pessoais de sorte, fortuna e energia positiva com a calculadora Numeragic</p>
</header>
<div class="intro-section">
    <p>Seus números da sorte são frequências pessoais que ressoam especificamente com sua energia vital. Baseados em sua data de nascimento e nome, estes números têm uma conexão especial com você e podem servir como guia em decisões importantes, desde escolher datas para eventos-chave até usar números em sorteios ou simplesmente como lembrança de sua vibração pessoal única.</p>
    
    <p>Cada pessoa tem um conjunto único de números que carregam sua assinatura energética. Estes números não garantem resultados mágicos, mas muitas pessoas relatam sentir-se mais alinhadas e confiantes quando os usam conscientemente. Use nossa calculadora gratuita para descobrir seus números pessoais: aqueles que carregam sua vibração e podem acompanhá-lo como talismãs numéricos em seu caminho.</p>
</div>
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
    <p><strong>Número do Destino:</strong> Seu propósito de vida. <a href="/br/nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Vida:</strong> Seu caminho de vida. <a href="/br/caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior. <a href="/br/numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Compatibilidade:</strong> Com outras pessoas. <a href="/br/compatibilidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    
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
        <li>✅ Use-os quando você tem várias opções igualmente viáveis</li>
        <li>✅ Combine-os com planejamento real e análise profissional</li>
        <li>✅ Considere-os um fator a mais, não o fator decisivo</li>
        <li>❌ Não tome decisões importantes SOMENTE por numerologia</li>
        <li>❌ Não use números para apostar dinheiro ou jogos de azar</li>
        <li>❌ Não adie algo urgente só porque "não é seu dia"</li>
    </ul>
    
    <p style="margin-top: 20px; font-weight: 500; color: #2E86AB;">Lembre-se: os números da sorte são como uma bússola que te ajuda a navegar, mas é você quem deve caminhar. A verdadeira sorte se constrói com preparação, esforço e boas decisões.</p>
</aside>

<!-- JavaScript para a calculadora -->
<script src="/br/js/lucky-numbers.js"></script>

<?php include 'includes/footer.php'; ?>