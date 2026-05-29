<?php
$page_title = "Profil - Profil Sekolah";
require_once '02_db_connect.php';

try {
    $sekolah = $db->fetchOne("SELECT * FROM identitas_sekolah LIMIT 1");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<?php include '03_header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">

    <!-- Page Header -->
    <div class="text-center space-y-2">
        <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Tentang Kami</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            <?php echo htmlspecialchars($sekolah['nama_sekolah']); ?>
        </h1>
        <p class="text-brand-600 dark:text-brand-400 font-semibold text-base sm:text-lg">
            Membangun Masa Depan Melalui Pendidikan Berkualitas
        </p>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl mx-auto">
        <div class="bg-gradient-to-br from-brand-600 to-brand-800 text-white p-6 rounded-2xl shadow-lg shadow-brand-500/20 flex items-center gap-5">
            <div class="w-14 h-14 bg-white/15 rounded-xl flex items-center justify-center flex-shrink-0">
                <i data-lucide="graduation-cap" class="w-7 h-7"></i>
            </div>
            <div>
                <div class="text-3xl font-extrabold tracking-tight"><?php echo number_format($sekolah['jml_siswa']); ?></div>
                <div class="text-brand-200 text-sm font-semibold mt-0.5">Siswa Aktif</div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-6 rounded-2xl shadow-lg shadow-indigo-500/20 flex items-center gap-5">
            <div class="w-14 h-14 bg-white/15 rounded-xl flex items-center justify-center flex-shrink-0">
                <i data-lucide="users" class="w-7 h-7"></i>
            </div>
            <div>
                <div class="text-3xl font-extrabold tracking-tight"><?php echo $sekolah['jml_guru']; ?></div>
                <div class="text-indigo-200 text-sm font-semibold mt-0.5">Guru Profesional</div>
            </div>
        </div>
    </div>

    <!-- Visi & Misi -->
    <section class="space-y-4">
        <div class="text-center">
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Visi &amp; Misi</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="relative bg-gradient-to-br from-brand-600 to-brand-900 text-white p-8 rounded-2xl overflow-hidden shadow-lg">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full pointer-events-none"></div>
                <div class="relative z-10 space-y-3">
                    <div class="w-12 h-12 bg-white/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="target" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Visi Kami</h3>
                    <p class="text-brand-100 leading-relaxed text-sm"><?php echo nl2br(htmlspecialchars($sekolah['visi'])); ?></p>
                </div>
            </div>
            <div class="relative bg-gradient-to-br from-indigo-600 to-indigo-900 text-white p-8 rounded-2xl overflow-hidden shadow-lg">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full pointer-events-none"></div>
                <div class="relative z-10 space-y-3">
                    <div class="w-12 h-12 bg-white/15 rounded-xl flex items-center justify-center">
                        <i data-lucide="pin" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Misi Kami</h3>
                    <p class="text-indigo-100 leading-relaxed text-sm"><?php echo nl2br(htmlspecialchars($sekolah['misi'])); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas -->
    <section class="space-y-6">
        <div class="text-center">
            <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Sarana & Prasarana</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-0.5">Fasilitas Sekolah</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <?php
            $facilities = [
                ['icon' => '📚', 'name' => 'Ruang Kelas',   'desc' => 'Ruang belajar nyaman dengan kapasitas memadai dan pencahayaan optimal.'],
                ['icon' => '💻', 'name' => 'Lab Komputer',  'desc' => 'Dilengkapi dengan perangkat teknologi terkini untuk pembelajaran IT dan coding.'],
                ['icon' => '🔬', 'name' => 'Lab IPA',       'desc' => 'Fasilitas lengkap untuk praktikum Fisika, Kimia, dan Biologi.'],
                ['icon' => '🏋️', 'name' => 'Aula',          'desc' => 'Ruang serbaguna untuk kegiatan besar dan pertemuan sekolah.'],
                ['icon' => '🎨', 'name' => 'Perpustakaan',  'desc' => 'Koleksi buku lengkap untuk menunjang proses belajar siswa.'],
                ['icon' => '🗣️', 'name' => 'Lab Bahasa',    'desc' => 'Fasilitas modern untuk pembelajaran bahasa secara interaktif.'],
                ['icon' => '🕌', 'name' => 'Masjid',        'desc' => 'Sarana ibadah dan pembinaan karakter islami siswa.'],
            ];
            foreach ($facilities as $f):
            ?>
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all text-center space-y-2">
                <div class="text-4xl mb-2"><?php echo $f['icon']; ?></div>
                <h3 class="text-base font-bold text-brand-600 dark:text-brand-400"><?php echo $f['name']; ?></h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed"><?php echo $f['desc']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Program Akademik -->
    <section class="space-y-6">
        <div class="text-center">
            <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Kegiatan</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-0.5">Program Akademik</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <?php
            $programs = [
                ['title' => 'Kebugaran Jasmani', 'icon' => 'dumbbell',   'items' => ['Senam pagi rutin', 'Olahraga mingguan', 'Lomba kebugaran antar kelas']],
                ['title' => 'Pramuka',           'icon' => 'tent',       'items' => ['Latihan rutin setiap Jumat', 'Perkemahan tahunan', 'Kegiatan bakti sosial']],
                ['title' => 'Ibadah Pagi',       'icon' => 'sun',        'items' => ['Sholat Dhuha berjamaah', 'Pembacaan Asmaul Husna', 'Kultum harian']],
            ];
            foreach ($programs as $p):
            ?>
            <div class="bg-white dark:bg-slate-900 border-l-4 border-brand-600 p-6 rounded-r-2xl border-y border-r border-slate-200/60 dark:border-slate-800 shadow-sm space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-brand-50 dark:bg-brand-950/50 rounded-xl flex items-center justify-center text-brand-600 dark:text-brand-400">
                        <i data-lucide="<?php echo $p['icon']; ?>" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white"><?php echo $p['title']; ?></h3>
                </div>
                <ul class="space-y-1.5">
                    <?php foreach ($p['items'] as $item): ?>
                    <li class="flex items-start gap-2 text-sm text-slate-500 dark:text-slate-400">
                        <span class="mt-1.5 w-1.5 h-1.5 bg-brand-500 rounded-full flex-shrink-0"></span>
                        <?php echo $item; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tim Pendidik -->
    <section class="space-y-6">
        <div class="text-center space-y-1">
            <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">SDM</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Tim Pendidik Kami</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm">
                Terdiri dari <?php echo $sekolah['jml_guru']; ?> guru profesional bersertifikat dengan pengalaman bertahun-tahun
            </p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <?php
            $teachers = [
                ['avatar' => '👨‍🏫', 'name' => 'Dr. Budi Santoso, M.Pd.',  'role' => 'Kepala Sekolah'],
                ['avatar' => '👩‍🏫', 'name' => 'Dra. Siti Nurhaliza',      'role' => 'Wakil Kepala Kurikulum'],
                ['avatar' => '👨‍🏫', 'name' => 'Ir. Ahmad Hidayat',        'role' => 'Koordinator STEM'],
                ['avatar' => '👩‍🏫', 'name' => 'Prof. Dewi Kusuma',        'role' => 'Bidang Pengembangan Siswa'],
            ];
            foreach ($teachers as $t):
            ?>
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-6 rounded-2xl shadow-sm hover:shadow-md hover:scale-[1.02] transition-all text-center space-y-2">
                <div class="text-5xl mb-2"><?php echo $t['avatar']; ?></div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white leading-snug"><?php echo $t['name']; ?></h4>
                <p class="text-xs font-semibold text-brand-600 dark:text-brand-400"><?php echo $t['role']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<?php include '04_footer.php'; ?>