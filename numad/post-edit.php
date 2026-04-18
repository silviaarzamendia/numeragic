<?php
/**
 * Editor de Posts - Admin Numeragic Blog
 * VERSIÓN CORREGIDA: Compatible con tu estructura actual de GitHub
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

// MEJORA: Variable para preservar datos del formulario en caso de error
$form_data = [];

if (isset($_GET['id'])) {
    $post_id = intval($_GET['id']);
    $editing_post = $blog_manager->getPost($post_id);
    
    if (!$editing_post) {
        $error_message = 'Post no encontrado.';
    } else {
        // Inicializar form_data con los datos del post existente
        $form_data = $editing_post;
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
            // CORRECCIÓN: Preservar todos los datos POST para mostrarlos en caso de error
            $post_data = [
                'id' => $post_id,
                'title_es' => trim($_POST['title_es'] ?? ''),
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_br' => trim($_POST['title_br'] ?? ''),
                'seo_title_es' => trim($_POST['seo_title_es'] ?? ''),
                'seo_title_en' => trim($_POST['seo_title_en'] ?? ''),
                'seo_title_br' => trim($_POST['seo_title_br'] ?? ''),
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
                'category_id' => intval($_POST['category_id'] ?? 0) ?: null, // CORRECCIÓN: Era aquí donde se cortaba
                'tags' => $_POST['tags'] ?? [], // CORRECCIÓN: Asegurar que los tags se capturen correctamente
                'status' => $_POST['status'] ?? 'draft',
                'published_at' => null,
                'author' => trim($_POST['author'] ?? 'Numeragic Team'),
                'image_list' => trim($_POST['image_list'] ?? ''),
                'image_content' => trim($_POST['image_content'] ?? ''),
                'image_alt_es' => trim($_POST['image_alt_es'] ?? ''),
                'image_alt_en' => trim($_POST['image_alt_en'] ?? ''),
                'image_alt_br' => trim($_POST['image_alt_br'] ?? ''),
                'reading_time' => intval($_POST['reading_time'] ?? 5)
            ];
            
            // CORRECCIÓN: Manejar fechas de publicación programada
            if ($post_data['status'] === 'scheduled') {
                $publish_date = $_POST['publish_date'] ?? '';
                $publish_time = $_POST['publish_time'] ?? '12:00';
                
                if ($publish_date) {
                    $scheduled_datetime = $publish_date . ' ' . $publish_time . ':00';
                    $post_data['published_at'] = $scheduled_datetime;
                    
                    // NUEVO: Si la fecha programada es anterior a ahora, cambiar a publicado automáticamente
                    $scheduled_timestamp = strtotime($scheduled_datetime);
                    $current_timestamp = time();
                    
                    if ($scheduled_timestamp <= $current_timestamp) {
                        $post_data['status'] = 'published';
                        // Opcional: mostrar mensaje informativo
                        $success_message = 'Post guardado y publicado automáticamente (fecha anterior detectada).';
                    }
                } else {
                    $error_message = 'Fecha de publicación requerida para posts programados.';
                    $form_data = $post_data;
                    break;
                }
            } elseif ($post_data['status'] === 'published') {
                // Si hay fecha personalizada en el formulario, usarla
                if (!empty($_POST['publish_date'])) {
                    $publish_date = $_POST['publish_date'];
                    $publish_time = $_POST['publish_time'] ?? '12:00';
                    $post_data['published_at'] = $publish_date . ' ' . $publish_time . ':00';
                    echo "<!-- DEBUG: Usando fecha personalizada para published: " . ($publish_date . ' ' . $publish_time . ':00') . " -->";
                } elseif (empty($post_data['published_at'])) {
                    // Si no hay fecha personalizada, usar fecha actual
                    $post_data['published_at'] = date('Y-m-d H:i:s');
                }
                // Si ya tiene fecha y no hay fecha personalizada, mantenerla
            }
            
            // CORRECCIÓN: Debug para verificar tags
           // error_log("DEBUG: Tags recibidos: " . print_r($post_data['tags'], true));
            
            // Intentar guardar el post
            $result = $blog_manager->savePost($post_data);
            
            if ($result['success']) {
                $success_message = $result['message'];
                
                // Si es un post nuevo, redirigir para editar
                if (!$post_id) {
                    $post_id = $result['post_id'];
                    header("Location: post-edit.php?id=$post_id&success=1");
                    exit();
                }
                
                // Refrescar datos del post editado
                $editing_post = $blog_manager->getPost($post_id);
                $form_data = $editing_post;
                
            } else {
                $error_message = $result['message'];
                $form_data = $post_data; // CORRECCIÓN: Preservar datos del formulario en caso de error
            }
            break;
            
                case 'upload_image':
    case 'upload_image':
    // Headers para respuesta JSON
        header('Content-Type: application/json');
    header('Cache-Control: no-cache');
    
    try {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'No se recibió archivo válido']);
            exit;
        }
        
        $file = $_FILES['image'];
        $type = $_POST['type'] ?? 'content';
        
        error_log("DEBUG: Archivo recibido - " . $file['name'] . " (" . $file['size'] . " bytes)");
        
        // Validaciones básicas
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido']);
            exit;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB max
            echo json_encode(['success' => false, 'message' => 'Archivo muy grande (máximo 5MB)']);
            exit;
        }
        
        // Crear directorio si no existe
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/images/blog/';
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0755, true)) {
                echo json_encode(['success' => false, 'message' => 'Error creando directorio']);
                exit;
            }
        }
        
        // Generar nombre único
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'blog_' . $type . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $extension;
        $filepath = $upload_dir . $filename;
        
        error_log("DEBUG: Intentando guardar en: " . $filepath);
        
        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            error_log("DEBUG: Archivo guardado exitosamente");
            
            // Registrar en log si la función existe
            if (function_exists('logActivity')) {
                try {
                    logActivity('image_uploaded', "Archivo: $filename, Tipo: $type");
                } catch (Exception $e) {
                    error_log("WARNING: Error en logActivity: " . $e->getMessage());
                }
            }
            
            // Respuesta exitosa
            echo json_encode([
                'success' => true,
                'filename' => $filename,
                'message' => 'Imagen subida exitosamente',
                'info' => [
                    'size' => round($file['size'] / 1024, 1) . ' KB',
                    'type' => $file['type']
                ]
            ]);
        } else {
            error_log("DEBUG: Error en move_uploaded_file");
            echo json_encode(['success' => false, 'message' => 'Error guardando archivo']);
        }
        
   } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    
    exit;
    break;



        }
    }
}

// Si no hay form_data y no estamos editando, inicializar con valores vacíos
if (empty($form_data) && !$editing_post) {
    $form_data = [
        'title_es' => '', 'title_en' => '', 'title_br' => '',
        'seo_title_es' => '', 'seo_title_en' => '', 'seo_title_br' => '', 
        'content_es' => '', 'content_en' => '', 'content_br' => '',
        'excerpt_es' => '', 'excerpt_en' => '', 'excerpt_br' => '',
        'meta_description_es' => '', 'meta_description_en' => '', 'meta_description_br' => '',
        'meta_keywords_es' => '', 'meta_keywords_en' => '', 'meta_keywords_br' => '',
        'slug_es' => '', 'slug_en' => '', 'slug_br' => '',
        'category_id' => null, 'tags' => [], 'status' => 'draft',
        'author' => 'Numeragic Team', 'image_list' => '', 'image_content' => '',
        'image_alt_es' => '', 'image_alt_en' => '', 'image_alt_br' => '',
        'reading_time' => 5 
    ];
}

// MEJORA: Función helper para obtener valor del formulario de forma segura
function getFormValue($key, $form_data, $default = '') {
    return htmlspecialchars($form_data[$key] ?? $default);
}

// Obtener categorías y tags
$categories = $category_manager->getCategories();
$available_tags = $category_manager->getTags();
$selected_tags = $form_data['tags'] ?? [];

// Generar token CSRF
$csrf_token = generateCSRFToken();

// Verificar mensaje de éxito por parámetro
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = 'Post creado exitosamente.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing_post ? 'Editar Post' : 'Nuevo Post'; ?> - Admin Numeragic</title>
    <script>
    // Desactivar Google Analytics en páginas admin
    window['ga-disable-G-7X77S413P2'] = true;
    </script>
    <!-- CSS existente del admin -->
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
    
    <!-- MEJORA: Estilos adicionales para preservación de datos -->
    <style>
        .preserved-data-notice {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            padding: 0.75rem;
            margin-bottom: 1rem;
            color: #0c5460;
        }
        
        .char-counter.over-limit {
            color: #dc3545;
            font-weight: bold;
        }
        
        .validation-error {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .error-highlight {
            border-left: 3px solid #dc3545 !important;
            background: #fff5f5;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><?php echo $editing_post ? 'Editar Post: ' . htmlspecialchars($editing_post['title_es']) : 'Nuevo Post'; ?></h1>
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
                    
                    <!-- MEJORA: Aviso de datos preservados -->
                    <div class="preserved-data-notice">
                        📋 <strong>Tus datos se han preservado.</strong> Corrige el error y vuelve a enviar sin perder tu trabajo.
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
                               value="<?php echo getFormValue('title_es', $form_data); ?>"
                               placeholder="¿Qué es la Numerología? Guía Completa">
                    </div>

                    
                        <div class="form-group">
                            <label for="seo_title_es">
                                Título SEO (Español):
                                <span class="char-counter" data-target="seo_title_es">0/300</span>
                            </label>
                            <input type="text" 
                                id="seo_title_es" 
                                name="seo_title_es" 
                                maxlength="300"
                                value="<?php echo getFormValue('seo_title_es', $form_data); ?>"
                                placeholder="Título optimizado para SEO y redes sociales en español">
                            <small class="field-help">
                                Título que aparecerá en Google y al compartir en redes sociales
                            </small>
                        </div>
                    
                    
                    
                        <div class="form-group">
                            <label for="slug_es">Slug (Español):</label>
                            <input type="text" id="slug_es" name="slug_es"
                                   value="<?php echo getFormValue('slug_es', $form_data); ?>"
                                   placeholder="que-es-numerologia-guia-completa">
                            <small>Se genera automáticamente si se deja vacío</small>
                        </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="author">Autor:</label>
                            <input type="text" id="author" name="author"
                                   value="<?php echo getFormValue('author', $form_data, 'Numeragic Team'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="reading_time">
                                ⏱️ Tiempo de Lectura (minutos)
                            </label>
                            <input type="number" 
                                id="reading_time" 
                                name="reading_time" 
                                min="1" 
                                max="999" 
                                value="<?php echo getFormValue('reading_time', $form_data, '5'); ?>"
                                placeholder="5">
                            <small class="field-help">
                                Tiempo estimado de lectura en minutos (ej: 5, 10, 15)
                            </small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_es">Resumen (Español):</label>
                        <textarea id="excerpt_es" name="excerpt_es" maxlength="200"
                                  placeholder="Breve descripción del artículo..."><?php echo getFormValue('excerpt_es', $form_data); ?></textarea>
                        <div class="char-counter" data-target="excerpt_es">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_es">Contenido (Español) *:</label>
                        <textarea id="content_es" name="content_es" class="content-textarea" required
                                  placeholder="Escribe tu artículo aquí..."><?php echo getFormValue('content_es', $form_data); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_es">Meta Description (Español):</label>
                            <textarea id="meta_description_es" name="meta_description_es" maxlength="160"
                                      placeholder="Descripción para Google..."><?php echo getFormValue('meta_description_es', $form_data); ?></textarea>
                            <div class="char-counter" data-target="meta_description_es">0/160</div>
                            <div class="validation-error" id="meta_description_es_error" style="display: none;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_es">Keywords (Español):</label>
                            <input type="text" id="meta_keywords_es" name="meta_keywords_es"
                                   value="<?php echo getFormValue('meta_keywords_es', $form_data); ?>"
                                   placeholder="numerología, números, cálculo">
                        </div>
                    </div>
                </div>
                
                <!-- Contenido Inglés -->
                <div class="language-content" id="content-en">
                    <div class="form-group">
                        <label for="title_en">Título (Inglés) *:</label>
                        <input type="text" id="title_en" name="title_en" required
                               value="<?php echo getFormValue('title_en', $form_data); ?>"
                               placeholder="What is Numerology? Complete Guide">
                    </div>

                    
                        <div class="form-group">
                            <label for="seo_title_en">
                                SEO Title (English) 
                                <span class="char-counter" data-target="seo_title_en">0/300</span>
                            </label>
                            <input type="text" 
                                id="seo_title_en" 
                                name="seo_title_en" 
                                maxlength="300"
                                value="<?php echo getFormValue('seo_title_en', $form_data); ?>"
                                placeholder="SEO optimized title in English">
                            <small class="field-help">
                                Title for Google and social media sharing
                            </small>
                        </div>
                    
                    
                    <div class="form-group">
                        <label for="slug_en">Slug (Inglés):</label>
                        <input type="text" id="slug_en" name="slug_en"
                               value="<?php echo getFormValue('slug_en', $form_data); ?>"
                               placeholder="what-is-numerology-complete-guide">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_en">Resumen (Inglés):</label>
                        <textarea id="excerpt_en" name="excerpt_en" maxlength="200"
                                  placeholder="Brief description of the article..."><?php echo getFormValue('excerpt_en', $form_data); ?></textarea>
                        <div class="char-counter" data-target="excerpt_en">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_en">Contenido (Inglés) *:</label>
                        <textarea id="content_en" name="content_en" class="content-textarea" required
                                  placeholder="Write your article here..."><?php echo getFormValue('content_en', $form_data); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_en">Meta Description (Inglés):</label>
                            <textarea id="meta_description_en" name="meta_description_en" maxlength="160"
                                      placeholder="Description for Google..."><?php echo getFormValue('meta_description_en', $form_data); ?></textarea>
                            <div class="char-counter" data-target="meta_description_en">0/160</div>
                            <div class="validation-error" id="meta_description_en_error" style="display: none;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_en">Keywords (Inglés):</label>
                            <input type="text" id="meta_keywords_en" name="meta_keywords_en"
                                   value="<?php echo getFormValue('meta_keywords_en', $form_data); ?>"
                                   placeholder="numerology, numbers, calculation">
                        </div>
                    </div>
                </div>
                
                <!-- Contenido Portugués -->
                <div class="language-content" id="content-br">
                    <div class="form-group">
                        <label for="title_br">Título (Portugués) *:</label>
                        <input type="text" id="title_br" name="title_br" required
                               value="<?php echo getFormValue('title_br', $form_data); ?>"
                               placeholder="O que é Numerologia? Guia Completo">
                    </div>

                    
                        <div class="form-group">
                            <label for="seo_title_br">
                                Título SEO (Português) 
                                <span class="char-counter" data-target="seo_title_br">0/300</span>
                            </label>
                            <input type="text" 
                                id="seo_title_br" 
                                name="seo_title_br" 
                                maxlength="300"
                                value="<?php echo getFormValue('seo_title_br', $form_data); ?>"
                                placeholder="Título otimizado para SEO e redes sociais em português">
                            <small class="field-help">
                                Título para Google e compartilhamento em redes sociais
                            </small>
                        </div>
                    
                    
                    <div class="form-group">
                        <label for="slug_br">Slug (Portugués):</label>
                        <input type="text" id="slug_br" name="slug_br"
                               value="<?php echo getFormValue('slug_br', $form_data); ?>"
                               placeholder="o-que-e-numerologia-guia-completo">
                        <small>Se genera automáticamente si se deja vacío</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt_br">Resumen (Portugués):</label>
                        <textarea id="excerpt_br" name="excerpt_br" maxlength="200"
                                  placeholder="Breve descrição do artigo..."><?php echo getFormValue('excerpt_br', $form_data); ?></textarea>
                        <div class="char-counter" data-target="excerpt_br">0/200</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content_br">Contenido (Portugués) *:</label>
                        <textarea id="content_br" name="content_br" class="content-textarea" required
                                  placeholder="Escreva seu artigo aqui..."><?php echo getFormValue('content_br', $form_data); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="meta_description_br">Meta Description (Portugués):</label>
                            <textarea id="meta_description_br" name="meta_description_br" maxlength="160"
                                      placeholder="Descrição para Google..."><?php echo getFormValue('meta_description_br', $form_data); ?></textarea>
                            <div class="char-counter" data-target="meta_description_br">0/160</div>
                            <div class="validation-error" id="meta_description_br_error" style="display: none;"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="meta_keywords_br">Keywords (Portugués):</label>
                            <input type="text" id="meta_keywords_br" name="meta_keywords_br"
                                   value="<?php echo getFormValue('meta_keywords_br', $form_data); ?>"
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
                            <option value="draft" <?php echo ($form_data['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>
                                Borrador
                            </option>
                            <option value="published" <?php echo ($form_data['status'] ?? '') === 'published' ? 'selected' : ''; ?>>
                                Publicar ahora
                            </option>
                            <option value="scheduled" <?php echo ($form_data['status'] ?? '') === 'scheduled' ? 'selected' : ''; ?>>
                                Programar publicación
                            </option>
                        </select>
                    </div>
                    
                    <div class="schedule-fields" id="scheduleFields">
                        <div class="form-group">
                            <label for="publish_date">Fecha:</label>
                            <input type="date" id="publish_date" name="publish_date" form="postForm"
                                value="<?php 
                                    if ($form_data && isset($form_data['published_at']) && $form_data['published_at']) {
                                        echo date('Y-m-d', strtotime($form_data['published_at']));
                                    } elseif ($editing_post && $editing_post['published_at']) {
                                        echo date('Y-m-d', strtotime($editing_post['published_at']));
                                    }
                                ?>">
                            <!-- Debug info para fecha -->
                            <?php if (($editing_post && $editing_post['published_at']) || ($form_data && $form_data['published_at'])): ?>
                                <small style="color: #6c757d; font-size: 0.8rem;">
                                    📅 Fecha guardada: <?php 
                                        $saved_date = $editing_post['published_at'] ?? $form_data['published_at'] ?? '';
                                        echo $saved_date ? date('d/m/Y H:i', strtotime($saved_date)) : 'No establecida';
                                    ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="publish_time">Hora:</label>
                            <input type="time" id="publish_time" name="publish_time" form="postForm"
                                   value="<?php echo $form_data && isset($form_data['published_at']) && $form_data['published_at'] ? date('H:i', strtotime($form_data['published_at'])) : '12:00'; ?>">
                        </div>
                    </div>
                    
                    <div class="publish-actions">
                        <button type="submit" form="postForm" class="btn btn-primary">
                            <?php echo $editing_post ? 'Actualizar Post' : 'Guardar Post'; ?>
                        </button>
                        
                        <?php if ($editing_post): ?>
                            <a href="post-edit.php" class="btn btn-secondary">Nuevo Post</a>
                        <?php endif; ?>
                        <?php if ($editing_post): ?>
                        <!-- Información de debug de fechas -->
                        <div style="margin-top: 1rem; font-size: 0.9rem; color: #6c757d; background: #f8f9fa; padding: 10px; border-radius: 5px;">
                            <strong>📅 Información de Fechas:</strong><br>
                            <strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($editing_post['created_at'])); ?><br>
                            <strong>Actualizado:</strong> <?php echo date('d/m/Y H:i', strtotime($editing_post['updated_at'])); ?><br>
                            
                            <?php if ($editing_post['published_at']): ?>
                                <strong>Fecha de Publicación:</strong> <?php echo date('d/m/Y H:i', strtotime($editing_post['published_at'])); ?><br>
                                <strong>🔍 Debug - published_at (raw):</strong> <code><?php echo htmlspecialchars($editing_post['published_at']); ?></code><br>
                                <strong>🔍 Estado:</strong> <?php echo $editing_post['status']; ?><br>
                            <?php endif; ?>
                            
                            <strong>🕐 Zona horaria del servidor:</strong> <?php echo date_default_timezone_get(); ?><br>
                            <strong>🕐 Hora actual del servidor:</strong> <?php echo date('d/m/Y H:i:s'); ?>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Categoría -->
            <div class="sidebar-section">
                <h3 class="section-title">📁 Categoría</h3>
                
                <div class="form-group">
                    <select id="category_id" name="category_id" form="postForm">
                        <option value="">Sin categoría</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo ($form_data['category_id'] ?? 0) == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name_es']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <!-- Tags -->
            <div class="sidebar-section">
                <h3 class="section-title">🏷️ Tags</h3>
                
                <div class="tags-container">
                    <?php 
                    // CORRECCIÓN: Manejar correctamente los tags seleccionados
                    $selected_tag_ids = [];
                    
                    if ($editing_post && isset($editing_post['tag_ids'])) {
                        // Si estamos editando y hay tag_ids
                        $selected_tag_ids = $editing_post['tag_ids'];
                    } elseif (isset($form_data['tags']) && is_array($form_data['tags'])) {
                        // Si hay datos del formulario (después de error)
                        $selected_tag_ids = $form_data['tags'];
                    }
                    
                    // Debug: mostrar qué tags están seleccionados
                   // error_log("DEBUG: Tags seleccionados para mostrar: " . print_r($selected_tag_ids, true));
                    
                    foreach ($available_tags as $tag): 
                    ?>
                        <label class="tag-checkbox">
                            <input type="checkbox" 
                                name="tags[]" 
                                value="<?php echo $tag['id']; ?>" 
                                form="postForm"
                                <?php echo in_array($tag['id'], $selected_tag_ids) ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars($tag['name_es']); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                
                <small style="color: #6c757d; margin-top: 0.5rem; display: block;">
                    <a href="tags.php" target="_blank">+ Gestionar tags</a>
                </small>
            </div>

            <!-- CORRECCIÓN ADICIONAL: Agregar JavaScript para debug -->
            <script>
            // Debug: Verificar qué tags se están enviando al submit
            document.getElementById('postForm').addEventListener('submit', function(e) {
                const checkedTags = [];
                const tagCheckboxes = document.querySelectorAll('input[name="tags[]"]:checked');
                
                tagCheckboxes.forEach(function(checkbox) {
                    checkedTags.push(checkbox.value);
                });
                
                console.log('Tags que se están enviando:', checkedTags);
                
                // Si no hay tags seleccionados, mostrar alerta (opcional)
                if (checkedTags.length === 0) {
                    console.warn('No hay tags seleccionados');
                }
            });
            </script>
            
            <!-- Imagen de Lista -->
            <div class="sidebar-section">
                <h3 class="section-title">🖼️ Imagen de Lista</h3>
                
                <div class="image-upload" data-type="list" onclick="document.getElementById('imageListInput').click()">
                    <?php if ($form_data && $form_data['image_list']): ?>
                        <img src="/images/blog/<?php echo $form_data['image_list']; ?>" class="image-preview" alt="Preview">
                        <div class="image-filename"><?php echo $form_data['image_list']; ?></div>
                    <?php else: ?>
                        <div>📷 Click para subir imagen</div>
                        <small>Para la lista de posts (recomendado: 400×300px)</small>
                    <?php endif; ?>
                </div>
                
                <input type="file" id="imageListInput" accept="image/*" style="display: none;">
                <input type="hidden" name="image_list" form="postForm" value="<?php echo getFormValue('image_list', $form_data); ?>">
                
                <div class="form-group" style="margin-top: 1rem;">
                    <label>Alt Text por idioma:</label>
                    <input type="text" name="image_alt_es" form="postForm" placeholder="Texto alternativo (ES)"
                           value="<?php echo getFormValue('image_alt_es', $form_data); ?>" style="margin-bottom: 0.5rem;">
                    <input type="text" name="image_alt_en" form="postForm" placeholder="Alt text (EN)"
                           value="<?php echo getFormValue('image_alt_en', $form_data); ?>" style="margin-bottom: 0.5rem;">
                    <input type="text" name="image_alt_br" form="postForm" placeholder="Texto alternativo (BR)"
                           value="<?php echo getFormValue('image_alt_br', $form_data); ?>">
                </div>
            </div>
            
            <!-- Imagen de Contenido -->
            <div class="sidebar-section">
                <h3 class="section-title">🖼️ Imagen de Contenido</h3>
                
                <div class="image-upload" data-type="content" onclick="document.getElementById('imageContentInput').click()">
                    <?php if ($form_data && $form_data['image_content']): ?>
                        <img src="/images/blog/<?php echo $form_data['image_content']; ?>" class="image-preview" alt="Preview">
                        <div class="image-filename"><?php echo $form_data['image_content']; ?></div>
                    <?php else: ?>
                        <div>📷 Click para subir imagen</div>
                        <small>Para el artículo (recomendado: 1200×450px)</small>
                    <?php endif; ?>
                </div>
                
                <input type="file" id="imageContentInput" accept="image/*" style="display: none;">
                <input type="hidden" name="image_content" form="postForm" value="<?php echo getFormValue('image_content', $form_data); ?>">
            </div>
        </div>
    </main>

    <!-- MEJORA: JavaScript para validación y preservación -->
    <script>
        // Tabs de idiomas
        document.querySelectorAll('.language-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const lang = this.getAttribute('data-lang');
                
                // Actualizar tabs activos
                document.querySelectorAll('.language-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.language-content').forEach(c => c.classList.remove('active'));
                
                this.classList.add('active');
                document.getElementById('content-' + lang).classList.add('active');
            });
        });
        
        // MEJORA: Contadores de caracteres con validación
        function updateCharCounter(textarea) {
            const counter = document.querySelector(`.char-counter[data-target="${textarea.id}"]`);
            if (counter) {
                const current = textarea.value.length;
                const max = textarea.getAttribute('maxlength');
                counter.textContent = `${current}/${max}`;
                
                // Marcar si excede el límite
                if (current > max) {
                    counter.classList.add('over-limit');
                    textarea.classList.add('error-highlight');
                } else {
                    counter.classList.remove('over-limit');
                    textarea.classList.remove('error-highlight');
                }
            }
        }
        
        // Inicializar contadores
        document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
            updateCharCounter(textarea);
            textarea.addEventListener('input', () => updateCharCounter(textarea));
        });
        
        // MEJORA: Validación antes del envío
        document.getElementById('postForm').addEventListener('submit', function(e) {
            let hasErrors = false;
            const errors = [];
            
            // Validar meta descriptions
            const metaFields = ['meta_description_es', 'meta_description_en', 'meta_description_br'];
            metaFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                const errorDiv = document.getElementById(fieldId + '_error');
                
                if (field && field.value.length > 160) {
                    hasErrors = true;
                    errors.push(`Meta description ${fieldId.split('_')[2].toUpperCase()} no puede exceder 160 caracteres (actual: ${field.value.length})`);
                    field.classList.add('error-highlight');
                    if (errorDiv) {
                        errorDiv.textContent = `Máximo 160 caracteres (actual: ${field.value.length})`;
                        errorDiv.style.display = 'block';
                    }
                } else {
                    field.classList.remove('error-highlight');
                    if (errorDiv) {
                        errorDiv.style.display = 'none';
                    }
                }
            });
            
            // Validar campos requeridos
            const requiredFields = ['title_es', 'title_en', 'title_br', 'content_es', 'content_en', 'content_br'];
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && !field.value.trim()) {
                    hasErrors = true;
                    errors.push(`Campo requerido: ${fieldId}`);
                    field.classList.add('error-highlight');
                } else if (field) {
                    field.classList.remove('error-highlight');
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                
                // Mostrar errores
                let errorMessage = 'Por favor corrige los siguientes errores:\n\n';
                errors.forEach(error => errorMessage += '• ' + error + '\n');
                alert(errorMessage);
                
                // Ir al primer campo con error
                const firstError = document.querySelector('.error-highlight');
                if (firstError) {
                    firstError.focus();
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                return false;
            }
            
            // Confirmar publicación
            const status = document.getElementById('status').value;
            if (status === 'published') {
                if (!confirm('¿Estás seguro de que quieres publicar este post ahora?')) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Mostrar indicador de guardado
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = '💾 Guardando...';
            submitBtn.disabled = true;
            
            // Restaurar botón si hay error (el éxito redirige o recarga)
            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });

        // FUNCIÓN PRINCIPAL - Solo una versión
           function toggleScheduleFields() {
            // Obtener elementos cada vez que se llama (scope seguro)
            const statusSelect = document.getElementById('status');
            const scheduleFields = document.getElementById('scheduleFields');
            
            if (!statusSelect || !scheduleFields) {
                console.log('Elementos no encontrados en toggleScheduleFields');
                return;
            }
            
            console.log('Estado seleccionado:', statusSelect.value);
            
            // Mostrar campos de fecha para AMBOS: "scheduled" Y "published"
            if (statusSelect.value === 'scheduled' || statusSelect.value === 'published') {
                scheduleFields.classList.add('show');
                console.log('Mostrando campos de fecha');
                
                // Si no hay fecha, poner valores por defecto
                const publishDate = document.getElementById('publish_date');
                const publishTime = document.getElementById('publish_time');
                
                if (publishDate && !publishDate.value) {
                    if (statusSelect.value === 'published') {
                        publishTime.value = '10:00';
                    } else {
                        publishTime.value = '10:00';
                    }
                }
            } else {
                scheduleFields.classList.remove('show');
                console.log('Ocultando campos de fecha');
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Referencias a elementos
            const statusSelect = document.getElementById('status');
            const scheduleFields = document.getElementById('scheduleFields');
            
            if (!statusSelect || !scheduleFields) {
                console.log('Elementos no encontrados');
                return;
            }
            

            // Cambiar el label del campo fecha según el estado
            function updateDateLabels() {
                const statusSelect = document.getElementById('status');
                const dateLabel = document.querySelector('label[for="publish_date"]');
                const timeLabel = document.querySelector('label[for="publish_time"]');
                
                if (statusSelect.value === 'published') {
                    if (dateLabel) dateLabel.textContent = 'Fecha histórica:';
                    if (timeLabel) timeLabel.textContent = 'Hora histórica:';
                } else if (statusSelect.value === 'scheduled') {
                    if (dateLabel) dateLabel.textContent = 'Fecha:';
                    if (timeLabel) timeLabel.textContent = 'Hora:';
                }
            }

            // Llamar updateDateLabels cuando cambie el estado
            statusSelect.addEventListener('change', function() {
                toggleScheduleFields();
                updateDateLabels();
            });
            
            
            // Event listener
            statusSelect.addEventListener('change', toggleScheduleFields);
            
            // Ejecutar al cargar
            toggleScheduleFields();
            
            // Función para fechas históricas
            const publishDateInput = document.getElementById('publish_date');
            if (publishDateInput) {
                publishDateInput.addEventListener('change', function() {
                    const selectedDate = new Date(this.value + ' ' + (document.getElementById('publish_time').value || '00:00'));
                    const now = new Date();
                    
                    if (selectedDate < now && statusSelect.value === 'scheduled') {
                        if (confirm('La fecha seleccionada es anterior a hoy. ¿Quieres cambiar el estado a "Publicado"?')) {
                            statusSelect.value = 'published';
                            toggleScheduleFields();
                        }
                    }
                });
            }
        });

        // AGREGAR: Función para detectar fechas históricas y cambiar estado automáticamente
        document.addEventListener('DOMContentLoaded', function() {
            const publishDateInput = document.getElementById('publish_date');
            const statusSelect = document.getElementById('status');
            
            if (publishDateInput) {
                publishDateInput.addEventListener('change', function() {
                    const selectedDate = new Date(this.value + ' ' + (document.getElementById('publish_time').value || '00:00'));
                    const now = new Date();
                    
                    // Si la fecha seleccionada es anterior a ahora, cambiar estado a "published"
                    if (selectedDate < now && statusSelect.value === 'scheduled') {
                        // Preguntar al usuario si quiere publicar inmediatamente
                        if (confirm('La fecha seleccionada es anterior a hoy. ¿Quieres cambiar el estado a "Publicado"?')) {
                            statusSelect.value = 'published';
                            toggleScheduleFields(); // Actualizar la interfaz
                        }
                    }
                });
            }
        });
        
        document.getElementById('status').addEventListener('change', toggleScheduleFields);
        toggleScheduleFields(); // Ejecutar al cargar
        
        // MEJORA: Generar slugs automáticamente
        function generateSlug(text) {
            return text
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '') // Remover acentos
                .replace(/[^a-z0-9\s-]/g, '') // Solo letras, números, espacios y guiones
                .trim()
                .replace(/\s+/g, '-') // Espacios a guiones
                .replace(/-+/g, '-'); // Multiple guiones a uno solo
        }
        
        // Auto-generar slugs cuando el título cambia
        ['es', 'en', 'br'].forEach(lang => {
            const titleField = document.getElementById(`title_${lang}`);
            const slugField = document.getElementById(`slug_${lang}`);
            
            if (titleField && slugField) {
                titleField.addEventListener('input', function() {
                    if (!slugField.value || slugField.dataset.autoGenerated === 'true') {
                        slugField.value = generateSlug(this.value);
                        slugField.dataset.autoGenerated = 'true';
                    }
                });
                
                // Marcar cuando el usuario edita manualmente el slug
                slugField.addEventListener('input', function() {
                    this.dataset.autoGenerated = 'false';
                });
            }
        });
        
        // REEMPLAZAR el JavaScript de subida de imágenes en post-edit.php
// Buscar las líneas que dicen "// MEJORA: Subida de imágenes" y reemplazar por esto:

// ========================================
// SUBIDA DE IMÁGENES QUE SÍ FUNCIONA
// ========================================

// Subida de imagen para listados
document.getElementById('imageListInput').addEventListener('change', function() {
    handleImageUpload(this, 'list');
});

// Subida de imagen de contenido
document.getElementById('imageContentInput').addEventListener('change', function() {
    handleImageUpload(this, 'content');
});

function handleImageUpload(inputElement, type) {
    const file = inputElement.files[0];
    
    if (!file) return;
    
    console.log('🔄 Iniciando upload:', file.name, 'Tipo:', type);
    
    // Validaciones básicas
    if (!file.type.startsWith('image/')) {
        alert('Por favor selecciona un archivo de imagen válido.');
        inputElement.value = '';
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        alert('La imagen es muy grande. Máximo 5MB permitido.');
        inputElement.value = '';
        return;
    }
    
    // Preparar FormData para subida
    const formData = new FormData();
    formData.append('image', file);
    formData.append('type', type);
    formData.append('action', 'upload_image');
    formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
    
    console.log('📤 Enviando datos:', {
        fileName: file.name,
        fileSize: file.size,
        fileType: file.type,
        uploadType: type
    });
    
    // Mostrar estado de carga
    const uploadDiv = document.querySelector(`.image-upload[data-type="${type}"]`);
    const originalContent = uploadDiv.innerHTML;
    uploadDiv.innerHTML = `
        <div style="text-align: center; padding: 20px;">
            <div>📤 Subiendo imagen...</div>
            <div style="margin-top: 10px;">
                <div style="width: 100%; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                    <div id="progress-${type}" style="width: 0%; height: 6px; background: #007bff; transition: width 0.3s;"></div>
                </div>
            </div>
        </div>
    `;
    
    // Simular progreso
    let progress = 0;
    const progressBar = document.getElementById(`progress-${type}`);
    const progressInterval = setInterval(() => {
        progress += Math.random() * 30;
        if (progress > 90) progress = 90;
        progressBar.style.width = progress + '%';
    }, 200);
    
    // Hacer la subida AJAX con debugging extendido
    fetch(window.location.href, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => {
        console.log('📡 Respuesta recibida:', response.status, response.statusText);
        console.log('📋 Headers:', response.headers);
        
        // Verificar si la respuesta es JSON
        const contentType = response.headers.get('content-type');
        console.log('📄 Content-Type:', contentType);
        
        if (!contentType || !contentType.includes('application/json')) {
            console.error('❌ La respuesta NO es JSON:', contentType);
            throw new Error('La respuesta del servidor no es JSON válido');
        }
        
        return response.text(); // Primero como texto para debug
    })
    .then(responseText => {
        console.log('📝 Respuesta cruda:', responseText);
        
        // Intentar parsear como JSON
        let data;
        try {
            data = JSON.parse(responseText);
            console.log('✅ JSON parseado:', data);
        } catch (e) {
            console.error('❌ Error parseando JSON:', e);
            console.error('📄 Contenido que causó error:', responseText.substring(0, 500));
            throw new Error('Error parseando respuesta JSON: ' + e.message);
        }
        
        clearInterval(progressInterval);
        progressBar.style.width = '100%';
        
        setTimeout(() => {
            if (data.success) {
                console.log('🎉 Upload exitoso:', data.filename);
                
                // Actualizar vista previa
                uploadDiv.innerHTML = `
                    <img src="/images/blog/${data.filename}" class="image-preview" alt="Preview" style="max-width: 100%; border-radius: 8px;">
                    <div class="image-filename" style="margin-top: 8px; font-size: 0.8rem; color: #666;">
                        📷 ${data.filename}
                    </div>
                    <div style="font-size: 0.7rem; color: #999; margin-top: 4px;">
                        ${data.info ? `${data.info.size} - ${data.info.type}` : ''}
                    </div>
                `;
                
                // Actualizar campo hidden
                const hiddenInput = document.querySelector(`input[name="image_${type}"]`);
                if (hiddenInput) {
                    hiddenInput.value = data.filename;
                    console.log('💾 Campo actualizado:', `image_${type}`, '=', data.filename);
                }
                
            } else {
                console.error('❌ Error del servidor:', data.message);
                alert('Error: ' + data.message);
                uploadDiv.innerHTML = originalContent;
            }
        }, 500);
        
    })
    .catch(error => {
        console.error('💥 Error completo:', error);
        clearInterval(progressInterval);
        
        alert('Error subiendo imagen: ' + error.message + '\n\nRevisa la consola para más detalles.');
        uploadDiv.innerHTML = originalContent;
    });
    
    // Limpiar input
    inputElement.value = '';
}

// Función para mostrar notificaciones
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.innerHTML = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 16px;
        border-radius: 6px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        min-width: 300px;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        ${type === 'success' ? 'background: #28a745;' : 
          type === 'error' ? 'background: #dc3545;' : 
          'background: #17a2b8;'}
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remover después de 4 segundos
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        notification.style.transition = 'all 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}
        
        // MEJORA: Atajos de teclado
        document.addEventListener('keydown', function(e) {
            // Ctrl + S para guardar
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('postForm').dispatchEvent(new Event('submit', {bubbles: true}));
            }
            
            // Ctrl + 1, 2, 3 para cambiar idiomas
            if (e.ctrlKey && ['1', '2', '3'].includes(e.key)) {
                e.preventDefault();
                const langs = ['es', 'en', 'br'];
                const langIndex = parseInt(e.key) - 1;
                if (langs[langIndex]) {
                    document.querySelector(`[data-lang="${langs[langIndex]}"]`).click();
                }
            }
        });
        
        // Mostrar atajos disponibles en consola
        console.log(`
🚀 Atajos disponibles:
• Ctrl + S: Guardar post
• Ctrl + 1: Cambiar a Español
• Ctrl + 2: Cambiar a Inglés  
• Ctrl + 3: Cambiar a Portugués
        `);


// AGREGAR AL FINAL DEL <script> EN post-edit.php, ANTES DEL 

// ========================================
// KEEP-ALIVE DE SESIÓN (SOLUCIONA TU PROBLEMA)
// ========================================
function startSessionKeepAlive() {
    console.log('Iniciando keep-alive de sesión...');
    
    setInterval(() => {
        fetch('session_keepalive.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(response => response.json())
        .then(data => {
            if (!data.authenticated) {
                // Si la sesión expiró, avisar al usuario
                alert('Tu sesión ha expirado. Serás redirigido al login. GUARDA tu trabajo primero si puedes copiando el contenido.');
                
                // Dar tiempo para que copie el contenido
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 5000);
            } else {
                console.log('Sesión mantenida activa ✅');
            }
        }).catch(error => {
            console.error('Error verificando sesión:', error);
        });
    }, 300000); // Cada 5 minutos (300,000 ms)
}

// ========================================
// AUTO-GUARDADO (BONUS DE SEGURIDAD)
// ========================================
let autoSaveInterval;
let lastSaveTime = Date.now();
let formChanged = false;

function startAutoSave() {
    console.log('Iniciando auto-guardado...');
    
    // Detectar cambios en el formulario
    document.querySelectorAll('input, textarea, select').forEach(element => {
        element.addEventListener('input', () => {
            formChanged = true;
        });
        element.addEventListener('change', () => {
            formChanged = true;
        });
    });
    
    // Auto-guardar cada 2 minutos si hay cambios
    autoSaveInterval = setInterval(() => {
        if (formChanged && (Date.now() - lastSaveTime) > 120000) {
            console.log('Iniciando auto-guardado...');
            
            const form = document.getElementById('postForm');
            if (!form) return;

            // Saltear si algún campo requerido está vacío para evitar errores de validación
            const requiredForAutoSave = ['title_es', 'title_en', 'title_br', 'content_es', 'content_en', 'content_br'];
            const missingFields = requiredForAutoSave.filter(id => {
                const el = document.getElementById(id);
                return !el || !el.value.trim();
            });
            if (missingFields.length > 0) {
                console.log('Auto-guardado omitido: campos incompletos:', missingFields);
                return;
            }

            const formData = new FormData(form);
            
            // Forzar status como draft para auto-guardado
            formData.set('status', 'draft');
            formData.set('action', 'save_post');
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            }).then(response => response.text())
            .then(data => {
                if (data.includes('✅') || data.includes('success')) {
                    console.log('Auto-guardado completado ✅');
                    lastSaveTime = Date.now();
                    formChanged = false;
                    
                    // Mostrar notificación discreta
                    showAutoSaveNotification();
                } else {
                    console.error('Error en auto-guardado');
                }
            }).catch(error => {
                console.error('Error en auto-guardado:', error);
            });
        }
    }, 60000); // Verificar cada minuto
}

function showAutoSaveNotification() {
    // Crear notificación temporal
    const notification = document.createElement('div');
    notification.innerHTML = '💾 Borrador guardado automáticamente';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        z-index: 1000;
        font-size: 14px;
        font-family: Arial, sans-serif;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// ========================================
// INICIALIZAR TODO
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    // OBLIGATORIO: Keep-alive para mantener sesión
    startSessionKeepAlive();
    
    // OPCIONAL: Auto-guardado para seguridad extra
    startAutoSave();
    
    console.log('Sistema de keep-alive y auto-guardado iniciado ✅');
});
       


// Contador de caracteres para títulos SEO
document.addEventListener('DOMContentLoaded', function() {
    // Configurar contadores para los nuevos campos
    const seoFields = ['seo_title_es', 'seo_title_en', 'seo_title_br'];
    
    seoFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const counter = document.querySelector(`[data-target="${fieldId}"]`);
        
        if (field && counter) {
            // Función para actualizar contador
            function updateCounter() {
                const length = field.value.length;
                const maxLength = 300;
                counter.textContent = `${length}/${maxLength}`;
                
                // Cambiar color según proximidad al límite
                counter.classList.remove('warning', 'danger');
                if (length > maxLength * 0.9) {
                    counter.classList.add('danger');
                } else if (length > maxLength * 0.8) {
                    counter.classList.add('warning');
                }
            }
            
            // Inicializar contador
            updateCounter();
            
            // Actualizar en tiempo real
            field.addEventListener('input', updateCounter);
        }
    });
    
    // Validación del tiempo de lectura
    const readingTimeField = document.getElementById('reading_time');
    if (readingTimeField) {
        readingTimeField.addEventListener('change', function() {
            const value = parseInt(this.value);
            if (value < 1) {
                this.value = 1;
            } else if (value > 999) {
                this.value = 999;
            }
        });
    }
    
    // Auto-copiar título principal a título SEO si está vacío (función helper)
    function setupTitleCopy(mainField, seoField) {
        const main = document.getElementById(mainField);
        const seo = document.getElementById(seoField);
        
        if (main && seo) {
            // Botón para copiar título
            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'btn-link';
            copyBtn.innerHTML = '📋 Copiar título principal';
            copyBtn.style.fontSize = '0.8rem';
            copyBtn.style.marginLeft = '10px';
            
            copyBtn.addEventListener('click', function() {
                seo.value = main.value;
                // Disparar evento para actualizar contador
                seo.dispatchEvent(new Event('input'));
            });
            
            // Insertar botón después del campo SEO
            seo.parentNode.appendChild(copyBtn);
        }
    }
    
    // Configurar botones de copia para cada idioma
    setupTitleCopy('title_es', 'seo_title_es');
    setupTitleCopy('title_en', 'seo_title_en');
    setupTitleCopy('title_br', 'seo_title_br');
});
    </script>
</body>
</html>