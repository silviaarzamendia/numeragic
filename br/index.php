<?php
$page_title = "Calculadoras de Numerologia Grátis | Nomes, Empresas, Vida e Compatibilidade | Numeragic";
$page_description = "Calculadoras de numerologia gratuitas para descobrir seu caminho de vida, número do destino, compatibilidade e numerologia empresarial. Desvende seus segredos numerológicos agora!";
$page_keywords = "calculadora numerologia grátis, número do caminho da vida, número do destino, compatibilidade numerologia, numerologia empresarial, números da sorte calculadora";
$current_page = "home";

// Incluir sistema de blog para posts dinámicos
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';

$blog_manager = new BlogManager();
$recent_posts = $blog_manager->getRecentPostsForHome('br', 6);

include 'includes/header.php';
?>

<div class="container">
        <!-- Cabeçalho Principal -->
        <header class="header">
            <img src="<?php echo image_url('logo-numeragic-blanco.svg'); ?>" alt="Numeragic" class="logo-home" >
            <p>Calculadoras de numerologia gratuitas para descobrir sua energia numerológica</p>
        </header>

        <!-- Grade Principal de Calculadoras -->
        <section class="calculators-grid">
            <!-- Empresas (sua calculadora principal) -->
            <a href="<?php echo base_url('/br/empresas'); ?>" class="calculator-card calculator-nav-link" data-calculator="empresas">
                <h3><img src="<?php echo image_url('empresas.svg'); ?>" style="max-width: 30px;">Numerologia Empresarial</h3>
                <p>Descubra a energia numerológica da sua empresa e encontre o nome perfeito para seu negócio. Por exemplo, se sua empresa se chama 'Luna Digital', calcularemos sua vibração numerológica e te diremos se está alinhada com sua missão.</p>
<p>Ideal para empreendedores que buscam um nome que ressoe com seu propósito.</p>
                <span class="calculator-badge">Ver Calculadora Empresarial</span>
            </a>

            <!-- Nomes Pessoais -->
            <a href="<?php echo base_url('/br/nomes-pessoais'); ?>" class="calculator-card calculator-nav-link" data-calculator="nombres-personales">
                <h3><img src="<?php echo image_url('nombres.svg'); ?>" style="max-width: 30px;"> Nomes Pessoais</h3>
                <p>Calcule seu número do destino e descubra as características da sua personalidade segundo a numerologia. Por exemplo, se você se chama 'Maria Gonzalez', revelaremos que talentos naturais você tem e como os outros te percebem.</p>
<p>Conheça a energia do seu nome e entenda melhor quem você realmente é.</p>
                <span class="calculator-badge">Ver Calculadora de Nomes</span>
            </a>

            <!-- Número da Vida -->
            <a href="<?php echo base_url('/br/caminho-vida'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-vida">
                <h3><img src="<?php echo image_url('camino.svg'); ?>" style="max-width: 30px;"> Caminho de Vida</h3>
                <p>Encontre seu caminho de vida e o propósito que você veio cumprir nesta existência. Se você nasceu em 15/08/1990, descobrirá qual é sua missão principal e que desafios enfrentará no seu desenvolvimento pessoal.</p>
<p>Sua data de nascimento revela o mapa da sua vida e destino.</p>
                <span class="calculator-badge">Ver Calculadora de Vida</span>
            </a>

            <!-- Compatibilidade -->
            <a href="<?php echo base_url('/br/compatibilidade'); ?>" class="calculator-card calculator-nav-link" data-calculator="compatibilidad">
                <h3><img src="<?php echo image_url('compatibilidad.svg'); ?>" style="max-width: 30px;"> Compatibilidade de Casal</h3>
                <p>Analise a compatibilidade numerológica entre duas pessoas e descubra seu potencial amoroso. Por exemplo, compare 'João Pereira' e 'Ana Lopez' para ver se suas energias se complementam ou se precisam trabalhar certos aspectos.</p>
<p>Ideal para entender melhor seu relacionamento e fortalecer vínculos afetivos.</p>
                <span class="calculator-badge">Ver Calculadora de Compatibilidade</span>
            </a>

            <!-- Personalidade -->
            <a href="<?php echo base_url('/br/numero-personalidade'); ?>" class="calculator-card calculator-nav-link" data-calculator="numero-personalidad">
                <h3><img src="<?php echo image_url('personalidad.svg'); ?>" style="max-width: 30px;"> Número da Personalidade</h3>
                <p>Descubra como os outros te percebem e qual é sua imagem exterior segundo a numerologia. Seu número da personalidade revela a primeira impressão que você causa e como é visto no âmbito social e profissional.</p>
