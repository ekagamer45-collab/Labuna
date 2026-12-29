<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/persebaran_helpers.php';

try {
    $stmt = $pdo->query('SELECT id, wilayah, cabang, lat, lng FROM persebaran ORDER BY id ASC');
    $rows = $stmt->fetchAll();

    echo json_encode(build_persebaran_geojson($rows), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'type' => 'FeatureCollection',
        'features' => [],
        'error' => 'Gagal memuat data persebaran dari database.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
