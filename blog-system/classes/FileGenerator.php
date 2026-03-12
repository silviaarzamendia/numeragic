<?php
/**
 * Generador de archivos estáticos del blog
 * Numeragic - Blog System
 */

class FileGenerator {
    private $db;
    private $blog_manager;
    private $root_path;
    
    public function __construct() {
        $this->db = getDB();
        $this->blog_manager = new BlogManager();
        $this->root_path = $_SERVER['DOCUMENT_ROOT'];
    }
    
    /**
     * Generar todos los archivos de un post
     */
    public function generatePostFiles($post_id) {
        $post = $this->blog_manager->getPost($post_id);
        
        if (!$post || $post['status'] !== 'published') {
            return ['success' => false, 'message' => 'Post no encontrado o no publicado'];
        }
        
        try {
            // Generar archivos en los 3 idiomas
            $this->generateSinglePostFile($post, 'es');
            $this->generateSinglePostFile($post, 'en');
            $this->generateSinglePostFile($post, 'br');
            
            // Regenerar listados de blog
            $this->generateBlogIndex('es');
            $this->generateBlogIndex('en');
            $this->generateBlogIndex('br');
            
            // Actualizar homes con posts recientes
            $this->updateHomesWithRecentPosts();
            
            // Actualizar mapeos en headers
            // $this->updateHeaderMappings(); // DESHABILITADO - el header usa BD dinámicamente
            
            // Generar redirects
            $this->generateRedirects($post);
            
            logActivity('files_generated', "Archivos generados para post ID: $post_id");
            
            return ['success' => true, 'message' => 'Archivos generados exitosamente'];
            
        } catch (Exception $e) {
            error_log("Error generating files: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al generar archivos: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar archivo individual del post
     */
    private function generateSinglePostFile($post, $lang) {
        $category = null;
        if ($post['category_id']) {
            $category = $this->db->fetch("SELECT * FROM categories WHERE id = ?", [$post['category_id']]);
        }
        
        // Determinar la ruta del archivo
        $base_path = $lang === 'es' ? '/blog/' : "/$lang/blog/";
        
        if ($category) {
            $category_slug = $category["slug_$lang"];
            $file_path = $this->root_path . $base_path . $category_slug . '/' . $post["slug_$lang"] . '.php';
            $dir_path = $this->root_path . $base_path . $category_slug;
        } else {
            $file_path = $this->root_path . $base_path . $post["slug_$lang"] . '.php';
            $dir_path = $this->root_path . $base_path;
        }
        
        // Crear directorio si no existe
        if (!is_dir($dir_path)) {
            mkdir($dir_path, 0755, true);
        }
        
        // Generar contenido del archivo
        $content = $this->generatePostContent($post, $lang, $category);
        
        // Escribir archivo
        file_put_contents($file_path, $content);
        
        return $file_path;
    }
    
    /**
     * Generar contenido del archivo del post
     */
    private function generatePostContent($post, $lang, $category = null) {
        $seo_title_field = "seo_title_$lang";
        $title_field = "title_$lang";
        $effective_title = !empty($post[$seo_title_field]) ? $post[$seo_title_field] : $post[$title_field];

        $title = $post["title_$lang"];
        $meta_description = $post["meta_description_$lang"] ?: substr(strip_tags($post["excerpt_$lang"]), 0, 160);
        $meta_keywords = $post["meta_keywords_$lang"];
        $content = $post["content_$lang"];
        $excerpt = $post["excerpt_$lang"];
        $image_content = $post['image_content'];
        $image_alt = $post["image_alt_$lang"];
        $published_date = date('d/m/Y', strtotime($post['published_at']));
        
        // Obtener tiempo de lectura
        $reading_time = $post['reading_time'] ?? 5;
        $reading_time_text = $this->getReadingTimeText($reading_time, $lang);
        
        // Obtener tags del post
        $tags = $this->db->fetchAll(
            "SELECT t.name_$lang as name FROM tags t
             INNER JOIN post_tags pt ON t.id = pt.tag_id
             WHERE pt.post_id = ?",
            [$post['id']]
        );
        
        $tags_list = array_column($tags, 'name');
        $tags_string = implode(', ', $tags_list);
        
        // Determinar página actual para header
        $current_page = $lang === 'es' ? 'blog' : 'blog';
        
        // URLs canónicas y hreflang
        $canonical_urls = $this->generateCanonicalURLs($post, $category);
        
        // Generar breadcrumbs
        $breadcrumbs = $this->generateBreadcrumbs($post, $lang, $category);

        // Calcular número de palabras para schema
        $word_count = $this->estimateWordCount($content);
        
        return "<?php
\$page_title = \"$effective_title | Numeragic - Blog de Numerología\";
\$page_description = \"$meta_description\";
\$page_keywords = \"$meta_keywords\";
\$current_page = \"$current_page\";

// URLs canónicas para hreflang
\$canonical_es = \"{$canonical_urls['es']}\";
\$canonical_en = \"{$canonical_urls['en']}\";
\$canonical_br = \"{$canonical_urls['br']}\";

include '" . ($lang === 'es' ? '' : '../') . "includes/header.php';
?>

<!-- Datos estructurados JSON-LD mejorados -->
<script type=\"application/ld+json\">
{
    \"@context\": \"https://schema.org\",
    \"@type\": \"BlogPosting\",
    \"headline\": \"$effective_title\",
    \"description\": \"$meta_description\",
    \"author\": {
        \"@type\": \"Organization\",
        \"name\": \"{$post['author']}\"
    },
    \"publisher\": {
        \"@type\": \"Organization\",
        \"name\": \"Numeragic\",
        \"logo\": {
            \"@type\": \"ImageObject\",
            \"url\": \"" . SITE_URL . "/images/logo.png\"
        }
    },
    \"datePublished\": \"" . date('Y-m-d', strtotime($post['published_at'])) . "\",
    \"dateModified\": \"" . date('Y-m-d', strtotime($post['updated_at'])) . "\",
    \"mainEntityOfPage\": {
        \"@type\": \"WebPage\",
        \"@id\": \"{$canonical_urls[$lang]}\"
    },
    \"wordCount\": \"$word_count\",
    \"timeRequired\": \"PT{$reading_time}M\"
    " . ($image_content ? ",
    \"image\": {
        \"@type\": \"ImageObject\",
        \"url\": \"" . SITE_URL . "/images/blog/$image_content\",
        \"width\": 1200,
        \"height\": 630
    }" : "") . "
}
</script>


