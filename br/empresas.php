<?php
$page_title = "Numerologia para Empresas | Calculadora Gratuita de Nomes Comerciais";
$page_description = "Descubra a energia numerológica da sua empresa com nossa calculadora gratuita. Analise nomes comerciais e encontre o número perfeito para seu negócio.";
$page_keywords = "numerologia empresas, numerologia nomes comerciais, calculadora numerologia, números empresas, energia marca, numerologia negócios, nome empresa numerologia";
$current_page = "home";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Numerologia para Empresas ✨</h1>
    <p>Descubra a energia numerológica da sua marca e seu potencial de sucesso</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calcule a Numerologia da sua Empresa</h2>
        <div class="input-group">
            <label for="companyName">Nome da sua Empresa ou Marca:</label>
            <input type="text" id="companyName" placeholder="Ex: Petrobras, Itaú, Magazine Luiza..." maxlength="50" aria-describedby="company-help">
            <small id="company-help" style="color: #666; font-size: 0.9em; margin-top: 5px; display: block;">
                Digite o nome completo da sua empresa como aparece oficialmente
            </small>
        </div>
        <button class="btn" onclick="calculateNumerology()" type="button" aria-label="Calcular numerologia do nome empresarial">
            Calcular Numerologia
        </button>
    </section>

    <section id="result" class="result" aria-live="polite">
        <h2>Resultado para: <span id="resultName"></span></h2>
        <div class="number-display" id="numerologyNumber" role="img" aria-label="Número numerológico"></div>
        <div class="meaning" id="meaningContent">
            <!-- O conteúdo será gerado dinamicamente -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>Por que a numerologia é importante nos negócios?</h3>
    <p>A numerologia empresarial tem sido utilizada por empreendedores bem-sucedidos há décadas para tomar decisões estratégicas sobre nomes comerciais, datas de lançamento e estratégias de marca.</p>
    
    <h4>Benefícios de conhecer a numerologia da sua empresa:</h4>
    <ul>
        <li><strong>Energia da marca:</strong> Cada número vibra com uma energia específica que pode influenciar o sucesso e reconhecimento da sua empresa</li>
        <li><strong>Atração de clientes:</strong> Os números podem ressoar com diferentes tipos de audiência e mercados-alvo</li>
        <li><strong>Decisões estratégicas:</strong> Muitos empresários de sucesso consideram a numerologia para timing e estratégia</li>
        <li><strong>Diferenciação competitiva:</strong> Um nome com boa energia numerológica pode se destacar em mercados saturados</li>
        <li><strong>Confiança do fundador:</strong> Acreditar na energia positiva da sua marca gera mais confiança e determinação</li>
        <li><strong>Coerência energética:</strong> Alinhar nome, missão e valores com a numerologia para maior impacto</li>
    </ul>
    
    <h4>Exemplos de empresas famosas e sua numerologia:</h4>
    <p>Muitas empresas brasileiras e internacionais de sucesso têm números que coincidem com sua indústria e foco empresarial.</p>
    
    <div class="famous-examples">
        <div class="example-item">
            <strong>🏦 Itaú (Brasil)</strong>
            <p>Uma das maiores instituições financeiras do país, com energia numerológica focada em estabilidade e crescimento.</p>
        </div>
        <div class="example-item">
            <strong>⛽ Petrobras (Brasil)</strong>
            <p>Gigante nacional do petróleo, cujo nome carrega a força e a energia necessárias para liderar um setor estratégico.</p>
        </div>
        <div class="example-item">
            <strong>🛒 Magazine Luiza (Brasil)</strong>
            <p>Varejista brasileira que se reinventou digitalmente, com energia numerológica favorável à inovação e proximidade com o cliente.</p>
        </div>
        <div class="example-item">
            <strong>🍔 Giraffas (Brasil)</strong>
            <p>Rede de fast food brasileiro com nome que transmite energia jovem e dinâmica, adequada ao setor alimentício.</p>
        </div>
    </div>
    
    <div class="brasil-focus">
        <h4>🇧🇷 Numerologia no Contexto Brasileiro</h4>
        <p>No Brasil, a numerologia empresarial ganha um significado especial considerando nossa cultura diversa e vibrante. Empresas brasileiras de sucesso frequentemente carregam nomes que refletem:</p>
        <ul>
            <li><strong>Energia tropical:</strong> Nomes que transmitem alegria e vitalidade</li>
            <li><strong>Força nacional:</strong> Marcas que representam o orgulho brasileiro</li>
            <li><strong>Inovação tupiniquim:</strong> Criatividade genuinamente brasileira</li>
            <li><strong>Proximidade cultural:</strong> Conexão com valores e tradições locais</li>
        </ul>
    </div>
