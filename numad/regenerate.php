<?php
/**
 * Regeneración Manual de Archivos - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/FileGenerator.php';

// Verificar autenticación
$auth = requireAuth();

$success_message = '';
$error_message = '';
$process_log = [];

// Procesar regeneración
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'regenerate_all') {
            try {
                $file_generator = new FileGenerator();
                
                $process_log[] = "🔄 Iniciando regeneración completa...";
                
                // Regenerar todos los archivos
                $result = $file_generator->regenerateAllFiles();
                
                if ($result['success']) {
                    $success_message = $result['message'];
                    $process_log[] = "✅ " . $result['message'];
                } else {
                    $error_message = $result['message'];
                    $process_log[] = "❌ " . $result['message'];
                }
                
                $process_log[] = "📝 Proceso completado a las " . date('H:i:s');
                
            } catch (Exception $e) {
                $error_message = 'Error durante la regeneración: ' . $e->getMessage();
                $process_log[] = "❌ Error: " . $e->getMessage();
            }
        }
    }
}

// Obtener estadísticas del blog
$db = getDB();
$stats = [
    'published_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
    'total_categories' => $db->count("SELECT COUNT(*) FROM categories"),
    'total_tags' => $db->count("SELECT COUNT(*) FROM tags")
];

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regenerar Archivos - Admin Numeragic Blog</title>
    <script>
    // Desactivar Google Analytics en páginas admin
    window['ga-disable-G-7X77S413P2'] = true;
    </script>
    <style>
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
            display: inline-block;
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
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
            font-weight: 600;
        }
        
        .btn-large {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 8px;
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
        
        .nav-links a:hover {
            border-bottom-color: #007bff;
        }
        
        .admin-content {
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .regenerate-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .section-title {
            color: #495057;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 1.5rem 0;
        }
        
        .stat-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            text-align: center;
            border-left: 4px solid #007bff;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .warning-box h4 {
            color: #856404;
            margin-bottom: 1rem;
        }
        
        .warning-box ul {
            color: #856404;
            margin-left: 1.5rem;
        }
        
        .regenerate-form {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
        }
        
        .process-log {
            background: #1e1e1e;
            color: #00ff00;
            padding: 1.5rem;
            border-radius: 8px;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.9rem;
            line-height: 1.4;
            max-height: 300px;
            overflow-y: auto;
            white-space: pre-wrap;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-section {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .info-section h4 {
            color: #0c5460;
            margin-bottom: 1rem;
        }
        
        .info-section ul {
            color: #0c5460;
            margin-left: 1.5rem;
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
            
            .admin-content {
                padding: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>🔄 Regenerar Archivos del Blog</h1>
        <div class="header-actions">
            <a href="index.php" class="btn btn-secondary">← Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </header>
    
    <nav class="admin-nav">
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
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
                ✅ <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                ❌ <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Información del proceso -->
        <div class="info-section">
            <h4>ℹ️ ¿Qué hace la regeneración completa?</h4>
            <ul>
                <li><strong>Genera archivos PHP</strong> para todos los posts publicados en los 3 idiomas</li>
                <li><strong>Actualiza listados</strong> del blog con paginación</li>
                <li><strong>Renueva posts recientes</strong> en las páginas principales</li>
                <li><strong>Actualiza mapeos</strong> de URLs entre idiomas en los headers</li>
                <li><strong>Limpia archivos obsoletos</strong> de posts eliminados</li>
            </ul>
        </div>
        
        <!-- Estadísticas actuales -->
        <div class="regenerate-section">
            <h2 class="section-title">📊 Estado Actual del Blog</h2>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['published_posts']; ?></div>
                    <div class="stat-label">Posts Publicados</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['total_categories']; ?></div>
                    <div class="stat-label">Categorías</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['total_tags']; ?></div>
                    <div class="stat-label">Tags</div>
                </div>
            </div>
        </div>
        
        <!-- Advertencias -->
        <div class="warning-box">
            <h4>⚠️ Antes de regenerar, ten en cuenta:</h4>
            <ul>
                <li>El proceso puede tomar varios minutos si tienes muchos posts</li>
                <li>Se regenerarán TODOS los archivos de posts publicados</li>
                <li>Los mapeos en headers se actualizarán automáticamente</li>
                <li>Es normal que el sitio sea lento durante el proceso</li>
                <li>Se registrará toda la actividad en los logs del sistema</li>
            </ul>
        </div>
        
        <!-- Formulario de regeneración -->
        <div class="regenerate-section">
            <h2 class="section-title">🚀 Ejecutar Regeneración</h2>
            
            <?php if ($stats['published_posts'] > 0): ?>
                <div class="regenerate-form">
                    <p style="margin-bottom: 1.5rem; color: #495057;">
                        Se regenerarán <strong><?php echo $stats['published_posts']; ?> posts publicados</strong> en los 3 idiomas.
                    </p>
                    
                    <form method="POST" onsubmit="return confirmRegeneration()">
                        <input type="hidden" name="action" value="regenerate_all">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        
                        <button type="submit" class="btn btn-warning btn-large">
                            🔄 Regenerar Todos los Archivos
                        </button>
                    </form>
                    
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: #6c757d;">
                        <strong>Tiempo estimado:</strong> <?php echo max(1, ceil($stats['published_posts'] / 10)); ?> minuto(s)
                    </p>
                </div>
            <?php else: ?>
                <div class="regenerate-form">
                    <p style="color: #6c757d;">
                        📝 No hay posts publicados para regenerar.<br>
                        <a href="post-edit.php">Crea tu primer post</a> y publícalo para poder usar esta función.
                    </p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Log del proceso -->
        <?php if (!empty($process_log)): ?>
            <div class="regenerate-section">
                <h2 class="section-title">📋 Log del Proceso</h2>
                <div class="process-log"><?php echo implode("\n", $process_log); ?></div>
            </div>
        <?php endif; ?>
        
        <!-- Información adicional -->
        <div class="regenerate-section">
            <h2 class="section-title">🛠️ Cuándo Usar Regeneración</h2>
            
            <div style="display: grid; gap: 1rem;">
                <div style="padding: 1rem; background: #f8f9fa; border-radius: 6px;">
                    <strong>✅ Usar cuando:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                        <li>Migraste posts desde otro sistema</li>
                        <li>Los mapeos entre idiomas no funcionan</li>
                        <li>Falta algún archivo de post publicado</li>
                        <li>Después de cambios masivos en la base de datos</li>
                        <li>Los posts recientes no aparecen en las homes</li>
                    </ul>
                </div>
                
                <div style="padding: 1rem; background: #fff5f5; border-radius: 6px;">
                    <strong>❌ No necesario cuando:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                        <li>Publicas posts normalmente (se generan automáticamente)</li>
                        <li>Solo editaste el contenido de un post</li>
                        <li>Creaste categorías o tags nuevos</li>
                        <li>Cambiaste configuraciones del admin</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <script>
        function confirmRegeneration() {
            const postsCount = <?php echo $stats['published_posts']; ?>;
            const message = `¿Estás seguro de que quieres regenerar todos los archivos?\n\n` +
                           `Se procesarán ${postsCount} posts en 3 idiomas.\n` +
                           `Esto puede tomar varios minutos.\n\n` +
                           `¿Continuar?`;
            
            return confirm(message);
        }
        
        // Mostrar progreso si el formulario se envía
        document.querySelector('form').addEventListener('submit', function(e) {
            if (confirmRegeneration()) {
                const button = this.querySelector('button');
                const originalText = button.innerHTML;
                
                button.innerHTML = '⏳ Regenerando... No cierres esta página';
                button.disabled = true;
                button.style.background = '#6c757d';
                
                // Mostrar mensaje de progreso
                const progressDiv = document.createElement('div');
                progressDiv.innerHTML = `
                    <div style="margin-top: 1rem; padding: 1rem; background: #e3f2fd; border-radius: 6px;">
                        <strong>🔄 Regeneración en progreso...</strong><br>
                        <small>Por favor, no cierres esta página ni actualices el navegador.</small>
                    </div>
                `;
                this.appendChild(progressDiv);
            }
        });
        
        // Auto-scroll al log si existe
        const logElement = document.querySelector('.process-log');
        if (logElement) {
            logElement.scrollTop = logElement.scrollHeight;
        }
    </script>
</body>
</html>