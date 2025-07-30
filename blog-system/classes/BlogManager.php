<?php
/**
 * Gestor principal del blog multiidioma
 * Numeragic - Blog System
 */

class BlogManager {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Crear o actualizar un post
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
            return ['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()];
        }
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
        
        return $this->db->insert($sql, $params);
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
            updated_at = NOW()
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
     * Validar datos del post
     */
    private function validatePostData($data) {
        $required = ['title_es', 'title_en', 'title_br', 'content_es', 'content_en', 'content_br'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['valid' => false, 'message' => "Campo requerido: $field"];
            }
        }
        
        // Validar longitud de títulos
        if (strlen($data['title_es']) > 300 || strlen($data['title_en']) > 300 || strlen($data['title_br']) > 300) {
            return ['valid' => false, 'message' => 'Los títulos no pueden exceder 300 caracteres'];
        }
        
        // Validar meta descriptions
        foreach (['meta_description_es', 'meta_description_en', 'meta_description_br'] as $field) {
            if (isset($data[$field]) && strlen($data[$field]) > 160) {
                return ['valid' => false, 'message' => 'Las meta descriptions no pueden exceder 160 caracteres'];
            }
        }
        
        return ['valid' => true];
    }
    
    /**
     * Generar slugs únicos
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
     * Convertir texto a slug
     */
    private function slugify($text) {
        // Caracteres específicos del español y portugués
        $replacements = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
            'ã' => 'a', 'õ' => 'o', 'ç' => 'c', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'À' => 'a', 'È' => 'e', 'Ì' => 'i', 'Ò' => 'o', 'Ù' => 'u',
            'Â' => 'a', 'Ê' => 'e', 'Î' => 'i', 'Ô' => 'o', 'Û' => 'u',
            'Ã' => 'a', 'Õ' => 'o', 'Ç' => 'c', 'Ñ' => 'n'
        ];
        
        $text = strtr($text, $replacements);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        $text = trim($text, '-');
        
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
        $sql = "SELECT p.*, c.name_es as category_name_es, c.name_en as category_name_en, c.name_br as category_name_br,
                GROUP_CONCAT(pt.tag_id) as tag_ids
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN post_tags pt ON p.id = pt.post_id
                WHERE p.id = ?
                GROUP BY p.id";
        
        $post = $this->db->fetch($sql, [$id]);
        
        if ($post) {
            $post['tag_ids'] = $post['tag_ids'] ? explode(',', $post['tag_ids']) : [];
        }
        
        return $post;
    }
    
    /**
     * Obtener posts con paginación
     */
    public function getPosts($page = 1, $per_page = 10, $status = null, $category_id = null, $search = null) {
        $offset = ($page - 1) * $per_page;
        
        $where = [];
        $params = [];
        
        if ($status) {
            $where[] = "p.status = ?";
            $params[] = $status;
        }
        
        if ($category_id) {
            $where[] = "p.category_id = ?";
            $params[] = $category_id;
        }
        
        if ($search) {
            $where[] = "(p.title_es LIKE ? OR p.title_en LIKE ? OR p.title_br LIKE ? OR p.content_es LIKE ?)";
            $search_term = "%$search%";
            $params = array_merge($params, [$search_term, $search_term, $search_term, $search_term]);
        }
        
        $where_clause = $where ? "WHERE " . implode(" AND ", $where) : "";
        
        // Obtener posts
        $sql = "SELECT p.*, c.name_es as category_name_es, c.name_en as category_name_en, c.name_br as category_name_br
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                $where_clause
                ORDER BY p.created_at DESC
                LIMIT ? OFFSET ?";
        
        $posts = $this->db->fetchAll($sql, array_merge($params, [$per_page, $offset]));
        
        // Obtener total para paginación
        $count_sql = "SELECT COUNT(*) FROM posts p $where_clause";
        $total = $this->db->count($count_sql, $params);
        
        return [
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ceil($total / $per_page)
        ];
    }
    
    /**
     * Eliminar post
     */
    public function deletePost($id) {
        try {
            $this->db->beginTransaction();
            
            // Obtener info del post antes de eliminarlo
            $post = $this->getPost($id);
            if (!$post) {
                throw new Exception("Post no encontrado");
            }
            
            // Eliminar tags asociados
            $this->db->query("DELETE FROM post_tags WHERE post_id = ?", [$id]);
            
            // Eliminar post
            $this->db->query("DELETE FROM posts WHERE id = ?", [$id]);
            
            $this->db->commit();
            
            logActivity('post_deleted', "Post eliminado ID: $id, Título: " . $post['title_es']);
            
            return ['success' => true, 'message' => 'Post eliminado exitosamente'];
            
        } catch (Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()];
        }
    }
    
    /**
     * Publicar posts programados
     */
    public function publishScheduledPosts() {
        $sql = "UPDATE posts SET status = 'published' 
                WHERE status = 'scheduled' AND published_at <= NOW()";
        
        $stmt = $this->db->query($sql);
        $count = $stmt->rowCount();
        
        if ($count > 0) {
            logActivity('auto_publish', "Posts auto-publicados: $count");
        }
        
        return $count;
    }
    
    /**
     * Obtener posts recientes para la home
     */
    public function getRecentPostsForHome($lang = 'es', $limit = 3) {
        $sql = "SELECT id, slug_$lang as slug, title_$lang as title, excerpt_$lang as excerpt, 
                image_list, published_at, c.slug_$lang as category_slug, c.name_$lang as category_name
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published'
                ORDER BY p.published_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Generar mapeos automáticos para headers
     */
    public function generateURLMappings() {
        $mappings = [
            'es_to_en' => [],
            'es_to_br' => [],
            'en_to_es' => [],
            'en_to_br' => [],
            'br_to_es' => [],
            'br_to_en' => []
        ];
        
        $posts = $this->db->fetchAll(
            "SELECT slug_es, slug_en, slug_br, c.slug_es as cat_slug_es, c.slug_en as cat_slug_en, c.slug_br as cat_slug_br
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'"
        );
        
        foreach ($posts as $post) {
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