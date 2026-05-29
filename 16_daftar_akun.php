<?php
// ============================================================
// PERBAIKAN: 16_daftar_akun.php
// ISU: Tidak ada sanitasi input, tidak ada proteksi CSRF, tidak ada
//      validasi kekuatan password (KRITIS)
// FIX: Gunakan 18_security_helper.php, lakukan sanitasi pada
//      username & email, tambahkan CSRF check, dan validasi kekuatan password.
// ============================================================

$page_title = "Daftar Akun - Profil Sekolah";
require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. VERIFIKASI CSRF TOKEN
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal. Silakan coba lagi.';
    } else {
        // 2. SANITASI INPUT
        $username         = sanitize_input(trim($_POST['username'] ?? ''));
        $email            = strtolower(trim($_POST['email'] ?? ''));
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        $register_identifier = 'register|' . $email . '|' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $rate_check = check_login_attempts($register_identifier);

        if (!$rate_check['allowed']) {
            $error = $rate_check['message'];
        } else {
            // Validasi format email
            $clean_email = sanitize_email($email);

            if (empty($username) || strlen($username) < 4) {
                $error = 'Username minimal 4 karakter.';
            } elseif (!preg_match('/^[A-Za-z0-9_.-]{4,50}$/', $username)) {
                $error = 'Username hanya boleh mengandung huruf, angka, titik, underscore, dan dash (maksimal 50 karakter).';
            } elseif (!$clean_email) {
                $error = 'Format email tidak valid.';
            } elseif ($password !== $confirm_password) {
                $error = 'Konfirmasi password tidak cocok.';
            } else {
                // 3. VALIDASI KEKUATAN PASSWORD
                $strength = validate_password_strength($password);
                if (!$strength['valid']) {
                    $error = implode("<br>", $strength['errors']);
                } else {
                    try {
                        // Catat percobaan pendaftaran agar bisa dibatasi
                        record_login_attempt($register_identifier);

                        // Check if username or email already exists
                        $exist = $db->fetchOne("SELECT id FROM users WHERE username = ? OR email = ?", "ss", [$username, $clean_email]);

                        if ($exist) {
                            $error = 'Username atau Email sudah terdaftar.';
                        } else {
                            // 4. HASHING DENGAN BCRYPT COST 12 (HELPER)
                            $hashed_password = hash_password($password);

                            $db->execute(
                                "INSERT INTO users (username, email, password, is_active) VALUES (?, ?, ?, 1)",
                                "sss",
                                [$username, $clean_email, $hashed_password]
                            );

                            // Log activity
                            log_activity('REGISTER_USER', "User '$username' registered successfully.");

                            $success = true;
                        }
                    } catch (Exception $e) {
                        $error = 'Gagal mendaftar: Terjadi kesalahan database.';
                        if (DEBUG_MODE) {
                            $error .= ' (' . $e->getMessage() . ')';
                        }
                    }
                }
            }
        }
    }
}
?>
<?php include '03_header.php'; ?>

<div class="flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-xl p-8 space-y-6">

            <!-- Header -->
            <div class="text-center space-y-1">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-600 text-white rounded-2xl shadow-lg shadow-brand-500/20 mb-3">
                    <i data-lucide="user-plus" class="w-7 h-7"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Daftar Akun Baru</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Buat akun untuk mengakses dashboard admin</p>
            </div>

            <!-- Alerts -->
            <?php if ($error): ?>
                <div class="flex items-start gap-3 px-4 py-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-400 text-sm font-medium">
                    <i data-lucide="circle-alert" class="w-4 h-4 flex-shrink-0 mt-0.5"></i>
                    <div><?php echo $error; ?></div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="flex flex-col items-center text-center p-4 space-y-4">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Pendaftaran Berhasil!</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Akun Anda telah dibuat. Silakan login untuk masuk ke dashboard admin.</p>
                    </div>
                    <a href="07_login.php" class="w-full py-2.5 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl text-center shadow-md transform hover:-translate-y-0.5 transition-all">
                        Login Sekarang
                    </a>
                </div>
            <?php else: ?>
                <!-- Form -->
                <form method="POST" class="space-y-4">
                    <!-- CSRF Token Field -->
                    <?php csrf_field(); ?>

                    <div class="space-y-1.5">
                        <label for="username" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            required
                            autofocus
                            placeholder="Masukkan username"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            placeholder="nama@email.com"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Buat password"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                        >
                        <p class="text-[11px] text-slate-400 dark:text-slate-500">Minimal 8 karakter, harus mengandung huruf besar, kecil, dan angka.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="confirm_password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Konfirmasi Password</label>
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required
                            placeholder="Ulangi password"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all mt-2"
                    >
                        Daftar Sekarang
                    </button>
                </form>
            <?php endif; ?>

            <div class="text-center text-sm text-slate-500 dark:text-slate-400">
                Sudah punya akun?
                <a href="07_login.php" class="font-bold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">Login kembali</a>
            </div>
        </div>
    </div>
</div>

<?php include '04_footer.php'; ?>