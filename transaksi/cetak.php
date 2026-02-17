<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

if (!isAdmin()) {
    flashMessage("Akses ditolak.", "error");
    redirect('riwayat.php');
}

// Ambil semua transaksi
$stmt = $pdo->query("
    SELECT t.*, u.username, b.nama_barang, b.kode_barang, b.foto
    FROM transaksi t
    JOIN users u ON t.user_id = u.id
    JOIN barang b ON t.barang_id = b.id
    ORDER BY t.tanggal_pinjam DESC
");
$transaksi = $stmt->fetchAll();

// Judul laporan
$title = "Laporan Riwayat Transaksi";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= escape($title) ?> - <?= date('d M Y') ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #fff;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #343a40;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #343a40;
        }
        .header p {
            margin: 5px 0 0;
            color: #6c757d;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .foto-cell {
            width: 50px;
            text-align: center;
        }
        .foto-cell img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .no-foto {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 4px;
            color: #adb5bd;
            font-size: 16px;
        }
        .status-pinjam {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
        }
        .status-kembali {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN RIWAYAT TRANSAKSI</h1>
    <p>Sistem Inventaris Kantor • <?= date('d F Y') ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th class="foto-cell">Foto</th>
            <th>Anggota</th>
            <th>Barang</th>
            <th>Kode</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($transaksi)): ?>
            <tr>
                <td colspan="9" style="text-align: center; color: #6c757d;">Tidak ada data transaksi.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($transaksi as $i => $t): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td class="foto-cell">
                    <?php if (!empty($t['foto']) && file_exists(__DIR__ . '/../uploads/' . $t['foto'])): ?>
                        <img src="<?= __DIR__ . '/../uploads/' . $t['foto'] ?>" alt="Foto">
                    <?php else: ?>
                        <div class="no-foto"><i class="fas fa-box"></i></div>
                    <?php endif; ?>
                </td>
                <td><?= escape($t['username']) ?></td>
                <td><?= escape($t['nama_barang']) ?></td>
                <td><?= escape($t['kode_barang']) ?></td>
                <td><?= (int)$t['jumlah'] ?></td>
                <td>
                    <?php if ($t['status'] == 'pinjam'): ?>
                        <span class="status-pinjam">Dipinjam</span>
                    <?php else: ?>
                        <span class="status-kembali">Kembali</span>
                    <?php endif; ?>
                </td>
                <td><?= formatTanggal($t['tanggal_pinjam']) ?></td>
                <td><?= $t['tanggal_kembali'] ? formatTanggal($t['tanggal_kembali']) : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="no-print" style="margin-top: 30px; text-align: center;">
    <button onclick="window.print()" style="
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
    ">
        <i class="fas fa-print me-2"></i>Cetak Laporan
    </button>
    <a href="riwayat.php" style="
        display: inline-block;
        margin-left: 15px;
        color: #6c757d;
        text-decoration: none;
    ">← Kembali ke Riwayat</a>
</div>

<!-- Font Awesome untuk ikon (opsional, hanya untuk preview) -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>