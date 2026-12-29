<?php
$page_title = 'Beranda';
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative min-h-[84vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center hero-bg-motion" style="background-image: url('assets/bg-beranda.png');"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#201713]/90 via-[#201713]/82 to-[#201713]/68"></div>
    <div class="absolute inset-0 hero-grid-overlay"></div>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-6 py-20 md:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-10 lg:gap-14 items-center">
            <div class="text-left max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/8 border border-white/10 text-white/80 text-xs tracking-[0.22em] uppercase mb-5 ui-reveal" style="--reveal-delay: 40ms;">
                    <span class="material-symbols-outlined text-red-400 text-sm">verified</span>
                    Pemasok Rempah Kelas Industri
                </div>
                <p class="text-red-400 font-label font-bold text-xs tracking-[0.28em] uppercase mb-4 ui-reveal" style="--reveal-delay: 90ms;">Rempah Premium Indonesia</p>
                <h1 class="font-headline font-extrabold text-4xl sm:text-5xl lg:text-7xl text-white leading-[1.04] mb-6 ui-reveal" style="--reveal-delay: 150ms;">
                    Rempah Terbaik untuk <span class="text-red-400 italic">Merek</span> yang Lebih Kuat
                </h1>
                <p class="text-white text-base md:text-lg max-w-2xl leading-relaxed mb-8 ui-reveal" style="--reveal-delay: 230ms; color: rgba(255,255,255,0.9);">
                    <span class="notranslate" translate="no">PT Labuna Jaring Nusantara</span> menghadirkan rempah berkualitas premium dengan rantai pasok yang rapi, standar produksi konsisten, dan kesiapan untuk kebutuhan pasar modern.
                </p>
                <div class="flex flex-wrap items-center gap-4 ui-reveal" style="--reveal-delay: 300ms;">
                    <a href="<?= htmlspecialchars(labuna_with_lang('produk.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center justify-center bg-red-500 hover:bg-red-500 text-white font-headline font-bold text-sm uppercase tracking-[0.16em] px-8 py-3.5 rounded-xl transition-colors ui-btn-pro">Lihat Produk</a>
                    <a href="<?= htmlspecialchars(labuna_with_lang('kontak.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center justify-center border border-white/18 hover:border-white/40 text-white font-headline font-bold text-sm uppercase tracking-[0.16em] px-8 py-3.5 rounded-xl transition-colors ui-btn-pro">Hubungi Kami</a>
                </div>
                <div class="flex flex-wrap gap-3 mt-8 ui-reveal" style="--reveal-delay: 360ms;">
                    <span class="hero-chip">QC Internal</span>
                    <span class="hero-chip">Siap Ekspor</span>
                    <span class="hero-chip">Pasokan Stabil</span>
                    <span class="hero-chip">Kemitraan Jangka Panjang</span>
                </div>
            </div>

            <div class="lg:justify-self-end w-full max-w-xl ui-reveal" style="--reveal-delay: 220ms;">
                <div class="hero-side-card rounded-3xl p-5 md:p-6">
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <p class="hero-overview-kicker text-xs uppercase tracking-[0.25em] mb-2">Gambaran Perusahaan</p>
                            <h2 class="font-headline font-extrabold text-2xl md:text-3xl text-white leading-tight">Operasional yang Siap Bertumbuh</h2>
                        </div>
                        <div class="hero-badge">
                            <span class="material-symbols-outlined text-red-400">spa</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 md:gap-4">
                        <div class="hero-stat-card">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-white/65 mb-2">Partner Petani</p>
                            <p class="font-headline text-3xl font-extrabold text-white">150+</p>
                            <p class="text-sm text-white/65 mt-1">Jaringan mitra aktif</p>
                        </div>
                        <div class="hero-stat-card">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-white/65 mb-2">Kapasitas</p>
                            <p class="font-headline text-3xl font-extrabold text-white">10T+</p>
                            <p class="text-sm text-white/65 mt-1">Setiap bulan</p>
                        </div>
                        <div class="hero-stat-card">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-white/65 mb-2">Gerbang Kualitas</p>
                            <p class="font-headline text-3xl font-extrabold text-white">100%</p>
                            <p class="text-sm text-white/65 mt-1">Batch tervalidasi</p>
                        </div>
                        <div class="hero-stat-card">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-white/65 mb-2">Pengiriman</p>
                            <p class="font-headline text-3xl font-extrabold text-white">Tepat Waktu</p>
                            <p class="text-sm text-white/65 mt-1">Rantai pasok stabil</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between gap-4 text-white/70 text-sm">
                        <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-red-400 text-sm">location_on</span>Mojokerto, Jawa Timur</span>
                        <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-red-400 text-sm">factory</span>Siap Produksi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Highlights -->
<section class="max-w-7xl mx-auto px-6 -mt-10 relative z-20">
    <div class="modern-company-panel rounded-2xl px-5 md:px-8 py-5 md:py-6 ui-reveal">
        <div class="flex flex-wrap items-center justify-center md:justify-between gap-3 md:gap-6">
            <div class="flex items-center gap-2 md:gap-3 modern-pill">
                <span class="material-symbols-outlined text-red-500">workspace_premium</span>
                <span class="text-sm font-semibold text-on-surface">Standar Mutu Terukur</span>
            </div>
            <div class="flex items-center gap-2 md:gap-3 modern-pill">
                <span class="material-symbols-outlined text-red-500">factory</span>
                <span class="text-sm font-semibold text-on-surface">Produksi Skala Industri</span>
            </div>
            <div class="flex items-center gap-2 md:gap-3 modern-pill">
                <span class="material-symbols-outlined text-red-500">public</span>
                <span class="text-sm font-semibold text-on-surface">Siap Kebutuhan Ekspor</span>
            </div>
            <div class="flex items-center gap-2 md:gap-3 modern-pill">
                <span class="material-symbols-outlined text-red-500">partner_exchange</span>
                <span class="text-sm font-semibold text-on-surface">Kemitraan Jangka Panjang</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mt-6 md:mt-8">
        <div class="modern-kpi-card ui-reveal" style="--reveal-delay: 40ms;">
            <p class="text-xs uppercase tracking-widest text-on-surface-variant mb-2">Kemitraan Petani</p>
            <p class="font-headline text-2xl md:text-3xl font-extrabold text-on-surface">150+</p>
            <p class="text-xs md:text-sm text-on-surface-variant mt-1">Jaringan petani binaan aktif</p>
        </div>
        <div class="modern-kpi-card ui-reveal" style="--reveal-delay: 120ms;">
            <p class="text-xs uppercase tracking-widest text-on-surface-variant mb-2">Kapasitas Produksi</p>
            <p class="font-headline text-2xl md:text-3xl font-extrabold text-on-surface">10T+/Bln</p>
            <p class="text-xs md:text-sm text-on-surface-variant mt-1">Pemrosesan rempah konsisten</p>
        </div>
        <div class="modern-kpi-card ui-reveal" style="--reveal-delay: 200ms;">
            <p class="text-xs uppercase tracking-widest text-on-surface-variant mb-2">Kontrol Kualitas</p>
            <p class="font-headline text-2xl md:text-3xl font-extrabold text-on-surface">100%</p>
            <p class="text-xs md:text-sm text-on-surface-variant mt-1">Batch melewati QC internal</p>
        </div>
        <div class="modern-kpi-card ui-reveal" style="--reveal-delay: 280ms;">
            <p class="text-xs uppercase tracking-widest text-on-surface-variant mb-2">Pengiriman</p>
            <p class="font-headline text-2xl md:text-3xl font-extrabold text-on-surface">On Time</p>
            <p class="text-xs md:text-sm text-on-surface-variant mt-1">Rantai suplai yang terkoordinasi</p>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div class="ui-reveal" style="--reveal-delay: 50ms;">
            <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Tentang Kami</p>
            <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface mb-6">Membangun Jembatan antara Petani Lokal dan Pasar Global</h2>
            <p class="text-on-surface-variant text-base leading-relaxed mb-6">
                PT Labuna Jaring Nusantara lahir dari semangat melestarikan warisan rempah Indonesia. Kami bekerja sama langsung dengan petani di Sumatra dan Maluku untuk menghasilkan rempah berkualitas ekspor.
            </p>
            <a href="<?= htmlspecialchars(labuna_with_lang('profil.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="text-red-500 font-label font-bold text-xs uppercase tracking-widest hover:underline ui-link-pro">Baca Selengkapnya &rarr;</a>
        </div>
        <button type="button" onclick="openVideoModal()" class="rounded-xl overflow-hidden shadow-xl block w-full relative group ui-reveal ui-card-pro" style="--reveal-delay: 180ms;" aria-label="Putar video profil Labuna">
            <img src="galeryimg/480235933_1359087365063648_6232220699309356691_n.jpg" alt="Thumbnail video profil Labuna" class="w-full h-80 object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.onerror=null;this.src='https://img.youtube.com/vi/3_JysDIQ5gE/hqdefault.jpg';">
            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-colors"></div>
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <span class="bg-white/95 text-red-500 rounded-full w-16 h-16 flex items-center justify-center shadow-xl text-2xl video-play-breath">▶</span>
            </div>
        </button>
    </div>
</section>

<!-- Video Modal -->
<div id="ytModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 backdrop-blur-sm ytModalAnimation" style="background: rgba(0, 0, 0, 0.45);" onclick="if(event.target===this) closeVideoModal()">
    <div class="relative w-full max-w-4xl rounded-2xl overflow-hidden shadow-2xl bg-black ytModalContent">
        <button type="button" onclick="closeVideoModal()" class="absolute top-3 right-3 z-10 bg-black/60 hover:bg-black/80 text-white rounded-full w-9 h-9 flex items-center justify-center text-xl" aria-label="Tutup video">×</button>
        <div class="aspect-video w-full relative bg-black">
            <iframe id="ytFrame" class="w-full h-full" title="Video Profil Labuna" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <div id="ytFallbackMsg" class="hidden absolute inset-0 items-center justify-center flex-col text-center px-6 bg-black text-white/90">
                <p class="text-sm md:text-base mb-4">Video tidak bisa dimuat otomatis.</p>
                <a id="ytFallbackInline" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center bg-red-500 hover:bg-red-600 text-white font-headline font-bold text-xs uppercase tracking-widest px-5 py-3 rounded-lg transition-colors">Buka Video di YouTube</a>
            </div>
        </div>
        <div class="bg-zinc-950 text-white px-4 py-3 flex items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-widest text-white/60">Profil Perusahaan</p>
                <p class="font-headline font-bold text-sm md:text-base notranslate" translate="no">PT Labuna Jaring Nusantara</p>
            </div>
            <a id="ytFallbackLink" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center border border-white/20 hover:border-white/40 text-white font-headline font-bold text-xs uppercase tracking-widest px-4 py-2 rounded-lg transition-colors">YouTube</a>
        </div>
    </div>
</div>

<!-- Featured Products -->
<section class="bg-surface-container-low py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14 ui-reveal">
            <p class="text-red-500 font-label font-bold text-xs tracking-[0.28em] uppercase mb-3">Koleksi Unggulan</p>
            <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface">Produk Pilihan Kami</h2>
            <p class="text-on-surface-variant text-sm md:text-base max-w-2xl mx-auto mt-4 leading-relaxed">Kurasi produk rempah yang disusun untuk kebutuhan retail, horeca, hingga distribusi skala bisnis.</p>
        </div>
        <?php
        $buildShopeeUrl = static function (string $productName): string {
            $normalizedName = trim(preg_replace('/\s+/', ' ', $productName));
            if ($normalizedName === '') {
                $normalizedName = 'labuna';
            }

            $normalizedKey = strtolower($normalizedName);
            $keywordMap = [
                'labuna kunyit' => 'labuna kunyit bubuk',
                'kunyit' => 'labuna kunyit bubuk',
                'labuna kayu manis' => 'labuna kayu manis',
                'kayu manis' => 'labuna kayu manis',
                'labuna lada hitam' => 'labuna lada hitam',
                'lada hitam' => 'labuna lada hitam',
                'labuna jahe' => 'labuna jahe bubuk',
                'jahe' => 'labuna jahe bubuk',
                'labuna bawang putih' => 'labuna bawang putih bubuk',
                'bawang putih' => 'labuna bawang putih bubuk',
                'labuna ketumbar' => 'labuna ketumbar bubuk',
                'ketumbar' => 'labuna ketumbar bubuk',
                'labuna lada putih' => 'labuna lada putih',
                'lada putih' => 'labuna lada putih',
            ];

            $keyword = $keywordMap[$normalizedKey] ?? ('labuna ' . $normalizedName);

            return 'https://shopee.co.id/labuna_nusantara?entryPoint=ShopBySearch&searchKeyword=' . rawurlencode($keyword);
        };

        $resolveFeaturedImage = static function (?string $gambarUrl): string {
            $fallback = 'img/produk-botol-new.jpg';
            $gambarUrl = trim((string)$gambarUrl);

            if ($gambarUrl === '') {
                return $fallback;
            }

            if (strpos($gambarUrl, 'data:image') === 0) {
                return $gambarUrl;
            }

            $normalizedPath = ltrim(str_replace('\\', '/', $gambarUrl), '/');
            if (strpos($normalizedPath, 'img/') !== 0 && strpos($normalizedPath, 'uploads/') !== 0) {
                $normalizedPath = 'img/' . $normalizedPath;
            }

            $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalizedPath);
            if (is_file($absolutePath)) {
                return $normalizedPath;
            }

            return $fallback;
        };

        $featuredFromDb = [];
        try {
            $columnRows = $pdo->query("SHOW COLUMNS FROM produk")->fetchAll(PDO::FETCH_ASSOC);
            $columns = array_map(static fn($r) => (string)$r['Field'], $columnRows);
            $hasDetail = in_array('detail_produk', $columns, true);
            $hasStatus = in_array('status', $columns, true);

            $selectDetail = $hasDetail ? 'detail_produk AS detail_text' : 'deskripsi AS detail_text';
            $whereSql = $hasStatus ? "WHERE (status IS NULL OR status = '' OR LOWER(status) <> 'non-aktif')" : '';

            $sqlFeatured = "SELECT nama_produk AS nama, deskripsi AS desc_text, gambar_url AS img_path, {$selectDetail} FROM produk {$whereSql} ORDER BY id DESC LIMIT 9";
            $rowsFeatured = $pdo->query($sqlFeatured)->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rowsFeatured as $row) {
                $name = trim((string)($row['nama'] ?? ''));
                if ($name === '') {
                    continue;
                }

                $desc = trim((string)($row['desc_text'] ?? ''));
                if ($desc === '') {
                    $desc = 'Produk rempah premium Labuna.';
                }

                $detail = trim((string)($row['detail_text'] ?? ''));
                if ($detail === '') {
                    $detail = $desc;
                }

                $featuredFromDb[] = [
                    'name' => $name,
                    'desc' => $desc,
                    'img' => $resolveFeaturedImage((string)($row['img_path'] ?? '')),
                    'detail' => $detail,
                    'shopee_url' => $buildShopeeUrl($name),
                ];
            }
        } catch (Throwable $e) {
            // Keep static fallback when DB query fails.
        }

        // Hapus array statis, gunakan hanya data dari database
        $featured = $featuredFromDb ?? [];
        ?>
        <div class="relative ui-reveal" style="--reveal-delay: 120ms;">
            <button type="button" onclick="scrollFeaturedProducts(-1)" class="hidden md:flex absolute left-0 top-1/2 -translate-y-1/2 z-10 bg-white/95 hover:bg-white text-on-surface border border-outline-variant shadow rounded-full w-11 h-11 items-center justify-center" aria-label="Geser produk ke kiri">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button type="button" onclick="scrollFeaturedProducts(1)" class="hidden md:flex absolute right-0 top-1/2 -translate-y-1/2 z-10 bg-white/95 hover:bg-white text-on-surface border border-outline-variant shadow rounded-full w-11 h-11 items-center justify-center" aria-label="Geser produk ke kanan">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
            <div id="featuredSlider" class="flex gap-6 overflow-hidden pb-2 product-slider" style="-ms-overflow-style: none; scrollbar-width: none;">
                <?php foreach ($featured as $idx => $p): ?>
                <div data-featured-card onclick="window.open('<?= htmlspecialchars((string)($p['shopee_url'] ?? $buildShopeeUrl((string)($p['name'] ?? 'labuna')))) ?>', '_blank', 'noopener,noreferrer')" class="basis-[100%] sm:basis-[calc((100%-1.5rem)/2)] lg:basis-[calc((100%-3rem)/3)] shrink-0 bg-white rounded-xl overflow-hidden shadow border border-outline-variant group ui-card-pro cursor-pointer">
                    <div class="overflow-hidden h-52 bg-gray-50 flex items-center justify-center">
                        <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="h-full w-auto object-contain group-hover:scale-105 transition-transform duration-500 py-2">
                    </div>
                    <div class="p-6">
                        <p class="font-headline font-bold text-on-surface text-lg mb-2"><?= htmlspecialchars($p['name']) ?></p>
                        <p class="text-on-surface-variant text-sm leading-relaxed mb-4"><?= htmlspecialchars($p['desc']) ?></p>
                        <div class="flex items-center justify-between gap-3">
                                     <button onclick="event.stopPropagation(); openDetailModal(<?= $idx ?>)" class="text-red-500 font-label font-bold text-xs uppercase tracking-widest hover:underline cursor-pointer ui-link-pro">Lihat Detail &rarr;</button>
                            <a href="<?= htmlspecialchars((string)($p['shopee_url'] ?? $buildShopeeUrl((string)($p['name'] ?? 'labuna')))) ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                                         onclick="event.stopPropagation();"
                               class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors"
                               aria-label="Beli <?= htmlspecialchars((string)($p['name'] ?? 'produk')) ?> di Shopee"
                               title="Beli di Shopee">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">shopping_cart</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="text-center mt-10 ui-reveal" style="--reveal-delay: 180ms;">
            <a href="<?= htmlspecialchars(labuna_with_lang('produk.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center bg-red-500 hover:bg-red-500 text-white font-headline font-bold text-sm uppercase tracking-[0.16em] px-9 py-3.5 rounded-xl transition-colors ui-btn-pro">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center mb-14 ui-reveal">
        <p class="text-red-500 font-label font-bold text-xs tracking-[0.28em] uppercase mb-3">Keunggulan Kami</p>
        <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface">Mengapa Memilih Labuna?</h2>
        <p class="text-on-surface-variant text-sm md:text-base max-w-2xl mx-auto mt-4 leading-relaxed">Dari sourcing bahan baku sampai distribusi, semua dirancang agar partner merasa aman dan mudah berkembang.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php
        $reasons = [
            ['icon' => 'agriculture', 'title' => 'Petani Lokal', 'desc' => 'Kemitraan langsung dengan petani di seluruh Nusantara.'],
            ['icon' => 'verified', 'title' => 'Kualitas Premium', 'desc' => 'Setiap batch melewati pengujian ketat di lab internal.'],
            ['icon' => 'public', 'title' => 'Jangkauan Global', 'desc' => 'Pengalaman ekspor ke berbagai negara di dunia.'],
            ['icon' => 'eco', 'title' => 'Ramah Lingkungan', 'desc' => 'Proses produksi berkelanjutan dan minim dampak.'],
        ];
        foreach ($reasons as $idx => $r):
        ?>
        <div class="bg-surface-container rounded-xl p-6 border border-outline-variant text-center ui-reveal ui-card-pro" style="--reveal-delay: <?= 60 + ($idx * 70) ?>ms;">
            <span class="material-symbols-outlined text-red-500 text-3xl mb-3 block" style="font-variation-settings: 'FILL' 1;"><?= $r['icon'] ?></span>
            <p class="font-headline font-bold text-on-surface text-base mb-2"><?= $r['title'] ?></p>
            <p class="text-on-surface-variant text-sm leading-relaxed"><?= $r['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section class="bg-inverse-surface py-20 px-6 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-4xl mx-auto text-center relative z-10 ui-reveal">
        <p class="text-red-400 font-label font-bold text-xs tracking-[0.28em] uppercase mb-3">Pertanyaan Bisnis</p>
        <h2 class="font-headline font-extrabold text-3xl md:text-5xl text-white mb-6">Siap Berkolaborasi?</h2>
        <p class="text-white/70 text-base md:text-lg leading-relaxed mb-10 max-w-2xl mx-auto">
            Hubungi tim kami untuk diskusi kemitraan, kebutuhan produksi, atau pengadaan rempah untuk bisnis Anda.
        </p>
        <a href="<?= htmlspecialchars(labuna_with_lang('kontak.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center justify-center bg-red-500 hover:bg-red-500 text-white font-headline font-bold text-sm uppercase tracking-[0.16em] px-10 py-4 rounded-xl transition-colors ui-btn-pro">Kontak Kami</a>
    </div>
</section>

<!-- Detail Modal -->
<div id="detailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 backdrop-blur-sm modalAnimation" style="background: rgba(0, 0, 0, 0.2);">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto modalContent">
        <div class="sticky top-0 bg-white border-b border-gray-100 flex items-center justify-between px-6 py-4">
            <h2 id="modalTitle" class="font-headline font-bold text-xl text-on-surface"></h2>
            <button onclick="closeDetailModal()" class="text-on-surface-variant hover:text-on-surface text-2xl font-bold transition-colors p-1">×</button>
        </div>
        
        <div class="px-6 py-8">
            <div class="bg-red-50 rounded-2xl flex items-center justify-center mb-6 py-8">
                <img id="modalImg" src="" alt="" class="h-56 w-auto object-contain">
            </div>
            
            <div class="space-y-6">
                <div>
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Deskripsi Singkat</p>
                    <p id="modalDesc" class="text-on-surface-variant text-sm leading-relaxed"></p>
                </div>
                
                <div class="border-t border-gray-100 pt-6">
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Penjelasan Lengkap</p>
                    <p id="modalDetail" class="text-on-surface text-sm leading-relaxed"></p>
                </div>
            </div>
            
            <div class="flex gap-3 mt-8 mb-4">
                <button onclick="closeDetailModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-on-surface font-headline font-bold text-sm uppercase tracking-widest py-3 rounded-lg transition-colors buttonClick">Tutup</button>
                <a href="<?= htmlspecialchars(labuna_with_lang('produk.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-headline font-bold text-sm uppercase tracking-widest py-3 rounded-lg transition-colors text-center buttonClick">Lihat Semua &rarr;</a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes videoModalPop {
    from {
        opacity: 0;
        transform: scale(0.96) translateY(8px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.ytModalAnimation {
    animation: fadeIn 0.25s ease-out;
}

.ytModalContent {
    animation: videoModalPop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modalAnimation {
    animation: fadeIn 0.3s ease-out;
}

.modalContent {
    animation: slideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    overscroll-behavior: contain;
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.modalContent::-webkit-scrollbar {
    display: none;
}

.buttonClick {
    position: relative;
    overflow: hidden;
}

.buttonClick:active {
    transform: scale(0.95);
}

.product-slider::-webkit-scrollbar {
    display: none;
}

#featuredSlider {
    scroll-behavior: auto;
    scroll-snap-type: none;
    -webkit-overflow-scrolling: touch;
}

#featuredSlider [data-featured-card] {
    transform: translateZ(0);
    backface-visibility: hidden;
}

.modern-company-panel {
    background:
        radial-gradient(circle at top left, rgba(239,68,68,0.12), transparent 38%),
        linear-gradient(130deg, rgba(255,255,255,0.96), rgba(255,245,238,0.98));
    border: 1px solid #ecd2c5;
    box-shadow: 0 16px 36px rgba(121, 81, 42, 0.14);
    backdrop-filter: blur(6px);
}

.modern-pill {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid #edd7cc;
    border-radius: 9999px;
    padding: 0.5rem 0.85rem;
}

.modern-kpi-card {
    background: #ffffff;
    border: 1px solid #ead4c7;
    border-radius: 0.9rem;
    box-shadow: 0 8px 18px rgba(121, 81, 42, 0.08);
    padding: 1rem;
}

.hero-side-card {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at top right, rgba(255, 106, 54, 0.22), transparent 30%),
        radial-gradient(circle at bottom left, rgba(255, 255, 255, 0.08), transparent 28%),
        linear-gradient(180deg, rgba(26,28,46,0.82), rgba(26,28,46,0.62));
    border: 1px solid rgba(255,255,255,0.16);
    box-shadow: 0 28px 60px rgba(0, 0, 0, 0.28);
    backdrop-filter: blur(10px);
}

.hero-side-card::before {
    position: absolute;
    inset: 0;
    content: "";
    background:
        linear-gradient(120deg, rgba(255,255,255,0.06), transparent 34%),
        linear-gradient(0deg, rgba(255,255,255,0.02), rgba(255,255,255,0.02));
    pointer-events: none;
}

.hero-side-card::after {
    position: absolute;
    top: -30px;
    right: -30px;
    width: 120px;
    height: 120px;
    content: "";
    border-radius: 9999px;
    background: radial-gradient(circle, rgba(255,255,255,0.12), rgba(255,255,255,0));
    pointer-events: none;
}

.hero-side-card,
.hero-side-card p,
.hero-side-card h2,
.hero-side-card span:not(.material-symbols-outlined) {
    color: #ffffff;
}

.hero-grid-overlay {
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at center, black 40%, transparent 100%);
    opacity: 0.24;
}

.hero-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.55rem 0.9rem;
    border-radius: 9999px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.78);
    font-size: 0.72rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.hero-badge {
    width: 3rem;
    height: 3rem;
    border-radius: 9999px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
}

.hero-stat-card {
    border-radius: 1rem;
    background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
    border: 1px solid rgba(255,255,255,0.12);
    padding: 1rem;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.08);
    transition: transform 0.24s var(--ui-ease-out), border-color 0.24s var(--ui-ease-out), background 0.24s var(--ui-ease-out);
}

