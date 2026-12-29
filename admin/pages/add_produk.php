<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

// Ensure optional columns exist.
try {
    $koneksi->exec("ALTER TABLE produk ADD COLUMN detail_produk TEXT NULL");
} catch (Throwable $e) {
    // Ignore if column already exists.
}
try {
    $koneksi->exec("ALTER TABLE produk ADD COLUMN status VARCHAR(20) NULL DEFAULT 'Aktif'");
} catch (Throwable $e) {
    // Ignore if column already exists.
}
try {
    $koneksi->exec("ALTER TABLE produk ADD COLUMN kategori VARCHAR(100) NULL");
} catch (Throwable $e) {
    // Ignore if column already exists.
}
try {
    $koneksi->exec("ALTER TABLE produk ADD COLUMN badge VARCHAR(50) NULL");
} catch (Throwable $e) {
    // Ignore if column already exists.
}

$kategoriOptions = [
    'Kemasan Botol',
    'Kemasan Pack',
    'Kemasan Sachet',
    'Kemasan Karton',
    'Kemasan Renceng',
    'Kemasan Lainnya',
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_produk'])) {
    $nama = trim((string)($_POST['nama_produk'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $detailProduk = trim((string)($_POST['detail_produk'] ?? ''));
    $harga = isset($_POST['harga']) ? (float)$_POST['harga'] : 0;
    $status = trim((string)($_POST['status'] ?? 'Aktif'));
    $kategori = trim((string)($_POST['kategori'] ?? ''));
    $badge = trim((string)($_POST['badge'] ?? ''));
    $gambar = ""; 

    // Handle Image Upload - Simpan file ke folder publik agar langsung tampil di website
    if (isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['gambar_produk']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowedExt, true)) {
            $uploadDir = __DIR__ . '/../../img/uploads/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $fileName = 'produk-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (@move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $targetPath)) {
                $gambar = 'img/uploads/' . $fileName;
            }
        }
    }

    if ($nama !== '' && $harga > 0 && $kategori !== '') {
        try {
            $columnRows = $koneksi->query("SHOW COLUMNS FROM produk")->fetchAll(PDO::FETCH_ASSOC);
            $columns = array_map(static fn($r) => (string)$r['Field'], $columnRows);

            $insertCols = ['nama_produk', 'deskripsi', 'harga', 'gambar_url'];
            $insertVals = [$nama, $deskripsi, $harga, $gambar];

            if (in_array('detail_produk', $columns, true)) {
                $insertCols[] = 'detail_produk';
                $insertVals[] = $detailProduk;
            }
            if (in_array('status', $columns, true)) {
                $insertCols[] = 'status';
                $insertVals[] = $status;
            }
            if (in_array('kategori', $columns, true)) {
                $insertCols[] = 'kategori';
                $insertVals[] = $kategori;
            }
            if (in_array('badge', $columns, true)) {
                $insertCols[] = 'badge';
                $insertVals[] = $badge;
            }

            $placeholders = implode(', ', array_fill(0, count($insertCols), '?'));
            $sqlInsert = 'INSERT INTO produk (' . implode(', ', $insertCols) . ') VALUES (' . $placeholders . ')';
            $stmtInsert = $koneksi->prepare($sqlInsert);
            $stmtInsert->execute($insertVals);
            header("Location: produk.php?status=success");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal: " . $e->getMessage();
        }
    } else {
        $error = "Nama Produk, Harga, dan Kategori wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/add_produk.css?v=1203">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content product-form-page">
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

            <div class="form-scroll-wrap">
            <div class="add-produk-container">
                <div class="add-header">
                    <div class="add-header-text">
                        <h1>Tambah Produk Baru</h1>
                        <p>Anda dapat mengelola dan menambahkan produk baru ke dalam katalog Labuna.</p>
                    </div>
                    <div class="add-actions">
                        <button type="button" class="btn-cancel" onclick="window.loadPage('produk.php', 'produk')">Batal</button>
                        <button type="submit" form="form-produk" name="simpan_produk" class="btn-save">Simpan</button>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form id="form-produk" method="POST" enctype="multipart/form-data" class="add-form-layout">
                    <!-- Row 1: Thumbnail & Main Form -->
                        <div class="thumbnail-upload" id="drop-zone"
                             onclick="document.getElementById('file-input').click()"
                             ondragover="handleDragOver(event)"
                             ondragleave="handleDragLeave(event)"
                             ondrop="handleDrop(event)">
                            <div id="image-preview" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                                <i class="fa-solid fa-image" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                                <p style="margin:0 0 4px;">Seret &amp; lepas gambar di sini, atau klik untuk pilih.</p>
                                <small style="opacity:.6;">*.png, *.jpg, *.jpeg, *.webp</small>
                            </div>
                            <input type="file" name="gambar_produk" id="file-input" style="display: none;" accept="image/*" onchange="previewImage(this)">
                        </div>

                    <div class="form-card card-main">
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" placeholder="Nama Produk" required>
                            <p class="hint">Nama produk wajib diisi.</p>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" placeholder="Berikan deskripsi produk untuk visibilitas yang lebih baik."></textarea>
                        </div>
                    </div>

                    <!-- Row 2: Status & Detail & Harga -->
                    <div class="form-card card-status">
                        <div class="status-header">
                            <h3>Status & Harga</h3>
                            <span class="status-dot"></span>
                        </div>
                        
                        <div class="form-group">
                            <label>Atur Status</label>
                            <select name="status">
                                <option value="Aktif">Aktif</option>
                                <option value="Non-Aktif">Non-Aktif</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kategori Kemasan</label>
                            <select name="kategori" required>
                                <option value="">Pilih kategori...</option>
                                <?php foreach ($kategoriOptions as $kategoriOption): ?>
                                    <option value="<?= htmlspecialchars($kategoriOption) ?>"><?= htmlspecialchars($kategoriOption) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Badge Label</label>
                            <select name="badge">
                                <option value="Ready Stock">Ready Stock</option>
                                <option value="Best Seller">Best Seller</option>
                                <option value="Premium">Premium</option>
                                <option value="Promo">Promo</option>
                                <option value="Produk Baru">Produk Baru</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga" placeholder="Harga" required>
                            <p class="hint">Tentukan harga jual produk.</p>
                        </div>
                    </div>

                    <div class="form-card card-explanation">
                        <div class="form-group">
                            <label>Detail Produk</label>
                            <textarea name="detail_produk" placeholder="Tambahkan detail spesifik produk, misalnya komposisi, keunggulan, atau cara pakai." style="height: 120px;"></textarea>
                            <p class="hint">Berbeda dengan deskripsi umum, bagian ini fokus pada detail produk.</p>
                        </div>
                    </div>
                </form>
            </div><!-- /.add-produk-container -->
            </div><!-- /.form-scroll-wrap -->
        </main>
    </div>

    <style>
        #drop-zone.drag-over {
            border: 2px dashed #e53e3e !important;
            background: rgba(229, 62, 62, 0.06) !important;
            transform: scale(1.01);
            transition: all 0.2s;
        }
    </style>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('image-preview');
                    preview.style.pointerEvents = 'none';
                    preview.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">`;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('drop-zone').classList.add('drag-over');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('drop-zone').classList.remove('drag-over');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('drop-zone').classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files && files[0]) {
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(files[0].type)) {
                    alert('Format tidak didukung. Gunakan JPG, PNG, atau WEBP.');
                    return;
                }
                const fileInput = document.getElementById('file-input');
                const dt = new DataTransfer();
                dt.items.add(files[0]);
                fileInput.files = dt.files;
                previewImage(fileInput);
            }
        }
    </script>
</body>
</html>

