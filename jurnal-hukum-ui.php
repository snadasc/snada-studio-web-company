<?php
require_once '../includes/config.php';
$portfolio = ['id'=>2,'title'=>'Jurnal Hukum Universitas Indonesia','category'=>'Setup Lengkap','tags'=>['Setup Lengkap','OJS 3','Redesign'],'emoji'=>'⚖️','color_from'=>'#3d1a0f','color_to'=>'#8c4a1a','client'=>'Universitas Indonesia','duration'=>'28 Hari Hari','tahun'=>'2023','url'=>'','metric1'=>['value'=>'+43%','label'=>'Submission'],'metric2'=>['value'=>'0 mnt','label'=>'Downtime'],'metric3'=>['value'=>'Zero','label'=>'Data Loss'],'metric4'=>['value'=>'100%','label'=>'Kepuasan'],'excerpt'=>'Proyek Setup Lengkap berhasil diselesaikan sesuai target.','challenge'=>'Jurnal membutuhkan upgrade dan optimasi infrastruktur teknis untuk memenuhi standar indeksasi internasional.','solution'=>['Audit menyeluruh kondisi website','Upgrade dan optimasi sistem','Konfigurasi standar internasional','Pendampingan hingga selesai'],'result'=>'Proyek berhasil diselesaikan sesuai target waktu dan kualitas. Klien puas dengan hasilnya.'];
$page_title = $portfolio['title'];
$page_desc = $portfolio['excerpt'];
require_once '../includes/header.php';
?>
<section class="portfolio-detail-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb"><a href="/">Beranda</a><span class="breadcrumb-sep">/</span><a href="/portofolio.php">Portofolio</a><span class="breadcrumb-sep">/</span><span><?=sanitize($portfolio['title'])?></span></nav>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px"><?php foreach($portfolio['tags'] as $t):?><span class="badge badge-teal"><?=sanitize($t)?></span><?php endforeach;?></div>
        <h1 class="page-hero-title"><?=sanitize($portfolio['title'])?></h1>
        <p class="page-hero-sub"><?=sanitize($portfolio['excerpt'])?></p>
        <div style="display:flex;gap:32px;margin-top:32px;flex-wrap:wrap"><?php foreach([$portfolio['metric1'],$portfolio['metric2'],$portfolio['metric3'],$portfolio['metric4']] as $m):?><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:16px 24px;min-width:100px;text-align:center"><div style="font-family:var(--font-serif);font-size:1.4rem;font-weight:900;color:var(--gold)"><?=sanitize($m['value'])?></div><div style="font-size:12px;color:rgba(255,255,255,.55);margin-top:4px"><?=sanitize($m['label'])?></div></div><?php endforeach;?></div>
        <div class="portfolio-detail-hero-img" style="background:linear-gradient(135deg,<?=sanitize($portfolio['color_from'])?>,<?=sanitize($portfolio['color_to'])?>)"><span style="font-size:6rem;filter:drop-shadow(0 8px 24px rgba(0,0,0,.4))"><?=$portfolio['emoji']?></span></div>
    </div>
</section>
<div class="container"><div class="portfolio-detail-body">
    <div class="portfolio-detail-content">
        <h2>Tentang Proyek</h2><p><?=sanitize($portfolio['challenge'])?></p>
        <h2>Solusi yang Kami Berikan</h2><ul><?php foreach($portfolio['solution'] as $s):?><li><?=sanitize($s)?></li><?php endforeach;?></ul>
        <h2>Hasil yang Dicapai</h2><p><?=sanitize($portfolio['result'])?></p>
        <div style="margin-top:36px"><div class="metrics-grid"><?php foreach([$portfolio['metric1'],$portfolio['metric2'],$portfolio['metric3'],$portfolio['metric4']] as $m):?><div class="metric-card"><div class="metric-value"><?=sanitize($m['value'])?></div><div class="metric-label"><?=sanitize($m['label'])?></div></div><?php endforeach;?></div></div>
        <div style="display:flex;gap:14px;margin-top:48px;flex-wrap:wrap"><a href="/portofolio.php" class="btn btn-outline">← Kembali ke Portofolio</a><a href="/konsultasi.php" class="btn btn-gold">Proyek Serupa? Konsultasi Gratis</a></div>
    </div>
    <aside>
        <div class="portfolio-sidebar-card">
            <h4>Detail Proyek</h4>
            <div class="portfolio-sidebar-meta">
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Klien</span><span class="portfolio-meta-value"><?=sanitize($portfolio['client'])?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Kategori</span><span class="portfolio-meta-value"><?=sanitize($portfolio['category'])?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Durasi</span><span class="portfolio-meta-value"><?=sanitize($portfolio['duration'])?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Tahun</span><span class="portfolio-meta-value"><?=sanitize($portfolio['tahun'])?></span></div>
            </div>
        </div>
        <div class="portfolio-sidebar-card" style="background:var(--oxford);border-color:var(--oxford-light);margin-top:20px">
            <h4 style="color:var(--white)">Butuh Hasil Serupa?</h4>
            <p style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:16px;line-height:1.6">Konsultasikan kebutuhan jurnal Anda secara gratis.</p>
            <a href="/konsultasi.php" class="btn btn-gold" style="width:100%;justify-content:center">Konsultasi Gratis</a>
            <a href="https://wa.me/<?=WA_NUMBER?>" target="_blank" rel="noopener" class="btn btn-outline-white" style="width:100%;justify-content:center;margin-top:10px">Chat WhatsApp</a>
        </div>
    </aside>
</div></div>
<?php require_once '../includes/footer.php'; ?>
