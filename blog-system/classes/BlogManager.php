<?php
/**
 * Gestor principal del blog multiidioma
 * Numeragic - Blog System
 * VERSIÓN CORREGIDA: Fix error de sintaxis + validación multibyte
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

             // ✅ NUEVO: Regenerar mapeos si el post está publicado
            if ($data['status'] === 'published') {
                $this->regenerateURLMappings();
            }
            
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
     * ✅ NUEVO: Regenerar mapeos automáticamente
     */
    public function regenerateURLMappings() {
        try {
            // Incluir FileGenerator si no está disponible
            

            
            if (!class_exists('FileGenerator')) {
                require_once __DIR__ . '/FileGenerator.php';
            }
            
            $file_generator = new FileGenerator();
            
            // Obtener todos los posts publicados con sus slugs
            $posts = $this->db->fetchAll(
                "SELECT slug_es, slug_en, slug_br 
                FROM posts 
                WHERE status = 'published' 
                AND slug_es IS NOT NULL 
                AND slug_en IS NOT NULL 
                AND slug_br IS NOT NULL"
            );
            
            // Generar mapeos
            $mappings = [
                'es_to_en' => [],
                'es_to_br' => [],
                'en_to_es' => [],
                'en_to_br' => [],
                'br_to_es' => [],
                'br_to_en' => []
            ];
            
            foreach ($posts as $post) {
                // Español -> otros idiomas
                $mappings['es_to_en']["/blog/{$post['slug_es']}"] = "/en/blog/{$post['slug_en']}";
                $mappings['es_to_br']["/blog/{$post['slug_es']}"] = "/br/blog/{$post['slug_br']}";
                
                // Inglés -> otros idiomas  
                $mappings['en_to_es']["/en/blog/{$post['slug_en']}"] = "/blog/{$post['slug_es']}";
                $mappings['en_to_br']["/en/blog/{$post['slug_en']}"] = "/br/blog/{$post['slug_br']}";
                
                // Portugués -> otros idiomas
                $mappings['br_to_es']["/br/blog/{$post['slug_br']}"] = "/blog/{$post['slug_es']}";
                $mappings['br_to_en']["/br/blog/{$post['slug_br']}"] = "/en/blog/{$post['slug_en']}";
            }
            
            // Actualizar archivos de mapeo
            $file_generator->updateHeaderMappings($mappings);
            
            logActivity('mappings_updated', 'Mapeos de URL actualizados automáticamente');
            
        } catch (\Throwable $e) {
            // No fallar si hay error en los mapeos, solo loguearlo
            error_log("Error regenerating URL mappings: " . $e->getMessage());
            logActivity('mappings_error', 'Error actualizando mapeos: ' . $e->getMessage());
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
     * MEJORADO: Validación más específica y amigable con soporte multibyte
     */
    private function validatePostData($data) {
        $required = ['title_es', 'title_en', 'title_br', 'content_es', 'content_en', 'content_br'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['valid' => false, 'message' => "Campo requerido: $field"];
            }
        }
        
        // MEJORA: Validar longitud de títulos con mensajes específicos + multibyte
        foreach (['title_es', 'title_en', 'title_br'] as $field) {
            if (mb_strlen($data[$field], 'UTF-8') > 300) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = mb_strlen($data[$field], 'UTF-8');
                $excess = $currentLength - 300;
                return ['valid' => false, 'message' => "El título en {$langNames[$lang]} es muy largo. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 300 caracteres."];
            }
        }

        // NUEVO: Validar longitud de títulos SEO
        foreach (['seo_title_es', 'seo_title_en', 'seo_title_br'] as $field) {
            if (isset($data[$field]) && !empty($data[$field]) && mb_strlen($data[$field], 'UTF-8') > 300) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = mb_strlen($data[$field], 'UTF-8');
                $excess = $currentLength - 300;
                return ['valid' => false, 'message' => "El título SEO en {$langNames[$lang]} es muy largo. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 300 caracteres."];
            }
        }
        
        // MEJORA: Validar meta descriptions con mensajes específicos y multibyte
        foreach (['meta_description_es', 'meta_description_en', 'meta_description_br'] as $field) {
            if (isset($data[$field]) && mb_strlen($data[$field], 'UTF-8') > 160) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = mb_strlen($data[$field], 'UTF-8');
                $excess = $currentLength - 160;
                return ['valid' => false, 'message' => "La descripción meta en {$langNames[$lang]} es muy larga. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 160 caracteres."];
            }
        }
        
        // MEJORA: Validar excerpts con multibyte
        foreach (['excerpt_es', 'excerpt_en', 'excerpt_br'] as $field) {
            if (isset($data[$field]) && mb_strlen($data[$field], 'UTF-8') > 200) {
                $lang = substr($field, -2);
                $langNames = ['es' => 'español', 'en' => 'inglés', 'br' => 'portugués'];
                $currentLength = mb_strlen($data[$field], 'UTF-8');
                $excess = $currentLength - 200;
                return ['valid' => false, 'message' => "El resumen en {$langNames[$lang]} es muy largo. Actual: {$currentLength} caracteres (excede por {$excess}). Máximo permitido: 200 caracteres."];
            }
        }

        // NUEVO: Validar tiempo de lectura
        if (isset($data['reading_time'])) {
            $reading_time = intval($data['reading_time']);
            if ($reading_time < 1 || $reading_time > 999) {
                return ['valid' => false, 'message' => 'El tiempo de lectura debe estar entre 1 y 999 minutos.'];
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

    // 4. MÉTODO HELPER: Obtener título efectivo (SEO o principal)
    public function getEffectiveTitle($post, $lang) {
        $seo_field = "seo_title_$lang";
        $title_field = "title_$lang";
        
        return !empty($post[$seo_field]) ? $post[$seo_field] : $post[$title_field];
    }
    
    /**
     * Crear nuevo post
     */
    private function createPost($data) {
        $sql = "INSERT INTO posts (
            slug_es, slug_en, slug_br,
            title_es, title_en, title_br,
            seo_title_es, seo_title_en, seo_title_br,
            meta_description_es, meta_description_en, meta_description_br,
            meta_keywords_es, meta_keywords_en, meta_keywords_br,
            content_es, content_en, content_br,
            excerpt_es, excerpt_en, excerpt_br,
            image_list, image_content,
            image_alt_es, image_alt_en, image_alt_br,
            category_id, status, published_at, author, reading_time
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['title_es'], $data['title_en'], $data['title_br'],
            $data['seo_title_es'] ?? '', $data['seo_title_en'] ?? '', $data['seo_title_br'] ?? '',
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
            intval($data['reading_time'] ?? 5)
        ];
        
        /*$stmt = $this->db->query($sql, $params);
        return $this->db->getConnection()->lastInsertId();*/
        $this->db->query($sql, $params);
       return $this->db->getConnection()->lastInsertId(); 
    }
    
    /**
     * Actualizar post existente
     */
    private function updatePost($data) {
        $sql = "UPDATE posts SET
            slug_es = ?, slug_en = ?, slug_br = ?,
            title_es = ?, title_en = ?, title_br = ?,
            seo_title_es = ?, seo_title_en = ?, seo_title_br = ?,
            meta_description_es = ?, meta_description_en = ?, meta_description_br = ?,
            meta_keywords_es = ?, meta_keywords_en = ?, meta_keywords_br = ?,
            content_es = ?, content_en = ?, content_br = ?,
            excerpt_es = ?, excerpt_en = ?, excerpt_br = ?,
            image_list = ?, image_content = ?,
            image_alt_es = ?, image_alt_en = ?, image_alt_br = ?,
            category_id = ?, status = ?, published_at = ?, author = ?, reading_time = ?
            /*updated_at = NOW()*/
            WHERE id = ?";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['title_es'], $data['title_en'], $data['title_br'],
            $data['seo_title_es'] ?? '', $data['seo_title_en'] ?? '', $data['seo_title_br'] ?? '',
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
            intval($data['reading_time'] ?? 5),
            $data['id']
        ];
        
        $this->db->query($sql, $params);
        return $data['id'];
        
    }
    
    /**
     * Generar slugs únicos si no se proporcionan
     */
    private function generateSlugs($data) {
        foreach (['es', 'en', 'br'] as $lang) {
            $slug_key = "slug_$lang";
            $title_key = "title_$lang";
            
            if (empty($data[$slug_key])) {
                if (!empty($data[$title_key])) {
                    $base_slug = $this->createSlug($data[$title_key]);
                    $data[$slug_key] = $this->makeUniqueSlug($base_slug, $lang, $data['id'] ?? null);
                }
            } else {
                // Limpiar slug proporcionado
                $data[$slug_key] = $this->createSlug($data[$slug_key]);
                
                // Verificar unicidad
                if ($this->slugExists($data[$slug_key], $lang, $data['id'] ?? null)) {
                    $data[$slug_key] = $this->makeUniqueSlug($data[$slug_key], $lang, $data['id'] ?? null);
                }
            }
        }
        
        return $data;
    }
    
    /**
     * Crear un slug base
     */
    private function createSlug($text) {
        // Convertir a minúsculas y reemplazar caracteres especiales
        $text = mb_strtolower($text, 'UTF-8');
        
        // Reemplazar caracteres acentuados
        $text = str_replace(
            ['á', 'à', 'ä', 'â', 'ã', 'å', 'ā', 'é', 'è', 'ë', 'ê', 'ē', 'í', 'ì', 'ï', 'î', 'ī', 'ó', 'ò', 'ö', 'ô', 'õ', 'ō', 'ú', 'ù', 'ü', 'û', 'ū', 'ñ', 'ç'],
            ['a', 'a', 'a', 'a', 'a', 'a', 'a', 'e', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'u', 'n', 'c'],
            $text
        );
        
        // Reemplazar espacios y caracteres no alfanuméricos con guiones
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        
        // Eliminar guiones del inicio y final
        $text = trim($text, '-');
        
        // Truncar si es muy largo
        if (mb_strlen($text, 'UTF-8') > 100) {
            $text = mb_substr($text, 0, 100, 'UTF-8');
            $text = rtrim($text, '-');
        }
        
        return $text;
    }
    
    /**
     * Hacer slug único
     */
    private function makeUniqueSlug($base_slug, $lang, $exclude_id = null) {
        $slug = $base_slug;
        $counter = 1;
        
        while ($this->slugExists($slug, $lang, $exclude_id)) {
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
        
        // Si aún no se puede generar, usar timestamp
        if ($this->slugExists($slug, $lang, $exclude_id)) {
            $slug = $base_slug . '-' . date('Y-m-d-H-i-s');
        }
        
        return $slug;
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

        /*$sql = "SELECT p.*, c.name_es as category_name, c.slug_es as category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        $where_clause
        ORDER BY p.updated_at DESC
        LIMIT ? OFFSET ?";
        
        
        $sql = "SELECT p.id, p.title_es, p.status, p.created_at, p.updated_at, p.published_at, 
               p.slug_es, p.category_id, p.author,
               c.name_es as category_name, c.slug_es as category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        $where_clause
        ORDER BY p.updated_at DESC
        LIMIT ? OFFSET ?";
        
        */

        
        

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
        $sql = "SELECT p.*, c.name_es as category_name, c.slug_es as category_slug
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                $where_clause
                ORDER BY p.updated_at DESC
                LIMIT ? OFFSET ?";
        
        $posts_params = array_merge($params, [$per_page, $offset]);
        $posts = $this->db->fetchAll($sql, $posts_params);
        
        // Query para total
        $count_sql = "SELECT COUNT(*) FROM posts p $where_clause";
        $total = $this->db->count($count_sql, $params);
        
        return [
            'posts' => $posts,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        ];
    }
    
    /**
     * Obtener posts recientes para la home
     */
    public function getRecentPostsForHome($lang = 'es', $limit = 3) {
        $sql = "SELECT 
                    p.id,
                    p.slug_$lang as slug,
                    p.title_$lang as title,
                    p.excerpt_$lang as excerpt,
                    p.image_list,
                    p.published_at,
                    c.slug_$lang as category_slug
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published'
                ORDER BY p.published_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Obtener estadísticas del blog
     */
    public function getStats() {
        return [
            'total_posts' => $this->db->count("SELECT COUNT(*) FROM posts"),
            'published_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
            'draft_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
            'scheduled_posts' => $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
            'total_categories' => $this->db->count("SELECT COUNT(*) FROM categories"),
            'total_tags' => $this->db->count("SELECT COUNT(*) FROM tags")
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
            
            $stmt = $this->db->query($sql);
            $affected = $stmt->rowCount();
            
            if ($affected > 0) {
                logActivity('auto_publish', "Posts auto-publicados: $affected");
                // ✅ NUEVO: Regenerar mapeos después de auto-publicar
                $this->regenerateURLMappings();
            }
            
            return $affected;
            
        } catch (Exception $e) {
            error_log("Error auto-publishing posts: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Generar mapeos de URL para headers
     */
    public function generateURLMappings() {
        $posts = $this->db->fetchAll(
            "SELECT slug_es, slug_en, slug_br, 
                    c.slug_es as cat_es, c.slug_en as cat_en, c.slug_br as cat_br
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'"
        );
        
        $mappings = [];
        
        foreach ($posts as $post) {
            // URLs completas con categoría
            if ($post['cat_es'] && $post['cat_en'] && $post['cat_br']) {
                $mappings["/{$post['cat_es']}/{$post['slug_es']}"] = "/{$post['cat_en']}/{$post['slug_en']}";
                $mappings["/{$post['cat_es']}/{$post['slug_es']}"] = "/{$post['cat_br']}/{$post['slug_br']}";
            }
            
            // URLs directas de blog
            $mappings["/blog/{$post['slug_es']}"] = "/en/blog/{$post['slug_en']}";
            $mappings["/blog/{$post['slug_es']}"] = "/br/blog/{$post['slug_br']}";
        }
        
        return $mappings;
    }



    /**
 * Obtener post por slug
 */
public function getPostBySlug($slug, $lang) {
    $sql = "SELECT p.*, c.name_$lang as category_name, c.slug_$lang as category_slug
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.slug_$lang = ? AND p.status = 'published'";
    
    $post = $this->db->fetch($sql, [$slug]);
    
    if ($post) {
        // Obtener tags del post
        $tags_sql = "SELECT t.id, t.name_$lang as name 
                    FROM tags t 
                    INNER JOIN post_tags pt ON t.id = pt.tag_id 
                    WHERE pt.post_id = ?";
        $post['tags'] = $this->db->fetchAll($tags_sql, [$post['id']]);
    }
    
    return $post;
}

/**
 * Obtener posts publicados con paginación
 */
public function getPublishedPosts($lang, $page = 1, $per_page = 10, $category_id = null) {
    $offset = ($page - 1) * $per_page;
    
    $where_conditions = ["p.status = 'published'"];
    $params = [];
    
    if ($category_id) {
        $where_conditions[] = "p.category_id = ?";
        $params[] = $category_id;
    }
    
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
    
    $sql = "SELECT p.id, p.title_$lang as title, p.slug_$lang as slug, 
                   p.excerpt_$lang as excerpt, p.published_at, p.reading_time,
                   p.image_list, p.image_alt_$lang as image_alt,
                   c.name_$lang as category_name, c.slug_$lang as category_slug
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            $where_clause
            ORDER BY p.published_at DESC
            LIMIT ? OFFSET ?";
    
    $params[] = $per_page;
    $params[] = $offset;
    
    return $this->db->fetchAll($sql, $params);
}

/**
 * Obtener total de posts publicados
 */
public function getTotalPublishedPosts($category_id = null) {
    $where_conditions = ["status = 'published'"];
    $params = [];
    
    if ($category_id) {
        $where_conditions[] = "category_id = ?";
        $params[] = $category_id;
    }
    
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
    
    return $this->db->count("SELECT COUNT(*) FROM posts $where_clause", $params);
}

/**
 * Obtener todos los posts publicados de un tag (por slug del idioma)
 */
public function getPublishedPostsByTag($lang, $tag_slug) {
    $sql = "SELECT p.id, p.title_$lang as title, p.slug_$lang as slug,
                   p.excerpt_$lang as excerpt, p.published_at, p.reading_time,
                   p.image_list, p.image_alt_$lang as image_alt,
                   c.name_$lang as category_name, c.slug_$lang as category_slug
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            INNER JOIN post_tags pt ON p.id = pt.post_id
            INNER JOIN tags t ON pt.tag_id = t.id
            WHERE p.status = 'published' AND t.slug_$lang = ?
            ORDER BY p.published_at DESC";

    return $this->db->fetchAll($sql, [$tag_slug]);
}

/**
 * Obtener posts relacionados
 */
public function getRelatedPosts($post_id, $lang, $category_id = null, $limit = 3) {
    $where_conditions = ["p.status = 'published'", "p.id != ?"];
    $params = [$post_id];
    
    if ($category_id) {
        $where_conditions[] = "p.category_id = ?";
        $params[] = $category_id;
    }
    
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
    
    $sql = "SELECT p.id, p.title_$lang as title, p.slug_$lang as slug, 
                   p.excerpt_$lang as excerpt, p.image_list, p.image_alt_$lang as image_alt,
                   c.slug_$lang as category_slug
            FROM posts p
            LEFT JOIN categories c ON p.category_id = c.id
            $where_clause
            ORDER BY p.published_at DESC
            LIMIT ?";
    
    $params[] = $limit;
    
    return $this->db->fetchAll($sql, $params);
}


}

?>