<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';

echo "1. Archivos cargados<br>";

$auth = requireAuth();
echo "2. Auth OK<br>";

$blog_manager = new BlogManager();
echo "3. BlogManager creado<br>";

try {
    echo "4. Llamando a regenerateURLMappings...<br>";
    $blog_manager->regenerateURLMappings();
    echo "5. ✅ Regeneración completada exitosamente<br>";
} catch (Exception $e) {
    echo "❌ ERROR en regenerateURLMappings: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
?>