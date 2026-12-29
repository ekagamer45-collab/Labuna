<?php

$current_page = basename($_SERVER['PHP_SELF'], '.php');

$supported_languages = [
    'id' => 'Indonesia',
    'en' => 'English',
    'ar' => 'Arabic',
    'zh-CN' => 'Chinese (Simplified)',
    'es' => 'Spanish',
    'fr' => 'French',
    'de' => 'German',
    'ja' => 'Japanese',
    'ko' => 'Korean',
    'ru' => 'Russian',
    'pt' => 'Portuguese',
    'it' => 'Italian',
    'nl' => 'Dutch',
    'tr' => 'Turkish',
    'hi' => 'Hindi',
    'th' => 'Thai',
    'vi' => 'Vietnamese',
    'ms' => 'Malay',
];

$active_lang = 'id';
$requested_lang = $_GET['lang'] ?? $_COOKIE['labuna_lang'] ?? 'id';
if (is_string($requested_lang) && isset($supported_languages[$requested_lang])) {
    $active_lang = $requested_lang;
}

$lang_in_query = $_GET['lang'] ?? null;
$has_valid_lang_query = is_string($lang_in_query) && isset($supported_languages[$lang_in_query]);
$is_get_or_head = in_array(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), ['GET', 'HEAD'], true);
if (!$has_valid_lang_query && $is_get_or_head) {
    $current_uri = $_SERVER['REQUEST_URI'] ?? '';
    $parts = parse_url($current_uri);
    $path = $parts['path'] ?? '/';
    $query = [];

    if (isset($parts['query'])) {
        parse_str($parts['query'], $query);
    }

    $query['lang'] = $active_lang;
    $redirect_target = $path . '?' . http_build_query($query);

    if (isset($parts['fragment'])) {
        $redirect_target .= '#' . $parts['fragment'];
    }

    header('Location: ' . $redirect_target);
    exit;
}

if (!isset($_COOKIE['labuna_lang']) || $_COOKIE['labuna_lang'] !== $active_lang) {
    setcookie('labuna_lang', $active_lang, [
        'expires' => time() + (86400 * 365),
        'path' => '/',
        'samesite' => 'Lax',
    ]);
    $_COOKIE['labuna_lang'] = $active_lang;
}

if (!isset($_COOKIE['googtrans']) || $_COOKIE['googtrans'] !== '/id/' . $active_lang) {
    setcookie('googtrans', '/id/' . $active_lang, [
        'expires' => time() + (86400 * 365),
        'path' => '/',
        'samesite' => 'Lax',
    ]);
    $_COOKIE['googtrans'] = '/id/' . $active_lang;
}



