<?php
$page_title = 'Profil';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="relative bg-inverse-surface py-20 px-6 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none"
         style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto relative z-10" data-aos="fade-down">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white/80 text-xs tracking-[0.2em] uppercase mb-4 anim-shine">Tentang Kami</span>
        <h1 class="font-headline font-extrabold text-5xl md:text-7xl text-white leading-tight">
            Perusahaan <span class="text-red-500 italic">PT Labuna Jaring Nusantara.</span>
        </h1>
    </div>
</section>

<!-- Profil Content -->
<section class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
    <div data-aos="fade-right" data-aos-duration="900">
        <p class="text-on-surface-variant text-base leading-relaxed mb-6">
            PT Labuna Jaring Nusantara mewakili evolusi canggih dari perdagangan rempah tradisional. Apa yang dimulai sebagai UMKM (Usaha Mikro, Kecil, dan Menengah) yang penuh semangat telah berkembang menjadi infrastruktur PT (Perseroan Terbatas) yang terformalisasi.
        </p>
        <p class="text-on-surface-variant text-base leading-relaxed mb-10">
            Perjalanan kami ditentukan oleh komitmen terhadap estetika "The Modern Apothecary"—menjembatani kesenjangan antara keunggulan pertanian Indonesia yang murni dan standar premium global. Kami tidak hanya memasok rempah-rempah; kami memilih jiwa terroir nusantara.
        </p>

        <!-- Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-surface-container rounded-xl p-6 border border-outline-variant anim-card" data-aos="fade-up" data-aos-delay="100">
                <span class="material-symbols-outlined text-red-500 text-3xl mb-3 block animate-float" style="font-variation-settings: 'FILL' 1;">spa</span>
                <p class="text-on-surface-variant text-sm leading-relaxed">
                    Lahir dari kemitraan langsung dengan petani lokal di Sumatra dan Maluku, dengan memprioritaskan integritas organik dan perdagangan yang adil.
                </p>
            </div>
            <div class="bg-surface-container rounded-xl p-6 border border-outline-variant anim-card" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-red-500 text-3xl animate-float" style="font-variation-settings: 'FILL' 1;">account_balance</span>
                    <div>
                        <p class="font-headline font-bold text-on-surface text-xs uppercase tracking-widest">PT Labuna</p>
                        <p class="font-headline font-bold text-on-surface text-xs uppercase tracking-widest">Nusantara</p>
                    </div>
                </div>
                <p class="text-on-surface-variant text-sm leading-relaxed">
                    Diformalkan menjadi entitas korporat yang kuat untuk menangani grosir internasional, kepatuhan, dan distribusi berskala besar.
                </p>
            </div>
        </div>
    </div>

    <div data-aos="fade-left" data-aos-duration="900">
        <div class="rounded-xl overflow-hidden shadow-2xl anim-zoom anim-card border border-outline-variant">
            <img
                src="img/produk-botol-new.jpg"
                alt="Produk botol Labuna"
                class="w-full h-[450px] object-contain bg-white transition-transform duration-700 hover:scale-105"
            />
        </div>
    </div>
</section>

<!-- Timeline Infographic Horizontal -->
<section class="bg-surface-container-low py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-down">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 text-red-600 text-xs tracking-widest font-bold uppercase mb-3 anim-shine">Company Journey</span>
            <h2 class="font-headline font-extrabold text-3xl md:text-4xl text-center text-on-surface">Perjalanan Perusahaan</h2>
        </div>
        <div class="relative">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-16 items-center justify-items-center relative z-10">
                <?php
                $timeline = [
                    ['year' => '2017', 'title' => 'Awal Mula', 'desc' => 'Memulai kemitraan dengan petani rempah lokal di Sumatra dan Maluku.', 'icon' => 'local_florist', 'delay' => '100'],
                    ['year' => '2020', 'title' => 'Ekspansi', 'desc' => 'Memperluas jaringan distribusi ke pasar regional Asia Tenggara.', 'icon' => 'trending_up', 'delay' => '250'],
                    ['year' => '2024', 'title' => 'PT Labuna Jaring Nusantara', 'desc' => 'Formalisasi menjadi PT untuk menangani ekspor internasional berskala besar.', 'icon' => 'apartment', 'delay' => '400'],
                ];
                foreach ($timeline as $item):
                ?>
                <div class="group anim-card rounded-2xl p-6 bg-white/60 border border-outline-variant/60 w-full" data-aos="fade-up" data-aos-delay="<?= $item['delay'] ?>">
                    <!-- Icon circle -->
                    <div class="w-24 h-24 md:w-28 md:h-28 mx-auto mb-8 rounded-3xl bg-gradient-to-br from-red-50 to-red-100 border-4 border-white/50 shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-500 text-4xl md:text-5xl" style="font-variation-settings: 'FILL' 1;"><?= $item['icon'] ?></span>
                    </div>
                    <!-- Content -->
                    <div class="text-center px-4 md:px-0">
                        <p class="text-red-500 font-headline font-bold text-4xl md:text-5xl mb-4 group-hover:scale-105 transition-transform duration-300"><?= $item['year'] ?></p>
                        <p class="font-headline font-bold text-on-surface text-2xl mb-4"><?= $item['title'] ?></p>
                        <p class="text-on-surface-variant text-base leading-relaxed max-w-md mx-auto"><?= $item['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
