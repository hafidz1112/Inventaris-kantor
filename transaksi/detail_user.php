<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$user_id = (int)($_GET['id'] ?? 0);

if (!$user_id) {
    flashMessage("User tidak ditemukan.", "error");
    redirect('riwayat.php');
}

// Cek akses: hanya admin atau pemilik akun
if (!isAdmin() && $user_id != $_SESSION['user_id']) {
    flashMessage("Akses ditolak.", "error");
    redirect('riwayat.php');
}

// Ambil data user
$stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$username = $stmt->fetchColumn();
if (!$username) {
    flashMessage("User tidak ditemukan.", "error");
    redirect('riwayat.php');
}

// Ambil semua transaksi user
$stmt = $pdo->prepare("
    SELECT t.*, b.nama_barang, b.foto, b.kode_barang,
           CASE 
               WHEN t.status = 'pinjam' AND DATE_ADD(t.tanggal_pinjam, INTERVAL 3 DAY) < NOW() THEN 'terlambat'
               ELSE t.status
           END as status_akhir
    FROM transaksi t
    JOIN barang b ON t.barang_id = b.id
    WHERE t.user_id = ?
    ORDER BY t.tanggal_pinjam DESC
");
$stmt->execute([$user_id]);
$transaksi_list = $stmt->fetchAll();

$title = "Detail Peminjaman - " . $username;
include '../views/header.php';
?>

<style>
    /* Card Container Utama */
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden;
        max-width: 1000px; /* Lebar diperbesar sedikit untuk Grid */
        margin: 0 auto;
    }

    /* Header Profile */
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 20px;
        text-align: center;
        color: white;
    }

    .profile-avatar {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 10px;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    /* ITEM CARD (GRID STYLE) */
    .item-card {
        background: #fff;
        border: 1px solid #f0f2f5;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%; /* Agar tinggi kartu sama rata */
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .item-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: #667eea;
    }

    /* Gambar di atas */
    .card-img-top-wrapper {
        height: 160px; /* Tinggi gambar fix */
        width: 100%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-bottom: 1px solid #f0f0f0;
    }

    .card-img-top {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Badge Status (Floating di atas gambar) */
    .status-badge-float {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        backdrop-filter: blur(2px);
    }
    .badge-pinjam { background: rgba(255, 255, 255, 0.9); color: #d39e00; border: 1px solid #ffeeba; }
    .badge-telat  { background: rgba(220, 53, 69, 0.9); color: white; border: 1px solid #dc3545; }
    .badge-kembali{ background: rgba(25, 135, 84, 0.9); color: white; border: 1px solid #198754; }

    /* Body Kartu */
    .item-body {
        padding: 15px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .item-title {
        font-weight: 700;
        color: #333;
        font-size: 1rem;
        margin-bottom: 5px;
        line-height: 1.4;
    }

    .item-code {
        font-family: 'Courier New', monospace;
        font-size: 0.8rem;
        color: #6c757d;
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 10px;
    }

    /* Info List Kecil */
    .info-list {
        margin-top: auto; /* Dorong ke bawah */
        font-size: 0.85rem;
        border-top: 1px dashed #eee;
        padding-top: 10px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4px;
        color: #555;
    }

    .text-val { font-weight: 600; }
    
    .btn-back-custom {
        display: inline-flex;
        align-items: center;
        color: #6c757d;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }
    .btn-back-custom:hover { color: #343a40; }
</style>

<div class="container" style="max-width: 1000px;">
    <a href="riwayat.php" class="btn-back-custom mb-3">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat
    </a>
</div>

<div class="card-custom">
    <div class="profile-header">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="profile-name fs-4 fw-bold"><?= escape($username) ?></div>
        <div class="small opacity-75">Detail Riwayat Peminjaman Barang</div>
    </div>

    <div class="p-4">
        <?php if (empty($transaksi_list)): ?>
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted opacity-25 mb-3"></i>
                <h5 class="text-muted">Belum ada riwayat transaksi.</h5>
            </div>
        <?php else: ?>
            
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                
                <?php foreach ($transaksi_list as $t): ?>
                <div class="col">
                    <div class="item-card">
                        
                        <?php if ($t['status_akhir'] == 'terlambat'): ?>
                            <div class="status-badge-float badge-telat">Terlambat</div>
                        <?php elseif ($t['status'] == 'pinjam'): ?>
                            <div class="status-badge-float badge-pinjam"><i class="fas fa-clock"></i> Pinjam</div>
                        <?php else: ?>
                            <div class="status-badge-float badge-kembali"><i class="fas fa-check"></i> Selesai</div>
                        <?php endif; ?>

                        <div class="card-img-top-wrapper">
                            <?php if (!empty($t['foto']) && file_exists(__DIR__ . '/../uploads/' . $t['foto'])): ?>
                                <img src="/uploads/<?= escape($t['foto']) ?>" alt="Foto" class="card-img-top">
                            <?php else: ?>
                                <i class="fas fa-box fa-3x text-muted opacity-25"></i>
                            <?php endif; ?>
                        </div>

                        <div class="item-body">
                            <div class="item-title"><?= escape($t['nama_barang']) ?></div>
                            <div><span class="item-code"><?= escape($t['kode_barang']) ?></span></div>

                            <div class="info-list">
                                <div class="info-row">
                                    <span>Jumlah</span>
                                    <span class="text-val"><?= (int)$t['jumlah'] ?> Unit</span>
                                </div>
                                <div class="info-row">
                                    <span>Tgl Pinjam</span>
                                    <span class="text-val"><?= formatTanggal($t['tanggal_pinjam']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span>Tenggat</span>
                                    <span class="text-val <?= ($t['status_akhir'] == 'terlambat') ? 'text-danger' : '' ?>">
                                        <?= formatTanggal(date('Y-m-d H:i:s', strtotime($t['tanggal_pinjam'] . ' +3 days'))) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div> <?php endif; ?>
    </div>
</div>

<?php include '../views/footer.php'; ?>