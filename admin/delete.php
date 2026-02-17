<?php
require_once '../lib/auth.php';
require_once '../config/database.php';
require_once '../lib/functions.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? 0;

// Cegah hapus diri sendiri
if ($id == $_SESSION['user_id']) {
    flashMessage("Tidak bisa menghapus akun sendiri.", "error");
    redirect('index.php');
}

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    flashMessage("Anggota berhasil dihapus.");
} catch (Exception $e) {
    flashMessage("Gagal menghapus: " . $e->getMessage(), "error");
}

redirect('index.php');
?>