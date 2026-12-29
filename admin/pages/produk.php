<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    if (!verify_csrf_token($_POST['_csrf'] ?? null)) {
        header("Location: produk.php?status=forbidden");
        exit;
    }

    $id = (int)$_POST['id'];
    try {
        if ($id > 0) {
            $stmtDelete = $koneksi->prepare("DELETE FROM produk WHERE id = ?");
            $stmtDelete->execute([$id]);
            header("Location: produk.php?status=deleted");
            exit;
        }
    } catch (PDOException $e) {
        $error = "Gagal: " . $e->getMessage();
    }
}

// Filter & Limit Logic - Tanpa Keamanan (Raw Query)
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'baru';
$allowedLimits = [10, 20, 50];
if (!in_array($limit, $allowedLimits, true)) {
    $limit = 20;
}
if (!in_array($filter, ['baru', 'lama'], true)) {
    $filter = 'baru';
}
$order = ($filter == 'lama') ? 'ASC' : 'DESC';

// Fetch products - Tanpa Keamanan (Raw Query)
$queryProduk = $koneksi->prepare("SELECT * FROM produk ORDER BY id $order LIMIT :limit");
$queryProduk->bindValue(':limit', $limit, PDO::PARAM_INT);
$queryProduk->execute();
$listProduk = $queryProduk->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/produk.css?v=1215">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>

    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content produk-page">
            <header class="header-top">
                <h2>Produk</h2>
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

            <div class="produk-container">
                <div class="header-section">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="searchProduk" placeholder="Cari nama produk..." onkeyup="filterTable('searchProduk', 'produk-table')">
                    </div>
                    <div class="toolbar-right">
                        <div class="showing-box" style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #666;">
                            <span>Tampilkan:</span>
                            <select style="padding: 6px 10px; border-radius: 8px; border: 1px solid #ddd; outline: none; cursor: pointer;" onchange="window.loadPage('produk.php?limit=' + this.value + '&filter=<?= $filter ?>', 'produk')">
                                <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                                <option value="20" <?= $limit == 20 ? 'selected' : '' ?>>20</option>
                                <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </div>
                        <div class="showing-box" style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #666;">
                            <span>Urutkan:</span>
                            <select style="padding: 6px 10px; border-radius: 8px; border: 1px solid #ddd; outline: none; cursor: pointer;" onchange="window.loadPage('produk.php?limit=<?= $limit ?>&filter=' + this.value, 'produk')">
                                <option value="baru" <?= $filter == 'baru' ? 'selected' : '' ?>>Terbaru</option>
                                <option value="lama" <?= $filter == 'lama' ? 'selected' : '' ?>>Terlama</option>
                            </select>
                        </div>
                        <a href="add_produk.php" class="btn-add" onclick="window.loadPage('add_produk.php', 'produk'); return false;">
                            <i class="fa-solid fa-plus"></i> Tambah Produk
                        </a>
                    </div>
                </div>

                <div class="table-container produk-table-wrap">
                    <table class="produk-table">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">NO</th>
                                <th style="width: 70px;">GAMBAR</th>
                                <th style="width: 180px;">NAMA PRODUK</th>
                                <th>HARGA &amp; DESKRIPSI</th>
                                <th style="width: 120px; text-align: center;">STATUS</th>
                                <th style="width: 110px; text-align: center;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($listProduk) > 0): ?>
                                <?php $no = 1; foreach($listProduk as $p): ?>
                                <?php
                                    $namaProduk = (string)($p['nama_produk'] ?? '-');
                                    $hargaProduk = (int)($p['harga'] ?? 0);
                                    $deskripsiProduk = (string)($p['deskripsi'] ?? '-');
                                    $statusProduk = trim((string)($p['status'] ?? ''));
                                    if ($statusProduk === '') {
                                        $statusProduk = 'Aktif';
                                    }
                                    $statusClass = strtolower(str_replace(' ', '', $statusProduk));
                                ?>
                                <tr>
                                    <td style="text-align: center; color: #888;"><?= $no++ ?></td>
                                    <td>
                                        <div style="width: 52px; height: 52px; border-radius: 10px; overflow: hidden; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; padding: 4px;">
                                            <img src="<?= get_produk_image($p) ?>" style="width: 100%; height: 100%; object-fit: contain;" alt="<?= htmlspecialchars($namaProduk) ?>">
                                        </div>
                                    </td>
                                    <td style="font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px;"><?= htmlspecialchars($namaProduk) ?></td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 3px;">
                                            <span style="font-weight: 700; color: #fff; font-size: 13px;">Rp <?= number_format($hargaProduk, 0, ',', '.') ?></span>
                                            <span style="color: #9aa0b4; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;"><?= htmlspecialchars($deskripsiProduk) ?></span>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge <?= htmlspecialchars($statusClass) ?>">
                                            <?= htmlspecialchars($statusProduk) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="edit_produk.php?id=<?= $p['id'] ?>" class="btn-edit"><i class="fa-solid fa-pencil"></i></a>
                                            <form method="POST" action="produk.php" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="btn-delete" aria-label="Hapus produk">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px; color: #888;">Belum ada produk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>

