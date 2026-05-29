<?php
/**
 * KONFIGURASI APLIKASI (Fixed Version)
 */

// ===== ENVIRONMENT =====
if (!defined('ENV')) define('ENV', 'development');
if (!defined('DEBUG_MODE')) define('DEBUG_MODE', (ENV === 'development'));

// ===== DATABASE =====
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'sekolah_profil');

// ===== PATHS =====
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/profil-sekolah');
if (!defined('UPLOAD_DIR')) define('UPLOAD_DIR', __DIR__ . '/../uploads/');
if (!defined('UPLOAD_MAX_SIZE')) define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024);
if (!defined('ALLOWED_IMAGE_TYPES')) define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// ===== SECURITY =====
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 3600);
if (!defined('PASSWORD_MIN_LENGTH')) define('PASSWORD_MIN_LENGTH', 8);
if (!defined('LOGIN_ATTEMPT_LIMIT')) define('LOGIN_ATTEMPT_LIMIT', 5);
if (!defined('LOGIN_ATTEMPT_WINDOW')) define('LOGIN_ATTEMPT_WINDOW', 15 * 60);
if (!defined('CSRF_TOKEN_LENGTH')) define('CSRF_TOKEN_LENGTH', 32);

// ===== PAGINATION =====
if (!defined('ITEMS_PER_PAGE')) define('ITEMS_PER_PAGE', 6);
if (!defined('BERITA_PER_PAGE')) define('BERITA_PER_PAGE', 6);

// ===== EMAIL =====
if (!defined('SMTP_HOST')) define('SMTP_HOST', 'smtp.gmail.com');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_USER')) define('SMTP_USER', 'your-email@gmail.com');
if (!defined('SMTP_PASS')) define('SMTP_PASS', 'your-app-password');
if (!defined('SENDER_EMAIL')) define('SENDER_EMAIL', 'noreply@sekolah.sch.id');
if (!defined('SENDER_NAME')) define('SENDER_NAME', 'MI Miftahul Athfal 01');

// ===== ERROR HANDLING =====
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}

// ===== TIMEZONE =====
date_default_timezone_set('Asia/Jakarta');
?>