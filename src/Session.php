<?php

class Session {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // CSRF Token Init
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        unset($_SESSION[$key]);
    }

    public static function flash($key, $message = null) {
        if ($message) {
            $_SESSION['flash'][$key] = $message;
        } else {
            $message = $_SESSION['flash'][$key] ?? null;
            unset($_SESSION['flash'][$key]);
            return $message;
        }
    }

    public static function token() {
        return $_SESSION['csrf_token'];
    }

    public static function verifyToken($token) {
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