.hero-stat-card:hover {
    transform: translateY(-2px);
    background: linear-gradient(180deg, rgba(255,255,255,0.11), rgba(255,255,255,0.06));
    border-color: rgba(255,255,255,0.18);
}

.hero-overview-kicker {
    color: rgba(255,255,255,0.72);
    text-shadow: 0 1px 10px rgba(0,0,0,0.15);
}

.footer-modern {
    background: linear-gradient(180deg, #a9141c 0%, #8f1118 100%);
    box-shadow: 0 -12px 30px rgba(0, 0, 0, 0.12);
}

.footer-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.45rem 0.75rem;
    border-radius: 9999px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.76);
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.footer-link {
    color: rgba(255,255,255,0.72);
    font-size: 0.9rem;
    transition: color 0.2s ease, transform 0.2s ease;
}

.footer-link:hover {
    color: #ffffff;
    transform: translateX(3px);
}

.footer-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
}

@media (max-width: 1023px) {
    .hero-side-card {
        margin-top: 0.5rem;
    }
}

@keyframes heroBgDrift {
    0% {
        transform: scale(1.05) translate3d(0, 0, 0);
    }
    50% {
        transform: scale(1.1) translate3d(0, -10px, 0);
    }
    100% {
        transform: scale(1.05) translate3d(0, 0, 0);
    }
}

