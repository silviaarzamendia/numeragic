<?php
/**
 * Sistema de autenticación para el admin del blog
 * Numeragic - Blog System
 */

class Auth {
    private $db;
    private $session_name;
    
    public function __construct() {
        $this->db = getDB();
        $this->session_name = ADMIN_SESSION_NAME;
        
        // Configurar sesión segura
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 1);
            ini_set('session.use_only_cookies', 1);

            // Directorio privado para evitar que el GC de otros sitios en hosting compartido
            // borre nuestras sesiones usando su propio gc_maxlifetime más corto
            $session_dir = dirname(__DIR__, 2) . '/cache/sessions';
            if (!is_dir($session_dir)) {
                mkdir($session_dir, 0700, true);
            }
            session_save_path($session_dir);

            session_name($this->session_name);
            session_start();
        }
    }
    
    /**
     * Verificar si el usuario está autenticado
     */
    public function isAuthenticated() {
        if (!isset($_SESSION['admin_authenticated']) || !$_SESSION['admin_authenticated']) {
            return false;
        }
        
        // Verificar timeout de sesión
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) > ADMIN_SESSION_LIFETIME) {
            $this->logout();
            return false;
        }
        
        // Actualizar última actividad
        $_SESSION['last_activity'] = time();
        
        // Verificar en base de datos
        return $this->verifySessionInDB();
    }
    
    /**
     * Intentar login
     */
    public function login($password, $remember = false) {
        // Verificar rate limiting
        if (!$this->checkRateLimit()) {
            return [
                'success' => false, 
                'message' => 'Demasiados intentos fallidos. Intenta en ' . (LOGIN_LOCKOUT_TIME / 60) . ' minutos.'
            ];
        }
        
        // Obtener hash de password de la configuración
        $config = $this->getConfig('admin_password_hash');
        
        if (!$config || !password_verify($password, $config)) {
            $this->recordFailedAttempt();
            logActivity('login_failed', 'Intento de login fallido');
            return [
                'success' => false, 
                'message' => 'Contraseña incorrecta.'
            ];
        }
        
        // Login exitoso
        $this->createSession();
        $this->clearFailedAttempts();
        
        logActivity('login_success', 'Login exitoso en admin');
        
        return [
            'success' => true, 
            'message' => 'Login exitoso.'
        ];
    }
    
    /**
     * Logout
     */
    public function logout() {
        // Eliminar sesión de BD
        if (isset($_SESSION['session_id'])) {
            $this->db->query(
                "DELETE FROM admin_sessions WHERE id = ?",
                [$_SESSION['session_id']]
            );
        }
        
        // Limpiar sesión PHP
        $_SESSION = array();
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
        
        logActivity('logout', 'Logout del admin');
    }
    
    /**
     * Crear nueva sesión
     */
    private function createSession() {
        $session_id = bin2hex(random_bytes(64));
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        // Guardar en base de datos
        $this->db->query(
            "INSERT INTO admin_sessions (id, user_id, ip_address, user_agent) VALUES (?, ?, ?, ?)",
            [$session_id, 'admin', $ip_address, substr($user_agent, 0, 500)]
        );
        
        // Configurar sesión PHP
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['session_id'] = $session_id;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['ip_address'] = $ip_address;
    }
    
    /**
     * Verificar sesión en base de datos
     */
    private function verifySessionInDB() {
        if (!isset($_SESSION['session_id'])) {
            return false;
        }
        
        $session = $this->db->fetch(
            "SELECT * FROM admin_sessions WHERE id = ? AND ip_address = ?",
            [$_SESSION['session_id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown']
        );
        
        if (!$session) {
            $this->logout();
            return false;
        }
        
        // Actualizar última actividad en BD
        $this->db->query(
            "UPDATE admin_sessions SET last_activity = NOW() WHERE id = ?",
            [$_SESSION['session_id']]
        );
        
        return true;
    }
    
    /**
     * Verificar rate limiting
     */
    private function checkRateLimit() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $count = $this->db->count(
            "SELECT COUNT(*) FROM system_logs 
             WHERE action = 'login_failed' 
             AND ip_address = ? 
             AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [$ip, LOGIN_LOCKOUT_TIME]
        );
        
        return $count < MAX_LOGIN_ATTEMPTS;
    }
    
    /**
     * Registrar intento fallido
     */
    private function recordFailedAttempt() {
        // Ya se registra en logActivity dentro de login()
    }
    
    /**
     * Limpiar intentos fallidos
     */
    private function clearFailedAttempts() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $this->db->query(
            "DELETE FROM system_logs 
             WHERE action = 'login_failed' 
             AND ip_address = ?",
            [$ip]
        );
    }
    
    /**
     * Obtener configuración
     */
    private function getConfig($key) {
        $result = $this->db->fetch(
            "SELECT config_value FROM blog_config WHERE config_key = ?",
            [$key]
        );
        
        return $result ? $result['config_value'] : null;
    }
    
    /**
     * Cambiar contraseña del admin
     */
    public function changePassword($current_password, $new_password) {
        if (!$this->isAuthenticated()) {
            return ['success' => false, 'message' => 'No autenticado.'];
        }
        
        // Verificar contraseña actual
        $current_hash = $this->getConfig('admin_password_hash');
        if (!password_verify($current_password, $current_hash)) {
            return ['success' => false, 'message' => 'Contraseña actual incorrecta.'];
        }
        
        // Validar nueva contraseña
        if (strlen($new_password) < 8) {
            return ['success' => false, 'message' => 'La nueva contraseña debe tener al menos 8 caracteres.'];
        }
        
        // Guardar nueva contraseña
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $this->db->query(
            "UPDATE blog_config SET config_value = ? WHERE config_key = 'admin_password_hash'",
            [$new_hash]
        );
        
        logActivity('password_changed', 'Contraseña del admin cambiada');
        
        return ['success' => true, 'message' => 'Contraseña cambiada exitosamente.'];
    }
    
    /**
     * Limpiar sesiones expiradas
     */
    public function cleanExpiredSessions() {
        $this->db->query(
            "DELETE FROM admin_sessions 
             WHERE last_activity < DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [ADMIN_SESSION_LIFETIME]
        );
    }
    
    /**
     * Obtener información de la sesión actual
     */
    public function getSessionInfo() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return [
            'login_time' => $_SESSION['login_time'] ?? null,
            'last_activity' => $_SESSION['last_activity'] ?? null,
            'ip_address' => $_SESSION['ip_address'] ?? null,
            'session_id' => substr($_SESSION['session_id'] ?? '', 0, 8) . '...'
        ];
    }
}

/**
 * Middleware para proteger páginas del admin
 */
function requireAuth() {
    $auth = new Auth();
    
    if (!$auth->isAuthenticated()) {
        // Si es una petición AJAX, devolver JSON
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['error' => 'No autenticado']);
            exit;
        }
        
        // Redireccionar al login
        header('Location: ' . ADMIN_URL . 'login.php');
        exit;
    }
    
    return $auth;
}

/**
 * Generar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}