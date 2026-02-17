<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function flashMessage($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function formatTanggal($date) {
    return date('d M Y H:i', strtotime($date));
}

function escape($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// // === FUNGSI ROLE BARU ===
// function isAdmin() {
//     return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
// }

function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

function redirectToDashboard() {
    if (isAdmin()) {
        redirect('/index.php');
    } else {
        redirect('/transaksi/riwayat.php');
    }
}
// lib/functions.php
function formatTanggalIndo($tanggal) {
    $date = new DateTime($tanggal);
    return $date->format('d M Y H:i');
}
?>