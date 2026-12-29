<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

function table_exists(PDO $db, string $table): bool {
    try {
        $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
        $stmt->execute([$table]);
        return (int)$stmt->fetchColumn() > 0;
    } catch (Throwable $e) {
        return false;
    }
}

function safe_table_count(PDO $db, string $table): int {
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
        return 0;
    }

    try {
        return (int)($db->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn() ?: 0);
    } catch (Throwable $e) {
        return 0;
    }
}

// Fetch Dashboard Stats
$totalProduk = safe_table_count($koneksi, 'produk');
$totalUser = safe_table_count($koneksi, 'users');
$totalPersebaran = safe_table_count($koneksi, 'persebaran');

$mapPoints = [];
if (table_exists($koneksi, 'persebaran')) {
    try {
        $queryMap = $koneksi->query("SELECT * FROM persebaran");
        $mapPoints = $queryMap->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $mapPoints = [];
    }
}

$queryProduk = $koneksi->query("SELECT * FROM produk ORDER BY id DESC LIMIT 5");
$listProduk = $queryProduk->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ArcGIS Maps SDK -->
    <link rel="stylesheet" href="https://js.arcgis.com/4.29/esri/themes/light/main.css">
    <script src="https://js.arcgis.com/4.29/"></script>
    
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
    <style>
        #viewDiv {
            height: 100%;
            width: 100%;
        }
        .map-container {
            width: 100%;
            flex: 1;
            min-height: 350px; /* Force minimum height for SPA loading */
            background: #f0f0f0;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content dashboard-page">
            <header class="header-top">
                <h2>Dashboard</h2>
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

            <div class="page-scroll-area dashboard-scroll-area">
            <div class="dashboard-main-layout">
                <!-- Kolom Kiri: Banner, Stats, Map -->
                <div class="left-column">
                    <div class="welcome-banner">
                        <div class="banner-text">
                            <h1>Welcome back, <?= htmlspecialchars($userName) ?>!</h1>
                            <p>Anda dapat mulai mengelola dari sini!</p>
                            <a href="produk.php" class="btn-mulai">Mulai</a>
                        </div>
                        <img src="../assets/img/welcome_hero.png" alt="Welcome" class="banner-img">
                    </div>

                    <div class="stats-grid">
                        <div class="card card-orange">
                            <div>
                                <span>Total Produk</span>
                                <h2><?= $totalProduk ?></h2>
                            </div>
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <div class="card card-green">
                            <div>
                                <span>Persebaran</span>
                                <h2><?= $totalPersebaran ?></h2>
                            </div>
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="card card-blue">
                            <div>
                                <span>Total User</span>
                                <h2><?= $totalUser ?></h2>
                            </div>
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>

                    <div class="white-card">
                        <h3>Peta Persebaran Produk</h3>
                        <div class="map-container">
                            <div id="viewDiv"></div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Tabel Produk Terbaru (Full Height) -->
                <div class="right-column">
                    <div class="dark-card">
                        <h3>Produk Terbaru</h3>
                        <div class="product-list">
                            <?php foreach($listProduk as $p): ?>
                            <?php
                                $namaProduk = trim((string)($p['nama_produk'] ?? ''));
                                if ($namaProduk === '') $namaProduk = 'Produk #' . ($p['id'] ?? '?');
                                $hargaProduk = (int)($p['harga'] ?? 0);
                                $statusProduk = trim((string)($p['status'] ?? ''));
                                if ($statusProduk === '') $statusProduk = 'Aktif';
                                $statusClass = strtolower(str_replace(' ', '', $statusProduk));
                            ?>
                            <div class="product-item">
                                <img src="<?= get_produk_image($p) ?>" alt="Product">
                                <div class="product-meta">
                                    <span class="p-name"><?= htmlspecialchars($namaProduk) ?></span>
                                    <span class="p-price">Rp <?= number_format($hargaProduk, 0, ',', '.') ?></span>
                                </div>
                                <span class="badge <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($statusProduk) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        <script>
            (function() {
                let isMapInitialized = false;

                function initDashboardMap() {
                    if (isMapInitialized) return;
                    const mapDiv = document.getElementById("viewDiv");
                    if (!mapDiv || typeof require === "undefined") return;
                    isMapInitialized = true;

                    require(["esri/Map", "esri/views/MapView", "esri/Graphic", "esri/layers/GraphicsLayer"], function(Map, MapView, Graphic, GraphicsLayer) {
                        const graphicsLayer = new GraphicsLayer();
                        const map = new Map({ basemap: "streets-navigation-vector", layers: [graphicsLayer] });
                        const view = new MapView({
                            container: "viewDiv",
                            map: map,
                            center: [118.0149, -2.5489],
                            zoom: 4,
                            ui: { components: [] }
                        });
                        const points = <?= json_encode($mapPoints) ?>;
                        const simpleMarkerSymbol = {
                            type: "simple-marker",
                            color: [214, 48, 49],
                            outline: { color: [255, 255, 255], width: 1 },
                            size: "8px"
                        };

                        points.forEach((p) => {
                            if (p.lat && p.lng) {
                                const point = {
                                    type: "point",
                                    longitude: parseFloat(p.lng),
                                    latitude: parseFloat(p.lat)
                                };
                                const graphic = new Graphic({
                                    geometry: point,
                                    symbol: simpleMarkerSymbol,
                                    attributes: { Name: p.wilayah, Cabang: p.cabang },
                                    popupTemplate: {
                                        title: "{Cabang}",
                                        content: "Wilayah: {Name}"
                                    }
                                });
                                graphicsLayer.add(graphic);
                            }
                        });

                        view.when(function() {
                            if (points.length > 0) {
                                view.goTo(graphicsLayer.graphics).catch(function() {});
                            }
                        });
                    });
                }

                function waitArcGisAndInit(retryLeft) {
                    if (typeof require !== "undefined") {
                        initDashboardMap();
                        return;
                    }

                    if (retryLeft <= 0) return;
                    setTimeout(function() {
                        waitArcGisAndInit(retryLeft - 1);
                    }, 150);
                }

                waitArcGisAndInit(60);
            })();
        </script>
</body>
</html>

