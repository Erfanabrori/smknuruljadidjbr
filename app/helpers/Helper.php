<?php
/**
 * Helper Functions
 */

/**
 * Get URL
 */
function url($path = '') {
    return BASE_URL . $path;
}

/**
 * Get asset URL
 */
function asset($path) {
    return BASE_URL . $path;
}

/**
 * Check if page is active
 */
function isActive($page) {
    $currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
    return $currentPage === $page ? 'active' : '';
}

/**
 * Get page title
 */
function getPageTitle($page) {
    $titles = [
        'home' => 'Beranda',
        'spmb' => 'SPMB',
        'profil' => 'Profil',
        'fasilitas' => 'Fasilitas',
            'guru' => 'Guru dan Pegawai',
            'gurudanpegawai' => 'Guru dan Pegawai',
        'alumni' => 'Alumni',
        'pengumuman' => 'Pengumuman',
        'contact' => 'Info Kontak',
        '404' => 'Halaman Tidak Ditemukan'
    ];
    return isset($titles[$page]) ? $titles[$page] : 'SMK Nurul Jadid';
}

/**
 * Admin auth helpers - Admin panel telah dipisah ke folder smknuruljadidjbr_admin
 * Untuk akses admin, gunakan: ADMIN_PANEL_URL dari config.php
 */
function admin_is_logged() {
    // Deprecated: Admin panel sudah dipisah
    return false;
}

function admin_require_login() {
    // Deprecated: Admin panel sudah dipisah
    // Redirect ke admin panel
    header('Location: ' . ADMIN_PANEL_URL . '?page=admin_login');
    exit;
}

function admin_login($username, $password) {
    // Deprecated: Admin panel sudah dipisah
    return false;
}

function admin_logout() {
    // Deprecated: Admin panel sudah dipisah
}

/**
 * Render header
 */
function renderHeader() {
    global $menuItems, $schoolInfo;
    include BASE_PATH . '/app/views/layouts/header.php';
}

/**
 * Render footer
 */
function renderFooter() {
    global $schoolInfo;
    include BASE_PATH . '/app/views/layouts/footer.php';
}

/**
 * Render page content
 */
function renderPage($page) {
    $pagePath = BASE_PATH . '/app/pages/' . $page . '.php';
    
    if (file_exists($pagePath)) {
        include $pagePath;
    } else {
        include BASE_PATH . '/app/pages/404.php';
    }
}
