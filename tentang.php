<?php
require_once 'includes/config.php';
$page_title = 'Tentang Snada Studio';
$page_desc = 'Snada Studio adalah spesialis infrastruktur penerbitan akademik yang telah membantu 50+ jurnal berhasil terindeks di DOAJ, Sinta, dan Scopus.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb"><a href="/">Beranda</a><span class="breadcrumb-sep">/</span><span>Tentang</span></nav>
        <span class="section-label">Siapa Kami</span>
        <h1 class="page-hero-title">Spesialis <em>Infrastruktur</em><br>Penerbitan Akademik</h1>
        <p class="page-hero-sub">Kami ada karena ribuan editor jurnal berjuang sendirian dengan masalah teknis yang sebenarnya bisa diselesaikan dengan bantuan yang tepat.</p>
    </div>
</section>

<!-- STORY -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">
            <div class="reveal">
                <span class="section-label">Cerita Kami</span>
                <h2 class="section-title">Lahir dari<br><em>Frustrasi Nyata</em></h2>
                <p style="font-size:16px;color:var(--text-body);line-height:1.85;margin-bottom:16px">
                    Snada Studio lahir dari pengalaman langsung mendampingi jurnal-jurnal yang stuck di masalah teknis yang sama: OJS yang error, metadata yang berantakan, email reviewer yang tidak terkirim, dan pengajuan DOAJ yang ditolak berkali-kali.
                </p>
                <p style="font-size:16px;color:var(--text-body);line-height:1.85;margin-bottom:16px">
                    Para editor jurnal adalah akademisi luar biasa — bukan teknisi. Mereka tidak seharusnya menghabiskan waktu berharga untuk debugging PHP atau memahami skema metadata Dublin Core. Mereka seharusnya fokus pada seleksi artikel dan pengembangan ilmu pengetahuan.
                </p>
                <p style="font-size:16px;color:var(--text-body);line-height:1.85">
                    Itulah mengapa kami ada. Kami mengambil alih seluruh beban teknis sehingga tim editorial bisa fokus pada hal yang benar-benar penting.
                </p>
            </div>
            <div class="reveal">
                <div style="background:var(--oxford);border-radius:var(--radius-xl);padding:48px;position:relative;overflow:hidden">
                    <div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 80% at 70% 30%,rgba(26,140,140,.25),transparent 70%);pointer-events:none"></div>
                    <div style="position:relative;z-index:1">
                        <?php foreach([['50+','Jurnal berhasil dibangun'],['98%','Tingkat keberhasilan indeksasi'],['2019','Tahun berdiri'],['5★','Rating kepuasan rata-rata']] as $stat): ?>
                        <div style="margin-bottom:28px;padding-bottom:24px;border-bottom:1px solid rgba(255,255,255,.08)">
                            <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:900;color:var(--gold)"><?=$stat[0]?></div>
                            <div style="font-size:14px;color:rgba(255,255,255,.6);margin-top:4px"><?=$stat[1]?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALUES -->
<section class="section" style="background:var(--white)">
    <div class="container">
        <span class="section-label">Nilai Kami</span>
        <h2 class="section-title">Prinsip yang Memandu<br><em>Setiap Pekerjaan Kami</em></h2>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:40px">
            <?php
            $values = [
                ['icon'=>'🎯','title'=>'Hasil, Bukan Proses','desc'=>'Klien tidak membayar kami untuk "bekerja keras" — mereka membayar kami untuk jurnal yang berhasil terindeks. Kami fokus pada output yang terukur.'],
                ['icon'=>'🔍','title'=>'Transparansi Total','desc'=>'Tidak ada biaya tersembunyi, tidak ada janji yang tidak bisa kami tepati. Setiap langkah pekerjaan kami dokumentasikan dan laporkan.'],
                ['icon'=>'📚','title'=>'Pengetahuan, Bukan Ketergantungan','desc'=>'Kami tidak hanya mengerjakan — kami juga mengajarkan. Setiap proyek dilengkapi pelatihan agar klien bisa mandiri setelah kerja sama selesai.'],
            ];
            foreach($values as $v): ?>
            <div class="problem-card reveal">
                <div style="font-size:2rem;margin-bottom:14px"><?=$v['icon']?></div>
                <h3><?=sanitize($v['title'])?></h3>
                <p><?=sanitize($v['desc'])?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <span class="section-label">Tim Kami</span>
        <h2 class="section-title">Orang-orang di Balik<br><em>Snada Studio</em></h2>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:28px;margin-top:40px">
            <?php
            $team = [
                ['name'=>'Ahmad Fathurrahman','role'=>'Founder & OJS Specialist','desc'=>'8 tahun pengalaman instalasi dan konfigurasi OJS. Telah menangani 50+ proyek setup dan migrasi.','initials'=>'AF','color'=>'#0f1f3d'],
                ['name'=>'Rina Wijayanti','role'=>'Indexing Consultant','desc'=>'Spesialis pengajuan DOAJ dan Sinta dengan tingkat keberhasilan 97%. Berpengalaman dalam audit metadata.','initials'=>'RW','color'=>'#1a8c8c'],
                ['name'=>'Budi Santoso','role'=>'UI/UX Developer','desc'=>'Frontend developer spesialis tema OJS. Semua tema yang kami buat memenuhi standar aksesibilitas dan performa.','initials'=>'BS','color'=>'#c9a84c'],
            ];
            foreach($team as $m): ?>
            <div class="testimonial-card reveal" style="text-align:center">
                <div style="width:80px;height:80px;background:<?=$m['color']?>;color:<?=$m['color']==='#c9a84c'?'#0f1f3d':'#c9a84c'?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-serif);font-weight:900;font-size:1.8rem;margin:0 auto 16px"><?=$m['initials']?></div>
                <div style="font-weight:700;color:var(--oxford);margin-bottom:4px"><?=sanitize($m['name'])?></div>
                <div style="font-size:13px;color:var(--teal);font-weight:600;margin-bottom:12px"><?=sanitize($m['role'])?></div>
                <p style="font-size:14px;color:var(--text-light);line-height:1.65"><?=sanitize($m['desc'])?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container" style="position:relative;z-index:1">
        <span class="section-label">Kolaborasi</span>
        <h2 class="section-title">Siap Bekerja Sama?<br><em>Mari Berbicara</em></h2>
        <p class="section-sub" style="margin:0 auto 40px">Konsultasi gratis tanpa komitmen. Kami senang mendengar tantangan jurnal Anda.</p>
        <div class="cta-buttons">
            <a href="/konsultasi.php" class="btn btn-gold btn-lg">Mulai Konsultasi</a>
            <a href="/portofolio.php" class="btn btn-outline-white btn-lg">Lihat Portofolio</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
