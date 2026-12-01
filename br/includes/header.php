<?php
// Cargar funciones helper (base_url, asset, image_url, site_url)
require_once __DIR__ . '/../../includes/functions.php';

// Configuración de idiomas y URLs para Brasil
$current_lang = 'br';

// Meta tags por defecto para Brasil
if (!isset($page_title)) $page_title = "Numerologia Gratuita | Calculadora de Numerologia Online";
if (!isset($page_description)) $page_description = "Descubra os segredos dos números com nossa calculadora de numerologia gratuita. Calcule seu número da sorte, compatibilidade e muito mais!";
if (!isset($page_keywords)) $page_keywords = "numerologia, calculadora numerologia, números da sorte, compatibilidade, caminho de vida";
if (!isset($current_page)) $current_page = "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <!-- Google Consent Mode v2 (GDPR Compliant) -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  
  // Configuración de consentimiento por defecto (denegado hasta que usuario acepte)
  gtag('consent', 'default', {
    'ad_storage': 'denied',
    'ad_user_data': 'denied',
    'ad_personalization': 'denied',
    'analytics_storage': 'denied',
    'wait_for_update': 500
  });
  
  // Google Tag Manager
  (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-W9W5GXHD');
</script>
<!-- End Google Consent Mode -->
    
       <!-- CÓDIGO DE ADSENSE COMENTADO TEMPORALMENTE HASTA APROBACIÓN

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2602333835821604"
     crossorigin="anonymous"></script>
-->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Calculadora de Numerologia Grátis | Nome, Empresa, Casal - Numeragic'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerologia para nomes, empresas e compatibilidade de casal. Descubra sua energia numerológica instantaneamente.'; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : 'numerologia grátis, calculadora numerológica, numerologia empresarial, compatibilidade casal, números sorte'; ?>">
    <meta name="author" content="Numeragic">
    <meta name="robots" content="index, follow">
    
    <link rel="icon" type="image/png" href="<?php echo asset("br/images/favicon-96x96.png"); ?>" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo asset("br/images/favicon.svg"); ?>" />
    <link rel="shortcut icon" href="<?php echo asset("br/images/favicon.ico"); ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo asset("br/images/apple-touch-icon.png"); ?>" />
    <meta name="apple-mobile-web-app-title" content="Numeragic" />
    <link rel="manifest" href="<?php echo asset('br/images/site.webmanifest'); ?>" />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : 'Calculadora de Numerologia Grátis | Nome, Empresa, Casal - Numeragic'; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerologia para nomes, empresas e compatibilidade de casal. Descubra sua energia numerológica instantaneamente.'; ?>">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <meta property="og:site_name" content="Numeragic">
    <meta property="og:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:locale" content="pt_BR">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? $page_title : 'Calculadora de Numerologia Grátis | Nome, Empresa, Casal - Numeragic'; ?>">
    <meta name="twitter:description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerologia para nomes, empresas e compatibilidade de casal. Descubra sua energia numerológica instantaneamente.'; ?>">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:locale:alternate" content="es_ES">
    <meta name="twitter:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">

    <!-- Alternate language versions -->
    <link rel="alternate" hreflang="es" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageSpanishUrl(), '?'); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageEnglishUrl(), '?'); ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageSpanishUrl(), '?'); ?>">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "Numeragic - Calculadora de Numerologia",
      "description": "Ferramenta gratuita para calcular a numerologia de nomes, empresas e compatibilidade de casal. Descubra sua energia numerológica.",
      "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
      "applicationCategory": "EntertainmentApplication",
      "operatingSystem": "Web",
      "inLanguage": "pt-BR",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      },
      "featureList": [
        "Cálculo de numerologia de nomes",
        "Numerologia empresarial",
        "Compatibilidade de casal",
        "Números da sorte",
        "Caminho de vida"
      ],
      "author": {
        "@type": "Organization",
        "name": "Numeragic",
        "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
        "logo": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>/br/images/logo-numeragic.svg"
      }
    }
    </script>
    
    <link rel="canonical" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/styles.css?v=4.11'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/blog-nuevo.css?v=1.7'); ?>">

    <!-- BASE_PATH for JavaScript -->
    <script>
        window.BASE_PATH = '<?php echo BASE_PATH; ?>';
    </script>
