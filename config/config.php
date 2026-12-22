<?php
/**
 * Site Configuration
 * ITI Nawada Admin Panel
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}

// Enable output buffering to prevent "headers already sent" errors
ob_start();

// Site Information
define('SITE_NAME', 'Govt. ITI Nawada');
define('SITE_URL', 'http://localhost/ITI%20GOVT%20NWD');

// Path Configuration
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('UPLOAD_PATH', BASE_PATH . 'uploads' . DIRECTORY_SEPARATOR);
define('GALLERY_UPLOAD_PATH', UPLOAD_PATH . 'gallery' . DIRECTORY_SEPARATOR);
define('NOTICE_UPLOAD_PATH', UPLOAD_PATH . 'notices' . DIRECTORY_SEPARATOR);

// Upload Configuration
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_PDF_TYPES', ['application/pdf']);
define('ALLOWED_ATTACHMENT_TYPES', array_merge(ALLOWED_IMAGE_TYPES, ALLOWED_PDF_TYPES));

// Admin Configuration
define('ADMIN_SESSION_TIMEOUT', 3600); // 1 hour

// Include helper functions
require_once BASE_PATH . 'includes/functions.php';
