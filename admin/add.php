<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($username) || empty($email) || empty($password)) {
        flashMessage("Semua field wajib diisi.", "error");
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                flashMessage("Email sudah digunakan.", "error");
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $email, $hashed, $role]);
                flashMessage("Anggota berhasil ditambahkan.");
                redirect('index.php');
            }
        } catch (Exception $e) {
            flashMessage("Gagal menambahkan: " . $e->getMessage(), "error");
        }
    }
}

$title = "Tambah Anggota";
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
        max-width: 700px; /* Batasi lebar agar rapi di layar besar */
        margin: 0 auto;
    }

    .form-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 25px;
        padding-bottom: 15px;
    }

    /* Input Labels */
    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    /* Input Group Icons */
    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #667eea; /* Warna ikon Ungu/Biru */
        border-radius: 8px 0 0 8px;
        width: 45px;
        justify-content: center;
    }

    /* Form Fields */
    .form-control, .form-select {
        border-radius: 0 8px 8px 0;
        padding: 10px 15px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }

    /* Tombol Simpan (Gradient Ungu/Biru) */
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

    /* Tombol Kembali (Link) */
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
            <i class="fas fa-user-plus me-2 text-primary"></i> Tambah Anggota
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

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username unik" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Katasandi rahasia" required>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Role Akses</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                    <select name="role" class="form-select" required>
                        <option value="user">User (Anggota Biasa)</option>
                        <option value="admin">Admin (Pengelola)</option>
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-save">
            <i class="fas fa-save me-2"></i> SIMPAN ANGGOTA
        </button>
    </form>
</div>

<?php include '../views/footer.php'; ?>