<?php
$page_title = "Berita - Profil Sekolah";
require_once '02_db_connect.php';

$kategori_filter = $_GET['kategori'] ?? '';
$page     = (int)($_GET['page'] ?? 1);
$per_page = 6;
$offset   = ($page - 1) * $per_page;

try {
    $query       = "SELECT * FROM berita";
    $count_query = "SELECT COUNT(*) as total FROM berita";

    if (!empty($kategori_filter)) {
        $query       .= " WHERE kategori = ?";
        $count_query .= " WHERE kategori = ?";
    }

    $query .= " ORDER BY tanggal_post DESC LIMIT ? OFFSET ?";

    if (!empty($kategori_filter)) {
        $berita_list = $db->fetchAll($query, "sii", [$kategori_filter, $per_page, $offset]);
        $total       = $db->fetchOne($count_query, "s", [$kategori_filter])['total'];
    } else {
        $berita_list = $db->fetchAll($query, "ii", [$per_page, $offset]);
        $total       = $db->fetchOne($count_query)['total'];
    }

    $total_pages = ceil($total / $per_page);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<?php include '03_header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

    <!-- Page Header -->
    <div class="text-center space-y-2">
        <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wider">Informasi Sekolah</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">Berita &amp; Informasi</h1>
        <p class="text-slate-500 dark:text-slate-400 text-base max-w-xl mx-auto">Tetap update dengan berita terbaru dari sekolah kami</p>
    </div>

    <!-- Filter Buttons -->
    <div class="flex flex-wrap items-center justify-center gap-2">
        <a href="11_berita.php"
           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-semibold border transition-all
                  <?php echo empty($kategori_filter) ? 'bg-brand-600 text-white border-brand-600 shadow-sm shadow-brand-500/20' : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-brand-500 hover:text-brand-600 dark:hover:text-brand-400'; ?>">
            Semua
        </a>
        <?php
        $filters = [
            'Pengumuman' => ['icon' => 'megaphone',        'color' => 'blue'],
            'Kegiatan'   => ['icon' => 'person-standing',  'color' => 'emerald'],
            'Prestasi'   => ['icon' => 'trophy',           'color' => 'amber'],
        ];
        foreach ($filters as $label => $meta):
            $isActive = $kategori_filter === $label;
        ?>
        <a href="?kategori=<?php echo urlencode($label); ?>"
           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-semibold border transition-all
                  <?php echo $isActive ? 'bg-brand-600 text-white border-brand-600 shadow-sm shadow-brand-500/20' : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-brand-500 hover:text-brand-600 dark:hover:text-brand-400'; ?>">
            <i data-lucide="<?php echo $meta['icon']; ?>" class="w-4 h-4"></i>
            <?php echo $label; ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <?php if (empty($berita_list)): ?>
        <div class="text-center py-20 space-y-3">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-2xl text-slate-400 dark:text-slate-500 mx-auto">
                <i data-lucide="inbox" class="w-8 h-8"></i>
            </div>
            <p class="text-slate-500 dark:text-slate-400 font-medium">Belum ada berita untuk kategori ini.</p>
            <a href="11_berita.php" class="inline-block text-sm font-semibold text-brand-600 dark:text-brand-400 hover:underline">Lihat semua berita →</a>
        </div>

    <?php else: ?>
        <!-- Berita Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($berita_list as $berita):
                $cat = strtolower($berita['kategori']);
                $badgeClass = "bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400";
                if ($cat === 'kegiatan') $badgeClass = "bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400";
                if ($cat === 'prestasi') $badgeClass = "bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400";
            ?>
            <article class="flex flex-col bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">
                <?php if ($berita['gambar']): ?>
                    <div class="w-full h-52 overflow-hidden bg-slate-100 dark:bg-slate-800">
                        <img src="<?php echo htmlspecialchars(resolve_asset_path($berita['gambar'])); ?>"
                             data-fallback="<?php echo htmlspecialchars('assets/img/' . basename($berita['gambar'])); ?>"
                             onerror="this.onerror=null; if (this.dataset.fallback) this.src=this.dataset.fallback;"
                             alt="<?php echo htmlspecialchars($berita['judul']); ?>"
                             class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                             loading="lazy">
                    </div>
                <?php endif; ?>

                <div class="p-6 flex flex-col flex-grow space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase tracking-wide <?php echo $badgeClass; ?>">
                            <?php echo htmlspecialchars($berita['kategori']); ?>
                        </span>
                        <span class="text-xs text-slate-400 font-medium">
                            <?php echo date('d M Y', strtotime($berita['tanggal_post'])); ?>
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 dark:text-white line-clamp-2 hover:text-brand-600 transition-colors">
                        <a href="#" data-id="<?php echo $berita['id']; ?>" class="berita-link">
                            <?php echo htmlspecialchars($berita['judul']); ?>
                        </a>
                    </h3>

                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 flex-grow leading-relaxed">
                        <?php echo htmlspecialchars(substr(strip_tags($berita['konten']), 0, 120)) . '...'; ?>
                    </p>

                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                        <a href="#" data-id="<?php echo $berita['id']; ?>" class="berita-link inline-flex items-center gap-1 text-sm font-bold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 transition-all">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav class="flex items-center justify-center flex-wrap gap-2 pt-4">
                <?php if ($page > 1): ?>
                    <a href="?kategori=<?php echo urlencode($kategori_filter); ?>&page=1"
                       class="px-3 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        «
                    </a>
                    <a href="?kategori=<?php echo urlencode($kategori_filter); ?>&page=<?php echo $page - 1; ?>"
                       class="px-3 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        ‹
                    </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <a href="?kategori=<?php echo urlencode($kategori_filter); ?>&page=<?php echo $i; ?>"
                       class="px-4 py-2 text-sm font-semibold rounded-xl border transition-all
                              <?php echo $i === $page ? 'bg-brand-600 text-white border-brand-600 shadow-sm' : 'text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?kategori=<?php echo urlencode($kategori_filter); ?>&page=<?php echo $page + 1; ?>"
                       class="px-3 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        ›
                    </a>
                    <a href="?kategori=<?php echo urlencode($kategori_filter); ?>&page=<?php echo $total_pages; ?>"
                       class="px-3 py-2 text-sm font-semibold text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        »
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Modal Detail Berita -->
<div id="modal-detail" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <button id="modal-close-detail"
                class="absolute top-4 right-4 w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 transition-all z-10">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
        <div id="detail-content" class="p-6 sm:p-8"></div>
    </div>
</div>

<script>
    // Badge class helper
    function getBadgeClass(kategori) {
        const map = {
            'pengumuman': 'bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400',
            'kegiatan':   'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400',
            'prestasi':   'bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400',
        };
        return map[kategori.toLowerCase()] || map['pengumuman'];
    }

    function escapeHtml(text) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    document.querySelectorAll('.berita-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            loadBeritaDetail(link.dataset.id);
        });
    });

    function loadBeritaDetail(id) {
        fetch(`09_admin_proses.php?action=get&id=${id}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const b = data.data;
                    const badgeClass = getBadgeClass(b.kategori);
                    const html = `
                        <div class="space-y-4">
                            ${b.gambar ? `<img src="uploads/${escapeHtml(b.gambar)}" data-fallback="assets/img/${escapeHtml(b.gambar)}" onerror="this.onerror=null; if (this.dataset.fallback) this.src=this.dataset.fallback;" alt="" class="w-full rounded-xl object-cover max-h-64">` : ''}
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold uppercase tracking-wide ${badgeClass}">${escapeHtml(b.kategori)}</span>
                                <span class="text-xs text-slate-400 font-medium">${new Date(b.tanggal_post).toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'})}</span>
                            </div>
                            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white leading-snug">${escapeHtml(b.judul)}</h2>
                            <div class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-4">
                                ${escapeHtml(b.konten).replace(/\n/g, '<br>')}
                            </div>
                        </div>`;
                    document.getElementById('detail-content').innerHTML = html;
                    const modal = document.getElementById('modal-detail');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
    }

    function closeModal() {
        const modal = document.getElementById('modal-detail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('modal-close-detail').addEventListener('click', closeModal);
    document.getElementById('modal-detail').addEventListener('click', (e) => {
        if (e.target === document.getElementById('modal-detail')) closeModal();
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
</script>

<?php include '04_footer.php'; ?>