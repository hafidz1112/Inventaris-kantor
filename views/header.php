<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? escape($title) : 'Inventaris Kantor' ?></title>
    
    <!-- Perbaiki: hapus spasi di akhir URL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- Styling Sidebar --- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--primary-gradient);
            padding-top: 30px;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .sidebar .brand-title {
            color: white;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 2rem;
            text-transform: uppercase;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 1rem;
            margin-left: 1rem;
            margin-right: 1rem;
        }

        /* --- Link Navigasi --- */
        .sidebar .nav-item {
            margin-bottom: 5px;
            padding: 0 15px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: white;
            color: #764ba2 !important;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* --- Content Area --- */
        .content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* --- Logout Section --- */
        .logout-section {
            position: absolute; 
            bottom: 20px; 
            width: 100%;
            padding: 0 15px;
        }

        .logout-btn {
            background-color: rgba(255, 71, 87, 0.1);
            color: #ffcccc !important;
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 10px;
        }

        .logout-btn:hover {
            background-color: #ff4757;
            color: white !important;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar">
        <div class="text-center brand-title">
            Inventaris Kantor
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="/index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                    <span>🏠</span> Dashboard
                </a>
            </li>

            <?php if (isAdmin()): ?>
            <li class="nav-item">
                <a href="/admin/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : '' ?>">
                    <span>👥</span> Kelola Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="/barang/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/barang/') !== false ? 'active' : '' ?>">
                    <span>📦</span> Kelola Barang
                </a>
            </li>
            <!-- Menu Verifikasi Akun (Baru) -->
            <li class="nav-item">
                <a href="/admin/verifikasi.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'verifikasi.php' ? 'active' : '' ?>">
                    <span>✅</span> Verifikasi Akun
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item">
                <a href="/transaksi/pinjam.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/transaksi/pinjam.php') !== false ? 'active' : '' ?>">
                    <span>➕</span> Pinjam Barang
                </a>
            </li>
            <li class="nav-item">
                <a href="/transaksi/riwayat.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/transaksi/riwayat.php') !== false ? 'active' : '' ?>">
                    <span>📜</span> Riwayat
                </a>
            </li>

            <li class="nav-item mt-auto logout-section">
                <a href="/logout.php" class="nav-link logout-btn text-center d-block">
                    <span>⚠️</span> Logout
                    <div style="font-size: 0.75rem; opacity: 0.8; margin-top: 2px;">
                        (<?= escape($_SESSION['username']) ?>)
                    </div>
                </a>
            </li>
        </ul>
    </div>

    <div class="content">
        <div class="container-fluid">