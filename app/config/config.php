<?php
/**
 * Konfigurasi Aplikasi SMK Nurul Jadid
 */

// Define base path
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/smknuruljadidjbr/');
define('BASE_PATH', dirname(dirname(__DIR__))); // Root project path

// Timezone
date_default_timezone_set('Asia/Jakarta');

// App name
define('APP_NAME', 'SMK NURUL JADID');
define('APP_DESC', 'Sekolah Menengah Kejuruan Nurul Jadid - Berakhlak Mulia, Berprestasi');

// Admin Panel URL
define('ADMIN_PANEL_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/smknuruljadidjbr_admin/public/');

// Menu items
$menuItems = [
    'home' => [
        'label' => 'Beranda',
        'url' => '?page=home'
    ],
    'spmb' => [
        'label' => 'SPMB',
        'url' => '?page=spmb'
    ],
    'profil' => [
        'label' => 'Profil',
        'url' => '?page=profil'
    ],
    'fasilitas' => [
        'label' => 'Fasilitas',
        'url' => '?page=fasilitas'
    ],
    'guru' => [
        'label' => 'Guru dan Pegawai',
        'url' => '?page=gurudanpegawai'
    ],
    'alumni' => [
        'label' => 'Alumni',
        'url' => '?page=alumni'
    ],
    'pengumuman' => [
        'label' => 'Pengumuman',
        'url' => '?page=pengumuman'
    ],
    'contact' => [
        'label' => 'Info Kontak',
        'url' => '?page=contact'
    ]
];

// School Information
$schoolInfo = [
    'name' => 'SMK NURUL JADID',
    'motto' => 'Berakhlak Mulia, Berprestasi',
    'address' => 'Jl. KH Salim No. 99 Desa Sumberwringin',
    'city' => 'Sukowono',
    'district' => 'Jember',
    'phone' => '0819 9400 5833',
    'email' => 'smk.nuruljadid.jember@gmail.com',
    'logo' => 'img/icon/LOGO MI NJ.png'
];

// Get current page
$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';

// Validate page to prevent directory traversal
$allowedPages = ['home', 'spmb', 'profil', 'fasilitas', 'guru', 'gurudanpegawai', 'alumni', 'pengumuman', 'contact', 'spmb_process', 'spmb_konfirmasi', 'spmb_cetak', '404'];
if (!in_array($currentPage, $allowedPages)) {
    $currentPage = '404';
}
