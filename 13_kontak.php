<?php
// ============================================================
// PERBAIKAN: 13_kontak.php
// ISU: Formulir kontak hanya client-side dummy (tidak benar-benar mengirim pesan)
// FIX: Hubungkan ke 18_security_helper.php, tambahkan field CSRF token,
//      dan lakukan submit AJAX fetch ke kontak_proses.php untuk disimpan ke DB.
// ============================================================

$page_title = "Kontak - Profil Sekolah";
require_once '02_db_connect.php';
require_once 'helpers/18_security_helper.php';

try {
    $sekolah = $db->fetchOne("SELECT * FROM identitas_sekolah LIMIT 1");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

$sosmed = json_decode($sekolah['link_sosmed'], true);
?>
<?php include '03_header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">

    <!-- Page Header -->
    <div class="text-center space-y-2">
        <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Kontak</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center justify-center gap-3">
            <i data-lucide="phone" class="w-8 h-8 text-brand-600 dark:text-brand-400"></i>
            Hubungi Kami
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-base max-w-xl mx-auto">
            Kami siap membantu dan menerima pertanyaan Anda kapan saja
        </p>
    </div>

    <!-- Contact Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Contact Form -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-sm p-6 sm:p-8 space-y-5">
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight border-b border-slate-100 dark:border-slate-800 pb-4">Kirim Pesan</h2>
            <form id="contact-form" class="space-y-4">
                <!-- CSRF Token Field -->
                <?php csrf_field(); ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="nama" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" id="nama" name="nama" required maxlength="100"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Email <span class="text-rose-500">*</span></label>
                        <input type="email" id="email" name="email" required maxlength="100"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="telepon" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Nomor Telepon</label>
                        <input type="tel" id="telepon" name="telepon" maxlength="20"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label for="subjek" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Subjek <span class="text-rose-500">*</span></label>
                        <input type="text" id="subjek" name="subjek" required maxlength="200"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="pesan" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Pesan <span class="text-rose-500">*</span></label>
                    <textarea id="pesan" name="pesan" required minlength="10" rows="5"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all resize-none"></textarea>
                </div>
                <button type="submit" id="btn-submit-pesan"
                        class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all">
                    Kirim Pesan
                </button>
                <div id="form-message" class="hidden"></div>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="space-y-4">
            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">Informasi Kontak</h2>

            <?php
            $infoCards = [
                ['icon' => 'map-pin', 'title' => 'Alamat', 'content' => 'Jl. Mesjid Al-Irfan No.20, Pamegarsari, Kec. Parung, Kabupaten Bogor, Jawa Barat 16330'],
                ['icon' => 'phone',   'title' => 'Telepon', 'content' => "Kantor: <strong class='text-slate-900 dark:text-white'>0818-0753-8907</strong><br><em class='text-xs'>Senin–Jumat, 07:00–16:00 WIB</em>"],
                ['icon' => 'mail',    'title' => 'Email',   'content' => "<a href='mailto:info@sekolah.sch.id' class='text-brand-600 dark:text-brand-400 hover:underline font-semibold'>info@sekolah.sch.id</a><br><a href='mailto:pendaftaran@sekolah.sch.id' class='text-brand-600 dark:text-brand-400 hover:underline font-semibold'>pendaftaran@sekolah.sch.id</a>"],
            ];
            foreach ($infoCards as $card):
            ?>
            <div class="bg-white dark:bg-slate-900 border-l-4 border-brand-600 border-y border-r border-slate-200/60 dark:border-slate-800 rounded-r-2xl p-5 flex gap-4 shadow-sm">
                <div class="w-10 h-10 bg-brand-50 dark:bg-brand-950/50 rounded-xl flex items-center justify-center text-brand-600 dark:text-brand-400 flex-shrink-0">
                    <i data-lucide="<?php echo $card['icon']; ?>" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-0.5"><?php echo $card['title']; ?></h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed"><?php echo $card['content']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- WhatsApp -->
            <div class="bg-white dark:bg-slate-900 border-l-4 border-[#25d366] border-y border-r border-slate-200/60 dark:border-slate-800 rounded-r-2xl p-5 flex gap-4 shadow-sm">
                <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-950/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <img src="assets/svg/whatsapp.svg" class="w-5 h-5" alt="WA">
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">WhatsApp</h3>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $sekolah['wa_kontak']); ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-block px-5 py-2.5 bg-[#25d366] hover:bg-[#20ba5a] text-white font-bold text-sm rounded-xl transition-all shadow-sm">
                         Hubungi via WhatsApp
                    </a>
                    <p class="text-xs text-slate-400 mt-1.5">Respon cepat dalam 15 menit</p>
                </div>
            </div>

            <!-- Media Sosial -->
            <?php if (!empty($sosmed)): ?>
            <div class="bg-white dark:bg-slate-900 border-l-4 border-indigo-600 border-y border-r border-slate-200/60 dark:border-slate-800 rounded-r-2xl p-5 flex gap-4 shadow-sm">
                <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-950/50 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400 flex-shrink-0">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Media Sosial</h3>
                    <div class="flex gap-2 flex-wrap">
                        <?php if (isset($sosmed['instagram'])): ?>
                        <a href="<?php echo htmlspecialchars($sosmed['instagram']); ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                            <img src="assets/svg/instagram.svg" class="w-4 h-4"> Instagram
                        </a>
                        <?php endif; ?>
                        <?php if (isset($sosmed['facebook'])): ?>
                        <a href="<?php echo htmlspecialchars($sosmed['facebook']); ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                            <img src="assets/svg/facebook.svg" class="w-4 h-4"> Facebook
                        </a>
                        <?php endif; ?>
                        <?php if (isset($sosmed['youtube'])): ?>
                        <a href="<?php echo htmlspecialchars($sosmed['youtube']); ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                            <img src="assets/svg/youtube.svg" class="w-4 h-4"> YouTube
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Maps -->
    <section class="space-y-4">
        <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight text-center">Lokasi Kami</h2>
        <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-md h-[400px] lg:h-[450px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.6393812107162!2d106.7219346747658!3d-6.440334793550886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e87673779aa9%3A0xa7fdc495ddbf655f!2sMI.%20Miftahul%20Athfal%2001!5e0!3m2!1sid!2sid!4v1778847750155!5m2!1sid!2sid" class="w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <!-- FAQ -->
    <section class="space-y-6">
        <div class="text-center">
            <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">FAQ</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-0.5">Pertanyaan Umum</h2>
        </div>
        <div class="max-w-3xl mx-auto bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-sm divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
            <?php
            $faqs = [
                ['q' => 'Kapan pendaftaran siswa baru dibuka?',             'a' => 'Pendaftaran siswa baru dibuka setiap bulan Januari hingga Juni untuk tahun ajaran baru. Ikuti pengumuman di website atau hubungi bagian pendaftaran untuk detail lebih lanjut.'],
                ['q' => 'Apakah ada beasiswa untuk siswa berprestasi?',     'a' => 'Ya, kami menyediakan beasiswa penuh dan parsial untuk siswa berprestasi akademik maupun non-akademik. Hubungi bagian kesiswaan untuk informasi persyaratan lebih detail.'],
                ['q' => 'Apa saja ekstrakurikuler yang tersedia?',          'a' => 'Kami memiliki lebih dari 20 jenis ekstrakurikuler mulai dari seni, olahraga, akademik, hingga teknologi. Siswa dapat memilih sesuai minat dan bakat mereka.'],
                ['q' => 'Bagaimana cara menghubungi guru atau wali kelas?', 'a' => 'Orang tua dapat menghubungi guru melalui WhatsApp group kelas, email sekolah, atau datang langsung pada jam kerja. Kami juga menyediakan jadwal konsultasi regular setiap minggu.'],
                ['q' => 'Apakah ada transportasi sekolah (bus)?',           'a' => 'Ya, sekolah menyediakan layanan transportasi dengan rute yang menjangkau berbagai wilayah. Biaya transportasi dapat ditanyakan pada bagian tata usaha.'],
                ['q' => 'Apa kebijakan kesehatan dan keselamatan di sekolah?', 'a' => 'Sekolah menerapkan protokol kesehatan ketat, memiliki UKS yang lengkap, dan melakukan edukasi keselamatan berkala. Semua fasilitas dirancang untuk keamanan optimal.'],
            ];
            foreach ($faqs as $idx => $faq):
            ?>
            <div class="faq-item cursor-pointer" data-idx="<?php echo $idx; ?>">
                <button class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left" onclick="toggleFaq(<?php echo $idx; ?>)">
                    <span class="text-sm font-semibold text-slate-900 dark:text-white"><?php echo $faq['q']; ?></span>
                    <i data-lucide="chevron-down" class="faq-chevron w-4 h-4 text-brand-600 dark:text-brand-400 flex-shrink-0 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden px-6 pb-5 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                    <?php echo $faq['a']; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<script>
    // Contact Form AJAX Submit
    document.getElementById('contact-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('btn-submit-pesan');
        const msg = document.getElementById('form-message');
        
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
        msg.textContent = 'Mengirim pesan...';
        msg.className = 'mt-2 text-center text-sm font-medium text-slate-500';
        msg.classList.remove('hidden');

        const formData = new FormData(form);

        fetch('20_kontak_proses.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.textContent = 'Kirim Pesan';
            if (data.success) {
                msg.innerHTML = data.message;
                msg.className = 'mt-2 px-4 py-3 text-center text-sm font-medium bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 rounded-xl';
                form.reset();
            } else {
                msg.innerHTML = '✗ Gagal: ' + data.message;
                msg.className = 'mt-2 px-4 py-3 text-center text-sm font-medium bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800 rounded-xl';
            }
            setTimeout(() => { msg.classList.add('hidden'); }, 7000);
        })
        .catch(err => {
            btn.disabled = false;
            btn.textContent = 'Kirim Pesan';
            msg.innerHTML = '✗ Terjadi kesalahan koneksi. Silakan coba lagi.';
            msg.className = 'mt-2 px-4 py-3 text-center text-sm font-medium bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800 rounded-xl';
            console.error('Error:', err);
        });
    });

    // FAQ Accordion
    function toggleFaq(idx) {
        const item    = document.querySelectorAll('.faq-item')[idx];
        const answer  = item.querySelector('.faq-answer');
        const chevron = item.querySelector('.faq-chevron');
        const isOpen  = !answer.classList.contains('hidden');

        // Close all
        document.querySelectorAll('.faq-item').forEach(i => {
            i.querySelector('.faq-answer').classList.add('hidden');
            i.querySelector('.faq-chevron').style.transform = '';
        });

        if (!isOpen) {
            answer.classList.remove('hidden');
            chevron.style.transform = 'rotate(180deg)';
        }
    }
</script>

<?php include '04_footer.php'; ?>