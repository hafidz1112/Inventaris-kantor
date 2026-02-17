<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    flashMessage("Barang tidak ditemukan.", "error");
    redirect('index.php');
}

$title = "Detail Barang - " . escape($barang['nama_barang']);
include '../views/header.php';
?>

<style>
    .card-detail {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 30px;
        max-width: 800px;
        margin: 0 auto;
    }

    .detail-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .barang-foto-large {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 2rem;
    }

    .barang-info h2 {
        margin: 0 0 10px 0;
        font-size: 1.6rem;
        color: #333;
    }

    .barang-info p {
        margin: 5px 0;
        color: #666;
    }

    .info-row {
        display: flex;
        margin: 15px 0;
    }

    .info-label {
        width: 180px;
        font-weight: 600;
        color: #555;
    }

    .info-value {
        color: #333;
        flex: 1;
    }

    .stok-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .stok-ada {
        background-color: #d4edda;
        color: #155724;
    }

    .stok-habis {
        background-color: #f8d7da;
        color: #721c24;
    }

    .btn-back {
        text-decoration: none;
        color: #6c757d;
        font-weight: 500;
        transition: color 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-back:hover { color: #343a40; }

    .action-buttons {
        margin-top: 25px;
        display: flex;
        gap: 10px;
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-detail">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="m-0 fw-bold text-dark"><i class="fas fa-info-circle me-2 text-primary"></i> Detail Barang</h3>
            <a href="index.php" class="btn-back mt-1">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
        <div class="action-buttons">
            <a href="edit.php?id=<?= $barang['id'] ?>" class="btn-action btn-outline-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="delete.php?id=<?= $barang['id'] ?>" class="btn-action btn-outline-danger" onclick="return confirm('Yakin hapus barang ini?')">
                <i class="fas fa-trash-alt"></i> Hapus
            </a>
        </div>
    </div>

    <div class="detail-header">
        <?php if (!empty($barang['foto']) && file_exists(__DIR__ . '/../uploads/' . $barang['foto'])): ?>
            <img src="/uploads/<?= escape($barang['foto']) ?>" alt="Foto Barang" class="barang-foto-large">
        <?php else: ?>
            <div class="barang-foto-large">
                <i class="fas fa-box-open"></i>
            </div>
        <?php endif; ?>

        <div class="barang-info">
            <h2><?= escape($barang['nama_barang']) ?></h2>
            <p><span class="badge bg-secondary"><?= escape($barang['kode_barang']) ?></span></p>
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">Stok Tersedia:</div>
        <div class="info-value">
            <span class="stok-badge <?= (int)$barang['stok'] > 0 ? 'stok-ada' : 'stok-habis' ?>">
                <?= (int)$barang['stok'] ?> unit
            </span>
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">Deskripsi:</div>
        <div class="info-value">
            <?php if (!empty($barang['deskripsi'])): ?>
                <?= nl2br(escape($barang['deskripsi'])) ?>
            <?php else: ?>
                <span class="text-muted">– Tidak ada deskripsi –</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">Ditambahkan:</div>
        <div class="info-value">
            <?= formatTanggalIndo($barang['created_at'] ?? date('Y-m-d H:i:s')) ?>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>