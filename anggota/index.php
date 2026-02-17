<?php
require_once __DIR__ . '/../init.php';

require_login();

if (!is_admin()) {
    header('Location: /');
    exit;
}

$result = $koneksi->query("SELECT * FROM anggota ORDER BY nama");
?>

<?php include '../views/topnav.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-3">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Data Anggota</h3>
                <a href="add.php" class="btn btn-warning">Tambah Anggota</a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>No Anggota</th>
                            <th>Kelas/Jabatan</th>
                            <th>Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['no_anggota']) ?></td>
                            <td><?= htmlspecialchars($row['kelas_jabatan']) ?></td>
                            <td><?= ucfirst($row['jenis_anggota']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>