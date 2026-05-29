<?php
session_start();
require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

$page_title = "Login Admin - Profil Sekolah";

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: admin/10_admin_dashboard.php");
    exit;
}

$error = '';
$info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. VERIFY CSRF TOKEN
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Keamanan validation gagal. Silakan refresh halaman dan coba lagi.';
    } else {
        $username = sanitize_input($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // 2. VALIDATE INPUT
        if (empty($username) || empty($password)) {
            $error = 'Username/Email dan password harus diisi';
        } else {
            // 3. CHECK RATE LIMITING (cegah brute force)
            $identifier = $username . '|' . $_SERVER['REMOTE_ADDR'];
            $rate_check = check_login_attempts($identifier);
            
            if (!$rate_check['allowed']) {
                $error = $rate_check['message'];
            } else {
                // 4. QUERY DATABASE
                try {
                    $user = $db->fetchOne(
                        "SELECT id, username, email, password, is_active FROM users WHERE (username = ? OR email = ?) AND is_active = 1",
                        "ss",
                        [$username, $username]
                    );

                    // 5. VERIFY PASSWORD
                    if ($user && verify_password($password, $user['password'])) {
                        // Regenerasi session ID untuk mencegah session fixation
                        session_regenerate_id(true);

                        // Login berhasil!
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['email'] = $user['email'];
                        
                        // Update last login secara non-blocking: jika kolom belum ada,
                        // login tetap boleh berlangsung dan error dicatat ke log.
                        try {
                            $db->execute(
                                "UPDATE users SET last_login = NOW() WHERE id = ?",
                                "i",
                                [$user['id']]
                            );
                        } catch (Exception $e) {
                            error_log('Gagal memperbarui last_login untuk user ' . $user['id'] . ': ' . $e->getMessage());
                        }
                        
                        // Clear login attempts
                        clear_login_attempts($identifier);
                        
                        // Log activity
                        log_activity('LOGIN', 'User login successfully');
                        
                        // Redirect ke dashboard
                        header("Location: admin/10_admin_dashboard.php");
                        exit;
                    } else {
                        // Login gagal - record attempt
                        record_login_attempt($identifier);
                        $rate_status = check_login_attempts($identifier);
                        $remaining = max(0, (int) ($rate_status['remaining'] ?? 0));

                        if (!$rate_status['allowed']) {
                            $error = $rate_status['message'];
                        } else {
                            $error = 'Username/Email atau password salah';
                            if ($remaining > 0) {
                                $error .= " (Sisa percobaan: $remaining)";
                            }
                        }
                    }
                } catch (Exception $e) {
                    $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
                    if (DEBUG_MODE) {
                        $error .= ' - ' . $e->getMessage();
                    }
                }
            }
        }
    }
}

// Info jika reset password sukses
if (isset($_GET['reset']) && $_GET['reset'] === 'success') {
    $info = 'Password berhasil direset. Silakan login dengan password baru Anda.';
}
?>
<?php include '03_header.php'; ?>

<div class="flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-xl p-8 space-y-6">

            <!-- Header -->
            <div class="text-center space-y-1">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-600 text-white rounded-2xl shadow-lg shadow-brand-500/20 mb-3">
                    <i data-lucide="lock-keyhole" class="w-7 h-7"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Admin Login</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Akses dashboard untuk mengelola konten sekolah</p>
            </div>

            <!-- Success Alert -->
            <?php if ($info): ?>
                <div class="flex items-center gap-3 px-4 py-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-700 dark:text-emerald-400 text-sm font-medium">
                    <i data-lucide="circle-check" class="w-4 h-4 flex-shrink-0"></i>
                    <?php echo htmlspecialchars($info); ?>
                </div>
            <?php endif; ?>

            <!-- Error Alert -->
            <?php if ($error): ?>
                <div class="flex items-center gap-3 px-4 py-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-400 text-sm font-medium">
                    <i data-lucide="circle-alert" class="w-4 h-4 flex-shrink-0"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" class="space-y-4">
                <!-- CSRF Token Field -->
                <?php csrf_field(); ?>

                <div class="space-y-1.5">
                    <label for="username" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                        Username atau Email
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        required
                        autofocus
                        placeholder="admin@sekolah.sch.id"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                    >
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Password
                        </label>
                        <a href="14_lupa_password.php" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">
                            Lupa Password?
                        </a>
                    </div>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all mt-2"
                >
                    Masuk Sekarang
                </button>
            </form>

            <!-- Footer -->
            <div class="text-center text-sm text-slate-500 dark:text-slate-400">
                Belum memiliki akses? Hubungi kepala sekolah untuk mendapatkan akun admin.
            </div>

            <!-- Demo Info (hanya di development) -->
            <?php if (DEBUG_MODE): ?>
            <div class="bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl p-4 text-xs text-slate-500 dark:text-slate-400 text-center space-y-0.5">
                <p class="font-semibold text-slate-600 dark:text-slate-300 mb-1">Demo Credentials</p>
                <p>Username: <code class="font-mono text-brand-600 dark:text-brand-400">admin</code></p>
                <p>Password: <code class="font-mono text-brand-600 dark:text-brand-400">Admin@123</code></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '04_footer.php'; ?>