</head>
<body class="<?php echo $current_page; ?>">
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W9W5GXHD"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- BANNER DESACTIVADO TEMPORALMENTE
   <div id="survey-banner" style="background: #e91e63; color: white; padding: 8px 0; text-align: center; position: fixed; display: none; width: 100%; z-index: 2000; top: 0; font-size: 14px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative;">
        <span>🎯 <strong>Sua opinião nos ajuda a melhorar Numeragic</strong> - Só 2 min</span>
        <button onclick="openSurvey()" style="background: #04E762; color: #e91e63; border: none; padding: 4px 10px; margin-left: 12px; border-radius: 3px; cursor: pointer; font-weight: bold; font-size: 13px;">
            Responder
        </button>
        <button onclick="closeSurvey()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: white; font-size: 16px; cursor: pointer; padding: 2px 6px;">
            ×
        </button>
    </div>
</div>
-->


    <!-- Menú de Navegação -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo base_url("/br/"); ?>" title="Ir para a página principal do Numeragic - Calculadora de numerologia">
                    <img src="<?php echo image_url('logo-numeragic.svg'); ?>" 
                         alt="Numeragic - Números da Sorte e Calculadoras de Numerologia" 
                         class="logo">
                </a>
            </div>
            <div class="nav-menu" id="navMenu">
                <a href="<?php echo base_url('/br/'); ?>" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('inicio.svg'); ?>" /></span>
                    <span class="nav-text">Início</span>
                </a>

                 <a href="<?php echo base_url('/br/empresas'); ?>" class="nav-link <?php echo ($current_page == 'empresas') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('empresas.svg'); ?>" /></span>
                    <span class="nav-text">Empresas</span>
                </a>
                
                <a href="<?php echo base_url('/br/numeros-sorte'); ?>" class="nav-link <?php echo ($current_page == 'numeros-sorte') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('suerte.svg'); ?>" /></span>
                    <span class="nav-text">Sorte</span>
                    </a>
                   
                <a href="<?php echo base_url('/br/nomes-pessoais'); ?>" class="nav-link <?php echo ($current_page == 'nomes-pessoais') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('nombres.svg'); ?>" /></span>
                    <span class="nav-text">Nomes</span>
                </a>
                <a href="<?php echo base_url('/br/caminho-vida'); ?>" class="nav-link <?php echo ($current_page == 'caminho-vida') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('camino.svg'); ?>" /></span>
                    <span class="nav-text">Caminho</span>
                </a>
                <a href="<?php echo base_url('/br/numero-personalidade'); ?>" class="nav-link <?php echo ($current_page == 'numero-personalidade') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('personalidad.svg'); ?>" /></span>
                    <span class="nav-text">Personalidade</span>
                </a>
                <a href="<?php echo base_url('/br/compatibilidade'); ?>" class="nav-link <?php echo ($current_page == 'compatibilidade') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('compatibilidad.svg'); ?>" /></span>
                    <span class="nav-text">Compatibilidade</span>
                </a>
                <a href="<?php echo base_url('/br/tarot'); ?>" class="nav-link <?php echo ($current_page == 'tarot') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('tarot.svg'); ?>" /></span>
                    <span class="nav-text">Tarot</span>
                </a>
                
                <a href="<?php echo base_url('/br/blog/'); ?>" class="nav-link <?php echo (strpos($current_page, 'blog') === 0) ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('blog.svg'); ?>" /></span>
                    <span class="nav-text">Blog</span>
                </a>
                
                <!-- Seletor de idiomas -->
                <div class="language-selector"> 
                    <a href="<?php echo getCurrentPageEnglishUrl(); ?>" class="language-link" title="English version">
                        <span class="flag-icon"><img src="<?php echo image_url('en.svg'); ?>" /></span>
                        <span class="lang-text">EN</span>
                    </a>
                    <a href="<?php echo getCurrentPageSpanishUrl(); ?>" class="language-link" title="Versión en español">
                        <span class="flag-icon"><img src="<?php echo image_url('es.svg'); ?>" /></span>
                        <span class="lang-text">ES</span>
                    </a>
                    <a href="<?php echo getCurrentPageBrazilianUrl(); ?>" class="language-link active" title="Versão em português">
                        <span class="flag-icon"><img src="<?php echo image_url('br.svg'); ?>" /></span>
                        <span class="lang-text">BR</span>
                    </a>
                </div>
            </div>
            <div class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="container">

