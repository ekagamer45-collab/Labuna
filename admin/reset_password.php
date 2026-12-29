<?php
session_start();
include 'config/koneksi.php';
$error = "";
$success = "";

$prefillCode = (string)($_SESSION['reset_code'] ?? '');
$prefillEmail = (string)($_SESSION['reset_email'] ?? '');
$resetUserId = (int)($_SESSION['reset_user_id'] ?? 0);
$sessionCode = (string)($_SESSION['reset_code'] ?? '');
$sessionExpires = (string)($_SESSION['reset_expires'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim((string)($_POST['code'] ?? ''));
    $new_password = (string)($_POST['password'] ?? '');
    $confirm_password = (string)($_POST['confirm_password'] ?? '');

    if (!empty($code) && !empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $error = "Konfirmasi kata sandi tidak cocok!";
        } else {
            try {
            $user = null;

            if ($resetUserId > 0 && $sessionCode !== '' && hash_equals($sessionCode, (string)$code) && ($sessionExpires === '' || strtotime($sessionExpires) === false || strtotime($sessionExpires) >= time())) {
              $stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
              $stmt->execute([$resetUserId]);
              $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            if ($user) {
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $update = $koneksi->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    $update->execute([$new_hash, $user['id']]);
              unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expires'], $_SESSION['reset_user_id']);
                    $success = "Kata sandi berhasil diperbarui! Silakan login.";
                } else {
                    $error = "Kode reset tidak valid atau sudah kedaluwarsa!";
                }
            } catch (PDOException $e) {
                $error = "Gagal: " . $e->getMessage();
            }
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Kata Sandi</title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico">
  <link rel="shortcut icon" type="image/x-icon" href="../favicon.ico">
  <style>
    /* Reuse same styles */
    :root { --bg: #07070b; --accent: #ff0000; }
    * { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif; color: #ffffff; overflow: hidden; background: #1a1a1a; }
    .scene { position: relative; width: 100vw; height: 100vh; background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.2), rgba(20, 10, 5, 0.25)), url('assets/labuna-bg.png'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; }
    .card-wrap { width: 100%; max-width: 420px; padding: 20px; z-index: 1; }
    .card { padding: 40px 36px; border: 1.5px solid rgba(255, 255, 255, 0.3); border-radius: 20px; backdrop-filter: blur(15px); background: rgba(255, 255, 255, 0); }
    h1 { margin: 0 0 8px; font-size: 28px; font-weight: 700; color: #fff; }
    .field { width: 100%; padding: 0 16px; height: 48px; margin-bottom: 14px; border: 2px solid #e2e8f0; background: #f7fafc; color: #000; outline: none; border-radius: 10px; }
    .field:focus { border-color: #ef4444; background: white; }
    .btn { width: 100%; height: 48px; border: 0; color: white; font-weight: 700; cursor: pointer; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 10px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4); margin-top: 8px; }
    .footer { margin-top: 20px; text-align: center; }
    .footer a { color: #fff; text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
  <main class="scene">
    <section class="card-wrap">
      <form class="card" method="POST">
        <h1>Reset Sandi</h1>
        <p style="font-size: 14px; margin-bottom: 25px;">Masukkan kode yang Anda terima dan kata sandi baru.</p>

        <?php if ($error): ?>
          <div style="background: rgba(255, 0, 0, 0.1); color: #ff3333; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid rgba(255, 0, 0, 0.2);">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid rgba(34, 197, 94, 0.2);">
            <?= $success ?>
          </div>
          <div class="footer"><a href="index.php">Klik di sini untuk Login</a></div>
        <?php else: ?>
          <input class="field" type="text" name="code" placeholder="6 Digit Kode Reset" required maxlength="6" value="<?= htmlspecialchars($prefillCode) ?>">
          <input class="field" type="password" name="password" placeholder="Kata Sandi Baru" required>
          <input class="field" type="password" name="confirm_password" placeholder="Konfirmasi Kata Sandi" required>

          <button class="btn" type="submit">Perbarui Sandi</button>
        <?php endif; ?>

        <div class="footer">
          <a href="index.php">Kembali ke Login</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
