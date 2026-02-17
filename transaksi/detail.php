<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$id = (int)($_GET['id'] ?? 0);

// Ambil data transaksi
$stmt = $pdo->prepare("
    SELECT t.*, u.username, b.nama_barang, b.foto, b.kode_barang
    FROM transaksi t
    JOIN users u ON t.user_id = u.id
    JOIN barang b ON t.barang_id = b.id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    flashMessage("Transaksi tidak ditemukan.", "error");
    redirect('riwayat.php');
}

// Cek akses (kecuali admin)
if (!isAdmin() && $transaksi['user_id'] != $_SESSION['user_id']) {
    flashMessage("Akses ditolak.", "error");
    redirect('riwayat.php');
}

// Hitung status akhir
$tenggat = date('Y-m-d H:i:s', strtotime($transaksi['tanggal_pinjam'] . ' +3 days'));
$is_terlambat = ($transaksi['status'] == 'pinjam' && strtotime($tenggat) < time());
$status_akhir = $is_terlambat ? 'terlambat' : $transaksi['status'];

$title = "Detail Peminjaman";
include '../views/header.php';
?>

<style>
    .detail-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        padding: 30px;
        max-width: 800px;
        margin: 0 auto;
    }

    .detail-header {
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .barang-foto {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        margin: 0 auto 20px;
        display: block;
    }

    .info-row {
        display: flex;
        margin-bottom: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .info-label {
        width: 40%;
        font-weight: 600;
        color: #555;
    }

    .info-value {
        width: 60%;
        color: #333;
    }

    .badge-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-kembali {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-kembali:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
    }
</style>

<div class="detail-card">
    <div class="detail-header">
        <h3><i class="fas fa-info-circle me-2 text-primary"></i> Detail Peminjaman</h3>
        <p class="text-muted">Informasi lengkap transaksi #<?= $transaksi['id'] ?></p>
    </div>

    <!-- Foto Barang -->
    <div class="text-center mb-4">
        <?php if (!empty($transaksi['foto']) && file_exists(__DIR__ . '/../uploads/' . $transaksi['foto'])): ?>
            <img src="/uploads/<?= escape($transaksi['foto']) ?>" alt="Foto Barang" class="barang-foto">
        <?php else: ?>
            <div class="barang-foto bg-light d-flex align-items-center justify-content-center">
                <i class="fas fa-box fa-3x text-secondary"></i>
            </div>
        <?php endif; ?>
    </div>

    <!-- Status -->
    <div class="text-center mb-4">
        <?php if ($status_akhir == 'terlambat'): ?>
            <span class="badge-status bg-danger">
                <i class="fas fa-exclamation-triangle me-1"></i> TERLAMBAT
            </span>
        <?php elseif ($transaksi['status'] == 'pinjam'): ?>
            <span class="badge-status bg-warning">
                <i class="fas fa-clock me-1"></i> DIPINJAM
            </span>
        <?php else: ?>
            <span class="badge-status bg-success">
                <i class="fas fa-check-circle me-1"></i> DIKEMBALIKAN
            </span>
        <?php endif; ?>
    </div>

    <!-- Info Detail -->
    <div class="info-section">
        <?php if (isAdmin()): ?>
        <div class="info-row">
            <div class="info-label">Peminjam:</div>
            <div class="info-value"><?= escape($transaksi['username']) ?></div>
        </div>
        <?php endif; ?>

        <div class="info-row">
            <div class="info-label">Barang:</div>
            <div class="info-value">
                <strong><?= escape($transaksi['nama_barang']) ?></strong><br>
                <small class="text-muted">Kode: <?= escape($transaksi['kode_barang']) ?></small>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Jumlah:</div>
            <div class="info-value"><?= (int)$transaksi['jumlah'] ?> unit</div>
        </div>

        <div class="info-row">
            <div class="info-label">Tanggal Pinjam:</div>
            <div class="info-value"><?= formatTanggal($transaksi['tanggal_pinjam']) ?></div>
        </div>

        <div class="info-row">
            <div class="info-label">Tenggat Waktu:</div>
            <div class="info-value">
                <span class="<?= $is_terlambat ? 'text-danger fw-bold' : '' ?>">
                    <?= formatTanggal($tenggat) ?>
                </span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Tanggal Kembali:</div>
            <div class="info-value">
                <?= $transaksi['tanggal_kembali'] ? formatTanggal($transaksi['tanggal_kembali']) : '<span class="text-muted">-</span>' ?>
            </div>
        </div>
    </div>

    <!-- Aksi -->
    <div class="text-center mt-4">
        <?php if ($transaksi['status'] == 'pinjam'): ?>
            <a href="/transaksi/kembali.php?id=<?= $transaksi['id'] ?>" class="btn btn-kembali">
                <i class="fas fa-undo-alt me-2"></i> KEMBALIKAN BARANG
            </a>
        <?php endif; ?>
        <a href="riwayat.php" class="btn btn-outline-secondary mt-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
    </div>
</div>

<?php include '../views/footer.php'; ?>