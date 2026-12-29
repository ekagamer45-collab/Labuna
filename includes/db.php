<?php
/**
 * Koneksi Database PT Labuna Jaring Nusantara
 * Menggunakan file konfigurasi terpadu dari admin/config/database.php
 */

// Tentukan path ke file database config
$dbConfigPath = __DIR__ . '/../admin/config/database.php';

if (!file_exists($dbConfigPath)) {
    die('File konfigurasi database tidak ditemukan: ' . $dbConfigPath);
}

require_once $dbConfigPath;
?>
