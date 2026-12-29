<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

try {
    $koneksi->exec("ALTER TABLE galeri ADD COLUMN created_by BIGINT UNSIGNED NULL");
} catch (Throwable $e) {
    // Ignore if column already exists.
}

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
} catch (Throwable $e) {}

try {
    $koneksi->exec("ALTER TABLE galeri ADD CONSTRAINT fk_galeri_user FOREIGN KEY (created_by) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE");
} catch (Throwable $e) {
    // Ignore if FK already exists or table is not ready.
}

$errors = [];
$success = '';

// Dynamic upload limit
function parse_size_to_bytes_g(string $val): int {
    $val = trim($val);
    $last = strtolower(substr($val, -1));
    $num = (int)$val;
    if ($last === 'g') return $num * 1024 * 1024 * 1024;
    if ($last === 'm') return $num * 1024 * 1024;
    if ($last === 'k') return $num * 1024;
    return $num;
}
$maxUploadBytes = parse_size_to_bytes_g(ini_get('upload_max_filesize'));
$maxPostBytes   = parse_size_to_bytes_g(ini_get('post_max_size'));
$effectiveMaxBytes = min($maxUploadBytes, $maxPostBytes);
$effectiveMaxMB = round($effectiveMaxBytes / 1024 / 1024, 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_galeri'])) {
    $judul   = trim((string)($_POST['judul'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $urutan  = isset($_POST['urutan']) ? (int)$_POST['urutan'] : 0;
    $gambar  = '';

    if ($judul === '') $errors[] = 'Judul tidak boleh kosong.';

    // Handle image upload
    if (isset($_FILES['gambar_galeri']) && $_FILES['gambar_galeri']['error'] === UPLOAD_ERR_OK) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $_FILES['gambar_galeri']['tmp_name']);
        finfo_close($finfo);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($mime, $allowedMimes, true)) {
            $errors[] = 'Format gambar tidak valid. Gunakan JPG, PNG, WebP, atau GIF.';
        } elseif ($_FILES['gambar_galeri']['size'] > $effectiveMaxBytes) {
            $errors[] = "Ukuran gambar melebihi batas server ({$effectiveMaxMB} MB).";
        } else {
            $ext = strtolower(pathinfo($_FILES['gambar_galeri']['name'], PATHINFO_EXTENSION));
            $uploadDir = __DIR__ . '/../../galeryimg/uploads/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            $fileName = 'galeri-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $fileName;
            if (@move_uploaded_file($_FILES['gambar_galeri']['tmp_name'], $targetPath)) {
                $gambar = 'galeryimg/uploads/' . $fileName;
            } else {
                $errors[] = 'Gagal menyimpan gambar. Periksa izin folder.';
            }
        }
    } elseif (isset($_FILES['gambar_galeri']) && $_FILES['gambar_galeri']['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Error upload gambar (kode: ' . $_FILES['gambar_galeri']['error'] . ').';
    }

    if (empty($errors)) {
        try {
            $stmt = $koneksi->prepare("INSERT INTO galeri (judul, deskripsi, gambar_url, urutan, created_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $deskripsi, $gambar, $urutan, (int)($_SESSION['user_id'] ?? 0) ?: null]);
            header("Location: galeri.php?status=added");
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Foto Galeri - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/add_produk.css?v=1303">
    <link rel="stylesheet" href="../assets/css/galeri.css?v=1001">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content galeri-page">
            <header class="header-top">
                <h2>Tambah Foto Galeri</h2>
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

            <?php if (!empty($errors)): ?>
                <div class="alert-error" style="margin-bottom:16px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <ul style="margin:6px 0 0 16px; padding:0;">
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <div class="form-card-header">
                    <a href="galeri.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>

                <form method="POST" enctype="multipart/form-data" class="produk-form">
                    <input type="hidden" name="MAX_FILE_SIZE" value="<?= $effectiveMaxBytes ?>">

                    <!-- Upload Foto -->
                    <div class="form-group image-upload-group">
                        <label>Foto Galeri</label>
                        <div class="image-upload-box" id="uploadBox" onclick="document.getElementById('gambar_galeri').click()">
                            <input type="file" id="gambar_galeri" name="gambar_galeri" accept="image/jpeg,image/png,image/webp,image/gif" style="display:none;" onchange="previewImage(this)">
                            <div id="uploadPlaceholder">
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size:32px; color:#d63031; margin-bottom:8px;"></i>
                                <p style="margin:0; font-size:14px; color:#9aa0b4;">Klik untuk upload foto</p>
                                <p style="margin:4px 0 0; font-size:12px; color:#666;">JPG, PNG, WebP, GIF — maks. <?= $effectiveMaxMB ?> MB</p>
                            </div>
                            <img id="imagePreview" src="" alt="Preview" style="display:none; max-width:100%; max-height:280px; object-fit:contain; border-radius:10px;">
                        </div>
                    </div>

                    <!-- Judul -->
                    <div class="form-group">
                        <label for="judul">Judul Foto <span style="color:#d63031">*</span></label>
                        <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Produk Rempah Labuna" value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi <span style="color:#9aa0b4; font-size:12px;">(opsional)</span></label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat foto..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <!-- Urutan -->
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" class="form-control" placeholder="0" value="<?= (int)($_POST['urutan'] ?? 0) ?>" min="0">
                        <small style="color:#9aa0b4; font-size:12px;">Angka lebih kecil tampil lebih awal di halaman galeri publik.</small>
                    </div>

                    <div class="form-actions">
                        <a href="galeri.php" class="btn-cancel">Batal</a>
                        <button type="submit" name="simpan_galeri" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Foto</button>
                    </div>
                </form>
            </div>
            </div><!-- /.form-scroll-wrap -->
        </main>
    </div>

    <script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('uploadPlaceholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>

