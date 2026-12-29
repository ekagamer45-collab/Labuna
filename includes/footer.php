<!-- Footer -->
<footer class="mt-auto w-full text-white" style="background: linear-gradient(180deg, #a9141c 0%, #8f1118 100%); box-shadow: 0 -12px 30px rgba(0, 0, 0, 0.12);">
    <div class="w-full px-6 py-14 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr_1fr] gap-10 lg:gap-12 items-start">

            <!-- Brand column -->
            <div class="space-y-4">
                <img src="Logo Baru/Logo Baru.png" alt="PT Labuna Jaring Nusantara" class="h-20 w-auto object-contain brightness-0 invert notranslate" translate="no">
                <p class="text-white/70 text-sm md:text-base leading-relaxed max-w-[34rem] pl-4 md:pl-6 lg:pl-7">
                    <span class="notranslate" translate="no">PT Labuna Jaring Nusantara</span> membangun rantai pasok rempah yang stabil, berkualitas, dan siap mendukung kebutuhan bisnis modern.
                </p>
                <div class="flex flex-wrap gap-2 pt-2">
                    <span class="inline-flex items-center px-4 py-2 rounded-full border border-white/22 bg-white/8 text-white/80 text-[11px] md:text-xs font-semibold tracking-[0.2em] uppercase anim-shine">Quality First</span>
                    <span class="inline-flex items-center px-4 py-2 rounded-full border border-white/22 bg-white/8 text-white/80 text-[11px] md:text-xs font-semibold tracking-[0.2em] uppercase anim-shine">Export Ready</span>
                    <span class="inline-flex items-center px-4 py-2 rounded-full border border-white/22 bg-white/8 text-white/80 text-[11px] md:text-xs font-semibold tracking-[0.2em] uppercase anim-shine">Stable Supply</span>
                </div>
            </div>

            <!-- Navigation -->
            <div>
                <p class="font-headline font-bold text-white tracking-[0.2em] text-xs uppercase mb-5">Navigasi</p>
                <ul class="grid grid-cols-2 gap-x-6 gap-y-3">
                    <?php
                    $footer_nav = [
                        'index'      => 'Beranda',
                        'profil'     => 'Profil',
                        'pabrik'     => 'Pabrik',
                        'distribusi' => 'Distribusi',
                        'produk'     => 'Produk',
                        'galery'     => 'Galery',
                        'kontak'     => 'Kontak',
                    ];
                    foreach ($footer_nav as $page => $label):
                    ?>
                    <li>
                        <a href="<?= htmlspecialchars(labuna_with_lang($page . '.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="text-white/78 hover:text-white text-sm md:text-[15px] transition-all duration-200 hover:translate-x-1 inline-block">
                            <?= $label ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <p class="font-headline font-bold text-white tracking-[0.2em] text-xs uppercase mb-5">Kontak</p>
                <ul class="space-y-4">
                    <li>
                        <a href="https://maps.google.com/?q=RT.13+RW.01+Dusun+Mejoyo+Kec.Bangsal+Kabupaten+Mojokerto+Jawa+Timur+61381" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-3 hover:no-underline">
                            <span class="material-symbols-outlined text-white/70 group-hover:text-white text-base mt-0.5 transition-transform duration-300 group-hover:scale-125" style="font-variation-settings:'FILL' 1;">location_on</span>
                            <span class="text-white/75 group-hover:text-white text-sm leading-relaxed transition-colors">RT.13/RW.01, Dusun Mejoyo, Mejoyo, Kec. Bangsal, Kabupaten Mojokerto, Jawa Timur 61381</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://mail.google.com/mail/?view=cm&to=jaringnusantarapt@gmail.com" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-3 hover:no-underline">
                            <span class="material-symbols-outlined text-white/70 group-hover:text-white text-base mt-0.5 transition-transform duration-300 group-hover:scale-125" style="font-variation-settings:'FILL' 1;">mail</span>
                            <span class="text-white/75 group-hover:text-white text-sm leading-relaxed notranslate transition-colors" translate="no">jaringnusantarapt@gmail.com</span>
                        </a>
                    </li>
                </ul>
                <div class="flex gap-4 mt-6 pt-4 border-t border-white/10">
                    <a href="https://www.facebook.com/labunanusantara" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white/70 hover:text-white transition-all duration-300 hover:scale-110 hover:-translate-y-1" title="Facebook">
                        <i class="fa-brands fa-facebook-f text-[18px] leading-none" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.instagram.com/labunanusantara?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white/70 hover:text-white transition-all duration-300 hover:scale-110 hover:-translate-y-1" title="Instagram">
                        <i class="fa-brands fa-instagram text-[18px] leading-none" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.tiktok.com/@labunanusantara" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white/70 hover:text-white transition-all duration-300 hover:scale-110 hover:-translate-y-1" title="TikTok">
                        <i class="fa-brands fa-tiktok text-[18px] leading-none" aria-hidden="true"></i>
                    </a>
                    <a href="https://youtube.com/@labunanusantara?si=enRYeg0QtJQYBhuF" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white/70 hover:text-white transition-all duration-300 hover:scale-110 hover:-translate-y-1" title="YouTube">
                        <i class="fa-brands fa-youtube text-[18px] leading-none" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
    <div class="border-t border-white/10 bg-black/10 w-full">
        <div class="w-full px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-2 text-center md:text-left">
            <p class="text-white/55 text-xs tracking-[0.2em] uppercase">&copy; <?= date('Y') ?> <span class="notranslate" translate="no">PT Labuna Jaring Nusantara</span>. All rights reserved.</p>
            <p class="text-white/45 text-xs tracking-[0.18em] uppercase">Premium Spice Supply Partner</p>
        </div>
    </div>
</footer>

<!-- Floating Back to Top Button -->
<button id="backToTopBtn" type="button" aria-label="Kembali ke atas" class="fixed bottom-6 right-6 z-40 bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-full shadow-2xl flex items-center justify-center cursor-pointer border border-white/20">
    <span class="material-symbols-outlined text-2xl font-bold">arrow_upward</span>
</button>

<!-- AOS Scroll Animation Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Automatically inject data-aos to grid cards, banners, and sections across all pages
        const autoTargets = [
            'section > .max-w-7xl > .grid > div',
            'section > .max-w-5xl > .grid > div',
            '.modern-kpi-card',
            '.modern-company-panel',
            '.modern-pill',
            '.anim-card',
            '[data-featured-card]'
        ];

        document.querySelectorAll(autoTargets.join(',')).forEach((el) => {
            if (!el.hasAttribute('data-aos')) {
                el.setAttribute('data-aos', 'fade-up');
            }
            if (!el.classList.contains('anim-card')) {
                el.classList.add('anim-card');
            }
        });

        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 40,
            disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
        });

        // Back to top logic
        const backToTopBtn = document.getElementById('backToTopBtn');
        if (backToTopBtn) {
            window.addEventListener('scroll', function () {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('show');
                } else {
                    backToTopBtn.classList.remove('show');
                }
            }, { passive: true });

            backToTopBtn.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    });
</script>
</body>
</html>
