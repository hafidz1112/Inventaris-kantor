<?php
require_once '../views/header.php';
require_once '../lib/auth.php';
require_once '../config/database.php';
require_login();

if (!is_admin()) {
    header('Location: /');
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $koneksi->prepare("SELECT * FROM anggota WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header('Location: /anggota/index.php');
    exit;
}

$error = '';

if ($_POST) {
    $nama = trim($_POST['nama']);
    $no_anggota = trim(strtoupper($_POST['no_anggota']));
    $kelas_jabatan = trim($_POST['kelas_jabatan']);
    $jenis = $_POST['jenis'];

    if (empty($nama) || empty($no_anggota) || empty($jenis)) {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek duplicate no_anggota kecuali punya sendiri
        $cek = $koneksi->prepare("SELECT id FROM anggota WHERE no_anggota = ? AND id != ?");
        $cek->bind_param("si", $no_anggota, $id);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = "Nomor anggota sudah digunakan orang lain.";
        } else {
            $stmt = $koneksi->prepare("UPDATE anggota SET nama=?, no_anggota=?, kelas_jabatan=?, jenis_anggota=? WHERE id=?");
            $stmt->bind_param("ssssi", $nama, $no_anggota, $kelas_jabatan, $jenis, $id);
            
            if ($stmt->execute()) {
                header('Location: /anggota/index.php');
                exit;
            } else {
                $error = "Gagal menyimpan: " . $koneksi->error;
            }
        }
    }
}
?>

<?php include '../views/topnav.php'; ?>

<style>
    /* Card Container */
    .card-custom {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
        padding: 30px;
        margin-bottom: 2rem;
    }

    .form-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 25px;
        padding-bottom: 15px;
    }

    .form-header h3 {
        font-weight: 600;
        color: #333;
        margin: 0;
        font-size: 1.5rem;
    }

    /* Input Styling */
    .form-label {
        font-weight: 500;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .input-group-text {
        background-color: #ffff; 
        border: 1px solid #dee2e6;
        color: #f39c12; /* Warna ikon Oranye untuk Edit */
        border-radius: 8px 0 0 8px;
        width: 45px;
        justify-content: center;
        background-color: #fffbf2; /* Background kuning sangat muda */
    }

    .form-control, .form-select {
        border-radius: 0 8px 8px 0;
        padding: 10px 15px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #f39c12;
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.15);
    }

    /* Tombol Update Gradient (Oranye/Emas) */
    .btn-update {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        border: none;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(253, 160, 133, 0.3);
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(253, 160, 133, 0.4);
        color: white;
        background: linear-gradient(135deg, #fce38a 0%, #f38181 100%);
    }

    /* Tombol Batal */
    .btn-cancel {
        background-color: transparent;
        border: 1px solid #dee2e6;
        color: #6c757d;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        margin-left: 10px;
    }

    .btn-cancel:hover {
        background-color: #f8f9fa;
        color: #343a40;
        border-color: #caced1;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-3">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>
        
        <div class="col-md-9">
            <div class="card-custom">
                <div class="form-header d-flex justify-content-between align-items-center">
                    <h3><i class="fas fa-user-edit me-2 text-warning"></i> Edit Data Anggota</h3>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nomor Anggota</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            <input type="text" name="no_anggota" class="form-control" value="<?= htmlspecialchars($data['no_anggota']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Kelas / Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                <input type="text" name="kelas_jabatan" class="form-control" value="<?= htmlspecialchars($data['kelas_jabatan']) ?>">
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Jenis Anggota</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-users-cog"></i></span>
                                <select name="jenis" class="form-select" required>
                                    <option value="siswa" <?= $data['jenis_anggota'] == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                                    <option value="guru" <?= $data['jenis_anggota'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-sync-alt me-2"></i> Perbarui Data
                        </button>
                        <a href="/anggota/index.php" class="btn btn-cancel">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>