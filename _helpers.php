<?php
function renderPortfolioDetail($portfolio) {
    global $WA_NUMBER;
?>
<section class="portfolio-detail-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb"><a href="/">Beranda</a><span class="breadcrumb-sep">/</span><a href="/portofolio.php">Portofolio</a><span class="breadcrumb-sep">/</span><span><?=htmlspecialchars($portfolio['title'],ENT_QUOTES,'UTF-8')?></span></nav>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px"><?php foreach($portfolio['tags'] as $t):?><span class="badge badge-teal"><?=htmlspecialchars($t,ENT_QUOTES,'UTF-8')?></span><?php endforeach;?></div>
        <h1 class="page-hero-title"><?=htmlspecialchars($portfolio['title'],ENT_QUOTES,'UTF-8')?></h1>
        <p class="page-hero-sub"><?=htmlspecialchars($portfolio['excerpt'],ENT_QUOTES,'UTF-8')?></p>
        <div style="display:flex;gap:32px;margin-top:32px;flex-wrap:wrap"><?php foreach([$portfolio['metric1'],$portfolio['metric2'],$portfolio['metric3'],$portfolio['metric4']] as $m):?><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:16px 24px;min-width:100px;text-align:center"><div style="font-family:var(--font-serif);font-size:1.4rem;font-weight:900;color:var(--gold)"><?=htmlspecialchars($m['value'],ENT_QUOTES,'UTF-8')?></div><div style="font-size:12px;color:rgba(255,255,255,.55);margin-top:4px"><?=htmlspecialchars($m['label'],ENT_QUOTES,'UTF-8')?></div></div><?php endforeach;?></div>
        <div class="portfolio-detail-hero-img" style="background:linear-gradient(135deg,<?=htmlspecialchars($portfolio['color_from'],ENT_QUOTES,'UTF-8')?>,<?=htmlspecialchars($portfolio['color_to'],ENT_QUOTES,'UTF-8'])?>)"><span style="font-size:6rem;filter:drop-shadow(0 8px 24px rgba(0,0,0,.4))"><?=$portfolio['emoji']?></span></div>
    </div>
</section>
<div class="container"><div class="portfolio-detail-body">
    <div class="portfolio-detail-content">
        <h2>Tentang Proyek</h2><p><?=htmlspecialchars($portfolio['challenge'],ENT_QUOTES,'UTF-8')?></p>
        <h2>Solusi yang Kami Berikan</h2><ul><?php foreach($portfolio['solution'] as $s):?><li><?=htmlspecialchars($s,ENT_QUOTES,'UTF-8')?></li><?php endforeach;?></ul>
        <h2>Hasil yang Dicapai</h2><p><?=htmlspecialchars($portfolio['result'],ENT_QUOTES,'UTF-8')?></p>
        <div style="margin-top:36px"><div class="metrics-grid"><?php foreach([$portfolio['metric1'],$portfolio['metric2'],$portfolio['metric3'],$portfolio['metric4']] as $m):?><div class="metric-card"><div class="metric-value"><?=htmlspecialchars($m['value'],ENT_QUOTES,'UTF-8')?></div><div class="metric-label"><?=htmlspecialchars($m['label'],ENT_QUOTES,'UTF-8')?></div></div><?php endforeach;?></div></div>
        <div style="display:flex;gap:14px;margin-top:48px;flex-wrap:wrap"><a href="/portofolio.php" class="btn btn-outline">← Kembali ke Portofolio</a><a href="/konsultasi.php" class="btn btn-gold">Proyek Serupa? Konsultasi Gratis</a></div>
    </div>
    <aside>
        <div class="portfolio-sidebar-card">
            <h4>Detail Proyek</h4>
            <div class="portfolio-sidebar-meta">
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Klien</span><span class="portfolio-meta-value"><?=htmlspecialchars($portfolio['client'],ENT_QUOTES,'UTF-8')?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Kategori</span><span class="portfolio-meta-value"><?=htmlspecialchars($portfolio['category'],ENT_QUOTES,'UTF-8')?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Durasi</span><span class="portfolio-meta-value"><?=htmlspecialchars($portfolio['duration'],ENT_QUOTES,'UTF-8')?></span></div>
                <div class="portfolio-meta-item"><span class="portfolio-meta-label">Tahun</span><span class="portfolio-meta-value"><?=htmlspecialchars($portfolio['tahun'],ENT_QUOTES,'UTF-8')?></span></div>
                <?php if(!empty($portfolio['url'])):?><div class="portfolio-meta-item"><span class="portfolio-meta-label">Website</span><a href="<?=htmlspecialchars($portfolio['url'],ENT_QUOTES,'UTF-8')?>" target="_blank" rel="noopener" class="portfolio-meta-value" style="color:var(--teal)">Kunjungi →</a></div><?php endif;?>
            </div>
            <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gray-200);display:flex;flex-wrap:wrap;gap:8px"><?php foreach($portfolio['tags'] as $t):?><span class="badge badge-oxford"><?=htmlspecialchars($t,ENT_QUOTES,'UTF-8')?></span><?php endforeach;?></div>
        </div>
        <div class="portfolio-sidebar-card" style="background:var(--oxford);border-color:var(--oxford-light);margin-top:20px">
            <h4 style="color:var(--white)">Butuh Hasil Serupa?</h4>
            <p style="font-size:13px;color:rgba(255,255,255,.6);margin-bottom:16px;line-height:1.6">Konsultasikan kebutuhan jurnal Anda dengan tim kami secara gratis.</p>
            <a href="/konsultasi.php" class="btn btn-gold" style="width:100%;justify-content:center">Konsultasi Gratis</a>
            <a href="https://wa.me/<?=WA_NUMBER?>" target="_blank" rel="noopener" class="btn btn-outline-white" style="width:100%;justify-content:center;margin-top:10px">Chat WhatsApp</a>
        </div>
    </aside>
</div></div>
<?php } ?>
