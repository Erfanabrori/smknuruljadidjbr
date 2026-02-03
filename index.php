<?php
/**
 * Main Entry Point - SMK Nurul Jadid
 * 
 * Router untuk semua halaman
 */

// Load configuration
require_once 'app/config/config.php';

// Load helpers
require_once 'app/helpers/Helper.php';

// Start session (needed for admin login)
if (session_status() === PHP_SESSION_NONE) session_start();

// Start output buffering untuk layout
ob_start();

// Include main layout yang akan merender semua halaman
include 'app/views/layouts/layout.php';

// Send output
ob_end_flush();
