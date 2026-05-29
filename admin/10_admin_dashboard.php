<?php
// ============================================================
// PERBAIKAN: admin/10_admin_dashboard.php
// ISU: Tidak ada pengiriman CSRF token pada JavaScript AJAX CRUD (Kerentanan CSRF Tinggi)
//      dan Inbox pesan pengunjung belum diimplementasikan (Dummy).
// FIX: Hubungkan ke 18_security_helper.php, cetak CSRF token ke JavaScript,
//      lampirkan CSRF token pada AJAX request tambah, edit, dan hapus berita.
//      Serta implementasikan list pesan masuk pengunjung dan fitur delete pesan.
// ============================================================

$page_title = "Dashboard Admin - Profil Sekolah";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../07_login.php");
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

require_once '../02_db_connect.php';
require_once '../helpers/18_security_helper.php';

try {
    $session_user = $db->fetchOne("SELECT id, is_active FROM users WHERE id = ? AND is_active = 1", "i", [$_SESSION['user_id']]);
    if (!$session_user) {
        session_destroy();
        header("Location: ../07_login.php?session=expired");
        exit;
    }
    $total_berita = $db->fetchOne("SELECT COUNT(*) as count FROM berita")['count'];
    $berita_list  = $db->fetchAll("SELECT * FROM berita ORDER BY tanggal_post DESC LIMIT 10");
    
    // Ambil list pesan masuk pengunjung
    $pesan_list = $db->fetchAll("SELECT * FROM pesan ORDER BY tanggal_kirim DESC LIMIT 15");
    $total_pesan = $db->fetchOne("SELECT COUNT(*) as count FROM pesan")['count'];
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<?php include '../03_header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Admin Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Dashboard Admin</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
                Selamat datang, <strong class="text-slate-700 dark:text-slate-200"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </p>
        </div>
        <a href="../08_logout.php"
           class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm rounded-xl shadow-sm transition-all self-start">
            <i data-lucide="log-out" class="w-4 h-4"></i> Logout
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php
        $stats = [
            ['icon' => 'newspaper',      'label' => 'Total Berita',  'value' => $total_berita,                                                                                                         'color' => 'brand'],
            ['icon' => 'megaphone',      'label' => 'Pengumuman',    'value' => $db->fetchOne("SELECT COUNT(*) as count FROM berita WHERE kategori = 'Pengumuman'")['count'],                          'color' => 'blue'],
            ['icon' => 'mail',           'label' => 'Pesan Masuk',   'value' => $total_pesan,                                                                                                          'color' => 'amber'],
            ['icon' => 'person-standing','label' => 'Kegiatan',      'value' => $db->fetchOne("SELECT COUNT(*) as count FROM berita WHERE kategori = 'Kegiatan'")['count'],                           'color' => 'emerald'],
        ];
        $colorMap = [
            'brand'   => ['bg' => 'bg-brand-50 dark:bg-brand-950/50',   'icon' => 'text-brand-600 dark:text-brand-400',   'num' => 'text-brand-600 dark:text-brand-400',   'border' => 'border-brand-600'],
            'blue'    => ['bg' => 'bg-blue-50 dark:bg-blue-950/50',     'icon' => 'text-blue-600 dark:text-blue-400',     'num' => 'text-blue-600 dark:text-blue-400',     'border' => 'border-blue-600'],
            'amber'   => ['bg' => 'bg-amber-50 dark:bg-amber-950/50',   'icon' => 'text-amber-600 dark:text-amber-400',   'num' => 'text-amber-600 dark:text-amber-400',   'border' => 'border-amber-600'],
            'emerald' => ['bg' => 'bg-emerald-50 dark:bg-emerald-950/50','icon' => 'text-emerald-600 dark:text-emerald-400','num' => 'text-emerald-600 dark:text-emerald-400','border' => 'border-emerald-600'],
        ];
        foreach ($stats as $s):
            $c = $colorMap[$s['color']];
        ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 border-l-4 <?php echo $c['border']; ?> rounded-r-2xl p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 <?php echo $c['bg']; ?> rounded-xl flex items-center justify-center <?php echo $c['icon']; ?> flex-shrink-0">
                <i data-lucide="<?php echo $s['icon']; ?>" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold <?php echo $c['num']; ?>"><?php echo $s['value']; ?></div>
                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5"><?php echo $s['label']; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Action Button -->
    <div class="flex gap-3">
        <button id="btn-add-berita"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transform hover:-translate-y-0.5 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Berita Baru
        </button>
        <button id="btn-refresh"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl border border-slate-200 dark:border-slate-700 transition-all">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i> Refresh
        </button>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 gap-8">
        
        <!-- Berita Table -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Daftar Berita</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-700">
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-12">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Judul</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gambar</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="berita-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php foreach ($berita_list as $berita):
                            $cat = strtolower($berita['kategori']);
                            $badgeClass = "bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400";
                            if ($cat === 'kegiatan') $badgeClass = "bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400";
                            if ($cat === 'prestasi') $badgeClass = "bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400";
                        ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 text-slate-400 dark:text-slate-500 font-mono text-xs"><?php echo $berita['id']; ?></td>
                            <td class="px-4 py-3 font-medium text-slate-900 dark:text-white max-w-xs">
                                <?php echo htmlspecialchars(substr($berita['judul'], 0, 45)) . (strlen($berita['judul']) > 45 ? '...' : ''); ?>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase tracking-wide <?php echo $badgeClass; ?>">
                                    <?php echo $berita['kategori']; ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400 text-xs font-mono whitespace-nowrap">
                                <?php echo date('d/m/Y H:i', strtotime($berita['tanggal_post'])); ?>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ($berita['gambar']): ?>
                                    <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">✓ Ada</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">✗ Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <button class="btn-edit px-3 py-1.5 bg-brand-50 dark:bg-brand-950/50 text-brand-600 dark:text-brand-400 hover:bg-brand-100 dark:hover:bg-brand-900/50 font-semibold text-xs rounded-lg transition-all"
                                            data-id="<?php echo $berita['id']; ?>">Edit</button>
                                    <button class="btn-delete px-3 py-1.5 bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 font-semibold text-xs rounded-lg transition-all"
                                            data-id="<?php echo $berita['id']; ?>">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inbox Pesan Table -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden mt-4">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="mail" class="w-5 h-5 text-brand-600 dark:text-brand-400"></i>
                    Pesan Masuk (Inbox Pengunjung)
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400">
                    <?php echo count($pesan_list); ?> Pesan Terbaru
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-700">
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-32">Pengirim</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-40">Kontak</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-48">Subjek</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Isi Pesan</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-28">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pesan-tbody" class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php if (empty($pesan_list)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400 dark:text-slate-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i data-lucide="mail-open" class="w-8 h-8"></i>
                                        <span class="font-medium">Belum ada pesan masuk dari pengunjung.</span>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pesan_list as $pesan): ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">
                                    <?php echo htmlspecialchars($pesan['nama']); ?>
                                </td>
                                <td class="px-4 py-3 text-xs space-y-0.5">
                                    <div class="text-slate-500 dark:text-slate-400 font-medium">✉ <?php echo htmlspecialchars($pesan['email']); ?></div>
                                    <?php if ($pesan['telepon']): ?>
                                        <div class="text-slate-400 font-mono">📞 <?php echo htmlspecialchars($pesan['telepon']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-700 dark:text-slate-300">
                                    <?php echo htmlspecialchars($pesan['subjek']); ?>
                                </td>
                                <td class="px-4 py-3 text-slate-500 dark:text-slate-400 max-w-sm break-words leading-relaxed text-xs">
                                    <?php echo nl2br(htmlspecialchars($pesan['pesan'])); ?>
                                </td>
                                <td class="px-4 py-3 text-slate-400 dark:text-slate-500 text-[11px] font-mono whitespace-nowrap">
                                    <?php echo date('d/m/Y H:i', strtotime($pesan['tanggal_kirim'])); ?>
                                </td>
                                <td class="px-4 py-3">
                                    <button class="btn-delete-pesan px-3 py-1.5 bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/50 font-semibold text-xs rounded-lg transition-all"
                                            data-id="<?php echo $pesan['id']; ?>">Hapus</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<div id="action-toast" class="fixed right-4 top-4 z-[60] hidden min-w-[280px] max-w-md rounded-2xl border border-white/20 bg-slate-900/95 text-white px-4 py-3 shadow-2xl shadow-black/30 backdrop-blur-sm transition-all duration-300 ease-out">
    <div class="flex items-start gap-3">
        <div id="action-toast-icon" class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/20 text-xs font-bold">✓</div>
        <div class="flex-1">
            <p id="action-toast-title" class="text-sm font-bold">Berhasil</p>
            <p id="action-toast-message" class="text-xs text-slate-200 mt-0.5">Aksi berhasil dijalankan.</p>
        </div>
    </div>
</div>

<div id="action-loader" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm">
    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-5 py-4 shadow-2xl shadow-black/30 flex items-center gap-3 min-w-[260px]">
        <div class="h-5 w-5 rounded-full border-2 border-brand-600 border-t-transparent animate-spin"></div>
        <div>
            <p id="action-loader-title" class="text-sm font-bold text-slate-900 dark:text-white">Memproses...</p>
            <p id="action-loader-message" class="text-xs text-slate-500 dark:text-slate-400">Silakan tunggu sebentar.</p>
        </div>
    </div>
</div>

<div id="confirm-modal" class="fixed inset-0 z-[65] hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
            <p id="confirm-modal-title" class="text-base font-extrabold text-slate-900 dark:text-white">Konfirmasi</p>
        </div>
        <div class="px-5 py-4">
            <p id="confirm-modal-message" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">Apakah Anda yakin?</p>
        </div>
        <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-2">
            <button id="confirm-modal-cancel" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold">Batal</button>
            <button id="confirm-modal-confirm" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">Hapus</button>
        </div>
    </div>
</div>

<!-- Modal Form Berita -->
<div id="modal-berita" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">

        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 sticky top-0 bg-white dark:bg-slate-900 z-10 rounded-t-2xl">
            <h2 id="modal-title" class="text-base font-extrabold text-slate-900 dark:text-white">Tambah Berita</h2>
            <button id="modal-close"
                    class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="form-berita" enctype="multipart/form-data" class="p-6 space-y-4">
            <!-- CSRF Token Field -->
            <?php csrf_field(); ?>
            
            <input type="hidden" id="berita-id" name="id" value="0">

            <div class="space-y-1.5">
                <label for="judul" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Judul <span class="text-rose-500">*</span></label>
                <input type="text" id="judul" name="judul" required maxlength="255"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
            </div>

            <div class="space-y-1.5">
                <label for="kategori" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Kategori <span class="text-rose-500">*</span></label>
                <select id="kategori" name="kategori" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Prestasi">Prestasi</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="konten" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Konten <span class="text-rose-500">*</span></label>
                <textarea id="konten" name="konten" required rows="6"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500 transition-all resize-none"></textarea>
            </div>

            <div class="space-y-1.5">
                <label for="gambar" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Gambar</label>
                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-600 dark:file:bg-brand-950/50 dark:file:text-brand-400 hover:file:bg-brand-100 transition-all cursor-pointer">
                <p class="text-xs text-slate-400">Maksimal 5MB. Format: JPG, PNG, WebP</p>
                <div id="preview-gambar" class="mt-2"></div>
            </div>

            <!-- Modal Footer -->
            <div class="flex gap-3 justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="button" id="btn-cancel"
                        class="px-5 py-2.5 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-sm rounded-xl border border-slate-200 dark:border-slate-700 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-500/20 transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal     = document.getElementById('modal-berita');
    const form      = document.getElementById('form-berita');
    const btnAdd    = document.getElementById('btn-add-berita');
    const btnCancel = document.getElementById('btn-cancel');
    const modalClose= document.getElementById('modal-close');
    const btnRefresh= document.getElementById('btn-refresh');
    const toastEl   = document.getElementById('action-toast');
    const toastIcon = document.getElementById('action-toast-icon');
    const toastTitle= document.getElementById('action-toast-title');
    const toastMessage = document.getElementById('action-toast-message');
    const loaderEl  = document.getElementById('action-loader');
    const loaderTitle = document.getElementById('action-loader-title');
    const loaderMessage = document.getElementById('action-loader-message');
    const confirmModal = document.getElementById('confirm-modal');
    const confirmModalTitle = document.getElementById('confirm-modal-title');
    const confirmModalMessage = document.getElementById('confirm-modal-message');
    const confirmModalCancel = document.getElementById('confirm-modal-cancel');
    const confirmModalConfirm = document.getElementById('confirm-modal-confirm');
    
    // Ambil CSRF token dari sesi PHP saat ini untuk AJAX non-form
    const csrfToken = "<?php echo get_csrf_token(); ?>";

    let toastTimer = null;
    let pendingConfirmAction = null;

    function setLoadingState(isLoading, title = 'Memproses...', message = 'Silakan tunggu sebentar.') {
        loaderTitle.textContent = title;
        loaderMessage.textContent = message;
        loaderEl.classList.toggle('hidden', !isLoading);
        loaderEl.classList.toggle('flex', isLoading);
    }

    function setButtonLoading(button, loadingText) {
        if (!button) return;
        button.dataset.originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = `<span class="inline-flex items-center gap-2"><span class="h-4 w-4 rounded-full border-2 border-white/30 border-t-white animate-spin"></span>${loadingText}</span>`;
    }

    function resetButton(button) {
        if (!button) return;
        button.disabled = false;
        if (button.dataset.originalText) {
            button.innerHTML = button.dataset.originalText;
            delete button.dataset.originalText;
        }
    }

    async function fetchJson(url, options = {}) {
        const response = await fetch(url, options);
        const rawText = await response.text();

        let data = {};
        if (rawText) {
            try {
                data = JSON.parse(rawText);
            } catch (error) {
                if (response.ok && options.fallbackSuccessMessage) {
                    data = {
                        success: true,
                        message: options.fallbackSuccessMessage
                    };
                } else {
                    throw new Error('Respons server tidak valid. Silakan coba lagi.');
                }
            }
        } else if (response.ok && options.fallbackSuccessMessage) {
            data = {
                success: true,
                message: options.fallbackSuccessMessage
            };
        }

        if (!response.ok) {
            throw new Error(data.message || 'Terjadi kesalahan pada server.');
        }

        if (response.ok && options.fallbackSuccessMessage && typeof data.success === 'undefined') {
            data.success = true;
            data.message = data.message || options.fallbackSuccessMessage;
        }

        return data;
    }

    function showToast(message, type = 'success') {
        const theme = {
            success: { bg: 'bg-emerald-600', icon: '✓', iconBg: 'bg-white/20', title: 'Berhasil' },
            error: { bg: 'bg-rose-600', icon: '!', iconBg: 'bg-white/20', title: 'Gagal' },
            info: { bg: 'bg-sky-600', icon: 'i', iconBg: 'bg-white/20', title: 'Informasi' }
        };

        const palette = theme[type] || theme.info;

        toastEl.className = `fixed right-4 top-4 z-[60] min-w-[280px] max-w-md rounded-2xl border border-white/20 ${palette.bg} text-white px-4 py-3 shadow-2xl shadow-black/30 backdrop-blur-sm transition-all duration-300 ease-out opacity-100 translate-y-0`;
        toastIcon.textContent = palette.icon;
        toastIcon.className = `mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full ${palette.iconBg} text-xs font-bold`;
        toastTitle.textContent = palette.title;
        toastMessage.textContent = message;

        toastEl.classList.remove('hidden', 'opacity-0', 'translate-y-[-8px]');

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastEl.classList.add('opacity-0', 'translate-y-[-8px]');
            setTimeout(() => toastEl.classList.add('hidden'), 250);
        }, 2200);
    }

    function refreshWithToast(message, type = 'success') {
        showToast(message, type);
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    function openConfirmModal(title, message, onConfirm) {
        confirmModalTitle.textContent = title;
        confirmModalMessage.textContent = message;
        pendingConfirmAction = onConfirm;
        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
    }

    function closeConfirmModal() {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        pendingConfirmAction = null;
    }

    function openModal(title = 'Tambah Berita', beritaId = 0) {
        document.getElementById('modal-title').textContent = title;
        document.getElementById('berita-id').value = beritaId;
        if (beritaId === 0) {
            form.reset();
            document.getElementById('preview-gambar').innerHTML = '';
        } else {
            loadBeritaData(beritaId);
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        form.reset();
        document.getElementById('preview-gambar').innerHTML = '';
    }

    btnAdd.addEventListener('click', () => openModal());
    btnCancel.addEventListener('click', closeModal);
    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    confirmModalCancel.addEventListener('click', closeConfirmModal);
    confirmModal.addEventListener('click', (e) => { if (e.target === confirmModal) closeConfirmModal(); });
    confirmModalConfirm.addEventListener('click', () => {
        if (typeof pendingConfirmAction === 'function') {
            pendingConfirmAction();
            closeConfirmModal();
        }
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeModal(); closeConfirmModal(); } });

    function loadBeritaData(id) {
        fetchJson(`09_admin_proses.php?action=get&id=${id}`)
            .then(data => {
                if (data.success) {
                    const b = data.data;
                    document.getElementById('judul').value    = b.judul;
                    document.getElementById('kategori').value = b.kategori;
                    document.getElementById('konten').value   = b.konten;
                    if (b.gambar) {
                        document.getElementById('preview-gambar').innerHTML = `<img src="../uploads/${b.gambar}" alt="Current" class="mt-2 max-h-40 rounded-xl border border-slate-200 dark:border-slate-700 object-cover">`;
                    }
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast(err.message || 'Terjadi kesalahan.', 'error');
            });
    }

    function handleDeleteBerita(id, button) {
        setLoadingState(true, 'Menghapus berita...', 'Sedang menghapus berita dari sistem.');
        setButtonLoading(button, 'Menghapus...');

        fetchJson('09_admin_proses.php?action=delete', {
            method: 'POST',
            body: new URLSearchParams({
                id: id,
                csrf_token: csrfToken
            }),
            fallbackSuccessMessage: 'Berita berhasil dihapus'
        })
            .then(data => {
                if (data.success) {
                    refreshWithToast(data.message);
                } else {
                    showToast('Error: ' + (data.message || 'Terjadi kesalahan.'), 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast(err.message || 'Terjadi kesalahan.', 'error');
            })
            .finally(() => {
                setLoadingState(false);
                resetButton(button);
            });
    }

    function handleDeletePesan(id, button) {
        setLoadingState(true, 'Menghapus pesan...', 'Sedang menghapus pesan dari inbox.');
        setButtonLoading(button, 'Menghapus...');

        fetchJson('09_admin_proses.php?action=delete_pesan', {
            method: 'POST',
            body: new URLSearchParams({
                id: id,
                csrf_token: csrfToken
            }),
            fallbackSuccessMessage: 'Pesan berhasil dihapus'
        })
            .then(data => {
                if (data.success) {
                    refreshWithToast(data.message);
                } else {
                    showToast('Error: ' + (data.message || 'Terjadi kesalahan.'), 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast(err.message || 'Terjadi kesalahan.', 'error');
            })
            .finally(() => {
                setLoadingState(false);
                resetButton(button);
            });
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const submitButton = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        const id       = document.getElementById('berita-id').value;
        formData.append('action', id === '0' ? 'add' : 'update');

        setLoadingState(true, 'Menyimpan berita...', 'Sedang mengirim perubahan ke server.');
        setButtonLoading(submitButton, 'Menyimpan...');

        fetchJson('09_admin_proses.php', {
            method: 'POST',
            body: formData,
            fallbackSuccessMessage: id === '0' ? 'Berita berhasil ditambahkan' : 'Berita berhasil diperbarui'
        })
            .then(data => {
                if (data.success) {
                    closeModal();
                    refreshWithToast(data.message);
                } else {
                    showToast('Error: ' + (data.message || 'Terjadi kesalahan.'), 'error');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showToast(err.message || 'Terjadi kesalahan.', 'error');
            })
            .finally(() => {
                setLoadingState(false);
                resetButton(submitButton);
            });
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => openModal('Edit Berita', parseInt(btn.dataset.id)));
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', () => {
            openConfirmModal(
                'Hapus Berita',
                'Apakah Anda yakin ingin menghapus berita ini?',
                () => handleDeleteBerita(btn.dataset.id, btn)
            );
        });
    });

    // Delete Pesan Masuk Controller
    document.querySelectorAll('.btn-delete-pesan').forEach(btn => {
        btn.addEventListener('click', () => {
            openConfirmModal(
                'Hapus Pesan',
                'Apakah Anda yakin ingin menghapus pesan dari pengunjung ini?',
                () => handleDeletePesan(btn.dataset.id, btn)
            );
        });
    });

    btnRefresh.addEventListener('click', () => location.reload());

    document.getElementById('gambar').addEventListener('change', (e) => {
        const file    = e.target.files[0];
        const preview = document.getElementById('preview-gambar');
        if (file) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                preview.innerHTML = `<img src="${ev.target.result}" alt="Preview" class="mt-2 max-h-40 rounded-xl border border-slate-200 dark:border-slate-700 object-cover">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include '../04_footer.php'; ?>