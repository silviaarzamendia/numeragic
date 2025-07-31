<?php
/**
 * Lista de Posts - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';

// Verificar autenticación
$auth = requireAuth();
$blog_manager = new BlogManager();

$success_message = '';
$error_message = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'delete_post') {
            $post_id = intval($_POST['post_id'] ?? 0);
            $result = $blog_manager->deletePost($post_id);
            
            if ($result['success']) {
                $success_message = $result['message'];
            } else {
                $error_message = $result['message'];
            }
        }
    }
}

// Parámetros de filtrado y paginación
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 15;
$status = $_GET['status'] ?? '';
$category_id = intval($_GET['category'] ?? 0) ?: null;
$search = trim($_GET['search'] ?? '');

// Obtener posts
$posts_data = $blog_manager->getPosts($page, $per_page, $status ?: null, $category_id, $search ?: null);

// Obtener categorías para filtro
$db = getDB();
$categories = $db->fetchAll("SELECT id, name_es FROM categories ORDER BY name_es ASC");

$csrf_token = generateCSRFToken();


// AGREGAR ESTE CÓDIGO TEMPORALMENTE AL INICIO DE posts.php (después de la línea 20)
// Solo para debuggear el problema

echo "<div style='background: #fff3cd; padding: 10px; margin: 10px; border: 1px solid #ffeaa7;'>";
echo "<h4>🔍 DEBUG - Información de categorías</h4>";

// Verificar el post específico (solo campos importantes)
$debug_post = $db->fetch("SELECT id, title_es, category_id, status, created_at FROM posts WHERE id = 3");
echo "<p><strong>Post ID 3 (solo datos básicos):</strong></p>";
echo "<pre>" . print_r($debug_post, true) . "</pre>";

// Verificar categorías existentes
$debug_categories = $db->fetchAll("SELECT * FROM categories");
echo "<p><strong>Categorías en la base de datos:</strong></p>";
echo "<pre>" . print_r($debug_categories, true) . "</pre>";

// Verificar la consulta específica que usa BlogManager (sin contenido)
$debug_query = $db->fetch("
    SELECT p.id, p.title_es, p.category_id, p.status, c.name_es as category_name, c.slug_es as category_slug
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = 3
");
echo "<p><strong>Consulta con JOIN del post (sin contenido largo):</strong></p>";
echo "<pre>" . print_r($debug_query, true) . "</pre>";

echo "</div>";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts - Admin Numeragic Blog</title>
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
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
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
        }
        
        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }
        
        .filter-group input,
        .filter-group select {
            padding: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .posts-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .posts-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .posts-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .posts-table th,
        .posts-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .posts-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        .posts-table tr:hover {
            background: #f8f9fa;
        }
        
        .post-title {
            font-weight: 500;
            color: #495057;
        }
        
        .post-title a {
            color: inherit;
            text-decoration: none;
        }
        
        .post-title a:hover {
            color: #007bff;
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
        
        .post-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .pagination {
            padding: 1.5rem;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 0.5rem 0.75rem;
            margin: 0 0.25rem;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            color: #495057;
            text-decoration: none;
        }
        
        .pagination a:hover {
            background: #e9ecef;
        }
        
        .pagination .current {
            background: #007bff;
            color: white;
            border-color: #007bff;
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
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state h3 {
            margin-bottom: 1rem;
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
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .posts-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .posts-table {
                font-size: 0.9rem;
            }
            
            .posts-table th,
            .posts-table td {
                padding: 0.75rem 0.5rem;
            }
            
            .post-actions {
                flex-direction: column;
                gap: 0.25rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>📝 Gestión de Posts</h1>
        <div class="header-actions">
            <a href="post-edit.php" class="btn btn-primary">+ Nuevo Post</a>
            <a href="index.php" class="btn btn-secondary">← Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </header>
    
    <nav class="admin-nav">
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="posts.php" class="active">Posts</a>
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
        
        <!-- Filtros -->
        <div class="filters-section">
            <form method="GET">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label for="search">Buscar:</label>
                        <input type="text" id="search" name="search" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Título o contenido...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="status">Estado:</label>
                        <select id="status" name="status">
                            <option value="">Todos los estados</option>
                            <option value="published" <?php echo $status === 'published' ? 'selected' : ''; ?>>Publicados</option>
                            <option value="draft" <?php echo $status === 'draft' ? 'selected' : ''; ?>>Borradores</option>
                            <option value="scheduled" <?php echo $status === 'scheduled' ? 'selected' : ''; ?>>Programados</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="category">Categoría:</label>
                        <select id="category" name="category">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                        <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name_es']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Lista de Posts -->
        <div class="posts-section">
            <div class="posts-header">
                <h2>Posts (<?php echo $posts_data['total']; ?> total)</h2>
                <div>
                    Página <?php echo $posts_data['page']; ?> de <?php echo $posts_data['total_pages']; ?>
                </div>
            </div>
            
            <?php if (empty($posts_data['posts'])): ?>
                <div class="empty-state">
                    <h3>No hay posts que coincidan con los filtros</h3>
                    <p>Intenta cambiar los filtros o <a href="post-edit.php">crear un nuevo post</a>.</p>
                </div>
            <?php else: ?>
                <table class="posts-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Categoría</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts_data['posts'] as $post): ?>
                            <tr>
                                <td>
                                    <div class="post-title">
                                        <a href="post-edit.php?id=<?php echo $post['id']; ?>">
                                            <?php echo htmlspecialchars($post['title_es']); ?>
                                        </a>
                                    </div>
                                    <small style="color: #6c757d;">
                                        ID: <?php echo $post['id']; ?>
                                    </small>
                                </td>
                                
                                <td>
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
                                </td>
                                
                                <td>
                                    <?php echo $post['category_name_es'] ? htmlspecialchars($post['category_name_es']) : '<em>Sin categoría</em>'; ?>
                                </td>
                                
                                <td>
                                    <div><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></div>
                                    <small style="color: #6c757d;">
                                        <?php echo date('H:i', strtotime($post['created_at'])); ?>
                                    </small>
                                </td>
                                
                                <td>
                                    <div class="post-actions">
                                        <a href="post-edit.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">
                                            Editar
                                        </a>
                                        
                                        <?php if ($post['status'] === 'published'): ?>
                                            <a href="../blog/<?php echo $post['slug_es']; ?>" 
                                               target="_blank" class="btn btn-secondary btn-sm">
                                                Ver
                                            </a>
                                        <?php endif; ?>
                                        
                                        <form method="POST" style="display: inline;"
                                              onsubmit="return confirm('¿Eliminar este post? Esta acción no se puede deshacer.')">
                                            <input type="hidden" name="action" value="delete_post">
                                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Paginación -->
                <?php if ($posts_data['total_pages'] > 1): ?>
                    <div class="pagination">
                        <?php
                        $current_params = $_GET;
                        
                        // Botón anterior
                        if ($posts_data['page'] > 1) {
                            $current_params['page'] = $posts_data['page'] - 1;
                            echo '<a href="?' . http_build_query($current_params) . '">« Anterior</a>';
                        }
                        
                        // Números de página
                        $start = max(1, $posts_data['page'] - 2);
                        $end = min($posts_data['total_pages'], $posts_data['page'] + 2);
                        
                        for ($i = $start; $i <= $end; $i++) {
                            $current_params['page'] = $i;
                            if ($i == $posts_data['page']) {
                                echo '<span class="current">' . $i . '</span>';
                            } else {
                                echo '<a href="?' . http_build_query($current_params) . '">' . $i . '</a>';
                            }
                        }
                        
                        // Botón siguiente
                        if ($posts_data['page'] < $posts_data['total_pages']) {
                            $current_params['page'] = $posts_data['page'] + 1;
                            echo '<a href="?' . http_build_query($current_params) . '">Siguiente »</a>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Auto-submit en cambio de filtros
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('category').addEventListener('change', function() {
            this.form.submit();
        });
        
        // Confirmar eliminaciones
        document.addEventListener('submit', function(e) {
            if (e.target.querySelector('input[name="action"][value="delete_post"]')) {
                if (!confirm('¿Realmente quieres eliminar este post? Esta acción no se puede deshacer.')) {
                    e.preventDefault();
                }
            }
        });
        
        // Búsqueda con Enter
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    </script>
</body>
</html>