@keyframes playBreath {
    0% {
        transform: scale(1);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.14);
    }
    50% {
        transform: scale(1.06);
        box-shadow: 0 14px 28px rgba(239, 68, 68, 0.24);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.14);
    }
}

.hero-bg-motion {
    animation: heroBgDrift 18s ease-in-out infinite;
    will-change: transform;
}

.video-play-breath {
    animation: playBreath 2.8s ease-in-out infinite;
}

.ui-reveal {
    opacity: 0;
    transform: translateY(20px) scale(0.99);
    filter: blur(3px);
    transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.72s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.72s cubic-bezier(0.22, 1, 0.36, 1);
    transition-delay: var(--reveal-delay, 0ms);
}

.ui-reveal.is-visible {
    opacity: 1;
    transform: translateY(0) scale(1);
    filter: blur(0);
}

@media (prefers-reduced-motion: reduce) {
    .hero-bg-motion {
        animation: none !important;
    }

    .video-play-breath {
        animation: none !important;
    }

    .ui-reveal {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
        transition: none !important;
    }
}
</style>

<script>
const products = <?php echo json_encode($featured); ?>;
const companyVideoUrl = 'https://youtu.be/3_JysDIQ5gE?si=ACqqgtySQ1JnhAMA';
const featuredAutoIntervalMs = 3000;
const featuredSlideDurationMs = 900;
let featuredAutoTimer = null;
let featuredAutoResumeTimer = null;
let featuredIsAnimating = false;
let featuredLoopCardsPerPage = 1;
let featuredBaseCardCount = 0;
let featuredSliderInitialized = false;
let featuredStepPx = 0;
let featuredLoopStartPx = 0;
let featuredLoopWidthPx = 0;

