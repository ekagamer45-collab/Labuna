// Sidebar Logic - High Fidelity Snapping
(function() {
    let indicator, menuItems, menuContainer;
    const pageCache = new Map();
    let isNavigating = false;
    const mobileBreakpoint = 992;

    function isMobileSidebarMode() {
        return window.matchMedia && window.matchMedia(`(max-width: ${mobileBreakpoint}px)`).matches;
    }

    function ensureMobileSidebarUI() {
        const mainContent = document.querySelector('.main-content');
        const sidebar = document.querySelector('.sidebar');
        if (!mainContent || !sidebar) return;

        let backdrop = document.querySelector('.sidebar-backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.className = 'sidebar-backdrop';
            backdrop.addEventListener('click', () => closeMobileSidebar());
            document.body.appendChild(backdrop);
        }

        let toggle = mainContent.querySelector('.sidebar-toggle');
        if (!toggle) {
            toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'sidebar-toggle';
            toggle.setAttribute('aria-label', 'Buka menu samping');
            toggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
            mainContent.prepend(toggle);
        }
    }

    function openMobileSidebar() {
        if (!isMobileSidebarMode()) return;
        document.body.classList.add('sidebar-open');
    }

    function closeMobileSidebar() {
        document.body.classList.remove('sidebar-open');
    }

    function toggleMobileSidebar() {
        if (!isMobileSidebarMode()) return;
        document.body.classList.toggle('sidebar-open');
    }

    function warmPersebaranResources() {
        const warmup = () => {
            const alreadyWarmed = document.querySelector('link[data-persebaran-warm="1"]');
            if (alreadyWarmed) return;

            const preconnect = document.createElement('link');
            preconnect.rel = 'preconnect';
            preconnect.href = 'https://js.arcgis.com';
            preconnect.setAttribute('data-persebaran-warm', '1');
            document.head.appendChild(preconnect);

            const dnsPrefetch = document.createElement('link');
            dnsPrefetch.rel = 'dns-prefetch';
            dnsPrefetch.href = 'https://js.arcgis.com';
            dnsPrefetch.setAttribute('data-persebaran-warm', '1');
            document.head.appendChild(dnsPrefetch);

            const prefetchPage = document.createElement('link');
            prefetchPage.rel = 'prefetch';
            prefetchPage.href = 'persebaran.php';
            prefetchPage.as = 'document';
            prefetchPage.setAttribute('data-persebaran-warm', '1');
            document.head.appendChild(prefetchPage);

            // Warm regular HTTP cache for faster non-SPA navigation.
            fetch('persebaran.php', { credentials: 'same-origin', cache: 'force-cache' }).catch(() => {});
            fetch('https://js.arcgis.com/4.29/', { cache: 'force-cache', mode: 'no-cors' }).catch(() => {});
            fetch('https://js.arcgis.com/4.29/esri/themes/light/main.css', { cache: 'force-cache', mode: 'no-cors' }).catch(() => {});

            if (!document.querySelector('link[href^="https://js.arcgis.com/4.29/esri/themes/light/main.css"]')) {
                const arcCss = document.createElement('link');
                arcCss.rel = 'stylesheet';
                arcCss.href = 'https://js.arcgis.com/4.29/esri/themes/light/main.css';
                arcCss.setAttribute('data-persebaran-warm', '1');
                document.head.appendChild(arcCss);
            }

            if (!document.querySelector('script[src^="https://js.arcgis.com/4.29/"]')) {
                const arcJs = document.createElement('script');
                arcJs.src = 'https://js.arcgis.com/4.29/';
                arcJs.async = true;
                arcJs.setAttribute('data-persebaran-warm', '1');
                document.head.appendChild(arcJs);
            }
        };

        if (typeof window.requestIdleCallback === 'function') {
            window.requestIdleCallback(warmup, { timeout: 1200 });
        } else {
            setTimeout(warmup, 400);
        }
    }

    function ensureExternalScripts(doc) {
        const scripts = Array.from(doc.querySelectorAll('script[src]'));
        const pendingLoads = [];

        scripts.forEach((script) => {
            const src = script.getAttribute('src');
            if (!src) return;
            const absoluteSrc = new URL(src, window.location.href).toString();

            if (!document.querySelector(`script[src="${absoluteSrc}"]`)) {
                const newScript = document.createElement('script');
                newScript.src = absoluteSrc;
                newScript.async = false;

                const loaded = new Promise((resolve) => {
                    newScript.addEventListener('load', () => resolve(), { once: true });
                    newScript.addEventListener('error', () => resolve(), { once: true });
                });

                document.head.appendChild(newScript);
                pendingLoads.push(loaded);
            }
        });

        return Promise.all(pendingLoads);
    }

    function runInlinePageScripts(doc, mainContent) {
        const scripts = [];

        // Inline scripts inside the swapped content.
        scripts.push(...Array.from(mainContent.querySelectorAll('script:not([src])')));

        // Inline scripts placed directly under <body> in page files.
        scripts.push(...Array.from(doc.querySelectorAll('body > script:not([src])')));

        scripts.forEach((oldScript) => {
            const code = (oldScript.textContent || '').trim();
            if (!code) return;

            const execScript = document.createElement('script');
            execScript.textContent = code;
            document.body.appendChild(execScript);
            execScript.remove();
        });
    }

    function initElements() {
        indicator = document.querySelector('.sidebar-indicator');
        menuItems = document.querySelectorAll('.menu-item');
        menuContainer = document.querySelector('.sidebar-menu');
    }

    function moveIndicator(item) {
        if (!item || !indicator || !menuContainer) return;
        const menuRect = menuContainer.getBoundingClientRect();
        const itemRect = item.getBoundingClientRect();
        const targetY = (itemRect.top - menuRect.top) + (itemRect.height / 2) - (indicator.offsetHeight / 2);
        indicator.style.transform = `translateY(${targetY}px)`;
        indicator.style.opacity = '1';
        indicator.style.visibility = 'visible';
    }

    window.loadPage = async function(url, target, options = {}) {
        if (isNavigating) return;
        const shouldPushState = options.pushState !== false;
        const mainContent = document.querySelector('.main-content');
        if (!mainContent) return;

        try {
            isNavigating = true;

            if (typeof window.__beforePageLeave === 'function') {
                try {
                    window.__beforePageLeave();
                } catch (e) {
                    console.warn('Page cleanup failed:', e);
                }
            }
            window.__beforePageLeave = null;

            const cacheKey = String(url || '').trim();
            let html = pageCache.get(cacheKey);

            // Prefer fresh HTML for admin pages so SPA state never requires manual refresh.
            const response = await fetch(url, { cache: 'no-store', credentials: 'same-origin' });
            html = await response.text();
            pageCache.set(cacheKey, html);

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newContent = doc.querySelector('.main-content');
            const newTitle = doc.title || document.title;

            if (newContent) {
                // Replace inline page-level styles so pages with <style> in <head>
                // (e.g. settings/dashboard) apply correctly in SPA mode.
                document.querySelectorAll('style[data-spa-page-style="1"]').forEach((styleEl) => styleEl.remove());
                doc.querySelectorAll('head style').forEach((sourceStyle) => {
                    const styleEl = document.createElement('style');
                    styleEl.setAttribute('data-spa-page-style', '1');
                    styleEl.textContent = sourceStyle.textContent;
                    document.head.appendChild(styleEl);
                });

                // Ensure styles from target page exist without forcing stylesheet reload.
                doc.querySelectorAll('link[rel="stylesheet"]').forEach(link => {
                    const href = link.getAttribute('href');
                    if (!href) return;

                    const absoluteHref = new URL(href, window.location.href).toString();
                    if (!document.querySelector(`link[href="${absoluteHref}"]`)) {
                        const newLink = document.createElement('link');
                        newLink.rel = 'stylesheet';
                        newLink.href = absoluteHref;
                        document.head.appendChild(newLink);
                    }
                });

                // CRITICAL: sync page-level class (e.g. dashboard-page, produk-page)
                // so CSS rules like overflow:hidden don't leak across page navigations.
                mainContent.className = newContent.className;

                // Inject content immediately - NO delay, NO opacity tricks
                mainContent.innerHTML = newContent.innerHTML;
                document.title = newTitle;
                mainContent.scrollTop = 0;
                // Also reset any inner scroll areas that the new page may have.
                mainContent.querySelectorAll('.page-scroll-area, .persebaran-scroll-body').forEach((el) => {
                    el.scrollTop = 0;
                });
                ensureMobileSidebarUI();

                // Load external scripts in parallel without blocking UI swap.
                ensureExternalScripts(doc);

                // Re-run inline scripts both inside .main-content and body-level scripts.
                runInlinePageScripts(doc, mainContent);

                // Update sidebar active state
                document.querySelectorAll('.menu-item').forEach(li => li.classList.remove('active'));
                let searchTarget = target;
                const path = url.toLowerCase();
                if (path.includes('produk')) searchTarget = 'produk';
                else if (path.includes('user')) searchTarget = 'user';
                else if (path.includes('persebaran')) searchTarget = 'persebaran';
                else if (path.includes('settings')) searchTarget = 'settings';
                else if (path.includes('dashboard') || path === 'index.php') searchTarget = 'dashboard';
                    else if (path.includes('galeri')) searchTarget = 'galeri';

                const activeLi = document.querySelector(`.menu-item[data-target="${searchTarget}"]`);
                if (activeLi) {
                    activeLi.classList.add('active');
                    moveIndicator(activeLi);
                }

                closeMobileSidebar();

                if (shouldPushState) {
                    window.history.pushState({ target, url }, newTitle, url);
                }
            }
        } catch (err) {
            console.error("SPA Load Failed:", err);
            window.location.href = url;
        } finally {
            isNavigating = false;
        }
    };

    function handleInitialPosition() {
        initElements();
        ensureMobileSidebarUI();

        if (isMobileSidebarMode()) {
            closeMobileSidebar();
        } else {
            closeMobileSidebar();
        }

        const activeItem = document.querySelector('.menu-item.active');
        if (activeItem) {
            moveIndicator(activeItem);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        handleInitialPosition();
        warmPersebaranResources();

        document.addEventListener('click', (e) => {
            const toggle = e.target.closest('.sidebar-toggle');
            if (toggle) {
                e.preventDefault();
                e.stopPropagation();
                toggleMobileSidebar();
                return;
            }

            const backdrop = e.target.closest('.sidebar-backdrop');
            if (backdrop) {
                closeMobileSidebar();
                return;
            }

            const link = e.target.closest('a');
            if (link) {
                const href = link.getAttribute('href');
                if (href && href !== '#' && !href.startsWith('http') && !href.startsWith('mailto') && !href.startsWith('tel') && !link.classList.contains('no-spa')) {
                    if (href.includes('action=delete') || href.includes('logout.php')) return;

                    const menuItem = link.closest('.menu-item');
                    if (menuItem) {
                        document.querySelectorAll('.menu-item').forEach((li) => li.classList.remove('active'));
                        menuItem.classList.add('active');
                        moveIndicator(menuItem);
                    }

                    e.preventDefault();
                    const target = menuItem ? menuItem.getAttribute('data-target') : null;
                    window.loadPage(href, target);
                }
            }
        });
    });

    window.addEventListener('popstate', (e) => {
        if (e.state) window.loadPage(e.state.url, e.state.target, { pushState: false });
        else window.location.reload();
    });

    window.filterTable = function(inputId, tableClass) {
        const input = document.getElementById(inputId);
        const filter = input.value.toLowerCase();
        const table = document.querySelector('.' + tableClass) || document.getElementById(tableClass);
        if (!table) return;
        const trs = table.getElementsByTagName('tr');
        for (let i = 1; i < trs.length; i++) {
            let rowText = trs[i].textContent.toLowerCase();
            trs[i].style.display = rowText.includes(filter) ? '' : 'none';
        }
    };

    window.addEventListener('resize', handleInitialPosition);

    window.__closeMobileSidebar = closeMobileSidebar;
    window.__openMobileSidebar = openMobileSidebar;
})();