<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$stmt = $pdo->query("SELECT * FROM barang ORDER BY nama_barang");
$barang = $stmt->fetchAll();

$title = "Kelola Barang";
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

    /* Tombol Utama Gradient */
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

    /* Foto Barang */
    .barang-foto {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 1.2rem;
        transition: transform 0.2s;
    }

    .barang-foto:hover {
        transform: scale(1.1);
        z-index: 10;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* Styling Khusus Kolom */
    .code-badge {
        font-family: 'Courier New', monospace;
        background-color: #f1f3f5;
        color: #495057;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1px solid #e9ecef;
    }

    .stock-number {
        font-weight: 700;
        font-size: 1rem;
        color: #2c3e50;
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
        font-size: 0.9rem;
    }

    .btn-action i {
        font-size: 0.9rem;
    }
</style>

<!-- Perbaiki link CDN (hapus spasi di akhir) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Daftar Barang Inventaris</h3>
            <p class="text-muted small mb-0">Manajemen stok dan aset kantor</p>
        </div>
        <a href="add.php" class="btn btn-add">
            <i class="fas fa-plus me-2"></i>Tambah Barang
        </a>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 10px;">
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
                    <th width="12%" class="text-center">Foto</th>
                    <th width="18%">Kode</th>
                    <th width="35%">Nama Barang</th>
                    <th width="15%" class="text-center">Stok</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barang as $i => $b): ?>
                <tr>
                    <td class="text-center fw-bold text-muted"><?= $i + 1 ?></td>
                    <td class="text-center">
                        <?php if (!empty($b['foto']) && file_exists(__DIR__ . '/../uploads/' . $b['foto'])): ?>
                            <img src="/uploads/<?= escape($b['foto']) ?>" alt="Foto" class="barang-foto">
                        <?php else: ?>
                            <div class="barang-foto">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="code-badge"><?= escape($b['kode_barang']) ?></span>
                    </td>
                    <td>
                        <div class="fw-bold"><?= escape($b['nama_barang']) ?></div>
                    </td>
                    <td class="text-center">
                        <span class="stock-number <?= (int)$b['stok'] === 0 ? 'text-danger' : '' ?>">
                            <?= (int)$b['stok'] ?>
                        </span>
                        <span class="text-muted small ms-1">unit</span>
                    </td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-info btn-action" title="Detail Barang">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="edit.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-warning btn-action ms-1" title="Edit Barang">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger btn-action ms-1" onclick="return confirm('Yakin hapus barang ini?')" title="Hapus Barang">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if(empty($barang)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 text-secondary opacity-50"></i><br>
                            Belum ada data barang.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../views/footer.php'; ?>