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

// Make sure the login controller has stored all required account details.
$hasUserDetails = isset(
    $_SESSION['user_id'],
    $_SESSION['name'],
    $_SESSION['email'],
    $_SESSION['role']
);

// Only an administrator may continue to the Admin Panel.
$isAdmin = $hasUserDetails
    && is_string($_SESSION['role'])
    && strcasecmp($_SESSION['role'], 'admin') === 0;

if (!$isAdmin) {
    // The login page is in the project root, one level above the admin folder.
    header('Location: login.php');
    exit;
}
