<?php
session_start();
include 'config/koneksi.php';
$message = "";
$error = "";

if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));

    if (!empty($email)) {
        try {
            $stmt = $koneksi->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Generate 6 digit code
                $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $_SESSION['reset_user_id'] = (int)$user['id'];
              $_SESSION['reset_email'] = $email;
              $_SESSION['reset_code'] = $code;
              $_SESSION['reset_expires'] = $expires;

                // Simulate sending email
              $message = "Kode reset telah dibuat: <strong>$code</strong>. Silakan lanjut ke halaman reset.";
            } else {
                $error = "Email tidak terdaftar!";
            }
        } catch (PDOException $e) {
            $error = "Gagal: " . $e->getMessage();
        }
    } else {
        $error = "Silakan masukkan email Anda!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Kata Sandi</title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico">
  <link rel="shortcut icon" type="image/x-icon" href="../favicon.ico">
  <style>
    /* Reuse same styles from index.php */
    :root {
      --bg: #07070b;
      --panel: rgba(18, 18, 28, 0.72);
      --panel-border: rgba(255, 255, 255, 0.12);
      --text: #2c2c2c;
      --muted: rgba(50, 50, 50, 0.72);
      --line: rgba(0, 0, 0, 0.15);
      --accent: #ff0000;
      --accent-2: #ff3333;
      --accent-3: #cc0000;
    }
    * { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif; color: #ffffff; overflow: hidden; background: #1a1a1a; }
    .scene { position: relative; width: 100vw; height: 100vh; isolation: isolate; background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.2), rgba(20, 10, 5, 0.25)), url('assets/labuna-bg.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat; display: flex; align-items: center; justify-content: center; }
    .stars, .stars::before, .stars::after { position: absolute; inset: 0; content: ""; background-image: radial-gradient(circle at 10% 14%, rgba(255,255,255,0.5) 0 1px, transparent 1.5px), radial-gradient(circle at 20% 78%, rgba(255,255,255,0.32) 0 1px, transparent 1.5px), radial-gradient(circle at 28% 32%, rgba(255,255,255,0.28) 0 1px, transparent 1.5px), radial-gradient(circle at 45% 18%, rgba(255,255,255,0.44) 0 1px, transparent 1.5px), radial-gradient(circle at 58% 12%, rgba(255,255,255,0.32) 0 1px, transparent 1.5px), radial-gradient(circle at 72% 22%, rgba(255,255,255,0.28) 0 1px, transparent 1.5px); background-size: 100% 100%; pointer-events: none; opacity: 0.9; }
    .nebula { position: absolute; inset: 0; background: radial-gradient(circle at 70% 48%, rgba(255, 109, 36, 0.34), transparent 18%), radial-gradient(circle at 68% 56%, rgba(255, 167, 82, 0.28), transparent 14%); filter: blur(40px); opacity: 0.95; z-index: 0; }
    .card-wrap { position: relative; z-index: 1; width: 100%; max-width: 420px; display: grid; align-items: center; padding: 20px; }
    .card { position: relative; padding: 40px 36px; border: 1.5px solid rgba(255, 255, 255, 0.3); border-radius: 20px; background: rgba(255, 255, 255, 0); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1), inset 0 0 0 1px rgba(255, 255, 255, 0.5); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); overflow: hidden; }
    h1 { margin: 0 0 8px; font-size: 28px; font-weight: 700; letter-spacing: -0.5px; color: #ffffff; }
    .subtitle { margin: 0 0 28px; color: #ffffff; font-size: 14px; line-height: 1.5; font-weight: 400; }
    .field { width: 100%; display: flex; align-items: center; gap: 12px; padding: 0 16px; height: 48px; margin-bottom: 14px; border: 2px solid #e2e8f0; background: #f7fafc; color: #000000; outline: none; font-size: 15px; letter-spacing: 0.3px; border-radius: 10px; transition: all 0.3s ease; }
    .field:focus { border-color: #ef4444; background: white; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
    .btn { width: 100%; height: 48px; border: 0; color: white; font: inherit; font-size: 16px; font-weight: 700; letter-spacing: 0.5px; cursor: pointer; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 10px; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-top: 8px; }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 15px 35px rgba(239, 68, 68, 0.5); }
    .footer { margin-top: 20px; text-align: center; font-size: 14px; }
    .footer a { color: #ffffff; text-decoration: none; font-weight: 600; }
    .footer a:hover { color: #ef4444; }
  </style>
</head>
<body>
  <main class="scene">
    <div class="stars"></div>
    <div class="nebula"></div>

    <section class="card-wrap">
      <form class="card" method="POST">
        <h1>Lupa Sandi</h1>
        <p class="subtitle">Masukkan email Anda untuk menerima kode reset.</p>

        <?php if ($error): ?>
          <div style="background: rgba(255, 0, 0, 0.1); color: #ff3333; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid rgba(255, 0, 0, 0.2);">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <?php if ($message): ?>
          <div style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid rgba(34, 197, 94, 0.2);">
            <?= $message ?>
            <br><br>
            <a href="reset_password.php" style="color: #22c55e; font-weight: 700; text-decoration: underline;">Klik di sini untuk Reset Sandi</a>
          </div>
        <?php endif; ?>

        <input class="field" type="email" name="email" placeholder="Email Anda" required>

        <button class="btn" type="submit">Kirim Kode</button>

        <div class="footer">
          <a href="index.php">Kembali ke Login</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