function getFeaturedVisibleCards() {
    const viewport = window.innerWidth;
    return viewport >= 1024 ? 3 : (viewport >= 640 ? 2 : 1);
}

function getFeaturedStepSize(slider) {
    const card = slider.querySelector('[data-featured-card]');
    const cardWidth = card ? card.getBoundingClientRect().width : 320;
    const gap = 24;
    return cardWidth + gap;
}

function getFeaturedPageAmount(slider) {
    const step = featuredStepPx || getFeaturedStepSize(slider);
    const cardsPerMove = featuredLoopCardsPerPage || getFeaturedVisibleCards();
    return step * cardsPerMove;
}

function refreshFeaturedMetrics(slider) {
    if (!slider) return;
    featuredStepPx = getFeaturedStepSize(slider);
    featuredLoopStartPx = featuredStepPx * featuredLoopCardsPerPage;
    featuredLoopWidthPx = featuredStepPx * featuredBaseCardCount;
}

function normalizeFeaturedLoopPosition(slider) {
    if (!slider || featuredBaseCardCount <= 1 || featuredStepPx <= 0) return;

    const threshold = featuredStepPx * 0.5;

    if (slider.scrollLeft < featuredLoopStartPx - threshold) {
        slider.scrollLeft += featuredLoopWidthPx;
    } else if (slider.scrollLeft > (featuredLoopStartPx + featuredLoopWidthPx) - threshold) {
        slider.scrollLeft -= featuredLoopWidthPx;
    }
}

