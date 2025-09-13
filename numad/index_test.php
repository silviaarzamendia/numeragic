<?php
/**
 * VERSIÓN DE PRUEBA - Dashboard Admin Numeragic
 * Sin autenticación para identificar el problema
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/CategoryTagManager.php';

echo "<!-- Paso 1: Archivos incluidos -->\n";

// NO usar requireAuth() por ahora
$db = getDB();
echo "<!-- Paso 2: Base de datos conectada -->\n";

$success_message = '';
$error_message = '';
$blog_manager = new BlogManager();

echo "<!-- Paso 3: BlogManager instanciado -->\n";

// Obtener estadísticas básicas
try {
    $stats = [
        'total_posts' => $db->count("SELECT COUNT(*) FROM posts"),
        'published_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
        'draft_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
        'scheduled_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
        'total_categories' => $db->count("SELECT COUNT(*) FROM categories"),
        'total_tags' => $db->count("SELECT COUNT(*) FROM tags")
    ];
    echo "<!-- Paso 4: Estadísticas obtenidas -->\n";
} catch (Exception $e) {
    die("ERROR EN ESTADÍSTICAS: " . $e->getMessage());
}

// Obtener posts recientes
try {
    $recent_posts = $db->fetchAll(
        "SELECT id, title_es, status, created_at, updated_at, published_at  
         FROM posts 
         ORDER BY updated_at DESC 
         LIMIT 5"
    );
    echo "<!-- Paso 5: Posts recientes obtenidos -->\n";
} catch (Exception $e) {
    die("ERROR EN POSTS RECIENTES: " . $e->getMessage());
}

// Mock session info para la prueba
$session_info = [
    'login_time' => time(),
    'last_activity' => time(),
    'ip_address' => $_SERVER['REMOTE_ADDR'],
    'session_id' => 'test-session'
];

echo "<!-- Paso 6: Datos preparados, generando HTML -->\n";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEST - Dashboard Admin</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-card { background: #e3f2fd; padding: 15px; border-radius: 6px; text-align: center; }
        .stat-number { font-size: 24px; font-weight: bold; color: #1976d2; }
        .stat-label { color: #666; margin-top: 5px; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .post-list { list-style: none; padding: 0; }
        .post-item { padding: 10px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 TEST Dashboard - Admin Numeragic</h1>
        <p><strong>Modo de prueba activo</strong> - Sin autenticación</p>
        
        <div class="alert-success">
            ✅ Si puedes ver esta página, el problema está en la autenticación (requireAuth)
        </div>
        
        <!-- Estadísticas -->
        <h2>Estadísticas</h2>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_posts']; ?></div>
                <div class="stat-label">Total Posts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['published_posts']; ?></div>
                <div class="stat-label">Publicados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['draft_posts']; ?></div>
                <div class="stat-label">Borradores</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['scheduled_posts']; ?></div>
                <div class="stat-label">Programados</div>
            </div>
        </div>
        
        <!-- Posts Recientes -->
        <h2>Posts Recientes</h2>
        <?php if (empty($recent_posts)): ?>
            <p>No hay posts todavía.</p>
        <?php else: ?>
            <ul class="post-list">
                <?php foreach ($recent_posts as $post): ?>
                    <li class="post-item">
                        <strong><?php echo htmlspecialchars($post['title_es']); ?></strong>
                        <br><small>Estado: <?php echo $post['status']; ?> | 
                        Actualizado: <?php echo date('d/m/Y H:i', strtotime($post['updated_at'])); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        
        <!-- Información del Sistema -->
        <h2>Info del Sistema</h2>
        <ul>
            <li><strong>PHP:</strong> <?php echo PHP_VERSION; ?></li>
            <li><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></li>
            <li><strong>IP:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?></li>
        </ul>
        
        <hr>
        <p><strong>Conclusión:</strong> Si esta página carga correctamente, el problema está en <code>requireAuth()</code> o en algún procesamiento específico del POST en tu index.php principal.</p>
        <p><a href="index.php">← Volver al index original</a></p>
    </div>
</body>
</html>