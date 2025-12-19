<?php
// backend/login.php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

session_start(); // 🔐 START COOKIE-BASED SESSION

require_once 'db.php'; // PDO connection

try {
    $email    = trim($_POST['user_email'] ?? '');
    $password = $_POST['user_password'] ?? '';

    if ($email === '' || $password === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Champs manquants.']);
        exit;
    }

    $sql = 'SELECT iduser, email, password FROM "User" WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // ✅ STORE AUTH STATE IN SESSION (SERVER SIDE)
        $_SESSION['user_id'] = $user['iduser'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['login_at'] = time();

        echo json_encode([
            'success' => true,
            'profileImage' => 'avatar1.jpeg',
            'provider' => 'local'
        ]);
        exit;
    }

    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Identifiants incorrects.'
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur.'
    ]);
}
