<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">🏪 Koperasi Sekolah</a>
        <div class="navbar-nav ms-auto">
            <?php if (is_logged_in()): ?>
                <span class="navbar-text me-3">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
                <a class="nav-link btn btn-outline-warning btn-sm" href="/logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-link btn btn-warning btn-sm" href="/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>