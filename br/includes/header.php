<?php
// Configuración de idiomas y URLs
$site_url = 'https://numeragic.com';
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <meta name="keywords" content="<?php echo $page_keywords; ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $site_url . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $page_description; ?>">
    <meta property="og:image" content="https://numeragic.com/br/images/og-image.jpg">
    <meta property="og:locale" content="pt_BR">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $site_url . $_SERVER['REQUEST_URI']; ?>">
    <meta property="twitter:title" content="<?php echo $page_title; ?>">
    <meta property="twitter:description" content="<?php echo $page_description; ?>">
    <meta property="twitter:image" content="https://numeragic.com/br/images/og-image.jpg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $site_url . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Hreflang -->
    <link rel="alternate" hreflang="es" href="<?php echo $site_url . getCurrentPageSpanishUrl(); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo $site_url . getCurrentPageEnglishUrl(); ?>">
    <link rel="alternate" hreflang="pt-BR" href="<?php echo $site_url . getCurrentPageBrazilianUrl(); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo $site_url . getCurrentPageSpanishUrl(); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    
    <!-- CSS -->
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/responsive.css">
    
    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Numeragic Brasil",
        "description": "<?php echo $page_description; ?>",
        "url": "<?php echo $site_url; ?>/br/",
        "inLanguage": "pt-BR",
        "publisher": {
            "@type": "Organization",
            "name": "Numeragic",
            "url": "<?php echo $site_url; ?>"
        }
    }
    </script>
</head>
<body class="<?php echo $current_page; ?>">
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="/br/" class="brand-link">
                    <span class="brand-icon">🔮</span>
                    <span class="brand-text">Numeragic</span>
                    <span class="brand-country">Brasil</span>
                </a>
            </div>
            <div class="nav-menu" id="navMenu">
                <a href="/br/" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">
                    <span class="nav-icon">🏢</span>
                    <span class="nav-text">Empresas</span>
                </a>
                <a href="/br/nomes-pessoais" class="nav-link <?php echo ($current_page == 'nomes-pessoais') ? 'active' : ''; ?>">
                    <span class="nav-icon">✨</span>
                    <span class="nav-text">Nomes</span>
                </a>
                <a href="/br/caminho-vida" class="nav-link <?php echo ($current_page == 'caminho-vida') ? 'active' : ''; ?>">
                    <span class="nav-icon">🛤️</span>
                    <span class="nav-text">Caminho de Vida</span>
                </a>
                <a href="/br/numero-personalidade" class="nav-link <?php echo ($current_page == 'numero-personalidade') ? 'active' : ''; ?>">
                    <span class="nav-icon">👁️</span>
                    <span class="nav-text">Personalidade</span>
                </a>
                <a href="/br/compatibilidade" class="nav-link <?php echo ($current_page == 'compatibilidade') ? 'active' : ''; ?>">
                    <span class="nav-icon">💕</span>
                    <span class="nav-text">Compatibilidade</span>
                </a>
                
                <a href="/br/blog" class="nav-link <?php echo (strpos($current_page, 'blog') === 0) ? 'active' : ''; ?>">
                    <span class="nav-icon">📚</span>
                    <span class="nav-text">Blog</span>
                </a>
                
                <!-- Selector de idiomas -->
                <div class="language-selector">
                    <a href="<?php echo getCurrentPageEnglishUrl(); ?>" class="language-link" title="English version">
                        <span class="flag-icon">🇺🇸</span>
                        <span class="lang-text">EN</span>
                    </a>
                    <a href="<?php echo getCurrentPageSpanishUrl(); ?>" class="language-link" title="Versión en español">
                        <span class="flag-icon">🇪🇸</span>
                        <span class="lang-text">ES</span>
                    </a>
                    <a href="<?php echo getCurrentPageBrazilianUrl(); ?>" class="language-link active" title="Versão em português">
                        <span class="flag-icon">🇧🇷</span>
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
// Función para obtener la URL en inglés de la página actual
function getCurrentPageEnglishUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];
    
    // Si ya estamos en inglés, devolver la misma URL
    if (strpos($currentPath, '/en/') === 0) {
        return $currentPath;
    }
    
    // Mapeo de páginas brasileño -> inglés
    $pageMapping = [
        '/br/' => '/en/',
        '/br/nomes-pessoais' => '/en/personal-names',
        '/br/caminho-vida' => '/en/life-path',
        '/br/numero-personalidade' => '/en/personality-number',
        '/br/compatibilidade' => '/en/compatibility',
        '/br/blog' => '/en/blog',
        '/br/blog/' => '/en/blog/',
        // Blog posts específicos (a completar según vayamos traduciendo)
        '/br/blog/o-que-e-numerologia-guia-completo' => '/en/blog/what-is-numerology-complete-guide',
        '/br/blog/como-escolher-nome-empresa-numerologia' => '/en/blog/how-to-choose-perfect-company-name-numerology',
        '/br/blog/compatibilidade-numerologica-casais-guia' => '/en/blog/numerological-compatibility-couples-guide',
        '/br/blog/como-calcular-numero-caminho-vida-passo-passo' => '/en/blog/how-to-calculate-life-path-number-step-by-step',
        '/br/blog/empresas-sucesso-numerologia-apple-google' => '/en/blog/successful-companies-numerology-apple-google',
        '/br/blog/numeros-atraem-amor-relacionamentos' => '/en/blog/numbers-that-attract-love-lasting-relationships'
    ];
    
    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$currentPath])) {
        return $pageMapping[$currentPath];
    }
    
    // Default: reemplazar /br/ con /en/
    return str_replace('/br/', '/en/', $currentPath);
}

