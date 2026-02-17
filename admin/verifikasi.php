<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

// Pastikan hanya admin yang bisa akses
if (!isAdmin()) {
    flashMessage("Akses ditolak.", "error");
    redirect('../index.php');
}

// Ambil daftar user yang belum diverifikasi
$stmt = $pdo->query("SELECT * FROM users WHERE is_verified = 0 ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Proses verifikasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
    $stmt->execute([$user_id]);
    flashMessage("Akun berhasil diverifikasi dan aktif.");
    redirect('verifikasi.php');
}

$title = "Verifikasi Akun";
include '../views/header.php';
?>

<style>
    /* Container Utama */
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 30px;
        max-width: 900px;
        margin: 0 auto;
    }

    /* Item List User */
    .verification-item {
        background: #fff;
        border: 1px solid #f0f2f5;
        border-left: 4px solid #f39c12; /* Indikator Kuning (Pending) */
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .verification-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-color: #e2e6ea;
    }

    /* Avatar Inisial */
    .user-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        margin-right: 15px;
        flex-shrink: 0;
    }

    /* Info Text */
    .user-name {
        font-weight: 600;
        color: #333;
        font-size: 1.05rem;
        margin-bottom: 2px;
    }

    .user-meta {
        font-size: 0.85rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-meta i {
        color: #a0a0a0;
        margin-right: 5px;
    }

    /* Tombol Verifikasi (Gradient Hijau/Teal) */
    .btn-verify {
        background: linear-gradient(135deg, #42e695 0%, #3bb2b8 100%);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(66, 230, 149, 0.3);
        display: inline-flex;
        align-items: center;
    }

    .btn-verify:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(66, 230, 149, 0.4);
        color: white;
    }
    
    /* Tombol Kembali */
    .btn-back {
        text-decoration: none;
        color: #6c757d;
        font-weight: 500;
        transition: color 0.2s;
    }
    .btn-back:hover { color: #343a40; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h3 class="m-0 fw-bold text-dark">
                <i class="fas fa-user-check me-2 text-primary"></i> Verifikasi Akun
            </h3>
            <p class="text-muted small mb-0 mt-1">Daftar pengguna baru yang menunggu persetujuan.</p>
        </div>
        <a href="../index.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fas fa-<?= $flash['type'] == 'error' ? 'exclamation-triangle' : 'check-circle' ?> me-2"></i>
            <?= escape($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-clipboard-check fa-4x text-muted opacity-25"></i>
            </div>
            <h5 class="text-muted fw-bold">Semua Bersih!</h5>
            <p class="text-muted small">Tidak ada permintaan verifikasi akun saat ini.</p>
        </div>
    <?php else: ?>
        <div class="verification-list">
            <?php foreach ($users as $u): 
                // Ambil inisial nama untuk avatar
                $displayName = escape($u['username'] ?? $u['nama'] ?? 'User');
                $initial = strtoupper(substr($displayName, 0, 1));
            ?>
            <div class="verification-item">
                <div class="d-flex align-items-center">
                    <div class="user-avatar">
                        <?= $initial ?>
                    </div>
                    
                    <div>
                        <div class="user-name">
                            <?= $displayName ?> 
                            <span class="badge bg-warning text-dark ms-2" style="font-size: 0.65rem; vertical-align: middle;">PENDING</span>
                        </div>
                        <div class="user-meta mt-1">
                            <span><i class="fas fa-envelope"></i> <?= escape($u['email']) ?></span>
                            <span class="d-none d-md-inline">|</span>
                            <span><i class="far fa-calendar-alt"></i> Daftar: <?= formatTanggal($u['created_at']) ?></span>
                        </div>
                    </div>
                </div>

                <form method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                    <button type="submit" class="btn btn-verify" onclick="return confirm('Apakah Anda yakin ingin memverifikasi user ini?');">
                        <i class="fas fa-check-circle me-2"></i> SETUJUI & AKTIFKAN
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/footer.php'; ?>