<?php 
include '../config/koneksi.php'; 
require_admin_login();

$userRowSafe = $userRow ?? [];
$userName = $userName ?? ($userRowSafe['username'] ?? ($userRowSafe['nama_lengkap'] ?? 'Admin'));
$userPhoto = $userPhoto ?? ($userRowSafe['foto'] ?? '');
$userRole = $userRole ?? (!empty($userRowSafe['role']) ? ucfirst($userRowSafe['role']) : 'Admin');

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header("Location: persebaran.php");
    exit;
}

// Fetch existing data
$stmt = $koneksi->prepare("SELECT * FROM persebaran WHERE id = ?");
$stmt->execute([$id]);
$lokasi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lokasi) {
    header("Location: persebaran.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_lokasi'])) {
    $wilayah = trim((string)($_POST['wilayah'] ?? ''));
    $cabang = trim((string)($_POST['cabang'] ?? ''));
    $lat = trim((string)($_POST['lat'] ?? ''));
    $lng = trim((string)($_POST['lng'] ?? ''));

    if (!empty($wilayah) && !empty($cabang) && !empty($lat) && !empty($lng)) {
        try {
            $stmt = $koneksi->prepare("UPDATE persebaran SET wilayah = ?, cabang = ?, lat = ?, lng = ? WHERE id = ?");
            $stmt->execute([$wilayah, $cabang, $lat, $lng, $id]);
            header("Location: persebaran.php?status=updated");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lokasi - Labuna</title>
    <link rel="icon" type="image/x-icon" href="../../favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=1409">
    <link rel="stylesheet" href="../assets/css/sidebar.css?v=1405">
    <link rel="stylesheet" href="../assets/css/user.css?v=1207"> <!-- Reusing table/form styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://js.arcgis.com/4.29/esri/themes/light/main.css">
    <script src="https://js.arcgis.com/4.29/"></script>
    <script src="../assets/js/sidebar.js?v=2103" defer></script>
</head>
<body>
    <div class="layout-wrapper">
        <?php include '../sidebar.php'; ?>

        <main class="main-content">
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

            <div class="add-produk-container">
                <div class="add-header">
                    <div class="add-header-text">
                        <h1>Edit Lokasi Persebaran</h1>
                        <p>Perbarui koordinat dan informasi cabang Labuna.</p>
                    </div>
                    <div class="add-actions">
                        <a href="persebaran.php" class="btn-cancel" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">Batal</a>
                        <button type="submit" form="form-edit-persebaran" name="update_lokasi" class="btn-save">Simpan Perubahan</button>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: 1fr 400px; gap: 25px; margin-top: 20px;">
                    <!-- Map Picker -->
                    <div class="form-card" style="padding: 0; overflow: hidden; height: 500px; position: relative;">
                        <div id="map-picker" style="height: 100%; width: 100%;"></div>
                        <div style="position: absolute; bottom: 20px; left: 20px; background: white; padding: 10px 15px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-size: 12px; z-index: 10;">
                            <i class="fa-solid fa-circle-info" style="color: #d63031;"></i> Klik peta untuk memindahkan titik.
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="form-card" style="padding: 25px;">
                        <h3>Detail Wilayah</h3>
                        <form id="form-edit-persebaran" method="POST">
                            <input type="hidden" name="update_lokasi" value="1">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Wilayah</label>
                                <input type="text" name="wilayah" value="<?= htmlspecialchars($lokasi['wilayah']) ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Cabang (Pisahkan dengan koma untuk banyak cabang)</label>
                                <input type="text" name="cabang" value="<?= htmlspecialchars($lokasi['cabang']) ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" placeholder="Contoh: Cabang A, Cabang B" required>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Latitude</label>
                                    <input type="text" name="lat" id="lat-field" value="<?= htmlspecialchars($lokasi['lat']) ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;" readonly>
                                </div>
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Longitude</label>
                                    <input type="text" name="lng" id="lng-field" value="<?= htmlspecialchars($lokasi['lng']) ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                (function() {
                    let retryLeft = 60;
                    let mapViewRef = null;
                    const initialLat = <?= json_encode((float)$lokasi['lat']) ?>;
                    const initialLng = <?= json_encode((float)$lokasi['lng']) ?>;

                    function initEditMap() {
                        require([
                            "esri/Map",
                            "esri/views/MapView",
                            "esri/Graphic",
                            "esri/layers/GraphicsLayer",
                            "esri/rest/locator"
                        ], function(Map, MapView, Graphic, GraphicsLayer, locator) {
                            const locatorUrl = "https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer";
                            const graphicsLayer = new GraphicsLayer();
                            const map = new Map({ basemap: "streets-navigation-vector", layers: [graphicsLayer] });

                            const view = new MapView({
                                container: "map-picker",
                                map: map,
                                center: [initialLng, initialLat],
                                zoom: 12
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

                            const markerSymbol = { type: "simple-marker", color: [214, 48, 49], outline: { color: [255, 255, 255], width: 2 } };

                            const addMarker = (lat, lng) => {
                                graphicsLayer.removeAll();
                                const point = { type: "point", longitude: lng, latitude: lat };
                                const graphic = new Graphic({ geometry: point, symbol: markerSymbol });
                                graphicsLayer.add(graphic);
                                document.getElementById('lat-field').value = lat.toFixed(6);
                                document.getElementById('lng-field').value = lng.toFixed(6);
                            };

                            // Initial Graphic
                            addMarker(initialLat, initialLng);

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
                                                view.goTo({ target: result.location, zoom: 12 });
                                                addMarker(result.location.latitude, result.location.longitude);
                                            }
                                        }).catch(function() {});
                                    }
                                }, 1000);
                            });

                            view.on("click", function(event) {
                                const lat = event.mapPoint.latitude;
                                const lng = event.mapPoint.longitude;
                                addMarker(lat, lng);

                                // Reverse Geocoding
                                locator.locationToAddress(locatorUrl, { location: event.mapPoint }).then(function(response) {
                                    if (response && response.attributes) {
                                        const city = response.attributes.City || "";
                                        const region = response.attributes.Region || "";
                                        wilayahInput.value = city ? (region ? city + ", " + region : city) : region;
                                    }
                                }).catch(function() {});
                            });
                        });
                    }

                    function bootEditMap() {
                        if (typeof require === 'function') {
                            window.requestAnimationFrame(initEditMap);
                            return;
                        }
                        if (retryLeft <= 0) return;
                        retryLeft -= 1;
                        setTimeout(bootEditMap, 120);
                    }

                    bootEditMap();
                })();
            </script>
        </main>
    </div>
</body>
</html>

