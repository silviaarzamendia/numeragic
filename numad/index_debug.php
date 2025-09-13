<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "PASO 1: Incluyendo archivos...<br>";
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';
require_once '../blog-system/classes/BlogManager.php';
require_once '../blog-system/classes/CategoryTagManager.php';
echo "✅ PASO 1 completado<br><br>";

echo "PASO 2: Verificando autenticación...<br>";
$auth = requireAuth();
$db = getDB();
echo "✅ PASO 2 completado<br><br>";

echo "PASO 3: Inicializando variables...<br>";
$success_message = '';
$error_message = '';
$blog_manager = new BlogManager();
echo "✅ PASO 3 completado<br><br>";

echo "PASO 4: Procesando POST (si existe)...<br>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "POST detectado<br>";
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Token de seguridad inválido.';
        echo "Token inválido<br>";
    } else {
        $action = $_POST['action'] ?? '';
        echo "Acción: $action<br>";
        
        if ($action === 'regenerate_mappings') {
            echo "Ejecutando regenerate_mappings...<br>";
            try {
                $blog_manager->regenerateURLMappings();
                $success_message = 'Mapeos regenerados exitosamente.';
                echo "Mapeos regenerados exitosamente<br>";
            } catch (Exception $e) {
                $error_message = 'Error regenerando mapeos: ' . $e->getMessage();
                echo "Error en mapeos: " . $e->getMessage() . "<br>";
            }
        }
    }
} else {
    echo "No hay POST<br>";
}
echo "✅ PASO 4 completado<br><br>";

echo "PASO 5: Obteniendo estadísticas...<br>";
try {
    $stats = [
        'total_posts' => $db->count("SELECT COUNT(*) FROM posts"),
        'published_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
        'draft_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
        'scheduled_posts' => $db->count("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
        'total_categories' => $db->count("SELECT COUNT(*) FROM categories"),
        'total_tags' => $db->count("SELECT COUNT(*) FROM tags")
    ];
    echo "✅ PASO 5 completado - Stats obtenidas<br><br>";
} catch (Exception $e) {
    echo "❌ ERROR EN PASO 5: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "<br><br>";
    die("TERMINANDO AQUÍ");
}

echo "PASO 6: Obteniendo posts recientes...<br>";
try {
    $recent_posts = $db->fetchAll(
        "SELECT id, title_es, status, created_at, updated_at, published_at  
         FROM posts 
         ORDER BY updated_at DESC 
         LIMIT 5"
    );
    echo "✅ PASO 6 completado - " . count($recent_posts) . " posts encontrados<br><br>";
} catch (Exception $e) {
    echo "❌ ERROR EN PASO 6: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "<br><br>";
    die("TERMINANDO AQUÍ");
}

echo "PASO 7: Obteniendo posts programados...<br>";
try {
    $scheduled_posts = $db->fetchAll(
        "SELECT id, title_es, published_at 
         FROM posts 
         WHERE status = 'scheduled' AND published_at > NOW()
         ORDER BY published_at ASC 
         LIMIT 5"
    );
    echo "✅ PASO 7 completado - " . count($scheduled_posts) . " posts programados<br><br>";
} catch (Exception $e) {
    echo "❌ ERROR EN PASO 7: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "<br><br>";
    die("TERMINANDO AQUÍ");
}

echo "PASO 8: Obteniendo información de sesión...<br>";
try {
    $session_info = $auth->getSessionInfo();
    echo "✅ PASO 8 completado<br><br>";
} catch (Exception $e) {
    echo "❌ ERROR EN PASO 8: " . $e->getMessage() . "<br>";
    die("TERMINANDO AQUÍ");
}

echo "PASO 9: Procesando auto-publicación...<br>";
try {
    $auto_published = $blog_manager->publishScheduledPosts();
    if ($auto_published > 0) {
        $success_message = "Se han auto-publicado $auto_published posts programados.";
    }
    echo "✅ PASO 9 completado - $auto_published posts auto-publicados<br><br>";
} catch (Exception $e) {
    echo "❌ ERROR EN PASO 9: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "<br><br>";
    die("TERMINANDO AQUÍ");
}

echo "<h2>🎉 TODOS LOS PASOS COMPLETADOS EXITOSAMENTE</h2>";
echo "<p>Si llegaste hasta aquí, el problema debe estar en el HTML del index.php original.</p>";
echo "<p><strong>Estadísticas:</strong></p>";
echo "<ul>";
echo "<li>Total posts: " . $stats['total_posts'] . "</li>";
echo "<li>Publicados: " . $stats['published_posts'] . "</li>";
echo "<li>Borradores: " . $stats['draft_posts'] . "</li>";
echo "<li>Programados: " . $stats['scheduled_posts'] . "</li>";
echo "</ul>";

echo "<p><a href='index.php'>← Volver al index original</a></p>";
?>