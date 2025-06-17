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

<aside class="card info-section">
    <h3>O que é o Número do Destino?</h3>
    <p>O número do destino, também conhecido como número de expressão, é calculado usando seu nome completo de nascimento. Revela seu propósito de vida, talentos naturais e o caminho que deve seguir para alcançar seu máximo potencial.</p>
    
    <h4>Como é calculado?</h4>
    <p>São somados os valores numerológicos de todas as letras do seu nome completo (nomes e sobrenomes) e reduzidos a um único dígito, exceto os números mestres 11, 22 e 33.</p>
    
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
    
    <div class="brasil-examples">
        <h4>🇧🇷 Exemplos de nomes brasileiros:</h4>
        <div class="name-examples">
            <div class="example-item">
                <strong>João Carlos Silva</strong>
                <p>Nome típico brasileiro com forte energia de liderança e determinação.</p>
            </div>
            <div class="example-item">
                <strong>Maria Fernanda Santos</strong>
                <p>Combinação harmoniosa que transmite criatividade e sensibilidade.</p>
            </div>
            <div class="example-item">
                <strong>Pedro Henrique Oliveira</strong>
                <p>Nome com energia estável e organizadora, ideal para negócios.</p>
            </div>
            <div class="example-item">
                <strong>Ana Beatriz Costa</strong>
                <p>Combinação que favorece comunicação e relacionamentos interpessoais.</p>
            </div>
        </div>
    </div>
    
    <h4>💡 Dicas para brasileiros:</h4>
    <ul>
        <li><strong>Use o nome completo:</strong> Inclua todos os nomes como aparecem nos documentos</li>
        <li><strong>Considere apelidos:</strong> Se sempre usou um apelido, pode calcular também para comparar</li>
        <li><strong>Nomes compostos:</strong> João Carlos, Maria Fernanda, etc. contam como um único nome</li>
        <li><strong>Acentos não importam:</strong> José = Jose para fins numerológicos</li>
        <li><strong>Conectores familiares:</strong> "de", "da", "dos" também entram no cálculo</li>
    </ul>
</aside>

<section class="card related-tools">
    <h3>🔮 Complete sua análise numerológica</h3>
    <div class="tools-grid">
        <div class="tool-card">
            <span class="tool-icon">🛤️</span>
            <h4>Caminho de Vida</h4>
            <p>Descubra seu caminho de vida baseado na sua data de nascimento e entenda seu propósito maior.</p>
            <a href="/br/caminho-vida" class="tool-link">Calcular caminho</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">👁️</span>
            <h4>Número da Personalidade</h4>
            <p>Entenda como você é percebido pelos outros através do seu número da personalidade.</p>
            <a href="/br/numero-personalidade" class="tool-link">Ver personalidade</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">💕</span>
            <h4>Compatibilidade</h4>
            <p>Analise a compatibilidade numerológica entre você e seu parceiro, amigo ou familiar.</p>
            <a href="/br/compatibilidade" class="tool-link">Verificar compatibilidade</a>
        </div>
        <div class="tool-card">
            <span class="tool-icon">🍀</span>
            <h4>Números da Sorte</h4>
            <p>Encontre seus números pessoais da sorte para usar em decisões importantes da vida.</p>
            <a href="/br/" class="tool-link">Gerar números</a>
        </div>
    </div>
</section>

<footer class="disclaimer">
    <p><strong>📌 Importante:</strong> A numerologia é uma ferramenta de autoconhecimento e reflexão pessoal. Use-a como guia complementar junto com sua intuição e experiência de vida. O número do destino oferece insights valiosos, mas lembre-se de que você sempre tem livre arbítrio para escolher seu caminho.</p>
</footer>

<?php include 'includes/footer.php'; ?>

<script src="js/personal-numerology.js"></script>
</body>
</html>