if (!function_exists('labuna_with_lang')) {
    function labuna_with_lang(string $path, string $lang): string
    {
        $parts = parse_url($path);
        $query = [];

        if (isset($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $query['lang'] = $lang;

        $rebuilt = $parts['path'] ?? $path;
        if (!empty($query)) {
            $rebuilt .= '?' . http_build_query($query);
        }

        if (isset($parts['fragment'])) {
            $rebuilt .= '#' . $parts['fragment'];
        }

        return $rebuilt;
    }
}

?>

<!DOCTYPE html>

<html lang="id" data-ui-lang="<?= htmlspecialchars($active_lang, ENT_QUOTES, 'UTF-8') ?>">

<head>

    <meta charset="utf-8"/>

    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>

    <title>PT Labuna Jaring Nusantara<?php if (isset($page_title)) echo ' - ' . htmlspecialchars($page_title); ?></title>

    <link rel="icon" type="image/x-icon" href="favicon.ico"/>

    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet"/>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>

    <script>

      tailwind.config = {

        darkMode: "class",

        theme: {

          extend: {

            colors: {

                "outline": "#8c7164",

                "secondary-fixed-dim": "#f1bc8c",

                "inverse-on-surface": "#f7efeb",

                "secondary-container": "#fdc796",

                "on-secondary": "#ffffff",

                "on-surface-variant": "#584237",

                "on-error": "#ffffff",

                "tertiary-fixed-dim": "#d2c4b2",

                "on-error-container": "#93000a",

                "surface-dim": "#e0d9d4",

                "tertiary-fixed": "#efe0cd",

                "on-tertiary-fixed-variant": "#4f4538",

                "on-secondary-fixed": "#2d1600",

                "secondary": "#7e562e",

                "on-tertiary-fixed": "#221a0f",

                "background": "#fff8f4",

                "primary": "#9d4300",

                "on-surface": "#1e1b18",

                "surface-container-lowest": "#ffffff",

                "on-primary": "#ffffff",

                "surface-container": "#f4ece8",

                "inverse-surface": "#33302d",

                "error-container": "#ffdad6",

                "secondary-fixed": "#ffdcbf",

                "on-tertiary": "#ffffff",

                "on-background": "#1e1b18",

                "primary-fixed-dim": "#ffb690",

                "outline-variant": "#e0c0b1",

                "surface-tint": "#9d4300",

                "surface-container-highest": "#e9e1dc",

                "surface-bright": "#fff8f4",

                "on-primary-fixed-variant": "#783200",

                "surface": "#fff8f4",

                "primary-fixed": "#ffdbca",

                "primary-container": "#EF4444",

                "surface-container-high": "#eee7e2",

                "surface-container-low": "#faf2ed",

                "surface-variant": "#e9e1dc",

                "tertiary-container": "#a59988",

                "on-tertiary-container": "#3a3125",

                "on-secondary-container": "#79512a",

                "on-primary-fixed": "#341100",

                "on-primary-container": "#582200",

                "tertiary": "#675d4e",

                "error": "#ba1a1a",

                "inverse-primary": "#ffb690",

                "on-secondary-fixed-variant": "#633f19"

            },

            borderRadius: {

                "DEFAULT": "0.25rem",

                "lg": "0.5rem",

                "xl": "0.75rem",

                "full": "9999px"

            },

            fontFamily: {

                "headline": ["Plus Jakarta Sans"],

                "body": ["Manrope"],

                "label": ["Manrope"]

            }

          }

        }

      }

    </script>

    <style>

        :root {

            --ui-ease-out: cubic-bezier(0.22, 1, 0.36, 1);

            --ui-ease-press: cubic-bezier(0.34, 1.56, 0.64, 1);

        }

        html {

            scroll-behavior: smooth;

            -ms-overflow-style: none;

            scrollbar-width: none;

        }

        html::-webkit-scrollbar,

        body::-webkit-scrollbar {

            width: 0;

            height: 0;

            display: none;

        }

        .material-symbols-outlined {

            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;

        }

        body {

            font-family: 'Manrope', sans-serif;

            background-color: #fff8f4;

            color: #1e1b18;

            margin: 0;

            padding: 0;

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            overflow-x: hidden;

        }

        .ui-btn-pro {

            position: relative;

            transform: translateZ(0);

            transition: transform 0.24s var(--ui-ease-out), box-shadow 0.24s var(--ui-ease-out), filter 0.24s var(--ui-ease-out);

            will-change: transform;

        }

        .ui-btn-pro:hover {

            transform: translateY(-2px) scale(1.01);

            filter: saturate(1.04);

            box-shadow: 0 10px 22px rgba(157, 67, 0, 0.18);

        }

        .ui-btn-pro:active {

            transform: translateY(0) scale(0.98);

            transition-timing-function: var(--ui-ease-press);

        }

        .ui-btn-pro:focus-visible {

            outline: 2px solid #ef4444;

            outline-offset: 2px;

        }

        .ui-card-pro {

            position: relative;

            isolation: isolate;

            transform: translateZ(0);

            transition: transform 0.32s var(--ui-ease-out), box-shadow 0.32s var(--ui-ease-out), border-color 0.32s var(--ui-ease-out);

            will-change: transform;

        }

        .ui-card-pro::before {

            content: '';

            position: absolute;

            inset: 0;

            border-radius: inherit;

            background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(255, 255, 255, 0));

            opacity: 0;

            transition: opacity 0.32s var(--ui-ease-out);

            pointer-events: none;

            z-index: 0;

        }

        .ui-card-pro > * {

            position: relative;

            z-index: 1;

        }

        .ui-card-pro:hover {

            transform: translateY(-5px);

            box-shadow: 0 16px 34px rgba(47, 26, 8, 0.14);

            border-color: #e7b8a2;

        }

        .ui-card-pro:hover::before {

            opacity: 1;

        }

        .ui-link-pro {

            display: inline-block;

            transition: transform 0.24s var(--ui-ease-out), letter-spacing 0.24s var(--ui-ease-out), color 0.24s var(--ui-ease-out);

        }

        .ui-link-pro:hover {

            transform: translateX(4px);

            letter-spacing: 0.14em;

        }

        .nav-link {

            font-family: 'Plus Jakarta Sans', sans-serif;

            font-weight: 700;

            font-size: 0.75rem;

            letter-spacing: 0.12em;

            text-transform: uppercase;

            color: #1e1b18;

            text-decoration: none;

            padding: 0.25rem 0;

            border-bottom: 2px solid transparent;

            transition: border-color 0.2s, color 0.2s;

            position: relative;

        }

        .lang-select {

            appearance: none;

            border: 1px solid #e0c0b1;

            border-radius: 9999px;

            background: #fff8f4;

            color: #1e1b18;

            font-family: 'Plus Jakarta Sans', sans-serif;

            font-size: 0.7rem;

            font-weight: 700;

            letter-spacing: 0.08em;

            text-transform: uppercase;

            line-height: 1.2;

            padding: 0.45rem 2rem 0.45rem 0.85rem;

            background-image: linear-gradient(45deg, transparent 50%, #ef4444 50%), linear-gradient(135deg, #ef4444 50%, transparent 50%);

            background-position: calc(100% - 16px) calc(50% - 1.5px), calc(100% - 11px) calc(50% - 1.5px);

            background-size: 5px 5px, 5px 5px;

            background-repeat: no-repeat;

            transition: border-color 0.2s ease, box-shadow 0.2s ease;

        }

        .lang-select:focus-visible {

            outline: none;

            border-color: #ef4444;

            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.2);

        }

        .goog-te-gadget-simple {

            border: 0 !important;

            background: transparent !important;

        }

        #google_translate_element,

        .goog-logo-link,

        .goog-te-gadget span {

            display: none !important;

        }

        .goog-te-banner-frame.skiptranslate {

            display: none !important;

        }

        iframe.goog-te-banner-frame {

            display: none !important;

            visibility: hidden !important;

            height: 0 !important;

        }

        .skiptranslate iframe {

            display: none !important;

        }

        body {

            top: 0 !important;

        }

        #goog-gt-tt,

        .goog-text-highlight {

            display: none !important;

            box-shadow: none !important;

            background: transparent !important;

        }

        @media (max-width: 767px) {

            .lang-select {

                width: 100%;

                font-size: 0.68rem;

            }

        }

        .nav-link::after {

            content: '';

            position: absolute;

            left: 0;

            bottom: -0.35rem;

            width: 100%;

            height: 2px;

            background: #EF4444;

            border-radius: 9999px;

            transform: scaleX(0);

            transform-origin: left;

            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);

            opacity: 0.9;

        }

        .nav-link.active {

            color: #EF4444;

            border-bottom-color: transparent;

        }

        .nav-link.active::after {

            transform: scaleX(1);

        }

        @keyframes nav-click-ripple {

            0%   { transform: scale(1); color: #EF4444; }

            30%  { transform: scale(0.88); color: #B91C1C; }

            70%  { transform: scale(1.08); color: #EF4444; }

            100% { transform: scale(1); }

        }

        .nav-link {

            display: inline-block;

        }

        .nav-link.nav-clicked {

            animation: nav-click-ripple 0.3s cubic-bezier(.36,.07,.19,.97) both;

        }

        .site-nav {

            position: fixed !important;

            top: 0;

            left: 0;

            right: 0;

            z-index: 1200;

            background: #ffffff;

            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;

            will-change: transform;

        }

        .site-nav-offset {

            height: var(--site-nav-height, 112px);

            width: 100%;

        }

        .site-nav.site-nav-hidden {

            transform: translateY(0);

        }

        #navActiveIndicator {

            pointer-events: none;

            opacity: 0;

            transition: left 0.3s cubic-bezier(0.22, 1, 0.36, 1), width 0.3s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;

        }

        @media (prefers-reduced-motion: reduce) {

            .site-nav,

            #navActiveIndicator,

            .nav-link::after,

            .ui-btn-pro,

            .ui-card-pro,

            .ui-link-pro {

                transition: none !important;

                animation: none !important;

            }

            .ui-btn-pro:hover,

            .ui-btn-pro:active,

            .ui-card-pro:hover,

            .ui-link-pro:hover {

                transform: none !important;

                box-shadow: none !important;

            }

        }

    
        /* ===== Modern Animation Utilities ===== */
        html { scroll-behavior: smooth; }
        @keyframes floatSlow { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
        @keyframes pulseGlow { 0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.45); } 50% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); } }
        @keyframes badgeShine { 0% { left: -75%; } 25%, 100% { left: 140%; } }
        .animate-float { animation: floatSlow 4s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulseGlow 2.5s infinite; }
        .anim-card { transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease; }
        .anim-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.12), 0 8px 15px -5px rgba(0, 0, 0, 0.08); border-color: rgba(239, 68, 68, 0.4) !important; }
        .anim-zoom { overflow: hidden; }
        .anim-zoom img { transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1); }
        .anim-zoom:hover img { transform: scale(1.06); }
        .anim-shine { position: relative; overflow: hidden; }
        .anim-shine::after { content: ''; position: absolute; top: -50%; left: -75%; width: 25%; height: 200%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent); transform: rotate(25deg); animation: badgeShine 4s infinite; }
        #backToTopBtn { opacity: 0; visibility: hidden; transform: translateY(20px) scale(0.9); transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1); }
        #backToTopBtn.show { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
        #backToTopBtn:hover { transform: translateY(-4px) scale(1.05); box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4); }

    </style>

