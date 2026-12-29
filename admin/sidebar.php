<?php
$current_page = basename($_SERVER['PHP_SELF']);
$sessionRole = strtolower((string)($_SESSION['role'] ?? ''));
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/img/d1e27e2756e93ffb7e7d8b1b9fd0dcf9-removebg-preview.png" alt="Labuna Logo">
    </div>


    <nav class="sidebar-menu">
        <div class="sidebar-indicator"></div>
        <ul id="menu-list">
            <li class="menu-item <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" data-target="dashboard">
                <a href="dashboard.php"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
            </li>
            <li class="menu-item <?= ($current_page == 'produk.php' || $current_page == 'add_produk.php') ? 'active' : '' ?>" data-target="produk">
                <a href="produk.php"><i class="fa-solid fa-cart-shopping"></i> <span>Produk</span></a>
            </li>
            <li class="menu-item <?= ($current_page == 'persebaran.php') ? 'active' : '' ?>" data-target="persebaran">
                <a href="persebaran.php"><i class="fa-solid fa-location-dot"></i> <span>Persebaran</span></a>
            </li>
            <li class="menu-item <?= ($current_page == 'galeri.php' || $current_page == 'add_galeri.php' || $current_page == 'edit_galeri.php') ? 'active' : '' ?>" data-target="galeri">
                <a href="galeri.php"><i class="fa-solid fa-images"></i> <span>Galeri</span></a>
            </li>
            <?php if ($sessionRole === 'owner'): ?>
            <li class="menu-item <?= ($current_page == 'user.php' || $current_page == 'add_user.php' || $current_page == 'edit_user.php') ? 'active' : '' ?>" data-target="user">
                <a href="user.php"><i class="fa-solid fa-user"></i> <span>User</span></a>
            </li>
            <?php endif; ?>
            <li class="menu-item <?= ($current_page == 'settings.php') ? 'active' : '' ?>" data-target="settings">
                <a href="settings.php"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="../logout.php" target="_top" class="no-spa" onclick="window.location.href='../logout.php'; return false;"><i class="fa-solid fa-right-from-bracket"></i> <span>Log Out</span></a>
    </div>

    <!-- Notifikasi Cookie Login -->
    <?php if (isset($_SESSION['cookie_login'])): ?>
        <div id="cookie-notice" style="position: fixed; bottom: 25px; right: 25px; background: #1a1c2e; color: #fff; padding: 15px 25px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); display: flex; align-items: center; gap: 15px; z-index: 10000; animation: slideInRightCookie 0.6s cubic-bezier(0.68, -0.55, 0.27, 1.55); border-left: 4px solid #d63031; font-family: 'Poppins', sans-serif;">
            <div style="background: rgba(214,48,49,0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="fa-solid fa-cookie-bite" style="color: #d63031; font-size: 18px;"></i>
            </div>
            <div style="min-width: 200px;">
                <p style="margin: 0; font-size: 13px; font-weight: 600; color: #fff;">Login Otomatis Berhasil</p>
                <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.6);">Web ini menggunakan cookie agar Anda tetap masuk.</p>
            </div>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #fff; cursor: pointer; opacity: 0.5; padding: 5px; transition: 0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.5">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <style>
            @keyframes slideInRightCookie {
                from { transform: translateX(120%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        </style>
        <script>
            setTimeout(() => {
                const notice = document.getElementById('cookie-notice');
                if (notice) {
                    notice.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55)';
                    notice.style.opacity = '0';
                    notice.style.transform = 'translateX(50px)';
                    setTimeout(() => notice.remove(), 800);
                }
            }, 6000);
        </script>
        <?php unset($_SESSION['cookie_login']); ?>
    <?php endif; ?>
</aside>