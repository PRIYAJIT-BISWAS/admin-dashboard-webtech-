<?php

// Start a session with secure cookie settings if one is not already active.
if (session_status() === PHP_SESSION_NONE) {
    // Send the session ID only in cookies and reject uninitialized session IDs.
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    // Use HTTPS-only cookies when the current request is using HTTPS.
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

$_SESSION = [];

$cookieParams = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => $cookieParams['secure'],
    'httponly' => $cookieParams['httponly'],
    'samesite' => $cookieParams['samesite'],
]);

session_destroy();

header('Location: login.php');
exit;
