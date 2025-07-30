<?php
/**
 * Gestor de categorías y tags multiidioma
 * Numeragic - Blog System
 */

class CategoryTagManager {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * GESTIÓN DE CATEGORÍAS
     */
    
    /**
     * Crear o actualizar categoría
     */
    public function saveCategory($data) {
        try {
            // Validar datos
            $validation = $this->validateCategoryData($data);
            if (!$validation['valid']) {
                throw new Exception($validation['message']);
            }
            
            // Generar slugs únicos
            $data = $this->generateCategorySlugs($data);
            
            if (isset($data['id']) && $data['id']) {
                // Actualizar categoría existente
                $category_id = $this->updateCategory($data);
            } else {
                // Crear nueva categoría
                $category_id = $this->createCategory($data);
            }
            
            $action = isset($data['id']) ? 'category_updated' : 'category_created';
            logActivity($action, "Categoría ID: $category_id, Nombre ES: " . $data['name_es']);
            
            return ['success' => true, 'category_id' => $category_id, 'message' => 'Categoría guardada exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al guardar categoría: ' . $e->getMessage()];
        }
    }
    
    /**
     * Crear nueva categoría
     */
    private function createCategory($data) {
        $sql = "INSERT INTO categories (
            slug_es, slug_en, slug_br,
            name_es, name_en, name_br,
            description_es, description_en, description_br
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['name_es'], $data['name_en'], $data['name_br'],
            $data['description_es'] ?? '', $data['description_en'] ?? '', $data['description_br'] ?? ''
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Actualizar categoría existente
     */
    private function updateCategory($data) {
        $sql = "UPDATE categories SET
            slug_es = ?, slug_en = ?, slug_br = ?,
            name_es = ?, name_en = ?, name_br = ?,
            description_es = ?, description_en = ?, description_br = ?
            WHERE id = ?";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['name_es'], $data['name_en'], $data['name_br'],
            $data['description_es'] ?? '', $data['description_en'] ?? '', $data['description_br'] ?? '',
            $data['id']
        ];
        
        $this->db->query($sql, $params);
        return $data['id'];
    }
    
    /**
     * Validar datos de categoría
     */
    private function validateCategoryData($data) {
        $required = ['name_es', 'name_en', 'name_br'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['valid' => false, 'message' => "Campo requerido: $field"];
            }
        }
        
        // Validar longitud
        foreach (['name_es', 'name_en', 'name_br'] as $field) {
            if (strlen($data[$field]) > 200) {
                return ['valid' => false, 'message' => 'Los nombres no pueden exceder 200 caracteres'];
            }
        }
        
