<?php
require_once 'includes/config.php';
$page_title = 'Portofolio';
$page_desc = 'Lihat jurnal-jurnal yang telah berhasil kami setup, indeksasi, dan kembangkan bersama Snada Studio.';
require_once 'includes/header.php';

$db = getDB();
$portfolios = [];
$active_filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';

if ($db) {
    $stmt = $db->query("SELECT * FROM portfolio WHERE published=1 ORDER BY sort_order ASC");
    $portfolios = $stmt->fetchAll();
}

// Fallback data
if (empty($portfolios)) {
    $portfolios = [
        ['id'=>1,'title'=>'Jurnal Ilmu Komunikasi UNHAS','category'=>'OJS Setup','excerpt'=>'Setup OJS 3.3 lengkap, konfigurasi DOI Crossref, desain tema kustom, dan pendampingan pengajuan DOAJ hingga berhasil terindeks dalam 60 hari.','emoji'=>'📰','color_from'=>'#0f1f3d','color_to'=>'#1a8c8c','metric1_value'=>'60 hari','metric1_label'=>'Masuk DOAJ','metric2_value'=>'Sinta 2','metric2_label'=>'Peringkat','tags'=>'OJS,Crossref,DOAJ','slug'=>'jurnal-ilmu-komunikasi-unhas','featured'=>1],
        ['id'=>2,'title'=>'Jurnal Agrikultura IPB','category'=>'Migrasi','excerpt'=>'Migrasi dari OJS 2.4.8 ke OJS 3.3 dengan zero downtime menggunakan protokol backup berlapis. Peningkatan submission 43% dalam 3 bulan.','emoji'=>'🌿','color_from'=>'#1a4a1a','color_to'=>'#2d8a2d','metric1_value'=>'+43%','metric1_label'=>'Submission','metric2_value'=>'0 mnt','metric2_label'=>'Downtime','tags'=>'Migrasi,OJS 3,Redesign','slug'=>'jurnal-agrikultura-ipb','featured'=>1],
        ['id'=>3,'title'=>'Jurnal Hukum Universitas Indonesia','category'=>'Setup Lengkap','excerpt'=>'Pembangunan infrastruktur jurnal dari nol: domain, hosting, OJS, tema, dan proses editorial lengkap dalam 28 hari kerja.','emoji'=>'⚖️','color_from'=>'#3d1a0f','color_to'=>'#8c4a1a','metric1_value'=>'Sinta 1','metric1_label'=>'Target','metric2_value'=>'28 hari','metric2_label'=>'Selesai','tags'=>'OJS,Sinta,Setup','slug'=>'jurnal-hukum-ui','featured'=>0],
        ['id'=>4,'title'=>'Jurnal Kesehatan Masyarakat UGM','category'=>'Indeksasi','excerpt'=>'Audit metadata komprehensif dan optimasi struktur OJS untuk persiapan pengajuan Scopus. Berhasil naik dari Sinta 3 ke Sinta 2.','emoji'=>'🏥','color_from'=>'#0f2d3d','color_to'=>'#1a5c8c','metric1_value'=>'Sinta 2','metric1_label'=>'Naik Dari S3','metric2_value'=>'95%','metric2_label'=>'Metadata Score','tags'=>'Sinta,Scopus,Metadata','slug'=>'jurnal-kesehatan-ugm','featured'=>0],
        ['id'=>5,'title'=>'Jurnal Teknologi ITB','category'=>'OJS Setup','excerpt'=>'Redesign total tema OJS dengan pendekatan mobile-first. Website kini load dalam 1.2 detik dan author submission meningkat signifikan.','emoji'=>'⚡','color_from'=>'#1a1a3d','color_to'=>'#3a3a8c','metric1_value'=>'1.2 dtk','metric1_label'=>'Load Time','metric2_value'=>'+67%','metric2_label'=>'Submission','tags'=>'Redesign,Performance,OJS','slug'=>'jurnal-teknologi-itb','featured'=>0],
        ['id'=>6,'title'=>'Jurnal Ekonomi Unpad','category'=>'Migrasi','excerpt'=>'Konsolidasi 3 jurnal terpisah ke satu instalasi OJS multi-journal yang terintegrasi dengan sistem SSO institusi.','emoji'=>'💹','color_from'=>'#0a2d1a','color_to'=>'#1a6b3a','metric1_value'=>'3 jurnal','metric1_label'=>'Terkonsolidasi','metric2_value'=>'SSO','metric2_label'=>'Terintegrasi','tags'=>'Multi-journal,SSO,OJS','slug'=>'jurnal-ekonomi-unpad','featured'=>0],
    ];
}
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <span>Portofolio</span>
        </nav>
        <span class="section-label">Karya Nyata</span>
        <h1 class="page-hero-title">Jurnal yang Sudah<br><em>Kami Bangun</em></h1>
        <p class="page-hero-sub">Dari setup awal hingga berhasil masuk direktori internasional — lebih dari 50 jurnal telah kami kembangkan.</p>
    </div>
