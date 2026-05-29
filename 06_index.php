<?php
$page_title = "Beranda - Profil Sekolah";
require_once '02_db_connect.php';

try {
    $sekolah = $db->fetchOne("SELECT * FROM identitas_sekolah LIMIT 1");
    $berita_terbaru = $db->fetchAll(
        "SELECT * FROM berita ORDER BY tanggal_post DESC LIMIT 3"
    );
    
    $kategori_counts = [
        'Pengumuman' => $db->fetchOne("SELECT COUNT(*) as count FROM berita WHERE kategori = 'Pengumuman'")['count'],
        'Kegiatan' => $db->fetchOne("SELECT COUNT(*) as count FROM berita WHERE kategori = 'Kegiatan'")['count'],
        'Prestasi' => $db->fetchOne("SELECT COUNT(*) as count FROM berita WHERE kategori = 'Prestasi'")['count']
    ];
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<?php include '03_header.php'; ?>

<div class="relative overflow-hidden">
    <div class="absolute top-0 right-0 -z-10 w-[500px] h-[500px] bg-brand-500/10 dark:bg-brand-500/5 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute top-[40%] -left-20 -z-10 w-[400px] h-[400px] bg-indigo-500/10 dark:bg-indigo-500/5 rounded-full blur-[80px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20 py-12">
        
        <section class="hero relative rounded-3xl bg-gradient-to-br from-brand-800 to-brand-950 dark:from-slate-900 dark:to-slate-950 text-white p-8 sm:p-12 lg:p-20 shadow-xl overflow-hidden border border-brand-700/20 dark:border-slate-800">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(59,130,246,0.15),transparent)] pointer-events-none"></div>
            <div class="hero-content relative z-10 max-w-4xl mx-auto text-center space-y-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/20 border border-brand-400/20 text-brand-200 tracking-wide uppercase">
                    ✨ Welcome to Digital Campus
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    <?php echo htmlspecialchars($sekolah['nama_sekolah']); ?>
                </h1>
                <p class="hero-subtitle text-slate-200 dark:text-slate-300 text-base sm:text-lg lg:text-xl max-w-2xl mx-auto font-medium">
                    Membangun Generasi Cerdas, Berkarakter, dan Berdaya Saing Global
                </p>
                <div class="hero-buttons pt-4 flex flex-wrap gap-4 justify-center">
                    <a href="11_berita.php" class="px-6 py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-lg shadow-brand-600/20 transform hover:-translate-y-0.5 transition-all text-base">Lihat Berita</a>
                    <a href="12_profil.php" class="px-6 py-3.5 bg-white/10 hover:bg-white/15 backdrop-blur-sm text-white border border-white/20 font-bold rounded-xl transform hover:-translate-y-0.5 transition-all text-base">Pelajari Profil</a>
                </div>
            </div>
        </section>

        <section class="stats-section space-y-8">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Statistik Sekolah</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm sm:text-base">Data akurat representasi perkembangan civitas akademik madrasah</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="stat-card bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center flex flex-col justify-between">
                    <div class="stat-icon mx-auto w-12 h-12 bg-blue-50 dark:bg-blue-950/50 rounded-xl flex items-center justify-center text-blue-600 dark:text-blue-400">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-4">
                        <div class="stat-number text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight"><?php echo number_format($sekolah['jml_siswa']); ?></div>
                        <div class="stat-label text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">Jumlah siswa/i <br> Tahun 2025-2026</div>
                    </div>
                </div>
                <div class="stat-card bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center flex flex-col justify-between">
                    <div class="stat-icon mx-auto w-12 h-12 bg-indigo-50 dark:bg-indigo-950/50 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-4">
                        <div class="stat-number text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight"><?php echo $sekolah['jml_guru']; ?></div>
                        <div class="stat-label text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">Jumlah Tenaga Pengajar</div>
                    </div>
                </div>
                <div class="stat-card bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center flex flex-col justify-between">
                    <div class="stat-icon mx-auto w-12 h-12 bg-sky-50 dark:bg-sky-950/50 rounded-xl flex items-center justify-center text-sky-600 dark:text-sky-400">
                        <i data-lucide="megaphone" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-4">
                        <div class="stat-number text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight"><?php echo $kategori_counts['Pengumuman']; ?></div>
                        <div class="stat-label text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">Pengumuman</div>
                    </div>
                </div>
                <div class="stat-card bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center flex flex-col justify-between">
                    <div class="stat-icon mx-auto w-12 h-12 bg-amber-50 dark:bg-amber-950/50 rounded-xl flex items-center justify-center text-amber-500 dark:text-amber-400">
                        <i data-lucide="trophy" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-4">
                        <div class="stat-number text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight"><?php echo $kategori_counts['Prestasi']; ?></div>
                        <div class="stat-label text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">Prestasi Diraih</div>
                    </div>
                </div>
                <div class="stat-card bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center flex flex-col justify-between">
                    <div class="stat-icon mx-auto w-12 h-12 bg-emerald-50 dark:bg-emerald-950/50 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i data-lucide="user" class="w-6 h-6"></i>
                    </div>
                    <div class="mt-4">
                        <div class="stat-number text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight"><?php echo $kategori_counts['Kegiatan']; ?></div>
                        <div class="stat-label text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">Kegiatan</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="vision-mission">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="vm-card bg-white dark:bg-slate-900 border-l-4 border-brand-600 p-6 sm:p-8 rounded-r-2xl border-y border-r border-slate-200/60 dark:border-slate-800 shadow-sm">
                    <h3 class="text-xl font-bold text-brand-600 dark:text-brand-400 flex items-center gap-2 mb-3">
                        <i data-lucide="target" class="w-5 h-5"></i> Visi
                    </h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium leading-relaxed m-0"><?php echo nl2br(htmlspecialchars($sekolah['visi'])); ?></p>
                </div>
                <div class="vm-card bg-white dark:bg-slate-900 border-l-4 border-indigo-600 p-6 sm:p-8 rounded-r-2xl border-y border-r border-slate-200/60 dark:border-slate-800 shadow-sm">
                    <h3 class="text-xl font-bold text-indigo-600 dark:text-indigo-400 flex items-center gap-2 mb-3">
                        <i data-lucide="pin" class="w-5 h-5"></i> Misi
                    </h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium leading-relaxed m-0"><?php echo nl2br(htmlspecialchars($sekolah['misi'])); ?></p>
                </div>
            </div>
        </section>

        <section class="news-section space-y-6">
            <div class="section-header flex justify-between items-end border-b border-slate-200 dark:border-slate-800 pb-4">
                <div>
                    <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Aktivitas Terbaru</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-0.5">Berita Terbaru</h2>
                </div>
                <a href="11_berita.php" class="text-sm font-bold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 flex items-center gap-1 transition-all">Lihat Semua →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($berita_terbaru as $news): ?>
                    <article class="news-card flex flex-col bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">
                        <?php if ($news['gambar']): ?>
                            <div class="news-image w-100 h-52 overflow-hidden bg-slate-100 dark:bg-slate-800 relative">
                                <img src="<?php echo htmlspecialchars(resolve_asset_path($news['gambar'])); ?>"
                                     data-fallback="<?php echo htmlspecialchars('assets/img/' . basename($news['gambar'])); ?>"
                                     onerror="this.onerror=null; if (this.dataset.fallback) this.src=this.dataset.fallback;"
                                     alt="<?php echo htmlspecialchars($news['judul']); ?>"
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                     loading="lazy">
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content p-6 flex flex-col flex-grow space-y-3">
                            <div class="news-meta flex items-center gap-3">
                                <?php 
                                    $cat = strtolower($news['kategori']);
                                    $badgeClass = "bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400";
                                    if($cat === 'kegiatan') $badgeClass = "bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400";
                                    if($cat === 'prestasi') $badgeClass = "bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400";
                                ?>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase tracking-wide <?php echo $badgeClass; ?>">
                                    <?php echo htmlspecialchars($news['kategori']); ?>
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    <?php echo date('d M Y', strtotime($news['tanggal_post'])); ?>
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white line-clamp-2 hover:text-brand-600 transition-colors">
                                <a href="berita.php?id=<?php echo $news['id']; ?>">
                                    <?php echo htmlspecialchars($news['judul']); ?>
                                </a>
                            </h3>
                            
                            <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 flex-grow leading-relaxed">
                                <?php 
                                $excerpt = substr(strip_tags($news['konten']), 0, 100);
                                echo htmlspecialchars($excerpt) . '...'; 
                                ?>
                            </p>
                            
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                                <a href="11_berita.php?id=<?php echo $news['id']; ?>" class="inline-flex items-center gap-1 text-sm font-bold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 transition-all">
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="contact-section space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <div class="contact-info lg:col-span-5 bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-2xl border border-slate-200/60 dark:border-slate-800 shadow-sm space-y-6">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight border-b border-slate-100 dark:border-slate-800 pb-3">Hubungi Kami</h2>
                    <ul class="contact-list space-y-4 list-none p-0 m-0">
                        <li class="flex gap-3 text-sm leading-relaxed">
                            <i data-lucide="map-pin" class="w-5 h-5 text-brand-600 dark:text-brand-400 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="text-slate-900 dark:text-white block mb-0.5">Alamat:</strong>
                                <span class="text-slate-500 dark:text-slate-400 font-medium">Jl. Mesjid Al-Irfan No.20, Pamegarsari, Kec. Parung, Kabupaten Bogor, Jawa Barat 16330</span>
                            </div>
                        </li>
                        <li class="flex gap-3 text-sm leading-relaxed">
                            <i data-lucide="phone" class="w-5 h-5 text-brand-600 dark:text-brand-400 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="text-slate-900 dark:text-white block mb-0.5">Telepon:</strong>
                                <span class="text-slate-500 dark:text-slate-400 font-medium font-mono">0818-0753-8907</span>
                            </div>
                        </li>
                        <li class="flex gap-3 text-sm leading-relaxed">
                            <i data-lucide="mail" class="w-5 h-5 text-brand-600 dark:text-brand-400 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="text-slate-900 dark:text-white block mb-0.5">Email:</strong>
                                <a href="mailto:info@sekolah.sch.id" class="text-brand-600 dark:text-brand-400 hover:underline font-medium">info@sekolah.sch.id</a>
                            </div>
                        </li>
                        <li class="flex gap-3 text-sm leading-relaxed pt-2">
                            <img src="assets/svg/whatsapp.svg" class="w-5 h-5 flex-shrink-0 mt-0.5" alt="WA">
                            <div class="w-full">
                                <strong class="text-slate-900 dark:text-white block mb-1">WhatsApp:</strong>
                                <a href="https://wa.me/6281807538907" 
                                   target="_blank" rel="noopener noreferrer" class="w-full text-center inline-block px-4 py-3 bg-[#25d366] hover:bg-[#20ba5a] text-white font-bold text-sm rounded-xl shadow-md transition-all">
                                     Hubungi via WhatsApp
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="contact-map lg:col-span-7 bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-2xl border border-slate-200/60 dark:border-slate-800 shadow-sm flex flex-col space-y-4">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight border-b border-slate-100 dark:border-slate-800 pb-3">Lokasi Kami</h2>
                    <div class="map-container rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 flex-grow h-[300px] lg:h-auto min-h-[280px]">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.6393812107162!2d106.7219346747658!3d-6.440334793550886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e87673779aa9%3A0xa7fdc495ddbf655f!2sMI.%20Miftahul%20Athfal%2001!5e0!3m2!1sid!2sid!4v1778847750155!5m2!1sid!2sid" class="w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                
            </div>
        </section>
    </div>
</div>

<?php include '04_footer.php'; ?>