</aside>

<section class="card features-section">
    <h3>🔮 Explore mais ferramentas numerológicas</h3>
    <div class="features-grid">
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
            <span class="feature-icon">👁️</span>
            <h4>Número da Personalidade</h4>
            <p>Entenda como você é percebido pelos outros através do seu número da personalidade.</p>
            <a href="numero-personalidade" class="feature-link">Ver personalidade</a>
        </div>
        <div class="feature-card">
            <span class="feature-icon">💕</span>
            <h4>Compatibilidade</h4>
            <p>Analise a compatibilidade numerológica entre você e seu parceiro, sócio ou amigo.</p>
            <a href="compatibilidade" class="feature-link">Verificar compatibilidade</a>
        </div>
    </div>
</section>

<section class="card testimonials-section">
    <h3>💬 O que nossos usuários brasileiros dizem</h3>
    <div class="testimonials">
        <div class="testimonial">
            <p>"Usei a Numeragic para escolher o nome da minha startup em São Paulo. O resultado foi incrível - conseguimos investimento na primeira rodada!"</p>
            <cite>- Carolina, Empreendedora de São Paulo</cite>
        </div>
        <div class="testimonial">
            <p>"Como empresário no Rio, sempre busquei formas de me destacar. A numerologia me ajudou a entender melhor a energia da minha marca."</p>
            <cite>- Roberto, Empresário do Rio de Janeiro</cite>
        </div>
        <div class="testimonial">
            <p>"Mudei o nome da minha loja em Belo Horizonte baseado na análise numerológica. As vendas aumentaram 40% em 6 meses!"</p>
            <cite>- Mariana, Lojista de Belo Horizonte</cite>
        </div>
    </div>
</section>

<footer class="disclaimer">
    <p><strong>📌 Importante:</strong> A numerologia é uma ferramenta de autoconhecimento e reflexão. Use-a como guia complementar junto com sua experiência empresarial, pesquisa de mercado e análise financeira. O sucesso nos negócios depende principalmente da qualidade do produto/serviço, estratégia de mercado e dedicação.</p>
</footer>

