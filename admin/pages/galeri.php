<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

// Auto-create galeri table if not exists
try {
    $koneksi->exec("CREATE TABLE IF NOT EXISTS galeri (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        deskripsi TEXT NULL,
        gambar_url VARCHAR(500) NULL,
        urutan INT DEFAULT 0,
        created_by BIGINT UNSIGNED NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {
    // Table might already exist
}

// Handle delete
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    if (!verify_csrf_token($_POST['_csrf'] ?? null)) {
        header("Location: galeri.php?status=forbidden");
        exit;
    }

    $id = (int)$_POST['id'];
    if ($id > 0) {
        try {
            // Get image path to delete file
            $stmtImg = $koneksi->prepare("SELECT gambar_url FROM galeri WHERE id = ?");
            $stmtImg->execute([$id]);
            $row = $stmtImg->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['gambar_url'])) {
                $imgPath = __DIR__ . '/../../' . $row['gambar_url'];
                if (file_exists($imgPath)) {
                    @unlink($imgPath);
                }
            }
            $stmtDel = $koneksi->prepare("DELETE FROM galeri WHERE id = ?");
            $stmtDel->execute([$id]);
            header("Location: galeri.php?status=deleted");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal hapus: " . $e->getMessage();
        }
    }
}

// Filter & Limit

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'baru';
if (!in_array($filter, ['baru', 'lama'], true)) $filter = 'baru';
$order = ($filter === 'lama') ? 'ASC' : 'DESC';

$queryGaleri = $koneksi->prepare("SELECT * FROM galeri ORDER BY id $order");
$queryGaleri->execute();
$listGaleri = $queryGaleri->fetchAll(PDO::FETCH_ASSOC);

foreach ($listGaleri as &$item) {
    $rawUrl = trim((string)($item['gambar_url'] ?? ''));
    if ($rawUrl === '') {
        $item['gambar_url'] = '';
        continue;
    }

    $pathOnly = parse_url($rawUrl, PHP_URL_PATH) ?: '';
    $relativePath = ltrim(str_replace('\\', '/', $pathOnly), '/');
    $absolutePath = __DIR__ . '/../../' . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    $item['gambar_url'] = is_file($absolutePath) ? $relativePath : '';
}
unset($item);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/produk.css?v=1303">
    <link rel="stylesheet" href="../assets/css/galeri.css?v=1001">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
    <script src="../assets/js/tabel.js?v=1001" defer></script>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content produk-page">
            <header class="header-top">
                <h2>Galeri</h2>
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

            <?php if (isset($_GET['status'])): ?>
                <?php if ($_GET['status'] === 'deleted'): ?>
                    <div class="alert-success"><i class="fa-solid fa-check-circle"></i> Foto galeri berhasil dihapus.</div>
                <?php elseif ($_GET['status'] === 'added'): ?>
                    <div class="alert-success"><i class="fa-solid fa-check-circle"></i> Foto galeri berhasil ditambahkan.</div>
                <?php elseif ($_GET['status'] === 'updated'): ?>
                    <div class="alert-success"><i class="fa-solid fa-check-circle"></i> Foto galeri berhasil diperbarui.</div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="produk-container">
                <div class="header-section">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="searchGaleri" placeholder="Cari judul foto..." onkeyup="filterTable('searchGaleri', 'galeri-table')">
                    </div>
                    <div class="toolbar-right">
                        <!-- Dropdown limit dihapus, semua foto akan tampil -->
                        <select class="select-filter" onchange="window.location.href='galeri.php?filter='+this.value">
                            <option value="baru" <?= $filter === 'baru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="lama" <?= $filter === 'lama' ? 'selected' : '' ?>>Terlama</option>
                        </select>
                        <a href="add_galeri.php" class="btn-add"><i class="fa-solid fa-plus"></i> Tambah Foto</a>
                    </div>
                </div>

                <div class="table-container">
                    <table class="produk-table galeri-table" id="galeri-table">
                        <thead>
                            <tr style="background:#d63031;">
                                <th>NO</th>
                                <th>FOTO</th>
                                <th>JUDUL</th>
                                <th>DESKRIPSI</th>
                                <th>URUTAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listGaleri)): ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; color:#9aa0b4; padding:40px;">
                                        <i class="fa-solid fa-images" style="font-size:32px; margin-bottom:10px; display:block; opacity:0.3;"></i>
                                        Belum ada foto galeri. <a href="add_galeri.php" style="color:#d63031;">Tambah sekarang</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($listGaleri as $i => $g): ?>
                                    <tr>
                                        <td style="text-align:center; color:#9aa0b4;"><?= $i + 1 ?></td>
                                        <td>
                                            <div class="img-wrapper">
                                                <?php if (!empty($g['gambar_url'])): ?>
                                                    <img src="../../<?= htmlspecialchars($g['gambar_url']) ?>" alt="<?= htmlspecialchars($g['judul']) ?>" style="width:44px;height:44px;object-fit:cover;border-radius:8px;">
                                                <?php else: ?>
                                                    <div style="width:44px;height:44px;background:#2a2d40;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                                        <i class="fa-solid fa-image" style="color:#555;font-size:18px;"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td style="font-weight:600; color:#fff;"><?= htmlspecialchars($g['judul']) ?></td>
                                        <td style="color:#9aa0b4; font-size:12px;">
                                            <?php
                                                $desc = trim((string)($g['deskripsi'] ?? ''));
                                                echo htmlspecialchars(mb_strlen($desc) > 60 ? mb_substr($desc, 0, 60) . '...' : ($desc ?: '-'));
                                            ?>
                                        </td>
                                        <td style="text-align:center; color:#9aa0b4;"><?= (int)$g['urutan'] ?></td>
                                        <td style="text-align:center;">
                                            <div style="display:flex;gap:8px;justify-content:center;">
                                                <a href="edit_galeri.php?id=<?= (int)$g['id'] ?>" class="btn-action btn-edit" title="Edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <form method="POST" action="galeri.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                                                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" class="btn-action btn-delete" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

