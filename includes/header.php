<?php
// Cargar funciones helper
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="es">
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
    <title><?php echo isset($page_title) ? $page_title : 'Calculadora de Numerología Gratis | Nombre, Empresa, Pareja - Numeragic'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerología para nombres, empresas y compatibilidad de pareja. Descubre tu energía numerológica al instante.'; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : 'numerología gratis, calculadora numerológica, numerología empresarial, compatibilidad pareja, números suerte'; ?>">
    <meta name="author" content="Numeragic">
    <meta name="robots" content="index, follow">
    
    <link rel="icon" type="image/png" href="<?php echo image_url('favicon-96x96.png'); ?>" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo image_url('favicon.svg'); ?>" />
    <link rel="shortcut icon" href="<?php echo image_url('favicon.ico'); ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo image_url('apple-touch-icon.png'); ?>" />
    <meta name="apple-mobile-web-app-title" content="Numeragic" />
    <link rel="manifest" href="<?php echo image_url('site.webmanifest'); ?>" />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : 'Calculadora de Numerología Gratis | Nombre, Empresa, Pareja - Numeragic'; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerología para nombres, empresas y compatibilidad de pareja. Descubre tu energía numerológica al instante.'; ?>">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <meta property="og:site_name" content="Numeragic">
    <meta property="og:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:locale" content="es_ES">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? $page_title : 'Calculadora de Numerología Gratis | Nombre, Empresa, Pareja - Numeragic'; ?>">
    <meta name="twitter:description" content="<?php echo isset($page_description) ? $page_description : 'Calculadora gratuita de numerología para nombres, empresas y compatibilidad de pareja. Descubre tu energía numerológica al instante.'; ?>">
    <meta property="og:locale:alternate" content="en_US">
    <meta name="twitter:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">
    
    <!-- Alternate language versions - CORREGIDO -->
    <link rel="alternate" hreflang="es" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageEnglishUrl(), '?'); ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageBrazilianUrl(), '?'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "Numeragic - Calculadora de Numerología",
      "description": "Herramienta gratuita para calcular la numerología de nombres, empresas y compatibilidad de pareja. Descubre tu energía numerológica.",
      "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
      "applicationCategory": "EntertainmentApplication",
      "operatingSystem": "Web",
      "inLanguage": "es",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      },
      "featureList": [
        "Cálculo de numerología de nombres",
        "Numerología empresarial",
        "Compatibilidad de pareja",
        "Números de la suerte",
        "Camino de vida"
      ],
      "author": { 
        "@type": "Organization",
        "name": "Numeragic",
        "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
        "logo": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>/images/logo-numeragic.svg"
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
    <link rel="stylesheet" href="<?php echo asset('css/blog-nuevo.css?v=1.9'); ?>">

    <!-- BASE_PATH for JavaScript -->
    <script>
        window.BASE_PATH = '<?php echo BASE_PATH; ?>';
    </script>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W9W5GXHD"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->



<!-- BANNER DE ENCUESTA - AGREGAR AQUÍ -->
<!-- BANNER DESACTIVADO TEMPORALMENTE
   <div id="survey-banner" style="background: #e91e63; color: white; padding: 8px 0; text-align: center; position: fixed; display: none; width: 100%; z-index: 2000; top: 0; font-size: 14px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative;">
        <span>🎯 <strong>Tu opinión nos ayuda a mejorar Numeragic</strong> - Solo 2 min</span>
        <button onclick="openSurvey()" style="background: #04E762; color: #e91e63; border: none; padding: 4px 10px; margin-left: 12px; border-radius: 3px; cursor: pointer; font-weight: bold; font-size: 13px;">
            Responder
        </button>
        <button onclick="closeSurvey()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: white; font-size: 16px; cursor: pointer; padding: 2px 6px;">
            ×
        </button>
    </div>
</div>
-->


    <!-- Menú de Navegación -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo base_url('/'); ?>" title="Ir a la página principal de Numeragic - Calculadora de numerología">
                    <img src="<?php echo image_url('logo-numeragic.svg'); ?>"
                         alt="Numeragic - Números de la Suerte y Calculadoras de Numerología"
                         class="logo">
                </a>
            </div>
            <div class="nav-menu" id="navMenu">
                <a href="<?php echo base_url("/"); ?>" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("inicio.svg"); ?>" /></span>
                    <span class="nav-text">Inicio</span>
                </a>
               <a href="<?php echo base_url("/empresas"); ?>" class="nav-link <?php echo ($current_page == 'empresas') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("empresas.svg"); ?>" /></span>
                    <span class="nav-text">Empresas</span>
                </a>
                <a href="<?php echo base_url("/numeros-suerte"); ?>" class="nav-link <?php echo ($current_page == 'numeros-suerte') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("suerte.svg"); ?>" /></span>
                    <span class="nav-text">Suerte</span>
                    </a>
                    
                <a href="<?php echo base_url("/nombres-personales"); ?>" class="nav-link <?php echo ($current_page == 'nombres-personales') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("nombres.svg"); ?>" /></span>
                    <span class="nav-text">Nombres</span>
                </a>
                <a href="<?php echo base_url("/numero-vida"); ?>" class="nav-link <?php echo ($current_page == 'numero-vida') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("camino.svg"); ?>" /></span>
                    <span class="nav-text">Vida</span>
                </a>
                <a href="<?php echo base_url("/numero-personalidad"); ?>" class="nav-link <?php echo ($current_page == 'numero-personalidad') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("personalidad.svg"); ?>" /></span>
                    <span class="nav-text">Personalidad</span>
                </a>
                <a href="<?php echo base_url("/compatibilidad"); ?>" class="nav-link <?php echo ($current_page == 'compatibilidad') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("compatibilidad.svg"); ?>" /></span>
                    <span class="nav-text">Compatibilidad</span>
                </a>
                 <a href="<?php echo base_url("/tarot"); ?>" class="nav-link <?php echo ($current_page == 'tarot') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("tarot.svg"); ?>" /></span>
                    <span class="nav-text">Tarot</span>
                </a>
                
                
                <a href="<?php echo base_url("/blog/"); ?>" class="nav-link <?php echo (strpos($current_page, 'blog') === 0) ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url("blog.svg"); ?>" /></span>
                    <span class="nav-text">Blog</span>
                </a>
                
                <!-- Selector de idiomas -->
                <div class="language-selector">
                    <a href="<?php echo getCurrentPageEnglishUrl(); ?>" class="language-link" title="English version">
                        <span class="flag-icon"><img src="<?php echo image_url("en.svg"); ?>" /></span>
                        <span class="lang-text">EN</span>
                    </a>
                    <a href="<?php echo getCurrentPageSpanishUrl(); ?>" class="language-link active" title="Versión en español">
                        <span class="flag-icon"><img src="<?php echo image_url("es.svg"); ?>" /></span>
                        <span class="lang-text">ES</span>
                    </a>
                    <a href="<?php echo getCurrentPageBrazilianUrl(); ?>" class="language-link" title="Versão em português">
                        <span class="flag-icon"><img src="<?php echo image_url("br.svg"); ?>" /></span>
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
    @include_once $_SERVER['DOCUMENT_ROOT'] . '/blog-system/config/database.php';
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

    // Si estamos en un post de blog ESPAÑOL, buscar en BD
    if (preg_match('/\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        $db = getDB();
        $post = $db->fetch("SELECT slug_en FROM posts WHERE slug_es = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/en/blog/" . $post['slug_en']);
        }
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

    // Mapeo de páginas español -> inglés
    $pageMapping = [
        '/' => '/en/',
        '/tarot' => '/en/tarot',
        '/numeros-suerte' => '/en/lucky-numbers',
        '/nombres-personales' => '/en/personal-names',
        '/numero-vida' => '/en/life-path',
        '/numero-personalidad' => '/en/personality-number',
        '/compatibilidad' => '/en/compatibility',
        '/empresas' => '/en/business',
        '/blog' => '/en/blog',
        '/blog/' => '/en/blog/',
        '/politica-privacidad' => '/en/privacy-policy',
        '/politica-cookies' => '/en/cookie-policy',
        '/terminos-uso' => '/en/terms-of-use',
        '/aviso-legal' => '/en/legal-notice',
        '/acerca-de' => '/en/about',
        '/contacto'  => '/en/contact',
        '/oraculo-numerologia' => '/en/numerology-oracle',
        // Blog posts específicos

    ];

    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Si no existe mapeo, asumir que ya está en inglés o crear mapeo básico
    if (strpos($pathOnly, '/en/') === 0) {
        return base_url($pathOnly . $queryString); // Ya está en inglés
    }

    // Default: agregar /en/ al inicio
    return base_url('/en' . $pathOnly . $queryString);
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

    // Si ya estamos en español (sin /en/), devolver la misma URL
    if (strpos($pathOnly, '/en/') !== 0) {
        return base_url($pathOnly . $queryString);
    }

    // Mapeo de páginas inglés -> español
    $pageMapping = [
        '/en/' => '/',
        '/en/tarot' => '/tarot',
        '/en/lucky-numbers' => '/numeros-suerte',
        '/en/personal-names' => '/nombres-personales',
        '/en/life-path' => '/numero-vida',
        '/en/personality-number' => '/numero-personalidad',
        '/en/compatibility' => '/compatibilidad',
        '/en/business' => '/empresas',
        '/en/blog' => '/blog',
        '/en/blog/' => '/blog/',
        '/en/privacy-policy' => '/politica-privacidad',
        '/en/cookie-policy' => '/politica-cookies',
        '/en/terms-of-use' => '/terminos-uso',
        '/en/legal-notice' => '/aviso-legal',
        '/en/about' => '/acerca-de',
        // Blog posts específicos
        '/en/blog/what-is-numerology-complete-guide' => '/blog/que-es-numerologia-guia-completa',
        '/en/blog/how-to-choose-perfect-company-name-numerology' => '/blog/como-elegir-nombre-empresa-numerologia',
        '/en/blog/numerological-compatibility-couples-guide' => '/blog/compatibilidad-numerologica-parejas-guia',
        '/en/blog/how-to-calculate-life-path-number-step-by-step' => '/blog/como-calcular-numero-vida-paso-paso',
        '/en/blog/successful-companies-numerology-apple-google' => '/blog/empresas-exitosas-numerologia-apple-google',
        '/en/blog/numbers-that-attract-love-lasting-relationships' => '/blog/numeros-atraen-amor-relaciones',
        '/en/blog/numerological-analysis-donald-trump-business-empire' => '/blog/analisis-numerologico-donald-trump-imperio-empresarial',
        '/en/blog/why-take-couple-compatibility-test-complete-guide' => '/blog/test-compatibilidad-pareja'
    ];

    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Default: quitar /en/ del inicio
    return base_url(str_replace('/en/', '/', $pathOnly) . $queryString);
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

    if (preg_match('/\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        // Consultar BD para obtener el slug en portugués
        $db = getDB();
        $post = $db->fetch("SELECT slug_br FROM posts WHERE slug_es = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/br/blog/" . $post['slug_br']);
        }
    }

    // Mapeo de páginas español -> brasileño
    $pageMapping = [
        '/' => '/br/',
        '/tarot' => '/br/tarot',
        '/numeros-suerte' => '/br/numeros-sorte',
        '/empresas' => '/br/empresas',
        '/nombres-personales' => '/br/nomes-pessoais',
        '/numero-vida' => '/br/caminho-vida',
        '/numero-personalidad' => '/br/numero-personalidade',
        '/compatibilidad' => '/br/compatibilidade',
        '/blog' => '/br/blog',
        '/blog/' => '/br/blog/',
        '/politica-privacidad' => '/br/politica-privacidade',
        '/politica-cookies' => '/br/politica-cookies',
        '/terminos-uso' => '/br/termos-uso',
        '/aviso-legal' => '/br/aviso-legal',
        '/acerca-de' => '/br/sobre',
        '/contacto'  => '/br/contato',
        '/oraculo-numerologia' => '/br/oraculo-numerologia',
        // Blog posts específicos español -> brasileño

    ];

    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Default: agregar /br/ al inicio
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