function setupFeaturedInfiniteLoop(slider) {
    if (!slider) return;

    slider.querySelectorAll('[data-featured-clone="true"]').forEach((node) => node.remove());

    const originals = Array.from(slider.querySelectorAll('[data-featured-card]'));
    featuredBaseCardCount = originals.length;

    if (featuredBaseCardCount <= 1) return;

    featuredLoopCardsPerPage = Math.min(getFeaturedVisibleCards(), featuredBaseCardCount);

    const headClones = originals.slice(0, featuredLoopCardsPerPage).map((node) => {
        const clone = node.cloneNode(true);
        clone.setAttribute('data-featured-clone', 'true');
        return clone;
    });

    const tailClones = originals.slice(-featuredLoopCardsPerPage).map((node) => {
        const clone = node.cloneNode(true);
        clone.setAttribute('data-featured-clone', 'true');
        return clone;
    });

    tailClones.reverse().forEach((clone) => slider.prepend(clone));
    headClones.forEach((clone) => slider.append(clone));

    requestAnimationFrame(() => {
        refreshFeaturedMetrics(slider);
        slider.scrollLeft = featuredStepPx * featuredLoopCardsPerPage;
    });
}

function easeInOutSine(t) {
    return -(Math.cos(Math.PI * t) - 1) / 2;
}

