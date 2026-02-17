<?php
require_once '../lib/auth.php';
require_once '../config/database.php';
require_once '../lib/functions.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_barang'] ?? '');
    $kode = trim($_POST['kode_barang'] ?? '');
    $stok = (int)($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($nama) || empty($kode)) {
        flashMessage("Nama dan kode barang wajib diisi.", "error");
    } else {
        try {
            // Cek duplikat kode
            $stmt = $pdo->prepare("SELECT id FROM barang WHERE kode_barang = ?");
            $stmt->execute([$kode]);
            if ($stmt->fetch()) {
                flashMessage("Kode barang sudah digunakan.", "error");
            } else {
                $foto = null;

                // Proses upload foto jika ada
                if (!empty($_FILES['foto']['name'])) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed)) {
                        if ($_FILES['foto']['size'] <= 2 * 1024 * 1024) { // max 2MB
                            $foto = uniqid('barang_') . '.' . $ext;
                            $target = __DIR__ . '/../uploads/' . $foto;
                            
                            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                                flashMessage("Gagal menyimpan gambar.", "error");
                                $foto = null;
                            }
                        } else {
                            flashMessage("Ukuran gambar maksimal 2MB.", "error");
                        }
                    } else {
                        flashMessage("Format gambar hanya JPG, JPEG, PNG, atau GIF.", "error");
                    }
                }

                // Simpan ke database
                $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, kode_barang, stok, deskripsi, foto) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nama, $kode, $stok, $deskripsi, $foto]);

                flashMessage("Barang berhasil ditambahkan.");
                redirect('index.php');
            }
        } catch (Exception $e) {
            // Jika gagal, hapus file yang sudah diupload
            if (!empty($foto) && file_exists(__DIR__ . '/../uploads/' . $foto)) {
                unlink(__DIR__ . '/../uploads/' . $foto);
            }
            flashMessage("Gagal menambahkan: " . $e->getMessage(), "error");
        }
    }
}

$title = "Tambah Barang";
include '../views/header.php';
?>

<style>
    /* Card Container */
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 30px;
        max-width: 700px;
        margin: 0 auto;
    }

    .form-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 25px;
        padding-bottom: 15px;
    }

    /* Input Styling */
    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #667eea;
        border-radius: 8px 0 0 8px;
        width: 45px;
        justify-content: center;
    }

    .form-control, .form-control-file {
        border-radius: 0 8px 8px 0;
        padding: 10px 15px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    /* Tombol Simpan Gradient */
    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
        width: 100%;
        margin-top: 10px;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(118, 75, 162, 0.4);
        color: white;
    }

    .btn-back {
        text-decoration: none;
        color: #6c757d;
        font-weight: 500;
        font-size: 0.9rem;
        transition: color 0.2s;
    }
    .btn-back:hover { color: #343a40; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h3 class="m-0 fw-bold text-dark" style="font-size: 1.5rem;">
            <i class="fas fa-box-open me-2 text-primary"></i> Tambah Barang
        </h3>
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fas fa-<?= $flash['type'] == 'error' ? 'exclamation-circle' : 'check-circle' ?> me-2"></i>
            <?= escape($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- ⚠️ PERHATIKAN: enctype="multipart/form-data" WAJIB ADA -->
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-box"></i></span>
                <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop Acer Aspire 5" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Barang</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                    <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: INV-2024-001" required>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Awal</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                    <input type="number" name="stok" class="form-control" min="0" value="0">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Barang <span class="text-muted fw-normal small">(Opsional, max 2MB)</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-image"></i></span>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi <span class="text-muted fw-normal small">(Opsional)</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Masukkan spesifikasi atau keterangan tambahan..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-save">
            <i class="fas fa-save me-2"></i> SIMPAN BARANG
        </button>
    </form>
</div>

<?php include '../views/footer.php'; ?>