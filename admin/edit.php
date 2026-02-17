<?php
require_once __DIR__ . '/../init.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    flashMessage("Anggota tidak ditemukan.", "error");
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'user'; // default user

    if (empty($username) || empty($email)) {
        flashMessage("Username dan email wajib diisi.", "error");
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                flashMessage("Email sudah digunakan oleh anggota lain.", "error");
            } else {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $email, $role, $id]);
                flashMessage("Data anggota berhasil diperbarui.");
                redirect('index.php');
            }
        } catch (Exception $e) {
            flashMessage("Gagal memperbarui: " . $e->getMessage(), "error");
        }
    }
}

$title = "Edit Anggota";
include '../views/header.php';
?>

<h2>Edit Anggota</h2>
<a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

<form method="POST">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= escape($user['username']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= escape($user['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-select" required>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Perbarui</button>
</form>

<?php include '../views/footer.php'; ?>