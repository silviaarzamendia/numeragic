<?php
/**
 * Script de limpieza automática para enlaces compartidos
 * Ejecutar diariamente via cron job
 * 
 * Comando cron sugerido (a las 2 AM diario):
 * 0 2 * * * /usr/bin/php /home/usuario/public_html/cron/cleanup-shares.php
 */

// Evitar ejecución desde navegador web
if (php_sapi_name() !== 'cli' && !isset($_GET['force_cleanup'])) {
    http_response_code(403);
    die('Este script solo puede ejecutarse desde línea de comandos o con parámetro force_cleanup.');
}

// Incluir configuración de base de datos
require_once '../blog-system/config/database.php';

echo "🗑️ Iniciando limpieza de enlaces compartidos expirados...\n";
echo "Fecha/Hora: " . date('Y-m-d H:i:s') . "\n\n";

try {
    $db = getDB();
    
    // Contar registros expirados antes de borrar
    $count_query = "SELECT COUNT(*) as expired_count FROM shared_calculations WHERE expires_at < NOW()";
    $count_result = $db->fetch($count_query);
    $expired_count = $count_result['expired_count'] ?? 0;
    
    if ($expired_count > 0) {
        echo "📊 Encontrados {$expired_count} enlaces expirados para eliminar.\n";
        
        // Obtener algunos ejemplos para el log (opcional)
        $examples_query = "SELECT short_id, calculator_type, created_at, expires_at 
                          FROM shared_calculations 
                          WHERE expires_at < NOW() 
                          LIMIT 5";
        $examples = $db->fetchAll($examples_query);
        
        echo "📋 Ejemplos de enlaces a eliminar:\n";
        foreach ($examples as $example) {
            $days_expired = floor((time() - strtotime($example['expires_at'])) / 86400);
            echo "   - {$example['short_id']} ({$example['calculator_type']}) - Expiró hace {$days_expired} días\n";
        }
        echo "\n";
        
        // Ejecutar limpieza
        $delete_query = "DELETE FROM shared_calculations WHERE expires_at < NOW()";
        $stmt = $db->query($delete_query);
        $deleted_count = $stmt->rowCount();
        
        echo "✅ Limpieza completada: {$deleted_count} enlaces eliminados.\n";
        
        // Log de actividad (usar tu sistema existente)
        logActivity('cleanup_shares', "Eliminados {$deleted_count} enlaces expirados");
        
    } else {
        echo "✨ No hay enlaces expirados para eliminar.\n";
    }
    
    // Estadísticas adicionales
    $stats_query = "SELECT 
                      COUNT(*) as total_active,
                      COUNT(CASE WHEN created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 END) as created_today,
                      COUNT(CASE WHEN views > 0 THEN 1 END) as viewed_links,
                      SUM(views) as total_views
                    FROM shared_calculations 
                    WHERE expires_at > NOW()";
    $stats = $db->fetch($stats_query);
    
    echo "\n📈 Estadísticas actuales:\n";
    echo "   - Enlaces activos: {$stats['total_active']}\n";
    echo "   - Creados hoy: {$stats['created_today']}\n";
    echo "   - Enlaces visitados: {$stats['viewed_links']}\n";
    echo "   - Total de visitas: {$stats['total_views']}\n";
    
    // Advertir si hay demasiados enlaces activos (posible problema)
    if ($stats['total_active'] > 1000) {
        echo "\n⚠️ ADVERTENCIA: Más de 1000 enlaces activos. Revisar configuración.\n";
        logActivity('cleanup_warning', "Más de 1000 enlaces activos: {$stats['total_active']}");
    }
    
    echo "\n🎯 Limpieza finalizada exitosamente.\n";
    
} catch (Exception $e) {
    $error_msg = "Error en limpieza automática: " . $e->getMessage();
    echo "❌ ERROR: {$error_msg}\n";
    
    // Log del error
    error_log($error_msg);
    if (function_exists('logActivity')) {
        logActivity('cleanup_error', $error_msg);
    }
    
    exit(1); // Código de error para el cron
}

echo "\n" . str_repeat("=", 50) . "\n";
?>