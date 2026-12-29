<?php
$page_title = 'Produk';
require_once 'includes/header.php';
require_once 'includes/db.php';

function resolve_public_produk_image(?string $gambarUrl, string $fallback = 'img/produk-botol-new.jpg'): string
{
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
}

function build_shopee_product_link(string $productName): string
{
    $normalizedName = trim(preg_replace('/\s+/', ' ', $productName));
    if ($normalizedName === '') {
        $normalizedName = 'labuna';
    }

    $normalizedKey = strtolower($normalizedName);
    $keywordMap = [
        'labuna kunyit' => 'labuna kunyit bubuk',
        'kunyit bubuk' => 'labuna kunyit bubuk',
        'kunyit bubuk pack' => 'labuna kunyit bubuk pack',
        'kayu manis' => 'labuna kayu manis',
        'labuna kayu manis' => 'labuna kayu manis',
        'lada hitam' => 'labuna lada hitam',
        'labuna lada hitam' => 'labuna lada hitam',
        'jahe' => 'labuna jahe bubuk',
        'labuna jahe' => 'labuna jahe bubuk',
        'bawang putih' => 'labuna bawang putih bubuk',
        'bawang putih bubuk' => 'labuna bawang putih bubuk',
        'labuna bawang putih' => 'labuna bawang putih bubuk',
        'ketumbar' => 'labuna ketumbar bubuk',
        'ketumbar bubuk' => 'labuna ketumbar bubuk',
        'labuna ketumbar' => 'labuna ketumbar bubuk',
        'lada putih' => 'labuna lada putih',
        'labuna lada putih' => 'labuna lada putih',
        'lada bubuk' => 'labuna lada bubuk',
    ];

    $keyword = $keywordMap[$normalizedKey] ?? ('labuna ' . $normalizedName);

    return 'https://shopee.co.id/labuna_nusantara?entryPoint=ShopBySearch&searchKeyword=' . rawurlencode($keyword);
}
?>

<!-- Hero Section -->
<section class="relative bg-inverse-surface py-20 px-6 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto relative z-10" data-aos="fade-down">
        <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Koleksi Premium</p>
        <h1 class="font-headline font-extrabold text-5xl md:text-7xl text-white leading-tight">
            Produk <span class="text-red-500 italic">Kami</span>
        </h1>
    </div>
</section>

<!-- Intro -->
<section class="max-w-7xl mx-auto px-6 py-20" data-aos="fade-up">
    <p class="text-on-surface-variant text-base leading-relaxed max-w-2xl mb-12">
        Setiap produk PT Labuna Jaring Nusantara dipilih dengan cermat dari sumber terbaik di kepulauan Indonesia, diproses dengan standar premium untuk memastikan kualitas tertinggi.
    </p>
</section>