<p>Conheça a máscara que você mostra ao mundo e aprenda a usá-la conscientemente.</p>
                <span class="calculator-badge">Ver Calculadora de Personalidade</span>
            </a>

            <!-- Números da Sorte -->
            <a href="<?php echo base_url('/br/numeros-sorte'); ?>" class="calculator-card calculator-nav-link" data-calculator="numeros-suerte">
                <h3><img src="<?php echo image_url('suerte.svg'); ?>" style="max-width: 30px;"> Números da Sorte</h3>
                <p>Encontre seus números pessoais da sorte baseados na sua data de nascimento e nome. Estes números têm uma vibração especial com você e podem te ajudar em decisões importantes, sorteios ou simplesmente como guia energética.</p>
<p>Descubra quais números levam sua assinatura vibratória e use-os a seu favor.</p>
                <span class="calculator-badge">Ver Calculadora da Sorte</span>
            </a>
        </section>

        <!-- Bloco Educativo sobre Numerologia -->
<section class="intro-section" style="border-radius: 20px;padding: 40px;margin-bottom: 40px;text-align: center;border: 1px solid rgba(255,255,255,0.3); background: none; box-shadow: none;">
    
    <h2 style="color: #f7c50e;font-size: 2em;margin-bottom: 25px;font-weight: 600;">Alguma vez você sentiu que certos nomes ou datas "ressoam" com você de maneira especial?</h2>
    
    <div style="text-align: center;max-width: 700px;margin: 0 auto;color: white;line-height: 1.8;font-size: 1.1em;letter-spacing: .5px;">
        
        <p style="margin-bottom: 20px;font-size: 1.15em;font-weight: 500; color: #ffffff">
            Isso não é casualidade. <strong style="color: #ffffff;">A numerologia te ajuda a validar o que sua intuição já sabe.</strong>
        </p>
        
        <p style="margin-bottom: 20px;">
            Não se trata de prever o futuro, mas de entender a energia que te rodeia para tomar decisões mais alinhadas com quem você realmente é.
        </p>
        
        <p style="margin-bottom: 25px;">
            Cada número de 1 a 9 tem uma vibração única. Quando aplicamos esta sabedoria ao seu <b>nome</b>, <b>data de nascimento</b> ou ao <b>nome da sua empresa</b>, revelamos <b>informação valiosa</b> sobre seu caminho e propósito.
        </p>
        
        <p style="font-weight: 400; font-size: 1.05em; padding: 20px; background: rgba(247, 197, 14, 0.1); border-radius: 15px; border: 1px solid rgba(247, 197, 14, 0.3);">
            Tudo o que você precisa é <strong style="color: #f7c50e;">seu nome completo ou data de nascimento</strong>. Os cálculos são <strong style="color: #f7c50e;">instantâneos, gratuitos e completamente privados</strong>. 
        </p>
    </div>
