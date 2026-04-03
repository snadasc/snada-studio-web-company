<?php
require_once 'includes/config.php';
$page_title = 'Layanan Snada Studio';
$page_desc = 'Setup OJS, indeksasi DOAJ Sinta Scopus, migrasi, desain tema, dan konsultasi jurnal akademik profesional.';
require_once 'includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1">
        <nav class="breadcrumb"><a href="/">Beranda</a><span class="breadcrumb-sep">/</span><span>Layanan</span></nav>
        <span class="section-label">Apa yang Kami Tawarkan</span>
        <h1 class="page-hero-title">Layanan Lengkap untuk<br><em>Infrastruktur Jurnal</em></h1>
        <p class="page-hero-sub">Dari instalasi awal hingga berhasil terindeks — kami tangani semuanya dengan standar internasional.</p>
    </div>
</section>

<!-- MAIN SERVICES -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <span class="section-label">Layanan Utama</span>
        <h2 class="section-title">Solusi <em>Komprehensif</em> untuk Jurnal Anda</h2>

        <?php
        $services = [
            ['icon'=>'🚀','title'=>'Setup & Instalasi OJS','id'=>'setup','price'=>'Mulai dari Rp 2.500.000','duration'=>'7–14 hari kerja','color'=>'#0f1f3d',
             'desc'=>'Instalasi OJS 3.x dari nol dengan konfigurasi server yang optimal. Termasuk pemilihan hosting, setup domain, instalasi database, konfigurasi tema kustom, dan pengaturan editorial dasar.',
             'includes'=>['Instalasi OJS 3.x versi terbaru','Setup MySQL & konfigurasi server','Tema kustom mobile-first','Konfigurasi menu & navigasi','Setup tim editorial & roles','SMTP email & notifikasi','Panduan penggunaan dasar']],
            ['icon'=>'📋','title'=>'Indeksasi DOAJ, Sinta & Scopus','id'=>'indexing','price'=>'Mulai dari Rp 3.500.000','duration'=>'30–90 hari (tergantung proses)','color'=>'#1a8c8c',
             'desc'=>'Pendampingan lengkap dari audit hingga pengajuan ke direktori internasional. Kami memiliki tingkat keberhasilan 98% dalam proses pengajuan DOAJ dan peningkatan peringkat Sinta.',
             'includes'=>['Audit kepatuhan metadata lengkap','Perbaikan struktur website & URL','Penyusunan dokumen kebijakan editorial','Checklist kepatuhan per direktori','Pendampingan proses pengajuan','Komunikasi dengan tim direktori','Monitoring status pengajuan']],
            ['icon'=>'🔄','title'=>'Migrasi OJS 2 → OJS 3','id'=>'migration','price'=>'Mulai dari Rp 4.000.000','duration'=>'14–21 hari kerja','color'=>'#c9a84c',
             'desc'=>'Protokol migrasi zero-data-loss yang telah terbukti pada 50+ jurnal. Dari OJS 2.4.x ke OJS 3.3 dengan backup berlapis dan staging environment sebelum go-live.',
             'includes'=>['Backup lengkap sebelum migrasi','Setup staging environment','Migrasi database & file','Validasi semua data artikel','Pengujian DOI & metadata','Update plugin & dependensi','Go-live support 7 hari']],
            ['icon'=>'🎨','title'=>'Desain Tema Kustom','id'=>'design','price'=>'Mulai dari Rp 1.500.000','duration'=>'7–10 hari kerja','color'=>'#2a7fd4',
             'desc'=>'Desain tema OJS yang mencerminkan identitas institusi Anda. Responsif di semua perangkat, cepat, dan memenuhi standar aksesibilitas WCAG.',
             'includes'=>['Desain UI/UX kustom','Mobile-first & fully responsive','Optimasi kecepatan loading','Kustomisasi warna & tipografi','Favicon & brand assets','Cross-browser testing','File sumber (PSD/Figma)']],
            ['icon'=>'🔧','title'=>'Integrasi Plugin & DOI','id'=>'plugin','price'=>'Mulai dari Rp 800.000','duration'=>'3–5 hari kerja','color'=>'#6b21a8',
             'desc'=>'Konfigurasi dan integrasi plugin OJS untuk meningkatkan fungsionalitas jurnal, termasuk Crossref DOI, Google Scholar, ORCID, PKP PN, dan lainnya.',
             'includes'=>['Setup Crossref DOI & deposit','Integrasi Google Scholar','Konfigurasi ORCID','PKP Preservation Network','Plugin akses statistik','Konfigurasi RSS/Atom feed','Review Buddy reviewer matching']],
            ['icon'=>'📈','title'=>'Konsultasi & Pelatihan Tim','id'=>'training','price'=>'Mulai dari Rp 500.000/sesi','duration'=>'Per sesi (2 jam)','color'=>'#0f4c75',
             'desc'=>'Sesi konsultasi dan pelatihan langsung untuk tim editorial agar dapat mengelola jurnal secara mandiri. Tersedia online via Zoom atau onsite.',
             'includes'=>['Analisis kondisi jurnal saat ini','Rekomendasi roadmap indeksasi','Pelatihan alur submission OJS','Tutorial manajemen terbitan','Workshop DOI & metadata','Pelatihan SEO jurnal ilmiah','Materi pelatihan digital']],
        ];
        foreach ($services as $svc): ?>
        <div class="admin-card reveal" id="<?=sanitize($svc['id'])?>" style="margin-bottom:32px">
            <div style="display:grid;grid-template-columns:1fr auto;gap:24px;align-items:start;flex-wrap:wrap">
                <div>
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
                        <div style="width:52px;height:52px;background:<?=sanitize($svc['color'])?>1a;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0"><?=$svc['icon']?></div>
                        <div>
                            <h3 style="font-family:var(--font-serif);font-size:1.2rem;font-weight:700;color:var(--oxford)"><?=sanitize($svc['title'])?></h3>
                            <span style="font-size:12px;color:var(--text-light)"><?=sanitize($svc['duration'])?></span>
                        </div>
                    </div>
                    <p style="font-size:15px;color:var(--text-body);line-height:1.75;margin-bottom:20px"><?=sanitize($svc['desc'])?></p>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:8px">
                        <?php foreach($svc['includes'] as $item): ?>
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-body)">
                            <span style="color:var(--teal);font-size:14px">✓</span><?=sanitize($item)?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="text-align:center;min-width:180px">
                    <div style="font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:<?=sanitize($svc['color'])?>;margin-bottom:12px"><?=sanitize($svc['price'])?></div>
                    <a href="/konsultasi.php?service=<?=urlencode($svc['title'])?>" class="btn btn-gold" style="width:100%;justify-content:center">Konsultasi Gratis</a>
                    <a href="https://wa.me/<?=WA_NUMBER?>?text=Halo,%20saya%20ingin%20konsultasi%20mengenai%20<?=urlencode($svc['title'])?>" target="_blank" rel="noopener" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:8px">Chat WA</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PROCESS -->
