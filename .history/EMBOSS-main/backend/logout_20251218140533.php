<?php
// backend/logout.php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

session_start();

// Clear session data
$_SESSION = [];

// Destroy session
session_destroy();

// Delete cookie explicitly (safety)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

echo json_encode([
    'success' => true
]);
