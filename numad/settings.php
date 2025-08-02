<?php
/**
 * Configuración del Admin - Sistema de Blog Numeragic
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/FileGenerator.php';

// Verificar autenticación
$auth = requireAuth();
$db = getDB();

$success_message = '';
$error_message = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'change_password':
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    $error_message = 'Todos los campos son obligatorios.';
                } elseif ($new_password !== $confirm_password) {
                    $error_message = 'Las contraseñas nuevas no coinciden.';
                } elseif (strlen($new_password) < 8) {
                    $error_message = 'La nueva contraseña debe tener al menos 8 caracteres.';
                } else {
                    $result = $auth->changePassword($current_password, $new_password);
                    if ($result['success']) {
                        $success_message = $result['message'];
                    } else {
                        $error_message = $result['message'];
                    }
                }
                break;
                
            case 'regenerate_files':
                $file_generator = new FileGenerator();
                $result = $file_generator->regenerateAllFiles();
                
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'clean_logs':
                $days = intval($_POST['days'] ?? 30);
                cleanOldLogs($days);
                $success_message = "Logs anteriores a $days días eliminados exitosamente.";
                break;
                
            case 'update_config':
                $posts_per_page = intval($_POST['posts_per_page'] ?? 10);
                $auto_publish = isset($_POST['auto_publish']) ? '1' : '0';
                
                $db->query(
                    "UPDATE blog_config SET config_value = ? WHERE config_key = 'posts_per_page'",
                    [$posts_per_page]
                );
                
                $db->query(
                    "UPDATE blog_config SET config_value = ? WHERE config_key = 'auto_publish_enabled'",
                    [$auto_publish]
                );
                
                $success_message = 'Configuración actualizada exitosamente.';
                break;
        }
    }
}

// Obtener configuración actual
$config = [
    'posts_per_page' => $db->fetch("SELECT config_value FROM blog_config WHERE config_key = 'posts_per_page'")['config_value'] ?? 10,
    'auto_publish_enabled' => $db->fetch("SELECT config_value FROM blog_config WHERE config_key = 'auto_publish_enabled'")['config_value'] ?? '1'
];

// Obtener estadísticas de logs
$log_stats = [
    'total_logs' => $db->count("SELECT COUNT(*) FROM system_logs"),
    'logs_today' => $db->count("SELECT COUNT(*) FROM system_logs WHERE DATE(created_at) = CURDATE()"),
    'logs_week' => $db->count("SELECT COUNT(*) FROM system_logs WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)"),
    'oldest_log' => $db->fetch("SELECT MIN(created_at) as oldest FROM system_logs")['oldest'] ?? null
];

// Obtener información del sistema
$system_info = [
    'php_version' => PHP_VERSION,
    'blog_writable' => is_writable($_SERVER['DOCUMENT_ROOT'] . '/blog/'),
    'images_writable' => is_writable($_SERVER['DOCUMENT_ROOT'] . '/images/blog/'),
    'disk_space' => function_exists('disk_free_space') ? disk_free_space($_SERVER['DOCUMENT_ROOT']) : null,
    'memory_limit' => ini_get('memory_limit'),
    'max_execution_time' => ini_get('max_execution_time')
];

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Admin Numeragic Blog</title>
    <script>
    // Desactivar Google Analytics en páginas admin
    window['ga-disable-G-7X77S413P2'] = true;
    </script>
    <style>
        /* Usar los mismos estilos base del dashboard */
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
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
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
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .settings-section {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .section-title {
            color: #495057;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .stat-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        
        .danger-zone {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .danger-zone h3 {
            color: #e53e3e;
            margin-bottom: 1rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 1rem 0;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .status-ok {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-error {
            color: #dc3545;
            font-weight: bold;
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
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>⚙️ Configuración del Sistema</h1>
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
            <a href="settings.php" class="active">Configuración</a>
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
        
        <!-- Cambiar Contraseña -->
        <div class="settings-section">
            <h2 class="section-title">🔐 Seguridad</h2>
            
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label for="current_password">Contraseña Actual:</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="new_password">Nueva Contraseña:</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8">
                        <small style="color: #6c757d;">Mínimo 8 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmar Contraseña:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
            </form>
        </div>
        
        <!-- Configuración del Blog -->
        <div class="settings-section">
            <h2 class="section-title">📝 Configuración del Blog</h2>
            
            <form method="POST">
                <input type="hidden" name="action" value="update_config">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="posts_per_page">Posts por Página:</label>
                        <input type="number" id="posts_per_page" name="posts_per_page" 
                               value="<?php echo htmlspecialchars($config['posts_per_page']); ?>" 
                               min="1" max="50">
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="auto_publish" name="auto_publish" 
                                   <?php echo $config['auto_publish_enabled'] ? 'checked' : ''; ?>>
                            <label for="auto_publish">Auto-publicación Habilitada</label>
                        </div>
                        <small style="color: #6c757d;">Publicar automáticamente posts programados</small>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Guardar Configuración</button>
            </form>
        </div>
        
        <!-- Herramientas del Sistema -->
        <div class="settings-section">
            <h2 class="section-title">🔧 Herramientas del Sistema</h2>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $log_stats['total_logs']; ?></div>
                    <div class="stat-label">Total Logs</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $log_stats['logs_today']; ?></div>
                    <div class="stat-label">Logs Hoy</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $log_stats['logs_week']; ?></div>
                    <div class="stat-label">Logs esta Semana</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">
                        <?php echo $log_stats['oldest_log'] ? date('d/m/Y', strtotime($log_stats['oldest_log'])) : 'N/A'; ?>
                    </div>
                    <div class="stat-label">Log más Antiguo</div>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem; flex-wrap: wrap;">
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="regenerate_files">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <button type="submit" class="btn btn-warning" 
                            onclick="return confirm('¿Regenerar todos los archivos del blog? Esto puede tomar unos minutos.')">
                        🔄 Regenerar Archivos
                    </button>
                </form>
                
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="clean_logs">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="days" value="30">
                    <button type="submit" class="btn btn-secondary"
                            onclick="return confirm('¿Eliminar logs anteriores a 30 días?')">
                        🧹 Limpiar Logs
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Información del Sistema -->
        <div class="settings-section">
            <h2 class="section-title">💻 Información del Sistema</h2>
            
            <div class="info-grid">
                <div>
                    <h4>Servidor</h4>
                    <div class="info-item">
                        <span>PHP Version:</span>
                        <span><?php echo $system_info['php_version']; ?></span>
                    </div>
                    <div class="info-item">
                        <span>Memory Limit:</span>
                        <span><?php echo $system_info['memory_limit']; ?></span>
                    </div>
                    <div class="info-item">
                        <span>Max Execution Time:</span>
                        <span><?php echo $system_info['max_execution_time']; ?>s</span>
                    </div>
                </div>
                
                <div>
                    <h4>Permisos</h4>
                    <div class="info-item">
                        <span>Directorio Blog:</span>
                        <span class="<?php echo $system_info['blog_writable'] ? 'status-ok' : 'status-error'; ?>">
                            <?php echo $system_info['blog_writable'] ? 'Escribible ✅' : 'Sin permisos ❌'; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span>Directorio Imágenes:</span>
                        <span class="<?php echo $system_info['images_writable'] ? 'status-ok' : 'status-error'; ?>">
                            <?php echo $system_info['images_writable'] ? 'Escribible ✅' : 'Sin permisos ❌'; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span>Base de Datos:</span>
                        <span class="status-ok">Conectada ✅</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Zona de Peligro -->
        <div class="danger-zone">
            <h3>⚠️ Zona de Peligro</h3>
            <p style="margin-bottom: 1rem; color: #721c24;">
                Las siguientes acciones son irreversibles y pueden afectar el funcionamiento del sitio.
            </p>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <form method="POST" style="display: inline;" 
                      onsubmit="return confirm('¿REALMENTE quieres limpiar TODOS los logs? Esta acción no se puede deshacer.')">
                    <input type="hidden" name="action" value="clean_logs">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="days" value="1">
                    <button type="submit" class="btn btn-danger">
                        🗑️ Eliminar Todos los Logs
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Validar contraseñas coinciden
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (newPassword !== confirmPassword) {
                this.setCustomValidity('Las contraseñas no coinciden');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Mostrar/ocultar contraseñas con doble click
        const passwordFields = document.querySelectorAll('input[type="password"]');
        passwordFields.forEach(field => {
            field.addEventListener('dblclick', function() {
                if (this.type === 'password') {
                    this.type = 'text';
                    setTimeout(() => this.type = 'password', 1000);
                }
            });
        });
        
        // Confirmar acciones peligrosas
        document.addEventListener('submit', function(e) {
            if (e.target.querySelector('.btn-danger') || 
                e.target.querySelector('.btn-warning')) {
                const actionText = e.target.querySelector('button[type="submit"]').textContent.trim();
                if (!confirm(`¿Estás seguro de que quieres: ${actionText}?`)) {
                    e.preventDefault();
                }
            }
        });
        
        // Auto-save draft para configuración
        const configForm = document.querySelector('form[action="update_config"]');
        if (configForm) {
            const inputs = configForm.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    console.log('Configuración modificada:', this.name, this.value);
                });
            });
        }
    </script>
</body>
</html>