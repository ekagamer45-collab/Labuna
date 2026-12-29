<?php 
include '../config/koneksi.php'; 
require_admin_login();
require_owner();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header("Location: user.php");
    exit;
}

// Fetch existing data
$stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: user.php");
    exit;
}

$allowedRoles = ['owner', 'admin'];
$targetRole = strtolower((string)($user['role'] ?? ''));
if (!in_array($targetRole, $allowedRoles, true)) {
    header("Location: user.php?status=forbidden");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $roleInput = strtolower(trim((string)($_POST['role'] ?? $user['role'] ?? 'admin')));
    $role = in_array($roleInput, $allowedRoles, true) ? $roleInput : $targetRole;
    $password = (string)($_POST['password'] ?? '');

    if (!empty($username) && !empty($email)) {
        try {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $koneksi->prepare("UPDATE users SET username = ?, email = ?, role = ?, password_hash = ? WHERE id = ?");
                $stmt->execute([$username, $email, $role, $hashed_password, $id]);
            } else {
                $stmt = $koneksi->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $email, $role, $id]);
            }
            header("Location: user.php?status=updated");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal memperbarui user: " . $e->getMessage();
        }
    } else {
        $error = "Username dan Email wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Labuna</title>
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
                        <h1>Edit User</h1>
                        <p>Perbarui kredensial dan role user operasional tanpa mengganggu akun owner.</p>
                    </div>
                    <div class="form-hero-badge">
                        <i class="fa-solid fa-user-pen"></i>
                        <span>Secure Update</span>
                    </div>
                </section>

                <div class="add-header">
                    <div class="add-header-text">
                        <h1>Detail User</h1>
                        <p>Sesuaikan data akun dan kontak user sesuai kebutuhan operasional.</p>
                    </div>
                    <div class="add-actions">
                        <a href="user.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Batal</a>
                        <button type="submit" form="form-edit-user" name="update_user" class="btn-save">Simpan Perubahan</button>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="form-alert form-alert-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form id="form-edit-user" method="POST" class="add-form-layout" style="display: grid; grid-template-columns: 350px 1fr; gap: 25px;">
                    <!-- Column 1: Akun -->
                    <div class="form-card card-main">
                        <h3>Informasi Akun</h3>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" placeholder="Masukkan username" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Masukkan email" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru (Kosongkan jika tidak diganti)</label>
                            <input type="password" name="password" placeholder="Masukkan password baru">
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role">
                                <option value="owner" <?= strtolower((string)($user['role'] ?? '')) === 'owner' ? 'selected' : '' ?>>Owner</option>
                                <option value="admin" <?= strtolower((string)($user['role'] ?? '')) === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                    </div>

                </form>
            </div><!-- /.add-produk-container -->
            </div><!-- /.form-scroll-wrap -->
        </main>
    </div>
</body>
</html>

