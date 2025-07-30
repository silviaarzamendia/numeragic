<?php
/**
 * Editor de Posts - Admin Numeragic Blog
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/CategoryTagManager.php';
require_once '../blog-system/classes/FileGenerator.php';

// Verificar autenticación
$auth = requireAuth();
$blog_manager = new BlogManager();
$category_manager = new CategoryTagManager();
$file_generator = new FileGenerator();

$success_message = '';
$error_message = '';

// Determinar si estamos editando o creando
$editing_post = null;
$post_id = null;

if (isset($_GET['id'])) {
    $post_id = intval($_GET['id']);
    $editing_post = $blog_manager->getPost($post_id);
    
    if (!$editing_post) {
        $error_message = 'Post no encontrado.';
    }
}

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
    } else {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'save_post':
                // Recopilar datos del formulario
                $post_data = [
                    'id' => $post_id,
                    'title_es' => trim($_POST['title_es'] ?? ''),
                    'title_en' => trim($_POST['title_en'] ?? ''),
                    'title_br' => trim($_POST['title_br'] ?? ''),
                    'content_es' => trim($_POST['content_es'] ?? ''),
                    'content_en' => trim($_POST['content_en'] ?? ''),
                    'content_br' => trim($_POST['content_br'] ?? ''),
                    'excerpt_es' => trim($_POST['excerpt_es'] ?? ''),
                    'excerpt_en' => trim($_POST['excerpt_en'] ?? ''),
                    'excerpt_br' => trim($_POST['excerpt_br'] ?? ''),
                    'meta_description_es' => trim($_POST['meta_description_es'] ?? ''),
                    'meta_description_en' => trim($_POST['meta_description_en'] ?? ''),
                    'meta_description_br' => trim($_POST['meta_description_br'] ?? ''),
                    'meta_keywords_es' => trim($_POST['meta_keywords_es'] ?? ''),
                    'meta_keywords_en' => trim($_POST['meta_keywords_en'] ?? ''),
                    'meta_keywords_br' => trim($_POST['meta_keywords_br'] ?? ''),
                    'slug_es' => trim($_POST['slug_es'] ?? ''),
                    'slug_en' => trim($_POST['slug_en'] ?? ''),
                    'slug_br' => trim($_POST['slug_br'] ?? ''),
                    'category_id' => intval($_POST['category_id'] ?? 0) ?: null,
                    'tags' => $_POST['tags'] ?? [],
                    'status' => $_POST['status'] ?? 'draft',
                    'published_at' => null,
                    'author' => $_POST['author'] ?? 'Numeragic Team',
                    'image_list' => $_POST['image_list'] ?? '',
                    'image_content' => $_POST['image_content'] ?? '',
                    'image_alt_es' => trim($_POST['image_alt_es'] ?? ''),
                    'image_alt_en' => trim($_POST['image_alt_en'] ?? ''),
                    'image_alt_br' => trim($_POST['image_alt_br'] ?? '')
                ];
                
                // Manejar fecha de publicación
                if ($post_data['status'] === 'scheduled') {
                    $publish_date = $_POST['publish_date'] ?? '';
                    $publish_time = $_POST['publish_time'] ?? '';
                    
                    if ($publish_date && $publish_time) {
                        $post_data['published_at'] = $publish_date . ' ' . $publish_time . ':00';
                    } else {
                        $error_message = 'Fecha y hora de publicación requeridas para posts programados.';
                        break;
                    }
                } elseif ($post_data['status'] === 'published') {
                    // Para posts publicados, permitir fecha personalizada
                    $custom_date = $_POST['custom_publish_date'] ?? '';
                    $custom_time = $_POST['custom_publish_time'] ?? '';
                    
                    if ($custom_date && $custom_time) {
                        $post_data['published_at'] = $custom_date . ' ' . $custom_time . ':00';
                    } elseif ($custom_date) {
                        $post_data['published_at'] = $custom_date . ' 10:00:00';
                    } else {
                        $post_data['published_at'] = date('Y-m-d H:i:s');
                    }
                }
                
                // Guardar post
                $result = $blog_manager->savePost($post_data);
                
                if ($result['success']) {
                    $success_message = $result['message'];
                    
                    // Si es nuevo post, redireccionar para editar
                    if (!$post_id) {
                        $post_id = $result['post_id'];
                        $editing_post = $blog_manager->getPost($post_id);
                    } else {
                        // Recargar datos del post
                        $editing_post = $blog_manager->getPost($post_id);
                    }
                    
                    // Generar archivos si está publicado
                    if ($post_data['status'] === 'published') {
                        $file_result = $file_generator->generatePostFiles($post_id);
                        if ($file_result['success']) {
                            $success_message .= ' Archivos generados correctamente.';
                        }
                    }
                } else {
                    $error_message = $result['message'];
                }
                break;
                
            case 'upload_image':
                // Manejar subida de imágenes
                $upload_type = $_POST['upload_type'] ?? '';
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_result = handleImageUpload($_FILES['image'], $upload_type);
                    
                    if ($upload_result['success']) {
                        echo json_encode($upload_result);
                        exit;
                    } else {
                        echo json_encode(['success' => false, 'message' => $upload_result['message']]);
                        exit;
                    }
                }
                break;
        }
    }
}

// Obtener categorías y tags
$categories = $category_manager->getCategories();
$tags = $category_manager->getTags();

// Función para manejar subida de imágenes
function handleImageUpload($file, $type) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Tipo de archivo no permitido. Use JPG, PNG, GIF o WebP.'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'El archivo es demasiado grande. Máximo 5MB.'];
    }
    
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/images/blog/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true,
            'filename' => $filename,
            'url' => '/images/blog/' . $filename,
            'type' => $type
        ];
    } else {
        return ['success' => false, 'message' => 'Error al subir el archivo.'];
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing_post ? 'Editar Post' : 'Nuevo Post'; ?> - Admin Numeragic Blog</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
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
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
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
        
        .editor-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            padding: 2rem;
            min-height: calc(100vh - 120px);
        }
        
        .editor-main {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .editor-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .sidebar-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1.5rem;
        }
        
        .section-title {
            color: #495057;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .language-tabs {
            display: flex;
            border-bottom: 1px solid #e9ecef;
        }
        
        .language-tab {
            flex: 1;
            padding: 1rem;
            text-align: center;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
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
            padding: 2rem;
        }
        
        .language-content.active {
            display: block;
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
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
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
        
        .content-textarea {
            min-height: 300px !important;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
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
        
        .publish-section {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            background: #f8f9fa;
        }
        
        .status-select {
            margin-bottom: 1rem;
        }
        
        .schedule-fields {
            display: none;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .schedule-fields.show {
            display: grid;
        }
        
        .publish-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .tags-container {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 0.5rem;
        }
        
        .tag-checkbox {
            display: flex;
            align-items: center;
            padding: 0.25rem;
            margin-bottom: 0.25rem;
        }
        
        .tag-checkbox input {
            margin-right: 0.5rem;
            width: auto;
        }
        
        .image-upload {
            border: 2px dashed #ced4da;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .image-upload:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        
        .image-upload.dragover {
            border-color: #007bff;
            background: #e3f2fd;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 150px;
            border-radius: 4px;
            margin: 0.5rem 0;
        }
        
        .image-filename {
            font-family: monospace;
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        
        .preview-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .char-counter {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: right;
            margin-top: 0.25rem;
        }
        
        .char-counter.warning {
            color: #ffc107;
        }
        
        .char-counter.error {
            color: #dc3545;
        }
        
        @media (max-width: 768px) {
            .editor-container {
                grid-template-columns: 1fr;
                padding: 1rem;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .form-row,
            .form-row-3 {
                grid-template-columns: 1fr;
            }
            
            .language-tab {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>✍️ <?php echo $editing_post ? 'Editar Post: ' . htmlspecialchars($editing_post['title_es']) : 'Nuevo Post'; ?></h1>
        <div class="header-actions">
            <?php if ($editing_post && $editing_post['status'] === 'published'): ?>
                <a href="/blog/<?php echo $editing_post['slug_es']; ?>" target="_blank" class="btn btn-secondary">
                    👁️ Ver Post
                </a>
            <?php endif; ?>
            <a href="posts.php" class="btn btn-secondary">← Lista Posts</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </header>
    
    <nav class="admin-nav">
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="posts.php">Posts</a>
            <a href="post-edit.php" class="active">Nuevo Post</a>
            <a href="categories.php">Categorías</a>
            <a href="tags.php">Tags</a>
            <a href="settings.php">Configuración</a>
        </div>
    </nav>
    
    <main class="editor-container">
        <div class="editor-main">
            <!-- Alerts -->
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
            
            <form method="POST" id="postForm">
                <input type="hidden" name="action" value="save_post">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <!-- Tabs de idiomas -->
                <div class="language-tabs">
                    <button type="button" class="language-tab active" data-lang="es">🇪🇸 Español</button>
                    <button type="button" class="language-tab" data-lang="en">🇺🇸 Inglés</button>
                    <button type="button" class="language-tab" data-lang="br">🇧🇷 Portugués</button>
                </div>
                
                <!-- Contenido Español -->
                <div class="language-content active" id="content-es">
                    <div class="form-group">
                        <label for="title_es">Título (Español) *:</label>
                        <input type="text" id="title_es" name="title_es" required
                               value="<?php echo htmlspecialchars($editing_post['title_es'] ?? ''); ?>"
                               placeholder="¿Qué es la Numerología? Guía Completa">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="slug_es">Slug (Español):</label>
                            <input type="text" id="slug_es" name="slug_es"
                                   value="<?php echo htmlspecialchars($editing_post['slug_es'] ?? ''); ?>"
                                   placeholder="que-es-numerologia-guia-completa">
                            <small>Se genera automáticamente si se deja vacío</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="author">Autor:</label>
                            <input type="text" id="author" name="author"
                                   value="<?php echo htmlspecialchars($editing_post['author'] ?? 'Numeragic Team'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_es">Resumen (Español):</label>
                        <textarea id="excerpt_es" name="excerpt_es" maxlength="200"
                                  placeholder="Breve descripción del artículo..."><?php echo htmlspecialchars($editing_post['excerpt_es'] ?? ''); ?></textarea>
                        <div class="char-counter" data-target="excerpt_es">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_es">Contenido (Español) *:</label>
                        <textarea id="content_es" name="content_es" class="content-textarea" required
                                  placeholder="Escribe tu artículo aquí..."><?php echo htmlspecialchars($editing_post['content_es'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_es">Meta Description (Español):</label>
                            <textarea id="meta_description_es" name="meta_description_es" maxlength="160"
                                      placeholder="Descripción para Google..."><?php echo htmlspecialchars($editing_post['meta_description_es'] ?? ''); ?></textarea>
                            <div class="char-counter" data-target="meta_description_es">0/160</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_es">Keywords (Español):</label>
                            <input type="text" id="meta_keywords_es" name="meta_keywords_es"
                                   value="<?php echo htmlspecialchars($editing_post['meta_keywords_es'] ?? ''); ?>"
                                   placeholder="numerología, números, cálculo">
                        </div>
                    </div>
                </div>
                
                <!-- Contenido Inglés -->
                <div class="language-content" id="content-en">
                    <div class="form-group">
                        <label for="title_en">Título (Inglés) *:</label>
                        <input type="text" id="title_en" name="title_en" required
                               value="<?php echo htmlspecialchars($editing_post['title_en'] ?? ''); ?>"
                               placeholder="What is Numerology? Complete Guide">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_en">Slug (Inglés):</label>
                        <input type="text" id="slug_en" name="slug_en"
                               value="<?php echo htmlspecialchars($editing_post['slug_en'] ?? ''); ?>"
                               placeholder="what-is-numerology-complete-guide">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_en">Resumen (Inglés):</label>
                        <textarea id="excerpt_en" name="excerpt_en" maxlength="200"
                                  placeholder="Brief article description..."><?php echo htmlspecialchars($editing_post['excerpt_en'] ?? ''); ?></textarea>
                        <div class="char-counter" data-target="excerpt_en">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_en">Contenido (Inglés) *:</label>
                        <textarea id="content_en" name="content_en" class="content-textarea" required
                                  placeholder="Write your article here..."><?php echo htmlspecialchars($editing_post['content_en'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_en">Meta Description (Inglés):</label>
                            <textarea id="meta_description_en" name="meta_description_en" maxlength="160"
                                      placeholder="Description for Google..."><?php echo htmlspecialchars($editing_post['meta_description_en'] ?? ''); ?></textarea>
                            <div class="char-counter" data-target="meta_description_en">0/160</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_en">Keywords (Inglés):</label>
                            <input type="text" id="meta_keywords_en" name="meta_keywords_en"
                                   value="<?php echo htmlspecialchars($editing_post['meta_keywords_en'] ?? ''); ?>"
                                   placeholder="numerology, numbers, calculation">
                        </div>
                    </div>
                </div>
                
                <!-- Contenido Portugués -->
                <div class="language-content" id="content-br">
                    <div class="form-group">
                        <label for="title_br">Título (Portugués) *:</label>
                        <input type="text" id="title_br" name="title_br" required
                               value="<?php echo htmlspecialchars($editing_post['title_br'] ?? ''); ?>"
                               placeholder="O que é Numerologia? Guia Completo">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug_br">Slug (Portugués):</label>
                        <input type="text" id="slug_br" name="slug_br"
                               value="<?php echo htmlspecialchars($editing_post['slug_br'] ?? ''); ?>"
                               placeholder="o-que-e-numerologia-guia-completo">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_br">Resumen (Portugués):</label>
                        <textarea id="excerpt_br" name="excerpt_br" maxlength="200"
                                  placeholder="Breve descrição do artigo..."><?php echo htmlspecialchars($editing_post['excerpt_br'] ?? ''); ?></textarea>
                        <div class="char-counter" data-target="excerpt_br">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_br">Contenido (Portugués) *:</label>
                        <textarea id="content_br" name="content_br" class="content-textarea" required
                                  placeholder="Escreva seu artigo aqui..."><?php echo htmlspecialchars($editing_post['content_br'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_br">Meta Description (Portugués):</label>
                            <textarea id="meta_description_br" name="meta_description_br" maxlength="160"
                                      placeholder="Descrição para o Google..."><?php echo htmlspecialchars($editing_post['meta_description_br'] ?? ''); ?></textarea>
                            <div class="char-counter" data-target="meta_description_br">0/160</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_br">Keywords (Portugués):</label>
                            <input type="text" id="meta_keywords_br" name="meta_keywords_br"
                                   value="<?php echo htmlspecialchars($editing_post['meta_keywords_br'] ?? ''); ?>"
                                   placeholder="numerologia, números, cálculo">
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="editor-sidebar">
            <!-- Publicación -->
            <div class="sidebar-section">
                <h3 class="section-title">📤 Publicación</h3>
                
                <div class="publish-section">
                    <div class="form-group status-select">
                        <label for="status">Estado:</label>
                        <select id="status" name="status" form="postForm">
                            <option value="draft" <?php echo ($editing_post['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>
                                Borrador
                            </option>
                            <option value="published" <?php echo ($editing_post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>
                                Publicar ahora
                            </option>
                            <option value="scheduled" <?php echo ($editing_post['status'] ?? '') === 'scheduled' ? 'selected' : ''; ?>>
                                Programar publicación
                            </option>
                        </select>
                    </div>
                    
                    <div class="schedule-fields" id="scheduleFields">
                        <div class="form-group">
                            <label for="publish_date">Fecha:</label>
                            <input type="date" id="publish_date" name="publish_date" form="postForm"
                                   value="<?php echo $editing_post && $editing_post['published_at'] ? date('Y-m-d', strtotime($editing_post['published_at'])) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="publish_time">Hora:</label>
                            <input type="time" id="publish_time" name="publish_time" form="postForm"
                                   value="<?php echo $editing_post && $editing_post['published_at'] ? date('H:i', strtotime($editing_post['published_at'])) : ''; ?>">
                        </div>
                    </div>
                    
                    <!-- Campos para fecha personalizada en posts publicados -->
                    <div class="custom-date-fields" id="customDateFields" style="display: none;">
                        <div class="form-group">
                            <label for="custom_publish_date">Fecha de publicación:</label>
                            <input type="date" id="custom_publish_date" name="custom_publish_date" form="postForm"
                                   value="<?php echo $editing_post && $editing_post['published_at'] ? date('Y-m-d', strtotime($editing_post['published_at'])) : ''; ?>">
                            <small>Para posts antiguos, puedes poner la fecha original</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="custom_publish_time">Hora de publicación:</label>
                            <input type="time" id="custom_publish_time" name="custom_publish_time" form="postForm"
                                   value="<?php echo $editing_post && $editing_post['published_at'] ? date('H:i', strtotime($editing_post['published_at'])) : '10:00'; ?>">
                        </div>
                    </div>
                    
                    <div class="publish-actions">
                        <button type="submit" form="postForm" class="btn btn-success">
                            💾 Guardar Post
                        </button>
                        
                        <?php if ($editing_post): ?>
                            <button type="button" class="btn btn-secondary" onclick="previewPost()">
                                👁️ Vista Previa
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($editing_post): ?>
                    <div style="margin-top: 1rem; font-size: 0.9rem; color: #6c757d;">
                        <strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($editing_post['created_at'])); ?><br>
                        <strong>Actualizado:</strong> <?php echo date('d/m/Y H:i', strtotime($editing_post['updated_at'])); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Categoría -->
            <div class="sidebar-section">
                <h3 class="section-title">📁 Categoría</h3>
                
                <div class="form-group">
                    <select id="category_id" name="category_id" form="postForm">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"
                                    <?php echo ($editing_post['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name_es']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <small style="color: #6c757d;">
                    <a href="categories.php" target="_blank">+ Gestionar categorías</a>
                </small>
            </div>
            
            <!-- Tags -->
            <div class="sidebar-section">
                <h3 class="section-title">🏷️ Tags</h3>
                
                <div class="tags-container">
                    <?php 
                    $selected_tags = $editing_post ? explode(',', $editing_post['tag_ids'] ?? '') : [];
                    foreach ($tags as $tag): 
                    ?>
                        <div class="tag-checkbox">
                            <input type="checkbox" 
                                   id="tag_<?php echo $tag['id']; ?>" 
                                   name="tags[]" 
                                   value="<?php echo $tag['id']; ?>"
                                   form="postForm"
                                   <?php echo in_array($tag['id'], $selected_tags) ? 'checked' : ''; ?>>
                            <label for="tag_<?php echo $tag['id']; ?>">
                                <?php echo htmlspecialchars($tag['name_es']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <small style="color: #6c757d; margin-top: 0.5rem; display: block;">
                    <a href="tags.php" target="_blank">+ Gestionar tags</a>
                </small>
            </div>
            
            <!-- Imagen para Listados -->
            <div class="sidebar-section">
                <h3 class="section-title">🖼️ Imagen para Listados</h3>
                
                <div class="image-upload" data-type="list" onclick="document.getElementById('imageListInput').click()">
                    <?php if ($editing_post && $editing_post['image_list']): ?>
                        <img src="/images/blog/<?php echo $editing_post['image_list']; ?>" class="image-preview" alt="Preview">
                        <div class="image-filename"><?php echo $editing_post['image_list']; ?></div>
                    <?php else: ?>
                        <div>📷 Click para subir imagen</div>
                        <small>Para blog y home (recomendado: 400x250px)</small>
                    <?php endif; ?>
                </div>
                
                <input type="file" id="imageListInput" accept="image/*" style="display: none;">
                <input type="hidden" name="image_list" form="postForm" value="<?php echo htmlspecialchars($editing_post['image_list'] ?? ''); ?>">
                
                <div class="form-group" style="margin-top: 1rem;">
                    <label>Alt Text por idioma:</label>
                    <input type="text" name="image_alt_es" form="postForm" placeholder="Texto alternativo (ES)"
                           value="<?php echo htmlspecialchars($editing_post['image_alt_es'] ?? ''); ?>" style="margin-bottom: 0.5rem;">
                    <input type="text" name="image_alt_en" form="postForm" placeholder="Alt text (EN)"
                           value="<?php echo htmlspecialchars($editing_post['image_alt_en'] ?? ''); ?>" style="margin-bottom: 0.5rem;">
                    <input type="text" name="image_alt_br" form="postForm" placeholder="Texto alternativo (BR)"
                           value="<?php echo htmlspecialchars($editing_post['image_alt_br'] ?? ''); ?>">
                </div>
            </div>
            
            <!-- Imagen de Contenido -->
            <div class="sidebar-section">
                <h3 class="section-title">🖼️ Imagen de Contenido</h3>
                
                <div class="image-upload" data-type="content" onclick="document.getElementById('imageContentInput').click()">
                    <?php if ($editing_post && $editing_post['image_content']): ?>
                        <img src="/images/blog/<?php echo $editing_post['image_content']; ?>" class="image-preview" alt="Preview">
                        <div class="image-filename"><?php echo $editing_post['image_content']; ?></div>
                    <?php else: ?>
                        <div>📷 Click para subir imagen</div>
                        <small>Para el artículo (recomendado: 800x400px)</small>
                    <?php endif; ?>
                </div>
                
                <input type="file" id="imageContentInput" accept="image/*" style="display: none;">
                <input type="hidden" name="image_content" form="postForm" value="<?php echo htmlspecialchars($editing_post['image_content'] ?? ''); ?>">
            </div>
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
            
            // Inicializar contadores de caracteres
            initCharCounters();
            
            // Configurar estados de publicación
            setupPublishStates();
            
            // Configurar subida de imágenes
            setupImageUploads();
            
            // Auto-generar slugs
            setupSlugGeneration();
        });
        
        // Auto-generar slugs
        function setupSlugGeneration() {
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
                const titleField = document.getElementById(`title_${lang}`);
                const slugField = document.getElementById(`slug_${lang}`);
                
                titleField.addEventListener('input', function() {
                    if (!slugField.value || slugField.value === generateSlug(titleField.dataset.lastValue || '')) {
                        slugField.value = generateSlug(this.value);
                    }
                    titleField.dataset.lastValue = this.value;
                });
            });
        }
        
        // Contadores de caracteres
        function initCharCounters() {
            document.querySelectorAll('[data-target]').forEach(counter => {
                const targetId = counter.getAttribute('data-target');
                const target = document.getElementById(targetId);
                const maxLength = parseInt(target.getAttribute('maxlength'));
                
                function updateCounter() {
                    const current = target.value.length;
                    counter.textContent = `${current}/${maxLength}`;
                    
                    counter.className = 'char-counter';
                    if (current > maxLength * 0.8) {
                        counter.classList.add('warning');
                    }
                    if (current > maxLength * 0.95) {
                        counter.classList.add('error');
                    }
                }
                
                target.addEventListener('input', updateCounter);
                updateCounter();
            });
        }
        
        // Estados de publicación
        function setupPublishStates() {
            const statusSelect = document.getElementById('status');
            const scheduleFields = document.getElementById('scheduleFields');
            const customDateFields = document.getElementById('customDateFields');
            
            function toggleFields() {
                // Ocultar todos los campos primero
                scheduleFields.classList.remove('show');
                customDateFields.style.display = 'none';
                
                if (statusSelect.value === 'scheduled') {
                    scheduleFields.classList.add('show');
                    
                    // Establecer fecha mínima (hoy)
                    const today = new Date().toISOString().split('T')[0];
                    document.getElementById('publish_date').min = today;
                    
                    // Si no hay fecha, poner mañana por defecto
                    if (!document.getElementById('publish_date').value) {
                        const tomorrow = new Date();
                        tomorrow.setDate(tomorrow.getDate() + 1);
                        document.getElementById('publish_date').value = tomorrow.toISOString().split('T')[0];
                        document.getElementById('publish_time').value = '10:00';
                    }
                } else if (statusSelect.value === 'published') {
                    customDateFields.style.display = 'block';
                    
                    // Para posts publicados, permitir cualquier fecha (incluso pasada)
                    const customDateInput = document.getElementById('custom_publish_date');
                    customDateInput.removeAttribute('min');
                    
                    // Si no hay fecha, poner hoy por defecto
                    if (!customDateInput.value) {
                        const today = new Date().toISOString().split('T')[0];
                        customDateInput.value = today;
                        document.getElementById('custom_publish_time').value = '10:00';
                    }
                }
            }
            
            statusSelect.addEventListener('change', toggleFields);
            toggleFields();
        }
        
        // Subida de imágenes
        function setupImageUploads() {
            ['List', 'Content'].forEach(type => {
                const input = document.getElementById(`image${type}Input`);
                const hiddenInput = document.querySelector(`input[name="image_${type.toLowerCase()}"]`);
                
                input.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        uploadImage(file, type.toLowerCase(), this);
                    }
                });
            });
        }
        
        function uploadImage(file, type, inputElement) {
            // Validar archivo
            if (!file.type.startsWith('image/')) {
                alert('Por favor selecciona un archivo de imagen válido.');
                return;
            }
            
            if (file.size > 5 * 1024 * 1024) {
                alert('El archivo es demasiado grande. Máximo 5MB.');
                return;
            }
            
            const formData = new FormData();
            formData.append('image', file);
            formData.append('upload_type', type);
            formData.append('action', 'upload_image');
            formData.append('csrf_token', '<?php echo $csrf_token; ?>');
            
            // Mostrar loading
            const uploadArea = inputElement.closest('.image-upload');
            const originalContent = uploadArea.innerHTML;
            uploadArea.innerHTML = '<div>📤 Subiendo imagen...</div>';
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar preview
                    uploadArea.innerHTML = `
                        <img src="${data.url}" class="image-preview" alt="Preview">
                        <div class="image-filename">${data.filename}</div>
                    `;
                    
                    // Actualizar campo hidden
                    const hiddenInput = document.querySelector(`input[name="image_${type}"]`);
                    hiddenInput.value = data.filename;
                    
                    // Limpiar input file
                    inputElement.value = '';
                } else {
                    alert('Error al subir imagen: ' + data.message);
                    uploadArea.innerHTML = originalContent;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al subir imagen. Inténtalo de nuevo.');
                uploadArea.innerHTML = originalContent;
            });
        }
        
        // Vista previa del post
        function previewPost() {
            const currentLang = document.querySelector('.language-tab.active').getAttribute('data-lang');
            const title = document.getElementById(`title_${currentLang}`).value;
            const content = document.getElementById(`content_${currentLang}`).value;
            
            if (!title || !content) {
                alert('Completa al menos el título y contenido para ver la vista previa.');
                return;
            }
            
            // Crear ventana de preview
            const previewWindow = window.open('', 'preview', 'width=800,height=600,scrollbars=yes');
            
            previewWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Vista Previa: ${title}</title>
                    <style>
                        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
                        h1 { color: #333; }
                        .meta { color: #666; font-size: 0.9em; margin-bottom: 20px; }
                        .content { line-height: 1.6; }
                    </style>
                </head>
                <body>
                    <h1>${title}</h1>
                    <div class="meta">Vista previa - Idioma: ${currentLang.toUpperCase()}</div>
                    <div class="content">${content.replace(/\n/g, '<br>')}</div>
                </body>
                </html>
            `);
        }
        
        // Atajos de teclado
        document.addEventListener('keydown', function(e) {
            // Ctrl+S para guardar
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('postForm').submit();
            }
            
            // Ctrl+P para preview
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                previewPost();
            }
        });
        
        // Auto-guardar borrador cada 2 minutos
        let autoSaveInterval;
        
        function startAutoSave() {
            autoSaveInterval = setInterval(() => {
                const status = document.getElementById('status').value;
                if (status === 'draft') {
                    // Auto-guardar solo si es borrador
                    const form = document.getElementById('postForm');
                    const formData = new FormData(form);
                    
                    fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    }).then(() => {
                        console.log('Auto-guardado completado');
                    }).catch(error => {
                        console.error('Error en auto-guardado:', error);
                    });
                }
            }, 120000); // 2 minutos
        }
        
        // Iniciar auto-guardado solo si estamos editando
        <?php if ($editing_post): ?>
        startAutoSave();
        <?php endif; ?>
        
        // Confirmar salida sin guardar
        let formChanged = false;
        
        document.querySelectorAll('input, textarea, select').forEach(element => {
            element.addEventListener('change', () => {
                formChanged = true;
            });
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                return 'Tienes cambios sin guardar. ¿Estás seguro de que quieres salir?';
            }
        });
        
        document.getElementById('postForm').addEventListener('submit', () => {
            formChanged = false;
        });
    </script>
</body>
</html>