// Función para obtener la URL en español de la página actual
function getCurrentPageSpanishUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];
    
    // Si ya estamos en español (raíz), devolver la misma URL
    if (strpos($currentPath, '/br/') !== 0 && strpos($currentPath, '/en/') !== 0) {
        return $currentPath;
    }
    
    // Mapeo de páginas brasileño -> español
    $pageMapping = [
        '/br/' => '/',
        '/br/nomes-pessoais' => '/nombres-personales',
        '/br/caminho-vida' => '/numero-vida',
        '/br/numero-personalidade' => '/numero-personalidad',
        '/br/compatibilidade' => '/compatibilidad',
        '/br/blog' => '/blog',
        '/br/blog/' => '/blog/',
        // Blog posts específicos
        '/br/blog/o-que-e-numerologia-guia-completo' => '/blog/que-es-numerologia-guia-completa',
        '/br/blog/como-escolher-nome-empresa-numerologia' => '/blog/como-elegir-nombre-empresa-numerologia',
        '/br/blog/compatibilidade-numerologica-casais-guia' => '/blog/compatibilidad-numerologica-parejas-guia',
        '/br/blog/como-calcular-numero-caminho-vida-passo-passo' => '/blog/como-calcular-numero-vida-paso-paso',
        '/br/blog/empresas-sucesso-numerologia-apple-google' => '/blog/empresas-exitosas-numerologia-apple-google',
        '/br/blog/numeros-atraem-amor-relacionamentos' => '/blog/numeros-atraen-amor-relaciones'
    ];
    
    // Si existe mapeo directo, usarlo
    if (isset($pageMapping[$currentPath])) {
        return $pageMapping[$currentPath];
    }
    
    // Default: quitar /br/ del inicio
    return str_replace('/br/', '/', $currentPath);
}

// Función para obtener la URL en portugués brasileño de la página actual
function getCurrentPageBrazilianUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];
    
    // Si ya estamos en brasileño, devolver la misma URL
    if (strpos($currentPath, '/br/') === 0) {
        return $currentPath;
    }
    
    // Mapeo de páginas español -> brasileño
    $pageMapping = [
        '/' => '/br/',
        '/nombres-personales' => '/br/nomes-pessoais',
        '/numero-vida' => '/br/caminho-vida',
        '/numero-personalidad' => '/br/numero-personalidade',
        '/compatibilidad' => '/br/compatibilidade',
        '/blog' => '/br/blog',
        '/blog/' => '/br/blog/',
        // Blog posts específicos
        '/blog/que-es-numerologia-guia-completa' => '/br/blog/o-que-e-numerologia-guia-completo',
        '/blog/como-elegir-nombre-empresa-numerologia' => '/br/blog/como-escolher-nome-empresa-numerologia',
        '/blog/compatibilidad-numerologica-parejas-guia' => '/br/blog/compatibilidade-numerologica-casais-guia',
        '/blog/como-calcular-numero-vida-paso-paso' => '/br/blog/como-calcular-numero-caminho-vida-passo-passo',
        '/blog/empresas-exitosas-numerologia-apple-google' => '/br/blog/empresas-sucesso-numerologia-apple-google',
        '/blog/numeros-atraen-amor-relaciones' => '/br/blog/numeros-atraem-amor-relacionamentos'
    ];
    
    // Mapeo de páginas inglés -> brasileño
    $englishMapping = [
        '/en/' => '/br/',
        '/en/personal-names' => '/br/nomes-pessoais',
        '/en/life-path' => '/br/caminho-vida',
        '/en/personality-number' => '/br/numero-personalidade',
        '/en/compatibility' => '/br/compatibilidade',
        '/en/blog' => '/br/blog',
        '/en/blog/' => '/br/blog/',
        // Blog posts específicos
        '/en/blog/what-is-numerology-complete-guide' => '/br/blog/o-que-e-numerologia-guia-completo',
        '/en/blog/how-to-choose-perfect-company-name-numerology' => '/br/blog/como-escolher-nome-empresa-numerologia',
        '/en/blog/numerological-compatibility-couples-guide' => '/br/blog/compatibilidade-numerologica-casais-guia',
        '/en/blog/how-to-calculate-life-path-number-step-by-step' => '/br/blog/como-calcular-numero-caminho-vida-passo-passo',
        '/en/blog/successful-companies-numerology-apple-google' => '/br/blog/empresas-sucesso-numerologia-apple-google',
        '/en/blog/numbers-that-attract-love-lasting-relationships' => '/br/blog/numeros-atraem-amor-relacionamentos'
    ];
    
    // Verificar primero mapeo español
    if (isset($pageMapping[$currentPath])) {
        return $pageMapping[$currentPath];
    }
    
    // Verificar mapeo inglés
    if (isset($englishMapping[$currentPath])) {
        return $englishMapping[$currentPath];
    }
    
    // Default: agregar /br/ al inicio (para URLs españolas sin mapeo)
    if (strpos($currentPath, '/en/') === 0) {
        return str_replace('/en/', '/br/', $currentPath);
    } else {
        return '/br' . $currentPath;
    }
}
?>