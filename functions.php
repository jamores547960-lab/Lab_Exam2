<?php
if (session_status() === PHP_SESSION_NONE) {
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookieParams['path'],
        'domain' => $cookieParams['domain'],
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

define('SESSION_TIMEOUT', 900); // 15 minutes

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return !empty($_SESSION['user']) && !empty($_SESSION['last_activity']);
}

function enforce_session_security() {
    if (!is_logged_in()) {
        return false;
    }

    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        session_start();
        return false;
    }

    $_SESSION['last_activity'] = time();
    return true;
}

function require_login() {
    if (!enforce_session_security()) {
        redirect('login.php');
    }
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token) {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
