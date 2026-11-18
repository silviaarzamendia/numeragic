<?php
/**
 * Configuración de base de datos para el sistema de blog Numeragic
 * 
 * IMPORTANTE: Este archivo contiene información sensible.
 * Asegúrate de que esté fuera del document root o protegido.
 */

// Configuración de la base de datos
// ⚠️ IMPORTANTE: Cambiar estas credenciales por las de tu hosting
define('DB_HOST', 'localhost');
define('DB_NAME', 'TU_NOMBRE_BD');  // ← Cambiar por tu BD en cPanel
define('DB_USER', 'TU_USUARIO_BD'); // ← Cambiar por tu usuario
define('DB_PASS', 'TU_PASSWORD_BD'); // ← Cambiar por tu password
define('DB_CHARSET', 'utf8mb4');

// Configuración del sistema
define('ADMIN_URL', '/numad/');
define('BLOG_SYSTEM_PATH', '/blog-system/');
define('SITE_URL', 'https://silviaarzamendia.com/numeragic');
define('BASE_PATH', '/numeragic'); // ✅ NUEVO: Base path para subdirectorio

// Configuración de seguridad
define('ADMIN_SESSION_NAME', 'numeragic_admin_session');
define('ADMIN_SESSION_LIFETIME', 3600 * 24); // 24 horas
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutos

// Configuración de archivos
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'webp', 'avif']);
define('IMAGES_PATH', '/images/blog/');
define('IMAGES_ABSOLUTE_PATH', $_SERVER['DOCUMENT_ROOT'] . IMAGES_PATH);

// Configuración de caché
define('CACHE_ENABLED', true);
define('CACHE_LIFETIME', 3600); // 1 hora
define('CACHE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/cache/blog/');

// También agregar configuración de PHP para sesiones largas:
// ini_set('session.gc_maxlifetime', ADMIN_SESSION_LIFETIME);
// ini_set('session.cookie_lifetime', ADMIN_SESSION_LIFETIME);
// ini_set('max_execution_time', 300); // 5 minutos para scripts largos

// Timezone
date_default_timezone_set('America/Asuncion');

/**
 * Clase de conexión a la base de datos
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci"
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Error de conexión a la base de datos. Revisa la configuración.");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Ejecutar una consulta preparada
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Database query error: " . $e->getMessage() . " SQL: " . $sql);
            throw $e;
        }
    }
    
    /**
     * Obtener un solo registro
     */
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Obtener múltiples registros
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Insertar y obtener ID
     */
    public function insert($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $this->connection->lastInsertId();
    }
    
    /**
     * Contar registros
     */
    public function count($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchColumn();
    }
    
    /**
     * Iniciar transacción
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Confirmar transacción
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Cancelar transacción
     */
    public function rollback() {
        return $this->connection->rollback();
    }
}

/**
 * Función helper para obtener la conexión
 */
function getDB() {
    return Database::getInstance();
}

/**
 * Función para logging del sistema
 */
function logActivity($action, $details = '', $ip = null) {
    if (!$ip) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    try {
        $db = getDB();
        $db->query(
            "INSERT INTO system_logs (action, details, ip_address) VALUES (?, ?, ?)",
            [$action, $details, $ip]
        );
    } catch (Exception $e) {
        error_log("Error logging activity: " . $e->getMessage());
    }
}

/**
 * Función para limpiar logs antiguos (llamar periódicamente)
 */
function cleanOldLogs($days = 30) {
    try {
        $db = getDB();
        $db->query(
            "DELETE FROM system_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)",
            [$days]
        );
        $db->query(
            "DELETE FROM admin_sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 1 DAY)"
        );
    } catch (Exception $e) {
        error_log("Error cleaning old logs: " . $e->getMessage());
    }
}