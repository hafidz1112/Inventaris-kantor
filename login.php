<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        flashMessage("Email dan password wajib diisi.", "error");
    } elseif (login($email, $password)) {
        flashMessage("Login berhasil!");
        redirectToDashboard(); // ← redirect sesuai role
    } else {
        flashMessage("Email atau password salah.", "error");
    }
}

$title = "Login";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Inventaris Kantor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-white: rgba(255, 255, 255, 0.95);
        }

        body {
            background-image: var(--primary-gradient);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #4a4a4a;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            background: var(--glass-white);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.5);
        }

        /* Hiasan background kecil di dalam card */
        .login-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            background: var(--primary-gradient);
            border-radius: 50%;
            opacity: 0.1;
        }

        .brand-icon {
            font-size: 3rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand h2 {
            font-weight: 600;
            font-size: 1.8rem;
            color: #333;
            margin: 0;
        }

        .brand p {
            color: #777;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .form-control {
            background-color: #f0f2f5;
            border: none;
            border-radius: 10px;
            padding: 12px 15px;
            padding-left: 45px; /* Ruang untuk ikon */
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.2);
            transform: translateY(-2px);
        }

        /* Wrapper untuk input icon */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.2rem;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0a0a0;
            z-index: 10;
            transition: color 0.3s;
        }

        .form-control:focus + .input-icon,
        .form-control:focus ~ .input-icon { /* Fallback selector */
            color: #764ba2;
        }

        .btn-primary {
            background-image: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.4);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.6);
            background-image: linear-gradient(135deg, #5b73e8 0%, #683fa0 100%);
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
            border: none;
        }
        
        .alert-error {
            background-color: #ffe5e5;
            color: #d63031;
        }

        .footer-link {
            font-size: 0.9rem;
            color: #666;
        }

        .footer-link a {
            color: #764ba2;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand">
        <i class="fas fa-cube brand-icon"></i>
        <h2>Selamat Datang</h2>
        <p>Inventaris Kantor System</p>
    </div>

    <?php if ($flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> role="alert">
            <i class="fas fa-<?= $flash['type'] === 'error' ? 'exclamation-circle' : 'check-circle' ?> me-2"></i>
            <?= escape($flash['message']) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group-custom">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control" placeholder="Email Address" required autofocus>
        </div>
        
        <div class="input-group-custom">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mt-2">
            MASUK <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>

    <div class="text-center mt-4 footer-link">
        <small>Belum punya akun? <a href="register.php">Daftar sekarang</a></small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>