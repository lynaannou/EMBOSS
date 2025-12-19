<?php
// backend/whoami.php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

session_start();

if (!isset($_SESSION['user_id'], $_SESSION['email'])) {
    echo json_encode([
        'loggedIn' => false
    ]);
    exit;
}

echo json_encode([
    'loggedIn' => true,
    'email' => $_SESSION['email']
]);
