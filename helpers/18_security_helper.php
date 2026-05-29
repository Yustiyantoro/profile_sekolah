<?php
/**
 * HELPERS: KEAMANAN
 * Helper functions untuk CSRF protection, input sanitization, dan rate limiting
 */

require_once __DIR__ . '/../config/17_config.php';

function ensure_session_started(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// ===== SECURE TOKEN HELPER =====

/**
 * Generate secure random token.
 * Default menggunakan 32 bytes (64 hex chars) untuk token sensitif.
 */
function generate_secure_token(int $bytes = 32): string {
    return bin2hex(random_bytes($bytes));
}

// ===== CSRF TOKEN HELPER =====

/**
 * Generate atau ambil CSRF token dari session
 * Dipanggil: 1) saat membuat form, 2) saat verify submit
 */
function get_csrf_token(): string {
    ensure_session_started();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generate_secure_token(CSRF_TOKEN_LENGTH);
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token dari POST request
 * Return: true jika valid, false jika tidak
 */
function verify_csrf_token(string $token): bool {
    ensure_session_started();
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

/**
 * Output hidden input field dengan CSRF token
 * Dipanggil di setiap form: <?php csrf_field(); ?>
 */
function csrf_field(): void {
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(get_csrf_token()) . '">';
}

// ===== INPUT SANITIZATION =====

/**
 * Sanitize string input (XSS protection)
 * Menghapus HTML tags dan special chars
 */
function sanitize_input(string $input): string {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return $input;
}

/**
 * Sanitize email
 */
function sanitize_email(string $email): string | false {
    $email = trim($email);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Sanitize URL
 */
function sanitize_url(string $url): string {
    $url = trim($url);
    return (string) filter_var($url, FILTER_SANITIZE_URL);
}

/**
 * Sanitize integer
 */
function sanitize_int(int|string $int): int {
    return (int) filter_var($int, FILTER_SANITIZE_NUMBER_INT);
}

// ===== RATE LIMITING =====

/**
 * Check login attempts - cegah brute force
 * Return: ['allowed' => bool, 'message' => string, 'remaining' => int]
 */
function check_login_attempts(string $identifier): array {
    ensure_session_started();

    // Identifier = username atau IP address
    $cache_key = 'login_attempts_' . md5($identifier);
    $attempts = isset($_SESSION[$cache_key]) && is_array($_SESSION[$cache_key]) ? $_SESSION[$cache_key] : [];
    $attempts = array_values(array_filter($attempts, static fn($t) => is_int($t) || ctype_digit((string) $t)));
    
    // Clean old attempts (outside window)
    $now = time();
    $attempts = array_values(array_filter($attempts, static fn($t) => ($now - (int) $t) < LOGIN_ATTEMPT_WINDOW));
    $_SESSION[$cache_key] = $attempts;
    
    // Check if limit exceeded
    if (count($attempts) >= LOGIN_ATTEMPT_LIMIT) {
        $oldest = min($attempts);
        $wait_time = LOGIN_ATTEMPT_WINDOW - ($now - (int) $oldest);
        return [
            'allowed' => false,
            'message' => 'Terlalu banyak percobaan login. Coba lagi dalam ' . ceil($wait_time / 60) . ' menit.',
            'remaining' => 0
        ];
    }
    
    return [
        'allowed' => true,
        'message' => '',
        'remaining' => LOGIN_ATTEMPT_LIMIT - count($attempts)
    ];
}

/**
 * Record login attempt
 */
function record_login_attempt(string $identifier): void {
    ensure_session_started();
    $cache_key = 'login_attempts_' . md5($identifier);
    if (!isset($_SESSION[$cache_key]) || !is_array($_SESSION[$cache_key])) {
        $_SESSION[$cache_key] = [];
    }
    $_SESSION[$cache_key][] = time();
}

/**
 * Clear login attempts setelah sukses login
 */
function clear_login_attempts(string $identifier): void {
    ensure_session_started();
    $cache_key = 'login_attempts_' . md5($identifier);
    unset($_SESSION[$cache_key]);
}

// ===== PASSWORD HELPER =====

/**
 * Hash password dengan BCRYPT
 */
function hash_password(string $password): string | false {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 */
function verify_password(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Validate password strength
 * Return: ['valid' => bool, 'errors' => array]
 */
function validate_password_strength(string $password): array {
    $errors = [];
    
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors[] = 'Password minimal ' . PASSWORD_MIN_LENGTH . ' karakter';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password harus mengandung huruf besar (A-Z)';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password harus mengandung huruf kecil (a-z)';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password harus mengandung angka (0-9)';
    }
    
    return [
        'valid' => count($errors) === 0,
        'errors' => $errors
    ];
}

// ===== AUTH HELPER =====

/**
 * Check apakah user sudah login
 */
function is_logged_in(): bool {
    ensure_session_started();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require user login - redirect ke login jika belum
 */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/07_login.php');
        exit;
    }
}

/**
 * Get current user data
 */
function web_get_current_user(): array | null {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? null,
        'email' => $_SESSION['email'] ?? null
    ];
}

/**
 * Logout
 */
function do_logout(): void {
    ensure_session_started();
    session_destroy();
    header('Location: ' . BASE_URL . '/06_index.php');
    exit;
}

// ===== LOGGING =====

/**
 * Log activity (untuk audit trail)
 * Useful untuk tracking siapa yang edit/delete apa
 */
function log_activity(string $action, string $details = ''): void {
    if (!DEBUG_MODE) return; // Skip logging di production untuk sekarang

    ensure_session_started();
    
    $log_file = __DIR__ . '/../logs/activity.log';
    $log_dir = dirname($log_file);
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $user_id = $_SESSION['user_id'] ?? 'anonymous';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $log_entry = "[$timestamp] User:$user_id | IP:$ip | Action:$action | Details:$details\n";
    error_log($log_entry, 3, $log_file);
}

?>