<!-- Products Grid (Grouped by Category - Static + DB fallback) -->
<section class="max-w-7xl mx-auto px-6 py-20" data-aos="fade-up">
    <div class="text-center mb-12">
        <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Produk Unggulan</p>
        <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface">Koleksi Rempah Premium</h2>
    </div>

    <?php
    // Static products with categories and local images
    $static_products = [
        [
            'name' => 'Kunyit Bubuk',
            'latin' => 'Curcuma longa',
            'desc' => 'Kunyit organik premium dari Jawa',
            'img' => 'img/Kemasan Botol Kunyit.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Best Seller',
            'detail' => 'Kunyit Labuna adalah rempah berkualitas premium yang diproduksi dari rimpang kunyit pilihan yang dikeringkan dan dihaluskan. Manfaat kesehatan kunyit telah dikenal sejak zaman kuno, terutama kandungan kurkumin yang kaya antioksidan. Produk ini sempurna untuk masakan tradisional, minuman kesehatan, atau bahkan kecantikan alami. Berat Bersih: 90 gr.',
            'shopee_url' => build_shopee_product_link('Kunyit Bubuk'),
        ],
        [
            'name' => 'Kayu Manis',
            'latin' => 'Cinnamomum burmannii',
            'desc' => 'Kayu manis Ceylon dari Sumatra Barat',
            'img' => 'img/Kemasan Botol Kayu Manis.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Premium',
            'detail' => 'Kayu Manis Labuna adalah rempah universal yang menambah cita rasa manis alami pada setiap hidangan. Aroma yang harum dan warna cokelat alami membuat produk ini sempurna untuk kue, minuman, oatmeal, atau hidangan savory. Kayu manis juga dikenal dapat membantu mengatur kadar gula darah dan meningkatkan metabolisme. Berat Bersih: 100 gr.',
            'shopee_url' => build_shopee_product_link('Kayu Manis'),
        ],
        [
            'name' => 'Lada Hitam',
            'latin' => 'Piper nigrum',
            'desc' => 'Lada hitam pilihan dari Lampung',
            'img' => 'img/Kemasan Botol Lada Hitam.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Export',
            'detail' => 'Lada hitam Labuna dipilih dari buah paling matang di kebun premium Lampung. Dengan rasa pedas yang tajam dan aroma yang khas, lada hitam adalah bumbu wajib di setiap dapur. Kualitas export memastikan kadar minyak esensial maksimal dan warna hitam pekat yang alami. Sempurna untuk daging, sayuran, atau lauk apapun.',
            'shopee_url' => build_shopee_product_link('Lada Hitam'),
        ],
        [
            'name' => 'Jahe',
            'latin' => 'Zingiber officinale',
            'desc' => 'Jahe premium berkualitas tinggi',
            'img' => 'img/Kemasan Botol Jahe.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Grade A',
            'detail' => 'Jahe Labuna menghadirkan kehangatan alami dalam setiap taburan. Dibuat dari rimpang jahe premium yang dipilih langsung dari petani terpercaya, kemudian diproses menjadi bubuk halus tanpa bahan kimia tambahan. Jahe berkhasiat untuk meningkatkan metabolisme, menghangatkan tubuh, dan membantu pencernaan. Gunakan dalam masakan, minuman hangat, atau sup untuk manfaat maksimal. Berat Bersih: 90 gr.',
            'shopee_url' => build_shopee_product_link('Jahe'),
        ],
        [
            'name' => 'Bawang Putih',
            'latin' => 'Allium sativum',
            'desc' => 'Bawang putih segar dan berkualitas',
            'img' => 'img/Kemasan Botol Bawang Putih.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Best Seller',
            'detail' => 'Bawang putih Labuna diproses dari umbi bawang putih pilihan yang panen di musim optimal. Dengan proses pengeringan standar internasional, bawang putih bubuk kami mempertahankan aroma kuat dan rasa autentik. Bawang putih terkenal dengan manfaat kesehatan luar biasa termasuk meningkatkan imunitas dan kesehatan jantung.',
            'shopee_url' => build_shopee_product_link('Bawang Putih'),
        ],
        [
            'name' => 'Ketumbar',
            'latin' => 'Coriandrum sativum',
            'desc' => 'Ketumbar pilihan untuk masakan autentik',
            'img' => 'img/Kemasan Botol Ketumbar.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Premium',
            'detail' => 'Ketumbar Labuna adalah biji pilihan yang dipilih dengan teliti untuk memberikan warna dan ukuran konsisten. Aroma yang harum dan rasa yang hangat membuat ketumbar sempurna untuk bumbu dasar masakan tradisional Indonesia. Tetap segar dalam kemasan botol kedap udara yang higienis.',
            'shopee_url' => build_shopee_product_link('Ketumbar'),
        ],
        [
            'name' => 'Lada Putih',
            'latin' => 'Piper nigrum (white)',
            'desc' => 'Lada putih murni halus untuk rasa lembut',
            'img' => 'img/Kemasan Botol Lada Putih.png',
            'category' => 'Kemasan Botol',
            'badge' => 'Organik',
            'detail' => 'Lada putih Labuna adalah pilihan premium untuk masakan yang membutuhkan rasa pedas lembut tanpa mengubah warna. Diproses dari buah lada yang sudah masak penuh lalu dikupas untuk menghasilkan warna putih yang karakteristik. Ideal untuk sup putih, seafood, dan hidangan fine dining.',
            'shopee_url' => build_shopee_product_link('Lada Putih'),
        ],
        [
            'name' => 'Ketumbar Bubuk',
            'latin' => 'Coriandrum sativum',
            'desc' => 'Ketumbar bubuk halus berkualitas tinggi',
            'img' => 'img/Pack Ketumbar Bubuk.png',
            'category' => 'Kemasan Pack',
            'badge' => 'Organik',
            'detail' => 'Ketumbar bubuk Labuna memberikan kemudahan dalam menggunakan rempah tanpa perlu menggiling. Proses penggilingan modern memastikan partikel halus dan rata, sehingga rasa dan aroma tercampur sempurna dalam setiap masakan. Kemasan pack praktis memudahkan penyimpanan.',
            'shopee_url' => build_shopee_product_link('Ketumbar Bubuk'),
        ],
        [
            'name' => 'Bawang Putih Bubuk',
            'latin' => 'Allium sativum',
            'desc' => 'Bawang putih bubuk murni tanpa tambahan',
            'img' => 'img/Pack Bawang Putih Bubuk.png',
            'category' => 'Kemasan Pack',
            'badge' => 'Grade A',
            'detail' => 'Bawang putih bubuk Labuna adalah 100% bawang putih tanpa bahan pengisi atau pengawet. Proses pengeringan khusus mempertahankan nutrisi dan flavor maksimal. Praktis untuk bumbu instan, marinasi, atau tabur langsung ke hidangan jadi. Kemasan pack sealed terjaga kesegaran hingga digunakan.',
            'shopee_url' => build_shopee_product_link('Bawang Putih Bubuk'),
        ],
        [
            'name' => 'Kunyit Bubuk Pack',
            'latin' => 'Curcuma longa',
            'desc' => 'Kunyit bubuk dalam kemasan pack praktis',
            'img' => 'img/Pack Kunyit Bubuk.png',
            'category' => 'Kemasan Pack',
            'badge' => 'Best Seller',
            'detail' => 'Kunyit bubuk pack Labuna menghadirkan kemudahan tanpa mengorbankan kualitas premium. Ukuran praktis cocok untuk penggunaan sehari-hari di rumah tangga dan restoran kecil. Kemasan sealed memastikan frescness dan aroma kunyit tetap terjaga.',
            'shopee_url' => build_shopee_product_link('Kunyit Bubuk Pack'),
        ],
        [
            'name' => 'Lada Bubuk',
            'latin' => 'Piper nigrum',
            'desc' => 'Lada bubuk halus untuk bumbu sempurna',
            'img' => 'img/Pack Lada Bubuk.png',
            'category' => 'Kemasan Pack',
            'badge' => 'Premium',
            'detail' => 'Lada bubuk Labuna adalah hasil penggilingan biji lada pilihan dengan tekstur halus yang sempurna. Aroma menyengat yang khas memastikan setiap gigitan hidangan terasa lebih nikmat. Kemasan pack size cocok untuk keluarga Indonesia yang rutin memasak.',
            'shopee_url' => build_shopee_product_link('Lada Bubuk'),
        ],
    ];


    // Fetch from DB if available (adaptive to schema changes)
    $db_products = [];
    try {
        $columnRows = $pdo->query("SHOW COLUMNS FROM produk")->fetchAll(PDO::FETCH_ASSOC);
        $columns = array_map(static fn($r) => (string)$r['Field'], $columnRows);

        $hasDetail = in_array('detail_produk', $columns, true);
        $hasKategori = in_array('kategori', $columns, true);
        $hasBadge = in_array('badge', $columns, true);
        $hasStatus = in_array('status', $columns, true);

        $selectDetail = $hasDetail ? 'detail_produk AS detail' : 'deskripsi AS detail';
        if ($hasKategori) {
            $selectKategori = 'kategori AS category';
        } else {
            $selectKategori = "'Koleksi Labuna' AS category";
        }
        $selectBadge = $hasBadge ? 'badge AS badge_label' : "'' AS badge_label";
        $selectStatus = $hasStatus ? 'status AS status_produk' : "'Aktif' AS status_produk";

        $whereParts = [];
        if ($hasStatus) {
            $whereParts[] = "(p.status IS NULL OR p.status = '' OR LOWER(p.status) <> 'non-aktif')";
        }
        $whereSql = !empty($whereParts) ? (' WHERE ' . implode(' AND ', $whereParts)) : '';

        $sql = "SELECT p.nama_produk AS name, p.deskripsi AS description_text, p.harga AS price, p.gambar_url AS img, {$selectDetail}, {$selectKategori}, {$selectBadge}, {$selectStatus} FROM produk p{$whereSql} ORDER BY p.id ASC LIMIT 20";
        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $p) {
            $img = resolve_public_produk_image($p['img'] ?? null);

            $categoryText = trim((string)($p['category'] ?? ''));
            if ($categoryText === '') {
                $categoryText = 'Koleksi Labuna';
            }

            $statusText = strtolower(trim((string)($p['status_produk'] ?? 'aktif')));
            $badgeText = trim((string)($p['badge_label'] ?? ''));
            if ($badgeText === '') {
                $badgeText = 'Pilihan';
                if ($statusText === '' || $statusText === 'aktif') {
                    $badgeText = 'Ready Stock';
                } elseif ($statusText === 'promo') {
                    $badgeText = 'Promo';
                }
            }

            $badgeDisplayMap = [
                'Ready Stock' => 'Tersedia',
                'Best Seller' => 'Terlaris',
                'Produk Baru' => 'Baru',
            ];
            if (isset($badgeDisplayMap[$badgeText])) {
                $badgeText = $badgeDisplayMap[$badgeText];
            }

            $db_products[] = [
                'name' => (string)($p['name'] ?? 'Produk'),
                'latin' => 'Produk Labuna',
                'desc' => (string)($p['description_text'] ?? 'Deskripsi produk belum tersedia.'),
                'price' => isset($p['price']) ? (float)$p['price'] : 0,
                'price_display' => isset($p['price']) ? ('Rp ' . number_format((float)$p['price'], 0, ',', '.')) : '',
                'img' => $img,
                'category' => $categoryText,
                'badge' => $badgeText,
                'detail' => (string)($p['detail'] ?? ($p['description_text'] ?? 'Detail produk belum tersedia.')),
                'shopee_url' => build_shopee_product_link((string)($p['name'] ?? 'Produk Labuna')),
            ];
        }
    } catch (Throwable $e) {
        // DB not ready, use static
    }

    $products = !empty($db_products) ? $db_products : $static_products;
    ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        <?php foreach ($products as $idx => $p): ?>
        <div onclick="openShopeeLink('<?= htmlspecialchars((string)($p['shopee_url'] ?? build_shopee_product_link((string)($p['name'] ?? 'Produk Labuna')))) ?>')" class="bg-white rounded-2xl overflow-hidden shadow-md border border-outline-variant group hover:shadow-2xl hover:cursor-pointer anim-card" data-aos="fade-up" data-aos-delay="<?= ($idx % 3) * 100 ?>">
            <div class="overflow-hidden h-52 bg-gray-50 flex items-center justify-center">
                <img src="<?= htmlspecialchars(resolve_public_produk_image($p['img'] ?? null)) ?>" alt="<?= htmlspecialchars($p['name'] ?? '') ?>" class="h-full w-auto object-contain group-hover:scale-105 transition-transform duration-500 py-2">
            </div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-1">
                    <p class="font-headline font-bold text-on-surface text-lg"><?= htmlspecialchars($p['name'] ?? '') ?></p>
                    <span class="text-[10px] font-label font-bold uppercase tracking-widest bg-red-100 text-red-500 px-2 py-1 rounded-full"><?= htmlspecialchars($p['badge'] ?? '') ?></span>
                </div>
                <?php if (!empty($p['price_display'])): ?>
                <p class="text-red-500 font-headline font-bold text-sm mb-1"><?= htmlspecialchars((string)$p['price_display']) ?></p>
                <?php endif; ?>
                <p class="text-on-surface-variant text-xs italic mb-3"><?= htmlspecialchars($p['category'] ?? '') ?></p>
                <p class="text-on-surface-variant text-sm leading-relaxed"><?= htmlspecialchars($p['desc'] ?? '') ?></p>
                <div class="mt-3 flex items-center justify-between gap-3">
                    <button type="button" onclick="event.stopPropagation(); openDetailModal(<?= $idx ?>)" class="text-red-500 font-label font-bold text-xs uppercase tracking-widest hover:underline ui-link-pro">Lihat Detail &rarr;</button>
                    <a href="<?= htmlspecialchars((string)($p['shopee_url'] ?? build_shopee_product_link((string)($p['name'] ?? 'Produk Labuna')))) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       onclick="event.stopPropagation();"
                       class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors"
                       aria-label="Beli <?= htmlspecialchars((string)($p['name'] ?? 'produk')) ?> di Shopee"
                       title="Beli di Shopee">
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">shopping_cart</span>
                    </a>
                </div>
                <p class="text-on-surface-variant text-xs mt-2 opacity-75"><?= htmlspecialchars($p['category'] ?? '') ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Specifications Section -->
