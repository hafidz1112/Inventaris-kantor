<?php
require_once '../views/header.php';
require_once '../lib/auth.php';
require_once '../config/database.php';
require_login();

if (!is_admin()) {
    header('Location: /');
    exit;
}

$id = (int)$_GET['id'];
$anggota = $koneksi->query("SELECT * FROM anggota WHERE id = $id")->fetch_assoc();

if (!$anggota) {
    die("Anggota tidak ditemukan.");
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
        $stmt = $koneksi->prepare("UPDATE anggota SET nama = ?, no_anggota = ?, kelas_jabatan = ?, jenis_anggota = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama, $no_anggota, $kelas_jabatan, $jenis, $id);
        if ($stmt->execute()) {
            header('Location: /anggota/index.php');
            exit;
        } else {
            if ($koneksi->errno == 1062) {
                $error = "Nomor anggota sudah digunakan.";
            } else {
                $error = "Gagal update: " . $koneksi->error;
            }
        }
    }
}
?>

<?php include '../views/topnav.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-3">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-9">
            <h3>Edit Anggota</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($anggota['nama']) ?>">
                </div>
                <div class="mb-3">
                    <label>Nomor Anggota</label>
                    <input type="text" name="no_anggota" class="form-control" required value="<?= htmlspecialchars($anggota['no_anggota']) ?>">
                </div>
                <div class="mb-3">
                    <label>Kelas/Jabatan</label>
                    <input type="text" name="kelas_jabatan" class="form-control" value="<?= htmlspecialchars($anggota['kelas_jabatan']) ?>">
                </div>
                <div class="mb-3">
                    <label>Jenis Anggota</label>
                    <select name="jenis" class="form-control" required>
                        <option value="siswa" <?= $anggota['jenis_anggota'] == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                        <option value="guru" <?= $anggota['jenis_anggota'] == 'guru' ? 'selected' : '' ?>>Guru</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="/anggota/index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>