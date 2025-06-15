<?php
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remover trailing slash
$path = rtrim($path, '/');

// Si el archivo existe, servirlo
if (file_exists(__DIR__ . $path)) {
    return false;
}

// Si es una ruta sin extensión, agregar .php
if (!empty($path) && !strpos($path, '.')) {
    $phpFile = __DIR__ . $path . '.php';
    if (file_exists($phpFile)) {
        include $phpFile;
        return true;
    }
}

// 404 para todo lo demás
http_response_code(404);
echo "404 Not Found";
?>