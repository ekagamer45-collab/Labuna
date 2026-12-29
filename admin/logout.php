<?php
// Memulai sesi
session_start();
// Menghapus nilai sesi
session_unset();
// Menghapus seluruh sesi
session_destroy();

// Menghapus cookie (mengatur waktu kedaluwarsa ke masa lalu)
setcookie('user_id', '', time() - 3600, "/");
setcookie('username', '', time() - 3600, "/");

header("Location: index.php");
exit;
