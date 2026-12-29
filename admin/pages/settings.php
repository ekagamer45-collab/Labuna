<?php 
include '../config/koneksi.php'; 
require_admin_login();

function parse_size_to_bytes(string $size): int {
    $size = trim($size);
    if ($size === '') {
        return 0;
    }

    if (!preg_match('/^([0-9]+(?:\.[0-9]+)?)\s*([KMGTP]?)/i', $size, $matches)) {
        return 0;
    }

    $value = (float)$matches[1];
    $unit = strtoupper($matches[2] ?? '');
    $multiplier = 1;

    if ($unit === 'K') {
        $multiplier = 1024;
    } elseif ($unit === 'M') {
        $multiplier = 1024 * 1024;
    } elseif ($unit === 'G') {
        $multiplier = 1024 * 1024 * 1024;
    } elseif ($unit === 'T') {
        $multiplier = 1024 * 1024 * 1024 * 1024;
    } elseif ($unit === 'P') {
        $multiplier = 1024 * 1024 * 1024 * 1024 * 1024;
    }

    return (int)round($value * $multiplier);
}

function format_bytes_short(int $bytes): string {
    if ($bytes <= 0) {
        return 'tanpa batas khusus';
    }

    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $size = (float)$bytes;
    $unitIndex = 0;

    while ($size >= 1024 && $unitIndex < count($units) - 1) {
        $size /= 1024;
        $unitIndex++;
    }

    $precision = $size >= 10 || $unitIndex === 0 ? 0 : 1;
    return rtrim(rtrim(number_format($size, $precision, '.', ''), '0'), '.') . $units[$unitIndex];
}

// Ensure users.foto exists and can store base64 payload safely.
$hasFotoColumn = false;
try {
    $fotoType = $koneksi->query("SHOW COLUMNS FROM users LIKE 'foto'")->fetch(PDO::FETCH_ASSOC);
    if ($fotoType) {
        $hasFotoColumn = true;
        if (stripos((string)$fotoType['Type'], 'longtext') === false) {
            $koneksi->exec("ALTER TABLE users MODIFY foto LONGTEXT NULL");
        }
    } else {
        $koneksi->exec("ALTER TABLE users ADD COLUMN foto LONGTEXT NULL AFTER email");
        $hasFotoColumn = true;
    }
} catch (Throwable $schemaErr) {
    // Keep page usable even if schema check fails.
    $hasFotoColumn = false;
}

// Fetch current user data (assuming session has user ID, or using a placeholder)
$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId <= 0 || empty($userRow)) {
    header('Location: ../index.php');
    exit;
}

$userName = $userRow['username'] ?? 'Admin';
$userEmail = $userRow['email'] ?? ($userEmail ?? '');
$userPhoto = $hasFotoColumn ? (string)($userRow['foto'] ?? ($userPhoto ?? '')) : '';
$userRole = !empty($userRow['role']) ? ucfirst($userRow['role']) : ($userRole ?? 'Admin');
$defaultProfilePhoto = get_user_photo('');
$status = strtolower((string)($_GET['status'] ?? ''));
$statusText = '';

$uploadMaxBytes = parse_size_to_bytes((string)ini_get('upload_max_filesize'));
$postMaxBytes = parse_size_to_bytes((string)ini_get('post_max_size'));
$effectiveMaxBytes = 0;
if ($uploadMaxBytes > 0 && $postMaxBytes > 0) {
    $effectiveMaxBytes = min($uploadMaxBytes, $postMaxBytes);
} elseif ($uploadMaxBytes > 0) {
    $effectiveMaxBytes = $uploadMaxBytes;
} elseif ($postMaxBytes > 0) {
    $effectiveMaxBytes = $postMaxBytes;
}

$maxUploadLabel = format_bytes_short($effectiveMaxBytes);

if ($status === 'updated') {
    $statusText = 'Profil berhasil diperbarui.';
} elseif ($status === 'photo-removed') {
    $statusText = 'Foto profil berhasil dihapus.';
}

