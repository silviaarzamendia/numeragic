<?php
/**
 * Cron Job para auto-publicación - Sistema Blog Numeragic
 */

// Solo permitir ejecución desde línea de comandos o URL directa con parámetro
if (php_sapi_name() !== 'cli' && !isset($_GET['run'])) {
    http_response_code(403);
    die('Acceso denegado. Use: ?run=1');
}

require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/FileGenerator.php';

// Buffer de salida para capturar mensajes
ob_start();

try {
    echo "🔄 Iniciando proceso de auto-publicación...\n";
    
    $blog_manager = new BlogManager();
    
    // Publicar posts programados
    $published_count = $blog_manager->publishScheduledPosts();
    
    if ($published_count > 0) {
        echo "✅ Posts auto-publicados: $published_count\n";
        
        // Regenerar archivos para los posts publicados
        echo "🔄 Regenerando archivos del blog...\n";
        $file_generator = new FileGenerator();
        $result = $file_generator->regenerateAllFiles();
        
        if ($result['success']) {
            echo "✅ Archivos regenerados correctamente\n";
        } else {
            echo "⚠️ Advertencia al regenerar archivos: " . $result['message'] . "\n";
        }
        
        logActivity('cron_autopublish', "Auto-publicados: $published_count posts");
        echo "📝 Actividad registrada en logs\n";
        
    } else {
        echo "ℹ️ No hay posts programados para publicar en este momento\n";
    }
    
    // Limpiar logs antiguos (solo una vez por día a las 2 AM)
    $current_hour = date('H');
    if ($current_hour == '02') {
        echo "🧹 Limpiando logs antiguos...\n";
        cleanOldLogs(30);
        echo "✅ Logs anteriores a 30 días eliminados\n";
        logActivity('cron_cleanup', 'Logs antiguos limpiados');
    }
    
    // Limpiar sesiones expiradas
    $auth = new Auth();
    $auth->cleanExpiredSessions();
    echo "🔐 Sesiones expiradas limpiadas\n";
    
    echo "✅ Proceso completado exitosamente\n";
    echo "⏰ Próxima ejecución programada en 1 hora\n";
    
} catch (Exception $e) {
    echo "❌ Error en cron job: " . $e->getMessage() . "\n";
    error_log("Numeragic Cron Error: " . $e->getMessage());
    
    // Registrar error en logs del sistema
    try {
        logActivity('cron_error', 'Error: ' . $e->getMessage());
    } catch (Exception $log_error) {
        error_log("Error adicional al registrar en logs: " . $log_error->getMessage());
    }
}

// Obtener salida del buffer
$output = ob_get_clean();

// Si se ejecuta desde web, mostrar salida formateada
if (php_sapi_name() !== 'cli') {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Cron Job - Numeragic Blog</title>
        <style>
            body { font-family: monospace; background: #1e1e1e; color: #00ff00; padding: 20px; }
            .container { background: #000; padding: 20px; border-radius: 8px; }
            .timestamp { color: #888; }
        </style>
    </head>
    <body>
        <div class=\"container\">
            <h2>🔮 Numeragic Blog - Cron Job</h2>
            <div class=\"timestamp\">Ejecutado: " . date('Y-m-d H:i:s') . "</div>
            <hr>
            <pre>" . htmlspecialchars($output) . "</pre>
            <hr>
            <small>Este proceso se ejecuta automáticamente cada hora via cron job.</small>
        </div>
    </body>
    </html>";
} else {
    // Si se ejecuta desde línea de comandos, mostrar salida simple
    echo $output;
}

// Incluir clase Auth si no está incluida
if (!class_exists('Auth')) {
    require_once '../blog-system/classes/Auth.php';
}
?>