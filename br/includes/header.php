<?php
// En br/includes/header.php, reemplaza las funciones actuales con estas versiones corregidas:

// Función para obtener la URL en inglés de la página actual
function getCurrentPageEnglishUrl() {
    $currentPath = $_SERVER['REQUEST_URI'];
    
    // Mapeo de páginas brasileño -> inglés
    $pageMapping = [
        '/br/' => '/en/',
        '/br/empresas' => '/en/business',
        '/br/nomes-pessoais' => '/en/personal-names',
        '/br/caminho-vida' => '/en/life-path',
        '/br/numero-personalidade' => '/en/personality-number',
        '/br/compatibilidade' => '/en/compatibility',
        '/br/blog' => '/en/blog',
        '/br/blog/' => '/en/blog/',
        // NUEVOS: Blog posts específicos brasileño -> inglés
        '/br/blog/o-que-e-numerologia-guia-completo' => '/en/blog/what-is-numerology-complete-guide',
        '/br/blog/como-escolher-nome-empresa-numerologia' => '/en/blog/how-to-choose-perfect-company-name-numerology',
        '/br/blog/compatibilidade-numerologica-casais-guia' => '/en/blog/numerological-compatibility-couples-guide',
        '/br/blog/como-calcular-numero-vida-passo-passo' => '/en/blog/how-to-calculate-life-path-number-step-by-step',
        '/br/blog/empresas-bem-sucedidas-numerologia-apple-google' => '/en/blog/successful-companies-numerology-apple-google',
        '/br/blog/numeros-que-atraem-amor-relacionamentos-duradouros' => '/en/blog/numbers-that-attract-love-lasting-relationships'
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
    
    // Mapeo de páginas brasileño -> español
    $pageMapping = [
        '/br/' => '/',
        '/br/empresas' => '/empresas',
        '/br/nomes-pessoais' => '/nombres-personales',
        '/br/caminho-vida' => '/numero-vida',
        '/br/numero-personalidade' => '/numero-personalidad',
        '/br/compatibilidade' => '/compatibilidad',
        '/br/blog' => '/blog',
        '/br/blog/' => '/blog/',
        // NUEVOS: Blog posts específicos brasileño -> español
        '/br/blog/o-que-e-numerologia-guia-completo' => '/blog/que-es-numerologia-guia-completa',
        '/br/blog/como-escolher-nome-empresa-numerologia' => '/blog/como-elegir-nombre-empresa-numerologia',
        '/br/blog/compatibilidade-numerologica-casais-guia' => '/blog/compatibilidad-numerologica-parejas-guia',
        '/br/blog/como-calcular-numero-vida-passo-passo' => '/blog/como-calcular-numero-vida-paso-paso',
        '/br/blog/empresas-bem-sucedidas-numerologia-apple-google' => '/blog/empresas-exitosas-numerologia-apple-google',
        '/br/blog/numeros-que-atraem-amor-relacionamentos-duradouros' => '/blog/numeros-atraen-amor-relaciones'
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
    
    // Esta función se usa principalmente para los otros headers (ES/EN)
    // cuando necesiten linkear a la versión brasileña
    return '/br' . $currentPath;
}
?>