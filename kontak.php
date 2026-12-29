<?php
$page_title = 'Kontak';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';



$subjekOptions = [
    [
        'value' => 'Pertanyaan',
        'label' => 'Pertanyaan',
        'desc' => 'Tanya produk, harga, atau informasi umum',
        'icon' => 'help',
    ],
    [
        'value' => 'Kerjasama',
        'label' => 'Kerjasama',
        'desc' => 'Ajukan peluang bisnis atau partnership',
        'icon' => 'handshake',
    ],
    [
        'value' => 'Pemesanan',
        'label' => 'Pemesanan',
        'desc' => 'Permintaan order atau pengadaan produk',
        'icon' => 'shopping_bag',
    ],
    [
        'value' => 'Lainnya',
        'label' => 'Lainnya',
        'desc' => 'Topik lain yang belum tercakup',
        'icon' => 'more_horiz',
    ],
];

$success = '';
$error   = '';
$nama    = '';
$email   = '';
$subjek  = '';
$pesan   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim((string)($_POST['nama']   ?? ''));
    $email  = trim((string)($_POST['email']  ?? ''));
    $subjek = trim((string)($_POST['subjek'] ?? ''));
    $pesan  = trim((string)($_POST['pesan']  ?? ''));

    if (!$nama || !$email || !$subjek || !$pesan) {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $emailBody = build_contact_email($nama, $email, $subjek, $pesan);
        $result = send_mail_native(
            MAIL_TO,
            MAIL_FROM_NAME,
            '[Kontak Website] ' . $subjek,
            $emailBody,
            $email
        );

        if ($result['success']) {
            $success = 'Pesan Anda telah terkirim! Kami akan segera menghubungi Anda.';
            // Reset form after success
            $nama = $email = $subjek = $pesan = '';
        } else {
            // Show generic error to user; log detail for admin
            error_log('[Kontak Form] Gagal kirim email: ' . $result['error']);
            $error = 'Pesan gagal terkirim. Silakan coba lagi atau hubungi kami langsung via WhatsApp.';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="relative bg-inverse-surface py-20 px-6 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none"
         style="background-image: radial-gradient(#f97316 0.5px, transparent 0.5px); background-size: 40px 40px;"></div>
    <div class="max-w-7xl mx-auto relative z-10" data-aos="fade-down">
        <p class="text-red-500 font-label font-bold text-xs tracking-widest uppercase mb-3">Hubungi Kami</p>
        <h1 class="font-headline font-extrabold text-5xl md:text-7xl text-white leading-tight">
            Kontak <span class="text-red-500 italic">Kami</span>
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-16">

    <!-- Contact Info -->
    <div>
        <h2 class="font-headline font-extrabold text-3xl text-on-surface mb-6">Mari Berkolaborasi</h2>
        <p class="text-on-surface-variant leading-relaxed mb-10">
            Kami terbuka untuk kemitraan, pertanyaan bisnis, dan pemesanan rempah premium. Tim kami siap membantu Anda menemukan solusi terbaik.
        </p>
        <div class="space-y-6">
            <a href="https://maps.google.com/?q=RT.13+RW.01+Dusun+Mejoyo+Kec.Bangsal+Kabupaten+Mojokerto+Jawa+Timur+61381" target="_blank" rel="noopener noreferrer"
               class="flex items-start gap-4 group cursor-pointer hover:no-underline">
                <span class="material-symbols-outlined text-red-500 text-2xl mt-0.5 group-hover:scale-110 transition-transform" style="font-variation-settings: 'FILL' 1;">location_on</span>
                <div>
                    <p class="font-headline font-bold text-on-surface text-sm mb-1 group-hover:text-red-500 transition-colors">Alamat</p>
                    <p class="text-on-surface-variant text-sm">RT.13/RW.01, Dusun Mejoyo, Mejoyo,<br>Kec. Bangsal, Kabupaten Mojokerto,<br>Jawa Timur 61381</p>
                </div>
            </a>
                <a href="https://mail.google.com/mail/?view=cm&to=jaringnusantarapt@gmail.com" target="_blank" rel="noopener noreferrer"
               class="flex items-start gap-4 group cursor-pointer hover:no-underline">
                <span class="material-symbols-outlined text-red-500 text-2xl mt-0.5 group-hover:scale-110 transition-transform" style="font-variation-settings: 'FILL' 1;">mail</span>
                <div>
                    <p class="font-headline font-bold text-on-surface text-sm mb-1 group-hover:text-red-500 transition-colors">Email</p>
                    <p class="text-on-surface-variant text-sm">jaringnusantarapt@gmail.com</p>
                </div>
            </a>
                <a href="https://wa.me/6285187000680" target="_blank" rel="noopener noreferrer"
               class="flex items-start gap-4 group cursor-pointer hover:no-underline">
                <span class="material-symbols-outlined text-red-500 text-2xl mt-0.5 group-hover:scale-110 transition-transform" style="font-variation-settings: 'FILL' 1;">phone</span>
                <div>
                    <p class="font-headline font-bold text-on-surface text-sm mb-1 group-hover:text-red-500 transition-colors">Telepon</p>
                    <p class="text-on-surface-variant text-sm">085187000680</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="bg-surface-container rounded-2xl p-8 border border-outline-variant anim-card shadow-lg" data-aos="fade-left" data-aos-duration="900">
        <?php if ($success): ?>
        <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 mb-6 text-sm">
            <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 mb-6 text-sm">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= htmlspecialchars(labuna_with_lang('kontak.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" novalidate>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block font-label font-bold text-xs uppercase tracking-widest text-on-surface-variant mb-2" for="nama">Nama Lengkap</label>
                    <input
                        type="text" id="nama" name="nama"
                        class="w-full rounded-lg border border-outline-variant bg-white px-4 py-3 text-on-surface text-sm focus:outline-none focus:border-red-500 transition-colors"
                        placeholder="Nama Anda"
                        value="<?= htmlspecialchars($nama) ?>"
                        required
                    />
                </div>
                <div>
                    <label class="block font-label font-bold text-xs uppercase tracking-widest text-on-surface-variant mb-2" for="email">Email</label>
                    <input
                        type="email" id="email" name="email"
                        class="w-full rounded-lg border border-outline-variant bg-white px-4 py-3 text-on-surface text-sm focus:outline-none focus:border-red-500 transition-colors"
                        placeholder="email@domain.com"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                    />
                </div>
            </div>
            <div class="mb-5">
                <label class="block font-label font-bold text-xs uppercase tracking-widest text-on-surface-variant mb-2" for="subjek">Subjek</label>
                <?php $selectedSubjek = $subjek; ?>
                <div class="relative" data-subjek-combo>
                    <input type="hidden" id="subjek" name="subjek" value="<?= htmlspecialchars($selectedSubjek) ?>" required>
                    <button
                        type="button"
                        id="subjekButton"
                        class="w-full flex items-center justify-between gap-4 rounded-xl border border-outline-variant bg-gradient-to-b from-white to-surface-container-low px-4 py-3.5 text-left text-on-surface text-sm font-medium shadow-[0_1px_0_rgba(255,255,255,0.7)_inset,0_8px_20px_rgba(0,0,0,0.04)] focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all duration-200"
                        aria-haspopup="listbox"
                        aria-expanded="false"
                    >
                        <span id="subjekButtonLabel" class="flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-red-50 text-red-500">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">filter_alt</span>
                            </span>
                            <span class="flex flex-col text-left">
                                <span class="text-sm font-semibold text-on-surface">Pilih subjek...</span>
                                <span class="text-xs text-on-surface-variant">Klik untuk membuka pilihan</span>
                            </span>
                        </span>
                        <span class="pointer-events-none text-on-surface-variant">
                            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </button>
                    <div
                        id="subjekMenu"
                        class="hidden absolute z-20 mt-2 w-full overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-[0_18px_40px_rgba(0,0,0,0.12)]"
                        role="listbox"
                    >
                        <?php foreach ($subjekOptions as $option): ?>
                            <button
                                type="button"
                                class="subjek-option flex w-full items-start gap-3 px-4 py-3 text-left transition-colors hover:bg-surface-container-low"
                                data-subjek-value="<?= htmlspecialchars($option['value']) ?>"
                                data-subjek-label="<?= htmlspecialchars($option['label']) ?>"
                                data-subjek-desc="<?= htmlspecialchars($option['desc']) ?>"
                                data-subjek-icon="<?= htmlspecialchars($option['icon']) ?>"
                                role="option"
                                aria-selected="<?= $selectedSubjek === $option['value'] ? 'true' : 'false' ?>"
                            >
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-500 shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">
                                        <?= htmlspecialchars($option['icon']) ?>
                                    </span>
                                </span>
                                <span class="flex flex-col">
                                    <span class="text-sm font-semibold text-on-surface"><?= htmlspecialchars($option['label']) ?></span>
                                    <span class="text-xs text-on-surface-variant leading-relaxed"><?= htmlspecialchars($option['desc']) ?></span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <label class="block font-label font-bold text-xs uppercase tracking-widest text-on-surface-variant mb-2" for="pesan">Pesan</label>
                <textarea
                    id="pesan" name="pesan" rows="5"
                    class="w-full rounded-lg border border-outline-variant bg-white px-4 py-3 text-on-surface text-sm focus:outline-none focus:border-red-500 transition-colors resize-none"
                    placeholder="Tuliskan pesan Anda di sini..."
                    required
                ><?= htmlspecialchars($pesan) ?></textarea>
            </div>
            <button
                type="submit"
                class="w-full bg-red-500 hover:bg-red-500 text-white font-headline font-bold text-sm uppercase tracking-widest py-3 rounded-lg transition-colors"
            >
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

<script>
(function () {
    const combo = document.querySelector('[data-subjek-combo]');
    if (!combo) return;

    const hiddenInput = combo.querySelector('#subjek');
    const button = combo.querySelector('#subjekButton');
    const menu = combo.querySelector('#subjekMenu');
    const labelWrap = combo.querySelector('#subjekButtonLabel');

    const optionMeta = new Map();
    combo.querySelectorAll('.subjek-option').forEach((item) => {
        optionMeta.set(item.dataset.subjekValue, {
            label: item.dataset.subjekLabel || item.dataset.subjekValue,
            desc: item.dataset.subjekDesc || '',
            icon: item.dataset.subjekIcon || 'help',
        });
    });

    function renderSelection(value) {
        const meta = optionMeta.get(value);
        if (!meta) {
            labelWrap.innerHTML = `
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-red-50 text-red-500">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">filter_alt</span>
                </span>
                <span class="flex flex-col text-left">
                    <span class="text-sm font-semibold text-on-surface">Pilih subjek...</span>
                    <span class="text-xs text-on-surface-variant">Klik untuk membuka pilihan</span>
                </span>
            `;
            return;
        }

        labelWrap.innerHTML = `
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-red-50 text-red-500">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">${meta.icon}</span>
            </span>
            <span class="flex flex-col text-left">
                <span class="text-sm font-semibold text-on-surface">${meta.label}</span>
                <span class="text-xs text-on-surface-variant">${meta.desc}</span>
            </span>
        `;
    }

    function openMenu() {
        menu.classList.remove('hidden');
        button.setAttribute('aria-expanded', 'true');
    }

    function closeMenu() {
        menu.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
    }

    renderSelection(hiddenInput.value);

    button.addEventListener('click', () => {
        if (menu.classList.contains('hidden')) {
            openMenu();
        } else {
            closeMenu();
        }
    });

    combo.querySelectorAll('.subjek-option').forEach((item) => {
        item.addEventListener('click', () => {
            hiddenInput.value = item.dataset.subjekValue || '';
            renderSelection(hiddenInput.value);
            closeMenu();
        });
    });

    document.addEventListener('click', (event) => {
        if (!combo.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
})();
</script>

<?php require_once 'includes/footer.php'; ?>
