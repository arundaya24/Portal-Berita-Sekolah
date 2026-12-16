export function initSpaNavigation() {
    const mainContainer = document.getElementById('app-main');

    // Pengecualian ketat: Jika bukan layout publik (tidak ada #app-main) atau berada di /admin, hentikan.
    if (!mainContainer || window.location.pathname.startsWith('/admin')) {
        return;
    }

    let isNavigating = false;

    const updateActiveNavLinks = (targetUrl) => {
        const targetPath = new URL(targetUrl, window.location.origin).pathname;
        document.querySelectorAll('header nav a[data-spa-link]').forEach((link) => {
            const linkPath = new URL(link.href, window.location.origin).pathname;
            if (linkPath === targetPath) {
                link.classList.remove('text-slate-600');
                link.classList.add('text-navy-900', 'border-b-2', 'border-navy-800');
            } else {
                link.classList.remove('text-navy-900', 'border-b-2', 'border-navy-800');
                link.classList.add('text-slate-600');
            }
        });
    };

    const navigateTo = async (url, pushHistory = true) => {
        if (isNavigating) return;
        isNavigating = true;

        // Animasi keluar (fade out + geser halus ke atas)
        mainContainer.style.transition = 'opacity 180ms ease, transform 180ms ease';
        mainContainer.style.opacity = '0';
        mainContainer.style.transform = 'translateY(6px)';

        try {
            const [response] = await Promise.all([
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                }),
                new Promise((resolve) => setTimeout(resolve, 180)),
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

            updateActiveNavLinks(url);
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Animasi masuk (fade in)
            requestAnimationFrame(() => {
                mainContainer.style.opacity = '1';
                mainContainer.style.transform = 'translateY(0)';
            });
        } catch (error) {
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

    // Dukungan tombol Back & Forward browser
    window.addEventListener('popstate', () => {
        if (!window.location.pathname.startsWith('/admin')) {
            navigateTo(window.location.href, false);
        }
    });
}
