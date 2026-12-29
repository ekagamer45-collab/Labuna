<?php 
include '../config/koneksi.php'; 
require_admin_login();
require_owner();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_user'])) {
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password_raw = (string)($_POST['password'] ?? '');
    $roleInput = strtolower(trim((string)($_POST['role'] ?? 'admin')));
    $allowedRoles = ['owner', 'admin'];
    $role = in_array($roleInput, $allowedRoles, true) ? $roleInput : 'admin';

    if (!empty($username) && !empty($email) && !empty($password_raw)) {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);
        try {
            $stmt = $koneksi->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password, $role]);
            header("Location: user.php?status=success");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menambah user: " . $e->getMessage();
        }
    } else {
        $error = "Username, Email, dan Password wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/add_user.css?v=1301">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content user-form-page">
            <header class="header-top">
                <h2>User</h2>
                <div class="user-profile" onclick="window.loadPage('settings.php', 'settings')">
                    <div class="up-info">
                        <span class="up-name"><?= htmlspecialchars($userName) ?></span>
                        <span class="up-role"><?= htmlspecialchars($userRole) ?></span>
                    </div>
                    <div class="up-avatar">
                        <img src="<?= get_user_photo($userPhoto) ?>" alt="Avatar">
                    </div>
                </div>
            </header>

            <div class="form-scroll-wrap">
            <div class="add-produk-container">
                <section class="form-hero">
                    <div>
                        <h1>Tambah User Baru</h1>
                        <p>Buat akun tim operasional untuk mendukung workflow admin harian secara aman.</p>
                    </div>
                    <div class="form-hero-badge">
                        <i class="fa-solid fa-user-shield"></i>
                        <span>Owner Control</span>
                    </div>
                </section>

                <div class="add-header">
                    <div class="add-header-text">
                        <h1>Informasi Akun</h1>
                        <p>Pastikan data login valid dan role dipilih sesuai tanggung jawab user.</p>
                    </div>
                    <div class="add-actions">
                        <a href="user.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Batal</a>
                        <button type="submit" form="form-user" name="simpan_user" class="btn-save">Simpan User</button>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="form-alert form-alert-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <div class="centered-form-container">
                    <form id="form-user" method="POST" class="centered-form-layout">
                        <input type="hidden" name="simpan_user" value="1">
                        <div class="form-card card-main">
                            <h3>Informasi Akun</h3>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" placeholder="Masukkan username" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="Masukkan email" required>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" placeholder="Masukkan password" required>
                            </div>

                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" required>
                                    <option value="owner">Owner</option>
                                    <option value="admin">Admin </option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!-- /.add-produk-container -->
            </div><!-- /.form-scroll-wrap -->
        </main>
    </div>
</body>
</html>

