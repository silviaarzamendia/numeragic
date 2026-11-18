<?php
/**
 * Generador automático de sitemaps XML
 * Numeragic - Blog System
 *
 * Genera sitemaps multiidioma actualizados automáticamente
 * cuando se publica o actualiza un post.
 */

class SitemapGenerator {
    private $db;
    private $root_path;
    private $site_url;

    public function __construct() {
        $this->db = getDB();
        $this->root_path = $_SERVER['DOCUMENT_ROOT'];
        $this->site_url = defined('SITE_URL') ? SITE_URL : 'https://silviaarzamendia.com/numeragic';
    }

    /**
     * Generar todos los sitemaps
     * Este método se llama cada vez que se publica/actualiza un post
     */
    public function generateAllSitemaps() {
        try {
            // Generar sitemaps por idioma
            $this->generateSitemapForLanguage('es');
            $this->generateSitemapForLanguage('en');
            $this->generateSitemapForLanguage('br');

            // Generar sitemap índice principal
            $this->generateSitemapIndex();

            // Actualizar fecha en config
            $this->updateLastSitemapDate();

            logActivity('sitemap_generated', 'Sitemaps generados exitosamente');

            return ['success' => true, 'message' => 'Sitemaps generados exitosamente'];

        } catch (Exception $e) {
            error_log("Error generating sitemaps: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al generar sitemaps: ' . $e->getMessage()];
        }
    }

    /**
     * Generar sitemap para un idioma específico
     */
    private function generateSitemapForLanguage($lang) {
        // Obtener todas las URLs del sitio para este idioma
        $urls = $this->collectURLsForLanguage($lang);

        // Generar XML
        $xml = $this->generateSitemapXML($urls);

        // Guardar archivo
        $filename = "sitemap-$lang.xml";
        $filepath = $this->root_path . '/' . $filename;

        file_put_contents($filepath, $xml);

        return $filepath;
    }

    /**
     * Recopilar todas las URLs para un idioma
     */
    private function collectURLsForLanguage($lang) {
        $urls = [];
        $base_url = $this->site_url;
        $lang_prefix = $lang === 'es' ? '' : "/$lang";

        // 1. Página principal
        $urls[] = [
            'loc' => $base_url . $lang_prefix . '/',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'weekly',
            'priority' => '1.0'
        ];

        // 2. Páginas principales (numerología, compatibilidad, etc.)
        $main_pages = $this->getMainPages($lang);
        foreach ($main_pages as $page) {
            $urls[] = [
                'loc' => $base_url . $lang_prefix . $page['url'],
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.9'
            ];
        }

        // 3. Posts del blog
        $blog_posts = $this->getBlogPosts($lang);
        foreach ($blog_posts as $post) {
            $urls[] = [
                'loc' => $base_url . $lang_prefix . $post['url'],
                'lastmod' => date('Y-m-d', strtotime($post['updated_at'])),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ];
        }

        // 4. Índice del blog
        $urls[] = [
            'loc' => $base_url . $lang_prefix . '/blog/',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'weekly',
            'priority' => '0.9'
        ];

        // 5. Páginas legales
        $legal_pages = $this->getLegalPages($lang);
        foreach ($legal_pages as $page) {
            $urls[] = [
                'loc' => $base_url . $lang_prefix . $page['url'],
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'yearly',
                'priority' => '0.3'
            ];
        }

        return $urls;
    }

    /**
     * Obtener páginas principales
     */
    private function getMainPages($lang) {
        $pages = [
            ['url' => '/numero-vida'],
            ['url' => '/numero-personalidad'],
            ['url' => '/numeros-suerte'],
            ['url' => '/compatibilidad'],
            ['url' => '/nombres-personales'],
            ['url' => '/oraculo-numerologia'],
            ['url' => '/tarot'],
            ['url' => '/empresas'],
        ];

        // En inglés y portugués, agregar el prefijo del idioma ya está en collectURLsForLanguage
        return $pages;
    }

    /**
     * Obtener posts del blog
     */
    private function getBlogPosts($lang) {
        $posts = $this->db->fetchAll(
            "SELECT p.slug_$lang as slug, p.updated_at, c.slug_$lang as category_slug
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'published'
             ORDER BY p.published_at DESC"
        );

        $result = [];
        foreach ($posts as $post) {
            $url = '/blog/';
            if ($post['category_slug']) {
                $url .= $post['category_slug'] . '/';
            }
            $url .= $post['slug'];

            $result[] = [
                'url' => $url,
                'updated_at' => $post['updated_at']
            ];
        }

        return $result;
    }

    /**
     * Obtener páginas legales
     */
    private function getLegalPages($lang) {
        return [
            ['url' => '/politica-privacidad'],
            ['url' => '/politica-cookies'],
            ['url' => '/terminos-uso'],
            ['url' => '/aviso-legal'],
        ];
    }

    /**
     * Generar XML del sitemap
     */
    private function generateSitemapXML($urls) {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>";

        return $xml;
    }

    /**
     * Generar sitemap índice principal
     */
    private function generateSitemapIndex() {
        $lastmod = date('Y-m-d');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach (['es', 'en', 'br'] as $lang) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>" . $this->site_url . "/sitemap-$lang.xml</loc>\n";
            $xml .= "    <lastmod>$lastmod</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }

        $xml .= "</sitemapindex>";

        $filepath = $this->root_path . '/sitemap.xml';
        file_put_contents($filepath, $xml);

        return $filepath;
    }

    /**
     * Actualizar fecha de última actualización en la config
     */
    private function updateLastSitemapDate() {
        $this->db->query(
            "UPDATE blog_config SET config_value = ?, updated_at = NOW() WHERE config_key = 'last_sitemap_update'",
            [date('Y-m-d H:i:s')]
        );
    }

    /**
     * Obtener fecha de última actualización
     */
    public function getLastUpdateDate() {
        $result = $this->db->fetch(
            "SELECT config_value FROM blog_config WHERE config_key = 'last_sitemap_update'"
        );

        return $result ? $result['config_value'] : null;
    }
}