<div class=\"blog-post-container\">
    <article class=\"blog-post\">
        <!-- Breadcrumbs -->
        <nav class=\"breadcrumbs\">
            $breadcrumbs
        </nav>
        
        <!-- Post Header -->
        <header class=\"post-header\">
            <h1 class=\"post-title\">$title</h1>
            
            <div class=\"post-meta\">
                <time datetime=\"" . date('Y-m-d', strtotime($post['published_at'])) . "\">📅 $published_date</time>
                <span class=\"reading-time\">⏱️ $reading_time_text</span>
                " . ($category ? "<span class=\"category\">🏷️ <a href=\"" . $this->getCategoryURL($category, $lang) . "\">" . $category["name_$lang"] . "</a></span>" : "") . "
                " . ($tags_string ? "<span class=\"tags\">🔖 $tags_string</span>" : "") . "
            </div>
            
            " . ($excerpt ? "<div class=\"post-excerpt\">$excerpt</div>" : "") . "
        </header>
        
        <!-- Featured Image -->
        " . ($image_content ? "<div class=\"post-image\"><img src=\"/images/blog/$image_content\" alt=\"$image_alt\" /></div>" : "") . "
        
        <!-- Post Content -->
        <div class=\"post-content\">
            $content
        </div>
        
        <!-- Post Footer -->
        <footer class=\"post-footer\">
            " . ($tags_string ? "<div class=\"post-tags\"><strong>" . $this->getTagsLabel($lang) . ":</strong> $tags_string</div>" : "") . "
            
            <div class=\"post-share\">
                <strong>" . $this->getShareLabel($lang) . ":</strong>
                <a href=\"https://twitter.com/intent/tweet?url=" . urlencode($canonical_urls[$lang]) . "&text=" . urlencode($effective_title) . "\" target=\"_blank\" rel=\"noopener\">🐦 Twitter</a>
                <a href=\"https://www.facebook.com/sharer/sharer.php?u=" . urlencode($canonical_urls[$lang]) . "\" target=\"_blank\" rel=\"noopener\">📘 Facebook</a>
                <a href=\"https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($canonical_urls[$lang]) . "\" target=\"_blank\" rel=\"noopener\">💼 LinkedIn</a>
                <a href=\"https://wa.me/?text=" . urlencode($effective_title . ' ' . $canonical_urls[$lang]) . "\" target=\"_blank\" rel=\"noopener\">💬 WhatsApp</a>
            </div>
        </footer>
    </article>
    
    <!-- Related Posts -->
    <section class=\"related-posts\">
        <h3>" . $this->getRelatedPostsLabel($lang) . "</h3>
        <div class=\"related-posts-grid\">
            " . $this->generateRelatedPosts($post, $lang) . "
        </div>
    </section>
