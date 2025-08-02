<?php
// DEBUG VERSION - Para identificar el error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Iniciando debug...<br>";

// Verificar archivos requeridos
$required_files = [
    '../blog-system/config/database.php',
    '../blog-system/classes/Auth.php',
    '../blog-system/classes/BlogManager.php',
    '../blog-system/classes/CategoryTagManager.php',
    '../blog-system/classes/FileGenerator.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✅ Existe: $file<br>";
    } else {
        echo "❌ NO EXISTE: $file<br>";
    }
}

// Intentar incluir archivos uno por uno
try {
    echo "Incluyendo database.php...<br>";
    require_once '../blog-system/config/database.php';
    echo "✅ Database incluido<br>";
    
    echo "Incluyendo Auth.php...<br>";
    require_once '../blog-system/classes/Auth.php';
    echo "✅ Auth incluido<br>";
    
    echo "Incluyendo BlogManager.php...<br>";
    require_once '../blog-system/classes/BlogManager.php';
    echo "✅ BlogManager incluido<br>";
    
    echo "Incluyendo CategoryTagManager.php...<br>";
    require_once '../blog-system/classes/CategoryTagManager.php';
    echo "✅ CategoryTagManager incluido<br>";
    
    echo "Incluyendo FileGenerator.php...<br>";
    require_once '../blog-system/classes/FileGenerator.php';
    echo "✅ FileGenerator incluido<br>";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . " línea: " . $e->getLine() . "<br>";
    die();
}

// Verificar funciones necesarias
$required_functions = ['requireAuth', 'verifyCSRFToken', 'generateCSRFToken', 'logActivity', 'getDB'];

foreach ($required_functions as $func) {
    if (function_exists($func)) {
        echo "✅ Función existe: $func<br>";
    } else {
        echo "❌ Función NO EXISTE: $func<br>";
    }
}

// Si llegamos aquí, intentar crear las clases
try {
    echo "Intentando crear instancias...<br>";
    
    if (function_exists('requireAuth')) {
        $auth = requireAuth();
        echo "✅ Auth creado<br>";
    } else {
        echo "⚠️ Saltando Auth (función no existe)<br>";
    }
    
    $blog_manager = new BlogManager();
    echo "✅ BlogManager creado<br>";
    
    $category_manager = new CategoryTagManager();
    echo "✅ CategoryTagManager creado<br>";
    
    $file_generator = new FileGenerator();
    echo "✅ FileGenerator creado<br>";
    
    echo "<h2>✅ TODAS LAS DEPENDENCIAS FUNCIONAN</h2>";
    echo "<p>El error debe estar en otra parte del código.</p>";
    
} catch (Exception $e) {
    echo "❌ ERROR AL CREAR INSTANCIAS: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . " línea: " . $e->getLine() . "<br>";
}

?>