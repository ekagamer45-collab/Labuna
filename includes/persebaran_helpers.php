<?php

/**
 * Derive distribution category based on wilayah/cabang text.
 */
function classify_kategori_wilayah(string $wilayah, string $cabang = ''): string
{
    $normalizedWilayah = strtolower(trim($wilayah));
    $normalizedCabang = strtolower(trim($cabang));
    $normalized = trim($normalizedWilayah . ' ' . $normalizedCabang);

    $jawaKeywords = [
        'jawa',
        'jakarta',
        'banten',
        'bogor',
        'indramayu',
        'pati',
        'depok',
        'bekasi',
        'bandung',
        'cimahi',
        'cirebon',
        'tasikmalaya',
        'sukabumi',
        'semarang',
        'solo',
        'surakarta',
        'yogyakarta',
        'jogja',
        'sleman',
        'kulon progo',
        'bantul',
        'gunungkidul',
        'surabaya',
        'malang',
        'sidoarjo',
        'bangsal',
        'gresik',
        'mojokerto',
        'mojosari',
        'randubango',
        'bojonegoro',
        'kediri',
        'madiun',
        'pasuruan',
        'probolinggo',
    ];

    $luarJawaKeywords = [
        'sumatra',
        'lampung',
        'lampung utara',
        'tulang bawang',
        'kalimantan',
        'balikpapan',
        'samarinda',
        'pangkalanbun',
        'sulawesi',
        'palu',
        'papua',
        'sorong',
        'pangkal pinang',
        'kepulauan riau',
        'riau',
        'kepri',
    ];

    foreach ($luarJawaKeywords as $keyword) {
        if (strpos($normalized, $keyword) !== false) {
            return 'Luar Jawa';
        }
    }

    foreach ($jawaKeywords as $keyword) {
        if (strpos($normalized, $keyword) !== false) {
            return 'Jawa';
        }
    }

    return 'Luar Jawa';
}

/**
 * Transform DB rows into GeoJSON-compatible feature collection.
 *
 * @param array<int, array<string, mixed>> $rows
 * @return array<string, mixed>
 */
function build_persebaran_geojson(array $rows): array
{
    $features = [];

    foreach ($rows as $row) {
        $lat = isset($row['lat']) ? (float) $row['lat'] : 0.0;
        $lng = isset($row['lng']) ? (float) $row['lng'] : 0.0;
        $wilayah = isset($row['wilayah']) ? trim((string) $row['wilayah']) : '';
        $cabang = isset($row['cabang']) ? trim((string) $row['cabang']) : '';

        if ($wilayah === '' || $cabang === '' || $lat === 0.0 || $lng === 0.0) {
            continue;
        }

        $kategori = classify_kategori_wilayah($wilayah, $cabang);
        $pulau = ($kategori === 'Jawa') ? 'Jawa' : 'Luar Jawa';

        $wilayahParts = array_values(array_filter(array_map('trim', explode(',', $wilayah))));
        $kotaKabupaten = $wilayahParts[0] ?? $wilayah;
        $provinsi = $wilayahParts[count($wilayahParts) - 1] ?? $wilayah;

        $features[] = [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [$lng, $lat],
            ],
            'properties' => [
                'id' => (int) ($row['id'] ?? 0),
                'nama_lokasi' => $cabang,
                'kategori_wilayah' => $kategori,
                'kota_kabupaten' => $kotaKabupaten,
                'provinsi' => $provinsi,
                'pulau' => $pulau,
                'wilayah' => $wilayah,
                'cabang' => $cabang,
                'lat' => $lat,
                'lng' => $lng,
            ],
        ];
    }

    return [
        'type' => 'FeatureCollection',
        'features' => $features,
    ];
}
