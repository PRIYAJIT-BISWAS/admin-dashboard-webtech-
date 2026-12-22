<?php

// Database connection details for the existing LMS MySQL database.
$dsn = "mysql:host=localhost;dbname=lms_db;charset=utf8mb4";
$user = "root";
$pass = "";

try {
    // Create a PDO connection that can be reused with require.
    $pdo = new PDO($dsn, $user, $pass);

    // Make PDO throw exceptions when a database error occurs.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
