<?php
/**
 * Script manual para generar sitemaps
 * Usar solo si necesitas regenerar los sitemaps manualmente
 *
 * Uso: php generate-sitemaps.php
 * o visitar en el navegador: /blog-system/generate-sitemaps.php
 */

// Configurar paths
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);

// Cargar dependencias
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/SitemapGenerator.php';

// Generar sitemaps
$generator = new SitemapGenerator();
$result = $generator->generateAllSitemaps();

// Mostrar resultado
if ($result['success']) {
    echo "✅ Sitemaps generados exitosamente!\n\n";
    echo "Archivos generados:\n";
    echo "- sitemap.xml (índice principal)\n";
    echo "- sitemap-es.xml (español)\n";
    echo "- sitemap-en.xml (inglés)\n";
    echo "- sitemap-br.xml (portugués)\n\n";

    $last_update = $generator->getLastUpdateDate();
    if ($last_update) {
        echo "Última actualización: $last_update\n";
    }
} else {
    echo "❌ Error al generar sitemaps:\n";
    echo $result['message'] . "\n";
}

echo "\n";
