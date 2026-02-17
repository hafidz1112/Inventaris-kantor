<?php
require_once __DIR__ . '/init.php';
redirectIfNotLoggedIn();

// Ambil statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$anggota = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(stok) as total_stok, COUNT(*) as total_barang FROM barang");
$barang = $stmt->fetch();

// ✅ Gunakan tabel transaksi (bukan transaksi_master)
$stmt = $pdo->query("SELECT COUNT(*) as pinjam FROM transaksi WHERE status = 'pinjam'");
$trans_pinjam = $stmt->fetch()['pinjam'];

$title = "Dashboard Admin";
include 'views/header.php';
?>

<style>
    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 20px rgba(118, 75, 162, 0.2);
    }
    
    .welcome-banner h2 { margin-bottom: 0.5rem; font-weight: 700; }
    .welcome-banner p { opacity: 0.9; margin: 0; }

    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: none;
        transition: transform 0.3s ease;
        height: 100%;
        display: flex;
        align-items: center;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-right: 15px;
        flex-shrink: 0;
    }

    /* Warna Icon */
    .icon-purple { background-color: rgba(155, 89, 182, 0.1); color: #9b59b6; }
    .icon-blue { background-color: rgba(52, 152, 219, 0.1); color: #3498db; }
    .icon-green { background-color: rgba(46, 204, 113, 0.1); color: #2ecc71; }
    .icon-orange { background-color: rgba(230, 126, 34, 0.1); color: #e67e22; }

    .stat-info h3 { font-size: 1.8rem; font-weight: 700; margin: 0; color: #333; }
    .stat-info p { margin: 0; color: #888; font-size: 0.9rem; font-weight: 500; }

    /* Content Cards */
    .content-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        height: 100%;
    }

    .content-card .card-header {
        background: white;
        border-bottom: 1px solid #f0f0f0;
        padding: 20px;
        font-weight: 600;
        font-size: 1.1rem;
        color: #333;
        border-radius: 15px 15px 0 0;
    }

    .list-group-custom .list-group-item {
        border: none;
        border-bottom: 1px solid #f9f9f9;
        padding: 15px 20px;
    }
    
    .list-group-custom .list-group-item:last-child { border-bottom: none; }

    /* Status Badge */
    .status-badge {
        font-size: 0.75rem;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>

<div class="welcome-banner">
    <h2><i class="fas fa-chart-line me-2"></i> Dashboard Overview</h2>
    <p>Selamat datang kembali, <strong><?= escape($_SESSION['username']) ?></strong>! Berikut adalah ringkasan inventaris hari ini.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?= $anggota ?></h3>
                <p>Anggota Terdaftar</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-info">
                <h3><?= $barang['total_barang'] ?></h3>
                <p>Jenis Barang</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-info">
                <h3><?= $barang['total_stok'] ?></h3>
                <p>Total Unit Stok</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fas fa-hand-holding-box"></i>
            </div>
            <div class="stat-info">
                <h3><?= $trans_pinjam ?></h3>
                <p>Sedang Dipinjam</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card content-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-history me-2 text-primary"></i> Transaksi Terbaru</span>
                <a href="/transaksi/riwayat.php" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php
                // ✅ Query ke tabel transaksi (bukan master)
                $stmt = $pdo->query("
                    SELECT t.*, u.username, b.nama_barang 
                    FROM transaksi t 
                    JOIN users u ON t.user_id = u.id 
                    JOIN barang b ON t.barang_id = b.id 
                    ORDER BY t.tanggal_pinjam DESC 
                    LIMIT 5
                ");
                $trans = $stmt->fetchAll();
                if (empty($trans)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-clipboard-list fa-3x mb-3 text-light"></i><br>
                        Belum ada transaksi saat ini.
                    </div>
                <?php else: ?>
                <ul class="list-group list-group-custom list-group-flush">
                    <?php foreach ($trans as $t): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold text-dark"><?= escape($t['username']) ?></div>
                            <small class="text-muted">
                                Meminjam <span class="text-primary"><?= escape($t['nama_barang']) ?></span> (<?= (int)$t['jumlah'] ?> unit)
                            </small>
                            <div class="mt-1 text-muted" style="font-size: 0.75rem;">
                                <i class="far fa-clock me-1"></i> <?= formatTanggal($t['tanggal_pinjam']) ?>
                            </div>
                        </div>
                        <span class="badge status-badge bg-<?= $t['status'] == 'pinjam' ? 'warning bg-opacity-10 text-warning' : 'success bg-opacity-10 text-success' ?>">
                            <?= ucfirst($t['status']) ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card content-card">
            <div class="card-header">
                <i class="fas fa-check-circle me-2 text-success"></i> Stok Tersedia
            </div>
            <div class="card-body p-0">
                <?php
                $stmt = $pdo->query("SELECT nama_barang, stok FROM barang WHERE stok > 0 ORDER BY stok DESC LIMIT 5");
                $barang_tersedia = $stmt->fetchAll();
                if (empty($barang_tersedia)): ?>
                    <div class="p-4 text-center text-muted">
                        Stok kosong atau semua dipinjam.
                    </div>
                <?php else: ?>
                <ul class="list-group list-group-custom list-group-flush">
                    <?php foreach ($barang_tersedia as $b): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= escape($b['nama_barang']) ?>
                        <span class="badge bg-primary rounded-pill"><?= $b['stok'] ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>