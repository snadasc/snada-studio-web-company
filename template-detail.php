<?php
/**
 * TEMPLATE HALAMAN DETAIL PORTOFOLIO
 * Copy file ini dan sesuaikan variabel $portfolio untuk setiap proyek
 */
require_once '../includes/config.php';

// =============================================
// DATA PORTOFOLIO — SESUAIKAN INI
// =============================================
$portfolio = [
    'id'           => 1,
    'title'        => 'Jurnal Ilmu Komunikasi UNHAS',
    'category'     => 'OJS Setup + Indeksasi',
    'tags'         => ['OJS 3.x', 'Crossref', 'DOAJ', 'Sinta'],
    'emoji'        => '📰',
    'color_from'   => '#0f1f3d',
    'color_to'     => '#1a8c8c',
    'client'       => 'Universitas Hasanuddin',
    'duration'     => '60 Hari',
    'tahun'        => '2024',
    'url'          => 'https://jurnal.unhas.ac.id/',
    'metric1'      => ['value' => '60 hari', 'label' => 'Masuk DOAJ'],
    'metric2'      => ['value' => 'Sinta 2', 'label' => 'Peringkat'],
    'metric3'      => ['value' => '+67%',   'label' => 'Submission'],
    'metric4'      => ['value' => '100%',   'label' => 'DOI Coverage'],
    'excerpt'      => 'Setup OJS 3.3, konfigurasi DOI Crossref, dan berhasil masuk DOAJ dalam 60 hari.',
    'challenge'    => 'Jurnal Ilmu Komunikasi UNHAS telah berjalan selama 8 tahun menggunakan OJS versi lawas dengan tampilan yang tidak responsif dan metadata yang tidak lengkap. Mereka kesulitan menembus DOAJ karena berbagai kriteria teknis yang tidak terpenuhi.',
    'solution'     => [
        'Audit menyeluruh seluruh metadata artikel yang sudah terbit',
        'Upgrade OJS dari versi 2.4.8 ke 3.3.0-17 tanpa kehilangan data',
        'Desain tema kustom yang mobile-first dan memenuhi standar aksesibilitas',
        'Konfigurasi Crossref DOI untuk seluruh artikel terbitan',
        'Penyusunan dokumen kebijakan editorial sesuai syarat DOAJ',
        'Pendampingan proses pengajuan dan komunikasi dengan tim DOAJ',
    ],
    'result'       => 'Dalam 60 hari sejak proyek dimulai, jurnal berhasil diterima DOAJ dan mendapatkan peringkat Sinta 2 pada penilaian berikutnya. Jumlah submission author meningkat 67% dalam 3 bulan pertama setelah redesign.',
];

$page_title = $portfolio['title'];
$page_desc  = $portfolio['excerpt'];
require_once '../includes/header.php';

// Try to get from DB
$db = getDB();
if ($db) {
    $stmt = $db->prepare("SELECT * FROM portfolio WHERE slug=? AND published=1 LIMIT 1");
    // For dynamic routing, use: $stmt->execute([$_GET['slug'] ?? '']);
    // Here we use static file approach — data is defined above
}
?>