</div>



<?php include '" . ($lang === 'es' ? '' : '../') . "includes/footer.php'; ?>";
    }
    
    /**
     * NUEVO: Método para generar texto de tiempo de lectura
     */
    private function getReadingTimeText($minutes, $lang) {
        $translations = [
            'es' => 'min de lectura',
            'en' => 'min read',
            'br' => 'min de leitura'
        ];
        
        return "$minutes " . ($translations[$lang] ?? $translations['es']);
    }

    /**
     * NUEVO: Método para estimar número de palabras
     */
    private function estimateWordCount($content) {
        // Remover HTML tags
        $text = strip_tags($content);
        // Contar palabras
        $wordCount = str_word_count($text);
        return $wordCount;
    }
    /**
     * Generar URLs canónicas para hreflang
     */
    private function generateCanonicalURLs($post, $category) {
        $urls = [];
        
        foreach (['es', 'en', 'br'] as $lang) {
            $base = $lang === 'es' ? SITE_URL . '/blog/' : SITE_URL . "/$lang/blog/";
            
            if ($category) {
                $category_slug = $category["slug_$lang"];
                $urls[$lang] = $base . $category_slug . '/' . $post["slug_$lang"];
            } else {
                $urls[$lang] = $base . $post["slug_$lang"];
            }
        }
        
        return $urls;
    }
    
    /**
     * Generar breadcrumbs
     */
    private function generateBreadcrumbs($post, $lang, $category) {
        $home_label = $this->getHomeLabel($lang);
        $blog_label = $this->getBlogLabel($lang);
        $home_url = $lang === 'es' ? '/' : "/$lang/";
        $blog_url = $lang === 'es' ? '/blog/' : "/$lang/blog/";
        
        $breadcrumbs = "<a href=\"$home_url\">$home_label</a> &raquo; <a href=\"$blog_url\">$blog_label</a>";
        
        if ($category) {
            $category_url = $this->getCategoryURL($category, $lang);
            $breadcrumbs .= " &raquo; <a href=\"$category_url\">" . $category["name_$lang"] . "</a>";
        }
        
        $breadcrumbs .= " &raquo; <span>" . $post["title_$lang"] . "</span>";
        
        return $breadcrumbs;
    }
    
    /**
     * Obtener URL de categoría
     */
    private function getCategoryURL($category, $lang) {
        $base = $lang === 'es' ? '/blog/' : "/$lang/blog/";
        return $base . $category["slug_$lang"] . '/';
    }
    
    /**
     * Generar posts relacionados
     */
    private function generateRelatedPosts($post, $lang, $limit = 3) {
        $sql = "SELECT id, slug_$lang as slug, title_$lang as title, excerpt_$lang as excerpt, 
                image_list, c.slug_$lang as category_slug
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published' AND p.id != ?
                " . ($post['category_id'] ? "AND p.category_id = ?" : "") . "
                ORDER BY p.published_at DESC
                LIMIT ?";
        
        $params = [$post['id']];
        if ($post['category_id']) {
            $params[] = $post['category_id'];
        }
        $params[] = $limit;
        
        $related = $this->db->fetchAll($sql, $params);
        
        $html = '';
        foreach ($related as $related_post) {
            $url = $lang === 'es' ? '/blog/' : "/$lang/blog/";
            if ($related_post['category_slug']) {
                $url .= $related_post['category_slug'] . '/';
            }
            $url .= $related_post['slug'];
            
            $html .= "<article class=\"related-post\">
                <a href=\"$url\">
                    " . ($related_post['image_list'] ? "<img src=\"/images/blog/{$related_post['image_list']}\" alt=\"{$related_post['title']}\" />" : "") . "
                    <h4>{$related_post['title']}</h4>
                    " . ($related_post['excerpt'] ? "<p>{$related_post['excerpt']}</p>" : "") . "
                </a>
            </article>";
        }
        
        return $html;
    }
    
    /**
     * Generar índice del blog
     */
    public function generateBlogIndex($lang) {
        $posts_per_page = 10;
        $total_posts = $this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'");
        $total_pages = ceil($total_posts / $posts_per_page);
        
        for ($page = 1; $page <= $total_pages; $page++) {
            $this->generateBlogIndexPage($lang, $page, $posts_per_page);
        }
        
        // Generar página principal del blog (sin número de página)
        $this->generateBlogIndexPage($lang, 1, $posts_per_page, true);
    }
    
    /**
     * Generar página individual del índice del blog
     */
    private function generateBlogIndexPage($lang, $page, $posts_per_page, $is_main = false) {
        $offset = ($page - 1) * $posts_per_page;
        
        // Obtener posts
        $posts = $this->db->fetchAll(
            "SELECT p.*, c.slug_$lang as category_slug, c.name_$lang as category_name
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'
             ORDER BY p.published_at DESC
             LIMIT ? OFFSET ?",
            [$posts_per_page, $offset]
        );
        
        // Generar contenido
        $content = $this->generateBlogIndexContent($posts, $lang, $page, $posts_per_page);
        
        // Determinar archivo de destino
        if ($is_main) {
            $file_path = $lang === 'es' ? $this->root_path . '/blog/index.php' : $this->root_path . "/$lang/blog/index.php";
        } else {
            $file_path = $lang === 'es' ? $this->root_path . "/blog/page/$page.php" : $this->root_path . "/$lang/blog/page/$page.php";
            
            // Crear directorio si no existe
            $dir_path = dirname($file_path);
            if (!is_dir($dir_path)) {
                mkdir($dir_path, 0755, true);
            }
        }
        
        file_put_contents($file_path, $content);
    }
    
    /**
     * Generar contenido del índice del blog
     */
    private function generateBlogIndexContent($posts, $lang, $page, $posts_per_page) {
        $title = $this->getBlogPageTitle($lang, $page);
        $description = $this->getBlogPageDescription($lang);
        
        $posts_html = '';
        foreach ($posts as $post) {
            $url = $lang === 'es' ? '/blog/' : "/$lang/blog/";
            if ($post['category_slug']) {
                $url .= $post['category_slug'] . '/';
            }
            $url .= $post["slug_$lang"];
            
            $date = date('d/m/Y', strtotime($post['published_at']));
            $reading_time = $post['reading_time'] ?? 5;
            $reading_time_text = $this->getReadingTimeText($reading_time, $lang);
            
            $posts_html .= "<article class=\"blog-post-preview\">
            " . ($post['image_list'] ? "<a href=\"$url\" class=\"post-image\"><img src=\"/images/blog/{$post['image_list']}\" alt=\"{$post["image_alt_$lang"]}\" loading=\"lazy\" /></a>" : "") . "
                <div class=\"post-content\">
                    <h2><a href=\"$url\">{$post["title_$lang"]}</a></h2>
                    <div class=\"post-meta\">
                        <time>📅 $date</time>
                        <span class=\"reading-time\">⏱️ $reading_time_text</span>
                        " . ($post['category_name'] ? "<span class=\"category\">🏷️ {$post['category_name']}</span>" : "") . "
                    </div>
                    " . ($post["excerpt_$lang"] ? "<p class=\"excerpt\">{$post["excerpt_$lang"]}</p>" : "") . "
                    <a href=\"$url\" class=\"read-more\">" . $this->getReadMoreLabel($lang) . " →</a>
                </div>
            </article>";
        }
        
        // Generar paginación
        $pagination = $this->generatePagination($page, ceil($this->db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'") / $posts_per_page), $lang);
    
        
        return "<?php
\$page_title = \"$title\";
\$page_description = \"$description\";
\$current_page = \"blog\";

include '" . ($lang === 'es' ? '' : '../') . "includes/header.php';
?>

<div class=\"blog-index\">
    <header class=\"blog-header\">
        <h1>" . $this->getBlogIndexTitle($lang) . "</h1>
        <p>" . $this->getBlogIndexDescription($lang) . "</p>
    </header>
    
    <main class=\"posts-grid\">
        $posts_html
    </main>
    
    " . ($pagination ? "<nav class=\"pagination\">$pagination</nav>" : "") . "
</div>

<?php include '" . ($lang === 'es' ? '' : '../') . "includes/footer.php'; ?>";
}
    