        return ['valid' => true];
    }
    
    /**
     * Generar slugs únicos para categorías
     */
    private function generateCategorySlugs($data) {
        if (empty($data['slug_es'])) {
            $data['slug_es'] = $this->createUniqueCategorySlug($data['name_es'], 'es', $data['id'] ?? null);
        }
        if (empty($data['slug_en'])) {
            $data['slug_en'] = $this->createUniqueCategorySlug($data['name_en'], 'en', $data['id'] ?? null);
        }
        if (empty($data['slug_br'])) {
            $data['slug_br'] = $this->createUniqueCategorySlug($data['name_br'], 'br', $data['id'] ?? null);
        }
        
        return $data;
    }
    
    /**
     * Crear slug único para categoría
     */
    private function createUniqueCategorySlug($name, $lang, $exclude_id = null) {
        $base_slug = $this->slugify($name);
        $slug = $base_slug;
        $counter = 1;
        
        while ($this->categorySlugExists($slug, $lang, $exclude_id)) {
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Verificar si el slug de categoría existe
     */
    private function categorySlugExists($slug, $lang, $exclude_id = null) {
        $sql = "SELECT id FROM categories WHERE slug_$lang = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        return $this->db->fetch($sql, $params) !== false;
    }
    
    /**
     * Obtener todas las categorías
     */
    public function getCategories() {
        return $this->db->fetchAll("SELECT * FROM categories ORDER BY name_es ASC");
    }
    
    /**
     * Obtener categoría por ID
     */
    public function getCategory($id) {
        return $this->db->fetch("SELECT * FROM categories WHERE id = ?", [$id]);
    }
    
    /**
     * Eliminar categoría
     */
    public function deleteCategory($id) {
        try {
            // Verificar si hay posts usando esta categoría
            $posts_count = $this->db->count("SELECT COUNT(*) FROM posts WHERE category_id = ?", [$id]);
            
            if ($posts_count > 0) {
                return ['success' => false, 'message' => "No se puede eliminar la categoría porque tiene $posts_count posts asociados"];
            }
            
            $category = $this->getCategory($id);
            if (!$category) {
                return ['success' => false, 'message' => 'Categoría no encontrada'];
            }
            
            $this->db->query("DELETE FROM categories WHERE id = ?", [$id]);
            
            logActivity('category_deleted', "Categoría eliminada ID: $id, Nombre: " . $category['name_es']);
            
            return ['success' => true, 'message' => 'Categoría eliminada exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al eliminar categoría: ' . $e->getMessage()];
        }
    }
    
    /**
     * GESTIÓN DE TAGS
     */
    
    /**
     * Crear o actualizar tag
     */
    public function saveTag($data) {
        try {
            // Validar datos
            $validation = $this->validateTagData($data);
            if (!$validation['valid']) {
                throw new Exception($validation['message']);
            }
            
            // Generar slugs únicos
            $data = $this->generateTagSlugs($data);
            
            if (isset($data['id']) && $data['id']) {
                // Actualizar tag existente
                $tag_id = $this->updateTag($data);
            } else {
                // Crear nuevo tag
                $tag_id = $this->createTag($data);
            }
            
            $action = isset($data['id']) ? 'tag_updated' : 'tag_created';
            logActivity($action, "Tag ID: $tag_id, Nombre ES: " . $data['name_es']);
            
            return ['success' => true, 'tag_id' => $tag_id, 'message' => 'Tag guardado exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al guardar tag: ' . $e->getMessage()];
        }
    }
    
    /**
     * Crear nuevo tag
     */
    private function createTag($data) {
        $sql = "INSERT INTO tags (
            slug_es, slug_en, slug_br,
            name_es, name_en, name_br
        ) VALUES (?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['name_es'], $data['name_en'], $data['name_br']
        ];
        
        return $this->db->insert($sql, $params);
    }
    
    /**
     * Actualizar tag existente
     */
    private function updateTag($data) {
        $sql = "UPDATE tags SET
            slug_es = ?, slug_en = ?, slug_br = ?,
            name_es = ?, name_en = ?, name_br = ?
            WHERE id = ?";
        
        $params = [
            $data['slug_es'], $data['slug_en'], $data['slug_br'],
            $data['name_es'], $data['name_en'], $data['name_br'],
            $data['id']
        ];
        
        $this->db->query($sql, $params);
        return $data['id'];
    }
    
    /**
     * Validar datos de tag
     */
    private function validateTagData($data) {
        $required = ['name_es', 'name_en', 'name_br'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['valid' => false, 'message' => "Campo requerido: $field"];
            }
        }
        
        // Validar longitud
        foreach (['name_es', 'name_en', 'name_br'] as $field) {
            if (strlen($data[$field]) > 200) {
                return ['valid' => false, 'message' => 'Los nombres no pueden exceder 200 caracteres'];
            }
        }
        
        return ['valid' => true];
    }
    
    /**
     * Generar slugs únicos para tags
     */
    private function generateTagSlugs($data) {
        if (empty($data['slug_es'])) {
            $data['slug_es'] = $this->createUniqueTagSlug($data['name_es'], 'es', $data['id'] ?? null);
        }
        if (empty($data['slug_en'])) {
            $data['slug_en'] = $this->createUniqueTagSlug($data['name_en'], 'en', $data['id'] ?? null);
        }
        if (empty($data['slug_br'])) {
            $data['slug_br'] = $this->createUniqueTagSlug($data['name_br'], 'br', $data['id'] ?? null);
        }
        
        return $data;
    }
    
    /**
     * Crear slug único para tag
     */
    private function createUniqueTagSlug($name, $lang, $exclude_id = null) {
        $base_slug = $this->slugify($name);
        $slug = $base_slug;
        $counter = 1;
        
        while ($this->tagSlugExists($slug, $lang, $exclude_id)) {
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Verificar si el slug de tag existe
     */
    private function tagSlugExists($slug, $lang, $exclude_id = null) {
        $sql = "SELECT id FROM tags WHERE slug_$lang = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        return $this->db->fetch($sql, $params) !== false;
    }
    
    /**
     * Obtener todos los tags
     */
    public function getTags() {
        return $this->db->fetchAll("SELECT * FROM tags ORDER BY name_es ASC");
    }
    
    /**
     * Obtener tag por ID
     */
    public function getTag($id) {
        return $this->db->fetch("SELECT * FROM tags WHERE id = ?", [$id]);
    }
    
    /**
     * Eliminar tag
     */
    public function deleteTag($id) {
        try {
            $tag = $this->getTag($id);
            if (!$tag) {
                return ['success' => false, 'message' => 'Tag no encontrado'];
            }
            
            // Eliminar relaciones con posts
            $this->db->query("DELETE FROM post_tags WHERE tag_id = ?", [$id]);
            
            // Eliminar tag
            $this->db->query("DELETE FROM tags WHERE id = ?", [$id]);
            
            logActivity('tag_deleted', "Tag eliminado ID: $id, Nombre: " . $tag['name_es']);
            
            return ['success' => true, 'message' => 'Tag eliminado exitosamente'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al eliminar tag: ' . $e->getMessage()];
        }
    }
    
    /**
     * Función común para slugify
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
     * Obtener tags de un post específico
     */
    public function getPostTags($post_id) {
        $sql = "SELECT t.* FROM tags t
                INNER JOIN post_tags pt ON t.id = pt.tag_id
                WHERE pt.post_id = ?
                ORDER BY t.name_es ASC";
        
        return $this->db->fetchAll($sql, [$post_id]);
    }
    
    /**
     * Buscar tags por nombre (para autocompletado)
     */
    public function searchTags($query, $lang = 'es') {
        $sql = "SELECT id, name_$lang as name, slug_$lang as slug 
                FROM tags 
                WHERE name_$lang LIKE ?
                ORDER BY name_$lang ASC
                LIMIT 10";
        
        return $this->db->fetchAll($sql, ["%$query%"]);
    }
    
    /**
     * Obtener categorías con conteo de posts
     */
    public function getCategoriesWithCount() {
        $sql = "SELECT c.*, COUNT(p.id) as post_count
                FROM categories c
                LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published'
                GROUP BY c.id
                ORDER BY c.name_es ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Obtener tags con conteo de posts
     */
    public function getTagsWithCount() {
        $sql = "SELECT t.*, COUNT(pt.post_id) as post_count
                FROM tags t
                LEFT JOIN post_tags pt ON t.id = pt.tag_id
                LEFT JOIN posts p ON pt.post_id = p.id AND p.status = 'published'
                GROUP BY t.id
                ORDER BY t.name_es ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Crear tag rápidamente si no existe
     */
    public function createTagIfNotExists($name_es, $name_en, $name_br) {
        // Buscar si ya existe
        $existing = $this->db->fetch(
            "SELECT id FROM tags WHERE name_es = ? OR name_en = ? OR name_br = ?",
            [$name_es, $name_en, $name_br]
        );
        
        if ($existing) {
            return $existing['id'];
        }
        
        // Crear nuevo tag
        $data = [
            'name_es' => $name_es,
            'name_en' => $name_en,
            'name_br' => $name_br
        ];
        
        $result = $this->saveTag($data);
        
        if ($result['success']) {
            return $result['tag_id'];
        }
        
        return false;
    }
}