<?php

require_once __DIR__ . '/config/auth_check.php';

// Read the dashboard HTML from the project root.
$dashboardPath = __DIR__ . '/../admin-dashboard.html';
$dashboardHtml = file_get_contents($dashboardPath);

if ($dashboardHtml === false) {
    http_response_code(500);
    echo 'Unable to load the admin dashboard.';
    exit;
}

// Update only the dashboard's stylesheet and script references.
$dashboardHtml = str_replace(
    'href="admin-dashboard.css"',
    'href="../admin-dashboard.css"',
    $dashboardHtml
);
$dashboardHtml = str_replace(
    'src="admin-dashboard.js"',
    'src="../admin-dashboard.js"',
    $dashboardHtml
);

echo $dashboardHtml;