<?php
if (!function_exists('getDB')) {
    @include_once __DIR__ . '/../../numad/config/database.php';
}
// Función para obtener la URL en inglés de la página actual
function getCurrentPageEnglishUrl() {
   $currentPath = $_SERVER['REQUEST_URI'];

    $parts = explode('?', $currentPath, 2);
    $pathOnly = $parts[0];
    $queryString = isset($parts[1]) ? '?' . $parts[1] : '';

    // Quitar BASE_PATH (ej: /numeragic) para poder mapear las rutas
    if (defined('BASE_PATH') && BASE_PATH !== '' && strpos($pathOnly, BASE_PATH) === 0) {
        $pathOnly = substr($pathOnly, strlen(BASE_PATH));
        if ($pathOnly === '') $pathOnly = '/';
    }

    // Si estamos en un post de blog PORTUGUÉS, buscar en BD
    if (preg_match('/\/br\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        $db = getDB();
        $post = $db->fetch("SELECT slug_en FROM posts WHERE slug_br = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/en/blog/" . $post['slug_en']);
        }
    }

    // Mapeo de páginas brasileño -> inglés
    $pageMapping = [
        '/br/' => '/en/',
        '/br/tarot' => '/en/tarot',
        '/br/numeros-sorte' => '/en/lucky-numbers',
        '/br/empresas' => '/en/business',
        '/br/nomes-pessoais' => '/en/personal-names',
        '/br/caminho-vida' => '/en/life-path',
        '/br/numero-personalidade' => '/en/personality-number',
        '/br/compatibilidade' => '/en/compatibility',
        '/br/blog' => '/en/blog',
        '/br/blog/' => '/en/blog/',
        '/br/politica-privacidade' => '/en/privacy-policy',
        '/br/politica-cookies' => '/en/cookie-policy',
        '/br/termos-uso' => '/en/terms-of-use',
        '/br/aviso-legal' => '/en/legal-notice',
        '/br/sobre'   => '/en/about',
        '/br/contato' => '/en/contact',
        '/br/oraculo-numerologia' => '/en/numerology-oracle',
        // Blog posts específicos español -> brasileño

    ];

    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Default: reemplazar /br/ con /en/
    return base_url(str_replace('/br/', '/en/', $pathOnly) . $queryString);
}

// Función para obtener la URL en español de la página actual  
function getCurrentPageSpanishUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];

    $parts = explode('?', $currentPath, 2);
    $pathOnly = $parts[0];
    $queryString = isset($parts[1]) ? '?' . $parts[1] : '';

    // Quitar BASE_PATH (ej: /numeragic) para poder mapear las rutas
    if (defined('BASE_PATH') && BASE_PATH !== '' && strpos($pathOnly, BASE_PATH) === 0) {
        $pathOnly = substr($pathOnly, strlen(BASE_PATH));
        if ($pathOnly === '') $pathOnly = '/';
    }

    // Si estamos en un post de blog PORTUGUÉS, buscar en BD
    if (preg_match('/\/br\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        $db = getDB();
        $post = $db->fetch("SELECT slug_es FROM posts WHERE slug_br = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/blog/" . $post['slug_es']);
        }
    }

    // Mapeo de páginas brasileño -> español
    $pageMapping = [
        '/br/' => '/',
        '/br/tarot' => '/tarot',
        '/br/numeros-sorte' => '/numeros-suerte',
        '/br/empresas' => '/empresas',
        '/br/nomes-pessoais' => '/nombres-personales',
        '/br/caminho-vida' => '/numero-vida',
        '/br/numero-personalidade' => '/numero-personalidad',
        '/br/compatibilidade' => '/compatibilidad',
        '/br/blog' => '/blog',
        '/br/blog/' => '/blog/',
        '/br/politica-privacidade' => '/politica-privacidad',
        '/br/politica-cookies' => '/politica-cookies',
        '/br/termos-uso' => '/terminos-uso',
        '/br/aviso-legal' => '/aviso-legal',
        '/br/sobre'   => '/acerca-de',
        '/br/contato' => '/contacto',
        '/br/oraculo-numerologia' => '/oraculo-numerologia',
        // Blog posts específicos
    ];

    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Default: quitar /br/ del inicio
    return base_url(str_replace('/br/', '/', $pathOnly) . $queryString);
}