$formValues = [
    'username' => (string)($userRow['username'] ?? ''),
    'email' => (string)($userRow['email'] ?? ''),
];

// Migrate all legacy profile photo filenames to DB base64 so uploads can be safely cleaned.
if ($hasFotoColumn) {
    try {
        $legacyUsers = $koneksi->query("SELECT id, foto FROM users WHERE foto IS NOT NULL AND foto <> '' AND foto NOT LIKE 'data:image%'")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($legacyUsers as $legacyUser) {
            $safeFotoName = basename((string)$legacyUser['foto']);
            $candidatePaths = [
                __DIR__ . '/../assets/uploads/profile/' . $safeFotoName,
                __DIR__ . '/../assets/uploads/' . $safeFotoName,
            ];

            $resolvedPath = null;
            foreach ($candidatePaths as $path) {
                if (is_file($path)) {
                    $resolvedPath = $path;
                    break;
                }
            }

            if (!$resolvedPath) {
                continue;
            }

            $ext = strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                continue;
            }

            $binary = file_get_contents($resolvedPath);
            if ($binary === false) {
                continue;
            }

            $base64Foto = 'data:image/' . $ext . ';base64,' . base64_encode($binary);
            $stmtAll = $koneksi->prepare("UPDATE users SET foto = ? WHERE id = ?");
            $stmtAll->execute([$base64Foto, $legacyUser['id']]);
        }
    } catch (Throwable $migrateError) {
        // Keep settings page usable even if migration fails.
    }
}

