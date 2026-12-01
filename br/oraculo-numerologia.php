<?php
$page_title = "Oráculo Numerológico | Respostas Místicas para suas Perguntas | Numeragic";
$page_description = "Pergunte ao Oráculo da Numerologia sobre amor, trabalho, dinheiro e mais. Receba orientação numerológica instantânea para entretenimento. Experimente grátis agora!";
$page_keywords = "oráculo místico numerologia, oráculo espiritual grátis, numerologia divinação grátis, oráculo esotérico numerologia, perguntas místicas respostas, orientação espiritual entretenimento, oráculo da sorte grátis";
$current_page = "oraculo-numerologia";

include 'includes/header.php';
?>

<header class="header">
    <h1>🔮 Oráculo Numerológico</h1>
    <p>Consulte o universo da numerologia sobre qualquer aspecto da sua vida</p>
</header>

<section class="calculator-section oracle">
    <div class="oracle-container">
        <form class="oracle-form" id="oracleForm">
            <div class="oracle-input-group">
                <label for="consultArea" class="oracle-label">Escolha um tema:</label>
                <select id="consultArea" name="consultArea" class="oracle-select">
                    <option value="general">🌟 Consulta Geral</option>
                    <option value="amor">💕 Amor e Relacionamentos</option>
                    <option value="trabalho">💼 Trabalho e Carreira</option>
                    <option value="dinheiro">💰 Dinheiro e Abundância</option>
                    <option value="familia">🏠 Família e Lar</option>
                    <option value="crescimento">🌱 Crescimento Pessoal</option>
                </select>
            </div>
            
            <div class="oracle-question-prompt">
                <p>Faça sua pergunta mentalmente e concentre-se nela...</p>
            </div>
            
            <button type="button" class="oracle-btn" onclick="consultOracle()" id="oracleBtn">
                🔮 Consultar o Oráculo
            </button>
        </form>
        
        <div class="oracle-crystal-container" id="crystalContainer">
            <div class="oracle-crystal-ball" id="crystalBall">
                <img src="<?php echo asset("br/images/magic-ball.webp"); ?>" alt="Bola de cristal mística">
                <div class="oracle-number-reveal" id="numberReveal"></div>
            </div>
        </div>
        
        <div class="oracle-result" id="result">
            <div class="oracle-result-card">
                <div class="oracle-result-number" id="resultNumber"></div>
                <div class="oracle-result-interpretation" id="resultInterpretation"></div>
                <div class="oracle-result-area" id="resultArea"></div>
                <button class="oracle-ask-again" onclick="resetOracle()">✨ Fazer outra consulta</button>
            </div>
        </div>
    </div>
</section>

