<?php
/**
 * Cron Job para auto-publicación - Sistema Blog Numeragic
 */

// Solo permitir ejecución desde línea de comandos o URL directa
if (php_sapi_name() !== 'cli' && !isset($_GET['run'])) {
    http_response_code(403);
    die('Acceso denegado');
}

require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/FileGenerator.php';

try {
    $blog_manager = new BlogManager();
    
    // Publicar posts programados
    $published_count = $blog_manager->publishScheduledPosts();
    
    if ($published_count > 0) {
        // Regenerar archivos para los posts publicados
        $file_generator = new FileGenerator();
        $file_generator->regenerateAllFiles();
        
        echo "✅ Auto-publicados: $published_count posts\n";
        logActivity('cron_autopublish', "Auto-publicados: $published_count posts");
    } else {
        echo "ℹ️ No hay posts programados para publicar\n";
    }
    
    // Limpiar logs antiguos (una vez por día)
    if (date('H') == '02') { // Solo a las 2 AM
        cleanOldLogs(30);
        echo "🧹 Logs antiguos limpiados\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error en cron: " . $e->getMessage() . "\n";
    error_log("Cron error: " . $e->getMessage());
}
?>