/**
 * NUEVO: Métodos helper para traducciones
 */
private function getBlogIndexTitle($lang) {
    $titles = [
        'es' => 'Blog de Numerología - Numeragic',
        'en' => 'Numerology Blog - Numeragic',
        'br' => 'Blog de Numerologia - Numeragic'
    ];
    return $titles[$lang] ?? $titles['es'];
}

private function getBlogIndexDescription($lang) {
    $descriptions = [
        'es' => 'Descubre los secretos de los números y su influencia en tu vida',
        'en' => 'Discover the secrets of numbers and their influence on your life',
        'br' => 'Descubra os segredos dos números e sua influência em sua vida'
    ];
    return $descriptions[$lang] ?? $descriptions['es'];
}
    /**
     * Actualizar homes con posts recientes
     */
    private function updateHomesWithRecentPosts() {
        foreach (['es', 'en', 'br'] as $lang) {
            $recent_posts = $this->blog_manager->getRecentPostsForHome($lang, 3);
            $this->updateHomeFile($lang, $recent_posts);
        }
    }
    
    /**
     * Actualizar archivo de home con posts recientes
     */
    private function updateHomeFile($lang, $recent_posts) {
        $home_file = $lang === 'es' ? $this->root_path . '/index.php' : $this->root_path . "/$lang/index.php";
        
        if (!file_exists($home_file)) {
            return;
        }
        
        $content = file_get_contents($home_file);
        
        // Generar HTML de posts recientes
        $posts_html = $this->generateRecentPostsHTML($recent_posts, $lang);
        
        // Reemplazar sección de blog en la home
        $pattern = '/<!-- BLOG_SECTION_START -->.*?<!-- BLOG_SECTION_END -->/s';
        $replacement = "<!-- BLOG_SECTION_START -->\n$posts_html\n<!-- BLOG_SECTION_END -->";
        
        $new_content = preg_replace($pattern, $replacement, $content);
        
        // Si no existe la sección, agregarla antes del footer
        if ($new_content === $content) {
            $footer_pattern = '/<?php include.*?footer\.php.*?>/';
            $new_content = preg_replace($footer_pattern, $replacement . "\n\n$0", $content);
        }
        
        file_put_contents($home_file, $new_content);
    }
    
    /**
     * Generar HTML de posts recientes para la home
     */
    private function generateRecentPostsHTML($posts, $lang) {
        if (empty($posts)) {
            return '';
        }
        
        $section_title = $this->getRecentPostsLabel($lang);
        $blog_url = $lang === 'es' ? '/blog/' : "/$lang/blog/";
        $view_all_label = $this->getViewAllLabel($lang);
        
        $posts_html = '';
        foreach ($posts as $post) {
            $url = $blog_url;
            if ($post['category_slug']) {
                $url .= $post['category_slug'] . '/';
            }
            $url .= $post['slug'];
            
            $posts_html .= "<article class=\"recent-post\">
                " . ($post['image_list'] ? "<a href=\"$url\"><img src=\"/images/blog/{$post['image_list']}\" alt=\"{$post['title']}\" /></a>" : "") . "
                <div class=\"post-info\">
                    <h3><a href=\"$url\">{$post['title']}</a></h3>
                    " . ($post['excerpt'] ? "<p>{$post['excerpt']}</p>" : "") . "
                    <a href=\"$url\" class=\"read-more\">" . $this->getReadMoreLabel($lang) . "</a>
                </div>
            </article>";
        }
        
        return "<section class=\"recent-blog-posts\">
            <h2>$section_title</h2>
            <div class=\"recent-posts-grid\">
                $posts_html
            </div>
            <div class=\"view-all-posts\">
                <a href=\"$blog_url\" class=\"btn-primary\">$view_all_label</a>
            </div>
        </section>";
    }
    
    /**
     * Actualizar mapeos en header.php
     * CORREGIDO: Ruta absoluta para funcionar desde el admin
     */
    public function updateHeaderMappings($mappings) {
        try {
            // CAMBIO: Usar ruta absoluta desde document root
            $header_path = $this->root_path . '/includes/header.php';
            
            if (!file_exists($header_path)) {
                throw new Exception("Archivo header.php no encontrado en: $header_path");
            }
            
            $content = file_get_contents($header_path);
            if ($content === false) {
                throw new Exception("No se pudo leer el archivo header.php");
            }
            
            // Crear backup
            $backup_path = $header_path . '.backup.' . date('Y-m-d-H-i-s');
            file_put_contents($backup_path, $content);
            
            // Actualizar función getCurrentPageEnglishUrl
            $content = $this->updateEnglishMappings($content, $mappings);
            
            // Actualizar función getCurrentPageSpanishUrl  
            $content = $this->updateSpanishMappings($content, $mappings);
            
            // Actualizar función getCurrentPageBrazilianUrl
            $content = $this->updateBrazilianMappings($content, $mappings);
            
            // Escribir archivo actualizado
            $result = file_put_contents($header_path, $content);
            if ($result === false) {
                throw new Exception("No se pudo escribir el archivo header.php");
            }
            
            logActivity('header_updated', "Header.php actualizado con nuevos mapeos. Backup: $backup_path");
            return true;
            
        } catch (Exception $e) {
            error_log("Error updating header mappings: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Actualizar mapeos español -> inglés
     */
    private function updateEnglishMappings($content, $mappings) {
        $new_mappings = '';
        if (!empty($mappings['es_to_en'])) {
            foreach ($mappings['es_to_en'] as $es_url => $en_url) {
                $new_mappings .= "        '$es_url' => '$en_url',\n";
            }
        }
        
        // Buscar la sección de blog posts en getCurrentPageEnglishUrl
        $pattern = '/(\/\/ Blog posts específicos.*?)(        \/\/.*?\n)(.*?)(\];)/s';
        
        if (preg_match($pattern, $content)) {
            $replacement = "$1        // Blog posts específicos (auto-generado)\n$new_mappings$4";
            $content = preg_replace($pattern, $replacement, $content);
        } else {
            // Si no encuentra el patrón, buscar el cierre del array y añadir antes
            $pattern = '/(\$pageMapping = \[.*?)(    \];)/s';
            if (preg_match($pattern, $content)) {
                $replacement = "$1        // Blog posts específicos (auto-generado)\n$new_mappings$2";
                $content = preg_replace($pattern, $replacement, $content);
            }
        }
        
        return $content;
    }

    /**
     * Actualizar mapeos inglés -> español
     */
    private function updateSpanishMappings($content, $mappings) {
        $new_mappings = '';
        if (!empty($mappings['en_to_es'])) {
            foreach ($mappings['en_to_es'] as $en_url => $es_url) {
                $new_mappings .= "        '$en_url' => '$es_url',\n";
            }
        }
        
        // Similar lógica para getCurrentPageSpanishUrl
        $pattern = '/(function getCurrentPageSpanishUrl.*?\/\/ Blog posts específicos.*?)(        \/\/.*?\n)?(.*?)(\s+\];)/s';
        
        if (preg_match($pattern, $content)) {
            $replacement = "$1        // Blog posts específicos (auto-generado)\n$new_mappings$4";
            $content = preg_replace($pattern, $replacement, $content);
        }
        
        return $content;
    }

    /**
     * Actualizar mapeos español -> portugués
     */
        private function updateBrazilianMappings($content, $mappings) {
        $new_mappings = '';
        if (!empty($mappings['es_to_br'])) {
            foreach ($mappings['es_to_br'] as $es_url => $br_url) {
                $new_mappings .= "        '$es_url' => '$br_url',\n";
            }
        }
        
        // Similar lógica para getCurrentPageBrazilianUrl
        $pattern = '/(\/\/ Blog posts específicos español -> brasileño\n)(.*?)(\n\s+\];)/s';
        
        if (preg_match($pattern, $content)) {
            $replacement = "$1$new_mappings$3";
            $content = preg_replace($pattern, $replacement, $content);
        }
        
        return $content;
    }
    
    /**
     * Actualizar archivo de header con mapeos
     */
    private function updateHeaderFile($header_path, $mappings, $lang) {
        $file_path = $this->root_path . $header_path;
        
        if (!file_exists($file_path)) {
            return;
        }
        
        $content = file_get_contents($file_path);
        
        // Generar nuevo mapeo basado en el idioma
        $new_mapping = $this->generateMappingCode($mappings, $lang);
        
        // Reemplazar mapeo existente
        $pattern = '/\/\/ Blog posts específicos.*?(?=\];)/s';
        $replacement = "// Blog posts específicos (generado automáticamente)\n$new_mapping";
        
        $new_content = preg_replace($pattern, $replacement, $content);
        
        file_put_contents($file_path, $new_content);
    }
    
    /**
     * Generar código PHP para mapeos
     */
    private function generateMappingCode($mappings, $from_lang) {
        $code = '';
        
        foreach (['es', 'en', 'br'] as $to_lang) {
            if ($from_lang === $to_lang) continue;
            
            $key = $from_lang . '_to_' . $to_lang;
            if (isset($mappings[$key])) {
                foreach ($mappings[$key] as $from_url => $to_url) {
                    $code .= "        '$from_url' => '$to_url',\n";
                }
            }
        }
        
        return rtrim($code, ",\n");
    }
    
    /**
     * Generar redirects 301 para URLs antiguas
     */
    private function generateRedirects($post) {
        // Este método actualizaría el .htaccess con redirects automáticos
        // Por simplicidad, solo loguearemos por ahora
        logActivity('redirects_needed', "Generar redirects para post ID: {$post['id']}");
    }
    
    /**
     * Labels en diferentes idiomas
     */
    private function getHomeLabel($lang) {
        return $lang === 'es' ? 'Inicio' : ($lang === 'en' ? 'Home' : 'Início');
    }
    
    private function getBlogLabel($lang) {
        return $lang === 'es' ? 'Blog' : ($lang === 'en' ? 'Blog' : 'Blog');
    }
    
    private function getTagsLabel($lang) {
        return $lang === 'es' ? 'Etiquetas' : ($lang === 'en' ? 'Tags' : 'Tags');
    }
    
    private function getShareLabel($lang) {
        return $lang === 'es' ? 'Compartir' : ($lang === 'en' ? 'Share' : 'Compartilhar');
    }
    
    private function getRelatedPostsLabel($lang) {
        return $lang === 'es' ? 'Artículos Relacionados' : ($lang === 'en' ? 'Related Articles' : 'Artigos Relacionados');
    }
    
    private function getReadMoreLabel($lang) {
        return $lang === 'es' ? 'Leer más' : ($lang === 'en' ? 'Read more' : 'Ler mais');
    }
    
    private function getRecentPostsLabel($lang) {
        return $lang === 'es' ? 'Últimos Artículos del Blog' : ($lang === 'en' ? 'Latest Blog Articles' : 'Últimos Artigos do Blog');
    }
    
    private function getViewAllLabel($lang) {
        return $lang === 'es' ? 'Ver todos los artículos' : ($lang === 'en' ? 'View all articles' : 'Ver todos os artigos');
    }
    
    private function getBlogPageTitle($lang, $page) {
        $base = $lang === 'es' ? 'Blog de Numerología' : ($lang === 'en' ? 'Numerology Blog' : 'Blog de Numerologia');
        return $page > 1 ? "$base - Página $page" : $base;
    }
    
    private function getBlogPageDescription($lang) {
        return $lang === 'es' ? 'Descubre los secretos de la numerología con nuestros artículos especializados. Guías, calculadoras y consejos para aplicar la numerología en tu vida.' : 
               ($lang === 'en' ? 'Discover the secrets of numerology with our specialized articles. Guides, calculators and tips to apply numerology in your life.' : 
                'Descubra os segredos da numerologia com nossos artigos especializados. Guias, calculadoras e dicas para aplicar a numerologia em sua vida.');
    }
    
    private function getBlogSubtitle($lang) {
        return $lang === 'es' ? 'Explora el fascinante mundo de la numerología con nuestros artículos especializados' : 
               ($lang === 'en' ? 'Explore the fascinating world of numerology with our specialized articles' : 
                'Explore o fascinante mundo da numerologia com nossos artigos especializados');
    }
    
    /**
     * Generar paginación
     */
    private function generatePagination($current_page, $total_pages, $lang) {
        if ($total_pages <= 1) {
            return '';
        }
        
        $base_url = $lang === 'es' ? '/blog/page/' : "/$lang/blog/page/";
        $prev_label = $lang === 'es' ? 'Anterior' : ($lang === 'en' ? 'Previous' : 'Anterior');
        $next_label = $lang === 'es' ? 'Siguiente' : ($lang === 'en' ? 'Next' : 'Próximo');
        
        $html = '<nav class="pagination">';
        
        // Botón anterior
        if ($current_page > 1) {
            $prev_page = $current_page - 1;
            $prev_url = $prev_page === 1 ? ($lang === 'es' ? '/blog/' : "/$lang/blog/") : $base_url . $prev_page;
            $html .= "<a href=\"$prev_url\" class=\"pagination-prev\">$prev_label</a>";
        }
        
        // Números de página
        $start = max(1, $current_page - 2);
        $end = min($total_pages, $current_page + 2);
        
        if ($start > 1) {
            $html .= '<a href="' . ($lang === 'es' ? '/blog/' : "/$lang/blog/") . '">1</a>';
            if ($start > 2) {
                $html .= '<span class="pagination-dots">...</span>';
            }
        }
        
        for ($i = $start; $i <= $end; $i++) {
            if ($i === $current_page) {
                $html .= "<span class=\"pagination-current\">$i</span>";
            } else {
                $url = $i === 1 ? ($lang === 'es' ? '/blog/' : "/$lang/blog/") : $base_url . $i;
                $html .= "<a href=\"$url\">$i</a>";
            }
        }
        
        if ($end < $total_pages) {
            if ($end < $total_pages - 1) {
                $html .= '<span class="pagination-dots">...</span>';
            }
            $html .= "<a href=\"$base_url$total_pages\">$total_pages</a>";
        }
        
        // Botón siguiente
        if ($current_page < $total_pages) {
            $next_page = $current_page + 1;
            $next_url = $base_url . $next_page;
            $html .= "<a href=\"$next_url\" class=\"pagination-next\">$next_label</a>";
        }
        
        $html .= '</nav>';
        
        return $html;
    }
    
    /**
     * Limpiar archivos obsoletos
     */
    public function cleanupObsoleteFiles() {
        // Obtener todos los posts publicados
        $published_posts = $this->db->fetchAll(
            "SELECT p.*, c.slug_es as cat_slug_es, c.slug_en as cat_slug_en, c.slug_br as cat_slug_br
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'"
        );
        
        $valid_files = [];
        
        // Generar lista de archivos válidos
        foreach ($published_posts as $post) {
            foreach (['es', 'en', 'br'] as $lang) {
                $base_path = $lang === 'es' ? '/blog/' : "/$lang/blog/";
                $cat_key = "cat_slug_$lang";
                
                if ($post[$cat_key]) {
                    $file_path = $this->root_path . $base_path . $post[$cat_key] . '/' . $post["slug_$lang"] . '.php';
                } else {
                    $file_path = $this->root_path . $base_path . $post["slug_$lang"] . '.php';
                }
                
                $valid_files[] = $file_path;
            }
        }
        
        // Escanear directorios de blog y eliminar archivos no válidos
        $blog_dirs = [
            $this->root_path . '/blog/',
            $this->root_path . '/en/blog/',
            $this->root_path . '/br/blog/'
        ];
        
        foreach ($blog_dirs as $dir) {
            if (is_dir($dir)) {
                $this->cleanupDirectory($dir, $valid_files);
            }
        }
    }
    
    /**
     * Limpiar directorio recursivamente
     */
    private function cleanupDirectory($dir, $valid_files) {
        $files = glob($dir . '*.php');
        
        foreach ($files as $file) {
            if (!in_array($file, $valid_files) && basename($file) !== 'index.php') {
                unlink($file);
                logActivity('file_deleted', "Archivo obsoleto eliminado: $file");
            }
        }
        
        // Limpiar subdirectorios
        $subdirs = glob($dir . '*/', GLOB_ONLYDIR);
        foreach ($subdirs as $subdir) {
            $this->cleanupDirectory($subdir, $valid_files);
            
            // Eliminar directorio si está vacío
            if (count(scandir($subdir)) === 2) { // solo . y ..
                rmdir($subdir);
            }
        }
    }
    
    /**
     * Regenerar todos los archivos del blog
     */
    public function regenerateAllFiles() {
        try {
            // Obtener todos los posts publicados
            $posts = $this->db->fetchAll("SELECT id FROM posts WHERE status = 'published'");
            
            foreach ($posts as $post) {
                $this->generatePostFiles($post['id']);
            }
            
            // Regenerar índices
            $this->generateBlogIndex('es');
            $this->generateBlogIndex('en');
            $this->generateBlogIndex('br');
            
            // Actualizar homes
            $this->updateHomesWithRecentPosts();
            
            // Actualizar mapeos
            // $this->updateHeaderMappings(); // DESHABILITADO - el header usa BD dinámicamente
            
            // Limpiar archivos obsoletos
            $this->cleanupObsoleteFiles();
            
            logActivity('full_regeneration', "Regeneración completa del blog completada");
            
            return ['success' => true, 'message' => 'Todos los archivos regenerados exitosamente'];
            
        } catch (Exception $e) {
            error_log("Error in full regeneration: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error en la regeneración: ' . $e->getMessage()];
        }
    }
}