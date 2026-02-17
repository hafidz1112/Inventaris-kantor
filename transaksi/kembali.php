<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$id = (int)($_GET['id'] ?? 0);

// Cek kepemilikan
if (!isAdmin()) {
    $stmt = $pdo->prepare("SELECT user_id FROM transaksi WHERE id = ?");
    $stmt->execute([$id]);
    $user_id = $stmt->fetchColumn();
    if ($user_id != $_SESSION['user_id']) {
        flashMessage("Akses ditolak.", "error");
        redirect('riwayat.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data transaksi
        $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
        $stmt->execute([$id]);
        $t = $stmt->fetch();
        
        if (!$t || $t['status'] != 'pinjam') {
            throw new Exception("Transaksi tidak valid.");
        }

        // Kembalikan stok
        $stmt = $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
        $stmt->execute([$t['jumlah'], $t['barang_id']]);

        // Update transaksi
        $stmt = $pdo->prepare("UPDATE transaksi SET status = 'kembali', tanggal_kembali = NOW() WHERE id = ?");
        $stmt->execute([$id]);

        flashMessage("Barang berhasil dikembalikan.");
        redirect('riwayat.php');
    } catch (Exception $e) {
        flashMessage("Gagal mengembalikan: " . $e->getMessage(), "error");
    }
}

// Ambil data untuk konfirmasi
$stmt = $pdo->prepare("
    SELECT t.*, b.nama_barang 
    FROM transaksi t 
    JOIN barang b ON t.barang_id = b.id 
    WHERE t.id = ?
");
$stmt->execute([$id]);
$t = $stmt->fetch();

if (!$t || $t['status'] != 'pinjam') {
    flashMessage("Transaksi tidak ditemukan.", "error");
    redirect('riwayat.php');
}

$title = "Kembalikan Barang";
include '../views/header.php';
?>

<div class="card-custom">
    <h3><i class="fas fa-undo-alt me-2"></i> Konfirmasi Pengembalian</h3>
    
    <div class="alert alert-warning mt-3">
        <p><strong>Anda akan mengembalikan:</strong></p>
        <p>• Barang: <strong><?= escape($t['nama_barang']) ?></strong></p>
        <p>• Jumlah: <strong><?= $t['jumlah'] ?> unit</strong></p>
    </div>
    
    <form method="POST">
        <button type="submit" class="btn btn-success">
            <i class="fas fa-check-circle me-2"></i> YA, KEMBALIKAN
        </button>
        <a href="riwayat.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../views/footer.php'; ?>