<script>
    const interpretations = {
        general: {
            1: "É hora de tomar a iniciativa. Sua energia de liderança está no auge. Confie nos seus instintos e dê o primeiro passo.",
            2: "A colaboração e paciência serão suas melhores aliadas. Não force as situações, deixe que fluam naturalmente.",
            3: "Sua criatividade e habilidades de comunicação brilharão. Expresse suas ideias com confiança e otimismo.",
            4: "O trabalho constante e disciplina levarão você ao sucesso. Construa bases sólidas para o futuro.",
            5: "Mudanças e novas experiências estão chegando. Mantenha-se flexível e abrace as oportunidades.",
            6: "Amor, família e responsabilidade são prioridades. Cuide daqueles que importam para você.",
            7: "Busque a sabedoria interior. É momento de reflexão profunda e crescimento espiritual.",
            8: "Sucesso material e reconhecimento estão ao seu alcance. Sua determinação dará frutos.",
            9: "Ajude outros e contribua para o bem comum. Sua generosidade será recompensada.",
            11: "Sua intuição está extraordinariamente elevada. Confie nas suas percepções mais profundas.",
            22: "Você pode manifestar grandes visões na realidade. Pense grande e aja com propósito."
        },
        amor: {
            1: "Tome a iniciativa no amor. Se está solteiro(a), atreva-se a conquistar. Se tem parceiro(a), lidere pelo exemplo.",
            2: "Harmonia e compreensão mútua fortalecerão seu relacionamento. Escute com o coração aberto.",
            3: "Comunicação e alegria renovarão a paixão. Expresse seus sentimentos sem medo.",
            4: "Construa relacionamentos sólidos baseados na confiança e compromisso. Estabilidade traz felicidade.",
            5: "Novas aventuras românticas ou mudanças positivas no seu relacionamento atual se aproximam.",
            6: "Amor incondicional e harmonia familiar são sua força. Cultive relacionamentos próximos.",
            7: "Conecte-se espiritualmente com seu(sua) parceiro(a) ou busque alguém que compreenda sua alma profunda.",
            8: "Reconhecimento e respeito mútuo elevarão seu relacionamento a novos níveis de compromisso.",
            9: "Ame sem condições e perdoe. Sua generosidade amorosa curará feridas do passado.",
            11: "Uma conexão kármica especial está presente. Confie nos sinais do destino no amor.",
            22: "Você pode construir um relacionamento extraordinário e duradouro que inspire outros."
        },
        trabalho: {
            1: "Lidere novos projetos e tome decisões importantes. Sua capacidade de liderança será reconhecida.",
            2: "Trabalhe em equipe e busque parceiros confiáveis. A colaboração multiplicará seus resultados.",
            3: "Use sua criatividade e habilidades comunicativas. Apresente suas ideias com entusiasmo e clareza.",
            4: "Perseverança e trabalho metódico levarão você ao sucesso. Mantenha disciplina constante.",
            5: "Mudanças profissionais positivas se aproximam. Mantenha-se aberto(a) a novas oportunidades.",
            6: "Equilibre trabalho e vida pessoal. Sua responsabilidade será valorizada pelos superiores.",
            7: "Desenvolva sua expertise e especialização. Sua sabedoria profissional será muito procurada.",
            8: "Conquistas materiais importantes e promoções estão a caminho. Sua ambição dará frutos.",
            9: "Contribua para o bem comum através do seu trabalho. Projetos humanitários trarão satisfação.",
            11: "Sua intuição profissional está muito aguçada. Confie nos seus palpites sobre decisões no trabalho.",
            22: "Você pode criar algo duradouro e significativo na sua carreira. Pense no impacto a longo prazo."
        },
        dinheiro: {
            1: "Invista em você mesmo(a) e em novas oportunidades. Sua independência financeira está crescendo.",
            2: "Parcerias financeiras ou investimentos conjuntos serão benéficos. Busque conselhos confiáveis.",
            3: "Diversifique suas fontes de renda. Sua criatividade pode gerar oportunidades econômicas.",
            4: "Poupe e construa patrimônio gradualmente. Estabilidade financeira requer paciência e disciplina.",
            5: "Mudanças financeiras positivas se aproximam. Mantenha-se alerta a novas fontes de renda.",
            6: "Equilibre gastos familiares e pessoais. Sua generosidade será recompensada economicamente.",
            7: "Invista na sua educação e crescimento pessoal. Conhecimento será seu melhor investimento.",
            8: "Grandes oportunidades financeiras estão chegando. Sua visão empresarial dará excelentes resultados.",
            9: "Doe e compartilhe sua abundância. O que você dá generosamente retornará multiplicado.",
            11: "Confie na sua intuição financeira. Suas percepções sobre investimentos serão muito certeiras.",
            22: "Você pode construir uma fortuna duradoura. Pense em investimentos a longo prazo e legado financeiro."
        },
        familia: {
            1: "Assuma a liderança em assuntos familiares. Sua iniciativa resolverá conflitos pendentes.",
            2: "União e cooperação familiar serão essenciais. Busque compromissos que beneficiem todos.",
            3: "Organize reuniões familiares e mantenha comunicação aberta. A alegria retornará ao lar.",
            4: "Estabeleça tradições e rotinas que fortaleçam os laços familiares. Estabilidade é fundamental.",
            5: "Mudanças positivas na dinâmica familiar. Novos membros ou mudanças trarão renovação.",
            6: "Seu papel como cuidador(a) familiar será fundamental. Amor incondicional curará feridas.",
            7: "Busque sabedoria ancestral e honre tradições familiares. Espiritualidade unirá todos.",
            8: "Sucesso e reconhecimento familiar estão chegando. Sua família será motivo de orgulho.",
            9: "Perdoe e cure relacionamentos familiares do passado. Sua generosidade transformará o ambiente.",
            11: "Conexões familiares profundas e especiais se revelarão. Confie nos laços kármicos.",
            22: "Você pode criar um legado familiar duradouro. Sua influência positiva marcará gerações."
        },
        crescimento: {
            1: "Comece um novo capítulo de autodescoberta. Sua autenticidade é sua maior força.",
            2: "Desenvolva sua inteligência emocional e empatia. Relacionamentos serão sua escola de crescimento.",
            3: "Expresse sua criatividade e alegria de viver. Seu otimismo inspirará outros a crescer também.",
            4: "Construa hábitos sólidos e disciplina pessoal. Crescimento constante requer estrutura.",
            5: "Abrace mudanças como oportunidades de evolução. Sua adaptabilidade é uma grande virtude.",
            6: "Cultive amor próprio e compaixão pelos outros. Seu coração é seu guia mais sábio.",
            7: "Aprofunde sua espiritualidade e sabedoria interior. Meditação acelerará sua evolução.",
            8: "Desenvolva seu poder pessoal e confiança. Sua capacidade de manifestar é extraordinária.",
            9: "Sirva outros como parte do seu crescimento. Sua evolução beneficiará toda a humanidade.",
            11: "Sua intuição espiritual está despertando. Confie nos seus dons psíquicos e percepções elevadas.",
            22: "Você está destinado(a) a ser um(a) mestre(a) espiritual. Seu crescimento inspirará transformações massivas."
        }
    };

    const areaNames = {
        general: "Consulta Geral",
        amor: "Amor e Relacionamentos",
        trabalho: "Trabalho e Carreira", 
        dinheiro: "Dinheiro e Abundância",
        familia: "Família e Lar",
        crescimento: "Crescimento Pessoal"
    };

    function consultOracle() {
        const btn = document.getElementById('oracleBtn');
        const crystalContainer = document.getElementById('crystalContainer');
        const crystalBall = document.getElementById('crystalBall');
        const numberReveal = document.getElementById('numberReveal');
        const result = document.getElementById('result');
        
        // Desabilitar botão
        btn.disabled = true;
        btn.textContent = '🔮 Consultando...';
        
        // Mostrar bola de cristal
        crystalContainer.classList.add('show');
        
        setTimeout(() => {
            // Animar bola de cristal
            crystalBall.classList.add('consulting');
            
            setTimeout(() => {
                // Gerar número (1-9 mais números mestres 11, 22)
                const numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 22];
                const randomNumber = numbers[Math.floor(Math.random() * numbers.length)];
                
                // Mostrar número na bola
                numberReveal.textContent = randomNumber;
                numberReveal.classList.add('show');
                
                setTimeout(() => {
                    // Mostrar resultado
                    showResult(randomNumber);
                    
                    // Restaurar botão
                    btn.disabled = false;
                    btn.textContent = '🔮 Consultar o Oráculo';
                    crystalBall.classList.remove('consulting');
                    
                }, 1000);
            }, 1000);
        }, 500);
    }

    function showResult(number) {
        const area = document.getElementById('consultArea').value;
        const resultDiv = document.getElementById('result');
        const resultNumber = document.getElementById('resultNumber');
        const resultInterpretation = document.getElementById('resultInterpretation');
        const resultArea = document.getElementById('resultArea');
        
        resultNumber.textContent = `Seu número é: ${number}`;
        resultInterpretation.textContent = interpretations[area][number];
        resultArea.textContent = `Área consultada: ${areaNames[area]}`;
        
        resultDiv.classList.add('show');
    }

    function resetOracle() {
        const crystalContainer = document.getElementById('crystalContainer');
        const numberReveal = document.getElementById('numberReveal');
        const result = document.getElementById('result');
        
        // Ocultar elementos
        crystalContainer.classList.remove('show');
        numberReveal.classList.remove('show');
        result.classList.remove('show');
        
        // Limpar número
        setTimeout(() => {
            numberReveal.textContent = '';
        }, 500);
        
        // Scroll suave para o topo
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Inicialização
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔮 Oráculo Numerológico carregado corretamente');
    });
</script>

<?php include 'includes/footer.php'; ?>