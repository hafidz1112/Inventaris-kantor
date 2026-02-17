<?php
require_once '../config/database.php';
require_once '../lib/auth.php';
require_login();

if (!is_admin()) {
    header('Location: /');
    exit;
}

$id = (int)$_GET['id'];
$koneksi->query("DELETE FROM anggota WHERE id = $id");
header('Location: /anggota/index.php');
exit;
?>