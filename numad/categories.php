<?php
/**
 * Gestión de Categorías - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/CategoryTagManager.php';

// Verificar autenticación
$auth = requireAuth();
$category_manager = new CategoryTagManager();

$success_message = '';
$error_message = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'save_category':
                $data = [
                    'id' => intval($_POST['id'] ?? 0) ?: null,
                    'name_es' => trim($_POST['name_es'] ?? ''),
                    'name_en' => trim($_POST['name_en'] ?? ''),
                    'name_br' => trim($_POST['name_br'] ?? ''),
                    'description_es' => trim($_POST['description_es'] ?? ''),
                    'description_en' => trim($_POST['description_en'] ?? ''),
                    'description_br' => trim($_POST['description_br'] ?? ''),
                    'slug_es' => trim($_POST['slug_es'] ?? ''),
                    'slug_en' => trim($_POST['slug_en'] ?? ''),
                    'slug_br' => trim($_POST['slug_br'] ?? '')
                ];
                
                $result = $category_manager->saveCategory($data);
                
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'delete_category':
                $category_id = intval($_POST['category_id'] ?? 0);
                $result = $category_manager->deleteCategory($category_id);
                
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
        }
    }
}

// Obtener categorías con conteo de posts
$categories = $category_manager->getCategoriesWithCount();

// Si hay ID en GET, obtener categoría para editar
$editing_category = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $editing_category = $category_manager->getCategory($edit_id);
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - Admin Numeragic Blog</title>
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
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
        }
        
        .categories-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .section-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }
        
        .section-title {
            color: #495057;
            font-size: 1.2rem;
            margin: 0;
        }
        
        .categories-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .categories-table th,
        .categories-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .categories-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        .categories-table tr:hover {
            background: #f8f9fa;
        }
        
        .category-name {
            font-weight: 500;
            color: #495057;
        }
        
        .category-slug {
            font-family: monospace;
            font-size: 0.9em;
            color: #6c757d;
            background: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 3px;
        }
        
        .post-count {
            background: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .category-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .form-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1.5rem;
            height: fit-content;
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
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
        }
        
        .form-group small {
            color: #6c757d;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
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
        
        .language-tabs {
            display: flex;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 1.5rem;
        }
        
        .language-tab {
            flex: 1;
            padding: 0.75rem;
            text-align: center;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .language-tab.active {
            background: #007bff;
            color: white;
        }
        
        .language-tab:hover:not(.active) {
            background: #e9ecef;
        }
        
        .language-content {
            display: none;
        }
        
        .language-content.active {
            display: block;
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
                grid-template-columns: 1fr;
                padding: 1rem;
            }
            
            .categories-table {
                font-size: 0.9rem;
            }
            
            .categories-table th,
            .categories-table td {
                padding: 0.75rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>📁 Gestión de Categorías</h1>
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
            <a href="categories.php" class="active">Categorías</a>
            <a href="tags.php">Tags</a>
            <a href="settings.php">Configuración</a>
        </div>
    </nav>
    
    <main class="admin-content">
        <div class="categories-section">
            <div class="section-header">
                <h2 class="section-title">Categorías Existentes</h2>
            </div>
            
            <?php if ($success_message): ?>
                <div style="padding: 1rem;">
                    <div class="alert alert-success">
                        ✅ <?php echo htmlspecialchars($success_message); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div style="padding: 1rem;">
                    <div class="alert alert-error">
                        ❌ <?php echo htmlspecialchars($error_message); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($categories)): ?>
                <div class="empty-state">
                    <h3>No hay categorías creadas</h3>
                    <p>Crea tu primera categoría usando el formulario de la derecha.</p>
                </div>
            <?php else: ?>
                <table class="categories-table">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <div class="category-name">
                                        <?php echo htmlspecialchars($category['name_es']); ?>
                                    </div>
                                    <small style="color: #6c757d;">
                                        EN: <?php echo htmlspecialchars($category['name_en']); ?> | 
                                        BR: <?php echo htmlspecialchars($category['name_br']); ?>
                                    </small>
                                </td>
                                
                                <td>
                                    <div class="category-slug"><?php echo htmlspecialchars($category['slug_es']); ?></div>
                                    <small style="color: #6c757d;">
                                        <?php echo htmlspecialchars($category['slug_en']); ?> | 
                                        <?php echo htmlspecialchars($category['slug_br']); ?>
                                    </small>
                                </td>
                                
                                <td>
                                    <span class="post-count">
                                        <?php echo $category['post_count']; ?> posts
                                    </span>
                                </td>
                                
                                <td>
                                    <div class="category-actions">
                                        <a href="?edit=<?php echo $category['id']; ?>" class="btn btn-primary btn-sm">
                                            Editar
                                        </a>
                                        
                                        <?php if ($category['post_count'] == 0): ?>
                                            <form method="POST" style="display: inline;"
                                                  onsubmit="return confirm('¿Eliminar esta categoría?')">
                                                <input type="hidden" name="action" value="delete_category">
                                                <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Eliminar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="form-section">
            <h2 class="section-title">
                <?php echo $editing_category ? 'Editar Categoría' : 'Nueva Categoría'; ?>
            </h2>
            
            <?php if ($editing_category): ?>
                <p style="color: #6c757d; margin-bottom: 1.5rem;">
                    Editando: <strong><?php echo htmlspecialchars($editing_category['name_es']); ?></strong>
                    <a href="categories.php" style="margin-left: 1rem;">Cancelar</a>
                </p>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="action" value="save_category">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <?php if ($editing_category): ?>
                    <input type="hidden" name="id" value="<?php echo $editing_category['id']; ?>">
                <?php endif; ?>
                
                <!-- Tabs de idiomas -->
                <div class="language-tabs">
                    <button type="button" class="language-tab active" data-lang="es">🇪🇸 Español</button>
                    <button type="button" class="language-tab" data-lang="en">🇺🇸 Inglés</button>
                    <button type="button" class="language-tab" data-lang="br">🇧🇷 Portugués</button>
                </div>
                
                <!-- Contenido Español -->
                <div class="language-content active" id="content-es">
                    <div class="form-group">
                        <label for="name_es">Nombre (Español) *:</label>
                        <input type="text" id="name_es" name="name_es" required
                               value="<?php echo htmlspecialchars($editing_category['name_es'] ?? ''); ?>"
                               placeholder="Numerología">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_es">Slug (Español):</label>
                        <input type="text" id="slug_es" name="slug_es"
                               value="<?php echo htmlspecialchars($editing_category['slug_es'] ?? ''); ?>"
                               placeholder="numerologia">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="description_es">Descripción (Español):</label>
                        <textarea id="description_es" name="description_es"
                                  placeholder="Artículos sobre numerología básica y conceptos fundamentales"><?php echo htmlspecialchars($editing_category['description_es'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <!-- Contenido Inglés -->
                <div class="language-content" id="content-en">
                    <div class="form-group">
                        <label for="name_en">Nombre (Inglés) *:</label>
                        <input type="text" id="name_en" name="name_en" required
                               value="<?php echo htmlspecialchars($editing_category['name_en'] ?? ''); ?>"
                               placeholder="Numerology">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_en">Slug (Inglés):</label>
                        <input type="text" id="slug_en" name="slug_en"
                               value="<?php echo htmlspecialchars($editing_category['slug_en'] ?? ''); ?>"
                               placeholder="numerology">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="description_en">Descripción (Inglés):</label>
                        <textarea id="description_en" name="description_en"
                                  placeholder="Articles about basic numerology and fundamental concepts"><?php echo htmlspecialchars($editing_category['description_en'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <!-- Contenido Portugués -->
                <div class="language-content" id="content-br">
                    <div class="form-group">
                        <label for="name_br">Nombre (Portugués) *:</label>
                        <input type="text" id="name_br" name="name_br" required
                               value="<?php echo htmlspecialchars($editing_category['name_br'] ?? ''); ?>"
                               placeholder="Numerologia">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_br">Slug (Portugués):</label>
                        <input type="text" id="slug_br" name="slug_br"
                               value="<?php echo htmlspecialchars($editing_category['slug_br'] ?? ''); ?>"
                               placeholder="numerologia">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="description_br">Descripción (Portugués):</label>
                        <textarea id="description_br" name="description_br"
                                  placeholder="Artigos sobre numerologia básica e conceitos fundamentais"><?php echo htmlspecialchars($editing_category['description_br'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <?php echo $editing_category ? 'Actualizar Categoría' : 'Crear Categoría'; ?>
                </button>
            </form>
        </div>
    </main>

    <script>
        // Gestión de tabs de idiomas
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.language-tab');
            const contents = document.querySelectorAll('.language-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const lang = this.getAttribute('data-lang');
                    
                    // Remover active de todos los tabs y contenidos
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(c => c.classList.remove('active'));
                    
                    // Activar el tab clickeado y su contenido
                    this.classList.add('active');
                    document.getElementById(`content-${lang}`).classList.add('active');
                });
            });
        });
        
        // Auto-generar slugs
        function generateSlug(text) {
            return text.toLowerCase()
                      .replace(/[áàâãä]/g, 'a')
                      .replace(/[éèêë]/g, 'e')
                      .replace(/[íìîï]/g, 'i')
                      .replace(/[óòôõö]/g, 'o')
                      .replace(/[úùûü]/g, 'u')
                      .replace(/[ç]/g, 'c')
                      .replace(/[ñ]/g, 'n')
                      .replace(/[^a-z0-9]/g, '-')
                      .replace(/-+/g, '-')
                      .replace(/^-|-$/g, '');
        }
        
        // Auto-generar slugs cuando se escriben los nombres
        document.getElementById('name_es').addEventListener('input', function() {
            if (!document.getElementById('slug_es').value) {
                document.getElementById('slug_es').value = generateSlug(this.value);
            }
        });
        
        document.getElementById('name_en').addEventListener('input', function() {
            if (!document.getElementById('slug_en').value) {
                document.getElementById('slug_en').value = generateSlug(this.value);
            }
        });
        
        document.getElementById('name_br').addEventListener('input', function() {
            if (!document.getElementById('slug_br').value) {
                document.getElementById('slug_br').value = generateSlug(this.value);
            }
        });
        
        // Confirmar eliminaciones
        document.addEventListener('submit', function(e) {
            if (e.target.querySelector('input[name="action"][value="delete_category"]')) {
                if (!confirm('¿Realmente quieres eliminar esta categoría? Esta acción no se puede deshacer.')) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>