</head>

<body>

<div id="google_translate_element" aria-hidden="true"></div>



<!-- Navbar -->

<nav id="siteNav" class="site-nav z-50 bg-white border-b border-outline-variant shadow-sm relative">

    <div id="navScrollProgress" class="absolute left-0 top-0 h-[2px] w-0 bg-red-500/80"></div>

    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <a href="<?= htmlspecialchars(labuna_with_lang('index.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="notranslate" translate="no">

            <img src="Logo Baru/Logo Baru.png" alt="PT Labuna Jaring Nusantara" class="h-24 md:h-28 w-auto transition-transform hover:scale-105">

        </a>

        <!-- Mobile hamburger -->

        <button id="nav-toggle" class="md:hidden flex flex-col gap-1.5 p-2" aria-label="Toggle menu">

            <span class="block w-6 h-0.5 bg-on-surface"></span>

            <span class="block w-6 h-0.5 bg-on-surface"></span>

            <span class="block w-6 h-0.5 bg-on-surface"></span>

        </button>

        <div class="hidden md:flex items-center gap-6">
            <ul id="nav-menu" class="flex items-center gap-8 relative">

                <?php

                $nav_items = [

                    'index'      => 'Beranda',

                    'profil'     => 'Profil',

                    'pabrik'     => 'Pabrik',

                    'distribusi' => 'Distribusi',

                    'produk'     => 'Produk',

                    'galery'     => 'Galery',

                    'kontak'     => 'Kontak',

                ];

                foreach ($nav_items as $page => $label):

                    $active = ($current_page === $page) ? 'active' : '';

                ?>

                <li><a href="<?= htmlspecialchars(labuna_with_lang($page . '.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="nav-link <?= $active ?>"><?= $label ?></a></li>

                <?php endforeach; ?>

                <span id="navActiveIndicator" class="absolute -bottom-1 h-0.5 bg-red-500 rounded-full"></span>

            </ul>

            <div class="flex items-center gap-3">
                <label for="langSwitchDesktop" class="sr-only">Pilih bahasa</label>
                <select id="langSwitchDesktop" class="lang-select" onchange="setLabunaLanguage(this.value)">
                    <?php foreach ($supported_languages as $langCode => $langLabel): ?>
                        <option value="<?= htmlspecialchars($langCode, ENT_QUOTES, 'UTF-8') ?>" <?= $active_lang === $langCode ? 'selected' : '' ?>>
                            <?= htmlspecialchars($langLabel, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

    </div>

    <!-- Mobile menu -->

    <ul id="nav-mobile" class="hidden flex-col gap-4 px-6 pb-4 md:hidden">

        <li>
            <label for="langSwitchMobile" class="block text-[11px] font-bold uppercase tracking-[0.14em] text-on-surface-variant mb-2">Pilih Bahasa</label>
            <select id="langSwitchMobile" class="lang-select" onchange="setLabunaLanguage(this.value)">
                <?php foreach ($supported_languages as $langCode => $langLabel): ?>
                    <option value="<?= htmlspecialchars($langCode, ENT_QUOTES, 'UTF-8') ?>" <?= $active_lang === $langCode ? 'selected' : '' ?>>
                        <?= htmlspecialchars($langLabel, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </li>

        <?php foreach ($nav_items as $page => $label):

            $active = ($current_page === $page) ? 'active' : '';

        ?>

        <li><a href="<?= htmlspecialchars(labuna_with_lang($page . '.php', $active_lang), ENT_QUOTES, 'UTF-8') ?>" class="nav-link <?= $active ?>"><?= $label ?></a></li>

        <?php endforeach; ?>

    </ul>

</nav>

<div id="siteNavOffset" class="site-nav-offset" aria-hidden="true"></div>

<script>

    const LABUNA_DEFAULT_LANG = 'id';
    const LABUNA_SERVER_LANG = <?= json_encode($active_lang, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;

    function normalizeLangCode(langCode) {
        if (!langCode || typeof langCode !== 'string') return LABUNA_DEFAULT_LANG;
        const code = langCode.trim();
        const lower = code.toLowerCase();

        if (lower === 'zh-cn' || lower === 'zh_cn' || lower === 'zh') return 'zh-CN';
        if (lower === 'pt-br') return 'pt';
        return code;
    }

    const urlLang = new URL(window.location.href).searchParams.get('lang');
    const LABUNA_ACTIVE_LANG = normalizeLangCode(urlLang || LABUNA_SERVER_LANG);

    function getCookieDomainCandidates() {
        const host = window.location.hostname || '';
        const domains = [];

        if (host && host.includes('.')) {
            domains.push(host);

            const nakedHost = host.replace(/^www\./, '');
            if (nakedHost && nakedHost !== host) {
                domains.push(nakedHost);
            }

            domains.push('.' + nakedHost);
        }

        return Array.from(new Set(domains));
    }

    function writeCookie(name, value, expires, domain) {
        let cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires + '; path=/; SameSite=Lax';
        if (domain) {
            cookie += '; domain=' + domain;
        }
        document.cookie = cookie;
    }

    function setCookie(name, value, days) {
        const expires = new Date(Date.now() + days * 864e5).toUTCString();
        writeCookie(name, value, expires, '');
        getCookieDomainCandidates().forEach(function(domain) {
            writeCookie(name, value, expires, domain);
        });
    }

    function clearCookie(name) {
        const expires = 'Thu, 01 Jan 1970 00:00:00 GMT';
        writeCookie(name, '', expires, '');
        getCookieDomainCandidates().forEach(function(domain) {
            writeCookie(name, '', expires, domain);
        });
    }

    function buildGoogTransHash(langCode) {
        const targetLang = normalizeLangCode(langCode || LABUNA_DEFAULT_LANG);
        return '#googtrans(id|' + targetLang + ')';
    }

    function setLabunaLanguage(langCode) {
        if (!langCode) return;
        const targetLang = normalizeLangCode(langCode);

        setCookie('labuna_lang', targetLang, 365);
        setCookie('googtrans', '/id/' + targetLang, 365);
        clearCookie('googtransopt');

        const url = new URL(window.location.href);
        url.searchParams.set('lang', targetLang);
        url.hash = buildGoogTransHash(targetLang);
        window.location.href = url.toString();
    }

    function syncLanguageSelectors(langCode) {
        const desktop = document.getElementById('langSwitchDesktop');
        const mobile = document.getElementById('langSwitchMobile');
        if (desktop) desktop.value = langCode;
        if (mobile) mobile.value = langCode;
    }

    function syncGoogTransHash(langCode) {
        const desiredHash = buildGoogTransHash(langCode);
        if (window.location.hash === desiredHash) return;

        const url = new URL(window.location.href);
        url.hash = desiredHash;
        history.replaceState(null, '', url.toString());
    }

    function applyGoogleTranslateCookie() {
        const targetLang = normalizeLangCode(LABUNA_ACTIVE_LANG || LABUNA_DEFAULT_LANG);
        setCookie('googtrans', '/id/' + targetLang, 365);
        clearCookie('googtransopt');
        syncGoogTransHash(targetLang);
    }

    function googleTranslateElementInit() {
        new google.translate.TranslateElement(
            {
                pageLanguage: 'id',
                autoDisplay: false,
                includedLanguages: <?= json_encode(implode(',', array_keys($supported_languages)), JSON_UNESCAPED_SLASHES) ?>,
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            },
            'google_translate_element'
        );

        forceGoogleLanguage(LABUNA_ACTIVE_LANG);
        stabilizeGoogleLanguage(LABUNA_ACTIVE_LANG);

        setTimeout(suppressGoogleTranslateBanner, 0);
        setTimeout(suppressGoogleTranslateBanner, 300);
        setTimeout(suppressGoogleTranslateBanner, 1000);
    }

    function forceGoogleLanguage(langCode) {
        if (!langCode) return;
        const targetLang = normalizeLangCode(langCode);

        function applyLanguage() {
            const combo = document.querySelector('.goog-te-combo');
            if (!combo) return false;

            if (combo.value !== targetLang) {
                combo.value = targetLang;
                combo.dispatchEvent(new Event('input', { bubbles: true }));
                combo.dispatchEvent(new Event('change', { bubbles: true }));
            }
            return true;
        }

        if (applyLanguage()) return;

        let attempts = 0;
        const timer = setInterval(function() {
            attempts += 1;
            if (applyLanguage() || attempts >= 20) {
                clearInterval(timer);
            }
        }, 150);
    }

    function stabilizeGoogleLanguage(langCode) {
        if (!langCode) return;
        const targetLang = normalizeLangCode(langCode);
        let attempts = 0;

        const timer = setInterval(function() {
            attempts += 1;
            const combo = document.querySelector('.goog-te-combo');
            if (combo && combo.value !== targetLang) {
                combo.value = targetLang;
                combo.dispatchEvent(new Event('input', { bubbles: true }));
                combo.dispatchEvent(new Event('change', { bubbles: true }));
            }

            if (attempts >= 40) {
                clearInterval(timer);
            }
        }, 250);
    }

    function suppressGoogleTranslateBanner() {
        const bannerFrame = document.querySelector('iframe.goog-te-banner-frame');
        if (bannerFrame) {
            bannerFrame.style.setProperty('display', 'none', 'important');
            bannerFrame.style.setProperty('visibility', 'hidden', 'important');
            bannerFrame.style.setProperty('height', '0', 'important');
        }

        const skipNodes = document.querySelectorAll('.skiptranslate');
        skipNodes.forEach(function(node) {
            if (node.id !== 'google_translate_element' && node.querySelector('iframe.goog-te-banner-frame')) {
                node.style.setProperty('display', 'none', 'important');
                node.style.setProperty('height', '0', 'important');
            }
        });

        if (document.body && document.body.style.top !== '0px') {
            document.body.style.setProperty('top', '0px', 'important');
        }
        if (document.documentElement && document.documentElement.style.top !== '0px') {
            document.documentElement.style.setProperty('top', '0px', 'important');
        }
    }

    syncLanguageSelectors(LABUNA_ACTIVE_LANG);
    applyGoogleTranslateCookie();
    suppressGoogleTranslateBanner();

    const translateBannerObserver = new MutationObserver(function() {
        suppressGoogleTranslateBanner();
    });

    translateBannerObserver.observe(document.documentElement, {
        childList: true,
        subtree: true,
    });

    const siteNav = document.getElementById('siteNav');

    const navOffsetEl = document.getElementById('siteNavOffset');

    function updateNavOffset() {
        if (!siteNav || !navOffsetEl) return;
        const navPosition = window.getComputedStyle(siteNav).position;
        if (navPosition !== 'fixed') {
            navOffsetEl.style.height = '0px';
            return;
        }

        const navHeight = Math.max(0, Math.ceil(siteNav.getBoundingClientRect().height || siteNav.offsetHeight || 0));
        navOffsetEl.style.height = navHeight + 'px';
    }

    const navToggle = document.getElementById('nav-toggle');
    if (navToggle) {
        navToggle.addEventListener('click', function() {

            var menu = document.getElementById('nav-mobile');

            if (!menu) return;

            menu.classList.toggle('hidden');

            menu.classList.toggle('flex');

            requestAnimationFrame(updateNavOffset);

        });
    }

    const progressBar = document.getElementById('navScrollProgress');

    const desktopMenu = document.getElementById('nav-menu');

    const desktopLinks = desktopMenu ? desktopMenu.querySelectorAll('.nav-link') : [];

    const activeIndicator = document.getElementById('navActiveIndicator');

    let lastScrollY = window.scrollY;

    let scrollTicking = false;



    function updateScrollProgress() {

        if (!progressBar) return;

        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;

        const progress = maxScroll > 0 ? Math.min(100, (window.scrollY / maxScroll) * 100) : 0;

        progressBar.style.width = progress + '%';

    }



    function handleNavVisibility() {

        const currentY = window.scrollY;

        siteNav.classList.remove('site-nav-hidden');



        lastScrollY = currentY;

        updateScrollProgress();

    }



    function placeNavIndicator(targetLink) {

        if (!desktopMenu || !activeIndicator || !targetLink) return;

        const menuBox = desktopMenu.getBoundingClientRect();

        const linkBox = targetLink.getBoundingClientRect();

        activeIndicator.style.left = (linkBox.left - menuBox.left) + 'px';

        activeIndicator.style.width = linkBox.width + 'px';

        activeIndicator.style.opacity = '1';

    }



    function resetNavIndicator() {

        if (!desktopMenu) return;

        const activeLink = desktopMenu.querySelector('.nav-link.active');

        if (activeLink) {

            placeNavIndicator(activeLink);

        }

    }



    window.addEventListener('scroll', function() {

        if (scrollTicking) return;

        scrollTicking = true;

        requestAnimationFrame(function() {

            handleNavVisibility();

            scrollTicking = false;

        });

    }, { passive: true });



    window.addEventListener('resize', function() {

        resetNavIndicator();

        updateScrollProgress();

        updateNavOffset();

    });



    if (desktopMenu && activeIndicator) {

        desktopLinks.forEach(function(link) {

            link.addEventListener('mouseenter', function() {

                placeNavIndicator(link);

            });

            link.addEventListener('focus', function() {

                placeNavIndicator(link);

            });

            link.addEventListener('touchstart', function() {

                placeNavIndicator(link);

            }, { passive: true });

        });



        desktopMenu.addEventListener('mouseleave', function() {

            resetNavIndicator();

        });

    }



    resetNavIndicator();

    updateScrollProgress();

    updateNavOffset();



    document.querySelectorAll('.nav-link').forEach(function(link) {

        link.addEventListener('click', function(e) {

            var self = this;

            var href = self.getAttribute('href');

            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0 || !href) {
                return;
            }

            e.preventDefault();

            self.classList.add('nav-clicked');

            setTimeout(function() {

                self.classList.remove('nav-clicked');

                window.location.href = href;

            }, 280);

        });

    });

    window.googleTranslateElementInit = googleTranslateElementInit;

</script>

<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>