</section>

        <!-- O que é numerologia? -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 25px; font-weight: 600;">O que é numerologia e para que serve?</h2>

            <div style="color: #2d3748; line-height: 1.8; font-size: 1.05em; letter-spacing: .3px;">

                <p style="margin-bottom: 18px;">
                    A numerologia é o estudo da relação entre os números e os padrões da vida humana. Sua origem remonta à Grécia antiga: o filósofo Pitágoras —sim, o mesmo do teorema— desenvolveu a ideia de que o universo tem uma base matemática e que os números são mais do que símbolos abstratos. São <strong style="color: #2E86AB;">frequências, padrões, energias</strong> que se repetem na natureza e em nossa existência.
                </p>

                <p style="margin-bottom: 18px;">
                    Na prática, a numerologia funciona como um <strong>espelho</strong>. Quando calculamos o número derivado do seu nome completo ou data de nascimento, não estamos "adivinhando" nada: estamos traduzindo informações que já existem na sua história para uma linguagem que pode ajudá-lo a vê-las com mais clareza.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">Como funciona o cálculo?</h3>

                <p style="margin-bottom: 18px;">
                    Cada letra do alfabeto tem um valor numérico de 1 a 9. Seu nome completo, convertido em números e reduzido, produz seu <strong style="color: #2E86AB;">número do destino</strong>: a energia central com a qual você chegou ao mundo. Sua data de nascimento, somada da mesma forma, revela seu <strong style="color: #2E86AB;">número do caminho de vida</strong>: o caminho que você veio percorrer. Esses números descrevem tendências, forças naturais e desafios que —se você olhar sua história com honestidade— já reconhece em si mesmo.
                </p>

                <h3 style="color: #2E86AB; font-size: 1.25em; margin: 25px 0 15px; font-weight: 600;">Para que as pessoas usam hoje?</h3>

                <ul style="margin-bottom: 18px; padding-left: 0; list-style: none;">
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>escolher o nome</strong> de uma empresa com uma vibração alinhada à sua missão — empresas como Nubank, Natura e Embraer têm nomes cuja energia reflete sua identidade de marca</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>entender dinâmicas</strong> nos seus relacionamentos sob uma nova perspectiva</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>tomar decisões</strong> com mais confiança quando a lógica não é suficiente</li>
                    <li style="margin-bottom: 12px; padding-left: 18px; border-left: 3px solid #2E86AB;">Para <strong>reconhecer padrões</strong> próprios e parar de julgá-los como defeitos</li>
                </ul>

                <p style="margin-bottom: 18px;">
                    A numerologia não te diz o que vai acontecer. Ela mostra que energia você está trazendo para o que já está acontecendo. Não substitui seu julgamento: o complementa.
                </p>

                <p style="padding: 20px; background: rgba(46,134,171,0.1); border-radius: 15px; border: 1px solid rgba(46,134,171,0.3); font-size: 1.05em; margin-bottom: 0;">
                    Na Numeragic, apresentamos a numerologia como o que é: um <strong>sistema simbólico milenar</strong> que pode revelar padrões que sua intuição já percebia, mas ainda não sabia como nomear. <strong style="color: #2E86AB;">Sem previsões. Sem determinismos. Só clareza.</strong>
                </p>
            </div>
        </section>

        <!-- FAQ de Numerologia -->
        <section style="border-radius: 20px; padding: 40px; margin-bottom: 40px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <h2 style="color: #2E86AB; font-size: 1.9em; margin-bottom: 30px; font-weight: 600; text-align: center;">Perguntas frequentes sobre numerologia</h2>

            <div style="max-width: 800px; margin: 0 auto;">

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        O que é numerologia e como funciona?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        A numerologia é um sistema de conhecimento que estuda a relação entre os números e os padrões da vida de uma pessoa. Funciona atribuindo valores numéricos (de 1 a 9) às letras do seu nome e aos dígitos da sua data de nascimento. Ao reduzir essas somas você obtém um número que descreve sua energia vital, seu propósito e suas tendências naturais. Não prevê eventos: revela as energias com as quais você já está trabalhando.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        Como calcular meu número do caminho de vida?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Some todos os dígitos da sua data de nascimento e reduza-os até chegar a um único dígito. Por exemplo, se você nasceu em 15/08/1990: 1+5+0+8+1+9+9+0 = 33 → 3+3 = 6. Seu número do caminho de vida seria o 6. Exceção importante: se em alguma etapa intermediária você obtiver 11, 22 ou 33, não reduza mais — são números mestres. Você pode calculá-lo automaticamente em nossa <a href="<?php echo base_url('/br/caminho-vida'); ?>" style="color: #2E86AB;">calculadora de caminho de vida</a>.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        A numerologia tem base científica?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        Não no sentido acadêmico convencional. A numerologia é um sistema simbólico e filosófico, não uma ciência empírica. Seu valor está na utilidade prática: muitas pessoas encontram nela um referencial coerente para entender seus padrões, forças e desafios — de forma similar a outras ferramentas de autoconhecimento como o MBTI ou o eneagrama. Na Numeragic, a usamos exatamente assim: como guia, não como verdade absoluta.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        O que são os números mestres 11, 22 e 33?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        São números que não se reduzem porque possuem uma vibração especialmente intensa. O <strong style="color: #2E86AB;">11</strong> representa a intuição elevada e a sensibilidade espiritual. O <strong style="color: #2E86AB;">22</strong>, o "Mestre Construtor", encarna a capacidade de materializar grandes visões no plano concreto. O <strong style="color: #2E86AB;">33</strong> é o número do mestre espiritual, associado ao ensinamento e à compaixão universal. Aparecem quando as etapas intermediárias do seu cálculo somam exatamente 11, 22 ou 33.
                    </div>
                </details>

                <details style="margin-bottom: 12px; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        Qual a diferença entre numerologia e astrologia?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        A astrologia analisa a posição dos planetas no momento do nascimento. A numerologia trabalha exclusivamente com números derivados do seu nome e data de nascimento, sem referência a posições celestes. São sistemas complementares com o mesmo objetivo — o autoconhecimento — mas linguagens distintas. Muitas pessoas usam ambos em paralelo: a astrologia descreve o <em>contexto energético externo</em>, a numerologia descreve a <em>energia pessoal interna</em>.
                    </div>
                </details>

                <details style="margin-bottom: 0; border: 1px solid rgba(46,134,171,0.4); border-radius: 12px; overflow: hidden;">
                    <summary style="padding: 18px 22px; cursor: pointer; font-weight: 600; color: #2d3748; font-size: 1.05em; background: rgba(46,134,171,0.08);">
                        Posso mudar meu destino se não gostar do meu número?
                    </summary>
                    <div style="padding: 20px 22px; color: #4a5568; line-height: 1.7; border-top: 1px solid rgba(46,134,171,0.15);">
                        A numerologia não determina seu destino: o descreve como tendência. Não existe número "ruim" — cada um tem desafios e forças. O que a numerologia revela são as energias com as quais você trabalha, não uma condenação. Quando você entende seu padrão energético, pode trabalhar <em>com</em> ele em vez de contra ele. Os números são o mapa, mas sempre é você quem decide como percorrer o território.
                    </div>
                </details>

            </div>
        </section>

        <!-- Seção do Oráculo  -->
        <section class="oracle-section" data-calculator="tarot">
            <img src="<?php echo image_url('tarot.svg'); ?>" style="max-width: 80px;">
            <h2>Guia de Tarot Rider-Waite</h2>
            <p>Quer aprender tarot ou consultar uma carta específica? Descubra o significado das 78 cartas do tarot mais popular do mundo</p>
            <a href="tarot" class="oracle-btn">Ver Tarot</a>
        </section>

        <!-- Seção do Blog -->
        <section class="blog-section">
            <h2><img src="<?php echo image_url('blog.svg'); ?>" style="max-width: 40px;"> Últimos artigos de numerologia</h2>
            
            <div class="blog-articles">
                <?php if (!empty($recent_posts)): ?>
                    <?php foreach ($recent_posts as $post): ?>
                        <a href="<?php echo base_url('/br/blog/<?php echo $post['slug']; ?>'); ?>" class="blog-article">
                            <div class="blog-image" style="background-image: url('<?php 
                                if ($post['image_list']) {
                                    echo '/images/blog/' . $post['image_list'];
                                } else {
                                    echo '/images/blog/default-thumbnail.jpg';
                                }
                            ?>');"></div>
                            <div class="blog-content">
                                <?php if ($post['category_name']): ?>
                                    <span class="blog-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                <?php endif; ?>
                                <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <?php if ($post['excerpt']): ?>
                                    <p class="blog-excerpt"><?php echo htmlspecialchars(substr($post['excerpt'], 0, 120)) . '...'; ?></p>
                                <?php endif; ?>
                                <span class="blog-more">Ler mais →</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback se não há posts -->
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Em breve: conteúdo interessante sobre numerologia.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="blog-footer">
                <a href="<?php echo base_url('/br/blog'); ?>">Ver todos</a>
            </div>
        </section>
