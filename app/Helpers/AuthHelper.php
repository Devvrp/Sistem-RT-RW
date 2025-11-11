<?php
// app/Helpers/AuthHelper.php

class AuthHelper {
    
    public static function login($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        
        // Regenerate session ID untuk keamanan
        session_regenerate_id(true);
    }
    
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION = [];
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public static function user() {
        if (!self::check()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'nama' => $_SESSION['nama'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
    
    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function role() {
        return $_SESSION['role'] ?? null;
    }
    
    public static function hasRole($roles) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        return in_array(self::role(), $roles);
    }
    
    public static function requireAuth() {
        if (!self::check()) {
            header('Location: /auth/login');
            exit;
        }
    }
    
    public static function requireRole($roles) {
        self::requireAuth();
        
        if (!self::hasRole($roles)) {
            http_response_code(403);
            die('Akses ditolak. Anda tidak memiliki permission.');
        }
    }
}
?>