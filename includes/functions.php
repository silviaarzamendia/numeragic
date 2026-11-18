<?php
/**
 * Funciones helper globales para Numeragic
 */

// Cargar configuración de base de datos si no está cargada
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/../blog-system/config/database.php';
}

/**
 * Generar URL completa con BASE_PATH
 *
 * @param string $path Ruta relativa (ej: '/css/styles.css')
 * @return string URL completa con BASE_PATH
 */
function base_url($path = '') {
    return BASE_PATH . $path;
}

/**
 * Generar URL de asset (CSS, JS, imágenes)
 *
 * @param string $path Ruta del asset (ej: 'css/styles.css')
 * @return string URL completa
 */
function asset($path) {
    return BASE_PATH . '/' . ltrim($path, '/');
}

/**
 * Generar URL de imagen
 *
 * @param string $filename Nombre del archivo en /images/
 * @return string URL completa
 */
function image_url($filename) {
    return BASE_PATH . '/images/' . ltrim($filename, '/');
}

/**
 * URL del sitio completa
 *
 * @param string $path Ruta opcional
 * @return string URL completa con dominio
 */
function site_url($path = '') {
    return SITE_URL . $path;
}
