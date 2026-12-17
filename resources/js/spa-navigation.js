export function initSpaNavigation() {
    const mainContainer = document.getElementById('app-main');

    // Pengecualian ketat: Jika bukan layout publik (tidak ada #app-main) atau berada di /admin, hentikan.
    if (!mainContainer || window.location.pathname.startsWith('/admin')) {
        return;
    }

    // Pastikan halaman selalu dimulai dari posisi paling atas saat dibuka atau di-refresh tanpa anchor khusus
    if ('scrollRestoration' in window.history) {
        window.history.scrollRestoration = 'manual';
    }

    if (!window.location.hash) {
        window.scrollTo(0, 0);
    }

    // Siapkan top progress bar tipis (3px Navy)
    let progressBar = document.getElementById('spa-progress-bar');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.id = 'spa-progress-bar';
        progressBar.setAttribute('aria-hidden', 'true');
        document.body.prepend(progressBar);
    }

    let progressTimer = null;
    let hideTimer = null;
    let isNavigating = false;

    const startProgress = () => {
        clearTimeout(hideTimer);
        clearInterval(progressTimer);
        progressBar.style.transition = 'none';
        progressBar.style.width = '12%';
        progressBar.style.opacity = '1';

        requestAnimationFrame(() => {
            progressBar.style.transition = 'width 240ms ease, opacity 180ms ease';
            progressBar.style.width = '68%';
        });

        let currentWidth = 68;
        progressTimer = setInterval(() => {
            if (currentWidth < 90) {
                currentWidth += 4;
                progressBar.style.width = `${currentWidth}%`;
            }
        }, 180);
    };

    const finishProgress = () => {
        clearInterval(progressTimer);
        progressBar.style.width = '100%';
        hideTimer = setTimeout(() => {
            progressBar.style.opacity = '0';
            setTimeout(() => {
                progressBar.style.width = '0%';
            }, 180);
        }, 120);
    };

    const updateActiveNavLinks = (targetUrl) => {
        const parsed = new URL(targetUrl, window.location.origin);
        const targetPath = parsed.pathname;

        document.querySelectorAll('header nav a[data-spa-link]').forEach((link) => {
            const linkPath = new URL(link.href, window.location.origin).pathname;
            const isArchiveMatch =
                (linkPath === '/berita' || linkPath === '/news') &&
                (targetPath === '/berita' || targetPath === '/news');

            if (linkPath === targetPath || isArchiveMatch) {
                link.classList.remove('text-slate-600', 'border-transparent');
                link.classList.add('text-navy-900', 'border-navy-900');
            } else {
                link.classList.remove('text-navy-900', 'border-navy-900');
                link.classList.add('text-slate-600', 'border-transparent');
            }
        });

        const catTrigger = document.querySelector('[data-nav-category-trigger]');
        if (catTrigger) {
            if (targetPath.startsWith('/kategori/') || targetPath.startsWith('/news/')) {
                catTrigger.classList.remove('text-slate-600', 'border-transparent');
                catTrigger.classList.add('text-navy-900', 'border-navy-900');
            } else {
                catTrigger.classList.remove('text-navy-900', 'border-navy-900');
                catTrigger.classList.add('text-slate-600', 'border-transparent');
            }
        }

        document.querySelectorAll('#mobile-nav-drawer a[data-spa-link]').forEach((link) => {
            const linkPath = new URL(link.href, window.location.origin).pathname;
            if (linkPath === targetPath) {
                link.classList.remove('text-slate-700');
                link.classList.add('text-navy-900', 'font-semibold');
            } else {
                link.classList.remove('text-navy-900', 'font-semibold');
                link.classList.add('text-slate-700');
            }
        });

        // Sinkronkan input pencarian di navbar
        const queryValue = parsed.searchParams.get('q') ?? '';
        document.querySelectorAll('header form[data-spa-search-form] input[name="q"], header form[action*="/news"] input[name="q"], header form[action*="/berita"] input[name="q"]').forEach((input) => {
            input.value = queryValue;
        });
    };

    const closeMobileMenu = () => {
        const bodyData = document.body._x_dataStack?.[0];
        if (bodyData && typeof bodyData.mobileMenu === 'boolean') {
            bodyData.mobileMenu = false;
        }
    };

    const navigateTo = async (url, pushHistory = true) => {
        if (isNavigating) return;
        isNavigating = true;

        if (window.speechSynthesis) {
            window.speechSynthesis.cancel();
        }

        startProgress();
        mainContainer.style.transition = 'opacity 140ms ease';
        mainContainer.style.opacity = '0';

        try {
            const [response] = await Promise.all([
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                }),
                new Promise((resolve) => setTimeout(resolve, 140)),
            ]);

            if (!response.ok) {
                window.location.href = url;
                return;
            }

            const htmlText = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlText, 'text/html');
            const newMain = doc.getElementById('app-main');

            if (!newMain) {
                window.location.href = url;
                return;
            }

            // Perbarui judul halaman dan meta description
            document.title = doc.title;
            const newMetaDesc = doc.querySelector('meta[name="description"]');
            const currentMetaDesc = document.querySelector('meta[name="description"]');
            if (newMetaDesc && currentMetaDesc) {
                currentMetaDesc.setAttribute('content', newMetaDesc.getAttribute('content'));
            }

            // Ganti konten utama
            mainContainer.innerHTML = newMain.innerHTML;

            if (pushHistory) {
                window.history.pushState({ spa: true }, '', url);
            }

            closeMobileMenu();
            updateActiveNavLinks(url);
            window.scrollTo({ top: 0, behavior: 'auto' });

            // Animasi masuk (fade in)
            requestAnimationFrame(() => {
                mainContainer.style.opacity = '1';
                finishProgress();
            });
        } catch (error) {
            finishProgress();
            window.location.href = url;
        } finally {
            isNavigating = false;
        }
    };

    // Delegasi klik seluruh link publik internal
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link) return;

        // Abaikan jika bukan link internal, memakai modifier key, atau target _blank
        if (
            link.origin !== window.location.origin ||
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const url = new URL(link.href);

        // Biarkan anchor dalam halaman yang sama (#app-main, dll.) bekerja normal tanpa fetch ulang
        if (
            url.pathname === window.location.pathname &&
            url.search === window.location.search &&
            url.hash
        ) {
            return;
        }

        // Pengecualian ketat area administrasi (/admin)
        if (url.pathname.startsWith('/admin')) {
            return;
        }

        // Jalankan navigasi tanpa reload jika link bertanda data-spa-link atau berada di dalam #app-main (misal pagination)
        if (link.hasAttribute('data-spa-link') || mainContainer.contains(link)) {
            event.preventDefault();
            if (url.href !== window.location.href) {
                navigateTo(url.href, true);
            }
        }
    });

    // Integrasi form pencarian di navbar publik ke transisi SPA-Lite
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('header form[data-spa-search-form], header form[action*="/news"], header form[action*="/berita"]');
        if (!form) return;

        const targetUrl = new URL(form.action, window.location.origin);
        if (targetUrl.origin !== window.location.origin || targetUrl.pathname.startsWith('/admin')) {
            return;
        }

        event.preventDefault();
        const formData = new FormData(form);
        targetUrl.search = new URLSearchParams(formData).toString();

        if (targetUrl.href !== window.location.href) {
            navigateTo(targetUrl.href, true);
        }
    });

    // Dukungan tombol Back & Forward browser
    window.addEventListener('popstate', () => {
        if (!window.location.pathname.startsWith('/admin')) {
            navigateTo(window.location.href, false);
        }
    });
}
