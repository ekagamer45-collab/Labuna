<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');
$currentUserId = (int)($_SESSION['user_id'] ?? 0);

try {
    $koneksi->exec("ALTER TABLE persebaran ADD COLUMN user_id BIGINT UNSIGNED NULL");
} catch (Throwable $e) {
    // Ignore if column already exists.
}
try {
    $koneksi->exec("ALTER TABLE persebaran ADD CONSTRAINT fk_persebaran_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL");
} catch (Throwable $e) {
    // Ignore if FK already exists or table is not ready.
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_lokasi'])) {
    $wilayah = trim((string)($_POST['wilayah'] ?? ''));
    $cabang = trim((string)($_POST['cabang'] ?? ''));
    $lat = trim((string)($_POST['lat'] ?? ''));
    $lng = trim((string)($_POST['lng'] ?? ''));

    if (!empty($wilayah) && !empty($cabang) && !empty($lat) && !empty($lng)) {
        try {
            $stmt = $koneksi->prepare("INSERT INTO persebaran (wilayah, cabang, lat, lng, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$wilayah, $cabang, $lat, $lng, $currentUserId > 0 ? $currentUserId : null]);
            header("Location: persebaran.php?status=success");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    if (!verify_csrf_token($_POST['_csrf'] ?? null)) {
        header("Location: persebaran.php?status=forbidden");
        exit;
    }

    $id = (int)$_POST['id'];
    try {
        $stmt = $koneksi->prepare("DELETE FROM persebaran WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: persebaran.php?status=deleted");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal menghapus data: " . $e->getMessage();
    }
}

// Seed default wilayah list requested by business team (insert only if missing)
try {
    $defaultPersebaran = [
        ['wilayah' => 'Bogor', 'cabang' => 'Bogor', 'lat' => -6.5950, 'lng' => 106.8167],
        ['wilayah' => 'Indramayu', 'cabang' => 'Indramayu', 'lat' => -6.3265, 'lng' => 108.3207],
        ['wilayah' => 'Pati', 'cabang' => 'Pati', 'lat' => -6.7487, 'lng' => 111.0379],
        ['wilayah' => 'Mojokerto', 'cabang' => 'Mojokerto', 'lat' => -7.4722, 'lng' => 112.4338],
        ['wilayah' => 'Sidoarjo', 'cabang' => 'Sidoarjo', 'lat' => -7.4469, 'lng' => 112.7183],
        ['wilayah' => 'Pasuruan', 'cabang' => 'Pasuruan', 'lat' => -7.6453, 'lng' => 112.9075],
        ['wilayah' => 'Bojonegoro', 'cabang' => 'Bojonegoro', 'lat' => -7.1500, 'lng' => 111.8817],
        ['wilayah' => 'Sorong Papua', 'cabang' => 'Sorong Papua', 'lat' => -0.8762, 'lng' => 131.2558],
        ['wilayah' => 'Palu Sulawesi', 'cabang' => 'Palu Sulawesi', 'lat' => -0.9003, 'lng' => 119.8779],
        ['wilayah' => 'Balikpapan Kalimantan', 'cabang' => 'Balikpapan Kalimantan', 'lat' => -1.2379, 'lng' => 116.8529],
        ['wilayah' => 'Samarinda Kalimantan', 'cabang' => 'Samarinda Kalimantan', 'lat' => -0.5022, 'lng' => 117.1537],
        ['wilayah' => 'Pangkalanbun Kalimantan', 'cabang' => 'Pangkalanbun Kalimantan', 'lat' => -2.6833, 'lng' => 111.6167],
        ['wilayah' => 'Pangkal Pinang Kepulauan Riau', 'cabang' => 'Pangkal Pinang Kepulauan Riau', 'lat' => -2.1291, 'lng' => 106.1138],
        ['wilayah' => 'Bandar Lampung', 'cabang' => 'Bandar Lampung', 'lat' => -5.4292, 'lng' => 105.2625],
        ['wilayah' => 'Lampung Utara', 'cabang' => 'Lampung Utara', 'lat' => -4.8250, 'lng' => 104.8817],
        ['wilayah' => 'Tulang Bawang Lampung', 'cabang' => 'Tulang Bawang Lampung', 'lat' => -4.4673, 'lng' => 105.1725],
    ];

    $existingWilayahStmt = $koneksi->query("SELECT LOWER(TRIM(wilayah)) AS wilayah_key FROM persebaran");
    $existingWilayahRows = $existingWilayahStmt->fetchAll(PDO::FETCH_ASSOC);
    $existingWilayah = [];
    foreach ($existingWilayahRows as $row) {
        $key = (string)($row['wilayah_key'] ?? '');
        if ($key !== '') {
            $existingWilayah[$key] = true;
        }
    }

    $insertDefaultStmt = $koneksi->prepare("INSERT INTO persebaran (wilayah, cabang, lat, lng, user_id) VALUES (?, ?, ?, ?, ?)");
    foreach ($defaultPersebaran as $item) {
        $key = strtolower(trim((string)$item['wilayah']));
        if (isset($existingWilayah[$key])) {
            continue;
        }
        $insertDefaultStmt->execute([
            $item['wilayah'],
            $item['cabang'],
            $item['lat'],
            $item['lng'],
            $currentUserId > 0 ? $currentUserId : null,
        ]);
        $existingWilayah[$key] = true;
    }
} catch (PDOException $e) {
    // Keep page working even when auto-seed fails.
}

// Fetch all distribution data for the list
$queryPersebaran = $koneksi->query("SELECT * FROM persebaran ORDER BY id ASC");
$listPersebaran = $queryPersebaran->fetchAll(PDO::FETCH_ASSOC);

// Format data for JS Map
$mapData = [];
foreach ($listPersebaran as $p) {
    $mapData[] = [
        'id' => $p['id'],
        'wilayah' => $p['wilayah'],
        'cabang' => $p['cabang'],
        'lat' => (float)$p['lat'],
        'lng' => (float)$p['lng']
    ];
}

$view = isset($_GET['view']) ? $_GET['view'] : 'list';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persebaran - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/persebaran.css?v=1203">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ArcGIS Maps SDK -->
    <link rel="stylesheet" href="https://js.arcgis.com/4.29/esri/themes/light/main.css">
    <script src="https://js.arcgis.com/4.29/"></script>
    
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>

    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content persebaran-page">
            <header class="header-top">
                <h2>Persebaran</h2>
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

            <div class="page-scroll-area persebaran-scroll-area">
                <?php if ($view == 'add'): ?>
                <!-- ADD LOCATION VIEW -->
                <div class="persebaran-container">
                    <div class="header-section">
                        <div class="header-text">
                            <h1>Tambah Lokasi Baru</h1>
                            <p>Pilih titik pada peta dan lengkapi detail informasi cabang</p>
                        </div>
                        <div class="header-actions">
                            <a href="persebaran.php" class="btn-cancel">Batal</a>
                            <button type="submit" form="form-persebaran" name="simpan_lokasi" class="btn-save-loc">Simpan Lokasi</button>
                        </div>
                    </div>

                    <div class="persebaran-scroll-body">
                        <div class="add-location-grid">
                        <!-- Map Column -->
                        <div class="map-picker-card">
                            <h3>Pilih Titik di Peta</h3>
                            <div class="map-container">
                                <div id="map-picker"></div>
                            </div>
                            <p class="map-hint"><i class="fa-solid fa-circle-info"></i> Klik peta untuk memindahkan pin.</p>
                        </div>

                        <!-- Form Column -->
                        <div class="form-card">
                            <h3>Informasi & Koordinat</h3>
                            <form id="form-persebaran" method="POST">
                                <div class="form-group">
                                    <label>Nama Wilayah / Kota</label>
                                    <input type="text" name="wilayah" placeholder="Contoh: Jakarta Selatan" required>
                                </div>
                                <div class="form-group">
                                    <label>Nama Cabang (Pisahkan dengan koma untuk banyak cabang)</label>
                                    <input type="text" name="cabang" placeholder="Contoh: Cabang A, Cabang B, Cabang C" required>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Latitude</label>
                                        <input type="text" name="lat" id="lat-field" value="-6.2088" required readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Longitude</label>
                                        <input type="text" name="lng" id="lng-field" value="106.8456" required readonly>
                                    </div>
                                </div>
                                <input type="hidden" name="simpan_lokasi" value="1">
                            </form>

                            <div class="info-banner">
                                <i class="fa-solid fa-compass"></i>
                                <span>Koordinat terisi otomatis saat pin peta digeser.</span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        let retryLeft = 60;
                        let mapViewRef = null;

                        function initAddMap() {
                            require([
                                "esri/Map",
                                "esri/views/MapView",
                                "esri/Graphic",
                                "esri/layers/GraphicsLayer",
                                "esri/rest/locator"
                            ], function(Map, MapView, Graphic, GraphicsLayer, locator) {
                        const locatorUrl = "https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer";
                        
                        const graphicsLayer = new GraphicsLayer();
                        const map = new Map({
                            basemap: "streets-navigation-vector",
                            layers: [graphicsLayer]
                        });

                        const view = new MapView({
                            container: "map-picker",
                            map: map,
                            center: [106.8456, -6.2088], // Longitude, Latitude
                            zoom: 13
                        });
                        mapViewRef = view;
                        window.__beforePageLeave = function() {
                            const viewToDestroy = mapViewRef;
                            mapViewRef = null;
                            if (viewToDestroy && typeof viewToDestroy.destroy === 'function') {
                                setTimeout(function() {
                                    try { viewToDestroy.destroy(); } catch (e) {}
                                }, 0);
                            }
                        };

                        let activeGraphic = null;

                        const updateFields = (lat, lng) => {
                            document.getElementById('lat-field').value = lat.toFixed(6);
                            document.getElementById('lng-field').value = lng.toFixed(6);
                        };

                        const addMarker = (lat, lng) => {
                            if (activeGraphic) graphicsLayer.remove(activeGraphic);

                            const point = {
                                type: "point",
                                longitude: lng,
                                latitude: lat
                            };

                            const markerSymbol = {
                                type: "simple-marker",
                                color: [214, 48, 49],
                                outline: { color: [255, 255, 255], width: 2 }
                            };

                            activeGraphic = new Graphic({
                                geometry: point,
                                symbol: markerSymbol
                            });

                            graphicsLayer.add(activeGraphic);
                        };

                        // Initial marker
                        addMarker(-6.2088, 106.8456);

                        // Auto-search from input
                        const wilayahInput = document.querySelector('input[name="wilayah"]');
                        let searchTimeout;

                        wilayahInput.addEventListener('input', function() {
                            clearTimeout(searchTimeout);
                            searchTimeout = setTimeout(() => {
                                const address = wilayahInput.value;
                                if (address.length > 3) {
                                    locator.addressToLocations(locatorUrl, {
                                        address: { "SingleLine": address },
                                        maxLocations: 1
                                    }).then(function(results) {
                                        if (results.length > 0) {
                                            const result = results[0];
                                            view.goTo({
                                                target: result.location,
                                                zoom: 12
                                            });
                                            addMarker(result.location.latitude, result.location.longitude);
                                            updateFields(result.location.latitude, result.location.longitude);
                                        }
                                    });
                                }
                            }, 1000);
                        });

                        view.on("click", function(event) {
                            const lat = event.mapPoint.latitude;
                            const lng = event.mapPoint.longitude;
                            addMarker(lat, lng);
                            updateFields(lat, lng);

                            // Reverse Geocoding to get City/Province
                            locator.locationToAddress(locatorUrl, {
                                location: event.mapPoint
                            }).then(function(response) {
                                if (response && response.attributes) {
                                    const city = response.attributes.City || "";
                                    const region = response.attributes.Region || "";
                                    const address = city ? (region ? city + ", " + region : city) : region;
                                    wilayahInput.value = address;
                                }
                            }).catch(function(err) {
                                console.error("Geocoding failed: ", err);
                            });
                        });
                            });
                        }

                        function bootAddMap() {
                            if (typeof require === 'function') {
                                window.requestAnimationFrame(initAddMap);
                                return;
                            }

                            if (retryLeft <= 0) return;
                            retryLeft -= 1;
                            setTimeout(bootAddMap, 120);
                        }

                        bootAddMap();
                    })();
                </script>

                <?php else: ?>
                <!-- LIST VIEW (ORIGINAL) -->
                <div class="persebaran-container">
                    <div class="header-section">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="persebaran-search" placeholder="Cari wilayah..." onkeyup="filterTable('persebaran-search', 'persebaran-table')">
                        </div>
                        <div class="toolbar-right">
                            <div class="showing-box">
                                <span>Showing</span>
                                <select>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                            <a href="?view=add" class="btn-add" onclick="window.loadPage('persebaran.php?view=add', 'persebaran'); return false;">
                                <i class="fa-solid fa-plus"></i> Tambah Data
                            </a>
                        </div>
                    </div>

                    <div class="persebaran-scroll-body">
                        <!-- Map Section -->
                        <div class="map-card">
                            <div id="map"></div>
                        </div>

                        <!-- Table Section -->
                        <div class="table-container">
                            <table class="persebaran-table">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>WILAYAH</th>
                                        <th>CABANG</th>
                                        <th>KOORDINAT</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($listPersebaran)): ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; padding: 30px; color: #888;">Belum ada data persebaran.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($listPersebaran as $p): ?>
                                            <tr>
                                                <td style="text-align: center; color: #888;"><?= $no++ ?></td>
                                                <td class="font-bold"><?= htmlspecialchars($p['wilayah']) ?></td>
                                                <td>
                                                    <?php 
                                                        $branches = explode(',', $p['cabang']);
                                                        $branchCount = count(array_filter(array_map('trim', $branches)));
                                                    ?>
                                                    <span class="badge aktif"><?= $branchCount ?> Cabang</span>
                                                </td>
                                                <td class="text-muted" title="<?= htmlspecialchars($p['lat'] . ', ' . $p['lng']) ?>">
                                                    <?= htmlspecialchars($p['lat']) ?>, <?= htmlspecialchars($p['lng']) ?>
                                                </td>
                                                <td>
                                                    <div class="action-btns">
                                                        <a href="edit_persebaran.php?id=<?= $p['id'] ?>" class="btn-edit" onclick="window.loadPage('edit_persebaran.php?id=<?= $p['id'] ?>', 'persebaran'); return false;"><i class="fa-solid fa-pen-to-square"></i></a>
                                                        <form method="POST" action="persebaran.php" style="display:inline;" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Apakah Anda yakin ingin menghapus ' . (string)$p['wilayah'] . '?'), ENT_QUOTES, 'UTF-8') ?>)">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                                            <button type="submit" class="btn-delete">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        let retryLeft = 60;
                        let mapViewRef = null;

                        function initListMap() {
                            require([
                                "esri/Map",
                                "esri/views/MapView",
                                "esri/Graphic",
                                "esri/layers/GraphicsLayer"
                            ], function(Map, MapView, Graphic, GraphicsLayer) {
                        
                        const graphicsLayer = new GraphicsLayer();
                        const map = new Map({
                            basemap: "streets-navigation-vector",
                            layers: [graphicsLayer]
                        });

                        const view = new MapView({
                            container: "map",
                            map: map,
                            center: [118.0149, -2.5489],
                            zoom: 5
                        });
                        mapViewRef = view;
                        window.__beforePageLeave = function() {
                            const viewToDestroy = mapViewRef;
                            mapViewRef = null;
                            if (viewToDestroy && typeof viewToDestroy.destroy === 'function') {
                                setTimeout(function() {
                                    try { viewToDestroy.destroy(); } catch (e) {}
                                }, 0);
                            }
                        };

                        const branches = <?= json_encode($mapData) ?>;
                        
                        branches.forEach(b => {
                            if (b.lat && b.lng) {
                                const point = {
                                    type: "point",
                                    longitude: parseFloat(b.lng),
                                    latitude: parseFloat(b.lat)
                                };

                                const markerSymbol = {
                                    type: "simple-marker",
                                    color: [214, 48, 49],
                                    outline: { color: [255, 255, 255], width: 2 }
                                };

                                const attributes = {
                                    Name: b.wilayah,
                                    Cabang: b.cabang
                                };

                                const popupTemplate = {
                                    title: "{Cabang}",
                                    content: "Wilayah: {Name}"
                                };

                                const graphic = new Graphic({
                                    geometry: point,
                                    symbol: markerSymbol,
                                    attributes: attributes,
                                    popupTemplate: popupTemplate
                                });

                                graphicsLayer.add(graphic);
                            }
                        });

                        if (branches.length > 0) {
                            view.when(() => {
                                view.goTo(graphicsLayer.graphics);
                            });
                        }
                            });
                        }

                        function bootListMap() {
                            if (typeof require === 'function') {
                                window.requestAnimationFrame(initListMap);
                                return;
                            }

                            if (retryLeft <= 0) return;
                            retryLeft -= 1;
                            setTimeout(bootListMap, 120);
                        }

                        bootListMap();
                    })();
                </script>
            <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>

