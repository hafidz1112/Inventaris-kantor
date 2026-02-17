<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

// ✅ Ambil is_verified
$stmt = $pdo->query("SELECT id, username, email, role, created_at, is_verified FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

$title = "Kelola Anggota";
include '../views/header.php';
?>

<style>
    /* Card Container */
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

    /* Tombol Utama (Gradient Ungu) */
    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(118, 75, 162, 0.4);
        color: white;
    }

    /* Styling Tabel */
    .table-custom {
        margin-top: 1rem;
    }
    
    .table-custom thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        border-bottom: 2px solid #eaedf2;
        padding: 15px;
        border-top: none;
    }

    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        color: #4a4a4a;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-custom tbody tr:hover {
        background-color: #fcfcfd;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badges */
    .badge-role {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.75rem;
    }
    
    .badge-verified {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.75rem;
    }
    
    /* Tombol Aksi Kecil */
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Daftar Anggota</h3>
            <p class="text-muted small mb-0">Kelola data pengguna sistem</p>
        </div>
        <a href="add.php" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>Tambah Anggota
        </a>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 10px;">
            <i class="fas fa-<?= $flash['type'] == 'error' ? 'exclamation-circle' : 'check-circle' ?> me-2"></i>
            <?= escape($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-custom table-hover">
            <thead>
                <tr>
                    <th width="5%" class="text-center">#</th>
                    <th width="20%">Username</th>
                    <th width="25%">Email</th>
                    <th width="12%" class="text-center">Role</th>
                    <th width="15%" class="text-center">Status</th> <!-- Kolom baru -->
                    <th width="15%">Tanggal Daftar</th>
                    <th width="8%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $user): ?>
                <tr>
                    <td class="text-center fw-bold text-muted"><?= $i + 1 ?></td>
                    <td>
                        <div class="fw-bold"><?= escape($user['username']) ?></div>
                    </td>
                    <td>
                        <span class="text-muted"><i class="far fa-envelope me-1"></i> <?= escape($user['email']) ?></span>
                    </td>
                    <td class="text-center">
                        <?php if ($user['role'] == 'admin'): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary badge-role">
                                <i class="fas fa-shield-alt me-1"></i> Admin
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary badge-role">
                                <i class="fas fa-user me-1"></i> User
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($user['is_verified']): ?>
                            <span class="badge bg-success bg-opacity-10 text-success badge-verified">
                                <i class="fas fa-check-circle me-1"></i> Diverifikasi
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning bg-opacity-10 text-warning badge-verified">
                                <i class="fas fa-clock me-1"></i> Menunggu
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small">
                        <i class="far fa-calendar-alt me-1"></i> <?= formatTanggal($user['created_at']) ?>
                    </td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger btn-action ms-1" onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-users-slash fa-3x mb-3"></i><br>
                            Belum ada data anggota.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>