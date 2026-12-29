<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: galeri.php");
    exit;
}

// Fetch existing record
$stmtFetch = $koneksi->prepare("SELECT * FROM galeri WHERE id = ?");
$stmtFetch->execute([$id]);
$galeriItem = $stmtFetch->fetch(PDO::FETCH_ASSOC);
if (!$galeriItem) {
    header("Location: galeri.php");
    exit;
}

// Dynamic upload limit
function parse_size_to_bytes_e(string $val): int {
    $val = trim($val);
    $last = strtolower(substr($val, -1));
    $num = (int)$val;
    if ($last === 'g') return $num * 1024 * 1024 * 1024;
    if ($last === 'm') return $num * 1024 * 1024;
    if ($last === 'k') return $num * 1024;
    return $num;
}
$maxUploadBytes = parse_size_to_bytes_e(ini_get('upload_max_filesize'));
$maxPostBytes   = parse_size_to_bytes_e(ini_get('post_max_size'));
$effectiveMaxBytes = min($maxUploadBytes, $maxPostBytes);
$effectiveMaxMB = round($effectiveMaxBytes / 1024 / 1024, 1);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_galeri'])) {
    $judul     = trim((string)($_POST['judul'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $urutan    = isset($_POST['urutan']) ? (int)$_POST['urutan'] : 0;
    $gambar    = $galeriItem['gambar_url']; // keep existing

    if ($judul === '') $errors[] = 'Judul tidak boleh kosong.';

    // Handle new image upload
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
                // Delete old image if it was an uploaded one
                if (!empty($galeriItem['gambar_url']) && str_starts_with($galeriItem['gambar_url'], 'galeryimg/uploads/')) {
                    $oldPath = __DIR__ . '/../../' . $galeriItem['gambar_url'];
                    if (file_exists($oldPath)) @unlink($oldPath);
                }
                $gambar = 'galeryimg/uploads/' . $fileName;
            } else {
                $errors[] = 'Gagal menyimpan gambar. Periksa izin folder.';
            }
        }
    }

    // Handle remove image
    if (isset($_POST['hapus_gambar']) && $_POST['hapus_gambar'] === '1') {
        if (!empty($galeriItem['gambar_url']) && str_starts_with($galeriItem['gambar_url'], 'galeryimg/uploads/')) {
            $oldPath = __DIR__ . '/../../' . $galeriItem['gambar_url'];
            if (file_exists($oldPath)) @unlink($oldPath);
        }
        $gambar = '';
    }

    if (empty($errors)) {
        try {
            $stmt = $koneksi->prepare("UPDATE galeri SET judul=?, deskripsi=?, gambar_url=?, urutan=? WHERE id=?");
            $stmt->execute([$judul, $deskripsi, $gambar, $urutan, $id]);
            header("Location: galeri.php?status=updated");
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
    // Re-populate form data on error
    $galeriItem['judul'] = $judul;
    $galeriItem['deskripsi'] = $deskripsi;
    $galeriItem['urutan'] = $urutan;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Galeri - Labuna</title>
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
                <h2>Edit Foto Galeri</h2>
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
                    <input type="hidden" name="hapus_gambar" id="hapus_gambar" value="0">

                    <!-- Foto Galeri -->
                    <div class="form-group image-upload-group">
                        <label>Foto Galeri</label>
                        <div class="image-upload-box" id="uploadBox">
                            <?php if (!empty($galeriItem['gambar_url'])): ?>
                                <div id="currentImageWrap" style="text-align:center; padding:10px;">
                                    <img id="imagePreview" src="../../<?= htmlspecialchars($galeriItem['gambar_url']) ?>" alt="Preview" style="max-width:100%; max-height:280px; object-fit:contain; border-radius:10px;">
                                    <div style="margin-top:10px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                                        <button type="button" class="btn-cancel" style="padding:7px 16px; font-size:13px;" onclick="document.getElementById('gambar_galeri').click()">
                                            <i class="fa-solid fa-arrow-up-from-bracket"></i> Ganti Foto
                                        </button>
                                        <button type="button" class="btn-delete-img" onclick="removeCurrentImage()">
                                            <i class="fa-solid fa-trash"></i> Hapus Foto
                                        </button>
                                    </div>
                                </div>
                                <div id="uploadPlaceholder" style="display:none; cursor:pointer;" onclick="document.getElementById('gambar_galeri').click()">
                                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:32px; color:#d63031; margin-bottom:8px;"></i>
                                    <p style="margin:0; font-size:14px; color:#9aa0b4;">Klik untuk upload foto baru</p>
                                    <p style="margin:4px 0 0; font-size:12px; color:#666;">JPG, PNG, WebP, GIF — maks. <?= $effectiveMaxMB ?> MB</p>
                                </div>
                            <?php else: ?>
                                <div id="uploadPlaceholder" style="cursor:pointer;" onclick="document.getElementById('gambar_galeri').click()">
                                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:32px; color:#d63031; margin-bottom:8px;"></i>
                                    <p style="margin:0; font-size:14px; color:#9aa0b4;">Klik untuk upload foto</p>
                                    <p style="margin:4px 0 0; font-size:12px; color:#666;">JPG, PNG, WebP, GIF — maks. <?= $effectiveMaxMB ?> MB</p>
                                </div>
                                <img id="imagePreview" src="" alt="Preview" style="display:none; max-width:100%; max-height:280px; object-fit:contain; border-radius:10px;">
                            <?php endif; ?>
                            <input type="file" id="gambar_galeri" name="gambar_galeri" accept="image/jpeg,image/png,image/webp,image/gif" style="display:none;" onchange="previewNewImage(this)">
                        </div>
                    </div>

                    <!-- Judul -->
                    <div class="form-group">
                        <label for="judul">Judul Foto <span style="color:#d63031">*</span></label>
                        <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Produk Rempah Labuna" value="<?= htmlspecialchars($galeriItem['judul']) ?>" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi <span style="color:#9aa0b4; font-size:12px;">(opsional)</span></label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Keterangan singkat foto..."><?= htmlspecialchars($galeriItem['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <!-- Urutan -->
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" class="form-control" placeholder="0" value="<?= (int)($galeriItem['urutan'] ?? 0) ?>" min="0">
                        <small style="color:#9aa0b4; font-size:12px;">Angka lebih kecil tampil lebih awal di halaman galeri publik.</small>
                    </div>

                    <div class="form-actions">
                        <a href="galeri.php" class="btn-cancel">Batal</a>
                        <button type="submit" name="update_galeri" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
            </div><!-- /.form-scroll-wrap -->
        </main>
    </div>

    <script>
    function previewNewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const preview = document.getElementById('imagePreview');
                const placeholder = document.getElementById('uploadPlaceholder');
                const currentWrap = document.getElementById('currentImageWrap');
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
                if (currentWrap) currentWrap.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeCurrentImage() {
        if (!confirm('Hapus foto ini dari galeri?')) return;
        document.getElementById('hapus_gambar').value = '1';
        const currentWrap = document.getElementById('currentImageWrap');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        if (currentWrap) currentWrap.style.display = 'none';
        if (uploadPlaceholder) {
            uploadPlaceholder.style.display = 'flex';
            uploadPlaceholder.style.flexDirection = 'column';
            uploadPlaceholder.style.alignItems = 'center';
        }
    }
    </script>
</body>
</html>