<section class="section" style="background:var(--white)">
    <div class="container">
        <span class="section-label">Bagaimana Kami Bekerja</span>
        <h2 class="section-title">Proses Kerja yang<br><em>Transparan & Terstruktur</em></h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;margin-top:40px">
            <?php
            $steps = [
                ['num'=>'01','title'=>'Konsultasi Gratis','desc'=>'Sesi 30 menit untuk memahami kondisi dan kebutuhan jurnal Anda.'],
                ['num'=>'02','title'=>'Audit & Proposal','desc'=>'Kami audit kondisi jurnal dan siapkan proposal kerja yang detail.'],
                ['num'=>'03','title'=>'Pengerjaan','desc'=>'Tim kami bekerja sesuai timeline yang telah disepakati bersama.'],
                ['num'=>'04','title'=>'Review & Revisi','desc'=>'Anda cek hasilnya, kami revisi hingga sesuai ekspektasi.'],
                ['num'=>'05','title'=>'Serah Terima','desc'=>'Jurnal diserahterimakan lengkap dengan dokumentasi dan pelatihan.'],
            ];
            foreach($steps as $step): ?>
            <div class="reveal" style="text-align:center;padding:28px 20px">
                <div style="width:56px;height:56px;background:var(--oxford);color:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-serif);font-weight:900;font-size:1.1rem;margin:0 auto 16px"><?=$step['num']?></div>
                <h4 style="font-family:var(--font-serif);font-size:1rem;font-weight:700;color:var(--oxford);margin-bottom:8px"><?=sanitize($step['title'])?></h4>
                <p style="font-size:13px;color:var(--text-light);line-height:1.65"><?=sanitize($step['desc'])?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <span class="section-label">FAQ</span>
        <h2 class="section-title">Pertanyaan yang Sering<br><em>Ditanyakan</em></h2>
        <div class="faq-list" style="margin-top:40px">
            <?php
            $faqs = [
                ['q'=>'Berapa lama waktu yang dibutuhkan untuk setup OJS?','a'=>'Untuk setup standar, kami biasanya menyelesaikan dalam 7-14 hari kerja, tergantung kompleksitas konfigurasi dan kelengkapan data yang Anda berikan.'],
                ['q'=>'Apakah data jurnal lama saya aman saat migrasi?','a'=>'Kami menggunakan protokol backup berlapis dan selalu melakukan pengerjaan di staging environment sebelum go-live. Tidak ada data yang hilang dalam semua proyek migrasi yang pernah kami kerjakan.'],
                ['q'=>'Apakah ada garansi setelah pekerjaan selesai?','a'=>'Ya, kami memberikan garansi support selama 30 hari setelah serah terima. Selama periode itu, kami akan memperbaiki bug atau masalah yang timbul secara gratis.'],
                ['q'=>'Berapa lama proses pengajuan DOAJ?','a'=>'Proses pengajuan DOAJ biasanya memakan waktu 2-6 bulan dari tim DOAJ (bukan dari kami). Tugas kami adalah memastikan semua kriteria terpenuhi sebelum pengajuan sehingga peluang diterima maksimal.'],
                ['q'=>'Apakah bisa konsultasi dulu sebelum memutuskan?','a'=>'Tentu! Kami menyediakan sesi konsultasi gratis 30 menit tanpa komitmen apapun. Anda bisa tanya segala hal tentang OJS, indeksasi, atau kondisi jurnal Anda saat ini.'],
            ];
            foreach($faqs as $f): ?>
            <div class="faq-item">
                <button class="faq-question"><?=sanitize($f['q'])?><span class="faq-icon">+</span></button>
                <div class="faq-answer"><?=sanitize($f['a'])?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container" style="position:relative;z-index:1">
        <span class="section-label">Mulai Sekarang</span>
        <h2 class="section-title">Siap Memulai?<br><em>Konsultasi Gratis</em> Menunggu Anda</h2>
        <p class="section-sub" style="margin:0 auto 40px">30 menit sesi konsultasi gratis. Tanpa komitmen apapun.</p>
        <div class="cta-buttons">
            <a href="/konsultasi.php" class="btn btn-gold btn-lg">Konsultasi OJS Gratis</a>
            <a href="https://wa.me/<?=WA_NUMBER?>" target="_blank" rel="noopener" class="btn btn-outline-white btn-lg">Chat WhatsApp</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
