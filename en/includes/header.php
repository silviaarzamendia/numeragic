<?php
// Cargar funciones helper (base_url, asset, image_url, site_url)
require_once __DIR__ . '/../../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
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
    <title><?php echo isset($page_title) ? $page_title : 'Free Numerology Calculator | Name, Business, Couple - Numeragic'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Free numerology calculator for names, businesses and couple compatibility. Discover your numerological energy instantly.'; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : 'free numerology, numerology calculator, business numerology, couple compatibility, lucky numbers'; ?>">
    <meta name="author" content="Numeragic">
    <meta name="robots" content="index, follow">
    
    <link rel="icon" type="image/png" href="<?php echo image_url("favicon-96x96.png"); ?>" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo image_url("favicon.svg"); ?>" />
    <link rel="shortcut icon" href="<?php echo image_url("favicon.ico"); ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo image_url("apple-touch-icon.png"); ?>" />
    <meta name="apple-mobile-web-app-title" content="Numeragic" />
    <link rel="manifest" href="<?php echo image_url('site.webmanifest'); ?>" />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : 'Free Numerology Calculator | Name, Business, Couple - Numeragic'; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : 'Free numerology calculator for names, businesses and couple compatibility. Discover your numerological energy instantly.'; ?>">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <meta property="og:site_name" content="Numeragic">
    <meta property="og:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="es_ES">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? $page_title : 'Free Numerology Calculator | Name, Business, Couple - Numeragic'; ?>">
    <meta name="twitter:description" content="<?php echo isset($page_description) ? $page_description : 'Free numerology calculator for names, businesses and couple compatibility. Discover your numerological energy instantly.'; ?>">
    <meta name="twitter:image" content="<?php echo isset($og_image) ? $og_image : site_url('/images/og-image2.jpg'); ?>">
    <!-- Alternate language versions -->
    <link rel="alternate" hreflang="en" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?'); ?>">
    <link rel="alternate" hreflang="es" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageSpanishUrl(), '?'); ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageBrazilianUrl(), '?'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . strtok(getCurrentPageSpanishUrl(), '?'); ?>">
    
    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "Numeragic - Numerology Calculator",
      "description": "Free tool to calculate numerology for names, businesses and couple compatibility. Discover your numerological energy.",
      "url": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>",
      "applicationCategory": "EntertainmentApplication",
      "operatingSystem": "Web",
      "inLanguage": "en",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      },
      "featureList": [
        "Name numerology calculation",
        "Business numerology",
        "Couple compatibility",
        "Lucky numbers",
        "Life path"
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
    <link rel="stylesheet" href="<?php echo asset('css/blog-nuevo.css?v=1.7'); ?>">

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


<!-- BANNER DESACTIVADO TEMPORALMENTE
   <div id="survey-banner" style="background: #e91e63; color: white; padding: 8px 0; text-align: center; position: fixed; display: none; width: 100%; z-index: 2000; top: 0; font-size: 14px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative;">
        <span>🎯 <strong>Your opinion helps us improve Numeragic</strong> - Only 2 mins</span>
        <button onclick="openSurvey()" style="background: #04E762; color: #e91e63; border: none; padding: 4px 10px; margin-left: 12px; border-radius: 3px; cursor: pointer; font-weight: bold; font-size: 13px;">
            Answer
        </button>
        <button onclick="closeSurvey()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: white; font-size: 16px; cursor: pointer; padding: 2px 6px;">
            ×
        </button>
    </div>
</div>
-->


    <!-- Navigation Menu -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo base_url("/en/"); ?>" title="Go to Numeragic homepage - Numerology calculator">
                    <img src="<?php echo image_url('logo-numeragic.svg'); ?>" 
                         alt="Numeragic - Numerology calculator for business names and lucky numbers" 
                         class="logo">
                </a>
            </div>
            
            
            <div class="nav-menu" id="navMenu">
                <a href="<?php echo base_url('/en/'); ?>" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">
               <span class="nav-icon"><img src="<?php echo image_url('inicio.svg'); ?>" /></span>
                <span class="nav-text">Home</span>
            </a>
                 <a href="<?php echo base_url('/en/business'); ?>" class="nav-link <?php echo ($current_page == 'business') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('empresas.svg'); ?>" /></span>
                    <span class="nav-text">Business</span>
                </a>
                <a href="<?php echo base_url('/en/lucky-numbers'); ?>" class="nav-link <?php echo ($current_page == 'lucky-numbers') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('suerte.svg'); ?>" /></span>
                    <span class="nav-text">Luck</span>
                </a>
               
                <a href="<?php echo base_url('/en/personal-names'); ?>" class="nav-link <?php echo ($current_page == 'personal-names') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('nombres.svg'); ?>" /></span>
                    <span class="nav-text">Names</span>
                </a>
                <a href="<?php echo base_url('/en/life-path'); ?>" class="nav-link <?php echo ($current_page == 'life-path') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('camino.svg'); ?>" /></span>
                    <span class="nav-text">Life Path</span>
                </a>
                <a href="<?php echo base_url('/en/personality-number'); ?>" class="nav-link <?php echo ($current_page == 'personality-number') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('personalidad.svg'); ?>" /></span>
                    <span class="nav-text">Personality</span>
                </a>
                <a href="<?php echo base_url('/en/compatibility'); ?>" class="nav-link <?php echo ($current_page == 'compatibility') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('compatibilidad.svg'); ?>" /></span>
                    <span class="nav-text">Compatibility</span>
                </a>
                <a href="<?php echo base_url('/en/tarot'); ?>" class="nav-link <?php echo ($current_page == 'tarot') ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('tarot.svg'); ?>" /></span>
                    <span class="nav-text">Tarot</span>
                </a>
                
                <a href="<?php echo base_url('/en/blog/'); ?>" class="nav-link <?php echo (strpos($current_page, 'blog') === 0) ? 'active' : ''; ?>">
                    <span class="nav-icon"><img src="<?php echo image_url('blog.svg'); ?>" /></span>
                    <span class="nav-text">Blog</span>
                </a>
                
                <!-- Language selector --> 
                <div class="language-selector">
                    <a href="<?php echo getCurrentPageEnglishUrl(); ?>" class="language-link active" title="English version">
                        <span class="flag-icon"><img src="<?php echo image_url('en.svg'); ?>" /></span>
                        <span class="lang-text">EN</span>
                    </a>
                    <a href="<?php echo getCurrentPageSpanishUrl(); ?>" class="language-link" title="Versión en español">
                        <span class="flag-icon"><img src="<?php echo image_url('es.svg'); ?>" /></span>
                        <span class="lang-text">ES</span>
                    </a>
                    <a href="<?php echo getCurrentPageBrazilianUrl(); ?>" class="language-link" title="Versão em português">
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

// Function to get English URL of current page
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

    // If already in English, return same URL
    if (strpos($pathOnly, '/en/') === 0) {
        return base_url($pathOnly . $queryString);
    }

    // Mapping from Spanish -> English pages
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
        // Blog posts específicos

    ];

    // If direct mapping exists, use it
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // Default: add /en/ to the beginning
    return base_url('/en' . $pathOnly . $queryString);
}

