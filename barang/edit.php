<?php
require_once '../lib/auth.php';
require_once '../config/database.php';
require_once '../lib/functions.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$b = $stmt->fetch();

if (!$b) {
    flashMessage("Barang tidak ditemukan.", "error");
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_barang'] ?? '');
    $kode = trim($_POST['kode_barang'] ?? '');
    $stok = (int)($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($nama) || empty($kode)) {
        flashMessage("Nama dan kode barang wajib diisi.", "error");
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM barang WHERE kode_barang = ? AND id != ?");
            $stmt->execute([$kode, $id]);
            if ($stmt->fetch()) {
                flashMessage("Kode barang sudah digunakan oleh barang lain.", "error");
            } else {
                $foto_baru = $b['foto']; // pertahankan foto lama jika tidak diubah

                // Proses upload foto baru
                if (!empty($_FILES['foto']['name'])) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed)) {
                        if ($_FILES['foto']['size'] <= 2 * 1024 * 1024) { // max 2MB
                            $foto_baru = uniqid('barang_') . '.' . $ext;
                            $target = __DIR__ . '/../uploads/' . $foto_baru;
                            
                            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                                flashMessage("Gagal menyimpan gambar baru.", "error");
                                $foto_baru = $b['foto']; // kembalikan ke foto lama
                            } else {
                                // Hapus foto lama jika ada
                                if (!empty($b['foto']) && file_exists(__DIR__ . '/../uploads/' . $b['foto'])) {
                                    unlink(__DIR__ . '/../uploads/' . $b['foto']);
                                }
                            }
                        } else {
                            flashMessage("Ukuran gambar maksimal 2MB.", "error");
                        }
                    } else {
                        flashMessage("Format gambar hanya JPG, JPEG, PNG, atau GIF.", "error");
                    }
                }

                // Update data
                $stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, kode_barang = ?, stok = ?, deskripsi = ?, foto = ? WHERE id = ?");
                $stmt->execute([$nama, $kode, $stok, $deskripsi, $foto_baru, $id]);
                flashMessage("Barang berhasil diperbarui.");
                redirect('index.php');
            }
        } catch (Exception $e) {
            flashMessage("Gagal memperbarui: " . $e->getMessage(), "error");
        }
    }
}

$title = "Edit Barang";
include '../views/header.php';
?>

<style>
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 30px;
        max-width: 700px;
        margin: 0 auto;
    }

    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #764ba2;
        border-radius: 8px 0 0 8px;
        width: 45px;
        justify-content: center;
    }

    .form-control, .form-control-file {
        border-radius: 0 8px 8px 0;
        padding: 10px 15px;
        border: 1; solid #dee2e6;
    }

    .form-control:focus {
        border-color: #764ba2;
        box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.15);
    }

    /* Preview Foto */
    .foto-preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        margin-top: 8px;
    }

    .btn-update {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        width: 100%;
        margin-top: 15px;
        transition: all 0.3s;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(253, 160, 133, 0.4);
        color: white;
        background: linear-gradient(135deg, #fce38a 0%, #f38181 100%);
    }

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
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h3 class="m-0 fw-bold text-dark"><i class="fas fa-edit me-2 text-warning"></i> Edit Barang</h3>
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- ⚠️ enctype="multipart/form-data" WAJIB -->
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-box"></i></span>
                <input type="text" name="nama_barang" class="form-control" value="<?= escape($b['nama_barang']) ?>" placeholder="Contoh: Laptop Asus" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Barang</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                    <input type="text" name="kode_barang" class="form-control" value="<?= escape($b['kode_barang']) ?>" placeholder="INV-001" required>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Saat Ini</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                    <input type="number" name="stok" class="form-control" min="0" value="<?= (int)$b['stok'] ?>">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Barang (Opsional)</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-image"></i></span>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti foto.</div>
            
            <!-- Preview foto saat ini -->
            <?php if (!empty($b['foto']) && file_exists(__DIR__ . '/../uploads/' . $b['foto'])): ?>
                <div class="mt-2">
                    <small class="text-muted">Foto saat ini:</small><br>
                    <img src="/uploads/<?= escape($b['foto']) ?>" alt="Foto saat ini" class="foto-preview">
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi / Spesifikasi</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tambahkan detail barang..."><?= escape($b['deskripsi']) ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-update">
            <i class="fas fa-save me-2"></i> PERBARUI DATA
        </button>
    </form>
</div>

<?php include '../views/footer.php'; ?>