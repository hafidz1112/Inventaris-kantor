<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function logout() {
    session_destroy();
    header('Location: /login.php');
    exit;
}

function login($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['is_verified'] = $user['is_verified'];
        return true;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_verified = 0");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        flashMessage("Akun Anda belum diverifikasi oleh admin.", "error");
    }

    return false;
}

// ✅ HANYA SATU KALI DI SINI
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>