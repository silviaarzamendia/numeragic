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

<aside class="card info-section">
    <h3>O que é o Número do Caminho de Vida?</h3>
    <p>O número do caminho de vida, também conhecido como número da vida, é o número mais importante na sua carta numerológica. É calculado somando todos os dígitos da sua data de nascimento completa e representa o caminho principal que percorrerá nesta vida.</p>
    
    <h4>Como é calculado?</h4>
    <p>São somados o dia, mês e ano do seu nascimento separadamente, depois são somados estes resultados até obter um único dígito (exceto 11, 22 e 33).</p>
    <p><strong>Exemplo:</strong> Se nasceu em 15/07/1985:</p>
    <ul style="list-style: decimal; margin-left: 20px;">
        <li>Dia: 1 + 5 = 6</li>
        <li>Mês: 7</li>
        <li>Ano: 1 + 9 + 8 + 5 = 23 → 2 + 3 = 5</li>
        <li>Total: 6 + 7 + 5 = 18 → 1 + 8 = 9</li>
    </ul>
    
    <h4>O que revela seu número do caminho de vida:</h4>
    <ul>
        <li><strong>Caminho principal:</strong> A direção geral que sua vida tomará</li>
        <li><strong>Lições importantes:</strong> Os aprendizados-chave que deve dominar</li>
        <li><strong>Desafios recorrentes:</strong> Obstáculos que aparecerão para seu crescimento</li>
        <li><strong>Oportunidades:</strong> As melhores formas de alcançar o sucesso</li>
        <li><strong>Evolução espiritual:</strong> Como crescerá no nível da alma</li>
        <li><strong>Talentos naturais:</strong> Habilidades que trouxe para este caminho</li>
    </ul>
    
    <h4>🇧🇷 Contexto brasileiro:</h4>
    <p>No Brasil, o caminho de vida ganha significados especiais considerando nossa rica diversidade cultural e espiritual. Muitos brasileiros encontram conexões profundas entre sua numerologia e tradições como:</p>
    <ul>
        <li><strong>Sincretismo religioso:</strong> Integração de diferentes crenças espirituais</li>
        <li><strong>Cultura familiar forte:</strong> Importância dos laços familiares e comunitários</li>
        <li><strong>Espírito resiliente:</strong> Capacidade de superar desafios com otimismo</li>
        <li><strong>Criatividade natural:</strong> Expressão através de arte, música e festividades</li>
    </ul>
    
    <h4>Outros números importantes:</h4>
    <p><strong>Número do Destino:</strong> Baseado no seu nome completo e mostra seu propósito. <a href="/br/nomes-pessoais" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Número da Personalidade:</strong> Baseado nas consoantes do seu nome. <a href="/br/numero-personalidade" style="color: #667eea; text-decoration: underline;">→ Calcular aqui</a></p>
    <p><strong>Compatibilidade:</strong> Como se relaciona com outros números. <a href="/br/compatibilidade" style="color: #667eea; text-decoration: underline;">→ Verificar aqui</a></p>
</aside>

<section class="card cta-section">
    <h3>🔮 Explore sua numerologia completa</h3>
    <div class="tools-grid">
        <div class="tool-card">
            <span class="tool-icon">✨</span>
            <h4>Número do Destino</h4>
            <p>Descubra seu propósito de vida através da numerologia do seu nome completo.</p>
            <a href="/br/nomes-pessoais" class="tool-link">Calcular destino</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">🏢</span>
            <h4>Numerologia Empresarial</h4>
            <p>Analise a energia numerológica da sua empresa ou negócio.</p>
            <a href="/br/empresas" class="tool-link">Calcular empresa</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">💕</span>
            <h4>Compatibilidade</h4>
            <p>Verifique a compatibilidade numerológica com seu parceiro ou sócio.</p>
            <a href="/br/compatibilidade" class="tool-link">Ver compatibilidade</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">🍀</span>
            <h4>Números da Sorte</h4>
            <p>Encontre seus números pessoais da sorte baseados na sua numerologia completa.</p>
            <a href="/br/" class="tool-link">Gerar números</a>
        </div>
    </div>
</section>

<footer class="disclaimer">
    <p><strong>📌 Importante:</strong> A numerologia é uma ferramenta de autoconhecimento e reflexão. O número do caminho de vida oferece insights valiosos sobre sua jornada, mas lembre-se de que você sempre tem livre arbítrio para escolher como percorrer seu caminho.</p>
</footer>

<?php include 'includes/footer.php'; ?>

<script src="js/life-path.js"></script>
</body>
</html>