<?php
global $base_path;
if (!isset($base_path)) $base_path = '';
?>
    </main>

    <footer class="footer bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <div class="footer-section space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider">Tentang Sekolah</h3>
                <p class="text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                    Sekolah berkomitmen untuk memberikan pendidikan berkualitas dan mengembangkan karakter siswa yang excellent.
                </p>
            </div>

            <div class="footer-section space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider">Kontak Cepat</h3>
                <ul class="space-y-2.5 text-sm list-none p-0 m-0">
                    <li class="flex gap-2 items-start">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-600 dark:text-brand-400 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                        <span>Jl. Mesjid Al-Irfan No.20, Parung, Bogor, Jabar 16330</span>
                    </li>
                    <li class="flex gap-2 items-center">
                        <i data-lucide="phone" class="w-4 h-4 text-brand-600 dark:text-brand-400 flex-shrink-0" aria-hidden="true"></i>
                        <span class="font-mono">0818-0753-8907</span>
                    </li>
                    <li class="flex gap-2 items-center">
                        <i data-lucide="mail" class="w-4 h-4 text-brand-600 dark:text-brand-400 flex-shrink-0" aria-hidden="true"></i>
                        <a href="mailto:info@sekolah.sch.id" class="hover:text-brand-600 dark:hover:text-brand-400 transition-colors">info@sekolah.sch.id</a>
                    </li>
                    <li class="flex gap-2 items-center">
                        <img src="<?php echo $base_path; ?>assets/svg/whatsapp.svg" class="w-4 h-4 flex-shrink-0" alt="WhatsApp">
                        <span>WhatsApp:
                            <a href="https://wa.me/6281807538907" target="_blank" rel="noopener noreferrer"
                               class="text-brand-600 dark:text-brand-400 hover:underline font-semibold">Hubungi Kami</a>
                        </span>
                    </li>
                </ul>
            </div>

            <div class="footer-section space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider">Media Sosial</h3>
                <div class="social-links flex items-center gap-3">
                    <a href="https://instagram.com/sekolah" target="_blank" rel="noopener noreferrer" title="Instagram"
                       class="w-9 h-9 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 flex items-center justify-center rounded-xl hover:scale-110 hover:text-brand-600 dark:hover:text-brand-400 hover:border-brand-500/30 transition-all" aria-label="Instagram">
                        <img src="<?php echo $base_path; ?>assets/svg/instagram.svg" class="w-5 h-5" alt="">
                    </a>
                    <a href="https://facebook.com/sekolah" target="_blank" rel="noopener noreferrer" title="Facebook"
                       class="w-9 h-9 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 flex items-center justify-center rounded-xl hover:scale-110 hover:text-brand-600 dark:hover:text-brand-400 hover:border-brand-500/30 transition-all" aria-label="Facebook">
                        <img src="<?php echo $base_path; ?>assets/svg/facebook.svg" class="w-5 h-5" alt="">
                    </a>
                    <a href="https://youtube.com/sekolah" target="_blank" rel="noopener noreferrer" title="YouTube"
                       class="w-9 h-9 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 flex items-center justify-center rounded-xl hover:scale-110 hover:text-brand-600 dark:hover:text-brand-400 hover:border-brand-500/30 transition-all" aria-label="YouTube">
                        <img src="<?php echo $base_path; ?>assets/svg/youtube.svg" class="w-5 h-5" alt="">
                    </a>
                    <a href="https://twitter.com/sekolah" target="_blank" rel="noopener noreferrer" title="Twitter / X"
                       class="w-9 h-9 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 flex items-center justify-center rounded-xl hover:scale-110 hover:text-brand-600 dark:hover:text-brand-400 hover:border-brand-500/30 transition-all" aria-label="Twitter / X">
                        <img src="<?php echo $base_path; ?>assets/svg/twitter_x.svg" class="w-5 h-5" alt="">
                    </a>
                </div>
            </div>

            <div class="footer-section space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider">Links Penting</h3>
                <ul class="space-y-2 text-sm list-none p-0 m-0 font-medium">
                    <li><a href="<?php echo $base_path; ?>06_index.php"  class="hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Beranda</a></li>
                    <li><a href="<?php echo $base_path; ?>11_berita.php" class="hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Berita</a></li>
                    <li><a href="<?php echo $base_path; ?>12_profil.php" class="hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Profil</a></li>
                    <li><a href="<?php echo $base_path; ?>07_login.php"  class="hover:text-brand-600 dark:hover:text-brand-400 transition-colors">Admin Login</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 py-6 text-center text-xs font-semibold text-slate-400 tracking-wide">
            <p class="m-0">&copy; <?php echo date('Y'); ?> MI Miftahul Athfal 01. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {

        // ── MOBILE MENU ────────────────────────────────────────────────────────
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuToggle && mobileMenu) {
            menuToggle.addEventListener('click', () => {
                const isOpen = !mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden');
                menuToggle.setAttribute('aria-expanded', String(!isOpen));
                menuToggle.querySelectorAll('span').forEach(s => s.classList.toggle('bg-brand-600'));
            });
            // Tutup mobile menu jika klik di luar
            document.addEventListener('click', (e) => {
                if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.add('hidden');
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // ── THEME TOGGLE ───────────────────────────────────────────────────────
        const themeToggle = document.getElementById('theme-toggle');
        if (themeToggle) {
            const themeIcon = themeToggle.querySelector('.theme-icon');

            const applyThemeUI = (dark) => {
                if (dark) {
                    if (themeIcon) themeIcon.textContent = '☀️';
                    themeToggle.classList.remove('border-slate-200','bg-white','text-slate-700','hover:bg-slate-100');
                    themeToggle.classList.add('border-slate-700','bg-slate-800','text-amber-400','hover:bg-slate-700');
                } else {
                    if (themeIcon) themeIcon.textContent = '🌙';
                    themeToggle.classList.remove('border-slate-700','bg-slate-800','text-amber-400','hover:bg-slate-700');
                    themeToggle.classList.add('border-slate-200','bg-white','text-slate-700','hover:bg-slate-100');
                }
            };

            // Init UI sesuai state saat ini
            applyThemeUI(document.documentElement.classList.contains('dark'));

            themeToggle.addEventListener('click', () => {
                const nowDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', nowDark ? 'dark' : 'light');
                applyThemeUI(nowDark);
            });
        }

        // ── LUCIDE ICONS ───────────────────────────────────────────────────────
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
    </script>
</body>
</html>