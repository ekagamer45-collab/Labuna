<?php
$page_title = 'Galery';
require_once 'includes/header.php';
require_once 'includes/db.php';

// Load gallery from DB; fallback to static images if table empty or unavailable
$galleryFromDB = [];
try {
    $stmtGaleri = $pdo->query("SELECT judul, deskripsi, gambar_url FROM galeri WHERE gambar_url != '' ORDER BY urutan ASC, id ASC");
    $galleryFromDB = $stmtGaleri->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    // Table may not exist yet — fallback below
}

$galleryItems = [];
foreach ($galleryFromDB as $img) {
    $rawUrl = trim((string)($img['gambar_url'] ?? ''));
    if ($rawUrl === '') {
        continue;
    }

    if (preg_match('#^https?://#i', $rawUrl)) {
        $img['gambar_url'] = $rawUrl;
        $galleryItems[] = $img;
        continue;
    }

    $pathOnly = parse_url($rawUrl, PHP_URL_PATH) ?: $rawUrl;
    $relativePath = ltrim(str_replace('\\', '/', $pathOnly), '/');
    if ($relativePath === '') {
        continue;
    }

    $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (!is_file($absolutePath)) {
        continue;
    }

    $img['gambar_url'] = $relativePath;
    $galleryItems[] = $img;
}

?>

<section class="bg-background min-h-screen py-16 px-6 relative overflow-hidden">
        <!-- Decorative Shape from Frame 17.svg -->
        <div class="hidden md:block absolute -top-20 -left-32 w-[650px] h-[500px] opacity-40 z-0 pointer-events-none select-none">
            <svg width="1297" height="1000" viewBox="0 0 1297 1000" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="13" y="3" width="1280" height="997" fill="#FFF8F4"/>
                <g filter="url(#filter0_d_564_404)">
                    <path d="M12.0186 3H1293V70H12.0186V3Z" fill="#FFF8F4"/>
                </g>
            </svg>
        </div>
    <div class="max-w-5xl mx-auto relative z-10">
        <!-- Title badge -->
        <div class="flex flex-col items-center mb-14 gap-3" data-aos="fade-down" data-aos-duration="800">
            <span class="text-red-500 font-semibold text-sm tracking-[0.25em] uppercase anim-shine px-4 py-1 rounded-full bg-red-50 border border-red-200">Dokumentasi Kami</span>
            <h1 class="relative bg-red-500 text-white font-extrabold text-3xl px-12 py-3 rounded-full shadow-lg tracking-wide animate-pulse-glow">
                Gallery
                <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-3/4 h-1 bg-red-300 rounded-full blur-sm opacity-70"></span>
            </h1>
            <p class="text-on-surface-variant text-sm mt-1 text-center max-w-md">Sekilas pandang dokumentasi kemitraan, produk &amp; fasilitas PT Labuna Jaring Nusantara</p>
        </div>

        <!-- 2x2 Grid with Staggered Zoom & Hover Caption -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <?php if (!empty($galleryItems)): ?>
                <?php foreach ($galleryItems as $idx => $img): ?>
                <div class="rounded-2xl overflow-hidden shadow-lg group relative anim-card border border-outline-variant/60 bg-white" data-aos="zoom-in" data-aos-delay="<?= ($idx % 2) * 120 + 50 ?>">
                    <div class="overflow-hidden h-72">
                        <img
                            src="<?= htmlspecialchars($img['gambar_url']) ?>"
                            alt="<?= htmlspecialchars($img['judul']) ?>"
                            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                            loading="lazy"
                        />
                    </div>
                    <!-- Hover overlay with title -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6 pointer-events-none">
                        <span class="text-red-400 text-xs font-bold uppercase tracking-widest transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300">Dokumentasi</span>
                        <h3 class="text-white font-headline font-bold text-lg transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300 delay-75"><?= htmlspecialchars($img['judul']) ?></h3>
                        <?php if (!empty($img['deskripsi'])): ?>
                        <p class="text-white/80 text-xs mt-1 transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300 delay-100"><?= htmlspecialchars($img['deskripsi']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-2 flex flex-col items-center justify-center py-24 text-on-surface-variant opacity-50" data-aos="fade-up">
                    <span style="font-size:48px;" class="animate-float">🖼️</span>
                    <p class="mt-4 text-sm font-semibold">Belum ada foto galeri.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