<!-- HERO -->
<section class="portfolio-detail-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Beranda</a>
            <span class="breadcrumb-sep">/</span>
            <a href="/portofolio.php">Portofolio</a>
            <span class="breadcrumb-sep">/</span>
            <span><?= sanitize($portfolio['title']) ?></span>
        </nav>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
            <?php foreach ($portfolio['tags'] as $tag): ?>
            <span class="badge badge-teal"><?= sanitize($tag) ?></span>
            <?php endforeach; ?>
        </div>

        <h1 class="page-hero-title"><?= sanitize($portfolio['title']) ?></h1>
        <p class="page-hero-sub"><?= sanitize($portfolio['excerpt']) ?></p>

        <!-- Metrics Row -->
        <div style="display:flex;gap:32px;margin-top:32px;flex-wrap:wrap">
            <?php foreach ([$portfolio['metric1'], $portfolio['metric2'], $portfolio['metric3'], $portfolio['metric4']] as $m): ?>
            <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:16px 24px;min-width:100px;text-align:center">
                <div style="font-family:var(--font-serif);font-size:1.4rem;font-weight:900;color:var(--gold)"><?= sanitize($m['value']) ?></div>
                <div style="font-size:12px;color:rgba(255,255,255,.55);margin-top:4px"><?= sanitize($m['label']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Visual -->
        <div class="portfolio-detail-hero-img" style="background:linear-gradient(135deg,<?= sanitize($portfolio['color_from']) ?>,<?= sanitize($portfolio['color_to']) ?>)">
            <span style="font-size:6rem;filter:drop-shadow(0 8px 24px rgba(0,0,0,.4))"><?= $portfolio['emoji'] ?></span>
        </div>
    </div>
</section>

<!-- DETAIL BODY -->
<div class="container">
    <div class="portfolio-detail-body">
        <!-- MAIN CONTENT -->
        <div class="portfolio-detail-content">
            <h2>Tentang Proyek</h2>
            <p><?= sanitize($portfolio['challenge']) ?></p>

            <h2>Solusi yang Kami Berikan</h2>
            <ul>
                <?php foreach ($portfolio['solution'] as $item): ?>
                <li><?= sanitize($item) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Hasil yang Dicapai</h2>
            <p><?= sanitize($portfolio['result']) ?></p>

            <div style="margin-top:36px">
                <div class="metrics-grid">
                    <?php foreach ([$portfolio['metric1'], $portfolio['metric2'], $portfolio['metric3'], $portfolio['metric4']] as $m): ?>
                    <div class="metric-card">
                        <div class="metric-value"><?= sanitize($m['value']) ?></div>
                        <div class="metric-label"><?= sanitize($m['label']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Back & CTA -->
            <div style="display:flex;gap:14px;margin-top:48px;flex-wrap:wrap">
                <a href="/portofolio.php" class="btn btn-outline">← Kembali ke Portofolio</a>
                <a href="/konsultasi.php" class="btn btn-gold">Proyek Serupa? Konsultasi Gratis</a>
            </div>
        </div>

        <!-- SIDEBAR -->
        <aside>
            <div class="portfolio-sidebar-card">
                <h4>Detail Proyek</h4>
                <div class="portfolio-sidebar-meta">
                    <div class="portfolio-meta-item">
                        <span class="portfolio-meta-label">Klien</span>
                        <span class="portfolio-meta-value"><?= sanitize($portfolio['client']) ?></span>
                    </div>
                    <div class="portfolio-meta-item">
                        <span class="portfolio-meta-label">Kategori</span>
                        <span class="portfolio-meta-value"><?= sanitize($portfolio['category']) ?></span>
                    </div>
                    <div class="portfolio-meta-item">
                        <span class="portfolio-meta-label">Durasi</span>
                        <span class="portfolio-meta-value"><?= sanitize($portfolio['duration']) ?></span>
                    </div>
                    <div class="portfolio-meta-item">
                        <span class="portfolio-meta-label">Tahun</span>
                        <span class="portfolio-meta-value"><?= sanitize($portfolio['tahun']) ?></span>
                    </div>
                    <?php if (!empty($portfolio['url'])): ?>
                    <div class="portfolio-meta-item">
                        <span class="portfolio-meta-label">Website</span>
                        <a href="<?= sanitize($portfolio['url']) ?>" target="_blank" rel="noopener" class="portfolio-meta-value" style="color:var(--teal);word-break:break-all">Kunjungi →</a>
                    </div>
                    <?php endif; ?>
                </div>

                <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gray-200)">
                    <div style="display:flex;flex-wrap:wrap;gap:8px">
                        <?php foreach ($portfolio['tags'] as $tag): ?>
                        <span class="badge badge-oxford"><?= sanitize($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- CTA Card -->
            <div class="portfolio-sidebar-card" style="background:var(--oxford);border-color:var(--oxford-light);margin-top:20px">
                <h4 style="color:var(--white)">Butuh Hasil Serupa?</h4>
                <p style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:16px;line-height:1.6">Konsultasikan kebutuhan jurnal Anda dengan tim kami secara gratis.</p>
                <a href="/konsultasi.php" class="btn btn-gold" style="width:100%;justify-content:center">Konsultasi Gratis</a>
                <a href="https://wa.me/<?= WA_NUMBER ?>" target="_blank" rel="noopener" class="btn btn-outline-white" style="width:100%;justify-content:center;margin-top:10px">Chat WhatsApp</a>
            </div>
        </aside>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
