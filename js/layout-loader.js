/**
 * Layout Loader Helper
 * Mempermudah loading halaman dengan layout yang sudah disiapkan
 */

class LayoutHelper {
    /**
     * Load halaman dengan layout
     * @param {string} pagePath - Path ke file halaman
     * @param {string} pageTitle - Judul halaman
     */
    static async loadPage(pagePath, pageTitle = 'SMK NURUL JADID') {
        try {
            // Update title
            document.getElementById('pageTitle').textContent = pageTitle;

            // Fetch halaman
            const response = await fetch(pagePath);
            if (!response.ok) throw new Error('Halaman tidak ditemukan');

            const content = await response.text();

            // Insert ke mainContent
            document.getElementById('mainContent').innerHTML = content;

            // Scroll ke atas
            window.scrollTo(0, 0);

            // Re-initialize animations jika ada
            if (typeof WOW !== 'undefined') {
                new WOW().init();
            }

            // Handle spinner
            if (document.getElementById('spinner')) {
                document.getElementById('spinner').classList.remove('show');
            }
        } catch (error) {
            console.error('Error loading page:', error);
            document.getElementById('mainContent').innerHTML = '<div class="alert alert-danger m-5">Halaman tidak ditemukan!</div>';
        }
    }

    /**
     * Setup navigation links
     */
    static setupNavigation() {
        // Tangkap semua link dengan href yang tidak dimulai dengan http
        document.querySelectorAll('a[href]:not([href^="http"]):not([href^="#"]):not([href^="mailto"]):not([href^="tel"])').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const href = link.getAttribute('href');
                const pageTitle = link.textContent.trim();

                // Update active nav
                document.querySelectorAll('.nav-link').forEach(nl => nl.classList.remove('active'));
                link.classList.add('active');

                // Load page
                this.loadPage(href, `${pageTitle} - SMK Nurul Jadid`);
            });
        });
    }

    /**
     * Initialize
     */
    static init() {
        // Remove spinner setelah halaman dimuat
        const spinner = document.getElementById('spinner');
        if (spinner) {
            setTimeout(() => {
                spinner.style.display = 'none';
            }, 1000);
        }

        // Setup navigation
        this.setupNavigation();
    }
}

// Initialize ketika DOM siap
document.addEventListener('DOMContentLoaded', () => {
    LayoutHelper.init();
});