function animateFeaturedBy(slider, delta, onDone) {
    if (!slider || delta === 0 || featuredIsAnimating) return;

    featuredIsAnimating = true;
    const start = slider.scrollLeft;
    const target = start + delta;
    const startedAt = performance.now();

    const tick = (now) => {
        const elapsed = now - startedAt;
        const progress = Math.min(1, elapsed / featuredSlideDurationMs);
        const eased = easeInOutSine(progress);
        slider.scrollLeft = start + ((target - start) * eased);

        if (progress < 1) {
            requestAnimationFrame(tick);
            return;
        }

        featuredIsAnimating = false;
        normalizeFeaturedLoopPosition(slider);
        if (typeof onDone === 'function') {
            onDone();
        }
    };

    requestAnimationFrame(tick);
}

function stopFeaturedAutoScroll() {
    if (featuredAutoTimer) {
        clearInterval(featuredAutoTimer);
        featuredAutoTimer = null;
    }
}

function startFeaturedAutoScroll() {
    const slider = document.getElementById('featuredSlider');
    if (!slider || featuredAutoTimer) return;

    featuredAutoTimer = setInterval(() => {
        if (featuredIsAnimating) return;
        const amount = getFeaturedPageAmount(slider);
        animateFeaturedBy(slider, amount);
    }, featuredAutoIntervalMs);

    // First autoplay step shortly after render so users see it working.
    setTimeout(() => {
        if (featuredAutoTimer && !featuredIsAnimating) {
            const amount = getFeaturedPageAmount(slider);
            animateFeaturedBy(slider, amount);
        }
    }, 800);
}

