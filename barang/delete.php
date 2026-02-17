<?php
require_once '../lib/auth.php';
require_once '../config/database.php';
require_once '../lib/functions.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? 0;

try {
    // Cek apakah barang sedang dipinjam
    $stmt = $pdo->prepare("SELECT id FROM transaksi WHERE barang_id = ? AND status = 'pinjam'");
    $stmt->execute([$id]);
    if ($stmt->fetch()) {
        flashMessage("Tidak bisa menghapus: barang sedang dipinjam.", "error");
    } else {
        $stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->execute([$id]);
        flashMessage("Barang berhasil dihapus.");
    }
} catch (Exception $e) {
    flashMessage("Gagal menghapus: " . $e->getMessage(), "error");
}

redirect('index.php');
?>