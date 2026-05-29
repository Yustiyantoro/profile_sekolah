<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__FILE__));
}

// ── SESSION TIMEOUT ────────────────────────────────────────────────────────────
// Konstanta SESSION_TIMEOUT dari config (detik). Fallback 3600 jika config belum di-load.
$_TIMEOUT = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 3600;
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['_last_activity']) && (time() - $_SESSION['_last_activity']) > $_TIMEOUT) {
        // Sesi sudah kedaluwarsa — hancurkan dan redirect ke login
        session_unset();
        session_destroy();
        $is_admin_page = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
        header('Location: ' . ($is_admin_page ? '../07_login.php' : '07_login.php') . '?session=expired');
        exit;
    }
    $_SESSION['_last_activity'] = time();
}

// ── PATH DETECTION ─────────────────────────────────────────────────────────────
$is_admin = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$base_path = $is_admin ? '../' : '';

// ── NAV ACTIVE STATE ───────────────────────────────────────────────────────────
// Deteksi halaman aktif berdasarkan nama file
$current_file = basename($_SERVER['PHP_SELF']);

// Map file → nav key
$nav_map = [
    '06_index.php'  => 'beranda',
    'index.php'     => 'beranda',
    '11_berita.php' => 'berita',
    '12_profil.php' => 'profil',
    '13_kontak.php' => 'kontak',
];
$active_nav = $nav_map[$current_file] ?? '';

/**
 * Helper: kembalikan class Tailwind untuk nav link.
 * $key  = key dari nav_map di atas
 * $extra = class tambahan opsional
 */
function nav_class(string $key, string $extra = ''): string {
    global $active_nav;
    $base = 'nav-link font-semibold text-sm px-4 py-2 rounded-xl transition-all';
    $active   = 'bg-brand-600/10 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400';
    $inactive = 'text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-500 hover:bg-slate-100 dark:hover:bg-slate-800';
    $state = ($active_nav === $key) ? $active : $inactive;
    return trim("$base $state $extra");
}

/**
 * Mobile nav: class untuk link di mobile menu
 */
