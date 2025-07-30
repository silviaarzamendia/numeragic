<?php
/**
 * Gestor principal del blog multiidioma
 * Numeragic - Blog System
 * VERSIÓN MEJORADA con preservación de datos y mejores validaciones
 */

class BlogManager {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Crear o actualizar un post
     * MEJORADO: Mejor manejo de errores y preservación de datos
     */
    public function savePost($data) {
        try {
            $this->db->beginTransaction();
            
            // Validar datos requeridos
            $validation = $this->validatePostData($data);
            if (!$validation['valid']) {
                throw new Exception($validation['message']);
            }
            
            // Generar slugs únicos si no se proporcionan
            $data = $this->generateSlugs($data);
            
            if (isset($data['id']) && $data['id']) {
                // Actualizar post existente
                $post_id = $this->updatePost($data);
            } else {
                // Crear nuevo post
                $post_id = $this->createPost($data);
            }
            
            // Manejar tags
            $this->updatePostTags($post_id, $data['tags'] ?? []);
            
            $this->db->commit();
            
            // Log de la acción
            $action = isset($data['id']) ? 'post_updated' : 'post_created';
            logActivity($action, "Post ID: $post_id, Título ES: " . $data['title_es']);
            
            return ['success' => true, 'post_id' => $post_id, 'message' => 'Post guardado exitosamente'];
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Error saving post: " . $e->getMessage());
            
            // MEJORA: Devolver mensaje específico para el usuario
            $userMessage = $this->getUserFriendlyErrorMessage($e->getMessage());
            
            return ['success' => false, 'message' => $userMessage];
        }
    }
    
    /**
     * NUEVO: Auto-guardar borrador
     */
    public function autoSaveDraft($data) {
        try {
            // Solo auto-guardar si ya existe el post
            if (!isset($data['id']) || !$data['id']) {
                return ['success' => false, 'message' => 'Auto-guardado solo disponible para posts existentes'];
            }
            
            // Forzar status a draft para auto-guardado
            $data['status'] = 'draft';
            
            // Validación mínima para auto-guardado (solo campos no vacíos)
            $minValidation = $this->validateForAutoSave($data);
            if (!$minValidation['valid']) {
                return ['success' => false, 'message' => $minValidation['message']];
            }
            
            // Guardar solo si hay cambios significativos
            $currentPost = $this->getPost($data['id']);
            if (!$this->hasSignificantChanges($currentPost, $data)) {
                return ['success' => true, 'message' => 'Sin cambios para auto-guardar'];
            }
            
            // Auto-generar slugs si están vacíos
            $data = $this->generateSlugs($data);
            
            // Actualizar
            $this->db->beginTransaction();
            $post_id = $this->updatePost($data);
            $this->updatePostTags($post_id, $data['tags'] ?? []);
            $this->db->commit();
            
            // Log discreto
            logActivity('post_auto_saved', "Post ID: $post_id");
            
            return ['success' => true, 'post_id' => $post_id, 'message' => 'Borrador auto-guardado'];
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Error auto-saving draft: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error en auto-guardado'];
        }
    }
    
    /**
     * NUEVO: Validación mínima para auto-guardado
     */
    private function validateForAutoSave($data) {
        // Solo verificar que al menos un título no esté vacío
        if (empty($data['title_es']) && empty($data['title_en']) && empty($data['title_br'])) {
            return ['valid' => false, 'message' => 'Al menos un título debe estar completo'];
        }
        
        return ['valid' => true];
    }
    