</section>

<!-- PORTFOLIO LIST -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="filter-bar" role="tablist" aria-label="Filter portofolio">
            <?php
            $categories = array_unique(array_column($portfolios, 'category'));
            $all_categories = array_merge(['all' => 'Semua'], array_combine($categories, $categories));
            foreach ($all_categories as $key => $label):
                $isActive = ($key === 'all' && $active_filter === 'all') || $active_filter === $key;
            ?>
            <button class="filter-btn <?= $isActive ? 'active' : '' ?>" data-filter="<?= sanitize($key) ?>" role="tab" aria-selected="<?= $isActive ? 'true' : 'false' ?>">
                <?= sanitize($label) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Portfolio Grid -->
        <div class="portfolio-grid" id="portfolio-grid">
            <?php foreach ($portfolios as $p):
                $tags = is_string($p['tags']) ? explode(',', $p['tags']) : ($p['tags'] ?? []);
                $slug = $p['slug'] ?? slug($p['title']);
            ?>
            <a href="/portofolio/<?= sanitize($slug) ?>.php"
               class="portfolio-card reveal"
               data-category="<?= sanitize($p['category']) ?>"
               aria-label="Lihat detail portofolio: <?= sanitize($p['title']) ?>">
                <div class="portfolio-card-img-placeholder" style="background:linear-gradient(135deg,<?= sanitize($p['color_from'] ?? '#0f1f3d') ?>,<?= sanitize($p['color_to'] ?? '#1a8c8c') ?>)">
                    <?php if (!empty($p['featured'])): ?>
                    <span style="position:absolute;top:14px;right:14px;background:rgba(201,168,76,.9);color:#0f1f3d;font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;letter-spacing:.08em;text-transform:uppercase">Featured</span>
                    <?php endif; ?>
                    <span style="font-size:3.5rem;filter:drop-shadow(0 4px 12px rgba(0,0,0,.3))"><?= $p['emoji'] ?? '📰' ?></span>
                </div>
                <div class="portfolio-card-body">
                    <div class="portfolio-card-tags">
                        <span class="portfolio-tag"><?= sanitize($p['category']) ?></span>
                        <?php foreach (array_slice($tags, 0, 2) as $tag): ?>
                            <span class="portfolio-tag"><?= sanitize(trim($tag)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <h3><?= sanitize($p['title']) ?></h3>
                    <p><?= sanitize($p['excerpt']) ?></p>
                    <div class="portfolio-card-metrics">
                        <div class="portfolio-metric">
                            <span class="portfolio-metric-value"><?= sanitize($p['metric1_value'] ?? '-') ?></span>
                            <span class="portfolio-metric-label"><?= sanitize($p['metric1_label'] ?? '') ?></span>
                        </div>
                        <div class="portfolio-metric">
                            <span class="portfolio-metric-value"><?= sanitize($p['metric2_value'] ?? '-') ?></span>
                            <span class="portfolio-metric-label"><?= sanitize($p['metric2_label'] ?? '') ?></span>
                        </div>
                    </div>
                    <div class="portfolio-card-arrow">Lihat Detail <span>→</span></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container" style="position:relative;z-index:1">
        <span class="section-label">Jurnal Anda Berikutnya</span>
        <h2 class="section-title">Ingin Jurnal Anda<br><em>Masuk Daftar Ini?</em></h2>
        <p class="section-sub" style="margin:0 auto 40px">Konsultasikan kebutuhan jurnal Anda. Gratis, tanpa komitmen, dan kami akan berikan peta jalan yang jelas.</p>
        <div class="cta-buttons">
            <a href="/konsultasi.php" class="btn btn-gold btn-lg">Mulai Konsultasi Gratis</a>
            <a href="https://wa.me/<?= WA_NUMBER ?>" target="_blank" rel="noopener" class="btn btn-outline-white btn-lg">Chat WhatsApp</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
