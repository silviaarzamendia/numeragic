<?php
/**
 * Gestión de Tags - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/CategoryTagManager.php';

// Verificar autenticación
$auth = requireAuth();
$tag_manager = new CategoryTagManager();

$success_message = '';
$error_message = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'save_tag':
                $data = [
                    'id' => intval($_POST['id'] ?? 0) ?: null,
                    'name_es' => trim($_POST['name_es'] ?? ''),
                    'name_en' => trim($_POST['name_en'] ?? ''),
                    'name_br' => trim($_POST['name_br'] ?? ''),
                    'slug_es' => trim($_POST['slug_es'] ?? ''),
                    'slug_en' => trim($_POST['slug_en'] ?? ''),
                    'slug_br' => trim($_POST['slug_br'] ?? '')
                ];
                
                $result = $tag_manager->saveTag($data);
                
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'delete_tag':
                $tag_id = intval($_POST['tag_id'] ?? 0);
                $result = $tag_manager->deleteTag($tag_id);
                
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
                break;
        }
    }
}

// Obtener tags con conteo de posts
$tags = $tag_manager->getTagsWithCount();

// Si hay ID en GET, obtener tag para editar
$editing_tag = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $editing_tag = $tag_manager->getTag($edit_id);
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tags - Admin Numeragic Blog</title>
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
        
        .tags-section {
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
        
        .tags-grid {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .tag-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            transition: all 0.2s;
        }
        
        .tag-card:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        
        .tag-name {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .tag-languages {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.75rem;
        }
        
        .tag-slug {
            font-family: monospace;
            font-size: 0.8em;
            color: #6c757d;
            background: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 3px;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        
        .tag-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.75rem;
        }
        
        .post-count {
            background: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .tag-actions {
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
        
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group input:focus {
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
        
        .search-section {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }
        
        .search-input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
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
            
            .tags-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>🏷️ Gestión de Tags</h1>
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
            <a href="tags.php" class="active">Tags</a>
            <a href="settings.php">Configuración</a>
        </div>
    </nav>
    
    <main class="admin-content">
        <div class="tags-section">
            <div class="section-header">
                <h2 class="section-title">Tags Existentes (<?php echo count($tags); ?>)</h2>
            </div>
            
            <div class="search-section">
                <input type="text" class="search-input" id="tagSearch" placeholder="Buscar tags...">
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
            
            <?php if (empty($tags)): ?>
                <div class="empty-state">
                    <h3>No hay tags creados</h3>
                    <p>Crea tu primer tag usando el formulario de la derecha.</p>
                </div>
            <?php else: ?>
                <div class="tags-grid" id="tagsGrid">
                    <?php foreach ($tags as $tag): ?>
                        <div class="tag-card" data-search="<?php echo strtolower($tag['name_es'] . ' ' . $tag['name_en'] . ' ' . $tag['name_br']); ?>">
                            <div class="tag-name">
                                <?php echo htmlspecialchars($tag['name_es']); ?>
                            </div>
                            
                            <div class="tag-languages">
                                <strong>EN:</strong> <?php echo htmlspecialchars($tag['name_en']); ?><br>
                                <strong>BR:</strong> <?php echo htmlspecialchars($tag['name_br']); ?>
                            </div>
                            
                            <div class="tag-slug"><?php echo htmlspecialchars($tag['slug_es']); ?></div>
                            
                            <div class="tag-stats">
                                <span class="post-count">
                                    <?php echo $tag['post_count']; ?> posts
                                </span>
                                
                                <div class="tag-actions">
                                    <a href="?edit=<?php echo $tag['id']; ?>" class="btn btn-primary btn-sm">
                                        Editar
                                    </a>
                                    
                                    <form method="POST" style="display: inline;"
                                          onsubmit="return confirm('¿Eliminar este tag?')">
                                        <input type="hidden" name="action" value="delete_tag">
                                        <input type="hidden" name="tag_id" value="<?php echo $tag['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>
                                    </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="form-section">
            <h2 class="section-title">
                <?php echo $editing_tag ? 'Editar Tag' : 'Nuevo Tag'; ?>
            </h2>
            
            <?php if ($editing_tag): ?>
                <p style="color: #6c757d; margin-bottom: 1.5rem;">
                    Editando: <strong><?php echo htmlspecialchars($editing_tag['name_es']); ?></strong>
                    <a href="tags.php" style="margin-left: 1rem;">Cancelar</a>
                </p>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="action" value="save_tag">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <?php if ($editing_tag): ?>
                    <input type="hidden" name="id" value="<?php echo $editing_tag['id']; ?>">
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
                               value="<?php echo htmlspecialchars($editing_tag['name_es'] ?? ''); ?>"
                               placeholder="Número de Vida">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_es">Slug (Español):</label>
                        <input type="text" id="slug_es" name="slug_es"
                               value="<?php echo htmlspecialchars($editing_tag['slug_es'] ?? ''); ?>"
                               placeholder="numero-vida">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                </div>
                
                <!-- Contenido Inglés -->
                <div class="language-content" id="content-en">
                    <div class="form-group">
                        <label for="name_en">Nombre (Inglés) *:</label>
                        <input type="text" id="name_en" name="name_en" required
                               value="<?php echo htmlspecialchars($editing_tag['name_en'] ?? ''); ?>"
                               placeholder="Life Path Number">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_en">Slug (Inglés):</label>
                        <input type="text" id="slug_en" name="slug_en"
                               value="<?php echo htmlspecialchars($editing_tag['slug_en'] ?? ''); ?>"
                               placeholder="life-path-number">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                </div>
                
                <!-- Contenido Portugués -->
                <div class="language-content" id="content-br">
                    <div class="form-group">
                        <label for="name_br">Nombre (Portugués) *:</label>
                        <input type="text" id="name_br" name="name_br" required
                               value="<?php echo htmlspecialchars($editing_tag['name_br'] ?? ''); ?>"
                               placeholder="Número de Vida">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_br">Slug (Portugués):</label>
                        <input type="text" id="slug_br" name="slug_br"
                               value="<?php echo htmlspecialchars($editing_tag['slug_br'] ?? ''); ?>"
                               placeholder="numero-vida">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <?php echo $editing_tag ? 'Actualizar Tag' : 'Crear Tag'; ?>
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
                    
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(c => c.classList.remove('active'));
                    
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
        
        ['es', 'en', 'br'].forEach(lang => {
            document.getElementById(`name_${lang}`).addEventListener('input', function() {
                if (!document.getElementById(`slug_${lang}`).value) {
                    document.getElementById(`slug_${lang}`).value = generateSlug(this.value);
                }
            });
        });
        
        // Búsqueda de tags
        document.getElementById('tagSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.tag-card').forEach(card => {
                const searchData = card.getAttribute('data-search');
                card.style.display = searchData.includes(searchTerm) ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>