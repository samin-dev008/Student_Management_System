<?php
class SessionManager {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public static function requireAuth() {
        self::start();
        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
    }
    public static function login($username) {
        self::start();
        $_SESSION['user'] = $username;
    }
    public static function logout() {
        self::start();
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
    public static function currentUser() {
        self::start();
        return $_SESSION['user'] ?? null;
    }
}
?>