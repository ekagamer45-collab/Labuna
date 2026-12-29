<?php
$page_title = 'Pabrik';
require_once 'includes/header.php';
?>

<section class="relative bg-inverse-surface py-20 px-6 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none"
         style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto relative z-10" data-aos="fade-down">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white/80 text-xs tracking-[0.2em] uppercase mb-4 anim-shine">Fasilitas Produksi</span>
        <h1 class="font-headline font-extrabold text-5xl md:text-7xl text-white leading-tight">
            Pabrik <span class="text-red-500 italic">Kami</span>
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center mb-20">
        <div class="rounded-2xl overflow-hidden shadow-2xl order-2 md:order-1 anim-zoom anim-card border border-outline-variant" data-aos="fade-right" data-aos-duration="900">
            <img
                src="pabrikimg/WhatsApp Image 2022-09-02 at 09.24.44 (2).jpeg"
                alt="Pabrik PT Labuna Jaring Nusantara"
                class="w-full h-80 md:h-96 object-cover transition-transform duration-700 hover:scale-105"
            />
        </div>
        <div class="order-1 md:order-2" data-aos="fade-left" data-aos-duration="900">
            <span class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-2 block">Standar Produksi</span>
            <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-on-surface mb-6">Fasilitas Modern Berstandar Internasional</h2>
            <p class="text-on-surface-variant text-base leading-relaxed mb-4">
                Pabrik kami dilengkapi dengan teknologi pengolahan rempah terkini, memastikan setiap produk yang dihasilkan memenuhi standar kualitas internasional dengan tetap menjaga keaslian cita rasa nusantara.
            </p>
            <p class="text-on-surface-variant text-base leading-relaxed">
                Proses produksi kami bersertifikat dan mengutamakan kebersihan, konsistensi mutu, serta keberlanjutan lingkungan.
            </p>
        </div>
    </div>

    <?php
    $pabrik_photos = [
        'pabrikimg/WhatsApp Image 2022-09-02 at 09.24.47.jpeg',
        'pabrikimg/WhatsApp Image 2022-09-10 at 20.24.46 (1).jpeg',
        'pabrikimg/WhatsApp Image 2022-09-10 at 20.24.47 (1).jpeg',
        'pabrikimg/WhatsApp Image 2022-09-10 at 20.24.48.jpeg',
        'pabrikimg/WhatsApp Image 2022-09-10 at 20.24.49.jpeg',
        'pabrikimg/WhatsApp Image 2022-09-10 at 20.24.51 (1).jpeg',
    ];
    ?>
    <div class="mb-20">
        <div class="flex items-center justify-between mb-8" data-aos="fade-right">
            <div>
                <span class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-1 block">Dokumentasi</span>
                <h3 class="font-headline font-extrabold text-2xl md:text-3xl text-on-surface">Galeri Pabrik</h3>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($pabrik_photos as $idx => $photo): ?>
            <div class="rounded-xl overflow-hidden border border-outline-variant shadow-md anim-zoom anim-card bg-white" data-aos="fade-up" data-aos-delay="<?= 80 * ($idx % 3) ?>">
                <img src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="Dokumentasi pabrik PT Labuna Jaring Nusantara" class="w-full h-60 object-cover transition-transform duration-700 hover:scale-105" loading="lazy" />
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Features grid -->
    <div class="mb-10 text-center" data-aos="fade-down">
        <span class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-2 block">Keunggulan</span>
        <h3 class="font-headline font-extrabold text-2xl md:text-3xl text-on-surface">Standar &amp; Kapasitas Industri</h3>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php
        $features = [
            ['icon' => 'factory', 'title' => 'Teknologi Modern', 'desc' => 'Mesin pengolahan rempah berteknologi tinggi untuk hasil optimal.', 'delay' => '50'],
            ['icon' => 'verified', 'title' => 'Bersertifikat', 'desc' => 'Fasilitas telah tersertifikasi standar keamanan pangan nasional dan internasional.', 'delay' => '150'],
            ['icon' => 'eco', 'title' => 'Ramah Lingkungan', 'desc' => 'Proses produksi yang berkelanjutan dan minim dampak lingkungan.', 'delay' => '250'],
            ['icon' => 'local_shipping', 'title' => 'Kapasitas Besar', 'desc' => 'Mampu memenuhi permintaan grosir skala besar untuk ekspor internasional.', 'delay' => '100'],
            ['icon' => 'science', 'title' => 'Lab Quality Control', 'desc' => 'Laboratorium internal untuk pengujian mutu setiap batch produksi.', 'delay' => '200'],
            ['icon' => 'groups', 'title' => 'SDM Terlatih', 'desc' => 'Tim produksi yang terlatih dan berpengalaman di industri rempah.', 'delay' => '300'],
        ];
        foreach ($features as $f):
        ?>
        <div class="bg-surface-container rounded-xl p-6 border border-outline-variant anim-card" data-aos="fade-up" data-aos-delay="<?= $f['delay'] ?>">
            <span class="material-symbols-outlined text-red-500 text-3xl mb-3 block animate-float" style="font-variation-settings: 'FILL' 1;"><?= $f['icon'] ?></span>
            <p class="font-headline font-bold text-on-surface text-base mb-2"><?= $f['title'] ?></p>
            <p class="text-on-surface-variant text-sm leading-relaxed"><?= $f['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