// Migrate legacy profile photo filename into DB base64 to keep navbar profile source consistent.
if ($hasFotoColumn && !empty($userRow['foto']) && strpos((string)$userRow['foto'], 'data:image') !== 0) {
    $safeFotoName = basename($userRow['foto']);
    $legacyPath = __DIR__ . '/../assets/uploads/profile/' . $safeFotoName;
    if (!is_file($legacyPath)) {
        $legacyPath = __DIR__ . '/../assets/uploads/' . $safeFotoName;
    }
    if (is_file($legacyPath)) {
        $ext = strtolower(pathinfo($legacyPath, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed, true)) {
            $legacyData = file_get_contents($legacyPath);
            if ($legacyData !== false) {
                $base64Foto = 'data:image/' . $ext . ';base64,' . base64_encode($legacyData);
                $stmtFoto = $koneksi->prepare("UPDATE users SET foto = ? WHERE id = ?");
                $stmtFoto->execute([$base64Foto, $userId]);
                $userRow['foto'] = $base64Foto;
                $userPhoto = $base64Foto;
            }
        }
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $removePhoto = isset($_POST['remove_photo']) && $_POST['remove_photo'] === '1';
    $foto = $hasFotoColumn ? (string)($userRow['foto'] ?? '') : '';
    $formValues['username'] = $username;
    $formValues['email'] = $email;

    if ($username === '' || $email === '') {
        $error = 'Username dan email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } else {
        try {
            $stmtDuplicate = $koneksi->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ? LIMIT 1");
            $stmtDuplicate->execute([$username, $email, $userId]);
            if ($stmtDuplicate->fetch(PDO::FETCH_ASSOC)) {
                $error = 'Username atau email sudah digunakan akun lain.';
            }
        } catch (PDOException $e) {
            $error = 'Gagal memeriksa data akun: ' . $e->getMessage();
        }
    }

    if (!isset($error) && $removePhoto && $hasFotoColumn) {
        $foto = '';
    }

    if (!isset($error) && $hasFotoColumn && isset($_FILES['foto']) && (int)($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $uploadError = (int)($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError !== UPLOAD_ERR_OK) {
            if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
                $error = 'Ukuran foto melebihi batas server (' . $maxUploadLabel . ').';
            } else {
                $error = 'Upload foto gagal. Coba pilih file lain.';
            }
        } else {
            $allowedMimeTypes = [
                'image/jpeg' => 'jpeg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];
            $tmpFile = (string)($_FILES['foto']['tmp_name'] ?? '');
            $fileSize = (int)($_FILES['foto']['size'] ?? 0);
            $mimeType = $tmpFile !== '' ? (string)(mime_content_type($tmpFile) ?: '') : '';

            if ($fileSize <= 0) {
                $error = 'File foto tidak valid.';
            } elseif ($effectiveMaxBytes > 0 && $fileSize > $effectiveMaxBytes) {
                $error = 'Ukuran foto melebihi batas server (' . $maxUploadLabel . ').';
            } elseif (!isset($allowedMimeTypes[$mimeType])) {
                $error = 'Format foto harus JPG, PNG, GIF, atau WEBP.';
            } else {
                $data = file_get_contents($tmpFile);
                if ($data === false) {
                    $error = 'File foto tidak dapat dibaca.';
                } else {
                    $foto = 'data:' . $mimeType . ';base64,' . base64_encode($data);
                }
            }
        }
    }

    if (!isset($error)) {
        try {
            if ($password !== '') {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                if ($hasFotoColumn) {
                    $stmtUpdate = $koneksi->prepare("UPDATE users SET username = ?, email = ?, password_hash = ?, foto = ? WHERE id = ?");
                    $stmtUpdate->execute([$username, $email, $passwordHash, $foto, $userId]);
                } else {
                    $stmtUpdate = $koneksi->prepare("UPDATE users SET username = ?, email = ?, password_hash = ? WHERE id = ?");
                    $stmtUpdate->execute([$username, $email, $passwordHash, $userId]);
                }
            } else {
                if ($hasFotoColumn) {
                    $stmtUpdate = $koneksi->prepare("UPDATE users SET username = ?, email = ?, foto = ? WHERE id = ?");
                    $stmtUpdate->execute([$username, $email, $foto, $userId]);
                } else {
                    $stmtUpdate = $koneksi->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                    $stmtUpdate->execute([$username, $email, $userId]);
                }
            }

            header('Location: settings.php?status=' . ($removePhoto && $foto === '' ? 'photo-removed' : 'updated'));
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan profil: ' . $e->getMessage();
        }
    }
}

$profileImage = get_user_photo($hasFotoColumn ? ($userRow['foto'] ?? $userPhoto) : '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1408">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1404">
    <link rel="stylesheet" href="../assets/css/settings.css?v=1302">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
    <style>
        .settings-main {
            padding-top: 14px;
        }
        .settings-main .header-top {
            margin-bottom: 12px;
            padding: 10px 0 14px;
        }
        .settings-content-wrap {
            padding: 8px 0 20px;
        }
        .btn-save {
            background: #d63031;
            color: white;
            width: 100%;
        }
        .btn-save:hover { background: #b32526; }
        .btn-upload {
            background: #d63031;
        }
        .btn-upload:hover {
            background: #b32526;
        }
        .btn-delete-photo {
            color: #d63031;
        }
        .btn-delete-photo:hover {
            background: #fff5f4;
            border-color: rgba(214, 48, 49, 0.2);
        }
        .settings-card {
            max-width: 860px;
            margin: 0 auto;
        }
        .settings-hint {
            font-size: 12px;
            color: #888;
            margin-top: 6px;
        }
        .settings-file-input {
            display: none;
        }
        .settings-file-meta {
            margin-top: 10px;
            font-size: 12px;
            color: #64748b;
        }
        .profile-preview {
            overflow: hidden;
            border-radius: 50%;
        }
        .status-msg strong {
            font-weight: 700;
        }
        .status-msg {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
        }
        .status-success { background: #d4edda; color: #155724; }
        .status-error { background: #f8d7da; color: #721c24; }
        @media (max-width: 768px) {
            .settings-main .header-top {
                margin-bottom: 10px;
            }
            .settings-content-wrap {
                padding-bottom: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content settings-main">
            <header class="header-top">
                <h2>Settings</h2>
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

            <div class="page-scroll-area settings-scroll-area">
                <div class="settings-content-wrap settings-container">
                <div class="settings-card">
                    <div class="profile-upload-area" style="padding-bottom: 24px; margin-bottom: 24px; border-bottom: 1px solid #eee;">
                        <div class="profile-preview">
                            <img id="profile-preview-image" src="<?= htmlspecialchars($profileImage) ?>" alt="Foto Profil">
                        </div>
                        <div class="profile-info">
                            <h4><?= htmlspecialchars($userName) ?></h4>
                            <p><?= htmlspecialchars($userEmail) ?></p>
                        </div>
                        <div class="profile-actions">
                            <button type="button" class="btn-upload" id="trigger-photo-upload">Pilih Foto</button>
                            <button type="button" class="btn-delete-photo" id="remove-photo-button">Hapus Foto</button>
                        </div>
                    </div>

                    <?php if ($statusText !== ''): ?>
                        <div class="status-msg status-success"><strong>Berhasil.</strong> <?= htmlspecialchars($statusText) ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="status-msg status-error"><strong>Gagal.</strong> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="update_profile" value="1">
                        <input type="hidden" name="remove_photo" id="remove-photo-input" value="0">

                        <div class="settings-section">
                            <h3>Foto Profil</h3>
                            <div class="form-group">
                                <label for="foto">Upload Foto Baru</label>
                                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="settings-file-input">
                                <div class="settings-file-meta" id="selected-file-name">Belum ada file dipilih.</div>
                                <p class="settings-hint">Format: JPG, PNG, GIF, WEBP. Batas upload mengikuti server: <?= htmlspecialchars($maxUploadLabel) ?>.</p>
                            </div>
                        </div>

                        <div class="settings-section">
                            <h3>Informasi Akun</h3>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" value="<?= htmlspecialchars($formValues['username']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($formValues['email']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="settings-section">
                            <h3>Keamanan</h3>
                            <div class="form-group">
                                <label>Password Baru</label>
                                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" minlength="6">
                                <p class="settings-hint">Gunakan minimal 6 karakter untuk keamanan akun.</p>
                            </div>
                        </div>

                        <div class="form-footer">
                            <button type="submit" name="update_profile" class="btn-save">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        (function() {
            const fileInput = document.getElementById('foto');
            const triggerButton = document.getElementById('trigger-photo-upload');
            const removeButton = document.getElementById('remove-photo-button');
            const removeInput = document.getElementById('remove-photo-input');
            const fileNameText = document.getElementById('selected-file-name');
            const previewImage = document.getElementById('profile-preview-image');
            const defaultPhoto = <?= json_encode($defaultProfilePhoto) ?>;

            function syncVisibleAvatars(src) {
                document.querySelectorAll('.user-profile .up-avatar img, #profile-preview-image').forEach((img) => {
                    img.src = src;
                });
            }

            if (!fileInput || !triggerButton || !removeButton || !removeInput || !fileNameText || !previewImage) {
                return;
            }

            triggerButton.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                const file = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
                removeInput.value = '0';

                if (!file) {
                    fileNameText.textContent = 'Belum ada file dipilih.';
                    syncVisibleAvatars(<?= json_encode($profileImage) ?>);
                    return;
                }

                fileNameText.textContent = file.name;
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (event.target && typeof event.target.result === 'string') {
                        syncVisibleAvatars(event.target.result);
                    }
                };
                reader.readAsDataURL(file);
            });

            removeButton.addEventListener('click', function() {
                removeInput.value = '1';
                fileInput.value = '';
                fileNameText.textContent = 'Foto akan dihapus saat disimpan.';
                syncVisibleAvatars(defaultPhoto);
            });
        })();
    </script>
</body>
</html>