    /**
     * NUEVO: Verificar si hay cambios significativos
     */
    private function hasSignificantChanges($currentPost, $newData) {
        if (!$currentPost) return true;
        
        // Campos importantes a verificar
        $importantFields = [
            'title_es', 'title_en', 'title_br',
            'content_es', 'content_en', 'content_br',
            'excerpt_es', 'excerpt_en', 'excerpt_br',
            'meta_description_es', 'meta_description_en', 'meta_description_br'
        ];
        
        foreach ($importantFields as $field) {
            $currentValue = trim($currentPost[$field] ?? '');
            $newValue = trim($newData[$field] ?? '');
            
            if ($currentValue !== $newValue) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * MEJORADO: Mensajes de error más amigables
     */
    private function getUserFriendlyErrorMessage($error) {
        // Si el error ya contiene información específica (como nuestras nuevas validaciones)
        if (strpos($error, 'descripción meta') !== false || 
            strpos($error, 'resumen') !== false ||
            strpos($error, 'título') !== false) {
            return $error; // Ya es un mensaje amigable
        }
        
        // Para errores genéricos, mejorar el mensaje
        if (strpos($error, 'meta_description') !== false && strpos($error, '160') !== false) {
            return 'Una de las descripciones meta es muy larga. Máximo 160 caracteres permitidos.';
        }
        
        if (strpos($error, 'title') !== false && strpos($error, '300') !== false) {
            return 'Uno de los títulos es muy largo. Máximo 300 caracteres permitidos.';
        }
        
        if (strpos($error, 'Campo requerido') !== false) {
            return 'Por favor completa todos los campos obligatorios (títulos y contenidos en los 3 idiomas).';
        }
        
        if (strpos($error, 'slug') !== false && strpos($error, 'existe') !== false) {
            return 'El slug ya existe. Por favor usa uno diferente o déjalo vacío para generarlo automáticamente.';
        }
        
        // Mensaje genérico para errores no específicos
        return 'Error al guardar: ' . $error;
    }
    
    /**
     * MEJORADO: Validación más específica y amigable
     */
    private function validatePostData($data) {
        $required = ['title_es', 'title_en', 'title_br', 'content_es', 'content_en', 'content_br'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['valid' => false, 'message' => "Campo requerido: $field"];
            }
        }
        
        // MEJORA: Validar longitud de títulos con mensajes específicos
        foreach (['title_es', 'title_en', 'title_br'] as $field) {
            if (strlen($data[$field]) > 300) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = strlen($data[$field]);
                $excess = $currentLength - 300;
                return ['valid' => false, 'message' => "El título en {$langNames[$lang]} es muy largo. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 300 caracteres."];
            }
        }
        
        // MEJORA: Validar meta descriptions con mensajes específicos y amigables
        foreach (['meta_description_es', 'meta_description_en', 'meta_description_br'] as $field) {
            if (isset($data[$field]) && strlen($data[$field]) > 160) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = strlen($data[$field]);
                $excess = $currentLength - 160;
                return ['valid' => false, 'message' => "La descripción meta en {$langNames[$lang]} es muy larga. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 160 caracteres."];
            }
        }
        
