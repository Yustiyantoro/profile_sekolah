<?php
// ============================================================
// PERBAIKAN: 14_lupa_password.php
// ISU: Reset link ditampilkan langsung di browser (KRITIS), tidak ada CSRF check
// FIX: Simpan token ke DB, hanya tampilkan pesan sukses generik (tanpa link).
//      Hubungkan ke 18_security_helper.php dan tambahkan proteksi CSRF.
// ============================================================

$page_title = "Lupa Password - Profil Sekolah";
require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message      = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. VERIFIKASI CSRF TOKEN
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message      = 'Validasi keamanan CSRF gagal. Silakan coba lagi.';
        $message_type = 'error';
    } else {
        $email = sanitize_input($_POST['email'] ?? '');
        $clean_email = sanitize_email($email);

        // 2. VALIDASI EMAIL
        if (empty($email) || !$clean_email) {
            $message      = 'Format email tidak valid.';
            $message_type = 'error';
        } else {
            $identifier = $clean_email . '|' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
            $rate_check = check_login_attempts($identifier);

            // [FIX] Selalu tampilkan pesan sukses yang sama (cegah User Enumeration)
            $message      = 'Jika email Anda terdaftar, link reset password telah dikirim. Silakan cek email Anda.';
            $message_type = 'success';

            if ($rate_check['allowed']) {
                record_login_attempt($identifier);

                // Cari user di database
                $user = $db->fetchOne("SELECT id FROM users WHERE email = ? AND is_active = 1", "s", [$clean_email]);

                if ($user) {
                    $token   = generate_secure_token();
                    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                    // Simpan token ke database
                    $db->execute(
                        "UPDATE users SET reset_token = ?, reset_expires_at = ? WHERE email = ?",
                        "sss",
                        [$token, $expires, $clean_email]
                    );

                    $reset_link = BASE_URL . "/15_reset_password.php?token=" . $token;

                    // Catat ke error_log untuk debugging (tanpa menampilkan link ke user)
                    error_log("[RESET PASSWORD] Email: $clean_email | Link: $reset_link | Expires: $expires");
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
                <div class="inline-flex items-center justify-center w-14 h-14 bg-amber-500 text-white rounded-2xl shadow-lg shadow-amber-500/20 mb-3">
                    <i data-lucide="key-round" class="w-7 h-7"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Lupa Password</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Masukkan email Anda untuk menerima link reset password</p>
            </div>

            <!-- Message Alert -->
            <?php if ($message): ?>
                <?php if ($message_type === 'success'): ?>
                    <div class="flex items-start gap-3 px-4 py-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-700 dark:text-emerald-400 text-sm font-medium">
                        <i data-lucide="circle-check" class="w-4 h-4 flex-shrink-0 mt-0.5"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php else: ?>
                    <div class="flex items-center gap-3 px-4 py-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-400 text-sm font-medium">
                        <i data-lucide="circle-alert" class="w-4 h-4 flex-shrink-0"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Form -->
            <?php if ($message_type !== 'success'): ?>
            <form method="POST" class="space-y-4">
                <!-- CSRF Token Field -->
                <?php csrf_field(); ?>

                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autofocus
                        placeholder="Masukkan email terdaftar"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all"
                >
                    Kirim Link Reset
                </button>
            </form>
            <?php endif; ?>

            <div class="text-center text-sm text-slate-500 dark:text-slate-400">
                Ingat password Anda?
                <a href="07_login.php" class="font-bold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 transition-colors">Kembali Login</a>
            </div>
        </div>
    </div>
</div>

<?php include '04_footer.php'; ?>