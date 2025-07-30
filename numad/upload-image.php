<?php
/**
 * Manejador de subida de imágenes - Admin Numeragic Blog
 * upload-image.php
 */

// Incluir configuración y clases
require_once '../blog-system/config/database.php';
require_once '../blog-system/classes/Auth.php';

// Verificar autenticación
$auth = requireAuth();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token de seguridad inválido']);
    exit;
}

// Verificar que se subió un archivo
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No se subió ningún archivo o hubo un error']);
    exit;
}

$file = $_FILES['image'];
$type = $_POST['type'] ?? 'content'; // 'list' o 'content'

// Validar tipo de archivo
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Solo JPEG, PNG, GIF y WebP']);
    exit;
}

// Validar tamaño (máximo 5MB)
$maxSize = 5 * 1024 * 1024; // 5MB
if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => 'Archivo muy grande. Máximo 5MB permitido']);
    exit;
}

// Validar dimensiones de imagen
$imageInfo = getimagesize($file['tmp_name']);
if (!$imageInfo) {
    echo json_encode(['success' => false, 'message' => 'Archivo no es una imagen válida']);
    exit;
}

$width = $imageInfo[0];
$height = $imageInfo[1];

// Validaciones específicas por tipo
if ($type === 'list') {
    // Para imágenes de lista: recomendado 400x300 (ratio 4:3)
    if ($width < 200 || $height < 150) {
        echo json_encode(['success' => false, 'message' => 'Imagen muy pequeña. Mínimo 200x150px para imagen de lista']);
        exit;
    }
} else {
    // Para imágenes de contenido: recomendado 1200x450 (ratio 8:3)
    if ($width < 600 || $height < 200) {
        echo json_encode(['success' => false, 'message' => 'Imagen muy pequeña. Mínimo 600x200px para imagen de contenido']);
        exit;
    }
}

try {
    // Crear directorio si no existe
    $uploadDir = '../images/blog/';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio de imágenes');
        }
    }
    
    // Generar nombre único para el archivo
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('blog_' . $type . '_' . date('Ymd_His') . '_') . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Mover archivo
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Error moviendo el archivo al directorio final');
    }
    
    // Optimizar imagen si es necesario
    $optimized = optimizeImage($filepath, $type);
    if (!$optimized['success']) {
        // Si la optimización falla, continuar con la imagen original
        error_log("Warning: Image optimization failed for $filepath: " . $optimized['message']);
    }
    
    // Log de la acción
    logActivity('image_uploaded', "Archivo: $filename, Tipo: $type, Tamaño: " . formatBytes($file['size']));
    
    echo json_encode([
        'success' => true,
        'filename' => $filename,
        'message' => 'Imagen subida exitosamente',
        'info' => [
            'size' => formatBytes($file['size']),
            'dimensions' => $width . 'x' . $height,
            'type' => $file['type']
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Error uploading image: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error subiendo imagen: ' . $e->getMessage()]);
}

/**
 * Optimizar imagen según el tipo
 */
function optimizeImage($filepath, $type) {
    try {
        $imageInfo = getimagesize($filepath);
        if (!$imageInfo) {
            return ['success' => false, 'message' => 'No se pudo leer la imagen'];
        }
        
        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $mimeType = $imageInfo['mime'];
        
        // Cargar imagen según el tipo
        switch ($mimeType) {
            case 'image/jpeg':
                $source = imagecreatefromjpeg($filepath);
                break;
            case 'image/png':
                $source = imagecreatefrompng($filepath);
                break;
            case 'image/gif':
                $source = imagecreatefromgif($filepath);
                break;
            case 'image/webp':
                $source = imagecreatefromwebp($filepath);
                break;
            default:
                return ['success' => false, 'message' => 'Formato de imagen no soportado para optimización'];
        }
        
        if (!$source) {
            return ['success' => false, 'message' => 'No se pudo cargar la imagen'];
        }
        
        // Determinar dimensiones objetivo
        if ($type === 'list') {
            $maxWidth = 800;
            $maxHeight = 600;
        } else { // content
            $maxWidth = 1200;
            $maxHeight = 675;
        }
        
        // Calcular nuevas dimensiones manteniendo proporción
        $newWidth = $width;
        $newHeight = $height;
        
        if ($width > $maxWidth || $height > $maxHeight) {
            $ratioWidth = $maxWidth / $width;
            $ratioHeight = $maxHeight / $height;
            $ratio = min($ratioWidth, $ratioHeight);
            
            $newWidth = round($width * $ratio);
            $newHeight = round($height * $ratio);
        }
        
        // Crear imagen redimensionada solo si es necesario
        if ($newWidth != $width || $newHeight != $height) {
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preservar transparencia para PNG y GIF
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            }
            
            // Redimensionar
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            
            // Guardar imagen optimizada
            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($resized, $filepath, 85); // Calidad 85%
                    break;
                case 'image/png':
                    imagepng($resized, $filepath, 6); // Compresión 6
                    break;
                case 'image/gif':
                    imagegif($resized, $filepath);
                    break;
                case 'image/webp':
                    imagewebp($resized, $filepath, 85);
                    break;
            }
            
            imagedestroy($resized);
        }
        
        imagedestroy($source);
        
        return ['success' => true, 'message' => 'Imagen optimizada correctamente'];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Formatear bytes en formato legible
 */
function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    
    for ($i = 0; $bytes > 1024; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}
?>