        // MEJORA: Validar excerpts
        foreach (['excerpt_es', 'excerpt_en', 'excerpt_br'] as $field) {
            if (isset($data[$field]) && strlen($data[$field]) > 200) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = strlen($data[$field]);
                $excess = $currentLength - 200;
                return ['valid' => false, 'message' => "El resumen en {$langNames[$lang]} es muy largo. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 200 caracteres."];
            }
        }
        
        // MEJORA: Validar que al menos una meta descripción esté completa si se está publicando
        if (($data['status'] ?? '') === 'published') {
            $hasMetaDescription = false;
            foreach (['meta_description_es', 'meta_description_en', 'meta_description_br'] as $field) {
                if (!empty($data[$field])) {
                    $hasMetaDescription = true;
                    break;
                }
            }
            if (!$hasMetaDescription) {
                return ['valid' => false, 'message' => 'Al menos una meta descripción es requerida para publicar el post'];
            }
        }
        
        return ['valid' => true];
    }
    
    /**
     * Crear nuevo post
     */
    private function createPost($data) {
        $sql = "INSERT INTO posts (
            slug_es, slug_en, slug_br,
            title_es, title_en, title_br,
            meta_description_es, meta_description_en, meta_description_br,
            meta_keywords_es, meta_keywords_en, meta_keywords_br,
            content_es, content_en, content_br,
            excerpt_es, excerpt_en, excerpt_br,
            image_list, image_content,
            image_alt_es, image_alt_en, image_alt_br,
            category_id, status, published_at, author
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['title_es'], $data['title_en'], $data['title_br'],
            $data['meta_description_es'] ?? '', $data['meta_description_en'] ?? '', $data['meta_description_br'] ?? '',
            $data['meta_keywords_es'] ?? '', $data['meta_keywords_en'] ?? '', $data['meta_keywords_br'] ?? '',
            $data['content_es'], $data['content_en'], $data['content_br'],
            $data['excerpt_es'] ?? '', $data['excerpt_en'] ?? '', $data['excerpt_br'] ?? '',
            $data['image_list'] ?? '', $data['image_content'] ?? '',
            $data['image_alt_es'] ?? '', $data['image_alt_en'] ?? '', $data['image_alt_br'] ?? '',
            $data['category_id'] ?? null,
            $data['status'] ?? 'draft',
            $data['published_at'] ?? null,
            $data['author'] ?? 'Numeragic Team'
        ];
        
        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Actualizar post existente
     */
    private function updatePost($data) {
        $sql = "UPDATE posts SET 
            slug_es = ?, slug_en = ?, slug_br = ?,
            title_es = ?, title_en = ?, title_br = ?,
            meta_description_es = ?, meta_description_en = ?, meta_description_br = ?,
            meta_keywords_es = ?, meta_keywords_en = ?, meta_keywords_br = ?,
            content_es = ?, content_en = ?, content_br = ?,
            excerpt_es = ?, excerpt_en = ?, excerpt_br = ?,
            image_list = ?, image_content = ?,
            image_alt_es = ?, image_alt_en = ?, image_alt_br = ?,
            category_id = ?, status = ?, published_at = ?, author = ?,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = ?";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['title_es'], $data['title_en'], $data['title_br'],
            $data['meta_description_es'] ?? '', $data['meta_description_en'] ?? '', $data['meta_description_br'] ?? '',
            $data['meta_keywords_es'] ?? '', $data['meta_keywords_en'] ?? '', $data['meta_keywords_br'] ?? '',
            $data['content_es'], $data['content_en'], $data['content_br'],
            $data['excerpt_es'] ?? '', $data['excerpt_en'] ?? '', $data['excerpt_br'] ?? '',
            $data['image_list'] ?? '', $data['image_content'] ?? '',
            $data['image_alt_es'] ?? '', $data['image_alt_en'] ?? '', $data['image_alt_br'] ?? '',
            $data['category_id'] ?? null,
            $data['status'] ?? 'draft',
            $data['published_at'] ?? null,
            $data['author'] ?? 'Numeragic Team',
            $data['id']
        ];
        
        $this->db->query($sql, $params);
        return $data['id'];
    }
    
    /**
     * MEJORADO: Generar slugs únicos con mejor manejo
     */
    private function generateSlugs($data) {
        if (empty($data['slug_es'])) {
            $data['slug_es'] = $this->createUniqueSlug($data['title_es'], 'es', $data['id'] ?? null);
        }
        if (empty($data['slug_en'])) {
            $data['slug_en'] = $this->createUniqueSlug($data['title_en'], 'en', $data['id'] ?? null);
        }
        if (empty($data['slug_br'])) {
            $data['slug_br'] = $this->createUniqueSlug($data['title_br'], 'br', $data['id'] ?? null);
        }
        
        return $data;
    }
    
    /**
     * Crear slug único
     */
    private function createUniqueSlug($title, $lang, $exclude_id = null) {
        $base_slug = $this->slugify($title);
        $slug = $base_slug;
        $counter = 1;
        
        while ($this->slugExists($slug, $lang, $exclude_id)) {
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * MEJORADO: Convertir texto a slug con mejor manejo de caracteres especiales
     */
    private function slugify($text) {
        // Caracteres específicos del español y portugués
        $replacements = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
            'ã' => 'a', 'õ' => 'o', 'ç' => 'c', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u',
            'À' => 'a', 'È' => 'e', 'Ì' => 'i', 'Ò' => 'o', 'Ù' => 'u',
            'Â' => 'a', 'Ê' => 'e', 'Î' => 'i', 'Ô' => 'o', 'Û' => 'u',
            'Ã' => 'a', 'Õ' => 'o', 'Ç' => 'c', 'Ñ' => 'n'
        ];
        
        $text = strtr($text, $replacements);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/\s+/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        $text = trim($text, '-');
        
        // Asegurar que el slug no esté vacío
        if (empty($text)) {
            $text = 'post-' . date('Y-m-d-H-i-s');
        }
        
        return $text;
    }
    
    /**
     * Verificar si el slug existe
     */
    private function slugExists($slug, $lang, $exclude_id = null) {
        $sql = "SELECT id FROM posts WHERE slug_$lang = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        return $this->db->fetch($sql, $params) !== false;
    }
    
    /**
     * Actualizar tags del post
     */
    private function updatePostTags($post_id, $tag_ids) {
        // Eliminar tags existentes
        $this->db->query("DELETE FROM post_tags WHERE post_id = ?", [$post_id]);
        
        // Agregar nuevos tags
        if (!empty($tag_ids)) {
            foreach ($tag_ids as $tag_id) {
                $this->db->query(
                    "INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)",
                    [$post_id, $tag_id]
                );
            }
        }
    }
    
    /**
     * Obtener post por ID
     */
    public function getPost($id) {
        $sql = "SELECT p.*, c.name_es as category_name, c.slug_es as category_slug
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?";
        
        $post = $this->db->fetch($sql, [$id]);
        
        if ($post) {
            // Obtener tags del post
            $tags_sql = "SELECT t.id, t.name_es, t.name_en, t.name_br 
                        FROM tags t 
                        INNER JOIN post_tags pt ON t.id = pt.tag_id 
                        WHERE pt.post_id = ?";
            $post['tags'] = $this->db->fetchAll($tags_sql, [$id]);
            $post['tag_ids'] = array_column($post['tags'], 'id');
        }
        
        return $post;
    }
    
    /**
     * MEJORADO: Obtener posts con mejor filtrado
     */
    public function getPosts($page = 1, $per_page = 15, $status = null, $category_id = null, $search = null) {
        $offset = ($page - 1) * $per_page;
        
        // Base query
        $where_conditions = [];
        $params = [];
        
        // Filtros
        if ($status) {
            $where_conditions[] = "p.status = ?";
            $params[] = $status;
        }
        
        if ($category_id) {
            $where_conditions[] = "p.category_id = ?";
            $params[] = $category_id;
        }
        
        if ($search) {
            $where_conditions[] = "(p.title_es LIKE ? OR p.title_en LIKE ? OR p.title_br LIKE ? OR p.content_es LIKE ?)";
            $search_term = "%$search%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }
        
        $where_clause = empty($where_conditions) ? "" : "WHERE " . implode(" AND ", $where_conditions);
        
        // Query principal
        $sql = "SELECT p.*, c.name_es as category_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                $where_clause 
                ORDER BY p.updated_at DESC 
                LIMIT ? OFFSET ?";
        
        $params[] = $per_page;
        $params[] = $offset;
        
        $posts = $this->db->fetchAll($sql, $params);
        
        // Contar total
        $count_sql = "SELECT COUNT(*) FROM posts p $where_clause";
        $total = $this->db->count($count_sql, array_slice($params, 0, -2));
        
        return [
            'posts' => $posts,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        ];
    }
    
    /**
     * NUEVO: Eliminar imágenes huérfanas
     */
    public function cleanupOrphanedImages() {
        try {
            $imageDir = '../images/blog/';
            if (!is_dir($imageDir)) return ['success' => true, 'cleaned' => 0];
            
            // Obtener todas las imágenes en uso
            $usedImages = [];
            $posts = $this->db->fetchAll("SELECT image_list, image_content FROM posts WHERE image_list != '' OR image_content != ''");
            
            foreach ($posts as $post) {
                if ($post['image_list']) $usedImages[] = $post['image_list'];
                if ($post['image_content']) $usedImages[] = $post['image_content'];
            }
            
            // Obtener archivos del directorio
            $files = glob($imageDir . 'blog_*');
            $cleaned = 0;
            
            foreach ($files as $file) {
                $filename = basename($file);
                if (!in_array($filename, $usedImages)) {
                    // Verificar que el archivo tiene más de 24 horas (seguridad)
                    if (time() - filemtime($file) > 86400) {
                        unlink($file);
                        $cleaned++;
                    }
                }
            }
            
            logActivity('images_cleanup', "Imágenes eliminadas: $cleaned");
            
            return ['success' => true, 'cleaned' => $cleaned];
            
        } catch (Exception $e) {
            error_log("Error cleaning images: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * NUEVO: Obtener estadísticas del blog
     */
    public function getStats() {
        return [
            'total_posts' => $this->db->count("SELECT COUNT(*) FROM posts"),
            'published_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
            'draft_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
            'scheduled_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
            'total_words' => $this->db->count("SELECT SUM(CHAR_LENGTH(content_es) + CHAR_LENGTH(content_en) + CHAR_LENGTH(content_br)) FROM posts"),
            'recent_activity' => $this->db->fetchAll("SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 10")
        ];
    }
    
    /**
     * Eliminar post
     */
    public function deletePost($id) {
        try {
            $this->db->beginTransaction();
            
            // Obtener datos del post antes de eliminarlo
            $post = $this->getPost($id);
            if (!$post) {
                throw new Exception('Post no encontrado');
            }
            
            // Eliminar relaciones
            $this->db->query("DELETE FROM post_tags WHERE post_id = ?", [$id]);
            
            // Eliminar post
            $this->db->query("DELETE FROM posts WHERE id = ?", [$id]);
            
            $this->db->commit();
            
            // Log
            logActivity('post_deleted', "Post ID: $id, Título: " . $post['title_es']);
            
            return ['success' => true, 'message' => 'Post eliminado exitosamente'];
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Error deleting post: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error eliminando post: ' . $e->getMessage()];
        }
    }
    
    /**
     * Publicar posts programados
     */
    public function publishScheduledPosts() {
        try {
            $sql = "UPDATE posts 
                    SET status = 'published' 
                    WHERE status = 'scheduled' 
                    AND published_at <= NOW()";
            
            $affected = $this->db->query($sql);
            
            if ($affected > 0) {
                logActivity('auto_publish', "Posts auto-publicados: $affected");
            }
            
            return $affected;
            
        } catch (Exception $e) {
            error_log("Error auto-publishing posts: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener mapeos de URLs para headers
     */
    public function getLanguageMappings() {
        $mappings = [
            'es_to_en' => [], 'es_to_br' => [],
            'en_to_es' => [], 'en_to_br' => [],
            'br_to_es' => [], 'br_to_en' => []
        ];
        
        // Obtener posts publicados con categorías
        $sql = "SELECT p.slug_es, p.slug_en, p.slug_br,
                       c.slug_es as cat_slug_es, c.slug_en as cat_slug_en, c.slug_br as cat_slug_br
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published'";
        
        $posts = $this->db->fetchAll($sql);
        
        foreach ($posts as $post) {
            // Construir URLs completas
            $es_url = "/blog/" . ($post['cat_slug_es'] ? $post['cat_slug_es'] . "/" : "") . $post['slug_es'];
            $en_url = "/en/blog/" . ($post['cat_slug_en'] ? $post['cat_slug_en'] . "/" : "") . $post['slug_en'];
            $br_url = "/br/blog/" . ($post['cat_slug_br'] ? $post['cat_slug_br'] . "/" : "") . $post['slug_br'];
            
            $mappings['es_to_en'][$es_url] = $en_url;
            $mappings['es_to_br'][$es_url] = $br_url;
            $mappings['en_to_es'][$en_url] = $es_url;
            $mappings['en_to_br'][$en_url] = $br_url;
            $mappings['br_to_es'][$br_url] = $es_url;
            $mappings['br_to_en'][$br_url] = $en_url;
        }
        
        return $mappings;
    }
}