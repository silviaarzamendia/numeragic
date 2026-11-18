<?php
/**
 * Dashboard Principal - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/CategoryTagManager.php';

// Verificar autenticación
try {
    $auth = requireAuth();
} catch (Exception $e) {
    error_log("Auth error: " . $e->getMessage());
    header('Location: login.php');
    exit;
}
$db = getDB();

$success_message = '';
$error_message = '';
$blog_manager = new BlogManager();
// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        // ✅ NUEVA ACCIÓN: Regenerar mapeos manualmente
        if ($action === 'regenerate_mappings') {
            try {
                //$blog_manager = new BlogManager();
                $blog_manager->regenerateURLMappings();
                $success_message = '🔄 Mapeos de URL regenerados exitosamente. El archivo header.php ha sido actualizado.';
            } catch (Exception $e) {
                $error_message = 'Error regenerando mapeos: ' . $e->getMessage();
            }
        }

        if ($action === 'update_sitemaps') {
            try {
                $posts = $db->fetchAll(
                    "SELECT slug_es, slug_en, slug_br, published_at
                     FROM posts
                     WHERE status = 'published'
                     AND slug_es IS NOT NULL AND slug_en IS NOT NULL AND slug_br IS NOT NULL
                     ORDER BY published_at DESC"
                );

                $today = date('Y-m-d\TH:i:s\Z');

                $sitemaps = [
                    'es' => ['path' => realpath(__DIR__ . '/../sitemap-es.xml'), 'base' => 'https://numeragic.com/blog/',    'slug' => 'slug_es'],
                    'en' => ['path' => realpath(__DIR__ . '/../sitemap-en.xml'), 'base' => 'https://numeragic.com/en/blog/', 'slug' => 'slug_en'],
                    'br' => ['path' => realpath(__DIR__ . '/../sitemap-br.xml'), 'base' => 'https://numeragic.com/br/blog/', 'slug' => 'slug_br'],
                ];

                $updated = 0;
                $added = 0;

                foreach ($sitemaps as $lang => $cfg) {
                    $path = $cfg['path'];
                    if (!$path || !file_exists($path)) {
                        throw new Exception("Sitemap $lang no encontrado: " . __DIR__ . "/../sitemap-$lang.xml");
                    }
                    if (!is_writable($path)) {
                        throw new Exception("Sin permiso de escritura: $path");
                    }

                    libxml_use_internal_errors(true);
                    $dom = new DOMDocument('1.0', 'UTF-8');
                    $dom->preserveWhiteSpace = false;
                    $dom->formatOutput = true;
                    if (!$dom->load($path)) {
                        $errs = implode('; ', array_map(fn($e) => trim($e->message), libxml_get_errors()));
                        throw new Exception("Error cargando sitemap-$lang.xml: $errs");
                    }

                    // Indexar <loc> existentes usando getElementsByTagName — sin XPath ni namespace
                    $existingLocs = [];
                    $locNodes = $dom->getElementsByTagName('loc');
                    for ($i = 0; $i < $locNodes->length; $i++) {
                        $locNode = $locNodes->item($i);
                        $existingLocs[trim($locNode->textContent)] = $locNode->parentNode;
                    }

                    foreach ($posts as $post) {
                        $loc = $cfg['base'] . $post[$cfg['slug']];
                        $postLastmod = $post['published_at']
                            ? date('Y-m-d\TH:i:s\Z', strtotime($post['published_at']))
                            : $today;

                        if (isset($existingLocs[$loc])) {
                            $urlNode = $existingLocs[$loc];
                            $lastmodList = $urlNode->getElementsByTagName('lastmod');
                            if ($lastmodList->length > 0) {
                                $lastmodList->item(0)->nodeValue = $postLastmod;
                            } else {
                                $urlNode->appendChild($dom->createElement('lastmod', $postLastmod));
                            }
                            $updated++;
                        } else {
                            $urlNode = $dom->createElement('url');
                            $urlNode->appendChild($dom->createElement('loc', $loc));
                            $urlNode->appendChild($dom->createElement('lastmod', $today));
                            $urlNode->appendChild($dom->createElement('changefreq', 'monthly'));
                            $urlNode->appendChild($dom->createElement('priority', '0.7'));
                            $dom->documentElement->appendChild($urlNode);
                            $added++;
                        }
                    }

                    if ($dom->save($path) === false) {
                        throw new Exception("Error escribiendo sitemap-$lang.xml en $path");
                    }
                }

                // Actualizar lastmod de todas las entradas en sitemap.xml general
                $mainSitemapPath = realpath(__DIR__ . '/../sitemap.xml');
                if ($mainSitemapPath && file_exists($mainSitemapPath) && is_writable($mainSitemapPath)) {
                    $mainDom = new DOMDocument('1.0', 'UTF-8');
                    $mainDom->preserveWhiteSpace = false;
                    $mainDom->formatOutput = true;
                    if ($mainDom->load($mainSitemapPath)) {
                        $lastmodNodes = $mainDom->getElementsByTagName('lastmod');
                        for ($i = 0; $i < $lastmodNodes->length; $i++) {
                            $lastmodNodes->item($i)->nodeValue = $today;
                        }
                        $mainDom->save($mainSitemapPath);
                    }
                }

                $success_message = "🗺️ Sitemaps actualizados: $updated URLs actualizadas, $added URLs nuevas agregadas.";
                logActivity('sitemaps_updated', "Sitemaps blog actualizados: $updated actualizadas, $added nuevas");
            } catch (Exception $e) {
                $error_message = 'Error actualizando sitemaps: ' . $e->getMessage();
                error_log("Error update_sitemaps: " . $e->getMessage());
            }
        }
    }
}

// Obtener estadísticas
$stats = [
    'total_posts' => $db->count("SELECT COUNT(*) FROM posts"),
    'published_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
    'draft_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
    'scheduled_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
    'total_categories' => $db->count("SELECT COUNT(*) FROM categories"),
    'total_tags' => $db->count("SELECT COUNT(*) FROM tags")
];

// Obtener posts recientes
$recent_posts = $db->fetchAll(
    "SELECT id, title_es, status, created_at, updated_at, published_at  
     FROM posts 
     ORDER BY updated_at DESC 
     LIMIT 5"
);

// Obtener posts programados próximos
$scheduled_posts = $db->fetchAll(
    "SELECT id, title_es, published_at 
     FROM posts 
     WHERE status = 'scheduled' AND published_at > NOW()
     ORDER BY published_at ASC 
     LIMIT 5"
);

// Obtener información de la sesión
$session_info = $auth->getSessionInfo();

// Procesar auto-publicación
//$blog_manager = new BlogManager();
$auto_published = $blog_manager->publishScheduledPosts();

if ($auto_published > 0) {
    $success_message = "Se han auto-publicado $auto_published posts programados.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Numeragic Blog</title>
    <script>
    // Desactivar Google Analytics en páginas admin
    window['ga-disable-G-7X77S413P2'] = true;
    </script>
    <style>
        /* Estilos básicos incluidos */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .admin-header {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .admin-header h1 {
            color: #495057;
            font-size: 1.5rem;
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .admin-nav {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            color: #495057;
            text-decoration: none;
            padding: 0.5rem 0;
            border-bottom: 2px solid transparent;
            transition: border-color 0.2s;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            border-bottom-color: #007bff;
        }
        
        .admin-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        .content-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            margin-bottom: 1rem;
            color: #495057;
        }
        
        .post-list {
            list-style: none;
        }
        
        .post-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .post-item:last-child {
            border-bottom: none;
        }
        
        .post-title {
            font-weight: 500;
        }
        
        .post-meta {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .status-published {
            background: #d4edda;
            color: #155724;
        }
        
        .status-draft {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-scheduled {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .quick-action {
            display: block;
            padding: 1rem;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            text-decoration: none;
            color: #495057;
            text-align: center;
            transition: all 0.2s;
        }
        
        .quick-action:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
        
        .session-info {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>🔮 Admin Numeragic Blog</h1>
        <div class="header-actions">
            <span class="session-info">
                Bienvenido | IP: <?php echo htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'unknown'); ?>
            </span>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </header>
    
    <nav class="admin-nav">
        <div class="nav-links">
            <a href="index.php" class="active">Dashboard</a>
            <a href="posts.php">Posts</a>
            <a href="post-edit.php">Nuevo Post</a>
            <a href="categories.php">Categorías</a>
            <a href="tags.php">Tags</a>
            <a href="settings.php">Configuración</a>
        </div>
    </nav>
    
    <main class="admin-content">
        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Estadísticas -->
        <div class="dashboard-grid">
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

        <!-- ✅ NUEVA SECCIÓN: Herramientas de Mantenimiento -->
        <div class="content-section" style="margin-bottom: 2rem;">
            <h2 class="section-title">🔧 Herramientas de Mantenimiento</h2>
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef; display: none;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; color: #495057;">Mapeos de URL</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #6c757d;">
                            Actualiza las funciones de mapeo en header.php con todos los posts publicados. 
                            Se ejecuta automáticamente al publicar, pero puedes forzar la actualización aquí.
                        </p>
                    </div>
                    
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="regenerate_mappings">
                        <button type="submit" 
                                class="btn btn-secondary" 
                                onclick="return confirm('¿Regenerar todos los mapeos de URL?\\n\\nEsto actualizará header.php con las URLs de todos los posts publicados.')"
                                style="white-space: nowrap;">
                            🔄 Regenerar Mapeos
                        </button>
                    </form>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef; margin-top: 1rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; color: #495057;">Sitemaps del Blog</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #6c757d;">
                            Sincroniza sitemap-es.xml, sitemap-en.xml y sitemap-br.xml con todos los posts publicados.
                            Actualiza el lastmod de los existentes y agrega los que falten.
                        </p>
                    </div>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="update_sitemaps">
                        <button type="submit"
                                class="btn btn-secondary"
                                onclick="return confirm('¿Actualizar sitemaps del blog?\n\nSe actualizará el lastmod de los posts existentes y se agregarán los que falten en los 3 sitemaps.')"
                                style="white-space: nowrap;">
                            🗺️ Actualizar Sitemaps
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 0.9rem 1.2rem; margin-bottom: 1.5rem; font-size: 0.9rem; color: #856404;">
            📸 <strong>Tamaños de imagen:</strong> Lista del blog: 400×300px &nbsp;|&nbsp; Contenido del post: 1200×450px
        </div>

        <div class="dashboard-grid">
            <!-- Posts Recientes -->
            <div class="content-section">
                <h2 class="section-title">Posts Recientes</h2>
                <?php if (empty($recent_posts)): ?>
                    <p>No hay posts todavía. <a href="post-edit.php">Crear el primero</a></p>
                <?php else: ?>
                    <ul class="post-list">
                        <?php foreach ($recent_posts as $post): ?>
                            <li class="post-item">
                                <div>
                                    <div class="post-title">
                                        <a href="post-edit.php?id=<?php echo $post['id']; ?>">
                                            <?php echo htmlspecialchars($post['title_es']); ?>
                                        </a>
                                    </div>
                                    <div class="post-meta">
                                        <?php 
                                            if ($post['status'] === 'published' && $post['published_at']) {
                                                echo date('d/m/Y H:i', strtotime($post['published_at']));
                                            } else {
                                                echo date('d/m/Y H:i', strtotime($post['updated_at']));
                                            }
                                            ?>
                                    </div>
                                </div>
                                <span class="status-badge status-<?php echo $post['status']; ?>">
                                    <?php 
                                    $status_labels = [
                                        'published' => 'Publicado',
                                        'draft' => 'Borrador',
                                        'scheduled' => 'Programado'
                                    ];
                                    echo $status_labels[$post['status']] ?? $post['status'];
                                    ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top: 1rem;">
                        <a href="posts.php" class="btn btn-primary">Ver todos los posts</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Posts Programados -->
            <div class="content-section">
                <h2 class="section-title">Próximas Publicaciones</h2>
                <?php if (empty($scheduled_posts)): ?>
                    <p>No hay posts programados.</p>
                <?php else: ?>
                    <ul class="post-list">
                        <?php foreach ($scheduled_posts as $post): ?>
                            <li class="post-item">
                                <div>
                                    <div class="post-title">
                                        <a href="post-edit.php?id=<?php echo $post['id']; ?>">
                                            <?php echo htmlspecialchars($post['title_es']); ?>
                                        </a>
                                    </div>
                                    <div class="post-meta">
                                        📅 <?php echo date('d/m/Y H:i', strtotime($post['published_at'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones Rápidas -->
        <div class="content-section">
            <h2 class="section-title">Acciones Rápidas</h2>
            <div class="quick-actions">
                <a href="post-edit.php" class="quick-action">
                    <strong>✍️ Nuevo Post</strong><br>
                    <small>Crear un nuevo artículo</small>
                </a>
                
                <a href="categories.php" class="quick-action">
                    <strong>📁 Categorías</strong><br>
                    <small><?php echo $stats['total_categories']; ?> categorías</small>
                </a>
                
                <a href="tags.php" class="quick-action">
                    <strong>🏷️ Tags</strong><br>
                    <small><?php echo $stats['total_tags']; ?> tags</small>
                </a>
                
                <a href="regenerate.php" class="quick-action">
                    <strong>🔄 Regenerar</strong><br>
                    <small>Regenerar archivos</small>
                </a>
                
                <a href="<?php echo base_url('/'); ?>" target="_blank" class="quick-action">
                    <strong>🌐 Ver Sitio</strong><br>
                    <small>Abrir en nueva pestaña</small>
                </a>
                
                <a href="settings.php" class="quick-action">
                    <strong>⚙️ Configuración</strong><br>
                    <small>Ajustes del sistema</small>
                </a>
            </div>
        </div>
        
        <!-- Información del Sistema -->
        <div class="content-section">
            <h2 class="section-title">Información del Sistema</h2>
            <div class="dashboard-grid">
                <div>
                    <h4>Sesión Actual</h4>
                    <ul style="list-style: none; font-size: 0.9rem; color: #6c757d;">
                        <li><strong>Login:</strong> <?php echo $session_info['login_time'] ? date('d/m/Y H:i', $session_info['login_time']) : 'N/A'; ?></li>
                        <li><strong>Última actividad:</strong> <?php echo $session_info['last_activity'] ? date('d/m/Y H:i', $session_info['last_activity']) : 'N/A'; ?></li>
                        <li><strong>IP:</strong> <?php echo htmlspecialchars($session_info['ip_address'] ?? 'N/A'); ?></li>
                        <li><strong>Sesión ID:</strong> <?php echo htmlspecialchars($session_info['session_id'] ?? 'N/A'); ?></li>
                    </ul>
                </div>
                
                <div>
                    <h4>Estado del Sistema</h4>
                    <ul style="list-style: none; font-size: 0.9rem; color: #6c757d;">
                        <li><strong>PHP:</strong> <?php echo PHP_VERSION; ?></li>
                        <li><strong>Base de datos:</strong> Conectada ✅</li>
                        <li><strong>Directorio blog:</strong> <?php echo is_writable($_SERVER['DOCUMENT_ROOT'] . '/blog/') ? 'Escribible ✅' : 'Sin permisos ❌'; ?></li>
                        <li><strong>Auto-publicación:</strong> Activa ✅</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Logs Recientes -->
        <div class="content-section">
            <h2 class="section-title">Actividad Reciente</h2>
            <?php
            $recent_logs = $db->fetchAll(
                "SELECT action, details, created_at FROM system_logs 
                 ORDER BY created_at DESC 
                 LIMIT 10"
            );
            ?>
            
            <?php if (empty($recent_logs)): ?>
                <p>No hay actividad registrada.</p>
            <?php else: ?>
                <div style="max-height: 200px; overflow-y: auto;">
                    <ul class="post-list">
                        <?php foreach ($recent_logs as $log): ?>
                            <li class="post-item">
                                <div>
                                    <div class="post-title">
                                        <?php 
                                        $action_labels = [
                                            'login_success' => '🔓 Login exitoso',
                                            'login_failed' => '🔒 Login fallido',
                                            'logout' => '👋 Logout',
                                            'post_created' => '📝 Post creado',
                                            'post_updated' => '✏️ Post actualizado',
                                            'post_deleted' => '🗑️ Post eliminado',
                                            'files_generated' => '📄 Archivos generados',
                                            'auto_publish' => '⏰ Auto-publicación'
                                        ];
                                        echo $action_labels[$log['action']] ?? $log['action'];
                                        ?>
                                    </div>
                                    <?php if ($log['details']): ?>
                                        <div class="post-meta">
                                            <?php echo htmlspecialchars($log['details']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="post-meta">
                                    <?php echo date('d/m H:i', strtotime($log['created_at'])); ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Auto-refresh cada 5 minutos para verificar auto-publicaciones
        setTimeout(function() {
            location.reload();
        }, 300000);
        
        // Mostrar hora actual
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleString('es-ES', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            // Mostrar en console por ahora
            console.log('Hora actual:', timeString);
        }
        
        updateClock();
        setInterval(updateClock, 60000); // Actualizar cada minuto
        
        // Confirmar acciones críticas
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-danger') && !e.target.href.includes('logout')) {
                if (!confirm('¿Estás seguro de que quieres realizar esta acción?')) {
                    e.preventDefault();
                }
            }
        });
        
        // Mostrar notificación si hay posts programados próximos
        <?php if (!empty($scheduled_posts)): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const nextPost = <?php echo json_encode($scheduled_posts[0]); ?>;
            const publishTime = new Date(nextPost.published_at);
            const now = new Date();
            const diff = publishTime - now;
            
            if (diff > 0 && diff < 3600000) { // Menos de 1 hora
                const minutes = Math.floor(diff / 60000);
                console.log(`⏰ Próxima publicación en ${minutes} minutos: ${nextPost.title_es}`);
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>