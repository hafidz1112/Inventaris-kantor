<?php
// init.php — inisialisasi global untuk seluruh aplikasi

// Pastikan session dimulai sekali saja
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tentukan root path
define('APP_ROOT', __DIR__);

// Load semua komponen inti
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/lib/auth.php';
require_once APP_ROOT . '/lib/functions.php';