<section class="bg-surface-container py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Spesifikasi Teknis</p>
            <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface">Detail Kemasan & Ukuran</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 text-center border border-outline-variant shadow-md anim-card" data-aos="fade-up" data-aos-delay="100">
                <img src="img/Spesifikasi Karton.png" alt="Spesifikasi Karton" class="w-full h-40 object-cover rounded-lg mx-auto mb-4">
                <h3 class="font-headline font-bold text-lg mb-2">Spesifikasi Karton</h3>
                <p class="text-on-surface-variant text-sm">Detail dimensi dan kapasitas master carton untuk pengiriman.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border border-outline-variant shadow-md anim-card" data-aos="fade-up" data-aos-delay="100">
                <img src="img/Spesifikasi Pack.png" alt="Spesifikasi Pack" class="w-full h-40 object-cover rounded-lg mx-auto mb-4">
                <h3 class="font-headline font-bold text-lg mb-2">Spesifikasi Pack</h3>
                <p class="text-on-surface-variant text-sm">Ukuran netto dan bruto kemasan pack consumer.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border border-outline-variant shadow-md anim-card" data-aos="fade-up" data-aos-delay="100">
                <img src="img/Spesifikasi Dimensi.png" alt="Spesifikasi Dimensi" class="w-full h-40 object-cover rounded-lg mx-auto mb-4">
                <h3 class="font-headline font-bold text-lg mb-2">Spesifikasi Dimensi</h3>
                <p class="text-on-surface-variant text-sm">Dimensi produk jadi untuk perencanaan logistik.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border border-outline-variant shadow-md anim-card" data-aos="fade-up" data-aos-delay="100">
                <img src="img/Spesifikasi Berat.png" alt="Spesifikasi Berat" class="w-full h-40 object-cover rounded-lg mx-auto mb-4">
                <h3 class="font-headline font-bold text-lg mb-2">Spesifikasi Berat</h3>
                <p class="text-on-surface-variant text-sm">Berat bersih, kotor, dan toleransi standar.</p>
            </div>
        </div>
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
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Kategori</p>
                    <p id="modalLatin" class="text-on-surface-variant text-sm italic mb-4"></p>
                </div>
                
                <div>
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Deskripsi Singkat</p>
                    <p id="modalDesc" class="text-on-surface-variant text-sm leading-relaxed"></p>
                </div>

                <div>
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Harga</p>
                    <p id="modalPrice" class="text-on-surface font-headline font-bold text-base"></p>
                </div>
                
                <div class="border-t border-gray-100 pt-6">
                    <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Penjelasan Lengkap</p>
                    <p id="modalDetail" class="text-on-surface text-sm leading-relaxed"></p>
                </div>
            </div>
            
            <div class="flex gap-3 mt-8 mb-4">
                <button onclick="closeDetailModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-on-surface font-headline font-bold text-sm uppercase tracking-widest py-3 rounded-lg transition-colors buttonClick">Tutup</button>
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
</style>

<script>
const products = <?php echo json_encode($products); ?>;

function openShopeeLink(url) {
    if (!url) return;
    window.open(url, '_blank', 'noopener,noreferrer');
}

function openDetailModal(idx) {
    if (idx >= 0 && idx < products.length) {
        const p = products[idx];
        document.getElementById('modalTitle').textContent = p.name;
        document.getElementById('modalImg').src = p.img;
        document.getElementById('modalImg').alt = p.name;
        document.getElementById('modalLatin').textContent = p.category || '-';
        document.getElementById('modalDesc').textContent = p.desc;
        document.getElementById('modalPrice').textContent = p.price_display || '-';
        document.getElementById('modalDetail').textContent = p.detail || p.desc;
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

document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDetailModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('detailModal').classList.contains('hidden')) {
        closeDetailModal();
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