// Función para obtener la URL en portugués brasileño de la página actual
function getCurrentPageBrazilianUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];

    $parts = explode('?', $currentPath, 2);
    $pathOnly = $parts[0];
    $queryString = isset($parts[1]) ? '?' . $parts[1] : '';

    // Quitar BASE_PATH (ej: /numeragic) para poder mapear las rutas
    if (defined('BASE_PATH') && BASE_PATH !== '' && strpos($pathOnly, BASE_PATH) === 0) {
        $pathOnly = substr($pathOnly, strlen(BASE_PATH));
        if ($pathOnly === '') $pathOnly = '/';
    }

    // Si ya estamos en brasileño, devolver la misma URL
    if (strpos($pathOnly, '/br/') === 0) {
        return base_url($pathOnly . $queryString);
    }

    // Esta función se usa principalmente para los otros headers (ES/EN)
    // cuando necesiten linkear a la versión brasileña
    return base_url('/br' . $pathOnly . $queryString);
}
?>

<script>
// URLs de encuestas
const surveyUrls = {
    'es': 'https://forms.gle/9ci6nFRgAumb4Kf79',
    'en': 'https://forms.gle/bvm5rSfdiA4Vw8oc7', 
    'br': 'https://forms.gle/9ENxoWbDcmWQCRW16'
};

function showSurveyBanner() {
    // Detectar idioma actual
    let currentLang = 'es';
    if (window.location.pathname.includes('/en/')) currentLang = 'en';
    if (window.location.pathname.includes('/br/')) currentLang = 'br';
    
    // Verificar cookie específica del idioma
    const cookieName = `survey_closed_${currentLang}`;
    
    if (!getCookie(cookieName)) {
        const banner = document.getElementById('survey-banner');
        const nav = document.querySelector('.main-nav');
        banner.style.display = 'block';
        
        // Ajustar posición del nav
        if (nav) {
            nav.style.top = banner.offsetHeight + 'px';
        }
    }
}

function openSurvey() {
    let currentLang = 'es';
    if (window.location.pathname.includes('/en/')) currentLang = 'en';
    if (window.location.pathname.includes('/br/')) currentLang = 'br';
    window.open(surveyUrls[currentLang], '_blank');
}

function closeSurvey() {
    // Detectar idioma actual
    let currentLang = 'es';
    if (window.location.pathname.includes('/en/')) currentLang = 'en';
    if (window.location.pathname.includes('/br/')) currentLang = 'br';
    
    // Cookie específica por idioma
    const cookieName = `survey_closed_${currentLang}`;
    
    const banner = document.getElementById('survey-banner');
    const nav = document.querySelector('.main-nav');
    
    banner.style.display = 'none';
    setCookie(cookieName, 'true', 30);
    
    // Restaurar posición del nav
    if (nav) {
        nav.style.top = '0px';
    }
}

function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        let date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + value + expires + "; path=/";
}

function getCookie(name) {
    let nameEQ = name + "=";
    let ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

// document.addEventListener('DOMContentLoaded', showSurveyBanner); // DESACTIVADO TEMPORALMENTE
</script>