</div>

<!-- FAQ Schema Markup -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "O que é numerologia e como funciona?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A numerologia é um sistema de conhecimento que estuda a relação entre os números e os padrões da vida de uma pessoa. Funciona atribuindo valores numéricos (de 1 a 9) às letras do seu nome e aos dígitos da sua data de nascimento. Ao reduzir essas somas você obtém um número que descreve sua energia vital, seu propósito e suas tendências naturais. Não prevê eventos: revela as energias com as quais você já está trabalhando."
      }
    },
    {
      "@type": "Question",
      "name": "Como calcular meu número do caminho de vida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Some todos os dígitos da sua data de nascimento e reduza-os até chegar a um único dígito. Por exemplo, nascido em 15/08/1990: 1+5+0+8+1+9+9+0 = 33, depois 3+3 = 6. Seu número do caminho de vida seria o 6. Exceção: se em alguma etapa intermediária você obtiver 11, 22 ou 33, não reduza mais — são números mestres."
      }
    },
    {
      "@type": "Question",
      "name": "A numerologia tem base científica?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não no sentido acadêmico convencional. A numerologia é um sistema simbólico e filosófico, não uma ciência empírica. Seu valor está na utilidade prática: muitas pessoas encontram nela um referencial coerente para entender seus padrões, forças e desafios, similar a ferramentas de autoconhecimento como o MBTI ou o eneagrama."
      }
    },
    {
      "@type": "Question",
      "name": "O que são os números mestres 11, 22 e 33?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "São números que não se reduzem porque possuem uma vibração especialmente intensa. O 11 representa a intuição elevada e a sensibilidade espiritual. O 22, o Mestre Construtor, encarna a capacidade de materializar grandes visões. O 33 é o número do mestre espiritual, associado ao ensinamento e à compaixão universal."
      }
    },
    {
      "@type": "Question",
      "name": "Qual a diferença entre numerologia e astrologia?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A astrologia analisa a posição dos planetas no momento do nascimento. A numerologia trabalha com números derivados do nome e data de nascimento, sem referência a posições celestes. São sistemas complementares: a astrologia descreve o contexto energético externo, a numerologia descreve a energia pessoal interna."
      }
    },
    {
      "@type": "Question",
      "name": "Posso mudar meu destino se não gostar do meu número?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A numerologia não determina seu destino: o descreve como tendência. Não existe número ruim, cada um tem desafios e forças. Quando você entende seu padrão energético, pode trabalhar com ele em vez de contra ele. Os números são o mapa, mas sempre é você quem decide como percorrer o território."
      }
    }
  ]
}
</script>

<?php include 'includes/footer.php'; ?>