// Function to get Spanish URL of current page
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

    // Si estamos en un post de blog INGLÉS, buscar en BD
    if (preg_match('/\/en\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        $db = getDB();
        $post = $db->fetch("SELECT slug_es FROM posts WHERE slug_en = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/blog/" . $post['slug_es']);
        }
    }

    // Mapping from English -> Spanish pages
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
        '/en/about'   => '/acerca-de',
        '/en/contact' => '/contacto',
        '/en/numerology-oracle' => '/oraculo-numerologia',
        // Blog posts específicos

    ];

    // If direct mapping exists, use it
    if (isset($pageMapping[$pathOnly])) {
        return base_url($pageMapping[$pathOnly] . $queryString);
    }

    // If not in English path, return same URL
    if (strpos($pathOnly, '/en/') !== 0) {
        return base_url($pathOnly . $queryString);
    }

    // Default: remove /en/ from beginning
    return base_url(str_replace('/en/', '/', $pathOnly) . $queryString);
}

// Function to get Brazilian Portuguese URL of current page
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

    // Si estamos en un post de blog INGLÉS, buscar en BD
    if (preg_match('/\/en\/blog\/([^\/]+)$/', $pathOnly, $matches)) {
        $current_slug = $matches[1];
        $db = getDB();
        $post = $db->fetch("SELECT slug_br FROM posts WHERE slug_en = ? AND status = 'published'", [$current_slug]);
        if ($post) {
            return base_url("/br/blog/" . $post['slug_br']);
        }
    }

    // Mapping from English -> Brazilian pages
    $pageMapping = [
        '/en/' => '/br/',
        '/en/tarot' => '/br/tarot',
        '/en/lucky-numbers' => '/br/numeros-sorte',
        '/en/business' => '/br/empresas',
        '/en/personal-names' => '/br/nomes-pessoais',
        '/en/life-path' => '/br/caminho-vida',
        '/en/personality-number' => '/br/numero-personalidade',
        '/en/compatibility' => '/br/compatibilidade',
        '/en/blog' => '/br/blog',
        '/en/blog/' => '/br/blog/',
        '/en/privacy-policy' => '/br/politica-privacidade',
        '/en/cookie-policy' => '/br/politica-cookies',
        '/en/terms-of-use' => '/br/termos-uso',
        '/en/legal-notice' => '/br/aviso-legal',
        '/en/about'   => '/br/sobre',
        '/en/contact' => '/br/contato',
        '/en/numerology-oracle' => '/br/oraculo-numerologia',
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