<!-- JavaScript para a calculadora -->
<script src="/js/numerology.js"></script>
<script>
// Adaptações específicas para o português brasileiro
const brazilianMeanings = {
    1: {
        title: "Número 1 - Liderança e Inovação",
        description: "Sua empresa tem energia de pioneirismo e liderança. É ideal para negócios que buscam ser os primeiros no mercado, startups inovadoras, ou empresas que querem liderar seu setor.",
        traits: ["Liderança natural", "Inovação constante", "Independência", "Ambição", "Pioneirismo"],
        businessTypes: "Startups, tecnologia, consultoria, franquias, empresas de coaching",
        tips: "Foque em ser o primeiro ou melhor em seu nicho. Invista em inovação e tecnologia.",
        color: "#ff6b6b"
    },
    2: {
        title: "Número 2 - Colaboração e Parcerias",
        description: "Sua empresa vibra com energia de cooperação e trabalho em equipe. Ideal para negócios que dependem de parcerias, relacionamentos e atendimento ao cliente.",
        traits: ["Cooperação", "Diplomacia", "Trabalho em equipe", "Sensibilidade", "Parcerias"],
        businessTypes: "Recursos humanos, mediação, terapias, hospitalidade, serviços ao cliente",
        tips: "Construa relacionamentos sólidos. Foque na qualidade do atendimento e parcerias estratégicas.",
        color: "#4ecdc4"
    },
    3: {
        title: "Número 3 - Criatividade e Comunicação",
        description: "Sua empresa possui energia criativa e comunicativa. Perfeita para negócios que envolvem arte, mídia, entretenimento ou qualquer área que exija criatividade.",
        traits: ["Criatividade", "Comunicação", "Otimismo", "Expressão artística", "Inspiração"],
        businessTypes: "Marketing, design, entretenimento, moda, artes, mídias sociais",
        tips: "Use a criatividade como diferencial. Invista em marketing visual e comunicação impactante.",
        color: "#ffe66d"
    },
    4: {
        title: "Número 4 - Estabilidade e Estrutura",
        description: "Sua empresa tem energia de estabilidade e organização. Ideal para negócios que precisam de confiança, estrutura sólida e crescimento consistente.",
        traits: ["Estabilidade", "Organização", "Praticidade", "Confiabilidade", "Estrutura"],
        businessTypes: "Construção, engenharia, contabilidade, bancos, seguros, logística",
        tips: "Construa uma base sólida. Foque em processos eficientes e crescimento sustentável.",
        color: "#95e1d3"
    },
    5: {
        title: "Número 5 - Liberdade e Aventura",
        description: "Sua empresa vibra com energia de mudança e aventura. Perfeita para negócios dinâmicos, que se adaptam rapidamente e exploram novos mercados.",
        traits: ["Versatilidade", "Liberdade", "Aventura", "Mudança", "Dinamismo"],
        businessTypes: "Turismo, vendas, importação/exportação, eventos, tecnologia móvel",
        tips: "Mantenha-se flexível e adaptável. Explore novos mercados e oportunidades constantemente.",
        color: "#ff8b94"
    },
    6: {
        title: "Número 6 - Cuidado e Responsabilidade",
        description: "Sua empresa tem energia de cuidado e responsabilidade social. Ideal para negócios focados no bem-estar, família, comunidade e sustentabilidade.",
        traits: ["Responsabilidade", "Cuidado", "Harmonia", "Família", "Comunidade"],
        businessTypes: "Saúde, educação, produtos familiares, sustentabilidade, ONGs",
        tips: "Foque no impacto social positivo. Construa uma marca que as pessoas confiem e admirem.",
        color: "#a8e6cf"
    },
    7: {
        title: "Número 7 - Conhecimento e Espiritualidade",
        description: "Sua empresa possui energia de sabedoria e busca por conhecimento. Perfeita para negócios que envolvem pesquisa, análise, espiritualidade ou expertise técnica.",
        traits: ["Sabedoria", "Análise", "Intuição", "Espiritualidade", "Especialização"],
        businessTypes: "Pesquisa, consultoria especializada, tecnologia, espiritualidade, análise",
        tips: "Posicione-se como especialista em seu campo. Invista em conhecimento e diferenciação técnica.",
        color: "#d4a574"
    },
    8: {
        title: "Número 8 - Poder e Sucesso Material",
        description: "Sua empresa vibra com energia de poder e sucesso financeiro. Ideal para negócios focados em crescimento, lucro e posições de liderança no mercado.",
        traits: ["Ambição", "Poder", "Sucesso material", "Organização", "Liderança"],
        businessTypes: "Finanças, investimentos, grandes corporações, luxo, imobiliário",
        tips: "Pense grande e aja com autoridade. Foque em crescimento e resultados financeiros sólidos.",
        color: "#ffd93d"
    },
    9: {
        title: "Número 9 - Humanitarismo e Visão Global",
        description: "Sua empresa tem energia humanitária e visão global. Perfeita para negócios que buscam impacto social, transformação e benefício coletivo.",
        traits: ["Humanitarismo", "Generosidade", "Visão global", "Transformação", "Compaixão"],
        businessTypes: "ONGs, impacto social, educação global, sustentabilidade, transformação",
        tips: "Foque no impacto positivo no mundo. Construa uma missão que inspire e transforme.",
        color: "#c7ceea"
    }
};

// Sobrescrever meanings globais com versões brasileiras
if (typeof meanings !== 'undefined') {
    Object.assign(meanings, brazilianMeanings);
}
</script>

<?php include 'includes/footer.php'; ?>