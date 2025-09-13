<?php
// Todo el PHP del debug que funciona
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/CategoryTagManager.php';

$auth = requireAuth();
$db = getDB();
$success_message = '';
$error_message = '';
$blog_manager = new BlogManager();

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'regenerate_mappings') {
            try {
                $blog_manager->regenerateURLMappings();
                $success_message = '🔄 Mapeos regenerados exitosamente.';
            } catch (Exception $e) {
                $error_message = 'Error: ' . $e->getMessage();
            }
        }
    }
}

// Obtener datos
$stats = [
    'total_posts' => $db->count("SELECT COUNT(*) FROM posts"),
    'published_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
    'draft_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
    'scheduled_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
    'total_categories' => $db->count("SELECT COUNT(*) FROM categories"),
    'total_tags' => $db->count("SELECT COUNT(*) FROM tags")
];

$recent_posts = $db->fetchAll(
    "SELECT id, title_es, status, created_at, updated_at, published_at FROM posts ORDER BY updated_at DESC LIMIT 5"
);

$scheduled_posts = $db->fetchAll(
    "SELECT id, title_es, published_at FROM posts WHERE status = 'scheduled' AND published_at > NOW() ORDER BY published_at ASC LIMIT 5"
);

$session_info = $auth->getSessionInfo();
$auto_published = $blog_manager->publishScheduledPosts();

if ($auto_published > 0) {
    $success_message = "Se auto-publicaron $auto_published posts.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Numeragic Blog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-card { background: #e3f2fd; padding: 15px; border-radius: 6px; text-align: center; }
        .stat-number { font-size: 24px; font-weight: bold; color: #1976d2; }
        .btn { padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .alert { padding: 10px; border-radius: 4px; margin: 10px 0; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        nav a { display: inline-block; margin: 5px 10px; padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔮 Admin Numeragic Blog</h1>
        
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="posts.php">Posts</a>
            <a href="post-edit.php">Nuevo Post</a>
            <a href="categories.php">Categorías</a>
            <a href="tags.php">Tags</a>
            <a href="logout.php">Cerrar Sesión</a>
        </nav>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        
        <!-- Estadísticas -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_posts'] ?></div>
                <div>Total Posts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['published_posts'] ?></div>
                <div>Publicados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['draft_posts'] ?></div>
                <div>Borradores</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['scheduled_posts'] ?></div>
                <div>Programados</div>
            </div>
        </div>
        
        <!-- Botón de regenerar mapeos -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h3>🔧 Herramientas de Mantenimiento</h3>
            <p>Actualizar mapeos de URL en header.php:</p>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <input type="hidden" name="action" value="regenerate_mappings">
                <button type="submit" class="btn" onclick="return confirm('¿Regenerar mapeos?')">
                    🔄 Regenerar Mapeos
                </button>
            </form>
        </div>
        
        <!-- Posts Recientes -->
        <h3>Posts Recientes</h3>
        <?php if (empty($recent_posts)): ?>
            <p>No hay posts.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($recent_posts as $post): ?>
                    <li>
                        <a href="post-edit.php?id=<?= $post['id'] ?>">
                            <?= htmlspecialchars($post['title_es']) ?>
                        </a>
                        - <?= $post['status'] ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        
        <p><strong>IP:</strong> <?= htmlspecialchars($_SERVER['REMOTE_ADDR']) ?></p>
        <p><strong>PHP:</strong> <?= PHP_VERSION ?></p>
    </div>
</body>
</html>