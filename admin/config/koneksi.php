<?php
/**
 * Koneksi Admin - PT Labuna Jaring Nusantara
 * Menggunakan file konfigurasi database terpadu
 */

// Load database configuration
require_once __DIR__ . '/database.php';

// Variable default untuk admin session
$userRow = null;
$userName = 'Admin';
$userEmail = '';
$userPhoto = '';
$userRole = 'Admin';

function ensure_admin_session_started(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

function csrf_token(): string {
    ensure_admin_session_started();

    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string)$_SESSION['_csrf_token'];
}

function verify_csrf_token(?string $token): bool {
    ensure_admin_session_started();

    $current = (string)($_SESSION['_csrf_token'] ?? '');
    $input = (string)$token;

    return $current !== '' && $input !== '' && hash_equals($current, $input);
}

function require_admin_login(string $redirect = '../index.php'): void {
    ensure_admin_session_started();

    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $redirect);
        exit;
    }
}

function get_current_role(): string {
    ensure_admin_session_started();

    return strtolower((string)($_SESSION['role'] ?? ''));
}

function require_roles(array $allowedRoles, string $redirect = 'dashboard.php'): void {
    require_admin_login('../index.php');

    $currentRole = get_current_role();
    $allowed = array_map(static fn($role) => strtolower((string)$role), $allowedRoles);
    if (!in_array($currentRole, $allowed, true)) {
        header('Location: ' . $redirect . '?error=unauthorized');
        exit;
    }
}

function require_owner(string $redirect = 'dashboard.php'): void {
    require_roles(['owner'], $redirect);
}

function get_current_admin_user(PDO $db): ?array {
    ensure_admin_session_started();

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        return null;
    }

    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

try {
    // Gunakan object $pdo yang sudah dibuat di database.php
    if (!$pdo instanceof PDO) {
        throw new PDOException('Objek koneksi database tidak valid.');
    }
    $koneksi = $pdo;
    
    ensure_admin_session_started();

    $userRow = get_current_admin_user($koneksi);
    
    $userName = $userRow['username'] ?? ($userRow['nama_lengkap'] ?? 'Admin');
    $userEmail = $userRow['email'] ?? '';
    $userPhoto = $userRow['foto'] ?? '';
    $userRole = !empty($userRow['role']) ? ucfirst($userRow['role']) : 'Admin';

} catch(PDOException $e) {
    die("Koneksi Gagal: " . $e->getMessage());
}

/**
 * Helper untuk mendapatkan foto profil user (Support Base64 di DB)
 */
function get_user_photo($foto, $relPath = '../assets/uploads/') {
    $defaultSvg = "<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'><rect width='120' height='120' fill='#f3f4f6'/><circle cx='60' cy='45' r='24' fill='#cfd4dc'/><rect x='25' y='78' width='70' height='30' rx='15' fill='#cfd4dc'/></svg>";
    $defaultAvatar = 'data:image/svg+xml;base64,' . base64_encode($defaultSvg);

    if (empty($foto)) return $defaultAvatar;
    // Jika foto adalah Base64 (dimulai dengan data:image)
    if (strpos($foto, 'data:image') === 0) return $foto;

    // Cek file legacy hanya jika memang masih ada di folder uploads.
    $safeFoto = basename($foto);
    $legacyCandidates = [
        __DIR__ . '/../assets/uploads/profile/' . $safeFoto,
        __DIR__ . '/../assets/uploads/' . $safeFoto,
    ];

    if (file_exists($legacyCandidates[0])) return '../assets/uploads/profile/' . $safeFoto;
    if (file_exists($legacyCandidates[1])) return '../assets/uploads/' . $safeFoto;

    return $defaultAvatar;
}

/**
 * Helper to get product image source
 * @param array $p Product data
 * @param string $relPath Relative path to assets from the calling script
 */
function get_produk_image($p, $relPath = '../assets/') {
    $fallbackPublic = '../../img/produk-botol-new.jpg';
    $fallbackAdmin = $relPath . 'img/welcome_hero.png';
    $gambarUrl = (string)($p['gambar_url'] ?? '');

    if ($gambarUrl === '') {
        return $fallbackPublic;
    }

    if (strpos($gambarUrl, 'data:image') === 0) {
        return $gambarUrl;
    }

    $cleanPath = ltrim(str_replace('\\', '/', $gambarUrl), '/');
    if (strpos($cleanPath, 'img/') !== 0 && strpos($cleanPath, 'uploads/') !== 0) {
        $cleanPath = 'img/' . $cleanPath;
    }

    $relativeCandidates = [
        '../../' . $cleanPath => __DIR__ . '/../../' . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath),
        $relPath . $cleanPath => __DIR__ . '/../assets/' . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath),
    ];

    foreach ($relativeCandidates as $relative => $absolute) {
        if (is_file($absolute)) {
            return $relative;
        }
    }

    return is_file(__DIR__ . '/../../img/produk-botol-new.jpg') ? $fallbackPublic : $fallbackAdmin;
}
?>