function getYouTubeEmbedUrl(url) {
    try {
        const parsed = new URL(url);
        let videoId = '';

        if (parsed.hostname.includes('youtu.be')) {
            videoId = parsed.pathname.replace('/', '');
        } else if (parsed.searchParams.get('v')) {
            videoId = parsed.searchParams.get('v');
        }

        if (!videoId) return '';
        return `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
    } catch (e) {
        return '';
    }
}

function openVideoModal() {
    const embedUrl = getYouTubeEmbedUrl(companyVideoUrl);
    const ytModal = document.getElementById('ytModal');
    const ytFrame = document.getElementById('ytFrame');
    const ytFallbackMsg = document.getElementById('ytFallbackMsg');
    const ytFallbackLink = document.getElementById('ytFallbackLink');
    const ytFallbackInline = document.getElementById('ytFallbackInline');

    ytFallbackLink.href = companyVideoUrl;
    ytFallbackInline.href = companyVideoUrl;

    if (embedUrl) {
        ytFrame.classList.remove('hidden');
        ytFallbackMsg.classList.add('hidden');
        ytFrame.src = embedUrl;
    } else {
        ytFrame.classList.add('hidden');
        ytFrame.removeAttribute('src');
        ytFallbackMsg.classList.remove('hidden');
    }

    ytModal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeVideoModal() {
    const ytModal = document.getElementById('ytModal');
    const ytFrame = document.getElementById('ytFrame');
    const ytContent = ytModal.querySelector('.ytModalContent');

    ytContent.style.animation = 'videoModalPop 0.22s ease-out reverse';
    setTimeout(() => {
        ytModal.classList.add('hidden');
        ytFrame.classList.remove('hidden');
        ytFrame.removeAttribute('src');
        ytContent.style.animation = '';
        document.body.style.overflow = 'auto';
    }, 220);
}

function openDetailModal(idx) {
    if (idx >= 0 && idx < products.length) {
        const p = products[idx];
        document.getElementById('modalTitle').textContent = p.name;
        document.getElementById('modalImg').src = p.img;
        document.getElementById('modalImg').alt = p.name;
        document.getElementById('modalDesc').textContent = p.desc;
        document.getElementById('modalDetail').textContent = p.detail;
        document.getElementById('detailModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeDetailModal() {
    const modal = document.getElementById('detailModal');
    const content = modal.querySelector('.modalContent');
    content.style.animation = 'slideIn 0.3s ease-out reverse';
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        content.style.animation = '';
    }, 300);
}

function scrollFeaturedProducts(direction) {
    const slider = document.getElementById('featuredSlider');
    if (!slider) return;

    stopFeaturedAutoScroll();
    if (featuredAutoResumeTimer) {
        clearTimeout(featuredAutoResumeTimer);
        featuredAutoResumeTimer = null;
    }

    const scrollAmount = getFeaturedPageAmount(slider);
    animateFeaturedBy(slider, direction * scrollAmount, () => {
        featuredAutoResumeTimer = setTimeout(() => {
            startFeaturedAutoScroll();
        }, 3000);
    });
}

function initFeaturedAutoScroll() {
    const slider = document.getElementById('featuredSlider');
    if (!slider) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    if (featuredAutoResumeTimer) {
        clearTimeout(featuredAutoResumeTimer);
        featuredAutoResumeTimer = null;
    }

    if (!featuredSliderInitialized) {
        setupFeaturedInfiniteLoop(slider);

        slider.addEventListener('mouseenter', stopFeaturedAutoScroll);
        slider.addEventListener('mouseleave', startFeaturedAutoScroll);
        slider.addEventListener('touchstart', stopFeaturedAutoScroll, { passive: true });
        slider.addEventListener('touchend', startFeaturedAutoScroll, { passive: true });

        window.addEventListener('resize', () => {
            stopFeaturedAutoScroll();
            setupFeaturedInfiniteLoop(slider);
            startFeaturedAutoScroll();
        });

        featuredSliderInitialized = true;
    }

    startFeaturedAutoScroll();
}

function initScrollReveal() {
    const revealItems = document.querySelectorAll('.ui-reveal');
    if (!revealItems.length) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.18,
        rootMargin: '0px 0px -6% 0px'
    });

    revealItems.forEach((item) => observer.observe(item));
}

document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDetailModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('ytModal').classList.contains('hidden')) {
        closeVideoModal();
    }
    if (e.key === 'Escape' && !document.getElementById('detailModal').classList.contains('hidden')) {
        closeDetailModal();
    }
});

initScrollReveal();
initFeaturedAutoScroll();
</script>

<?php require_once 'includes/footer.php'; ?>

