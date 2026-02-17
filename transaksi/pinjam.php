<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

// Ambil user yang sedang login
$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) {
    flashMessage("Sesi tidak valid.", "error");
    redirect('riwayat.php');
}

// Cek verifikasi
if (!isAdmin()) {
    $stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    if ($stmt->fetchColumn() != '1') {
        flashMessage("Akun Anda belum diverifikasi oleh admin.", "error");
        redirect('riwayat.php');
    }
}

// Cek barang terlambat
$stmt = $pdo->prepare("
    SELECT id FROM transaksi 
    WHERE user_id = ? AND status = 'pinjam' AND tanggal_jatuh_tempo < NOW()
");
$stmt->execute([$user_id]);
if ($stmt->fetch()) {
    flashMessage("Anda memiliki barang yang terlambat dikembalikan.", "error");
    redirect('riwayat.php');
}

// Ambil daftar barang
$barang = $pdo->query("SELECT id, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang_list = $_POST['barang'] ?? [];
    
    if (empty($barang_list)) {
        flashMessage("Pilih minimal satu barang.", "error");
    } else {
        try {
            // Validasi stok untuk semua barang
            foreach ($barang_list as $item) {
                $barang_id = (int)($item['id'] ?? 0);
                $jumlah = (int)($item['jumlah'] ?? 0);
                
                if ($barang_id <= 0 || $jumlah <= 0) {
                    throw new Exception("Data barang tidak valid.");
                }
                
                $stmt = $pdo->prepare("SELECT stok FROM barang WHERE id = ?");
                $stmt->execute([$barang_id]);
                $stok = (int)$stmt->fetchColumn();
                if ($jumlah > $stok) {
                    throw new Exception("Stok '" . $barang[$barang_id - 1]['nama_barang'] . "' tidak mencukupi.");
                }
            }
            
            // Proses peminjaman untuk setiap barang
            foreach ($barang_list as $item) {
                $barang_id = (int)$item['id'];
                $jumlah = (int)$item['jumlah'];
                
                // Kurangi stok
                $stmt = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ?");
                $stmt->execute([$jumlah, $barang_id]);

                // Hitung jatuh tempo 3 hari
                $tanggal_jatuh_tempo = date('Y-m-d H:i:s', strtotime('+3 days'));

                // Simpan transaksi
                $stmt = $pdo->prepare("
                    INSERT INTO transaksi (user_id, barang_id, jumlah, tanggal_jatuh_tempo, status)
                    VALUES (?, ?, ?, ?, 'pinjam')
                ");
                $stmt->execute([$user_id, $barang_id, $jumlah, $tanggal_jatuh_tempo]);
            }
            
            flashMessage("Barang berhasil dipinjam. Batas pengembalian: 3 hari.");
            redirect('riwayat.php');
            
        } catch (Exception $e) {
            flashMessage("Gagal memproses peminjaman: " . $e->getMessage(), "error");
        }
    }
}

$title = "Pinjam Barang";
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
        max-width: 800px;
        margin: 0 auto;
    }

    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        width: 100%;
        margin-top: 10px;
    }

    .item-row {
        margin-bottom: 15px;
        padding: 15px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
    }
</style>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h3 class="m-0 fw-bold text-dark"><i class="fas fa-cart-plus me-2 text-primary"></i> Form Peminjaman</h3>
        <a href="riwayat.php" class="btn btn-secondary">← Kembali</a>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <form method="POST" id="pinjamForm">
        <div class="mb-4">
            <label class="form-label">Nama Peminjam</label>
            <input type="text" value="<?= escape($_SESSION['username']) ?>" class="form-control" readonly>
        </div>

        <div id="barangContainer">
            <!-- Barang pertama -->
            <div class="item-row">
                <div class="row">
                    <div class="col-md-8 mb-2">
                        <select name="barang[0][id]" class="form-select" required>
                            <option value="">Pilih Barang</option>
                            <?php foreach ($barang as $b): ?>
                                <option value="<?= $b['id'] ?>" data-stok="<?= $b['stok'] ?>">
                                    <?= escape($b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="barang[0][jumlah]" class="form-control" min="1" placeholder="Jumlah" required>
                    </div>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-outline-primary mt-2" onclick="addBarang()">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>

        <div class="mt-4">
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-paper-plane me-2"></i> PROSES PEMINJAMAN
            </button>
        </div>
    </form>
</div>

<script>
let barangIndex = 1;
function addBarang() {
    const container = document.getElementById('barangContainer');
    const newDiv = document.createElement('div');
    newDiv.className = 'item-row';
    newDiv.innerHTML = `
        <div class="row">
            <div class="col-md-8 mb-2">
                <select name="barang[${barangIndex}][id]" class="form-select" required>
                    <option value="">Pilih Barang</option>
                    <?php foreach ($barang as $b): ?>
                        <option value="<?= $b['id'] ?>" data-stok="<?= $b['stok'] ?>">
                            <?= addslashes($b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="barang[${barangIndex}][jumlah]" class="form-control" min="1" placeholder="Jumlah" required>
            </div>
        </div>
    `;
    container.appendChild(newDiv);
    barangIndex++;
}
</script>

<?php include '../views/footer.php'; ?>