<?php
$page_title = "Números da Sorte | Calculadora Gratuita Pessoal - Numeragic";
$page_description = "Descubra seus números da sorte personalizados com seu nome e data de nascimento. Calculadora gratuita para encontrar seu código da fortuna.";
$page_keywords = "numeros da sorte, calculadora sorte pessoal, numeros fortuna, numeros loteria, sorte numerologia, codigo fortuna";
$current_page = "home";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Números da Sorte ✨</h1>
    <p>Descubra seus números pessoais de fortuna e energia positiva</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcule seus Números da Sorte</h2>
        
        <div class="input-group">
            <label for="luckyName">Nome completo:</label>
            <input type="text" id="luckyName" placeholder="Ex: João Carlos Silva Santos" maxlength="50">
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="input-group">
                <label for="luckyDay">Dia de nascimento:</label>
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
            <p style="opacity: 0.9; font-size: 1.1em;">Use-os para decisões importantes, loteria e momentos especiais</p>
        </div>

        <div class="meaning" id="luckyMeaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>Como funcionam os Números da Sorte?</h3>
    <p>Os números da sorte são calculados combinando múltiplos aspectos da sua numerologia pessoal: seu número do destino, número da vida e padrões energéticos únicos da sua data de nascimento e nome completo.</p>
    
    <h4>Para que usar seus números da sorte?</h4>
    <ul>
        <li><strong>Loteria e jogos:</strong> Utilize seus números principais para aumentar suas chances</li>
        <li><strong>Decisões importantes:</strong> Datas para assinar contratos, mudanças, iniciar projetos</li>
        <li><strong>Escolha de endereços:</strong> Números de casa, escritório ou apartamento</li>
        <li><strong>Códigos e senhas:</strong> Números que ressoem com sua energia pessoal</li>
        <li><strong>Datas especiais:</strong> Dias para eventos importantes como casamentos ou lançamentos</li>
        <li><strong>Investimentos:</strong> Valores que se alinhem com sua vibração numerológica</li>
    </ul>
    
    <h4>Tipos de números que você receberá:</h4>
    <ul>
        <li><strong>🎯 Números Principais:</strong> Seus 5 números mais poderosos para uso geral</li>
        <li><strong>🎲 Número de Poder:</strong> Seu número mais forte para decisões cruciais</li>
        <li><strong>💰 Números de Abundância:</strong> Especiais para temas financeiros e materiais</li>
        <li><strong>❤️ Números de Harmonia:</strong> Para relacionamentos e assuntos do coração</li>
        <li><strong>🚀 Números de Ação:</strong> Para novos começos e iniciativas</li>
        <li><strong>📅 Dias Favoráveis:</strong> Dias do mês que são especialmente afortunados</li>
    </ul>
    
    <h4>Calculate sua numerologia completa:</h4>
    <p><strong>Número do Destino:</strong> Seu propósito de vida. <a href="nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Vida:</strong> Seu caminho de vida. <a href="caminho-vida" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Sua imagem exterior. <a href="numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Compatibilidade:</strong> Com outras pessoas. <a href="compatibilidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    
    <h4>💡 Dica importante:</h4>
    <p>Os números da sorte são mais efetivos quando você os usa com intenção positiva e confiança. A numerologia potencializa sua energia natural, mas sempre combinada com ação consciente e boas decisões.</p>
</aside>

<section class="card features-section">
    <h3>🔮 Explore mais ferramentas numerológicas</h3>
    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">🏢</span>
            <h4>Numerologia Empresarial</h4>
            <p>Descubra a energia numerológica da sua empresa e como ela influencia o sucesso do seu negócio.</p>
            <a href="/br/empresas" class="feature-link">Calcular empresa</a>
        </div>
        <div class="feature-card">
            <span class="feature-icon">✨</span>
            <h4>Numerologia de Nomes</h4>
            <p>Descubra a energia do seu nome completo e como ela influencia sua personalidade e destino.</p>
            <a href="nomes-pessoais" class="feature-link">Calcular agora</a>
        </div>
        <div class="feature-card">
            <span class="feature-icon">🛤️</span>
            <h4>Caminho de Vida</h4>
            <p>Calcule seu número do caminho de vida baseado na sua data de nascimento e descubra seu propósito.</p>
            <a href="caminho-vida" class="feature-link">Descobrir caminho</a>
        </div>
        <div class="feature-card">
            <span class="feature-icon">💕</span>
            <h4>Compatibilidade</h4>
            <p>Analise a compatibilidade numerológica entre você e seu parceiro, sócio ou amigo.</p>
            <a href="compatibilidade" class="feature-link">Verificar compatibilidade</a>
        </div>
    </div>
</section>



<footer class="disclaimer">
    <p><strong>📌 Importante:</strong> A numerologia é uma ferramenta de autoconhecimento e reflexão. Use-a como guia complementar junto com sua intuição e bom senso. Os números da sorte podem influenciar positivamente sua energia e confiança, mas lembre-se sempre de jogar com responsabilidade.</p>
</footer>

<!-- JavaScript para a calculadora -->
<script src="/js/lucky-numbers.js"></script>

<?php include 'includes/footer.php'; ?>