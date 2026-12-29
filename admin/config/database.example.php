<?php
/**
 * Konfigurasi Database - PT Labuna Jaring Nusantara (Template)
 *
 * Salin file ini menjadi 'database.php' di direktori yang sama:
 * cp database.example.php database.php
 *
 * Catatan Keamanan:
 * Berkas database.php asli sudah dimasukkan ke .gitignore sehingga aman dari git push.
 */

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Deteksi environment lokal (localhost / 127.0.0.1 / CLI)
$httpHost = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = empty($httpHost) 
    || strpos($httpHost, 'localhost') !== false 
    || strpos($httpHost, '127.0.0.1') !== false 
    || in_array(php_sapi_name(), ['cli', 'cli-server'], true);

if ($isLocal) {
    // Konfigurasi Localhost (XAMPP / Laragon)
    $host     = 'localhost';
    $dbname   = 'db_labunaid';
    $username = 'root';
    $password = '';
} else {
    // Konfigurasi Live Hosting (Isi sesuai kredensial server hosting Anda)
    $host     = 'localhost';
    $dbname   = 'NAMA_DATABASE_HOSTING';
    $username = 'USER_DATABASE_HOSTING';
    $password = 'PASSWORD_DATABASE_HOSTING';
}

try {
    $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    // Fallback otomatis jika nama database lokal menggunakan 'labuna_db'
    if ($isLocal) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=labuna_db;charset=utf8mb4", 'root', '', $options);
        } catch (PDOException $e2) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    } else {
        die('Koneksi database gagal: ' . $e->getMessage());
    }
}
?>
