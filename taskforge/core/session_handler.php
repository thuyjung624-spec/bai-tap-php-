<?php
class session_handler {
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function setUserData($intUserId, $strUsername) {
        self::startSession();
        $_SESSION['int_user_id'] = $intUserId;
        $_SESSION['str_username'] = $strUsername;
        $_SESSION['bool_is_authenticated'] = true;
    }
    
    public static function checkAuthentication() {
        self::startSession();
        return isset($_SESSION['bool_is_authenticated']) && $_SESSION['bool_is_authenticated'] === true;
    }
    
    public static function getUserId() {
        self::startSession();
        return $_SESSION['int_user_id'] ?? null;
    }
    
    public static function getUsername() {
        self::startSession();
        return $_SESSION['str_username'] ?? null;
    }
    
    public static function endSession() {
        self::startSession();
        $_SESSION = array();
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
    }
    
    public static function enforceLogin() {
        if (!self::checkAuthentication()) {
            header('Location: login.php');
            exit();
        }
    }
}

