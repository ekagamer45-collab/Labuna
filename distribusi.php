<?php
$page_title = 'Distribusi';

require_once 'includes/db.php';
require_once 'includes/persebaran_helpers.php';

$jawaLocations = [];
$luarJawaLocations = [];

$requiredJawaLocations = [
    'Bogor',
    'Indramayu',
    'Pati',
    'Mojokerto',
    'Sidoarjo',
    'Pasuruan',
    'Bojonegoro',
];

$requiredLuarJawaLocations = [
    'Sorong Papua',
    'Palu Sulawesi',
    'Balikpapan Kalimantan',
    'Samarinda Kalimantan',
    'Pangkalanbun Kalimantan',
    'Pangkal Pinang Kepulauan Riau',
    'Bandar Lampung',
    'Lampung Utara',
    'Tulang Bawang Lampung',
];

try {
    $stmt = $pdo->query('SELECT id, wilayah, cabang, lat, lng FROM persebaran ORDER BY id ASC');
    $geojson = build_persebaran_geojson($stmt->fetchAll());

    foreach ($geojson['features'] as $feature) {
        $props = $feature['properties'];
        $kota = trim((string)($props['kota_kabupaten'] ?? $props['wilayah'] ?? ''));
        $lokasi = trim((string)($props['nama_lokasi'] ?? $props['cabang'] ?? ''));

        $isPlaceholderLokasi = $lokasi === ''
            || preg_match('/^(a|n\\/?a|na|-|test)$/i', $lokasi)
            || mb_strlen($lokasi) <= 1;

        if ($isPlaceholderLokasi || strcasecmp($kota, $lokasi) === 0) {
            $label = $kota;
        } else {
            $label = $kota . ' - ' . $lokasi;
        }

        $kategori = classify_kategori_wilayah($kota, $lokasi);

        if ($kategori === 'Jawa') {
            $jawaLocations[] = $label;
        } else {
            $luarJawaLocations[] = $label;
        }
    }
} catch (Throwable $e) {
    // Keep static fallback when DB/table is unavailable.
}

$jawaLocations = array_values(array_unique(array_merge($requiredJawaLocations, $jawaLocations)));
$luarJawaLocations = array_values(array_unique(array_merge($requiredLuarJawaLocations, $luarJawaLocations)));

$totalLokasi = count($jawaLocations) + count($luarJawaLocations);

require_once 'includes/header.php';
?>

<section class="relative bg-inverse-surface py-20 px-6 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none"
         style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto relative z-10" data-aos="fade-down">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white/80 text-xs tracking-[0.2em] uppercase mb-4 anim-shine">Jaringan Logistik</span>
        <h1 class="font-headline font-extrabold text-5xl md:text-7xl text-white leading-tight">
            Distribusi <span class="text-red-500 italic">Kami</span>
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="max-w-3xl mb-12" data-aos="fade-up">
        <p class="text-on-surface-variant text-base md:text-lg leading-relaxed">
            Dengan jaringan distribusi yang menjangkau seluruh wilayah Indonesia, kami memastikan produk rempah premium tiba dalam kondisi terbaik ke tangan mitra dan konsumen.
            Saat ini terdapat <strong class="text-red-500 font-bold"><?= (int) $totalLokasi ?></strong> titik distribusi aktif yang tersinkron langsung dari panel admin.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <!-- Jawa -->
        <div class="bg-surface-container rounded-2xl p-8 border border-outline-variant anim-card shadow-sm" data-aos="fade-right" data-aos-duration="800">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-red-500 text-3xl animate-float" style="font-variation-settings: 'FILL' 1;">location_on</span>
                <h2 class="font-headline font-bold text-on-surface text-2xl">Pulau Jawa</h2>
            </div>
            <p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                Sebagai pusat operasional utama, kami memiliki jaringan logistik terkuat di Pulau Jawa dengan cakupan kota-kota besar dan daerah industri.
            </p>
            <ul class="text-on-surface-variant text-sm space-y-2.5 list-disc list-inside">
                <?php foreach ($jawaLocations as $location): ?>
                    <li class="hover:text-red-500 transition-colors cursor-default"><?= htmlspecialchars($location) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Luar Jawa -->
        <div class="bg-surface-container rounded-2xl p-8 border border-outline-variant anim-card shadow-sm" data-aos="fade-left" data-aos-duration="800">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-red-500 text-3xl animate-float" style="font-variation-settings: 'FILL' 1;">share_location</span>
                <h2 class="font-headline font-bold text-on-surface text-2xl">Luar Pulau Jawa</h2>
            </div>
            <p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                Kami memperluas jangkauan ke luar Pulau Jawa untuk mendukung pasar rempah di seluruh kepulauan Indonesia.
            </p>
            <ul class="text-on-surface-variant text-sm space-y-2.5 list-disc list-inside">
                <?php foreach ($luarJawaLocations as $location): ?>
                    <li class="hover:text-red-500 transition-colors cursor-default"><?= htmlspecialchars($location) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Map Card -->
    <div class="bg-white rounded-2xl overflow-hidden shadow-xl border border-outline-variant anim-card" data-aos="zoom-in" data-aos-duration="900">
        <div class="p-6 md:p-8 border-b border-outline-variant bg-gradient-to-r from-white to-red-50/30">
            <span class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-1 block">Live Coverage</span>
            <h3 class="font-headline font-bold text-on-surface text-2xl mb-1">Peta Persebaran</h3>
            <p class="text-on-surface-variant text-sm">Visualisasi titik distribusi dan persebaran produk Labuna di seluruh Indonesia.</p>
        </div>
        <div class="p-4 md:p-6">
            <div class="rounded-xl overflow-hidden border border-outline-variant shadow-inner mb-6" style="height: 440px;">
                <iframe src="peta_persebaran.html" class="w-full h-full border-0" title="Peta Persebaran Produk Labuna"></iframe>
            </div>
            <a href="peta_persebaran.html" target="_blank" class="inline-flex items-center gap-2 text-red-500 font-label font-bold text-xs uppercase tracking-widest hover:underline transition-all hover:translate-x-1">
                Buka Peta di Tab Baru
                <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 0;">open_in_new</span>
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
