<?php 
include '../config/koneksi.php'; 
require_admin_login();
require_owner();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

$manageableRoles = ['owner', 'admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    if (!verify_csrf_token($_POST['_csrf'] ?? null)) {
        header("Location: user.php?status=forbidden");
        exit;
    }

    $id = (int)$_POST['id'];
    $currentUserId = (int)($_SESSION['user_id'] ?? 0);

    try {
        $stmtCheck = $koneksi->prepare("SELECT id, role FROM users WHERE id = ? LIMIT 1");
        $stmtCheck->execute([$id]);
        $target = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        $targetRole = strtolower((string)($target['role'] ?? ''));
        if (!$target || $id <= 0 || $id === $currentUserId || !in_array($targetRole, $manageableRoles, true)) {
            header("Location: user.php?status=forbidden");
            exit;
        }

        $stmtDelete = $koneksi->prepare("DELETE FROM users WHERE id = ?");
        $stmtDelete->execute([$id]);
        header("Location: user.php?status=deleted");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal menghapus user: " . $e->getMessage();
    }
}

// Fetch real data
$queryUser = $koneksi->prepare("SELECT * FROM users WHERE role IN ('owner', 'admin') ORDER BY id DESC");
$queryUser->execute();
$listUser = $queryUser->fetchAll(PDO::FETCH_ASSOC);

$ownerCount = 0;
$csCount = 0;
foreach ($listUser as $item) {
    $roleCount = strtolower((string)($item['role'] ?? ''));
    if ($roleCount === 'owner') {
        $ownerCount++;
    }
    if ($roleCount === 'admin') {
        $csCount++;
    }
}

$status = strtolower((string)($_GET['status'] ?? ''));
$statusText = '';
$statusClass = 'info';
if ($status === 'success') {
    $statusText = 'User baru berhasil ditambahkan.';
    $statusClass = 'success';
} elseif ($status === 'updated') {
    $statusText = 'Data user berhasil diperbarui.';
    $statusClass = 'success';
} elseif ($status === 'deleted') {
    $statusText = 'User berhasil dihapus.';
    $statusClass = 'success';
} elseif ($status === 'forbidden') {
    $statusText = 'Aksi ditolak. Owner hanya dapat mengelola Owner dan Admin.';
    $statusClass = 'warning';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/user.css?v=1301">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>

    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content user-page">
            <header class="header-top">
                <h2>User</h2>
                <div class="user-profile" onclick="window.loadPage('settings.php', 'settings')">
                    <div class="up-info">
                        <span class="up-name"><?= htmlspecialchars($userName) ?></span>
                        <span class="up-role"><?= htmlspecialchars($userRole ?? 'Admin') ?></span>
                    </div>
                    <div class="up-avatar">
                        <img src="<?= get_user_photo($userPhoto ?? null) ?>" alt="Avatar">
                    </div>
                </div>
            </header>

            <section class="user-hero">
                <div class="hero-copy">
                    <h1>Manajemen Tim</h1>
                    <p>Kelola akun Owner dan Admin dengan cepat, aman, dan terstruktur.</p>
                </div>
                <div class="hero-stats">
                    <article class="stat-card">
                        <span class="stat-label">Total Akun</span>
                        <strong class="stat-value"><?= count($listUser) ?></strong>
                    </article>
                    <article class="stat-card stat-admin">
                        <span class="stat-label">Owner</span>
                        <strong class="stat-value"><?= $ownerCount ?></strong>
                    </article>
                    <article class="stat-card stat-cs">
                        <span class="stat-label">Admin</span>
                        <strong class="stat-value"><?= $csCount ?></strong>
                    </article>
                </div>
            </section>

            <?php if (!empty($statusText)): ?>
                <div class="notice-banner <?= htmlspecialchars($statusClass) ?>">
                    <i class="fa-solid <?= $statusClass === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-check' ?>"></i>
                    <span><?= htmlspecialchars($statusText) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="notice-banner danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="user-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="user-search" placeholder="Cari user..." onkeyup="filterTable('user-search', 'user-table')">
                </div>
                <div class="toolbar-right">
                    <div class="showing-box">
                        <span>Showing</span>
                        <select>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <a href="add_user.php" class="btn-add" onclick="window.loadPage('add_user.php', 'user'); return false;">
                        <i class="fa-solid fa-plus"></i> tambah user
                    </a>
                </div>
            </div>

            <section class="user-section">
                <div class="table-container">
                    <table class="user-table" id="user-table">
                        <thead>
                            <tr>
                                <th style="width: 60px; text-align: center;">NO</th>
                                <th style="width: 260px;">USERNAME</th>
                                <th>EMAIL</th>
                                <th style="width: 130px; text-align: center;">ROLE</th>
                                <th style="width: 130px; text-align: center;">STATUS</th>
                                <th style="width: 190px; text-align: center;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($listUser) > 0): ?>
                                <?php $no = 1; foreach($listUser as $u): ?>
                                <tr>
                                    <td style="text-align: center; color: #888;"><?= $no++ ?></td>
                                    <td>
                                        <div class="user-cell">
                                            <span class="font-bold"><?= htmlspecialchars($u['username'] ?? $u['nama'] ?? 'Unknown') ?></span>
                                            <small class="text-id">ID #<?= (int)($u['id'] ?? 0) ?></small>
                                        </div>
                                    </td>
                                    <td class="text-muted" title="<?= htmlspecialchars($u['email'] ?? '-') ?>"><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                    <td style="text-align: center;">
                                        <?php $roleView = strtolower((string)($u['role'] ?? '')); ?>
                                        <span class="role-pill <?= $roleView === 'owner' ? 'role-admin' : 'role-cs' ?>">
                                            <?= $roleView === 'owner' ? 'Owner' : 'Admin' ?>
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge <?= strtolower(str_replace(' ', '', $u['status'] ?? 'Aktif')) ?>"><?= htmlspecialchars($u['status'] ?? 'Aktif') ?></span>
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <div class="action-btns">
                                            <a href="edit_user.php?id=<?= (int)$u['id'] ?>" class="btn-edit" onclick="window.loadPage('edit_user.php?id=<?= (int)$u['id'] ?>', 'user'); return false;">
                                                <i class="fa-solid fa-pen"></i> Edit
                                            </a>
                                            <form method="POST" action="user.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="btn-delete">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px; color: #888;">Belum ada user owner/admin.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

</body>
</html>

