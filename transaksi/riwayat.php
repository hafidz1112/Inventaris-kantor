<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if (isAdmin()) {
    $stmt = $pdo->query("
        SELECT t.*, u.username, b.nama_barang, b.foto,
               CASE 
                   WHEN t.status = 'pinjam' AND DATE_ADD(t.tanggal_pinjam, INTERVAL 3 DAY) < NOW() THEN 'terlambat'
                   ELSE t.status
               END as status_akhir
        FROM transaksi t 
        JOIN users u ON t.user_id = u.id 
        JOIN barang b ON t.barang_id = b.id 
        ORDER BY t.tanggal_pinjam DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT t.*, u.username, b.nama_barang, b.foto,
               CASE 
                   WHEN t.status = 'pinjam' AND DATE_ADD(t.tanggal_pinjam, INTERVAL 3 DAY) < NOW() THEN 'terlambat'
                   ELSE t.status
               END as status_akhir
        FROM transaksi t 
        JOIN users u ON t.user_id = u.id 
        JOIN barang b ON t.barang_id = b.id 
        WHERE t.user_id = ?
        ORDER BY t.tanggal_pinjam DESC
    ");
    $stmt->execute([$user_id]);
}

$transaksi = $stmt->fetchAll();

$title = "Riwayat Transaksi";
include '../views/header.php';
?>

<style>
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 25px;
    }

    .page-title {
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    /* Foto Barang di Riwayat */
    .riwayat-foto {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 1rem;
    }

    /* Tabel Modern */
    .table-custom thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        border-bottom: 2px solid #eaedf2;
        padding: 15px;
        letter-spacing: 0.5px;
    }

    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #4a4a4a;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.95rem;
    }

    .table-custom tbody tr:hover {
        background-color: #fcfcfd;
    }

    /* Badge Status */
    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-pinjam {
        background-color: rgba(255, 193, 7, 0.15);
        color: #d39e00;
    }

    .badge-kembali {
        background-color: rgba(25, 135, 84, 0.15);
        color: #198754;
    }

    .badge-terlambat {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }

    .btn-return {
        border-radius: 6px;
        font-size: 0.85rem;
        padding: 6px 12px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .date-text {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .text-danger {
        color: #dc3545 !important;
        font-weight: bold;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-custom">
    <div class="mb-4 pb-2 border-bottom">
        <h3 class="page-title"><i class="fas fa-history me-2 text-primary"></i> Riwayat Peminjaman</h3>
        <p class="text-muted small mb-0">Daftar semua transaksi peminjaman dan pengembalian barang.</p>
    </div>

    <?php if (empty($transaksi)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-clipboard-list fa-4x text-muted opacity-25"></i>
            </div>
            <h5 class="text-muted">Belum ada riwayat transaksi.</h5>
            <p class="small text-muted">Silakan lakukan peminjaman barang terlebih dahulu.</p>
            <a href="pinjam.php" class="btn btn-primary btn-sm mt-2">Mulai Pinjam Barang</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">#</th>
                        <th class="text-center" width="10%">Foto</th>
                        <?php if (isAdmin()): ?>
                            <th width="15%">Anggota</th>
                        <?php endif; ?>
                        <th width="20%">Barang</th>
                        <th class="text-center" width="8%">Jumlah</th>
                        <th class="text-center" width="12%">Status</th>
                        <th width="12%">Tgl Pinjam</th>
                        <th width="12%">Tenggat Waktu</th>
                        <th width="12%">Tgl Kembali</th>
                        <th class="text-center" width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transaksi as $i => $t): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $i + 1 ?></td>
                        
                        <td class="text-center">
                            <?php if (!empty($t['foto']) && file_exists(__DIR__ . '/../uploads/' . $t['foto'])): ?>
                                <img src="/uploads/<?= escape($t['foto']) ?>" alt="Foto Barang" class="riwayat-foto">
                            <?php else: ?>
                                <div class="riwayat-foto">
                                    <i class="fas fa-box"></i>
                                </div>
                            <?php endif; ?>
                        </td>

                        <?php if (isAdmin()): ?>
                        <td>
                            <a href="detail_user.php?id=<?= $t['user_id'] ?>" class="fw-bold text-dark text-decoration-none">
                                <?= escape($t['username']) ?>
                            </a>
                        </td>
                        <?php endif; ?>
                        
                        <td>
                            <a href="detail.php?id=<?= $t['id'] ?>" class="fw-medium text-decoration-none">
                                <?= escape($t['nama_barang']) ?>
                            </a>
                        </td>
                        
                        <td class="text-center">
                            <span class="badge bg-light text-dark border"><?= (int)$t['jumlah'] ?> Unit</span>
                        </td>
                        
                        <td class="text-center">
                            <?php if ($t['status_akhir'] == 'terlambat'): ?>
                                <span class="badge badge-soft badge-terlambat">
                                    <i class="fas fa-exclamation-triangle"></i> Terlambat
                                </span>
                            <?php elseif ($t['status'] == 'pinjam'): ?>
                                <span class="badge badge-soft badge-pinjam">
                                    <i class="fas fa-clock"></i> Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="badge badge-soft badge-kembali">
                                    <i class="fas fa-check-circle"></i> Kembali
                                </span>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <div class="date-text"><i class="far fa-calendar-alt me-1"></i> <?= formatTanggal($t['tanggal_pinjam']) ?></div>
                        </td>
                        
                        <td>
                            <?php 
                            $tenggat = date('Y-m-d H:i:s', strtotime($t['tanggal_pinjam'] . ' +3 days'));
                            $is_terlambat = ($t['status'] == 'pinjam' && strtotime($tenggat) < time());
                            ?>
                            <div class="date-text <?= $is_terlambat ? 'text-danger' : '' ?>">
                                <?= formatTanggal($tenggat) ?>
                            </div>
                        </td>
                        
                        <td>
                            <?php if ($t['tanggal_kembali']): ?>
                                <div class="date-text text-success"><i class="far fa-calendar-check me-1"></i> <?= formatTanggal($t['tanggal_kembali']) ?></div>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        
                        <td class="text-center">
                            <?php if ($t['status'] == 'pinjam'): ?>
                                <a href="/transaksi/kembali.php?id=<?= $t['id'] ?>" class="btn btn-outline-success btn-return" title="Kembalikan Barang">
                                    <i class="fas fa-undo-alt me-1"></i> Kembalikan
                                </a>
                            <?php else: ?>
                                <span class="text-muted small"><i class="fas fa-lock"></i> Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/footer.php'; ?>