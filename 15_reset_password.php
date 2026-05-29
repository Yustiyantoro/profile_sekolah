<?php
// ============================================================
// PERBAIKAN: 15_reset_password.php
// ISU: Tidak ada validasi kekuatan password & tidak ada proteksi CSRF (KRITIS)
// FIX: Hubungkan ke 18_security_helper.php, lakukan validasi kekuatan password,
//      tambahkan CSRF token pada form dan verifikasi sebelum memproses.
// ============================================================

$page_title = "Reset Password - Profil Sekolah";
require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$token = sanitize_input($_GET['token'] ?? $_POST['token'] ?? '');
$error = '';
$success = false;

// Validasi Token
$user = null;
if (!empty($token)) {
    $user = $db->fetchOne(
        "SELECT id FROM users WHERE reset_token = ? AND reset_expires_at > NOW()",
        "s",
        [$token]
    );
}

$token_invalid = ($user === null);

if (!$token_invalid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. VERIFIKASI CSRF TOKEN
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Validasi keamanan CSRF gagal. Silakan coba lagi.";
    } else {
        $new_password     = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // 2. VALIDASI COCOK
        if ($new_password !== $confirm_password) {
            $error = "Konfirmasi password tidak cocok.";
        } else {
            // 3. VALIDASI KEKUATAN PASSWORD (STANDAR KEAMANAN)
            $strength = validate_password_strength($new_password);
            if (!$strength['valid']) {
                $error = implode("<br>", $strength['errors']);
            } else {
                // 4. HASHING DENGAN BCRYPT COST 12 (HELPER)
                $hash = hash_password($new_password);
                
                // Update password dan bersihkan token reset
                $db->execute(
                    "UPDATE users SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?",
                    "si",
                    [$hash, $user['id']]
                );

                // Log Activity
                log_activity('RESET_PASSWORD', "Password for user ID {$user['id']} has been reset.");

                session_regenerate_id(true);
                $success = true;
                header("Location: 07_login.php?reset=success");
                exit;
            }
        }
    }
}
?>
<?php include '03_header.php'; ?>

<div class="flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-xl p-8 space-y-6">

            <?php if ($token_invalid): ?>
                <!-- Invalid Token State -->
                <div class="text-center space-y-4">
                    <div class="inline-flex items-center justify-center w-14 h-14 bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 rounded-2xl mb-2">
                        <i data-lucide="shield-x" class="w-7 h-7"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Link Tidak Valid</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Token tidak valid atau sudah kedaluwarsa. Silakan minta link reset baru.</p>
                    <a href="14_lupa_password.php" class="inline-block mt-2 px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md transition-all">
                        Minta Link Baru
                    </a>
                </div>

            <?php else: ?>
                <!-- Header -->
                <div class="text-center space-y-1">
                    <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-600 text-white rounded-2xl shadow-lg shadow-brand-500/20 mb-3">
                        <i data-lucide="shield-check" class="w-7 h-7"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Setel Password Baru</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Buat password baru yang kuat untuk akun Anda</p>
                </div>

                <!-- Error Alert -->
                <?php if ($error): ?>
                    <div class="flex items-start gap-3 px-4 py-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-700 dark:text-rose-400 text-sm font-medium">
                        <i data-lucide="circle-alert" class="w-4 h-4 flex-shrink-0 mt-0.5"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" class="space-y-4">
                    <!-- CSRF Token Field -->
                    <?php csrf_field(); ?>
                    
                    <!-- Token Hidden Field -->
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Password Baru</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Buat password baru"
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
                            placeholder="Ulangi password baru"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 dark:focus:border-brand-500 transition-all"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all mt-2"
                    >
                        Simpan Password Baru
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '04_footer.php'; ?>