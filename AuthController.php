<?php

// This controller accepts login submissions only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Only POST requests are allowed.');
}

// Read the submitted email and password.
$email = isset($_POST['email']) && is_string($_POST['email'])
    ? trim($_POST['email'])
    : '';
$password = isset($_POST['password']) && is_string($_POST['password'])
    ? $_POST['password']
    : '';

// Make sure both fields have been provided.
if ($email === '' || $password === '') {
    http_response_code(400);
    exit('Email and password are required.');
}

// Check that the email has a valid format.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

// Load the existing PDO database connection.
require_once __DIR__ . '/../config/db.php';

// Find the account matching the submitted email.
$sql = 'SELECT user_id, name, email, password_hash, role
        FROM users
        WHERE email = :email
        LIMIT 1';
$statement = $pdo->prepare($sql);
$statement->execute(['email' => $email]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

// Use the same message for an unknown email and an incorrect password.
if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    exit('Invalid email or password.');
}

// Only administrator accounts can continue.
if (strcasecmp($user['role'], 'admin') !== 0) {
    http_response_code(403);
    exit('Administrator access is required.');
}

// Use secure session cookie settings, requiring HTTPS for the Secure flag.
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Replace any prior session data and rotate the session ID after login.
$_SESSION = [];
session_regenerate_id(true);
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['name'] = $user['name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

// TODO: Replace this placeholder with the Admin Panel PHP entry point in a later step.
$adminPanelEntryPoint = '../index.php';
header('Location: ' . $adminPanelEntryPoint);
exit;
