<?php
// backend/get_profile.php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

// 🔐 START / RESUME SESSION FROM COOKIE
session_start();

// ❌ BLOCK ACCESS IF NOT AUTHENTICATED
if (!isset($_SESSION['user_id'], $_SESSION['email'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'error' => 'Not authenticated'
    ]);
    exit;
}

try {
    // 🔌 Database connection
    $pdo = require_once 'db.php';
    if (!$pdo) {
        throw new Exception('db.php did not return PDO');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ✅ USER IDENTITY COMES FROM SESSION (COOKIE)
    $email = $_SESSION['email'];

    // 🔎 Fetch user profile
    $stmt = $pdo->prepare(
        'SELECT iduser, nom, prenom, phone, email
         FROM "User"
         WHERE email = ?
         LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'User not found'
        ]);
        exit;
    }

    // ✅ SUCCESS
    echo json_encode([
        'success' => true,
        'user' => $user
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Server error'
    ]);
}
