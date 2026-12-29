<?php
session_start();
require_once 'config/database.php';
/** @var PDO $pdo */
$error = "";

$text = [
  'title' => 'Masuk',
  'identity' => 'Email atau username',
  'password' => 'Kata sandi',
  'show' => 'Lihat',
  'hide' => 'Sembunyikan',
  'remember' => 'Ingat saya',
  'forgot' => 'Lupa kata sandi',
  'submit' => 'Masuk',
  'invalid_credentials' => 'Username atau password salah!',
  'login_failed' => 'Gagal memproses login. Silakan coba lagi.',
  'required_fields' => 'Field harus diisi!',
];

$dashboard_url = 'pages/dashboard.php';
$forgot_url = 'forgot_password.php';

if (isset($_SESSION['user_id'])) {
  header("Location: " . $dashboard_url);
    exit;
}

if (isset($_COOKIE['user_id'])) {
  $c_id = (int) $_COOKIE['user_id'];
    
  try {
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$c_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['cookie_login'] = true; 
      header("Location: " . $dashboard_url);
      exit;
    }
  } catch (PDOException $e) {}
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username_input = trim((string)($_POST['identity'] ?? ''));
  $password_input = (string)($_POST['password'] ?? '');
  $remember = isset($_POST['remember_me']);

    if (!empty($username_input) && !empty($password_input)) {
        try {
      $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
      $stmt->execute([$username_input, $username_input]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      $isPasswordValid = false;
      if ($user) {
        $storedPassword = (string)($user['password_hash'] ?? '');
        $isPasswordValid = password_verify($password_input, $storedPassword) || hash_equals($storedPassword, $password_input);
      }

      if ($user && $isPasswordValid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

            if ($remember) {
            $waktu = time() + (30 * 24 * 3600); 
          setcookie('user_id', (string)$user['id'], [
        'expires' => $waktu,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
          ]);
            } else {
          setcookie('user_id', '', time() - 3600, '/');
            }

                header("Location: " . $dashboard_url);
                exit;
            } else {
                $error = $text['invalid_credentials'];
            }
        } catch (PDOException $e) {
              $error = $text['login_failed'];
        }
    } else {
            $error = $text['required_fields'];
    }
}
?>
<!doctype html>
        <html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
          <title><?= htmlspecialchars($text['title'], ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico">
  <link rel="shortcut icon" type="image/x-icon" href="../favicon.ico">
  <style>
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

    * {
      box-sizing: border-box;
    }

    html, body {
      min-height: 100%;
      height: auto;
      margin: 0;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
      color: #ffffff;
      overflow-x: hidden;
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
      background: #1a1a1a;
    }

    .scene {
      position: relative;
      width: 100vw;
      min-height: 100dvh;
      height: auto;
      isolation: isolate;
      background-image: 
        linear-gradient(135deg, rgba(0, 0, 0, 0.2), rgba(20, 10, 5, 0.25)),
        url('assets/labuna-bg.png');
      background-size: cover;
      background-position: center;
      background-attachment: scroll;
      background-repeat: no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 0;
    }

    .stars,
    .stars::before,
    .stars::after {
      position: absolute;
      inset: 0;
      content: "";
      background-image:
        radial-gradient(circle at 10% 14%, rgba(255,255,255,0.5) 0 1px, transparent 1.5px),
        radial-gradient(circle at 20% 78%, rgba(255,255,255,0.32) 0 1px, transparent 1.5px),
        radial-gradient(circle at 28% 32%, rgba(255,255,255,0.28) 0 1px, transparent 1.5px),
        radial-gradient(circle at 45% 18%, rgba(255,255,255,0.44) 0 1px, transparent 1.5px),
        radial-gradient(circle at 58% 12%, rgba(255,255,255,0.32) 0 1px, transparent 1.5px),
        radial-gradient(circle at 72% 22%, rgba(255,255,255,0.28) 0 1px, transparent 1.5px),
        radial-gradient(circle at 82% 35%, rgba(255,255,255,0.3) 0 1px, transparent 1.5px),
        radial-gradient(circle at 88% 66%, rgba(255,255,255,0.22) 0 1px, transparent 1.5px),
        radial-gradient(circle at 12% 48%, rgba(255,255,255,0.18) 0 1px, transparent 1.5px),
        radial-gradient(circle at 35% 70%, rgba(255,255,255,0.2) 0 1px, transparent 1.5px);
      background-size: 100% 100%;
      pointer-events: none;
      opacity: 0.9;
    }

    .planet {
      display: none;
      position: absolute;
      top: -10vh;
      right: -10vw;
      width: min(58vw, 820px);
      aspect-ratio: 1;
      border-radius: 50%;
      background:
        radial-gradient(circle at 32% 28%, rgba(255,255,255,0.95) 0, rgba(255,255,255,0.55) 11%, transparent 15%),
        radial-gradient(circle at 40% 36%, rgba(255, 226, 189, 0.96) 0, rgba(255, 141, 70, 0.92) 19%, rgba(201, 71, 18, 0.9) 45%, rgba(46, 16, 10, 0.9) 68%, rgba(6, 6, 10, 1) 100%);
      box-shadow:
        inset -40px -55px 110px rgba(255, 255, 255, 0.06),
        inset 32px 22px 90px rgba(255, 176, 95, 0.2),
        0 0 120px rgba(255, 129, 51, 0.18);
      filter: blur(0.15px);
      transform: translate(12%, -2%);
      z-index: 0;
    }

    .planet::after {
      position: absolute;
      inset: 0;
      content: "";
      border-radius: 50%;
      background:
        linear-gradient(145deg, transparent 0 42%, rgba(255,255,255,0.06) 52%, transparent 58%),
        radial-gradient(circle at 56% 63%, rgba(255, 208, 155, 0.44), transparent 26%),
        radial-gradient(circle at 70% 72%, rgba(255, 109, 36, 0.4), transparent 34%);
      mix-blend-mode: screen;
      opacity: 0.7;
    }

    .nebula {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 70% 48%, rgba(255, 109, 36, 0.34), transparent 18%),
        radial-gradient(circle at 68% 56%, rgba(255, 167, 82, 0.28), transparent 14%),
        radial-gradient(circle at 83% 54%, rgba(255, 255, 255, 0.16), transparent 10%);
      filter: blur(40px);
      opacity: 0.95;
      z-index: 0;
    }

    .card-wrap {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
      display: grid;
      align-items: center;
      padding: 20px;
    }

    .card {
      position: relative;
      padding: 40px 36px;
      border: 1.5px solid rgba(255, 255, 255, 0.3);
      border-radius: 20px;
      background: rgba(255, 255, 255, 0);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      overflow: hidden;
      max-width: 420px;
    }

    .card::before {
      position: absolute;
      top: -50%;
      right: -20%;
      width: 300px;
      height: 300px;
      content: "";
      background: radial-gradient(circle, rgba(239, 68, 68, 0.08), transparent 70%);
      border-radius: 50%;
      pointer-events: none;
    }

    h1 {
      margin: 0 0 8px;
      font-size: 28px;
      font-weight: 700;
      letter-spacing: -0.5px;
      color: #ffffff;
    }

    .subtitle {
      margin: 0 0 28px;
      color: #ffffff;
      font-size: 14px;
      line-height: 1.5;
      font-weight: 400;
    }

    .field {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 16px;
      height: 48px;
      margin-bottom: 14px;
      border: 2px solid #e2e8f0;
      background: #f7fafc;
      color: #000000;
      outline: none;
      font-size: 15px;
      letter-spacing: 0.3px;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .field:focus {
      border-color: #ef4444;
      background: white;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .field::placeholder {
      color: #000000;
    }

    .field-row {
      position: relative;
    }

    .field-row .field {
      padding-right: 58px;
    }

    .toggle {
      position: absolute;
      top: 50%;
      right: 16px;
      transform: translateY(-50%);
      border: 0;
      background: transparent;
      color: #ffffff;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      padding: 4px 8px;
      transition: color 0.2s ease;
    }

    .toggle:hover {
      color: #ef4444;
    }

    .footer a {
      color: #ffffff;
      text-decoration: none;
    }

    .options-row a,
    .options-row a:visited {
      color: #ffffff;
      text-decoration: none;
      transition: color 0.25s ease;
    }

    .options-row a:hover,
    .options-row a:active {
      color: #ff0000;
      text-shadow: 0 0 15px rgba(255, 0, 0, 0.8);
      font-weight: 600;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .btn {
      width: 100%;
      height: 48px;
      border: 0;
      color: white;
      font: inherit;
      font-size: 16px;
      font-weight: 700;
      letter-spacing: 0.5px;
      cursor: pointer;
      background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      margin-top: 8px;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(239, 68, 68, 0.5);
    }

    .btn:active {
      transform: translateY(0);
    }

    .options-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin: 4px 0 12px;
      font-size: 0.72rem;
      color: #ffffff;
    }

    .check-item {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      user-select: none;
    }

    .check-item input {
      width: 14px;
      height: 14px;
      margin: 0;
      accent-color: #ff0000;
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 14px 0 12px;
      color: #ffffff;
      font-size: 0.72rem;
      text-transform: lowercase;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: rgba(255,255,255,0.1);
    }

    .social {
      width: 100%;
      height: 26px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border: 1px solid rgba(255,255,255,0.16);
      background: rgba(255,255,255,0.08);
      color: rgba(255,255,255,0.9);
      font: inherit;
      cursor: pointer;
    }

    .apple {
      width: 13px;
      height: 13px;
      fill: currentColor;
    }

    .footer {
      margin-top: 16px;
      text-align: center;
      font-size: 0.72rem;
      color: #ffffff;
    }

    .footer a {
      color: #ffffff;
      font-weight: 600;
    }

    @media (max-width: 640px) {
      .card {
        padding: 32px 24px;
      }

      h1 {
        font-size: 24px;
      }

      .field {
        height: 44px;
        padding: 0 14px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <main class="scene">
    <div class="stars"></div>
    <div class="nebula"></div>
    <div class="planet" aria-hidden="true"></div>

    <section class="card-wrap">
      <form class="card" method="POST">
        <h1><?= htmlspecialchars($text['title'], ENT_QUOTES, 'UTF-8') ?></h1>

        <?php if ($error): ?>
          <div style="background: rgba(255, 0, 0, 0.1); color: #ff3333; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid rgba(255, 0, 0, 0.2);">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <input class="field" type="text" name="identity" placeholder="<?= htmlspecialchars($text['identity'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="username">

        <div class="field-row">
          <input class="field" id="password" type="password" name="password" placeholder="<?= htmlspecialchars($text['password'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="current-password">
          <button class="toggle" type="button" id="togglePassword" data-show="<?= htmlspecialchars($text['show'], ENT_QUOTES, 'UTF-8') ?>" data-hide="<?= htmlspecialchars($text['hide'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($text['show'], ENT_QUOTES, 'UTF-8') ?></button>
        </div>

        <div class="options-row">
          <label class="check-item">
            <input type="checkbox" name="remember_me">
            <span><?= htmlspecialchars($text['remember'], ENT_QUOTES, 'UTF-8') ?></span>
          </label>
          <a href="<?= htmlspecialchars($forgot_url, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($text['forgot'], ENT_QUOTES, 'UTF-8') ?></a>
        </div>

        <button class="btn" type="submit"><?= htmlspecialchars($text['submit'], ENT_QUOTES, 'UTF-8') ?></button>
      </form>
    </section>
  </main>

  <script>
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const showText = togglePassword.dataset.show;
    const hideText = togglePassword.dataset.hide;

    togglePassword.addEventListener('click', () => {
      const isHidden = password.type === 'password';
      password.type = isHidden ? 'text' : 'password';
      togglePassword.textContent = isHidden ? hideText : showText;
    });
  </script>
</body>
</html>