function mobile_nav_class(string $key): string {
    global $active_nav;
    $base   = 'block px-4 py-2.5 rounded-xl text-base font-medium transition-all';
    $active   = 'bg-brand-600/10 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 font-semibold';
    $inactive = 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800';
    return trim("$base " . ($active_nav === $key ? $active : $inactive));
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Profil Sekolah'; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',
                            500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',
                            800:'#1e40af',900:'#1e3a8a',950:'#172554',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="<?php echo $base_path; ?>05_style.css">
    <link rel="icon" type="image/svg+xml" href="<?php echo $base_path; ?>assets/favicon.svg">
    <script src="<?php echo $base_path; ?>assets/js/lucide.min.js"></script>

    <!-- Dark mode init: jalankan sebelum render agar tidak flicker -->
    <script>
        (function(){
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 min-h-screen flex flex-col antialiased transition-colors duration-300">

    <!-- ── SESSION EXPIRED BANNER ── -->
    <?php if (isset($_GET['session']) && $_GET['session'] === 'expired'): ?>
    <div class="bg-amber-50 dark:bg-amber-950/50 border-b border-amber-200 dark:border-amber-800 px-4 py-2.5 text-center text-sm font-medium text-amber-700 dark:text-amber-400">
        <i data-lucide="clock" class="w-4 h-4 inline-block mr-1 align-middle"></i>
        Sesi Anda telah berakhir karena tidak aktif. Silakan login kembali.
    </div>
    <?php endif; ?>

    <header class="navbar sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-slate-900/80 border-b border-slate-200/80 dark:border-slate-800/80 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

            <!-- Brand -->
            <a href="<?php echo $base_path; ?>06_index.php" class="navbar-brand flex items-center gap-3 flex-shrink-0">
                <span class="bg-brand-600 text-white font-extrabold px-2.5 py-1.5 rounded-xl text-sm shadow-md shadow-brand-500/20">MI</span>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    MI Miftahul Athfal 01
                </h1>
            </a>

            <!-- Desktop Nav -->
            <nav class="navbar-menu hidden lg:flex items-center">
                <ul class="flex items-center gap-1">
                    <li><a href="<?php echo $base_path; ?>06_index.php"  class="<?php echo nav_class('beranda'); ?>" <?php echo $active_nav==='beranda' ? 'aria-current="page"' : ''; ?>>Beranda</a></li>
                    <li><a href="<?php echo $base_path; ?>11_berita.php" class="<?php echo nav_class('berita'); ?>"  <?php echo $active_nav==='berita'  ? 'aria-current="page"' : ''; ?>>Berita</a></li>
                    <li><a href="<?php echo $base_path; ?>12_profil.php" class="<?php echo nav_class('profil'); ?>"  <?php echo $active_nav==='profil'  ? 'aria-current="page"' : ''; ?>>Profil</a></li>
                    <li><a href="<?php echo $base_path; ?>13_kontak.php" class="<?php echo nav_class('kontak'); ?>"  <?php echo $active_nav==='kontak'  ? 'aria-current="page"' : ''; ?>>Kontak</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li>
                        <a href="<?php echo $is_admin ? '10_admin_dashboard.php' : 'admin/10_admin_dashboard.php'; ?>"
                           class="nav-link font-semibold text-sm px-4 py-2 rounded-xl bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-all ml-2">
                           Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo $base_path; ?>08_logout.php"
                           class="nav-link font-semibold text-sm px-4 py-2 rounded-xl bg-rose-600 text-white hover:bg-rose-700 shadow-sm transition-all ml-1">
                           Logout
                        </a>
                    </li>
                    <?php else: ?>
                    <li>
                        <a href="<?php echo $base_path; ?>07_login.php"
                           class="nav-link font-semibold text-sm px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all ml-2">
                           Login
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Actions -->
            <div class="navbar-actions flex items-center gap-2">
                <button id="theme-toggle"
                        class="w-10 h-10 flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:scale-105 transition-all"
                        title="Toggle Dark Mode" aria-label="Toggle Dark Mode">
                    <span class="theme-icon text-lg">🌙</span>
                </button>

                <button id="menu-toggle"
                        class="menu-toggle lg:hidden w-10 h-10 flex flex-col items-center justify-center gap-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-2"
                        aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="w-5 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
                    <span class="w-5 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
                    <span class="w-5 h-0.5 bg-slate-800 dark:bg-slate-200 transition-all duration-300"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 space-y-1" role="navigation" aria-label="Mobile navigation">
            <a href="<?php echo $base_path; ?>06_index.php"  class="<?php echo mobile_nav_class('beranda'); ?>" <?php echo $active_nav==='beranda' ? 'aria-current="page"' : ''; ?>>Beranda</a>
            <a href="<?php echo $base_path; ?>11_berita.php" class="<?php echo mobile_nav_class('berita');  ?>" <?php echo $active_nav==='berita'  ? 'aria-current="page"' : ''; ?>>Berita</a>
            <a href="<?php echo $base_path; ?>12_profil.php" class="<?php echo mobile_nav_class('profil');  ?>" <?php echo $active_nav==='profil'  ? 'aria-current="page"' : ''; ?>>Profil</a>
            <a href="<?php echo $base_path; ?>13_kontak.php" class="<?php echo mobile_nav_class('kontak');  ?>" <?php echo $active_nav==='kontak'  ? 'aria-current="page"' : ''; ?>>Kontak</a>

            <div class="border-t border-slate-100 dark:border-slate-800 my-2 pt-2">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo $is_admin ? '10_admin_dashboard.php' : 'admin/10_admin_dashboard.php'; ?>"
                       class="block w-full text-center px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold mb-2">Dashboard</a>
                    <a href="<?php echo $base_path; ?>08_logout.php"
                       class="block w-full text-center px-4 py-2.5 rounded-xl bg-rose-600 text-white font-semibold">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $base_path; ?>07_login.php"
                       class="block w-full text-center px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 font-semibold text-slate-700 dark:text-slate-300">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">